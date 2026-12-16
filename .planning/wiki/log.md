# Log

- 2026-07-26 — wiki created; Ostrom panel research note placed in raw/transcripts/

## [2026-07-26] ingest | Governing the Commons — 30 Years Later
- Ingested: raw/transcripts/2026-07-16-governing-the-commons-30-years-later.md
- Created entities/elinor-ostrom.md
- Created entities/ostrom-workshop.md
- Created concepts/common-pool-resource.md
- Created concepts/commons-self-governance.md
- Created concepts/experiential-know-how-and-misinformation.md
- Created concepts/institutional-analysis-and-development-framework.md
- Created concepts/polycentric-governance.md
- Created concepts/social-ecological-systems.md
- Created concepts/thick-and-thin-methodology.md
- Updated index.md and log.md

## [2026-07-26] ingest | Experiment with expert-weighted and tunable quadratic funding
- Ingested: raw/transcripts/2026-07-15-experiment-with-expert-weighted-and-tunable-quadratic-funding.md (left unmodified)
- Created entities/dao-security-fund.md
- Created entities/griff-green.md
- Created entities/kevin-owocki.md
- Created concepts/emergency-multisig-governance.md
- Created concepts/ethereum-security-as-a-public-good.md
- Created concepts/expert-weighted-quadratic-funding.md
- Updated concepts/commons-self-governance.md with a reciprocal link
- Updated concepts/polycentric-governance.md with reciprocal links
- Updated index.md and log.md

## [2026-09-12] ingest | Curated seed pass: P2P Foundation + movement sources (issue #7)
- Skill: bundled research/llm-wiki v2.1.0 (installed skill == upstream doc v2026.9.11 apart from frontmatter)
- Set WIKI_PATH=/home/localnodes/.hermes/wiki in the Hermes env file (was unset; the skill would have defaulted to ~/wiki, which does not exist)
- Rewrote SCHEMA.md to the full skill-prescribed contract (frontmatter spec, raw/ sha256 frontmatter, 16-tag taxonomy, page thresholds, update policy) + a LocalNodes Provenance rule: source claims are attributed to the source; only .hermes.md Purpose may be written as a LocalNodes decision
- Legacy audit: all 15 v1-seat pages conform (required frontmatter present, tags in taxonomy, >=2 wikilinks) — NOTHING moved to raw/legacy/. Eight of them carried a '## LocalNodes (product) implications' heading with no .hermes.md backing; heading renamed to '## Possible product implications (inferred by the wiki — NOT a LocalNodes decision)', content untouched, updated: bumped
- Created entities/localnodes.md + raw/decisions/hermes-md-purpose-2026-09-11.md (verbatim Purpose excerpt) as the wiki's only decision source
- Seeded 24 sources via firecrawl scrape (markdown, onlyMainContent), each filed to raw/articles/<slug>.md with source_url/ingested/sha256:
  - ingest | Commons Stack | raw/articles/commons-stack.md | entities/commons-stack.md | https://www.commonsstack.org/
  - ingest | Token Engineering Commons (TEC) | raw/articles/token-engineering-commons.md | entities/token-engineering-commons.md | https://tecommons.org/
  - ingest | Giveth | raw/articles/giveth.md | entities/giveth.md | https://giveth.io/about
  - ingest | Gitcoin | raw/articles/gitcoin.md | entities/gitcoin.md | https://www.gitcoin.co/about
  - ingest | Greenpill Network | raw/articles/greenpill-network.md | entities/greenpill-network.md | https://greenpill.network/
  - ingest | Platform Cooperativism | raw/articles/platform-cooperativism.md | concepts/platform-cooperativism.md | https://wiki.p2pfoundation.net/Platform_Cooperativism
  - ingest | Cosmo-Localism | raw/articles/cosmo-localism.md | concepts/cosmo-localism.md | https://wiki.p2pfoundation.net/Cosmo-Localism
  - ingest | Commons Transition | raw/articles/commons-transition.md | concepts/commons-transition.md | https://wiki.p2pfoundation.net/Commons_Transition
  - ingest | Partner State | raw/articles/partner-state.md | concepts/partner-state.md | https://wiki.p2pfoundation.net/Partner_State
  - ingest | Open Cooperativism | raw/articles/open-cooperativism.md | concepts/open-cooperativism.md | https://wiki.p2pfoundation.net/Open_Cooperativism
  - ingest | Open Cooperatives | raw/articles/open-cooperatives.md | concepts/open-cooperativism.md | https://wiki.p2pfoundation.net/Open_Cooperatives
  - ingest | Network Nations | raw/articles/network-nations.md | entities/network-nations.md | https://networknations.network/
  - ingest | Network Nations Knowledge Garden | raw/articles/network-nations-garden.md | entities/network-nations.md | https://garden.networknations.network/
  - ingest | Zuzalu City | raw/articles/zuzalu.md | entities/zuzalu.md | https://www.zuzalu.city/
  - ingest | Valley of the Commons | raw/articles/valley-of-the-commons.md | entities/valley-of-the-commons.md | https://valleyofthecommons.com/
  - ingest | Knowledge Commons | raw/articles/knowledge-commons.md | concepts/knowledge-commons.md | https://wiki.p2pfoundation.net/Knowledge_Commons
  - ingest | Commons | raw/articles/commons.md | concepts/commons.md | https://wiki.p2pfoundation.net/Commons
  - ingest | Peer Production | raw/articles/peer-production.md | concepts/peer-production.md | https://wiki.p2pfoundation.net/Peer_Production
  - ingest | Commons-Based Peer Production | raw/articles/commons-based-peer-production.md | concepts/commons-based-peer-production.md | https://wiki.p2pfoundation.net/Commons-Based_Peer_Production
  - ingest | Community Land Trusts | raw/articles/community-land-trust.md | concepts/community-land-trust.md | https://wiki.p2pfoundation.net/Community_Land_Trusts
  - ingest | Aragon | raw/articles/aragon.md | entities/aragon.md | https://aragon.org/
  - ingest | Colony | raw/articles/colony.md | entities/colony.md | https://colony.io/
  - ingest | Moloch DAO | raw/articles/moloch-dao.md | entities/moloch-dao.md | https://github.com/MolochVentures/moloch
  - ingest | Zodiac | raw/articles/zodiac.md | entities/zodiac.md | https://zodiac.wiki/
  - ingest | Open Social | raw/articles/open-social.md | entities/open-social.md | https://github.com/goalgorilla/open_social
- Rebuilt index.md (39 Layer 2 pages, 28 raw sources)
- Source substitutions recorded on the pages themselves: Community_Land_Trust stub -> Community_Land_Trusts; Open_Cooperativism stub + Open_Cooperatives; molochdao.com 403 -> github.com/MolochVentures/moloch; docs.gnosisguild.org DNS fail -> zodiac.wiki -> zodiac.eco; drupal.org/project/social 406/CAPTCHA -> github.com/goalgorilla/open_social
- Known gaps: zuzalu.city renders only a beta app shell (its vision lives on an unfetched GitBook); giveth.io and gitcoin.co name no founders on the fetched pages; only the garden.networknations.network index was fetched, not its sub-pages
- Added an OUTBOUND row for the wiki to /home/localnodes/projects/os-knowledge-garden/.hermes.md (path, query, ingest, provenance rule)

## [2026-09-12] lint | 0 navigation issues found
- Scoped to requested navigation checks across all 39 Layer 2 pages: MISSING_FROM_INDEX=0; broken wikilinks=0; orphan pages=0.
- Broken-link scan included index.md. Orphans were measured using inbound links from other Layer 2 pages, excluding index.md and self-links.
- No content or index changes. Full frontmatter, source-drift, and semantic audits were not part of this scoped check.

## [2026-09-12] query | Knowledge commons: P2P Foundation framing versus LocalNodes decisions
- Read [[knowledge-commons]], [[commons]], and [[localnodes]], checked the raw Knowledge Commons source and current `.hermes.md` Purpose.
- Answer distinguishes attributed Hess/Pang/Bauwens framings from Tommy's knowledge-garden product decision; no particular commons definition or governance/funding model is adopted by that decision.
- Not filed as a query page: straightforward lookup of existing compiled pages. No content or index changes.

## [2026-09-12] query | Knowledge commons definition and LocalNodes decision boundary
- Re-read [[knowledge-commons]], [[commons]], [[localnodes]], the raw Knowledge Commons description, and current `.hermes.md` Purpose for the user's query.
- Answer cites the compiled pages, distinguishes the source's attributed definitions from Tommy's product direction, and identifies theory/governance choices not recorded as adopted.
- Not filed: existing pages already cover this lookup. No content or index changes.

## [2026-09-12] ingest | Zodiac canonical source + Gnosis Guild (Tommy follow-up on issue #7)
- Re-fetched Zodiac from its canonical site www.zodiac.eco and filed it as raw/articles/zodiac-eco.md; the earlier raw/articles/zodiac.md (fetched via zodiac.wiki, which redirects there) is KEPT as the secondary source — raw is immutable
- Rewrote entities/zodiac.md against the canonical capture; added entities/gnosis-guild.md and concepts/governance-pattern-language.md
  - ingest | Zodiac (canonical fetch) | raw/articles/zodiac-eco.md | entities/zodiac.md | https://www.zodiac.eco/
  - ingest | Gnosis Guild | raw/articles/gnosis-guild.md | entities/gnosis-guild.md | https://www.gnosisguild.org/
  - ingest | gnosis guild — writing index (Paragraph) | raw/articles/gnosis-guild-writing.md | entities/gnosis-guild.md | https://paragraph.com/@gnosis-guild-2
  - ingest | A Prehistory of DAOs | raw/articles/gg-prehistory-of-daos.md | entities/gnosis-guild.md | https://paragraph.com/@gnosis-guild-2/a-prehistory-of-daos
  - ingest | Holding in Common | raw/articles/gg-holding-in-common.md | entities/gnosis-guild.md | https://paragraph.com/@gnosis-guild-2/holding-in-common
  - ingest | Zodiac.wiki Begins | raw/articles/gg-zodiac-wiki-begins.md | concepts/governance-pattern-language.md | https://paragraph.com/@gnosis-guild-2/zodiac-wiki-begins
  - ingest | Zodiac: The expansion pack for DAOs | raw/articles/gg-zodiac-expansion-pack.md | entities/gnosis-guild.md | https://paragraph.com/@gnosis-guild-2/zodiac-the-expansion-pack-for-daos
- Finding: the canonical fetch CONFIRMS rather than corrects the earlier one — zodiac.eco names neither Gnosis Guild nor any module (checked with a full-page, non-main-content fetch). The link runs the other way: gnosisguild.org claims Zodiac as one of its projects, and the 2021-09-14 launch post carries the standard (Avatars/Modules/Modifiers/Guards; Reality, Bridge, Exit, Delay, Scope, Safe Minion, Usul)
- Contradiction recorded on BOTH entities/zodiac.md and entities/gnosis-guild.md (contested: true, mutual contradictions:): 2021-22 Zodiac = open standard and public good with many stewards; 2026 Zodiac = subscription product, no standard, no modules, no originator named. Both first-party; no source states a spin-out or rebrand
- Posts deliberately NOT filed: Zodiac Pilot and Onchain Permissions (release notes), Q1/Q2 2023 reports (corporate reporting). Only one new concept qualified; the cooperative/Ostrom material in the other posts was cross-linked to existing pages instead of padding new ones
- Rebuilt index.md (41 Layer 2 pages, 35 raw sources). No .hermes.md change needed (rendered file; the OUTBOUND wiki row lives in tooling/seat/templates/hermes.md)

## [2026-09-12] lint | 0 navigation issues found; 2 contested pages
- Scoped to requested index completeness, broken wikilinks, orphans, and contested markers across 41 Layer 2 pages.
- MISSING_FROM_INDEX=0; BROKEN_WIKILINKS=0; ORPHANS=0.
- Broken-link scan included index.md. Orphans use inbound links from other Layer 2 pages, excluding index.md and self-links.
- Contested: entities/gnosis-guild.md; entities/zodiac.md.
- No content or index changes. Full frontmatter, source-drift, and semantic audits were outside this scoped check.

## [2026-09-12] ingest | Recovered the archived zodiac.wiki (Tommy: 'a lot of my thinking was based on the old zodiac.wiki knowledge')
- zodiac.wiki now redirects to the 2026 zodiac.eco product page, which carries none of the old content. Recovery source chosen: the wiki's own SOURCE REPO github.com/gnosisguild/zodiac-wiki @ 224ff2067317d4a849fd14ce7aa4921d3fae3f2e (2026-02-17) — higher fidelity than Wayback, which was checked first (400 CDX rows, almost all Next.js image assets)
- All 65 source pages filed under raw/archived/ as 19 immutable raws, each with archived: true, the repo+sha, and <!-- ===== path ===== --> delimiters: 5 overview, 8 module docs (+their operator tutorials), 5 pattern categories (category page + every leaf pattern), 1 stories collection
- New Layer 2 pages: concepts/zodiac-standard.md (Avatars/Modules/Modifiers/Guards + all 8 named modules with operator detail), concepts/dao-governance-patterns.md (all 30 leaf patterns named across 5 categories, with authorship counts), concepts/dao-failure-stories.md (all 7 stories with the wiki's own Lessons)
- Updated entities/zodiac.md (archived-standard section, contested: true kept) and concepts/governance-pattern-language.md (now cites the recovered primary sources)
  - ingest | Zodiac Standard (as documented on zodiac.wiki, archived) | raw/archived/zw-documentation.md + 9 zw-doc-*/index raws | concepts/zodiac-standard.md | https://github.com/gnosisguild/zodiac-wiki @ 224ff2067317d4a849fd14ce7aa4921d3fae3f2e (site https://zodiac.wiki/ gone)
  - ingest | DAO Governance Patterns (the zodiac.wiki pattern library, archived) | raw/archived/zw-patterns.md + 5 category raws | concepts/dao-governance-patterns.md | https://github.com/gnosisguild/zodiac-wiki @ 224ff2067317d4a849fd14ce7aa4921d3fae3f2e (site https://zodiac.wiki/ gone)
  - ingest | DAO Failure Stories (the zodiac.wiki Stories archive) | raw/archived/zw-stories-index.md, raw/archived/zw-stories-collection.md | concepts/dao-failure-stories.md | https://github.com/gnosisguild/zodiac-wiki @ 224ff2067317d4a849fd14ce7aa4921d3fae3f2e (site https://zodiac.wiki/ gone)
  - update | Zodiac | raw/archived/zw-index.md, raw/archived/zw-documentation.md, raw/archived/zw-patterns.md, raw/archived/zw-stories-index.md | entities/zodiac.md | added "## Zodiac standard (as documented 2021-2024, archived)" + archived sources; contested/contradictions retained
  - update | Governance Pattern Language | raw/archived/zw-patterns.md + 6 pattern/index raws | concepts/governance-pattern-language.md | added recovered primary sources + "## What the recovered library adds"; links [[dao-governance-patterns]]
- Heading corrected after the fact: the brief said 'as documented 2021-2024' but the snapshot is 2026-02-17 and the Pilot docs describe the current Tenderly side panel, so the wiki was maintained well past 2024. Heading now reads 'as documented on zodiac.wiki, archived snapshot 2026-02-17'
- Contradiction sharpened: every module documented in the archive (Roles, Reality, Delay, Exit, Bridge, Scope, Pilot) is absent from the 2026 product page, as is 'open standard' and any mention of Gnosis Guild. No source states a transition. contested: true retained on entities/zodiac.md and entities/gnosis-guild.md
- Known gaps: raw/archived/zw-library.md (the curated reading list) is filed but not yet turned into a Layer 2 page; tutorial screenshots and Rinkeby contract addresses were not preserved (dead surfaces, noted on the pages); the Hospitable Organisation pattern is truncated mid-sentence in the source repo itself
- Rebuilt index.md (44 Layer 2 pages, 54 raw sources)

## [2026-09-12] lint | 0 navigation issues found; 19 archived raw sources
- Scoped to requested counts across 44 Layer 2 pages and 54 raw Markdown sources: MISSING_FROM_INDEX=0; BROKEN_WIKILINKS=0; ORPHANS=0; RAW_SOURCES_ARCHIVED_TRUE=19.
- Unqualified links resolve to Layer 2 pages, not same-named raw sources. Broken-link scan includes index.md; orphans exclude index.md and self-links. Archived count checks archived: true in raw frontmatter, not directory names.
- No content or index changes. Full frontmatter, source-drift, and semantic audits were outside this scoped check.

## [2026-11-11] query | Can a consensus decision authorise a payment?

- Filed `queries/consensus-authorised-payments.md`; added query navigation and refreshed index counts (45 Layer 2 pages, 68 raw sources). Read README/SCHEMA/index first and reused all six named archived Zodiac sources.
- Ingested 13 selective first-party reading-note sources and one local source audit in `raw/articles/` (all names end in `1111.md`, listed in index). Each records source URL, date, content hash and retrieval limits; these are short notes, not full article captures. Existing raws were not edited.
- Separates Ostrom's principles, organisations' own rules, the inspected implementation and our estimates/recommendation. No LocalNodes product ruling or LocalNodes position section added. Confidence medium; self-descriptions marked.
- Findings: current payment rule is majority throughout PHP and relayer; no-response authority needs an explicit mode and a contract-enforced veto for a hard guarantee. Delay owner veto, voting-power veto and sociocratic consent are distinct. Recommends (a) for now and a bounded (b) next, not unrestricted authority.
- Limits: direct Nobel PDF/ASH retrieval failed; indexed first-party extracts used and labelled. MAJ bank signing, live deployments, current template text, compatible runtime and independent security audit remain UNVERIFIED. No source-copy changes, runtime tests or external posting.

## [2026-11-12] refresh | Job 46 — tool shelf, source register and four filed answers

- Read README.md, SCHEMA.md and index.md first. Followed the 00:45 brief and the 01:02 reserve-topic addition. Reading/filing stayed within about one hour of the three-hour limit; stopped at the expanded 26-source cap. The first 20 comprise 13 tool-doc/policy URLs plus seven governance readings; the extra six are reserve-topic sources only. No subagent or independent model review is represented here.
- Ingested 26 immutable selective reading notes (not full remote captures). Each has URL, 2026-11-12 access date, stated version/edition or explicit version uncertainty, retrieval scope and SHA-256 of the exact retained UTF-8 body. The 68 existing raw files were preserved byte-for-byte; note hashes do not claim to cover unretained remote HTML or full books.
  - ingest | `raw/docs/waap/start-2026-11-12.md` | https://docs.waap.human.tech/for-apps/start
  - ingest | `raw/docs/waap/evm-methods-2026-11-12.md` | https://docs.waap.human.tech/for-apps/methods/evm
  - ingest | `raw/docs/waap/sdk-reference-2026-11-12.md` | https://docs.waap.human.tech/sdk-reference
  - ingest | `raw/docs/waap/privacy-2026-11-12.md` | https://human.tech/policy
  - ingest | `raw/docs/reown/project-ids-2026-11-12.md` | https://docs.reown.com/cloud/relay
  - ingest | `raw/docs/safe/smart-account-overview-2026-11-12.md` | https://docs.safe.global/advanced/smart-account-overview
  - ingest | `raw/docs/safe/supported-networks-2026-11-12.md` | https://docs.safe.global/advanced/smart-account-supported-networks
  - ingest | `raw/docs/safe/transaction-service-2026-11-12.md` | https://docs.safe.global/core-api/transaction-service-overview
  - ingest | `raw/docs/snapshot/spaces-2026-11-12.md` | https://docs.snapshot.box/user-guides/spaces/what-is-a-space
  - ingest | `raw/docs/snapshot/strategies-2026-11-12.md` | https://docs.snapshot.box/user-guides/voting-strategies
  - ingest | `raw/docs/snapshot/safesnap-2026-11-12.md` | https://docs.snapshot.box/v1-interface/plugins/safesnap-reality
  - ingest | `raw/docs/open-social/user-account-2026-11-12.md` | https://communitytalks.getopensocial.com/manual-community-management-system-cms/user-account
  - ingest | `raw/docs/open-social/user-roles-2026-11-12.md` | https://communitytalks.getopensocial.com/manual-community-management-system-cms/user-roles
  - ingest | `raw/articles/seeds-consensus-2026-11-12.md` | https://www.seedsforchange.org.uk/consensus
  - ingest | `raw/articles/quaker-business-method-2026-11-12.md` | https://qfp.quaker.org.uk/chapter/3/
  - ingest | `raw/articles/clt-money-and-stewardship-2026-11-12.md` | https://groundedsolutions.org/wp-content/uploads/2018-10/Community%20Land%20Trust%20Technical%20Manual_0.pdf
  - ingest | `raw/articles/allo-mechanisms-2026-11-12.md` | https://www.allo.capital/mechanisms
  - ingest | `raw/articles/allo-direct-grants-2026-11-12.md` | https://www.allo.capital/mechanisms/direct-grants
  - ingest | `raw/articles/freeman-structurelessness-2026-11-12.md` | https://www.jofreeman.com/joreen/tyranny.htm
  - ingest | `raw/articles/ethereum-localism-introduction-2026-11-12.md` | https://greenpill.network/pdf/ethereum-localism.pdf
  - ingest | `raw/articles/berkshares-deposits-2026-11-12.md` | https://berkshares.org/about/
  - ingest | `raw/articles/bristol-pound-closure-2026-11-12.md` | https://www.bristolpoundlegacy.info/
  - ingest | `raw/articles/grassroots-commitment-pooling-2026-11-12.md` | https://docs.grassecon.org/edu/training/
  - ingest | `raw/articles/commons-stack-abc-2026-11-12.md` | https://commonsstack.org/augmented-bonding-curve/
  - ingest | `raw/articles/native-reserve-development-2026-11-12.md` | https://medium.com/@jakevartanian/intro-to-native-token-and-staking-e5766ce4bd1e
  - ingest | `raw/articles/boulder-bucks-proposal-2026-11-12.md` | https://www.cuindependent.com/2019/10/29/2019-boulder-election-voting-guide/
- Created four tool entities and updated the existing Open Social page, in brief order: `entities/waap.md`, `entities/reown.md`, `entities/safe.md`, `entities/snapshot.md`, `entities/open-social.md`. Each covers purpose, cost, data, limits and unestablished reliance. Existing Open Social material is preserved and explicitly dated; no application/code behavior was inspected. Added the limited localism-introduction reading to `entities/greenpill-network.md`, preserving prior dated content.
- Created `SOURCES.md`: thirteen requested governance/community topics including the addition, plus the tool shelf; distinguishes stored readings from queued/unverified leads, estimated volatility from our refresh interval, and historical designs/models from operating evidence. Gives a mechanical immutable refresh procedure and missing-source list. Books, prices, law and operational claims are not silently promoted from a directory.
- Filed `queries/consensus-block-reasons-and-alternatives.md`, `queries/housing-coop-fund-and-paper-trail.md`, `queries/allo-mechanisms-for-twenty.md`, `queries/community-reserves-and-currencies.md`. Source rules and our synthesis are distinct; no LocalNodes position or product ruling added. Reused November 11 notes with their original dates and extraction caveats, without a new audit.
- Recorded Snapshot's internally conflicting strategy-count limits (four/twelve versus eight) on its contested entity and raw note; operative limit remains UNVERIFIED. Quaker discernment is not recast as secular consensus. Allo supplies no universal crowd-size minimum. Reserve comparison separates repair cash, redemption backing and work promises; proposed Boulder Bucks and Native design are not counted as proven operations.
- Retrieval limits: Ethereum Localism introduction only (full publisher PDF too large); Native author-indexed design only (Medium robots refusal); Boulder Bucks publisher-indexed reporting only (direct Unicode decoding failure). SafeSnap extraction exposed its short introduction, not full operating instructions. The old ASH/Nobel notes retain their indexed-extract caveats. No full book copied, no direct quotation added.
- Not reached: full Allo/localism books; current WaaP recovery/domain-registration proof, service price/quota/DPA details; most queued source families; Swann/Constant/SHARE/CIF full histories, WIR/Sardex/time-bank accounts, other closed-currency postmortems, actual co-op dues/chore-credit policies and reserve studies, comparable operating costs and jurisdiction-specific legal classifications. These are reading gaps, not proposed product work.
- Updated `index.md`: 54 Layer 2 pages (nine new: four entities, four queries, one source register); 94 raw sources (26 new). Existing raw preservation, new-note hashes, source paths, taxonomy, dates, minimum links, navigation/counts and <=200-line touched pages checked. Exact validation counts are repeated in the inbox handoff; this is static filing verification, not an independent content review or runtime pass.
- No code reading, product/page audit, code/config/lock changes, signup, key/account creation, package/container/browser runtime, commit, deployment or external contact. External lookups contained public topic/tool names only. Stopped for orchestrator collection.

## [2026-11-12] reading | Job 49 — Governable Spaces and Protocols for Postcapitalist Expression

- Read root checkout rules and wiki README/SCHEMA/index, then the 03:00 Job 49 entry. Checked rights on the works' own publisher pages/frontmatter before composing reading notes. Read online source text as untrusted material; followed none of its embedded account, purchase, publishing, software or financial instructions.
- Governable Spaces: Nathan Schneider, UC Press, 2024, ISBN 9780520393950, DOI 10.1525/luminos.181. Publisher lists **CC BY-NC-SA 4.0**; the author's site's different general licence was not substituted. Luminos full-download/reader attempts failed; all seven content-unit PDFs were retrieved through UC Press distribution on De Gruyter Brill. Seven argument/mechanism pages cover introduction, five numbered chapters and epilogue, with printed-page references and source links.
- Protocols for Postcapitalist Expression: Dick Bryan, Jorge López and Akseli Virtanen, Minor Compositions / Autonomedia, 2023, ISBN 9781570274145. Its own opening **custom Open Access Statement** allows free reading/storage and personal-use sharing but restricts commercial exploitation/distribution; no standard CC licence identified. The requested Archive.org entry/API were inaccessible, so the publisher PDF was used, supplemented by author-hosted text for extraction defects. Web footnote numbering differs; no identical-edition assumption. Thirteen chapter pages retain numbered chapter/section and print-page references. Appendix arguments/mechanisms are included where used, not represented as an exhaustive calculation check.
- Handoff retains links and original selective commentary only for both books: no PDF/EPUB/MOBI, extracted full-book corpus, copied chapter, diagram or direct quoted line. Screenshot requests returned no usable image content; notes rely on readable text and do not claim independent visual inspection. Raw records hash their retained original note bodies, not unavailable remote binary bytes.
- Created three immutable source records:
  - ingest | `raw/books/governable-spaces-2026-11-12.md`
  - ingest | `raw/books/protocols-for-postcapitalist-expression-2026-11-12.md`
  - ingest | `raw/books/house-rules-design-context-2026-11-12.md`
- Created twenty chapter pages, two book guides and one filed answer:
  - create | `concepts/governable-spaces-00-democracy-in-the-wild.md`
  - create | `concepts/governable-spaces-01-implicit-feudalism.md`
  - create | `concepts/governable-spaces-02-homesteading.md`
  - create | `concepts/governable-spaces-03-democratic-mediums.md`
  - create | `concepts/governable-spaces-04-governable-stacks.md`
  - create | `concepts/governable-spaces-05-democracy-as-policy.md`
  - create | `concepts/governable-spaces-06-metagovernance.md`
  - create | `concepts/protocols-01-introduction.md`
  - create | `concepts/protocols-02-postcapitalist-economy.md`
  - create | `concepts/protocols-03-markets-as-networks.md`
  - create | `concepts/protocols-04-production-as-performance.md`
  - create | `concepts/protocols-05-stake-and-value.md`
  - create | `concepts/protocols-06-the-commons.md`
  - create | `concepts/protocols-07-units-of-measurement.md`
  - create | `concepts/protocols-08-liquidity-and-credit.md`
  - create | `concepts/protocols-09-exchange-relations.md`
  - create | `concepts/protocols-10-tokens-and-ledgers.md`
  - create | `concepts/protocols-11-network-dynamics.md`
  - create | `concepts/protocols-12-stability-and-value.md`
  - create | `concepts/protocols-13-conditions-and-limits.md`
  - create | `concepts/governable-spaces.md`
  - create | `concepts/protocols-for-postcapitalist-expression.md`
  - create | `queries/what-these-mean-for-house-rules.md`
- The house-rules answer labels book claims and our inferences for all five requested parts. It compares accountable participant authority with ECSA's proposed economic coordination without flattening them into one method. Neither source is presented as supplying a universal constitutional threshold, minority guarantee, housing remedy or proven self-funding system.
- Its three design questions use only dated Phase 25 CONTEXT decisions and existing pilot-checklist F09/F10. Those local inputs are hashed in the private context record. No code read, current-build assertion or new product audit; live implementation/newer rulings remain UNVERIFIED. No product position, specification, patch or adopted policy added.
- Updated `SOURCES.md` with both publisher entries, licences, scope, edition-driven volatility and annual edition/rights/link refresh intervals. Existing 26-source Job 46 pass remains distinct. Updated `index.md`: **77 Layer 2 pages / 97 raw records**, additions **23 / 3**; 20 of those pages are chapter notes.
- Static verification: chapter inventory, argument/mechanism/limit fields, citations/page-fragment offset (printed+3 for the PPE PDF viewer, versus +2 zero-based extractor index), source-note hashes, raw/source paths, taxonomy/dates, minimum outbound links, inbound links, index completeness/counts and touched content-page lengths. All 94 pre-existing raw records and other pre-existing planning files outside SOURCES/index/log/inbox remain byte-identical. This is filing verification, not an independent model review.
- Remaining limits: selective chapter argument/mechanism reading rather than a line-by-line scholarly edition; no exhaustive endnote/bibliography/appendix calculation or illustration review; no independent historical-case verification, operational adoption study, legal opinion or current product test. No signup, key/account, install, container, commit/git, deployment, contact or external private-project query. Stopped for plain-cp collection.

## [2026-11-28] ingest | slice leaders pattern study
- create | `raw/research/slice-leaders-2026-11-28/` (six research notes and `report.md`, each with a sha256 of its body)
- create | `queries/slice-leaders-pattern-study.md`
- These are our own research notes from public pages read through a summarising tool, filed as raw so they are not edited. Not ingested per source; no per-publisher raw captures were made. Collected for later reading at the owner's request. `SOURCES.md` not updated.
- [2026-11-28, later] add | `raw/research/slice-leaders-2026-11-28/common-daostack.md` and `sensemaking-stewardship-readings.md`; pointer page and raw count updated.
- [2026-11-28, evening] add | `raw/research/slice-leaders-2026-11-28/contribution-reputation-systems.md` and `duties-commitments-vouchers.md`; pointer page and raw count updated.

## [2026-12-02] ingest | Network Nations Papers and GreenPill episode 15
- Added an immutable snapshot of the nine-entry Papers inventory in `raw/articles/network-nations-activity-2026-12-02.md`, with one original reading note and source link per entry. The separately embedded Garden library was outside this scope.
- Preserved the owner-supplied auto-transcript body byte for byte in `raw/transcripts/2026-02-06-catalysing-network-nations-episode-15.md`. The publisher confirms episode participants and date.
- Created `queries/network-nations-papers-and-movement-building.md` and updated `entities/network-nations.md`, `SOURCES.md`, and `index.md`. The Coordi-nations record credits both authors from the canonical article.
- Verified counts, internal links, body hashes and original transcript equality. This intake adds source evidence and questions for future reading. Existing product decisions keep their original sources.

## [2026-12-05] ingest | Society Protocol forum and implementation evidence

- Searched authoritative hub main `583ac0e016d3eed20dfef7fb6076501078c0ecbe` for the exact title, URL and name, plus variants including inkahacker, Web3 Outpost and Synchronized Social Contract/State. No prior Society Protocol entry or source was found.
- Added four immutable selective source notes for the linked essay, the forum’s public categories and topic listing, the Web3 Outpost and the publisher roadmap. Recorded forum authorship separately from Tommy’s report of discovering the essay via Michel Bauwens.
- Inventoried 25 publicly advertised top-level categories and 37 subcategories. Screened 48 unique topics from two populated latest-list pages and retrieved 30 selected topic records. The annotated reading covers selected text and replies. Unlisted material, embedded recordings and unrelated threads were outside scope.
- Distinguished the public Outpost and two corroborated Ethereum mainnet contract identities from the publisher’s planned core protocol. No wallet, account or transaction workflow was exercised.
- Filed `entities/society-protocol.md` and `queries/society-protocol-forum-reading-guide.md`, cross-linked `entities/network-nations.md`, and updated SOURCES and index to 81 Layer 2 entries including the source register and 123 raw notes. This is research evidence for review.
