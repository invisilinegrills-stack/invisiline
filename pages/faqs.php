<?php
declare(strict_types=1);

$faqs = nivas_faqs();
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">Knowledge Base</span>
    <h1>Frequently Asked Questions</h1>
    <p class="hero-lead">Clear, straightforward answers on net differences, invisible grill cable grades, pricing factors, warranties and service coverage.</p>
  </div>
</section>

<section class="section">
  <div class="container narrow-faq">
    <div class="faq-list" data-faq-accordion>
      <?php foreach ($faqs as $idx => $faq): ?>
        <details class="faq-item"<?= $idx < 2 ? ' open' : '' ?>>
          <summary>
            <span class="faq-cat"><?= e($faq['category']) ?></span>
            <span><?= e($faq['q']) ?></span>
          </summary>
          <div class="faq-answer"><p><?= e($faq['a']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>

    <div class="cta-banner" style="margin-top: 3rem;">
      <div>
        <h2>Still Have a Question About Your Balcony or Site?</h2>
        <p>Send us a photo of your opening on WhatsApp or request a tailored consultation.</p>
      </div>
      <div class="btn-row">
        <a class="btn btn-gold" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Ask via Quote Form</a>
        <a class="btn btn-green" href="<?= e(nivas_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp <?= e(SITE_PHONE_DISPLAY) ?></a>
      </div>
    </div>
  </div>
</section>
