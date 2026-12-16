priority: P1 | cluster: money

# Fund creation: "Try again" can have the community pay to deploy a fund no group uses

Rating: MEDIUM (Codex, second read of the fee rule F57, 11-29, finding 1). One deployment fee per affected setup; money, test networks only.

How it happens: an organizer starts creating a group fund while the fee service is unavailable or at its limit. The pending fund stays linked and the saved setup offers "Try again". The organizer then unlinks it or links another fund. Later an organizer clicks "Try again": `SponsoredFundCreation::retry()` checks the permission and the saved status, then `send()` calls `createFund()` (group_treasury src/Service/SponsoredFundCreation.php about line 533) without asking whether a group still uses that fund.

Fix: before `createFund()`, require that a group still uses the saved fund (accounts `SponsorCoverage::isUsedByAGroup()`, alpha14); refuse with a plain line when it doesn't, stop without sending when it can't be told. Checks of a creation already sent keep working after the unlink. Red test first with the real Unlink form. Fund pre-release after it (requires accounts ^alpha14).

Also from the same read (LOW, unlikely; rare races are todos, owner 11-25): a send and an unlink at the same moment can let one fee through, because the coverage check and the fee-account call are not under one lock with the unlink (accounts SafeTransactionController.php about line 759; voting PaysOnlyForAFundInUseTrait). Fix: the same lock per fund around the final check and the send, taken by the unlink too.
