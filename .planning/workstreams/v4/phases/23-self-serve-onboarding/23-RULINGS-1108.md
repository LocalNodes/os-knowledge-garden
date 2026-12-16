# Phase 23 rulings from the orchestrator, 2026-11-08

These answer the five entries in 23-ORCH-INBOX.md. Tom's TA-1 canvas answers are added below later today.

**R5, unsubscribe link in the invite sign-in mail: (a).**
- Build a `/unsubscribe` route on the sign-up site with a signed, expiring token that removes the address from the early-access segment.
- Support RFC 8058 one-click: `List-Unsubscribe` with the https URL plus `List-Unsubscribe-Post: List-Unsubscribe=One-Click`, and a POST handler with no confirmation page. A GET shows a one-button confirmation.
- Derive the signing key from an existing server secret with HKDF and a fixed label, if one is suitable. Add the 14th config key only if none is.
- Build it in 23-19, or in a small task before the first real invite mail.
- Never ship the literal `{{{RESEND_UNSUBSCRIBE_URL}}}` in a `POST /emails` mail. Add a test that fails if any transactional template contains it.

**Redis down at an invited, paid checkout: (a), plus a cheap safety net.**
- When the failure is a Redis or infrastructure error, the webhook answers 5xx so Stripe retries on its own backoff. A real refusal (not invited, already used) still answers 200. Build it as a small task inside 23-14, with a test for each branch.
- Also add a reconciliation command to the 23-21 runbook: it lists paid checkout sessions from the last 72 hours that have no provision record. It only reads; refunds stay manual. This covers the case where retries run out.

**Dispatch fails after the invite is claimed: confirmed as proposed.**
- 23-14 frees the lock, sets `failed` with reason `unknown`, and counts it as attempt 1, so the person gets the one free retry.
- If the retry fails too, the automatic refund runs as specced.
- Nobody is harmed, since a second failure refunds, and the attempt count stays simple.
- Log the dispatch error server-side with the checkout session id. The person never sees it.

**"Too many suggestions" copy: use the UI-SPEC row.** "You've asked for suggestions a lot. Wait a bit, or add your own types." 23-19 switches to it.

**Welcome mail step 2: keep "Open your group."** No action unless Tom asks at TA-1.

## Tom's canvas review (TA-1, TA-2, TA-3), 2026-11-08

**TA-1: approved with changes** for all nine boards. Record it in 23-TOM-ASKS.md, then apply the following before the UI plans build.

**T-1, Get help address.** The address is `hello@localnodes.xyz`, used for the footer "Get help" and as reply-to. It can receive mail now: Cloudflare Email Routing was turned on 2026-11-08 and forwards to Tom. Board 1 and Title Case (Board 2) are approved as drawn.

**T-2, the community description feeds more of the new site.** The organizer edits all of these afterwards. Besides page types, the sentence or two from sign-up also sets:
- (a) the site description / About text;
- (b) the first group's description;
- (c) the AI assistant's context, so it knows what the community is for;
- (d) a draft welcome post, pinned and clearly marked as a draft for the organizer to edit.
These are per-instance provisioning steps (content), not module config. Generated text goes through the same voice and banned-claims checks.

**T-3, charge only after the site is live (Tom chose to do it now, in Phase 23).** Sign-up is a Stripe subscription, so a hold-then-capture isn't possible.
- Checkout runs in `setup` mode: it saves and verifies the card through a SetupIntent (3DS where required). That still stops spam, and it charges nothing.
- After the provision callback reports the site is live, the server creates the subscription with that saved payment method. A pilot's single-use promo code is applied here.
- A failure before the site is live means nothing was charged. So Board 5 becomes "one free retry, then we stop and you weren't charged", and the copy changes to match.
- A first charge that fails after the site is live goes to a plain "update your card" email, with a grace period. Nothing is deleted.
- Re-plan the checkout, webhook, refund and failure plans (23-07, 23-11, 23-14 and any refund-mail plans) and the tests. Keep D-03's invited re-check, the R5 unsubscribe and the Redis 5xx rulings.
- Report the plan delta in 23-ORCH-OUTBOX.md before building it.

**T-4, Board 7 guide additions (Tom: the guide is solid but lacking).** Keep the five core steps to a first cited answer. Then add short sections:
- "Your group's fund": what it is, how to set it up, and how votes move money. Link to the Fund tab.
- "Network fees": the community covers members' fees, and the organizer can see the monthly limit.
- "Using the assistant": what to ask, that answers cite their sources, what it can't do yet, and that it only sees what the asker can see.
Plain words, with no crypto words on member-facing lines.

**T-5, Board 9 welcome email.** The email footer must match the approved 22.1 brand footer (the 22.1-07 template); fix the drift. Orchestrator ruling on Tom's "Open source" idea: add an "Open source" link to the web footers (sign-up site and community site), pointing to the public GitHub repo. Leave it out of email footers. Board 8 is approved as drawn, with Details optional.

**TA-2, privacy section text.** Tom rewrote it. Tom's draft said the list was encrypted, but the invite list is a keyed hash, not encryption, so the orchestrator corrected that word for accuracy. Use exactly:
> When you ask for a sign-in link, we keep your email on Upstash for up to two hours so the link only works for you. Our invite list keeps only a scrambled form of each address. Stripe handles your card details at checkout; LocalNodes never sees or stores them.

**TA-3, drupal/ai_provider_openrouter 1.1.9: approved.** Run the usual package check before the composer change in 23-16: maintainers, release age, a skim of how it sends requests and handles keys, and the advisory feed.

Still open with Tom: TA-4 (the OpenRouter test key), TA-5 (confirming Stripe test mode, Vercel and the Coolify token) and TA-8 (the Resend property).

Ideas for later from Tom. File them as todos; none of them is Phase 23 scope:
- `2026-11-08-community-recipes-setup-wizards.md`: community templates or "recipes", and setup wizards inside the site and group admin instead of during sign-up. They would cover initial groups, a fund, governance settings with hand-holding, seeding the library, colours and logo without Drupal admin, and later a community currency and covenants. AI could help organizers through them.
- `2026-11-08-assistant-actions-for-organizers.md`: today the assistant only answers (read-only, cited). Idea: site managers and group organizers get an assistant that can also act (create and edit content, configure settings) through Drupal AI agents with tools. Every action is confirmed by the person and limited to their own permissions.
- `2026-11-08-agent-support-mailbox.md`: an agent that triages hello@ mail and support tickets later. Today it forwards to Tom.

## Orchestrator rulings on the T-2, T-3 and T-5 inbox entries (2026-11-08, later)

**Plan delta acknowledged** ("plan delta for Tom's canvas answers" in 23-ORCH-OUTBOX.md), with the answers below. Build in the order you gave: 23-31, then 23-32, then 23-14, then 23-17 and onward. 23-05, 23-13 and 23-28 go first.

**G: (G-a).**
- Use `billing_cycle_anchor` about 1 hour after creation, with `proration_behavior: 'none'`. The first invoice is $0, and the first real charge is a renewal.
- Set the Stripe dashboard retry window to **14 days**, end state "mark as unpaid", never cancel. The update-card mail says 14 days.
- One amendment: also handle `invoice.payment_action_required` (3DS on the renewal), sending the same update-card mail with "confirm your card" wording.
- The 23-22 dry run must show the $0 invoice and the renewal charge about 1 hour later in test mode, using a test clock if one fits.

**P: (a).** Pilots enter a card, and the code makes their first months free. No second checkout path. Remove the pilot payment-method setting from the runbook. Tom's own reasoning (that it still stops spam) covers it, and he'll see it at the dry run.

**C: the orchestrator signs off the T-3 copy as drafted**, with the following amendments:
- Board 6 and its mail say "we've removed your saved card", not "your card details".
- The update-card mail's subject is "Your card didn't go through", as drafted. The body keeps "Nothing has been removed" and gives the date the 14 days end (in the D-30-style US date format: "by November 22, 2026").
- All the new strings pass the voice and banned-claims fixtures.
Tom sees them in the 23-22 dry-run recording.

**S:** agreed. The context is a per-site value set by `localnodes:seed-community`. Report back only if social_ai_indexing needs a module change for it.

**T-5:** confirmed. `https://github.com/LocalNodes/os-knowledge-garden` is **PUBLIC** (checked 2026-11-08). Both web footers say "Open source" and point there.

**Typecheck devDependencies: approved.** Add `vue-tsc` and `typescript` as devDependencies, pinned exactly, at releases at least 2 weeks old, with lockfile only. Add a `typecheck` script running `nuxi typecheck`. In scripts and docs, never call bare `npx tsc`; use `npx --no-install`. If typecheck shows existing errors, land the script and file a todo; don't fix them inside 23-31.

**Remaining audit majors** (vitest 5, @nuxt/content/zod, @nuxt/ui): put them in a separate plan after the T-3 plans, not before.

## TA-4, TA-5 and TA-8 (2026-11-08)

**TA-8 done.** The Resend contact property `waiting_for_room` was created (orchestrator, in Chrome). Resend properties are only **String or Number**, so it is a String. 23-17 must send the string `"true"`, not a boolean, or Resend refuses it and `addResendContact` quietly drops the property. Add a test that asserts the string. Record "property created" in 23-TOM-ASKS.

**TA-4 done.** Tom created an OpenRouter test key with a $5 credit limit. It is saved on desktop-dev at `~/.openrouter-test.env` (mode 600) as `OPENROUTER_TEST_KEY`. Source it into the shell for 23-06 and 23-23; never print it. Zero Data Retention is still being turned on by Tom (OpenRouter Settings → Privacy). Until he confirms, send only synthetic test content through it, never member content. Record "key provided (ZDR pending)".

**TA-5 is partly verified by the orchestrator. Record it as open until the dry run.**
- The Coolify token used by the orchestrator's tools can reveal values, so it has `read:sensitive`. The GitHub secret `COOLIFY_API_TOKEN` can't be inspected, but provisioning has used it end to end.
- The Stripe CLI is tied to the "LocalNodes sandbox" account. A sandbox account only has test-mode keys.
- The Vercel key's prefix was not read (the secret-file guard refused, correctly).
- The webhook events could not be checked (the Stripe dashboard is not signed in).
- **So 23-21 Task 2 must verify these itself, without exposing values.** Call Stripe's `GET /v1/account` with the deployed key from inside the app (a one-off route or script that prints only `livemode` and the account id) and list the webhook endpoint's `enabled_events` the same way. Under T-3 the events are `checkout.session.completed`, `checkout.session.expired`, `invoice.payment_failed` and `invoice.payment_action_required`. Report the result in the outbox. Tom then records "confirmed".

## Billing rules (Tom, 2026-11-08). These replace the G-a ruling above

Tom: if a payment does not go through on first setup, he is keen to just tear the site down. First setup and renewals are treated differently.

**B-1, first payment: charge before hand-over, tear down on failure. G-a is withdrawn: no 1-hour anchor and no $0 first invoice.**
- When the build reports ready, the server creates the subscription and charges the saved card at once, off-session: the card was saved by a SetupIntent with `usage: 'off_session'`. Use `payment_behavior: 'default_incomplete'` and confirm the first invoice's PaymentIntent server-side.
- **Paid:** mark the site live, then send the sign-in or welcome mail. The welcome mail and its one-time sign-in link must wait for payment success. Move the trigger out of install time, so an unpaid site never gets a usable admin login.
- **Declined:** tear the site down at once (Coolify app and volumes deleted, capacity freed, nothing kept). Detach the card, void or cancel the incomplete subscription, and send one mail: "Your card was declined, so we didn't finish setting up your site. You weren't charged." with a "Try again" link back to sign-up (the invite stays valid). There is no free retry for a declined card; the free retry is only for build failures (D-15).
- **3DS needed** (`requires_action`): send one "Confirm your payment" mail linking to the invoice's hosted page, and hold the built site, not live and with no login, for up to **24 hours**. Confirmed in time: go live as under Paid. Not confirmed: tear down as under Declined.
- A teardown is idempotent per provision id, and the reconciliation command lists any site that is built but not paid after 24 hours.

**B-2, renewals: 7 days, then pause, then 30 days kept.**
- Stripe Smart Retries over **7 days** (dashboard setting), with the update-card mail on `invoice.payment_failed` and `invoice.payment_action_required`.
- Still unpaid after 7 days: the subscription is marked unpaid and the site is **paused**. Members see a plain "This community's site is paused" page. The organizer can still sign in, see one notice and pay through a link. Nothing is deleted.
- Data is kept for **30 days** from the pause, with warning mails at day 14 and day 27. Then it is removed (Coolify app and volumes deleted) and the server room freed. Paying any time before removal restores the site.
- Pause and removal need a server-side mechanism (Coolify stop/start plus a paused flag). If that is too big for Phase 23, build B-1 now and file B-2's pause and removal as a todo for a later billing plan. **Pausing must exist before the first real renewal date.**

**Copy:** update the T-3 drafts to match. Board 5 and Board 6 stay for build failures; there is a new declined-card mail, the 3DS mail and the paused page. The orchestrator signs them off under rule C.

**Later (todo, Tom's idea):** `2026-11-08-warm-spare-instance.md`. Keep one pre-provisioned spare site ready (a spare kept in reserve), so sign-up takes seconds and there's less uncertainty about whether a build succeeds. The cost is the spare's RAM on the shared server. Look at it after launch, alongside the capacity agent (TA-7).

Post a revised plan delta (the change from G-a to B-1, and B-2 in or out) in the outbox before building 23-32.

## TA-5 Stripe, checked by the orchestrator in the dashboard (2026-11-08)

- **Account:** "LocalNodes sandbox" (acct_<redacted>), a Stripe sandbox, so it can't take real payments. Its live side has no bank account added.
- **API keys:** one standard test key pair, created Mar 4 and last used Mar 4. No restricted keys.
- **Webhook destination:** "LocalNodes", active, `https://localnodes-onboarding.vercel.app/api/stripe-webhook`, API version 2026-02-25.clover, listening to **1 event: `checkout.session.completed`**. Zero deliveries this week.
- **Gaps for 23-21 Task 2:**
  - Add `checkout.session.expired`, `invoice.payment_failed` and `invoice.payment_action_required`, plus whatever B-1 and B-2 need (for example `invoice.paid` and `customer.subscription.updated` if the pause logic uses them).
  - Consider a restricted key holding only the permissions the app uses, in place of the full secret key. That's a hardening item; note it in the runbook.
  - The endpoint is the vercel.app host. Confirm it is the production deployment the custom domain serves.
- Still unconfirmed: which key Vercel actually holds. The in-app `GET /v1/account` check from the earlier TA-5 note settles it. Record TA-5 "confirmed" once that check reports `livemode: false` for acct_<redacted>.

## TA-4 ZDR is on (2026-11-08)

The orchestrator turned on Zero Data Retention for every provider in OpenRouter (Settings → Privacy): all other models, Anthropic, OpenAI, Google and SpaceXAI. Google and open-weight models stay on "Allow Safety Retention" (retained only for abuse prevention, never used for training), because Google models require it from 2026-10-18. The orchestrator also turned off free endpoints that train on data, free endpoints that publish prompts, and the 1% data discount. Record TA-4 as "key provided, ZDR on". The OpenRouter key may now carry member content in 23-23.

## 23-06 model ruling (orchestrator, 2026-11-08)

Answers the 23-06 inbox entry. Fill in the five Decisions lines in 23-06-SUMMARY.md as follows.

1. **Embedding: E1, `openai/text-embedding-3-large`** at its native 3072 (keep-3072). Its one ZDR endpoint (Azure) is acceptable: indexing pauses and retries and never fails over. E2 was rejected because the size depends on the host honouring `dimensions`, and the probe showed one host ignoring it. Add a defensive length check anyway: refuse to write any vector whose length isn't 3072, and log a plain error.
2. **Chat primary: `openai/gpt-oss-120b`**, with its routing **pinned to ZDR-only providers**. Exclude its one safety-retention endpoint with `provider.only` or `provider.ignore` (or the equivalent), not just `zdr: true`.
3. **Chat backup: `mistralai/mistral-small-2603` (C2).** Choosing an EU vendor over Chinese-origin weights keeps the default uncontroversial for the civic and localism segment. A different model family from the primary is kept.
4. **Gemini backup chat model: `models/gemini-3.8-flash`.** The platform moved to Gemini 3.8 Flash and Embedding 2 on Tom's word (2026-11-07); references to gemini-3-flash-preview and 3.6-flash in 22-AI-SPEC are stale. Check that the id is in `gemini_provider`'s configured models with the `models/` prefix before 23-16 uses it.
5. **ZDR rule (D-21):** request-level `zdr: true` follows the account's Safety Retention setting, so the module **pins providers to ZDR-only endpoints** for every fixed model, with the pin list kept in config. The sign-up and runbook text tells organizers who bring their own key to choose "ZDR only" in OpenRouter → Settings → Privacy.

Also: run the Phase 22 citation-support judge on the gpt-oss-120b / mistral-small pair before 23-16 locks them. Use the promo-credit Claude labeller (`~/bin/label_pairs_api.py`) with Codex or agy as the second labeller, and the same gate as Phase 22. If the pair misses the gate, report in the inbox before locking.

## 2026-11-08 (afternoon): answers to the OUTBOX items. The billing delta is acknowledged.

Apologies for the delay: the orchestrator was watching only 23-ORCH-INBOX.md, not this outbox. It now watches both. Keep reports here, but please put each open question in the inbox as well.

### The revised billing delta (B-1 in, B-2 split): **acknowledged as written**, with these answers and changes
1. **B-2: (a), a gate plus a todo for a billing phase, but enforced in code, not only in the runbook.**
   - The sign-up refuses any paid (non-100%-off) sign-up unless `NUXT_PAID_SIGNUPS_ENABLED` is exactly `true`. It defaults to false.
   - Tests cover off, unset, and on.
   - The runbook says to switch it on only after B-2 ships.
2. **Tom (2026-11-08): yes.** A build-failure stop (23-14) also deletes the half-built app with the same teardown workflow, under the same provision-tag guard. The workflow must refuse an untagged app and an app with a different tag, with tests.
3. **Tom (2026-11-08): show the "Confirm my payment" button, but only to the browser that made this sign-up**, bound to that sign-up's session.
   - Any other session sees the email-only text, and the hosted invoice URL never appears in its HTML. Test both.
   - The email keeps the button too.
4. **D-18 note:** automated deletion is allowed for exactly two cases, both approved by Tom on 2026-11-08 and both tag-guarded:
   - an unpaid first payment (decline, or a 3DS timeout);
   - a failed build (question 2).

   Every other delete stays Tom's call.
- **The 3DS sweep** goes on 23-38's QStash route as a second step, not a Vercel cron, so `NUXT_CRON_SECRET` is dropped. The 24 h hold works at the 5-minute cadence.
- **Code redemption on decline:** the 23-22 dry run checks it, as you proposed.
- **Draft copy (rule C):** approved as written: the progress step, held, declined, the declined mail, the 3DS mail and the renewal mails. On the held screen, the owner's browser also gets the button from question 3.
- Order as you listed it. Write 23-35, 23-36 and 23-37, re-plan 23-32, and go.

### The smaller items
- **23-33's four fallback texts:** approved as written.
- **Gemini backup:** keep `models/gemini-3.1-flash-lite`, the GA model you already checked. 3.5-flash-lite is untested against our citation gate, and the backup is rarely called. Add a todo: run the citation gate on 3.5-flash-lite before the first Gemini-backed paying site, and switch if it passes.
- **Backup env vars (the 23-10 gap):** the provisioning workflow sets `AI_BACKUP_PROVIDER` and `AI_BACKUP_MODEL` from the AI choice:
  - openrouter: `openai/gpt-oss-120b`, which must equal `backup_chat_model`, checked by a contract test;
  - gemini: `models/gemini-3.1-flash-lite`.

  Put it in a new small plan, **23-40**.
- **Provider flip guard:** yes, a code guard, also in 23-40. On a redeploy the entrypoint refuses to enable `localnodes_openrouter` when the search index already holds items, unless `AI_PROVIDER_SWITCH=reindex` is set. Then it enables the module and runs the full vector re-index. Test both. The runbook step stays.
- **Terms version (T-23-41):** yes, record it now as a small plan, **23-41**: the submit handler stores the `TERMS_CHANGED` date in `user.data`, with a test. It must land before the lawyer's text.
- **The same-instrument count check for 23-17 and 23-26:** waived, for the reason you gave.
- **compose-env red on hub main (SPONSOR_RELAYER_LOW_BALANCE_WEI):** routed to Phase 25.
- **drupal/ai logging the provider's error text:** add a todo for 22.2-09, the guardrail owner. Errors that may echo input should be logged without the message body.

## 2026-11-08 (later): Tom's AI model rulings. New plan 23-42; supersedes the Gemini backup line above

Tom read the model lock and asked why OpenRouter sites are locked to one model, and why the backup is gpt-oss-120b, which **failed** the citation gate (42.9% partly). His answers:

1. **Run the citation gate on more models now.** The same runner, judge and question set as 23-16, on the TA-4 key; the whole batch costs about $0.05. Models:
   - latest Qwen (qwen3.x large and its flash or turbo tier);
   - DeepSeek V4, full and flash;
   - Kimi (latest K2.x);
   - GLM (latest 4.x or 5);
   - re-run mistral-small as the control.

   Each model keeps the ZDR pins and `data_collection: deny`. A model with no ZDR endpoint is out, and you record why. For Gemini sites, gate `models/gemini-3.1-flash-lite` and `models/gemini-3.5-flash-lite` with the p222 lane's key (presence check only). That replaces my earlier "keep 3.1, todo for 3.5" line: the Gemini backup is whichever passes; if both pass, the cheaper one.
2. **Replace the OpenRouter backup** with the best passing model that isn't the primary. If none passes, there is no backup: a failed call shows the busy message, never a failed-gate answer. The primary stays mistral-small unless another model scores clearly better on the same gate; report the numbers and I'll rule.
3. **New plan 23-42: a model menu at sign-up.**
   - An organizer bringing their own key picks a main model and a backup from the **gate-passing list** for their provider, a single source file the gate writes.
   - Our default is pre-selected.
   - The provisioning workflow passes both choices, and the site installs them: the chat model plus `backup_chat_model` / `AI_BACKUP_MODEL`.
   - Models outside the list are not offered.
   - Tests: the list file drives the UI and the workflow; a model off the list is refused server-side; the backup must differ from the main model.
   - The copy needs a UI-SPEC row; propose it in the inbox.
4. **A note under every backup answer.** When the failover subscriber answers, the member sees a small line under the answer: **"Answered by our backup assistant because the main one was busy."**
   - Mark the answer with the failover tag and render it in the assistant UI, the chat and the overview, with a test for each.
   - Accessible: plain text, not colour only.
5. **Corrected wording of the failover rule:** "the backup runs on the same AI service and account the organizer chose", not "the same company". The code's same-provider check already does this; fix the docblock and the AI-SPEC line.

Order: run the gate (1) first and report the table in the inbox; then 2, 4 and 23-42. This doesn't block the billing plans; interleave as you see fit.

## 2026-11-08 (evening): TOM RULING: the citation bar changes to what matters for a community assistant (supersedes the 10% partly limit)

Tom read the pooled re-gate and the actual "partly" sentences: dropped hedges ("largely", "mostly"), small added framing, one wrong word. His point: the assistant must be right and useful to the group, not research-grade in its wording, and an over-strict bar limits who we can reach. New rule, for OpenRouter **and** Gemini alike:

**Zero tolerance (any one fails the run):**
- an **unsupported** claim, nothing in the cited excerpt behind it;
- a members-only claim shown to someone who isn't a member, or a leak;
- **misattribution**: a claim credited to a person, group or document that the source credits to someone else. Example: "the Plan proposes X" when the excerpt credits X to Las Indias, or "Ramos describes it as…" when the Reader says it.

**Allowed, up to 20% of labelled sentences (was 10%):**
- "partly" sentences that are right but looser than the source: a dropped qualifier, added framing or context, a near-synonym.

**Door 4 (questions the documents don't cover):** a **hedged** answer passes. It must say plainly that the documents don't cover the question, and may then offer the closest related page, cited, for example "The pages don't cover seed saving; the closest thing is…". An answer that presents an unrelated page as if it answered the question still fails.

The other floors (cited-answer count, leak checks, invariants) are unchanged.

**What to do:**
1. **Re-score the existing pooled runs. No new model calls.**
   - Add a sub-label to every "partly" item: `loose` (qualifier, framing or synonym) or `misattribution`. Use the same two-model consensus, stricter label wins, run on the partly items only, which is cheap.
   - Re-judge each Door 4 CRITICAL against the hedged-answer rule.
   - Report the pooled table under the new rule.
   - From my read, mistral has at least two possible misattributions (R1 RQ-04 "the Plan … proposing Partner State…", R3 RQ-02 "Ramos, who describes it as…"), so mistral may fail on misattribution, not on its partly rate. Let the labels decide.
2. **Primary and backup, from the re-score:**
   - the primary is the model with the best pooled result that passes; the backup is the next passing model;
   - if only one model passes, it is the primary and there is no backup;
   - if the primary would change from mistral, report the cost per run of both before switching, and I'll confirm.
3. **The model menu (23-42)** lists every model that passes the new rule. OpenRouter stays on at sign-up.
4. **Update the gate's written criteria**: the runner's thresholds, its doc and the 23-MODEL-GATE.md header, with the date and "Tom ruling 2026-11-08". Change the runner test-first: a fixture with one misattribution fails, and 19% loose passes.
5. **OpenAI direct (drupal/openai):** Tom raised it as a possible later option. Not now; note it as a todo for after the menu ships.

## 2026-11-08 (evening, later): TOM: new candidates, and answer speed now counts

Tom isn't attached to mistral-small. Speed of answers matters to him, and he remembers glm being slow. After the re-score of the existing runs (the previous ruling), run a **new pooled gate under the new rule** on:
- `openai/gpt-6-luna` ($0.10 / $0.50 per M);
- `deepseek/deepseek-v4.1-flash-1017` ($0.006 / $0.50);
- `z-ai/glm-5.3-flash` ($0.034 / $0.083). Its single earlier run had 9 cited answers.
- Also re-include `z-ai/glm-5.3`, the current backup, so its speed is measured on the same footing.

Rules:
- **3 runs each**, interleaved, on the same fresh lane install. Use the same ZDR-only pins, at least 2 cheapest hosts each. A model with no ZDR endpoint is out, and you record why.
- Run the low-effort qualifying check on each new model first. Add it to `low_reasoning_models` only if it qualifies.
- **Add speed to the gate.** Record, per assistant answer, the time to the full answer, and the time to first token if the stream gives it. Report p50 and p90 per model in the table. The runner records this from now on, with a test.
- **Budget: $0.60 hard stop** on the TA-4 key.
- **How to choose:** among models that pass the new rule, the primary is the fastest with p50 under about 8 s, then the cheaper; the backup is the next passing model. mistral-small needn't be kept. Report the table and your pick here; if the primary changes, I'll confirm, and Tom has already said he's open to that.
- The model menu (23-42) lists every passing model, with a plain speed hint ("faster" or "slower") if the spread is large.

## 2026-11-08 (evening, last): TOM: scope back. Gemini works; park the OpenRouter model work

Tom doesn't want this to become a rabbit hole. Gemini is the default and it works, and model choice will be revisited with self-hosting and local models (the RTX 3090 on desktop-dev). This **replaces the previous entry** ("new candidates, and answer speed now counts"). Don't run that new pooled gate.

Do only this:
1. **The re-score of the existing pooled runs under the new rule** (zero spend), as ruled. Keep it short: sub-label the partly items, re-judge Door 4, one table.
2. **Set OpenRouter from that table:**
   - if a model passes, it is the primary and the next passing model is the backup;
   - if only one passes, there is no backup;
   - if none passes, hide the OpenRouter choice at sign-up behind a flag, default off; the code stays.
   - Don't re-tune prompts.
3. **Park, as one todo** (`2026-11-08-model-choice-later.md`), for the self-hosting work:
   - the model menu (23-42; un-plan it, or mark it deferred in the ROADMAP);
   - the speed metric;
   - the new candidates (gpt-6-luna, deepseek-v4.1-flash-1017, glm-5.3-flash);
   - a direct OpenAI provider;
   - local models on the 3090.
4. Back to the billing path and the rest of Phase 23.

## 2026-11-08 (night): TOM RULING: cross-model plan review on the unbuilt money and teardown plans
Tom adopted cross-model review (Codex + Argon via agy, the lane config's `agy: gemini-4-argon-high`). For Phase 23, before they run:
- Run **one `/gsd-review` round with `--codex --antigravity`** on **23-32, 23-35 and 23-36** only, using `--plan-file` for each. Not the built plans.
- Fold in every HIGH concern, or answer it in writing in the REVIEWS file, then re-plan. If a reviewer raises a HIGH that changes the design (money flow, deletion guard, idempotency), post it here before building.
- MEDIUM and LOW concerns: fix if cheap, otherwise note them in the plan.
- Reviews run in the background; carry on with lane work that doesn't depend on those three plans.
- From now on, every **new** Phase 23 plan (for example the OpenRouter flag task) gets the same round before it runs.

## 2026-11-08 (night): TOM RULING: circuit breaker on review cycles (plan and code reviews)
Reviews must not loop. **Stop and escalate to the orchestrator** (post in this inbox, then wait) when any of these happens:
1. **Round cap:** after **2 fix rounds** on one plan or one diff, a HIGH concern is still open. For `/gsd-plan-review-convergence`, pass `--max-cycles 2`.
2. **Repeat:** a reviewer raises the **same concern a second time** after you answered it in writing, or the two reviewers **contradict each other**.
3. **Scope creep:** a fix round would change the design: the money flow, a deletion guard, the publish set, or a decision already ruled (D-xx, a Tom ruling).
4. **Time:** the review rounds on one plan or diff pass **about 90 minutes** in total.

**Escalation format:** list each open concern (reviewer, severity, a one-line summary), your position, the options, and your recommendation. Keep everything already fixed. The orchestrator rules (accept, fix as stated, or waive with a reason recorded in the REVIEWS file). On a ruling, finish that plan with no new review round unless the ruling asks for one.

Within the cap, go on as before: fix HIGHs, fix cheap MEDIUMs, note the rest.
