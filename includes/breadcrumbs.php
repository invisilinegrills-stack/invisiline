<?php
declare(strict_types=1);

/**
 * Accessible breadcrumb navigation matching Schema.org BreadcrumbList.
 */
function nivas_render_breadcrumbs(array $breadcrumbs): void
{
    if ($breadcrumbs === []) {
        return;
    }
    $total = count($breadcrumbs);
    ?>
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <?php foreach ($breadcrumbs as $index => $crumb): ?>
          <li>
            <?php if ($index < $total - 1): ?>
              <a href="<?= e(nivas_url($crumb['path'])) ?>"><?= e($crumb['label']) ?></a>
              <span class="crumb-sep" aria-hidden="true">/</span>
            <?php else: ?>
              <span aria-current="page"><?= e($crumb['label']) ?></span>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </nav>
    <?php
}
