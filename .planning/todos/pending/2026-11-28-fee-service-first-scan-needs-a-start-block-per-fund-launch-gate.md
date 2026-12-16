---
created: 2026-11-28
title: The fee service's first look for a fund's questions starts where that fund began, not a fixed distance back
area: gas-sponsor-relayer (the watcher's first scan; the time of a question); the voting module's site side (a group's registration)
source: the fee service lane's own reading on 2026-11-28, while checking a move of an existing instance; from reading, no run for this case
severity: not rated by a reviewer (the lane's own: money, because a wrong answer in the unread range is never challenged)
gate: launch gate: settled before paying by vote goes on at any real-money network
---

When the fee service has no record of where it last looked (its database was lost or recreated, or it is started for the first time on a fund that already votes), its first look goes back a fixed number of blocks from the newest final one and no further. A question asked earlier and still open is never stored, so a wrong answer on it is never challenged and never reported. Asking the service about such a question answers "time unknown", which sends nothing; the watcher still never sees it. The published release has the same rule.

There is no start block anywhere in the service's configuration or in a group's registration today.

To build: one start block per fund, carried in the group's registration (so the voting module's site side sends it when a group registers), and the first look for that fund starting there. Until then the service says in one log line how far back its first look went (ordered separately on 2026-11-28).
