---
created: 2026-11-11
title: Site terms and the homepage say less (or more) than the product does about AI indexing and export
area: platform
gate: pilot
source: orchestrator answers to the co-op pilot sheet, questions 8 and 14, PILOT-SHEET-ANSWERS.md, 2026-11-11
---

## Problem

Two public statements do not match what the software does today.

1. **What reaches the AI provider.** The draft site terms (`html/modules/custom/localnodes_platform/templates/localnodes-site-terms.html.twig:50`) mention "your question and the pages it uses". In fact the text of every indexed event, topic, post and comment, including text taken out of attached files, is sent to Google's Gemini API when it is indexed (`search_api.server.ai_knowledge_garden.yml:18` and `:22`; `search_api.index.social_posts.yml:52`, `:105-111`; `search_api.index.social_comments.yml:63`). Private-group content is indexed like the rest; privacy is enforced when results are read back.
2. **Export.** The live homepage of `localnodes.xyz` says "Leave whenever you want. Export everything and move your site." No export code, test or route exists (`PILOT-SHEET-ANSWERS.md`, question 14).

A housing co-op puts leases, minutes and member names in its library. Both statements are ones a careful house would rely on.

## Solution

Before the first real pilot site is provisioned:

- Reword the terms' AI paragraph to say that the whole library's text is sent to the chosen AI provider for indexing, and that questions and the passages used to answer them are sent when a member asks. Name the provider and say whether the project is a paid one (on a paid Gemini project Google does not use the content for training; on a free one it may). This goes into the lawyer's pass on the terms.
- **Export: Tom decided 2026-11-11, the line stays and an export gets built.** He asked whether we could just make sure they can export, and said he definitely wants to make it a smooth path for them to take it to their next server, or start a fresh one on their own. The 22.2 lane has the job (inbox entry "site export and restore (pilot grade)"): one archive with the database, files, a manifest and restore steps, secrets left out, and one restore on a fresh install on record. No real pilot is invited before that record exists. The same promise is in the pilot-end mail (`localnodes-onboarding/server/utils/mail-copy.ts`, "so you can export what you need") and on the homepage (`app/components/RoadmapSection.vue:16`); both stay as written.
- (withheld from the public copy: a legal question)
- Later, not for the pilot: a per-group switch that keeps a group's content out of AI indexing.

## Update 2026-11-11 (todo triage)

- Gate corrected to **pilot**: a house must not upload leases and member names under terms that leave out indexing.
- The export half is done: the host-run export command, its tests and a dated restore record exist (`22.2-EXPORT-RESTORE-CHECK.md`). A self-service "Export this site" button is a separate follow-up and not a pilot requirement.
- Still open: the terms do not say that library text is sent to the AI provider to build the search index, and the "aren't used to train AI models" line has no recorded source for the pilot's actual provider arrangement. One legal read covers this and `terms-lawyer-review-personal-data`.

## Update 2026-11-11 (22.2 lane, pilot gate B)

- **Source read:** Gemini API Additional Terms of Service, https://aistudio.google.com/docs/terms (https://ai.google.dev/gemini-api/terms redirects there), read 2026-11-11, "Effective March 23, 2026".
  - Paid Services: Google "doesn't use your prompts or responses to improve our products", processes them under the Data Processing Addendum, and "logs prompts and responses for a limited period of time, solely for detecting and preventing violations" of its policies. The wording is "improve our products", not "train".
  - Unpaid Services (the free quota): Google uses the content and responses "to provide, improve, and develop" its products, and "human reviewers may read, annotate, and process your API input and output". "Do not submit sensitive, confidential, or personal information to the Unpaid Services."
  - **So the no-use promise holds only on a paid key.** The pilot key is not paid before 11-13; no real house is invited before it is.
- **What the code sends (indexing):** `search_api.index.social_posts` (event, post, topic) and `social_comments` are `index_directly: true` (long items finish on cron, `cron_limit: 8`). The rendered item and the text extracted from attached files go to the embeddings engine `gemini__models/gemini-embedding-2` (`search_api.server.ai_knowledge_garden.yml`). Vectors are kept in the site's own Qdrant collection `knowledge_garden`. Indexing calls embeddings only, no chat model (ai_search `EmbeddingBase`). Private-group content is indexed; access is checked when results are read back.
- **Other provider:** with `AI_PROVIDER=openrouter`, `localnodes_openrouter` moves chat and embeddings to the organizer's OpenRouter key (ZDR hosts forced). OpenRouter's terms were not read for this gate. The terms therefore say "its AI service" and name no provider.
- **Terms changed** on hub branch `terms-ai-indexing`, following the orchestrator's 10:30 note: no no-training promise until the paid status is recorded; access, AI and leaving sentences from the house-records notice (S07, S08, S11 to S13, S19, S21, S22). "Draft for review" is kept; the version date moves to 2026-11-11 (the pinned test requires it; it is not an effective date).
- When the paid status is recorded, the sentence "Its rules for this site's account … are being confirmed" can firm up to what the paid terms say above.

## Added 2026-11-11 (about 15:00 MST): wallet address on a site with the fund on

The merged terms (hub main `4726989b`) no longer mention a wallet, which is right for a first pilot (fund and votes off). When `localnodes_web3` is enabled, the "What this site keeps" bullet must also say the site keeps the public address of a wallet the member connects. The 22.2 lane builds this after the nightly backup, tested in both states. It gates switching the fund on for a real community, not the library-only pilot.
