---
phase: 21-real-safe-reads-balances
plan: 14
subsystem: localnodes_web3
status: complete
tags: [design-tokens, css, library-alter, d-04, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-10: safe_smart_accounts/components library and the SafeUi markup (.safe-test-network-banner, .safe-inline-alert, .safe-receipt-panel with .alert-{variant}, code.safe-short-id__value, code.safe-full-id); 21-07: localnodes_web3 Kernel test pattern on SafeKernelTestBase; 22.1: localnodes_platform/tokens (ln-tokens.css)"
provides:
  - "Library localnodes_web3/treasury: css/treasury.css (theme group), depends on localnodes_platform/tokens"
  - "localnodes_web3.module with localnodes_web3_library_info_alter(): adds localnodes_web3/treasury to safe_smart_accounts/components dependencies"
  - "Kernel TreasuryStylesTest (4 tests)"
affects: [21-15, 21-16, 21-17, 21-20, 21-21, 21-22, 21-24, 21-28]

actuals:
  tokens: 2539       # chars/4 over git diff 2c83151..449eb06 -- html/ (10156 chars); RED evidence files excluded
  tasks: 2
  commits: 2         # MEASURED: git rev-list --count 2c83151..HEAD = 2, before the SUMMARY commit
plan_head_before: 2c83151eb1ca6d3bf2e8b562929223f7559b0b4a
plan_head_after: 449eb06e392f33423428e05c26fd34b910937d29

tech-stack:
  added: []
  patterns:
    - "Distribution styling for a generic drupal.org module: a library in the distribution module, attached with hook_library_info_alter() as a dependency of the generic module's own library, so the generic module never names it"
    - "Module CSS lands in CSS_AGGREGATE_DEFAULT, before the theme: override rules are made at least one class more specific than the theme rule instead of moving the file with hook_css_alter()"
    - "A Kernel test can enableModules() localnodes_web3 on top of SafeKernelTestBase: enableModules() loads the .module without checking .info.yml dependencies, so no Open Social boot is needed when nothing installs its config"

key-files:
  created:
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.module
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.libraries.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/css/treasury.css
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/TreasuryStylesTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-14-task1-red.{json,xml} + -console.txt
  modified: []

key-decisions:
  - "Selectors carry two classes (.alert.safe-test-network-banner, .alert-warning.safe-receipt-panel, ...) or element plus class (code.safe-short-id__value) so they beat socialbase's one-class .alert, ln-tokens' .alert-* and socialblue's code rule even though core loads module CSS before the theme; no hook_css_alter() needed"
  - "The 4px status rule also goes on .safe-inline-alert (warning, success, danger), because 21-UI-SPEC Spacing lists inline alerts with the banner and panel and the approval panel is an inline alert variant. Info alerts get no 4px rule, since that would be a teal left rule, which 22-UI-SPEC Part 1 reserves for the AI overview and the Source box"
  - "Short ID and full ID text are neutral (var(--ln-color-text), background: none, padding 0) instead of socialblue's pink code chip. 'Every value is a var(--ln-…) token' is read as every colour value: background: none and padding: 0 are keyword/length resets, not colours"
  - "localnodes_platform/tokens is declared as the library's dependency, so the --ln-* properties load wherever the treasury styles do"

patterns-established:
  - "LocalNodes-only visuals for safe_smart_accounts / group_treasury components go in localnodes_web3/treasury (css/treasury.css), --ln-* tokens only"

requirements-completed: []   # CHAIN-03 is not finished by this plan alone; requirements.mark-complete not run (orchestrator rule 3)

coverage:
  - id: D1
    description: "With localnodes_web3 enabled, library.discovery getLibraryByName('safe_smart_accounts','components') lists localnodes_web3/treasury and keeps core/drupal, core/once, core/drupal.announce"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/TreasuryStylesTest.php#testLocalnodesWeb3AttachesTreasuryToComponents"
        status: pass
    human_judgment: false
  - id: D2
    description: "Without localnodes_web3 the dependency is absent"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/TreasuryStylesTest.php#testNoTreasuryDependencyWithoutLocalnodesWeb3"
        status: pass
    human_judgment: false
  - id: D3
    description: "localnodes_web3/treasury defines exactly css/treasury.css and depends on localnodes_platform/tokens"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/TreasuryStylesTest.php#testTreasuryLibraryDefinition"
        status: pass
    human_judgment: false
  - id: D4
    description: "treasury.css has no hex, rgb/hsl/color-mix or colour name; every var() is an --ln-* token defined in ln-tokens.css; contains var(--ln-color-warning-text)"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/TreasuryStylesTest.php#testTreasuryCssUsesOnlyExistingTokens"
        status: pass
      - kind: shell
        ref: "! grep -nE \"#[0-9a-fA-F]{3,8}\\b|rgb\\(|hsl\\(\" css/treasury.css && node scripts/check_token_parity.mjs -> RESULT: PASS (20 OK)"
        status: pass
    human_judgment: false
  - id: D5
    description: "No generic-module asset references LocalNodes or --ln-* (D-04, T-21-36)"
    requirement: CHAIN-03
    verification:
      - kind: shell
        ref: "! grep -rnE \"localnodes|--ln-\" repos/safe_smart_accounts/{css,templates,js} repos/group_treasury/{css,templates,js} -> no output, exit 0"
        status: pass
    human_judgment: false
  - id: D6
    description: "Live dev site after drush cr (GET only, uid 13 drush uli session): treasury.css is in the page's CSS aggregate; the banner computes to a 4px solid rgb(138, 90, 0) left border, 16px 24px padding, rgb(255, 251, 235) fill; the Account details full ID computes to rgb(52, 52, 52) on a transparent background, 14px monospace"
    requirement: CHAIN-03
    verification:
      - kind: manual
        ref: "agent-browser getComputedStyle on https://fresh3.ddev.site/group/5/treasury"
        status: pass
    human_judgment: false

metrics:
  duration: "about 25 min"
  completed: 2026-11-06
---

# Phase 21 Plan 14: LocalNodes treasury styles Summary

**The `localnodes_web3/treasury` library holds the LocalNodes-only look for the Phase 21 components, using `--ln-*` tokens only. That covers the Test network banner's warning rule and 16/24 padding, the status-coloured 4px left rule on inline alerts and receipt/approval panels (never teal), and neutral Short ID text. `localnodes_web3_library_info_alter()` attaches the library to `safe_smart_accounts/components`, so the drupal.org modules never name it.**

## Performance

- **Started:** 2026-11-06T11:48:42Z (plan ledger written)
- **Completed:** 2026-11-06T11:53:33Z for the code; checks, the live look and this summary followed
- **Tasks:** 2 (Task 2 needed no fix, so it has no commit)
- **Files created:** 4 code files, plus 3 RED evidence files

## Accomplishments

- **Library and hook.** `localnodes_web3.libraries.yml` defines `treasury` (`css/treasury.css` in the theme group, dependency `localnodes_platform/tokens`). The new `localnodes_web3.module` implements `localnodes_web3_library_info_alter()`. When `$extension === 'safe_smart_accounts'` and `components` exists, the hook appends `localnodes_web3/treasury` to that library's dependencies, at most once.
- **treasury.css:**
  - Banner: `.alert.safe-test-network-banner` gets `padding: var(--ln-space-md) var(--ln-space-lg)`, `background-color: var(--ln-color-warning-bg)` and `border-left: 4px solid var(--ln-color-warning-text)`.
  - Status rules on `.safe-inline-alert` and `.safe-receipt-panel`: warning uses `--ln-color-warning-text`, success `--ln-color-success`, danger `--ln-color-danger`.
  - IDs: `code.safe-short-id__value` and `code.safe-full-id` get `color: var(--ln-color-text)`, `background: none` and `padding: 0`.
- **Test.** `TreasuryStylesTest` (Kernel, on `SafeKernelTestBase`, 4 tests) covers:
  - The dependency is absent without localnodes_web3 and present with it.
  - The library definition is right.
  - treasury.css uses only existing `--ln-*` tokens and no raw colour. The test's regexes were copied verbatim into `ddev exec php -r` and each fired on a sample: a hex, `rgb()`, a colour name and an undefined `--ln-nope`. This was not a PHPUnit run against a mutated treasury.css.

## Task Commits

fresh3 (local `main`). repos/safe_smart_accounts and repos/group_treasury were not touched.

1. **Task 1 RED:** `72d55c7` test(21-14): LocalNodes treasury styles attach (21-14)
2. **Task 1 GREEN:** `449eb06` feat(21-14): LocalNodes visuals for the group fund components (D-04, 21-14)
3. **Task 2:** no commit. Every check passed on the GREEN tree, so there was nothing to fix.

## TDD Gate Compliance

The RED run was recorded with `--log-junit`. Its record in `tdd-red/21-14-task1-red.json` returned `RED_EVIDENCE_OK` (`target_test_failed`) from `gsd-tools check tdd-red-evidence` before any production file was written.

| Task | RED target | What failed | Semantic assessment |
|------|-----------|-------------|---------------------|
| 1 | `TreasuryStylesTest#testLocalnodesWeb3AttachesTreasuryToComponents` | 3 of 4, all failures, 0 errors (`Tests: 4, Assertions: 31, Failures: 3`). The target failed with "Failed asserting that an array contains 'localnodes_web3/treasury'". The library check failed with "false is of type array" and the CSS check with "file …/css/treasury.css exists" | setUp booted siwe_login and safe_smart_accounts. `enableModules(['localnodes_web3'])` loaded the module without errors. Every failure names a GREEN artifact that didn't exist yet. The disabled-module case passed, which pins the generic library as it ships |

**Tracer gate (Task 1):** the task has no `gate` attribute, auto mode is off and human_verify_mode is end-of-phase. The verify is automated only, and it ran green after GREEN (`OK (4 tests, 55 assertions)`), so execution continued without a checkpoint.

## Verification

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh …/localnodes_web3/tests/src/Kernel/TreasuryStylesTest.php` (Task 1 verify) | `OK (4 tests, 55 assertions)`, exit 0 |
| `bash scripts/run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3/tests` (touched suite, final) | `OK (14 tests, 151 assertions)` |
| `! grep -nE "#[0-9a-fA-F]{3,8}\b\|rgb\(\|hsl\(" css/treasury.css && node scripts/check_token_parity.mjs` | no lines; `RESULT: PASS (20 OK)` |
| `! grep -rnE "localnodes\|--ln-" repos/safe_smart_accounts/{css,templates,js} repos/group_treasury/{css,templates,js}` | no output, exit 0 |
| `grep -c "localnodes_web3/treasury" localnodes_web3.module` | 3 (acceptance: ≥ 1) |
| `bash scripts/ci/check-web3-gates.sh` | `clean (html/modules/custom)` |
| phpcs Drupal,DrupalPractice on the 4 files | no findings |
| Live: `ddev drush cr`, then the CSS aggregates on /group/5/treasury | treasury rules are in the module-group aggregate, which loads before socialblue and ln-tokens; specificity still wins (computed styles below) |

## What /group/5/treasury looks like now

I fetched it with GET only, through a `drush uli` session for uid 13 (the 21-12 precedent), after `ddev drush cr`. It returned 200. This plan made three visible changes:

- **Test network banner** (top of the content column, under the group tabs): a pale amber fill, rgb(255, 251, 235). It has a thick 4px dark amber rule down the left edge, rgb(138, 90, 0), and the same dark amber as a 1px border on the other sides. Padding is 16px top and bottom and 24px at the sides. It shows the warning icon and "**Test network:** no real money moves here." in body text colour.
- **Account details full ID** (inside the collapsed Account details block of the group fund card): plain dark grey monospace at 14px, rgb(52, 52, 52), with no chip background. Before this plan it would have been pink on a pink chip, per socialblue's `code` rule in base.css. That is inferred, not observed: the anonymous pre-change GET got a 302.
- **Nothing else changed.** The other content is as 21-12 left it:
  - The "Group fund" heading and its sentence.
  - The Balances table: Ether, then USDC.
  - "Updated just now".
  - "Who approves payments", with "Needs 1 of 1 organizers to approve a payment." and "proofoftom2 (you)".
  - The public record link, "See the public record on Blockscout".
- **The page has no receipt panels or inline alerts yet,** so their new left rules are covered by the Kernel and CSS checks only, not confirmed visually.
- **The old "Payments and changes" list is still the legacy markup.** "TX #2 (Nonce: 0)" still shows its recipient as a pink `code`. That markup has no `safe-short-id` class, so this plan doesn't touch it. 21-21 replaces that list.

## Deviations from Plan

1. **[Plan vs code] Panel class names.** The plan's interface note guessed `.safe-receipt-panel--attention|--success|--danger`. The 21-10 template actually prints `alert alert-{warning|success} safe-receipt-panel`, so the rules key on `.alert-{variant}.safe-receipt-panel`. A danger rule is included because 21-UI-SPEC names danger on failure, though `receiptPanel()` currently emits only warning and success. The must_have holds: a status colour, never teal.
2. **[Small addition, spec-driven] Inline alerts get the same 4px status rule.** 21-UI-SPEC Spacing ("4px left rule on inline alerts, the Test network banner and the receipt panel") and 22 Part 4 ("Inline alert: card with a 4px left rule in the status colour") both call for it, and the approval panel is an inline alert variant. Info alerts are left alone (no teal left rule).
3. **[Orchestrator handoff from 21-10] Neutral Short ID.** `code.safe-short-id__value` and `code.safe-full-id` are retokened to `--ln-color-text` with no background or padding. This sits inside the plan's LocalNodes styling scope (treasury.css), so it is done here, not deferred. `background: none` and `padding: 0` are keyword and length resets, not colour values, so "every value is a var(--ln-…) token" holds for every colour in the file.
4. **[Test addition] More than the two planned behaviours.** TreasuryStylesTest also checks the library definition (css file, token dependency) and the no-new-colour rule. Without those, a malformed libraries.yml would pass the dependency assertion and still break pages, and must_have 3 would rest on a grep alone.
5. **[Specificity instead of css_alter] Load order.** Core puts module CSS before the theme's, which is why ln-tokens.css needs `localnodes_platform_css_alter()`. treasury.css uses higher-specificity selectors instead, and the live computed styles confirm they win. No css_alter was added.

No must_have was weakened.

## Steps skipped under the orchestrator's rule 3

- Every `state.*` verb: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision) and `state.record-session`. STATE.md was not touched.
- `requirements.mark-complete CHAIN-03` was not run.
- `roadmap update-plan-progress 21` **was run**, because ROADMAP.md had no other uncommitted hunk. It checked 21-14 under Wave 9 and moved the Phase 21 row from `14/46` to `15/46`. Those two lines are the whole ROADMAP diff in the docs commit.

## Process notes

- The slot check ran before each of the 3 PHPUnit calls (RED, GREEN, final suite). At most one ran from this session at a time.
- The live site saw only `ddev drush cr`, three `drush uli` one-time links for uid 13 and page views. Two links were used (as in 21-12); one was generated but never used, and it stays valid until it expires. Page views were a curl GET and one JS-enabled headless agent-browser load. The agent-browser load ran the page's own JS (BigPipe fill, DeepChat widget) to read computed styles and take a screenshot. There was no module, config or entity change.
- Host PHP is broken (Homebrew php@8.3 can't load libaspell), so the regex mutation check ran with `ddev exec php -r`, which is read-only.

## Threat surface

No new route, permission, schema, network call or JS. The plan adds static CSS from a LocalNodes module and a library alter hook. T-21-36 is mitigated: the grep gate over the generic modules' css/templates/js is clean, and the library is attached only from localnodes_web3.

## Known Stubs

None.

## Self-Check: PASSED

- FOUND: localnodes_web3.module, localnodes_web3.libraries.yml, css/treasury.css, tests/src/Kernel/TreasuryStylesTest.php
- FOUND: tdd-red/21-14-task1-red.json, .xml, -console.txt
- FOUND in fresh3 main (merge-base --is-ancestor): 72d55c7, 449eb06
- repos/safe_smart_accounts and repos/group_treasury untouched (`git status --short` empty in both)
