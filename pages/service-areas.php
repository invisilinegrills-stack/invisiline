<?php
declare(strict_types=1);

$locations = nivas_locations();
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">All-India Pan-India Coverage</span>
    <h1>Service Areas Across India</h1>
    <p class="hero-lead">Invisiline provides safety nets, pigeon nets, SS invisible grills and shade solutions all over India — focusing on Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala &amp; Andhra Pradesh.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="location-cards-grid">
      <?php $idx = 0; foreach ($locations as $loc): ?>
        <article class="location-card" data-reveal="up" style="--delay: <?= ($idx % 3) * 80 ?>ms;">
          <span class="loc-region"><?= e($loc['region']) ?> &bull; <?= e($loc['state']) ?></span>
          <h2><a href="<?= e(nivas_url('/locations/' . $loc['slug'])) ?>"><?= e($loc['name']) ?></a></h2>
          <p><?= e($loc['intro']) ?></p>
          <p class="loc-areas"><strong>Key Localities:</strong> <?= e(implode(', ', array_slice($loc['areas_covered'], 0, 5))) ?> &amp; surrounding areas</p>
          <a class="card-link" href="<?= e(nivas_url('/locations/' . $loc['slug'])) ?>">
            Explore <?= e($loc['name']) ?> Solutions <?= nivas_icon('arrow', 'icon-xs') ?>
          </a>
        </article>
      <?php $idx++; endforeach; ?>
    </div>
  </div>
</section>
