<?php
declare(strict_types=1);

$legalType = $legalType ?? 'privacy';
$isPrivacy = ($legalType === 'privacy');
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">Legal Information</span>
    <h1><?= $isPrivacy ? 'Privacy Policy' : 'Terms &amp; Conditions' ?></h1>
    <p class="hero-lead">Effective Date: <?= e(date('F Y')) ?> &bull; <?= e(SITE_NAME) ?></p>
  </div>
</section>

<section class="section">
  <div class="container legal-content">
    <?php if ($isPrivacy): ?>
      <h2>1. Information We Collect</h2>
      <p>When you submit a quotation or enquiry form on <?= e(SITE_NAME) ?>, we collect only the contact details and project specifications you choose to provide — such as your name, phone number, optional email address, service selection, property city, approximate opening dimensions and optional uploaded site photographs.</p>

      <h2>2. How We Use Your Information</h2>
      <p>Your information is used strictly to evaluate your protection/installation requirement, prepare an accurate quotation, coordinate site inspection or material dispatch, and communicate with you via phone, email or WhatsApp at your request.</p>

      <h2>3. Data Protection &amp; Retention</h2>
      <p>Enquiry records and uploaded site photos are stored securely for project coordination and are never sold, rented or shared with unrelated third-party marketers.</p>

      <h2>4. Contact Regarding Your Data</h2>
      <p>To request updates or deletion of your enquiry records, email <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a> or call <a href="<?= e(nivas_tel_link()) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a>.</p>
    <?php else: ?>
      <h2>1. Quotations &amp; Site Measurements</h2>
      <p>Estimates generated online or over initial phone discussions are indicative until exact opening dimensions, structural mounting surface conditions and material grades are confirmed in a final written quotation.</p>

      <h2>2. Work Engagement Options</h2>
      <p><?= e(SITE_NAME) ?> undertakes material-only supply, installation-only support and complete material-plus-installation contracts. Scope, site readiness and hardware inclusions are detailed per order.</p>

      <h2>3. Material Warranties</h2>
      <p>Product warranties vary depending on the chosen material brand/grade (such as Garware HDPE, nylon twine, SS 316 vs SS 304 cables, polycarbonate spikes or shade cloth GSM), UV exposure and site environment. Exact warranty terms applicable to your order are specified in your quotation.</p>

      <h2>4. Safety &amp; Intended Application Notice</h2>
      <p>Residential balcony safety nets and pigeon nets are designed as protective architectural barriers for residential/commercial openings and should not be assumed equivalent to certified industrial OSHA/IS fall-arrest systems unless explicitly engineered, tested and documented as such.</p>
    <?php endif; ?>
  </div>
</section>
