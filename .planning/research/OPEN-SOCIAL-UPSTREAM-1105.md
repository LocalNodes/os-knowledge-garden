# Open Social upstream: what changed since 13.0.0 and what LocalNodes should adopt

Researched 2026-11-04. Read-only: no composer, ddev, drush or commit was run. Scratch clones and dry-run patch tests lived in the session scratchpad, not in this repo.

## The 3-sentence answer

Open Social 13.1.0 (tagged 2026-09-03, released 2026-09-08) is a safe, same-family upgrade for us: it still runs on Drupal core ^10.5.6, so core 10.6.20 is allowed; our one own patch on Open Social still applies; and all 19 of Open Social's core patches dry-run clean on 10.6.20. The features worth taking are online events (custom meeting link on by default, BigBlueButton optional), affiliation (members and their groups or guilds shown on profiles), and the content-report auto-unpublish setting; user segments, the event/webhook stream and the "Gaia" AI features depend on modules that are not in the public distribution, so they give us nothing today. The real urgency is outside Open Social: Drupal 10 security coverage ends December 2026 and Open Social has no Drupal 11 release, and `simple_oauth` 6.1.0 and `drupal/ai` dev-1.3.x in our lock are named in advisories published in the last week.

(No 13.1.x release exists after 13.1.0; tags checked via `git ls-remote https://git.drupalcode.org/project/social.git`. The `main` branch is 106 commits ahead of the tag, none released.)

## Sources used

- Release notes: [13.1.0](https://www.drupal.org/project/social/releases/13.1.0), [13.0.2](https://www.drupal.org/project/social/releases/13.0.2), [13.0.1](https://www.drupal.org/project/social/releases/13.0.1).
- Code at the 13.1.0 tag: [git.drupalcode.org/project/social](https://git.drupalcode.org/project/social/-/tree/13.1.0) (composer.json, module tree, commit log 13.0.0..13.1.0, 652 non-merge commits).
- Patch tests: I downloaded each patch URL from the 13.1.0 composer.json plus the core 10.6.3 and 10.6.20 tarballs from `ftp.drupal.org/files/projects/` and ran `patch --dry-run`.
- Packagist-style metadata: `https://packages.drupal.org/files/packages/8/p2/drupal/<name>.json`.

## 1. Change inventory, 13.0.1 to 13.1.0

13.0.1 is only the core security bump (sa-core-2026-001 and -002) ([notes](https://www.drupal.org/project/social/releases/13.0.1)). 13.0.2 (19 May 2026) fixes two 12.x to 13.0 upgrade bugs: missing `social_group_secret` stub modules (#3574989) and a failing `social_group_flexible_group_update_130003` (#3537641), and raises the core floor to ^10.5.9 ([notes](https://www.drupal.org/project/social/releases/13.0.2), composer diff at tag 13.0.2). Neither matters for fresh installs. Everything else below is 13.1.0 ([notes](https://www.drupal.org/project/social/releases/13.1.0)).

### Online meetings and BigBlueButton
- Events can be online-only with a custom link, or a BigBlueButton (BBB) meeting; online badge in lists and search; availability calendar to avoid BBB double-booking; join link in enrollment emails, calendar files and the event page; recordings auto-linked after a meeting; anonymous people can enrol and are told to contact the event manager for the link.
- Code check: `social_event` now depends on `meeting_api:meeting_api_manual` ([social_event.info.yml](https://git.drupalcode.org/project/social/-/blob/13.1.0/modules/social_features/social_event/social_event.info.yml)) and ships install config for a "custom link" meeting type (`meeting_api.meeting_api_meeting_type.custom_link`, `meeting_api.meeting_api_server.manual_url`). The BBB config is in `config/optional`, so it only lands when `meeting_api_bbb` is enabled. BBB needs a BBB server you run or rent (setup path in the notes: `/admin/config/services/meeting-api-server/big_blue_button`).
- Both new packages are alpha: `meeting_api` and `meeting_api_bbb` are "not covered by Drupal security advisories" ([meeting_api metadata](https://packages.drupal.org/files/packages/8/p2/drupal/meeting_api.json), [meeting_api_bbb](https://packages.drupal.org/files/packages/8/p2/drupal/meeting_api_bbb.json)).
- LocalNodes verdict: **Adopt now** (comes with the upgrade) for the custom-link event; **Ignore for now** for BBB. A guild or DAO call is a Zoom, Jitsi or Discord link, which the custom-link type already covers, and BBB means running a second server on a VPS we are trying to free up. Revisit if a community asks for self-hosted video with recordings (no phase yet).

### Affiliation
- Members can affiliate with organizations and platform groups, with an optional "Function" label; auto-affiliation when joining a qualifying flexible group; shown on profiles, teasers, group member lists and stream posts; included in CSV user export; old "Organization" and "Function" profile data migrates (module `social_profile_affiliation_migrate`) ([notes](https://www.drupal.org/project/social/releases/13.1.0)). Field visibility per view mode at `/admin/config/opensocial/profile-fields`.
- Code check: install config lives in `social_profile` (paragraph type `other_affiliations`, profile fields `field_group_affiliation`, `field_other_affiliations`, `field_enable_other_affiliations`) ([config/install](https://git.drupalcode.org/project/social/-/tree/13.1.0/modules/social_features/social_profile/config/install)).
- LocalNodes verdict: **Adopt now** (default on after upgrade). This fits communities of any kind, not only place-based ones: a Raid Guild style DAO member can show "Guild: Raid Guild, Function: Cleric" and a neighbourhood member can show their block or association. It also gives stewards a lightweight "who belongs to which sub-team" answer before the Phase 25 Hats roles exist. One gap: it is display and filtering only; it does not grant permissions, so do not treat it as membership proof for treasury or voting.

### User segments
- Rules on profile fields, roles, organization membership; segment overview page; CSV export ([notes](https://www.drupal.org/project/social/releases/13.1.0)).
- Code check: the plugin code in `social_profile` and `social_user_export` imports classes from `Drupal\user_segments\...`, but that module is not in the Open Social repo or composer.json at 13.1.0, and `user_segments` returns 404 on the Drupal packagist feed ([check](https://packages.drupal.org/files/packages/8/p2/drupal/user_segments.json)). It is part of Open Social's hosted product. Result: the segment feature cannot be turned on from the public distribution.
- LocalNodes verdict: **Ignore**. For steward communication we have Open Social's email broadcast (`social_email_broadcast`) and group-level mailing; a segment engine would have to be built by us. If wanted, track as a separate small idea, not an upgrade benefit.

### Group management (including "bulk file upload")
- Group managers can edit and delete members' posts and albums; "Request to join" form is configurable per group type (required message, description, placeholder); managers can save their own unpublished topics and events; group lists filterable by name and creation date; member list sortable by joined and name and filterable by organization; group translations publish independently; many member-management fixes ([notes](https://www.drupal.org/project/social/releases/13.1.0)).
- Bulk file upload: the notes say "Members can drag and drop or select multiple files in one upload within a group. Each file gets its own name and pre-filled alt text." **UNVERIFIED which module does this.** In the 13.0.0..13.1.0 diff I found no new multi-file upload form or widget in `social_group`, `social_topic` or `social_album`; related commits are only "PROD-34814: Use file field description as alt text for node attachment images" and "Update book field_files to support images" (commit log). The alt-text wording points at photo and album uploads, not documents.
- Overlap with Phase 22: low. Our importer (`localnodes_import`) turns each uploaded file into a group Topic and feeds extracted text to search; I found nothing in Open Social 13.1 that creates indexed content from a multi-upload, so nothing replaces or competes with our 22-13/22-14 plans. Do **not** plan around this feature until someone clicks it on a 13.1 test site.
- LocalNodes verdict: group-manager edit/delete of member content and the per-type "Request to join" message: **Adopt now** (useful for stewards of invite-only guilds, no work). Bulk upload: **Ignore** (see above).

### Event stream ("webhooks") and backfill
- Release notes list topic, comment, post, like, follow, group membership, request, invite and event enrollment events with consistent actor payloads, plus a Drush backfill of history ([notes](https://www.drupal.org/project/social/releases/13.1.0)).
- Code check, and this changes the story: the events are CloudEvents sent to a message broker. `DispatcherInterface::dispatch()` is documented as "Dispatch events to Kafka" and the topic names look like `com.getopensocial.cms.topic.v1` ([DispatcherInterface.php](https://git.drupalcode.org/project/social/-/blob/13.1.0/modules/custom/social_eda/src/DispatcherInterface.php), [social_topic EdaHandler](https://git.drupalcode.org/project/social/-/blob/13.1.0/modules/social_features/social_topic/src/EdaHandler.php)). The only implementation it looks for is a class `Drupal\social_eda_dispatcher\Dispatcher`, which is not in the repo and is not on the Drupal packagist feed ([check](https://packages.drupal.org/files/packages/8/p2/drupal/social_eda_dispatcher.json)). `social_eda` itself is `hidden: true`. Each handler does nothing when no dispatcher exists (`if (!moduleExists('social_eda') || !$this->dispatcher) return`). The CloudEvents PHP SDK is not in Open Social's composer.json either (`grep -i cloudevent composer.json` returns nothing); UNVERIFIED how the handlers behave if the module were enabled without the SDK.
- So there is no webhook URL feature. What the public code does give is the event-shaping layer (payload types, stable IDs) and the backfill plugin and Drush commands (`social-eda:backfill-list` and siblings, queue `social_eda_backfill` on Advanced Queue).
- Synergies: (a) AI indexing: our `social_ai_indexing` already re-indexes through Search API; a change feed could replace polling, but the cost (write our own dispatcher, add the CloudEvents SDK) is larger than the gain today. (b) Federation (Phase 36 two-node spec): a CloudEvents stream is a reasonable wire format to evaluate; the `social_eda` event types are a ready-made vocabulary. (c) A DAO-facing "proposal passed" or "member joined" feed to Discord or Snapshot could use the same hook points.
- LocalNodes verdict: **Ignore now; Adopt later for Phase 36 (federation spec) as a design input**. If we ever want it earlier, the smallest path is a ~1 to 2 day custom module that implements `DispatcherInterface` and posts JSON to an HTTP endpoint (UNVERIFIED estimate, not prototyped).

### GraphQL (experimental)
- Upgraded to GraphQL 5; new event-type queries; `createTopic` and `updateTopic` accept organizations; staged uploads and hero images for topics and events; upload endpoints now need authorization; schema introspection is off by default; OAuth2 refresh tokens now cover the `menu` and `graphql` scopes. The notes say the API is experimental and "may change between minor versions" ([notes](https://www.drupal.org/project/social/releases/13.1.0)).
- New module `signed_file_upload` (resumable TUS upload to signed URLs) is in `modules/open_source`, with `core_version_requirement: ^9 || ^10 || ^11` ([info.yml](https://git.drupalcode.org/project/social/-/blob/13.1.0/modules/open_source/signed_file_upload/signed_file_upload.info.yml), [README](https://git.drupalcode.org/project/social/-/blob/13.1.0/modules/open_source/signed_file_upload/README.md)). It is aimed at developers and needs an integrator to create sessions.
- Our code does not reference GraphQL: grep of `html/modules/custom` for graphql, simple_oauth, graphql_oauth and device-detector finds only the `color` module mention in `localnodes_platform` (covered under risks).
- For the Nuxt frontend: the Nuxt app today is the sign-up and provisioning site (Stripe, Coolify), which does not read community content, so it has no use for this API. A future headless member app could use it; the experimental label and the breaking-change warning are reasons to wait.
- LocalNodes verdict: **Ignore** (leave `social_graphql` disabled). Revisit only if a decision is made to build a custom member UI. TUS upload is a possible **Adopt later** for Phase 22 follow-up only if big-file uploads time out (our per-file JSON upload plan 22-14 does not need it).

### Bundled contrib modules and dependency changes
From the composer.json diff between tags 13.0.0 and 13.1.0 ([13.0.0](https://git.drupalcode.org/project/social/-/blob/13.0.0/composer.json), [13.1.0](https://git.drupalcode.org/project/social/-/blob/13.1.0/composer.json)):
- Added: `drupal/meeting_api ^1.0@alpha`, `drupal/meeting_api_bbb ^1.0@alpha`, `drupal/login_tracker ^2.0`, `drupal/inline_entity_form ^1.0@RC`, `drupal/smart_trim ^2.1`, `drupal/video_embed_field 2.5.0`, `drupal/weight 3.6.0`, `npm-asset/fullcalendar ^6.1`, `matomo/device-detector ^3.13` (replaces `piwik/device-detector`), `goalgorilla/rich_text_json_exchange` (bundled library).
- Bundled into Open Social via composer `replace` (so standalone packages are removed): `drupal/social_course` (>=6.0.0 <=6.3.1), `drupal/social_kpi_lite` 4.1.3, `drupal/kpi_analytics` 3.1.4, `drupal/social_pwa` 2.1.13, plus `social_group_secret`.
- Major bumps: `drupal/graphql` 4.9.0 to ^5 (and `graphql_oauth` alpha3 to alpha4), `drupal/image_effects` ^4.0, `drupal/color` 1.0.3 to ^2.0@alpha, `drupal/group` 2.3.1 to 2.3.2, `drupal/search_api` ^1.37 to ^1.40, `drupal/views_bulk_operations` 4.3.4 to 4.4.4, `drupal/entity` 1.8.0 (security), `drupal/paragraphs` 1.21.0 (security; the release page text says 1.20.0, the composer.json at the tag says 1.21.0, I trust the tag), plus smaller bumps (admin_toolbar, metatag, pathauto, token, hux, data_policy, jquery_ui, etc.).
- Removed from composer.json: `webonyx/graphql-php >=14.5.0` (now pulled in by graphql 5).
- Course, KPI and PWA modules now ship inside the profile (`social_course*`, `social_kpi_lite*`, `kpi_analytics`, `social_pwa`, `activity_send_push`). They are not installed by default; see section 3.

### Removals and deprecations
- Deprecated: standalone `social_activity_filter`; its function moved into `social_activity` ([notes](https://www.drupal.org/project/social/releases/13.1.0)). We do not reference it. No module was removed outright.
- Gaia (Open Social's own AI): new since 13.0.0 in config only. There are optional config files `*.gaia_vector_index.yml` in six modules (`config/modify`), and optional fields `field_human_relevancy_score` and `field_human_relevancy_reasoning` on nodes, comments, posts. They depend on a module `gaia_vector_index` that is not on the Drupal packagist feed ([check](https://packages.drupal.org/files/packages/8/p2/drupal/gaia_vector_index.json)), so on our installs they stay inert. Commit log: "Gaia AI spam prevention", "Add Ask Gaia nav control and takeover wiring". LocalNodes verdict: **Ignore**; it does not collide with our `search_api.index.social_posts` and `social_comments` indexes (different index ID, `gaia_vector_index`, which we do not have). Worth knowing: Open Social's vendor is building a closed AI layer, so our open Gemini and Qdrant stack is a differentiator, not duplicated work.

### Content and community
- Role-based comment moderation when approval is on; reported content auto-unpublishes at a configurable threshold; Site and Content Managers can edit Featured Items regardless of creator; unverified users see only public activity in the stream; email notifications go out even when the recipient is offline; address field only required when the events map is on, so online-only events are easy; profile hover previews, summary field, optional self-introduction field on registration ([notes](https://www.drupal.org/project/social/releases/13.1.0)).
- Config handle for the auto-unpublish: `social_content_report.settings` key `unpublish_threshold`, default `0` in install config ([file](https://git.drupalcode.org/project/social/-/blob/13.1.0/modules/social_features/social_content_report/config/install/social_content_report.settings.yml)). What `0` means is UNVERIFIED (the schema label says "Whether the content is immediately unpublished if a user reports it", so 0 is probably "never").
- LocalNodes verdict: **Adopt now** for the stream change and the optional-address change (both directly serve online-only communities, PLACE-02). **Adopt later (Phase 29, graduated sanctions)** for the report threshold: the Phase 29 ladder (warning, mute, removal) can start from "N reports hides content pending steward review" instead of building a hide mechanism.

### Security-relevant changes in 13.1.0
GraphQL file upload endpoints require authorization; introspection off by default; stream shows only public content to unverified users; refresh-token scopes widened; dependency security updates for `drupal/entity` 1.8.0 and `drupal/paragraphs` 1.21.0 (commit log: "Security update drupal/entity to 1.8.0", "Security update drupal/paragraphs to 1.21.0"). The release page has no separate advisory section.

## 2. Adopt / later / ignore summary

| Item | Verdict | Reason |
|---|---|---|
| Core security bump (13.0.1 and 13.0.2, core 10.6.20) | Adopt now (Phase 20) | Allowed by constraint; patches apply; cheap |
| Custom-link online events | Adopt now | On by default after upgrade; serves online guilds and DAOs |
| BigBlueButton | Ignore | Needs a BBB server; alpha modules |
| Affiliation | Adopt now | Default on; fits guilds, towns, orgs |
| User segments | Ignore | Needs closed `user_segments` module |
| Group manager edit/delete, request-to-join form | Adopt now | Free, steward tools |
| Group bulk file upload | Ignore (UNVERIFIED) | Not found in code; probably images |
| Event stream and backfill | Ignore now; Phase 36 design input | Needs closed Kafka dispatcher |
| GraphQL 5 and signed uploads | Ignore | Experimental; Nuxt app does not read community content |
| Gaia AI config | Ignore | Needs closed module |
| `social_activity_filter` | Ignore | Deprecated |
| Content-report auto-unpublish | Adopt later (Phase 29) | Starter hide mechanism for sanctions |
| Self-introduction on sign-up | Adopt later (Phase 23) | Helps stewards vet new members |
| Secret groups (`social_group_secret`) | Adopt later with a test (Phase 25 or later) | See section 3 |

## 3. Enable by default vs leave opt-in

LocalNodes enables things through `localnodes_platform` dependencies, `config/install` and `hook_install()`; no entrypoint hacks (project `CLAUDE.md`). I could not read the live module list (no drush allowed), so "already default" below comes from the 13.1.0 profile's `install:` list ([social.info.yml](https://git.drupalcode.org/project/social/-/blob/13.1.0/social.info.yml)).

Already on with the profile, no work: `social_group_invite`, `social_group_request`, `social_event_invite`, `social_post_album`, `social_post_photo`, `social_profile` (with affiliation), `social_event` (now with `meeting_api_manual` custom link), `social_comment`, `social_like`, `social_mentions`, `social_search`, `social_queue_storage`, `social_advanced_queue`.

Turn on at install (new work, small):
- `social_content_report.settings:unpublish_threshold`: set a value after checking what 0 does (Phase 29 prep, can wait).
- Registration "Self Introduction" field shown: UNVERIFIED config key; the notes say Site Managers can show it. Do in Phase 23 so stewards see why someone wants in.
- Optional wording: relabel the affiliation "Organization" copy for non-place communities in `localnodes_platform` string overrides (PLACE-01); config names for those labels are in the `social_profile` install files listed above.

Leave opt-in (document in the organizer guide, do not enable): `meeting_api_bbb` (needs a server), `social_group_secret` and `social_secret_group_featured` (secret groups are useful for guild working groups but they hide content from non-members, so they must go through the Phase 22 leak matrix first; `LeakMatrixRagTest.php` exists as untracked in the tree), `social_course*` (learning groups, not in v4.0 scope), `social_pwa` (installable app and push), `social_kpi_lite*` and `kpi_analytics` (analytics; check what data leaves the site before enabling, UNVERIFIED), `social_graphql`, `graphql_oauth`, `signed_file_upload`, `social_eda` (hidden), `social_activity_filter` (deprecated; use `social_activity`).

## 4. Upgrade risk

### Core, PHP, Drupal 11
- 13.1.0 requires `drupal/core ^10.5.6` and `drupal/core-composer-scaffold ^10.5.6`, PHP `^8.3` ([composer.json](https://git.drupalcode.org/project/social/-/blob/13.1.0/composer.json)). Caret on 10.5.6 allows 10.6.20. Our lock is on 10.6.3 and PHP `^8.3`, so no change in PHP.
- No Drupal 11: `social.info.yml` says `core_version_requirement: ^9 || ^10`, and the `main` branch still has core ^10.5.6 ([main composer.json](https://git.drupalcode.org/project/social/-/blob/main/composer.json)).
- Drupal 10 end of life is the real clock: the 10.6.20 release page says "Drupal 10.6.x will receive security coverage until December 2026" ([release page](https://www.drupal.org/project/drupal/releases/10.6.20)), 10.6.20 itself was released 21 Oct 2026 with no security advisory listed. Open Social has not published a Drupal 11 line (UNVERIFIED whether one is announced; none on the branch list). Treat "what happens after December" as a milestone-level decision for Tom, not a 13.1 question.
- Our custom modules declare `core_version_requirement: ^10` (e.g. `localnodes_import.info.yml`), fine on 10.6.x.

### Core patches (dry-run against pristine core tarballs)
13.1.0 carries 19 core patches (13.0.0 had 18; the new one is #2708411, editor file-usage on translations, hosted on `multiverse.getopensocial.com`). I ran `patch --dry-run -l -p2` for each against core 10.6.3 and 10.6.20: **all 19 apply on both**. The two multiverse patches have Windows line endings and fail without `-l`; composer-patches applies them fine on 10.6.3 today (our `html/core/PATCHES.txt` lists #2107455 applied), so this is a test artifact only. Result: core 10.6.20 should not break patching. Not tested: the full composer solve (not allowed here).

### Our own patches
- `patches/group-core-comments-missing-comment-preprocess-keys.patch` (on `goalgorilla/open_social`): `git apply --check` against the 13.1.0 tree **succeeds**, so the bug is still unfixed upstream and we still need it.
- Our `drupal/ai`, `gemini_provider`, `ai_provider_deepseek`, `ai_vdb_provider_qdrant` patches do not touch Open Social files; no overlap.
- Open Social's new contrib patches: `group` #2942657 and `simple_oauth` #3574042 applied clean on the installed trees (group 2.3.1, simple_oauth 6.1.0). The `crop` patch #3293782 touches `src/Entity/Crop.php` and also applies at `-p1`. The `search_api` patch #2949022 changed from `-18` to `-21`; I could not dry-run it because our `search_api` is a `dev-1.x` checkout already carrying the older patch: UNVERIFIED.
- Dropped upstream: two `graphql` patches (#3488581, #3506885) are no longer listed because graphql 5 replaces the package.

### The one concrete conflict I found: simple_oauth
- Advisory [SA-CONTRIB-2026-296](https://www.drupal.org/sa-contrib-2026-296) (published today, rated critical): `simple_oauth` `>=6.1.0 <6.1.4` is affected (users who can create or edit OAuth consumers can get admin-level tokens); fixed in 6.1.4. Our lock has 6.1.0.
- Open Social 13.1.0 patches `simple_oauth` with #3574042 (written against 6.0.9). I tested it against the real 6.1.4 tarball: **3 of 4 hunks fail** in `AuthorizationServerFactory`, `ResourceServerFactory` and `Oauth2ScopeProviderFactory`, and `UserInfo.php` is detected as already applied. 6.1.4 already contains that fix, so the patch is obsolete. Composer will fail on it unless we add `extra.patches-ignore` for `goalgorilla/open_social` / `drupal/simple_oauth` in our root composer.json. On 13.0.x there is no such patch, so the bump to 6.1.4 is clean there. This is the main reason to do the security bump first.
- Is `simple_oauth` active on our sites? Only through `graphql_oauth` and `social_graphql`; UNVERIFIED whether they are enabled on our installs (needs `drush pml`, not run).

### Collisions between Open Social's bundle and our composer.json
- Our direct requires: `drupal/search_api ^1.40` (matches theirs), `drupal/key`, `drupal/ai*`, `symfony/http-client ^6.4.50`, `league/commonmark`, `fivefilters/readability.php`, plus web3 packages. None of these are in Open Social's require list, so no direct constraint clash.
- Package-level: locked `webonyx/graphql-php` is v14.11.10, required only by `drupal/graphql` 4.9.0 and Open Social 13.0.0; graphql 5.1.0 requires `^15.32.3` and `drupal/typed_data ^1.0 || ^2.0` ([graphql metadata](https://packages.drupal.org/files/packages/8/p2/drupal/graphql.json)). Our lock has `typed_data` 2.1.1, fine.
- New packages that appear in the lock: `meeting_api`, `meeting_api_bbb` (needs `bigbluebutton/bigbluebutton-api-php ^2.3`, `firebase/php-jwt ^7`), `login_tracker`, `inline_entity_form`, `smart_trim`, `video_embed_field`, `weight`, `matomo/device-detector`, `fullcalendar`. `firebase/php-jwt ^7` could clash with whatever our web3 or SIWE code pins: UNVERIFIED, needs a `composer update --dry-run` on a branch.
- `drupal/ai_file_to_text` (our Phase 22 extractor) requires core `^10.3 || ^11` and has no overlap with Open Social packages ([metadata](https://packages.drupal.org/files/packages/8/p2/drupal/ai_file_to_text.json)).

### Things we use that changed
- `drupal/color` 1.0.3 to 2.0.0-alpha1: `localnodes_platform_install()` calls `color_get_info()`, `color_get_palette()` and `color_scheme_form_submit()` for the brand palette. I diffed tags 1.0.3 and 2.0.0-alpha1 in `git.drupalcode.org/project/color`: only `.info.yml`, composer, CI and help text changed; the three functions are still defined in `color.module`. Low risk, but it is an alpha: re-run the 22-05 palette check after the upgrade.
- `drupal/image_effects` 3.6 to ^4.0: major version; any custom image-style config we have would be affected, but we ship none (grep of `localnodes_platform/config` shows only `color.theme.socialblue.yml` among these). Low risk.
- GraphQL, device-detector, `social_activity_filter`, `social_course`, `social_pwa`: no references in `html/modules/custom` (grep).
- Upgrade path: 13.1.0 adds many `hook_update_N` functions (`social_event_update_1300xx`, etc.); irrelevant for us because every instance is a fresh install (project `CLAUDE.md`).
- Advisories that hit us regardless of the Open Social version (found while checking): `drupal/ai` 1.3.x is unsupported and affected by [SA-CONTRIB-2026-269 to -273](https://www.drupal.org/sa-contrib-2026-269), including chatbot XSS and markdown-link XSS; fixed in 1.4.11 and 1.5.2. [SA-CONTRIB-2026-270](https://www.drupal.org/sa-contrib-2026-270) says the AI Search submodule (which our `ai_search.index.*` config uses) is deprecated in favour of standalone `ai_search`, and the access bypass needs Search API result caching plus a repeated search; the RAG tool path is not affected. Our lock has `drupal/ai` `dev-1.3.x`. This is a separate task from the Open Social upgrade but it should be sequenced with it because both change `composer.lock`.

## 5. Recommended path

1. **Step A: security bump on the current 13.0.x base (about 1 working day).** Move Open Social to 13.0.2 (`~13.0.0` already allows it), core to 10.6.20, `simple_oauth` to 6.1.4, and decide the `drupal/ai` move (1.4.11 or 1.5.2) in the same lockfile change. Re-run the Phase 22 harness. Put it in **Phase 20 (Production Baseline)**, because Phase 20 produces the known-good image that Phase 23 provisions from.
2. **Step B: Open Social 13.1.0 (about 3 to 4 working days, range 3 to 5).** Constraint change `~13.0.0` to `~13.1.0`; add `patches-ignore` for the obsolete `simple_oauth` patch; run `composer update` on a branch (dependency solve is the unverified risk: `php-jwt`, graphql 5 stack); fresh DDEV install; re-run the brand-palette check (color 2.x), the Phase 22 import and leak-matrix suites, and a manual pass over events (custom link) and profile affiliation. Put it between **Phase 22 and Phase 23** (a short inserted phase, for example 22.2), not inside Phase 22: Phase 22 has 32 plans and a test harness built against 13.0, and Phase 23's organizer test should run on the final base.
3. Decide by the end of Phase 24 what happens at Drupal 10 end of life in December 2026 (stay unsupported for a throwaway pre-launch fleet, or plan the Drupal 11 route once Open Social publishes one). I could not confirm any Open Social Drupal 11 plan.

Size caveat: the day counts are estimates from the diff size and the risks above, not from a trial upgrade. A trial `composer update --dry-run` on a branch (about half a day) would turn the largest unknown into a fact.

## What I could not verify
- Which module implements the group "bulk file upload", and whether it handles documents.
- Behaviour of `unpublish_threshold: 0`.
- Whether the CloudEvents handlers fail if `social_eda` is enabled without the SDK.
- Dependency solve results (`firebase/php-jwt ^7`, `symfony/http-client` interplay): requires composer.
- The `search_api` #2949022-21 patch against our `dev-1.x` checkout.
- Whether `simple_oauth`/`graphql_oauth` are enabled on live instances.
- Any Open Social announcement of Drupal 11 support.
