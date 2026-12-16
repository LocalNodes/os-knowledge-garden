---
phase: 23
plan: 23-43
review_mode: post-build code review on the diff (money-merge gate; a new round under the circuit breaker, per the orchestrator's (a) answer)
reviewed_at: 2026-11-09
scope:
  onboarding: "/home/dev/Code/localnodes/localnodes-onboarding lane/phase-23 bf746dd..a7da5d0 (41 files, +9507/-974)"
  fresh3: "main, the 10 23-43 commits that touch non-.planning paths (774dd1dc..e06c7853)"
reviewers:
  codex:
    role: gate (Tom ruling 2026-11-09: a Codex pass alone clears money merges while Argon is out)
    model: "gpt-6.1-sol (reasoning=high)"
    model_source: banner
    sandbox: "read-only (banner)"
    cli: "codex-cli 0.166.0, codex exec -s read-only --ephemeral -C <onboarding repo>"
    wall_time: 442 s
    tokens: 194737
    material: "read both repos itself (48 exec calls) from the same instructions"
    verdict: HOLD
  flash:
    role: extra pass (orchestrator addendum 2026-11-09); findings triaged like any other
    model: "gemini-3.8-flash-high (confirmed in agy's stream-json init event)"
    cli: "agy --model gemini-3.8-flash-high --mode plan --input-format stream-json --output-format stream-json --print-timeout 900s -p=''"
    wall_time: 220 s (the successful run)
    usage: "input_tokens 64059, output_tokens 28876, thinking_tokens 25473 (as agy reported them)"
    verdict: MERGE
---

# 23-43 post-build code review (Codex gate, Gemini Flash pass)

## Outcome

- **Codex (the gate): HOLD.** It found three HIGHs. Two are money or deletion design issues, and one is the H1 deadline that the round-2 ruling required but the build did not deliver for Stripe.
- **Flash: MERGE.** It found four LOWs and no HIGH. Its focus answer on H1 is contradicted by the code (see triage), so its "clean" verdict on fencing does not stand.
- **Consensus: HOLD.** I checked all three Codex HIGHs against the code at `a7da5d0`, and each one holds (details are under each finding). Under the circuit breaker this is fix round 1 of at most 2 for the diff.

## How each reviewer was run

### Codex

- Run: `codex exec -s read-only --ephemeral -C /home/dev/Code/localnodes/localnodes-onboarding -o <out> - < instructions.md`.
- No PATH wrapper was found on desktop-dev (`which codex` resolves to the nvm install), so `-s read-only` was passed explicitly. The banner confirms `sandbox: read-only`, `approval: never`, `model: gpt-6.1-sol`, `reasoning effort: high`.
- The instructions held the scope (both repos, the diff range, the 23-43 commits), the context files (23-43-PLAN.md, 23-43-SUMMARY.md, 23-REVIEWS.md round 1 at line 676 and round 2 at line 1171, the inbox rulings), the 12 focus items from the gate brief, and a fixed output format with a one-line verdict.
- Codex read the code itself and made no writes. It also opened the installed stripe-node `NodeHttpClient.js` to check H1.

### Flash: what it saw

- **Input:** one stream-json user message of 475,214 bytes. It held:
  - PART 0: the same instructions as Codex, with "read the repos" replaced by "review only the material below, cite new-file lines".
  - PART 1: every Deviations and Residuals section of 23-43-SUMMARY.md (48.6 KB).
  - PART 2: the last 60 lines of 23-ORCH-INBOX.md, which hold the rulings.
  - PART 3: `git diff bf746dd..a7da5d0 -- server shared` in the onboarding repo. Tests and `app/` were left out.
  - PART 4: `git show` of the 10 fresh3 23-43 commits, limited to non-`.planning` paths (92.7 KB). This covers the workflows, the entrypoint, OrganizerActivation, ActivationController, their tests and the a11y spec changes.
- It saw neither the PLAN nor 23-REVIEWS.md, and no onboarding tests.
- **Token count caveat:** agy reported 64,059 input tokens for about 475 KB of text, which is low for that size. Flash's findings do cite material from the start, middle and end of the input: `billing.ts`, `teardown.ts:199`, and `OrganizerActivation.php` from PART 4. Some truncation inside agy can't be ruled out from here.
- **Two earlier attempts produced nothing usable:**
  1. `agy -p "<instruction>" … < flash-input.txt`: agy attaches large stdin as a file reference rather than inline text. Flash tried a shell tool to read it, headless mode denied the tool, and the run ended with no output.
  2. The same command with `--mode plan`: Flash answered that no material had reached it.
- **What works:** small stdin (tested) is inlined, but a large one is not. The working form is `--input-format stream-json --output-format stream-json`, with one `{"event":"user","message":{"role":"user","content":"…"}}` line on stdin, and `-p=''` attached to the flag. No permissions were changed, and the skip-permissions flag was not used.

## Codex findings

| # | Sev | Class | File:line | Finding |
|---|-----|-------|-----------|---------|
| C1 | HIGH | design (money flow) | onboarding `server/utils/lifecycle.ts:983` (`refundPending`); `server/utils/refund.ts:439` | Pending refunds expire before cancellation can finish. `refunding` raises the record to 72 h, but `refundPending` has no `floor`, so polling never extends it. A refund that stays `pending` or `requires_action` past 72 h lets the record expire. `sweepRefunds` then drops the index member, and the subscription is never cancelled (cancellation runs only after refund success), so it can renew after the refund. |
| C2 | HIGH | local (Codex's tag); triaged here as design (deletion guard), since it breaks ruling (a) | onboarding `server/utils/retry-stop.ts:899` (last `keptLate()` before `intent(run,'dispatch',…)` at :903); `server/utils/lifecycle.ts:735` (`intent` row) | A late activation can win before dispatch and still be deleted. The final `keptLate()` read and the dispatch `intent` EVAL are two operations, and `intent` has no guard on `lateActivation`. In the gap, a stale activation runner records `lateActivation=true` (it can't take the occupied lease). The teardown holder then writes `dispatchAskedAt` and dispatches, and that mark blocks `keepLateActivation`. Teardown-check approves it. This breaks ruling (a): "a late activation that lands before the delete is dispatched cancels the teardown". |
| C3 | HIGH | local (H1, round-2 ruling item 1) | onboarding `server/utils/lifecycle.ts:114` (`stripeCall`); `server/utils/stripe.ts:11` | Stripe's deadline does not abort the transport. `stripeCall` calls `call(stripeOptions())` and drops the `AbortSignal` that `withDeadline` provides. The default Stripe client has no abort-capable HTTP client, and stripe-node's `timeout` is an inactivity timer (`NodeHttpClient.js:46`, body read `:90`). After 15 s the app stops waiting, but the request stays alive and can land after the lease is released. Intents and idempotency keys reduce the money impact, but the ruling's "one total deadline … covering connect and body; for Stripe, wrap the call in a promise race with abort" is half met: the race is there, the abort is not. |
| C4 | MEDIUM | local | onboarding `server/utils/refund.ts:375` | The refund runner drops a late activation success without recording it. When the last activation attempt succeeds but its fenced `complete` loses the lease, `result()` throws `LeaseLostError`, and `noteLateActivation` (as in `billing.ts:513`) is never called. A zero-charge site then misses the keep, and a non-zero one keeps the false setup-failure wording. |
| C5 | MEDIUM | design (idempotency) | onboarding `server/utils/lifecycle.ts:478`, `:1324` | One `lastOpId` slot doesn't make an immediate replay a no-op under concurrency. Callback A applies `installing` and loses the reply; callback B applies `creating_user`, which overwrites `lastOpId`. A's retry then re-applies `installing` (both are in BUILDING_STATES). |
| C6 | MEDIUM | local | onboarding `server/utils/stripe-webhook.ts:114` | A checkout redelivery can still shorten a raised TTL. PTTL and EXPIRE are separate commands, so a concurrent raise to 72 h can be undone by `EXPIRE 48h`. |
| C7 | MEDIUM | design (money flow) | onboarding `server/utils/refund.ts:330`; `server/utils/lifecycle.ts:1077` | A kept site can be `complete` with its subscription cancelled, its card detached and its invite reopened. Flags record what ran but nothing restores it, and the existing test exercises this. This is the executor's own residual. Codex rates it MEDIUM because a zero first invoice does not mean renewals are free. |
| C8 | MEDIUM | local | fresh3 `html/modules/custom/localnodes_platform/src/OrganizerActivation.php:198` | The welcome-mail lease is renewed to 180 s right before the send, but nothing bounds the SMTP send below that. A slow send, or a crash after delivery but before the `organizer_mail_sent` write, can send a second welcome mail. This is a documented residual of Task 5. |

### Codex focus answers, condensed

- **1. Money moving twice:** no direct double charge or double refund. Stable keys and adopt-before-create hold. The exception is C1: a subscription can renew after its refund.
- **2. Paid site torn down; refunded sign-up charged or completed:** ordinary paid records are excluded from teardown, and charge and complete rows exclude refund and delete states. The exceptions are C2 (zero-charge keep) and C1 (renewal).
- **3. Fencing, pauses and clocks:** the lease is checked inside the result transitions, renew and release compare tokens, `performance.now()` is used, and margin checks are in place. Activation and probe deadlines carry a real signal. The gaps are C3 (Stripe) and C5 (op id).
- **4. Lua and JS twins:** Codex compared all six lifecycle scripts with their twins statement by statement and found no material drift. There is no bare ZREM on a `sweep:*` index.
- **5. D2:** the refund is exactly `amount_paid`. Status, amount, currency and payment intent are all checked before proof, and P2 needs that proof. Problems go to review without mail or teardown. The gap is C1.
- **6. D3:** subscription, refund and pay calls carry keys, and attempts never auto-advance. Adoption paginates, `multiple_subscriptions` stops billing, `stripe_unclear` triggers at 3 tries, and `billingTries` caps at 10. `paid_in_review` is recorded with event, invoice, amount and time. Checkout Session create is unkeyed, but it is setup-only and no double-charge path was found.
- **7. keepLateActivation:** `refundZero` is set only from a zero-amount invoice. A non-zero refund can't take the keep path, and dispatch marks block a keep after dispatch. The gaps are C2 and the mail race (recorded as sent or maybe, not prevented).
- **8. Auth:** scoped HMAC bearers are checked before Redis with `timingSafeEqual`, and Drupal checks with `hash_equals` before parsing. Workflow destinations are pinned, and activation disables redirects. Tokens are reusable, so replay safety rests on the state guards.
- **9. Secrets in logs:** no new token, key or email logging. The provision workflow still prints raw Coolify error bodies at `provision-instance.yml:335` and `:715`. These are not new in 23-43, but they can't be certified secret-free statically.
- **10. Workflows:** the origin is a literal that inputs can't steer, and every curl is bounded. The second teardown-check sits immediately before the DELETE and fails closed on a transport error, non-200, bad JSON or `teardown != true`.
- **11. Import cycle:** safe. No top-level use of a partly initialized export. Codex did not run a Nitro build.
- **12. Residuals:** the bare removals are gone. The op-id slot, the partly undone kept site and the SMTP window remain (C5, C7, C8), and the post-dispatch Stopped wording remains as acknowledged.

**Codex verdict: `VERDICT: HOLD`.** "Pending-refund expiry, the pre-dispatch late-activation race, and the missing Stripe transport abort leave open HIGH findings."

## Flash findings

| # | Sev | Class | File:line | Finding | Triage |
|---|-----|-------|-----------|---------|--------|
| F1 | LOW | local | onboarding `server/utils/billing.ts:62`, `server/utils/refund.ts:1` | The billing.ts and refund.ts import cycle is safe today but fragile. Flash suggests moving `activateSite` and `activationWindowPassed` to a leaf module. | Agrees with Codex (safe). Optional hygiene. |
| F2 | LOW | design (money flow) | onboarding `server/utils/lifecycle.ts:169`, `server/utils/billing.ts:474` | A kept zero-charge site keeps partly undone steps, such as a cancelled subscription. Flash suggests the 23-21 runbook spell out how to restore it. | Same issue as C7. Codex rates it MEDIUM, and the MEDIUM stands. |
| F3 | LOW | local | fresh3 `html/modules/custom/localnodes_platform/src/OrganizerActivation.php:120` | Crash window between the SMTP send and the `organizer_mail_sent` write. | Same issue as C8. Codex rates it MEDIUM, and the MEDIUM stands. |
| F4 | LOW | local | onboarding `server/utils/teardown.ts:199` (`sendHeldMail`) | A plain `hset` of `heldMailSent` can recreate an expired `provision:{sid}` hash with no TTL. | Checked: the line exists. It is diff context (pre-existing), not new in 23-43. Real but LOW. Only Flash found it. |

### Flash focus answers, triaged

- **Flash 3 is wrong on H1.** It says every outbound call, Stripe included, enforces a total deadline through an AbortController signal that covers connect and body. At `a7da5d0`, `stripeCall` (`lifecycle.ts:114`) never passes the signal to the Stripe call. Codex's C3 stands.
- **Flash 5 and 6** agree with Codex on D2 and D3. Flash didn't consider a refund that stays pending past the TTL (C1).
- **Flash 7** describes the two race directions and their guards, but misses the gap between the final `keptLate()` read and the `intent` EVAL (C2).
- **Flash 12** calls the one-slot `lastOpId` "sufficient because operations run sequentially under monotonic lease locks". Progress callbacks don't hold the lifecycle lease, so Codex's interleaving (C5) stands.
- **Flash 9** says the logs are clean. It saw only the 23-43 diff, not the pre-existing `provision-instance.yml:335`/`:715` lines Codex flagged.
- **Flash 4, 8, 10 and 11** agree with Codex.

**Flash verdict: `VERDICT: MERGE`.** It found no HIGH, but its MERGE rests on the incorrect H1 answer and on missing C1 and C2.

## Consensus list

| Item | Codex | Flash | Consensus | Class |
|------|-------|-------|-----------|-------|
| C1 pending refund outlives the record TTL; subscription can renew after refund | HIGH | not found | **HIGH: fix before merge.** Checked: `refundPending` has no `floor` (`lifecycle.ts:983`). | design (money flow) |
| C2 late activation in the gap between the final `keptLate()` and the dispatch intent is deleted anyway | HIGH | not found (says the guards hold) | **HIGH: fix before merge.** Checked: `intent` has no `lateActivation` guard (`lifecycle.ts:735`), and `retry-stop.ts:899`/`:903` are two separate steps. | design (deletion guard) |
| C3 Stripe total deadline doesn't abort the transport | HIGH | contradicted (wrongly says it does) | **HIGH: fix before merge** (round-2 ruling item 1). Checked: `stripeCall` drops the signal (`lifecycle.ts:114`). | local |
| C4 refund runner loses a late activation success | MEDIUM | not found | MEDIUM | local |
| C5 one-slot `lastOpId` under interleaved callbacks | MEDIUM | judged sufficient | MEDIUM (Codex's scenario holds) | design (idempotency) |
| C6 checkout redelivery TTL non-atomic | MEDIUM | not found | MEDIUM | local |
| C7 / F2 kept free site partly undone | MEDIUM | LOW | MEDIUM: 23-21 runbook, or defer cleanup until the keep is decided | design (money flow) |
| C8 / F3 Drupal welcome-mail SMTP window | MEDIUM | LOW | MEDIUM (documented residual; no money at stake) | local |
| F1 billing/refund import cycle | safe | LOW | LOW: optional | local |
| F4 `sendHeldMail` plain hset | not raised | LOW | LOW (pre-existing) | local |
| `provision-instance.yml:335`/`:715` raw Coolify error bodies in logs | note (focus 9) | not seen | LOW (pre-existing; check what those bodies can carry) | local |

**Gate verdict: HOLD.** Codex is the gate, and three HIGHs are open and confirmed in the code. The fix round should:

- **C1:** give `refundPending` (and any other row that stays in `refunding`) a TTL floor. Keep the record until the refund resolves, and test the case past 72 h.
- **C2:** make keep versus dispatch one decision. A dispatch-intent row should refuse while `lateActivation` is true on a `refundZero` record, and the holder then keeps the site. Test activation landing between the final read and the intent EVAL.
- **C3:** pass the signal into the Stripe call through an abort-capable HTTP client, or `Stripe.createFetchHttpClient()` with a signal, if the installed stripe-node supports per-request abort. Test a slow connect and a trickling body against the real transport, not a mocked promise.

The MEDIUMs can go into the same round where cheap (C4, C6), or be deferred with a note to 23-21 (C5, C7, C8). This is fix round 1 of at most 2 under the circuit breaker.

## Fixes (round 1)

Fix round 1 of 2 under the circuit breaker (2026-11-09). Each fix is test-first: a RED commit, then a GREEN commit. Details, counts and mutation proofs are in `23-43-SUMMARY.md`, "Code review fix round 1".

**Range for the round-2 re-review:** onboarding `a7da5d0..0a811dd`; fresh3 `633c104f`, `96252708`, `2642ab8d`.

| Item | Sev | RED | GREEN | Fix |
|------|-----|-----|-------|-----|
| C1 | HIGH | `62cba5f` | `14d6274` | Every refund row raises the three keys to 72 h, and each poll of a pending refund raises them again. The cancel runs at the refund start, before the refund. A refund still pending 7 days after it started gets `refund_problem:{sid}:pending`, once, and stays polled. |
| C2 | HIGH | `b027bba` | `094db8d` | A new guard op, `notboth`. The dispatch intent refuses while `lateActivation` and `refundZero` are both true, in the same EVAL that would write `dispatchAskedAt`. `runStop` then keeps the site. |
| C3 | HIGH | `5e25bc3` | `09d4b31` | stripe-node 20.4.0 has no request signal, so the fix uses `Stripe.createFetchHttpClient` with `deadlineFetch`. That fetch joins the deadline signal, which `stripeCall` passes through AsyncLocalStorage. A local-server test shows the transport aborts on a slow connect and on a trickling body. |
| C4 | MEDIUM | `c83b4d3` | `9f476eb` | The refund runner calls `noteLateActivation` when its last try's `complete` is dropped. |
| C5 | MEDIUM | `cbcacbd`, `0a811dd` | `fce4e45` | A per-callback key, `cbSeen:{attempt}:{status}`, is guarded and written inside `progress`, `ready` and `readyAfterProvisional`. |
| C6 | MEDIUM | `e48e930` | `ff1b07a` | `RECORD_SETUP_SCRIPT` (Lua): the HSET and a raise-only lifetime in one step, and a missing record is never made again. I chose Lua over `EXPIRE GT`, because GT cannot stop the HSET from recreating an expired record. |
| C7 | MEDIUM | | | Deferred to 23-21: the restore step for a kept free site's subscription (note in `23-21-PLAN.md`). |
| C8 | MEDIUM | | | Deferred to 23-21: the SMTP residual (note in `23-21-PLAN.md`). |
| `provision-instance.yml:335`/`:715` | LOW | `633c104f`, `96252708` | `2642ab8d` | The Coolify reply goes to a temp file and is parsed there, never printed. The log names the HTTP status and a fixed reason. |

**End counts:**
- vitest: 2421 passed, 131 skipped (baseline 2391 / 108).
- Lua parity: 131 of 131 (baseline 108).
- typecheck: 12 lines, none new. C6 resolved two (`stripe-webhook.post.ts(29,48)`).
- build and `check:claims`: PASS.
- `provision-workflow.test.sh`: 252 passed, 0 failed (baseline 249).

**Mutants:** 34 of 34 caught. Every C1 to C6 code mutant and Lua mutant is in that count, all from the runner's printed lines. One C1 anchor miss was caught on its rerun. The workflow fix was checked separately, by running the new checks against the unfixed workflow and by one extra mutant.

## Round 2 (fix diff)

Review round 2 of 2 for this diff under the circuit breaker (2026-11-09). This is the last round.

**Scope**
- Onboarding `lane/phase-23` `a7da5d0..0a811dd` (13 commits).
- fresh3 main, code commits `954e059b`, `bea6ebb2` and `3e14538b`; docs commits `57d6fe18` and `530a15c4`.
  - The hand-off named `633c104f`, `96252708`, `2642ab8d`, `27c71e2b` and `0a5dbb4d`. Those SHAs are no longer reachable from any branch: they were rewritten when the lane was merged into main.
  - `git diff 2642ab8d 3e14538b -- .github scripts` is empty, so the reviewed content is identical.
- The executor's "Fixes (round 1)" table above, and "Code review fix round 1" in `23-43-SUMMARY.md`.

**How the reviewers ran**

| Reviewer | Model | Run | Wall time | Material | Verdict |
|----------|-------|-----|-----------|----------|---------|
| Codex (gate) | gpt-6.1-sol, reasoning high | `codex exec -s read-only --ephemeral -C <onboarding>`. The banner shows `sandbox: read-only`, `approval: never`. 116,344 tokens. | 188 s | Read both repos itself, from instructions listing the round-1 items, the fix claims and the four risk areas named in the hand-off: C1's reorder, `notboth`, the ALS `deadlineFetch` coverage, and `cbSeen` with the refused re-run. | **HOLD** |
| Flash (extra) | gemini-3.8-flash-high (init event) | agy stream-json stdin, `--mode plan`. One turn, 0 tool calls. input_tokens 49,412. | 236 s | 131 KB, detailed below the table. | MERGE |

What Flash got:
- the same instructions as Codex;
- this file's round-1 findings and fix table, and the executor's fix-round notes;
- the onboarding `server/`+`shared/` fix diff (tests left out);
- the three fresh3 commits;
- **the C3 and C1 code in full**: `stripe-deadline.ts`, `stripe.ts`, `refund.ts`, plus `lifecycle.ts` excerpts at 60-140, 320-400, 700-800, 1020-1070 and 1130-1160;
- a grep of every Stripe call site in `server/`.

Flash's first line echoed the end-marker word from the last line of the input, so the whole input reached it.

**Flash run notes and a round-1 caveat**
- A first round-2 Flash attempt sent 281 KB, with full `lifecycle.ts` and the test diff. agy did not inline it. Flash spent 18 tool calls reading agy's own transcript file and the scratch input with `read_file` and `grep`/`sed`, then returned an empty reply. That attempt is discarded.
- Inline delivery works at about 131 KB and fails at 281 KB.
- **Round 1's Flash pass** sent 475 KB and reported only 64,059 input tokens. Its tool steps weren't checked before the stream was deleted, so it probably read part of its material through tools rather than inline. Round 1's Flash results should be weighed with that in mind. Codex, the gate, is not affected.

### Round-1 items

| Item | Codex | Flash | Consensus | Evidence (onboarding unless marked) |
|------|-------|-------|-----------|-------------------------------------|
| C1 HIGH, pending refund outlives the record | **PARTLY** | FIXED | **PARTLY**: see R2-1 | Pending polls and every refund row now carry a floor (`lifecycle.ts:1035`, `:1049`). The cancel runs before the refund (`refund.ts:337`). The 7-day flag is raised once and polling continues. The failed-cancel path is still open. |
| C2 HIGH, late activation before the dispatch intent | FIXED | FIXED | **FIXED** | `notboth` on the dispatch `intent` (`lifecycle.ts:781`). Lua and JS twins agree (`:335`/`:352` vs `:374`/`:391`). `retry-stop.ts:908` keeps the site on refusal. One side effect: R2-2. |
| C3 HIGH, Stripe deadline doesn't abort the transport | FIXED | FIXED | **FIXED** | `stripeCall` puts the signal in ALS (`lifecycle.ts:130`), `deadlineFetch` joins it with `AbortSignal.any` (`stripe-deadline.ts:28`), and `useStripe` uses the fetch client (`stripe.ts:14`). See the C3 detail below. |
| C4 MEDIUM, refund runner loses a late 200 | FIXED | FIXED | **FIXED** | `refund.ts:397` |
| C5 MEDIUM, one-slot `lastOpId` | FIXED | FIXED | **FIXED** | `cbSeen:{attempt}:{status}` is a hash field on the record (`lifecycle.ts:710`, `:719`, `:730`). It expires with the record and cannot recreate it (`:507`). |
| C6 MEDIUM, checkout TTL non-atomic | FIXED | FIXED | **FIXED** | `stripe-webhook.ts:109`; `RECORD_SETUP_SCRIPT` and its twin at `lifecycle.ts:1875` |
| LOW, raw Coolify bodies in logs | FIXED | FIXED | **FIXED** | fresh3 `provision-instance.yml:329`, `:713` |
| C7, C8 | deferred | deferred | Deferred to 23-21; not re-rated | |

**C3 detail (Codex):**
- Every lease-held Stripe call in the billing, refund, stop and held-expiry paths goes through `lease.stripe`, then `stripeCall`.
- ALS context survives stripe-node's promise chain, and `maxNetworkRetries` stays 0.
- The signal also covers the body read after the headers.
- Deadline, connection and abort errors are all classed as outcome-unknown and reconciled through the intent (`billing.ts:568`).
- Checkout, price and promo reads run outside the deadline unchanged, and `constructEvent` makes no HTTP call.
- One limit: the fetch client's own timeout is cleared once headers arrive (`FetchHttpClient.js:78`). So a body read outside `stripeCall` has no total bound, which matches the old behaviour.

**C5 refused re-run (Codex and Flash agree):**
- `ready` writes `sweep:billing` in the same step, so a crash before `billing.start` is recovered by the sweep or a nudge (`provision-handlers.ts:332`).
- A skipped `removeInflight` is bounded by the 45-minute capacity expiry.

### New findings (introduced by the fixes)

| # | Sev | Class | File:line | Introduced by | Finding | Codex | Flash |
|---|-----|-------|-----------|---------------|---------|-------|-------|
| R2-1 | **HIGH** | design (money flow) | onboarding `server/utils/refund.ts:343` (`continueRefund`), and `refund.ts:311-319` (`stopSubscription`), `lifecycle.ts:778-798` (`intent`, no floor), `refund.ts:464-477` | C1's cancel-before-refund order, `14d6274` | See below the table. | HIGH | not raised |
| R2-2 | MEDIUM | design (deletion guard) | onboarding `server/utils/lifecycle.ts:781`, `server/utils/retry-stop.ts:908` | C2's unconditional `notboth`, `094db8d` | See below the table. | MEDIUM | partly noticed (Flash residual 3) |

**R2-1: a cancel that keeps failing blocks the refund until the record expires.** I checked this at `0a811dd`.
- If `subscriptions.cancel` throws and the follow-up `retrieve` shows the subscription still active (or also throws), `stopSubscription` rethrows, and `continueRefund` never reaches `stopRefund`.
- On later runs, only the `intent` and `clearIntent` rows write. Neither has a TTL floor, so the new refund-row floors never run on this path.
- After 72 h the record expires and `sweepRefunds` drops it. The customer has no site and no refund, and the subscription is still active and can renew.
- The executor's claim that the cancel is always done by then is false for this path.
- **Mitigation:** the `refunding` entry writes `refund_started:{sid}` to `reconcile:flags` (`lifecycle.ts:1003`), so a trace survives. But nothing recovers automatically, and the record holding the subscription id is gone.
- **Fix:** raise the record's lifetime on every refund-runner pass, failed cancel attempts included. Escalate an unresolved cancel to a person after a bounded interval. Or don't let a cancel failure block the refund: refund first when the cancel errors, and keep retrying the cancel with the record kept alive.

**R2-2: after a dispatch intent, `notboth` can strand the stop.**
- Sequence: the first dispatch intent applies and sets `dispatchAskedAt`. The GitHub dispatch then errors, so `stopApp` stays unset. A stale activation then records `lateActivation=true`.
- From then on, `keepLateActivation` refuses because of `dispatchAskedAt` (`lifecycle.ts:1143`), and dispatch refuses because of `notboth`. `runStop` ends unfinished on every sweep.
- No money moves, but the zero-charge site is neither kept nor deleted, while the Stopped mail and earlier cleanup may already have run.
- **Fix:** let `notboth` apply only to the first dispatch decision. A retry of an already-recorded `dispatchAskedAt` should be allowed through.

### Flash triage
- **Flash's C1 "FIXED" and its residual 1** rest on "the subscription was already cancelled on entering `refunding`". The code doesn't guarantee that: the cancel can fail, and the refund then never starts. R2-1 stands.
- **Flash residual 3** ("deletion is withheld … flagged for human operator intervention") describes R2-2's stuck state but treats it as fine. Codex shows it is reachable (a dispatch error after the intent) and that it never resolves. It stays MEDIUM.
- **Flash's other item checks** (C2-C6, the LOW, `notboth` parity, ALS coverage, `cbSeen`) agree with Codex.

### Residuals (round 2)
- **A kept zero-charge site is now more often missing its subscription,** because the cancel runs first. This is C7, deferred to 23-21. Non-zero late activations still can't take the keep path. No new double-money mutation was found by either reviewer.
- **C8:** no money or deletion risk (both reviewers).
- **The refunded-but-record-lost case** (refund created, then a Stripe outage past 72 h on polls) is covered by the per-poll floor only while polls succeed. Codex counts it under R2-1's residual money risk.

### Round 2 consensus and verdict

**Codex verdict: `VERDICT: HOLD`.** "The cancellation-error path can still expire recovery state while retaining both the customer's payment and a renewable subscription."

**Gate: HOLD.**
- Round 2 is the last round for this diff, so the circuit breaker is exhausted.
- R2-1, a design HIGH on the money flow introduced by C1's fix, goes to the orchestrator, along with R2-2 (MEDIUM).
- C2-C6 and the LOW are fixed.
- Flash's MERGE is triaged as above.

## Round 2 confirming pass

The one confirming pass the orchestrator approved (escalation answer (a), 2026-11-09), run on 2026-11-11. It is pass/fail on R2-1 and R2-2 over the fix diff only.

**Scope:** onboarding `lane/phase-23`, `git diff 0a811dd 30b4b9c` (d1ca439 RED, 30b4b9c GREEN; 6 files, +245/-19).

**How Codex ran**
- `timeout 1200 codex exec -s read-only --ephemeral -C <onboarding> -o <out> - < prompt.md`. Stdin was the prompt file, so it closed at end of file.
- Banner: `codex-cli 0.166.0`, `model: gpt-6.1-sol`, `reasoning effort: high`, `sandbox: read-only`, `approval: never`.
- Wall time 135 s, 79,738 tokens, exit 0. The onboarding tree is still clean at 30b4b9c.
- The prompt held the two findings as written in round 2, the orchestrator's approved fix wording verbatim, and three disclosures for Codex to judge rather than accept: the surviving R2-1-M2 mutation, the "refund problem leaves `sweep:refund`" residual, and the 72 h Stripe-outage residual. It was told not to install or run anything and to raise something new only if this diff introduced it.

**Result**

| Item | Codex | Evidence (onboarding at 30b4b9c) |
|------|-------|----------------------------------|
| R2-1 HIGH | **FAIL** | The main path is right: the TTL is raised before any Stripe call (`refund.ts:343`, `:449`), a failed cancel no longer blocks the refund, `refunded` needs both (`lifecycle.ts:1121`), and the tests are real (`refund.test.ts:1057`, `:1080`, `:1097`). No double refund or wrong amount was found. It fails on one combination the fix made reachable; see below. |
| R2-2 MEDIUM | **PASS** | The retry requires an existing `dispatchAskedAt` inside the same script as the write (`lifecycle.ts:788`), so a caller passing `retry: true` cannot get past a missing mark. `runStop` derives `retry` from that mark (`retry-stop.ts:910`). The test runs the real stuck sequence and asserts the delete plus `late_activation` (`refund.test.ts:1137`). The Lua and JS twins agree for every changed row. |
| Disclosure 1 (R2-1-M2 survived) | **real path, covered by the code, not by a test** | `refundAndTearDown` can resume an existing `refunding` record without writing a fresh `refunding` row (`refund.ts:403`). With the cancel done and the pending-refund poll throwing, only the `continueRefund` tick renews the TTL on that entry. The code is correct today; a test for that entry path is missing. |
| Disclosure 2 (refund problem with the cancel not done) | **re-opens R2-1** | See below. |
| Disclosure 3 (72 h with no successful write) | acceptable residual | A Stripe-only failure cannot defeat the TTL write that runs before the call. More than 72 h with no runner pass or no Redis write is an operations residual. |
| New findings from this diff | none beyond the R2-1 failure | |

**Why R2-1 fails: the cancel is not retried once the refund becomes a problem.** I checked this at 30b4b9c, and it holds.
- Before this fix the cancel had to succeed before the refund ran, so "refund problem, cancel not done" could not happen. Letting the refund go ahead after a failed cancel makes it reachable.
- `refundProblem` removes the sign-up from `sweep:refund` (`lifecycle.ts:1098`, `zrem: [['refund']]`), and `sweepRefunds` clears any member with `refundProblem` set.
- Even a direct `resumeRefund` returns at `refund.ts:346` (`if (str(state.refundProblem)) return 'problem'`) before it reaches the cancel.
- So no pass retries the cancel and no pass renews the record. It expires 72 h after its last write, with the subscription still live and able to renew. What remains is the flags `refund_problem:{sid}` and `refund_problem:{sid}:cancel`.
- The ruling said "keep retrying the cancel". An immediate flag is not that.
- **Codex's fix:** keep cancel-only retries and the TTL renewal going after the refund has gone to a person.

**Codex verdict: `VERDICT: HOLD`.** "Retain automatic cancellation retries and record lifetime after `refundProblem`; R2-2 is resolved."

**Flash (extra pass, not the gate): MERGE.**
- Run: `agy --model gemini-3.8-flash-high --mode plan`, stream-json stdin, one turn, no tool calls. 170 s, input_tokens 23,849. The model is confirmed in the init event.
- Material, 54 KB inline: the same prompt, the fix diff, and `refund.ts` in full at 30b4b9c.
- R2-1 PASS, R2-2 PASS, no new findings.
- **Triage:** Flash read disclosure 2 as an acceptable residual, because "any `refundProblem` halts automated sweeps and routes the record to a person". That is the D2 rule for the refund. It does not answer the cancel: the ruling said to keep retrying it, and Flash does not dispute that the retries stop and the record expires. Codex's finding stands. On disclosure 1 Flash said "test gap only" and did not look at the `refundAndTearDown` resume entry that Codex names.

**Gate: HOLD.** R2-2 is closed. R2-1 is closed except for the one combination above. The circuit breaker is spent, so nothing was changed in the code; the case goes to the orchestrator in `23-ORCH-INBOX.md` (2026-11-11). 23-43 is not ticked and its SUMMARY frontmatter is not written.

## Round 3 confirming pass (the R3-1 fix and the rule table)

The orchestrator answered the escalation above with (a) plus a rule table (2026-11-11), and named this the last round. Run on 2026-11-11.

**Scope:** onboarding `lane/phase-23`, `git diff 30b4b9c 492bcd3` (9d08ca4 RED, 492bcd3 GREEN; 6 files, +454/-19). The fix notes are in `23-43-SUMMARY.md`, "Code review fix round 3".

**How Codex ran**
- `timeout 1200 codex exec -s read-only --ephemeral -C <onboarding> -o <out> - < prompt.md`, stdin closed at end of file.
- Banner: `model: gpt-6.1-sol`, `reasoning effort: high`, `sandbox: read-only`, `approval: never`. Wall time 167 s, 97,847 tokens, exit 0. The onboarding tree is clean at 492bcd3.
- The prompt quoted the rule ("A sign-up never leaves every sweep while its Stripe subscription can still renew."), asked "does any state break this rule?", and gave the orchestrator's verdict policy: HOLD only for a way to lose a customer's money or charge twice; anything else is a todo.
- It disclosed five points for Codex to judge: the two kinds of state the table puts outside the rule (`complete`, and D3's rejected or review), how "cancel recorded done" is read, that a refund problem keeps its old sweep score, the at-once cancel flag, and the table's coverage guard.
- Flash was not run. The gate had already said HOLD, and a Flash MERGE could not change that.

**Result**

| Item | Codex | Evidence (onboarding at 492bcd3) |
|------|-------|----------------------------------|
| R3-1, for one sign-up | **correct** | The TTL is raised before any Stripe call. The problem pass calls only the cancel and, on an error, one subscription read; never a refund call, a mail or the teardown (`refund.ts:375`). Leaving the sweep needs `refundCancelled`, and the Lua and JS twins read the same guarded row (`lifecycle.ts:1108`). The runner tests are real. No double refund or wrong amount. |
| Does any state break the rule | **yes, one: R3-2** | See below. |
| Disclosure 1 (`complete`, D3 outside the rule) | acceptable | `complete` delivers the product. D3 stops automatic charging and a payment that arrives is flagged (`billing.ts:1181`). No unflagged money path there. |
| Disclosure 2 (`stopInvoice` counts as the cancel done) | acceptable | It is written only after the void and the cancel finish (`retry-stop.ts:745`). |
| Disclosure 3 (a refund problem keeps its sweep score) | **unsafe** | This is R3-2. |
| Disclosure 4 (the cancel flag at once) | correct | Raised once, guarded by `refundCancelStaleAt` (`lifecycle.ts:1066`). |
| Disclosure 5 (the table's coverage guard) | not sound for every row | The `retry` row is refused on the test's carrier because `canRetry` is missing, not because of the subscription, so that refusal proves nothing (`subscription-rule.test.ts:193`). A todo, not a hold. |

**R3-2, HIGH by the money rule, narrow: the refunds step can starve a sign-up when more than 50 are stuck.** I checked it at 492bcd3 and it holds.
- `sweepRefunds` reads the 50 oldest due members of `sweep:refund` on each run (`refund.ts:516`, `REFUND_SWEEP_LIMIT`).
- A sign-up whose cancel keeps failing keeps its old score. Nothing on that path writes a new one (`refundTick` has no `zadd`). So the same 50 are picked on every run.
- A 51st sign-up then gets no pass at all: no cancel try and no TTL renewal. Its record expires after 72 h with the subscription still able to renew, even once Stripe is back.
- It needs 50 sign-ups stuck at the same time, each with a cancel that fails on every pass. One such sign-up never leaves the sweep, so the slots do not free themselves.
- The same shape existed at 30b4b9c for a cancel that keeps failing after a refund that succeeded (R2-1's path), and neither earlier pass raised it. R3-1 adds refund problems to the set that can hold a slot.
- **Codex's fix:** fair, bounded service before a record can expire, by paging or by rotating the score, with a 51-record test.

**For a todo (does not hold the merge):** make the coverage guard use carriers on which each row would otherwise apply. Filed as `todos/pending/2026-11-11-subscription-rule-guard-carriers.md`.

**Codex verdict: `VERDICT: HOLD`.** "Retained problem entries can starve another customer's cancellation until its record expires, allowing further charges."

**Gate: HOLD.** R3-1 itself is resolved. R3-2 is a way to keep charging a customer who has no site, so under the orchestrator's policy it is escalated and not fixed here (`23-ORCH-INBOX.md`, 2026-11-11, second entry). 23-43 stays unticked.

## Round 4 confirming pass (the R3-2 fix), with the exit fixed in advance

The orchestrator answered the R3-2 escalation with (a) and fixed the exit (2026-11-11): one confirming Codex pass, and a finding holds the merge only if it can lose money or charge twice with fewer than 50 sign-ups in the system. Anything that needs 50 or more stuck at once goes to one launch-gate todo, under the orchestrator's recorded waiver.

**Scope:** onboarding `lane/phase-23`, `git diff 492bcd3 229df3f` (1e29bf4 RED, 229df3f GREEN; 7 files, +191/-9). Notes: `23-43-SUMMARY.md`, "Code review fix round 4".

**How Codex ran**
- `timeout 1200 codex exec -s read-only --ephemeral -C <onboarding> -o <out> - < prompt.md`, stdin closed at end of file.
- Banner: `model: gpt-6.1-sol`, `reasoning effort: high`, `sandbox: read-only`, `approval: never`. Wall time 109 s, 62,080 tokens, exit 0. The onboarding tree is clean at 229df3f.
- The prompt quoted the rule and the bar, and asked about the rotation's ordering cases, side effects of re-scoring, and whether `refundTick` can put back a member that should be out.

**Result**

| Item | Codex | Evidence (onboarding at 229df3f) |
|------|-------|----------------------------------|
| R3-2, the case raised (cancels that keep failing) | **fixed** | The 51-record test checks cancel attempts, TTL renewal, kept membership and no refunds (`refund.test.ts:1349`). |
| R3-2, full fairness | **not complete; needs 50 or more** | A member that fails before its tick applies, or whose lease is busy, keeps its score: the read still starts at offset zero (`refund.ts:531`) and a busy lease returns before the tick (`lifecycle.ts:2029`). Fifty such members at once could still starve a 51st. Equal scores only delay. |
| Side effects of re-scoring | none | A pending refund sets its own later poll time; a settled problem is guarded; the row's `from` set leaves out teardown and kept states; the Lua script and its twin check guards before any index write (`refund.ts:247`, `lifecycle.ts:1063`, `:512`, `:621`). |
| Money findings possible with fewer than 50 sign-ups | **none** | |
| For a todo | none | |

**Needs 50 or more (does not hold, by the orchestrator's waiver).** Filed with Codex's text in `todos/pending/2026-11-11-sweep-fairness-before-capacity-50.md`:
- the busy or pre-tick case in `sweep:refund` above;
- `sweep:held` and `sweep:teardown`, which the two KNOWN GAP tests pin (`refund.test.ts:1414`, `:1428`);
- Codex's fix: paging that moves past members a run could not finish.

**Codex verdict: `VERDICT: MERGE`.** "No scoped finding meets the owner's fewer-than-50 money-loss bar."

**Gate: MERGE.** 23-43 is merged on `lane/phase-23` at 229df3f and ticked. Codex inspected the tests and ran none; the pane ran them (counts in the SUMMARY).
