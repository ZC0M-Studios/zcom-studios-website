---
name: naming-convention-mapping
description: Use explicit mapping tables instead of automatic slug generation when converting filenames to directory names
metadata:
  type: feedback
---

# Naming Convention Mapping Rule

When migrating files to directory-based structures, **never rely on automatic slug generation** (kebab-case conversion, sanitization, etc.). Always create an **explicit mapping table** that documents the intended name for each resource.

## Pattern

**DO:** Define a mapping data structure

`powershell
$themes = @(
  @{ 
    file = "orbital-command-hud-replica (1).html"  # Source filename
    dirName = "orbital-command-hud"                 # Explicit target
    title = "Orbital Command HUD"
  },
  @{ 
    file = "demo-3d.html"
    dirName = "demo-3d"  # Ambiguous: is this "demo-3d" or "demo-3-d"? Explicit!
    title = "3D Demo Interface"
  },
)
`

**DON'T:** Auto-generate from source filename

`powershell
# ✗ Which is it: "orbital-command-hud-replica-1", "orbital-command-hud-1", or "orbital-command-hud"?
dirName = $filename.Replace(".html", "").ToLower() -replace '\s+', '-'

# ✗ "demo3d" vs "demo-3d" — convention doesn't tell you
dirName = $filename -replace '[^a-z0-9]', '-'
`

## Why This Matters

1. **Collision detection** — Explicit mapping catches duplicate target names before execution
2. **Intent documentation** — The mapping shows *why* that name was chosen, not just what it is
3. **Special case handling** — Numbers, versions, and unicode need explicit decisions, not rules
4. **Renaming flexibility** — Future refactoring is clear: "should this be 'hud-orbital' or 'orbital-hud'?"
5. **Reviewability** — Developers can see all names at once and spot inconsistencies

## How to Apply

Before bulk migration:

`powershell
# Step 1: Build mapping table (array of objects with source → target)
$mapping = @{
  "file1.html" = "resource-name-1"
  "file2.html" = "resource-name-2"
}

# Step 2: Verify mapping
$targets = $mapping.Values
if (($targets | Select-Object -Unique).Count -ne $targets.Count) {
  Write-Error "Duplicate target names detected!"  # Catch early
}

# Step 3: Use mapping in operations
foreach ($entry in $mapping.GetEnumerator()) {
  $source = $entry.Key
  $target = $entry.Value
  Move-Item -Path $source -Destination (Join-Path $basePath $target)
}
`

## Common Issues Mapping Prevents

| Issue | Solution |
|-------|----------|
| "file (1).html" collides with "file.html" after slug | Explicit mapping catches both → different dirs |
| "test-3d-model" ambiguous (3d-model? 3-d-model?) | Explicit mapping: choose once, document forever |
| Consistency: is it "command-hud" or "hud-command"? | Mapping shows all names side-by-side |
| Future developers don't know the naming rationale | Comment in mapping explains intent |

## Source Sessions

- theme-import-bulk-migration: 2026-06-23 - Mapped 12 HTML filenames to clean directory names

## Related Patterns

- configuration-template-generation — Companion pattern for consistent metadata
- bulk-resource-migration — The skill that uses both patterns
