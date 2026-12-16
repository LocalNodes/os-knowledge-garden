# Funder video script

## Narration — VERBATIM

```text
What happens to a community's knowledge when its organizers leave?

LocalNodes is pre-launch, open-source software for a shared memory. Its document importer and assistant with source links are built.

Juniper House is a planned fictional co-op demo. Ask a question, open the cited document and check the agreement yourself. The assistant advises; members decide.

Housing co-ops and land trusts are our first pilot audience. We have no community pilot results yet.

A grant would fund document preparation, hosting, member guidance and checks with participants: can new members find an agreement, and does the cited passage support the answer?

A shared fund and member votes are coming.

Book a 20-minute walk through the demo at [demo URL].
```

## Numbered shot list

1. **0:00–0:09 — Juniper House library:** show the existing group Topics list with bylaws and meeting-minute titles visible, identifying the fictional demo.
2. **0:09–0:17 — Group import landing page:** show the real “Bring In Your Group's Documents” screen and its “Upload files” and “Import web pages” choices, without submitting an import or displaying a fabricated completion count.
3. **0:17–0:28 — Group assistant on the library page:** return to the document list, open the existing assistant and type “What do our bylaws say about guests?”
4. **0:28–0:39 — Actual assistant answer:** show the meeting-guests versus overnight-guests distinction and its real Bylaws and House Agreements source links.
5. **0:39–0:50 — Bylaws source document:** open the actual Bylaws citation and show the section 1 paragraph about guests at discussions, including the document's fictional label.
6. **0:50–1:00 — Juniper House library:** hold the same Topics list during the coming-feature sentence and call to action; no funding award, customer metrics, fund or voting screen appears.

## Screen and claim evidence — not narration

Checked against the checkout on 2026-11-11. Screens and implementation exist; footage, public access and this exact live answer remain **UNVERIFIED**. No adoption or impact result is implied. “Library” describes the existing Topics list, not a new navigation label.

| Shot / narrated claim | Status | Code or content evidence |
|---|---|---|
| 1, 6: Fictional Juniper House group document list. | BUILT | `html/modules/custom/boulder_demo/content/entity/group.yml:145` names the group and `:152` labels it fictional; `html/modules/custom/boulder_demo/content/entity/topic.yml:304` begins its document records. `html/modules/custom/localnodes_import/src/Controller/RunReportController.php:69` names the Topics route; `html/modules/custom/localnodes_import/tests/src/Kernel/ImportActivityTest.php:431` loads its shipped view. |
| 2: Existing import screen and its two choices. | BUILT | `html/modules/custom/localnodes_import/localnodes_import.routing.yml:2` and `:5` define the route and title; `html/modules/custom/localnodes_import/src/Controller/ImportLandingController.php:104` and `:110` define the two choices. File import implementation: `html/modules/custom/localnodes_import/src/Service/TopicFactory.php:157` and `:169`. An import landing page does not demonstrate a completed import. |
| 3: Existing assistant input, current group context. | BUILT | `html/modules/custom/localnodes_platform/config/install/block.block.socialblue_aideepchatchatbot.yml:18` and `:21`; `html/modules/custom/social_ai_indexing/templates/ai-deepchat.html.twig:48`; `html/modules/custom/social_ai_indexing/social_ai_indexing.module:129`. The assistant is not shown on the import page. |
| 4: Real answer and linked sources; 5: source opened. | BUILT | `html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php:105` builds the actual links; `html/modules/custom/boulder_demo/src/Plugin/DemoContent/BoulderTopic.php:17` uses the existing topic-node loader. Source text: `html/modules/custom/boulder_demo/content/juniper-house/01-bylaws.txt:11` and `html/modules/custom/boulder_demo/content/juniper-house/03-house-agreements.txt:15`. The live answer must still pass QA. |
| Open-source software; assistant advises. | BUILT | `composer.json:5` declares the license. `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:37` enables no actions; `html/modules/custom/social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml:9` enables retrieval only. |
| First pilot audience; no community results yet; pre-launch. | IN REVIEW | `.planning/gtm/STRATEGIC-REVIEW-1111.md:7` records no community use and `:11` chooses co-ops/land trusts first. This is a strategy and current evidence limit, not a signed pilot; recheck before recording. |
| Proposed grant use and participant checks. | PLANNED | Proposed work, not an awarded grant or existing product feature: accepted `pitches/PITCH-FUNDER.md` under this package, plus `.planning/gtm/package/DEMO-QA.md:5` for source checks. No named funder, available round, eligibility or amount is asserted. |
| Complete shared fund and member voting offer is coming. | PLANNED | `.planning/workstreams/v4/ROADMAP.md:78` and `:79` leave the complete member decision/money offer unfinished. It is named once, with no future-feature interface. |

## Capture handoff — not narration

Use the approved public demo after the visitor-account and live-answer checks in `DEMO-QA.md`. Shot 2 requires a separate approved group-steward session with the existing import permission. Do not add permissions to the public visitor just to obtain that shot. Capture only the existing choices; no import needs to run. Return to a permitted member session for the assistant shots.

For shots 3–5, capture Q14 and verify both source links and the guests distinction. If it fails, report it and defer recording. Do not invent an answer or record a prepared answer slide. Keep the fictional label visible on the source, and frame only Juniper House content without unrelated groups or administrator controls. Shorten a wait only with a brief “Waiting time shortened” caption; no response-time claim is made.

The final sentence matches `pitches/PITCH-FUNDER.md`. Replace `[demo URL]` with the approved spoken URL before submitting the narration to the video tool; keep the rest verbatim. The 60-second timings are an edit target. Refresh the dated demo corpus and events before December 29, 2026. This generic funder video is not an application to a named program.

**Availability update, 2026-11-11, Job 22:** the named Juniper House release and live answers remain unverified. Before recording, I24 requires the actual seeded-content/source revision and checked demo URL, visitor access, exact questions and source links. These are planned shots; the old source paths and BUILT screen rows do not establish the demo release. Do not record the narration until those checks pass.
