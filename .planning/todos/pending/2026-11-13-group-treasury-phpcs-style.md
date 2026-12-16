---
created: 2026-11-13
title: group_treasury: clear the phpcs style findings the notice work added
area: group_treasury / launch
source: Lane 25 F06 confirm patches READY (2026-11-13 15:50); orchestrator ruling 15:59 (todo, not before the tag)
---

## Problem

phpcs (Drupal, DrupalPractice) finds 101 issues at `1.0.0-alpha8` (`902be56`) against 93 at `1.0.0-alpha7` (`3590ed3`). The 8 new ones are style only:
- `src/Service/PublicNotice.php`: an unused `use` statement, and parameters `$account` and `$group` not described in a doc comment;
- `tests/src/Kernel/PublicNoticeTest.php`: three member variables without doc comments, one array line over 120 columns;
- `src/EventSubscriber/PublicNoticeGate.php`: one long description not starting with a capital.

The 93 older findings are a separate question; this todo covers only the 8.

## Solution

One style commit fixing the 8, then the full suite and a phpcs count back to 93. Ship in the next alpha.
