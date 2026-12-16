---
created: 2026-11-11
title: Plain-words audit: four product decisions for Tom, and what was decided without him
area: web3
gate: launch
source: .planning/research/PLAIN-WORDS-AUDIT-1111.md (Codex lane sol2, 2026-11-11; orchestrator spot-checked eight quoted lines against source, all matched)
---

## Problem

The audit read every member-facing line as a co-op treasurer who does not know a blockchain is involved. 119 findings: 45 are wording only, 56 need a small code change, 18 need the screen or the flow rethought. The wording and small-change rows are with the sign-up and brand lanes as ordinary plans. The 18 large rows are not wording problems: renaming a button would hide a real requirement. They come down to the decisions below.

The first pilots are library-only (no fund, no votes), so nothing here blocks them. All of it blocks switching on funds and votes for a real community.

## Four decisions for Tom (audit ids in brackets)

Each has a recommended answer. "As recommended" settles all four.

**1. Voting without knowing what a wallet is** [V01, I01 to I04]. Today an ordinary member is told to "Connect a wallet to vote".
*Recommended:* email sign-in is the default way to approve. A member who signed in by email (the WaaP sign-in that shipped in the sign-in module) already has a signing key, so the button says "Vote" and the next screen says "Confirm your vote". The word "wallet" appears only for a member who chose to bring their own. (withheld from the public copy: legal advice). Not yet shown: that the vote screen works end to end with an email sign-in; the brand lane checks that first.

**2. Dollars on fund screens** [T02, M03, M04]. Balances and payment forms show ETH and USDC amounts.
*Recommended:* a pilot fund holds one asset, USDC, shown as dollars ("$120.00") with "held as USDC" in the details. ETH is never shown to a member, because the sponsor pays network fees. No dollar sign ever goes on an amount that is not a dollar asset. (withheld from the public copy: legal advice).

**3. The one case where a person would pay a network fee** [P07; with C04, E03, M13]. The safety help page tells approvers that if the site is down they can send a payment directly and pay the fee themselves.
*Recommended:* keep that page and say it plainly as the single exception: "If this site is down and a payment cannot wait, your approvers can still reach the fund directly. That route has a small network fee, which the person sending pays." Hiding it would mean telling a group it cannot reach its own money without us, which is false. Everything else about fees is decided below without needing you.

**4. What a vote on a payment says it does** [V02, P02]. The vote screen says a vote "doesn't move money", while a passed vote can authorize a payment that is sent later.
*Recommended:* follow your ruling of 2026-11-11 (record the decision, take a separate money vote; capped, blockable payments later; never unlimited). The money vote says exactly what it authorizes: "If this passes, $X goes to Y from the group fund. It is sent after the waiting period unless an approver blocks it." "Doesn't move money" stays only on a vote that truly records a decision and nothing else.

## Decided by the orchestrator (no answer needed)

- **Organizers do not pay fees either** [C04, E03, M13]. `SafeUi::feeNote()` says a fee is "paid from your own wallet", and two error messages tell the organizer to top up. Tom's rule of 2026-11-11 already settles this: members never pay, the community funds a sponsor wallet. Every ordinary organizer step goes through the sponsor. A step that cannot is a bug to fix, not a line to reword. Owner: the Phase 25 lane, after the current release round.
- **Name the operation before every confirmation prompt** [V03, M14, U05, I04]. No more bare "Confirm it in your wallet", including the three set-up permissions. Owner: the brand lane, with a canvas preview first, after decision 1 is answered.
- **Glossary.** Adopted now: group fund, site login, payment approver, payment, fund change, set up the fund, send the payment, payment approval, payment check code, practice mode. The glossary's words for wallets, networks and dollars follow decisions 1 and 2.

The remaining large rows are in the audit's table (filter the Size column for L).

## One item that does block a pilot

**The member-facing site terms show "Draft for review"** [P04] (`localnodes-site-terms.html.twig:60`). Removing the label does not approve the terms. It goes with the lawyer's read of the terms (`2026-11-08-terms-lawyer-review-personal-data.md`, lawyer brief Part 3): the text is approved first, then the page shows "Effective {date}".
