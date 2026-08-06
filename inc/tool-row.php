<?php /* Toolbelt row (utilities). Expects: $item (folder item). */
$run = !empty($item['meta']['entry'])
    ? '/' . $item['webdir'] . '/' . ltrim($item['meta']['entry'], '/')
    : null;
?>
<div class="zl-tool">
  <a class="zl-tool-name" href="/<?= e(url_item($item)) ?>"><?= e($item['slug']) ?></a>
  <p class="zl-tool-desc"><?= e($item['excerpt']) ?></p>
  <?php if ($run): ?>
    <a class="zl-tool-run" href="<?= e($run) ?>">RUN &rarr;</a>
  <?php endif; ?>
</div>
