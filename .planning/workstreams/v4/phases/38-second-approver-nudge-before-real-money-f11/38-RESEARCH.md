# Phase 38: Second-approver nudge before real money (F11) - Research

**Researched:** 2026-11-24
**Domain:** Drupal 10.6.21 / Group 2.3.2 module `group_treasury` (own git repo at `repos/group_treasury`): fund-card view builder, Form API, `user.data`, render cache metadata, kernel tests.
**Confidence:** HIGH on code seams and test pins (all read this session); MEDIUM on the Open Social / Group members-page routes (read from view YAML and one `social_group.module` redirect, not booted); LOW on nothing that blocks planning.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions

#### Register rows this phase relies on (quoted)
- F8: "A Fund screen. Approvers are whoever the house makes signers, starting with the organizer alone; not a fixed 2 of 3."
- F11: "A nudge to name a second approver before real money, not a block." ("Totally")
- F13: "No member screen shows a wallet, seed phrase, gas, network or token name; amounts in dollars; …"
- F16: "Network-agnostic; Sepolia for testing only; no mainnet registry entries until he picks the launch network."
- F20: "nothing a visitor reads may say or imply that money can only move by a vote (or only when approvers sign) … True wording: "the people your group chose approve each payment""
- H4/H6: look and flow is the owner's; leads decide the rest, record it with a reason and report it. Every placement and wording choice below is a **working assumption** (H37), cheap to change.
- Architecture lane BUILD-GUIDANCE-1124 §1 and "Rules for all five" (working assumptions of that lane): condition read from the fund's own owners on chain; applies to every fund incl. a future Community Safe; nudge never a block; dismissible; neutral wording; group-scoped and kind-neutral; defaults in config/install; web3 off untouched.

#### The one-approver check
- **D-01:** The condition is "the fund's owners as last read from the public record number exactly one". Read from the `SnapshotResult` the card already loads in `TreasuryViewBuilder::lazyCard()` (`record['owners']`), shown whenever `hasValues()` (fresh or last-known). Threshold is not part of the condition. Never read stored SafeConfiguration/SafeAccount owners, and never call `_group_treasury_chain_owners()` (it adds a messenger warning on non-fresh reads).
- **D-02:** Put the check in one small, side-effect-free service in `group_treasury` (e.g. `group_treasury.approver_nudge`), so the card and any later real-money step (and F32's Community Safe card) call the same thing. No group kind, role name, group name or id in the condition.
- **D-03:** Pending addition: reuse `_group_treasury_live_owner_changes()` + `_group_treasury_after_live_changes()` (no RPC). If chain shows 1 owner and the projected owners are ≥ 2, the nudge switches to a "waiting" wording with a link to that change's page (`group_treasury.transaction_view`) and says the current approver still has to approve it. Known gap (a sent, not yet confirmed change is not "live") is accepted and logged as a todo.

#### Where it shows and to whom
- **D-04:** Fund card: active fund card only (lazy builder), not the set-up section and not the unknown-network state. Shown only to viewers holding the group permission `manage group_treasury` (not a role or kind name). Shown for every one-approver fund, test or real. Its own template variable (`approver_nudge`), placed directly after the "Who approves payments" list; never uses the `alert` variable (that is the one read-state alert).
- **D-05:** "Before real money": a non-blocking notice on `TreasuryCreateForm` and `TreasuryLinkForm` when an offered or chosen network has `isTestnet() === FALSE`. On shipped config (two test networks) it never appears; kernel tests use a non-test network fixture. No non-test network in any `config/install` (F16). On the link form it depends on the network only (owners are not known before submit); no confirm step (that would be a block).

#### The action
- **D-06:** The canonical add path is the existing organizer-role sync (making a member an organizer proposes `addOwnerWithThreshold`; the member must have signed in with a linked account). No new add-approver flow. The nudge links to the group's member-management page, chosen from an ordered list of candidate route names in config/install (first route that exists and the viewer may open wins; Open Social `view.group_manage_members.page_group_manage_members` first, plain Group `view.group_members.page_1` after); if none, text only.
- **D-07:** Wording must stay true (F20): after a role-sync addition the fund is "1 of 2", so the nudge never says or implies two people will then have to agree. It says the benefit as continuity (the fund is not left with one person). No "signer", "owner", "Safe", "wallet", "chain", "network", "transaction" in member-facing text.

#### Dismissal and caching
- **D-08:** Dismissal is per person per fund (safe_account id), stored in `user.data` (module `group_treasury`), set by a Form API POST button inside the card (form token is the CSRF check; built before the snapshot read like `TreasuryRefreshForm`). Saving it invalidates a per-person-per-fund cache tag. A new linked fund nudges again. The form-level real-money notice is not dismissible (it is a notice, not a block).
- **D-09:** Card cache metadata grows, never shrinks: keep existing tags/contexts/max-age; add the dismissal tag, `safe_transaction_list` (pending additions), and `user.group_permissions`.

#### Defaults
- **D-10:** One module config object in `config/install` (own file, e.g. `group_treasury.approver_nudge.yml`, with schema), `enabled: true` plus the member-page route candidates. Not a group-type or kind setting. Templates may later override per group. Separate file from the voted-fund-refusal lane's `group_treasury.public_notice.yml` to keep merges clean.

#### Nearby truth fix
- **D-11:** Replace "The group fund is held in a shared account that needs several organizers to approve payments." at every place it appears (`TreasuryViewBuilder.php` ×2, `GroupTreasuryController.php`, `TreasuryCreateForm.php` ×2) with F20's true wording, e.g. "The group fund is held in a shared account. The people your group chose approve each payment." Update the test that pins it.

#### Wording (working assumptions, H6; for the owner's eye later)
- **D-12:** Card nudge: heading "Add a second person who can approve payments"; body "Right now one person approves every payment from this fund. A second approver means the fund isn't left with one person if they're away or step back."; action "Make another organizer" (link) with help text "They need to have signed in to this site at least once."; button "Not now".
- **D-13:** Waiting: "A second approver is on the way. It takes effect once the current approver approves the change." + link "See the change".
- **D-14:** Form notice (non-test network): "This fund will hold real money. Before money goes in, we suggest adding a second person who can approve payments."

### Claude's Discretion
- Service/class names, exact markup and CSS (reuse stock socialbase classes and `SafeUi::inlineAlert` styles), test class split.

### Deferred Ideas (OUT OF SCOPE)
- Suggesting "both must agree" (2 of 2) when a second approver is added: an owner question (money rules), not this phase.
- Counting a sent-but-unconfirmed addition as "on its way" (D-03 gap): todo.
- The create form's U7 alert in safe_smart_accounts uses "wallet" and points at "approval settings" (W1 breach, not this phase's string): todo.
- A copy guard that bans signer/owner/Safe/wallet/chain words for member text: todo.
</user_constraints>

<phase_requirements>
## Phase Requirements

No REQ-ID: this phase implements register row F11. The five roadmap success criteria are the acceptance list.

| Ref | Success criterion | Research support |
|-----|-------------------|------------------|
| S1 | Manager sees "Add a second person who can approve payments" on a one-approver card; members never; 2+ approvers shows nothing | Service + `lazyCard()` seam (Architecture Pattern 1), `manage group_treasury` check, owners from snapshot |
| S2 | "Not now" hides it per person per fund; a newly linked fund nudges again | Dismiss form + `user.data` keyed by safe_account id (Pattern 3); new link creates a new SafeAccount entity (`TreasuryLinkForm` creates a record) |
| S3 | While a second approver is proposed but unconfirmed, nudge says so and links the change | `_group_treasury_live_owner_changes()` + `_group_treasury_after_live_changes()` (Pattern 2) |
| S4 | Set-up and link forms show a non-blocking notice on a non-test network; shipped test networks unchanged | Static notice helper in both forms (Pattern 4); wizard step inherits |
| S5 | No member text says payments need several people (F20); no wallet/chain words (F13, W1); web3-off untouched | D-11 replacement list (4 test pins + 1 e2e helper); CopyRules banned list; web3-off dependency chain |
</phase_requirements>

## Summary

Everything the phase needs already exists in `group_treasury`. The card is built by `TreasuryViewBuilder::lazyCard()`, which already loads a `SnapshotResult`, builds a POST form (`TreasuryRefreshForm`) *before* the snapshot read, and merges cache metadata. The nudge is therefore additive: one small service (decision + dismissal + member-page URL), one small form (the "Not now" POST), a few lines in `lazyCard()`, one theme variable and a Twig block, one config object with schema, and a static notice helper called from two forms. No route, no permission, no `hook_update_N`, no entrypoint line.

The main risks are not in the happy path. They are (a) the guard tests that scan the whole module tree for banned words and counts (`PageTitlesTest` counts exactly 3 forms that set `$form['#title']`; `CopyRulesTest` bans the word "localnodes" and the BANNED word list anywhere in the module; `NoMockNoLiteralTest` bans the bare words `mainnet`/`sepolia` in code, YAML, Twig and comments), (b) address-case handling when projecting pending changes (`_group_treasury_after_live_changes()` compares against lowercase strictly, the snapshot's owners are EIP-55), (c) the one-primary-button rule on the fund screen ("Propose a payment" is the screen's only primary), and (d) the D-11 sentence sits in five source places and four test/e2e pins, in two article variants.

**Primary recommendation:** Add `group_treasury.approver_nudge` (final service, side-effect-free decision; dismissal helpers) + `TreasuryApproverNudgeForm` ("Not now") + a 12-line addition in `lazyCard()` after `cardVariables()` returns; render the card nudge with own markup in the existing Twig template (not `SafeUi::inlineAlert`, which takes one action) and use `SafeUi::inlineAlert('info', ...)` only for the D-14 form notice, produced by one static helper called from `TreasuryCreateForm` (inherited by `TreasuryWizardStepForm`) and `TreasuryLinkForm`.

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| One-approver / pending-addition decision | API / Backend (PHP service) | Database (safe_transaction query, snapshot store) | Reads public-record owners from the stored snapshot, local pending changes from the DB; no RPC |
| Card nudge markup | Frontend Server (Drupal render + Twig) | — | Lazy builder output; no JS |
| Dismissal ("Not now") | API / Backend (Form API POST) | Database (`users_data`), cache tags | Form token is the CSRF check; per-person per-fund row |
| Add-a-second-approver action | API / Backend (existing role sync) | Frontend link to members page | No new flow; the nudge links to the group's member management page |
| Before-real-money form notice | Frontend Server (form build) | — | Static build-time notice from registry `isTestnet()`; the network radios have no AJAX |
| Defaults (enabled, route candidates) | Database (config) | — | `config/install` + schema; per CLAUDE.md no update hook |
| Copy truth (D-11) | Frontend Server strings | Tests | String replacement + pins |

## Standard Stack

No new packages. Everything is already in the tree.

### Core
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| Drupal core | 10.6.21 [VERIFIED: html/core/lib/Drupal.php:78 `const VERSION = '10.6.21';`] | Form API, `user.data`, render cache, route provider | Project platform |
| drupal/group | 2.3.2 [VERIFIED: composer.lock:5276-5277 `"name": "drupal/group"`, `"version": "2.3.2"`] | `GroupInterface::hasPermission()` (`Group.php:213`) | The module's own dependency |
| safe_smart_accounts (sibling clone, read-only) | n/a | `SafeSnapshotService`, `SnapshotResult`, `SafeUi::inlineAlert`, `NetworkRegistry::loadAll()` | Existing seams |

### Supporting
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| `user.data` service (`Drupal\user\UserDataInterface`) | core | Dismissal flag | `get($module, $uid = NULL, $name = NULL)`, `set($module, $uid, $name, $value)` [VERIFIED: html/core/modules/user/src/UserDataInterface.php:32,46]; service id `user.data` [VERIFIED: html/core/modules/user/user.services.yml:25-30] |
| `router.route_provider` | core | "Route exists" check | `getRouteByName()` throws `Symfony\Component\Routing\Exception\RouteNotFoundException` [ASSUMED: core behaviour, standard] |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| `user.data` | A custom table / `State` | `user.data` was decided (D-08); user deletion cleans it (`user.module:1138`-area `user.data` delete on cancel is core behaviour [ASSUMED]) |
| `SafeUi::inlineAlert` for the card nudge | Own markup in Twig | `inlineAlert()` takes **one** action (`SafeUi.php:289`, `array $action = []`); the nudge has a link and a button, so use own markup in the card. Use `inlineAlert('info')` only for the D-14 form notice |

**Installation:** none. **Package Legitimacy Audit:** this phase installs no external packages; `package-legitimacy check` not applicable (no `npm`/`composer` additions).

## Architecture Patterns

### System Architecture Diagram

```
GET /group/{id}/treasury  ->  treasuryTab()  ->  fundSection()  ->  placeholder(#lazy_builder)
                                                                         |
                                           lazyCard(group_id, safe_id)  (TreasuryViewBuilder.php:348)
                                                                         |
   1. cache metadata (existing + NEW: dismissal tag, safe_transaction_list, user.group_permissions, config tag)
   2. load group/safe, verify relation (existing early return)
   3. $refresh = getForm(TreasuryRefreshForm)                 (existing, :372)
      NEW: if enabled && viewer has 'manage group_treasury' && !dismissed:
           $nudge_form = getForm(TreasuryApproverNudgeForm, safe_id)   <-- BEFORE snapshot read
              POST "Not now" lands here: submit -> ApproverNudge::dismiss(viewer, safe)
                  -> user.data set + invalidate tag -> redirect to group_treasury.treasury
   4. $result = snapshots->current($safe)                     (existing, :374)
   5. $variables = cardVariables(...)                          (existing; unchanged)
   6. NEW: if $nudge_form && $variables['approvers'] !== NULL:
           $state = ApproverNudge::state($safe, $owners_from_record)
              |-- NULL            -> nothing (2+ owners, or 0 owners)
              |-- 'add'           -> heading/body/"Make another organizer" link + help + $nudge_form
              '-- 'waiting'+id    -> waiting text + "See the change" link (group_treasury.transaction_view)
           $variables['approver_nudge'] = render array
   7. theme 'group_treasury_fund' -> Twig prints approver_nudge right after the approvers list

GET/POST set-up and link forms:
   TreasuryCreateForm::buildForm (TreasuryWizardStepForm inherits)  --\
   TreasuryLinkForm::buildForm                                      ---> FundNotices::beforeRealMoney($networks)
        networks = registry->loadAll();  any isTestnet() === FALSE -> inlineAlert('info') (not a block)
```

### Recommended Project Structure
```
repos/group_treasury/
├── config/install/group_treasury.approver_nudge.yml      # NEW: enabled + member_page_routes
├── config/schema/group_treasury.schema.yml               # ADD one entry (insert at the TOP of the file; other lane appends at the tail)
├── group_treasury.services.yml                           # ADD group_treasury.approver_nudge directly above group_treasury.view_builder; ADD one argument to view_builder
├── group_treasury.module                                 # ONE line in hook_theme variables: 'approver_nudge' => NULL
├── css/treasury-tab.css                                  # small spacing rules for .group-fund-card__nudge*
├── src/Service/ApproverNudge.php                         # NEW: decision, dismissal, member-page URL
├── src/Service/TreasuryViewBuilder.php                   # lazyCard() additions + 2 sentence replacements
├── src/Form/TreasuryApproverNudgeForm.php                # NEW: "Not now"
├── src/Ui/FundNotices.php (or similar)                   # NEW: static before-real-money notice
├── src/Form/TreasuryCreateForm.php, TreasuryLinkForm.php # one call each + sentence replacements (Create)
├── src/Controller/GroupTreasuryController.php            # one sentence replacement (:333); constructor untouched
├── templates/group-treasury-fund.html.twig               # print approver_nudge after the approvers block
└── tests/src/Kernel + tests/src/Unit/Guard               # see Validation Architecture
```

### Pattern 1: The nudge seam in `lazyCard()` (answers Q1)

**What:** `lazyCard()` is the only place with group, safe, viewer, cacheability and the `SnapshotResult` together. Add the nudge there, **after** `cardVariables()` returns, so `cardVariables()` (private, 1 caller) and every `TreasuryTabRenderTest` pin stay untouched.

**Source facts (all read this session):**
- Constructor ends `private readonly ?SponsoredFundCreation $creation = NULL,` [VERIFIED: TreasuryViewBuilder.php:54]. Nothing constructs the view builder by hand: every use is `$this->container->get('group_treasury.view_builder')` or the controller's `create()` [VERIFIED: grep of `tests/` and `src/`, see TreasuryTabRenderTest.php:111,137,175; TreasuryRefreshTest.php:181; GroupTreasuryKernelTestBase.php:491]. So appending one optional constructor argument `private readonly ?ApproverNudge $nudge = NULL,` is safe.
- Service wiring today [VERIFIED: group_treasury.services.yml:22-34]:
  ```yaml
  group_treasury.view_builder:
    class: Drupal\group_treasury\Service\TreasuryViewBuilder
    arguments:
      - '@safe_smart_accounts.snapshot_service'
      ...
      - '@request_stack'
      - '@?group_treasury.sponsored_fund_creation'
  ```
  Append `- '@group_treasury.approver_nudge'` after the last line (a non-optional `@` is right: it is this module's own service).
- Existing cache metadata in `lazyCard()` [VERIFIED: TreasuryViewBuilder.php:349-359]: tags `'group:' . $group_id`, `'safe_account:' . $safe_account_id`, `'safe_snapshot:' . $safe_account_id`, registry tags; contexts `['user', 'url.query_args:refresh']`; `->setCacheMaxAge($this->freshSeconds())`.
- The refresh form is built before the snapshot read [VERIFIED: TreasuryViewBuilder.php:372 `$refresh = $this->formBuilder->getForm(TreasuryRefreshForm::class, (int) $safe->id());` then :374 `$result = $this->snapshots->current($safe);`].
- `manage group_treasury` check idiom already used in the same class [VERIFIED: TreasuryViewBuilder.php:173 `if (!$group->hasPermission('manage group_treasury', $this->currentUser)) {`] and its cache context [VERIFIED: :161 `->addCacheContexts(['user.group_permissions', 'user']);`].
- Owners come from `$result->record['owners']` once `hasValues()` [VERIFIED: TreasuryViewBuilder.php:550 `$owners = is_array($record['owners'] ?? NULL) ? array_values($record['owners']) : [];`]; `cardVariables()` returns early with no `approvers` for NETWORK_UNKNOWN or no values [VERIFIED: :489-492, :542-544], so `$variables['approvers'] !== NULL` is exactly "the active card has values" (D-04: not the set-up section, not unknown-network).

**Prescribed shape (skeleton; every literal below appears in the quotes above or in Pattern 2/3 quotes):**
```php
// lazyCard(): after $group/$safe are loaded and verified.
$nudge_form = NULL;
if ($this->nudge !== NULL && $this->nudge->isEnabled()
  && $group->hasPermission('manage group_treasury', $this->currentUser)) {
  // Cacheability first (member and manager differ; so does the dismissal).
  $cacheability->addCacheContexts(['user.group_permissions'])
    ->addCacheTags(['safe_transaction_list', ApproverNudge::dismissalTag((int) $this->currentUser->id(), (int) $safe->id())])
    ->addCacheableDependency($this->nudge->configCacheability());
  if (!$this->nudge->isDismissed($this->currentUser, $safe)) {
    // Built before the snapshot read, like the refresh form: on the POST this
    // processes "Not now" and redirects, so the card never reads the chain first.
    $nudge_form = $this->formBuilder->getForm(TreasuryApproverNudgeForm::class, (int) $safe->id());
  }
}
$refresh = $this->formBuilder->getForm(TreasuryRefreshForm::class, (int) $safe->id());
$result = $this->snapshots->current($safe);
$variables = $this->cardVariables($safe, $result, $cacheability, $refresh);
if ($nudge_form !== NULL && $variables['approvers'] !== NULL) {
  $variables['approver_nudge'] = $this->approverNudge($group, $safe, $result->record['owners'] ?? [], $nudge_form, $cacheability);
}
```
Put the **cache tag / context additions for managers always** (even when dismissed), because the dismissed card must also be invalidated when `dismiss()` clears or a later reset; and put `user.group_permissions` + `safe_transaction_list` on every manager card. (D-09 says add them; adding them only for managers is fine and cheaper, members' card never varies by pending changes.)

**Dismiss form is built whenever a manager has not dismissed**, even if the fund turns out to have two approvers: the form must exist before the snapshot read (order constraint), and the owner count is not known then. If no nudge results, discard the array (it is never printed). This costs one `getForm()` per manager view, same as the refresh form.

**Cache pins that must keep passing** [VERIFIED: TreasuryTabRenderTest.php:104-125]: `assertSame(60, $card['#cache']['max-age'])`, `assertContains` for `safe_snapshot:<id>`, `safe_account:<id>`, `group:<id>`, `config:safe_network_list`, and `assertContains('user', $card['#cache']['contexts'])`; `TreasuryRefreshTest` pins `url.query_args:refresh` in contexts (:`testCardVariesByRefreshFlag`). All are `assertContains`/max-age, so additive metadata cannot break them. Do **not** call `setCacheMaxAge`/`mergeCacheMaxAge(0)` for the nudge (the pending-change query is invalidated by the `safe_transaction_list` tag, not by time).

**Where the render array is built:** a private `approverNudge()` method in `TreasuryViewBuilder` (it already builds all card render arrays with `SafeUi`/`TranslatableMarkup`). Keep the service decision-only so F32's Community Safe card can render its own.

### Pattern 2: The service and pending-addition detection (answers Q2)

**Service (new, `final`, side-effect free except `dismiss()`):** `group_treasury.approver_nudge`, class `Drupal\group_treasury\Service\ApproverNudge`.
Arguments: `@config.factory`, `@user.data`, `@entity_type.manager`, `@cache_tags.invalidator`, `@router.route_provider`. Public surface (names are discretion):
- `isEnabled(): bool` — `enabled` from config; treat a missing object/value as enabled (code must not crash on an install without the object).
- `state(SafeAccountInterface $safe, array $owners): ?array` — returns `NULL`, or `['state' => 'add']`, or `['state' => 'waiting', 'change_id' => int]`.
- `isDismissed(AccountInterface $viewer, SafeAccountInterface $safe): bool`; `dismiss(AccountInterface $viewer, SafeAccountInterface $safe): void` (writes `user.data`, invalidates the tag).
- `static dismissalTag(int $uid, int $safe_id): string`.
- `memberPageUrl(GroupInterface $group, AccountInterface $viewer, CacheableMetadata $cacheability): ?Url` (Pattern 5).
- `configCacheability(): CacheableMetadata` (the config object's tag).

**Helper signatures** [VERIFIED by reading group_treasury.module this session]:
- `_group_treasury_live_owner_changes(SafeAccountInterface $safe_account, $entity_type_manager): array` (module:780) — "Keyed by payment id: ['tx' => the payment, 'change' => see _group_treasury_owner_change()]". Query: `->condition('status', ['pending', 'draft'], 'IN')`, skips a tx whose `blockchain_tx_hash` is non-empty and one with nonce below the last known chain nonce. **No RPC**: the nonce comes from `_group_treasury_known_chain_nonce()` (module:812) = `\Drupal::service('safe_smart_accounts.snapshot_store')->get(...)`. The array key `(int) $tx->id()` **is the id to link** (`$live[(int) $tx->id()] = ['tx' => $tx, 'change' => $change];`).
- `_group_treasury_owner_change(string $data): ?array` (module:748) returns `['add' => string[], 'remove' => string[], 'threshold' => ?int]` with **lowercase** addresses; selector `0x0d582f13` is `addOwnerWithThreshold` (`'0x0d582f13' => ['add' => [$slot(0)], 'remove' => [], 'threshold' => $number(1)],`).
- `_group_treasury_after_live_changes(array $chain, array $live): array` (module:530): `@param array{owners: string[], threshold: int} $chain`; it sorts `$live` by nonce, then **`in_array($change['add'][0], $owners, TRUE)` / `array_search(..., TRUE)` strictly** — it needs lowercase owners in `$chain['owners']`. Returns `['owners' => ..., 'threshold' => ...]`.
- `_group_treasury_chain_owners()` (module:494) lowercases and dedupes (`array_values(array_unique(array_map(static fn ($owner): string => strtolower((string) $owner), $owners)))`) **but** logs a warning and calls `_group_treasury_unreadable_fund_warning()` (messenger) when the read is not `FRESH`. D-01 bans it.

**PITFALL (address case):** `record['owners']` can be EIP-55 (the test fixture is: `GroupTreasuryKernelTestBase::SEPOLIA_OWNER = '0x820eEf12958e2F904f0192f89bE1Ed6EcC2A9aE1'`, base.php:54). The service must reproduce `_group_treasury_chain_owners()`'s normalisation itself (`strtolower`, `array_unique`, `array_values`) before calling `_group_treasury_after_live_changes()`. Skipping this makes a swap (remove old + add new) or a re-add of the same owner project as two owners and shows a false "on the way".

**Decision algorithm (D-01, D-03):**
1. `$chain_owners = normalised $owners`. If `count !== 1` -> `NULL`. (Zero or 2+: no nudge.)
2. `$live = _group_treasury_live_owner_changes($safe, $this->entityTypeManager)`.
3. `$after = _group_treasury_after_live_changes(['owners' => $chain_owners, 'threshold' => 1-or-record-threshold], $live)`. `$chain['threshold']` is only carried through; pass the record's int threshold (default 1 when not an int).
4. If `count($after['owners']) >= 2` -> `waiting`; `change_id` = first key of `$live` (after sorting by nonce) whose `change['add'] !== []` and whose added address is not in `$chain_owners`. Sort by nonce yourself (the helper sorts a local copy only), lowest nonce first = the change the single approver must approve first.
5. Else `add`.
The helpers are procedural functions in `group_treasury.module`, loaded whenever the module is enabled; call them from the service (do not move them: another lane edits the module top, and moving causes merge conflicts).

**Link target:** `Url::fromRoute('group_treasury.transaction_view', ['group' => $group->id(), 'safe_transaction' => $change_id])` — the same parameter names the controller uses [VERIFIED: GroupTreasuryController.php:581-584]. Check `->access($viewer, TRUE)` and `addCacheableDependency()` like `finishLink()` (TreasuryViewBuilder.php:284-288); if not allowed, render the waiting sentence without a link.

**Needs nonce/RPC?** No. `state()` costs one entity query and one key-value read. Do not call `getNextNonce()` (module:445 wraps it and takes a lock).

**What D-07 relies on:** after a role-sync addition the threshold stays 1: `$new_threshold = max(1, min($after['threshold'], count($after['owners']) + 1));` [VERIFIED: group_treasury.module in `_group_treasury_propose_add_signer`]. With 1 owner at threshold 1 the fund becomes 1 of 2. The nudge text must therefore not say two people will have to agree. D-12 and D-13 as written are compatible.

### Pattern 3: The dismissal form (answers Q3)

Model: `TreasuryRefreshForm` [VERIFIED: src/Form/TreasuryRefreshForm.php:28-134].
- `final class ... extends FormBase`; `create()` pulls services; `getFormId()` returns a constant string (`'group_treasury_refresh_form'`); `buildForm(array $form, FormStateInterface $form_state, ?int $safe_account_id = NULL)` stores `$form_state->set('safe_account_id', $safe_account_id)`; the id is a **build argument set by the lazy builder on the server, never a posted value**.
- Form ids need not be unique per fund: one nudge form per page; the build arg re-supplies the fund on the POST because the POST re-runs `lazyCard()` which calls `getForm()` again with the same arg. New id: `group_treasury_approver_nudge_form`, class `Drupal\group_treasury\Form\TreasuryApproverNudgeForm`.
- Button: `'#type' => 'submit', '#value' => $this->t('Not now'), '#button_type' => 'default', '#attributes' => ['class' => ['btn', 'btn-default', ...]]`. **Not `btn-primary`**: "Propose a payment" is the screen's only primary (21-UI-SPEC rule: "The single primary button on each screen: T1 "Propose a payment""; `TreasuryPaymentsTest.php:235-256` counts `btn-primary`).
- Submit: reload `safe` (`loadSafe()` pattern, :139-145); find a group of the fund where the viewer has **`manage group_treasury`** (re-check server-side; `viewableGroup()` at :150-158 uses `'view group_treasury'` — change to `'manage group_treasury'`); if none, do nothing. Then `$this->nudge->dismiss($this->currentUser(), $safe)`; `$form_state->setRedirect('group_treasury.treasury', ['group' => $group->id()])` (post/redirect/get so the next GET rebuilds the card; the refresh form does the same, :118-121 / :130-133). The form token is the CSRF check (`TreasuryRefreshForm` doc: "A Form API POST, so the form token is the CSRF check").
- **`user.data` usage:** `$this->userData->set('group_treasury', $uid, 'approver_nudge_dismissed:' . $safe_id, 1)`; read with `->get('group_treasury', $uid, $name)` (returns NULL when absent). The uid is always `$viewer->id()` from `current_user`, never from input. The `users_data` table is already installed in the base test class [VERIFIED: GroupTreasuryKernelTestBase.php:181 `$this->installSchema('user', ['users_data']);`]. A newly linked fund is a new SafeAccount entity with a new id, so its key is unset and it nudges again (S2).
- **Cache tag:** `group_treasury_approver_nudge:<uid>:<safe_id>` (invented name; any string is valid). Add it to the card's cacheability for managers (Pattern 1) and invalidate it in `ApproverNudge::dismiss()` via `cache_tags.invalidator` — **the form calls the service, so the tag lives in one place**. The card is already varied per user (`'user'` context), so the tag only exists to bust that user's cached card after the write.
- **Guard traps:** `PageTitlesTest::testCodeTitles()` finds forms with `$form['#title'] = $this->t(...)` in `src/Form/*.php` and asserts `assertCount(3, $titles, 'Set up, the wizard step and propose set a form title.')` [VERIFIED: tests/src/Unit/Guard/PageTitlesTest.php:45-52]. **The new form must not set `$form['#title']`** or the count becomes 4 and the guard fails. Do not call `organizerNetworkLabel()` outside the three listed forms (CopyRulesTest `NETWORK_LABEL_PHP`).
- `RouteMethodsGuardTest` only inspects routes with `_method: POST` or `_csrf_request_header_token`; a Form API POST on the existing tab route needs no new route, so it is not tripped.

### Pattern 4: Before-real-money notice on the two forms (answers Q5)

**How network choice is known server-side:** it is not, beyond defaults. `TreasuryCreateForm` uses `$networks = $this->networkChoices();` and `$form['network'] = $this->buildTreasuryNetworkField();` (radios when 2+, a `value` element when 1) [VERIFIED: TreasuryCreateForm.php:192,261; safe_smart_accounts SafeAccountFormTrait.php:61-86]. `TreasuryLinkForm` does the same with `$this->registry->loadAll()` and radios when `count($networks) > 1` [VERIFIED: TreasuryLinkForm.php:201,231-261]. Neither radio group has `#ajax`, so a first render can only key on what is **offered**. The existing banner does the same: `SafeUi::testNetworkBannerForChoices(array_values($networks)) + ['#weight' => -100]` (Create :213, Link :213), which shows only when **all** offered networks are tests [VERIFIED: SafeUi.php:122-135].

**Placement:** right after the banner, before the intro: Create form `$form['real_money_notice'] = ... + ['#weight' => -90]` (the description container is `-50`); Link form same weight (intro is `-20`). `TreasuryWizardStepForm extends TreasuryCreateForm` and calls `parent::buildForm()` [VERIFIED: TreasuryWizardStepForm.php:18,31], so it inherits the notice automatically.

**Prescribed helper:** one static method on a small final class (e.g. `Drupal\group_treasury\Ui\FundNotices::beforeRealMoney(array $networks): array`), called as one line in each form. A static helper avoids changing the forms' constructors (`TreasuryCreateForm::create()` passes four positional args and another lane touches this area). It:
- returns `[]` + cacheability when every network `isTestnet()` (so **shipped config shows nothing**, S4);
- else `SafeUi::inlineAlert('info', new TranslatableMarkup('This fund will hold real money.'), new TranslatableMarkup('Before money goes in, we suggest adding a second person who can approve payments.'))` with **no role** (a `role="alert"` would make it a blocking error; `inlineAlert()` allows `NULL`, `'alert'`, `'status'` [VERIFIED: SafeUi.php:289-295]). Split into title + body so it reads as D-14;
- applies `CacheableMetadata` of every network (as `testNetworkBannerForChoices()` does) and of the config object;
- honours `enabled` from `group_treasury.approver_nudge` (read via `\Drupal::config()` in the static method; acceptable because it avoids touching constructors).
Mixed registry (some test, some real): the helper shows the notice when **any** offered network is non-test (the decided D-05 wording "offered or chosen"). Optional refinement for the planner: for 2+ radios give the notice `#states => ['visible' => [':input[name="network"]' => ['value' => <non-test id>]]]` (OR'd when several) so JS users see it only when a real network is picked; without JS it simply stays visible (harmless, non-blocking). Kernel tests can only assert the attribute, so keep the always-visible notice as the minimum and treat `#states` as optional.

**Test fixtures:** `TreasuryCreateFormTest::addNetwork()` hard-codes `'is_testnet' => TRUE` [VERIFIED: TreasuryCreateFormTest.php:543], so flip one with `$this->network->set('is_testnet', FALSE)->save()` (the pattern `TreasuryTabRenderTest::testBannerFollowsIsTestnet` uses) or add a param. `TreasuryLinkFormTest::addNetwork($id, $chain_id, $label, $weight, $testnet = TRUE)` already takes a testnet flag [VERIFIED: TreasuryLinkFormTest.php:758-766], and `testTwoNetworksAreRadiosInRegistryOrder` already renders a mixed registry (it adds `'ethereum_sepolia'` with `FALSE`) — so that existing test will now show the notice; its assertions (radio order, "Practice mode" absent) are unaffected by an extra info alert, but re-run it.

### Pattern 5: Member-management link (answers Q4)

- Open Social route: `view.group_manage_members.page_group_manage_members`, view id `group_manage_members`, display `page_group_manage_members`, `path: group/%group/membership` [VERIFIED: html/profiles/contrib/social/modules/social_features/social_group/config/optional/views.view.group_manage_members.yml:16,936-937,990]; the module itself redirects to it with `['group' => $group->id()]` [VERIFIED: social_group.module:1189-1190 `'view.group_manage_members.page_group_manage_members', ['group' => $group->id(), []]`]. Access type on that view: `type: group_managers_only` [VERIFIED: same yml:647].
- Plain Group route: `view.group_members.page_1`, view id `group_members`, `path: group/%group/members` [VERIFIED: html/modules/contrib/group/config/optional/views.view.group_members.yml:9,708-715]; access `group_permission: 'administer members'` [VERIFIED: :531-534 on the default display; `page_1` sets only `display_extenders`/`path`/`menu`, so it inherits [CITED from that YAML, not booted]].
- **A `manage group_treasury` holder can fail both** (it is not `administer members`, and not necessarily "group manager"), so the **text-only fallback is a production path**, not just a test path. The help text "They need to have signed in to this site at least once." must still render when there is no link.
- **Exists + may open:** for each candidate name in order:
  ```php
  try { $this->routeProvider->getRouteByName($name); } catch (RouteNotFoundException) { continue; }
  $url = Url::fromRoute($name, ['group' => $group->id()]);
  try { $access = $url->access($viewer, TRUE); } catch (\Throwable) { continue; }   // missing parameter etc.
  $cacheability->addCacheableDependency($access);
  if ($access->isAllowed()) return $url;
  ```
  `Url::access()` on a missing route throws, hence the pre-check and the try/catch. Merge the access result's cacheability into the card (same call shape as `finishLink()`, TreasuryViewBuilder.php:284-288).
- **Kernel environment:** `GroupKernelTestBase::$modules = ['entity', 'flexible_permissions', 'group', 'options']` [VERIFIED: html/modules/contrib/group/tests/src/Kernel/GroupKernelTestBase.php:21] plus the base test's `siwe_login`, `safe_smart_accounts`, `group_treasury`: **no `views`, so neither view route exists in tests** -> text-only. To test the link without a fake route, set the config candidates to an existing `{group}` route: `$this->config('group_treasury.approver_nudge')->set('member_page_routes', ['no.such.route', 'group_treasury.link'])->save();` (`group_treasury.link` is `/group/{group}/treasury/link`, access `accessManage`, which a manager passes [VERIFIED: group_treasury.routing.yml; TreasuryLinkFormTest.php:180-185 `$url->access($this->organizer)`]). Assert the first (missing) name is skipped and the second becomes the href; assert a member-without-manage never gets the form. This needs no test module.

### Pattern 6: Config (answers Q6)

- `group_treasury` has **no `config/install` today**; `config/` contains only `schema/` [VERIFIED: `ls config` -> `schema`]. Schema file `config/schema/group_treasury.schema.yml` holds one entry [VERIFIED: file read]:
  ```yaml
  group.type.*.third_party.group_treasury:
    type: mapping
    label: 'Group treasury settings'
    mapping:
      creator_treasury_wizard:
        type: boolean
        label: 'Group creator must complete treasury deployment'
  ```
- Add `config/install/group_treasury.approver_nudge.yml` (`enabled: true`; `member_page_routes:` list with the two names) and the schema entry `group_treasury.approver_nudge:` with `type: config_object`, `mapping: enabled: {type: boolean}`, `member_page_routes: {type: sequence, sequence: {type: string}}` (plain labels). Kernel tests run with strict schema, and the base class calls `$this->installConfig(['siwe_login', 'safe_smart_accounts', 'group_treasury']);` [VERIFIED: GroupTreasuryKernelTestBase.php:184], so the object is installed (and validated) in **every** group_treasury kernel test the moment the file exists. A typo in the schema fails all of them: run one cheap class first (`TreasuryTabRenderTest`).
- `SocialGroupTreasuryInstallTest` extends the same base and only calls `social_group_treasury_install()` directly; a new config object does not touch it. Still run it.
- Guard traps on the YAML: `NoMockNoLiteralTest` scans `yml` (and php/module/twig/js, **comments included**) with `'network name' => '/\b(?:sepolia|hardhat|mainnet|goerli|holesky)\b/i'` and `'chain id'` patterns [VERIFIED: safe_smart_accounts GuardScanner.php:32-38, extensions :51] — never write those words even in a comment. `CopyRulesTest::testNoLocalNodesCoupling` bans `/localnodes|--ln-/i` in **every** file type of the module except `tests/` and `.git` [VERIFIED: CopyRulesTest.php `testNoLocalNodesCoupling`]; do not mention LocalNodes in new files, CSS or comments. Keep the route names themselves (no banned words in them).
- Absent object on an old install: CLAUDE.md forbids update hooks; code defaults (`enabled` treated as on, no candidates = text only) so a missing object cannot crash.

### Pattern 7: Theme hook and template (answers Q8)

- `hook_theme()` variables list: add `'approver_nudge' => NULL,` [VERIFIED: group_treasury.module:30-47 `'refresh_notice' => NULL,` is the last entry]. One line, in contested territory (another lane edits the module top); keep the hunk to that single line.
- `setupSection()` builds its own card with only some variables (TreasuryViewBuilder.php:163-171, 242-246); the default `NULL` means the set-up card never prints the nudge (D-04).
- Twig: after the `{% if approvers is not null %} ... {% endif %}` block (template lines 90-108) add `{% if approver_nudge %}{{ approver_nudge }}{% endif %}`; document the variable in the `@file` header (lines 12-33). Wrap the nudge in its own `<div class="group-fund-card__nudge" role="group" aria-labelledby=...>` (no `group-fund-card` token on its own: `TreasuryUnlinkTest` and others select by `contains(concat(" ", class, " "), " group-fund-card ")`, which matches whole tokens only, so `group-fund-card__nudge` is safe; but do **not** reuse `group-fund-card__record-link`, which `SafeAppLinkTest.php:282` counts).
- Markup: heading `<h3 class="group-fund-card__heading">` for "Add a second person who can approve payments"; `<p>` body; link `class="btn btn-link"` (not primary) "Make another organizer"; `<p class="help-block">` help text; the dismiss form (`{{ approver_nudge.form }}` or built as one render array with `#theme`/`#type` children). Reuse `alert alert-info safe-inline-alert` classes only if you want the boxed look; simplest is to wrap in a `container` with `class="alert alert-info group-fund-card__nudge"` using stock socialbase `alert` classes (the template header already lists "Stock socialbase classes only (card, table, alert, visually-hidden)").
- CSS/library: `group_treasury/treasury_tab` is attached by `lazyCard()` already (`$build['#attached']['library'][] = 'group_treasury/treasury_tab'`, :382); add a few `.group-fund-card__nudge` margin/gap rules to `css/treasury-tab.css` (no new library). `SafeUi::LIBRARY` is attached too.
- Existing selectors that count alerts: `TreasuryReadStateTest.php:47` and `TreasuryStatesTest.php:84,170,315,357` count `safe-inline-alert` **with** `alert-warning` or `alert-danger`; an `alert-info` nudge does not match those. Tests asserting `0` `safe-inline-alert` (e.g. `TreasuryStatesTest.php:190`, `TreasuryRefreshTest` freshness test) use a **member** viewer; the nudge is manager-only, so unaffected. If you reuse the `safe-inline-alert` class on the nudge, those member tests still pass, but the manager tests that count it would not; prefer plain `alert alert-info` without `safe-inline-alert`.

### Anti-Patterns to Avoid
- **Using the `alert` template variable** for the nudge: it is the one read-state alert (D-04); `TreasuryStatesTest`/`ReadState` pin one alert.
- **Calling `_group_treasury_chain_owners()`**: it fires a messenger warning on non-fresh reads (D-01).
- **Passing EIP-55 owners to `_group_treasury_after_live_changes()`**: strict `in_array`/`array_search` (see Pattern 2 pitfall).
- **A `btn-primary` anywhere in the nudge** (one-primary rule).
- **`drush config:set` / `hook_update_N` / config in `docker/entrypoint.sh`**: CLAUDE.md.
- **Network or role names in the condition or text** (D-02, D-07).
- **Moving or editing `_group_treasury_*` helpers**: another lane owns the module top.

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Per-person flag | A custom table or cookie | `user.data` (`UserDataInterface`) | Core, cleaned on user deletion |
| CSRF on "Not now" | Own token | Form API (`FormBase` + form token) | Same as `TreasuryRefreshForm` |
| Pending-change detection | Re-parse calldata / read RPC | `_group_treasury_live_owner_changes()` + `_group_treasury_after_live_changes()` | Already handles replaced/sent/nonce edge cases without RPC |
| Route-exists check | String matching of route names | `router.route_provider` `getRouteByName()` in try/catch + `Url::access()` | Views routes only exist when views is installed |
| Info box | New alert component | `SafeUi::inlineAlert('info', ...)` for the form notice; stock `alert alert-info` for the card | Already styled, 22-UI-SPEC tokens |
| Non-test detection | Chain ids / names | `SafeNetworkInterface::isTestnet()` from the registry | F16: no network literals in this module (NoMockNoLiteral) |

**Key insight:** the module already solved every hard part (nonce-aware pending changes, strict cache metadata, POST forms inside lazy builders). The phase is wiring, wording truth and tests; custom logic is the only way to get it wrong.

## D-11: every occurrence of the false sentence (answers Q7)

Source (module repo, `grep` of `repos/` this session, files read where noted):
| Place | Text variant | Notes |
|-------|--------------|-------|
| `src/Service/TreasuryViewBuilder.php:87` (`fundSection()` intro) | "The group fund is held in a shared account that needs several organizers to approve payments." | `'#value' => new TranslatableMarkup(...)` |
| `src/Service/TreasuryViewBuilder.php:259` (`setupSection()` intro) | same | |
| `src/Controller/GroupTreasuryController.php:333` (empty state, organizer) | "A group fund is held in a shared account that needs several organizers to approve payments." | article variant "A", `$this->t(...)` |
| `src/Form/TreasuryCreateForm.php:224` | "A group fund is held in a shared account that needs several organizers to approve payments. Choose who approves, then confirm it in your wallet." | non-sponsored intro |
| `src/Form/TreasuryCreateForm.php:231` | "A group fund is held in a shared account that needs several organizers to approve payments. Choose who approves." | sponsored second paragraph |
Test and e2e pins:
- `tests/src/Kernel/TreasuryTabRenderTest.php:65` ("The group fund is held in a shared account that needs several organizers..." in the ordered-needles list)
- `tests/src/Kernel/TreasuryCreateFormTest.php:368` (the :224 variant, `testCopyAndLayout`; it also uses `strpos($html, 'A group fund is held')` at ~:381 to order the banner before the intro, so keep an "A group fund is held" prefix or update that needle)
- `tests/src/Kernel/TreasuryLinkFormTest.php:197` (the :333 variant in `testOrganizerEmptyStateShowsTwoChoiceCards`)
- **Main repo** `tests/e2e/helpers/treasury.ts:166` (the :224 variant) — outside the module repo, committed in the main worktree.
- Spec drift: `21-UI-SPEC.md` T1 layout and Empty state still quote the old sentence. Do not edit the spec; note that D-11/F20 supersede it.

**Minimal truthful wording (recommended):** keep each variant's opening article and replace the claim:
- "The group fund is held in a shared account. The people your group chose approve each payment."
- "A group fund is held in a shared account. The people your group chose approve each payment." (empty state)
- Create form: "A group fund is held in a shared account. The people your group chose approve each payment. Choose who approves, then confirm it in your wallet." and "... Choose who approves."
This is F20's quoted true wording; contains no banned word. Keep the "A group fund is held" and "The group fund is held" prefixes so existing ordering assertions (`TreasuryTabRenderTest` needle order, `TreasuryCreateFormTest` banner-before-intro `strpos`) need only the text updated.

**"Needs @k of @n organizers to approve a payment." for 1 of 1:** it is *true* (one organizer approves, and 1 of 1 is the actual rule) but reads badly ("1 of 1 organizers") and mildly implies a group. It is not the F20 breach (it states the real threshold, not "several"). It is pinned in at least `TreasuryBalancesTest:35,118`, `TreasuryReadStateTest:53`, `TreasuryStatesTest:93,272`, `TreasuryLinkFormTest:173`, `TreasuryProposeFormTest:286`, `TreasuryCreateFormTest:212`, and duplicated in safe_smart_accounts (`SafeAccountFormTrait.php:122`, `js/approval-fields.js:24`, `SafeTransactionFormTrait.php:195`, `SafeAccountManageForm.php:1156`). **Recommend leaving it unchanged** in this phase (log a todo for a plural form). The new nudge sits directly below it and says plainly "one person approves every payment".

## Runtime State Inventory

Not a rename/refactor/migration phase: omitted by the template rule. For completeness: stored data = new `users_data` rows only for dismissals (none pre-exist); no service config, OS registration, secrets or build artifacts are affected. Existing installs lack the new config object; code defaults handle that (no update hook, per CLAUDE.md).

## Common Pitfalls

### Pitfall 1: Guard tests scan comments and YAML
**What goes wrong:** `NoMockNoLiteralTest::testModuleHasNoMockOrLiteral` fails on the bare word `sepolia`/`mainnet`/`goerli`/`holesky`/`hardhat`, a 40-hex address, a known chain id, or `mock_mode` anywhere outside `tests/`. `CopyRulesTest::testNoLocalNodesCoupling` fails on `localnodes` or `--ln-` anywhere outside `tests/`.
**How to avoid:** write docblocks and YAML without those words; refer to "a real network" / "a test network".
**Warning signs:** guard class fails with a `file:line: network name: ...` hit.

### Pitfall 2: PageTitlesTest form count
**What goes wrong:** a new form that sets `$form['#title'] = $this->t('...')` makes the guard's `assertCount(3, $titles)` fail.
**How to avoid:** the nudge form sets no `#title`.

### Pitfall 3: CopyRules BANNED list in new strings
**What goes wrong:** `/\b(?:safe smart accounts?|transactions?|signatures?|gas|nonces?|blockchains?|sepolia|testnets?|etherscan)\b/i` [VERIFIED: safe_smart_accounts CopyRulesTest.php:37] flags any string in `t()`, `new TranslatableMarkup()`, `|t` Twig, formatPlural. D-12/13/14 strings contain none of these. D-07/F13 words ("wallet", "network", "owner", "signer", "Safe") are **not** in the guard (a todo is deferred), so a violation there is caught only by the kernel text assertion you add (Validation Architecture).

### Pitfall 4: Address case in the projection (see Pattern 2)

### Pitfall 5: The role-sync path silently does nothing in some cases
`_group_treasury_sync_signers()` returns without message when the user has no `field_ethereum_address` (`if (empty($ethereum_address)) { return; }`) and runs only on membership insert/update/delete; an organizer who already holds the role before linking an address is **not** re-synced when they later sign in [VERIFIED: group_treasury.module:319-444 read]. So "Make another organizer" works for a member with a linked account at the moment of the role grant. The D-12 help text ("They need to have signed in to this site at least once") is the honest hint; D-06's link target is correct. Log as an open question rather than change the sync (out of scope, "no new add-approver flow").

### Pitfall 6: One primary per screen
"Propose a payment" is the only `btn-primary` on the fund tab for people who may propose. "Make another organizer" is `btn btn-link`/plain link; "Not now" is `btn btn-default`.

### Pitfall 7: Existing manager-viewer tests now see a nudge
The default fixture has one owner (`SEPOLIA_OWNER`), and a `manage` holder viewing the active card now gets the nudge block. Cases to re-run: `TreasuryUnlinkTest` (organizer renders the tab; selectors are scoped to the Manage section, and a `group-fund-card`/`group-fund-manage` order query at :80), `SafeAppLinkTest.php:267-290` (organizer; counts `group-fund-card__record-link` = 1 and `app.safe.global` links = 0), `TreasuryPaymentsTest` (organizer tests at :122, :381, :434, :457, :497 render lists/pages; the `btn-primary` counts at :235-256 are members), `NetworkNameVisibilityTest` (organizer renders the tab; `assertNoLabel` requires no registry label in the HTML: the nudge must never print the network label), `TreasuryStatesTest` (organizer, set-up states: no nudge there). None is expected to fail if the nudge uses no `btn-primary`, no `safe-inline-alert alert-warning/danger`, and no network label, but they are the regression set.

### Pitfall 8: Form built inside a lazy builder and a form-bound POST
Build the nudge form before the snapshot read (Pattern 1) or a POST would read the chain first. Do not build the nudge form in `setupSection()` or for the unknown-network state.

### Pitfall 9: Mixed registry notice text
In a registry with both test and real networks, "This fund will hold real money" shows even if the organizer will pick a test network (unless `#states` is used). Acceptable and non-blocking; noted for the owner's eye (H6).

## Code Examples

### Quoted source for values used above
```
# group_treasury.services.yml:22-34 (view_builder wiring) — see Pattern 1.
# TreasuryViewBuilder.php:372:
#   $refresh = $this->formBuilder->getForm(TreasuryRefreshForm::class, (int) $safe->id());
# TreasuryViewBuilder.php:173:
#   if (!$group->hasPermission('manage group_treasury', $this->currentUser)) {
# TreasuryViewBuilder.php:161:
#   ->addCacheContexts(['user.group_permissions', 'user']);
# GroupTreasuryController.php:472:
#   'tags' => ['group:' . $group->id(), 'safe_account:' . $treasury->id(), 'safe_transaction_list'],
# GroupTreasuryController.php:581-584:
#   Url::fromRoute('group_treasury.transaction_view', ['group' => $group->id(), 'safe_transaction' => $payment->id(), ]),
# group_treasury.routing.yml (transaction_view): path: '/group/{group}/treasury/transaction/{safe_transaction}'
# user.data: public function get($module, $uid = NULL, $name = NULL);  public function set($module, $uid, $name, $value);
```
`safe_transaction_list` is the list tag already used by the controller for the same data; it is the default list cache tag of the `safe_transaction` entity type (no custom `list_cache_tags` override in `safe_smart_accounts/src/Entity`: `grep list_cache_tags` returned nothing) [VERIFIED by grep + controller use].

### Config object (shape)
```yaml
# config/install/group_treasury.approver_nudge.yml
enabled: true
member_page_routes:
  - view.group_manage_members.page_group_manage_members
  - view.group_members.page_1
```
```yaml
# config/schema/group_treasury.schema.yml (insert above the existing entry)
group_treasury.approver_nudge:
  type: config_object
  label: 'Second approver nudge'
  mapping:
    enabled:
      type: boolean
      label: 'Show the second-approver nudge'
    member_page_routes:
      type: sequence
      label: 'Member page routes, in order'
      sequence:
        type: string
        label: 'Route name'
```

### Dismissal key
```php
$name = 'approver_nudge_dismissed:' . $safe->id();            // user.data name
$this->userData->set('group_treasury', (int) $viewer->id(), $name, 1);
$this->tagsInvalidator->invalidateTags([self::dismissalTag((int) $viewer->id(), (int) $safe->id())]);
```

### Testing the pending-addition state without RPC
Create the pending change as an entity (as `NetworkNameVisibilityTest::payment()` does): `safe_transaction` with `safe_account`, `to_address` = the fund's address, `value` `'0'`, `data` = `_group_treasury_encode_add_owner(strtolower(<address>), 1)` (module:935), `operation` `0`, `nonce` `0`, `status` `'pending'`, and `setSnapshot(['nonce' => '0'])` (so the stored chain nonce does not mark it replaced). `_group_treasury_encode_add_owner` is already used by `MembershipChangeNonceTest.php` line ~`assertSame(_group_treasury_encode_add_owner(strtolower(self::NEWCOMER), 1), $proposal->getData())`.

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| "needs several organizers" first-mention sentence | F20 true wording "The people your group chose approve each payment" | F20 ruling; D-11 | Five source places, four pins |
| Alert-only card messaging | Separate `approver_nudge` variable | This phase | Keeps "one read-state alert" invariant |

**Deprecated/outdated:** `21-UI-SPEC.md` first-mention sentence (superseded by F20/D-11; leave the spec).

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | `router.route_provider::getRouteByName()` throws `RouteNotFoundException` and `Url::access()` throws for a missing route | Pattern 5 | If it returned NULL instead, the try/catch is harmless; low |
| A2 | Core deletes `user.data` rows on user deletion (`user.module` delete path near :1138 deletes `user.data` for module uninstall; per-user cleanup is core `user_delete`) | Standard Stack | Orphan rows only; harmless |
| A3 | `page_1` of the plain Group members view inherits the default display's `administer members` access | Pattern 5 | Only affects whether the fallback link shows; text-only fallback covers it |
| A4 | Views turns `%group` into `{group}` so the route takes `['group' => id]` for both view routes | Pattern 5 | Confirmed for the Open Social route by its own redirect (social_group.module:1189-1190); plain Group route is the same convention |
| A5 | Wording "They need to have signed in to this site at least once." is accurate for the role-sync (an address must be linked at the moment the role is granted) | Pitfall 5 | Slightly incomplete; owner wording question |
| A6 | Adding the dismissal tag as a per-person-per-fund cache tag is cheap enough | Pattern 3 | Tag count grows with managers x funds; negligible pre-launch |

## Open Questions (RESOLVED)

1. **D-13 "takes effect once the current approver approves the change" vs the module's own message "It shows on the group fund page until it's approved and sent."**
   - What we know: the change needs approval *and* sending before it is on the public record (module `_group_treasury_propose_add_signer` status message).
   - Recommendation: say "once the current approver approves and sends the change" (mirrors the existing message), or keep D-13 as written and log; planner picks and pins one string.
   - **RESOLVED:** CONTEXT D-15 ("…once the current approver approves and sends the change.").
2. **Sponsored create form copy vs D-14.** The sponsored intro says "Set up the practice fund. Your community covers the fee." (TreasuryCreateForm.php:223). Sponsorship is a site-wide setting (`DeploymentMode::sponsorshipRequired`, `SponsoredFundCreation::isRequired()`), not tied to a test network, so on a real network the form could say "practice fund" beside "This fund will hold real money." Pre-existing wording; out of scope; log a todo.
   - **RESOLVED:** out of scope; D-16 wording ("If this fund will hold real money…") is true beside it; todo.
3. **Role sync silently skips a member with no linked account**, and never re-syncs an existing organizer who links later (Pitfall 5). Not changed here ("no new add-approver flow").
   - **RESOLVED:** CONTEXT D-18 and D-20 (help text says they must have signed in; todo).
4. **Mixed-registry notice** (Pitfall 9): `#states` refinement or accept always-visible.
   - **RESOLVED:** CONTEXT D-16 (always visible when any offered network is not a test one; no `#states`).
5. **D-03 gap** (sent but unconfirmed change is not "live"): accepted, todo already logged.
   - **RESOLVED:** CONTEXT D-03 (accepted gap, todo).

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| PHPUnit via `scripts/run-phpunit.sh` (ddev image) | Kernel/Unit tests | yes (given green baseline: 7 tests / 244 assertions) | ddev webserver v1.25.5 image per task | none needed |
| Machine capacity | Test runs | **load 12.45 at research time (limit 12), 11 GB available** | n/a | Wait until load < 12; one class per run; I did not run tests |
| Git (module repo `repos/group_treasury`, branch `p38-approver-nudge`) | commits | yes | n/a | n/a |
| Browser / e2e (Playwright in main repo `tests/e2e`) | e2e pin update only | not run | n/a | Text-only update of `treasury.ts:166` |

**Missing dependencies with no fallback:** none. **Missing with fallback:** none.

## Validation Architecture

`workflow.nyquist_validation` is `true` [VERIFIED: .planning/workstreams/v4/config.json `"nyquist_validation": true`].

### Test Framework
| Property | Value |
|----------|-------|
| Framework | PHPUnit (Drupal KernelTestBase + UnitTestCase/TestCase guards) via `scripts/run-phpunit.sh` |
| Config file | Drupal core phpunit config used by the script; tests `@group group_treasury` |
| Quick run command | see below, one class at a time |
| Full suite command | run each class below sequentially, never in parallel (shared machine) |

Command template (from the worktree root `/home/dev/orca/workspaces/fresh3-orca/p38-approver-nudge`; before each run check `uptime` 1-min load < 12 and `free -g` >= 6 GB available):
```
DDEV_NETWORK=ddev-ln-p38-approver-nudge_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-p38-approver-nudge-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 timeout -k 10s 900 bash scripts/run-phpunit.sh --filter <ClassName> html/modules/contrib/group_treasury
```

### Phase Requirements -> Test Map
| Ref | Behavior | Test Type | Class / test | Command filter | File exists? |
|-----|----------|-----------|--------------|----------------|--------------|
| S1 | Manager with 1 owner sees heading, body, "Make another organizer" help; member (view+propose only) sees none and no nudge form; 2 owners (`queueSafeRead('base')` / `setSnapshot(['owners' => BASE_OWNERS, 'threshold' => 2])`) none; last-known (read failed) 1-owner still shows; `enabled: false` shows none; unknown-network/ set-up states show none | Kernel | NEW `ApproverNudgeCardTest` | `ApproverNudgeCardTest` | Wave 0 |
| S1 | Nudge text has no `signer|owner|safe|wallet|chain|network|transaction|gas|token` (case-insens, whole word); no `btn-primary` in the nudge; no registry label | Kernel | `ApproverNudgeCardTest` | same | Wave 0 |
| S1 | Member-page link: with config candidates `['no.such.route', 'group_treasury.link']` the first is skipped, link href = `/group/{id}/treasury/link`; default candidates in kernel -> text-only with the help text still shown | Kernel | `ApproverNudgeCardTest` | same | Wave 0 |
| S2 | Submitting the nudge form as manager A: `user.data` set for A+fund only, tag invalidated (cache probe item tagged with the dismissal tag is gone, as `TreasuryRefreshTest::testRefreshReadsChainAndRedirects` does for `safe_snapshot`), redirect = `group_treasury.treasury` with `['group' => id]`; A's card no longer shows it, manager B's still does; a second (new) fund for A nudges again; a member's submit sets nothing (server-side permission re-check) | Kernel | NEW `ApproverNudgeDismissTest` | `ApproverNudgeDismissTest` | Wave 0 |
| S3 | Pending `addOwnerWithThreshold` entity (nonce 0, status pending, no hash) with the snapshot at nonce 0: waiting sentence + "See the change" link = `/group/{id}/treasury/transaction/{tx id}`, no "Make another organizer", no dismiss form needed; a **replaced** change (snapshot nonce above it) -> plain nudge; a swap (remove old + add new) -> plain nudge, not waiting; EIP-55 vs lowercase owners projected correctly; no RPC (`$this->rpcHistory === []`) | Kernel | `ApproverNudgeCardTest` | same | Wave 0 |
| S1/S3 | Cache metadata: tags contain `safe_transaction_list` and the dismissal tag, contexts contain `user.group_permissions` and `user` and `url.query_args:refresh`, max-age still 60 | Kernel | extend `TreasuryTabRenderTest` (or the new class) | `TreasuryTabRenderTest` | exists, extend |
| S4 | Non-test network (`$this->network->set('is_testnet', FALSE)->save()` or `addNetwork(..., FALSE)`): create form, wizard step and link form each contain "This fund will hold real money." and the form still submits (not a block: no required field/`#access` change); shipped fixtures (two test networks) show no notice; mixed registry shows the notice | Kernel | extend `TreasuryCreateFormTest`, `TreasuryLinkFormTest` | each class | exist, extend |
| S5 | No source or rendered string says "several organizers"; planted-violation case proves the guard fires | Unit | NEW guard `NoVoteClaimCopyTest` modelled on `CopyRulesTest` (uses `GuardScanner::userStrings()`; plant a tree with the old sentence and assert it is reported; assert the real module tree reports `[]`) | `NoVoteClaimCopyTest` | Wave 0 |
| S5 | Updated pins: `TreasuryTabRenderTest:65`, `TreasuryCreateFormTest:368`, `TreasuryLinkFormTest:197`, `tests/e2e/helpers/treasury.ts:166` | Kernel + e2e text | existing | each class | exist, edit |
| S5 | web3-off inert | Static check | Documented, not testable in module kernel: only `localnodes_web3` depends on `group_treasury:group_treasury` [VERIFIED: modules/localnodes_web3/localnodes_web3.info.yml `- group_treasury:group_treasury`], and `docker/entrypoint.sh:335-336` / `:545-546` enable `localnodes_web3` only `if [ "${WEB3_ENABLED:-false}" = "true" ]`; no `group_treasury` in `localnodes_platform.info.yml` | manual grep in plan verification | n/a |

### Regression classes (run one by one after the change; each must stay green)
`TreasuryTabRenderTest`, `TreasuryRefreshTest`, `TreasuryStatesTest`, `TreasuryBalancesTest`, `TreasuryReadStateTest`, `TreasuryPaymentsTest`, `TreasuryUnlinkTest`, `NetworkNameVisibilityTest`, `SafeAppLinkTest`, `TreasuryCreateFormTest`, `TreasuryLinkFormTest`, `SocialGroupTreasuryInstallTest`, `MembershipChangeNonceTest`, and the four unit guards `CopyRulesTest`, `NoMockNoLiteralTest`, `PageTitlesTest`, `RouteMethodsGuardTest`.

### Failure signals to read
- A schema typo in the new config: **every** kernel class fails in `setUp` with a schema/`SchemaIncompleteException`-style error on `group_treasury.approver_nudge` (fastest tripwire: run `TreasuryTabRenderTest` first).
- `PageTitlesTest`: "Set up, the wizard step and propose set a form title." count mismatch = new form set `#title`.
- `NoMockNoLiteralTest` / `CopyRulesTest`: output lists `file:line: network name: ...` or a coupling hit = a banned word in a new comment/YAML.
- `TreasuryTabRenderTest::testTabRendersInOrder`: needle order failure = D-11 text changed but a needle not updated, or the nudge printed before Balances.
- `TreasuryPaymentsTest` `btn-primary` counts or `SafeAppLinkTest` `record-link` counts changed = the nudge markup used a primary button or the record-link class.
- Unit guard planted case reports nothing = the new guard does not fire (reject it).

### Sampling Rate
- **Per task commit:** the new class for that task + the guard unit tests it can touch (`PageTitlesTest`, `CopyRulesTest`, `NoMockNoLiteralTest`; Unit, seconds).
- **Per wave merge:** all regression classes above, sequentially.
- **Phase gate:** full list green before `/gsd-verify-work`.

### Wave 0 Gaps
- [ ] `tests/src/Kernel/ApproverNudgeCardTest.php` — S1, S3
- [ ] `tests/src/Kernel/ApproverNudgeDismissTest.php` — S2
- [ ] `tests/src/Unit/Guard/NoVoteClaimCopyTest.php` — S5 (with a planted-violation proof)
- [ ] A kernel helper for a pending add-owner change and for a manager viewer (organizer role `fund_group-admin` carries `manage group_treasury` [VERIFIED: GroupTreasuryKernelTestBase.php:319-326]; member role carries only `view group`, `view group_treasury`, `propose group_treasury transactions` [:309-313])
- Framework install: none.

## Security Domain

`security_enforcement` is not set to `false` in config [VERIFIED: config.json has no such key], so this section applies.

### Applicable ASVS Categories

| ASVS Category | Applies | Standard Control |
|---------------|---------|-----------------|
| V2 Authentication | no | n/a |
| V3 Session Management | no | Drupal session; form token tied to it |
| V4 Access Control | yes | `manage group_treasury` re-checked server-side in the dismiss submit; nudge shown only to holders; the transaction link access-checked (`Url::access`) |
| V5 Input Validation | yes | The only input is the button; the fund id is a server-side build argument, the uid is `current_user`; route candidates come from config and are checked with the route provider; no free text rendered |
| V6 Cryptography | no | none |
| V13/CSRF | yes | Form API token on the POST (as `TreasuryRefreshForm`) |

### Known Threat Patterns

| Pattern | STRIDE | Standard Mitigation |
|---------|--------|---------------------|
| Forged dismissal for another user/fund | Tampering / Spoofing | uid from `current_user`; fund id from build args, never posted; form token; manage re-check |
| Member sees manager-only nudge from a shared cache entry | Information disclosure | `user` and `user.group_permissions` contexts on the card; manager-only form built only for managers |
| Stale card after dismissal | Integrity | Per-person-per-fund tag invalidated in `dismiss()` |
| Misleading notice (claims "two must agree") | Repudiation of wording | Copy never says threshold changes (D-07), kernel text assertions |
| Open redirect | Tampering | Redirect is `setRedirect('group_treasury.treasury', ...)`, a fixed route |
| Candidate route name injection | Tampering | Admin-only config (`group_treasury.approver_nudge`), route existence + access checked |

## Project Constraints (from CLAUDE.md)

Project `/CLAUDE.md` (read this session): fresh installs must come up right with `config/install` as source of truth; **no `hook_update_N()` for config, no `drush config:set` in `docker/entrypoint.sh`, no `drush deploy`/`config:import`, no committed `config/sync` YAML**; app config belongs in module config; when changing our own code and finding a nearby problem, fix it and say so (the D-11 sentence fix is exactly this); keep diffs that move money or publish a release to what the plan says (this phase moves no money); `repos/` is gitignored in the main repo (module code commits go in `repos/group_treasury`; planning docs and the e2e helper in the main worktree). Module `CLAUDE.md` (`repos/group_treasury/CLAUDE.md`): Group module is generic, Open Social specifics belong in `social_group_treasury`; use entity API for cache invalidation; never compute a nonce here; document new service and form in the module CLAUDE.md. Global rules: use `ctx7` for library docs (not needed: only core Drupal APIs read from source); plain words for visitors (memory: no SIWE, multisig or chain words in labels).

## Sources

### Primary (HIGH confidence, read this session)
- `repos/group_treasury/src/Service/TreasuryViewBuilder.php` (whole), `src/Form/TreasuryRefreshForm.php`, `src/Form/TreasuryCreateForm.php` (1-420), `src/Form/TreasuryLinkForm.php` (1-330), `src/Form/TreasuryWizardStepForm.php` (18-60), `src/Controller/GroupTreasuryController.php` (60-140, 300-360, 410-475), `group_treasury.module` (1-120, 319-444, 480-860), `group_treasury.services.yml`, `group_treasury.routing.yml`, `group_treasury.libraries.yml`, `config/schema/group_treasury.schema.yml`, `templates/group-treasury-fund.html.twig`
- `repos/group_treasury/tests/src/Kernel/GroupTreasuryKernelTestBase.php`, `TreasuryTabRenderTest.php`, `TreasuryRefreshTest.php`, `MembershipChangeNonceTest.php` (head), `TreasuryCreateFormTest.php`, `TreasuryLinkFormTest.php`, `tests/src/Unit/Guard/*.php`
- `repos/safe_smart_accounts/src/Ui/SafeUi.php`, `src/Value/SnapshotResult.php`, `src/Form/SafeAccountFormTrait.php`, `templates/safe-inline-alert.html.twig`, `tests/src/Unit/Guard/CopyRulesTest.php`, `GuardScanner.php`
- `html/core/modules/user/src/UserDataInterface.php`, `user.services.yml`; `html/modules/contrib/group/tests/src/Kernel/GroupKernelTestBase.php`; `html/modules/contrib/group/config/optional/views.view.group_members.yml`; `html/profiles/contrib/social/modules/social_features/social_group/config/optional/views.view.group_manage_members.yml`, `social_group.module:1180-1195`
- `docker/entrypoint.sh:330-345,540-552`; `html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.info.yml`
- `.planning/workstreams/v4/phases/38-.../38-CONTEXT.md`, `.planning/workstreams/v4/config.json`, `21-UI-SPEC.md` T1 (lines 199-232), `BUILD-GUIDANCE-1124.md` §1 and rules

### Secondary / Tertiary
- None. No web research was needed: every question was answered from source.

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH — no new packages; all APIs read from source.
- Architecture: HIGH — seams, signatures and cache pins read; the skeleton is a plan, not run.
- Pitfalls: HIGH for guard tests and case handling (read); MEDIUM for views-route access on a real Open Social site (not booted).

**Research date:** 2026-11-24
**Valid until:** 2026-12-24 (stable code; re-read `TreasuryViewBuilder.php`, `group_treasury.module` top and the services/schema tails first if the other lane (F24 / voted-fund refusal) has merged)

Not committed: I did not commit this file; the orchestrator commits planning docs. Tests were not run (load 12.45 at research time, over the 12 limit).
