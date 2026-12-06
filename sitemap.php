<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/services_data.php';
require_once __DIR__ . '/config/locations_data.php';

header('Content-Type: application/xml; charset=UTF-8');

$today = date('Y-m-d');
$urls = [
    ['loc' => nivas_abs_url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => nivas_abs_url('/services'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => nivas_abs_url('/about-us'), 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/materials'), 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/projects'), 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/service-areas'), 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/faqs'), 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/contact-us'), 'priority' => '0.9', 'changefreq' => 'monthly'],
    ['loc' => nivas_abs_url('/privacy-policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => nivas_abs_url('/terms-and-conditions'), 'priority' => '0.3', 'changefreq' => 'yearly'],
];

foreach (nivas_services() as $svc) {
    $urls[] = [
        'loc' => nivas_abs_url('/services/' . $svc['slug']),
        'priority' => '0.9',
        'changefreq' => 'weekly',
    ];
}

foreach (nivas_locations() as $loc) {
    $urls[] = [
        'loc' => nivas_abs_url('/locations/' . $loc['slug']),
        'priority' => '0.8',
        'changefreq' => 'monthly',
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $item): ?>
  <url>
    <loc><?= htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8') ?></loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq><?= $item['changefreq'] ?></changefreq>
    <priority><?= $item['priority'] ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
