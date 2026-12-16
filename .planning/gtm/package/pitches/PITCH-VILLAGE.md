# For pop-up villages and gatherings

The gathering opens soon. People need to find the agreements, understand the shared budget and know who decided what. When everyone leaves, who keeps the record useful for the next gathering?

LocalNodes starts with a shared memory: a library with an AI assistant that answers from your group's documents and cites its sources. Put the agreements, working budget and meeting notes together. A newcomer can ask a question in ordinary words and follow the answer back to the record.

The document importer is built for PDF, Word and text files. The assistant advises; people make decisions. A budget document can explain an approved amount and its date. A live balance is a different feature, and live fund answers are coming.

A shared fund and a shared say through member votes are coming. Tools to close and settle a village fund are coming; a host-run records-and-files archive has passed a local restore check, while hosted delivery and moving help remain unverified. Those are part of making the knowledge and the money useful after people go home.

LocalNodes is pre-launch. The proposed village route is one sponsored pilot. A sponsor budget of $1,500 to $3,000 per community pays for preparing documents, hosting, guiding members and checking answers. Bring an organizer contact, a small document set and time for participants to check whether they can find reliable answers. The starting scope is the library.

Book a 20-minute walk through the demo at [demo URL].

---

## Claims for review — not part of the pitch

Checked against this checkout on 2026-11-11. BUILT means implementation exists, not that a village pilot or public demo has passed. Live access and answers remain UNVERIFIED. This draft is for Claude review before use.

| Product or offer claim | Status | Evidence and limit |
|---|---|---|
| Shared library, ordinary-language document answers and source links. “Shared memory” describes these features. | BUILT | `html/modules/custom/localnodes_import/src/Service/TopicFactory.php:169` creates document topics and `:176` stores text; `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:10`, `:13` and `:19` define retrieved, ordinary-language answers; `html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php:105` renders source links. No guarantee that every question has an answer. |
| PDF, Word and text import is implemented. | BUILT | `html/modules/custom/localnodes_import/src/Service/DocumentTextExtractor.php:40` supports PDF, DOCX, DOC, ODT, TXT and MD; `html/modules/custom/localnodes_import/src/Service/TopicFactory.php:157` extracts text and `:169` creates its topic. Scanned or unreadable files may not produce searchable text. |
| The assistant advises; a dated budget document is not a live account read. | BUILT | `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:37` has no enabled actions; `html/modules/custom/social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml:9` enables retrieval only. `html/modules/custom/boulder_demo/content/juniper-house/06-2026-budget-and-repair-fund.txt:5` explicitly dates the demo ledger. |
| Live fund answers are coming. | PLANNED | `.planning/workstreams/v4/ROADMAP.md:292` defines the future live, dated fund-answer tool; `:303` says its plans are still to be written. Do not present a document balance as that feature. |
| Complete shared fund/member voting offer and end-of-gathering settlement are coming; a host-run archive has passed a local restore check. | PLANNED FINANCE; LOCAL ARCHIVE CHECKED | `.planning/workstreams/v4/ROADMAP.md:78` and `:79` cover unfinished decision/money flows; `:701` specifies future village settlement. Job 22 update, 2026-11-11: `.planning/gtm/PILOT-ACCEPTANCE-CHECKLIST.md` I09 records SQL, public/private uploads, manifest, checksums and restore guide, excluding credentials, sessions/logs and derived indexes. I10/I11/S05 leave hosted delivery, moving help and the public-image release check open. No automatic settlement or funded village-service commitment is made. |
| Pre-launch, one conditional sponsored village pilot and organizer effort. | IN REVIEW | `.planning/gtm/STRATEGIC-REVIEW-1111.md:7` records no community use and `:11` makes the village pilot conditional on a sponsor. `.planning/gtm/package/BRIEF.md:19` requires organizer effort. No sponsor or funded pilot is claimed. |
| $1,500 to $3,000 per community for preparing documents, hosting, guiding members and checking answers. | PRICE, confirmed by Tom 2026-11-11 | `.planning/gtm/package/PKG-ORCH-INBOX.md:238` sets the figures and scope; `:248` confirms them and `:250` defines the community/site unit. `.planning/gtm/STRATEGIC-REVIEW-1111.md:29` is the recorded pricing anchor. Setup/support price for one community/site, including all its groups and members; not the ongoing subscription. No awarded grant or sponsor is claimed. |
