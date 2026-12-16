---
created: 2026-11-11
title: watcher fork test can time out waiting for a receipt on the keyless fork; find which transaction stalls
area: gas-sponsor-relayer
grade: LAUNCH (launch gate, orchestrator ruling 2026-11-11)
---

Run 1 of the relayer fork suite at 6a78cf0 (2026-11-11; Pocket keyless, ethereum_sepolia, fork block 12090934) failed one test: `test/fork/watcher.fork.test.js:85`, "a front-run wrong answer is challenged within one tick…".
- The error was viem `WaitForTransactionReceiptTimeoutError` after 182 s, on hash `0xcad0721501828942c2b6f7955191c7ebd40751db64e8b87443a3926b70960fa8`.
- No assertion failed, and the stack held only viem's timer.
- Run 2, at the same HEAD and the same fork block, passed 26/26.

To do: find which transaction in the test stalls (anvil logs, plus `eth_getTransactionByHash` and the receipt for the stuck hash) and why. Possible causes are a slow upstream state fetch on the keyless endpoint, anvil mining, or the relayer's own send. Orchestrator ruling: do not tune the timeout at pilot grade.
