# For housing co-ops and land trusts

Half the house is moving out. Who remembers why the guest rule changed, which repair was paid for, or what the next treasurer needs to know? A folder of documents helps only if the next members can find the answer.

Your co-op's site gives each house its own group, with a shared space for the whole co-op. Its library assistant answers from your house's own pages plus pages a group has shared with the whole co-op. Ask in ordinary words, then open the source and check the agreement.

The planned Juniper House demo is a fictional twelve-member house, with bylaws, agreements, dated minutes and a six-member turnover. Its turnover story shows what nearly left with six departing members. Try “What do our bylaws say about guests?” The useful distinction is between guests at meetings in the bylaws and overnight guests in the house agreements.

The assistant advises; members make decisions. One fund and one set of decisions per house group are coming, with a shared say through member votes. Consensus proposal tools are coming too. The library is the place to start.

LocalNodes is pre-launch. The pilot costs nothing for the first three months. After that, the planned price is $49 a month for the whole house, with no charge unless you choose to continue. Bring one member contact, a small set of documents you have permission to share, and time to check whether the answers help new members.

Book a 20-minute walk through the demo at [demo URL].

---

## Claims for review — not part of the pitch

Checked against this checkout on 2026-11-11. BUILT means implementation exists, not that a public deployment or this audience's pilot has passed. Demo loading, visitor access and live answers remain UNVERIFIED. This draft is for Claude review before use.

| Product or offer claim | Status | Evidence and limit |
|---|---|---|
| Library and assistant answer from group documents in ordinary words. “Shared memory” describes these features. | BUILT | `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:10` restricts answers to search results; `:13` searches using the question; `:19` requires plain words. `html/modules/custom/localnodes_import/src/Service/TopicFactory.php:169` creates a group document topic and `:176` stores extracted text. This does not establish that every question is answerable. |
| Source links let the member open the document. | BUILT | `html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php:99` renders citations; `:105` builds title/URL links. `html/modules/custom/social_ai_indexing/src/Citation/CitationRewriter.php:70` removes uncited claims. No promise of infallibility. |
| The planned Juniper House demo has fictional documents, a turnover scenario and the guest distinction; release availability is unverified. | IN REVIEW | `html/modules/custom/boulder_demo/content/entity/group.yml:152`; `html/modules/custom/boulder_demo/content/entity/topic.yml:304`; `html/modules/custom/boulder_demo/content/juniper-house/11-minutes-2026-08-04.txt:11`; `html/modules/custom/boulder_demo/content/juniper-house/01-bylaws.txt:11`; `html/modules/custom/boulder_demo/content/juniper-house/03-house-agreements.txt:13`. Revised content and runtime demo await acceptance. |
| Assistant advises rather than making decisions. | BUILT | `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:37` has no enabled actions; `html/modules/custom/social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml:9` enables only the retrieval tool. This describes the document assistant. |
| Complete member fund/voting offer and consensus proposal tools are coming. | PLANNED | `.planning/workstreams/v4/ROADMAP.md:78` and `:79` leave governance and money in/out unfinished; `:81` places consensus proposals in group templates. Existing partial implementations do not establish readiness of the whole offer. |
| Pre-launch and proposed trial effort. | IN REVIEW | `.planning/gtm/STRATEGIC-REVIEW-1111.md:7` records no community use; `.planning/gtm/package/BRIEF.md:19` requires trial effort; the later confirmed-price ruling supersedes its placeholder instruction. Scope and terms need approval; no duration or launch date offered. |
| Pilot costs nothing for the first three months; planned continuation is $49 a month for the entire community/site, including all groups and members, only if it chooses to continue. | PRICE, confirmed by Tom 2026-11-11 | `.planning/gtm/package/PKG-ORCH-INBOX.md:238` sets the figures and scope; `:248` confirms them and `:250` defines the community/site unit. `.planning/gtm/STRATEGIC-REVIEW-1111.md:29` is the recorded pricing anchor. Commercial terms confirmed in the inbox, not a claim that automatic renewal/opt-in enforcement has been verified in this checkout. The sign-up implementation lives outside this checkout and is UNVERIFIED here; the local billing ruling records free pilot months at `.planning/workstreams/v4/phases/23-self-serve-onboarding/23-RULINGS-1108.md:77`. |
