---
source_url: "https://github.com/zodiaceco/zodiac-modifier-delay/blob/main/contracts/Delay.sol"
title: "Delay.sol \u2014 Zodiac Delay modifier"
ingested: 2026-11-11
sha256: 5f2aef4562cc6dcde79044ba6df0ce7fadaf477104f3079e37fad3abfb05beb3
fetch_note: "First-party source through GitHub connector; owner repo redirected from gnosisguild to zodiaceco. Selective source notes."
---
Read 2026-11-11. Delay.sol restricts setTxNonce to its owner; advancing the nonce invalidates/skips queued transactions. Enabled modules queue transactions. executeNextTx is public, checks cooldown, optional expiration and transaction hash, then executes. No automatic timer sends money and no generic any-member veto exists here. A member veto needs additional scoped authorization; granting arbitrary nonce control can skip other queued payments. Archived operator docs remain a historical source.
