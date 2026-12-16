# Site email checks — source-built, not run

2026-11-11 · Job 27B. **No script, syntax check, site command, container or mail send in this kit has been run by its author.** The orchestrator runs it on a disposable site.

**A PASS proves only:** with the recorded settings, synthetic scene and captured immediate/daily/weekly mail, no checked private marker appeared in Mailpit's reported recipients for the nonmember, or for the removed member after removal. Document-body and long-post-tail markers must be absent for everyone. Each scene must first have real selected-recipient receipts, fresh-process page-access assertions, an authorized quoted-content witness for every positive case, completed queues and a captured transport control for every recipient role. An empty inbox cannot pass.

**It does not prove:** a live house's settings, HTTP route/render access, editor mention parsing, all 23 activity templates, attachment extraction, event/enrollment notices, private messages, reports, invitations, bulk mail, translated templates, provider delivery or queued opt-out behavior. It does not implement Part A's proposed notice policy. It deliberately tests the existing text-bearing behavior; after a no-preview change its positive quote controls would need a separate acceptance mode. These are R1 plus a bounded, scripted subset of R2/R3, not completion of all seven Job 26 running checks.

## Source anchors (read 2026-11-11)

Installed source: `/home/dev/Code/localnodes/fresh3-p25`, HEAD `315b4172`; Open Social 13.1.0 (`html/profiles/contrib/social/social.info.yml:5`), matching hub `f814a977`'s lock. Cited own-module, entrypoint, worker and settings files match that hub commit's blobs. Below `S` = installed `html/profiles/contrib/social`; `SC` = `S/modules/custom`; `SF` = `S/modules/social_features`; `E` = `SC/activity_send/modules/activity_send_email`; `C` = installed `html/modules/contrib`.

| Harness decision | Source |
|---|---|
| Actual mailer is Symfony Mailer using transport `smtp`, plugin `dsn`, `configuration.dsn`; default in `symfony_mailer.settings.default_transport` | `html/modules/custom/localnodes_platform/localnodes_platform.install:389`; `C/symfony_mailer/src/Plugin/MailerTransport/DsnTransport.php:24`; `C/symfony_mailer/src/Entity/MailerTransport.php:153`. Runtime Resend override: `html/sites/default/settings.php:119`. |
| Override at end of throwaway settings; guard all captured mail at post-render, without rewriting bodies | `C/symfony_mailer/src/Plugin/EmailAdjuster/HooksEmailAdjuster.php:55`; `C/symfony_mailer/src/Email.php:464`; send uses that DSN after post-render (`C/symfony_mailer/src/Mailer.php:235`, `:255`). |
| Temporary test module removes only LocalNodes' reserved-domain post-render hook | `html/modules/custom/localnodes_platform/src/Mail/ReservedRecipientFilter.php:31`, `:70`; core hook-list alteration `html/core/lib/Drupal/Core/Extension/ModuleHandler.php:636`; Hux delegates normal hooks to that handler (`C/hux/src/HuxModuleHandler.php:94`). This bypass is disclosed, not tested production behavior. |
| Private group, membership removal, group-only posts and post comments | `SF/social_group/modules/social_group_flexible_group/config/install/field.storage.group.field_flexible_group_visibility.yml:20`; `C/group/src/Entity/Group.php:181`, `:190`; `html/modules/custom/localnodes_platform/tests/src/Functional/GroupFeatureDefaultsTest.php:265`; `SF/social_post/config/install/comment.type.post_comment.yml:4`. |
| Like/mention entity fields; CLI skips mention editor processing, so fixture creates the same mention records directly | `C/votingapi/src/Entity/Vote.php:181`; `SC/mentions/mentions.module:49`, `:162`; `SF/social_mentions/src/Plugin/ActivityEntityCondition/MentionPostActivityEntityCondition.php:21`. |
| Authentic message/recipient/activity queues | `SC/activity_basics/activity_basics.module:106`; `SC/activity_creator/src/Plugin/ActivityActionBase.php:27`; `SC/activity_logger/src/Plugin/QueueWorker/MessageQueueCreator.php:66`; `SC/activity_creator/src/Plugin/QueueWorker/ActivityWorkerLogger.php:37`; `SC/activity_creator/src/Plugin/QueueWorker/ActivityWorkerActivities.php:59`. |
| Shipped advanced email backend and its CLI; also drain the core alternative | `SC/social_advanced_queue/social_advanced_queue.module:28`; `SC/social_advanced_queue/src/Plugin/ActivitySend/EmailActivitySendAdvancedQueue.php:18`; `C/advancedqueue/src/Commands/AdvancedQueueCommands.php:56`. |
| Advanced worker has its own related-entity check and an access-bypass alter hook | `E/src/Plugin/AdvancedQueue/JobType/ActivitySendEmailJobType.php:290`, `:325`. This differs from the core worker cited in Job 26; do not assume identical mute/access behavior. R1 records the enabled backend. |
| Store digest IDs while membership exists; run the actual email cron hook after removal | `E/src/EmailFrequencyBase.php:42`; `E/activity_send_email.module:32`; final digest guard `E/src/Plugin/QueueWorker/ActivityDigestWorker.php:121`. Only this mail cron hook runs, not all site cron/search/AI work. |
| Source checks underlying page versus wrappers, not an assertion of HTTP behavior | `SF/social_post/src/PostAccessControlHandler.php:100`; `html/core/modules/comment/src/CommentAccessControlHandler.php:33`; `C/votingapi/src/VoteAccessControlHandler.php:22`; `SC/mentions/src/MentionsAccessControlHandler.php:20`. |
| Background worker must be off from container start | `docker/entrypoint.sh:580`; `docker/worker-loop.sh:65`. Setting an environment variable on one `docker exec` does not stop an already running worker. |

Mailpit's [official Docker instructions](https://mailpit.axllent.org/docs/install/docker/) document the pinned release tag form and SMTP/UI ports. The checker uses the [v1 API specification](https://raw.githubusercontent.com/axllent/mailpit/master/server/ui/api/v1/swagger.json): paginated `GET /api/v1/messages`, then message detail `Subject`, `Text`, `HTML`, `To`, `Cc`, `Bcc`. Read 2026-11-11; the [pinned release's message handler](https://raw.githubusercontent.com/axllent/mailpit/v1.27.4/server/apiv1/message.go) confirms the detail route. API compatibility on the running catcher is unverified until run. The checker scans full decoded bodies and HTML attributes, not list snippets; it reports catcher recipient fields, not an independent SMTP-envelope log.

## 1. Prepare the isolated site and catcher

Use the Docker context/`DOCKER_HOST` already aimed at the nested daemon containing **`work-opensocial-1`**. Do not point these commands at another daemon. Start/recreate this throwaway site's `opensocial` service with **`WORKER_ENABLED=false`** in its actual compose environment; do not browse it or run any other cron/queue consumer during this test. The existing compose file path and public-image digest were not provided, so this recreation cannot be made into an exact copy/paste command from source alone. Record the actual base compose file, image digest and source release. The scripts refuse a container whose environment does not report `WORKER_ENABLED=false`.

From this kit's directory, inspect the network, then set the one shared with the site (do not guess its name):

```bash
docker inspect --format '{{json .NetworkSettings.Networks}}' work-opensocial-1
export SITE_EMAIL_NETWORK='the-network-name-from-that-output'
docker compose -p work -f mailpit.compose.yml up -d mailpit
docker inspect --format '{{.Image}}' work-opensocial-1
docker inspect --format '{{.Image}}' work-mailpit-1
docker cp . work-opensocial-1:/tmp/site-email-checks
docker exec --user www-data --workdir /var/www/html work-opensocial-1 /var/www/html/vendor/bin/drush --root=/var/www/html/html php:script /tmp/site-email-checks/site-email-r1.php > r1-before.json
```

R1 reads effective configuration, enabled modules, mail policies and installed versions. Its profile-info API is `html/core/lib/Drupal/Core/Extension/ExtensionList.php:342`. It replaces addresses with `[site mail]`, `[host]`, `[manager]` or `[recipient]`, and omits transport credentials. Protect this local evidence; it is still a configuration record. The baseline capture precedes the test-only settings override. The runner captures the effective test configuration separately. Port 8025 is bound to the nested Docker host's loopback; if that is not the desktop's loopback, use the existing port-forwarding arrangement and set `SITE_EMAIL_MAILPIT_URL` to its reachable HTTP URL before running the kit. That forwarding topology cannot be established from repository source.

Append `site-email-settings.inc` to the **end of this container's** `/var/www/html/html/sites/default/settings.php`, after its existing Resend override and inside PHP. It is a settings fragment, not a standalone PHP program. Do not copy it into the repository, deployment image or another site. The exact lines set `symfony_mailer.settings.default_transport=smtp` and `symfony_mailer.mailer_transport.smtp.configuration.dsn=smtp://mailpit:1025`; they override the existing runtime DSN without printing its secret. The fragment also sets a synthetic From, disables automatic web cron and sets the activity offline window to 0 so being online cannot suppress the test mail (`SC/activity_send/src/Plugin/SendActivityDestinationBase.php:202`). If the file closes PHP, insert before that close; inspect it locally without printing secrets.

Then copy/enable the throwaway test module and rebuild caches:

```bash
docker cp site_email_checks work-opensocial-1:/var/www/html/html/modules/custom/site_email_checks
docker exec --user www-data --workdir /var/www/html work-opensocial-1 /var/www/html/vendor/bin/drush --root=/var/www/html/html en site_email_checks -y
docker exec --user www-data --workdir /var/www/html work-opensocial-1 /var/www/html/vendor/bin/drush --root=/var/www/html/html cr
```

**Why this module is necessary:** the production filter rejects `@example.invalid` even with Mailpit configured. Only in this throwaway harness, the module removes that one hook and forces the final DSN to Mailpit. It rejects any recipient outside `@example.invalid`, retains all other mail hooks and does not alter subject/body or page/recipient access checks. No provider credentials or SMTP relay settings are needed. Do not enable a Mailpit relay. A failure of this bypass/control is INCOMPLETE, never a privacy PASS. This kit does not prove the production reserved-domain filter.

## 2. Run the scene, queues and checker

```bash
bash site-email-run.sh site-email-results
```

The runner creates six scenes: immediate/daily/weekly × baseline/removal. Each has an actor, current member, nonmember and candidate for removal, a secret group, group-only posts, comments, likes, mentions and one manually created topic with distinct title/body markers. There are no sign-ins or real recipients. Only the established `verified` role is assigned; the script does not grant new permissions. Mentions include an explicit outsider target to exercise recipient exclusion. Likes themselves contain no prose: their marker belongs to the liked private post.

The build script only saves real entities. Producer queues select recipients; `seal` verifies an email activity for each positive case selected both current/removal candidates and excluded the outsider. Immediate removal happens before email workers. Digest removal happens after email workers store the digest IDs and before email cron/digest delivery. `access` runs in a new Drush process and requires all underlying fixture pages readable by the current member, unreadable by the outsider and, after removal, unreadable by the removed member. If these preconditions fail, stop as INCOMPLETE; do not soften them.

`site-email-run.sh` processes the core producer queues in order, the core email queue and, when R1 reports `social_advanced_queue`, the shipped Advanced Queue `default`, then the digest queue. Drush queue-run/time-limit and php-script syntax were read in installed `vendor/drush/drush/src/Commands/core/QueueCommands.php:55` and `vendor/drush/drush/src/Commands/core/PhpCommands.php:53`. `due` makes the selected frequency due and invokes **only** the real `activity_send_email` cron hook. It does not fake a digest job or call an email worker on hand-built recipients. Queue errors, missing receipts, wrong access, missing controls or missing authorized quotes prevent a PASS. Existing core items or queued/failed advanced jobs stop scene creation; start with a clean disposable scene rather than deleting other work. A fresh manually created topic tests the ordinary title-notice path, not the importer's intentional per-document-notice suppression.

Outputs: `r1-capture-config.json`, six logs/manifests, `caught.json` with matching synthetic messages, and **42 case lines**. Each line names frequency/removal stage, case/marker, recipient-role counts, caught message IDs and PASS/FAIL. Exit **0** means every checked case passed; **1** means a prohibited marker was caught; **2** means incomplete evidence/API failure. Failures can be the expected reproduction of the suspected access gap; they do not justify changing the expectation. Copy the output and image digests to the orchestrator's run record. To rerun the HTTP checker only:

```bash
python3 site-email-check.py --mailpit http://127.0.0.1:8025 --results site-email-results
```

## Limits and disposal

The installed API is known; whether the public image matches it is not. R1 plus the manifest guards expose differences; an absent module/template/field, changed queue backend or missing quote is INCOMPLETE, not a guessed API substitute. An API/storage exception can stop the PHP script after creating some fixtures. Keep the evidence and discard the throwaway site after the run; no general cleanup/delete-members script is supplied. Remove the catcher with `docker compose -p work -f mailpit.compose.yml down` and discard this site's test module/settings/container/database before reusing it for any house. That command only owns the catcher compose file; never use a broader project's `down -v` as a shortcut.

Still manual/uncovered: actual HTTP page denial in a signed-in browser, mention-editor input, attachment canaries and the event/PM/report/invitation/bulk branches. Their APIs and fixtures were not guessed into this small kit. All candidate behavior remains UNVERIFIED until the orchestrator supplies run evidence. Source anchors, API fields and file contents were checked by reading only; no runtime or lint PASS is claimed.
