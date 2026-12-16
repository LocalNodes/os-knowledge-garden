---
created: 2026-11-25
title: Decisions and group set-up: six points from the second code read
area: localnodes_consensus, localnodes_group_setup (phase 25.3)
source: Codex second pass, fresh sessions on the written reviewer briefs, ref 44009aad; outputs in the chief's folder (`lead-handoff/chief/reviews/second-pass-p253-partA.md`, `-partB.md`, `-partC.md`). Verdicts: A "0 HIGH, 3 MEDIUM, 0 LOW"; B "0 HIGH, 2 MEDIUM, 0 LOW"; C "0 HIGH, 1 MEDIUM, 0 LOW".
severity: MEDIUM (the reviewer's rating, all six; from reading, none run)
---

Below HIGH, so no fix round; the work went into public cut 1125f as read.

Part A
1. A blocked account's leaving is dated when cron finds it, not when the block was saved.
2. Two roster endings in the same second can be mixed up.
3. An exception in one listener loses the later events of the same dispatch.

Part B
4. A round withdrawn because the roster changed cannot be replaced from the screen: the change page refuses it. (Closest to the main path of the six; look at this one first.)
5. The "not on the roster" error is not announced to a screen reader.

Part C
6. Hidden advanced-rule fields are still validated after switching to simple rules.

Each needs a failing test before a fix. The reviewer's own words and file lines are in the three output files.
