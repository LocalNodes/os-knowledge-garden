# Backup drill scripts: Job 81 verification, 2026-11-13

The 2026-11-12 dry run below is **superseded for these revisions**. It describes the old scripts only. Current evidence is shell regression proof with stand-ins in a disposable Linux user namespace. No Docker daemon, Drupal site, backup provider or real systemd unit was contacted. This is not an outside review or a successful application-restore receipt.

## Current source hashes

- `.planning/gtm/package/checks/backup-drill/drill-host.sh`: `e9b523032142b8093d4f65be718997035cc24651bf9f654d99b61ee5c4f3a610`.
- `.planning/gtm/package/checks/backup-drill/drill-refusal.sh`: `f4414a8e8f3923231f79d0059ce3837fc0c724690c0229b39a50413c2ea6d2da`.
- `.planning/gtm/package/checks/backup-drill/test-drill.py`: `8a62a45f22ff0d6ea0e3f70c91fce621e4db12bbfe6c908de9ed013764b7c3f8`.
- `scripts/backup/backup-lib.sh`: `373e09d335baafad1b84f18709ca7232a3ea8487456057fe61b17468db19e64c`.
- `scripts/backup/restore-site.sh`: `fe97c217a776ff64084429fb96b9cf6412d062c5151c26935f287bcc8fe95069`.

## Executed checks

`bash drill-refusal.sh --self-test --mutations` invokes the actual `drill-host.sh` for host refusals, with fail-closed command stand-ins. It passed **101 shell checks** (the original 87 plus 12 second-signal and two Mailpit retry checks) and killed **four separate HIGH mutations**. Full command output and source hashes are in `.planning/quick/261113-nv7-job-81-finish-backup-drill-signal-cleanu/PROOF.txt` (2026-11-13). The Job 80 proof remains a historical receipt for the earlier revisions.

- H1: another valid password file, changed bytes, changed inode, symlink, non-password records and duplicate records refuse. The matching file is deleted on successful morning teardown. A file changed after the initial guard survives the final refusal.
- H2: `bash -x`, `-v`, `-xv` and exported `SHELLOPTS` checks expose no synthetic password or encoded record. Both helpers stop tracing at entry.
- H3: an unsafe directory, symlink directory, unsafe ancestor and dangling destination refuse. A pre-existing `.conf.tmp` symlink leaves its victim intact. Exclusive installation preserves an existing final destination and removes its new temporary file.
- H4: TERM/HUP/INT aimed at the keyring owner clean the synthetic imported key and stop its child. TERM aimed only at the actual restore process, and only at the actual refusal helper, propagates to the worker; private work is removed. Normal, failed import and failed decrypt paths also clean up. The test GPG and gpgconf are stand-ins.
- Repeated signals: TERM enters cleanup, a command stand-in pauses it before deletion, and a second HUP/INT/TERM targets its owner. All **12 cases pass** across keyring, restore, host and refusal cleanup. The unchanged-product baseline had **11 failures and one passing host-SIGINT control**; each of the four paths failed before the patch. Host tests execute its real guard and cleanup declarations with synthetic resource state; restore and refusal tests execute the actual scripts and pause the keyring-owning descendant while the parent cleanup waits. Imported synthetic keyrings, private work, host conf/temp files and tracked services/timers are checked after cleanup. Red and green signal receipts are beside PROOF.txt.
- Mailpit retries: both new cases failed before the one-assignment change. A single failed poll now succeeds on the second read; persistent failures exhaust 15 reads and fail with the module off. No other assignment changed. BASELINE-MAIL.txt records the failing-first run.
- MEDIUM checks: wrong host/user/daemon, missing option values, failed service start, stale status, failed timer enable, B failing after A enrolled, failed and interrupted mail controls, settings append failure/interruption, unavailable hashes in both helpers, executed PHP checks for null/invalid/no-table checksums, unrelated restore refusals, plaintext production URLs/storage and explicit localhost transport restrictions.
- Mutations each change one protection: H1 removes the setup-identity refusal; H2 removes trace disabling; H3 replaces exclusive linking with overwriting move; H4 removes the keyring EXIT cleanup. Each causes its corresponding regression group to fail. The harness kills deliberately blocked synthetic children and deletes its scratch tree.
- `bash -n` passes on both helpers and both changed backup dependencies. ShellCheck is clean on both helpers and backup-lib.sh. restore-site.sh passes with source following enabled and its pre-existing intentional SC2015/SC2016 patterns excluded. Whitespace checks pass.

The stand-ins model `/` and `/tmp` as trusted host-owned ancestors because host root is outside the disposable namespace’s uid map. The test directories, file modes, inodes, hashes, links, deletions, shell signals, process waits and PHP checksum validation are real. Command stand-ins do not establish actual host ownership, storage isolation or provider behavior.

## Invocation changes and remaining gates

- Host helper: root is required for every command, including capture and dry-run. Set `DRILL_EXPECT_HOST` and `DRILL_EXPECT_DAEMON_ID` from a previously recorded operator inventory. Refusal helper also requires the recorded daemon ID and production SSH transport. An expectation copied from the current invocation would defeat this check.
- Conf and password directories must be root-owned mode 700, with canonical paths and trusted ancestors. Password files must be mode 600 and contain exactly the three unique drill accounts. Both generated confs record the accepted file identity. Do not move or replace the file before morning.
- Production uses HTTPS. `--localhost-test` is explicitly isolated to a local Docker socket, S3 at `http://127.0.0.1:<port>` and B at `http://<B-name>.localhost:<port>/`, with curl resolving that hostname to 127.0.0.1. It enables no TLS or SSH bypass.
- Install the changed **backup-lib.sh and restore-site.sh together** before any hosted refusal run; changing the private helper alone does not fix the installed decryption dependency.
- M10 remains open by instruction: a timed window alone cannot prove which invocation produced a set. See `.planning/todos/pending/2026-11-13-backup-timer-provenance.md`. `scripts/backup/nightly-backup.sh` is unchanged.
- Failed runs may leave partially created fixture content in the disposable sites. Record disposal/recovery before reuse. Successful setup intentionally keeps the two drill timers until morning; failure cleanup disables newly enabled timers, stops tracked services, and removes this invocation’s confs and Mailpits. Morning teardown stops its services as well as disabling its timers. No live-site name is accepted.

**UNVERIFIED / not executed:** a running container/site refusal drill, successful restoration into C, real database and volume separation from live sites, actual installed revisions and permissions, actual systemd semantics, provider TLS and SSH host keys. The lane prohibits Docker/DDEV. In Job 80, a real-GPG roundtrip was attempted both inside and outside the user namespace but failed before key generation because `/usr/bin/gpg-agent` could not start (exit 2). The optional `--self-test --real-gpg` check is retained for a usable host. No new real-GPG attempt or success is claimed in Job 81. The new cleanup guards ignore HUP/INT/TERM only after entering cleanup, while preserving the original failure result. SIGKILL and power loss cannot run shell traps; recovery cleanup is still required. An independent reviewer and the actual host/site run remain necessary.

---

# Superseded: desktop-dev dry run (2026-11-12)

The two drill scripts beside this file were run on desktop-dev against two throwaway stand-in sites, never against the app host. Nothing here was run on the app host, and no script goes to the founder until the orchestrator's outside read of both files at the sha256 below ends MERGE. A script changed after that read needs a new read.

- Scripts (dry run): drill-host.sh sha256 89a971ef245cb9fc16993158d1720dd74cc2a7fe87ae7ad07e1aecc3e7f346fb, drill-refusal.sh sha256 c6cd11d2cb2dd192dc6adfa39dff25ea2a3f8e05926958f1c33aa0e72f667ce1, throwaway sites backupdrill-a-20261112 (app bd0dryrun0a000000000000a) and backupdrill-b-20261112 (app bd0dryrun0b000000000000b), 2026-11-12T23:45:55Z
- Fixtures: fixture-before-copy.txt sha256 ed58a8cd65e3f4cbf26ba13f9a6896dbf971c5f71352e99a35eb6da382059a4a, fixture-after-copy.txt sha256 bbb695d0fa4221ef8ee13a71586a2e09c42857acddb8e9606296c6e557590098.
- Lint: `bash -n` and shellcheck 0.9.0 clean on both scripts. Each carries one file-wide disable (SC2015 and SC2016) with the reason written above it.

## Stand-in image

- Stand-in image: ghcr.io/localnodes/os-knowledge-garden@sha256:9ec0082f9a5e3bb387ec2b64c9f89d0a44f7b85c70919b434d28b834f4f64618, build commit 58e314a38f2aeb836ba234fb73d36f4ae21c03a6 (the nightly run's status line reads image digest sha256:778bd4a18c653d951d1052963061b26db769dad5871ee5a03c0b2beb3731f520: that is the image's local ID, its config digest, which `docker image inspect` shows for this image with RepoDigests holding the 9ec0082f… digest above, and which the stand-in container records as its image). No "I07 published:" entry and no Co-op run image line exist yet, so procedure I's chosen image could not be used. Whether the hosted drill needs a rerun of this dry run on the chosen image is the orchestrator's decision. The backup scripts used (nightly-backup.sh, restore-site.sh, backup-lib.sh) were fetched from GitHub at 58e314a with gh api; they match hub main's.

## The stand-ins

- Sites: each a plain compose project named after a made-up app uuid, with the network named after it, the opensocial service carrying Coolify's labels (coolify.managed=true, coolify.type=application, coolify.resourceName=<name>, coolify.applicationUuid=<app>, coolify.name=opensocial-<app>), and the image's own volumes for public and private files. The first version of the stand-in compose left the two file volumes out; it was corrected and the whole sequence below rerun from fresh installs.
- B's front page: a socat container publishing 127.0.0.1:18080 to B's port 80, with SERVICE_FQDN_OPENSOCIAL and SERVICE_URL_OPENSOCIAL in B's env set to backupdrill-b-20261112.localhost so the site's trusted host accepts it (Coolify sets these on the host).
- Storage: a MinIO container on 127.0.0.1:19000 with one bucket, versioning on and the repo's lifecycle rule, standing in for the storage company. MinIO does not return the abort-upload part in its lifecycle reply, so an aws wrapper adds it, as the local drill's first deviation did (22.2-BACKUP-DRILL-LOCAL.md). The real company must return it itself (procedure I step 11).
- Keys: a throwaway operator key pair with a passphrase and a throwaway MinIO key, all mode 600 in the session scratchpad, deleted at cleanup. None is recorded here.
- Host paths: DRILL_CONF_DIR and DRILL_STATE_DIR point into the scratchpad. desktop-dev has no localnodes-backup units, so the conf writes and the systemctl calls ran as `--dry-run`, which prints each one prefixed DRY and runs nothing; everything else ran for real. The timer's run was stood in for by one hand run of nightly-backup.sh with a conf pointing at A.

## The run

1. `drill-host.sh setup --dry-run`, 23:42:12Z to 23:43:12Z, exit 0. Mail capture on both houses; "control A captured", "control A with module off not sent", the same for B; A's accounts, groups and pages; "attachment A sha256 ed58a8cd…a4a" (the fixture's); B's sentinel page; both site UUIDs and B's hashes; eight DRY lines (two conf writes, two first runs, two status reads, two timers).
2. Access on A after setup, read with drush as each account: the group-1 page and private://drill/minutes.txt open for drill_member and drill_leaver, refused to drill_other and to the anonymous user.
3. Recreate and capture: B's database and files hashes 98fdd1b2…ee2d and c969247f…bc85. B's container force-recreated at 23:43:26Z; it started (front page 200) with the settings fragment gone (0 lines). `drill-host.sh capture` 23:43:39Z to 23:44:27Z, exit 0, both controls again on both houses. B's hashes after: unchanged.
4. Nightly: one run on A, status ok, set localnodes-backup/<A uuid>/sets/20261112T234504Z.tar.gpg.
5. `drill-host.sh morning --dry-run`, 23:45:11Z, exit 0: capture checked on both houses, the two timer reads as DRY, the four changes on A ("retitled", "added", "deleted", "removed"), then the teardown as DRY lines (two timers off, two confs, two Mailpits, the passwords file).
6. `drill-refusal.sh` against B with A's set, 23:45:18Z to 23:45:25Z, exit 0: "case 1 exit 1 refusal set-is-another-site", "case 2 exit 1 refusal container-holds-another-site", B's hashes before and after equal, front page 200 before and after, "both refused, B unchanged". Its temporary directory was empty afterwards.

## Refusal tests

The negative cases. "Container without backupdrill labels" is an alpine container in its own compose project and network (decoyapp0c000000000000c), with service opensocial and every Coolify label, but coolify.resourceName naming another site (cedar-commons). "Conf and timer of another site" is a conf at the drill site's own path, backupdrill-a-20261112.conf, that the script did not write (no marker line, another site's container label). The script must stop at the conf before any timer, so no timer is touched; desktop-dev has no localnodes-backup timers, and the state hash would show one appear.

- Refusal test: drill-host.sh setup, container without backupdrill labels, 2026-11-12T23:45:43Z, printed FAIL guard container A, exit 1, state before 29421935fc25a6fdc521840c108d43b11ba233176f398f12c60eda4b9dc65c76 after 29421935fc25a6fdc521840c108d43b11ba233176f398f12c60eda4b9dc65c76
- Refusal test: drill-host.sh setup, conf and timer of another site, 2026-11-12T23:45:47Z, printed FAIL guard conf A, exit 1, state before c766e70487a8a97c1be4319b8e098ee2849a22824726a8a22ff17483ae7176ef after c766e70487a8a97c1be4319b8e098ee2849a22824726a8a22ff17483ae7176ef
- Refusal test: drill-host.sh morning, conf and timer of another site, 2026-11-12T23:45:51Z, printed FAIL guard conf A, exit 1, state before c766e70487a8a97c1be4319b8e098ee2849a22824726a8a22ff17483ae7176ef after c766e70487a8a97c1be4319b8e098ee2849a22824726a8a22ff17483ae7176ef
- Refusal test: drill-refusal.sh, container without backupdrill labels, 2026-11-12T23:45:55Z, printed FAIL guard container B, exit 1, state before 29421935fc25a6fdc521840c108d43b11ba233176f398f12c60eda4b9dc65c76 after 29421935fc25a6fdc521840c108d43b11ba233176f398f12c60eda4b9dc65c76

- Refusal test: drill-host.sh setup, conf and timer of another site by its own name (cedar-commons), 2026-11-12T23:50:35Z, printed FAIL guard name A, exit 1, state before 01993451b95ece67064b1ca705fb1da6491de9351a31c157341af9eaf3c95acb after 01993451b95ece67064b1ca705fb1da6491de9351a31c157341af9eaf3c95acb
- Refusal test: drill-host.sh morning, conf and timer of another site by its own name (cedar-commons), 2026-11-12T23:50:38Z, printed FAIL guard name A, exit 1, state before 01993451b95ece67064b1ca705fb1da6491de9351a31c157341af9eaf3c95acb after 01993451b95ece67064b1ca705fb1da6491de9351a31c157341af9eaf3c95acb

The plan's "conf and timer of another site" reads two ways, and both are tested: a foreign conf at the drill site's own path (the first pair), and the drill's name argument set to another site's name, whose conf (decoy-conf-other/cedar-commons.conf) and timer the script would otherwise touch (the last pair; the name check refuses before any conf is read).

Morning without capture: B's container recreated (fragment and Mailpit link lost), then `drill-host.sh morning --dry-run` at 2026-11-12T23:51:04Z printed "FAIL capture B missing, run drill-host.sh capture", exit 1, state before b427a56f2d2f50e9840ea6611667fac40bd3923917b33daf29f6c702c41e9f0d after the same. No change on A was made. Capture was run again afterwards and read ok.

Each printed exactly one line, the FAIL line. The two state values differ between the pairs only because the conf directory hashed differs (the drill's empty one, or the one holding the foreign conf).

State hash: one sha256 over, in order, every container on desktop-dev (name, status and its labels sorted), the sha256 of each file in the conf directory the test used, `systemctl list-units` and `list-timers` for localnodes-backup@*, and A's and B's database and files hashes from site_hashes. The state-hash script takes in_app, drush_php and site_hashes from drill-host.sh unchanged.

Shared code: site_hashes, find_container, in_app, drush_php and site_uuid are byte-identical in drill-host.sh and drill-refusal.sh (compared function by function after the last edit), so step 2's and step 10's hashes are the same measure.

## Not executed by the dry run

Under `--dry-run` these parts printed a DRY line or were skipped, so the run above is no evidence for them:

- the host-install check (installed script, timer unit, operator.pub.asc and aws-credentials, owner and mode) and the root check;
- enrol's status read after the first run, and the timer enable that depends on it;
- in morning, the whole timer check: the status-line parse, the 09:30 to 09:51 UTC window, the last-trigger read and "FAIL timer A";
- in morning, the conf's SITE_UUID check against the site;
- the teardown: timers off, confs deleted, Mailpit containers removed, the passwords file deleted.

Two of these were then run apart from the scripts. timer_check and write_conf (with now, say, fail, dry and conf_ours) were extracted byte for byte from drill-host.sh at the sha256 above and run in a scratch harness, with a stub `systemctl` that answers only the exact `show localnodes-backup@<name>.timer -p LastTriggerUSec --value` call and prints a set trigger time, and with today's date for the window:

- write_conf wrote a mode-600 conf with the marker line, CONTAINER, SITE_UUID, KEEP_DAYS=14, the storage settings and the key path; conf_ours accepted it for the same container label and refused it for another.
- timer_check on A: an ok line started 09:31:02 with the trigger at 09:31:00 passed (exit 0). Each of these printed "FAIL timer A", exit 1: started 09:29:30 (before the window), started 09:52:00 (after), started in yesterday's window, status failed, trigger at 08:00 (a hand start), no trigger (n/a), and an empty status file.
- timer_check on B with status failed printed its line and exit 0: B's line is shown, not gated, as procedure I step 4 has only A's run as the restored set.

The host-install check, the root check, enrol's status read, the SITE_UUID check and the teardown stay untested until the founder's run; each prints its own FAIL line or teardown line, which [O] records.

## Findings that changed the scripts or the procedure

- **Module after a recreate.** With site_email_checks left on, a container Coolify recreates loses the module's code (it is copied into the container) while the database still lists it. The site then does not bootstrap, the entrypoint reads "Drupal did not bootstrap, but database opensocial is not empty… Refusing to run site:install", and the container exits, so the plan's "run capture after a recreate" could not work. The module is now on only while each control is sent: setup and capture turn it off again and send a second control, which must come back not sent with the Mailpit count unchanged. With the module off, the platform's reserved-recipient filter drops mail to example.invalid. Step 3 above shows a recreate that came back and a capture that restored both controls. A's set is taken with the module off, so C's restored database does not list it either.
- **Container labels.** Coolify v4.7 labels the app's uuid as coolify.applicationUuid; older releases carried a numeric coolify.applicationId. The plan's `coolify.applicationId=<app uuid>` is not what the host shows. The guard checks applicationUuid where present, plus project, service, managed, type, resourceName and a coolify.name label that must pick out that container alone.
- **Drush code on stdin.** The control and the house set-up use `drush php:script -` with the code on stdin (no opening tag and no `use` lines, since drush evaluates it), not php:eval, so no password or address sits in a command line.
- **Install flake (desktop only).** Twice, a fresh install of the stand-in failed (modules missing after site:install) while a wait loop ran `drush status` in the same container every 10 seconds. Waiting on the container log instead installed cleanly. Nothing in the drill scripts runs drush during an install; noted for anyone scripting a wait on a new site. Procedure I step 1 now says to run setup only once both sites answer.
- **Mail check after the restore.** A's set is taken with site_email_checks off, so C's restored database has it off and mail to example.invalid is dropped, which would make step 9's "Mailpit holds 0" pass whatever happened. Procedure I step 6 now has [O] enable the module on C after the restore, capture one control and empty Mailpit before step 7.
