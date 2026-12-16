1. **HIGH — A later repaint can pass with the wrong colour measured.** At `8205f720`, `stylesheet_pairs.mjs:804` exempts every occurrence of the matching selector, while line 841 accepts any earlier qualifying declaration. Declarations without a recognized token reference produce no pair.

   Append this to `ln-app-look.css`:

   ```css
   .socialblue--sky .search-take-over :focus-visible {
     outline-color: #09090b !important;
   }
   ```

   The later declaration wins in the browser. Its colour equals the navbar background: **1:1**. Reproduced gate result: **exit 0**, still reporting the original ring at **12.28:1**. All 32 existing stylesheet test callbacks also pass.

   A later media-query rule using `var(--ln-color-text-strong, #18181b)` likewise passes: `rolesIn()` misses references with fallbacks. The painted colour would have only **1.12:1** contrast.

   **Proposed patch:** Validate the named exception’s colour-setting declarations as a whole. Fail stale on additional or unsupported `outline`/`outline-color` declarations for that selector, including conditional occurrences. Add regressions requiring gate exit 1 for these repaints. This needs no specificity ranking.

2. **LOW — The exception cites the wrong browser test.** Its `why` names `app-look.spec.ts`, which contains no search take-over check. The relevant painted-ring assertion is in `tests/a11y/search-pill.spec.ts:159–175`.

   **Proposed patch:** Correct the citation.

The six requested checks:

- **Revert:** Complete. The exact requested diff is empty, with exit 0. No ranking implementation, imports, exports, or callers remain; remaining specificity comments describe CSS behavior.
- **Match scope:** Matching uses the exact stylesheet key and a whitespace-normalized selector member. It therefore accepts equivalent whitespace, membership in selector lists, and repeated occurrences inside media queries. Media ancestry is discarded. Other selector-list members receive no exception; near misses and other stylesheet keys do not match.
- **Staleness:** It really fails the gate. `sheets.stale` increments `stalePartner`; that contributes to `bad`; `check_contrast.mjs` sets `process.exitCode = 1`. Removing the real declaration’s `!important` reproduced exit 1.
- **Contrast measurement:** The current exception is measured normally: `focus-on-dark` **#ffc142** against `targets.socialblue.navbar-bg` **#09090b**, **12.277:1**, threshold **3:1**. It is not excluded. A later recognized failing token colour also correctly fails.
- **Tests:** The 32 stylesheet test callbacks pass using commit sources and an in-memory filesystem. Disabling the exception makes three tests fail. The new repository test reads real stylesheets, but does not assert the background or threshold, and misses the repaint above.
- **Real CSS:** `html/modules/custom/localnodes_platform/css/ln-app-look.css:413–415` has the exact selector and claimed important token colour, inside `@media (min-width: 900px)`.

I changed no files. I did not run a live browser, Playwright, or the ordinary test runner that writes temporary fixtures; browser outcomes above follow from the supplied CSS cascade.

Open HIGH findings: 1
VERDICT: HOLD