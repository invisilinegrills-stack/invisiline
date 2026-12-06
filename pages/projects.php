<?php
declare(strict_types=1);

$services = nivas_services();
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">Showcase &amp; Installation Styles</span>
    <h1>Representative Protection &amp; Grill Installations</h1>
    <p class="hero-lead">Explore clean installation styles across our eight service categories. Request real site-visit samples or share your balcony photos for a custom quote.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="gallery-notice">
      <strong>Note on Showcase Images:</strong> Images below represent clean architectural installation styles for each solution category. During consultation or site visits, we also share recent on-site installation photos matching your property type and material choice.
    </div>

    <div class="filter-tabs" role="tablist" aria-label="Filter gallery by service category">
      <button type="button" class="filter-btn is-active" data-filter="all">All Categories (8)</button>
      <?php foreach ($services as $svc): ?>
        <button type="button" class="filter-btn" data-filter="<?= e($svc['slug']) ?>"><?= e($svc['short_name']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="gallery-grid" data-gallery-grid>
      <?php $idx = 0; foreach ($services as $svc): ?>
        <article class="gallery-card" data-category="<?= e($svc['slug']) ?>" data-reveal="up" style="--delay: <?= ($idx % 3) * 80 ?>ms;">
          <div class="gallery-media">
            <img
              src="<?= e(nivas_asset($svc['image'])) ?>"
              alt="<?= e($svc['image_alt']) ?>"
              width="800"
              height="597"
              loading="lazy"
            >
            <span class="gallery-tag"><?= e($svc['name']) ?></span>
          </div>
          <div class="gallery-body">
            <h2><?= e($svc['headline']) ?></h2>
            <p><?= e($svc['tagline']) ?></p>
            <div class="gallery-meta">
              <span><strong>Key Apps:</strong> <?= e(implode(', ', array_map(static fn($s) => $s['title'], array_slice($svc['sub_services'], 0, 2)))) ?></span>
            </div>
            <div class="btn-row">
              <a class="card-link" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">View Specs <?= nivas_icon('arrow', 'icon-xs') ?></a>
              <a class="card-link" href="<?= e(nivas_whatsapp_link('Hello Invisiline, I saw the ' . $svc['name'] . ' showcase and want a similar quote.')) ?>" target="_blank" rel="noopener noreferrer">Enquire</a>
            </div>
          </div>
        </article>
      <?php $idx++; endforeach; ?>
    </div>
  </div>
</section>
