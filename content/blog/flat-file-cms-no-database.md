---
title: This Site Has No Database: Anatomy of a Flat-File CMS
date: 2026-08-04
tags: [php, cms, meta]
excerpt: ZCOM Studios runs on a few hundred lines of PHP, a content folder, and a cache file. How the flat-file engine works, why publishing is now just a file copy, and when you should — and shouldn't — do the same.
image: header.jpg
---

This site used to run on a database-backed CMS with an admin dashboard, a
login page, and a publishing workflow. It now runs on a folder of Markdown
files and roughly four hundred lines of PHP. Publishing an article means
copying one file into a directory. That's the entire pipeline — this very
post went live by being dropped into `content/blog/`.

## The architecture in one breath

Every piece of content is a file in a typed folder:

- `content/blog/*.md` — articles with YAML-ish front-matter on top
- `content/tutorials/*.md` — same format, different section
- `content/prompts/*.md` — same again
- `content/utilities/<name>/` — whole folders: a self-contained tool plus a small `*.metadata.json`
- `content/themes/<name>/` — same folder convention for the theme demos

A front-matter block is all the "CMS" an article needs:

```markdown
---
title: This Site Has No Database
date: 2026-08-04
tags: [php, cms, meta]
excerpt: Optional — auto-generated from the body if omitted.
---

Markdown body here.
```

The engine scans these folders, parses front-matter, and builds one index:
every item's title, date, tags, excerpt and location. Listing pages, tag
pages and related-content boxes are all just queries against that index.

## The part that makes it fast

Re-scanning every file on every request would be wasteful, so the index is
cached to a single JSON file. The interesting bit is invalidation: on each
request the engine fingerprints the content directories — the list of
files plus their modification times, hashed. Fingerprint unchanged? Serve
the cached index and touch nothing. You added, edited or deleted a file?
The fingerprint differs, the index rebuilds automatically, and the change
is live on the next page load.

No daemon, no build step, no "clear cache" button. The filesystem *is* the
publish queue, and `mtime` is the message bus.

## SEO without a database

The thing people assume you lose with flat files is the interlinking
machinery — and it's actually the easiest part to keep. Tags work across
all content types, so a tag like `css` collects tutorials, blog posts and
utilities onto one crawlable hub page. Every item page scores other items
by shared tags and shows the closest matches as related content. Cards
link their tags; tag pages link everything back. That mesh of internal
links — the thing SEO plugins charge for — is a couple of array operations
over the cached index.

## What this costs

Honesty section. Flat files mean:

- **No user-generated anything** — comments, accounts and submissions need either a third-party embed or a real backend
- **Search is basic** — grep-style matching over the index is fine at hundreds of items; at tens of thousands you'd want an actual search index
- **Concurrent editing is "last write wins"** — a non-issue for one author, a real issue for a newsroom
- **The editor is your editor** — no WYSIWYG for non-technical contributors

For a personal or studio site — one or a few authors, content that is
written rather than generated, more reads than writes by five orders of
magnitude — none of these bite, and what you get back is substantial:
nothing to update, no plugin CVEs, no SQL injection surface, trivial
backups (it's a folder), and hosting that works anywhere PHP runs,
including bottom-tier shared hosting.

## The migration itself

The old CMS's content exported to files in an afternoon. The old admin
dashboard, the MySQL tables and the stored credentials were then simply
deleted — the most satisfying `DROP TABLE` of the year. A final SQL export
went to cold storage out of caution. Nothing has missed the database since.

If you're curious what the result looks like in practice, you're reading
it — and the [utilities](listing.php?type=utilities) and
[themes](listing.php?type=themes) sections demonstrate the folder-drop
convention with live tools and demos. More build-log posts are tagged
[meta](tag.php?tag=meta).
