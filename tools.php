<?php
require_once __DIR__ . '/includes/tool_helper.php';

$tools = zcom_get_tools();

// Unique category list, in registry order
$categories = [];
foreach ($tools as $tool) {
    if (!empty($tool['category']) && !in_array($tool['category'], $categories, true)) {
        $categories[] = $tool['category'];
    }
}
sort($categories);

// SEO Meta Variables
$page_title = "Developer Tools";
$page_description = "Free, privacy-first developer tools that run entirely in your browser: JSON formatter, JWT decoder, regex tester, diff checker, hash generator, cron parser and more.";
$page_keywords = "developer tools, web utilities, online dev tools, json formatter, jwt decoder, regex tester, diff checker, hash generator, uuid generator, cron parser";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools.php';

// ItemList JSON-LD so the whole collection is eligible for rich results
$json_ld = [
    "@context" => "https://schema.org",
    "@type" => "CollectionPage",
    "name" => "Developer Tools",
    "description" => $page_description,
    "url" => $canonical_url,
    "mainEntity" => [
        "@type" => "ItemList",
        "numberOfItems" => count($tools),
        "itemListElement" => array_values(array_map(function ($i, $tool) {
            return [
                "@type" => "ListItem",
                "position" => $i + 1,
                "name" => $tool['name'],
                "description" => $tool['description'],
                "url" => 'https://zcomstudios.com' . $tool['url']
            ];
        }, array_keys($tools), $tools))
    ]
];

include 'includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
</head>
<body class="cyber-theme">
<?php
include 'includes/navbar.php';
?>

<!-- ========================================================
    //ANCHOR [TOOLS_PAGE_MAIN]
    FUNCTION: Tools Directory Page Main Content
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Tools listing page with category filtering and search, driven by data/tools.json
    UniqueID: 900050
=========================================================== -->
<main class="container my-5" style="z-index: 3; pointer-events: auto;">

    <!-- Header Panel -->
    <div class="cyber-panel mb-4">
        <div class="cyber-panel-header">
            <span class="panel-title">TOOLS.INDEX</span>
            <span class="panel-id">UTIL.DAT</span>
        </div>
        <div class="cyber-panel-body text-center">
            <h1 class="page-title mb-3">DEVELOPER TOOLS</h1>
            <p class="lead" style="color: #7090a8;">
                <?php echo count($tools); ?> free, client-side utilities &mdash; nothing you paste ever leaves your browser
            </p>
        </div>
    </div>

    <!-- Tools Grid Panel -->
    <div class="cyber-panel">
        <div class="cyber-panel-header">
            <span class="panel-title">TOOL.LIST</span>
            <span class="panel-status" id="toolCountLabel"><?php echo count($tools); ?> AVAILABLE</span>
        </div>
        <div class="cyber-panel-body">

            <input type="text" id="toolSearch" class="tool-input tool-search" placeholder="Search tools..." autocomplete="off">

            <div class="tool-filters" id="toolFilters">
                <button type="button" class="tool-filter active" data-category="all">All</button>
                <?php foreach ($categories as $category): ?>
                <button type="button" class="tool-filter" data-category="<?php echo htmlspecialchars($category); ?>">
                    <?php echo htmlspecialchars($category); ?>
                </button>
                <?php endforeach; ?>
            </div>

            <div class="articles-grid" id="toolsGrid">
                <?php if (empty($tools)): ?>
                <div class="error-message">Tool registry could not be loaded.</div>
                <?php else: ?>
                    <?php foreach ($tools as $tool): ?>
                    <div class="article-card tool-card"
                         data-category="<?php echo htmlspecialchars($tool['category']); ?>"
                         data-search="<?php echo htmlspecialchars(strtolower($tool['name'] . ' ' . $tool['description'] . ' ' . ($tool['keywords'] ?? '') . ' ' . $tool['category'])); ?>">
                        <div class="article-card-header">
                            <span class="article-category font-nav"><?php echo htmlspecialchars($tool['category']); ?></span>
                        </div>
                        <div class="tool-card-icon"><?php echo htmlspecialchars($tool['icon']); ?></div>
                        <h2 class="article-card-title font-subheading"><?php echo htmlspecialchars($tool['name']); ?></h2>
                        <p class="article-card-excerpt"><?php echo htmlspecialchars($tool['description']); ?></p>
                        <div class="article-card-footer">
                            <a href="<?php echo htmlspecialchars($tool['url']); ?>" class="btn-scifi-primary w-100 text-center">
                                USE TOOL
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div id="noResults" class="tool-msg tool-msg-warn" style="margin-top:1.5rem;">
                No tools match that search.
            </div>

        </div>
    </div>

    <!-- Why panel -->
    <div class="cyber-panel mt-4">
        <div class="cyber-panel-header">
            <span class="panel-title">WHY.CLIENT_SIDE</span>
        </div>
        <div class="cyber-panel-body">
            <p style="color:#7090a8;">
                Every tool here runs as JavaScript in your own browser. No file is uploaded, no text is posted to a
                server, and nothing is logged &mdash; which means these are safe to use on production configs, access
                tokens, customer exports and anything else you would not paste into a random website. They also work
                offline once the page has loaded.
            </p>
        </div>
    </div>

</main>

<script>
/* ========================================================
    //ANCHOR [TOOLS_INDEX_FILTER]
    FUNCTION: Tool Index Filtering & Search
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Client-side category filtering and keyword search over the server-rendered cards
    UniqueID: 900051
=========================================================== */
(function () {
    'use strict';

    var activeCategory = 'all';

    function apply() {
        var query = document.getElementById('toolSearch').value.trim().toLowerCase();
        var cards = document.querySelectorAll('.tool-card');
        var visible = 0;

        Array.prototype.forEach.call(cards, function (card) {
            var matchesCategory = activeCategory === 'all' || card.getAttribute('data-category') === activeCategory;
            var matchesQuery = !query || card.getAttribute('data-search').indexOf(query) !== -1;
            var show = matchesCategory && matchesQuery;

            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('noResults').style.display = visible ? 'none' : 'block';
        document.getElementById('toolCountLabel').textContent = visible + ' AVAILABLE';
    }

    function init() {
        var search = document.getElementById('toolSearch');
        if (!search) return;

        search.addEventListener('input', apply);

        document.getElementById('toolFilters').addEventListener('click', function (e) {
            var btn = e.target.closest('.tool-filter');
            if (!btn) return;

            document.querySelectorAll('.tool-filter').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            activeCategory = btn.getAttribute('data-category');
            apply();
        });

        apply();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>

<?php
include 'includes/footer.php';
?>
