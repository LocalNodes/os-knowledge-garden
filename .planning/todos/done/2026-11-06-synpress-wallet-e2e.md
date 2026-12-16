---
created: 2026-11-06
title: Automated wallet end-to-end tests with Synpress (throwaway test wallet, key only in CI secrets)
area: testing
resolves_phase: 21 or later (Tom to place)
files:
  - repos/safe_smart_accounts
  - repos/siwe_login
  - .github/workflows
closed: 2026-11-11
closed_note: "Done: nightly-wallet-e2e.yml runs the real wallet journey; green on 11-08, 11-09 and 11-11 (one red night on 11-10); see TRIAGE-1111.md row 07."
---

## Idea

Tom, 2026-11-06: he agreed to use Synpress. Today the Safe flows (deploy, propose, sign, execute) and SIWE sign-in are checked by hand in Run 1 and Run 2. Phase 21's automated tests use canned JSON-RPC responses (D-09), so they don't drive a real wallet.

## Shape

- Synpress (Playwright plus a MetaMask test extension) runs a throwaway Sepolia test wallet against a local test site in CI (a `.test` or localhost host, not a shared dev site).
- The wallet's seed lives only as a CI secret. No Claude session generates, holds, sees or uses it.
- Funding the wallet with Sepolia ETH is Tom's step.
- Flows to cover: SIWE sign-in (EOA), Safe deploy (threshold 1), propose, sign, execute, and a balance read after it.
- It runs on demand or nightly, not on every PR, so testnet faucets and RPC limits aren't strained.

## Open questions

- Does Synpress's current release support the wallet versions our flows need (EIP-1193, signTypedData v4)?
- Is a local Sepolia fork (anvil) cheaper and more stable than live Sepolia for most cases? Keep one live smoke.
