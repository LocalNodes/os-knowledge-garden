# Thawfest: data shape

Source: `GATHERING-DEMO-CONTENT.md` in the parent demo directory, read 12 November 2026. Line ranges below refer to that unchanged pack including its loader additions. Fresh UUIDs are stable fixture identities, not existing Drupal IDs. Everything is fictional except the explicitly requested Wikipedia reference; every email is under example.invalid. This is data and a static check, not a Drupal load or runtime pass.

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

Keep both decision fixtures and the fund out of the base installation while decisions/funds are off (pack lines 344–347 and 449). Imports and guides still load in the base library.

Decisions, fund records, imported provenance and guide loading require adapters. Poll closure, post pins and aggregate like totals need their sidecars applied. No owner role/record or export confirmation is granted by group membership; use the separately checked owner flow. Date offsets appearing inside page/post bodies must be replaced at load time; the native plugins do not interpolate prose. Closed polls must not be exposed temporarily as open. The fund sample balances need fixture support; the automatic starter grant alone is not this history.


Group technical load owners: Gathering common room → Mara; Food close to home → Tavi; Neighbourhood money and help → Ivo; Make and mend → Neri; Gathering organizers → Mara; Pia's mending session → Pia.

Page accounting: 11 native topics + 1 deferred import + 8 deferred guides = **20**; these last nine have no duplicate native body. The checker validates definitions and fixture invariants, not live retrieval, indexing, privacy or transfer success.

## Record provenance

Enrollments use the source row of their `field_event`; each row lists every named attendee. Post/poll sidecars carry their own `source` lines. Nested decision responses and fund rows carry individual `source` lines too.

| Kind / field family | UUID | Pack title/name | Pack lines |
|---|---|---|---|
| user | `f752e26e-e66a-47ae-8511-d8946be556af` | Mara | 22–22 |
| user | `c4b25bb2-7730-4717-9ba4-0eb11806b017` | Oren | 23–23 |
| user | `e289495e-d94b-4356-9d54-bd009e46aaf7` | Tavi | 24–24 |
| user | `15cdee65-4bcc-4507-80e7-949d4534fe0e` | Lena | 25–25 |
| user | `6aff92b4-8813-496b-8776-f3638adc20cb` | Ivo | 26–26 |
| user | `64c08f75-a2f7-4983-8d48-9857ff721acc` | Suri | 27–27 |
| user | `552518e7-a843-48ed-b07e-c5a090375800` | Neri | 28–28 |
| user | `803035b4-7bf5-48af-93b7-c6faa0f5cbf4` | Bram | 29–29 |
| user | `d3427800-575f-40a7-a991-15c306d0f2bb` | Pia | 30–30 |
| group | `e557a02d-66a1-4c1b-8e20-66088183f6e4` | Gathering common room | 38–49 |
| group | `4d27b32a-dd8d-4a44-962a-5da96a67f8a9` | Food close to home | 39–53 |
| group | `934219ed-7781-406c-851a-bd2fcd7e2149` | Neighbourhood money and help | 40–57 |
| group | `b41e84db-f0bc-4a7e-abf6-8cda5aa4dcb9` | Make and mend | 41–61 |
| group | `12750f5b-3787-463f-ab06-74e80136720b` | Gathering organizers | 42–65 |
| group | `901e2ae6-2fdf-43b0-9146-874814ffd052` | Pia's mending session | 43–69 |
| topic | `c9935b72-fd81-4004-9f0d-d44603675c23` | Gathering schedule | 75–93 |
| topic | `a4f96818-015f-4484-984d-471c34a49427` | Soup without a queue | 95–103 |
| topic | `058ee7b3-3d2d-4ecb-89f0-cda280c41979` | Seed swaps that stay useful | 105–113 |
| topic | `1b952ab6-a3fb-4aa0-aee5-5d34f18aad6a` | Sharing the cost of a meal | 115–123 |
| topic | `e0257355-6fdc-494c-82f7-c1638c50fc10` | Asking for help | 125–133 |
| topic | `44051208-7b77-4a86-a737-1ff3baac1bca` | Borrowing a bench | 135–143 |
| topic | `4b933966-d44e-43d2-9fbd-e407af0d7e76` | Leaving useful notes | 145–153 |
| topic | `1467f4d9-8d1c-42b8-9944-8a36fd24c89a` | Mend a torn tote | 155–163 |
| topic | `4b0ff218-140b-4e9d-8104-008882beba52` | Venue and access guide | 165–171 |
| topic | `cf305ec7-d349-47f5-abd4-9a6c56d9fe1d` | Code of conduct | 173–179 |
| topic | `8ea8243a-83c5-4ed8-b470-70ce60af6a26` | Organizers' budget note | 181–189 |
| imports | `63517da9-7bbc-485d-8dd3-d64bbb041ab5` | Unconference | 421–428 |
| guides | `27be29f1-d19e-46b5-b8b6-853d0800ec68` | Join a group | 432–432 |
| guides | `424f7fdf-853f-4562-a52d-171ed001833b` | Write a post | 432–432 |
| guides | `0bda06c7-b396-49cd-b050-d9b2e40a1059` | Add a page or file to the library | 432–432 |
| guides | `5628233c-bb3b-4956-a8f2-d9cd8f2c70eb` | Ask the assistant and check sources | 432–432 |
| guides | `fdcc0b97-7717-4a1f-800c-2ee9bc0eef9c` | Find an event and respond | 432–432 |
| guides | `d9036449-c3c7-421d-b4fb-af8c56eb891b` | Answer a quick poll | 432–432 |
| guides | `bf18f97d-3a02-405a-b007-d18a655b8993` | Change which emails you get | 432–432 |
| guides | `9cba8547-aaef-4f56-89dc-d6edc9f9d3b6` | Get help | 432–432 |
| event | `851b0041-a6e7-487a-be95-ee565c0456bf` | Thawfest: first day@+7 day | 214–218 |
| event | `e181526d-1ee7-479a-8b95-c04a4b8853fa` | Mend a torn tote@+8 day | 215–220 |
| event | `7e429ef0-efd7-442b-a03a-742c21801576` | Keep the gathering record@+9 day | 216–222 |
| post | `27cc711a-97b5-4885-b30a-28265e6a032f` | ### P1. Mara — day 0 — 3 likes — pinned | 244–250 |
| comment | `31fa718e-32c3-47bd-9532-e08469de1a70` | ### P1. Mara — day 0 — 3 likes — pinned:250 | 250–250 |
| post | `f7719c9a-feb2-495a-941b-f548de7942fd` | ### P2. Lena — day -1 — 2 likes | 252–258 |
| comment | `492b62dc-45db-4972-a31e-3d8886cda80b` | ### P2. Lena — day -1 — 2 likes:258 | 258–258 |
| post | `8c449052-2fe4-4990-8ae5-96efad6d42bc` | ### P3. Ivo — day -2 — 2 likes | 260–266 |
| post | `1860d14b-072b-4b54-ab9b-92c0fc1f0c1d` | ### P4. Neri — day -3 — 3 likes | 268–274 |
| comment | `763df638-b8b3-48cf-aa07-efed3dd19a5e` | ### P4. Neri — day -3 — 3 likes:274 | 274–274 |
| post | `5852659e-b92b-4f06-9c8d-95be8219fe45` | ### P5. Pia — day -1 — 4 likes | 276–282 |
| comment | `9b65d7e0-1aa3-44ad-9633-f4f9a8b095b8` | ### P5. Pia — day -1 — 4 likes:282 | 282–282 |
| post | `1f3bf9b7-008d-4daf-8158-f0bc039ba14b` | ### P6. Oren — day -2 — 2 likes | 284–290 |
| quick-poll | `4cd88049-f045-4da0-8cbf-a24a8c38fd31` | What should we revisit after the gathering? | 228–238 |
| decisions | `7a77fa66-9a67-4b1c-92c5-531eb909e5a0` | a practice grant for the seed-label table | 348–363 |
| decisions | `80c9cd70-c94f-457d-a5f9-79fddd4e69eb` | Keep session notes in their track libraries | 396–417 |
| fund-history | `a227b327-e091-45fa-bfc4-e595cb84cf2f` | One shared practice fund | 440–449 |
| group-rules | `764e91b8-d09d-44fe-894f-175b32471462` | Gathering common room | 38–49 |
| group-rules | `f75ddb1e-af91-4743-a216-52cc9d1f76f3` | Food close to home | 39–53 |
| group-rules | `d7218146-2a60-461e-abab-b04673f197a3` | Neighbourhood money and help | 40–57 |
| group-rules | `34f19d8f-e4c4-4298-8648-5354d8a58bca` | Make and mend | 41–61 |
| group-rules | `da84cdfc-2220-4dba-bb7c-51c60b80f37c` | Gathering organizers | 42–65 |
| group-rules | `845a243b-12f2-429a-9860-c829ad115da4` | Pia's mending session | 43–69 |

## Run the check

From the checkout root: `python3 .planning/gtm/package/demo/data/check-demo-data.py`. Requires Python 3 and PyYAML (available in this lane); installs nothing and needs no Drupal. Run it with the unchanged four packs and Using this site still in their existing paths. It checks all four folders together, including cross-folder UUID uniqueness.
