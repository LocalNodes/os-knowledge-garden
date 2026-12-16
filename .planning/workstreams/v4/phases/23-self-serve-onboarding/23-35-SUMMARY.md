---
phase: 23-self-serve-onboarding
plan: 35
subsystem: provisioning, entrypoint, localnodes_platform
status: complete
tags: [onb-01, b-1, billing, activation, organizer, entrypoint, d-13, d-17]
requires:
  - "23-04 (OrganizerWelcomeEmailBuilder, organizer_mail_sent marker)"
  - "23-12 (callbacks, per-provision bearer, EXIT trap)"
  - "23-34 (localnodes:seed-community needs the account and the first group first)"
  - "23-40 (provider flip guard in the redeploy branch; install-resume baseline 149)"
provides:
  - "Route POST /localnodes/activate (localnodes_platform.activate), ActivationController"
  - "Service localnodes_platform.organizer_activation (OrganizerActivation::activate(), isActivated(), isUnblocking())"
  - "Drush localnodes:organizer-setup (blocked account, first group, no mail)"
  - "State keys localnodes.organizer_uid, localnodes.organizer_activated, localnodes.install_step.organizer_setup"
  - "$settings['localnodes_provision'] (id, callback_token) in settings.php"
  - "Entrypoint: final callback ready (was complete), READY_SENT, redeploy re-send until activation"
affects: [23-32, 23-21, 23-22, 23-23, 23-37]
tech-stack:
  added: []
  patterns:
    - "Bearer checked with hash_equals before the body is read; fixed JSON replies with no-store"
    - "Hand-over order: unblock, mail, then the activated marker (a failed mail retries the mail only)"
    - "A service flag scopes a mail skip to one save (core's activated notice during the hand-over only)"
key-files:
  created:
    - html/modules/custom/localnodes_platform/src/OrganizerActivation.php
    - html/modules/custom/localnodes_platform/src/Controller/ActivationController.php
    - html/modules/custom/localnodes_platform/tests/src/Functional/ActivateRouteTest.php
    - html/modules/custom/localnodes_platform/tests/src/Kernel/OrganizerActivationTest.php
  modified:
    - html/modules/custom/localnodes_platform/src/Drush/Commands/OrganizerCommands.php
    - html/modules/custom/localnodes_platform/localnodes_platform.routing.yml
    - html/modules/custom/localnodes_platform/localnodes_platform.services.yml
    - html/modules/custom/localnodes_platform/localnodes_platform.module
    - html/modules/custom/localnodes_platform/tests/src/Kernel/OrganizerWelcomeTest.php
    - html/modules/custom/localnodes_platform/tests/src/Kernel/CommunitySeedTest.php
    - html/sites/default/settings.php
    - docker/entrypoint.sh
    - scripts/ops/tests/install-resume.test.sh
key-decisions:
  - "Core's 'account activated' notice is skipped while OrganizerActivation saves the unblocked account: it would be a second mail with a second sign-in link (symfony_mailer forces user.settings notify.status_activated on)"
  - "A site with no callback token answers a JSON 404 with no-store (not a thrown NotFoundHttpException), so every reply of the route carries no-store; the GET 405 comes from the router"
  - "email_factory is an optional service argument, so Kernel tests that enable localnodes_platform without symfony_mailer still build; with no factory, activate() answers mail_failed"
  - "The redeploy ready re-send sits after the 23-40 guard and the WEB3 toggle, before the demo-module step; a failed read of localnodes.organizer_activated stops the start-up (read_state)"
duration: "about 90 minutes"
completed: 2026-11-08
actuals:
  tokens: 16029
  tasks: 3
  commits: 5
plan_head_before: a1380dbf8c049155e320b2af5eecf3365bb421d6
plan_head_after: 9dba306876e4e10fe2a4ca1f1026e5e5b4c3bc23
---

# Phase 23 Plan 35: blocked organizer, POST /localnodes/activate, and ready instead of complete Summary

**A sign-up site now installs its organizer's account blocked, makes the first group, applies the community seed and tells the sign-up app `ready`. After the first payment, the sign-up app calls `POST /localnodes/activate` with the sign-up's own bearer. The site unblocks the account, sends the 23-04 welcome mail once, and answers 200 `{"activated":true}`. Every later call changes nothing. A redeploy re-sends `ready` until the site is activated. Manual runs are unchanged.**

## Commits (this plan)

| Task | Commit | What |
|------|--------|------|
| 1 RED | `ed04b673` | ActivateRouteTest: blocked organizer, one mail, idempotent, no sign-in before activation |
| 3 RED | `cdc4e82c` | install-resume: organizer-setup, `ready`, the redeploy re-send (section 5m) |
| 3 GREEN | `8942b4c5` | entrypoint: organizer-setup on sign-up runs, `ready`, READY_SENT, the re-send |
| 1 GREEN | `de67466d` | settings.php, OrganizerActivation, ActivationController, route, service, organizer-setup, the notice skip |
| 2 | `9dba3068` | every refusal, not ready, a failed mail, the manual run, setup then seed |

`commits: 5` is the measured `git rev-list --count a1380db..9dba3068`. No other pane committed in between.

## What was built

**Task 1: the hand-over.**
- `settings.php` sets `$settings['localnodes_provision'] = ['id' => PROVISION_ID, 'callback_token' => PROVISION_CALLBACK_TOKEN]`. Both are empty on demo and manual instances.
- `drush localnodes:organizer-setup` (alias `ln-organizer-setup`):
  - checks the same variables as organizer-welcome;
  - makes the account with status 0 and the sitemanager role (`loadOrCreateAccount(..., TRUE)`);
  - makes the first group with the organizer as group manager;
  - writes `localnodes.organizer_uid` and the step marker `localnodes.install_step.organizer_setup`;
  - sends no mail and prints "Organizer account ready (blocked until the first payment).".
  - `organizerWelcome()` behaves as before and now also writes `localnodes.organizer_uid`.
- `OrganizerActivation::activate()`:
  1. activated already: `already`;
  2. no install marker, or no organizer: `not_ready`;
  3. unblock;
  4. send the welcome mail unless `organizer_mail_sent` is set. A failed send logs the fixed line "Organizer welcome mail not sent at activation." and returns `mail_failed`;
  5. set `localnodes.organizer_activated` last.
- `ActivationController`:
  - no token or id configured: 404;
  - the bearer is compared with `hash_equals` (known value first) before the body is read;
  - the body must be a JSON object with a 22-character base64url `provision_id`, and it must `hash_equals` the site's id;
  - fixed JSON replies, all with `Cache-Control: no-store, private`.
- Route `localnodes_platform.activate`: POST only, `_access: 'TRUE'`, `no_cache: TRUE`.

**Task 2: refusals and edge paths.** All of these tests were green on their first run, because Task 1's code was already in place. Their discriminating power comes from the mutation checks below.

**Task 3: the entrypoint.**
- **Sign-up run** (`SIGNUP_RUN=true` when `PROVISION_ID` and `PROVISION_CALLBACK_TOKEN` are both set): sends `creating_user`, then `FAIL_REASON=organizer_failed`, then `localnodes:organizer-setup`. The `organizer_setup` marker skips this step on a resume.
- **Manual run:** organizer-welcome, unchanged.
- **The seed** stays after both branches, outside every skip.
- **The last callback:** after the install marker, `provision_callback "ready"` and `READY_SENT=true` (sign-up runs only). The trap checks `READY_SENT`.
- **Redeploy:** this step comes after the 23-40 guard block, which is intact. With ORGANIZER_EMAIL, PROVISION_ID and PROVISION_CALLBACK_TOKEN set, it runs `read_state localnodes.organizer_activated` and, when that is empty, sends `ready`.

## Test counts

| Suite | Before | After |
|-------|--------|-------|
| `localnodes_platform/tests` (sidecar; excludes `phase22_functional`) | OK 193 | OK 202 (193 + 7 OrganizerActivationTest + 1 OrganizerWelcomeTest + 1 CommunitySeedTest), 4671 assertions; exit 1 from deprecation notices only |
| ActivateRouteTest (web mode) | absent | OK, 5 tests, 303 assertions (exit 1 from deprecation notices only) |
| `install-resume.test.sh` | 149 | 170 (0 failed) |
| `provision-workflow.test.sh` | 206 | 206 |
| `compose-env.test.sh` | 91 | 93: settings.php now reads PROVISION_ID and PROVISION_CALLBACK_TOKEN, and compose already passes both |
| `reserved-mail.test.sh` | 44 | 44 |
| `install-config.test.sh` | 1 passed, 3 failed | 1 passed, 3 failed: unchanged, `ruby: command not found` on this host (pre-existing, environmental) |
| `node scripts/check_copy_rules.mjs` | | 81 files, 438 strings, 0 findings |

**RED evidence.**
- Task 1: the RED run at `ed04b673` failed 3 of 3 methods. One error was `Call to undefined method …organizerSetup()`. The other two failures were the two-mail problem described under Deviations; the run picked up the GREEN code through the bind mount while it ran.
- Task 3: the RED install-resume run had 144 passed and 26 failed.
- One Functional install takes about 80 s per method.

## Mutation checks (each reverted with `git checkout -- <file>`; none committed)

| # | Mutation | Killed by |
|---|----------|-----------|
| M1 | Bearer compare removed (`if (FALSE)`) | `testRefusalsChangeNothing`: "no Authorization header: status", 200 instead of 401 |
| M2 | `provision_id` `hash_equals` removed | `testRefusalsChangeNothing`: "another sign-up's provision id", 200 instead of 401 |
| M3 | `organizer_mail_sent` check removed (always send) | `OrganizerActivationTest::testManualRunGetsNoSecondMail` |
| M4 | `already` early return removed | `testActivatesOnceThenAnswersAlready`, `testFailedMailIsRetriedOnTheNextCall` |
| M5 | Notice skip in the `.module` hook disabled | `testActivatesOnceThenAnswersAlready` (two mails) |
| M6 | `READY_SENT=true` removed | install-resume "stop after ready" (a `failed` was sent after `ready`) |
| M7 | Re-send ignores the activated state | install-resume "redeploy, activated: no callback" |

Swapping `hash_equals` for `==` cannot be observed from outside: a wrong token fails either way. The check that matters is whether the compare exists at all, and M1 and M2 cover that.

## Acceptance greps

- `localnodes/activate` in routing.yml: 1.
- `hash_equals` in the controller: 3.
- `localnodes_provision` in settings.php: 1.
- `organizer-setup` in OrganizerCommands.php: 4.
- No environment read in the controller: 0.
- Entrypoint:
  - `provision_callback "ready"`: 2;
  - `provision_callback "complete"`: 0;
  - `COMPLETE_SENT`: 0;
  - `READY_SENT`: 4;
  - `localnodes:organizer-setup`: 1;
  - `config:set|config:import|drush deploy`: 2 (unchanged; these are comments).

## Lane check of authentication providers (T-23-155)

`docker exec ddev-fresh3-p23-web vendor/bin/drush pm:list --status=enabled` on 2026-11-08: 166 modules enabled, none matching `oauth|basic_auth|jwt|auth`. ActivateRouteTest runs on the full `social` profile with `localnodes_platform` installed, and the Bearer header reaches the controller there.

Live check on the lane site, after `drush cr` (no reinstall; this site has no `PROVISION_CALLBACK_TOKEN`), through the real `html/sites/default/settings.php` block:
- `POST /localnodes/activate` with a bearer and a valid body answered `404`, `Content-Type: application/json`, `Cache-Control: no-store, private` and `{"error":"not_found"}`;
- `GET /localnodes/activate` answered 405.

No other place in `.github/workflows`, `scripts/ops` or `docker` sends or expects the site's `complete` status. The grep turned up only log text ("Deployment complete", "Organizer provisioning complete.") and comments.

## Deviations from Plan

**1. [Rule 1 - Bug] Core's "account activated" mail went out next to the welcome mail.**
- **Found during:** Task 1. The RED/GREEN Functional run captured 2 mails.
- **Issue:** `User::postSave()` calls `_user_mail_notify('status_activated')` when a blocked account becomes active. symfony_mailer's UserEmailBuilder forces `notify.status_activated` on. The result is a second mail with a second sign-in link, against "the welcome mail is sent once" and D-13.
- **Fix:**
  - `OrganizerActivation` sets `unblocking` around the one save.
  - `localnodes_platform_mailer_user__status_activated_build()` throws `SkipMailException` only while the flag is set.
  - Every other activation notice is unchanged.
- **Files:** `localnodes_platform.module` (not in files_modified) and `OrganizerActivation.php`.
- **Commit:** `de67466d`.

**2. [Rule 3 - Blocking] `@email_factory` is optional.** Kernel tests that enable `localnodes_platform` without symfony_mailer (CommunitySeedTest, TopicTypesCommandTest and others) failed to build the container: 44 errors. The argument is now `@?email_factory`, the same pattern as the failover subscriber's `@?ai.provider`.

**3. 404 is a JSON reply, not a thrown NotFoundHttpException.** This way every reply of the route carries `no-store`, which the Task 2 bullet requires. The 405 for GET still comes from the router (status only is asserted).

**4. The "setup twice, then seed" bullet lives in `CommunitySeedTest`** (`testOrganizerSetupThenSeedWithABlockedOrganizer`), which is not in files_modified. Only that base (`GroupAccessKernelTestBase`) has the group module. `OrganizerActivationTest` covers setup twice with no group.

**5. Functional test set-up.**
- `localnodes_platform` and `symfony_mailer_test` are installed in `setUp()`, after Open Social's Solr server is pointed at `solr.invalid`. The install worked with the AI stack and no Qdrant or Gemini reachable.
- Mail is read from symfony_mailer_test's state store, so the one-mail count is asserted in the Functional test itself, not deferred to Kernel.
- The blocked sign-in is proved through Social's login form (`name_or_mail`, "has not been activated or is blocked").

**6. Precondition.** `git status --porcelain` showed ` M .planning/config.json`, which the dispatcher named as off-limits. It was left unstaged and treated as the known exception.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register (T-23-150 to T-23-156). The new mail hook only skips core's activation notice during the hand-over save.

## Hand-offs

**23-32 (onboarding side): the contract matches.** I checked `server/utils/billing.ts` `activateSite()` on `lane/phase-23`:
- **The request it sends:** POST `https://{subdomain}.localnodes.xyz/localnodes/activate` with:
  - `Authorization: Bearer {callbackToken(secret, provisionId)}`, the same value the site holds as `PROVISION_CALLBACK_TOKEN`;
  - `Content-Type: application/json` and `User-Agent: LocalNodes-Onboarding/1 (activate)`;
  - the body `{"provision_id"}`. Its `PROVISION_ID_PATTERN` is `/^[A-Za-z0-9_-]{22}$/`, the same as the site's.
- **What counts:** only a 200 with `{"activated": true}`, which the site sends on the first call and on every later one. Anything else is retried, which matches 409, 503 and 5xx.
- **The ready callback:** the site sends `{"provision_id","attempt","status":"ready","site_url","source":"site"}` with the per-provision bearer. It never sends `complete`, which 23-32 would answer with 400.
- **A repeated `ready`** from the redeploy re-send only nudges billing (provision-handlers.ts line 240).
- **The first activation try** usually meets a site whose Apache has not started (the entrypoint sends `ready` before `exec apache2-foreground`), so 23-32's backoff is needed.
- **Site replies, verbatim:**
  - 200 `{"activated":true}`;
  - 400 `{"error":"bad_request"}`;
  - 401 `{"error":"unauthorized"}`;
  - 404 `{"error":"not_found"}` on a site with no token;
  - 405 for GET (from the router);
  - 409 `{"error":"not_ready"}`;
  - 503 `{"error":"mail_failed"}`.
  - The 404 body is JSON, not empty; 23-32 treats it as retry either way.

**23-22 (dry run):**
- **Before activation:** the organizer cannot sign in, and no welcome mail exists.
- **After the first payment:** exactly one welcome mail arrives, with no "account activated" notice beside it. `drush state:get localnodes.organizer_activated` is set.
- **The image:** the site must run an image that contains 23-35. An older image sends `complete`, which 23-32 refuses, and has no activation route (23-32 would retry until it gives up).
- **Live check:** confirm on the real image that a `Bearer` Authorization header reaches PHP through Apache. Core's `.htaccess` passes `HTTP_AUTHORIZATION`. A 401 on every live activation would otherwise look like a token mismatch.

**23-21 (runbook):**
- `NUXT_PROVISION_IMAGE_TAG` must name an image built from a fresh3 commit that contains 23-35 (`de67466d` or later), or be empty (latest), before any B-1 sign-up.
- Paid but not activated: `drush state:get localnodes.organizer_activated` is empty, and every redeploy re-sends `ready`. If activation keeps failing with 503, check mail (Resend) first.

**23-23:** Nothing changes for the OpenRouter redeploy proof. The ready re-send comes after the provider flip guard, so a guard read that stops the start-up sends nothing (5l is unchanged and still passes).

**23-37:** A declined or held sign-up's site stays with a blocked organizer and no mail; the teardown needs nothing from the site.

## Self-Check: PASSED
