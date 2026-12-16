# Civic video script

## Narration — VERBATIM

```text
Where did we write that down? When volunteers change, agreements can disappear into old messages.

LocalNodes gives your community a shared memory: a library with an AI assistant that points back to your group's records.

This planned fictional house demo shows the idea. Ask: “How do I block a proposal?” Read the answer, then open its source: the house's own consensus guide.

The assistant explains a written agreement. Your members decide what to do.

LocalNodes is pre-launch. A shared fund and member votes are coming.

Book a 20-minute walk through the demo at [demo URL].
```

## Numbered shot list

1. **0:00–0:11 — Juniper House library:** show the existing group Topics list, with its Consensus Decision Guide and meeting-minute titles visible; this is the fictional example for the civic audience.
2. **0:11–0:23 — Group assistant:** open the existing AI assistant on that group page and type “How do I block a proposal?”
3. **0:23–0:36 — Actual assistant answer:** show the explanation of the house's written block procedure and a working source link to its Consensus Decision Guide.
4. **0:36–0:50 — Consensus Decision Guide source document:** click the actual citation and show “3. Consent, stand-aside and block” and “4. When a proposal is blocked.”
5. **0:50–1:00 — Juniper House library:** return to the same document list and hold it for the coming-feature sentence and call to action; no proposal submission or voting screen appears.

## Screen and claim evidence — not narration

Checked against the checkout on 2026-11-11. Screens are implemented; footage and this exact live answer remain **UNVERIFIED**. The fictional co-op illustrates a document workflow for civic groups; it is not presented as an association using the service. “Library” describes the existing Topics list, not a new navigation label.

| Shot / narrated claim | Status | Code or content evidence |
|---|---|---|
| 1, 5: Existing group document list with fictional Juniper House material. | BUILT | `html/modules/custom/boulder_demo/content/entity/group.yml:145` names the group; `html/modules/custom/boulder_demo/content/entity/topic.yml:304` begins its document records. `html/modules/custom/localnodes_import/src/Controller/RunReportController.php:69` names the Topics route; `html/modules/custom/localnodes_import/tests/src/Kernel/ImportActivityTest.php:431` loads the shipped view and checks its route. |
| 2: Existing assistant input in the current group. | BUILT | `html/modules/custom/localnodes_platform/config/install/block.block.socialblue_aideepchatchatbot.yml:18` and `:21` configure the assistant; `html/modules/custom/social_ai_indexing/templates/ai-deepchat.html.twig:48` renders the component; `html/modules/custom/social_ai_indexing/social_ai_indexing.module:129` supplies group context. |
| 3: Explanation with an actual link to a retrieved document. | BUILT | `html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php:99` and `:105` build the linked sources. `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:10` and `:13` require searching the records. This exact question and answer still need a live check. |
| 4: The source document and its written procedure. | BUILT | `html/modules/custom/boulder_demo/src/Plugin/DemoContent/BoulderTopic.php:17` uses the existing topic-node loader. `html/modules/custom/boulder_demo/content/juniper-house/02-consensus-decision-guide.txt:19` and `:25` contain the two sections; `:27` says a block stops the decision and has no majority override. This is house text, not an automated decision feature. |
| Assistant explains and has no action authority. | BUILT | `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:37` enables no actions; `html/modules/custom/social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml:9` enables only document retrieval. |
| Complete shared fund and member voting offer is coming. | PLANNED | `.planning/workstreams/v4/ROADMAP.md:78` and `:79` leave the complete decision and money flows unfinished. `.planning/gtm/STRATEGIC-REVIEW-1111.md:7` supplies the pre-launch context. No future-feature screen is depicted. |

## Capture handoff — not narration

Use a permitted Juniper House member session on the approved public demo after visitor access and live answers pass the `DEMO-QA.md` handoff. Capture Q4 and open the cited guide. The answer must explain the written rule, including that a block pauses the decision. Do not stage a successful proposal or imply that the assistant takes the decision. If the answer fails, report it and defer the recording; never replace it with prepared answer text.

Keep Juniper House's fictional label visible when its document opens. Frame only the fictional example and its readable text, with no unrelated group content or administrator controls. Shorten a wait only with a brief “Waiting time shortened” caption. Keep the single future-feature sentence over the document list. No other feature or new screen is added for this video.

The final sentence matches `pitches/PITCH-CIVIC.md`. Replace `[demo URL]` with the approved spoken URL before submitting the narration to the video tool; keep the rest verbatim. Timings target a 60-second edit and do not claim measured response speed. Refresh the dated demo corpus and events before December 29, 2026.

**Availability update, 2026-11-11, Job 22:** the named Juniper House release and live answers remain unverified. Before recording, I24 requires the actual seeded-content/source revision and checked demo URL, visitor access, exact questions and source links. These are planned shots; the old source paths and BUILT screen rows do not establish the demo release. Do not record the narration until those checks pass.
