---
created: 2026-11-25
title: Show by a run that the voting service refuses a vote from someone who had no vote when it opened
area: safe_governance (voting module)
priority: medium (unverified; from a run with a stand-in)
source: laptop lead, 2026-11-25 (alpha5 round)
---

## Why

The site forwards a signed vote without reading whether the signer had a vote when the vote opened; it relies on the voting service to refuse. The tests use a stand-in that accepts any vote, so that refusal has never been shown.

## What to do

One run against the test voting service (not a stand-in): a vote signed by an address that had no vote when the vote opened is sent the way the site sends it. Record the service's literal answer and what the site then shows the person.

## Limits

- Test service only; no real money, no real vote of a real group.
- Reaching an outside service needs the laptop lead's word on which one and from where before the run.
- If the service accepts the vote: text to the laptop lead before anything else; no fix ordered.
