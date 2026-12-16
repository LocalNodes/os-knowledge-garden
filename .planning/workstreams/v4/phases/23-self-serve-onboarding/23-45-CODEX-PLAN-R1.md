# 23-45 plan review, Codex round 1 (codex-laptop, 2026-11-11): REVISE

The plan needs revision before implementation. I reviewed it against `daba086` and Stripe’s documentation. No code was changed.

1. **P1 — Uncertain creates can be repeated after Stripe forgets the key.**  
   **Section:** Step 1, late continue 1–4.  
   After a timeout/500, an empty lookup becomes permission to create again on the next POST—even after 24 hours. The earlier operation may still be unresolved; a negative list result does not settle that uncertainty. Stripe explicitly says to stop retrying unresolved operations after that window. **Fix:** persist the attempt, immutable request, first-attempt time, and outcome. Block automatic recreation after the safe retry window until reconciliation establishes the outcome. Test timeout/500, restart, absent lookup result, and retry after key expiry. [Stripe error handling](https://docs.stripe.com/error-low-level)

2. **P1 — The permanent duplicate guard reads only one page.**  
   **Section:** Step 1, late continue 1.  
   `limit: 100` is a page size. A continuation outside that page is missed, allowing another charge once the idempotency key expires. **Fix:** paginate through all statuses; an interrupted or truncated lookup must fail closed. Prefer a durable continuation ID as well. Test an existing canceled continuation on page two and a subsequent page failure. [Stripe pagination parameters](https://docs.stripe.com/api/subscriptions/list)

3. **P1 — A readable price at POST does not establish consent to the displayed offer.**  
   **Section:** Steps 1–2, price guard.  
   POST carries only the original subscription/end token. If GET displayed $49 and the subscription’s item changes before POST, the server can charge a different readable price. Likewise, an `ends` page can remain open across cancellation, then submit into an immediate-charge `lapsed` path. **Fix:** bind POST to the offer actually presented—price, currency, interval, and immediate versus future charge—and require fresh confirmation when it changes. Test both transitions and missing-price recovery without an intervening confirmed offer.

4. **P1 — There is no enforceable exclusion between continuation and removal.**  
   **Section:** Step 1 state table and reconciliation; Step 2 “until we remove the site.”  
   A person can remove a naturally canceled pilot during the grace period without changing its old Stripe cancellation timestamps. The link then still charges. Separately, reconciliation can snapshot subscriptions before a late continuation is created and print removal instructions afterward. Capturing `now` before slow Stripe calls also permits crossing the removal deadline during a request. **Fix:** introduce durable removal/continuation state and a shared claim or locking protocol used by the removal procedure. Test removal before POST, removal during POST, and continuation during reconciliation.

5. **P1 — “Live continuation” suppression revives obsolete pilot removal instructions.**  
   **Section:** Step 1, reconciliation.  
   The existing running loop scans only `active` and `trialing`. A continuation that later becomes `past_due`, `unpaid`, or canceled disappears from that set, restoring the old pilot’s day-30 removal row. This applies the free-pilot removal policy to a community that became a paying customer, despite Step 5 explicitly saying no renewal removal policy exists. **Fix:** permanently supersede the old pilot’s removal schedule once continuation succeeds; report subsequent billing problems separately. Test continuation status transitions, not just an active continuation.

6. **P1 — Reusing a Price does not guarantee the invoice or card amount.**  
   **Section:** Step 1, late continue 3; “Every change,” item 1.  
   Customer debit balances can increase the charge above the displayed Price; credits can reduce it to zero. Customer discounts can also be inherited. Consequently, a $49 Price does not establish “we charged $49 today,” and `proration_behavior: 'none'` does not neutralize these adjustments. **Fix:** define and validate the complete supported billing shape and amount due before charging, including customer adjustments. Require reconfirmation for a changed total and build receipts from actual payment evidence. Test debit, credit, and customer-discount cases. [Customer balances](https://docs.stripe.com/billing/customer/balance), [subscription creation defaults](https://docs.stripe.com/api/subscriptions/create)

7. **P2 — Retries reuse a key with changing parameters.**  
   **Section:** Step 1, late continue 3.  
   `pilot_continued_at: <now>` changes between requests while the idempotency key remains fixed. After a lost response or overlapping request, the retry can produce an idempotency mismatch instead of replaying the operation. The existing early-update path has the same timestamp problem. **Fix:** freeze the entire request payload per attempt, including consent time. Test retries with an advancing clock and overlapping POSTs. [Stripe’s parameter-matching requirement](https://docs.stripe.com/api/idempotent_requests)

8. **P2 — Redis expiry is being used as a webhook routing guarantee.**  
   **Section:** Step 1, late continue 5.  
   `KEEP_SECONDS` is a retention floor, not proof that a record cannot exist. If a record remains or is restored, `onFirstInvoicePaid` does not verify that this is the original onboarding subscription before entering its payment/activation branches. An expired-record fixture proves only that particular fixture skips. **Fix:** explicitly recognize continuation first invoices in `routeInvoiceEvent` and bypass onboarding lifecycle handling while retaining renewal routing. Test with both missing records and retained actionable records, including webhook delivery before the create response.

9. **P2 — The new subscription drops the existing card-update setting.**  
   **Section:** Step 1, late continue 3 and 5.  
   `subscriptionParams` sets `payment_settings.save_default_payment_method: 'on_subscription'`; the proposed create omits it. Stripe defaults this setting to `off`, so paying a renewal with a replacement card need not replace the subscription’s old default. Later renewals can keep failing despite “Update my card.” **Fix:** preserve that setting and test replacement-card payment followed by another renewal. [Stripe subscription payment defaults](https://docs.stripe.com/billing/invoices/subscription)

10. **P2 — The proposed invite classification reads a nonexistent session field.**  
    **Section:** Step 3, “Where the form learns it is a pilot.”  
    [`InviteRecord`](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/invites.ts:64) contains `promoCode`, not `promoCodeId`; verification copies only the former into the session. Following the plan literally leaves the prefilled pilot on paid copy. **Fix:** resolve the matching authoritative invite record server-side, or explicitly extend session creation/read behavior with compatibility for existing sessions. Keep unreadable classification distinct from confirmed non-pilot. Test a real existing-format invited session.

11. **P2 — Form classification can disagree with the code checkout actually applies.**  
    **Section:** Step 3, `isPilot`.  
    Checkout validates and applies the submitted code whether or not “Apply code” was pressed. A newly typed pilot code can therefore show paid wording and still produce a pilot. Applied results also need invalidation when the field changes or an older request finishes late; `PromoCodeField` currently keeps acceptance internally. **Fix:** bind classification to the normalized current code and prevent redirect until that code’s offer has been displayed. Test unapplied submission, edits, stale responses, and whitespace normalization.

12. **P2 — Progress initially classifies an unknown offer as paid.**  
    **Section:** Step 3, progress.  
    All five stage labels render before the first status reply. “Pilot when `pilot: true`, otherwise first payment” therefore exposes “Taking your first payment” to pilots during initial loading or a failed initial read. Also, the response is assembled in `provision-handlers.ts`; the route wrapper alone does not expose signup fields. **Fix:** use neutral wording until classification is known, propagate classification through the actual response builder, and update both stage-list and active-stage labels. Test initial loading, first-read failure, retry, and successful pilot polling in rendered UI.

13. **P2 — Signup copy promises a later consent that billing does not require.**  
    **Section:** Step 3, `submit.under`; Step 2 notice.  
    “A later charge needs your choice **after those months**” contradicts the supported pre-end yes: clearing cancellation authorizes future billing without another choice afterward. The unqualified “three months free” also needs reconciliation with the unchanged end frozen at checkout minus two days; a late yes can charge before three calendar months of working service. **Fix:** describe the actual free end and say payment requires choosing to continue, without promising another consent event. Test early and late consent copy against actual charge dates.

14. **P2 — Duplicate prevention is conflated with a current success receipt.**  
    **Section:** Step 1, late continue 1; Step 2, continued states.  
    Finding a canceled/refunded continuation correctly prevents another charge, but cannot justify “Your site stays open.” A visit tomorrow also cannot truthfully say the previous charge happened “today.” Finally, “each month” contradicts supported non-monthly Prices, and `{price}` is a rate rather than a captured amount. The lookup is specified under lapsed POST only, leaving GET and post-day-30 receipt behavior ambiguous. **Fix:** separate “already handled” from current service/payment status; resolve receipts on GET before considering a new-charge window. Return actual payment date, amount, and interval. Test repeat GETs, expired links, canceled/refunded continuations, and non-monthly prices.

15. **P2 — The tests cannot establish the claimed Stripe rollback behavior.**  
    **Section:** Step 1 tests and “Stripe facts to confirm.”  
    `error_if_incomplete` with `off_session` is valid, and Stripe documents no subscription creation on payment failure. That does not, by itself, prove the broader “no open invoice left behind” assertion. A mocked rejection cannot prove it either. **Fix:** add Stripe sandbox validation against the deployed API version for decline and authentication-required cards, checking subscriptions, invoices, payments, and emitted events. Also test the HTTP adapter: today it forwards only `retrieve` and `update`, so helper-only tests would miss absent `list`/`create` wiring. Validate pre-end cancellation removal and its actual subsequent invoice amounts/dates too. [Stripe creation behavior](https://docs.stripe.com/api/subscriptions/create)

16. **P3 — Early cancellation gets a false explanation.**  
    **Section:** Step 1 early-cancellation row; Step 2 `ended`.  
    A pilot canceled before its frozen end is directed to wording saying its free period ended more than 30 days ago. **Fix:** return a reason-specific refusal or use date-neutral wording. Test an early cancellation while the original free end is still in the future.

17. **P3 — The visible-string rules conflict with explicitly preserved paid copy.**  
    **Section:** Steps 3 and 6.  
    Step 3 preserves paid `code.accepted`, which currently says “start your subscription”; Step 6 bans “subscription” on both paths. **Fix:** revise that paid sentence too and include an applied non-pilot discount in rendered-string coverage.

REVISE
