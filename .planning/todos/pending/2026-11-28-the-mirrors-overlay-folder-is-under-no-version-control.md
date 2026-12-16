---
created: 2026-11-28
title: The mirror's overlay folder is under no version control
area: CI, the mirror's overlay folder on the desktop; nothing in this repository
source: the change of the mirror's workflow on 2026-11-28
severity: LOW (not rated by a reviewer); no member is affected, a wrong edit there costs a mirror run
---

The folder that holds the mirror's own workflow is a plain folder. A change there has no history, no review point and no way back except a hand-made copy, and it rides the next mirror run of whoever starts one.

To do: put the folder under git with a hub on the desktop (or move it into this repository under a folder the snapshot script reads), and have the snapshot script take it from a named commit.
