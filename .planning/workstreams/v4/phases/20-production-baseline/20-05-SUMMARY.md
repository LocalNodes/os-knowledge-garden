---
phase: 20-production-baseline
plan: 05
subsystem: infra
tags: [coolify, staging, provisioning, mail, resend, smtp, gemini, ops]

# Dependency graph
requires: [20-04]
provides:
  - "Staging pxohyvk52ckzqoxlbiloi2qr on staging.localnodes.xyz, created by provision-instance.yml, fresh install on 4cf880a (PHP 8.3.36 in the container)"
  - "Outbound mail fixed at source and proved on staging: compose forwards RESEND_API_KEY (#29), SMTP over smtps:2465 implicit TLS (#30), welcome mail and password reset sent"
  - "Chatbot 500 cause proved: Gemini free-tier quota spent by post-install indexing; empty error text fixed by #31 (real specific_error_messages + dblog)"
  - "Coolify upgraded 4.1.0 -> 4.4.7 by Tom; API contract re-checked (POST /deploy, env messages, FILE_PATH_PATTERN unchanged)"
affects: [20-06, 20-07]

actuals:
  tasks: 2
  commits: "planning, local main: d4b84dd, 5bf889b, aa49abc, 2614b5e, 70d6bd5, 4ba2223, 70097f6, ced995c, 2cb3a76, 9d946da, cec55fc, 6f130c5, ead38bf, 24770c4, 39f524a, 42afc50; repo PRs #28 (b49964b), #29 (1c99c01), #30 (4cf880a), #31 (e311c5d)"

key-files:
  created:
    - .planning/workstreams/v4/phases/20-production-baseline/20-05-SUMMARY.md
    - "(os-knowledge-garden) scripts/ops/tests/compose-env.test.sh (#29)"
    - "(os-knowledge-garden) scripts/ops/tests/install-config.test.sh (#31)"
  modified:
    - .planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md
    - "(os-knowledge-garden) .github/workflows/provision-instance.yml (#28 leading-slash compose location)"
    - "(os-knowledge-garden) docker-compose.yaml (#29 forwards mail variables)"
    - "(os-knowledge-garden) localnodes_platform install hook + settings.php (#29 sender, #30 smtps:2465 DSN, #31 error texts, dblog dependency)"

key-decisions:
  - "ORGANIZER_EMAIL set on staging to Tom's test inbox, replacing the plan's 'no ORGANIZER_EMAIL' (Tom, section 7 2026-11-04T20:03:57Z), to prove the welcome and reset mail"
  - "Staging deleted and recreated on 4cf880a once the mail fix merged (ephemeral policy); Coolify 4.4.7 delete_volumes left five compose named volumes, removed by hand over ssh"
  - "Hetzner blocks outbound 465; implicit TLS on Resend's 2465 chosen over STARTTLS on 587 (opportunistic in Symfony Mailer 6.4.34, Codex P1)"

requirements-completed: []

coverage:
  - id: D1
    description: "Staging created only after Tom's answer, fresh install, random admin password"
    requirement: "OPS-02"
    verification:
      - kind: other
        ref: "Section 8 rows 2026-11-04T20:07:48Z (1c99c01) and 20:47:33Z (4cf880a): '=== FRESH INSTALL COMPLETE ===' at 20:21:26Z and 20:58:03Z; workflow env read-back verified DRUPAL_ADMIN_PASS and IMAGE_TAG"
        status: pass
    human_judgment: false
  - id: D2
    description: "Staging smoke passes with a cited chatbot answer"
    requirement: "OPS-02"
    verification:
      - kind: other
        ref: "Section 6: 1c99c01 PASS 4/4 from 20:35Z (5/5 chatbot runs) after two quota 500s inside the post-install window"
        status: pass
      - kind: other
        ref: "Section 6: 4cf880a chatbot PASS once then 500 x5 (Gemini quota, proved via dblog); no full 4/4 run on 4cf880a recorded"
        status: fail
    human_judgment: true
  - id: D3
    description: "Mail works on a fresh install"
    requirement: "OPS-02"
    verification:
      - kind: other
        ref: "Section 8 2026-11-04T20:58:03Z (welcome mail sent, SMTP authenticates on smtps:2465) and 21:00:57Z (dblog 'Password reset instructions mailed'); inbox delivery is Tom's to confirm"
        status: pass
    human_judgment: true
---

# Phase 20 Plan 05: Staging Summary

**Staging runs on `staging.localnodes.xyz`, installed fresh by the provisioning workflow. Getting it working uncovered four problems, each fixed at source and merged: a compose-path format Coolify 4.1 rejects, mail variables that never reached the container, an SMTP port Hetzner blocks, and empty chatbot error text. Staging passed 4/4 on `1c99c01`. On `4cf880a` it proved mail (welcome and password reset), but the chatbot was held back by the Gemini free-tier quota.**

## Performance

- **Started:** 2026-11-04T19:51:11Z (first create attempt)
- **Completed:** 2026-11-04T21:00:57Z (password-reset proof); PR #31 merged 2026-11-05T01:40Z
- **Tasks:** 2

## Accomplishments

- **Create path fixed (#28).** Coolify 4.1 requires a leading slash in `docker_compose_location`, and the first dispatch failed with a 422 without creating anything.
- **First staging (`y10wk2…`, `1c99c01`):**
  - Install complete. In-container PHP 8.3.36. The pin is honored (`.Image` = config digest).
  - Smoke 4/4 once the post-install quota window passed.
  - Drupal SMTP timed out on port 465. Led to #30.
- **Coolify 4.4.7.** The nightly auto-upgrade had been failing on a GHCR rate limit since 2026-01-01, so Tom ran the upgrade. The API contract the workflow uses is unchanged.
- **Second staging (`pxohyvk…`, `4cf880a`):**
  - **Mail:** SMTP over smtps:2465 authenticates and the welcome mail was sent. The password reset logged a successful send.
  - **Remaining mail errors:** only Resend 550s for demo users' `@example.com` addresses. Later fixed for Boulder and Cascadia by #32 and #33.
- **Chatbot 500s explained:**
  - **Cause:** Gemini quota exceeded, shown by dblog. The body was empty because `group_assistant` had `''` error texts.
  - **Fix:** #31 gives real texts and makes `localnodes_platform` depend on dblog.

## Deviations from Plan

1. **ORGANIZER_EMAIL was set** to Tom's test inbox, on Tom's instruction (section 7, 20:03:57Z). The plan forbade it.
2. **Staging never ran `809adf9`.** It ran `1c99c01` (#28 + #29), then `4cf880a` (#30).
3. **The workflow run "failed" at its 10-minute health deadline** on the first create. The slow SMTP timeouts made the install run long. The install itself completed; the deadline worked as designed.
4. **Coolify delete left five named volumes** (mariadb-data, opensocial-files, opensocial-private, qdrant-data, solr-data). They were removed by hand over ssh under the same approval.
5. **The staging gate was dropped later.** From 2026-11-05 the orchestrator sent images straight to Boulder and Cascadia (8a8fdc8, c777546, 0282227), each checked on the instance. Staging stays on 4cf880a with older drupal/ai and the old Gemini key. Section 5 has the `Staging host:` line saying so.

## Issues / Open Items

- **Staging's fate is Tom's call in 20-07 Task 1:** keep on 4cf880a, redeploy on 0282227, or retire.
- **No full 4/4 run on 4cf880a.** The chatbot kept hitting the free-tier quota. It is not needed for Cascadia any more (see deviation 5).
- **Mail delivery to the inbox** (welcome, reset) is for Tom to confirm.

## Self-Check: PASSED with recorded deviations

- The section 8 create rows cite Tom's section 7 answers. Install markers are quoted. No one-time login link was copied.
- The section 6 PASS row for 1c99c01 carries the 40-hex revision. The `Staging host:` line is in section 5.
- No other deploy or install ran during either staging install. Capacity was measured after the first (section 4, 20:22:49Z).
