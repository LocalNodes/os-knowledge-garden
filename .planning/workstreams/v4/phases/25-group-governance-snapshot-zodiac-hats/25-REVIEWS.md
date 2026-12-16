---
phase: 25
reviewed_plans: [25-28, 25-29]
reviewers: [codex, antigravity]
models:
  codex: "gpt-6.1-sol (reasoning=high)"
  antigravity: "Argon Medium (agy headless default; the inline re-run passed no --model). The first headless run, pinned to gemini-4-argon-high, was denied a tool permission"
date: 2026-11-08
round: 1
---

# Phase 25 cross-AI review: 25-28 and 25-29 (round 1)

Run by the phase orchestrator under Tom's ruling (25-ORCH-INBOX.md, "TOM RULING: cross-model review on 25-28 and 25-29"). The review was scoped to two plans with `--plan-file`. Circuit breaker: at most 2 fix rounds, then escalation.

## Antigravity (Argon): first run failed; inline re-run below

agy started, then produced nothing: `jetski: no output produced — a tool required the "command" permission that headless mode cannot prompt for, so it was auto-denied. Add an allow-rule under permissions.allow in settings.json (e.g. command(<target>)). Alternatively, re-run with --dangerously-skip-permissions`. Neither was done. This needs an orchestrator or Tom decision (see 25-ORCH-INBOX.md).

## Codex

## 25-28

**1. Summary**

**Changes required before publishing.** The readiness record and HOLD list are useful foundations, but the release sequence cannot currently produce the image required by 25-29. The executable tasks also need to reflect the binding orchestrator-only publishing ruling.

**2. Strengths**

- **The HOLD list identifies real dependency boundaries.** It gates sponsorship settings on SSA alpha2 and governance enablement on the module reaching the image. These are necessary: the Docker build installs Composer dependencies before copying project code; local module repositories do not supply those dependencies. Evidence: `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-28-PLAN.md:181`, `docker/Dockerfile:29`, `.dockerignore:21`.
- **The relayer build has concrete supply-chain controls.** Its Dockerfile pins the base by digest, installs from the lockfile with scripts disabled, and runs as a non-root user. This supports the plan’s image-provenance claim. Evidence: `repos/gas-sponsor-relayer/Dockerfile:6`, `repos/gas-sponsor-relayer/Dockerfile:13`, `repos/gas-sponsor-relayer/Dockerfile:21`.

**3. Concerns**

1. **HIGH — The release sequence contains a dependency cycle.**  
   The binding ruling defers SSA alpha2 and GT alpha3 until after 25-29, while the HOLD list requires SSA alpha2 before governance ships. The judge builds its site from the committed lockfile, which currently selects SSA alpha1 and GT alpha2. Governance directly calls newer APIs, including `verifySafeMessage()` and `ReceiptVerifier::event()`. Publishing governance alone therefore cannot make the judge runnable; retaining the wildcard SSA requirement can let Composer resolve an incompatible package without detecting the problem.

   Evidence: `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-ORCH-INBOX.md:1092`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-28-PLAN.md:190`, `composer.lock:4853`, `composer.lock:7104`, `repos/safe_governance/composer.json:10`, `repos/safe_governance/src/Service/SetupApprovals.php:296`, `repos/safe_governance/src/Service/ExecutionPipeline.php:423`.

2. **HIGH — The task bodies and decision verifier do not implement the current authorization.**  
   Task 3 still directs the executor to push, open a PR, and merge every Phase 25 change. The binding ruling instead requires an executor handoff, orchestrator publishing, and both Codex and Argon passing. Meanwhile, Task 2’s exact regex rejects the already-recorded `TA-6 | go (route a, gated: …)` answer. These are stale execution instructions, not a reason to ask Tom again.

   Evidence: `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-28-PLAN.md:109`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-28-PLAN.md:129`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-TOM-ASKS.md:97`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-ORCH-INBOX.md:1090`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-ORCH-INBOX.md:1112`.

3. **HIGH — The relayer publish candidate does not enforce its claimed spend-cap boundary on replacements and ambiguous sends.**  
   I reproduced two failures using the actual modules with an in-memory database and mocked RPC:

   - At a full **1,000 wei** cap, the queue broadcast a replacement with a **1,130 wei** maximum cost while the reservation remained **1,000**. Fee bumps do not extend or recheck the reservation.
   - After a broadcast was accepted, a failing `getBlockNumber()` caused the caller to release the reservation. The result was **one accepted broadcast, zero reserved wei, and zero pending rows**.

   The second path also loses the information needed for restart reconciliation. These defects belong in the publish gate because the relayer is supposed to enforce the cap independently of Drupal.

   Evidence: `repos/gas-sponsor-relayer/src/queue.js:48`, `repos/gas-sponsor-relayer/src/queue.js:57`, `repos/gas-sponsor-relayer/src/queue.js:195`, `repos/gas-sponsor-relayer/src/sends/pipeline.js:59`, `repos/gas-sponsor-relayer/src/sends/safeExec.js:136`.

4. **HIGH — The cache-only seed rule remains unenforced in the candidate and its verification.**  
   The judge step still receives `SYNPRESS_SEED_PHRASE`. The existing YAML verifier explicitly requires two seed-bearing steps, so it passes the obsolete configuration and would reject the required correction. Restricting the workflow to manual dispatch does not fix this step-level exposure.

   Evidence: `.github/workflows/governance-judge.yml:160`, `.github/workflows/governance-judge.yml:182`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-27-PLAN.md:137`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-ORCH-INBOX.md:1081`.

5. **MEDIUM — The readiness checks do not prove the HOLD list has been satisfied.**  
   The dry run applies “every Phase 25” change but runs only Composer validation and Compose parsing. Neither detects the outstanding root test that requires the gitignored `repos/safe_governance` directory. The final verifier checks an image digest and merged PR, but does not compare the approved publish manifest, resolved package references, or every HOLD condition. The required Arbitrator license record is also still explicitly missing.

   Evidence: `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-28-PLAN.md:72`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-28-PLAN.md:132`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-28-PLAN.md:192`, `tests/web3/governance-setup-form.test.ts:23`, `tests/web3/governance-setup-form.test.ts:143`, `repos/safe_governance/resources/SOURCES.md:29`.

**4. Suggestions**

- Obtain an orchestrator ruling that breaks the release cycle. Distinguish completion of **25-29’s code prerequisites** from completion of its **live evidence tasks**; explicitly place dependency releases and packaging between them.
- Rewrite Tasks 2–3 around the existing gated GO: executor prepares and stops; orchestrator records both reviews and performs the approved pushes. Preserve the two-round review circuit breaker from `25-ORCH-INBOX.md:1115`.
- Fix and regression-test both relayer accounting failures before freezing its publish SHA. Persist recoverable send state and retain reservations whenever broadcast acceptance is uncertain.
- Make the release verifier compare an exact approved manifest: repository/ref/SHA, review results, dependency constraints, resolved lock references, image digest, license clearance, and each HOLD disposition.
- Run the relevant suites from a clean checkout and build/install the resulting package set. Local symlink-based green results do not establish release compatibility.

**5. Risk Assessment: HIGH**

The dependency cycle blocks the intended outcome, and the relayer accounting defects weaken a central security boundary.

## 25-29

**1. Summary**

The plan has a sound evidence objective and correctly identifies important nonce repairs. It needs explicit prerequisite tasks, a release step for their resulting changes, and a stronger evidence-export mechanism before live dispatch.

**2. Strengths**

- **Server-side execution confirmation is implemented.** `ExecutionPipeline` requires the expected event from the Safe, naming the module, before setting `carried_out`. `ReceiptVerifier` checks receipt status, emitter, and topics. The judge independently checks the event again. Evidence: `repos/safe_governance/src/Service/ExecutionPipeline.php:423`, `repos/safe_governance/src/Service/ExecutionPipeline.php:438`, `repos/safe_smart_accounts/src/Service/ReceiptVerifier.php:281`, `tests/e2e-live/governance-judge.e2e.ts:718`.
- **The membership send path preserves Safe authority.** It selects signatures from current owners, requires the current threshold, sorts them, and submits through the sponsor. The relayer refuses nonzero Safe refund fields, preventing the sponsored transaction from charging the Safe through those fields. Evidence: `repos/safe_governance/src/Service/MembershipRunner.php:409`, `repos/safe_governance/src/Service/MembershipRunner.php:433`, `repos/gas-sponsor-relayer/src/sends/safeExec.js:75`.
- **The nonce addenda target demonstrated gaps precisely.** Today, `createNonceFiller()` treats every non-cancelled row as holding its nonce, and the fallback ordering query considers only pending/draft rows. The planned proven-revert filler and no-chain-read tests address those mechanisms directly. Evidence: `repos/safe_smart_accounts/src/Service/SafeTransactionService.php:295`, `repos/safe_smart_accounts/src/Service/PaymentState.php:231`, `repos/safe_smart_accounts/src/Service/PaymentState.php:248`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:161`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:173`.

**3. Concerns**

1. **HIGH — Changes made by this plan have no defined route into the judged image.**  
   The addenda modify governance, gas_sponsor, SSA, GT, tests, and workflow code, but the main tasks describe only dispatch and evidence. The workflow installs the committed package set; it does not mount these local branches. A rerun after a local fix can therefore test the same old code.

   There is also conflicting sequencing: the plan permits lane work before 25-28, while the later inbox entry pauses it until publishing to preserve frozen HEADs. The user’s current instruction permits early lane work, but the executable plan still needs one consistent order and candidate-invalidation rule.

   Evidence: `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:7`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:182`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:211`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-ORCH-INBOX.md:1107`, `.github/workflows/governance-judge.yml:71`, `docker/Dockerfile:36`.

2. **HIGH — Sponsorship uncertainty can still lead to a member-paid send, and the judge does not cover it.**  
   `PaymentView::covered()` returns false when the cached status is absent or malformed. That removes the sponsored flag, and the browser follows the wallet execution branch, where the sender pays gas. This is broader than the approved behavior for a genuinely unregistered fund: the code cannot distinguish “not registered” from “coverage unknown.”

   The judge proves a zero-balance member can vote through the governance path; it does not exercise ordinary payment/filler sending with cold or unreadable sponsorship status.

   Evidence: `repos/safe_smart_accounts/src/Ui/PaymentView.php:768`, `repos/safe_smart_accounts/src/Ui/PaymentView.php:788`, `repos/safe_smart_accounts/js/transaction-manager.js:397`, `repos/safe_smart_accounts/js/transaction-manager.js:404`, `repos/safe_smart_accounts/js/transaction-manager.js:427`, `tests/e2e-live/governance-judge.e2e.ts:659`.

3. **HIGH — The judge does not export the transaction evidence the plan requires.**  
   The member-approval step emits no batch hash, and the carry-out path emits only its final execution hash—not the add/answer hashes. The setup collector conditionally scrapes links without requiring any matches. The final summary reads only judge output and a restricted status projection, so it does not recover those missing transactions before teardown.

   Consequently, Task 1 cannot reliably produce its required setup/name/member/add/answer/execute table, and Task 2 lacks inputs for its all-senders and membership-authority checks.

   Evidence: `tests/e2e-live/governance-judge.e2e.ts:563`, `tests/e2e-live/governance-judge.e2e.ts:594`, `tests/e2e-live/governance-judge.e2e.ts:715`, `.github/workflows/governance-judge.yml:199`, `.github/workflows/governance-judge.yml:207`, `.github/workflows/governance-judge.yml:211`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:80`.

4. **MEDIUM — The verification commands check document wording rather than the asserted facts.**  
   Task 1 accepts a handwritten `Result: PASS` and counts any 64-hex value, including proposal IDs or event topics. Task 2 accepts headings, event-name text, a zero-looking balance, and empty admins without validating the decoded reads. It also omits explicit independent reads for several promised facts, such as module avatar/target, Reality address, timeout/cooldown, and arbitrator ownership.

   Evidence: `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:25`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:76`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:92`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:94`.

5. **MEDIUM — The validation-map rule cannot accurately represent approved deferrals.**  
   Task 3 permits only green/red/flaky and forbids pending rows. The validation map still contains the Base Sepolia fork test, which was explicitly deferred, while the accessibility review records uncompleted evidence. Classifying these as green would overstate completion; red or flaky would misrepresent an approved deferral.

   Evidence: `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-29-PLAN.md:110`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-VALIDATION.md:123`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-26-SUMMARY.md:202`, `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/a11y/review-claude.md:33`.

**4. Suggestions**

- Promote the required addenda into explicit code tasks with owning repositories, meaningful tests, and completion gates. Follow them with reviewed packaging of the exact candidate before dispatch.
- Add negative tests for reverted nonce N with N+1 waiting, absent chain reads, missing sponsorship status, sponsor refusal, and cap exhaustion. Assert that protected sponsored flows never call wallet transaction-send methods.
- Export a sanitized, machine-readable evidence record before teardown: named transaction hashes, addresses, proposal ID, package references, before/after balance block numbers, and decoded settings. Keep the screen-driving flow label-based.
- Verify the actual GitHub run conclusion and tested SHA/package set. Validate named receipts and decoded facts instead of hash counts and prose keywords.
- Add a `deferred` validation status with the ruling and destination phase. Keep Phase 35 human evidence explicitly outstanding.

**5. Risk Assessment: HIGH**

The happy-path execution checks are credible, but the current plan can test stale code, omit required evidence, and miss paths that charge a member gas.

These findings come from local source inspection and two isolated in-memory relayer reproductions. No publishing, live dispatch, or full-suite run was performed.


## Antigravity (Argon), inline re-run with no tools (per orchestrator ruling)

**Model note (2026-11-09):** this run passed no `--model`, so it ran on agy's headless default, Argon **Medium**, not High. Round 2 uses `--model gemini-4-argon-high`.

Run as `agy -p "$(cat prompt)" --print-timeout 900s < /dev/null`. The prompt held the two plans, 25-CONTEXT.md, the review instructions, and verbatim excerpts of the relayer's queue.js, pipeline.js, safeExec.js and cap.js, governance-judge.yml, safe_governance's composer.json, SSA PaymentView.php 740–820, transaction-manager.js 380–440, SafeTransactionService.php 280–320, and the lock entries. PROJECT.md and the ROADMAP section were dropped to stay under the 128 KB argument limit.

## 25-28

### 1. Summary
Plan `25-28` prepares the Phase 25 release state (`25-RELEASE.md`), enforces a human-gated publishing checkpoint (TA-6), and defines how `safe_governance`, `gas_sponsor`, `gas-sponsor-relayer`, `safe_smart_accounts` (SSA), `group_treasury` (GT), and `fresh3` commits reach drupal.org, GitHub, and GHCR. Under the updated binding context (TA-5 = `a`, TA-6 = `go`, gated), the executor's scope is now restricted to writing `25-RELEASE.md` and stopping; the orchestrator handles review and pushes, while SSA (`1.0.0-alpha2`) and GT (`1.0.0-alpha3`) are deferred until after `25-29`.

### 2. Strengths
- **Strict isolation of publish targets prior to approval:** Task 1 (`25-28-PLAN.md` Task 1 `<verify>`) explicitly verifies that `Chosen:` is not pre-filled (`! grep -qE '^Chosen: (go|hold|route)' $F`), verifies that all 5 module/service repos have 40-char HEAD SHAs recorded, and verifies that the temporary PR dry-run worktree (`os-knowledge-garden-25-release`) is cleaned up.
- **Explicit commit-level HOLD tracking:** The Addendum (`25-28-PLAN.md` Addendum §2) enumerates specific `fresh3` commit SHAs (both rebased and lane SHAs) mapped to exact dependency conditions (`gas-sponsor-relayer` digest, `safe_governance` in image, `gas_sponsor` in image, SSA `1.0.0-alpha2` tag), preventing premature deployment of config or hooks that reference unshipped schemas or modules.
- **Composer lock integrity protection:** `must_haves` and TM-148 (`25-28-PLAN.md`) enforce a lock-only update with plugins disabled and a commit containing only `composer.json` and `composer.lock`, protecting against `composer-patches` deleting patched directories on `--no-install` runs.

### 3. Concerns

- **[HIGH] Deadlock / Dependency Contradiction Between `25-28` (Publish `safe_governance` + Merge `fresh3` PR) and Deferring SSA `1.0.0-alpha2` / GT `1.0.0-alpha3` After `25-29`**
  - **Evidence:**
    1. Updated context states: *"TA-6 is GO on route (a), gated... drupal.org safe_governance and gas_sponsor on 1.0.x with no tags... SSA and group_treasury do NOT publish in 25-28; they ship as SSA alpha2 / GT alpha3 after 25-29."*
    2. `composer.lock` excerpt shows `drupal/safe_smart_accounts` is currently locked at `1.0.0-alpha1` and `drupal/group_treasury` at `1.0.0-alpha2`.
    3. `repos/safe_governance/composer.json:10` currently has `"drupal/safe_smart_accounts": "*"`, and `25-28-PLAN.md` Addendum §2 states: *"safe_governance uses R1 types since 25-16 (string, bool, uint32, arrays in AbiEncoder). It ships after SSA 1.0.0-alpha2, and its composer.json requires alpha2 or later."*
    4. `25-28-PLAN.md` Addendum §2 HOLD list states that `fresh3` commits `25-14` (any commit calling R1–R3) and `25-15` (`5cb13d5` and `3abd04d`, setting `sponsored_execution` whose schema exists only on SSA `25-governance-requests`) are held *"until SSA 1.0.0-alpha2 is tagged and fresh3's lock is bumped."*
    5. `25-29-PLAN.md` Task 1 requires `25-28`'s `fresh3` PR to be merged to `main` so `governance-judge.yml` can build the site image from `main` (`.github/workflows/governance-judge.yml:71-82`) and run the live judge on Sepolia.
  - **Mechanism:** If SSA `1.0.0-alpha2` and GT `1.0.0-alpha3` do not publish until *after* `25-29`, then during `25-28` `fresh3/composer.lock` still points to SSA `1.0.0-alpha1` (which lacks R1 `AbiEncoder` types, R2 `ReceiptVerifier::event()`, R3 `SignatureVerifier::verifySafeMessage()`, and R5 `sponsored_execution` config schema). When `.github/workflows/governance-judge.yml:71-82` builds `docker/Dockerfile` from `main` in `25-29` Task 1, the container image will install SSA `1.0.0-alpha1` from `composer.lock`. Consequently, `safe_governance` (and held `fresh3` commits `25-15`) will either fail to install (if `safe_governance/composer.json` is updated to require `^1.0.0-alpha2`) or crash at runtime during the live judge because R1–R5 do not exist in SSA `alpha1`! Conversely, if `25-29`'s lane-only SSA/GT work runs *before* `25-28` completes, SSA `alpha2` (or `1.0.x-dev` in `composer.lock`) must be published and locked in `fresh3` *before* the `25-29` live judge workflow can pass on `main`.

- **[HIGH] Task 1 `<verify>` Rejects Pre-Recorded `TA-6` in `25-TOM-ASKS.md` or Pre-Filled `Chosen:` Line, Conflicting with Updated Gated Execution Flow**
  - **Evidence:** `25-28-PLAN.md` Task 1 `<verify>` runs `! grep -qE '^Chosen: (go|hold|route)' $F`, while Task 2 `<verify>` checks `grep -qE '^Chosen: (go-a|go-b|hold)$' ... && grep -qE '^\| TA-6 \| (go-a|go-b|hold) \|' .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-TOM-ASKS.md`. Meanwhile, the review instructions state: *"TA-5 = a, TA-6 = go, gated — the executor writes 25-RELEASE.md and stops; the orchestrator (not the executor) reviews, runs Codex and Argon on the publish set, and does every push"*.
  - **Mechanism:** Task 3 is marked `<task type="auto">` with no human gate between Task 2 and Task 3 once `TA-6` is answered. If `25-TOM-ASKS.md` already has `TA-6 = go` (or `go-a`), an executor following the written plan (`25-28-PLAN.md` Tasks 1–3) would treat the Task 2 checkpoint as satisfied and immediately proceed into Task 3's `gh repo create`, `git push`, and `gh pr merge`, violating the gated ruling that the executor must stop after writing `25-RELEASE.md` so the orchestrator can perform the pushes.

- **[MEDIUM] Loose Version Constraints in `repos/safe_governance/composer.json` and Missing `Resources/SOURCES.md` Check in `<verify>`**
  - **Evidence:** `repos/safe_governance/composer.json:9-10` specifies `"drupal/gas_sponsor": "*"` and `"drupal/safe_smart_accounts": "*"`, and line 21 has `"drupal/group_treasury": "*"`. `25-28-PLAN.md` Addendum §2 requires: *"It ships after SSA 1.0.0-alpha2, and its composer.json requires alpha2 or later"* and *"Before publishing safe_governance, record the Reality.eth Arbitrator bytecode's license in resources/SOURCES.md (25-16 pinned Arbitrator.bin by sha256)."*
  - **Mechanism:** Neither Task 1's `<action>`/`<verify>` nor Task 3's `<verify>` checks that `repos/safe_governance/composer.json` was updated from `"*"` to `^1.0.0-alpha2` (or `^1.0`), nor does any automated `<verify>` check for the existence/content of `resources/SOURCES.md` in `repos/safe_governance` before publishing to drupal.org.

- **[MEDIUM] Incomplete Verification of the HOLD List Against the PR Branch in Task 1 and Task 3**
  - **Evidence:** `25-28-PLAN.md` Addendum §2 lists 10+ distinct commit groups on the HOLD list (including `25-17` `e3e1831` which must be dropped or moved to `safe_governance` so GitHub CI doesn't fail when `repos/` is absent, and `25-18` `5e3ff6e`/`509b92d`). However, Task 1 `<action>` says *"apply every Phase 25 fresh3 change"* and Task 3 `<action>` says *"apply every Phase 25 fresh3 change"*, while neither Task 1 `<verify>` nor Task 3 `<verify>` checks that held commits whose conditions are not met (e.g., if SSA `alpha2` is held, or if `e3e1831` wasn't dropped) are excluded from `refs/remotes/github/main`.
  - **Mechanism:** Applying "every Phase 25 fresh3 change" unconditionally in Task 1/Task 3 contradicts the selective HOLD list if SSA `alpha2` is not yet in `composer.lock` or if `e3e1831` has not yet been removed from `fresh3`.

- **[LOW] Base Sepolia Evidence Contradiction Between `must_haves` and Addendum**
  - **Evidence:** `25-28-PLAN.md` `must_haves.truths[0]` requires `25-RELEASE.md` to list *"the evidence index (25-WAVE0-SMOKE.md, 25-A11Y.md, 25-BASE-SEPOLIA-FORK.md, fork runs)"*, whereas the second Addendum says: *"25-26 Task 3 ruling (orchestrator, 2026-11-08): record in 25-RELEASE.md's evidence: 'D-10 Base Sepolia: covered by canned tests only; live fork run in Phase 30.'"*
  - **Mechanism:** If `25-BASE-SEPOLIA-FORK.md` was never created because `25-26` Task 3 was deferred to Phase 30, referencing it as a required file in `must_haves` can cause confusion or a false negative during release verification.

### 4. Suggestions
1. **Resolve the SSA `alpha2` / GT `alpha3` / `25-28` / `25-29` ordering:** Complete the `25-29` lane-only SSA (`createNonceFiller()`, `PaymentState::line()`, `forgetTransaction()`, `flow-panel.js`, `ErrorSummaryTrait`) and GT (`assets()`, `phpstan.neon`) items *first*, tag/push SSA `1.0.0-alpha2` and GT `1.0.0-alpha3` (or include them in the orchestrator's `25-28` publish wave), and bump `composer.lock` in `25-28` *before* `25-29` Task 1 dispatches `governance-judge.yml` on `main`.
2. **Rewrite Task 2 and Task 3 in `25-28-PLAN.md` to match the orchestrator-gated ruling:** Make Task 1 the only executor task (producing `25-RELEASE.md`), and explicitly mark Task 2/Task 3 as `orchestrator-only` so the executor cannot auto-run Task 3 pushes.
3. **Add automated `<verify>` checks in Task 1 for Addendum requirements:** Check `resources/SOURCES.md` in `repos/safe_governance`, check `repos/safe_governance/composer.json` version constraints, and verify `tests/web3/governance-setup-form.test.ts` (`e3e1831`) is either absent from the PR worktree or doesn't fail without `repos/`.

### 5. Risk Assessment
**HIGH** — Due to the dependency contradiction between deferring SSA `alpha2` / GT `alpha3` past `25-29` while requiring `25-29` to run the live judge from `main`'s built Docker image (which relies on `composer.lock` having SSA `alpha2` / R1–R5 features and `fresh3` commits `25-15`), plus the risk of an executor auto-running Task 3 if `TA-6` is already marked `go`.

---

## 25-29

### 1. Summary
Plan `25-29` has two distinct parts: (a) a large set of lane-only code/test/a11y addenda across `safe_smart_accounts`, `group_treasury`, `safe_governance`, `gas_sponsor`, and `fresh3` (which the addendum allows to run *before* `25-28` completes), and (b) Tasks 1–3, which dispatch `.github/workflows/governance-judge.yml` on live Ethereum Sepolia after `25-28` merges, independently verify on-chain receipts and GraphQL state into `25-JUDGE.md`, and compile `25-THREAT-ROWS.md` and `25-VALIDATION.md`.

### 2. Strengths
- **Strong secret scoping in `.github/workflows/governance-judge.yml`:**
  - Verified directly in `.github/workflows/governance-judge.yml:49-50` (`if: github.ref == 'refs/heads/main'`), lines `54-62` (strict regex validation on `inputs.relayer_repo` and `inputs.relayer_sha`, preventing command injection via workflow inputs), lines `104-105` (`SPONSOR_RELAYER_PRIVATE_KEY_CI` scoped only to the `Start the site and the relayer` step), and lines `159-162` (`SYNPRESS_SEED_PHRASE` scoped *only* to `Build the wallet's MetaMask profile (accounts 1 to 3)` and absent from the `Governance judge` step at lines `180-188`, matching the `25-27 Q1 (b)` ruling).
  - Dynamically generated credentials (`$token` at line `111` and `$login` at line `172`) are masked with `::add-mask::` before being written to `$GITHUB_ENV` or stdout.
- **Independent verification of live judge claims (TM-149):** Task 2 (`25-29-PLAN.md`) does not trust the CI job summary alone; it re-reads `eth_getTransactionReceipt`, `ExecutionFromModuleSuccess`, `isWearerOfHat(Safe, top hat)`, ENS ownership, voter ETH balance (`0`), and Snapshot hub GraphQL directly from `desktop-dev`.
- **Relayer spend cap and simulation safety in `gas-sponsor-relayer`:**
  - `repos/gas-sponsor-relayer/src/sends/safeExec.js:75-79` enforces `gasPrice === 0n`, `gasToken === zeroAddress`, `refundReceiver === zeroAddress`, registration (`isRegistered`), and allowlist checks before any RPC call.
  - `repos/gas-sponsor-relayer/src/sends/safeExec.js:106-125` reserves `gasLimit * fees.maxFeePerGas` against the cap *synchronously* (`repos/gas-sponsor-relayer/src/cap.js:101-130`) before running `publicClient.call` simulation and `queue.enqueue`, releasing the reservation on simulation or enqueue failure (`safeExec.js:119,124,137` and `pipeline.js:60`).

### 3. Concerns

- **[HIGH] Unplanned Scope Overload in `25-29` Addenda Without Corresponding Tasks, `<files_modified>`, or `<verify>` Blocks**
  - **Evidence:** `25-29-PLAN.md` frontmatter lists only 3 markdown files in `files_modified` (`25-JUDGE.md`, `25-THREAT-ROWS.md`, `25-VALIDATION.md`) and 3 tasks (Task 1: Dispatch judge, Task 2: Independent receipt reads, Task 3: Threat rows & validation map). However, the 6 Addenda appended to `25-29-PLAN.md` add **over 20 distinct code and test deliverables** across 5 repositories:
    - SSA: `createNonceFiller()` proven status-0 revert handling (`repos/safe_smart_accounts/src/Service/SafeTransactionService.php:295-304`), `PaymentState::line()` fallback for proven-revert rows, `forgetTransaction()` across 6 KV collections, `'sponsored'` panel kind in `flow-panel.js` and `SafeUi::panelSteps()`, `ErrorSummaryTrait` duplicate error summary suppression, `safe-short-id.html.twig` and `SafeUi::updatedStamp` F5 fix.
    - GT: switch to `assets()`, `phpstan.neon`, shared route guard test.
    - `safe_governance`: friendly paused page at `/votes/new`, T6 last-known/never-read fund-holds-less alert variants, caching relayer `GET /status` (30s TTL) and per-request chain reads, `SetupRunner` queueing existing linked-wallet members on setup ready (`25-27 Q2 (a)`), F3/F4/F7/F8–F12/F14 a11y fixes, 320px reflow, withdraw dialog axe scan, V1/V6 default-network test banner without fund, V1 paused text, `showError` role="alert" removal.
    - `gas_sponsor`: `GasSponsorDates::relative()` F5 fix, shared route guard test.
  - **Mechanism:** Because none of these 20+ code items appear in `<tasks>` or have `<verify>` commands in `25-29-PLAN.md`, an executor running `25-29` can pass all 3 `<verify>` blocks in `25-29-PLAN.md` without verifying (or even completing) the addendum items, or will blow past the `60,000` token estimate (`estimate.tokens: 60000`, `confidence: low`). Furthermore, all of those code changes must be committed, pushed, and baked into the repositories/images in `25-28` *before* `25-29` Task 1 dispatches the live judge on GitHub `main`.

- **[HIGH] Member Forced to Pay Gas When Relayer Status Cache Is Cold (`PaymentView::covered()` Fallback)**
  - **Evidence:** `repos/safe_smart_accounts/src/Ui/PaymentView.php:768-805`:
    ```php
    private function sponsored(array $context, SafeAccountInterface $safe, ?SafeNetworkInterface $network): bool {
      return $context['audience'] === 'group'
        && $this->sponsor !== NULL
        && $this->configFactory?->get('safe_smart_accounts.settings')->get('sponsored_execution') === TRUE
        && $this->covered($safe, $network);
    }
    ```
    And lines `780-791`:
    ```php
    // With no status read yet, or one that can't be read, the fund counts as not covered and the
    // page keeps the wallet send, which always works.
    $stored = $this->stateStore->get(NetworkFeeAccountController::LAST_STATUS_KEY);
    if (!is_array($stored) || !is_array($stored['status'] ?? NULL)) {
      return FALSE;
    }
    ```
    And `repos/safe_smart_accounts/js/transaction-manager.js:397-409`: when `isSponsored()` is false, clicking send falls through to `panel.setState(1)` and `protocolKit.executeTransaction(safeTx)` using the user's browser wallet to pay gas.
  - **Mechanism:** On a freshly installed or newly registered group (such as during the CI judge run or right after voting setup completes), if `NetworkFeeAccountController::LAST_STATUS_KEY` in Drupal State has not yet been populated (or was populated *before* the group's Safe was registered with the relayer, and is cached), `PaymentView::covered()` returns `FALSE`. Instead of refreshing the relayer status or showing a relayer-unavailable notice, `PaymentView` silently downgrades the group payment button to a non-sponsored wallet send (`isSponsored() === false`), prompting the member/organizer's wallet to pay Sepolia ETH gas (violating D-09 / Criterion 5 if triggered by a zero-ETH member, or causing unexpected wallet gas prompts).

- **[MEDIUM] `SafeTransactionService::createNonceFiller()` Currently Ignores Proven Status-0 Reverts**
  - **Evidence:** `repos/safe_smart_accounts/src/Service/SafeTransactionService.php:295-304`:
    ```php
    $held = $storage->getQuery()
      ->accessCheck(FALSE)
      ->condition('safe_account', $safe_account->id())
      ->condition('nonce', $nonce)
      ->condition('status', 'cancelled', '<>')
      ->range(0, 1)
      ->execute();
    if ($later === [] || $held !== []) {
      return NULL;
    }
    ```
  - **Mechanism:** As noted in the `25-29` Addendum ("SSA nonce questions, answer 3"), a transaction at nonce `N` that reverted on-chain with `status: 0` has entity `status = 'failed'` (not `'cancelled'`). Because `'failed' <> 'cancelled'`, `$held` is non-empty and `createNonceFiller()` returns `NULL`, permanently wedging nonce `N+1` unless the addendum change is implemented and shipped in SSA `alpha2` *before* `25-28` / `25-29` live execution. Note also: if a transaction reverted on-chain *inside* `Safe.execTransaction` (where `execTransaction` returned `false` with outer receipt `status = 1`, vs outer transaction revert with `status = 0`), the Safe nonce on-chain *was* incremented if outer `status = 1`, whereas if outer `status = 0` (e.g., `GS025` or out-of-gas), the Safe's on-chain nonce was *not* incremented. The implementation of the addendum must ensure `execution_reverted` only creates a nonce filler when the Safe's on-chain nonce was *not* consumed (outer receipt `status == 0`).

- **[MEDIUM] Relayer Queue `send_stuck` Doesn't Release or Reconcile Cap Reservation If Never Mined**
  - **Evidence:** `repos/gas-sponsor-relayer/src/queue.js:189-194`:
    ```javascript
    if (row.attempts >= maxBumps) {
      db.updatePending(row.id, { ...row, status: 'stuck' });
      events.add('send_stuck', ...);
      ...
      continue;
    }
    ```
    And `repos/gas-sponsor-relayer/src/queue.js:142-151`: in `reconcile()`, if `row.nonce < latest` and no receipt is found among `row.hashes`, the row is marked `status: 'replaced'`, without calling `cap.release({ id: row.spendId })`.
  - **Mechanism:** When a transaction is marked `replaced` (in `reconcile()`) or remains `stuck` without mining, its pessimistic reservation (`gasLimit * maxFeePerGas + value`) remains in the `spend` table for 24 hours / the rest of the UTC month (`repos/gas-sponsor-relayer/src/cap.js:75-80`), reducing available daily/monthly cap even though no gas was spent by that row. (Low impact on testnet unless multiple sends get stuck/replaced near the 0.05 ETH daily cap).

- **[LOW] `25-29` Task 2 `<verify>` Regex for Zero Balance Is Overly Permissive**
  - **Evidence:** `25-29-PLAN.md` Task 2 `<verify>` checks `grep -qE 'balance[^0-9]*\b0\b' $F`.
  - **Mechanism:** A line like `balance: 0.05 ETH` matches `balance[^0-9]*\b0\b` because `0` is followed by `.` (a word boundary `\b` matches between `0` and `.`)! Thus, even if the voter's balance was `0.05` ETH instead of `0` wei, `grep -qE 'balance[^0-9]*\b0\b'` will pass.

### 4. Suggestions
1. **Split `25-29` into a code-completion plan (`25-28a` or pre-`25-28` tasks) and the live-judge plan (`25-29`):** Move all 20+ lane-only addendum code/test/a11y items into explicit tasks with `<files_modified>` and `<verify>` commands that run *before* `25-28` creates `25-RELEASE.md` and tags SSA `alpha2` / GT `alpha3`.
2. **Tighten Task 2's zero-balance `<verify>` regex in `25-29-PLAN.md`:** Replace `grep -qE 'balance[^0-9]*\b0\b'` with a pattern that rejects decimals, e.g., `grep -qE 'balance[^0-9]*0( wei| ETH)?($|[^.0-9])'`.
3. **Ensure `LAST_STATUS_KEY` is populated on group registration:** Verify that when `SetupRunner` registers a Group Safe with the relayer (`POST /register`), `gas_sponsor`'s cached status (`NetworkFeeAccountController::LAST_STATUS_KEY`) is either immediately refreshed or invalidated+fetched so `PaymentView::covered()` does not return `FALSE` on the first group payment.

### 5. Risk Assessment
**HIGH** — Because `25-29` has 20+ critical code, nonce-filler, and accessibility fixes tacked on via un-tasked addenda that must actually land in the module repos *before* `25-28` publishes the code and builds the CI judge image.

---

## Cross-Plan Summary & Open Questions

### Cross-Plan Sequencing Risk
The primary structural risk across `25-28` and `25-29` is an **inversion of the build/publish/test pipeline**:
1. `25-29`'s addenda contain required code changes in `safe_smart_accounts` (required before SSA `1.0.0-alpha2` can be tagged), `group_treasury` (for `1.0.0-alpha3`), `safe_governance`, `gas_sponsor`, and `fresh3`.
2. `25-28`'s HOLD list (`25-28-PLAN.md` Addendum §2) explicitly blocks `safe_governance` publication and `fresh3` commits `25-14`/`25-15` until SSA `1.0.0-alpha2` is tagged and locked in `fresh3/composer.lock`.
3. Yet the updated context states that SSA and GT do *not* publish in `25-28` (shipping after `25-29`), while `25-29` Task 1 dispatches `governance-judge.yml` on GitHub `main` (which builds the container from `fresh3`'s `composer.lock`).

**Recommendation:** Execute all `25-29` lane-only addendum code changes first, include SSA `1.0.0-alpha2` and GT `1.0.0-alpha3` in the orchestrator's `25-28` publish & lock update (or point `fresh3/composer.json` at their `25-governance-requests` commits if testing pre-tag), merge the `fresh3` PR in `25-28`, and then run `25-29` Tasks 1–3 (live Sepolia judge and evidence collection).

### Open Questions (Not Verifiable from Excerpts Alone)
1. **Does `SetupRunner` or `POST /register` warm `NetworkFeeAccountController::LAST_STATUS_KEY`?** (`repos/safe_smart_accounts/src/Ui/PaymentView.php:788` reads `LAST_STATUS_KEY` from State without a live fallback; `safe_governance` and `gas_sponsor` registration code is not in the excerpts.)
2. **How does `safe_smart_accounts.execution_reverted` distinguish outer tx reverts (`status == 0`, Safe nonce not consumed) from inner Safe execution failures (`ExecutionFailure` event with outer `status == 1`, Safe nonce consumed)?** (`ReceiptStatusUpdater` / `PaymentState.php` around line 231 are not in the excerpts; creating a nonce filler at `N` is only valid when the Safe's on-chain nonce `N` was not consumed.)
3. **Has `tests/web3/governance-setup-form.test.ts` (`25-17`, commit `e3e1831`) already been moved into `repos/safe_governance` on the lane branch?** (Referenced in `25-28-PLAN.md` Addendum §2 as a hold condition; current file tree not in excerpts.)


## Consensus and disposition (round 1)
**Both reviewers raised the same HIGHs:**
- the release dependency cycle (25-28);
- 25-28 Tasks 2 and 3 contradicting the gated go;
- 25-29's addendum code with no tasks or verifies, so 25-29 has to be split;
- a member paying gas when coverage is unknown (SSA PaymentView::covered).

Codex alone found the relayer cap holes on fee bumps and uncertain broadcasts.

**Orchestrator rulings (25-ORCH-INBOX.md):**
- A, fix the relayer cap test-first: in progress.
- B, the no-user-gas fix in SSA: 25-29(i).
- C, the release order: in the 25-28 addendum.
- 25-29 is split into (i) and (ii).
- The rest is folded into the 25-28 and 25-29 addenda.

**Argon-only items:**
- MEDIUM: queue rows marked `stuck`, or `replaced` in reconcile(), keep their cap reservation. This over-counts and is conservative. Passed to fix A to settle the reservation lifecycle, never releasing while a broadcast could still mine.
- LOW: 25-29 Task 2's zero-balance regex matches "0.05". Folded into 25-29: exact wei.
- Open Q1: the status cache is warmed after registration by `StatusMemory::remember()` (25-19 ruling 4), but fix B still covers a cold or malformed cache.
- Open Q2: SSA keys the revert record on receipt status 0x0 only; an ExecutionFailure with status 1 keeps the nonce (ef2b2ee).
- Open Q3: e3e1831's root test is a 25-28 blocker (Codex M5), to be moved into the module before publish.

Round 2 covers the fixes, with both reviewers inline.

## Round 2: relayer fix A (diff 5930f6b..8ce26ac), Codex only (Tom's ruling while Argon is out), 2026-11-09

Codex gpt-6.1-sol, read-only, run with stdin closed. Argon did not run (no quota; a headless permission denial on the attempt).

## Summary

**The fix does not fully close the money-path findings.** I reproduced two paths leaving a live broadcast with **zero reservation and zero pending rows**, plus a cap-accounting gap across time windows.

The initial block-number failure is addressed, ordinary bumps include gas and value, and stuck rows now settle during polling. The missing-bond reclaim change correctly reports zero credit and writes its audit event.

Validation: **92 tests passed** across the six listener-free unit files and 19 listener-free spend-safety tests. The full unit run could not pass here because HTTP tests require localhost listeners, which the sandbox rejects with `listen EPERM`. Additional reproductions used in-memory SQLite and mocked transports; no external network was used. The checkout is unchanged.

## Concerns

1. **HIGH — “Definite refusal” can discard an accepted broadcast.**  
   Evidence: `src/queue.js:54–58`, `src/queue.js:124–129`, `src/chain.js:18`, `src/sends/pipeline.js:59–62`.

   The classifier treats every unrecognized error as refusal. More critically, viem’s fallback transport can hide an earlier uncertain outcome: endpoint A accepts the transaction but loses its response; endpoint B refuses it; only B’s error reaches the queue.

   I reproduced this with the installed viem wallet and mocked HTTP transports. Result: **502, one live broadcast, zero pending rows, zero reserved wei**. A refusal from one endpoint proves nothing about earlier endpoints. `ResponseBodyTooLargeError` is another response-processing failure currently classified as refusal.

2. **HIGH — An initial refusal can delete an accepted fee bump.**  
   Evidence: `src/queue.js:114–129`, `src/queue.js:277–327`.

   The pending row becomes visible before the initial broadcast finishes. `tick()` can bump it while that initial RPC remains outstanding. If the bump succeeds and the initial RPC subsequently reports refusal, `sendNext()` unconditionally deletes the shared row and its caller releases the reservation.

   I reproduced this by delaying the initial response, advancing 12 blocks, accepting the replacement, then rejecting the original with `replacement transaction underpriced`. Result: **one live replacement, zero pending rows, zero reserved wei**. The enqueue serialization does not serialize polling against the initial broadcast.

3. **HIGH — Outstanding reservations and bump increases disappear from current cap windows.**  
   Evidence: `src/cap.js:71–80`, `src/cap.js:142–149`, `src/cap.js:161–165`.

   Reservations retain their original timestamp, even while unresolved. Once that timestamp leaves a window, its liability stops counting. `extend()` checks the increase against current spend but writes it back to the old, excluded entry.

   Reproduction with both caps at 1,200 wei: reserve 1,000 before the boundary; advance beyond the day and month boundaries; reserve another 1,000; extend the old reservation to 1,200; reserve another 200. Everything succeeds. Current accounting shows 1,200 while the old live liability adds another 1,200. Settlement also preserves the old timestamp.

   This defeats a strict cap on actual spending within the day or month. The broader aging behavior predates this diff; the new extension logic preserves the gap.

4. **HIGH — Twelve-block nonce advancement does not prove another transaction mined.**  
   Evidence: `src/queue.js:62–65`, `src/queue.js:174–201`, `src/queue.js:163–165`, `src/queue.js:281`.

   Receipt absence and historical nonce advancement are separate observations. A stale receipt index can return genuine “not found” while a healthier endpoint supplies the advanced historical nonce. Twelve blocks do not establish consistency between them, identify the consuming transaction, or establish finality.

   I reproduced an own transaction being marked `replaced` with zero spend when its receipt lookup lagged. When the receipt later recovered, polling ignored the replaced row, so its actual cost remained unrecorded. The release rule is therefore conditional on assumptions the implementation does not verify.

5. **MEDIUM — Post-broadcast failures still invite caller retries.**  
   Evidence: `src/sends/safeExec.js:141–143`, `src/server.js:273–275`, `src/sends/pipeline.js:64–66`, `src/sends/reality.js:95–103`.

   Moving bookkeeping outside the release catch correctly preserves funds. However, `recordSend()` failure now returns **500** for safe-exec, and Reality’s guard returns **502 `read_failed`**, despite a live transaction. Neither response supplies its hash. A caller retry can enqueue another sponsored transaction at a fresh nonce.

   Normal reconciliation deliberately broadcasts again, but deterministic signing preserves the same hash and nonce; those broadcasts cannot both execute on one canonical chain. Separate HTTP retries can create additional transactions and gas costs. Safe nonce checks can prevent duplicate Safe execution while still allowing wasted gas.

   Returning **202 for uncertain broadcasts is appropriate** under the orchestrator’s ruling; it must mean “tracked, outcome unresolved.”

6. **MEDIUM — A broadcast that never arrived can remain unresolved indefinitely.**  
   Evidence: `src/queue.js:191–203`, `src/queue.js:248`, `src/queue.js:297–324`.

   There is no bounded recovery when receipts remain absent and the nonce remains unused. Repeated refusals can leave the row pending indefinitely; exhausted bumps produce `stuck`, which polling no longer resends and restart reconciliation excludes.

   The reservation entry can remain forever, although its effective cap charge eventually ages out as described above. Releasing merely because time elapsed would violate the uncertainty ruling.

7. **MEDIUM — The tests cover useful cases but miss the failing boundaries.**  
   Evidence: `test/unit/spend-safety.test.js:38–83`, `:93–129`, `:175–194`, `:197–215`, `:286–325`.

   These tests are meaningful: they exercise real accounting and queue code, and one checks actual viem signing. They do not model fallback outcome history, an outstanding initial RPC racing a bump, aged reservations, month-limited bumps, or inconsistent receipt/nonce observations. The post-broadcast bookkeeping tests assert retained funds but omit response and retry behavior.

   The claimed **17 mutation failures remain unverified**; no reproducible mutation runner or report was present in the reviewed files.

## Suggestions

- Default unfamiliar broadcast errors to uncertainty. Preserve uncertainty across fallback attempts; a later refusal must not erase it.
- Serialize initial broadcasts and replacements per row, and prevent an initial response from deleting newer broadcast state.
- Count unresolved liabilities in current cap checks; persist bump increases in the windows against which they were checked.
- Before releasing, identify the canonical nonce-consuming transaction and establish suitable finality. Treat conflicting RPC observations as unresolved.
- Make post-broadcast responses recoverable by hash or request identifier, with retry deduplication.
- Add the reproduced cases, value-bearing/month-boundary bumps, indefinite uncertainty, and API retry tests. Provide the mutation commands and results.

## Verdict

**FAIL** — live broadcasts can still lose both tracking and reservations, and the day/month cap guarantee remains incomplete.

## Round 3: relayer fix round 2 (5930f6b..b2da56e), Codex gate, 2026-11-09

Codex (read-only, stdin closed). The Gemini Flash extra pass produced nothing: it asked for a 'command' tool and headless agy denied it, even though the material was inline.

## Summary

**The fix still has money-path failures.**

| Round-2 HIGH | Assessment |
|---|---|
| 1. Refusal drops a live broadcast | **Closed for the reported mechanism.** Broadcasting uses one endpoint without retries; unknown errors retain the row. |
| 2. Initial refusal deletes an accepted bump | **Closed for the original race.** The first broadcast holds the row, and deletion checks that it remains untouched. |
| 3. Liabilities age out of cap windows | **Closed for ordinary unresolved rows.** Open reservations and bump increases count in both current windows. Other cap bypasses remain below. |
| 4. Release lacks consuming-transaction proof | **Not fully closed.** The search works against consistent canonical reads, but conflicting block identities can still release a reservation. |

Verification: the full in-process run discovered **225 tests: 167 passed, 53 failed, 5 cancelled**, with localhost listeners denied by the sandbox (`listen EPERM`). A focused run of **36 broadcast, serialization, cap-window, and proof tests passed**. I cannot confirm the claimed clean 225-test run here.

I inspected the mutation runner but did not execute it because it modifies source files. The 38/38 claim remains unverified. No files changed; no external network was used.

## Concerns

1. **HIGH — Interrupted settlement becomes uncharged spend at boot.**

   Evidence: [src/queue.js:201](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:201), [src/queue.js:344](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:344), [src/queue.js:405](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:405).

   `settle()` commits `status = mined` before recording the actual spend. A process interruption or failed spend write leaves a mined row with an open reservation. `releaseOrphans()` protects only `pending` and `stuck` rows, so it releases that reservation. Neither reconciliation nor polling revisits the mined row.

   **Reproduced in memory:** a 1,000-wei reservation remained after an injected settlement failure; boot released it; subsequent reconciliation left spend at zero and allowed another 1,000-wei reservation.

   Thus boot recovery is unsafe even when a send row exists. A reorg can additionally make that broadcast live again.

2. **HIGH — An unfinalized receipt permanently reduces the reservation.**

   Evidence: [src/queue.js:286](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:286), [src/cap.js:179](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/cap.js:179), [src/queue.js:405](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:405).

   The ordinary receipt path settles immediately, without finality, and mined rows then disappear from reconciliation. If that receipt is orphaned, the transaction can return to the mempool and later mine with a higher effective price or gas usage. Its maximum liability is no longer reserved.

   **Reproduced:** with both caps at 1,000, a transaction reserving 1,000 settled for 100. A second reservation of 900 fitted. Removing the first receipt left **1,900 of live maximum liability charged as 1,000**. A later, more expensive receipt for the first transaction was ignored.

   This inherited behavior defeats the stronger cap guarantee despite the corrected window accounting.

3. **HIGH — The finalized proof accepts contradictory block identities.**

   Evidence: [src/queue.js:239](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:239), [src/queue.js:267](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:267).

   The proof discards the finalized block’s hash. The consuming-block read checks its number, sender, nonce, and exactly-one-match condition, but does not bind that block to the finalized block identity. Transaction block metadata and the own receipt’s block identity are also unchecked.

   **Reproduced:** the same proof client returned finalized block 105 with hash A containing the send’s own hash, then returned block 105 with hash B containing another transaction at the same nonce. The queue marked the send `replaced` and released its reservation.

   One URL can still return inconsistent cached/backend views. This directly violates the ruling that conflicting reads must leave the row unresolved. A later receipt may reverse the release, but intervening sends can already have spent the freed capacity.

   The binary search itself is correct for monotonic nonce counts on a coherent canonical chain. Missing history, no matching transaction, and multiple matches fail closed. Those properties do not establish block identity.

4. **HIGH — Base fees remain outside the cap accounting.**

   Evidence: [config/networks.json:40](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/config/networks.json:40), [src/sends/pipeline.js:41](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/sends/pipeline.js:41), [src/queue.js:443](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:443), [src/cap.js:180](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/cap.js:180).

   Base Sepolia is supported, but reservations and settlement account only for execution gas and value. Additional L1 data fees are omitted. The installed viem implementation explicitly computes total OP Stack fees as L1 fee plus operator fee plus execution fee: [estimateTotalFee.js:31](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/node_modules/viem/_esm/op-stack/actions/estimateTotalFee.js:31).

   Consequently, actual wallet spending can exceed either cap even without crashes or inconsistent reads. This is inherited, but remains within the requested money-path guarantee.

5. **MEDIUM — Reusing a stuck nonce lets callers accept another send’s receipt.**

   Evidence: [src/db.js:190](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/db.js:190), [src/sends/pipeline.js:80](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/sends/pipeline.js:80), [src/sends/ens.js:147](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/sends/ens.js:147).

   Nonce allocation excludes `stuck` rows. If the node forgets such a transaction, a different request can receive its nonce. Both waiters locate transactions by chain and nonce, then use the newest row’s hashes.

   **Reproduced:** distinct sends A and B received nonce 5; `waitMined(A)` returned B’s successful receipt. ENS or reclaim can therefore advance after an unrelated transaction, while A remains unresolved.

   Identical rebroadcasts and fee replacements cannot both execute canonically at one nonce. However, caller-level exactly-once behavior is not established; wrong completion signals and retries can create additional sends.

## Suggestions

- Commit settlement, ledger changes, and terminal status atomically. Treat an open reservation attached to a mined row as an inconsistency to recover, not an orphan to release.
- Retain maximum liability until own-transaction finality, or implement provisional settlement with reorg recovery.
- Preserve finalized block identity and validate consuming-block, transaction, and receipt consistency before releasing funds.
- Include chain-specific fees in reservations, replacements, and settlement.
- Include stuck rows in nonce allocation and bind waiters to the original send’s row/hash.
- Add these reproductions to the tests and mutation set; rerun the complete suite in an environment permitting its local HTTP fixtures.

## Verdict

**FAIL** — the original refusal and first-broadcast races are addressed, but crash recovery, reorg handling, and proof consistency still permit unsafe reservation release or cap undercounting.

## Round 4: relayer round-3 fix commits (b2da56e..0b98df8), 2026-11-09

### Codex (the gate)

## Summary

**Two HIGHs and two MEDIUMs remain.** Reviewed `b2da56e..0b98df8`; checkout unchanged, no external network used, no mutation run.

| Round-3 finding | Assessment |
|---|---|
| #1 Interrupted settlement / boot release | Closed: settlement and replacement are atomic; boot preserves row-held open reservations. |
| #2 Unfinalized receipt reduces reservation | Closed for coherent receipt/reorg evidence: confirming holds the whole maximum. Evidence validation remains incomplete below. |
| #3 Contradictory block identities | Partially closed: the consuming-transaction proof checks identities, but receipt-driven settlement bypasses those checks. |
| #4 Base Sepolia fees outside cap | Partially closed: new submissions are refused, but persisted sends still broadcast. |
| #5 Stuck nonces / waiter binding | Closed: nonce allocation includes stuck and confirming rows; waiters select hashes through their original hash. |

The unit suite discovered **267 tests: 206 passed, 56 failed, 5 cancelled**. Failures were sandbox restrictions: loopback listeners denied with `EPERM`, temporary-directory writes denied with `EROFS`, and resulting hook cancellations. Separately, 20 atomic-settlement/nonce/proof tests and 13 non-HTTP finality tests passed.

## Concerns

1. **HIGH — INTRODUCED: receipt-driven settlement bypasses round-3 #3’s transaction/receipt binding.**  
   [src/queue.js:397](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:397), [src/queue.js:434](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:434)

   `seen()` enters `confirming` from a receipt. `confirm()` establishes that the receipt names a block on the finalized chain, but never establishes that this block contains the transaction. The transaction/block/receipt comparisons in `consumer()` are bypassed.

   In-memory reproduction: the own transaction was in finalized block 103, while its receipt incorrectly named canonical block 104. The queue marked it mined, reduced a 1,000-wei reservation to the receipt’s claimed 1 wei, and accepted another 999-wei reservation. Contradictory transaction/receipt evidence should remain unresolved.

   Additionally, `findReceipt()` does not validate the returned `transactionHash` against the requested hash; `seen()` follows that returned identity. An unrelated receipt can therefore settle this row.

   **Classification:** INTRODUCED under the breaker rule because the new confirmation path makes the round-3 #3 fix ineffective.

2. **HIGH — INTRODUCED: unsponsored chains still rebroadcast and fee-bump persisted sends.**  
   [src/queue.js:568](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:568), [src/queue.js:618](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:618)

   The sponsorship check protects `sendNext()`, but neither boot reconciliation nor fee-bump broadcasting checks `clients.sponsored`. Existing Base Sepolia rows survive the upgrade and retain a wallet client.

   Reproduction with a persisted row followed by `sponsored: false`: reconciliation broadcast it again; polling also broadcast a replacement and increased the execution-only reservation from 1,000 to 1,200 wei. Those broadcasts can incur the excluded L1/operator fees.

   **Classification:** INTRODUCED under the breaker rule because the round-3 #4 shutdown leaves these broadcast paths enabled.

3. **MEDIUM — INTRODUCED: cache eviction prevents sufficiently old proofs from ever completing.**  
   [src/queue.js:292](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:292), [src/queue.js:336](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:336)

   Walk progress exists only in the block cache. Once it exceeds 50,000 entries, the next pass discards everything and starts again from finalized.

   A 51,000-block proof remained pending after 202 passes. Pass 196 had cached 50,176 ancestors; pass 197 reset that progress. This repeats indefinitely, preventing settlement or release and potentially exhausting sponsorship capacity. It fails closed financially.

4. **MEDIUM — INTRODUCED: a wrong-height response permanently poisons the ancestor cache.**  
   [src/queue.js:318](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:318)

   `parentOf()` caches the response before checking its expected height. A mismatched height throws, but the invalid entry remains. Subsequent passes reuse it without retrying the endpoint.

   Reproduction: after one wrong-height answer, restoring correct responses and polling repeatedly left the row pending; only one by-hash request occurred. Related walks through that ancestor also remain blocked until cache replacement or restart.

## Suggestions

- Apply transaction membership and transaction/receipt block binding to **every** settlement path; validate each receipt against the hash requested.
- Gate rebroadcasts and replacements on sponsorship status while continuing read-only reconciliation and retaining existing reservations.
- Preserve resumable walk progress across cache eviction.
- Validate block height before caching; discard invalid entries.
- Add regressions for the four reproduced cases.

## Verdict

**FAIL.** Atomic settlement, reservation retention through ordinary reorgs, and boot ownership recovery are sound. The remaining HIGHs leave contradictory-evidence settlement and unsponsored-chain broadcasts possible. I found no additional introduced path to a broadcast without a row/reservation or an unintended second logical send.

### Gemini 3.8 Flash high (extra pass, inline, no tools)

### Summary

The relayer money-path fix commits (`b2da56e..0b98df8`) cleanly and comprehensively address all findings from Round 3 (Codex):
- **HIGH 1 (Interrupted settlement / orphan release): Closed.** `settle` and `replace` now execute pending-status updates and ledger changes atomically inside `db.atomically`. Boot recovery (`releaseOrphans`) no longer releases reservations held by mined/replaced rows; instead, it recovers those rows back to `pending` with `send_recovered` so they can re-verify and settle or release through the proof client. Open reservations without any pending row are released.
- **HIGH 2 (Unfinalized receipt premature reservation reduction): Closed.** Receipts for a send's own hashes no longer settle immediately. They transition the send to the new `confirming` status via `markConfirming`, keeping the full reservation open. Only when the receipt's block is finalized and proven on the finalized chain does `settle` atomically convert the reservation to real cost. If a reorg occurs, `reorged` safely returns the row to `pending` with its maximum reservation held.
- **HIGH 3 (Contradictory block identities / block-105): Closed.** `finalized()` pins the finalized block hash per pass. `onFinalChain` follows parent hashes down from the pinned finalized block to the target block. In `consumer`, the transaction (`t.blockHash`), receipt (`receipt.blockHash`), and target block are bound together, and `block.hash` must be on the finalized chain. Any mismatch leaves the send unresolved.
- **HIGH 4 (Base Sepolia L1 data fee outside cap): Closed.** Base Sepolia sends are rejected upfront with HTTP 503 `chain_not_sponsored` (`NOT_SPONSORED`) across all entrypoints (`pipeline`, `ens`, `reality`, `safeExec`, and `sendNext`) before any estimate, reservation, or signing.
- **MEDIUM 5 (Stuck nonce reuse & waiter binding): Closed.** `maxPendingNonce` now queries `status IN ('pending', 'stuck', 'confirming')`, preventing nonce reuse for stuck or confirming sends. Waiters in `pipeline.js` and `ens.js` bind to `ownHashes(db, sent)` instead of filtering by `chainId` and `nonce`.

No new paths to double sends, over-cap spending, broadcast without a row/reservation, or invalid releases were introduced. The parent-hash walk and its budget/cache boundaries are safe.

---

### Concerns

#### [LOW] Omission of `head` during `reconcile()` leaves `sentBlock` unchanged on reorg
- **Label:** INTRODUCED
- **Location:** [`src/queue.js:553-556`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L553-L556)
- **Mechanism:** In `tick()`, `resolve` is invoked with `block` (the current head), allowing `reorged(row, why, head)` to reset `sentBlock = head` so the bump timer restarts at the reorg point. In `reconcile()`, `resolve` is called as `resolve(publicClient, row, passes.get(row.chainId))`, omitting `head` (which defaults to `null`). If a confirming row is detected as reorged during `reconcile()`, `sentBlock: head ?? row.sentBlock` preserves the send's original `sentBlock`. If `sentBlock` is already older than `bumpAfterBlocks`, the send becomes immediately eligible for a fee bump on the next tick if not re-mined, skipping the intended delay from the reorg block.
- **Impact:** Minimal in practice because `resolve` runs first on the next tick to check for a new receipt before any bump, but passing the current block height in `reconcile` would maintain consistent backoff behavior.

#### [LOW] `releaseOrphans()` does not clear `minedBlockHash` on recovered rows
- **Label:** INTRODUCED
- **Location:** [`src/queue.js:516`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L516)
- **Mechanism:** In `releaseOrphans()`, when a row with status `'mined'` or `'replaced'` is recovered to `'pending'`, `updatePending` is called with:
  ```javascript
  db.updatePending(r.id, { ...r, status: 'pending', consumedBy: null, consumedBlock: null });
  ```
  `minedBlockHash` is not explicitly set to `null`, retaining whatever hash was previously recorded.
- **Impact:** Harmless in execution because a `pending` row is never checked by `confirm` (which only inspects `minedBlockHash` when `status === 'confirming'`), and `markConfirming` overwrites `minedBlockHash` with the fresh receipt's block hash upon discovery. However, clearing it alongside `consumedBy` and `consumedBlock` maintains database hygiene.

---

### Suggestions

1. **Pass current block height into `resolve` in `reconcile()`:**
   In [`src/queue.js:554`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L554), fetch `publicClient.getBlockNumber()` or pass the latest block tag so that reorgs detected at boot or during reconcile properly reset `sentBlock` to the current block.
2. **Clear `minedBlockHash` during boot recovery:**
   In [`src/queue.js:516`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L516), pass `minedBlockHash: null` in the `updatePending` call:
   ```javascript
   db.updatePending(r.id, { ...r, status: 'pending', consumedBy: null, consumedBlock: null, minedBlockHash: null });
   ```
3. **Pre-populate the finalized block in `knownBlocks`:**
   In `proofPass` ([`src/queue.js:311`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L311)), `finalized()` already fetches the finalized block object. Storing `{ number, parentHash: block.parentHash.toLowerCase() }` directly into `blocks` would avoid spending one RPC call and one unit of `walkBudget` when `parentOf` fetches the finalized block by hash on the first step of `onFinalChain`.

---

### Verdict

**PASS WITH FINDINGS**

All round-3 HIGHs (1–4) and MEDIUM 5 are properly closed. The money path is sound: atomic state transitions prevent uncharged spend; `confirming` state protects against reorg-induced spend cap breaches; parent-hash chain verification pins block identity and prevents fork discrepancies; and non-sponsored chains are rejected before reservations or sends occur. The only findings are two minor, non-exploitable LOW observations.

## Round 5: relayer fix round 4 commits (0b98df8..ee8bbf3), 2026-11-09

### Codex (the gate)

## Summary

- **HIGH 1’s settlement bypass is closed:** receipt-driven settlement now requires transaction/block binding and finalized-chain membership.
- **HIGH 2 is closed:** persisted-row rebroadcast and fee bumps check `clients.sponsored`.
- **One INTRODUCED HIGH remains:** the new binding prerequisite can prevent restoring a released reservation, causing a cap undercount.
- No additional introduced path found to contradictory settlement, unsponsored broadcast, or an initial release without proof.

All 12 round-4 tests passed. Broader testing encountered sandbox `EPERM` loopback failures, `EROFS` failures, and an auth-test timeout. Files were unchanged; mutations were not run.

## Concerns

**HIGH — INTRODUCED: failed binding leaves a previously released liability uncounted.**  
Location: [src/queue.js:475](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:475), before reservation restoration in [markConfirming():257](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:257).

For a `replaced` row, the reservation is already released. When its own receipt subsequently appears, `seen()` now returns before `markConfirming()` if the block read fails or the receipt is unbound. Consequently, `reopenSpend()` never executes: the row stays `replaced`, spend stays zero, and another full-cap reservation fits.

This is an introduced regression in the existing late-receipt recovery path. The original release still required proof; the problem is retaining that release after contrary evidence arrives.

Minimal repro using the existing fake:

```js
import {
  CHAIN, receipt, setup, spentDay, tx,
} from './test/helpers/node.js';

const { db, cap, node, queue } =
  setup({ dayWei: 1000n, monthWei: 1000n });

const sent = await queue.enqueue(CHAIN, () => tx(), {
  reservation: cap.reserve(CHAIN, 1000n),
});
node.state.mined.push({
  hash: `0x${'ab'.repeat(32)}`, nonce: 5, block: 103n,
});
node.state.latest = 6;
node.state.block = 111n;
node.state.finalized = 105n;
await queue.tick(); // replaced; reservation released

node.state.receipts[sent.hash] = receipt(sent.hash, 50n, 3n, 108n);
node.state.proofError = (method) => method === 'block';
await queue.tick();

console.log(db.listPending()[0].status, spentDay(cap));
// ee8bbf3: replaced, 0n
cap.reserve(CHAIN, 1000n); // incorrectly succeeds
```

Executed against both revisions:

| Revision | After late receipt and failed block read | Second reservation |
|---|---|---|
| `0b98df8` | `confirming`, 1,000 wei held | Rejected |
| `ee8bbf3` | `replaced`, zero held | Accepted |

**Fix scope: one-function fix in `seen()`.** Atomically restore the released reservation into an unresolved state before the fallible binding read. Keep marking confirming and settling dependent on successful binding.

**Fake-model and fixture assessment:** the two fixture corrections preserve their assertions and supply coherent evidence. However, [test/helpers/node.js:135](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/test/helpers/node.js:135) automatically derives matching block transactions from receipts. Earlier release-reversal tests therefore receive successful binding automatically and miss the regression above. They need a replaced-row case with a failed binding read or missing transaction.

## Verdict

**FAIL** — the original two HIGH mechanisms are closed, but the fix introduces a reproducible cap undercount during release reversal.

### Gemini 3.8 Flash high (extra pass, inline, no tools)

# Round 5 Review: Relayer Fix Round 4 Commits (0b98df8..ee8bbf3)

---

## Summary

The review evaluated commits `0b98df8..ee8bbf3` covering the money-handling paths in [`src/queue.js`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js).

### Answers to Mandatory Questions

1. **Are HIGH 1 and HIGH 2 closed?**
   - **HIGH 1 is CLOSED:**
     - [`findReceipt`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L209-L221) now enforces `same(receipt.transactionHash, hash)`; mismatched receipts are rejected and marked `unclear`.
     - [`proofPass().ownIn(row, receipt)`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L357-L370) establishes cryptographic and structural binding between the transaction, its receipt, and the block:
       1. Validates that `receipt.transactionHash` matches one of `row.hashes`.
       2. Reads the block at `receipt.blockNumber` with `includeTransactions: true`.
       3. Ensures `block.number === height` and compares `block.hash` to `receipt.blockHash` (returning `'moved'` on a reorg).
       4. Checks that `block.transactions` contains exactly one transaction matching `hash`.
       5. Validates that `t.blockHash === block.hash` and `BigInt(t.blockNumber) === height`.
     - [`seen()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L465-L481) requires `ownIn === 'bound'` before marking a send `confirming`.
     - [`confirm()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L426-L458) verifies `where = await proof.ownIn(row, receipt)`: if `'moved'`, triggers `reorged('block_replaced')`; if `'unbound'`, halts without settling (reservation held); if `'bound'`, verifies height against `finalized` and `onFinalChain` before settling.
   - **HIGH 2 is CLOSED:**
     - Rebroadcast in [`reconcile()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L611) is gated by `row.nonce >= pending && clients.sponsored !== false`.
     - Bumping and resending in [`tick()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L658) are gated by `if (clients.sponsored === false) continue`.
     - Together with the existing gate in [`sendNext()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L158), unsponsored chains are strictly read-only: receipts and finality proofs resolve them, but no broadcast or fee bump ever occurs.

2. **Does any commit introduce a path to:**
   - **Settling on contradictory evidence?** No. Settle paths ([`confirm`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L456) and [`consumer`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L497)) require both full transaction-in-block binding and cryptographic ancestor checks down from the pinned finalized block. Any discrepancy aborts settlement and preserves the reservation.
   - **A broadcast on an unsponsored chain?** No. All three broadcast call-sites ([`sendNext`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L158), [`reconcile`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L611), [`tick`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L658)) check `clients.sponsored`.
   - **A reservation released without proof?** No. Reservations are only released via [`replace()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L281-L289) upon finalized proof of replacement, or during [`releaseOrphans()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L549-L568) for reservations lacking a persisted send row.
   - **A cap undercount?** No. Cap reservations are extended prior to fee bumps, settled amounts replace reservations using exact receipt costs, and late-mining sends reopen reservations upon confirmation.

3. **Do fake-model and fixture changes weaken any earlier test?**
   - **No.** Previously, the fake model returned block stubs without transaction objects, allowing tests to pass without verifying transaction-in-block binding. Updating the fake model and fixtures to populate `block.transactions` with matching hashes, block numbers, and block hashes reflects the stricter contract enforced by [`ownIn`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L357-L370). Test rigor is increased, verified by the 91/91 mutation coverage.

4. **Status of MEDIUM and Flash LOW findings:**
   - **MEDIUM 4 closed:** [`parentOf()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L331) now validates `b.number === number` before updating `blocks.set(hash, b)`.
   - **Flash LOW 1 closed:** [`reconcile()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L594-L609) reads the chain head once per chain and passes it to `resolve(..., head)`.
   - **Flash LOW 2 closed:** [`releaseOrphans()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L554) clears `minedBlockHash: null` when restoring orphan rows to `pending`.

---

## Concerns

No INTRODUCED HIGH, MEDIUM, or LOW findings were identified in commits `0b98df8..ee8bbf3`. Below are minor inherited items deferred to future rounds:

### 1. Potential Unhandled TypeError on Malformed Receipt in Inherited Context
- **Severity:** LOW
- **Classification:** INHERITED
- **Location:** [`src/queue.js:437`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L437)
- **Mechanism:** In [`confirm()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L437), the statement `BigInt(receipt.blockNumber) !== height` executes outside a `try/catch` block. If an RPC client were to return a receipt object with `blockNumber: undefined`, `BigInt(undefined)` throws a `TypeError`. In standard viem usage, `receipt.blockNumber` is always defined when a receipt object is present, and this line was inherited unchanged from round 3.

### 2. Upstream Indexer Desync Bumping Delay
- **Severity:** LOW
- **Classification:** INHERITED
- **Location:** [`src/queue.js:475`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L475) & [`src/queue.js:655`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L655)
- **Mechanism:** If `publicClient` finds a receipt for an unconfirmed fork while `proofClient` lacks the block or transaction, [`seen()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L475) returns `'seen'`. In [`tick()`](file:///home/dev/Code/localnodes/fresh3-work/src/queue.js#L655), `resolve()` returning `'seen'` causes the loop to `continue`, suppressing fee bumps during that tick. This is intentional to prevent premature bumping while endpoints synchronize, but an indefinitely desynchronized `publicClient` could stall bumps until the receipt clears.

---

## Verdict

**PASS**

## Round 5 targeted re-check: relayer seen() fix (ee8bbf3..3f075c8), 2026-11-11

### Codex (the gate): PASS WITH FINDINGS

## Summary

The round-5 HIGH is closed for the reported case. At [src/queue.js:467](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:467), the reservation and all bump increases are reopened atomically before the fallible proof reads. Unbound or unreadable receipts leave the row pending with its full reservation held.

**Question 1 is sound under the finalized-proof trust model.** A later release requires a fresh `proof.consumer()` result, including finalized-chain binding. Receipt absence or lookup failure alone cannot release funds. I reproduced both outcomes: a valid consumer proof releases again; an unavailable proof keeps 1,000 held.

I found no introduced unproven release or cap undercount. The `fakeNode` changes strengthen binding coverage; no existing test assertion was weakened.

Validation: 68 tests passed across seven relevant unit files; three HTTP tests failed because the sandbox denies local listening (`EPERM`). The full 283-test result was not independently confirmed. No files changed.

## Concerns

- **MEDIUM — INHERITED — [src/queue.js:445](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/src/queue.js:445): contradictory finalized evidence can still settle.** Confirmation checks the own receipt’s binding and finalized ancestry without reconciling the earlier finalized consumer proof. With OTHER consuming nonce 5 at block 103, then own-hash inclusion at block 108 on that same chain, both `ee8bbf3` and `3f075c8` settle. The new “coherent” test retains this impossible nonce history. This is an inherited limitation under inconsistent RPC evidence, not a newly demonstrated valid-chain cap exploit.

- **LOW — INHERITED — [test/helpers/node.js:78](/home/dev/Code/localnodes/fresh3-p25/repos/gas-sponsor-relayer/test/helpers/node.js:78): legacy receipt-derived binding remains.** `fakeNode` now requires explicit inclusion, but the older `finalBlocks()` helper still constructs block transactions from receipts. The no-inference guarantee therefore does not cover every test fake.

## Verdict

**PASS WITH FINDINGS** — the reported HIGH is fixed; the concerns above are inherited.

### Gemini 3.8 Flash high (extra pass, inline, no tools)

# Targeted Re-Check: Relayer Round-5 Fix (`ee8bbf3..3f075c8`)

---

### Summary

1. **Is the round-5 HIGH closed?**
   **Yes.** In `seen()`, when `row.status === 'replaced'`, `db.reopenSpend(row.spendId)` and `db.updatePending(..., { status: 'pending', ... })` execute atomically at the very beginning of the function within `db.atomically`, **strictly before** any fallible reads (`proof.reader.getTransactionReceipt` or `proof.ownIn`). If subsequent reads throw or find an unbound receipt, the reservation is already re-held and the row is already `pending`. The vulnerability where a failed read left the row in `replaced` with `0` held is fully eliminated.

2. **Judgment of Executor's Question 1 (Soundness & Cap Count):**
   **Sound; it cannot undercount the cap.**
   When `resolve()` runs `proof.consumer(row)` on the now-pending row after a late receipt lookup fails or disappears:
   - `proof.consumer()` searches exclusively in blocks proven to be ancestors of the pinned `finalized` block on the canonical chain (`lo <= finalized.number` and `onFinalChain(lo, block.hash)`).
   - Under EVM consensus rules, an account nonce can only be consumed once on the canonical chain. Because another transaction took that nonce in a finalized block, the relayer's own transaction cannot execute on the canonical chain under any circumstances.
   - Therefore, the late receipt on the read client was definitively non-canonical (e.g. from an orphaned fork or a stale node cache). The own transaction never executed and will never cost any gas on the canonical chain.
   - Transitioning back to `replaced` and calling `cap.release({ id: row.spendId })` accurately reflects reality. Zero funds were spent on-chain by this send, so releasing its reservation does not undercount the cap.

3. **Does anything here introduce settling on contradictory evidence, an unproven release or a cap undercount?**
   **No.**
   - **Settling:** `markConfirming()` requires `proof.ownIn(row, receipt) === 'bound'`, and settlement requires `confirm()` to verify `onFinalChain()`. No unproven or contradictory receipt can settle.
   - **Release:** The only release paths are `replace()` (requiring finalized proof from `consumer()`) and `releaseOrphans()` (boot-time sweep of sends with no database row).
   - **Cap Undercount:** Because the reservation is re-held prior to any receipt inspection, the cap ledger holds the full reservation during any period of ambiguity.

4. **Does the fake change weaken any test?**
   **No.**
   In commit `69fa036`, removing automatic block transaction derivation from receipts in the fake decouples receipt presence from block inclusion. Previously, registering a receipt automatically populated `block.transactions`, artificially guaranteeing that every receipt was bound to its block. Requiring explicit binding (`inBlock`) restores realistic node behavior and allows tests to simulate unbound receipts and node synchronization discrepancies. The mutation suite caught 92/92 mutations (including M92).

---

### Detailed Analysis

#### 1. Resolution of Round-5 HIGH
In commit `25d148f`:
```javascript
async function seen(row, found, proof, head) {
  if (row.status === 'replaced') {
    db.atomically(() => {
      if (row.spendId !== null) db.reopenSpend(row.spendId);
      db.updatePending(row.id, { ...row, status: 'pending', consumedBy: null, consumedBlock: null, minedBlockHash: null, sentBlock: head ?? row.sentBlock });
      db.insertEvent({ kind: 'send_release_reversed', chainId: row.chainId, detail: { nonce: row.nonce, hash: found.hash, replacedBy: row.consumedBy } });
    });
    logger.error(`ALERT send on ${row.chainId} marked replaced has mined after all: nonce ${row.nonce}; its reservation is held again until the receipt is final`);
    row = db.getPending(row.id);
  }
  let receipt;
  try {
    receipt = await proof.reader.getTransactionReceipt({ hash: found.hash });
  } catch {
    return 'seen';
  }
  ...
}
```
- The state transition from `replaced` to `pending` and the spend re-hold via `db.reopenSpend(row.spendId)` are committed synchronously inside `db.atomically`.
- `sentBlock` is updated to `head` (or retained if `head` is unreadable), preventing premature fee bumps.
- If `proof.reader.getTransactionReceipt` throws a network/transport error, or if `receipt` is missing/mismatched, or if `proof.ownIn(row, receipt)` throws or returns anything other than `'bound'`, `seen()` returns `'seen'`.
- Because the reservation was re-held before these checks, the reservation remains open, the row remains `pending`, and the spend cap reflects the hold.
- Dead code in `markConfirming()` (which previously attempted to handle `row.status === 'replaced'`) was correctly removed, as `markConfirming()` is only reached after `seen()` has transitioned the row to `pending`.

#### 2. Soundness of Executor's Question 1
Consider the lifecycle when a late receipt is seen for a `replaced` send:
1. **Pass 1:** `findReceipt(publicClient, row)` finds an own-hash receipt. `seen()` re-holds the spend and updates the row to `pending`. `proof.reader` has not bound it, so `seen()` returns `'seen'`, and `resolve()` returns `'seen'`.
2. **Pass 2:** If `publicClient` lookup now fails or returns `null` (e.g. the orphaned fork was reaped by the node), `found.receipt` is `null`. Because `row.status` is now `pending`, `resolve()` advances to:
   ```javascript
   const c = await proof.consumer(row);
   if (c === null) return null;
   if (c.own) {
     settle(row, c.receipt);
     return 'mined';
   }
   replace(row, c);
   return 'replaced';
   ```
3. `proof.consumer(row)` checks the finalized chain. Because the block containing the competing consumer transaction is finalized:
   - If the consuming transaction was one of our own hashes, `c.own === true`, and `resolve()` settles the send with its real cost.
   - If the consuming transaction was not one of our own hashes, `c.own === false`. Under consensus finality, no other transaction can ever take that nonce on the canonical chain.
   - Calling `replace(row, c)` marks the send `replaced` and releases the reservation via `cap.release({ id: row.spendId })`.
4. Even if an inconsistent public client alternates between returning a stale receipt and failing, each re-hold in `seen()` alternates with a release in `replace()`. The spend ledger remains balanced, and the send is protected by a held reservation whenever ambiguity exists.

---

### Concerns

*No INTRODUCED or INHERITED defects found.*

- **Severity:** None
- **Type:** None
- **File:Line:** N/A
- **Mechanism:** The changes conform to all invariant specifications, close the Round-5 HIGH atomically, preserve crash-safety and ledger consistency, and maintain 92/92 mutation coverage.

---

### Verdict

**PASS**

## Relayer fork suite at 3f075c8 (2026-11-11): FAIL, 22 of 25; not frozen

- **Source:** the keyless Pocket Network Sepolia endpoint (`eth-sepolia-testnet.api.pocket.network`), set as `LN_FORK_URL_ETHEREUM_SEPOLIA` for this run only, pinned block 12090934. `.env.fork` was neither read nor edited. Pocket served the block with archive state (Safe singleton code at that height), and fork-mode anvil came up on it. So the inferred cause of the earlier anvil exit is the URL in `.env.fork`, but its own error was never read (the redacted diagnose run was refused by the secret-read hook).
- **Command:** `npm --prefix repos/gas-sponsor-relayer run test:fork` at relayer main 3f075c8 (clean tree), then `fork.sh down all`. Duration 592 s.
- **Totals:** 25 tests, 22 pass, 3 fail, 0 cancelled, 0 skipped.

| File | Result |
|---|---|
| ens.fork | pass |
| queue.fork | 2 of 3: FAIL "a send dropped from the pool is resent ... then mines" (queue.fork.test.js:140: status `confirming`, expected `mined`) |
| reality.fork | pass |
| reclaim.fork | pass |
| registration.fork | pass |
| release.fork | FAIL 2: ":102 a send that mined while its receipt lookups read not found ..." (:106: receipt status `reverted`, expected `success`); ":143 round 3 #2 reorged receipt ..." (:176: spend 42000000294002, expected 1021000000147001) |
| safe-exec.fork | pass |
| setup.fork | pass |
| watcher.fork | pass |

All three are assertion failures; none is a transport error (no 429, timeout or fetch failure in the log).

## Relayer fork suite at forkfix a40dcdb (src = 3f075c8, test/fork only changed), 2026-11-11: 23 of 25

- Source: keyless Pocket Network Sepolia, pinned block 12090934, on a fresh fork. `.env.fork` untouched.
- Test-only fixes in a40dcdb (orchestrator ruling (a)):
  - queue.fork waits for finality before expecting `mined` (round 3, #2).
  - release.fork's plain sends carry no value. At the pinned block, anvil's default accounts have an EIP-7702 delegation on Sepolia, and every value transfer from them reverts; a probe showed this, and a zero-value send succeeds.
- Before the full run, queue.fork plus release.fork ran alone: **7 of 7**.
- Full run: ens, queue, reality, reclaim, registration, safe-exec, setup and watcher pass. release.fork is 2 of 4:
  - ":147 round 3 #2" failed on a **transport timeout**: viem's 10 s request timeout on `anvil_mine` ("The request took too long to respond").
  - ":185 round 3 #3" failed at :222. Spend was 1030000000210000 against an expected 2015000000105000; its `before` included #2's unfinished 10^15 reservation, so this is a knock-on failure.
- No failure traced to `src/`. Not frozen.

## Relayer fork suite at 49b2632 (src = 3f075c8), 2026-11-11: PASS, 25 of 25

Fresh fork on the keyless Pocket source, pinned block 12090934, after ruling (b) set a 60 s test client timeout. All 9 files pass: ens, queue, reality, reclaim, registration, release proof, safe-exec, group setup, watcher. 0 failed, 0 cancelled, 0 skipped, 568 s. `fork.sh down all` run.

## gas_sponsor dedupe, Codex incremental review (cc3d437..dedupe 5d5aeed), 2026-11-11: MERGE

Codex (`codex exec -s read-only`, stdin closed) ran with the pilot bar in the prompt. It probed the mappings in PHP:
- a 502 with `broadcast:false` gives Unavailable;
- a 502 with `true`, missing, a string, a number, or a proxy page gives OutcomeUnknown;
- a duplicate 202 gives the original hash;
- `send_not_found` gives NULL;
- an invalid input makes 0 requests.

One finding: **[LAUNCH] [MEDIUM]** `sendStatus()` inherits the shared error mapping (403/404 Refused, 409, 429, 503), not Unavailable. It is moved to `.planning/todos/pending/2026-11-11-gas-sponsor-sendstatus-error-mapping.md`. **VERDICT: MERGE.**

## Relayer dedupe, Codex incremental review (3f075c8..dedupe 8e962c7), 2026-11-11: MERGE

Codex (`codex exec -s read-only`, stdin closed) ran with the pilot bar in the prompt (25-DEDUPE-CODEX-PROMPT.txt). It found no PILOT finding and five LAUNCH findings, each moved to `.planning/todos/pending/`:
- **[LAUNCH] [MEDIUM]** src/queue.js:488, inherited and only partly fixed: a conflict-held row settles when the next consumer lookup fails and returns null. Todo: `2026-11-11-relayer-conflict-hold-needs-positive-consumer.md`.
- **[LAUNCH] [MEDIUM]** src/sends/reality.js:185, INTRODUCED: after the first insertQuestion fails, duplicate answers do not repair the missing reclaim record. Todo: `2026-11-11-relayer-reality-duplicate-repairs-reclaim.md`.
- **[LAUNCH] [LOW]** src/sends/safeExec.js:96, a declared gap: a retry after mining gets 409, not the existing hash. Todo: `2026-11-11-relayer-safeexec-retry-after-mined-409.md`.
- **[LAUNCH] [LOW]** src/sends/pipeline.js:68, a declared gap: a duplicate gets 429 when the cap is full. Todo: `2026-11-11-relayer-duplicate-before-cap-reservation.md`.
- **[LAUNCH] [LOW]** src/sends/reality.js:182, inherited: a plain sequential answer retry gets 409 already_answered before it reaches the queue. Todo: `2026-11-11-relayer-reality-sequential-retry-already-answered.md`.

**VERDICT: MERGE.** Merged with `--no-ff` onto main 49b2632, which adds only the fork-test commits; no files overlap. Merge commit **bbe132c**. `npm test`: 330 of 330 pass in 64 suites (sonnet executor). Pushed to the hub, 49b2632..bbe132c. No fork re-run: the merge changes src only, and the fork suite passed 25/25 at 49b2632 on the same src base. The dedupe, forkfix and gas_sponsor-dedupe worktrees are removed.

## safe_governance full gate at 883284c (with gas_sponsor 5d5aeed), 2026-11-11: 1 break, from the gas_sponsor interface

Run by a sonnet executor in the lane (DDEV fresh3-p25, `scripts/run-phpunit.sh`, PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1).
- **PHPUnit** `repos/safe_governance/tests`: OK, 490 tests, 8276 assertions. This includes the Guard tests (13 tests) and LicenseGuard (2).
- **PHPUnit** `repos/safe_governance/modules`: 204 tests, **1 error**. `ProposalCreateTest::testOneProposalsFourRequestsReadEachFactOnce` fatals because the test double `tests/src/Kernel/UnknownOutcomeSponsor.php` lacks `sendStatus()`, which gas_sponsor 5d5aeed added to `GasSponsorInterface`.
- **JS:** 82/82 pass.
- **phpcs:** clean.
- **phpstan:** 1 error, the same missing `sendStatus()`.

So 693 of 694 pass, and the one error is caused by the newer gas_sponsor, not by 883284c's own code. **Release note:** safe_governance at 883284c is incompatible with gas_sponsor ≥ 5d5aeed. The fix is the first commit of the tail's holds work, and the pair must ship together. Q2 (1) (b) is confirmed by the passing 883284c suite.

## SSA NONCE_BUSY tests (25-29(i) tail), 2026-11-11: done, hub 25-governance-requests 8eb3e41

- **1607e4c:** SponsoredExecuteTest's anonymous sponsor double gets a `sendStatus()` stub. The same gas_sponsor 5d5aeed interface break as safe_governance: before this, the SSA suite ran 872 tests with 23 errors, all in SponsoredExecuteTest.
- **8eb3e41:** four tests in SponsoredExecuteTest.
  - A sent-and-pending sibling at the same Safe nonce gets 409 NONCE_BUSY on both the sponsored-execute path and the wallet-hash path. The sponsor is never called, and B is unchanged.
  - Five control cases do not get NONCE_BUSY on either path: another nonce, another Safe, a failed sibling, a cancelled sibling, a never-sent sibling. An executed sibling is excluded, because `canExecute()` refuses it with a 400 first.
- **Mutation check:** disabling either `nonceSendOpen()` guard fails its own new test, plus the existing `testSendAtHeldNonceIsRefused`.
- **SSA suite:** 884 OK. phpcs: 0 findings in the touched file. GT has no GasSponsorInterface doubles, so it is unaffected.

## Relayer Arbitrator stand-in swap (ruling step 1), 2026-11-11: done, hub main 6a78cf0

Test-first, run by a sonnet executor. Pushed bbe132c..6a78cf0. src is unchanged from bbe132c.
- **2fc37e0 (RED):** guard test `test/unit/arbitrator-guard.test.js`, with helper `test/helpers/arbitrator-guard.js` and `test/fixtures/guard/arbitrator-window-sha256.json`. The fixture holds 3359 window hashes of the real code; 11 windows are excluded because they also appear in other fixtures. Against the old tracked vector the guard failed, as intended.
- **6a78cf0 (GREEN):** the tracked `test/fixtures/vectors/setup-batch.json` is now byte-identical to fresh3's stand-in (sha256 `8afaab00…fdf0`). The real batch lives only at the gitignored `test/fixtures/private/setup-batch.real.json` (sha256 `e5459957…1a49`). The new loader `test/helpers/setup-vector.js` takes `LN_SETUP_BATCH_REAL`, then the private path, then the stand-in. It checks the pinned sha256 and prints which vector it used. `setup.fork.test.js` skips only the SafeTx-hash/signature test and the batch-send test when the real copy is missing, and gives the reason in the skip line. The "fresh Safe, no code at predicted addresses" part runs with either vector.
- `npm test`: 343 of 343 pass. The README records the history (c71c4d0 to 2fc37e0) and both hashes. The real code stays in the private hub's history (ruling: no rewrite; the first GitHub push is one orphan commit, preceded by the 20-byte scan of the pushed tree, recorded in 25-RELEASE.md).
- **Relayer publish candidate: 6a78cf0.** The fork run (ruling step 2) is at this HEAD with the private copy present.

## safe_governance Q3 (b), organizers see the organizer lines on screen, 2026-11-11: done, LOCAL ONLY

On 1.0.x after 9041207 (local; the hub push waits on Tom):
- **0dd2355 (RED)** `OrganizerAlertTest::testHeldSendShowsTheOrganizerLinesOnScreen`. It failed for the right reason: the screen count was 0, not 1, while the email assertions passed.
- **e64ee2b (GREEN)** puts the two organizer lines only in `AlertText::text()` SEND_HELD (`modules/safe_governance_group/src/AlertText.php`). Both the on-screen alert (Votes tab and proposal page) and the mail (`OrganizerAlertMailer::lines()` into `hook_mail()`) read them from there. The module's `send_held` special case is removed. The member line stays in `SendHolds::line()`, unchanged. CarryOutPanelTest asserts that members keep the member line and see no organizer text. The alert has no `role` attribute.
- **Gates:** tests 490 OK; modules 205 OK (204 + 1); JS 82; phpcs and phpstan clean.
- **Side effect:** the held-send mail now uses the site language, like the other organizer families, rather than the recipient's. English is unchanged. Filed as LAUNCH todo `2026-11-11-held-send-mail-recipient-language.md`.
- UI-SPEC row added (Q2 (2)).

## Codex tail review (safe_governance 883284c..e64ee2b, SSA e17e3a2..8eb3e41, relayer bbe132c..6a78cf0 without the vector and hash files), 2026-11-11: HOLD (round 1)

Codex (`codex exec -s read-only`, stdin closed, pilot bar in the prompt). Output: scratchpad `tail/codex.out`.
- **[PILOT] MEDIUM, INHERITED, SSA:** the wallet path broadcasts before the server's NONCE_BUSY check. `js/transaction-manager.js:461` calls `executeTransaction()` and only then posts the hash, and the 409 comes at `SafeTransactionController.php:431`. `PaymentState::line()` (`PaymentState.php:241`) counts only lower-nonce siblings, so with A sent and pending at nonce N, B at the same N is still offered "Send payment". If A mines first, B reverts and the sender pays the network fee for nothing. **Lane-confirmed** by reading the code. Fix next, test-first: (1) `PaymentState` treats a sent-and-pending sibling at the same nonce as blocking, so B is not offered; (2) the browser asks the server just before the wallet broadcast and stops on NONCE_BUSY. Check GT's wallet path too.
- **[LAUNCH] MEDIUM, INTRODUCED, relayer:** the guard scans only `test/`, and the private dir is always skipped. Todo `2026-11-11-relayer-arbitrator-guard-scan-tracked-tree.md`.
- **[LAUNCH] MEDIUM, INTRODUCED, relayer:** the guard misses other encodings. Todo `2026-11-11-relayer-arbitrator-guard-encodings.md`.
- **Clean:** safe_governance Q3 (b) access (no member, non-member or other-group organizer sees the alert), the mail subject and recipients, the SSA NONCE_BUSY tests (they would fail with the guard broken), and the relayer loader (sha256 pin enforced, explicit skips).

## Relayer fork run at 6a78cf0 (Q1 (b), Arbitrator ruling step 2), 2026-11-11: FAIL 25/26, stopped and reported

Pocket keyless, ethereum_sepolia, fork block 12090934, with the private real copy present. The setup test used the REAL vector (file sha256 e5459957…1a49), 3/3, zero skips. **TAP: tests 26, pass 25, fail 1, skipped 0.** The failure is `watcher.fork.test.js:85`: viem WaitForTransactionReceiptTimeoutError after 182 s, with no assertion failing. src and the watcher test are unchanged since the 25/25 pass at 49b2632. Reported to the orchestrator (inbox); not re-run pending a ruling.

## Arbitrator item 4 (Q4 (a)), fixture in the a11y and e2e seeds, live seed refuses it, 2026-11-11: done, hub main

- **ac4ff9dd (RED)** adds `tests/a11y/arbitrator-fixture.test.ts`, 7 vitest checks that read the seed scripts as text. 4 of 7 failed for the right reasons.
- **48c10c15 (GREEN)** changes three seeds:
  - `tests/a11y/seed-governance.php` installs `safe_governance_arbitrator_fixture` when it is off, and throws if it is still off at the end.
  - `tests/e2e/seed-e2e.php` installs it wherever safe_governance is on.
  - `tests/e2e-live/seed-governance-live.php` refuses with exit 1 and a clear message when the fixture is enabled.
- The module is found through DDEV's `extension_discovery_scan_tests`, and the a11y global-setup already requires it. Arbitrator.bin is absent, and a test pins that.
- **Proof:** vitest 7/7. On DDEV the seed enabled the fixture, and `playwright --project=member -g governance` passed 67. The live seed refused with the fixture on, and got past the guard with it off.
- **Mutation:** removing the install line or `exit(1)` fails its check. One `exit(1)` mutation first passed by matching a later `throw`, so the test now reads only the if block.
- **Not done:** the keyboard and other governance specs were not run, and whether any spec reaches setup prepare was not checked.
- The run rewrote 65 tracked `a11y/axe-*.json` files. They are left unstaged: the classifier refused the executor's `git checkout` of them, and that is left for Tom or the orchestrator.

## Codex review of Arbitrator item 4 (ac4ff9dd..48c10c15), 2026-11-11: MERGE

No PILOT finding. Codex checked the runtime wiring: the live seed exits 1 before handling arguments or writing anything, CI propagates the failure, no other live path seeds governance, and the a11y and e2e paths install the fixture before setup. Codex confirmed the refusal with a stubbed run. Two [LAUNCH] LOW findings, both about how strong the vitest text checks are, are filed as `todos/pending/2026-11-11-arbitrator-fixture-seed-guard-tests.md`. Output: scratchpad `tail/codex4.out`.

## Relayer fork re-run at 6a78cf0 (orchestrator ruling (a)), 2026-11-11: PASS 26/26

Run 2 used the same HEAD 6a78cf0, the private real copy, Pocket keyless and ethereum_sepolia at fork block 12090934. **TAP: tests 26, suites 9, pass 26, fail 0, cancelled 0, skipped 0, todo 0**, about 584 s.
- Per file: ens 3, queue 3, reality 2, reclaim 3, registration 5, release proof 4, safe-exec 2, group setup 3, watcher 1.
- The setup test used the REAL vector (file sha256 e5459957…1a49), and its SafeTx-hash and signature checks passed.
- The stack is down afterwards.

**Both runs, for the release note:**
- Run 1 failed 25/26. The watcher test (`watcher.fork.test.js:85`) hit viem WaitForTransactionReceiptTimeoutError after 182 s on hash `0xcad0721501828942c2b6f7955191c7ebd40751db64e8b87443a3926b70960fa8`, with no assertion failing.
- Run 2 passed 26/26.

Launch-gate todo filed: `2026-11-11-watcher-fork-test-receipt-timeout.md`. The timeout is not tuned. **Arbitrator ruling step 2 and Q1 (b) are done for relayer 6a78cf0.** If the relayer HEAD changes before publish, the fork run must be repeated.

## SSA fix for the round-1 HOLD (no wallet send while a same-nonce sibling is sent and pending), 2026-11-11: hub 25-governance-requests 0dc5af4

- **3c77109 (RED):** 11 of 18 new PHP tests failed, the page cases getting 'ready' instead of 'waiting_earlier'. With the fix reverted, 5 of 6 new JS tests failed.
- **0dc5af4 (GREEN):** one shared condition, `ReceiptStatusUpdater::openSiblingSend()`. Three places use it:
  - the controller's `nonceSendOpen()`;
  - `PaymentState::line()`, so B shows the existing "Waiting for an earlier payment to go through first:" line and no Send button, with no new text;
  - a pre-check on the existing execute route with body `{"check":true}`. It has the same access check and CSRF, saves nothing, and answers 200 may_send or 409.
- **Browser:** `transaction-manager.js` and `safe-configuration-manager.js` both run the pre-check right before `executeTransaction`. Anything other than an explicit may_send is a refusal, and the wallet is never called. Busy shows the NONCE_BUSY sentence. An error shows "Something went wrong on our side, and nothing was sent."
- **Gates:** SSA PHPUnit 901 OK (884 + 17), with the five control cases and the held sibling covered. JS 22/22. phpstan level 6 OK. phpcs clean in the changed files.
- **Mutation:** with the shared condition forced false, 7 tests fail. With the JS refusal branch disabled, 2 JS tests fail.
- **Residuals:**
  - Two clicks within the same second can both pass the pre-check; the report-time 409 still catches the second. Accepted at pilot grade.
  - A pre-check 409 "already sent" puts the Send button back, but the server refuses each time.
  - A same-nonce sibling is described with the word "earlier".
  - The Functional tests were not run.
- Codex round 2 (on the fix commits only) is running.

## Codex round 2 (SSA 8eb3e41..0dc5af4, fix commits only), 2026-11-11: MERGE

The round-1 PILOT finding is **closed**, within the accepted same-second race. Both wallet broadcast sites now need an explicit may_send before they send, and retries only report hashes or read status. The pre-check keeps route access, CSRF, Safe ownership, and the status, signature and nonce checks. Nothing in the fix changes state, discloses one group's data to another, or shows a member technical text.

Codex's checks: with the pre-checks removed in memory, 9 JS tests fail, so the tests pin the browser guard. It could not run the Kernel tests on its read-only host (no PDO driver); the executor ran them, 901 OK.

One [LAUNCH] LOW, INTRODUCED: the pre-check's "already sent" 409 puts Send back for the same payment, which breaks the 21-26 rule, though the next click is still blocked before broadcast. Filed as `todos/pending/2026-11-11-ssa-precheck-already-sent-keeps-send-hidden.md`. Output: scratchpad `tail/codex5.out`.

**Tail review closed: safe_governance e64ee2b (local only), SSA 0dc5af4, relayer 6a78cf0 and fresh3 48c10c15 all have MERGE.** Next is 25-28.
