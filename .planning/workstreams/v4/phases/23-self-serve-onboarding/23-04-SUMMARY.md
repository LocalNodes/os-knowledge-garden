---
phase: 23-self-serve-onboarding
plan: 04
subsystem: onboarding-mail
status: complete
completed: 2026-11-08
tags: [drush, symfony-mailer, email-builder, kernel-test, sendmail, update-module]

requires:
  - phase: 22.1-localnodes-brand-design-system (plan 07)
    provides: "email--localnodes.html.twig wrapper, the Kernel mail set-up (stub theme, symfony_mailer_test), the Welcome to [site:name] subject wording"
  - phase: 22.2 (Open Social 13.1)
    provides: "the merged tree this plan's precondition checks"
provides:
  - "drush localnodes:organizer-welcome (alias ln-organizer-welcome): creates the organizer with the sitemanager role and sends one LocalNodes welcome mail from inside Drupal"
  - "OrganizerWelcomeEmailBuilder: symfony_mailer builder, type localnodes_platform, sub-type organizer_welcome, with the one-time sign-in button built inside the mail body"
  - "localnodes-organizer-welcome.html.twig: the mail body, in the words of the UI-SPEC Mail copy table"
  - "OrganizerWelcomeTest (group phase23, 11 tests)"
  - "The named source of the early sendmail error and its one-argument fix, handed to 23-12"
affects: [23-12]

requirements-completed: [ONB-01]

actuals:
  tokens: 5000       # chars/4 over the 6 files changed in the feat commit plus the SUMMARY (about 20,000 chars)
  tasks: 2
  commits: 1         # MEASURED: git rev-list --count 3999fac..HEAD at SUMMARY write; the SUMMARY commit follows this file
plan_head_before: 3999fac54fdad9a2bd5c91a8bfdd8fae2d82bb2e
plan_head_after: 3afeaf0a19061590c4560bddea3186245771bae0

key-files:
  created:
    - html/modules/custom/localnodes_platform/src/Drush/Commands/OrganizerCommands.php
    - html/modules/custom/localnodes_platform/src/Plugin/EmailBuilder/OrganizerWelcomeEmailBuilder.php
    - html/modules/custom/localnodes_platform/templates/email/localnodes-organizer-welcome.html.twig
    - html/modules/custom/localnodes_platform/tests/src/Kernel/OrganizerWelcomeTest.php
  modified:
    - html/modules/custom/localnodes_platform/drush.services.yml
    - html/modules/custom/localnodes_platform/localnodes_platform.module

key-decisions:
  - "The early sendmail error is core's Update module mailing the admin (module update, key status_notify) during site:install's own cron run, before localnodes_platform exists. No module hook can reach it. The fix is the site:install argument install_configure_form.enable_update_status_emails=NULL, handed to 23-12 because this plan may not edit docker/entrypoint.sh"
  - "The command's exit code is its return value (0 or 1) and it prints fixed sentences only, so a Kernel test can run it without booting Drush"
  - "An account that already exists for the address is reused as it is: no role is added to it (T-23-14)"
  - "The greeting 'Hi <name>,' is not in the builder's body: social_swiftmail's preprocess already prints it for the account the mail goes to, and a second one would double it"
---

# Phase 23 Plan 04: Organizer welcome mail in Drupal, and the sendmail error found

**One Drupal command now creates the organizer and sends the branded welcome mail, with a sign-in button that exists only inside the mail. The early "sendmail before the SMTP transport" error is traced to core's update-status mail during `site:install`; its fix is one install argument, handed to 23-12.**

## Precondition, recorded

Run from `/home/dev/Code/localnodes/fresh3-p23` before any task work. All five parts held: `scripts/ops/tests/provision-workflow.test.sh` exists; `html/modules/custom/localnodes_import` exists; `provision-instance.yml` has `gemini_key_tier`; `templates/email/email--localnodes.html.twig` exists (22.1-07); `composer.lock` has `goalgorilla/open_social` at 13.1.x. The lane is DDEV project `fresh3-p23`.

## What was built

**Task 1 (tracer): the command, the builder, the test.**

- `OrganizerCommands::organizerWelcome()` is `localnodes:organizer-welcome`. It reads `ORGANIZER_EMAIL` and `ORGANIZER_NAME`. A missing or empty variable, or an address that is not valid, stops it with exit 1 and a sentence that names the variable, never its value. If the state key `localnodes.install_step.organizer_mail_sent` is set it prints "Welcome mail already sent." and exits 0. Otherwise it loads the user by exact address or creates one: active, random password, role `sitemanager` only, user name "‹ORGANIZER_NAME› Admin" (the name the entrypoint used), characters Drupal refuses are dropped, and " 2", " 3" and so on on a clash. It sets `localnodes.install_step.organizer_account` before creating the account, as the entrypoint did. It then sends the mail through the `email_factory` service. A true result sets the sent marker (a UTC time) and prints "Welcome mail sent."; anything else prints "Welcome mail not sent." and exits 1, with the marker unset so the next start retries.
- `OrganizerWelcomeEmailBuilder` (`@EmailBuilder`, id `localnodes_platform`, sub-type `organizer_welcome`) addresses the mail to the account, sets the subject "Welcome to ‹community name›", and in `preRender` sets a render array for the new `localnodes_organizer_welcome` theme hook. The sign-in link comes from `user_pass_reset_url()` there and appears only as the button's `href`.
- `localnodes-organizer-welcome.html.twig` holds the UI-SPEC Mail copy words: "Your community's site is ready.", "Use the button to set your password and sign in. The button works once.", the button "Set my password", the heading "Your first three steps", the three steps, and "Read the organizer guide" linking to the site's `/guide`. The button markup is the `.btn .btn-primary` shape the 22.1-07 wrapper already styles, so colours stay in the token file. The steps list carries an inline `list-style: decimal`, because the wrapper sets `ol` to no list marker and the numbers would otherwise vanish.
- The command is the second service in `drush.services.yml`; `localnodes_platform_theme()` registers the body hook. `ddev drush list` shows the command after a cache rebuild.

**Task 2: the sendmail error, found at its source.** No code in this plan changes for it. The finding and the fix are below.

## The sendmail error: module, key, evidence, fix

**Which mail.** Module `update`, key `status_notify`: core's "New release(s) available for ‹site›" notice (`core/modules/update/update.module:390`), sent to the admin account's address.

**Evidence.** On the lane, Mailpit emptied first, then `drush site:install social ...` run the way the entrypoint runs it:

- After `site:install` and before `drush en localnodes_platform`, Mailpit held exactly one message: subject "New release(s) available for Open Social", from and to `admin@example.com` (the `--account-mail` default), at 20:39:05 local time. The same message appeared on two earlier installs of this lane (17:55 and 20:37).
- After `drush en localnodes_platform`, Mailpit still held that one message and nothing more. So the welcome mail is not the source, and nothing in `localnodes_platform` sends mail at enable time.
- Mechanism: `install_finished()` runs cron (`core/includes/install.core.inc` line 1897, the call under "Run cron to populate update status tables"); `update_cron()` then calls the status-notice sender, because the installer form wrote the admin's address into `update.settings` `notification.emails`. On the fresh lane install that key held `admin@example.com`.
- `watchdog:show --type=mail` could not be used: dblog is enabled only by `drush en localnodes_platform`, so nothing is logged during `site:install`, and on the lane the type `mail` does not exist yet. Mailpit stands in for the watchdog here. The same row in watchdog would have shown nothing for the early mail on production too, which is why the error appears only in the container's console output.

**Why no module hook fixes it.** The mail is sent while `site:install` runs, before `localnodes_platform` is enabled, so a `hook_mail_alter()` in that module does not exist yet. That is the plan's case (b), so I did not touch `localnodes_platform.module` for it.

**The lane could not show the error by default.** `settings.ddev.php` repoints the `sendmail` transport to Mailpit's SMTP port, so the production error never appears on DDEV (the first baseline log had 0 matches). To make the check discriminating, I put a temporary, gitignored `html/sites/default/settings.local.php` on the lane that sets the transport back to `plugin: sendmail` with a command symfony_mailer refuses. I deleted the file afterwards.

- **Red, no fix:** `/tmp/23-04-baseline-red.log` line 22 is `[error]  Error sending email: Unsafe sendmail command /nonexistent/sendmail -bs`, during `site:install`, before `en localnodes_platform`.
- **Green, with the fix:** the same run with the argument `install_configure_form.enable_update_status_emails=NULL` added to `site:install` wrote `/tmp/23-04-fresh-install.log` with 0 lines matching `sendmail|Unable to send e-?mail`; the task's verify command exits 0. Mailpit held 0 messages after the whole install, and `update.settings` `notification.emails` is empty.
- Drush's own help for `site:install` documents this argument for exactly this case ("If your server has no mail transfer agent, this gets rid of an error during installation").

**Hand-off to 23-12 (one argument, no config:set, no env flag).** On the `$DRUSH site:install social ...` line in `docker/entrypoint.sh`, add `install_configure_form.enable_update_status_emails=NULL`. It removes the cause (no admin address on the update notice list) rather than suppressing a send. Nothing is lost: the address defaults to the reserved `admin@example.com`, and the module's `ReservedRecipientFilter` already drops later update notices to it. This plan did not edit `docker/entrypoint.sh` (the lane rules and CLAUDE.md reserve entrypoint wiring for 23-12). A `--kind deviation` row is in `.planning/WINDOWS.md` (id 40) so the open hand-off is visible at ship time; 23-12 should mark it fixed.

**Honest limit.** Until 23-12 lands, a real fresh install on Coolify still logs the error. The lane proof shows the argument removes it; the production proof is a fresh-install log after 23-12.

## Test evidence

- Test-first: `OrganizerWelcomeTest` was run first and failed (class `OrganizerCommands` not found, 11 errors), then the code made it pass.
- `scripts/run-phpunit.sh --filter OrganizerWelcomeTest html/modules/custom/localnodes_platform` (with `DDEV_NETWORK=ddev-fresh3-p23_default` and `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p23-built`): 11 tests, 95 assertions, OK. The whole module suite: 77 tests, 712 assertions, OK.
- What the 11 tests cover: one mail, subject "Welcome to " plus the site name, the `<!-- localnodes-email -->` marker, the stub theme's own wrapper absent, the UI-SPEC words, the greeting names the account, the body holds `/user/reset/` (presence only); the new account is active with `sitemanager` only and the account marker set; the name suffix on a clash; unsafe characters dropped and the name passes Drupal's validation; an existing account reused with no role added; a second run prints "already sent" and captures no mail; output holds neither the address, a part of it, `/user/reset/` nor any `http`; a reserved-domain recipient (the module's filter drops it, so the mailer reports no send) exits 1 and leaves the marker unset; each missing variable exits 1 naming the variable and creating nothing; an invalid address exits 1 without echoing it.
- Mutation checks, each restored afterwards: removing the already-sent guard fails the second-run test and the output test; swapping `sitemanager` for `administrator` fails the role test and the unsafe-characters test.
- Acceptance greps: `localnodes:organizer-welcome` appears 2 times in `OrganizerCommands.php`; `user_pass_reset_url` appears 0 times there (it is only in the builder).
- Live check on the lane after a fresh install (Mailpit, no real mail): the command printed "Welcome mail sent." then, on the second run, "Welcome mail already sent." (both exit 0). Mailpit held one message, subject "Welcome to LocalNodes", with the wrapper marker, a "Hi ..." greeting and a reset link in the body (checked in memory, never printed). I removed the test account and the two state keys afterwards. No real address was used; `RESEND_API_KEY` was never set.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Two files the plan's file list does not name**
- **Found during:** Task 1
- **Issue:** The body of a render-array mail needs a Twig template and a `hook_theme()` entry to put the button markup in a file instead of a PHP string. `localnodes_platform.module` is in the plan's file list; `templates/email/localnodes-organizer-welcome.html.twig` is not.
- **Fix:** Added the template and the `localnodes_organizer_welcome` hook in `localnodes_platform_theme()`.
- **Files modified:** `templates/email/localnodes-organizer-welcome.html.twig`, `localnodes_platform.module`
- **Commit:** 3afeaf0

**2. [Rule 3 - Blocking] The runner defaults to a different DDEV project**
- **Issue:** `scripts/run-phpunit.sh` defaults to network `ddev-fresh3_default`; this lane has none. Same as 22.1-07.
- **Fix:** Ran with `DDEV_NETWORK=ddev-fresh3-p23_default` and `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p23-built`. The script is unchanged.

### Plan vs. finding

**3. Task 2's fix is a hand-off, not code in `localnodes_platform.module`.** The plan's case (b): the mail fires inside `site:install`, out of reach of a module hook. The plan's own acceptance criteria allow this ("or, for case b, a written hand-off to 23-12"). The fix itself was proven on the lane; it needs one argument on one line in `docker/entrypoint.sh`.

## Notes for 23-12

- The command uses the same state keys the entrypoint uses (`organizer_account`, `organizer_mail_sent`). A first-attempt time key (`organizer_mail_first_attempt`) is not used any more: SMTP has no idempotency key, so a lost response could send twice, which is acceptable for a welcome mail (RESEARCH Q7).
- An account that already exists for the address gets the mail but no role change. The old entrypoint added `sitemanager` to such an account on every retry; the command does not. A crash between account creation and the mail leaves a `sitemanager` account (the role is set at creation), so a retry is fine. An account the command did not create keeps whatever roles it had.
- Missing `ORGANIZER_NAME` exits 1. `docker-compose.yaml` defaults it to empty, and the old entrypoint used "Community". The provisioning workflow sets it to the site name, so a provisioned site always has it. The entrypoint should call the command only when `ORGANIZER_EMAIL` is set (as it does today) and treat a non-zero exit as `organizer_failed` (D-17).
- The account's user name is "‹community name› Admin", so the greeting reads "Hi Riverbend Commons Admin,". That is the name the entrypoint already gave the account; changing it is a copy decision for 23-12 or later.
- A reserved-domain organizer address is dropped by the module's filter, so the mailer reports no send and the command exits 1 on every start. Real organizers do not use reserved domains; test runs through Mailpit should use a non-reserved fictional domain such as `mail.localnodes.xyz`.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register. T-23-13 (sign-in link in output) is mitigated and tested; T-23-14 (role) is mitigated and tested: `sitemanager` only, matched by exact address, no role change on an existing account; T-23-SC: no composer change.

## Self-Check: PASSED

- Files: the six files in key-files exist; `/tmp/23-04-fresh-install.log` exists, is non-empty and has 0 sendmail lines.
- Commit: 3afeaf0 is an ancestor of HEAD; `git rev-list --count 3999fac..HEAD` was 1 at the time of writing (the SUMMARY commit follows).
- `.planning/workstreams/v4/STATE.md`, `.planning/workstreams/v4/ROADMAP.md` and `.planning/config.json` were not touched by this plan; nothing was pushed; `docker/entrypoint.sh` is unchanged; the temporary `settings.local.php` is deleted.
