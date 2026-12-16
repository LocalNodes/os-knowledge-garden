---
created: 2026-11-28
title: The member's report test says it covers an imported page and does not
area: moderation; tests
source: Codex, first read of the built site manager's daily jobs on 63430ebe5 (its table of tests). From reading.
severity: not rated (a note in the reviewer's table)
---

`MemberReportsTest`'s comment says it covers reporting on an imported page, but no method creates an imported page or asserts that Open Social's second Report link is hidden there. The kernel class `ReportProblemTest` (localnodes_import) covers the importer's own link. Either add the page case or correct the comment.
