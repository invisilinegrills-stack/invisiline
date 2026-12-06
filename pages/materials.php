<?php
declare(strict_types=1);

$specs = nivas_material_specs();
?>
<section class="page-hero">
  <div class="container">
    <?php nivas_render_breadcrumbs($seo['breadcrumbs'] ?? []); ?>
    <span class="eyebrow">Materials &amp; Technical Transparency</span>
    <h1>Garware Materials, Stainless Grills &amp; Product Grades</h1>
    <p class="hero-lead">Clear comparisons across net materials, stainless steel cable grades, mounting hardware and honest product-specific warranty policies.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Material Comparison</span>
      <h2>Matching Every Opening to the Right Material</h2>
      <p>Instead of one-size-fits-all claims, we specify materials based on sunlight, coastal humidity, required tensile resistance and installation span.</p>
    </div>

    <div class="table-wrap">
      <table class="spec-table">
        <thead>
          <tr>
            <th>Material / Component</th>
            <th>Category</th>
            <th>Key Properties</th>
            <th>Primary Applications</th>
            <th>Warranty Basis</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($specs as $row): ?>
            <tr>
              <td><strong><?= e($row['material']) ?></strong></td>
              <td><?= e($row['category']) ?></td>
              <td><?= e($row['attributes']) ?></td>
              <td><?= e($row['applications']) ?></td>
              <td><?= e($row['warranty_note']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container split-panel">
    <div class="split-card" data-reveal="left">
      <span class="eyebrow">Warranty Policy</span>
      <h2>Product-Specific Warranties — Not Confusing Blanket Claims</h2>
      <p>Many competitor sites simultaneously claim 3-year, 5-year and 10+ year guarantees across every service without clarification. In reality, durability varies between nylon, UV-stabilized Garware HDPE, coastal SS 316 cables and inland SS 304 tracks.</p>
      <ul class="check-list">
        <li><strong>Garware &amp; Quality-Vetted Batches</strong><span>We specify the exact net brand/grade and twine thickness on your written quotation.</span></li>
        <li><strong>Coastal vs. Inland Hardware</strong><span>For humid coastal and heavy-monsoon hubs like Mumbai, Chennai, Kerala or Visakhapatnam, SS 316 cables and stainless anchors are advised over basic hardware.</span></li>
        <li><strong>Clear Quotation Terms</strong><span>Applicable material and workmanship coverage periods are stated clearly for each product before order confirmation.</span></li>
      </ul>
    </div>

    <div class="split-card" data-reveal="right">
      <span class="eyebrow">Safety &amp; Product Integrity</span>
      <h2>Choosing Between Net Categories Responsibly</h2>
      <ul class="check-list">
        <li><strong>Pigeon vs. Bird Exclusion</strong><span>Standard pigeon netting blocks pigeons cleanly; tighter aperture bird nets are used where sparrows or small birds enter ducts and warehouses.</span></li>
        <li><strong>Balcony Safety vs. Fall-Arrest Standards</strong><span>Residential balcony and child safety nets reduce accidental fall risk and enclose open spaces, but should not be treated as certified industrial fall-arrest equipment unless specifically certified for that compliance standard.</span></li>
        <li><strong>Bird Spikes vs. Netting</strong><span>Spikes prevent birds from perching on narrow ledges; enclosed balconies require netting to prevent entry altogether.</span></li>
      </ul>
      <a class="btn btn-green" href="<?= e(nivas_url('/contact-us#quote-estimator')) ?>">Discuss Materials With Our Team</a>
    </div>
  </div>
</section>
