# Feed guard findings: do the two leak paths expose anything on main today? (2026-11-24 late; unverified, code reading unless a section says it was run)

For the chief (msg_2c762a2c382d). Read from code only: our filter on this branch (same as main for these files) and Open Social 13.1.0 installed in the `p253-templates` worktree (its `composer.lock` matches main's). Nothing was run on a live site.

## Answer

**No exposure found today for existing content** (posts, comments, events, topics in a private or secret group). Neither path lets a non-member see private-group items now, because every activity Open Social creates for content placed in a group carries that group as its recipient, and the community activity path refuses anything in a group. **Both paths become real once a new kind of item arrives whose activity has no recipient group**, and the most likely way to get one tonight is a comment on a proposal: that one is graded HIGH for v4 phase 43.

| Path | Today, existing content | Once proposals and their comments exist |
|---|---|---|
| 1. Home stream: empty OR group | LOW (no exposure found) | HIGH if a proposal activity lacks its group |
| 2. Explore and group streams: comment activities with no recipient group | LOW (no exposure found) | **HIGH** if proposal comments reuse the ordinary comment type |

## Path 1: home stream, empty OR group

**Where:** `html/modules/custom/localnodes_platform/src/Plugin/views/filter/HouseActivityHomepageFilter.php:43-98` (the OR group and the hidden-types list) and `:111-127` (recipient user and recipient group conditions).

**Mechanism:** for a signed-in user, the OR group collects the node, post and comment ids they may see. If all three lists are empty, the OR group is not added (`:96-98`); only "type NOT IN (node, post, comment)" (`:86-88`) and the recipient conditions remain: recipient user is the viewer or none (`:113-117`), recipient group is one of the viewer's groups or none (`:120-125`).

**Today:** an activity of another type (for example a group join) with a private group as its recipient is still kept from non-members by `:120-125`. Activities about content in a group always carry the group: `GroupActivityContext::getRecipients()` sets the group from the related entity (`activity_basics/src/Plugin/ActivityContext/GroupActivityContext.php`, getRecipients and isValidEntity), and a comment resolves to its commented entity's group (`social_group/src/SocialGroupHelperService.php:133-149`). The community path, the only one that writes activities with no recipient group to the home and explore streams (`message.template.create_{topic,event,post}_community`, `create_comment_community_{node,post}`), refuses anything placed in a group or posted to a group (`activity_basics/src/Plugin/ActivityContext/CommunityActivityContext.php:43-55`). Who gets an empty OR group at all: a signed-in user who can see no node, no post and no comment on the site, which on a pilot is close to nobody (every member is in the everyone-group).

**Scenario that would leak:** a proposal activity written with no recipient group (target type `governance_proposal`, not in the hidden list). A member who can see no node would get it on their home stream. A member who can see some nodes would not see it at all, because then the OR group admits only node, post and comment ids. So a proposal item is either invisible or, in the empty case, unguarded. **Grade for a small invited pilot: LOW today; HIGH for phase 43 if the recipient group is not set.**

## Path 2: explore and group streams, comment activities with no recipient group

**Where:** Open Social `activity_viewer/src/Plugin/views/filter/ActivityPostVisibilityAccess.php:233-237`: for a verified user with "access comments", any comment activity whose recipient group is empty is admitted, with no check on the commented entity.

**Today:** comment activities with an empty recipient group come only from the community templates `create_comment_community_node` and `create_comment_community_post` (bundles `comment-comment`, `comment-post_comment`; destinations explore and profile streams, email). Their context refuses a comment whose commented entity is placed in a group or is a post to a group (`CommunityActivityContext.php:34-55`). So comments on private-group topics, events and posts always go through the group path with the group set, and `ActivityPostVisibilityAccess.php:222-229` shows those only to members of that group.

**Scenario that would leak (concrete):** lane p43 adds comments to proposals using the ordinary `comment` comment type. A `governance_proposal` is not placed in its group through a group relationship (it carries its own group reference), so `CommunityActivityContext::isValidEntity()` finds no `GroupRelationship` (`:44`) and returns TRUE, and `GroupActivityContext::isValidEntity()` returns FALSE (not group content, not a post, no relationship). If a community comment template matches that comment, the activity is written with no recipient group to the explore stream, and `:233-237` shows "X commented on <proposal>" to every verified member of the site, including members outside a private or secret group. **Grade for a small invited pilot: LOW today; HIGH for phase 43** if proposal comments reuse the `comment` type or any template with the community context.

**What prevents it:** a new comment type for proposals; its own message template with the group context only and its recipient group always set; no community context; an explicit exclusion from the assistant's comment index (`localnodes_platform/config/install/search_api.index.social_comments.yml` takes every comment bundle); and a test that a member outside a private group sees neither the proposal item nor a comment activity on the explore, home and group streams.

## Not verified (said plainly)

- Nothing here was run on a site; the grades rest on reading the code paths above.
- Timing edge, not checked either way: content created by a script or importer and attached to its group only after Open Social's activity queue has processed it would be judged by the community path as "not in a group". The normal form flow and our loaders were not traced for this. If the chief wants certainty for existing content, the cheapest check is on a test site: create a topic in a private group through the importer and through the form, run cron, and look at the explore stream as a member of another group.
- `ActivityExploreVisibilityAccess`, `ActivityNotificationVisibilityAccess` and `ActivityRow` were not read.

## NOT CONFIRMED by live test (11-24): third path, the profile stream (unverified, code reading; grade withdrawn)

**Live test by the profile-stream-guard worker (chief msg_2334e5432d30): no leak.** Views builds the filter handler from views data, not from the config `plugin_id`: `activity_creator_views_data()` maps the field `activity_post_visibility_access_filter` to `ActivityPostVisibilityAccess`, so the empty `ActivityVisibilityAccess` never runs on the profile view. A site member outside a hidden or members-only group sees nothing from it there; a signed-out visitor is redirected. The worker is still checking explore, community, group-as-outsider, notifications (the one view that really uses the empty class) and digests. The original code-reading text follows, kept for the record; its MEDIUM/HIGH grade is withdrawn.

### (Original, superseded) a third path, the profile stream

Found while reading the classes this file listed as "not read" (phase 3 research C5, then checked by the lead). **This changes the answer above for existing content.**

**Where (Open Social 13.1.0):**
- `social_activity/config/optional/views.view.activity_stream_profile.yml:166,176`: the profile stream uses filter `activity_visibility_access`, and that filter's `query()` is empty (`activity_viewer/src/Plugin/views/filter/ActivityVisibilityAccess.php:30-45`).
- `activity_viewer/src/Plugin/views/argument/ActivityProfileArgument.php`, `query()`: admits every activity the profile's owner authored with no recipient user, with Open Social's own note `// @todo Add condition for posts in a group as well (do not show them).`
- The group templates send to the profile stream: `message.template.create_topic_group.yml:11-13` (`stream_profile`). So do `create_event_group`, `create_post_group`, `create_book_group`, `create_comment_group_node` and `create_comment_group_post`.
- No access check on render: `ActivityAccessControlHandler` (`activity_creator/src/ActivityAccessControlHandler.php:56-79`) is not called by the views row (`ActivityRow.php:75-98` only picks a view mode), and none of our modules overrides the profile stream.

**Concrete scenario:** Ana is a member of the members-only group "Mendwell Stewards Circle" and creates a topic in it. Ben is a verified member of the site and not in that group. Ben opens Ana's profile stream. The stream lists the activity, and its text reads "Ana created a topic in **Mendwell Stewards Circle**" (template text at `create_topic_group.yml:27`: author, group link and group title). The topic card itself is most likely hidden from Ben, because the entity reference display checks his view access, but that was not traced. The same holds for events, posts and comments in the group. For a secret group, the group's name and existence are what leaks.

**Grade for a small invited pilot: MEDIUM today.** What leaks is the group's name and the fact and time of a member's activity there, not the content. It is HIGH for secret groups, whose existence is itself the secret. **Not run on a site**: the next step is a 5-minute check on a test site. Make a topic in the members-only demo group as one user, then open that user's profile stream as a member outside the group, and read what shows.

**Fix point:** our own filter for the profile view (as `HouseActivityHomepageFilter` does for the home stream, swapped in through `hook_views_plugins_filter_alter`, `localnodes_platform.module:844-848`), applying the same recipient-group membership condition. For proposals (p43) the rule stays: no `stream_profile` destination.

Path 1 and path 2 above stand as written.
