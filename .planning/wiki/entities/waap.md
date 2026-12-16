---
title: WaaP by human.tech
created: 2026-11-12
updated: 2026-11-12
type: entity
tags: [platform, onboarding, self-described]
sources: [raw/docs/waap/start-2026-11-12.md, raw/docs/waap/evm-methods-2026-11-12.md, raw/docs/waap/sdk-reference-2026-11-12.md, raw/docs/waap/privacy-2026-11-12.md]
confidence: medium
---

# WaaP by human.tech

Reference shelf read **2026-11-12**. These are publisher descriptions, not an application integration test.

## What the docs establish

The [Quick Start](https://docs.waap.human.tech/for-apps/start) describes a browser sign-in SDK with email, phone and social options, account access and logout. Its DPoP section describes session binding to a browser key. The installation example does not pin an SDK release. ^[raw/docs/waap/start-2026-11-12.md]

The [EVM reference](https://docs.waap.human.tech/for-apps/methods/evm) exposes a provider, accounts and signing/sending methods. It defaults to production, permits staging and retains the older `useStaging` option. Wallet authentication takes a [[reown]] project ID; this is not stated as an email-authentication requirement. Email retrieval is a separate request, so receiving an address cannot be inferred merely from successful login. ^[raw/docs/waap/evm-methods-2026-11-12.md]

The [SDK reference](https://docs.waap.human.tech/sdk-reference), showing September 27, 2026 as its update date, lists account access, message/typed-data signatures, transaction sending and network changes. Interface support does not prove a particular application's complete flow. ^[raw/docs/waap/sdk-reference-2026-11-12.md]

## Cost, data and limits

**Cost — UNVERIFIED:** the selected pages establish no current service price, included usage, numeric quota or production SLA. Network transaction costs are separate from an authentication-service price.

The [human.tech policy](https://human.tech/policy), updated August 28, 2026, describes supplied email and technical metadata, service providers and international processing across several products. **UNVERIFIED:** a WaaP-specific fixed retention period, region, model-training restriction and applicable processor agreement. Product-specific credential/OAuth retention elsewhere in that policy is not a WaaP sign-in retention promise. ^[raw/docs/waap/privacy-2026-11-12.md]

**Other reliance gaps — UNVERIFIED:** ordinary application/domain registration requirements; operational recovery after losing an inbox or device; staging-to-production migration guarantees; availability and rate limits; exact installed-release behavior. Absence from these notes means not established, not unnecessary or unsupported. No keys, registration or account were created.

See [[safe]] for account authorization and [[open-social]] for separately documented site-account administration. This shelf makes no claim about how any particular site joins those systems.

## Stored notes

- [Quick Start](../raw/docs/waap/start-2026-11-12.md)
- [EVM methods](../raw/docs/waap/evm-methods-2026-11-12.md)
- [SDK reference](../raw/docs/waap/sdk-reference-2026-11-12.md)
- [Privacy policy](../raw/docs/waap/privacy-2026-11-12.md)
