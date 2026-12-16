---
source_url: (many; each claim carries its own link in the body)
title: Research notes, common-daostack
ingested: 2026-11-28
sha256: f1a1cc5c2b059c45b279c52f5c90c36b00f67a489d0f59bfa427212bf71b1bbf
fetch_note: Our own reading notes, written 2026-11-28 by a research agent; several pages were read through a summarising tool or JSON endpoints, and the notes list what did not load.
---
# Common (common.io), the DAOstack team's group-funding app, 2020-2023: design and architecture reference

Research date: 2026-11-28. This is a historical product. Public sources only. Read this first: the name "Common" is shared with an unrelated product (see "Name collision" below), and many web results about "Common" are about that other product. Items marked NOT FOUND are gaps, not guesses.

Pages that would not load: web.archive.org (blocked by the fetch tool), the DAOstack Notion pages (end-of-road update, Requirements; JavaScript-rendered, returned empty/not found), medium.com (HTTP 403 to the fetch tool; some Medium text reached me only through search-result highlights), peerj.com via the plain fetcher (HTTP 403; text reached me through a different fetch tool, but that output was cut at about 38,000 characters, so the paper's interview section and conclusions were not read), the cyber.harvard.edu summary page (abstract only).

## Name collision (important)

### Takeaway
"Common" at common.io (DAOstack, group wallet app) is a different product from "Common" at common.xyz (formerly Commonwealth, a DAO forum and governance dashboard by Dillon Chen). Search results mix the two. Everything below about product design refers to the DAOstack one unless stated.

### Cited Findings
- common.xyz / Commonwealth (CEO Dillon Chen) raised $20M in May 2022; it is a forum, governance and crowdfunding tool for token DAOs (dYdX, Axie, NEAR and others), with a planned $CMN token. Unrelated to DAOstack. — [Decrypt, 2022-05-24](https://decrypt.co/100437/common-raises-20m-to-build-dao-management-platform-launch-token)
- The common.xyz product is still active in 2025-2026 (blog posts dated 2025-08 and 2025-09 on private topics and MoonPay; Common Protocol "loops" announced 2024-11-20). — [blog.common.xyz](https://blog.common.xyz/), [Common Protocol post](https://blog.common.xyz/common-protocol/)

### Inferences
- Any claim such as "Common raised $20M" or "Common has a token" is about common.xyz, not DAOstack's Common. Do not merge them in the report.

### Gaps
- None for this section.

## Product design: core objects, joining, proposals and votes, money, screens

### Takeaway
DAOstack's Common was a mobile-first (iOS/Android) app where anyone could create a "common", members joined by making a contribution, and members proposed and voted on spending from a pooled wallet, with credit card and bank integration. Sources document the pitch and the earliest on-chain scheme parameters well; they say very little about thresholds, voting rule in the shipped app, legal wrapper, circles, or screens.

### Cited Findings
Pitch and objects
- Common's own landing page (undated snapshot; shows "Launch App" and "Join Waitlist" buttons): "an online platform that makes it easy to pool funds together, and decide collaboratively how to spend it." Three headline verbs: "Pool Funds" (to "the Common's wallet"), "Decide Together" ("Propose, discuss and vote on decisions and expenses"), "Decentralized Organization". Members "exchange ideas, prioritize initiatives, and fund projects through a democratic voting process." — [common.io](https://common.io/)
- Third-party use-case text: "Anyone can create a Common, invite new members, raise funds, and work with others towards common goals. Every member can submit proposals and request funds for a task or project promoting the common's agenda. Proposals go through a vote and are approved or rejected by the members of each Common." Examples given: "Raising awareness, funding a neighbourhood project, coordinating volunteering work." (Brio ID case study, undated; it also repeats DAOstack stack boilerplate about Arc and GEN, so treat it as marketing copy.) — [Brio ID](https://www.brioid.com/projects/common)
- Named objects visible so far: a "common" (the group), members, proposals, funding requests ("request funds for a task or project"), the wallet ("the Common's wallet"), discussion ("discuss"). NOT FOUND: any source describing "membership request" as an object, a feed, chat in the 2021 app, or projects inside a common in 2021-2022.

Origin and positioning
- Eric Arsenault (DAOstack), 2021-01-25: Genesis DAO was halted in March 2020 "to allow us to shift our focus on building a new app, Common." The app targeted "Social Collaboratives", grassroots-funded not-for-profit DAOs (credited largely to Moloch DAOs): "think 'decentralized Facebook groups on steroids'". "Common was recently approved by the App Store" and DAOstack planned to "incubate a number of local and global projects" in 2021. It also says requiring GEN for voting "has negatively impacted the experience of users and projects". — [DAOstack in 2021, Medium](https://medium.com/daostack/daostack-in-2021-2f0ba049e064) (via search highlights; page itself 403)
- Matan Field (CEO/architect), Foresight Institute talk summary, 2021-05-24: Alchemy is "not so friendly to use for the regular user"; Common is "much more targeted [at] the mainstream", aiming at "thousands and then millions" around any joint purpose. "Simple DAO Launch", "as easy as setting up a Facebook group." — [Foresight Institute](https://events.foresight.org/summary/daos-daostack-decentraland-sifchain-researchhub-vitadao/)

Joining
- Same talk summary: "Members can join by contributing an amount decided in the DAO setup process, either one time or recurring. Members can create proposals, vote on these, and make use of credit card and bank integration for managing community funds." — [Foresight Institute](https://events.foresight.org/summary/daos-daostack-decentraland-sifchain-researchhub-vitadao/)
- Earliest on-chain design (repo created 2020-03-30): the `common-factory` package deploys a "Common DAO" through Arc's DAOFactory with parameters `minFeeToJoin` (minimum contribution to join), `memberReputation` (reputation given to each joining member), `goal` (funding goal), `deadline` (deadline to reach the goal), `fundingToken`, `votingMachine` (Genesis Protocol, i.e. DAOstack's holographic-consensus voting machine), and schemes named `Join` and `FundingRequest`. So at the design stage: a common had a funding goal and deadline, joining required a minimum fee, each member got equal reputation (voting weight). — [daostack/common-factory](https://github.com/daostack/common-factory)
- NOT FOUND: whether the shipped app required approval of a membership request by existing members (the later "Join" proposal flow), or joined automatically on payment. The Foresight summary says join by contribution, with no approval step mentioned.

Voting rule
- DAOstack's general model: voting power is non-transferable "Reputation", allocated inside each DAO; holographic consensus lets a staked-on proposal pass with a relative majority instead of an absolute-majority quorum. — [Medium explainer 2019-08-19](https://medium.com/daostack/an-explanation-of-daostack-in-fairly-simple-terms-1956e26b374) (via Exa highlights); [PeerJ 2025](https://peerj.com/articles/cs-3320)
- NOT FOUND: the threshold, quorum, and voting period used in the shipped Common app; whether the app used one-member-one-vote (the common-factory defaults of equal `memberReputation` suggest it, but that is an inference). NOT FOUND: any source on "circles" or roles in a 2021-2022 version.

Later design: spaces, circles-like nesting (2023)
- Podcast "OTNS: Scaling Collective Action for Millions of People" with Matan Field (published 2023-10-01 per the listing; recorded at Zuzalu, which ran in spring 2023): the focus is "a common app" where a large organization "looks more like an organism" made of "organs" and "sub-organs", a "fractal structure". The unit is a "space" (he prefers it to "group"): a scope of action with its own chat, tasks, governance system, membership system, incoming and outgoing funds, and "daughters" (subspaces) and parents. "Every node on the graph is what you would call a DAO, basically, or a sub-DAO." He describes it as "real time Wikipedia times telegram channels ... times governance of each node." — [castro.fm transcript](https://castro.fm/episode/So0q3)
- Not found in any source I could open: the word "circles" for this product (the term in the brief is unverified by me), a shipped UI for spaces, or a role system.

Money movement and legal wrapper
- Credit card and bank integration for community funds (2021): [Foresight Institute](https://events.foresight.org/summary/daos-daostack-decentraland-sifchain-researchhub-vitadao/)
- The mobile app repo has test scripts `yarn useTestCard` and `yarn useRealCard` (card payment testing). Payment provider not named. — [daostack/common README via fetch summary](https://github.com/daostack/common)
- NOT FOUND: payout mechanics, the payment processor, fees, KYC, and any legal entity or wrapper for a common. Do not assume.

Screens
- No source I could open describes key screens. The README mentions a "Supporters Flow" document in common-web. — [daostack/common-web](https://github.com/daostack/common-web)

### Inferences
- The product's central loop was: create group, set a contribution to join (and optionally a goal and deadline), members pay (fiat) to join, then funding requests are proposed and voted on by members. That loop is documented only as a pitch and as factory parameters; the real rules are not documented publicly in what I found.
- The 2023 "space" nesting (every space with its own chat, membership, funds and governance) is the direction to study for groups, sub-groups and per-group features.

### Gaps
- Voting thresholds, time limits, roles and circles, membership approval, payout rules, legal wrapper, screenshots: not found. The DAOstack Notion documentation (including "Requirements") was unreachable; archive.org was blocked.

## Architecture and open-source repositories

### Takeaway
Common was a conventional Firebase application (React Native mobile app, React web app, Firestore plus TypeScript Cloud Functions), not an onchain app, in the shipped form. DAOstack described it as "not entirely on-chain" in 2021, with a layer-2 on-chain return planned and never evidenced. The code is on GitHub under daostack with 3 large repos still receiving commits into 2025-2026.

### Cited Findings
- 2021-05-24: "Common is not entirely on-chain: the limits of the Ethereum blockchain prevent the level of performance the team would like. DAOstack is working on a layer 2 solution suited specifically for DAOs to move DAO operations through Common back to a fully on-chain place." — [Foresight Institute](https://events.foresight.org/summary/daos-daostack-decentraland-sifchain-researchhub-vitadao/)
- `daostack/common-backend` ("The backend for the Common.io app"): Firebase project with Firestore and Cloud Functions in TypeScript; Firebase emulators for local dev and end-to-end tests; env files obtained from a team member; setup depends on Notion docs; no contributing guide; GitHub page showed 3,709 commits on `dev`; repo list page shows it last updated 2025-12-04. — [README via fetch](https://github.com/daostack/common-backend), [org listing](https://github.com/daostack)
- `daostack/common`: public React Native mobile app, README says "A DAOstack Product"; React Navigation, React Native Firebase, Jest; iOS and Android folders; 1,979 commits on `dev`; 57 open issues; setup needs Firebase config from a team member; repo list shows last update 2026-02-12. — [daostack/common](https://github.com/daostack/common)
- `daostack/common-web` ("The web UI for the Common project"): React (Create React App with craco), TypeScript, Storybook, Jest, Yarn, Docker; can run against local common-backend; 9,867 commits on `dev`; last updated 2024-12-31 per repo list. — [daostack/common-web](https://github.com/daostack/common-web)
- Other repos in the org list: `common-firebase-old` (updated 2026-02-10), `common-tasks-backoffice` (2024-09-11), `common-governance-office` ("Backoffice to edit common data", 2023-03-16). The org has 103 repositories; only 10 were shown, so more common-* repos may exist. — [github.com/daostack](https://github.com/daostack)
- Licence: not visible in any of the README pages I fetched (the fetch tool did not show a licence file or badge for common, common-backend or common-web). DAOstack's older `subgraph` repo is GPL-3.0. I did not confirm the licence of the Common repos; check the repo LICENSE files directly. — [github.com/daostack](https://github.com/daostack)
- Relationship to DAOstack onchain stack: the earliest version (March 2020) deployed a Common as an Arc DAO using the Genesis Protocol voting machine, funded in a token and with Reputation (`common-factory`). DAOstack's platform pieces were Arc (contracts), Arc.js, subgraph (The Graph), Alchemy (the original DAO web UI), GEN token for staking in holographic consensus. — [common-factory](https://github.com/daostack/common-factory); [Medium explainer 2019](https://medium.com/daostack/an-explanation-of-daostack-in-fairly-simple-terms-1956e26b374)
- Common Open Development (COD) program: DAOstack Limited licensed participants a non-exclusive limited licence "to use and further develop the Common product" as an open collaboration called "CommonX". — [DAOstack end-of-road update (Notion), via search summary; page itself did not load](https://daostack.notion.site/DAOstack-end-of-road-update-and-the-Common-Open-Development-program-announcement-b808c3bf9e3a4b47bd42b7a67da707b4)

### Inferences
- The shipped Common was a centralized web2 backend with a cap-table-free group model; the "DAO" element was largely vocabulary and an eventual on-chain plan. The README for common-backend names Firebase only; I saw no mention of a blockchain in the pages I fetched (the README summary did not mention contracts).
- The commit volume (about 15,000 across three repos) shows a large, long investment in a Firebase-based product rather than the contracts.
- A licence of "limited non-exclusive" in COD suggests the code may be source-available rather than OSI open source. Not confirmed.

### Gaps
- Licence of each Common repo; last commit dates inside repos (the list page gives "updated" dates only); payment provider; whether any contract deployment was ever mainnet for Common; the architecture of the "layer 2" plan.

## Timeline, funding, shutdown and stated reasons

### Takeaway
Dates are documented from 2016 to 2023: GEN ICO 2018, Common mobile app from early 2020 (App Store approval by Jan 2021), DAOstack legacy apps unsupported from early 2021, DAOstack web interface disabled Nov 2022, remaining DAOstack DAOs gone by April-May 2023, DAOstack's own statement that it ran out of ICO capital before Common reached market readiness. No independent post-mortem of Common itself was found.

### Cited Findings
- Late 2016: DAOstack GitHub organisation created; seed funding from two Israeli investors. Whitepaper October 2017. April 2018: ICO of GEN, 45,000 ETH (about USD 30M) in 66 seconds. — [PeerJ 2025](https://peerj.com/articles/cs-3320)
- April 2019: first DAOs; plateau of 22 deployed DAOs by April 2020; 92 DAO deployments in total (25 Ethereum, 67 xDai), mostly small and short-lived (half with three or fewer members); over 9,000 addresses, of which about 7,700 were two experimental DAOs (Kyber Network trial, BuffiDAO). Early 2020: launch on the xDai sidechain, over 30 DAOs created after ETHDenver 2020, most abandoned. — [PeerJ 2025](https://peerj.com/articles/cs-3320)
- Early 2020: Genesis Alpha (the DAO governing DAOstack) disbanded "due to a mismatch of aims between participants and the DAOstack team"; March 2020: Genesis DAO experiment halted to focus on building Common. — [PeerJ 2025](https://peerj.com/articles/cs-3320); [Medium, 2021-01-25](https://medium.com/daostack/daostack-in-2021-2f0ba049e064)
- 2020: market shifted to Compound-style governance and Snapshot plus Gnosis Safe "which focused on simplicity and usability"; DAOstack "re-evaluat[ed] our previously held assumptions" and moved to the Social Collaboratives use case via Common. — [Medium, 2021-01-25](https://medium.com/daostack/daostack-in-2021-2f0ba049e064)
- Early 2021: DAOstack developers ceased supporting its (legacy) applications. November 2022: the web interface was disabled. April 2023: dxDAO members voted to stop using DAOstack. May 2023: last DAO disbanded. — [PeerJ 2025](https://peerj.com/articles/cs-3320)
- DAOstack statement (as quoted in a search summary of the Notion page, date not shown): the company "exhausted the capital raised via the GEN token sale in 2018"; "towards the end of 2022 ... DAOstack Limited decided to shut down all of its other projects and focus on Common"; Common "is almost ready for production" but market readiness was not reached before the money ran out; the Common Open Development program invites contributors. — [Notion update](https://daostack.notion.site/DAOstack-end-of-road-update-and-the-Common-Open-Development-program-announcement-b808c3bf9e3a4b47bd42b7a67da707b4) (not directly readable; quotes come from the search tool's summary, so verify wording)
- Matan Field, podcast published 2023-10-01, describes continuing work on the common app ("nowadays we are focusing on a common app"). — [castro.fm](https://castro.fm/episode/So0q3)
- PeerJ study (published 2025-11-06) is the first academic post-mortem of DAOstack; it says "By 2023, DAOstack had ceased all activity." Its causes are about DAOstack the DAO platform: small short-lived DAOs, ineffective token incentives, voting cost and complexity, power concentration, volatile Ethereum fees, competing platforms (Snapshot hosting 68K+ DAOs, DAOhaus, Aragon). It does not (in the 38,000 characters I read) analyse the Common app. — [PeerJ](https://peerj.com/articles/cs-3320)
- The authors' interviews found "the voting system, though innovative, was affected by issues of cost and complexity" and "power imbalances due to token ownership and reputation". — [PeerJ abstract](https://peerj.com/articles/cs-3320)
- The 2023 DAOstack statement, repos still updated into 2025-2026 (see Architecture) and the COD licence suggest the project went dormant with a community continuation attempt. No source I found states whether the common.io app is still operating, and I could not load common.io beyond a static snapshot with "Join Waitlist".

### Inferences
- The stated reason is financial: capital from the 2018 ICO ran out in a down market (2022) before the app reached market readiness. The deeper causes visible in the sources: three product pivots (framework, then Alchemy DAO UI, then a consumer mobile app), a long build (March 2020 to 2023 and still "almost ready"), and a market that adopted simple tools (Snapshot, Safe) instead.
- Matan Field's 2023 talk shows the product kept being redesigned (spaces and fractal nesting) rather than shipped to users and iterated, which fits "almost ready for production" after about three years. This is an inference from two sources.

### Gaps
- Exact date of the DAOstack end-of-road update; funding raised for Common itself (only the 2018 ICO is documented); user counts for the Common app; whether the app was ever publicly launched beyond App Store approval and pilots (Arsenault said it planned to "incubate" projects; no list of Commons found); any founder interview explaining why Common failed; current status of common.io.

## What a team building a similar platform should learn

### Takeaway
Treat this as lessons drawn from the documented facts above, not as statements Common made. The biggest ones: ship a boring Firebase-style product fast, keep the money rails in fiat with clear fees, do not wait for chain tech, and do not let the build outlast the runway.

### Cited Findings
- DAOstack's own review: requiring the GEN token to vote hurt user experience (2021-01-25). — [Medium](https://medium.com/daostack/daostack-in-2021-2f0ba049e064)
- PeerJ: usability trade-offs for decentralization; fee volatility; on-chain voting flows "imposed cognitive overhead"; small short-lived DAOs are the norm; token-weighted voting concentrates power (Gini of 0.88 to 0.90 in dxDAO, necDAO and xDXdao, the longest-running DAOs, per the paper's Table 1). — [PeerJ](https://peerj.com/articles/cs-3320)
- Field (2023): a space needs a narrowly scoped topic to sustain a conversation; his example is that no one sees one conversation last a month in a busy Telegram group. — [castro.fm](https://castro.fm/episode/So0q3)

### Inferences (for a group, shared decisions, shared fund and knowledge library platform)
- Join by contribution: Common's "contribute an amount to join, one-time or recurring" is a workable on-ramp and pairs membership with money. Not documented: how refunds, exits or bad members were handled.
- One pooled wallet per group with proposals and funding requests is the minimal money loop; the documented design had goal and deadline parameters (a crowdfunding framing) as well. Keep funding requests as a distinct object from general proposals.
- Nested spaces (each with chat, tasks, membership, funds, governance) is the later design. It is a useful model for sub-groups and for a library attached to each group, but it is documented only as a podcast description, so it is unproven in production.
- Avoid: building on a custom voting protocol (holographic consensus) and a utility token for ordinary groups; building a framework before a product; a multi-year build without a public pilot; relying on a single funded runway.
- Registered gaps stay gaps: do not cite Common for threshold values, roles, payout rules or legal structure.

### Gaps
- No independent evidence of what members of any real Common thought of the app (no user interviews found).

## Common Sense (January 2022 talk): slides pages 9 to 29

### Takeaway
Common Sense proposed a shared, interoperable layer of "WebHolds": semantic annotations (tags, comments, likes, links, visibility) that people attach to web pages or text spans, stored in a decentralized backend and used for bookmarking, trail mapping, rabbit-hole discovery and a personalised, community-run search and recommendation layer. It is a vision deck, not a specification. It has one concrete data object and some interface ideas worth borrowing; it contains no mechanism for weighting, trust, moderation or sense-making beyond tags and likes. Source: local file /Users/proofoftom/Downloads/Common sense slides jan 2022.pdf (pages 9-29 read; speaker not named on those pages; deck is branded with the Common logo; the January 2022 date comes from the filename and from a tweet dated 2022-01-08 shown on page 26).

### Cited Findings (all from the PDF; page numbers are PDF pages)
- p.9: framing: "No one expects to be able to traverse mountains (of information)... without a good map". Question: "Can we blaze trails through the web?" (El Capitan climbing map as the picture.)
- p.10 idea: "Overlay web content with 'handholds' - allowing surfers to place semantic tags, and navigate by aid of semantic tags left by others."
- p.11: admits resemblance to hypothes.is, memex.garden, genius.com, are.na.
- p.12-13: "Protocols, not platforms!": the attention problem is beyond any single platform, so build a protocol that enables interoperability and open markets; diagram of a central "Common Sense Protocol" surrounded by data storage, search systems, recommendation systems, front-ends, security, moderation, integrations. Big platforms versus many independent solo platforms (hypothes.is, Pinboard, memex) in a "Don't Panic / Organize!" fish cartoon.
- p.14: quotes Mike Masnick, "Protocols, Not Platforms": decisions move "to the ends of the network"; third parties (competing platforms, public-interest organisations, local communities) could create their own interfaces and rules.
- p.15 "Core interoperable object: WebHold": placed on a web page or span of text; affordances: tags, links to other WebHolds, text comment, like, set visibility (private, group, public). Drawn as a cylinder attached to a page with tags "funny" and "web3" and a vote count of 22.
- p.16 "Backend: distributed storage for open access": permissions, privacy control, decentralized; "Shared attention".
- p.17 "Potential use (1): users marking interesting content (write)": bookmarks and annotations (shows memex) and web-trail mapping (shows Veeo, a branching map of visited pages).
- p.18-20 "Potential use (2): rabbit-hole discovery (read)": via social bookmarks, a browser overlay on a Wikipedia page shows "This page is referenced in: 33 other playlists (top results): Dan's web orientation primer (541 hearts); Michael Tomasello key concepts (443 hearts); click to view all". Via social media, an ampie.app sidebar showing amplifications, tweets, HN threads, comments, backlinks and pages on the domain for the page being read.
- p.21-23 "Potential use (3): fixing search and recommendation": feeds and search algorithms are "proprietary, misaligned with incentives for informed and healthy societies" (doom-scrolling meme). Another Masnick quote on competing interfaces for Twitter. Claims it "Facilitates Personalized PageRank, an idea whose time has come", with a collage of tweets asking for human-curated, community-indexed search (including a tweet saying "manual human curation is underrated" and mention of Startupy).
- p.24 "Business Model": users now pay for each tool separately (personal knowledge management, social bookmarking); "Can we do it as a co-op?" Consolidate subscriber costs, align stakeholder incentives with global good; entry by subscription; subscribers own a share of the co-op; "powerful matching, knowledge tools users already intent to pay for".
- p.25: demand evidence: tweets by users saying they would pay for a multi-pane research browser with trails, and a tweet about the asymmetry of not knowing what conversation topics would interest a new acquaintance.
- p.26-29 "Key questions": "How not to become a platform" (quoting Glen Weyl, 2022-01-08: "Key question is how do you avoid becoming a platform?"); "Is full web3 tech stack ready?" (shows Ceramic Network, a decentralized data-stream platform); "How to coalesce?" (Sense Makers Coalition); and "Let's DAO it!" (same cartoon, the independent efforts joining into a "Sense Makers Coalition").

### Inferences
- Mechanism: a shared annotation graph over URLs and text spans, with four affordances (tag, link, comment/like) plus visibility levels. Interface: a browser overlay or extension for writing and for reading what others left, plus a sidebar. Architecture: only "distributed storage" with permissions, and Ceramic as a possible stack; there is no schema, identity model, ranking algorithm, moderation process, or governance spec.
- Borrowable ideas for a knowledge library: (1) WebHold-style objects (a tag, comment, like and link on a span) with per-object visibility private, group or public, which matches a group-first library; (2) "this page is referenced in N playlists" as a discovery cue showing which curated collections cite an item; (3) the read-side sidebar of backlinks and conversations; (4) co-op ownership by subscribers as a business model (unproven).
- Not borrowable: no actual sense-making design (no way to resolve disagreement, summarise, or rank trust); it relies on likes and tags, which are what existing social-bookmarking tools already do. "Personalized PageRank" is named but not specified.
- Relationship to the Common app: the deck uses the Common brand but its subject is a different, web-annotation protocol. Whether it was a DAOstack-sponsored exploration is not stated on pages 9-29.

### Gaps
- Pages 1-8 (speaker, context) were not read, as instructed. No transcript or recording of the talk was found. No evidence that Common Sense was built.
