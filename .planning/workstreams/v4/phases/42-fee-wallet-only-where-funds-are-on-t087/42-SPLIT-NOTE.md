# Phase 42 split note

Branch `p42-fee-service-count` is the product part of the parked phase 42 branch at `32a91c15`, per the laptop lead's split ruling. It was cut from hub main (`b52ac61b`, which already carries the settings-probe salt fix).

The rule it carries: the fee wallet service runs unless a site's `FEE_WALLET_SCALE` is 0. A funds-off sign-up writes 0 and gets no key; practice writes 1. Funds are not turned on later for a site created without them: it is created again with funds on (laptop lead, 2026-11-25).

## Files brought over from 32a91c15

- `docker-compose.yaml`: the relayer's `scale: ${FEE_WALLET_SCALE:-1}` and its comment; no profiles
- `.github/workflows/provision-instance.yml`: funds-off writes `WEB3_ENABLED=false` and `FEE_WALLET_SCALE=0` and no key; practice writes 1; the off-retry refusal; the cleanup fix
- `.github/workflows/funds-on.yml` (new)
- `CLAUDE.md`, `docs/SELF-HOST.md`, `docs/hosting/UPDATES.md`, `html/modules/custom/localnodes_platform/export/RESTORE.md`, `.env.example`
- `scripts/ops/tests/provision-workflow.test.sh`, `scripts/ops/tests/funds-on-workflow.test.sh`, `scripts/ops/tests/fake-curl.py`
- `scripts/ops/tests/compose-env.test.sh`, without the governance-judge and nightly compose `up` guards and their `up_lines` helper (todo 2026-11-24-workflow-guards-without-shell-text); `wf_code` stays because the writer checks use it. The settings-probe line is main's.

## Left as on main

- `tests/e2e-live/scripts/workflow-check.sh`
- `.github/workflows/governance-judge.yml`, `.github/workflows/nightly-wallet-e2e.yml`
- the phase 42 planning files of the parked branch

## Keys are written only at first provisioning (laptop lead, 2026-11-25)

A secret name is written only by the run that creates its row; an existing row is never replaced or deleted by a workflow, whatever it reads as. The rows of a new site are created with the site, so this means the run that creates the site.

- Both workflows carry one shared copy (sha256-checked) of `secret_names`, `created_here` and `check_secret`. Every needed secret name is checked before the step's first write.
- Provisioning: only a run whose Create step made the app (`steps.create.outputs.app_uuid`, passed as `CREATED_APP_UUID`) makes the six secrets, and only over what a new app shows (empty or the compose default). A retry keeps a name whose rows all hold one value and refuses anything else ("create the site again, or the site's owner must place the key"). The cleanup on a retry deletes nothing under the six names.
- funds-on never makes, writes or deletes a key or token. A site created without funds: "Funds cannot be turned on for a site that was created without them. Create the site again with funds on." A funds site with its key or token not shown as held is refused; only the owner places keys.
- The marker read check of 729ea3e5 (`LOCALNODES_READ_CHECK`, `prove_reads`, `remove_read_check`) is removed; Codex's HIGH on it (selective blanking) is answered by the rule: a later run never writes or deletes under a secret name, so what the host shows cannot cause either.
- Open (todos): what the real host sends for an empty setting (`null` unverified; the first practice provisioning of staging is the check); an empty row left by an interrupted first run needs the owner's hand or a new site.
