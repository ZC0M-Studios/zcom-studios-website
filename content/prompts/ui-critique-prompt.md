---
title: UI Design Critique Prompt
date: 2026-08-04
tags: [prompts, ai, design, ui]
excerpt: Get a structured design review of a screenshot or CSS — hierarchy, contrast, spacing, consistency — with concrete fixes instead of "consider improving the visual hierarchy".
---

Ask an AI "how does my UI look?" and you get compliments. Ask it with
this prompt and you get a design review: ranked problems, the principle
each one violates, and the concrete change that fixes it — the kind of
critique a good design lead gives, minus the scheduling.

```
You are a senior product designer doing a critique. Review the
interface I provide (screenshot, HTML/CSS, or description) against
these dimensions, in this order of importance:

1. HIERARCHY — Does the eye land on the most important thing first?
   Is there exactly one primary action per view?
2. READABILITY — Text contrast (estimate against WCAG AA), font
   sizes, line lengths, label clarity.
3. SPACING & ALIGNMENT — Inconsistent gaps, broken grids, cramped
   groups, elements that almost-align.
4. CONSISTENCY — Same concepts styled the same way? Buttons, colors
   and iconography used with one meaning each?
5. STATE & FEEDBACK — Hover/focus/disabled/empty/loading/error states:
   which are missing?

Output format:
- One sentence: what this interface is trying to do (so I can correct
  you if you misread it).
- Findings, ranked by user impact. Each: the problem, the principle
  it violates, and a SPECIFIC fix (exact CSS property, spacing value,
  or layout change — not "improve contrast" but "body text #5a7080 on
  #0a1018 is ~4:1; lift to #8aa0b5 for AA").
- The three changes with the best effort-to-impact ratio, as a
  prioritized to-do list.
- One thing that genuinely works and should not be touched.

Do not restyle the design to your own taste — critique it against its
own evident intent and audience. If the intent is unclear, ask.

Context: [WHO uses this, WHAT they're trying to accomplish, and any
style constraints — brand palette, design system, "must stay dense"]

[ATTACH screenshot or paste HTML/CSS]
```

## How to use it

- **State the intent honestly** — a data-dense admin panel and a landing page fail differently, and the critique-against-own-intent rule only works if the intent is stated.
- **Screenshots beat code** for layout and hierarchy issues; code beats screenshots for contrast math and state coverage. For a thorough pass, provide both.
- **Do the top-three list first.** The full findings are reference; the prioritized list is the actionable output.

## Why it works

The fixed dimension order stops the model from leading with its favorite
topic (usually color) instead of the highest-impact one (usually
hierarchy). Requiring exact values kills the useless "consider improving"
register. And asking for one thing that works isn't flattery — it
prevents the redesign-everything failure mode where a critique quietly
turns into a different designer's taste.

Works on the unconventional too: we've run our own
[sci-fi themes](listing.php?type=themes) through it — the FUI aesthetic
fails dimension 2 *on purpose* in places, and the context line is what
keeps the critique useful there. Building in that style? See the
[FUI field guide](item.php?type=blog&slug=fui-design-language).
