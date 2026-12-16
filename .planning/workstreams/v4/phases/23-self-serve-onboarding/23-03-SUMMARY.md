---
phase: 23-self-serve-onboarding
plan: 03
subsystem: infra
tags: [github-actions, provisioning, hmac, add-mask, bash-contract-test, coolify]

requires:
  - phase: 20-production-baseline
    provides: provision-instance.yml with the contract test and fake-curl harness
  - phase: 22-ai-safety
    provides: the G8 gemini_key_tier check
provides:
  - provision-instance.yml that takes only subdomain, provision_id, attempt, demo_module, gemini_key_tier, image_tag and callback_url
  - step "Fetch provision manifest" (per-provision HMAC bearer, masked values, random-delimiter GITHUB_ENV)
  - FAIL_REASON codes on every failing step and one safe failure callback
  - env names SITE_NAME, ORGANIZER_EMAIL, TOPIC_TYPES_B64, AI_PROVIDER, AI_KEY_SOURCE, AI_KEY, PROVISION_TOKEN in GITHUB_ENV for later steps
affects: [23-08, 23-11, 23-12, 23-18, 23-25]

actuals:
  tokens: 13700
  tasks: 2
  commits: 3
plan_head_before: 26f7cd78b393140967253bd8f4e90fd1fe6cad6b
plan_head_after: 1fce74ec9d33ac5b3eb9c848f276e80905278ca1

tech-stack:
  added: []
  patterns:
    - "Manifest values pass ::add-mask:: before any other use, then travel through GITHUB_ENV with a random heredoc delimiter"
    - "One fixed reason code per failing step in FAIL_REASON; the failure callback sends only an allow-listed code"
    - "Contract test reads the workflow as JSON through jq (Ruby or Python-with-PyYAML converts it once)"

key-files:
  created: []
  modified:
    - .github/workflows/provision-instance.yml
    - scripts/ops/tests/provision-workflow.test.sh
    - scripts/ops/tests/fake-curl.py

key-decisions:
  - "provision_id and attempt are optional at dispatch so a manual demo run still works; every sign-up check applies only when provision_id is set"
  - "The manifest step must match the run: it refuses a manifest whose provision_id or subdomain differs from the dispatch"
  - "The bearer token is passed on through a masked GITHUB_ENV value (PROVISION_TOKEN); only the failure step can derive it again from the secret, for runs that failed before the manifest step"
  - "callback_url must be an https base URL when provision_id is set, because the bearer travels in it"
  - "attempt is sent in callbacks as a JSON number"
  - "The Summary also drops the community-name row, not only the email row"

requirements-completed: [ONB-01, ONB-02]

duration: 50min
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 03: Private provisioning manifest and coded failures Summary

**provision-instance.yml now provisions from a masked, token-authenticated manifest instead of PII inputs, and reports every failure to the sign-up app as one fixed reason code.**

## Performance

- **Duration:** about 50 min
- **Completed:** 2026-11-08T01:05Z
- **Tasks:** 2 (plus one harness fix)
- **Files modified:** 3

## Accomplishments

- The dispatch inputs are exactly `subdomain provision_id attempt demo_module gemini_key_tier image_tag callback_url`. The organizer email, site name and Stripe session id are gone from inputs, step `env:` blocks and the Summary (D-05, Pitfall 8).
- "Fetch provision manifest" runs right after validation. It derives the bearer as hex HMAC-SHA256 of `provision_id` keyed by `PROVISION_CALLBACK_SECRET`, masks it, GETs `{callback_url}/api/provision-manifest?provision_id=...`, checks the manifest is for this id and subdomain, and masks the site name, organizer email and any organizer AI key before writing them to GITHUB_ENV with a random heredoc delimiter. Multi-line values are refused (they would escape `::add-mask::`).
- The provisioning, installing and failed callbacks send `{provision_id, attempt, status, ..., source: "workflow"}` and authenticate with the per-provision token, never the shared secret.
- Every failing step writes its code (`invalid_request`, `coolify_unreachable`, `subdomain_taken`, `create_failed`, `env_failed`, `deploy_failed`, `deploy_timeout`, `install_timeout`, `manifest_failed`) to `FAIL_REASON`. The final failure step sends an allow-listed code or `unknown`, the attempt and the app uuid when known, built with `jq -n --arg`, with no Coolify text and no `error` field.
- The G8 `gemini_key_tier` step is unchanged and still checked by the contract test.

## Task Commits

0. **Harness fix (Rule 3):** `1e329c7` (test) - contract test reads the workflow through jq so it runs without Ruby; baseline 55 passed, 0 failed
1. **Task 1 (tracer): masked manifest pull, per-provision token callbacks** - `f5ac7bb` (feat); contract test 103 passed, 0 failed
2. **Task 2: reason codes and the safe failure callback** - `1fce74e` (feat); contract test 136 passed, 0 failed

**Plan metadata:** the docs commit that adds this file.

## Precondition check

`test -f scripts/ops/tests/provision-workflow.test.sh && test -d html/modules/custom/localnodes_import && grep -q 'gemini_key_tier' .github/workflows/provision-instance.yml` exited `precond_rc=0` from the repo root at `26f7cd7`.

## Tracer gate

Task 1 carries no `gate` attribute and its `<verify>` is automated-only; `workflow.human_verify_mode` is the default `end-of-phase`. After the Task 1 commit the contract test was re-run (103/0) and passed: "Tracer verified end-to-end - expanding".

## Red evidence

Before the workflow changed, the new Task 1 cases failed (47 FAIL lines, e.g. "dispatch inputs are exactly the contract set", every "Fetch provision manifest" case, the callback-body cases). Before the Task 2 workflow edits, 13 FAIL lines showed the missing reason codes (e.g. "Check subdomain availability (taken) fails with FAIL_REASON=subdomain_taken"). Spot mutations of the finished workflow (drop the email mask, send the shared secret as bearer, echo the site name, send attempt as a string, add an `error` field, remove the `env_failed` trap) each turn the matching cases red.

## Files Created/Modified

- `.github/workflows/provision-instance.yml` - new inputs, manifest step, FAIL_REASON codes, rewritten callbacks, slimmer Summary
- `scripts/ops/tests/provision-workflow.test.sh` - jq-based YAML reading, manifest/token/mask/reason/PII cases (55 -> 136 checks)
- `scripts/ops/tests/fake-curl.py` - manifest fixture and scenarios, `auth.log` of Authorization headers, new failure scenarios

## Decisions Made

See `key-decisions` above. Contract points fixed here that later plans rely on: callback `attempt` is a number; `PROVISION_TOKEN` in GITHUB_ENV is the masked per-provision token that 23-08 puts into the container as `PROVISION_CALLBACK_TOKEN`; `AI_KEY` is set only when the manifest carries one (a retry after ack has `ai_key_source: organizer` and no key, which is accepted).

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Ruby is not installed on desktop-dev**
- **Found during:** baseline run before Task 1
- **Issue:** 40 of 55 existing cases failed with `ruby: command not found`; the red/green gate could not be observed.
- **Fix:** the workflow is converted to JSON once (Ruby if present, otherwise Python with PyYAML) and the three YAML queries became jq. Behaviour on a machine with Ruby is unchanged.
- **Files modified:** `scripts/ops/tests/provision-workflow.test.sh`
- **Verification:** baseline 55 passed, 0 failed
- **Committed in:** `1e329c7`

**2. [Rule 2 - Missing critical] Extra input checks and manifest validation**
- **Found during:** Task 1
- **Issue:** the plan validates only `provision_id` and `attempt`. The id goes into a URL and a token, the bearer travels in `callback_url`, and a manifest for another run or with a multi-line value would be trusted or would escape masking.
- **Fix:** `callback_url` must be an https base URL when `provision_id` is set; the manifest must match `provision_id` and `subdomain`; site name, email and key must be single-line; `ai_provider`, `ai_key_source` and `topic_types_b64` are shape-checked; site name and organizer email must be present.
- **Files modified:** `.github/workflows/provision-instance.yml`, test file
- **Committed in:** `f5ac7bb`

**3. [Plan sequencing] Summary and failure-step edits landed in Task 1**
- The Summary and "Notify status - failed" steps read the removed inputs, so they had to change with the input block in Task 1. Task 2 then added the reason codes and the cases that exercise the failure step. The Summary also drops the community-name row (the prohibition names community name, not only email).

**Total deviations:** 3 (1 blocking, 1 missing-critical, 1 sequencing). **Impact:** no scope creep; all are needed for the stated goal or to run the gate.

## Issues Encountered

- `compose-env.test.sh` and `install-config.test.sh` also need Ruby and fail here ("could not parse docker-compose.yaml"). They are outside this plan's files and were failing before it; not touched.
- No CI job runs `provision-workflow.test.sh` (the workflow file only mentions it in a comment), so it is a local gate.

## Interim state to know about

- `STRIPE_SESSION_ID` is no longer set in the container. `docker/entrypoint.sh` only sends its callbacks when that variable is set, so entrypoint callbacks are silent until 23-12 (PROVISION_ID / PROVISION_CALLBACK_TOKEN) and 23-08 (compose names, ack, removing the shared secret from the container) land. The workflow still sets `PROVISION_CALLBACK_SECRET` in the container, as the plan said to leave it.
- A manual demo dispatch has no site name input any more; it keeps the compose default `DRUPAL_SITE_NAME`.
- Nothing was dispatched, pushed or contacted; the manifest and callback endpoints are built by 23-08, 23-11 and 23-25.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register. T-23-09 to T-23-12 are mitigated and covered by contract cases.

## User Setup Required

None. (`PROVISION_CALLBACK_SECRET` already exists as a repository secret; the new manifest step fails with `manifest_failed` if it is missing.)

## Next Phase Readiness

Ready for 23-08 (env names and ack) and 23-11/23-25 (endpoints), which must match provision contract v1 as implemented here.

## Self-Check: PASSED

- `.github/workflows/provision-instance.yml`, `scripts/ops/tests/provision-workflow.test.sh`, `scripts/ops/tests/fake-curl.py` exist.
- Commits `1e329c7`, `f5ac7bb`, `1fce74e` are on `main`; `git rev-list --count 26f7cd7..HEAD` before this file was 3.
- `bash scripts/ops/tests/provision-workflow.test.sh`: passed 136, failed 0.
- Acceptance: PII input keys 0; add-mask lines 7 (>=4); FAIL_REASON= lines 15 (>=8); "Organizer Email" 0.

---
*Phase: 23-self-serve-onboarding*
*Completed: 2026-11-08*
