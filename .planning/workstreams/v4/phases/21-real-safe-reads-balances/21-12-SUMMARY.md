---
phase: 21-real-safe-reads-balances
plan: 12
subsystem: group_treasury
status: complete
tags: [group-fund-tab, lazy-builder, bigpipe, snapshot, never-zero, d-15, chain-01, chain-02, chain-03, u15, u16, u41, u43, tdd, phpunit-kernel]

requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-09: SafeSnapshotService::current(), SnapshotResult states, BalanceSet::rowAmount, ChainSnapshotStore::key; 21-10: SafeUi (testNetworkBanner, shortId, amount, updatedStamp, inlineAlert, LIBRARY, STAMP_MAX_AGE); 21-05: NetworkRegistry::forAccount/explorerAddressUrl/cacheTags; 21-06: the tab's interim checker view (replaced here); 21-11: rpc.fresh_seconds in settings"
provides:
  - "Service\\TreasuryViewBuilder (service group_treasury.view_builder; args snapshot_service, network_registry, entity_type.manager, current_user, config.factory, date.formatter, datetime.time), implements TrustedCallbackInterface: fundSection(GroupInterface, SafeAccountInterface), placeholder(GroupInterface, SafeAccountInterface), lazyCard(int $group_id, int $safe_account_id), approvers(array $owners), static trustedCallbacks() ['lazyCard']"
  - "Theme hook group_treasury_fund (variables state, balances, stamp, alert, approvers, threshold_sentence, explorer_link, account_id, actions; all default NULL) and templates/group-treasury-fund.html.twig"
  - "Test base Drupal\\Tests\\group_treasury\\Kernel\\GroupTreasuryKernelTestBase: createSiteUser(), createFundGroup(array $options): array{group, safe, network}, queueSafeRead('sepolia'|'base'), queueNativeBalance(), queueResult(), queueFixtures(), queueConnectFailure(), uintResult(), stringResult(), setSnapshot(array), nativeRow(), renderCard(), dom(), text(), settable clock (NOW 1_800_000_000)"
  - "Kernel TreasuryBalancesTest (10), TreasuryReadStateTest (8), TreasuryTabRenderTest (7)"
  - "GroupTreasuryController: constructor takes group_treasury.view_builder instead of the accessibility checker; buildInaccessibleView() deleted"
affects: [21-15, 21-17, 21-21, 21-27, 21-28, 21-29]

actuals:
  tokens: 21441      # chars/4 over git diff 46e6174..1590274 in repos/group_treasury (85764 chars)
  tasks: 3
  commits: 6         # MEASURED: git -C repos/group_treasury rev-list --count 46e6174..HEAD = 6
plan_head_before: "repos/group_treasury 46e617411186f3f2d30cb3a72cf1d408438c0a06"
plan_head_after: "repos/group_treasury 1590274c4f6b36a677ac99ad356c109528d08098"

tech-stack:
  added: []
  patterns:
    - "Page shell renders at once; chain values live only in a #lazy_builder card (create_placeholder + skeleton preview) that BigPipe streams"
    - "One state-driven template: values only from a stored successful read; after a failure they carry 'Last known'; with none, only the alert"
    - "Owner to account: user query on field_ethereum_address IN (lowercase, EIP-55), compared lowercase in PHP, chain order kept"

key-files:
  created:
    - repos/group_treasury/src/Service/TreasuryViewBuilder.php
    - repos/group_treasury/templates/group-treasury-fund.html.twig
    - repos/group_treasury/tests/src/Kernel/GroupTreasuryKernelTestBase.php
    - repos/group_treasury/tests/src/Kernel/TreasuryBalancesTest.php
    - repos/group_treasury/tests/src/Kernel/TreasuryReadStateTest.php
    - repos/group_treasury/tests/src/Kernel/TreasuryTabRenderTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/tdd-red/21-12-task{1,2,2-balances,3}-red.{json,xml} + -console.txt
  modified:
    - repos/group_treasury/group_treasury.services.yml
    - repos/group_treasury/group_treasury.module
    - repos/group_treasury/src/Controller/GroupTreasuryController.php
    - repos/group_treasury/css/treasury-tab.css

key-decisions:
  - "TreasuryViewBuilder::fundSection() returns the whole group fund section (banner, h2, first mention, placeholder); the controller and the test base render that one path, so the banner can't render twice and every order assertion goes through the code the page uses"
  - "The controller doesn't read the chain: the payments list's threshold (approval count, Execute gate) is SafeAccount.threshold, which SafeSnapshotService sets to the chain's after every successful read (D-23). 21-21 rebuilds that list"
  - "lazyCard handles every SnapshotResult state: fresh; read_failed and not_safe (warning alert, last-known values or none); chain_mismatch (danger alert to everyone, 'this group fund's network', last-known values if any); network_unknown (the Copywriting Contract 'isn't set up on this site' alert, nothing else)"
  - "Card cacheability: max-age rpc.fresh_seconds (read like the service: positive int or digit string, else 60), tags group:<gid>, safe_account:<sid>, safe_snapshot:<sid>, config:safe_network_list, user_list when names show; context user ('(you)', T-21-31). A read-failed alert's 'from 3 hours ago' also caps max-age at 60"
  - "lazyCard renders nothing (cache tags only) when the Safe isn't the group's fund, so a placeholder can't be pointed at another account"
  - "Owner lookup isn't access checked but is limited to active accounts and display names; the profile link shows only when the viewer may open the profile"
  - "Asset column: the native currency by its registry name ('Ether'), a token by its BalanceSet symbol (on-chain, sanitized, else the registry label)"

patterns-established:
  - "group_treasury Kernel tests extend GroupTreasuryKernelTestBase (Group + safe_smart_accounts on a mocked http_client and a settable clock; fixtures read from safe_smart_accounts/tests/fixtures/rpc)"

requirements-completed: []

coverage:
  - id: D1
    description: "Tracer: a linked active Safe on a test registry entry renders Group fund, Balances, 'Ether 0.52 ETH' from a chain read, 'Updated just now', 'Needs 1 of 1 organizers to approve a payment.' and one approver row; no bare '0 ETH'; a real zero reads '0 ETH'"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "repos/group_treasury/tests/src/Kernel/TreasuryBalancesTest.php#testCardRendersChainBalanceAndApprovers, #testRealZeroReadsZero"
        status: pass
    human_judgment: false
  - id: D2
    description: "Tokens after the native row in registry order with on-chain decimals ('USDC 120.5 USDC'); on-chain symbol escaped (&lt;b&gt;); owners in chain order, 'Ana Ruiz (you)' linked to /user/<uid>, the other a Short ID with 'Copy ID for approver ‹short›'; an address stored EIP-55 still matches; each row starts with an aria-hidden svg using #icon-person; no emoji; Account details with Account ID, full checksummed ID, 'Copy ID for the group fund' and no network label; public record link from the registry, same tab, hidden '(opens another site)', omitted with no explorer"
    requirement: CHAIN-02
    verification:
      - kind: integration
        ref: "TreasuryBalancesTest#testTokensFollowNativeInRegistryOrder, #testOnChainSymbolIsEscaped, #testApproverNamesAndViewer, #testOwnerStoredMixedCaseStillMatches, #testApproverRowsUseSpriteIconAndNoEmoji, #testAccountDetailsShowIdWithoutNetworkName, #testPublicRecordLink, #testNoExplorerNoLink"
        status: pass
    human_judgment: false
  - id: D3
    description: "Never zero on failure: a stale snapshot whose re-read fails shows the warning alert, 'from 3 hours ago', 'Ether Last known: 0.52 ETH', 'Last known 3 hours ago', 'Last known: needs 1 of 1…', no role=alert, no danger; a stored failure is served with no RPC; never read shows the alert only (no table, no approvers, no ETH); not a Safe likewise; one unreadable token shows 'Couldn't read this right now' in its cell only; the never-zero regex finds nothing in any of them"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "repos/group_treasury/tests/src/Kernel/TreasuryReadStateTest.php#testFailedReadShowsLastKnownValues, #testStoredFailureIsServedWithoutRead, #testNeverReadShowsNoValues, #testNotASafeShowsNoValues, #testOneTokenFailure"
        status: pass
    human_judgment: false
  - id: D4
    description: "Chain mismatch: one danger alert with the exact 'this group fund's network' copy for organizer and member, no registry label, no table; with a last-known snapshot the values stay labelled; network not in the registry: its fixed alert, no Balances, no ETH, no RPC"
    requirement: CHAIN-01
    verification:
      - kind: integration
        ref: "TreasuryReadStateTest#testChainMismatchForOrganizerAndMember, #testChainMismatchKeepsLastKnownLabelled, #testNetworkNotInRegistry"
        status: pass
    human_judgment: false
  - id: D5
    description: "treasuryTab() sends no RPC and returns a #lazy_builder [group_treasury.view_builder:lazyCard, [gid, sid]] with #create_placeholder TRUE and a preview with aria-busy=true and hidden 'Loading balances'; the rendered tab shows banner, 'Group fund', the first mention, Balances, 0.52 ETH, 'Payments and changes' in that order; 'Safe Address:', 'Network:', 'Balance:', 'Signers' and inline styles are gone; card max-age 60 (45 when rpc.fresh_seconds is 45), the four tags and the user context; banner follows is_testnet; a foreign Safe id renders nothing"
    requirement: CHAIN-03
    verification:
      - kind: integration
        ref: "repos/group_treasury/tests/src/Kernel/TreasuryTabRenderTest.php (7 tests)"
        status: pass
      - kind: other
        ref: "! grep -nE \"#[0-9a-fA-F]{3}\\b|#[0-9a-fA-F]{6}\\b\" repos/group_treasury/css/treasury-tab.css -> no lines"
        status: pass
    human_judgment: false
  - id: D6
    description: "Live dev site, GET only, as group 5 member uid 13 (drush uli session, big_pipe_nojs=1): /group/5/treasury shows the Test network banner, 'Ether 0.0009 ETH', 'USDC 0 USDC', 'Updated just now', 'Needs 1 of 1 organizers to approve a payment.', approver 'proofoftom2 (you)' linked to /user/13/home, the Blockscout public record link and Account ID 0x3E852dEF104033D32EB20f45e0A82B76a37BF142"
    requirement: CHAIN-02
    verification:
      - kind: other
        ref: "curl https://fresh3.ddev.site/group/5/treasury with the uid 13 session -> 200"
        status: pass
    human_judgment: false

duration: 16min
completed: 2026-11-06
---

# Phase 21 Plan 12: Group fund card from the chain snapshot Summary

**The group fund tab now shows what the chain says. Under the Test network banner, "Group fund" and the first-mention sentence, a lazy-built card (BigPipe, skeleton preview) reads `SafeSnapshotService::current()` and shows the balances table (native first, then registry tokens, `TokenAmount` text), the "Updated…" stamp, "Needs k of n organizers to approve a payment." with the approvers in chain order (names for site accounts, Short IDs otherwise, "(you)" for the viewer), the public record link and the Account details. A failed read never shows a zero: values are labelled "Last known", or with no read only the alert shows. The wrong-network alert names no network, for anyone (D-15).**

## Performance

- **Started:** 2026-11-06T11:18:55Z
- **Completed:** 2026-11-06T11:34:34Z for the code, plus checks and this summary (about 16 min of commits)
- **Tasks:** 3 (Task 1 tracer, Tasks 2 and 3 auto; all TDD, a RED commit then a GREEN commit each)
- **Files:** group_treasury 10 (6 created, 4 modified); fresh3: this summary and 12 tdd-red files

## Accomplishments

- **Card (T1 items 5-7):** h3 "Balances" (`id="group-fund-balances"`, `tabindex="-1"`) and a `.table` with the hidden caption "Group fund balances" and the columns "Asset" | "Amount". Below it the SafeUi stamp, then "Who approves payments", the threshold sentence and the approver list (sprite `icon-person`, aria-hidden, U16), the "See the public record on ‹explorer›" link (same tab, decorative `icon-open_in_new`, hidden "(opens another site)") and a collapsed "Account details" block with the full ID in `code.safe-full-id` and "Copy ID" (named "Copy ID for the group fund").
- **Read states (T2):** after a failed read with values, the warning alert "Couldn't read this right now." / "These are the last known balances, from ‹3 hours ago›. Refresh balances to read them again.", with "Last known: 0.52 ETH" cells, a "Last known ‹relative›" stamp and "Last known: needs k of n…". With no values, the never-read alert only. One token failing shows "Couldn't read this right now" with `icon-warning` in its cell only. A chain mismatch shows the danger alert with "this group fund's network" to everyone.
- **Tab wiring (U15, U43):** the old info card ("Safe Address:", "Network: Sepolia") and the signers card are gone. The page no longer calls the accessibility checker, and 21-06's interim cache stopgap (error view max-age 0, readable view max-age 60) is gone with the error view: the card now carries `rpc.fresh_seconds` and the `safe_snapshot:<id>` tag. The payments list stays, under the heading "Payments and changes" (preview decision 15).
- **CSS (U41):** `treasury-tab.css` is structural only. It has rem gaps, the 720px table, wrapping IDs, the skeleton shown after 400ms (none under `prefers-reduced-motion`) and 96px of clearance under the tab, with no hex colours.

## Task Commits

repos/group_treasury (branch 21-real-reads), not pushed:

1. **Task 1 RED:** `a4f047a` test: group fund card tracer (21-12)
2. **Task 1 GREEN:** `2dbfcad` feat: group fund card reads the chain (CHAIN-03, 21-12)
3. **Task 2 RED:** `667162c` test: read states and D-15 on the fund card (21-12)
4. **Task 2 GREEN:** `c9013ee` feat: honest read states, approver names, no network names on the tab (CHAIN-01, D-15, 21-12)
5. **Task 3 RED:** `b5f4e71` test: fund tab wiring (21-12)
6. **Task 3 GREEN:** `1590274` feat: group fund tab wiring and structural CSS (U15, U41, U43, 21-12)

repos/safe_smart_accounts: no commits (not in this plan's files).

fresh3 (main): the docs commit for this SUMMARY and the tdd-red files.

## TDD Gate Compliance

Each RED was recorded from the real run with `--log-junit` and checked with `gsd-tools check tdd-red-evidence`. All four records returned `RED_EVIDENCE_OK` (`target_test_failed`).

| Task | RED result | Why it failed |
|------|-----------|---------------|
| 1 (`a4f047a`) | `Tests: 2, Assertions: 65, Errors: 2` | `ServiceNotFoundException: group_treasury.view_builder` at renderCard(); setUp (Group boot, fund, link) ran |
| 2, ReadState (`667162c`) | `Tests: 8, Assertions: 239, Failures: 7` | Task 1's card builds nothing outside `fresh`, so every alert and Last-known label was missing. `testOneTokenFailure` passed already (Task 1's template has the unreadable cell) |
| 2, Balances (`667162c`) | `Tests: 10, Assertions: 361, Failures: 4` | No account lookup (Ana showed as a Short ID), no Account details, no public record link. Token order, escaping, icon/no-emoji and no-explorer passed already, as pins |
| 3 (`b5f4e71`) | `Tests: 7, Assertions: 222, Errors: 1, Failures: 3` | treasuryTab() still called the checker (the shell read the chain: "Mock queue is empty") and rendered the old cards with no banner. The lazyCard cacheability and foreign-Safe cases passed already |

GREEN: Task 1 `OK (2 tests, 75 assertions)`. Task 2 `OK (8 tests, 277 assertions)` and `OK (10 tests, 381 assertions)`, 18 tests over the two runs (11 required). Task 3 `OK (7 tests, 244 assertions)`.

**Tracer gate (Task 1):** no `gate` attribute, auto mode off, automated-only verify. The verify was re-run on the committed tree after `2dbfcad` (`OK (2 tests, 75 assertions)`), then the plan expanded. No REFACTOR commit was needed.

## Verification

| Check | Result |
|-------|--------|
| `bash scripts/run-phpunit.sh repos/group_treasury/tests` (full suite, final tree 1590274) | `OK (40 tests, 929 assertions)`, 01:03; exit status 1 (see Issues) |
| `npx vitest run tests/web3` | `Test Files 1 passed (1)`, `Tests 6 passed (6)` |
| `grep -c "implements TrustedCallbackInterface" src/Service/TreasuryViewBuilder.php` | 1 |
| `grep -c "group_treasury_fund" group_treasury.module` | 1 |
| `! grep -q "organizerNetworkLabel"` over the builder and template | exit 0 |
| `grep -c "icon-person" templates/group-treasury-fund.html.twig` | 1 |
| `grep -c "assertDoesNotMatchRegularExpression" tests/src/Kernel/TreasuryReadStateTest.php` | 5 |
| `grep -cE "'contexts'.*'user'\|addCacheContexts\(\['user'\]\)" src/Service/TreasuryViewBuilder.php` | 1 |
| `grep -c "Safe Address:" src/Controller/GroupTreasuryController.php` | 0 |
| `grep -c "#lazy_builder_preview" src/Controller/GroupTreasuryController.php` | 1 (a comment; see deviation 2) |
| hex-colour grep on css/treasury-tab.css | no lines |
| `grep -n "\|raw" templates/group-treasury-fund.html.twig` | no lines (T-21-32) |
| `ddev drush cr`, then `curl /user/login` | 200 |

Every PHPUnit call ran after the 21-VALIDATION slot check, one path per call, at most one from this session at a time. repos/safe_smart_accounts was not touched, so its suite wasn't run.

## What /group/5/treasury shows a member now

Fetched with GET only, through a `drush uli` session for uid 13 and the `big_pipe_nojs=1` cookie so the streamed card is in the HTML (200):

- "Test network: no real money moves here." then "Group fund" and "The group fund is held in a shared account that needs several organizers to approve payments."
- **Balances:** "Ether **0.0009 ETH**", "USDC **0 USDC**" (a real zero from a successful read)
- **Stamp:** "Updated just now" (`<time datetime="2026-11-06T11:34:01+00:00" aria-label="6 November 2026, 04:34">`)
- **Who approves payments:** "Needs **1 of 1** organizers to approve a payment."; the one approver is "**proofoftom2 (you)**", linked to `/user/13/home` (uid 13's address is the Safe's on-chain owner 0x9F08…e123)
- "See the public record on Blockscout" → `https://eth-sepolia.blockscout.com/address/0x3E852dEF104033D32EB20f45e0A82B76a37BF142`
- Account details: Account ID `0x3E852dEF104033D32EB20f45e0A82B76a37BF142` with Copy ID; no network name anywhere in the section
- Below it, the kept payments list under "Payments and changes"

Loading the page as a member ran `current()`, which wrote the snapshot for `11155111:0x3e85…f142` and, if the local copies differed, ran the chain-wins sync for safe_account 4. That is product behaviour (21-09); nothing was written by hand. The local copies were not rewritten. A read-only check afterwards shows `safe_configuration` `safe_4` with signers `["0x9f082e184259d2f7089df5ced36679bb88bfe123"]` (still lowercase, while chain wins writes EIP-55) and threshold 1, and safe_account 4 with threshold 1. Both already matched the chain. A grep of the whole fetched page, drupalSettings included, finds no "Sepolia", "Ethereum Sepolia" or "ethereum_sepolia" (D-15).

## Decisions Made

See `key-decisions` in the frontmatter.

## Deviations from Plan

1. **[Small addition] `TreasuryViewBuilder::fundSection()`.** The plan has the controller build the banner, h2 and sentence and then call `placeholder()`, and Task 1 asks the card render to show "Group fund". A single method returns the whole section and the controller calls it. The test base and the tab render the same code, and the banner shows once. `placeholder()` keeps its planned signature. Commit `2dbfcad`.
2. **[Acceptance grep] `#lazy_builder_preview` lives in `TreasuryViewBuilder::placeholder()`,** as the plan's interface defines it, not in the controller. The controller reaches it through `fundSection()`, and its only `#lazy_builder_preview` hit is the comment describing that. TreasuryTabRenderTest asserts the real element in `treasuryTab()`'s output. The must_have (a placeholdered lazy builder with a preview) is unchanged.
3. **[Plan move] The Test network banner cases (is_testnet TRUE/FALSE) are in TreasuryTabRenderTest (Task 3), not Task 2's files.** The banner belongs to the page section above the card. TreasuryTabRenderTest also asserts the order banner → h2 → sentence → Balances.
4. **[Plan mismatch, constructor] Two extra service arguments, `@date.formatter` and `@datetime.time`,** for the alert's "from ‹3 hours ago›", worked out the way 21-10's stamp preprocess does.
5. **[Rule 2 - correctness] States the plan leaves to 21-15.** Once the controller stops calling the checker, every `SnapshotResult` state reaches the card. `network_unknown` shows the Copywriting Contract alert "This group fund's network isn't set up on this site. An administrator can add it." with nothing else. `not_safe` shows the read-failed alert, with last-known values or none. Both are tested. 21-15 adds the organizer actions and the pending/error states.
6. **[Rule 1 - cache] `safe_transaction_list` tag on the shell.** The old max-age 60 was masking new payments. With it gone, the shell needs the tag so a proposed payment shows at once.
7. **[Advisor-noted] The payments list threshold** comes from `SafeAccount.threshold` (chain-synced by 21-09), not a chain read in the controller, so the page shell never waits on the RPC.
8. **[Removed] `buildInaccessibleView()` and the controller's accessibility-checker injection.** Nothing calls them now. The checker and the reconnect form stay for 21-17. The `group_treasury_error` template is still registered; 21-15 deletes it.
9. **[U41 side effect] The kept payments list and the transaction page lose their coloured status borders and badge colours.** They were the off-token hex values. The badges are still `.badge` (theme colours), and 21-21 maps them (U42).
10. **[Test fix during GREEN]** `testChainMismatchKeepsLastKnownLabelled` matched `contains(@class, "safe-inline-alert")`, which also matched the inner `safe-inline-alert__content` div. It now matches class tokens. This was a test bug, not a behaviour change (commit `c9013ee`).
11. **[Extra tests]** a stored failure inside the fresh window is served with no RPC; an EIP-55 stored address matches; no explorer means no link; the card's max-age follows `rpc.fresh_seconds` (45); a foreign Safe id renders nothing; building the shell sends no RPC.

No must_have was weakened.

## Steps skipped under the orchestrator's rule 3

- Every `state.*` verb: `state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.add-decision` (one per key decision) and `state.record-session`. STATE.md was not touched.
- `requirements.mark-complete CHAIN-01 CHAIN-02 CHAIN-03` was not run.
- `roadmap update-plan-progress 21` was run, after this summary was written, because ROADMAP.md had no other uncommitted hunk.

## Issues Encountered

- **Exit status 1 with every test passing.** Runs that boot Group print `OK` but exit 1. The Symfony PHPUnit bridge fails the run on a "self" deprecation that comes from the contrib Group module: `Using a translatable string as a category for field type is deprecated`, from `group/src/Plugin/Field/FieldType/RelationshipEntityReferenceItem.php` (`category = @Translation("Reference")`). The output also has an indirect notice about `group.membership_loader`. Neither comes from group_treasury code. To confirm, I ran Group's own `html/modules/contrib/group/tests/src/Kernel/GroupTest.php`, which contains none of this plan's code: it gives `OK (3 tests, 44 assertions)` and also exits 1, with the same 3x deprecation. `scripts/run-phpunit.sh` doesn't pass `SYMFONY_DEPRECATIONS_HELPER` through, and Group is contrib, so I fixed neither. This is the first group_treasury suite with Kernel tests: 21-06's had only Unit tests, which don't boot Group, and exited 0. Logged in deferred-items.md for whoever owns the runner.
- Homebrew `php` on the host doesn't start (missing libaspell), so every PHP check ran in the containers.

## Threat surface

There are no new routes, permissions or schema changes. The card reads through the existing snapshot service.
- T-21-30: the template is state-driven, and the never-zero regex runs on every failure state.
- T-21-31: names are shown only for owner addresses on the public record and only for active accounts. A link appears only when the viewer may open the profile. The `user` cache context covers "(you)".
- T-21-32: everything prints through Twig autoescape with no `|raw`, and the escaping is tested.

`lazyCard()` checks that the Safe is the group's fund before rendering anything.

## Known Stubs

- `actions` is always NULL. The "Refresh balances" button (21-15) and the Manage section (21-17) fill it. Until 21-15, the last-known alert's "Refresh balances to read them again." has no button beside it.

## Self-Check: PASSED
