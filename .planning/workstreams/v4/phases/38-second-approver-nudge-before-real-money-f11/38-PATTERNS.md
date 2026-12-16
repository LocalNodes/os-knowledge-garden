# Phase 38: Second-approver nudge before real money (F11) - Pattern Map

**Mapped:** 2026-11-24
**Path convention:** every path is relative to the module clone `/home/dev/orca/workspaces/fresh3-orca/p38-approver-nudge/repos/group_treasury` (its own git repo; all analogs below are tracked there). The one exception is `tests/e2e/helpers/treasury.ts`, a main-repo file (tracked; commit in the main worktree). `safe_smart_accounts/...` paths are the sibling clone `repos/safe_smart_accounts` (tracked, read-only, do not edit).
**Files analyzed:** 17 (6 new, 11 modified)
**Analogs found:** 15 / 17 (the two guard-affecting items are constraints, not analogs)

## File Classification

| New/Modified File | Role | Data Flow | Closest Analog | Match |
|---|---|---|---|---|
| `src/Service/ApproverNudge.php` (new) | service | request-response (read-only decision + one write) | `src/Service/TreasuryViewBuilder.php` (DI, cacheability) + module helpers `_group_treasury_live_owner_changes()` | role-match |
| `src/Form/TreasuryApproverNudgeForm.php` (new) | form (POST) | request-response | `src/Form/TreasuryRefreshForm.php` | exact |
| `src/Ui/FundNotices.php` (new, static helper) | utility | transform | `safe_smart_accounts/src/Ui/SafeUi.php::testNetworkBannerForChoices` | role-match |
| `config/install/group_treasury.approver_nudge.yml` (new) | config | n/a | none in this module (no config/install yet); shape in RESEARCH Pattern 6 | no analog |
| `config/schema/group_treasury.schema.yml` (mod) | config schema | n/a | same file, existing entry | exact |
| `group_treasury.services.yml` (mod) | config | n/a | same file, `group_treasury.view_builder` | exact |
| `group_treasury.module` (mod, 1 line in `hook_theme`) | hook | n/a | same file `:30-47` (`'refresh_notice' => NULL`) | exact |
| `src/Service/TreasuryViewBuilder.php` (mod) | service | request-response | itself, `lazyCard()` | exact |
| `templates/group-treasury-fund.html.twig` (mod) | template | request-response | itself, approvers block lines 90-108 | exact |
| `css/treasury-tab.css` (mod) | style | n/a | same file | exact |
| `src/Form/TreasuryCreateForm.php` (mod) | form | request-response | itself, banner line ~213 | exact |
| `src/Form/TreasuryLinkForm.php` (mod) | form | request-response | itself, banner line ~213 | exact |
| `src/Controller/GroupTreasuryController.php` (mod, 1 sentence :333) | controller | request-response | itself | exact |
| `tests/src/Kernel/ApproverNudgeTest.php` (new) | test | request-response | `tests/src/Kernel/TreasuryTabRenderTest.php` + `GroupTreasuryKernelTestBase.php` | exact |
| `tests/src/Kernel/TreasuryTabRenderTest.php` :65, `TreasuryCreateFormTest.php` :368, `TreasuryLinkFormTest.php` :197 (mod) | test | n/a | themselves (sentence pins) | exact |
| `tests/src/Kernel/TreasuryCreateFormTest.php` / `TreasuryLinkFormTest.php` (new notice cases) | test | request-response | `TreasuryTabRenderTest::testBannerFollowsIsTestnet`; `TreasuryLinkFormTest::addNetwork($id,$chain,$label,$weight,$testnet)` | role-match |
| `tests/e2e/helpers/treasury.ts` :166 (main repo, mod) | test helper | n/a | itself | exact |

## Pattern Assignments

### `src/Form/TreasuryApproverNudgeForm.php` (form, request-response)

**Analog:** `src/Form/TreasuryRefreshForm.php` (read in full this session).

**Shape to copy** (lines 28-110): `final class ... extends FormBase`; constructor-promoted services; `create(ContainerInterface $container)` returning `new self(...)`; constant `getFormId()`; fund id is a *build argument*, never posted.
```php
public function buildForm(array $form, FormStateInterface $form_state, ?int $safe_account_id = NULL) {
  $form_state->set('safe_account_id', $safe_account_id);
  $form['actions'] = ['#type' => 'actions'];
  $form['actions']['refresh'] = [
    '#type' => 'submit',
    '#value' => $this->t('Refresh balances'),
    '#button_type' => 'default',
    '#attributes' => ['class' => ['btn', 'btn-default', 'group-treasury-refresh-form__button']],
  ];
  return $form;
}
public function submitForm(array &$form, FormStateInterface $form_state) {
  $safe = $this->loadSafe($form_state->get('safe_account_id'));
  $group = $safe === NULL ? NULL : $this->viewableGroup($safe);
  if ($safe === NULL || $group === NULL) { return; }   // nothing this person may act on
  ...
  $form_state->setRedirect('group_treasury.treasury', ['group' => $group->id()], [...]);
}
```
Copy `loadSafe()` / `viewableGroup()` (file lines ~139-158). Deltas for the new form:
- ID `group_treasury_approver_nudge_form`; button `'Not now'`, `btn btn-default`, never `btn-primary` (one-primary rule).
- `viewableGroup()` must check `'manage group_treasury'` (not `'view group_treasury'`) server-side.
- Submit calls `ApproverNudge::dismiss($this->currentUser(), $safe)` (writes `user.data`, invalidates tag), then `setRedirect('group_treasury.treasury', ['group' => $group->id()])`. No flood needed.
- MUST NOT set `$form['#title']` (`tests/src/Unit/Guard/PageTitlesTest.php` asserts exactly 3 titled forms). Do not call `organizerNetworkLabel()`.

### `src/Service/ApproverNudge.php` (service, request-response)

**Analog:** `src/Service/TreasuryViewBuilder.php` for constructor/`CacheableMetadata`/`Url::access` idioms; the procedural helpers in `group_treasury.module` for pending-change logic (call, do not move).

**Idioms to copy from TreasuryViewBuilder:**
```php
// permission check, :173, cache context :161
if (!$group->hasPermission('manage group_treasury', $this->currentUser)) {
->addCacheContexts(['user.group_permissions', 'user']);
// access result merged into card cacheability (finishLink, :284-288)
$access = $url->access($this->currentUser, TRUE);
$cacheability->addCacheableDependency($access);
if (!$access->isAllowed()) { return []; }
```
**Helper contracts** (group_treasury.module, per RESEARCH, line refs there): `_group_treasury_live_owner_changes($safe, $entity_type_manager)` (:780, keyed by tx id, no RPC); `_group_treasury_after_live_changes(array $chain, array $live)` (:530, strict `in_array` -> needs lowercase owners); `_group_treasury_chain_owners()` (:494) is the normalisation to reproduce but MUST NOT be called (messenger warning). Normalise exactly as it does:
```php
array_values(array_unique(array_map(static fn ($owner): string => strtolower((string) $owner), $owners)))
```
Decision: count !== 1 -> NULL; project live changes; projected >= 2 -> `['state'=>'waiting','change_id'=>lowest-nonce add]`; else `['state'=>'add']`.
**Member page URL:** try/catch `RouteNotFoundException` via `router.route_provider`, then `Url::fromRoute($name, ['group' => $group->id()])->access($viewer, TRUE)` in try/catch `\Throwable` (RESEARCH Pattern 5 snippet). **Dismissal:** `$userData->get('group_treasury', $uid, 'approver_nudge_dismissed:' . $safe_id)` / `set(...)`; tag `group_treasury_approver_nudge:<uid>:<safe_id>` invalidated via `cache_tags.invalidator`. Treat missing config as enabled. No group kind/role/name/id in logic; no `sepolia|mainnet|localnodes` words even in comments (guards scan comments).

### `src/Service/TreasuryViewBuilder.php` (modify)

**Seam:** `lazyCard()` lines 348-385. Existing lines to keep verbatim: cacheability block (tags `group:`, `safe_account:`, `safe_snapshot:`, registry tags; contexts `['user','url.query_args:refresh']`; max-age `freshSeconds()`), then:
```php
$refresh = $this->formBuilder->getForm(TreasuryRefreshForm::class, (int) $safe->id());
$result = $this->snapshots->current($safe);
$variables = $this->cardVariables($safe, $result, $cacheability, $refresh);
```
Add: nudge form built **before** `snapshots->current()` (same comment rationale), additive cache metadata (`user.group_permissions`, `safe_transaction_list`, dismissal tag, config cacheability; never shrink, never touch max-age), and after `cardVariables()` set `$variables['approver_nudge']` only when `$variables['approvers'] !== NULL`. Add last constructor arg `private readonly ?ApproverNudge $nudge = NULL` (after `?SponsoredFundCreation $creation`, :54) and wire `- '@group_treasury.approver_nudge'` after `'@?group_treasury.sponsored_fund_creation'` in services.yml. Do not edit `cardVariables()` or `setupSection()` structure. Replace D-11 sentence at :87 and :259. Nudge render array: own markup, wrapper `group-fund-card__nudge` (plain `alert alert-info`, NOT `safe-inline-alert`, NOT `group-fund-card__record-link`), link `btn btn-link`, help text `<p class="help-block">` always rendered even when no link.

### `src/Form/TreasuryCreateForm.php` and `src/Form/TreasuryLinkForm.php` (modify)

**Analog (both, same line):** the existing banner call (Create ~:213, Link ~:213):
```php
$form['banner'] = SafeUi::testNetworkBannerForChoices(array_values($networks)) + ['#weight' => -100];
```
Add one line right after: `$form['real_money_notice'] = FundNotices::beforeRealMoney(array_values($networks)) + ['#weight' => -90];` (D-05/D-16: shown when ANY offered network is non-test, no `#states`). `TreasuryWizardStepForm` inherits via `parent::buildForm()`. Do not change constructors. D-11 replacements in Create at :224 and :231 (keep "A group fund is held" prefix; text: "A group fund is held in a shared account. The people your group chose approve each payment. ...").

### `src/Ui/FundNotices.php` (utility, transform)

**Analog:** `safe_smart_accounts/src/Ui/SafeUi.php` lines ~115-135 (`testNetworkBannerForChoices`): loop networks, merge `addCacheableDependency($network)`, `applyTo($build)`, return `[]`-build when nothing to show. Use `isTestnet()` (no chain ids or network words). Output via `SafeUi::inlineAlert('info', $title, $body)` (signature `inlineAlert(string $variant, $title, $body = NULL, array $action = [], ?string $role = NULL, bool $focus_target = FALSE)`, SafeUi.php ~:289); pass NO role (role `alert` would read as a blocking error). Wording per D-16: "If this fund will hold real money, we suggest adding a second person who can approve payments before money goes in." (split title/body at the planner's choice).

### Config: `config/install/group_treasury.approver_nudge.yml` + schema + hook_theme + twig

- **Schema analog:** `config/schema/group_treasury.schema.yml` existing entry `group.type.*.third_party.group_treasury` (`type: mapping`, label, mapping). New entry uses `type: config_object`, `enabled: boolean`, `member_page_routes: {type: sequence, sequence: {type: string}}`. Insert at the TOP of the file (other lane appends at tail). Schema typo breaks every kernel test (base calls `installConfig(['siwe_login','safe_smart_accounts','group_treasury'])`, base :184) so run one cheap class first.
- **hook_theme:** add single line `'approver_nudge' => NULL,` after `'refresh_notice' => NULL,` (module :30-47).
- **Twig:** after the `{% if approvers is not null %}...{% endif %}` block (template ~lines 90-108) add `{% if approver_nudge %}{{ approver_nudge }}{% endif %}`; document the variable in the file header.
- **CSS:** add `.group-fund-card__nudge*` spacing rules to `css/treasury-tab.css`; library `group_treasury/treasury_tab` already attached.

### D-11 sentence replacement list (all places)

Source: `TreasuryViewBuilder.php:87, :259`; `GroupTreasuryController.php:333` ("A group..." variant); `TreasuryCreateForm.php:224, :231`. Pins: `tests/src/Kernel/TreasuryTabRenderTest.php:65`, `TreasuryCreateFormTest.php:368` (and `strpos($html,'A group fund is held')` ~:381), `TreasuryLinkFormTest.php:197`, main-repo `tests/e2e/helpers/treasury.ts:166`:
```ts
await expect(page.getByText('A group fund is held in a shared account that needs several organizers to approve payments. Choose who approves, then confirm it in your wallet.')).toBeVisible();
```
New text: "A group fund is held in a shared account. The people your group chose approve each payment. Choose who approves, then confirm it in your wallet." Leave "Needs @k of @n organizers..." unchanged (D-18).

### `tests/src/Kernel/ApproverNudgeTest.php` (new, test)

**Analog:** `tests/src/Kernel/TreasuryTabRenderTest.php` extending `GroupTreasuryKernelTestBase`.
```php
$member = $this->createSiteUser('Member');
$this->createFundGroup(['members' => [[$member, FALSE]]]);   // options also: 'is_testnet' => FALSE
$this->setCurrentUser($member);
$this->queueSafeRead(); $this->queueNativeBalance('520000000000000000');
$card = $this->container->get('group_treasury.view_builder')->lazyCard((int) $this->group->id(), (int) $this->safe->id());
$this->assertSame(60, $card['#cache']['max-age']);
$this->assertContains('safe_snapshot:' . $this->safe->id(), $card['#cache']['tags']);
```
Helpers in base: `createFundGroup`, `setSnapshot(['owners'=>[...],'threshold'=>n])`, `renderCard()` (:489), `dom()/text()/squash()`, organizer role `fund_group-admin`. Default fixture owner is EIP-55 (`SEPOLIA_OWNER`, base :54): use it to test the lowercase-normalisation pitfall. Live addition pattern: `MembershipChangeNonceTest`. Cases: manager sees nudge on 1 owner; member never; 2 owners none; dismissed via the form POST hides it per user per fund; new fund nudges again; waiting state + link to `group_treasury.transaction_view`; link fallback (config `member_page_routes` = `['no.such.route','group_treasury.link']`); no banned words (wallet/network/signer/owner/Safe/chain/transaction) in nudge text; no `btn-primary`; web3-off unaffected. Regression re-runs: `TreasuryUnlinkTest`, `SafeAppLinkTest`, `TreasuryPaymentsTest`, `NetworkNameVisibilityTest`, `TreasuryStatesTest`, `TreasuryReadStateTest`, `TreasuryRefreshTest`, `SocialGroupTreasuryInstallTest`, guards in `tests/src/Unit/Guard/`. For form notice tests: flip `$this->network->set('is_testnet', FALSE)->save()` (Create) or `addNetwork(..., $testnet = FALSE)` (Link; `testTwoNetworksAreRadiosInRegistryOrder` now shows the notice, re-run).

## Shared Patterns

### Form API POST inside a lazy-built card
**Source:** `src/Form/TreasuryRefreshForm.php` + `TreasuryViewBuilder.php:372-374` (form built before snapshot read; token = CSRF; redirect-after-POST to `group_treasury.treasury`). **Apply to:** the nudge form.

### Cache metadata only grows
**Source:** `TreasuryViewBuilder.php:349-359`. **Apply to:** all card changes; existing pins are `assertContains` + max-age 60 so additive tags/contexts are safe.

### Guard-test constraints (apply to every new file outside `tests/`)
**Source:** `tests/src/Unit/Guard/*` and `safe_smart_accounts` GuardScanner. No `sepolia|mainnet|goerli|holesky|hardhat` words, no hex addresses, no `localnodes|--ln-` (even in comments/YAML/CSS); no BANNED copy words (`transaction(s)`, `gas`, `signature(s)`, `nonce`, `blockchain`, `testnet`, `etherscan`, `safe smart account`) in `t()` strings; exactly 3 forms set `#title`.

### Config policy
**Source:** `/home/dev/orca/workspaces/fresh3-orca/p38-approver-nudge/CLAUDE.md`. Defaults only in `config/install` + schema; no `hook_update_N`, no `drush config:set`, no `docker/entrypoint.sh` edits; code must default sanely when the object is absent.

## No Analog Found

| File | Role | Data Flow | Reason |
|---|---|---|---|
| `config/install/group_treasury.approver_nudge.yml` | config | n/a | Module has no `config/install` yet; use the shape in RESEARCH Pattern 6 (`enabled: true`, two route names) |
| `user.data` dismissal read/write | service logic | CRUD | No existing `user.data` use in the module; use core `UserDataInterface::get/set` (service `user.data`); `users_data` already installed in kernel base (:181) |

## Metadata

**Analog search scope:** `src/Form`, `src/Service`, `templates`, `config/schema`, `group_treasury.services.yml`, `tests/src/Kernel`, `safe_smart_accounts/src/Ui`; line refs for `group_treasury.module` helpers are taken from 38-RESEARCH.md (not re-read).
**Tracked check:** `git ls-files` confirmed in-module analogs (TreasuryRefreshForm, TreasuryViewBuilder, services.yml, schema, twig, css, kernel base and TabRender test), `safe_smart_accounts/src/Ui/SafeUi.php`, and main-repo `tests/e2e/helpers/treasury.ts`. No gitignored mirror paths used.
**Pattern extraction date:** 2026-11-24
