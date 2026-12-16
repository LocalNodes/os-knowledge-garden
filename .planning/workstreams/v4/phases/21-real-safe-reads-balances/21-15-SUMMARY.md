---
phase: 21-real-safe-reads-balances
plan: 15
subsystem: group_treasury
status: complete
tags: [refresh-balances, flood, csrf, fund-states, setup-not-finished, network-unknown, u17, u28, u31, u41, d-15, chain-01, chain-03, chain-04, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-09: SafeSnapshotService::refresh() (15 s per-Safe minimum, a failure counts as an attempt) and cacheTag(); 21-10: SafeUi::inlineAlert/updatedStamp/testNetworkBanner; 21-12: TreasuryViewBuilder (fundSection, placeholder, lazyCard, approvers), the group_treasury_fund template, GroupTreasuryKernelTestBase; 21-13: ReceiptStatusUpdater::recheckDeployment() (acts on deploying only; applyDeployment returns NULL for active)"
provides:
  - "Form\\TreasuryRefreshForm (FormBase, id group_treasury_refresh_form; buildForm($form, $form_state, ?int $safe_account_id = NULL); consts FLOOD_NAME 'group_treasury.refresh', FLOOD_THRESHOLD 6, FLOOD_WINDOW 60, FRAGMENT 'group-fund-balances'); redirect query flags ?refreshed=1 and ?refresh=refused, fragment group-fund-balances"
  - "TreasuryViewBuilder::emptySection(GroupInterface), setupSection(GroupInterface, SafeAccountInterface); constructor gains @form_builder and @request_stack; lazyCard() cache context url.query_args:refresh"
  - "group_treasury_fund template variables note, planned, refresh, refresh_notice (actions kept, still NULL, for 21-17)"
  - "GroupTreasuryController constructor gains @safe_smart_accounts.network_registry and @safe_smart_accounts.receipt_status_updater; buildPendingDeploymentView() removed; recheckDeployment() helper"
  - "Library group_treasury/treasury_refresh (js/treasury-refresh.js; core/drupal, core/once), behavior groupTreasuryRefresh"
  - "Removed: theme hooks group_treasury_tab, group_treasury_error and templates group-treasury-tab.html.twig, group-treasury-error.html.twig"
  - "Kernel TreasuryRefreshTest (7), TreasuryStatesTest (9)"
affects: [21-17, 21-18, 21-21, 21-27, 21-28, 21-29]

actuals:
  tokens: 18859      # chars/4 over git diff 1590274..b76dd12 in repos/group_treasury (75435 chars)
  tasks: 3
  commits: 5         # MEASURED: git -C repos/group_treasury rev-list --count 1590274..HEAD = 5
plan_head_before: "repos/group_treasury 1590274c4f6b36a677ac99ad356c109528d08098"
plan_head_after: "repos/group_treasury b76dd122313ce09f0003cb46d0db43a4f62a6cd3"

tech-stack:
  added: []
  patterns:
    - "A Form API form inside a lazy builder: built before anything else in the builder, so its POST (BigPipe stays off for non-cacheable methods; render cache is skipped on POST) redirects before the card reads the chain"
    - "Build arguments, not posted values, name the Safe; submit re-checks that the Safe is a group fund the viewer may view"
    - "Query-flag UI (refused notice) varies the cached card through url.query_args:refresh"

key-files:
  created:
    - repos/group_treasury/src/Form/TreasuryRefreshForm.php
    - repos/group_treasury/js/treasury-refresh.js
    - repos/group_treasury/tests/src/Kernel/TreasuryRefreshTest.php
    - repos/group_treasury/tests/src/Kernel/TreasuryStatesTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-15-task{1,2}-red.{json,xml} + -console.txt
  modified:
    - repos/group_treasury/src/Service/TreasuryViewBuilder.php
    - repos/group_treasury/src/Controller/GroupTreasuryController.php
    - repos/group_treasury/templates/group-treasury-fund.html.twig
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/group_treasury.services.yml
    - repos/group_treasury/group_treasury.libraries.yml
    - repos/group_treasury/css/treasury-tab.css
  deleted:
    - repos/group_treasury/templates/group-treasury-tab.html.twig
    - repos/group_treasury/templates/group-treasury-error.html.twig

key-decisions:
  - "The refresh form is one instance per card: in the stamp row (new variable refresh) when values show, or as the read-failed alert's one action, never both. The card's actions variable stays NULL for 21-17's Manage section, which the spec puts outside the card"
  - "Flood is checked and registered in submitForm() (not validate), so a refused submit still gets its ?refresh=refused redirect; register runs only on an allowed submit. Identifier 'uid:<uid>' as planned; anonymous viewers, if a site grants them the view permission, share 'uid:0'"
  - "A refresh inside the 15 s minimum still redirects with ?refreshed=1 (focus on Balances, 'Updated just now', no message), as T2's 'Refresh skipped' says"
  - "Error copy rule: 21-13's failed verdict clears the claimed address, so error with no valid address = 'No group fund was created on the public record.'; error with an address still stored = the 'We couldn't confirm…' variant with the public record link for that address"
  - "Planned settings (saved signers and threshold, badge 'Planned') show only in the pending/deploying organizer view, not in the error view"
  - "Organizer = group permission 'manage group_treasury'. 'Finish setting up the group fund' links to safe_smart_accounts.user_account_manage for the account's user, shown only when Url::access() allows the viewer (access cacheability merged)"
  - "Network not in the registry: the tab renders only the fund section (its alert); the payments list and Propose are left out, since amounts can't be named without the network's currency and nothing can be proposed"
  - "A deploying fund with a stored hash whose re-check is still unconfirmed (or threw) is returned with max-age 0, so the next view checks again; a confirmed re-check falls through to the active card in the same request"

patterns-established:
  - "group_treasury Kernel tests that save a SafeConfiguration add the safe_configuration.safe_1..50 schema exclusions in the test class (as safe_smart_accounts' SafeKernelTestBase does)"
  - "Programmed Kernel submits read the redirect after setProgrammed(FALSE): FormState::getRedirect() hides it for programmed forms"

requirements-completed: []   # CHAIN-03, CHAIN-01 not marked (orchestrator rule 3)

coverage:
  - id: D1
    description: "Refresh round trip: a submit for a 2-minute-old snapshot reads the chain, stores read_at = now and the new raw balance, invalidates safe_snapshot:<id> (a tagged cache item is gone) and redirects to group_treasury.treasury for the group with query refreshed=1 and fragment group-fund-balances"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "repos/group_treasury/tests/src/Kernel/TreasuryRefreshTest.php#testRefreshReadsChainAndRedirects"
        status: pass
    human_judgment: false
  - id: D2
    description: "Flood: six submits pass; 20 s later (past the 15 s minimum, inside 60 s) the seventh sends no RPC, redirects with refresh=refused and leaves read_at as it was; the landing card shows exactly one role=status alert-warning reading the refused copy, 'Updated just now', 0.52 ETH and one 'Refresh balances' button; another member is still allowed; constants 'group_treasury.refresh', 6, 60; the card has the url.query_args:refresh context"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "TreasuryRefreshTest#testSeventhSubmitInAMinuteIsRefused, #testFloodConstants, #testCardVariesByRefreshFlag"
        status: pass
    human_judgment: false
  - id: D3
    description: "15 s boundary and button: a submit 10 s after a read sends nothing, redirects refreshed=1, and the card reads 'Updated just now' with no alert; a fresh card has one 'Refresh balances' button inside the stamp row and none reading 'Refresh' alone; after a failed read the only button is the alert's action"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "TreasuryRefreshTest#testSubmitWithinFifteenSecondsSkipsRead, #testFreshCardHasRefreshBalancesButton, #testReadFailedAlertCarriesTheOnlyButton"
        status: pass
    human_judgment: false
  - id: D4
    description: "States: member with no fund sees the h2 'This group doesn't have a group fund yet' and the member sentence, no a/button/input/form; organizer of a pending fund sees the warning alert with the exact copy, the Finish link to /user/<uid>/safe-accounts/<id>, 'Needs 2 of 3 organizers to approve a payment.', the 'Planned' badge, 3 approver rows with '(you)', no table, no network label, no 'Sepolia', 'Deploy Safe', 'blockchain' or 'Propose', no RPC; an organizer who can't open the account gets the alert without the link; a member of a deploying fund sees only the one sentence"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "repos/group_treasury/tests/src/Kernel/TreasuryStatesTest.php#testMemberSeesEmptyStateWithoutAction, #testOrganizerSeesSetupNotFinishedWithPlannedSettings, #testOrganizerWithoutAccessGetsNoFinishLink, #testMemberSeesOnlyTheSentenceWhileDeploying"
        status: pass
    human_judgment: false
  - id: D5
    description: "Re-check: a deploying fund with the receipt-deploy-141 hash and a registry entry naming the 1.4.1 factory is re-checked once (one eth_getTransactionReceipt), becomes active and the card renders Balances and 0.52 ETH in the same view; with a null receipt it stays deploying, shows the setup alert with 'Needs 1 of 1…', and the build has max-age 0"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "TreasuryStatesTest#testDeployingWithConfirmedReceiptBecomesActive, #testDeployingWithPendingReceiptStaysAndIsNotCached"
        status: pass
    human_judgment: false
  - id: D6
    description: "Error and network: error with no claimed address shows the danger alert 'Setting up the group fund didn't finish. No group fund was created on the public record.' with the Finish link and no 'We couldn't confirm'; error with an address shows the confirm-on-the-public-record copy and the explorer link for that address; a fund on 'retired_net' shows only the danger alert with its exact copy, no Balances, no 'ETH' anywhere in the HTML, no approvers, no Propose, no zero, no RPC"
    requirement: CHAIN-04
    verification:
      - kind: integration
        ref: "TreasuryStatesTest#testErrorWithoutConfirmedReceiptSaysNothingWasCreated, #testErrorWithClaimedAddressPointsToPublicRecord, #testNetworkNotInRegistry"
        status: pass
      - kind: other
        ref: "! grep -nE \"ucfirst\\(\\$treasury->getNetwork|deployed to the blockchain|Deploy Safe\" repos/group_treasury/src/Controller/GroupTreasuryController.php -> no lines"
        status: pass
    human_judgment: false
  - id: D7
    description: "Behavior and dead code: js/treasury-refresh.js passes node --check and uses Drupal.t (2 calls); group_treasury_tab / group_treasury_error appear nowhere in src, the .module or modules/; group-treasury-tab.html.twig is gone; the live tab attaches group_treasury/treasury_refresh"
    requirement: CHAIN-03
    verification:
      - kind: other
        ref: "node --check repos/group_treasury/js/treasury-refresh.js && ! grep -rn \"group_treasury_tab\\|group_treasury_error\" repos/group_treasury/src repos/group_treasury/group_treasury.module repos/group_treasury/modules -> exit 0"
        status: pass
      - kind: manual
        ref: "Focus landing on Balances after a real refresh, and the in-flight spinner, were not exercised in a browser (no POST on the dev site, per the orchestrator's rule)"
        status: pending
    human_judgment: true

duration: 15min
completed: 2026-11-06
---

# Phase 21 Plan 15: Refresh balances and the fund tab's other states Summary

**"Refresh balances" is now a flood-limited Form API POST beside the stamp: 6 refreshes per person per minute (core flood `group_treasury.refresh`, `uid:<uid>`), then `SafeSnapshotService::refresh()` with its 15 s per-Safe minimum, then a reload at `#group-fund-balances` with focus on the Balances heading. The tab also says what's happening in every state that isn't "a fund with balances": no fund (members), setup not finished (organizer alert with "Finish setting up the group fund" and the Planned approvers; a single sentence for members), setup didn't finish (two copies, chosen by whether an address is still claimed), and network not set up on this site. A stored deployment hash is re-checked once per view. The old inline-styled tab template and the old error template are gone.**

## Performance

- **Started:** 2026-11-06T14:51:11Z
- **Completed:** 2026-11-06T15:06:30Z for the code, plus checks and this summary
- **Tasks:** 3 (Task 1 tracer + TDD, Task 2 TDD, Task 3 auto)
- **Files:** group_treasury 13 (4 created, 7 modified, 2 deleted); fresh3: this summary and 6 tdd-red files

## Accomplishments

- **TreasuryRefreshForm (T1/T2, CHAIN-03):** the form token is the CSRF check. The Safe id is a build argument the card's lazy builder sets on the server, and submit also checks that the Safe is a group fund the viewer may view. A refused submit reads nothing and redirects with `?refresh=refused`. An allowed one calls `flood->register()` and then `refresh()`, and redirects with `?refreshed=1`. The card builds the form before it reads the snapshot. On the POST (BigPipe and the render cache are off for non-GET requests), the submit therefore redirects before the card reads anything.
- **Card:** the button sits in a new stamp row (`.group-fund-card__stamp-row`) beside "Updated…" or "Last known…". After a failed read it becomes the warning alert's one action, and the stamp row has no second button. The refused notice is a `role="status"` warning next to the stamp, and the values stay labelled as before. The card varies by `url.query_args:refresh`.
- **States (U17, U31, UI-C 2/16/17/18/28):** `TreasuryViewBuilder::emptySection()` and `setupSection()` are new. The controller now dispatches in this order: no fund, then pending/deploying (`recheckDeployment()` first), then error, then network unknown, then the card. The "deployed to the blockchain" view, `ucfirst(network)` and "Deploy Safe" are gone. No network name shows in any state (D-15).
- **Behavior (U28):** `js/treasury-refresh.js` disables the button on submit, adds a spinner (`aria-hidden`) and shows "Refreshing balances…". After `?refreshed=1` it focuses `#group-fund-balances` and removes the flag with `history.replaceState`. The focus step runs only in the attach that finds the streamed heading. It also removes `?refresh=refused` once the notice is on the page, so a reload doesn't repeat the notice.
- **U41:** the `group_treasury_tab` and `group_treasury_error` theme hooks and both templates are deleted.

## Task Commits

repos/group_treasury (branch 21-real-reads), not pushed:

1. **Task 1 RED:** `bf283e0` test: refresh balances (21-15)
2. **Task 1 GREEN:** `82e7ede` feat: flood-limited Refresh balances (CHAIN-03, 21-15)
3. **Task 2 RED:** `3ad29d5` test: fund states (21-15)
4. **Task 2 GREEN:** `7d87c96` feat: group fund states (U17, U31, CHAIN-04 empty, 21-15)
5. **Task 3:** `b76dd12` refactor: refresh behavior; remove dead treasury templates (U28, U41, 21-15). This commit deletes the two template files on purpose.

repos/safe_smart_accounts: no commits (not in this plan's files).

fresh3 (main): the docs commit for this SUMMARY and the tdd-red files.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit` and passed through `gsd_run check tdd-red-evidence`. Both returned `RED_EVIDENCE_OK` (`target_test_failed`).

| Task | RED result | Why it failed |
|------|-----------|---------------|
| 1 (`bf283e0`) | `Tests: 7, Assertions: 192, Errors: 4, Failures: 3` (exit 2) | 4 errors on the missing `TreasuryRefreshForm` class ("could not be found or loaded"). 2 failures: no "Refresh balances" button on the card (0, expected 1). 1 failure: no `url.query_args:refresh` context. setUp ran |
| 2 (`3ad29d5`) | `Tests: 9, Assertions: 260, Errors: 1, Failures: 8` (exit 2) | The old views: the "treasury Safe" message, the "deployed to the blockchain" pending view and no member sentence. A deploying fund was never re-checked. An error fund with an address got the active card, which read the chain ("Mock queue is empty"). For a network-unknown fund, Propose still showed. setUp, the SafeConfiguration save and the factory/version registry save ran |

An earlier Task 2 attempt died on a PHP fatal: a private `render()` helper clashed with `KernelTestBase::render()`. I renamed the helper, and the recorded RED is the first real run.

GREEN: Task 1 `OK (7 tests, 248 assertions)`, exit 0. Task 2 `OK (9 tests, 301 assertions)`.

**Tracer gate (Task 1):** no `gate` attribute, auto mode off (`auto_advance` unset), `human_verify_mode` end-of-phase, automated-only verify. I re-ran the verify on the committed tree after `82e7ede` (`OK (7 tests, 248 assertions)`), then expanded to Tasks 2 and 3.

## Verification

| Check | Result |
|-------|--------|
| `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh repos/group_treasury/tests` (final tree b76dd12) | `OK (56 tests, 1478 assertions)`, 01:34, exit 0 |
| `npx vitest run tests/web3` | `Test Files 1 passed (1)`, `Tests 6 passed (6)` |
| `grep -n "const FLOOD_THRESHOLD" src/Form/TreasuryRefreshForm.php` | `38:  public const FLOOD_THRESHOLD = 6;` |
| Task 2 grep (ucfirst network / blockchain / Deploy Safe in the controller) | no lines |
| `node --check js/treasury-refresh.js` and the dead-hook grep | exit 0; no lines |
| `test ! -e templates/group-treasury-tab.html.twig` | true |
| `grep -c "Drupal.t(" js/treasury-refresh.js` | 2 |
| Hex colours in css/treasury-tab.css; `localnodes` / `--ln-` in group_treasury css, templates, js (21-14 gate) | no lines |
| `ddev drush cr`, then `curl /user/login` | 200 |

Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call, from the fresh3 root. repos/safe_smart_accounts was not touched, so its suite wasn't run.

## What /group/5/treasury shows a member now

Fetched with GET only, through a `drush uli` session for uid 13 and the `big_pipe_nojs=1` cookie (200):

- The Test network banner, then "Group fund" and "The group fund is held in a shared account that needs several organizers to approve payments."
- **Balances:** "Ether 0.0009 ETH", "USDC 0 USDC"
- **Stamp row:** "Updated just now", then the **"Refresh balances"** button: a `<form class="group-treasury-refresh-form" action="/group/5/treasury" method="post">` with `<button … type="submit" name="op" value="Refresh balances">`. The aggregated JS includes `group_treasury/treasury_refresh`.
- **Who approves payments:** "Needs 1 of 1 organizers to approve a payment."; "proofoftom2 (you)"
- "See the public record on Blockscout (opens another site)"; Account details with Account ID `0x3E852dEF104033D32EB20f45e0A82B76a37BF142` and Copy ID
- No "Sepolia" or "ethereum_sepolia" anywhere in the page (D-15)
- Below it, the kept payments list under "Payments and changes"

Viewing ran `current()`, which may write the snapshot. That is product behaviour (21-09). I didn't submit Refresh and wrote nothing else.

## Decisions Made

See `key-decisions` in the frontmatter.

## Deviations from Plan

1. **[Plan mismatch, template variable] Refresh is rendered through a new `refresh` variable in a stamp row, not through `actions`.** The spec puts the button beside the stamp and the Manage section outside the card (T1 item 9). `actions` therefore stays NULL for 21-17, and WINDOWS stub 31 stays open, now for 21-17 only. I didn't edit the ledger. I also added `refresh_notice`, `note` and `planned` to the theme hook. Commits `82e7ede`, `7d87c96`.
2. **[Rule 2, T-21-37] Submit checks the viewer.** The Safe comes from a server-side build argument, never a posted value. On submit, the form also loads the Safe's group(s) and needs `view group_treasury` there before it reads anything or redirects. Commit `82e7ede`.
3. **[Rule 2, cache] `url.query_args:refresh` on the card**, so the refused notice is never served from cache to other viewers or other URLs. Commit `82e7ede`.
4. **[Rule 1, cache] max-age 0 on a still-unconfirmed deploying fund.** Without it, Dynamic Page Cache would serve the setup view and the "re-checked once per view" must_have wouldn't hold after the first view. Commit `7d87c96`.
5. **[Plan scope] Network unknown leaves out the payments list.** The plan's behaviour asks for no "ETH" in the HTML, and the kept list prints "… ETH" amounts. The spec hides Propose in this state too. Commit `7d87c96`.
6. **[Spinner] The spinner is a theme-neutral ring in css/treasury-tab.css (`currentColor`, none under `prefers-reduced-motion`), not the socialbase spinner atom.** group_treasury is a generic drupal.org module and can't name the socialbase library, and socialbase's `.spinner` is a 70px block meant for page loads. css/treasury-tab.css isn't in Task 3's file list. Commit `b76dd12`.
7. **[Small addition] The JS also removes `?refresh=refused`** after the notice has shown, so a reload doesn't repeat it. Commit `b76dd12`.
8. **[Plan move] The theme hook variables for Task 1 (`refresh`, `refresh_notice`) went into group_treasury.module in Task 1's commit.** The plan lists the .module only under Task 3. The library is registered and attached in Task 3, as planned. Task 1 didn't attach the library early, so no commit references a library that doesn't exist.
9. **[Test infra] TreasuryStatesTest adds its own `getConfigSchemaExclusions()`** for `safe_configuration.safe_1..50`, as safe_smart_accounts' base does, rather than editing GroupTreasuryKernelTestBase. It sets the registry entry's factory and `safe_version` in the test.
10. **[Test fixes during GREEN]** TreasuryRefreshTest reads the redirect after `setProgrammed(FALSE)`, because `FormState::getRedirect()` returns FALSE for programmed submits. One TreasuryStatesTest XPath matched the Test network banner, which is also `alert-warning`; it now matches `safe-inline-alert`. Both were test bugs, not behaviour changes.
11. **[Extra tests]** Beyond the planned 4 + 6: the per-person flood limit, the read-failed alert holding the only button, the cache context, the flood constants, an organizer with no access to the account getting no link, the unconfirmed re-check staying uncached, and the error-with-address variant.

No must_have was weakened.

## Steps skipped under the orchestrator's rule 3

- Every `state.*` verb: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision) and `state.record-session`. STATE.md was not touched.
- `requirements.mark-complete CHAIN-03 CHAIN-01` was not run.
- `roadmap update-plan-progress 21` is run after this summary only if ROADMAP.md has no other uncommitted hunk. It had none at the time of writing; the result is in the docs commit.
- No WINDOWS.md entries were appended or edited (see deviation 1).

## Issues Encountered

- With `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`, every run exited 0. That prefix is the 21-12 workaround for Group 2.3.1's own deprecations.
- None of the dev-site checks needed more than `ddev drush cr` and GET.

## Known Stubs

- `actions` on the group_treasury_fund card is still always NULL (WINDOWS 31). 21-17 fills it or places Manage outside the card.
- The organizer's no-fund state still shows the old inline create form. The plan leaves that to 21-17, which brings the two choice cards. It is not new in this plan.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: dos | repos/group_treasury/src/Controller/GroupTreasuryController.php | Any viewer's GET of a deploying fund with a stored hash re-checks the receipt (one RPC call, or several) and the page is uncached while it stays unconfirmed. There's no per-person or per-Safe limit on this read. The state is transient, and 21-18 adds the 30-minute expiry of pending claims. A minimum interval like refresh's 15 s would bound it if needed |

T-21-37 (flood 6/60 s per person plus the 15 s minimum), T-21-38 (Form API token) and T-21-39 (fixed copy per state, no exception text, no network name) are mitigated as planned.

## Self-Check: PASSED

- FOUND: repos/group_treasury/src/Form/TreasuryRefreshForm.php, js/treasury-refresh.js, tests/src/Kernel/TreasuryRefreshTest.php, tests/src/Kernel/TreasuryStatesTest.php
- GONE (intended): templates/group-treasury-tab.html.twig, templates/group-treasury-error.html.twig
- FOUND in group_treasury 21-real-reads (merge-base --is-ancestor): bf283e0, 82e7ede, 3ad29d5, 7d87c96, b76dd12
- FOUND: tdd-red/21-15-task1-red.{json,xml}, -console.txt; tdd-red/21-15-task2-red.{json,xml}, -console.txt
