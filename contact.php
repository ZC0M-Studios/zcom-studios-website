<?php
/* ZCMS contact page (formerly about.php). Mailto-only contact by design
   (no backend mail). Business-card style layout: a primary CTA + reasons
   to write in on one side, a quick-facts panel on the other. */
require __DIR__ . '/inc/bootstrap.php';

$pageTitle = 'Contact';
$metaDescription = 'Get in touch with ZCOM Studios — project inquiries, sci-fi UI theme licensing, bug reports, or general questions. Every email is read and answered personally.';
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
<?php $crumbs = [['Home', '/index.php'], ['Contact', null]];
include __DIR__ . '/inc/breadcrumbs.php'; ?>
<header class="zl-page-head">
    <p class="zl-eyebrow">Contact.Channel — <em>ZCOM STUDIOS</em></p>
    <h1 class="zl-page-title">CONTACT</h1>
</header>

<article class="zl-article">
    <div class="zl-contact-grid">
        <div class="zl-contact-primary">
            <p class="lede">Have a project, a theme licensing question, a bug to
            report, or something else entirely? Send a message — every email is
            read and answered personally.</p>

            <a class="zl-contact-cta" href="mailto:dev@zcom-studios.com">
                <span class="zl-contact-cta-label">EMAIL</span>
                <span class="zl-contact-cta-value">dev@zcom-studios.com</span>
            </a>

            <p class="zl-contact-reasons-head">WHAT TO REACH OUT ABOUT</p>
            <ul class="zl-contact-reasons">
                <li>Project inquiries &amp; custom development</li>
                <li>Sci-fi UI theme licensing</li>
                <li>Bug reports on the free utilities</li>
                <li>General questions</li>
            </ul>
        </div>

        <aside class="zl-contact-card">
            <h2 class="zl-contact-card-title">ZCOM STUDIOS</h2>
            <dl class="zl-specs">
                <dt>OPERATOR</dt><dd>One-person studio</dd>
                <dt>EMAIL</dt><dd>dev@zcom-studios.com</dd>
                <dt>THEMES</dt><dd><?= (int) $counts['themes'] ?> available, licensed individually</dd>
                <dt>UTILITIES</dt><dd><?= (int) $counts['utilities'] ?> free, client-side tools</dd>
            </dl>
            <a class="btn-scifi" href="/feed.php">SUBSCRIBE &mdash; RSS</a>
        </aside>
    </div>
</article>
<?php include __DIR__ . '/inc/footer.php'; ?>
