---
created: 2026-11-24
title: The copy to read, done again by a proved list of what it may hold
area: export
gate: launch
source: laptop lead's ruling on the fourth outside read of branch export-scoped (Codex and Gemini on d0661478); card report /home/dev/orch/cards/export-scoped/REPORT.md
---

# The copy to read: a proved list of what it may hold

**Where it stands.** Branch `export-scoped`, final ref `d0661478`, is parked: not merged, whole-site export stays off, no further fix round. Every HIGH from the three earlier reads is fixed there, and the area suite is green on that ref (platform export area `OK (171 tests, 2841 assertions)`, web3 `Export|Proof` `OK (13 tests, 713 assertions)`, `PackWalkChecksTest` `OK (14 tests, 50 assertions)`, MessagePrivacyTest `OK (9 tests, 3827 assertions)`).

**Why it is parked.** The fourth read found new HIGHs of the same kind as before. The fault is the method: the list (`ScopeMap`) calls some tables "structural" or "kept whole" without proof that they hold no member data. The next attempt changes the method.

## Open on d0661478 (reviews in `~/Code/localnodes/lead-handoff/chief/reviews/export-scoped-d0661478-*.md`)

- **Codex H1. Hidden tags and categories.** Every taxonomy term counts as structural, so an unpublished term's name, description and old versions go into the copy, and its label reaches the library pages. A copy made before the term is hidden stays downloadable.
- **Codex H2. Other members' notifications.** A notification belongs to its recipient, but the copy keeps Bob's notification and its text whenever the topic it is about stays. Bob's "seen" state (`activity_notification_status`) goes along with it.
- **Codex H3. Who left a secret group.** `users_data` is kept whole, and `first_landing_left` stores the secret groups a member left. A reader outside the group learns that Bob was in it.
- **Gemini M1. Likers' address hashes.** `votingapi_vote.vote_source` holds an unsalted hash of each liker's IP address on kept content. Empty it, as is already done for poll votes.
- **Gemini M2. `users_data` kept whole.** This is the same cause as Codex H3, and it also covers treasury notice rows, web3 email-link rows and push-notice subscriptions.
- **Gemini M3. Wallet fields made by an install hook.** `siwe_login_install()` creates `field_ethereum_address` and `field_ens_name` in code. The list does not name them, so a web3 copy drops wallet links, and the guard test cannot see them.
- **Gemini M4. Hidden profile fields that point elsewhere.** A hidden affiliations field still lets its paragraphs through. A hidden introduction still lets its inline private images through.

## Carried over from the feature branch's follow-up note

This todo replaces `2026-11-24-export-allow-list-follow-ups.md`, which exists only on `export-scoped`. Its points that the plan must still cover:
- Tables made on first use (sessions, flood) and phase 40's per-record salt tables have to be classified like everything else.
- Optional modules (web3 treasury and governance, content reports, profile privacy) need a test fixture, not only proof in code.
- A ready copy expires on any save. If pilots see copies expire before download, measure that and consider a short fixed life instead.
- Before export is switched on for a pilot, boot a site from a scoped copy.

## The next attempt

1. Every table and entity type the copy keeps gets a written reason and a rule for whose rows go in: the reader's own, those the reader may read, or "no member data", with the proof.
2. Nothing is "kept whole" unless a test shows it holds no member data.
3. A guard test fails when a table or entity type exists that the list does not classify. That includes ones a module's install hook creates (Codex L1, Gemini M3) and group relationship plugins.
4. H1 to H3 are its first three cases. H2 reuses the notifications rule: a notification belongs to its recipient only.
5. The plan goes to both reviewers as a plan, before any code, so the list of tables is argued once, on paper.

**Timing.** Not a pilot need while whole-site export is off. The laptop lead places it on the roadmap after the phases being built now.

**11-26 (phase 49 plans):** once reporting is on (phase 49), the copy to read must also leave out report rows (flaggings of the report flags, their reasons and words) on items in members-only groups the reader is not in.
