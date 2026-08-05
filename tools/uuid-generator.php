<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "UUID, ULID & NanoID Generator";
$page_description = "Free online UUID generator. Bulk generate UUID v4, time-sortable UUID v7, ULIDs and NanoIDs using your browser's cryptographic random source. No server involved.";
$page_keywords = "uuid generator, guid generator, uuid v4, uuid v7, ulid generator, nanoid generator, bulk uuid";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/uuid-generator.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [UUID_GENERATOR_TOOL]
    FUNCTION: UUID / ULID / NanoID Generator Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Bulk identifier generation using crypto.getRandomValues, plus a UUID inspector
    UniqueID: 900170
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('UUID Generator'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">UUID GENERATOR</h1>
        <p class="lead text-muted">UUID v4, time-sortable v7, ULID and NanoID &mdash; in bulk</p>
    </section>

    <section class="tool-section">
        <div class="tool-grid-3">
            <div>
                <label class="tool-label" for="idType">Identifier Type</label>
                <select id="idType" class="tool-select">
                    <option value="v4">UUID v4 (random)</option>
                    <option value="v7">UUID v7 (time-sortable)</option>
                    <option value="ulid">ULID (26 chars, sortable)</option>
                    <option value="nanoid">NanoID (21 chars, URL-safe)</option>
                    <option value="short">Short ID (8 chars)</option>
                </select>
            </div>
            <div>
                <label class="tool-label" for="count">How Many (1-1000)</label>
                <input type="number" id="count" class="tool-input" value="10" min="1" max="1000">
            </div>
            <div>
                <label class="tool-label" for="format">Output Format</label>
                <select id="format" class="tool-select">
                    <option value="plain">Plain (one per line)</option>
                    <option value="upper">Uppercase</option>
                    <option value="nodash">No dashes</option>
                    <option value="braces">Braced {GUID}</option>
                    <option value="quoted">Quoted, comma separated</option>
                    <option value="json">JSON array</option>
                    <option value="sql">SQL INSERT values</option>
                </select>
            </div>
        </div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnGenerate">GENERATE</button>
            <button type="button" class="btn-scifi" id="btnCopy">COPY ALL</button>
            <button type="button" class="btn-scifi" id="btnDownload">DOWNLOAD .TXT</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div id="message" class="tool-msg"></div>

        <label class="tool-label">Generated Identifiers</label>
        <div class="tool-output"><pre id="output">Press Generate...</pre></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">UUID INSPECTOR</h2>
        <label class="tool-label" for="inspectInput">Paste a UUID to identify its version and extract its timestamp</label>
        <input type="text" id="inspectInput" class="tool-input" placeholder="01931f6e-8c2a-7c3d-9e4f-1a2b3c4d5e6f">
        <div class="tool-table-wrap mt-3">
            <table class="tool-kv">
                <tbody id="inspectBody">
                    <tr><td colspan="2" style="color:#405060;">Paste a UUID above.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">WHICH ONE SHOULD I USE?</h2>
        <ul class="feature-list">
            <li><strong>UUID v4</strong> &mdash; 122 bits of randomness. The safe default when you just need a unique key</li>
            <li><strong>UUID v7</strong> &mdash; millisecond timestamp in the high bits, so IDs sort chronologically. Far kinder to B-tree indexes than v4</li>
            <li><strong>ULID</strong> &mdash; 26 Crockford-Base32 characters, lexicographically sortable, shorter than a UUID and case-insensitive</li>
            <li><strong>NanoID</strong> &mdash; 21 URL-safe characters, compact enough for public-facing slugs and short links</li>
            <li><strong>Short ID</strong> &mdash; 8 characters. Fine for non-security-critical labels; expect collisions at scale</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Every identifier here is produced with <code>crypto.getRandomValues()</code>, the browser's cryptographically secure random source &mdash; not <code>Math.random()</code>. Because generation is local, the values are never transmitted or logged, which matters when the IDs become primary keys or API tokens in your system.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [UUID_GENERATOR_LOGIC]
    FUNCTION: UUID Generator Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: v4/v7 UUID, ULID and NanoID generation plus UUID version inspection
    UniqueID: 900171
=========================================================== */
(function () {
    'use strict';

    var CROCKFORD = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';
    var NANO_ALPHABET = 'useandom-26T198340PX75pxJACKVERYMINDBUSHWOLF_GQZbfghjklqvwyzrict';
    var HEX = '0123456789abcdef';

    var current = [];

    function $(id) { return document.getElementById(id); }

    function randomBytes(n) {
        var bytes = new Uint8Array(n);
        crypto.getRandomValues(bytes);
        return bytes;
    }

    function bytesToUuid(bytes) {
        var hex = '';
        for (var i = 0; i < 16; i++) {
            hex += HEX[bytes[i] >> 4] + HEX[bytes[i] & 15];
        }
        return hex.slice(0, 8) + '-' + hex.slice(8, 12) + '-' + hex.slice(12, 16)
             + '-' + hex.slice(16, 20) + '-' + hex.slice(20);
    }

    function uuidV4() {
        if (crypto.randomUUID) return crypto.randomUUID();

        var bytes = randomBytes(16);
        bytes[6] = (bytes[6] & 0x0f) | 0x40;   // version 4
        bytes[8] = (bytes[8] & 0x3f) | 0x80;   // RFC 4122 variant
        return bytesToUuid(bytes);
    }

    /* ----------------------------------------------------
        UUID v7 with an RFC 9562 sub-millisecond counter.

        The 48-bit timestamp only advances once per millisecond, so a batch
        generated inside a single millisecond would otherwise be ordered by
        its random bits - i.e. not ordered at all. The 12 bits of rand_a are
        used as a monotonic sequence counter instead, which keeps a bulk
        batch correctly sortable (RFC 9562 section 6.2, method 2).
    ---------------------------------------------------- */
    var v7LastMs = 0;
    var v7Counter = 0;

    function uuidV7() {
        var bytes = randomBytes(16);
        var ms = Date.now();

        if (ms === v7LastMs) {
            v7Counter++;
            if (v7Counter > 0xfff) {
                // Counter exhausted for this millisecond - borrow from the next one
                v7LastMs++;
                ms = v7LastMs;
                v7Counter = 0;
            }
        } else {
            if (ms < v7LastMs) ms = v7LastMs;   // never go backwards if the clock does
            v7LastMs = ms;
            v7Counter = 0;
        }

        // 48-bit big-endian millisecond timestamp
        bytes[0] = Math.floor(ms / 0x10000000000) & 0xff;
        bytes[1] = Math.floor(ms / 0x100000000) & 0xff;
        bytes[2] = Math.floor(ms / 0x1000000) & 0xff;
        bytes[3] = Math.floor(ms / 0x10000) & 0xff;
        bytes[4] = Math.floor(ms / 0x100) & 0xff;
        bytes[5] = ms & 0xff;

        bytes[6] = 0x70 | ((v7Counter >> 8) & 0x0f);   // version 7 + counter high nibble
        bytes[7] = v7Counter & 0xff;                   // counter low byte
        bytes[8] = (bytes[8] & 0x3f) | 0x80;           // RFC 4122 variant
        return bytesToUuid(bytes);
    }

    /* ----------------------------------------------------
        ULID in monotonic mode. Like v7, the timestamp only ticks once per
        millisecond, so within a single millisecond the spec calls for
        incrementing the previous random component rather than drawing a
        fresh one - otherwise a batch is not sortable.
    ---------------------------------------------------- */
    var ulidLastMs = 0;
    var ulidLastRandom = null;

    function ulid() {
        var ms = Date.now();
        var time = '';
        var t = ms;

        // 10 characters of Crockford Base32 timestamp
        for (var i = 9; i >= 0; i--) {
            time = CROCKFORD[t % 32] + time;
            t = Math.floor(t / 32);
        }

        var digits;

        if (ms === ulidLastMs && ulidLastRandom) {
            // Increment the 16-digit base32 random component with carry
            digits = ulidLastRandom.slice();
            for (var k = digits.length - 1; k >= 0; k--) {
                if (digits[k] < 31) { digits[k]++; break; }
                digits[k] = 0;   // carry into the next digit up
            }
        } else {
            var bytes = randomBytes(16);
            digits = [];
            for (var j = 0; j < 16; j++) digits.push(bytes[j] % 32);
            ulidLastMs = ms;
        }

        ulidLastRandom = digits;

        var random = '';
        for (var d = 0; d < digits.length; d++) random += CROCKFORD[digits[d]];

        return time + random;
    }

    function nanoid(size) {
        var bytes = randomBytes(size);
        var out = '';
        for (var i = 0; i < size; i++) out += NANO_ALPHABET[bytes[i] & 63];
        return out;
    }

    function shortId() {
        var bytes = randomBytes(8);
        var out = '';
        for (var i = 0; i < 8; i++) out += NANO_ALPHABET[bytes[i] & 63];
        return out;
    }

    function generateOne(type) {
        switch (type) {
            case 'v7': return uuidV7();
            case 'ulid': return ulid();
            case 'nanoid': return nanoid(21);
            case 'short': return shortId();
            default: return uuidV4();
        }
    }

    function applyFormat(ids, format) {
        switch (format) {
            case 'upper':
                return ids.map(function (id) { return id.toUpperCase(); }).join('\n');
            case 'nodash':
                return ids.map(function (id) { return id.replace(/-/g, ''); }).join('\n');
            case 'braces':
                return ids.map(function (id) { return '{' + id.toUpperCase() + '}'; }).join('\n');
            case 'quoted':
                return ids.map(function (id) { return "'" + id + "'"; }).join(', ');
            case 'json':
                return JSON.stringify(ids, null, 2);
            case 'sql':
                return ids.map(function (id) { return "('" + id + "'),"; }).join('\n').replace(/,$/, ';');
            default:
                return ids.join('\n');
        }
    }

    function generate() {
        var n = parseInt($('count').value, 10);

        if (isNaN(n) || n < 1) n = 1;
        if (n > 1000) {
            n = 1000;
            $('count').value = 1000;
            Tool.msg('Capped at 1000 identifiers per batch', 'warn');
        }

        var type = $('idType').value;
        current = [];
        for (var i = 0; i < n; i++) current.push(generateOne(type));

        $('output').textContent = applyFormat(current, $('format').value);

        if (n <= 1000) Tool.msg('Generated ' + n + ' ' + type.toUpperCase() + ' identifier(s)');
    }

    function inspect() {
        var raw = $('inspectInput').value.trim().replace(/[{}]/g, '');
        var body = $('inspectBody');

        if (!raw) {
            body.innerHTML = '<tr><td colspan="2" style="color:#405060;">Paste a UUID above.</td></tr>';
            return;
        }

        var normalized = raw.replace(/-/g, '').toLowerCase();

        if (!/^[0-9a-f]{32}$/.test(normalized)) {
            body.innerHTML = '<tr><td colspan="2" style="color:#c85050;">Not a valid UUID (expected 32 hexadecimal characters).</td></tr>';
            return;
        }

        var version = parseInt(normalized[12], 16);
        var variantNibble = parseInt(normalized[16], 16);
        var variant = variantNibble < 8 ? 'NCS (legacy)'
                    : variantNibble < 12 ? 'RFC 4122'
                    : variantNibble < 14 ? 'Microsoft GUID'
                    : 'Reserved';

        var names = {
            1: 'v1 - time + MAC address',
            2: 'v2 - DCE security',
            3: 'v3 - MD5 name-based',
            4: 'v4 - random',
            5: 'v5 - SHA-1 name-based',
            6: 'v6 - reordered time',
            7: 'v7 - Unix time + random',
            8: 'v8 - custom'
        };

        var rows = [
            ['Canonical', normalized.replace(/(.{8})(.{4})(.{4})(.{4})(.{12})/, '$1-$2-$3-$4-$5')],
            ['Version', names[version] || ('unknown (' + version + ')')],
            ['Variant', variant]
        ];

        if (version === 7) {
            var ms = parseInt(normalized.slice(0, 12), 16);
            var d = new Date(ms);
            rows.push(['Timestamp', d.toISOString().replace('T', ' ').replace(/\.\d+Z$/, ' UTC')]);
            rows.push(['Local time', d.toString()]);
        }

        if (version === 1) {
            // v1 counts 100ns intervals since 1582-10-15
            var timeHex = normalized.slice(12, 16).slice(1) + normalized.slice(8, 12) + normalized.slice(0, 8);
            var intervals = parseInt(timeHex, 16);
            var epoch = intervals / 10000 - 12219292800000;
            if (isFinite(epoch)) {
                rows.push(['Timestamp', new Date(epoch).toISOString().replace('T', ' ').replace(/\.\d+Z$/, ' UTC')]);
            }
        }

        body.innerHTML = rows.map(function (r) {
            return '<tr><td class="key">' + r[0] + '</td><td class="val">' + Tool.esc(r[1]) + '</td></tr>';
        }).join('');
    }

    Tool.ready(function () {
        $('btnGenerate').addEventListener('click', generate);
        $('format').addEventListener('change', function () {
            if (current.length) $('output').textContent = applyFormat(current, $('format').value);
        });
        $('idType').addEventListener('change', generate);
        $('inspectInput').addEventListener('input', Tool.debounce(inspect, 150));

        $('btnCopy').addEventListener('click', function () { Tool.copyEl('output', current.length + ' identifier(s) copied'); });

        $('btnDownload').addEventListener('click', function () {
            if (!current.length) {
                Tool.msg('Generate some identifiers first', 'error');
                return;
            }
            Tool.download($('idType').value + '-ids.txt', $('output').textContent);
            Tool.msg('Download started');
        });

        $('btnClear').addEventListener('click', function () {
            current = [];
            $('output').textContent = 'Press Generate...';
            Tool.msg('Cleared');
        });

        generate();
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
