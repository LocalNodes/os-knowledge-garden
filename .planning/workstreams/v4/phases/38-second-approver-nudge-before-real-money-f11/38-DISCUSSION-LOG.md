# Phase 38: Second-approver nudge before real money (F11) - Discussion Log (Assumptions Mode)

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions captured in CONTEXT.md — this log preserves the analysis.

**Date:** 2026-11-24
**Phase:** 38-second-approver-nudge-before-real-money-f11
**Mode:** assumptions (`--auto`; answered by the lane lead from the register, H37)
**Areas analyzed:** Where the nudge appears; the one-approver check and pending additions; how a second approver gets added; dismissal, caching, defaults and wording

## Assumptions Presented

### Where the nudge appears
| Assumption | Confidence | Evidence |
|---|---|---|
| No practice-to-real switch exists; real money only via an admin-added non-test network on create/link | Confident | localnodes_web3 config/install networks `is_testnet: true`; SponsoredFundCreation.php:222-225; SafeAccountFormTrait.php:41-43; TreasuryCreateForm.php:160-172; TreasuryLinkForm.php:276-289 |
| "Before real money" = non-blocking notice on create/link forms for a non-test network | Likely | TreasuryCreateForm.php:213, TreasuryLinkForm.php:213, SafeUi.php:122-136 |
| Card nudge on the active card only, for `manage group_treasury` holders, every one-approver fund | Likely | group_treasury.install:111,133-134; TreasuryViewBuilder.php:358; 21-UI-SPEC T1 |

### The one-approver check
| Assumption | Confidence | Evidence |
|---|---|---|
| Read owner count from the card's SnapshotResult, never `_group_treasury_chain_owners()` | Confident | TreasuryViewBuilder.php:374,550; group_treasury.module:476-511 |
| Show when `hasValues()` (fresh or last known) | Likely | TreasuryViewBuilder.php:555-558 |
| Pending addition via live-change helpers, reworded "waiting" | Likely | group_treasury.module:530-560, 780-807 |

### How a second approver gets added
| Assumption | Confidence | Evidence |
|---|---|---|
| Organizer-role sync is the add path (1 of 1 → 1 of 2) | Confident | group_treasury.module:350-431, 600 |
| Link to member management by ordered route candidates | Likely | social_group ChangeGroupMembershipRole action; Group view.group_members.page_1 |

### Dismissal, caching, defaults, wording
| Assumption | Confidence | Evidence |
|---|---|---|
| user.data per person per fund, Form API POST, tag invalidation | Likely | TreasuryRefreshForm pattern; VFR PublicNotice precedent |
| Cache metadata only grows | Confident | TreasuryTabRenderTest.php:104-141 |
| One module config/install object, not per kind | Likely | BUILD-GUIDANCE rules 1-2 |
| Fix F20-false intro sentence at all five places | Likely | TreasuryViewBuilder.php:87,259; GroupTreasuryController.php:333; TreasuryCreateForm.php:224,231 |

## Corrections Made

No corrections — all assumptions confirmed by the lane lead against the register.

## Auto-Resolved

- Link form "before" notice: chose network-only notice over a post-read "link anyway" step (a speed bump reads as a block, F11).
- Card audience: `manage group_treasury` holders, test and real funds alike (a literal "practice only" reading would drop the nudge on real funds).
- Pending detection: live-change helpers; the sent-but-unconfirmed gap becomes a todo.
- Link target: ordered route candidates in config, text-only fallback (Approval Settings rejected: viewer-scoped access, shows the network, conflicts with role sync).
- Dismissal key: per fund, not per group (a re-linked real fund must nudge again).
