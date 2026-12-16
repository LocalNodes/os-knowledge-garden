# Phase 20: Production Baseline - Research

**Researched:** 2026-11-03 (probes ran 2026-11-04 ~06:00-06:40 UTC)
**Domain:** Operations: Coolify v4 (self-hosted) + GHCR image identity + Cloudflare-fronted Traefik + Drupal/Open Social container lifecycle
**Confidence:** MEDIUM. Repo, registry, DNS and public HTTP facts are HIGH (probed this session). Anything that needs the Coolify API or the VPS shell is unverified, because this researcher had neither (see Q1).

<user_constraints>
## User Constraints (no CONTEXT.md; source: orchestrator `<session_decisions>`, ROADMAP Phase 20, REQUIREMENTS OPS-01..03)

### Locked Decisions
- Tom chose to plan **without** a CONTEXT.md. The defaults below are locked by the ROADMAP:
  - Boot a **staging instance on current `main`** plus **Boulder** (for the later two-node work).
  - Leave **Portland** and **localnodes-dev** stopped.
  - Change **Cascadia only after Tom's explicit OK**.
- REQUIREMENTS out-of-scope row: "Restarting or deploying production without Tom's OK | Brief rule; OPS-02/03 carry an explicit approval step".
- OPS-01: "Booting a stopped instance is pre-approved by Tom (2026-11-03) and logged."
- Every boot and deploy is logged in `OPS-DIAGNOSIS.md` with the time and the approval it relied on (ROADMAP SC4).

### Claude's Discretion (open calls the plan must turn into explicit decision checkpoints)
- Whether Cascadia keeps its existing database (in-place redeploy) or gets a fresh install (or a backup-first variant).
- What domain staging uses.
- (Raised by this research) Which mechanism creates staging; whether to land a small deploy-safety change on `origin/main` first (image pinning, Coolify 4.2 POST fix, admin password); what "current main" means given that local `main` and `origin/main` have diverged.

### Deferred Ideas (OUT OF SCOPE)
- Retiring any instance without Tom's decision. Touching Cascadia without Tom's OK.
- Anything web3 on hosted instances (Phase 19 must land first; `WEB3_ENABLED` stays off).
- Contacting communities or third parties (Tom does all outreach).
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description (verbatim from REQUIREMENTS.md:28-30) | Research Support |
|----|-------------|------------------|
| OPS-01 | "A written diagnosis confirms which instances Tom stopped on purpose (Boulder, Portland, localnodes-dev), finds why app.localnodes.xyz returns 503, records VPS capacity, and recommends which to boot. Booting a stopped instance is pre-approved by Tom (2026-11-03) and logged." | §App.localnodes.xyz finding (503 is Coolify's proxy fallback, same as any unknown subdomain); §VPS capacity (SSH target is stale, needs Tom); §OPS-DIAGNOSIS.md shape; §Access model |
| OPS-02 | "A staging instance runs the current `main` image, with the deployed image tag recorded, and passes a smoke check (home, search, chatbot answer with sources). It's created only with Tom's OK." | §Image identity (tag vs digest vs revision label); §Staging creation options; §Smoke check spec + script; §Approval wording conflict |
| OPS-03 | "With Tom's OK, Cascadia is moved off its March build onto the verified image, and each dead instance is restarted or retired as Tom decided." | §Cascadia upgrade paths A/B/C with rollback; §Cascadia content probe (18 nodes = demo only; 17 users vs 13 expected); §Retire options |
</phase_requirements>

## Project Constraints (from CLAUDE.md)

- Config source of truth is module `config/install` / `config/optional`. **Never** `hook_update_N()` for config, **never** `drush config:set` hacks in `docker/entrypoint.sh`, **never** `drush deploy` / `config:import`. [CITED: CLAUDE.md]
- Fresh install = `site:install social` -> `drush en localnodes_platform` -> `drush cr`. Redeploy of an existing install = `drush updatedb -y && drush cr` only. [CITED: CLAUDE.md; VERIFIED: docker/entrypoint.sh:56-80, 204-214]
- "To apply config changes: deploy fresh (wipe DB volumes)". This is the project's own default answer for config drift, and it matters for the Cascadia decision. [CITED: CLAUDE.md "Deployment"]
- Single Docker image for all instances; `DEMO_MODULE` selects content at runtime. [CITED: CLAUDE.md]
- Web3 is opt-in via `WEB3_ENABLED=true` (default off). [VERIFIED: docker/entrypoint.sh:84 `if [ "${WEB3_ENABLED:-false}" = "true" ]; then`]
- User memory rules: in interactive sessions use Coolify **MCP** tools; raw curl against the Coolify API is for CI only. Coolify `POST /applications/{uuid}/deploy` 404s. Always Applications, never Services. [CITED: Tom's MEMORY.md as relayed by orchestrator]

**Project skill `localnodes-coolify-deploy` is partly STALE (flag for planner):** its "Entrypoint Design" and "Config Updates on Existing Installs" sections still say both paths run `drush deploy` and that `config/sync/` is the source of truth. That contradicts CLAUDE.md and the current entrypoint (`docker/entrypoint.sh:207-211` explicitly says "We intentionally do NOT run `config:import`"). Follow CLAUDE.md; use the skill only for the parts still true (env var table, demo plugin prefixes, CI/deploy race, `docker_compose_domains` at creation). Its "Remote Debugging via SSH" host (`<old-ssh-login>`) is also stale, see below. [VERIFIED: .claude/skills/localnodes-coolify-deploy/SKILL.md read this session]

## Summary

Four findings change how this phase should be planned.

1. **Nothing Bash-only can reach the box.** The SSH target in memory and in the skill, `<old-ssh-login>`, now points to **Vercel**: the apex resolves to `216.198.79.1` (whois `OrgName: Vercel, Inc`) and serves `server: Vercel`. A BatchMode SSH attempt timed out. Every `*.localnodes.xyz` name, including a made-up one, is a Cloudflare-proxied wildcard, so the VPS origin IP can't be found from DNS. No Coolify token is in the local env. So gsd-executor (Bash/gh/curl only) **cannot** list apps, read container images, measure the VPS, boot, deploy or retire anything. Those steps must run in the top-level session, which has `mcp__coolify__*`, or be done by Tom. The cleanest mechanism is `/gsd-execute-phase 20 --interactive`, which runs plans inline in the main session (execute-phase.md:291). [VERIFIED: dig/whois/ssh/printenv probes]
2. **"Current `main`" is ambiguous. The thing that actually exists is `origin/main` = `9b8e2a1` (2026-09-12) = GHCR `:latest` = index digest `sha256:60bc6af82ea7…`.** Local `main` has diverged: it is 21 commits ahead (all of Phase 18's composer/lock/patch work, unpushed) and 32 behind (Sept "seat" work that also **moved `.planning/` to `docs/planning-archive/`** on origin). The image staging would verify therefore does **not** contain Phase 18. Any push to `main` rebuilds `:latest` (build-image.yml has no paths filter), which moves the digest under a running verification. The plan must pin a digest or sha tag, not `latest`. [VERIFIED: git rev-list, git ls-remote, GHCR registry API]
3. **app.localnodes.xyz's 503 is not specific to app.localnodes.xyz.** It returns `HTTP/2 503`, body `no available server`, which is Traefik's response. A made-up host (`zzz-nope.localnodes.xyz`) returns the **identical** response, and so do `boulder.`, `staging.` and Cascadia's UUID host. Coolify documents this as the server proxy fallback for "unknown domains or unavailable resource routes, including stopped… resources". From outside you can't tell "a stopped app claims it" from "nothing claims it". Only Coolify data (each app's `docker_compose_domains`/`fqdn`) can decide that. `app` is on the v2.0 onboarding app's reserved-subdomain list. [VERIFIED: curl; CITED: coolify.io/docs/core/networking/proxy/maintenance-and-error-pages; VERIFIED: localnodes-onboarding/server/api/check-subdomain.get.ts:12-15]
4. **The Cascadia in-place upgrade is lower-risk than feared, but it skips one real fix.** `composer.json`, `composer.lock` and `patches/` are byte-identical between `8d03591` (the last build before Cascadia was provisioned on 2026-03-02) and `origin/main`. So `drush updatedb` should find nothing contrib-level to run. However, the Resend SMTP mail transport (added 2026-03-04 in `localnodes_platform_install()`) runs only at install time, so an in-place Cascadia would still have no `smtp` transport and outbound mail would still fail. Read-only probes show Cascadia holds exactly the 18 demo nodes (10 topics + 8 events). It also has **17 user accounts against 13 expected** (12 demo + admin), so a fresh install isn't zero-loss. [VERIFIED: git diff --stat, HTTP status probes]

**Primary recommendation:** Run this phase inline (`--interactive`). Create `OPS-DIAGNOSIS.md` before any action. Get a Coolify snapshot (version, every app's domains, deployment history) and the VPS numbers through the top-level session or Tom. Boot Boulder first, as a pre-approved, throwaway rehearsal of the in-place path. Then create staging with a fresh install on a **pinned** image and smoke it. Then put Cascadia's A/B choice to Tom as a `gate="blocking-human"` decision, with a mandatory DB+files backup first.

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Instance inventory, status, domains, deploy/boot/stop/delete | Coolify control plane (API/MCP) | VPS Docker (SSH) | Coolify owns app records and the Traefik labels; Docker is the ground truth for what runs |
| Image identity (what code runs) | Container registry (GHCR) + Docker on VPS | GitHub Actions runs | Tag -> index digest -> config -> `org.opencontainers.image.revision` label = git SHA |
| Public routing / TLS / 503 fallback | Cloudflare (wildcard DNS, proxy) -> Coolify Traefik | — | CF proxies every subdomain; Traefik falls back to 503 for unrouted hosts |
| Drupal install vs upgrade | Container entrypoint (`docker/entrypoint.sh`) | MariaDB volume | Install state is decided by `drush status --field=bootstrap` against the persisted DB |
| Smoke check | External HTTP client (curl from executor) | Drupal routes | Home, `/search/all/<word>`, `/api/deepchat` are public anonymous routes |
| Capacity | VPS OS (`free`, `nproc`, `df`, `docker stats`) | Coolify server metrics | No per-container limits in compose, so host totals are what matter |
| Approval + audit trail | `.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md` | GSD checkpoints | OPS-01/SC4 require each boot/deploy to cite its approval |

## Standard Stack

No packages are installed in this phase, so registry version checks don't apply. The tools are:

| Tool | Version / Access | Purpose | Who can use it |
|---|---|---|---|
| Coolify MCP (`mcp__coolify__*`) | server tested on Coolify 4.0-4.3; instance version unknown | inventory, domains, deploy/start/create/delete, deployment logs | **main session only** |
| `gh` CLI | logged in `proofoftom`, scopes `repo, read:org, gist, admin:public_key` | run history, workflow_dispatch, secret names, PRs | executor + main |
| GHCR registry HTTP API (anonymous token) | public package | tag -> digest -> config -> revision label | executor + main |
| `curl` + `jq` | /usr/bin/curl, /opt/homebrew/bin/jq | smoke checks, registry calls | executor + main |
| `docker` over SSH (read-only `--format`) | needs a VPS host from Tom | running image identity, capacity, backups | main session with Tom present |

## Architecture Patterns

### System Architecture Diagram (data flow)
```
git push origin/main
   -> GitHub Actions build-image.yml
        -> GHCR ghcr.io/localnodes/os-knowledge-garden  [:latest , :<sha7> , label revision=<sha40>]
Coolify (deploy/start, triggered by MCP in main session)
   -> clone repo@main, read docker-compose.yaml  (image: ...:latest  OR ...:${IMAGE_TAG})
   -> build solr locally, pull opensocial image (pull_policy: always)
   -> containers: mariadb, solr, qdrant (healthchecks) -> opensocial entrypoint
        -> drush status bootstrap?
             no  -> FRESH: site:install -> en localnodes_platform -> cr -> demo -> index -> cron x3
             yes -> EXISTING: updatedb -y -> cr -> en demo
   -> Traefik router Host(<domain>)  (no router / stopped => fallback 503 "no available server")
   <- Cloudflare wildcard *.localnodes.xyz (proxied)  <- visitor / smoke script
Approval flow: checkpoint (blocking-human) -> Tom answers -> action -> row appended to OPS-DIAGNOSIS.md action log
```

### Pattern 1: Pinned-image deploy
`image: ghcr.io/localnodes/os-knowledge-garden:${IMAGE_TAG:-latest}`, plus `IMAGE_TAG=<sha7>` per instance. The deployed identity is then a fixed value, staging and Cascadia provably run the same build, and rollback means changing one env var and redeploying (see Common Pitfalls P1).

### Pattern 2: Blocking-human gate for every production write
Any task that changes Cascadia, retires an instance, or creates staging is preceded by `checkpoint:decision gate="blocking-human"` with no `auto_select`. Plans are `autonomous: false`.

### Pattern 3: Append-only approval log
Every boot, deploy, create or delete gets one row in `OPS-DIAGNOSIS.md` §8: UTC time, target, image identity, mechanism, approval relied on, result. Write the row immediately after the action, before the next one.

### Anti-Patterns to Avoid
- **Deploying on `:latest`** with no recorded digest/revision.
- **Trusting `list_applications` `fqdn` for compose apps.** Domains are in `docker_compose_domains`.
- **Running two fresh installs (or boots) at once** on an unmeasured VPS.
- **Pushing local `main`** (diverged; origin moved `.planning/`).
- **Raw-curl Coolify recipes from memory** (GET `/deploy` is 405 on >= 4.2).
- **Bare `docker inspect` / printing env** on production containers.

## Q1: Execution Access Model (most important)

### What was probed

| Channel | Probe | Result |
|---|---|---|
| SSH `<old-ssh-login>` | `ssh -o BatchMode=yes -o ConnectTimeout=10 <old-ssh-login> true` | `connect to host localnodes.xyz port 22: Operation timed out` (exit 255) [VERIFIED] |
| Why | `dig +short A localnodes.xyz` -> `216.198.79.1`; whois -> `NetName: VERCEL-05`, `OrgName: Vercel, Inc`; `curl -I https://localnodes.xyz` -> `server: Vercel` | The apex is the Vercel landing/onboarding site, **not the VPS**. [VERIFIED] The March notes "SSH port 22 is blocked from GitHub runners" are most likely the same cause, because the old workflow (`c727bff`) ran `ssh-keyscan -H localnodes.xyz` / `ssh <old-ssh-login>`. [ASSUMED: causal link] |
| VPS origin IP | `dig` of `app.`, `cascadia.`, `coolify.`, `staging.`, random `zzz-nonexistent-*.localnodes.xyz` -> all `104.21.60.115` / `172.67.196.33` | Cloudflare-proxied **wildcard**; origin hidden. NS = `rob/lilith.ns.cloudflare.com`. `~/.ssh/config` has no localnodes host, and `known_hosts` has 0 `localnodes` entries. [VERIFIED] (The unrelated `Host vps` alias `<server-ip>` was **not** probed; only Tom can say whether it's this box.) |
| `gh` | `gh auth status` | Logged in as `proofoftom`, scopes `admin:public_key, gist, read:org, repo`. **No `read:packages`/`write:packages`.** [VERIFIED] |
| GitHub Actions | `gh run list --workflow build-image.yml`, `gh api repos/.../actions/secrets` | Works. Secrets present: `COOLIFY_API_TOKEN, GEMINI_API_KEY, PROVISION_CALLBACK_SECRET, RESEND_API_KEY, SSH_PRIVATE_KEY` (names only). `repo` scope is enough for `gh workflow run`. [VERIFIED] |
| GHCR | anonymous `https://ghcr.io/token?scope=repository:localnodes/os-knowledge-garden:pull` + `/v2/.../manifests/<tag>` | Works with no credentials (package is public). Tags, index digests, configs and labels are all readable. [VERIFIED] |
| Coolify API | `curl https://coolify.localnodes.xyz/api/v1/version` -> `401`; `/api/health` -> `200 OK` | Reachable through Cloudflare, but **no token locally** (`printenv` names: no coolify var). Version unknown. [VERIFIED] |
| Coolify MCP | — | Only in the top-level session (the MCP server instructions appeared here, but no `mcp__coolify__*` tool was callable by this subagent). [VERIFIED: tool list] |

### Per-operation table

| Operation | Mechanism | Bash-only executor can do it? | Recommended task type |
|---|---|---|---|
| List instances + status + domains | Coolify MCP `list_applications` / `get_application` (domains are in `docker_compose_domains`, not the list view) | **No** | Inline in main session (`--interactive`), else `checkpoint:human-action` in which the top-level session runs MCP and pastes output |
| Coolify version | MCP `get_version` | No | Same as above. **Wave 0 precondition**: it decides whether `provision-instance.yml` works (4.2 GET->POST) |
| Deployment history per app (dates, logs) | MCP deployments / `get_deployment` logs | No | Same as above |
| Read running image identity (Cascadia) | (a) SSH `docker inspect --format` on the container label; (b) Coolify deployment log of last Cascadia deploy (pull output); (c) inference from timeline | (a) only once Tom supplies a reachable SSH host; (b) No | `checkpoint:human-action` (Tom supplies IP / pastes output) or inline MCP |
| Map a digest/revision to a git SHA | GHCR anonymous registry API + `git` | **Yes** | `auto` |
| VPS capacity | SSH `nproc; free -m; df -h; docker stats --no-stream; docker system df`; or Coolify server metrics | No (no SSH host) | `checkpoint:human-action`: Tom pastes the output (exact commands given) or gives the IP for read-only SSH |
| Find app.localnodes.xyz owner | MCP `get_application` on all 6 apps + project `f8wkosgc0s4kg4osgo0084k8`; public curl for the response | Public part yes; owner no | `auto` (curl) + inline MCP |
| Boot Boulder | MCP application `start`/deploy | No | Inline MCP after logging the pre-approval (OPS-01). Plan `autonomous: false` |
| Create staging | (a) `gh workflow run provision-instance.yml` (b) MCP create (c) repurpose localnodes-dev | (a) **Yes, technically**, but see Q5: it breaks on Coolify >= 4.2 and hard-codes a public admin password | `checkpoint:decision gate="blocking-human"` then inline/auto |
| Smoke-check staging / Boulder / Cascadia | curl script | **Yes** | `auto` |
| Rotate staging admin password | `drush user:password` via `docker exec` (SSH) or Drupal UI as admin | No | `checkpoint:human-action` (Tom in UI) or inline via SSH if available |
| Back up Cascadia DB + files | SSH `docker exec <mariadb> mariadb-dump …`, or Coolify | No | `checkpoint:human-action` / inline; must precede any Cascadia change |
| Redeploy / fresh-install Cascadia | MCP deploy (A) or delete-with-volumes + recreate (B) | No | `checkpoint:decision gate="blocking-human"` (no `auto_select`) **then** inline MCP. `<reversibility rating="one-way">` on B |
| Retire an instance (Portland, localnodes-dev, live, open-social-coolify) | MCP delete (optionally `delete_volumes`) | No | `checkpoint:decision gate="blocking-human"` per instance; default = leave stopped |

**Recommendation to planner:**
- All three plans `autonomous: false`.
- `.planning/config.json` has `"mode": "yolo"`, and checkpoints.md rule 5 says `gate="blocking"` decisions with `auto_select` self-select in auto modes. Therefore **every approval gate in this phase must be `gate="blocking-human"` with no `auto_select`** (staging go/domain, Cascadia A/B, each retirement). [VERIFIED: .planning/config.json read; CITED: gsd-core/references/checkpoints.md:5-18]
- State in the plan's objective that it is meant to run via `/gsd-execute-phase 20 --interactive`, so `mcp__coolify__*` is available inline (execute-phase.md:291: "plans run sequentially **inline** (no subagent spawning…)"). The default (non-interactive) mode spawns gsd-executor, which cannot do any Coolify step. [VERIFIED: .claude/gsd-core/workflows/execute-phase.md:30-35, 291]

## Q2: Image Identity

### How images are tagged [VERIFIED: .github/workflows/build-image.yml:33-49]
```yaml
          tags: |
            type=raw,value=latest,enable={{is_default_branch}}
            type=sha,prefix=
...
          labels: ${{ steps.meta.outputs.labels }}
```
- Every push to `main` produces `:latest` **and** `:<7-char sha>` (e.g. `:9b8e2a1`), plus OCI labels including `org.opencontainers.image.revision` = full commit SHA. The label step has existed since `2fc700b` (2026-03-01), so March images carry it too. [VERIFIED: git log; registry]
- Buildx pushes an **OCI image index** (`application/vnd.oci.image.index.v1+json`) containing the amd64 manifest plus an attestation manifest. So there are three different digests per image. Comparing the wrong pair gives a false mismatch. [VERIFIED: registry]

| Image | Tag | Index digest (`docker-content-digest`, = RepoDigest) | amd64 manifest | Config digest (= Docker image ID, `.Image` on container in classic store) | revision label |
|---|---|---|---|---|---|
| `origin/main` HEAD | `latest`, `9b8e2a1` | `sha256:60bc6af82ea72525ee303d95aa9c91603026c4dca00a7ba4a70bc1b89fb6786f` | `sha256:e7f9cce5c7e9…` | `sha256:371495c94052545fedb1505812438f1df3d2b848e51bfa248886ec4cffa24a29` | `9b8e2a187e8e24eb0e63d6846d0b2387df66d802`, created `2026-09-12T18:44:06Z` |
| Last build before Cascadia provisioned (expected Cascadia image) | `8d03591` | `sha256:08cb6c8ece5ff6f17dc78393d95312b1187902b99865ad75d3fda14feba9bd4d` | `sha256:fe585a9bcb0b…` | `sha256:ac645bf670e4ce23210d0e6d6217449157386d337a84dfb4fed64ef5962e7068` | `8d035914568fd8be3089a7228b3bc4d6705ce5b9`, created `2026-03-02T12:32:38Z` |
| Last March build | `9d334a1` | `sha256:f2245465505a740fd01412671e32e12dab7dc05d0d59079c9b1e5d84f8e6523b` | — | — | — |
| May (config/sync removal) | `66e9201` | `sha256:d104bfced03fae35810ee47a3ed5993a587bf2696b0dcf68571cb1cd1816560b` | — | — | — |

[VERIFIED: GHCR registry API, this session]

**Timeline inference (confirm, don't assert):** the last successful build on 2026-03-02 was `8d03591` at 12:32 UTC. Successful `provision-instance.yml` runs happened at 13:55 and 13:57 UTC that day, and the next build was 2026-03-04 11:42 UTC. If Cascadia was created by one of those runs and not redeployed since (DEMO-AUDIT: "Coolify lists no recent deployments for Cascadia"), it runs `8d03591`. [VERIFIED: `gh run list`; ASSUMED: that those runs created the current Cascadia app]

### Commands to read what Cascadia actually runs
```bash
# On the VPS (read-only; only non-secret fields). Needs a reachable SSH host from Tom.
docker ps -a --format '{{.Names}}\t{{.Image}}\t{{.Status}}' | grep -i opensocial
docker inspect --format '{{.Name}} img={{.Image}} ref={{.Config.Image}} rev={{index .Config.Labels "org.opencontainers.image.revision"}} created={{index .Config.Labels "org.opencontainers.image.created"}} started={{.State.StartedAt}}' <opensocial-container>
docker images --digests --format '{{.Repository}}:{{.Tag}} {{.Digest}} {{.ID}}' | grep os-knowledge-garden
```
- `rev=` is the decisive field. Compare it with `git rev-parse origin/main`. `img=` is the **config digest** (compare to the config column), and `docker images --digests` `Digest` is the **index digest** (compare to the index column). [CITED: Docker/OCI semantics; ASSUMED: classic image store; with the containerd image store `.Image` can be the index digest]
- Without SSH: read the last Cascadia deployment log via MCP. The `docker compose pull` output normally prints `Digest: sha256:…` for the pulled tag. [ASSUMED]

### Compare with `main` (executor-runnable, no credentials)
```bash
REPO=localnodes/os-knowledge-garden
TOK=$(curl -sS "https://ghcr.io/token?scope=repository:$REPO:pull" | jq -r .token)
digest() { curl -sSI -H "Authorization: Bearer $TOK" \
  -H "Accept: application/vnd.oci.image.index.v1+json, application/vnd.docker.distribution.manifest.v2+json" \
  "https://ghcr.io/v2/$REPO/manifests/$1" | awk -F': ' 'tolower($1)=="docker-content-digest"{print $2}' | tr -d '\r'; }
MAIN_SHA=$(git ls-remote https://github.com/LocalNodes/os-knowledge-garden.git refs/heads/main | cut -c1-40)
echo "origin/main=$MAIN_SHA latest=$(digest latest) sha-tag=$(digest ${MAIN_SHA:0:7})"
# PASS = the two digests are equal (latest really is main HEAD's build)
```

## Q3: app.localnodes.xyz

| Probe | Result |
|---|---|
| DNS | `104.21.60.115`, `172.67.196.33` (Cloudflare). Same answer for any random subdomain, so this is a wildcard. [VERIFIED] |
| `curl -sSI https://app.localnodes.xyz/` | `HTTP/2 503`, `content-type: text/plain`, `content-length: 20`, `server: cloudflare`, `cf-cache-status: DYNAMIC`; body `no available server` [VERIFIED] |
| Same for `zzz-nope.`, `boulder.`, `staging.`, `nc8w0oogcc0ws48g04s00swo.` | identical 503 / `no available server` [VERIFIED] |
| Coolify docs | The server proxy fallback serves 503 for "unknown domains or unavailable resource routes, including stopped, deploying, or unhealthy resources"; the server can set a **Redirect URL** for unknown requests. [CITED: https://coolify.io/docs/core/networking/proxy/maintenance-and-error-pages] |
| v2.0 onboarding | `RESERVED_SUBDOMAINS = ['www', 'api', 'coolify', 'mail', 'smtp', 'admin', 'app', 'dashboard', 'status', 'billing', 'support', 'help', 'docs']`. `app` is reserved. The onboarding app itself is on the apex (Vercel). No `app.localnodes` reference exists in either repo's code. [VERIFIED: localnodes-onboarding/server/api/check-subdomain.get.ts:12-15; grep] |
| Candidates | `live` (`gc4cg8gcck0scko40skc4kkc`, `proofoftom/open-social-coolify@test-composer-2`) and `tkgc48gcw8gsoos8o8c08soc` (`open-social-coolify@main`). That repo's `docker-compose.yml` has no hostnames (domains live in Coolify). [VERIFIED: gh api; ASSUMED: that either holds the domain] |

**What OPS-DIAGNOSIS should say:** "app.localnodes.xyz returns Coolify/Traefik's fallback 503 because no running app serves it. Whether a stopped app claims it is decided by `get_application` on all apps (both projects)." Then:
- **If a stopped app claims it** (likely `live`): fix = boot that app (pre-approved boot, but it's an old Open Social experiment, so recommend *not* booting it), or retire it (Tom's decision).
- **If nothing claims it**: there is nothing to fix. It's a wildcard-DNS artifact. Optional hygiene (Tom's choice, infra write): set Coolify's server proxy "Redirect URL" for unknown requests to `https://localnodes.xyz`, so typo or retired subdomains land on the marketing site instead of a bare 503. This also changes what Boulder/Portland show while stopped.

## Q4: VPS Capacity

- No resource limits in compose (no `mem_limit`/`deploy.resources`); `SOLR_HEAP: 512m`; PHP `memory_limit = 512M`, `opcache.memory_consumption=256`. [VERIFIED: docker-compose.yaml:1-96; docker/Dockerfile:73-88]
- Per instance: 4 containers (opensocial, mariadb, solr built on the VPS from `docker/Dockerfile.solr`, qdrant) and 5 named volumes. Image is ~482 MB compressed (amd64). [VERIFIED: compose; registry layer sum]
- **Rough steady-state RAM per instance: ~1.3-2 GB** (Solr JVM ~0.7-0.9 GB, MariaDB ~0.2-0.4 GB, Apache/PHP ~0.2-0.6 GB, Qdrant ~0.1-0.2 GB). Peak during `site:install` + demo load + `search-api:index` + 3x cron (Gemini embedding calls) is higher. [ASSUMED: estimates, measure instead]
- Coolify itself (Laravel + Postgres + Redis + Soketi + Traefik) also lives on this box. [CITED: known_ops_facts]

**Commands (Tom pastes the output, or executor runs them once an SSH host is supplied):**
```bash
uptime; nproc; free -m; df -h / /var/lib/docker 2>/dev/null
docker stats --no-stream --format '{{.Name}}\t{{.CPUPerc}}\t{{.MemUsage}}'
docker system df
docker ps -a --format '{{.Names}}\t{{.Status}}' | sort
```
**Decision rule for "can staging + Boulder run beside Cascadia":** `free -m` "available" >= (2 GB x instances to add) + 1 GB headroom, measured with Cascadia running; disk free >= 10 GB; load average < nproc. Boot **one at a time** and re-measure after each. Never run two fresh installs at once. [ASSUMED: thresholds; planner may tighten]

Numbers could not be recorded here (no SSH host). The executor must capture them in OPS-DIAGNOSIS.md. [VERIFIED: probe failed as shown in Q1]

## Q5: Staging Creation Options

| | (a) `gh workflow run provision-instance.yml` | (b) Coolify MCP create in main session | (c) Repurpose stopped `localnodes-dev` |
|---|---|---|---|
| Who can run it | executor (gh `repo` scope) | main session only | main session only |
| Code it runs | Workflow file **at the chosen `--ref`** | — | — |
| Blockers | 1) `provision-instance.yml:207` deploys with `curl -s "$COOLIFY_API/deploy?uuid=$APP_UUID&force=true"` (GET). **Coolify v4.2.0 (2026-07-21) made GET `/deploy` return `405`** [CITED: github.com/coollabsio/coolify/pull/10872; routes/api.php `Route::get('/deploy', [OtherController::class, 'post_required'])`]. Version unknown, so it may already be broken. 2) `provision-instance.yml:176` `update_env "DRUPAL_ADMIN_PASS" "<old-default-admin-password>"` and `:294` prints `admin / <old-default-admin-password>` in the step summary, in a **PUBLIC** repo [VERIFIED: gh repo view -> `"visibility":"PUBLIC"`]. 3) 4.2 also made "Member" role read-only and changed token abilities, so `COOLIFY_API_TOKEN` may need the `deploy` ability [CITED: v4.2 release notes]. | `docker_compose_domains` must be set at creation (memory); the MCP server handles 4.2 GET/POST differences itself [CITED: coolify MCP server instructions] | Its DB is old; staging must be a **fresh** install, so its volumes must be wiped (a delete, which needs Tom's OK) or the app deleted and recreated anyway. Its current domain is unknown. |
| Time | ~4 min (March measurement) + rotating the password | ~4-8 min | similar + wipe |
| Teardown | MCP delete with volumes | same | same |
| Verdict | Use only after fixing lines 176/207 on a branch and running with `--ref <branch>` (no push to `main` needed: workflow_dispatch runs the file at `--ref`, while `GIT_BRANCH: main` still deploys `main`'s compose) | **Recommended**: fewest moving parts, no public password, Tom present | Not recommended: same cost as (b) plus a destructive wipe, and it loses a pre-approved "boot" story |

**Required env for staging** (from compose `${VAR:-default}` and the entrypoint) [VERIFIED: docker-compose.yaml:5-25; docker/entrypoint.sh]:
- `GEMINI_API_KEY` (required for chatbot/embeddings; secret; set in Coolify, never in repo/logs)
- `DEMO_MODULE=localnodes_demo`. Recommended: it is the compose default, and the smoke word `solstice` exists in it (see Q6).
- `DRUPAL_SITE_NAME` (e.g. `LocalNodes Staging`)
- `DRUPAL_ADMIN_PASS`: **random** (`openssl rand -hex 16`). The compose default is literally `admin` (`docker-compose.yaml:24 DRUPAL_ADMIN_PASS: ${DRUPAL_ADMIN_PASS:-admin}`).
- `DB_PASSWORD`, `DB_ROOT_PASSWORD`, `DRUPAL_HASH_SALT`: random (compose defaults are `changeme` / `rootpassword` / `generate-random`. The latter makes the entrypoint mint a new salt on **every** boot (`entrypoint.sh:8-11`), which logs everyone out on each restart.)
- `RESEND_API_KEY`: optional (mail); `WEB3_ENABLED`: leave unset (off); `ORGANIZER_EMAIL`: leave unset (otherwise the entrypoint creates a user and **echoes a one-time login URL into container logs**, `entrypoint.sh:177 echo "Login URL: $LOGIN_URL"`).
- Domain via `docker_compose_domains=[{"name":"opensocial","domain":"https://<staging-host>"}]` at creation. That auto-creates `SERVICE_FQDN_OPENSOCIAL` / `SERVICE_URL_OPENSOCIAL`, which the entrypoint uses for `--uri` (`entrypoint.sh:4`). [CITED: SKILL.md; memory]

**Domain options (decision):**
| Option | Notes |
|---|---|
| `staging.localnodes.xyz` | Not in either reserved list (`provision-instance.yml:58` `for reserved in www api coolify mail smtp; do`; onboarding list above). Wildcard DNS already resolves it. Honest name for a verification target. |
| `demo.localnodes.xyz` / `p2p.localnodes.xyz` | DEMO-01 says the Rung-1 demo "runs end to end **on the staging instance** with the imported P2P wiki slice, and a recording exists". The staging URL will appear in the recording, so a public-facing name may be better. |
Recommend `staging.localnodes.xyz` unless Tom wants the demo URL now. Changing a compose app's domain later is awkward in Coolify (memory: `docker_compose_domains` can't be PATCHed until compose is parsed), and recreating costs one more ~5-minute install. [ASSUMED: tradeoff weighting]

## Q6: Smoke Check Spec

All routes are anonymous. The script needs only curl + jq. It is safe to run against staging and Boulder as often as needed. Against **Cascadia**, home + search are read-only GETs. The chatbot call is **not** read-only: it writes PrivateTempStore and spends Gemini quota, so run it on Cascadia only once, as the post-change verify.

| Check | Request | Pass | Source |
|---|---|---|---|
| Home | `GET https://$HOST/` | HTTP 200; `<title>` contains the site name (Cascadia today: `<title>\| Cascadia LocalNodes</title>`); body contains `"assistant_id":"group_assistant"` (chat block present) | [VERIFIED: live Cascadia; localnodes_platform/config/install/block.block.socialblue_aideepchatchatbot.yml:16-19 `label: 'LocalNodes Liaison'` … `ai_assistant: group_assistant`] |
| Search hit | `GET https://$HOST/search/all/solstice` | 200 and body contains `Solstice Gathering: Celebrating Place` (localnodes_demo) or `Summer Solstice Gathering at Boulder Creek` (boulder_demo) | [VERIFIED: Cascadia returned it; localnodes_demo/content/entity/event.yml:159 `title: "Solstice Gathering: Celebrating Place"`, vis `public` at :177] |
| Search miss | `GET https://$HOST/search/all/zqxjkvnonsense` | 200 and `No results found.` (proves search isn't just listing everything) | [VERIFIED: live Cascadia] |
| Chatbot session | `POST https://$HOST/api/deepchat/session` with cookie jar | 200, body = CSRF token text | [VERIFIED: ai_chatbot.routing.yml:25-31 `path: '/api/deepchat/session'` … `_permission: 'access deepchat api'` `_method: 'POST'`; DeepChatApi.php:358-367 returns `$this->csrfTokenGenerator->get("api/deepchat")`] |
| Chatbot answer | `POST https://$HOST/api/deepchat?token=$TOKEN`, JSON `{"assistant_id":"group_assistant","thread_id":"$TID","messages":[{"role":"user","text":"…"}]}`; **loop while `should_continue` is true**, re-POSTing with text `dummy_loading` (as `deepchat-init.js:286-310` does) | Final JSON has `html` containing `Sources` and >=1 `<a href=`; no `error` key; HTTP 200 | [VERIFIED: ai_chatbot.routing.yml:16-24 `path: '/api/deepchat'` … `_csrf_token: 'TRUE'` `_method: POST`; DeepChatApi.php:129-131 requires `assistant_id`, :298-301 returns `'html'`/`'should_continue'`; group_assistant instructions: "add a SOURCES section … **Sources:** - [1] [Title](url)" (localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:20-27)] |
| Anonymous permission | — | Granted at install: `$roles = ['anonymous', 'authenticated'];` … `$role->grantPermission('access deepchat api');` | [VERIFIED: localnodes_platform.install:77-86] |

`deepchat-links.js` only post-processes client-side (it turns `[N]` into links using the server's `[N] <a href="url">Title</a>` pattern), so server JSON is the right thing to assert on. [VERIFIED: social_ai_indexing/js/deepchat-links.js:1-40]

## Q7: Cascadia Upgrade Paths (one-way door)

### What we know about Cascadia's data (read-only HTTP probes)
- `/node/1`..`/node/18` exist (200 or 307 to login); `/node/19`..`/node/26` return 404. `localnodes_demo` ships exactly 10 topics + 8 events = 18 nodes. So **no user-created topics/events** (unless some were created then deleted). [VERIFIED: probes + `grep -c` of topic.yml/event.yml]
- `/user/1`..`/user/17` exist (307 to login), `/user/18` returns 404. Demo has 12 users, plus uid 1 admin = 13. So there are **~4 unexplained accounts** (organizer/test signups, Tom, or real people). Posts, comments and group memberships can't be counted from outside (group URLs redirect regardless). [VERIFIED: probes; ASSUMED: what the extra accounts are]
- DEMO-AUDIT: "Cascadia's content is made up. It is a fictional bioregional community". [CITED: .planning/gtm/DEMO-AUDIT.md:25]

### What changed in the image between Cascadia (expected `8d03591`) and `origin/main` [VERIFIED: git diff --stat 8d03591 origin/main]
- `composer.json`, `composer.lock`, `patches/`: **no changes**. Contrib/core code is identical, so `updatedb` should be a no-op.
- `docker/entrypoint.sh`: existing-install path changed from `drush deploy -y` (cim) to `updatedb -y && cr`. The new image is *safer* for redeploy, since the old one would cim a foreign config/sync on restart.
- `localnodes_platform.install`: `_localnodes_platform_configure_mailer()` (Resend SMTP transport) and the new `localnodes_web3` submodule. **Install-time only.**
- `settings.php` (image-baked, not on a volume): 12-factor `getenv()` + `ETHEREUM_PROVIDER_URL` + `settings.local.php` include; `LocalNodesStatusCommands.php` (drush `localnodes:status`, useful for read-only verification later).

| | **A: In-place redeploy on verified image** | **B: Fresh install** | **C (recommended framing): Backup first, then A or B** |
|---|---|---|---|
| Mechanism | Coolify deploy of Cascadia (pulls pinned image) -> entrypoint `EXISTING INSTALL` -> `updatedb -y`, `cr` | Delete app with volumes + recreate (new UUID; set `docker_compose_domains` at create), or wipe volumes then deploy -> `site:install` path | `mariadb-dump` + tar of `opensocial-files`/`opensocial-private` volumes on the VPS (and copy off-box) **before** A or B |
| Data impact | Keeps all users/content/AI index | Loses the ~4 extra accounts and any posts/comments/likes not from demo; regenerates demo content and indexes | none (additive) |
| Picks up post-March config/install | **No**. Mail transport still missing, so password reset/notification mail keeps failing. | Yes, all of it | — |
| Main risk | `set -e` (`entrypoint.sh:2`) + `$DRUSH updatedb -y` (`:213`): if updatedb fails, the container exits and Coolify restarts it, so Cascadia goes down. Low likelihood (lock unchanged) | Install takes 4-8 min of downtime; Gemini embedding quota during install; the new UUID changes the `fqdn` field | Needs shell access (SSH or Coolify terminal) |
| Rollback | Re-deploy with the image pinned to `8d03591` (needs the pin mechanism, see Q10/P1) and, if `updatedb` changed schema, restore the dump | Restore dump into a re-created app on `8d03591`, or simply keep the new install | — |
| Tom must approve | Downtime window + the mail-transport gap (or a one-off, logged `drush` to create the `smtp` transport: an exception to CLAUDE.md's "no config:set hacks" rule, which only Tom can grant) | Loss of the extra accounts, after seeing what they are | Where the backup lives (VPS path / off-box) |

**Recommendation:** Treat as `checkpoint:decision gate="blocking-human"` with options A / B (both preceded by C). Put `<reversibility rating="one-way">` on the B task. Lean **B** if Tom confirms the ~4 extra accounts are disposable: CLAUDE.md's stated default is "deploy fresh (wipe DB volumes)", and B also gets the SMTP transport. Lean **A** if any account is a real person. Boot Boulder first: it is the same in-place path (old DB + new image), so it is a rehearsal whose deployment log should be read before deciding Cascadia. [ASSUMED: Boulder's DB is March-era like Cascadia]

## Q8: Approval Wording Conflict

| Source | Wording |
|---|---|
| ROADMAP SC3 | "A staging instance on the current `main` image (booting is pre-approved) passes the smoke check" |
| REQUIREMENTS OPS-02 | "…It's created only with Tom's OK." |
| REQUIREMENTS OPS-01 | "Booting a stopped instance is pre-approved by Tom (2026-11-03) and logged." |
| Tom's memory | stopped Boulder/Portland/localnodes-dev on purpose; approved booting whatever is needed |

**Reading that reconciles them:** "booting a *stopped* instance" is pre-approved (Boulder qualifies). Staging is a **new** instance, so creation falls under OPS-02's "only with Tom's OK". **Recommendation:** fold staging's OK into the one `checkpoint:decision gate="blocking-human"` that Tom has to answer anyway (creation path + domain + go). It costs no extra stop. Log the approval as "Tom, <UTC timestamp>, checkpoint 20-02 answer". Boulder's boot is logged as "pre-approved: REQUIREMENTS OPS-01 / Tom 2026-11-03", with the note that the boot also **upgrades** Boulder's image (see P2). Cascadia changes and every retirement are **not** pre-approved.

## Q9: OPS-DIAGNOSIS.md Shape

**Location:** `.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md` (`commit_docs: true`; Phase 24 can link it). Create it as **Task 1 of Plan 1, before any boot**, so the log exists before the first logged action.

```markdown
# OPS-DIAGNOSIS (Phase 20)
## 1. Instance inventory  (name | uuid | project | status | domain(s) | last deploy | stopped-on-purpose? (source))
## 2. Image identity      (instance | tag | index digest | revision | vs origin/main | method used)
## 3. app.localnodes.xyz  (response, DNS, which app claims it, fix-or-retire recommendation)
## 4. VPS capacity        (timestamp | nproc | load | mem total/available | disk free | docker stats table)
## 5. Recommendation      (what to boot; default staging + Boulder; rest stay stopped)
## 6. Smoke results       (host | image | home | search hit/miss | chatbot | timestamp)
## 7. Decisions           (decision | options | Tom's answer | UTC time)
## 8. Action log (append-only)
| UTC time | Action | Target (name / uuid) | Image tag + index digest + revision | Mechanism (MCP tool / gh / ssh) | Approval relied on | Result |
|---|---|---|---|---|---|---|
| 2026-11-0xTxx:xxZ | boot | boulder / bcokg04wc0kk440gw0ooosgw | 9b8e2a1 / sha256:60bc… / 9b8e2a18… | mcp__coolify__… | Pre-approved: REQUIREMENTS OPS-01 (Tom 2026-11-03) | healthy, smoke PASS |
```
Never paste env values, tokens, passwords, or one-time login URLs into it.

## Common Pitfalls

(Q10 answers.)

### P1: `:latest` + `pull_policy: always` means a tag is not an identity, and there is no rollback lever
**What goes wrong:** `docker-compose.yaml:3-4` is `image: ghcr.io/localnodes/os-knowledge-garden:latest` / `pull_policy: always`. Any deploy or start pulls whatever `latest` is at that moment. A push to `main` mid-phase (Phase 19 work) silently changes what Cascadia would get versus what staging verified. There is also no per-instance way to deploy the March image for rollback.
**How to avoid:** Change one line to `image: ghcr.io/localnodes/os-knowledge-garden:${IMAGE_TAG:-latest}`. Coolify auto-creates env vars from `${VAR:-default}` (SKILL.md "Coolify auto-creates ALL env vars from docker-compose.yaml"). Then set `IMAGE_TAG=<sha7>` per instance (staging, Boulder, Cascadia). Rollback = set `IMAGE_TAG=8d03591` + redeploy. This is a code change, so it must reach `origin/main` (Coolify reads compose from git `main`), which triggers a rebuild of `latest` (same app code, new digest). See P3 for how to land it without the divergent local history. [VERIFIED: compose lines; ASSUMED: Coolify interpolates `image:` from app env for git compose apps (standard compose behaviour; confirm on the first deploy by reading `docker inspect` `.Config.Image`)]
**Warning signs:** staging's recorded revision != Cascadia's post-deploy revision.

### P2: "Booting" a stopped instance upgrades it
Coolify start/deploy re-runs compose with `pull_policy: always`, so Boulder gets `latest` (Sept code) on its March DB and runs `updatedb -y && cr` plus `en boulder_demo`. That is fine (throwaway, pre-approved), but log it as boot+upgrade with the image revision, and treat it as the rehearsal for Cascadia option A. [ASSUMED: Coolify start == deployment for compose apps]

### P3: Local `main` has diverged from `origin/main`
21 local-only commits (Phase 18 code + all v3/v4 planning) and 32 remote-only commits (Sept seat tooling, `localnodes:status`, settings.php fix, and **`.planning/` moved to `docs/planning-archive/`**). A naive `git pull`/push in an executor task will either fail or mass-move `.planning/`. **Phase 20 must not push local `main`.** If a deploy-safety change (P1, P4, P6) is wanted, make it on a branch created from `origin/main`, open a PR, and have Tom merge it. Merge-to-main rebuilds `latest`, which is acceptable *before* staging is created; record the new sha as "the verified image". Reconciling the two histories is a separate decision (Open Question 1). [VERIFIED: `git status -sb` -> `## main...origin/main [ahead 21, behind 32]`; `git ls-tree origin/main` has no `.planning`]

### P4: Coolify version drift (beta.463 in March; 4.2+ breaking changes)
GET `/deploy`, `/applications/{uuid}/start|stop|restart` return 405 on >= 4.2. Raw-curl recipes in memory and `provision-instance.yml:207` assume GET. Get the version first (MCP `get_version`). MCP tools absorb this. [CITED: Coolify v4.2.0 release notes]

### P5: Instance UUIDs change on recreate, and compose domains aren't in the list view
Always re-resolve by name before acting, and read domains with `get_application` (`docker_compose_domains`), not `list_applications` `fqdn` (Cascadia's list `fqdn` shows the UUID host, which itself returns the fallback 503). [VERIFIED: curl of UUID host; CITED: orchestrator snapshot]

### P6: Public, static admin password on workflow-provisioned instances
`provision-instance.yml:176` hard-codes `<old-default-admin-password>` and `:294` prints it, in a public repo, since `d0fd17f` (2026-03-02 09:11 UTC). That is before Cascadia's 13:55 UTC provisioning run. So Cascadia (and Boulder/Portland, if workflow-made) very likely have `admin / <old-default-admin-password>`. Instances made by hand via MCP without setting it have `admin / admin` (compose default). Changing the env var later does nothing; it's only used at `site:install`. Rotation needs `drush user:password admin '<new>'` via exec, or the UI. **Block-on-high** item. Don't test-login to check. [VERIFIED: file lines, git log -S, repo visibility; ASSUMED: which instances were workflow-made]

### P7: Deploy race with CI
Pushing to `main` starts `build-image.yml` (~1-2 min). A deploy started before it finishes pulls the old `latest`. With `IMAGE_TAG` pinned to a sha tag this disappears: the sha tag only exists once its build finished, so the pull fails loudly instead of silently pulling the wrong image. [CITED: SKILL.md gotcha 5]

### P8: Coolify auto-deploy on push
The skill claims a push triggers a Coolify deploy, but pushes on 2026-05-23 and 2026-09-12 left Cascadia undeployed (DEMO-AUDIT). So auto-deploy is evidently **off** for these public-repo apps. Confirm in `get_application` (auto-deploy flag) before landing any PR. If it's on, a merge to `main` would redeploy Cascadia without OK. [VERIFIED: gh run list dates; CITED: DEMO-AUDIT.md:27; ASSUMED: flag name]

### P9: Memory and CPU pressure during install
Fresh install = `site:install` + demo load + Solr index + 3x cron with Gemini embeddings, plus Solr is **built on the VPS** at deploy (`build: context: ./docker`). Do one boot/install at a time; re-measure between. [VERIFIED: compose:56-59; entrypoint:137-147]

### P10: Service order
compose `depends_on: condition: service_healthy` for mariadb/solr/qdrant, and the entrypoint additionally waits on ports (`entrypoint.sh:13-24`). The opensocial healthcheck has `start_period: 300s`, so Coolify shows "starting/unhealthy" for up to 5 min during install. Don't treat that as failure. Poll `https://$HOST/user/login` for 200 (up to 10 min, like the workflow). [VERIFIED: compose:29-38]

### P11: Cloudflare in front
Responses carry `cf-cache-status: DYNAMIC` (not cached), so the smoke check sees the origin. Still, assert on body markers, not just status codes. A Cloudflare error page would also be non-200, but some CF errors are HTML 5xx with `server: cloudflare`, so print the first bytes of the body on failure. [VERIFIED: headers]

### P12: MCP vs raw API response shape
MCP wraps in `{ "data": … }`; raw curl doesn't. Only matters if a task mixes both. [CITED: memory]

### P13: Secrets in logs
The entrypoint echoes the one-time login URL (`entrypoint.sh:177`); Coolify deployment/app logs can therefore hold credentials. Don't paste deployment logs wholesale into OPS-DIAGNOSIS; quote only the lines needed (image pull digest, `=== FRESH INSTALL COMPLETE ===` / `=== EXISTING INSTALL READY ===`). [VERIFIED: entrypoint lines]

### P14: Chatbot smoke false-fails right after a fresh install
The entrypoint runs only 3 cron passes for the vector-embedding queue (`entrypoint.sh:141-147`) before Apache starts. If the queue isn't drained, RAG search returns nothing and the assistant answers "I couldn't find information…": no `Sources`, no `<a href`. **How to avoid:** a chatbot FAIL within ~10-15 min of `=== FRESH INSTALL COMPLETE ===` means "retry later", not a verdict. Allow bounded retries (e.g. 3 tries, 5 min apart) before failing. Home and search checks are unaffected (Solr is indexed synchronously). [VERIFIED: entrypoint lines; ASSUMED: drain timing]

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---|---|---|---|
| Coolify operations from tasks | curl wrappers with a pasted token | Coolify MCP in the main session | Auth, 4.2 GET/POST, response wrapping handled; no token on disk |
| Image identity | parsing `docker images` tags | OCI `org.opencontainers.image.revision` label + registry digests | Tags move; labels and digests don't |
| Per-instance image pin / rollback | VPS-side `docker tag` tricks | `${IMAGE_TAG:-latest}` in compose + Coolify env | Survives redeploys; visible in Coolify; reversible by env change |
| Chatbot smoke | headless browser | curl session + CSRF + `should_continue` loop (below) | Same contract the DeepChat JS uses; runs in seconds |
| DB backup | copying `/var/lib/mysql` | `mariadb-dump --single-transaction` from the mariadb container | Consistent, restorable across image versions |

## Code Examples

### Smoke script (executor-runnable; e.g. `scripts/ops/smoke-instance.sh`, committed locally only)
```bash
#!/usr/bin/env bash
# Usage: smoke-instance.sh <host> [word=solstice] [expect="Solstice Gathering"] [--no-chat]  (flag may appear anywhere)
# Sources: ai_chatbot.routing.yml:16-31, DeepChatApi.php:123-301, deepchat-init.js:255-310
set -uo pipefail
CHAT=""; ARGS=(); for a in "$@"; do [[ $a == --no-chat ]] && CHAT=--no-chat || ARGS+=("$a"); done
HOST="${ARGS[0]}"; WORD="${ARGS[1]:-solstice}"; EXPECT="${ARGS[2]:-Solstice Gathering}"
BASE="https://$HOST"; JAR=$(mktemp); FAIL=0
pass(){ echo "PASS $*"; }; fail(){ echo "FAIL $*"; FAIL=1; }

body=$(curl -sS --max-time 60 -w '\n%{http_code}' "$BASE/"); code=${body##*$'\n'}
[[ $code == 200 ]] && grep -q '"assistant_id":"group_assistant"' <<<"$body" && pass home || fail "home code=$code"

body=$(curl -sS --max-time 60 -w '\n%{http_code}' "$BASE/search/all/$WORD"); code=${body##*$'\n'}
[[ $code == 200 ]] && grep -q "$EXPECT" <<<"$body" && pass "search hit '$WORD'" || fail "search hit code=$code"
body=$(curl -sS --max-time 60 "$BASE/search/all/zqxjkvnonsense")
grep -q 'No results found' <<<"$body" && pass "search miss" || fail "search miss"

if [[ "$CHAT" != "--no-chat" ]]; then
  TOKEN=$(curl -sS --max-time 30 -c "$JAR" -b "$JAR" -X POST "$BASE/api/deepchat/session")
  TID="smoke-$(date +%s)-$RANDOM"; TEXT="What events are happening and where? Cite sources."
  for i in $(seq 1 8); do
    resp=$(curl -sS --max-time 120 -c "$JAR" -b "$JAR" -H 'Content-Type: application/json' \
      -X POST "$BASE/api/deepchat?token=$TOKEN" \
      -d "$(jq -nc --arg t "$TEXT" --arg tid "$TID" '{assistant_id:"group_assistant",thread_id:$tid,messages:[{role:"user",text:$t}]}')")
    [[ $(jq -r '.should_continue // false' <<<"$resp" 2>/dev/null) == true ]] || break
    TEXT="dummy_loading"
  done
  html=$(jq -r '.html // empty' <<<"$resp" 2>/dev/null)
  if [[ -n "$html" ]] && grep -qi 'sources' <<<"$html" && grep -q '<a href=' <<<"$html"; then pass "chatbot answer with sources"
  else fail "chatbot: $(head -c 300 <<<"$resp")"; fi
fi
rm -f "$JAR"; exit $FAIL
```
Notes: the `dummy_loading` continuation mirrors `deepchat-init.js:286-298`. Whether the server needs the continuation for this assistant is not proven, so the loop handles both cases. [VERIFIED: JS read; ASSUMED: loop count 8 is sufficient] The 120 s timeout is per call (DEMO-AUDIT measured ~10 s answers).

### Read-only drush probe (post-decision, needs exec; illustrative)
```bash
docker exec <opensocial> /var/www/html/vendor/bin/drush -r /var/www/html/html sql:query "SELECT uid,name,created,access FROM users_field_data WHERE uid>13 ORDER BY uid"
```
This shows what the ~4 extra Cascadia accounts are. Read-only, but it is a `docker exec` on production, so it runs inline with Tom present. [ASSUMED: table name per Drupal 10 core schema]

## State of the Art

| Old approach (memory/skill) | Current reality | When changed | Impact |
|---|---|---|---|
| SSH `<old-ssh-login>` | apex -> Vercel; VPS origin hidden behind CF | v2.0 (March) | Need IP from Tom |
| `GET /deploy?uuid=…&force=true` | `POST /deploy` (GET -> 405) | Coolify v4.2.0, 2026-07-21 | Fix `provision-instance.yml:207` before use |
| Entrypoint runs `drush deploy` (skill) | `updatedb && cr`, no cim | 2026-05-23 (`c4cd625`) | Skill sections stale |
| "current main" = local checkout | `origin/main` 9b8e2a1; local diverged | 2026-09-12 | Pin a digest |

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | Cascadia runs `8d03591` (created by the 2026-03-02 13:55/13:57 UTC workflow runs, never redeployed) | Q2 | Wrong baseline in OPS-DIAGNOSIS; low (it gets measured) |
| A2 | `live` or the open-social-coolify app claims app.localnodes.xyz | Q3 | Recommendation changes from "retire app" to "nothing to fix / set fallback redirect" |
| A3 | Per-instance RAM ~1.3-2 GB; thresholds in the decision rule | Q4 | Could overcommit the VPS; mitigated by booting one at a time and re-measuring |
| A4 | Coolify interpolates `${IMAGE_TAG}` in `image:` from app env for git compose apps | P1 | Pin silently ignored; detect via `.Config.Image` / revision after first deploy |
| A5 | Coolify start of a stopped compose app re-pulls `latest` | P2 | If it doesn't, Boulder boots on its old image (also fine, just log it) |
| A6 | Cascadia/Boulder/Portland admin password is `<old-default-admin-password>` (or `admin`) | P6 | Security severity; rotation is cheap either way |
| A7 | The ~4 extra Cascadia accounts are test/organizer accounts | Q7 | If real people, option B loses them; the drush probe settles it |
| A8 | `docker compose pull` output in Coolify deploy logs shows the digest | Q2 | Fall back to SSH `docker inspect` |
| A9 | Auto-deploy is off on the LocalNodes apps | P8 | A PR merge could redeploy Cascadia without OK; check before merging |
| A10 | The March "SSH blocked from runners" was the apex->Vercel move | Q1 | None for planning |
| A11 | The `should_continue` loop with `dummy_loading` is what the server expects | Q6 | Chatbot smoke false-fails; debug with one manual run on staging |

## Open Questions

1. **What does "current `main`" mean for this phase?**
   - Known: `origin/main` = `9b8e2a1` = `latest`; local `main` is +21/-32 and origin moved `.planning/`.
   - Unclear: whether Tom wants Phase 18's lock/patch changes in the verified image now (requires reconciling histories first) or accepts `9b8e2a1` (Sept code, March-identical contrib).
   - Recommendation: verify `9b8e2a1` (or the deploy-safety PR's merge commit) in Phase 20. Reconciliation is its own task/phase, before Phase 19 needs to ship code to an instance. Put this in the first decision checkpoint.
2. **How does anyone reach the VPS shell?** Tom must supply the origin IP / SSH alias (and confirm port 22 is open from his Mac), or accept Coolify-only operation (no `docker inspect`, no `mariadb-dump`, unless done through Coolify's terminal).
3. **Coolify version and token abilities.** Needed before choosing staging path (a).
4. **What claims app.localnodes.xyz, and what is in project "New Project" (`f8wkosgc0s4kg4osgo0084k8`)?**
5. **Who are Cascadia's uid 14-17?** Needed before choosing B.

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|---|---|---|---|---|
| `gh` (repo scope) | runs, workflow_dispatch, secrets list | ✓ | logged in `proofoftom` | — |
| `curl`, `jq`, `dig`, `python3` | registry + smoke | ✓ | /usr/bin, /opt/homebrew/bin | — |
| GHCR anonymous pull API | image identity | ✓ | — | — |
| SSH to VPS | capacity, docker inspect, backup | ✗ (target stale) | — | Tom pastes output / Coolify terminal / Tom supplies IP |
| Coolify API token (local) | raw API | ✗ | — | Coolify MCP in main session |
| Coolify MCP | inventory, boot, deploy, create, delete | ✓ main session only | server tested on 4.0-4.3 | `checkpoint:human-action` (Tom in UI) |

**Missing with no fallback:** none (every gap has a human or main-session fallback).
**Missing with fallback:** SSH, local Coolify token.

## Validation Architecture

### Test Framework
| Property | Value |
|---|---|
| Framework | Shell checks (curl/jq/gh/git) + the smoke script; no PHPUnit needed (ops phase) |
| Config file | none. Wave 0 creates `scripts/ops/smoke-instance.sh` |
| Quick run command | `bash scripts/ops/smoke-instance.sh <host> --no-chat` (flag accepted in any position) |
| Full suite command | `bash scripts/ops/smoke-instance.sh <host>` per instance + the registry compare snippet |

### Phase Requirements -> Test Map
| Req / SC | Behavior | Type | Automated command | Fails when |
|---|---|---|---|---|
| OPS-01 / SC1 | OPS-DIAGNOSIS exists with all sections + inventory rows for 6 apps | doc check | `f=.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md; for s in 'Instance inventory' 'Image identity' 'app.localnodes.xyz' 'VPS capacity' 'Recommendation' 'Action log'; do grep -q "$s" $f \|\| echo MISSING $s; done; for a in cascadia boulder portland localnodes-dev live tkgc48gcw8gsoos8o8c08soc; do grep -qi "$a" $f \|\| echo MISSING $a; done` | any MISSING line |
| OPS-01 | app.localnodes.xyz explained | probe | `curl -sS https://app.localnodes.xyz/; curl -sS https://zzz-nope.localnodes.xyz/` | diagnosis claims a cause the probes contradict |
| OPS-01 | capacity recorded | doc check | `grep -E 'nproc\|available\|Avail' $f` | no numbers present |
| SC2 | Cascadia image recorded vs main | doc + registry | registry compare snippet (Q2) + `grep -E 'sha256:[0-9a-f]{64}' $f` and a 40-hex revision | no digest/revision for Cascadia |
| OPS-02 / SC3 | staging on the pinned main image passes smoke | smoke | `bash scripts/ops/smoke-instance.sh <staging-host>` exit 0; plus the revision recorded == the sha chosen in the decision | any FAIL line / exit 1 |
| OPS-02 | staging created only with OK | doc check | `grep -iE 'staging.*(Tom\|checkpoint)' $f` in Action log | create row without approval |
| SC4 / OPS-03 | Cascadia on verified image after OK | smoke + identity | `bash scripts/ops/smoke-instance.sh cascadia.localnodes.xyz` exit 0; revision in log == staging's | mismatch or FAIL |
| SC4 | every boot/deploy logged with time + approval | doc check | `awk -F'\|' '/^\| 20[0-9]{2}-/ && ($7 ~ /^ *$/) {print "NO APPROVAL:",$0}' $f` | any output |
| Boulder | boots and serves its demo | smoke | `bash scripts/ops/smoke-instance.sh boulder.localnodes.xyz solstice "Summer Solstice Gathering"` | exit 1 |

### Sampling Rate
- Per task: the specific check above for that task's target.
- Per plan: full smoke on every instance touched so far.
- Phase gate: all rows green, then `/gsd-verify-work`.

### Wave 0 Gaps
- [ ] `scripts/ops/smoke-instance.sh` (code above), dry-run against Cascadia with `--no-chat` (read-only).
- [ ] `OPS-DIAGNOSIS.md` skeleton (Q9) committed before any infra action.
- [ ] Coolify version + app domains snapshot (main session).

## Security Domain

### Applicable ASVS Categories (L1)
| ASVS Category | Applies | Standard Control |
|---|---|---|
| V2 Authentication | yes | No static/default admin passwords: random `DRUPAL_ADMIN_PASS` at create; rotate existing `<old-default-admin-password>`/`admin` |
| V3 Session Management | yes (minor) | Fixed random `DRUPAL_HASH_SALT` per instance (avoid `generate-random` re-minting each boot) |
| V4 Access Control | yes | Production writes only via approved checkpoints; anonymous chatbot permission is intended (`access deepchat api`) |
| V5 Input Validation | n/a | No new input surfaces |
| V6 Cryptography | n/a | none |
| V7 Error/Logging | yes | Keep secrets and one-time login URLs out of logs and OPS-DIAGNOSIS |
| V14 Configuration | yes | Secrets only in Coolify env / GitHub secrets; never in repo, PLAN, SUMMARY |

### Known Threat Patterns
| Pattern | STRIDE | Mitigation |
|---|---|---|
| Public hard-coded admin password (`provision-instance.yml:176,294`, public repo) | Spoofing / Elevation | **Block-on-high**: rotate on all live instances; fix the workflow (secret or `openssl rand`, don't echo) before any use |
| `docker inspect` / `env` dumping GEMINI/RESEND/DB secrets | Info disclosure | Only `--format` with non-secret fields (Q2 commands); never bare inspect, never `.Config.Env` |
| One-time login URL in container logs (`entrypoint.sh:177`) | Info disclosure | Don't set `ORGANIZER_EMAIL` on staging; quote log lines selectively |
| Root SSH | Elevation | Read-only command allow-list; BatchMode; no interactive shells from agents |
| Approval bypass in yolo mode | Tampering / Repudiation | `gate="blocking-human"`, no `auto_select`; the action log cites the approval |
| Staging publicly reachable with demo data | Info disclosure (low) | Demo content is fictional; random admin pass; optional Cloudflare Access later |
| Anonymous chatbot = Gemini spend vector | DoS / cost | Existing behaviour on Cascadia; note in diagnosis; smoke runs are bounded (<= 8 calls) |
| Coolify token handling | Info disclosure | Use MCP (no token on disk); never print `COOLIFY_API_TOKEN`; `gh` reads secret **names** only |

## Security Considerations

1. **Credential exposure, highest priority.** Every instance provisioned through `provision-instance.yml` since 2026-03-02 has the admin password `<old-default-admin-password>`, published in a public repo and printed in the Actions step summary. Treat that as compromised on Cascadia and Boulder until rotated. Rotate right after Boulder boots and right after staging installs. Cascadia's rotation needs Tom's OK, since it touches production; do it in the same window as the redeploy. Don't verify by logging in.
2. **Secrets on the box.** Container env holds `GEMINI_API_KEY`, `RESEND_API_KEY` and DB passwords. Allowed inspection is `docker inspect --format` on `.Image`, `.Config.Image`, `.State.*`, `.Created` and labels only. Never `docker inspect` bare, never `.Config.Env`, never `env`, never print `settings.local.php`.
3. **Root SSH.** If Tom supplies the IP, use `ssh -o BatchMode=yes -o ConnectTimeout=10 root@<ip> '<allow-listed cmd>'` only. Any write (exec drush, dump, deploy) happens inline with Tom present and is logged.
4. **Approval bypass.** Config is `mode: yolo`. Every production-affecting checkpoint must be `gate="blocking-human"` with no `auto_select`, and plans `autonomous: false`.
5. **Staging exposure.** Staging is public on a `*.localnodes.xyz` host with fictional demo content. Acceptable at L1, with a random admin password and no `ORGANIZER_EMAIL`.
6. **Coolify token.** Not needed locally. If the workflow path is used, the token stays in GitHub secrets. Check its 4.2 ability (`deploy`) via Coolify UI, not by printing it.

## Package Legitimacy Audit

No external packages are installed in this phase (shell + existing tools only). **Packages removed:** none. **Packages flagged:** none.

## Sources

### Primary (HIGH)
- Repo files read this session: `docker-compose.yaml`, `docker/Dockerfile`, `docker/entrypoint.sh`, `.github/workflows/build-image.yml`, `.github/workflows/provision-instance.yml`, `html/modules/contrib/ai/modules/ai_chatbot/{ai_chatbot.routing.yml, src/Controller/DeepChatApi.php, js/deepchat-init.js, src/Plugin/Block/DeepChatFormBlock.php}`, `html/modules/custom/localnodes_platform/{localnodes_platform.install, config/install/*.yml}`, `html/modules/custom/social_ai_indexing/{routing, js/deepchat-links.js}`, `localnodes_demo`/`boulder_demo` content YAML, `localnodes-onboarding/server/api/check-subdomain.get.ts`
- GHCR registry API (anonymous): tags `latest`, `9b8e2a1`, `8d03591`, `9d334a1`, `66e9201`, configs/labels
- `gh run list`, `gh repo view`, `gh api .../actions/secrets` (names), `git ls-remote`, `git log/diff`
- DNS (`dig`, whois) and public HTTP probes of `*.localnodes.xyz`

### Secondary (MEDIUM)
- Coolify docs: Maintenance and Error Pages; No Available Server (coolify.io/docs)
- Coolify v4.2.0 release notes (github.com/coollabsio/coolify/pull/10872, newreleases.io), `routes/api.php` (v4.x)
- `.planning/gtm/DEMO-AUDIT.md` (2026-11-03 observations)

### Tertiary (LOW)
- Per-container memory estimates; Coolify start/pull semantics; deploy-log digest visibility

## Metadata

**Confidence breakdown:**
- Access model: HIGH (probed)
- Image identity mechanics + digests: HIGH
- app.localnodes.xyz: MEDIUM (owner needs Coolify data)
- Capacity: LOW (not measurable from here)
- Cascadia paths: MEDIUM-HIGH (code diff verified; data contents partially inferred)

**Research date:** 2026-11-03
**Valid until:** ~2026-11-17 (ops state moves fast; any push to `main` changes `latest`)
