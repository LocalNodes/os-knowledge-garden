---
source_url: (many; each claim carries its own link in the body)
title: Research notes, events-knowledge-stewardship-games
ingested: 2026-11-28
sha256: 53e973c3816e7a8e922b590b7a1cdda47d2273b5b948a70041c76573cacca30f
fetch_note: Our own research notes, written 2026-11-28 by a research agent from public pages read through a summarising fetch tool. Quoted labels are second-hand; nobody saw the live apps. Not a publisher's text.
---
# Adjacent design references for a community platform: events (Luma, Meetup), Bonfires, New_ Public stewardship, game-style interfaces

Research date: 2026-11-28. Method: public web pages fetched or searched; where a page would not load, that is stated. "Via search summary" marks facts that came only from a search-result summary and not from a page I loaded. Vendor-authored comparisons are flagged as biased.

---

## 1. Luma (lu.ma, now luma.com): event page, newcomer RSVP flow, approval, waitlist, capacity, plus-ones, reminders, calendars, guest list and export, recurring events, pricing

### Takeaway
Luma's core pattern is a frictionless public event page where a newcomer needs only name and email, with no account required, followed by an automatic calendar invite and two default reminders. Hosts layer on optional approval, capacity, a waitlist and registration questions. The paid tier mostly removes fees and raises send limits. Recurring events are weak (cloning, not true recurrence), which is where calendars and linked events come in.

### Cited Findings

**Event page layout (what the host sets and the guest sees)**
- Guest-facing event page elements: title, cover image (gallery or upload), date/time with timezone, event type (in-person, online, hybrid), location on a map for in-person events (host can nudge the pin up to 1 km), description (bold, italics, lists, links, emojis), and one of 40+ themes with customisable colours — [Luma: Creating an Event](https://help.luma.com/p/creating-an-event)
- Visibility modes: Public (on the host's calendar, eligible for Discover calendars, search-indexable), Private (unlisted, link only), Member-Only (active members of a calendar with membership enabled) — [Luma: Creating an Event](https://help.luma.com/p/creating-an-event)
- That help page does not describe host-name display, the guest list's public visibility, or exact placement of the register button. There is a separate article on whether the guest list appears on the event page — [Luma Events topic index](https://help.luma.com/t/events)
- Location can be hidden and shown only to approved guests — [Luma Events topic index](https://help.luma.com/t/events)

**Newcomer sign-up flow from a shared link**
- Host shares the event page link (customisable on the More tab; the original link stops working after change). Guest clicks register; the form requires name and email, plus any extra questions or payment the host adds — [Luma: Event Registration Process](https://help.luma.com/p/event-registration-process)
- No Luma account or sign-in is required, even if the email already exists on Luma (the registration attaches to the existing account). Registration cannot be set to require sign-in. If the guest is already signed in in that browser, details are pre-filled — [Luma: Event Registration Process](https://help.luma.com/p/event-registration-process)
- Name and email are always collected and cannot be turned off — [Luma: Collect Registration Questions](https://help.luma.com/p/collect-registration-questions)
- A repeat registrant is asked to sign in only on the second submit. With Group Registration on the message is "Please sign in to register for additional tickets."; otherwise "You have already registered for this event." — [Luma: Event Registration Process](https://help.luma.com/p/event-registration-process)
- After submitting: a confirmation email with a calendar invite that is added to the guest's calendar automatically — [Luma: Event Registration Process](https://help.luma.com/p/event-registration-process)
- Online events: the invite carries a unique per-guest `luma.com/join/...` link that redirects to the meeting URL. The public page shows the platform name but not the link. On web, approved signed-in guests see a "Join Event" button from 1 hour before start until 6 hours after the end; the mobile apps show "Join" at any time — [Luma: Event Registration Process](https://help.luma.com/p/event-registration-process)
- Registration questions available: Text (short/long), Options (single/multiple), Social Profile (Instagram, X, LinkedIn, YouTube), Company, Checkbox, Terms, Website; each can be required or optional. Not supported: conditional/branching questions, ticket-type-specific questions, requiring work-email domains. Splitting name into first/last needs Luma Plus. Changes apply only to new registrations — [Luma: Collect Registration Questions](https://help.luma.com/p/collect-registration-questions); [Luma: Why Luma Doesn't Require Specific Email Types](https://help.luma.com/p/why-luma-doesnt-require-specific-email-types) (title only seen in index)
- Terms: can add a terms question and optionally collect a signature — [Luma Events topic index](https://help.luma.com/t/events)

**Button and state wording (confirmed)**
- Default register button: help page does not give the label. Search of Luma docs confirms "Register" as the standard button — [Luma: Waitlist](https://help.luma.com/p/waitlist)
- Full event, waitlist on: guests see "Join Waitlist" instead of "Register"; their status then reads "Waitlisted"; approved guests become "Going" — [Luma: Waitlist](https://help.luma.com/p/waitlist)
- Approval-required tickets show an "Approval Required" label with the note "Your registration is subject to host approval." (via search summary of a Luma event page); the guest then is "Pending" — via search summary, [Luma: Waitlist search result](https://help.luma.com/p/waitlist)
- Per-ticket sold-out state: "Sold Out" with no waitlist option when only a single ticket type is full but the event is not — [Luma: Waitlist](https://help.luma.com/p/waitlist)
- Guest-list statuses on the host side: Going, Pending, Waitlist, Invited, Not Going, Checked In, Not Checked In (API values approved, pending_approval, waitlist, invited, declined) — [Luma: Managing Your Guest List](https://help.luma.com/p/managing-your-guest-list)
- Not found for Luma: "Request to Join" and "Registration Closed" (these appear on Cal.com, not Luma) — via search summary, no Luma page confirms them

**Approval, capacity, waitlist**
- Approval is toggled per ticket type on the Registration tab; approved guests count toward capacity — [Luma: Creating an Event](https://help.luma.com/p/creating-an-event)
- Pending and waitlisted guests receive a "pending/waitlist" email (no confirmation until approved); declined guests get a declined email. All three emails are editable on the Registration tab, but with no dynamic variables or per-guest personalisation — [Luma: Event Registration Process](https://help.luma.com/p/event-registration-process)
- Waitlist: enable under Registration > Event Capacity > "Over-Capacity Waitlist". It triggers only when the whole event is full (event capacity reached or all ticket types sold out). Waitlisted guests do not count toward capacity. Hosts must approve manually when spots open, individually or in bulk, optionally with a message. Guests can cancel their waitlist registration; hosts can broadcast to the waitlist — [Luma: Waitlist](https://help.luma.com/p/waitlist)
- Waitlists work for free and paid tickets but not crypto-priced tickets; for paid tickets payment is authorised at join and captured only on approval, the hold expires after about a week — [Luma: Waitlist](https://help.luma.com/p/waitlist). A search-result summary of the same article claimed the waitlist was free-events-only, so the two summaries conflict; the page I loaded directly says free and paid — conflict noted
- Registration can be closed by turning off "accepting registrations", setting a ticket Sales End time, or setting an Event Capacity — [Luma: Event Registration Process](https://help.luma.com/p/event-registration-process)

**Plus-ones**
- No feature named "plus-one". The equivalent is Group Registration (host switch on the Registration tab): a guest can pick up to 100 tickets across ticket types in one registration; there is no per-guest cap setting. With it off, a guest who wants extra tickets must be set to "Not Going" by the host and re-register; with it on, extra paid tickets can be bought from the confirmation page. A guest must always keep at least one valid ticket — via search summary of [Luma: Group Registration](https://help.luma.com/p/group-registration) and [Luma: Updating Guest Information](https://help.luma.com/p/updating-guest-information) (pages not loaded directly)
- In the guest CSV, a guest with multiple tickets appears as one row per ticket — [Luma: Download Guest List as CSV](https://help.luma.com/p/download-guest-csv)

**Reminders, emails, blasts**
- Automatic reminders go to registered guests (email, SMS, push, per each guest's notification settings) 1 day and 1 hour before the event; the 1-day one is skipped if the event is created less than a day ahead; pending and waitlisted guests do not get them. Hosts can no longer edit automatic reminders and must use Event Blasts for custom wording/timing. Blasts also show on the event page. Hosts get a copy of each reminder and can turn automatic reminders off per event under Blasts > System Messages — [Luma: Update to Reminders on Luma](https://help.luma.com/p/update-to-reminders-on-luma)
- A post-event feedback email is sent and is customisable on the Blasts tab — [Luma: Event Registration Process](https://help.luma.com/p/event-registration-process)
- Referral tools exist so guests can invite friends and hosts see who shares — [Luma Events topic index](https://help.luma.com/t/events)

**Calendar subscription, community pages, discovery**
- A Luma Calendar is a public page where a host shares upcoming events; visitors use the Subscribe button for events, newsletters and reminders. Calendar help articles cover: overview, event tags for filtering, calendar status (active / coming soon / archived), collaborating calendars, submitting an event to another calendar, calendar memberships (free and paid), newsletters, People CSV export, importing contacts, admin permissions — [Luma Calendars topic index](https://help.luma.com/t/calendars)
- iCal feeds: subscribe to your personal events (hosted plus registered, including waitlisted and pending but not declined), to a specific calendar's published events, or to a city's Discover page. Refresh cadence is controlled by the calendar app (Google about 12–24 h, Apple 15 min to a few hours, Outlook about 3–12 h). Confirmation emails add single events via `.ics`, and subscriptions run alongside — [Luma: iCal Syncing](https://help.luma.com/p/ical-syncing)
- Multi-day events show as all-day banners in `.ics` and subscriptions — [Luma: iCal Syncing](https://help.luma.com/p/ical-syncing)

**Recurring events**
- No true recurrence. Options: clone an event with new dates (up to 30 at once; copies description, location, tickets, settings but not guest list or blasts), group events on a Luma Calendar (no bulk registration), link events by pasting URLs in descriptions, or use one ticket type per session for a few same-day sessions — [Luma: Multi-Session / Recurring Events](https://help.luma.com/p/multi-session-recurring-events)

**Guest list, check-in, export**
- Guests tab (web) or Manage > Guests (mobile). Tabs show counts; filters by status and ticket type; search by name, email or email domain; sort by name, email, registration time, check-in time. Open a guest to see registration answers. Bulk approve/decline of all pending guests in the expanded table. Change any guest's status with an optional message to the guest. "Bulk Update Status" by uploading a CSV or pasting emails — [Luma: Managing Your Guest List](https://help.luma.com/p/managing-your-guest-list)
- QR-code check-in scanner for in-person events, plus an integration format for third-party check-in apps and Apple/Google Wallet passes — [Luma: Managing Your Guest List](https://help.luma.com/p/managing-your-guest-list); [Luma Events topic index](https://help.luma.com/t/events)
- CSV export: Guests tab > Download CSV, with "Download All Guests" or "Download Filtered Guests", gated by a one-time email confirm-access code. Columns: name, email, phone (if given), registration date, approval status, ticket type, check-in or join status, QR code URL, payment amount/tax/total, coupon, UTM/ad click IDs, and each custom question as its own column. Deleting a question removes it from exports — [Luma: Download Guest List as CSV](https://help.luma.com/p/download-guest-csv); [Luma: Collect Registration Questions](https://help.luma.com/p/collect-registration-questions)

**Pricing (luma.com/pricing at time of fetch)**
- Free: unlimited events and guests, email/SMS/push/WhatsApp blasts and reminders, up to 500 invites or newsletters per week, check-in, approval or token-gated registration, CSV import/export, unlimited cohosts, up to 3 calendar admins; 5% platform fee on paid events — [Luma pricing](https://luma.com/pricing)
- Luma Plus: $59/month billed annually: 0% platform fee, 5,000 invites/newsletters per week, tax collection, custom event URL, separate first/last name fields, 5 calendar admins, Zapier, API access, priority support. Add-on send limits up to 100,000/week for $800/month. Stripe card fees (typically 2.9% + 30 cents) apply on top. Enterprise by contact — [Luma pricing](https://luma.com/pricing). Luma's own comparison page states Plus is $69/month if billed monthly — [Luma vs Meetup](https://help.luma.com/p/luma-vs-meetup)

**What organisers praise and complain about (evidence is thin and mostly vendor-authored)**
- Praise (from a competitor's blog quoting unnamed Reddit users): simple, quick to get live, clean landing-page style event pages, good for small community events; iOS app average about 4.9/5 from roughly 12,000 ratings (store not named) — [Ticket Tailor: Luma reviews summary](https://www.tickettailor.com/blog/luma-reviews-summary-pros-cons) (competitor, treat as biased; the article itself says Luma has little footprint on G2 or Capterra)
- Complaints (same source): 5% fee on the free plan; weekly send limits push users to paid tiers; no seating charts or reserved seating; limited add-ons/memberships/bundles; hard to add tracking scripts like GA4 or Meta Pixel; approval and guest review become time-consuming at volume. One TrustRadius reviewer cited weak post-event communication — via search summary, [TrustRadius](https://www.trustradius.com/reviews/luma-2022-01-31-19-13-32) (dated 2022)
- Limitations visible in Luma's own docs: no branching questions, no per-ticket-type questions, automatic reminders no longer editable, approval emails cannot be personalised — [Luma: Collect Registration Questions](https://help.luma.com/p/collect-registration-questions); [Luma: Update to Reminders](https://help.luma.com/p/update-to-reminders-on-luma); [Luma: Event Registration Process](https://help.luma.com/p/event-registration-process)

### Inferences
- The "name + email, no account, calendar invite arrives automatically" flow is the single most copyable newcomer pattern: the confirmation email is the account. Hosts get registration questions without forcing sign-in.
- The split between "approval" (per ticket type) and "capacity + waitlist" (per event) means a free community event can combine them without extra setup. Luma's choice to not count pending or waitlisted people toward capacity, and to make waitlist promotion manual, avoids surprise over-booking but adds host work.
- Plus-ones are best modelled as "extra tickets in one registration" (Group Registration), not as a free-text guest field. This makes the guest list and capacity numbers add up. The cost is the one-row-per-ticket export.
- Where Luma is weak (true recurrence, reminder editing, per-guest email personalisation), an open-source site can differentiate.

### Gaps
- I could not confirm the exact default register-button text beyond "Register", nor the closed-registration label.
- Luma's Group Registration and Updating Guest Information pages were seen only through a search summary, not loaded directly.
- No independent (non-vendor) organiser review of Luma was found; G2/Capterra footprint is reported to be small.
- I did not load a live public event page, so the visual layout (e.g. where host, guest avatars and register card sit) is not described beyond the help-page element list.

---

## 2. Meetup: RSVP, guests, waitlist, organiser tools, pricing, organiser sentiment (and Luma comparison)

### Takeaway
Meetup is a group-first product: members join a group, then RSVP, with waitlist available only on events with an attendee limit, and guest counts supported. It is expensive for organisers and has a record of price changes and organiser dissatisfaction, which is the main reason organisers cite for leaving. Meetup's own help centre blocked automated fetching (HTTP 403), so most RSVP detail below is second-hand.

### Cited Findings
- Waitlist turns on only for events with an attendee limit (set under Optional Settings). Organisers can view the waitlist, move people to the attendee list, or remove them. When a spot opens, Meetup+ members are promoted first, then free members in the order they joined. Events requiring payment through Meetup cannot use a waitlist. When full, the RSVP button becomes "Join waitlist" — via search summary of [Meetup help: How to Join an Event Waitlist](https://help.meetup.com/hc/en-us/articles/41229648295181-How-to-Join-an-Event-Waitlist-on-Meetup) (page returned 403 when fetched)
- Guests: attendees can bring up to 5 guests by default and organisers can set individual guest counts up to 99 — via search summary of [Meetup help: Manage attendees and track attendance](https://help.meetup.com/hc/en-us/articles/9389668230541-Manage-attendees-and-track-attendance-for-your-Meetup-event) (403 when fetched; treat as unverified)
- Older RSVP flow (a third-party tutorial, date unknown): open the event page, choose the yes option under "Are you going?", pick a guest count in a pop-up, confirm; a "Change" button on the same panel alters the RSVP. Some groups treat RSVP-without-showing as a no-show and may remove repeat offenders — via search summary of the GCF/LearnFree guide (the page itself did not load usable content)
- Organisers can attach tailored questions asked at RSVP, with flexible custom fields (2025 redesign material) — via search summary, [Meetup blog: new design 2025](https://www.meetup.com/blog/new-design-2025/)
- Meetup shipped a redesign of web (October 2025) and mobile (December 2025). 2026 roadmap: a unified app for members and organisers, QR-code check-ins, richer member profiles, a "Super Organizer" badge, experimental member connection tools, and Meetup Starter (a free plan launched in 2025) — [Meetup: 2026 roadmap](https://www.meetup.com/blog/2026-meetup-roadmap/)
- Earlier progress report (covers 2024): iOS Explore redesign produced a 20% increase in RSVPs from Explore; event Comments replaced Event Chat with pinning; organisers can download one consolidated file of attendees, members and Pro registration answers; pending member requests show "Pending since" dates — [Meetup: 2025 progress report](https://www.meetup.com/blog/2025-meetup-progress-report/)
- Pricing is inconsistent across sources. Meetup's help article, via search summary, lists Starter, Standard and Pro; Pro starting at $55 per group per month on a one-month plan and $47 on a six-month plan; Starter allows one group, up to two in-person events a month and up to 10 attendees per event; event-fee collection and Stripe payouts are Standard and Pro only — via search summary of [Meetup help organiser pricing](https://help.meetup.com/hc/en-us/articles/28677808413197) (403 when fetched). Luma's comparison page (vendor, biased, dated June 2024) says $44.99/month or $299.99/year, ads shown to guests, and ticketing added in October 2023 — [Luma vs Meetup](https://help.luma.com/p/luma-vs-meetup). Meetup's own June 2024 post says new prices took effect June 6, 2024 for Standard and new Pro organisers (the price table is an image I could not read) — [Meetup: New organizer pricing](https://www.meetup.com/blog/new-organizer-pricing-key-improvements/)
- Ownership and sentiment: Luma's comparison (biased) says WeWork bought Meetup in 2017, AlleyCorp in 2020, Bending Spoons in 2024 — [Luma vs Meetup](https://help.luma.com/p/luma-vs-meetup). Search summaries report Trustpilot reviews that skew negative, with themes of unannounced price rises, hard cancellation and thin support, and individual 2025 organiser reviews saying they were closing groups over price. These are self-selected anecdotes; no count of departing groups was found — via search summary, [Trustpilot](https://ca.trustpilot.com/review/meetup.com)
- Meetup protects member emails by default, so migrating organisers use a custom question to collect them — [Luma vs Meetup](https://help.luma.com/p/luma-vs-meetup) (vendor claim)

### Inferences
- Meetup's strength is topic discovery plus a persistent "group" with member identity, which Luma does not emphasise. A community site with an existing member base gets that for free and only needs the event layer.
- Organiser flight is driven by cost and by loss of control over member contact data. An open-source site where the organiser owns the guest and member data and pays nothing per month meets those complaints directly.
- Meetup's "RSVP needs group membership" friction versus Luma's "no account" flow suggests allowing guest RSVP with email only, then offering group joining afterwards.

### Gaps
- Meetup help-centre articles (pricing, attendee management, waitlist) returned HTTP 403; every detail from them is via search summary and should be re-checked.
- Exact current button wording on Meetup event pages (post-2025 redesign) was not found.
- No systematic, independent study of Meetup organiser complaints; only Trustpilot anecdotes.
- Whether a non-member can RSVP without joining the group was not established.

---

## 3. Bonfires (bonfires.ai, by DeSciWorld)

### Takeaway
Bonfires is a hosted "shared knowledge environment" where an agent in a Telegram or Discord group chat passively ingests conversations every 20 minutes into a knowledge graph plus vector store, then answers questions from that memory. Access is currently by Genesis NFT (0.1 ETH) or a bespoke engagement with Bonfires Labs. Its own pages do not state a licence or self-hosting path. Almost every claim here comes from Bonfires' own pages (self-reported), and I found no independent coverage.

### Cited Findings

**What it is**
- Tagline "One tool to connect them all": a real-time shared knowledge environment connecting people, AI agents, communication tools and data; built by DeSciWorld — [Bonfires homepage](https://bonfires.ai)
- A "knowledge coordination platform that turns group conversations into AI-accessible knowledge graphs, giving communities a shared memory that improves over time." Problem statement: decisions and insights made in chat are hard to recover and AI assistants serve individuals, not groups — [Bonfires docs: Introduction](https://publish.obsidian.md/bonfires/files/Overview/Introduction)
- DeSciWorld has been active in decentralised science since 2021; Bonfires Labs is the "solutions arm" building bespoke Bonfires for DAOs, research groups, conferences, network states and teams, and Labs revenue sustains the team — [Bonfires docs: Team](https://publish.obsidian.md/bonfires/files/Overview/Team)
- Self-reported scale: 23+ live deployments, 36,700+ graph nodes, 5,700+ episodic records — [Bonfires docs: Introduction](https://publish.obsidian.md/bonfires/files/Overview/Introduction)

**How knowledge is captured**
- Conversation capture: every 20 minutes a background process pulls recent messages from each agent, extracts entities and relationships, creates episodic summaries and writes them to the graph, including messages the agent did not respond to — [Bonfires docs: Technical](https://publish.obsidian.md/bonfires/files/Technical/Bonfires)
- Documents: PDFs, text files or raw content uploaded via API are chunked, summarised, labelled and embedded. External systems can write episodes straight to the graph — [Bonfires docs: Technical](https://publish.obsidian.md/bonfires/files/Technical/Bonfires)
- Stack: Neo4j graph built with Graphiti (entities, relationships, episodes), Weaviate for vector embeddings, MongoDB in the chunking pipeline, auto-generated multi-label taxonomy — [Bonfires docs: Technical](https://publish.obsidian.md/bonfires/files/Technical/Bonfires)
- The homepage describes meeting transcripts and chat being turned into summaries, tasks and partner updates — [Bonfires homepage](https://bonfires.ai). The homepage lists many integrations (Slack, Notion, Telegram, Hermes, OpenClaw, Claude featured; also OpenAI, WhatsApp, Discord, Google Meet, Zoom, HubSpot, Linear, Google Drive, YouTube and social platforms). The docs, by contrast, describe only Telegram and Discord agents plus API, so the breadth on the homepage is not documented in the docs I read — conflict noted
- Docs describe a Bonfire as the persistent store; agents hold no data of their own, and many agents (Telegram, Discord, API) can share one Bonfire — [Bonfires docs: Technical](https://publish.obsidian.md/bonfires/files/Technical/Bonfires)

**How members query it**
- Tag the agent (`@agentname`) in the group. Before answering, it searches the knowledge graph, the semantic vector store and recent conversation context; search is by meaning not keywords — [Bonfires docs: Introduction](https://publish.obsidian.md/bonfires/files/Overview/Introduction)
- Other routes: "Delve" (unified semantic search returning entities, relationships and episodes ranked by relevance), vector search over chunks and labels, a visual graph explorer at graph.bonfires.ai, and MCP — [Bonfires docs: Technical](https://publish.obsidian.md/bonfires/files/Technical/Bonfires)
- Example questions: what was discussed last week, who knows about a topic, what options were considered for a decision — [Bonfires docs: Introduction](https://publish.obsidian.md/bonfires/files/Overview/Introduction)
- The docs do not say whether answers carry source citations back to the originating messages or documents; I found no statement either way

**MCP and API**
- MCP connects Claude Desktop, Cursor or other MCP-compatible tools to query a Bonfire. No setup details, tool list or auth are given. The API pages document only document upload and episode writing; endpoints, auth and rate limits are not described — [Bonfires docs: Technical](https://publish.obsidian.md/bonfires/files/Technical/Bonfires)
- The homepage does not mention MCP — [Bonfires homepage](https://bonfires.ai)

**Plugins**
- Live: Events, Media Lab, Judging, Content. Coming soon: Grants, Pitch Decks, Governance. Option to build custom plugins. Events plugin: attendee matchmaking, an agentic concierge, real-time context capture, custom partner experiences — [Bonfires homepage](https://bonfires.ai)
- The docs I read describe no plugin system — [Bonfires docs: Technical](https://publish.obsidian.md/bonfires/files/Technical/Bonfires)
- HyperBlogs: AI-written articles built from a Bonfire's knowledge; content types include event recaps, governance records, research summaries; readers can vote and comment; readers pay by x402 micropayments in USDC on Base; a snapshot gives a fixed record useful for governance audit trails — [Bonfires docs: HyperBlogs](https://publish.obsidian.md/bonfires/files/Integrations%20%26%20Use%20Cases/HyperBlogs)

**Access model and pricing**
- Deployments are currently handled by the team. Options: mint a Genesis NFT (0.1 ETH at mint.bonfires.ai) for a Bonfire, or engage Bonfires Labs for a custom build (no price given). Permissionless deployment is "planned" alongside the $KNOW token and Knowledge Network — [Bonfires docs: Introduction](https://publish.obsidian.md/bonfires/files/Overview/Introduction)
- The docs' Genesis NFT and Vision pages returned "Not Found" when fetched, so supply and terms were not retrievable — [Bonfires docs](https://publish.obsidian.md/bonfires/files/Genesis%20NFT)
- No pricing on the homepage — [Bonfires homepage](https://bonfires.ai)

**Named communities**
- Homepage "trusted by" logos: ETH Boulder, Secret Network, Artizen, Hats Protocol, MesoReef DAO, TheDAO, Deep Work, Regen Network; a testimonial from the Ethereum Foundation about the Synthesis hackathon; footer "Built by DeSciWorld" — [Bonfires homepage](https://bonfires.ai)
- A search summary says Bonfires lists a DeSciWorld DAO deployment since October 2024 and a public explorer of Bonfires and HyperBlogs — via search summary, [Bonfires docs: Technical](https://publish.obsidian.md/bonfires/files/Technical/Bonfires)
- A February 2026 planning doc for ETHBoulder lists "Bonfires integration status" as an open question, so it does not confirm what was actually deployed — [ETH Boulder orchestration gist](https://gist.githack.com/regenclaw/beeca3f76537df3ced83b0bb7c4fbade/raw/ethboulder-orchestration.html)
- No independent write-up of any named community's use was found

**Openness and roadmap**
- No licence, source repository or self-hosting instructions appear on the homepage, the Introduction, or the Technical page — [Bonfires docs: Technical](https://publish.obsidian.md/bonfires/files/Technical/Bonfires)
- The Knowledge Network page says self-hosted Bonfires participate on the same terms as hosted ones, "the protocol is open", and the incentive layer is opt-in; four exposure levels (taxonomy only, HyperBlog generation, chat interface, DataRooms); rewards by retrieval relevance and frequency via x402. It is "designed and rolling out" with no dates. It does not mention $KNOW even though the Introduction does — [Bonfires docs: Knowledge Network](https://publish.obsidian.md/bonfires/files/Knowledge%20Economy/Knowledge%20Network) — conflict with Introduction noted
- Stated forward items: Grants, Pitch Decks, Governance plugins ("soon"), permissionless deployment, $KNOW, Knowledge Network — [Bonfires homepage](https://bonfires.ai); [Bonfires docs: Introduction](https://publish.obsidian.md/bonfires/files/Overview/Introduction). No dates given.
- A search for a public GitHub repository for Bonfires found nothing — via search summary, no source

### Inferences
- The pattern worth borrowing is passive capture plus on-demand recall: a group's conversation and documents feed a shared memory that anyone can query in plain language, with a stable snapshot ("HyperBlog") for the permanent record. It maps onto a library-plus-assistant feature.
- The risks for a community site: members' chat becomes input to an AI without a per-message opt-in, and the docs do not describe access control inside a Bonfire (who can query what). A design for a privacy-sensitive community would need explicit scoping, which Bonfires does not document.
- The token and NFT access model is not a fit for an open-source install; the architecture (graph plus vector search plus agents) is the reusable part, and all of its components (Neo4j, Graphiti, Weaviate) are open-source libraries named in the docs.

### Gaps
- Whether answers carry citations; the MCP tool list; whether a Bonfire has per-member or per-channel access control; licence and self-hosting status; the details of the Events, Judging, Grants and Governance plugins; Genesis NFT terms; the Vision page. None were retrievable.
- No independent review, case study, or outside coverage of any named community's deployment.

---

## 4. New_ Public articles on stewarding online communities

### Takeaway
Both pieces come from New_ Public's 2024 steward work. The first (July 2024) reports a ten-month fellowship with five steward-leaders and concludes stewardship is practice-heavy, under-supported and needs "socio-technical design". The second (September 2024) announces a living guide, "Creating a Flourishing Digital Public Space for Your Local Area", which lives on Notion. I could read the Substack posts in full but not the guide's table of contents, because the Notion page rendered only its introduction.

### Cited Findings

**Article 1: "Lessons from stewards: the art and science of nurturing healthy digital spaces"**
- Authors Ravon Ruffin (Head of Community Initiatives) and Leila Kashani-Sabet (Community Stewardship Facilitator); published July 21, 2024; subtitle "Ten months of fellowship, co-design, and stewardship in the Community Stewards Guild" — [New_ Public: Lessons from stewards](https://newpublic.substack.com/p/lessons-from-stewards-the-art-and)
- The Community Stewards Guild was a ten-month pilot ending April 2024, with five community builders, to learn what sustains their groups and to co-design tools with moderators, admins and leaders — [New_ Public: Lessons from stewards](https://newpublic.substack.com/p/lessons-from-stewards-the-art-and)
- The five stewards and their groups: Teju Ravilochan (GatherFor, neighbour teams in Brownsville, Brooklyn), Lennon Flowers (The Dinner Party, grief and mourning peer groups), Euan Hwang (Q Chat Space, queer youth chat), Chris Samuel (Bodega Bible Talk, Detroit), Lola Omolola (Female IN, private group of over 2 million women) — [New_ Public: Lessons from stewards](https://newpublic.substack.com/p/lessons-from-stewards-the-art-and)
- Findings:
  - "There is no playbook that teaches people how to be a steward." Stewards are often volunteers juggling family and their own well-being in a landscape that undervalues the role.
  - Co-design is a spectrum. Teams should clarify the approach and assign defined roles. New_ Public initially struggled to say whether stewards were consultants or design partners, and fixed it by inviting two stewards into internal monthly co-design planning. They added storytelling-based exercises because the cohort preferred first-person narrative over sketching. Inspirations cited: Arnstein's Ladder of Citizen Participation and Udoewa's Radical Participatory Design.
  - Stewards lack support spaces, feel "outside" the communities they built and carry heavy emotional labour ("impromptu social worker, grief counselor, and source of strength"). Open questions include whether to talk to or block troublemakers. Guild programming: a zine-making workshop, a talk on "designing our lives through abundance and care", and an online fridge-poetry workshop (playhtml).
  - Healthy communities depend on practices, not just tech. Platform features matter (tools sketched with Hylo to make norms visible; Facebook Group tools built with Lola's input), but stewards also use social practices; example: Lola's group uses a grumpy-cat meme as a gentle signal that a comment breaks norms.
  - Conclusion: New_ Public needs "socio-technical design: technology informed by human knowledge and practice". Next step named: a Neighborhood Steward Fellowship.
  — [New_ Public: Lessons from stewards](https://newpublic.substack.com/p/lessons-from-stewards-the-art-and)
- Concrete recommendations extracted from the article (my list; the article is narrative, not a numbered list): clarify the co-design approach and roles before workshops; use storytelling exercises when participants prefer narrative; give stewards a place to talk to each other; treat steward well-being as part of keeping the infrastructure running; make norms visible through tools and light signals; design tools around existing human practices — [New_ Public: Lessons from stewards](https://newpublic.substack.com/p/lessons-from-stewards-the-art-and)
- Article links worth following: Local Lab (https://newpublic.org/local), Hylo tools post (https://newpublic.substack.com/p/empowering-community-stewards-to), "Your town's online group matters more" (https://newpublic.substack.com/p/your-towns-online-group-matters-more), Nieman Lab coverage (https://www.niemanlab.org/2024/07/could-social-media-support-healthy-online-conversations-new_public-is-working-on-it/) — all as listed in [New_ Public: Lessons from stewards](https://newpublic.substack.com/p/lessons-from-stewards-the-art-and) (linked pages not opened by me)

**Article 2: "Just launched: Your essential guide to local digital community building"**
- Authors Sam Liebeskind and Ravon Ruffin Feliz of New_ Public's Local Lab, with an introduction by Josh Kramer (Head of Editorial); published September 22, 2024 — [New_ Public: Just launched](https://newpublic.substack.com/p/just-launched-your-essential-guide)
- What it launches: the guide "Creating a Flourishing Digital Public Space for Your Local Area", for people who lead or are considering starting local digital groups such as neighbourhood Facebook groups, city-wide Discord servers or Nextdoor groups. It is described as New_ Public's first major resource for these stewards and a "living" resource — [New_ Public: Just launched](https://newpublic.substack.com/p/just-launched-your-essential-guide)
- Where it lives: a public Notion page, https://newpublic.notion.site/Creating-a-Flourishing-Digital-Public-Space-for-Your-Local-Area-6e563c345c494cceb1b95f6dfd282519 — [New_ Public: Just launched](https://newpublic.substack.com/p/just-launched-your-essential-guide). The page itself, which I could read only in part, says it is "a resource for admins, moderators, and other local digital stewards" created by New_ Public and the participants in the Summer 2024 Neighborhood Steward Fellowship — [Notion guide](https://newpublic.notion.site/Creating-a-Flourishing-Digital-Public-Space-for-Your-Local-Area-6e563c345c494cceb1b95f6dfd282519)
- What the Substack post says the guide contains (the post gives no full table of contents): practical advice on starting a new space, setting guidelines and handling conflict; personal stories from local stewards; "Different Kinds of Local Digital Spaces" (https://newpublic.notion.site/Different-Kinds-of-Local-Digital-Spaces-b9593f5438ea4681a5c02315445cda5e); a cookbook-style gallery of practices grouped under themes including getting to know your neighbours, celebrating local places and history, and models for leadership and online norms; each practice has step-by-step instructions plus steward ratings for ease of implementation and how strongly they recommend it. A caption refers to twelve practice cards. A KQED Forum Discord story is linked (https://newpublic.notion.site/Story-KQED-Forum-d7a8d7e1a4b8403fa1d6ee504f0f70fe) — [New_ Public: Just launched](https://newpublic.substack.com/p/just-launched-your-essential-guide)
- Cohort behind it: eight weeks in summer 2024 with five stewards: a 55,000+ member Facebook bulletin-board group in Santa Fe, a Nextdoor group tied to a civic association in Chicago, a 2,000-member Discord social club in Jersey City, a small long-running Facebook group for a neighbourhood in Georgia, and a Discord server run by a Bay Area public radio station (KQED). Stewards tested one practice per week for four weeks — [New_ Public: Just launched](https://newpublic.substack.com/p/just-launched-your-essential-guide)
- Concrete recommendations in the post: formalise "Community Roles" so members can help maintain the space (KQED Forum Discord example); delegate community management wherever possible, even small tasks; treat the space as recreational for most members and meet potential leaders where they are; try practices and journal the results; use the guide in planning (a Nashville teacher revised neighbourhood-association meeting plans after reading it); share it with community boards and pass it to existing admins with thanks; send feedback including when a practice fails (feedback form linked in post) — [New_ Public: Just launched](https://newpublic.substack.com/p/just-launched-your-essential-guide)
- The post says platform design and monetisation remain challenges the guide does not solve — [New_ Public: Just launched](https://newpublic.substack.com/p/just-launched-your-essential-guide)
- Reader comment pointing to a free Search for Common Ground e-learning course for digital community stewards (https://cnxus.org/digital-community-stewards-online-course/) — [New_ Public: Just launched (comments)](https://newpublic.substack.com/p/just-launched-your-essential-guide). Another comment in the fetched page links an unrelated third-party AI blog; ignore.
- Both articles are 2024; they are older than "late 2026". The guide is described as living, so its current contents may differ from the September 2024 description.

### Inferences
- For a platform: the two articles argue that tools should carry the steward's practices, not replace them. Features that match: visible norms/guidelines, delegable roles ("Community Roles"), light-touch moderation signals, and spaces where organisers can see each other's practices.
- "Treat the space as recreational for most members" is a direct counter to loading a community site with duties; it fits a gentle-first design.

### Gaps
- The guide's chapters and the twelve practice-card titles could not be retrieved: the Notion page returned only its introduction (two attempts, one through a different fetch tool). The chapter list should be read in a browser.
- I did not open the linked sub-pages (Different Kinds of Local Digital Spaces, KQED Forum story) or the Neighborhood Steward Fellowship pages.
- The Substack post states no date for later updates to the guide.

---

## 5. Game-style interfaces in community, civic and governance software

### Takeaway
Reviews of gamified civic participation lean positive but are thin on controlled evidence and say effects depend heavily on context, design quality and who the users are. Reward-based designs have documented risks: tangible rewards can undermine intrinsic motivation, quest/airdrop-style incentives attract farmers, and contribution-scoring organisations have wound down. The better-supported civic examples rely on game-as-medium (Minecraft workshops, Foldit puzzles) or on light, identity-based recognition (Decidim badges, Stack Overflow privileges), not on points races.

### Cited Findings

**Documented examples**
- Decidim (open-source participation platform) has a badge system: badges are tied to actions (for example supporting others' proposals, having your own proposals accepted), some have levels by count of actions, they show on public profiles, and the participant is notified on earning one. A Decidim roadmap proposal says the badge set is generic and cannot be edited or extended by an organisation. An older doc described a planned fuller points system, and a DecidimFest session asked whether gamification suits democratic software where everyone is meant to be equal — via search summary of [Decidim docs: badges](https://docs.decidim.org/en/v0.30/admin/features/social_features/badges) (page 404'd when fetched directly; the search summary quoted [v0.28](https://docs.decidim.org/en/v0.28/admin/features/badges) and [meta.decidim.org proposal](https://meta.decidim.org/processes/roadmap/f/122/proposals/17810))
- Block by Block (UN-Habitat and Mojang, Minecraft): the game is used as a participatory design tool so residents, including young people, model public spaces; reported in more than 25 countries, with examples in Mumbai, East Jerusalem (a park with 50 teenagers), Kosovo (a derelict market made into a square) and Nairobi. UN-Habitat reports 40,050 citizens engaged in participatory planning through its Global Public Space Programme and works with local governments to implement the results. The numbers come from programme documents, not independent evaluation, and I did not open the 2021 playbook — via search summary, [Dezeen](https://www.dezeen.com/2017/07/03/minecraft-designed-public-space-more-than-25-developing-countries-un-habitat-block-by-block/); [UN methodology report](https://www.un.org/humansecurity/wp-content/uploads/2022/06/Block-by-Block-Methodology-Report.pdf); [UN-Habitat playbook](https://unhabitat.org/the-block-by-block-playbook-using-minecraft-as-a-participatory-design-tool-in-urban-design-and)
- Foldit: players reproduced the structure of a retroviral protease, credited in Nature Structural & Molecular Biology to two Foldit teams; after about three weeks of player refinement, researchers finished the puzzle in a couple of days. Design lessons reported: continual tuning so players without biochemistry training can take part, everyday language in place of technical terms, tuning from player feedback, and shared chat and "recipes" so players build on each other's best solutions across waves — via search summary of [IEEE Spectrum](https://spectrum.ieee.org/gamers-help-solve-aids-protein-mystery) and [Cooper et al. 2010](https://khoury.northeastern.edu/home/scooper/index_files/pub/cooper2010challenge.pdf) (article text not opened by me)
- SourceCred (contribution scoring "Cred" via a transparent, community-controlled algorithm) and Coordinape (members manually allocate GIVE to peers each epoch). SourceCred's organisation wound down; the algorithm stayed open. The MetaGame post (April 12, 2022) says it powered MetaGame's XP and leaderboards, calls it "great but its not a panacea", and does not state why it closed or discuss gaming of scores. A Gitcoin page says SourceCred is no longer actively maintained — [MetaGame: SourceCred is dead](https://metagame.substack.com/p/sourcecred-is-dead-long-live-sourcecred); via search summary, [Gitcoin: SourceCred](https://gitcoin.co/mechanisms/sourcecred). I found no formal post-mortem and nothing on Coordinape's current status.
- Stack Overflow: Anderson, Huttenlocher, Kleinberg and Leskovec (WWW 2013) model badges as steering behaviour and find Stack Overflow badges shift behaviour as predicted (they studied two badges, including one needing 600 question votes); a 2022 study of Stack Exchange's Winter Bash found experienced reputable users were more provoked by the scheme and most novices were indifferent — via search summary of [Steering User Behavior with Badges](https://archives.iw3c2.org/www2013/proceedings/p95.pdf) and [arXiv: One Size Does Not Fit All](https://arxiv.org/pdf/2008.06125). I did not find a source on reputation-unlocked privileges specifically, though that is widely known as a Stack Overflow design.
- Zealy and similar quest platforms: Zealy is described as having about 700,000 monthly active users. Researchers say they cannot reliably separate real users from sybil (fake) accounts; critics say quests attract farmers who do the minimum action and leave; a vendor blog's claim that over 80% of completions are sybil-driven is unverified. I found no Zealy-specific audit of farming rates. Airdrops may attract users but are insufficient to build a long-term community — via search summary, [arXiv 2501.18810](https://arxiv.org/html/2501.18810v2); [Chainscore blog](https://www.chainscorelabs.com/blog/airdrop-strategies-and-community-building/gamified-engagement-and-quests/why-airdrop-farmers-are-killing-your-community-health) (vendor)
- Guild.xyz: not researched (no source retrieved).

**What the evidence says**
- Hassan and Hamari (2020), a systematic review of 66 papers on gamified e-participation, found most linked gamification with higher engagement, motivation, civic learning and enjoyment; contexts included urban planning, mapping, crowdsensing and civic learning. They urge critical attention to ethics, inclusion and power dynamics — via search summary, [Gameful civic engagement](https://doi.org/10.1016/j.giq.2020.101461) (full text not opened; see [Tampere repository](https://trepo.tuni.fi/handle/10024/127349))
- Hamari, Koivisto and Sarsa (2014), a review of 24 empirical papers: effects were mostly positive but "greatly dependent on the context" and on the users. The 2019 follow-up covering 819 studies leans positive with a notable amount of mixed results — via search summary, [Aalto research page](https://research.aalto.fi/fi/publications/does-gamification-work-a-literature-review-of-empirical-studies-o/); [Tampere gamification research](https://webpages.tuni.fi/gamification/2019/06/24/the-rise-of-motivational-information-systems-a-review-of-gamification-research/)
- A separate integrative review argues static elements (points, badges) tie more to extrinsic and introjected motivation, dynamic elements more to intrinsic; shallow gamification wears motivation down quickly. A 2022 field experiment compared a gamified civic app with an identical non-gamified one and found gains in user experience and civic engagement, but authors note a lack of evidence that gamified systems beat non-gamified ones. I found no study that directly measures crowding-out of civic motivation — via search summary of papers listed at [DG.O 2025 proceedings](https://proceedings.open.tudelft.nl/DGO2025/article/download/974/1006/1378) (login page when fetched), [Springer](https://link.springer.com/article/10.1007/s12652-021-03322-6); not opened by me
- Motivation crowding: Deci, Koestner and Ryan's 1999 meta-analysis of 128 studies reports that engagement-, completion- and performance-contingent tangible rewards reduced free-choice intrinsic motivation (d about -0.40, -0.36, -0.28), with verbal praise more nuanced; the 1994 Cameron and Pierce meta-analysis disputed this and later work is contested — via search summary, [Deci, Koestner and Ryan 1999](https://pubmed.ncbi.nlm.nih.gov/10589297/)
- Gamification vendor blog (GovOcal/CitizenLab) exists but did not load (404), so no vendor claims are reported — [Go Vocal blog](https://www.govocal.com/blog/civic-engagement/gamification-in-citizen-participation)

**Game UX principles for onboarding**
- Introduce mechanics one at a time as the player meets them (progressive disclosure); teach by doing with interactive prompts rather than walls of text; make tutorials feel part of the product; make them skippable and offer just-in-time hints. These come from design blogs and the Apple WWDC 2017 game-onboarding session; the sources are opinion and practitioner guidance, not controlled studies — via search summary, [UX Collective](https://uxdesign.cc/games-ux-building-the-right-onboarding-experience-a6e99cf4aaea); [Smashing Magazine](https://www.smashingmagazine.com/2014/04/rethinking-mobile-tutorials-which-patterns-really-work/); [Apple WWDC17 811](https://developer.apple.com/videos/play/wwdc2017/811)

### Inferences
- Evidence supports recognition and progress that reflect real contributions, shown on the public profile (Decidim badges, Stack Overflow privileges), over scarce rewards or leaderboards. Where money or governance power can be earned, quest-style systems invite sybil farming (Zealy); a group fund and group decisions are exactly that setting, so game mechanics should not touch voting weight or payouts.
- Foldit's lessons transfer to a document library and group decisions: plain language for non-experts, shared work others can build on, and tuning from user feedback.
- Block by Block suggests the lowest-risk "game" is a shared visual task (modelling, mapping) rather than a score.
- Guild/party metaphors and levels were not evidenced by a source I retrieved; treat them as design choices to test, not proven patterns.

### Gaps
- No direct empirical test of crowding-out or points fatigue in civic or community software found; the closest is the Deci meta-analysis (education/psychology, not civic).
- Direct page loads failed for Decidim docs, the Foldit and Stack Overflow papers, the DG.O 2025 paper and the Go Vocal blog; those points come from search summaries and should be verified before quoting.
- Guild.xyz, Coordinape's current status, Habitica/Duolingo streak fatigue, and civic map or quest tools (for example, neighbourhood mapping games) were not covered.
- No source on game-style onboarding specific to community or governance software was found; the onboarding principles are from general games and app design.
