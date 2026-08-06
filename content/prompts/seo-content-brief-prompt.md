---
title: SEO Content Brief Prompt
date: 2026-08-04
tags: [prompts, ai, seo, writing]
excerpt: Generate a complete content brief for a target keyword — search intent, outline, questions to answer, internal links — so the article you write is aimed before you draft a word.
---

The articles that rank are aimed before they're written: they match what
searchers actually want, cover the questions competitors answer, and slot
into the site's internal link structure. This prompt produces that aim —
a brief you (or your
[tutorial-writer prompt](item.php?type=prompts&slug=tutorial-writer-prompt))
then execute.

```
Create an SEO content brief for an article targeting:

Primary keyword: [KEYWORD]
My site's topic and audience: [ONE SENTENCE — e.g. "developer tools
and tutorials for web and game developers"]
Existing related pages on my site: [LIST URLS OR TITLES]

The brief must contain:

1. SEARCH INTENT — What is the searcher actually trying to do
   (learn / solve-right-now / compare / find-a-tool)? What content
   FORMAT matches that intent (tutorial, reference, tool page,
   opinion)? If the keyword mixes intents, say which to serve.
2. TITLE + META — 3 title options under 60 chars containing the
   keyword naturally, and a meta description under 155 chars written
   to earn the click, not stuff keywords.
3. OUTLINE — H2/H3 structure covering the topic fully. For each
   section: one line on what it must establish. Flag which section
   should appear above the fold.
4. QUESTIONS — 5-8 real questions searchers ask around this keyword
   (the kind that surface in People Also Ask), marked as "answer in
   body" or "worth its own future article".
5. SECONDARY KEYWORDS — related terms and phrasings to use naturally;
   note any where a separate page would compete with this one.
6. INTERNAL LINKS — from my existing pages list: which should link TO
   this article, which this article should link to, with suggested
   anchor text.
7. DIFFERENTIATION — the honest question: what would make this the
   best page on the internet for this query? One concrete answer
   (original data, a working tool, real benchmarks, better examples).

Do not write the article. Flag any section where you're uncertain
about current search behavior rather than inventing statistics.
```

## How to use it

- **The existing-pages list is the secret ingredient.** Internal linking is the most neglected free ranking factor, and it's the one part of SEO where the model has perfect information — because you gave it.
- **Take section 7 seriously.** If the honest answer is "nothing would differentiate this", write a different article. A brief that talks you *out* of a commodity post has paid for itself.
- **Don't invent authority.** The prompt forbids invented statistics; extend the same discipline to the draft. Search engines increasingly reward pages that demonstrate real experience — working tools, real screenshots, code you actually ran.

## Why it works

Most content fails at aim, not prose: right topic, wrong format for the
intent, or a page that competes with its own siblings. Sections 1, 5 and
6 catch those three failures respectively before a word is drafted. The
format mirrors how content agencies brief writers — the model is simply
good at filling a well-structured brief, and bad at inventing strategy
mid-draft.

This site's own pattern — every [utility](listing.php?type=utilities)
paired with a [tutorial](listing.php?type=tutorials) that explains the
concept — came from exactly this exercise: the differentiation answer for
tool keywords is almost always "a working tool on the page".
