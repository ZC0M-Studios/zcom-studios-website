# Downloads — workflow

Each downloadable application or script lives in its own folder here with a
`download.metadata.json` beside the file(s) being distributed.

## Adding a download

1. Create a kebab-case folder (the folder name becomes the URL slug).
2. Put the distributable in it — a `.zip` is the safest choice (browsers and
   hosts treat it predictably; a bare `.exe` may trip download warnings, and a
   `.py` would open in the browser rather than save).
3. Write `download.metadata.json`:

```json
{
  "title": "My Tool",
  "date": "2026-08-08",
  "description": "One or two sentences — shown on the listing row and as the page lede.",
  "body": "Longer write-up. Blank lines separate paragraphs.",
  "category": "DEVELOPER TOOLS",
  "status": "COMING SOON",
  "version": "1.0.0",
  "platform": "Windows 10/11",
  "requirements": "Python 3.11+",
  "size": "4.2 MB",
  "license": "MIT",
  "tags": ["downloads", "python"],
  "thumbnail": "thumb.svg",
  "entry": "my-tool-1.0.0.zip",
  "entry_label": "DOWNLOAD",
  "links": { "source": "https://github.com/..." }
}
```

`version`, `platform`, `requirements`, `size` and `license` are all optional —
each one that has a value appears in the spec table on the item page, and blank
ones are skipped. Leave them empty until you know them rather than guessing.

## The pending → published flow

**The download button only appears when the file named by `entry` actually
exists in the folder.** Until then the listing row and item page show `status`
(e.g. `COMING SOON`) instead — so a listed-but-unreleased tool never links into
a 404.

To publish: drop the file in, set `entry` to its exact filename, fill in
`version`/`size`, and change `status` to `AVAILABLE` (or remove it). No other
step — the CMS picks it up on the next page load.

To hide an entry entirely while you work on it, add `"draft": true`.

## Notes

- Keep binaries out of git if they get large — git stores every version forever.
  Either add the file pattern to `.gitignore` and upload releases straight to the
  server, or attach them to GitHub Releases and point `links.download` at the
  release URL instead of using `entry`.
- The engine stats every file under `content/` on each request to detect
  changes, so avoid unpacking huge multi-file bundles here — ship the archive.
