---
title: An organiser's own-wallet set-up cannot yet become the checked Community Safe
created: 2026-11-24
area: community fund
gate: launch
---

# An organiser's own-wallet set-up cannot yet become the checked Community Safe

A self-hosted community whose fee wallet is empty needs this to start: until it is built, its community fund can only be created by the community's fee wallet.

## The fact (phase 41 lead, from reading, not from a run)

The site accepts an account as the Community Safe only through `CommunityFund::settle()` (`localnodes_web3`, `src/CommunityFund/CommunityFund.php`), which reads back the owners, the number of approvals needed, modules, guard, fallback handler, and the host and fee-wallet owners. It does so only for the account in the sponsored-creation record, which only the fee-service path writes. An own-wallet set-up through the fund module's create form writes no such record: the fund is never checked or recorded as the Community Safe, never gets the community screens, and still becomes the everyone-group's one linked fund, which blocks the fee-service step.

## Ruling (laptop lead, 2026-11-24, second of the day; the first, to keep the set-up closed for the everyone-group, was withdrawn the same hour)

The owner: it seems we do not want to prevent users from getting things done, or leave them stuck, for example if the community fee wallet is empty. So this is built now, in phase 41, not parked: the same read-back check runs on an own-wallet set-up for the everyone-group; the fund is recorded as the Community Safe when it passes and refused in plain words when it does not. The set-up closure stays on side branch `p41-own-wallet-closures`, unmerged. Both reviewers read the plan before any code, and the build after. This todo closes when that lands on hub main.
