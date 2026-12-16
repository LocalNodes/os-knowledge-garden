# Phase 23: Self-Serve Onboarding - Pattern Map

**Mapped:** 2026-11-06
**Files analyzed:** 34 (new or modified, from 23-RESEARCH.md "Recommended file layout" and CONTEXT.md)
**Analogs found:** 30 / 34

Where things live:
- `../localnodes-onboarding/...` = sign-up app at GitHub main be22ff3 (read from a read-only clone).
- `[product c76934f] ...` = `LocalNodes/os-knowledge-garden` main. Workflow, entrypoint and `scripts/ops/tests/*` must be edited on the merged product tree, not the older local copies (RESEARCH "three code trees").
- Plain paths = this fresh3 checkout (all checked tracked with `git ls-files`).

## File Classification

| New/Modified File | Role | Data Flow | Closest Analog | Match |
|---|---|---|---|---|
| `../localnodes-onboarding/shared/launch.ts` (mod: `gateDecision(path, open, invited=false)`, drop `/api/provision-callback` from `GATED_API`) | utility (pure gate) | request-response | itself, lines 11-19, 36-43 | exact |
| `../localnodes-onboarding/server/middleware/launch-gate.ts` (mod: read `ln_invite` cookie on gated paths only, set `event.context.invited`) | middleware | request-response | itself | exact |
| `../localnodes-onboarding/app/middleware/launch-gate.global.ts` (mod) + `server/plugins/invited-state.ts` (new) | middleware / plugin | request-response | `app/middleware/launch-gate.global.ts` | exact |
| `../localnodes-onboarding/server/utils/invites.ts` (new) | service (pure) | CRUD on Redis | `server/utils/early-access.ts` | exact |
| `../localnodes-onboarding/server/api/invite/request.post.ts`, `invite/verify.post.ts` (new) | controller (thin) | request-response | `server/api/early-access.post.ts` | exact |
| `../localnodes-onboarding/server/utils/checkout.ts` (new, logic moved out of `create-checkout.post.ts`) | service (pure) | request-response | `server/utils/provisioning.ts` (dep injection) + `server/api/create-checkout.post.ts` | role-match |
| `../localnodes-onboarding/server/api/create-checkout.post.ts` (mod: thin wrapper) | controller | request-response | `server/api/early-access.post.ts` | exact |
| `../localnodes-onboarding/server/utils/stripe-webhook.ts` (mod: `isInvitedCheckout` dep) | service (pure) | event-driven | itself | exact |
| `../localnodes-onboarding/server/api/stripe-webhook.post.ts` (mod: wire new dep, pass provisionId) | controller | event-driven | itself | exact |
| `../localnodes-onboarding/server/utils/promo.ts` (new) | service (pure) | request-response (Stripe + Redis hold) | `server/utils/provisioning.ts` (SETNX) | role-match |
| `../localnodes-onboarding/server/utils/capacity.ts` + `server/api/capacity.get.ts`, `capacity-report.post.ts` (new) | service / controller | request-response | `server/utils/provision-handlers.ts` (bearer callback) | role-match |
| `../localnodes-onboarding/server/utils/topic-types.ts` + `server/api/suggest-topic-types.post.ts` (new) | service (pure) | request-response (Gemini REST) | `server/utils/early-access.ts` (`addResendContact` injected fetcher, rate limit) | role-match |
| `../localnodes-onboarding/server/utils/byo-key.ts` + `server/api/ai-key.post.ts` (new) | service (pure) | CRUD (encrypt, TTL) | `server/utils/early-access.ts` (node:crypto, never-log rule) | partial |
| `../localnodes-onboarding/server/utils/provision-manifest.ts` + `server/api/provision-manifest.get.ts` (new) | service / controller | request-response (bearer) | `server/utils/provision-handlers.ts` + `server/api/provision-callback.post.ts` | role-match |
| `../localnodes-onboarding/server/utils/retry-refund.ts` + `server/api/retry-provisioning.post.ts` (new) | service (pure) | event-driven / batch | `server/utils/provisioning.ts` | role-match |
| `../localnodes-onboarding/server/utils/provisioning.ts` (mod: provisionId, attempt, lock free) | service | CRUD | itself lines 1-80 | exact |
| `../localnodes-onboarding/server/utils/provision-handlers.ts` (mod: drop `login_url`, add `reason`, `attempt`, `canRetry`, `refunded`) | service | request-response | itself lines 12-50 | exact |
| `../localnodes-onboarding/server/utils/redis.ts` + `app/composables/useProvisioningStatus.ts` (mod: status enum kept in sync, 3 places) | model | — | each other | exact |
| `../localnodes-onboarding/server/utils/github.ts` (mod: `demo_module: 'none'`, `gemini_key_tier: 'paid'`, `provision_id`, `attempt`; no email/name) | service | request-response | itself lines 1-40 | exact |
| `../localnodes-onboarding/app/pages/invite.vue`, `invite/verify.vue`, full-server state, `app/pages/onboarding.vue`, `success.vue` (mod), `app/components/Provisioning*.vue` (failure/retry, no login link) | component | request-response | `app/components/EarlyAccessForm.vue`, `OnboardingForm.vue`, `ProvisioningComplete.vue` | exact |
| `../localnodes-onboarding/scripts/invites/import-wave.mjs`, `add-pilot.mjs` (new) | utility (CLI) | batch | `scripts/check-landing-claims.mjs` | partial |
| `../localnodes-onboarding/tests/unit/{invites,checkout,promo,capacity,topic-types,byo-key,provision-manifest,retry-refund}.test.ts` (new); `launch-gate.test.ts`, `stripe-webhook*.test.ts` (extend) | test | — | `tests/unit/stripe-webhook-closed.test.ts`, `early-access.test.ts` | exact |
| `../localnodes-onboarding/tests/fixtures/banned-claims.json` + `tests/unit/landing-claims.test.ts` (extend `voiceRules` to sign-up pages, mails) | test / config | transform | itself | exact |
| `[product c76934f] .github/workflows/provision-instance.yml` (mod: provision_id, manifest pull + masks, app reuse, `FAIL_REASON`) | config (CI) | request-response | itself, "Notify status - failed" step lines 430-442 | exact |
| `[product c76934f] docker/entrypoint.sh` (mod: `fail_callback` + EXIT trap, drush triggers, no login link) | config (infra script) | event-driven | local `docker/entrypoint.sh` lines 145-195 (older shape) | exact |
| `[product c76934f] docker-compose.yaml` (new env vars) | config | — | itself + `compose-env.test.sh` | exact |
| `[product c76934f] scripts/ops/tests/{provision-workflow,install-resume,compose-env}.test.sh` (extend) | test (bash contract) | — | `[product c76934f] scripts/ops/tests/provision-workflow.test.sh` | exact |
| `scripts/ops/capacity-push.sh` (new) | utility (cron script) | batch | `scripts/ops/smoke-instance.sh` | partial |
| `html/modules/custom/localnodes_platform/src/Drush/Commands/OrganizerCommands.php` (new: `localnodes:organizer-welcome`, `localnodes:topic-types`) + `drush.services.yml` (mod) | command | batch / file-I/O | `localnodes_platform/src/Drush/Commands/LocalNodesDemoCommands.php` | exact |
| `localnodes_platform` welcome mail (hook_mail or symfony_mailer email, 22.1-07 template) | service | event-driven | `_localnodes_platform_configure_mailer()` in `localnodes_platform.install` lines 192-223 (transport only) | partial |
| `localnodes_platform/src/Controller/GuideController.php` + `templates/localnodes-guide.html.twig` (new, `/guide`) | controller + template | request-response | `localnodes_import/src/Controller/ImportLandingController.php` + `templates/localnodes-import-landing.html.twig` | role-match |
| `localnodes_platform/src/EventSubscriber/AiFailoverSubscriber.php` (new, `AiExceptionEvent`) | event subscriber | event-driven | `localnodes_platform/src/EventSubscriber/AiCeilingIndexingSubscriber.php` | exact |
| `localnodes_platform/modules/localnodes_openrouter/` (new opt-in submodule: info.yml, .install, services, privacy client decorator) | module | config | `localnodes_platform/modules/localnodes_web3/` | exact (shape); decorator has no analog |
| `localnodes_import/src/Form/ReportProblemForm.php`, `TakedownConfirmForm.php` + routes (new) | form | request-response | `localnodes_import/src/Form/RefreshFromSourceConfirmForm.php` + `localnodes_import.routing.yml` lines 75-85 | exact |
| `localnodes_import/templates/localnodes-import-source-box.html.twig` (mod: report link) | template | — | itself | exact |
| Kernel tests (`localnodes_import/tests/src/Kernel/ReportProblemTest.php`, `localnodes_platform` organizer/topic-type tests) | test | — | `localnodes_import/tests/src/Kernel/RefreshFromSourceTest.php` + `ImportKernelTestBase.php` | exact |
| `tests/a11y/onboarding.spec.ts` (new, Nuxt screens) and `tests/a11y/report.spec.ts` | test (axe) | — | `tests/a11y/source-box.spec.ts` + `tests/a11y/helpers/axe.ts` | exact |

## Pattern Assignments

### `../localnodes-onboarding/server/utils/invites.ts` (service, Redis CRUD)

**Analog:** `../localnodes-onboarding/server/utils/early-access.ts`

Header comment states the privacy rule (lines 1-8). Copy that style. Imports (lines 9-10):
```ts
import * as v from 'valibot'
import { createHash } from 'node:crypto'
```
Add `createHmac`, `randomBytes`, `timingSafeEqual` from the same module. Note: early-access hashes only IPs with plain SHA-256 (`hashIp`, lines ~89-91); invites must use HMAC for emails (RESEARCH Q1).

Schema at the boundary (lines 12-18):
```ts
export const earlyAccessSchema = v.object({
  email: v.pipe(v.string(), v.trim(), v.toLowerCase(), v.maxLength(254), v.email()),
  ...
  hpField: v.optional(v.string(), '')
})
```

Narrow injected Redis interface + per-IP limit (lines 39-59). Copy with key prefix `rl:invite:`:
```ts
export interface LimiterRedis {
  incr: (key: string) => Promise<number>
  ttl: (key: string) => Promise<number>
  expire: (key: string, seconds: number) => Promise<unknown>
}
export async function allowRequest(redis: LimiterRedis, ipHash: string, limit = RATE_LIMIT): Promise<boolean> {
  const key = `rl:early-access:${ipHash}`
  const count = await redis.incr(key)
  try {
    if (count === 1 || (await redis.ttl(key)) === -1) await redis.expire(key, limit.windowSeconds)
  } catch { }
  return count <= limit.max
}
```

Uniform reply + response-time floor + background work (handler body, lines ~94-128): `accepted()` waits `floorMs` minus elapsed; honeypot returns `accepted()`; work runs in an IIFE passed to `deps.keepAlive`; errors log only a status code, never the email:
```ts
const status = (err as { statusCode?: number, status?: number })?.statusCode ?? (err as { status?: number })?.status
deps.log?.(`early-access: contact not added (status ${status ?? 'unknown'})`)
```
Resend call style (`addResendContact`, lines ~141-160): injected `Fetcher`, `Authorization: Bearer ${apiKey}` header. Reuse for the magic-link mail (`POST https://api.resend.com/emails`, add `List-Unsubscribe` header).

---

### `../localnodes-onboarding/server/api/invite/*.post.ts`, `create-checkout.post.ts`, `suggest-topic-types.post.ts`, `check-code.post.ts`, `retry-provisioning.post.ts` (thin controllers)

**Analog:** `../localnodes-onboarding/server/api/early-access.post.ts` (whole file, 30 lines)
```ts
export default defineEventHandler(async (event) => {
  const config = useRuntimeConfig(event)
  const raw = await readBody(event).catch(() => null)
  const ip = getRequestIP(event, { xForwardedFor: true })
  const outcome = await handleEarlyAccess(raw, ip, {
    configured: Boolean(config.resendApiKey && config.resendSegmentId),
    allow: async (ipHash) => {
      try { return await allowRequest(useRedis(), ipHash) }
      catch { console.warn('early-access: rate limit unavailable, allowing the request'); return true }
    },
    ...
    keepAlive: (work) => { event.waitUntil(work); waitUntil(work) }
  })
  setResponseStatus(event, outcome.status)
  return outcome.body
})
```
Rule: logic lives in a `server/utils/*.ts` returning `{ status, body }`; route only wires `useRuntimeConfig`, `useRedis()`, `useStripe()`. Decide per route whether the limiter fails open (early-access does) or closed (invite verify, topic-type suggestion should fail closed: paid key).

---

### `../localnodes-onboarding/shared/launch.ts` and `server/middleware/launch-gate.ts` (gate)

**Analog:** themselves. Current gate (`shared/launch.ts:36-43`, quoted in RESEARCH Q1). Middleware (whole file):
```ts
export default defineEventHandler((event) => {
  const open = isLaunchOpen(useRuntimeConfig(event).launchOpen)
  const decision = gateDecision(getRequestURL(event).pathname, open)
  if (decision === 'not-found') throw createError({ statusCode: 404, statusMessage: 'Not Found' })
  if (decision === 'redirect') return sendRedirect(event, EARLY_ACCESS_URL, 302)
})
```
Add `invited` as a third arg with default `false` so `launch-gate.test.ts` holds unchanged (D-04). Do the Redis session lookup only when the path is gated.

---

### `../localnodes-onboarding/server/utils/stripe-webhook.ts` (event-driven, pure)

**Analog:** itself. Deps interface and closed branch (lines 9-35):
```ts
export interface WebhookDeps {
  open: boolean
  constructEvent: (body: string, signature: string) => Stripe.Event
  onCheckoutCompleted: (session: Stripe.Checkout.Session) => Promise<void>
  log: (msg: string) => void
}
...
if (!deps.open) {
  deps.log(`stripe-webhook: launch closed, ignored ${stripeEvent.type}`)
  return { status: 200, body: { received: true } }
}
```
Add `isInvitedCheckout?: (s) => Promise<boolean>` to the deps; inside the closed branch, act only when `metadata.invited === 'true'` and the dep returns true. Add a `checkout.session.expired` branch that releases the promo hold. Keep log lines type-only (test asserts no email in logs).

---

### `../localnodes-onboarding/server/utils/provisioning.ts`, `retry-refund.ts`, `promo.ts` (Redis lock + injected deps)

**Analog:** `../localnodes-onboarding/server/utils/provisioning.ts` lines 1-80.
Narrow Redis interface (lines 3-7) and deps (lines 21-24):
```ts
interface RedisLike {
  set: (key: string, value: string, options: { nx: boolean; ex: number }) => Promise<string | null>
  hset: (key: string, data: Record<string, unknown>) => Promise<number>
  expire: (key: string, seconds: number) => Promise<number>
}
export interface TriggerDeps { redis: RedisLike; dispatchProvisioningWorkflow: DispatchFn }
```
SETNX idempotency (lines 44-51):
```ts
const lockKey = `provision:${session.id}:lock`
const acquired = await redis.set(lockKey, 'locked', { nx: true, ex: 3600 })
if (!acquired) return { alreadyProcessing: true }
```
Use the same shape for `provision:{sid}:refund` (EX 86400), `promo:hold:{promoId}` (EX 1860), `invite:u:{inviteId}`. Extend `RedisLike` with `del`, `hincrby`, `getdel` as needed. Stop writing `email` into the state hash (lines ~56-64) beyond what the refund mail needs; never return it from status.

---

### `../localnodes-onboarding/server/utils/provision-handlers.ts` (callback + status)

**Analog:** itself. Status enum (lines 12-15) and callback schema (lines 17-23):
```ts
const VALID_STATUSES = ['triggered','provisioning','installing','creating_user','sending_email','complete','failed'] as const
const callbackBodySchema = v.object({
  session_id: v.pipe(v.string(), v.minLength(1)),
  status: v.picklist([...VALID_STATUSES]),
  site_url: v.optional(v.string()),
  login_url: v.optional(v.string()),
  error: v.optional(v.string())
})
```
Change: `session_id` to `provision_id`; drop `login_url` (D-13); replace free `error` with `reason: v.picklist([...REASON_CODES])` and `attempt: number`. Status handler (lines ~29-50) throws with `statusCode` on missing id; keep that. Map reason codes to plain sentences in one table here. Keep the enum identical in `server/utils/redis.ts:20` and `app/composables/useProvisioningStatus.ts:6-14`.

---

### `../localnodes-onboarding/server/utils/github.ts` (dispatch)

**Analog:** itself lines 1-40. The `inputs` object is the change point:
```ts
inputs: {
  subdomain: params.subdomain,
  site_name: params.siteName,
  email: params.email,
  stripe_session_id: params.stripeSessionId,
  demo_module: 'localnodes_demo',
  callback_url: 'https://localnodes.xyz'
}
```
Target: `subdomain, provision_id, attempt, demo_module: 'none', gemini_key_tier: 'paid', callback_url` (plus image tag). No email, site name or session id (public run page). Error branch throws with GitHub's body text; keep that out of any browser reply.

---

### Tests (`../localnodes-onboarding/tests/unit/*.test.ts`)

**Analog:** `../localnodes-onboarding/tests/unit/stripe-webhook-closed.test.ts` lines 1-40. Real Stripe SDK signing offline, `vi.fn` deps, assert logs never contain the email:
```ts
const stripe = new Stripe('sk_test_not_used')
const signed = () => stripe.webhooks.generateTestHeaderString({ payload, secret: SECRET })
function deps(open: boolean) {
  const logs: string[] = []
  return { logs, open,
    constructEvent: (body: string, sig: string) => stripe.webhooks.constructEvent(body, sig, SECRET),
    onCheckoutCompleted: vi.fn(async () => {}),
    log: (m: string) => { logs.push(m) } }
}
...
expect(d.logs.join('\n')).not.toContain(EMAIL)
```
New invited-closed test: same payload plus `metadata.invited: 'true'`, `isInvitedCheckout` returning true/false. TDD order per onboarding CLAUDE.md: `test(...)` commit before `feat(...)`.

---

### `[product c76934f] .github/workflows/provision-instance.yml` (CI)

**Analog:** its own "Notify status - failed" step (lines 430-442):
```yaml
      - name: Notify status - failed
        if: failure() && inputs.callback_url != '' && inputs.stripe_session_id != ''
        env:
          CALLBACK_URL_INPUT: ${{ inputs.callback_url }}
          STRIPE_SESSION_ID_INPUT: ${{ inputs.stripe_session_id }}
          CALLBACK_SECRET: ${{ secrets.PROVISION_CALLBACK_SECRET }}
        run: |
          jq -n --arg sid "$STRIPE_SESSION_ID_INPUT" \
            '{session_id: $sid, status: "failed", error: "Provisioning workflow failed. Check GitHub Actions logs for details."}' \
            | curl -sf -X POST "$CALLBACK_URL_INPUT/api/provision-callback" \
              -H "Content-Type: application/json" \
              -H "Authorization: Bearer $CALLBACK_SECRET" \
              --data-binary @- || echo "Warning: callback failed (non-fatal)"
```
Pattern: inputs pass through `env:` (never `${{ }}` inside `run:`), payload built with `jq -n --arg`, callback non-fatal. Change to `provision_id`, `attempt`, `reason: env.FAIL_REASON`. Each failing step writes `echo "FAIL_REASON=<code>" >> "$GITHUB_ENV"` before `exit 1`. New manifest step: `curl` with bearer, then `echo "::add-mask::$VALUE"` for every field before any other use.

### `[product c76934f] scripts/ops/tests/provision-workflow.test.sh` (bash contract test)

**Analog:** itself lines 1-50. Extracts a step's `run:` with Ruby YAML, runs it under `bash --noprofile --norc -eo pipefail` with `fake-curl.py` and a no-op `sleep` on PATH:
```bash
ok()   { PASS=$((PASS + 1)); echo "ok   - $1"; }
nok()  { FAIL=$((FAIL + 1)); echo "FAIL - $1"; }
check() { if eval "$2"; then ok "$1"; else nok "$1"; fi; }
step_script() {
  ruby -ryaml -e '
    wf = YAML.load_file(ARGV[0])
    step = wf["jobs"]["provision"]["steps"].find { |s| s["name"] == ARGV[1] } or abort "no step #{ARGV[1]}"
    print step["run"]' "$WF" "$1"
}
```
Add cases: failed callback carries reason code and no response body; retry reuses an app whose description is `ln-provision:<id>`; a foreign app on the FQDN fails with `subdomain_taken`; manifest values masked. Same style for `install-resume.test.sh` (entrypoint `fail_callback`, no `login_url`) and `compose-env.test.sh` (new env vars).

### `[product c76934f] docker/entrypoint.sh`

**Analog:** local `docker/entrypoint.sh` lines 145-195 shows the callback helper being replaced:
- line 150 `provision_callback() {` ... line 154 `curl -sf -X POST "$PROVISION_CALLBACK_URL/api/provision-callback"` ... line 158 `|| echo "Warning: $STATUS callback failed (non-fatal)"`
- line 170 `LOGIN_URL=$($DRUSH uli --name="$ORGANIZER_USERNAME" 2>&1)` and lines 174/193 put `login_url` in callbacks (D-13: remove).
- lines 176-190 welcome curl to Resend (D-14: replace with `$DRUSH localnodes:organizer-welcome`).
Optional-module toggle (lines 83-84, 210-211) is the pattern for enabling `localnodes_openrouter`:
```bash
if [ "${WEB3_ENABLED:-false}" = "true" ]; then
```
Edit the product file (468 lines), not this one.

---

### `localnodes_platform/src/Drush/Commands/OrganizerCommands.php` (drush command)

**Analog:** `html/modules/custom/localnodes_platform/src/Drush/Commands/LocalNodesDemoCommands.php` lines 1-70.
```php
namespace Drupal\localnodes_platform\Drush\Commands;
use Drupal\user\Entity\User;
use Drush\Attributes as CLI;
use Drush\Commands\DrushCommands;

class LocalNodesDemoCommands extends DrushCommands {
  #[CLI\Command(name: 'localnodes-demo:install', aliases: ['lnd-install'])]
  #[CLI\Argument(name: 'module', description: '...')]
  public function installDemoContent(string $module): void {
    $valid_modules = ['localnodes_demo', 'boulder_demo'];
    if (!in_array($module, $valid_modules, TRUE)) { throw new \InvalidArgumentException(...); }
    \Drupal::currentUser()->setAccount(User::load(1));
    ...
    $this->logger()->success("Created $count $description");
```
Registration (`localnodes_platform/drush.services.yml`):
```yaml
services:
  localnodes_platform.drush.commands:
    class: Drupal\localnodes_platform\Drush\Commands\LocalNodesDemoCommands
    tags:
      - { name: drush.command }
```
Add a second service entry. Topic types: read terms from an env var (JSON), validate, create `topic_types` terms idempotently (skip existing names). Welcome: never print the one-time link to stdout (container logs leak, RESEARCH Q6); generate with `user_pass_reset_url()` inside PHP and send mail only.

### Welcome mail (Drupal)

**Analog (partial):** `localnodes_platform.install` lines 192-223, `_localnodes_platform_configure_mailer()`, sets the `smtp` transport and `default_transport`. The drush command must run after `drush en localnodes_platform` so this transport exists (fixes folded todo). No existing hook_mail in custom modules (grep found none); use the 22.1-07 template once merged (D-27).

### `localnodes_platform/src/EventSubscriber/AiFailoverSubscriber.php`

**Analog:** `localnodes_platform/src/EventSubscriber/AiCeilingIndexingSubscriber.php` lines 1-50: `declare(strict_types=1);`, `final class ... implements EventSubscriberInterface`, long docblock naming the decision ids and why, private consts, injects `ConfigFactoryInterface`/`StateInterface`. Subscribe to `\Drupal\ai\Event\AiExceptionEvent` instead of `PreGenerateResponseEvent`. Register in `localnodes_platform.services.yml` with `event_subscriber` tag (same as the ceiling subscriber).

### `localnodes_platform/modules/localnodes_openrouter/` (opt-in submodule)

**Analog:** `localnodes_platform/modules/localnodes_web3/`.
info.yml:
```yaml
name: 'LocalNodes Web3'
type: module
description: 'Optional Web3 stack: ... Enable per-instance (the Docker entrypoint enables it when WEB3_ENABLED=true).'
core_version_requirement: ^10
package: 'LocalNodes'
dependencies:
  - siwe_login:siwe_login
```
.install (lines 1-40): `hook_install()` calls one `_..._configure_...()` helper that edits another module's config with `getEditable(...)->set(...)->save(TRUE)` and leaves operator values untouched (idempotent). Use it for provider defaults, ZDR and `data_collection: deny`. Keys come only from env via settings.php `$config` overrides, like `RESEND_API_KEY`. The HTTP client privacy decorator has no analog in the repo (see No Analog).

### `localnodes_import/src/Form/ReportProblemForm.php`, `TakedownConfirmForm.php`

**Analog:** `localnodes_import/src/Form/RefreshFromSourceConfirmForm.php` lines 1-60: `declare(strict_types=1)`, extends `ConfirmFormBase`, `use ImportFormTrait;`, typed protected props injected through `create(ContainerInterface)`, `NotFoundHttpException` for a node outside the route's group (no cross-group IDOR), docblock citing decision ids and threat ids. Route shape (`localnodes_import.routing.yml` lines 75-85):
```yaml
localnodes_import.refresh:
  path: '/group/{group}/import/refresh/{topic}'
  defaults:
    _form: '\Drupal\localnodes_import\Form\RefreshFromSourceConfirmForm'
    _title_callback: '\Drupal\localnodes_import\Form\RefreshFromSourceConfirmForm::title'
  requirements:
    _group_permission: 'import content into group'
    group: \d+
    topic: \d+
```
Report form: open access (anonymous reporters allowed; rate-limit with Drupal flood), node param only. Takedown: steward permission as above. Mail to stewards and the host via the SMTP transport.

### `localnodes_import/templates/localnodes-import-source-box.html.twig`

**Analog:** itself. Docblock lists every variable; add `report_url`. Link style follows the existing source link (class `localnodes-import-source__...`, `|t` strings). Pass the variable from `localnodes_import_node_view()` / preprocess in `localnodes_import.module` (lines 307, 338).

### Kernel tests

**Analog:** `localnodes_import/tests/src/Kernel/RefreshFromSourceTest.php` extending `ImportKernelTestBase.php`. `localnodes_platform` has only a Unit test today (`tests/src/Unit/AiIndexCronLimitTest.php`); its Kernel tests start new, copying the import base class setup.

### `tests/a11y/*.spec.ts`

**Analog:** `tests/a11y/source-box.spec.ts` lines 1-40 (seed via `ddev drush php:script`, scoped axe) and `tests/a11y/helpers/axe.ts`:
```ts
export const AXE_TAGS = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'];
```
`RESULTS_DIR` is hard-coded to the Phase 22 folder (lines 18-27); add an option or a Phase 23 constant rather than writing results into Phase 22's folder. For the Nuxt screens, point Playwright `baseURL` at the Nuxt dev server; no Drupal seed needed.

## Shared Patterns

### Never log or key on email
**Source:** `../localnodes-onboarding/server/utils/early-access.ts` lines 1-8 and error branch. **Apply to:** every Nuxt util, both CLI scripts, workflow, entrypoint. Keys are HMACs; logs carry status codes and type names only; tests assert `not.toContain(EMAIL)`.

### Pure util + thin route + injected deps
**Source:** `early-access.ts` / `early-access.post.ts`, `stripe-webhook.ts` / `stripe-webhook.post.ts`. **Apply to:** all new Nuxt endpoints. Utils return `{ status, body }`; routes set status.

### Redis SETNX idempotency
**Source:** `../localnodes-onboarding/server/utils/provisioning.ts` lines 44-51. **Apply to:** invite claim, promo hold, refund lock, retry lock.

### Uniform reply + time floor
**Source:** `early-access.ts` `RESPONSE_FLOOR_MS` and `accepted()`. **Apply to:** `/api/invite/request`, full-server email capture.

### Config at source, opt-in submodule toggled by env
**Source:** `localnodes_platform.install` helpers; `localnodes_web3`; entrypoint `WEB3_ENABLED` check. **Apply to:** OpenRouter submodule, failover config. Content (topic terms, organizer) via drush at provisioning, never config/install.

### Workflow secrets hygiene
**Source:** `[product c76934f]` workflow failed step (`env:` indirection, `jq -n --arg`). **Apply to:** all new/changed steps; add `::add-mask::` for manifest values.

## No Analog Found

| File | Role | Data Flow | Reason |
|---|---|---|---|
| `../localnodes-onboarding/server/utils/byo-key.ts` (AES-256-GCM seal/open) | service | CRUD | No encryption code in either repo; use RESEARCH Q10 + `node:crypto` |
| `localnodes_openrouter` HTTP client privacy decorator | service decorator | request-response | No service decorators in custom modules; follow RESEARCH Q10 |
| `scripts/ops/capacity-push.sh` | cron agent | batch | Nothing pushes VPS metrics today; `smoke-instance.sh` only for bash style |
| Drupal welcome mail body (`hook_mail` / mailer email) | service | event-driven | No custom module sends mail yet; depends on 22.1-07 template |

## Metadata

**Analog search scope:** onboarding clone (`server/`, `shared/`, `app/`, `tests/unit`, `scripts`); fresh3 `html/modules/custom/{localnodes_platform,localnodes_import}`, `docker/`, `tests/a11y`, `scripts/ops`; product c76934f `scripts/ops/tests/`, `.github/workflows/provision-instance.yml` via `gh api`.
**Files scanned:** ~40
**Pattern extraction date:** 2026-11-06
