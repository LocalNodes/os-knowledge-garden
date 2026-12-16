---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 11
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, drupal-contrib, revisionable-entity, network-registry, third-party-settings, guards, d-10, d-13, d-32, d-39]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-03 Wave 0 live smoke PASS (D-24 cleared) and Reality template id 130 on Ethereum Sepolia
  - phase: 21-real-safe-reads-balances
    provides: safe_smart_accounts SafeNetwork registry (CONTRACT_SLOTS, preSave), NetworkRegistry, Value\Address, SafeKernelTestBase (read from the lane's contrib copy, which matches origin/21-real-reads)
provides:
  - repos/safe_governance, a new local git repo on 1.0.x (no remote), module safe_governance, GPL-2.0-or-later
  - safe_governance entity (SafeGovernance, revisionable; one per Safe and network), governance_proposal, governance_member_change
  - constraints UniqueSafeNetwork, SafetyCheckLength, VotingStrategyShape, UniqueHubId, PaymentTransaction, OneWaitingChange
  - service safe_governance.contracts (Network\GovernanceContracts::for() and ::get()) and logger.channel.safe_governance
  - config safe_governance.settings (reality_timeout_min 3600, reality_cooldown 300, reality_expiration 0, minimum_bond_wei) and schema safe_smart_accounts.network.*.third_party.safe_governance
  - permission 'administer safe governance'
  - localnodes_web3 registry entries with contracts.reality, contracts.hats and third_party_settings.safe_governance; localnodes_web3 depends on safe_governance
affects: [25-12 onward on the Drupal lane (25-13 proposal fields, 25-16 setup batch, 25-17 V6 setup screen, 25-21 public record link, 25-25 alerts), Phase 26 settings-by-proposal (builds on the revision history and the D-32 freeze)]
tech-stack:
  added: []
  patterns:
    - extra per-network addresses in a config entity's third_party_settings, declared by the consuming module's schema, so the providing module (safe_smart_accounts) is not edited (D-12)
    - entity validated in preSave(), so a plain save() refuses what validate() refuses (the SafeTransaction precedent)
    - freeze rule keyed on the revision history ("has ever been ready"), so moving the status away cannot unfreeze
    - registry reads that log and return '' instead of a default
    - self-contained guard test with planted proofs per rule and must-not-fire words
key-files:
  created:
    - repos/safe_governance/safe_governance.info.yml
    - repos/safe_governance/composer.json
    - repos/safe_governance/README.md
    - repos/safe_governance/LICENSE.txt
    - repos/safe_governance/phpstan.neon
    - repos/safe_governance/.gitlab-ci.yml
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/safe_governance.permissions.yml
    - repos/safe_governance/config/install/safe_governance.settings.yml
    - repos/safe_governance/config/schema/safe_governance.schema.yml
    - repos/safe_governance/src/Entity/SafeGovernance.php
    - repos/safe_governance/src/Entity/SafeGovernanceInterface.php
    - repos/safe_governance/src/Entity/GovernanceProposal.php
    - repos/safe_governance/src/Entity/GovernanceProposalInterface.php
    - repos/safe_governance/src/Entity/GovernanceMemberChange.php
    - repos/safe_governance/src/Entity/GovernanceMemberChangeInterface.php
    - repos/safe_governance/src/GovernanceAccessControlHandler.php
    - repos/safe_governance/src/Network/GovernanceContracts.php
    - repos/safe_governance/src/Plugin/Validation/Constraint/ (six constraints and their validators)
    - repos/safe_governance/tests/src/Kernel/SafeGovernanceKernelTestBase.php
    - repos/safe_governance/tests/src/Kernel/SafeGovernanceEntityTest.php
    - repos/safe_governance/tests/src/Kernel/GovernanceContractsTest.php
    - repos/safe_governance/tests/src/Unit/GuardTest.php
    - html/modules/contrib/safe_governance (gitignored symlink to ../../../repos/safe_governance)
  modified:
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.ethereum_sepolia.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.base_sepolia.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.info.yml
    - html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/DefaultNetworksTest.php
decisions:
  - "Governance addresses live in each registry entry's third_party_settings.safe_governance, declared by safe_governance's schema; the reality and hats slots hold Reality.eth 3.0 and Hats v1. safe_smart_accounts is not edited (D-10, D-12)."
  - "GovernanceContracts never fills in a value: an empty, missing or malformed (non-address in an address key) value is '' with one warning naming the network and the key."
  - "The test-group fields (test_group and the three overrides) are protected by field edit access in GovernanceAccessControlHandler (forbidden without 'administer safe governance'), not by a save constraint, so programmatic saves still work and forms and APIs respect it."
  - "SafetyCheckLength also refuses an override on a group that is not a test group, and freezes reality_timeout and the overrides once any revision of the record has status ready, so flipping the status back cannot unfreeze them (D-32)."
  - "Every save of an existing voting-rules record makes a new revision; every save of all three entity types runs validate() and refuses a violation."
  - "Hat ids reuse safe_smart_accounts' SafeWei constraint (canonical uint256 decimal) with a hat-id message."
  - "GuardTest is self-contained (its own copy of the five literal classes from fresh3's check-web3-gates.sh, regex for regex) rather than importing safe_smart_accounts' test GuardScanner, so the published module's tests don't depend on another project's test class. The banned-word list is 25-UI-SPEC's guard row (line 610), with 'Safe' matched case-sensitively; it also checks for the distribution's name and for agent files."
  - "snapshot_app_url is 'https://snapshot.box/#/s-tn:{space}/proposal/{proposal}', from snapshot-labs/sx-monorepo at f3f2c95 (apps/ui: the s-tn testnet network is enabled by default, hash routing, /:space with a proposal/:proposal child). RESEARCH had no source for it; 25-21, its first consumer, should confirm the link opens the proposal."
  - "Base Sepolia carries the same testnet hub, sequencer and public-record URL as Ethereum Sepolia (RESEARCH: the testnet hub serves 84532 as a premium network; settings resolve on Ethereum Sepolia)."
requirements-completed: [GOV-01, GOV-02, GOV-03]
metrics:
  duration: about 35 min (2026-11-08 09:17 to 09:52 UTC)
  completed: 2026-11-08
actuals:
  tokens: 34000
  tasks: 3
  commits: 2
plan_head_before: ab3871c619c1a50d1de4deec619b5e19b1da3c13
plan_head_after: 84ab2330747e8d292277f74a01de288ae610c2c4
---

# Phase 25 Plan 11: safe_governance module, voting-rules record and registry addresses Summary

A new generic drupal.org-style module, safe_governance, now gives each group fund one revisioned voting-rules record with the one-hour safety-check floor, the D-32 freeze and the voting strategy stored as data, and it reads every governance address from the network registry. LocalNodes' two network entries carry those addresses, including Reality template 130 on Ethereum Sepolia.

## What was built

**Task 1, the voting-rules record and registry access (tracer; module RED 5fd3c0b, GREEN fe3662a).** `git init -b 1.0.x repos/safe_governance` with no remote, and the gitignored symlink `html/modules/contrib/safe_governance`. The module depends on `drupal:options` and `safe_smart_accounts:safe_smart_accounts` and edits nothing in safe_smart_accounts, group_treasury or siwe_login.
- `SafeGovernance` is a revisionable content entity (`revision_table` `safe_governance_revision`, revision log fields). Its fields are the safe_account reference and network id, space, top_hat, member_hat and proposer_hat, module, arbitrator, quorum_votes, voting_period, proposer_rule, reality_timeout, new_member_votes, voting_strategy, owners_seen, test_group, the three overrides, status, step_detail, setup_tx, registration_signatures, settings_signatures, settings_message, alerts, created and changed.
  - The hat ids are uint256 decimal strings. The proposer rule is `any_member` or `proposer_hat` ("members with the proposer role"). The status runs draft, approving, setting_up, naming, publishing, ready and failed.
  - The organizer's choices (votes needed, period, proposer rule, safety check, strategy) stay empty until chosen, and an empty draft validates.
  - Every save of an existing record makes a new revision, and `preSave()` runs `validate()` and refuses any violation.
- Constraints:
  - `UniqueSafeNetwork`: one record per Safe and network.
  - `SafetyCheckLength`: the floor comes from `reality_timeout_min` unless the record is a test group, and overrides are allowed only on a test group. Once any revision has been ready, reality_timeout and the overrides are frozen.
  - `VotingStrategyShape`: `{name, params}`, with a name of lowercase letters, digits and hyphens and a params map. No strategy name appears in the code.
- `GovernanceAccessControlHandler` allows only `administer safe governance`. The test-group fields are forbidden for editing without it.
- `safe_governance.settings` ships `reality_timeout_min: 3600` (the only 3600 in the file), `reality_cooldown: 300`, `reality_expiration: 0` and `minimum_bond_wei: '1000000000000000'`.
- The schema declares `safe_smart_accounts.network.*.third_party.safe_governance` with the 13 keys.
- `GovernanceContracts` (`safe_governance.contracts`) reads the reality and hats slots and the 13 keys. An empty, missing or non-address value is `''` with one warning naming the network and the key. An unknown network or key throws.
- The tracer gate re-ran the Task 1 verify end to end after GREEN: 23 tests OK.

**Task 2, the proposal mirror, the member-change queue and the guards (module RED 8744b9b, GREEN 42ffc22).**
- `GovernanceProposal` holds:
  - hub_id, unique per voting-rules record and shaped like a Snapshot id;
  - kind, payment or decision;
  - title and body, both required;
  - module_tx: required on a payment with exactly to, value, data and operation, and refused on a decision;
  - execution_state, one of the 11 states, default none;
  - scores as decimal strings;
  - created, changed, read_at, read_failed and last_known.
- `GovernanceMemberChange` holds:
  - the address, lowercased on save;
  - change, one of the four changes;
  - status, one of five, default waiting;
  - selected;
  - reason, one of the eight reasons;
  - batch, a reference to safe_transaction;
  - created and changed.

  `OneWaitingChange` allows one waiting add_member and one waiting proposer change (add or remove) per record and address, whatever the letter case. Neither entity is revisionable.
- `GuardTest` has three rules, each proven on a planted tree:
  - **Literals:** the five classes copied from `scripts/ci/check-web3-gates.sh`. It scans src, js, templates and YAML, plus any `modules/*` submodule, and skips tests, config/install, vendor and *.md.
  - **Banned words** in member-visible strings: t(), Drupal.t(), TranslatableMarkup, formatPlural, Twig, routing titles outside /admin, links titles and constraint messages. Entity classes, *.install and *.permissions.yml are admin-only and exempt. "what", "that", "chat", "safety" and lowercase "safe" are must-not-fire cases.
  - **Coupling:** the module never names the distribution, and it carries no agent file.

  The RED run failed on the real module: a constraint label said "Safe". GREEN reworded it.

**Task 3, LocalNodes defaults and packaging (fresh3 RED 000a244, GREEN 84ab233; module 328c5a5).**
- `DefaultNetworksTest` enables safe_governance for its schema. `testProxyFactorySlotFilledOthersEmpty` became `testContractSlots`: the factory, reality and hats slots are filled and the other six are empty. Two tests are new: `testGovernanceThirdPartySettings` and `testGovernanceContractsReadsTheEntries`.
- **ethereum_sepolia** (all from 25-RESEARCH Standard Stack, stored EIP-55 checksummed; the three all-lowercase ENS addresses changed case only):
  - reality `0xaf33DcB6E8c5c4D9dDF579f53031b514d19449CA`, hats `0x3bc1A0Ad72417f2d411118085256fC53CBdDd137`;
  - MultiSend, MultiSendCallOnly and CreateCall 1.4.1, the Zodiac factory and mastercopy;
  - the ENSv2 registrar `0xf633e7FC17e2bbE0D0965D18ec1821dcB754a3d3`, payment token `0x240b0316Df57887DBBE58b586508b19e633a14aa` and universal helper;
  - the testnet hub and sequencer, the public-record URL pattern, `snapshot_network_id: '11155111'` and `reality_template_id: '130'` (25-WAVE0-SMOKE.md).
- **base_sepolia:**
  - reality `0x86b653Dc9aa6d7311109276925927087573f91CB` and the same hats;
  - the same Safe and Zodiac keys and voting-service URLs;
  - `snapshot_network_id: '84532'` and `reality_template_id: ''`;
  - no `ens_*` key.
- Both entries list `safe_governance` under `dependencies.module`, and localnodes_web3.info.yml adds `safe_governance:safe_governance`. Both entries still save through `SafeNetwork::preSave()`.
- The module received the README (the topics the plan asks for, including that a host's Reality answer carries no special weight), LICENSE.txt (GPL-2.0), phpstan.neon (level 6) and drupal.org's .gitlab-ci.yml. The same commit carries the phpcs and phpstan fixes.

## Commits

| Repo | Commit | What |
|---|---|---|
| safe_governance | 5fd3c0b | test: voting rules record and registry access, failing first (Task 1 RED) |
| safe_governance | fe3662a | feat: voting rules record and registry access (Task 1 GREEN) |
| safe_governance | 8744b9b | test: proposal mirror, member-change queue and guards, failing first (Task 2 RED) |
| safe_governance | 42ffc22 | feat: proposal mirror, member-change queue, guards (Task 2 GREEN) |
| safe_governance | 328c5a5 | chore: contrib packaging; phpcs and phpstan clean (Task 3) |
| fresh3 | 000a244 | test(25-11): network defaults carry the governance addresses, failing first (Task 3 RED) |
| fresh3 | 84ab233 | feat(25-11): LocalNodes network defaults carry the governance addresses (Task 3 GREEN) |
| fresh3 | next commit | docs(25-11): this summary, the ROADMAP tick and the resume-table row |

`commits: 2` is the measured fresh3 count `ab3871c..84ab233`. The module repo has 5 commits of its own on `1.0.x`, measured with `git -C repos/safe_governance rev-list --count HEAD`.

## Verification run

- Task 1 verify, `scripts/run-phpunit.sh --filter 'SafeGovernanceEntityTest|GovernanceContractsTest' repos/safe_governance/tests`: OK, 23 tests, 498 assertions. It was re-run as the tracer gate after GREEN.
- Task 2 verify, `--filter 'SafeGovernanceEntityTest|GuardTest'`: OK, 29 tests.
- Task 3 verify chain (plan text, with `DDEV_NETWORK=ddev-fresh3-p25_default`, `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built`). The chain exit was 0:
  - localnodes_web3 suite: OK, 17 tests, 360 assertions (15 before this plan);
  - safe_governance suite: OK, 37 tests, 870 assertions (GovernanceContractsTest 8, SafeGovernanceEntityTest 23, GuardTest 6);
  - `check-web3-gates.sh`: clean;
  - phpcs with Drupal and DrupalPractice on php, module, inc, install, yml and twig: no output;
  - phpstan: `[OK] No errors`.
- Acceptance criteria:
  - `grep -c revision_table` is 1;
  - the settings file has one 3600, on `reality_timeout_min`;
  - there is no `repos/safe_governance/CLAUDE.md`;
  - `grep -c safe_governance:safe_governance` on localnodes_web3.info.yml is 1;
  - `grep -cE ens_` on base_sepolia.yml is 0;
  - GuardTest has a planted case per rule and the three must-not-fire words.
- A real-site install check on the lane's MariaDB: `drush en safe_governance` created `safe_governance`, `safe_governance_revision`, `governance_proposal`, `governance_member_change` and their multi-value tables, and uninstall was clean. The lane site had no web3 module enabled before the check, so siwe_login and safe_smart_accounts, which the enable pulled in, were uninstalled again. The lane site is back as it was.
- `git -C repos/safe_governance remote -v` is empty. Nothing was pushed anywhere.

## Prohibition (MUST NOT) and gate

localnodes_web3's new dependency on safe_governance and its registry additions (fresh3 000a244 and 84ab233) must not reach GitHub before safe_governance is in the production image. Without the module in the image, enabling localnodes_web3 fails, and the network YAMLs name a module that isn't there. This lane pushed nothing. The `.continue-here.md` row for 25-11 carries this as a GATE, the way 25-09's row does for the relayer image.

## Deviations from Plan

**1. [Rule 3 - Blocking] Read safe_smart_accounts from the lane's contrib copy.** `repos/safe_smart_accounts` is checked out on `1.0.x`, which has no `SafeNetwork` or `NetworkRegistry`. `html/modules/contrib/safe_smart_accounts` is a real directory whose files match `origin/21-real-reads` (only the packaging lines in the info.yml files differ). Tests and analysis ran against that copy. Nothing in safe_smart_accounts was edited.

**2. [Rule 2 - Missing critical] Extra rules beyond the behavior list.**
- An override on a group that is not a test group is refused.
- The freeze uses the revision history, so a ready record whose status moves to failed or draft stays frozen. A test proves it.
- GovernanceContracts also refuses a malformed address.
- `get()` refuses an unknown key.
- All three entity types validate on save.
- Proposals require a hub_id shaped like a Snapshot id.

Each rule has tests.

**3. [Decision] Field access, not a constraint, for the admin-only fields.** The plan says the test-group fields "can only be set by a user with 'administer safe governance'". A save constraint that reads the current user would refuse cron and test saves, so the rule is field edit access, forbidden (not neutral) without the permission. SafeGovernanceEntityTest proves it.

**4. [Rule 3] Constraint classes beyond the file list.** The action names UniqueSafeNetwork, SafetyCheckLength and VotingStrategyShape. Task 2 needed three more for its behavior: UniqueHubId, PaymentTransaction and OneWaitingChange. All six live in `src/Plugin/Validation/Constraint/`.

**5. [Rule 3] The Task 1 kernel base installed the Task 2 entity schemas.** The RED base installed all three entity types, so Task 1 GREEN failed on "governance_proposal does not exist". Task 1 GREEN reduced the base to safe_governance only, and Task 2 RED added the other two back.

**6. [Source] snapshot_app_url has no RESEARCH source.** The value comes from snapshot-labs/sx-monorepo at `f3f2c95d5e9c0010481dd1a8430f128f6d924efc`, read through the GitHub API (`apps/ui/src/networks/index.ts`, `offchain/index.ts`, `routes/default.ts`, `routes/common.ts`). The same file also lists `https://testnet.v1.snapshot.box`, the v1 app used for strategy links. 25-21 should confirm the link opens the proposal before it ships the "See this vote's public record" link. Reading that repo's UI `.env` was refused by the secret-read guard, and the approach was dropped there.

**7. [Interpretation] Base Sepolia's voting-service URLs.** The plan lists the Base Sepolia keys as "the Safe and Zodiac keys, snapshot_network_id 84532, no ENS keys and an empty template id", and the hub URLs aren't named. They are included, with the same testnet hub, sequencer and public-record pattern. RESEARCH lines 431 and 555 say the testnet hub serves 84532 and resolves settings on Ethereum Sepolia.

**8. [Process] Root-pin guard run from the wrong directory once.** The guard reported FATAL `root-mismatch` because I ran it from inside `repos/safe_governance`. The guard is defined for the fresh3 root, and the module repos aren't submodules. Nothing was committed on that call. Every later guard run was from the pinned root, and every commit used `git -C repos/safe_governance`. The new repo also got the same local `user.name` and `user.email` as `repos/gas-sponsor-relayer`, because the first commit had no identity.

**9. [Test fix] Mixed-case address in a test.** `strtoupper()` also uppercased the `0x` prefix, so the test address failed the format check for the wrong reason. The test now uppercases only the hex digits.

## Auth gates

None.

## Known Stubs

None. The setup_tx, signature, settings_message and alerts fields are storage that later plans (25-16, 25-17, 25-25) fill. No screen reads them yet.

## Deferred Issues

- phpstan prints "You're running an old version of PHPStan" (1.12.x in the fresh3 root). That is the shared toolchain's version and not this plan's to change.
- `reality_cooldown_override` and `voting_period_override` are stored and guarded, but nothing reads them yet. The plans that send the setup batch (25-16) and publish the settings (25-17) should use them on test groups.

## Threat Flags

None outside the plan's threat model.
- **TM-93 (literal or wrong addresses):** registry only. GovernanceContracts logs and never defaults. The guard has planted proofs, and the fresh3 web3 gate stays clean.
- **TM-94 (rules edited outside their history):** the record is revisionable, a new revision is made on every save, and only admins have access until the group submodule.
- **TM-95 (short safety check on a real group, or a change after setup):** the floor comes from config, the overrides are test-group only and admin-only, and the freeze holds once the record has been ready.
- **T-25-SC:** no package was installed.

## Handoff notes

- 25-13 extends governance_proposal. Its fields are in `GovernanceProposalInterface` (EXECUTION_STATES, MODULE_TX_KEYS).
- Phase 26 needs a path that changes reality_timeout after setup through a passed vote. Today SafetyCheckLength refuses any such change on the record, by design.
- 25-21: confirm `snapshot_app_url` (deviation 6).
- Publishing safe_governance to drupal.org (project `safe_governance`, branch `1.0.x`, no tags) waits for Tom's confirmation through the orchestrator.

## Self-Check: PASSED

- Files exist: the 24 module files listed under key-files, the symlink, and the four fresh3 files.
- Commits are ancestors: fresh3 000a244 and 84ab233 of HEAD; safe_governance 5fd3c0b, fe3662a, 8744b9b, 42ffc22 and 328c5a5 of `1.0.x`.
