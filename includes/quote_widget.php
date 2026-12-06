<?php
declare(strict_types=1);

/**
 * Reusable Smart Quotation & Area Estimator Form Widget.
 * Allows preselecting a service or city when embedded on service/location pages.
 */
function nivas_render_quote_widget(array $enquiryResult, string $defaultService = '', string $defaultCity = ''): void
{
    $services = nivas_services();
    $locations = nivas_locations();
    $old = $enquiryResult['old'] ?? [];
    $selectedService = $old['service'] !== '' ? $old['service'] : $defaultService;
    $selectedCity = $old['city'] !== '' ? $old['city'] : $defaultCity;
    $csrf = nivas_csrf_token();

    $subServiceMap = [];
    foreach ($services as $svc) {
        $subServiceMap[$svc['name']] = array_map(static fn($item) => $item['title'], $svc['sub_services']);
    }
    ?>
    <div class="quote-card" id="quote-estimator" data-subservices='<?= e(json_encode($subServiceMap, JSON_UNESCAPED_UNICODE)) ?>'>
      <div class="quote-card-head">
        <span class="eyebrow">Instant Quote &amp; Area Estimator</span>
        <h2>Request a Free Quotation</h2>
        <p>Select your service, property type and approximate opening size. Submit directly or send the pre-filled details to WhatsApp.</p>
      </div>

      <?php if (!empty($enquiryResult['success'])): ?>
        <div class="alert alert-success" role="status">
          <strong>Thank you! Your enquiry (Ref: <?= e($enquiryResult['ref_id']) ?>) has been recorded.</strong>
          <p>Our team will review your requirements and reach out shortly. Want an even faster reply?</p>
          <a class="btn btn-whatsapp btn-sm" href="<?= e(nivas_whatsapp_link($enquiryResult['whatsapp_summary'])) ?>" target="_blank" rel="noopener noreferrer">
            <?= nivas_icon('whatsapp', 'icon-sm') ?>
            Send This Summary on WhatsApp
          </a>
        </div>
      <?php endif; ?>

      <?php if (!empty($enquiryResult['errors'])): ?>
        <div class="alert alert-error" role="alert">
          <strong>Please check the following:</strong>
          <ul>
            <?php foreach ($enquiryResult['errors'] as $err): ?>
              <li><?= e($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form class="quote-form" method="post" action="<?= e(nivas_url('/contact-us#quote-estimator')) ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <div class="hp-field" aria-hidden="true">
          <label for="company_website">Leave this blank</label>
          <input id="company_website" name="company_website" type="text" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-grid-2">
          <div class="form-field">
            <label for="q_name">Your Name <span class="req">*</span></label>
            <input id="q_name" name="name" type="text" required placeholder="e.g., Srinivas Rao" value="<?= e($old['name'] ?? '') ?>">
          </div>
          <div class="form-field">
            <label for="q_phone">Phone / WhatsApp Number <span class="req">*</span></label>
            <input id="q_phone" name="phone" type="tel" required placeholder="10-digit mobile number" value="<?= e($old['phone'] ?? '') ?>">
          </div>
        </div>

        <div class="form-grid-2">
          <div class="form-field">
            <label for="q_service">Service Required <span class="req">*</span></label>
            <select id="q_service" name="service" required>
              <option value="">Choose a service...</option>
              <?php foreach ($services as $svc): ?>
                <option value="<?= e($svc['name']) ?>"<?= $selectedService === $svc['name'] ? ' selected' : '' ?>><?= e($svc['name']) ?></option>
              <?php endforeach; ?>
              <option value="Multiple Solutions"<?= $selectedService === 'Multiple Solutions' ? ' selected' : '' ?>>Multiple Solutions</option>
            </select>
          </div>
          <div class="form-field">
            <label for="q_sub_service">Application / Sub-Service</label>
            <select id="q_sub_service" name="sub_service" data-initial="<?= e($old['sub_service'] ?? '') ?>">
              <option value="">General / Not sure yet</option>
            </select>
          </div>
        </div>

        <div class="form-grid-3">
          <div class="form-field">
            <label for="q_work_mode">Requirement Type</label>
            <select id="q_work_mode" name="work_mode">
              <?php foreach (['Material + Installation', 'Material Supply Only', 'Installation Only'] as $mode): ?>
                <option value="<?= e($mode) ?>"<?= ($old['work_mode'] ?? 'Material + Installation') === $mode ? ' selected' : '' ?>><?= e($mode) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <label for="q_property">Property Type</label>
            <select id="q_property" name="property_type">
              <?php foreach (['Apartment', 'Independent House', 'Commercial Building', 'Sports Facility / School', 'Construction Site'] as $prop): ?>
                <option value="<?= e($prop) ?>"<?= ($old['property_type'] ?? 'Apartment') === $prop ? ' selected' : '' ?>><?= e($prop) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <label for="q_city">City / State</label>
            <input id="q_city" name="city" list="nivas-city-list" placeholder="e.g., Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kochi" value="<?= e($selectedCity) ?>">
            <datalist id="nivas-city-list">
              <?php foreach ($locations as $loc): ?>
                <option value="<?= e($loc['name']) ?>"></option>
              <?php endforeach; ?>
            </datalist>
          </div>
        </div>

        <div class="area-estimator-box">
          <div class="form-grid-3 align-end">
            <div class="form-field">
              <label for="q_width">Approx. Width (ft)</label>
              <input id="q_width" name="width_ft" type="number" min="0" step="0.5" placeholder="e.g., 12" value="<?= e($old['width_ft'] ?? '') ?>">
            </div>
            <div class="form-field">
              <label for="q_height">Approx. Height (ft)</label>
              <input id="q_height" name="height_ft" type="number" min="0" step="0.5" placeholder="e.g., 8" value="<?= e($old['height_ft'] ?? '') ?>">
            </div>
            <div class="area-output" aria-live="polite">
              <span class="area-label">Estimated Area</span>
              <strong id="q_area_display">-- sq. ft.</strong>
            </div>
          </div>
        </div>

        <div class="form-grid-2">
          <div class="form-field">
            <label for="q_email">Email (Optional)</label>
            <input id="q_email" name="email" type="email" placeholder="you@example.com" value="<?= e($old['email'] ?? '') ?>">
          </div>
          <div class="form-field">
            <label for="q_photo">Site Photo (Optional, JPG/PNG/WebP &le; 5MB)</label>
            <input id="q_photo" name="site_photo" type="file" accept="image/jpeg,image/png,image/webp">
          </div>
        </div>

        <div class="form-field">
          <label for="q_details">Additional Details</label>
          <textarea id="q_details" name="details" rows="3" placeholder="Floor number, balcony count, preferred material (e.g., Garware HDPE, SS 316 invisible grill), or preferred inspection time..."><?= e($old['details'] ?? '') ?></textarea>
        </div>

        <div class="quote-actions">
          <button type="submit" name="nivas_enquiry_submit" value="1" class="btn btn-green">
            Submit Quotation Request
          </button>
          <a id="q_whatsapp_btn" class="btn btn-gold" href="<?= e(nivas_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer" data-base-wa="https://wa.me/<?= e(SITE_WHATSAPP_NUMBER) ?>">
            <?= nivas_icon('whatsapp', 'icon-sm') ?>
            Send Details on WhatsApp
          </a>
        </div>
      </form>
    </div>
    <?php
}
