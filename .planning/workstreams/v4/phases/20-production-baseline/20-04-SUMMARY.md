---
phase: 20-production-baseline
plan: 04
subsystem: infra
tags: [coolify, boulder, staging, ops, drupal-ai]

# Dependency graph
requires: [20-02, 20-03]
provides:
  - "Boulder nzxotw3jyhmn1wpk0dmqs920 running on 0282227 (revision 0282227e36710d632061b2629e76d6ab05532b47, PHP 8.3.36), smoke 4/4, client-IP check passed"
  - "IMAGE_TAG pin proven honored: each container's .Image equals the pinned tag's GHCR config digest (1c99c01, 8a8fdc8, c777546, 0282227)"
  - "Tom's staging answer recorded: create via provision-instance.yml, host staging.localnodes.xyz"
affects: [20-05, 20-06, 20-07]

actuals:
  tasks: 3
  commits: "planning, local main: fab427f (answers), ee80548, 7fcb9ad, 557454d, 872b404, c034b88, 0b42c0e, f73b02d, 12da9c1; repo PR #35 (merged c777546) and PR #36 (merged 7cce67c)"

key-files:
  created:
    - .planning/workstreams/v4/phases/20-production-baseline/20-04-SUMMARY.md
    - "(os-knowledge-garden) scripts/ops/tests/ai-allowed-hosts.test.sh (PR #35, hardened in PR #36)"
  modified:
    - .planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md
    - "(os-knowledge-garden) html/sites/default/settings.php (PR #35: ai.settings:allowed_hosts from SERVICE_FQDN_OPENSOCIAL)"

key-decisions:
  - "Boulder fresh install instead of a boot on its March database (Tom said a fresh install was fine there too)"
  - "Boulder waited for #32 (reserved-mail guard) and #34 (security bump) and was installed on 8a8fdc8, not 809adf9"
  - "Chatbot citation links lost on 8a8fdc8 were traced to drupal/ai 1.4 HostnameFilter (allowed_hosts empty) and fixed at source in settings.php (#35), not with config:set"
  - "Later images reach Boulder by redeploy without reinstall (orchestrator option b): c777546, then 0282227"

requirements-completed: []

coverage:
  - id: D1
    description: "Boulder runs the current image, smoke passes"
    requirement: "OPS-01"
    verification:
      - kind: other
        ref: "ssh docker inspect --format: Boulder .Image sha256:1838b956... = 0282227 config digest, revision 0282227e36710d632061b2629e76d6ab05532b47 (section 2)"
        status: pass
      - kind: other
        ref: "bash scripts/ops/smoke-instance.sh boulder.localnodes.xyz at 2026-11-05T11:51Z: home, search hit, search miss, chatbot answer with sources PASS"
        status: pass
    human_judgment: false
  - id: D2
    description: "Admin password not the published default"
    requirement: "OPS-01"
    verification:
      - kind: other
        ref: "Boulder was created by provision-instance.yml run 41989997146, which sets a random masked DRUPAL_ADMIN_PASS per run and reads it back before deploy (20-02); no test login made"
        status: pass
    human_judgment: false
  - id: D3
    description: "Staging decision recorded before any staging app existed"
    requirement: "OPS-02"
    verification:
      - kind: other
        ref: "OPS-DIAGNOSIS section 7 row 2026-11-04T19:50:45Z 'Create staging'; first create attempt at 19:51:11Z"
        status: pass
    human_judgment: false
---

# Phase 20 Plan 04: Boulder and the staging decision Summary

**Boulder is running on `0282227` (PHP 8.3.36) with its demo content, and it passes the smoke check 4/4 with linked chatbot sources. Getting there took a fresh install on `8a8fdc8`, a fix for chatbot links that a library update was stripping (PR #35), and two redeploys that kept the data. Tom's staging answer was recorded before staging was created.**

## Performance

- **Started:** 2026-11-04T19:50:45Z (Tom's Boulder and staging answers)
- **Completed:** 2026-11-05T11:53Z (Boulder on 0282227; client-IP check passed after)
- **Tasks:** 3

## Accomplishments

- **Staging answer (Task 2/3):** use the workflow, host `staging.localnodes.xyz`. Carried out in 20-05.
- **Boulder (Task 1), in order:**
  1. **07:48Z:** the old app `bcokg04wc0kk440gw0ooosgw` was deleted with its volumes. Tom accepted the confirmation on the second try.
  2. **07:50 to 07:56Z:** fresh install via `provision-instance.yml` on `8a8fdc8`.
     - **What passed:** dblog on, sender `noreply@demo.localnodes.xyz`, and 'administer consumer access settings' held by administrator only. Mail to reserved demo addresses is dropped: 174 notices, 0 bounces. All 6 indexes are full.
     - **What failed:** chatbot answers named their sources without links.
  3. **Diagnosis:**
     - **Cause:** drupal/ai 1.4's `HostnameFilter` removes every Markdown link whose host is not in `ai.settings:allowed_hosts`, and the default list is empty. Boulder's dblog had 34 "Removed disallowed Markdown link" warnings.
     - **Ruled out:** the Gemini key and the demo content.
     - **Fix:** PR #35, merged as `c777546`.
  4. **08:40Z:** redeployed on `c777546` without a reinstall. Links came back, all pointing at Boulder's own `/node/N` pages, with no new warnings.
  5. **11:49Z:** redeployed on `0282227` (#40 trusted proxies, #41 siwe_login beta7).
     - **Database updates:** none pending.
     - **Smoke:** 4/4.
     - **Client IP:** the orchestrator's check passed over IPv4 and IPv6.
- **Image pin proven.** On every deploy, the container's `.Image` matched the pinned tag's config digest (assumption A4 holds).

## Deviations from Plan

1. **Fresh install instead of booting the March database,** on Tom's word (he said a fresh install was fine there too). Since the old app was deleted, the plan's in-place admin password rotation became the workflow's random password at creation (D2). The `users_field_data.changed` check does not apply.
2. **Image chain.** The plan targeted `809adf9`. Boulder waited for the mail and security fixes and ran `8a8fdc8`, then `c777546`, then `0282227`, each by orchestrator instruction (section 7, 2026-11-05 rows). None of them was smoke-tested on staging first. Each was checked on Boulder itself.
3. **Approval text.** The section 8 rows cite the orchestrator relays and Tom's confirmation prompts, not the planned string "Pre-approved: REQUIREMENTS OPS-01". Nine rows were written without an approval cell. Correction row `2026-11-05T11:58Z` supplies them, so the append-only rule is kept.
4. **Capacity after Boulder** is in the section 8 result cells, and in the section 4 table added on 2026-11-05.

## Issues / Open Items

- **PR #36** (hardens #35: `parse_url` hosts, a round trip through the real HostnameFilter): merged by the orchestrator at 2026-11-05T08:57:24Z as 7cce67c, so it is in the running 0282227 image.
- **Requirements error on every redeploy.** The update step's requirements check reports `[error]` because `../config/sync` does not exist. Cause: site:install creates that directory in the container layer, not a volume, so every redeployed container lacks it (pre-existing, not new on this image). Fix: PR #43 (an empty config/sync folder in the image), in review.
- **Install-log errors also seen on Cascadia's earlier install:** sendmail runs before the SMTP transport exists, and `social_demo` logs "Entity post with uuid ... doesn't exists" ×5. Filed as backlog note `.planning/todos/pending/2026-11-05-fresh-install-log-errors.md`.

## Self-Check: PASSED with recorded deviations

- Boulder revision equals 0282227 (section 2). Smoke 4/4 (section 6).
- Every section 8 Boulder row has an approval, either its own cell or the correction row.
- The section 7 staging row predates the first staging create (19:50:45Z vs 19:51:11Z).
