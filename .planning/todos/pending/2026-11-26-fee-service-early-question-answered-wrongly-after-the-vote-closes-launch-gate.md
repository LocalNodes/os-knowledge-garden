---
created: 2026-11-26
title: The fee service can challenge a correct "invalid" answer to a question asked before the vote resolved, and lose its deposit
area: gas-sponsor-relayer, src/answer.js:100-118, src/watcher.js:305-317, the execute endpoint
source: Codex, second pass over the whole published service at 47126d0, 11-26 night (static reading only; nothing was run). Review: lead-handoff/chief/reviews/fee-service-owed-A-second-47126d0.md
severity: HIGH (the reviewer's rating, with a realistic path: "Repeatable around ordinary vote deadlines, without the API token or precise simultaneous actions")
gate: LAUNCH GATE, and a hard condition on the fee-service site-side cut: that cut pins only an image that holds this fix. Laptop lead 11-26: until the fixed image is on the sites, nobody sets a group up for paying by vote on any site of ours, and the vote-paid second wave reaches no cut. Fix lane started 11-26.
---

The reviewer's words:

> HIGH: An early Reality question can change from INVALID to an incorrect payable answer. Location: src/answer.js:100-118, src/watcher.js:305-317. The repository's SafeSnap template requires a question asked before the proposal resolves to remain INVALID. The answerer instead uses the proposal's current state and never checks when the question was asked. How: An outsider asks a real proposal's question shortly before voting ends and posts INVALID. Initially the watcher agrees. After voting closes, it computes YES or NO and spends twice the existing bond challenging the correct INVALID answer. A correct arbitration can then cost the service its bond. Likelihood and harm: Repeatable around ordinary vote deadlines, without the API token or precise simultaneous actions. One attempt per closing proposal is plausible. HIGH also follows your exception for losses beyond one small fee. Fix: Bind decisions to the question's creation time and the proposal's resolution time. Preserve INVALID for early questions across the answer endpoint, watcher, and execute endpoint.

Not new with the publish of 11-26: both files differ from the first public release (9d811c8, 11-11) only in comment lines. At risk by this reading: the fee account's own deposit, not a group's fund; practice money on a test network today.
