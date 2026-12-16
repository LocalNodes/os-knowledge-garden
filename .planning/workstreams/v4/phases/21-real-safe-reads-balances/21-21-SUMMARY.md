---
phase: 21-real-safe-reads-balances
plan: 21
subsystem: group_treasury
status: complete
tags: [t1-payments-list, t6-group, payment-view, d-15, d-28, u14, u42, chain-02, tm-43, nonce, group-hooks, field-access, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-20: PaymentView (safe_smart_accounts.payment_view: page, row, rowHeader, status) over PaymentState; 21-37: SafeTransactionService::getNextNonce + NonceUnavailableException under the nonce lock; 21-13: ReceiptStatusUpdater::recheckExecution; 21-15/21-17: the tab's states, card and Manage section; GroupTreasuryKernelTestBase"
provides:
  - "GroupTreasuryController::paymentsList(group_id, safe_account_id): a trusted #lazy_builder (Class::method, ContainerInjection) rendering PaymentView rows in send order, 50 per page, a <nav aria-label=\"Payments pages\"> prev/next, or the \"No payments yet\" card"
  - "GroupTreasuryController::FINISHED_KEYS (sent, failed, cancelled, replaced) and PAYMENTS_PER_PAGE"
  - "GroupTreasuryController::viewTransaction delegates to PaymentView::page (audience group, can_send = execute permission, back to the tab, group payment_url); re-checks a sent payment once; 404 for another fund's payment; transaction_manager only when Approve or Send is offered"
  - "TreasuryAccessControlHandler::accessTransaction: view group_treasury (members may open payment pages)"
  - "group_treasury.module: hook_group_content_insert/update/delete (Group 2.x) beside the group_relationship ones; _group_treasury_signer_change_nonce() over getNextNonce with the fixed failure sentence; the dispatch never throws"
  - "PaymentView::row(): settings-change rows say \"No money moves\" in the Amount cell"
  - "safe_smart_accounts_entity_field_access(): 'edit' on user.field_ethereum_address forbidden for everyone; the user form hides any widget for it"
  - "Kernel TreasuryPaymentsTest (15), MembershipChangeNonceTest (4), safe_smart_accounts LinkedWalletFieldLockTest (3), PaymentViewTest 19 -> 20"
affects: [21-22, 21-23, 21-24, 21-26, 21-27, 21-28, 21-29, 21-30, 21-31, 21-32]

estimate:
  tokens: 85000
actuals:
  tokens: 22388      # chars/4: git diff 0ceb710..HEAD in repos/group_treasury (80864) + bbc3c7b..HEAD in repos/safe_smart_accounts (8688)
  tasks: 4           # the plan's 3, plus the orchestrator's Task 4
  commits: 11        # MEASURED: repos/group_treasury git rev-list --count 0ceb710..HEAD = 7; repos/safe_smart_accounts bbc3c7b..HEAD = 4; plus the fresh3 docs commit
plan_head_before: "repos/group_treasury 0ceb71085742fc8e66ca41ff02007555bbc78196; repos/safe_smart_accounts bbc3c7b3d2359de6f198c7cf737aa63b69939eec; fresh3 118c737ec72fab9bb201e7396f7a8d87f8b4ff19"
plan_head_after: "repos/group_treasury c831d42615bf9e1b6a9eefdc3919d97c983a3caa; repos/safe_smart_accounts bb9e040ffca70fb5dd957d66e7f2184e6cf3d3ab; fresh3 118c737 before this docs commit"

tech-stack:
  added: []
  patterns:
    - "A list whose rows read the chain (through PaymentState's snapshot) is a lazy builder, like the card, so the page shell never waits on an RPC"
    - "A controller method as a #lazy_builder: 'Class::method' resolves through ClassResolver (ContainerInjectionInterface::create) and the controller implements TrustedCallbackInterface"
    - "Wallet code (and so the registry labels in drupalSettings) is attached only when the page offers that viewer a wallet step"
    - "Group 2.x relationship hooks are hook_group_content_*; implement both names to work on Group 3.x too"
    - "A field a security check trusts as verified is locked with hook_entity_field_access() for every account; its trusted writers are programmatic saves"

key-files:
  created:
    - repos/group_treasury/tests/src/Kernel/TreasuryPaymentsTest.php
    - repos/group_treasury/tests/src/Kernel/MembershipChangeNonceTest.php
    - repos/safe_smart_accounts/tests/src/Kernel/LinkedWalletFieldLockTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-21-{task1,task2,task3,task3b,task4}-red.{json,xml} + -console.txt
  modified:
    - repos/group_treasury/src/Controller/GroupTreasuryController.php
    - repos/group_treasury/src/Access/TreasuryAccessControlHandler.php
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/css/treasury-tab.css
    - repos/safe_smart_accounts/src/Ui/PaymentView.php
    - repos/safe_smart_accounts/safe_smart_accounts.module
    - repos/safe_smart_accounts/tests/src/Kernel/PaymentViewTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/deferred-items.md

key-decisions:
  - "D-15 on member pages: members don't need the registry labels in drupalSettings, so they don't get them. The tab attaches no SDK-manager library at all any more (approve and send live on the payment page), so no tab viewer gets them. The group payment page keeps transaction_manager only when it offers the viewer Approve payment or Send payment; those flows' wallet messages name the network (\"Switch it to ‹network label›\"), which D-15 allows in organizer-only wallet copy. Proved on the real asset resolver by TreasuryPaymentsTest testTabSettingsCarryNoNetworkLabel and testMemberPaymentPageCarriesNoNetworkLabel"
  - "The payments list is a lazy builder: PaymentView::row() evaluates PaymentState, which reads the snapshot and reads the chain when it is stale, so a synchronous list would make the page shell wait on an RPC (and would read on the Refresh POST before the form redirects)"
  - "List order comes from PaymentView::status() keys, not nonce comparisons in the controller (D-25): unsent by nonce ascending (no nonce last), then sent / didn't go through / cancelled / replaced by executed_at, else created, newest first. All of the fund's payments are loaded to sort; only the page's 50 are rendered"
  - "The pager is a plain prev/next <nav aria-label=\"Payments pages\"> over pager.manager (createPager + getUpdatedParameters), because neither core's nor socialbase's pager template can carry that aria-label"
  - "Members may open group payment pages (access is view group_treasury, was sign OR execute). The rows link there and T6 has member states; approving and sending stay guarded by safe_smart_accounts' endpoints"
  - "The role-change signer sync never ran on Group 2.3.1: its hooks were named for the group_relationship entity type, which Group 2.x calls group_content. Both hook names are implemented now"
  - "Task 4: the linked-wallet field is locked for everyone, site admins included, so ownersMatch() needs no marker and stays unchanged: the only writers left are siwe_login's verified programmatic saves"

requirements-completed: []

coverage:
  - id: D1
    description: "Tracer: unsent oldest first, then finished newest first; mapped badges; Payment / Amount / Status / Approvals; To ‹short ID›"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "repos/group_treasury/tests/src/Kernel/TreasuryPaymentsTest.php#testListOrderAndBadges"
        status: pass
    human_judgment: false
  - id: D2
    description: "U14/U42: no style attribute, arrow, TX #, Nonce, raw Pending/Executed/Failed; D-28 Replaced listed with the finished; 51 payments -> 50 rows + Payments pages nav; empty card with one primary at the heading; no primary without propose; role-change row named with No money moves; list streamed, shell reads nothing; tab settings carry no label"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "TreasuryPaymentsTest (9 Task 1 tests); PaymentViewTest#testSettingsChangeRowMovesNoMoney"
        status: pass
    human_judgment: false
  - id: D3
    description: "Group payment page via PaymentView: title, badge, Approvals, back link, organizer wording; member on ready payment told an organizer sends it, organizer gets Send payment; sent payment re-checked once -> Payment sent.; D-28 body line; member page has no wallet code or label; member access allowed, outsider and other-fund payment refused"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "TreasuryPaymentsTest (6 Task 2 tests)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Role-change proposals: addOwner at chain nonce 4; removeOwner at 7 with the sentinel prevOwner; local max + 1 wins; failed read creates nothing, logs, shows the fixed sentence, role change completes"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "repos/group_treasury/tests/src/Kernel/MembershipChangeNonceTest.php"
        status: pass
    human_judgment: false
  - id: D5
    description: "Task 4: edit on user.field_ethereum_address denied to owner, user admin and others; widget built without access on the user form; siwe_login linkVerifiedAddress still saves"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "repos/safe_smart_accounts/tests/src/Kernel/LinkedWalletFieldLockTest.php; ClaimExpiryTest#testOwnerWithoutLinkedWalletFailsClosed (no linked wallet -> OWNERS_MISMATCH, nothing stored)"
        status: pass
    human_judgment: false
  - id: D6
    description: "The group payments list and page in a browser, and a role change on a fund with a real Safe"
    requirement: CHAIN-02
    verification:
      - kind: manual
        ref: "21-28 (axe states) and 21-30 Run 2"
        status: pending
    human_judgment: true

duration: 1h45m
completed: 2026-11-06
---

# Phase 21 Plan 21: Group payments list, group payment page, role-change nonce Summary

**The group fund tab's "Payments and changes" is now a streamed table of PaymentView rows in the order they go out, 50 per page; the group payment page is PaymentView's page with organizer wording; organizer role changes propose approver changes at the chain nonce under the nonce lock, and fail softly. Along the way: the role-change hooks never fired on Group 2 (fixed), members could not open payment pages (fixed), and the linked-wallet field that deploy claims trust can no longer be edited by hand (Task 4).**

## What was built

**Task 1 (tracer): "Payments and changes" on the group fund tab.**
- The heading row holds h3 "Payments and changes" and, for people who may propose on an active fund, the screen's one primary "Propose a payment" (`btn btn-primary`). CSS puts it at the right from 768px and under the heading below that.
- The list is `GroupTreasuryController::paymentsList()`, a placeholdered `#lazy_builder`, so the page shell never reads the chain. Each row is `PaymentView::row()`: the name linked to the group payment page, "To ‹name or short ID›", Amount text, the mapped badge and "Approvals a of k".
- Order: not yet sent by nonce (next to send on top), then sent, didn't go through, cancelled and replaced (D-28), newest first (executed_at, else created). Which group a payment is in comes from PaymentView's status key, never a nonce comparison here.
- 50 per page. Past 50, `<nav aria-label="Payments pages">` with "Previous page" / "Next page".
- No payments: a nested empty card with h4 "No payments yet" and "When someone proposes a payment, it shows here." The primary stays at the heading only.
- The old hand-built list (TX #, Nonce, `ucfirst()` status, `/ 1e18` with `number_format`, inline Sign/Execute buttons) is gone, and the tab no longer attaches `transaction_manager`.

**Task 2: the group payment page.** `viewTransaction()` is now:
- 404 unless the payment belongs to this group's fund;
- one `recheckExecution()` for a pending payment with a stored hash;
- `PaymentView::page()` with audience group, `can_send` = the group's execute permission, back link to the tab, group payment URLs and the viewer's linked wallet;
- `transaction_manager` kept only when the page offers Approve payment or Send payment (D-15, below).
The route's access now needs `view group_treasury` instead of sign or execute, so members can open the page their list rows link to.

**Task 3: role-change proposals.** `_group_treasury_propose_add_signer()` and `_group_treasury_propose_remove_signer()` get their nonce from `_group_treasury_signer_change_nonce()`, which calls `SafeTransactionService::getNextNonce()` (max of chain and local + 1, under 21-37's lock for the rest of the request). On `NonceUnavailableException` or `RpcException` it logs a `group_treasury` warning with the reason, shows the organizer "The approver change couldn't be proposed because the group fund couldn't be read. Try changing the role again in a minute.", and proposes nothing. The dispatch in `_group_treasury_handle_membership_change()` also catches anything else and logs it, so nothing escapes the relationship hook. The sentinel prev-owner logic and the encoders are unchanged.

**Task 4 (orchestrator): the linked-wallet field.** See "Task 4" below.

## How the must_haves and the orchestrator's musts are met

| Must | Where |
|------|-------|
| Payment rows by PaymentView, order, 50 per page, "Payments pages", settings-change names with "No money moves" | TreasuryPaymentsTest `testListOrderAndBadges`, `testPagerPastFifty`, `testRoleChangeRow`; PaymentViewTest `testSettingsChangeRowMovesNoMoney` |
| Empty state copy; Propose only at the heading, only for proposers, only on an active known-network fund | `testEmptyState`, `testViewerWhoCannotProposeHasNoPrimary`; the propose link is built only in `buildTreasuryView()` (active, registry-known) with `isActive()` |
| Group payment page through PaymentView, organizer wording, one re-check, balance warning from the snapshot | `testGroupPaymentPage`, `testReadyPaymentForMemberAndOrganizer`, `testPendingSendIsRecheckedOnce`; the balance alert is PaymentView's own (PaymentViewTest `testBalanceAlert`) |
| Role changes use getNextNonce; a failed read logs, shows the sentence, never throws | MembershipChangeNonceTest (4 tests) |
| No float maths or number_format | `grep -nE "style=\|1e18\|number_format\|\(float\)"` on the controller prints nothing |
| U42 mapped badges, no raw status | `testListHasNoTechnicalMarkers`, `testGroupPaymentPage`; `ucfirst(` / `\|capitalize` grep on the controller: none |
| D-28 Replaced with the finished, below the next one; its page shows the body line | `testReplacedSortsWithFinished`, `testReplacedPaymentPage` |
| TM-43: role-change proposals under the nonce lock | They call `getNextNonce()`, which takes the lock (NextNonceTest proves the lock; Kernel tests here run on NullLockBackend) |
| **Nonce lock window (30 s):** one membership change takes one nonce read and one save; a bulk role change in one request re-enters the lock per Safe (21-37), and each read is bounded by the RPC timeouts | `_group_treasury_signer_change_nonce()` docblock |
| **D-15 labels** | Decision: members don't need them, so they don't get them (see key-decisions). Tests: `testTabSettingsCarryNoNetworkLabel` (member and organizer tab, real asset resolver: no `networks` key, no label anywhere in settings or HTML), `testMemberPaymentPageCarriesNoNetworkLabel` (member page: no transaction_manager, no label; organizer offered Send: transaction_manager and the label in settings, none in the HTML). No D-15 caller guard was added or touched, so the `SafeUi::organizerNetworkLabel` allowlist (TreasuryLinkForm, the 21-18 trait radios, the one-network note) was not needed here; 21-26 / 21-27 add those guards |
| **No regressions** | ReceiptVerifierTest `testActivePreVerifierRecordIsNeverReverified`, ClaimExpiryTest (with 21-20's copied-owner-list tests) and TreasuryLinkFormTest are green in the full-suite runs below |
| **No alert()** | No JS changed; errors on the payment page stay walletErrors / flow-panel (21-20) |
| **Dev site** | `ddev drush cr` (twice); signed-out GETs only: /user/login 200, /group/5/treasury 302, /group/5/treasury/transaction/2 302 (anonymous is sent to login; no 500). Read-only `drush php:eval` checks for Task 4 (module list, form display components). Nothing created, submitted, signed or enabled; no `drush uli` |

## Task 4: who can write user.field_ethereum_address

**Writers found (repos/siwe_login read only):**

| Path | Finding |
|------|---------|
| siwe_login verified writers | `EthereumUserManager`: `createUserFromAddress()`, `createTempUserWithEmail()`, `createUserWithUsernameAndEmail()`, `createUserFromAddressWithEmail()` (new accounts from a verified SIWE message) and `linkVerifiedAddress()` (its docblock: "The only writer of field_ethereum_address on an existing account (D-12)"). All programmatic `save()`s. No verified-at marker exists anywhere in siwe_login |
| User edit / register form widget | `siwe_login_install()` creates the FieldStorageConfig and FieldConfig only, no form display component. Dev site (read-only `php:eval`): `user.user.default` and `user.user.register` have no `field_ethereum_address` component. But core's default field access allowed edit to the account owner (and so to `administer users`), so an admin placing the widget through Manage form display would have opened it to every user for their own account (proved by the Task 4 RED) |
| REST / JSON:API / GraphQL PATCH | Dev site: jsonapi, rest, serialization, basic_auth, graphql, social_graphql, graphql_oauth, simple_oauth all off. The distribution ships graphql, graphql_oauth and simple_oauth in html/modules/contrib and social_graphql in the profile, none enabled. These paths check field access, so the hook covers them if one is enabled |
| Migrate / import | migrate, migrate_drupal, feeds, user_import, social_user_export: off and not used |
| Other code | repos/safe_smart_accounts, repos/group_treasury, html/modules/custom, html/profiles/custom, docker/, scripts/: reads only (`->get()`, `loadByProperties`, entity queries). No writer |

**Lock (safe_smart_accounts, as scoped):**
- `safe_smart_accounts_entity_field_access()` returns forbidden for 'edit' on `user.field_ethereum_address` for every account, site admins included. Entity form widgets, REST and JSON:API all check it. View access is unchanged.
- `safe_smart_accounts_form_user_form_alter()` sets `#access` FALSE on any `field_ethereum_address` element, before its SIWE early return.
- **ownersMatch() is unchanged.** Because the admin edit is denied too, the only writers left are siwe_login's verified programmatic saves, so no marker is needed (none exists).
- Programmatic saves don't run field access, so the SIWE flow is untouched: `LinkedWalletFieldLockTest::testVerifiedWritersStillSave` calls siwe_login's real `linkVerifiedAddress()` with the hook active and the value persists. Drush / PHP code can still write it, which is a code-level path, not a person's edit.
- **Hand-set value vs ownersMatch():** a hand-set value can't reach storage through the form or any field-access path (`testEditDeniedForEveryone`, `testUserFormWidgetIsNotAccessible`), so the account keeps no linked wallet, and 21-20's `ClaimExpiryTest::testOwnerWithoutLinkedWalletFailsClosed` proves that such a claim stays OWNERS_MISMATCH with nothing stored. That existing guard is named instead of a new one.
- **Follow-up (siwe_login beta9 list):** move this lock into siwe_login, which owns the field; a site running siwe_login without safe_smart_accounts has the same open write path. Recorded in deferred-items.md § From 21-21 (and the orchestrator's 118c737 todo).

## Deviations from Plan

### Auto-fixed issues

**1. [Rule 1 - Bug] The role-change signer sync never fired.**
- **Found during:** Task 3 RED (no proposal was ever created, with the old code too).
- **Issue:** group_treasury implemented `hook_group_relationship_insert/update/delete`; Group 2.3.1's relationship entity type id is `group_content`.
- **Fix:** `group_treasury_group_content_insert/update/delete` added (the group_relationship ones stay for Group 3.x). Consequence: from now on, an organizer role change on an active fund proposes an approver change (as CLAUDE.md and 21-UI-SPEC T1 item 8 describe). Recorded in deferred-items.
- **Commit:** 0138f8c (a separate RED, 21-21-task3b, records the nonce failure once the hooks fire).

**2. [Rule 2 - Missing functionality] Members could not open payment pages.**
- **Found during:** Task 2. `accessTransaction()` required sign or execute, but the list rows link there and T6 has member states ("It has enough approvals. An organizer will send it.").
- **Fix:** access needs `view group_treasury`; the payment must still belong to the group's fund (now null-safe). File outside the plan's list: `src/Access/TreasuryAccessControlHandler.php`. Test: `testPaymentPageAccess`. **Commit:** 555a632.

**3. [Rule 2 - Security] The group payment page 404s another fund's payment** in the controller as well as in access (parity with 21-20's personal page). **Commit:** 555a632.

**4. [Rule 1 - Bug] PaymentView::row() showed "0 ETH" for a settings change** (the page already said "No money moves"). One-line fix in repos/safe_smart_accounts (outside the plan's list; needed by the must_have), with its own RED (c210b13) and GREEN (faa2d6c). 21-24 touches other files in that clone; `git status` was clean before each commit there.

**5. [Rule 3 / performance] The list is a lazy builder** in the controller (`Class::method` callback, `TrustedCallbackInterface`), not inline: rows read the snapshot, which reads the chain when stale. The plan's `->pager(50)` on the entity query isn't used, because the order depends on PaymentState keys; all payments are loaded, sorted, and the page's 50 rendered with `pager.manager`. Recorded in deferred-items (scale note).

**6. [Spec] The pager is a prev/next `<nav aria-label="Payments pages">`,** not core's pager element: neither core's nor socialbase's pager template can carry that aria-label.

**7. [Small] CSS** in `css/treasury-tab.css` (outside the plan's list): the old `.transactions-*` / `.transaction-*` rules replaced by structural `.group-fund-payments*` rules (header layout, 48px empty card, pager list, the 96px chat clearance). No colour. Commit 3a15f3e.

**8. [Test tweaks after RED, behaviour unchanged]**
- TreasuryPaymentsTest installs `system` config (date formats) so the RED failed on behaviour, not on the old list's missing 'short' format.
- The approve/send "no button" checks look for `safe-transaction-sign` / `-execute` buttons, because the recipient's Copy ID is also a `<button>` (555a632).
- The D-15 organizer case uses a ready payment, so the page offers Send payment (555a632).
- MembershipChangeNonceTest's no-proposal check is `assertCount(0)`: the first try serialised an entity into a 51 MB report (0138f8c). The oversized RED artifacts were regenerated.

### Orchestrator Task 4 (outside the plan's list)

`repos/safe_smart_accounts/safe_smart_accounts.module` and the new `tests/src/Kernel/LinkedWalletFieldLockTest.php` (2ed0742 RED, bb9e040 GREEN).

## TDD Gate Compliance

| Task | RED commit | GREEN commit | RED evidence (gsd-tools check tdd-red-evidence) |
|------|-----------|--------------|------------------------------------------------|
| 1 | 2be3f4b (gt) | 3a15f3e (gt) | tdd-red/21-21-task1-red.json: RED_EVIDENCE_OK, 8 of 9 fail (old order, raw statuses, TX #/Nonce, no rows, no pager, old empty text, no lazy builder, label in settings) |
| 1 (ssa row) | c210b13 (ssa) | faa2d6c (ssa) | console only: `Failed asserting that 'Amount 0 ETH' contains "No money moves".` (1 test) |
| 2 | 534cee5 (gt) | 555a632 (gt) | tdd-red/21-21-task2-red.json: RED_EVIDENCE_OK, 6 new tests fail (no PaymentView title, raw badges, no re-check, transaction_manager for a member, member denied) |
| 3 | 7666c81 (gt) | 0138f8c then c831d42 (gt) | tdd-red/21-21-task3-red.json: RED_EVIDENCE_OK (hooks never fire); tdd-red/21-21-task3b-red.json: RED_EVIDENCE_OK after the hook fix (nonce 0 instead of 4 and 7; a proposal despite the failed read) |
| 4 | 2ed0742 (ssa) | bb9e040 (ssa) | tdd-red/21-21-task4-red.json: RED_EVIDENCE_OK, 2 of 3 fail (owner may edit; widget accessible); the SIWE-writer test passes by design |

**Tracer gate (Task 1):** no `gate` attribute; auto mode off (`_auto_chain_active` false, `auto_advance` unset); `human_verify_mode` end-of-phase; verify automated only. Re-run on the committed tree after 3a15f3e: `OK (9 tests, 405 assertions)`; then expanded.

## Test results (copied from the runners)

| Run | Result |
|-----|--------|
| `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests` (final tree bb9e040) | `OK (560 tests, 7786 assertions)`, exit 0, 17:11 |
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/group_treasury/tests` (final tree c831d42, after the ssa Task 4 change) | `OK (100 tests, 3845 assertions)`, exit 0, 07:29 (an earlier run before Task 4: the same count, exit 0) |
| `npx vitest run tests/web3` | `Test Files 3 passed (3)`, `Tests 57 passed (57)` |
| TreasuryPaymentsTest | `OK (15 tests, 650 assertions)` |
| MembershipChangeNonceTest | `OK (4 tests, 124 assertions)` |
| LinkedWalletFieldLockTest | `OK (3 tests, 49 assertions)` |
| PaymentViewTest | `OK (20 tests, 694 assertions)` |
| TreasuryTabRenderTest / TreasuryStatesTest / TreasuryUnlinkTest / TreasuryLinkFormTest (after Tasks 1-2) | `OK (7 tests, 244 assertions)` / `OK (11 tests, 385 assertions)` / `OK (7 tests, 272 assertions)` / `OK (29 tests, 1214 assertions)` |
| Plan greps on the controller | `PaymentView::row` 3, `PaymentView::page` 1; `style=\|1e18\|number_format\|(float)` none; `Sign Transaction\|Execute Transaction\|sequential nonce` 0; `ucfirst(\|capitalize` none |
| Plan greps on the module | `getNextNonce` 4 lines; `sort('nonce', 'DESC')` 0 |

ReceiptVerifierTest (incl. `testActivePreVerifierRecordIsNeverReverified`), ClaimExpiryTest (incl. 21-20's copied-owner-list tests) and TreasuryLinkFormTest ran green inside those full suites. Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call, group_treasury with `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`.

## Commits

repos/group_treasury (branch 21-real-reads, not pushed):
- 2be3f4b test: group payments list (21-21)
- 3a15f3e feat: group payments list (U14, U31, U42, 21-21)
- 534cee5 test: group payment page (21-21)
- 555a632 feat: group payment page (U18, U44, 21-21)
- 7666c81 test: role-change proposals use the chain nonce (21-21)
- 0138f8c fix: the role-change signer sync fires on Group 2 (21-21)
- c831d42 fix: role-change proposals use the chain nonce (CHAIN-02, 21-21)

repos/safe_smart_accounts (branch 21-real-reads, not pushed):
- c210b13 test: a settings change's payment row moves no money (21-21)
- faa2d6c fix: a settings change's payment row says no money moves (21-21)
- 2ed0742 test: nobody can hand-edit the linked wallet a deploy claim trusts (21-21)
- bb9e040 fix: the linked wallet field can't be edited by hand (21-21)

fresh3: the docs commit (this SUMMARY, deferred-items.md, tdd-red/21-21-*, ROADMAP.md if its progress command changes it).

## Steps skipped under the orchestrator's rule 3

- `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision), `state.record-session`: not run; STATE.md not edited.
- `requirements.mark-complete CHAIN-02 CHAIN-03`: not run.
- `gsd query commit` for the docs commit: not used (it stages STATE.md); a pathspec-only `git commit --only` instead.
- `roadmap update-plan-progress 21`: run only because ROADMAP.md had no other uncommitted hunk (see the final report).

## Known Stubs

None.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: access-widened | repos/group_treasury/src/Access/TreasuryAccessControlHandler.php | Group payment pages now open to `view group_treasury` (members), was sign or execute. They show what the list shows (T-21-58 accepts that); approve and send stay guarded by safe_smart_accounts' endpoints |
| threat_flag: behaviour-enabled | repos/group_treasury/group_treasury.module | The role-change signer sync now fires (Group 2 hook names). An organizer role change on an active fund creates a pending approver-change proposal; it still needs the Safe's owners to approve and send it |
| threat_flag: tightening | repos/safe_smart_accounts/safe_smart_accounts.module | Edit on user.field_ethereum_address is forbidden for everyone, closing a hand-edit path to the wallet ownersMatch() trusts |

## Next

- 21-22 / 21-23: the group propose form should redirect to the group payment page with "Payment proposed. Organizers can now approve it." For a member, that page has no transaction_manager (D-15), so the focus-on-load must come from group_treasury's `treasury_forms` (`data-group-treasury-focus`) rather than transaction-manager.js; `viewTransaction()` doesn't take the proposed message yet.
- 21-26 / 21-27: see deferred-items § From 21-21 on what drupalSettings carry for an organizer offered Approve or Send.
- siwe_login beta9: move the field-access lock into siwe_login.

## Self-Check: PASSED
