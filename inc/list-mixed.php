<?php /* Any mix of types (search, tags, related). Expects: $items. */ ?>
<ul class="mixed">
  <?php foreach ($items as $item): ?>
  <li>
    <a href="/<?= e(url_item($item)) ?>"><?= e($item['title']) ?></a>
    <span class="note"><?= e($CONFIG['types'][$item['type']]['label']) ?></span>
    <p><?= e($item['excerpt']) ?></p>
  </li>
  <?php endforeach; ?>
</ul>
