# Phase 25 rulings from the orchestrator, 2026-11-08

The orchestrator's cross-session messages were not reaching this pane, so they are delivered as this file. Record them in 25-CONTEXT.md as D-28 to D-37 and fold them into the plans before building any UI.

## Earlier rulings you asked for

**D-28 (hats and proposers, 2026-11-07).** The Group Safe wears the top hat, which is the admin. The member hat is `<top>.1` and the proposer hat is `<top>.2`. Under the rule "members with the proposer role", every owner (signer) of the Group Safe always wears the proposer hat. Voting setup refuses to finish if no proposer rule is chosen.

**Managing proposers after setup.** The proposer role is granted and removed through the same "Approve new members" queue as votes (Board 8 changes: "let them propose" and "remove their proposing"), approved by the Safe's threshold. A Safe owner keeps the proposer hat for as long as they are an owner. When an owner is removed, the proposer hat is removed in the same queued batch.

**Snapshot X spike.** Stopped (orchestrator, 2026-11-08). Hand-writing sx-evm ABIs from the source read on stdout would route around the classifier's "Untrusted Code Integration" denial. Record in 25-SX-SPIKE.md that D-26 trigger (d) did not fire. The Reality path stands. Do not reopen the spike without the orchestrator.

## Tom's canvas review, boards 1 to 8 (TA-1: approved with changes for boards 1-8; board 9 pending)

**D-29, Board 3 payment rows.** The rows read "Amount / Paid from / Pay to", in that order.
- "Paid from: ‹Group name›'s fund" links to the group's Fund tab.
- "Pay to: ‹recipient name›" links to the recipient's page.
- Show names, never addresses. The address appears on the linked page.
- Use the same wording wherever a payment's parties appear (boards 2, 4 and 5).

**D-30, dates and times on every LocalNodes site (Tom).**
- Format: US style with the timezone named, shown in each viewer's own timezone.
  - Full: "November 9, 2026 at 2:30 PM MST".
  - Short: "Nov 9, 2:30 PM MST".
  - Relative: "Ends in 3 days", with the full date on hover.
- Board 4's "14:30" becomes "2:30 PM MST".
- The shared fix (date formats plus a helper or Twig filter in localnodes_platform config/install) belongs to the platform. If it's outside your lane, add a todo for it and use the format in your own templates.

**D-31, Board 6 "Votes needed".**
- Add fraction buttons beside the field: ⅓, ½ and ⅔ of the members who can vote. Each fills in the rounded-up number.
- Nothing is preselected.
- Keep the group-size line.

**D-32, safety-check length is per group (Tom: groups holding more money may want longer).**
- The organizer sets the Reality timeout at voting setup. The field starts empty, with "1 hour" as a hint.
- The minimum is 1 hour for every real group; only test groups may go shorter.
- After setup it changes only through a passed vote (Phase 26 settings-by-proposal). Note this on the Phase 26 todo.

**D-33, votes by group type (Tom).**
- Voting setup gets a setting, "Give new members a vote automatically".
  - Default on for request and invite-only groups.
  - Default off for open groups, whose members go through the Board 8 queue.
  - Tom chose these defaults himself, as a stated exception to "nothing preselected".
- The planner picks the mechanism, for example the Safe pre-authorizing member-hat grants through a Hats eligibility module or a narrow minting rule. Auto-grant must then need no 2-of-3 signature round per member.
- Any such rule must be authorized by the Safe, with no power held by the host (Ostrom 7).
- If no safe mechanism fits this phase, fall back: auto-grant puts the member in the queue already selected, and organizers get a notice.
- Report which way you went.

**D-34, proposers (orchestrator ruling; Tom leaned this way).**
- Open Social group managers get the proposer role automatically, and lose it automatically when they stop being a group manager. Both changes use the same mechanism or queue as D-33.
- No extra setting in this phase.
- Wording: "members with the proposer role (group managers and the fund's signers always have it)".

**D-35, Board 7.** Show which wallet confirmation the organizer is on: "Confirmation 2 of 3".

**D-36.** Boards 1, 2, 5 and 8 are approved as drawn, plus the changes above. Network: networks are enabled site-wide by the site manager, and each group's fund sits on one network. A vote is one member hat per person, not weighted.

**D-37, routing.** Questions for the orchestrator go into `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-ORCH-INBOX.md` (append a dated entry). Then stop that thread and continue other work; the orchestrator reads that file. Never put a question up as a dialog in this pane.

## Board 9 (added 2026-11-08, later the same sitting)

**D-38.** Board 9 is approved as drawn, with the D-30 date format. TA-1 is now "approved with changes" for all nine boards.

Tom's idea for later, not this phase. File it as a todo, `.planning/todos/pending/2026-11-08-group-fee-sustainability.md`, for the milestone's sustainability or treasury phases.
- Groups could cover their own network fees, or add to the community's fee pot through donations, membership dues or fees.
- A group's fee limit could grow with what it contributes.
- Tom ties this to group autonomy and to the system paying for itself.
- Nothing changes in Phase 25: the community-covered monthly limit stands. Keep the relayer's spend cap per community, and don't block a later per-group sub-cap.

## Vote weight later (added 2026-11-08)

**D-39.** In Phase 25 a vote stays one non-transferable member hat per linked wallet. Keep the vote weighting swappable: store the group's voting strategy as data in the per-group voting settings record (D-13), not hard-coded, so a later phase can change it without a migration.

Tom's idea for later, not this phase. File it as a todo, `.planning/todos/pending/2026-11-08-reputation-weighted-votes.md`.
- Vote weight could be based on contributions to the group or the community, in the spirit of Colony's reputation.
- One measure: the number of EAS attestations a member has received. The registry's `eas` field already exists.
- Colony weighted reputation by tokens earned for completed work. LocalNodes is less of a work-management tool today, so attestations fit better. A work and bounty layer could come in a later phase.
- Open questions for that phase:
  - Does reputation decay over time?
  - Is it per group or per community?
  - How are fake attestations resisted (who may attest)?
  - Snapshot strategy options (an EAS-count strategy alongside the hats one).

### D-39 addendum: Tom's notes for the reputation todo (2026-11-08)

Copy these into `2026-11-08-reputation-weighted-votes.md`.
- **Decay:** Tom likes it. Reputation should fade over time unless renewed (Colony-style).
- **Scope:** reputation is earned and counted per group first. At community level (Phase 28: one vote per group, each group's vote decided by its own members), a group's internal weighting decides its single community vote. A community-wide reputation is a later option, not a default.
- **Who may attest:** look at trustgraphs (github.com/JakeHartnell/trustgraphs, AInima-Collective/trustgraphs). It works like this:
  - Members vouch for each other as EAS attestations.
  - A trust-aware PageRank spreads trust out from curated seed accounts, so a ring of fake accounts vouching for each other stays isolated.
  - An SP1 zero-knowledge proof shows the scores were computed correctly, and an on-chain accumulator stops a prover from leaving out or making up attestations.
  - It is described as "highly experimental". A natural seed set is the group's organizers and the fund's signers.
- **Counting is pluggable per group:** one person one vote (today), quadratic, expert-weighted (trustgraph), or merit-weighted (Colony). D-39 already stores the strategy as data, so each group can choose. Any non-default strategy needs its own research spike, plus a check against the "no host power" rule (Ostrom 7).
