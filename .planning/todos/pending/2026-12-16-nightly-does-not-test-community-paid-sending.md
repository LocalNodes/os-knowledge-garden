---
created: 2026-12-16
title: No nightly test covers sending a payment with community-paid fees (the relayer path)
area: tests, money (gas_sponsor, fee service)
source: nightly wallet e2e fix, PR #115 (2026-12-16)
---

Since 11 Nov, turning web3 on also turns on community-paid fees. CI runs no fee service, so the wallet nightly now switches community-paid fees off for its test site. The nightly therefore covers only self-paid sending.

Add coverage for the relayer path. Either run the `gas-sponsor-relayer` service in the nightly with a funded Sepolia test key held as a CI secret (the owner funds the key; practice money only), or run a separate nightly against a live practice-funds demo site. The 16 Dec fresh funds-on site (see the provisioning report) is a candidate target.
