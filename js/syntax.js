/* ==========================================================================
   ZSYNTAX — self-contained syntax highlighter for ZCMS
   Languages: JavaScript, Python, Lua (incl. GLua), PHP.
   - Highlights every `pre > code` on the page automatically.
   - Reads `language-*` / `lang-*` classes (emitted by engine/Markdown.php);
     falls back to heuristic detection for untagged fences.
   - Adds a language badge + copy button to each block (styled in
     css/syntax.css). Re-runs automatically for dynamically added blocks.
   API: window.ZSyntax.highlightAll() / .highlightElement(codeEl) / .register(name, def)
   ========================================================================== */
(function (global) {
    'use strict';

    /* ---------------------------------------------------------------------
       Tokenizer engine.
       Each language supplies an ordered list of rules: { t: type, re: sticky regex }.
       At every position the rules are tried in order; first match wins.
       Unmatched characters accumulate as plain text. Adjacent tokens of the
       same type are merged at render time.
       Token types: com str num kw const bi fn var op punc meta dec
       --------------------------------------------------------------------- */
    function tokenize(src, rules) {
        var tokens = [];
        var pos = 0;
        var plain = '';
        var n = src.length;

        outer:
        while (pos < n) {
            for (var i = 0; i < rules.length; i++) {
                var rule = rules[i];
                rule.re.lastIndex = pos;
                var m = rule.re.exec(src);
                if (m && m[0].length > 0) {
                    if (plain) { tokens.push({ t: null, v: plain }); plain = ''; }
                    tokens.push({ t: rule.t, v: m[0] });
                    pos += m[0].length;
                    continue outer;
                }
            }
            plain += src.charAt(pos);
            pos++;
        }
        if (plain) tokens.push({ t: null, v: plain });
        return tokens;
    }

    function escapeHtml(s) {
        return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function render(tokens) {
        var html = '';
        var curType = undefined;
        var curText = '';
        function flush() {
            if (curText === '') return;
            if (curType) html += '<span class="tok-' + curType + '">' + escapeHtml(curText) + '</span>';
            else html += escapeHtml(curText);
            curText = '';
        }
        for (var i = 0; i < tokens.length; i++) {
            var tk = tokens[i];
            if (tk.t !== curType) { flush(); curType = tk.t; }
            curText += tk.v;
        }
        flush();
        return html;
    }

    /* Helper: build a sticky word-list regex like /\b(?:a|b|c)\b/y */
    function words(list, flags) {
        return new RegExp('\\b(?:' + list.join('|') + ')\\b', 'y' + (flags || ''));
    }

    /* ---------------------------------------------------------------------
       Language grammars
       --------------------------------------------------------------------- */
    var LANGS = {};

    /* ---- JavaScript ---- */
    LANGS.javascript = {
        label: 'JAVASCRIPT',
        rules: [
            { t: 'com', re: /\/\/[^\n]*|\/\*[\s\S]*?(?:\*\/|$)/y },
            { t: 'str', re: /`(?:\\[\s\S]|[^`\\])*(?:`|$)|"(?:\\.|[^"\\\n])*(?:"|$)|'(?:\\.|[^'\\\n])*(?:'|$)/y },
            { t: 'num', re: /0[xX][\da-fA-F_]+n?|0[bB][01_]+n?|0[oO][0-7_]+n?|(?:\d[\d_]*(?:\.[\d_]*)?|\.\d[\d_]*)(?:[eE][+-]?\d+)?n?/y },
            { t: 'kw', re: words(['async', 'await', 'break', 'case', 'catch', 'class', 'const', 'continue', 'debugger', 'default', 'delete', 'do', 'else', 'export', 'extends', 'finally', 'for', 'from', 'function', 'get', 'if', 'import', 'in', 'instanceof', 'let', 'new', 'of', 'return', 'set', 'static', 'super', 'switch', 'this', 'throw', 'try', 'typeof', 'var', 'void', 'while', 'with', 'yield']) },
            { t: 'const', re: words(['true', 'false', 'null', 'undefined', 'NaN', 'Infinity']) },
            { t: 'bi', re: words(['console', 'Math', 'JSON', 'Object', 'Array', 'String', 'Number', 'Boolean', 'Promise', 'Set', 'Map', 'WeakMap', 'WeakSet', 'Symbol', 'RegExp', 'Date', 'Error', 'TypeError', 'RangeError', 'Proxy', 'Reflect', 'document', 'window', 'globalThis', 'navigator', 'location', 'localStorage', 'sessionStorage', 'fetch', 'setTimeout', 'setInterval', 'clearTimeout', 'clearInterval', 'requestAnimationFrame', 'cancelAnimationFrame', 'addEventListener', 'removeEventListener', 'parseInt', 'parseFloat', 'isNaN', 'isFinite', 'encodeURIComponent', 'decodeURIComponent', 'structuredClone', 'require', 'module', 'exports', 'process', 'alert']) },
            { t: 'fn', re: /[A-Za-z_$][\w$]*(?=\s*\()/y },
            { t: null, re: /[A-Za-z_$][\w$]*/y },
            { t: 'op', re: /[+\-*/%=!<>&|^~?:.]/y },
            { t: 'punc', re: /[(){}\[\],;]/y }
        ]
    };

    /* ---- Python ---- */
    LANGS.python = {
        label: 'PYTHON',
        rules: [
            { t: 'com', re: /#[^\n]*/y },
            { t: 'str', re: /(?:[rRbBuUfF]{1,3})?(?:"""[\s\S]*?(?:"""|$)|'''[\s\S]*?(?:'''|$)|"(?:\\.|[^"\\\n])*(?:"|$)|'(?:\\.|[^'\\\n])*(?:'|$))/y },
            { t: 'dec', re: /@[A-Za-z_][\w.]*/y },
            { t: 'num', re: /0[xX][\da-fA-F_]+|0[bB][01_]+|0[oO][0-7_]+|(?:\d[\d_]*(?:\.[\d_]*)?|\.\d[\d_]*)(?:[eE][+-]?\d+)?[jJ]?/y },
            { t: 'kw', re: words(['and', 'as', 'assert', 'async', 'await', 'break', 'class', 'continue', 'def', 'del', 'elif', 'else', 'except', 'finally', 'for', 'from', 'global', 'if', 'import', 'in', 'is', 'lambda', 'match', 'nonlocal', 'not', 'or', 'pass', 'raise', 'return', 'try', 'while', 'with', 'yield']) },
            { t: 'const', re: words(['True', 'False', 'None', '__name__', '__main__', '__file__']) },
            { t: 'var', re: words(['self', 'cls']) },
            { t: 'bi', re: words(['print', 'len', 'range', 'str', 'int', 'float', 'bool', 'list', 'dict', 'set', 'tuple', 'type', 'isinstance', 'issubclass', 'super', 'enumerate', 'zip', 'map', 'filter', 'open', 'input', 'abs', 'min', 'max', 'sum', 'sorted', 'reversed', 'any', 'all', 'round', 'divmod', 'pow', 'repr', 'hash', 'id', 'iter', 'next', 'getattr', 'setattr', 'hasattr', 'delattr', 'callable', 'vars', 'dir', 'format', 'ord', 'chr', 'bytes', 'bytearray', 'frozenset', 'complex', 'slice', 'staticmethod', 'classmethod', 'property', 'Exception', 'ValueError', 'TypeError', 'KeyError', 'IndexError', 'AttributeError', 'RuntimeError', 'NotImplementedError', 'StopIteration', 'OSError', 'FileNotFoundError']) },
            { t: 'fn', re: /[A-Za-z_]\w*(?=\s*\()/y },
            { t: null, re: /[A-Za-z_]\w*/y },
            { t: 'op', re: /[+\-*/%=!<>&|^~@:.]/y },
            { t: 'punc', re: /[(){}\[\],;]/y }
        ]
    };

    /* ---- Lua (incl. common GLua globals) ---- */
    LANGS.lua = {
        label: 'LUA',
        rules: [
            { t: 'com', re: /--\[(=*)\[[\s\S]*?(?:\]\1\]|$)|--[^\n]*/y },
            { t: 'str', re: /\[(=*)\[[\s\S]*?(?:\]\1\]|$)|"(?:\\.|[^"\\\n])*(?:"|$)|'(?:\\.|[^'\\\n])*(?:'|$)/y },
            { t: 'num', re: /0[xX][\da-fA-F]+(?:\.[\da-fA-F]*)?(?:[pP][+-]?\d+)?|(?:\d+(?:\.\d*)?|\.\d+)(?:[eE][+-]?\d+)?/y },
            { t: 'kw', re: words(['and', 'break', 'do', 'else', 'elseif', 'end', 'for', 'function', 'goto', 'if', 'in', 'local', 'not', 'or', 'repeat', 'return', 'then', 'until', 'while']) },
            { t: 'const', re: words(['true', 'false', 'nil', '_G', 'SERVER', 'CLIENT']) },
            { t: 'var', re: words(['self']) },
            { t: 'bi', re: words(['print', 'type', 'pairs', 'ipairs', 'next', 'select', 'unpack', 'tostring', 'tonumber', 'pcall', 'xpcall', 'error', 'assert', 'require', 'include', 'AddCSLuaFile', 'setmetatable', 'getmetatable', 'rawget', 'rawset', 'rawequal', 'collectgarbage', 'string', 'table', 'math', 'os', 'io', 'coroutine', 'debug', 'bit', 'hook', 'timer', 'net', 'util', 'ents', 'player', 'game', 'render', 'surface', 'draw', 'cam', 'vgui', 'file', 'http', 'concommand', 'cvars', 'IsValid', 'Vector', 'Angle', 'Color', 'CurTime', 'FrameTime', 'RealTime', 'SysTime', 'Entity', 'Player', 'LocalPlayer', 'Material', 'CreateConVar', 'CreateClientConVar', 'GetConVar', 'RunConsoleCommand', 'Msg', 'MsgC', 'MsgN', 'PrintTable', 'ErrorNoHalt', 'isfunction', 'istable', 'isstring', 'isnumber', 'isbool', 'isvector', 'isangle', 'isentity', 'IsColor']) },
            { t: 'fn', re: /[A-Za-z_]\w*(?=\s*[({"'])/y },
            { t: null, re: /[A-Za-z_]\w*/y },
            { t: 'op', re: /[+\-*/%=<>#^~:.]/y },
            { t: 'punc', re: /[(){}\[\],;]/y }
        ]
    };

    /* ---- PHP ---- */
    LANGS.php = {
        label: 'PHP',
        rules: [
            { t: 'meta', re: /<\?php\b|<\?=|<\?|\?>/y },
            { t: 'com', re: /\/\/[^\n]*|#[^\n]*|\/\*[\s\S]*?(?:\*\/|$)/y },
            { t: 'str', re: /"(?:\\.|[^"\\])*(?:"|$)|'(?:\\.|[^'\\])*(?:'|$)/y },
            { t: 'var', re: /\$[A-Za-z_]\w*/y },
            { t: 'num', re: /0[xX][\da-fA-F_]+|0[bB][01_]+|(?:\d[\d_]*(?:\.[\d_]*)?|\.\d[\d_]*)(?:[eE][+-]?\d+)?/y },
            { t: 'kw', re: words(['abstract', 'and', 'as', 'break', 'callable', 'case', 'catch', 'class', 'clone', 'const', 'continue', 'declare', 'default', 'do', 'echo', 'else', 'elseif', 'empty', 'enddeclare', 'endfor', 'endforeach', 'endif', 'endswitch', 'endwhile', 'enum', 'extends', 'final', 'finally', 'fn', 'for', 'foreach', 'function', 'global', 'goto', 'if', 'implements', 'include', 'include_once', 'instanceof', 'insteadof', 'interface', 'isset', 'list', 'match', 'namespace', 'new', 'or', 'print', 'private', 'protected', 'public', 'readonly', 'require', 'require_once', 'return', 'static', 'switch', 'throw', 'trait', 'try', 'unset', 'use', 'var', 'while', 'xor', 'yield']) },
            { t: 'const', re: words(['true', 'false', 'null', 'PHP_EOL', 'PHP_INT_MAX', '__DIR__', '__FILE__', '__LINE__', '__CLASS__', '__FUNCTION__', '__METHOD__'], 'i') },
            { t: 'bi', re: words(['array', 'strlen', 'count', 'implode', 'explode', 'join', 'substr', 'strpos', 'stripos', 'str_replace', 'str_contains', 'str_starts_with', 'str_ends_with', 'str_pad', 'str_repeat', 'sprintf', 'printf', 'trim', 'ltrim', 'rtrim', 'strtolower', 'strtoupper', 'ucfirst', 'ucwords', 'htmlspecialchars', 'htmlentities', 'nl2br', 'number_format', 'in_array', 'array_map', 'array_filter', 'array_merge', 'array_keys', 'array_values', 'array_push', 'array_pop', 'array_shift', 'array_unshift', 'array_slice', 'array_splice', 'array_search', 'array_unique', 'array_reverse', 'array_key_exists', 'sort', 'rsort', 'usort', 'uasort', 'uksort', 'ksort', 'krsort', 'json_encode', 'json_decode', 'file_get_contents', 'file_put_contents', 'file_exists', 'is_dir', 'is_file', 'mkdir', 'unlink', 'scandir', 'glob', 'basename', 'dirname', 'pathinfo', 'realpath', 'preg_match', 'preg_match_all', 'preg_replace', 'preg_replace_callback', 'preg_split', 'preg_quote', 'is_array', 'is_string', 'is_int', 'is_integer', 'is_float', 'is_numeric', 'is_null', 'is_bool', 'is_object', 'is_callable', 'intval', 'floatval', 'strval', 'boolval', 'settype', 'gettype', 'date', 'time', 'strtotime', 'mktime', 'microtime', 'define', 'defined', 'constant', 'function_exists', 'class_exists', 'method_exists', 'property_exists', 'get_class', 'call_user_func', 'call_user_func_array', 'func_get_args', 'var_dump', 'var_export', 'print_r', 'error_log', 'die', 'exit', 'header', 'http_response_code', 'session_start', 'setcookie', 'compact', 'extract', 'range', 'rand', 'mt_rand', 'random_int', 'abs', 'min', 'max', 'floor', 'ceil', 'round', 'mb_strlen', 'mb_substr', 'mb_strtolower', 'mb_strtoupper']) },
            { t: 'fn', re: /[A-Za-z_]\w*(?=\s*\()/y },
            { t: null, re: /[A-Za-z_]\w*/y },
            { t: 'op', re: /[+\-*/%=!<>&|^~?:.@]/y },
            { t: 'punc', re: /[(){}\[\],;]/y }
        ]
    };

    /* Aliases → canonical grammar name */
    var ALIASES = {
        js: 'javascript', javascript: 'javascript', jsx: 'javascript', mjs: 'javascript',
        ts: 'javascript', typescript: 'javascript', node: 'javascript', json: 'javascript',
        py: 'python', python: 'python', python3: 'python',
        lua: 'lua', glua: 'lua', gmod: 'lua',
        php: 'php'
    };

    /* ---------------------------------------------------------------------
       Heuristic language detection for untagged code fences.
       Each signal: [regex, weight, cap]. Score = Σ weight × min(matches, cap).
       --------------------------------------------------------------------- */
    var DETECTORS = [
        {
            lang: 'php',
            signals: [
                [/<\?php|<\?=/, 10, 1],
                [/\$[A-Za-z_]\w*\s*(?:=|\[|->)/g, 2, 5],
                [/->\w+/g, 1, 5],
                [/::\w+/g, 1, 3],
                [/\becho\b/g, 2, 3],
                [/\bforeach\s*\(/g, 2, 3]
            ]
        },
        {
            lang: 'lua',
            signals: [
                [/\blocal\s+\w/g, 3, 5],
                [/\bend\b/g, 1, 6],
                [/\bthen\b/g, 2, 4],
                [/\belseif\b/g, 2, 3],
                [/--(?:\[\[)?[^\n]*/g, 1, 5],
                [/~=/g, 3, 3],
                [/\bnil\b/g, 2, 3],
                [/\b(?:pairs|ipairs)\s*\(/g, 3, 3],
                [/\bself[.:]/g, 1, 4],
                [/\.\./g, 1, 4]
            ]
        },
        {
            lang: 'python',
            signals: [
                [/\bdef\s+\w+\s*\(/g, 4, 4],
                [/\belif\b/g, 3, 3],
                [/^\s*import\s+\w|^\s*from\s+[\w.]+\s+import\b/gm, 3, 3],
                [/\bself\./g, 2, 5],
                [/\b(?:None|True|False)\b/g, 2, 4],
                [/^\s*#[^\n]*/gm, 1, 4],
                [/:\s*$/gm, 1, 6],
                [/\bf["']/g, 2, 3],
                [/\blambda\b/g, 2, 2]
            ]
        },
        {
            lang: 'javascript',
            signals: [
                [/=>/g, 3, 4],
                [/\b(?:const|let)\s+\w/g, 3, 5],
                [/===|!==/g, 3, 3],
                [/\bconsole\.\w+/g, 3, 3],
                [/\bfunction\s*\w*\s*\(/g, 1, 3],
                [/\b(?:document|window)\./g, 2, 3],
                [/;\s*$/gm, 1, 8],
                [/`[^`]*`/g, 1, 3],
                [/\bnew\s+[A-Z]\w*/g, 1, 3]
            ]
        }
    ];

    function detect(src) {
        var best = null;
        var bestScore = 0;
        for (var i = 0; i < DETECTORS.length; i++) {
            var d = DETECTORS[i];
            var score = 0;
            for (var j = 0; j < d.signals.length; j++) {
                var sig = d.signals[j];
                var re = sig[0];
                var count;
                if (re.global) {
                    var mm = src.match(re);
                    count = mm ? mm.length : 0;
                } else {
                    count = re.test(src) ? 1 : 0;
                }
                score += sig[1] * Math.min(count, sig[2]);
            }
            if (score > bestScore) { bestScore = score; best = d.lang; }
        }
        return bestScore >= 4 ? best : null;
    }

    /* ---------------------------------------------------------------------
       DOM integration
       --------------------------------------------------------------------- */
    function langFromClass(el) {
        var m = /(?:^|\s)(?:language|lang)-([\w-]+)/.exec(el.className || '');
        return m ? m[1].toLowerCase() : null;
    }

    function makeCopyButton(codeEl) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'zsh-copy';
        btn.textContent = 'COPY';
        btn.setAttribute('aria-label', 'Copy code to clipboard');
        btn.addEventListener('click', function () {
            var text = codeEl.textContent;
            function done(ok) {
                btn.textContent = ok ? 'COPIED' : 'FAILED';
                btn.classList.add(ok ? 'is-copied' : 'is-failed');
                setTimeout(function () {
                    btn.textContent = 'COPY';
                    btn.classList.remove('is-copied', 'is-failed');
                }, 1400);
            }
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function () { done(true); }, function () { done(false); });
            } else {
                var ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                var ok = false;
                try { ok = document.execCommand('copy'); } catch (e) { /* noop */ }
                document.body.removeChild(ta);
                done(ok);
            }
        });
        return btn;
    }

    function highlightElement(codeEl) {
        if (!codeEl || codeEl.dataset.zshDone) return;
        codeEl.dataset.zshDone = '1';

        var pre = codeEl.closest ? codeEl.closest('pre') : null;
        var declared = langFromClass(codeEl) || (pre ? langFromClass(pre) : null);
        var src = codeEl.textContent;

        var canonical = declared ? ALIASES[declared] : null;
        if (!canonical && !declared) canonical = detect(src);

        var label;
        if (canonical) {
            codeEl.innerHTML = render(tokenize(src, LANGS[canonical].rules));
            codeEl.classList.add('zsh');
            label = declared ? declared.toUpperCase() : LANGS[canonical].label;
        } else {
            label = declared ? declared.toUpperCase() : 'TEXT';
        }

        if (pre && !pre.classList.contains('zsh-block')) {
            pre.classList.add('zsh-block');
            pre.setAttribute('data-zsh-lang', label);
            pre.appendChild(makeCopyButton(codeEl));
        }
    }

    function highlightAll(root) {
        var scope = root || document;
        var nodes = scope.querySelectorAll('pre > code');
        for (var i = 0; i < nodes.length; i++) highlightElement(nodes[i]);
    }

    function register(name, def) {
        LANGS[name] = def;
        ALIASES[name] = name;
    }

    global.ZSyntax = {
        highlightAll: highlightAll,
        highlightElement: highlightElement,
        register: register,
        detect: detect,
        tokenize: tokenize,
        render: render,
        languages: LANGS,
        aliases: ALIASES
    };

    /* Auto-run in the browser; stay dormant under Node (used by tests). */
    if (typeof document !== 'undefined') {
        function boot() {
            highlightAll();
            /* Keep highlighting blocks added after initial load. */
            if (typeof MutationObserver !== 'undefined') {
                var mo = new MutationObserver(function (muts) {
                    for (var i = 0; i < muts.length; i++) {
                        var added = muts[i].addedNodes;
                        for (var j = 0; j < added.length; j++) {
                            var node = added[j];
                            if (node.nodeType !== 1) continue;
                            if (node.matches && node.matches('pre > code')) highlightElement(node);
                            else if (node.querySelectorAll) highlightAll(node);
                        }
                    }
                });
                mo.observe(document.body, { childList: true, subtree: true });
            }
        }
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
        else boot();
    }
})(typeof window !== 'undefined' ? window : globalThis);
