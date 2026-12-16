---
created: 2026-11-25
area: gas_sponsor SponsorStatusCoversSafeTest; relayer test/unit/status-covered.test.js
source: Gemini's reads of 11-25 since the earlier reads (php LOW 2, relayer code LOW 4); the laptop lead's bounded round made the LOWs todos unless fixed in a line already being changed
---
# Test and code gaps from Gemini's reads of 11-25 and its round confirm

1. **A test that cannot fail.** `SponsorStatusCoversSafeTest::testAddressWithTrailingNewlineIsNeverCovered()` stays green if `SponsorStatus::ADDRESS` goes back from `\z` to `$`. The stored group has no newline, so the comparison fails either way. Only `testGroupStoredWithTrailingNewlineIsNeverCovered()` and the `malformedEntries()` case guard `\z`.
   **Fix.** Repurpose the test: `fromRelayer()` refuses a body whose `address` ends in a newline. That has no direct test today.
2. **The shared coverage contract has no hash pin.** `test/unit/status-covered.test.js` does not assert the SHA-256 of `test/fixtures/status-coverage-contract.json`, unlike `site-enrolment-contract.test.js`. A one-sided edit of the shared bytes would not fail either suite.
   **Fix.** Pin the hash in both repos' tests, as the enrolment contract does. The bytes changed in the round of 11-25 (relayer 8711659, gas_sponsor 0aa223b), so pin the hash of the bytes at that state.
3. **An empty wallet loses payer_empty on some node wordings** (Gemini's round confirm, LOW 1). In `src/sends/safeCreate.js` the first-estimate check `if (!callFailed(e)) return feeEstimateFailed();` (:331) runs before `readBalance()`. A zero-balance fee account whose estimate fails with words matching neither `INSUFFICIENT_ESTIMATE` nor a revert (reth/anvil `lack of funds (0) for max fee`, Besu `Upfront cost exceeds account balance`, an opaque error) answers a retryable 502 `fee_estimate_failed` instead of 502 `payer_empty`. Nothing is sent or held, but the empty-wallet signal is lost. The comment at :325 still describes the old order.
   **Fix.** Either add `lack of funds|upfront cost exceeds account balance` to `INSUFFICIENT_ESTIMATE`, or return early only on a transport failure and check `empty === 0n` before the non-revert fallback; update the :325 comment. Not done in 45-17, which must leave `safeCreate.js` unchanged. The fund-creation todo `2026-11-25-fund-creation-fee-account-check.md` (adopting `feeAccount.js` there) may settle it.
4. **A sub-assertion that cannot fail** (Gemini's round confirm, LOW 2). In `test/unit/site-binding.test.js:216`, `GET /status` `createdFunds` is `[]` for the other site too, because its seeded slot is `not_sent` with no confirmed row. The test still catches M258 through `GET /site` and `GET /creations`.
   **Fix.** Seed a confirmed creation slot for the other site (a mined `success` row), and assert `createdFunds: []` under the unreadable policy and that site's fund under the valid disabled one.

Gemini's round confirm LOW 3 (the README "Only a call that reverts by itself" sentence) is fixed in relayer b1b4d4f, in 45-17's README commit.

Fixed in that round, not here:
- php LOW 3: the misnamed older-body test was renamed and documented.
- relayer LOW 3: the unbounded cause walk now goes through the bounded `causeNames()`, via `callFailed()`.
- docs LOWs 4 to 7: M173, M177 and M179 rule wordings, and the README `createdFunds` sentence.
php LOW 4 is the existing todo `2026-11-24-status-createdfunds-json-object-accepted.md`.
