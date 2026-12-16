# Phase 7: Directory and organisation record - Discussion Log (Assumptions Mode)

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions captured in CONTEXT.md — this log preserves the analysis.

**Date:** 2026-11-24
**Phase:** 07-directory-and-organisation-record
**Mode:** assumptions (`discuss-phase-assumptions.md` run directly, as the run log explains; no person present: each gate decided by the lane lead, H6, H37)
**Areas analyzed:** entry form and link; entry states and claims; credits and licences; private groups (G1); web3-off and the paper test

## Assumptions Presented

One `gsd-assumptions-analyzer` (opus) read the register, the directory research (`directory-skeleton.md`, the Regen Garden mockup, `federation-and-hubs.md`, `owner-rulings-1124.md`), PITFALLS DR1-DR4, phases 1-6 CONTEXT, and the code (our modules; Open Social and core from the `p253-templates` checkout). All code findings are unverified (code reading).

### Entry form and link
| Assumption | Confidence | Evidence |
|---|---|---|
| Own record, optional module, never a Group or topic type (G13 ruled part; C as working assumption) | Confident | G13, N1; ARCHITECTURE §9.2; no organisation-profile type in code |
| The link is its own field with four targets | Likely | `MOCK:175`, `:222`; `DS:186-213` |
| One owner per field; only the link is shared | Likely | PITFALLS DR4; phase 1 D-11; FEATURES:65, :402 |
| Optional module any site can switch on; no nesting; a move changes the link | Likely | A17; G6, G7; phase 1 D-15 |

### Entry states and claims
| Assumption | Confidence | Evidence |
|---|---|---|
| Draft, Listed, Claimed, Has its own site; (b) | Likely | register line 301; `DS:186-213`, `:345`, `:407`; `MOCK:199`, `:204`; W15 |
| Exactly N3's two methods, "its own" read literally; recheck; dispute route; no contact | Confident (methods), Likely (reading) | N3; DR1; `ReportProblemForm.php:27-40` |
| A same-site Group link is consent, not a claim | Likely | N3; FEATURES:288 |
| Sensitive groups listed only at their own request; (b) | Likely | DR2, :579; G2; `DS:376` |

### Credits and licences
| Assumption | Confidence | Evidence |
|---|---|---|
| N4, N2 as ruled; reuse per offer; about text never copied | Confident / Likely | N2, N4, L1, L4; `DS:192`, `:310`, `:331`, `:349` |
| Upstream repos as lead list and hidden mapping only; one credit page; (b) while nothing is copied | Likely | `DS:23-27`, `:411`, `:422`; DR3 |

### Private groups (G1)
| Assumption | Confidence | Evidence |
|---|---|---|
| Link and name only while the group is `public` | Likely | G1, G3, G11; OS visibility install `:20-58`; phase 1 D-12; phase 6 D-08 |
| The entry's own fields must not describe a non-public group; list of places | Likely | label formatter `:119-120`; core `:65-67`; pathauto pattern; hidden-group-name todo |
| A group that stops being public drops at once | Likely | G1; phase 8 criterion 1; FD1 |
| Remote groups only from the other site's public list | Likely | `federation-and-hubs.md`; ARCH-04 (b) |

### Web3-off and the paper test
| Assumption | Confidence | Evidence |
|---|---|---|
| No web3 dependency; daoURI not a proof; chain facts only in "How this works" | Confident | A9; W1; F13; N3 |
| Paper-test rows for the six groups and web3-off | Likely | phase 3 matrix `03-CONTEXT.md:102-108`; FEATURES:328-333 |
| Only "garden first" is a (c) | Likely | INDEX rule; H4 |

## Corrections Made

No corrections to the analyzer's assumptions. The lane lead's gate decisions:

- **Garden first (analyzer: "the phase's one question file"):** kept as a (c), but **no new file**: the choice is already in front of him in the Regen Garden mockup with the lead's recommendation (`MOCK:253`, "Garden first, network sites when a network asks") and on the still-his list (`owner-rulings-1124.md:29`; register line 301). A second file would duplicate it (H36). `questions/INDEX.md` gets one line naming it. Reason: the chief's 11-24 rule asks for fewer files, and only the (c) items not already with him need one.
- **Folded todo:** the todo TODO-MAP maps to phase 7 (`provision-pack-choice-without-directory`) is not about the directory (analyzer conflict 1), so it is not folded; `hidden-group-name-on-community-page` (TODO-MAP row 28) is folded instead. TODO-MAP is corrected by this phase's plans.
- **External research:** the analyzer's four topics (domain and link-back tests, data protection for listing groups, licences for the lead list, other label paths) are carried to phase 7 research instead of a separate research agent now (the cap of two subagents at once was taken by the phase 6 researcher and this analyzer).
- **v4 daoURI conflict (analyzer conflict 12):** handed to `V4-NOTES.md` by this phase's plans (privacy), labelled unverified (planning-text reading).

## Auto-Resolved

No Unclear items; all assumptions were Confident or Likely.
