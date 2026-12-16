---
created: 2026-11-12
title: Consume an email sign-in link even when redemption shares the previous login second
area: sign-in
source: Job 80; t-emaillink-codex.md finding 5
gate: launch
---

## Problem

An email sign-in link can remain usable after redemption if the account's previous sign-in, link issue and redemption all occur in the same integer second. The sign-in timestamp is written back unchanged, so the hash used to validate the link does not change. The existing lock and fresh account load do not consume it in that case; another browser can redeem it again.

Source read on 2026-11-12: `~/orch/t-emaillink-codex.md:28–29`, finding 5, LOW. It cites `html/modules/custom/localnodes_platform/modules/localnodes_web3/src/EmailLink.php:50` and `html/modules/custom/localnodes_platform/modules/localnodes_web3/src/Form/EmailLinkSignInForm.php:119`. The reader reports a successful isolated reuse probe and notes that fast issue/delivery is a prerequisite. That probe was not rerun here.

## Why not now

Recorded by the orchestrator on 2026-11-12 at 10:50 MST: the finding is LOW and requires the previous sign-in, issue and redemption within one second. A stored, single-use token is the launch-grade correction; it is not being built in the present fix round.

## Trigger and fix

Include this when hardening email-link authentication for launch. Store a random single-use token and consume it atomically rather than relying only on the last-login timestamp. The future check must cover same-second redemption from a second browser. No authentication code or tests are changed here.

The founder may reverse this.
