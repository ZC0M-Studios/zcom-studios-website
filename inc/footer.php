</main>
<footer class="site-foot">
  <div class="wrap">
    <p class="foot-ask">Have a project, a bug or a licensing question?</p>
    <a class="foot-mail" href="mailto:<?= e($CONFIG['email']) ?>"><?= e($CONFIG['email']) ?></a>
    <nav class="foot-nav" aria-label="Footer">
      <?php foreach ($CONFIG['groups'] as $g => $_): foreach (live_types($g) as $t => $cfg): ?>
      <a href="/<?= e(url_list($t)) ?>"><?= e($cfg['label']) ?></a>
      <?php endforeach; endforeach; ?>
      <a href="/feed.php">RSS feed</a>
    </nav>
    <p class="foot-legal">&copy; <?= date('Y') ?> <?= e($CONFIG['legal_name']) ?>. All rights reserved.</p>
  </div>
</footer>
<script src="<?= e(asset('/js/syntax.js')) ?>" defer></script>
<script src="<?= e(asset('/js/site.js')) ?>" defer></script>
</body>
</html>
