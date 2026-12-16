---
created: 2026-11-28
title: On the first practice site that runs the new fee service image, the walk reads the service's log for "finalized block unknown"
area: the site cut that pins the fee service's image (docker-compose.yaml), and that cut's walk (tests/walk/)
source: the laptop lead at the fee service's publish on 2026-11-28
severity: not rated (a check that no run has made yet)
gate: before paying by vote goes on at any site; part of the walk of the cut that carries the pin
---

The fee service now reads only final blocks. Every run so far used a fake network; no run has shown that the live test network's endpoint a site uses actually serves the final-block mark. If it does not, the service logs "finalized block unknown" and reads nothing.

The pin by digest goes into the site's compose file with the cut that carries the voting module's tag, not before. On the first practice site that runs the image, the walk reads the service's log: that line must not appear, and the first look's line (how far back it looked) is quoted in the walk's summary.
