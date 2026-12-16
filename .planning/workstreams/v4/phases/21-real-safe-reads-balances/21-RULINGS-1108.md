# Phase 21 ruling, 2026-11-08

**Tom gave his OK for the live Sepolia nightly's first push.** He approved FOR-TOM item 4 with a rubber-stamp OK.

- The throwaway test wallet is in the CI secrets (SYNPRESS_SEED_PHRASE, SYNPRESS_WALLET_ADDRESS 0xc0eE…A4c9). It holds about 1.0 Sepolia ETH after the 25-03 smoke spent a little.
- The archive-read RPC key is optional and not provided. Use the registry's public RPC, and record any archive-only test as skipped with the reason.
- 21-45B and 21-46 may proceed. The workflow change reaches GitHub through a code-only PR that the orchestrator reviews (Codex as the merge gate). Post the PR's file list in an ORCH-INBOX entry when it's ready.

## 2026-11-08: ORCH RULING: GT 21-pending-repoll, Codex round 3 FIX plus the fresh3 vitest break (one round)

Phase 25 reports that the branch breaks two fresh3 tests in `tests/web3/safe-deploy-flows.test.ts`: the "waits for the public record when the receipt is pending" cases (about lines 387 and 462, perhaps also 523). They time out at 5 s because `untilFinal()` now re-polls at 4 s, then 8 s, for up to 5 minutes. Phase 25 is holding its merge until this is fixed. Fix both items on `21-pending-repoll`, plus fresh3 hub main for the test.

1. **Codex round 3 (dc8c240), the only finding.** In `tests/js/treasury-deployment.test.mjs`, the deferred-answer matrix (about line 243) leaves out `unverified` for both call sites. Add `['unverified', unverified]`. Assert that it leaves "waiting", shows no Done and no error, and leaves no timers.
2. **fresh3 tests.** Change the pending cases to use `vi.useFakeTimers()` and advance time. Then assert the real behaviour:
   - The page stays on "waiting" after the first pending answer.
   - update-deployment is asked again: the `fetch:update-deployment` count goes above 1 after 4 s and again after 8 s more.
   - A later `confirmed` answer gives exactly one Done.
   Add one case where every answer stays pending until the 5-minute limit: it ends on "waiting" with no error and no timers left.
   Do not shorten the production schedule just for tests. If fake timers truly cannot drive the code path, an injectable schedule is acceptable as a fallback: a constructor or option parameter, defaulting to 4 s / 8 s / 5 min. Say which route you took.
3. Run the GT node tests and the fresh3 root vitest. Paste the counts. The whole root vitest run must pass, not only this file.
4. Report here with the commits for both repos. The orchestrator then runs one incremental Codex round over the GT diff from dc8c240 and the fresh3 test diff. On MERGE, Phase 25 merges the branch, and the orchestrator tags group_treasury 1.0.0-alpha2.
