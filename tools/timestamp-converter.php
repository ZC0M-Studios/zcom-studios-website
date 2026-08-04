<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Unix Timestamp Converter";
$page_description = "Free online Unix timestamp converter. Convert epoch seconds or milliseconds to human dates and back, across any timezone, with a live current timestamp.";
$page_keywords = "unix timestamp converter, epoch converter, timestamp to date, date to timestamp, epoch time, iso 8601 converter";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/timestamp-converter.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.epoch-now {
    font-family: "Share Tech Mono", monospace;
    font-size: 34px;
    color: #4a9ead;
    text-align: center;
    letter-spacing: 0.04em;
}
.epoch-now-label {
    font-family: "Share Tech Mono", monospace;
    font-size: 10px;
    color: #506070;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 0.1em;
}
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [TIMESTAMP_CONVERTER_TOOL]
    FUNCTION: Unix Timestamp Converter Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Bidirectional epoch/date conversion with timezone support and format table
    UniqueID: 900190
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Timestamp Converter'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">TIMESTAMP CONVERTER</h1>
        <p class="lead text-muted">Unix epoch to human time, in both directions</p>
    </section>

    <section class="tool-section">
        <div class="cyber-panel">
            <div class="cyber-panel-header">
                <span class="panel-title">CURRENT EPOCH</span>
                <span class="panel-status" id="tzLabel">LOCAL</span>
            </div>
            <div class="cyber-panel-body">
                <div class="epoch-now" id="nowEpoch">0</div>
                <div class="epoch-now-label" id="nowHuman">&nbsp;</div>
                <div class="tool-actions" style="justify-content:center;">
                    <button type="button" class="btn-scifi btn-scifi-sm" id="btnCopyNow">COPY SECONDS</button>
                    <button type="button" class="btn-scifi btn-scifi-sm" id="btnCopyNowMs">COPY MILLISECONDS</button>
                    <button type="button" class="btn-scifi btn-scifi-sm" id="btnUseNow">USE THIS</button>
                </div>
            </div>
        </div>
    </section>

    <section class="tool-section">
        <label class="tool-label" for="tz">Display Timezone</label>
        <select id="tz" class="tool-select" style="max-width:420px;">
            <option value="local">Local (browser default)</option>
            <option value="UTC">UTC</option>
            <option value="America/New_York">America/New_York</option>
            <option value="America/Chicago">America/Chicago</option>
            <option value="America/Denver">America/Denver</option>
            <option value="America/Los_Angeles">America/Los_Angeles</option>
            <option value="Europe/London">Europe/London</option>
            <option value="Europe/Paris">Europe/Paris</option>
            <option value="Europe/Berlin">Europe/Berlin</option>
            <option value="Asia/Dubai">Asia/Dubai</option>
            <option value="Asia/Kolkata">Asia/Kolkata</option>
            <option value="Asia/Shanghai">Asia/Shanghai</option>
            <option value="Asia/Tokyo">Asia/Tokyo</option>
            <option value="Australia/Sydney">Australia/Sydney</option>
        </select>
    </section>

    <section class="tool-section">
        <div class="tool-grid-2">
            <div>
                <h2 class="section-title mb-3">EPOCH &rarr; DATE</h2>
                <label class="tool-label" for="epochInput">Timestamp (seconds or milliseconds &mdash; auto-detected)</label>
                <input type="text" id="epochInput" class="tool-input" placeholder="1767225600">
                <div class="tool-actions">
                    <button type="button" class="btn-scifi-primary" id="btnToDate">CONVERT</button>
                </div>
                <div class="tool-table-wrap">
                    <table class="tool-kv"><tbody id="dateOutBody">
                        <tr><td colspan="2" style="color:#405060;">Enter a timestamp.</td></tr>
                    </tbody></table>
                </div>
            </div>

            <div>
                <h2 class="section-title mb-3">DATE &rarr; EPOCH</h2>
                <label class="tool-label" for="dateInput">Date &amp; Time</label>
                <input type="datetime-local" id="dateInput" class="tool-input" step="1">
                <div class="tool-actions">
                    <button type="button" class="btn-scifi-primary" id="btnToEpoch">CONVERT</button>
                    <button type="button" class="btn-scifi" id="btnNowDate">SET TO NOW</button>
                </div>
                <div class="tool-table-wrap">
                    <table class="tool-kv"><tbody id="epochOutBody">
                        <tr><td colspan="2" style="color:#405060;">Pick a date and time.</td></tr>
                    </tbody></table>
                </div>
            </div>
        </div>

        <div id="message" class="tool-msg"></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">PARSE ANY DATE STRING</h2>
        <label class="tool-label" for="parseInput">ISO 8601, RFC 2822, log timestamps &mdash; anything <code>Date.parse()</code> understands</label>
        <input type="text" id="parseInput" class="tool-input" placeholder="2026-08-04T14:30:00Z  |  Tue, 04 Aug 2026 14:30:00 GMT">
        <div class="tool-table-wrap mt-3">
            <table class="tool-kv"><tbody id="parseBody">
                <tr><td colspan="2" style="color:#405060;">Paste a date string.</td></tr>
            </tbody></table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">REFERENCE</h2>
        <ul class="feature-list">
            <li>Unix time counts seconds since 1970-01-01 00:00:00 UTC, ignoring leap seconds</li>
            <li>10-digit values are seconds; 13-digit values are milliseconds &mdash; this tool detects which you pasted</li>
            <li>JavaScript's <code>Date.now()</code> returns milliseconds; PHP's <code>time()</code> returns seconds &mdash; a factor of 1000 apart</li>
            <li>Signed 32-bit timestamps overflow on 2038-01-19 03:14:07 UTC &mdash; the Year 2038 problem</li>
            <li>Always store timestamps in UTC and convert at display time; storing local time loses information</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Reading a raw epoch value out of a log file or database column tells you nothing at a glance. This converter turns it into a readable date in any timezone, shows the relative distance from now, and gives you the exact strings for ISO 8601, RFC 2822, SQL <code>DATETIME</code> and common language snippets &mdash; all offline.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [TIMESTAMP_CONVERTER_LOGIC]
    FUNCTION: Timestamp Converter Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Epoch/date conversion, timezone formatting, relative time and format table
    UniqueID: 900191
=========================================================== */
(function () {
    'use strict';

    var DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    function $(id) { return document.getElementById(id); }

    function tz() {
        var v = $('tz').value;
        return v === 'local' ? undefined : v;
    }

    function fmt(date, opts) {
        var options = Object.assign({ timeZone: tz() }, opts);
        try {
            return new Intl.DateTimeFormat('en-GB', options).format(date);
        } catch (e) {
            return date.toString();
        }
    }

    function pad(n, width) {
        return String(n).padStart(width || 2, '0');
    }

    /* ISO-like string rendered in the selected timezone */
    function isoIn(date) {
        var parts = new Intl.DateTimeFormat('en-CA', {
            timeZone: tz(),
            year: 'numeric', month: '2-digit', day: '2-digit',
            hour: '2-digit', minute: '2-digit', second: '2-digit',
            hour12: false
        }).formatToParts(date).reduce(function (acc, p) {
            acc[p.type] = p.value;
            return acc;
        }, {});

        return parts.year + '-' + parts.month + '-' + parts.day
             + ' ' + (parts.hour === '24' ? '00' : parts.hour) + ':' + parts.minute + ':' + parts.second;
    }

    function relative(ms) {
        var diff = ms - Date.now();
        var abs = Math.abs(diff);
        var units = [
            [31536000000, 'year'], [2592000000, 'month'], [604800000, 'week'],
            [86400000, 'day'], [3600000, 'hour'], [60000, 'minute'], [1000, 'second']
        ];

        for (var i = 0; i < units.length; i++) {
            if (abs >= units[i][0]) {
                var value = Math.round(abs / units[i][0]);
                var label = units[i][1] + (value === 1 ? '' : 's');
                return diff < 0 ? value + ' ' + label + ' ago' : 'in ' + value + ' ' + label;
            }
        }
        return 'just now';
    }

    function rows(target, entries) {
        $(target).innerHTML = entries.map(function (e) {
            return '<tr><td class="key">' + Tool.esc(e[0]) + '</td>'
                 + '<td class="val">' + Tool.esc(e[1]) + '</td></tr>';
        }).join('');
    }

    function describe(date, target) {
        var ms = date.getTime();
        var seconds = Math.floor(ms / 1000);

        var dayOfYear = (function () {
            var start = new Date(Date.UTC(date.getUTCFullYear(), 0, 0));
            return Math.floor((ms - start.getTime()) / 86400000);
        })();

        rows(target, [
            ['Unix (s)', String(seconds)],
            ['Unix (ms)', String(ms)],
            ['Local string', isoIn(date) + ' (' + ($('tz').value === 'local' ? Intl.DateTimeFormat().resolvedOptions().timeZone : $('tz').value) + ')'],
            ['ISO 8601 (UTC)', date.toISOString()],
            ['RFC 2822', date.toUTCString()],
            ['SQL DATETIME', isoIn(date)],
            ['Day of week', fmt(date, { weekday: 'long' })],
            ['Day of year', String(dayOfYear)],
            ['Relative', relative(ms)]
        ]);
    }

    function toDate() {
        var raw = $('epochInput').value.trim().replace(/[,_\s]/g, '');

        if (!raw) {
            rows('dateOutBody', []);
            $('dateOutBody').innerHTML = '<tr><td colspan="2" style="color:#405060;">Enter a timestamp.</td></tr>';
            return;
        }

        if (!/^-?\d+(\.\d+)?$/.test(raw)) {
            $('dateOutBody').innerHTML = '<tr><td colspan="2" style="color:#c85050;">Not a numeric timestamp.</td></tr>';
            return;
        }

        var num = parseFloat(raw);
        var digits = raw.replace('-', '').split('.')[0].length;

        // 13+ digits => milliseconds, 16+ => microseconds, otherwise seconds
        var ms;
        if (digits >= 16) ms = num / 1000;
        else if (digits >= 12) ms = num;
        else ms = num * 1000;

        var date = new Date(ms);

        if (isNaN(date.getTime())) {
            $('dateOutBody').innerHTML = '<tr><td colspan="2" style="color:#c85050;">Out of representable range.</td></tr>';
            return;
        }

        describe(date, 'dateOutBody');
    }

    function toEpoch() {
        var raw = $('dateInput').value;

        if (!raw) {
            $('epochOutBody').innerHTML = '<tr><td colspan="2" style="color:#405060;">Pick a date and time.</td></tr>';
            return;
        }

        // datetime-local has no timezone; interpret it in the selected zone
        var date;
        var zone = $('tz').value;

        if (zone === 'local') {
            date = new Date(raw);
        } else {
            // Find the offset of the chosen zone at that wall-clock moment
            var naive = new Date(raw + 'Z');
            var asUtc = new Date(naive.toLocaleString('en-US', { timeZone: 'UTC' }));
            var asZone = new Date(naive.toLocaleString('en-US', { timeZone: zone }));
            date = new Date(naive.getTime() + (asUtc.getTime() - asZone.getTime()));
        }

        if (isNaN(date.getTime())) {
            $('epochOutBody').innerHTML = '<tr><td colspan="2" style="color:#c85050;">Invalid date.</td></tr>';
            return;
        }

        describe(date, 'epochOutBody');
    }

    function parseString() {
        var raw = $('parseInput').value.trim();

        if (!raw) {
            $('parseBody').innerHTML = '<tr><td colspan="2" style="color:#405060;">Paste a date string.</td></tr>';
            return;
        }

        var date = new Date(raw);

        if (isNaN(date.getTime())) {
            $('parseBody').innerHTML = '<tr><td colspan="2" style="color:#c85050;">Could not parse that string.</td></tr>';
            return;
        }

        describe(date, 'parseBody');
    }

    function tick() {
        var now = new Date();
        $('nowEpoch').textContent = Math.floor(now.getTime() / 1000);
        $('nowHuman').textContent = isoIn(now) + '  ///  ' + fmt(now, { weekday: 'long' })
            + '  ///  ' + now.getTime() + ' ms';
    }

    function refreshAll() {
        toDate();
        toEpoch();
        parseString();
        tick();
    }

    Tool.ready(function () {
        $('btnToDate').addEventListener('click', toDate);
        $('btnToEpoch').addEventListener('click', toEpoch);
        $('epochInput').addEventListener('input', Tool.debounce(toDate, 150));
        $('dateInput').addEventListener('input', Tool.debounce(toEpoch, 150));
        $('parseInput').addEventListener('input', Tool.debounce(parseString, 200));
        $('tz').addEventListener('change', refreshAll);

        $('btnCopyNow').addEventListener('click', function () {
            Tool.copy(String(Math.floor(Date.now() / 1000)), 'Current timestamp copied');
        });
        $('btnCopyNowMs').addEventListener('click', function () {
            Tool.copy(String(Date.now()), 'Current timestamp (ms) copied');
        });
        $('btnUseNow').addEventListener('click', function () {
            $('epochInput').value = String(Math.floor(Date.now() / 1000));
            toDate();
        });
        $('btnNowDate').addEventListener('click', function () {
            var now = new Date();
            var local = new Date(now.getTime() - now.getTimezoneOffset() * 60000);
            $('dateInput').value = local.toISOString().slice(0, 19);
            toEpoch();
        });

        $('tzLabel').textContent = Intl.DateTimeFormat().resolvedOptions().timeZone || 'LOCAL';

        tick();
        setInterval(tick, 1000);
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
