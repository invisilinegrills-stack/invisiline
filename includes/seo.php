<?php
declare(strict_types=1);

/**
 * Technical SEO, Lead-Conversion Meta Tags, Geo Tags, Open Graph (WhatsApp/Facebook),
 * Twitter Cards, and Rich JSON-LD Schema.org @graph Generator.
 */

function nivas_build_schema_graph(array $seo): array
{
    $origin = nivas_origin_url();
    $canonical = $seo['canonical'] ?? nivas_abs_url('/');
    $orgId = $origin . '/#organization';
    $siteId = $origin . '/#website';
    $pageId = $canonical . '#webpage';
    $pageType = $seo['page_type'] ?? 'WebPage';

    $serviceNames = array_map(
        static fn(array $s): array => [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => $s['name'],
                'url' => nivas_abs_url('/services/' . $s['slug']),
            ],
        ],
        array_values(nivas_services())
    );

    $areas = [
        ['@type' => 'Country', 'name' => 'India'],
        ['@type' => 'City', 'name' => 'Bengaluru'],
        ['@type' => 'City', 'name' => 'Hyderabad'],
        ['@type' => 'City', 'name' => 'Chennai'],
        ['@type' => 'City', 'name' => 'Pune'],
        ['@type' => 'City', 'name' => 'Mumbai'],
        ['@type' => 'State', 'name' => 'Kerala'],
        ['@type' => 'City', 'name' => 'Kochi'],
        ['@type' => 'State', 'name' => 'Andhra Pradesh'],
        ['@type' => 'City', 'name' => 'Vijayawada'],
        ['@type' => 'City', 'name' => 'Visakhapatnam'],
        ['@type' => 'City', 'name' => 'Guntur'],
        ['@type' => 'City', 'name' => 'Tirupati'],
    ];

    $graph = [
        [
            '@type' => 'HomeAndConstructionBusiness',
            '@id' => $orgId,
            'name' => SITE_NAME,
            'url' => $origin . '/',
            'logo' => nivas_abs_url('/assets/images/invisiline-logo.png'),
            'slogan' => SITE_TAGLINE,
            'image' => nivas_abs_url('/assets/images/hero-invisible-grill.jpg'),
            'description' => 'Invisiline supplies and installs Garware pigeon nets, balcony safety nets, SS 316/304 invisible grills, ceiling cloth hangers, sports nets, bird nets, bird spikes and terrace shade nets all over India — including Bengaluru, Hyderabad, Chennai, Pune, Mumbai and Kerala.',
            'telephone' => '+91-' . SITE_PHONE_RAW,
            'email' => SITE_EMAIL,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => SITE_OFFICE_STREET,
                'addressLocality' => SITE_OFFICE_CITY,
                'addressRegion' => SITE_OFFICE_STATE,
                'addressCountry' => 'IN',
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+91-' . SITE_PHONE_RAW,
                    'email' => SITE_EMAIL,
                    'contactType' => 'sales',
                    'areaServed' => 'IN',
                ],
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+91-' . SITE_PHONE_RAW,
                    'email' => SITE_EMAIL,
                    'contactType' => 'customer service',
                    'areaServed' => 'IN',
                ],
            ],
            'areaServed' => $areas,
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Safety Netting & Invisible Grill Solutions',
                'itemListElement' => $serviceNames,
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $siteId,
            'url' => $origin . '/',
            'name' => SITE_NAME,
            'publisher' => ['@id' => $orgId],
            'inLanguage' => 'en-IN',
        ],
        [
            '@type' => $pageType,
            '@id' => $pageId,
            'url' => $canonical,
            'name' => $seo['title'],
            'description' => $seo['description'],
            'isPartOf' => ['@id' => $siteId],
            'about' => ['@id' => $orgId],
            'inLanguage' => 'en-IN',
            'potentialAction' => [
                '@type' => 'CommunicateAction',
                'name' => 'Request a Free Quotation',
                'target' => nivas_abs_url('/contact-us#quote-estimator'),
            ],
        ],
    ];

    if (!empty($seo['breadcrumbs']) && is_array($seo['breadcrumbs'])) {
        $items = [];
        foreach ($seo['breadcrumbs'] as $index => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['label'],
                'item' => nivas_abs_url($crumb['path']),
            ];
        }
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => $items,
        ];
    }

    if (!empty($seo['service']) && is_array($seo['service'])) {
        $svc = $seo['service'];
        $subOffers = array_map(
            static fn(array $sub): array => [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $sub['title'],
                    'description' => $sub['desc'],
                ],
            ],
            $svc['sub_services'] ?? []
        );

        $graph[] = [
            '@type' => 'Service',
            '@id' => $canonical . '#service',
            'serviceType' => $svc['name'],
            'name' => $svc['headline'],
            'description' => $svc['seo_description'],
            'provider' => ['@id' => $orgId],
            'areaServed' => $areas,
            'url' => $canonical,
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => $svc['name'] . ' Applications',
                'itemListElement' => $subOffers,
            ],
            'potentialAction' => [
                '@type' => 'CommunicateAction',
                'name' => 'Request Quote for ' . $svc['name'],
                'target' => $canonical . '#service-quote',
            ],
        ];
    }

    if (!empty($seo['location']) && is_array($seo['location'])) {
        $loc = $seo['location'];
        $graph[] = [
            '@type' => 'Service',
            '@id' => $canonical . '#local-service',
            'serviceType' => 'Safety Nets, Pigeon Nets & Invisible Grills',
            'name' => $loc['headline'],
            'description' => $loc['seo_description'],
            'provider' => ['@id' => $orgId],
            'areaServed' => [
                '@type' => 'City',
                'name' => $loc['name'],
                'containedInPlace' => [
                    '@type' => 'State',
                    'name' => $loc['state'],
                ],
            ],
            'url' => $canonical,
            'potentialAction' => [
                '@type' => 'CommunicateAction',
                'name' => 'Get Free Quote in ' . $loc['name'],
                'target' => $canonical . '#city-quote',
            ],
        ];
    }

    if (!empty($seo['item_list']) && is_array($seo['item_list'])) {
        $listItems = [];
        foreach ($seo['item_list'] as $idx => $entry) {
            $listItems[] = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $entry['name'],
                'url' => $entry['url'],
            ];
        }
        $graph[] = [
            '@type' => 'ItemList',
            '@id' => $canonical . '#itemlist',
            'itemListElement' => $listItems,
        ];
    }

    if (!empty($seo['faqs']) && is_array($seo['faqs'])) {
        $entities = [];
        foreach ($seo['faqs'] as $faq) {
            $entities[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ];
        }
        if ($entities !== []) {
            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => $canonical . '#faq',
                'mainEntity' => $entities,
            ];
        }
    }

    if (!empty($seo['video']) && is_array($seo['video'])) {
        $vid = $seo['video'];
        $videoObj = [
            '@type' => 'VideoObject',
            '@id' => $canonical . '#awareness-video',
            'name' => $vid['name'],
            'description' => $vid['description'],
            'thumbnailUrl' => [$vid['thumbnail']],
            'contentUrl' => $vid['content_url'],
            'uploadDate' => $vid['upload_date'],
            'inLanguage' => 'en-IN',
            'publisher' => ['@id' => $orgId],
        ];
        if (!empty($vid['duration'])) {
            $videoObj['duration'] = $vid['duration'];
        }
        $graph[] = $videoObj;
    }

    return [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
}

function nivas_render_seo_head(array $seo): void
{
    $title = $seo['title'] ?? (SITE_NAME . ' | ' . SITE_TAGLINE);
    $description = $seo['description'] ?? 'Safety. Protection. Peace of Mind. Complete protection solutions across India — Garware safety nets, pigeon nets, invisible grills, cloth hangers, sports nets & shade nets.';
    $canonical = $seo['canonical'] ?? nivas_abs_url('/');
    $robots = $seo['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $ogType = $seo['og_type'] ?? 'website';
    $ogImage = $seo['og_image'] ?? nivas_abs_url('/assets/images/hero-invisible-grill.jpg');
    $ogImageWidth = (string) ($seo['og_image_width'] ?? '1280');
    $ogImageHeight = (string) ($seo['og_image_height'] ?? '714');
    $ogImageAlt = $seo['og_image_alt'] ?? 'Invisiline safety net and invisible grill architectural installation';
    $keywords = $seo['keywords'] ?? 'Invisiline, safety nets India, pigeon nets India, invisible grills India, safety nets Bengaluru, invisible grills Hyderabad, safety nets Chennai, invisible grills Pune, safety nets Mumbai, safety nets Kerala';
    $geoRegion = $seo['geo_region'] ?? 'IN';
    $geoPlacename = $seo['geo_placename'] ?? 'Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala & All Over India';
    $schema = nivas_build_schema_graph($seo);
    ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta name="keywords" content="<?= e($keywords) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<meta name="googlebot" content="<?= e($robots) ?>">
<meta name="author" content="<?= e(SITE_NAME) ?>">
<meta name="format-detection" content="telephone=yes">
<meta name="theme-color" content="<?= e(THEME_COLOR) ?>">

<!-- Geographic & Local Search Signals -->
<meta name="geo.region" content="<?= e($geoRegion) ?>">
<meta name="geo.placename" content="<?= e($geoPlacename) ?>">
<meta name="coverage" content="<?= e(SITE_COVERAGE) ?>">
<meta name="distribution" content="global">
<meta name="rating" content="general">

<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="en-in" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($canonical) ?>">

<!-- Open Graph & WhatsApp / Facebook Rich Preview -->
<meta property="og:locale" content="en_IN">
<meta property="og:type" content="<?= e($ogType) ?>">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:secure_url" content="<?= e($ogImage) ?>">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="<?= e($ogImageWidth) ?>">
<meta property="og:image:height" content="<?= e($ogImageHeight) ?>">
<meta property="og:image:alt" content="<?= e($ogImageAlt) ?>">
<meta property="business:contact_data:phone_number" content="+91<?= e(SITE_PHONE_RAW) ?>">
<meta property="business:contact_data:email" content="<?= e(SITE_EMAIL) ?>">
<meta property="business:contact_data:locality" content="<?= e(SITE_OFFICE_CITY) ?>">
<meta property="business:contact_data:region" content="<?= e(SITE_OFFICE_STATE) ?>">
<meta property="business:contact_data:country_name" content="India">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($description) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<meta name="twitter:image:alt" content="<?= e($ogImageAlt) ?>">

<!-- Icons & Manifest -->
<link rel="icon" href="<?= e(nivas_asset('favicon.ico')) ?>" sizes="16x16 32x32 48x48">
<link rel="icon" type="image/png" sizes="16x16" href="<?= e(nivas_asset('assets/images/favicon-16x16.png')) ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e(nivas_asset('assets/images/favicon-32x32.png')) ?>">
<link rel="icon" type="image/png" sizes="48x48" href="<?= e(nivas_asset('assets/images/favicon-48x48.png')) ?>">
<link rel="icon" type="image/png" sizes="96x96" href="<?= e(nivas_asset('assets/images/favicon-96x96.png')) ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= e(nivas_asset('assets/images/icon-192x192.png')) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= e(nivas_asset('assets/images/apple-touch-icon.png')) ?>">
<link rel="manifest" href="<?= e(nivas_url('/site.webmanifest')) ?>">
<meta name="apple-mobile-web-app-title" content="<?= e(SITE_NAME) ?>">
<meta name="application-name" content="<?= e(SITE_NAME) ?>">
<meta name="msapplication-TileColor" content="<?= e(THEME_COLOR) ?>">
<meta name="msapplication-TileImage" content="<?= e(nivas_asset('assets/images/mstile-150x150.png')) ?>">
<meta name="msapplication-config" content="<?= e(nivas_url('/browserconfig.xml')) ?>">

<!-- Typography & Styles -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
<!-- Styles & Motion Progressive Class -->
<script>document.documentElement.classList.add('js-anim-ready');</script>
<link rel="stylesheet" href="<?= e(nivas_asset('assets/css/style.css')) ?>">

<!-- Structured Data JSON-LD -->
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?php
}
