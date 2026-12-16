# Updates page draft

12 November 2026 · Destination: `docs/hosting/UPDATES.md`. Publish only the text between the public-page markers. The builder tables stay private. Sources were read from `/tmp/rm-edit`, supplied as current hub main; no Git identity check or running-site check was made. Commands below are instructions for a future operator, not commands executed in this writing pass.

<!-- PUBLIC PAGE START -->
# Keeping your site up to date

Keeping a LocalNodes site current takes a checked release, a recoverable backup and a separate update of each site. For a hosted site, these steps belong to the host. For a self-hosted site, they belong to you or your operator. The weekly security check reports problems; an operator still has to make and apply an update.

## 1. Read the security check

The Security advisories workflow runs on Thursdays at 02:00 UTC and can also be started manually. It checks the package versions in `composer.lock`, including Drupal, Open Social and contributed modules. Its workflow is `.github/workflows/security-advisories.yml`; the check itself is `scripts/ci/advisory-check.sh`. The result applies to the repository lock being checked. Track each site's deployed release separately.

Red means an advisory affects a locked package, or the check could not complete its lookup. Read the result to distinguish them. Abandoned packages are reported without failing this check. Accepted advisories are listed under `config.audit.ignore` in `composer.json`, with the reason and the condition for ending each exception. Green allows those exceptions; read them too.

## 2. Prepare a release

In a development checkout, update the affected dependencies and review the changes to `composer.json` and `composer.lock`, including any patches. Keep the lock file with the release so the build installs the reviewed versions. Do not update dependencies inside a running site's container.

Run the advisory check against that lock and inspect the result. Require the release commit's tests to pass. The image workflow, `.github/workflows/build-image.yml`, waits for both test sets, which include access and citation checks using recorded responses and mocks. The scheduled advisory check is separate; it does not block image publication automatically.

The workflow publishes images for main-branch builds, with a commit tag as well as a moving latest tag. The image installs dependencies from the lock file and records its build commit. Record the published commit tag you intend to deploy and retain the previous image for recovery.

## 3. Update one site first

Choose one site to update and check before proceeding to others. Before **each** site's update, record its current image and site identity, then take a fresh backup. Do not rely on last night's copy alone.

With the backup host already configured, run its existing command, replacing `<name>` with that site's configured name:

```sh
localnodes-backup /etc/localnodes-backup/<name>.conf
```

The backup closes the site while copying its database and public and private files. It encrypts the copy and a separate secret record, checks the uploaded objects and records the result. Require a successful exit and an `ok` record for the intended site and capture time. Retain the image/build identity and the secret record. Verify that the copy can be decrypted and restored on an isolated test target. Keep the private decryption key off the site host.

Set `IMAGE_TAG` to the chosen published commit tag. For a self-hosted Compose installation, set it in that site's `.env`; leaving it unset selects latest. From the site's Compose directory, run:

```sh
docker compose pull opensocial && docker compose up -d opensocial
docker compose logs opensocial
```

For a completed installation, startup runs database updates and rebuilds caches before starting the web server. An unfinished installation may resume its setup. Failure to load a nonempty database is a reason to investigate; never erase its volumes to make an update start.

Check the running image, startup errors and site health. Sign in as an ordinary member, open a group page and download an attachment. Check that private content remains closed to a nonmember. Search for a known page; where the assistant is enabled, ask a controlled question and open its source. Check the background worker for failures. Record the result before updating another site.

## 4. Recover if the update fails

Keep the affected site closed while deciding how to recover. Returning `IMAGE_TAG` to the previous published tag and redeploying restores earlier code. It does not reverse database updates. If the database has changed incompatibly, recover the matching pre-update database and files with that image before admitting members again.

The nightly-backup restore tool is `scripts/backup/restore-site.sh`. Run it from the operator's own machine, following its usage instructions, with the registered target, storage configuration, selected backup set and private decryption key. It checks the set and site identities before replacing data. It empties search indexes; the worker then rebuilds them. A failure after replacement begins leaves the site closed. Follow its recovery instructions before lifting that pause.

Restoring replaces the database and files with the selected copy. Posts, edits, uploads, memberships, settings and other saved changes after that capture are lost, including changes between the backup and deployment. An earlier image alone does not discard those records, but may be incompatible with them.

## 5. A current limit

Changes to the settings defaults shipped with LocalNodes do not automatically reach an already installed site. Those defaults are applied when modules are installed. Startup updates the database and caches without importing the shipped configuration. A release that needs existing settings changed therefore needs explicit, tested instructions for that change as well as its new image.
<!-- PUBLIC PAGE END -->

## Builder evidence — keep out of the public page

All source paths below are relative to **`/tmp/rm-edit`**, read **2026-11-12**. File/line references establish the source and supported syntax, not successful deployment, backup, restore or ongoing service delivery. No response-time promise is supplied.

### Public commands and paths

Every path and command in the public page is covered below. `IMAGE_TAG`, `config.audit.ignore` and `ok` are settings/result identifiers, not additional file paths. The angle-bracket name in the backup command is a placeholder from source, not something to paste literally. No environment file was opened.

| Public command, path or behavior | Source file and line | Meaning / publication check |
|---|---|---|
| `composer.lock`; `.github/workflows/security-advisories.yml`; `scripts/ci/advisory-check.sh` | `.github/workflows/security-advisories.yml:3`, `:5`, `:17`, `:18`, `:53`, `:74` | Weekly Thursday 02:00 UTC and manual check. Default/manual selection is not an audit of every site's running image. The workflow path is the file read. |
| Red, green and abandoned-package wording | `scripts/ci/advisory-check.sh:8`–12, `:23`–31 | Nonzero covers advisories or failed lookup. Green permits ignored advisories; abandoned packages report only. No green-means-no-vulnerabilities promise. |
| `composer.json`; `config.audit.ignore` | `composer.json:152`–156 | Current exceptions are `SA-CONTRIB-2026-236` (bootstrap constrained by Open Social, ends when Open Social moves) and `SA-CONTRIB-2026-219` (gin constrained by Open Social, same ending condition). Public page points to the list rather than duplicating a list that will change. |
| Exact dependency-update command | **UNVERIFIED** — no operator release-update command established in the named sources | Public page describes updating/reviewing dependencies and the lock. No guessed Composer update command or package constraints. |
| `.github/workflows/build-image.yml`; two blocking test sets | `.github/workflows/build-image.yml:25`–29, `:61`–74; `scripts/ci/phase22-evals.sh:4`–8, `:46`–67 | Build needs both test jobs. They use fixtures/mocks, not evidence of live provider behavior. No internal test-set identifiers appear in public prose. |
| Advisory check separate from image gate | `.github/workflows/security-advisories.yml:33`; `.github/workflows/build-image.yml:74` | The image job depends on the test job, not the separate advisory workflow. Require an operator to inspect both for the release. |
| Commit-tagged image, moving latest, locked dependencies, recorded build commit | `.github/workflows/build-image.yml:95`–113; `docker/Dockerfile:29`–36, `:162`–167 | Commit tag from image metadata; Compose source calls it a sha7 tag. A tag is not an immutable registry digest. Retain the actual old image as well as its recorded identity; source does not establish a registry-retention guarantee. |
| `localnodes-backup /etc/localnodes-backup/<name>.conf` | `scripts/backup/install-backup-host.sh:64`, `:72`–73; `scripts/backup/nightly-backup.sh:5`, `:17`–41 | Exact installed alias and invocation. Existing per-site configuration, storage, public key and expiry rule are prerequisites; this page does not claim a fresh self-host installation has nightly backups enabled. Backup status `ok` includes storage checks, not a successful restore rehearsal. |
| Backup capture, encryption, identity, secret record, checked upload | `scripts/backup/nightly-backup.sh:144`–161, `:169`–197; `scripts/backup/backup-lib.sh:80`–93; `html/modules/custom/localnodes_platform/src/Drush/Commands/SiteBackupCommands.php:114`–119 | Database/files copied while paused; checksum verified; record includes image/build/site/capture data. Uploaded objects' size and checksum metadata are read back. This is not a full decrypt-and-restore check. |
| Pre-update backup verification/rehearsal command | **UNVERIFIED** — no single non-destructive verification command found | Public prose requires a successful stored result and a decrypt/restore rehearsal on an isolated target. Builder must validate target isolation and restoration before publishing this as an executable routine. Source restore supports a replacement target through its registry, `scripts/backup/restore-site.sh:17`–25. Do not run it against the live site as a verification shortcut. |
| `IMAGE_TAG`; `.env` | `docker-compose.yaml:3`; `docs/SELF-HOST.md:36`; `html/modules/custom/localnodes_platform/export/RESTORE.md:50`–56 | Site-specific interpolation selects the published tag; unset means latest. `.env` path comes from the guide, not a secrets read. No hosting-panel instruction. |
| `docker compose pull opensocial && docker compose up -d opensocial` | `docs/SELF-HOST.md:208` | Exact existing update command, after recording old image, taking/checking backup and selecting new tag. No invented deployment wrapper. |
| `docker compose logs opensocial` | `docs/SELF-HOST.md:205` | Exact log command. Inspect the current startup, not merely an older successful log entry. |
| Installed startup and refusal to overwrite a nonempty database | `docker/entrypoint.sh:455`–483, `:508`–529, `:655` | Completed installation runs updatedb and cache rebuild; missing completion marker takes the resume path. Source refuses fresh install over a nonempty database it cannot bootstrap. No delete-volumes recovery instruction. |
| After-update site checks | `docker-compose.yaml:113`–118; `html/modules/custom/localnodes_platform/export/RESTORE.md:132`–139; `scripts/ops/smoke-instance.sh:18`–36; `docker/worker-loop.sh:8`–12, `:32`–34 | Existing health check covers internal login HTTP only. Browser checks cover member sign-in/access/download/search. Anonymous smoke supports search/assistant checks but cannot establish private-group isolation or normal-member sign-in. |
| `scripts/backup/restore-site.sh`; target, storage, set and key arguments | `scripts/backup/restore-site.sh:5`–39, `:60`–74, `:122`–156, `:220`–261 | Actual source file and documented arguments. Runs on operator machine, using Docker over SSH. Verifies site/archive checksums, replaces database/files, applies updates/cache rebuild, clears search, releases its pause on success. Private key stays off the app host. Public page uses description rather than an invented filled-in command. |
| Coordinated image-and-data rollback command | **UNVERIFIED** — no complete rollback command or tested orchestration found | Compose selects an earlier code image; restore replaces data. Build lane must validate the closed-site order and code/database compatibility. Restore itself releases its pause on success; validate the image/data pair before that release, or retain an independent access restriction. Do not imply image selection and restoration form an atomic command. |
| Restore loss and failure behavior | `scripts/backup/restore-site.sh:187`–200, `:220`–238, `:243`–262; `html/modules/custom/localnodes_platform/export/RESTORE.md:9`–11 | Replaces database and public/private files; loses later saved changes. Search is cleared and rebuilt rather than restored. Do not lift the pause on a half-loaded site. This page concerns site records, not undoing external payments or emails already sent. |
| Settings-default limit | `docker/entrypoint.sh:522`–529; `CLAUDE.md:16`–30; `docker/Dockerfile:35`–42 | Database update/cache rebuild without configuration import; install defaults do not reapply to modules already installed. Existing startup has explicit optional-module/provider branches; the paragraph does not claim all environment-driven behavior is fixed forever. No invented automatic settings migration. |

### Proposed after-update check script — source-supported pieces and gaps

The build lane writes this script; **none was written or run here**. Commands are existing source forms or supported parameter templates. Where a complete check has no established command, the row says **UNVERIFIED** and describes the assertion instead. Internal names in this table are private evidence, not public wording. Use controlled sample content; never log member passages, sign-in links or credentials.

| Check, one per line | Command expected / gap | Source and required assertion |
|---|---|---|
| Running image matches selected release | `"$DOCKER_BIN" inspect --format '{{.Config.Image}}' "$APP"`; `"$DOCKER_BIN" inspect --format '{{.Image}}' "$APP"` | `scripts/backup/nightly-backup.sh:169`–170. Existing variable forms; script must supply the intended container and compare with selected/recorded image. No secret-bearing full inspect output. |
| Drupal bootstraps | `$DRUSH status --field=bootstrap` | `docker/entrypoint.sh:458`, command definition `:29`. Require Successful and a successful invocation; not proof of member access. |
| Startup completed without update errors | `docker compose logs opensocial` | `docs/SELF-HOST.md:205`; `docker/entrypoint.sh:528`–529, `:655`. Need a current-start boundary and failure interpretation; an all-history grep for Starting Apache would be inadequate. Automated parser **UNVERIFIED**. |
| No pending database updates remain after startup | **UNVERIFIED** — no read-only pending-update status command established in the named sources | Startup applies updates at `docker/entrypoint.sh:528`; bundled restore docs show an additional mutating `drush updatedb -y` at `html/modules/custom/localnodes_platform/export/RESTORE.md:108`, not a read-only assertion. Builder must supply the status check or retain a documented manual verification. |
| Internal login endpoint responds | `curl -sf -o /dev/null http://localhost/user/login` | `docker-compose.yaml:114`. Run inside app container; external HTTPS still needs its own check. Source-supplied internal endpoint, not a server name. |
| External HTTPS, public search hit and miss | `./scripts/ops/smoke-instance.sh <host> <word> <expect> --no-chat` | Supported parameter template from `scripts/ops/smoke-instance.sh:5`–12, `:47`, `:60`–69, `:133`–146. Choose an existing public sample word/title; replace placeholders. Anonymous checks only; script requires the assistant block settings on home even with no chat, so feature-off sites need a builder adjustment. |
| Enabled assistant answers with a source | `./scripts/ops/smoke-instance.sh <host> <word> <expect>` | Same supported parameters; `scripts/ops/smoke-instance.sh:24`–36, `:149` onward. Makes a real provider request and consumes quota. Existing script asks about events, independent of the search fixture; prepare a readable event sample. It checks a Sources link, not the passage's correctness; separate assertion required. Skip for feature-off sites. |
| Ordinary member signs in | **UNVERIFIED** — no reusable normal-member session check command found | Manual requirement in `html/modules/custom/localnodes_platform/export/RESTORE.md:136`. Builder supplies a controlled account/session check; administrator one-time login does not establish this. |
| Group member can read and download | **UNVERIFIED** — no complete member-session page/attachment command found | `html/modules/custom/localnodes_platform/export/RESTORE.md:137`–138. Builder supplies controlled page/file fixtures and asserts both readability and correct file contents. |
| Nonmember cannot read private records or retrieve them through search/assistant | **UNVERIFIED** — no complete live cross-group check command found | Page exclusion requirement at `html/modules/custom/localnodes_platform/export/RESTORE.md:137`; fixture-based CI coverage in `scripts/ci/phase22-evals.sh:48`–60. Builder supplies member/nonmember sessions and checks page, file and retrieval boundaries; anonymous smoke is insufficient. |
| Worker continues without repeated command failures | `docker compose logs opensocial` | `docs/SELF-HOST.md:205`; `docker/worker-loop.sh:32`–34, `:63`–77; startup at `docker/entrypoint.sh:648`. Require a fresh pass with successful command exit codes; HTTP alone cannot show worker health. Automated recency/failure parser **UNVERIFIED**. |

### Collection conditions

One writing pass only. Before moving the public page to its destination, the build lane must run the routine on a disposable installed site, including a checked backup, an update, the post-update checks and recovery to the matching earlier image/data. It must resolve the UNVERIFIED operations above or keep them as explicit manual procedures. This draft does not establish a complete post-update script, a dependency-update command, an advisory-to-deployment automatic gate, a restore rehearsal or coordinated rollback success.

The supplied `docs/` contains the self-host and site-export guides; no separate nightly-backup operator guide was found there. The backup/restore scripts' own usage comments, installer instructions and bundled export `RESTORE.md` supplied the available documentation. The bundled export guide concerns a new restore target and is not pasted here as an in-place rollback command. No outside pages were read. No public deployment, application run, dependency installation, backup, restore, code/config edit, commit or independent-model review is claimed.
