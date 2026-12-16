# Phase 45: Fee wallet service: site enrolment and a fund-creation route - Pattern Map

**Mapped:** 2026-11-24
**Files analyzed:** 31 new or modified
**Analogs found:** 31 / 31 (the two rehearsal drivers are role-match only)

Repo tags: **[R]** = relayer `/home/dev/orca/workspaces/fresh3-orca/p45-fee-wallet-routes/repos/gas-sponsor-relayer`; **[G]** = gas_sponsor `.../repos/gas_sponsor`; **[F]** = fresh3 worktree `/home/dev/orca/workspaces/fresh3-orca/p45-fee-wallet-routes`. Every analog path below was checked tracked (`git ls-files`) in its own repo; no `.gsd` mirror paths. Line numbers were read this session on the lane branches; the relayer lines move as soon as plan 1 edits `db.js`, so re-grep before each task.

## File Classification

| New/Modified File | Repo | Role | Data Flow | Closest Analog | Match |
|---|---|---|---|---|---|
| `src/db.js` (PK rebuild, `creation_attempts.chain_id`, `site_binding`, signatures) | R | model/migration | CRUD | same file, `PRAGMA table_info` blocks at `:~196-214` | exact |
| `src/creations.js` (self-binding policy, `boundSite`, `quotaVerdict` + chain) | R | service | request-response | same file | exact |
| `src/server.js` (`POST /site`, `GET /site`, `?chainId=`) | R | route | request-response | `creationStatus` `:217-223`, `sendSafeCreate` `:205-215`, `ROUTES` `:28-44` | exact |
| `src/sends/safeCreate.js` (stored-slot-first, balance pre-check, testnet gate) | R | service | request-response | same file `:178-260` | exact |
| `src/queue.js` `broadcastOutcome` (-32003 rule) | R | utility | event-driven | same function `:93-99` | exact |
| `src/allowlist.js` (testnet gate near `:141`) | R | config/guard | transform | same file | exact |
| `config/fund-creation.json` | R | config | - | same file | exact |
| `test/fixtures/site-enrolment-contract.json` (new) | R+G | test fixture | request-response | `test/fixtures/fund-creation-contract.json` | exact |
| `test/unit/db-migration.test.js` (new) | R | test | CRUD | `test/unit/creation-policy.test.js` (openDb usage) | role |
| `test/unit/site-binding.test.js` (new) | R | test | request-response | `test/unit/auth.test.js` + `safe-create.test.js` stub/post helpers | role |
| `test/unit/safe-create.test.js`, `creation-policy.test.js` (edits) | R | test | request-response | themselves | exact |
| `test/unit/auth.test.js`, `web3-disabled.test.js` (route lists) | R | test | request-response | themselves | exact |
| `test/unit/queue.test.js` (-32003) | R | test | event-driven | `test/helpers/node.js:23` `refusal()` | exact |
| `test/helpers/fork.js`, `test/fork/safe-create.fork.test.js` | R | test | request-response | themselves | exact |
| `scripts/mutate.mjs`, `test/MUTATIONS.md`, `README.md` | R | config/doc | batch | M153 record `:404`, M3/M4 `:27-30` | exact |
| `src/SiteEnrolmentInterface.php`, `src/Value/SiteEnrolment.php` (new) | G | interface/value | request-response | `src/GasSponsorInterface.php`, `src/Value/FundCreation.php` | role |
| `src/SelfHostedRelayer.php` (implements both) | G | service | request-response | `fundCreation()` `:430-460` + `failure()` `:566-600` | exact |
| `gas_sponsor.services.yml` (new alias) | G | config | - | `gas_sponsor.sponsor` alias | exact |
| `tests/modules/gas_sponsor_fixture/src/FixtureSiteEnrolment.php` + services | G | fixture | request-response | `FixtureSponsor.php`, `gas_sponsor_fixture.services.yml` | exact |
| `tests/src/Unit/SelfHostedRelayerSiteEnrolmentTest.php`, `FixtureSiteEnrolmentTest.php` (new) | G | test | request-response | `SelfHostedRelayerFundCreationTest.php` | exact |
| `src/Sponsor/SiteEnrolment.php` (new) | F | service | request-response + State | `localnodes_web3/src/Sponsor/FeeStatusRefresh.php` | exact |
| `src/Drush/Commands/Web3EnrolCommands.php` (new) | F | controller (CLI) | request-response | `src/Drush/Commands/Web3CheckCommands.php` | exact |
| `localnodes_web3.module` cron | F | hook | event-driven | `localnodes_web3_cron()` `:340-342` | exact |
| `tests/src/Unit/SiteEnrolmentTest.php` (new), Kernel cron test | F | test | request-response | `Web3ReadinessCheckTest.php`, `FeeStatusOnCronTest.php` | exact |
| `docker/entrypoint.sh` (`web3_enrol`) | F | infra script | batch | `web3_ready_check` `:284-300`, check block `:451-457` | role |
| `scripts/ops/tests/install-resume.test.sh` (enrol arm) | F | test | batch | `localnodes-web3:check)` arm `:187-191` | exact |
| `tests/e2e/fork/compose.yaml` (`LN_FORK_IMAGE`) | F | config | - | same file `:15,:28` | exact |
| `45-run-test.sh` (new runner) | F | script | batch | p41 `41-run-test.sh` | exact |
| rehearsal driver + evidence sweep (new) | F | script | batch | `tests/e2e/seed-e2e.php`, `scripts/ddev-relayer.sh` | role |
| owner list (new doc) | F | doc | - | none (see No Analog) | none |

## Pattern Assignments

### R `src/db.js` (migration, CRUD)

**Analog:** same file. The relayer's own migration style: `CREATE TABLE IF NOT EXISTS`, then `PRAGMA table_info` guards, then `ALTER`. All inside `openDb`, no hook.

Migration style to copy (`db.js:~196-214`):
```js
const pendingColumns = new Set(db.prepare('PRAGMA table_info(pending)').all().map((c) => c.name));
if (!pendingColumns.has('first_block')) {
  db.exec('ALTER TABLE pending ADD COLUMN first_block TEXT');
  db.exec('UPDATE pending SET first_block = sent_block WHERE attempts = 0');
}
for (const c of ['consumed_by', ...]) { if (!pendingColumns.has(c)) db.exec(`ALTER TABLE pending ADD COLUMN ${c} TEXT`); }
```
For the PK change use the RESEARCH Pattern 1 rebuild (PK read from `PRAGMA table_info(creations)` `pk` column; one transaction; rollback on error). Fresh-file schema edits: `creations` PK line `db.js:168` becomes `PRIMARY KEY (site_uuid, group_uuid, chain_id)`; `creation_attempts` (`:172-179`) gains `chain_id INTEGER NOT NULL`; index `:180` gains `chain_id`. The comment at `:144` ("one slot per (site, Group), for ever") is updated.

Prepared statements to change (all take chain): `getCreation` `:269`, `updateCreation` (WHERE clause), `siteAttempts`/`actorAttempts` (Pitfall 3: mutants M157/M158 pin the `WHERE site_uuid = ? AND state = 'counted' AND at > ? ORDER BY at, id` text, so re-check the `find` strings), API methods `:615-649`.

Transaction helper to reuse for first-claim-wins (`db.js:402-411`):
```js
atomically(fn) {
  db.exec('BEGIN IMMEDIATE');
  try { const out = fn(); db.exec('COMMIT'); return out; }
  catch (e) { db.exec('ROLLBACK'); throw e; }
```
New table + API (proposal, from RESEARCH Code Examples): `site_binding(id INTEGER PRIMARY KEY CHECK (id = 1), site_uuid, bound_at)`, `INSERT OR IGNORE` then read, inside `atomically`. No `UPDATE`/`DELETE` statement for it anywhere (test greps the source).

API methods follow the camelCase `toCreation` mapper style at `:612-649` (frozen rows, positional `?`).

---

### R `src/creations.js` (policy, quota, service)

**Analog:** same file.

Policy parser to edit (`creations.js:~27-45`): exact-key check, remove the self-binding refusal line:
```js
const POLICY_KEYS = ['enabled', 'groups', 'limits', 'siteUuid'];
if (value.enabled && value.siteUuid === '') return { ok: false, error: 'an enabled policy names its siteUuid' };   // DELETE (M153 retired, D-07)
```
Keep `Object.freeze` output shape and the "any problem gives DISABLED_POLICY + one log line" load path (`loadCreationPolicy`, `:48-62`).

Quota function to extend with a chain argument (`creations.js:66-78`):
```js
export function quotaVerdict(db, policy, siteUuid, actorUuid, nowS) {
  const since = nowS - DAY_S;
  const checks = [
    ['actor', policy.limits.perActorPerDay, db.countedCreationAttempts(siteUuid, since, actorUuid)],
    ['site', policy.limits.perSitePerDay, db.countedCreationAttempts(siteUuid, since)],
  ];
```
New: `quotaVerdict(db, policy, siteUuid, chainId, actorUuid, nowS)`; add exported `boundSite(policy, db)` (operator `policy.siteUuid` if non-empty, else DB binding, else null) beside it.

`slotState`, `creationView`, `recoverCreations` (`:84-129`) already use `slot.chainId` / `findLatestByDedupeKey(slot.chainId, ...)`; only the `db.updateCreation`/`getCreation` signature touch needed. Slot view body stays `{groupUuid, intentUuid, status, hash, predictedAddress, chainId}` (contract).

---

### R `src/server.js` (route, request-response)

**Analog:** `creationStatus` + `sendSafeCreate` + route table, same file.

Route table and equality guard (`server.js:28-44`, `:329-346`): add `'GET /site'` and `'POST /site'` to `ROUTES` AND to `handlers`; the throw at `:346` fails startup if they differ:
```js
if (Object.keys(handlers).sort().join('|') !== [...ROUTES].sort().join('|')) throw new Error('ROUTES and the handler table differ');
```
Auth gate is generic (`:359`): `if (!requireToken(req, config.token)) return send(res, 401, { error: 'unauthorized' });` applies to every route except `GET /healthz`; a new route outside `/send/` needs no auth code, only the 401 test entries.

Handler style to copy (`server.js:205-223`):
```js
async function sendSafeCreate(req, res) {
  if (!config.configured) return send(res, 503, { error: 'unavailable', reason: 'not_configured' });
  const body = await readJson(req);
  if (body.error) return send(res, body.error, { error: body.error === 413 ? 'body_too_large' : 'bad_request' });
  const parsed = parseSafeCreateBody(body.value);
  if (!parsed.ok) return send(res, 400, { error: 'bad_request', reason: parsed.reason });
  ...
async function creationStatus(res, groupUuid) {
  const site = policy?.siteUuid;                       // CHANGE: boundSite(policy, db)
  const slot = site && UUID.test(site) ? db.getCreation(site, groupUuid) : null;   // CHANGE: + chainId
  if (!slot) return send(res, 404, { error: 'not_found', reason: 'creation_not_found' });
  return send(res, 200, creationView(db, slot));
}
```
`?chainId=` is read from `url.pathname`-adjacent `url` (router at `:350-360`; `CREATION_PATH` `:53` matches on `url.pathname`, so the query is already ignored safely). Integer-only parse; bad value is 400, never reaches SQL (prepared). Body validation for `POST /site`: copy the exact-key helper style (`sameKeys`, `UUID` from `creations.js`), lower-case UUID only.

---

### R `src/sends/safeCreate.js` (service, request-response; money path)

**Analog:** same file. Order today (`:178-260`) and the three edits:

1. Policy step (`:182-184`) uses the bound site and an empty-list-means-all rule:
```js
if (!policy?.enabled) return forbidden('creation_disabled');
if (v.siteUuid !== policy.siteUuid) return forbidden('site_mismatch');          // -> boundSite(policy, db); null/'' => site_mismatch
if (!policy.groups.includes(v.groupUuid)) return forbidden('group_not_enrolled'); // -> only when policy.groups.length > 0
```
2. D-16: insert the stored-slot read right after these three lines, BEFORE the network gate `:188-190` (today the slot lookup is at `:216`, after `predictAddress` at `:204`):
```js
const digest = intentDigest(v);  // pure, move up
const stored = db.getCreation(v.siteUuid, v.groupUuid, v.chainId);
if (stored && stored.digest !== digest) return conflict('slot_taken');
if (stored && slotState(db, stored).status !== 'not_sent') return answer(stored, slotState(db, stored), 202, true);
```
Keep the in-transaction recheck (`:216-222`) for the race. The existing helper `answer(slot, state, 202, true)` (`:166-171`) and `conflict()` (`:159`) are reused as is.
3. Testnet gate at `:189`: `if (entry?.fundCreation !== true || entry.testnet !== true || ...) return forbidden('network_not_supported');` (also `allowlist.js:~141`).
4. D-15 balance pre-check after fees and `gasLimit`, before `cap.reserve` (`:269`); estimate catch (`:253-258`) maps insufficient funds. Error mapping already present (`:162`, `:294-295`):
```js
const INSUFFICIENT_FUNDS = /insufficient funds/i;
const reason = INSUFFICIENT_FUNDS.test(`${e?.shortMessage ?? ''} ${e?.details ?? ''} ${e?.message ?? ''}`) ? 'payer_empty' : 'send failed';
```
and the give-back idiom to reuse for the new exits (`:243-247`):
```js
const giveBack = () => db.atomically(() => {
  db.updateCreation({ ...slot, status: 'not_sent', hash: null }, Math.floor(now() / 1000));
  db.returnCreationAttempt(slot.attemptId);
});
```
The new 502 body must be exactly `{ error: 'send_failed', reason: 'payer_empty', broadcast: false }` (what `R.notSentEmptyPayer` in the contract fixture holds). Do not change `409 simulation_failed` for a genuine revert.

---

### R `src/queue.js` `broadcastOutcome` (utility, event-driven; every send kind)

**Analog:** same function (`queue.js:56-99`). Insert before `const answer = ...`, leaving M3/M4 `find` strings intact (Pitfall 3):
```js
const REFUSAL_CODE = -32000;   // :76, unchanged
...
const answer = list.find((x) => x?.name === 'RpcRequestError' && x.code === REFUSAL_CODE);
if (answer && REFUSALS.some((r) => r.test(String(answer.details ?? '').trim()))) return 'refused';
return 'uncertain';
```
New rule (RESEARCH Code Examples, probe-verified): `RpcRequestError` code `-32003` + `/^insufficient funds for gas \* price \+ value/i` returns `'refused'`; -32003 with other text stays `'uncertain'`. Own mutation ids and the full suite plus fork tests; diff is the rule and its tests only (CLAUDE.md: money diffs stay to the plan).

---

### R `config/fund-creation.json` (config)

Today: `{"enabled": false, "siteUuid": "", "groups": [], "limits": {"perActorPerDay": 1, "perSitePerDay": 3}}`. Change only `enabled` to `true`. Test to update: `creation-policy.test.js:~22-26` ("the shipped file is valid and off", `assert.equal(p.policy.enabled, false)`); also the bad-policy list (`{ ...GOOD, siteUuid: '' }` and `{ enabled: true, siteUuid: SITE, groups: [] }`) at `:~32-36`: the first is now valid.

Add the guard test (new, in `creation-policy.test.js`) in the file's style:
```js
const networks = loadNetworks();   // :17
// every entry with fundCreation: true must have testnet: true
```

---

### R `test/fixtures/site-enrolment-contract.json` (new, both repos)

**Analog:** `test/fixtures/fund-creation-contract.json` (keys used by tests: `request`, `statusResponses.none`, `rules.slot`, `rules.codes`). Leave that file byte-identical (blob `b98a3089...`; re-hash with `git hash-object` in all repos at the end, D-10). Copy its shape for the enrolment answers (201/200/409/400/403/503/404-old-image) and state the per-network rule and "supersedes `rules.slot`" in the new file (D-18). G copy lives at `tests/fixtures/site-enrolment-contract.json`; each repo's test pins the same sha256 constant.

---

### R unit tests (`site-binding.test.js`, `db-migration.test.js`, edits)

**Analog:** `test/unit/auth.test.js` for the route list and stub bootstrap:
```js
import { execBody, privateKeyOf, RELAYER_ACCOUNT, SAFE, startStub, TOKEN } from '../helpers/stub.js';
const ROUTES = [ ['GET', '/status'], ..., ['GET', '/creations/00000000-0000-4000-8000-000000000000'], ... ];   // :8-24
```
Add `['GET', '/site']` and `['POST', '/site']`. Same for the sorted list in `web3-disabled.test.js:~105-112`.

**Analog for slot/empty-payer tests:** `safe-create.test.js:518-545` (table-driven "exit after the claim gives the slot and attempt back"):
```js
['an empty payer (insufficient funds)', { sendError: refusal('insufficient funds for gas * price + value') }, R.notSentEmptyPayer.status, R.notSentEmptyPayer.body],
...
const s = await stub({ chainsOpts: opts });
const res = await post(s, REQ);
assert.equal(attempts(s), 0);
assert.deepEqual((await view(s)).json, S.notSent.body);
assert.equal(s.db.listPending().length, 0);
assert.equal(s.db.openSpend().length, 0, 'no reservation left held');
```
Add rows: `{ balance: 0n }`, `{ estimateError: <insufficient funds> }`, `{ sendError: refusal('Insufficient funds for gas * price + value', -32003) }`. Stub already has `balance: 5n * 10n ** 18n` default (`test/helpers/stub.js:46`, `getBalance` `:50`). `refusal(message, code)` helper: `test/helpers/node.js:~23`. Old-schema migration test: create a file with the OLD schema text (commit `601e78e` `db.js`), insert slot + attempt, reopen with `openDb`, assert PK is 3 columns, rows survive, second open idempotent.

Call-site updates are mechanical (~22 in `safe-create.test.js`, ~8 in `creation-policy.test.js`): `db.getCreation(REQ.siteUuid, REQ.groupUuid)` gains `REQ.chainId`; `db.countedCreationAttempts(REQ.siteUuid, 0)` gains the chain.

---

### R `scripts/mutate.mjs` + `test/MUTATIONS.md`

**Analog:** the M153 and M3/M4 records (`mutate.mjs:27-30`, `:404`):
```js
{ id: 'M3', item: 'HIGH 1', file: 'src/queue.js', rule: 'an unrecognised broadcast error counts as a refusal', ...
{ id: "M153", item: "fund-create", file: "src/creations.js", rule: "policy: an enabled policy may omit its site", ...
```
Retire M153 with a reason; new ids from M168 (list in RESEARCH Pitfall 3). Each `find` must occur exactly once. Run `node scripts/mutate.mjs --list`, then `--only`, then `--markdown` to regenerate `test/MUTATIONS.md`. Affected: M124-M163, M3/M4.

---

### R `test/helpers/fork.js` and `test/fork/safe-create.fork.test.js`

**Analog:** same files. One-line relaxation at `fork.js:~72`:
```js
if (!meta?.forkedNetwork) throw new Error('anvil is not forking');
// -> if (!meta?.forkedNetwork && process.env.FORK_ALLOW_LOCAL !== '1') throw ...
```
Add the empty-payer fork case in the style of the existing four tests (`startRelayer`, `forkClients`, `settleSends`, `account`): `anvil_setBalance` 0, POST gives 502 `payer_empty`, db clean, restore, resend 202 then `untilFinalized`. Import header `safe-create.fork.test.js:1-14` is the template.

---

### G `src/SiteEnrolmentInterface.php` and `src/SelfHostedRelayer.php` (service, request-response)

**Analog:** `SelfHostedRelayer::fundCreation()` (`:430-460`) for a read whose own 404 reason is meaningful, and `failure()` (`:566-600`) for status mapping.
```php
final class SelfHostedRelayer implements GasSponsorInterface {   // :38 -> implements GasSponsorInterface, SiteEnrolmentInterface
```
Pattern for a route-specific soft 404 (`:437-452`):
```php
try { $body = $this->request('GET', '/creations/' . $group_uuid, NULL, [200], $code); }
catch (SponsorRefusedException $e) {
  $received = $code;
  if ($received === 404 && $e->getReason() === 'creation_not_found') { return NULL; }
  throw $e;
}
```
Copy for `siteBinding()`/`enrolSite()`: the request signature is `private function request(string $method, string $path, ?array $json, array $expected, ?int &$code = NULL): array` (`:482`); it throws `SponsorNotConfiguredException` when URL or token is empty. Expected codes for enrol are `[200, 201]`. `failure()` maps 403/400/404/413 to `SponsorRefusedException(reason)`, 409 to `SponsorConflictException`, 503 to `SponsorNotConfiguredException`, 401 to `SponsorUnavailableException('unauthorized')`; only paths under `/send/` can become `SponsorOutcomeUnknownException` (`$send = str_starts_with($path, '/send/')`), so a `/site` path is safe by construction (TM-284). Value class: copy `FundCreation::fromResponse` style (throws `\UnexpectedValueException` with a fixed field-name message; caller logs with `@message` and rethrows `unreadable()`, `:411-417`).

`GasSponsorInterface` is NOT edited (D-09).

**GuardTest warning** (`tests/src/Unit/GuardTest.php:43-47,64-69,74`): non-test files in gas_sponsor may not contain chain ids, 40-hex addresses, hosts, `sepolia|hardhat|mainnet|goerli|holesky`, or `local nodes` (case-insensitive, including comments), and member-visible `t()` strings may not contain `gas`, `transaction(s)`, `safe`, etc. `tests/` is skipped.

### G `gas_sponsor.services.yml`

**Analog:** the existing alias (`gas_sponsor.services.yml`, `gas_sponsor.sponsor` block):
```yaml
  gas_sponsor.sponsor:
    alias: gas_sponsor.relayer
    public: true
```
Add `gas_sponsor.site_enrolment: alias: gas_sponsor.relayer, public: true`, with a comment in the same plain voice (no network or product names).

### G fixture module (`FixtureSiteEnrolment.php`, services)

**Analog:** `tests/modules/gas_sponsor_fixture/gas_sponsor_fixture.services.yml` and `FixtureSponsor.php` (scenario constants, State key, `CALLS_KEY`):
```yaml
  gas_sponsor_fixture.sponsor:
    class: Drupal\gas_sponsor_fixture\FixtureSponsor
    decorates: gas_sponsor.sponsor
    arguments: ['@state']
```
Add `gas_sponsor_fixture.site_enrolment` decorating `gas_sponsor.site_enrolment` with `['@state']`. Scenario names (RESEARCH Q5): `bound`, `already_bound`, `site_mismatch`, `old_image`, `disabled`, `unreachable`, `unauthorized`. Imports to copy: `FixtureSponsor.php:5-17` (State, the Sponsor*Exception classes).

### G `tests/src/Unit/SelfHostedRelayerSiteEnrolmentTest.php` (test)

**Analog:** `SelfHostedRelayerFundCreationTest.php` (67 tests, MockHandler + `Middleware::history` + `SENTINEL` token constant, `AbstractLogger` collector, `@group gas_sponsor`, `final class ... extends TestCase`). Imports at `:5-25`; constants `URL = 'http://relayer.invalid:8080'` and `SENTINEL = 'SENTINEL-TOKEN-...'` at `:34-39`. Tests: each contract status to one value or exception; 500 on `/site` gives `SponsorUnavailableException`, never `SponsorOutcomeUnknownException`; old-image 404 without reason gives `SponsorRefusedException` reason `not_found`; token never in a log line.

---

### F `localnodes_web3/src/Sponsor/SiteEnrolment.php` (service)

**Analog:** `src/Sponsor/FeeStatusRefresh.php` (closure-injected sponsor, `fromContainer`, never throws, fixed outcome, nothing from the exception kept):
```php
public function __construct(private readonly \Closure $sponsor, private readonly ?StatusMemory $memory) {}
public static function fromContainer(ContainerInterface $container): self {
  return new self(
    static fn (): ?object => $container->has('gas_sponsor.sponsor') ? $container->get('gas_sponsor.sponsor') : NULL, ...
public function run(): bool {
  ...
  try { $sponsor = ($this->sponsor)(); if (!$sponsor instanceof GasSponsorInterface) { return FALSE; } $status = $sponsor->status(); }
  catch (\Throwable) {
    // ... The message isn't kept, so nothing it might hold is logged.
    return FALSE;
  }
```
Adapt: closure returns `SiteEnrolmentInterface` from `gas_sponsor.site_enrolment`; add `StateInterface` + time closure + site-UUID closure (`strtolower((string) \Drupal::config('system.site')->get('uuid'))`); `run(bool $force = FALSE): string` returns a code from a closed list. Do NOT add a code to `Web3ReadinessCheck` (D-19). Docblocks must not contain literal chain ids, addresses, hosts or network names (`scripts/ci/check-web3-gates.sh` scans `html/modules/custom`).

### F `Drush/Commands/Web3EnrolCommands.php` (CLI controller)

**Analog:** `Web3CheckCommands.php` in full:
```php
final class Web3CheckCommands extends DrushCommands {
  #[CLI\Command(name: 'localnodes-web3:check')]
  #[CLI\Usage(name: 'localnodes-web3:check', description: 'Prints the relayer address, or exits 1 with a fixed reason')]
  public function check(): int {
    ...
    if ($result['code'] !== Web3ReadinessCheck::OK) {
      $this->stderr()->writeln('Web3 check failed: ' . $result['code']);
      return self::EXIT_FAILURE;
    }
    $this->output()->writeln((string) $result['address']);
    return self::EXIT_SUCCESS;
```
Imports: `use Drush\Attributes as CLI; use Drush\Commands\DrushCommands;`. No `drush.services.yml` needed (attribute discovery). Differences: name `localnodes-web3:enrol`; print only the fixed sentences from RESEARCH Q6; return `EXIT_SUCCESS` on every soft outcome (D-11); a service closure `static fn () => \Drupal::service('gas_sponsor.site_enrolment')` mirrors `static fn () => \Drupal::service('gas_sponsor.sponsor')`.

### F `localnodes_web3.module` cron

**Analog:** the existing hook (`:340-342`):
```php
function localnodes_web3_cron(): void {
  FeeStatusRefresh::fromContainer(\Drupal::getContainer())->run();
}
```
Add one line after it: `SiteEnrolment::fromContainer(\Drupal::getContainer())->run();`, wrapped so it never throws; update the docblock and the `use` list. The cron job config (`config/optional/ultimate_cron.job.localnodes_web3_cron.yml`, `'* * * * *'`) is unchanged; back-off lives in State.

### F tests: `SiteEnrolmentTest.php` (Unit), Kernel cron test

**Analog Unit:** `tests/src/Unit/Web3ReadinessCheckTest.php`: `extends UnitTestCase`, `@group localnodes_web3`, sponsor is `FixtureSponsor` driven by scenario (here `FixtureSiteEnrolment`), `assertSame(['code' => ...], ...)` on closed codes (`:36-50`). Add an output sweep with a sentinel token over all paths (TM-286).
**Analog Kernel:** `tests/src/Kernel/FeeStatusOnCronTest.php` (`extends SafeKernelTestBase`; loads the `.module` file and calls the cron hook directly, because the module cannot be enabled in Kernel tests). Kernel tests do not run on host PHP: use the p45 runner below.

---

### F `docker/entrypoint.sh` (infra, batch)

**Analog:** `web3_ready_check` `:284-300` and the sign-up-only check block `:446-457`. The entrypoint runs under `set -e` with an EXIT trap reading `FAIL_REASON`, so the helper must be `||`-guarded:
```bash
  if [ "${WEB3_ENABLED:-false}" = "true" ] && [ "${ORGANIZER_DONE:-false}" = "true" ] && [ "${SIGNUP_RUN:-false}" = "true" ]; then
    FAIL_REASON=web3_check_failed
    web3_ready_check
    FAIL_REASON=install_failed
  fi
  $DRUSH state:set "$INSTALL_MARKER" ...
```
Add (RESEARCH Q6, D-23), defined next to `web3_ready_check`:
```bash
web3_enrol() {
  [ "${WEB3_ENABLED:-false}" = "true" ] || return 0
  $DRUSH localnodes-web3:enrol || echo "Warning: the fee service enrolment step did not finish; cron will retry."
}
```
Call sites: (a) in `run_post_install()` (`:303`) after the check block `:456`, before the `state:set "$INSTALL_MARKER"` line, OUTSIDE the `SIGNUP_RUN` gate; (b) in the redeploy branch after the `en localnodes_web3` at `:552-555`, skipped when `REDEPLOY_W3_EN_FAILED=true` (`:262`, `:554`), before the demo-module step. No `drush config:set` (CLAUDE.md).

### F `scripts/ops/tests/install-resume.test.sh`

**Analog:** the `localnodes-web3:check)` arm (`:187-191`) of the drush stub `case`; the stub exits 0 for unknown commands (`esac; exit 0`, `:217-218`), so add an explicit arm:
```bash
  localnodes-web3:check)
    if [ -f "$SITE/w3_ok" ]; then echo "${W3_OUT:-0x00...A1}"; exit 0; fi
    echo "Web3 check failed: sponsor_not_set_up" >&2; exit 1 ;;
```
New arm `localnodes-web3:enrol)` honouring `FAIL_ENROL` (fixed stderr line, exit 1). Assertion helpers: `check NAME EXPECTED ACTUAL` (`:59`), call counters like `w3_checks() { n="$(calls "$1" "localnodes-web3:check")"; echo "${n:-0}"; }` (`:762`), ordering via `before "$t" "<a>" "<b>"` (`:771`). The `order()` grep (`:355`) lists fixed verbs, so the new line does not disturb existing sequences. Cases: enrol once on fresh, resume, redeploy with web3 on; zero with web3 off; `FAIL_ENROL=1` leaves exit code, ready callback and marker unchanged. Baseline 241 passed.

### F `tests/e2e/fork/compose.yaml`

**Analog:** same file, image lines `:15` and `:28` (`image: ghcr.io/foundry-rs/foundry:v1.8.6@sha256:4a16a86f...`). Change to `image: ${LN_FORK_IMAGE:-ghcr.io/foundry-rs/foundry:v1.8.6@sha256:4a16a86f41d30418fbdca47ce2868121bbb0aeaa0a34bde2dd1e2911c4be2464}` on both services (D-22). Not phase 42's file.

### F `45-run-test.sh` (runner)

**Analog:** `/home/dev/orca/workspaces/fresh3-orca/p41-community-safe/.planning/workstreams/v4/phases/41-community-safe-at-set-up-on-a-practice-network-f32/41-run-test.sh` (read-only; copy, do not edit). Excerpt to copy and adapt:
```bash
case " $* " in *" html/modules/custom/"*) ;; *) echo "...give a module path under html/modules/custom/" >&2; exit 2 ;; esac
exec 9>/tmp/ln-p41-phpunit.lock
flock -w 3000 9 || { echo "LANE_LOCK_TIMEOUT: ..."; exit 75; }
deadline=$(( $(date +%s) + 900 ))
... load=$(cut -d' ' -f1 /proc/loadavg); awk -v l="$load" 'BEGIN { exit !(l <= 10) }' ...
DDEV_NETWORK=ddev-ln-p41-community-safe_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-p41-community-safe-built \
  timeout -k 10s 1700 scripts/run-phpunit.sh "$@" 2>&1 | tee "$out"
grep -q "No tests executed" "$out" && exit 1
```
Change: lock `/tmp/ln-p45-phpunit.lock`, network `ddev-ln-p45-fee-wallet-routes_default`, image `...-ln-p45-fee-wallet-routes-built`, load limit and a MemAvailable >= 6 GB check from `/proc/meminfo` (RESEARCH Q9; the p41 file has no memory check). Note the p41 limit is load <= 10, RESEARCH proposed <= 12: planner picks one and states it.

### F rehearsal driver and evidence sweep (role-match)

**Analogs:** `tests/e2e/seed-e2e.php` (organizer/approver/member with anvil dev accounts, flexible group, run through `drush php:script`) and `scripts/ddev-relayer.sh` (headers: signs only with anvil dev account 9, never prints a key or token; `set -euo pipefail`, `ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"`). The driver calls `group_treasury.sponsored_fund_creation` `start()` (group_treasury 1.0.x `SponsoredFundCreation.php`). Evidence sweep: read the token with `ddev exec printenv SPONSOR_RELAYER_TOKEN` into a shell variable and `grep -F` evidence files; never echo it; report counts only (TM-289). Never `git add -A` (`.ddev/config.local.yaml` is not gitignored here).

---

## Shared Patterns

### Fixed-sentence output, nothing secret
**Source:** `Web3CheckCommands.php` (stdout: public address only; stderr: `Web3 check failed: <code>`), `FeeStatusRefresh::run()` catch block (`catch (\Throwable) { ... message isn't kept }`).
**Apply to:** `SiteEnrolment`, `Web3EnrolCommands`, every log line (TM-286). No token, key, URL or other site's UUID.

### Soft failure, never gates install or ready
**Source:** `FeeStatusRefresh::run()` returns FALSE on any throwable; entrypoint `||` guard.
**Apply to:** enrol service, drush command (exit 0 for soft outcomes), `web3_enrol`, cron call.

### Refusal reasons as plain machine words, JSON `{error, reason}`
**Source:** `safeCreate.js:159` `conflict(reason)`, `forbidden(reason)`, `badRequest(reason)`; contract `statusResponses`.
**Apply to:** `POST /site` (`site_mismatch` 409, `invalid_body` 400, `creation_disabled` 403). Keep `creation_disabled` / `group_not_enrolled` / `site_mismatch` as 403 before any claim on `/send/safe-create` (D-12).

### Frozen exact-key validation
**Source:** `creations.js:23` `sameKeys` + `UUID` regex; `Object.freeze` results.
**Apply to:** enrol body, `?chainId=` parse, policy.

### Single synchronous transaction for claims
**Source:** `db.atomically` (`db.js:402-411`), used at `safeCreate.js:215-240`.
**Apply to:** first-claim-wins binding, table rebuild migration.

### Mutation record for every money or authority rule
**Source:** `scripts/mutate.mjs` records; `test/MUTATIONS.md` regenerated by `--markdown`.
**Apply to:** each new relayer rule (binding, no-rebind, chain in key/quota/attempts query, testnet gate, balance pre-check, -32003, stored-slot-first, `chain_id_required`).

### Contract fixtures byte-identical across repos
**Source:** `fund-creation-contract.json` blob `b98a308977a3339ff13baf356e5e100c42a4a68e` (R `test/fixtures/`, G `tests/fixtures/`, group_treasury, safe_smart_accounts).
**Apply to:** leave unchanged; new enrolment fixture in R and G only, pinned by sha256 in each test.

### Route-table tests
**Source:** `auth.test.js:8-24` list, `web3-disabled.test.js:~105-112` sorted list, `server.js:346` equality throw, README HTTP table and "Sponsored fund creation" section (`:~434-470`; "No route enrolls a Group" at `:463` and the "shipped file is off" lines `:463-467` are rewritten with the reason).

## No Analog Found

| File | Role | Data Flow | Reason |
|---|---|---|---|
| Owner list (live-run result doc) | doc | - | No prior owner-list document in this phase set. Planner follows D-14's expected list; use RESEARCH Q8 as the content source. Must name no key, token or faucet account. |
| Relayer "old image" 404 rehearsal stub | test helper | request-response | No existing stub for an older relayer image; use a tiny `node:http` server answering plain 404, or `node:24-slim` running older relayer source (RESEARCH Q7, Open Question 4). |
| `localnodes_web3` cron back-off State keys | state | event-driven | `FeeStatusRefresh` keeps no State of its own; use the Drupal `StateInterface` as `SiteEnrolment` constructor argument (key names are proposals in RESEARCH Q6). |

## Metadata

**Analog search scope:** `repos/gas-sponsor-relayer/{src,test,config,scripts}`, `repos/gas_sponsor/{src,tests}`, `html/modules/custom/localnodes_platform/modules/localnodes_web3`, `docker/entrypoint.sh`, `scripts/ops/tests`, `scripts/ddev-relayer.sh`, `tests/e2e/fork`, the p41 lane runner.
**Files scanned:** about 40 (targeted reads and greps; large files read by section).
**Pattern extraction date:** 2026-11-24
