<?php
require_once __DIR__ . '/../includes/tool_helper.php';

// SEO Meta Variables
$page_title = "CSV to JSON Converter";
$page_description = "Free online CSV to JSON converter with proper quoted-field parsing. Convert CSV to JSON and JSON back to CSV, with delimiter detection, type inference and SQL export.";
$page_keywords = "csv to json, json to csv, csv converter, csv parser online, convert csv, csv to sql, tsv converter";
$page_type = "website";
$canonical_url = 'https://zcomstudios.com/tools/csv-json-converter.php';
$json_ld = zcom_tool_jsonld($page_title, $page_description);

include '../includes/header.php';
?>
<link rel="stylesheet" href="/css/style-tools.css">
</head>
<body class="cyber-theme">
<?php include '../includes/navbar.php'; ?>

<!-- ========================================================
    //ANCHOR [CSV_JSON_TOOL]
    FUNCTION: CSV / JSON Converter Tool
-----------------------------------------------------------
    Parameters: N/A
    Returns: HTML
    Description: RFC 4180 compliant CSV parsing with quoted fields, plus JSON to CSV and SQL export
    UniqueID: 900230
=========================================================== -->
<main class="container my-5 tool-container" style="z-index: 3; pointer-events: auto;">
    <?php echo zcom_tool_breadcrumb('CSV / JSON Converter'); ?>

    <section class="text-center mb-5">
        <h1 class="page-title">CSV &harr; JSON CONVERTER</h1>
        <p class="lead text-muted">Proper RFC 4180 parsing &mdash; quoted commas and embedded newlines included</p>
    </section>

    <section class="tool-section">
        <div class="tool-grid-3">
            <div>
                <label class="tool-label" for="delimiter">Delimiter</label>
                <select id="delimiter" class="tool-select">
                    <option value="auto">Auto-detect</option>
                    <option value=",">Comma ,</option>
                    <option value=";">Semicolon ;</option>
                    <option value="\t">Tab</option>
                    <option value="|">Pipe |</option>
                </select>
            </div>
            <div>
                <label class="tool-label" for="jsonShape">JSON Shape</label>
                <select id="jsonShape" class="tool-select">
                    <option value="objects">Array of objects</option>
                    <option value="arrays">Array of arrays</option>
                    <option value="keyed">Keyed by first column</option>
                </select>
            </div>
            <div>
                <label class="tool-label" for="indent">Indent</label>
                <select id="indent" class="tool-select">
                    <option value="2">2 spaces</option>
                    <option value="4">4 spaces</option>
                    <option value="0">Minified</option>
                </select>
            </div>
        </div>

        <div class="tool-toggles">
            <label class="tool-toggle"><input type="checkbox" id="hasHeader" checked> First row is a header</label>
            <label class="tool-toggle"><input type="checkbox" id="inferTypes" checked> Infer numbers, booleans and null</label>
            <label class="tool-toggle"><input type="checkbox" id="trimFields" checked> Trim whitespace around fields</label>
            <label class="tool-toggle"><input type="checkbox" id="skipEmpty" checked> Skip empty rows</label>
        </div>
    </section>

    <section class="tool-section">
        <div class="tool-grid-2">
            <div>
                <label class="tool-label" for="csvInput">CSV</label>
                <textarea id="csvInput" class="tool-textarea" spellcheck="false" placeholder='name,role,active&#10;"Doe, Jane",engineer,true&#10;John,designer,false'></textarea>
            </div>
            <div>
                <label class="tool-label" for="jsonInput">JSON</label>
                <textarea id="jsonInput" class="tool-textarea" spellcheck="false" placeholder='[{"name":"Jane","role":"engineer"}]'></textarea>
            </div>
        </div>

        <div class="tool-actions">
            <button type="button" class="btn-scifi-primary" id="btnToJson">CSV &rarr; JSON</button>
            <button type="button" class="btn-scifi-primary" id="btnToCsv">JSON &rarr; CSV</button>
            <button type="button" class="btn-scifi" id="btnCopyJson">COPY JSON</button>
            <button type="button" class="btn-scifi" id="btnCopyCsv">COPY CSV</button>
            <button type="button" class="btn-scifi" id="btnDownload">DOWNLOAD</button>
            <button type="button" class="btn-scifi" id="btnSample">LOAD SAMPLE</button>
            <button type="button" class="btn-scifi-danger" id="btnClear">CLEAR</button>
        </div>

        <div class="tool-dropzone" id="dropZone">
            DROP A .CSV / .TSV / .JSON FILE HERE OR CLICK TO BROWSE
        </div>
        <input type="file" id="fileInput" accept=".csv,.tsv,.txt,.json" hidden>

        <div id="message" class="tool-msg"></div>

        <div class="tool-stats">
            <div class="tool-stat"><div class="tool-stat-value" id="statRows">0</div><div class="tool-stat-label">Rows</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statCols">0</div><div class="tool-stat-label">Columns</div></div>
            <div class="tool-stat"><div class="tool-stat-value" id="statDelim">-</div><div class="tool-stat-label">Delimiter Used</div></div>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">PREVIEW</h2>
        <div class="tool-table-wrap">
            <table class="tool-kv" id="previewTable">
                <thead id="previewHead"></thead>
                <tbody id="previewBody">
                    <tr><td style="color:#405060;">Convert some data to see a table preview.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">SQL EXPORT</h2>
        <div class="tool-grid-2">
            <div>
                <label class="tool-label" for="tableName">Table Name</label>
                <input type="text" id="tableName" class="tool-input" value="my_table">
            </div>
            <div>
                <label class="tool-label">&nbsp;</label>
                <button type="button" class="btn-scifi-primary w-100" id="btnSql">GENERATE INSERT STATEMENTS</button>
            </div>
        </div>
        <div class="tool-output tool-output-sm mt-3" style="min-height:120px;"><pre id="sqlOut">SQL output appears here...</pre></div>
        <div class="tool-actions">
            <button type="button" class="btn-scifi" id="btnCopySql">COPY SQL</button>
        </div>
        <p class="tool-hint">Values are single-quote escaped for readability, but generated SQL is a starting point &mdash; use parameterised queries for anything running against a live database.</p>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">WHY THIS ONE PARSES CORRECTLY</h2>
        <ul class="feature-list">
            <li>Quoted fields containing the delimiter &mdash; <code>"Doe, Jane"</code> stays one field</li>
            <li>Escaped quotes inside quoted fields &mdash; <code>""</code> becomes a literal <code>"</code></li>
            <li>Embedded newlines inside quoted fields do not break the row</li>
            <li>Mixed line endings (CRLF, LF, CR) are all handled</li>
            <li>Ragged rows are padded rather than silently dropped</li>
        </ul>
    </section>

    <section class="tool-section">
        <h2 class="section-title mb-3">BENEFITS</h2>
        <p>Most quick CSV converters are a <code>split(',')</code> in disguise, which corrupts any export containing an address, a full name, or a description field. This one implements a proper character-level state machine, so exports from Excel, Sheets and database dumps round-trip intact. Everything runs locally, which matters given CSV exports usually contain customer data.</p>
    </section>
</main>

<script src="/js/tool-common.js"></script>
<script>
/* ========================================================
    //ANCHOR [CSV_JSON_LOGIC]
    FUNCTION: CSV / JSON Converter Logic
-----------------------------------------------------------
    Parameters: N/A
    Returns: N/A
    Description: RFC 4180 state machine parser, type inference, JSON to CSV and SQL generation
    UniqueID: 900231
=========================================================== */
(function () {
    'use strict';

    var lastRows = [];      // array of arrays, including header when present
    var lastHeader = [];
    var usedDelimiter = ',';

    function $(id) { return document.getElementById(id); }

    /* ----------------------------------------------------
        Detect the most likely delimiter by counting
        occurrences outside quoted regions on the first lines.
    ---------------------------------------------------- */
    function detectDelimiter(text) {
        var candidates = [',', ';', '\t', '|'];
        var sample = text.split(/\r\n|\r|\n/).slice(0, 5).join('\n');
        var best = ',', bestScore = -1;

        candidates.forEach(function (d) {
            var inQuotes = false, count = 0;
            for (var i = 0; i < sample.length; i++) {
                var ch = sample[i];
                if (ch === '"') inQuotes = !inQuotes;
                else if (ch === d && !inQuotes) count++;
            }
            if (count > bestScore) { bestScore = count; best = d; }
        });

        return bestScore > 0 ? best : ',';
    }

    /* ----------------------------------------------------
        RFC 4180 state machine. Handles quoted fields,
        escaped quotes, embedded newlines and mixed EOLs.
    ---------------------------------------------------- */
    function parseCsv(text, delimiter) {
        var rows = [];
        var row = [];
        var field = '';
        var inQuotes = false;
        var i = 0;

        while (i < text.length) {
            var ch = text[i];

            if (inQuotes) {
                if (ch === '"') {
                    if (text[i + 1] === '"') { field += '"'; i += 2; continue; }
                    inQuotes = false;
                    i++;
                    continue;
                }
                field += ch;
                i++;
                continue;
            }

            if (ch === '"') { inQuotes = true; i++; continue; }

            if (ch === delimiter) {
                row.push(field);
                field = '';
                i++;
                continue;
            }

            if (ch === '\r' || ch === '\n') {
                row.push(field);
                rows.push(row);
                row = [];
                field = '';
                // Consume CRLF as a single terminator
                if (ch === '\r' && text[i + 1] === '\n') i += 2;
                else i++;
                continue;
            }

            field += ch;
            i++;
        }

        // Flush the trailing field/row
        if (field !== '' || row.length) {
            row.push(field);
            rows.push(row);
        }

        return rows;
    }

    function coerce(value) {
        if (!$('inferTypes').checked) return value;

        var v = value.trim();
        if (v === '') return '';
        if (v === 'true' || v === 'TRUE') return true;
        if (v === 'false' || v === 'FALSE') return false;
        if (v === 'null' || v === 'NULL') return null;

        // Only treat as a number if it round-trips exactly (protects zip codes, IDs with leading zeros)
        if (/^-?\d+(\.\d+)?([eE][+-]?\d+)?$/.test(v)) {
            var n = Number(v);
            if (String(n) === v) return n;
        }

        return value;
    }

    function csvToJson() {
        var text = $('csvInput').value;

        if (!text.trim()) {
            Tool.msg('Paste some CSV first', 'error');
            return;
        }

        var delimSetting = $('delimiter').value;
        var delimiter = delimSetting === 'auto'
            ? detectDelimiter(text)
            : (delimSetting === '\\t' ? '\t' : delimSetting);

        usedDelimiter = delimiter;

        var rows = parseCsv(text, delimiter);

        if ($('skipEmpty').checked) {
            rows = rows.filter(function (r) {
                return r.some(function (f) { return f.trim() !== ''; });
            });
        }

        if ($('trimFields').checked) {
            rows = rows.map(function (r) { return r.map(function (f) { return f.trim(); }); });
        }

        if (!rows.length) {
            Tool.msg('No rows found', 'error');
            return;
        }

        var header, dataRows;

        if ($('hasHeader').checked) {
            header = rows[0];
            dataRows = rows.slice(1);
        } else {
            var width = Math.max.apply(null, rows.map(function (r) { return r.length; }));
            header = [];
            for (var c = 0; c < width; c++) header.push('column_' + (c + 1));
            dataRows = rows;
        }

        // Pad ragged rows so no data is silently lost
        dataRows = dataRows.map(function (r) {
            var copy = r.slice();
            while (copy.length < header.length) copy.push('');
            return copy;
        });

        lastHeader = header;
        lastRows = dataRows;

        var shape = $('jsonShape').value;
        var result;

        if (shape === 'arrays') {
            result = [header].concat(dataRows.map(function (r) { return r.map(coerce); }));
        } else if (shape === 'keyed') {
            result = {};
            dataRows.forEach(function (r) {
                var obj = {};
                header.forEach(function (h, i) { if (i > 0) obj[h] = coerce(r[i]); });
                result[r[0]] = obj;
            });
        } else {
            result = dataRows.map(function (r) {
                var obj = {};
                header.forEach(function (h, i) { obj[h] = coerce(r[i]); });
                return obj;
            });
        }

        var indent = parseInt($('indent').value, 10);
        $('jsonInput').value = JSON.stringify(result, null, indent || undefined);

        updateStats(dataRows.length, header.length, delimiter);
        renderPreview(header, dataRows);
        Tool.msg('Converted ' + dataRows.length + ' row(s) to JSON');
    }

    function escapeCsvField(value, delimiter) {
        var str = value === null || value === undefined ? '' : String(value);
        if (typeof value === 'object') str = JSON.stringify(value);

        if (str.indexOf(delimiter) !== -1 || str.indexOf('"') !== -1 || /[\r\n]/.test(str)) {
            return '"' + str.replace(/"/g, '""') + '"';
        }
        return str;
    }

    function jsonToCsv() {
        var text = $('jsonInput').value.trim();

        if (!text) {
            Tool.msg('Paste some JSON first', 'error');
            return;
        }

        var data;
        try {
            data = JSON.parse(text);
        } catch (err) {
            Tool.msg('Invalid JSON: ' + err.message, 'error');
            return;
        }

        // Normalise the supported shapes into an array of objects
        if (!Array.isArray(data)) {
            if (data && typeof data === 'object') {
                data = Object.keys(data).map(function (k) {
                    var row = data[k];
                    return (row && typeof row === 'object' && !Array.isArray(row))
                        ? Object.assign({ key: k }, row)
                        : { key: k, value: row };
                });
            } else {
                Tool.msg('JSON must be an array or object', 'error');
                return;
            }
        }

        if (!data.length) {
            Tool.msg('JSON array is empty', 'error');
            return;
        }

        var delimSetting = $('delimiter').value;
        var delimiter = delimSetting === 'auto' ? ',' : (delimSetting === '\\t' ? '\t' : delimSetting);
        usedDelimiter = delimiter;

        var header, rows;

        if (Array.isArray(data[0])) {
            header = data[0].map(String);
            rows = data.slice(1);
        } else {
            // Union of keys across all objects, so sparse records keep their columns
            var keys = [];
            data.forEach(function (obj) {
                Object.keys(obj || {}).forEach(function (k) {
                    if (keys.indexOf(k) === -1) keys.push(k);
                });
            });
            header = keys;
            rows = data.map(function (obj) {
                return keys.map(function (k) { return obj ? obj[k] : ''; });
            });
        }

        var lines = [header.map(function (h) { return escapeCsvField(h, delimiter); }).join(delimiter)];
        rows.forEach(function (r) {
            lines.push(r.map(function (v) { return escapeCsvField(v, delimiter); }).join(delimiter));
        });

        $('csvInput').value = lines.join('\n');

        lastHeader = header;
        lastRows = rows.map(function (r) { return r.map(function (v) { return v === null || v === undefined ? '' : String(v); }); });

        updateStats(rows.length, header.length, delimiter);
        renderPreview(header, lastRows);
        Tool.msg('Converted ' + rows.length + ' row(s) to CSV');
    }

    function updateStats(rows, cols, delimiter) {
        var names = { ',': 'COMMA', ';': 'SEMICOLON', '\t': 'TAB', '|': 'PIPE' };
        $('statRows').textContent = rows.toLocaleString();
        $('statCols').textContent = cols;
        $('statDelim').textContent = names[delimiter] || delimiter;
    }

    function renderPreview(header, rows) {
        $('previewHead').innerHTML = '<tr>' + header.map(function (h) {
            return '<th>' + Tool.esc(h) + '</th>';
        }).join('') + '</tr>';

        var shown = rows.slice(0, 50);

        $('previewBody').innerHTML = shown.map(function (r) {
            return '<tr>' + r.map(function (c) {
                return '<td>' + Tool.esc(c) + '</td>';
            }).join('') + '</tr>';
        }).join('') + (rows.length > 50
            ? '<tr><td colspan="' + header.length + '" style="color:#c8a050;">Showing first 50 of ' + rows.length + ' rows.</td></tr>'
            : '');
    }

    function generateSql() {
        if (!lastRows.length) {
            Tool.msg('Convert some data first', 'error');
            return;
        }

        var table = ($('tableName').value || 'my_table').replace(/[^a-zA-Z0-9_]/g, '_');
        var cols = lastHeader.map(function (h) { return '`' + h.replace(/[^a-zA-Z0-9_]/g, '_') + '`'; }).join(', ');

        var values = lastRows.slice(0, 1000).map(function (r) {
            return '  (' + r.map(function (v) {
                var coerced = coerce(v);
                if (coerced === null) return 'NULL';
                if (typeof coerced === 'number') return String(coerced);
                if (typeof coerced === 'boolean') return coerced ? '1' : '0';
                return "'" + String(coerced).replace(/\\/g, '\\\\').replace(/'/g, "''") + "'";
            }).join(', ') + ')';
        }).join(',\n');

        $('sqlOut').textContent = 'INSERT INTO `' + table + '` (' + cols + ') VALUES\n' + values + ';'
            + (lastRows.length > 1000 ? '\n-- Truncated at 1000 rows of ' + lastRows.length : '');

        Tool.msg('SQL generated');
    }

    function handleFile(files) {
        var file = files[0];
        if (!file) return;

        var reader = new FileReader();
        reader.onload = function () {
            var text = reader.result;

            if (/\.json$/i.test(file.name)) {
                $('jsonInput').value = text;
                jsonToCsv();
            } else {
                $('csvInput').value = text;
                if (/\.tsv$/i.test(file.name)) $('delimiter').value = '\\t';
                csvToJson();
            }
        };
        reader.onerror = function () { Tool.msg('Could not read that file', 'error'); };
        reader.readAsText(file);
    }

    Tool.ready(function () {
        $('btnToJson').addEventListener('click', csvToJson);
        $('btnToCsv').addEventListener('click', jsonToCsv);
        $('btnSql').addEventListener('click', generateSql);

        ['hasHeader', 'inferTypes', 'trimFields', 'skipEmpty', 'jsonShape', 'indent', 'delimiter'].forEach(function (id) {
            $(id).addEventListener('change', function () {
                if ($('csvInput').value.trim()) csvToJson();
            });
        });

        $('btnCopyJson').addEventListener('click', function () { Tool.copyEl('jsonInput', 'JSON copied'); });
        $('btnCopyCsv').addEventListener('click', function () { Tool.copyEl('csvInput', 'CSV copied'); });
        $('btnCopySql').addEventListener('click', function () { Tool.copyEl('sqlOut', 'SQL copied'); });

        $('btnDownload').addEventListener('click', function () {
            var json = $('jsonInput').value;
            var csv = $('csvInput').value;
            if (json.trim()) Tool.download('data.json', json, 'application/json');
            else if (csv.trim()) Tool.download('data.csv', csv, 'text/csv');
            else Tool.msg('Nothing to download', 'error');
        });

        Tool.fileDrop('dropZone', 'fileInput', handleFile);

        $('btnSample').addEventListener('click', function () {
            $('csvInput').value = 'id,name,role,active,joined\n'
                + '1,"Doe, Jane",engineer,true,2024-03-11\n'
                + '2,John Smith,designer,false,2025-01-02\n'
                + '3,"O""Brien, Pat","lead ""architect""",true,2025-06-30';
            csvToJson();
            Tool.msg('Sample loaded - note the quoted commas and escaped quotes parse correctly');
        });

        $('btnClear').addEventListener('click', function () {
            $('csvInput').value = '';
            $('jsonInput').value = '';
            $('sqlOut').textContent = 'SQL output appears here...';
            $('previewHead').innerHTML = '';
            $('previewBody').innerHTML = '<tr><td style="color:#405060;">Convert some data to see a table preview.</td></tr>';
            lastRows = []; lastHeader = [];
            updateStats(0, 0, ',');
            Tool.msg('Cleared');
        });
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
