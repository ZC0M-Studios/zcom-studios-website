<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = ".htaccess Rewrite Rule Tester";
$page_description = "Free online .htaccess tester. Paste your mod_rewrite rules and a URL to see which RewriteRule matches, how conditions evaluate, and what the final rewritten path is.";
$page_keywords = "htaccess tester, mod_rewrite tester, rewriterule tester, apache rewrite rules, htaccess redirect checker, regex rewrite";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/htaccess-tester.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
<style>
.trace-step {
    border-left: 3px solid #2a4050;
    padding: 10px 14px;
    margin-bottom: 6px;
    background: #101a28;
    font-family: "Share Tech Mono", monospace;
    font-size: 11px;
}
.trace-step.hit { border-left-color: #5aa878; background: rgba(90, 168, 120, 0.07); }
.trace-step.miss { border-left-color: #2a4050; opacity: 0.62; }
.trace-step.stop { border-left-color: #c8a050; background: rgba(200, 160, 80, 0.07); }
.trace-line { color: #506070; }
.trace-rule { color: #c8d8e8; }
.trace-result { color: #5aa878; margin-top: 4px; }
.trace-reason { color: #7090a8; margin-top: 4px; }
.final-url {
    font-family: "Share Tech Mono", monospace;
    font-size: 18px;
    color: #4a9ead;
    word-break: break-all;
    text-align: center;
    padding: 1.25rem;
    background: #0a1018;
    border: 1px solid #2a4050;
}
</style>
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [HTACCESS_TESTER_TOOL]
    FUNCTION: .htaccess Rewrite Rule Tester
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: Simulates mod_rewrite RewriteRule/RewriteCond evaluation against a test URL
    UniqueID: 900270
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('.htaccess Tester'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">.HTACCESS TESTER</h1>
        <p class="lead text-muted">See which rewrite rule fires, and what URL comes out the other side</p>
    </section>

    <section class="tool-section">
        <div class="tool-grid-2">
            <div>
                <label class="tool-label" for="rulesInput">.htaccess Rules</label>
                <textarea id="rulesInput" class="tool-textarea" spellcheck="false" style="min-height:300px;" placeholder="RewriteEngine On&#10;RewriteCond %{REQUEST_FILENAME} !-f&#10;RewriteRule ^article/([0-9]+)/?$ /articles/view.php?id=$1 [L,QSA]"></textarea>
            </div>
            <div>
                <label class="tool-label" for="urlInput">Test URL or Path</label>
                <input type="text" id="urlInput" class="tool-input" placeholder="/article/42" spellcheck="false">

                <label class="tool-label mt-3">Simulated Server State</label>
                <div class="tool-toggles" style="flex-direction:column;align-items:flex-start;gap:8px;">
                    <label class="tool-toggle"><input type="checkbox" id="isHttps"> Request is HTTPS</label>
                    <label class="tool-toggle"><input type="checkbox" id="fileExists"> Requested path is an existing file (<code>-f</code>)</label>
                    <label class="tool-toggle"><input type="checkbox" id="dirExists"> Requested path is an existing directory (<code>-d</code>)</label>
                </div>

                <label class="tool-label mt-3" for="hostInput">HTTP Host</label>
                <input type="text" id="hostInput" class="tool-input" value="zcomstudios.com" spellcheck="false">

                <div class="tool-actions">
                    <button type="button" class="btn-scifi-primary" id="btnTest">TEST</button>
                    <button type="button" class="btn-scifi" id="btnSample">LOAD SAMPLE</button>
                    <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
                </div>
            </div>
        </div>

        <div id="message" class="tool-msg"></div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">RESULT</h2>
        <div class="final-url" id="finalUrl">Enter rules and a test URL.</div>
        <div class="tool-stats">
            <div class="tool-stat"><div class="tool-stat-value" id="statRules">0</div><div class="tool-stat-label">Rules Parsed</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statMatched">0</div><div class="tool-stat-label">Rules Matched</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statStatus">-</div><div class="tool-stat-label">Outcome</div></div>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">EVALUATION TRACE</h2>
        <div id="traceOut">
            <div style="color:#405060;font-family:'Share Tech Mono',monospace;font-size:11px;">Each rule is shown in order with its match result.</div>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">WHAT THIS SIMULATES</h2>
        <ul class="feature-list">
            <li><code>RewriteRule</code> pattern matching against the path, with <code>$1</code>&hellip;<code>$9</code> backreferences</li>
            <li><code>RewriteCond</code> against <code>%{REQUEST_FILENAME}</code>, <code>%{HTTPS}</code>, <code>%{HTTP_HOST}</code>, <code>%{REQUEST_URI}</code>, <code>%{QUERY_STRING}</code> and <code>%{REQUEST_METHOD}</code></li>
            <li>Condition flags: <code>[NC]</code>, <code>[OR]</code>, and the <code>-f</code> / <code>-d</code> / <code>!-f</code> / <code>!-d</code> file tests</li>
            <li>Rule flags: <code>[L]</code>, <code>[R]</code> / <code>[R=301]</code>, <code>[NC]</code>, <code>[QSA]</code>, <code>[F]</code>, <code>[G]</code>, <code>[END]</code></li>
            <li><code>RewriteBase</code>, comments, and <code>RewriteEngine Off</code></li>
        </ul>
        <p class="tool-hint">Limitations, stated plainly: Apache uses PCRE while this runs in JavaScript, so exotic constructs (possessive quantifiers, atomic groups, recursion) will not behave identically. Per-directory looping is simulated for a bounded number of passes, and <code>RewriteMap</code>, <code>[P]</code> proxying and <code>[S]</code> skip are not modelled. Treat the result as a fast sanity check, not a substitute for testing on the server.</p>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Debugging <code>.htaccess</code> normally means editing a live file, reloading, and guessing &mdash; often on a production host where a bad rule takes the whole site down with a 500. Tracing the rules locally shows you exactly which <code>RewriteCond</code> blocked a match, and whether that redirect loop you are chasing is caused by a missing <code>[L]</code>. Nothing you paste is transmitted anywhere.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [HTACCESS_TESTER_LOGIC]
    FUNCTION: .htaccess Rewrite Simulation Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: Parses RewriteCond/RewriteRule directives and evaluates them against a test path
    UniqueID: 900271
=========================================================== */
(function () {
    'use strict';

    var MAX_PASSES = 10;

    var SAMPLE_RULES = [
        '# Force HTTPS',
        'RewriteEngine On',
        'RewriteCond %{HTTPS} off',
        'RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]',
        '',
        '# Strip www',
        'RewriteCond %{HTTP_HOST} ^www\\.(.+)$ [NC]',
        'RewriteRule ^(.*)$ https://%1/$1 [R=301,L]',
        '',
        '# Pretty article URLs',
        'RewriteCond %{REQUEST_FILENAME} !-f',
        'RewriteCond %{REQUEST_FILENAME} !-d',
        'RewriteRule ^article/([0-9]+)/?$ /articles/view.php?id=$1 [L,QSA]',
        '',
        '# Tool pages without the .php extension',
        'RewriteCond %{REQUEST_FILENAME} !-f',
        'RewriteRule ^tools/([a-z0-9-]+)/?$ /tools/$1.php [L]',
        '',
        '# Block access to the data directory',
        'RewriteRule ^data/ - [F]'
    ].join('\n');

    function $(id) { return document.getElementById(id); }

    /* ----------------------------------------------------
        Parse the directive text into an ordered rule list.
    ---------------------------------------------------- */
    function parseRules(text) {
        var lines = text.split(/\r?\n/);
        var rules = [];
        var pendingConds = [];
        var engineOn = false;
        var base = '/';
        var parseErrors = [];

        lines.forEach(function (rawLine, i) {
            var line = rawLine.trim();

            if (!line || line.charAt(0) === '#') return;

            if (/^RewriteEngine\s+/i.test(line)) {
                engineOn = /on\s*$/i.test(line);
                return;
            }

            if (/^RewriteBase\s+/i.test(line)) {
                base = line.replace(/^RewriteBase\s+/i, '').trim();
                return;
            }

            if (/^RewriteCond\s+/i.test(line)) {
                var condParts = line.replace(/^RewriteCond\s+/i, '').match(/(\S+)\s+(\S+)(?:\s+\[([^\]]+)\])?/);
                if (!condParts) {
                    parseErrors.push('Line ' + (i + 1) + ': could not parse RewriteCond');
                    return;
                }
                pendingConds.push({
                    line: i + 1,
                    testString: condParts[1],
                    pattern: condParts[2],
                    flags: (condParts[3] || '').split(',').map(function (f) { return f.trim().toUpperCase(); })
                });
                return;
            }

            if (/^RewriteRule\s+/i.test(line)) {
                var ruleParts = line.replace(/^RewriteRule\s+/i, '').match(/(\S+)\s+(\S+)(?:\s+\[([^\]]+)\])?/);
                if (!ruleParts) {
                    parseErrors.push('Line ' + (i + 1) + ': could not parse RewriteRule');
                    pendingConds = [];
                    return;
                }
                rules.push({
                    line: i + 1,
                    raw: line,
                    pattern: ruleParts[1],
                    substitution: ruleParts[2],
                    flags: (ruleParts[3] || '').split(',').map(function (f) { return f.trim().toUpperCase(); }).filter(Boolean),
                    conds: pendingConds
                });
                pendingConds = [];
                return;
            }

            // Redirect directives are common in the same file - support the simple form
            if (/^Redirect(Match)?\s+/i.test(line)) {
                var isMatch = /^RedirectMatch/i.test(line);
                var redirParts = line.replace(/^Redirect(Match)?\s+/i, '').match(/(?:(\d{3})\s+)?(\S+)\s+(\S+)/);
                if (redirParts) {
                    rules.push({
                        line: i + 1,
                        raw: line,
                        pattern: isMatch ? redirParts[2] : '^' + redirParts[2].replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '$',
                        substitution: redirParts[3],
                        flags: ['L', 'R=' + (redirParts[1] || '302')],
                        conds: [],
                        isRedirect: true
                    });
                }
                return;
            }
        });

        return { rules: rules, engineOn: engineOn, base: base, errors: parseErrors };
    }

    /* ----------------------------------------------------
        Expand %{VAR} server variables in a string.
    ---------------------------------------------------- */
    function serverVars(state) {
        return {
            'HTTPS': state.https ? 'on' : 'off',
            'HTTP_HOST': state.host,
            'SERVER_NAME': state.host,
            'REQUEST_URI': '/' + state.path.replace(/^\//, ''),
            'REQUEST_FILENAME': '/var/www/html/' + state.path.replace(/^\//, ''),
            'QUERY_STRING': state.query,
            'REQUEST_METHOD': 'GET',
            'DOCUMENT_ROOT': '/var/www/html',
            'SERVER_PORT': state.https ? '443' : '80',
            'THE_REQUEST': 'GET /' + state.path.replace(/^\//, '') + ' HTTP/1.1'
        };
    }

    function expandVars(str, state, condCaptures) {
        var vars = serverVars(state);

        var out = str.replace(/%\{([A-Z_]+)\}/g, function (whole, name) {
            return vars[name] !== undefined ? vars[name] : whole;
        });

        // %N backreferences come from the last matched RewriteCond
        out = out.replace(/%(\d)/g, function (whole, n) {
            var idx = parseInt(n, 10);
            return condCaptures && condCaptures[idx] !== undefined ? condCaptures[idx] : '';
        });

        return out;
    }

    /* ----------------------------------------------------
        Evaluate one RewriteCond. Returns {pass, detail}.
    ---------------------------------------------------- */
    function evalCond(cond, state, condCaptures) {
        var subject = expandVars(cond.testString, state, condCaptures);
        var pattern = cond.pattern;
        var negate = false;

        if (pattern.charAt(0) === '!') {
            negate = true;
            pattern = pattern.slice(1);
        }

        var result, detail;

        // File-system tests
        if (pattern === '-f' || pattern === '-s') {
            result = state.fileExists;
            detail = subject + ' ' + (result ? 'is' : 'is not') + ' an existing file';
        } else if (pattern === '-d') {
            result = state.dirExists;
            detail = subject + ' ' + (result ? 'is' : 'is not') + ' an existing directory';
        } else if (pattern === '-l') {
            result = false;
            detail = subject + ' is not a symlink (simulated)';
        } else if (/^[<>=]/.test(pattern)) {
            // Lexical comparison
            var op = pattern.match(/^([<>]=?|=)(.*)$/);
            var rhs = expandVars(op[2], state, condCaptures);
            if (op[1] === '=') result = subject === rhs;
            else if (op[1] === '<') result = subject < rhs;
            else if (op[1] === '>') result = subject > rhs;
            else if (op[1] === '<=') result = subject <= rhs;
            else result = subject >= rhs;
            detail = '"' + subject + '" ' + op[1] + ' "' + rhs + '"';
        } else {
            var flags = cond.flags.indexOf('NC') !== -1 ? 'i' : '';
            var re;
            try {
                re = new RegExp(expandVars(pattern, state, condCaptures), flags);
            } catch (err) {
                return { pass: false, detail: 'invalid regex: ' + err.message, captures: null };
            }

            var m = re.exec(subject);
            result = !!m;
            detail = '"' + subject + '" ' + (result ? 'matches' : 'does not match') + ' /' + pattern + '/' + flags;

            if (m) {
                return {
                    pass: negate ? false : true,
                    detail: (negate ? 'NEGATED: ' : '') + detail,
                    captures: m
                };
            }
        }

        return {
            pass: negate ? !result : result,
            detail: (negate ? 'NEGATED: ' : '') + detail,
            captures: null
        };
    }

    /* ----------------------------------------------------
        Evaluate all conditions attached to a rule,
        honouring [OR] chaining.
    ---------------------------------------------------- */
    function evalConds(conds, state) {
        if (!conds.length) return { pass: true, details: [], captures: null };

        var details = [];
        var captures = null;
        var groupResult = null;   // accumulates an OR-chained group
        var overall = true;

        for (var i = 0; i < conds.length; i++) {
            var cond = conds[i];
            var res = evalCond(cond, state, captures);

            details.push({ text: cond.testString + ' ' + cond.pattern, detail: res.detail, pass: res.pass });

            if (res.captures) captures = res.captures;

            var isOr = cond.flags.indexOf('OR') !== -1;

            if (groupResult === null) groupResult = res.pass;
            else groupResult = groupResult || res.pass;

            if (!isOr) {
                overall = overall && groupResult;
                groupResult = null;
                if (!overall) {
                    // Remaining conditions are not evaluated once the AND chain fails
                    for (var j = i + 1; j < conds.length; j++) {
                        details.push({ text: conds[j].testString + ' ' + conds[j].pattern, detail: 'not evaluated (earlier condition failed)', pass: null });
                    }
                    break;
                }
            }
        }

        return { pass: overall, details: details, captures: captures };
    }

    function flagValue(flags, name) {
        for (var i = 0; i < flags.length; i++) {
            if (flags[i] === name) return true;
            if (flags[i].indexOf(name + '=') === 0) return flags[i].slice(name.length + 1);
        }
        return false;
    }

    /* ----------------------------------------------------
        Run the full rule set against the request.
    ---------------------------------------------------- */
    function run(parsed, state) {
        var trace = [];
        var matched = 0;
        var outcome = 'PASS THROUGH';
        var stop = false;
        var passes = 0;

        while (passes < MAX_PASSES && !stop) {
            passes++;
            var rewroteThisPass = false;

            for (var i = 0; i < parsed.rules.length && !stop; i++) {
                var rule = parsed.rules[i];

                // RewriteRule matches against the path without a leading slash in per-directory context
                var testPath = state.path.replace(/^\//, '');
                var ruleFlags = rule.flags;
                var reFlags = ruleFlags.indexOf('NC') !== -1 ? 'i' : '';

                var re;
                try {
                    re = new RegExp(rule.pattern, reFlags);
                } catch (err) {
                    trace.push({
                        type: 'miss',
                        line: rule.line,
                        raw: rule.raw,
                        reason: 'Invalid regex: ' + err.message
                    });
                    continue;
                }

                var condResult = evalConds(rule.conds, state);

                if (!condResult.pass) {
                    trace.push({
                        type: 'miss',
                        line: rule.line,
                        raw: rule.raw,
                        reason: 'RewriteCond failed',
                        conds: condResult.details
                    });
                    continue;
                }

                var m = re.exec(testPath);

                if (!m) {
                    trace.push({
                        type: 'miss',
                        line: rule.line,
                        raw: rule.raw,
                        reason: '"' + testPath + '" does not match /' + rule.pattern + '/' + reFlags,
                        conds: condResult.details
                    });
                    continue;
                }

                matched++;

                // Forbidden / Gone terminate immediately
                if (flagValue(ruleFlags, 'F')) {
                    outcome = '403 FORBIDDEN';
                    trace.push({ type: 'stop', line: rule.line, raw: rule.raw, reason: 'Matched - [F] returns 403 Forbidden', conds: condResult.details });
                    stop = true;
                    break;
                }
                if (flagValue(ruleFlags, 'G')) {
                    outcome = '410 GONE';
                    trace.push({ type: 'stop', line: rule.line, raw: rule.raw, reason: 'Matched - [G] returns 410 Gone', conds: condResult.details });
                    stop = true;
                    break;
                }

                // "-" means match but do not substitute
                if (rule.substitution === '-') {
                    trace.push({
                        type: 'hit',
                        line: rule.line,
                        raw: rule.raw,
                        reason: 'Matched - substitution "-" leaves the URL unchanged',
                        result: state.path,
                        conds: condResult.details
                    });
                    if (flagValue(ruleFlags, 'L') || flagValue(ruleFlags, 'END')) { stop = true; }
                    continue;
                }

                // Build the substitution
                var substitution = rule.substitution.replace(/\$(\d)/g, function (whole, n) {
                    var idx = parseInt(n, 10);
                    return m[idx] !== undefined ? m[idx] : '';
                });

                substitution = expandVars(substitution, state, condResult.captures);

                // Split off any query string the substitution introduces
                var newQuery = state.query;
                var qIndex = substitution.indexOf('?');

                if (qIndex !== -1) {
                    var subQuery = substitution.slice(qIndex + 1);
                    newQuery = flagValue(ruleFlags, 'QSA') && state.query
                        ? subQuery + '&' + state.query
                        : subQuery;
                    substitution = substitution.slice(0, qIndex);
                }

                var redirectCode = flagValue(ruleFlags, 'R');
                var isExternal = /^https?:\/\//i.test(substitution) || redirectCode;

                var previous = state.path;
                state.path = substitution;
                state.query = newQuery;
                rewroteThisPass = true;

                var displayResult = substitution + (newQuery ? '?' + newQuery : '');

                if (isExternal) {
                    var code = redirectCode === true ? '302' : (redirectCode || '302');
                    outcome = code + ' REDIRECT';
                    trace.push({
                        type: 'stop',
                        line: rule.line,
                        raw: rule.raw,
                        reason: 'Matched - external redirect (' + code + ')',
                        result: previous + '  =>  ' + displayResult,
                        conds: condResult.details
                    });
                    stop = true;
                    break;
                }

                trace.push({
                    type: 'hit',
                    line: rule.line,
                    raw: rule.raw,
                    reason: 'Matched' + (flagValue(ruleFlags, 'L') ? ' - [L] stops processing this pass' : ''),
                    result: previous + '  =>  ' + displayResult,
                    conds: condResult.details
                });

                if (flagValue(ruleFlags, 'END')) {
                    outcome = 'REWRITTEN';
                    stop = true;
                    break;
                }

                if (flagValue(ruleFlags, 'L')) {
                    // [L] ends this pass; Apache then restarts the rule set with the new URL
                    outcome = 'REWRITTEN';
                    break;
                }
            }

            if (!rewroteThisPass) break;
            if (matched > 0 && outcome === 'PASS THROUGH') outcome = 'REWRITTEN';
        }

        if (passes >= MAX_PASSES) {
            outcome = 'LOOP DETECTED';
        }

        return { trace: trace, matched: matched, outcome: outcome, passes: passes, state: state };
    }

    function renderTrace(result) {
        if (!result.trace.length) {
            $('traceOut').innerHTML = '<div style="color:#405060;font-family:\'Share Tech Mono\',monospace;font-size:11px;">No rules were evaluated.</div>';
            return;
        }

        $('traceOut').innerHTML = result.trace.map(function (t) {
            var condHtml = '';

            if (t.conds && t.conds.length) {
                condHtml = t.conds.map(function (c) {
                    var mark = c.pass === null ? '&middot;' : c.pass ? '&#10003;' : '&#10007;';
                    var color = c.pass === null ? '#405060' : c.pass ? '#5aa878' : '#c85050';
                    return '<div style="color:' + color + ';margin-left:12px;">' + mark + ' RewriteCond '
                         + Tool.esc(c.text) + ' &mdash; ' + Tool.esc(c.detail) + '</div>';
                }).join('');
            }

            return '<div class="trace-step ' + t.type + '">'
                 + '<div class="trace-line">line ' + t.line + '</div>'
                 + '<div class="trace-rule">' + Tool.esc(t.raw) + '</div>'
                 + condHtml
                 + '<div class="trace-reason">' + Tool.esc(t.reason) + '</div>'
                 + (t.result ? '<div class="trace-result">' + Tool.esc(t.result) + '</div>' : '')
                 + '</div>';
        }).join('');
    }

    function test() {
        var rulesText = $('rulesInput').value;
        var rawUrl = $('urlInput').value.trim();

        if (!rulesText.trim()) {
            Tool.msg('Paste some .htaccess rules first', 'error');
            return;
        }

        if (!rawUrl) {
            Tool.msg('Enter a URL or path to test', 'error');
            return;
        }

        var parsed = parseRules(rulesText);

        if (parsed.errors.length) {
            Tool.msg(parsed.errors.join(' | '), 'warn');
        }

        if (!parsed.engineOn) {
            Tool.msg('RewriteEngine is not On - Apache would ignore every rule in this file', 'warn');
        }

        // Split the input into path and query
        var path = rawUrl, query = '';

        if (/^https?:\/\//i.test(rawUrl)) {
            try {
                var u = new URL(rawUrl);
                path = u.pathname;
                query = u.search.replace(/^\?/, '');
                $('hostInput').value = u.hostname;
                $('isHttps').checked = u.protocol === 'https:';
            } catch (e) { /* fall through and treat it as a path */ }
        } else {
            var qi = rawUrl.indexOf('?');
            if (qi !== -1) {
                path = rawUrl.slice(0, qi);
                query = rawUrl.slice(qi + 1);
            }
        }

        var state = {
            path: path.replace(/^\/+/, '/'),
            query: query,
            https: $('isHttps').checked,
            host: $('hostInput').value.trim() || 'example.com',
            fileExists: $('fileExists').checked,
            dirExists: $('dirExists').checked
        };

        var result = run(parsed, state);

        $('statRules').textContent = parsed.rules.length;
        $('statMatched').textContent = result.matched;
        $('statStatus').textContent = result.outcome;
        $('statStatus').style.color = result.outcome === 'LOOP DETECTED' ? '#c85050'
            : result.outcome === 'PASS THROUGH' ? '#7090a8' : '#5aa878';

        var finalPath = result.state.path + (result.state.query ? '?' + result.state.query : '');
        $('finalUrl').textContent = finalPath;

        renderTrace(result);

        if (result.outcome === 'LOOP DETECTED') {
            Tool.msg('Rules kept rewriting for ' + MAX_PASSES + ' passes - this is an infinite redirect loop. A missing [L] flag is the usual cause.', 'error');
        } else if (result.matched === 0) {
            Tool.msg('No rule matched - the request would be served from ' + finalPath + ' as-is', 'warn');
        } else {
            Tool.msg(result.matched + ' rule(s) matched over ' + result.passes + ' pass(es)');
        }
    }

    Tool.ready(function () {
        $('btnTest').addEventListener('click', test);

        $('urlInput').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') test();
        });

        ['isHttps', 'fileExists', 'dirExists'].forEach(function (id) {
            $(id).addEventListener('change', function () {
                if ($('rulesInput').value.trim() && $('urlInput').value.trim()) test();
            });
        });

        $('btnSample').addEventListener('click', function () {
            $('rulesInput').value = SAMPLE_RULES;
            $('urlInput').value = '/article/42';
            $('isHttps').checked = true;
            $('hostInput').value = 'zcomstudios.com';
            test();
        });

        $('btnClear').addEventListener('click', function () {
            $('rulesInput').value = '';
            $('urlInput').value = '';
            $('finalUrl').textContent = 'Enter rules and a test URL.';
            $('traceOut').innerHTML = '<div style="color:#405060;font-family:\'Share Tech Mono\',monospace;font-size:11px;">Each rule is shown in order with its match result.</div>';
            $('statRules').textContent = '0';
            $('statMatched').textContent = '0';
            $('statStatus').textContent = '-';
            Tool.msg('Cleared');
        });
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
