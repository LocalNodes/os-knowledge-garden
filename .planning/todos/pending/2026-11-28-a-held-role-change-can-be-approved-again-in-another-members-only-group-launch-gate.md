---
created: 2026-11-28
title: A held role change can be approved again in another members-only group (launch gate)
area: localnodes_platform and localnodes_web3, the members-only wait for a group fund's steps
source: Codex twice on the held-steps fix after its fix round (worktree p441-setup-leak-run, .chief-reviews/held-steps-codex-r2-first.md finding 2 and held-steps-codex-r2-second-pass.md finding 2); from reading and in-memory runs
severity: HIGH (the reviewer's rating)
gate: LAUNCH GATE since 2026-11-28: it exists only inside members-only groups; it blocks no cut, tag or switch. Work on it was already in progress when the rule came, so the accounts lane finishes it inside its bound (the saved patch applied once, the tests and the two reads once). Closed, it goes out with the next accounts release as an ordinary fix; not closed, the branch stays and this todo keeps its rating. Hub branch held-steps-follow-the-step; state in the lane's .chief-reviews/held-steps-state-parked.md.
---

A fund is shared by two members-only groups. The first holds a member's role change (an approval, or a signed batch). The first group is deleted, or stops using the fund and the second group withdraws the held batch. An organizer of the second group ticks the member's change again: it is held as a new approval, and once that group is public the scheduled run stores it as a fund payment that can be signed and sent. On the parked branch only the public group's approve button leaves such a change out.

Fix, written and not reviewed (the lane's .chief-reviews/held-steps-touch-unfinished.patch, applies on the parked branch's head): leave held changes out before both approve branches, and let the change's own mark decide in the scheduled release. It needs the full suite, mutation checks and two reads before it counts.
