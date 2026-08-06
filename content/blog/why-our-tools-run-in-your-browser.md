---
title: Why Every Tool on This Site Runs 100% in Your Browser
date: 2026-08-04
tags: [meta, privacy, dev-tools]
excerpt: The tools you paste sensitive data into shouldn't have a server side. The reasoning behind our client-side-only rule — and how to verify it yourself in ten seconds.
---

Think about what actually gets pasted into online developer tools: JWTs
holding live session claims. API responses with customer emails in them.
Database dumps. Nginx configs with internal hostnames. Contracts being
diffed against their previous drafts. It is, frankly, some of the most
sensitive text a developer touches all day — routinely pasted into websites
nobody has audited, because the alternative is formatting JSON by hand.

Every utility on this site follows one rule instead: **the work happens in
your browser, or the tool doesn't ship.**

## What "client-side" concretely means

When you open the [JWT decoder](item.php?type=utilities&slug=jwt-decoder)
or the [diff checker](item.php?type=utilities&slug=diff-checker), your
browser downloads a static HTML page with the tool's JavaScript embedded in
it. From that moment the page is self-sufficient: parsing, diffing,
formatting, even HMAC signature verification (via the browser's built-in
WebCrypto API) execute on your machine. There is no form submission, no
fetch call, no analytics event carrying your input. There's no server code
*to* send it to — the pages are static files.

## Don't trust the claim — check it

The nice thing about this architecture is that the claim is verifiable in
about ten seconds, and you should verify it, here and anywhere else:

1. Open the tool, then open DevTools (F12) and switch to the Network tab
2. Paste your data, run the tool, copy the result
3. Watch the request list: after the initial page load, nothing fires

If you're feeling thorough, load the page and disconnect from the network
entirely — every tool here keeps working offline. A tool that stops
working without a connection is telling you where your data goes.

## The honest trade-offs

Client-side-only is a constraint, and it costs real features. Nothing can
be shared by link, because there's nowhere to store it. There's no history
across devices. Anything requiring privileged network access — DNS lookups,
port checks, webhook inspection — is off the table. Heavy jobs are bounded
by your machine, which is why the diff checker caps how hard it will try on
enormous inputs rather than shipping them to a beefier server.

We think that's the right trade for this category of tool. The features
lost are conveniences; the property gained is structural: **a tool that
cannot leak your data, rather than one that promises not to.**

## Where this goes next

Everything on the [roadmap](item.php?type=blog&slug=five-free-web-utilities-launch)
holds the same line — hashing via WebCrypto, image compression via canvas,
all local. The current five tools are in the
[utilities section](listing.php?type=utilities), and each one carries a
plain-language explanation of what it does under the hood, because a tool
you understand is easier to trust than one you don't.
