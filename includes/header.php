<?php
declare(strict_types=1);

/**
 * Shared HTML5 <head>, utility bar, and responsive navigation header.
 * Expects $seo (array) and $activeNav (string) in scope.
 */
$seo = $seo ?? [];
$activeNav = $activeNav ?? '';
$servicesList = nivas_services();
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<?php nivas_render_seo_head($seo); ?>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>

<div class="top-utility">
  <div class="container utility-inner">
    <div class="utility-left">
      <span class="utility-item">
        <?= nivas_icon('map', 'icon-xs') ?>
        <span><strong><?= e(SITE_MOTTO) ?></strong> &bull; Bengaluru, Hyderabad, Chennai, Pune, Mumbai &amp; Kerala</span>
      </span>
      <span class="utility-sep" aria-hidden="true">|</span>
      <span class="utility-item">Material Supply &bull; Installation &bull; Complete Turnkey</span>
    </div>
    <div class="utility-right">
      <a class="utility-link" href="<?= e(nivas_tel_link()) ?>">
        <?= nivas_icon('phone', 'icon-xs') ?>
        <span><?= e(SITE_PHONE_DISPLAY) ?></span>
      </a>
      <a class="utility-link utility-mail" href="mailto:<?= e(SITE_EMAIL) ?>">
        <?= nivas_icon('mail', 'icon-xs') ?>
        <span><?= e(SITE_EMAIL) ?></span>
      </a>
    </div>
  </div>
</div>

<header class="site-header" id="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(nivas_url('/')) ?>" aria-label="Invisiline — Safety. Protection. Peace of Mind.">
      <img
        class="brand-logo-img"
        src="<?= e(nivas_asset('assets/images/invisiline-logo.png')) ?>"
        alt="Invisiline — Safety. Protection. Peace of Mind."
        width="640"
        height="137"
      >
    </a>

    <button class="menu-toggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="primary-nav">
      <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
    </button>

    <nav class="main-nav" id="primary-nav" aria-label="Primary navigation">
      <a href="<?= e(nivas_url('/')) ?>"<?= $activeNav === 'home' ? ' aria-current="page" class="is-active"' : '' ?>>Home</a>
      <a href="<?= e(nivas_url('/about-us')) ?>"<?= $activeNav === 'about' ? ' aria-current="page" class="is-active"' : '' ?>>About Us</a>

      <div class="nav-dropdown">
        <a href="<?= e(nivas_url('/services')) ?>" class="nav-dropdown-trigger<?= $activeNav === 'services' ? ' is-active' : '' ?>"<?= $activeNav === 'services' ? ' aria-current="page"' : '' ?>>
          Services
          <svg class="chevron-icon" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </a>
        <div class="dropdown-menu" role="menu">
          <?php foreach ($servicesList as $svc): ?>
            <a role="menuitem" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">
              <span class="dropdown-icon"><?= nivas_icon($svc['icon'], 'icon-sm') ?></span>
              <span>
                <strong><?= e($svc['name']) ?></strong>
                <small><?= e($svc['short_name'] === 'Invisible Grills' ? 'SS 316 & 304 Cables' : 'Supply & Installation') ?></small>
              </span>
            </a>
          <?php endforeach; ?>
          <a role="menuitem" class="dropdown-all" href="<?= e(nivas_url('/services')) ?>">View All 8 Solutions &rarr;</a>
        </div>
      </div>

      <a href="<?= e(nivas_url('/materials')) ?>"<?= $activeNav === 'materials' ? ' aria-current="page" class="is-active"' : '' ?>>Materials</a>
      <a href="<?= e(nivas_url('/projects')) ?>"<?= $activeNav === 'projects' ? ' aria-current="page" class="is-active"' : '' ?>>Projects</a>
      <a href="<?= e(nivas_url('/service-areas')) ?>"<?= $activeNav === 'areas' ? ' aria-current="page" class="is-active"' : '' ?>>Locations</a>
      <a href="<?= e(nivas_url('/faqs')) ?>"<?= $activeNav === 'faqs' ? ' aria-current="page" class="is-active"' : '' ?>>FAQs</a>
      <a href="<?= e(nivas_url('/contact-us')) ?>"<?= $activeNav === 'contact' ? ' aria-current="page" class="is-active"' : '' ?>>Contact</a>

      <div class="mobile-nav-ctas">
        <a class="btn btn-gold" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Get a Free Quote</a>
        <a class="btn btn-green" href="<?= e(nivas_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
      </div>
    </nav>

    <div class="header-actions">
      <a class="btn btn-gold btn-sm" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Get a Free Quote</a>
    </div>
  </div>
</header>

<main id="main-content" role="main">
