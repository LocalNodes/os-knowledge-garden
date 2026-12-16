# Phase 8: Sharing public pages between sites - Discussion Log (Assumptions Mode)

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions captured in CONTEXT.md — this log preserves the analysis.

**Date:** 2026-11-24
**Phase:** 08-sharing-public-pages-between-sites
**Mode:** assumptions (`discuss-phase-assumptions.md` run directly; no person present: each gate decided by the lane lead, H6, H37)
**Areas analyzed:** route and ARCH-04; what is public; deletions; how a hub holds and cites; v4 alignment and riffs; paper test

## Assumptions Presented

One `gsd-assumptions-analyzer` (opus) read the register, the federation research, phases 1, 5 and 7 CONTEXT, v4 FED-01/FED-03 (read only) and the code (our modules; Open Social and core from `p253-templates`). All code findings are unverified (code reading).

| Area | Assumption | Confidence |
|---|---|---|
| Route | Route A only; B described as what it would add, back to him as a new (c) | Confident |
| Public | One signed-out check (visibility `public`, anonymous, every group viewable, published) | Likely |
| Public | Allow-list of kinds; decisions never (phase 5 D-19) | Confident (decisions), Unclear (posts, authors) |
| Public | Custom read-only route; REST/JSON:API stay off | Likely |
| Deletions | Live list; hub re-fetches signed out each pull; interval named | Likely |
| Holding | Imported Topics on the hub; citations name the source site | Unclear (research files disagree) |
| Holding | No loops; source id on copies | Likely |
| Discovery | Mutual listing, no registry, daoURI optional | Unclear |
| Embeddings | Hub re-embeds; hash-gated | Likely |
| v4 / riffs | FED-01 proposals; riffs listed; AT Protocol separate | Likely / Confident |
| G6 | Both sides listed; lane reading | Likely |

## Corrections Made (lead's gate decisions)

- **Unclear: posts and authors** → off the list (D-03): privacy first; member names would cross sites; cheap to widen later.
- **Unclear: how a hub holds a page** → imported Topics as working assumption with a spike first; remote-page entity as the named fallback (D-07). Reason: reuses the existing citation guard, smallest change.
- **Unclear: discovery** → mutual listing; his "come connected" sketch was for B and is recorded, not applied (D-09).
- **ARCH-04's letter** → A, per the closed file's header and INDEX; ROADMAP owner gate amended (dated note).
- **AT Protocol** → listed separately as his (owner-rulings-1124:31); not under the spitballing quote.
- **Two latent (c) items** (deletion-promise wording; copying member-written pages) → attached to the garden-first line in `questions/INDEX.md`, no new file (11-24 rule; both bind only when a hub goes public, which waits on garden first anyway).

## Auto-Resolved
The three Unclear items above, by the lead.

## External Research
Carried to phase 8 research (CONTEXT `<deferred>`).
