<?php /* Visual work, shown as screenshots. Expects: $items. */ ?>
<ul class="screens">
  <?php foreach ($items as $item): $img = item_file($item, 'thumbnail'); ?>
  <li>
    <a class="screen" href="/<?= e(url_item($item)) ?>">
      <?php if ($img): ?><img src="<?= e($img) ?>" alt="" width="1120" height="700" loading="lazy"><?php else: ?><span class="screen-blank"></span><?php endif; ?>
      <span class="screen-name"><?= e($item['title']) ?></span>
      <span class="screen-note"><?= e($item['meta']['price'] ?? ucfirst(strtolower($item['meta']['status'] ?? ''))) ?></span>
    </a>
  </li>
  <?php endforeach; ?>
</ul>
