<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Regex Tester & Debugger";
$page_description = "Free online regex tester with live match highlighting, capture group tables, replace preview and a built-in cheat sheet. Runs safely in your browser with backtracking protection.";
$page_keywords = "regex tester, regular expression tester, regex debugger, javascript regex, regex online, capture groups, regex replace";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/regex-tester.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.rx-bar {
    display: flex;
    align-items: stretch;
    font-family: "Share Tech Mono", monospace;
}
.rx-delim {
    background: #152030;
    border: 1px solid #2a4050;
    color: #506070;
    display: flex;
    align-items: center;
    padding: 0 10px;
    font-size: 14px;
}
.rx-pattern {
    flex: 1;
    border-left: none;
    border-right: none;
    font-size: 13px;
}
.rx-flags {
    width: 90px;
    border-left: none;
    font-size: 13px;
    text-align: center;
}
.rx-highlight {
    background: #0a1018;
    border: 1px solid #2a4050;
    padding: 12px;
    font-family: "Share Tech Mono", monospace;
    font-size: 12px;
    line-height: 1.7;
    white-space: pre-wrap;
    overflow-wrap: break-word;
    min-height: 200px;
    max-height: 520px;
    overflow: auto;
}
.rx-cheat {
    columns: 2;
    column-gap: 2rem;
}
@media (max-width: 700px) { .rx-cheat { columns: 1; } }
.rx-cheat dl { break-inside: avoid; margin-bottom: 10px; }
.rx-cheat dt {
    font-family: "Share Tech Mono", monospace;
    font-size: 12px;
    color: #4a9ead;
}
.rx-cheat dd {
    font-family: "Share Tech Mono", monospace;
    font-size: 11px;
    color: #7090a8;
    margin: 0 0 4px 0;
}
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [REGEX_TESTER_TOOL]
    FUNCTION: Regex Tester & Debugger Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Live regex matching with worker-based timeout protection, group table and replace preview
    UniqueID: 900200
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Regex Tester'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">REGEX TESTER</h1>
        <p class="lead text-muted">Live matching, capture groups and replace preview</p>
    </section>

    <section class="tool-section">
        <label class="tool-label" for="pattern">Regular Expression</label>
        <div class="rx-bar">
            <span class="rx-delim">/</span>
            <input type="text" id="pattern" class="tool-input rx-pattern" placeholder="(\w+)@(\w+)\.com" spellcheck="false">
            <span class="rx-delim">/</span>
            <input type="text" id="flags" class="tool-input rx-flags" value="gm" placeholder="gim" spellcheck="false">
        </div>

        <div class="tool-toggles">
            <label class="tool-toggle"><input type="checkbox" class="flag" data-flag="g" checked> g &mdash; global</label>
            <label class="tool-toggle"><input type="checkbox" class="flag" data-flag="i"> i &mdash; ignore case</label>
            <label class="tool-toggle"><input type="checkbox" class="flag" data-flag="m" checked> m &mdash; multiline</label>
            <label class="tool-toggle"><input type="checkbox" class="flag" data-flag="s"> s &mdash; dotall</label>
            <label class="tool-toggle"><input type="checkbox" class="flag" data-flag="u"> u &mdash; unicode</label>
            <label class="tool-toggle"><input type="checkbox" class="flag" data-flag="y"> y &mdash; sticky</label>
        </div>

        <div id="message" class="tool-msg"></div>
    </section>

    <section class="tool-section">
        <label class="tool-label" for="testText">Test String</label>
        <textarea id="testText" class="tool-textarea wrap" style="min-height:180px;" spellcheck="false" placeholder="Paste the text you want to match against..."></textarea>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnRun">RUN</button>
            <button type="button" class="btn-scifi" id="btnSample">LOAD SAMPLE</button>
            <button type="button" class="btn-scifi" id="btnCopyMatches">COPY MATCHES</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
            <span id="matchCount" class="tool-chip">0 MATCHES</span>
        </div>

        <label class="tool-label">Match Highlighting</label>
        <div class="rx-highlight" id="highlight">Matches will be highlighted here...</div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">MATCHES &amp; CAPTURE GROUPS</h2>
        <div class="tool-table-wrap">
            <table class="tool-kv">
                <thead><tr><th>#</th><th>Index</th><th>Match</th><th>Groups</th></tr></thead>
                <tbody id="matchBody">
                    <tr><td colspan="4" style="color:#405060;">Enter a pattern and test string.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">REPLACE PREVIEW</h2>
        <label class="tool-label" for="replaceInput">Replacement (use <code>$1</code>, <code>$2</code>, <code>$&lt;name&gt;</code> for groups)</label>
        <input type="text" id="replaceInput" class="tool-input" placeholder="$1 at $2" spellcheck="false">
        <div class="tool-output tool-output-sm mt-3" style="min-height:120px;"><pre id="replaceOut">Replacement result appears here...</pre></div>
        <div class="tool-actions">
            <button type="button" class="btn-scifi" id="btnCopyReplace">COPY RESULT</button>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">CHEAT SHEET</h2>
        <div class="rx-cheat">
            <dl><dt>.</dt><dd>any character except newline</dd></dl>
            <dl><dt>\d \D</dt><dd>digit / non-digit</dd></dl>
            <dl><dt>\w \W</dt><dd>word char [A-Za-z0-9_] / not</dd></dl>
            <dl><dt>\s \S</dt><dd>whitespace / non-whitespace</dd></dl>
            <dl><dt>[abc]</dt><dd>any one of a, b, c</dd></dl>
            <dl><dt>[^abc]</dt><dd>anything except a, b, c</dd></dl>
            <dl><dt>[a-z]</dt><dd>character range</dd></dl>
            <dl><dt>^ $</dt><dd>start / end (of line with m flag)</dd></dl>
            <dl><dt>\b \B</dt><dd>word boundary / not a boundary</dd></dl>
            <dl><dt>* + ?</dt><dd>0+, 1+, 0 or 1</dd></dl>
            <dl><dt>{n} {n,} {n,m}</dt><dd>exactly n, n or more, n to m</dd></dl>
            <dl><dt>*? +? ??</dt><dd>lazy (shortest match)</dd></dl>
            <dl><dt>(abc)</dt><dd>capture group</dd></dl>
            <dl><dt>(?:abc)</dt><dd>non-capturing group</dd></dl>
            <dl><dt>(?&lt;name&gt;abc)</dt><dd>named capture group</dd></dl>
            <dl><dt>a|b</dt><dd>alternation</dd></dl>
            <dl><dt>(?=abc)</dt><dd>positive lookahead</dd></dl>
            <dl><dt>(?!abc)</dt><dd>negative lookahead</dd></dl>
            <dl><dt>(?&lt;=abc)</dt><dd>positive lookbehind</dd></dl>
            <dl><dt>(?&lt;!abc)</dt><dd>negative lookbehind</dd></dl>
            <dl><dt>\1 \k&lt;name&gt;</dt><dd>backreference</dd></dl>
            <dl><dt>\ </dt><dd>escape a special character</dd></dl>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>This tester uses the JavaScript regex engine, so what you see here is exactly what <code>String.match()</code> and <code>String.replace()</code> will do in your code. Matching runs inside a Web Worker with a hard time limit, so a catastrophically backtracking pattern like <code>(a+)+$</code> aborts cleanly instead of freezing the tab &mdash; which also makes this a safe place to demonstrate ReDoS behaviour.</p>
        <p class="tool-hint">Note: JavaScript regex syntax differs from PCRE (PHP), RE2 (Go) and Python's <code>re</code> in places &mdash; notably possessive quantifiers and atomic groups, which JavaScript does not support.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [REGEX_TESTER_LOGIC]
    FUNCTION: Regex Tester Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Worker-isolated regex execution with timeout, highlighting and group extraction
    UniqueID: 900201
=========================================================== */
(function () {
    'use strict';

    var TIMEOUT_MS = 2000;
    var worker = null;
    var timer = null;
    var lastMatches = [];

    var SAMPLE_TEXT = 'Contact us at support@zcomstudios.com or sales@example.com.\n'
        + 'Order #10432 shipped 2026-08-04, order #10433 ships 2026-08-11.\n'
        + 'Server 10.0.0.14 responded in 240ms; server 10.0.0.27 timed out.\n'
        + 'Visit https://zcomstudios.com/tools for more utilities.';

    /* Worker source - runs the regex in an isolated thread we can terminate */
    var WORKER_SRC = [
        'self.onmessage = function (e) {',
        '  var d = e.data;',
        '  try {',
        '    var re = new RegExp(d.pattern, d.flags);',
        '    var out = [];',
        '    if (d.flags.indexOf("g") === -1) {',
        '      var m = re.exec(d.text);',
        '      if (m) out.push({ index: m.index, match: m[0], groups: Array.prototype.slice.call(m, 1), named: m.groups || null });',
        '    } else {',
        '      var m2, guard = 0;',
        '      while ((m2 = re.exec(d.text)) !== null) {',
        '        out.push({ index: m2.index, match: m2[0], groups: Array.prototype.slice.call(m2, 1), named: m2.groups || null });',
        '        if (m2[0] === "") re.lastIndex++;',   // avoid infinite loop on empty matches
        '        if (++guard > 10000) break;',
        '      }',
        '    }',
        '    var replaced = null;',
        '    if (d.replacement !== null) replaced = d.text.replace(re, d.replacement);',
        '    self.postMessage({ ok: true, matches: out, replaced: replaced });',
        '  } catch (err) {',
        '    self.postMessage({ ok: false, error: err.message });',
        '  }',
        '};'
    ].join('\n');

    function $(id) { return document.getElementById(id); }

    function spawnWorker() {
        if (worker) worker.terminate();
        var blob = new Blob([WORKER_SRC], { type: 'application/javascript' });
        worker = new Worker(URL.createObjectURL(blob));
        worker.onmessage = onResult;
    }

    function run() {
        var pattern = $('pattern').value;
        var flags = $('flags').value;
        var text = $('testText').value;

        if (!pattern) {
            $('highlight').textContent = 'Matches will be highlighted here...';
            $('matchBody').innerHTML = '<tr><td colspan="4" style="color:#405060;">Enter a pattern and test string.</td></tr>';
            $('matchCount').textContent = '0 MATCHES';
            $('matchCount').className = 'tool-chip';
            return;
        }

        if (!worker) spawnWorker();

        if (timer) clearTimeout(timer);
        timer = setTimeout(function () {
            // Pattern is still running - almost certainly catastrophic backtracking
            spawnWorker();
            Tool.msg('Pattern timed out after ' + (TIMEOUT_MS / 1000)
                + 's and was aborted. This usually means catastrophic backtracking (nested quantifiers like (a+)+).', 'error');
            $('matchCount').textContent = 'TIMED OUT';
            $('matchCount').className = 'tool-chip err';
        }, TIMEOUT_MS);

        worker.postMessage({
            pattern: pattern,
            flags: flags,
            text: text,
            replacement: $('replaceInput').value || null
        });
    }

    function onResult(e) {
        if (timer) clearTimeout(timer);
        var data = e.data;

        if (!data.ok) {
            Tool.msg('Invalid pattern: ' + data.error, 'error');
            $('matchCount').textContent = 'SYNTAX ERROR';
            $('matchCount').className = 'tool-chip err';
            $('highlight').textContent = $('testText').value;
            return;
        }

        lastMatches = data.matches;
        renderHighlight(data.matches);
        renderTable(data.matches);

        $('matchCount').textContent = data.matches.length + ' MATCH' + (data.matches.length === 1 ? '' : 'ES');
        $('matchCount').className = 'tool-chip ' + (data.matches.length ? 'ok' : '');

        $('replaceOut').textContent = data.replaced !== null
            ? data.replaced
            : 'Replacement result appears here...';
    }

    function renderHighlight(matches) {
        var text = $('testText').value;
        var el = $('highlight');

        if (!text) {
            el.textContent = 'Matches will be highlighted here...';
            return;
        }

        if (!matches.length) {
            el.textContent = text;
            return;
        }

        var html = '';
        var cursor = 0;

        matches.forEach(function (m, i) {
            if (m.index < cursor) return;   // skip overlaps
            html += Tool.esc(text.slice(cursor, m.index));
            html += '<mark class="tool-hit' + (i % 2 ? ' alt' : '') + '" title="Match '
                 + (i + 1) + ' at index ' + m.index + '">'
                 + Tool.esc(m.match) + '</mark>';
            cursor = m.index + m.match.length;
        });

        html += Tool.esc(text.slice(cursor));
        el.innerHTML = html;
    }

    function renderTable(matches) {
        var body = $('matchBody');

        if (!matches.length) {
            body.innerHTML = '<tr><td colspan="4" style="color:#405060;">No matches.</td></tr>';
            return;
        }

        body.innerHTML = matches.slice(0, 200).map(function (m, i) {
            var groups = '';

            if (m.named && Object.keys(m.named).length) {
                groups = Object.keys(m.named).map(function (k) {
                    return '<span class="tool-chip">' + Tool.esc(k) + ': ' + Tool.esc(m.named[k]) + '</span>';
                }).join(' ');
            } else if (m.groups.length) {
                groups = m.groups.map(function (g, gi) {
                    return '<span class="tool-chip">$' + (gi + 1) + ': ' + Tool.esc(g === undefined ? '(undefined)' : g) + '</span>';
                }).join(' ');
            } else {
                groups = '<span style="color:#405060;">no groups</span>';
            }

            return '<tr><td class="key">' + (i + 1) + '</td>'
                 + '<td>' + m.index + '</td>'
                 + '<td class="val">' + Tool.esc(m.match) + '</td>'
                 + '<td>' + groups + '</td></tr>';
        }).join('') + (matches.length > 200
            ? '<tr><td colspan="4" style="color:#c8a050;">Showing first 200 of ' + matches.length + ' matches.</td></tr>'
            : '');
    }

    function syncFlagsFromCheckboxes() {
        var flags = '';
        document.querySelectorAll('.flag').forEach(function (cb) {
            if (cb.checked) flags += cb.getAttribute('data-flag');
        });
        $('flags').value = flags;
        run();
    }

    function syncCheckboxesFromFlags() {
        var flags = $('flags').value;
        document.querySelectorAll('.flag').forEach(function (cb) {
            cb.checked = flags.indexOf(cb.getAttribute('data-flag')) !== -1;
        });
        run();
    }

    Tool.ready(function () {
        spawnWorker();

        var debounced = Tool.debounce(run, 250);
        $('pattern').addEventListener('input', debounced);
        $('testText').addEventListener('input', debounced);
        $('replaceInput').addEventListener('input', debounced);
        $('flags').addEventListener('input', Tool.debounce(syncCheckboxesFromFlags, 250));

        document.querySelectorAll('.flag').forEach(function (cb) {
            cb.addEventListener('change', syncFlagsFromCheckboxes);
        });

        $('btnRun').addEventListener('click', run);

        $('btnSample').addEventListener('click', function () {
            $('pattern').value = '(\\w+)@([\\w.]+)\\.(com|org|net)';
            $('flags').value = 'gm';
            $('testText').value = SAMPLE_TEXT;
            $('replaceInput').value = '$1 [at] $2';
            syncCheckboxesFromFlags();
            Tool.msg('Sample loaded - try the other patterns in the cheat sheet too');
        });

        $('btnCopyMatches').addEventListener('click', function () {
            if (!lastMatches.length) {
                Tool.msg('No matches to copy', 'error');
                return;
            }
            Tool.copy(lastMatches.map(function (m) { return m.match; }).join('\n'),
                lastMatches.length + ' match(es) copied');
        });

        $('btnCopyReplace').addEventListener('click', function () { Tool.copyEl('replaceOut', 'Result copied'); });

        $('btnClear').addEventListener('click', function () {
            $('pattern').value = '';
            $('testText').value = '';
            $('replaceInput').value = '';
            run();
            Tool.msg('Cleared');
        });
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
