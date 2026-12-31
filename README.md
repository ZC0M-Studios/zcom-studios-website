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

## Site structure

`config.php` defines three sections (`groups`): Apps, Projects and Content. Each
content type belongs to one, and a section or type with nothing published stays
out of the navigation until its first item appears.

To choose which projects fill the diagonal strip on the homepage, set
`"featured": 1` to `5` in their metadata. Themes, portfolio projects and client
sites are shown as screenshots, so give them a real one (8:5, around 1120 x 700,
JPG) as `thumbnail`.

## Local testing

PHP 8.0+ is the only requirement:

```
php -S localhost:8000
```

XAMPP also works: copy the files into `htdocs/`. The site must sit at the web
root, not in a subfolder.

## Deploying (HostGator cPanel)

1. Build the upload package (development files are left out by `.gitattributes`):
   `git archive --format=zip -o zcom-studios-site.zip HEAD`
2. In cPanel File Manager, back up the current `public_html/`, then upload the
   zip there and choose Extract.
3. In cPanel MultiPHP Manager, set the domain to PHP 8.0 or newer.
4. If pages load slowly, check that `cache/` exists and is writable (755).

From then on, publishing is uploading one `.md` file or project folder into the
right `content/` subdirectory.

## Files

- `config.php`: site name, domain, email, sections and content types.
- `index.php`, `listing.php`, `item.php`, `search.php`, `contact.php`: the pages.
- `inc/`: shared header, footer and list layouts (`list-*.php`, picked by a
  type's `layout`).
- `css/site.css`, `js/site.js`, `fonts/`: the front end. No CDN or build step.
- `css/style-*.css`, `css/tool-shell.css`, `js/tool-common.js`: used by the theme
  demos and web tools, not by the site itself.
- `engine/`: content scanner, cache and Markdown renderer. To get full
  CommonMark, drop [Parsedown.php](https://github.com/erusev/parsedown) in here.
- `content/`: your content, the only directory you touch day to day.

## SEO / tag interlinking

Tags work across all content types. Every item page links its tags and shows a
"Related" section (scored by shared tags), and `search.php?tag=X` is a crawlable
hub page — this preserves the internal-linking strategy from
the old CMS without any database.

## Retiring the old CMS

Once this is live and verified: delete the admin dashboard directory, drop the
MySQL tables, and remove the DB credentials from your old config. Keep a final
SQL export in cold storage just in case.
