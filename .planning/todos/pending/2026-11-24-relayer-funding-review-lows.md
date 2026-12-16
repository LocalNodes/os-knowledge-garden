---
created: 2026-11-24
title: Practice relayer funding job, four LOW review findings
area: web3 / ops
source: Gemini code read of fresh3 p23-signup a881a397 (merged to hub main as 81640545), file .chief-reviews/p23-signup-a881a397-antigravity.md in the p23-signup worktree; Codex read the same ref clean (0/0/0)
severity: LOW (below the H3 bar; a todo, not a fix round)
---

# Practice relayer funding job: four LOW findings

All four are in the manual workflow that sends 0.1 Sepolia test ETH once to a practice site's relayer (`fund-practice-relayer.yml`, `scripts/ops/relayer-funding/fund.mjs`). Test money only. Fix before the first real funding run, or together with the launch-gate todo `2026-11-12-relayer-funding-reorg-and-nonce-reservation.md`.

1. **Commit text names plans and review rounds.** The landed commits `c8feca94`, `3a6fce99` and `a881a397` mention lane names, plan ids (B4, B6, 23, 23.1) and "Codex MERGE". The public-repo rule keeps these out of commit text. They are on hub main now, so rewriting is not possible there; squash or reword them when this slice is published to the public repository.

2. **`rpc()` trusts any HTTP answer** (`fund.mjs:93-108`, `:174-175`). It checks neither `res.ok` nor that the body has `result` or `error`. A 429 or 502 with a body like `{"message":"rate limited"}` becomes `result: undefined`, so:
   - a missing `baseFeePerGas` defaults to `0x0` and the job signs an underpriced transaction that can sit in the mempool, leaving the record `pending`;
   - the receipt poll treats it as "not mined yet" and spends all 36 polls;
   - other reads throw a `TypeError` and stop as `unexpected` instead of `rpc_error`.

   Fix: treat `!res.ok` or a body with neither `result` nor `error` as `{ error: 'http_error' }`, and stop with `rpc_bad_answer` when the block or its `baseFeePerGas` is missing.

3. **Reconcile accepts a missing destination** (`fund.mjs:207-214`). `lower(undefined) === lower(undefined)` is true. A corrupted `pending` record with no `to`, an empty relayer address and a contract-creation raw transaction would pass the check. Fix: require both `tx.to` and `r.to` to match the address pattern.

4. **No fetch timeout** (`fund.mjs:96`, `:120`). A stalled connection to the RPC or the sign-up app hangs the job until the 15-minute job limit, with no `FUNDING_STOP` line in the summary. Fix: `signal: AbortSignal.timeout(30_000)` on both fetches.
