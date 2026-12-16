---
created: 2026-11-25
area: relayer src/sends/safeCreate.js, fund creation's 'the fee account cannot pay'
source: laptop lead 11-25 (adopting the fee-account check in fund creation stays a todo, not in 45-17)
---
# Fund creation uses the send path's fee-account check

Plan 45-17 adds `src/feeAccount.js` for safe-exec and the voted path's execute (D-35 to D-39). Fund creation (`safeCreate.js`) keeps its own older check, and that check has three gaps:

1. **It reads words.** `INSUFFICIENT_ESTIMATE`, `TRANSPORT_TEXT` and the revert words decide estimate errors from free text. That is the open todo `2026-11-24-relayer-estimate-error-classification.md`.
2. **It has a zero-balance shortcut.** A balance of exactly 0 after any failed estimate answers `payer_empty`, even for a creation call that would revert on its own.
3. **It does not simulate.** No read-only call shows the creation would succeed before it answers `payer_empty`.

**Fix.** Use `costOf`, `readBalance`, `isTransport`, `isRevert`, `simulate` and `afterFailedEstimate` from `feeAccount.js` in `safeCreate.js`. Keep the frozen fund-creation contract's bodies (D-10, D-18). Write the cases as failing tests first. Move M210, M223, M224, M227 and M228 onto the new code, and check that each still turns its test red. This closes `2026-11-24-relayer-estimate-error-classification.md` as well.

**Impact today.** Practice network only. A creation that would revert while the account is empty answers `payer_empty` (retryable) instead of `simulation_failed`. The site retries it until its attempts run out, and nothing is spent.
