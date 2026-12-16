# Self-host guide, Run A baseline (steps 1 to 5, no AI key, no mail key)

Run date 2026-11-11 (UTC). Recorded, not fixed. Every command pasted from guide steps 1 to 5 worked. The site came up empty and the first sign-in link worked. The two browser actions at the end of step 5 (G:94–95) were not exercised. Two things after sign-in do not work: every create form the admin opens answers HTTP 500 (`/group/add`, `/node/add` and the three content types), and the in-site guide describes a group and a welcome email that do not exist.

`G:n` below means line n of `docs/SELF-HOST.md` in the checkout.

## Environment

| Item | Value |
|---|---|
| Machine | `desktop-dev`, shared. Other Compose projects (DDEV) were running: 6 at T0, 7 at the end. The seventh was started by someone else during the run. None were touched. |
| CPU / arch | 16 cores, `x86_64` |
| Docker server / Compose | 29.9.3 / 5.5.1 |
| git / openssl | 2.43.0 / OpenSSL 3.0.13 |
| Memory at T0 (`free -h` line 2) | total 31Gi, used 13Gi, free 3.6Gi, buff/cache 15Gi, available 17Gi |
| Disk at T0 (`df -h ~/Code`) | 1.2T size, 818G used, 307G free (73%) |
| Load average at T0 / at `up` / at end | 9.91 8.30 7.10 / 9.37 8.81 7.53 / 9.21 8.80 8.05 (busy shared machine) |
| Proof folder / Compose project | `~/Code/localnodes/selfhost-proof` / `selfhost-proof` |
| Public clone HEAD | `fb83ca1ba5fa0404f42d775e57d210c373fff1c7` (committed 2026-11-11T17:05:38Z, "Group governance and gas sponsoring (#63)") |
| Saved Docker registry login on the machine | none (`~/.docker/config.json` does not exist) |
| Image cache before `up` | Warm. `mariadb:11.4`, `qdrant/qdrant:v1.13.2`, `solr:9` and two older tags of the app image were already local. The `latest` app tag was not. |

File hashes in the checkout (sha256):

| File | sha256 | Lines |
|---|---|---|
| `docs/SELF-HOST.md` | `320d6358ceb91d2d075bf0b2a04d4926fb8c17984a6a4f0fff7795c5af3b9a6c` | 155 |
| `docker-compose.yaml` | `2bc24a2f8a6c7259cb47b8e379fac19cdf0bd314ecc96071a0782252579eb95a` | 218 |
| `docker/entrypoint.sh` | `413682e46dff6174c07cefa9952a1ef5d586a2952a93fba9c033fe657bc110f6` | 591 |
| `.env.example` | `99563fc96f80317d7af47615d10a92d6715e2eb7b7fc33d2d06b6010606bf8ec` | 56 |

Match with the audit's source: the audit read hub commit `d500bdb3`. That commit is not in the public clone (the public repo has different history). The same four files at `d500bdb3` in the laptop repo have identical sha256 values, so the audit's line references apply to this run for those four files. Other audited files (`settings.php`, `worker-loop.sh`, `Dockerfile`, module files) were NOT compared.

## Deviations from the guide

1. **Host and URL (instructed).** `SERVICE_FQDN_OPENSOCIAL=selfhost-proof.test`, `SERVICE_URL_OPENSOCIAL=http://selfhost-proof.test:8080`. The name is not in DNS; every request used `curl --resolve selfhost-proof.test:8080:127.0.0.1`.
2. **Port bind (instructed).** `"127.0.0.1:8080:80"` in place of the guide's `"8080:80"` (G:64).
3. **Folder name (instructed).** Cloned into `selfhost-proof`, not the guide's `localnodes` (G:21). The Compose project name follows the folder.
4. **Editor (method).** The guide says `nano .env` (G:41). The four values were written with `sed` anchored on `^KEY=$`. `Proof House` was written unquoted.
5. **Logs (method).** The guide's `docker compose logs -f opensocial` (G:74) was replaced by saving `docker compose logs -t` to a file every 5 seconds and reading marker lines only.
6. **First sign-in (method).** `curl` with a cookie jar instead of a browser. No password was set.
7. **Harness only.** Scripts were piped over ssh, so `docker compose exec -T` was given `< /dev/null`. The first attempt at step 5 lost the rest of its script to this; the link made at 17:54:46Z was opened at 17:55:02Z. No effect on the result.

No file of the checkout was edited. `git status --short` at the end shows only `?? .proof/` and `?? docker-compose.override.yml` (`.env` is git-ignored).

## Timestamps

T0 = 2026-11-11T17:46:32Z. Log-line times come from `docker compose logs -t`; container times from `docker inspect -f '{{.Created}}'`. This was a scripted run, so the minutes before `up` are agent work, not a volunteer's attention time.

| Milestone | UTC | Min from T0 | From `up` |
|---|---|---|---|
| T0, before clone | 17:46:32 | 0.0 | |
| Clone finished (step 1) | 17:46:39 | 0.1 | |
| R01 anonymous manifest check | 17:47:02 | 0.5 | |
| Steps 2 and 3 written and verified | 17:49:34 | 3.0 | |
| `docker compose up -d mariadb solr qdrant opensocial` issued | 17:49:49 | 3.3 | 0:00 |
| Pulls and Solr build finished (containers created) | 17:50:42 | 4.2 | 0:53 |
| Dependencies healthy, app container started; `up -d` returned exit 0 | 17:51:07 | 4.6 | 1:18 |
| Log line `=== FRESH INSTALL ===` | 17:51:08 | 4.6 | 1:19 |
| Log line `=== FRESH INSTALL COMPLETE ===` | 17:54:19 | 7.8 | 4:30 |
| Log line `Starting Apache...` | 17:54:26 | 7.9 | 4:37 |
| First HTTP 200 from `/user/login` (configured Host; 5 s poll) | 17:54:33 | 8.0 | 4:44 |
| Step 5 link generated | 17:54:46 | 8.2 | |
| Step 5 link opened, password page reached | 17:55:02 | 8.5 | |
| R08 restart issued / 200 again | 17:55:58 / 17:56:23 | 9.4 / 9.9 | |
| R09 part two recreate / 200 | 17:56:45 / 17:57:12 | 10.2 / 10.7 | |
| Saved salt restored / 200 | 17:57:24 / 17:57:51 | 10.9 / 11.3 | |
| End of the checks | 17:57:55 | 11.4 | |
| Follow-up reads (full route list, create forms, wrong-host page, log counts) | 18:02:43 | 16.2 | |

The guide says "about ten minutes" (G:77). Measured: 4 min 44 s from `up` to the first 200, on a 16-core machine with a warm cache (15 app layers already local, 16 downloaded, Solr build fully cached). A cold-cache time on a small server is NOT CHECKED.

## Steps 1 to 5 as run

| Step | Result |
|---|---|
| 1. Clone (G:21) | Worked. Public, no login. |
| 2. Settings (G:32–38) | The pasted block worked: `sed` exit 0. `DB_PASSWORD` non-empty yes (32 hex), `DB_ROOT_PASSWORD` non-empty yes (32 hex), `DRUPAL_HASH_SALT` non-empty yes (64 hex); the two passwords differ. `DEMO_MODULE` is `none`: yes. `.env` mode `600`. The four manual values set: yes. Mail and AI keys empty: yes. |
| 3. Port override (G:60–65) | Worked, with the loopback bind. Port 8080 was free. `docker compose port opensocial 80` gives `127.0.0.1:8080`. |
| 4. Start (G:73) | Worked. `up -d` exit 0. Four containers, all healthy. The install part of the log (up to `Starting Apache...`) has no line matching error, warn or fail, and no password line: 16 `[notice]` and 25 `[success]` lines. The only "error" lines in the app log are the later HTTP 500s listed under R07. Anonymous `GET /` is 200 (page title `| Proof House`, the part before the bar is empty). |
| 5. First sign-in (G:88–89) | Worked. `drush user:login` exit 0, one line. Link shape `http://selfhost-proof.test:8080/user/reset/1/<ts>/<token>/login`: plain HTTP, and host and port are right for the site as configured. Opening it: 302 then 200, final path `/user/1/edit` (query removed). The page has the two new-password fields and no current-password field, with the message "You have used a one-time login link. You can set your new password now." A session cookie was set. |
| 5, same link a second time (fresh jar) | Refused: 302 to `/user/password`, 200, "You have tried to use a one-time login link that has either been used or is no longer valid. Request a new one using the form below." One-use confirmed. |

Not done in step 5: setting a password, signing out and in with it, and the click path "avatar, then Settings" (G:94) and the Basic site settings check (G:95) in a browser. NOT CHECKED (curl only; not in this job).

## Checks

| Check | Result | Observed |
|---|---|---|
| R01 public image | PASS | `docker --config <empty dir> manifest inspect ghcr.io/localnodes/os-knowledge-garden:latest` exit 0, no login. The index lists `linux/amd64` and one entry with platform `unknown/unknown` (most likely a build attestation; the command did not show its annotations). **No arm64 image.** After `up`: RepoDigest `sha256:081408bed09c00f2fc9f3d5b7cd486bc86574e7df5739416c05f97ec4c225656`, image id `47b8a3940338`, created 17:11:04Z. `/var/www/html/BUILD_COMMIT` = `fb83ca1b…` = checkout HEAD. `mariadb:11.4` and `qdrant/qdrant:v1.13.2` are also pullable without login. The image id stayed the same through both later recreates. |
| R02 install finish and resources | PASS | `ps -a`: mariadb, opensocial, qdrant, solr all `running` / `healthy`. `localnodes.install_complete` = `2026-11-11T17:54:18Z`. Memory about one minute after install (`docker stats`, one sample, idle): solr 786.7 MiB, mariadb 259.4 MiB, opensocial 254.6 MiB, qdrant 81.6 MiB, about 1.35 GiB together. Image sizes (`docker compose images`): app 1.36 GB, solr 664 MB, mariadb 327 MB, qdrant 189 MB. Five volumes created. Peak memory during install: NOT CHECKED (no sampling during install). Disk used on the volume went from 818G to 819G. |
| R03 host check and services | PASS | Inside the app container, `Host: definitely-wrong.invalid` gives `400`; the configured host gives `200` (also with `:8080`). From the desktop, wrong Host on `127.0.0.1:8080` gives `400`. Running services: exactly `mariadb opensocial qdrant solr`. No relayer container exists. |
| Demo content | PASS | nodes 0; users 1 (the admin; 2 if the anonymous uid 0 row is counted); groups 0. Site name is `Proof House`. Site mail equals the guide's stated default sender (G:95): yes. Admin account is named `admin`; its mail equals `the test admin address`: yes. |
| R07 first group | **FAIL** | Group count 0. One group type: `flexible_group`. Routes with "group" and "add": `entity.group.add_page /group/add`, `entity.group.add_form /group/add/{group_type}`, plus content, role, type and field-UI admin routes. Signed in as admin: `GET /guide` is 200, title "Organizer Guide"; it says "Open the sign-in link in your welcome email", "Your community already has one group, named after it. Open it from the menu." and "In your group, open the Import tab and choose Upload files." There is no link containing "import" on the page. `GET /group/add` is 302 to `/group/add/flexible_group`, which is **HTTP 500**, no page title, body "The website encountered an unexpected error. Try again later." Repeated three times, same result. The other create forms fail the same way for the signed-in admin: `/node/add`, `/node/add/topic`, `/node/add/event` and `/node/add/page` are all **500** (node types are event, page, topic), while `/user/1/edit`, `/all-groups` and `/admin/group/types` are 200. The only group-creation link on `/all-groups` is `/group/add/flexible_group`. The full route list (88 names with "group" and "add", 80 of them `field_ui.*`) has no other route that creates a group. Site log, 11 identical entries: `Error: Call to undefined function Drupal\social_core\Controller\transliterator_transliterate() in Drupal\social_core\Controller\SocialCoreController->generateAddFormTitle() (line 316 …)`. `php -m` in the container does not list `intl` (count 0), and that function comes from PHP's intl extension. |
| Worker | **FAIL** (unlock), loop runs | App log at every start: `[worker] … started (interval=60s, max_iterations=0, run_as=www-data)`, then `drush cron:unlock --all exit=1`, then `drush cron:run search_api_cron --force exit=0` and `drush cron exit=0`. Run by hand as `www-data`, the unlock prints `Not enough arguments (missing: "name").` and exits 1. `drush list` cron commands: `core:cron (cron)`, `cron:disable (crd)`, `cron:enable (cre)`, `cron:list (crl)`, `cron:logs`, `cron:run (crun)`, `cron:unlock (cru)`. Process list in the container: `/bin/bash /usr/local/bin/worker-loop.sh` and `sleep 60` beside Apache, so the loop is running. |
| `core:requirements` errors | **FAIL** (2 errors on a clean install) | "Gemini data tier": `No paid key declared` (no Gemini key is set at all). "Module and theme update status": `Not secure!` (security updates available for one or more modules or themes; its link points at `http://default/…` because drush had no `--uri`). |
| `core:requirements` warnings | recorded, 8 titles | Drupal core security coverage; Ultimate Cron; Deprecated modules installed; Experimental modules installed; Hux; Transaction isolation level; Solr Server Social SOLR; State cache flag not set. |
| R08 normal restart | PASS | `docker compose restart opensocial` returned in 2 s; `/user/login` answered 200 again 25 s after the command. New log lines: `=== EXISTING INSTALL ===`, `=== EXISTING INSTALL READY ===`, `Starting Apache...`. `=== FRESH INSTALL ===` count stayed 1. Counts unchanged (nodes 0, users 1, groups 0); `install_complete` unchanged. The session from step 5 was still signed in. The stopped-mid-install case from the run sheet: NOT CHECKED (not in this job). |
| R09 part one, saved salt | PASS | Fresh link after the restart, new jar: 302 then 200, final path `/user/1/edit`, password fields present, same "one-time login link" status message. |
| R09 part two, skipped salt | **FAIL** (the link is refused; the audit's predicted problem is reproduced) | `DRUPAL_HASH_SALT=generate-random docker compose up -d --force-recreate opensocial`: exit 0, 200 after 27 s, existing-install path, counts unchanged. The guide's exec `user:login` exits 0 and prints a link of the normal shape. Opening it: 302 to `/user/password`, 200, "You have tried to use a one-time login link that has either been used or is no longer valid. Request a new one using the form below." A second new link in the same container failed the same way. Yes/no probe: the exec environment's salt is the literal sentinel `generate-random`: yes; the web process (PID 1) salt equals the exec salt: no. So the audit's mismatch hypothesis holds for an existing install recreated without a saved salt. A fresh install with the salt skipped from the start: NOT CHECKED. A session opened before the change still answered 200 on `/user/1/edit` afterwards (one status code, one sample); G:53 says a new salt signs everyone out, and this single sample did not show that. |
| R09 restore | PASS | `docker compose up -d --force-recreate opensocial` with no override: 200 after 27 s; sentinel: no; PID 1 salt equals exec salt: yes; counts unchanged; a fresh link works again (302, 200, `/user/1/edit`, password fields present). |
| R04 password set and sign-in with it | NOT CHECKED | Not in this job. Only link, landing page and one-use were checked. |
| R05 AI and mail | NOT CHECKED | No keys by instruction. Only the status-report lines above. |
| R06 HTTPS and proxy | NOT CHECKED | Guide steps 6 and 7 out of scope. |
| Firewall or outside reachability of port 8080 | NOT CHECKED | Loopback bind by instruction. |

## Where a volunteer would stall

1. **G:9, "What you need".** The line gives memory and disk but not the CPU type. The published image is `linux/amd64` only. A volunteer on an ARM server (a common cheap rental) would fail at the pull in step 4 with no hint in the guide. Seen in the manifest; the failing pull itself was not run.
2. **G:92–99, after sign-in: no way to make the first group or any page.** The guide's step 5 ends without a line about groups. The site's own `/guide` page says a group already exists; there are 0. The only creation route, `/group/add`, answers 500 "The website encountered an unexpected error. Try again later." So do `/node/add` and each content type's form. The volunteer cannot make a group, so cannot reach the Import tab that `/guide` points to, and cannot add a topic, event or page either. Cause on record: the image's PHP has no `intl` extension.
3. **G:92–99, the in-site guide starts from a welcome email.** "Open the sign-in link in your welcome email" (`/guide`). No mail is set up and none was sent. A volunteer who followed G:88–92 is already signed in and reads instructions written for a different path.
4. **G:89, the placeholder.** `--uri=http://<your server's address>:8080` must be edited before pasting. Pasted as it stands, the shell reads `<your` as input from a file named `your` (shell behaviour, not run here). The address must also be the one in `SERVICE_FQDN_OPENSOCIAL`; any other host name gets HTTP 400 with the whole page reading "The provided host name is not valid for this server." (R03), which does not name the setting.
5. **G:34–38 and G:53, a skipped or failed secrets step.** Tested on an existing install recreated with the salt left at Compose's default: the site starts and is healthy, but every link from G:89 is refused with a message about a used or expired link. (A fresh install with the salt empty from the start was not run.) With no mail and a random password there is then no way in. Nothing in the log or the message points at the salt.
6. **G:77, the log markers.** `=== FRESH INSTALL ===` is not on its own line; it is glued to the end of a Qdrant JSON reply (`{"result":true,"status":"ok",…}=== FRESH INSTALL ===`). `Starting Apache...` appeared up to 7 s before the page first answered (5 s poll). "About ten minutes" was under five here.
7. **G:41–49, four values by hand.** Two near-identical address settings. The guide does not say whether a site name with a space needs quotes; unquoted worked.
8. **G:94, "Click your avatar, then Settings".** The link already lands on the account form with the password fields and says "You can set your new password now." The click path is not needed at that moment; whether the menu wording matches is NOT CHECKED.
9. **G:95 and G:110, the status report.** A clean install with no keys shows two errors: a Gemini data-tier error although no Gemini key is set (G:110 mentions it only for a free key), and "Not secure!" for module updates. A careful volunteer would think the install went wrong.
10. **G:122, not a stall, a silent defect.** The worker's lock-clearing command fails at every start (`exit=1`, `Not enough arguments (missing: "name").`). The worker hides command output, so nobody sees it. Indexing and cron passes themselves exit 0.
11. **G:60, minor.** `docker-compose.override.yml` shows as untracked in `git status` (it is not git-ignored). Harmless, but it looks like a mistake to someone who checks.

## State left

Not cleaned up, by instruction. The `selfhost-proof` stack is running on `desktop-dev`: four containers healthy, saved salt restored, port `127.0.0.1:8080`, `/user/login` answers 200. Five volumes, one network and the built `selfhost-proof-solr` image belong to it. The admin account still has its random password; no password was set.

`~/Code/localnodes/selfhost-proof/.proof/` (mode 700, files 600) holds this run's private files: five one-time links (three used, two made under the wrong salt), cookie jars of which three hold live admin sessions, saved pages and app logs. None of their contents are in this record. No other project, container, volume, image or folder was touched.

Helper scripts: `/private/tmp/claude-501/-Users-proofoftom-Code-os-decoupled-fresh3/59013a70-2efd-4bfa-9173-b573a88769ee/scratchpad/selfhost-run/`.
