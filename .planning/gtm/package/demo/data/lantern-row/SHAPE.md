# Lantern Row Housing Co-op: data shape

Source: `WILLOW-HOUSE-DEMO-CONTENT.md` in the parent demo directory, read 12 November 2026. Line ranges below refer to that unchanged pack including its loader additions. Fresh UUIDs are stable fixture identities, not existing Drupal IDs. Everything is fictional except the explicitly requested Wikipedia reference; every email is under example.invalid. This is data and a static check, not a Drupal load or runtime pass.

## Existing-demo input

`entity/*.yml` use the shipped UUID-keyed mappings: the outer key equals `uuid`. Sources read: `/tmp/rm-edit/html/modules/custom/boulder_demo/content/entity/` and its DemoContent subclasses; inherited implementation in `/home/dev/Code/localnodes/fresh3-p222/html/profiles/contrib/social/modules/custom/social_demo/src/`. The imported module is not copied or changed.

| File / fields | Meaning and source |
|---|---|
| user: name, mail, first_name, last_name, function, self_introduction | Username/email mechanically derived from the fictional pack name; role text comes from its People row. Thawfest has first names only, so last_name is empty. |
| user: roles, image, phone_number, expertise, interests, address | No staff grant, portrait, telephone, taxonomy or address is invented: roles/list fields empty, image null, address empty. DemoUser supplies authenticated and sets its demo password to its username; no credential is stored here. |
| group: label, uid, description, members, managers | Exact group name/About body and explicit seeded memberships. uid/managers use the pack organizer as load owner; where unspecified, the named coordinator below is a technical owner choice, not a new claim of elected authority. |
| group: field_flexible_group_visibility, field_group_allowed_join_method, field_group_allowed_visibility | public = listed with public About; members = hidden organizers group. Joining maps open to direct, invitation-only to added, request to request. Item audiences stay separate: public/community/group; members-only maps to group. Allowed item audiences are the audiences actually used by that group in this pack; an activity-only group defaults to group-only. This is fixture input, not a new promise about actual site permissions. |
| topic: title, body, group, field_content_visibility, field_topic_type | Exact library heading (Thawfest L-numbers removed), member body only, source group/audience; HTML rendered from the supplied Markdown, Reference type. Keeper is uid if stated, otherwise the group load owner; original bylines stay in the body. No loader notes or answer bank is included. |
| event: title, body, group, uid, field_event_location, field_event_address | Exact event title, supplied description (empty if none), group/audience and fictional room/place. Creator is group load owner; address is empty because no street address was supplied. |
| dates: created, field_event_date, field_event_date_end | Social demo `date|HH:MM` strings. Offsets are relative to installation; next saturday preserves Willow's first Saturday after install. created defaults are ingestion metadata, not a new historical date. A null event end is deliberately unknown; see limitations. |
| event-enrollment: uid, field_account, field_event, field_enrollment_status | One row per named Going person, status 1; event and person UUID references. No group membership is added by enrollment. |
| post: uid, field_post, group, field_visibility, created | Exact quoted post body; audience code public=1/community=2/members-only=3; Willow's unsigned heading days mean days before install. Post has no native title field; original text is not turned into an invented headline. |
| comment: uid, body, entity_id, entity_type, field_name, created | Each exact supplied comment, attached to its post by UUID; post_comment / field_post_comments. Missing comment clocks are technical load clocks, not alleged times of conversation. |
| quick-poll: question, uid, group, created, choices, answers | Shipped Boulder quick-poll plugin shape; choice indexes start at 0, account assignments stay as specified. Not-answered bookkeeping is not a poll choice. Its stock plugin cannot apply closure dates; see sidecar. |
| private-message: members, messages | Shipped private-message plugin shape; Willow only, Grace/Marcus, exact four messages. No new participants. |

## Adapter-only YAML (never pass to a native plugin)

`feature_required` names the feature a decision or fund fixture needs; it is a loader prerequisite, not a claim that the feature is enabled.

Every root YAML is another UUID-keyed mapping. `source.pack` plus inclusive `source.lines` gives its pack provenance. Fields named group, uid/person/raised_by, opening_roster, approvers/approvals and references point to UUID definitions in this same site folder.

- `decisions.yml`: title, group/visibility, raised_by, opened_day/closes_day, proposal, opening_roster, minimum_responses, state and every response {uuid, person, choice, note}; no_response is recorded explicitly; note_kind=context marks a supplied explanation, not a member response. A block requires its source reason. replaces links Willow's revised guest decision to the failed round. Consensus is not re-encoded as For/Against or as an automatic payment.
- `fund-history.yml`: one sample fund; Practice Money/PRACTICE, no value, approvers and sample threshold. Each history row gives signed amount, day, exact what_for, decision UUID/title when one exists, approvals, status and explicit balance. The sole incoming amount is 1,000 PRACTICE once at creation, with no later contributions or top-ups. Pending is not deducted; the creation grant has no decision. The checker rejects any second grant or later incoming amount and checks the pending-payment projection. Willow's pending tap preserves its source exception. This is the one canonical PRACTICE restatement, not an additional history or a request to mint/send. 
- `imports.yml`: target page UUID/title/group/visibility, source URL, licence, credit and citation question; no article body. Importer must fetch it and create provenance/Source box.
- `guides.yml`: target page UUID/title/group/visibility and source_file; titles only. Load the member body from USING-THIS-SITE-1112.md, not that whole evidence file.
- `group-rules.yml`: rule-page UUIDs plus exact rule text, joining and sample decision UUIDs for each group. The text is already present in native topic bodies; this adapter copy is not a second library page. apply_sample_decisions_as_defaults is false: sample round rules are not an invented global policy. A loader must translate the group-specific text into its rules model; this job does not supply a rules implementation. everyone_flag is true only for Thawfest's explicit everyone group; other groups have null because seeded membership is not an automatic-joining policy.
- `poll-state.yml`: native poll reference, open/closed/unspecified state, close day if stated (Willow gives no close date) and unanswered person UUIDs; apply closure before showing the demo.
- `post-state.yml`: native post reference and the pack's pin flag; the native post plugin does not apply it.
- `like-counts.yml`: native post reference and target_count only. Pack authors did not assign liker identities, so actor_assignments is null; do not fabricate named votes to reach a count.

## Limits the existing shape cannot resolve

Decisions, fund records, imported provenance and guide loading require adapters. Poll closure, post pins and aggregate like totals need their sidecars applied. No owner role/record or export confirmation is granted by group membership; use the separately checked owner flow. Date offsets appearing inside page/post bodies must be replaced at load time; the native plugins do not interpolate prose. Closed polls must not be exposed temporarily as open. The fund sample balances need fixture support; the automatic starter grant alone is not this history.

- Event “Fridge clear-out” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Shared dinner (Owen cooking)” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Work day: clear the back yard” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “House meeting” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Seed swap and garden plan for spring” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Tool-share day” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Quarterly co-op meeting” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.

Group technical load owners: Co-op common room → Sam; Willow House → Sam; Rowan House → Nell; Co-op Repairs → Ana.

Page accounting: 14 native topics + 1 deferred import + 8 deferred guides = **23**; these last nine have no duplicate native body. The checker validates definitions and fixture invariants, not live retrieval, indexing, privacy or transfer success.

## Record provenance

Enrollments use the source row of their `field_event`; each row lists every named attendee. Post/poll sidecars carry their own `source` lines. Nested decision responses and fund rows carry individual `source` lines too.

| Kind / field family | UUID | Pack title/name | Pack lines |
|---|---|---|---|
| user | `b8963366-a516-4bd2-b545-1cea263bc859` | Ana Kowalski | 25–25 |
| user | `d8a836bc-0d1a-41ab-a42e-110fbbb5ee5c` | Jo Sutherland | 26–26 |
| user | `41bdd5a3-b183-4120-8d31-a2447c8757e1` | Rosa Martins | 27–27 |
| user | `9070d9de-6644-46ae-8c7e-50716e8dfd84` | Sam Okafor | 28–28 |
| user | `a7f4cd7f-3076-425c-b052-28048648a454` | Mei Chen | 29–29 |
| user | `dfeab05a-4e26-4c70-a918-adbff3104d18` | Liam O'Brien | 30–30 |
| user | `8c6e17aa-5bb6-4f5c-8d23-a33e9d9c635f` | Grace Adeyemi | 31–31 |
| user | `139298ed-4f8e-49ab-994c-2c5fb6117f5f` | Marcus Bell | 32–32 |
| user | `b6fffa4d-bc95-4d1f-9d5a-8c2187feb455` | Farah Haddad | 33–33 |
| user | `339ec9f4-b107-4165-8e73-0edb9253bb2e` | Pete Lindqvist | 34–34 |
| user | `13d5ed06-1442-4613-8bcd-de213a0e0293` | Owen Price | 35–35 |
| user | `ca7ebede-0f4c-4e60-a921-4dc94c203db3` | Ines Duarte | 36–36 |
| user | `bfc9de5e-e309-4307-a207-9caa5a826eaa` | Nell Patel | 44–44 |
| user | `f4a6c4b7-3c26-43d9-bd6c-f609f95d73d8` | Ben Ivers | 45–45 |
| user | `13ba1c40-5647-4f5a-9c03-80a8f697e790` | Tessa Moreno | 46–46 |
| user | `0f4efd66-e78f-45f1-8dfe-f020182d1f55` | Ari Mensah | 47–47 |
| user | `60094548-e91e-4fa8-8bb9-933fab340b3c` | Kit Novak | 48–48 |
| user | `53c559cd-7844-46da-80eb-ce802cd3e34b` | Leah Tan | 49–49 |
| user | `7489783b-7e23-4de6-92aa-8dc205ec108f` | Omar Vale | 50–50 |
| group | `cc5c4e0d-6bf1-4930-b736-96fd7d2eab2d` | Co-op common room | 60–71 |
| group | `0e1ab3bf-8944-4d4c-832e-71c6cac308f6` | Willow House | 61–75 |
| group | `4995fa17-ec83-4b34-936e-03e0e559815b` | Rowan House | 62–79 |
| group | `fd3a5994-616b-42e9-b06c-d429f7ce6080` | Co-op Repairs | 63–83 |
| topic | `3a593310-9622-46f0-9ad2-38d5139a1465` | House minutes | 89–137 |
| topic | `0d2fe151-a0b2-470e-9796-03c5daaea9a0` | Repair log | 139–160 |
| topic | `d294588d-0fc4-4df4-8eb8-c50caa4f1406` | Bylaws | 162–196 |
| topic | `2aae2f0d-34f3-46cd-9410-7bed95189877` | House rules | 198–224 |
| topic | `918c68e1-d040-453a-8e49-7321c3609d83` | Budget | 226–276 |
| topic | `6603bc81-d8d6-43ca-bb65-c4301a44f93f` | Handbook | 278–323 |
| topic | `1b6f5527-e38e-459f-894b-51f824af0212` | Tradespeople we would use again | 325–336 |
| topic | `407fbedc-377e-487f-ba04-a3bb6bf74bb8` | Shared tools: borrowing and returns | 338–344 |
| topic | `5260c3ba-8ac4-4416-8169-fda493651a5f` | Joining a house: our first week | 346–354 |
| topic | `60a04708-5bbf-4251-ba88-bc46d4bd0ae1` | Quarterly co-op meeting notes, 15 September | 356–368 |
| topic | `3a8fe17d-e60e-4f4e-bda5-d29c3c28c949` | Repairs across both houses: asking for help | 370–376 |
| topic | `18787c43-4408-4e97-90c0-52ceab013b91` | Rowan House minutes, 8 September | 378–386 |
| topic | `54eb5317-2acc-4c64-b440-8a63d242f3a7` | Rowan House handbook | 388–394 |
| topic | `e805350e-253e-471a-acf2-d541ad0f5dd6` | Replacing our boiler: notes for another house | 396–406 |
| imports | `94a26152-e63d-4357-8816-31eec5af8292` | Housing cooperative | 798–805 |
| guides | `89bc9fc5-dd1e-4e06-bdf6-56ad2dbc5049` | Join a group | 809–809 |
| guides | `765c05f8-910f-4235-a7ac-ac233b8f3c6c` | Write a post | 809–809 |
| guides | `bf14065d-b851-4d27-9954-f783a3c09b5b` | Add a page or file to the library | 809–809 |
| guides | `0f6fbf72-c91a-4c39-813e-04a8e1a73035` | Ask the assistant and check sources | 809–809 |
| guides | `a924a5c3-ef76-4c4f-9a9b-9086a44806b6` | Find an event and respond | 809–809 |
| guides | `1689328c-f29f-4cc0-aec6-b5a184769424` | Answer a quick poll | 809–809 |
| guides | `4311d23d-f66a-4cd3-b641-5b50c6fdab32` | Change which emails you get | 809–809 |
| guides | `20183c6d-bdd6-4862-bf91-05456d68d535` | Get help | 809–809 |
| event | `9a05ab58-f40f-4c36-abd2-8e4de2aff28f` | Fridge clear-out@+1 day | 523–523 |
| event | `3bc52bc4-71ca-4f6a-84da-df563ff23a59` | Shared dinner (Owen cooking)@+2 day | 524–524 |
| event | `908f14a7-ad83-4445-a2fc-f213a35acc2d` | Work day: clear the back yard@next saturday | 525–525 |
| event | `cdcc5d66-8c30-419d-8713-504a88f52b32` | House meeting@+9 day | 526–531 |
| event | `56a719b2-6336-4c7b-be7a-e76a5b03e1fb` | Seed swap and garden plan for spring@+16 day | 527–527 |
| event | `1d56eb09-66d0-45ac-8b70-1fbbc304a603` | Tool-share day@+7 day | 539–542 |
| event | `c6ea4f1e-172e-4b94-aa83-36230471140c` | Quarterly co-op meeting@+21 day | 540–544 |
| post | `b94df212-2c8a-48d7-9817-372243e76969` | **Post 1. Sam Okafor, day 0, 7 likes (pin this one)** | 451–455 |
| post | `368e7e97-4b90-4b0e-b946-c9eb45abd15a` | **Post 2. Liam O'Brien, day 1, 2 likes** | 457–461 |
| post | `2325fa9d-6643-46d3-bba0-db8b5fcc839c` | **Post 3. Rosa Martins, day 2, 5 likes** | 463–470 |
| comment | `52ea061b-23fe-4a47-a432-2d6a3f9e2b2a` | **Post 3. Rosa Martins, day 2, 5 likes**:468 | 468–468 |
| comment | `e2ebb8b1-2f12-4255-880f-8ac019280684` | **Post 3. Rosa Martins, day 2, 5 likes**:469 | 469–469 |
| comment | `7bdac396-4386-4ed0-bc25-2b0773f96998` | **Post 3. Rosa Martins, day 2, 5 likes**:470 | 470–470 |
| post | `76b6bbde-f20d-47a9-ae09-e833b0ea2eb9` | **Post 4. Grace Adeyemi, day 3, 4 likes** | 472–476 |
| post | `0424c0c8-eeba-42ed-bdee-edd9afbca2b4` | **Post 5. Jo Sutherland, day 5, 5 likes** | 478–482 |
| post | `9745fdcb-1fe1-47d3-811d-bca76807b996` | **Post 6. Mei Chen, day 6, 3 likes** | 484–489 |
| comment | `75803b0d-ffc2-4fda-a6b6-c0d697164dde` | **Post 6. Mei Chen, day 6, 3 likes**:489 | 489–489 |
| post | `f81903bf-b9a9-4698-bcac-a22a68e130c1` | **Post 7. Pete Lindqvist, day 8, 6 likes** | 491–497 |
| comment | `fef9954b-1712-4734-bb7a-224527f4de08` | **Post 7. Pete Lindqvist, day 8, 6 likes**:496 | 496–496 |
| comment | `abd9bbc0-e579-4a72-a887-d13db2bfa8dc` | **Post 7. Pete Lindqvist, day 8, 6 likes**:497 | 497–497 |
| post | `587ddf38-b50e-4abd-9468-0906358a21ba` | **Post 8. Ines Duarte, day 12, 9 likes** | 499–507 |
| comment | `46289396-54ef-4dc6-b1aa-82831308cd2f` | **Post 8. Ines Duarte, day 12, 9 likes**:504 | 504–504 |
| comment | `c15250c8-ec70-4d1d-8d68-50592ddbf718` | **Post 8. Ines Duarte, day 12, 9 likes**:505 | 505–505 |
| post | `85bb39aa-cd18-4e24-ac7e-c5b9dca55c86` | ### Co-op-wide post | 509–515 |
| quick-poll | `4f85a61b-04ad-4673-a467-712979d3c818` | The old sofa in the back hall. What do we do with it? | 550–562 |
| decisions | `119f1c13-53ea-4fb0-9c65-ac7695fd7b36` | Back steps, hire Hollis the joiner | 568–598 |
| decisions | `89164150-9589-43f9-ac3c-584bbd6ea711` | Later quiet hours on Fridays and Saturdays (still open) | 600–625 |
| decisions | `db7be806-e6f1-450e-b480-d43ac86a9214` | Guests can stay up to 14 nights (did not pass) | 627–656 |
| decisions | `a007011c-c241-4dcb-821c-8501b8b1448c` | Guests can stay up to 7 nights (revised, passed) | 658–689 |
| fund-history | `dbacaf75-43d8-42ef-b096-2b78e1b6236f` | Willow House repair fund | 817–829 |
| group-rules | `d6847b03-0460-4fbf-b356-d064dd7058e2` | Co-op common room | 60–71 |
| group-rules | `3f1fadfa-5262-4b30-8a70-b33df1cf5056` | Willow House | 61–75 |
| group-rules | `4cf3ab67-abe3-4279-8275-800885725e85` | Rowan House | 62–79 |
| group-rules | `8d4496f9-10cc-46ed-a645-8e5233474d42` | Co-op Repairs | 63–83 |
| private-message | `ed9b960d-22f0-4e86-a5ae-553163387eb7` | Grace and Marcus | 711–718 |

## Run the check

From the checkout root: `python3 .planning/gtm/package/demo/data/check-demo-data.py`. Requires Python 3 and PyYAML (available in this lane); installs nothing and needs no Drupal. Run it with the unchanged four packs and Using this site still in their existing paths. It checks all four folders together, including cross-folder UUID uniqueness.
