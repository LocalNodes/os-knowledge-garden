# Notes for the v4 workstream (proposals only; the chief decides and edits v4)

Written 2026-11-24 by the architecture lane. The lane does not touch `.planning/workstreams/v4/`.

## 1. NEST-01 and step 28 after F32

**Today** (`.planning/workstreams/v4/REQUIREMENTS.md:99`):
> **NEST-01**: A community Safe on Sepolia has the Group Safes as its owners, with a threshold the organizers choose at setup, and a Reality module of its own. It's enabled at creation or through nested owner signatures (protocol-kit v8 `SigningMethod.SAFE_SIGNATURE` and `buildContractSignature`). No temporary owner remains, and the host is never an owner.

**Ruling that changes it** (F32, owner, 2026-11-24): "A Community Safe is created at site set-up, with the organisers as first owners who hand over to the groups later." He agreed. The register adds: "No temporary owner remains" must still hold at the end of the handover.

**Proposed text** (for the chief; wording of the end state unchanged, the start moved to set-up):
> **NEST-01**: A community Safe is created at site set-up with the organisers' sign-in wallets as its first owners and a threshold the organisers choose, so the community can receive money from day one. Ownership is handed over to the Group Safes by passed community decisions, one step at a time (COMMUNITY-LADDER-1112). At the end of the handover the Group Safes are its owners, it has a Reality module of its own, no organiser wallet or other temporary owner remains, and the host is never an owner at any point. Nested owner signatures use protocol-kit v8 `SigningMethod.SAFE_SIGNATURE` and `buildContractSignature`.

Open points the architecture phase 4 decides or asks: who pays creation on a real network (owner question ARCH-03); whether the address is fixed at set-up and the Safe created on first use; the order of owner swaps so the threshold can never lock the fund; what "a group is ready to become an owner" means (its own fund exists, its members chose to join). "Needs two funded groups" in the current step 28 text no longer gates the Community Safe itself, only the hand-over.

## 2. Register status lines that are out of date (for the register's keeper)

- G6 and DC3 say market, single house and neighbourhood are "on branch `recipes-merge`"; they are on main since `f6b98000` (2026-11-20), as `localnodes_platform.community_template.{market,neighbourhood_association,single_house}.yml`.
- Not in the register and listed as the owner's in the todos: the host paying the one-time creation of a community's first real fund (`td/2026-11-11-practice-round-then-real-fund.md:27,33`); the reviewer of the claims-hatter contract (`td/2026-11-08-member-hat-auto-grant-contract.md:26`); crediting the upstream MIT files in the directory (`R1124/directory-skeleton.md:422`).

## 3. Lead text in v4 phase files that the owner's rulings override

For whoever next plans 25.3 or 25: C253 D-05 (superseded by D6), D-07 (contradicted by D4), D-13 (contradicted by G3 and D18); C25 D-06 / D-31 "Nothing is preselected" (runs against U8). Details in `SOURCES-SWEEP-1124.md` and `MILESTONE-ASSUMPTIONS.md` section 2.

## 4. From architecture phase 2 (roles), 2026-11-24 late

- **CONN-03** (`.planning/workstreams/v4/REQUIREMENTS.md:127`), proposed wording: "A connected outside group's role tokens are mapped to member, proposer and moderator roles **as suggestions**: its wearers show as roles held elsewhere, a wearer who signs in is offered the mapped group role and gets it only when an organiser approves, and losing the outside role flags the member for the organiser instead of removing them. Site permissions always come from the group's own roles." (architecture phase 2 D-04)
- **Approver role** (phase 2 D-02): the fund's approvers follow a separate group role, not the organiser role; the first organiser is the first approver. Whoever next plans the funds phases (v4 39 and 44, a `group_treasury` release) should carry it; for the Community Safe the sync stops from handover step 1.
- **One may-decide list** (phase 2 D-03): end state for 25.3's roster and 25's member tokens; needs a `safe_governance` release; interim shows both lists.
- **25.3 plan 02** (`25.3-02-PLAN.md`, branch `p253-templates`) still puts `TemplateApplication` in `localnodes_consensus`; the lane's own row R-12 moves the set-up record to `localnodes_group_setup` (chief's ruling on architecture phase 1 D-02). Whoever executes plan 02 should follow R-12. (Found by architecture phase 1 research.)
- **Proposal and decision visibility** (owner ruling 11-24, late, relayed by the chief): replaces 25.3 D-13 members-only; p253 R-03 already follows it. Phase 43 (proposals in the feed) should state it in its success criteria.

## 5. From architecture phase 3 (features and spending), 2026-11-24 late

- **Unowned v4 work** (architecture phase 3 D-11): one "Propose a payment" form replacing `group_treasury`'s propose form and `safe_governance`'s `/votes/new/payment` (ARCH-06's one door as a single screen), and the small-payment allowance on-switch gated by a group decision. Neither is in phase 39 (P39 Deferred) or 44. Proposal: a v4 phase after 44 for both; the chief decides.
- **Phase 43 success criteria** should name the feed guard findings (`FINDINGS-FEED-GUARDS-1124.md`): own comment type, group-context-only template with the recipient group set, exclusion from the assistant's comment index, stream tests as a member outside the group.
- **Phase 44** reads decisions only through the decision seam (architecture phase 3 D-06) and keeps the linkage record on the payment side (D-08).
