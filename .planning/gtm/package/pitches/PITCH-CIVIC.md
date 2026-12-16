# For neighborhood and civic groups

“What did we decide about the garden?” The person who remembers has stepped down. The answer might be in old minutes, an email attachment or a chat nobody new can find.

LocalNodes gives your community a shared memory: a library and an AI assistant that answers from your group's records, with links to the documents behind the answer. Members can ask in ordinary words and read the original decision before acting on it.

Start with meeting minutes, bylaws and the agreements volunteers need when they take over a job. The assistant advises; members make the decisions. An answer can help someone find a rule, but it does not adopt a proposal or speak for the group.

A shared fund and a shared say through member votes are coming. Contributions by card and reimbursements to a bank account are coming too. Start by checking whether the library makes your existing work easier.

LocalNodes is pre-launch. It is for local organizing across different views: a neighborhood association, tenant group, mutual aid network or block club can bring its own purpose and records.

The pilot costs nothing for the first three months. After that, the planned price is $49 a month for your whole community, including all its groups and members, with no charge unless you choose to continue. Bring a volunteer contact, a handful of documents you have permission to share, and time to check answers against the originals.

Book a 20-minute walk through the demo at [demo URL].

---

## Claims for review — not part of the pitch

Checked against this checkout on 2026-11-11. BUILT means implementation exists, not public availability or a completed civic pilot. Live demo access and answers remain UNVERIFIED. This draft is for Claude review before use.

| Product or offer claim | Status | Evidence and limit |
|---|---|---|
| Library and assistant use the group's records and accept ordinary questions. “Shared memory” describes these features. | BUILT | `html/modules/custom/localnodes_import/src/Service/TopicFactory.php:169` creates document topics; `:176` stores extracted text. `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:10` requires retrieved content, `:13` uses the question's words and `:19` requires plain language. This does not guarantee an answer to every question. |
| Members can follow source links to the original decision document. | BUILT | `html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php:99` and `:105` render a titled source link. `html/modules/custom/social_ai_indexing/src/Citation/CitationRewriter.php:70` removes uncited text. Members still check the source. |
| The document assistant advises and cannot adopt proposals or speak with decision authority. | BUILT | `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:37` enables no actions. `html/modules/custom/social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml:9` enables only the search tool. This is the document assistant's current scope. |
| Complete shared fund and member voting offer is coming. | PLANNED | `.planning/workstreams/v4/ROADMAP.md:78` and `:79` show unfinished governance and money flows. No claim that members can use the complete offer today. |
| Card contributions and bank reimbursements are coming. | PLANNED | `.planning/workstreams/v4/ROADMAP.md:79` specifies these future money flows. No date, provider or availability claim. |
| Pre-launch, nonpartisan civic use and proposed trial effort. | IN REVIEW | `.planning/gtm/STRATEGIC-REVIEW-1111.md:7` records no community use; `:11` names civic groups as an audience. `.planning/gtm/package/BRIEF.md:19` requires trial effort; `:27` requires nonpartisan civic copy. These are proposed terms and audience choices, not adoption evidence. |
| Pilot costs nothing for the first three months; planned continuation is $49 a month for the entire community/site, including all groups and members, only if it chooses to continue. | PRICE, confirmed by Tom 2026-11-11 | `.planning/gtm/package/PKG-ORCH-INBOX.md:238` sets the figures and scope; `:248` confirms them and `:250` defines the community/site unit. `.planning/gtm/STRATEGIC-REVIEW-1111.md:29` is the recorded pricing anchor. Commercial terms confirmed in the inbox, not a claim that automatic renewal/opt-in enforcement has been verified in this checkout. The sign-up implementation lives outside this checkout and is UNVERIFIED here; the local billing ruling records free pilot months at `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-RULINGS-1108.md:77`. |
