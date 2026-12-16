---
created: 2026-11-26
title: A site administrator outside the group can read a group fund payment's data
area: safe_smart_accounts SafeTransactionController::transactionApiAccess() and the /data route
source: Codex plan read of phase 48 (.chief-reviews/p48-plan-codex-read.md in the plans-pay-it-yourself worktree, HIGH 3, "The private-data disclosure keeps HIGH regardless of frequency")
severity: HIGH (Codex's rating; unverified: from reading only, no run)
gate: the chief's word; phase 48's F40 gate (48-CONTEXT D-05) requires the four-person tests that would catch it
---

The payment routes allow any account with "administer safe smart accounts" (SafeTransactionController.php transactionApiAccess(), the `administer safe smart accounts` branch). This is true at fffd88c (vfr-p39-offer-returns), at the released 1.0.0-alpha9 and at p44-2-members-and-approvers 1a108eb. The /data route then returns the payee and the call data (SafeTransactionController.php:241-264 @fffd88c). Register D31 refuses administrators outside the group the details.

No custom module on hub main grants that permission (grep of html/modules/custom). Whether a site role holds it is unknown: Drupal's administrator role holds every permission today, so it does. Register G15 (11-26 night) makes the site administrator role a fixed allow list; whether that list includes "administer safe smart accounts" decides most of this. The first account (user 1) can still do everything. Not run.

Fix direction: on a group fund, the group's own rule decides (F40 for sending, D31 for reading), and the site permission adds nothing. Tests cover four people: the person being paid, an approver, an ordinary member, and an administrator outside the group.

Added 2026-11-28 (triage of the Gemini reads, row 4), now a LAUNCH-GATE item: the same rule also covers filters and sorts on the site's JSON:API for payments; HIGH from a reviewer (Gemini), a privacy finding, from reading, no run; only a site administrator outside the group reaches it, and published sites answer 404 on JSON:API, so under the staff-only rule of 2026-11-28 it blocks no pilot cut or release.
Before launch: a test for that administrator filtering and sorting on protected payment fields, the fix in the accounts module, two reads; review lead-handoff/chief/reviews/accounts-alpha10-readers-gemini.md (HIGH 1).

Added 2026-11-28 (owner's direction, register A11-1128): this is a prerequisite of switching the site's JSON:API on, not only a launch-gate item.
