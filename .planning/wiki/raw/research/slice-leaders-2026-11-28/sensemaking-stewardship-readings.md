---
source_url: (many; each claim carries its own link in the body)
title: Research notes, sensemaking-stewardship-readings
ingested: 2026-11-28
sha256: 01cb1baf939ba870b07c1bea3f50a3927efbb19216e8991223d61f26942e88fc
fetch_note: Our own reading notes, written 2026-11-28 by a research agent; several pages were read through a summarising tool or JSON endpoints, and the notes list what did not load.
---
# Sense-making and stewardship readings: four close reads

Reader context: the builder is making an open-source site for local groups with a shared library, decisions (a ladder of sense check, then proposal, then outcome), events, an optional shared fund, and later federation between community sites. Notes written 2026-11-28. Each source gets its own block; "What a community-platform builder should take from this" is under each block's Inferences.

How each source was reached (summary): thread 1 read in full through the Discourse JSON endpoint; source 2 read in full via WebFetch (summarised by the fetch tool's small model, so wording is paraphrase); source 3 read through Notion's public JSON endpoints because the normal page is a JavaScript shell; source 4 read from YouTube captions via yt-dlp.

---

## 1. Gitcoin forum thread "How do we scale our sensemaking?" (gov.gitcoin.co, topic 10192)

### Takeaway
A short March 2022 thread, opened by Kevin Owocki (username owocki), asked what sense-making tools and processes GitcoinDAO should know about. Replies split into two camps: tools that help many people form views together (Pol.is, RadicalxChange Voice, PSi, Forrest Landry's Ephemeral Group Process) and a scholarly caution (from polarpunklabs) that sense-making is mostly about understanding what already happened, not about forming goals.

### Cited Findings
What was loaded: all 9 posts. The URL ending /2 only showed post 2 through WebFetch, so I pulled the whole topic from https://gov.gitcoin.co/t/10192.json (9 posts, created 2022-03-23). Source: [thread](https://gov.gitcoin.co/t/how-do-we-scale-our-sensemaking/10192).

Who wrote what and when (all UTC):
- Post 1, owocki, 2022-03-23 17:20: states the problem. Defines sense-making as the way people give meaning to shared experience (cites Wikipedia), says he expects collective sense-making to be a big category of web3 tools, and cites three drivers: a Greenpilled podcast where trach (Yearn) talks about moving from command-and-control to sense-and-respond; a GitcoinDAO discussion on how to weigh trade-offs without so many phone calls; and other DAO discussions on sense-making. He wants the thread to be a "schelling point" for finding and judging tools and asks what tools or processes GitcoinDAO should know about. Disclaimer: personal view, not a Gitcoin decision.
- Post 2, ElliottBayev, 2022-03-23 17:27: proposes Forrest Landry's Ephemeral Group Process (EGP): a large group splits into small groups, narrows to the most important questions, comes back together, and repeats. Claimed advantages: charismatic speakers do not take over, people who are poor at public or online talk are not shut out, less polarization. Says he may be able to get Landry to present it to the Gitcoin community.
- Post 3, polarpunklabs, 2022-03-23 19:03: brings in Karl Weick (organisation studies). Weick works from events and stories and asks how decisions were made, more "understanding what we are doing" than "how to do it". Two examples: the Mann Gulch fire (sense-making collapsed from weak team-building and growing individualism) and jazz improvisation (good improvisers know the structure well and can depart from it and return). Judges GitcoinDAO already sense-making-aware: routines plus freedom to improvise, citing the BrightID case in the last round.
- Post 4, DisruptionJoe, 2022-03-23 21:07: says work with @samspurlin and The Ready will help the group think this through. No detail.
- Post 5, erich, 2022-03-24 09:14: proposes Pol.is (conversations allow no replies, use diversity scoring, aim at agreement across differences rather than clicks). Cites Taiwan, where nearly half of 23 million people have joined government Pol.is conversations. Suggests pilots on grant-round eligibility and structure, workstream objectives, and product and engineering roadmaps. Also suggests RadicalxChange (RxC) Voice, a mix of liquid democracy, Pol.is and quadratic voting, with higher running overhead.
- Post 6, polarpunklabs, 2022-03-24 12:12: doubts quadratic voting (financialising voting) and argues sense-making is not mainly goal formation; it fits looking back at events and decisions. Gitcoin's aims are already clear; debate is about which positive externalities to favour. Example of retroactive sense-making: a community survey showed people preferred funding a good public good over strictly following the rules, so grassroots preference overrode a written rule (the BrightID case is a candidate case study).
- Post 7, PSi-SURU, 2022-03-24 14:39: recommends PSi (People Supported Intelligence), their own tool. Scales sense-making through small voice-chat groups, which is quicker than reading threads and gives nuance; designed to discourage herding. Says scaling brings noise, overload, herding or polarisation, and an under-noticed risk: silence and apathy when opinions get diluted in a big exercise. Background: collective intelligence research and facilitation work with UK local government and hospitals; asks for feedback and test sites.
- Post 8, erich, 2022-03-24 14:42: replies to the QV worry; quadratic voting does not need money, participants can each get the same artificial "voice credits" (example 99), and RxC Voice uses artificial credits limited to the decisions at hand.
- Post 9, umarkhaneth, 2022-03-29 00:24: describes PSi's three features: vote on audio clips; discuss in small groups; combine groups into bigger ones so the best-supported ideas reach new audiences, clash and merge. Says Owocki and Loie saw a demo and are looking at it for "DAOvibes"; wants a small test group before a 200-person run.

Concrete sense-making practices, tools and processes named (with source post):
- Ephemeral Group Process, small groups then plenary then repeat (post 2).
- Pol.is statement-and-vote conversations with no replies and diversity scoring (post 5).
- RxC Voice: delegation of voice credits, Pol.is deliberation, quadratic vote (posts 5, 8).
- PSi: audio clips, small group calls, merging groups (posts 7, 9).
- Retrospective case-study sense-making in Weick's style (events then "how did this decision happen"), plus a community survey as evidence of what members prefer (posts 3, 6).
- Keeping routines but allowing improvisation (Weick's jazz example, post 3).

Links cited in the thread, one line each:
- https://en.wikipedia.org/wiki/Sensemaking: definition used in post 1. (Not opened.)
- https://podcasts.apple.com/us/podcast/5-fractal-sovereignty-with-tracheopteryx/id1609313639?i=1000554353018: Greenpilled episode with trach on sense-and-respond. (Not opened.)
- https://twitter.com/owocki/status/1506020605157539843 and https://twitter.com/owocki/status/1499767114286002178: two Owocki tweets that are the "discussions" behind post 1. (Not opened.)
- https://www.youtube.com/watch?v=V-qNI64qLbk: Forrest Landry on EGP, Local Earth "Visionary Solutions" episode 2. (Opened; see below.)
- https://pol.is/home: Pol.is. (Not opened.)
- https://www.radicalxchange.org/media/papers/Taiwan_Grassroots_Digital_Democracy_That_Works_V1_DIGITAL_.pdf: report on participatory governance in Taiwan. (Not opened.)
- https://gov.gitcoin.co/t/harnessing-collective-intelligence-for-workstreams-with-radicalxchange-voice/10024: the RxC Voice proposal. (Opened; see below.)
- https://www.radicalxchange.org/concepts/quadratic-voting/: quadratic voting explainer. (Not opened.)
- https://www.thepsiapp.com/#whatispsi: PSi. (Fetch failed with no output; PSi is described here only from posts 7 and 9.)

Summaries of the linked pages I opened:
- RxC Voice proposal (Fred and erich, 2022-03-07), via a WebFetch summary: an open-source web app from RadicalxChange to surface shared views and dampen dominant voices. Pilot in the Memes, Merch and Marketing (MMM) workstream: "What activities should MMM prioritise in Season 14?" Steps, all anonymous: delegate voice credits to peers, deliberate by adding and exploring statements on Pol.is, then quadratically vote to agree or disagree. A reply asked whether experienced contributors lose weight; Fred answered that stage 1 reduces information asymmetry and the pilot would not reach project level. Outcome posted 2022-04-01: 23 contributors took part; top items were more community events (38 votes), fewer bigger projects, more defined roles, more in-person presence, more collaboration with other workstreams (37 each); renaming the workstream ranked last (6). Results were to feed the Season 14 budget. Source: [RxC thread](https://gov.gitcoin.co/t/harnessing-collective-intelligence-for-workstreams-with-radicalxchange-voice/10024).
- Landry's EGP video (auto-captions only, about 67,000 characters; I read the opening and the passages on EGP, not every minute): Landry frames the work as collective design of solutions rather than representative politics, aims at groups of a few hundred (small enough that individual dynamics are not lost), prefers local scale where the people affected are the people choosing, and says EGP came from thinking about how bodies, nervous systems and communication biases shape group thinking. He treats sense-making as the step before collective action. I did not find a step-by-step recipe in what I read, so the mechanics above rest on post 2. Source: [video](https://www.youtube.com/watch?v=V-qNI64qLbk).

### Inferences
**What a community-platform builder should take from this**
- The "sense check" rung of a decision ladder has proven shapes: statements people vote on with no reply threads (Pol.is style), or small-group conversations that merge upward (EGP, PSi). Both avoid the loud-voice and overload problems that long threads cause; a site could offer a no-reply statement round as the cheapest version.
- Sense-making has two jobs that the ladder should keep apart: forming what the group wants (before a proposal) and understanding what happened (after an outcome). Build a step that records what the group learned from an outcome, not only a proposal-to-vote path.
- Scale fails through silence as well as noise. Showing who has not yet responded, and keeping rounds small and short, matters more than adding vote types; any voting-credit idea should use points, not money.

### Gaps
- The first-hand details of the PSi tool: its site did not load.
- Pol.is, the Taiwan report, Wikipedia, the podcast and the tweets were not opened.
- No adopted outcome from the thread itself is recorded; later Gitcoin use of these tools was not checked.

---

## 2. Kevin Owocki, "The DAO of DAOs" (Gitcoin Research, January 2025)

### Takeaway
A short opinion piece (first an X Article, 14 January 2025; about a 6-minute read) arguing that organisations in a shared field should cooperate through three stacked layers of interoperation, social, technical and economic/governance, until they reach "full stack alignment". It is a concept and a few named examples, not a worked mechanism design.

### Cited Findings
Source for everything below: [The DAO of DAOs](https://gitcoin.co/research/the-dao-of-daos), read in full via WebFetch (summary by the fetch tool).
- Core idea: a network of decentralised organisations that cooperate rather than compete; member organisations rise or fall together. Framed as practical pluralism.
- Section headings: TLDR; DAO of DAOs; 1 Social Layer Interop; 2 Technology Layer Interop; 3 Economic/Governance Layer Interop; Full Stack Alignment; Practical Examples; Other Examples of DAO of DAOs; Zooming Out; Challenges; Benefits; closing; a promo for the book HOW TO DAO.
- Layer 1, social (the base): trust and relationships. Mechanisms: speaking at each other's events or conferences, joining each other's Twitter Spaces and community calls.
- Layer 2, technology: shared values turned into working systems. Mechanisms: adopting another organisation's verification protocol, joint media initiatives, integrated user experiences, shared infrastructure.
- Layer 3, economic/governance (deepest): shared decision power and resources. Mechanisms: mutual grants committees, shared incubation programmes, reciprocal governance rights, allocating governance tokens to another organisation, joint decision processes.
- Each layer builds on the one before; all three together are "full stack alignment".
- Worked example, Gitcoin with a partner: social (featuring partners at Gitcoin's Schelling Point conference), then technical (integrating partners' identity verification or capital allocation mechanisms into Gitcoin Grants), then governance (mutual grant programmes giving each side a stake in the other's governance).
- Named sister organisations and what they are: Buildbox (hackathon ecosystem), KERNEL (web3 learning), Allo.capital (capital allocation infrastructure), HOW TO DAO (the author's book project). The text says each does DAO-to-DAO partnership in its own way but gives no mechanism detail. The "Other Examples" section is an image with no text.
- Challenges listed: governance complexity (autonomy against cohesion); conflicts over goals, values or resources; a breach in one member could cascade; unclear legal status of such networks; slower decisions.
- Benefits listed: collaboration and faster development; pooled funding, talent and technology (especially for small members); lower operating costs through outsourcing non-core work; resilience if one member fails; stronger shared purpose; more effective broad movements.
- "Zooming out": imagines a regenerative web3 ecosystem as one large DAO of DAOs, suggests judging the health of ecosystems by the strength of connections, and asks whether the shape will be a hub with a hyperconnector ("DAO nexus") or a loose network without one.
- What sister organisations share: in the text, the shared things are values and mission, relationships and events, protocols and infrastructure, and (at the deepest layer) grants, incubation, governance rights and tokens. The piece does not list a fixed shared standard.

### Inferences
**What a community-platform builder should take from this**
- Federation between community sites can be staged to match the three layers: first discoverability and shared events (social), then shared library formats, sign-in or verification (technical), and only last shared funds or votes (economic/governance). Each stage should work alone.
- The listed costs apply to a network of sites: one site's security failure spreading, slow joint decisions, (withheld from the public copy: legal work). A design that keeps each site sovereign and shares only what a site opts to publish fits the risk list.
- The piece offers no mechanism for the deepest layer beyond naming examples, so reciprocal funding or voting between sites would need its own design and review.

### Gaps
- No detailed mechanism, metrics or case results for any layer.
- Article is promotional in places (book plug) and written by a participant, so benefits are claims, not evidence.
- Page was read through a summarising tool, so exact phrasing and the image content were not checked.

---

## 3. New_ Public guide "Creating a Flourishing Digital Public Space for Your Local Area"

### Takeaway
A Notion guide for people who run local online groups (Facebook, Discord and similar), made by New_ Public with participants in its Summer 2024 Neighborhood Steward Fellowship. It has four chapters, a gallery of 19 steward-rated practice cards (the "cookbook") and a six-card moderation section. Almost all advice is about starting, welcoming, rule-setting and light-touch conflict handling for small volunteer-run groups.

### What loaded (exactly)
- Launch post: [Substack](https://newpublic.substack.com/p/just-launched-your-essential-guide) loaded through WebFetch. It gave the three practice themes, one named card, and the links, but no chapter list and no card names beyond one. No publication date was shown on what I read.
- Notion page at newpublic.notion.site: WebFetch returned only the word "Notion" (a JavaScript shell). The Wayback Machine capture (timestamp 20261008203043) is also a shell with no readable content. Search results quoted no card text.
- What worked: Notion's own public JSON endpoints on newpublic.notion.site (loadPageChunk and queryCollection). Through them I read the home page, all four chapter pages, the 19 practice rows (their properties, partly truncated in my dump), the 6 moderation cards, and the toggle text of chapter 1.
- Not read: the full text of each practice card page (steps and steward reflections past the first lines), the sub-page "Examples of Community Guidelines for Local Digital Public Spaces", the story sub-pages (Santa Fe Bulletin Board, Island Civic Association, Heritage Trace Subdivision, KQED Forum, Jersey City Socials), the detail pages behind the moderation cards, and the "About This Guide" page (it holds an Airtable feedback form embed).

### Cited Findings
Source for all: [guide](https://newpublic.notion.site/Creating-a-Flourishing-Digital-Public-Space-for-Your-Local-Area-6e563c345c494cceb1b95f6dfd282519) via the endpoints above, and [launch post](https://newpublic.substack.com/p/just-launched-your-essential-guide).

Chapters (four, as a gallery on the home page):
1. Starting a New Digital Public Space.
2. Practices To Improve Social Trust & Belonging (the practice gallery).
3. Moderation & Handling Conflict.
4. Different Kinds of Local Digital Spaces.
Plus: About This Guide, and a feedback form for stewards.

Chapter 1 sections and one line each:
- Things to consider before you start: check whether other local spaces exist; choose geographic boundaries (bigger areas bring more people but less closeness); find one or two co-creators for resilience; be clear on purpose, and if tied to an existing neighbourhood organisation, state the relationship.
- Creating the space: pick a platform (Facebook, Discord, WhatsApp, Nextdoor common; Discourse and Circle for forum style and more control; Circle costs money); add a gate to keep out spam and outsiders; set up a feedback channel or pinned post; keep it simple and grow with the community.
- Setting some ground rules: put rules somewhere prominent; state the purpose; focus on behaviours, not only content; consider banning national politics; limit advertising (six options listed, from none to once per period); give clear buy/sell guidance; explain consequences of breaking rules.
- Getting things going: invite people you know; print flyers; ask members to invite their own people; send warm welcomes; model the behaviour; encourage posting; tag people into conversations; celebrate contributors; do not do everything yourself; survey the community often (polls, emoji votes, forms).

Chapter 3, six moderation cards: have a clear, living set of guidelines; post friendly reminders from time to time; intervene when conversations get too hot (a short message, then close the thread); if someone breaks a rule, enforce consistently (card detail not read); involve everyone in building the guidelines, as shared agreements rather than top-down rules; you will not always please everyone, so be consistent and transparent. Seven further resources are linked (for example Search for Common Ground's stewards course, Rheingold's "Art of Hosting Good Conversations Online", a Discord admin guide, a Dialogue Journalism toolkit).

Chapter 4, four types of local space: Local Bulletin Board; Neighborhood Association's Space; Local Media Organization's Space; Digitally-Native Social Club, each with steward stories.

The 19 practice cards. Each has a theme tag, a difficulty (Easy is about an hour; Medium under a day; Harder needs planning) and, for 12 cards, a one-to-five-star steward recommendation. One line each (from card steps I could see; short lines where only the title and first step loaded):
1. Upcoming Events Thread (5 stars, Easy; News & Information Sharing): a weekly post asking members to share local events.
2. Hobbies & Skills Prompt (5, Easy; Get to Know Your Neighbors): a simple prompt for members to share hobbies and skills.
3. New Member Introductions (5, Medium; Welcoming New Neighbors): a channel or prompt where newcomers introduce themselves and get welcomed.
4. "Meet Your Neighbor" (5, Harder; Get to Know Your Neighbors): a featured post series with a member answering fun questions.
5. Pets Blitz (4, Easy; Fun & Love): a post inviting pet stories and pictures.
6. Ask Me Anything (4, Easy; Leadership & Norms): a thread where the steward or a guest answers questions.
7. Community Roles (4, Medium; Leadership & Norms): ask invested members who model the norms to take defined roles, sharing admin work.
8. "Welcome to the Neighborhood" Guide (4, Medium; Welcoming New Neighbors): a friendly document, printed or in a newsletter, for newcomers.
9. Co-Create a Local Area Map (4, Harder; Celebrating Local Place): a shared map where members pin local places.
10. Gratitude Threads (3, Easy; Fun & Love): a thread for what neighbours are grateful for.
11. "Small Business Monday" (3, Easy; Encouraging Local Connection): a thread for local business owners to promote themselves; steward noted 200+ comments and an advertising-creep risk.
12. Local Trivia (3, Medium; Celebrating Local Place and Fun & Love): a recurring "trivia Tuesday" about local history.
13. Repost from Local Institutions (unrated, Easy; News & Information Sharing): re-share newsletters and posts from local organisations.
14. Go Vote (unrated, Easy; News & Information Sharing): a short post reminding people to register, with a link.
15. Celebrate the Online Space's Birthday (unrated, Easy; Fun & Love): an annual anniversary post.
16. Community Survey (unrated, Medium; Leadership & Norms): a survey with varied question types about the space's purpose and needs.
17. Local History Post (unrated, Medium; Celebrating Local Place): share a local story, photo or fact; invite a historical society to contribute.
18. "Neighbor of the Week" Post (unrated, Medium; Get to Know Your Neighbors): feature one member each week.
19. Local Places Photo Contest (unrated, Medium; Celebrating Local Place): members vote and the winning photo becomes the group banner (a Facebook-specific idea).
Theme tags in the data (seven): News & Information Sharing; Get to Know Your Neighbors; Welcoming New Neighbors; Fun & Love; Leadership & Norms of the Space; Celebrating Local Place; Encouraging Local Connection. The Substack post names only three themes.

### Inferences
**What a community-platform builder should take from this**
- The guide's own card format is worth copying for the shared library: each practice with a theme, a difficulty, a steward rating, numbered steps and a short reflection from someone who ran it. The library could hold recipes for events and decision rounds in that shape.
- Its best-rated cards are small repeating rituals (weekly events thread, intro prompts, welcome guide). Build event and welcome features as light, recurring prompts first; the fund and formal decisions are not what these stewards reach for.
- The guide advises a gate against spam, a living set of guidelines made with members, defined member roles, and routine surveys. These map to site-level settings: join questions, an editable guidelines page, a roles feature, and a quick poll tool.

### Gaps
- No full card bodies, story pages or guideline examples were read.
- Launch date not found on the pages read.
- The guide covers social trust and moderation; it says nothing on formal decisions, shared money or federation.

---

## 4. "Aragon - The fight for freedom" (2018 film, YouTube AqjIWmiAidw)

### Takeaway
A short promotional film for the Aragon project, a platform for building and governing online organisations, arguing that blockchain lets people form their own governance structures and bypass nation-states and corporations. It is an advocacy piece, not a technical account.

### Cited Findings
Source: [video](https://www.youtube.com/watch?v=AqjIWmiAidw); the transcript came from yt-dlp captions (about 8.6 KB, a few minutes of speech, speakers not named in the captions, so I do not attribute any line to a person). The year 2018 is from the request; the captions do not state it. I did not search for the manifesto text.
- Opening claim: a revolution is already under way and blockchain is slipping past the incumbents, who do not yet see it as a threat. If a decentralised entity people can opt into starts providing services governments used to provide, people will ask what they need governments for.
- DAOs are defined as organisations you can deal with without an intermediary; Bitcoin is called the first DAO.
- Argument against current structures: governance structures are centuries old; corporations now rival nation-states; users of big social platforms are digital serfs, who generate value others capture; Silicon Valley funds first-world conveniences, while blockchain can fund social good and reach the most undervalued people.
- Argument for open code: cannot threaten an algorithm with a gun; open source can be forked and improved; closed source is like an unshown proof. New governance models can be tried from a sofa, without the violence that follows failing institutions.
- Structure idea: groups that connect to form larger governance structures resemble a fractal, like beehives, ant colonies or the body's cells; crypto networks create supranational protocols governing activity across borders.
- Product claim: any organisation, from a local shop to a DAO, can create an entity on the Aragon Network for cap table, payroll, finances and voting. Aragon has two parts: a platform to build and govern organisations, and the Aragon Network, called the first digital jurisdiction.
- Closing: incumbents will use marketing, communication and surveillance power to convince people they are still needed, but the market and people will work it out and that this will end the establishment.
- One short quote: "You're a digital serf, right now, living on Facebook."

### Inferences
**What a community-platform builder should take from this**
- The film's one durable design idea is nested self-governing groups that connect into larger ones. That matches federation between community sites, but the film gives no mechanism, so it is vision, not a spec.
- It pitches one shared digital jurisdiction (a network with its own courts and rules). A federation of community sites can stay lighter: sites stay independent and only exchange what each opts to share.
- Its tone (overthrowing incumbents, replacing government) is the opposite of the nonpartisan neighbourhood audience in source 3; use the film as a historical reference for the DAO vision, not for copy.

### Gaps
- Speaker and credits not captured; year not confirmed from the page.
- Manifesto or Aragon documentation not read, so what the film leaves out (how the network's dispute process works, token roles) is unknown.
- Captions were machine or uploader text; accuracy of single words was not checked.
