<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/quote_widget.php';

/** @var array $service */
$allServices = nivas_services();
$waSvcMsg = 'Hello Invisiline, I would like a free quote for ' . $service['name'] . '.';
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <div class="service-hero-grid">
      <div>
        <span class="eyebrow">Invisiline Service</span>
        <h1><?= e($service['headline']) ?></h1>
        <p class="hero-lead"><?= e($service['tagline']) ?></p>
        <div class="hero-actions">
          <a class="btn btn-gold" href="#service-quote">Get <?= e($service['short_name']) ?> Quote</a>
          <a class="btn btn-outline-light" href="<?= e(nivas_whatsapp_link($waSvcMsg)) ?>" target="_blank" rel="noopener noreferrer">
            <?= nivas_icon('whatsapp', 'icon-sm') ?>
            WhatsApp Enquiry
          </a>
        </div>
      </div>
      <div class="service-hero-photo">
        <img
          src="<?= e(nivas_asset($service['image'])) ?>"
          alt="<?= e($service['image_alt']) ?>"
          width="800"
          height="597"
          fetchpriority="high"
        >
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container detail-layout">
    <article class="detail-main">
      <h2>Overview &amp; Benefits</h2>
      <p><?= e($service['summary']) ?></p>
      <?php foreach ($service['overview_paragraphs'] as $para): ?>
        <p><?= e($para) ?></p>
      <?php endforeach; ?>

      <ul class="highlight-grid">
        <?php foreach ($service['highlights'] as $hl): ?>
          <li><?= nivas_icon('check', 'icon-xs') ?> <span><?= e($hl) ?></span></li>
        <?php endforeach; ?>
      </ul>

      <?php if ($service['slug'] === 'safety-nets'): ?>
        <div class="safety-callout">
          <strong>Important Technical Disclaimer:</strong> Standard residential balcony and children safety nets are protective enclosures designed to reduce accidental fall risk and restrict openings. They should not be assumed equivalent to certified industrial OSHA/IS fall-arrest systems unless explicitly engineered and certified for that purpose.
        </div>
      <?php elseif ($service['slug'] === 'bird-spikes'): ?>
        <div class="safety-callout">
          <strong>Product Guidance:</strong> Bird spikes are perimeter landing deterrents for ledges and parapets. For fully enclosed spaces like open balconies or AC alcoves where complete exclusion is required, <a href="<?= e(nivas_url('/services/pigeon-nets')) ?>">Pigeon Nets</a> or <a href="<?= e(nivas_url('/services/bird-nets')) ?>">Bird Nets</a> remain the primary solution.
        </div>
      <?php endif; ?>

      <h2>Where We Install <?= e($service['name']) ?></h2>
      <div class="subservice-grid">
        <?php foreach ($service['sub_services'] as $sIdx => $sub): ?>
          <div class="subservice-card" data-reveal="up" style="--delay: <?= ($sIdx % 2) * 80 ?>ms;">
            <h3><?= e($sub['title']) ?></h3>
            <p><?= e($sub['desc']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <h2>Recommended Material &amp; Hardware Options</h2>
      <div class="table-wrap">
        <table class="spec-table">
          <thead>
            <tr>
              <th>Material / Option</th>
              <th>Key Characteristics</th>
              <th>Best Application</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($service['materials'] as $mat): ?>
              <tr>
                <td><strong><?= e($mat['name']) ?></strong></td>
                <td><?= e($mat['spec']) ?></td>
                <td><?= e($mat['best_for']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <h2>Installation &amp; Supply Process</h2>
      <div class="steps-grid steps-4">
        <?php foreach ($service['process'] as $pIdx => $st): ?>
          <div class="step-card" data-reveal="up" style="--delay: <?= $pIdx * 80 ?>ms;">
            <span class="step-num"><?= e($st['step']) ?></span>
            <h3><?= e($st['title']) ?></h3>
            <p><?= e($st['desc']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <h2><?= e($service['name']) ?> FAQs</h2>
      <div class="faq-list" data-faq-accordion>
        <?php foreach ($service['faqs'] as $idx => $faq): ?>
          <details class="faq-item"<?= $idx === 0 ? ' open' : '' ?>>
            <summary><?= e($faq['q']) ?></summary>
            <div class="faq-answer"><p><?= e($faq['a']) ?></p></div>
          </details>
        <?php endforeach; ?>
      </div>
    </article>

    <aside class="detail-sidebar">
      <div class="sidebar-card">
        <h3>All Protection Services</h3>
        <ul class="sidebar-nav">
          <?php foreach ($allServices as $item): ?>
            <li>
              <a href="<?= e(nivas_url('/services/' . $item['slug'])) ?>"<?= $item['slug'] === $service['slug'] ? ' class="is-current" aria-current="page"' : '' ?>>
                <?= nivas_icon($item['icon'], 'icon-xs') ?>
                <span><?= e($item['name']) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="sidebar-card sidebar-highlight">
        <h3>Service Modes Available</h3>
        <ul class="mini-check">
          <li>Material Supply Only</li>
          <li>Installation Only</li>
          <li>Material + Installation</li>
        </ul>
        <p class="small-muted">Pan-India service across Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala &amp; nationwide. Product warranty details provided per written quote.</p>
        <a class="btn btn-gold btn-full" href="<?= e(nivas_whatsapp_link($waSvcMsg)) ?>" target="_blank" rel="noopener noreferrer">
          <?= nivas_icon('whatsapp', 'icon-sm') ?>
          Chat on WhatsApp
        </a>
      </div>

      <div class="sidebar-card">
        <h3>Related Solutions</h3>
        <ul class="related-links">
          <?php foreach ($service['related'] as $relSlug): if (isset($allServices[$relSlug])): ?>
            <li><a href="<?= e(nivas_url('/services/' . $relSlug)) ?>"><?= e($allServices[$relSlug]['name']) ?> &rarr;</a></li>
          <?php endif; endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>

<section class="section section-soft" id="service-quote">
  <div class="container narrow-quote">
    <?php nivas_render_quote_widget($enquiryResult, $service['name']); ?>
  </div>
</section>
