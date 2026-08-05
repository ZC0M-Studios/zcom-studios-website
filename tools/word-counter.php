<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Word Counter & Text Analyzer";
$page_description = "Free online word counter. Count words, characters, sentences, paragraphs, estimate reading time and check keyword density instantly in your browser.";
$page_keywords = "word counter, character counter, text analyzer, reading time calculator, keyword density, count words online";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/word-counter.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [WORD_COUNTER_TOOL]
    FUNCTION: Word Counter & Text Analyzer Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Client-side text statistics, readability and keyword density
    UniqueID: 900120
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Word Counter'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">WORD COUNTER</h1>
        <p class="lead text-muted">Live word, character and readability analysis</p>
    </section>

    <section class="tool-section">
        <label class="tool-label" for="textInput">Input Text</label>
        <textarea id="textInput" class="tool-textarea wrap" placeholder="Start typing or paste your text here..."></textarea>

        <div class="tool-actions">
            <button type="button" class="btn-scifi" id="btnCopy">COPY TEXT</button>
            <button type="button" class="btn-scifi" id="btnUpper">UPPERCASE</button>
            <button type="button" class="btn-scifi" id="btnLower">lowercase</button>
            <button type="button" class="btn-scifi" id="btnTitle">Title Case</button>
            <button type="button" class="btn-scifi" id="btnTrim">TRIM SPACES</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div id="message" class="tool-msg"></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">STATISTICS</h2>
        <div class="tool-stats">
            <div class="tool-stat"><div class="tool-stat-value" id="statWords">0</div><div class="tool-stat-label">Words</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statChars">0</div><div class="tool-stat-label">Characters</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statCharsNoSpace">0</div><div class="tool-stat-label">Chars (no spaces)</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statSentences">0</div><div class="tool-stat-label">Sentences</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statParagraphs">0</div><div class="tool-stat-label">Paragraphs</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statLines">0</div><div class="tool-stat-label">Lines</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statRead">0s</div><div class="tool-stat-label">Reading Time</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statSpeak">0s</div><div class="tool-stat-label">Speaking Time</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statAvgWord">0</div><div class="tool-stat-label">Avg Word Length</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statGrade">-</div><div class="tool-stat-label">Reading Grade</div></div>
        </div>
        <p class="tool-hint">Reading time assumes 225 words per minute; speaking time assumes 130 words per minute. Reading grade is an estimate using the Flesch-Kincaid formula &mdash; syllables are counted by vowel-cluster heuristic, which can be off by one on words like "beautiful", so treat the grade as indicative rather than exact.</p>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">KEYWORD DENSITY</h2>
        <div class="tool-toggles">
            <label class="tool-toggle"><input type="checkbox" id="stopWords" checked> Ignore common stop words</label>
            <label class="tool-toggle"><input type="checkbox" id="showPhrases"> Show 2-word phrases</label>
        </div>
        <div class="tool-table-wrap">
            <table class="tool-kv">
                <thead>
                    <tr><th>#</th><th>Term</th><th>Count</th><th>Density</th></tr>
                </thead>
                <tbody id="densityBody">
                    <tr><td colspan="4" style="color:#405060;">Enter text to see keyword density.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">HOW TO USE</h2>
        <ul class="feature-list">
            <li>Type or paste text into the input box &mdash; every statistic updates live</li>
            <li>Use the case buttons to convert your text to upper, lower or title case</li>
            <li>"Trim spaces" collapses runs of whitespace and strips leading/trailing space</li>
            <li>Keyword density shows your most repeated terms, useful for SEO copy</li>
            <li>Toggle "2-word phrases" to analyse key phrases instead of single words</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Writers, students and SEO specialists all work to length limits. This counter gives you word and character counts against those limits instantly, plus readability grading so you can tell whether your copy matches your audience. Everything runs in your browser &mdash; your text is never uploaded to any server.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [WORD_COUNTER_LOGIC]
    FUNCTION: Word Counter Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Live text statistics, Flesch-Kincaid grading, keyword density
    UniqueID: 900121
=========================================================== */
(function () {
    'use strict';

    var STOP_WORDS = new Set(('a about above after again against all am an and any are as at be because been before being ' +
        'below between both but by can cannot could did do does doing down during each few for from further had has have ' +
        'having he her here hers herself him himself his how i if in into is it its itself me more most my myself no nor ' +
        'not of off on once only or other ought our ours ourselves out over own same she should so some such than that ' +
        'the their theirs them themselves then there these they this those through to too under until up very was we ' +
        'were what when where which while who whom why with would you your yours yourself yourselves').split(' '));

    var input, els = {};

    function $(id) { return document.getElementById(id); }

    /* Count syllables in a word - heuristic used by Flesch-Kincaid */
    function syllables(word) {
        word = word.toLowerCase().replace(/[^a-z]/g, '');
        if (word.length <= 3) return word.length ? 1 : 0;

        word = word.replace(/(?:[^laeiouy]es|ed|[^laeiouy]e)$/, '');
        word = word.replace(/^y/, '');

        var groups = word.match(/[aeiouy]{1,2}/g);
        return groups ? groups.length : 1;
    }

    function formatTime(seconds) {
        if (seconds < 60) return Math.round(seconds) + 's';
        var m = Math.floor(seconds / 60);
        var s = Math.round(seconds % 60);
        return m + 'm' + (s ? ' ' + s + 's' : '');
    }

    function analyze() {
        var text = input.value;
        var trimmed = text.trim();

        var words = trimmed ? trimmed.split(/\s+/) : [];
        var chars = text.length;
        var charsNoSpace = text.replace(/\s/g, '').length;

        // Sentences: terminal punctuation followed by space/end, ignoring empty fragments
        var sentences = trimmed ? (trimmed.match(/[^.!?\n]+[.!?]+|[^.!?\n]+$/g) || []).length : 0;
        var paragraphs = trimmed ? trimmed.split(/\n\s*\n/).filter(function (p) { return p.trim().length; }).length : 0;
        var lines = text ? text.split(/\n/).length : 0;

        els.statWords.textContent = words.length.toLocaleString();
        els.statChars.textContent = chars.toLocaleString();
        els.statCharsNoSpace.textContent = charsNoSpace.toLocaleString();
        els.statSentences.textContent = sentences.toLocaleString();
        els.statParagraphs.textContent = paragraphs.toLocaleString();
        els.statLines.textContent = lines.toLocaleString();
        els.statRead.textContent = formatTime(words.length / 225 * 60);
        els.statSpeak.textContent = formatTime(words.length / 130 * 60);
        els.statAvgWord.textContent = words.length
            ? (charsNoSpace / words.length).toFixed(1)
            : '0';

        // Flesch-Kincaid grade level
        if (words.length && sentences) {
            var totalSyllables = words.reduce(function (sum, w) { return sum + syllables(w); }, 0);
            var grade = 0.39 * (words.length / sentences) + 11.8 * (totalSyllables / words.length) - 15.59;
            els.statGrade.textContent = Math.max(0, grade).toFixed(1);
        } else {
            els.statGrade.textContent = '-';
        }

        density(words);
    }

    function density(words) {
        var body = els.densityBody;
        var usePhrases = els.showPhrases.checked;
        var skipStop = els.stopWords.checked;

        var cleaned = words
            .map(function (w) { return w.toLowerCase().replace(/[^a-z0-9'-]/g, ''); })
            .filter(function (w) { return w.length > 1; });

        var terms = [];
        if (usePhrases) {
            for (var i = 0; i < cleaned.length - 1; i++) {
                if (skipStop && (STOP_WORDS.has(cleaned[i]) || STOP_WORDS.has(cleaned[i + 1]))) continue;
                terms.push(cleaned[i] + ' ' + cleaned[i + 1]);
            }
        } else {
            terms = cleaned.filter(function (w) { return !skipStop || !STOP_WORDS.has(w); });
        }

        if (!terms.length) {
            body.innerHTML = '<tr><td colspan="4" style="color:#405060;">Enter text to see keyword density.</td></tr>';
            return;
        }

        var counts = Object.create(null);
        terms.forEach(function (t) { counts[t] = (counts[t] || 0) + 1; });

        var ranked = Object.keys(counts)
            .map(function (k) { return { term: k, count: counts[k] }; })
            .sort(function (a, b) { return b.count - a.count || a.term.localeCompare(b.term); })
            .slice(0, 15);

        body.innerHTML = ranked.map(function (r, i) {
            var pct = (r.count / terms.length * 100).toFixed(2);
            return '<tr><td class="key">' + (i + 1) + '</td>'
                 + '<td class="val">' + Tool.esc(r.term) + '</td>'
                 + '<td>' + r.count + '</td>'
                 + '<td>' + pct + '%</td></tr>';
        }).join('');
    }

    function titleCase(str) {
        return str.replace(/\w\S*/g, function (t) {
            return t.charAt(0).toUpperCase() + t.substring(1).toLowerCase();
        });
    }

    Tool.ready(function () {
        input = $('textInput');
        ['statWords', 'statChars', 'statCharsNoSpace', 'statSentences', 'statParagraphs',
         'statLines', 'statRead', 'statSpeak', 'statAvgWord', 'statGrade',
         'densityBody', 'stopWords', 'showPhrases'].forEach(function (id) { els[id] = $(id); });

        input.addEventListener('input', Tool.debounce(analyze, 120));
        els.stopWords.addEventListener('change', analyze);
        els.showPhrases.addEventListener('change', analyze);

        $('btnCopy').addEventListener('click', function () { Tool.copy(input.value, 'Text copied'); });
        $('btnUpper').addEventListener('click', function () { input.value = input.value.toUpperCase(); analyze(); });
        $('btnLower').addEventListener('click', function () { input.value = input.value.toLowerCase(); analyze(); });
        $('btnTitle').addEventListener('click', function () { input.value = titleCase(input.value); analyze(); });
        $('btnTrim').addEventListener('click', function () {
            input.value = input.value.replace(/[ \t]+/g, ' ').replace(/ *\n */g, '\n').trim();
            analyze();
            Tool.msg('Whitespace trimmed');
        });
        $('btnClear').addEventListener('click', function () {
            input.value = '';
            analyze();
            Tool.msg('Cleared');
        });

        analyze();
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
