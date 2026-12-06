<?php
declare(strict_types=1);
$services = nivas_services();
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">All 8 Solutions</span>
    <h1>Safety Nets, Invisible Grills &amp; Protection Services</h1>
    <p class="hero-lead">Select any service below to explore sub-applications, Garware &amp; SS material options, installation workflow and FAQs.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="service-grid">
      <?php $idx = 0; foreach ($services as $svc): ?>
        <article class="service-card" data-reveal="up" style="--delay: <?= ($idx % 4) * 80 ?>ms;">
          <a class="service-thumb" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">
            <img
              src="<?= e(nivas_asset($svc['image'])) ?>"
              alt="<?= e($svc['image_alt']) ?>"
              width="800"
              height="597"
              loading="lazy"
              decoding="async"
            >
            <span class="service-badge"><?= nivas_icon($svc['icon'], 'icon-sm') ?></span>
          </a>
          <div class="service-body">
            <h2><a href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>"><?= e($svc['name']) ?></a></h2>
            <p><?= e($svc['summary']) ?></p>
            <ul class="mini-subs">
              <?php foreach (array_slice($svc['sub_services'], 0, 4) as $sub): ?>
                <li><?= e($sub['title']) ?></li>
              <?php endforeach; ?>
            </ul>
            <a class="card-link" href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>">
              View Full <?= e($svc['short_name']) ?> Details <?= nivas_icon('arrow', 'icon-xs') ?>
            </a>
          </div>
        </article>
      <?php $idx++; endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container cta-banner">
    <div>
      <h2>Need Material Only, Installation Only, or Both?</h2>
      <p>Share your opening dimensions and city for a clear, non-binding quotation on any combination of services.</p>
    </div>
    <div class="btn-row">
      <a class="btn btn-gold" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Launch Quote Estimator</a>
      <a class="btn btn-green" href="<?= e(nivas_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Now</a>
    </div>
  </div>
</section>
