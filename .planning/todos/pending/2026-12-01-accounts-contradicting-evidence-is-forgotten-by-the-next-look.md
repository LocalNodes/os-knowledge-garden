priority: P1 | cluster: accounts

# Accounts: contradicting evidence about a send is forgotten by the next look, which can then record it failed and offer it again

Item 1 shown by a run on 2026-12-01 (probe, not kept: ~/executor-runs/fee-release/two-look-probe.txt, on the release branch at 6745927, the same product path as e87ec79): look 1 pending with no records; look 2 (every receipt reverted, number free, the search still finding the payment's run) settles it failed and keeps a proven revert; the send check then answers 200 may_send. Item 2 from reading only, unverified. Release hold for the smaller fee release: it breaks the asked invariant (contradicting evidence gives no authorisation to resend). Codex: MEDIUM (.chief-reviews/fee-release/accounts-codex-second.md item 1), LOW (accounts-codex-first.md item 2, aged drop watch).

1. `ReceiptStatusUpdater::$verifyingFound` (src/Service/ReceiptStatusUpdater.php:318, set and restored at :1940-1946) lives only for one request. A first look that reads the original send reverted, the number used, finds this payment's run and reads that run reverted correctly keeps the payment pending. The next poll, with the same reverted receipt and a "number free" answer, can record failed with a proven revert, and a later send check with another free answer can say the payment may be sent.
2. When a drop watch is already old (50 blocks in the fixture), `recheckExecution()` calls `checkDropped()` after `applyFound()` left the payment pending; a null transaction lookup and a free number then clear the hash and allow a resend.

Harm: another attempt and a fee, not a second payment (the fund's number still lets only one run). Both need the network to give contradicting answers: unlikely on a small pilot.

To close: keep the fact that evidence contradicted (a key-value entry by payment) until coherent evidence settles it, and keep such a payment out of drop recovery. Tests: extend testContradictingAnswersAllowNoResend through a reload, a second look and another send check; add an aged-watch case that proves the second free-number answer was read.

## 2026-12-01: fixed on the private release branch, open until published

safe_smart_accounts hub branch fee-release-accounts: 2a92392 (tests), eb82157 (fix), d12341f (cleanup tests). Contradicting answers are kept per payment (CONTRADICTED_COLLECTION) until answers that agree settle them: a confirmed run, a run that failed, the number used, or a finished search that no longer finds the run. Items 1 and 2 both shown red on the old code (item 2, the old drop watch, by run too). Mutations caught. Codex twice Ready on 6745927..eb82157 (one LOW on cleanup coverage, closed in d12341f, read Ready twice). Close this todo when the release carrying d12341f or later is published.
