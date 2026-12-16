---
phase: 20-production-baseline
plan: 02
subsystem: infra
tags: [coolify, ghcr, github-actions, docker-compose, security, php2shell, ops]

# Dependency graph
requires: [20-01]
provides:
  - "docker-compose.yaml pins the app image per instance: ${IMAGE_TAG:-latest} (unset or empty means latest; rollback = set IMAGE_TAG to an older sha7 and redeploy)"
  - "provision-instance.yml: optional image_tag input (validated before any Coolify mutation), random per-run admin password (masked, read back before deploy), POST /deploy (works on 4.1, required on 4.2+), every input via env:, hard-failing env writes, verified duplicate cleanup, failing deploy and health deadlines"
  - "scripts/ops/tests/provision-workflow.test.sh: 47 mocked-HTTP tests that run the workflow's real run: blocks against a fake curl"
  - "VERIFIED IMAGE: GHCR 809adf9 (PR #26 merge, contains PR #27), PHP_VERSION 8.3.36, index sha256:fe01159234a0618170a84889cb8dd3b4cc30bcb5d24034b4ad97eaf6e8b7ef1e, revision 809adf9794362a456dd77819a7442d9e5a2d58be; latest = same index digest"
  - "Hard requirement recorded: no instance starts or deploys on PHP < 8.3.36 (PHP2Shell); Cascadia stopped"
affects: [20-03, 20-04, 20-05, 20-06, 20-07]

actuals:
  tasks: 3
  commits: 4 (repo, on ops/deploy-safety) + 9 (planning, local main)

tech-stack:
  added: []
  patterns:
    - "GitHub Actions: no ${{ }} inside run: blocks; inputs and secrets reach the shell via env: only"
    - "Coolify env writes: PATCH, POST only on 'Environment variable not found.', bounded 409 retry, then read the value back before deploy"
    - "Workflow tests extract run: blocks with Ruby's YAML parser and run them under bash -eo pipefail with a fake curl on PATH; each fix is mutation-checked"

key-files:
  created:
    - "(os-knowledge-garden) scripts/ops/tests/provision-workflow.test.sh"
    - "(os-knowledge-garden) scripts/ops/tests/fake-curl.py"
    - .planning/workstreams/v4/phases/20-production-baseline/20-02-SUMMARY.md
  modified:
    - "(os-knowledge-garden) docker-compose.yaml"
    - "(os-knowledge-garden) .github/workflows/provision-instance.yml"
    - .planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md

key-decisions:
  - "VERIFIED IMAGE must contain both PR #26 and PR #27 and read PHP_VERSION >= 8.3.36 (PHP2Shell); 809adf9 qualifies"
  - "Three Codex review rounds on PR #26 were fixed before merge (script injection, hard-failing env writes, early tag validation; DELETE and curl-exit checks; deploy and health deadlines, final dedup read-back)"
  - "COOLIFY_API_TOKEN needs read:sensitive for the new read-back, or provisioning fails closed; not verified (precondition for 20-05)"

patterns-established:
  - "Every PR review round is recorded as a section 7 row with the new head SHA"

requirements-completed: []

coverage:
  - id: D1
    description: "Per-instance image pin and safe provisioning workflow merged to origin/main"
    requirement: "OPS-02"
    verification:
      - kind: other
        ref: "gh pr view 26: MERGED as 809adf9794362a456dd77819a7442d9e5a2d58be; git ls-remote origin refs/heads/main = 809adf9"
        status: pass
      - kind: other
        ref: "bash scripts/ops/tests/provision-workflow.test.sh on d69ad67: passed 47, failed 0; mutation checks caught every removed guard"
        status: pass
    human_judgment: false
  - id: D2
    description: "VERIFIED IMAGE recorded, with PHP >= 8.3.36"
    requirement: "OPS-03"
    verification:
      - kind: other
        ref: "bash scripts/ops/image-identity.sh 809adf9 | grep -q revision=809adf9794362a456dd77819a7442d9e5a2d58be; latest has the same index digest"
        status: pass
      - kind: other
        ref: "GHCR config blob sha256:df3460a7... PHP_VERSION = 8.3.36; Dockerfile at 809adf9 FROM php:8.3.36-cli / php:8.3.36-apache"
        status: pass
    human_judgment: false
---

# Phase 20 Plan 02: Deploy-safety PR and verified image Summary

**PR #26 (per-instance image pin, random admin password, POST deploy) merged as `809adf9` after three Codex review rounds. That build also contains PR #27's PHP 8.3.36 base images, so `809adf9` is the VERIFIED IMAGE (PHP 8.3.36). Nothing was deployed in this plan.**

## Performance

- **Started:** 2026-11-04T08:10:05Z
- **Completed:** see the plan-completion commit (wall time spans Tom's merge waits)
- **Tasks:** 3 (Task 2 was the blocking-human merge)

## Accomplishments

- **Compose image pin:** `image: ghcr.io/localnodes/os-knowledge-garden:${IMAGE_TAG:-latest}`, with `pull_policy: always` kept. An instance is pinned by setting `IMAGE_TAG` in its Coolify env.
- **Provisioning workflow:**
  - **Image pin:** optional `image_tag` input.
  - **Admin password:** random per run and masked, instead of the published default.
  - **Deploy call:** POST `/deploy`.
  - **Review fixes:** all three Codex rounds are closed (details under Decisions).
- **Tests:** 47 mocked-HTTP tests run the workflow's real `run:` blocks.
- **VERIFIED IMAGE `809adf9`:**
  - Index sha256:fe011592…, config sha256:df3460a7…, revision 809adf97…
  - `latest` has the same index digest.
  - PHP 8.3.36, read from the image config.

## Task Commits

1. **Task 1: deploy-safety branch and PR:** `e8c9b61` on `ops/deploy-safety`, PR #26 opened (OPS-DIAGNOSIS `777aef8`)
   - Review round 1: `66396f8`. Round 2: `24ceeae`. Round 3: `d69ad67`.
   - Each round is recorded in OPS-DIAGNOSIS: `1cddb3a`, `f03e31d`, `fbba646`.
2. **Task 2: Tom merges:** PR #26 merged as `809adf9` (PR #27 merged earlier as `0f69209`). PHP2Shell record: `deee999`.
3. **Task 3: verified image:** `c478ce7`

## Decisions Made

- **PHP2Shell changed the target.** Tom stopped Cascadia (PHP 8.3.31) and merged PR #27. The VERIFIED IMAGE therefore had to contain both PRs and read PHP_VERSION >= 8.3.36. No instance starts below that (OPS-DIAGNOSIS section 5).
- **Codex review rounds:**
  - Round 1: script injection closed (no `${{ }}` in `run:`), env writes fail hard with a read-back of the password and pin, and `image_tag` is validated before any mutation.
  - Round 2: DELETE status and curl exit status are checked.
  - Round 3: the deploy and health deadlines fail the run, and dedup reads back once more after the last delete round.

## Deviations from Plan

1. **Compose comment inline.** Acceptance required the image on line 3 and `pull_policy` on line 4, so the explanation sits as an inline comment on line 3.
2. **Worktree cut with `--no-track`**, so the branch never tracked `origin/main`.
3. **Auth gate.** The first push was refused because the gh token lacked the `workflow` scope. Tom refreshed it.
4. **VERIFIED IMAGE definition tightened** to require PR #27 (PHP2Shell), on Tom's instruction.
5. **Scope grew through review.**
   - **What changed:** the whole workflow was hardened (all inputs via env:, jq/printf, callbacks, summary), not only the lines this plan touched, and a test suite was added.
   - **Why:** Codex P1 findings on pre-existing code that defeated the new password secrecy.
   - **Bug found along the way:** subdomain validation accepted multi-line values, which could inject into `GITHUB_ENV`. Fixed.
6. **actionlint** was run by the orchestrator, not this session: the Docker and `go run` attempts were denied here.
7. **Worktree found detached** at `24ceeae` (same commit as the branch, clean) at the start of round 3. It was switched back to the branch, with no file changes.

## Issues / Open Items

- **CI token permission:** `COOLIFY_API_TOKEN` must have Coolify `read:sensitive` before the first real `provision-instance.yml` dispatch (20-05). It is not verified.
- **PHP inside a container:** 8.3.36 is confirmed from the image config only. Confirming it inside a running container happens on staging (20-05).
- **Requirements:** OPS-02 and OPS-03 are not complete. Staging (20-05) and Cascadia (20-06) close them.

## Self-Check: PASSED

- `gh pr list --head ops/deploy-safety --state merged`: merge commit 809adf9794362a456dd77819a7442d9e5a2d58be. `image-identity.sh 809adf9` revision matches, and the revision is in OPS-DIAGNOSIS.
- Section 2 has exactly one `VERIFIED IMAGE` row.
- `git worktree list` no longer shows `../os-knowledge-garden-deploy-safety`. The local branch ref is kept.
- Section 8 has no new rows from this plan. The only row is the Cascadia stop, done by Tom's session and logged as such.
- `git ls-remote origin refs/heads/main` = 809adf9. Local `main` was never pushed.
