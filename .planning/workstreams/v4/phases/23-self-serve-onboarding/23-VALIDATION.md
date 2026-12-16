---
phase: "23"
slug: "self-serve-onboarding"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
# audit-milestone §5.5 distinguishes NOT-VALIDATED (draft) from PARTIAL (validated + nyquist_compliant: false) (#2117)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-06"
---

# Phase 23 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution.
> Source: `23-RESEARCH.md` §"Validation Architecture". Task IDs filled in 2026-11-07 after plan check round 2 passed (`NN-Tk` = plan 23-NN, task k).

---

## Test Infrastructure

Phase 23 spans two repos, so it has four test set-ups.

| Property | Onboarding (Nuxt, `../localnodes-onboarding`) | fresh3 ops contract tests | fresh3 Drupal | fresh3 browser |
|----------|-----------------------------------------------|---------------------------|---------------|----------------|
| **Framework** | Vitest 3.2.4, `environment: 'node'` | bash scripts with stubs (`fake-curl.py`, drush stubs) | PHPUnit Kernel | Playwright 1.63 + @axe-core/playwright 4.13 |
| **Config file** | `vitest.config.ts` | none | `scripts/run-phpunit.sh` | `tests/a11y/playwright.config.ts` |
| **Quick run command** | `npx vitest run tests/unit/<file>.test.ts` | `bash scripts/ops/tests/<name>.test.sh` | `bash scripts/run-phpunit.sh --filter <Class> html/modules/custom/<module>` | `npx playwright test -c tests/a11y/playwright.config.ts <spec>` |
| **Full suite command** | `npm test` | every `scripts/ops/tests/*.test.sh` | `bash scripts/run-phpunit.sh --group phase23 html/modules/custom` | `npm run test:a11y` |
| **Needs Docker** | no | no | yes (DDEV lane the orchestrator assigns) | yes for Drupal pages; no for the Nuxt dev server |
| **Estimated runtime** | ~20 s | ~10 s | ~120 s | ~90 s |

Note: `scripts/ops/tests/*.test.sh` exists on the product repo (`LocalNodes/os-knowledge-garden` main c76934f), not yet on this fresh3 checkout. See the base-commit precondition in the plans.

---

## Sampling Rate

- **After every task commit:** run the one Vitest file or contract test the task touches (under 30 seconds, no Docker).
- **After every plan wave:** `npm test` in the onboarding repo, every `scripts/ops/tests/*.test.sh`, and `scripts/run-phpunit.sh --group phase23` on the assigned lane.
- **Before `/gsd-verify-work`:** all of the above green, `npm run test:a11y` green for the new specs, then the test-mode dry run and the manual checks.
- **Max feedback latency:** 30 seconds for the per-task checks.

---

## Per-Task Verification Map

Requirement-level map from research. Each row names the plan tasks whose `<automated>` check runs it.

| Req / SC | Task IDs | Behaviour | Type | Command | File Exists | Status |
|----------|----------|-----------|------|---------|-------------|--------|
| D-04 / ONB-01 | 23-02-T1, 23-07-T1, 23-24-T1 | Uninvited direct POST to create-checkout → 404 while closed | unit (h3) | `npx vitest run tests/unit/launch-gate.test.ts` | ✅ keep passing | ⬜ pending |
| D-04 | 23-02-T1, 23-24-T1 | Invited session passes gated routes; forged, expired or reused token refused | unit | `npx vitest run tests/unit/invites.test.ts` | ❌ W0 | ⬜ pending |
| D-03 / D-04 | 23-07-T1, 23-15-T1 | Closed flag + invited metadata + passing re-check → provisions; failing re-check → no action | unit (real Stripe signing) | `npx vitest run tests/unit/stripe-webhook-invited.test.ts` | ❌ W0 | ⬜ pending |
| D-04 | 23-02-T1, 23-07-T1 | Closed, uninvited event → 200, no action | unit | `npx vitest run tests/unit/stripe-webhook-closed.test.ts` | ✅ | ⬜ pending |
| D-02 | 23-07-T1, 23-15-T1, 23-17-T1, 23-18-T1 | Checkout uses the invited email, ignores a body email | unit | `npx vitest run tests/unit/checkout.test.ts` | ❌ W0 | ⬜ pending |
| ONB-04 / SC5 | 23-15-T1 | Exhausted, expired, held or unbound code rejected before checkout; never dispatched | unit | `npx vitest run tests/unit/promo.test.ts` | ❌ W0 | ⬜ pending |
| ONB-01 / SC1 | 23-11-T1 | Status endpoint never returns a login link; callback drops `login_url` | unit | `npx vitest run tests/unit/provision-status.test.ts` | ✅ update | ⬜ pending |
| ONB-01 / SC1 | 23-12-T1, 23-27-T1 | Entrypoint has no `drush uli`, no `Login URL`, no email echo; runs the welcome command after `en localnodes_platform` | contract | `bash scripts/ops/tests/install-resume.test.sh` | ✅ extend | ⬜ pending |
| ONB-01 / SC1 | 23-04-T1, 23-09-T2 | Organizer welcome: one mail, LocalNodes template, reset link, idempotent | Kernel | `bash scripts/run-phpunit.sh --filter OrganizerWelcomeTest html/modules/custom/localnodes_platform` | ❌ W0 | ⬜ pending |
| ONB-02 / SC2 | 23-14-T1 | Failed callback frees lock, counts attempts; retry reuses session; third try refused | unit | `npx vitest run tests/unit/retry-stop.test.ts` | ❌ W0 | ⬜ pending |
| ONB-02 / SC2 | 23-14-T1, 23-14-T2 | Second failure stops once (T-3): hold and lock released, card detached, one stopped mail; no refund, invoice or cancel call; dispatch failure counts as an attempt | unit (mock Stripe) | `npx vitest run tests/unit/retry-stop.test.ts` | ❌ W0 | ⬜ pending |
| ONB-02 / T-3 | 23-31-T1, 23-31-T2 | Setup-mode checkout (no line items or discounts); customer and saved card stored; hold re-armed; 503 on a Redis error, 200 on a refusal | unit | `npx vitest run tests/unit/checkout.test.ts tests/unit/stripe-webhook-invited.test.ts tests/unit/promo.test.ts` | ✅ update | ⬜ pending |
| T-3 | 23-31-T3 | Price line from the Stripe price; gated | unit | `npx vitest run tests/unit/price.test.ts` | ❌ W0 | ⬜ pending |
| T-3 / B-1, B-2 | 23-32 | Subscription and charges | unit | 23-32 (charge, outcomes, B-2 gate) and 23-37 (teardown, 3DS hold, screens) | — | ⬜ pending |
| ONB-02 / D-17 | 23-03-T1, 23-08-T1 | Each failing workflow step sets a reason; final callback carries it; retry reuses a tagged app | contract | `bash scripts/ops/tests/provision-workflow.test.sh` | ✅ extend | ⬜ pending |
| D-17 | 23-11-T1, 23-14-T1 | Per-provision callback token accepted; shared secret alone and wrong token rejected | unit | `npx vitest run tests/unit/provision-callback-auth.test.ts` | ❌ W0 | ⬜ pending |
| D-12 | 23-11-T1 | Dispatch sends `demo_module: none`, `gemini_key_tier: paid`, `provision_id`; no email or session id | unit | `npx vitest run tests/unit/provision-trigger.test.ts` | ✅ extend | ⬜ pending |
| D-08 / SC6 | 23-17-T1 | Stale or missing metric → full; full path records contact, creates no session | unit | `npx vitest run tests/unit/capacity.test.ts` | ❌ W0 | ⬜ pending |
| ONB-06 / SC11 | 23-30-T1 | Suggest endpoint: schema, sanitising, fallback, both rate limits | unit (mock fetch) | `npx vitest run tests/unit/topic-types.test.ts` | ❌ W0 | ⬜ pending |
| ONB-06 / SC11 | 23-09-T1 | Drush command creates confirmed terms, idempotent, defaults and Reference intact | Kernel | `--filter TopicTypesCommandTest` | ❌ W0 | ⬜ pending |
| ONB-06 / T-2 | 23-33-T1, 23-33-T2, 23-33-T3 | Four seed texts generated once, each voice-checked, templates on failure; manifest community_seed | unit (mock fetch) | `npx vitest run tests/unit/community-seed.test.ts tests/unit/voice-check.test.ts` | ❌ W0 | ⬜ pending |
| ONB-06 / T-2 | 23-34-T1, 23-34-T2 | seed-community applies About, group description, assistant context, draft post once | Kernel | `--filter 'CommunitySeedTest\|CommunityContextTest'` | ❌ W0 | ⬜ pending |
| ONB-07 / SC12 | 23-03-T1, 23-08-T1, 23-18-T1 | Key sealed, never echoed, deleted on ack; manifest masks; env `is_shown_once` | unit + contract | `npx vitest run tests/unit/byo-key.test.ts`; `bash scripts/ops/tests/provision-workflow.test.sh` | ❌ W0 | ⬜ pending |
| ONB-07 / SC12 | 23-16-T1 | Chat and embedding requests carry `provider.zdr` and `data_collection: deny` | Kernel (mock HTTP) | `--filter PrivateOpenRouterClientTest` | ❌ W0 | ⬜ pending |
| ONB-07 | 23-10-T1 | Chat failover sets forced output; embeddings never fail over | Kernel | `--filter AiFailoverSubscriberTest` | ❌ W0 | ⬜ pending |
| ONB-05 / SC10 | 23-05-T1 | Anonymous report mails steward and host; takedown unpublishes; flood control; link only on imported pages | Kernel | `--filter ReportProblemTest` | ❌ W0 | ⬜ pending |
| ONB-03 / SC3 | 23-13-T1, 23-13-T2 | Guide route renders with the T-4 sections, no place or crypto words, axe clean | Kernel + Playwright | `--filter GuidePageTest`; `npx playwright test -c tests/a11y/playwright.config.ts guide.spec.ts` | ❌ W0 | ⬜ pending |
| ONB-01 / T-5 | 23-13-T3 | Welcome mail footer once, under the card (22.1-07 template) | Kernel | `--filter OrganizerWelcomeFooterTest` | ❌ W0 | ⬜ pending |
| R5 | 23-19-T3 | Unsubscribe token, one-click POST, no Resend placeholder in any transactional mail | unit | `npx vitest run tests/unit/unsubscribe.test.ts` | ❌ W0 | ⬜ pending |
| PLACE-01 / SC7 | 23-20-T1, 23-28-T2 | Voice rules run over sign-up pages and Nuxt mails | unit + script | `npx vitest run tests/unit/landing-claims.test.ts`; `node scripts/check-landing-claims.mjs` | ✅ extend | ⬜ pending |
| PLACE-01 / SC7 | 23-05-T2, 23-13-T2, 23-26-T2 | Drupal copy check covers templates, guide and report form | script | `node scripts/check_copy_rules.mjs` | ✅ extend | ⬜ pending |
| PLACE-02 / SC8 | 23-09-T2 | Location fields optional; online-only group, event, topic, import work | Kernel | `--filter OnlineOnlyCommunityTest` | ❌ W0 | ⬜ pending |
| SC9 / D-24 | 23-29-T1 | Every new Nuxt screen: axe WCAG 2.2 AA, zero serious or critical | Playwright | `npx playwright test -c tests/a11y/playwright.config.ts onboarding.spec.ts` | ❌ W0 | ⬜ pending |
| compose | 23-08-T1, 23-27-T2, 23-34-T3 | New env vars reach the container (LOCALNODES_COMMUNITY_SEED added) | contract | `bash scripts/ops/tests/compose-env.test.sh` | ✅ extend | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] Onboarding: `tests/unit/invites.test.ts`, `checkout.test.ts` (real handler), `promo.test.ts`, `capacity.test.ts`, `topic-types.test.ts`, `byo-key.test.ts`, `retry-stop.test.ts`, `provision-callback-auth.test.ts`, `stripe-webhook-invited.test.ts`, `price.test.ts`, `community-seed.test.ts`, `voice-check.test.ts`, `unsubscribe.test.ts`
- [ ] Onboarding: shared `tests/unit/helpers/fake-redis.ts` (set nx/ex, getdel, hset, hincrby, incr, expire, del, zadd)
- [ ] fresh3 contract tests: extend `install-resume.test.sh`, `provision-workflow.test.sh`, `compose-env.test.sh`
- [ ] Drupal: `localnodes_platform/tests/src/Kernel/` base for the mail stack (22.1-07 may create it first)
- [ ] Playwright: `tests/a11y/onboarding.spec.ts` (new `onboarding` project, `LN_ONBOARDING_URL`) and `guide.spec.ts`
- [ ] Spikes: sendmail source; OpenRouter embedding models and ZDR; events map state on 13.1; data_policy registration consent

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Pilot with a 1-use 100% code completes; second use refused | ONB-04 / SC5 | Needs real Stripe test mode | Dry-run log row |
| Forced failure shows failure, retry needs no new checkout, second failure stops (nothing charged, card detached) | ONB-02 / SC2 | Needs test mode and real Coolify | Dry-run log row (23-23) |
| Every test site listed in OPS-DIAGNOSIS | SC6 / D-18 | Ledger review | Grep the ledger for each provision id |
| A test site on OpenRouter answers and indexes; no key in UI or logs | ONB-07 / SC12 | Needs a real BYO key and site | Dry-run log row + log grep for `sk-or-` |
| Lawyer reviewed the terms | ONB-05 / D-25 | Human | Blocking checkpoint before the first non-test pilot |
| A tester who isn't Tom follows the guide to a cited answer | ONB-03 / SC3 | Human | Written feedback in the dry-run log |
| Keyboard and screen-reader pass on every new screen | SC9 | Human | Checklist in the UI-SPEC delta |
| Production uses `sk_test_` keys and a test price | SC4 / D-11 | Reading it would expose a secret | 23-21 Task 2 checks livemode and the webhook events without printing a value; Tom records "confirmed" (TA-5 ruling 2026-11-08) |
| Runbook dry run end to end in test mode | D-10 | End to end on real services | `23-RUNBOOK-DRYRUN.md` complete |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 30s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
