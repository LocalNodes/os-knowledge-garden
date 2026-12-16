---
created: 2026-11-28
title: A member who joins while the group's lock is held waits for the next cron pass; no test holds the lock
area: localnodes_consensus, RosterManager approveAutomatically
source: the decisions build's plan check (11-28): a statement of its closing plan that no test covers. From reading, not run.
severity: LOW (the lane's own rating, not a reviewer's): two writes on one group in the same instant; unlikely, and the next cron pass puts the member on the list
gate: none
---

When someone joins a group whose every way in needs approval or an invite while another write holds that group's lock, approveAutomatically logs the busy lock and leaves them off the list of the people who decide; the cron catch-up puts them on it at its next pass.

To build: a Kernel case that takes the group's lock, saves a membership, checks that the member has no entry and that one log line names the busy lock, releases the lock, runs cron, and checks that the member is on the list once.
