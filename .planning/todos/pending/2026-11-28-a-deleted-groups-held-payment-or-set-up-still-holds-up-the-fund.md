---
created: 2026-11-28
title: A deleted group's held payment or set-up still holds up the fund
area: localnodes_platform and localnodes_web3, the members-only wait for a group fund's steps (found beside the held-steps fix, hub branch held-steps-follow-the-step)
source: Codex on the held-steps fix (worktree p441-setup-leak-run, .chief-reviews/held-steps-codex-r2-first.md finding 3; .chief-reviews/held-steps-codex-first.md finding 3 and 4; second pass of 7ec1308b3 finding 3.); from reading and in-memory runs
severity: MEDIUM (the reviewer's rating)
gate: LAUNCH GATE since 2026-11-28: it exists only inside a members-only group's wait; it blocks no cut, tag or switch and no new work starts on it. The held-steps fix beside it, on hub branch held-steps-follow-the-step, is being finished inside its bound; this todo itself gets no work.
---

When a members-only group is deleted while a signed role batch or a voting set-up of its fund is held, the site drops its held approvals only. The batch stays at its place in the fund's order, so a later ordinary payment waits behind a payment that is never sent; a group that later uses the fund finds a batch still in progress; the unfinished set-up stays queued and blocks a new set-up for that fund. Money is not moved or lost; the fund is stuck until someone steps in.

Fix: give a deleted group's steps an end state ("dropped") that keeps them from ever running, take them out of the queue and the batch in progress, and free the fund's place in the order the safe way (remove an unused last payment, or a do-nothing payment where later ones wait).
