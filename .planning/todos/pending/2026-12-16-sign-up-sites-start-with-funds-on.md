---
created: 2026-12-16
title: Sign-up sites start with funds on (practice), following ruling F58
area: provisioning, money (provision-instance.yml)
source: owner's ruling F58 in .planning/RULINGS-REGISTER.md (12-16)
---

The provision workflow's `web3` input defaults to `auto`. Today `auto` means practice for a manual demo run and off for a sign-up run. F58 makes funds and decisions on the planned path for every community. So `auto` should mean practice for sign-up runs too, and the sign-up app should stop offering a funds-off choice, if it has one.

This is a change that moves money (`provision-instance.yml` and its tests in `scripts/ops/tests/`). It gets the other-provider review in AGENTS.md before it is pushed.

Keep the off path's code and tests as they are. Don't remove them, and don't extend or polish them (F58). The open check of whether Coolify honours `FEE_WALLET_SCALE=0` on the real host is dropped from the pilot path. It returns only if a community asks for funds off.

Prerequisite for any sign-up site with funds on to work: the fee service image that can enrol sites (sha256:fc685b0b, relayer 88539d46). It is on hub branch `accounts-alpha14-cut` and ships with accounts 1.0.0-alpha14. Until then, a new site's enrolment answers "older version" (seen on practice2, 12-16).
