---
phase: 20-production-baseline
plan: 01
subsystem: infra
tags: [coolify, ghcr, smoke-test, bash, ops, traefik, cloudflare]

# Dependency graph
requires: []
provides:
  - "scripts/ops/smoke-instance.sh: anonymous smoke check (home, search hit/miss, deepchat answer with sources; --no-chat for production)"
  - "scripts/ops/image-identity.sh: GHCR tag -> index, amd64 and config digests plus the org.opencontainers.image.revision label, no credentials"
  - "OPS-DIAGNOSIS.md: sections 1-3 filled from Coolify and registry data, section 4 and 5 started, section 8 (append-only action log) ready"
  - "Finding: Coolify 4.1.0 (below the 4.2 GET->POST change); no app claims app.localnodes.xyz; Coolify has no deployment records; no push route from GitHub to the four os-knowledge-garden apps"
affects: [20-02, 20-03, 20-04, 20-05, 20-06, 20-07, 24]

# Actuals (#2632)
actuals:
  tokens: 5580
  tasks: 2
  commits: 2

# Tech tracking
tech-stack:
  added: []
  patterns:
    - "Ops scripts live in scripts/ops/ with an install.sh-style usage header"
    - "Smoke checks assert on body markers, not just status codes, and print the first 300 bytes on FAIL (Cloudflare 5xx pages)"
    - "Image identity = tag + index digest + 40-hex revision label, read anonymously from GHCR"

key-files:
  created:
    - scripts/ops/smoke-instance.sh
    - scripts/ops/image-identity.sh
    - .planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md
  modified: []

key-decisions:
  - "Phase 20 runs inline in the main session (interactive mode): only the main session has mcp__coolify__*; Tom chose Execute at the 20-01 menu"
  - "Auto-deploy flag is UNKNOWN (not exposed by the API); the merge gate for 20-02 rests on the push route instead: Public GitHub source and 0 repo webhooks, re-checked at merge time"
  - "Cascadia's running image stays UNVERIFIED (Coolify keeps no deployment records); 8d03591 stays an assumption for plan 20-03"
  - "The VPS public IP is referenced, not repeated, in OPS-DIAGNOSIS (the origin sits behind Cloudflare); it matches the Host vps alias already in 20-RESEARCH.md"

patterns-established:
  - "OPS-DIAGNOSIS section 8 is append-only: one row per boot, deploy, create, delete, password rotation or backup, written before the next action"
  - "Every MCP read that returns nothing is recorded as UNKNOWN with the reason, never inferred"

requirements-completed: [OPS-01]

coverage:
  - id: D1
    description: "smoke-instance.sh GET checks pass on Cascadia and fail on an unrouted host"
    requirement: "OPS-01"
    verification:
      - kind: other
        ref: "bash scripts/ops/smoke-instance.sh cascadia.localnodes.xyz --no-chat (exit 0: PASS home, PASS search hit 'solstice', PASS search miss)"
        status: pass
      - kind: other
        ref: "! bash scripts/ops/smoke-instance.sh zzz-nope.localnodes.xyz --no-chat (FAIL lines with code=503, exit 1)"
        status: pass
    human_judgment: false
  - id: D2
    description: "image-identity.sh resolves a tag to its digests and revision, and fails on a missing tag"
    requirement: "OPS-01"
    verification:
      - kind: other
        ref: "bash scripts/ops/image-identity.sh 8d03591 | grep -q 'revision=8d035914568fd8be3089a7228b3bc4d6705ce5b9' (index sha256:08cb6c8e...)"
        status: pass
      - kind: other
        ref: "! bash scripts/ops/image-identity.sh zz-no-such-tag (exit 2)"
        status: pass
    human_judgment: false
  - id: D3
    description: "OPS-DIAGNOSIS.md structure and secret hygiene: eight sections, Coolify version, six inventory ids, Cascadia identity row, one Verdict line, auto-deploy line, no secret-shaped values, no action-log rows"
    requirement: "OPS-01"
    verification:
      - kind: other
        ref: "20-01-PLAN.md Task 1 and Task 2 <verify> commands (heading, row and line greps)"
        status: pass
      - kind: other
        ref: "secret-shape grep from 20-01-PLAN.md Task 2 <verify> (prints nothing)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Diagnosis findings Tom acts on: the Coolify inventory, the app.localnodes.xyz verdict and recommendation, Cascadia's unverified image, and the auto-deploy evidence for the 20-02 merge gate"
    requirement: "OPS-01"
    verification: []
    human_judgment: true
    rationale: "The greps prove structure, not that the findings are right or that Tom accepts the recommendation; the data comes from live Coolify, GitHub and registry reads at one point in time."
  - id: D5
    description: "smoke-instance.sh chatbot check (deepchat session, CSRF token, should_continue loop, Sources and links)"
    verification: []
    human_judgment: true
    rationale: "Not run in 20-01 by design (no chatbot POST to Cascadia in this plan). It is first exercised against Boulder or staging in plans 20-04 and 20-05."

# Metrics
duration: 10min
completed: 2026-11-04
status: complete
plan_head_before: 072eb08aedcab4dac4f8c27b560f3d445bfb1f37
---

# Phase 20 Plan 01: Production read path and diagnosis Summary

**Two ops scripts (anonymous smoke check, GHCR image identity) and an OPS-DIAGNOSIS.md built from live Coolify data: Coolify 4.1.0 runs six apps (only Cascadia up), nothing claims app.localnodes.xyz (the 503 is the Traefik wildcard fallback), Coolify keeps no deployment records, and GitHub has no push route to the four os-knowledge-garden apps.**

## Performance

- **Duration:** 10 min (task work; orientation and reading before this ran about 10 more minutes)
- **Started:** 2026-11-04T07:50:06Z
- **Completed:** 2026-11-04T08:00:14Z
- **Tasks:** 2
- **Files modified:** 3 (all created)

## Accomplishments

- `scripts/ops/smoke-instance.sh` passes on Cascadia (home, search hit `solstice`, search miss) and fails with code 503 on a made-up host. This is the check every later boot, create and upgrade in Phase 20 is judged by.
- `scripts/ops/image-identity.sh` turns a GHCR tag into its index, amd64 and config digests plus the commit revision, with no credentials. `latest` is the same image as origin/main `9b8e2a1`. The March tag `8d03591` resolves to its known revision and is 100 commits behind origin/main.
- OPS-DIAGNOSIS.md (sections 1-3, plus parts of 4 and 5) records:
  - **Inventory:** six Coolify apps across two projects, with domains read from `docker_compose_domains`. Only Cascadia is running. Boulder, Portland, localnodes-dev and `live` all went offline in the same two minutes on 2026-06-28.
  - **app.localnodes.xyz:** no app claims it, and a made-up host gets the identical 503. Nothing to fix. A fallback redirect is optional, and Tom decides in 20-07.
  - **Auto-deploy:** the flag can't be read through the API. The evidence that a merge can't redeploy anything is the Public GitHub source plus 0 repo webhooks.
  - **Cascadia's image:** UNVERIFIED, because Coolify has no deployment records to read a pull digest from.
- The access model is proven on day one: `mcp__coolify__*` answers in this session (Coolify 4.1.0, MCP server 3.9.0).

## Task Commits

Each task was committed atomically:

1. **Task 1: End-to-end read path (smoke script, image identity, Coolify version, OPS-DIAGNOSIS skeleton)** - `10c2c44` (feat)
2. **Task 2: Coolify inventory, Cascadia's deployed image, app.localnodes.xyz owner (read-only)** - `ba1fd0c` (docs)

**Plan metadata:** recorded in the `docs(20-01): complete ...` commit that adds this file.

## Files Created/Modified

- `scripts/ops/smoke-instance.sh`: anonymous smoke check; `--no-chat` in any position; exit 0 all PASS, 1 any FAIL, 2 bad usage
- `scripts/ops/image-identity.sh`: GHCR tag to index/amd64/config digests, revision and created labels; exit 2 missing tag, 3 no amd64 manifest
- `.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md`: the Phase 20 diagnosis and the append-only action and approval log

## Decisions Made

- **Ran inline in the main session.** Tom invoked `/gsd-execute-phase 20` without `--interactive`. The plan itself says this phase must run inline, because only the main session has the Coolify MCP tools (a gsd-executor subagent would halt at the Task 1 precondition). Tom confirmed execution at the per-plan menu.
- **Committed on local `main`**, as the plan states (`branching_strategy: none`; the workflow warns that `main` is protected but does not refuse). Nothing was pushed, and `origin/main` is still `9b8e2a1` after both commits.
- **Auto-deploy evidence for 20-02.** Coolify's API returns no auto-deploy key. So the flag stays UNKNOWN, and the merge gate rests on the push route instead: source `Public GitHub` (id 0, no GitHub App) and 0 webhooks on `LocalNodes/os-knowledge-garden`. 20-02 should re-run that count right before the merge.
- **Server IP referenced, not repeated.** `diagnose_server` shows the VPS public IPv4, which matches the `Host vps` SSH alias already noted in 20-RESEARCH.md Q1. The doc points at that note instead of copying the address, because the origin sits behind Cloudflare.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Project column needed an extra read**
- **Found during:** Task 2
- **Issue:** `get_application` returns only `environment_id`, not the project.
- **Fix:** Mapped it with `environments` list for both projects (24 = LocalNodes, 12 = New Project). Read-only.
- **Files modified:** OPS-DIAGNOSIS.md
- **Committed in:** `ba1fd0c`

**2. [Rule 2 - Missing Critical] Auto-deploy flag not exposed, so the push route was checked instead**
- **Found during:** Task 2
- **Issue:** Plan 20-02's merge gate depends on auto-deploy being off, but `get_application` has no auto-deploy key.
- **Fix:** Recorded the flag as UNKNOWN (plan rule). Added read-only evidence: `github_apps` list (id 0 = Public GitHub, `is_public: true`), and `gh api repos/<repo>/hooks` counts (0 on both repos).
- **Files modified:** OPS-DIAGNOSIS.md
- **Committed in:** `ba1fd0c`

**3. [Rule 2 - Missing Critical] Confirmed a side effect of a plan-mandated call**
- **Found during:** Task 2
- **Issue:** `diagnose_server` replied `Validation started.`, so it runs Coolify's server validation.
- **Fix:** Read the server back with `get_server`: `is_validating: false`, no validation logs, settings unchanged since 2026-04-24. Recorded this under "How this was checked".
- **Files modified:** OPS-DIAGNOSIS.md
- **Committed in:** `ba1fd0c`

**4. Minor script additions beyond the spec**
- `smoke-instance.sh` exits 2 with a usage line when no host is given, and reports a FAIL (not a crash) if `jq` is missing for the chatbot check.
- `image-identity.sh` exits 1 with a message on a missing argument or a failed token, manifest or config read.
- Both are written for macOS bash 3.2 (no empty-array expansion under `set -u`).

---

**Total deviations:** 4 (1 blocking, 2 missing-critical, 1 minor script hardening). **Impact on plan:** all reads stayed read-only, and nothing in Coolify or production changed. The extra evidence makes the 20-02 merge gate checkable.

## Issues Encountered

- **No deployment history in Coolify.** All six `list_for_app` calls returned `count: 0`, and `list_deployments` returned nothing. So "Last deploy" is UNKNOWN for every app, and Cascadia's image could not be read from a deploy log. The plan's fallback path was used: Revision `UNVERIFIED - needs shell (plan 20-03)`.
- **Another session committed to `main` mid-plan.** `d1f6081 docs: cross-AI review for phase 19` landed between the two task commits. No files overlap. The plan's commit count comes from the evaluation-scope resolver (2 commits), not from `plan_head_before..HEAD` (which would also count `d1f6081`).

## User Setup Required

None - no external service configuration required.

## Next Phase Readiness

- **20-02 (deploy-safety PR):**
  - Coolify is 4.1.0, below 4.2, so the CI workflow's GET deploy call still works today. Whether 4.1.0 accepts POST is UNVERIFIED; check it before switching.
  - The merge gate: auto-deploy is UNKNOWN, there is no push route (0 webhooks), and the count is re-checked at merge.
- **20-03 (shell access and capacity):**
  - Coolify's reported server IP matches the `Host vps` alias, so ask Tom whether that alias reaches this box.
  - If no shell is available, Coolify's Sentinel metrics (on, 7 days of history) show CPU and memory in the UI.
  - Cascadia's revision, and whether it is `8d03591`, are settled there.
- **Not exercised yet:** the smoke script's chatbot branch (by design). It is first run against Boulder or staging in 20-04 and 20-05.

## Self-Check: PASSED

- Key files exist: `scripts/ops/smoke-instance.sh`, `scripts/ops/image-identity.sh`, `.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md`.
- Plan commits on this branch (evaluation-scope): `10c2c44`, `ba1fd0c`.
- Task 1 `<verify>` (4 commands) and Task 2 `<verify>` (2 commands): all PASS. All acceptance criteria re-run: PASS.
- Plan `<verification>`:
  - Cascadia smoke exit 0, and the made-up host exit 1.
  - The March tag resolves to `8d035914568fd8be3089a7228b3bc4d6705ce5b9`.
  - Eight headings, Coolify version, six inventory ids, Cascadia identity row, Verdict line and auto-deploy line are all present.
  - The secret-shape grep prints nothing, and section 8 has 0 data rows.
- `git ls-remote` origin/main is unchanged (`9b8e2a187e8e24eb0e63d6846d0b2387df66d802`).

---
*Phase: 20-production-baseline*
*Completed: 2026-11-04*
