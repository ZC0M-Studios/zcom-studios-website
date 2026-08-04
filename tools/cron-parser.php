<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "Cron Expression Parser & Schedule Preview";
$page_description = "Free online cron expression parser. Translate any crontab schedule into plain English and preview the next run times, with a builder and common presets.";
$page_keywords = "cron parser, crontab generator, cron expression, cron schedule explained, next run time, cron builder, crontab guru alternative";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/cron-parser.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.cron-fields {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 8px;
}
@media (max-width: 700px) { .cron-fields { grid-template-columns: repeat(2, 1fr); } }
.cron-field-label {
    font-family: "Share Tech Mono", monospace;
    font-size: 9px;
    text-transform: uppercase;
    color: #506070;
    text-align: center;
    margin-top: 4px;
    letter-spacing: 0.05em;
}
.cron-english {
    font-family: "Share Tech Mono", monospace;
    font-size: 20px;
    color: #4a9ead;
    text-align: center;
    padding: 1.5rem;
    background: #0a1018;
    border: 1px solid #2a4050;
    line-height: 1.5;
}
.cron-expr-big {
    font-family: "Share Tech Mono", monospace;
    font-size: 26px;
    color: #c8d8e8;
    text-align: center;
    letter-spacing: 0.15em;
    margin-bottom: 1rem;
}
.preset-btn {
    font-family: "Share Tech Mono", monospace;
    font-size: 10px;
    padding: 6px 12px;
    background: #101a28;
    border: 1px solid #2a4050;
    color: #7090a8;
    cursor: pointer;
    text-align: left;
}
.preset-btn:hover { border-color: #4a9ead; color: #4a9ead; }
.preset-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 6px;
}
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [CRON_PARSER_TOOL]
    FUNCTION: Cron Expression Parser Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Parses crontab expressions into plain English and computes upcoming run times
    UniqueID: 900250
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('Cron Parser'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">CRON EXPRESSION PARSER</h1>
        <p class="lead text-muted">What does that schedule actually do, and when does it run next?</p>
    </section>

    <section class="tool-section">
        <label class="tool-label" for="cronInput">Cron Expression (5 fields, standard crontab)</label>
        <input type="text" id="cronInput" class="tool-input" value="*/15 9-17 * * 1-5" spellcheck="false"
               style="font-size:18px;text-align:center;letter-spacing:0.1em;">

        <div class="cron-fields mt-2">
            <div><div class="cron-field-label">Minute<br>0-59</div></div>
            <div><div class="cron-field-label">Hour<br>0-23</div></div>
            <div><div class="cron-field-label">Day of Month<br>1-31</div></div>
            <div><div class="cron-field-label">Month<br>1-12</div></div>
            <div><div class="cron-field-label">Day of Week<br>0-6 (Sun=0)</div></div>
        </div>

        <div id="message" class="tool-msg"></div>

        <div class="cron-english mt-3" id="englishOut">Runs every 15 minutes...</div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">NEXT 10 RUNS</h2>
        <label class="tool-label" for="tz">Timezone</label>
        <select id="tz" class="tool-select" style="max-width:360px;">
            <option value="local">Local (browser default)</option>
            <option value="UTC">UTC</option>
            <option value="America/New_York">America/New_York</option>
            <option value="America/Chicago">America/Chicago</option>
            <option value="America/Los_Angeles">America/Los_Angeles</option>
            <option value="Europe/London">Europe/London</option>
            <option value="Europe/Berlin">Europe/Berlin</option>
            <option value="Asia/Tokyo">Asia/Tokyo</option>
            <option value="Australia/Sydney">Australia/Sydney</option>
        </select>

        <div class="tool-table-wrap mt-3">
            <table class="tool-kv">
                <thead><tr><th>#</th><th>Date &amp; Time</th><th>Day</th><th>From Now</th></tr></thead>
                <tbody id="runsBody">
                    <tr><td colspan="4" style="color:#405060;">Enter a valid expression.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">FIELD BREAKDOWN</h2>
        <div class="tool-table-wrap">
            <table class="tool-kv">
                <thead><tr><th>Field</th><th>Value</th><th>Expands To</th></tr></thead>
                <tbody id="breakdownBody"></tbody>
            </table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">COMMON PRESETS</h2>
        <div class="preset-grid" id="presetGrid"></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">SYNTAX REFERENCE</h2>
        <ul class="feature-list">
            <li><code>*</code> &mdash; every value in the field</li>
            <li><code>5</code> &mdash; a single specific value</li>
            <li><code>1,3,5</code> &mdash; a list of values</li>
            <li><code>1-5</code> &mdash; an inclusive range</li>
            <li><code>*/15</code> &mdash; every 15th value, starting at the field minimum</li>
            <li><code>10-30/5</code> &mdash; every 5th value within a range</li>
            <li><code>MON</code>, <code>JAN</code> &mdash; three-letter names for weekdays and months</li>
            <li><code>@daily @hourly @weekly @monthly @yearly @reboot</code> &mdash; shorthand macros</li>
        </ul>
        <p class="tool-hint">Gotcha: when both day-of-month and day-of-week are restricted (neither is <code>*</code>), standard cron runs the job if <em>either</em> matches &mdash; an OR, not an AND. This parser follows that behaviour and flags it when it applies.</p>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Cron syntax is compact but easy to misread, and the cost of a mistake is a job that silently runs at the wrong time &mdash; or 60 times an hour instead of once. Seeing the schedule in plain English next to its actual next ten firing times catches those errors before they reach a server. All computation is local, so you can safely paste schedules from private infrastructure.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [CRON_PARSER_LOGIC]
    FUNCTION: Cron Parser Tool Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Field expansion, natural language description and next-run calculation
    UniqueID: 900251
=========================================================== */
(function () {
    'use strict';

    var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June',
                  'July', 'August', 'September', 'October', 'November', 'December'];
    var DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    var MONTH_ALIASES = { JAN:1, FEB:2, MAR:3, APR:4, MAY:5, JUN:6, JUL:7, AUG:8, SEP:9, OCT:10, NOV:11, DEC:12 };
    var DAY_ALIASES = { SUN:0, MON:1, TUE:2, WED:3, THU:4, FRI:5, SAT:6 };

    var MACROS = {
        '@yearly':   '0 0 1 1 *',
        '@annually': '0 0 1 1 *',
        '@monthly':  '0 0 1 * *',
        '@weekly':   '0 0 * * 0',
        '@daily':    '0 0 * * *',
        '@midnight': '0 0 * * *',
        '@hourly':   '0 * * * *'
    };

    var PRESETS = [
        ['* * * * *', 'Every minute'],
        ['*/5 * * * *', 'Every 5 minutes'],
        ['*/15 * * * *', 'Every 15 minutes'],
        ['0 * * * *', 'Every hour on the hour'],
        ['0 */6 * * *', 'Every 6 hours'],
        ['0 0 * * *', 'Every day at midnight'],
        ['0 9 * * 1-5', 'Weekdays at 09:00'],
        ['30 2 * * *', 'Daily at 02:30'],
        ['0 0 * * 0', 'Every Sunday at midnight'],
        ['0 0 1 * *', 'First day of every month'],
        ['0 0 1 1 *', 'Every New Year'],
        ['0 0 * * 6,0', 'Weekends at midnight'],
        ['*/15 9-17 * * 1-5', 'Every 15 min, business hours'],
        ['0 3 * * 1', 'Mondays at 03:00'],
        ['0 0 L * *', 'Last day of month (not standard cron)'],
        ['5 0 * 8 *', 'Aug only, 00:05 daily']
    ];

    var RANGES = [
        { name: 'Minute', min: 0, max: 59 },
        { name: 'Hour', min: 0, max: 23 },
        { name: 'Day of Month', min: 1, max: 31 },
        { name: 'Month', min: 1, max: 12 },
        { name: 'Day of Week', min: 0, max: 6 }
    ];

    function $(id) { return document.getElementById(id); }

    /* ----------------------------------------------------
        Expand a single cron field into a sorted value list.
        Throws on anything malformed.
    ---------------------------------------------------- */
    function expandField(raw, index) {
        var spec = RANGES[index];
        var field = raw.toUpperCase();

        // Resolve alphabetic aliases
        if (index === 3) {
            Object.keys(MONTH_ALIASES).forEach(function (k) {
                field = field.replace(new RegExp(k, 'g'), MONTH_ALIASES[k]);
            });
        }
        if (index === 4) {
            Object.keys(DAY_ALIASES).forEach(function (k) {
                field = field.replace(new RegExp(k, 'g'), DAY_ALIASES[k]);
            });
        }

        var values = [];

        field.split(',').forEach(function (part) {
            var step = 1;
            var stepSplit = part.split('/');

            if (stepSplit.length > 2) throw new Error('too many "/" in "' + raw + '"');
            if (stepSplit.length === 2) {
                step = parseInt(stepSplit[1], 10);
                if (isNaN(step) || step < 1) throw new Error('invalid step "' + stepSplit[1] + '"');
            }

            var base = stepSplit[0];
            var lo, hi;

            if (base === '*') {
                lo = spec.min;
                hi = spec.max;
            } else if (base.indexOf('-') !== -1) {
                var bounds = base.split('-');
                lo = parseInt(bounds[0], 10);
                hi = parseInt(bounds[1], 10);
            } else {
                lo = hi = parseInt(base, 10);
                if (step > 1) hi = spec.max;   // "5/10" means from 5 to max, stepping 10
            }

            if (isNaN(lo) || isNaN(hi)) throw new Error('"' + raw + '" is not a valid ' + spec.name.toLowerCase() + ' field');

            // Day-of-week accepts 7 as a second alias for Sunday, so 5-7 means Fri, Sat, Sun.
            // Expand against the wider bound and fold 7 back to 0 afterwards.
            var effMax = index === 4 ? 7 : spec.max;

            if (lo < spec.min || hi > effMax || lo > hi) {
                throw new Error(spec.name + ' must be between ' + spec.min + ' and ' + spec.max + ' (got "' + raw + '")');
            }

            for (var v = lo; v <= hi; v += step) {
                values.push(index === 4 && v === 7 ? 0 : v);
            }
        });

        // Unique + sorted
        return values.filter(function (v, i, arr) { return arr.indexOf(v) === i; })
                     .sort(function (a, b) { return a - b; });
    }

    function parse(expr) {
        var trimmed = expr.trim().replace(/\s+/g, ' ');

        if (MACROS[trimmed.toLowerCase()]) trimmed = MACROS[trimmed.toLowerCase()];
        if (trimmed.toLowerCase() === '@reboot') throw new Error('@reboot runs at system startup - it has no fixed schedule');

        var parts = trimmed.split(' ');

        if (parts.length === 6) {
            throw new Error('6 fields detected. This parser handles standard 5-field crontab syntax; the 6-field form adds seconds and is used by Quartz and some libraries.');
        }
        if (parts.length !== 5) {
            throw new Error('expected 5 fields, got ' + parts.length);
        }

        return {
            raw: parts,
            minute: expandField(parts[0], 0),
            hour: expandField(parts[1], 1),
            dom: expandField(parts[2], 2),
            month: expandField(parts[3], 3),
            dow: expandField(parts[4], 4),
            domRestricted: parts[2] !== '*',
            dowRestricted: parts[4] !== '*'
        };
    }

    /* ---------- Natural language ---------- */
    function listToText(values, formatter, everyLabel, total) {
        if (values.length === total) return everyLabel;

        var names = values.map(formatter);
        if (names.length === 1) return names[0];
        if (names.length === 2) return names[0] + ' and ' + names[1];

        // Detect an even step so long lists read as "every N"
        var step = values[1] - values[0];
        var even = values.every(function (v, i) { return i === 0 || v - values[i - 1] === step; });
        if (even && values.length > 3 && step > 1) {
            return 'every ' + step + (values[0] !== 0 ? ' starting at ' + names[0] : '');
        }

        return names.slice(0, -1).join(', ') + ' and ' + names[names.length - 1];
    }

    function pad2(n) { return String(n).padStart(2, '0'); }

    function describe(c) {
        var parts = [];

        // Time component
        var minuteEvery = c.minute.length === 60;
        var hourEvery = c.hour.length === 24;

        if (minuteEvery && hourEvery) {
            parts.push('Every minute');
        } else if (minuteEvery) {
            parts.push('Every minute during ' + listToText(c.hour, function (h) { return pad2(h) + ':00'; }, 'every hour', 24));
        } else if (c.minute.length > 1 && hourEvery) {
            var mstep = c.minute[1] - c.minute[0];
            var evenM = c.minute.every(function (v, i) { return i === 0 || v - c.minute[i - 1] === mstep; });
            parts.push(evenM
                ? 'Every ' + mstep + ' minutes'
                : 'At minute ' + c.minute.join(', ') + ' of every hour');
        } else if (hourEvery) {
            parts.push('At ' + c.minute.map(function (m) { return 'minute ' + m; }).join(' and ') + ' of every hour');
        } else {
            var times = [];
            c.hour.forEach(function (h) {
                c.minute.forEach(function (m) {
                    if (times.length < 8) times.push(pad2(h) + ':' + pad2(m));
                });
            });
            parts.push('At ' + (times.length >= 8 ? times.slice(0, 8).join(', ') + ' and more' : times.join(', ')));
        }

        // Day component
        var dayParts = [];

        if (c.domRestricted) {
            dayParts.push('on day ' + listToText(c.dom, String, 'every day', 31) + ' of the month');
        }

        if (c.dowRestricted) {
            var dowText = listToText(c.dow, function (d) { return DAYS[d]; }, 'every day', 7);
            // Recognise the two most common weekday/weekend sets
            if (c.dow.join(',') === '1,2,3,4,5') dowText = 'Monday through Friday';
            if (c.dow.join(',') === '0,6') dowText = 'Saturday and Sunday';
            dayParts.push('on ' + dowText);
        }

        if (c.domRestricted && c.dowRestricted) {
            parts.push(dayParts.join(' OR '));
        } else if (dayParts.length) {
            parts.push(dayParts[0]);
        } else {
            parts.push('every day');
        }

        if (c.month.length !== 12) {
            parts.push('in ' + listToText(c.month, function (m) { return MONTHS[m - 1]; }, 'every month', 12));
        }

        return parts.join(', ');
    }

    /* ---------- Next run calculation ---------- */
    function tzParts(date, timeZone) {
        var opts = {
            year: 'numeric', month: '2-digit', day: '2-digit',
            hour: '2-digit', minute: '2-digit', second: '2-digit',
            weekday: 'short', hour12: false
        };
        if (timeZone) opts.timeZone = timeZone;

        var parts = new Intl.DateTimeFormat('en-GB', opts).formatToParts(date)
            .reduce(function (acc, p) { acc[p.type] = p.value; return acc; }, {});

        var dowMap = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 };

        return {
            year: parseInt(parts.year, 10),
            month: parseInt(parts.month, 10),
            day: parseInt(parts.day, 10),
            hour: parseInt(parts.hour === '24' ? '0' : parts.hour, 10),
            minute: parseInt(parts.minute, 10),
            dow: dowMap[parts.weekday]
        };
    }

    function matches(c, p) {
        if (c.minute.indexOf(p.minute) === -1) return false;
        if (c.hour.indexOf(p.hour) === -1) return false;
        if (c.month.indexOf(p.month) === -1) return false;

        var domMatch = c.dom.indexOf(p.day) !== -1;
        var dowMatch = c.dow.indexOf(p.dow) !== -1;

        // Standard cron: if both day fields are restricted, either may match
        if (c.domRestricted && c.dowRestricted) return domMatch || dowMatch;
        if (c.domRestricted) return domMatch;
        if (c.dowRestricted) return dowMatch;
        return true;
    }

    function nextRuns(c, count, timeZone) {
        var runs = [];
        var cursor = new Date();

        cursor.setSeconds(0, 0);
        cursor = new Date(cursor.getTime() + 60000);   // start from the next whole minute

        // 4 years of minutes is a safe upper bound for any valid 5-field expression
        var limit = 60 * 24 * 366 * 4;

        for (var i = 0; i < limit && runs.length < count; i++) {
            if (matches(c, tzParts(cursor, timeZone))) runs.push(new Date(cursor));
            cursor = new Date(cursor.getTime() + 60000);
        }

        return runs;
    }

    function relative(date) {
        var diff = date.getTime() - Date.now();
        var mins = Math.round(diff / 60000);

        if (mins < 1) return 'in under a minute';
        if (mins < 60) return 'in ' + mins + ' minute' + (mins === 1 ? '' : 's');

        var hours = Math.round(mins / 60);
        if (hours < 24) return 'in ' + hours + ' hour' + (hours === 1 ? '' : 's');

        var days = Math.round(hours / 24);
        if (days < 31) return 'in ' + days + ' day' + (days === 1 ? '' : 's');

        var months = Math.round(days / 30);
        return 'in ' + months + ' month' + (months === 1 ? '' : 's');
    }

    /* ---------- Rendering ---------- */
    function renderBreakdown(c) {
        var summarize = function (values, max) {
            if (values.length > 12) return values.slice(0, 12).join(', ') + ', ... (' + values.length + ' values)';
            return values.join(', ');
        };

        var rows = [
            ['Minute', c.raw[0], summarize(c.minute)],
            ['Hour', c.raw[1], summarize(c.hour)],
            ['Day of Month', c.raw[2], summarize(c.dom)],
            ['Month', c.raw[3], c.month.map(function (m) { return MONTHS[m - 1]; }).join(', ')],
            ['Day of Week', c.raw[4], c.dow.map(function (d) { return DAYS[d]; }).join(', ')]
        ];

        $('breakdownBody').innerHTML = rows.map(function (r) {
            return '<tr><td class="key">' + r[0] + '</td>'
                 + '<td style="color:#c8a050;">' + Tool.esc(r[1]) + '</td>'
                 + '<td class="val">' + Tool.esc(r[2]) + '</td></tr>';
        }).join('');
    }

    function update() {
        var expr = $('cronInput').value;
        var timeZone = $('tz').value === 'local' ? undefined : $('tz').value;

        var c;
        try {
            c = parse(expr);
        } catch (err) {
            $('englishOut').innerHTML = '<span style="color:#c85050;font-size:16px;">' + Tool.esc(err.message) + '</span>';
            $('runsBody').innerHTML = '<tr><td colspan="4" style="color:#405060;">Fix the expression to see run times.</td></tr>';
            $('breakdownBody').innerHTML = '';
            return;
        }

        var english = describe(c);
        $('englishOut').textContent = english;

        if (c.domRestricted && c.dowRestricted) {
            $('englishOut').innerHTML += '<div class="tool-chip warn" style="margin-top:12px;">'
                + 'BOTH DAY FIELDS SET - CRON TREATS THIS AS "OR", NOT "AND"</div>';
        }

        renderBreakdown(c);

        var runs = nextRuns(c, 10, timeZone);

        if (!runs.length) {
            $('runsBody').innerHTML = '<tr><td colspan="4" style="color:#c8a050;">'
                + 'No matching run time within the next four years - this schedule may be impossible '
                + '(for example 31 February).</td></tr>';
            return;
        }

        var fmtOpts = {
            year: 'numeric', month: 'short', day: '2-digit',
            hour: '2-digit', minute: '2-digit', hour12: false
        };
        var dayOpts = { weekday: 'long' };

        if (timeZone) { fmtOpts.timeZone = timeZone; dayOpts.timeZone = timeZone; }

        $('runsBody').innerHTML = runs.map(function (r, i) {
            return '<tr><td class="key">' + (i + 1) + '</td>'
                 + '<td class="val">' + Tool.esc(new Intl.DateTimeFormat('en-GB', fmtOpts).format(r)) + '</td>'
                 + '<td>' + Tool.esc(new Intl.DateTimeFormat('en-GB', dayOpts).format(r)) + '</td>'
                 + '<td>' + Tool.esc(relative(r)) + '</td></tr>';
        }).join('');
    }

    Tool.ready(function () {
        $('presetGrid').innerHTML = PRESETS.map(function (p) {
            return '<button type="button" class="preset-btn" data-cron="' + Tool.esc(p[0]) + '">'
                 + '<span style="color:#4a9ead;">' + Tool.esc(p[0]) + '</span><br>' + Tool.esc(p[1]) + '</button>';
        }).join('');

        $('presetGrid').addEventListener('click', function (e) {
            var btn = e.target.closest('.preset-btn');
            if (!btn) return;
            $('cronInput').value = btn.getAttribute('data-cron');
            update();
        });

        $('cronInput').addEventListener('input', Tool.debounce(update, 250));
        $('tz').addEventListener('change', update);

        update();
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
