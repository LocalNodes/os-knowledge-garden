---
title: Emergency Multisig Governance
created: 2026-07-26
updated: 2026-09-12
type: concept
tags: [governance, commons, product-implication]
sources: [raw/transcripts/2026-07-15-experiment-with-expert-weighted-and-tunable-quadratic-funding.md]
confidence: medium
---

# Emergency Multisig Governance

## Definition

Emergency multisig governance delegates crisis powers to a small set of signers so they can coordinate faster than a broad token vote or community process. The source describes responses to a cross-chain exploit involving KelpDAO assets, LayerZero infrastructure, and Arbitrum as an example of security councils and multisigs coordinating to freeze or mitigate losses.

## Governance tension

Rapid intervention may protect a shared system, but privileged keys and informal coordination can weaken credible neutrality and permissionless access. The central design problem is not simply decentralization versus centralization; it is how emergency authority is bounded, observable, reversible, and accountable.

[[dao-security-fund|The DAO Security Fund]] uses a seven-member multisig for high-level spending decisions, while [[expert-weighted-quadratic-funding]] distributes some allocation influence more broadly. This separation of functions resembles [[polycentric-governance]]: different centers hold distinct authority and can potentially check one another.

## Possible product implications (inferred by the wiki — NOT a LocalNodes decision)

- Define emergency powers, triggers, scope, and expiry before a crisis.
- Require threshold approvals and record signer rationales.
- Separate temporary containment from permanent adjudication.
- Provide post-incident review, appeal, and signer-removal processes.
- Make relationships among councils, treasuries, groups, and federations legible.

## Open questions

- Which incidents justify intervention, and who determines that threshold?
- How can emergency actions remain effective without normalizing permanent privileged control?
- What legal and technical liabilities attach to signers who intervene or decline to act?
- Can nested councils preserve local autonomy while coordinating cross-system incidents?
