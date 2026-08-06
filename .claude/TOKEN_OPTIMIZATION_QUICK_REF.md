---
Generated: 2026-06-23
Purpose: Quick reference for token optimization - print this
---

# 🎯 Token Optimization Quick Reference

## Right Now (This Session)

**Your budget:** 181,850 tokens remaining (91% available)  
**Base context cost:** 1,650 tokens (TIER 1, always loaded)  
**Safe to spend:** ~170,000 tokens on work  

## When Loading New Context

| Question | Action | Impact |
|----------|--------|--------|
| "What's the theme schema?" | Read memory-indexes.md table | Already loaded (0 tokens) |
| "Show me bulk migration skill" | Load from ./skills/ | +1,025 tokens |
| "What does this rule do?" | Read memory-active.md | Already loaded (0 tokens) |
| "Why did we choose metadata.json?" | Load from .claude-archive/ | +1,300 tokens (explicit request) |

## Compression Recipes (Use These)

### Instead of This...
```
"The system has three main components. The authentication layer handles...
The routing layer manages... The caching layer provides..."
```

### Write This...
```
**System layers:**
| Layer | Purpose | File |
|-------|---------|------|
| Auth | JWT tokens, validation | php/auth.php |
| Routing | Request handling | php/router.php |
| Caching | Performance | php/cache.php |
```

**Saves:** ~60% tokens

---

### Instead of This...
```
The theme metadata file contains several important fields that must be present 
in every theme. The title field stores the display name, the date field contains 
the ISO format date when the theme was added, the description...
[continues for 2 paragraphs]
```

### Write This...
```
**theme.metadata.json - Required fields:**
- title: Display name
- date: ISO format (YYYY-MM-DD)
- description: 1-2 sentence summary
- category: TACTICAL SYSTEMS | COMMAND SYSTEMS | RETRO FUTURISM | INTERACTIVE
- tags: Array including "themes", "ui", "design"
- entry: "demo.html"

See: [[configuration-template-generation]] if creating new theme
```

**Saves:** ~70% tokens

---

## What's Always Available (Don't Load)

✅ memory-active.md — Project fingerprint, active rules, user prefs  
✅ memory-indexes.md — Lookup tables, file structure, schemas  
✅ context-config.json — System configuration  
✅ TOKEN_BUDGET.md — Budget tracking  

**These are ~1,650 tokens and always present.** Reference them as much as you want.

## What to Load On-Demand

🔷 Skill files when running bulk operations  
🔷 Architecture docs when designing systems  
🔷 Pattern references when implementing features  
🔷 Archived decisions when investigating "why"  

**Unload after done.** Don't keep loaded between tasks.

## Emergency Token Save

**If budget < 20,000 remaining:**

1. Stop loading new context
2. Reference by file:line only ("see php/router.php:42")
3. Use indexes, not full docs
4. Compress all output to bullet points
5. Archive session notes

## Absolute Must-Reads (For You)

If you're about to do something, check these first:

| Task | Check This |
|------|-----------|
| Importing files | memory-indexes.md (file structure section) |
| Creating configs | rules/configuration-template-generation |
| Naming anything | rules/naming-convention-mapping |
| Adding themes | memory-indexes.md (metadata schema) |

---

## Token Usage By Task Type

| Task | Estimated Tokens | Budget Impact |
|------|------------------|---------------|
| Answer "what is X?" | 1,000-2,000 | 1% |
| Bulk import N files | 5,000-8,000 | 3-4% |
| Architecture review | 8,000-12,000 | 4-6% |
| Implement feature | 15,000-25,000 | 8-12% |
| Full refactor | 30,000-50,000 | 15-25% |

**Rule:** Complex tasks burn ~15-20% of budget. Plan accordingly.

---

## Monthly Maintenance (Copy to Calendar)

- **1st of month:** Run archive script (move cold context to .claude-archive/)
- **Weekly:** Review TOKEN_BUDGET.md, compress docs if >80% used
- **After major work:** Update memory-active.md with new decisions
- **Quarterly:** Audit memory files, remove duplicates, optimize tables

---

## Never Do This

❌ Load entire project docs at once  
❌ Keep TIER 2 context loaded between tasks  
❌ Store full code files in memory (reference by line instead)  
❌ Explain system behavior in prose (use tables and bullets)  
❌ Let budget drift below 10,000 tokens (emergency compression zone)  

---

## One-Liner to Check Budget

```powershell
# Quick budget check
Get-Content ".\.claude\TOKEN_BUDGET.md" | Select-String -Pattern "Budget Remaining|Remaining:"
```

---

## Files to Keep Pinned

In your editor, keep these visible:
1. `.\.claude\memory-active.md` — Context while working
2. `.\.claude\memory-indexes.md` — Lookup reference
3. `.\.claude\TOKEN_BUDGET.md` — Budget awareness
4. `.\.claude\context-config.json` — System config

**Together:** ~7.5 KB, ~1,875 tokens. Your entire memory footprint.

---

**Last Update:** 2026-06-23  
**Next Review:** After next major work session  
**Questions?** Check memory-indexes.md or reload skill: token-optimization-framework
