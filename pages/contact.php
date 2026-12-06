<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/quote_widget.php';
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">Contact &amp; Free Estimates</span>
    <h1>Contact Invisiline</h1>
    <p class="hero-lead">Request material supply, installation-only support, or complete turnkey project quotations all over India (Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala &amp; nationwide).</p>
  </div>
</section>

<section class="section">
  <div class="container contact-split">
    <div class="contact-side-info" data-reveal="left">
      <h2>Direct Business Details</h2>
      <p>Share your property type, city and approximate measurements to receive clear material recommendations and a transparent estimate.</p>

      <div class="info-cards">
        <div class="info-row">
          <span class="info-icon"><?= nivas_icon('phone', 'icon-sm') ?></span>
          <div>
            <strong>Call / WhatsApp</strong>
            <a href="<?= e(nivas_tel_link()) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a>
          </div>
        </div>
        <div class="info-row">
          <span class="info-icon"><?= nivas_icon('mail', 'icon-sm') ?></span>
          <div>
            <strong>Email Address</strong>
            <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
          </div>
        </div>
        <div class="info-row">
          <span class="info-icon"><?= nivas_icon('map', 'icon-sm') ?></span>
          <div>
            <strong>Physical Office</strong>
            <span><?= e(SITE_OFFICE_FULL) ?></span>
          </div>
        </div>
        <div class="info-row">
          <span class="info-icon"><?= nivas_icon('shield', 'icon-sm') ?></span>
          <div>
            <strong>Service Coverage</strong>
            <span><?= e(SITE_COVERAGE) ?></span>
          </div>
        </div>
      </div>

      <div class="note-box">
        <strong>Work Types Supported:</strong>
        <ul class="mini-check" style="margin-top:0.5rem;">
          <li>Material Supply Only (Garware HDPE, Nylon, SS Grills, Spikes)</li>
          <li>Installation-Only Labour Support</li>
          <li>Complete Turnkey Material + Installation</li>
        </ul>
      </div>
    </div>

    <div data-reveal="right">
      <?php nivas_render_quote_widget($enquiryResult); ?>
    </div>
  </div>
</section>
