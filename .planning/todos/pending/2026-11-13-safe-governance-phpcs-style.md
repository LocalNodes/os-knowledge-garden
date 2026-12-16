---
created: 2026-11-13
title: safe_governance: clear the phpcs style findings the notice work added
area: safe_governance / launch
source: Lane 25 F06 confirm patches READY (2026-11-13 15:50); orchestrator ruling 15:59 (todo, not before the tag)
---

## Problem

phpcs (Drupal, DrupalPractice) finds 39 issues at `1.0.0-alpha1` (`a8fde07`) against 3 at the previous drupal.org `1.0.x` head `f889e61`. The 36 new ones are style only:
- 20 indentation lines (ScopeIndent) in `modules/safe_governance_group/src/Controller/VoteController.php` and `ProposalPublishController.php`;
- 10 doc comments whose short description runs over one line: `SetupApproveRouteTest` (6), `SetupApprovalsTest` (2), `GovernancePagesTest`, `SettingsBuilderTest`;
- 4 array lines over 120 columns: `ProposalCreateTest`, `SetupApproveRouteTest` (2), `VoteForwardTest`;
- 1 doc summary without a capital in `src/Service/SetupApprovals.php`;
- 1 method name not in lowerCamel: `SetupRunnerTest::testALaterStopClearsTheRefusal`.

## Solution

One style commit: phpcbf for the fixable ones (23 of them), the rest by hand. Then the full suite and phpcs on the whole module, expecting no output beyond the 3 older findings. Ship in the next alpha.
