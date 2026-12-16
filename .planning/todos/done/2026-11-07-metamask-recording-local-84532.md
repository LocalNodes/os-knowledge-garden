---
created: 2026-11-07
title: Finish the real-MetaMask recording on the local 84532 chain (21-45 Task A, deferred out of Phase 21)
area: testing
resolves_phase: 21 (back in Phase 21 after the rerun)
status: resolved
resolved: 2026-11-07
resolved_by: run 20261107T095112Z (21-45 Task A, Sent with real MetaMask)
files:
  - tests/e2e-live/local-anvil.e2e.ts
  - tests/e2e-live/metamask-steps.ts
  - tests/e2e-live/cache-local.ts
  - tests/e2e-live/wallet-setup/local/anvil-local.setup.ts
  - tests/e2e-live/browser-args.ts
  - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-45-HANDOFF.md
---

## Resolved

Run 20261107T095112Z reached "Sent" with real MetaMask on the local 84532 chain, with one
local stub (tx-sentinel `/networks`). See 21-45-SUMMARY.md and e2e-evidence/SYNPRESS.md.

## Why

Ruling R-D wanted a real wallet extension's prompts on record for SIWE, group fund set-up,
propose, two approvals and send. 21-45 Task A ran out of its 4-cycle budget on 2026-11-07.
The injected-wallet suite (21-43 rerun, run 20261107T083751Z) covers the same flows and reaches
"Sent" on both chains, so this is evidence strength, not a product gap.

## Where it stopped

- Works, recorded (run 20261107T092010Z): the host block probe, and SIWE sign-in through real
  MetaMask 13.13.1 (connect, then the signature).
- Fails: group fund set-up. MetaMask showed a transaction prompt and our step confirmed it, but
  the site showed "Something went wrong on our side, and nothing was sent." and no
  update-deployment POST followed. Root cause not found (no cycle left).
- Not reached: propose, both approvals, send.

## Root cause found later the same day

`21-45-MM-SETUP-RCA.md`: after Confirm, MetaMask 13.13.1 fetches
`tx-sentinel-ethereum-mainnet.api.cx.metamask.io/networks`. The host block stops it, and
MetaMask fails the send with -32603 "Failed to fetch". Nothing reaches the chain. Next step:
answer that request locally (`context.route` on MetaMask's service worker, response shape from
the 13.13.1 bundle), with the host block unchanged. The steps below are mostly answered by the
RCA.

## After the extra cycle (run 20261107T094421Z)

With the tx-sentinel stub, set-up passes with real MetaMask. The run stopped at propose on a
test assertion, now fixed but not run. Next: `SKIP_CACHE=1` and run the recording (the cache
in tests/e2e-live/.cache-synpress/local-anvil is current). If another MetaMask service blocks
a later step, stub it the same way and record it in SYNPRESS.md.

## Start here

1. Read 21-45-HANDOFF.md ("Deferred" section): what's Synpress's, what's ours, what each
   cycle found.
2. Rebuild the cache and run only the set-up test with MetaMask's prompt text kept (the
   `metamask prompts` attachment is written only after a step passes; attach it in a
   `finally`).
3. Check, in this order:
   - the wallet's network for fresh3.test at deploy time (MetaMask 13 keeps a network per site);
     did the site ask to switch to 0x14a34, and did MetaMask switch?
   - whether the transaction reached anvil (`cast tx` on the hash, or the anvil log);
   - the site's own console error in the trace (transaction-manager.js).
4. Keep the rules: host block unchanged, nothing patched in node_modules, anvil keys only,
   runs at least 5 minutes apart (SIWE nonce limit).
