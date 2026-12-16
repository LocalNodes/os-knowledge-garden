# Maple Street Neighbors: data shape

Source: `MAPLE-STREET-DEMO-CONTENT.md` in the parent demo directory, read 12 November 2026. Line ranges below refer to that unchanged pack including its loader additions. Fresh UUIDs are stable fixture identities, not existing Drupal IDs. Everything is fictional except the explicitly requested Wikipedia reference; every email is under example.invalid. This is data and a static check, not a Drupal load or runtime pass.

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

- Event “Fold and pick up the monthly update” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Tool tryout” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Garden preparation” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Neighbourhood walk” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Party planning” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Tool returns and checks” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Spring meeting” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Seedling swap” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.
- Event “Month-end catch-up” has no supplied end; `field_event_date_end: null` preserves that gap. Shipped Event needs an adapter for start-only events, not an invented duration.

Group technical load owners: Neighborhood common room → Dalia; Maple Block → Felix; Cedar Block → Rina; Block party team → Priya; Tool share → Mateo.

Page accounting: 11 native topics + 1 deferred import + 8 deferred guides = **20**; these last nine have no duplicate native body. The checker validates definitions and fixture invariants, not live retrieval, indexing, privacy or transfer success.

## Record provenance

Enrollments use the source row of their `field_event`; each row lists every named attendee. Post/poll sidecars carry their own `source` lines. Nested decision responses and fund rows carry individual `source` lines too.

| Kind / field family | UUID | Pack title/name | Pack lines |
|---|---|---|---|
| user | `621ebce7-8dd5-4066-ad5f-5d524cfff931` | Dalia Reed | 23–23 |
| user | `0a100b4b-6507-4c6b-996d-ec97e87a5e98` | Felix Navarro | 24–24 |
| user | `a77010da-231c-4d78-8d48-ae667f0e3e51` | Priya Das | 25–25 |
| user | `87526fdb-b259-4bdd-bff0-5c8084222177` | Hugo Stein | 26–26 |
| user | `3fb45950-57f4-44ab-9134-9491c2880f7a` | Suki Watanabe | 27–27 |
| user | `cde533a6-36cf-4e4e-ba4f-61184a21d267` | Mateo Voss | 28–28 |
| user | `daca3322-d5a9-4800-9cb9-7dd00466ee04` | Zora Bennett | 29–29 |
| user | `caf63e99-d50d-4c1c-9b2f-53db934b416d` | Cedric Lau | 30–30 |
| user | `ba3fb244-12d9-4af6-8654-dcb0044a3b4a` | Imani Brooks | 31–31 |
| user | `fe5b592e-8437-4f51-a170-992666c22d8b` | Vaughn Serrano | 32–32 |
| user | `4e18213f-71f5-466a-b1b8-b4cbdc74b88a` | Rina Qureshi | 33–33 |
| user | `1f332163-4043-49b3-ad4c-04f17914e749` | Theo Frost | 34–34 |
| user | `dee3aa36-6330-469a-840c-66c37fc01e09` | Bea Santos | 35–35 |
| user | `1d8ac3a9-f109-4f1b-b392-e24ceab81e66` | Niko Hassan | 36–36 |
| user | `d666fb1c-775b-4400-8151-70d7cebda343` | Esme Laurent | 37–37 |
| user | `9e636b07-0049-4c30-abae-f3d859911448` | Jasper Dunn | 38–38 |
| user | `0bb257fb-5bad-4d6b-9630-0484bd4cbf88` | Amara Finch | 39–39 |
| user | `91a87845-43ea-47c2-81ef-13c050a3a6ee` | Colin Vega | 40–40 |
| user | `5ecaa67a-5cb2-4390-9581-d74b111aa01d` | Yara Holt | 41–41 |
| user | `025b74f0-629b-41a6-936f-3199eb8c5a50` | Pavel Kim | 42–42 |
| group | `05d42c57-5fcb-4220-a98f-3878d1e3d8ff` | Neighborhood common room | 50–60 |
| group | `d4301fc6-0ff9-46f3-b309-6a274366a0c5` | Maple Block | 51–64 |
| group | `4c850081-3920-4fda-8c2a-95acf4ec418d` | Cedar Block | 52–68 |
| group | `f7366b3b-41b3-46e5-a69b-7b199e10a78f` | Block party team | 53–72 |
| group | `a529511b-9658-4466-a38e-44a4c88b021b` | Tool share | 54–76 |
| topic | `6add6570-a71f-4d9c-970d-a6c17022897b` | Meeting notes | 82–92 |
| topic | `de1dffd1-060e-4b8a-812f-9a4f19df1dac` | Garden plan | 94–102 |
| topic | `3c1fce09-9a25-440e-9cf0-f27e8a0acebb` | Member handbook | 104–116 |
| topic | `aa21ec37-4eca-4328-9bdc-918bebe32613` | Tool list | 118–126 |
| topic | `23bbf9d1-ebaa-4163-a8e2-de8172e7aa4c` | Budget | 128–141 |
| topic | `daf80116-214c-407b-ad56-55325efe2bb3` | Work day notes | 143–151 |
| topic | `76a39635-9e9e-408a-ae4c-758ae994f6f5` | City services contact sheet | 153–163 |
| topic | `2f190475-ffb3-4dc8-93d5-f9522e3fbbf2` | Maple Block notes | 165–173 |
| topic | `fe659f4b-e05d-4a2b-8b21-93edaf79eb86` | Cedar Block notes | 175–183 |
| topic | `1ccf71fd-a2a1-4025-82d0-ccc6baec6dd2` | Block-party checklist | 185–193 |
| topic | `368a2ddb-7d66-4c7c-b9d0-109eb9d9dacd` | Lending list and borrowing | 195–210 |
| imports | `b36e96a0-783e-4809-b1d8-74204e4ee458` | Neighborhood association | 515–522 |
| guides | `0baaff8a-dbfb-4c90-b367-a2fe8d4434fe` | Join a group | 526–526 |
| guides | `58542416-9b1f-4ad7-9693-023ad61bfaba` | Write a post | 526–526 |
| guides | `63823fe1-7085-4a19-9590-1b7049950754` | Add a page or file to the library | 526–526 |
| guides | `a19eb444-cdd2-4284-9395-a8f5910453d7` | Ask the assistant and check sources | 526–526 |
| guides | `c71ff212-5db0-4345-b020-b92598ee6dd3` | Find an event and respond | 526–526 |
| guides | `550233a6-5e23-495e-8019-64fee5b66127` | Answer a quick poll | 526–526 |
| guides | `53e1663b-9505-47dc-9117-62c4c4251310` | Change which emails you get | 526–526 |
| guides | `aced6e1d-693c-4bfc-a4ec-eb5ba99e6546` | Get help | 526–526 |
| event | `21281aed-5eb7-413d-a9fd-52f07c6a8bd7` | Fold and pick up the monthly update@+1 day | 257–257 |
| event | `6e57124b-54a9-4c98-abb0-a311a9105dba` | Tool tryout@+2 day | 258–268 |
| event | `8ea6e399-cd9d-4c0b-bc57-3b5499e1e99d` | Garden preparation@+5 day | 259–259 |
| event | `6036314a-d908-42c3-8719-a75556f77746` | Neighbourhood walk@+7 day | 260–260 |
| event | `4531ad5d-01e5-495e-85a7-50fedcac2ab1` | Party planning@+9 day | 261–261 |
| event | `b721c552-a73e-4074-a8c7-dd0c3b976c60` | Tool returns and checks@+12 day | 262–262 |
| event | `e4e9d1f9-fcd0-4bb2-a10b-e2231f0d115a` | Spring meeting@+14 day | 263–270 |
| event | `90fc8f49-63da-41a1-8b8b-619864abfaf9` | Seedling swap@+18 day | 264–264 |
| event | `a73cac9b-91aa-48db-b2c0-4a770daba645` | Neighbourhood gathering@+21 day | 265–272 |
| event | `f9168c6c-4cf7-4125-84c4-a22fdd059d50` | Month-end catch-up@+27 day | 266–266 |
| post | `a357e617-b1eb-4602-b706-1eeb61a5bce7` | ### Post 1: Dalia Reed, day 0, 8 likes, pinned | 309–328 |
| comment | `d2c67e44-ef2c-4f21-84cc-d10f968533d5` | ### Post 1: Dalia Reed, day 0, 8 likes, pinned:327 | 327–327 |
| comment | `df7c26e3-c528-4411-87b9-d77cd918374c` | ### Post 1: Dalia Reed, day 0, 8 likes, pinned:328 | 328–328 |
| post | `148a9106-9ef9-4872-baf2-44a2f76d7cd3` | ### Post 2: Mateo Voss, day -1 after the tool poll closed, 5 likes | 330–338 |
| comment | `e31bbcb1-3aea-400f-afd8-4501dccbb70f` | ### Post 2: Mateo Voss, day -1 after the tool poll closed, 5 likes:338 | 338–338 |
| post | `f4fb0a76-697f-4965-9185-5d4aff683453` | ### Post 3: Hugo Stein, day -1, 4 likes | 340–346 |
| post | `a9c2c8c8-f202-4326-adad-338fd7231d88` | ### Post 4: Priya Das, day -1, 6 likes | 348–354 |
| post | `2ecd930e-6946-4f62-81b6-78030c99534e` | ### Post 5: Suki Watanabe, day -2, 7 likes | 356–364 |
| comment | `4f58ad26-1839-4398-9b1c-375eecdbc944` | ### Post 5: Suki Watanabe, day -2, 7 likes:364 | 364–364 |
| post | `a432c3df-c896-46a2-9454-92616223ff31` | ### Post 6: Imani Brooks, day -5, 3 likes | 366–374 |
| comment | `d48056cd-221c-4c62-82ec-970c8ebaadb4` | ### Post 6: Imani Brooks, day -5, 3 likes:374 | 374–374 |
| post | `33d15e68-2bfa-49a4-89d3-9dc54a568c9a` | ### Post 7: Felix Navarro, day -9, 4 likes | 376–382 |
| post | `1096dec6-f5a5-4171-aace-b771614b7b07` | ### Post 8: Yara Holt, day -11, 2 likes | 384–392 |
| quick-poll | `ed7c7144-6eec-4792-ba05-556ea19abe90` | When should we hold the tool tryout? | 280–290 |
| quick-poll | `654cb027-fc8a-4ee4-bb41-7a9206eb41e3` | What food format would suit the neighbourhood gathering? | 292–303 |
| decisions | `f7635bea-117b-4c59-8330-783586aa1719` | buy a reusable cup set for the gathering | 398–417 |
| decisions | `ad228b8b-6ab7-4b7d-a76a-19a1f996e00e` | Put shared events on the calendar before paper notices | 489–511 |
| fund-history | `5b0ab328-adfe-4d4d-8b82-33c6e3fd1eb5` | Small shared pot — practice money | 534–544 |
| group-rules | `185d0ffe-e6d2-4bd4-809a-93b720ca33b2` | Neighborhood common room | 50–60 |
| group-rules | `7900e149-bb1e-4797-9cf5-910c6cb12959` | Maple Block | 51–64 |
| group-rules | `34816e18-f3df-47e2-af25-536dfb8e403b` | Cedar Block | 52–68 |
| group-rules | `771ffdaf-9d4f-4739-a623-7b5d414a8685` | Block party team | 53–72 |
| group-rules | `491a84d6-a675-4cc5-92cf-aa9f56f20f7f` | Tool share | 54–76 |

## Run the check

From the checkout root: `python3 .planning/gtm/package/demo/data/check-demo-data.py`. Requires Python 3 and PyYAML (available in this lane); installs nothing and needs no Drupal. Run it with the unchanged four packs and Using this site still in their existing paths. It checks all four folders together, including cross-folder UUID uniqueness.
