---
title: Commit Message Generator Prompt
date: 2026-08-04
tags: [prompts, ai, git]
excerpt: Turn a raw git diff into a clean conventional commit — subject under 50 characters, honest body, no "various fixes and improvements" ever again.
---

Commit history is documentation you write once and read for years, and
"fixed stuff" is its most common vandalism. This prompt turns a pasted
diff into a conventional-commits message that says what changed and —
the part everyone skips — *why*.

```
Write a git commit message for the diff below. Rules:

- Format: Conventional Commits — type(scope): subject
  Types: feat, fix, refactor, perf, docs, test, chore, style
- Subject: imperative mood, lowercase, no trailing period, max 50 chars
- Body (only if the change isn't self-explanatory): wrap at 72 chars,
  explain WHY the change was made, not a play-by-play of the diff.
  Mention behavior changes, breaking changes, and anything a reviewer
  would be surprised by.
- If the diff contains UNRELATED changes, do not force one message —
  tell me it should be split, and propose the split with a message
  for each part.
- No emoji, no "this commit", no restating filenames the diff shows.

Diff:
[PASTE OUTPUT OF: git diff --staged]
```

## How to use it

- Stage what you intend to commit, then paste `git diff --staged` — staging first is what lets the unrelated-changes rule catch a mixed commit before it happens.
- For large diffs, paste `git diff --staged --stat` plus the interesting hunks; the stat gives the model the shape, the hunks give it the story.
- Keep the *why* honest: if the model invents a rationale, replace it. It can see what changed but only you know the reason — the prompt's body rule is there to force that conversation.

## Variations

- Append "Output 3 candidate subjects, then the full message using the best one" when naming feels hard — subjects are cheap to generate and easy to judge.
- Append "This repo uses no scopes" or your scope list (`api`, `ui`, `engine`, ...) to match house style.
- For changelog day: "Given these last 20 commit subjects, group them into Added / Changed / Fixed for a CHANGELOG entry" — the clean history this prompt produces is exactly what makes that trivial.

The unrelated-changes rule is the quiet star: it turns the model into a
commit-hygiene reviewer, and split commits are the difference between a
`git bisect` that takes minutes and one that takes an afternoon. For the
debugging session that usually *precedes* the commit, see the
[Root-Cause Bug Hunter Prompt](item.php?type=prompts&slug=bug-hunter-prompt).
