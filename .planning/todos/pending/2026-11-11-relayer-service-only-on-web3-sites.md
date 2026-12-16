---
created: 2026-11-11
source: orchestrator ruling in 25-ORCH-INBOX.md ("item 5 rulings: R1 (a), R2 (a), R3 (a)"), R3 option (b)
area: docker-compose.yaml, .github/workflows/provision-instance.yml, Coolify deploys
gate: LAUNCH (not this publish)
---

# Only web3 sites run the gas-sponsor relayer

## The fact, checked 2026-11-11 (fresh3 hub main ea19170f, relayer 7adf97d)

**Yes: a site with `WEB3_ENABLED` off starts the relayer service today.** Every plain site pulls and runs a service it never uses.
- `docker-compose.yaml`: the `gas-sponsor-relayer` service has no `profiles:` key and `pull_policy: always`. A plain `docker compose up` (which is what Coolify runs) pulls `ghcr.io/localnodes/gas-sponsor-relayer` on every deploy and starts it, whatever `WEB3_ENABLED` says. It also gets its own `relayer-data` volume.
- The relayer itself is safe when web3 is off: unless `WEB3_ENABLED` is exactly `true`, it reads no key, and every route except `GET /healthz` answers 503 `web3_disabled` (relayer `src/config.js:53-65`, `src/server.js:3`, README). So the cost is a pull, a running container, a volume and a healthcheck. It is not a key in use.
- `provision-instance.yml` (around line 634) has no `WEB3_ENABLED` condition. It makes a fresh `SPONSOR_RELAYER_PRIVATE_KEY` and `SPONSOR_RELAYER_TOKEN` for every new instance and stores them as Coolify env vars. So a plain site also holds an unused (unfunded) sending key.
- One more consequence: while the GHCR image does not exist or is private, `compose up` fails at the pull on every site, web3 or not. The Phase 25 publish avoids that by pushing the fresh3 PR only after the image and the digest pin exist (R3 (a)).

## Wanted

- The relayer service gets `profiles: ["web3"]` (or an equivalent), so a site with web3 off never pulls or runs it.
- Web3 sites start it: decide between `COMPOSE_PROFILES=web3` set by provisioning when web3 is on, or another switch. Check that Coolify honours `COMPOSE_PROFILES` for compose apps before choosing it.
- Provisioning makes the relayer key and token only when the instance is provisioned with web3 on. An instance that turns web3 on later gets them then (one step, documented).
- `opensocial` has no `depends_on` on the relayer today. Keep it that way, so a web3-off site never waits on it.
- Update the deploy docs (CLAUDE.md "Optional Web3" paragraph, the coolify skill notes) and `compose-env.test.sh` / `provision-workflow.test.sh` to match.
- Test-first where scripts change; Codex gate on the compose and workflow diff, because it changes how every instance deploys.
