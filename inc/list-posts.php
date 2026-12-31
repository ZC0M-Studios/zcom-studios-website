<?php /* Written work. Expects: $items. */ ?>
<ul class="posts">
  <?php foreach ($items as $item): $img = item_image($item); ?>
  <li class="post<?= $img ? ' post-pic' : '' ?>">
    <div>
      <h3><a href="/<?= e(url_item($item)) ?>"><?= e($item['title']) ?></a></h3>
      <p><?= e($item['excerpt']) ?></p>
      <p class="note"><?= e($CONFIG['types'][$item['type']]['label']) ?>, <time datetime="<?= e($item['date']) ?>"><?= e(nice_date($item['date'])) ?></time></p>
    </div>
    <?php if ($img): ?><img src="<?= e($img) ?>" alt="" loading="lazy"><?php endif; ?>
  </li>
  <?php endforeach; ?>
</ul>
