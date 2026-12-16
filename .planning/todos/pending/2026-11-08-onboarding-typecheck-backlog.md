---
created: 2026-11-08
title: Onboarding app typecheck backlog (30 errors on the first `npm run typecheck`)
area: onboarding
resolves_phase: null
files:
  - ../localnodes-onboarding/package.json
  - ../localnodes-onboarding/server/api/stripe-webhook.post.ts
  - ../localnodes-onboarding/server/api/create-checkout.post.ts
  - ../localnodes-onboarding/server/api/check-code.post.ts
  - ../localnodes-onboarding/server/api/price.get.ts
  - ../localnodes-onboarding/server/utils/provision-handlers.ts
  - ../localnodes-onboarding/app/components/OnboardingForm.vue
---

## Problem

Plan 23-31 added the `typecheck` script (`nuxi typecheck`, with `vue-tsc` 3.3.13 and `typescript` 5.9.3 pinned exactly). The first run, on lane/phase-23 after 23-31, exits 1 with **30 distinct errors** (51 lines in the output, because `nuxi` checks the app and server projects and some files print twice). They were there before 23-31; 23-15's summary already noted the Upstash wiring ones. They were not fixed in 23-31, by ruling.

Run it with `cd ../localnodes-onboarding && npm run typecheck`. Never bare `npx tsc`.

## Groups

1. **Missing Node types, 12 errors.** `Cannot find module 'node:crypto'`, `Cannot find name 'Buffer'` and `Cannot find name 'process'` in `server/utils/provision-handlers.ts` (5), `provision-manifest.ts` (2), `invites.ts`, `early-access.ts`, `checkout.ts`, `shared/provisioning.ts` and `nuxt.config.ts`. `@types/node` is not installed in the app. Adding it is a new devDependency, so it needs the same package check and orchestrator approval as `vue-tsc`; 23-31 did not add it. This probably clears most of the group below too.
2. **Upstash `Redis` is not assignable to the small interfaces the plain modules inject, 14 lines.** `server/api/stripe-webhook.post.ts` (3: `ClaimRedis`, `SetupRedis`, `RedisLike`), `create-checkout.post.ts` (2), `check-code.post.ts` (2), `price.get.ts` (1, copied from check-code's pattern), `invite/*`, `provision-manifest*`, `early-access.post.ts` and others. The interfaces (`InviteRedis`, `CheckoutRedis`, `PromoRedis`, `ClaimRedis`, `SetupRedis`) differ from the Upstash method signatures (generic return types, `set` options). Fix once with a shared `RedisLike` adapter type, or by loosening each interface's method types.
3. **Other, 4 errors.** `server/utils/redis.ts(41)` (`ProvisioningState` lacks an index signature), `app/components/OnboardingForm.vue(23)` (`url` not on the `$fetch` union of `{ url }` and `{ message }`), `OnboardingForm.vue(48)` (`'submit'` is not a `FormInputEvents`), `server/api/early-access.post.ts(22)` (`$fetch` options type).

## Top files by error count (distinct)

| Errors | File |
|---|---|
| 5 | server/utils/provision-handlers.ts |
| 3 | server/api/stripe-webhook.post.ts |
| 2 | server/utils/provision-manifest.ts |
| 2 | server/api/create-checkout.post.ts |
| 2 | server/api/check-code.post.ts |
| 2 | app/components/OnboardingForm.vue |

## Also seen

`[Vue] Resolve plugin path failed: vue-router/volar/sfc-route-blocks (ERR_PACKAGE_PATH_NOT_EXPORTED)` prints at the start of the run. It is a warning from the installed vue-router and Volar versions, not a type error.

## Done when

`npm run typecheck` exits 0 on the onboarding lane, and a CI or pre-merge step runs it.
