---
name: configuration-template-generation
description: Use reference files and explicit field definitions when generating standardized configuration files
metadata:
  type: feedback
---

# Configuration Template Generation Rule

When creating standardized configuration files (JSON, YAML, metadata, etc.) for multiple similar resources, **always use a reference file from an existing resource** as the template, never write configuration from scratch.

## Pattern

1. Identify a well-formed resource of the same type
2. Extract its configuration file (e.g., 	heme.metadata.json)
3. Document all required and optional fields
4. Use that structure as the template for new resources
5. Ensure all new resources include all required fields

## Why This Matters

**Without templates:**
- New resources may omit required fields → broken functionality
- Field names/types become inconsistent → parsing errors
- New developers don't know what fields are required
- Painful to add new fields consistently across existing resources

**With templates:**
- All resources stay consistent
- New resources are complete by construction
- Clear what's required vs optional
- Easy to bulk-update field definitions later

## How to Apply

**BEFORE** generating N configuration files:

`powershell
# 1. Extract reference
$reference = Get-Content "existing/config.json" | ConvertFrom-Json

# 2. Document fields
# | Field | Required | Type | Purpose |
# | title | yes | string | Display name |
# | date | yes | string | ISO date (YYYY-MM-DD) |
# | ...

# 3. Apply to new resources
foreach ($resource in $newResources) {
  $config = $reference | Select-Object *  # Start from template
  $config.title = $resource.title         # Customize only changed fields
  $config.date = Get-Date -Format "yyyy-MM-dd"
  # ... other overwrites
  $config | ConvertTo-Json | Set-Content $targetPath
}
`

**NOT:**
`powershell
# ✗ Writing from scratch — easy to miss fields
$config = @{
  title = "..."
  # Oops, forgot date field
}
`

## Source Sessions

- [[theme-import-bulk-migration]]: 2026-06-23 - Generated 12 theme.metadata.json files from batcomputer/cyberterm reference

## Related Patterns

- [[naming-convention-mapping]] — Companion pattern for consistent resource naming
