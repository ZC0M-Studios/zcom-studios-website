---
Category: Warm Context Indexes
Purpose: Lookup tables for on-demand loading (don't load all at once)
UpdateFrequency: After file structure changes, new features
---

# Context Indexes (Load On Demand)

**When to load:** User asks about architecture, patterns, file locations, or decisions.  
**How to load:** Read relevant section below. Only load full docs if detail needed.  
**Size:** Keep under 20 KB total for warm tier.

## File Structure Index

| Location | Contains | Last Updated | Load When |
|----------|----------|--------------|-----------|
| ./content/themes/ | 17 theme directories | 2026-06-23 | Managing themes |
| ./content/themes/{name}/ | demo.html, theme.metadata.json, (thumb.svg optional) | Various | Viewing theme config |
| ./.claude/rules/ | Active rules only (don't store archived rules here) | 2026-06-23 | Implementing features |
| ./.claude/skills/ | Project-specific skills | 2026-06-23 | Running bulk operations |
| ./.claude/cache/learnings/ | Session learnings (compress after session) | 2026-06-23 | End-of-session review |

## Theme Quick Reference

**How many:** 17 total  
**Structure:** Each in own directory with metadata.json + demo.html + optional thumb.svg  
**Categories:** TACTICAL SYSTEMS, COMMAND SYSTEMS, RETRO FUTURISM, INTERACTIVE  

**New (2026-06-23):**
- cyan-ops-command
- cyberframe-tactical-hud
- cybernetic-hud
- demo-3d
- nevada-desert-tracking
- orbital-command-fui
- orbital-command-hud
- piron-tactical-hud
- system-monitor-tui
- tactical-ops-hud
- tet-vision-hud
- void-runner-ide

**Existing (pre-2026-06-23):**
- batcomputer
- cyberterm
- fui
- tactical
- ui-demo

## Metadata Schema (Reference)

**All theme.metadata.json files must have:**

`json
{
  "title": "Display name",
  "date": "YYYY-MM-DD when added",
  "description": "What this theme is (1-2 sentences)",
  "category": "One of: TACTICAL SYSTEMS, COMMAND SYSTEMS, RETRO FUTURISM, INTERACTIVE",
  "price": "\",
  "tags": ["themes", "ui", "design", "theme-specific-tag"],
  "thumbnail": "thumb.svg",
  "entry": "demo.html"
}
`

**Missing any field?** Load: [[configuration-template-generation]] rule to fix.

## Skills Index (When to Load)

| Skill | Purpose | Use When | File |
|-------|---------|----------|------|
| bulk-resource-migration | Migrate N resources to dirs with metadata | Importing batch of files | ./.claude/skills/bulk-resource-migration/SKILL.md |
| token-optimization-framework | Compress context, manage token budget | Optimizing efficiency | ./.claude/skills/token-optimization-framework/SKILL.md |

## Decision Log (Why We Do Things This Way)

| Decision | When | Impact | Reference |
|----------|------|--------|-----------|
| metadata.json per theme | 2026-06-11 | All themes follow this, tooling assumes it | theme-schema-choice (archive) |
| PowerShell for bulk ops | 2026-06-23 | Scripts use PS, not Bash | no formal record (Windows-native) |
| Themes in subdirs | 2026-06-11 | Bulk import structure, matters for tooling | implicit in theme design |
| 12 new themes, 1 day | 2026-06-23 | Automated import means we can scale easily | [[bulk-resource-migration]] session |

## Known Gotchas & Workarounds

| Problem | Solution | Status |
|---------|----------|--------|
| Metadata field missing → broken display | Use reference file, extract all fields, see [[config-template-generation]] | ACTIVE |
| Duplicate dir names on import → collision | Use explicit mapping, see [[naming-convention-mapping]] | ACTIVE |
| New themes don't have thumbnails | Optional field (thumb.svg) — add later, not blocking | IN-PROGRESS |
| Theme demo.html may have local paths | Self-contained HTML works; test before importing | GUIDELINE |

## What NOT to Load

These don't need to be kept in memory:

- Specific PHP code (kept in ./php/, reference by line number instead)
- HTML template details (read specific file when needed)
- CSS/styling (not part of logic, doesn't affect operations)
- Individual theme content (reference ./content/themes/ directly)
- Old archived decisions (load from .claude-archive/ if needed)

**When you need them:** "Read line 24 in ./php/router.php" beats loading the whole file.

## Archive Pointers (Cold Context - Don't Load)

| What | Where | When Load |
|------|-------|-----------|
| Historical decisions | .claude-archive/decisions/ | "Why did we choose X?" |
| Completed phases | .claude-archive/completed/ | "What did we do in May?" |
| Old experiments | .claude-archive/experiments/ | "Did we try pattern Y?" |
| Third-party references | .claude-archive/reference/ | "Show me GMod wiki entry" |

**To load archived content:** Ask agent to retrieve from .claude-archive/, not default memory.
