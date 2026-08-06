<?php /* Visual breadcrumb trail. Expects: $crumbs = [ [label, href-or-null], ... ].
         (BreadcrumbList JSON-LD is emitted separately via $structuredData.) */ ?>
<nav class="zl-crumbs" aria-label="Breadcrumb">
  <?php foreach ($crumbs as $i => $c): ?>
    <?php if ($i > 0): ?><span class="zl-crumbs-sep" aria-hidden="true">&rsaquo;</span><?php endif; ?>
    <?php if ($c[1]): ?>
      <a href="<?= e($c[1]) ?>"><?= e($c[0]) ?></a>
    <?php else: ?>
      <span aria-current="page"><?= e($c[0]) ?></span>
    <?php endif; ?>
  <?php endforeach; ?>
</nav>
