<?php
declare(strict_types=1);
?>
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Error 404</span>
    <h1>Page Not Found</h1>
    <p class="hero-lead">The page you requested may have moved or does not exist. Explore our services or request a quote below.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="text-align: center; max-width: 680px;">
    <h2>Helpful Links</h2>
    <div class="btn-row" style="justify-content: center; margin-top: 1.5rem;">
      <a class="btn btn-green" href="<?= e(nivas_url('/')) ?>">Return Home</a>
      <a class="btn btn-gold" href="<?= e(nivas_url('/services')) ?>">Explore All 8 Services</a>
      <a class="btn btn-outline-green" href="<?= e(nivas_url('/contact-us')) ?>">Request Free Quote</a>
    </div>
  </div>
</section>
