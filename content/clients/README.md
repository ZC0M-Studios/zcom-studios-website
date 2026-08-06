# Client Sites — workflow

Each client website lives in its own folder here, alongside a `client.metadata.json`.
The `sample-client/` folder is a working template — copy it to start a new client.

## Adding a client site

1. Copy `sample-client/` to a new kebab-case folder (e.g. `acme-bakery/`).
   The folder name becomes the URL slug.
2. Drop the client's actual site files into the folder (any static site works;
   `index.html` at the root, assets in subfolders).
3. Edit `client.metadata.json`:
   - `title`, `description`, `date`, `tags`
   - `entry` — path to the site's entry file (the OPEN SITE PREVIEW button)
   - `status` — `"IN PREVIEW"` while the client reviews, `"LIVE"` once deployed
   - `draft` — **`true` = unlisted** (see below), remove or `false` = public

## The preview → approve → publish flow

- While `"draft": true`, the site is **hidden** from the Client Sites listing,
  homepage mosaic, search, and sitemap — but the direct URLs still work:
  - Site itself:  `/content/clients/<slug>/index.html`  ← share this with the client
  - Detail page:  `/item.php?type=clients&slug=<slug>`
- Iterate on the files here; the client refreshes the same link to see changes.
- After approval + deployment to the client's own hosting:
  1. Remove `"draft": true` → it appears publicly as showcase/portfolio proof.
  2. Set `"status": "LIVE"` and add their real domain under `links`, e.g.
     `"links": { "live site": "https://client-domain.com" }`.
  3. Add a `thumb.svg`/screenshot and point `thumbnail` at it.

## Notes

- Unlisted ≠ private: anyone with the link can view a draft preview. For a
  confidential project, add HTTP basic-auth via an `.htaccess` in that folder.
- Keep folders reasonably lean (the CMS stats every file under `content/` per
  request to detect changes) — skip raw design files, node_modules, PSDs, etc.
