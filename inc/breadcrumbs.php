<?php /* Expects: $crumbs = [ [label, href-or-null], ... ]. */ ?>
<nav class="crumbs" aria-label="Breadcrumb">
  <ol>
    <?php foreach ($crumbs as $c): ?>
    <li><?php if ($c[1]): ?><a href="<?= e($c[1]) ?>"><?= e($c[0]) ?></a><?php else: ?><span aria-current="page"><?= e($c[0]) ?></span><?php endif; ?></li>
    <?php endforeach; ?>
  </ol>
</nav>
