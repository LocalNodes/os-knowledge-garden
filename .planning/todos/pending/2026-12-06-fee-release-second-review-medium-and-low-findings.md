priority: P2 | cluster: money
created: 2026-12-06
title: Fee-release candidates, second independent review: the MEDIUM and LOW findings not already recorded
area: accounts af76ea369edc4ddcabac9e8e8e6d203d2b3e5362, fund 0e91dabe98ad8eb87910c3f83d673697ecde09b5, voting 5a383097e38e86f8bef5a3313226a6cc5f72b2ab (private branches)
source: Gemini reads A (accounts 2ff1193..af76ea3) and B (fund 3d00ff9..0e91dab, voting d38f964..5a38309), .chief-reviews/fee-release/gemini-fee-release-A.md and -B.md in the p441-setup-leak-run checkout. From reading only, unverified: no run.

The HIGH findings of both reads are not moved here; they were returned for decision on 2026-12-06. Findings already recorded elsewhere are left out: the held vote matched to another vote's send, the relink voting-record miss, and the member-change batch wording.

Accounts (read A):
- MEDIUM: a sponsored send refused with PLACE_USED or NONCE_BUSY (409) shows "waiting for confirmation" in transaction-manager.js (about lines 380-394 and 710-721). Fix: show the refusal's own sentence.
- MEDIUM, unlikely: settleReplaced() deletes the held record on a latest-number read (ReceiptStatusUpdater about 1804-1866), so a held payment can read ready again after a replaced block. Fix: keep the hold until the number is used at the safe block.
- MEDIUM: findExecution() never widens the stored search end when it resumes (ReceiptStatusUpdater about 2056). Fix: if ($to > $scan['to']) { $scan['to'] = $to; }.
- LOW, unlikely: applyExecution() answers PENDING where UNVERIFIED is meant (about 1357, 1379, 1390), and checkDropped() is given a stale hash.

Fund and voting (read B):
- MEDIUM: holds are split between two places. A governance setup or member batch held by a cron send is shown "Ready to send" on the fund's payment page, and a batch held from the payment page can be sent again by cron (MembershipRunner about 274-324, SetupRunner about 344-412). The fund's number bounds the harm to a fee. Fix: write the accounts hold too, and treat sendOutcomeOpen() as held in both runners.
- LOW, unlikely: a self-sent setup checked while the fund is unlinked skips registerGroup(); naming is then refused for good (SetupRunner about 368-398).
- LOW, unlikely: unlinking an unsent fund setup leaves the group at "This group no longer uses this fund" with no way to start again (SponsoredFundCreation about 477-512).
- LOW: group_treasury composer.json still allows safe_smart_accounts ^1.0.0-alpha9; it needs the accounts release that holds the safe-block rule.

Each one gets a red test before its fix.
