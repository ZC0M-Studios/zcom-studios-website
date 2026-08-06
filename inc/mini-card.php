<?php /* Compact related-content card. Expects: $item. */ ?>
<a class="zl-mini" href="/<?= e(url_item($item)) ?>">
  <span class="zl-chip"><?= e(strtoupper($item['type'])) ?></span>
  <span class="zl-mini-title d-block"><?= e($item['title']) ?></span>
  <time datetime="<?= e($item['date']) ?>"><?= e($item['date']) ?></time>
</a>
