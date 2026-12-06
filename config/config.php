<?php
declare(strict_types=1);

/**
 * Core configuration for Invisiline standalone PHP website.
 * Update PRODUCTION_URL when deploying to your live domain.
 */

define('SITE_NAME', 'Invisiline');
define('SITE_SHORT_NAME', 'Invisiline');
define('SITE_TAGLINE', 'Safety. Protection. Peace of Mind.');
define('SITE_MOTTO', 'Complete Protection Solutions Across India');
define('SITE_PHONE_RAW', '6309248353');
define('SITE_PHONE_DISPLAY', '+91 63092 48353');
define('SITE_EMAIL', 'nivaspara123@gmail.com');
define('SITE_WHATSAPP_NUMBER', '916309248353');
define('SITE_OFFICE_STREET', 'Yeshwanthpur');
define('SITE_OFFICE_CITY', 'Bengaluru');
define('SITE_OFFICE_STATE', 'Karnataka');
define('SITE_OFFICE_FULL', 'Yeshwanthpur, Bengaluru, Karnataka, India');
define('SITE_COVERAGE', 'All Over India — Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala & Nationwide');

/**
 * Set PRODUCTION_URL to your live domain (e.g., 'https://invisiline.in') when live
 * so canonical and sitemap URLs always resolve to your primary HTTPS domain. Leave empty ''
 * during local XAMPP testing so URLs adapt automatically to localhost.
 */
define('PRODUCTION_URL', '');

define('ROOT_DIR', dirname(__DIR__));
define('STORAGE_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'storage');
define('LEADS_FILE', STORAGE_DIR . DIRECTORY_SEPARATOR . 'leads' . DIRECTORY_SEPARATOR . 'enquiries.jsonl');
define('UPLOADS_DIR', STORAGE_DIR . DIRECTORY_SEPARATOR . 'uploads');
define('THEME_COLOR', '#153B32');

/**
 * Compute base path automatically (e.g., '/nivas-enterprises' on XAMPP or '' on root domain).
 */
function nivas_base_path(): string
{
    static $basePath = null;
    if ($basePath !== null) {
        return $basePath;
    }

    if (PHP_SAPI === 'cli-server') {
        $basePath = '';
        return $basePath;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = str_replace('\\', '/', dirname($scriptName));
    if ($dir === '/' || $dir === '.' || $dir === '\\') {
        $basePath = '';
    } else {
        $basePath = rtrim($dir, '/');
    }
    return $basePath;
}

/**
 * Return current scheme + host + base path (or PRODUCTION_URL if configured).
 */
function nivas_origin_url(): string
{
    if (PRODUCTION_URL !== '') {
        return rtrim(PRODUCTION_URL, '/');
    }

    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    );
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return $scheme . '://' . $host . nivas_base_path();
}

/**
 * Build an internal URL safe for subfolder or root hosting.
 */
function nivas_url(string $path = '/'): string
{
    $base = nivas_base_path();
    $clean = '/' . ltrim($path, '/');
    if ($clean === '/') {
        return $base === '' ? '/' : $base . '/';
    }
    return $base . $clean;
}

/**
 * Build an absolute canonical URL.
 */
function nivas_abs_url(string $path = '/'): string
{
    $clean = '/' . ltrim($path, '/');
    $origin = nivas_origin_url();
    if ($clean === '/') {
        return $origin . '/';
    }
    return $origin . $clean;
}

/**
 * Build a versioned static asset URL for cache busting and PageSpeed optimization.
 */
function nivas_asset(string $relativePath): string
{
    $relative = ltrim($relativePath, '/');
    $diskPath = ROOT_DIR . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    $version = is_file($diskPath) ? (string) filemtime($diskPath) : '1';
    return nivas_url('/' . $relative) . '?v=' . $version;
}
