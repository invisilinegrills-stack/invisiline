<?php
declare(strict_types=1);
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">About Invisiline &bull; <?= e(SITE_TAGLINE) ?></span>
    <h1><?= e(SITE_MOTTO) ?></h1>
    <p class="hero-lead">Serving residential apartments, independent homes, institutions and commercial spaces all over India — Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala &amp; nationwide.</p>
  </div>
</section>

<section class="section">
  <div class="container split-panel">
    <div class="split-copy" data-reveal="left">
      <h2>Who We Are</h2>
      <p><strong>Invisiline</strong> specializes in residential, commercial and institutional protection installations — covering pigeon nets, children &amp; balcony safety nets, stainless-steel invisible grills, ceiling cloth hangers, sports practice nets, bird exclusion nets, bird spikes and terrace shade nets.</p>
      <p>Operating from our office in <strong>Yeshwanthpur, Bengaluru</strong> with pan-India coordination across <strong>Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala, Andhra Pradesh</strong> and other cities nationwide, we help homeowners, apartment associations, schools and contractors select the exact grade of Garware or stainless material for each opening.</p>
      <h3>What Sets Our Approach Apart</h3>
      <ul class="check-list">
        <li><strong>Zero Guesswork Grades</strong><span>We explain the real difference between pigeon nets, tighter bird nets and heavy balcony safety nets before quoting.</span></li>
        <li><strong>Three Flexible Work Models</strong><span>Material supply only, installation-only labour, or complete material + installation turnkey execution.</span></li>
        <li><strong>Honest Specification &amp; Warranty Policy</strong><span>We never bundle misleading universal warranties — each product quotation lists exact material grades and applicable terms.</span></li>
        <li><strong>Respectful Workmanship</strong><span>Clean perimeter anchoring, tidy cable tensioning and accessible AC/utility cutouts.</span></li>
      </ul>
    </div>

    <div class="split-card" data-reveal="right">
      <img
        class="rounded-img"
        src="<?= e(nivas_asset('assets/images/invisiline-brand-banner.jpg')) ?>"
        alt="Invisiline — Safety. Protection. Peace of Mind. Complete Protection Solutions Across India"
        width="1024"
        height="348"
        style="aspect-ratio: auto; object-fit: contain; background: #fff; padding: 0.6rem; border: 1px solid var(--line);"
        loading="lazy"
      >
      <div class="office-summary">
        <h3>Business Details</h3>
        <p><strong>Office:</strong> <?= e(SITE_OFFICE_FULL) ?></p>
        <p><strong>Service Region:</strong> <?= e(SITE_COVERAGE) ?></p>
        <p><strong>Phone / WhatsApp:</strong> <a href="<?= e(nivas_tel_link()) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a></p>
        <p><strong>Email:</strong> <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
        <div class="btn-row">
          <a class="btn btn-green" href="<?= e(nivas_url('/contact-us')) ?>">Request Free Quote</a>
          <a class="btn btn-gold" href="<?= e(nivas_url('/services')) ?>">Browse Services</a>
        </div>
      </div>
    </div>
  </div>
</section>
