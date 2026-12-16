---
title: The ops-script tests run in no pipeline, so a red goes unseen
created: 2026-11-24
area: ci
gate: launch
---

# The ops-script tests run in no pipeline, so a red goes unseen

`scripts/ops/tests/` holds 21 shell tests (the compose and settings mappings, the provision, teardown and funding workflows, reserved mail addresses and more). Nothing runs them automatically.

Checked on 2026-11-24, by reading:
- No workflow in `.github/workflows/` runs any of them. Three workflows name one in a comment as the thing that holds the workflow to its rules (`provision-instance.yml`, `teardown-instance.yml`, `fund-practice-relayer.yml`), but none calls it.
- The private mirror's suite (`~/orch/ci-mirror-overlay/.github/workflows/suite.yml` with `.ci/run-shard.sh` and `shard.py`) has no mention of `scripts/ops/tests` or of any `.test.sh` file.
- Lanes run them by hand when they touch those files.

What it cost: nine cases of `compose-env.test.sh` (three settings mappings: the host report address, the backup AI provider, the AI address) have been red on main since commit `595fecf4`, which made the settings file refuse to load without a sign-in salt; the test's probe gives it none. Nobody saw it. Phase 42's branch fixes the probe.

Do: run `scripts/ops/tests/*.test.sh` in the mirror's suite, as its own unit so a red is named, with the tools they need present (php, jq, docker for some, the funding folder's packages installed from its lockfile). List any test that cannot run there and why.
