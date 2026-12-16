---
created: 2026-11-08
title: siwe_login exposes its "Connect your wallet" button as a render element
area: siwe_login
source: orchestrator answer to 25-22 question 2 (25-ORCH-INBOX.md)
files:
  - repos/safe_governance/modules/safe_governance_group/src/VoteRegion.php
---

## Problem

siwe_login 1.0.0-beta9 has no render element, theme hook or destination parameter for its connect button. safe_governance's VoteRegion therefore renders `WalletController::page()['connect']`, the Wallet tab's own build. A contract test asserts that the HTML is identical and that siwe-connect.js reloads the page after a connect.

## Fix (non-blocking, a later siwe_login release)

- Expose the connect button as a render element in siwe_login.
- Switch safe_governance to that element.
- Keep the contract test until the switch is made.
