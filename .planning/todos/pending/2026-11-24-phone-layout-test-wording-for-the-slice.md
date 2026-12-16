---
created: 2026-11-24
title: Reword the phone-layout test so the next public slice can carry it
area: tests
gate: publish
source: public slice 2e0337a920c5 (hub 277215ae), word scan; report /home/dev/orch/cards/public-slice-1124-REPORT.md
---

Slice `2e0337a920c5` left out `tests/a11y/phone-layout.spec.ts` and its 3-line registration hunk in `tests/a11y/playwright.config.ts` (from `ab23bc10`, "Keep the footer links clear of the chat bar on phones"). The footer CSS itself is in the slice. The mirror suite (PHPUnit only) does not run this Playwright spec, so nothing else changed.

Two lines tripped the word scan:

- `tests/a11y/phone-layout.spec.ts:20`: `// own persona. Needs the lane site's web3 fixtures and seeds`
- `tests/a11y/phone-layout.spec.ts:39-41`: `RESULTS_DIR` is `join(import.meta.dirname, '..', '..', '.planning', 'phases', '22.1-localnodes-brand-design-system', 'a11y', '22.1-phone')`, which is a planning path with a phase id. It is also the old `.planning/phases/` layout, not `.planning/workstreams/v4/phases/`.

## Proposed hub wording

Line 20:

```ts
// own persona. Needs a test site with the web3 fixtures and seeds
```

Lines 39-41:

```ts
const RESULTS_DIR =
  process.env.LN_A11Y_RESULTS_DIR ?? join(import.meta.dirname, 'test-results', 'phone-layout');
```

If the results should still land in the planning folder locally, set `LN_A11Y_RESULTS_DIR` when you run the spec. Add `tests/a11y/test-results/` to `.gitignore` if it is not covered already.

Keep the `playwright.config.ts` hunk as it is. It has no flagged words (`STEWARD_SPECS.push('phone-layout.spec.ts');` with its two-line comment).

## Done when

- The two lines are changed on hub main.
- `npx playwright test phone-layout.spec.ts` still runs (steward project).
- The next slice is built without leaving out either file: `slice-build.sh` needs no change, because the leave-out was a one-off re-cut in `/tmp/rvexp`.
