---
title: Payment pages show a payee's name to people outside the group who can reach a fund
created: 2026-11-25
area: safe_smart_accounts / group_treasury (payment pages)
rating: HIGH (Codex, both passes on plan 46.2-02, reading plus a PHP probe), kept at its rating
gate: hard cut condition of plan 46.2-02 Task 4 (visitors see the demo fund); before any group opens its fund pages to non-members
---

# Payment pages follow D28 and D31

Source: Codex, briefs `.chief-reviews/plans-demo-fund-brief.md`, ref `a3c7b9c48`, both passes. Held as a hard cut condition, not fixed or relabelled in plan 46.2-02.

The payment renderer (`safe_smart_accounts/src/Ui/PaymentView.php` :264, :424, :850) returns a resolved payee's name even when profile access is denied, and shows an address copy control for unresolved payees, in lists, page titles and details. Anyone who can open a group's fund pages without being a member reaches it, for example a site manager through the outsider role's admin permissions. D28 says outsiders and signed-out visitors see no payee name or address; D31 says members and the fund's approvers read the details.

Needed: one boundary across lists, titles, details, HTML attributes and cache variation, tested for anonymous, outsider, outsider manager, member and non-member approver. Owner of the work: the chief to name (plan 46.2-02 question C0).
