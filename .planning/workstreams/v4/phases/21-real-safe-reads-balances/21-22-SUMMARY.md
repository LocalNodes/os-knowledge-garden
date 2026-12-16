---
phase: 21-real-safe-reads-balances
plan: 22
subsystem: group_treasury
status: complete
tags: [t4-group, wizard, tm-38, d-27, ruling-a, receipt-panel, wallet-errors, salt-nonce, network-registry, d-01b, d-15, d-33, chain-04, tdd, phpunit-kernel, vitest]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-18: SafeAccountFormTrait builders (audience, group_id, viewer), generateSaltNonce/saltNonceFor, validateApproverRows, hook_safe_smart_accounts_signer_candidates, Drupal.safeDeployment.getSafeConfiguration/updateSafeAccountEntity; 21-16: Drupal.safeSDK.deploymentConfig/isCorrectNetwork(provider, id), flowPanel, walletErrors; 21-10: SafeUi receiptPanel/feeNote/testNetworkBannerForChoices/inlineAlert, ErrorSummaryTrait; 21-13: receipt_status; 21-19: hook_safe_smart_accounts_group_funds; 21-20: deploy claims need the owner's linked wallet among the on-chain owners"
provides:
  - "TreasuryCreateForm (T4 group): viewer fixed first from the server, other connected organizers as checkboxes ticked by default, U7 alert, no-form states (U6 no account, U32 already has a fund, no networks), registry radios or one named network, generated salt nonce, Safe version from the entry, receipt panel, fee line, error summary"
  - "TreasuryWizardStepForm: 'Set up the group fund now, or later from the group's page.', primary 'Set up group fund', default button 'Do this later' (redirects to the group, no fund)"
  - "group_treasury_safe_smart_accounts_signer_candidates(): 'group' = that group's members for a member caller; 'personal' = members of the caller's groups (D-27); else []"
  - "js/treasury-deployment.js: runGroupDeploy on flowPanel with the ruling-A order; organizer checkboxes keep the live 'Needs k of n' sentence current"
  - "safe-deployment.js: legacy updateDeploymentStep/getCurrentStep and the 4-argument updateSafeAccountEntity removed"
  - "Kernel TreasuryCreateFormTest (16), GroupSignerCandidatesTest (7); vitest safe-deploy-flows 13 -> 21"
affects: [21-23, 21-24, 21-27, 21-28, 21-29, 21-30, 21-32]

estimate:
  tokens: 80000
actuals:
  tokens: 25749      # chars/4: git diff c831d42..167b39a in repos/group_treasury (91021) + bb9e040..32f0316 in repos/safe_smart_accounts (3315) + tests/web3 in fresh3 (8660)
  tasks: 3
  commits: 10        # MEASURED in the code repos: repos/group_treasury git rev-list --count c831d42..HEAD = 9; repos/safe_smart_accounts bb9e040..HEAD = 1. fresh3: 2 test commits of this plan (cb84c0f, 72932ba) plus the docs commit; the fresh3 range also holds other panes' commits
plan_head_before: "repos/group_treasury c831d42615bf9e1b6a9eefdc3919d97c983a3caa; repos/safe_smart_accounts bb9e040ffca70fb5dd957d66e7f2184e6cf3d3ab; fresh3 82d97b75a3fff6bdcec8b8d0972732ce82b8fd5b"
plan_head_after: "repos/group_treasury 167b39aede9bac57022a76da95f658f15de51139; repos/safe_smart_accounts 32f031672da55b0182e0cf71627d6cc5c4e07ed1; fresh3 72932ba (before this docs commit)"

tech-stack:
  added: []
  patterns:
    - "Approvers that a post can't change: the fixed rows are recomputed on the server in validateForm (viewer first, then ticked organizers intersected with the offered set), and submitForm refuses to save when the first approver isn't the viewer's own linked wallet"
    - "A hook answers a security boundary from Group membership: no membership, no candidates"
    - "Group flow on its own flowPanel mount; the generic fetch helpers stay exported, the text-only step helpers are gone"

key-files:
  created:
    - repos/group_treasury/tests/src/Kernel/TreasuryCreateFormTest.php
    - repos/group_treasury/tests/src/Kernel/GroupSignerCandidatesTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-22-{task1,task1-tm38,task2}-red.{json,xml} + -console.txt, 21-22-task3-red-vitest.{json,xml} + -console.txt
  modified:
    - repos/group_treasury/src/Form/TreasuryCreateForm.php
    - repos/group_treasury/src/Form/TreasuryWizardStepForm.php
    - repos/group_treasury/js/treasury-deployment.js
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/group_treasury.libraries.yml
    - repos/safe_smart_accounts/js/safe-deployment.js
    - tests/web3/safe-deploy-flows.test.ts
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-LIVE-CHECK.md

key-decisions:
  - "The organizer's own linked wallet (field_ethereum_address) is the fixed first approver, read on the server, never posted. Without one the form isn't rendered (U6 copy). submitForm refuses to save if the first stored approver isn't that wallet, so 21-20's owner rule can always confirm the deploy"
  - "Other organizers = the group's {bundle}-admin and {bundle}-group_manager members with a valid connected address, the viewer and duplicate addresses left out, shown by display name as checkboxes ticked by default. Posted boxes are intersected with that set; anything else is ignored or refused as an illegal choice"
  - "TM-38 group context requires the caller to be a member of the group (plan truth), not to manage it; members only reach the set-up and approval-settings forms through their own access checks. Personal context returns every member of every group the caller belongs to, the caller included (the form refuses a duplicate)"
  - "Safe version stored from the chosen registry entry's safe_version; no fallback handler or singleton is stored: the deploy takes both from the entry through deploymentConfig() (NetworkRegistry::deploymentJsSettings over CanonicalDeployments)"
  - "Legacy helpers: 'text-only' read as updateDeploymentStep, getCurrentStep and the 4-argument updateSafeAccountEntity form. getSafeConfiguration and the 3-argument updateSafeAccountEntity stay exported, because the group flow calls them (no duplicate fetch code)"
  - "The wizard step stays unrouted (as before this plan): group_treasury_set_treasury_redirect sends new groups to group_treasury.create. Its no-op submitForm, which claimed 'Treasury deployment initiated' without creating anything, is removed; the set-up form's own submit runs"

requirements-completed: []

coverage:
  - id: D1
    description: "Ruling A for the group deploy: getConfiguration -> deploymentConfig(network) -> isCorrectNetwork(provider, network) -> state 1 -> eth_requestAccounts; not-ready network refused with zero wallet calls; wrong network refused before the connect prompt with the registry label; Done 'The group fund is ready.' only on receipt_status confirmed (explorer link, Short ID, 'Copy ID for the group fund'); pending waits; failed and refused get plain copy; no redirect; legacy helpers gone"
    requirement: CHAIN-04
    verification:
      - kind: unit
        ref: "tests/web3/safe-deploy-flows.test.ts › Group deploy: the registry network first (21-22, ruling A) (8 tests); the 6 Run 1 regression tests and 7 personal tests unchanged"
        status: pass
      - kind: other
        ref: "Mutation: deploymentConfig moved after eth_requestAccounts -> 2 fail; isCorrectNetwork without the id -> 1 fails; restored -> 21/21"
        status: pass
    human_judgment: false
  - id: D2
    description: "The organizer's own linked wallet is always the first stored approver: unticking every organizer stores [viewer]; a hand-posted outsider or the viewer's uid never changes it; no connected account renders no form"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "TreasuryCreateFormTest#testViewerIsAlwaysAnApprover, #testPostedOrganizersAreCheckedOnTheServer, #testViewerWithoutAccountGetsNoForm, #testSetUpGroupFundEndToEnd"
        status: pass
    human_judgment: false
  - id: D3
    description: "TM-38/D-27: group search finds G's members for a member caller, never a non-member (Zed) or a member of another group (Hal); a non-member caller and a missing group get []; personal search finds Ben (G) and Hal (H), never Cy or Zed (no shared group); a caller in no group gets []; hook dedupes and answers [] for other contexts or no group id"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "GroupSignerCandidatesTest (7 tests) through the safe_smart_accounts.signer_autocomplete URL"
        status: pass
    human_judgment: false
  - id: D4
    description: "Registry id stored (ethereum_sepolia, never 'sepolia'); getConfiguration serves it and the salt nonce as a string; generated salt not the request time; version from the entry; no fallback handler literal"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "TreasuryCreateFormTest#testSetUpGroupFundEndToEnd, #testOneNetworkIsNamed"
        status: pass
    human_judgment: false
  - id: D5
    description: "Copy and states (U1, U3-U7, U24, U32-U34, U37, U39): title, intro, '(you)' row, ticked organizers, U7 alert, 'Add another organizer', 'Organizer 1' rows scoped to the group, threshold label and more-than-half default, banner first, fee line directly before 'Set up group fund' (Setting up…), 'Back to the group fund', hidden receipt panel 'Setting up the group fund', T4 errors under 'Fix these to continue', no jargon; wizard sentence, primary and 'Do this later'"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "TreasuryCreateFormTest (16 tests in all)"
        status: pass
    human_judgment: false
  - id: D6
    description: "In the browser: the deploy with a real wallet, the panel's Done and the page staying put until the link is followed, the checkbox-driven live sentence, focus on errors"
    verification:
      - kind: manual
        ref: "21-30 Run 2 step (d); 21-28 Playwright (no wallet or form submit on the dev site in this plan)"
        status: pending
    human_judgment: true

duration: 40min
completed: 2026-11-06
---

# Phase 21 Plan 22: Set up the group fund (T4 group) Summary

**"Set up the group fund" now lists the organizer as "‹name› (you)", fixed, from their own linked wallet, and the group's other connected organizers by name, ticked by default. It stores the registry network id and a generated salt nonce. The approvers search finds only the group's members, and a personal account's search finds only people who share a group with its owner (TM-38, D-27). The group deploy is back on: it checks the Safe's own registry network before the wallet is asked anything and shows each step in the receipt panel, with Done only after the public record confirms. The wizard step offers "Do this later".**

## Performance

- **Started:** 2026-11-06T20:48Z (bases: group_treasury c831d42, safe_smart_accounts bb9e040, fresh3 82d97b7)
- **Completed:** about 21:20Z (about 30 min of work, plus the two full suites)
- **Tasks:** 3 (Task 1 is two RED/GREEN pairs: the form and the TM-38 hook). Each pair was a RED commit, then a GREEN commit.

## Acceptance checks

1. **Ruling A (group deploy).** `runGroupDeploy()` in js/treasury-deployment.js:
   - It reads `config.network` from getConfiguration. Then it calls `Drupal.safeSDK.deploymentConfig(config.network)`, then `Drupal.safeSDK.isCorrectNetwork(provider, config.network)`, and only then `eth_requestAccounts`.
   - The vitest "Group deploy: the registry network first (21-22, ruling A)" proves the order and the registry id passed. A not-ready network (`SSA_NETWORK_NOT_READY`) is refused with zero `ethereum:`/`wallet:` calls.
   - Mutation checks: moving `deploymentConfig` after the connect fails 2 tests, and dropping the id from `isCorrectNetwork` fails 1. Restored, 21/21 pass.
   - `safe-deploy-flows.test.ts` keeps every assertion. Two stub changes only (deviation 2).
   - 21-LIVE-CHECK § "Kept flows off" records the group deploy as back on.
2. **The organizer's own linked wallet is a required approver.**
   - The viewer row has no input. validateForm puts the viewer's `field_ethereum_address`, read from the loaded user, first in the stored approvers. submitForm refuses to save if the first approver isn't that address.
   - `testViewerIsAlwaysAnApprover`: a submit with every organizer unticked, and a posted `signers[viewer]` = Zed, stores `[Ana]`.
   - `testPostedOrganizersAreCheckedOnTheServer`: Zed's uid posted in the checkboxes is refused or ignored. Ana stays first, and Zed is never stored.
   - Without a linked wallet the form isn't rendered, and the U6 alert shows (`testViewerWithoutAccountGetsNoForm`).
3. **D-27 / TM-38 (WINDOWS #32).** `group_treasury_safe_smart_accounts_signer_candidates()` handles both contexts:
   - `group`: the group's members, only when the caller is a member. Otherwise `[]`.
   - `personal`: members of every group the caller belongs to, deduplicated. `[]` when the caller is in no group.
   - GroupSignerCandidatesTest has 7 tests, through the real route URL. Cy and Zed share no group with Ana and aren't found in her personal search. Ben (G) and Hal (H) are found.
   - WINDOWS #32 is marked fixed.
4. **Registry ids.** `testSetUpGroupFundEndToEnd` stores and serves `ethereum_sepolia` and asserts it is not `'sepolia'`.
   - The form never names a network id: the value comes from `buildTreasuryNetworkField()` (registry radios, or the single entry).
   - Nothing in this plan calls `SafeNetwork::validationErrors()`; its signature is unchanged (`array $values, ?string $self_id, array $chain_ids = []`).
5. **Legacy helpers removed** (safe_smart_accounts `32f0316`): `updateDeploymentStep`, `getCurrentStep`, and the 4-argument `updateSafeAccountEntity` form (`legacyHash`). Grep proof, run over repos/safe_smart_accounts, repos/group_treasury, html/modules/custom and tests, with .git and node_modules excluded:
   ```
   $ grep -rnE "updateDeploymentStep|getCurrentStep|legacyHash" …
   tests/web3/safe-deploy-flows.test.ts:456:    expect(deployment.updateDeploymentStep).toBeUndefined();
   tests/web3/safe-deploy-flows.test.ts:457:    expect(deployment.getCurrentStep).toBeUndefined();
   ```
   The only hits are the test asserting they're gone. `getSafeConfiguration` and the 3-argument `updateSafeAccountEntity` stay exported, because the group flow calls them (key decision).
6. **Canonical deployments.**
   - The form stores no singleton or fallback handler. `testSetUpGroupFundEndToEnd` asserts `getFallbackHandler() === ''`.
   - The Safe version is the entry's `safe_version`, not the old `'1.4.1'` literal.
   - The deploy JS gets `contractNetworks` (factory, singleton, fallback handler) only from `Drupal.safeSDK.deploymentConfig(network)`. That is `NetworkRegistry::deploymentJsSettings()`: the entry's own slots, else `CanonicalDeployments::addresses()` for its version.

## Plan must_haves

| Truth | Where |
|-------|-------|
| Ruling A, vitest, safe-deploy-flows green | Acceptance 1 |
| "(you)" + ticked connected organizers, legend and help, U7, U6 no form | testListsViewerAndConnectedOrganizers, testNoOtherConnectedOrganizerShowsTheAlert, testViewerWithoutAccountGetsNoForm |
| Generated salt (admin-only field), registry radios, more-than-half default, fee line above "Set up group fund" | testSetUpGroupFundEndToEnd, testListsViewerAndConnectedOrganizers (2 of 2), testCopyAndLayout; the salt field is the trait's `buildTechnicalDetails()` (#access admin) |
| U32 "This group already has a group fund." + "Open the group fund" | testGroupWithFundLinksToIt |
| U37 wizard copy, primary, "Do this later" | testWizardStep, testWizardDoThisLater, testWizardWithoutAccount |
| TM-38 hook, both contexts, form passes context group + id | GroupSignerCandidatesTest; testApproverSearchIsScopedToTheGroup |
| Group deploy JS: panel heading, wallet errors, registry chain, Done only on confirmed, no redirect, no literal/innerHTML/alert | vitest group block; the plan's grep gate is clean |

Artifacts: `contains` checks hold. TreasuryCreateForm has "Organizers who approve payments" (the checkboxes' hidden title; the fieldset legend comes from the trait). GroupSignerCandidatesTest has `safe_smart_accounts.signer_autocomplete`. treasury-deployment.js has `flowPanel`. key_link `'audience' => 'group'` appears 2 times.

## Task Commits

repos/group_treasury (branch 21-real-reads), not pushed:
1. `05b9191` test: group fund set-up (21-22)
2. `4483129` feat: group fund set-up form (U1, U4-U7, U32, 21-22)
3. `9943ff5` test: group fund signer search returns members only (TM-38, 21-22)
4. `d863a1b` feat: signer search limited to group members, and to the owner's groups for personal accounts (D-21, D-27, TM-38, 21-22)
5. `e8134d9` test: plain group set-up copy and wizard (21-22)
6. `b269b94` test: read the wizard's redirect outside programmed mode (21-22)
7. `c730bbe` feat: plain group set-up copy and wizard (U3, U24, U37, U39, 21-22)
8. `21cf4e1` feat: group deploy flow with receipt panel (U19-U29, CHAIN-04, 21-22)
9. `167b39a` style: coding standards on the 21-22 files

repos/safe_smart_accounts (branch 21-real-reads), not pushed:
1. `32f0316` refactor: drop the legacy deploy step helpers group_treasury no longer calls (21-22). Why this repo: acceptance check 5 removes helpers that live in safe-deployment.js.

fresh3 (main), pathspec-only:
1. `cb84c0f` test: group deploy uses the Safe's registry network first (21-22). This commit has the vitest and all 21-22 RED evidence.
2. `72932ba` test: core/once stub for the group deploy JS (21-22)
3. The docs commit: this SUMMARY, 21-LIVE-CHECK.md, WINDOWS.md and ROADMAP.md.

## TDD Gate Compliance

Every RED was recorded from the real run (`--log-junit`, or vitest `--reporter=junit`) and checked with `gsd-tools check tdd-red-evidence`. Each one returned `RED evidence verified … GREEN authorized`.

| Pair | RED (from the runner) | Why it failed | GREEN |
|------|-----------------------|---------------|-------|
| Task 1 form (`05b9191`) | `Tests: 8, Assertions: 392, Failures: 6.` | No organizer checkboxes (every admin added silently), no "(you)" or U7, a form without an account, old U32 copy, approver rows searching "personal" | `OK (8 tests, 403 assertions)` |
| TM-38 (`9943ff5`) | `Tests: 7, Assertions: 319, Failures: 3.` | No group_treasury hook: Ben not found in either context, hasImplementations false | `OK (7 tests, 325 assertions)` |
| Task 2 copy (`e8134d9`) | `Tests: 16, Assertions: 773, Errors: 2, Failures: 5.` | No #title, old step list, no one-network note, no error summary, Treasury/Deploy jargon, old wizard | `OK (16 tests, 816 assertions)` |
| Task 3 vitest (`cb84c0f`) | `Tests 8 failed \| 13 passed (21)` | Old JS connects first, no deploymentConfig, one-argument isCorrectNetwork, no panel, legacy helpers exported | `Tests 21 passed (21)` |

- **Tracer gate (Task 1):** no `gate` attribute, and the verify is automated only. After `d863a1b` both tests were re-run on the committed tree, `OK (8 tests, 403 assertions)` and `OK (7 tests, 325 assertions)`, before expanding.
- **RED tests that passed on the old code, kept on purpose:** `testSetUpGroupFundEndToEnd` and `testPostedOrganizersAreCheckedOnTheServer` (Task 1), the four TM-38 refusal tests, and `testAddedApproverIsStored` (Task 2). They pin behaviour the rework must keep. The JSON assessments say so.
- **Corrected after Task 2's RED:** `testWizardDoThisLater` read `getRedirect()` on a programmed submission, which always returns FALSE. `b269b94` reads it with programmed mode switched off. This was a test bug, not a weakened check: it also asserts the redirect isn't FALSE.
- **Before Task 1's RED commit:** the first run errored in getConfiguration's access check, because the test user had no "view own safe smart accounts". The organizer got that role in setUp, and RED was recorded again.

## Verification (copied from the runners)

| Check | Result |
|-------|--------|
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/group_treasury/tests` (tree 21cf4e1) | `OK (123 tests, 4986 assertions)`, exit 0, 08:30 |
| The two new tests after the style commit (167b39a) | `OK (16 tests, 816 assertions)` / `OK (7 tests, 325 assertions)` |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (tree 32f0316) | `OK (560 tests, 7786 assertions)`, exit 0, 17:25 |
| `npx vitest run tests/web3` | `Test Files 3 passed (3)`, `Tests 65 passed (65)` (safe-deploy-flows 21) |
| `node --check` treasury-deployment.js, safe-deployment.js | exit 0 |
| `! grep -nE "alert\(\|innerHTML\|etherscan\|[Ss]epolia\|11155111\|window\.location…=\|Drupal\.message\("` treasury-deployment.js | no lines |
| `grep -c flowPanel` / `receipt_status` treasury-deployment.js | 6 / 4 |
| `grep -c "'audience' => 'group'"` TreasuryCreateForm / `grep -cE "time\(\)\|'sepolia'\|Sepolia\|Safe Smart Account"` | 2 / 0 |
| `grep -c "function group_treasury_safe_smart_accounts_signer_candidates"` module | 1 (baseline 0) |
| `grep -c "Do this later"` TreasuryWizardStepForm | 5 |
| phpcs Drupal,DrupalPractice on the changed PHP files and the module | Clean after `167b39a`. On the JS file phpcs reports only `null` vs `NULL`, a PHP sniff misapplied to JS |

Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call, with at most two containers machine-wide.

## Dev site (read-only)

- `ddev drush cr`: `[success] Cache rebuild complete.`
- Signed-out GETs: `/group/5/treasury/create` 302, `/group/5/treasury` 302 (to sign-in).
- No `drush uli`, no `php:eval`, no `config:get`, no form submit, no wallet, nothing enabled.

## Deviations from Plan

1. **[Rule 1] Validation never ran on the primary submit.** TreasuryCreateForm skipped validation for every `#ajax` trigger, and the primary button is one. It now skips only the add/remove approver buttons (`#safe_signer_button`), as 21-18 did for the personal form.
2. **[Vitest stubs, only as far as the change needs] safe-deploy-flows.test.ts.**
   - The group flow's four steps now come from the receipt panel labels. `stepsFromReceiptPanel()` takes the form file. The old markup parser `stepsFromForm()` is gone, because the markup it parsed is gone.
   - The harness gained a `once` stub, since the group JS now loads with core/once.
   - Every Run 1 and personal assertion is unchanged.
3. **[Rule 1] The wizard's `submitForm` override was a no-op.** It said "Treasury deployment initiated" and created nothing. It's removed, so the set-up form's real submit runs. `TreasuryWizardStepForm` is still unrouted, as before the plan: new groups go to `group_treasury.create`. Logged in deferred-items.
4. **[Rule 2] A half-made fund is removed.** If saving the configuration or the group relationship fails after the SafeAccount was saved, the account is deleted and the plain error shows. Before, a pending account with no configuration was left behind.
5. **[Library] `group_treasury/treasury_deployment` gained `core/once`.** The organizer-checkbox behaviour needs it. That file isn't in files_modified.
6. **[Scope note] The live "Needs k of n" sentence and the checkboxes.** approval-fields.js counts `data-safe-fixed-approvers` plus typed rows. treasury-deployment.js updates that attribute when an organizer is ticked or unticked, and calls the threshold's update hook, so safe_smart_accounts needs no change for it. Not proven in a DOM (no jsdom; 21-28/21-30).
7. **[Copy, for Tom's eye in 21-29]** New strings:
   - "No network is set up on this site yet, so a group fund can't be set up. Tell whoever looks after your community's site." (the set-up variant of the T3 sentence)
   - "Copy ID for the group fund" (as the copy table's accessible-name pattern)
   - "Something went wrong on our side, and nothing was saved. Try setting it up again."
   - "Do this later" as a link in the wizard's no-form states
   - The checkboxes' hidden title repeats the legend "Organizers who approve payments"

No must_have was weakened. GroupFundNotPersonalTest, ClaimExpiryTest, ReceiptVerifierTest (`testActivePreVerifierRecordIsNeverReverified`), TreasuryStatesTest (`testFundWhoseOrganizerIsNotAnOwnerStaysUnconfirmed`), TreasuryLinkFormTest and LinkedWalletFieldLockTest are all inside the two full suites above.

## Steps skipped under the orchestrator's rule 3

- Not run, and STATE.md not edited: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision), `state.record-session`.
- `requirements.mark-complete CHAIN-04 CHAIN-01`: not run.
- `roadmap update-plan-progress 21` **was run**: ROADMAP.md had no uncommitted hunk, checked right before. It ticked 21-22 and set Phase 21 to 27/46. The change is in the docs commit.
- `windows fixed 32` was run (open 21 -> 20).
- `gsd query commit` was not used. The docs commit is pathspec-only.

## Known Stubs

None in this plan's files. WINDOWS #32 (the personal signer search found nobody) is fixed by the hook's personal branch. **WINDOWS #33** (21-19: typed recipient names on the personal propose form resolve only among the personal candidates) has the same cause and should now resolve. No test here exercises the propose form, so it stays open for the orchestrator to close, or for 21-23/21-24 to prove.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: scope | repos/group_treasury/group_treasury.module | The personal search reaches every member of every group the owner is in (D-27 as written). In a large group that is many people, though only those with a connected account and a matching name are returned, 10 at most. The group context needs membership only, not manage permission (plan truth); the forms that use it have their own organizer-only access |
| threat_flag: residual | repos/safe_smart_accounts/src/Form/SafeAccountFormTrait.php | Unchanged from 21-18: a typed username in an added approver row resolves across all users (`getAddressByUsername`), so "We couldn't find ‹name›" can tell whether that exact username has a connected address. Already in deferred-items |

## Notes for later plans

- **21-23:** the group propose form can use the hook's `group` context for recipient names, as 21-19 did for personal.
- **21-24:** approval settings for a group fund pass `['audience' => 'group', 'group_id' => …]`. The hook already answers.
- **21-27 (D-15 allowlist):** TreasuryCreateForm calls `SafeUi::organizerNetworkLabel()` through the trait's radios and in its one-entry "Network: ‹label›" note.
- **21-30 Run 2 step (d):** the organizer who sets up the group fund must have a linked wallet. The form now enforces it, and it is the first owner.
- **Leftover CSS:** `safe_smart_accounts/css/safe-deployment-status.css` still styles `.step-icon`/`.step-details` from the removed step list. Harmless; logged in deferred-items.

## Self-Check: PASSED

- Final suites: group_treasury `OK (123 tests, 4986 assertions)` (21cf4e1; the two new tests re-run on 167b39a), safe_smart_accounts `OK (560 tests, 7786 assertions)` (32f0316), vitest 65/65
- FOUND: TreasuryCreateFormTest.php, GroupSignerCandidatesTest.php, TreasuryCreateForm.php, treasury-deployment.js; the 21-22 tdd-red files
- FOUND (ancestors of repos/group_treasury HEAD): 05b9191, 4483129, 9943ff5, d863a1b, e8134d9, b269b94, c730bbe, 21cf4e1, 167b39a
- FOUND (ancestor of repos/safe_smart_accounts HEAD): 32f0316
- FOUND (ancestors of fresh3 HEAD): cb84c0f, 72932ba
- Both clones' working trees clean; nothing pushed
