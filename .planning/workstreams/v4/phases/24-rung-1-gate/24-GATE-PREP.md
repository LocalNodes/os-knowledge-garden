# Phase 24 gate preparation (2026-11-11, Phase 23 lane)

**In short.** Criterion 1, the replay test's red and green runs, is ready for the verifier. Both runs are in this folder, and both commits are public on drupal.org. Criteria 2, 3 and 4 need things the lane cannot do:
- Criterion 2 needs a production deploy, an outside organizer, and three launch-gate todos closed first.
- Criterion 3 needs the public demo site, which is the orchestrator's and waits on a billing step of Tom's.
- Criterion 4 needs Tom's OK when it is turned on.

This file says what exists, what is missing and who owns each piece. Nothing here ticks GATE-01 or DEMO-01; that is the phase verifier's job.

Roadmap source: `.planning/workstreams/v4/ROADMAP.md`, "Phase 24: Rung 1 Gate" (criteria 1 to 4, plus two items carried in from Phases 22 and 23). The requirements are DEMO-01 and GATE-01 in `.planning/workstreams/v4/REQUIREMENTS.md`.

## Gap table

| # | What must be true | Have | Missing | Owner |
|---|---|---|---|---|
| 1 | The replay test's red output (before the fix) and green output (after) are stored in the phase folder with commit SHAs | Both outputs are in this folder (see "Criterion 1" below). Both SHAs are on drupal.org `siwe_login` 1.0.x and in every tag from 1.0.0-beta5. `ReplayTest.php` is unchanged from the red commit through 1.0.0-beta9, the version fresh3 pins. | Nothing on the lane's side. | Verifier |
| 2 | One organizer who isn't Tom completes self-serve onboarding to a first cited answer, unassisted. Evidence: provisioning logs, the welcome-email send and their written feedback, with no help given. | The evidence sources exist in the code (see "Criterion 2 evidence map"). A draft packet and feedback form: `24-ORGANIZER-PACKET-DRAFT.md`. | (a) The production deploy and the 23-22 dry run. (b) A person: the outreach pipeline lists neighborhood and civic groups as the source of "a first non-Tom organizer for the Phase 24 gate", and outreach waits for the package. (c) Three todos that are due before the first real pilot site (below). (d) The four questions in the inbox. | Orchestrator (deploy, person); lane (dry run, packet, evidence record) |
| 3 | The `DEMO-SCRIPT.md` flow runs end to end on staging with the P2P wiki slice, and a recording exists | `.planning/gtm/DEMO-SCRIPT.md` (62 lines: license, site build, five pages, three rehearsed questions, recording rules) | The demo site, the import and the recording. Tom is out of the loops, so who makes the recording is open (a Playwright run with video, as in 23-22 Task 3, would work). | Orchestrator's demo pass (waits on Tom's billing step) |
| 4 | `WEB3_ENABLED=true` for the pilot community only after criterion 1 passes | Criterion 1's evidence | Tom's explicit OK at that step (ROADMAP: "Every production action (… Phase 24's web3 enablement) needs Tom's explicit OK at that step") | Tom, via the orchestrator |
| C-22 | Carried in from 22-30: the outside organizer also imports a document set (files plus web pages) with the goal only, and writes down every hesitation, guess or bit of jargon, tagged by screen (S1 to S8) | Phase 22's automated keyboard, reflow and screen-reader evidence; the screen list in `22-28-PLAN.md` | Covered by the packet's import goal and the feedback form's screen column | Lane (packet) |
| C-23 | Carried in from 23-29: a human keyboard and screen-reader pass (VoiceOver or NVDA) on the sign-up site and the Drupal forms, settling F8 and F12 | `23-A11Y-EVIDENCE.md`: F8 fixed in 23-39 (the doubled alert), F12 answered "not a WCAG failure" | A real screen-reader user. This conflicts with "goal only, unassisted" unless the organizer already uses one; see the inbox question. | Orchestrator to decide |

## Criterion 1: the replay test, red and green

| File | What it is | sha256 |
|---|---|---|
| `24-REPLAY-RED.txt` | Copy of `19-REPLAY-RED.txt`. `ReplayTest` committed alone at `22d8e9a4fe42abf27fdb1c439948f7309367d50c` ("test: failing replay test (D-06, SIWE-04)"), run before the fix: `FAILURES! Tests: 2, Assertions: 13, Failures: 2`, both on the named replay assertions | `2ddc9e0dfd92c03f81df3f094220efd11283a09b76e67705cb3e9bd3431912c1` |
| `24-REPLAY-GREEN.txt` | Copy of `19-REPLAY-GREEN.txt`. The same test, unchanged, after the fix at `a28c9791819fb5371b3b59870cfe55121a7e87bb`: `OK (2 tests, 15 assertions)` | `196a8538e838be3c6cd562bfcc336dc4a51759aeb864f2ec7bad8a331089614c` |

The originals stay in the Phase 19 folder; the copies are byte-identical (same sha256).

Checked 2026-11-11 against a fresh bare clone of `https://git.drupalcode.org/project/siwe_login.git`:
- Both SHAs resolve on branch `1.0.x` and are in tags 1.0.0-beta5 and later.
- `git diff 22d8e9a 1.0.0-beta9 -- tests/src/Kernel/ReplayTest.php` is empty, so the test that went green is the test that was red, in the release fresh3 ships (`composer.json`: `drupal/siwe_login` `1.0.0-beta9`, commit `c01f51b715a56262504a01609d984b6ba556b40b`).
- One gap the verifier may care about: the red and green runs were made on Tom's Mac DDEV (2026-11-04), not re-run today. A fresh re-run would need the red commit checked out in a DDEV project. That is cheap on desktop-dev if the verifier wants it.

## Criterion 2 evidence map

Each kind of evidence the roadmap names, and where it comes from. The 23-22 dry run collects the same kinds of evidence for a test sign-up, so its ledger rows (`23-RUNBOOK-DRYRUN.md`) are the template for this record.

| Evidence | Source | Notes |
|---|---|---|
| Invite sent | `scripts/invites/add-pilot.mjs` in `localnodes-onboarding` (runbook "Pilot coupon") | Sending the invite is not "help"; see the inbox question |
| Provisioning logs | The GitHub Actions run of `provision-instance.yml` for the sign-up (the sign-up record holds `githubRunId`, and `scripts/reconcile-signups.mjs` prints it with the provision id) | Read-only for the lane through `gh run view` |
| Activation and the welcome mail | Onboarding `server/utils/billing.ts`: activation call (`:316`, `:369`), welcome mail after a 200 with `{"activated": true}` (`:507-525`) | Proof of sending: the mail provider's send log for the organizer's address. The organizer's own inbox is not ours to read. |
| First cited answer | Drupal log, channel `social_ai_indexing`: one `answer_summary` line per answer, with `path`, `group`, `outcome`, `sources`, `found` and `kept` (`AiOverviewService.php:300`, `CitationRewriteSubscriber.php:233`). `dblog` is on, so `drush watchdog:show --type=social_ai_indexing` on the site reads it. | The line holds no question text and no member name (asker is a class such as `anonymous` or `non_member`, not a user). An assistant line (`path=assistant`) with `outcome=cited` and `sources>=1` is the "cited answer" (`CitationRewriteSubscriber.php:193`). |
| Import (C-22) | The site's import runs (the importer's run list on `/group/<id>/import`) and the `rag_search` log lines | |
| "No help given" | A support log kept by whoever is the organizer's contact: every message from the organizer during the run, and what was answered | Any help voids the run. It is recorded, not hidden. |
| Written feedback | The form in `24-ORGANIZER-PACKET-DRAFT.md`, returned as text | |

## Due before the organizer's site exists

The organizer's site would be the first real pilot site, with the paid switch off. These launch-gate todos fall due before it:
1. `2026-11-11-pilot-subscription-renews-at-full-price.md`: due before the first pilot site is provisioned (orchestrator's answer of 2026-11-11). Nobody on a free pilot may be charged by surprise.
2. `2026-11-11-host-report-email-never-set.md`: due before the first real pilot site with imported pages goes to its members.
3. `2026-11-08-terms-lawyer-review-personal-data.md`: the `/terms` draft is reviewed by a lawyer before the first real pilot (D-25).

`2026-11-11-healthy-site-removal-route.md` is due before the paid switch, "and sooner if a real pilot asks to leave".

## What the lane did not do

- No plan for Phase 24 is written. Whether one is wanted now is the fourth inbox question.
- Nobody was contacted.
- Nothing on the demo site, and no web3 flag.
- GATE-01, DEMO-01 and ROADMAP are not ticked.
