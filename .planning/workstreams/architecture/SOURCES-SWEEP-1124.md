# Sources sweep, 2026-11-24 (gsd-assumptions-analyzer, read-only)

Run by the architecture lane lead through a `gsd-assumptions-analyzer` subagent (the first `gsd-*` spawn under Orca; it worked). Hub main was still at `52ea0d90`. Quotes from documents are verbatim and may be trimmed with "…"; the owner's chat words are paraphrased. Sources: `TA` = 25.3-TOM-ANSWERS-1112.md; `DS` = `R1124/directory-skeleton.md`; `QF` = `R1124/qf-round-options.md`; `MD` = `LH/MEETUP-DEFAULTS-1120.md`; `C253`, `C25` = phase 25.3 and 25 CONTEXT; `td/` = `.planning/todos/pending/`.

Already in the register word for word: TA:8-18 (G3, D2-D12, F8-F10); TA:105-111 (G6, G7, X5, U3); TA:153 (W12); TA:161 (G8); TA:175-178 (F3); DS:417-420 (N1-N4); QF:1 (F28); td codifying (D16), funding-funnel (F29), community-recipes (U11), group-fee (F27), practice-round (F4-F7, F31), reserve-fund (F30), gentle-defaults (U8); C253:67,190 (D1); C25:202-205 (D14); C25:215 (D15); C25:175 (F17).

## A. Quotes not (fully) in the register

| # | Quote (the owner's words paraphrased) | Where | Kind |
|---|---|---|---|
| 1 | He asked whether there are community templates as well as group templates, or whether perhaps the community template predetermines the (default?) group types and structure. | TA:71 | Owner question |
| 2 | "Community templates: yes, as a thin recipe on top of group templates. A community template names the default groups, which group template each one uses, and a few site defaults." | TA:87; td/2026-11-12-umbrella-community-and-market.md:22 says "not ruled by him" | Proposal |
| 3 | "It is the later link between sites: a directory of local sites, and shared public pages found across them." (agreed: he liked that groups nest at every level, TA:108) | TA:86 | Owner-agreed |
| 4 | He asked whether BLDG 61 and STUDIO 24 would be two groups in a Boulder makerspace community, as decided before, like with like groups. | TA:135 | Owner |
| 5 | A woodshop might want only its own woodshop knowledge, perhaps, but he felt it could be a subgroup if it called for it. | TA:157 | Owner |
| 6 | "the form should list what people call themselves, and each label maps to one of a few shapes underneath." | TA:131 (offered back, not ruled) | Proposal |
| 7 | He said these are good (tenant unions, gardens, clubs and leagues, arts collectives, PTAs, congregations, tool libraries, food co-ops, mutual aid) | TA:145 | Owner |
| 8 | He said RegenHub in Boulder is the only regen hub he knows of, in what should soon be a blossoming network of regen hubs soon to join. | TA:151 | Owner |
| 9 | Q: he asked whether there are different voting structures for other templates, like majority or two-thirds (based on the decision type?), or maybe even conviction voting. A (orchestrator): "How a decision passes" is a template setting per kind of decision; consensus first, "a share of those who respond" second; conviction, ranked and quadratic later. | TA:34-35 | Owner question; proposal |
| 10 | He suggested a vote could close as soon as it could no longer flip the other way and quorum was met, though he guessed that does not apply to consensus voting because a block is different from a nay. | TA:46 | Owner idea |
| 11 | He asked how the community governs that root community account and fund at some point; whether it is progressive/incremental decentralization; and what about the next level up. | TA:40-41 | Owner question (ladder = proposal) |
| 12 | "Not yet decided by him: an organisation as its own kind of record versus a group; the listed, claimed and has-a-site states; the hidden draft state (choice 2); and how the upstream MIT files are credited (choice 6)." | DS:422 | Open, his |
| 13 | "The directory never nests entries (constraint 4)." (constraints 1, 5 at DS:373-376; whose is not recorded) | DS:232 | Constraint, authority unknown |
| 14 | "compute QF ourselves … a fixed USDC pool in the community Safe … one batch payout from the Safe." QF:41 "Sponsored by us on mainnet" reads against F2. | QF:13, 148 | Proposal |
| 15 | "how a Subgroup tree and a Hats tree stay aligned. Which one is the source of truth? …" | td/2026-11-06-explore-codifying-rules-and-hierarchies.md:27 | Open |
| 16 | "A contract and package review before any community uses it (Tom's call on the reviewer)." | td/2026-11-08-member-hat-auto-grant-contract.md:26 | Open, his |
| 17 | "reputation is earned and counted per group first. At community level … a group's internal weighting decides its single community vote. A community-wide reputation is a later option, not a default." | td/2026-11-08-reputation-weighted-votes.md:27; 25-RULINGS-1108.md:88 | Owner (record's summary) |
| 18 | "Counting is pluggable per group: one person one vote (today), quadratic, expert-weighted (trustgraph), or merit-weighted (Colony). … Any non-default strategy needs its own research spike" | same todo :33 | Owner notes (summary) |
| 19 | "Matching pool: the community fund (Phase 28) or a group fund. Releasing the pool is a normal passed vote … Eligible contributors: members who hold the member hat." | td/2026-11-08-quadratic-funding-rounds.md:15-16 | Proposal |
| 20 | "This is the one piece where the host pays, so it becomes real only on Tom's yes" / "Tom's yes or no on the host paying the one-time creation of a community's first real fund." | td/2026-11-11-practice-round-then-real-fund.md:27, 33 | Open, his (not in register) |
| 21 | "Not before the lawyer: anything a member can redeem for dollars. Practice tokens only until then." | td/…umbrella-community-and-market.md:16; td/2026-11-12-reserve-fund-from-dues.md:14 | Lead |
| 22 | Meetup and network-with-chapters defaults wait on "the owner looks at MEETUP-DEFAULTS-1120.md". | td/2026-11-20-gentle-defaults-for-kinds.md:5; MD:59 | Open, his |
| 23 | "The site itself is the network; the chapters and the shared everyone-group are ordinary groups alongside one another." | MD:24 | Proposal |
| 24 | "Use that chapter's existing Group Manager role, rather than giving every local organizer a site-wide role." | MD:29 | Proposal |
| 25 | Attendees: members of the event's group see who is coming; signed-out visitors see the count. | MD:31 | Called a ruling, no ruler named |
| 26 | "Templates and recorded consensus work without a fund or the optional fund/voting stack." | C253:13 | Lead |
| 27 | "Use common `flexible_group` infrastructure … Allow one template application per Group in 25.3." | C253:27 (D-03) | Lead |
| 28 | "organizer means a current Group member holding that Group's Group-manager role, not a site-wide administrator." | C253:50 (D-09) | Lead |
| 29 | C253 D-05, D-07, D-13 | C253:32, 34, 57 | Lead; superseded by D6, D4, G3 and D18 |
| 30 | "A member hat is authorized by the Safe and only sponsored by the host." / joiners go into an "Approve new members" queue / forced removal waits for Phase 29's member vote. | C25:61-66 (D-05) | Lead |
| 31 | "At setup the organizer must choose quorum, voting period and the proposer rule … Nothing is preselected (Ostrom 2)." | C25:72 (D-06), D-31 at :197 | Lead; runs against U8 |
| 32 | "The Hats tree stays minimal: top hat, then admin (the Safe), then member and proposer." / "Subgroup stays out." | C25:112-113 (D-13) | Lead |
| 33 | "every owner (signer) of the Group Safe always wears the proposer hat." | C25:182 (D-28) | Orchestrator and owner (not split) |
| 34 | "Open Social group managers get the proposer role automatically, and lose it automatically when they stop being a group manager." | C25:206 (D-34) | Same |
| 35 | "Network: the site manager enables networks site-wide, and each group's fund sits on one network." / "A vote is one member hat per person, not weighted." | C25:211-213 (D-36, owner approved boards 1, 2, 5, 8) | Owner (canvas approval) |

## B. Code facts (verified on hub main `52ea0d90` and the pinned contrib releases)

Pins: group_treasury 1.0.0-alpha8, safe_governance 1.0.0-alpha3, safe_smart_accounts 1.0.0-alpha7, gas_sponsor dev-1.0.x `eae12834`, open_social 13.1.0, group 2.3.2.

- **`flexible_group`:** one literal comparison in our code, `localnodes_platform/src/Controller/GuideController.php:171`. Hard-coded creation in `OrganizerCommands.php:293,314,412,423,739,743`; `localnodes_platform.install:440,450-451`. Tied names: `field_flexible_group_visibility` (`localnodes_platform.module:194`, `PackCommunityGroup.php:72-73`, `ReportAudience.php:169-172`, `PrivateHouseQuerySubscriber.php:71-73`, `OrganizerCommands.php:318,417,426`); role `flexible_group-group_manager` (`OrganizerCommands.php:434`, `localnodes_import.install:58`); permissions `localnodes_platform.install:172,220,227,240`; `localnodes_events_calendar`. Other types compared at `localnodes_platform.module:193`, `ReportAudience.php:166`. Contrib: `social_group_treasury.install:48` only; safe_governance builds the manager role from the group type (`MembershipQueue.php:182`).
- **Open Social hooks:** `hook_social_group_types_alter` (`social_group.api.php:26`) and `hook_social_group_settings_alter` (`:378`) exist; no custom module implements either.
- **Fund relation:** `group_safe_account` (`GroupSafeAccount.php:11-12`); one fund per group (`GroupTreasuryService.php:91`); enabled for `flexible_group` only.
- **Voting needs a fund:** `safe_governance_group.info.yml` depends on `group_treasury`; `VotingSetupForm.php:237-248`; `MembershipQueue.php:391-403`.
- **Member hat queue:** `safe_governance_group.module:87-124,139` → `MembershipQueue::onRelationship` (`:89-127`) → `joined()` (`:289-298`); wallet linking `:162`/`onWallet :134`; leaving `left() :195`; manager role → proposer rows `:218-250`; minted in a Safe batch the owners sign (`:30-33`), only once voting is ready.
- **Community templates on main:** `housing_coop`, `market`, `neighbourhood_association`, `single_house` (landed `f6b98000`, 2026-11-20). No meetup or network-with-chapters kind. `house_v1` is a name only; no group template is defined. Setup creates starting groups (`OrganizerCommands.php:286-347`).
- **Subgroup (ggroup):** not installed on any of 186 hub branches.
- `localnodes_consensus`: absent from main.

## C. Left to the owner in these sources but not in the register's "still his" lists

1. Host paying the one-time creation of a community's first real fund (td practice-round :27, :33); bears on the Community Safe at set-up.
2. Reviewer of the claims-hatter contract before automatic member hats (td member-hat :26).
3. Crediting the upstream MIT files in the directory (DS:422, choice 6).
4. His look at the meetup and network-with-chapters defaults (MD:59).
5. Community templates as a thin recipe (TA:87), ambiguous whether his agreement with the rest of the reasoning covers it.
6. The label-to-shape table (TA:131) and the voting method per template or per kind of decision (TA:35).
7. Authority for directory constraints 1, 4, 5 (DS:232, 373-376).
