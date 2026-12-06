<?php
declare(strict_types=1);

/**
 * Secure server-side enquiry handler with CSRF protection, honeypot filtering,
 * optional photo upload validation, JSONL persistence, and mail() dispatch.
 */
function nivas_process_enquiry(): array
{
    $result = [
        'submitted' => false,
        'success' => false,
        'errors' => [],
        'ref_id' => '',
        'whatsapp_summary' => '',
        'old' => [
            'name' => '',
            'phone' => '',
            'email' => '',
            'service' => '',
            'sub_service' => '',
            'work_mode' => 'Material + Installation',
            'property_type' => 'Apartment',
            'city' => '',
            'width_ft' => '',
            'height_ft' => '',
            'details' => '',
        ],
    ];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['nivas_enquiry_submit'])) {
        return $result;
    }

    $result['submitted'] = true;

    // Honeypot check (bots fill hidden website field)
    if (!empty($_POST['company_website'])) {
        $result['errors'][] = 'Unable to verify submission. Please try again or contact us via WhatsApp.';
        return $result;
    }

    if (!nivas_verify_csrf($_POST['csrf_token'] ?? null)) {
        $result['errors'][] = 'Your session expired. Please refresh the page and submit again.';
        return $result;
    }

    $cleanText = static fn(string $key, int $max = 180): string => mb_substr(trim((string) ($_POST[$key] ?? '')), 0, $max);

    $old = [
        'name' => $cleanText('name', 120),
        'phone' => $cleanText('phone', 25),
        'email' => $cleanText('email', 160),
        'service' => $cleanText('service', 100),
        'sub_service' => $cleanText('sub_service', 120),
        'work_mode' => $cleanText('work_mode', 60),
        'property_type' => $cleanText('property_type', 60),
        'city' => $cleanText('city', 100),
        'width_ft' => $cleanText('width_ft', 20),
        'height_ft' => $cleanText('height_ft', 20),
        'details' => mb_substr(trim((string) ($_POST['details'] ?? '')), 0, 1200),
    ];
    $result['old'] = $old;

    if ($old['name'] === '' || mb_strlen($old['name']) < 2) {
        $result['errors'][] = 'Please enter your full name.';
    }

    $digits = preg_replace('/\D/', '', $old['phone']);
    if (strlen($digits) < 10 || strlen($digits) > 13) {
        $result['errors'][] = 'Please enter a valid 10-digit phone / WhatsApp number.';
    }

    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $result['errors'][] = 'Please enter a valid email address or leave it blank.';
    }

    if ($old['service'] === '') {
        $result['errors'][] = 'Please select the service you need.';
    }

    $uploadedPhoto = '';
    if (!empty($_FILES['site_photo']['name']) && isset($_FILES['site_photo']['error'])) {
        $uploadErr = (int) $_FILES['site_photo']['error'];
        if ($uploadErr !== UPLOAD_ERR_NO_FILE) {
            if ($uploadErr !== UPLOAD_ERR_OK) {
                $result['errors'][] = 'Site photo upload failed. You can also share photos directly via WhatsApp.';
            } elseif ((int) $_FILES['site_photo']['size'] > 5 * 1024 * 1024) {
                $result['errors'][] = 'Uploaded photo must be smaller than 5 MB.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = (string) $finfo->file($_FILES['site_photo']['tmp_name']);
                $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (!isset($allowed[$mime])) {
                    $result['errors'][] = 'Only JPG, PNG, or WebP site photos are allowed.';
                } else {
                    if (!is_dir(UPLOADS_DIR)) {
                        mkdir(UPLOADS_DIR, 0750, true);
                    }
                    $safeName = 'site_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
                    if (move_uploaded_file($_FILES['site_photo']['tmp_name'], UPLOADS_DIR . DIRECTORY_SEPARATOR . $safeName)) {
                        $uploadedPhoto = $safeName;
                    }
                }
            }
        }
    }

    if ($result['errors'] !== []) {
        return $result;
    }

    $width = is_numeric($old['width_ft']) ? (float) $old['width_ft'] : 0.0;
    $height = is_numeric($old['height_ft']) ? (float) $old['height_ft'] : 0.0;
    $approxSqft = ($width > 0 && $height > 0) ? round($width * $height, 1) : null;

    $refId = 'INV-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
    $lead = [
        'ref_id' => $refId,
        'created_at' => date('c'),
        'name' => $old['name'],
        'phone' => $old['phone'],
        'email' => $old['email'],
        'service' => $old['service'],
        'sub_service' => $old['sub_service'],
        'work_mode' => $old['work_mode'],
        'property_type' => $old['property_type'],
        'city' => $old['city'],
        'width_ft' => $old['width_ft'],
        'height_ft' => $old['height_ft'],
        'approx_sqft' => $approxSqft,
        'details' => $old['details'],
        'photo_file' => $uploadedPhoto,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    ];

    $leadsDir = dirname(LEADS_FILE);
    if (!is_dir($leadsDir)) {
        mkdir($leadsDir, 0750, true);
    }
    file_put_contents(
        LEADS_FILE,
        json_encode($lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );

    // Attempt email notification when server mail is configured
    $subject = '[' . SITE_NAME . '] Enquiry ' . $refId . ' - ' . $old['service'];
    $bodyLines = [
        'Reference ID: ' . $refId,
        'Name: ' . $old['name'],
        'Phone: ' . $old['phone'],
        'Email: ' . ($old['email'] !== '' ? $old['email'] : 'Not provided'),
        'Service: ' . $old['service'] . ($old['sub_service'] !== '' ? ' (' . $old['sub_service'] . ')' : ''),
        'Requirement: ' . $old['work_mode'],
        'Property Type: ' . $old['property_type'],
        'City / Area: ' . ($old['city'] !== '' ? $old['city'] : 'Not specified'),
        'Dimensions: ' . ($approxSqft !== null ? "{$width} ft x {$height} ft (~{$approxSqft} sq.ft)" : 'Not specified'),
        'Notes: ' . ($old['details'] !== '' ? $old['details'] : 'None'),
        'Photo Attached: ' . ($uploadedPhoto !== '' ? $uploadedPhoto : 'None'),
    ];
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . SITE_NAME . ' <' . SITE_EMAIL . '>',
    ];
    if ($old['email'] !== '') {
        $headers[] = 'Reply-To: ' . $old['email'];
    }
    @mail(SITE_EMAIL, $subject, implode("\r\n", $bodyLines), implode("\r\n", $headers));

    $waMsg = "Hello Invisiline (Ref: {$refId}),\n"
        . "Name: {$old['name']}\n"
        . "Phone: {$old['phone']}\n"
        . "Service: {$old['service']}" . ($old['sub_service'] !== '' ? " - {$old['sub_service']}" : '') . "\n"
        . "Work Type: {$old['work_mode']}\n"
        . "Property: {$old['property_type']}\n"
        . "City: " . ($old['city'] !== '' ? $old['city'] : 'To be confirmed') . "\n"
        . ($approxSqft !== null ? "Approx Area: {$width}x{$height} ft ({$approxSqft} sq.ft)\n" : '')
        . ($old['details'] !== '' ? "Details: {$old['details']}" : '');

    $result['success'] = true;
    $result['ref_id'] = $refId;
    $result['whatsapp_summary'] = $waMsg;
    $result['old'] = [
        'name' => '',
        'phone' => '',
        'email' => '',
        'service' => '',
        'sub_service' => '',
        'work_mode' => 'Material + Installation',
        'property_type' => 'Apartment',
        'city' => '',
        'width_ft' => '',
        'height_ft' => '',
        'details' => '',
    ];

    return $result;
}
