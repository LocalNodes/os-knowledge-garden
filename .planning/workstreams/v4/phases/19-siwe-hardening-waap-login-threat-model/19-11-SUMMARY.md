---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 11
subsystem: auth
tags: [siwe, release, drupal-org, gitlab-ci, composer, tag, beta5, beta6, deps-02, d-03, d-04, d-18, d-21]
status: complete

requires:
  - phase: 19-08
    provides: "1.0.x pushed at 9a53d51; 19-RELEASE-GATE.md with the failed dependency-present CI (pipeline 1031542, ext-gmp)"
  - phase: 19-10
    provides: "WaaP UAT and WaapSignatureFixtureTest (6 tests) on waap-connector 7557ff2; 'Validator fixes on 1.0.x: none'"
provides:
  - "siwe_login 1.0.0-beta5 released on drupal.org: annotated tag 26e6539 -> 460f5b8, release node https://www.drupal.org/project/siwe_login/releases/1.0.0-beta5 (Tom), stray 1.0.0 tag deleted (Tom)"
  - "drupal.org CI green for the first time on this module (pipeline 1032009 on 460f5b8, phpunit 240 pass / 1 skip, PHP 8.3 BCMath, no GMP)"
  - "DEPS-02 upstream: web3p/web3.php moved from require to suggest in siwe_login (460f5b8); fresh3 dropped its web3p replace and patch"
  - "siwe_login 1.0.0-beta6 (out of plan, Tom's word): tag 5825b3a -> 0b19b67, phpstan clean, pipeline 1032106 green"
  - "fresh3 lock pins drupal/siwe_login 1.0.0-beta5: local main 122274f (lock-only), origin/main via PR #37 (merge 672645e)"
affects: [19-12, 22.2]

actuals:
  tokens: 9000
  tasks: 3
  commits: 70
  plan_commits_fresh3: 6
  clone_commits: 5
  note: "No 0c ledger was written for this plan (the orchestrator ran it inline). commits is measured as git rev-list --count a959ed7..HEAD, from 19-10's plan_head_after. This plan's fresh3 commits are 63aae8e, d71fd67, 122274f, 73cc2ea, plus the docs commit for this SUMMARY and the 19-RELEASE-GATE.md tag lines; the rest are concurrent Phase 19 follow-up, 20, 21, 22 and 22.1 commits on main. Clone commits on 1.0.x: 460f5b8, b970831, b18ca36, 0b19b67, ce007ff (ce007ff unpushed). tokens is chars/4 over this SUMMARY, the 19-RELEASE-GATE.md diff and the five clone commits (composer.lock churn excluded)"
plan_head_before: a959ed77c2734716bac30b9b7d3d58a56f26bcd5
plan_head_after: 3232b714af9755706dc99988ecd5c9dbf4d23a3d
clone_head_before: 261dc72
clone_head_after: ce007ff

tech-stack:
  added: []
  patterns:
    - "Module composer.json declares config.platform.ext-gmp: drupal.org's expand_composer_json.php deep-merges it into the CI root only, so CI resolves simplito/elliptic-php without GMP while sites are unaffected"
    - "Lock-only pin with composer update --no-install --no-plugins, so cweagans/composer-patches can't touch installed packages"

key-files:
  created:
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-11-SUMMARY.md
  modified:
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-RELEASE-GATE.md
    - composer.json
    - composer.lock
    - repos/siwe_login/composer.json
    - repos/siwe_login/CHANGELOG.md

key-decisions:
  - "Tom chose to fix drupal.org CI before tagging (choice A): web3p/web3.php to suggest, ext-gmp suggested, config.platform.ext-gmp for CI (460f5b8). The tag moved from 261dc72 to 460f5b8"
  - "beta5 tag pushed alone on Tom's word (he agreed to push the beta5 tag); Tom deleted the stray 1.0.0 tag and created the release node himself (D-21)"
  - "fresh3 drops the web3p/web3.php replace and the siwe-login-remove-web3php-dependency patch, against the plan's 'keep the replace': nothing requires web3p any more"
  - "beta6 cut after beta5 for the phpstan cleanup (D13-safe role save, guarded Web3 calls), on Tom's word (he agreed to push and tag beta6). fresh3 stays pinned to beta5 for now"
  - "phpstan triage on pipeline 1032009: no real bug; the other allowed-to-fail lint jobs are follow-up work, not a tag blocker"

requirements-completed: [SIWE-01, SIWE-02, SIWE-03, SIWE-04]

duration: "orchestrator-run, 2026-11-05 08:33Z (460f5b8) to 09:55Z (73cc2ea), plus this SUMMARY at 10:15Z; pushes and the release node waited on Tom"
completed: 2026-11-05
---

# Phase 19 Plan 11: siwe_login 1.0.0-beta5 release and fresh3 pin Summary

**siwe_login 1.0.0-beta5, the SIWE replay and origin-binding security release, is tagged and published on drupal.org (tag 26e6539 on 460f5b8, release node by Tom). The release also passes drupal.org CI for the first time: the tag commit moves web3p/web3.php to `suggest` and gets CI past the over-strict ext-gmp requirement, and phpunit ran 240 pass, 0 fail, 1 skip on PHP 8.3 without GMP. fresh3's lock pins beta5 on local main and, through PR #37, on origin/main. A follow-up beta6 (0b19b67) cleaned up phpstan. Several of the plan's gates were not run as written. The same-source WaaP gate, the installed-package fixture script and the installed-package suite are the main ones; they are listed in the next section.**

## Plan gates: what held and what didn't

| Plan must-have | Outcome | Evidence |
|---|---|---|
| beta5 is an annotated tag on a green 1.0.x commit | **Met.** Annotated `1.0.0-beta5` = 26e6539, peels to 460f5b8 | `git ls-remote --tags origin`: `refs/tags/1.0.0-beta5^{}` = 460f5b8; pipeline 1032009 phpunit 240 pass / 1 skip |
| Tagged module source equals the waap-connector source that WaapSignatureFixtureTest re-ran green on | **Not met.** waap-connector (6e6b6b3) sits on 9a53d51 and doesn't contain 460f5b8. The plan's pathspec diff between `1.0.0-beta5` and waap-connector covers 8 files, 170 lines: the TM-55 email lock, the `account_link` mail and composer.json. The fixture test was not re-run on the tagged source. | `git merge-base --is-ancestor 460f5b8 waap-connector` is false. The verification path is identical from 9a53d51 to 460f5b8 and to 0b19b67: `git diff 9a53d51 0b19b67 -- src/Siwe src/Controller/SiweAuthController.php src/Service/SiweAuthService.php src/Service/SiweMessageValidator.php src/Service/SiweNonceStore.php src/Service/ContractWalletDetector.php` is empty. So the captured WaaP signature goes through the same parser, verifier and validator code in beta5, but that is code identity, not a re-run |
| Only 1.0.x and the beta5 tag pushed, one at a time; nothing under modules/siwe_login_waap | **Met** for beta5. beta6 was pushed later the same way, on Tom's word, which goes beyond this plan | `git ls-tree -r 1.0.0-beta5` and `1.0.0-beta6`: 0 files under `modules/siwe_login_waap/`; waap-connector not on the remote |
| Stray 1.0.0 tag gone before the release node; Tom creates the node from beta5 | **Met** (Tom) | `git ls-remote --tags origin` has no `refs/tags/1.0.0`; https://www.drupal.org/project/siwe_login/releases/1.0.0-beta5 |
| composer.json requires `^1.0.0-beta5`; lock resolves beta5 from drupal.org; no path repo | **Partly met.** The lock resolves 1.0.0-beta5 from `ftp.drupal.org/files/projects/siwe_login-1.0.0-beta5.zip`, and composer.json has no path repository. The constraint is still `^1.0`, which resolves beta5 because the root sets minimum-stability dev with prefer-stable | `jq` on composer.json and composer.lock, local main and origin/main |
| Lock change confined to drupal/siwe_login and content-hash; web3p replace kept | **Not met, on purpose.** 122274f also drops the web3p replace (beta5 no longer requires web3p) and prunes 5 orphans that composer.json no longer required: deepseek-php/deepseek-php-client, drupal/ai_provider_deepseek, drupal/ai_provider_ollama, drupal/ai_provider_openai, symfony/polyfill-php85 (already gone on origin/main via PR #34). PR #37 also deleted `patches/siwe-login-remove-web3php-dependency.patch`. No whole-object jq comparison was recorded | 122274f commit message; PR #37 file list |
| Pinned tag contains every source change on 1.0.x | **Held at pin time, not now.** The 1.0.x reflog shows 1.0.x at 460f5b8 from 01:33 until the beta6 fast-forward at 02:42 (-07:00), and the pin 122274f is from 02:30, so the pinned tag equalled 1.0.x then. The gate command itself wasn't recorded. beta6 then moved 1.0.x on (phpstan cleanup, version metadata), so fresh3 pins one release behind | `git diff --stat 460f5b8 0b19b67` over the module source: 7 files |
| Installed-package script verifies the WaaP fixture against the installed beta5 | **Not done.** `19-waap-fixture-check.php` was never written. The pin was lock-only, so the dev site never installed the package: `html/modules/contrib/siwe_login` is still a symlink to the clone, and `vendor/composer/installed.json` still records 1.0.0-beta4 | `ls`, `readlink`, `jq` on installed.json |
| siwe_login group suite from the installed package | **Not done** (same reason). The CI phpunit job on 460f5b8 is the nearest equivalent: it runs the released source as installed by Composer | pipeline 1032009 |

## Accomplishments

- **CI fix before the tag (Tom's choice A).** Pipeline 1031542 (19-08) died in the composer job on ext-gmp. 460f5b8 moves `web3p/web3.php` to `suggest` (DEPS-02 upstream), suggests `ext-gmp` (elliptic-php falls back to BCMath), and declares `config.platform.ext-gmp: 8.3`. drupal.org's `expand_composer_json.php` deep-merges that into the CI root only. Pipeline 1032009 on 460f5b8 was green: composer, composer-lint and phpunit passed, 240 pass, 0 fail, 1 skip (EnsResolverTest `testRealWeb3PresentConstructsLazily`, web3p absent), 241 in all, the same as the local suite.
- **beta5 tag and release.** Annotated `1.0.0-beta5` (26e6539 -> 460f5b8) was pushed alone on Tom's word. Tom deleted the stray `1.0.0` tag (cc9de18, D-21) and created the release node: https://www.drupal.org/project/siwe_login/releases/1.0.0-beta5.
- **phpstan triage (pipeline 1032009, 14 errors).** No real bug. One deprecation (`trustData()->save()`, removed in Drupal 13), false positives for the optional Web3 classes and a docblock that parses as `@group`, plus style findings. Table in 19-RELEASE-GATE.md.
- **fresh3 pin.** Local main 122274f is a lock-only update (`--no-install --no-plugins`) to 1.0.0-beta5 that drops the web3p replace; `psr/http-message` stays 2.0. On origin, PR #37 (`chore/siwe-login-beta5`, merged 2026-11-05T09:37Z as 672645e) does the same and also deletes the web3p patch.
- **beta6 (out of plan).** b970831 (phpstan cleanup: D13-safe role save, guarded Web3, docblocks, assertCount), b18ca36 (beta5 changelog date), 0b19b67 (version metadata left to drupal.org packaging). Local full suite on 0b19b67: 241 tests, 1345 assertions, 1 skipped. Pushed 1.0.x `460f5b8..0b19b67`. Pipeline 1032106 was green, with phpstan now clean. Annotated `1.0.0-beta6` = 5825b3a -> 0b19b67, pushed alone on Tom's word. Allowed-to-fail jobs still failing: phpcs 40 errors and 7 warnings, cspell 140, eslint 126, stylelint 2.
- **CHANGELOG beta6 entry** is committed on local 1.0.x as ce007ff. It is not pushed; that waits for the orchestrator.

## Task Commits

| Task | Repo | Commit | Message |
|------|------|--------|---------|
| 1 (CI fix) | clone `1.0.x` | 460f5b8 | build: web3p/web3.php to suggest; ext-gmp suggested, declared for CI (DEPS-02) |
| 1 | fresh3 | 63aae8e | docs(19): drupal.org CI green on 1.0.x 460f5b8 (241 tests, BCMath) |
| 1 (tag) | clone | tag 26e6539 | 1.0.0-beta5 -> 460f5b8 (pushed alone) |
| 1 | fresh3 | d71fd67 | docs(19): beta5 tag pushed; phpstan triage (no bugs, one D13 deprecation) |
| 2 | drupal.org (Tom) | n/a | stray 1.0.0 tag deleted; release node 1.0.0-beta5 created |
| 3 | fresh3 local main | 122274f | chore(19-11): pin drupal/siwe_login 1.0.0-beta5, drop web3p replace |
| 3 | fresh3 origin (PR #37) | cf38c9d, merge 672645e | chore: pin drupal/siwe_login 1.0.0-beta5, drop web3p replace and patch |
| beta6 | clone `1.0.x` | b970831, b18ca36, 0b19b67 | phpstan cleanup; beta5 changelog date; version metadata |
| beta6 | clone | tag 5825b3a | 1.0.0-beta6 -> 0b19b67 (pushed alone) |
| beta6 | fresh3 | 73cc2ea | docs(19): beta6 pushed and tagged; CI green, lint counts |
| beta6 | clone `1.0.x` | ce007ff | docs: changelog entry for 1.0.0-beta6 (**unpushed**) |
| summary | fresh3 | 7da6b93 | docs(19-11): siwe_login beta5 release summary and tag gate record |

## Deviations from Plan

1. **[Tom's decision] CI was fixed before the tag, so the tagged commit changed.** The plan expected to tag the SHA 19-08 pushed, or one that passed the loop unchanged. CI could not run at all (ext-gmp), so 460f5b8, a module composer.json change, became the tag. It moves web3p to `suggest`, which delivers DEPS-02 upstream. That had been planned as later work.
2. **[Gap] The WaaP same-source gate and fixture re-run were skipped.** The plan's evidence loop (merge 1.0.x into waap-connector, re-run WaapSignatureFixtureTest, then tag) did not run. waap-connector still sits on 9a53d51. The 1.0.x changes since then are in the TM-55 email path, the link mail and composer.json, not in the verification path (see the gate table), so the risk is low. But the plan's T-19-40 / T-19-53 guarantee ("tagged source equals the WaaP-tested source") does not hold as written. 19-RELEASE-GATE.md now says so in its `WaaP fixture re-run:` line, which deliberately doesn't claim a green re-run.
3. **[Gap] Task 3 ran as a lock-only pin, not the specified install.** There is no `19-waap-fixture-check.php`, no installed-package group suite and no `drush cr` on an installed package. The dev site still runs the clone through the symlink. The constraint stayed `^1.0`, not `^1.0.0-beta5`. The lock was not confined to siwe_login: the replace was dropped and 5 orphans were pruned, both on purpose, and the PR also deleted the patch.
4. **[Incident] composer-patches deleted two packages during the first lock-only run.** The first run went without `--no-plugins`. cweagans/composer-patches removed drupal/redirect and drupal/search_api from disk, and the dev site answered 500 for about 5 minutes. `composer install` restored both. The rerun used `--no-plugins`. Separately, the redirect #2991423 patch (`redirect-interface_language_different_from_content_language_2991423-22.patch`) does **not** apply and is not upstream (orchestrator checked). It is a Phase 22.2 follow-up (22 deferred-items.md); this plan did not fix it.
5. **[Out of plan, Tom's word] beta6 was tagged and pushed.** The plan authorised one tag. Tom agreed to push and tag beta6. The beta6 CHANGELOG commit ce007ff was made on 1.0.x after that tag, against the plan's "nothing is committed to the clone after the tag". It is docs only and outside the source pathspec.
6. **No 0c commit ledger.** The work ran inline in the orchestrator session. `commits:` is measured from 19-10's `plan_head_after` and includes concurrent sessions' commits (see the `actuals` note).
7. **STATE.md not touched**, per the orchestrator rule for Phase 19.

## Deferred Issues

- Merge 1.0.x (0b19b67 or later) into waap-connector, re-run WaapSignatureFixtureTest and the WaaP module suite, and record the result. Needed before waap-connector ships.
- Write and run the installed-package fixture check, or drop it explicitly, once the dev site installs the package (`composer install` replacing the symlink).
- Decide whether fresh3 pins beta6 (constraint `^1.0` already allows it; the lock says beta5).
- Push ce007ff (beta6 CHANGELOG) to 1.0.x when the orchestrator says so.
- Triage the allowed-to-fail lint jobs (phpcs, cspell, eslint, stylelint).
- Real-web3p CI coverage (EnsResolverTest case e) is still skipped, because CI runs without web3p (DEPS-02 open item for 19-12).
- redirect #2991423 patch: not applied, Phase 22.2.
- Worktree cleanup: `repos/pr-siwe-beta5` is already gone from fresh3's `git worktree list`. A detached scratch worktree at cf38c9d (PR #37's commit) is still registered under another session's scratchpad (`.../99c82e94-.../scratchpad/pr34`); leave it to that session.

## Known Stubs

None.

## Threat Flags

None new. The plan's T-19-22 (stray tag) is closed; Tom deleted it. T-19-23, T-19-40 and T-19-53 hold only over the verification path, not the full module pathspec (deviation 2). T-19-28 (lock drift) was handled by `--no-plugins`, and the drift that remains is intended (deviation 3).

## Next Phase Readiness

19-12 can reconcile THREAT-MODEL.md against beta5 (460f5b8, fresh3 pin) and beta6 (0b19b67, latest). It should cite WaapSignatureFixtureTest on its real base (9a53d51) and not the installed-package check, which doesn't exist.

## Self-Check: PASSED

- FOUND: fresh3 commits 63aae8e, d71fd67, 122274f, 73cc2ea are ancestors of main.
- FOUND: clone commits 460f5b8, b970831, b18ca36, 0b19b67, ce007ff are on 1.0.x; remote tags 1.0.0-beta5^{} = 460f5b8 and 1.0.0-beta6 = 5825b3a; no remote 1.0.0 tag.
- FOUND: composer.lock (local main and origin/main) locks drupal/siwe_login 1.0.0-beta5 from ftp.drupal.org.
- MISSING by design (recorded as gaps, WINDOWS.md entries 17-19): 19-waap-fixture-check.php; installed-package suite; WaaP fixture re-run on the tagged source.
