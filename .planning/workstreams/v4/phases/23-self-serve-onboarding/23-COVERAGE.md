# Phase 23: outside services we call

Every outside service Phase 23 talks to, and every piece of it we use or leave out on purpose. **INTEGRATE** means a plan builds or changes the call. **OPT-OUT** means we don't use that part, with a reason. Sources: `23-RESEARCH.md` (architecture and retry/refund sections), `23-CONTEXT.md` D-01 to D-27, plans 23-01 to 23-34, and `23-RULINGS-1108.md` (updated 2026-11-08 for T-2, T-3 and the billing rules).

## Stripe (Nuxt sign-up app)

| capability | decision | reason |
|---|---|---|
| Checkout Sessions create (setup mode, since T-3) | INTEGRATE | 23-07, 23-15, 23-17, 23-31: Uses the invited email, which the server sets. The server puts "invited" in the metadata. Promo code is checked first. The capacity check runs before a session is made. Since 2026-11-08 (T-3) the session only saves the card: setup mode, nothing charged (23-31). |
| Webhook signature check (`webhooks.constructEvent`) | INTEGRATE | 23-07: Already present. Tests use real signing. |
| `checkout.session.completed` | INTEGRATE | 23-07, 23-11, 23-31: The webhook checks the invite list again before it provisions. 23-31 stores the customer and the saved card, and answers 503 on a Redis error so Stripe retries. 23-33 starts the community-seed texts. |
| `checkout.session.expired` | INTEGRATE | 23-15: Releases the hold on a promo code. |
| Promotion codes / coupons (list, check) | INTEGRATE | 23-15, 23-31: One per-wave code that the organizer can leave out. Tom sets the price and perks (TA rows). The hold lasts through the build (23-31); the code is applied on the subscription (23-32, at ready; released or re-armed by 23-32 and 23-37). |
| Prices retrieve | INTEGRATE | 23-31: The form's price line, because a setup-mode checkout page shows no price. |
| SetupIntents retrieve, PaymentMethods detach | INTEGRATE | 23-14: A twice-failed build detaches the saved card. Billing use of the saved card: 23-32 (charge at ready); a declined first payment detaches it in 23-37. |
| Refunds, invoice payments list | OPT-OUT | Since T-3 (2026-11-08) nothing is charged before the build is done, so a twice-failed build stops instead of refunding (23-14). |
| Subscriptions create, first charge, renewals | INTEGRATE | 23-32: `subscriptions.create` (default_incomplete) and `invoices.pay` off-session at ready; renewal mails; B-2 gate `NUXT_PAID_SIGNUPS_ENABLED`. Declined and 3DS outcomes: 23-37. |
| Customer billing portal | OPT-OUT | Not needed for the pilot. Tom handles changes by hand until after launch. |
| Live mode keys | OPT-OUT | Phase 23 runs in test mode only (D-11). Switching to live is a launch-day runbook item for Tom. |
| Invoice/payment-failed dunning events | INTEGRATE | `invoice.payment_failed` and `invoice.payment_action_required` (TA-5 ruling, Tom's billing rule B-2); first-invoice events are no-ops and renewals send the card mails (23-32); `invoice.paid` activates a held sign-up (23-32). |

## Resend (email)

| capability | decision | reason |
|---|---|---|
| `POST /emails` from Nuxt (magic link, invite, stopped notice, "we're full") | INTEGRATE | 23-02, 23-14, 23-17, 23-19: Plain `fetch`, no SDK. Sends `Idempotency-Key` on the stopped mail. Every mail has reply-to hello@localnodes.xyz (T-1). Billing mails: renewal card mails in 23-32; declined and 3DS mails in 23-37. |
| Contacts: unsubscribe from the early-access segment | INTEGRATE | 23-19 (ruling R5): our own /unsubscribe with RFC 8058 one-click, because Resend's placeholder does not work for `POST /emails`. |
| SMTP transport from Drupal (organizer welcome, problem reports) | INTEGRATE | 23-04, 23-09, 23-05: Uses the existing `localnodes_platform` mailer set-up. The welcome mail uses the 22.1-07 template. |
| Audiences / contacts API | OPT-OUT | The early-access list stays in Upstash Redis (D-05). |
| Domains / webhooks (bounce events) | OPT-OUT | Too few emails at pilot size to need it. Add after launch if bounces show up. |

## Google Gemini (generativelanguage.googleapis.com)

| capability | decision | reason |
|---|---|---|
| generateContent for the topic-type suggestion at sign-up | INTEGRATE | 23-30: Uses the LocalNodes paid key (localnodes-ai-1104), rate-limited, with a fallback list. |
| generateContent for the community seed (T-2) | INTEGRATE | 23-33: Once per completed checkout, on the same key. Four texts, each checked by the runtime voice and banned-claims check, with fixed templates as the fallback. 23-34 applies them on the site. |
| Default-tier site chat and embeddings | INTEGRATE | 23-11, 23-18: Sends `gemini_key_tier: paid` with a cap per site. The precondition is Tom reopening Gemini billing (TA row). |
| Organizer's own Gemini key | INTEGRATE | 23-18: Sealed in Redis for a short time, then set as Coolify env. Never sent as a workflow input. |

## OpenRouter

| capability | decision | reason |
|---|---|---|
| `/api/v1/chat/completions` | INTEGRATE | 23-16, 23-10: Every request sets `provider.zdr` and `data_collection: deny`. Chat can fail over to another model. |
| `/api/v1/embeddings` | INTEGRATE | 23-16: Embeddings never fail over, so the vectors stay consistent. |
| `/api/v1/key` (check an organizer's key) | INTEGRATE | 23-18: Checks the key at sign-up. The key is never echoed back. |
| `/api/v1/models` | INTEGRATE | 23-16: Spike only: confirm which embedding models and ZDR are available. |
| Custom OpenAI-compatible base URL as a 4th sign-up choice | OPT-OUT | Env-only `OPENROUTER_BASE_URL` for now (orchestrator ruling 2026-11-06). A sign-up choice can come in a follow-up. |

## GitHub Actions

| capability | decision | reason |
|---|---|---|
| `workflow_dispatch` of `provision-instance.yml` | INTEGRATE | 23-11, 23-14: Sends `demo_module: none`, `gemini_key_tier`, `provision_id`. Sends no email, session id or key. A retry dispatches again. |
| Failure callback (`if: failure()` with a safe reason) | INTEGRATE | 23-03, 23-08: Every failing step sets a reason. Callback is checked with a per-provision token. |
| `repository_dispatch` / run-status polling | OPT-OUT | The callback is the only status channel. |

## Coolify API (`/api/v1/`)

| capability | decision | reason |
|---|---|---|
| Create application (with compose domains) | INTEGRATE | 23-03, 23-08: The provision id goes in the description, so a retry reuses the app. |
| Env vars PATCH (`is_shown_once` for keys) | INTEGRATE | 23-08, 23-18: Bring-your-own keys are set here, not passed as workflow inputs. |
| Deploy | INTEGRATE | 23-08: Unchanged flow. |
| Server resource metric (capacity check) | INTEGRATE | 23-17: A stale or missing metric counts as full. |
| Delete application | OPT-OUT | Never automatic. Every delete needs Tom (D-18). Test sites are listed in OPS-DIAGNOSIS.md. |

## Upstash Redis

| capability | decision | reason |
|---|---|---|
| Invites, locks (SETNX), attempt counters, sealed keys, promo holds, rate limits | INTEGRATE | 23-02, 23-14, 23-15, 23-18, 23-30: No login link is ever stored (D-13). |
