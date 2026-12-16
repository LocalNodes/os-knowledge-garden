---
created: 2026-11-26
title: A person who leaves a members-only group reads only the replies that existed when they left
area: localnodes_platform (DepartedAuthorAccess, the comment queries and rendering)
source: owner, 11-26 (register G16, refining G4): he agreed, but said it does not need to hold up the MVP. The finding: Codex, administrator-role work, kept HIGH under the privacy exception.
severity: HIGH (the reviewer's rating; recorded as the owner's choice until built)
gate: after the pilot path; in no cut now
---

Today (G4 as built) a person who leaves keeps reading the pages they wrote with every reply, including replies written after they left. Change: they keep their own page and the replies that existed at the moment they left; later replies are not shown to them, consistently across entity access, queries and comment rendering. Needs the leaving time per person and group (check whether it is stored) and tests for a reply just before and just after leaving.
