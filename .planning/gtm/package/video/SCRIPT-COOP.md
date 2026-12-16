# Co-op video script

## Narration — VERBATIM

```text
Half the house is moving out. How will the next members find what you already agreed?

Your co-op's site has a group for each house and a shared space. The planned fictional Juniper House demo holds bylaws, house agreements and dated minutes.

Ask: “What do our bylaws say about guests?” Answers use house pages plus pages shared with the whole co-op.

The bylaws cover guests at meetings. Overnight and dinner guests are covered by the house agreements. Follow the answer's source links and read the rule yourself.

The assistant advises; members decide.

LocalNodes is pre-launch. Coming: one fund and set of decisions per house group, with member votes.

Book a 20-minute walk through the demo at [demo URL].
```

## Numbered shot list

1. **0:00–0:10 — Juniper House library:** the existing group Topics list, with Juniper House identified and its Bylaws, House Agreements and meeting-minute titles visible.
2. **0:10–0:21 — Group assistant:** open the existing AI assistant on that group page and type “What do our bylaws say about guests?” with Juniper House still visible behind it.
3. **0:21–0:33 — Actual assistant answer:** hold the answer distinguishing meeting guests from overnight/dinner guests, with working source links to Bylaws and House Agreements visible.
4. **0:33–0:43 — Bylaws source document:** click its actual answer citation and show “1. Purpose and membership,” including the paragraph about invited guests at discussions.
5. **0:43–0:52 — House Agreements source document:** return to the answer, open its second source and show “2. Guests and shared rooms” and the “3. Food and dinner guests” heading.
6. **0:52–1:00 — Juniper House library:** return to the same Topics list and hold it while the coming-feature sentence and call to action are spoken; no future-feature interface appears.

## Screen and claim evidence — not narration

Checked against the checkout on 2026-11-11. Screens are implemented; footage and this exact live answer are **UNVERIFIED**. “Library” describes the existing Topics list, not a new navigation label. No recording has been made by this lane.

| Shot / narrated claim | Status | Code or content evidence |
|---|---|---|
| 1, 6: Juniper House group and existing document list. | BUILT | `html/modules/custom/boulder_demo/content/entity/group.yml:145` names the group; `html/modules/custom/boulder_demo/content/entity/topic.yml:304` begins its document records. `html/modules/custom/localnodes_import/src/Controller/RunReportController.php:69` identifies the shipped group Topics route; `html/modules/custom/localnodes_import/tests/src/Kernel/ImportActivityTest.php:431` loads that view from the underlying profile's configuration and checks its route. Runtime group ID must be resolved on the demo. |
| 2: Existing assistant panel, input and Juniper group context. | BUILT | `html/modules/custom/localnodes_platform/config/install/block.block.socialblue_aideepchatchatbot.yml:18` labels the block, `:21` selects the group assistant; `html/modules/custom/social_ai_indexing/templates/ai-deepchat.html.twig:48` renders the chat component; `html/modules/custom/social_ai_indexing/social_ai_indexing.module:129` supplies current group context. |
| 3: Answer has real source links; the specified answer must be captured from a successful live run. | BUILT | `html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php:99` and `:105` render source links; `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:10` requires retrieved sources. `html/modules/custom/boulder_demo/content/juniper-house/01-bylaws.txt:11` and `html/modules/custom/boulder_demo/content/juniper-house/03-house-agreements.txt:15` support the distinction. Code existence is not proof that this answer has passed QA. |
| 4, 5: Source topics opened through actual links, displaying the house text. | BUILT | `html/modules/custom/boulder_demo/src/Plugin/DemoContent/BoulderTopic.php:17` inherits the existing topic-node loader; `html/modules/custom/boulder_demo/content/entity/topic.yml:304` and `:309` supply the first title and body. Source passages: `html/modules/custom/boulder_demo/content/juniper-house/01-bylaws.txt:11`; `html/modules/custom/boulder_demo/content/juniper-house/03-house-agreements.txt:13` and `:19`. Do not invent node IDs or citation numbers. |
| Assistant advises; no decision-making action. | BUILT | `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:37` enables no actions; `html/modules/custom/social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml:9` enables retrieval only. |
| Fictional turnover story. | BUILT | `html/modules/custom/boulder_demo/content/juniper-house/11-minutes-2026-08-04.txt:11` records the six fictional departures; `:13` introduces the knowledge nearly lost. It is demonstration material, not a real customer outcome. |
| Pre-launch context. | IN REVIEW | `.planning/gtm/STRATEGIC-REVIEW-1111.md:7` records current use status. Recheck before recording. |
| Shared fund and member votes coming. | PLANNED | The complete fund/voting offer remains future work at `.planning/workstreams/v4/ROADMAP.md:78` and `:79`. No financial or voting screen is shown. |

## Capture handoff — not narration

Use the approved public demo and a permitted Juniper House member session after the visitor-account and live-answer checks in `DEMO-QA.md`. Capture Q14 exactly; the answer must cite both documents and preserve their distinction. If it fails, report the failure and defer recording. Do not write a replacement answer, add fabricated citations or substitute a prepared slide for the chat response.

Keep the fictional label visible on an opened document. Frame only Juniper House content, without unrelated groups or administrator controls. Show actual clicks and readable text. A cut across response waiting time is allowed with a brief “Waiting time shortened” caption; it must not imply instant retrieval. These are capture instructions, not new product UI. Keep the future-feature narration over the existing library screen.

The final sentence matches `pitches/PITCH-COOP.md`. Replace `[demo URL]` with the approved spoken URL before submitting the narration to the video tool; keep the rest verbatim. The 60-second shot timings are an edit target, not measured performance. Refresh the dated demo corpus and events before December 29, 2026.

**Availability update, 2026-11-11, Job 22:** the named Juniper House release and live answers remain unverified. Before recording, I24 requires the actual seeded-content/source revision and checked demo URL, visitor access, exact questions and source links. These are planned shots; the old source paths and BUILT screen rows do not establish the demo release. Do not record the narration until those checks pass.
