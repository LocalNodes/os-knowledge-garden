---
phase: 23-self-serve-onboarding
plan: 36
subsystem: provisioning-teardown
status: complete
tags: [github-actions, coolify, teardown, d-18, hmac, tdd, contract-test]
requires:
  - phase: 23-11
    provides: the per-provision bearer (hex HMAC-SHA256 of the id under PROVISION_CALLBACK_SECRET) and the dispatch path in server/utils/github.ts
  - phase: 23-14
    provides: the twice-failed build stop, which until now only logged the app uuid for Tom
provides:
  - .github/workflows/teardown-instance.yml (inputs subdomain, provision_id, callback_url)
  - the teardown contract 23-37 builds against (dispatch, teardown-check go-ahead, teardown-result body)
  - scripts/ops/tests/teardown-workflow.test.sh and scripts/ops/tests/fake-coolify-teardown.py
  - the D-18 note in 23-CONTEXT.md
affects: [23-37, 23-21, 23-22, 23-23]
tech-stack:
  added: []
  patterns:
    - "Workflow contract test that resolves each step's env: block from test inputs and secrets, carries GITHUB_ENV last-write-wins and evaluates if: (unmodelled forms fail the run)"
    - "Per-run sweeps for invariants that must hold in every scenario (no leak host, no secret, no body echo, GET/DELETE only, one contract-shaped result)"
key-files:
  created:
    - .github/workflows/teardown-instance.yml
    - scripts/ops/tests/teardown-workflow.test.sh
    - scripts/ops/tests/fake-coolify-teardown.py
  modified:
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-CONTEXT.md
decisions:
  - "Result is posted only when provision_id and callback_url both passed validation (REPORT_OK); otherwise one 'Result not reported' line, so the bearer never goes to an unchecked address"
  - "A re-read that does not answer 200 is failed (a person looks), not gone; only a 200 with another description is refused"
  - "ON_FQDN matching is a substring of docker_compose_domains, as in provision-instance.yml: over-matching refuses, which is the safe direction"
metrics:
  duration: ~50 min
  completed: 2026-11-08
  tasks: 3
  files: 4
actuals:
  tokens: 12400
  tasks: 3
  commits: 8
plan_head_before: d5a0d1e02d1e742510e2561612f07ce25dbbadec
plan_head_after: 4ff49032f2c0a3f82f161c49168ba9e9597e0531
---

# Phase 23 Plan 36: Tag-guarded, app-confirmed Coolify teardown workflow Summary

**`teardown-instance.yml` deletes one sign-up's Coolify app with its volumes only when the sign-up app answers 200 `{"teardown":true}` to a bearer-authenticated check and the app's description is exactly `ln-provision:{provision_id}` (re-read right before the DELETE). It then waits for a 404 and reports `deleted`, `gone`, `refused` or `failed` exactly once. 85 contract checks run the real step scripts against a fake Coolify, with no network.**

## What was built

- **Workflow** (`.github/workflows/teardown-instance.yml`): `workflow_dispatch` with three required string inputs, `permissions: {}`, `concurrency: teardown-${{ inputs.provision_id }}` with no cancel, job `teardown` (15 min timeout), `COOLIFY_TOKEN` from `secrets.COOLIFY_API_TOKEN`. Six steps:
  1. **Validate inputs** checks the 22-character id, then the https base URL (writes `REPORT_OK=true`), then the subdomain pattern and reserved list. It writes `SUBDOMAIN`, `FQDN`, `PROVISION_ID` and `TAG`; any failure writes `RESULT=refused`.
  2. **Confirm with the sign-up app** refuses when the secret is empty. It derives the HMAC token, masks it, writes `TOKEN` to GITHUB_ENV, then GETs `/api/teardown-check?provision_id=`. Only HTTP 200 plus `jq -e '.teardown == true'` goes ahead. The body goes to a temp file that is never printed, and the error line names only the HTTP code.
  3. **Find the tagged app** lists the apps and fails closed if the list is not a JSON array (`failed`). It refuses when any app on the FQDN is not exactly tagged, or when more than one app carries the tag. With none tagged it writes `gone` and `SKIP_DELETE=true`. Otherwise it sets `APP_UUID`, checked against `^[A-Za-z0-9]+$`.
  4. **Delete the app and its volumes** (`if: env.SKIP_DELETE != 'true'`) re-reads the app. A non-200 is `failed`; another description is `refused`. It then sends DELETE with all four flags and requires a 200. It polls 18 times, 10 s apart: a 404 is `deleted`, anything else `failed`.
  5. **Report the result** (`if: always()`) checks the word against the four allowed values (anything else becomes `failed`). It skips without `REPORT_OK`. If step 2 never ran, it derives and masks the bearer here. It POSTs `{provision_id, result}`; when that fails it prints a warning and still exits 0.
  6. **Summary** (`if: always()`) lists the validated subdomain, provision id, app uuid and result word only.
- **Fake** (`fake-coolify-teardown.py`): in-memory `apps.json`; routes on host plus path with the query stripped. It logs full URLs, including the query, to `requests.log`, auth headers to `auth.log` and bodies to `bodies.log`. Any host other than `coolify.test` or `cb.test` goes to `leak.log` and exits 6. It has 16 scenarios.
- **Test** (`teardown-workflow.test.sh`) runs every step's `run:` in order under `bash --noprofile --norc -eo pipefail`, with `env -i`. Each step's `env:` comes from the workflow's own `${{ inputs.* }}` and `${{ secrets.* }}` mappings, so the env wiring is tested, not hand-copied. GITHUB_ENV carries over, last write wins, heredoc form included. `if:` is evaluated, and any unmodelled form fails the run. Sweeps after each of the 36 runs check for leak hosts, secrets in requests, output or summary, echoed bodies, wrong bearers, Coolify methods other than GET or DELETE, lifecycle URLs, more than one result post, a body outside the contract, and inputs executed as shell. `WF=` points the test at a copy for mutation runs.

## Commits

| Task | Gate | Commit | Message |
|------|------|--------|---------|
| 1 | RED | `8486951` | test(23-36): teardown workflow contract test and its own fake Coolify (RED: the workflow is missing) |
| 1 | GREEN | `2238525` | feat(23-36): teardown-instance.yml deletes one sign-up's tagged app and volumes, only after the sign-up app confirms |
| 2 | RED | `f741f08` | test(23-36): every refusal and failure path deletes nothing (RED: a bad id or callback URL still gets a result post) |
| 2 | GREEN | `61b0aec` | fix(23-36): no result post to a provision_id or callback_url that failed validation |
| 3 | test | `537a700` | test(23-36): the workflow's surface is checked the way provision-workflow is |
| 3 | docs | `4ff4903` | docs(23-36): D-18 note, automated delete allowed for an unpaid first payment and a twice-failed build only |

`commits: 8` is the measured `git rev-list --count d5a0d1e..HEAD`. It includes two model-gate commits that landed on the shared lane during the run (`c7ee208` and `b623cec`, not this plan's). This plan made 6 commits, all on the lane's `main` as the plan directs. Nothing was pushed.

## TDD Gate Compliance

- Task 1 RED: `bash scripts/ops/tests/teardown-workflow.test.sh` printed `FAIL - the workflow file exists (...)` and `# 0 passed, 1 failed`, exit 1. GREEN: 24 passed.
- Task 2 RED: 67 passed, 8 failed. All 8 were the gap: the six `id-21`, `id-injected`, `id-multiline`, `http-callback`, `callback-with-path` and `callback-injected` "no result callback to an unvalidated address" checks, plus the "no request left the fake" and "bearer" sweeps. GREEN after the fix: 75 passed.
- Task 3: the surface checks pass on the committed workflow, 85 passed. Each one is shown to fire by mutants (f), (g) and (d) below.

## Mutation proofs

Each mutant was a copy in the scratchpad, run with `WF=<copy>`. The committed workflow was never edited for a mutation, and the real file passed 85/85 after each run.

| Mutant | Change | Failing checks |
|--------|--------|----------------|
| (a) | drop the "any ON_FQDN app not tagged" refusal | `untagged: an app on demo.localnodes.xyz with no description is refused, nothing deleted, result refused`; `untagged (empty description)`; `foreign`; `a description that only starts with the tag is not the tag`; `tagged_plus_foreign: ... is refused, nothing deleted` (5) |
| (b) | skip the re-read tag check | `reread_mismatch: the list shows the tag but the re-read does not: refused, no DELETE` (1) |
| (c) | any HTTP 200 from teardown-check is a go-ahead | `check_garbage: refused, and no Coolify request at all`; `check_false: ...`; `check_string: ...` (3) |
| (d) | remove `delete_volumes=true&` | `ok: confirm, list, re-read, DELETE with all four flags, wait for 404, report, in that order`; `tag_elsewhere: ... deleted (with volumes)`; `the DELETE asks for configurations, volumes, docker cleanup and networks (delete_volumes=true once)` (3) |
| (e) extra | `echo "debug $TOKEN"` in the confirmation step | `the token, the shared secret and the Coolify token never reach requests.log, the output or the summary` |
| (f) extra | a `GET $COOLIFY_API/deploy?uuid=` call | `ok: ... in that order`; `Coolify is only read and deleted from in the file (...)`; `Coolify is only read (GET) and deleted from (DELETE); no deploy, start, stop or restart` |
| (g) extra | `-X DELETE` becomes `-X POST` | 10+ scenario checks (`ok: the run exits 0`, `tag_elsewhere`, `delete_slow`, `delete_late`, `result_down`, ...) |

## Test counts (end of plan)

| Suite | Result | Baseline |
|-------|--------|----------|
| `scripts/ops/tests/teardown-workflow.test.sh` | 85 passed, 0 failed | new |
| `scripts/ops/tests/provision-workflow.test.sh` | 206 passed, 0 failed | 206 |
| `scripts/ops/tests/install-resume.test.sh` | 149 passed, 0 failed | 149 |
| `scripts/ops/tests/compose-env.test.sh` | 91 passed, 0 failed | 91 |

`provision-instance.yml`, `fake-curl.py` and `provision-workflow.test.sh` are unchanged: `git diff d5a0d1e..HEAD` on those paths is empty.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 2 - Security] The result post is gated on a validated id and callback URL (Task 2's planned fix, landed as `61b0aec`).**
- Validate inputs checks the id and the URL before the subdomain. Only after both pass does it write `REPORT_OK=true`. Report the result skips without it and prints one `Result not reported: ...` line.
- With a bad subdomain only, the result `refused` still goes out. The bearer is derived and masked in the report step.

**2. [Rule 2 - Correctness] Extra cases beyond the plan's list.**
- Confirmation: `check_false` (200 `{"teardown":false}`), `check_string` (200 `{"teardown":"true"}`) and `no_secret` (empty `PROVISION_CALLBACK_SECRET`).
- Tag guard: `untagged-empty` (description `""`) and `tag-prefix` (description `ln-provision:<id>-extra`).
- Coolify: `list_object` (a JSON object instead of a list) and `delete_late` (gone on the third poll).
- Concurrency (T-23-164): `ok-again`, a repeat run that reports `gone`.
- Bad inputs: injected and multi-line id and callback values.

**3. [Process] The fake has all its scenarios from the RED commit.** The plan had Task 2 add them. The Task 2 commit changed only the test; the fake was not edited after `8486951`.

**4. [Rule 1 - Test bug] Two test bugs fixed before they reached a commit.**
- `ok-again` first ran on the previous run's logs.
- `sweep` reused the global `$s`, so the loop check labels read "test-token". It is now `local`; the fix is in `537a700`.

**5. [Interpretation] The plan's `RESULT=refused-on-failure` was not used.** It is not one of the four contract words. A step that dies without writing `RESULT` leaves it unset, and the report and summary steps map unset (or any other word) to `failed`.

**Precondition note:** the plan wanted a clean `git status`. The lane carried the model-gate files the orchestrator named (`23-MODEL-GATE*`, `.ddev/.mg_*`) and `.planning/config.json`. None was touched or staged. The tag-scheme grep passed. Ruby is absent, so the test used Python 3 with PyYAML 6.0.1.

## Hand-offs

**23-37 (the dispatch and the teardown-check and teardown-result routes). This contract is fixed:**
- **Dispatch:** `POST /repos/{repo}/actions/workflows/teardown-instance.yml/dispatches` with `{"ref":"main","return_run_details":true,"inputs":{"subdomain","provision_id","callback_url"}}`. Use the same token and repo as the provisioning dispatch (23-11 `github.ts`). The onboarding token needs `actions: write` on the repo, which the provisioning dispatch already has.
- **Confirmation:** `GET {callback_url}/api/teardown-check?provision_id={id}`, header `Authorization: Bearer {HMAC-SHA256 hex of the id under PROVISION_CALLBACK_SECRET}`. The workflow goes ahead only on HTTP 200 with a JSON body whose `teardown` is the boolean `true`. A string `"true"`, a non-200 status (even with `teardown: true`), a non-JSON body or no answer all mean refused, with no Coolify call.
- **Result:** `POST {callback_url}/api/teardown-result` with the same bearer, `Content-Type: application/json`, body exactly `{"provision_id":"…","result":"deleted|gone|refused|failed"}`. The answer is ignored. It is sent at most once per run, and only when the id and callback_url passed validation.
- **Meaning:** `deleted` = the tagged app answered 404 after the DELETE. `gone` = no app on the FQDN and none tagged (also what a repeat run reports). `refused` = no go-ahead, a guard tripped, or bad inputs. `failed` = Coolify error, the delete not finished within 3 minutes, or an unexpected step error.
- **Answer yes only** for a record in one of the two approved cases with no paying subscription. The workflow trusts that answer for the case check, and the tag guard covers app identity.

**23-21 (secrets and runbook):**
- No new secrets. The workflow uses the existing `COOLIFY_API_TOKEN` (it needs write, for DELETE) and `PROVISION_CALLBACK_SECRET`.
- A teardown with result `refused` or `failed` needs a person. The reconciliation command should list it as not finished, and Tom deletes by hand if he agrees (D-18).
- The run page shows inputs and the step summary: the subdomain, provision id, app uuid and result word. It never shows a reason or a person's details.

**23-22 / 23-23 (dry runs):** give each automated delete an OPS-DIAGNOSIS ledger row reading "deleted by teardown-instance.yml (D-18 note), run <id>".

## Threat Flags

None. The only new surface is the one in the plan's threat model (T-23-160 to T-23-166, T-23-SC), and every mitigation there is implemented and tested.

## Known Stubs

None.

## Self-Check: PASSED

- FOUND: .github/workflows/teardown-instance.yml, scripts/ops/tests/teardown-workflow.test.sh, scripts/ops/tests/fake-coolify-teardown.py; the D-18 note in 23-CONTEXT.md (grep count 1)
- FOUND (ancestors of HEAD): 8486951, 2238525, f741f08, 61b0aec, 537a700, 4ff4903
- The workflow was never dispatched, and no Coolify, sign-up app or GitHub call was made from the session.

## Review fix (2026-11-09): the callback origin is pinned

**Finding:** 23-REVIEWS.md, agreed concern 1 (both reviewers, HIGH; yml :80, :115, :122, :200). The workflow accepted any HTTPS `callback_url`. It sent that host the per-provision bearer and took its `{"teardown":true}` as approval to delete. Whoever could dispatch the workflow could name their own host, capture the token and delete a paid site. The orchestrator approved the fix on 2026-11-09 (23-ORCH-INBOX.md, Answer to the ESCALATION).

**Fix:** `SIGNUP_ORIGIN: https://localnodes.xyz` is a literal top-level `env:` value in `teardown-instance.yml`, an allow-list of one. "Validate inputs" compares `callback_url` to it as a whole string, after the https check and before `REPORT_OK`. Anything else is refused before any request. No token is derived, nothing is asked, Coolify is not called, nothing is deleted, and no result is posted, because a foreign host is not a safe place to report to. The teardown-check and teardown-result calls now go to `$SIGNUP_ORIGIN`. They never go to the input, and `CALLBACK_URL_INPUT` is no longer in those two steps' `env:`.

**Variable or allow-list:** a fixed allow-list in the workflow file. There are three reasons.
1. A changed origin takes a reviewed commit to `main`. A repository variable can be changed in the settings page by any admin, with no review and no trace in the code, which would put the deletion authority back outside the file.
2. The contract test can read a literal from the file. It can't read a repository variable, so it couldn't compare the two.
3. Nothing needs to be set live. With a variable, teardown would refuse every run until someone set it.

Changing the origin already means a code change in the dispatcher (`localnodes-onboarding/server/utils/github.ts`, a hardcoded literal), so a second literal adds no new step.

**Contract:** `teardown-workflow.test.sh` reads `SIGNUP_ORIGIN` from the workflow. It also reads the one `callback_url:` literal inside `dispatchTeardownWorkflow` in `${ONBOARDING_DIR:-../localnodes-onboarding}/server/utils/github.ts`, and fails unless the two are equal. It fails, and does not skip, when the sibling checkout is missing. Today both are `https://localnodes.xyz`.

**Tests** (`scripts/ops/tests/teardown-workflow.test.sh`; `fake-coolify-teardown.py` unchanged): the runs substitute the pinned value with the fake's `https://cb.test`, the same way `COOLIFY_API` becomes `coolify.test`. They check the comparison against these `callback_url` values. Each one is refused before any request, with no token derived (no mask line and no `TOKEN` in GITHUB_ENV), no Coolify call, no delete and no result post:
- a foreign host (`https://evil.test`);
- a suffix (`https://cb.test.evil.test`);
- a host that ends with the pin (`https://evilcb.test`);
- a subdomain (`https://site.cb.test`, the shape of a community site under `localnodes.xyz`);
- a port (`:8443`), and `:443`;
- userinfo (`https://cb.test@evil.test`);
- a trailing dot;
- upper case;
- http.

The pinned origin still confirms and deletes, and reports `deleted`. Static checks:
- the pin is a literal https value;
- it equals the dispatcher's literal;
- no curl line names `$CALLBACK_URL_INPUT`, and sign-up app calls go through `$SIGNUP_ORIGIN`.

RED on the old workflow: 28 failed. The userinfo and http cases were already refused by the old regex, so they passed in RED too. They now pin the behaviour.

**Mutations** (each on a copy, via `WF=`; all killed):

| Mutation | Result |
|---|---|
| guard line deleted | 24 fail |
| prefix match (`"$SIGNUP_ORIGIN"*`) | 12 fail (suffix, port, :443, trailing dot) |
| `REPORT_OK=true` moved before the guard | 24 fail (a refused result posted for a foreign input) |
| pin changed to `https://localnodes.org` | 1 fail (the contract check) |
| teardown-check curls `$CALLBACK_URL_INPUT` | 1 fail (the curl-surface check) |
| report step's `REPORT_OK` gate removed | 33 fail |

**Counts:** teardown-workflow 124 passed, 0 failed (was 85). provision-workflow 206 passed, 0 failed (unchanged).

**Commits (fresh3, main):** `a8bbd0f1` test (RED), `f7b292a2` fix (GREEN).

**Out of scope, recorded in deferred-items.md:** `provision-instance.yml` takes an unpinned `callback_url` in the same way (regex only, line 113). It sends the per-provision bearer there for the manifest, the ack and the build callbacks, and it builds the site from the manifest it fetches there. That workflow creates and does not delete, so it isn't this finding. The same leaked bearer is valid against the real sign-up app's callback routes, so it belongs with 23-43 or a follow-up.
