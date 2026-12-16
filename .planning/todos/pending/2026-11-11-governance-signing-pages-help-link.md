---
created: 2026-11-11
title: safe_governance's signing pages get the "Hacked or phished? Get help" link
area: governance / member safety
source: 22.1-15 Q13 item 4 (22.1-ORCH-INBOX.md, orchestrator answer: "later, note a todo"); owner Phase 25
files:
  - html/modules/contrib/safe_governance/modules/safe_governance_group/src/Form/ApproveMembersForm.php
  - html/modules/contrib/safe_governance/modules/safe_governance_group/js/approve-members.js
  - html/modules/contrib/safe_governance/modules/safe_governance_group/src/Controller/VotesController.php
---

## Problem
Tom's 2026-11-09 ruling (22.1-RULINGS-1108.md) puts the "Hacked or phished? Get help" link wherever a member is about to sign. 22.1-15 added it beside "Approve payment" (safe_smart_accounts' `hook_safe_smart_accounts_approve_help()`, answered by localnodes_web3) and under the wallet sign-in. safe_governance's own signing pages don't have it yet:
- "Approve changes": `ApproveMembersForm` (the label also changes in `approve-members.js`).
- "Approve the setup": `VotesController` (around line 824).

22.1-15 did not change safe_governance: it is Phase 25's module, and the 22.1 lane does not touch it.

## Fix (Phase 25)
- Give both pages the same link as "Approve payment": the approved copy "Hacked or phished? Get help", linking to `localnodes_platform.safety_help` (`/help/hacked-or-phished`).
- Keep the link optional, the way 22.1-15 did it: safe_governance offers a hook or a render slot, and localnodes_web3 answers it only when the help page's route exists (see `Drupal\localnodes_web3\SiweHelpLink::link()`). safe_governance must not depend on localnodes_platform.
- Put the link next to the primary button, outside anything the JavaScript re-labels.
- Test it the way `SafetyHelpLinksTest` (localnodes_web3) does: the link is there with the module on, and the page renders without it when the route is gone.
