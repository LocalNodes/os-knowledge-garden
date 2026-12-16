---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 08
subsystem: auth
tags: [siwe, release, drupal-org, gitlab-ci, readme, changelog, threat-model, d-18, d-04, d-16, d-19]
status: complete

requires:
  - phase: 19-13
    provides: "stage-gated, session-bound onboarding hand-offs and serialized binding writers on clone 1.0.x"
  - phase: 19-07
    provides: ".planning/THREAT-MODEL.md with siwe_login entries TM-01 to TM-32"
provides:
  - "siwe_login 1.0.x on git.drupalcode.org at 9a53d51 (fast-forward from 39d0642), branch only, no tag"
  - "README ## Security section (TM-01 to TM-32 summary + THREAT-MODEL link), CHANGELOG 1.0.0-beta5 security entry, .gitlab-ci.yml project/gitlab_templates include"
  - "19-RELEASE-GATE.md: Pushed SHA, dependency-absent suite count, Dependency-present CI: unavailable (ext-gmp), CI evidence, uncovered gap, Tag: not created"
affects: [19-11, 19-12]

actuals:
  tokens: 9000
  tasks: 2
  commits: 12
  plan_commits_fresh3: 1
  clone_commits: 1
plan_head_before: 5bf889b25b9511d9802ece99dc33ae687761db0f
plan_head_after: 334beed667079cc8a1b76bc116e509f02d68ec09
clone_head_before: c1b1dfa
clone_head_after: 9a53d51

tech-stack:
  added: []
  patterns:
    - "drupal.org contrib CI: the unmodified gitlab_templates template.gitlab-ci.yml (include of $_GITLAB_TEMPLATES_REPO at $_GITLAB_TEMPLATES_REF)"
    - "Release gate reads the pipeline through the anonymous GitLab API (pipelines?sha=, pipelines/<id>/jobs) and job logs through the public /-/jobs/<id>/raw URL (the API trace endpoint is 401 anonymously)"

key-files:
  created:
    - repos/siwe_login/.gitlab-ci.yml
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-RELEASE-GATE.md
  modified:
    - repos/siwe_login/README.md
    - repos/siwe_login/CHANGELOG.md

key-decisions:
  - "Dependency-present CI recorded as unavailable, not fixed: drupal.org's composer job failed on simplito/elliptic-php requiring ext-gmp before any test ran. The fix is a module composer.json change (needs re-verification before push), so it goes to 19-12 with DEPS-02; no second push"
  - "README Security section follows the safe_smart_accounts/group_treasury shape: TM IDs per bullet, then the Full threat model link"
  - "CHANGELOG heading is '## [1.0.0-beta5] - Unreleased'; 19-11 sets the date when it cuts the tag"

requirements-completed: []

duration: 50min
completed: 2026-11-04
---

# Phase 19 Plan 08: siwe_login 1.0.x release gate Summary

**siwe_login 1.0.x is on drupal.org at 9a53d51 with a threat-model Security section, beta5 security changelog and drupal.org CI. The local suite is green (231 tests, 1 skip). drupal.org CI couldn't run the tests: its composer job failed on elliptic-php's ext-gmp requirement.**

## Performance

- **Duration:** about 50 min (including an 8 min 52 s full suite and about 3 min of CI)
- **Completed:** 2026-11-04
- **Tasks:** 2 of 2
- **Files:** 3 in the siwe_login clone, 1 in fresh3 (plus this SUMMARY)

## Accomplishments

- README: `## Security Features` replaced by `## Security`. It has eight bullets over TM-01 to TM-32 (nonces, signed fields only, strict EIP-4361, contract wallets fail closed, email-clash linking, onboarding and serialized writes, SRI-pinned ethers, accepted risks) and ends with the THREAT-MODEL GitHub link. The API Endpoints lines now describe `GET /siwe/nonce?address=` and the JSON-only `POST /siwe/verify`.
- CHANGELOG: `[1.0.0-beta5]` entry marked as a security release (beta4 sites should upgrade). It has Security (nonce replay, client-field override, strict parsing, contract wallets, SRI, fixed error strings), Added (`expected_uri`, `chain_id`, `chain_rpc_url`, the nonce contract, atomic linking, stage-gated hand-offs, the test suite, CI) and Changed (JSON-only verify, lazy optional web3p, verified-only ENS, serialized writers).
- `.gitlab-ci.yml`: the drupal.org gitlab_templates contrib template, unmodified.
- Pushed `refs/heads/1.0.x` only: `39d0642..9a53d51`. Remote tags unchanged, no beta5 tag, no waap branch.
- Recorded the release gate in `19-RELEASE-GATE.md`.

## Task Commits

1. **Task 1: README Security, CHANGELOG beta5, drupal.org CI** - clone `9a53d51` (docs), on 1.0.x
2. **Task 2: push 1.0.x, CI gate, 19-RELEASE-GATE.md** - fresh3 `334beed` (docs)

`git diff --name-only c1b1dfa 9a53d51` lists only `.gitlab-ci.yml`, `CHANGELOG.md` and `README.md`, so the pushed tree's module code is the browser-verified `c1b1dfa` (19-BROWSER-VERIFY.md).

`actuals.commits: 12` is the measured `git rev-list --count 5bf889b..HEAD` in fresh3. It includes 11 commits from the concurrent Phase 20 and Phase 22 sessions on main. This plan made 1 fresh3 commit (334beed) and 1 clone commit (9a53d51) before this SUMMARY.

## Local gate (dependency-absent, with simulated-present cases)

"Both local dependency modes" was done the way the plan describes, without touching fresh3 composer.json or composer.lock and without a second Composer project:
- **Dependency absent:** fresh3 replaces web3p, so the whole suite runs without it.
- **Simulated present:** EnsResolverTest cases (b)-(d) inject a spy factory that stands in for an installed web3p (first-provider failure and failover, post-reset resolution, all providers failing).

Runs at clone HEAD 9a53d51, using the session's runner (`ddev exec 'cd /var/www/html && SIMPLETEST_DB=mysql://db:db@db:3306/db SIMPLETEST_BASE_URL=http://web vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml …'`) instead of the plan's bare `ddev exec vendor/bin/phpunit` form. The bare form can't reach the database.

| Run | Result |
|-----|--------|
| Full suite `repos/siwe_login/tests` | `OK, but incomplete, skipped, or risky tests! Tests: 231, Assertions: 1263, Skipped: 1.` (8:52) |
| `--filter "EnsResolverTest\|testLoginWithUpstreamEnsDefaults\|Ens"` | `Tests: 19, Assertions: 115, Skipped: 1.` (all 6 EnsResolverTest cases, case (e) "Real web 3 present constructs lazily" skipped; `testLoginWithUpstreamEnsDefaults` passed; 5 MessagePolicyTest ENS-claim cases with a stubbed resolver passed) |
| README/CHANGELOG greps | THREAT-MODEL link 1, `^## Security$` 1, `1.0.0-beta5` 1 |

## Push and remote checks

- Guards before the push: clone on 1.0.x, `git status --porcelain` empty, `modules/siwe_login_waap/` count 0, `origin/1.0.x` (39d0642) an ancestor of HEAD after `git fetch origin`.
- Push output: `To git.drupal.org:project/siwe_login.git   39d0642..9a53d51  1.0.x -> 1.0.x`.
- `git ls-remote origin refs/heads/1.0.x`: `9a53d51b60116840243014a0a5a2c425e784cfea	refs/heads/1.0.x`. Equal to local 1.0.x.
- `git ls-remote --tags origin` before and after the push: identical (diff empty). `refs/tags/1.0.0-beta5` and `refs/heads/waap-connector` are absent.
- GitLab's push reply mentioned an existing open merge request, project/siwe_login!2 ("chore: Prepare 1.0.0-beta1 release", 1.0.x -> main, opened 2025-12-09 by proofoftom). Nothing was done with it.

## drupal.org CI (dependency-present)

`Dependency-present CI: unavailable`. Pipeline https://git.drupalcode.org/project/siwe_login/-/pipelines/1031542 (source push, sha 9a53d51) ended `failed`:
- `composer` (build): failed. Expanding the module's composer.json against Drupal 11.4.9 on PHP 8.3.36, resolution stopped at `simplito/elliptic-php[1.0.0, ..., 1.0.12] require ext-gmp * -> it is missing from your system`.
- `phpunit`, `composer-lint`, `phpcs`, `phpstan`, `stylelint`, `eslint`, `cspell`: skipped.

No siwe_login test ran on drupal.org, so none failed there. The planned risk (web3p ^0.3.2 not resolving against current core) was never reached, so it is still unknown. The gap is named in 19-RELEASE-GATE.md. Real Web3 construction from the module's own composer.json and the real-provider RPC path are untested. The logic is covered by EnsResolverTest (a)-(d) and (f), `testLoginWithUpstreamEnsDefaults` and the ENS-on MessagePolicyTest cases.

## Decisions Made

See key-decisions in the frontmatter.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Doc accuracy] README API Endpoints lines described the beta4 contract**
- **Found during:** Task 1
- **Issue:** The endpoint list said `GET /siwe/nonce` with no address, and didn't say verify is JSON-only. Both contradict the new Security section and CHANGELOG.
- **Fix:** Two README lines updated to the `?address=` nonce contract and the JSON body with `message` and `signature`.
- **Files modified:** repos/siwe_login/README.md
- **Commit:** clone 9a53d51

### Other deviations

**2. CI-driven fix not attempted (orchestrator authorization over plan text)**
- The plan says to fix a failing CI test and re-push. The CI failure here came before any test ran, which is the plan's "unavailable, doesn't block" branch. The fix would be a module composer.json change, which the session authorization says must stop for re-verification before any push. A `.gitlab-ci.yml` `--ignore-platform-req` workaround wasn't used, because the project dropped that flag on purpose. So there was one push and no second one.

**3. Push command and working directory**
- The shell's start directory had moved to the phase directory, so the exact command `git -C repos/siwe_login push origin 1.0.x` failed twice with `fatal: cannot change to 'repos/siwe_login'` (a local path error before any network call, not a refusal). It then ran unchanged, prefixed only by `cd /Users/proofoftom/Code/os-decoupled/fresh3 &&`, and succeeded. No flags were added.

**4. Requirements not marked complete**
- SIWE-01..04 and SEC-01 stay Pending in REQUIREMENTS.md. Earlier Phase 19 plans with the same IDs didn't mark them, and 19-09 to 19-12 (WaaP evidence, tag, follow-ups) are still open. Phase verification marks them.

## Issues Encountered

- drupal.org CI composer job: ext-gmp missing (above). The anonymous API job-trace endpoint returns 401; the public `/-/jobs/<id>/raw` URL serves the log.

## User Setup Required

None.

## Open items (carried to 19-12)

1. Give the module's composer.json a way past simplito/elliptic-php's over-strict `ext-gmp` requirement (it runs on bcmath), as Phase 18 did for fresh3. Without that, the drupal.org `composer` job can't resolve.
2. DEPS-02: move `web3p/web3.php` from `require` to `suggest`.
3. Re-run drupal.org CI on 1.0.x after both and record the phpunit outcome in 19-RELEASE-GATE.md before 19-11 relies on it.

## Next Phase Readiness

- 19-11 can read `19-RELEASE-GATE.md`. 1.0.x on drupal.org equals the locally tested, browser-verified source plus docs and CI.
- Tag `1.0.0-beta5` is not created. Tom's D-21 (stray `1.0.0` tag) and release-node steps remain in 19-11.

## Self-Check: PASSED

- FOUND: repos/siwe_login/.gitlab-ci.yml, repos/siwe_login/README.md, repos/siwe_login/CHANGELOG.md, .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-RELEASE-GATE.md
- FOUND: clone commit 9a53d51 on 1.0.x and on origin/1.0.x; fresh3 commit 334beed
- All three Task 2 verify commands passed (V1-OK, V2-OK, V3-OK); all Task 1 greps returned 1
