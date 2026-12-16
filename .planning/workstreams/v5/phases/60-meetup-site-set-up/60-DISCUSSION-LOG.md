# Phase 60: Meetup site set-up - Discussion Log

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions are captured in CONTEXT.md — this log preserves the alternatives considered.

**Date:** 2026-11-28
**Phase:** 60-meetup-site-set-up
**Areas discussed:** how recipes are applied, what base and meetup hold, welcome seeding, the practice-fund recipe and the money boundary, pressure features off

The journey lead answered every question from the owner's go file, the rulings register, the stock table, the code and (for the digest default) the laptop lead's rulings of 11-28 on the second roadmap read. No questions were queued for anyone.

---

## How a fresh install applies the recipes

| Option | Description | Selected |
|--------|-------------|----------|
| Entrypoint recipe step in place of `drush en localnodes_platform` | Enabling modules is infrastructure; the config values live in recipe and module files; the module list is read back | ✓ |
| `localnodes_platform_install()` runs the recipes through core's recipe runner | No entrypoint change; module installs nested inside an install | fallback |
| No recipes; keep everything in module config/install | Against the owner's go ("recipes beside the install profile") | |

**Choice:** entrypoint step, with the install hook as the fallback if research finds the step cannot run there.

## What base and meetup hold

| Option | Description | Selected |
|--------|-------------|----------|
| Base installs `localnodes_platform` as it is; meetup switches on stock modules plus the digest default | Keeps every tested default where it is (profile email off, with its test) | ✓ |
| Move platform defaults into recipe config now | Churn; risks losing the profile-email default (P2 todo) | |

**Notes:** per-feature tuning stays with the phases that own it (62 reporting, 63 events). The digest default sits in Phase 60 by the laptop lead's ruling 1.

## Welcome discussion

| Option | Description | Selected |
|--------|-------------|----------|
| Seed one stock topic on every group creation, authored by the creator, once only | Seeded content, not a feature (owner's addition 3); covers demo groups | ✓ |
| Welcome only through a template the manager confirms (house_v1 style) | Misses groups whose manager never confirms; SETUP-02 says "without the organiser adding it" | |
| Stock `social_group_welcome_message` | A private message to new members, not a discussion in the group | |

## Practice-fund recipe

| Option | Description | Selected |
|--------|-------------|----------|
| Thin recipe installing `localnodes_web3`, applied in the existing `WEB3_ENABLED` branch; no money-module diff | Entry gate (money pass) not landed; this crosses no money code | ✓ |
| Fold `wip/demo-practice-seed` in | Untested, unreviewed, adds code inside `localnodes_web3`; waits for the gate | |

## Pressure features off

| Option | Description | Selected |
|--------|-------------|----------|
| Guard test that is shown to fire, plus a stock-site read for ranking or streak blocks | Stock and our code carry none today; the guard keeps it so | ✓ |
| Written check only | Nothing would stop a later module from adding them | |

## Claude's Discretion

- The module that holds the welcome seed; the recipe file layout; the test kinds; the welcome's exact wording within D-10.

## Deferred Ideas

- House, market and neighbourhood recipes and a recipe choice at sign-up; moving platform defaults into recipe config; the practice demo seed; the Open Social 14.0 upgrade.
