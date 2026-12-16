---
created: 2026-11-11
title: public repos carry planning references in comments; one comment-only scrub before launch
area: public-repos
grade: LAUNCH (launch gate, orchestrator ruling 2026-11-11)
---

Our public trees carry internal planning references in code comments: plan and phase ids ("25-27", "22.1-07", "Phase 25"), threat-model and ask ids ("TM-143", "TA-5", "D-02"), and words like "the lane's site". A reader outside the project cannot follow them, and they make the code read like internal notes.

Counts on 2026-11-11:
- GitHub `os-knowledge-garden` main (d98caf1e): planning-style ids in 413 files.
- The Phase 25 pull-request tree adds about 85 more lines in 31 files (lock file left out), for example the header of `.github/workflows/governance-judge.yml` and `tests/e2e-live/README.md`.
- The four drupal.org modules: about 540 comment lines; a comment-only patch per module is being prepared (`.planning/research/plain-comments/`).

Already handled, not part of this todo: comments that named a person (three "card" comments in the footer block, its template and `ln-overrides.css`) and the five cross-phase ids on the Phase 25 tree's added lines were reworded at the source before that pull request.

Ruling: this does not block the Phase 25 pull request or a pilot. None of these lines names a person or holds a secret (scanned 2026-11-11). Do it once, before launch, when no build lane has a long-lived branch open, because it touches hundreds of files and would conflict with every open branch.

To do:
1. One comment-only change on hub main: replace each id with the reason in plain words, or drop the reference where the sentence stands without it. No code, string or config value changes.
2. Proof it is comment-only: PHP `php -w` output identical before and after; YAML parsed data identical; JS, TS, CSS and Twig identical once comments are stripped; shell scripts `bash -n` plus identical non-comment lines.
3. Add a check to the public-sync recipe that fails when an added line matches the id patterns, so new ones stop arriving.
4. Sync to GitHub in the usual code-only pull request.

A Codex lane can write the patch; a Claude lane applies it and runs the suites.

## 2026-11-11: first attempt at the four drupal.org modules not accepted (orchestrator)

A Codex lane wrote comment-only patches for safe_smart_accounts, group_treasury, safe_governance and gas_sponsor (3,068 added lines, 387 files). They are not applied and not on the hub. The draft stays in that lane's checkout at `.planning/research/plain-comments/` and goes stale as the modules change.

What held: the code proof. `php -w` output is identical for all 309 PHP files, JS and CSS are identical once comments are stripped, no planning id is left on an added line, and no changed line is anything but a comment.

Why it is not accepted (an independent read of 60 random hunks, then counts over the whole patches):
- **Docblock indent lost.** 860 continuation lines of the form ` *   text` (under `@param`, `@return` and list items) were flattened to ` * text`, on lines that carried no planning reference at all. This breaks Drupal's docblock standard across all four modules.
- **Lines joined or openers merged.** 146 added comment lines run past 80 characters, and 23 docblocks now open with `/** Text` on one line.
- **Meaning changed in places.** 5 of the 60 sampled hunks lost or changed a reason (for example a past bug now reads as current behaviour, and a test's claim "exactly the propose form's fields" became a plain description).
- **One screen name replaced two ways.** "V1" (the group's Votes tab) became "voting page" in places, which in safe_governance means the external voting page.

It went two rounds; there is no third. This is a launch-gate item and no pilot waits on it.

Method for the next attempt (do it per module, by the lane that owns the module, just before that module's next pre-release):
1. Change only lines that carry a planning reference. Every other line stays byte-identical, leading spaces included.
2. Do not join or split lines. If a sentence must be rewrapped, rewrap only the comment paragraph that held the reference, at 80 characters, keeping its indent.
3. Before starting, write a short glossary for the private screen and decision labels (V1 to V5, UX-01 and so on) so each is replaced one way.
4. Checks that must pass, in addition to the code proof above: `vendor/bin/phpcs --standard=Drupal,DrupalPractice` reports no violation that the same command does not report before the patch; every removed line either matches the planning-reference pattern or is in the same comment paragraph as a line that does; the module's full suites.
5. One independent read of a random sample of the changed sentences for meaning, by a different model family from the writer.
