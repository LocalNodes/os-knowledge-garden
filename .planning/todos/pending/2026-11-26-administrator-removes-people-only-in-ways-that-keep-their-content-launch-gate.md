# Todo (MEDIUM, LAUNCH GATE) — from the Codex confirm read of 90618e1c1 (chief/reviews/administrator-fixed-allow-list-90618e1-codex-confirm-retry.md, finding 3; from reading, no run; reviewer's rating kept)

Title: Removing a person keeps their posts in members-only groups unless the group's organizers decide otherwise

Rating: MEDIUM (reviewer). LAUNCH GATE (laptop lead, 11-26).

How it would happen (reviewer): during an ordinary account clean-up, an administrator ticks a person on the people list, chooses to cancel the account, and picks the method that deletes the account and its content (or, on the person's own cancel form, the method that unpublishes it). The person's posts and replies inside members-only groups the administrator is not in are removed or hidden with them, without any check that the administrator may manage that content.

Proposed fix (reviewer): offer the administrator only cancel methods that keep group content (block; or remove the account and keep its content as anonymous), on both the single-person cancel form and the people list's bulk cancel, checked again on the server when it runs; with tests covering posts inside members-only groups.

Not in the G15 touch (laptop lead's ruling 11-26).

## Same gap, raised again by the first Codex pass on the touch (chief/reviews/administrator-fixed-allow-list-touch-892371e-codex.md, finding 1, MEDIUM, from reading, no run)
Cancelling a person from the people list with a deletion method also removes their group memberships and group roles, and (without reassignment) groups they own, in groups the administrator does not run. Reviewer's fix: guard destructive cancellation before its hooks and again in its deletion batch step; except for account 1, require the actor to run every affected group; add cancellation tests. Kept at MEDIUM, LAUNCH GATE, with the item above.
