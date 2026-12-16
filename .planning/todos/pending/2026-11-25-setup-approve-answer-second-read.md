---
created: 2026-11-25
source: scoped Codex confirm of the voting module set-up fix (32cf2a5..e122cdc), from reading, not run; filed by the chief
area: safe_governance (safe_governance_group), set-up approval answer
severity: MEDIUM (unverified, from reading)
gate: with the module's next pre-release after alpha5; not a merge blocker
---

# Todo: an approver outside the group gets an error after the approval is saved

- **Module:** safe_governance (submodule safe_governance_group), branch `setup-details-members-only` at `e122cdc`, on the module hub.
- **Source:** the scoped Codex confirm of `32cf2a5..e122cdc` (`.chief-reviews/p441-setup-details-fix-touch-codex-confirm.md`), rated MEDIUM, from reading. Not run.
- **Where:** `modules/safe_governance_group/src/Controller/SetupSignatureController.php`, `approve()`: `countFor()` → `receivesSetupDetails()` → `SetupApprovals::owners()`.

## What happens

The setup approval answer is filtered by the one audience check, `GovernanceAccess::receivesSetupDetails()`. For a viewer who is not a member, that check reads the fund's owners from the chain. In `approve()` the check runs after `SetupApprovals::approve()` has verified the signature and saved it. This is a second, uncached chain read; the verified state is not reused.

If that second read fails (an RPC timeout or error, or `NotASafeException`), the controller's catch answers 503 "We couldn't check this approval right now." The approval has already been stored.

**Who:** only an approver of the fund who is not a member of the group. That viewer opens the setup page only with a role that manages the group's voting, such as Open Social's site manager. A member never triggers the second read, because membership answers first.

**Effect:** the approver sees an error for an approval that counted. A retry or a page reload shows "You approved the setup." and the right count, so no money and no approval is lost. The answer is wrong, not the record. Nothing leaks: the failure is a refusal, never the list.

## Fix (small, our code)

Pick one:

1. Decide the audience before saving. Call `receivesSetupDetails()` (or read the owners once) at the top of `approve()`, before `SetupApprovals::approve()`. A failed read then refuses before anything is stored, as every other chain failure on this route does.
2. Reuse the verified chain state: `SignatureVerifier` already returns the fund's state with its owners. Pass those owners to the check instead of reading again.

Option 2 keeps one chain read per request. Option 1 is the smallest change.

## Tests (failing-first)

- An approver outside the group (site manager role, linked to an owner address) approves while the owners read fails on the second call only. Expect: no 503 after a saved approval. Either the approval is refused and nothing is stored (option 1), or the answer is 200 with the full count (option 2).
- Mutation: put the check back after the save, or read the owners again, and the test fails.
- The member path is unchanged: no owners read for a member.

## Not in this todo

The six people-details reds from the part 2 runs (votes cards, wrong-result alerts, proposal page, recipient page, members page, member search) are a separate decision with the laptop lead.
