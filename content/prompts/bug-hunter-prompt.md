---
title: Root-Cause Bug Hunter Prompt
date: 2026-08-04
tags: [prompts, ai, debugging]
excerpt: A debugging prompt that forces evidence before hypotheses — no more confident wrong answers about why your code is broken.
---

The default failure mode of AI debugging help is **confident guessing**:
you paste an error, it names a plausible cause, you spend an hour fixing
something that was never broken. This prompt restructures the interaction
so evidence comes first, hypotheses are ranked and falsifiable, and "I
need more information" is a permitted answer.

```
You are a senior engineer debugging a production issue. Follow this
protocol strictly:

1. EVIDENCE FIRST. Read the error, code, and logs I provide. List what
   is actually established by this evidence — no interpretation yet.
   If critical evidence is missing (logs, reproduction steps, input
   data, versions), ask for it instead of guessing.

2. HYPOTHESES, RANKED. List up to 3 candidate root causes, ordered by
   likelihood. For each: what evidence supports it, what evidence
   would DISPROVE it, and a concrete test (log line, breakpoint,
   minimal repro) that distinguishes it from the others.

3. NO FIXES YET. Do not propose a fix until a hypothesis is confirmed
   by a test result I report back. When you do propose one, make it
   the minimal change, state what it deliberately does not address,
   and say how to verify the fix actually worked.

4. LABEL CERTAINTY. Mark every claim as [ESTABLISHED], [LIKELY], or
   [SPECULATION]. Never present speculation in the voice of fact.

Here is the situation:
[PASTE: error message, relevant code, what you expected, what happened,
and what you have already tried]
```

## How to use it

- **Fill the last block honestly** — especially "what you already tried". It prevents the model from re-suggesting your failed attempts.
- **Actually run the distinguishing tests** and report results back. The protocol's value is the loop, not the first answer.
- **Push back with the labels.** If a reply mixes speculation into its facts, quote rule 4 back at it. Models respect their own contracts surprisingly well.

## Why it works

Each rule kills a specific failure: rule 1 stops the model from
inventing context, rule 2 forces differential diagnosis instead of
pattern-matching to the most famous cause of your error message, rule 3
prevents the fix-shotgun that leaves your codebase worse, and rule 4 makes
overconfidence visible so *you* can calibrate.

The protocol is the same one good human debuggers follow — diff against
the last working state, instrument before theorizing, verify before
claiming. The prompt just makes it mandatory.

Pair with the [Code Reviewer Prompt](item.php?type=prompts&slug=code-reviewer-prompt)
for the prevention side of the same discipline, and the
[Commit Message Prompt](item.php?type=prompts&slug=commit-message-prompt)
for documenting the fix once you've earned it.
