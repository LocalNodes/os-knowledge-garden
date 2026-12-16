# Phase 23: Self-Serve Onboarding - Context

**Gathered:** 2026-11-06
**Status:** Ready for planning

**In short:** a stranger can sign up, pay (Stripe test mode), get a working community site and reach a first cited answer without talking to Tom. Because localnodes.xyz is now pre-launch, public sign-up stays closed. Invited people (pilots now, early-access waves on launch day) get through by an email invite. Phase 23 builds and tests everything; the launch itself runs later from a runbook, after Phase 25, with Tom's OK.

<domain>
## Phase Boundary

Delivers ONB-01 to ONB-07, PLACE-01 and PLACE-02 (ROADMAP Phase 23, success criteria 1-12), plus the invite path the pre-launch decision made necessary:

- Finish paused v2.0 work. From 16-02, only the welcome email is left: the progress UI is already built. From v2.0 Phase 17: a clear failure screen, retry without paying again, and an automatic refund.
- Invite-by-email access through the closed sign-up flow (pilots and early-access waves), and single-use pilot promo codes.
- The organizer guide, site terms and takedown, suggested topic types, bring-your-own AI, and place-free, location-optional sign-up.
- A launch-day runbook, tested end to end in Stripe test mode. It is **written and dry-run** in Phase 23. It **runs** at launch, after Phase 25.

Not in this phase: opening `NUXT_LAUNCH_OPEN`, Stripe live mode, setting a price, buying a second server. Those are runbook steps for Tom.

Work spans three places: `fresh3` (Drupal distribution and `docker/entrypoint.sh`), `../localnodes-onboarding` (Nuxt sign-up app on Vercel), and `fresh3/.github/workflows/provision-instance.yml` (provisioning CI).
</domain>

<decisions>
## Implementation Decisions

### Getting invited people through the closed flow (orchestrator ruling Q1, 2026-11-06)
- **D-01:** Invite by email. The invited person enters their email on the gated sign-up entry page. If the email is on the invite list (pilot list, or the current early-access wave), the server emails them a sign-in link. That link opens the sign-up flow for that person only. The public gate stays closed: `/onboarding` still redirects for everyone else, and the gated API routes still 404 without a valid invite. — **Reversibility:** costly — it changes the gate in `shared/launch.ts`, the checkout, the webhook and their tests.
- **D-02:** The invite token is single-use, short-lived and bound to the invited email. Checkout uses the invited email; the person can't swap in another one.
- **D-03:** The server decides "invited", never the client. Create-checkout writes the invited flag (and invite id) into the Stripe Checkout Session metadata. The webhook acts on a closed-flag `checkout.session.completed` only when that metadata says invited **and** a re-check against the invite list still passes. Otherwise it keeps today's behaviour (200, no action).
- **D-04:** Required tests: an uninvited direct call to create-checkout is refused; a forged or reused token is refused; an invited checkout provisions while `NUXT_LAUNCH_OPEN` is closed. The existing `launch-gate.test.ts` and `stripe-webhook-closed.test.ts` keep passing for the uninvited case.
- **D-05:** The invite list lives server-side (Upstash Redis, which the app already uses), filled from the Resend "LocalNodes early access" segment by wave, and by hand for pilots. Email addresses are never logged and never used as plain keys (same rule as `server/utils/early-access.ts`: hash them).

### Pilot codes (ONB-04)
- **D-06:** A pilot's invite also carries a single-use Stripe promotion code (`max_redemptions: 1`, 100% off). It is checked before checkout and before any provisioning, and a reused or exhausted code is rejected with a plain message. A 100%-off pilot still goes through the full checkout, webhook and refund paths in test mode.
  - *Superseded in part, 2026-11-08 (T-3, ruling P(a); 23-RULINGS-1108.md):* there are no "refund paths" any more. Checkout only saves the card (Stripe setup mode), and a pilot saves a card too. The code is checked and held before checkout as before, but it is applied when the subscription is created after the build, not at checkout (23-31). A pilot goes through the same checkout, webhook and stop paths in test mode. When and how the subscription is created is in Tom's billing rules B-1 and B-2; the plan for it (23-32) is pending a revised delta.

### Launch day (Q2, Q3, Q4)
- **D-07:** Default launch shape: waves of early-access invites sorted by kind of group. First buyers go first (co-op, online guild or DAO, land trust), then the rest. Each wave is sized to free server room. After the waves, the public flag opens. The runbook marks the launch shape **"Tom confirms"**. Not a blocker for this phase.
- **D-08:** Server room: when the VPS lacks room for another site (a capacity check before checkout, based on free memory on the Coolify server), sign-up shows a polite "We're full right now. We'll email you when there's room" message. It records the email, doesn't take payment, and starts no provisioning. A second server is a launch-day runbook item for Tom.
- **D-09:** Build with any price (the Stripe price id stays config). Each wave can carry an optional discount code. Price and perks are Tom's to set before launch.
- **D-10:** The launch-day runbook lists, in order: Tom confirms launch shape, price, perk and Stripe live mode; the LANDING.md §5 launch gate (every row Live or cut); server room (second server?); waves sent (every mail has the Resend unsubscribe link); then the public flag opens. The runbook is dry-run end to end in Stripe test mode during Phase 23.

### Stripe mode (Q7)
- **D-11:** Don't assume production is in test mode. A blocking human checkpoint has Tom confirm in the Vercel or Stripe dashboard that localnodes.xyz uses `sk_test_` keys and a test price id. Nothing that charges runs against production before it passes. Live mode needs Tom's OK (ROADMAP production rule).

### Provisioning fixes (planner decisions, accepted by the orchestrator)
- **D-12:** Paid and invited sign-ups provision with `demo_module: none` and `gemini_key_tier: paid`. Today `server/utils/github.ts` sends `localnodes_demo` and no tier, so a real sign-up would get demo content, or be refused by the G8 paid-key check.
- **D-13:** The one-time admin login link goes **only** in the welcome email. It is no longer sent in the provision callback, stored in Redis, or returned by `/api/provision-status` (today anyone with the Stripe session id can read it). The success page says "Check your email for your sign-in link" and links to the site.
- **D-14:** The welcome email moves out of the curl in `docker/entrypoint.sh` into a Drupal-sent mail that uses the 22.1-07 LocalNodes template and the community's name. It is sent after `localnodes_platform` has set up the SMTP transport (fixes the "sendmail before the SMTP transport" error; see Folded Todos). The entrypoint keeps only triggering it, in line with CLAUDE.md's entrypoint rules.
- **D-15:** Retry: a `failed` status frees the provisioning lock (today a 1-hour SETNX lock blocks it). The organizer retries from the failure screen with the same paid session, with no new checkout. The failure screen says in plain words what failed and what happens next.
  - *Note, 2026-11-08:* unchanged by T-3. The retry reuses the same saved card and session, with no new checkout (23-14). Tom's billing rule B-1 keeps the free retry for build failures only: a declined card gets no free retry.
- **D-16:** Refund: after 2 failed attempts, the system refunds the subscription's first invoice payment, cancels the subscription and sends the organizer a plain email. Each step is idempotent (keyed by session) so it can't refund twice. A forced-failure test proves it in test mode.
  - *Superseded, 2026-11-08 (T-3, Tom ruled that the card is charged only after the site is live; 23-RULINGS-1108.md):* nothing is charged before the site is built, so there is nothing to refund. After 2 failed build attempts the sign-up **stops**: the code hold, the provisioning lock and the capacity count are released, the saved card is detached, the record is marked stopped, and one mail says "We couldn't set up your site. You weren't charged, and we've removed your saved card." Each step is idempotent, keyed by the provision id. The forced-failure test proves the stop: no PaymentIntent, invoice or subscription, and the card detached (23-14, 23-23). A card declined at the first charge is a separate case under Tom's billing rule B-1 (tear down, not charged); its plan is pending a revised delta.
- **D-17:** Failure reporting: every provisioning failure, in CI or in the entrypoint, sends a `failed` callback with a short, safe reason. No secrets, keys or stack traces reach the browser.
- **D-18:** Every site created during Phases 23-24 is logged in `.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md` for keep or retire. Deleting any Coolify app needs Tom's OK.
  - *Note, 2026-11-08 (Tom's answers 2 and 4, 23-RULINGS-1108.md "2026-11-08 (afternoon)"):* automated deletion of a Coolify app is allowed in exactly two cases, both approved by Tom on 2026-11-08: a sign-up whose first payment was not made (the card was declined, or a 3DS confirmation was not made in time; B-1), and a sign-up whose build failed twice (its half-built app). Both go through `.github/workflows/teardown-instance.yml` (23-36). It deletes only an app whose description is that sign-up's provision tag (`ln-provision:{provision_id}`), refuses an untagged app or an app with another tag, and acts only after the sign-up app confirms the teardown for that provision id (23-37). Every other delete stays Tom's call.

### AI at sign-up (ONB-06, ONB-07, Q6)
- **D-19:** The topic-type suggestion at sign-up and default-tier sites both use the LocalNodes paid Gemini key (project localnodes-ai-1104), with a per-site cap. **Precondition, not yet true:** billing is closed; Tom is reopening it. The plan carries a checkpoint that the key's billing is on before any test that calls Gemini with member content. The suggestion call is rate-limited per invite and per IP.
- **D-20:** Suggested topic types: the organizer describes their community in a sentence or two, the server proposes types, the organizer edits and confirms. Taxonomy terms are content, so creating them on the new site is a per-instance provisioning step (not module config). If skipped, the defaults plus Phase 22's "Reference" type apply.
- **D-21:** Bring your own AI: default, own Gemini key, or own OpenRouter key (ZDR on, `data_collection: deny`). Keys never travel as GitHub workflow inputs (they show on the run page), never appear in logs, and are never shown back in the UI. They are held encrypted only long enough to set them as Coolify env on the new app by API, then deleted. The chat and embedding models are fixed at install. Failover to a backup provider uses Drupal AI's `AiExceptionEvent`.

### Wording and design
- **D-22:** PLACE-01: sign-up, invite mails, onboarding screens and the guide say "community" for any shared purpose and never assume a place. The landing page's banned-phrase check (`tests/fixtures/banned-claims.json`, `voiceRules`) is extended to the sign-up pages and mails.
- **D-23:** PLACE-02: location fields are optional in the data model; a test creates and runs an online-only guild end to end.
- **D-24:** Design: Phase 23 writes its own screen-level UI-SPEC delta in this folder, citing `22-UI-SPEC.md` (DES-01). It covers invite entry, the "check your email" step, sign-up with topic types and AI choice, coupon, full-server, progress, failure and retry, and welcome. It may add components and copy, never change tokens. Task-flow pages are forced light. Every screen passes axe-core WCAG 2.2 AA (zero serious or critical issues), plus a manual keyboard and screen-reader pass. No puzzle CAPTCHA; paste works in every code field (SC 3.3.8).
- **D-25:** Terms and takedown (ONB-05): plan the terms draft, the "Report a problem with this page" link on every imported page, and a report that reaches the steward and the host, with an unpublish action. A blocking human checkpoint, **"lawyer reviewed"**, comes before the first non-test pilot signs up. The orchestrator is getting the who and budget from Tom. Other plans don't wait on it.

### Environment and process
- **D-26:** Nothing Docker on the Mac. DDEV work runs on desktop-dev in a lane the orchestrator assigns; ask the orchestrator before starting one. Never edit `.planning/workstreams/v4/STATE.md`. Commit with explicit paths only.
- **D-27:** Phase 23 can't start building until 22.1 wave 3+ (token source, 22.1-07 email template, 22.1-08 Nuxt tokens) and 22.2 (Open Social 13.1) are merged. Phase 20's known-good image is the provisioning base.

### Claude's Discretion
- Exact invite token format and lifetime (the brief: single-use, short-lived, email-bound), the Redis key layout, the capacity-check threshold, and how the topic-type prompt is worded, within the decisions above.

### Folded Todos
- **Two error groups in every fresh-install log** (`.planning/todos/pending/2026-11-05-fresh-install-log-errors.md`): sendmail runs before the SMTP transport is set. It folds into D-14, because the welcome mail must wait for the transport. The `social_demo` missing-uuid half is out of scope, since sign-ups use `demo_module: none`.
- **Re-run 22-33 guardrails after the AI bump** (`2026-11-05-rerun-22-33-guardrails-after-ai-bump.md`): reviewed, not folded. It belongs to Phase 22 or 22.2. It matters here only because sign-up sites need the InputLengthLimit guardrail, so it's listed as a dependency check in D-27.
</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Scope and requirements
- `.planning/workstreams/v4/ROADMAP.md` §"Phase 23: Self-Serve Onboarding": goal and success criteria 1-12
- `.planning/workstreams/v4/REQUIREMENTS.md` §ONB, PLACE-01/02, DES-01/02, GATE-01: requirement text
- `.planning/milestones/v2.0-phases/16-status-notification/16-02-PLAN.md`: paused welcome-email and progress work (the UI half has already landed)
- `.planning/milestones/v2.0-phases/15-provisioning-pipeline/`: how provisioning was built

### Pre-launch and launch day
- `.planning/gtm/POSITIONING.md` §"Pre-launch decision (Tom, 2026-11-06)": launch only after funds and votes; the launch gate
- `.planning/brand/LANDING.md`: pre-launch page, the early-access form and list (§3.9), the unsubscribe rule, and the §5 claims inventory that gates `NUXT_LAUNCH_OPEN`
- `.planning/gtm/PILOT-OFFER.md`: what pilots are promised

### Design and brand
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-UI-SPEC.md`: the v4.0 design contract (DES-01). Onboarding patterns, Nuxt components, light task-flow pages, SC 3.3.8
- `.planning/brand/BRAND.md`: voice, palette and word rules
- `.planning/workstreams/v4/phases/22.1-localnodes-brand-design-system/22.1-CONTEXT.md` and `22.1-07-PLAN.md`: one email template for every mail

### Operations and AI
- `.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md`: VPS capacity (§4), instance ledger
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-AI-SPEC.md`: the G8 paid-key guardrail and the AI rules
- `CLAUDE.md`: config-at-source and entrypoint rules

### Code (sign-up app, `../localnodes-onboarding`)
- `shared/launch.ts`, `server/middleware/launch-gate.ts`, `app/middleware/launch-gate.global.ts`: the gate
- `server/api/create-checkout.post.ts`, `server/api/stripe-webhook.post.ts`, `server/utils/stripe-webhook.ts`: checkout and webhook
- `server/utils/provisioning.ts`, `server/utils/provision-handlers.ts`, `server/utils/github.ts`: trigger, lock, callback, dispatch
- `server/utils/early-access.ts`: Resend list, hashing and rate-limit patterns to reuse
- `app/pages/success.vue`, `app/composables/useProvisioningStatus.ts`, `app/components/Provisioning*.vue`: progress UI

### Code (fresh3)
- `.github/workflows/provision-instance.yml`: inputs, the G8 check, Coolify create and env
- `docker/entrypoint.sh` lines ~144-195: organizer account, one-time link, callbacks, welcome curl
</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- `useProvisioningStatus` plus `ProvisioningProgress`, `GardenAnimation` and `ProvisioningComplete`: the progress UI already polls `/api/provision-status`. It needs a failed/retry state and must stop showing the login link.
- `server/utils/early-access.ts`: email hashing, a per-IP rate limit, uniform replies, and the Resend client. These are the patterns for the invite request endpoint.
- `shared/launch.ts` `gateDecision()`: a pure function, so it's the natural place to add an "invited session" pass.
- `tests/fixtures/banned-claims.json` `voiceRules`: extend it to sign-up pages for PLACE-01.

### Established Patterns
- Pure handler functions with injected Redis and Stripe, unit-tested with Vitest (`provision-handlers.ts`, `stripe-webhook.ts`).
- Idempotency through Redis SETNX keyed by Stripe session id (`provisioning.ts`).
- Config ships in module `config/install` or from `localnodes_platform_install()`. Per-instance content (topic terms, organizer user) is created at provisioning.

### Integration Points
- create-checkout → session metadata (invited, invite id, topic types, AI choice ref) → webhook → `dispatchProvisioningWorkflow` → provision-instance.yml → Coolify env → entrypoint → callbacks → Redis → success page.
- Bring-your-own keys bypass the dispatch inputs: they are stored encrypted, then set on Coolify by API.
</code_context>

<specifics>
## Specific Ideas

- Full-server message, in this spirit: "We're full right now. We'll email you when there's room."
- Waves go first to co-op, guild or DAO, and land trust sign-ups, using the "What kind of group?" answer the early-access form already collects.
- Every mail to the early-access list carries the Resend unsubscribe link (LANDING.md standing rule).
</specifics>

<deferred>
## Deferred Ideas

- Second server for launch capacity: a launch-day runbook item for Tom (D-08).
- WaaP Gas Tank set up at onboarding: WAAP-F3, after the move to a mainnet L2.

### Reviewed Todos (not folded)
- `2026-11-06-explore-anonymous-fellowships.md`: a product exploration, not onboarding scope.
- `2026-11-06-explore-codifying-rules-and-hierarchies.md`: governance, rung 2.
- `2026-11-06-explore-funding-funnel.md`: funding, not scheduled.
- `2026-11-05-rerun-22-33-guardrails-after-ai-bump.md`: Phase 22/22.2 (see Folded Todos note).
</deferred>

---

*Phase: 23-self-serve-onboarding*
*Context gathered: 2026-11-06*
