---
created: 2026-11-11
title: "Public pull request 63: Codex's three hardening notes (judge relayer input, Coolify token scope, compose default passwords)"
area: launch
source: "Codex publish-gate pass on the Phase 25 pull-request tree (r3, 90be473c), verdict MERGE with notes; output kept at desktop ~/orch/pr-r3-codex.md"
---

Launch-gate todo. The publish-gate pass found no blocker and no leak. It left three notes; none blocks a pilot with funds and votes off.

1. **The judge workflow builds whatever relayer repository and commit the person starting it names** (`.github/workflows/governance-judge.yml`, inputs `relayer_repo` and `relayer_sha`, about line 88), and that container gets the CI relayer key (`tests/e2e-live/compose.governance.yaml:37`). Only someone with write access can start it, and only from main, so a fork cannot. Fix: fix the repository to `LocalNodes/gas-sponsor-relayer` in the workflow and refuse a commit that is not on that repository's main.
2. **`COOLIFY_API_TOKEN` is in the job-level environment of `provision-instance.yml`** (about line 80), so every step can read it. This is older than the pull request. Fix: move it to the steps that call Coolify.
3. **`docker-compose.yaml` still falls back to known default database passwords** (about lines 130 and 131) when the variables are unset. Provisioning generates real ones and the self-host guide generates them before the first start, so only someone who skips the guide is exposed. Fix: require the variables (compose `${VAR:?message}`), and check the hosted template and the test overlays still start.

Also noted there, already fixed in r4: the test fixture address at a real-looking domain.
