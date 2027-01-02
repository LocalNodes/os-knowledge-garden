---
name: localnodes-coolify-deploy
description: Use when deploying or redeploying LocalNodes instances to Coolify. Covers instance-specific configuration, entrypoint design, demo content, and the full deploy/verify cycle.
---

# LocalNodes Coolify Deployment

## Overview

Project-specific guide for deploying LocalNodes instances to Coolify. Layers on top of the general `coolify-docker-compose` skill.

The repo's root `CLAUDE.md` holds the rules this skill does not repeat: where config comes from (module `config/install/`, never `config/sync/`), why nothing runs `drush deploy` or `config:import`, the fresh and redeploy flow, the web3 switch, and who may write a site's keys and passwords. Read it before deploying.

## Architecture

Images are built by GitHub Actions and pulled by Coolify at deploy time.

- **Source repo:** `LocalNodes/os-knowledge-garden` on GitHub, branch `main`. Work lands on the hub first (`desktop-dev:~/hub/fresh3.git`), and reaches an instance only after it is synced to GitHub main and built.
- **GHCR image:** `ghcr.io/localnodes/os-knowledge-garden` (must be **public**). Tags: `latest` (main only) and the 7-character commit sha.
- **CI workflow:** `.github/workflows/build-image.yml` runs on push to main, on pull requests and on manual dispatch. Its `build` job waits for the test jobs (`phase22-evals`, `php-tests`) and is skipped on pull requests, so only a green push to main (or a dispatch) publishes an image.
- **Image pin:** `docker-compose.yaml` uses `ghcr.io/localnodes/os-knowledge-garden:${IMAGE_TAG:-latest}` with `pull_policy: always`. Set `IMAGE_TAG` to a sha7 on each app; to roll back, set the previous sha7 and redeploy. Coolify clones GitHub main at deploy time for the compose file and the Solr build; `IMAGE_TAG` pins only the app image.

Services in `docker-compose.yaml`:

- **opensocial**: Drupal/Open Social on Apache (the GHCR image)
- **mariadb**: MariaDB 11.4
- **solr**: Solr 9 with the search_api_solr configset, built on Coolify from `docker/Dockerfile.solr`
- **qdrant**: Qdrant v1.13.2 for vector search
- **gas-sponsor-relayer**: the fee wallet service, `scale: ${FEE_WALLET_SCALE:-1}`, so it runs unless `FEE_WALLET_SCALE=0`

Six named volumes: `opensocial-files`, `opensocial-private`, `mariadb-data`, `solr-data`, `qdrant-data`, `relayer-data`.

Key files:

- `docker/Dockerfile`: multi-stage, a php:8.3 cli builder (composer and patches) then a php:8.3 apache runtime
- `docker/Dockerfile.solr`: solr:9 with the configset baked in
- `docker/entrypoint.sh`: infrastructure only (see `CLAUDE.md`, "Entrypoint")
- `docker/worker-loop.sh`: the background loop that runs search indexing and cron (`WORKER_ENABLED`, `WORKER_INTERVAL`, default 60 s)
- `.dockerignore`: keeps `.git`, `.ddev`, `.planning`, `.claude`, `docs/` and `private/` out of the image

## Coolify Project

- **Project UUID:** `n0sc0wcog8k4kkc48k0k0wo0`
- **Server UUID:** `q4okokcg8occ88w00c4kg0sw`
- **API:** `https://coolify.localnodes.xyz/api/v1`. In Claude Code use the `mcp__coolify__*` tools; raw curl is for the GitHub workflows.

## Instances

Instances are throwaway before launch. **UUIDs change when an app is recreated.** Look them up with `mcp__coolify__list_applications` before operating on one. On the server, the app container is named `opensocial-<app uuid>-<timestamp>`.

## Entrypoint (`docker/entrypoint.sh`)

The entrypoint picks one of three paths at boot:

| Path | When | What runs | Log banner |
|------|------|-----------|------------|
| Fresh | Drupal does not bootstrap and the database is empty | `site:install social`, then the post-install steps | `=== FRESH INSTALL ===` |
| Resume | Drupal bootstraps but the install marker (state key `localnodes.install_complete`) is missing | `updatedb`, `cr`, then the post-install steps again (each is safe to repeat) | `=== RESUMING INSTALL (no completion marker) ===` |
| Redeploy | The marker is present | `updatedb -y`, `cr`, required modules turned on, `localnodes_web3` enabled when `WEB3_ENABLED=true`, the demo module enabled if one is named | `=== EXISTING INSTALL ===` then `=== EXISTING INSTALL READY ===` |

- If Drupal does not bootstrap but the database has tables, it refuses to install and exits so the container retries. On a throwaway instance, deploy it fresh.
- The post-install steps enable `localnodes_platform`, apply the recipes, enable `localnodes_web3` when `WEB3_ENABLED=true`, load demo content, index Solr, set up the organizer, and write the install marker last.
- **Settings read only at install time stay as the first deploy set them.** A wrong `DEMO_MODULE` on the first deploy is not fixed by a redeploy: the redeploy path enables the named demo module but loads no content and never loads a pack. Deploy fresh instead.
- Service waits: MariaDB and Solr with `nc -z`, Qdrant with bash's `/dev/tcp`.
- Qdrant: the `knowledge_garden` collection must have 3072 dimensions. A 1536-dimension collection is deleted and created again.
- Indexing: Solr indexing at install is time-bound and non-fatal. Vector indexing is left to the worker loop, so search can take a while to reach 100% after an install.

## Environment Variables

### Don't create env vars by hand

Coolify creates every `${VAR:-default}` from `docker-compose.yaml` when the app is created, listed with no saved value until one is set. **Never `create` a var that already exists.** Update it by key (`mcp__coolify__env_vars`, or `PATCH /applications/{uuid}/envs` with `{"key":"X","value":"Y"}`).

The database passwords, hash salt, admin password and the relayer key and token are made by the provision workflow when it creates the app. Follow `CLAUDE.md` ("Keys and passwords"): don't regenerate or replace them on an existing app. A site that needs new ones is created again.

### What the provision workflow sets per instance

| Variable | Set from |
|----------|----------|
| `DEMO_MODULE` | the `demo_module` input; default `none`, a blank site. `pack:<name>` writes `DEMO_MODULE=localnodes_demo_packs` and `DEMO_PACK=<name>` |
| `DRUPAL_SITE_NAME`, `SITE_NAME` | the sign-up manifest. A manual run gets a fixed name for `neighbors_demo`, `boulder_demo` and each pack; anything else keeps the compose default `LocalNodes` |
| `IMAGE_TAG` | the `image_tag` input; empty means `latest` |
| `WEB3_ENABLED` and the practice-fund settings | the `web3` input (see `CLAUDE.md`) |
| `GEMINI_API_KEY`, `RESEND_API_KEY` | GitHub secrets |
| `MAIL_FROM` | `noreply@demo.localnodes.xyz` on any demo site (`demo_module` other than `none`) |
| `SERVICE_FQDN_OPENSOCIAL`, `SERVICE_URL_OPENSOCIAL` | made by Coolify from the app's `docker_compose_domains`. The entrypoint reads `SERVICE_URL_OPENSOCIAL` for drush's `--uri` |

## Provisioning (GitHub Actions)

Create every instance with `.github/workflows/provision-instance.yml` (workflow_dispatch). It is the only path that makes a site's keys and passwords.

```bash
gh workflow run "Provision LocalNodes Instance" --repo LocalNodes/os-knowledge-garden \
  -f subdomain="example" \
  -f demo_module="neighbors_demo" \
  -f image_tag="<sha7>" \
  -f web3="off"
```

Inputs:

- `subdomain` (required): becomes `<subdomain>.localnodes.xyz`.
- `demo_module` (required, default `none`): `localnodes_demo`, `boulder_demo`, `neighbors_demo`, `portland_demo`, `pack:<name>` or `none`. A `pack:<name>` choice is refused unless `html/modules/custom/localnodes_demo_packs/packs/<name>/` exists on GitHub main.
- `image_tag`: a GHCR sha7; empty means `latest`.
- `web3`: `auto` (default; practice on a manual run, off on a sign-up run), `off` or `practice`.
- `gemini_key_tier`: `undeclared` (default), `paid` or `free`. A site with `demo_module=none` is refused unless it is `paid`.
- `provision_id`, `attempt`, `callback_url`: sign-up runs only, sent by the sign-up app. Leave them empty on a manual run.

Required GitHub secrets: `COOLIFY_API_TOKEN`, `GEMINI_API_KEY`, `RESEND_API_KEY`, `PROVISION_CALLBACK_SECRET`.

What it does, in order:

1. Validate the inputs; for `pack:<name>`, check the pack ships.
2. Fetch the sign-up manifest (sign-up runs only).
3. Check the Gemini key tier.
4. Check the subdomain is free.
5. Create the app with `POST /applications/public`, passing `docker_compose_domains` and `docker_compose_location: /docker-compose.yaml` in the same call. A later PATCH of the domains fails, because the compose file is not parsed yet.
6. Configure the env vars. The creating run first waits (up to 180 s) until Coolify lists the new app's settings.
7. Deploy with `POST /deploy?uuid=…&force=true`, then wait for the deployment to finish.
8. Wait up to 10 minutes for HTTP 200 on `/user/login`.

Sign-up runs post status callbacks to the sign-up app along the way. Related workflows: `funds-on.yml` (practice funds on a site created with them) and `teardown-instance.yml`.

## Redeploying an Existing Instance

1. Check that the image exists: the `build-image.yml` run for the commit has finished and pushed its sha7 tag (`gh run list --repo LocalNodes/os-knowledge-garden --workflow build-image.yml --limit 3`).
2. Set `IMAGE_TAG` on the app to that sha7, and read it back.
3. Deploy with `mcp__coolify__deploy` (force).
4. The site answers 503 for a minute or two while database updates run. Wait for `=== EXISTING INSTALL READY ===` in `mcp__coolify__application_logs` before judging it.
5. Read the state back (module list, new pages signed in) rather than trusting a success line (`CLAUDE.md`, "Entrypoint").

A redeploy applies database updates only. A config change in a module's `config/install/` reaches a site only through a fresh install (`CLAUDE.md`, "To change config").

## Fresh Deploy

Needed for config changes, for settings the first deploy got wrong, and for a broken install. A fresh deploy is the app deleted with its volumes and then provisioned again with the workflow, which gives it new keys and passwords. Deleting an app or its volumes needs the user's confirmation.

## Demo Content

- `DEMO_MODULE=none` (the default) is a blank site: no demo module, no demo content.
- Demo content loads only on the fresh or resumed install path, never on a redeploy.
- `social-demo:add` takes **exact plugin IDs**, not entity types. Each demo module's plugins carry its own prefix (`localnodes_user`, `boulder_group`, `neighbors_topic` and so on). The demo modules depend on `social_demo`, so its unprefixed plugins (`user`, `group`) are discoverable too, and using them loads social_demo's content instead of the instance's.
- The entrypoint gets the list from `drush localnodes-demo:plugins "$DEMO_MODULE"`. The load order and each module's prefix live in `html/modules/custom/localnodes_platform/src/Demo/DemoPlugins.php`. A new demo module needs its prefix added there.
- Packs: `DEMO_MODULE=localnodes_demo_packs` with `DEMO_PACK=<name>`, the name of a directory under `localnodes_demo_packs/packs/`. The entrypoint loads it with `--profile=packs/<name>/`, then uninstalls `localnodes_demo_packs` and `social_demo`. The content stays, and a redeploy does not enable the pack module again. See that module's `README.md`.

## Verification Checklist

After a deployment, check:

1. `curl -sI https://{domain}` returns HTTP 200.
2. `curl -s https://{domain}/user/login | grep '<title>'` shows the right site name.
3. The TLS certificate is valid.
4. Every container is running and healthy in Coolify: five, or four when `FEE_WALLET_SCALE=0`.
5. The demo content is the instance's own, not base social_demo (or none, on a blank site).
6. The AI chat widget shows (block `socialblue_aideepchatchatbot`).
7. Search returns results.
8. The Related Topics and Related Events blocks show on content pages.
9. On a sign-up site with web3 on, the log shows "Group funds and decisions are working (relayer 0x…)" from `drush localnodes-web3:check`.

## Deployment Gotchas

1. **The GHCR package must be public.** Coolify can't pull a private GHCR image without registry auth configured on the server.
2. **The compose path is `/docker-compose.yaml`**, with the leading slash. Coolify 4.1 and later reject a path without it.
3. **Don't commit API keys.** Secrets live in Coolify env vars and GitHub secrets, never in repo files or planning notes.
4. **First boot takes several minutes**: site:install, demo content and Solr indexing. The workflow allows 10 minutes.
5. **Build/deploy race.** Deploy only after the image for your commit is on GHCR. The build job waits for every test job, so it finishes well after the push. With `IMAGE_TAG` unset, a deploy pulls whatever `latest` is at that moment, which may be the old image. Check with `gh run list --repo LocalNodes/os-knowledge-garden --workflow build-image.yml --limit 3`.
6. **Check an entrypoint change took effect.** Look in `mcp__coolify__application_logs` for the path banner and the echo lines you expect. If they are missing, the old image ran.
7. **Deploy is a POST** on Coolify 4.2 and later (`/deploy?uuid=…&force=true`); GET answers 405. `mcp__coolify__get_version` shows the version.

## Remote Debugging via SSH

The Coolify server is reachable over SSH, for reading and for drush:

- Connect with `ssh localnodes-coolify`. `localnodes-coolify` is an SSH host alias defined in each machine's `~/.ssh/config` (host, user and key stay out of the repo). Its login is in the docker group with no sudo, for container reads and drush. The server's root login is a second alias in the same file; use it only for system tasks the first login cannot do.
- Find the app container: `docker ps --filter name=opensocial-<app uuid> --format '{{.Names}}'`
- Run drush: `docker exec <container> /var/www/html/vendor/bin/drush -r /var/www/html/html <command>`
- Example, check active config: `docker exec <container> /var/www/html/vendor/bin/drush -r /var/www/html/html config:get ai_assistant_api.ai_assistant.group_assistant instructions`

Every site today is a test or demo site, and none of them counts as live. On those, run drush commands that change state yourself, without asking first. Save a database copy before a change you may want to undo, and say afterwards what you changed. Only a real community's site, once there is one, is different: there, a drush command that changes state goes to the user as one command. If a permission check refuses a command, don't work around it.
