---
title: Launch: Five Free Web Utilities — No Signup, Nothing Uploaded
date: 2026-08-03
tags: [meta, dev-tools, utilities]
excerpt: The new utilities section is live — a timestamp converter, JWT decoder, diff checker, JSON formatter and a CSS glow generator. All free, all running entirely in your browser.
---

The [utilities section](listing.php?type=utilities) is live. Five tools,
built on one principle: **everything runs in your browser**. No accounts,
no upload endpoints, no "processing" spinner while your data visits
someone's server. Open DevTools, watch the network tab, paste away —
nothing leaves the page.

## What's in the box

- [Unix Timestamp Converter](item.php?type=utilities&slug=timestamp-converter) — a live epoch clock plus paste-anything conversion. It auto-detects seconds, milliseconds, microseconds and nanoseconds by magnitude, parses ISO date strings too, and everything is click-to-copy.
- [JWT Decoder](item.php?type=utilities&slug=jwt-decoder) — decodes header and payload with syntax coloring, humanizes the `iat`/`nbf`/`exp` claims into an ACTIVE / EXPIRED badge, and can genuinely *verify* HS256/384/512 signatures via WebCrypto — locally.
- [Diff Checker](item.php?type=utilities&slug=diff-checker) — line-by-line comparison built on the same LCS algorithm family as `git diff`, with character-level highlighting inside edited lines and options to ignore case or whitespace.
- [JSON Formatter &amp; Validator](item.php?type=utilities&slug=json-formatter) — pretty-print, minify, recursive key sorting, and validation errors located to the exact line and column with a caret preview.
- [CSS Glow Generator](item.php?type=utilities&slug=css-glow-generator) — design layered neon text and box glows with a live preview, flicker/pulse keyframes and copy-ready CSS. The same effect language our [theme collection](listing.php?type=themes) is built on.

## Why client-side is the whole point

Most online tools in this category are a form that POSTs your input to a
server. For a lorem-ipsum generator, who cares. For the things these tools
handle — auth tokens, API responses, database dumps, unreleased configs —
"paste it into a random website" should make you flinch.

Client-side tools sidestep the problem instead of asking for trust: the
code that does the work is downloaded to *your* machine and runs there.
It's also simply faster — no round-trip, results as you type.

There's a longer write-up on this philosophy in
[Why Every Tool on This Site Runs in Your Browser](item.php?type=blog&slug=why-our-tools-run-in-your-browser).

## What's next

The roadmap, roughly in order: a hash generator (SHA-256 family via
WebCrypto), a cron expression builder, an image compressor (canvas-based,
still no uploads), and a set of tools for Garry's Mod developers — starting
with a GLua-aware Lua checker, because that niche deserves better tooling
than it has.

Each tool also gets a companion article explaining how the thing it does
actually works — the first batch is already up under
[tutorials](listing.php?type=tutorials). If there's a utility you wish
existed in this style, the contact links in the footer are open.
