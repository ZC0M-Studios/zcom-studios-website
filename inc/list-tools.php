<?php /* Web tools, grouped by metadata "category". Expects: $items. */
$byCat = [];
foreach ($items as $item) $byCat[ucfirst(strtolower($item['meta']['category'] ?? 'Other'))][] = $item;
ksort($byCat);
?>
<div class="tools">
  <?php foreach ($byCat as $cat => $group): ?>
  <section class="tools-cat">
    <h3><?= e($cat) ?></h3>
    <ul>
      <?php foreach ($group as $item): $run = item_file($item, 'entry'); ?>
      <li><a href="<?= e($run ?? '/' . url_item($item)) ?>"><?= e(preg_split('/ [-–—] /u', $item['title'])[0]) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <?php endforeach; ?>
</div>
