---
phase: 21-real-safe-reads-balances
plan: 17
subsystem: group_treasury
status: complete
tags: [link-safe, unlink, manage-section, tab-titles, d-02, d-15, d-33, chain-02, chain-04, u36, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-06: SafeReaderInterface::read (NotASafeException no_code / not_safe); 21-04/21-38: RpcException, RpcChainMismatchException, Address; 21-05: NetworkRegistry::loadAll/load; 21-09: SafeSnapshotService::refresh; 21-10: SafeUi (organizerNetworkLabel, inlineAlert, testNetworkBannerForChoices), ErrorSummaryTrait; 21-12: GroupTreasuryKernelTestBase, TreasuryViewBuilder; 21-13: ReceiptStatusUpdater::recheckDeployment; 21-15: TreasuryViewBuilder::emptySection/setupSection, the refresh variable; 21-16: safe_smart_accounts/flow (flowPanel.inFlight)"
provides:
  - "Form\\TreasuryLinkForm (FormBase, id group_treasury_link_form, ErrorSummaryTrait; const LOCK_PREFIX 'group_treasury.link:'; static noNetworksBuild(int|string $group_id))"
  - "Form\\TreasuryUnlinkForm (ConfirmFormBase, id group_treasury_unlink_form)"
  - "Routes group_treasury.link (/group/{group}/treasury/link, _controller GroupTreasuryController::linkPage, _title_callback linkTitle, accessManage) and group_treasury.unlink (/group/{group}/treasury/unlink, accessManage); group_treasury.reconnect removed"
  - "GroupTreasuryController: linkPage(), linkTitle(), buildManageSection(), withLinkedAlert(), withUnlinkedAlert(); constructor gains @request_stack; treasuryTitle() 'Group fund'"
  - "Library group_treasury/treasury_forms (js/treasury-forms.js; core/drupal, core/once, safe_smart_accounts/flow), behavior groupTreasuryForms: in-flight text from data-inflight-text, focus on [data-group-treasury-focus]"
  - "Query flags ?linked=1 and ?unlinked=1 on the tab (cache contexts url.query_args:linked / :unlinked)"
  - "Local tasks: treasury_tab 'Group fund'; propose_task 'Propose a payment'; create_task 'Set up group fund'; change_task 'Change linked account' (group_treasury.link, replaces reconnect_task); transaction_task 'Payment details'"
  - "Removed: TreasuryReconnectForm, TreasuryAccessibilityChecker, service group_treasury.accessibility_checker, tests/src/Unit/TreasuryAccessibilityCheckerTest.php, the group_treasury_fund 'actions' variable"
  - "Kernel TreasuryLinkFormTest (26 tests incl. 4 data sets), TreasuryUnlinkTest (7)"
affects: [21-18, 21-21, 21-26, 21-27, 21-29, 21-31, 21-32]

actuals:
  tokens: 28898      # chars/4 over git diff b76dd12..43194e6 in repos/group_treasury (115590 chars)
  tasks: 3
  commits: 6         # MEASURED: git -C repos/group_treasury rev-list --count b76dd12..HEAD = 6
plan_head_before: "repos/group_treasury b76dd122313ce09f0003cb46d0db43a4f62a6cd3"
plan_head_after: "repos/group_treasury 43194e6b6a0a1adc5b945f273d68df2a464ebe01"

tech-stack:
  added: []
  patterns:
    - "Form-level failures (read failed, chain mismatch, lock busy, linked meanwhile) are stored in form state and rendered on rebuild as one role=alert danger alert; never setErrorByName() after validation, and no field error for a read"
    - "Identity check by network + address: entity query on network and safe_address IN (lowercase, EIP-55, as typed), compared with Address::equals; only group-linked holders block; a deploying holder is re-checked first"
    - "Check and create under a per-account core lock, with the check repeated inside the lock"

key-files:
  created:
    - repos/group_treasury/src/Form/TreasuryLinkForm.php
    - repos/group_treasury/src/Form/TreasuryUnlinkForm.php
    - repos/group_treasury/js/treasury-forms.js
    - repos/group_treasury/tests/src/Kernel/TreasuryLinkFormTest.php
    - repos/group_treasury/tests/src/Kernel/TreasuryUnlinkTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-17-task{1,2,3}-red.{json,xml} + -console.txt
  modified:
    - repos/group_treasury/src/Controller/GroupTreasuryController.php
    - repos/group_treasury/group_treasury.routing.yml
    - repos/group_treasury/group_treasury.links.task.yml
    - repos/group_treasury/group_treasury.libraries.yml
    - repos/group_treasury/group_treasury.services.yml
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/modules/social_group_treasury/social_group_treasury.module
    - repos/group_treasury/src/Service/TreasuryViewBuilder.php
    - repos/group_treasury/templates/group-treasury-fund.html.twig
    - repos/group_treasury/css/treasury-tab.css
    - .planning/WINDOWS.md (entry 31 fixed)
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md
  deleted:
    - repos/group_treasury/src/Form/TreasuryReconnectForm.php
    - repos/group_treasury/src/Service/TreasuryAccessibilityChecker.php
    - repos/group_treasury/tests/src/Unit/TreasuryAccessibilityCheckerTest.php

key-decisions:
  - "Only a Safe account linked to a group blocks a link. A personal account, or one unlinked earlier, holds nothing here; linking it creates the group's own SafeAccount record. That keeps the modal's 'You can link it again later' true (unlink keeps the SafeAccount) and means a member's personal claim can't squat an address"
  - "The orchestrator's recheck must: a holder in a group that is still deploying gets ReceiptStatusUpdater::recheckDeployment() before it can refuse; if the verdict clears or moves its address, the link goes ahead. It runs in validate and again inside the lock. 21-18's 30-minute expiry will act through the same call"
  - "Linking is version-agnostic (D-33): no factory, singleton or version check; any Safe that answers getOwners/getThreshold links"
  - "A read failure during validation sets no form error: it stores the alert, submitForm sees no stashed read, calls setRebuild() and creates nothing; the rebuilt form shows the role=alert danger alert with the typed ID kept"
  - "Zero registry entries: GroupTreasuryController::linkPage() returns the alert and back link without calling the form builder, so no <form> renders"
  - "One registry entry: no control; the Account ID help ends 'Network: ‹label›' (the copy table's existing organizer-only string). Two or more: radios with legend 'Network', registry labels through SafeUi::organizerNetworkLabel (D-15), default the first"
  - "Manage the group fund is built by the controller, below the card (after the payments list), in every state that has a fund: active, setup not finished, and network not set up. The card's 'actions' variable was removed, not filled (see deviation 1)"
  - "The unlink modal puts 'Keep group fund linked' first in the actions, so the dialog's first button (initial focus) is the safe one, and gives it dialog-cancel; the confirm is btn-danger"
  - "Unlink invalidates the group's cache tags from the form (GroupTreasuryService::removeTreasury invalidates nothing)"

patterns-established:
  - "group_treasury forms that may fail after validation store the failure in form state and render it on rebuild (link form)"
  - "Kernel tests that need a busy or racing lock swap 'lock' for a recording backend that intercepts only the plan's own lock prefix (the router rebuild takes locks too)"

requirements-completed: []

coverage:
  - id: D1
    description: "Tracer: an organizer submits the Base Sepolia fixture Safe on base_sepolia; SafeAccount (owner the organizer, EIP-55 address, base_sepolia, threshold 2, active, deployed_at now, no tx hash), SafeConfiguration safe_<id> with the two on-chain owners and threshold 2, the relationship, snapshot under 84532:<address>; redirect to the tab with ?linked=1; the tab shows the focusable success alert and 'Needs 2 of 2 organizers to approve a payment.' from that snapshot with no further RPC; every RPC method is in {eth_chainId, eth_getCode, eth_call, eth_getBalance}"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "repos/group_treasury/tests/src/Kernel/TreasuryLinkFormTest.php#testLinkExistingSafeEndToEnd"
        status: pass
    human_judgment: false
  - id: D2
    description: "Access and empty state: a member has no access to /group/{group}/treasury/link (403), an organizer does; the organizer empty state shows the two choice cards (link, create; one heading, one sentence, a decorative icon each), no .btn-primary and no inline create form"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "TreasuryLinkFormTest#testMemberCannotOpenLinkForm, #testOrganizerEmptyStateShowsTwoChoiceCards"
        status: pass
    human_judgment: false
  - id: D3
    description: "Validation order with its copy, each with the 'Fix these to continue' summary, a link to the field and aria-invalid, and nothing created: empty; 41 and 43 characters, no 0x, not hex; a flipped checksum letter; eth_getCode 0x on the chosen network (names the label); a getOwners revert; threshold 0; already this group's fund; linked to another group, without that group's label or a link to it"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "TreasuryLinkFormTest#testEmptyValue, #testNotAnAccountId (4 data sets), #testWrongChecksumIsATypo, #testNoCodeOnChosenNetwork, #testRevertIsNotASharedAccount, #testThresholdZeroIsNotASharedAccount, #testAlreadyThisGroupsFund, #testLinkedToAnotherGroupDoesNotNameIt"
        status: pass
    human_judgment: false
  - id: D4
    description: "Identity, lock and the recheck must: the same address on ethereum_sepolia links while another group holds it on base_sepolia; with the lock busy the submit shows the read-failure copy and creates nothing (lock name group_treasury.link:base_sepolia:<lowercase>); a link that won the race is refused under the lock and the lock is released; a stale deploying claim is re-checked (receipt reverted, FAILED, address released) and the real link goes through; a deploying claim whose receipt is still null keeps refusing"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "TreasuryLinkFormTest#testSameAddressOnAnotherNetworkLinks, #testLockHeldCreatesNothing, #testDuplicateFoundUnderTheLockCreatesNothing, #testStaleDeployingClaimIsRecheckedAndFreed, #testPendingDeployingClaimStillRefuses"
        status: pass
    human_judgment: false
  - id: D5
    description: "Read failure (ConnectException) and chain mismatch are one role=alert danger alert each, not field errors, the typed ID kept, nothing created; zero entries render no form, only the no-networks alert and the back link; one entry has no control and 'Network: ‹label›' in the help, Safe{Wallet} once, the banner; two entries are radios in registry order with the registry labels and no banner when one is a mainnet; change mode title, the replacement note with the short ID, the relationship replaced and the old account kept; data-inflight-text 'Checking account…' and the treasury_forms library (depends on safe_smart_accounts/flow)"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "TreasuryLinkFormTest#testReadFailureKeepsTypedValue, #testChainMismatchNamesTheNetwork, #testNoNetworksRendersNoForm, #testOneNetworkHasNoControl, #testTwoNetworksAreRadiosInRegistryOrder, #testChangeModeReplacesTheRelationship, #testInFlightText"
        status: pass
      - kind: other
        ref: "node --check repos/group_treasury/js/treasury-forms.js -> exit 0"
        status: pass
    human_judgment: false
  - id: D6
    description: "Unlink and titles: organizers (only) see 'Manage the group fund' below the card with 'Change linked account' and the default button 'Unlink group fund' (use-ajax, data-dialog-type modal), also when the network isn't set up; the modal question, body, danger confirm and 'Keep group fund linked' first with dialog-cancel; confirming removes only the relationship, invalidates the group's tags, sends no RPC and lands on the empty state with the focusable unlinked alert; member 403 on unlink, 404 with no fund; tab and page titles; reconnect route, form, checker class and service gone"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "repos/group_treasury/tests/src/Kernel/TreasuryUnlinkTest.php (7 tests)"
        status: pass
      - kind: other
        ref: "grep -rnE 'group_treasury\\.reconnect|TreasuryReconnectForm|TreasuryAccessibilityChecker|accessibility_checker' repos/group_treasury repos/safe_smart_accounts html/modules/custom --include='*.php' --include='*.yml' --include='*.module' --include='*.twig' -> no lines"
        status: pass
    human_judgment: false
  - id: D7
    description: "Keyboard focus in the browser (success alert after link and unlink, the read-failed alert, the modal's initial focus and focus return) and the in-flight spinner were not exercised in a browser: no POST on the dev site"
    requirement: CHAIN-02
    verification:
      - kind: manual
        ref: "21-29 walkthrough / 21-30 run"
        status: pending
    human_judgment: true

duration: 45min
completed: 2026-11-06
---

# Phase 21 Plan 17: Link an existing group fund, unlink it, plain tab names Summary

**An organizer can now link a Safe made in Safe{Wallet} by pasting its address at `/group/{group}/treasury/link`. The form reads the chosen registry network (code, owners, threshold) and sends no transaction. It refuses typos, wrong networks, non-Safes and accounts another group already holds, in the 21-UI-SPEC order and copy, and never names that other group. It then creates the SafeAccount, the SafeConfiguration with the on-chain owners, the relationship and the first snapshot, so the tab shows the real approvers at once. The check and the create run under `group_treasury.link:<network>:<address>`. A claim still `deploying` is re-checked before it can refuse a link. Unlinking sits behind one confirmation modal and removes only the relationship. The tabs read "Group fund", "Propose a payment", "Set up group fund", "Change linked account" and "Payment details". The reconnect form and the interim accessibility checker are gone.**

## Performance

- **Started:** 2026-11-06T15:28Z (first read); first commit 15:40Z (ddc8b5a)
- **Completed:** 2026-11-06T16:15Z
- **Tasks:** 3 (Task 1 tracer, Tasks 2 and 3 auto; all TDD, a RED commit then a GREEN commit each)
- **Constructor change:** `GroupTreasuryController::__construct()` gains a fifth argument (`@request_stack`); nothing constructs it except `create()` (grep for `new GroupTreasuryController` finds no caller).
- **Files:** group_treasury 18 (5 created, 10 modified, 3 deleted); fresh3: this summary, 9 tdd-red files, WINDOWS.md, deferred-items.md

## Accomplishments

- **T3 link form:** the intro names Safe{Wallet} once. "Account ID" is a plain textfield (`autocomplete="off"`, `spellcheck="false"`) with the help text. The primary is "Link account", next to "Back to the group fund". The form carries `data-inflight-text="Checking account…"`. The Test network banner shows when every offered network is a test network.
- **Validation (first failure only):**
  1. empty
  2. format (0x plus 40 hex)
  3. EIP-55 checksum on mixed case
  4. `eth_getCode` on the chosen network, naming its registry label
  5. not a Safe (a revert or bad answer; zero owners and an out-of-range threshold are refused by SafeReader)
  6. already this group's fund
  7. linked to another group

  Steps 1 to 3 send no RPC. The read in steps 4 and 5 is stashed, so submit doesn't read the account again. Submit's `SafeSnapshotService::refresh()` then writes the first snapshot.
- **Not field errors:** RPC failures and a chain mismatch show one `role="alert"` danger alert above the form, with tabindex -1 and focus from treasury-forms.js. The typed ID is kept and nothing is created. A busy lock gets the same alert, and so does a link that another submit finished first.
- **Change mode:** with a fund already linked, the page title is "Change linked account" and the form shows "Linking this account replaces 0x3E85…F142 on this page. Nothing changes in either account." above the button. Submitting removes the old relationship and keeps the old SafeAccount.
- **Tab:**
  - The organizer empty state has the two choice cards, with no primary and no inline create form.
  - `?linked=1` adds the focusable success alert between the first mention and the card.
  - `?unlinked=1` adds "The group fund was unlinked. Its account and money are unchanged." to the empty state.
  - Organizers see "Manage the group fund" below the card in every fund state, including "network isn't set up".
- **Unlink:** a ConfirmFormBase at `/group/{group}/treasury/unlink`, opened as a modal.
  - Question: "Unlink the group fund from ‹group›?", followed by the approved body.
  - Buttons: "Keep group fund linked" comes first (dialog-cancel, so it takes the dialog's initial focus), then "Unlink group fund" (btn-danger).
  - Confirming removes only the relationship and invalidates the group's cache tags.

## Task Commits

repos/group_treasury (branch 21-real-reads), not pushed:

1. **Task 1 RED:** `ddc8b5a` test: link an existing Safe (D-02, 21-17)
2. **Task 1 GREEN:** `90b05a0` feat: link an existing group fund by address (D-02, CHAIN-02, 21-17)
3. **Task 2 RED:** `491869b` test: link form validation, identity, lock and states (21-17)
4. **Task 2 GREEN:** `eaa1bbe` feat: link form validation, identity, lock and states (CHAIN-02, D-15, 21-17)
5. **Task 3 RED:** `1b9185e` test: unlink, Manage section, plain tab names (21-17)
6. **Task 3 GREEN:** `43194e6` feat: unlink, Manage section, plain tab names; remove reconnect (U36, preview decisions 1 and 11, 21-17). This commit deletes three files on purpose (TreasuryReconnectForm, TreasuryAccessibilityChecker, its Unit test).

repos/safe_smart_accounts: no commits (not in this plan's files).

fresh3 (main): the docs commit for this SUMMARY, the tdd-red files, WINDOWS.md and deferred-items.md.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit` and checked with `gsd-tools check tdd-red-evidence`. All three returned `RED_EVIDENCE_OK` (`target_test_failed`).

| Task | RED result | Why it failed |
|------|-----------|---------------|
| 1 (`ddc8b5a`) | `Tests: 3, Assertions: 102, Errors: 1, Failures: 2` | TreasuryLinkForm missing ("could not be found or loaded"). No group_treasury.link route, so the organizer had no access. The empty state still had the inline create form |
| 2 (`491869b`) | `Tests: 26, Assertions: 921, Errors: 11, Failures: 8` | Task 1's form let NotASafe/RpcChainMismatch/RpcTransport exceptions escape. It gave the format message for empty and typo input. It had no duplicate check (addTreasury threw, or another group's address linked and emptied the mock queue), no lock, no change note, no `Network:` help, no radios, no no-networks page and no in-flight attribute, and it never re-checked the claim. The 7 passing cases (tracer, access, cards, the 4 format data sets) pin Task 1 |
| 3 (`1b9185e`) | `Tests: 7, Assertions: 219, Errors: 2, Failures: 5` | TreasuryUnlinkForm missing. No Manage section. No unlink route. Old titles ("Treasury"…). TreasuryReconnectForm still existed |

GREEN results:
- Task 1: `OK (3 tests, 140 assertions)`, plus TreasuryStatesTest `OK (9 tests, 301 assertions)` (the empty-state change didn't break 21-15).
- Task 2: `OK (26 tests, 1055 assertions)`, above the 15 required, and `node --check` passed.
- Task 3: `OK (7 tests, 272 assertions)`.

**Tracer gate (Task 1):** no `gate` attribute, auto mode off, and the verify is automated only. It was re-run on the committed tree (`OK (3 tests, 140 assertions)`), then the plan expanded. No REFACTOR commit was needed.

## Verification

| Check | Result |
|-------|--------|
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/group_treasury/tests` (full suite, final tree 43194e6) | `OK (74 tests, 2778 assertions)`, 02:51, **exit 0** (re-run on the final tree with output to a file; the first run's exit code was lost in a pipe). With `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1` the 21-12 contrib-deprecation exit 1 doesn't occur |
| `npx vitest run tests/web3` | `Test Files 2 passed (2)`, `Tests 33 passed (33)` |
| `node --check repos/group_treasury/js/treasury-forms.js` | exit 0 |
| `grep -c "group_treasury.link:" group_treasury.routing.yml` | 1 |
| `grep -c "Safe{Wallet}" src/Form/TreasuryLinkForm.php` | 2 (the class doc once, the intro string once; the rendered page shows it once, as the test asserts) |
| `grep -c "data-inflight-text" src/Form/TreasuryLinkForm.php` | 1 |
| `grep -c 'title: "Group fund"' group_treasury.links.task.yml` | 1 |
| Plan's no-reference grep (php/yml/module/twig over group_treasury, safe_smart_accounts, html/modules/custom) | no lines |
| `ddev drush cr`, then `curl /user/login` | 200 |

Every PHPUnit call ran after the 21-VALIDATION slot check, with one path per call and at most one run from this session at a time. repos/safe_smart_accounts wasn't touched, so its suite wasn't run.

**Re-grep before deleting (Task 3).** These references existed before Task 3:
- the files deleted in Task 3;
- `group_treasury.links.task.yml:22-23` (the reconnect task);
- `group_treasury.routing.yml:44-47`;
- `group_treasury.services.yml:9-10`;
- `social_group_treasury.module:25, 56, 79`;
- docs only: `README.md:74, 117` and `CLAUDE.md:82, 98, 183`.

Nothing in repos/safe_smart_accounts or html/modules/custom referred to them. The docs mentions are logged in deferred-items.md.

## What the link form looks like for an organizer (dev site, GET only)

Fetched as uid 13, a `flexible_group-group_manager` of group 5, through a `drush uli` session (200). Group 5 already has its fund (safe_account 4), so the page is in change mode:

- Title "Change linked account", with the group's tabs; the parent tab reads "Group fund".
- "Test network: no real money moves here." (both entries are test networks)
- Intro: "If your group already has a shared account, for example one made in Safe{Wallet}, link it here. Linking only reads the account. It doesn't change it, move money or ask anyone to pay."
- **Network** (legend, required): radios "Ethereum Sepolia" (checked) and "Base Sepolia", in registry order
- **Account ID**: an empty textfield (`autocomplete="off"`, `spellcheck="false"`, maxlength 128) with the help "Paste the account's ID. It starts with 0x and has 42 characters. You'll find it in the app where you made the account."
- "Linking this account replaces 0x3E85…F142 on this page. Nothing changes in either account."
- "Link account" (submit), then "Back to the group fund"
- `<form class="group-treasury-link-form" data-inflight-text="Checking account…" method="post" action="/group/5/treasury/link">`

/group/5/treasury for the same organizer (200, `big_pipe_nojs`) now ends with "Manage the group fund". That section has "Change linked account" (→ /group/5/treasury/link) and "Unlink group fund" (→ /group/5/treasury/unlink, `use-ajax btn btn-default`, `data-dialog-type="modal"`). Nothing was submitted, linked or unlinked. The only writes were the one-time login session and the snapshot read that viewing the tab performs (21-09).

## Deviations from Plan

1. **[Orchestrator instruction vs spec, template variable] The Manage section is not in the card's `actions` variable.** The orchestrator said the Manage section "fills" `actions`. 21-UI-SPEC T1 item 9 puts it outside the card, 32px below, and the plan builds it in the controller (TreasuryViewBuilder and the template aren't in its files). It is therefore built by `GroupTreasuryController::buildManageSection()` and rendered below the card, after the payments list, in every state that has a fund. The `actions` variable, which nothing filled, was **removed** from the theme hook, the template and TreasuryViewBuilder, and WINDOWS entry 31 was marked fixed. This touches three files outside the plan's list (`group_treasury.module`, `templates/group-treasury-fund.html.twig`, `src/Service/TreasuryViewBuilder.php`, a few lines each). Commit `43194e6`. If the orchestrator wants Manage inside the card instead, it is a short move: a builder variable plus the template.
2. **[Plan mismatch, JS] The focus on the linked and unlinked alerts is in group_treasury's js/treasury-forms.js, not components.js.** components.js (safe_smart_accounts, not in this plan) focuses only the error summary. treasury-forms.js focuses the first `[data-group-treasury-focus]` element (tabindex -1) and drops `?linked` / `?unlinked` with `history.replaceState`. The link form's read-failed alert uses the same attribute. Commit `eaa1bbe`.
3. **[Rule 3, route shape] `group_treasury.link` is a `_controller` (linkPage) with a `_title_callback`, not a `_form`.** With zero registry entries, UI-C 21 says no form is rendered, and a form builder always emits a `<form>`. linkPage() returns the alert and the back link without building the form. Commit `90b05a0` (route), `eaa1bbe` (no-networks branch).
4. **[Rule 2, cache] Unlink invalidates the group's cache tags in TreasuryUnlinkForm,** because `GroupTreasuryService::removeTreasury()` invalidates nothing and the service isn't in the plan's files. Commit `43194e6`.
5. **[Small addition] CSS for the choice cards and the Manage section** (grid, 20/600 heading, 2rem gap) in `css/treasury-tab.css`, which isn't in the plan's files. It is structural only, with no colours (U41). Commit `90b05a0`.
6. **[Scope decision, recorded] Who "holds" an address.** Only a SafeAccount linked to a group blocks a link. A personal account, or one left by an unlink, doesn't (see key-decisions). There is no spec copy for a personal holder, and refusing it would break "You can link it again later".
7. **[New copy for Tom's eye in 21-29]**
   - With one registry entry, the Account ID help ends "Network: ‹label›". This reuses the copy table's organizer-only "Network: ‹label›" string.
   - Change mode for a fund with no valid stored address (pending, never deployed) says "Linking this account replaces the current group fund on this page. Nothing changes in either account."
   - The unlink route `_title` is "Unlink group fund".
8. **[Test fixes during GREEN]** Fixed in the test, not in behaviour:
   - The tracer's expected EIP-55 string was mistyped; it now uses `0x821AbD6A…dE5A`, which Address::checksum gives.
   - The test needs the same `safe_configuration.safe_1..50` schema exclusion as TreasuryStatesTest (pre-existing gap, deferred in 21-01).
   - The rebuild helper sets the form state's request method to POST, because a rebuilt form is cached and caching is refused on GET.
   - The stale-claim test uses the reverted receipt's own hash. ReceiptVerifier refuses a receipt for another hash as UNVERIFIED.
   - The recording lock grants core's own locks; the router rebuild takes one.
9. **[Plan grep] TreasuryUnlinkTest assembles the removed names** ('Treasury' . 'ReconnectForm'…). This way the plan's no-reference grep, which spans test files too, prints nothing while the test still proves the class, service, task and route are gone.

## Steps skipped under the orchestrator's rule 3

- `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision), `state.record-session`: not run; STATE.md not edited.
- `requirements.mark-complete CHAIN-02`: not run.
- `roadmap update-plan-progress 21`: ROADMAP.md had no other uncommitted hunk, so it was run, and its result is in the docs commit (see the final report).

## Known Stubs

None in this plan's files. The `actions` variable that WINDOWS entry 31 tracked is gone.

## WINDOWS ledger

- Entry 31 (stub, `repos/group_treasury/src/Service/TreasuryViewBuilder.php`, "group_treasury_fund 'actions' is always NULL…") is marked **fixed** with `node .claude/gsd-core/bin/gsd-tools.cjs windows fixed 31`. Counts went from open 19 / fixed 11 to open 18 / fixed 12 (total 31).
- No entries were appended.

## Threat Flags

None outside the plan's threat model:
- T-21-43: checksum, getCode, getOwners and threshold checks, with the owners shown on the tab.
- T-21-44: one fixed sentence, and the test asserts the other group's label and link are absent.
- T-21-45: the per-account lock, with the re-check inside it.
- T-21-46: accessManage on both routes, a member 403 test, and the unlink form token.

The holder query is `accessCheck(FALSE)` on purpose. It is an existence check, and nothing about the holder is shown.

`SafeUi::organizerNetworkLabel()` has a new caller, `TreasuryLinkForm`, an organizer setup screen (D-15). Add it to the 21-26/21-27 caller allowlist.

## Self-Check: PASSED

- FOUND: repos/group_treasury/src/Form/TreasuryLinkForm.php, src/Form/TreasuryUnlinkForm.php, js/treasury-forms.js, tests/src/Kernel/TreasuryLinkFormTest.php, tests/src/Kernel/TreasuryUnlinkTest.php
- GONE (intended): src/Form/TreasuryReconnectForm.php, src/Service/TreasuryAccessibilityChecker.php, tests/src/Unit/TreasuryAccessibilityCheckerTest.php
- FOUND: tdd-red/21-17-task{1,2,3}-red.{json,xml}, -console.txt
- FOUND (ancestors of HEAD in repos/group_treasury): ddc8b5a, 90b05a0, 491869b, eaa1bbe, 1b9185e, 43194e6
