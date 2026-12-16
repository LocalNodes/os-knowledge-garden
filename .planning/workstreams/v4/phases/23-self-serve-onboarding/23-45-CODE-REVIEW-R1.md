# 23-45 code review, Codex round 1 (codex-laptop, 2026-11-11)

1. **MEDIUM — Invited sessions can get paid wording and bypass offer confirmation.** [OnboardingForm.vue:66](/home/dev/Code/localnodes/localnodes-onboarding/app/components/OnboardingForm.vue:66) derives `codesApply` from `invitedEmail`. With launch open, the middleware skips populating invite details, while checkout still reads the invite cookie and honors its code. A typed pilot code therefore gets paid wording and skips the submit check, although checkout applies the pilot. **Fix:** expose server-confirmed session/code applicability independently of launch gating; test an open launch with a valid invite cookie.

2. **MEDIUM — The lookup refactor changes code-expiry behavior.** [promo.ts:252](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/promo.ts:252) evaluates `now()` before awaiting Stripe; previously expiry was checked afterward. A code expiring during the request now succeeds and places a hold. Verified against base and HEAD: the same delayed reply is refused by base and accepted by HEAD. **Fix:** pass the clock function into the shared lookup and evaluate it after Stripe responds; add that regression case.

3. **MEDIUM — The no-code test never reaches checkout.** [offer.test.ts:94](/home/dev/Code/localnodes/localnodes-onboarding/tests/unit/offer.test.ts:94) only checks the helper’s `continue` result. The form wiring test uses source regexes, and the sibling browser suite has no successful checkout submission. This does not establish the plan’s required no-code path. **Fix:** submit a valid form with empty and whitespace-only codes; assert no `/api/check-code` request, followed by checkout and redirect.

4. **LOW — A rewritten public comment retains a row identifier.** [check-code.ts:9](/home/dev/Code/localnodes/localnodes-onboarding/server/utils/check-code.ts:9) includes `T-23-48` in an added line. This is retained during reflow, rather than newly disclosed information, but conflicts with the stated rule. **Fix:** remove the parenthetical identifier.

Other changed copy matches the plan. Read-only classification places no holds; failures remain unknown; status labels stay neutral until classified; countdown removal leaves no dangling references. The pre-end continuation boundary and subscription writes are unchanged.

Validation: 2,496 tests passed, 152 skipped. The remaining 187 failures involved sandbox-blocked file writes or localhost sockets. The standard Vitest command also hit the read-only filesystem; these results used an in-memory configuration and thread pool. Claims check passed.

REVISE
