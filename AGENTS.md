# AGENTS.md — Open Social AI Knowledge Gardens

## What This Is

A Drupal install profile/distribution built on Open Social, for LocalNodes community sites. It is pre-launch: no real production sites exist yet, and every deployed instance is throwaway.

## Whose code this is

- **Ours:** everything under `html/modules/custom/`, the `docker/` and `scripts/` directories, and the web3 modules we maintain (`siwe_login`, `safe_smart_accounts`, `group_treasury`, `safe_governance` and `gas_sponsor`, all on drupal.org). When you are already changing a piece of our code and find a nearby problem in it, fix it and say so in your summary. Keep a diff that moves money or publishes a release to what its plan says, because every extra change there costs another review round.
- **Someone else's:** Drupal core, Open Social and every other contrib module. Change them only through a patch in `patches/` (wired in `composer.json`), with a matching draft issue in `patches/issues/<name>.md` so the fix can go upstream.

## Config Management

We are building a distribution, not maintaining live sites. A fresh install has to come up with the right configuration and nothing else has to be migrated.

- `config/install/` and `config/optional/` in modules are the source of truth.
- Install-time config that YAML cannot express goes in a module's `hook_install()`, for example `localnodes_platform_install()`.
- Don't write `hook_update_N()` for config changes. There are no existing installs to migrate, so an update hook is code that never runs.
- Don't add `drush config:set` lines to `docker/entrypoint.sh`. A fix there hides a wrong default in the module; fix the module.
- Don't run `drush deploy` or `config:import` (cim), and don't commit exported YAML to `config/sync/`. That directory holds only a placeholder README so the path in settings.php exists. The old export (removed in `66e9201`) came from one dev site, so its site UUID and entity UUIDs never matched a fresh `site:install`, and cim aborted on every new instance (`Site UUID … does not match`, `Entities exist … must be deleted`). `drush cex` is still fine for an ad-hoc diff while developing.

### To change config

1. Update the YAML in the module's `config/install/` or `config/optional/`.
2. Deploy fresh (delete the volumes, or recreate the app on Coolify).
3. The install picks up the new config.

### After launch

Once real sites exist, a config change to an existing install will need one of: `hook_update_N()` in the right module, a composer patch submitted upstream, or config split for per-instance differences. Until a real site exists, none of these.

## Entrypoint (`docker/entrypoint.sh`)

The entrypoint handles infrastructure only:

- Service readiness checks (MariaDB, Solr, Qdrant)
- Qdrant collection provisioning
- Install-state detection and `drush site:install`
- Module enablement and demo content loading
- File permission fixes for mounted volumes
- Solr and vector indexing

App configuration (permissions, system prompts, block placement and the like) belongs in module config, not here.

A tool's success line is not proof. (`drush en` printed "has been installed" for modules it never installed; see `patches/issues/drush-enable-reports-dependencies-not-installed.md`.) A newly required module, or any change that only takes effect on an upgrade, is checked on an existing site moved to the new image: read the state back (the module list) and open the new pages signed in. A fresh install passing says nothing about a redeploy. The walk of every cut (`tests/walk/`) includes this existing-site leg.

Install and redeploy flow:

- **Fresh install:** `site:install social` → `drush en localnodes_platform` → `drush cr`. Module `config/install` is applied on enable.
- **Existing install (redeploy):** `drush updatedb -y && drush cr`. Database updates and a cache rebuild only, with no config import, so a redeploy is safe for a running instance.
- **Optional Web3:** the `localnodes_web3` submodule is enabled only when `WEB3_ENABLED=true` (default off). Its RPC defaults to Pocket Network's keyless public portal; override per instance with `ETHEREUM_PROVIDER_URL`.
  - **Sign-up sites with practice funds:** the provision workflow's `web3` input (`auto` by default, which means `practice` for a manual demo run and `off` for a sign-up run; or `off` or `practice` as given) sets `WEB3_ENABLED=true`, Ethereum Sepolia (`SIWE_CHAIN_ID=11155111`, a public keyless RPC) and `WAAP_ENVIRONMENT=production` for a practice pilot. Practice also makes this site's own relayer key and token, then writes `FEE_WALLET_SCALE=1`, and reads all of them back. `off` writes and checks `WEB3_ENABLED=false` and `FEE_WALLET_SCALE=0` and nothing else: no relayer key, no token. The `gas-sponsor-relayer` service in `docker-compose.yaml` has `scale: ${FEE_WALLET_SCALE:-1}`, so the fee service runs unless `FEE_WALLET_SCALE=0`; a missing or ignored setting means it runs, as it always did, and with funds off it stays keyless and idle (`/healthz` only). An off retry of an app that already holds a key, a token, `WEB3_ENABLED=true` or a `FEE_WALLET_SCALE` other than empty or `0` is refused. Test-network money only.
  - **Keys and passwords:** A secret name is written only by the run that creates its row; an existing row is never replaced or deleted by a workflow, whatever it reads as. The rows of a new site are created with the site, so this means the run that creates the site. Only a run whose Create step made the app (its step output, set only on the host's "created" answer: HTTP 201 and one id) makes the admin password, database passwords, hash salt and, with practice, the relayer key and token, and only over what a new app shows (no saved value, empty or the compose default). A retry that reuses its app keeps every one the site holds and writes or deletes nothing under those names; where one reads empty, null, at its compose default, unreadable or not at all, the retry stops before its first write (an interrupted first provisioning is not resumed: create the site again). Duplicates: the creating run, on the app it just made, may delete a duplicate row under a key or password name only while every row of that name holds nothing, and only before it writes; after its write it deletes nothing under those names; reusing runs and funds-on delete nothing.
  - **The real host (Coolify 4.7.6), from its source and the provisioning of 2026-11-25; the first practice provisioning with the current code (a new demo site, 2026-11-26) passed the key and settings step with no refusal:** a new app's settings are filled by a job that runs after the app is made, so the creating run waits (at most 180 seconds) until all six key and password names are listed and two reads agree; every compose setting is listed with no saved value (null), defaults included; each site row has a preview copy the site does not read; a value the token may not see has no value field (never stars). Every refusal of the key check prints what it saw, names and kinds only. That run shows the step passes on the live host; it did not print the shapes, so the null shape and the preview copies are still known from the source only.
  - **Group funds on a site that has them:** `.github/workflows/funds-on.yml` (one input, `subdomain`) writes the practice settings again on the one existing app on that site, keeps the key and token it holds, reads everything back, redeploys and waits for the site to answer. It never makes, writes or deletes a key or token. A site created without funds is refused before any write with "Funds cannot be turned on for a site that was created without them. Create the site again with funds on."; a funds site whose key or token is not shown as held is refused too (the site's owner must place the key). Its shared bash is a byte copy of provisioning's, checked by `scripts/ops/tests/funds-on-workflow.test.sh`. Practice money only.
  - **Unverified on the real host:** Coolify passing `FEE_WALLET_SCALE` from the app's env to `docker compose` is not proven until the first provision. If it is ignored, the fee service runs on every site (the safe direction): a funds-off site then runs it keyless and idle, a funds-on site is unaffected.
  - On a sign-up site with web3 on, the entrypoint runs `drush localnodes-web3:check` (modules on, the Sepolia network on, the gas sponsor set up, reachable and its balance readable) before the install marker and before every ready. A failure sends `failed` with `web3_enable_failed` or `web3_check_failed` and no ready; a restart checks again. The ready callback carries the relayer's public address (`relayer_address`), which the sign-up app stores for whoever funds the relayer. Manual runs and demos are not checked.

## Deployment

- One Docker image for all instances; the `DEMO_MODULE` env var selects content at runtime.
- Coolify project UUID: `n0sc0wcog8k4kkc48k0k0wo0`
- Server UUID: `q4okokcg8occ88w00c4kg0sw`
- To apply config changes, deploy fresh (wipe the DB volumes).

## Key Modules

- `localnodes_platform` — AI config, block placement, Solr/Qdrant overrides, Resend SMTP transport (all through `config/install` and `localnodes_platform_install()`)
- `localnodes_platform/modules/localnodes_web3` — the optional Web3 stack, opt-in through `WEB3_ENABLED`: wallet and email sign-in (`siwe_login`), Safe smart accounts, group treasuries, group governance (`safe_governance`) and gas sponsoring (`gas_sponsor`)
- `localnodes_platform/modules/localnodes_app` — the JSON endpoints behind the website (`frontend/web`) and the phone app; off by default
- `localnodes_platform/modules/localnodes_hub` — for the one site that is the hub: reads what listed communities share (`/api/shared/v1/pages`, in `localnodes_platform`) and answers their searches; off by default
- `social_ai_indexing` — search indexing, RAG, the chatbot, the AI overview
- `localnodes_import` — the document importer
- `localnodes_demo` / `boulder_demo` / `neighbors_demo` / `portland_demo` — instance-specific demo content (`boulder_demo` is the Ethereum localism example; `neighbors_demo` is a plain neighbourhood site)
- `localnodes_demo_packs` — fictional community packs, one per directory under `packs/`, loaded with `DEMO_MODULE=localnodes_demo_packs` and `DEMO_PACK=<name>` (the provision workflow's `pack:<name>`)

## Changes that move money

A change that moves money, or that decides who may move it or how much, is read by a model from another provider before it is pushed or published. The purpose decides, not the list: these paths always count, and so does anything else that moves money or decides who may:

- `html/modules/custom/localnodes_platform/modules/localnodes_web3/`
- `html/modules/custom/localnodes_consensus/`
- `contracts/`
- the practice fund: `recipes/localnodes_practice_fund/` and `scripts/ops/relayer-funding/`
- the workflows that give a site its money or turn it on: `.github/workflows/provision-instance.yml`, `funds-on.yml`, `fund-practice-relayer.yml` and `practice-token.yml`, with their tests in `scripts/ops/tests/`
- the web3 steps of `docker/entrypoint.sh`: enabling `localnodes_web3`, `drush localnodes-web3:check` and the fee service enrolment
- the `gas-sponsor-relayer` service (its image pin and settings) and the web3 settings in `docker-compose.yaml`, and the web3 settings in `html/sites/default/settings.php`
- the web3 guard: `scripts/ci/check-web3-gates.sh` and `.github/workflows/web3-gates.yml`
- the workflows that spend test-network money on their own: `.github/workflows/nightly-wallet-e2e.yml`, `governance-smoke.yml` and `governance-judge.yml`
- who may move a group's money: the treasury permissions in `html/modules/custom/localnodes_platform/src/Account/AdministratorPermissions.php` and any role or permission config that grants them
- the versions of `siwe_login`, `safe_smart_accounts`, `group_treasury`, `safe_governance` and `gas_sponsor` in `composer.json` and `composer.lock`, any patch to them, and any release of them
- this section

The rule:

- **Another provider reads it.** The reviewer is always a different provider from the one that wrote the change. Claude's work is read by Codex (OpenAI), or by Gemini (Google) when Codex can't run. Codex's work is read by Gemini. Claude never gates: a Claude read may run as an extra pass, but it never clears the gate, and that includes Claude models offered inside other tools.
- **The read covers the whole range being published:** every commit since the last reviewed commit that was published, not only the last one.
- **Publish with no open HIGH.** HIGH means the reviewer's top two levels (Codex's P0 and P1). A finding below HIGH becomes a todo (an issue or a todo entry) and does not hold the change. Severity is the reviewer's label. A HIGH closes only by a fix the confirm read accepts, by cutting the change, or by the maintainer's decision, written down with the change and naming the finding it accepts; never by relabelling it.
- **Two reads of the candidate, then one fix round and one confirm read.** The candidate gets a first read and a second, independent read in a fresh session, even when the first is clean. Fix the HIGH findings from both in their own commit, then have one confirm read of that fix. If a HIGH is still open after it, stop: the change is re-planned or cut. There is no third read.
- **Record the review with the change:** the reviewer's model, its provider, the commits it read (from which commit to which), and its verdict. A review without that record does not count.
- **If no other provider can review, the change waits.** When the provider that should read it is signed out, out of quota or not installed, and no other eligible one can run, the change is not pushed. A Claude review never stands in for the missing one.
- Tests still gate: they pass on the same code that is published. The same code means the same git tree, with every file identical; the commit may differ. A push to `main` skips its tests only when a green run of `build-image.yml` in this repository passed them all on that tree in the last 7 days. Otherwise they run.

The review needs a local machine with Codex (or Antigravity) signed in. A cloud session has neither, so a change that moves money is made in a local session.

These rules are for practice money on a test network. Real money will need a stricter gate, not yet set.

## Agent files

- `AGENTS.md` is the instruction file for every agent: Claude Code, Codex, Antigravity and Infinitary. Edit it, not `CLAUDE.md`. `CLAUDE.md` only imports this file for Claude Code. Keep `CLAUDE.md` a real file, not a symlink: Claude Code will not edit through a symlinked `CLAUDE.md`.
- No imports in `AGENTS.md`. Only Claude Code expands an import line; the other tools would read it as plain text. Keep the file under 24 KB: Antigravity cuts rule files at 24,000 bytes, and Codex reads 32 KiB of project instructions by default (configurable).
- Skills live in `.claude/skills/<name>/SKILL.md`. `.agents/skills` is a symlink to that folder, so Codex and Antigravity find the same skills. Add or change a skill in `.claude/skills/`; never copy one into `.agents/`. On Windows, keep the checkout inside WSL so the symlink survives.
- Use the Agent Skills frontmatter: `name` (the same as the folder), `description`, and optionally `license`, `compatibility` and `metadata`. Keep each `SKILL.md` under 24 KB, with long tables moved to a `references/` folder beside it.
- There is no `GEMINI.md`, `.gemini/` or `.codex/config.toml` on purpose: Antigravity reads `AGENTS.md`, Gemini CLI is not used, and a `.codex/config.toml` stops some review tools from running in this repo.
