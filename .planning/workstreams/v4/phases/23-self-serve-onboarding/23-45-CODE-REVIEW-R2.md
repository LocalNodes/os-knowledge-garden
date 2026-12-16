# 23-45 code review, Codex round 2 (codex-laptop, 2026-11-11)

1. **NOT RESOLVED — MEDIUM — [OnboardingForm.vue:69](/home/dev/Code/localnodes/localnodes-onboarding/app/components/OnboardingForm.vue:69).** The initial-success path is fixed, but price recovery still bypasses it. With launch open and an invite cookie, an initial `/api/price` failure leaves `codesApply=false`. The submit retry calls [readPrice:246](/home/dev/Code/localnodes/localnodes-onboarding/app/utils/onboarding-flow.ts:246), which discards `invited` and `inviteCode`; the form stores only the price text. The next press therefore shows paid wording and skips the code check, while checkout honors the typed pilot code. Preserve the recovered metadata in the state used by `codesApply` and offer wording, and test this recovery path.

2. **RESOLVED.** Both classification and validation check expiry after Stripe replies. A code expiring during that request is refused before any hold.

3. **RESOLVED.** The separate browser tests now supply required inputs, await availability, submit, assert checkout navigation and payload, and verify zero code-check requests for empty and whitespace codes.

4. **RESOLVED.** `T-23-48` was removed from `check-code.ts:9`.

No separate new billing or unintended-hold regression found. Classification remains read-only; unknown offers remain neutral when the invited flag is retained.

Validation: an in-memory execution reproduced finding 1’s recovery failure. Vitest could not execute tests because temporary-directory creation failed under the read-only environment; browser tests were inspected only.

REVISE
