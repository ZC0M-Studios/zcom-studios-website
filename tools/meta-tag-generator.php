<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Meta Tag Generator & Social Preview";
$page_description = "Free meta tag generator with live Google, Facebook and X card previews. Produce title, description, Open Graph, Twitter Card and JSON-LD markup for any page.";
$page_keywords = "meta tag generator, open graph generator, twitter card generator, seo meta tags, og image preview, json-ld generator, serp preview";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/meta-tag-generator.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.meta-counter {
    font-family: "Share Tech Mono", monospace;
    font-size: 10px;
    float: right;
}
.meta-counter.ok { color: #5aa878; }
.meta-counter.warn { color: #c8a050; }
.meta-counter.err { color: #c85050; }
.x-card {
    background: #ffffff;
    border: 1px solid #cfd9de;
    border-radius: 16px;
    overflow: hidden;
    max-width: 520px;
    font-family: -apple-system, Helvetica, Arial, sans-serif;
}
.x-card-body { padding: 12px; }
.x-card-domain { font-size: 13px; color: #536471; }
.x-card-title { font-size: 15px; color: #0f1419; margin: 2px 0; }
.x-card-desc { font-size: 15px; color: #536471; }
.preview-wrap {
    background: #1a2635;
    padding: 1.25rem;
    border: 1px solid #2a4050;
    display: flex;
    justify-content: center;
}
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [META_TAG_GENERATOR_TOOL]
    FUNCTION: Meta Tag Generator & Social Preview Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Builds SEO/OG/Twitter meta tags with live SERP and social card mockups
    UniqueID: 900260
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Meta Tag Generator'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">META TAG GENERATOR</h1>
        <p class="lead text-muted">Complete head markup, with live search and social previews</p>
    </section>

    <section class="tool-section">
        <div class="tool-grid-2">
            <div>
                <label class="tool-label" for="mTitle">Page Title <span class="meta-counter" id="titleCount">0 / 60</span></label>
                <input type="text" id="mTitle" class="tool-input" placeholder="Developer Tools | ZCOM Studios">

                <label class="tool-label mt-3" for="mDesc">Meta Description <span class="meta-counter" id="descCount">0 / 160</span></label>
                <textarea id="mDesc" class="tool-textarea wrap" style="min-height:90px;" placeholder="A concise summary of the page, written for a human reader."></textarea>

                <label class="tool-label mt-3" for="mUrl">Canonical URL</label>
                <input type="text" id="mUrl" class="tool-input" placeholder="https://zcomstudios.com/tools.php">

                <label class="tool-label mt-3" for="mImage">Social Image URL (1200 &times; 630 recommended)</label>
                <input type="text" id="mImage" class="tool-input" placeholder="https://zcomstudios.com/img/og-image.png">
            </div>

            <div>
                <label class="tool-label" for="mSite">Site Name</label>
                <input type="text" id="mSite" class="tool-input" placeholder="ZCOM Studios">

                <label class="tool-label mt-3" for="mAuthor">Author</label>
                <input type="text" id="mAuthor" class="tool-input" placeholder="ZCOM Studios">

                <label class="tool-label mt-3" for="mKeywords">Keywords (comma separated)</label>
                <input type="text" id="mKeywords" class="tool-input" placeholder="developer tools, web utilities">

                <label class="tool-label mt-3" for="mTwitter">X / Twitter Handle</label>
                <input type="text" id="mTwitter" class="tool-input" placeholder="@zcomstudios">

                <div class="tool-grid-2 mt-3">
                    <div>
                        <label class="tool-label" for="mType">Content Type</label>
                        <select id="mType" class="tool-select">
                            <option value="website">website</option>
                            <option value="article">article</option>
                            <option value="product">product</option>
                            <option value="profile">profile</option>
                        </select>
                    </div>
                    <div>
                        <label class="tool-label" for="mCard">Twitter Card</label>
                        <select id="mCard" class="tool-select">
                            <option value="summary_large_image">summary_large_image</option>
                            <option value="summary">summary</option>
                        </select>
                    </div>
                </div>

                <div class="tool-toggles">
                    <label class="tool-toggle"><input type="checkbox" id="incJsonLd" checked> Include JSON-LD</label>
                    <label class="tool-toggle"><input type="checkbox" id="incRobots" checked> Include robots + viewport</label>
                    <label class="tool-toggle"><input type="checkbox" id="incPhp"> Output as PHP variables</label>
                </div>
            </div>
        </div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnGenerate">GENERATE</button>
            <button type="button" class="btn-scifi" id="btnCopy">COPY MARKUP</button>
            <button type="button" class="btn-scifi" id="btnSample">LOAD SAMPLE</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div id="message" class="tool-msg"></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">GOOGLE RESULT PREVIEW</h2>
        <div class="preview-wrap">
            <div class="serp-card">
                <div class="serp-url" id="serpUrl">https://example.com &rsaquo; page</div>
                <div class="serp-title" id="serpTitle">Your page title appears here</div>
                <div class="serp-desc" id="serpDesc">Your meta description appears here. Google usually truncates around 155-160 characters on desktop.</div>
            </div>
        </div>
    </section>

    <section class="tool-section">
        <div class="tool-grid-2">
            <div>
                <h2 class="section-title mb-3">FACEBOOK / LINKEDIN</h2>
                <div class="preview-wrap">
                    <div class="og-card">
                        <div class="og-card-img" id="ogImg"></div>
                        <div class="og-card-body">
                            <div class="og-card-domain" id="ogDomain">example.com</div>
                            <div class="og-card-title" id="ogTitle">Your page title</div>
                            <div class="og-card-desc" id="ogDesc">Your description</div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h2 class="section-title mb-3">X / TWITTER</h2>
                <div class="preview-wrap">
                    <div class="x-card">
                        <div class="og-card-img" id="xImg"></div>
                        <div class="x-card-body">
                            <div class="x-card-domain" id="xDomain">example.com</div>
                            <div class="x-card-title" id="xTitle">Your page title</div>
                            <div class="x-card-desc" id="xDesc">Your description</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">GENERATED MARKUP</h2>
        <div class="tool-output" style="min-height:300px;"><pre id="output">Fill in the fields above and press Generate...</pre></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">LENGTH GUIDELINES</h2>
        <ul class="feature-list">
            <li><strong>Title</strong> &mdash; aim for 50-60 characters. Google truncates by pixel width, not character count, so wide capitals cut sooner</li>
            <li><strong>Description</strong> &mdash; 120-160 characters. It is not a ranking factor, but it drives click-through</li>
            <li><strong>Social image</strong> &mdash; 1200 &times; 630 (1.91:1). Under 8MB, and use an absolute URL &mdash; relative paths silently fail on every platform</li>
            <li><strong>Canonical</strong> &mdash; always absolute, and it should point at the page's preferred single URL</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Open Graph and Twitter Card mistakes are invisible until someone shares your link and gets a bare grey box. Because both platforms aggressively cache what they scrape, a broken first share can persist for days. Previewing the markup before it ships &mdash; and checking that the image URL is absolute &mdash; avoids that entirely. The PHP output mode emits the same variable block this site's own <code>includes/header.php</code> expects.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [META_TAG_GENERATOR_LOGIC]
    FUNCTION: Meta Tag Generator Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Live SERP/social previews, character budgeting and head markup generation
    UniqueID: 900261
=========================================================== */
(function () {
    'use strict';

    var FIELDS = ['mTitle', 'mDesc', 'mUrl', 'mImage', 'mSite', 'mAuthor', 'mKeywords', 'mTwitter', 'mType', 'mCard'];

    function $(id) { return document.getElementById(id); }
    function val(id) { return $(id).value.trim(); }

    function escAttr(str) {
        return String(str).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function counter(id, current, limit) {
        var el = $(id);
        el.textContent = current + ' / ' + limit;
        el.className = 'meta-counter ' + (current === 0 ? '' : current <= limit * 0.6 ? 'warn' : current <= limit ? 'ok' : 'err');
    }

    function truncate(str, n) {
        return str.length > n ? str.slice(0, n - 1) + '…' : str;
    }

    function domainOf(url) {
        try {
            return new URL(url).hostname.replace(/^www\./, '');
        } catch (e) {
            return 'example.com';
        }
    }

    function breadcrumbOf(url) {
        try {
            var u = new URL(url);
            var segments = u.pathname.split('/').filter(Boolean);
            return u.hostname.replace(/^www\./, '')
                 + (segments.length ? ' › ' + segments.join(' › ') : '');
        } catch (e) {
            return 'example.com';
        }
    }

    function updatePreviews() {
        var title = val('mTitle') || 'Your page title appears here';
        var desc = val('mDesc') || 'Your meta description appears here.';
        var url = val('mUrl');
        var image = val('mImage');

        counter('titleCount', val('mTitle').length, 60);
        counter('descCount', val('mDesc').length, 160);

        $('serpTitle').textContent = truncate(title, 60);
        $('serpDesc').textContent = truncate(desc, 160);
        $('serpUrl').textContent = url ? breadcrumbOf(url) : 'https://example.com › page';

        $('ogTitle').textContent = truncate(title, 88);
        $('ogDesc').textContent = truncate(desc, 200);
        $('ogDomain').textContent = domainOf(url).toUpperCase();

        $('xTitle').textContent = truncate(title, 70);
        $('xDesc').textContent = truncate(desc, 125);
        $('xDomain').textContent = domainOf(url);

        var bg = image
            ? 'url("' + image.replace(/"/g, '') + '")'
            : 'repeating-linear-gradient(45deg, #e4e6eb, #e4e6eb 10px, #d8dade 10px, #d8dade 20px)';

        $('ogImg').style.backgroundImage = bg;
        $('xImg').style.backgroundImage = bg;
        $('xImg').style.backgroundSize = 'cover';
        $('ogImg').style.backgroundSize = 'cover';

        // Absolute-URL check - relative social images fail on every platform
        if (image && !/^https?:\/\//i.test(image)) {
            Tool.msg('Social image should be an absolute URL starting with https:// - relative paths do not work for Open Graph', 'warn');
        }
    }

    function generate() {
        var title = val('mTitle');
        var desc = val('mDesc');
        var url = val('mUrl');
        var image = val('mImage');
        var site = val('mSite');
        var author = val('mAuthor');
        var keywords = val('mKeywords');
        var twitter = val('mTwitter');
        var type = val('mType');
        var card = val('mCard');

        if (!title && !desc) {
            Tool.msg('Enter at least a title and description', 'error');
            return;
        }

        if ($('incPhp').checked) {
            var php = [
                '<?php',
                '// SEO Meta Variables',
                '$page_title = "' + title.replace(/"/g, '\\"') + '";',
                '$page_description = "' + desc.replace(/"/g, '\\"') + '";',
                '$page_keywords = "' + keywords.replace(/"/g, '\\"') + '";',
                '$page_type = "' + type + '";'
            ];
            if (url) php.push("$canonical_url = '" + url.replace(/'/g, "\\'") + "';");
            if (image) php.push("$page_image = '" + image.replace(/'/g, "\\'") + "';");
            if (author) php.push('$page_author = "' + author.replace(/"/g, '\\"') + '";');
            php.push('');
            php.push("include 'includes/header.php';");
            php.push('?>');

            $('output').textContent = php.join('\n');
            Tool.msg('PHP variable block generated');
            return;
        }

        var lines = [];

        if ($('incRobots').checked) {
            lines.push('<meta charset="UTF-8">');
            lines.push('<meta name="viewport" content="width=device-width, initial-scale=1.0">');
            lines.push('');
        }

        lines.push('<!-- Primary Meta Tags -->');
        if (title) {
            lines.push('<title>' + escAttr(title) + '</title>');
            lines.push('<meta name="title" content="' + escAttr(title) + '">');
        }
        if (desc) lines.push('<meta name="description" content="' + escAttr(desc) + '">');
        if (keywords) lines.push('<meta name="keywords" content="' + escAttr(keywords) + '">');
        if (author) lines.push('<meta name="author" content="' + escAttr(author) + '">');
        if ($('incRobots').checked) lines.push('<meta name="robots" content="index, follow">');
        if (url) lines.push('<link rel="canonical" href="' + escAttr(url) + '">');

        lines.push('');
        lines.push('<!-- Open Graph / Facebook -->');
        lines.push('<meta property="og:type" content="' + escAttr(type) + '">');
        if (url) lines.push('<meta property="og:url" content="' + escAttr(url) + '">');
        if (title) lines.push('<meta property="og:title" content="' + escAttr(title) + '">');
        if (desc) lines.push('<meta property="og:description" content="' + escAttr(desc) + '">');
        if (image) {
            lines.push('<meta property="og:image" content="' + escAttr(image) + '">');
            lines.push('<meta property="og:image:width" content="1200">');
            lines.push('<meta property="og:image:height" content="630">');
        }
        if (site) lines.push('<meta property="og:site_name" content="' + escAttr(site) + '">');

        lines.push('');
        lines.push('<!-- Twitter / X -->');
        lines.push('<meta name="twitter:card" content="' + escAttr(card) + '">');
        if (url) lines.push('<meta name="twitter:url" content="' + escAttr(url) + '">');
        if (title) lines.push('<meta name="twitter:title" content="' + escAttr(title) + '">');
        if (desc) lines.push('<meta name="twitter:description" content="' + escAttr(desc) + '">');
        if (image) lines.push('<meta name="twitter:image" content="' + escAttr(image) + '">');
        if (twitter) {
            var handle = twitter.charAt(0) === '@' ? twitter : '@' + twitter;
            lines.push('<meta name="twitter:site" content="' + escAttr(handle) + '">');
            lines.push('<meta name="twitter:creator" content="' + escAttr(handle) + '">');
        }

        if ($('incJsonLd').checked) {
            var ld = {
                '@context': 'https://schema.org',
                '@type': type === 'article' ? 'Article' : type === 'product' ? 'Product' : 'WebPage',
                name: title,
                description: desc
            };
            if (url) ld.url = url;
            if (image) ld.image = image;
            if (author) ld.author = { '@type': 'Organization', name: author };
            if (site) ld.publisher = { '@type': 'Organization', name: site };

            lines.push('');
            lines.push('<!-- JSON-LD Structured Data -->');
            lines.push('<script type="application/ld+json">');
            lines.push(JSON.stringify(ld, null, 2));
            lines.push('<\/script>');
        }

        $('output').textContent = lines.join('\n');
        Tool.msg('Meta tags generated - ' + lines.filter(function (l) { return l.indexOf('<meta') === 0; }).length + ' meta tags');
    }

    Tool.ready(function () {
        FIELDS.forEach(function (id) {
            $(id).addEventListener('input', Tool.debounce(updatePreviews, 150));
            $(id).addEventListener('change', updatePreviews);
        });

        $('btnGenerate').addEventListener('click', generate);
        $('btnCopy').addEventListener('click', function () { Tool.copyEl('output', 'Markup copied'); });

        ['incJsonLd', 'incRobots', 'incPhp'].forEach(function (id) {
            $(id).addEventListener('change', function () {
                if (val('mTitle') || val('mDesc')) generate();
            });
        });

        $('btnSample').addEventListener('click', function () {
            $('mTitle').value = 'Developer Tools | ZCOM Studios';
            $('mDesc').value = 'Sixteen free, privacy-first developer utilities that run entirely in your browser. No uploads, no accounts, no tracking.';
            $('mUrl').value = 'https://zcomstudios.com/tools.php';
            $('mImage').value = 'https://zcomstudios.com/img/logo/logo_zcom-studios_1.png';
            $('mSite').value = 'ZCOM Studios';
            $('mAuthor').value = 'ZCOM Studios';
            $('mKeywords').value = 'developer tools, web utilities, json formatter, jwt decoder';
            $('mTwitter').value = '@zcomstudios';
            updatePreviews();
            generate();
            Tool.msg('Sample loaded');
        });

        $('btnClear').addEventListener('click', function () {
            FIELDS.forEach(function (id) {
                if ($(id).tagName !== 'SELECT') $(id).value = '';
            });
            $('output').textContent = 'Fill in the fields above and press Generate...';
            updatePreviews();
            Tool.msg('Cleared');
        });

        updatePreviews();
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
