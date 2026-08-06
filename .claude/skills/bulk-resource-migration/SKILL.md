# Bulk Resource Migration Skill

Systematically migrate multiple self-contained resources into a standardized directory structure with consistent metadata.

## When to Use

- Importing batches of similar files (themes, templates, components)
- Migrating resources from flat directory to hierarchical structure
- Converting standalone files to directory-based resources with metadata
- Bulk operations that need to be atomic and reversible

## Before Starting

1. **Plan the operation** — Define all resources in a data structure before executing
2. **Check for naming conflicts** — Ensure all target directory names are unique
3. **Create a reference** — Identify an existing well-formed resource to use as a template
4. **Backup originals** — Keep a copy of source files until migration is verified

## Process

### Step 1: Define Resource Data

Create a structured list (array/object) with all resources:

`powershell
$resources = @(
  @{ source = "file1.html"; target = "resource-1"; metadata = @{ ... } },
  @{ source = "file2.html"; target = "resource-2"; metadata = @{ ... } },
  # ... all resources
)
`

Include:
- Source file path
- Target directory name (sanitized)
- All metadata fields needed (title, description, date, etc.)

### Step 2: Verify Before Executing

**Display the plan:**

`powershell
Write-Host "Will create $($resources.Count) resources:"
$resources | ForEach-Object {
  Write-Host "  /"
  Write-Host "    ├─ $(.source) → demo.html"
  Write-Host "    ├─ metadata.json"
  Write-Host "    └─ (other files)"
}
`

**Check for issues:**
- Duplicate target names
- Missing metadata fields
- Source files that don't exist
- Invalid naming (reserved words, special chars)

### Step 3: Create Directory Structure

`powershell
foreach ($resource in $resources) {
  $dirPath = Join-Path $basePath $resource.target
  
  # Create directory
  if (-not (Test-Path $dirPath)) {
    New-Item -ItemType Directory -Path $dirPath | Out-Null
  }
  
  # Copy/move source file
  $sourcePath = Join-Path $basePath $resource.source
  $targetPath = Join-Path $dirPath "demo.html"  # or appropriate name
  Move-Item -Path $sourcePath -Destination $targetPath -Force
}
`

### Step 4: Generate Metadata Files

`powershell
foreach ($resource in $resources) {
  $metadata = @{
    title = $resource.metadata.title
    description = $resource.metadata.description
    category = $resource.metadata.category
    # ... all other fields
    entry = "demo.html"
  }
  
  $metaPath = Join-Path $dirPath "metadata.json"
  $metadata | ConvertTo-Json | Set-Content -Path $metaPath -Encoding UTF8
}
`

### Step 5: Verify Results

`powershell
# Check directory count matches
$created = @(Get-ChildItem -Directory).Count
if ($created -eq $resources.Count) {
  Write-Host "✅ All $($resources.Count) resources created successfully"
} else {
  Write-Host "❌ Mismatch: created $created, expected $($resources.Count)"
}

# Spot-check a resource
Get-ChildItem "path/to/resource/" -File | ForEach-Object { Write-Host "  ├─ $_" }
`

## Key Principles

1. **Plan before execute** — Define everything in data first, make decisions visible before running any file operations
2. **Atomic operations** — All-or-nothing approach (don't partially commit)
3. **Reversible** — Keep originals until verification is complete
4. **Reviewable** — Display the plan and get confirmation before executing
5. **Templated metadata** — Use existing resources as reference to ensure consistency

## Common Patterns

**Template-based metadata:**
`powershell
# Reference an existing well-formed resource
$template = Get-Content "existing/metadata.json" | ConvertFrom-Json

# Apply to new resource, changing only specific fields
$newMeta = $template | Select-Object *
$newMeta.title = "New Title"
$newMeta.date = (Get-Date -Format "yyyy-MM-dd")
`

**Bulk renaming within migration:**
`powershell
# If source files have ugly names, rename during copy
Move-Item -Path $sourcePath -Destination (Join-Path $dirPath "index.html")
`

**Conditional metadata:**
`powershell
# Some resources may have optional fields
$metadata.thumbnail = if (Test-Path thumb.svg) { "thumb.svg" } else { $null }
`

## Source Sessions

- 2026-06-23: theme-import-bulk-migration — imported 12 HTML themes into standardized structure with metadata
