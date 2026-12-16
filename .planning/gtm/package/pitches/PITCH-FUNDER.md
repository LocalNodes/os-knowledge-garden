# For a prospective funder

A community loses more than a volunteer when the person who remembers its decisions leaves. Funding another tool is hard to justify unless the next members can use it to find answers for themselves.

LocalNodes is pre-launch, open-source software for a community's shared memory. The document importer and an AI assistant with source links are built. Members ask questions about their group's records and open the documents behind the answer. The assistant advises; members retain decision-making.

Housing co-ops and land trusts are the first pilot audience. The planned Juniper House demo supplies fictional bylaws, agreements, a budget and meeting records, including a six-member turnover. It gives a concrete way to examine “ask your bylaws.” We have no community pilot results yet.

A shared fund, member votes and consensus proposal tools are coming. Card contributions and bank reimbursements are coming; a host-run site archive has passed a local restore check, while hosted delivery and moving help remain unverified. They are separate from what the library demonstrates today.

A grant would pay for putting the library into use with the first co-ops: document preparation, hosting, member guidance, and checking answers and access with participants. The proposed measures are practical: can a new member find an agreement, does the cited passage support the answer, and do private records stay within the group? The work would also record what people could not find and what they want changed.

Trial budget: $1,500 to $3,000 per community for preparing documents, hosting, guiding members and checking answers. It would require a participating community's document permission, a member contact and time to try the questions. Grant eligibility and terms need to be checked for the intended funder.

Book a 20-minute walk through the demo at [demo URL].

---

## Claims for review — not part of the pitch

Checked against this checkout on 2026-11-11. BUILT means implementation exists, not public launch, successful adoption or demonstrated social impact. Demo visitor access and live Juniper answers remain UNVERIFIED. This is a generic pitch, not an application to a named program.

| Product, pilot or funding claim | Status | Evidence and limit |
|---|---|---|
| Open-source software. | BUILT | `composer.json:5` declares GPL-2.0-or-later; `LICENSE:1` supplies the license. This does not promise a completed hosted-service exit flow. |
| Importer and ordinary-language document assistant with source links are built. “Shared memory” describes these features. | BUILT | `html/modules/custom/localnodes_import/src/Service/DocumentTextExtractor.php:40`; `html/modules/custom/localnodes_import/src/Service/TopicFactory.php:169` and `:176`; `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:10`, `:13` and `:19`; `html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php:105`. No promise of perfect extraction or answers. |
| Assistant advises and has no decision-making actions. | BUILT | `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:37` enables no actions; `html/modules/custom/social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml:9` allows retrieval only. |
| First pilots target housing co-ops/land trusts; no community pilot results yet. | IN REVIEW | `.planning/gtm/STRATEGIC-REVIEW-1111.md:11` sets the first audience; `:7` records no community use. Audience choice is not validated demand or a signed pilot. Recheck before sending. |
| Planned fictional Juniper House library and turnover demo; release availability is unverified. | IN REVIEW | `html/modules/custom/boulder_demo/content/entity/group.yml:152`; `html/modules/custom/boulder_demo/content/entity/topic.yml:304`; `html/modules/custom/boulder_demo/content/juniper-house/11-minutes-2026-08-04.txt:11`. Revised content and runtime checks await acceptance. No real customer is represented. |
| Complete fund/voting offer, consensus tools and card/bank flows are coming; a host-run archive has passed a local restore check. | PLANNED FINANCE; LOCAL ARCHIVE CHECKED | `.planning/workstreams/v4/ROADMAP.md:78`, `:79` and `:81` leave the complete finance/decision offer planned. Job 22 update, 2026-11-11: `.planning/gtm/PILOT-ACCEPTANCE-CHECKLIST.md` I09 records SQL, public/private uploads, manifest, checksums and restore guide; credentials, sessions/logs and derived indexes are excluded. I10/I11/S05 leave hosted delivery, moving help and the public-image release check open. This is not proof that an organizer can press a button or move the hosted site unaided. |
| Grant would fund first-pilot document work, hosting, guidance and answer/access evaluation, with practical measures. | PLANNED | Proposed use of funds, not an implemented product feature or an awarded grant. `.planning/gtm/STRATEGIC-REVIEW-1111.md:11` sets co-ops first; `.planning/gtm/package/DEMO-QA.md:5` specifies source checks and its loading handoff specifies access checks. This proposal needs a scoped budget and participant agreement. |
| Participation requirements and eligibility/terms check. | IN REVIEW | `.planning/gtm/package/BRIEF.md:19` requires participation effort. `.planning/gtm/STRATEGIC-REVIEW-1111.md:37` treats customer grants as a route and fiscal-sponsor eligibility as unconfirmed. No named-program availability, eligibility, matching-fund or audit-funding claim is made. |
| $1,500 to $3,000 per community for preparing documents, hosting, guiding members and checking answers. | PRICE, confirmed by Tom 2026-11-11 | `.planning/gtm/package/PKG-ORCH-INBOX.md:238` sets the figures and scope; `:248` confirms them and `:250` defines the community/site unit. `.planning/gtm/STRATEGIC-REVIEW-1111.md:29` is the recorded pricing anchor. Setup/support price for one community/site, including all its groups and members; not the ongoing subscription. No awarded grant or sponsor is claimed. |
