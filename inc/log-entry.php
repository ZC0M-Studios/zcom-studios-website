<?php /* Transmission-log entry. Expects: $item. Optional: $featured (bool),
         $showChip (bool, default true — hide on single-type listings). */
$featured = $featured ?? false;
$showChip = $showChip ?? true;
?>
<li class="zl-entry<?= $featured ? ' zl-entry-featured' : '' ?>">
  <div class="zl-entry-when">
    <time datetime="<?= e($item['date']) ?>"><?= e($item['date']) ?></time>
    <?php if ($showChip): ?>
      <a class="zl-chip" href="/<?= e(url_list($item['type'])) ?>"><?= e(strtoupper($item['type'])) ?></a>
    <?php endif; ?>
  </div>
  <div class="zl-entry-node" aria-hidden="true"></div>
  <div class="zl-entry-body">
    <h3 class="zl-entry-title"><a href="/<?= e(url_item($item)) ?>"><?= e($item['title']) ?></a></h3>
    <?php if ($item['excerpt']): ?><p class="zl-entry-excerpt"><?= e($item['excerpt']) ?></p><?php endif; ?>
    <?php if ($item['tags']): ?>
      <div class="zl-tagrow">
        <?php foreach (array_slice($item['tags'], 0, 4) as $t): ?>
          <a class="zl-tag" href="/<?= e(url_tag($t)) ?>"><?= e($t) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</li>
