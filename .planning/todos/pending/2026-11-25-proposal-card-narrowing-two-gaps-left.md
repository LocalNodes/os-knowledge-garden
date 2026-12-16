---
created: 2026-11-25
title: A proposal's card can stay wider than its vote or payment in two cases (left after the one bounded touch)
area: localnodes_proposal_feed ProposalPoster.php:180 and :270, ProposalCardVisibilityForm.php:154
source: Codex scoped confirm of phase 43's bounded touch at 989712a7 (`.chief-reviews/codex-43-touch-confirm-989712a7-verdict.md` in the p43-proposals-feed worktree): "(A) PARTLY FIXED", "(B) PARTLY FIXED", "NEW HIGH: None introduced by this diff."
severity: HIGH (the reviewer's rating of both findings; kept; unverified, from reading)
gate: phase 43 stays out of every public cut and off every site until both are closed and read (laptop lead's standing answer, 11-25: no second touch).
---

1. A card narrows with its proposal even when reading the proposal's state fails: when the source fails after giving a stricter audience, the card is narrowed to that audience before anything else (ProposalPoster.php:180). No test covers this early failure.
2. A narrowing made while another request holds a proposal's lock is never undone by that request's later save: the lock holder re-reads the card's visibility and ceiling and keeps the narrower value (ProposalPoster.php:270, ProposalCardVisibilityForm.php:154). No test covers that save.

Also from the builder of the touch, unverified: a role change where no source applies, or where the source fails before the lock, leaves the card as it was; deleting a group role is not covered.

Each wants a red test of exactly its sequence first.
