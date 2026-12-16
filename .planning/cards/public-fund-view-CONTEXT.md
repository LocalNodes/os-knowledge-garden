# Public fund view — Context

**Gathered:** 2026-11-20 (from `public-fund-view-ASSUMPTIONS.md`, hub `c0c597b9`)
**Status:** DRAFT for the lead's review. Nothing committed.
**Authority:** "From source" lines restate existing answers with their source. "CONFIRMED by the lead, 2026-11-20" lines are this draft's proposals. "OWNER" lines wait on `lead-handoff/OWNER-QUESTIONS-1120.md`.
**Counts:** 12 from sources · 5 proposed · 5 owner.

<domain>
## Phase Boundary

Two read-only pages a signed-out visitor can open:
- a chosen public group's practice fund;
- its one closed vote.

Both are on the Boulder demo only, behind a site setting that is off by default. The look is `demo-mockup.html` panels 2b, 3 and 4.
</domain>

<decisions>
## Implementation Decisions

D-nn matches the assumption item An.

### Who can do it
- **D-01 — from source:** Signed-out visitors read the selected public group's practice fund and past proposal without signing in. (J:8–10)
- **D-02 — from source:** Community and secret funds stay invisible. A public group grants no new member-directory access. (J:21)
- **D-03 — CONFIRMED by the lead, 2026-11-20:** Only the site administrator (the host, not a pilot person) changes the setting and selection. The demo's install code sets it from the demo seed's actual group and proposal IDs. There is no settings form for pilot roles in this slice. *Why:* R:121; off by default, on for the demo only. *Rules:* privacy first; pilot grade.

### What a first-time person sees
- **D-04 — from source:** A funded test balance, one closed proposal and its vote result, with no buttons or forms. (J:9,16–23)
- **D-05 — from source:** Practice dollars with practice USDC underneath. Ordinary labels; technical details inside "How this works". (H:13–16)
- **D-06 — OWNER: see the batch, Q3.** The Fund tab, phone layout, address length, a neutral proposer, and the outer navigation.
- **D-07 — CONFIRMED by the lead, 2026-11-20:** The fields are exactly those in panels 3 and 4:
  - balance with its read time;
  - payout method in words;
  - payment count and total, from executed payments only;
  - the one closed vote's title, amount, result counts, dates and paid date;
  - inside the disclosure: kind of account, money, network and shortened address.

  No pending payments, payment history list, names or recipient profiles. The fund must belong to this group alone, and shared associations are refused. *Why:* R:85–97,152, the smallest slice. *Rule:* privacy first.

### Empty and error states
- **D-08 — OWNER: see the batch, Q22.** A missing fund or proposal, the feature switched off, an unavailable result, and a failed first balance read.
- **D-09 — from source:** Balance reads keep stale last-good data separate from zero, and failed reads must keep that difference. (R:97)
- **D-10 — CONFIRMED by the lead, 2026-11-20:** Every refusal, whatever its cause, gives the same not-found response with no labels. Every check in R:60–69 runs before anything renders:
  - setting on;
  - permission;
  - published `flexible_group` with visibility exactly `public`;
  - group entity access;
  - Sepolia chain 11155111 checked against config;
  - proposal → governance → Safe → this group;
  - fund not shared with another group.

  Cache metadata carries the setting, group, Safe, governance and proposal tags. *Why:* R:150–156 threat check. *Rules:* privacy first; a leak is fixed at any scale.

### Second use
- **D-11 — from source:** "Passed" does not mean "paid". Show only completed outcomes, with separate evidence that the payment went through. (R:138; M panel 4)
- **D-12 — from source:** Switching the setting off, or making the group nonpublic, must remove access, cached copies included. (J:21–22; R:101)
- **D-13 — OWNER: see the batch, Q22.** Last-known time, stale warning, no last-good state, and reload guidance.
- **D-14 — CONFIRMED by the lead, 2026-11-20:** Use the existing 60-second freshness window in `SafeSnapshotService`. A page view never forces a read beyond it, and ordinary site rate limits apply. If the selected proposal is deleted, replaced or reseeded, the page shows the fund with no closed vote, and a fresh demo install reselects it. *Why:* R:97,156; demos are rebuilt fresh. *Rules:* pilot grade; CLAUDE.md (fresh install).

### How it meets other features
- **D-15 — from source:** Member operations stay protected. The public view grants no vote, proposal, approval, send or sponsor authority. (J:18; R:83)
- **D-16 — OWNER: see the batch, Q5.** How a public payment shows a linked decision the reader can't see.
- **D-17 — OWNER: see the batch, Q4.** The public wording on who can move the money.
  - *Premise update:* A17 said the mockup added fresh approvals after a passed vote. The current mockup (saved 05:15, after the assumptions file) already says, in the panel 4 disclosure, "carried out from the fund … with no approver signing it", and panel 3 says "Members vote on each payment".
  - The owner approves that current wording. The custody line stays out until it is checked.
- **D-18 — CONFIRMED by the lead, 2026-11-20:** R:118's option 1: two dedicated GET-only routes in `localnodes_web3`, with a narrow `view public practice funds and votes` permission granted to anonymous users on the demo only. They reuse the data services and the aggregate results renderer, not the full GT/SG controllers. Signed-in visitors see the same read page; members keep their normal Fund screens. The setting is `localnodes_web3.settings:public_fund_view` in config/install, off by default. *Why:* this is the research's recommendation, and it avoids patching contrib renderers. *Rules:* CLAUDE.md (config/install; our module); privacy first.
- **D-19 — from source:** The public demo needs genuine funding and a completed vote. Seed accounts and groups prove neither. (J:23; R:132–139)

### What it leaves out
- **D-20 — from source:** One past proposal is the first scope. Open voting, drafts and organizer actions are outside it. (J:9,23)
- **D-21 — from source:** Off by default for real pilots. Turning web3 on does not by itself publish their funds. (J:22; R:121)
- **D-22 — from source:** Real money, a sign-in redesign and landing promises are separate tasks. This card only reads test-network records. (J:4,8–9; H:35–43,83)
</decisions>

<canonical_refs>
## Canonical References
- J = `/home/dev/orch/cards/PUBLIC-FUND-VIEW.md`; R = `lead-handoff/PUBLIC-FUND-VIEW-1120.md`
- M = `/home/dev/orch/cards/demo-mockup/demo-mockup.html` (cite by panel; the file is still being redone)
- H = `lead-handoff/LEAD-HANDOFF-1120B.md`; D = `/home/dev/orch/cards/decision-link/RESEARCH.md`; B = `lead-handoff/VOTE-BYPASS-1120.md`
</canonical_refs>

<deferred>
## Deferred
- Payment history lists, open votes and names on public pages. A settings form for pilot organizers.
</deferred>
