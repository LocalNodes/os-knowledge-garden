---
source_url: (many; each claim carries its own link in the body)
title: Research notes, hylo-karrot
ingested: 2026-11-28
sha256: f57f7f6db9b7dff7ecd0e393b7b60a59b0d0e26adc6f278aeacc5dcd5cb25bc8
fetch_note: Our own research notes, written 2026-11-28 by a research agent from public pages read through a summarising fetch tool. Quoted labels are second-hand; nobody saw the live apps. Not a publisher's text.
---
# Hylo and Karrot as design references for purpose-driven local communities (notes as of 2026-11-28)

Method note: pages were fetched with a summarising fetch tool, so quotes and figures below are the tool's extraction of each page, not verbatim reads. Where the source page is old (forum posts from 2018 to 2023) the date is given. Items marked (unconfirmed) were seen in only one secondary source or contradict another source. Hylo docs are on GitBook (hylozoic.gitbook.io); Karrot's `docs.karrot.world/users/` index returned HTTP 403, so Karrot user-doc content comes from the one docs page that did load (`/users/sanctions`) plus forum posts.

---

## 1. Core objects and relationships: Hylo

### Takeaway
Hylo is organised around **groups** that nest to any depth (child groups), link sideways (peer groups) or subdivide cheaply (spaces), with seven **post types** that can be cross-posted to many groups. Roles are three defaults plus custom roles that bundle four platform "responsibilities"; badges come from learning tracks.

### Cited Findings
- Visibility is public / protected (visible only to members of related groups) / private (hidden, invite only); access is open / by request / invite only. Spaces carry independent access settings, so an open group can hold invite-only or paid spaces. — [Hylo Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)
- Related groups come in three kinds. (a) Child groups are full groups with their own identity, agreements, privacy and stewards, linked to a parent, nesting "to any depth". (b) Peer groups are non-hierarchical and can see each other's public content and members. (c) Spaces share the parent's membership and agreements; a space can be converted to a child group and a single-parent child group to a space. Group admins link groups directly; members must send a request that admins approve. — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide); [Full Feature Spec](https://hylozoic.gitbook.io/hylo/product/full-feature-spec)
- Post types in the create-post flow: Discussion, Event, Request, Offer, Resource, Project, Proposal. A "To" field lets one post go to several groups or spaces (cross-posting). Posts take images/files, link previews, a location (puts them on the map), @mentions, topic tags, reactions, threaded comments. — [User Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-user-guide)
- Group views: Stream, About, #All Topics, Discussions, Events (calendar), Funding, Groups (network map plus related groups), Map, Members (searchable directory), Moderation, Projects, Proposals, Requests/Offers, Resources, Custom Views. Stewards pick which views are highlighted in the menu; all others sit under "All Views". — [Group Views/Spaces](https://hylozoic.gitbook.io/hylo/guides/hylo-user-guide/navigating-groups/group-views-spaces)
- Roles: Coordinator (administration), Moderator (content), Host (welcoming/inviting). Custom roles (e.g. "garden coordinator") can carry platform responsibilities or just name real-world functions, and can gate space visibility. Four platform responsibilities: Administration, Manage Content, Add Members, Remove Members. Removing a member also strips their roles. — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)
- Custom responsibilities "represent work done outside Hylo". Roles and badges show on profiles. Track badges can unlock roles, permissions, or access to content or chat rooms. — [Full Feature Spec](https://hylozoic.gitbook.io/hylo/product/full-feature-spec)
- Learning "Tracks": ordered steps (content, media, discussion prompts, member actions); completion tracked per member, can award badges and gate access to group areas; paid tracks use Stripe. — [Full Feature Spec](https://hylozoic.gitbook.io/hylo/product/full-feature-spec)
- "Places" are not a first-class object like Karrot's: a post carries a location (shows on map), a group can have a location and geo boundary, and members can share their location at chosen precision with obfuscation. Watershed/ecological layers exist. — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide); [Full Feature Spec](https://hylozoic.gitbook.io/hylo/product/full-feature-spec)
- Group-level skills and interests: stewards set "Relevant Skills & Interests", which prompt new members and feed a Skill Map. — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)
- Which post types a group offers is configurable per group (disabled types hide related views). — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)

### Inferences
- Spaces vs child groups is a useful split for our nested-groups design: a cheap "same members, same rules" subdivision that can be promoted to a full sub-group with its own rules and stewards.
- Roles-as-bundles-of-responsibilities (with free-text real-world responsibilities) is a lightweight alternative to a fixed permission matrix.

### Gaps
- No public data model or schema reference was fetched (GraphQL types appear only in a read-only fork's README, see section 5).
- "Agreements" as an object are described under governance (section 3).

---

## 2. Core objects and relationships: Karrot

### Takeaway
Karrot's objects are **group → places → activities (one-off or recurring series, with types) → participants/feedback**, plus a group wall, chats, a history log and trust links between members. There is no nesting of groups; the unit of federation is "run your own instance". Roles are trust-earned (newcomer, approved, editor) with custom roles and a Mediator role added in 2025.

### Cited Findings
- Karrot was built for food-saving pickups: "Places" (originally "stores") hold description, location and map pin; "pickups" (now activities) are individual or recurring dates with a required number of people; members sign up online; a history log records who did what; feedback after a pickup; a group wall with emoji reactions and reply-by-email; pickup chats and user-to-user chats; application process to join. (Post dated 2018-06-23.) — [What is Karrot? (forum, 2018)](https://community.karrot.world/t/what-is-karrot/64)
- Activity types were introduced 2020-11-08: Pickups, Meetings, Distributions, Events; filterable, with icons; only pickups allow a weight in feedback, other types take a comment only; groups can edit built-in types or add their own via "Manage types…". The team was considering "group templates" (community garden, free shop). — [What are activity types in Karrot? (2020)](https://community.karrot.world/t/what-are-activity-types-in-karrot/563)
- Original 2017 walkthrough: create a group with name, location, public and member-only descriptions, and optionally a password people must enter to join; create a store; slider for how many weeks ahead people can register for recurring pickups; recurring dates choose weekdays, time, number of people needed. — [Karrot blog walkthrough (2017-05-11)](https://blog.karrot.world/2017/05/11/walkthrough.html)
- Advanced activity mode can define participant types per activity, e.g. slots only newcomers or only non-newcomers can take. — community proposal PDF and thread, via [search result (pad.kanthaus.online / forum)](https://community.karrot.world/t/applicant-trial-pickup-proposal/575/34) (unconfirmed which parts shipped)
- Roles: as of July 2023 the built-in roles were "editor" and "approved"; plan to split editor into granular permissions and allow custom roles; some roles may become self-assignable. — [NLnet Entrust application thread (2023-07-31)](https://community.karrot.world/t/application-to-nlnet-entrust-attempt-2/1267)
- 2025 status: custom roles milestone (EUR 2,000) partly delivered by 2025-08-05; roles-and-permissions milestone still open 2025-08-26; roles added to the menu with short descriptions in an Oct 2025 feature-announcement plan. — [Weekly call thread 2025](https://community.karrot.world/t/weekly-call-about-karrot-development-2025/2089/35)
- Mediator is a system role (self-assignable, groups can rename it) added with Issues and Sanctions (tutorial posted 2025-09-26). — [Video tutorial: Issues and Sanctions](https://community.karrot.world/t/video-tutorial-issues-and-sanctions/2407)
- Trust is a relationship "between two users, per group", shown on profiles visible only within a shared group. — [Nick Sellen gist](https://gist.github.com/nicksellen/f399835de7c53767fbf502c1f77f11ea)
- The NLnet UX grant (start 2026-06) targets: navigation/UX improvements, public sign-ups for activities, and white-label custom pages to make self-hosting appealing. — [NLnet Karrot-UX](https://nlnet.nl/project/Karrot-UX/)

### Inferences
- Karrot's strongest transferable object is the **recurring commitment with slots** (activity series + sign-up + feedback), which maps to events with roles/volunteer slots on our side.
- Per-group configurable "activity types" is the same idea as Hylo's per-group post-type toggles.

### Gaps
- No evidence found of group nesting or cross-group posts in Karrot (searched forum/docs results; absence not proven because `docs.karrot.world/users/` was blocked).
- The group "agreement" feature: a community-cafe note suggests requiring new members to read and accept a group agreement before joining, but I could not confirm that this shipped. (unconfirmed)
- Current (2026) state of "approved" role and thresholds not verified in live docs.

---

## 3. Governance and trust features

### Takeaway
Hylo governs by **written agreements with tracked consent, proposals with quorum and phases, join questions and flag-based moderation**; Karrot governs by **peer-given trust that unlocks permissions, transparency, and (since 2025) mediator-led graduated sanctions** with a group-wide membership review as last resort. Hylo's own roadmap lists "member-led groups" with trust-earned stewardship, converging on Karrot's approach.

### Cited Findings

**Hylo**
- Create-group flow (basics first, advanced later): avatar and banner, name and handle, one-sentence purpose statement (shown on About and in Group Explorer), visibility and access, home view, optional location/geo boundary, post types, Welcome Page, parent groups, agreements, join questions. Guide opens with "What do you want people to actually do here?". — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)
- Join questions: two or three focused questions, avoid yes/no; answers visible to stewards during approval; "Join Requests" menu item carries a badge; approved members aren't re-asked. — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)
- Agreements: plain-language norms, decision protocols, code of conduct; shown on About and presented for consent before participating; consent tracked per agreement; members re-prompted when agreements change. — [Full Feature Spec](https://hylozoic.gitbook.io/hylo/product/full-feature-spec); [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)
- Moderation: any member can flag a post and **must cite the specific agreement violated**; flagged posts blurred for others while under review; members can agree/disagree with the flag; steward queue with badge; all moderation actions logged; moderators can remove content and members and make final decisions on flags. — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)
- Proposals: phases discussion → voting → completed; presets Agree/Disagree, Consent/Block/Abstain, Sense Check, Gradients of Agreement, custom options; adjustable quorum (stewards notified if not met); start/end times (guide suggests at least 48-72 hours for async groups); automatic or manual phase advance; an outcome field that creates a searchable decision record; use cases include ratifying agreements. — [Full Feature Spec](https://hylozoic.gitbook.io/hylo/product/full-feature-spec); [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)
- Funding rounds: five phases (announcement, submissions, discussion, voting, results), manual or scheduled; two voting approaches, "co-budgeting" with real currency and "priority voting" with distributed tokens; submissions can stay hidden until voting; acknowledges 11th Hour Project and FLOAT. The feature spec says Float used Hylo to distribute "over $700,000 USD" in 2025. The docs do not say how money is paid out or whether Hylo holds funds. — [Participatory rounds](https://hylozoic.gitbook.io/hylo/product/participatory-rounds-grantmaking-rfps-and-budgeting); [Full Feature Spec](https://hylozoic.gitbook.io/hylo/product/full-feature-spec)
- Roadmap lists "Member-Led Groups": stewardship roles earned through cumulative trust rather than granted to the group creator, with time-bound, scoped leadership; no date. — [Future Roadmap](https://hylozoic.gitbook.io/hylo/product/product-journey/future-roadmap.md)
- Platform-level issues (harassment, illegal content, threats) go to the Hylo team. — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)

**Karrot**
- Trust system shipped Sept 2018 (post 2018-09-02): any member, including newcomers, can give trust via the profile or member list; reaching the threshold gives "editing permissions" and ends newcomer status. Thresholds scale with active group size: 1 trust for 1-2 active members, 2 for 3-4, 3 for 6+ (no value stated for 5). Design goal: avoid "a closed circle of administrators". Newcomers can write messages, join pickups and give feedback but editing options are hidden. — [Info: Karrot trust system and user levels](https://community.karrot.world/t/info-karrot-trust-system-and-user-levels/108)
- Later proposal PDF adds a third level: newcomer, approved, editor. Approved needs one trust at every group size and lets people join activities open to anyone/approved; only editors can give "approved" trust. A 2021 thread says members "currently" reach editor at 3 carrots and discusses approved at 1 or 2. Treat the PDF as a proposal-stage document. — [PDF via search](https://community.karrot.world/uploads/short-url/toM4Z9QzwutQa5ngBVRLx8Oz1BO.pdf) (unconfirmed); [Applicant trial pickup proposal (2021)](https://community.karrot.world/t/applicant-trial-pickup-proposal/575/34)
- Trial pickups: activities can allow a limited number of trial participants (backend done Feb 2021); granting "approved" was meant to be a manual decision, not strictly tied to trial pickup count. — [Applicant trial pickup proposal](https://community.karrot.world/t/applicant-trial-pickup-proposal/575/34)
- Membership review (manual 2019-03-15, edited to Dec 2022): started by members with editing rights; one week of discussion and anonymous score voting (+2, +1, 0, -1, -2) on three proposals (member stays / is removed / extend discussion); highest total wins; tie or "extend" triggers a second round; no votes or the member leaving ends it with member staying; removal is not a ban (can reapply); all members notified. — [Info: How does the membership review feature work?](https://community.karrot.world/t/info-how-does-the-membership-review-feature-work/254)
- Criticisms of the old "conflict resolution" feature (thread 2022-09-29, replies to 2023-06): too drastic and used only after other steps failed; the name was misleading; group-wide email notifications exposed people; score voting hard to understand; removal can reinforce implicit power or silence people; group punishment can harm more than one admin's decision when rules are unclear. Proposals in the thread: graduated sanctions "drawing on Ostrom's principles", escalating mediation starting with fewer members, anonymous flagging, renaming to "membership review", clear written removal policy as the group's own responsibility. — [Thinking about conflict resolution…](https://community.karrot.world/t/thinking-about-conflict-resolution-and-improving-the-feature-to-remove-users/988)
- Issues and Sanctions (2025): any member can **report** another member; mediators (not the reporter or reported) self-assign; one mediator picks one of five outcomes: comment and close; limit participation in activities at one or more places until a date; temporarily block group access; restrict a role until a date (removes it if held); start a membership review. Membership review can no longer be started directly. The docs page is inconsistent on the group-wide expel discussion (appears in captions, not in the bulleted list). No numeric thresholds or standard durations are given. — [docs.karrot.world/users/sanctions](https://docs.karrot.world/users/sanctions); [Video tutorial, 2025-09-26](https://community.karrot.world/t/video-tutorial-issues-and-sanctions/2407)
- Reception inside the project (Aug 2025): members generally praised the sanctions design; one question whether a one-year block should be possible; FS Lux planned to adopt it. — [Weekly call thread 2025](https://community.karrot.world/t/weekly-call-about-karrot-development-2025/2089/35)
- 2023 grant application framing: removal is "too severe" for many situations; groups asked for softer sanctions such as a one-month timeout; plans for time-limited, scoped and text-based "offline" sanctions "drawing on Ostrom's work on graduated sanctions"; general-purpose polls (configurable, possibly consent-based) were planned (EUR 5,500). In the 2025 call notes, polls were not mentioned. — [NLnet Entrust application thread](https://community.karrot.world/t/application-to-nlnet-entrust-attempt-2/1267)
- Feedback after activities: optional weight and comment; a community-cafe note says the team wants feedback to be able to record no-shows, with consequences short of removal such as a three-month timeout. — [Community Cafe Notes](https://community.karrot.world/t/karrot-community-cafe-notes/750) (unconfirmed implemented)
- Karrot's own organisation (not the product) uses consent decision-making ("no reasoned objection") and a written membership policy dated 2023-10-17. — [Membership policy](https://community.karrot.world/t/membership-policy/1377)

### Inferences
- Both platforms tie moderation to **written rules**: Hylo requires a flag to cite an agreement; Karrot's own forum says groups should write clear removal policies, with the tool as fallback.
- Karrot's evidence is a rare real-world case study of a commons-style removal vote that users found too blunt; the 2025 redesign (single mediator, scoped, time-limited sanctions) is directly reusable as a pattern.
- Trust-threshold-scaled-by-group-size is a cheap alternative to appointed admins; its weakness is bootstrapping in small or new groups (hence 1 trust for 1-2 members).

### Gaps
- Whether Hylo has any shipped graduated sanction beyond remove-content / remove-member; none was found in the docs.
- Karrot application-form details (questions, who may accept) not found; only the 2018 mention of an application process and the gist noting acceptance is member-based with editor-only still open.
- Current Karrot polls status unknown.

---

## 4. Key screens and first-run flows

### Takeaway
Hylo's first run is: sign up (email or Google) → The Commons group explorer or create group → welcome page/guided tour → stream with post-type filters and four layouts; Karrot's is: sign up → find or create group → apply/join → places and activity list with sign-ups. Hylo is wider (many post types, map-first discovery); Karrot is narrower and task-first.

### Cited Findings
- Hylo sign-up via invite email, community invite link or hylo.com/signup (email or Google). With no groups, choose Explore or Create. "The Commons" (globe icon) is the Group Explorer listing only public groups. Open groups: click Join; protected: request and maybe answer Join Questions; private: invitation or Invite Link; a View Link shows the group and allows a request. Short guided tour on first visit (replayable from Help). Landing page is the Welcome Page if set, else the Home View. — [User Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-user-guide)
- Hylo home stream: "All Activity" feed with chat cards summarising recent chat; filter by post type, keyword search, four layouts; cross-group "My Home" → "All My Groups Activity". — [User Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-user-guide)
- Hylo post flow: New or "+" → pick type → "To" field for groups/spaces → media, link preview, location, @mention. Event flow: title, description, start/end with timezone, physical/virtual/both, meeting link field; RSVP attending/maybe; calendar export; "live" badge; appears in stream, calendar and map. — [User Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-user-guide); [Full Feature Spec](https://hylozoic.gitbook.io/hylo/product/full-feature-spec)
- Hylo map: dot colours (discussions blue, requests purple, offers green, events red, members pink, groups grey); Features toggle; long-press to create a post at a spot; save a view to be notified of new activity in that area. — [User Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-user-guide)
- Hylo notifications: per group choose all posts and chats / important only (announcements, mentions) / none; delivery by push, email or digest (daily, weekly, off); follow/unfollow single posts. — [User Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-user-guide)
- Hylo "Quick setup order" for stewards: intended member actions → identity/visibility/access/home view → post types and focused menu with Welcome Page → agreements and join questions → description, skills, location → roles → spaces/child groups → proposals and moderation. — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)
- Karrot 2017 walkthrough: Signup (name, email, password) → Join, then create or find a group → Create a store → add one-time or recurring pickups → History screen shows recent activity → Members list with profiles. — [Karrot blog walkthrough](https://blog.karrot.world/2017/05/11/walkthrough.html)
- Karrot notifications go by Android app, email and browser push; optional summary emails; reply-by-email to the wall. — [Codeberg README](https://codeberg.org/karrot/karrot-frontend); [What is Karrot?](https://community.karrot.world/t/what-is-karrot/64)

### Inferences
- Hylo's "what do you want people to actually do here?" prompt plus per-group menu curation addresses the blank-site problem; per-group home view and welcome page are worth borrowing.
- "Requiring cited agreement on a flag" is a one-field UI pattern that connects moderation to rules.

### Gaps
- Karrot's current (2026) sign-up/apply screens were not fetched (docs 403); the walkthrough is 2017. Screens were not observed directly in a browser for either product, only read from docs.
- Hylo home stream and mobile screenshots not examined.

---

## 5. Adoption, funding, licence, stack, API, self-hosting, mobile

### Takeaway
Hylo: Apache-2.0, Node/React monorepo, run by Terran Collective with donations/grants, "well over 100 active groups" per its own FAQ (date unclear), native iOS/Android apps, API access only planned as a paid tier, no self-hosting docs. Karrot: free software, Django + Vue/Quasar, small EU-grant-funded volunteer team, tens of groups and low thousands of monthly users (2023), documented self-hosting, Android app plus PWA.

### Cited Findings

**Hylo**
- Licence Apache-2.0; monorepo `Hylozoic/hylo` (default branch `dev`) merging legacy hylo-node (backend), hylo-evo (web), HyloReactNative (mobile), hylo-shared; Nx, Node, Yarn Berry, React and React Native, Heroku deploy files, CircleCI/Bitrise; 20,554 commits. The fetched page showed 35 stars and 14 forks and no releases, which looks low for a project this size (unconfirmed mirror/accuracy). — [GitHub Hylozoic/hylo](https://github.com/Hylozoic/hylo)
- Backend exposes a GraphQL API (types Community, Post, Person) per an archived fork's README; no public endpoint or auth docs found. — [camplight/hylo-node mirror](https://github-users.yhajoua.workers.dev/camplight/hylo-node) (secondary)
- Terran Collective took stewardship of Hylo in March 2020 and plans to move Hylo toward a platform cooperative. — [Terran Collective on Medium](https://medium.com/terran-collective/co-create-hylo-with-terran-collective-f500bfed6011) (via search snippet; page itself returned 403)
- hylo.com (2026): "commons-owned platform", built by Terran Collective, Apache 2.0, "community-governed and funded by its users, with no ads", 800+ individual contributors, support from 18+ organisations, a 2026 Pizzigati Prize from NTEN; featured groups with counts: Planetary Health Alliance 5,280, Zebras Unite Global 925, Bioregional Commons 410, Bay Delta Bioregion 234, otherWise 164, Work That Reconnects Network 75; no total user count. — [hylo.com](https://hylo.com) (the Pizzigati claim could not be corroborated by search)
- Docs/FAQ: "in beta", live on web, iOS and Android, "well over 100 active groups", English and Spanish; core functions stay free; funded by donations, foundation grants, paid partnerships; long-term plan for premium features and a share of paid group memberships and courses; federation not offered but "would be possible" in future; users can delete accounts in Settings. — [Hylo FAQ](https://hylozoic.gitbook.io/hylo/about/faq.md) (page undated, may predate the hylo.com counts)
- Open Collective: fiscal host Empowerment Works; total raised $93,909; 114 contributors; estimated annual budget $9,120 (open-collective figure only, not Hylo's real budget); 700+ person open-source community. — [Open Collective Hylo](https://opencollective.com/hylo)
- Roadmap: Hylo Pro (API access, storage, video, $60/month per group) and Hylo Whitelabel ($100/month dedicated deployment) "Summer 2026"; Ecosystem Interoperability (federation via AT Protocol and other standards, shared identity, portable communities) and Hylo Local (Holochain peer-to-peer) with no date. Timelines described as estimates. Whether the Summer 2026 launches happened was not verified. — [Future Roadmap](https://hylozoic.gitbook.io/hylo/product/product-journey/future-roadmap.md)
- Partners: OpenTEAM (about 250 individuals, 45+ member organisations, 15 farm networks), Holo (Holochain makers), Planetary Health Alliance (220+ member organisations). Team named on docs: Tibet Sprague, Clare Politano, Aaron Brodeur, Krisha Subramanian, Tom Watson. — [Hylo docs home](https://hylozoic.gitbook.io/hylo)
- Note: an unrelated Solana stablecoin protocol is also called "Hylo"; ignore it. — [search results](https://tech.eu/tag/hylo/)

**Karrot**
- Free open-source tool for grassroots groups coordinating face-to-face activities; features: place info, activity scheduling, feedback, team chats, score-based conflict voting, notifications. Frontend Vue + Quasar + Vite (vue-query), backend Django + DRF in a separate repo, Docker, Woodpecker CI, Transifex translations. Repo moved from GitHub (archived 2024-05-20) to Codeberg. Cordova (Android) and PWA source in repo; notifications via Android app, email, browser push. Repo has an AI policy that refuses generative-AI contributions. Licence file present but type not stated by the page. — [Codeberg karrot-frontend](https://codeberg.org/karrot/karrot-frontend); [archived GitHub repo](https://github.com/karrot-dev/karrot-frontend)
- Self-hosting: "python + postgres + redis app using environment variables"; a Co-op Cloud recipe exists; prebuilt builds at download.karrot.world; karrot.world is the main instance; the 2025 call notes mention a separate Luxembourg instance with 608 users (July 2025). — [Entrust application thread (2023-10-11)](https://community.karrot.world/t/application-to-nlnet-entrust-attempt-2/1267); [Weekly call thread 2025](https://community.karrot.world/t/weekly-call-about-karrot-development-2025/2089/35)
- Usage: "30-40 groups and around 1300 people on a monthly basis", smaller groups 5-10 members, some over 200 (2023-07-31). An earlier 35C3 talk (2018) said 16 active groups in 9 countries, 500 active users, about 50 pickups per day. No current (2026) platform-wide count found. — [Entrust application thread](https://community.karrot.world/t/application-to-nlnet-entrust-attempt-2/1267); [35C3 slides](https://bork.cs.fau.de/pub/CCC/35C3/slides-pdf/35c3-9882-the_foodsaving_grassroots_movement.pdf)
- Funding: NLnet NGI0 Discovery (2022), NGI0 Entrust (2023, requested EUR 17,500: roles 6,500, polls 5,500, sanctions 5,500; grant period Oct 2023 to Oct 2025), Karrot-UX grant starting 2026-06, plus Liberapay donations; a presentation lists underfunding and an understaffed team of 4-5 as fragilities; the team described itself as five regular contributors. — [NLnet Karrot-customroles](https://nlnet.nl/project/Karrot-customroles/); [NLnet Karrot-UX](https://nlnet.nl/project/Karrot-UX/); [Codeberg README](https://codeberg.org/karrot/karrot-frontend); [search result summarising slides](https://apc.org/node/40628)
- Karrot describes itself as an "open source political project 'designed with' rather than 'for'" the groups using it (search-result summary of project documents). — [NLnet Karrot-customroles](https://nlnet.nl/project/Karrot-customroles/) (description of trust-based role system with "no all-powerful group admins")

### Inferences
- Both are small, grant/donation-dependent teams; Karrot's free, forkable, easy-to-self-host stack and Hylo's single hosted commons plus white-label paid tier show two sustainability models. Neither supports federation today.
- Hylo's "protected" visibility (visible to members of related groups) is a primitive form of cross-group trust boundary that could map to federation between sites.

### Gaps
- Hylo user count, group count and growth: none published; "well over 100" is the only group figure and is undated.
- Hylo API and self-hosting: not documented publicly in what was fetched.
- Karrot licence type (likely AGPL, not confirmed in fetched pages) and current 2026 usage.
- Karrot Android/iOS store details not fetched.

---

## 6. What users praise and complain about

### Takeaway
Direct user reviews of either product are scarce. The best evidence is a peer-reviewed study of Karrot communities and the Karrot forum; for Hylo there is essentially only vendor claims and one aggregator listing.

### Cited Findings
- Academic paper: Ntouros, Vlachokyriakos, Engelbutzeder, "More than Foodsaving Machines: Insights from Communities Fighting Food Waste in the Digital Age", Interacting with Computers 37(4), 266-281 (online 2024-10-02). Karrot supports some community processes but does not fully meet needs, so communities adapt it and combine it with commercial off-the-shelf tools; discusses interoperability; proposes "Community-Supported Software". Based on abstract and metadata only. — [Crossref record](https://api.crossref.org/works/10.1093%2FIWC%2FIWAE043)
- Karrot strengths cited by the project: transparency of members' actions, self-assignment of tasks, trust-based roles without all-powerful admins. — [NLnet Karrot-customroles](https://nlnet.nl/project/Karrot-customroles/)
- Karrot weaknesses visible in public records: conflict-resolution feature criticised (see section 3); NLnet UX grant exists because navigation/UX needs improvement, public sign-ups to activities are missing, and self-hosting needs white-labelling; 2025 accessibility issue (red text on brown hard for colour-blind users) raised and fixed; Redis downtime in Oct 2025. — [NLnet Karrot-UX](https://nlnet.nl/project/Karrot-UX/); [Weekly call thread 2025](https://community.karrot.world/t/weekly-call-about-karrot-development-2025/2089/35)
- Hylo: one aggregator lists intuitive interface, customizability, engagement and collaboration tools as pros, and steep learning curve, limited custom development, no native video calling and an "initially overwhelming" feel as cons (listing claims, no user reviews shown); another review site gives 3.8/5 (single affiliate-linked review) and says growth depends on network organisers rather than platform discovery. — [sugggest.com](https://sugggest.com/software/hylo); [creatoreconomytools.com](https://creatoreconomytools.com/tool/hylo)
- Hylo docs themselves advise stewards to keep menus focused and answer join requests promptly, implying overwhelm and stalled requests as known failure modes. — [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide)

### Inferences
- Both platforms risk "too many features for a small group" (Hylo) or "too narrow, so groups bolt on other tools" (Karrot). Curated defaults plus opt-in modules, as in Hylo's per-group post-type toggles and menu, mitigates this.

### Gaps
- No Reddit, app-store or forum complaint threads about Hylo were found; App Store listing text is vendor-written. No direct end-user quotes on either platform beyond Karrot forum threads.

---

## 7. Ostrom's eight principles mapped to what each platform ships

### Takeaway
Hylo ships the **boundary, collective-choice, monitoring-by-flag and nesting** machinery most completely; Karrot ships the **graduated sanctions, mediated conflict handling and trust-based role** pieces most completely. Neither implements Ostrom's proportional cost/benefit rule or a federation layer. "Shipped" below is based on documentation, not hands-on testing.

### Cited Findings (table)

| Ostrom principle | Hylo (what is documented as shipped) | Karrot (what is documented as shipped) |
|---|---|---|
| 1. Clear boundaries (who is in, what is shared) | Visibility (public/protected/private) and access (open/by request/invite) per group and per space; join questions; Invite and View links; agreements consented to before participating; optional geo boundary. [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide) | Group membership by application process (2018 description) and optional group password at creation (2017); roles newcomer/approved/editor gate what a member may do; place-level participation limits via sanctions. [What is Karrot?](https://community.karrot.world/t/what-is-karrot/64); [walkthrough](https://blog.karrot.world/2017/05/11/walkthrough.html); [sanctions](https://docs.karrot.world/users/sanctions) |
| 2. Congruence with local conditions; costs and benefits proportional | Per-group post types, menu, home view, notification settings; custom roles and responsibilities; location/skills prompts. No proportional contribution/benefit mechanism found. [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide) | Per-group activity types, place settings, slots by participant type, trust thresholds that scale with active group size. No cost/benefit accounting found beyond feedback. [activity types](https://community.karrot.world/t/what-are-activity-types-in-karrot/563); [trust post](https://community.karrot.world/t/info-karrot-trust-system-and-user-levels/108) |
| 3. Collective-choice arrangements (those affected can change the rules) | Proposals (consent, polls, gradients), quorum, phases, outcome record; agreements re-consented on change; funding rounds with co-budgeting or priority voting. [Full Feature Spec](https://hylozoic.gitbook.io/hylo/product/full-feature-spec) | Members with editor status change group settings; general polls were planned in 2023 but no shipped poll found; the group-wide membership review is a collective vote on one question. [Entrust thread](https://community.karrot.world/t/application-to-nlnet-entrust-attempt-2/1267) |
| 4. Monitoring (by or accountable to members) | Any member can flag a post citing the agreement; flagged content blurred; moderation queue and log; completed proposals show tallies and quorum. [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide) | "Full transparency of members' actions": history log of who did what; post-activity feedback (weight/comment, possible no-show recording); any member can report another. [NLnet](https://nlnet.nl/project/Karrot-customroles/); [What is Karrot?](https://community.karrot.world/t/what-is-karrot/64); [sanctions](https://docs.karrot.world/users/sanctions) |
| 5. Graduated sanctions | Remove content, remove member; flag outcome decided by moderators. No intermediate ladder found in docs. [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide) | Explicit ladder via mediator: comment and close, limit activity participation (scoped to places, time-limited), temporary block, restrict role (time-limited), then membership review. Built after citing Ostrom; shipped 2025. [sanctions](https://docs.karrot.world/users/sanctions); [Entrust thread](https://community.karrot.world/t/application-to-nlnet-entrust-attempt-2/1267) |
| 6. Conflict-resolution mechanisms | Flag review with member agree/disagree on the flag, steward queue; platform team handles harassment/illegal content. No mediation role found. [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide) | Mediator role handling reports; membership review (score vote, one week, three options); forum thread asks for escalating mediation starting with fewer people. [video tutorial](https://community.karrot.world/t/video-tutorial-issues-and-sanctions/2407); [review manual](https://community.karrot.world/t/info-how-does-the-membership-review-feature-work/254) |
| 7. Minimal recognition of rights to organise | Anyone can create a group; group-level stewards hold authority; Hylo Commons listing needs staff approval (public groups only). Platform terms not reviewed. [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide) | Anyone can create a group on karrot.world; groups may host their own instance (Co-op Cloud recipe); no all-powerful admins by design. [Entrust thread](https://community.karrot.world/t/application-to-nlnet-entrust-attempt-2/1267) |
| 8. Nested enterprises | Child groups nested to any depth, peer groups, spaces, cross-posting, network map; parent/child permission rules (admins link, members request). Federation across servers is roadmap only. [Steward Guide](https://hylozoic.gitbook.io/hylo/guides/hylo-steward-guide); [roadmap](https://hylozoic.gitbook.io/hylo/product/product-journey/future-roadmap.md) | No nesting found; cross-group structure is by separate instances or separate groups on one server. (absence not proven; docs were blocked) |

### Inferences
- Combining Hylo's boundary/agreement/nesting machinery with Karrot's trust-earned roles and mediator-led graduated sanctions would cover the full list; each platform leaves the other's weak principle open.
- The most reusable concrete patterns: (1) flag must cite an agreement; (2) consent tracked per agreement with re-consent on change; (3) trust threshold that scales with active group size; (4) sanctions scoped to a place/role and ending on a date; (5) mediator is a self-assignable role excluded when party to the issue; (6) spaces vs child groups; (7) decision outcome field as a searchable record.

### Gaps
- Ostrom principle 7 and 2 are weakly documented for both; I did not inspect either platform's terms of service or contribution accounting.
- No source rates how well any of these features work in practice, other than Karrot's forum critique of the old removal vote.
