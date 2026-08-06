<?php /* expects: $item — rendered in the htdocs_latest article-card style */
$thumb = null;
if (($item['kind'] ?? '') === 'folder' && !empty($item['meta']['thumbnail'])) {
    $thumb = '/' . $item['webdir'] . '/' . ltrim($item['meta']['thumbnail'], '/');
}
?>
<article class="article-card">
  <?php if ($thumb): ?>
    <a href="<?= e(url_item($item)) ?>"><img class="card-thumb" src="<?= e($thumb) ?>" alt="<?= e($item['title']) ?>" loading="lazy"></a>
  <?php endif; ?>
  <div class="article-card-header">
    <span class="article-category font-nav"><?= e($CONFIG['types'][$item['type']]['label']) ?></span>
  </div>
  <h3 class="article-card-title font-subheading"><a href="<?= e(url_item($item)) ?>"><?= e($item['title']) ?></a></h3>
  <?php if ($item['excerpt']): ?><p class="article-card-excerpt"><?= e($item['excerpt']) ?></p><?php endif; ?>
  <?php if ($item['tags']): ?>
    <div class="article-tags">
      <?php foreach (array_slice($item['tags'], 0, 4) as $t): ?>
        <a class="article-tag font-mono" href="<?= e(url_tag($t)) ?>"><?= e($t) ?></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <div class="article-card-footer">
    <div class="article-meta">
      <span class="article-date font-mono"><?= e($item['date']) ?></span>
    </div>
    <a href="<?= e(url_item($item)) ?>" class="btn-scifi article-read-btn">
      VIEW
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline-block;margin-left:4px;">
        <polyline points="9 18 15 12 9 6"></polyline>
      </svg>
    </a>
  </div>
</article>
