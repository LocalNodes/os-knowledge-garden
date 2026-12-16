# Mallow Bend Farmers' Market: data shape

Source: `MARKET-DEMO-CONTENT.md` in the parent demo directory, read 12 November 2026. Line ranges below refer to that unchanged pack including its loader additions. Fresh UUIDs are stable fixture identities, not existing Drupal IDs. Everything is fictional except the explicitly requested Wikipedia reference; every email is under example.invalid. This is data and a static check, not a Drupal load or runtime pass.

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

- Event “Vendor meeting” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Shared setup” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Food-safety walk-through” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Meet the makers” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.

Group technical load owners: Market office → Maren; Moss Basket Farm → Asha; Crumb & Crust Bakery → Ewan; Amber Comb Apiary → Lucio; Clay Cup Pantry → Piers; Season opening team → Maren.

Page accounting: 15 native topics + 1 deferred import + 8 deferred guides = **24**; these last nine have no duplicate native body. The checker validates definitions and fixture invariants, not live retrieval, indexing, privacy or transfer success.

## Record provenance

Enrollments use the source row of their `field_event`; each row lists every named attendee. Post/poll sidecars carry their own `source` lines. Nested decision responses and fund rows carry individual `source` lines too.

| Kind / field family | UUID | Pack title/name | Pack lines |
|---|---|---|---|
| user | `a9cced36-9d93-45ed-b50e-29a40ca1d6f4` | Maren Pike | 23–23 |
| user | `16bca151-dc25-4a10-aa6a-5d6861246701` | Nadia Penn | 24–24 |
| user | `8c4a10e0-2a3b-4909-888e-4cc582f94b50` | Quentin Shaw | 25–25 |
| user | `2bf95024-bc89-41d0-958d-20ab96204342` | Elodie Marsh | 26–26 |
| user | `c71a6247-a937-477f-87de-a07ea81c6df5` | Asha Dorr | 27–27 |
| user | `ba54427e-cd41-456a-8c27-9d4b4b99c574` | Bruno Keane | 28–28 |
| user | `1a9527a5-a6f8-4262-8670-068047e57c10` | Carys Bellamy | 29–29 |
| user | `232c2c84-38c0-4c07-9704-913c458132f6` | Diego North | 30–30 |
| user | `9b950b0f-a4fc-448b-ba45-df8041514ebd` | Ewan Cho | 31–31 |
| user | `7fb12460-e60b-45ae-b425-0025b7404e21` | Freya Sethi | 32–32 |
| user | `9a064bda-2ba2-413b-8425-582d81e16517` | Idris Ward | 33–33 |
| user | `b39f6fba-9fe1-49cc-af9e-ae3cbd6dd0cd` | Keiko Lin | 34–34 |
| user | `67a7e734-91ae-47c9-bb80-5af3920a2db5` | Lucio Grant | 35–35 |
| user | `909707d6-a179-4716-9d71-c3b7c07f29a0` | Mina Hart | 36–36 |
| user | `0f8a01e8-9366-49a5-8c59-4757949630f2` | Noelle Tate | 37–37 |
| user | `34e8fb55-e7ff-4dd3-aece-35ad0a5fbf01` | Orla Wells | 38–38 |
| user | `04acd06d-676b-4257-9d09-cffb5a774f24` | Piers Leduc | 39–39 |
| user | `ae895913-99f9-41a8-88aa-f93b5edd6384` | Soraya Miles | 40–40 |
| user | `5df785dd-6aeb-4c8b-910e-ef82fdbe093a` | Ulric Kent | 41–41 |
| user | `33e7a53e-259f-4691-8168-58e35a9e8dd8` | Willa Rook | 42–42 |
| group | `f9e8e5cb-0642-4895-9187-d620d0afabbf` | Market office | 50–61 |
| group | `d28030f8-e8e8-4b7a-b0c8-faa527f5556e` | Moss Basket Farm | 51–65 |
| group | `c4554bd1-e0ae-417e-bd6c-4c42acc68dd3` | Crumb & Crust Bakery | 52–69 |
| group | `bff875a9-087a-410d-914f-3bcafa8f34c3` | Amber Comb Apiary | 53–73 |
| group | `c01524c0-e954-4c78-a606-69e6d1deea38` | Clay Cup Pantry | 54–77 |
| group | `52d3b1e5-6344-4ca3-a1b2-62449c09788c` | Season opening team | 55–81 |
| topic | `bdc0020d-6c09-4d4d-909b-bf99c769f260` | Market handbook | 85–93 |
| topic | `58a01268-324c-4f10-8312-d6c450a957a9` | Stall map | 95–109 |
| topic | `283070c4-8582-4090-a1b1-32483bb6223a` | Stall rota | 111–124 |
| topic | `549a1f49-b707-4114-982a-850f8056bb98` | Food-safety walk-through | 126–134 |
| topic | `9be90609-4ca5-48f6-a483-72a2049b5685` | Opening meeting notes | 136–146 |
| topic | `77e06156-a6d2-458a-8f68-a87f25cfd540` | Practice market tokens | 148–156 |
| topic | `162027e2-21b1-49bb-b7e5-ecab5ac052d8` | Budget | 158–171 |
| topic | `4cce3f5a-9095-4d61-9348-0e404793a5b4` | Shoppers' guide | 173–181 |
| topic | `25947ac5-82c7-4043-a4a2-65059be19a75` | Moss Basket team notes | 183–189 |
| topic | `2ef63115-e951-4a5a-a252-5d4d0736b7d5` | Bakery team notes | 191–197 |
| topic | `6f34fa49-c4b2-49e2-8860-e09794a30f1a` | Apiary batch notes | 199–205 |
| topic | `afa8e7d2-b65d-4424-8608-7fb96c670863` | Pantry team notes | 207–213 |
| topic | `a4aa4173-bd55-46a2-957f-26b3f14c5871` | Bread stall list | 215–221 |
| topic | `a2f29728-f98c-4954-a17d-074cee3d385d` | Returning empty honey jars | 223–229 |
| topic | `3e1f6017-d066-4465-982c-e3c182b89174` | Season opening checklist | 231–237 |
| imports | `f3480400-c95e-4c76-b16b-19a5de0984ad` | Farmers' market | 501–508 |
| guides | `292d221a-a2fe-4491-a3c0-8bfd02996dd1` | Join a group | 512–512 |
| guides | `423b615f-c948-4955-9590-b7d4260fbd2d` | Write a post | 512–512 |
| guides | `63271c57-7983-4fa8-aec0-f36177a131c4` | Add a page or file to the library | 512–512 |
| guides | `d9653a4d-4b52-470b-9d53-d498a8052644` | Ask the assistant and check sources | 512–512 |
| guides | `a79e8327-5921-42e8-a3e7-a8727b62e678` | Find an event and respond | 512–512 |
| guides | `9ead2661-7a98-4947-bfc8-95fb007f6d9c` | Answer a quick poll | 512–512 |
| guides | `95644900-1d5a-4b52-bd94-101bacd1169a` | Change which emails you get | 512–512 |
| guides | `267cc00a-6937-44a8-b450-81f388b8bcde` | Get help | 512–512 |
| event | `e1b39671-39c6-48ee-8ae9-228b04cd4658` | Vendor meeting@+2 day | 282–282 |
| event | `a3f88094-9077-4900-8263-a82e51795e73` | Shared setup@+3 day | 283–283 |
| event | `4247633c-0a6e-4487-af96-7dc96b907b15` | Food-safety walk-through@+4 day | 284–284 |
| event | `3904f5f2-b017-4bb5-b546-cd4afae881c0` | Opening market day@+5 day | 285–291 |
| event | `a0a53567-c44d-4495-a58f-f371e9cd5d0a` | Market day@+12 day | 286–291 |
| event | `f60c77cf-7dfd-494d-85b9-65a02ed6d8d9` | Market day@+19 day | 287–291 |
| event | `cbf9be17-a2ee-40c2-b21d-7b6ec3900937` | Meet the makers@+19 day | 288–293 |
| event | `0cbef615-51e4-4ad8-a963-0c35a677623f` | Market day@+26 day | 289–291 |
| post | `c39f7252-07cd-46d7-8f77-c66218a57ed4` | ### Post 1: Maren Pike, day 0, 9 likes, pinned | 330–346 |
| comment | `d5c70816-7999-40c4-b63b-5d5360b25c49` | ### Post 1: Maren Pike, day 0, 9 likes, pinned:346 | 346–346 |
| post | `20348b75-6e6d-4f8f-b779-cf88d9ce1232` | ### Post 2: Mina Hart, day -1, 4 likes | 348–354 |
| post | `ba58b1ce-79fd-4b56-a736-ef433c696b23` | ### Post 3: Quentin Shaw, day -2, 5 likes | 356–364 |
| comment | `546d75ab-d9a7-4f0b-9896-888b482a409f` | ### Post 3: Quentin Shaw, day -2, 5 likes:364 | 364–364 |
| post | `12be2ace-80e7-4178-b642-17727f7cac68` | ### Post 4: Ewan Cho, day -2, 6 likes | 366–372 |
| post | `79312be4-5cea-4d0a-814a-c4372df317e5` | ### Post 5: Elodie Marsh, day -3, 3 likes | 374–380 |
| post | `9a3316a1-f3b3-4e7a-aad6-74bd76f55d28` | ### Post 6: Maren Pike, day -6, 7 likes | 382–392 |
| comment | `ac02f007-b187-434b-b284-c9b0197dea0e` | ### Post 6: Maren Pike, day -6, 7 likes:390 | 390–390 |
| quick-poll | `d9304eee-5f8e-4755-9455-ccafa64b7273` | Opening hours for the first four market days | 301–311 |
| quick-poll | `d5c6d0cd-6365-4db7-b157-1ade18805550` | Would a later start help for a future schedule? | 313–324 |
| decisions | `89bc5307-70c0-44f5-bcd1-4d8ba74d617c` | shared signs for $24 | 398–411 |
| decisions | `9a7fbbe1-41f6-4e29-a376-42931ad73c51` | Keep vehicle unloading out of the open market | 475–497 |
| fund-history | `f6010726-9216-41d7-9866-fa0e82b2749f` | Office operating pot — practice money | 520–530 |
| group-rules | `ae0442bb-fdbc-4c05-98d5-6303209ca1cd` | Market office | 50–61 |
| group-rules | `c680234c-5bfa-4d4b-a5fc-0ab7fe9eaf53` | Moss Basket Farm | 51–65 |
| group-rules | `5a04625e-b460-43dc-a8a6-d5db3804824c` | Crumb & Crust Bakery | 52–69 |
| group-rules | `b3ee2bf5-b77b-48c2-8ef8-2e472196e0e4` | Amber Comb Apiary | 53–73 |
| group-rules | `a8241470-075e-46ed-bcd7-8fe0fecfb432` | Clay Cup Pantry | 54–77 |
| group-rules | `5a342ec7-2d70-479c-9c90-90b1be878500` | Season opening team | 55–81 |

## Run the check

From the checkout root: `python3 .planning/gtm/package/demo/data/check-demo-data.py`. Requires Python 3 and PyYAML (available in this lane); installs nothing and needs no Drupal. Run it with the unchanged four packs and Using this site still in their existing paths. It checks all four folders together, including cross-folder UUID uniqueness.
