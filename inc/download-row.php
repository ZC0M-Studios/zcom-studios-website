<?php /* Downloads listing row. Expects: $item (folder item).
         The download button only appears once the file named by "entry"
         actually exists in the item folder; until then the row shows the
         item's status (e.g. COMING SOON) so nothing links into a 404. */
$rel  = !empty($item['meta']['entry']) ? ltrim($item['meta']['entry'], '/') : null;
$file = $rel && is_file($item['path'] . '/' . $rel) ? '/' . $item['webdir'] . '/' . $rel : null;
$ver  = $item['meta']['version'] ?? '';
?>
<div class="zl-tool zl-dl">
  <a class="zl-tool-name" href="/<?= e(url_item($item)) ?>"><?= e($item['title']) ?></a>
  <p class="zl-tool-desc"><?= e($item['excerpt']) ?></p>
  <span class="zl-dl-meta">
    <?php if ($ver !== ''): ?>v<?= e($ver) ?><?php endif; ?>
    <?php if (!empty($item['meta']['platform'])): ?><span class="zl-dl-plat"><?= e(strtoupper($item['meta']['platform'])) ?></span><?php endif; ?>
  </span>
  <?php if ($file): ?>
    <a class="zl-tool-run" href="<?= e($file) ?>" download>DOWNLOAD &darr;</a>
  <?php else: ?>
    <span class="zl-dl-pending"><?= e(strtoupper($item['meta']['status'] ?? 'PENDING')) ?></span>
  <?php endif; ?>
</div>
