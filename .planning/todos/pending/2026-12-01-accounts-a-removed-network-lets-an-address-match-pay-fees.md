priority: P1 | cluster: accounts

# Accounts: a fund record on a removed network matches by address alone and can answer "a group uses this fund"

From reading, 2026-12-01; not run. Codex first read of the voting release branch, MEDIUM (.chief-reviews/fee-release/voting-codex-first.md item 2); money keeps its rating.

`GroupFundSendAccess::fundRecords()` (src/Service/GroupFundSendAccess.php:330-357) matches another record by address alone when either record's network names no registered network. So: the same fund address exists on two networks; an administrator removes the old network from the registry while a group's link to the old record remains; another group unlinks the fund on the live network. The "does a group use this fund" answer then still says yes through the old record, and voting's fee-account steps (setup, name, members, carrying out a vote) are paid for a fund no group uses. Unlikely: a migration case, e.g. moving from a practice network to another.

To close: for paying, match only on a resolved network; an unresolved network gives unknown unless another link proves use. Keep the wider match for access checks. Test: the scenario above answers unknown, and voting asks the fee account nothing.
