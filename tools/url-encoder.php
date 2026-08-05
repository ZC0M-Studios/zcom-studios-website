<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "URL Encoder, Decoder & Query String Parser";
$page_description = "Free online URL encoder and decoder. Percent-encode strings, decode URLs, and break any URL into its parts with a full query parameter table. Runs in your browser.";
$page_keywords = "url encoder, url decoder, percent encoding, query string parser, encodeURIComponent, urlencode online, parse url";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/url-encoder.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [URL_ENCODER_TOOL]
    FUNCTION: URL Encoder / Decoder / Parser Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Percent-encoding with component/full-URI modes plus URL breakdown and query table
    UniqueID: 900160
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('URL Encoder'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">URL ENCODER / DECODER</h1>
        <p class="lead text-muted">Percent-encoding, plus a full URL and query string breakdown</p>
    </section>

    <section class="tool-section">
        <div class="tool-toggles">
            <label class="tool-toggle"><input type="radio" name="mode" value="component" checked> encodeURIComponent &mdash; encodes <code>&amp; = ? / :</code> (use for parameter values)</label>
            <label class="tool-toggle"><input type="radio" name="mode" value="uri"> encodeURI &mdash; preserves URL structure (use for whole URLs)</label>
            <label class="tool-toggle"><input type="radio" name="mode" value="form"> form / <code>+</code> style &mdash; spaces become <code>+</code></label>
        </div>

        <div class="tool-grid-2">
            <div>
                <label class="tool-label" for="decodedInput">Decoded</label>
                <textarea id="decodedInput" class="tool-textarea wrap" style="min-height:180px;" placeholder="https://example.com/search?q=hello world&amp;lang=en"></textarea>
            </div>
            <div>
                <label class="tool-label" for="encodedInput">Encoded</label>
                <textarea id="encodedInput" class="tool-textarea wrap" style="min-height:180px;" placeholder="https%3A%2F%2Fexample.com%2Fsearch%3Fq%3Dhello%20world"></textarea>
            </div>
        </div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnEncode">ENCODE &rarr;</button>
            <button type="button" class="btn-scifi-primary" id="btnDecode">&larr; DECODE</button>
            <button type="button" class="btn-scifi" id="btnCopyEncoded">COPY ENCODED</button>
            <button type="button" class="btn-scifi" id="btnCopyDecoded">COPY DECODED</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div id="message" class="tool-msg"></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">URL BREAKDOWN</h2>
        <p class="tool-hint" style="margin-bottom:1rem;">Paste a full URL into the "Decoded" box above &mdash; it is parsed live.</p>
        <div class="tool-table-wrap">
            <table class="tool-kv">
                <tbody id="urlPartsBody">
                    <tr><td colspan="2" style="color:#405060;">Enter a URL to see its components.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">QUERY PARAMETERS</h2>
        <div class="tool-table-wrap">
            <table class="tool-kv">
                <thead><tr><th>#</th><th>Key</th><th>Raw Value</th><th>Decoded Value</th></tr></thead>
                <tbody id="queryBody">
                    <tr><td colspan="4" style="color:#405060;">No query parameters found.</td></tr>
                </tbody>
            </table>
        </div>
        <div class="tool-actions">
            <button type="button" class="btn-scifi" id="btnCopyJson">COPY PARAMS AS JSON</button>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">HOW TO USE</h2>
        <ul class="feature-list">
            <li>Pick a mode first &mdash; the wrong one is the most common URL bug</li>
            <li><code>encodeURIComponent</code> for a single value you are dropping into a query string</li>
            <li><code>encodeURI</code> when you have a complete URL and only want illegal characters escaped</li>
            <li>Form style matches how HTML forms and PHP's <code>urlencode()</code> handle spaces</li>
            <li>Paste any URL to see scheme, host, port, path, query and fragment split out</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Double-encoding and under-encoding are two of the most common sources of broken links and failed API calls. Seeing the same string in both forms side by side, with every query parameter decoded into a table, makes it obvious which one you are looking at. Nothing leaves your browser, so internal URLs and signed links stay private.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [URL_ENCODER_LOGIC]
    FUNCTION: URL Encoder Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Three encoding modes plus live URL component and query parsing
    UniqueID: 900161
=========================================================== */
(function () {
    'use strict';

    var lastParams = [];

    function $(id) { return document.getElementById(id); }

    function mode() {
        var checked = document.querySelector('input[name="mode"]:checked');
        return checked ? checked.value : 'component';
    }

    function encode() {
        var text = $('decodedInput').value;

        if (!text) {
            Tool.msg('Enter something to encode', 'error');
            return;
        }

        try {
            var out;
            var m = mode();

            if (m === 'uri') {
                out = encodeURI(text);
            } else if (m === 'form') {
                out = encodeURIComponent(text).replace(/%20/g, '+');
            } else {
                out = encodeURIComponent(text);
            }

            $('encodedInput').value = out;
            Tool.msg('Encoded using ' + (m === 'uri' ? 'encodeURI' : m === 'form' ? 'form style' : 'encodeURIComponent'));
        } catch (err) {
            Tool.msg('Encoding failed: ' + err.message, 'error');
        }
    }

    function decode() {
        var text = $('encodedInput').value.trim();

        if (!text) {
            Tool.msg('Paste an encoded string to decode', 'error');
            return;
        }

        try {
            var prepared = mode() === 'form' ? text.replace(/\+/g, ' ') : text;
            var out = decodeURIComponent(prepared);

            $('decodedInput').value = out;
            parseUrl();

            // Flag likely double-encoding so the user knows to decode again
            if (/%25[0-9A-Fa-f]{2}/.test(text)) {
                Tool.msg('Decoded - this string looks double-encoded, you may need to decode again', 'warn');
            } else {
                Tool.msg('Decoded successfully');
            }
        } catch (err) {
            Tool.msg('Malformed percent-encoding: ' + err.message, 'error');
        }
    }

    function row(label, value, highlight) {
        if (value === '' || value == null) return '';
        return '<tr><td class="key">' + label + '</td>'
             + '<td class="' + (highlight ? 'val' : '') + '">' + Tool.esc(value) + '</td></tr>';
    }

    function parseUrl() {
        var raw = $('decodedInput').value.trim();
        var partsBody = $('urlPartsBody');
        var queryBody = $('queryBody');

        lastParams = [];

        if (!raw) {
            partsBody.innerHTML = '<tr><td colspan="2" style="color:#405060;">Enter a URL to see its components.</td></tr>';
            queryBody.innerHTML = '<tr><td colspan="4" style="color:#405060;">No query parameters found.</td></tr>';
            return;
        }

        var url;
        try {
            url = new URL(raw);
        } catch (e) {
            try {
                // Allow scheme-less input like "example.com/path?a=1"
                url = new URL('https://' + raw);
            } catch (e2) {
                partsBody.innerHTML = '<tr><td colspan="2" style="color:#405060;">Not a parseable URL &mdash; encoding still works above.</td></tr>';
                queryBody.innerHTML = '<tr><td colspan="4" style="color:#405060;">No query parameters found.</td></tr>';
                return;
            }
        }

        var html = row('Scheme', url.protocol.replace(':', ''), true)
                 + row('Host', url.hostname, true)
                 + row('Port', url.port || '(default)')
                 + row('Path', url.pathname, true)
                 + row('Query', url.search.replace(/^\?/, ''))
                 + row('Fragment', url.hash.replace(/^#/, ''))
                 + row('Origin', url.origin);

        partsBody.innerHTML = html || '<tr><td colspan="2" style="color:#405060;">No components found.</td></tr>';

        var search = url.search.replace(/^\?/, '');

        if (!search) {
            queryBody.innerHTML = '<tr><td colspan="4" style="color:#405060;">No query parameters found.</td></tr>';
            return;
        }

        // Parse manually so the raw (still-encoded) value can be shown alongside the decoded one
        var rows = search.split('&').filter(Boolean).map(function (pair, i) {
            var eq = pair.indexOf('=');
            var key = eq === -1 ? pair : pair.slice(0, eq);
            var val = eq === -1 ? '' : pair.slice(eq + 1);

            var decodedKey, decodedVal;
            try { decodedKey = decodeURIComponent(key.replace(/\+/g, ' ')); } catch (e) { decodedKey = key; }
            try { decodedVal = decodeURIComponent(val.replace(/\+/g, ' ')); } catch (e) { decodedVal = val + ' (malformed)'; }

            lastParams.push({ key: decodedKey, value: decodedVal });

            return '<tr><td class="key">' + (i + 1) + '</td>'
                 + '<td class="val">' + Tool.esc(decodedKey) + '</td>'
                 + '<td>' + Tool.esc(val) + '</td>'
                 + '<td class="val">' + Tool.esc(decodedVal) + '</td></tr>';
        });

        queryBody.innerHTML = rows.join('');
    }

    Tool.ready(function () {
        $('btnEncode').addEventListener('click', encode);
        $('btnDecode').addEventListener('click', decode);
        $('decodedInput').addEventListener('input', Tool.debounce(parseUrl, 200));

        $('btnCopyEncoded').addEventListener('click', function () { Tool.copyEl('encodedInput', 'Encoded string copied'); });
        $('btnCopyDecoded').addEventListener('click', function () { Tool.copyEl('decodedInput', 'Decoded string copied'); });

        $('btnCopyJson').addEventListener('click', function () {
            if (!lastParams.length) {
                Tool.msg('No parameters to copy', 'error');
                return;
            }
            var obj = {};
            lastParams.forEach(function (p) {
                // Repeated keys collapse into an array, matching common server behaviour
                if (Object.prototype.hasOwnProperty.call(obj, p.key)) {
                    if (!Array.isArray(obj[p.key])) obj[p.key] = [obj[p.key]];
                    obj[p.key].push(p.value);
                } else {
                    obj[p.key] = p.value;
                }
            });
            Tool.copy(JSON.stringify(obj, null, 2), 'Parameters copied as JSON');
        });

        $('btnClear').addEventListener('click', function () {
            $('decodedInput').value = '';
            $('encodedInput').value = '';
            parseUrl();
            Tool.msg('Cleared');
        });
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
