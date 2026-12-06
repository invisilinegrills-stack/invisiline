<?php
declare(strict_types=1);

$servicesList = nivas_services();
$topCities = ['bengaluru', 'hyderabad', 'chennai', 'pune', 'mumbai', 'kerala'];
$allLocations = nivas_locations();
?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="footer-brand-badge" href="<?= e(nivas_url('/')) ?>" aria-label="Invisiline Homepage">
          <img
            class="footer-logo-img"
            src="<?= e(nivas_asset('assets/images/invisiline-logo.png')) ?>"
            alt="Invisiline — Safety. Protection. Peace of Mind."
            width="640"
            height="137"
            loading="lazy"
          >
        </a>
        <p class="footer-motto"><?= e(SITE_MOTTO) ?></p>
        <p class="footer-desc">
          Pan-India residential, commercial and institutional protection solutions using Garware and quality-vetted netting, SS 316/304 invisible grills, cloth hangers and shade nets.
        </p>
        <p class="footer-work-modes">
          <strong>Work Options:</strong> Material Supply &bull; Installation Only &bull; Complete Turnkey
        </p>
      </div>

      <div>
        <h3>Our Services</h3>
        <ul class="footer-links">
          <?php foreach ($servicesList as $svc): ?>
            <li><a href="<?= e(nivas_url('/services/' . $svc['slug'])) ?>"><?= e($svc['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h3>Service Locations</h3>
        <ul class="footer-links">
          <?php foreach ($topCities as $citySlug): if (isset($allLocations[$citySlug])): ?>
            <li><a href="<?= e(nivas_url('/locations/' . $citySlug)) ?>"><?= e($allLocations[$citySlug]['name']) ?></a></li>
          <?php endif; endforeach; ?>
          <li><a href="<?= e(nivas_url('/service-areas')) ?>">All India Service Locations &rarr;</a></li>
        </ul>
      </div>

      <div>
        <h3>Quick Links &amp; Contact</h3>
        <ul class="footer-links">
          <li><a href="<?= e(nivas_url('/about-us')) ?>">About Us</a></li>
          <li><a href="<?= e(nivas_url('/materials')) ?>">Materials &amp; Specifications</a></li>
          <li><a href="<?= e(nivas_url('/projects')) ?>">Projects &amp; Gallery</a></li>
          <li><a href="<?= e(nivas_url('/faqs')) ?>">FAQs</a></li>
          <li><a href="<?= e(nivas_url('/contact-us')) ?>">Contact &amp; Free Quote</a></li>
        </ul>
        <div class="footer-contact-meta">
          <p><a href="<?= e(nivas_tel_link()) ?>"><?= e(SITE_PHONE_DISPLAY) ?></a></p>
          <p><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
          <p>Office: <?= e(SITE_OFFICE_FULL) ?></p>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= e(date('Y')) ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
      <p class="footer-credit">
        <span>Designed by</span>
        <a class="footer-credit-link" href="https://irasofttech.in" target="_blank" rel="noopener noreferrer" aria-label="Designed by IraSoft Technologies (irasofttech.in)">
          <span class="footer-credit-badge">
            <img
              src="<?= e(nivas_asset('assets/images/irasofttech-logo.png')) ?>"
              alt="IraSoft Technologies"
              width="260"
              height="166"
              loading="lazy"
            >
          </span>
          <span>irasofttech.in</span>
        </a>
      </p>
      <div class="footer-legal">
        <a href="<?= e(nivas_url('/privacy-policy')) ?>">Privacy Policy</a>
        <a href="<?= e(nivas_url('/terms-and-conditions')) ?>">Terms &amp; Conditions</a>
        <a href="<?= e(nivas_url('/sitemap.xml')) ?>">Sitemap</a>
      </div>
    </div>
  </div>
</footer>

<div class="floating-actions" aria-label="Quick Contact Buttons">
  <a class="fab-call" href="<?= e(nivas_tel_link()) ?>" aria-label="Call Invisiline">
    <?= nivas_icon('phone', 'icon-sm') ?>
    <span>Call</span>
  </a>
  <a class="fab-wa" href="<?= e(nivas_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    <?= nivas_icon('whatsapp', 'icon-sm') ?>
    <span>WhatsApp Quote</span>
  </a>
</div>

<script src="<?= e(nivas_asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
