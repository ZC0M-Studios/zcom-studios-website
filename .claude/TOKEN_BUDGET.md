---
Generated: 2026-06-23
Purpose: Track and enforce token spending per session
---

# Token Budget Tracker

**Session Start:** 2026-06-23 10:00  
**Session Budget:** 200,000 tokens  
**Safety Margin (5%):** 10,000 tokens  
**Working Budget:** 190,000 tokens  

## Context Cost Breakdown

### TIER 1: Always Loaded

| Item | Size | Tokens | Load Strategy |
|------|------|--------|---------------|
| memory-active.md | 2.8 KB | 700 | ALWAYS |
| memory-indexes.md | 2.2 KB | 550 | ALWAYS |
| configuration-template-generation (rule) | 0.85 KB | 212 | ALWAYS |
| naming-convention-mapping (rule) | 0.75 KB | 188 | ALWAYS |
| **TIER 1 SUBTOTAL** | **6.6 KB** | **1,650** | |

### TIER 2: On-Demand (Examples)

| Item | Size | Tokens | Load When |
|------|------|--------|-----------|
| bulk-resource-migration (skill) | 4.1 KB | 1,025 | Bulk imports |
| token-optimization-framework (skill) | 5.8 KB | 1,450 | Optimizing efficiency |
| (project-architecture doc) | 5.2 KB | 1,300 | Architecture questions |
| **TIER 2 EXAMPLES** | **~15 KB** | **~3,775** | |

### TIER 3: Archived (On Explicit Load)

| Item | Size | Tokens | Load When |
|------|------|--------|-----------|
| Historical decisions | varies | varies | "Why did we..." |
| Completed phases | varies | varies | "What did we do..." |
| **TIER 3** | **ARCHIVED** | **NOT COUNTED** | |

## Budget Calculation

`
Session Start:          200,000 tokens
Safety Margin:          -10,000 tokens  (never use this)
Base Context (TIER 1):  -1,650 tokens
────────────────────────────────
Work Budget:           188,350 tokens

Load TIER 2 for task:   -3,775 tokens (estimated)
────────────────────────────────
After One Task:        184,575 tokens remaining
`

## During This Session

| Event | Tokens Spent | Budget Remaining | Action |
|-------|--------------|------------------|--------|
| Session start | 1,650 (context) | 198,350 | Load TIER 1 |
| Theme import work | ~8,500 | 189,850 | Completed |
| Compound learnings | ~5,200 | 184,650 | Completed |
| Token framework setup | ~2,800 | 181,850 | In progress |
| **Current** | **~18,150** | **181,850** | 91% budget remaining |

## Rules for This Session

✅ **Keep TIER 1 loaded (1,650 tokens)** — Always necessary  
✅ **Load TIER 2 only when needed** — Unload after task  
✅ **Never enter TIER 3 unless asked** — Archive by default  
✅ **Check budget before loading >3KB** — Ensure margin  
✅ **Compress long explanations** — Use bullet points, tables, TLDRs  

## Emergency Compression Triggers

| Budget Level | Action |
|--------------|--------|
| > 50% used | Normal operation |
| 50-75% used | Start compressing cold context |
| 75-90% used | Only load TIER 1 + current task |
| 90%+ used | Archive session notes, stop loading new context |

## Context Refresh Strategy

**When to reload context:**
- User asks architecture question → load relevant docs → unload after answer
- User says "Work on X" → load X-related files → keep for session if X is focus
- User says "Check Y" → load Y → unload after verification

**Unload automatically:**
- After answering a question (if not ongoing task)
- After 15 minutes of inactivity on a task
- When switching to new major task type

## Budget Optimization Tips

| Tip | Tokens Saved | Effort |
|-----|--------------|--------|
| Use indexes instead of full docs | 60-80% | Easy (just read tables) |
| Load TLDR versions only | 70-90% | Easy (file compression) |
| Reference by file:line instead of loading | 90%+ | Easy (just say "line 42") |
| Archive old learnings weekly | 5-10% | Easy (1 script run) |
| Combine TIER 2 loads (if related) | 10-20% | Medium (plan ahead) |

## Remaining for Entire Session

**Used so far:** ~18,150 tokens (9%)  
**Remaining:** ~181,850 tokens (91%)  
**Safety margin:** 10,000 tokens (untouchable)  
**True available:** ~171,850 tokens  

**Current burn rate:** ~4,500 tokens per major task  
**Expected remaining capacity:** 38+ more major tasks  

---

**Next:** Monitor this document. Update after each major task. Archive when session ends.
