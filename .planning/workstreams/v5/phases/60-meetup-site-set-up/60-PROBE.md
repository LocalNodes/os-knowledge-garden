Phase base: 7ed4eafb36010653f852f8b60f26c36a3e627863
Probe commit: 92b0f696064482cabacf25dc0c1589e28a459cb8
PROBE: CONFIRMED

## Verdict

All six checks hold: Reading 1 shows the vocabulary, the three terms and the `config_modify` files present on site A; Reading 3 found `social_swiftmail.settings`; Reading 4 shows no Register in any state; Reading 5 found no ranking or run-of-activity block and no matching text; Reading 6 returned 200 with an author area that names no person; Reading 7 shows one skip line and the same read-back.

Plans the verdict changes: none. Plan 05's recipe text already takes its daily ids from this probe's table and says the table wins over the research list, and no plan from 02 to 09 names `member_added_by_event_organiser`, `event_request_approved` or `create_like_node_or_post_10302` or hard-codes a permission grant. Research A8 and F8 are partly contradicted by the readings (below); that is carried by the table and by Reading 1, not by a stop. Facts later plans must use instead of the research text:

- Plan 05 (daily table; its own text says the probe's table wins over research F5): use the Reading 3 table. It differs from research F5 and A8 in three ids: `member_added_by_event_organiser` is on the member form (daily), `event_request_approved` is not on it (stock), `create_like_node_or_post_10302` is not a message template on this site. `content_reported` is on the form only for a holder of `view inappropriate reports`, which no role holds on site A.
- Plan 05 (permission classification, Task 2): on a helper-built site no role holds `view inappropriate reports`, `close inappropriate reports`, `administer social_content_report settings`, `manage all enrollments` or `administer social_user_export` (Reading 1), although the module install hooks grant most of them; the platform's role protection is the likely reason (code-read). Plan 05 only classifies them for the administrator list and changes no grants, so its text stands; whether a site manager should hold them is for a later plan to decide.
- Plan 04 (pressure guard): the allow-list is the list under `## Placed block plugin ids`; the hero block's id carries a site-specific block-content uuid.
- `social_event_enrolments_export` owns no config entity (Reading 1); a test cannot name one for it.

A recipe-only path does not work on its own (Reading 2): the vocabulary, the report and enrolment views, the event fields and the four `config_modify` files are missing while three orphan term rows exist. This confirms research F1; the helper (enable first, read back, then recipe) stays.

## Sites

Site A: p60-probe-a on 127.0.0.1:38160
Site B: p60-probe-b on 127.0.0.1:38161

Site A is plan 01's site, image `localnodes-walk:92b0f69` (built from the probe commit). It was still running when this plan started, so it was not brought back or rebuilt. Site B is image `localnodes-walk:7ed4eaf` (the phase base: no recipes, the four modules off), built for this probe with `tests/walk/local.sh` and `WALK_KEEP_UP=1`; its walk finished with exit status 0.

Site A's read-back line, run before any reading:

`mods=4 terms=Abuse,Other,Spam daily=daily step=set`

Both sites carry the walk's seeds (accounts `a11y-member`, `walk-outsider` and the rest, demo events 22 to 31, flexible groups 1 to 14). No sign-in link, key or `.env` was printed; sign-in links went into a shell variable and straight to curl with a cookie jar.

## Reading 1: Helper path (site A, A1)

Site A was installed through the entrypoint helper: `drush en` of the four modules, read back, then `drush recipe`.

- Modules on: `social_event_an_enroll`, `social_event_max_enroll`, `social_event_enrolments_export`, `social_content_report` and `social_user_export` (pulled in as a dependency, D-18) are all on; `config_modify` is on.
- `config_modify.applied` as stored: 33 files. The four that belong to `social_content_report` are present: `social_content_report.authenticated_taxonomy_permissions`, `social_content_report.contentmanager_taxonomy_permissions`, `social_content_report.sitemanager_taxonomy_permissions`, `social_content_report.verified_taxonomy_permissions`.
- `taxonomy.vocabulary.report_reasons`: present.
- Terms in `report_reasons`: 7 Abuse, 8 Spam, 9 Other.
- Views shipped by the four modules and present: `views.view.manage_enrollments` (`social_event_an_enroll`), `views.view.report_overview` (`social_content_report`). `social_event_max_enroll`, `social_event_enrolments_export` and `social_user_export` ship no view.
- One config entity from each module:
  - `social_event_an_enroll`: `field.storage.node.field_event_an_enroll` (present, enforced by the module), `field.field.node.event.field_event_an_enroll`.
  - `social_event_max_enroll`: `field.storage.node.field_event_max_enroll`, `field.field.node.event.field_event_max_enroll`, `field.field.node.event.field_event_max_enroll_num`.
  - `social_event_enrolments_export`: owns no config entity at all (its folder holds only `.module`, `.install` and `src`). What it adds is an action plugin, `social_event_enrolments_export_enrollments_action`, which is present. Nothing in plan 05 can read a config id for it.
  - `social_user_export`: `social_user_export.settings`, `system.action.user_export_user_action`.
  - Also present: `social_event_an_enroll.settings`, `social_event_max_enroll.settings`, `social_content_report.settings`.
- Permissions the five modules define, and which roles hold them (read from `user.role.*`):

| Permission | Module | Held by |
|---|---|---|
| manage all enrollments | social_event_an_enroll | no role |
| view inappropriate reports | social_content_report | no role |
| close inappropriate reports | social_content_report | no role |
| administer social_content_report settings | social_content_report | no role |
| administer social_user_export | social_user_export | no role |

  `social_event_max_enroll` and `social_event_enrolments_export` define none. `social_content_report_install()` grants `view inappropriate reports` and `close inappropriate reports` to `contentmanager` and `sitemanager`, and `administer social_content_report settings` plus the three `report_reasons` term permissions to `sitemanager`; research F8 says `social_event_an_enroll` grants `manage all enrollments` to `contentmanager` and `sitemanager`. On site A no role stores any of those, and `sitemanager` holds no `create`, `edit` or `delete terms in report_reasons` either. The flag permissions the same install grants are there (`flag report_comment`, `flag report_node`, `flag report_post`), and `verified` holds `select terms in report_reasons`, `view term names in report_reasons` and `view terms in report_reasons`.
  Cause, from reading code and not shown by a run per permission: `_localnodes_platform_protect_private_groups()` in `localnodes_platform.install` runs after module installs and revokes from `sitemanager` and `contentmanager` every permission that `_localnodes_platform_house_permission_is_broad()` finds outside the role's allowed list. That the five above are on the revoked side is inferred from them being absent; the allowed list itself was not read. That a site manager therefore cannot open the report overview is inferred from the role config; the page was not opened.
  Related permissions the stock site does show: `sitemanager` and `administrator` hold `manage enrollments outside members-only groups` (a `social_event` permission); `sitemanager` and `administrator` hold `export localnodes site` (ours, not from these modules).

## Reading 2: Recipe-only path (site B)

Baseline before the recipe (module off) is Reading 4's first state and the member form read in Reading 3's note. On site B, built from the phase base, the repo's `recipes/` was copied to `/tmp/probe-recipes` and `drush recipe /tmp/probe-recipes/localnodes_meetup` was run on its own, with no `drush en` first. It exited 0 and printed "Applied LocalNodes meetup recipe."

Read afterwards:

- Modules: all five on (`social_event_an_enroll`, `social_event_max_enroll`, `social_event_enrolments_export`, `social_content_report`, `social_user_export`).
- `taxonomy.vocabulary.report_reasons`: MISSING.
- Terms: three term rows exist (Abuse, Spam, Other) although the vocabulary does not. The module's install hook created the rows; the recipe's module install skipped the vocabulary config.
- `config_modify.applied`: 29 files; none from `social_content_report` (the four `social_content_report.*_taxonomy_permissions` files are missing).
- Views: `views.view.manage_enrollments` absent, `views.view.report_overview` absent.
- Fields: `field.storage.node.field_event_an_enroll` and `field.storage.node.field_event_max_enroll` absent.
- Settings objects `social_event_an_enroll.settings`, `social_content_report.settings`, `social_user_export.settings`: present.
- `template_frequencies`: `{"create_comment_reply":"daily"}` (the recipe's config action ran).
- Read-back line on site B: `mods=4 terms=Abuse,Other,Spam daily=daily step=unset`. Only `step=unset` tells it from site A's line: the module count, the three terms and the daily key read the same on both paths, so that line cannot tell a recipe-only site from a helper-built one by itself; the vocabulary, views and fields above can.

Result: research F1 holds. The recipe on its own installs the modules without their config entities, vocabulary or `config_modify` files. The helper path (Reading 1) is what makes them present.

## Reading 3: Member email form (A8, A10; D-16)

- `social_swiftmail.settings` exists on site A (A10 holds) and on site B before the recipe. Site A stores `template_frequencies = {"create_comment_reply": "daily"}`; site B before the recipe stored none (null).
- The form was read from the rendered `/user/16/edit` page signed in as `a11y-member` (uid 16, roles authenticated and verified), on both sites.
- The form lists 21 selects: 18 message-template selects offering Never, Immediately, Daily, Weekly, and 3 community-update selects offering only Always and Never.

| id | label | on member form | proposed setting | reason |
|---|---|---|---|---|
| create_mention_post | A person mentioned me in a post | yes | stays immediate | a mention of the member (D-16) |
| create_mention_comment | A person mentioned me in a comment | yes | stays immediate | a mention of the member (D-16) |
| create_comment_reply_mention | A person replied to a comment where I am mentioned | yes | stays immediate | a mention of the member (D-16) |
| approve_request_join_group | My group membership request is approved | yes | stays immediate | confirms the member's own request (D-16) |
| user_was_enrolled_to_event | A user was enrolled for the event | yes | stays immediate | its text is "Congratulations! You are now enrolled in the event", the event sign-up confirmation (D-16) |
| background_process_finished | A background process (e.g. sending bulk emails) has finished | yes | stays immediate | confirms the member's own bulk action (D-16) |
| create_post_profile | A person created a post on my profile | yes | daily | every other form-listed id is daily (D-16) |
| create_comment_reply | A person replied on my comments | yes | daily | already set by the tracer, on site A reads Daily |
| create_comment_post_profile | A person commented on a post on my profile | yes | daily | D-16 |
| create_like_node_or_post | A person likes a post, topic, comment or event created by me | yes | daily | D-16 |
| member_added_by_event_organiser | An organizer added me to an event | yes | daily | D-16; it is on the form (research A8 said it was not) |
| create_comment_author_node_post | A person commented on content created or organised by me | yes | daily | D-16 |
| join_to_group | A person joins a group I am managing | yes | daily | D-16 |
| request_event_enrollment | A user request an enrollment for event | yes | daily | D-16 |
| activity_on_events_im_organizing | Activity on events I am organizing | yes | daily | D-16 |
| request_to_join_a_group | A person requests membership to a group I manage | yes | daily | D-16 |
| create_comment_following_node | A person commented on content I am following | yes | daily | D-16 |
| create_content_in_joined_group | A person created a post, event or topic in a group I joined | yes | daily | D-16 |
| content_reported | Inappropriate content reported | no (the form shows it only to a person holding `view inappropriate reports`; no role holds it, Reading 1) | stock (immediate) | not on the form, a member could not change it back |
| event_request_approved | Request approved event enrollment | no | stock (immediate) | not on the form (D-16) |
| localnodes_newsletter, event_enrollees, flexible_group_bulk_mailing | community updates | yes, as Always/Never | stock (Always) | not message templates; no Daily choice exists |

Counts: 12 daily (including `create_comment_reply`), 6 stay immediate, 2 email-destination templates are not on the form. The site has 20 email-destination message templates (18 on the form plus `content_reported` and `event_request_approved`).

Where this differs from research F5 and assumption A8: `member_added_by_event_organiser` is on the form; `event_request_approved` is not; `create_like_node_or_post_10302` is not a message template on this site. The id table above is the one plan 05 uses.

Stock row 53's "19 of 21": the form has 21 selects. 18 are message-template selects on the Immediately scale; 3 (two stock, plus our newsletter row) are community-update selects on an Always/Never scale (`SocialEmailBroadcast::FREQUENCY_IMMEDIATELY` is labelled "Always"). Inferred, not read on the stock site: stock has no newsletter row, so its form has 2 community-update selects; its member also saw `content_reported` (the form shows it to a holder of `view inappropriate reports`), which gives 19 template selects plus 2 community ones = 21. "19 stand on Immediately" is then the template selects, and the other two read "Always", not "Immediately". The two decompositions both give 21: on our sites (B before the recipe, and A) it is 18 template selects plus 3 community ones, with no `content_reported` because nobody holds the permission that shows it; on the stock site, as inferred, 19 plus 2. On site B (module off, no recipe) all 21 read the immediate value (18 labelled Immediately, 3 labelled Always); on site A all 21 do except `create_comment_reply`, which reads Daily. The stock check's module list and member permissions were not read here.

## Reading 4: Signed-out event wording (D-22)

Event 24 ("Neighbors' potluck supper"), fetched signed out, the sign-up area being the `hero-footer__cta` block of the event page:

| State | Sign-up area (buttons and links) | "Register" (any case) on the page |
|---|---|---|
| Site B, module off (baseline) | none (the enrol form holds only hidden fields; the event has no `field_event_an_enroll`) | no |
| Site A, module on, `field_event_an_enroll` = 0 | none (empty) | no |
| Site A, module on, `field_event_an_enroll` = 1 | one link: "Enroll" (opens `/node/24/enroll-dialog`) | no |

The field was set with php:eval on event 24 and restored to 0; a fetch after the restore matched the tick-off row. The page's other sign-up text for a signed-out visitor is the comment prompt "Please log in or sign up to comment." Register appears in none of the three states.

## Reading 5: Placed blocks and ranking (A9, D-14)

Default theme: `socialblue`. 73 enabled blocks in it on site A (id, plugin id, region):

| block id | plugin id | region |
|---|---|---|
| eventrequestsnotification_2 | event_requests_notification | content |
| exposedformfollowingfollowing | views_exposed_filter_block:following-following | complementary_top |
| exposed_form_groups_page_user_groups | views_exposed_filter_block:groups-page_user_groups | complementary_top |
| exposed_form_newest_groups_page_all_groups | views_exposed_filter_block:newest_groups-page_all_groups | complementary_top |
| membershipinvitenotification | membership_invite_notification | content |
| membershiprequestsnotification | membership_requests_notification | content |
| siwe_login | siwe_login_block | header |
| socialblue_accountheaderblock | account_header_block | header |
| socialblue_aideepchatchatbot | ai_deepchat_block | content |
| socialblue_ai_overview | social_ai_overview | complementary_top |
| socialblue_anhomepageheroblock | block_content:8bb9d4bb-f182-4afc-b138-8a4b802824e4 | hero |
| socialblue_breadcrumbs | system_breadcrumb_block | breadcrumb |
| socialblue_content | system_main_block | content |
| socialblue_event_add_block | event_add_block | complementary_top |
| socialblue_event_recap | event_recap_block | complementary_top |
| socialblue_exposedformeventsevents_overview | views_exposed_filter_block:events-events_overview | complementary_top |
| socialblue_exposedformgroup_eventspage_group_events | views_exposed_filter_block:group_events-page_group_events | complementary_top |
| socialblue_exposedformgroup_memberspage_group_members | views_exposed_filter_block:group_members-page_group_members | complementary_top |
| socialblue_exposedformgroup_topicspage_group_topics | views_exposed_filter_block:group_topics-page_group_topics | complementary_top |
| socialblue_exposedformlatest_topicspage_latest_topics | views_exposed_filter_block:latest_topics-page_latest_topics | complementary_top |
| socialblue_exposedformnewest_userspage_newest_users | views_exposed_filter_block:newest_users-page_newest_users | complementary_top |
| socialblue_exposedformtopicspage_profile | views_exposed_filter_block:topics-page_profile | complementary_top |
| socialblue_exposedformupcoming_eventspage_community_events | views_exposed_filter_block:upcoming_events-page_community_events | complementary_top |
| socialblue_exposed_form_search_content_page_sidebar | views_exposed_filter_block:search_content-page | complementary_top |
| socialblue_exposed_form_search_groups_page_sidebar | views_exposed_filter_block:search_groups-page | complementary_top |
| socialblue_exposed_form_search_users_page_sidebar | views_exposed_filter_block:search_users-page | complementary_top |
| socialblue_footer | system_menu_block:footer | footer |
| socialblue_groupheroblock | group_hero_block | hero |
| socialblue_group_add_block | group_add_block | complementary_top |
| socialblue_group_add_event_block | group_add_event_block | complementary_top |
| socialblue_group_add_topic_block | group_add_topic_block | complementary_top |
| socialblue_group_statistic_block | group_statistic_block | complementary_top |
| socialblue_localnodes_footer | localnodes_footer | footer |
| socialblue_local_actions | local_actions_block | complementary_top |
| socialblue_local_tasks | local_tasks_block | secondary_navigation |
| socialblue_mainnavigation | system_menu_block:main | header |
| socialblue_messages | system_messages_block | content |
| socialblue_pagetitleblock | social_page_title_block | hero |
| socialblue_pagetitleblock_2 | social_page_title_block | hero |
| socialblue_pagetitleblock_content | social_page_title_block | title |
| socialblue_postblock | post_block | hidden |
| socialblue_postongroupblock | post_group_block | hidden |
| socialblue_postonprofileblock | post_profile_block | hidden |
| socialblue_profile_hero_block | profile_hero_block | hero |
| socialblue_profile_statistic_block | profile_statistic_block | complementary_top |
| socialblue_search_block_hero | search_hero_block | hero |
| socialblue_search_content_block_header | search_content_block | content_top |
| socialblue_sitebranding | system_branding_block | header |
| socialblue_titlewithsortsblock | title_with_sorts_block | content |
| socialblue_topic_add_block | topic_add_block | complementary_top |
| socialblue_views_block__activity_stream_block_stream_homepage | views_block:activity_stream-block_stream_homepage | content |
| socialblue_views_block__activity_stream_group_block_stream_group | views_block:activity_stream_group-block_stream_group | content |
| socialblue_views_block__activity_stream_profile_block_1 | views_block:activity_stream_profile-block_1 | content |
| socialblue_views_block__events_block_events_on_profile | views_block:events-block_events_on_profile | complementary_bottom |
| socialblue_views_block__event_enrollments_event_enrollments_socialbase | views_block:event_enrollments-event_enrollments | complementary_top |
| socialblue_views_block__groups_block_user_groups | views_block:groups-block_user_groups | complementary_bottom |
| socialblue_views_block__group_members_block_newest_members | views_block:group_members-block_newest_members | complementary_bottom |
| socialblue_views_block__latest_topics_default | views_block:latest_topics-block_latest_topics | complementary_bottom |
| socialblue_views_block__latest_topics_group_topics_block | views_block:latest_topics-group_topics_block | complementary_bottom |
| socialblue_views_block__newest_groups_block_newest_groups | views_block:newest_groups-block_newest_groups | complementary_bottom |
| socialblue_views_block__newest_users_block_newest_users | views_block:newest_users-block_newest_users | complementary_bottom |
| socialblue_views_block__topics_block_user_topics | views_block:topics-block_user_topics | complementary_bottom |
| socialblue_views_block__upcoming_events_block_community_events | views_block:upcoming_events-block_community_events | complementary_bottom |
| socialblue_views_block__upcoming_events_block_my_upcoming_events | views_block:upcoming_events-block_my_upcoming_events | complementary_bottom |
| socialblue_views_block__upcoming_events_upcoming_events_group | views_block:upcoming_events-upcoming_events_group | complementary_bottom |
| socialeventinviteblock | social_event_invite_block | hidden |
| socialgrouptagsblock | social_group_tags_block | content |
| socialinviteactionsblock | social_invite_actions_block | hidden |
| socialtagsblock | social_tags_block | complementary_top |
| social_ai_related_events | social_ai_related_content | complementary_bottom |
| social_ai_related_topics | social_ai_related_content | complementary_bottom |
| views_block__group_managers_block_list_managers | views_block:group_managers-block_list_managers | content |
| views_block__managers_event_managers_2 | views_block:managers-event_managers | complementary_bottom |

Sort fields of the views blocks among them (display-level sorts):

- views_block:activity_stream-block_stream_homepage | sorts: activity_field_data.created DESC
- views_block:activity_stream_group-block_stream_group | sorts: activity_field_data.created DESC
- views_block:activity_stream_profile-block_1 | sorts: activity_field_data.created DESC
- views_block:events-block_events_on_profile | sorts: node__field_event_date.field_event_date_value ASC
- views_block:event_enrollments-event_enrollments | sorts: (none)
- views_block:groups-block_user_groups | sorts: groups_field_data.created DESC, groups_field_data.label ASC
- views_block:group_members-block_newest_members | sorts: group_relationship_field_data.created DESC
- views_block:latest_topics-block_latest_topics | sorts: node_field_data.created DESC
- views_block:latest_topics-group_topics_block | sorts: node_field_data.created DESC
- views_block:newest_groups-block_newest_groups | sorts: groups_field_data.created DESC, groups_field_data.label ASC
- views_block:newest_users-block_newest_users | sorts: profile.created DESC
- views_block:topics-block_user_topics | sorts: node_field_data.created DESC
- views_block:upcoming_events-block_community_events | sorts: node__field_event_date.field_event_date_value ASC
- views_block:upcoming_events-block_my_upcoming_events | sorts: node__field_event_date.field_event_date_value ASC
- views_block:upcoming_events-upcoming_events_group | sorts: node__field_event_date.field_event_date_value ASC
- views_block:group_managers-block_list_managers | sorts: (none)
- views_block:managers-event_managers | sorts: (none)

The blocks without a sort list (`event_enrollments`, `group_managers`, `managers`) list enrolments or managers and carry no ranking field. Every sorted list sorts by creation date or event date; none sorts by a count, a score or a rank.

Visible-text scan (streak, points, rank, leaderboard, top members, most active, missing out, don't miss, reward; case-insensitive), signed in as `a11y-member`, on the home page (`/`), group 1 (`/group/1`, which lands on `/group/1/about`), event 24, the member's profile (`/user/16`, which lands on its stream) and also `/stream` and `/explore`: no line matched on any page, so none in member-written content and none in the site's own interface. The scan was checked on a page holding "Top members this week" and "Streak: 3 days"; it printed both.

## Placed block plugin ids

- account_header_block
- ai_deepchat_block
- block_content:8bb9d4bb-f182-4afc-b138-8a4b802824e4
- event_add_block
- event_recap_block
- event_requests_notification
- group_add_block
- group_add_event_block
- group_add_topic_block
- group_hero_block
- group_statistic_block
- local_actions_block
- local_tasks_block
- localnodes_footer
- membership_invite_notification
- membership_requests_notification
- post_block
- post_group_block
- post_profile_block
- profile_hero_block
- profile_statistic_block
- search_content_block
- search_hero_block
- siwe_login_block
- social_ai_overview
- social_ai_related_content
- social_event_invite_block
- social_group_tags_block
- social_invite_actions_block
- social_page_title_block
- social_tags_block
- system_branding_block
- system_breadcrumb_block
- system_main_block
- system_menu_block:footer
- system_menu_block:main
- system_messages_block
- title_with_sorts_block
- topic_add_block
- views_block:activity_stream-block_stream_homepage
- views_block:activity_stream_group-block_stream_group
- views_block:activity_stream_profile-block_1
- views_block:event_enrollments-event_enrollments
- views_block:events-block_events_on_profile
- views_block:group_managers-block_list_managers
- views_block:group_members-block_newest_members
- views_block:groups-block_user_groups
- views_block:latest_topics-block_latest_topics
- views_block:latest_topics-group_topics_block
- views_block:managers-event_managers
- views_block:newest_groups-block_newest_groups
- views_block:newest_users-block_newest_users
- views_block:topics-block_user_topics
- views_block:upcoming_events-block_community_events
- views_block:upcoming_events-block_my_upcoming_events
- views_block:upcoming_events-upcoming_events_group
- views_exposed_filter_block:events-events_overview
- views_exposed_filter_block:following-following
- views_exposed_filter_block:group_events-page_group_events
- views_exposed_filter_block:group_members-page_group_members
- views_exposed_filter_block:group_topics-page_group_topics
- views_exposed_filter_block:groups-page_user_groups
- views_exposed_filter_block:latest_topics-page_latest_topics
- views_exposed_filter_block:newest_groups-page_all_groups
- views_exposed_filter_block:newest_users-page_newest_users
- views_exposed_filter_block:search_content-page
- views_exposed_filter_block:search_groups-page
- views_exposed_filter_block:search_users-page
- views_exposed_filter_block:topics-page_profile
- views_exposed_filter_block:upcoming_events-page_community_events

## Reading 6: Welcome author backstop

A first attempt put the topic in group 1; the walk member is not a member of group 1 and got HTTP 403, which is the correct answer for group-only content, so that attempt says nothing about the backstop. The topic was deleted.

The reading: one published topic owned by uid 0 in group 6 ("A11y Garden", of which `a11y-member` is a member), relationship `group_node:topic`, visibility `group`, type News (term 4), body in `plain_text`. Fetched as the walk member: HTTP 200, title and body shown. Signed out the same URL answers 307 (to sign in). The author area of the page (`metainfo__avatar` and the name span) is empty: no person's name and no "Anonymous" is shown; the header line reads "News", "29 November 2026", "Group", "in group A11y Garden". The topic was deleted afterwards (checked: none left).

## Reading 7: Resume

On site A: state key `localnodes.install_complete` read (was set), deleted (read back as null), the opensocial container restarted, and the site answered at `/user/login` with HTTP 200 afterwards.

- `docker logs`, count of `Recipe localnodes_meetup already applied; skipping.`: 0 before the restart, 1 after.
- Count of `Applying recipe localnodes_meetup` in the same log: 1 (the first install's line; no second application).
- Read-back line after the restart: `mods=4 terms=Abuse,Other,Spam daily=daily step=set`.
- `localnodes.install_complete` was set again by the restart.

## Not read

- `social_content_report` ships a fifth `config/modify` file (`social_content_export.add_vbo_actions_from_content_report`); only the four taxonomy-permission files were looked for in `config_modify.applied`.
- What the `/node/24/enroll-dialog` page behind the "Enroll" link says to a signed-out visitor; only the event page's own sign-up area was read.
- The stock check site's module list and member permissions (for the "19 of 21" decomposition).
- Site B's stopped containers and volumes hold the recipe-only state, not a clean baseline; they are not a baseline for a later read.

## PHPUnit runner

The lane's DDEV project is `ln-meetup-setup` (untracked `.ddev/config.local.yaml`, which holds only `name: ln-meetup-setup` and is excluded by the repository's own exclude file). `ddev start` and `ddev composer install` both succeeded. The web container is `ddev-ln-meetup-setup-web`. The built webserver image tag is `ddev/ddev-webserver:v1.25.5-ln-meetup-setup-built`, the same as the one later plans use; it does not differ. Other tags built: `ddev/ddev-dbserver-mariadb-10.11:v1.25.5-ln-meetup-setup-built`, `solr:9-ln-meetup-setup-built`. This project counts toward the two-site limit from here on.

Teardown: both probe sites were stopped with `tests/walk/site.sh stop` (site A with the probe commit, site B with the phase base). The stopped containers and the volumes were kept; each project's own two networks (`p60-probe-a_walk`, `p60-probe-a_walk-edge`, `p60-probe-b_walk`, `p60-probe-b_walk-edge`) were removed by name. Nothing else was touched.

## Journey lead's reading of the verdict (29 November)

CONFIRMED stands. The readings that differ from research A8 and F8 (`member_added_by_event_organiser` is on the member form; `create_like_node_or_post_10302` is not a template here) change only plan 05's daily list, which already follows this probe's table. "No role holds the new module permissions" agrees with D-18 (no new grants); who closes reports is Phase 62's (DISC-06), and plan 05 carries it as a launch-gate row. None of these touches the recipe path this probe was built to prove.
