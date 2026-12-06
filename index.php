<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/services_data.php';
require_once __DIR__ . '/config/locations_data.php';
require_once __DIR__ . '/config/faqs_data.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/breadcrumbs.php';
require_once __DIR__ . '/includes/enquiry_handler.php';

/**
 * Determine clean requested route path relative to application base path.
 */
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = nivas_base_path();
if ($basePath !== '' && str_starts_with($requestPath, $basePath)) {
    $requestPath = substr($requestPath, strlen($basePath));
}
$route = '/' . trim($requestPath, '/');
if ($route !== '/') {
    $route = rtrim($route, '/');
}

// Allow ?route=... fallback if URL rewriting is disabled on a server
if (isset($_GET['route']) && is_string($_GET['route']) && $_GET['route'] !== '') {
    $route = '/' . trim($_GET['route'], '/');
}

// Normalize legacy /index.php path to /
if ($route === '/index.php') {
    $route = '/';
}

// Serve dynamic XML sitemap and robots.txt even without Apache mod_rewrite
if ($route === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    exit;
}
if ($route === '/robots.txt') {
    require __DIR__ . '/robots.php';
    exit;
}
if ($route === '/site.webmanifest') {
    header('Content-Type: application/manifest+json; charset=UTF-8');
    echo json_encode([
        'id' => nivas_url('/'),
        'name' => SITE_NAME . ' — ' . SITE_TAGLINE,
        'short_name' => SITE_NAME,
        'description' => SITE_MOTTO . ' — Safety Nets, Pigeon Nets, Invisible Grills, Cloth Hangers, Sports Nets, Bird Nets, Bird Spikes & Shade Nets.',
        'start_url' => nivas_url('/'),
        'scope' => nivas_url('/'),
        'display' => 'standalone',
        'background_color' => '#FFFFFF',
        'theme_color' => THEME_COLOR,
        'icons' => [
            [
                'src' => nivas_asset('assets/images/favicon-96x96.png'),
                'sizes' => '96x96',
                'type' => 'image/png',
                'purpose' => 'any',
            ],
            [
                'src' => nivas_asset('assets/images/icon-192x192.png'),
                'sizes' => '192x192',
                'type' => 'image/png',
                'purpose' => 'any',
            ],
            [
                'src' => nivas_asset('assets/images/icon-512x512.png'),
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'any',
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
if ($route === '/browserconfig.xml') {
    header('Content-Type: application/xml; charset=UTF-8');
    $tileSrc = htmlspecialchars(nivas_asset('assets/images/mstile-150x150.png'), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $tileColor = htmlspecialchars(THEME_COLOR, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    echo "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
    echo "<browserconfig>\n";
    echo "  <msapplication>\n";
    echo "    <tile>\n";
    echo "      <square150x150logo src=\"{$tileSrc}\"/>\n";
    echo "      <TileColor>{$tileColor}</TileColor>\n";
    echo "    </tile>\n";
    echo "  </msapplication>\n";
    echo "</browserconfig>\n";
    exit;
}

// Start secure PHP session before any HTML output so CSRF cookies work reliably
nivas_start_session();
nivas_csrf_token();

// Handle enquiry POST submissions on any page that routes to contact or inline form
$enquiryResult = nivas_process_enquiry();

$activeNav = '';
$pageTemplate = __DIR__ . '/pages/404.php';
$seo = [];

if ($route === '/') {
    $activeNav = 'home';
    $pageTemplate = __DIR__ . '/pages/home.php';
    $homeFaqs = array_slice(nivas_faqs(), 0, 6);
    $seo = [
        'title' => 'Invisiline | Safety. Protection. Peace of Mind. — Safety Nets & Invisible Grills India',
        'description' => 'Complete Protection Solutions Across India. Garware safety nets, pigeon nets, SS 316/304 invisible grills, cloth hangers, sports & shade nets across Bengaluru, Hyderabad, Chennai, Pune, Mumbai & Kerala. Call +91 63092 48353.',
        'keywords' => 'Invisiline, safety nets India, pigeon nets India, invisible grills India, safety nets Bengaluru, pigeon nets Hyderabad, invisible grills Chennai, safety nets Pune, invisible grills Mumbai, safety nets Kerala, Garware safety nets, balcony safety nets, children safety nets',
        'canonical' => nivas_abs_url('/'),
        'faqs' => $homeFaqs,
        'video' => [
            'name' => 'Invisiline — Safety Nets, Pigeon Nets & Invisible Grills Showcase',
            'description' => 'Visual awareness video showcasing Invisiline balcony safety nets, UV-stabilized Garware pigeon nets, stainless steel invisible grills, cloth hangers, sports nets and shade nets across India.',
            'thumbnail' => nivas_abs_url('/assets/images/hero-invisible-grill.jpg'),
            'content_url' => nivas_abs_url('/assets/videos/video1.mp4'),
            'upload_date' => '2026-12-04T00:00:00+05:30',
        ],
    ];
} elseif ($route === '/about-us') {
    $activeNav = 'about';
    $pageTemplate = __DIR__ . '/pages/about.php';
    $seo = [
        'page_type' => 'AboutPage',
        'title' => 'About Invisiline | Pan-India Safety Nets & Invisible Grills',
        'description' => 'Trusted safety net, pigeon net and SS 316/304 invisible grill specialists serving all over India — Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala & nationwide. Supply, installation & turnkey.',
        'keywords' => 'about Invisiline, safety net supplier India, invisible grills Bengaluru, safety nets Hyderabad Chennai Pune Mumbai Kerala, Garware netting company India',
        'geo_region' => 'IN-KA',
        'geo_placename' => 'Yeshwanthpur, Bengaluru, Karnataka',
        'og_image' => nivas_abs_url('/assets/images/service-invisible-grills.jpg'),
        'og_image_width' => 800,
        'og_image_height' => 597,
        'og_image_alt' => 'Invisiline stainless steel invisible grill detail',
        'canonical' => nivas_abs_url('/about-us'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'About Us', 'path' => '/about-us'],
        ],
    ];
} elseif ($route === '/services') {
    $activeNav = 'services';
    $pageTemplate = __DIR__ . '/pages/services.php';
    $serviceItemList = array_map(
        static fn(array $s): array => [
            'name' => $s['name'],
            'url' => nivas_abs_url('/services/' . $s['slug']),
        ],
        array_values(nivas_services())
    );
    $seo = [
        'page_type' => 'CollectionPage',
        'title' => 'Safety Nets, Pigeon Nets, Invisible Grills & 8 Solutions | Invisiline',
        'description' => 'Compare all 8 Invisiline services across India: Pigeon Nets, Balcony Safety Nets, Invisible Grills, Cloth Hangers, Sports Nets, Bird Nets, Bird Spikes & Shade Nets. Request a free quote today.',
        'keywords' => 'Invisiline services, pigeon nets, safety nets, invisible grills, ceiling cloth hangers, cricket sports nets, bird nets, bird spikes, terrace shade nets, Pan-India supply and installation',
        'item_list' => $serviceItemList,
        'canonical' => nivas_abs_url('/services'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Services', 'path' => '/services'],
        ],
    ];
} elseif (preg_match('#^/services/([a-z0-9-]+)$#', $route, $m)) {
    $service = nivas_get_service($m[1]);
    if ($service !== null) {
        $activeNav = 'services';
        $pageTemplate = __DIR__ . '/pages/service-detail.php';
        $seo = [
            'title' => $service['seo_title'],
            'description' => $service['seo_description'],
            'keywords' => $service['keywords'],
            'canonical' => nivas_abs_url('/services/' . $service['slug']),
            'og_image' => nivas_abs_url('/' . $service['image']),
            'og_image_width' => 800,
            'og_image_height' => 597,
            'og_image_alt' => $service['image_alt'],
            'service' => $service,
            'faqs' => $service['faqs'],
            'breadcrumbs' => [
                ['label' => 'Home', 'path' => '/'],
                ['label' => 'Services', 'path' => '/services'],
                ['label' => $service['name'], 'path' => '/services/' . $service['slug']],
            ],
        ];
    }
} elseif ($route === '/materials') {
    $activeNav = 'materials';
    $pageTemplate = __DIR__ . '/pages/materials.php';
    $seo = [
        'title' => 'Garware Net Grades, SS 316/304 Cables & Warranty Guide | Invisiline',
        'description' => 'Compare Garware HDPE monofilament, twisted nylon safety nets, SS 316/304 invisible grill cables, polycarbonate bird spikes & UV shade cloth. Honest specs & quote guide.',
        'keywords' => 'Garware HDPE net, twisted nylon safety net, SS 316 invisible grill cable, SS 304 grill, polycarbonate bird spikes, 75% HDPE shade net, Invisiline warranty',
        'canonical' => nivas_abs_url('/materials'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Materials & Specifications', 'path' => '/materials'],
        ],
    ];
} elseif ($route === '/projects') {
    $activeNav = 'projects';
    $pageTemplate = __DIR__ . '/pages/projects.php';
    $seo = [
        'page_type' => 'CollectionPage',
        'title' => 'Balcony Nets & Invisible Grill Installation Gallery | Invisiline',
        'description' => 'Browse representative balcony pigeon nets, invisible grills, child safety nets, ceiling cloth hangers, box cricket nets & terrace shade canopy styles by Invisiline.',
        'keywords' => 'Invisiline gallery, safety net photos, invisible grill gallery, balcony pigeon net examples, box cricket net setup, ceiling cloth hanger design',
        'canonical' => nivas_abs_url('/projects'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Projects & Gallery', 'path' => '/projects'],
        ],
    ];
} elseif ($route === '/service-areas') {
    $activeNav = 'areas';
    $pageTemplate = __DIR__ . '/pages/service-areas.php';
    $locItemList = array_map(
        static fn(array $l): array => [
            'name' => $l['name'],
            'url' => nivas_abs_url('/locations/' . $l['slug']),
        ],
        array_values(nivas_locations())
    );
    $seo = [
        'page_type' => 'CollectionPage',
        'title' => 'Pan-India Service Areas: Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala | Invisiline',
        'description' => 'Invisiline serves everywhere in India — Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala (Kochi, Trivandrum, Calicut), Andhra Pradesh & nationwide.',
        'keywords' => 'safety nets all over India, invisible grills Bengaluru, safety nets Hyderabad, pigeon nets Chennai, invisible grills Pune, safety nets Mumbai, safety nets Kerala, Invisiline India',
        'item_list' => $locItemList,
        'canonical' => nivas_abs_url('/service-areas'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Service Areas', 'path' => '/service-areas'],
        ],
    ];
} elseif (preg_match('#^/locations/([a-z0-9-]+)$#', $route, $m)) {
    $location = nivas_get_location($m[1]);
    if ($location !== null) {
        $activeNav = 'areas';
        $pageTemplate = __DIR__ . '/pages/location-detail.php';
        $seo = [
            'title' => $location['seo_title'],
            'description' => $location['seo_description'],
            'keywords' => $location['keywords'] ?? ('safety nets ' . $location['name'] . ', pigeon nets ' . $location['name'] . ', invisible grills ' . $location['name']),
            'geo_region' => $location['geo_region'] ?? 'IN-AP',
            'geo_placename' => $location['geo_placename'] ?? ($location['name'] . ', ' . $location['state']),
            'location' => $location,
            'canonical' => nivas_abs_url('/locations/' . $location['slug']),
            'breadcrumbs' => [
                ['label' => 'Home', 'path' => '/'],
                ['label' => 'Service Areas', 'path' => '/service-areas'],
                ['label' => $location['name'], 'path' => '/locations/' . $location['slug']],
            ],
        ];
    }
} elseif ($route === '/faqs') {
    $activeNav = 'faqs';
    $pageTemplate = __DIR__ . '/pages/faqs.php';
    $allFaqs = nivas_faqs();
    $seo = [
        'page_type' => 'FAQPage',
        'title' => 'Safety Nets, Pigeon Nets & Invisible Grill FAQs | Invisiline',
        'description' => 'Clear answers from Invisiline on pigeon net vs safety net strength, SS 316 vs 304 invisible grills, Garware materials, Pan-India supply & warranty terms.',
        'keywords' => 'Invisiline FAQ, pigeon net vs safety net, invisible grill price India, Garware net warranty, balcony safety net FAQ, Pan-India safety nets',
        'canonical' => nivas_abs_url('/faqs'),
        'faqs' => $allFaqs,
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'FAQs', 'path' => '/faqs'],
        ],
    ];
} elseif ($route === '/contact-us') {
    $activeNav = 'contact';
    $pageTemplate = __DIR__ . '/pages/contact.php';
    $seo = [
        'page_type' => 'ContactPage',
        'title' => 'Get a Free Quote — Safety Nets & Invisible Grills | Invisiline',
        'description' => 'Estimate square feet & request a free quote for Garware pigeon nets, safety nets or invisible grills all over India (Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala). Call/WhatsApp +91 63092 48353.',
        'keywords' => 'free safety net quote, contact Invisiline, +91 63092 48353, safety net area calculator, Bengaluru Hyderabad Chennai Pune Mumbai Kerala safety nets',
        'geo_region' => 'IN',
        'geo_placename' => 'Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala & India',
        'canonical' => nivas_abs_url('/contact-us'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Contact Us', 'path' => '/contact-us'],
        ],
    ];
} elseif ($route === '/privacy-policy') {
    $legalType = 'privacy';
    $pageTemplate = __DIR__ . '/pages/legal.php';
    $seo = [
        'title' => 'Privacy Policy | Invisiline',
        'description' => 'How Invisiline handles enquiry details, contact numbers and uploaded site photographs submitted via our website.',
        'canonical' => nivas_abs_url('/privacy-policy'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Privacy Policy', 'path' => '/privacy-policy'],
        ],
    ];
} elseif ($route === '/terms-and-conditions') {
    $legalType = 'terms';
    $pageTemplate = __DIR__ . '/pages/legal.php';
    $seo = [
        'title' => 'Terms & Conditions | Invisiline',
        'description' => 'Quotation, material supply, installation, product warranty and safety disclaimer terms for Invisiline.',
        'canonical' => nivas_abs_url('/terms-and-conditions'),
        'breadcrumbs' => [
            ['label' => 'Home', 'path' => '/'],
            ['label' => 'Terms & Conditions', 'path' => '/terms-and-conditions'],
        ],
    ];
}

if ($pageTemplate === __DIR__ . '/pages/404.php') {
    http_response_code(404);
    $seo = [
        'title' => 'Page Not Found (404) | Invisiline',
        'description' => 'The requested page could not be found. Browse Invisiline safety nets, invisible grills and protection services.',
        'robots' => 'noindex, follow',
        'canonical' => nivas_abs_url('/'),
    ];
}

require __DIR__ . '/includes/header.php';
require $pageTemplate;
require __DIR__ . '/includes/footer.php';
