# Land or kill: every open branch, 28 November 2026

One row per branch on the eight hubs that is not under `archive/` and is not fully in its hub's main line, as swept at 20:39 on 28 November: 156 rows. Then one row per kept worktree and per piece of work that has no branch.

**Counts:** 2 land now, 8 finish, 26 fold, 110 kill, 4 not mine, 6 owner.

**How to read a verdict**

- **land now**: finished, wanted, not in main. It goes in by the publish gate (green tests and two outside reads on the same ref, no open HIGH).
- **finish: …**: wanted and close. The words after the colon are the bound: what is still owed before it lands.
- **fold: …**: not landed on its own. The new roadmap's phase named after the colon takes the work; the branch is that phase's starting point.
- **kill**: every patch is in main already, or a later branch or release replaced it, or it is a saved copy of something that lives elsewhere, or the new roadmap does not want it. **A kill is a move, not a delete:** the branch is pushed under `archive/` on its hub, the new name is read back, and only then is the old name removed. "kill: parked for …" means the work is kept for a later milestone and is picked up from `archive/` when that milestone's phases are cut.
- **not mine**: a record of what is published. It is the laptop lead's and stays exactly as it is.
- **owner**: the voted-fund refusal work and its saved copies. Untouched; its push is the owner's.

**How this table was made, and what it is not.** The rows come from a sweep of all eight hubs (an ancestor test and a patch-by-patch test against each hub's main line). The sentence, the state and the draft verdict of each row were written by an outside reader from the branch's own log and diff and from the hand-over notes; nothing was run. The chief changed 24 rows (marked †) and accepted the rest as drafted. A wrong kill costs nothing, because the branch is still there under `archive/`. A wrong "finished" could cost something: whoever lands a row checks its tests and reads on the ref first. One row was carried out the same evening (the assistant button on a phone, landed by its chat). The stock check's branch was cut after the sweep and is in main too, so it has no row. Every other row is still to do; the leads do them, each in their own area.

## fresh3 (80 open branches)

| branch | head | last commit | what it is | state | verdict | why | who |
|---|---|---|---|---|---|---|---|
| `assistant-button-on-a-phone` | 0f0008a23 | 11-26 | It makes the closed phone assistant a round button resting below the content. | in main since 20:59 | **land now: done** † | Landed tonight by its own chat on hub main 9fa726266 (the line is in lead-handoff/LANDED.md, with what its two outside reads said). The branch can now move under archive/. | done; the move under archive/ is for whoever tidies the hub |
| `build-site-manager-jobs` | e1d62f1f1 | 11-28 | It builds the site manager's reporting, moderation and permission tools. | half | **finish: queue, existing-site walk, two reads** † | The freeze note says the code is complete but those final checks never started. | its chat, running since 20:38 (e2a58da8) |
| `fee-service-image-pin` | 824325165 | 11-26 | It pins the site to a newer published fee-service image. | unclear | **finish: goes in with the site cut that carries the voting module's next tag** † | The pin of the fee service's image belongs in that cut and is proved on the first practice site that runs it (a todo says so). | money lead |
| `held-steps-follow-the-step` | fd5f87313 | 11-28 | It keeps held fund steps tied to their original work and warns before making them public. | half | **finish: one touch, suite, two reads** † | This is the given accounts bound, and the saved note says the site-side suite and final checks remain owed. | money lead |
| `22.1-20-first-minutes` | 4798ff3b7 | 11-16 | It plans naming, welcome steps and a first group tour after sign-in. | notes only | **fold: Phase 61 Join and welcome** | Take the useful entry steps into the meetup welcome, including its seeded discussion and practice sense check. | the lead who takes that phase |
| `22.2-howto-plan` | 7dab7aef3 | 11-16 | It plans guide pictures and more useful signed-out demo pages. | notes only | **fold: Phase 61 Join and welcome** | Keep useful guide and visitor-entry checks in the meetup welcome instead of continuing the old demo plan. | the lead who takes that phase |
| `architecture` | 6787f55ca | 11-25 | It records group, role and payment rules in an older architecture plan. | notes only | **fold: Phase 60 Meetup site set-up** | Carry the settled rules into the new recipes while replacing the long roadmap. | the lead who takes that phase |
| `backup/1124/waap-proof-fix` | 568410b56 | 11-20 | It saves waap-proof-fix, which attaches a signer wherever a signature panel may appear. | backup | **fold: Phase 61 Join and welcome** | The saved build lacks a kernel test and showed the wrong wallet prompt, so take the sign-in need into the new journey. | the lead who takes that phase |
| `build-decisions-in-every-group` | 0cc506180 | 11-28 | It extends group decisions with an opening list of people who decide and matching group pages. | half | **fold: Phase 64 Decide** | Only three plans are built, and the remaining work must fit the new decision templates and stock screens. | the lead who takes that phase |
| `build-events-for-the-pilot` | a468b9fba | 11-26 | It builds event notices and part of the site's time-zone setup. | half | **fold: Phase 63 Attend** | The notices landed separately, while the time-zone work still owes reads and the remaining event plans need the new guest journey. | the lead who takes that phase |
| `canvas-waiting-payments` | df9340c15 | 11-28 | It draws group decision pages and payments waiting for approval. | notes only | **fold: Phase 66 Act and follow through** | Use the drawings when joining decisions, assigned work and optional practice payments. | the lead who takes that phase |
| `docs/222-1116-close` | 64cef39e8 | 11-16 | It records a clean stop and an outstanding demo indexing check. | notes only | **fold: Phase 67 Find the record** | Carry the indexing check into the meetup's search and cited-record walk. | the lead who takes that phase |
| `events-former-member-sees-what-a-non-member-sees` | 7b6d0975c | 11-28 | It closes members-only events and their related views to former members. | half | **fold: Phase 63 Attend** | The hand-over requires joining main, settling the event rule and completing an owed read. | the lead who takes that phase |
| `events-list-after-leaving-test` | 1afb4b262 | 11-28 | It checks lists before and after someone leaves a members-only group. | half | **fold: Phase 63 Attend** | The ordinary sequence passed six tests, but the same-second case and other lists remain unproved. | the lead who takes that phase |
| `events-list-cache-cleared-when-membership-ends` | 5284f9e0b | 11-28 | It proposes clearing saved page and post lists when membership ends. | half | **fold: Phase 63 Attend** | The patch was never applied or proved against the reported sequence, so keep it with the event privacy work. | the lead who takes that phase |
| `events-resume-point-1128` | f007aed8b | 11-28 | It saves events-former-member-sees-what-a-non-member-sees with the lane's freeze hand-over. | backup | **fold: Phase 63 Attend** | Take its saved change and outstanding checks together with the event work, without a separate landing. | the lead who takes that phase |
| `events-who-is-coming-current-members` | cfd953369 | 11-28 | It limits a members-only event's attendee names to current group members. | finished | **fold: Phase 63 Attend** | The saved tests are green and two reads found broader paths that the Attend work must settle together. | the lead who takes that phase |
| `first-decision-frame-named-changes` | 2e905d4a9 | 11-26 | It records deliberate differences between the Decisions page and its drawing in the walk checks. | unclear | **fold: Phase 64 Decide** | Carry these named differences into the new decision-page checks instead of landing an old walk exception alone. | the lead who takes that phase |
| `lane/23.1-summaries` | 4fac25ea7 | 11-12 | It records two completed provisioning plans for the earlier pilot. | notes only | **fold: Phase 60 Meetup site set-up** | Keep the useful setup evidence when replacing the co-op acceptance plan with the meetup journey. | the lead who takes that phase |
| `lane/teal-signup` | 716239de1 | 11-12 | It adjusts accessibility tests to ignore development controls and saves sign-up results. | unclear | **fold: Phase 61 Join and welcome** | Take the useful browser-test handling into the meetup entry checks; this branch adds no sign-up feature. | the lead who takes that phase |
| `one-door-canvas-additions` | dcde2f823 | 11-26 | It saves earlier p44-payment-decision-link work with payment-screen drawing changes. | backup | **fold: Phase 66 Act and follow through** † | The branch has no commits outside p44-payment-decision-link, so take its useful work with that branch. | money lead |
| `p43-proposals-feed` | 573050237 | 11-25 | It puts proposals and their member discussion into the activity feed. | half | **fold: Phase 62 Discuss** † | Reuse the discussion links under the new journey while resolving the recorded narrowing gaps and owed outside read. | the lead who takes that phase |
| `p44-payment-decision-link` | e44a5d96d | 11-28 | It turns an agreed money decision into the payment its approvers carry out. | half | **fold: Phase 66 Act and follow through** † | The useful payment link stays, but the saved stop test is deliberately red and the wider build remains unfinished. | money lead |
| `p441-shared-fund-test` | 972a3b65a | 11-25 | It adds a failing test for public and members-only groups sharing one fund. | half | **fold: Phase 66 Act and follow through** † | Keep this known failing case with the practice-payment rules instead of landing it as a finished fix. | money lead |
| `plans-decisions-pages-match-the-canvas` | 470b86eb2 | 11-26 | It records the stop point after the decision-page plans merged. | notes only | **fold: Phase 64 Decide** | Use any remaining useful screen checks in the new decision templates instead of continuing a separate appearance phase. | the lead who takes that phase |
| `wip/demo-practice-seed` | 7e3fab6f3 | 11-20 | It seeds practice accounts, a group and a practice-money banner. | half | **fold: Phase 60 Meetup site set-up** | The commit explicitly says it is untested, unreviewed and unwired, so reuse its useful seed work in the optional practice recipe. | the lead who takes that phase |
| `22.1-app-polish` | d21b08807 | 11-12 | It saves an inbox note about merged appearance fixes. | in main already | **kill** | Git cherry shows its only patch is already in main. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `22.1-chat-fixes-2` | 659bfc0b0 | 11-11 | It adjusts the assistant panel and checks long names on short phones. | unclear | **kill** | Main contains the CSS fixes and later name and keyboard-focus checks. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `22.1-first-landing` | ff912eecc | 11-13 | It records completed first-landing and wallet-release work. | notes only | **kill** | The note says the underlying work was merged, and the remaining queue is superseded by the meetup milestone. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `22.1-inbox-merge-note` | f5283114d | 11-16 | It saves old instructions and hand-over messages for appearance and welcome work. | notes only | **kill** | The useful builds already landed, and the new milestone replaces this queue. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `22.1-night-look` | e21893a66 | 11-13 | It plans and draws an alternate dark appearance. | notes only | **kill** | The prototype calls for small accessible changes to stock screens rather than this unbuilt theme. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `22.1-phone-layout` | 82f04faaf | 11-11 | It adds footer clearance and phone layout checks with saved accessibility results. | unclear | **kill** | The footer patch is in main, and the chosen assistant-button change replaces its phone clearance assumptions. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `assistant-button-on-a-phone-floating` | 0214307da | 11-26 | It tries an earlier floating version of the round phone assistant button. | half | **kill** | The resting button on assistant-button-on-a-phone supersedes this version because floating controls still cover page controls. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `backup/1124/boulder-content` | c8f8c5698 | 11-20 | It saves boulder-content with revised demo material and local event times. | backup | **kill** | Main contains the later reviewed demo content and local-time fixes. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `backup/1124/citation-author` | df85db1b9 | 11-20 | It saves citation-author while fixes for hidden names and source links were unfinished. | backup | **kill** | The later citation-author fix merged into main supersedes this paused state. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `backup/1124/departed-author` | 418dfad70 | 11-20 | It saves departed-author during the retained-reading fix round. | backup | **kill** | Main contains the later retained-reading fix and departure wording. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `backup/1124/export-off` | 588f8c25c | 11-20 | It saves export-off before its final review round. | backup | **kill** | Main contains the completed switch that keeps whole-site export off. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `backup/1124/export-scoped` | 5f015ded9 | 11-20 | It saves an early export-scoped build that filters a reader's copy. | backup | **kill** | The later export-scoped attempt supersedes it and is itself rejected in favour of proving what every retained table holds. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `backup/1124/first-landing-tour` | 2b9552612 | 11-20 | It saves first-landing-tour, which starts the group tour on fresh demo sites. | in main already | **kill** | Git cherry shows the patch is already in main. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `backup/1124/local-fund-vote` | 9930b9f28 | 11-20 | It saves local-fund-vote, which refreshes the network fee account's status on cron. | backup | **kill** | Main has the status-refresh fix and later fee-service changes. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `backup/1124/phone-footer` | a2564fb30 | 11-20 | It saves phone-footer, which keeps footer links above the assistant bar. | in main already | **kill** | Git cherry shows the patch is already in main. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `backup/1124/recipes-merge` | 1bf017c14 | 11-20 | It saves recipes-merge with house, market and neighbourhood starting groups. | in main already | **kill** | Git cherry shows the patch is already in main. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `cut-1126e-administrator-list` | 36a8972e2 | 11-28 | It saves a public release containing the administrator's fixed permission list. | backup | **kill** | The source change is in main, and later release work supersedes this saved cut. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `cut-1128a-three-items` | bfc89cf98 | 11-28 | It saves a public release of event notices, the decision-list link and the network guard. | backup | **kill** | Main contains the three source changes, so this public release branch has no separate feature to land. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `demo-alive` | 164613db8 | 11-16 | It records where to continue after the signed-out demo changes merged. | notes only | **kill** | The underlying demo work is already in main. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `export-scoped` | d06614788 | 11-24 | It builds filtered site exports with an explicit list of retained records. | half | **kill** | The fourth read found more HIGHs, and the required replacement must prove what every retained table contains. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `feat/departed-author-reading` | 21ce41ccb | 11-12 | It lets former private-group authors read their retained pages while closing participation. | finished | **kill** | Main's later retained-reading fix round supersedes this earlier tested and reviewed build. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `feat/self-host-setup` | cc96408ba | 11-11 | It provides a guided setup script that waits for installation and a secure address. | half | **kill: parked for the federation milestone** † | Self-hosting is parked with federation. The accepted builds and 74 passing stub cases stay on the archived branch; a real-server walk needs a server the owner provides. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `fix/install-guard-and-welcome-retry` | 5d1263f12 | 11-05 | It protects nonempty databases and bounds retries of the welcome email. | finished | **kill** | Main has the reviewed fixes and a newer welcome-mail implementation. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `fix/install-resume-marker` | 7882309a8 | 11-05 | It resumes interrupted installation and avoids sending the welcome email twice. | finished | **kill** | Main contains the installation recovery work and later replaces its shell mail path. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `fix/waap-first-click-toolbar` | 7961c5232 | 11-11 | It proposes cancellable sign-in waiting and a centred toolbar button through a module patch. | finished | **kill** | The released sign-in module incorporates the behaviour, making this temporary patch obsolete. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `judge-account-switch` | f877f0183 | 11-12 | It makes the live voting test withdraw wallet access before changing accounts. | unclear | **kill** | Main contains the account-switch behaviour and a newer browser-wallet sign-in path. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `land/sync-1111` | 3ca7d73f5 | 11-11 | It saves an older code-only public copy of main. | backup | **kill** | Main has moved beyond this synchronization snapshot and its old dependency versions. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `lane/pilot-b6` | 7835e528e | 11-12 | It funds a practice site's fee account once and checks the source used by the live test. | finished | **kill** | Main contains the practice-funding workflow and the later source restrictions. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `lane/recipes` | ce6348e31 | 11-12 | It adds starting-group templates for a house, market and neighbourhood. | finished | **kill** | Main already contains the templates, while the new meetup recipe replaces the old preparation plan. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `lane/teal-followups` | e94e79f6d | 11-12 | It removes a stale email-colour exception from the token checks. | unclear | **kill** | Main incorporates and improves that removal. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `lane/who-its-for` | ce75498c4 | 11-12 | It saves the design and checks for a page describing several kinds of community. | notes only | **kill** | The focused meetup welcome supersedes this broad audience page for the prototype. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `live-judge-25-29` | 2e955d59c | 11-16 | It saves live voting-test fixes and an older rule requiring fee-paid fund creation. | half | **kill** | Main has newer test fixes, and the later fund setup work replaces the old creation rule. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `lock-raise-check-1128` | d62247b5f | 11-28 | It changes only the accounts module lock to alpha12 for a check run. | unclear | **kill** † | A lock change made only for one check run; the real raise comes with the accounts release. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `nightly-signin-waap` | 24b735171 | 11-12 | It saves an older public nightly wallet-test branch with bounded sign-in. | unclear | **kill** | Main contains the bounded waits and a later browser-wallet sign-in implementation. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `p40-consensus-record` | 1fccd296e | 11-24 | It builds signed decision records with public network fingerprints. | half | **kill: parked for the tighten milestone** † | Signed records with a public fingerprint are parked, not dropped; the rebased branch is the later version. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `p40-consensus-record-rebased` | 0a411d5ea | 11-25 | It extends the fingerprint build with salted records and member receipts. | half | **kill: parked for the tighten milestone** † | Parked, not dropped; this is the version to pick up. Its hand-over still owes a final outside read. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `p41-community-safe` | 397516d0b | 11-25 | It builds setup and funding screens for the community's practice fund. | half | **kill: parked for the pilot milestone** † | A community practice fund at set-up is pilot work in both drafts; picked up when the pilot's phases are cut. A final outside read is still owed. | money lead |
| `p41-own-wallet-closures` | 12e092cfb | 11-24 | It saves an earlier p41-community-safe build of fund setup and closed alternative routes. | backup | **kill: parked for the pilot milestone** † | An earlier state of p41-community-safe with no commits of its own. | money lead |
| `p42-fee-wallet` | 5406bac8d | 11-24 | It controls when the fee service runs and tries to check workflow shell commands. | half | **kill: parked for the pilot milestone** † | Main has the separated runtime changes; what is left carries two open HIGH and waits with the pilot's practice-fund work. | money lead |
| `parked/allow-list-cut-1126e` | 46dff8540 | 11-28 | It saves cut-1126e-administrator-list before publication. | backup | **kill** | Main contains the permission change, and the later public cut supersedes this saved copy. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `parked/cut-1128a-three-items` | bfc89cf98 | 11-28 | It saves the same release state as cut-1128a-three-items. | backup | **kill** | It has the same head as cut-1128a-three-items and no separate work. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `pkg/juniper-house` | 54f87560d | 11-11 | It seeds an invented shared house with documents, posts and events. | half | **kill** | The meetup seed replaces this demo for the prototype, and its intended assistant-answer checks were incomplete. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `public-item-community-group` | 8a3783ff4 | 11-24 | It adds a failing test that would hide public items inside community groups. | half | **kill** | The saved ruling explicitly allows those public items and says not to merge this opposite expectation. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `quick/juniper-fixes` | 0b82dda32 | 11-11 | It extends the house demo with safer demo passwords and assistant-answer fixes. | half | **kill** | The meetup seed supersedes this demo build, whose fresh-install and scored-answer checks remain unfinished. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `quick/juniper-house-check` | 1b9b005a9 | 11-11 | It loads the house demo and saves partial assistant and privacy checks. | half | **kill** | The meetup seed supersedes it, and quick/juniper-fixes contains the later version of the same demo work. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `reconcile/main-origin` | 36b77d1dd | 11-07 | It saves an older reconciliation between local and public main. | backup | **kill** | Main contains later versions of its product changes, leaving synchronization history to archive. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `redeploy-turns-on-required-modules-public` | d0bd3370f | 11-26 | It saves the public release that enables newly required modules during redeployment. | backup | **kill** | Main contains the startup changes, and later public cuts supersede this release branch. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `security/php-8.3.36` | e192d3457 | 11-04 | It pins both PHP base images to version 8.3.36. | in main already | **kill** | Git cherry shows the patch is already in main. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `security/tm-58-59` | 89164a7e3 | 11-06 | It records earlier sign-in threat decisions and possible acceptance wording. | notes only | **kill** | Later sign-in releases and the current threat records supersede these candidate notes. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `terms-copy-rule` | 2083547cb | 11-25 | It changes the terms' search wording and updates their date. | unclear | **kill** | Main's later terms-copy-rule-allow change deliberately keeps the existing wording and date. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `updates-routine` | 814a7a751 | 11-15 | It adds an operator script for checking a site after an update. | half | **kill** † | Two HIGH and one MEDIUM are open on the operator script; nothing in the prototype needs it. The useful checks are a todo when updates of live sites matter (after launch). | whoever tidies the hub (a move under archive/, nothing deleted) |
| `voting-site-side-phase-record` | dcab7ed48 | 11-28 | It records module work for a short checking wait and a minimum safety-check time. | notes only | **kill** † | A phase record only; the voting module's work it describes went out on its tests and outside reads. The number 52 is retired. | money lead |
| `send-again-plan` | dd7e77d6c | 11-28 | It plans retrying a payment and covering its network fee. | notes only | **owner** | This is explicitly protected refusal-plan work and stays untouched. | the owner |
| `voted-fund-refusal` | 747e99c4e | 11-28 | It saves the spending-refusal work and later fee-covering plans. | half | **owner** | This is explicitly protected refusal work and stays untouched. | the owner |

## safe_smart_accounts (20 open branches)

| branch | head | last commit | what it is | state | verdict | why | who |
|---|---|---|---|---|---|---|---|
| `late-first-look-reads-the-fund-number` | 94e643c | 11-28 | Checks the public record before declaring a payment unpaid or offering another send. | half | **finish: saved touch, suite, two reads** | This is the given finish decision; the earlier suite passed, but named HIGH findings remain. | money lead |
| `paused-stored-batch-address-touch` | 4fd3295 | 11-26 | Protects stored payment batches when their addresses use different letter cases. | half | **finish: rebase alpha12, suite, two reads** | The saved touch lacks its confirming read and was deliberately excluded from alpha12. | money lead |
| `p44-payment-decision-link` | d8018c3 | 11-28 | Reuses a payment number after cancelling a payment nobody approved. | finished | **fold: Phase 66 Act and follow through** | This unreleased change belongs with the paired decision-payment bookkeeping. | money lead |
| `fund-create` | 68ad7f7 | 11-12 | Adds sponsored fund creation and cancellable wallet steps. | in main already | **kill** | Every patch is already in the hub's main line. | money lead |
| `group-fund-details-follow-the-fund` | 4709904 | 11-26 | Keeps payment details private after a group stops using its fund. | finished | **kill** | Its tree exactly matches alpha10, already included in main. | money lead |
| `members-only-group-funds` | ff090d3 | 11-26 | Joins private-group fund access with an unfinished batch-save guard. | half | **kill** | alpha12 keeps the privacy work; paused-stored-batch-address-touch retains the unfinished guard. | money lead |
| `members-only-group-funds-on-alpha11` | afa7e3f | 11-26 | Isolates the private-group fund-access fix from unfinished batch protection. | finished | **kill** | Its tree exactly matches main's released alpha12. | money lead |
| `p44-2-members-and-approvers` | 8a954e8 | 11-26 | Adds payment-reader checks and protects server-built payment batches. | half | **kill** | alpha10 keeps the reader fix; paused-stored-batch-address-touch carries the later batch protection. | money lead |
| `payment-details-members-only` | d75fcd0 | 11-25 | Restricts payment pages, fields, lists and data answers to permitted readers. | unclear | **kill** | Released alpha10 and alpha12 supersede this privacy implementation. | money lead |
| `payment-details-members-only-page-only` | 4184104 | 11-25 | Protects displayed payment fields before the later data-answer fix. | half | **kill** | payment-details-members-only completed this version, and alpha10 and alpha12 replaced both. | money lead |
| `send-permission-1124` | bf85005 | 11-25 | Applies group send permissions to a fund's approvals and payments. | unclear | **kill** | Released alpha8 and later main releases contain the send-permission work. | money lead |
| `vfr-p39` | bbf43a5 | 11-25 | Adds voted-payment allowances and fee-cover checks. | unclear | **kill** | Main's alpha11 and alpha12 releases contain the later payment rules. | money lead |
| `vfr-p39-attempt-record` | ae894ee | 11-25 | Adds a persistent record that reserves each payment's sending number. | half | **kill** | send-again-plan replaces this older send-record and recovery approach. | money lead |
| `vfr-p39-coverage-switch` | 18f2dba | 11-25 | Makes group payments wait when the community cannot cover their fees. | unclear | **kill** | Released alpha11 replaces this wait-only policy with the checked personal fee-cover offer. | money lead |
| `vfr-p39-offer-returns` | d565e43 | 11-26 | Restores personal fee cover and closes payment-detail answers to outsiders. | unclear | **kill** | Main's alpha11 and alpha12 releases contain the later fee and privacy rules. | money lead |
| `vfr-p39-own-wallet-removal` | 768999e | 11-25 | Allows personal fee cover only after a definite lack of community cover. | unclear | **kill** | Main's alpha11 release contains the later fee-choice rules. | money lead |
| `vfr-p39-payment-page-frame` | 0a0ed72 | 11-26 | Links a group fund's payment page back to its group page. | finished | **kill** | Released alpha11 contains this work, and alpha12 adds the private-group restrictions. | money lead |
| `vfr-p39-send-hold` | eaa6624 | 11-25 | Reserves a payment for one sender and holds unreported wallet sends. | half | **kill** | The recorded ruling replaces this older approach with the smaller send-again-plan. | money lead |
| `wallet-step` | 0355bcd | 11-12 | Makes Cancel win before a wallet's own abort error. | in main already | **kill** | Every patch is already in the hub's main line. | money lead |
| `backup/1124/work-vfr-work` | 2cd821d | 11-20 | Saves work-vfr-work's first direct-payment guard and allowance code. | backup | **owner** | This saved voted-fund-refusal work stays untouched under the given rule. | the owner |

## group_treasury (14 open branches)

| branch | head | last commit | what it is | state | verdict | why | who |
|---|---|---|---|---|---|---|---|
| `p38-nudge-style` | d16dbe8 | 11-24 | Makes the second-approver note and its buttons fit phones. | unclear | **finish: suite, phone check, second read** | One clean style read is recorded; final suite and phone-check evidence is missing. | money lead |
| `p44-payment-decision-link` | fcc0991 | 11-28 | Joins payment privacy, fee choices and the group's payment-page frame. | half | **fold: Phase 66 Act and follow through** | The paired site flow remains unfinished and belongs in the new decision-to-payment journey. | money lead |
| `backup/1124/approver-asset-choice` | c0156bb | 11-20 | Saves approver-asset-choice with practice-dollar choices and deliberately failing tests. | backup | **kill** | p44-payment-decision-link contains the later currency-choice fixes. | money lead |
| `fund-create` | b587c09 | 11-12 | Adds fee-paid group fund creation and cancellable wallet opening. | in main already | **kill** | Every patch is already in the hub's main line. | money lead |
| `p41-community-safe` | 9cdbfc1 | 11-25 | Lets an organizer discard a fund setup proved never sent. | half | **kill: parked for the pilot milestone** † | The fund module's side of the same work; its hand-over records tests and review fixes and leaves a read and verification owed. | money lead |
| `payment-details-members-only` | d3d368f | 11-25 | Limits payment names and addresses to group members and fund approvers. | unclear | **kill** | p44-payment-decision-link includes the released alpha10 privacy work. | money lead |
| `vfr-p39` | f4543eb | 11-24 | Adds group spending allowances, practice currencies and voted-payment refusals. | unclear | **kill** | p44-payment-decision-link carries the later version of this work. | money lead |
| `vfr-p39-attempt-record` | e891834 | 11-25 | Adds fund tests for the accounts module's send record. | unclear | **kill** | send-again-plan replaces the older send-record approach; p44-payment-decision-link retains the payment rules. | money lead |
| `vfr-p39-coverage-switch` | 0d64328 | 11-25 | Stops linking a fund while an approved payment awaits sending. | unclear | **kill** | p44-payment-decision-link includes the later linking and fee-cover rules. | money lead |
| `vfr-p39-offer-returns` | 3c23716 | 11-26 | Restores the offer to cover fees and remembers former group funds. | unclear | **kill** | p44-payment-decision-link contains this work. | money lead |
| `vfr-p39-own-wallet-removal` | 9086ac9 | 11-25 | Updates payment tests for sending with personally covered fees. | unclear | **kill** | p44-payment-decision-link contains the later fee-choice tests. | money lead |
| `vfr-p39-payment-page-frame` | 2417822 | 11-26 | Places a group's payment page inside its group frame. | finished | **kill** | p44-payment-decision-link includes this work and a later heading test. | money lead |
| `published-1.0.x` | 3d00ff9 | 11-25 | Records the alpha10 release of payment-detail privacy. | unclear | **not mine: the laptop lead's record of what is published** † | Left exactly as it is. | money lead |
| `backup/1124/work-vfr-work` | f72b829 | 11-20 | Saves work-vfr-work's first refusal of direct payments from voted funds. | backup | **owner** | This saved voted-fund-refusal work stays untouched under the given rule. | the owner |

## safe_governance (19 open branches)

| branch | head | last commit | what it is | state | verdict | why | who |
|---|---|---|---|---|---|---|---|
| `checking-about-15-minutes` | 28dc4bc | 11-28 | Shows a quiet checking state and enforces a minimum setup safety period. | finished | **land now** | The hand-over records both suites and two reads without HIGH or MEDIUM findings. | money lead |
| `p44-payment-decision-link` | 2516674 | 11-25 | Checks that approved voting batches follow the group's fee-choice rules. | finished | **fold: Phase 66 Act and follow through** | Keep these checks with the paired payment journey; checking-about-15-minutes also carries them. | money lead |
| `22.1-phone-layout` | 703dade | 11-11 | Fits the new-member approval table on phone screens. | unclear | **kill** | The released governance line already contains these patches. | money lead |
| `22.1-plain-words` | 4bf84f3 | 11-11 | Explains voting periods, pass rules and membership changes plainly. | unclear | **kill** | The released governance line already contains these patches. | money lead |
| `fund-create` | 4994aec | 11-12 | Updates held-send notices and the fund-creation test helper. | unclear | **kill** | The released governance setup and helper changes supersede this older branch. | money lead |
| `people-details-members-only` | 39b978b | 11-25 | Restricts voting-page details and actions to current group members. | unclear | **kill** | The published alpha5 tree matches this branch, and checking-about-15-minutes includes it. | money lead |
| `setup-details-members-only` | e122cdc | 11-25 | Limits setup approval details to group members and fund approvers. | unclear | **kill** | The alpha4 release and checking-about-15-minutes contain the later setup rules. | money lead |
| `sg-alpha3` | 4c354f1 | 11-16 | Completes voting setup recovery, route checks and refusal messages. | finished | **kill** | Its tree matches released alpha3, which checking-about-15-minutes includes. | money lead |
| `sg-refusals` | 643d31a | 11-16 | Explains proposal refusals and displays exact voting periods. | unclear | **kill** | Released alpha3 and the later checking-about-15-minutes branch supersede this version. | money lead |
| `vfr-p39` | d6bc43d | 11-24 | Keeps a fund's vote requirement when its account record changes. | unclear | **kill** | checking-about-15-minutes includes this guard and its later tests. | money lead |
| `vfr-p39-attempt-record` | 06f2189 | 11-25 | Updates voted-fund tests for linking a fund with waiting payments. | unclear | **kill** | checking-about-15-minutes contains the later version of these tests. | money lead |
| `vfr-p39-coverage-switch` | 06f2189 | 11-25 | Holds the same voted-fund test state as vfr-p39-attempt-record. | unclear | **kill** | Both names point to the same commit, superseded by checking-about-15-minutes. | money lead |
| `vfr-p39-coverage-switch-alpha5` | 861dc33 | 11-25 | Joins the older fee-cover tests with the alpha5 privacy release. | unclear | **kill** | checking-about-15-minutes contains the later joined work. | money lead |
| `vfr-p39-offer-returns` | 4d2ae9b | 11-26 | Joins voted-payment guards with restored personal fee-cover tests. | finished | **kill** | checking-about-15-minutes contains this work and the newer checking-state fix. | money lead |
| `vfr-p39-own-wallet-removal` | ee7ec2f | 11-25 | Checks that an eligible sender can personally cover an uncovered batch's fee. | unclear | **kill** | checking-about-15-minutes contains the later fee-choice tests. | money lead |
| `wallet-step` | 0d2639e | 11-12 | Adds cancellable wallet signing to proposals, votes and approvals. | unclear | **kill** | The released alpha3 wallet work supersedes this older branch. | money lead |
| `published-1.0.x` | d38f964 | 11-25 | Records the alpha5 release of voting-page privacy and action checks. | unclear | **not mine: the laptop lead's record of what is published** † | Left exactly as it is. | money lead |
| `backup/1124/voted-fund-refusal` | dbff8f1 | 11-16 | Saves voted-fund-refusal's governance setup and recovery state. | backup | **owner** | This is an explicitly protected voted-fund-refusal backup. | the owner |
| `backup/1124/work-vfr-work` | 8b8f462 | 11-20 | Saves work-vfr-work's first voted-fund payment guard. | backup | **owner** | This saved voted-fund-refusal work stays untouched under the given rule. | the owner |

## gas_sponsor (3 open branches)

| branch | head | last commit | what it is | state | verdict | why | who |
|---|---|---|---|---|---|---|---|
| `fund-create` | 31a57b6 | 11-12 | Adds the fee service client for creating a group's first fund. | in main already | **kill** | Every patch is already in the hub's main line. | money lead |
| `p40-consensus-record` | 9a722f3 | 11-24 | Adds fee-paid recording of a decision's public fingerprint. | half | **kill: parked for the tighten milestone** † | The fee module's side of the parked fingerprint work. | money lead |
| `published-1.0.x` | 7667bd0 | 11-25 | Records the published site enrolment and fee-cover answers. | unclear | **not mine: the laptop lead's record of what is published** † | Left exactly as it is. | money lead |

## gas-sponsor-relayer (3 open branches)

| branch | head | last commit | what it is | state | verdict | why | who |
|---|---|---|---|---|---|---|---|
| `p40-consensus-record` | 9c7deae | 11-24 | Adds the service route that records decision fingerprints. | half | **kill: parked for the tighten milestone** † | The fee service's side of the parked fingerprint work. | money lead |
| `spike/25-sx` | f489ccd | 11-07 | Experiments with voting rights recorded by smart contracts over time. | half | **kill** | The log explicitly stops this experiment; the meetup retains the existing voting path. | money lead |
| `watcher-reads-replaced-blocks` | 14f7e1f | 11-26 | Tries to recover questions lost when the network replaces blocks. | half | **kill** | The finalized-block watcher now in main replaces this attempt, which retained HIGH findings. | money lead |

## siwe_login (4 open branches)

| branch | head | last commit | what it is | state | verdict | why | who |
|---|---|---|---|---|---|---|---|
| `beta9-wip-23f29bd` | 23f29bd | 11-06 | Contains unfinished wallet-linking drafts and allowed-network settings. | half | **kill** | Released beta12 and current 1.0.x supersede these explicitly untested drafts. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `fix/waap-cancellable-opening` | bec0663 | 11-11 | Adds a cancellable waiting state while sign-in opens. | in main already | **kill** | Every patch is already in the hub's main line. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `fix/waap-comment-words` | 6e9c9c7 | 11-11 | Cleans test comments alongside the cancellable sign-in fix. | in main already | **kill** | Every patch is already in the hub's main line. | whoever tidies the hub (a move under archive/, nothing deleted) |
| `waap-connector-pre-rebase` | 6e6b6b3 | 11-05 | Saves the sign-in connector before its history was rewritten. | in main already | **kill** | Every patch is already in the hub's main line. | whoever tidies the hub (a move under archive/, nothing deleted) |

## localnodes-onboarding (13 open branches)

| branch | head | last commit | what it is | state | verdict | why | who |
|---|---|---|---|---|---|---|---|
| `demo-link-creekside` | f94d478 | 11-25 | Changes the home page's demo link to the neighbourhood demo. | unclear | **finish: link test, read** | The change is small and wanted, but its log records no completed test or read. | laptop lead (he publishes the sign-up site) |
| `mail-link-own-role` | b83ed4c | 11-16 | Lets the mail-link colour vary while keeping its contrast check. | unclear | **finish: mail test, read** | The inventory finds no final read receipt for this small test correction. | laptop lead (he publishes the sign-up site) |
| `who-its-for` | c6b6a70 | 11-12 | Adds public community examples with keyboard-accessible example tabs. | finished | **fold: Phase 61 Join and welcome** | The recorded read accepts it, but its promises need the meetup and practice-money wording. | laptop lead (he publishes the sign-up site) |
| `feat/22.1-landing-copy-update` | d633128 | 11-06 | Adds an earlier landing page, early-access form and closed-signup rules. | unclear | **kill** | The older inventory identifies this as superseded by onboarding main. | laptop lead (he publishes the sign-up site) |
| `feat/22.1-landing-rewrite` | 3fdb509 | 11-06 | Builds an earlier home page with example sections and claims checks. | unclear | **kill** | The older inventory identifies this as superseded by onboarding main. | laptop lead (he publishes the sign-up site) |
| `fix/landing-honest-claims` | 219ffee | 11-05 | Labels demo sites honestly and removes unsettled pricing. | in main already | **kill** | Every patch is already in the hub's main line. | laptop lead (he publishes the sign-up site) |
| `home-page-v5` | cbf56c4 | 11-11 | Builds the home page's animated examples and plain-language sections. | unclear | **kill** | Onboarding main contains the later home-page implementation. | laptop lead (he publishes the sign-up site) |
| `land/phase-23` | 0b1cf1d | 11-11 | Adds self-serve site signup behind closed switches. | in main already | **kill** | Every patch is already in the hub's main line. | laptop lead (he publishes the sign-up site) |
| `late-yes` | b8cdc4f | 11-11 | Handles a pilot's late payment and safe site removal. | unclear | **kill** | The payment handler, removal script and tests match main; this is older signup history. | laptop lead (he publishes the sign-up site) |
| `pilot-web3` | 5cd9d08 | 11-12 | Records a practice site's fee-service address and setup failures. | in main already | **kill** | Every patch is already in the hub's main line. | laptop lead (he publishes the sign-up site) |
| `plain-words` | d9e446d | 11-11 | Rewrites signup pages and mail to explain costs plainly. | in main already | **kill** | Every patch is already in the hub's main line. | laptop lead (he publishes the sign-up site) |
| `wording/home-fund-b` | e814a0d | 11-20 | Offers an alternative description of how the group fund works. | unclear | **kill** | Onboarding main already uses the chosen home-fund wording. | laptop lead (he publishes the sign-up site) |
| `github-main` | ecc5c8c | 11-25 | Holds the published copy of the neighbourhood demo-link change. | unclear | **not mine: the laptop lead's record of what is published** † | Left exactly as it is; its tree matches demo-link-creekside. | laptop lead (he publishes the sign-up site) |

## Kept worktrees on the desktop (11)

| worktree | branch | verdict | who |
|---|---|---|---|
| the main checkout | `main` | stays | everyone |
| `assistant-button-on-a-phone` | `assistant-button-on-a-phone` | landed at 20:59; the folder can go | whoever tidies |
| `plans-site-manager-jobs` | `build-site-manager-jobs` | finish: queue, existing-site walk, two reads; then the folder can go | its chat (e2a58da8) |
| `stock-check-1128` | `stock-check-1128` | its table landed at 21:00 (65 behaviours answered from a running stock site); the folder and its local site can go once nobody needs the site | whoever tidies |
| `new-milestone-prototype` | `new-milestone-prototype` | the roadmap is in main; the folder can go | whoever tidies |
| `build-decisions-in-every-group` | `build-decisions-in-every-group` | fold (see its row); kept until the lead of that phase has taken the branch and its resume file | the lead who takes that phase |
| `build-events-for-the-pilot` | `events-former-member-sees-what-a-non-member-sees` | fold (see its row); kept until the lead of that phase has taken the branches and the resume file | the lead who takes that phase |
| `p441-setup-leak-run` | `held-steps-follow-the-step` | the money lead works here | money lead |
| `p44-payment-decision-link` | `p44-payment-decision-link` | fold (see its row); the money lead decides when the folder goes | money lead |
| `p45-fee-wallet-routes` | `p45-joined-alpha1` (in main) | its branch is in main; the folder holds the voting worker's notes and local module clones, so the money lead looks before it goes | money lead |
| `voted-fund-refusal` | `send-again-plan` | untouched | the owner |

## Work with no branch

| work | where it is | verdict |
|---|---|---|
| The component sheet (ten real cases in, the eleventh waiting) | `lead-handoff/design-proposal-u-1128/component-sheet/`, resume note `RESUME-NOTE-1128.md` | parked: it is input for whoever draws a new pattern for the owner; no chat is running |
| The voting worker's two runs (fund and voting pass against the published accounts version; "try again" could not be decided on the desktop) | `lead-handoff/chief/reviews/voting-try-again-1128/` | handed to the money lead with the fund and voting work; no chat is running |
| The accounts chat started tonight and stopped the same hour (a834b20e) | `p441-setup-leak-run`; its resume lines are on `held-steps-follow-the-step` | waits for the money lead or the laptop lead; it changed no code |

## Branches that are one piece of work in several places

A site branch and its module branches, or a branch and its saved copies, get the same verdict:

- `held-steps-follow-the-step` (site) with `late-first-look-reads-the-fund-number` (accounts): finish.
- `p44-payment-decision-link` on the site and in the fund, voting and accounts hubs, with the site's `one-door-canvas-additions`: fold.
- `p41-community-safe` (site and fund hub) with `p41-own-wallet-closures`: parked for the pilot.
- The two `p40-consensus-record` branches on the site with the same name in the two fee hubs: parked for tighten.
- `events-former-member-sees-what-a-non-member-sees` with `events-resume-point-1128`, `events-list-after-leaving-test`, `events-list-cache-cleared-when-membership-ends` and `events-who-is-coming-current-members`: fold, together.
- `voted-fund-refusal`, `send-again-plan` and every `backup/1124/` copy of the refusal work in the fund, voting and accounts hubs: the owner's.
- `demo-link-creekside` and `github-main` on the sign-up site's hub: one change, the laptop lead's.
