# LocalNodes landing page (localnodes.xyz)

**Status:** Live, pre-launch. Published on Tom's go-ahead to publish, 2026-11-06: `localnodes-onboarding` PR #9, squash-merged as be22ff3 (head d633128). Sections 2 to 5 record the page as published. The first version (PR #8, card 8, approved by Tom 2026-11-06) and the "D-16 as revised" Coming-badge version are in git history.

**Pre-launch (Tom, 2026-11-06):** LocalNodes launches only when funds and votes are complete. Until then:
- The page describes the finished product in the present tense. It has no per-feature "Coming" or "Test network" chips and no rung wording.
- One honest statement, **"Launching soon. See the demo or get early access."**, sits at the top of the hero and again in the closing section. Each element carries `data-prelaunch`.
- The paid sign-up flow stays in the code but is closed behind `NUXT_LAUNCH_OPEN`, which is closed by default:
  - `/onboarding`, `/success` and `/cancel` redirect to `/#early-access`, on the server and on client navigation.
  - create-checkout, check-subdomain, provision-status and provision-callback return 404.
  - The Stripe webhook still verifies signatures, then answers 200 to a valid event and acts on nothing.
- An early-access form takes the sign-ups instead (section 3.9).
- **Still banned:** invented numbers or stats, testimonials, customer or community names presented as customers, prices, and false technology or licence claims. The voice and product rules also stay (PLACE-01, AI-advisory, voice, and "Building a Second Brain").
- **Claims check:** the build fails without a visible pre-launch statement (section 6). A statement in a comment, template or `<title>`, or hidden in any way, doesn't count.
- **Production check after merge** (orchestrator, 2026-11-06), all passed:
  - `/onboarding` returns 302 to `/#early-access`;
  - POST create-checkout returns 404;
  - provision-status returns 404;
  - a test contact reached the "LocalNodes early access" Resend segment with both properties, and was then deleted.

**Rules this page follows:**
- Buyer words (co-ops, guilds, DAOs, land trusts) appear in "Who it's for", the examples and the early-access form's group kinds. The form is a pre-launch interest form on the landing page, so D-14 applies, not D-05 (orchestrator ruling, 2026-11-06). The frame words (Network Nations, commons) stay off the page (D-14; Tom, card 9).
- "Second brain" describes the library inside the page, never as the headline. "Building a Second Brain" is someone else's book and course title, and the claims check bans it.
- Voice: BRAND.md section 3 (plain, warm, second person, sentence case, no system or crypto words).

## 1. Sources

**Borrowed from Tom's earlier page** (`~/Code/localnodes-landing-claude/index.html`, read only, D-15). Structure and ethos, nothing else:

| What | Earlier page (exact words) | How the draft uses it |
|------|---------------------------|------------------------|
| The line | "Fund What Matters. Decide Together." / "Own the Infrastructure." (title case, split over two lines) | Kept in sentence case as **"Fund what matters. Decide together. Own the infrastructure."**, as the heading of "What's built, what's next", next to the features that make each part true or say when they're coming |
| The problem framing | "The Problem" / "Communities Are Getting a Bad Deal" with a "How It Usually Works" / "How It Could Work" contrast | Kept as "Communities are getting a bad deal", with the two-column contrast, minus its stats and its third-party fee figure |
| The example groups | "See It In Action", tabs for Climate Coalition, Housing Co-op, Mutual Aid Network, Open Source Collective, each with what the group would do | Kept as the idea: a few example groups, each described by what it would do. New examples match the first buyers (section 4). Each is labelled "Example" |
| How it works | "Form Your Group", "Configure Your Tools", "Start Coordinating" | Kept as three short steps, rewritten to match the real sign-up flow |
| "Under the Hood" and "Fully open source. Run your own node." | Technology list and an open-source line | Kept as a short "Open source" section, with the true licences and only the technology we actually use |

**None of the earlier page's claims are borrowed.** Its testimonials, its "Communities Already Building" list, its stats, its "Security audited", IPFS, "Local LLMs" and MIT lines, and its feature claims for things not yet built are all left out. Section 6 lists each one so the build check can prove they never ship.

**Also read:** today's page at `localnodes-onboarding` `origin/main` (`c7f35e1`, after PR #5's demo labels and hidden price, PR #6's token mirror and PR #7's AGPL licence). Section 7 audits it.

## 2. Section order

As published, 2026-11-06 (the PR #8 order, approved by Tom on card 8, with the closing section now holding the early-access form):

1. Hero: the pre-launch statement, the headline, the subline, two buttons, the typing search box
2. The problem: "Communities are getting a bad deal"
3. Who it's for: co-ops, guilds and DAOs, land trusts
4. What you get: the library (the "second brain" line and the trust point), sharing, the community site
5. Fund what matters: the heading, the explanation, the feature list, then the governance line as a closing pull-quote
6. See it in action: five example groups, then the demo sites, labelled demos
7. How it works: three steps
8. Open source: the two licences, the code links
9. Early access: the pre-launch statement again, the form, the privacy note

The section 1 sources table describes the first draft; its structure carried through to this order.

## 3. Copy (as published, 2026-11-06)

Square brackets mark a link target, not visible text.

**Look** (card 7): the page is light, with two dark bands, the hero and "Fund what matters". The header shows the LocalNodes lock-up, reversed on the hero band. Header button: **Get early access** [/#early-access]. Band colours: BRAND.md section 5. The token source (22.1-03) moves the page from teal to palette B.

### 3.1 Hero

- **Pre-launch statement** (`data-prelaunch`, a bordered label above the headline): **Launching soon.** [See the demo](#see-it-in-action) or [get early access](#early-access).
- **h1** (Tom's pick, 2026-11-06): Where your community thinks, decides and funds together.
- **Subline** (option A, approved by Tom, 2026-11-06; it leads with the social side, Open Social underneath): Share posts, events and conversations, keep a library every member can ask, run a group fund, and vote on what happens next.
  - Not chosen: B, "Post, plan events and talk things through, then ask your shared library, run a group fund and vote on what to do." C, "Your community's posts, events and conversations, a library any member can ask, a group fund, and votes that carry out what members decide."
- **Primary button:** Get early access [#early-access]
- **Secondary button:** See the demo [#see-it-in-action]
- **Page title:** "LocalNodes: where your community thinks, decides and funds together".
- **Meta description:** the subline plus "Launching soon."
- **Typing search box**, labelled "Example answers from a demo library": a picture of the library, not a live search. Every answer cites the page it came from, and every answer comes from a page a community wrote (Tom, 2026-11-06). Under `prefers-reduced-motion` it shows question 1, still.
  1. "What did we decide about the roof repair?" → "Members agreed to get three quotes before the spring meeting." **[1] Meeting notes, 12 March**
  2. "Can members bring guests to work days?" → "Yes. Members sign their guests in at the front table." **[1] Member handbook**
  3. "Where do our bylaws say how votes work?" → "Section 4: a vote passes with a majority of members present." **[1] Bylaws**
  4. "Draft a proposal to buy shared garden tools." → "Here's a draft from last month's tool list, for you to check and submit to a vote." **[1] Work day notes, October**
  5. "Which projects in our network need funding right now?" → "Two groups have posted what they need: the seed library and the repair café." **[1] Seed library page · [2] Repair café page**
  6. "How did another community structure its governance?" → "Their public bylaws give each working group a small budget and one vote at the general meeting." **[1] Another community's public bylaws**

  Answers 4 to 6 were approved by Tom on 2026-11-06. Q6 is cross-community federation (Phase 36, after launch); the orchestrator raised that with Tom alongside the approval.

### 3.2 The problem

- **Heading:** Communities are getting a bad deal
- **Intro:** Your group's knowledge is spread across chat threads, shared drives and someone's inbox. The money sits in one person's account. And the tools you rely on belong to someone else, who can change the rules whenever they like.
- **Two columns** (no chips):

| How it usually works | How it could work |
|----------------------|-------------------|
| Documents scattered across apps nobody fully controls | One library your members can search and ask |
| Answers from memory, or from whoever replies first | Answers that point to the page they came from |
| One person holds the money and the passwords | A group fund that several members must approve |
| Decisions made by whoever shows up | Decisions your members make by vote, with a public record |
| Your community lives on someone else's platform | Open source software on your community's own site |

### 3.3 Who it's for

- **Heading:** Who it's for
- **Intro:** Groups that hold something in common and run it together.
- **Three cards:**
  - **Co-ops.** Housing, food, energy or worker co-ops: keep your bylaws, minutes and policies in one place members can ask about, and run your shared money and votes the same way.
  - **Guilds and DAOs.** Online guilds and DAOs that already make decisions together: a library for your proposals, docs and history, connected to the shared accounts and voting you already use, nothing redeployed.
  - **Land trusts.** Community land trusts and watershed groups: one home for deeds, plans, surveys and meeting notes, for the people who steward the land together.
- **One line under the cards:** Any group that shares a purpose is welcome, online or in one place.

### 3.4 What you get

- **Heading:** What you get
- **Library line:** Your library is your community's second brain: every document, minute and decision in one place, ready for any member to ask.
- **Trust point:** Every answer shows the page it came from.
- **Items:**
  - **Share what's happening.** Posts, events, groups and conversations in one activity stream your members follow. (Added for the social side, orchestrator for Tom, 2026-11-06.)
  - **Ask your library a question.** Ask the AI assistant and it answers from your group's pages, with numbered sources that link to each one.
  - **Bring in many files at once.** Upload a batch of your group's documents or import web pages, and each becomes a page members can search and ask about.
  - **Answers that respect who can see what.** A member's answers draw only on pages that member is allowed to see. Private group pages stay private.
  - **Your community's own site, hosted for you.** Groups, events, topics and member profiles on your own address, yourname.localnodes.xyz. We run it and keep it updated.
  - **Search that finds what you mean.** Keyword search and meaning-based search work together.

### 3.5 Fund what matters

- **Heading:** Fund what matters. Decide together. Own the infrastructure.
- **Look:** the page's second dark band.
- **Intro:** LocalNodes keeps your group's shared money and decisions alongside its library: members see the fund, vote on proposals and keep a public record of what was decided.
- **List** (no chips; the rung in brackets is internal and isn't on the page):
  - **See your group fund.** Link the group's shared account and see its real balances and who approves payments. (rung 1)
  - **Decide together.** Proposals and votes by your group's members, and a passed proposal carried out through the group fund. (rung 2)
  - **Rules only your members can change.** Voting settings change only after a passed vote. (rung 2)
  - **Credit for the work people do.** A public record of members' contributions. (rung 2)
  - **Fair moderation and a way to settle disputes.** Every step has an end date and an appeal, and disputes go to a panel of members. (rung 2)
  - **Leave whenever you want.** Export everything and move your site. (rung 2)
  - **No fees for members.** Members never pay network fees to vote or approve; the community covers them. (with the group fund)
- **Closing pull-quote** (Tom's pan.archi line, card T; small, italic, unattributed): *Governance should adapt to people, not people to governance.*

### 3.6 See it in action

- **Heading:** See it in action
- **Intro:** Here's how a few kinds of groups would use it. These are examples, not customers.
- **Example cards:** the five example groups in section 4, each labelled "Example".
- **Demo sites** (subheading "Try a demo site"): "These are demo sites with sample content, so you can see a LocalNodes community before launch."
  - **Cascadia (demo)**: "Demo: a sample community site with groups, events and an AI assistant." [https://cascadia.localnodes.xyz]
  - **Boulder (demo)**: "Demo: a sample community site with groups, events and an AI assistant." [https://boulder.localnodes.xyz]

### 3.7 How it works

- **Heading:** How it works
- **Steps:**
  1. **Name your community.** Pick a name and an address: yourname.localnodes.xyz.
  2. **Check out.** Pick your plan at checkout. You see the price before you pay.
  3. **Bring in your documents.** Your site is usually ready in about four minutes. Then add your group's files and invite your members.
- These steps describe the flow as it works once the launch opens. The flow itself is closed until then.

### 3.8 Open source

- **Heading:** Open source
- **Copy:** LocalNodes is open source (GPL and AGPL). The community software is GPL-2.0-or-later and the sign-up app is AGPL-3.0-or-later. Read the code, run it yourself, or let us host it for you.
- **Links:** "Community software on GitHub" [https://github.com/LocalNodes/os-knowledge-garden], "Sign-up app on GitHub" [https://github.com/LocalNodes/localnodes-onboarding]
- **Built on** (one line): Open Social and Drupal, Nuxt, and Google's Gemini for the AI assistant.

### 3.9 Early access, privacy and footer

- **Heading:** Give your community a home base
- **Pre-launch statement** (`data-prelaunch`, repeated): **Launching soon.** [See the demo](#see-it-in-action) or [get early access](#early-access).
- **Form** (posts to `/api/early-access`, which adds a Resend contact to the "LocalNodes early access" segment):
  - Email (required).
  - Community name (optional).
  - "What kind of group?" (optional): Co-op, Online guild or DAO, Land trust, Neighborhood or tenant group, Mutual aid network, User group or meetup, Network of groups, Something else. Tom added the neighborhood and mutual aid options on 2026-11-06.
  - A hidden honeypot field.
  - Button: **Get early access**.
  - Confirmation: "Thanks. We'll email you when LocalNodes launches."
- **Note under the form** (approved by Tom, 2026-11-06): We keep your email, and your community's name and kind of group if you give them, only to send you launch news. Every email has an unsubscribe link, so you can leave the list any time. [How we handle your details](#privacy).
- **Privacy section** (`#privacy`, heading "Privacy"; approved by Tom, 2026-11-06):
  - **What we keep:** your email address, and your community's name and kind of group if you give them.
  - **Why:** only to send you news about the LocalNodes launch and early access. We don't sell it or share it with anyone for marketing.
  - **Where:** on our list at Resend, the email service we use to send launch news.
  - **Spam protection:** we keep a scrambled form of your IP address for one hour, to limit repeated sign-ups. Never your email.
  - **Leaving the list:** every email has an unsubscribe link. Use it any time and we stop writing to you.
- **Standing rule:** every mail to this list carries an unsubscribe link. Resend doesn't add one by itself: each broadcast needs its Unsubscribe Footer, or `{{{RESEND_UNSUBSCRIBE_URL}}}` as a link.
- **Footer line:** Home base for communities that run things together.
- **Footer links:** Cascadia demo, Code on GitHub, Privacy [/#privacy], Get early access [/#early-access].
- **Footer bottom:** © ‹year› LocalNodes. Open source (GPL and AGPL).

### 3.10 Copy changes of 2026-11-11 (positioning)

Tom's positioning ruling of 2026-11-09, with the orchestrator's correction of 2026-11-11 (connecting an existing DAO, Phase 31, is parked). Published in localnodes-onboarding `1ffdc21`; `tests/unit/homepage-copy.test.ts` holds the wording. Where this section and 3.1, 3.3, 3.6 or section 4 differ, this section is the page.

- **Hero subline (replaces 3.1's):** A shared memory with an assistant that knows your group's history, a shared fund, and a fair way to decide how it's spent. Your community owns it, not a platform.
  - The meta description is this subline plus "Launching soon."
- **"Who it's for" (replaces 3.3's three cards), four cards in this order:**
  - **Neighborhoods and civic groups.** Neighborhood associations, tenant groups and civic clubs keep their minutes and decisions where anyone can ask "what did we decide about the garden?", run a mutual aid fund, and vote together.
  - **Pop-up villages and gatherings.** Pop-up villages, residencies and conferences keep their talks, notes and decisions, a shared fund for projects, and a way to decide, during the gathering and after everyone goes home.
  - **Co-ops and land trusts.** Housing, food and worker co-ops, land trusts and watershed groups keep bylaws, minutes, deeds and plans in one searchable place, and run shared money and votes there too.
  - **Guilds and DAOs.** Online guilds and DAOs that already make decisions together: a library for your proposals, docs and history, with a shared fund and votes alongside.
  - The intro and the line under the cards are unchanged.
- **"See it in action" (order and one new example; section 4's other texts stand):** a neighborhood association, a pop-up village, a housing co-op, an online guild, a land trust, a bioregional network.
  - **A pop-up village (new).** Residents share talks and session notes as they happen, ask the assistant what was decided last week, pool a fund for village projects, and keep all of it (knowledge, money and votes) when the village ends.
  - **An online guild, second sentence (changed).** Was: "Connects the shared account and voting it already uses, nothing redeployed, and records members' contributions." Now: "Runs a shared fund and votes alongside, and records members' contributions."
- **"Fund what matters" (3.5), one item removed:** "Bring what you already have. Connect an existing shared account, roles or voting space, nothing redeployed." is gone (orchestrator, 2026-11-11: a page may only promise what ships before launch, and the connection is parked with Phase 31). The list has seven items.

## 4. Example groups

As published, 2026-11-06. Each card is labelled "Example" and describes what the group does with the finished product; none is a real customer, and none uses a place name. The original card 8 list (Tom, 2026-11-06) had a Drupal user group. Tom dropped it as too niche on 2026-11-06 and replaced it with a neighborhood association. He also rewrote the bioregional network so it says what makes it bioregional.

| Example | What it does (present tense, finished product) | Internal: rungs behind it |
|---------|-------------------------------------------------|---------------------------|
| **A housing co-op** | Keeps its bylaws, house rules, minutes and maintenance records in its library; members ask "When was the roof last inspected?" and get the answer with the minutes it came from. Sees its repair fund's balance and who approves spending, and votes on a major repair, then carries out the payment once it passes. | Library today; fund rung 1; vote and payment rung 2 |
| **An online guild** | Keeps its handbook, past proposals and project write-ups in one place new members can ask about. Connects the shared account and voting it already uses, nothing redeployed, and records members' contributions. | Library today; connect and contributions rung 2 |
| **A land trust** | Holds deeds, stewardship plans, surveys and meeting notes, private to its stewards where it needs to be. Votes on land-use decisions with a public record, and settles disagreements through a member panel. | Library today; private pages with Phase 22; votes and panel rung 2 |
| **A neighborhood association** (Tom, 2026-11-06) | Shares news and events as posts on its own site instead of a social media group, and keeps its minutes and bylaws where members can ask "When is the next block cleanup?" and get the answer with the minutes it came from. Collects dues or runs a mutual aid fund that several members approve, and votes on which neighborhood projects to take on. | Posts, events and library today; fund rung 1; votes rung 2 |
| **A bioregional network** (text by Tom, 2026-11-06) | Watershed councils, farms and restoration crews across one bioregion each run a group on one site. They share a library of land plans, water data and seasonal calendars while keeping private pages private, pool a fund for restoration projects, and hold network-wide votes with one vote per member group. | Groups and library today; private pages with Phase 22; pooled fund rung 1; one vote per member group rung 2 (Phase 28) |

## 5. Claims inventory

Pre-launch (Tom, 2026-11-06): the page describes the finished product, so this inventory doesn't drive any chip. It is the internal record of where each feature stands. Before LocalNodes launches (`NUXT_LAUNCH_OPEN=true`), every row must be "Live", or be cut from the page. The claims check enforces the pre-launch statement and the bans, not this table.

| Feature on the page | Section | Proof | Where it stands (2026-11-06) |
|---------------------|---------|-------|------------------------------|
| Posts, events, groups, conversations, member profiles, topics | 3.1, 3.4, 4 | Open Social 13 on every LocalNodes site; v1.0 milestone audit | Live (demos) |
| A library members can search and ask; answers cite their page | 3.1, 3.2, 3.4 | v1.0 group assistant with numbered sources (cascadia and boulder demos, checked 2026-11-06); Phase 22 hardens citations (22-27) | Live (demos) |
| Keyword and meaning-based search together | 3.4 | v1.0 hybrid search (Solr plus vector search) | Live (demos) |
| Your own address, hosted and kept updated | 3.4, 3.7 | v2.0 Phases 13 and 15; Coolify and the CI image pipeline | Live (provisioning closed until launch) |
| Bring in many files at once | 3.4 | Phase 22 criterion 1 (22-13, 22-14) | Built, not yet deployed to the demos (live check 22-26) |
| Answers that respect who can see what; private pages stay private | 3.4, 4 | Phase 22 criterion 3 (22-09, 22-12, 22-16) | Built, not yet deployed to the demos (live check 22-27) |
| A group fund several members approve; see balances and approvers | 3.1, 3.2, 3.5, 4 | ROADMAP Phase 21 (rung 1); browser deploy, sign and execute work on the test network (Sepolia) | On the test network; not on sign-up sites yet |
| Proposals and votes, a passed proposal carried out through the fund | 3.1, 3.2, 3.5, 4 | ROADMAP Phase 25 (rung 2) | Coming (rung 2) |
| Rules only members can change | 3.5 | ROADMAP Phase 26 (rung 2) | Coming (rung 2) |
| Credit for the work people do | 3.5, 4 | ROADMAP Phase 27 (rung 2) | Coming (rung 2) |
| Moderation with end dates and appeals; a member panel for disputes | 3.5, 4 | ROADMAP Phases 29 and 30 (rung 2) | Coming (rung 2) |
| Connect an existing shared account, roles or voting space | none (was 3.3, 3.5, 4) | ROADMAP Phase 31 (rung 2), parked 2026-11-11 | Cut from the page (2026-11-11; see 3.10) |
| Export everything and move your site | 3.5 | ROADMAP Phase 32 (rung 2) | Coming (rung 2) |
| One vote per member group | 4 | ROADMAP Phase 28 (rung 2) | Coming (rung 2) |
| Members never pay network fees | 3.5 | v4.0 gas rule ("No member ever pays gas"), with Phases 21 and 25 | With the group fund |
| Hero Q4: the assistant drafts a proposal from the group's notes | 3.1 | ROADMAP Phase 21.1, criterion 4 (rung 1) | Coming (rung 1) |
| Hero Q5: groups post what they need; the assistant cites those pages | 3.1 | Posting pages is live; the funding funnel is `.planning/todos/pending/2026-11-06-explore-funding-funnel.md` | Partly live; the funnel isn't scheduled yet |
| Hero Q6: ask another community's public bylaws | 3.1 | ROADMAP Phase 36 (two-node federation, rung 3; spec only) | After launch (orchestrator raised with Tom, 2026-11-06) |
| "Cascadia (demo)", "Boulder (demo)" | 3.6 | HTTP 200 on 2026-11-06; labelled demos (PR #5) | Live |
| "These are examples, not customers" | 3.6, 4 | No real customer is named | True |
| "You see the price before you pay"; "usually ready in about four minutes" | 3.7 | Stripe Checkout (v2.0 Phase 14); provisioning measured 2026-03-02 | True of the flow; the flow is closed until launch |
| Licences: GPL-2.0-or-later and AGPL-3.0-or-later | 3.8, 3.9 | fresh3 `composer.json` ("GPL-2.0+"); onboarding `LICENSE` and `package.json` (PR #7) | True |
| "Built on Open Social and Drupal, Nuxt, and Google's Gemini" | 3.8 | `composer.json`, the Nuxt 4 app, the Gemini provider | True |
| "Launching soon" | 3.1, 3.9 | Tom, 2026-11-06: launch when funds and votes are complete | True; required by the claims check |

No price, money figure, user count or testimonial appears on the page.

## 6. Banned claims

**Honesty bans (D-16 as revised and pre-launch, Tom, 2026-11-06):** the table keeps invented numbers and stats, testimonials, community or customer names, prices, and false technology or licence claims. Every kept row is proved to fire by a hard-coded probe in `tests/unit/landing-claims.test.ts`.

**Voice and product rules (orchestrator, 2026-11-06),** a separate list in the fixture (`voiceRules`). Each failure names its list and rule:
- PLACE-01: "near you", "near me", "your town", "your area" (but not "your area of …"), "local residents".
- AI-advisory: "execute(s) automatically", "auto-execute".
- Voice: "censorship-resistant", "immutable", "unstoppable", "revolutionary", "seamless", "AI-powered", "empower".
- Third-party title: "Building a Second Brain".

The three earlier rows `execute automatically`, `Immutable, censorship-resistant` and `Find groups near you` moved into this list. They still fail the build.

**Required on the built page:**
- both licences (or "open source (GPL and AGPL)"), never GPL without AGPL;
- every demo link labelled a demo;
- no frame word;
- a visible pre-launch statement: an element with `data-prelaunch` saying "Launching soon". Comments, templates, scripts, `<title>` and anything hidden don't count. Hidden means the hidden attribute, aria-hidden, an inline display:none, visibility:hidden or opacity:0, or a hidden, sr-only, invisible or opacity-0 class, including responsive variants, on the element or any ancestor.

The per-feature badge inventory (`features.items`) was removed when the page went pre-launch.

22.1-04 copies this table into the fixture its check script reads, and the script fails the build if the built page's visible text (tags, CSS and scripts stripped, whitespace collapsed) matches any row. **Kind:** `exact` = case-insensitive literal; `regex` = a JavaScript regular expression (flags noted); `rule` = a check that needs more than one match. The third column copies the earlier page's words exactly; it's empty only for a row with no earlier-page source.

### Testimonials (D-16: no invented testimonials)

| Pattern | Kind | Earlier page text (exact words) | Reason |
|---------|------|---------------------------------|--------|
| `Climate Tech Collective` | exact | "Climate Tech Collective" / "Pacific Northwest" / "We coordinate 12 carbon offset projects across 3 states. LocalNodes lets us track impact transparently and make funding decisions without endless meetings." | Invented testimonial |
| `Neighborhood Housing Trust` | exact | "Neighborhood Housing Trust" / "Brooklyn, NY" / "We pooled $1.2M from 340 neighbors to buy our building before a developer could. LocalNodes made the coordination possible." | Invented testimonial with a money figure |
| `Open Source Maintainers Guild` | exact | "Open Source Maintainers Guild" / "Global" / "Finally, infrastructure for maintaining shared digital commons without relying on corporate sponsors or burning out." | Invented testimonial |
| `Disaster Response Network` | exact | "Disaster Response Network" / "Gulf Coast" / "When the storm hit, we had 200 volunteers coordinating supplies in 48 hours. LocalNodes was our command center." | Invented testimonial |

### Community list (D-16: no community list)

Each pattern keeps the place, so a generic example such as "a land trust" or "an online guild" stays allowed.

| Pattern | Kind | Earlier page text (exact words) | Reason |
|---------|------|---------------------------------|--------|
| `Urban Farm Collective - Oakland` | exact | "Urban Farm Collective - Oakland" | Not a real LocalNodes community |
| `Design Justice Node - Boston` | exact | "Design Justice Node - Boston" | Not a real LocalNodes community |
| `Watershed DAO - Colorado` | exact | "Watershed DAO - Colorado" | Not a real LocalNodes community |
| `Solar Cooperative - Puerto Rico` | exact | "Solar Cooperative - Puerto Rico" | Not a real LocalNodes community |
| `Permaculture Guild - Vermont` | exact | "Permaculture Guild - Vermont" | Not a real LocalNodes community |
| `Mutual Aid Network - Detroit` | exact | "Mutual Aid Network - Detroit" | Not a real LocalNodes community |
| `Seed Library - Portland` | exact | "Seed Library - Portland" | Not a real LocalNodes community |
| `Food Forest Collective - Austin` | exact | "Food Forest Collective - Austin" | Not a real LocalNodes community |
| `Regenerative Ranch - Montana` | exact | "Regenerative Ranch - Montana" | Not a real LocalNodes community |
| `Community Land Trust - Atlanta` | exact | "Community Land Trust - Atlanta" | Not a real LocalNodes community |

### Stats (D-16: no stats or money figures)

| Pattern | Kind | Earlier page text (exact words) | Reason |
|---------|------|---------------------------------|--------|
| `127 Communities` | exact | "127" / "Communities" | Invented user count |
| `$3.2M Under Community Control` | exact | "$3.2M" / "Under Community Control" | Invented money figure |
| `8,400 Decisions Made Collectively` | exact | "8,400" / "Decisions Made Collectively" | Invented stat |
| `423 Projects Funded` | exact | "423" / "Projects Funded" | Invented stat |
| `90% of community value lost to platforms` | exact | "90%" / "of community value lost to platforms" | Unsourced stat |
| `100% community-owned infrastructure` | exact | "100%" / "community-owned infrastructure" | Unsourced stat (and export is coming, rung 2) |
| `+423%` | exact | "+423%" | Chart label with no data behind it |
| `$1.2M` | exact | "We pooled $1.2M from 340 neighbors" (in the Neighborhood Housing Trust testimonial) | Invented money figure |

### Technology and licence claims (D-16)

| Pattern | Kind | Earlier page text (exact words) | Reason |
|---------|------|---------------------------------|--------|
| `Security audited` | exact | "Security audited" | No audit has been done |
| `IPFS` | exact | "IPFS" | LocalNodes doesn't use IPFS |
| `Local LLMs` | exact | "Local LLMs" | The assistant uses Gemini, not a local model |
| `Open source under MIT License.` | exact | "© 2024 LocalNodes. Open source under MIT License." | Wrong licence |
| `\bMIT\b` | regex (case-sensitive, no `i` flag) | "MIT License" | Wrong licence. Whole word and case-sensitive because the sign-up form's source contains "submit" and "emit" |
| `[$€£]\s?\d` | regex (`i`) | "$3.2M", "$1.2M" | Any money figure or price (D-16: "$2M-style" figures; no price until Tom sets one) |
| `\d\s?/\s?mo` | regex (`i`) | | Price per month without a currency symbol ("29/mo", "29 / month") |
| `\d\s?/\s?y(?:ea)?r` | regex (`i`) | | Price per year without a currency symbol |
| `\d\s?per\smonth` | regex (`i`) | | Price per month written out |
| `\d\s?per\syear` | regex (`i`) | | Price per year written out |
| `\d\s?(?:USD)\b` | regex (`i`) | | Price with a currency code |
| `\d\s?(?:EUR)\b` | regex (`i`) | | Price with a currency code |
| GPL without AGPL | rule | | If the visible text matches `\bGPL\b` or "General Public License" and does not contain `AGPL` (or "Affero"), fail. D-16 (Tom, 2026-11-05): name both licences or say "open source (GPL and AGPL)"; never imply everything is GPL |

### Other earlier-page claims the draft leaves out (planner additions)

| Pattern | Kind | Earlier page text (exact words) | Reason |
|---------|------|---------------------------------|--------|
| `GoFundMe taking 8%` | exact | "Whether it's GoFundMe taking 8%, Discord owning your conversations, or city hall making decisions without you" | Unsourced claim about another company's fees |
| `groups of 10 or 10,000` | exact | "LocalNodes works with groups of 10 or 10,000." | Scale never tested |
| `Draft a proposal in 60 seconds` | exact | "Draft a proposal in 60 seconds" | Feature doesn't exist |
| `Trusted by Communities` | exact | "Trusted by Communities That Build" | No customers to cite |
| `Communities Already Building` | exact | "Communities Already Building" | No community list |

## 7. Today's page audit

Today's page: `localnodes-onboarding` `origin/main` `c7f35e1`. PR #5 already removed the price, the pricing section, the Portland card and the "3 communities already growing" line, and labelled Cascadia and Boulder as demos. The rewrite builds on that (D-18).

| Claim on today's page (exact words) | Where | Keep or remove | Reason |
|-------------------------------------|-------|----------------|--------|
| "For Community Organizers" | HeroSection badge | Remove | Replaced by the badge line |
| "Your community's knowledge is scattered across dozens of tools" | HeroSection h1 | Remove (the idea moves to "The problem") | The hero uses the one-liner (D-14) |
| "LocalNodes brings it all together in one AI-powered knowledge garden … an AI assistant that actually understands your community." | HeroSection | Remove | "AI-powered" is on the hype list; "actually understands" overclaims |
| "See a Live Garden" → cascadia | HeroSection, LandingCTA | Keep as "Explore a demo community" | Must say demo (D-16) |
| "Up and running in minutes" / "No servers to manage. No technical skills required." | HowItWorks | Rewrite | Kept as "usually ready in about four minutes" with its proof |
| "Choose a subdomain … yourname.localnodes.xyz" | HowItWorks step 1 | Keep | True (provisioning) |
| "Pick your plan at checkout. Hosting, AI, updates and support are included, and you see the price before you pay." | HowItWorks step 2 | Keep "you see the price before you pay"; drop "support are included" | No support offer is defined yet |
| "Your knowledge garden is ready in minutes. Invite your community, start conversations, and watch your collective wisdom grow." | HowItWorks step 3 | Rewrite | Plainer, and points to the import |
| "AI-Powered Knowledge Assistant … surface insights that would otherwise stay hidden." | FeaturesSection | Rewrite | Kept as "A library your members can ask" with cited answers; drop the overclaim |
| "Instant Community Platform … No plugins to install, no configurations to wrestle with." | FeaturesSection | Rewrite | Kept as "Your community's own site" |
| "Bioregional Sovereignty … No platform lock-in … Your data stays yours." | FeaturesSection | Remove | "Bioregional" assumes a place (PLACE-01); "no lock-in" waits for export (coming, rung 2) |
| "Hybrid Search … find what you mean, not just what you type." | FeaturesSection | Keep, reworded | True (v1.0) |
| "SSL, backups, and automatic updates included." | FeaturesSection | Remove "backups" | No backup service is promised or verified; keep "hosting and updates" |
| "Embeddings, summaries, and intelligent search -- all included in your plan. No per-query costs." | FeaturesSection | Remove | Pricing claim before Tom sets a price; system word "embeddings" |
| "Live demos" / "Explore a demo community" / "These are demo sites with sample content…" | SocialProof | Keep | True, labelled demos (PR #5) |
| "Demo: a bioregional knowledge commons for the Pacific Northwest…" | SocialProof (Cascadia) | Rewrite | "commons" is a frame word; describe what the demo shows |
| "Demo: a community knowledge garden for Boulder, Colorado. Local events, neighborhood wisdom, and civic engagement." | SocialProof (Boulder) | Rewrite | Place words; describe what the demo shows |
| "Your community's knowledge deserves a home" / "Give your community an AI-powered knowledge garden where everything grows together." | LandingCTA | Rewrite | "AI-powered" hype; new CTA heading |
| "AI-powered knowledge gardens for communities." | AppFooter | Replace with the badge line | Hype word |
| "© ‹year› LocalNodes. All rights reserved." | AppFooter | Replace | Says the opposite of open source; replaced with the licence line |
| "Built for communities, by communities." | AppFooter | Remove | No community co-builds it yet; unprovable |
| "LocalNodes - AI-Powered Knowledge Gardens for Communities" | index.vue SEO title | Rewrite | Use the one-liner |
| "Give your community an AI-powered knowledge garden. Groups, events, topics, and an AI assistant that understands your community." | index.vue SEO description | Rewrite | Use the hero's supporting sentence |
| Price (removed by PR #5) | — | Stays removed | D-16: no price until Tom sets one |

## 8. Answers from Tom (2026-11-06)

1. **Copy:** Approved, Tom, 2026-11-06 (he said OK), with the edits listed at the top of this file.
2. **Section order:** the proposed order (section 2).
3. **Example groups:** a housing co-op, an online guild, a land trust, a Drupal user group (new) and a bioregional network (kept) (section 4).
4. **The frame word:** "Network Nations" does not appear, for now. It stays in talks and grants until Tom has contacted the Network Nations Alliance (card 9).

Chip labels for the bigger questions: all three say plain "Coming", no rung (D-16 as revised, Tom 2026-11-06). Earlier ruling (orchestrator, 2026-11-06): proposal drafting "Coming, rung 1", funding and federation "Coming".

Not open: the licence wording. D-16 settles it (Tom, 2026-11-05): the community software is GPL-2.0-or-later and the sign-up app is AGPL-3.0-or-later, and the page names both or says "open source (GPL and AGPL)".

### Pre-launch answers (Tom, 2026-11-06, PR #9)

- **The page goes pre-launch.** LocalNodes launches only when funds and votes are complete. The page describes the finished product and carries "Launching soon. See the demo or get early access." The paid sign-up flow is closed behind `NUXT_LAUNCH_OPEN`, and an early-access list replaces it.
- **Headline:** "Where your community thinks, decides and funds together." **Subline:** option A, which leads with posts, events and conversations.
- **Privacy text and hero Q4–6 answers:** approved as drafted (section 3).
- **Examples:** the Drupal user group is dropped as too niche, and a neighborhood association replaces it. The bioregional network gets Tom's own text.
- **Form group kinds:** "Neighborhood or tenant group" and "Mutual aid network" added.
- **Resend:** Tom set `NUXT_RESEND_API_KEY`, and `NUXT_RESEND_SEGMENT_ID` is set in Production. The segment is "LocalNodes early access", with contact properties `community_name` and `group_kind`.
- **Published:** on Tom's go-ahead to publish, 2026-11-06 (PR #9, squash be22ff3). The orchestrator ran the production gate check after the merge, and it passed.
