---
created: 2026-11-24
area: relayer src/sends/safeCreate.js, fund creation with a small fee balance
source: phase 45 final scoped Codex look at ee03fe9..c29b60e (2 MEDIUM; the chief ruled these are todos, with no code change in this round)
---
# How the second fee estimate tells a connection failure from a real revert

This applies only when the fee account holds a small balance below the cost and the second, account-less estimate fails.

1. **A plain-worded connection failure is still held.** At `safeCreate.js:176`, a cause with the message `connection refused` (not `ECONNREFUSED`) matches neither the transport names nor the transport words. When it is wrapped in an error worded as a revert, the answer is the held 409 instead of the retryable 502.
2. **A revert reason containing a transport word becomes retryable.** At `safeCreate.js:331`, the transport words are matched against all of the error text, including the revert reason. A genuine `execution reverted: timeout` therefore answers 502 and is retried, although nothing failed in transport.

**Fix.** Classify by error type and code along the cause chain, using viem's HttpRequestError and TimeoutError, the socket codes and the RPC codes, instead of words in free text. Leave out the revert reason. Write both cases as failing tests first.

**Impact today.** These cases are rare and practice network only. For case 1, the cost is a held creation that the site can ask for again once the operator clears it. For case 2, the cost is a retry loop that keeps failing until the slot gives up, with nothing spent, because nothing is broadcast.
