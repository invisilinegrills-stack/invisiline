<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

header('Content-Type: text/plain; charset=UTF-8');

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /config/\n";
echo "Disallow: /includes/\n";
echo "Disallow: /pages/\n";
echo "Disallow: /storage/\n\n";
echo 'Sitemap: ' . nivas_abs_url('/sitemap.xml') . "\n";
