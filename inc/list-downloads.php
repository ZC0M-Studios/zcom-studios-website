<?php /* Desktop apps and scripts. Expects: $items. The download button appears
         only once the file named by "entry" exists; until then the status shows. */ ?>
<ul class="releases">
  <?php foreach ($items as $item): $file = item_file($item, 'entry'); $m = $item['meta']; ?>
  <li class="release">
    <h3><a href="/<?= e(url_item($item)) ?>"><?= e($item['title']) ?></a></h3>
    <p><?= e($item['excerpt']) ?></p>
    <div class="release-act">
      <?php if ($file): ?>
        <a class="btn" href="<?= e($file) ?>" download>Download<?= !empty($m['version']) ? ' ' . e($m['version']) : '' ?></a>
      <?php else: ?>
        <span class="status"><?= e(ucfirst(strtolower($m['status'] ?? 'Not yet available'))) ?></span>
      <?php endif; ?>
    </div>
  </li>
  <?php endforeach; ?>
</ul>
