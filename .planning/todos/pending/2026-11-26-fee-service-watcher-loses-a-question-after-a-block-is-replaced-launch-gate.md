---
created: 2026-11-26
title: The fee service's watcher can permanently miss a question when the network replaces a block it already scanned
area: gas-sponsor-relayer, src/watcher.js:138-146
source: Codex, first pass over the whole published service at 47126d0, 11-26 night (static reading only; nothing was run). Review: lead-handoff/chief/reviews/fee-service-owed-A-first-47126d0.md
severity: HIGH (the reviewer's rating; path rated "unlikely" by the reviewer, kept HIGH under the money exception)
gate: LAUNCH GATE: before any real-money network. Laptop lead 11-26: the public image stays up; fix in the fee service's next change, not as a rush.
---

The reviewer's words:

> HIGH: A reorg can permanently hide a question from the watcher. Location: src/watcher.js:138-146. How it happens: The watcher scans block H. A shallow reorg replaces H with a block containing an outsider's fraudulent module question. The outsider answers "yes." Subsequent scans skip that question permanently, so it receives neither a challenge nor an organizer alert. After the timeout and cooldown, the outsider can execute the proposed transfer directly through the permissionless module. Pilot likelihood: Unlikely; this needs a question in a replacement block that was already scanned. HIGH is retained under your money-movement exception: the exposure is the group's fund balance, currently on testnet. Fix: Persist block hashes and replay unfinalized ranges after reorgs.

Fix as the reviewer says: persist block hashes and replay unfinalized ranges after a reorg; add a test that replaces a scanned block with one holding a question and shows the question is then seen.

Not new with the publish of 11-26: the watcher's discover function (lines 132-148 at 47126d0) is byte-identical in the service's first public release (9d811c8, 2026-11-11, 0.1.0); the whole file differs only by four comment lines elsewhere. Compared by a reader in a clone of the hub repo. Not checked: which commit the older image digest the sites run was built from (9d811c8 is assumed).

## Added 11-26 by the fee-service-early-question lane: the replaced-block part, still open

The watcher change that reads replaced blocks again (hub branch watcher-reads-replaced-blocks, e0f9b87 and 14f7e1f, on 869321d) was not published: after its one fix round Codex still rated these HIGH. Each is from reading, no run. Laptop lead 11-26: those commits stay on the side branch, untouched; the early-question fix (869321d) is published without them. Until this todo is done the exposure on the published service is the one in the original finding: a question in a block the chain replaced after the watcher read it is not read again.

Reviews (static reading only, nothing run), in /home/dev/orca/workspaces/fresh3-orca/fee-service-early-question/.chief-reviews/: fee-service-early-question-e0f9b87-codex-first.log, fee-service-early-question-e0f9b87-codex-second-pass.log, fee-service-early-question-14f7e1f-codex-first.log, fee-service-early-question-14f7e1f-codex-second-pass.log. The three HIGH below are the distinct ones; both passes on 14f7e1f gave the first two.

### HIGH (from reading, no run), Codex first pass on 14f7e1f
1. **HIGH — Replay protection fails without an existing finalized checkpoint.** [src/watcher.js:152](/home/dev/orca/workspaces/fresh3-orca/fee-service-early-question/repos/gas-sponsor-relayer/src/watcher.js:152)

   **How:** An existing installation has scanned through H but has no new `:final` cursor. A reorg replaces H with an outsider’s module question. After an upgrade or downtime, the new watcher starts at H+1, then records a finalized height at or beyond H. That question is permanently skipped. The same gap exists when finalized-block reads fail before the first checkpoint exists; forward cursors still advance. Partial scans can also advance that cursor without establishing a replay anchor.

   An outsider’s wrong YES can therefore escape both challenge and organizer alerts, then authorize their transaction through the module directly. This is **unlikely** during a small pilot, requiring a reorg during startup, upgrade, or initial checkpoint failure. **HIGH follows your exception for money moved beyond one small fee.**

   **Fix:** Establish and persist a conservative replay boundary before advancing scan progress. When upgrading an old cursor, rewind its retained tail. Preserve that boundary through failed finalized reads and partial scans; advance the finalized checkpoint only after covering the required range. Add tests for all three cases.

### HIGH (from reading, no run), Codex first pass on 14f7e1f
2. **HIGH — An orphaned asking time can still cause a challenge against a correct answer.** [src/questionTime.js:33](/home/dev/orca/workspaces/fresh3-orca/fee-service-early-question/repos/gas-sponsor-relayer/src/questionTime.js:33), [src/watcher.js:363](/home/dev/orca/workspaces/fresh3-orca/fee-service-early-question/repos/gas-sponsor-relayer/src/watcher.js:363)

   **How:** An outsider asks shortly before the vote ends; the watcher caches its early timestamp. A reorg re-includes that same question after `end`, and the outsider posts the now-correct YES. The next discovery scan fails—for example, an RPC log request fails—but the tick continues handling stored questions. `questionAskedAt()` returns the cached early time without checking its canonical log. The watcher then spends twice the bond posting INVALID against the correct YES. A successful counteranswer or arbitration can transfer that deposit to the outsider.

   The answer endpoint also trusts this cache before the watcher refreshes it. This combination is **unlikely** on a pilot: it needs a deadline-crossing reorg plus stale discovery. **HIGH follows your exception for deposit losses beyond one small fee.**

   **Fix:** Revalidate unfinalized creation logs before using their timestamps for spending decisions. Cache permanently only after chain finality, or verify the cached block’s identity. If canonical creation cannot be established, return undecided. Test a moved question followed by discovery failure.

### HIGH (from reading, no run), Codex second pass on 14f7e1f
3. **HIGH — Rediscovering a recreated question preserves its closed status.** [src/db.js:321](/home/dev/orca/workspaces/fresh3-orca/fee-service-early-question/repos/gas-sponsor-relayer/src/db.js:321), [src/watcher.js:315](/home/dev/orca/workspaces/fresh3-orca/fee-service-early-question/repos/gas-sponsor-relayer/src/watcher.js:315)

   **How it happens:** The watcher observes a correctly finalized Reality answer and closes the row. Reality’s answer timeout can expire before the relevant chain history is finalized. A sufficiently deep reorg removes the question and answer, then the same question is recreated and answered incorrectly. Replay updates `created_block` and `created_ts`, but preserves `status = 'closed'`. `listOpenWatched()` consequently never judges it again.

   This is an inherited lifecycle gap left unresolved by the replay change. It is **unlikely**, requiring a reorg that undoes an already oracle-finalized question. HIGH is retained because an unchecked YES can permit a payment beyond one small fee.

   **Fix:** Reopen a question when its canonical creation changes, and keep terminal oracle observations provisional until chain finality. Preserve outstanding send reservations while reconciling the old incarnation. Test recreation of a previously closed row.

### The same two as the first pass's 1 and 2, in the second pass's words (from reading, no run)
1. **HIGH — Scanning can advance without establishing a replay checkpoint.** [src/watcher.js:152](/home/dev/orca/workspaces/fresh3-orca/fee-service-early-question/repos/gas-sponsor-relayer/src/watcher.js:152)

   **How it happens:** On first startup, the finalized-block read fails, but scanning succeeds through block 1000 and advances the ordinary cursor. A reorg replaces block 995 with an outsider’s module question. With no `:final` cursor, later scans start at 1001 and miss it. This persists if finalized reads remain unavailable. An existing database has the same bootstrap gap: after downtime, the first new scan can record a finalized height beyond an already-replaced, unexamined block.

   An outsider can answer that missed question YES and execute its transactions directly through the module. This is **unlikely** on a small pilot, requiring a reorg during the affected period; it remains HIGH under your exception for money moved beyond one small fee.

   **Fix:** Persist a conservative replay starting point before advancing any scan cursor. Bootstrap legacy databases by replaying the retained recent range, and retain that starting point when finalized reads fail. Add startup-failure and legacy-cursor regression tests.

2. **HIGH — Cached question times are trusted before their blocks are finalized.** [src/questionTime.js:33](/home/dev/orca/workspaces/fresh3-orca/fee-service-early-question/repos/gas-sponsor-relayer/src/questionTime.js:33)

   **How it happens:** An outsider asks a real proposal’s question shortly before `end`; the watcher caches its early creation time. A reorg moves that same question into a block after `end`. Before the next successful watcher scan, the site calls answer. The endpoint trusts the old timestamp and posts INVALID against a now-valid question. The outsider can challenge with the correct YES and win the relayer’s bond. Discovery failure also leaves the watcher handling questions using stale cached times.

   This deadline-crossing reorg is **unlikely** among a few dozen users. HIGH is retained because the loss includes a bond, beyond one small fee.

   **Fix:** Treat cached times from unfinalized blocks as provisional. Revalidate their canonical creation logs before spending; search the retained replay range if the original block no longer contains the question. Cache permanently only after chain finality. Test an endpoint call after replacement but before watcher refresh.

### LOW, second pass
4. **LOW — Replay is not bounded by the original first-look floor.** [src/watcher.js:153](/home/dev/orca/workspaces/fresh3-orca/fee-service-early-question/repos/gas-sponsor-relayer/src/watcher.js:153)

   **How it happens:** Following a prolonged finality stall, the first scan’s finalized height can lie below `latest - lookback`. The next tick rewinds to that older finalized height, reading blocks preceding the initial discovery range. Across groups, this adds repeated RPC work and delays watcher passes.

   This is **unlikely** under normal Sepolia finality and has limited direct harm.

   **Fix:** Persist the initial discovery floor and clamp replay to it. Do not recompute a moving floor that would skip blocks during downtime. Test a finalized height below the initial floor.


## Added 11-26 (chief 9): the laptop lead moves the gate from the image to the feature

Laptop lead, 11-26: the early-question fix is published with its bounded change (fee service commit 0de4652). "Payment by vote is turned on at no site, test network included, until the whole replaced-block work is closed with two clean reads." No further change rounds on replaced blocks inside that fix; the replaced-block work so far is on the fee service hub branch watcher-reads-replaced-blocks, untouched.

---
title: A question the chain moves to an earlier block is never found again by the fee service, so its asking time stays unknown
area: gas-sponsor-relayer src/questionTime.js (questionAskedAt: re-read at the stored block, then forward to the head only), at 0de4652
source: Codex on 0de4652 (on 869321d), static reading only, no run. Reviews: .chief-reviews/fee-service-early-question-0de4652-codex-first.log and .chief-reviews/fee-service-early-question-0de4652-codex-second-pass.log (lane worktree /home/dev/orca/workspaces/fresh3-orca/fee-service-early-question).
severity: HIGH by the second pass (kept under the money rule, path rated unlikely); MEDIUM by the first pass (unlikely). The reviewers' ratings, not relabelled.
gate: belongs with the launch-gate todo for replaced blocks (same remedy: a recorded finalized boundary and a re-read of everything after it).
---

From reading, no run. What a person would see: a payment whose question the chain moved one block earlier is refused by the fee service (409 question_time_unknown) at the answer or the carry-out step and stays stuck; if someone else answers that question yes, the watcher does not challenge it and organizers get one "cannot decide" alert. A plain-words note by the lane: before 0de4652 (on 869321d) the same event left the old time in use instead.

The fix both readers propose: search the whole range that may have been replaced, including blocks before the stored one (back to the last finalized block), and refresh the stored row from the log found there.

Second pass, in its words (HIGH):
2. **HIGH — A known question moved backward by a reorg loses timestamp recovery permanently.** `src/questionTime.js:63`

   **How:** The watcher records an unanswered question at block 900. A reorg includes that same question at 899 instead. An outsider subsequently posts an incorrect YES. Recovery searches 900 and then 901 onward, never 899. The stored row therefore keeps producing `question_time_unknown`: automatic challenges stop, and legitimate answer/execute requests also remain blocked. Discovery’s `INSERT OR IGNORE` would preserve the stale block even if discovery were changed to replay.

   The watcher emits a `cannot_decide` escalation for the standing YES, but if organizers do not arbitrate, the outsider can execute after finalization. This sequence requires no simultaneous actions, but is **unlikely** on a small pilot. HIGH is retained under your money-loss exception.

   **Fix:** Recover across the whole potentially replaced interval, including earlier heights, using a previously recorded finalized boundary. Refresh existing rows from canonical logs. Also refresh the question used for challenge bookkeeping so reclaim starts early enough to include every answer.


First pass, in its words (MEDIUM):
2. **MEDIUM — A question moved to an earlier block can remain permanently unusable.** [src/questionTime.js:64](/tmp/claude-1001/-home-dev-orca-workspaces-fresh3-orca-fee-service-early-question/6b04aa05-8314-4172-a07b-c0b7b31e0579/scratchpad/at0de/src/questionTime.js:64)

   **How it happens:** A normal payment question is stored at unfinalized block H. A reorg includes the same question in H−1. The next lookup searches H, then H+1 through the head, never H−1. Answer or execute keeps returning `question_time_unknown`, including after H−1 becomes final. Restarts do not repair the stored row. Rediscovery alone would also be insufficient because `insertWatched` uses `INSERT OR IGNORE`.

   This is **unlikely** for a pilot’s few payments, but a normal reorg can cause it without carefully timed user actions. It leaves an otherwise valid payment stuck in the site flow. The watcher likewise cannot decide the affected question, although it alerts on a standing YES.

   **Fix:** Search the whole potentially replaced range, including blocks before the stored height. Refresh creation metadata when rediscovering an existing question, preserving challenge bookkeeping. Add backward-movement cases for answer, watcher and execute.

