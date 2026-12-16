---
phase: 23-self-serve-onboarding
plan: 12
subsystem: infra
status: complete
completed: 2026-11-08
tags: [entrypoint, bash, drush, provisioning-callbacks, exit-trap, contract-test]

requires:
  - phase: 23-04
    provides: "drush localnodes:organizer-welcome (account and branded welcome mail inside Drupal) and the site:install argument that stops the early update-status mail"
  - phase: 23-08
    provides: "PROVISION_ID, PROVISION_ATTEMPT and PROVISION_CALLBACK_TOKEN in the container env; the shared callback secret is gone from it"
  - phase: 23-09
    provides: "drush localnodes:topic-types (page types from LOCALNODES_TOPIC_TYPES)"
provides:
  - "docker/entrypoint.sh: token-authenticated callbacks (send_callback, provision_callback, fail_callback), the two Drupal triggers, FAIL_REASON, RUN_KIND and an EXIT trap that sends one failed callback"
  - "scripts/ops/tests/install-resume.test.sh: 92 contract checks for order, no sign-in address, no address or token in logs, token header, exit status, and every failure reason"
affects: [23-14, 23-20, 23-22, 23-25]

requirements-completed: [ONB-01, ONB-02, ONB-06]

actuals:
  tokens: 11500      # chars/4 over the diff of the four code commits (about 46,000 chars), SUMMARY excluded
  tasks: 2
  commits: 4         # MEASURED: git rev-list --count 0d1fd4e..HEAD at SUMMARY write; the SUMMARY commit follows this file
plan_head_before: 0d1fd4eb969ff7de5a650ddb7e611613e700059c
plan_head_after: 3ffc9460db4caf7cfb084a60e6af3156a7d147fb

tech-stack:
  added: []
  patterns:
    - "Callback body built by php json_encode with values passed through the environment, not the code string (jq is not in the runtime image)"
    - "FAIL_REASON set before a fatal step and reset after; one EXIT trap reads it; RUN_KIND gates it to fresh and resume runs"
    - "complete is sent after the install marker is written, and the trap stays quiet once complete has gone out"

key-files:
  created: []
  modified:
    - docker/entrypoint.sh
    - scripts/ops/tests/install-resume.test.sh
    - scripts/ops/tests/provision-workflow.test.sh
    - .planning/WINDOWS.md

key-decisions:
  - "The callback body is built with php, not jq: the runtime image installs no jq, so a jq body would have passed the host test and sent nothing in production. php is always in the image and the entrypoint already evaluates PHP through drush"
  - "complete is sent after the install marker is written (not right after the welcome command), also on a resume where the welcome had already gone out, and a COMPLETE_SENT flag keeps the trap from sending failed after complete"
  - "localnodes:topic-types failing has no code of its own in the closed 14-code reason table, so it reports install_failed ('We couldn't finish installing your site.')"
  - "A missing or empty ORGANIZER_NAME is not defaulted in bash (the old entrypoint said 'Community'): the command exits 1 naming the variable, the run reports organizer_failed, and the provisioning workflow always sets it from the site name"
  - "The pre-marker 'adoption' of an existing organizer account is dropped with the old block: the Drupal command owns the already-sent check through the same state key"
  - "A state read that fails at the very start (before the path is decided) sends no callback; the container restarts and the workflow's health deadline stays the authority"

patterns-established:
  - "Entrypoint callbacks: silent unless URL, id, attempt (digits) and token are all set; a failed POST is a warning; the answer is never logged (-o /dev/null)"
---

# Phase 23 Plan 12: Entrypoint hands the welcome mail and page types to Drupal, and reports failures safely

**The container start-up script no longer makes, prints, sends or mails a sign-in address, and no line of it names the organizer's address. After `drush en localnodes_platform` it runs two Drupal commands (page types, then the welcome mail), sends two progress callbacks and a closing one that carry the site address and nothing secret, and an EXIT trap sends one coded `failed` callback when a fresh install or resume dies.**

## Precondition, recorded

Run from `/home/dev/Code/localnodes/fresh3-p23` before any edit. Both parts held:

- Merged-tree check: `scripts/ops/tests/provision-workflow.test.sh` exists, `html/modules/custom/localnodes_import` exists, `.github/workflows/provision-instance.yml` contains `gemini_key_tier`.
- Hand-off check: `localnodes:topic-types` is in `OrganizerCommands.php`, `PROVISION_CALLBACK_TOKEN` is in `docker-compose.yaml`, and `scripts/ops/tests/install-resume.test.sh` exists.

The commit guard allowed `main` (`git.base-branch --is-protected` returned false; `allow_default_branch_commits` is true in the project config).

## What was built

**Task 1 (tracer): callbacks on the token, the two Drupal triggers, nothing leaked.**

- `provision_callback STATUS` and `fail_callback REASON` share `send_callback`. It sends only when `PROVISION_CALLBACK_URL`, `PROVISION_ID`, `PROVISION_ATTEMPT` and `PROVISION_CALLBACK_TOKEN` are all set, and skips with a warning when the attempt is not digits. The body is `{provision_id, attempt (a number), status, [reason], [site_url], source: "site"}`. Progress callbacks carry `site_url`; a failure carries `reason` and no `site_url`. The `Authorization: Bearer` header carries the per-provision token. A failed POST prints `Warning: <status> callback failed (non-fatal)` and the install goes on. The sign-up app's answer is not logged (`-o /dev/null`), and a 15 second limit stops a dead sign-up app from holding the install.
- After `drush en localnodes_platform`, `drush cr` runs `$DRUSH localnodes:topic-types`. Further down, when `ORGANIZER_EMAIL` is set and the `organizer_mail_sent` marker is not, it sends `creating_user` then runs `$DRUSH localnodes:organizer-welcome`. A non-zero exit stops the run (`set -e`), so the container restarts and resumes. `complete` follows after the install marker is written.
- Removed: `welcome_login_url` and its `drush uli`, `send_welcome_email` (the Resend curl, its idempotency key and 23-hour window), `retry_pending_welcome` (and its call on the redeploy path), and the organizer count, adoption and `user:create` block. Every echo of the organizer address and every sign-in line went with them.
- `site:install` now carries `install_configure_form.enable_update_status_emails=NULL` (the 23-04 hand-off).

**Task 2: one safe failed callback.**

- `FAIL_REASON` defaults to `install_failed`. It becomes `db_not_empty` right before the not-empty-database refusal, `platform_enable_failed` around `drush en localnodes_platform`, and `organizer_failed` around `localnodes:organizer-welcome`, and is put back afterwards.
- `RUN_KIND` is `fresh` at the top of the not-installed branch (before the database checks), `resume` in the no-marker branch, `redeploy` in the existing-install branch.
- `trap on_exit EXIT` sends `fail_callback "$FAIL_REASON"` once, only when the status is non-zero, `RUN_KIND` is fresh or resume, and `complete` has not been sent. It then exits with the original status. A redeploy failure, or a stop before the path is decided, sends nothing. The success path ends in `exec apache2-foreground`, which replaces the shell, so the trap never fires there.

## Hand-offs applied

- **23-04:** the `site:install` argument is in, with a stub assertion that the argv contains it. WINDOWS.md row 40 is marked fixed (`gsd-tools windows fixed 40`). Empty `ORGANIZER_NAME`: decided strict, see below. A reserved-domain organizer address makes the command exit 1, so the run reports `organizer_failed` on every start; real organizers do not use reserved domains.
- **23-08:** the entrypoint no longer reads `PROVISION_CALLBACK_SECRET` or `STRIPE_SESSION_ID`; it reads `PROVISION_ID`, `PROVISION_ATTEMPT` and `PROVISION_CALLBACK_TOKEN`.
- **23-09:** `localnodes:topic-types` runs after the enable and cache rebuild and before the organizer step; a non-zero exit stops the run and reports `install_failed`.

## Test evidence

- Test-first: the stubs and the Task 1 cases were written first and ran red (49 passed, 24 failed); they went green after the entrypoint change (73 passed, 0 failed). The Task 2 cases were then added and ran red (11 failed), and went green after the trap (92 passed, 0 failed). The tracer gate (automated-only verify, end-of-phase mode) re-ran green on the committed tree: tracer verified end to end, expanding.
- `bash scripts/ops/tests/install-resume.test.sh`: passed 92, failed 0. `bash scripts/ops/tests/compose-env.test.sh`: passed 83, failed 0. `bash scripts/ops/tests/provision-workflow.test.sh`: passed 183, failed 0 (after the fix under Deviations).
- Acceptance: non-comment lines matching `\buli\b`: 0 (baseline 4); `login_url|Login URL`: 0 (baseline 6); `echo .*ORGANIZER_EMAIL`: 0 (baseline 3); `localnodes:organizer-welcome` in the entrypoint: 1 or more (baseline 0); `trap .* EXIT` is present and the four reason codes each appear.
- Mutation checks, each restored afterwards: removing the `complete` guard fails the "stop after complete" case; letting the trap fire on `redeploy` fails the "redeploy fails" case; renaming the `organizer_failed` reason fails the welcome case.
- What the contract cases cover: the order `site:install`, `en`, `topic-types`, `creating_user`, `organizer-welcome`, `complete`; the body keys exactly; attempt as a number; the token in every Authorization header; no login, reset, one-time, password or mail text in any body; no organizer address, token, `/user/reset` or `Login URL` in the log; silence for each missing callback variable and for a non-numeric attempt; a failing callback never stops the install; a resume after the welcome sends no second welcome but sends `complete` again; failure of each step with the right single reason, the original exit status kept (also when the callback itself fails); no free-text error field.
- **Lane run, fresh install (fresh3-p23, DDEV):** with a temporary, gitignored `settings.local.php` that put the production sendmail transport back so an early mail would show as an error, `drush site:install social ... install_configure_form.enable_update_status_emails=NULL -y` finished in about 61 seconds: 0 log lines matching `sendmail|Unable to send e-?mail|Error sending email`, and Mailpit held 0 messages. I deleted the local settings file, then ran `drush en localnodes_platform`, `drush cr`, `localnodes:topic-types` (with a two-name list: "Added 2 page types.") and `localnodes:organizer-welcome` twice with a fictional non-reserved address: "Welcome mail sent." then "Welcome mail already sent." (both exit 0), exactly one Mailpit message ("Welcome to LocalNodes"), and no address or reset link in the captured output. `git status` after the run shows `html/sites/default/settings.php` untouched (D-23).
- **Real curl and a local fake listener:** the extracted `send_callback` was run with real curl and php against a throwaway local HTTP listener. The listener saw `Bearer <token>`, `application/json` and `{"provision_id":"...","attempt":2,"status":"complete","site_url":"https://x.localnodes.test","source":"site"}`, then `{"provision_id":"...","attempt":2,"status":"failed","reason":"organizer_failed","source":"site"}`. The function printed nothing to the console. No real sign-up app, Coolify, GitHub or Stripe was called.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] The callback body is built with php, not `jq -n`**
- **Found during:** Task 1, reading `docker/Dockerfile`
- **Issue:** the runtime stage installs `mariadb-client netcat-openbsd curl` and no `jq`. The plan's `jq -n` would pass the contract test (the host has jq) and send an empty body from a real container.
- **Fix:** `php -r` with `json_encode`, values passed through the environment. php is always in the image and the entrypoint already evaluates PHP. No Dockerfile edit.
- **Files modified:** `docker/entrypoint.sh`
- **Commit:** e310bec

**2. [Rule 1 - Bug] A check in `provision-workflow.test.sh` asserted code this plan deletes**
- **Found during:** final run of the other bash contract tests
- **Issue:** "welcome mail sender reads MAIL_FROM" grepped the entrypoint for the Resend curl's `From` line. The entrypoint no longer sends the mail; the sender is now the site mail, which the next check ("site mail (system.site) reads MAIL_FROM") already covers.
- **Fix:** removed that one check and left a comment. The file is not in the plan's `files_modified`.
- **Files modified:** `scripts/ops/tests/provision-workflow.test.sh`
- **Commit:** 3ffc946

**3. [Rule 2 - Missing critical] `complete` after the install marker, and no failed after complete**
- **Found during:** Task 2 design
- **Issue:** the plan sends `complete` right after the welcome. A later failure (the closing `drush cr`, the permission fix) would then send `failed` after `complete`, and 23-14 would mark a finished site as provisionally failed. A resume after the welcome had also never sent `complete` at all.
- **Fix:** `complete` is sent after the install marker is written, also on the skipped-welcome path, and `COMPLETE_SENT` keeps the trap quiet afterwards. The order the plan states still holds for every step that matters (`creating_user`, welcome command, `complete`).
- **Files modified:** `docker/entrypoint.sh`
- **Commit:** e310bec, 367f0dd

**4. [Rule 2 - Missing critical] The answer to a callback is not logged**
- **Found during:** the real-curl check with the fake listener
- **Issue:** `curl -s` printed the sign-up app's response body into the container log.
- **Fix:** `-o /dev/null`.
- **Commit:** a8e820e

**Total deviations:** 4 auto-fixed (1 blocking, 1 bug, 2 missing critical). **Impact:** none on the plan's goal; the plan's acceptance greps and checks hold.

## Decisions to be aware of

- **Empty `ORGANIZER_NAME` (23-04 hand-off):** strict. `docker-compose.yaml` still defaults it to empty and the old entrypoint said "Community"; the entrypoint no longer defaults it. The command exits 1 naming the variable and the run reports `organizer_failed`. The provisioning workflow sets it from the site name for every sign-up (`update_env "ORGANIZER_NAME" "$SITE_NAME"`), so only a hand-run with an organizer address and no name hits this.
- **Existing organizer account before the markers:** the old entrypoint adopted it and sent no second mail. That branch is gone; on a resume of such a site the Drupal command would reuse the account and send one welcome mail. No such site is in use: instances are throwaway and sign-up sites are new.
- **Restart loop:** a failing `localnodes:organizer-welcome` (for example a reserved-domain address) or a bad page-type list stops the run on every start and sends a provisional `failed` each time, as the plan asks. The workflow's health deadline (10 minutes) remains the authority that ends the attempt.
- **Container stopped by a signal:** bash runs the EXIT trap on SIGTERM too, so a container stopped mid-install sends one provisional `failed` (`install_failed`, or the current step's code). A later `complete` for the same attempt wins (23-14).

## Notes for later plans

- **23-14 / 23-25 (callback handler and endpoints):** the site sends `source: "site"` and `attempt` as a JSON number. Status values from the entrypoint: `creating_user`, `complete`, `failed`. `reason` is one of `install_failed`, `db_not_empty`, `platform_enable_failed`, `organizer_failed`. `failed` carries no `site_url`.
- **23-20 (reason sentences):** `install_failed` also covers a failed page-types step, so its sentence ("We couldn't finish installing your site.") fits both.
- **Not mine, left alone:** `docker-compose.yaml` still lists `STRIPE_SESSION_ID` (nothing reads it any more) and a comment that says `RESEND_API_KEY` feeds "the welcome mail (entrypoint)"; the key now feeds only the SMTP transport. Both are the compose file's owner's to tidy.
- **Not verified:** a real container run of the built image on Coolify. The lane proof covers Drupal's side (install, page types, welcome mail, no early sendmail error); the contract test covers the script with stubs; the callback function was exercised against a local listener. The production proof is a fresh sign-up's container log after the next image build.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register. T-23-38 (sign-in address): none made, printed or sent, negative greps at 0 and tested. T-23-39 (organizer email in logs): every echo removed, tested on the log. T-23-40 (spoofing): callbacks use only the per-provision token. T-23-SC: no package added.

## Self-Check: PASSED

- Files: `docker/entrypoint.sh`, `scripts/ops/tests/install-resume.test.sh`, `scripts/ops/tests/provision-workflow.test.sh` exist and are committed; `.planning/WINDOWS.md` carries the row 40 change, committed with this SUMMARY.
- Commits: e310bec, 367f0dd, a8e820e and 3ffc946 are ancestors of HEAD; `git rev-list --count 0d1fd4e..HEAD` was 4 at the time of writing (the SUMMARY commit follows).
- `.planning/workstreams/v4/STATE.md`, `.planning/workstreams/v4/ROADMAP.md`, `.planning/workstreams/v4/REQUIREMENTS.md` and `.planning/config.json` were not edited or staged by this plan; nothing was pushed; the temporary `settings.local.php` is deleted; no DDEV project other than fresh3-p23 was touched.
