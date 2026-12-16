# 19-12 progress: Task 1 done, stopped at Task 2 (blocking-human)

Recorded 2026-11-05. This is a progress note, not the plan SUMMARY: 19-12-SUMMARY.md is written after Task 3.

## Task 1: THREAT-MODEL.md reconciled with the as-built code, tests and releases

Commit: see the fresh3 commit "docs(19): reconcile threat model with as-built code and release (SEC-01)".

### Evidence runs (2026-11-05)

- siwe_login full suite, clone 1.0.x `ce007ff` (`1.0.0-beta6` source plus a CHANGELOG commit), in DDEV: `Tests: 241, Assertions: 1345, Skipped: 1`, exit 0, 12:51 (the skip is `EnsResolverTest`'s real-web3p case)
- siwe_login_waap tests, clone `waap-connector` `6e6b6b3`, in DDEV: `OK (34 tests, 334 assertions)`, exit 0, 2:22 (ImportMapTest, ConnectorAttachmentTest, ConnectorLibraryTest, LogoutCookieTest, WaapSignatureFixtureTest). That is 33 at `6bcd841` plus the `6e6b6b3` wording test. The clone was switched to `waap-connector` for this run only, then returned to 1.0.x, with `ddev mutagen sync` after each switch and `ddev drush cr` after the return.
- Cited test classes: all 24 backticked names exist (git grep on 1.0.x `tests/` or waap-connector `modules/siwe_login_waap/tests`). Each has a recorded pass in a phase 19 SUMMARY or 19-FOLLOWUPS.md.
- Cited clone SHAs `22d8e9a`, `e89dd9b`, `80ff00d`, `1a8ce35`, `73f0490`, `d1b06d7` are all ancestors of `460f5b8` (beta5).

### Changed rows and sections

| Where | Change |
|---|---|
| Scope: Date, Components, Sources, Evidence status | Names beta5 (`26e6539` -> `460f5b8`) and beta6 (`5825b3a` -> `0b19b67`), waap-connector `6e6b6b3`, the new sources, and the 2026-11-05 re-runs. The "pending 19-NN" convention is gone |
| TM-15 | Evidence: Tom deleted the stray `1.0.0` tag and created the beta5 release node; ls-remote shows no `1.0.0` |
| TM-16 | Beta5 cut after 19-10 ("Validator fixes on 1.0.x: none"). Residual stated: no fixture re-run on the tagged source; waap-connector sits on `9a53d51`; the verification path is identical `9a53d51` -> `0b19b67`; the installed-package check was not written |
| TM-46 | Adds `WaapSignatureFixtureTest` (6 tests, 82 assertions, 19-10) |
| TM-48 | "Shipping config: pending 19-09" and "Drupal-page SRI: pending 19-10" replaced: shipped `sdk_integrity` + `local_modules`, `ImportMapTest` 18/58, Drupal-page SRI enforced (6 of 6) |
| TM-50 | "pending 19-09" replaced with the built attachment (view-stage `html_head`, `#create_placeholder` FALSE, `#pre_render`) and `ConnectorAttachmentTest` 6/150; `LogoutCookieTest` page-cache check |
| TM-52 | Recovery wording tied to exactly `RecoveryPathTest`'s two recorded facts; the "separately configured credential" path is marked untested |
| TM-53 | "pending 19-09" replaced: option 2 (AppKit spike), pinned WalletConnect stub, Browser Wallet through `window.waap`, `show_siwe_wallet_button` FALSE |
| TM-54 | Neither beta5 nor beta6 contains `modules/siwe_login_waap/`; waap-connector was never pushed |
| TM-55 | Moved to `## As-built addendum` (its old position broke the increasing-ID invariant); released in beta5 and beta6 |
| TM-56 | Moved to the addendum. Disposition `mitigate later` -> `mitigate`: fixed on waap-connector `6bcd841` + `6e6b6b3`, `LogoutCookieTest`, Brave re-check PASS twice. The fix is unreleased, as is the connector |
| TM-57 | New addendum row, accept candidate, PENDING |
| Accepted risks | TM-57 listed as PENDING |
| Open items | D-21 stray tag closed. "Evidence still pending" replaced. Added: the waap evidence on the released source, the fresh3 pin (beta5 vs beta6), DEPS-02 dependency-present coverage (quoting the `Dependency-present uncovered:` line), the D-16 public link. TM-56 now holds only the deferred Brave-with-extensions check |

### PENDING rows for Task 2

| ID | Threat | Severity | Proposed |
|---|---|---|---|
| TM-57 | A Drupal session that ends without logout (expiry, cleared Drupal cookie) never runs `hook_user_logout()`, so the TM-56 cookie isn't set and the WaaP session stays alive; the next Sign in on that browser goes to a signing request as the previous WaaP identity | low | Accept: the next person must still click Sign, and an un-logged-out Drupal session is the bigger exposure on a shared computer. Alternative: mitigate later, by ending the WaaP session on every anonymous login-page load whenever the SDK marker is set (costs returning members a fresh WaaP sign-in each time) |

### Verify blocks (plan Task 1)

All three pass (run after the edit):

```
## verify 1
7
2
1
rc=0
## verify 2
rc=0
## verify 3
citations=24
rc=0
```

Verify 1 counts: `1.0.0-beta5` 7, `ConnectorAttachmentTest` 2, `OnboardingStageTest` 1. Verify 3: 24 backticked test citations, all found.

## For Task 3

- The plan has Tom push fresh3 `main`. Local main is about 320 commits ahead of and 61 behind origin/main (2026-11-05), so a direct push won't work. Task 3 most likely needs a PR from a branch that carries THREAT-MODEL.md (and whatever else Tom wants) onto origin/main. Nothing was pushed here.
- The D-16 check then compares `https://raw.githubusercontent.com/LocalNodes/os-knowledge-garden/main/.planning/THREAT-MODEL.md` with the committed file, and requires 0 PENDING first.
