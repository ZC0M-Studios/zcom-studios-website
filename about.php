<?php
/* ZCMS about/contact page. Mailto-only contact by design (no backend mail). */
require __DIR__ . '/inc/bootstrap.php';

$pageTitle = 'About';
$metaDescription = 'ZCOM Studios — software and web development, 3D and graphic design, sci-fi UI themes, free developer utilities, and technical writing.';
$structuredData = [[
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $CONFIG['site_name'],
    'url' => rtrim($CONFIG['site_url'] ?: 'https://zcomstudios.com', '/'),
    'email' => 'dev@zcom-studios.com',
    'contactPoint' => [
        '@type' => 'ContactPoint',
        'email' => 'dev@zcom-studios.com',
        'contactType' => 'customer support',
    ],
]];
include __DIR__ . '/inc/header.php';

$counts = [];
foreach ($CONFIG['types'] as $t => $_) $counts[$t] = count($cms->getItems($t));
?>
<?php $crumbs = [['Home', '/index.php'], ['About', null]];
include __DIR__ . '/inc/breadcrumbs.php'; ?>
<header class="zl-page-head">
    <p class="zl-eyebrow">Operator.File — <em>ZCOM STUDIOS</em></p>
    <h1 class="zl-page-title">ABOUT</h1>
</header>

<article class="zl-article">
    <div class="prose">
        <h2>Operator</h2>
        <p>ZCOM Studios is a one-person studio: software and web development,
        3D modeling and graphic design, built by a video game enthusiast and
        lifelong learner. Everything on this site — the CMS it runs on, the
        themes, the tools, the writing — is made in-house.</p>

        <h2>What's On This Frequency</h2>
        <ul>
            <li><strong>Sci-fi UI themes</strong> — <?= (int) $counts['themes'] ?> hand-built
                HUD and terminal interface kits with live demos. Licenses available at the
                listed price; <a href="mailto:dev@zcom-studios.com">get in touch</a> to inquire.</li>
            <li><strong>Web utilities</strong> — <?= (int) $counts['utilities'] ?> free browser
                tools (JSON formatter, diff checker, JWT decoder, timestamp converter, CSS glow
                generator). Everything runs client-side; nothing you paste ever leaves your browser.</li>
            <li><strong>Writing</strong> — <?= (int) ($counts['blog'] + $counts['tutorials']) ?>
                blog posts and tutorials on web development, game modding, and FUI design,
                plus <?= (int) $counts['prompts'] ?> reusable AI prompts.</li>
        </ul>

        <h2>Contact</h2>
        <p>Project inquiries, theme licensing, bug reports, or just to say the
        transmission came through clearly:</p>
    </div>

    <div class="actions">
        <a class="btn-scifi btn-scifi-primary" href="mailto:dev@zcom-studios.com">TRANSMIT — dev@zcom-studios.com</a>
        <a class="btn-scifi" href="/feed.php">SUBSCRIBE — RSS</a>
    </div>
</article>
<?php include __DIR__ . '/inc/footer.php'; ?>
