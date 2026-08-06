<?php /* Visual mosaic tile (themes / portfolio). Expects: $item.
         Optional: $hero (bool — 2x2 featured tile), $showKind (bool, default true).
         Only uses the metadata thumbnail if the file actually exists on disk;
         otherwise renders a typographic fallback tile. */
$hero = $hero ?? false;
$showKind = $showKind ?? true;
$thumb = null;
if (!empty($item['meta']['thumbnail'])) {
    $rel = ltrim($item['meta']['thumbnail'], '/');
    if (is_file($item['path'] . '/' . $rel)) $thumb = '/' . $item['webdir'] . '/' . $rel;
}
?>
<a class="zl-tile<?= $hero ? ' zl-tile-hero' : '' ?>" href="/<?= e(url_item($item)) ?>">
  <?php if ($thumb): ?>
    <img src="<?= e($thumb) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
    <span class="zl-tile-bar">
      <span class="zl-tile-name"><?= e($item['title']) ?></span>
      <?php if (!empty($item['meta']['category'])): ?><span class="zl-tile-cat"><?= e($item['meta']['category']) ?></span><?php endif; ?>
      <?php if (!empty($item['meta']['price'])): ?><span class="zl-tile-price"><?= e($item['meta']['price']) ?></span><?php endif; ?>
      <?php if ($showKind): ?><span class="zl-tile-kind"><?= e(strtoupper($item['type'])) ?></span><?php endif; ?>
    </span>
  <?php else: ?>
    <span class="zl-tile-fallback"><?= e($item['title']) ?></span>
    <span class="zl-tile-bar zl-tile-bar-flat">
      <span class="zl-tile-cat"><?= e($item['meta']['category'] ?? '') ?></span>
      <?php if (!empty($item['meta']['price'])): ?><span class="zl-tile-price"><?= e($item['meta']['price']) ?></span><?php endif; ?>
      <?php if ($showKind): ?><span class="zl-tile-kind"><?= e(strtoupper($item['type'])) ?></span><?php endif; ?>
    </span>
  <?php endif; ?>
</a>
