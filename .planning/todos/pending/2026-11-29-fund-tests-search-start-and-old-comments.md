priority: P3 | cluster: fund

# Fund tests: a real search start, and comments that still say "Replaced" or "didn't go through"

From the Codex read of fund 42ff989 (Verdict: Ready, two LOW; worktree p441-setup-leak-run `.chief-reviews/fund-42ff989-codex.md`).

1. LOW: `TreasuryPaymentsTest::queueBlockBeforeThePayment()` answers every block with time 0x1, so the tests prove a block was asked but not which start the search used. Fix: consistent heights and times with a first block that is too recent, and assert that eth_getLogs' fromBlock is the checked earlier block.
2. LOW: comments still describe a stored failure as "didn't go through" and a used place as "Replaced", and some carry internal labels: TreasuryPaymentsTest.php:96, :159, :467; GroupTreasuryController.php:789; group_treasury.module:401. Fix: describe "Couldn't confirm", the used place in line and the later re-check; drop the labels.

Rides the next fund release; nothing a person sees.
