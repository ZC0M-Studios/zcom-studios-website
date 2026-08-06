# ZCMS — Flat-File CMS for zcom-studios.com

No database. No admin dashboard. Publishing = copying a file into a folder.

## How it works

A cached index (`cache/index.json`) is fingerprinted against the content
directories' file list + mtimes on each request. When you add/edit/delete a
content file, the fingerprint changes and the index rebuilds automatically.
There is no daemon and nothing to "run" — drop the file, refresh the page.

## Publishing workflows

**Blog post / Prompt** — create a `.md` file in `content/blog/` or `content/prompts/`:

```markdown
---
title: My Post Title
date: 2026-06-10
tags: [php, seo]
excerpt: Optional. Auto-generated from the body if omitted.
image: header.png
draft: false
---

Markdown body here.
```

`image:` (alias `header:`) is optional. A bare filename resolves to the post's
asset folder `content/<type>/img/<post-slug>/` — so the example above loads
`content/blog/img/my-post-title/header.png` (folder named exactly after the
`.md` filename). A value starting with `/` is used as a site-root path instead.
When the file exists it renders as the article banner AND becomes the page's
social share image (og:image / Twitter card / Article JSON-LD); when it doesn't,
the page silently falls back to the site logo.

### Where images live

- **Belongs to a post** (headers, in-body screenshots) →
  `content/<type>/img/<post-slug>/`, referenced in markdown as
  `![Alt text](/content/blog/img/<post-slug>/pic.png)`.
- **Belongs to the site or a standalone page** (about, testimonials, chrome) →
  `img/<section>/` (like the existing `img/logo/` and `img/bg/`).
- **Folder items** (themes, utilities, portfolio, clients) → inside their own
  item folder, as always.

Compress images before committing (the image-compressor utility works well);
keep headers ≤ ~1600px wide.

**Portfolio project / Web utility** — drop a whole folder into
`content/portfolio/` or `content/utilities/` containing your project files
plus a `project.metadata.json` (any name ending in `.metadata.json` works):

```json
{
  "title": "Project Name",
  "date": "2026-06-10",
  "description": "Shown on the card and as the page lede.",
  "body": "Optional longer write-up.",
  "tags": ["portfolio", "php"],
  "thumbnail": "thumb.png",
  "entry": "index.html",
  "links": { "github": "https://github.com/..." }
}
```

`thumbnail` and `entry` are paths relative to the folder. `entry` becomes the
"Open / Live demo" button. Folders **without** a metadata file are ignored —
upload assets first, metadata last, and the project only goes live when complete.

## Local testing (XAMPP)

Copy the `zcms/` contents into `C:\xampp\htdocs\` (or a subfolder), start
Apache, open `http://localhost/`. PHP 8.0+ required.

## Deploying (HostGator cPanel)

1. Upload everything once (File Manager or FTP) into `public_html/`.
2. Make sure `cache/` is writable (755 usually suffices; 775 if needed).
3. From then on, publishing = uploading a single `.md` file or project folder
   into the right `content/` subdirectory. That's the entire workflow.

## Files

- `config.php` — site name + content type registry. Add a type here, create
  the matching `content/<type>/` folder, done.
- `engine/ContentEngine.php` — scanner, front-matter parser, cache, tag index,
  related-content scoring.
- `engine/Markdown.php` — minimal Markdown renderer. For full CommonMark,
  drop [Parsedown.php](https://github.com/erusev/parsedown) into `engine/` —
  it's auto-detected, no config change.
- `inc/` — bootstrap + header/footer/card partials (restyle to match your site).
- `index.php`, `listing.php`, `item.php`, `tag.php` — the four page types.
- `content/` — your content. The only directory you touch day-to-day.

## SEO / tag interlinking

Tags work across all content types. Every item page shows a "Related content"
section (scored by shared tags), every card links its tags, and `tag.php`
is a crawlable hub page — this preserves the internal-linking strategy from
the old CMS without any database.

## Retiring the old CMS

Once this is live and verified: delete the admin dashboard directory, drop the
MySQL tables, and remove the DB credentials from your old config. Keep a final
SQL export in cold storage just in case.
