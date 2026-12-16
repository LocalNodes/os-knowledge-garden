---
title: A group fund the organiser set up from their own wallet is not listed with the community fee account
created: 2026-11-24
area: fee wallet
gate: launch
---

# A group fund set up from the organiser's own wallet is not listed with the community fee account

Parked by the laptop lead on 2026-11-24 and taken out of parking the same afternoon, on the owner's view, about the fee service recognising only funds registered during voting set-up, that the dependency chain seems a bit wonky and suspect. Phase 45 plans ONE way a fund becomes known to the fee account: a registration signed by the fund's own approvers and checked against the fund itself, used by every path (created by the fee service, created from an organiser's wallet, and voting set-up, which then calls the same thing). Its own plan after 45-11; both reviewers read the plan before any code. Not a merge condition for phase 39. The why, for the owner: `lead-handoff/FEE-ACCOUNT-LISTING-WHY-1124.md` (phase 45 lead).

## The fact (phase 45 lead, from reading, not from a run)

The fee account lists a fund only if voting set-up registered it, or (after 45-08 and 45-11) the fee service itself created it for the bound site. A plain approver fund set up from the organiser's own wallet is neither. Owner row F7 keeps that set-up path (he said to provide both).

## Until this is built

Such a fund pays its own way, or gets listed the existing way when the group turns voting on. Phase 39's merge condition covers it: the covered send is refused in plain words, the approver's own-wallet send goes through, and the fund card says the community does not cover this fund's fees yet, with nothing telling a member to pay.

## Proposed shape (the lane's text, not approved as a design)

"A group fund the organiser sets up from their own wallet is listed with the community fee account at set-up: when the site sees the fund's set-up confirmed, it asks the fund's approvers to sign one message (no fee, no money moves) naming the fund, the network and this site; the fee service checks those signatures against the fund itself, checks the fund is on a practice network and the site is the one bound to it, and then lists the fund exactly like one it created. Until that is signed, the fund card says the community cannot cover its payments yet and what to do."

Build shape if approved: a fee-service route beside the voting registration that needs the bound site's bearer plus the owners' signature over (network, fund, site) and no voting space, listed where `coversSafe` reads; the fund module asks for the signature after own-wallet set-up. One plan: fee-service route, the site's client, the fund module's step.
