---
created: 2026-11-06
title: siwe_login beta9 — lock field_ethereum_address writes in siwe_login itself
area: web3
resolves_phase: 19 (beta9)
files:
  - repos/siwe_login
---

Phase 21-21 Task 4 locks writes to `field_ethereum_address` in safe_smart_accounts. It hides the form element and adds a `hook_entity_field_access()` that refuses edits without `administer users`. That lock exists because Safe deploy claims trust the field as a verified wallet.

siwe_login owns the field, so a site running siwe_login without SSA can still be edited by hand through the user form or REST.

For beta9, move the lock into siwe_login. Only a verified sign-in or `linkVerifiedAddress` writes the field. Add a test, and drop the SSA copy once siwe_login requires beta9.
