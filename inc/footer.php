</main>

<footer class="footer mb-0 py-0 text-center">
    <p>&copy; <?= date('Y') ?> <?= e($CONFIG['site_name']) ?> LLC. All rights reserved.</p>
    <p class="footer-links">
        <a href="/about.php">About</a> &middot;
        <a href="/testimonials.php">Testimonials</a> &middot;
        <a href="mailto:dev@zcom-studios.com">dev@zcom-studios.com</a> &middot;
        <a href="/feed.php">RSS</a>
    </p>
</footer>

<button class="zl-top" type="button" aria-label="Back to top" hidden>&#9650; TOP</button>

<script src="/js/canvas.js?v=1.5"></script>
<script src="/js/syntax.js?v=1"></script>
<script src="/js/site.js?v=1"></script>
<?php foreach (($footerScripts ?? []) as $s): ?>
<script src="<?= e($s) ?>"></script>
<?php endforeach; ?>
</body>
</html>
