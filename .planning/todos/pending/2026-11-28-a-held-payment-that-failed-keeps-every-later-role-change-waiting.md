---
created: 2026-11-28
title: A held payment that failed keeps every later role change waiting
area: localnodes_platform and localnodes_web3, the members-only wait for a group fund's steps (found beside the held-steps fix, hub branch held-steps-follow-the-step)
source: Codex on the held-steps fix (worktree p441-setup-leak-run, .chief-reviews/held-steps-codex-r2-first.md finding 5; second pass of 7ec1308b3 finding 4.); from reading and in-memory runs
severity: MEDIUM, unlikely (the reviewer's rating)
gate: LAUNCH GATE since 2026-11-28: it exists only inside a members-only group's wait; it blocks no cut, tag or switch and no new work starts on it. The held-steps fix beside it, on hub branch held-steps-follow-the-step, is being finished inside its bound; this todo itself gets no work.
---

A signer carries out a held batch outside the site and it fails; the site records "failed". The hold ends only for a payment carried out, withdrawn or gone, so a failed one keeps the whole voting record's role changes waiting for good, and it can't be withdrawn once it has a send record.

Fix: settle a failed held payment so it can never be sent, while the changes it carried stay held and later ones go ahead.
