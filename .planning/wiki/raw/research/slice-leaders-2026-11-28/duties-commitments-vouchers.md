---
source_url: (many; each claim carries its own link in the body)
title: Research notes, duties-commitments-vouchers
ingested: 2026-11-28
sha256: bf259c39652ef464e397693339afc84186315ec22e1cd8ddf4410b75fff3ea13
fetch_note: Our own reading notes, written 2026-11-28 by a research agent; pages were read through a summarising tool, so figures are second-hand, and the notes list what did not load.
---
# Duties, commitment deposits and vouchers: design references

Research date: 2026-11-28. Method: web search plus page fetches. Several primary pages did not load (listed under Gaps). Vendor and project self-reports are marked as such; no independent audit of Kickback or Grassroots Economics outcomes was found.

## 1. Chore and duty systems for shared living and co-ops

### Takeaway
Zaratan's Chore Wheel (used at Sage House, Los Angeles) is the most documented modern design: chores accrue points the longer they sit unclaimed, residents claim them, peers verify by vote, and a separate "hearts" ledger handles norm breaches. BSC workshift and Twin Oaks show the older pattern: fixed hour quotas with fines or credits. The recurring failure modes are policing, resentment of fixed lists, and free-riding. Verification is mostly social.

### Cited Findings

Chore Wheel / Sage House (primary: the authors' paper, arXiv 2504.17113, April 2025)
- Setting: Sage House, a nine-bedroom non-hierarchical coliving house in Highland Park, Los Angeles, running since September 2022; sixteen residents over time, average stay 11 months, 98% occupancy; the paper uses roughly 18-20 months of data. — [arXiv HTML](https://arxiv.org/html/2504.17113v1)
- Software is Chore Wheel, open source, implemented as Slack apps (repo `zaratanDotWorld/choreWheel` on GitHub). The paper text states no software licence; the paper itself is CC BY-SA 4.0. I did not open the repo, so the code licence is unconfirmed. — [arXiv HTML](https://arxiv.org/html/2504.17113v1)
- Points: each resident owes 100 points per month. A chore's value rises linearly the longer it goes undone; a resident claims it when the points seem worth the effort. Residents set relative accrual rates through pairwise preference inputs, and can propose changes to the chore list. — [arXiv HTML](https://arxiv.org/html/2504.17113v1)
- Verification: a claim is posted in a shared Slack channel; residents upvote or downvote it. The authors say dishonest claims are easy to spot because people share the physical space. No formal deadlines or chore-level penalties are described. — [arXiv HTML](https://arxiv.org/html/2504.17113v1)
- Hearts: each resident starts with five. Karma is given by writing "++" after a name; each month the people with the most karma earn hearts. Hearts are lost by losing a challenge, by earning fewer chore points than required that month, and by fading of bonus hearts (fading began October 2023; rate reduced April 2024). Lost hearts regenerate passively. — [arXiv HTML](https://arxiv.org/html/2504.17113v1)
- Challenges are symmetric (a challenger who loses also loses hearts) and need a majority plus an upvote threshold, which the authors say favours the challenged person and deters trolling. A commenter-style account by Kronovet: a challenge can propose losing up to three hearts, a challenger needs at least 40% of the house behind it, and losing all hearts is the main route to removal. — [arXiv HTML](https://arxiv.org/html/2504.17113v1); [Sage House comments](https://supernuclear.substack.com/p/case-study-sage-house/comments) (search snippet only, page not fetched)
- "Things" (purchasing): monthly budget, residents propose purchases, approval thresholds rise with price. Named accounts added Spring 2024 because one unnamed account made saving for large purchases nearly impossible. — [arXiv HTML](https://arxiv.org/html/2504.17113v1)
- Data recorded (anonymised): 567 chore performances in 2023, 255 hearts events, 551 purchases over about six months. — [arXiv HTML](https://arxiv.org/html/2504.17113v1)
- Results (exploratory, not causal): about a third of points went to kitchen tasks; residents self-specialised; low-engagement residents who lost hearts for shirking rarely repeated it; time cost roughly 2-4 hours of chores a month plus one 90-minute monthly meeting. — [arXiv HTML](https://arxiv.org/html/2504.17113v1)
- Problems the authors report: the Slack interface was not intuitive (residents understood the prioritisation only after a short in-person explanation); non-experimental data; worry that heavy computational mediation could reduce social coordination. — [arXiv HTML](https://arxiv.org/html/2504.17113v1)
- Zaratan lists Chore Wheel as software for coliving houses, casual roommates and cohabiting partners. — [CivicTech directory](https://directory.civictech.guide/listing/chore-wheel-is-a-software-platform-designed-to-simplify-the-management-of-shared-living-spaces-such-as-coliving-communities-casual-roommates-and-cohabitating-partners-it-provides-tools-for-fairly-distributing-chores-promoting-mutual-accountability-and-str)

Critique of fixed chore lists (opinion essay, Supernuclear, 2 July 2020)
- Argues fixed task lists cap contribution, assigned tasks feel like debts, imperfect execution breeds resentment, and accountability turns into policing. Proposes visible "brag sheets" instead. It says persistent non-contributors still get serious conversations; verification is social, not mechanical. Short quote: "Capture the upswings and don't begrudge the downswings." — [Supernuclear](https://supernuclear.substack.com/p/fairness-is-overrated-and-bragging-is-underrated-motivational-systems-for-coliving-and-beyond-c83acf9f88c9)

Karrot (open source grocery-rescue and group coordination tool)
- Model: places (for example a shop) hold activities; members assign themselves to slots with a maximum number of places; the group sees who signed up. By default anyone in the group can join; advanced mode can restrict an activity to a role such as "approved" tied to trust levels. Code is on GitHub and Codeberg, hosted version at foodsaving.world, self-hosting encouraged. An NLnet-funded project planned public sign-ups; whether it shipped is not shown. — [Karrot docs PDF](https://community.karrot.world/uploads/short-url/toM4Z9QzwutQa5ngBVRLx8Oz1BO.pdf), [Karrot gist](https://gist.github.com/nicksellen/f399835de7c53767fbf502c1f77f11ea), [What is Karrot?](https://community.karrot.world/t/what-is-karrot/64), [NLnet](https://nlnet.nl/project/Karrot-UX/) (all via search summary; pages not fetched)

Berkeley Student Cooperative (BSC) workshift (policy site, via search summaries, various years)
- Houses owe a per-capita share of central-level workshift hours; a house that drops a central shift is fined until it replaces it; hours a house picks up count for pay only up to 10% of its requirement. Members can fill part of their requirement from a Central Level Workshift Pool. Jobs fulfil workshift, and extra hours earn a $22/hr rent credit (Fall 2022 text). Manager hour expectations were 15 hours for several manager roles and 7 for house president. Managers who miss training are fined at half the workshift rate for the time missed. — [BSC policy III.B](https://policy.bsc.coop/index.php/III.B._CENTRAL_LEVEL_OPERATION), [BSC Employee/other policy pages](https://policy.bsc.coop/index.php/Employee_Handbook)

Twin Oaks (Wikipedia summary; community founded 1967)
- Members work about 36 hours a week split between income-producing and domestic labour, in return for housing, food, clothing and health care. The early system gave variable credit per job (harder or less liked jobs earned more); after membership reached about 40, standardised credits (all jobs equal) replaced it. Excess hours accumulate as vacation. The article does not say how credits are recorded or what happens on shortfalls. Reported downsides: hard to build savings, around 20% annual turnover (2017 BBC segment). — [Wikipedia: Twin Oaks](https://en.wikipedia.org/wiki/Twin_Oaks_Community,_Virginia)

Common apps (Tody, OurHome, Flatastic): not researched; see Gaps.

### Inferences
- (Inference) Rotation feels fair when the cost of an unpopular job is priced in (Chore Wheel's rising value, Twin Oaks' original variable credits) rather than assigned; Twin Oaks moving back to equal credits suggests variable pricing has its own gaming problems at larger size.
- (Inference) Peer verification works in small, co-located groups (Sage House, 16 people over time). At larger or remote groups it will need a named verifier or an organiser override.
- (Inference) Penalties that are soft and recoverable (hearts regenerate, fines are bounded and lifted by a liaison) are the pattern across Sage House and BSC.

### Gaps
- "Mirror" tools by Zaratan: no search result tied Zaratan or Kronovet to a product called Mirror. Not found; I cannot say what it is. Zaratan's other tools (Things, hearts) appear inside Chore Wheel per the paper.
- The Chore Wheel repo and licence file, and Zaratan's own site, were not fetched.
- Karrot: missed-pickup handling, feedback, and trust/ratings mechanics were not retrieved; the pages above came only through search summaries.
- BSC: standard weekly hours and house-level fine amounts not found. Twin Oaks: no primary page loaded; recording method and penalties unknown.
- Tody, OurHome, Flatastic interface patterns: not searched (budget).

## 2. How DAOs and guilds pay rotating operational roles

### Takeaway
Documentation is thin. RaidGuild's handbook documents a recommended split of project revenue among named roles (cleric, hunter, monk) with a mandatory treasury share, paid in ERC-20 tokens, but states that non-technical role standards and compensation are not well documented. Hats Protocol supplies the on-chain machinery for role terms and elections, but I only reached secondary sources.

### Cited Findings
- RaidGuild Cleric SOP recommends a split of project payment: 10% to the war chest treasury (mandatory), 5% hunter (business development), 10% cleric (account manager), 15% monk (project manager), 60% to the project team. It is described as a recommendation. — [RaidGuild handbook, cleric SOP (mirror)](https://handbook-git-dependabot-npmandyarnserialize-ja-ed00b5-raidguild.vercel.app/docs/raids/cleric-sop)
- Glossary: client payments, compensation and tokenised rewards (Loot, voting shares) are handled with ERC-20 tokens such as DAI, wxDAI and WETH; business-development members may earn a commission. — [RaidGuild glossary (mirror)](https://handbook-5c94zmczr-raidguild.vercel.app/docs/resources/glossary)
- A GitHub handbook issue says non-technical roles and their standards are not well documented, and lists compensation (pre-defined or billed separately) as an open question for roles such as cleric, hunter, scribe, healer, monk. — [raid-guild/handbook issue 110 (mirror)](https://github-users.yhajoya.workers.dev/raid-guild/handbook/issues/110)
- Hats Protocol: a hat has an eligibility address (decides who may wear it) and a toggle address (decides whether it is active); admin hats can change those. — [Hats docs via search summary](https://hackmd.io/@spengrah/HJ2CJbAgp)
- Hats Elections Eligibility module: takes a ballot-box hat, a term manager, the elected-role hat and an initial term end; after a vote, `elect()` is called with the term end and winners, and winners must claim the hat, which the guide says confirms consent. — [community elections guide](https://hackmd.io/9uSDFp95T7SQePkKt2ywfw)
- Term end: PushDAO's forum post says hats can be switched off automatically when an election term ends, removing the holder's permissions. — [PushDAO forum](https://gov.push.org/t/discussion-advancing-pushdao-progressive-decentralization-council-development-with-hats-protocol/1764)
- Jokerace eligibility module: terms defined by a `termEnd` timestamp; a tie at the top-K cutoff makes the term invalid with nobody eligible. — [Jokerace eligibility repo](https://github.qingwei-s.workers.dev/Hats-Protocol/jokerace-eligibility)

### Inferences
- (Inference) Both RaidGuild and Hats treat a role as a holder-of-a-label with a term, and handle pay separately from the role; neither shows a recurring duty with a done mark.
- (Inference) A term-end timestamp plus a re-election step is the simple primitive for rotation in Hats; it does not by itself schedule or verify tasks.

### Gaps
- MetaCartel: not searched, so nothing on its role pay.
- RaidGuild "ranger" and any rotating treasury role: not found. Payment "in stablecoins and DAO shares" is only partly supported (DAI named; Loot and voting shares named; no statement that all pay is in stablecoins).
- Official Hats docs and the Hats repos were not fetched; sources above are community posts. RaidGuild pages are Vercel preview mirrors, not the canonical handbook.

## 3. Kickback and deposit-for-attendance mechanisms

### Takeaway
Kickback (originally BlockParty) took a refundable ETH deposit at RSVP, checked people in off-chain, and split no-show deposits among attendees. It was sunset in 2023 per Unlock Labs. Its own claims are 80-92% attendance versus about 50% for free events, unaudited. Unlock Protocol's "I'm Going" feature (beta, July 2024) is the successor in spirit.

### Cited Findings
- Mechanism (contracts README, MIT licence): the organiser deploys a contract per event, sets currency (ETH or ERC-20), deposit, capacity and cooling period, and admins. Attendees `register` with the deposit; admins check in off-chain; an admin calls `finalize` with the attendee list. Payout is pull-based: example 0.1 ETH deposit, 10 RSVPs, 5 attendees gives each attendee 0.2 ETH. Unclaimed funds after the cooling period (one week by default) can be cleared to the organiser. A cancelled event lets everyone withdraw, minus gas. The README says its simulation is "not up to date". — [wearekickback/contracts](https://github.com/wearekickback/contracts)
- Decrypt, 25 February 2020: a virtual event in CryptoVoxels on 15 February used Kickback; attendees got POAP tokens as proof. The builder (Inoue) said POAP was overkill because tokens had to be placed and removed by hand, and a Google Docs list of addresses could do. No attendance figures or fees given. — [Decrypt](https://decrypt.co/20435/kickback-pays-you-to-attend-virtual-event-on-ethereum)
- Search summary of Kickback's own Medium posts: average attendance 91% across events (company claim); one post says about 10% no-show against 50% for free events; a 2019 safety guide says 80-90% versus 50%; one organiser reports 278 of 300 RSVPs (92%). People tended to RSVP late. Posts exist on Devcon4 numbers, ETHNY lessons and a "safety guide and call for dispute resolution system" (disputes over check-in were evidently a concern). These Medium pages returned 403 when fetched, so figures come via search summary only. — [Kickback blog search result](https://medium.com/wearekickback/how-to-improve-attendance-of-your-events-2ba603ad954), [safety guide](https://medium.com/wearekickback/kickback-safety-guide-and-call-for-dispute-resolution-system-4f7ad47ec528)
- Status: Unlock Labs' post (19 July 2024) says Kickback "was sunset in 2023". — [Unlock Labs blog](https://unlock-protocol.com/blog/unlock-labs-adds--i-m-going--commitment-feature-to-events-onchain-ticketing-platform)
- Unlock "I'm Going" (beta, July 2024): organiser sets a nominal price and ticks "Treat the price as a deposit"; attendees stake via an auto-made landing page (wallet required, no card payments); organisers check in at the door, approve the refund contract under Settings > Verifiers and submit the checked-in list; attendees claim refunds. Forfeits can cover event costs; sharing them with attendees is "in the future". The "up to 90%" attendance claim has no data in the post. — [Unlock Labs blog](https://unlock-protocol.com/blog/unlock-labs-adds--i-m-going--commitment-feature-to-events-onchain-ticketing-platform)
- Other deposit RSVP apps (TOP-G, Kleek) exist as hackathon entries; no attendance data. Luma and Meetup deposit features: not found. — [Devfolio](https://devfolio.co/projects/topg-0fb7)

### Inferences
- (Inference) The organiser-controlled check-in list is the trust point; Kickback's own call for a dispute system and Unlock's "verifier" approval show the same weak spot.
- (Inference) For a test-network fund, a stake that returns on attendance and either stays in the fund or is split is the same shape as Kickback with a different payout choice; the "split among attendees" choice creates an incentive for organisers or friends to mark no-shows.
- (Inference) Wallet-required staking excludes many ordinary members; a credit-based deposit (see section 5) avoids that.

### Gaps
- Independent attendance results: none found. Kickback's original docs/site and the three Medium posts were not read directly (403).
- Exact date Kickback shut down beyond "2023" and the reason: not found.
- POAP-based check-in, Luma and Meetup: no sourced detail retrieved.

## 4. Grassroots Economics, commitment pooling, vouchers and timebanks

### Takeaway
Grassroots Economics (Kenya, since 2010) runs community currencies built on vouchers that are promises of goods or services. Commitment Pooling (protocols developed 2022, modelled on rotating labour groups) lets people swap vouchers via pools with published terms. Software is AGPL 3.0 and runs on Celo. Outcome figures are self-reported; I found no independent critique.

### Cited Findings
- A commitment is a promise to provide goods or services; vouchers represent them. Members publish Offerings and issue vouchers in the CLC App after joining or creating a Pool with published terms and roles. Pools publish supported vouchers and the terms for direct swaps. Limits, credit, insurance and liquidity are defined per pool or deployment; wider routing between communities is described as proposed. The page does not describe redemption steps. — [Grassroots Economics about](https://grassrootseconomics.org/about), [home](https://grassrootseconomics.org/)
- Inspiration: indigenous rotational labour associations such as Kenya's mwethya and harambee. — [Grassroots Economics about](https://grassrootseconomics.org/about)
- Licence: software AGPL 3.0, content CC BY-SA 4.0. Stack: CLC App, CLC docs and GitHub; the Sarafu Network historically ran on Celo (earlier on xDAI). The site's wording on the transition to Cosmo-Local Credit is inconsistent (2023 in one summary, 2026 in another). — [Grassroots Economics about](https://grassrootseconomics.org/about)
- History: Eco-Pesa 2010 (75 businesses, Mombasa); Bangla-Pesa 2012 (218 businesses); 2013 six people including Ruddick arrested and charged with currency forgery, later dropped; Sarafu-Credit unified 2016; digital Sarafu Network 2018; Red Cross COVID pilot grew to 50,000+ registered users in 2020. — [Grassroots Economics about](https://grassrootseconomics.org/about)
- Self-reported figures on the homepage: 26,367 users, 285,197 peer-to-peer exchanges, 188 active commitment pools, 745 active vouchers on Celo, for 5 July 2023 to 20 July 2025. Another 2024 impact report claims 33 pools by September 2024. These two pool counts differ and are not reconciled. — [home](https://grassrootseconomics.org/), [2024 impact report](https://grassecon.net/impacts-2024) (search summary)
- Research: a 2022 paper by Rebecca Mqamelo, "Community Currencies as Crisis Response", describes a randomised trial of the model on xDAI; a 2021 60 Decibels survey reportedly found 99% of users had no alternative to Sarafu when national currency was scarce; a network study found circulation geographically concentrated. Outcome figures not retrieved. — [research page](https://grassrootseconomics.org/pages/research) (search summary)
- Custody: Ruddick has said the wallet is custodial (the association holds users' keys). — [P2P Foundation wiki](https://wiki.p2pfoundation.net/Sarafu_Community_Crypto-Currencies_in_Kenya) (search summary)
- Timebanks (short): not researched; no source retrieved.

### Inferences
- (Inference) The voucher is the same shape as a duty reward: a promise by an issuer (the group or a member) to give something later, with redemption depending on the issuer being able to deliver. The risks are over-issue and unclear redemption terms.
- (Inference) "Limits are per pool" means the platform must let a group set an issue cap and a redemption rule itself.

### Gaps
- No independent criticism found; no redemption steps; no per-pool credit mechanics; the Ruddick essays and the 2024/2025 reports were not read. Timebank practice (hour-for-hour credits, known problems with inactive earners) not covered.

## 5. Co-working and co-op rewards for duties (discounts, credits, work-trade)

### Takeaway
I found no source describing how work-trade hours are recorded in coworking spaces. What exists documents the usual recording of hour allowances as monthly account credits that do not roll over, and BSC's rent credit per extra hour.

### Cited Findings
- Coworking spaces may give free membership to members who volunteer as hosts or receptionists; the system varies by operator and the article does not say how hours are logged. — [Coworking Resources](https://www.coworkingresources.org/blog/community-involvement-in-coworking-volunteering-for-work-trade)
- Hour-based allowances (meeting rooms) are typically account credits: one space says 1 hour is 1 credit; new hours are added monthly and do not roll over. — [Cobot memberships and time passes](https://cobot.me/en/coworking-first-steps/coworking-memberships--time-passes)
- BSC credits extra workshift at a fixed hourly rent credit (see section 1).

### Inferences
- (Inference) Common recording shape: a ledger line per member (date, hours or fixed amount, who approved) netted against the next invoice. Not confirmed by a source.

### Gaps
- No work-trade policy or software documentation from a named space was found.

## Design options

All items marked (Inference) are mine, not sources.

### Minimal duty model and what each reference chose

| Field | Chore Wheel (Sage House) | BSC workshift | Twin Oaks | Karrot | Hats |
|---|---|---|---|---|---|
| Name | chore list, editable by residents | job / shift | job | activity under a place | not applicable (hat is the role) |
| Role | none; any resident claims | house manager jobs with hour expectations | any member rotates | optional role limit (e.g. approved) | the hat |
| Schedule | no fixed schedule; value rises with time unclaimed | hours per week | quota per week | one-off or repeating slots with a max number of places | term end timestamp |
| Rotation rule | self-selection by price | assigned jobs, pool for overflow | rotate through tasks | sign-up | election, re-election at term end |
| Done mark | claim posted in channel | manager or house records | recorded (method not found) | attendance tracking | none |
| Verification | peer up/down vote | manager and liaison | not found | members of group | not applicable |
| Reward | points count toward monthly obligation | rent credit for extra hours; fines for drops | vacation time for extra hours | none (volunteer) | none built in |
| Penalty | hearts lost; removal at zero | house fine | not found | not found | hat expires |

(Inference) A minimal model for the platform: duty = name, owning role, repeat rule (every N days or weekly), rotation rule (next holder in a list, volunteer-first, or points-priced), due date, done mark by the holder, verifier (peer vote, role holder, or none), optional reward {type, amount}, status history. Keep it to a log of done marks plus verification results; all references that avoid heavy penalties report less resentment.

### Three reward types

1. Payment from a shared fund (cf. RaidGuild paid in ERC-20, Sage House has no cash). Needs: a fund with a balance, a spend rule or approval, a payee wallet or payout address, a per-duty cap, a record of payer, payee and duty, and a way to stop spending when funds run low. On a test network the funds are play money; (Inference) design as if real because the approval and audit parts are the same.
2. Credit against dues (cf. BSC $22/hr rent credit; coworking monthly credits). Needs: a dues ledger per member, a credit line item linked to the done mark, an expiry or no-rollover rule, a monthly cap, an approver. No blockchain needed. (Inference) This is the lowest-risk first reward.
3. Voucher (cf. Grassroots Economics). Needs: an issuer (group or member), a description of what is promised, an issue cap, a redemption step and who confirms it, an expiry, transfer rules, and a plain statement of who is liable if the promise is not met. Per-pool limits are the design lesson; GE's own pages leave redemption steps undocumented.

### Deposit for event sign-ups (cf. Kickback, Unlock)
- Choices made by Kickback: deposit at RSVP, check-in by an admin list, forfeits split among attendees, pull-based claims, cooling period then remainder to organiser, cancellation refunds all.
- Unlock chose: forfeits to the organiser or event costs for now, wallet required.
- (Inference) For the platform: allow a deposit in dues credit or fund test tokens; send forfeits to the group fund rather than splitting among attendees (reduces incentive to falsify check-in); allow a named check-in role; add a dispute window before release; skip POAP-style tokens.
