---
created: 2026-11-09
title: One results-dir env var for every a11y results folder
area: testing
source: orchestrator answer to the 22.2 wave 7 report (22.2-ORCH-INBOX.md)
---

## Problem

The Playwright a11y config (`tests/a11y/playwright.config.ts` and its helpers) writes its results into tracked phase folders by default. A full run rewrites about 21 files under `.planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/`. `LN_A11Y_RESULTS_DIR` redirects only Phase 22's folder. So any lane that runs the suite (22.2-07, 22.2-16, and soon 22.2-14) dirties Phase 23's tracked files, and has to restore them with `git checkout -- .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/`.

## Fix

Make the config and helpers honour one results-dir env var (e.g. `LN_A11Y_RESULTS_DIR`) for every phase folder they write to. When it is set, nothing is written under `.planning/workstreams/v4/phases/`. Add a check that a run with the var set leaves `git status` clean.

## Priority

Not urgent. Until then, restore the Phase 23 folder after each run.
