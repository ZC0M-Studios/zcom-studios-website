---
title: Welcome to the Flat-File Era
date: 2026-06-10
tags: [meta, cms, php]
excerpt: Why ZCOM Studios ditched its database-backed CMS for plain files.
---

## Goodbye, admin dashboard

This article is a plain `.md` file sitting in `content/blog/`. No login,
no input fields, no SQL. To publish, the file was simply **dropped into the folder**.

### How it works

1. The engine scans the content directories on each request
2. A cached index rebuilds only when a file changes
3. Front-matter (the block at the top) becomes the card metadata

> Publishing is now a file copy, not a workflow.

Check the [tags page](tag.php) to see the SEO interlinking in action.
