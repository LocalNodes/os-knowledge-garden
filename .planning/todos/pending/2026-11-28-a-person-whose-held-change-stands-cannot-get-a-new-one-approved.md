---
created: 2026-11-28
title: A person whose held change stands can't get a new one approved
area: localnodes_platform and localnodes_web3, the members-only wait for a group fund's steps (found beside the held-steps fix, hub branch held-steps-follow-the-step)
source: Codex on the held-steps fix (worktree p441-setup-leak-run, .chief-reviews/held-steps-codex-r2-first.md finding 4.); from reading and in-memory runs
severity: MEDIUM (the reviewer's rating)
gate: LAUNCH GATE since 2026-11-28: it exists only inside a members-only group's wait; it blocks no cut, tag or switch and no new work starts on it. The held-steps fix beside it, on hub branch held-steps-follow-the-step, is being finished inside its bound; this todo itself gets no work.
---

A member's approval is held in a members-only group; the group stops using the fund; an open group takes it and the same member joins it. Their old change still reads "waiting", so joining makes no new change, and the approve button leaves the old one out. That member can't be given a vote there; other people's approvals work.

Fix: keep the held history apart from the waiting list, so a new membership makes its own change without reviving the old one.
