# Token Optimization Framework Skill

Transform your project context to maximize information density and minimize token waste. Achieve singular focus on token efficiency through strategic caching, compression, and context management.

## When to Use

- Starting a new session (establish token budget)
- After completing major work (archive and compress learnings)
- Before complex multi-step tasks (pre-load only relevant context)
- When context window is filling up (emergency compression)
- Setting up a new project (build token-efficient infrastructure from the start)
- Auditing existing memory for optimization opportunities

## Core Concept: Token Budget as First-Class Constraint

Every token counts. Your context window is finite and expensive. The goal is to:

1. **Load only what's needed** — not everything that exists
2. **Compress ruthlessly** — TLDR > full docs
3. **Index heavily** — tables beat prose for skimmability
4. **Cache aggressively** — reuse hot context across turns
5. **Archive cold data** — move infrequently-used information out of active context

## Phase 1: Audit Current Context Overhead

### Step 1a: Identify Dead Weight

`ash
# Check what's actually loaded in your .claude directory
du -sh .\.claude\*
du -sh .\.claude\rules\*
du -sh .\.claude\skills\*

# Count files and lines
find .\.claude\rules -name "*.md" | wc -l
find .\.claude\skills -name "*.md" | wc -l

# Check memory files
ls -lh C:\Users\zcoms\.claude\projects\<project>\memory\*
`

**Questions to ask:**
- Which rules are actually referenced in sessions? (Check git/hook logs)
- Which skills are never invoked?
- Which memory files are stale (oldest last-modified)?
- Are there duplicate rules covering the same concept?
- Are there verbose docs that could be TLDRs instead?

### Step 1b: Measure Current Footprint

For each major artifact (skill, rule, memory file):

`
File: authentication-patterns.md
Size: 2.3 KB (approx 575 tokens at 4 chars/token)
Last read: 2026-04-15 (69 days ago)
Frequency: low (referenced 1 time in session logs)
Compressible: YES — prose doc could be table + examples

File: project-architecture.md
Size: 8.1 KB (approx 2,025 tokens)
Last read: 2026-06-20 (3 days ago)
Frequency: high (referenced 8 times recently)
Compressible: PARTIAL — keep architecture, compress implementation details
`

Create a spreadsheet: CONTEXT_AUDIT.md

`markdown
| File | Size | Tokens | Last Read | Frequency | Status | Action |
|------|------|--------|-----------|-----------|--------|--------|
| rule-auth.md | 2.3KB | 575 | 69d ago | 1 | COLD | Archive |
| arch.md | 8.1KB | 2025 | 3d ago | 8 | HOT | Optimize |
`

---

## Phase 2: Create Token-Optimized Memory Structure

### Step 2a: Memory Hierarchy

Create a 3-tier memory system:

**TIER 1: Always-Loaded (Hot Context)**
- Current task definition
- Active architectural decisions
- High-frequency patterns (3+ sessions/month)
- Critical bug workarounds
- User preferences
- Fingerprint: <5 KB total (~1,250 tokens)

**TIER 2: On-Demand (Warm Context)**
- Project architecture (loaded when architecting)
- Reference documentation (loaded when implementing)
- Historical decisions (loaded when debugging similar issues)
- Tools and patterns reference
- Fingerprint: 10-50 KB (~2,500-12,500 tokens, selective load)

**TIER 3: Archive (Cold Context)**
- Completed phases/milestones
- Old experiments that didn't work out
- Historical incident reports
- Deprecated patterns
- Fingerprint: External, loaded only if explicitly searched

### Step 2b: Implement Hot Memory (TIER 1)

File: .claude/memory-active.md

Structure it as pure data, no prose:

`markdown
---
Generated: 2026-06-23
TokenBudget: 1250
---

## Project Fingerprint

**Name:** C:\xampp\htdocs  
**Type:** PHP/HTML Theme System  
**Primary Task:** Theme management, bulk imports, UI design  
**Last Major Decision:** 2026-06-23 (theme import automation)

## Active Rules (Load These Always)

| Rule | Purpose | Size |
|------|---------|------|
| configuration-template-generation | Config file consistency | 0.8KB |
| naming-convention-mapping | Avoiding collisions | 0.7KB |
| explicit-identity | Type-guard patterns | 0.6KB |

## Critical Decisions (What Shapes Current Work)

| Decision | Impact | When Made |
|----------|--------|-----------|
| Use metadata.json for theme config | All themes follow this | 2026-06-11 |
| PowerShell for bulk operations | Scripts use PS, not Bash | 2026-06-23 |
| Themes in subdirs, not flat | Drives import strategy | 2026-06-11 |

## User Preferences

- Prefers PowerShell > Bash (platform native)
- Wants terse responses (no summaries)
- Reads diffs directly (no "here's what changed")
- Hates Haiku for complex work
- Likes proactive delegation to agents

## What's Hot Right Now

**Active Focus:** Theme system optimization  
**Recently Added:** 12 new themes (2026-06-23)  
**Next Likely Task:** Thumbnail generation, schema documentation  
**Blocked:** (none)

## Token Budget Remaining

- Session Start: 200,000
- Context Loaded: ~2,500 (memory files, one rule)
- Available: ~197,500
`

### Step 2c: Implement Warm Memory Indexes (TIER 2)

File: .claude/memory-indexes.md

Create lookup tables, not full docs:

`markdown
---
Category: Warm Context Indexes
Purpose: Quick lookup without loading full docs
---

## Architecture Index

| Layer | Location | Key Points | Load When |
|-------|----------|-----------|-----------|
| Themes | ./content/themes/ | 17 themes, metadata.json per dir | Adding themes |
| PHP | ./php/*.php | Routing, API handlers | Fixing server code |
| Config | ./config/ | metadata, settings | Changing system behavior |

## Pattern Reference

| Pattern | Location | Purpose | Load When |
|---------|----------|---------|-----------|
| Bulk migration | ./.claude/skills/bulk-resource-migration | Import N resources | Doing bulk imports |
| Config templates | ./.claude/rules/config-template-generation | Standardize configs | Creating new configs |
| Naming maps | ./.claude/rules/naming-convention-mapping | Avoid collisions | Renaming things |

## Known Gotchas

| Problem | Solution | File | Status |
|---------|----------|------|--------|
| Theme metadata field mismatch | All themes must have: title, date, description, category, price, tags, thumbnail, entry | THEME_SPEC.md | ACTIVE |
| Duplicate directory names | Use explicit mapping before bulk operations | naming-convention-mapping | ACTIVE |
| Missing config fields | Extract reference file; use as template | config-template-generation | ACTIVE |

## External References (Don't Load, Just Point)

| What | Where | When Needed |
|-----|-------|------------|
| Existing theme structure | ./content/themes/batcomputer/ | Never (just copy format) |
| GMod-specific rules | global .claude/rules/glua-type-system.md | Only if working on GMod |
| Session memory | .claude/cache/learnings/ | End of session (archive) |
`

**Key principle:** These are TABLES, not prose. Tables are 3-5x more token-efficient than paragraph explanations for reference material.

---

## Phase 3: Compression Strategies

### Strategy 1: TLDR-First Documentation

Instead of:
`
# Authentication System

The authentication system uses JWT tokens stored in the session.
When a user logs in, we generate a token. The token contains...
[2 paragraphs of explanation]
`

Use:
`
## Authentication

**TL;DR:** JWT in session → GenerateToken() → store → validate on request

**Flow:**
1. Login → GenerateToken(user_id, secret)
2. Store in session['token']
3. Request → ValidateToken(session['token'])

**Files:** php/auth.php:14, php/session.php:42
**Related:** [[token-validation-errors]]
`

Saves ~60% of tokens while preserving all essential information.

### Strategy 2: Index Over Content

Instead of loading full docs:

Create index-only files:

`markdown
# Code Index

## Functions That Change Behavior

| Function | File:Line | Purpose | Called By |
|----------|-----------|---------|-----------|
| LoadTheme() | themes.php:24 | Load theme config | index.php, render.php |
| CacheTheme() | cache.php:18 | Write to cache | LoadTheme() |
| InvalidateCache() | cache.php:40 | Clear cache | API, admin panel |

## Config Files and What They Control

| File | Controls | When Loaded | When Cached |
|------|----------|------------|------------|
| theme.metadata.json | Theme display, category | Page load | Until changed |
| settings.json | Feature flags, UI options | Startup | Manual invalidation |

When you need details: "Read line X in file Y" instead of loading entire docs.

### Strategy 3: Cold Archive

Move infrequently-used info out of /.claude/:

`
/.claude/                          (Always in context)
├─ memory-active.md               (Fingerprint + current work)
├─ memory-indexes.md              (Lookup tables only)
├─ rules/                         (Only active rules, 2-3 max)
└─ skills/                        (Only current project skills)

/.claude-archive/                 (Loaded on demand only)
├─ old-phases/                    (Completed work)
├─ historical-decisions/          (Why we chose X in 2025)
├─ deprecated-patterns/           (Patterns we moved away from)
└─ reference-docs/                (Third-party docs, not ours)
`

When archived content is needed:
`ash
# User says: "Check our old authentication decision"
# Agent responds: "Found in .claude-archive/historical-decisions/auth-2025.md"
# User explicitly loads it: "Load that file"
# Agent fetches just that one file
`

---

## Phase 4: Dynamic Context Loading

### Pattern: Scoped Loading

Instead of loading all memory files on session start, load only what the task needs:

**Session Start (Base Load): ~2.5KB**
`
memory-active.md (project fingerprint)
memory-indexes.md (lookup tables)
1 active rule (configuration-template-generation)
`

**User says: "Import new themes"**
→ Load: bulk-resource-migration skill (~3KB)  
→ Unload: any architectural docs not needed

**User says: "Fix authentication bug"**
→ Load: auth-related docs from TIER 2  
→ Unload: theme-related docs  
→ Keep: active memory (always there)

**User says: "What was the decision to use metadata.json?"**
→ Load: .claude-archive/historical-decisions/metadata-choice.md (~1KB)  
→ Read answer  
→ Unload after answer provided

### How to Track "Hot" Content

Create .claude/CONTEXT_MANIFEST.md:

`markdown
| Content | Loaded | Size | Last Used | Next Unload |
|---------|--------|------|-----------|------------|
| memory-active | ALWAYS | 2.5KB | 2026-06-23 10:45 | never |
| bulk-resource-migration | ON-DEMAND | 3.2KB | 2026-06-23 09:20 | 20 min idle |
| arch.md (warm) | LOADED | 4.1KB | 2026-06-23 08:15 | 30 min idle |
| old-decisions.md | ARCHIVED | 5.2KB | --- | load on request |
`

---

## Phase 5: Infrastructure Setup

### Step 5a: Create Context Configuration

File: .claude/context-config.json

`json
{
  "tokenBudget": {
    "sessionMax": 200000,
    "contextMax": 50000,
    "safeMargin": 10000
  },
  "memoryTiers": {
    "hot": {
      "files": ["memory-active.md", "memory-indexes.md"],
      "maxSize": 5120,
      "alwaysLoaded": true
    },
    "warm": {
      "files": ["arch.md", "patterns.md"],
      "maxSize": 20480,
      "loadOn": ["architecture", "design", "patterns"]
    },
    "cold": {
      "location": ".claude-archive",
      "loadOn": "explicit",
      "maxSize": 999999
    }
  },
  "compressionTargets": [
    {
      "file": "rules/existing-rule.md",
      "currentSize": 4096,
      "targetSize": 1024,
      "strategy": "tldr-first"
    }
  ]
}
`

### Step 5b: Create Context Loading Script

File: .claude/hooks/context-optimizer.sh

`ash
#!/bin/bash
# On each session start, load optimal context

SESSION_START_TIME=
CONTEXT_MANIFEST="./.claude/CONTEXT_MANIFEST.md"

# Load TIER 1 always
echo "Loading TIER 1 (hot context)..."
cat "./.claude/memory-active.md"

# Check for ongoing task type
if grep -q "theme" <(git log --oneline -5); then
  echo "Detected theme work - loading bulk-resource-migration skill"
  # Load warm context relevant to themes
fi

# Update manifest
echo "" >> ""
`

### Step 5c: Create Unload/Archive Strategy

File: .claude/scripts/archive-old-context.ps1

`powershell
# Run monthly to move cold context to archive

Get-ChildItem ".\.claude\rules" -Filter "*.md" | ForEach-Object {
     = (Get-Item .FullName).LastAccessTime
     = ((Get-Date) - ).Days
    
    if ( -gt 30) {
        Write-Host "Archiving  - unused  days"
        Move-Item .FullName ".\.claude-archive\rules\"
    }
}
`

---

## Phase 6: Token Budget Management

### Create a Budget Tracker

File: .claude/TOKEN_BUDGET.md

`markdown
# Token Budget Tracking

**Session Budget:** 200,000 tokens  
**Safe Margin:** 10,000 tokens (5%)  
**Working Budget:** 190,000 tokens

## Context Costs

| Item | Size | Tokens | Loaded |
|------|------|--------|--------|
| memory-active.md | 2.5KB | 625 | ALWAYS |
| memory-indexes.md | 3.2KB | 800 | ALWAYS |
| config-template-generation (rule) | 1.8KB | 450 | ALWAYS |
| **Subtotal (baseline)** | 7.5KB | **1,875** | |
| | | | |
| bulk-resource-migration (skill) | 4.1KB | 1,025 | ON-DEMAND |
| project-arch.md (if loaded) | 5.2KB | 1,300 | CONDITIONAL |
| **Total Possible** | 16.8KB | **4,200** | |

**Cost of staying under 5KB context:** 1,875 tokens
**Available for work:** 188,125 tokens
**Margin to refill context mid-session:** 10,000 tokens

## This Turn's Usage

- Context loaded: 2.5KB (memory files only)
- Tokens spent on context: 625
- Tokens spent on output: ~1,200
- Remaining budget: ~197,175
`

### Implement Token Budgeting Rule

File: .claude/rules/token-budget-enforcement.md

`markdown
---
name: token-budget-enforcement
description: Track and enforce token spending against per-session budget
metadata:
  type: rule
---

# Token Budget Enforcement

Never exceed session token budget (200,000). Always keep 10,000 token safety margin.

## How to Check Budget

At session start, compute:
`
SafeWorkingBudget = 200,000 - 10,000 - ContextLoaded
`

If ContextLoaded > 50,000: **EMERGENCY COMPRESS** before continuing.

## How to Save Tokens

1. **Don't load cold context** — Archive anything not used in 30 days
2. **Use indexes** — Read tables, not full docs
3. **TLDR first** — Compress long explanations to bullet points
4. **Lazy load** — Load docs only when needed, unload after
5. **Reference by location** — "See line 42 in file.ts" vs loading the file

## Cost Examples

`
Loaded full project architecture doc: +2,500 tokens
Alternative - load indexes only: +300 tokens
Savings: 2,200 tokens (88% reduction!)
`
`

---

## Phase 7: Implementation Checklist

### Create a Setup Script

File: .claude/scripts/setup-token-optimization.ps1

`powershell
# Complete token optimization setup

Write-Host "Setting up token-optimized infrastructure..." -ForegroundColor Green

# 1. Audit current context
Write-Host "Step 1: Auditing current context..."
# [audit logic]

# 2. Create memory-active.md
Write-Host "Step 2: Creating hot memory..."
# [hot memory creation]

# 3. Create memory-indexes.md
Write-Host "Step 3: Creating warm indexes..."
# [index creation]

# 4. Move cold content to archive
Write-Host "Step 4: Archiving cold content..."
# [archive logic]

# 5. Create context-config.json
Write-Host "Step 5: Generating context configuration..."
# [config creation]

# 6. Create TOKEN_BUDGET.md
Write-Host "Step 6: Initializing budget tracker..."
# [budget creation]

Write-Host "✅ Token optimization infrastructure ready!" -ForegroundColor Green
Write-Host ""
Write-Host "Next: Review memory files and compress hot context"
`

---

## Phase 8: Compression Recipes (Quick Reference)

### Recipe 1: Compress 2KB Doc to 400 Bytes

`markdown
# Before (1 KB)
The authentication system uses JWT tokens. When a user logs in...
[4 paragraphs explaining the flow]

# After (200 bytes)
**Auth:** JWT in session. Login → GenerateToken(id, secret) → store → validate

**Files:** php/auth.php:14, php/session.php:42
`

### Recipe 2: Convert Prose to Lookup Table

`markdown
# Before (1.5 KB)
The system has three main components. The router...
The database layer... The cache...

# After (400 bytes)
| Layer | File | Purpose |
|-------|------|---------|
| Router | php/router.php | Request routing |
| Database | php/db.php | Data access |
| Cache | php/cache.php | Performance |
`

### Recipe 3: Extract Critical Info Only

`markdown
# Before (2 KB)
[Full architectural decision document with history and reasoning]

# After (200 bytes)
**Decision:** Use metadata.json per theme  
**Made:** 2026-06-11  
**Why:** Single source of truth, easy to version  
**Impact:** All theme operations assume this structure
`

---

## The Ultimate Goal

A project where:

✅ **Session context < 5 KB** (1,250 tokens at baseline)  
✅ **88-95% of tokens available for actual work**  
✅ **No dead weight or stale docs**  
✅ **All info indexed and quickly findable**  
✅ **Cold context archived but instantly retrievable**  
✅ **Token budget tracked and never exceeded**

---

## Source Sessions

- 2026-06-23: token-optimization-framework - Initial framework design

## Related Skills & Rules

- [[bulk-resource-migration]] — Efficiently handle large operations
- [[configuration-template-generation]] — Standardize without bloat
- [[dynamic-recall]] — Load cold context on-demand from user memory
