# safe_smart_accounts: lineage from the site's alpha9 to the next release (2026-12-16)

Read on the module hub (`desktop-dev:~/hub/safe_smart_accounts.git`) and on drupal.org (`git ls-remote https://git.drupalcode.org/project/safe_smart_accounts.git`) on 2026-12-16. Review files are in the p441-setup-leak-run worktree's `.chief-reviews/` (desktop `~/orca/workspaces/fresh3-orca/p441-setup-leak-run/`; a copy of the 11-28 ones is under `lead-handoff/chief/archive-1128/`) and in `~/executor-runs/`.

## The line

| Ref | Commit | On drupal.org 1.0.x | What it adds |
|---|---|---|---|
| 1.0.0-alpha9 | 8abfb7c | yes | The site's lock today (hub main composer.lock). |
| 1.0.0-alpha10 | 0654b86 | yes (one squashed commit) | Only a group's members and the fund's approvers read its payments. Database update 9006. |
| 1.0.0-alpha11 | e60463b | yes (one squashed commit) | A group fund's payment is sent by the community's fee account, or the sender covers the fee; a fund that pays by vote refuses direct payments above a small allowance; the payment page sits in the group frame. Decides a group send from the fee service's stored status ("covered" mark). |
| 1.0.0-alpha12 | 2ff1193 | yes, = drupal.org 1.0.x today | A members-only group's fund is hidden from staff and from a maker who left; answers are never kept for another viewer. |
| 1.0.0-alpha13 | e95fff4 | **no: hub-only tag**, = hub 1.0.x | 20 commits on alpha12: a payment is never called unpaid, or offered again, from its stored send or an old reading alone; the fund's number is read now; both send routes refuse when the fund can't be read or the payment's place in line was used; the page says "no money moved" only for a run whose own failure event is on record. Held on 11-28 (three second-pass HIGHs), never published. |
| fee-release-accounts | f21b3a2 | no | 22 commits on alpha13: the community's fee account stops paying for a fund no group uses (a922db0..48836a8); the "ran and failed" record gets a new name so a record from any release before alpha13 proves nothing, and a fund that isn't a group's is never sent by the community (a48b1e0..424b8a1); a receipt whose status is unknown, or answers that contradict, settle nothing (7792011..d12341f); a payment settles only from a receipt in a safe, canonical block, and a lost send stays on record (0f9c0d1..af76ea3); a payment whose send can't be verified stays pending and is sent again from the site only after a proven revert, which is the paid-twice fix (42def47, 967c30b, f21b3a2). |
| fee-cap-margin-on-alpha12 | fd5f14c | no | 3 commits on alpha12: a payment, a settings change and the fund set-up sent from the member's wallet carry maxFeePerGas = 2 x base fee + eth_maxPriorityFeePerGas; no fee fields (the wallet picks, as before) when the network has no base fee, no tip is suggested, a read fails or the reads take over 5 s. js/ and tests/js/ only. |
| **accounts-release-1216** | **3f6ee19** | no (the candidate) | fee-release-accounts plus a normal merge of fee-cap-margin-on-alpha12. The merge was clean (git's own auto-merge of js/transaction-manager.js and js/safe-configuration-manager.js); no hand resolution. |

Side refs, all ancestors of f21b3a2 and kept for the record: fee-release-accounts-verified-6745927, fee-release-accounts-verified-d12341f, fee-release-accounts-reviewed-af76ea3, fee-stops-when-no-group-uses-the-fund (48836a8). From alpha9 to 3f6ee19: one database update (9006, the group-fund mark, shipped in alpha10), one new settings key read only by the settings form (`small_payment_suggested`) and new services; no composer.json, .info.yml or .libraries.yml change. From alpha12 to 3f6ee19: services.yml only. (Corrected 2026-12-16: an earlier line here said the .install had not changed since alpha9.)

## Outside reads covering alpha12..3f6ee19 (the range a release would publish)

| Range | Reads | Last verdict |
|---|---|---|
| 2ff1193..94e643c | Codex: late-first-look first, second pass, r2 first and second, touch confirm, last confirm; fresh second pass over the whole range | three HIGH in the second pass (see the HIGH map) |
| 94e643c..5528b26 | Codex unproven-failure r1 and r2 (r2 briefed on 2ff1193..5528b26, 94e643c..b1dd41f, b1dd41f..5528b26), twice each | one HIGH left (old failure records), five earlier HIGH closed |
| 5528b26..e95fff4 | Codex accounts-pin-e95fff4 (one test line) | Ready |
| e95fff4..48836a8 | Codex fee-unused-fund first and second | the accounts findings closed; MEDIUM left in the fund module |
| 48836a8..424b8a1 | Codex final first and second; fixture a82ed9a..0132929 twice | LOW only (fund module, pre-existing); fixture Ready |
| 424b8a1..d12341f | Codex accounts-tail, accounts, accounts-fix, contradiction, contradiction-tests, twice each | Ready (e87ec79..7792011 was Not ready with MEDIUM and LOW; its fix range 7792011..6745927 Ready twice; contradiction reads one LOW each) |
| d12341f..af76ea3 | Codex safe-head r1 to r3, twice each | Ready |
| 2ff1193..af76ea3 whole | Gemini read A | Not ready: one HIGH (a failed payment still sendable without a proven revert), four MEDIUM/LOW (todo 2026-12-06-fee-release-second-review-medium-and-low-findings) |
| af76ea3..f21b3a2 | Codex number-only r1 to r3 twice each; Gemini r1 to r3 | r3: Codex Ready, Ready; Gemini Ready with three LOW (todo 2026-12-07-accounts-number-only-fix-low-findings) |
| 2ff1193..bcbd5ed..fd5f14c | Codex feecap r1 (three P2, fixed in fd5f14c) and r2 (one P2 open, no P0/P1) | P2 open: the fee quote can age during a slow server check |
| f21b3a2..3f6ee19 (the merge) | Codex review, gpt-6.2-sol, read-only, 2026-12-16 (`~/executor-runs/accounts-release-1216/codex-merge-f21b3a2..3f6ee19.md`) | two P2, no P0/P1: fall back to the wallet's fees when the padded cap is not affordable; treat a zero suggested tip as no suggestion |

The published alpha12 itself had a whole-module Codex read (hub main `.planning/research/MONEY-MODULES-ARCHITECTURE-1128.md`). alpha10 to alpha12 were published under the gate of their day (members-only funds: `.chief-reviews/f54-accounts-*`).

## HIGH map (every HIGH raised on code in the range)

| HIGH | Where raised | How closed |
|---|---|---|
| "No money moved" from an earlier unused-number look | second pass over 2ff1193..94e643c | Fix in alpha13 (5528b26: the line shows only for a run's own failure event); Codex r2 on 2ff1193..5528b26 lists it closed. Todo marked CLOSED. |
| The estimated search start can come after the paying block | same | Fix b1dd41f, tests testFasterNetworkThanItsEntryStillFindsTheRun, testSearchStartAllowsForClockDifference, testUncheckedSearchStartDecidesNothing. Todo marked CLOSED. |
| A provider switch can end the search short | same | The harm (a paid payment called unpaid, offered again) is closed by b1dd41f and 5528b26 (test testRevertedSearchOneBlockShortIsSentOnALaterOpen; the page shows "Couldn't confirm" with no Send, both routes refuse a used number, each open searches again). Neither later whole-range read (Codex 2ff1193..5528b26 twice, Gemini 2ff1193..af76ea3) raises it. The mechanism stays in its todo. |
| Old failure records are still trusted | Codex r2 on 5528b26, twice | Fix a82ed9a (option 2 of the todo: the record has a new name only the new writer uses; test a48b1e0 seeds the old record). Its reads (48836a8..424b8a1) left LOW only. |
| (withheld from the public copy: an open money-safety finding) | Codex fee-unused-fund first | In the voting module, not code in this release. |
| A failed payment is still sendable without a proven revert | Gemini read A | Fix 42def47, 967c30b, f21b3a2 (red first, nine mutants caught); round 3 Ready from Codex twice and Gemini. |
| A payment proposed again can be paid twice (lead's rating) | todo 2026-11-29 | The todo's path (no proof whether the first send went out) is closed by the same fix: testAFailedPaymentWithoutAProvenRevertIsNeverSentAgain over the send check, the community send and a wallet's new hash. (withheld from the public copy: an open money-safety finding) |

Read B's HIGHs are in the fund and voting modules; none is code in this release. (withheld from the public copy: an open money-safety finding)

## Compatibility with the site's other pins

- group_treasury 1.0.0-alpha10 requires accounts ^1.0.0-alpha9, safe_governance 1.0.0-alpha5 ^1.0.0-alpha6, gas_sponsor 1.0.0-alpha1 any: all allow alpha14. Every accounts class, service, route and config name they use (non-test code) exists at 3f6ee19; accounts uses nothing of siwe_login that 1.0.0-beta12 lacks. Accounts calls gas_sponsor through one method (sponsorSafeExecution), the same at alpha9.
- The fund and voting fee-release branches are not needed for this release (withheld from the public copy: an open money-safety finding); their test changes follow the accounts test stand-in.
- **The fee service image must move in the same cut.** From alpha11 on, a group fund's send is decided from the fee service's stored status, which must mark the network covered. The image pinned on hub main (sha256:b9361ab8, relayer 550c0f2) sends no such mark, so every group payment would read "Couldn't check the network fee account right now. Try again." with no Send (11-28 lock-raise check, `lead-handoff/chief/reviews/lock-raise-check-1128/result.md`; the laptop lead made it a hard condition that day). The image to pin is ghcr.io/localnodes/gas-sponsor-relayer@sha256:fc685b0bda9dd1346628ef9a918f0c5d706200ba88abd575b0ac1b95f228683d (revision 88539d46, tree = relayer hub main b181332, public since 11-28); it resolves without a login.
- The safe block: the candidate settles a payment only at or below the network's "safe" block. All four configured endpoints answer `eth_getBlockByNumber("safe")` (2026-12-16: pocket and publicnode for Ethereum Sepolia, sepolia.base.org and publicnode for Base Sepolia).

## Release number

alpha14. alpha13 exists as a hub-only annotated tag on e95fff4, a different commit from the candidate; reusing the name would mean moving a tag, and publishing it as is would publish a version that was held. The held voting branch already asks for ^1.0.0-alpha14. drupal.org skips 13.

## The fee service image the cut pins (fc685b0b)

- Code moved: relayer hub 834f82d (the tree of 550c0f2, the image pinned until now; 550c0f2 itself is the public repo's squashed commit) to b181332 (the tree of public 88539d46, image fc685b0b). On hub main: the merge a603033 (p45-fee-wallet-routes: site enrolment, the covered mark, a definite answer when the fee account is empty) and 47126d0..b181332 (questions read from final blocks and compared whole, the first scan after a move).
- Outside reads, from the records (`lead-handoff/chief/CHIEF-HANDOVER-1128.md`, the a603033 message): a603033, Codex build read, two confirms and a fresh second pass, 0 HIGH; Gemini read up to dcd6a17, 0 HIGH. The three fixes 8dd47f3/9dc141d, Codex twice per round, one HIGH fixed in 95adb3e; on 95adb3e Codex "0 HIGH, 1 MEDIUM, 0 LOW" and "0 HIGH, 0 MEDIUM, 2 LOW"; on 7e1a953 (gate of b181332) "0 HIGH, 0 MEDIUM, 2 LOW" and "0 HIGH, 0 MEDIUM, 1 LOW"; mutations 289 of 289 caught. Gemini owed on dcd6a17..3399cb9, 95adb3e and 7e1a953 (todo). Published 11-28 by the laptop lead.
- The real move (11-28, `lead-handoff/chief/msgs-1128/fee-move-result.md`): a volume written by the 550c0f2 image, then fc685b0b on it: health ok, 9 tables to 12, every old row kept, a second start changes nothing.
- Routes: b181332 answers every route of 834f82d plus `GET /creations/:groupUuid` and `POST /send/safe-create`; gas_sponsor 1.0.0-alpha1 (11-25, "The site's enrolment with its fee service") was built for this service and calls nothing else. The only new setting (`SPONSOR_RELAYER_FUND_CREATION_CONFIG`) has a default in the image.
- When: the 11-28 07:58 line put the pin "with the cut that carries the voting module's tag"; the 10:19 finding the same day made it a hard condition that the pin goes with the accounts version that reads the covered mark. This cut follows the later one; voting stays on alpha5.
- (withheld from the public copy: an open money-safety finding)

## Tests on the candidate (desktop-dev, 2026-12-16; logs in `~/executor-runs/accounts-release-1216/`)

- safe_smart_accounts at 3f6ee19: PHPUnit OK (1295 tests, 26283 assertions); JS 105 of 105. Every "exit 1" after OK in these runs is the deprecation notice report.
- gas_sponsor 1.0.0-alpha1 with it: OK (324 tests). safe_governance 1.0.0-alpha5: OK (820 tests). group_treasury 1.0.0-alpha10: 10 failures, all expectations; with its fee-release branch's tests on alpha10's source, 1 failure, a test of that branch's not-shipped rule. No fund or voting bump.
- localnodes_web3 (243 tests; OK on alpha9): 12 failed on the candidate before the cut's test changes (the 11-28 lock-raise check found six of them on alpha12; the others need the safe-block stand-in); OK (243 tests) after them. The changes: FeeStatusOnCronTest's fund is a group's fund and its status carries the covered mark; an uncovered fund's page expects "Cover the fee yourself" and its sentence (the release's wording; an expectation change, not only a fixture). PublicVotesTest: the fee service lists the group's fund, cron's stored status is in place, and the accounts safe-block stand-in is put back after the module rebuild.
- Other site tests that use the money modules (5 classes, 28 tests): OK. The whole `html/modules/custom` run on the cut (sidecar mode, the web-only group left out): 3435 tests, 90519 assertions, 17 errors, all the same boot-time exception ("Private sign-in salt is missing ...") in three Functional classes that lack the web-only group (localnodes_consensus RosterWordsTest, localnodes_messages MessagePrivacyTest, social_ai_indexing OverviewNoticeTest); no failure, no money module among them (test environment; todo). `npm test`: 14 files pass; `tests/web3` skips without `repos/`, and with `repos/` pointing at the module it is stale against alpha9 as well (todo).
- Codex read of the cut's test and pin changes (132df97): one P1, "update the accounts lock with the release-dependent tests"; the lock moves in the same hub commit.

## The walk (local throwaway sites, desktop-dev; images: the cut's own build with 3f6ee19's tree laid over the accounts module, the same 305 files)

- Fresh leg (`tests/walk/local.sh` on the cut): PASS; 0 server errors, 0 not as expected.
- Existing-site leg (`tests/walk/existing.sh` hub main 0b6c075 to the cut, pages: the Fund tab as member and organizer, desktop and phone): PASS; no required module off before or after; administrator role unchanged; update 9006 marked 0 funds (the neighbours demo has none). This leg recreates only the site container, so the fee service move is in the next leg.
- Moved site with funds: installed on hub main (accounts alpha9, fee image 550c0f2), seeded with the walk's five group funds and two payments, walked (PASS), then started on the cut's compose with every container on the same volumes. Read back: update 9006 "5 group fund records are marked", every fund's mark '1'; no update pending; no required module off; the fee service on fc685b0b (revision 88539d46), health ok, its tables 12 (creation_attempts, creations, site_binding new; pending receipt_status and questions' three new columns), no error line, no "finalized block unknown". The start's "missing modules" error names only the walk's six test fixture modules, before their settings file was copied back (the existing-site leg's start log has none). The walk on the moved site: PASS.
- Payment page, organizer, after one cron run (the fee status comes from the walk's fixture fee service, not from fc685b0b, whose keyless answer lists no network): fund not listed, "Cover the fee yourself" with "The community's fee account doesn't cover this payment. ..."; fund listed, "Send payment" with "The community covers the network fee for this step.". The same on the fresh site. Before any cron run both the cut and hub main show "Couldn't check the network fee account right now. Try again." (the fresh walk's own read). A member sees no send control.
- The walk's send detector looked only for "send" in a control's name; the cut widens it to "Cover the fee yourself" (rerun on the moved site: "SEND BUTTON SHOWN: \"Cover the fee yourself\"").
- Seen, not fixed: the payment page title runs under the tab strip when long (todo). Not shown locally (owed to the first keyed practice site, todo): the covered mark over HTTP from a keyed service, one covered send, the log read for "finalized block unknown".

## Release status: published 2026-12-16 (prepared 07:05, pushed later that day)

At 07:05 the release was prepared and not published; the three lines below are that record. Later on 2026-12-16 it was published:

- drupal.org: 1.0.x and the tag 1.0.0-alpha14 (annotated, 5eef6b1) both point at d859c7008084c31631ad8b506653cf2c37916020 (`git ls-remote`, about 16:00 -07:00); the release page and `safe_smart_accounts-1.0.0-alpha14.zip` answer 200; packages.drupal.org lists 1.0.0-alpha14 from 16:04 -07:00 (dist shasum f81f4eba8b38521c4619fde0599e95ea2b51ae31).
- The accounts hub: tag 1.0.0-alpha14 on d859c70, which is in hub 1.0.x; d859c70's tree is 3f6ee19's (9ffb173).
- The site: branch `land/accounts-alpha14` (from hub main fd747afd7) carries the lock move (only drupal/safe_smart_accounts, 1.0.0-alpha9 to 1.0.0-alpha14; drupal.org's composer repository gives the tag name, not the commit, as the source reference) in the same commit as the cut's pin and test changes. A `composer install` from that lock installs a module whose files equal d859c70's except drupal.org's packaging lines (version, project, datestamp) in 11 .info.yml files and an added LICENSE.txt (`~/executor-runs/accounts-release-1216/installed-vs-d859c70-land.txt`). The paid-twice todo's move to done is left out: main moved that todo to the private repository (af12e5736).

The record at 07:05:

- Prepared: the release commit d859c7008084c31631ad8b506653cf2c37916020 (one commit on drupal.org's 1.0.x 2ff1193, tree equal to 3f6ee19, Tommy Cox as author and committer; on the accounts hub as branch `release-1.0.0-alpha14`) and the annotated tag 1.0.0-alpha14 on it, made in the laptop clone `repos/safe_smart_accounts` only.
- Not published: `git push origin d859c7008084c31631ad8b506653cf2c37916020:refs/heads/1.0.x` from that clone was refused by drupal.org, "git@git.drupal.org: Permission denied (publickey)": the laptop's ssh agent held no key. drupal.org 1.0.x is still 2ff1193 and has no alpha14 tag. No other route was tried.
- Held until that push: the tag push, the hub tag and the merge of the release into hub 1.0.x, the release page, the lock move to alpha14, and the cut (hub branch `accounts-alpha14-cut`: the fee image pin, the two test changes, the walk detector, the pages file, the todos and the done moves). The cut's tests expect alpha14, so it lands on main with the lock in one commit.

## The landing (2026-12-16, branch `land/accounts-alpha14` on the site hub)

- Commits: 489874774 (the lock move with the cut's pin and test changes from 132df97) and e753c65df (the cut's walk detector, pages file and todos from 74e5250, and the release status above), on hub main fd747afd7.
- Tests on that tree, `composer install` from the lock, safe_smart_accounts 1.0.0-alpha14 installed (desktop-dev, sidecar mode, logs in `~/executor-runs/accounts-release-1216/`): localnodes_web3 OK (243 tests, 7272 assertions; `web3-full-land.txt`); FeeStatusOnCronTest and PublicVotesTest OK (52 tests, 3714 assertions; `web3-two-classes-land.txt`); the five other site classes that use the money modules (localnodes_consensus FreshInstallTest and NoPaymentBridgeTest, localnodes_quick_poll QuickPollWordsStayInThePollTest, localnodes_platform SiteRolesOutsideMembersOnlyGroupTest and RecipeFilesTest) OK (28 tests, 1322 assertions; `custom-money-touching-land.txt`); `scripts/ci/check-web3-gates.sh` clean and `scripts/ops/tests/compose-env.test.sh` 158 passed (`shell-checks-land.txt`). "exit 1" after OK is the deprecation report.
- Cross-provider confirm read: Codex, model gpt-6.2-sol, provider OpenAI (codex-cli 0.172.0, reasoning effort high, read-only sandbox), commits fd747afd7..e753c65df. Verdict MERGE: its P1 on 132df97 ("update the accounts lock with the release-dependent tests") FIXED; P0 0, P1 0, P2 2, P3 1, all in pending/2026-12-16-accounts-alpha14-land-review-findings.md. Output: `~/executor-runs/accounts-release-1216/codex-land-confirm.md` (prompt and log beside it).
