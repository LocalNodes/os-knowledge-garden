---
source_url: (many; each claim carries its own link in the body)
title: Research notes, contribution-reputation-systems
ingested: 2026-11-28
sha256: ff5d0746f012c1747ffa580948d7753077a16448e3ca4cdb520abf980322332e
fetch_note: Our own reading notes, written 2026-11-28 by a research agent; pages were read through a summarising tool, so figures are second-hand, and the notes list what did not load.
---
# Contribution-recognition and reputation systems as design references (researched 2026-11-28)

Scope note. Pages were read through a fetch tool that returns a small model's summary of the page, not the raw text, so figures below are second-hand and worth re-checking against the primary page before they go in a spec. Search is US-only and public. Budget was about 22 tool calls, so several primary sources were never opened; those are listed under Gaps. Direct quotes are avoided.

## 1. SourceCred: contribution graph, Cred, Grain, and why it stopped

### Takeaway
SourceCred scored contributions by building a graph of activity from platforms (GitHub, Discourse, Discord) and ranking nodes with weights an admin tuned; rewards were paid pro rata to the resulting score. Gitcoin's own mechanism page (dated 2026-02-25) says it is no longer actively maintained. I found no maintainer post-mortem, so the reasons for the wind-down are not documented in what I could reach.

### Cited Findings
- Mechanism: plugins connect to platforms and map people, projects and interactions into a "contribution graph". Cred is computed from tracked activity with customisable weights per contribution type. Treasury funds are paid weekly or in rounds in proportion to each contributor's Cred. — [Gitcoin mechanism page: SourceCred](https://gitcoin.co/mechanisms/sourcecred) (page dated 2026-02-25)
- Repo topic tags are graph, pagerank, credit-attribution, cryptoeconomics, suggesting a PageRank-style computation; the repo page itself did not explain the method, mention Grain, or show a licence file in the listing I got. 501 stars, 116 forks, 276 open issues, 37 open PRs, 2,332 commits, not marked archived at fetch time (2026-11-28). — [GitHub: sourcecred/sourcecred](https://github.com/sourcecred/sourcecred)
- Grain is the reward token SourceCred allocated by Cred share; the only evidence I saw was a commit referring to a non-negative Grain type used by grain allocation (indirect). — [ecosyste.ms commit listing](https://opencollective.ecosyste.ms/collectives/sourcecred/commits?page=16)
- Stated limits: struggles with qualitative or creative work with no clear metric; weak in small or inactive communities; poorly suited to rapidly shifting priorities. — [Gitcoin mechanism page: SourceCred](https://gitcoin.co/mechanisms/sourcecred)
- Status: described as no longer actively maintained, but credited with pioneering the category and influencing Coordinape and Karma. — [Gitcoin mechanism page: SourceCred](https://gitcoin.co/mechanisms/sourcecred)
- A separate listing shows the main repo last pushed February 2023 (ecosyste.ms sync in 2025), consistent with slowed development. — [ecosyste.ms project listing](https://opencollective.ecosyste.ms/api/v1/projects/17839)
- A 2021-era community use (cadCAD working group) reinitialised an instance on a newer SourceCred version, showing it was run per community by admins. — [cadCAD Working-Groups issue #15](https://github.com/cadCAD-org/Working-Groups/issues/15)

### Inferences
- (My inference) Activity-inferred scoring ties the score to whatever the plugins can see, so it favours visible, countable, chat-and-code-shaped work and under-counts offline or quiet duties. That matches the "qualitative work" limit above but is not stated as a cause of shutdown.
- (My inference) A tuned-weights model needs an admin who keeps adjusting weights, which is an ongoing operating cost; plausible contributor to abandonment, unconfirmed.

### Gaps
- No official wind-down announcement, post-mortem or user-criticism thread was found (search returned nothing on point). docs.sourcecred.io did not resolve (DNS failure). Licence not confirmed (commonly believed MIT or Apache; do not rely on that without checking the LICENSE file). Grain mechanics (budgeting, "immediate" vs "balanced" policies) not verified.

## 2. Coordinape: circles, epochs, GIVE, later products

### Takeaway
Coordinape is peer allocation: each member gets a fixed budget of GIVE per epoch and hands it to teammates; shares of the pool follow shares of GIVE received. Its own docs contain no anti-collusion mechanism beyond vouching and admin removal, and criticism of popularity-contest and collusion effects is consistent but anecdotal.

### Cited Findings
- Circle = group that distributes funds by gifting; 1 to 200+ members, at least three recommended; anyone can create one (permissionless circles). Epochs are time windows, envisioned as monthly, with admin-set start and end dates. — [Coordinape docs, full text part 1](https://docs.coordinape.com/llms-full.txt) (only first 100,000 of about 253,000 characters read)
- Each member gets a fixed GIVE amount (docs say default 100; admin can change). Members send whole-number GIVE and can edit until the epoch closes; notes can accompany allocations. At epoch end allocated GIVE becomes locked GET and unallocated GIVE is burned. — same source
- Payout share = member's GET divided by total GET times the budget (docs example: 75 of 1,500 GET on a 50,000 USDC budget gives 2,500 USDC). Before on-chain launch, admins export a CSV and pay via Disperse or a Safe multisend; on-chain escrow in "Ape Vaults" was planned. — same source
- Opt-in or opt-out per epoch (opt-out can send, not receive; intended for people funded elsewhere). Admins can force an opt-out, which removes GIVE already given to that person. — same source
- Vouching: admins can require N vouches within a nomination window before a candidate joins. — same source
- Anti-gaming guidance is informal (allocate on first-hand observed value, not hype); no explicit anti-collusion mechanism in the docs. — same source
- Later product: "Social Oracle GIVE", where GIVE actions from CoLinks, Farcaster and GIVE.party are written to Base as EAS attestations (no launch date given; example references ETH Denver 2024). — same source
- Criticism: well-known members collect more GIVE; popularity contest; hard to reward quantitative work such as commits; coordination overhead since every member must allocate each epoch; reviewers pressured to reward effort over value. — [web search summary, citing DAO forums, a HackMD review and a vendor comparison](https://hackmd.io/@SasquatchTru/H1sPay282) and [chainscorelabs comparison](https://www.chainscorelabs.com/comparisons/dao-governance-on-chain-vs-off-chain/governance-data-and-analytics/coordinape-vs-praise-contributor-reward-distribution) (vendor page, treat as opinion)
- Documented manipulation: a BanklessDAO weekly post describes a whale who used several handles to allocate extra GIVE to himself and other wallets, and admitted it. Several DAOs gate who may allocate to prevent sybil and collusion (PoolTogether proposal). — [BanklessDAO weekly](https://banklessdao.substack.com/p/this-is-not-a-game-banklessdao-weekly); [PoolTogether Coordinape outline](https://gov.pooltogether.com/t/coordinape-program-outline/1347)
- Allo/Gitcoin catalogue lists Coordinape under "gift circles" and notes susceptibility to favouritism. — [Allo experts: gift circles](https://allo-experts-frontend.vercel.app/mechanisms/gift-circles)

### Inferences
- (My inference) Because GIVE is zero-sum per giver, it forces relative ranking, which limits inflation but amplifies visibility bias; small circles of people who know each other limit this.
- (My inference) A recipient can be paid without doing recurring duties if peers like them; peer allocation measures regard, not duty completion.

### Gaps
- Part 2 of the docs (Cosoul, Hive, Pro, current status and dates of later products) was not read. No systematic empirical study of collusion or popularity bias was found; evidence is anecdotal. Licence not checked.

## 3. Praise (Commons Stack / Giveth / TEC / General Magic)

### Takeaway
Praise is a three-step peer recognition pipeline: members publicly praise each other in chat, a rotating random panel of quantifiers scores each praise independently, and scores (not the praise count) drive rewards. Separating who praises from who scores is its main gaming defence.

### Cited Findings
- Steps named Praise, Quantify, Analyze, Reward; praise statements are peer messages (example command: praise @name for creating a tutorial); open source, developed by General Magic; users listed include Giveth, GnosisDAO, DAppNode. — [Praise docs](https://docs.givepraise.xyz/)
- Quantifiers are trusted members assigned praise at random, score independently without seeing others' scores, at least 3 scores per praise, averaged (docs example 55, 60, 65 gives 60). Scores feed reputation and tokenised rewards. — [Praise docs: quantify](https://docs.givepraise.xyz/how-praise-works/quantify)
- Giveth's design: a Fibonacci-style logarithmic point scale, quantifiers drawn each cycle (bi-weekly proposed); Giveth round 22 report says 3 quantifiers per praise and duplicate praise weighted at 0.1 of the original. — [Upgrading Praise for Giveth](https://forum.giveth.io/t/upgrading-praise-for-giveth/696); [Giveth round 22 report](https://rawcdn.githack.com/Giveth/giveth-rewards/47d0cbecb497e2f9c497162eb455b4409e4c2639/distribution_rounds/round-22/distribution_results/reports/round-22--general-round-analysis-report.html) (summary via search; not opened)
- Token Engineering Commons converts quantified praise to Impact Hours, aggregated and quantified every two weeks. — [TEC handbook: Praise](https://token-engineering-commons.gitbook.io/tec-handbook/budgeting-and-reward-system/praise)
- Origin attribution differs by source (Commons Stack with General Magic vs. TEC and Giveth communities). — [General Magic post](https://paragraph.xyz/@generalmagic/praise-the-best-way-to-show-gratitude-and-reward-contributors); [Gitcoin mechanism page: praise](https://gitcoin.co/mechanisms/praise)

### Inferences
- (My inference) The quantifier role is real labour per cycle (reading and scoring every praise), so effort scales with praise volume; duplicate down-weighting suggests praise spam was a real problem.
- (My inference) Recording is lightweight for members (one chat message) but the scoring burden falls on a small panel.

### Gaps
- Payout formula (how scores convert to token share), the exact scale range, current status of the product and licence were not found. A Giveth "upgrade" proposal date was not captured.

## 4. Colony reputation

### Takeaway
Colony reputation is earned only by being paid in the colony's native token (stablecoin pay earns none), is per team, halves every 600,000 blocks (about 3.5 months), is not transferable, and weights motions both as a staking cap and as vote weight. It is computed off-chain by staked miners.

### Cited Findings
- Earning: mostly from native-token payments; manual awards possible in special cases. A payment earns reputation in the paid team and all parent teams up to Root, but not child or sibling teams. Only one layer of teams currently allowed; nested teams "forthcoming". — [Colony docs: reputation](https://docs.colony.io/learn/governance/reputation) (fetched 2026-11-28)
- Decay: every 600,000 blocks reputation in every team halves; about 3.5 month half-life, applied per block; purpose is to reward consistent contribution. — same source; whitepaper TL;DR gives the same figure per domain or skill ([Colony TL;DR](https://docs.colony.io/colonynetwork/tldr/reputation))
- A GitHub PR suggests a per-colony decay rate change; not confirmed from current docs. — [colonyNetwork PR 1140](https://www.github.com/JoinColony/colonyNetwork/pull/1140) (search snippet only)
- Non-transferable; gained through native-token work, dispute resolution and governance participation; can be lost. — [Colony docs: reputation](https://docs.colony.io/learn/governance/reputation)
- Mining: reputation is off-chain, derived from on-chain data and verified by Reputation Miners who stake the native token; honest miners earn reputation in the Meta Colony with a mining skill, false submitters lose stake; users submit a proof that their score matches global state. Implementation moved from a Merkle tree to a Merkle-Patricia tree. — [Colony docs: reputation](https://docs.colony.io/learn/governance/reputation); [Colony whitepaper update post](https://blog.colony.io/whitepaper-update/); [search summary of mining TL;DR](https://docs.colony.io/colonynetwork/tldr/reputation-mining)
- Motions (lazy consensus): stake is capped by your reputation in the motion's team; each side needs a minimum stake to activate; if only Yay activates it passes, only Nay it fails, neither returns stakes, both triggers a vote. Vote weight is proportional to team reputation, votes secret then revealed. Voter reward is a percentage of total stakes (example 25%); losing-side stakers are penalised, scaled to how lopsided the result was. Creating motions, disputing and voting need both native tokens and reputation. — [Colony docs: motions](https://docs.colony.io/learn/governance/motions); [Colony docs: reputation](https://docs.colony.io/learn/governance/reputation)
- Colony's decision-method summary: lazy voting proceeds unless opposed; its security assumption is that a majority of reputation is not compromised. — [colony.io](https://colony.io/whitepaper.pdf) (that URL returned only a summary page; see Gaps)

### Inferences
- (My inference) Tying reputation to being paid makes it a record of completed, accepted work in an area, and decay keeps it recent; but it requires a token payment rail, so a platform without a native token needs another trigger, such as marking an assigned duty accepted.
- (My inference) Reputation-weighted staking caps (not just votes) stop a newcomer from forcing votes cheaply, a useful pattern if a group wants weighting.

### Gaps
- The whitepaper PDF itself did not load usefully (summary only); the reputation update log mechanics, challenge game, and the official nesting rules for domains beyond one layer were not read. No numeric minimum reputation for creating motions found. The two docs pages differ slightly on whether the voter-reward base is the winning side or all voters.

## 5. Gitcoin forum: Trust graphs and transitionary stewards

### Takeaway
A proposal by Kevin Owocki (posted 2026-07-17) to run a trust graph on TrustGraph (with Jake Hartnell) that programmatically holds delegated voting power, seeded from existing Gitcoin data and cohort attestations, with decaying signals. It is pre-vote, has no results, and replies press on sybil and cartel guardrails and on undisclosed decay rules.

### Cited Findings
- Date, authorship and timeline: post dated 2026-07-17; 12-month stewards term; "% extitutional" checkpoints at 0% (July 2026), 25% (December 2026, graph holds real delegated power, roughly 2M GTC personal plus a DAO multisig of roughly 12.5M GTC) and 75% (July 2027, membership earned through existing members' trust, graph can outvote the author's vote). — [Gitcoin governance post 25347 JSON](https://gov.gitcoin.co/t/25347.json) (fetched 2026-11-28 via summariser)
- Mechanism: built with Jake Hartnell on TrustGraph; syncs nightly into a map of addresses and weights that delegation matches; seeded from grants, governance and contribution data plus attestations from cohort calls; signals decay so inactive members lose weight. Governor upgrade from Bravo to the OpenZeppelin Governor is planned to support this. — same source
- Author-listed failure modes: persistent walled garden, graph gaming by sybils and cliques, rubber-stamping. — same source
- Reply 1 (MconnectDAO, 2026-07-19): asks for a data-driven metric, a fallback if the graph holds little power, concrete anti-sybil, anti-clique guardrails, when decay rules (half-life, thresholds, negative signals) will be published, and eligibility criteria. — same source
- Author's reply (2026-07-19): sybils are not a threat because there is no bonus for new identities; cliques and cartels deprioritised until there is a product people want; decay rules deferred to Hartnell; fallback is that token holders keep voting on Snapshot and Tally; cohort notes published under Chatham House rules. — same source
- Reply 3 (cecilerx1, 2026-08-07): a simulation of invitation-based redistribution among 500 real participants found each fake empty wallet captured about 1.7 times an average account, regardless of the number of fakes; allocating to a vetted recipient list removed the attack. Also: sybil and cartel resistance are different problems; invitation growth stalls below R = 1 (invitations per member times acceptance rate). — same source (unverified by me; self-reported simulation by a trust-level-1 user)

### Inferences
- (My inference) The author's "no bonus for new identities" argument holds only where weight cannot be created by receiving allocations; it fails for any peer-allocation graph where empty accounts can receive (see the simulation reply).
- (My inference) For a small community platform, the useful takeaways are nightly derived weights, decay, and a human-selected recipient list rather than open allocation. Cartel risk is real for real people and not addressed by the sybil argument.

### Gaps
- Page itself (as opposed to JSON) was not opened; only the summariser's reading of the JSON. Replies after 2026-08-07, any vote result, and the actual TrustGraph decay parameters were not found. Whether the proposal passed is unknown to me.

## 6. Portable records, retro funding and research context

### Takeaway
Attestation layers (EAS, Hypercerts, Karma GAP) give signed, portable records of who said what about whom; Optimism's retro funding shows that impact measurement drifts toward popularity unless data and experts are combined; research favours keeping reputation context-specific and sharing only aggregates across communities.

### Cited Findings
- Hypercerts Foundation December 2025 update: doubling down on ATProto and strengthening links to onchain attestation layers such as EAS; org describes off-chain records on ATProto with onchain ownership and transfer optional. Earlier design used ERC-1155 on Ethereum. — [Hypercerts Foundation update, Dec 2025](https://hypercerts.leaflet.pub/3mb6z2bku2c2z); [hypercerts-org on GitHub](https://github.com/hypercerts-org); [Chainscore glossary](https://www.chainscorelabs.com/glossary/desci-decentralized-science/governance-for-science-daos/hypercerts) (vendor)
- Karma GAP stores project information, milestones and progress updates as EAS attestations and offers an SDK; reportedly integrated with Giveth in early 2025. — [Gitcoin app listing: Karma GAP](https://gitcoin.co/apps/karma-gap) (secondary)
- Coordinape writes some GIVE actions as EAS attestations on Base. — [Coordinape docs](https://docs.coordinape.com/llms-full.txt)
- Optimism: Round 4 moved badgeholders from voting on projects to selecting and weighting impact metrics; 71% of surveyed badgeholders agreed this was more accurate, but confidence in the metrics was 5 of 7. An OSO-authored review of rounds 2 to 5 concludes mega-rounds slide toward popularity contests, annual feedback loops are slow, and the best mix is metrics with experts in the loop. Round 3 had 146 badgeholders assessing 644 nominated projects (501 funded). — [Optimism: lessons from two years of RetroPGF](https://gov.optimism.io/t/lessons-learned-from-two-years-of-retroactive-public-goods-funding/9239); [Retro Funding 4 learnings](https://gov.optimism.io/t/retro-funding-4-learnings-and-reflections/9271); [Gitcoin: impact measurement evolution RetroPGF 3-6](https://explore.gitcoin.co/research/retropgf-impact-measurement-evolution) (figures via search summary; pages not opened)
- Decay research: MeritRank paper tested three decay types on 150+ weeks of MakerDAO interaction data; transitivity and connectivity decay improved sybil tolerance, simple epoch decay did not. — [MeritRank, arXiv 2207.09950](https://arxiv.org/pdf/2207.09950v2) (via search summary)
- Portability: a Harvard-linked thought paper argues reputation need not be fully portable and a global score can be more prejudicial than probative in fine-grained contexts, and that reputation implicates privacy. A 2025 arXiv paper cites boyd on context collapse and suggests sharing only aggregates across communities. — [Harvard thought paper](https://cyber.harvard.edu/ipcnyu/Erin_Thought_Paper_2); [arXiv 2502.10834](https://arxiv.org/pdf/2502.10834) (via search summary)

### Inferences
- (My inference) A federation-friendly record should be small signed statements (who, area, what duty, when, accepted by whom) that a receiving community may ignore or discount, not a score that travels.
- (My inference) Hypercerts and EAS are designed for onchain or ATProto publication; for an optional-web3 platform, they are an export format, not a dependency.

### Gaps
- No primary page for EAS itself was read. Karma GAP and Hypercerts current status is from secondary or vendor pages. The three Optimism pages and the MeritRank paper were not opened directly. No 2025 to 2026 Optimism round lessons were found. No empirical study of cross-community reputation transfer in volunteer or civic communities was found; the portability sources are essays and abstracts.

## 7. Design options for a duty-based record

### Takeaway
For a platform where members mark recurring duties done, option (d), reputation from explicitly assigned and completed work with per-area decay, best fits gaming resistance, explainability and privacy, with a light peer or praise layer only for work no duty captures. Everything in this section about the comparison is my own judgement except where a source is cited.

### Cited Findings
Evidence used (all cited above): SourceCred limits (qualitative work, small communities), Coordinape's popularity and collusion reports and its sybil gating, Praise's separation of praiser and scorer plus duplicate down-weighting, Colony's payment-triggered, per-team, decaying, non-transferable reputation, the Gitcoin trust-graph sybil simulation, Optimism's popularity-contest finding, MeritRank's decay results, and the portability and context-collapse papers.

Comparison (ratings are mine; evidence in brackets):

| Criterion | (a) Activity-inferred | (b) Peer allocation | (c) Praise with quantifiers | (d) Assigned and completed work, per-area decay |
|---|---|---|---|---|
| Gaming resistance | Medium to low: whatever is counted gets farmed; admin must tune weights [SourceCred limits] | Low to medium: popularity, collusion, extra handles seen in practice [Coordinape reports, BanklessDAO] | Medium: random independent scorers and duplicate down-weighting help; praise spam still possible [Praise docs, Giveth] | Medium to high: needs an assignment and an acceptor; collusion possible between assigner and doer but bounded by who may assign (inference); Colony ties it to accepted payment [Colony docs] |
| Effort for members | Lowest: passive (but needs integrations) | Medium: everyone allocates every epoch [Coordinape overhead] | Medium for praisers; high for the quantifier panel [Praise docs] | Low: marking a duty done is already the task; acceptor adds one tap (inference) |
| Explainability | Poor: graph score hard to justify to a member [inference] | Good in form (who gave what) but not why | Good: each praise has a text and a score | Best: list of duties, dates, who accepted, with a known half-life [Colony decay docs] |
| Privacy | Poor: needs wide surveillance of activity [inference] | Medium: visible gifts reveal social ties | Medium: praise text is public by design | Good: only duty events; can be scoped to a group (inference) |
| Portability | Poor: score depends on local plugins | Poor: relative to circle size | Medium: praise records could be attested [Coordinape EAS use] | Medium to good as signed statements; poor as a bare number [Harvard paper, arXiv 2502.10834] |
| Fit for weighting decisions | Possible but opaque | Possible; amplifies popularity | Possible | Directly usable: per-area weight, as Colony weights motions by team reputation [Colony motions docs] |

### Inferences
- (My inference) Keep one append-only event record: duty, area, assignee, acceptor, date, optional note. Derive per-area weight at read time as a sum of events with a half-life, so decay rules can change without migration. Colony's roughly 3.5 month half-life is one precedent, not a recommendation for civic groups; the right figure is a group setting.
- (My inference) Make weighting opt-in per group, cap any single member's weight, and let weight count only inside the area where it was earned (Colony's parent-team rule gives one precedent: earning flows up to parent areas, not sideways).
- (My inference) For federation, export signed per-event statements and let the receiving site apply its own weights; share aggregates or nothing by default, and require the member's consent, citing the context-collapse concern. EAS or ATProto records are a possible wire format, not a requirement.
- (My inference) Sybil exposure is low in (d) if only existing members can be assignees and assigning rights are limited; the Gitcoin simulation shows the danger arises when accounts can receive weight from peers without a vetted list.
- (My inference) A peer thank-you (b or c) can sit beside the record as non-weighting recognition, which avoids letting popularity decide votes.

### Gaps
- None of the systems studied is a recurring-duty system, so (d) is an extrapolation from Colony (payment as the trigger) rather than a documented design. No evidence on assigner-doer collusion rates. No evidence on which half-life suits volunteer groups.
