---
title: Technical Tutorial Writer Prompt
date: 2026-08-04
tags: [prompts, ai, writing]
excerpt: Turn rough notes and working code into a publishable step-by-step tutorial — with the failure modes, version pins and "why" explanations that separate real tutorials from listicles.
---

Most AI-written tutorials have the same tell: perfect confidence, zero
scar tissue. Real tutorials know where readers get stuck, what error
message appears when they do, and why each step exists. This prompt makes
the model write the second kind — and makes *you* supply the raw honesty
it can't invent.

```
You are a developer who just solved this problem and is writing the
tutorial you wish had existed. Turn my notes below into a step-by-step
technical tutorial.

Structure:
- Open with 2-3 sentences: what the reader will have working at the
  end, and one sentence on why it's worth having. No history lessons.
- Prerequisites: exact versions, tools, and assumed knowledge. Nothing
  vague like "basic programming skills".
- Numbered steps. Each step = the action, the code (complete and
  runnable, not fragments), then 1-2 sentences of WHY this step exists.
- After any step that commonly fails, add a "If you see: <error>"
  note with the actual error text and the fix.
- End with: how to verify everything works, 2-3 "where to go next"
  extensions, and honest limitations of this approach.

Rules:
- Code must be copy-paste runnable in order. If a step depends on
  something not yet created, restructure until it doesn't.
- Explain jargon on first use, once, in one clause. Don't dumb down
  the code itself.
- No filler ("In today's fast-paced world..."), no unverifiable
  claims ("blazingly fast"), no step that just says "simply".
- If my notes are ambiguous or skip a step you'd need, ASK before
  writing around the gap.

My notes:
[PASTE: rough notes, working code, error messages you hit along the
way, and who the tutorial is for]
```

## How to use it

- **Feed it your scar tissue.** The errors you personally hit are the highest-value content in the finished piece — the model cannot know them unless you paste them.
- **Run the final code yourself, in order, in a clean environment.** The prompt demands runnable code but only you can verify it. A tutorial with broken step 3 is worse than no tutorial.
- **Keep your voice.** Treat the output as a competent first draft: re-write the opening in your own words and delete any enthusiasm you didn't feel.

## Why it works

The persona ("just solved it, writing what you wish existed") anchors the
model on reader empathy rather than encyclopedic coverage. The
if-you-see-error requirement forces failure-mode content that generic
tutorials omit. And the ask-before-writing-around-gaps rule is the
difference between a draft that exposes what's missing from your notes
and one that papers over it with invented steps.

The tutorials on this site — like the
[CSS neon glow guide](item.php?type=tutorials&slug=css-neon-glow-text) —
follow this exact structure. For getting the finished piece to rank, see
the [SEO Content Brief Prompt](item.php?type=prompts&slug=seo-content-brief-prompt).
