<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Diff Checker - Compare Text & Code";
$page_description = "Free online diff checker. Compare two blocks of text or code side by side with line and word level highlighting, ignore-whitespace options and unified diff export.";
$page_keywords = "diff checker, text compare, compare two files, code diff online, text difference, unified diff generator";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/diff-checker.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.diff-out {
    background: #0a1018;
    border: 1px solid #2a4050;
    font-family: "Share Tech Mono", monospace;
    font-size: 12px;
    line-height: 1.6;
    padding: 8px 0;
    max-height: 640px;
    overflow: auto;
}
.diff-side {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: #2a4050;
}
.diff-side > div {
    background: #0a1018;
    overflow-x: auto;
}
.diff-empty {
    background: rgba(42, 64, 80, 0.15);
}
.diff-inline-add {
    background: rgba(90, 168, 120, 0.35);
    color: #dff5e8;
}
.diff-inline-del {
    background: rgba(200, 80, 80, 0.35);
    color: #ffe0e0;
    text-decoration: line-through;
}
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [DIFF_CHECKER_TOOL]
    FUNCTION: Diff Checker Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: LCS-based line diff with word-level refinement, side-by-side and unified views
    UniqueID: 900210
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Diff Checker'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">DIFF CHECKER</h1>
        <p class="lead text-muted">Compare two texts line by line, word by word</p>
    </section>

    <section class="tool-section">
        <div class="tool-grid-2">
            <div>
                <label class="tool-label" for="leftInput">Original</label>
                <textarea id="leftInput" class="tool-textarea" spellcheck="false" placeholder="Paste the original text..."></textarea>
            </div>
            <div>
                <label class="tool-label" for="rightInput">Changed</label>
                <textarea id="rightInput" class="tool-textarea" spellcheck="false" placeholder="Paste the modified text..."></textarea>
            </div>
        </div>

        <div class="tool-toggles">
            <label class="tool-toggle"><input type="checkbox" id="ignoreWs"> Ignore leading/trailing whitespace</label>
            <label class="tool-toggle"><input type="checkbox" id="ignoreCase"> Ignore case</label>
            <label class="tool-toggle"><input type="checkbox" id="ignoreBlank"> Ignore blank lines</label>
            <label class="tool-toggle"><input type="checkbox" id="wordLevel" checked> Word-level highlighting</label>
            <label class="tool-toggle"><input type="checkbox" id="sideBySide" checked> Side-by-side view</label>
        </div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnCompare">COMPARE</button>
            <button type="button" class="btn-scifi" id="btnSwap">SWAP SIDES</button>
            <button type="button" class="btn-scifi" id="btnUnified">COPY UNIFIED DIFF</button>
            <button type="button" class="btn-scifi" id="btnSample">LOAD SAMPLE</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div id="message" class="tool-msg"></div>

        <div class="tool-stats">
            <div class="tool-stat"><div class="tool-stat-value" id="statAdd" style="color:#5aa878;">0</div><div class="tool-stat-label">Added</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statDel" style="color:#c85050;">0</div><div class="tool-stat-label">Removed</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statSame">0</div><div class="tool-stat-label">Unchanged</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statSim">100%</div><div class="tool-stat-label">Similarity</div></div>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">DIFFERENCES</h2>
        <div class="diff-out" id="diffOut">
            <div style="padding:12px;color:#405060;">Paste text into both boxes and press Compare.</div>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">HOW TO USE</h2>
        <ul class="feature-list">
            <li>Paste the original on the left and the changed version on the right</li>
            <li>Green lines were added, red lines were removed, dim lines are unchanged</li>
            <li>Word-level highlighting narrows a changed line down to the exact words that differ</li>
            <li>"Ignore whitespace" is the fastest way to filter out pure re-indentation noise</li>
            <li>"Copy unified diff" produces standard <code>---/+++/@@</code> patch output</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Reviewing a config change, a minified bundle or two versions of a pasted log usually happens outside version control, where <code>git diff</code> is not an option. This checker gives you the same longest-common-subsequence algorithm Git uses, in the browser, with nothing uploaded &mdash; so it is safe for production configs and credentials-adjacent files.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [DIFF_CHECKER_LOGIC]
    FUNCTION: Diff Checker Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: LCS diff over lines, word-level refinement, side-by-side/inline rendering, unified output
    UniqueID: 900211
=========================================================== */
(function () {
    'use strict';

    var lastOps = [];

    function $(id) { return document.getElementById(id); }

    function normalize(line) {
        var out = line;
        if ($('ignoreWs').checked) out = out.trim();
        if ($('ignoreCase').checked) out = out.toLowerCase();
        return out;
    }

    function splitLines(text) {
        var lines = text.split(/\r\n|\r|\n/);
        if ($('ignoreBlank').checked) {
            lines = lines.filter(function (l) { return l.trim().length > 0; });
        }
        return lines;
    }

    /* ----------------------------------------------------
        Longest common subsequence over two token arrays.
        Returns an op list: {type: 'same'|'add'|'del', ...}
    ---------------------------------------------------- */
    function diff(a, b, eq) {
        var n = a.length, m = b.length;

        // Trim common prefix/suffix first - keeps the DP table small on big inputs
        var start = 0;
        while (start < n && start < m && eq(a[start], b[start])) start++;

        var endA = n, endB = m;
        while (endA > start && endB > start && eq(a[endA - 1], b[endB - 1])) { endA--; endB--; }

        var subA = a.slice(start, endA);
        var subB = b.slice(start, endB);

        var ops = [];
        for (var p = 0; p < start; p++) ops.push({ type: 'same', a: a[p], b: b[p], ai: p, bi: p });

        // Guard against pathological memory use on very large inputs
        if (subA.length * subB.length > 6000000) {
            subA.forEach(function (line, i) { ops.push({ type: 'del', a: line, ai: start + i }); });
            subB.forEach(function (line, i) { ops.push({ type: 'add', b: line, bi: start + i }); });
        } else {
            var rows = subA.length + 1, cols = subB.length + 1;
            var table = new Uint32Array(rows * cols);

            for (var i = subA.length - 1; i >= 0; i--) {
                for (var j = subB.length - 1; j >= 0; j--) {
                    table[i * cols + j] = eq(subA[i], subB[j])
                        ? table[(i + 1) * cols + (j + 1)] + 1
                        : Math.max(table[(i + 1) * cols + j], table[i * cols + (j + 1)]);
                }
            }

            var x = 0, y = 0;
            while (x < subA.length && y < subB.length) {
                if (eq(subA[x], subB[y])) {
                    ops.push({ type: 'same', a: subA[x], b: subB[y], ai: start + x, bi: start + y });
                    x++; y++;
                } else if (table[(x + 1) * cols + y] >= table[x * cols + (y + 1)]) {
                    ops.push({ type: 'del', a: subA[x], ai: start + x });
                    x++;
                } else {
                    ops.push({ type: 'add', b: subB[y], bi: start + y });
                    y++;
                }
            }
            while (x < subA.length) { ops.push({ type: 'del', a: subA[x], ai: start + x }); x++; }
            while (y < subB.length) { ops.push({ type: 'add', b: subB[y], bi: start + y }); y++; }
        }

        for (var q = 0; q < n - endA; q++) {
            ops.push({ type: 'same', a: a[endA + q], b: b[endB + q], ai: endA + q, bi: endB + q });
        }

        return ops;
    }

    /* Word-level diff between two single lines, returns {left, right} HTML */
    function wordDiff(oldLine, newLine) {
        var tokenize = function (s) { return s.split(/(\s+)/).filter(function (t) { return t !== ''; }); };
        var aw = tokenize(oldLine);
        var bw = tokenize(newLine);

        var ops = diff(aw, bw, function (x, y) { return x === y; });

        var left = '', right = '';
        ops.forEach(function (op) {
            if (op.type === 'same') {
                left += Tool.esc(op.a);
                right += Tool.esc(op.b);
            } else if (op.type === 'del') {
                left += '<span class="diff-inline-del">' + Tool.esc(op.a) + '</span>';
            } else {
                right += '<span class="diff-inline-add">' + Tool.esc(op.b) + '</span>';
            }
        });

        return { left: left, right: right };
    }

    /* Pair up adjacent del/add runs so they can be shown on the same row */
    function pairOps(ops) {
        var pairs = [];
        var i = 0;

        while (i < ops.length) {
            if (ops[i].type === 'same') {
                pairs.push({ type: 'same', left: ops[i].a, right: ops[i].b, ai: ops[i].ai, bi: ops[i].bi });
                i++;
                continue;
            }

            var dels = [], adds = [];
            while (i < ops.length && ops[i].type === 'del') { dels.push(ops[i]); i++; }
            while (i < ops.length && ops[i].type === 'add') { adds.push(ops[i]); i++; }

            var max = Math.max(dels.length, adds.length);
            for (var k = 0; k < max; k++) {
                pairs.push({
                    type: 'change',
                    left: dels[k] ? dels[k].a : null,
                    right: adds[k] ? adds[k].b : null,
                    ai: dels[k] ? dels[k].ai : null,
                    bi: adds[k] ? adds[k].bi : null
                });
            }
        }

        return pairs;
    }

    function renderSideBySide(pairs) {
        var useWords = $('wordLevel').checked;
        var leftHtml = '', rightHtml = '';

        pairs.forEach(function (p) {
            if (p.type === 'same') {
                leftHtml += '<span class="diff-line diff-ctx"><span class="diff-gutter">' + (p.ai + 1) + '</span>' + Tool.esc(p.left) + '</span>';
                rightHtml += '<span class="diff-line diff-ctx"><span class="diff-gutter">' + (p.bi + 1) + '</span>' + Tool.esc(p.right) + '</span>';
                return;
            }

            var lContent, rContent;

            if (useWords && p.left !== null && p.right !== null) {
                var wd = wordDiff(p.left, p.right);
                lContent = wd.left;
                rContent = wd.right;
            } else {
                lContent = p.left !== null ? Tool.esc(p.left) : '';
                rContent = p.right !== null ? Tool.esc(p.right) : '';
            }

            leftHtml += p.left !== null
                ? '<span class="diff-line diff-del"><span class="diff-gutter">' + (p.ai + 1) + '</span>' + lContent + '</span>'
                : '<span class="diff-line diff-empty"><span class="diff-gutter"></span></span>';

            rightHtml += p.right !== null
                ? '<span class="diff-line diff-add"><span class="diff-gutter">' + (p.bi + 1) + '</span>' + rContent + '</span>'
                : '<span class="diff-line diff-empty"><span class="diff-gutter"></span></span>';
        });

        return '<div class="diff-side"><div>' + leftHtml + '</div><div>' + rightHtml + '</div></div>';
    }

    function renderInline(ops) {
        return ops.map(function (op) {
            if (op.type === 'same') {
                return '<span class="diff-line diff-ctx"><span class="diff-gutter">' + (op.ai + 1) + '</span>  ' + Tool.esc(op.a) + '</span>';
            }
            if (op.type === 'del') {
                return '<span class="diff-line diff-del"><span class="diff-gutter">' + (op.ai + 1) + '</span>- ' + Tool.esc(op.a) + '</span>';
            }
            return '<span class="diff-line diff-add"><span class="diff-gutter">' + (op.bi + 1) + '</span>+ ' + Tool.esc(op.b) + '</span>';
        }).join('');
    }

    function compare() {
        var left = $('leftInput').value;
        var right = $('rightInput').value;

        if (!left && !right) {
            $('diffOut').innerHTML = '<div style="padding:12px;color:#405060;">Paste text into both boxes and press Compare.</div>';
            return;
        }

        var a = splitLines(left);
        var b = splitLines(right);

        var ops = diff(a, b, function (x, y) { return normalize(x) === normalize(y); });
        lastOps = ops;

        var added = ops.filter(function (o) { return o.type === 'add'; }).length;
        var removed = ops.filter(function (o) { return o.type === 'del'; }).length;
        var same = ops.filter(function (o) { return o.type === 'same'; }).length;
        var total = ops.length;

        $('statAdd').textContent = added;
        $('statDel').textContent = removed;
        $('statSame').textContent = same;
        $('statSim').textContent = total ? Math.round(same / total * 100) + '%' : '100%';

        if (!added && !removed) {
            $('diffOut').innerHTML = '<div style="padding:12px;color:#5aa878;">The two texts are identical'
                + ($('ignoreWs').checked || $('ignoreCase').checked || $('ignoreBlank').checked ? ' under the current ignore options.' : '.') + '</div>';
            return;
        }

        $('diffOut').innerHTML = $('sideBySide').checked
            ? renderSideBySide(pairOps(ops))
            : renderInline(ops);
    }

    function unifiedDiff() {
        if (!lastOps.length) return '';

        var header = '--- original\n+++ changed\n';
        var body = lastOps.map(function (op) {
            if (op.type === 'same') return ' ' + op.a;
            if (op.type === 'del') return '-' + op.a;
            return '+' + op.b;
        }).join('\n');

        return header + body;
    }

    Tool.ready(function () {
        var debounced = Tool.debounce(compare, 350);

        $('leftInput').addEventListener('input', debounced);
        $('rightInput').addEventListener('input', debounced);

        ['ignoreWs', 'ignoreCase', 'ignoreBlank', 'wordLevel', 'sideBySide'].forEach(function (id) {
            $(id).addEventListener('change', compare);
        });

        $('btnCompare').addEventListener('click', compare);

        $('btnSwap').addEventListener('click', function () {
            var tmp = $('leftInput').value;
            $('leftInput').value = $('rightInput').value;
            $('rightInput').value = tmp;
            compare();
            Tool.msg('Sides swapped');
        });

        $('btnUnified').addEventListener('click', function () {
            var text = unifiedDiff();
            if (!text) {
                Tool.msg('Run a comparison first', 'error');
                return;
            }
            Tool.copy(text, 'Unified diff copied');
        });

        $('btnSample').addEventListener('click', function () {
            $('leftInput').value = 'function greet(name) {\n    var msg = "Hello " + name;\n    console.log(msg);\n    return msg;\n}';
            $('rightInput').value = 'function greet(name, greeting) {\n    const msg = `${greeting} ${name}`;\n    console.log(msg);\n    return msg.trim();\n}';
            compare();
            Tool.msg('Sample loaded');
        });

        $('btnClear').addEventListener('click', function () {
            $('leftInput').value = '';
            $('rightInput').value = '';
            lastOps = [];
            compare();
            Tool.msg('Cleared');
        });
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
