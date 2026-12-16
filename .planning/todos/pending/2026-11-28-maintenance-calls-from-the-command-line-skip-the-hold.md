---
created: 2026-11-28
title: Maintenance calls from the command line skip the hold
area: localnodes_platform and localnodes_web3, the members-only wait for a group fund's steps (found beside the held-steps fix, hub branch held-steps-follow-the-step)
source: Codex on the held-steps fix (worktree p441-setup-leak-run, .chief-reviews/held-steps-codex-r2-first.md finding 6; second pass of 7ec1308b3 LOW.); from reading and in-memory runs
severity: LOW, unlikely (the reviewer's rating)
gate: LAUNCH GATE since 2026-11-28: it exists only inside a members-only group's wait; it blocks no cut, tag or switch and no new work starts on it. The held-steps fix beside it, on hub branch held-steps-follow-the-step, is being finished inside its bound; this todo itself gets no work.
---

Someone with shell access to the server who runs the voting module's set-up or role-change steps by hand (drush php) is not stopped by the hold; ordinary members and staff on the site have no such path.

Fix: check the hold in the voting module's own entry points too (needs an upstream hook or a patch), or state it as an operator rule.
