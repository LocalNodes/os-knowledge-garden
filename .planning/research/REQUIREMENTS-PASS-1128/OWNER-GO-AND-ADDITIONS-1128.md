# The re-cut: the owner's go-ahead and what he added (28 November, evening)

The owner gave the go-ahead on the re-cut proposed in SOL.md and NEON.md in this folder, on 28 November at about 20:25 desktop clock. This file is the part that exists nowhere else: what he added in conversation after the two drafts were written. Whoever builds the new milestone reads this file with the two drafts; where they differ, this file wins.

## The shape he approved

- The prototype is one meetup journey: join, discuss, attend, decide, act, find the record. It is built from stock Open Social screens wherever stock does the job.
- The five web3 modules stay. Two new generic modules live in our repository until after the pilot: `group_decisions` (named decision templates with a meaning under each option, reasons, a closing time and a written outcome) and `group_agreements` (rules with tracked consent). A sanctions and mediation module comes later.
- Glue: decision to action to payment, the event gaps, notification defaults, one "waiting on you" page.
- Drupal recipes beside Open Social's install profile: base, meetup, later house, optional practice fund.
- Milestones: prototype, pilot, tighten, federation.
- Stopping rule: two to five days checking the stock behaviours marked "not checked" on a running site, then build. Design for milestones three and four is frozen until the pilot has run two real events and two real decisions.
- Publishing the new modules on drupal.org is not a deliverable before the pilot. Matching every feature of every leader is not a goal.

## What he added

1. **A sense check that needs no reply.** A quick "how does this land" before a proposal, where taking part is one tap and nobody has to write (the Pol.is pattern). He likes the ladder sense check, proposal, outcome.
2. **"What we learned" on an outcome.** One optional line when a decision is closed.
3. **Welcome rituals as seeded content**, not as a feature: a welcome discussion and a practice sense check in every new group.
4. **A thin duties slice in the build the first pilot group sees.** His reason: each rung of the pilot ladder must test what the next rung needs, and the second rung (a shared house and workspace) lives on chores and rotating roles. The slice: a duty has a name, a role, a schedule; it rotates; the holder marks it done; a second person confirms; a reward is optional and practice money only. The reward is a slot that can later hold a payment, a credit or a voucher.
5. **The record of a completed duty** is append-only: the duty, its area, who did it, who accepted it, the date. Weights are computed when read, never stored, so the rules for fading can change. Weighting is opt-in per group. Between sites, signed statements are shared, never a score. Attestations stay in the federation milestone.
6. **Recognition yes, pressure no.** Thanks, milestones and visible change are in. Streaks, random rewards, fear-of-missing-out prompts and leaderboards are off by default.
7. **Later, as issues, not in the prototype:** an optional event deposit returned on attendance; tool inventory and check-out (the reason maker spaces are not on the ladder yet); a game-style second front end.

## The pilot ladder

A local blockchain meetup group first, then a shared house and workspace, then a housing co-op. Contact with any of them is the owner's.

## How the work runs (agreed the same day)

Cleanup, then land or kill every open branch, then one read-only architecture pass on the money modules, then three leads each owning a product area. Work built from stock parts ships to the demo sites without the owner's look; he looks at a running site about once a week; only a new pattern goes to him first. Gaps go to GitHub issues with a priority and a cluster label the moment they are found. No job cards.

## Facts checked on the day

- Open Social 14.0.0 was released on 23 November 2026 (Packagist). Our lockfile pins 13.1.0. The stock check runs on 13.1.0; the upgrade is its own issue, not part of the prototype.
- Nothing in the two drafts or the slice-leader study was checked against stock Open Social. Quoted labels from other products came through summarising tools and are re-read at the source before they become interface wording.

## The accounts fix (decided by the laptop lead after the owner said any option that takes it off his plate is fine)

Held. The held-steps fix stays unreleased on its branch. In land-or-kill it gets its one saved touch, the suite and two reads, once. Closed: it rides the next accounts release as an ordinary fix. Not closed: the branch stays and its findings are launch-gate todos at their rating. The accounts release itself does not go out with an open HIGH on a payment path.
