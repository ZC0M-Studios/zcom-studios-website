<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Markdown Previewer & HTML Converter";
$page_description = "Free online Markdown editor with live preview. Write Markdown, see rendered output instantly, and export clean HTML. Supports tables, task lists, code fences and footnotes.";
$page_keywords = "markdown previewer, markdown editor online, markdown to html, md converter, live markdown preview, github flavored markdown";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/markdown-previewer.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.md-split {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
@media (max-width: 900px) { .md-split { grid-template-columns: 1fr; } }
.md-editor {
    min-height: 480px;
    font-size: 13px;
}
.md-preview-pane { min-height: 480px; }
.md-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-bottom: 6px;
}
.md-tool-btn {
    font-family: "Share Tech Mono", monospace;
    font-size: 10px;
    padding: 5px 10px;
    background: #101a28;
    border: 1px solid #2a4050;
    color: #7090a8;
    cursor: pointer;
}
.md-tool-btn:hover { border-color: #4a9ead; color: #4a9ead; }
.tool-preview ul.md-tasks { list-style: none; padding-left: 1.2em; }
.tool-preview ul.md-tasks li::marker { content: ""; }
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [MARKDOWN_PREVIEWER_TOOL]
    FUNCTION: Markdown Previewer & HTML Converter Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Dependency-free Markdown renderer with live split preview and HTML export
    UniqueID: 900240
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Markdown Previewer'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">MARKDOWN PREVIEWER</h1>
        <p class="lead text-muted">Write on the left, see it rendered on the right</p>
    </section>

    <section class="tool-section">
        <div class="md-split">
            <div>
                <label class="tool-label" for="mdInput">Markdown</label>
                <div class="md-toolbar">
                    <button type="button" class="md-tool-btn" data-wrap="**|**">BOLD</button>
                    <button type="button" class="md-tool-btn" data-wrap="*|*">ITALIC</button>
                    <button type="button" class="md-tool-btn" data-wrap="`|`">CODE</button>
                    <button type="button" class="md-tool-btn" data-prefix="# ">H1</button>
                    <button type="button" class="md-tool-btn" data-prefix="## ">H2</button>
                    <button type="button" class="md-tool-btn" data-prefix="- ">LIST</button>
                    <button type="button" class="md-tool-btn" data-prefix="> ">QUOTE</button>
                    <button type="button" class="md-tool-btn" data-wrap="[|](url)">LINK</button>
                    <button type="button" class="md-tool-btn" data-block="```\n|\n```">FENCE</button>
                    <button type="button" class="md-tool-btn" data-prefix="- [ ] ">TASK</button>
                </div>
                <textarea id="mdInput" class="tool-textarea wrap md-editor" spellcheck="false" placeholder="# Hello&#10;&#10;Write **Markdown** here..."></textarea>
            </div>
            <div>
                <label class="tool-label">Preview</label>
                <div class="md-toolbar">
                    <button type="button" class="md-tool-btn" id="btnCopyHtml">COPY HTML</button>
                    <button type="button" class="md-tool-btn" id="btnCopyMd">COPY MARKDOWN</button>
                    <button type="button" class="md-tool-btn" id="btnDownloadMd">DOWNLOAD .MD</button>
                    <button type="button" class="md-tool-btn" id="btnDownloadHtml">DOWNLOAD .HTML</button>
                    <button type="button" class="md-tool-btn" id="btnSample">SAMPLE</button>
                    <button type="button" class="md-tool-btn" id="btnClear">CLEAR</button>
                </div>
                <div class="tool-preview md-preview-pane" id="mdPreview">
                    <p style="color:#405060;">Rendered output appears here...</p>
                </div>
            </div>
        </div>

        <div id="message" class="tool-msg"></div>

        <div class="tool-stats">
            <div class="tool-stat"><div class="tool-stat-value" id="statWords">0</div><div class="tool-stat-label">Words</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statChars">0</div><div class="tool-stat-label">Characters</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statRead">0m</div><div class="tool-stat-label">Reading Time</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statHeadings">0</div><div class="tool-stat-label">Headings</div></div>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">GENERATED HTML</h2>
        <div class="tool-output" style="min-height:180px;"><pre id="htmlOut">HTML source appears here...</pre></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">SUPPORTED SYNTAX</h2>
        <ul class="feature-list">
            <li>ATX headings <code># </code> through <code>###### </code>, plus setext underlines</li>
            <li>Bold, italic, bold-italic, <code>~~strikethrough~~</code> and inline code</li>
            <li>Fenced code blocks with language hints, and indented code blocks</li>
            <li>Ordered, unordered and nested lists, plus <code>- [ ]</code> task lists</li>
            <li>Tables with alignment row, blockquotes, horizontal rules</li>
            <li>Links, images, autolinks and reference-free inline syntax</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Writing a README, a changelog or a blog post is much faster when you can see the rendered result as you type. This previewer is dependency-free &mdash; no CDN, no tracking &mdash; and escapes all HTML in your source by default, so pasting untrusted Markdown cannot inject scripts into the preview pane. The exported HTML is clean and unstyled, ready to drop into your own template.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [MARKDOWN_PREVIEWER_LOGIC]
    FUNCTION: Markdown Renderer & Preview Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Block and inline Markdown parsing to HTML with escaping, plus editor helpers
    UniqueID: 900241
=========================================================== */
(function () {
    'use strict';

    var SAMPLE = [
        '# Project Title',
        '',
        'A short description with **bold**, *italic*, `inline code` and ~~strikethrough~~.',
        '',
        '## Installation',
        '',
        '```bash',
        'git clone https://github.com/example/repo.git',
        'cd repo && npm install',
        '```',
        '',
        '## Features',
        '',
        '- Fast and dependency free',
        '- Works offline',
        '  - Even nested items',
        '- [x] Task complete',
        '- [ ] Task pending',
        '',
        '## Comparison',
        '',
        '| Tool | Size | Speed |',
        '|------|-----:|:-----:|',
        '| This | 8 KB | Fast |',
        '| Other | 120 KB | Slower |',
        '',
        '> Blockquotes work too.',
        '> Across multiple lines.',
        '',
        '---',
        '',
        'See the [tools index](https://zcomstudios.com/tools.php) for more.'
    ].join('\n');

    function $(id) { return document.getElementById(id); }

    function esc(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    /* Only allow safe URL schemes in links and images */
    function safeUrl(url) {
        var trimmed = String(url).trim();
        if (/^(https?:|mailto:|tel:|#|\/|\.)/i.test(trimmed)) return esc(trimmed);
        return '#';
    }

    /* ---------- Inline rendering ---------- */
    function inline(text) {
        var out = esc(text);

        // Code spans first - their contents must not be further processed
        var codes = [];
        out = out.replace(/`([^`]+)`/g, function (_, code) {
            codes.push(code);
            return ' CODE' + (codes.length - 1) + ' ';
        });

        // Images before links, since the syntax overlaps
        out = out.replace(/!\[([^\]]*)\]\(([^)\s]+)(?:\s+"([^"]*)")?\)/g, function (_, alt, url, title) {
            return '<img src="' + safeUrl(url) + '" alt="' + alt + '"' + (title ? ' title="' + title + '"' : '') + '>';
        });

        out = out.replace(/\[([^\]]+)\]\(([^)\s]+)(?:\s+"([^"]*)")?\)/g, function (_, label, url, title) {
            return '<a href="' + safeUrl(url) + '"' + (title ? ' title="' + title + '"' : '') + '>' + label + '</a>';
        });

        // Bare URLs
        out = out.replace(/(^|[\s(])(https?:\/\/[^\s<)]+)/g, function (_, pre, url) {
            return pre + '<a href="' + safeUrl(url) + '">' + url + '</a>';
        });

        out = out.replace(/\*\*\*([^*]+)\*\*\*/g, '<strong><em>$1</em></strong>');
        out = out.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        out = out.replace(/__([^_]+)__/g, '<strong>$1</strong>');
        out = out.replace(/(^|[^*])\*([^*\n]+)\*/g, '$1<em>$2</em>');
        out = out.replace(/(^|[^_])_([^_\n]+)_/g, '$1<em>$2</em>');
        out = out.replace(/~~([^~]+)~~/g, '<del>$1</del>');

        // Restore code spans
        out = out.replace(/ CODE(\d+) /g, function (_, i) {
            return '<code>' + codes[parseInt(i, 10)] + '</code>';
        });

        return out;
    }

    /* ---------- Table rendering ---------- */
    function renderTable(lines) {
        var split = function (row) {
            return row.replace(/^\||\|$/g, '').split('|').map(function (c) { return c.trim(); });
        };

        var header = split(lines[0]);
        var aligns = split(lines[1]).map(function (spec) {
            if (/^:-+:$/.test(spec)) return 'center';
            if (/^-+:$/.test(spec)) return 'right';
            if (/^:-+$/.test(spec)) return 'left';
            return '';
        });

        var html = '<table><thead><tr>' + header.map(function (h, i) {
            return '<th' + (aligns[i] ? ' style="text-align:' + aligns[i] + '"' : '') + '>' + inline(h) + '</th>';
        }).join('') + '</tr></thead><tbody>';

        for (var r = 2; r < lines.length; r++) {
            var cells = split(lines[r]);
            html += '<tr>' + cells.map(function (c, i) {
                return '<td' + (aligns[i] ? ' style="text-align:' + aligns[i] + '"' : '') + '>' + inline(c) + '</td>';
            }).join('') + '</tr>';
        }

        return html + '</tbody></table>';
    }

    /* ---------- List rendering (handles one level of nesting) ---------- */
    function renderList(items) {
        var ordered = /^\s*\d+[.)]\s/.test(items[0]);
        var isTaskList = items.some(function (i) { return /^\s*[-*+]\s+\[[ xX]\]/.test(i); });

        var html = '<' + (ordered ? 'ol' : 'ul') + (isTaskList ? ' class="md-tasks"' : '') + '>';
        var openNested = false;

        items.forEach(function (item) {
            var indent = (item.match(/^\s*/) || [''])[0].length;
            var content = item.replace(/^\s*(?:[-*+]|\d+[.)])\s+/, '');

            var task = content.match(/^\[([ xX])\]\s*(.*)$/);
            var rendered;

            if (task) {
                rendered = '<input type="checkbox" disabled'
                    + (task[1].toLowerCase() === 'x' ? ' checked' : '') + '> ' + inline(task[2]);
            } else {
                rendered = inline(content);
            }

            if (indent >= 2) {
                if (!openNested) { html += '<' + (ordered ? 'ol' : 'ul') + '>'; openNested = true; }
                html += '<li>' + rendered + '</li>';
            } else {
                if (openNested) { html += '</' + (ordered ? 'ol' : 'ul') + '>'; openNested = false; }
                html += '<li>' + rendered + '</li>';
            }
        });

        if (openNested) html += '</' + (ordered ? 'ol' : 'ul') + '>';
        return html + '</' + (ordered ? 'ol' : 'ul') + '>';
    }

    /* ---------- Block parsing ---------- */
    function render(src) {
        var lines = src.replace(/\r\n?/g, '\n').split('\n');
        var html = '';
        var i = 0;

        while (i < lines.length) {
            var line = lines[i];

            // Fenced code block
            var fence = line.match(/^\s*(`{3,}|~{3,})\s*(\S+)?\s*$/);
            if (fence) {
                var marker = fence[1][0];
                var lang = fence[2] || '';
                var code = [];
                i++;
                while (i < lines.length && !new RegExp('^\\s*' + marker + '{3,}\\s*$').test(lines[i])) {
                    code.push(lines[i]);
                    i++;
                }
                i++;
                html += '<pre><code' + (lang ? ' class="language-' + esc(lang) + '"' : '') + '>'
                     + esc(code.join('\n')) + '</code></pre>';
                continue;
            }

            // Horizontal rule
            if (/^\s*([-*_])\s*(?:\1\s*){2,}$/.test(line)) {
                html += '<hr>';
                i++;
                continue;
            }

            // ATX heading
            var heading = line.match(/^\s*(#{1,6})\s+(.*?)\s*#*\s*$/);
            if (heading) {
                var level = heading[1].length;
                html += '<h' + level + '>' + inline(heading[2]) + '</h' + level + '>';
                i++;
                continue;
            }

            // Setext heading
            if (i + 1 < lines.length && line.trim() && /^\s*=+\s*$/.test(lines[i + 1])) {
                html += '<h1>' + inline(line.trim()) + '</h1>';
                i += 2;
                continue;
            }
            if (i + 1 < lines.length && line.trim() && /^\s*-{2,}\s*$/.test(lines[i + 1])) {
                html += '<h2>' + inline(line.trim()) + '</h2>';
                i += 2;
                continue;
            }

            // Table - needs a header row followed by an alignment row
            if (line.indexOf('|') !== -1 && i + 1 < lines.length && /^\s*\|?[\s:|-]+\|[\s:|-]*$/.test(lines[i + 1])) {
                var tableLines = [line, lines[i + 1]];
                i += 2;
                while (i < lines.length && lines[i].indexOf('|') !== -1 && lines[i].trim()) {
                    tableLines.push(lines[i]);
                    i++;
                }
                html += renderTable(tableLines);
                continue;
            }

            // Blockquote
            if (/^\s*>/.test(line)) {
                var quote = [];
                while (i < lines.length && /^\s*>/.test(lines[i])) {
                    quote.push(lines[i].replace(/^\s*>\s?/, ''));
                    i++;
                }
                html += '<blockquote>' + render(quote.join('\n')) + '</blockquote>';
                continue;
            }

            // Lists
            if (/^\s*(?:[-*+]|\d+[.)])\s+/.test(line)) {
                var items = [];
                while (i < lines.length && (/^\s*(?:[-*+]|\d+[.)])\s+/.test(lines[i]) || (/^\s{2,}\S/.test(lines[i]) && items.length))) {
                    items.push(lines[i]);
                    i++;
                }
                html += renderList(items);
                continue;
            }

            // Indented code block
            if (/^ {4}\S/.test(line)) {
                var indented = [];
                while (i < lines.length && (/^ {4}/.test(lines[i]) || !lines[i].trim())) {
                    indented.push(lines[i].replace(/^ {4}/, ''));
                    i++;
                }
                html += '<pre><code>' + esc(indented.join('\n').replace(/\n+$/, '')) + '</code></pre>';
                continue;
            }

            // Blank line
            if (!line.trim()) {
                i++;
                continue;
            }

            // Paragraph - gather until a blank line or a block-level construct
            var para = [];
            while (i < lines.length && lines[i].trim()
                   && !/^\s*(#{1,6}\s|>|(?:[-*+]|\d+[.)])\s|`{3,}|~{3,})/.test(lines[i])
                   && !/^\s*([-*_])\s*(?:\1\s*){2,}$/.test(lines[i])) {
                para.push(lines[i].trim());
                i++;
            }

            if (para.length) {
                // Two trailing spaces = hard line break
                html += '<p>' + para.map(inline).join('<br>\n') + '</p>';
            } else {
                i++;
            }
        }

        return html;
    }

    function update() {
        var src = $('mdInput').value;

        if (!src.trim()) {
            $('mdPreview').innerHTML = '<p style="color:#405060;">Rendered output appears here...</p>';
            $('htmlOut').textContent = 'HTML source appears here...';
            $('statWords').textContent = '0';
            $('statChars').textContent = '0';
            $('statRead').textContent = '0m';
            $('statHeadings').textContent = '0';
            return;
        }

        var html = render(src);
        $('mdPreview').innerHTML = html;
        $('htmlOut').textContent = html.replace(/></g, '>\n<');

        var words = src.trim().split(/\s+/).length;
        $('statWords').textContent = words.toLocaleString();
        $('statChars').textContent = src.length.toLocaleString();
        $('statRead').textContent = Math.max(1, Math.round(words / 225)) + 'm';
        $('statHeadings').textContent = (src.match(/^\s*#{1,6}\s/gm) || []).length;
    }

    /* ---------- Editor helpers ---------- */
    function applyWrap(wrapper) {
        var ta = $('mdInput');
        var start = ta.selectionStart, end = ta.selectionEnd;
        var selected = ta.value.slice(start, end);
        var parts = wrapper.split('|');
        var replacement = parts[0] + (selected || 'text') + (parts[1] || '');

        ta.value = ta.value.slice(0, start) + replacement + ta.value.slice(end);
        ta.focus();
        ta.selectionStart = start + parts[0].length;
        ta.selectionEnd = start + parts[0].length + (selected || 'text').length;
        update();
    }

    function applyPrefix(prefix) {
        var ta = $('mdInput');
        var start = ta.selectionStart, end = ta.selectionEnd;
        var before = ta.value.lastIndexOf('\n', start - 1) + 1;
        var selected = ta.value.slice(before, end) || 'text';

        var prefixed = selected.split('\n').map(function (l) { return prefix + l; }).join('\n');
        ta.value = ta.value.slice(0, before) + prefixed + ta.value.slice(end);
        ta.focus();
        update();
    }

    Tool.ready(function () {
        $('mdInput').addEventListener('input', Tool.debounce(update, 150));

        document.querySelectorAll('.md-tool-btn').forEach(function (btn) {
            var wrap = btn.getAttribute('data-wrap');
            var prefix = btn.getAttribute('data-prefix');
            var block = btn.getAttribute('data-block');

            if (wrap) btn.addEventListener('click', function () { applyWrap(wrap); });
            else if (prefix) btn.addEventListener('click', function () { applyPrefix(prefix); });
            else if (block) btn.addEventListener('click', function () { applyWrap(block.replace(/\\n/g, '\n')); });
        });

        // Tab inserts two spaces instead of leaving the textarea
        $('mdInput').addEventListener('keydown', function (e) {
            if (e.key === 'Tab') {
                e.preventDefault();
                var ta = e.target;
                var start = ta.selectionStart;
                ta.value = ta.value.slice(0, start) + '  ' + ta.value.slice(ta.selectionEnd);
                ta.selectionStart = ta.selectionEnd = start + 2;
                update();
            }
        });

        $('btnCopyHtml').addEventListener('click', function () { Tool.copyEl('htmlOut', 'HTML copied'); });
        $('btnCopyMd').addEventListener('click', function () { Tool.copyEl('mdInput', 'Markdown copied'); });

        $('btnDownloadMd').addEventListener('click', function () {
            Tool.download('document.md', $('mdInput').value, 'text/markdown');
        });

        $('btnDownloadHtml').addEventListener('click', function () {
            var doc = '<!DOCTYPE html>\n<html lang="en">\n<head>\n<meta charset="UTF-8">\n'
                + '<meta name="viewport" content="width=device-width, initial-scale=1.0">\n'
                + '<title>Document</title>\n</head>\n<body>\n'
                + $('mdPreview').innerHTML + '\n</body>\n</html>';
            Tool.download('document.html', doc, 'text/html');
        });

        $('btnSample').addEventListener('click', function () {
            $('mdInput').value = SAMPLE;
            update();
            Tool.msg('Sample document loaded');
        });

        $('btnClear').addEventListener('click', function () {
            $('mdInput').value = '';
            update();
            Tool.msg('Cleared');
        });

        update();
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
