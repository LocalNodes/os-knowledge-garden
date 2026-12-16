---
title: Safe reference shelf
created: 2026-11-12
updated: 2026-11-12
type: entity
tags: [dao, governance, platform, self-described]
sources: [raw/docs/safe/smart-account-overview-2026-11-12.md, raw/docs/safe/supported-networks-2026-11-12.md, raw/docs/safe/transaction-service-2026-11-12.md]
confidence: medium
---

# Safe reference shelf

Publisher docs read **2026-11-12**. These are living references, not a pinned release assessment.

## Account, modules and guards

Safe's [overview](https://docs.safe.global/advanced/smart-account-overview) describes an account controlled by an owner threshold. Enabled modules add execution paths; a threshold is therefore not a complete description of every permitted action. Guards check transactions and can themselves obstruct access. The overview is not proof that every release applies every guard to every module path. ^[raw/docs/safe/smart-account-overview-2026-11-12.md]

**Cost:** that overview treats sponsorship as another party paying transaction costs, not their disappearance. **UNVERIFIED:** actual creation/execution cost and who funds it for any deployment; no service price was established. ^[raw/docs/safe/smart-account-overview-2026-11-12.md]

## Networks and service boundaries

The [network matrix](https://docs.safe.global/advanced/smart-account-supported-networks) distinguishes contract versions from SDK, Wallet, Transaction Service and module support. Contract availability alone cannot establish availability of all those services. **UNVERIFIED:** a chosen network/version/service combination and its availability guarantee. ^[raw/docs/safe/supported-networks-2026-11-12.md]

The [Transaction Service overview](https://docs.safe.global/core-api/transaction-service-overview) describes REST coordination for transactions and off-chain confirmations. **Data:** proposals, signatures and account identifiers reach the chosen service; execution records also enter the public account system. **UNVERIFIED:** hosted API price/quota, operator, request-log retention and storage region. A service listing is not a custody or privacy guarantee. ^[raw/docs/safe/transaction-service-2026-11-12.md]

See [[zodiac-standard]] for the separately archived module standard and [[snapshot]] for a documented vote-to-execution connection. Neither relationship grants an account permission by itself.

## Stored notes

- [Account, modules, guards](../raw/docs/safe/smart-account-overview-2026-11-12.md)
- [Network matrix](../raw/docs/safe/supported-networks-2026-11-12.md)
- [Transaction Service](../raw/docs/safe/transaction-service-2026-11-12.md)
