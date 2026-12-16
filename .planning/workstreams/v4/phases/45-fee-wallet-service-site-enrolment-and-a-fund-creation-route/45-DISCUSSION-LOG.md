# Phase 45: Fee wallet service: site enrolment and a fund-creation route - Discussion Log (Assumptions Mode)

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions captured in CONTEXT.md — this log preserves the analysis.

**Date:** 2026-11-24
**Phase:** 45-fee-wallet-service-site-enrolment-and-a-fund-creation-route
**Mode:** assumptions, `--auto` (the lead answered; no owner question)
**Areas analyzed:** relayer enrolment and the operator switch; Drupal client seam and phase 41's stand-ins; who enrols and when; route gaps, rehearsal, live run, threat rows

## Assumptions Presented

| Assumption | Confidence | Evidence |
|---|---|---|
| Bearer-authenticated enrolment route outside `/send/`, first claim permanent, stored in sqlite | Likely | `server.js:147,416`, `creations.js:3-5,68-78`, `SelfHostedRelayer.php:579-605`, `docker-compose.yaml:194-209` |
| Per-group enrolment through the bearer adds no bound | Confident | `safeCreate.js:109,215-236`; 1111 plan KTD2 `:93` |
| Switch creation on by the shipped policy (enabled, self-binding) plus a testnet guard | Likely | `networks.json`; `creations.js:29`; M153; README `:463-466` |
| A binding outlives a reinstall that keeps the volume | Confident | `docker-compose.yaml:209`; `SponsoredFundCreation.php:684-688` |
| Client method on a new interface; `GasSponsorInterface` unchanged | Confident | five implementers listed in CONTEXT D-09 |
| Contract fixture stays byte-identical; enrolment in its own fixture | Confident | blob `b98a3089` in four repos |
| Phase 41 depends only on createFund/fundCreation/status and retryable refusals | Confident | `safeCreate.js:182-184`, `SponsoredFundCreation.php:546-551` |
| Enrol from drush on every start (non-fatal), cron catch-up, just-in-time | Likely | `entrypoint.sh:451,638`; `localnodes_web3.module:340` |
| Nothing on main calls createFund; rehearsal needs a driver | Confident | `localnodes_web3.install:161-167`; 41-RESEARCH:66 |
| Route needs no new money logic beyond grammar, GET /creations binding, route table | Likely | `MUTATIONS.md:79`; `server.js:216-222` |
| Rehearsal can prove an empty payer is retryable | Unclear | `safe-create.test.js:526`; `safeCreate.js:253`; `SponsoredFundCreation.php:553-557` |
| Live run stops at the first owner item (publish, digest, push, funding) | Confident | `image.yml`, `governance-judge.yml:93-104`, `composer.lock:4777` |
| Threat ids TM-280..289 free; highest used TM-279 | Confident | grep across lanes |

## Corrections Made

- **Slot key** (from the chief's architecture note 11-24, not the analyzer): one slot per (site, group) → per (site, group, network); never re-predict an address after claim. CONTEXT D-02, D-03.
- **Per-group enrolment** (lead's own recommendation in 45-LEAD-NOTES) → dropped in favour of site binding only (analyzer alternative 2), because a site-driven group list bounds nothing. CONTEXT D-06.
- **Just-in-time enrolment before `start()`** → not built: it would sit in phase 41's step or contrib group_treasury; cron every minute covers it. CONTEXT D-11.

## Auto-Resolved

- Empty payer (Unclear): chose "prove it on the anvil fork with a zero balance and map an insufficient-funds estimate to `payer_empty`" (both analyzer alternatives together). CONTEXT D-04.
- Enrolment binding: chose "same UUID idempotent, any other `site_mismatch`, no unbind" (recommended). D-05.
- Operator switch: chose the shipped self-binding default plus testnet guard (recommended), recorded as an assumption for the owner. D-07.
- Who enrols: entrypoint drush step (non-fatal) plus cron (recommended, minus just-in-time). D-11.

## External Research

Not run as a separate step. The empty-payer estimate question is answered by experiment on the fork (D-04). Coolify and `COMPOSE_PROFILES` belong to phase 42.
