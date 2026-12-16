---
title: Reown and WalletConnect project IDs
created: 2026-11-12
updated: 2026-11-12
type: entity
tags: [platform, onboarding, self-described]
sources: [raw/docs/reown/project-ids-2026-11-12.md]
confidence: medium
---

# Reown and WalletConnect project IDs

Read **2026-11-12**: Reown's living [Relay documentation](https://docs.reown.com/cloud/relay); no release/date specified.

| Question | Documented answer or gap |
|---|---|
| Does what? | Identifies a project to the relay; dashboard supplies the ID. |
| Costs what? | **UNVERIFIED:** price and numeric plan quota. Rate-limit errors are documented. |
| Receives what? | Project ID in relay requests. Connection metadata is a protocol inference; retention, region and message confidentiality are **UNVERIFIED** here. |
| Limits? | Recommended one ID per project; origin/application allowlist. Empty permits all; localhost always allowed; changes can take fifteen minutes. |
| Reliance gap? | An ID alone does not establish an effective allowlist or production service guarantee. |

Related: [[waap]], [[safe]]. No project or account was created.

[Stored reading note](../raw/docs/reown/project-ids-2026-11-12.md).
