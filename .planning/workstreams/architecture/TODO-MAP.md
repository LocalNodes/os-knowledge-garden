# Pending todos that A1.0 phases read or settle (for the chief)

GSD's new-milestone step 10.5 tags matching todos with `resolves_phase` in `.planning/todos/pending/`. Those files are shared across workstreams, so the lane does not edit them (decision L4); this note gives the mapping instead. "Architecture phase N" = this workstream's phases; none of these todos is closed by a decision record alone (the build lanes close them).

| Todo (`.planning/todos/pending/`) | Architecture phase | What the phase settles |
|---|---|---|
| 2026-11-20-gentle-defaults-for-kinds.md | 1 | Template defaults per kind (meetup and network-with-chapters wait on his look at `MEETUP-DEFAULTS-1120.md`) |
| 2026-11-12-umbrella-community-and-market.md | 1 | Community template as a thin recipe; site shapes |
| 2026-11-08-community-recipes-setup-wizards.md | 1 | Where templates are applied (inside the site, U11) |
| 2026-11-06-explore-codifying-rules-and-hierarchies.md | 1 (nesting attachment point), 2 | Rules as data; hierarchies parked (G7) |
| 2026-11-11-pilot-store-house-group-id.md | 1 | Replaced by the per-group set-up record |
| 2026-11-12-staff-role-names-in-optional-modules.md | 2 | Role catalogue naming |
| 2026-11-12-existing-sites-keep-wide-roles.md | 2 | Site roles never read private groups (G1) |
| 2026-11-08-member-hat-auto-grant-contract.md | 2 | Claims hatter; reviewer is his |
| 2026-11-08-reputation-weighted-votes.md | 2 (strategy as data only) | D15 |
| 2026-11-11-payment-page-describes-governance-batches.md | 3 | Wording of the one payment door |
| 2026-11-08-payment-recipient-name.md | 3 | Payment rows (F26) |
| 2026-11-15-public-comments-drop-decision-ids.md | 3, 5 | Decision references in public text |
| 2026-11-11-assistant-cite-consensus-outcomes.md | 5 | What of a decision record the assistant may read |
| 2026-11-08-group-fee-sustainability.md | 4 | Groups contributing to their own fees (F27) |
| 2026-11-11-relayer-service-only-on-web3-sites.md (T087) | 4 | Fee service only where funds are on (see `BUILD-GUIDANCE-1124.md` §5) |
| 2026-11-20-fee-status-partial-and-insufficient-funds.md | 4 | Fee account empty or low: plain behaviour |
| 2026-11-11-practice-round-then-real-fund.md | 4 | Who pays first real creation (ARCH-03) |
| 2026-11-12-reserve-fund-from-dues.md | 4 (placement only) | Reserve beside the spending fund (F30, open idea) |
| 2026-11-08-quadratic-funding-rounds.md | 6 | Rounds (F28, ARCH-02) |
| 2026-11-06-explore-funding-funnel.md | 6 | Funding funnel (F29, exploration) |
| 2026-11-16-provision-pack-choice-without-directory.md | 7 | Directory independence from provisioning |
| 2026-11-12-hidden-group-name-on-community-page.md | 7, 8 | What a private group shows publicly |
| 2026-11-12-export-leaves-out-private-houses.md | 8 (sharing boundary) | Nothing private leaves a site |
| 2026-11-12-leaver-keeps-reading-own-pages.md | 2 (role lifecycle) | G4 conflict with main's test stays listed, not picked |

Not mapped: relayer hardening todos (`2026-11-11-relayer-*`), phpcs style, chat-bar, notice templates, result cache, refactor of payment provisioning state: build-lane work outside this milestone's decisions.
