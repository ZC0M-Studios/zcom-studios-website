<?php
/* Contact page. Email only by design: no form handler to maintain or secure. */
require __DIR__ . '/inc/bootstrap.php';
$pageTitle = 'Contact';
$metaDescription = 'Contact ' . $CONFIG['legal_name'] . ' about custom development, theme licensing, bug reports or general questions.';
$canonicalPath = '/contact.php';
$navGroup = 'contact';
$mail = fn(string $subject) => 'mailto:' . $CONFIG['email'] . '?subject=' . rawurlencode($subject);
include __DIR__ . '/inc/header.php';
?>
<div class="wrap page">
  <header class="page-head">
    <h1>Contact</h1>
    <p class="lede"><?= e($CONFIG['legal_name']) ?> is a one-person studio. Every email is read and answered personally.</p>
  </header>
  <h2 class="sr-only">What to write about</h2>
  <ul class="reasons">
    <li><a href="<?= e($mail('Project inquiry')) ?>">Start a project</a><p>Custom software, websites and interface design.</p></li>
    <li><a href="<?= e($mail('Theme license')) ?>">License a theme</a><p>Say which one, and where you plan to use it.</p></li>
    <li><a href="<?= e($mail('Bug report')) ?>">Report a bug</a><p>Name the tool, your browser and what you expected.</p></li>
    <li><a href="<?= e($mail('Question')) ?>">Ask anything else</a><p>Corrections to tutorials are welcome too.</p></li>
  </ul>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
