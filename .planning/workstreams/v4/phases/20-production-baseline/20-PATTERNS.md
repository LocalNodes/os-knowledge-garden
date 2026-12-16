# Phase 20: Production Baseline - Pattern Map

**Mapped:** 2026-11-03
**Files analyzed:** 4 (1 doc, 1 script, 2 deploy-safety edits on a branch from `origin/main`)
**Analogs found:** 4 / 4 (two are the files themselves, edited in place)

> Ops phase. Most "work" is Coolify MCP calls in the main session, not files. No secret values appear here. Deploy-safety edits (compose, workflow) MUST be made on a branch cut from `origin/main` and merged by Tom via PR (RESEARCH P3). Never push local `main` (ahead 21 / behind 32; `origin/main` has no `.planning/`). Excerpts below are from `origin/main` (`git show origin/main:<path>`).

## File Classification

| New/Modified File | Role | Data Flow | Closest Analog | Match Quality |
|---|---|---|---|---|
| `.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md` (new) | doc / audit log | append-only log | `.planning/gtm/DEMO-AUDIT.md` + RESEARCH Q9 skeleton | role-match |
| `scripts/ops/smoke-instance.sh` (new; commit locally only) | utility (CLI script) | request-response (HTTP probes) | `scripts/install.sh` (CLI conventions) + `provision-instance.yml` "Wait for site" step (curl probe loop) | partial; body given verbatim in RESEARCH lines 397-428 |
| `docker-compose.yaml` (modify, branch off `origin/main`) | config | deploy (image pull) | itself, line 3 | exact |
| `.github/workflows/provision-instance.yml` (modify, branch off `origin/main`) | config / CI | request-response (Coolify REST) | itself, lines 120-207, 283-294 | exact |

## Pattern Assignments

### `OPS-DIAGNOSIS.md` (doc, append-only log)

**Analog:** `.planning/gtm/DEMO-AUDIT.md` (tracked). Copy its voice: dated header line, a "Short answer" paragraph, a "How this was checked" bullet list stating what was read-only vs changed, then tables.

```markdown
# What LocalNodes can demo today
Checked 2026-11-03.
**Short answer:** ...
## How this was checked
- **Live site, from outside.** ... I didn't log in or change anything.
- **Coolify (the hosting dashboard), read-only.** ...
## Live instances
| Site | State |
|---|---|
| cascadia.localnodes.xyz | Up, healthy |
| app.localnodes.xyz | Down (503 error) |
```

**Section skeleton** (RESEARCH lines 321-336, use verbatim): §1 Instance inventory, §2 Image identity, §3 app.localnodes.xyz, §4 VPS capacity, §5 Recommendation, §6 Smoke results, §7 Decisions, §8 Action log (append-only) with columns `UTC time | Action | Target (name / uuid) | Image tag + index digest + revision | Mechanism | Approval relied on | Result`.

Rules: created as Task 1 of Plan 1 before any boot; one §8 row written immediately after each action; never paste env values, tokens, passwords, one-time login URLs or whole deployment logs (entrypoint.sh:177 echoes a login URL). Quote only `=== FRESH INSTALL COMPLETE ===` / `=== EXISTING INSTALL READY ===` and pull digests.

---

### `scripts/ops/smoke-instance.sh` (utility, request-response)

**Primary source:** RESEARCH.md lines 397-428 give the full script. Use it as-is.

**Header/arg convention analog:** `scripts/install.sh` lines 1-25 (only tracked file in `scripts/`):
```bash
#!/usr/bin/env bash
#
# LocalNodes Platform Install Script
#
# Usage:
#   ./scripts/install.sh --demo=cascadia        # Install with Cascadia demo
#
set -euo pipefail

for arg in "$@"; do
  case $arg in
    --demo=*) DEMO="${arg#*=}"; shift ;;
  esac
done
```
Deviation: the smoke script uses `set -uo pipefail` (no `-e`) on purpose, so every check runs and failures add up in `FAIL`; exit code = `$FAIL`. Keep the usage comment block like install.sh's.

**Probe-loop analog:** `.github/workflows/provision-instance.yml` (origin/main) lines 265-281:
```bash
HTTP_CODE=$(curl -so /dev/null -w '%{http_code}' "https://$FQDN/user/login" 2>/dev/null || echo "000")
```
The smoke script goes further: it checks body markers (`"assistant_id":"group_assistant"` on home, `Solstice Gathering` for `/search/all/solstice`, `No results found` for the nonsense query), and runs the deepchat session -> CSRF token -> POST `/api/deepchat?token=` loop while `should_continue` (continuation text `dummy_loading`). Print the first 300 bytes of the body on failure (Cloudflare 5xx pages). Pitfall P14: chatbot can false-fail right after a fresh install (vector index not built yet), so retry after indexing.

---

### `docker-compose.yaml` (config, image pin)

**Analog:** itself, origin/main lines 2-4 and the `${VAR:-default}` convention used throughout (lines 7-25):
```yaml
  opensocial:
    image: ghcr.io/localnodes/os-knowledge-garden:latest
    pull_policy: always
    environment:
      DB_NAME: ${DB_NAME:-opensocial}
      DEMO_MODULE: ${DEMO_MODULE:-localnodes_demo}
      DRUPAL_ADMIN_PASS: ${DRUPAL_ADMIN_PASS:-admin}
```
Change: line 3 -> `image: ghcr.io/localnodes/os-knowledge-garden:${IMAGE_TAG:-latest}` (keep `pull_policy: always`). Coolify auto-creates an env var for each `${VAR:-default}`. Per instance set `IMAGE_TAG=<sha7>`. Verify A4 after the first deploy with `docker inspect` `.Config.Image` / revision label. Optional: the `DRUPAL_ADMIN_PASS:-admin` default (line 24) is weak. Flag it, but provisioning should always set a random value.

---

### `.github/workflows/provision-instance.yml` (CI, Coolify REST)

**Analog:** itself (origin/main). Three edits:

1. **Admin password** (line 176) currently hard-codes a literal password in a PUBLIC repo. Copy the random-secret pattern from lines 180-182 of the same file:
```bash
update_env "DB_PASSWORD" "$(openssl rand -hex 16)"
update_env "DB_ROOT_PASSWORD" "$(openssl rand -hex 16)"
update_env "DRUPAL_HASH_SALT" "$(openssl rand -hex 32)"
```
-> generate `ADMIN_PASS=$(openssl rand -hex 16)`, `echo "::add-mask::$ADMIN_PASS"`, then `update_env "DRUPAL_ADMIN_PASS" "$ADMIN_PASS"`.
2. **Summary** (line 294, `| **Admin Login** | admin / <literal> |`): replace with text saying the password is stored in Coolify env (never print it to `$GITHUB_STEP_SUMMARY`).
3. **Deploy call** (lines 204-219): GET returns 405 on Coolify >= 4.2. Current:
```bash
# Deploy endpoint is GET /deploy?uuid=...&force=true (not POST /applications/{uuid}/deploy)
RESPONSE=$(curl -s "$COOLIFY_API/deploy?uuid=$APP_UUID&force=true" \
  -H "Authorization: Bearer ${{ secrets.COOLIFY_API_TOKEN }}" \
  -H "Accept: application/json")
DEPLOY_UUID=$(echo "$RESPONSE" | jq -r '.deployments[0].deployment_uuid // empty')
```
-> add `-X POST` (same query string), update the comment, and keep the `.deployments[0].deployment_uuid` parse and the `::error::` exit block. Optional: add `update_env "IMAGE_TAG" "${GITHUB_SHA::7}"` (or a workflow input) next to line 174 so new instances get pinned.

## Shared Patterns

### Approval gate + log (applies to every boot/deploy/create/delete task)
Source: RESEARCH lines 109-112. `checkpoint:decision gate="blocking-human"` with no `auto_select` before staging creation, Cascadia changes, retirements. Plans are `autonomous: false`. Boulder boot is pre-approved (OPS-01) but still gets logged. One OPS-DIAGNOSIS §8 row per action.

### Coolify access
MCP tools (`mcp__coolify__*`) in the main session only; raw curl only inside the CI workflow. Set `docker_compose_domains` at creation. UUIDs change on recreate (look them up). Get `get_version` first.

### Image identity
RESEARCH lines 186-203: record tag + index digest + `org.opencontainers.image.revision` (`docker inspect --format ... {{index .Config.Labels "org.opencontainers.image.revision"}}`).

### Secret hygiene
Mask with `::add-mask::` in CI; never write values into planning docs; leave `ORGANIZER_EMAIL` unset on staging (it logs a login URL).

## No Analog Found

| File | Role | Data Flow | Reason |
|---|---|---|---|
| (none fully) | | | The smoke script's deepchat CSRF loop has no repo analog besides `deepchat-init.js:286-310`. Use the RESEARCH script verbatim. |

## Metadata

**Analog search scope:** `scripts/`, `.github/workflows/`, `docker-compose.yaml` (origin/main), `.planning/gtm/`
**Files scanned:** 5
**Tracked check:** `scripts/install.sh`, `.planning/gtm/DEMO-AUDIT.md`, compose and workflow are git-tracked
