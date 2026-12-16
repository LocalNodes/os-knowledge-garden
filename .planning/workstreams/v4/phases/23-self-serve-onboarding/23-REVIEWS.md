---
phase: 23
reviewers: [codex, antigravity]
reviewed_at: 2026-11-09T00:35:00Z
plans_reviewed: [23-32-PLAN.md, 23-35-PLAN.md, 23-36-PLAN.md, 23-37-PLAN.md]
review_mode: post-build (all four plans were already built; reviewers were pointed at the built code)
models:
  codex: "gpt-6.1-sol (reasoning=high)"
  antigravity: "gemini-4-argon-high"
model_sources:
  codex: "banner"
  antigravity: "config"
rounds:
  - label: "23-43 pre-build (2026-11-09)"
    reviewed_at: 2026-11-09T09:53:00Z
    plans_reviewed: [23-43-PLAN.md]
    review_mode: pre-build (23-43 not built; reviewers pointed at the built code it changes)
    models:
      codex: "gpt-6.1-sol (reasoning=high)"
      antigravity: "gemini-4-argon-high"
    model_sources:
      codex: "banner"
      antigravity: "stream-init+log"
  - label: "23-43 revision, round 2 (2026-11-09)"
    reviewed_at: 2026-11-09T10:17:00Z
    plans_reviewed: [23-43-PLAN.md]
    review_mode: focused re-review of fix round 1 (plan unbuilt; fresh3 main 6a42a6b4)
    models:
      codex: "gpt-6.1-sol (reasoning=high)"
      antigravity: "gemini-4-argon-high"
    model_sources:
      codex: "banner"
      antigravity: "stream-init+log"
    lane_status:
      codex: "ok"
      antigravity: "failed (Individual quota reached; resets in 132h41m27s)"
---

# Cross-AI Plan Review — Phase 23

<!-- gsd:plan-revision-conflicts:begin -->
## Plan-Revision Conflicts
<!-- gsd:plan-revision-conflicts:end -->

## How this round ran

- **Scope:** only 23-32 (charge at ready, B-2 gate), 23-35 (Drupal activate route, blocked organizer), 23-36 (tag-guarded Coolify teardown workflow) and 23-37 (declined teardown, 3DS hold, owner-only confirm), selected with `--plan-file`. The other Phase 23 plans were not in the prompt. Ruling: `23-RULINGS-1108.md`, "cross-model plan review"; the inbox note in `23-ORCH-INBOX.md` extends it to the built code and to 23-37.
- **Post-build:** all four plans were built before this round. The prompt said so and gave each reviewer the built code (onboarding repo branch `lane/phase-23`, tip 20f720a when this file was written; fresh3-p23 at 92b846c1).
- **Codex:** the GSD lane (`review-lane invoke --slug codex`), full prompt (PROJECT.md head, roadmap section, ONB requirements, CONTEXT, RESEARCH, the four plans, a post-build section with code paths and the five focus areas). It ran with `-s read-only` (the lane passes no sandbox flag, so a PATH wrapper inserted it; the Codex banner confirms `sandbox: read-only`, `approval: never`). Codex had file access to both repos and cites them directly.
- **Antigravity (Argon):** run **inline, with no tool access**, per the orchestrator's instruction in `23-ORCH-INBOX.md` ("how to run Argon (agy) in reviews"): `agy --model gemini-4-argon-high -p "$(cat prompt)" --print-timeout 900s < /dev/null`, with "Do not use any tools; everything you need is below." A single argv string is capped at 128 KiB on Linux, so Argon ran as **four separate prompts, one per plan**, each holding a short phase header, the five focus areas, the full plan and the built code below with line numbers. **Argon's view was partial:** it saw only its own plan's code, not PROJECT.md, CONTEXT, RESEARCH, the SUMMARYs, tests, or the other plans' code. It flagged cross-plan points it could not verify as open questions.
  - 23-32: `server/utils/billing.ts`, `server/utils/billing-wiring.ts`, `server/utils/provision-handlers.ts`, `server/api/create-checkout.post.ts`, `server/api/stripe-webhook.post.ts` (all full files).
  - 23-35: `src/Controller/ActivationController.php`, `src/OrganizerActivation.php` (full), `docker/entrypoint.sh` lines 285-360 and 490-520 only. Not given: `OrganizerCommands.php`, `localnodes_platform.module`, tests.
  - 23-36: `.github/workflows/teardown-instance.yml` (full). Not given: `scripts/ops/tests/teardown-workflow.test.sh`, the onboarding dispatcher (`server/utils/github.ts`).
  - 23-37: `server/utils/teardown.ts`, `server/utils/retry-stop.ts`, `server/utils/cron-sweep.ts`, `server/api/confirm-payment.post.ts`, `server/api/teardown-check.get.ts`, `server/api/teardown-result.post.ts`, `app/pages/success.vue` (all full files). Not given: `billing.ts`, `invites.ts`, `provision-handlers.ts`, `mail-copy.ts`, `PaymentHeld.vue`.
- **Argon model:** every run passed `--model gemini-4-argon-high` (one shell function ran all four). agy's own log confirms `model="gemini-4-argon-high"` / `Gemini 4 Argon (High)` for the 23-32 run (promptLength 127298) and the 23-36 run (promptLength 46500). The 23-35 and 23-37 runs started in the same second as those two, and agy names its log file by the second, so their log lines were overwritten; they used the identical invocation. Argon did **not** read code itself in this round (no tools); the read-and-test allow-list announced later in `23-ORCH-INBOX.md` was not used.
- An earlier Argon attempt through the GSD lane (with `--add-dir`) was stopped before it finished and is not used.
- Reviewers were read-only; neither working tree changed during the run.

## Codex Review

Reviewed all four plans, execution summaries, and implementation sources. I also ran read-only, in-memory fault injections against the actual TypeScript modules with mocked dependencies. No files or external services were changed; the full test suites were not rerun.

Paths beginning `../localnodes-onboarding/` refer to the sibling Nuxt repository.

## 23-32

**Summary**

The payment and activation boundaries are clearly specified and substantially implemented. However, the promised guarantees around concurrent callbacks, webhook delivery, and interrupted state transitions do not hold. Several gaps were reproducible with the built code.

**Strengths**

- Payment completion alone does not publish `complete`: activation must return HTTP 200 with `activated: true`. The activation request also prevents redirects from forwarding its bearer. Evidence: `../localnodes-onboarding/server/utils/billing.ts:219`, `billing.ts:244`, `billing.ts:264`.
- Unpaid subscription IDs are stored separately from paid subscriptions, preserving the teardown guard’s meaning. Evidence: `../localnodes-onboarding/server/utils/billing.ts:547`, `billing.ts:351`.
- The paid-signup switch defaults closed and explicitly accepts only boolean `true` or string `'true'`. Evidence: `../localnodes-onboarding/server/utils/checkout.ts:67`, `checkout.ts:258`.

**Concerns**

- **HIGH — Concurrent callbacks can overwrite a paid, completed signup.** The callback checks its initial Redis snapshot, then writes without a conditional transition. Failure recording likewise overwrites status from stale state. I reproduced a failure callback reading `installing`, pausing while payment and activation completed, then changing the completed signup to `failed`. The final record retained `subscriptionId` and `billing: paid` but reported failure. Evidence: `../localnodes-onboarding/server/utils/provision-handlers.ts:239`, `provision-handlers.ts:247`, `provision-handlers.ts:281`; `server/utils/retry-stop.ts:199`, `retry-stop.ts:203`. **The plan’s terminal-state protection is correct in intent; the implementation needs atomic enforcement.**

- **HIGH — A paid webhook can be acknowledged and lost on lock contention.** `onFirstInvoicePaid` returns `busy`; the route discards that result, and the webhook answers 200. Held status reads do not resume billing, while the held sweep skips invoice retrieval before the deadline. I reproduced HTTP 200 followed by a sweep making zero invoice reads and zero activation calls. A paid organizer can therefore remain held until the 23-hour deadline. Evidence: `../localnodes-onboarding/server/utils/billing.ts:196`, `billing.ts:645`; `server/api/stripe-webhook.post.ts:39`; `server/utils/stripe-webhook.ts:242`; `server/utils/provision-handlers.ts:125`; `server/utils/teardown.ts:213`.

- **HIGH — Partial writes can remove all automatic recovery.** `markHeld` writes `status: held` before adding the held index. If that index write fails, the billing sweep subsequently removes the existing billing member because its status is no longer `ready`. I reproduced a held signup absent from both indexes. Evidence: `../localnodes-onboarding/server/utils/billing.ts:441`, `billing.ts:451`, `billing.ts:732`. **This is a gap in both the plan’s recovery design and its implementation.**

- **HIGH — Retried subscription creation lacks a durable uniqueness guarantee.** After an error, the code changes the idempotency key and relies on a subscription-list lookup. An ambiguous request still completing remotely can be absent from that lookup; changing the key permits another create. Additionally, the 120-second lease is not renewed, and release uses separate GET and DEL operations. Evidence: `../localnodes-onboarding/server/utils/billing.ts:196`, `billing.ts:204`, `billing.ts:494`, `billing.ts:523`, `billing.ts:538`. Stripe uses its default client configuration at `server/utils/stripe.ts:11`; the installed SDK configures 80-second request timeouts and two network retries at `node_modules/stripe/cjs/stripe.core.js:18` and `stripe.core.js:74`. This is an identified failure window, not a live Stripe reproduction.

- **MEDIUM — Opening public signup exposes an incomplete path.** The public checkout creates no provision ID or signup record. Provisioning explicitly rejects sessions without a provision ID. Thus enabling both launch and paid signup flags can collect a card but cannot finish onboarding for an uninvited stranger. Evidence: `../localnodes-onboarding/server/utils/checkout.ts:394`; `server/utils/provisioning.ts:69`. The plan’s “public branch behaves as today” assumption should be revised.

**Suggestions**

- Make callback transitions and their index updates atomic, conditional on the current attempt and lifecycle state.
- Persist invoice events before acknowledgement, or return 503 when essential processing is busy.
- Preserve idempotency keys for ambiguous failures; introduce an explicit reconciliation state before allowing another subscription creation.
- Use renewable leases with atomic compare-and-delete release.
- Route public checkout through the same signup-record and provision-ID contract.

**Risk Assessment: HIGH.** The normal path is coherent, but concurrency and interrupted writes can produce incorrect billing states, delayed handover, or duplicate-subscription exposure.

## 23-35

**Summary**

The blocked-organizer and authenticated activation mechanisms are implemented well. The implementation also correctly fixes an additional Drupal activation email that the original plan overlooked. The remaining weaknesses concern concurrent activation and treating installation completion as sufficient evidence to charge.

**Strengths**

- The controller checks the bearer before decoding the body, compares both token and provision ID with `hash_equals`, and returns non-cacheable responses. Evidence: `html/modules/custom/localnodes_platform/src/Controller/ActivationController.php:69`, `ActivationController.php:94`, `ActivationController.php:105`.
- Signup setup creates a blocked organizer and records the account identity without sending welcome mail. Evidence: `html/modules/custom/localnodes_platform/src/Drush/Commands/OrganizerCommands.php:207`, `OrganizerCommands.php:215`, `OrganizerCommands.php:776`.
- Suppressing Drupal’s additional account-activated email is a justified improvement over the plan. The suppression is scoped to the activation save. Evidence: `html/modules/custom/localnodes_platform/src/OrganizerActivation.php:108`; `html/modules/custom/localnodes_platform/localnodes_platform.module:76`.
- The redeploy path resends `ready` until activation, addressing a lost final install callback. Evidence: `docker/entrypoint.sh:501`.

**Concerns**

- **HIGH — The organizer can be charged before the site serves HTTP, with no automatic compensation if it never becomes usable.** `ready` is sent before the final cache rebuild and Apache startup. Billing charges immediately, then eventually abandons activation after its retry limit. A persistent startup or activation failure therefore leaves a paid subscription without completed handover. Evidence: `docker/entrypoint.sh:349`, `entrypoint.sh:356`, `entrypoint.sh:525`, `entrypoint.sh:540`; `../localnodes-onboarding/server/utils/billing.ts:594`, `billing.ts:256`, `billing.ts:270`. **The code follows the plan; the plan needs a stronger readiness and recovery contract.**

- **MEDIUM — “Welcome mail exactly once” is only sequentially protected.** Activation checks markers, sends mail, then writes markers without a Drupal lock. Two overlapping requests can both observe an unset marker and send. A client timeout also does not establish that the first server request stopped executing. Evidence: `html/modules/custom/localnodes_platform/src/OrganizerActivation.php:95`, `OrganizerActivation.php:118`, `OrganizerActivation.php:124`. The existing idempotency test invokes activation sequentially: `tests/src/Kernel/OrganizerActivationTest.php:137`.

**Suggestions**

- Require successful HTTP readiness before charging, and define a durable recovery or compensation path for paid-but-unactivated sites.
- Serialize activation in Drupal and re-read markers after acquiring the lock.
- Distinguish concurrent-send prevention from the remaining SMTP crash window; marker checks alone cannot guarantee exactly-once delivery.

**Risk Assessment: HIGH.** Authentication is sound, but the current readiness contract permits charging without a working handover.

## 23-36

**Summary**

The workflow has strong application-identity checks and unusually useful tests that execute its actual shell scripts. Its central weakness is that the dispatch caller also chooses the server trusted to authorize deletion.

**Strengths**

- Deletion requires an exact provision tag, rejects foreign applications on the domain and duplicate tagged applications, and rechecks the chosen application immediately before deletion. Evidence: `.github/workflows/teardown-instance.yml:156`, `teardown-instance.yml:164`, `teardown-instance.yml:196`.
- Confirmation requires both HTTP 200 and boolean `teardown: true`. Evidence: `.github/workflows/teardown-instance.yml:126`, `teardown-instance.yml:130`.
- The harness executes extracted workflow scripts with fake HTTP services rather than testing a separate implementation. Evidence: `scripts/ops/tests/teardown-workflow.test.sh:69`, `teardown-workflow.test.sh:94`.
- Empty GitHub permissions and per-provision concurrency reduce unnecessary authority and overlapping runs. Evidence: `.github/workflows/teardown-instance.yml:47`.

**Concerns**

- **HIGH — The deletion approval authority is caller-controlled.** Validation accepts any syntactically valid HTTPS host. The workflow then sends that host the provision bearer and trusts its approval. Someone holding workflow-dispatch authority can supply an attacker-controlled endpoint returning `{"teardown":true}` and bypass the real onboarding application’s paid-site guard. The tag remains valid on a paid site. Evidence: `.github/workflows/teardown-instance.yml:80`, `teardown-instance.yml:115`, `teardown-instance.yml:122`, `teardown-instance.yml:200`. The normal caller hardcodes the correct host, but the workflow does not enforce it: `../localnodes-onboarding/server/utils/github.ts:116`. **Both plan and implementation need correction.**

- **MEDIUM — The deletion wait is not actually bounded to three minutes.** The loop bounds attempts and sleeps, but its HTTP calls have no connection or total timeout. A stalled request can consume the job timeout and prevent result reporting. Evidence: `.github/workflows/teardown-instance.yml:192`, `teardown-instance.yml:200`, `teardown-instance.yml:208`, `teardown-instance.yml:255`.

**Suggestions**

- Remove `callback_url` as an authority-bearing input, or require an exact trusted origin configured independently of dispatch.
- Reject alternate hosts and ports before deriving or transmitting a token.
- Add HTTP timeouts and a test for a syntactically valid but untrusted HTTPS callback.
- Ensure reconciliation can recover results when the workflow times out before reporting.

**Risk Assessment: HIGH.** The tag guard protects application identity, but an untrusted approval endpoint defeats the intended business authorization.

## 23-37

**Summary**

The teardown order, owner-only confirmation route, and distinct payment screens mostly match the revised requirements. The expired-payment screen is present in the final code, so the earlier summary’s blocker is resolved. The most serious remaining issue is that billing and teardown do not share an enforceable lifecycle boundary.

**Strengths**

- Unpaid-payment teardown retrieves and voids the invoice before other cleanup, and hands an already-paid invoice back to billing. Evidence: `../localnodes-onboarding/server/utils/retry-stop.ts:527`, `retry-stop.ts:531`, `retry-stop.ts:577`.
- Confirmation compares the requesting browser’s session hash and redirects only to Stripe’s hosted invoice origin. The URL is excluded from status responses. Evidence: `../localnodes-onboarding/server/utils/teardown.ts:331`; `server/utils/provision-handlers.ts:150`.
- The workflow check authenticates before Redis reads and refuses known paid or completed records. Evidence: `../localnodes-onboarding/server/utils/teardown.ts:76`, `teardown.ts:87`.
- The built expired-payment branch correctly follows the later ruling instead of showing the declined-card screen. Evidence: `../localnodes-onboarding/app/pages/success.vue:99`.

**Concerns**

- **HIGH — A paid, activated site can already have deletion approval outstanding.** Billing takes `:billing`; teardown takes `:stopping`. A build-failure teardown does not reconcile an in-flight subscription or payment, and the approval endpoint accepts `failedAttempts >= 2` without requiring a terminal build-failure state. Evidence: `../localnodes-onboarding/server/utils/billing.ts:196`; `server/utils/retry-stop.ts:478`, `retry-stop.ts:562`, `retry-stop.ts:577`; `server/utils/teardown.ts:76`.

  I reproduced deletion approval returning 200 while payment was in flight, followed by successful payment and activation. The final record simultaneously contained `complete`, `billing: paid`, `stopped: true`, and `teardownDispatchedAt`. The workflow checks business approval only before its Coolify operations; its final recheck verifies the tag, not payment eligibility. Evidence: `.github/workflows/teardown-instance.yml:122`, `teardown-instance.yml:196`. **The plan’s “paid sites can never be deleted” guarantee is not achieved.**

- **MEDIUM — Notification failure blocks payment settlement and cleanup.** The held sweep tries missing email before checking the deadline or invoice. If sending throws, that record never reaches the settlement decision during that run. Evidence: `../localnodes-onboarding/server/utils/teardown.ts:210`, `teardown.ts:213`, `teardown.ts:256`. Similarly, teardown mail must succeed before capacity release and deletion dispatch: `server/utils/retry-stop.ts:615`.

- **MEDIUM — The UI and email report deletion before deletion is confirmed.** Expiry immediately becomes a declined/expired state; the removal email is sent before dispatch. The runner then records teardown completion after dispatch acceptance, while a later refused or failed workflow result only adds fields. Users can therefore see “we’ve removed your site” when deletion has not happened. Evidence: `../localnodes-onboarding/server/utils/teardown.ts:230`, `teardown.ts:127`; `server/utils/retry-stop.ts:615`, `retry-stop.ts:635`, `retry-stop.ts:649`; `server/utils/mail-copy.ts:254`; `app/pages/success.vue:102`. **This follows the approved copy, but the copy and lifecycle contract need revision.**

**Suggestions**

- Serialize billing and teardown through one lifecycle mechanism with atomic transitions and fencing.
- Before authorizing irreversible deletion, establish a durable terminal state that prevents any subsequent charge or activation.
- Reconcile pending Stripe objects for build failures too; failure counters alone are insufficient authorization.
- Retry notifications independently of payment settlement and resource cleanup.
- Separate “deletion requested” from “deletion confirmed,” and publish completion copy only after `deleted` or `gone`.

**Risk Assessment: HIGH.** The paid-site deletion race is a release blocker despite the otherwise useful cleanup and authentication safeguards.

## Overall assessment

**All four plans were covered. I would hold release pending the HIGH findings.**

The plans provide clear ownership, contracts, and extensive normal-path verification. Their principal blind spot is assuming separate Redis operations and locks collectively enforce one lifecycle. They do not.

Prioritize:

1. Atomic lifecycle transitions shared by billing, callbacks, and teardown.
2. A fixed, independently trusted deletion approval origin.
3. Durable webhook and recovery-index handling.
4. Safe subscription-create retries and paid-but-unactivated recovery.

The existing tests should be extended with the reproduced interleavings and partial-write failures; passing sequential idempotency tests does not establish these guarantees.

---

## Antigravity Review

_Four inline runs, one per plan, no tool access (see "How this round ran" for the excerpts each saw). Paths are repo-relative; onboarding paths are relative to `localnodes-onboarding/`._

## 23-32

### Summary

Plan 23-32 implements the core B-1 charge-at-ready money flow, activation handshake with the newly provisioned Drupal site, Stripe `invoice.*` webhook routing, QStash `billing` sweep step, and the B-2 checkout gate (`NUXT_PAID_SIGNUPS_ENABLED`).

The architecture is well-structured, testable (pure dependency-injected modules), and handles most crash and retry states thoughtfully (adopting existing subscriptions by `metadata.provision_id` before re-creating, retrieving invoice status before re-paying, and withholding `subscriptionId` on `provision:{sid}` until payment succeeds).

However, there are two **HIGH**-severity race/state issues at the boundary between `onFirstInvoicePaid` (`23-32`) and teardown/webhook handling (`23-37`):
1. **`onFirstInvoicePaid` rejects `status === 'declined'` (`server/utils/billing.ts:648`)**, breaking the documented hand-off where 23-37's teardown void step (or a late `invoice.paid` webhook racing with 3DS hold expiry) calls `onFirstInvoicePaid` when it discovers an invoice was actually paid.
2. **Webhook `invoice.paid` silently returns `200 OK` when `withBillingLock` returns `'busy'` (`server/utils/billing.ts:199-200`, `645`, `784-794`)**, causing Stripe to never redeliver `invoice.paid` if the webhook arrives while another runner holds the per-provision billing lock.

---

### Plan vs. Built Code Divergences

1. **23-37 hooks and status fields already wired (`server/utils/billing-wiring.ts:18-20`, `57-91`; `server/utils/provision-handlers.ts:75-100`, `146-167`)**:
   - *Divergence:* Plan 23-32 states `makeBillingDeps` leaves `onHeld: undefined, onDeclined: undefined` and `handleProvisionStatus` returns only the original seven keys until 23-37 runs. The built excerpts already contain 23-37's `makeStopDeps`, `onHeld`/`onDeclined` hooks, and the `heldUntil`/`canConfirm`/`heldExpired` status response fields.
   - *Which is right:* **Built code** (reflects the post-23-37 state of the branch).
2. **`onFirstInvoicePaid` fallback `subscriptionId` parameter (`server/utils/billing.ts:642`, `650`, `791-793`)**:
   - *Divergence:* Plan Task 2 specifies `onFirstInvoicePaid(provisionId, deps)`. The built code adds `subscriptionId?: string` extracted from `invoice.parent?.subscription_details?.subscription`.
   - *Which is right:* **Built code.** If a worker crashed after `stripe.subscriptions.create` before writing `pendingSubscriptionId` to Redis (`server/utils/billing.ts:547`), passing the invoice's subscription ID from the webhook event allows `onFirstInvoicePaid` to recover instead of skipping.
3. **`subscriptions.list` expands `data.latest_invoice` (`server/utils/billing.ts:523`) and `uncollectible` invoices treated as declined (`server/utils/billing.ts:562`)**:
   - *Divergence:* Plan Task 2 only mentions `subscriptions.list({customer, status: 'all', limit: 20})` and checking `void` invoices. Built code adds `expand: ['data.latest_invoice']` and checks `invoice.status === 'void' || invoice.status === 'uncollectible'`.
   - *Which is right:* **Built code.** Both changes make retries safer.

---

### Strengths

- **Strict separation of `pendingSubscriptionId` vs. `subscriptionId` (`server/utils/billing.ts:351-352`, `547-551`):** `subscriptionId` is written to `provision:{sid}` only inside `markPaid`, preserving `stopProvision`'s deletion guard ("a record with `subscriptionId` is a paying customer and is never stopped").
- **Callback status lockdown (`server/utils/provision-handlers.ts:32`, `53-54`, `247-256`):** Removing `'complete'` from `CALLBACK_STATUSES` prevents a container from marking itself complete to bypass billing, and `AFTER_READY` blocks late workflow/container `'failed'` callbacks from triggering teardown once a site has reported `'ready'`.
- **Provisional failure settlement before `ready` (`server/utils/provision-handlers.ts:258-260`, `276`, `286`):** Settling an expired provisional failure before accepting `'ready'` ensures a build cannot both settle into a second-attempt stop and start a charge, while an in-window `'ready'` cleanly clears `provisionalUntil`.
- **Cross-service activation security (`server/utils/billing.ts:209-246`):** `activateSite` validates `subdomain` against `SUBDOMAIN_PATTERN` and length bounds before constructing the URL, uses `redirect: 'manual'` so the `Authorization: Bearer` token cannot leak across redirects, enforces a 15s timeout, sets an explicit `User-Agent` for Cloudflare, and never logs secrets or URLs.
- **Hosted invoice URL isolation (`server/utils/billing.ts:442`; `server/utils/provision-handlers.ts:149-162`):** `hostedInvoiceUrl` is written only to `signup:{provisionId}` and never exposed in `provision:{sid}`, `/api/provision-status`, or logs.

---

### Concerns

#### 1. [HIGH] `onFirstInvoicePaid` returns `'skipped'` when `status === 'declined'`, breaking the teardown paid-invoice recovery path and risking a charge with no working site (or teardown of a paid site)
- **Citations:** `server/utils/billing.ts:648-653`, `server/utils/billing.ts:357`, `server/utils/billing.ts:403`, `server/utils/billing-wiring.ts:69`, `23-32-PLAN.md:274`
- **Details:**
  Plan 23-32's hand-off (`23-32-PLAN.md:274`) and `server/utils/billing-wiring.ts:69` wire `onPaid: provisionId => onFirstInvoicePaid(provisionId, makeBillingDeps(config).deps).then(() => undefined)` so that 23-37's held sweep and **teardown's void step** can hand the sign-up back to the paid path if they find the Stripe invoice was actually paid.
  However:
  1. Teardown (`stopProvision`) runs on records whose `status` is already `'declined'` (set by `markDeclined` at `server/utils/billing.ts:403`, or by the held sweep when a 3DS hold expires with `teardownReason: 'held_expired'` as seen in `server/utils/provision-handlers.ts:165-167`).
  2. Similarly, a customer on the Stripe hosted invoice page can complete 3DS payment at the boundary of the 23-hour hold just after the held sweep marks `status: 'declined'`, followed immediately by Stripe's `invoice.paid` webhook or `stopProvision`'s void check.
  3. In `onFirstInvoicePaid` (`server/utils/billing.ts:648`):
     ```ts
     const owed = state.status === 'held' || (state.status === 'ready' && state.billing !== 'paid' && state.billing !== 'rejected')
     if (!owed) return 'skipped'
     ```
     Because `state.status` is `'declined'`, `owed` is `false` and `onFirstInvoicePaid` immediately returns `'skipped'`!
  4. Furthermore, `billing-wiring.ts:69` discards the `'skipped'` return value (`.then(() => undefined)`), so `stopProvision` cannot tell that `onFirstInvoicePaid` was a no-op. Neither `subscriptionId` nor `billing: 'paid'` is written, and the site is never activated.
  5. Even if `owed` allowed `state.status === 'declined'`, `markPaid` (`server/utils/billing.ts:357`) only resets `status` to `'ready'` when `state.status === 'held'` (`...(state.status === 'held' ? { status: 'ready' } : {})`) and does not `zrem(TEARDOWN_INDEX, sid)`. If the first `activateOnce` attempt fails, `status` would remain `'declined'` and `sweepBilling` (`server/utils/billing.ts:732`, `if (isEmpty(state) || state.status !== 'ready')`) would immediately remove it from `sweep:billing` without retrying activation.

#### 2. [HIGH] `invoice.paid` webhook returns `200 OK` when `withBillingLock` returns `'busy'`, dropping the webhook permanently
- **Citations:** `server/utils/billing.ts:199-200`, `server/utils/billing.ts:645`, `server/utils/billing.ts:784-794`, `server/api/stripe-webhook.post.ts:37-40`
- **Details:**
  When Stripe delivers `invoice.paid` (billing reason `subscription_create`), `routeInvoiceEvent` (`server/utils/billing.ts:789-793`) calls `onFirstInvoicePaid`, which calls `withBillingLock(sid, deps, ...)` (`server/utils/billing.ts:645`).
  If `provision:{sid}:billing` is currently held by another runner—for example:
  - `charge()` is still executing `markHeld` (which makes a `stripe.invoices.retrieve` call and runs `onHeld` inside the lock at `server/utils/billing.ts:428-454`), or
  - `charge()` suffered a transient error on `invoices.pay` after Stripe processed the payment and is still inside `afterPayError` (`server/utils/billing.ts:459-475`),
  then `withBillingLock` returns `'busy'` without throwing (`server/utils/billing.ts:200`). `routeInvoiceEvent` returns `'busy'`, and `stripe-webhook.post.ts:37-40` returns HTTP `200 OK` to Stripe.
  Stripe will never redeliver the `invoice.paid` event. If the lock holder was transitioning the record to `held` (which removes `sid` from `sweep:billing` at `server/utils/billing.ts:452`), nothing will re-check the invoice until the 23-hour hold expires.

#### 3. [MEDIUM] `withBillingLock` TTL (`120s`) is shorter than worst-case `chargeAtReady` execution time (`>140s`), and lock release is a non-atomic `GET` + `DEL`
- **Citations:** `server/utils/billing.ts:47-52`, `server/utils/billing.ts:72`, `server/utils/billing.ts:196-206`, `server/utils/billing.ts:280-292`
- **Details:**
  `chargeAtReady` runs `charge()` (up to 3–4 Stripe API calls) followed by `activateWithBackoff` under a single `BILLING_LOCK_SECONDS = 120` lock (`server/utils/billing.ts:52`, `590`).
  Inside `activateWithBackoff`, `ACTIVATE_DELAYS_MS = [0, 5000, 10000, 20000, 30000]` sleeps for 65 seconds total, and each of the 5 attempts calls `activateSite` with `ACTIVATE_TIMEOUT_MS = 15000` (5 × 15s = 75 seconds). If the new container's web server hangs or times out during startup, `activateWithBackoff` alone can take `65s + 75s = 140s` (plus initial Stripe call time), exceeding the 120s lock TTL.
  In addition, `finally` at `server/utils/billing.ts:204` releases the lock with two separate Redis commands:
  ```ts
  if (str(await deps.redis.get(key)) === token) await deps.redis.del(key)
  ```
  If the lock expires right after `get(key)` returns `token` and a second runner acquires `key`, `del(key)` will delete the second runner's lock. (`BillingRedis` at line 72 already exposes `eval` for a Lua compare-and-delete script.)

#### 4. [MEDIUM] `onDeclined` and `onHeld` hooks execute inside `withBillingLock`, causing self-lock (`'busy'`) if synchronous teardown calls `onPaid`
- **Citations:** `server/utils/billing.ts:414`, `server/utils/billing.ts:454`, `server/utils/billing-wiring.ts:37-49`, `server/utils/billing-wiring.ts:69`, `server/utils/billing-wiring.ts:88-90`
- **Details:**
  `markDeclined` (`server/utils/billing.ts:414`) and `markHeld` (`server/utils/billing.ts:454`) invoke `await callHook(deps.onDeclined, ...)` and `await callHook(deps.onHeld, ...)` *before* `withBillingLock` exits.
  When called from `sweepBilling` (where `keepAlive` is not passed, per plan Task 2), `teardownHook` (`server/utils/billing-wiring.ts:47`) awaits `stopProvision(sid, ...)` synchronously while `provision:{sid}:billing` is still held by `resumeBilling`. If `stopProvision` finds the invoice paid and calls `deps.onPaid(provisionId)` -> `onFirstInvoicePaid` (`server/utils/billing-wiring.ts:69`), `onFirstInvoicePaid` attempts to acquire the same `provision:{sid}:billing` lock, immediately gets `'busy'`, and aborts.

#### 5. [MEDIUM] Unbounded `billingTries` on persistent `pending` errors and immediate idempotency-key rotation via 10s status polling
- **Citations:** `server/utils/billing.ts:373-381`, `server/utils/billing.ts:491-494`, `server/utils/billing.ts:557-560`, `server/utils/billing.ts:572-576`, `server/utils/provision-handlers.ts:125-131`
- **Details:**
  - Unlike `activationTries` (capped at `ACTIVATE_TRIES = 30`, `server/utils/billing.ts:45`), `billingTries` has no upper bound. Furthermore, `server/utils/billing.ts:557-560` catches *any* error from `stripe.invoices.retrieve(invoiceId)` (including a permanent `StripeInvalidRequestError` if `invoiceId` was empty or invalid) and unconditionally calls `markPending` without `classifyPayError`, rescheduling the member in `sweep:billing` every 60 seconds until the 24h Redis key TTL expires.
  - When a transient `StripeConnectionError` occurs on `subscriptions.create` or `invoices.pay`, `markPending` increments `billingTries` (`server/utils/billing.ts:378`). Even though `markPending` schedules the next sweep retry at `now + 60000`, the browser's status poll (`server/utils/provision-handlers.ts:125`) triggers `nudgeBilling` within 10 seconds (`NUDGE_SECONDS = 10`) using a new idempotency key `pay:${provisionId}:${tries}` (`server/utils/billing.ts:494`, `572`) while the original request may still be in-flight at Stripe.
  - Similarly, when `billing` is `'rejected'` (`server/utils/billing.ts:384`) or `activationTries >= 30` (`gave_up`, `server/utils/billing.ts:256`), `state.status` remains `'ready'`. The client continues polling indefinitely, and `handleProvisionStatus` (`server/utils/provision-handlers.ts:125`) continues firing `nudgeBilling` and acquiring both `billing:nudge:{provisionId}` and `provision:{sid}:billing` every 10 seconds.

#### 6. [LOW] Promo hold release/re-arm gated on `signup.inviteId`, and `create-checkout.post.ts` passes `redis: undefined` when `session` is null
- **Citations:** `server/utils/billing.ts:363`, `server/utils/billing.ts:443`, `server/utils/billing.ts:535`, `server/api/create-checkout.post.ts:40`
- **Details:**
  In `server/utils/billing.ts:363` (`markPaid`) and `443` (`markHeld`), promo code hold release/re-arm is guarded by `if (signup.promoId && signup.inviteId)`, whereas line 535 treats `signup.inviteId` as optional (`...(signup.inviteId ? { invite_id: str(signup.inviteId) } : {})`). Additionally, `server/api/create-checkout.post.ts:40` passes `redis: session ? useRedis() : undefined`. Once `NUXT_LAUNCH_OPEN=true` and `NUXT_PAID_SIGNUPS_ENABLED=true` allow public checkouts without an `ln_invite` session cookie, `redis` will be `undefined` in `handleCreateCheckout` (preventing checkout marker creation or promo holds).

---

### Cross-Plan Open Questions (Cannot Verify from 23-32 Excerpts Alone)

1. **23-37 (`retry-stop.ts` / `teardown.ts`):** When `stopProvision` or the `held` sweep discovers an invoice is `paid` and calls `deps.onPaid(provisionId)` (`server/utils/billing-wiring.ts:69`), what is `state.status` at that moment, and does `stopProvision` verify `state.subscriptionId` after `onPaid` resolves? (See Concern 1.)
2. **23-37 (`/api/confirm-payment`):** Does the owner-only confirm-payment endpoint verify `provision.status === 'held'` (and not `'declined'` or `'complete'`) before reading `signup.hostedInvoiceUrl`?
3. **23-32 (`server/utils/checkout.ts` — not in excerpts):** Does `handleCreateCheckout` validate and store the browser's IANA `timeZone` on the provision/signup record as required by the orchestrator ruling at the bottom of `23-32-PLAN.md`?
4. **23-35 (`docker/entrypoint.sh` and `/localnodes/activate`):** Does the Drupal `/localnodes/activate` route verify the exact same `HMAC-SHA256(NUXT_PROVISION_CALLBACK_SECRET, provision_id)` bearer token and remain idempotent across retries if a 200 response is lost over the network?

---

### Suggestions

1. **Fix `onFirstInvoicePaid` and `markPaid` for `declined` recovery (`server/utils/billing.ts:357`, `361`, `648`):**
   - Allow `state.status === 'declined'` in `onFirstInvoicePaid` when `state.stopped !== 'true'` (or before teardown destructive steps have completed).
   - In `markPaid`, reset `status: 'ready'` whenever `state.status === 'held' || state.status === 'declined'`, clear `teardownReason: ''`, and call `await redis.zrem(TEARDOWN_INDEX, sid)` alongside `zrem(HELD_INDEX, sid)`.
   - Have `onPaid` in `server/utils/billing-wiring.ts:69` return or assert a paid/activated outcome rather than swallowing `'skipped'`/`'busy'`.
2. **Throw on `'busy'` in `routeInvoiceEvent` for `invoice.paid` (`server/utils/billing.ts:789-794`):**
   - When `onFirstInvoicePaid` returns `'busy'`, throw an error from `routeInvoiceEvent` so `handleStripeWebhook` returns HTTP `503` (`BUSY`) and Stripe retries the webhook after the current lock holder finishes.
3. **Run `onDeclined`/`onHeld` hooks after releasing `withBillingLock`, increase `BILLING_LOCK_SECONDS`, and use Lua unlock (`server/utils/billing.ts:52`, `204`, `414`, `454`):**
   - Increase `BILLING_LOCK_SECONDS` from `120` to `180` (or lower `ACTIVATE_TIMEOUT_MS` to `10000`) and use `redis.eval` for atomic compare-and-delete in `withBillingLock`.
   - Invoke `onDeclined` and `onHeld` outside `withBillingLock` so synchronous `stopProvision` calls in `sweepBilling` cannot self-deadlock on `provision:{sid}:billing`.
4. **Skip `nudgeBilling` when `billing === 'rejected'`, `activationTries >= ACTIVATE_TRIES`, or before `RETRY_DELAY_MS` (`server/utils/provision-handlers.ts:125`):**
   - Only nudge when `data.billing !== 'rejected'` and `Number(data.activationTries ?? 0) < ACTIVATE_TRIES`, and pass `classifyPayError` on `invoices.retrieve` errors at `server/utils/billing.ts:558`.

---

### Risk Assessment

**MEDIUM-HIGH** (tagged **HIGH** until Concerns 1 and 2 are resolved)

- **Justification:** For normal happy-path sign-ups, 100%-off pilot codes, immediate card declines, and standard 3DS flows, the implementation is solid and well-guarded against double charges and premature site hand-off. However, **Concern 1** (`onFirstInvoicePaid` returning `'skipped'` when `status === 'declined'`) directly breaks the recovery seam with Plan 23-37 whenever a customer pays a 3DS invoice near hold expiry or when teardown's void step finds an invoice paid, resulting in a paid customer left in `'declined'` without activation or `subscriptionId` protection. **Concern 2** (`invoice.paid` returning `200 OK` on lock contention) can strand a paid 3DS sign-up in `'held'` until the 23-hour expiry. Both are straightforward, small fixes in `server/utils/billing.ts`.


## 23-35

### Summary

Plan 23-35 implements the Drupal and container-entrypoint side of Tom's billing rule B-1:
1. On a sign-up install (`PROVISION_ID` and `PROVISION_CALLBACK_TOKEN` set), `docker/entrypoint.sh` runs `drush localnodes:organizer-setup` instead of `localnodes:organizer-welcome`, creating the organizer account **blocked (`status = 0`)** with no welcome email sent at install time, and reports `status: "ready"` (never `"complete"`) to the sign-up app.
2. After charging the card, the sign-up app calls `POST /localnodes/activate` with `Authorization: Bearer <PROVISION_CALLBACK_TOKEN>` and `{"provision_id": "<PROVISION_ID>"}`. `ActivationController` verifies the bearer token and `provision_id` with `hash_equals`, and `OrganizerActivation::activate()` unblocks the organizer, sends the welcome email once, and sets `localnodes.organizer_activated`.
3. On container redeploy, if `localnodes.organizer_activated` is still unset on a sign-up site, `docker/entrypoint.sh` re-sends `status: "ready"` so a lost `ready` callback does not leave a built site unbilled.

#### Plan vs. Built Code Divergences

1. **404 response when `localnodes_provision` settings are absent (`html/modules/custom/localnodes_platform/src/Controller/ActivationController.php:70-75`)**:
   - *Plan (Task 1 action):* "Read `Settings::get('localnodes_provision', [])`. Empty `callback_token` → throw `NotFoundHttpException`."
   - *Built code:* Checks `if ($token === '' || $provision_id === '')` and returns `$this->reply(404, ['error' => 'not_found'])` with `Cache-Control: no-store, private`.
   - *Verdict:* **The built code is right.** Checking both `$token` and `$provision_id` prevents a half-configured site from comparing against an empty `provision_id`, and returning a `JsonResponse` directly satisfies the plan's contract (`Cache-Control: no-store` and JSON body on all replies, including 404) instead of rendering Drupal's HTML 404 page.
2. **Suppression of Drupal core's `user__status_activated` email (`html/modules/custom/localnodes_platform/src/OrganizerActivation.php:54-63, 79-84, 108-116`)**:
   - *Plan:* Did not account for Drupal core's `User::postSave()` triggering the `status_activated` notification (which `symfony_mailer` enables and which contains a second one-time login link) when a blocked user is saved as active.
   - *Built code:* Tracks `protected bool $unblocking = FALSE` (exposed via `isUnblocking()`) in a `try / finally` block around `$account->activate()->save()` so `localnodes_platform_mailer_user__status_activated_build()` can suppress core's activation notice.
   - *Verdict:* **The built code is right** and catches a subtle Drupal/Symfony Mailer pitfall that would have sent two emails with sign-in links.
3. **Nullable `$emailFactory` (`html/modules/custom/localnodes_platform/src/OrganizerActivation.php:68, 119`)**:
   - *Built code:* Marks `?EmailFactoryInterface $emailFactory` nullable and uses nullsafe `?->newTypedEmail(...)->send()`, failing closed to `'mail_failed'` (`503`) if null.
   - *Verdict:* **The built code is right** (safe defensive typing).

---

### Strengths

- **Strict "token-first" authentication (`html/modules/custom/localnodes_platform/src/Controller/ActivationController.php:70-96`)**: `ActivationController::activate()` rejects unconfigured instances with `404` (`line 74`) and validates `Authorization: Bearer <token>` via constant-time `hash_equals($token, substr($header, 7))` (`line 79`) *before* reading `$request->getContent()` or invoking `json_decode()`. JSON decoding caps depth at `4` (`line 84`), validates `provision_id` format against `/^[A-Za-z0-9_-]{22}$/` (`line 90`), and checks `hash_equals($provision_id, $body['provision_id'])` (`line 94`).
- **Safe failure ordering during activation (`html/modules/custom/localnodes_platform/src/OrganizerActivation.php:108-129`)**: Unblocking happens before generating the welcome email (`lines 108-116`) so `user_pass_reset_url()` generates a valid link for an active account; `STATE_MAIL_SENT` (`line 124`) and `STATE_ACTIVATED` (`line 128`) are only written after `$emailFactory->newTypedEmail(...)->send()` returns `TRUE`. A transient mail failure leaves `STATE_ACTIVATED` unset and returns `503 {"error":"mail_failed"}` so a retry sends the email without re-unblocking.
- **Zero secret or PII leakage (`ActivationController.php:48-53, 105-109`; `OrganizerActivation.php:121`; `docker/entrypoint.sh:310-359, 504`)**: Every HTTP response is a fixed literal JSON payload with `Cache-Control: no-store, private`. Log lines and entrypoint stdout messages are static strings that never echo the bearer token, organizer email address, or one-time sign-in URL.

---

### Concerns

- **[MEDIUM] Concurrent `POST /localnodes/activate` requests can send duplicate welcome emails (TOCTOU race across SMTP I/O)** — `html/modules/custom/localnodes_platform/src/OrganizerActivation.php:95-129`
  - `OrganizerActivation::activate()` checks `$this->isActivated()` (`line 96`) and `!$this->state->get(self::STATE_MAIL_SENT)` (`line 118`) without acquiring an application lock (e.g., Drupal's `@lock` service). Because `$this->emailFactory?->newTypedEmail(...)->send()` (`line 119`) performs synchronous network I/O to the mail transport before `STATE_MAIL_SENT` (`line 124`) and `STATE_ACTIVATED` (`line 128`) are written, two concurrent `/localnodes/activate` requests (e.g., a live payment confirmation racing a Stripe webhook or a fast retry on slow SMTP) can both pass lines 96 and 118 and send two welcome emails with two different one-time login links.

- **[MEDIUM] `READY_SENT=true` is set *after* `provision_callback "ready"`, leaving a window where the `EXIT` trap can emit a `failed` callback after `ready` was already delivered** — `docker/entrypoint.sh:349-358`
  - At `docker/entrypoint.sh:349`, `$DRUSH state:set "$INSTALL_MARKER"` persists the install-complete marker in Drupal state. Then `provision_callback "ready"` runs at `line 356`, and `READY_SENT=true` is only set afterward at `line 357`. If the container receives `SIGTERM` while `provision_callback "ready"` is waiting for the HTTP response from the sign-up app (especially if 23-32 performs the Stripe charge synchronously inside the `ready` callback request), the `EXIT` trap will run with `READY_SENT` still unset/`false` and send a `status: "failed"` callback *after* `status: "ready"` has already reached the sign-up app. Once `$INSTALL_MARKER` is set at `line 349`, the installation itself has succeeded (and any restart will take the `redeploy` path at `lines 501-507`).

- **[MEDIUM] Partial `PROVISION_*` environment configuration fails open to the manual-install branch (`localnodes:organizer-welcome`), creating an active, unbilled site** — `docker/entrypoint.sh:304-329`
  - `SIGNUP_RUN` is set to `true` only when *both* `PROVISION_ID` and `PROVISION_CALLBACK_TOKEN` are non-empty (`docker/entrypoint.sh:305-307`). If a bug in workflow input passing or container env injection leaves either variable empty while `ORGANIZER_EMAIL` is set on a sign-up site, execution silently falls into the `else` branch (`docker/entrypoint.sh:321-329`) and runs `$DRUSH localnodes:organizer-welcome`—creating an **active (`status = 1`)** organizer account and immediately sending the welcome email with a working login link without payment ("working site with no charge"). Note that `line 322` even calls `provision_callback "creating_user"` inside that `else` branch!

- **[LOW] `provision_callback "ready"` fires before `entrypoint.sh` finishes container startup (`DEMO_MODULE`, file `chown`, and `apache2-foreground`)** — `docker/entrypoint.sh:356, 501-520`
  - Both on fresh install (`line 356`) and on redeploy (`line 505`), `provision_callback "ready"` is sent before `entrypoint.sh` finishes enabling `DEMO_MODULE` (`lines 510-514`), fixing file ownership (`lines 519-520`), and exec'ing `apache2-foreground`. Consequently, when the sign-up app receives `ready` and charges the card, the site's web server is not yet listening on HTTP, guaranteeing that an immediate `/localnodes/activate` call will fail until Apache starts. Additionally, `docker/entrypoint.sh:496` states that *"the sign-up app ignores a repeated ready once billing has started (23-32)"*—if 23-32 charges on the first `ready`, fails to reach `/localnodes/activate` because the container restarted during startup, and then ignores the redeploy's repeated `ready` callback, the site could remain paid-but-unactivated unless 23-32 retries activation on repeated `ready` (or via a background sweep).

- **[LOW] `localnodes_platform.module` is not listed in `files_modified` for `localnodes_platform_mailer_user__status_activated_build()`** — `html/modules/custom/localnodes_platform/src/OrganizerActivation.php:60-61` vs `23-35-PLAN.md:7-18`
  - `OrganizerActivation.php:60-61` documents that `localnodes_platform_mailer_user__status_activated_build()` checks `isUnblocking()` to suppress Drupal core's `status_activated` email. Because `localnodes_platform.module` was not included in the plan's `files_modified` list or the excerpts above, verify that the hook implementation in `localnodes_platform.module` was committed alongside `OrganizerActivation.php`.

---

### Cross-Plan Open Questions (to verify in 23-32, 23-36, 23-37)

1. **Repeated `ready` when payment already succeeded (`docker/entrypoint.sh:495-496, 501-507` ↔ 23-32)**: When the redeploy branch re-sends `status: "ready"` because `localnodes.organizer_activated` is still unset, how does 23-32 behave if the provision is already `paid` (card was charged on the first `ready`, but `/localnodes/activate` failed or timed out while Apache was starting)? Does 23-32 use the repeated `ready` to re-attempt `/localnodes/activate` (without double-charging), or does it strictly ignore `ready` and rely on another retry mechanism?
2. **Activation retry backoff window (`docker/entrypoint.sh:356, 505-520` ↔ 23-32)**: Since `provision_callback "ready"` fires before `chown` (`line 519`) and `apache2-foreground`, does 23-32's retry budget for `POST /localnodes/activate` cover the full window between `ready` and Apache accepting requests (including when `chown` runs over site files)?
3. **Post-activation callback token lifecycle (`ActivationController.php:70-72` ↔ 23-32 / 23-36 / 23-37)**: `PROVISION_CALLBACK_TOKEN` stays in the site's container environment after activation. In 23-32, once a provision reaches `complete` (paid and activated), does `/api/provision-callback` strictly reject any subsequent `status: "failed"` or `status: "ready"` callbacks authenticated with that token so a live site can never regress its own provision status or become eligible for teardown?
4. **Hook presence in `localnodes_platform.module` (`OrganizerActivation.php:60-61`)**: Is `localnodes_platform_mailer_user__status_activated_build()` present and committed in `html/modules/custom/localnodes_platform/localnodes_platform.module`?

---

### Suggestions

1. **Acquire a Drupal lock in `OrganizerActivation::activate()` (`OrganizerActivation.php:95`)**:
   Inject `@lock` (`LockBackendInterface`) into `OrganizerActivation` and acquire `localnodes_organizer_activate` before checking `$this->isActivated()`. If the lock cannot be acquired immediately, either call `$this->lock->wait('localnodes_organizer_activate', 5)` and re-check `$this->isActivated()`, or return `'not_ready'` (`409`, which 23-32 already retries). Release the lock in a `finally` block.
2. **Set `READY_SENT=true` before `provision_callback "ready"` (`docker/entrypoint.sh:349-358`)**:
   Move `READY_SENT=true` to immediately after `$DRUSH state:set "$INSTALL_MARKER" ...` (or immediately before `provision_callback "ready"` at `line 356`, and also set it on the redeploy path at `line 505`) so the `EXIT` trap can never emit a `failed` callback after the install marker is written and `ready` is in flight.
3. **Fail closed on partial `PROVISION_*` environment variables (`docker/entrypoint.sh:304-308`)**:
   If *either* `PROVISION_ID` or `PROVISION_CALLBACK_TOKEN` (or `PROVISION_CALLBACK_URL`) is set without the others, abort with a non-zero exit code instead of falling through to the manual `localnodes:organizer-welcome` branch. Also remove the dead `provision_callback "creating_user"` call from the manual branch (`docker/entrypoint.sh:322`).

---

### Risk Assessment

**MEDIUM**

- **Justification:** Authentication on `POST /localnodes/activate`, constant-time token comparison, secret/PII redaction, and the blocked-at-install organizer lifecycle are well-designed and cleanly implemented. The rating is **MEDIUM** (rather than LOW) due to three edge cases that affect money/handover reliability: (1) the lack of a concurrency lock in `OrganizerActivation::activate()` across synchronous SMTP I/O (`OrganizerActivation.php:95-129`), (2) `READY_SENT=true` being set after `provision_callback "ready"` (`docker/entrypoint.sh:356-357`), and (3) `SIGNUP_RUN` failing open to `localnodes:organizer-welcome` if only one of `PROVISION_ID` / `PROVISION_CALLBACK_TOKEN` is populated (`docker/entrypoint.sh:305-329`).


## 23-36

### Summary

Plan 23-36 introduces `.github/workflows/teardown-instance.yml` to perform automated deletion of a Coolify application and its volumes in the two Tom-approved cases (unpaid first payment under B-1, or a build that failed twice under D-18).

**Plan vs. Built Code Comparison:**
- **Where code and plan diverge:** Task 1 of `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-36-PLAN.md:127` initially only specified skipping the result callback when `callback_url` was invalid (refined in Task 2 at `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-36-PLAN.md:174`). The built workflow in `.github/workflows/teardown-instance.yml:76-85` validates `provision_id` and `callback_url` first, sets `REPORT_OK=true`, and then validates `subdomain`. In Step 5 (`.github/workflows/teardown-instance.yml:239-242`), the result callback is skipped unless `REPORT_OK=true`. **The built code is right**: it avoids computing an HMAC over an unvalidated `provision_id` or sending a bearer token to an unvalidated `callback_url`, while still reporting `result: "refused"` when only `subdomain` fails validation.
- **Missing excerpts note:** Only `.github/workflows/teardown-instance.yml` is included in the built code excerpts; `scripts/ops/tests/teardown-workflow.test.sh`, `scripts/ops/tests/fake-coolify-teardown.py`, and `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-CONTEXT.md` were not provided in the prompt.

---

### Strengths

- **Defense-in-depth shell and secret hygiene:** Every workflow input and secret is passed exclusively via `env:` blocks with no `${{ }}` expressions inside `run:` blocks (`.github/workflows/teardown-instance.yml:64-68`, `.github/workflows/teardown-instance.yml:101-105`), eliminating GitHub Actions script injection.
- **Masking before use and silent bodies:** The derived HMAC bearer token is masked with `::add-mask::` immediately upon derivation before being validated or written to `$GITHUB_ENV` (`.github/workflows/teardown-instance.yml:115-118`). All HTTP response bodies go to temporary files or `/dev/null` and are never echoed to the public run logs.
- **Fail-closed Coolify list parsing and pre-DELETE re-read:** Non-array responses from `/applications` fail closed (`.github/workflows/teardown-instance.yml:150-151`), multiple apps with the same tag abort with `refused` (`.github/workflows/teardown-instance.yml:167-169`), and `GET /applications/$APP_UUID` re-verifies `.description == $tag` immediately before `DELETE` (`.github/workflows/teardown-instance.yml:192-197`).
- **Idempotent repeat teardown:** Concurrency is serialized per `provision_id` with `cancel-in-progress: false` (`.github/workflows/teardown-instance.yml:49-51`), and a second run after a completed teardown cleanly observes `TAGGED_COUNT -eq 0` and reports `RESULT=gone` (`.github/workflows/teardown-instance.yml:170-175`).

---

### Concerns

1. **[HIGH] Unpinned `callback_url` input allows bypassing Guard 1 (`teardown-check`) to delete a live, paid site and exfiltrates the per-provision HMAC bearer token** — `.github/workflows/teardown-instance.yml:54`, `.github/workflows/teardown-instance.yml:80-82`, `.github/workflows/teardown-instance.yml:122-135`, `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-36-PLAN.md:217`
   - **Deletion guard & Auth/Secret impact:** As noted in `.github/workflows/teardown-instance.yml:13-14`, *"A live, paid site carries its tag too, so the tag alone would let a mistaken dispatch delete a paying community."* Threat `T-23-161` (`.planning/workstreams/v4/phases/23-self-serve-onboarding/23-36-PLAN.md:217`) relies on Guard 1 (`GET {callback_url}/api/teardown-check`) to stop a mistaken or forged dispatch from deleting a paid site.
   - However, while `COOLIFY_API` is hardcoded to `https://coolify.localnodes.xyz/api/v1` (`.github/workflows/teardown-instance.yml:54`), `callback_url` is a caller-supplied input checked only against `^https://[A-Za-z0-9.-]+(:[0-9]{1,5})?$` (`.github/workflows/teardown-instance.yml:80`).
   - If a compromised `actions: write` token, rogue dispatch, or non-production sign-up environment dispatches the workflow with a live site's `provision_id` and `subdomain` and sets `callback_url` to an attacker-controlled (or dev/staging) `https://` origin:
     1. Step 2 sends `Authorization: Bearer $TOKEN` (`HMAC-SHA256(provision_id, PROVISION_CALLBACK_SECRET)`) to that origin (`.github/workflows/teardown-instance.yml:122-125`), leaking the valid per-provision bearer token for that `provision_id` (which is also valid against the real sign-up app's callback endpoints).
     2. That origin can respond `200 {"teardown": true}`, satisfying Guard 1 and causing Steps 3–4 to permanently delete the live, paid site and its volumes from production Coolify.

2. **[MEDIUM] Substring match `contains($fqdn)` on `docker_compose_domains` falsely refuses teardown whenever another site's subdomain ends with `$SUBDOMAIN`** — `.github/workflows/teardown-instance.yml:94`, `.github/workflows/teardown-instance.yml:156-166`
   - `FQDN` is `${SUBDOMAIN_INPUT}.localnodes.xyz` (`.github/workflows/teardown-instance.yml:94`).
   - Step 3 checks `select((.docker_compose_domains | tostring) | contains($fqdn))` (`.github/workflows/teardown-instance.yml:158`).
   - In `jq`, `"https://west-portland.localnodes.xyz" | contains("portland.localnodes.xyz")` or `"https://my-demo.localnodes.xyz" | contains("demo.localnodes.xyz")` is `true` because `portland.localnodes.xyz` is a suffix of `west-portland.localnodes.xyz`.
   - Whenever any existing Coolify app has a subdomain ending with `$SUBDOMAIN`, `ON_FQDN_FOREIGN` will be `> 0` (`.github/workflows/teardown-instance.yml:164`) and teardown of `$SUBDOMAIN` will always abort with `RESULT=refused`. (While this fails closed with respect to deletion, it breaks automated cleanup for any suffix-colliding subdomain.)

3. **[MEDIUM] `subdomain` is never cross-checked against `/api/teardown-check` or against the tagged app's own `docker_compose_domains`** — `.github/workflows/teardown-instance.yml:123`, `.github/workflows/teardown-instance.yml:160-180`, `.github/workflows/teardown-instance.yml:192-197`
   - `/api/teardown-check` is queried only with `?provision_id=$PROVISION_ID_INPUT` (`.github/workflows/teardown-instance.yml:123`); `subdomain` is not passed or verified.
   - Step 3 finds `TAGGED_UUIDS` across all Coolify apps solely by `.description == $tag` (`.github/workflows/teardown-instance.yml:160`) and only checks `$FQDN` for *foreign* apps (`ON_FQDN_FOREIGN`). If the tagged app has a non-empty `docker_compose_domains`, neither Step 3 nor Step 4 (`.github/workflows/teardown-instance.yml:196`) verifies that the tagged app's domain actually matches `$FQDN`. If `subdomain` and `provision_id` in the dispatch inputs do not belong to the same site (and nothing sits on `subdomain`), the workflow deletes the app matching `provision_id` on its actual domain while recording the wrong `subdomain` in the step summary (`.github/workflows/teardown-instance.yml:274`).

4. **[MEDIUM] TOCTOU window between Step 2 (`teardown-check`) and Step 4 (`DELETE`), plus separate concurrency group from `provision-instance.yml`** — `.github/workflows/teardown-instance.yml:49-51`, `.github/workflows/teardown-instance.yml:122-135`, `.github/workflows/teardown-instance.yml:192-204`
   - **Payment vs. teardown race:** Because paid sites keep the `ln-provision:{provision_id}` tag in Coolify (`.github/workflows/teardown-instance.yml:13-14`), Step 4's re-read of Coolify (`.github/workflows/teardown-instance.yml:192-197`) cannot detect if a user's 3DS completion or `confirm-payment` succeeded *after* Step 2 (`teardown-check`) returned `{"teardown": true}`. Avoiding "a charge with no working site" depends completely on 23-37 atomically locking out payment confirmation before answering `{"teardown": true}`.
   - **Provision vs. teardown race:** The concurrency group is `teardown-${{ inputs.provision_id }}` (`.github/workflows/teardown-instance.yml:50`), which does not serialize against `provision-instance.yml`. If teardown is ever dispatched while `provision-instance.yml` is still queued or running for the same `provision_id`, `teardown-instance.yml` can finish with `RESULT=gone` (`.github/workflows/teardown-instance.yml:170-174`) before `provision-instance.yml` creates the Coolify app, leaving an unpaid site running after teardown reported completion.

5. **[LOW] Unbounded `curl` calls without timeouts, no retry on `teardown-result`, and misleading success log on callback failure** — `.github/workflows/teardown-instance.yml:59`, `.github/workflows/teardown-instance.yml:122`, `.github/workflows/teardown-instance.yml:145`, `.github/workflows/teardown-instance.yml:192`, `.github/workflows/teardown-instance.yml:200`, `.github/workflows/teardown-instance.yml:210`, `.github/workflows/teardown-instance.yml:254-259`
   - None of the six `curl` invocations specify `--connect-timeout` or `--max-time`. A stalled socket on Coolify can consume the 15-minute job timeout (`.github/workflows/teardown-instance.yml:59`) and prevent Step 5 (`if: always()`) from reporting the result.
   - Step 5 (`.github/workflows/teardown-instance.yml:255-259`) makes a single POST attempt with no retry on transient 5xx/network errors, and even when `curl` fails and prints `"Warning: result callback failed (non-fatal)"`, line 259 still unconditionally prints `"Result reported: $WORD"`.

6. **[LOW] Fallback token derivation in Step 5 omits the 64-hex format check, and `stop()` in Step 4 leaves `$BODY_FILE` on disk** — `.github/workflows/teardown-instance.yml:117`, `.github/workflows/teardown-instance.yml:184-204`, `.github/workflows/teardown-instance.yml:246-253`
   - Step 2 validates `[[ "$TOKEN" =~ ^[0-9a-f]{64}$ ]]` (`.github/workflows/teardown-instance.yml:117`), whereas Step 5's fallback derivation (`.github/workflows/teardown-instance.yml:247-250`) only checks `[ -z "$BEARER" ]`.
   - In Step 4, early exits via `stop()` on lines 195, 197, and 204 do not `rm -f "$BODY_FILE"`.

---

### Cross-Plan Open Questions (Cannot Verify from 23-36 Alone)

1. **Atomic state transition in 23-37 `/api/teardown-check` vs. `/api/confirm-payment` and Stripe webhooks (23-32 / 23-37):** Does `/api/teardown-check` (or the teardown trigger in 23-37) atomically transition the sign-up record in Redis to a terminal/non-payable teardown state *before* returning `200 {"teardown": true}`, so a concurrent `confirm-payment` request or late Stripe webhook cannot mark the site paid while Steps 3–4 are deleting it?
2. **Lifecycle of `provision-instance.yml` before teardown dispatch (23-32 / 23-37):** Is `teardown-instance.yml` guaranteed by 23-37 to be dispatched only *after* `provision-instance.yml` has terminated (e.g., after `ready` or second build failure), or can a 3DS expiry / payment decline / cron sweep trigger teardown while a provision run is still active?
3. **HMAC token scope across endpoints (23-11 / 23-37):** `TOKEN` is `HMAC-SHA256(provision_id, PROVISION_CALLBACK_SECRET)` (`.github/workflows/teardown-instance.yml:115`), identical to `provision-instance.yml`. Does 23-37 enforce state transitions on `/api/teardown-result` so a token cannot mark a live site's record as `deleted`?
4. **Handling of `result: "gone"` vs. `"refused"` / `"failed"` in 23-37:** Does 23-37 treat `"gone"` identically to `"deleted"` (releasing any held state without re-dispatching) and stop automated retries on `"refused"` / `"failed"` so it doesn't loop?

---

### Suggestions

1. **Pin or allowlist `callback_url` (`.github/workflows/teardown-instance.yml:80`):** Restrict `CALLBACK_URL_INPUT` to the canonical sign-up app origin(s) (e.g., `^https://(www\.|onboarding\.)?localnodes\.xyz$` or compare against a repository variable ` vars.SIGNUP_APP_URL`) so a forged or misconfigured dispatch cannot point Guard 1 at an arbitrary server or exfiltrate the HMAC bearer token.
2. **Match `FQDN` on hostname boundaries (`.github/workflows/teardown-instance.yml:158`):** Replace `contains($fqdn)` with a boundary-aware regex in `jq`—e.g., `test("(^|[^a-z0-9-])" + ($fqdn | gsub("\\."; "\\.")) + "([^a-z0-9.-]|$)")`—so `west-portland.localnodes.xyz` does not match `portland.localnodes.xyz`.
3. **Verify `subdomain` on both ends (`.github/workflows/teardown-instance.yml:123`, `.github/workflows/teardown-instance.yml:160`):** Pass `&subdomain=$SUBDOMAIN_INPUT` to `/api/teardown-check` (or verify that if the tagged Coolify app has a non-empty `docker_compose_domains`, it contains `$FQDN`).
4. **Share concurrency group with provisioning or verify terminal provision state (`.github/workflows/teardown-instance.yml:50`):** Use a shared per-instance concurrency group (e.g., `instance-${{ inputs.provision_id }}`) across `provision-instance.yml` and `teardown-instance.yml` so teardown cannot race an active provisioning run.
5. **Add `curl` timeouts and callback retry (`.github/workflows/teardown-instance.yml:122`, `.github/workflows/teardown-instance.yml:255`):** Add `--connect-timeout 10 --max-time 30` to all `curl` calls (`--max-time 10` in the poll loop) and `--retry 2 --retry-delay 2` on the `teardown-result` POST.

---

### Risk Assessment

**MEDIUM**

- **Justification:** Under normal, uncompromised operation from the production sign-up app, the dual guard (sign-up app confirmation + `ln-provision:{provision_id}` tag check with pre-DELETE re-read) and `env:`-only variable handling are well-constructed and fail closed. However, three factors elevate the risk from LOW to MEDIUM:
  1. `callback_url` is not pinned to `localnodes.xyz` (`.github/workflows/teardown-instance.yml:80`), which undermines Threat `T-23-161`'s mitigation against a forged/misconfigured dispatch deleting a live, paid site and leaks the per-provision HMAC token to whatever `https://` host is passed.
  2. `contains($fqdn)` (`.github/workflows/teardown-instance.yml:158`) will cause false `refused` failures whenever an existing site's subdomain ends with the target `subdomain`.
  3. Preventing a paid site from being deleted during the Step 2 -> Step 4 window relies on cross-plan mutual exclusion in 23-37 (`teardown-check` vs. `confirm-payment`) because paid sites retain their `ln-provision:{provision_id}` tag in Coolify.


## 23-37

### Summary

Plan 23-37 implements the declined-payment and 3DS-hold teardown lifecycle (`stopProvision` extensions, `sweepHeld`, `sweepTeardowns`), the workflow callback guards (`/api/teardown-check` and `/api/teardown-result`), the owner-only 3DS redirect (`POST /api/confirm-payment`), and the `/success` held/declined/expired-hold UI states.

#### Plan vs. Built Code Divergences
Where the built code diverges from the initial task descriptions in `23-37-PLAN.md`, **the built code is right in all three places**:
1. **Expired 3DS hold copy and mail (`Q-held-expiry`):** The initial task text defaulted to reusing the `declined` screen and sending no mail on `held_expired`, while the appended *Orchestrator answers, 2026-11-08 (billing set)* directed adding the distinct `"Payment not confirmed"` screen (`PaymentNotConfirmed`) and `"We've removed your site"` email (`buildRemovedMail()`). The built code (`server/utils/retry-stop.ts:442`, `app/pages/success.vue:44,55,102`) follows the Orchestrator ruling.
2. **Hold timestamp timezone formatting (`Q-time`):** The initial task text specified UTC everywhere, whereas the Orchestrator ruling specified browser-local timezone on the page and checkout-stored timezone (fallback UTC) in the email. The built code (`server/utils/teardown.ts:166`) implements the Orchestrator ruling via `formatHeldUntil(Number(state.heldUntil), mailTimeZone(signup.timeZone))`.
3. **Recovery queue on paid-invoice abort (`handBackPaid`):** Plan Task 1 only specified resetting `status: 'ready', billing: 'pending'`, removing `TEARDOWN_INDEX`, and calling `deps.onPaid`. The built code (`server/utils/retry-stop.ts:499-509`) also removes `HELD_INDEX`, adds the session back to `BILLING_INDEX`, and wraps `deps.onPaid(provisionId)` in a `try/catch`. Adding `BILLING_INDEX` and catching errors is strictly better than the plan: if `onPaid` fails transiently or hits a lock contention, the `billing` cron step will recover the paid customer instead of leaving them stranded in `status: 'ready'`.

---

### Strengths

- **Void-before-undo ordering with Stripe state re-verification (`server/utils/retry-stop.ts:519-549, 576-580`):** `voidAndCancel` runs before any hold, lock, card, invite, capacity, AI key, or app resource is touched. If `voidInvoice` throws because the customer paid milliseconds earlier, lines `532-535` re-retrieve the invoice from Stripe and abort into `handBackPaid` when `fresh.status === 'paid'`.
- **Zero leakage of `hostedInvoiceUrl` (`server/utils/teardown.ts:315, 331-346`, `server/api/confirm-payment.post.ts:13-30`):** The Stripe hosted invoice URL is never serialized to the client or logs. The owner-only `POST /api/confirm-payment` checks `sameSessionHash`, enforces `url.startsWith('https://invoice.stripe.com/')` against open redirects, and responds with `303`, `Cache-Control: no-store`, and `Referrer-Policy: no-referrer`.
- **Pre-read authentication on cross-service workflow routes (`server/utils/teardown.ts:87-97, 115-133`):** Both `handleTeardownCheck` and `handleTeardownResult` validate `PROVISION_ID_PATTERN` and the per-provision HMAC bearer token (`hasValidProvisionToken`) before issuing any Redis command.
- **Hardened QStash signature verification (`server/utils/cron-sweep.ts:224-248`):** Explicitly guards against `@upstash/qstash` Receiver pitfalls (`devMode: false`, non-empty signing keys and URL) and suppresses error details that would echo the token subject or body hash.

---

### Concerns

- **[HIGH] `handBackPaid` mutates `provision:{sid}` outside `withBillingLock` and can clobber a concurrent `invoice.paid` webhook completion (`server/utils/retry-stop.ts:494-511`, `server/utils/teardown.ts:220-255`)**
  - In `sweepHeld` (`server/utils/teardown.ts:220-242`), once `now >= heldUntil` and `invoice.status !== 'paid'`, the code writes `status: 'declined', billing: 'declined', teardownReason: 'held_expired'` inside `withBillingLock` **before** the invoice is voided in Stripe, and then releases `withBillingLock` before calling `stopProvision(sid, stopDeps)` at line `254`.
  - If the customer completes 3DS payment on Stripe in the window between `teardown.ts:224` (`invoices.retrieve`) and `retry-stop.ts:531` (`invoices.voidInvoice`), two races occur:
    1. Stripe's `invoice.paid` webhook can run `onFirstInvoicePaid` (acquiring `withBillingLock`, activating Drupal, and setting `status: 'complete', billing: 'paid', subscriptionId: 'sub_...'`) while `stopProvision` is concurrently executing `voidAndCancel` (under `provision:{sid}:stopping`, not `withBillingLock`). When `voidAndCancel` sees `invoice.status === 'paid'` and calls `handBackPaid` (`server/utils/retry-stop.ts:498`), `handBackPaid` unconditionally executes:
       `await redis.hset(stateKey(sessionId), { status: 'ready', billing: 'pending', teardownReason: '', updatedAt: ... })`
       without acquiring `withBillingLock` or checking if `subscriptionId` / `status === 'complete'` is now set. If `onFirstInvoicePaid` then short-circuits because `subscriptionId` is already present, `provision:{sid}.status` remains stuck at `'ready'` for a paid, activated site.
    2. Because `sweepHeld` sets `status: 'declined'` (`server/utils/teardown.ts:231`) *before* `voidInvoice` succeeds in Stripe, any poll from `/success` during that window sees `status: 'declined'`, renders `PaymentNotConfirmed`, and permanently stops client polling even when `voidAndCancel` subsequently detects the payment and calls `handBackPaid`.

- **[HIGH] `teardownApproved` and `runStop` do not fence against `invoiceId` / `pendingSubscriptionId` when `failedAttempts >= 2` or when `invoiceId` is missing (`server/utils/teardown.ts:76-81`, `server/utils/retry-stop.ts:519-522, 563-580`, `server/utils/cron-sweep.ts:127`)**
  - In `server/utils/teardown.ts:76-81`:
    ```ts
    function teardownApproved(state: Record<string, unknown>): boolean {
      if (state.subscriptionId || state.status === 'complete') return false
      const reason = String(state.teardownReason ?? '')
      if ((reason === 'declined' || reason === 'held_expired') && isTrue(state.stopInvoice)) return true
      return Number(state.failedAttempts ?? 0) >= MAX_FAILURES
    }
    ```
    If `reason` is `'declined'` or `'held_expired'` and `stopInvoice` is **not** `true`, line `79` evaluates to `false` and **falls through to line `80`** (`Number(state.failedAttempts ?? 0) >= MAX_FAILURES`) instead of returning `false`.
  - Furthermore, `recordFailure` (`server/utils/retry-stop.ts:284-286`), `settleProvisional` (`server/utils/retry-stop.ts:243-254`), and `sweepStops` (`server/utils/cron-sweep.ts:127`) only skip records where `isTrue(state.stopped) || state.subscriptionId`—they do **not** guard against `state.status === 'ready' || state.status === 'held' || state.status === 'complete' || state.invoiceId || state.pendingSubscriptionId`. If an attempt-2 sign-up reaches `ready`/`held` (creating `invoiceId` and `pendingSubscriptionId`) and a late workflow/provisional failure callback arrives before `subscriptionId` is written, `runStop` (`server/utils/retry-stop.ts:563-568`) sets `reason = 'build_failed'` (`unpaid = false`), **skips `stopInvoice` (`retry-stop.ts:577`)**, leaves the Stripe invoice/subscription open (or paid!), and dispatches `teardown-instance.yml`, which `teardownApproved` (`teardown.ts:80`) approves because `failedAttempts >= 2`.
  - Similarly, in `voidAndCancel` (`server/utils/retry-stop.ts:520-522`), if `unpaid` is `true` (`declined` or `held_expired`) but `state.invoiceId` is missing/empty due to a partial write, `voidAndCancel` returns `'done'` without talking to Stripe, setting `stopInvoice: true` (`retry-stop.ts:579`) and approving app deletion without having verified or voided an invoice.

- **[MEDIUM] `sweepHeld` sends the `"Confirm your payment"` email to already-expired holds right before tearing them down, and treats a missing/malformed `heldUntil` as immediately expired (`server/utils/teardown.ts:210-214`)**
  - In `server/utils/teardown.ts:210-213`:
    ```ts
    if (!isTrue(state.heldMailSent)) {
      if (await sendHeldMail(sid, deps) === 'sent') counts.mailed++
    }
    if (now < Number(state.heldUntil ?? 0)) continue
    ```
    Because `sendHeldMail` runs **before** the `now < heldUntil` check, if initial mail delivery failed and `sweepHeld` processes the record once `now >= heldUntil` (or when `heldUntil` is forced into the past in the 23-23 live test), `sweepHeld` sends the `"Confirm your payment"` email and then *immediately* in the same loop iteration marks the hold expired, voids the invoice, tears down the site, and sends the `"We've removed your site"` email (`removed-mail-{provisionId}`). Also, if `sendHeldMail` throws when `now >= heldUntil`, the exception skips expiring the overdue hold in that tick.
  - On line `213`, `Number(state.heldUntil ?? 0)` evaluates to `0` if `state.heldUntil` is missing/empty, and `NaN` if `state.heldUntil` is a non-numeric string (e.g., an ISO timestamp). In both cases `now < 0` and `now < NaN` evaluate to `false`, causing `sweepHeld` to immediately expire and tear down the sign-up.

- **[MEDIUM] TTL expiration gap on `provision:by-id:{provisionId}` and `provision:{sid}` across 23-hour 3DS holds (`server/utils/retry-stop.ts:648-654`, `server/utils/teardown.ts:90, 123, 230-237`)**
  - A 3DS hold lasts 23 hours (`heldUntil`), whereas `PROVISION_TTL` is 24 hours (`86400`s, `server/utils/retry-stop.ts:148`). When `held_expired` triggers after 23+ hours:
    1. `runStop` (`server/utils/retry-stop.ts:650`) extends the TTL of `provision:${sid}` to `UNPAID_KEEP_SECONDS` (72h) only at the *very end* of `runStop` (after `stopApp` succeeds), and never extends the TTL of `provision:by-id:${provisionId}` or `signup:${provisionId}`.
    2. When `teardown-instance.yml` runs in GitHub Actions and calls `GET /api/teardown-check` (`server/utils/teardown.ts:90`) and `POST /api/teardown-result` (`server/utils/teardown.ts:123`), both routes look up `provision:by-id:${provisionId}`. If `provision:by-id:${provisionId}` was created with a 24h TTL at checkout and not extended to 72h, any GitHub Actions queueing delay (~30–60m after a 23h15m hold) will cause `provision:by-id:${provisionId}` to expire, returning `404 { teardown: false }` and stranding the Coolify app.

- **[LOW] Legacy `provision:{sid}:stop` string key vs. 23-21 reconciliation script (`server/utils/retry-stop.ts:162, 560`)**
  - `runStop` writes a string key `provision:${sid}:stop` (`stopKey(sessionId)`) on line `560` that is never read anywhere. The plan's hand-off to `23-21 (runbook)` notes: *"the script skips `sweep:*` keys and treats `provision:{sid}:billing` and `:stopping` as string keys."* If the 23-21 script iterates `provision:*` and calls `HGETALL` on keys other than `:billing` and `:stopping`, it will hit `WRONGTYPE` on `provision:{sid}:stop` (as well as `:lock`, `:failed:{attempt}`, and `provision:by-id:*`).

- **[LOW] Native form POST to `/api/confirm-payment` renders raw JSON `404` if clicked after cookie expiry or after payment completes in another tab (`server/api/confirm-payment.post.ts:28-29`)**
  - Because `PaymentHeld.vue` uses a standard `<form method="post" action="/api/confirm-payment">`, the browser performs a full-page navigation. If the user already confirmed payment via their email link in another tab (`state.status !== 'held'`) or their 2-hour `ln_invite` cookie just expired before the next status poll hid the button, the browser lands on raw JSON `{"message":"Not Found"}` at `/api/confirm-payment`.

---

### Cross-Plan Open Questions (Unverifiable from 23-37 Excerpts Alone)

1. **23-32 (`billing.ts`):** When `onFirstInvoicePaid` runs, does it write `subscriptionId` to `provision:{sid}` *immediately* upon verifying the Stripe invoice is `paid` (before calling 23-35's Drupal `/activate` endpoint), or only *after* Drupal activation succeeds? If only after Drupal activation succeeds, a paid sign-up whose Drupal activation is retrying has neither `subscriptionId` nor `status === 'complete'`.
2. **23-32 (`billing.ts`):** Does `onFirstInvoicePaid` accept a sign-up whose `status` was set to `'declined'` by `sweepHeld` (`server/utils/teardown.ts:231`) if the `invoice.paid` webhook arrives before `stopProvision` runs `handBackPaid`? And does 23-32 extend the TTL of `provision:by-id:{provisionId}` and `signup:{provisionId}` to 72 hours (`KEEP_SECONDS`) when entering `held` / `declined`?
3. **23-37 non-excerpted files (`server/utils/invites.ts`, `server/utils/provision-handlers.ts`):**
   - Does `reopenInvite` in `invites.ts` check-and-delete `invite:u:{inviteId}` atomically (e.g., via Lua `eval`) so it cannot race a concurrent checkout session claim?
   - Does `handleProvisionStatus` in `provision-handlers.ts` return `heldExpired: true` (used by `app/pages/success.vue:26,44,102`) when `status === 'declined'` and `teardownReason === 'held_expired'`?

---

### Suggestions

1. **Fix `teardownApproved` and `runStop` guards (`server/utils/teardown.ts:76-81`, `server/utils/retry-stop.ts:520-522, 563-580`):**
   - In `teardownApproved`:
     ```ts
     function teardownApproved(state: Record<string, unknown>): boolean {
       if (state.subscriptionId || state.status === 'complete' || state.billing === 'paid') return false
       const reason = String(state.teardownReason ?? '')
       if (reason === 'declined' || reason === 'held_expired') return isTrue(state.stopInvoice)
       if (state.invoiceId || state.pendingSubscriptionId) return false
       return reason === 'build_failed' && Number(state.failedAttempts ?? 0) >= MAX_FAILURES
     }
     ```
   - In `voidAndCancel` (`server/utils/retry-stop.ts:520-522`), require `invoiceId` to be present (throw if `!invoiceId` on an `unpaid` teardown so `stopInvoice` is never set to `true` without checking Stripe).
   - In `recordFailure`, `settleProvisional`, and `sweepStops`, refuse to count build failures or schedule `build_failed` stops once `state.status` is `'ready'`, `'held'`, `'declined'`, or `'complete'`.

2. **Coordinate `handBackPaid` with `withBillingLock` and avoid premature `status: 'declined'` (`server/utils/retry-stop.ts:494-511`, `server/utils/teardown.ts:220-255`):**
   - In `handBackPaid`, re-read `provision:{sid}` (ideally under `withBillingLock`) and do not overwrite `status` back to `'ready'` or `billing` back to `'pending'` if `state.subscriptionId` is set or `state.status === 'complete'`.

3. **Guard `heldUntil` and only send held mail before expiry in `sweepHeld` (`server/utils/teardown.ts:210-214`):**
   ```ts
   const heldUntil = Number(state.heldUntil)
   if (!Number.isFinite(heldUntil) || heldUntil <= 0) {
     counts.errors++
     continue
   }
   if (now < heldUntil) {
     if (!isTrue(state.heldMailSent)) {
       if (await sendHeldMail(sid, deps) === 'sent') counts.mailed++
     }
     continue
   }
   ```

4. **Extend TTL on `provision:by-id:{provisionId}` and `signup:{provisionId}` (`server/utils/retry-stop.ts:560, 650`, `server/utils/teardown.ts:230`):**
   - When transitioning to `declined` / running `runStop`, refresh `expire` to `UNPAID_KEEP_SECONDS` on `provision:${sid}`, `provision:by-id:${provisionId}`, and `signup:${provisionId}` at the start of teardown so delayed GitHub Actions teardown runs cannot hit expired lookup keys.

---

### Risk Assessment

**MEDIUM**

- **Justification:** The primary money and security invariants—voiding the invoice before tearing down resources, re-checking Stripe if `voidInvoice` fails due to a last-second payment, authenticating workflow callbacks before Redis reads, and keeping `hostedInvoiceUrl` out of all HTML/JSON responses—are thoughtfully designed and largely well-implemented. However, the race window between `handBackPaid` (which writes `status: 'ready'` outside `withBillingLock`) and a concurrent `invoice.paid` webhook, the fallthrough in `teardownApproved` when `failedAttempts >= 2`, the `sweepHeld` ordering bug that sends `"Confirm your payment"` to already-expired holds (and treats missing/NaN `heldUntil` as expired), and the 24h vs. 23h+ TTL gap on `provision:by-id:{provisionId}` could cause stuck states, duplicate/contradictory emails, or missed app teardowns under real-world timing edge cases. Addressing the HIGH and MEDIUM concerns above will bring the risk down to **LOW**.

---

## Consensus Summary

Both reviewers are source-grounded. Codex read both repos directly and reproduced several races with in-memory fault injection against the real modules (mocked dependencies, read-only sandbox). Argon worked from the inline excerpts only, one plan at a time, so its cross-plan findings are weaker evidence and some of its open questions are answered by code it did not see. Both found the normal path sound. Both found the main risk is in concurrency: billing, the build callbacks and teardown each change the same sign-up record under separate locks, or with no lock.

Paths below are relative to `localnodes-onboarding/` unless they start with `html/`, `docker/` or `.github/`.

### Agreed Strengths

- Payment success alone never publishes `complete`. Activation must succeed first, the bearer is never forwarded on a redirect, and `subscriptionId` is written only once payment is confirmed (`pendingSubscriptionId` is kept apart), which keeps the "a record with `subscriptionId` is never stopped" guard meaningful (`server/utils/billing.ts:219-264`, `:351`, `:547`).
- The Drupal activate route checks the bearer before it reads the body, compares the token and the provision id in constant time with `hash_equals`, returns `no-store` responses, and suppresses Drupal core's second `status_activated` mail. Both reviewers said this departure from the plan was right (`ActivationController.php:69-105`, `OrganizerActivation.php:108`).
- The teardown workflow requires an exact `ln-provision:` tag, refuses foreign or duplicate apps on the domain, re-reads Coolify before `DELETE`, and needs HTTP 200 with `teardown: true` (`.github/workflows/teardown-instance.yml:126-196`).
- Teardown voids the invoice before it undoes anything else, and re-checks Stripe if the void fails. The hosted invoice URL never reaches a client or a log. The confirm route is owner-only and allows only the `invoice.stripe.com` origin (`server/utils/retry-stop.ts:519-549`, `server/utils/teardown.ts:331`).

### Agreed Concerns (raised by both: highest priority)

1. **HIGH: the teardown workflow trusts a `callback_url` chosen by the caller (23-36).** `.github/workflows/teardown-instance.yml:80`, `:115`, `:122`, `:200`. Any HTTPS host passes validation. The workflow then sends that host the provision's HMAC bearer and accepts its `{"teardown":true}` as approval to delete. Someone who can dispatch the workflow could delete a live, paid site and capture its token. The real dispatcher hardcodes the right origin (`server/utils/github.ts:116`), but the workflow does not enforce it. Fix: pin the origin, for example in a repository variable, and reject any other host or port before the token is derived.
2. **HIGH: a `busy` result on an `invoice.paid` webhook is acknowledged with 200 and lost (23-32).** `server/utils/billing.ts:196-200`, `:645`, `:784-794`; `server/api/stripe-webhook.post.ts:37-40`. If the billing lock is held, Stripe never redelivers. The held sweep does not re-read the invoice before the deadline (`server/utils/teardown.ts:213`), so a paid organizer can wait up to 23 hours. Codex reproduced this. Fix: return 503 on `busy`.
3. **HIGH: a paid site can be approved for teardown (23-37 with 23-32).** Codex reproduced a run where `teardown-check` returned 200 while payment was in flight. Payment and activation then succeeded, and the record held `complete`, `billing: paid`, `stopped: true` and `teardownDispatchedAt` at once. Argon found two routes into the same hole. `teardownApproved` falls through to `failedAttempts >= 2` when the reason is `declined`/`held_expired` but `stopInvoice` is unset. The build-failure paths (`recordFailure`, `settleProvisional`, `sweepStops`) do not check `invoiceId`, `pendingSubscriptionId` or a `ready`/`held` status (`server/utils/teardown.ts:76-81`; `server/utils/retry-stop.ts:478`, `:519-522`, `:562-580`; `server/utils/cron-sweep.ts:127`). The workflow's final re-check before `DELETE` looks at the tag only, not at payment (`teardown-instance.yml:196`).
4. **Lock lease and release (23-32).** Codex rated this HIGH, Argon MEDIUM. The 120 s billing lock is never renewed, and the worst case of `chargeAtReady` plus activation backoff runs past 140 s. Release is a separate `GET` then `DEL`, not one compare-and-delete. After an ambiguous error the subscription-create idempotency key changes, and status polls can nudge a retry while the first request may still be in flight at Stripe (`server/utils/billing.ts:52`, `:196-206`, `:494`, `:523-538`, `:572`; `server/utils/provision-handlers.ts:125`).
5. **The site can be charged before it serves HTTP (23-35 with 23-32).** Codex rated this HIGH, Argon LOW. The entrypoint sends `ready` before the final cache rebuild and before Apache starts. Billing charges at once, then stops trying to activate after its retry limit, which leaves a paid but unactivated site with no automatic compensation (`docker/entrypoint.sh:349-356`, `:501-540`; `server/utils/billing.ts:256-270`, `:594`).
6. **MEDIUM: the welcome mail is only protected against sequential repeats (23-35).** `OrganizerActivation::activate()` checks its markers, sends the mail, then writes the markers, with no Drupal lock. Two overlapping activate calls can each send a sign-in link (`OrganizerActivation.php:95-129`). The test only calls activate twice in a row (`OrganizerActivationTest.php:137`).
7. **curl calls in the teardown workflow have no timeouts (23-36).** Codex rated this MEDIUM, Argon LOW. A stalled request can use up the 15-minute job and stop Step 5 from reporting the result (`teardown-instance.yml:192-208`, `:255`).
8. **Public checkout is incomplete once both flags are on (23-32).** Codex rated this MEDIUM, Argon LOW. The public branch creates no provision id or signup record (Codex), and passes `redis: undefined` (Argon), so a stranger without an invite could pay but never be provisioned (`server/utils/checkout.ts:394`; `server/utils/provisioning.ts:69`; `server/api/create-checkout.post.ts:40`).

### HIGH concerns raised by one reviewer

- **Codex, 23-32: concurrent callbacks can overwrite a completed, paid sign-up.** The callback handler and `recordFailure` write from a stale snapshot. Codex reproduced a `failed` callback turning a `complete`, `billing: paid` record into `failed` (`server/utils/provision-handlers.ts:239`, `:247`, `:281`; `server/utils/retry-stop.ts:199-203`). Argon read the `AFTER_READY` guard as protecting this, but the guard is a check-then-write, not an atomic one.
- **Codex, 23-32: a partial write in `markHeld` removes all automatic recovery.** `status: held` is written before the held index. If the index write fails, the billing sweep then drops the member, and the sign-up is in neither index (`server/utils/billing.ts:441`, `:451`, `:732`). Codex reproduced this.
- **Argon, 23-32: `onFirstInvoicePaid` skips a `declined` record.** That breaks the hand-back when the held sweep has already marked the sign-up `declined` and teardown's void step, or a late `invoice.paid`, finds the invoice paid. `billing-wiring.ts:69` also swallows the `skipped` result, and `markPaid` only resets `held` to `ready` and does not remove the teardown index (`server/utils/billing.ts:357`, `:403`, `:648-653`).
- **Argon, 23-37: `handBackPaid` writes outside the billing lock.** It unconditionally sets `status: ready, billing: pending` and can overwrite a concurrent `invoice.paid` completion. The held sweep also writes `declined` before the void succeeds, so `/success` can show "Payment not confirmed" and stop polling for a site that then gets handed back as paid (`server/utils/retry-stop.ts:494-511`; `server/utils/teardown.ts:220-255`).

### MEDIUM and LOW, single reviewer

- Codex, MEDIUM (23-37): a failing notification mail blocks payment settlement and cleanup, both in the held sweep (`teardown.ts:210-256`) and before teardown dispatch (`retry-stop.ts:615`).
- Codex, MEDIUM (23-37): the page and the mail say "we've removed your site" before deletion is confirmed; a later `refused`/`failed` result only adds fields (`retry-stop.ts:615-649`; `teardown.ts:127`, `:230`; `success.vue:102`).
- Argon, MEDIUM (23-32): `onDeclined`/`onHeld` run inside the billing lock, so if teardown finds the invoice paid, its `onPaid` call returns `busy` on the same lock (`billing.ts:414`, `:454`; `billing-wiring.ts:47`, `:69`).
- Argon, MEDIUM (23-32): `billingTries` has no cap, and an `invoices.retrieve` error is always treated as "pending"; a `rejected` or given-up sign-up keeps nudging every 10 s (`billing.ts:373-381`, `:557-560`; `provision-handlers.ts:125`).
- Argon, MEDIUM (23-35): `READY_SENT=true` is set only after the `ready` callback returns, so a SIGTERM during that call can send `failed` after `ready` (`entrypoint.sh:349-358`).
- Argon, MEDIUM (23-35): if only one of `PROVISION_ID` and `PROVISION_CALLBACK_TOKEN` is set, a sign-up site falls through to the manual branch, which creates an active organizer and mails a login with no charge (`entrypoint.sh:304-329`).
- Argon, MEDIUM (23-36): matching the domain with `contains($fqdn)` refuses teardown when another site's subdomain ends with the target, for example `west-portland` against `portland`. This fails closed (`teardown-instance.yml:158`).
- Argon, MEDIUM (23-36): `subdomain` is never checked against `teardown-check` or against the tagged app's own domain (`teardown-instance.yml:123`, `:160-197`).
- Argon, MEDIUM (23-36): the teardown concurrency group is separate from `provision-instance.yml`, so teardown could report `gone` before a queued provision run creates the app (`teardown-instance.yml:50`).
- Argon, MEDIUM (23-37): the held sweep sends "Confirm your payment" to holds that have already expired, just before tearing them down, and treats a missing or NaN `heldUntil` as expired (`teardown.ts:210-214`).
- Argon, MEDIUM (23-37): the 23 h hold runs close to the 24 h TTL. `provision:by-id:` and `signup:` are never extended, so a delayed workflow can get 404 from `teardown-check` and leave the app in place (`retry-stop.ts:648-654`; `teardown.ts:90`, `:123`).
- Argon, LOW: the unused `provision:{sid}:stop` string key could trip 23-21's reconciliation script with `WRONGTYPE` (`retry-stop.ts:162`, `:560`). The native-form POST to `/api/confirm-payment` lands on raw JSON 404 after the cookie expires or the payment is made in another tab (`confirm-payment.post.ts:28-29`). Step 5's fallback token has no format check, and `$BODY_FILE` is left on disk (`teardown-instance.yml:117`, `:246-253`). The hook in `localnodes_platform.module` is missing from 23-35's `files_modified` (Codex confirmed it exists at `localnodes_platform.module:76`).

### Divergent Views

- **Severity.** Codex rated all four plans HIGH risk and would hold release. Argon rated 23-32 HIGH until its two HIGHs are fixed, and 23-35, 23-36 and 23-37 MEDIUM. Most of the gap comes from what each could see. Argon's 23-36 run could not see that the onboarding app is the only intended dispatcher, and its 23-37 run could not see billing's lock. Codex traced across both repos and reproduced the races.
- **Charging before HTTP is ready** (Codex HIGH, Argon LOW). Argon assumed the activation backoff covers the Apache start window. Codex traced the retry cap and found no compensation once it is used up.
- **The `AFTER_READY` callback guard.** Argon listed it as a strength. Codex showed it is not atomic and reproduced a regression from `complete` to `failed`.
- **Plan versus built code.** Argon judged the built code right wherever it differs from the plan text: the 404 JSON on the activate route, suppressing the core activation mail, the nullable email factory, the `subscriptionId` fallback on `onFirstInvoicePaid`, expanding `latest_invoice` with `uncollectible` treated as declined, the extra `handBackPaid` re-queue, and the expired-hold screen and timezone rulings. Codex agreed on the mail suppression and the expired-hold screen. Neither reviewer asked for any plan text to be restored.

## Fixes

- **Item 1 (23-36, the teardown `callback_url`): fixed 2026-11-09.** The origin is pinned as `SIGNUP_ORIGIN: https://localnodes.xyz`, a literal in the workflow file. Any other `callback_url` is refused before any request: no token, no Coolify call, no delete and no result post. A contract test compares the pin with the onboarding dispatcher's literal. fresh3 `a8bbd0f1` (RED) and `f7b292a2` (fix). Details are in 23-36-SUMMARY.md, "Review fix (2026-11-09)".
- **Item 2 (23-32, `invoice.paid` on a busy billing lock): fixed 2026-11-09.** The webhook answers 503 and writes nothing, and the redelivery pays once. onboarding `2d18233` (RED) and `bf746dd` (fix). Details, and the list of webhook branches, are in 23-32-SUMMARY.md, "Review fix (2026-11-09)".
- Items 3 to 8 go to 23-43, "sign-up lifecycle hardening" (the orchestrator's Answer to the ESCALATION, 2026-11-09).


---

# Round: 23-43 pre-build (2026-11-09)

<!-- Round 2 of the 2-round breaker for the 23-32/35/36/37 findings. Appended; the round above is unchanged. -->

## How this round ran

- **Scope:** only `23-43-PLAN.md` ("sign-up lifecycle hardening"), selected with `--plan-file`, run as `--phase 23 --codex --antigravity`. **Pre-build:** 23-43 is not built. Both reviewers were pointed at the built code it changes and asked to check that it fixes the earlier round's HIGHs 3 to 8, plus Tom's automatic-refund ruling. The prompt asked nine focus questions: the lease and fencing, Lua atomicity, paid-site teardown, a refunded or torn-down sign-up being charged, the refund race, Stripe idempotency, probe-before-charge, the `provision-instance.yml` pin, and anything missing.
- **Code state reviewed:** fresh3-p23 `main` at 1a8d927e (the plan with the orchestrator's 23-43 answers). Onboarding `lane/phase-23` at bf746dd.
- **Codex:** ran through the GSD lane (`review-lane invoke --slug codex --explicit`) with the full prompt: PROJECT.md head, the Phase 23 roadmap section, the ONB requirements, CONTEXT, RESEARCH, the plan, the pre-build context block, the review instructions and the coverage manifest. It used `-s read-only`. The lane passes no sandbox flag, so a PATH wrapper inserted it. The banner shows `model: gpt-6.1-sol`, `sandbox: read-only`, `approval: never` and `reasoning effort: high`. Codex read both repos and ran two in-memory fault injections against the real modules. Wall time: 09:45:30Z to 09:52:55Z (7 min 25 s).
- **Antigravity (Argon):** ran headless, outside the GSD lane: `agy --model gemini-4-argon-high --add-dir <onboarding repo> --log-file <run log> --output-format stream-json -p "$(cat prompt)" --print-timeout 900s < /dev/null`, with cwd fresh3-p23. **This time Argon had tools:** it used the read-and-test allow-list that Tom approved on 11-08, with agy's permissions unchanged. The prompt was 122,589 bytes, under the 128 KiB argument cap. It held a short header, the full plan, the same pre-build context block and the review instructions. Argon read everything else itself.
  - **Model:** the stream's `init` event and the agy log line `Print mode: starting (promptLength=122589, model="gemini-4-argon-high")` both confirm the model.
  - **Wall time:** 09:45:30Z to 09:52:14Z (6 min 44 s).
- **Files Argon actually read**, taken from the `read_file` tool events in its stream (50 calls, all completed, no denials). The list matches its own "Files read" section, except that the stream also shows a second read of `billing.ts`, `provision-instance.yml` and `23-UI-SPEC.md`, four reads of `23-ORCH-INBOX.md` and three of `23-REVIEWS.md`:
  - fresh3-p23: `23-REVIEWS.md`, `23-ORCH-INBOX.md`, `23-UI-SPEC.md`, `23-32-SUMMARY.md`, `23-37-SUMMARY.md`, `deferred-items.md`, `OrganizerActivation.php`, `ActivationController.php`, `docker/entrypoint.sh`, `teardown-instance.yml`, `provision-instance.yml`, `scripts/ops/tests/teardown-workflow.test.sh`, `scripts/ops/tests/provision-workflow.test.sh`.
  - onboarding, `server/utils/`: `billing.ts`, `billing-wiring.ts`, `retry-stop.ts`, `teardown.ts`, `provision-handlers.ts`, `cron-sweep.ts`, `stripe-webhook.ts`, `provisioning.ts`, `promo.ts`, `redis.ts`, `github.ts`, `mail-copy.ts`, `invites.ts`.
  - onboarding, `server/api/`: `stripe-webhook.post.ts`, `confirm-payment.post.ts`, `teardown-check.get.ts`, `teardown-result.post.ts`, `provision-callback.post.ts`, `provision-status.get.ts`.
  - other onboarding files: `shared/provisioning.ts`, `app/pages/success.vue`, `app/components/PaymentNotConfirmed.vue`, `app/composables/useProvisioningStatus.ts`, `app/utils/reason-copy.ts`, `tests/unit/helpers/fake-redis.ts`.
  - Stripe types in `node_modules/stripe/types/`: `Errors.d.ts`, `RefundsResource.d.ts`, `InvoicePaymentsResource.d.ts`, `SubscriptionsResource.d.ts`.
  - Argon ran no shell commands or tests. It did not open `billing.test.ts` or any other unit test except the fake-redis helper.
- **Caveat on Argon's citations:**
  - Its line numbers for **`23-43-PLAN.md`** do not match the file. It read the plan from the prompt, not from disk. For example, it puts the orchestrator's answers at ":571-577", but they are at :684-692. It puts `handBack` at ":274-278", but it is at :306 and :311. Its code citations are close, but not always exact.
  - It calls the existing billing lock a "30s" lock. It is `BILLING_LOCK_SECONDS = 120` (`billing.ts:52`).
  - The consensus below uses the corrected plan lines.
- Both reviewers were read-only. Neither working tree changed during the run: `git status` was the same before and after in both repos.
- Lane outputs, Codex's stderr (with its banner), Argon's stream, its log and its prompt are kept in `.review-diagnostics/` (not committed).

## Codex Review (23-43)

## 23-43

### Summary

**Request revisions before execution.** The plan addresses the earlier findings directly and has strong regression-test intentions. However, its guarantees still exceed the specified mechanisms in several places: Redis scripts do not provide rollback, lease fencing does not fence external operations, interrupted refunds lack explicit recovery routing, and “refunded” can reach the browser before a refund succeeds.

I read both repositories and the earlier review. Two in-memory fault injections confirmed additional recovery gaps in the existing code. No files were changed and no network services were called.

### Strengths

- **The state-machine approach addresses the demonstrated root cause.** Conditional transitions replace the callback’s stale read followed by an unconditional write, and terminal states replace teardown’s failure-count fallback. Evidence: [provision-handlers.ts:239](../localnodes-onboarding/server/utils/provision-handlers.ts:239), [provision-handlers.ts:281](../localnodes-onboarding/server/utils/provision-handlers.ts:281), [teardown.ts:76](../localnodes-onboarding/server/utils/teardown.ts:76); proposed guards at [23-43-PLAN.md:251](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:251) and [23-43-PLAN.md:306](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:306).
- **Hooks after releasing the lock avoid self-contention.** Today the declined hook executes inside billing’s lock, and teardown’s paid callback discards its outcome. The plan explicitly changes both boundaries. Evidence: [billing.ts:427](../localnodes-onboarding/server/utils/billing.ts:427), [billing-wiring.ts:69](../localnodes-onboarding/server/utils/billing-wiring.ts:69), [23-43-PLAN.md:259](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:259).
- **The provisioning-origin pin is well specified.** Task 4 copies the already-built exact comparison, uses the trusted literal for requests, and suppresses failure reporting after rejected input. The teardown implementation provides a sound reference. Evidence: [teardown-instance.yml:99](.github/workflows/teardown-instance.yml:99), [teardown-instance.yml:257](.github/workflows/teardown-instance.yml:257), [23-43-PLAN.md:409](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:409).
- **Testing the actual workflow scripts is valuable.** The existing harness extracts and executes workflow steps; extending it preserves coverage of the implementation rather than a separate shell model. Evidence: [teardown-workflow.test.sh:69](scripts/ops/tests/teardown-workflow.test.sh:69), [teardown-workflow.test.sh:94](scripts/ops/tests/teardown-workflow.test.sh:94).

### Concerns

1. **HIGH — Lua isolation is being treated as rollback. Local fix within Tasks 1 and 3.**

   Task 1 expects a script error to leave the record unchanged, but specifies `HSET`, then `HINCRBY`, then index operations. Redis scripts prevent interleaving; they do **not** undo earlier writes when a later command errors. A wrong-type index or invalid counter can therefore leave `status: held` written without its index—the original HIGH 7 failure again. A lost EVAL response also does not establish that nothing was written.

   Evidence: [23-43-PLAN.md:237](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:237), [23-43-PLAN.md:251](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:251), [23-43-PLAN.md:381](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:381). The existing fake also accepts numeric updates differently from Redis: [fake-redis.ts:186](../localnodes-onboarding/tests/unit/helpers/fake-redis.ts:186).

   **Change:** Validate key types, counters, scores and arguments before the first mutation. Add real-Lua tests for errors after an earlier command and for an executed script whose reply is lost. The twin must preserve Redis’s partial-write behavior rather than implicitly rolling back.

2. **HIGH — The lease’s `lost` flag is insufficient to prevent stale external work. Design refinement to the lease and operation-recovery contract.**

   `assertHeld()` appears to depend on a flag updated by the renewal timer. After an event-loop pause longer than 60 seconds, work can resume before that timer detects expiry. A renewal request can also remain unresolved while the lease expires. Separately, an already-issued Stripe or activation request can finish after ownership changes; Redis fencing cannot stop that remote operation.

   Evidence: [23-43-PLAN.md:250](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:250), [23-43-PLAN.md:259](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:259). Existing Stripe calls use the SDK’s default configuration: [stripe.ts:11](../localnodes-onboarding/server/utils/stripe.ts:11).

   **Change:** Track a conservative local lease deadline, serialize renewal attempts, and check ownership/deadline before issuing further work. Require callers to stop on every refused or lost transition. Persist operation intent before remote mutations and reconcile their outcomes after lease loss. Test a blocked event loop and a delayed remote success after expiry.

   Tom’s accepted Drupal straggler exception should remain explicit: the plan can guarantee one terminal **application record**, not instantaneous exclusion of all remote effects.

3. **HIGH — Refund recovery is not specified for every intermediate state, and a required invoice ID can be absent. Local fixes within Tasks 1, 2 and 6.**

   The current billing sweep removes records whose status is not `ready`. Task 6 says to invoke refunds for overdue paid records, but does not explicitly define recovery routing for `refunding`, `refunded`, and cleanup interrupted before `tearing_down`. Likewise, teardown currently excludes records with `subscriptionId`, which the refund case necessarily retains.

   Evidence: [billing.ts:745](../localnodes-onboarding/server/utils/billing.ts:745), [teardown.ts:288](../localnodes-onboarding/server/utils/teardown.ts:288), [23-43-PLAN.md:516](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:516), [23-43-PLAN.md:525](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:525).

   There is also a concrete missing prerequisite: `onFirstInvoicePaid()` can recover a subscription ID from the webhook without recording `invoiceId`. I reproduced a paid record with no invoice ID. Task 6 later requires that ID for `invoicePayments.list`. The existing test explicitly exercises this subscription-recovery path.

   Evidence: [billing.ts:663](../localnodes-onboarding/server/utils/billing.ts:663), [billing.ts:808](../localnodes-onboarding/server/utils/billing.ts:808), [billing.test.ts:812](../localnodes-onboarding/tests/unit/billing.test.ts:812).

   **Change:** Specify a recovery table for every refund state and atomically preserve its sweep membership. Persist the webhook’s first-invoice ID, or recover and verify it from the subscription. Test process termination after each completed step, then resume through the actual cron entry point.

4. **HIGH — Refund existence is not proof of a full, successful refund; the UI reports success too early. Design refinement to refund completion and deletion eligibility.**

   Task 6 adopts an existing refund without specifying its amount or status. Stripe refunds can be partial, pending, failed, canceled or require action. Task 7 additionally maps `refunding` directly to the terminal refunded screen and stops polling—even if the first refund request failed.

   Evidence: [23-43-PLAN.md:516](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:516), [23-43-PLAN.md:559](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:559), [23-43-PLAN.md:562](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:562); SDK fields at [Refunds.d.ts:26](../localnodes-onboarding/node_modules/stripe/types/Refunds.d.ts:26) and [Refunds.d.ts:105](../localnodes-onboarding/node_modules/stripe/types/Refunds.d.ts:105).

   **Change:** Define the completion predicate using captured amount, successful refunded amount, currency and payment identity. Pending refunds must remain recoverable; failed or partial refunds must not authorize deletion or “refunded in full” copy. Keep `refunding` on a nonterminal screen. The orchestrator’s truth-condition test needs these adverse cases, not only the successful fixture.

5. **HIGH — Stripe uniqueness remains underspecified beyond the immediate retry window. Design refinement to idempotency.**

   Stable keys improve the existing implementation, but three gaps remain:

   - Parameters are rebuilt from mutable configuration, including `deps.price`, instead of being frozen with the attempt.
   - The existing adoption query examines only 20 subscriptions; the plan adds no pagination or multiple-match policy.
   - A replayed stored error plus an empty list is not proof that the original request had no side effect. Nor does the plan define behavior once Stripe’s idempotency retention has elapsed.

   Evidence: [billing.ts:536](../localnodes-onboarding/server/utils/billing.ts:536), [billing.ts:543](../localnodes-onboarding/server/utils/billing.ts:543), [23-43-PLAN.md:374](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:374), [23-43-PLAN.md:376](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:376).

   Expiring the provisioning record also removes CREATE_SCRIPT’s deduplication authority; it checks only whether that hash exists. Evidence: [23-43-PLAN.md:390](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:390).

   **Change:** Persist immutable request parameters and attempt timestamps, paginate adoption, quarantine multiple matches, and define a conservative reconciliation path for ambiguous or aged operations. Preserve a durable processed-checkout marker beyond transient state TTLs. Do not automatically advance the key solely because a stored 500 replays.

6. **HIGH — Index recovery can still be lost outside the transition scripts. Local fix within Tasks 1 and 2.**

   I reproduced this interleaving against the actual modules:

   1. Billing sweep reads a held record.
   2. Paid processing changes it to `ready` and adds it to `sweep:billing`.
   3. The sweep acts on its stale snapshot and removes that newly added member.

   Evidence: [billing.ts:374](../localnodes-onboarding/server/utils/billing.ts:374), [billing.ts:745](../localnodes-onboarding/server/utils/billing.ts:745). The plan does not explicitly replace this cleanup with a conditional operation.

   COUNT_FAILURE_SCRIPT also omits the stop-index insertion; scheduling remains a later operation. A crash after counting the second workflow failure can therefore precede durable stop scheduling.

   Evidence: [23-43-PLAN.md:252](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:252), [retry-stop.ts:219](../localnodes-onboarding/server/utils/retry-stop.ts:219), [retry-stop.ts:312](../localnodes-onboarding/server/utils/retry-stop.ts:312).

   **Change:** Make sweep cleanup conditional on current state, under the lifecycle lock or in Lua. Add required work-index membership inside the failure transition itself. Test both interleavings without an open browser.

7. **MEDIUM — Held-state recovery still depends on a write after the atomic transition.**

   Task 1 deliberately writes `hostedInvoiceUrl` after committing `held`. If that write fails, the held sweep cannot send the confirmation mail, and its before-deadline path does not repair the URL. A checkout webhook redelivery can also lower the signup lifetime from the proposed 72-hour floor to 48 hours.

   Evidence: [23-43-PLAN.md:259](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:259), [teardown.ts:158](../localnodes-onboarding/server/utils/teardown.ts:158), [stripe-webhook.ts:110](../localnodes-onboarding/server/utils/stripe-webhook.ts:110), [checkout.ts:56](../localnodes-onboarding/server/utils/checkout.ts:56).

   **Change:** Include the hosted URL in the guarded transition or provide an explicit repair step. Audit webhook TTL refreshes as well as the listed lifecycle writers.

8. **MEDIUM — The Drupal lock test assumes non-reentrant acquisition, and its lifetime may expire during mail delivery.**

   Drupal’s database lock backend treats reacquiring a lock already owned by the same backend as renewal, returning success. The proposed mail-collector re-entry test therefore will not get `busy` from `@lock` alone. The 60-second argument is also a lease duration, not a waiting timeout; another request may acquire it after expiry while the first send continues.

   Evidence: [DatabaseLockBackend.php:45](html/core/lib/Drupal/Core/Lock/DatabaseLockBackend.php:45), [DatabaseLockBackend.php:127](html/core/lib/Drupal/Core/Lock/DatabaseLockBackend.php:127), [23-43-PLAN.md:465](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:465).

   **Change:** Add an explicit same-process re-entry guard, test independent lock owners, and bound mail execution or renew the lease. Keep the accepted SMTP crash window documented separately.

9. **MEDIUM — Redis deployment compatibility needs an explicit gate.**

   The proposed transition touches unrelated record keys and global indexes. These are not naturally in one Redis Cluster slot. The listed KEYS also omit the later `reconcile:flags` index; failure scripts additionally need their claim and build-lock keys declared.

   Evidence: [23-43-PLAN.md:251](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:251), [23-43-PLAN.md:252](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:252), [23-43-PLAN.md:516](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:516).

   **Change:** Declare every accessed key and verify the actual Upstash deployment’s multi-key scripting contract. Standalone Redis parity does not establish cluster compatibility. This remains an open platform question; I made no service calls.

### Earlier HIGH findings: explicit disposition

| Earlier item | Plan assessment | Evidence and remaining limitation |
|---|---|---|
| **3 — Paid-site teardown** | **Partly fixed** | Terminal eligibility and the second approval check close the original fallthrough. Refund eligibility still needs concern 4 resolved. [Plan:309](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:309), [Plan:470](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:470). |
| **4 — Subscription idempotency and lease** | **Partly fixed** | Stable keys, renewal and compare-and-delete are appropriate; concerns 2 and 5 prevent the stronger guarantee. [Plan:250](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:250), [Plan:373](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:373). |
| **5 — Charge before HTTP readiness; no compensation** | **Partly fixed** | Probe and compensation are specified, but refund prerequisites, recovery and completion remain incomplete. [Plan:512](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:512), [Plan:516](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:516). |
| **6 — Stale failure overwrites completed payment** | **Fully addressed for the original race, as planned** | Server-side from-state and payment guards reject the stale failure before mutation. Implementation remains unverified. [Plan:236](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:236), [Plan:252](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:252). |
| **7 — Held record lost from recovery indexes** | **Partly fixed** | The held transition closes the normal split-write window, but concerns 1 and 6 preserve other ways to lose recovery. [Plan:237](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:237). |
| **8 — Late paid event not handed back** | **Fully addressed for the original race, as planned** | Guarded hand-back under the shared lease and work after release address the original defect. Index recovery still needs concern 6. [Plan:306](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:306), [Plan:311](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:311). |

### Focus-area conclusions

| Focus area | Conclusion |
|---|---|
| **1. Lifecycle lock and fencing** | Sound Redis ownership pattern, but insufficient stale-runner and remote-operation handling; concern 2. Callbacks use optional-lease transitions, so the plan should distinguish atomic writers from actual lock holders. |
| **2. Lua atomicity** | Isolation is appropriate; rollback assumptions, external index cleanup and deployment compatibility need correction; concerns 1, 6 and 9. |
| **3. Paid-site teardown** | Original guards improve substantially. Require verified refund completion before the new paid-site deletion exception. |
| **4. Refunded/torn-down records** | Proposed from-sets block later charge and completion while records exist. Durable deduplication after expiry remains missing; concern 5. |
| **5. Refund race** | One application-record winner is achievable. Drupal can remain active until deletion under Tom’s accepted exception; automatic recovery and truthful completion still need concerns 3 and 4 resolved. |
| **6. Stripe idempotency** | Improved but incomplete for parameter changes, pagination, ambiguous stored errors and aged attempts; concern 5. |
| **7. Probe before charge** | The controller checks the bearer before reading the body, so the proposed empty POST correctly produces 401. Manual redirects and timeouts are appropriate. It proves reachability, not provision identity. Define a stable `readyAt` and retain records beyond the 24-hour no-probe deadline so the approved reconciliation flag can be written. [ActivationController.php:73](html/modules/custom/localnodes_platform/src/Controller/ActivationController.php:73), [Plan:514](.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:514). **MEDIUM.** |
| **8. Provisioning origin pin** | Correct and consistent with the built teardown pin; no additional design concern. |
| **9. Remaining findings** | Held URL/TTL recovery and Drupal lock semantics need local changes. The acknowledged notification-before-cleanup dependency also remains: failed mail can prevent deletion dispatch. [retry-stop.ts:615](../localnodes-onboarding/server/utils/retry-stop.ts:615), [retry-stop.ts:635](../localnodes-onboarding/server/utils/retry-stop.ts:635). **MEDIUM**, particularly for the accepted activation straggler. |

### Suggestions

- Revise Tasks 1–3 around explicit invariants: no stale index removal, no script rollback assumptions, immutable Stripe attempts, and durable deduplication.
- Give Task 6 a state-by-state recovery table covering missing invoice data, pending/partial/failed refunds, cancel failure, and interrupted teardown.
- Add adversarial tests through the real sweep entry point, including the two reproduced cases above.
- Make real-Lua parity mandatory now that Q-lua is approved, and require the actual Upstash compatibility check before the dry run.
- Show terminal refund copy only after its truth condition is established; keep pending work recoverable and visible.

### Risk Assessment

**HIGH.** The plan is a substantial improvement, but it is not yet ready to establish the promised billing, refund and deletion guarantees. The main revisions are concentrated in lifecycle recovery and refund semantics; the origin pin and most workflow hardening can retain their current design.

---

## Antigravity Review (23-43)

## 23-43

### Summary

Plan [23-43-PLAN.md](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md) is a comprehensive, architecturally sound hardening plan that replaces five competing lock/idempotency primitives and split Redis hash + sorted-set writes with a single lease-renewed lifecycle lock (`provision:{sid}:lifecycle`) and one atomic Lua transition engine (`TRANSITION_SCRIPT` in [lifecycle.ts](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/lifecycle.ts)). Its core design—fenced Lua state transitions, mutual exclusion between `paid` and `tearing_down`, attempt-scoped Stripe idempotency keys with subscription list adoption, an unauthenticated HTTPS `401` pre-charge readiness probe to `/localnodes/activate`, and a locked 24-hour full refund + teardown path—directly addresses HIGHs 3 through 8 from [23-REVIEWS.md](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-REVIEWS.md) and Tom's 2026-11-09 refund ruling. There are **no architecture-breaking flaws** that require redesigning the money flow, deletion guard, or lock model, capability-wise; however, there are **3 HIGH concerns (all local fixes within Tasks 2, 6, and 7)** and **4 MEDIUM concerns** where task specifications either diverge from the orchestrator's late additions at lines 571–577 of [23-43-PLAN.md](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L571-L577) or leave edge cases in `from`-sets, Stripe `$0` pilot invoices, and TTL floors before `paidAt`.

---

### Evaluation of Earlier HIGHs 3 to 8 & Tom's Refund Ruling

| Finding | Verdict | Evidence & Assessment |
| :--- | :--- | :--- |
| **HIGH 3**: Paid site approved for teardown (`failed` + `failedAttempts >= 2` + `billing=paid`) | **Fixed fully** | Currently [`teardownApproved`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/teardown.ts#L76-L81) approves `state.status === 'failed' && Number(state.failedAttempts) >= 2` without checking `billing`, `invoiceId`, or `subscriptionId`, and [`stopProvision`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/retry-stop.ts#L597-L618) overwrites `status` to `'failed'`. Task 2 replaces this with: (1) `COUNT_FAILURE_SCRIPT` refusing to count/flip to `failed` unless `status` is in `BUILDING_STATES` or `failed` and `billing`, `invoiceId`, `pendingSubscriptionId`, and `subscriptionId` are all empty; (2) `teardownApproved` returning `true` **only** when `status === 'tearing_down'` and the per-reason payment exclusion guards hold (`build_failed` requires empty `invoiceId`/`pendingSubscriptionId`/`subscriptionId`; `declined`/`held_expired` requires `stopInvoice === 'true'` and empty `subscriptionId`; `activation_failed` requires `refundedAt` or `refundZero === 'true'` and empty `activatedAt`); and (3) Task 5 adding a second `GET /api/teardown-check` right before `DELETE /applications/{uuid}` in [teardown-instance.yml](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/teardown-instance.yml#L214-L221). |
| **HIGH 4**: Subscription create idempotency key (`subscribe:{provisionId}`) & 30s lock lease expiry | **Fixed fully** | Currently [`charge`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L551) uses a static `subscribe:${provisionId}` key (which replays cached transient errors for 24h and fails on parameter changes) under a 30s non-renewing lock [`acquireBillingLock`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L221-L234) with an unconditional `redis.del` release while [`activateWithBackoff`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L293-L305) sleeps up to 65s. Task 1 introduces a 60s lock renewed every 20s via `RENEW_SCRIPT` and released via `RELEASE_SCRIPT`, with lease-token fencing on every `TRANSITION_SCRIPT` write. Task 3 introduces `subscribe:${provisionId}:${subscribeAttempt}` and `pay:${provisionId}:${payAttempt}`, listing customer subscriptions for `metadata.provision_id === provisionId` before any retry and only advancing `subscribeAttempt` when `err.headers?.['idempotent-replayed'] === 'true'` and no subscription exists. |
| **HIGH 5** + **Tom's 2026-11-09 Ruling**: Card charged before Apache serves HTTP (`ready` sent inside [`localnodes_run_install`](file:///home/dev/Code/localnodes/fresh3-p23/docker/entrypoint.sh#L492) before `exec "$@"` at line 539); no compensation after 24h of failed activations | **Fixed partly (local gaps in Tasks 6 & 7 — see HIGH Concerns 2 & 3)** | Task 6 adds `probeSite` before the first subscription creation in [`chargeAtReady`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L604) / [`resumeBilling`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L622), requiring an unauthenticated `POST https://{subdomain}.localnodes.xyz/localnodes/activate` to return HTTP `401` with `{"error":"unauthorized"}` (which [`ActivationController::activate`](file:///home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/Controller/ActivationController.php#L70-L81) returns only after Apache is up and `$settings['localnodes_provision']` is configured). After `paidAt + 24h`, Task 6 adds `refundAndTearDown` (`refund:{provisionId}`). However, Task 6 needs local fixes for `$0` pilot invoice retrieval (`invoices.retrieve` before `invoicePayments.list`) and the orchestrator's `lateActivation` copy / full-amount assertion requirements at [23-43-PLAN.md:573-577](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L573-L577). |
| **HIGH 6**: Stale failure callback read before `ready`/payment writes `status: 'failed'` over `complete` (`paid`) | **Fixed fully** | Currently [`handleProvisionCallback`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/provision-handlers.ts#L169-L261) reads `state` at line 169 without a lock and writes `hset(key, { status: 'failed' })` at line 253 (and [`stopProvision`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/retry-stop.ts#L606) does the same). Task 1 and Task 2 move all progress, `ready`, `provisional`, and failure writes into `TRANSITION_SCRIPT` and `COUNT_FAILURE_SCRIPT`, which check in Lua that `status` is in `BUILDING_STATES` (or `failed` for a second failure) and that `billing`, `invoiceId`, `pendingSubscriptionId`, and `subscriptionId` are empty. |
| **HIGH 7**: [`markHeld`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L454-L466) splits `hset`, `zadd(sweep:held)`, and `zrem(sweep:billing)` across three calls | **Fixed fully** | Currently a failure after `hset(status: 'held')` and `zrem(sweep:billing)` (or before `zadd(sweep:held)`) leaves a held sign-up in neither index while [`charge`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L502) skips `status === 'held'`. Task 1's `TRANSITION_SCRIPT` executes `HSET`, `ZADD`, `ZREM`, and `PEXPIRE` atomically in a single Redis Lua evaluation. |
| **HIGH 8**: [`onFirstInvoicePaid`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L655) rejects `status === 'declined'`, and [`handBackPaid`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/teardown.ts#L220-L255) writes outside the billing lock | **Fixed partly (local gap in Task 2 — see HIGH Concern 1)** | Task 2 unifies `onFirstInvoicePaid` and `voidAndCancel`'s paid discovery under `withLifecycleLock` and the `handBack` transition. However, Task 2 defines `handBack` with `from: ['declined']` while changing `sweepHeld` to keep expired holds in `status: 'held'` during `voidAndCancel`, creating a `from`-set mismatch if `voidAndCancel` discovers the invoice is paid while `status === 'held'`. |

---

### Focus Area Answers (1 to 9)

1. **Lifecycle lock + fencing (Task 1)**:
   - *Does `withLifecycleLock` + `RENEW_SCRIPT` + `RELEASE_SCRIPT` + lease-checked `TRANSITION_SCRIPT` prevent split-brain writes when a step runs past the initial TTL?*
   - **Yes, for all Redis state transitions**, because `TRANSITION_SCRIPT` verifies `redis.call('GET', KEYS[4]) == ARGV[leaseToken]` inside Lua before executing any `HSET`/`ZADD`/`ZREM`. Even if Runner A's timer is starved in Node's event loop past 60s and Runner B acquires `provision:{sid}:lifecycle`, Runner A's subsequent `transition(...)` call will fail atomically inside Redis with `{ applied: false, reason: 'lost_lease' }` and throw `LifecycleLeaseLostError`.
   - *Can a runner whose lease was lost still make a Stripe, Drupal, or GitHub call between `assertHeld()` checks?*
   - Because Stripe, Drupal HTTP, and GitHub dispatch are external network I/O, Redis cannot fence an already-in-flight TCP socket or the gap between `lease.assertHeld()` and `await fetch(...)` if the Node process freezes for >40s between the last renewal (at `t=20s`) and the network call (at `t>60s`). However, (a) `RENEW_SCRIPT` updates a runner-local `leaseLost` flag immediately if `PEXPIRE` returns `0`, so `lease.assertHeld()` is synchronous and checks both `!leaseLost` and local wall-clock deadline (`Date.now() < leaseExpiresAtMs`), and (b) downstream targets have their own idempotency guards (`subscribe:{provisionId}:{attempt}`, `refund:{provisionId}`, Drupal `localnodes_organizer_activate` lock, and `teardown-check`). Tracking `leaseExpiresAtMs = Date.now() + LIFECYCLE_TTL_MS` on acquire/renew and having `assertHeld()` check `Date.now() < leaseExpiresAtMs - 1000` eliminates any window where a paused event loop makes an external call after lease expiry (see **Suggestion 4**).

2. **Lua atomicity (Tasks 1, 2, 3, 6)**:
   - *Are `TRANSITION_SCRIPT`, `COUNT_FAILURE_SCRIPT`, and `CREATE_SCRIPT` truly single-round-trip and valid Redis Lua (no non-deterministic commands, keys declared in `KEYS`, `fake-redis.ts` parity)?*
   - All commands used (`GET`, `SET`, `DEL`, `HGET`, `HMGET`, `HSET`, `EXPIRE`, `PTTL`, `PEXPIRE`, `ZADD`, `ZREM`) are deterministic and valid in Redis 7 and Upstash Lua.
   - **Two key-declaration details to watch**:
     1. In Task 1 ([23-43-PLAN.md:216](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L216)), `TRANSITION_SCRIPT` lists 8 `KEYS` (`provision:{sid}`, `provision:by-id:{provisionId}`, `signup:{provisionId}`, `provision:{sid}:lifecycle`, `sweep:billing`, `sweep:held`, `sweep:teardown`, `sweep:stops`), while Task 6 ([23-43-PLAN.md:427-431](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L427-L431)) adds entries to `reconcile:flags` on `siteNeverAnswered`, `refunding`, and `lateActivation`. If `reconcile:flags` is written inside `TRANSITION_SCRIPT`, it **must** be passed as `KEYS[9]` (Upstash rejects undeclared key access in `EVAL`).
     2. When `provisionId` is not yet known on a record (or in tests), passing `""` as `KEYS[2]`/`KEYS[3]` would still be a key slot in Redis; the Lua script must guard `if KEYS[2] ~= '' and redis.call('EXISTS', KEYS[2]) == 1 then ... end` before running `PTTL`/`PEXPIRE` on `KEYS[2]` and `KEYS[3]`.

3. **Paid-site teardown (HIGH 3)**:
   - *Trace every path into `tearing_down` and every caller of `GET /api/teardown-check`. Can a sign-up with a paid first invoice ever be approved for deletion without first completing the refund and setting `refunded`?*
   - **No.** There are only three transitions into `status: 'tearing_down'`:
     1. `build_failed`: requires `from: BUILDING_STATES | ['failed']`, `failedAttempts >= 2`, and empty `billing`, `invoiceId`, `pendingSubscriptionId`, `subscriptionId`.
     2. `declined` / `held_expired`: requires `stopInvoice === 'true'` (written only after `voidAndCancel` voids the open/draft invoice and cancels `pendingSubscriptionId`) and empty `subscriptionId` and `paidAt`.
     3. `activation_failed`: requires `from: ['refunded']`, which itself requires `from: ['refunding']` after Stripe `refunds.create` (or `refundZero === 'true'`) and `subscriptions.cancel`, plus empty `activatedAt`.
   - And [`teardownApproved`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/teardown.ts#L76-L81) re-verifies both `status === 'tearing_down'` and the per-reason payment/refund fields on both `GET /api/teardown-check` calls in [teardown-instance.yml](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/teardown-instance.yml#L126-L221) (before tagging `[tearing-down]` and right before `DELETE /applications/{uuid}`).

4. **Refunded or torn-down sign-up**:
   - *Can a sign-up in `refunding`, `refunded`, `tearing_down`, or `torn_down` ever be charged by `chargeAtReady`, `resumeBilling`, `sweepBilling`, `confirm-payment`, or `invoice.paid`, or become `complete`?*
   - **Cannot be charged** by `chargeAtReady`, `resumeBilling`, `sweepBilling`, or `confirm-payment`: all of those require `status === 'ready'` or `status === 'held'` (and `TRANSITION_SCRIPT` removes the sid from `sweep:billing` upon entering `refunding`, `tearing_down`, or `torn_down`).
   - **Cannot become `complete`**: the `complete` transition requires `from: ['ready']`, `billing === 'paid'`, and empty `refundedAt`/`teardownReason`.
   - **Late `invoice.paid` webhook**: `paid` (`from: ['ready', 'held']`) and `handBack` (`from: ['declined']`) do not match `refunding`, `refunded`, `tearing_down`, or `torn_down`, so a late `invoice.paid` webhook cannot transition a `tearing_down` or `torn_down` record back to `ready`. (If a late `invoice.paid` ever arrived *after* `voidAndCancel` succeeded—which shouldn't happen on a voided invoice unless a separate payment succeeded—logging/flagging `reconcile:flags` when `onFirstInvoicePaid` sees `tearing_down`/`torn_down` is good defense-in-depth.)

5. **Refund race (HIGH 5 + Tom's ruling)**:
   - *Trace a sign-up at the 24-hour boundary when an activation call is in flight or `OrganizerActivation::activate()` is running in Drupal. Can both activation and refund win?*
   - **In Redis / onboarding state: No.** Both `activateOnce` and `refundAndTearDown` take `provision:{sid}:lifecycle`. Moreover, inside `refundAndTearDown`, Step 1 runs one final `activateSite` attempt *under the lock* before transitioning `ready -> refunding`. Once `status` transitions to `refunding`, `complete` (`from: ['ready']`) is permanently locked out.
   - **Across the HTTP boundary to Drupal**: There is one narrow physical case where Step 1's `POST /localnodes/activate` times out at 15s (`ACTIVATE_TIMEOUT_MS` in [`billing.ts:44`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L44)) while Drupal's [`OrganizerActivation::activate()`](file:///home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/OrganizerActivation.php#L65-L125) is slow (e.g., SMTP welcome mail takes >15s) and finishes inside Drupal after `refundAndTearDown` moves on to Step 2 (`refunding`). In that case, the organizer receives the Drupal welcome email, and then `refundAndTearDown` refunds the payment and tears down the app. The plan anticipates this with `lateActivation` and `reconcile:flags`, **but** see **HIGH Concern 2** for a gap in how `lateActivation` is detected and reflected in the refund mail/page copy.

6. **Stripe idempotency (HIGH 4)**:
   - *Does the `subscribe:{provisionId}:{subscribeAttempt}` + `subscriptions.list` adoption + `idempotent-replayed` check handle: (a) network timeout where Stripe created the sub, (b) Stripe 500 stored under key, (c) `StripeIdempotencyError` in flight, (d) changed `default_payment_method`?*
   - **(a) Network timeout where Stripe created the sub**: Next retry calls `stripe.subscriptions.list({ customer, status: 'all', expand: ['data.latest_invoice'] })`, finds the subscription with `metadata.provision_id === provisionId` and status not `canceled`/`incomplete_expired`, and adopts it without calling `subscriptions.create`. Works cleanly.
   - **(b) Stripe 500 stored under key**: First call gets 500 (`idempotent-replayed` header is absent on the initial error, or present on replay). Next retry lists subscriptions (finds none); if `subscribeAttempt` was not yet bumped, calling `subscriptions.create` with `:1` receives the replayed 500 **with** `err.headers['idempotent-replayed'] === 'true'`, which bumps `subscribeAttempt` to `2` for the next retry. (Even simpler: any 5xx HTTP response from Stripe where `subscriptions.list` is empty can bump `subscribeAttempt` immediately on the retry after listing empty—see **MEDIUM Concern 5**.)
   - **(c) `StripeIdempotencyError` (`idempotency_key_in_use`, HTTP 409)**: Classified as `'pending'` (unclear), does *not* bump `subscribeAttempt`, and the next retry lists and adopts the created subscription.
   - **(d) Changed `default_payment_method`**: Currently `default_payment_method` comes from `setupIntents.retrieve(signup.setupIntentId)`. If a user updated their payment method or if `subscriptions.create` parameters ever differed across attempts while reusing `:1`, Stripe would throw `StripeIdempotencyError` with HTTP 400 (`idempotency_error`). See **MEDIUM Concern 5** for handling this cleanly.

7. **Probe-before-charge**:
   - *Does an empty-body `POST /localnodes/activate` without `Authorization` reliably return `401` with `{"error":"unauthorized"}` from [`ActivationController`](file:///home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/Controller/ActivationController.php) once Drupal is installed and Apache is running, and never before?*
   - **Yes.** Look at [`docker/entrypoint.sh:487-539`](file:///home/dev/Code/localnodes/fresh3-p23/docker/entrypoint.sh#L487-L539) and [`ActivationController.php:66-85`](file:///home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/Controller/ActivationController.php#L66-L85):
     - In `entrypoint.sh`, `localnodes_run_install` runs Drush site-install, sets `localnodes_organizer_install_complete = TRUE`, and fires the `ready` callback at line 492 **before** `exec "$@"` starts Apache at line 539. While `localnodes_run_install` or post-install hooks are still running, Apache is not listening on port 80, so Traefik/Coolify returns `502 Bad Gateway` / `503` / `404` (or connection refused).
     - Once `exec "$@"` starts Apache and Drupal boots with `$settings['localnodes_provision']` configured, `POST /localnodes/activate` hits [`ActivationController::activate()`](file:///home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/Controller/ActivationController.php#L66). Lines 70–75 verify `$provision_id !== '' && $callback_token !== ''` (returning `503 {"error":"not_configured"}` if missing). Lines 77–81 check the `Authorization: Bearer ...` header before reading the JSON body (lines 87–90), returning HTTP `401` with `new JsonResponse(['error' => 'unauthorized'], 401)` (`Content-Type: application/json`). Neither Traefik nor Coolify returns a JSON `{"error":"unauthorized"}` body on `401`.

8. **`provision-instance.yml` pin (Task 4)**:
   - *Does the `SIGNUP_ORIGIN` check in [`provision-instance.yml`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/provision-instance.yml) close the deferred SSRF / bearer-leak item from [`deferred-items.md`](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/deferred-items.md) without breaking manual demo dispatches where `provision_id` is empty?*
   - **Almost completely, with one local edge case to tighten (see LOW Concern 8)**: in [`provision-instance.yml:101-130`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/provision-instance.yml#L101-L130) and [`provision-instance.yml:617-619`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/provision-instance.yml#L617-L619), if a manual demo dispatch leaves `provision_id` empty, "Configure environment variables" (line 617) still checks `if [ -n "$CALLBACK_URL_INPUT" ]; then update_env "PROVISION_CALLBACK_URL" "$CALLBACK_URL_INPUT"; fi`. Task 4 validates any non-empty `callback_url` against `SIGNUP_ORIGIN`, and should also only set `PROVISION_CALLBACK_URL` on Coolify when `PROVISION_ID_INPUT` is non-empty (using `$SIGNUP_ORIGIN`), and check `REPORT_OK=true` *before* deriving/masking `TOKEN` in "Notify status - failed" ([`provision-instance.yml:803-811`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/provision-instance.yml#L803-L811)).

9. **Anything missing**:
   - Yes—see **HIGH Concerns 1, 2, and 3** and **MEDIUM Concerns 4, 5, 6, and 7** below.

---

### Strengths

- **Single Lease-Renewed Lock + Fenced Lua State Engine (Task 1)**: Consolidating [`acquireBillingLock`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L221), [`stopLockKey`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/retry-stop.ts#L45), and [`teardownLockKey`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/teardown.ts#L31) into `provision:{sid}:lifecycle` with compare-and-pexpire (`RENEW_SCRIPT`), compare-and-delete (`RELEASE_SCRIPT`), and lease-token validation inside `TRANSITION_SCRIPT` eliminates the cross-runner race conditions between [`billing.ts`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts), [`retry-stop.ts`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/retry-stop.ts), [`teardown.ts`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/teardown.ts), and [`provision-handlers.ts`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/provision-handlers.ts).
- **Defense-in-Depth on Paid Site Deletion (Tasks 2 & 5)**: Making `paid` and `tearing_down` mutually exclusive in `TRANSITION_SCRIPT`, requiring `teardownApproved` ([`teardown.ts:76-81`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/teardown.ts#L76-L81)) to verify `status === 'tearing_down'` plus per-reason payment/refund invariants, and adding a second `GET /api/teardown-check` right before `DELETE /applications/{uuid}` in [`teardown-instance.yml:214-221`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/teardown-instance.yml#L214-L221) closes the worst data-loss vector in Phase 23.
- **Unauthenticated `401` Probe to `/localnodes/activate` (Task 6)**: Using `POST /localnodes/activate` with an empty body and no `Authorization` header leverages the exact order of checks in [`ActivationController::activate`](file:///home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/Controller/ActivationController.php#L70-L81) (`503` if `$settings['localnodes_provision']` is missing, `401 {"error":"unauthorized"}` if configured and Apache/Drupal are serving HTTPS) without needing a new Drupal route or leaking credentials.
- **Atomic `CREATE_SCRIPT` + Full Rollback on Checkout Webhook Failure (Task 3)**: Wrapping `triggerProvisioning` ([`provisioning.ts:88-112`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/provisioning.ts#L88-L112)) in `CREATE_SCRIPT` and deleting `signup:{provisionId}`, `billing:sid:{provisionId}`, and `stripe:event:{event.id}` if [`handleCheckoutCompleted`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/stripe-webhook.ts#L194-L254) fails before `provision:{sid}` exists ensures a transient Redis/GitHub error on `checkout.session.completed` doesn't strand the customer with `already_processed: true` on Stripe webhook retry.
- **Honest Teardown Copy & Screen States (Task 7)**: Separating `removing: true` (`"We're removing the unfinished site now."`) from `torn_down` (`"We've removed the unfinished site."`) in [`PaymentNotConfirmed.vue`](file:///home/dev/Code/localnodes/localnodes-onboarding/app/components/PaymentNotConfirmed.vue), [`useProvisioningStatus.ts`](file:///home/dev/Code/localnodes/localnodes-onboarding/app/composables/useProvisioningStatus.ts#L45-L62), and [`mail-copy.ts`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/mail-copy.ts#L121-L162) ensures the user is never told their unfinished site was removed before [`teardown-instance.yml`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/teardown-instance.yml) actually confirms deletion.

---

### Concerns

- **[HIGH — Local fix in Task 2] `handBack` transition `from`-set (`from: ['declined']`) conflicts with `sweepHeld` keeping `status: 'held'` during `voidAndCancel`, and omits promo-hold release and `P3` capture check**
  - **Evidence**: [23-43-PLAN.md:274-278](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L274-L278), [23-43-PLAN.md:575](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L575), [`retry-stop.ts:519-541`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/retry-stop.ts#L519-L541), [`billing.ts:376-382`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L376-L382), [`billing.ts:655-670`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L655-L670).
  - **Mechanism**:
    1. In Task 2 ([23-43-PLAN.md:278](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L278)), `sweepHeld` no longer writes `status: 'declined'` before calling `voidAndCancel`: *"at or after heldUntil ... not paid is voided and cancelled first (voidAndCancel), a void that finds it paid takes the paid transition, and a done void takes tearingDown(held_expired)"*. Meanwhile, line 277 says: *"The void step finding the invoice paid uses the same handBack step, never a separate write."* And line 274 defines `handBack` with `from: ['declined']`! If `voidAndCancel` is called from `sweepHeld` while `status === 'held'` and `voidInvoice` throws because the customer just completed 3DS (`fresh.status === 'paid'`), calling `handBack` (`from: ['declined']`) will be **rejected** by `TRANSITION_SCRIPT` because `status` is `'held'`, not `'declined'`!
    2. When `handBack` transitions a `declined` sign-up to `status: 'ready', billing: 'paid'` (either via `onFirstInvoicePaid` or `voidAndCancel`), [`markPaid`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L376-L382) normally calls `releaseHold(redis, signup.promoId, signup.inviteId)` so the promo hold isn't swept as expired later. Task 2's description of `handBack` does not mention calling `releaseHold` or falling back to the webhook's `subscriptionId` argument if `pendingSubscriptionId` was empty on the hash.
    3. At [23-43-PLAN.md:575](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L575), the orchestrator added: *"P3 'You weren't charged': assert no capture exists before showing it; otherwise fall back to P2's refund wording."* Neither Task 2 nor Task 7 specifies how that assertion is performed or tested before showing P3 (`held_expired` / `declined`).
  - **Scope**: Local fix within Task 2 (and Task 7 for the P3 fallback test). Does not change the architecture.

- **[HIGH — Local fix in Tasks 6 & 7] Orchestrator's 2026-11-09 `lateActivation` copy ruling and full-refund amount assertion ([23-43-PLAN.md:573-577](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L573-L577)) are not wired into Task 6 and Task 7's behavior/action specs**
  - **Evidence**: [23-43-PLAN.md:429-443](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L429-L443), [23-43-PLAN.md:473-495](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L473-L495), [23-43-PLAN.md:573-577](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L573-L577), [23-UI-SPEC.md:664-673](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-UI-SPEC.md#L664-L673).
  - **Mechanism**:
    1. Lines 576–577 of [23-43-PLAN.md](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L576-L577) require: *"lateActivation: the refund mail and page must not say the site wasn't set up. Use only `We've refunded your payment in full.` plus `Try again`. Also test that the `reconcile:flags` entry is raised."* And [23-UI-SPEC.md:667-669](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-UI-SPEC.md#L667-L669) specifies the exact P1 `lateActivation` copy. However, Task 6 (lines 432, 439) and Task 7 (lines 473–485) only wire the default P1 sentence (`"We couldn't finish setting up your site, so we've refunded your payment in full."`) in `mail-copy.ts`, `reason-copy.ts`, `PaymentRefunded.vue`, and `handleProvisionStatus` (`provision-handlers.ts`).
    2. In addition, how does `lateActivation` get set if Step 1 of `refundAndTearDown` (`activateSite`) timed out at 15s while Drupal actually finished activating (or if Drupal activated on an earlier timed-out call whose response was lost, and Step 1 failed due to a transient 502/timeout)? Once `refundAndTearDown` transitions to `refunding` -> `refunded` -> `tearing_down`, no further `activateSite` call is made unless `lateActivation` was set by a concurrent/late response before the mail is sent, OR `handleProvisionStatus` exposes `lateActivation: state.lateActivation === 'true'` so `/success` switches to the `lateActivation` copy whenever `lateActivation` is recorded.
    3. Line 574 of [23-43-PLAN.md](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L574) requires: *"`in full`: the refund amount equals the amount captured, asserted by a test."* Task 6's `RefundsLike` interface and test spec (`refund.test.ts`) do not currently specify checking `refund.amount === invoice.amount_paid` (or passing/verifying the captured amount in the unit test).
  - **Scope**: Local fix within Tasks 6 and 7.

- **[HIGH — Local fix in Task 6] `refundAndTearDown` $0 invoice (`amount_paid === 0`, 100%-off pilot) detection and `invoicePayments.list` response shape**
  - **Evidence**: [23-43-PLAN.md:429](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L429), [`billing.ts:77-81`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L77-L81), [`billing.ts:360-375`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L360-L375), [`billing.ts:580-593`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L580-L593), [`InvoicePaymentsResource.d.ts:12-30`](file:///home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/types/InvoicePaymentsResource.d.ts#L12-L30).
  - **Mechanism**:
    1. Task 6 Step 3 ([23-43-PLAN.md:429](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L429)) states: *"if refundId is empty, find the paid invoice payment via stripe.invoicePayments.list({ invoice: invoiceId, status: 'paid' }) (amount_paid 0 sets refundZero and calls nothing), then stripe.refunds.create({ payment_intent, metadata: { provision_id } }, { idempotencyKey: `refund:${provisionId}` })"*.
    2. Look at [`billing.ts:360-375`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L360-L375): `markPaid` does **not** store `amount_paid` in Redis on `provision:{sid}`. And for a 100%-off pilot invoice (`amount_due === 0`, `amount_paid === 0`), Stripe marks the invoice `paid` immediately without creating a `PaymentIntent` or an `InvoicePayment` record—so `stripe.invoicePayments.list({ invoice: invoiceId, status: 'paid' })` returns `{ data: [] }`!
    3. Therefore, to distinguish a $0 pilot invoice (`refundZero = 'true'`) from an unexpected missing payment intent on a paid invoice, `refundAndTearDown` **must** first call `stripe.invoices.retrieve(invoiceId)` (adding `amount_paid?: number` and `amount_due?: number` to [`InvoiceLike`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L77-L81)): if `invoice.amount_paid === 0`, set `refundZero: 'true'` and skip `invoicePayments.list` and `refunds.create`; if `invoice.amount_paid > 0`, call `invoicePayments.list({ invoice: invoiceId, status: 'paid' })`, extract `payment.payment.payment_intent` (either string ID or expanded `PaymentIntent.id`), call `refunds.create`, and verify `refund.amount === invoice.amount_paid`.
    4. Also note: for `refundZero === 'true'` (P5 in [23-UI-SPEC.md:666](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-UI-SPEC.md#L666)), the email sent is the Stopped mail (`STOPPED_MAIL` in [`mail-copy.ts:173`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/mail-copy.ts#L173), which has **no** `"Try again"` button), whereas for a paid refund (`refundId` present, P1), the email is the new Refund mail (with `"Try again"` button). Make sure `runStop` in [`retry-stop.ts`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/retry-stop.ts) branches on `state.refundZero === 'true'` vs `Boolean(state.refundId)` when selecting the mail builder!
  - **Scope**: Local fix within Task 6.

- **[MEDIUM — Local fix in Tasks 1, 2 & 6] Key TTL floor during `ready` (24h probe window) and `reconcile:flags` key declaration in `TRANSITION_SCRIPT`**
  - **Evidence**: [23-43-PLAN.md:216](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L216), [23-43-PLAN.md:280](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L280), [23-43-PLAN.md:427](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L427), [`stripe-webhook.ts:32, 110`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/stripe-webhook.ts#L110), [`provision-handlers.ts:289-290`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/provision-handlers.ts#L289-L290).
  - **Mechanism**:
    1. At checkout, `signup:{provisionId}` is created with `SIGNUP_TTL_SECONDS = 86400` (24h) ([`stripe-webhook.ts:32`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/stripe-webhook.ts#L32)). When the `ready` callback arrives (say 10 minutes after checkout), [`provision-handlers.ts:289-290`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/provision-handlers.ts#L289-L290) sets `PROVISION_TTL = 86400` on `provision:{sid}` and `provision:by-id:{provisionId}`, and does **not** touch `signup:{provisionId}`!
    2. In Task 6 ([23-43-PLAN.md:427](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L427)), `probeSite` can retry for up to **24 hours after `ready`** (`readyAt + 24h`) before setting `siteNeverAnswered = 'true'`. Because `ready` happened 10 minutes *after* `signup:{provisionId}` was created with a 24h TTL, `signup:{provisionId}` will **expire 10 minutes before** the 24h `probeSite` window completes! And if `probeSite` succeeds at hour 23 and the card is `held` for 3DS or `paid` at hour 23, `signup:{provisionId}` would have had only 1 hour left if not raised at `ready`.
    3. Setting the `KEEP_SECONDS` (72h) floor on all three keys (`provision:{sid}`, `provision:by-id:{provisionId}`, `signup:{provisionId}`) as soon as the sign-up enters `ready` (in addition to `held`, `declined`, `paid`, `refunding`, `refunded`, `tearing_down`) guarantees none of the three keys can expire during the 24h probe window or 24h activation window.
    4. Also, as noted in Focus Area 2, `reconcile:flags` must be included in `TRANSITION_SCRIPT`'s `KEYS` array (`KEYS[9]`) whenever a transition writes to `reconcile:flags`.

- **[MEDIUM — Local fix in Task 3] `StripeIdempotencyError` parameter-mismatch classification and `idempotent-replayed` on 5xx errors**
  - **Evidence**: [23-43-PLAN.md:332-345](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L332-L345), [`billing.ts:341-351`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L341-L351), [`Errors.d.ts:156, 252-259`](file:///home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/types/Errors.d.ts#L252-L259).
  - **Mechanism**:
    1. In Stripe's API, `StripeIdempotencyError` (`type === 'StripeIdempotencyError'`) is thrown in two very different situations:
       - `code === 'idempotency_key_in_use'` (HTTP `409 Conflict`): another request with the same key is still executing at Stripe. This is transient/unclear (`'pending'`), and the key must **not** be advanced.
       - Parameter mismatch on key reuse (HTTP `400 Bad Request`, `type: 'idempotency_error'`, `code` is undefined or not `idempotency_key_in_use`): parameters changed under the same key. Task 3 line 344 notes: *"Classify StripeIdempotencyError as unclear unless its code says the parameters differ, which is a bug (rejected, fixed log line)."* Because Stripe does not always set a distinct `code` on a 400 parameter mismatch (it sets `statusCode: 400` and `type: 'StripeIdempotencyError'`, whereas concurrent in-flight sets `statusCode: 409` and `code: 'idempotency_key_in_use'`), check `err.code === 'idempotency_key_in_use' || err.statusCode === 409` for the transient case and treat `statusCode === 400` as `'invalid'`.
    2. Note on `err.headers?.['idempotent-replayed'] === 'true'`: when a call to `subscriptions.create` fails with an initial `StripeAPIError` (HTTP 500) directly from Stripe, that *first* 500 response does **not** have `idempotent-replayed: true` (because it was the original execution, not a replay). On the *next* retry, `subscriptions.list` is empty; since `subscribeAttempt` is still `1`, retrying `subscriptions.create` with `:1` receives the cached 500 **with** `idempotent-replayed: true`, which then increments `subscribeAttempt` to `2` for the following sweep! That works, though it takes two sweep ticks to get past a cached 500. Make sure `billing.test.ts` explicitly tests this two-tick sequence (or immediately advances `subscribeAttempt` when a retry's pre-check `subscriptions.list` is empty AND the previous attempt received an HTTP 5xx response).

- **[MEDIUM — Local fix in Task 6] `nudgeBilling` and `resumeBilling` after `siteNeverAnswered === 'true'` (`readyAt + 24h`)**
  - **Evidence**: [23-43-PLAN.md:427](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L427), [`provision-handlers.ts:125`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/provision-handlers.ts#L125), [`billing.ts:622-650, 687-702`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts#L687-L702).
  - **Mechanism**:
    - When `probeSite` never gets `401` within 24 hours of `ready`, Task 6 sets `siteNeverAnswered: 'true'`, removes the sid from `sweep:billing`, and adds `reconcile:flags` (`site_never_answered`), leaving `status: 'ready'` and `billing: ''` (never charged).
    - However, if the user still has `/success` open (or opens it later), [`handleProvisionStatus`](file:///home/dev/Code/localnodes/localnodes-onboarding/server/utils/provision-handlers.ts#L125) checks `if (state.status === 'ready' && state.billing !== 'rejected') { await deps.nudgeBilling(...) }`. That will call `resumeBilling` every 10 seconds, which will see `state.siteNeverAnswered === 'true'` (or, if not checked in `resumeBilling`, will re-probe and potentially charge after the 24h cutoff!).
    - Both `handleProvisionStatus` (before calling `nudgeBilling`) and `chargeAtReady`/`resumeBilling` must check `state.siteNeverAnswered === 'true'` and immediately skip.

- **[MEDIUM — Local fix in Task 5] `OrganizerActivation::activate()` Drupal state cache reset & static user entity cache**
  - **Evidence**: [23-43-PLAN.md:392, 400](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L392-L400), [`OrganizerActivation.php:65-106`](file:///home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/OrganizerActivation.php#L65-L106).
  - **Mechanism**:
    - In [`OrganizerActivation.php:96`](file:///home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/OrganizerActivation.php#L96), `$this->isActivated()` is checked before acquiring the lock (`localnodes_organizer_activate`), and then again after acquiring the lock and calling `$this->state->resetCache()`.
    - Ensure that `$this->isInstallComplete()` (line 92) is **also** checked (or re-checked) after `$this->state->resetCache()`, or that `$this->state->resetCache()` is called before reading `STATE_INSTALL_COMPLETE` and `STATE_ACTIVATED`. Also note that `StateInterface` in Drupal core does not declare `resetCache()` on the interface prior to Drupal 10.3/11 even though `Drupal\Core\State\State` implements `resetCache()`; check `if (method_exists($this->state, 'resetCache')) { $this->state->resetCache(); }` so static analysis (PHPStan) and test doubles implementing `StateInterface` do not fail.

- **[LOW — Local fix in Task 4] `provision-instance.yml` `REPORT_OK` check order in `"Notify status - failed"` and `PROVISION_CALLBACK_URL` env update on manual demo runs**
  - **Evidence**: [23-43-PLAN.md:365-373](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L365-L373), [`provision-instance.yml:617-619, 797-818`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/provision-instance.yml#L797-L818).
  - **Mechanism**:
    - In [`provision-instance.yml:797-812`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/provision-instance.yml#L797-L812), `"Notify status - failed"` runs on `if: failure() && inputs.callback_url != '' && inputs.provision_id != ''` and currently derives `TOKEN` via `openssl dgst` at lines 807–809 **before** checking `if [ "${REPORT_OK:-}" != "true" ]; then exit 0; fi` at line 811. Move the `REPORT_OK` check to the very first line of the `run:` block (matching [`teardown-instance.yml:257`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/teardown-instance.yml#L257)).
    - In [`provision-instance.yml:617-619`](file:///home/dev/Code/localnodes/fresh3-p23/.github/workflows/provision-instance.yml#L617-L619), set `PROVISION_CALLBACK_URL` to `"$SIGNUP_ORIGIN"` only when `[ -n "$PROVISION_ID_INPUT" ]`, never from raw `$CALLBACK_URL_INPUT`.

---

### Suggestions

1. **Broaden `handBack`'s `from`-set to `['held', 'declined']` and release the promo hold (Task 2)**:
   - Allow `handBack` from both `'held'` and `'declined'` (when `stopInvoice !== 'true'` and `subscriptionId` is empty), accept an explicit `subscriptionId` fallback parameter from `onFirstInvoicePaid` in case `pendingSubscriptionId` was empty on the hash, and call `releaseHold(redis, signup.promoId, signup.inviteId)` just as `markPaid` does.
   - For the orchestrator's P3 truth check ([23-43-PLAN.md:575](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L575)), in `handleProvisionStatus` (`provision-handlers.ts`), before returning `paymentNotConfirmed: true` (P3 `"You weren't charged"`), assert `!state.paidAt && !state.subscriptionId && state.billing !== 'paid'`; if a capture/payment exists (e.g. `refundedAt` or `paidAt` is set), project the P2/P1 refunded state instead, and add a unit test in `provision-status.test.ts` verifying this fallback.
2. **Retrieve the invoice before `invoicePayments.list` in `refundAndTearDown`, assert full refund amount, and wire `lateActivation` copy (Tasks 6 & 7)**:
   - In `refundAndTearDown` (`server/utils/refund.ts`), call `const inv = await deps.stripe.invoices.retrieve(state.invoiceId)` first (adding `amount_paid?: number` to `InvoiceLike`). If `inv.amount_paid === 0`, transition with `refundZero: 'true'` and skip `invoicePayments.list` and `refunds.create`. Otherwise, list paid invoice payments, call `stripe.refunds.create({ payment_intent, metadata: { provision_id } }, { idempotencyKey: `refund:${provisionId}` })`, and assert `refund.amount === inv.amount_paid` in `refund.test.ts`.
   - In `runStop` (`retry-stop.ts`), when `reason === 'activation_failed'`, use `buildStoppedMail` if `state.refundZero === 'true'` (P5, no `"Try again"` button) and `buildRefundMail({ subdomain, lateActivation: state.lateActivation === 'true' })` if `state.refundId` is set (P1).
   - In `mail-copy.ts`, `reason-copy.ts`, `PaymentRefunded.vue`, and `handleProvisionStatus`, add the `lateActivation` boolean branch so that when `lateActivation === 'true'`, the copy reads `"We've refunded your payment in full."` instead of `"We couldn't finish setting up your site, so we've refunded your payment in full."` ([23-43-PLAN.md:576](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L576), [23-UI-SPEC.md:667-669](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-UI-SPEC.md#L667-L669)).
3. **Apply the `KEEP_SECONDS` (72h) TTL floor on `ready` and declare `reconcile:flags` in `TRANSITION_SCRIPT` `KEYS` (Tasks 1, 2 & 6)**:
   - Include `ready` in the transitions that raise `provision:{sid}`, `provision:by-id:{provisionId}`, and `signup:{provisionId}` to `KEEP_SECONDS` (72h), so `signup:{provisionId}` cannot expire at 24h from checkout while `probeSite` is still within its 24h window from `readyAt`.
   - Pass `reconcile:flags` as `KEYS[9]` in `TRANSITION_SCRIPT`.
4. **Track local wall-clock lease deadline in `withLifecycleLock` (Task 1)**:
   - In `withLifecycleLock`, maintain `let leaseDeadlineMs = Date.now() + LIFECYCLE_TTL_MS` on initial `SET` and update it on each successful `RENEW_SCRIPT` call. Have `lease.assertHeld()` throw `LifecycleLeaseLostError` if `leaseLost || Date.now() >= leaseDeadlineMs - 1000` so a paused event loop never initiates a Stripe/Drupal/GitHub call after the Redis TTL has elapsed.

---

### Risk Assessment

**Overall Risk: MEDIUM**

- **Justification**: The architectural foundation of `23-43` is strong and resolves all six prior HIGH findings (HIGHs 3–8) and the automatic full refund requirement with proper concurrency primitives (single lease-renewed lock, fenced single-round-trip Lua transitions, pre-charge `401` readiness probe, and double-checked teardown guard). The risk is rated **MEDIUM** rather than LOW for two reasons:
  1. **High blast radius across 52 files in two repositories**: Touching every state transition in `billing.ts`, `retry-stop.ts`, `teardown.ts`, `provision-handlers.ts`, `cron-sweep.ts`, and `fake-redis.ts` requires strict parity between the Lua scripts (`TRANSITION_SCRIPT`, `COUNT_FAILURE_SCRIPT`, `CREATE_SCRIPT`) and their JS test twins in `fake-redis.ts`.
  2. **The 3 local HIGH gaps identified above**: (a) `handBack`'s `from: ['declined']` vs `sweepHeld`'s `status: 'held'`, (b) `refundAndTearDown`'s `$0` pilot invoice check before `invoicePayments.list`, and (c) wiring the orchestrator's late additions at [23-43-PLAN.md:571-577](file:///home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md#L571-L577) (`lateActivation` copy variant, full refund amount assertion, and P3 no-capture check) into Tasks 2, 6, and 7. Addressing these local fixes during execution will bring the implementation risk down to LOW.

---

## Files read

- `/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-REVIEWS.md`
- `/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-ORCH-INBOX.md`
- `/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-UI-SPEC.md`
- `/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-32-SUMMARY.md`
- `/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-37-SUMMARY.md`
- `/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/deferred-items.md`
- `/home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/OrganizerActivation.php`
- `/home/dev/Code/localnodes/fresh3-p23/html/modules/custom/localnodes_platform/src/Controller/ActivationController.php`
- `/home/dev/Code/localnodes/fresh3-p23/docker/entrypoint.sh`
- `/home/dev/Code/localnodes/fresh3-p23/.github/workflows/teardown-instance.yml`
- `/home/dev/Code/localnodes/fresh3-p23/.github/workflows/provision-instance.yml`
- `/home/dev/Code/localnodes/fresh3-p23/scripts/ops/tests/teardown-workflow.test.sh`
- `/home/dev/Code/localnodes/fresh3-p23/scripts/ops/tests/provision-workflow.test.sh`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing-wiring.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/retry-stop.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/teardown.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/provision-handlers.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/cron-sweep.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/stripe-webhook.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/provisioning.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/promo.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/redis.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/github.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/mail-copy.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/utils/invites.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/shared/provisioning.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/app/pages/success.vue`
- `/home/dev/Code/localnodes/localnodes-onboarding/app/components/PaymentNotConfirmed.vue`
- `/home/dev/Code/localnodes/localnodes-onboarding/app/composables/useProvisioningStatus.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/app/utils/reason-copy.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/api/stripe-webhook.post.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/api/confirm-payment.post.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/api/teardown-check.get.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/api/teardown-result.post.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/api/provision-callback.post.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/server/api/provision-status.get.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/tests/unit/helpers/fake-redis.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/types/Errors.d.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/types/RefundsResource.d.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/types/InvoicePaymentsResource.d.ts`
- `/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/types/SubscriptionsResource.d.ts`


---

## Consensus Summary (23-43)

Both reviewers were source-grounded this round. Codex read both repos and reproduced two new gaps in the existing code. Argon used its read-and-test allow-list and opened 42 distinct files across both repos. Both say the design is the right one: one lifecycle lock, fenced Lua transitions, terminal states, the probe before charging, a second teardown-check before the DELETE, and the `provision-instance.yml` pin. They disagree on how far it goes. Argon rates the plan **MEDIUM**, with three local HIGHs. Codex rates it **HIGH**, "request revisions before execution": the plan's guarantees go beyond the mechanisms it specifies, mostly in refund recovery, refund truth, Stripe idempotency and Lua rollback.

Plan lines below are file lines in `23-43-PLAN.md`. Code paths are relative to `localnodes-onboarding/` unless they start with `html/` or `.github/`.

### Earlier HIGHs 3 to 8: how far 23-43 fixes them

| # | Codex | Argon | Read |
|---|---|---|---|
| 3 paid-site teardown | partly (refund eligibility needs a verified-refund predicate) | fully | Fixed for the original paths. The new `activation_failed` deletion case needs a truthful "refunded" predicate (see agreed concern 2). |
| 4 Stripe idempotency + lease | partly | fully | Stable keys and lease renewal are right. Pagination, frozen params, stored-500 handling and the local lease deadline are open (agreed concern 4, Codex HIGH 5). |
| 5 charge before HTTP; no compensation | partly | partly | The probe is sound: both confirmed the controller answers 401 before it reads the body (`ActivationController.php:73`). The refund path's inputs and recovery are incomplete (agreed concerns 1 and 2). |
| 6 stale failure over paid record | fully (as planned) | fully | Agreed. |
| 7 held index split write | partly | fully | Codex: Lua gives isolation, not rollback, and the billing sweep's stale `ZREM` (reproduced) can still drop the index. |
| 8 declined hand-back | fully (as planned) | partly | Argon: the void step that finds the invoice paid while the status is still `held` calls `handBack`, whose from-set is `declined` only. |

### Agreed concerns (raised by both)

1. **Task 6's refund step lacks inputs it relies on (HIGH from both).**
   - Codex reproduced a paid record with no `invoiceId`. `onFirstInvoicePaid` recovers the subscription from the webhook but never stores the invoice (`billing.ts:663`, `:808`; `billing.test.ts:812`). The refund then needs that id for `invoicePayments.list` (plan :516).
   - Argon: a 100%-off invoice has no `InvoicePayment`, so `invoicePayments.list` returns nothing. `amount_paid` is not stored on the record (`billing.ts:360-375`). The refund must call `invoices.retrieve` first to choose between `refundZero` and a real refund.
   - Fix: persist the first invoice's id and amount at payment time, and test both shapes.
2. **"Refunded in full" has no truth predicate (Codex HIGH 4, Argon HIGH 2).**
   - Codex: the plan adopts an existing refund without checking its amount or status. A refund can be partial, pending, failed or canceled. Task 7 also maps `refunding` to the terminal refunded screen and stops polling (plan :516, :559).
   - Argon: the orchestrator's answers are not wired into Task 6 or Task 7 (plan :684-692). Those are: the refund amount equals the captured amount, the `lateActivation` wording, and the `reconcile:flags` test.
   - Fix: define completion as captured amount equals successfully refunded amount, with matching currency and payment. Keep `refunding` non-terminal. Approve the `activation_failed` teardown only on that predicate.
3. **`reconcile:flags` is not declared in the Lua `KEYS` (MEDIUM from both).** Upstash rejects undeclared keys. Codex adds that the failure scripts' claim and build-lock keys are missing too, and that a multi-key script across record keys and global indexes needs an Upstash compatibility check, since standalone Redis parity does not prove it.
4. **The lease needs a local deadline (Codex HIGH 2; Argon Suggestion 4, unrated).**
   - Today `assertHeld()` depends on a flag the renewal timer updates. After an event-loop pause it can start Stripe, Drupal or GitHub work after the lease has gone.
   - Fix: track `leaseDeadline` locally, serialize renewals, and check the deadline before each external call.
   - Codex goes further. Record the operation's intent before each remote mutation, and reconcile its outcome after a lost lease. Redis cannot fence a call already in flight.

### HIGH concerns raised by one reviewer

- **Codex 1 (Tasks 1, 3, local): Lua isolation is not rollback.** A script that errors after `HSET` (for example, a wrong type on `HINCRBY` or `ZADD`) keeps its earlier writes. That is the HIGH 7 shape again. A lost EVAL reply does not prove nothing was written (plan :237, :251, :381; `fake-redis.ts:186`). Fix: validate types and arguments before the first write; add real-Lua tests for a mid-script error and for a lost reply; make the twin model partial writes.
- **Codex 3 (Tasks 1, 2, 6, local): there is no recovery route for the intermediate refund states.**
  - The billing sweep drops any non-`ready` member (`billing.ts:745`), and teardown excludes records with a `subscriptionId` (`teardown.ts:288`). So a crash in `refunding`, in `refunded`, or before `tearing_down` has no defined resume path.
  - Fix: write a per-state recovery table, keep sweep membership atomic with each step, and test a kill after each step through the real cron entry point.
- **Codex 5 (Task 3, design: idempotency): Stripe uniqueness is underspecified beyond the retry window.**
  - Subscription params are rebuilt from mutable config (`deps.price`, `billing.ts:536`).
  - Adoption lists only 20 subscriptions, with no pagination and no rule for multiple matches (`billing.ts:543`).
  - A replayed stored 500 plus an empty list does not prove the first request had no effect (plan :374, :376).
  - `CREATE_SCRIPT` stops deduplicating once the record expires (plan :390).
  - Fix: freeze the params with the attempt, paginate, quarantine multiple matches, and keep a durable processed-checkout marker.
- **Codex 6 (Tasks 1, 2, local, reproduced): index cleanup outside the scripts.**
  - Codex reproduced this sequence. The billing sweep reads a held record. Paid processing moves it to `ready` and adds it to `sweep:billing`. The sweep then removes the new member from its stale copy (`billing.ts:374`, `:745`).
  - `COUNT_FAILURE_SCRIPT` does not add the sign-up to `sweep:stops` (plan :252; `retry-stop.ts:219`, `:312`).
  - Fix: make sweep cleanup conditional, under the lock or in Lua, and add the sign-up to the stop index inside the failure transition.
- **Argon 1 (Tasks 2, 7, local): `handBack`'s from-set and P3's truth check.**
  - Plan :334 has the held step take "the paid transition" when its invoice read finds the invoice paid. But :311 routes a void that finds the invoice paid through `handBack`, whose from-set is `declined` only (:306). The record is still `held` at that point, so the transition is refused. The window is narrow, but it leaves a paid sign-up stuck.
  - `handBack` also does not say it releases the promo hold, as `markPaid` does (`billing.ts:376-382`).
  - The orchestrator's P3 rule (assert no capture before showing "You weren't charged") has no task step or test.
- **Argon 3 (Task 6, local):** the $0-invoice detection under agreed concern 1, plus the mail choice. `refundZero` must select the Stopped mail (P5), and a real refund must select the refund mail (P1) (`mail-copy.ts:173`).

### MEDIUM and LOW, single reviewer

- Codex, MEDIUM: `hostedInvoiceUrl` is written after the `held` transition commits. If that write fails, nothing repairs it, and the held mail cannot be sent. A checkout webhook redelivery can also lower the signup TTL to 48 h, under the 72 h floor (plan :259; `teardown.ts:158`; `stripe-webhook.ts:110`; `checkout.ts:56`).
- Codex, MEDIUM: the Drupal lock is re-entrant for the same backend (`DatabaseLockBackend.php:45`, `:127`). The planned re-entry test will not get `busy`. The 60 s value is a lease, not a wait, so it can expire while the mail is still sending.
- Codex, MEDIUM: the probe proves the site is reachable, not that it is the right provision. Define a stable `readyAt`, and keep the records past the 24 h no-probe deadline so the flag can be written.
- Codex, MEDIUM: a failing notification mail still blocks the teardown dispatch (`retry-stop.ts:615`, `:635`). This matters for the accepted straggler case.
- Argon, MEDIUM: raise the `ready` record and `signup:` TTLs to `KEEP_SECONDS`. `signup:` is created with 24 h at checkout, so it can expire inside the 24 h probe window, which starts later at `ready` (`stripe-webhook.ts:32`; `provision-handlers.ts:289`).
- Argon, MEDIUM: classify `StripeIdempotencyError` by status code. 409 or `idempotency_key_in_use` is unclear; a 400 parameter mismatch is invalid. Test the two-tick stored-500 sequence (`Errors.d.ts:252`).
- Argon, MEDIUM: after `siteNeverAnswered`, `handleProvisionStatus` still nudges billing every 10 s. Both the status nudge and `resumeBilling` must skip such a sign-up (`provision-handlers.ts:125`).
- Argon, MEDIUM: in `OrganizerActivation`, re-check install-complete after `resetCache()`, and guard `resetCache()` with `method_exists`, for test doubles of `StateInterface`.
- Argon, LOW: in `provision-instance.yml`'s "Notify status - failed", the `REPORT_OK` check comes after the token is derived (`:803-811`). `PROVISION_CALLBACK_URL` is set from the raw input on manual runs (`:617`). Codex rated the pin itself correct with no design concern.

### Divergent views

- **Overall risk:** Codex HIGH (revise before execution), Argon MEDIUM (fix three local gaps during execution). Codex found more cases where the plan's wording promises more than its mechanism delivers: Lua rollback, refund truth, intermediate refund states and Stripe aged attempts.
- **HIGH 4 and HIGH 7:** Argon says fully fixed. Codex says partly, citing the stale sweep `ZREM` it reproduced, and partial writes by scripts.
- **HIGH 8:** Codex says fully fixed for the original race. Argon says partly, because of the `held` versus `declined` from-set.
- **Design or local:** Argon classes all its HIGHs as local fixes within tasks. Codex classes three as design refinements: the lease and operation-recovery contract (2), refund completion and deletion eligibility (4), and Stripe idempotency (5).
- **Neither reviewer** found a path that approves teardown of a paid, not-refunded site, or that charges or completes a sign-up already `refunding`, `refunded`, `tearing_down` or `torn_down`, while its records exist. Codex notes that the deduplication authority goes away once the records expire.


---

# Round 2: 23-43 revision (2026-11-09)

<!-- Fix round 1's re-review: the last round under the 2-round breaker. Appended; earlier rounds are unchanged. -->

## How this round ran

- **Round status: one of the two named reviewers failed.** Codex ran clean. Argon (agy) ran, then stopped on a quota error before it wrote any review (details below). By the workflow's rule (ADR-2782 D4), a lane that was named on the command line and could not run is an error. This round is therefore **single-reviewer**, and nothing below was cross-checked by a second model. Argon was not retried and no other reviewer was substituted. That decision goes to the orchestrator.
- **Scope:** a focused re-review of the revised `23-43-PLAN.md`, still unbuilt. Each reviewer was asked to:
  - rule on Codex 1 to 6, Argon 1 to 3 and D1 to D3 (fixed fully, partly or not at all);
  - check the D1 timing relation: lease 60 s, renewed every 15 s, 20 s margin, every call timeout at most 15 s;
  - raise new HIGHs only if they come from the revision;
  - not repeat round-1 MEDIUMs or LOWs unless the revision made them worse.
- **The commits reviewed:**
  - The orchestrator named the revision as 46a63583 and 4f7a2c33. Both objects exist in fresh3-p23, but no branch contains them.
  - `main` carries the same two commits as **9b5e2298** and **cf23f3f0**: same messages, same stats. That points to a rebase upstream of this run.
  - `git diff 4f7a2c33 HEAD -- 23-43-PLAN.md` is empty, so the plan reviewed is byte-identical to the one named.
  - Reviewed at fresh3-p23 `main` 6a42a6b4. Onboarding `lane/phase-23` was at bf746dd, unchanged since round 1.
- **Codex:**
  - It ran through the GSD lane (`review-lane invoke --slug codex --explicit`), with `-s read-only` inserted by the same PATH wrapper as round 1.
  - Its banner shows `model: gpt-6.1-sol`, `sandbox: read-only`, `approval: never` and `reasoning effort: high`.
  - The prompt carried the PROJECT.md head, the roadmap section, the full revised plan, the round-2 context block and the instructions.
  - It ran from 10:12:20Z to 10:16:37Z (4 min 17 s).
- **Antigravity (Argon), failed:**
  - Command: `agy --model gemini-4-argon-high --add-dir <onboarding repo> --log-file <run log> --output-format stream-json -p "$(cat prompt)" --print-timeout 900s < /dev/null`, with cwd fresh3-p23 and agy's allow-list unchanged.
  - The revised plan is 145,395 bytes, over the 128 KiB argument cap. So the prompt (6,404 bytes) held only the round-2 context block and the instructions, and told Argon to read the plan from disk.
  - Two records confirm the model: the stream's `init` event, and the log line `Print mode: starting (promptLength=6404, model="gemini-4-argon-high")`.
  - It ran from 10:12:20Z to 10:12:53Z (33 s). It made 8 `read_file` calls: `23-43-PLAN.md` 4 times, `23-ORCH-INBOX.md` twice and `23-REVIEWS.md` twice.
  - It then ended with `status: ERROR` and wrote no review. Usage was 51,897 input tokens and 886 output tokens. Error, verbatim: `Individual quota reached. Please upgrade your subscription to increase your limits. Resets in 132h41m27s.`
- **Spot check of Codex's new HIGH (not a finding of this round):**
  - `server/utils/stripe.ts:11` builds `new Stripe(key)` with default options, so the default Node transport.
  - In `node_modules/stripe/cjs/net/NodeHttpClient.js`, `req.setTimeout(timeout, …)` (:46) is Node's socket-inactivity timeout. The response body is read later in `toJSON()` (:90-100), with no deadline.
  - This matches Codex's premise: the SDK's `timeout` is not a whole-operation bound.
- **Read-only:** neither working tree changed during the run.
- **Diagnostics kept** in `.review-diagnostics/` (not committed): Codex's review, its stderr with the banner, the lane result, and Argon's stream, log and prompt.

## Codex Review (23-43, round 2)

## 23-43

### Summary

The revision fully addresses most round-1 findings **at the plan level**. D1 remains incomplete: the proposed Stripe timeout does not enforce the total operation deadline used in the lease proof. Lost-EVAL recovery also remains underspecified for transitions that retain their current status. The refund completion predicate and recovery routing are substantially improved. This is a source review of an unbuilt plan; no files were changed or network services called.

### Round-1 disposition table

References below link to the revised plan’s actual file lines.

| Finding | Verdict | Evidence and remaining gap |
|---|---|---|
| **Codex 1 — Lua errors and lost replies** | **fixed partly** | Validate-before-write, realistic twins and real-Redis parity address partial mutations: [23-43-PLAN.md:251](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:251), [23-43-PLAN.md:291](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:291). However, the claim that a repeated transition is refused by its status from-set is false for same-status transitions; see the replay concern below. |
| **Codex 2 — Stale external work** | **fixed partly** | Sent-time deadlines, serialized renewal, fenced intents and reconciliation are explicit: [23-43-PLAN.md:243](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:243), [23-43-PLAN.md:249](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:249). The timeout and clock assumptions do not establish the claimed timing guarantee. |
| **Codex 3 — Refund recovery and missing invoice** | **fixed fully** | Paid transitions preserve invoice ID, amount and currency; teardown recovery includes subscription-bearing refund cases: [23-43-PLAN.md:283](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:283), [23-43-PLAN.md:342](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:342). The refund state table, dedicated sweep and crash-resume tests cover intermediate states: [23-43-PLAN.md:558](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:558), [23-43-PLAN.md:563](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:563). |
| **Codex 4 — Full refund and premature success UI** | **fixed partly** | The main refund path now requires succeeded status, exact amount, currency and payment identity; pending refunds remain recoverable: [23-43-PLAN.md:561](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:561). Task 7 nevertheless introduces a separate P3 fallback to refund-success wording without requiring that predicate: [23-43-PLAN.md:609](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:609). |
| **Codex 5 — Stripe uniqueness** | **fixed fully** | Frozen parameters, stable attempts, complete pagination, multiple-match quarantine, three-unclear review and the separate 30-day marker are explicit: [23-43-PLAN.md:400](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:400)–413. |
| **Codex 6 — Lost sweep membership** | **fixed fully** | Cleanup compares current state atomically, and the second failure inserts into `sweep:stops` within the counting script: [23-43-PLAN.md:255](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:255), [23-43-PLAN.md:275](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:275). |
| **Argon 1 — Held hand-back, promo release, P3** | **fixed fully** | Both held and declined are accepted, webhook subscription fallback and promo release are specified, and `noCapture` has server and mounted-screen tests: [23-43-PLAN.md:328](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:328), [23-43-PLAN.md:609](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:609). The requested fallback creates the separate wording concern below. |
| **Argon 2 — Amount and late-activation rulings** | **fixed fully** | Late-activation flagging, shortened mail copy and captured-amount assertions are explicit: [23-43-PLAN.md:565](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:565)–567. The corresponding page branch is specified at [23-43-PLAN.md:613](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:613). |
| **Argon 3 — Zero-charge invoice** | **fixed fully** | Invoice retrieval precedes payment lookup; zero amount skips payment/refund calls and selects the approved Stopped mail: [23-43-PLAN.md:560](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:560), [23-43-PLAN.md:566](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:566). |
| **D1 — Deadline and intents** | **fixed partly** | The machinery is specified, but its total-time bound is not implemented by the selected SDK option. See timing check and HIGH below. |
| **D2 — Verified refund completion** | **fixed partly** | Backend predicate, pending polling and waiting screen are addressed at [23-43-PLAN.md:561](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:561) and [23-43-PLAN.md:612](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:612). The P3 fallback bypasses the presentation truth condition. |
| **D3 — Conservative Stripe reconciliation** | **fixed fully** | The approved policy is carried into executable task requirements, including the tick-by-tick stored-500 test: [23-43-PLAN.md:400](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:400)–413. |

“Fixed fully” means fully addressed **in the plan**, pending implementation and verification.

### D1 timing check

**The arithmetic is correct; the unconditional guarantee is not established.**

- **Nominal relation:** `60 − 15 = 45 > 20 > 15` seconds. With a genuine total-operation bound and an accurate elapsed-time clock, a call starting with at least 20 seconds remaining and finishing within 15 seconds leaves at least five seconds before the conservative deadline. Constants and assertions are specified at [23-43-PLAN.md:245](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:245) and [23-43-PLAN.md:271](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:271).

- **Sent versus acknowledged:** Computing the deadline from when SET/renewal was **sent** is appropriately conservative. Waiting for acknowledgement would incorrectly credit network delay as remaining lease time. A failed or hanging renewal must leave the previous deadline unchanged; the proposed rules do that. [23-43-PLAN.md:243](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:243), [23-43-PLAN.md:272](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:272).

- **Clock behaviour:** The lease’s injected `now` has no monotonic-clock contract. Existing billing uses `Date.now`; a backward wall-clock adjustment could falsely increase perceived lease time. Use a separate monotonic elapsed-time clock for lease accounting, with conservative handling of suspension. Persisted business timestamps can remain wall-clock timestamps. [23-43-PLAN.md:272](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:272), [billing.ts:161](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts:161).

- **Whole-operation timeout:** Stripe’s installed Node transport calls `req.setTimeout`, then buffers the response separately. This does not establish a 15-second total deadline covering connection setup and response consumption. Disabling SDK retries removes retry amplification, not this gap. [NodeHttpClient.js:46](/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/cjs/net/NodeHttpClient.js:46), [NodeHttpClient.js:90](/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/cjs/net/NodeHttpClient.js:90).

- **Abort coverage:** The existing activation request attaches `AbortSignal.timeout` and consumes JSON under that signal. Preserve that coverage for every fetch wrapper. Merely switching Stripe to its Fetch transport is insufficient: its timer is cleared when `fetch` returns, before subsequent `response.json()`. [billing.ts:242](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts:242), [FetchHttpClient.js:65](/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/cjs/net/FetchHttpClient.js:65), [FetchHttpClient.js:78](/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/cjs/net/FetchHttpClient.js:78), [FetchHttpClient.js:126](/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/cjs/net/FetchHttpClient.js:126).

- **Sequential calls:** The plan correctly requires a check before **each** call. It must occur after awaited intent persistence and immediately before invocation; a single check cannot cover pagination or a sequence of calls. [23-43-PLAN.md:283](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:283).

- **Remote effects:** Even a complete client deadline cannot guarantee remote execution stops before lease expiry, especially during process pauses. Fenced writes and durable intent reconciliation must remain the correctness mechanism. The revision specifies those, but the guarantee should distinguish bounded client waiting from remote completion. [23-43-PLAN.md:249](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:249)–250.

### New HIGHs from the revision

**H1 — local: D1’s newly specified timeout enforcement does not implement its timing premise.**

Task 1 treats passing `timeout: 15000` and `maxNetworkRetries: 0` as establishing the operation bound. The production Stripe client uses the default transport, whose timeout is implemented through `req.setTimeout`; JSON consumption waits separately for the response’s end. A response that continues delivering data can exceed 15 seconds without satisfying the proposed total-time bound. [23-43-PLAN.md:246](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:246), [stripe.ts:11](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/stripe.ts:11), [NodeHttpClient.js:46](/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/cjs/net/NodeHttpClient.js:46), [NodeHttpClient.js:94](/home/dev/Code/localnodes/localnodes-onboarding/node_modules/stripe/cjs/net/NodeHttpClient.js:94).

**Required correction:** Specify a total deadline through request preparation, connection and body consumption, abort the underlying transport where possible, and test delayed connection and trickling-body cases. A bare `Promise.race` only stops waiting. Preserve unknown-outcome reconciliation when cancellation cannot establish the remote result.

This is a defect in the revision’s new D1 enforcement mechanism, within Task 1; it does not require changing the approved money policy.

### New MEDIUMs/LOWs from the revision

- **MEDIUM — Lost-EVAL replay safety is overstated.** The new claim that the from-set rejects a repeated transition does not hold for `pending`, fields-only updates or intent transitions that retain the same status. Replaying an executed-but-unacknowledged counter update can count twice. Require an operation ID, expected revision/counter guard, or another explicit replay discriminator, and test lost replies on a same-status transition. [23-43-PLAN.md:252](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:252), [23-43-PLAN.md:259](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:259). The existing pending path increments `billingTries` while preserving lifecycle status: [billing.ts:386](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/billing.ts:386).

- **MEDIUM — The new P3 fallback can claim an unproved refund.** `noCapture === false` establishes neither refund initiation nor success, yet Task 7 selects P2’s “refunded … in full” wording. Flagging reconciliation does not establish that truth condition. Require the D2 predicate before showing P2; otherwise obtain approved unresolved-payment wording. This implements an earlier orchestrator instruction, so the conflicting copy rule needs an orchestrator ruling. [23-43-PLAN.md:609](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-43-PLAN.md:609), [23-UI-SPEC.md:669](/home/dev/Code/localnodes/fresh3-p23/.planning/workstreams/v4/phases/23-self-serve-onboarding/23-UI-SPEC.md:669)–671.

### Risk Assessment

**HIGH — not ready to execute unchanged.** Most round-1 corrections are complete in the task specifications, but D1 still relies on an unsupported timeout premise. Resolve that enforcement gap, same-status replay handling and the contradictory refund wording. Under the stated final-round circuit breaker, the remaining HIGH warrants escalation.

---

## Antigravity Review (23-43, round 2)

Antigravity lane failed or returned empty output.

```json
{"status":"ERROR","response":"","error":"Individual quota reached. Please upgrade your subscription to increase your limits. Resets in 132h41m27s.","duration_seconds":29.186562315,"num_turns":1,"finished_reason":"error"}
```

Before the error, Argon read `23-43-PLAN.md` (4 times), `23-ORCH-INBOX.md` (twice) and `23-REVIEWS.md` (twice). It wrote no review text.

---

## Single-reviewer round

There is no consensus section, because only Codex produced a review. Everything below is Codex's alone and was not cross-checked.

### Round-1 findings after the revision (Codex)

| Finding | Verdict | What is still missing |
|---|---|---|
| Codex 1, Lua errors and lost replies | partly | Validating before the first write and parity on real Redis close the partial-write case. The claim "a re-run is harmless because the from-set refuses it" is false for transitions that keep their status: `pending`, fields-only updates and intent writes (plan :252, :259). |
| Codex 2 = D1, stale external work | partly | The deadline, serialized renewals and fenced intents are specified (plan :243, :249). The timing premise does not hold (see below). |
| Codex 3, refund recovery and missing invoiceId | fully | Plan :283, :342, :558, :563. |
| Codex 4 = D2, verified refund | partly | The refund predicate, the polling of pending refunds and the P6 waiting screen are specified (plan :561, :612). Task 7's P3 fallback shows P2's "refunded … in full" wording without the D2 predicate (plan :609). |
| Codex 5 = D3, Stripe uniqueness | fully | Plan :400-413. |
| Codex 6, lost sweep membership | fully | Plan :255, :275. |
| Argon 1, held hand-back, promo release, P3 | fully | Plan :328, :609. The fallback wording problem is listed under Codex 4. |
| Argon 2, the amount and lateActivation rulings | fully | Plan :565-567, :613. |
| Argon 3, the zero-charge invoice | fully | Plan :560, :566. |

"Fully" means fully addressed in the plan. The code is not built or verified.

### D1 timing (Codex)

- **The arithmetic holds:** 60 − 15 = 45 > 20 > 15. Measuring the deadline from when the SET or renewal was **sent** is the right, conservative choice. A failed or hanging renewal leaves the old deadline in place.
- **The guarantee does not hold**, for three reasons:
  1. **The Stripe timeout is not a whole-operation bound.** The default Node transport's `req.setTimeout` is an inactivity timer, and the response body is read with no deadline (`NodeHttpClient.js:46`, `:90-94`). Stripe's Fetch transport clears its timer before `response.json()` (`FetchHttpClient.js:65`, `:78`, `:126`).
  2. **The lease clock is not specified as monotonic.** The plan's injected `now` (:272) has no such contract, and today's code uses `Date.now()` (`billing.ts:161`).
  3. **A client deadline can't stop work on Stripe's side.** The fenced writes and intent reconciliation remain the real correctness mechanism.
- **Remaining fixes:**
  - Check the margin after the intent is written, right before each call, including each page of a paginated list.
  - Keep `AbortSignal` coverage over the body read for every fetch wrapper, as `billing.ts:242` already does for activation.

### New HIGH (Codex)

- **H1 (Task 1, local): D1's timeout enforcement does not deliver its timing premise.**
  - Task 1 treats `timeout: 15000` plus `maxNetworkRetries: 0` as a 15 s bound on each operation (plan :246; `stripe.ts:11`; `NodeHttpClient.js:46`, `:94`). A slow connect or a trickling body can run past 15 s.
  - Fix:
    - Put one total deadline over request preparation, connect and body read, and abort the underlying transport where possible.
    - Test a delayed connect and a trickling body.
    - Keep reconciliation for an unknown outcome when the abort can't establish the remote result.
  - The approved money policy does not change.

### New MEDIUMs (Codex)

- **Replay safety after a lost EVAL reply is overstated.** Re-running a counter update that ran but whose reply was lost (for example `billingTries` on `pending`, `billing.ts:386`) counts it twice. Fix: an operation id or an expected-revision guard, plus a lost-reply test on a transition that keeps its status (plan :252, :259).
- **The P3 fallback can claim a refund that isn't proven.** `noCapture === false` proves neither that a refund started nor that it succeeded. Show P2 only when the D2 predicate holds; otherwise use approved wording for an unresolved payment. This implements an earlier orchestrator instruction, so it **needs an orchestrator ruling** (plan :609; `23-UI-SPEC.md:669-671`).

### Risk (Codex)

**HIGH: not ready to execute unchanged.** Most round-1 fixes are complete in the plan. H1, the replay-after-lost-reply rule and the P3 wording are open. Codex adds that, under the final-round breaker, the remaining HIGH should be escalated.
