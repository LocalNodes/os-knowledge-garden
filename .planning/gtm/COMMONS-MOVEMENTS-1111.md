# LocalNodes and the commons movements

2026-11-11. Written by the orchestrator for Tom's three questions: are we meeting the goals of Ethereum Localism, how do we get this into the hands of Ethereum localists, and how do we carry the ideas of Ethereum Localism, Network Nations, the P2P Foundation, Valley of the Commons and Commons Stack in our marketing and our features. Nobody was contacted. Nothing was posted.

## In short

- **Not yet.** Ethereum Localism's own test is real use in a real place ("If it doesn't work here, it doesn't work"). No community uses LocalNodes yet, and the fund runs on test networks only.
- **The way in is use, not a pitch.** Their site publishes field reports from named places (Portland, Boulder, Taipei, Rome), reviewed by curators. A first co-op pilot in Colorado, written up by Tom, is the entry they are built to take.
- **Carry the ideas in what the product does.** The homepage keeps plain words and no movement names. The lineage goes on its own page and in the crypto-native pitch.

## Where we stand against Ethereum Localism's goals

Their goals come from their public repository (78 pages, last pushed 2026-04-06; the live site may differ). Our status is checked against hub main `31b5d188`, not only the roadmap.

| Their goal | Us | Evidence |
|---|---|---|
| A knowledge garden a community keeps | Built, private to each group, answers cite the group's own pages | Phase 22 verified; two polish items open in 22.2 |
| A public garden anyone can add to | Different on purpose | Ours is members-only; theirs is a public wiki |
| Communities govern themselves | In progress, test network | Phase 25: For / Against / Abstain votes; consensus templates are 25.3 |
| Transparent community fund | Test networks, no real money | Dollars in and out is 25.1, behind the lawyer |
| Works for people who are not crypto users | Designed for it, unproven with an outsider | Email sign-in, no fees for members; the Phase 24 judge has not run |
| Open, forkable, no host capture | Mostly there as of today | Public GPL-2.0 code. Site export, restore and a self-host guide merged to hub main on 11-11 (not yet on GitHub or the hosted sites). The one-click button is a plan only |
| Sharing between communities, a registry | Not started | Phase 36 is a spec; 33 and 34 parked |
| Local currencies, mutual credit, marketplaces | Not planned | The September `docs/community-exchange/` proposal covers marketplaces only |
| Local funding rounds, participatory budgeting | Not planned | Spending proposals only; quadratic counting is a "later" note |
| Shared-resource and impact records | Parked | Phase 27 |

The research agent's report called export and self-hosting "not started". That was read from roadmap ticks; the code merged the same hour.

## How to get it to Ethereum localists

Their routes in, from their own contribution guide and action kit:

1. **A field report.** Curators review and publish stories of real local use. This needs a real pilot first, and a human author (Tom).
2. **The community registry.** A listing for a place-based group. A pilot community could list itself.
3. **Their gatherings.** The General Forum on Ethereum Localism last met in Boulder in February 2025, the same town as our first pilot leads.
4. **The action kit.** It has three parts: host an event, run a local funding round (AlloIRL), start a Regen Hub. A Regen Hub is a member-run space with dues, weekly decisions and a small fund, which is what LocalNodes sets up.
5. **Their Telegram group.** Tom's to join or not.

**What we can build before anyone is contacted, in order:**

1. **"Ask the Ethereum Localism book", private.** Import the pages they mark CC BY-SA 4.0 (the 17 book chapters and a few more, 23 of 78 pages), with attribution, into a private LocalNodes site and show cited answers. They already have a chatbot, CosmoGPT, which is a custom GPT on ChatGPT trained on gathering transcripts. Ours would differ in three ways they care about: it cites the page, the community hosts it, and the community can export it. Waits on a working AI key (the Gemini payment).
2. **A Regen Hub template** in the 25.3 template list, built from their playbook.
3. **A field report draft** after the first real pilot. Tom writes or rewrites it; it is his name on it.

**The name.** On their site "local nodes" means ReFi DAO's local chapters ("ReFi Local Nodes"). An introduction should say in its first line that LocalNodes is software a community runs, not a chapter network. Worth knowing before any message goes out.

**Order.** Co-ops stay first (Tom, 11-11). The book demo is a small side piece for this audience, after the co-op bylaws demo, not instead of it.

## Carrying the ideas

Rule: the homepage is read by a co-op treasurer who has never heard of any of these movements. A movement name there is a cost. The idea, in plain words and backed by a feature, is a gain. Names go on a "Where this comes from" page, linked from the footer, and in the crypto-native pitch.

| Idea | Where it comes from | Plain words | The feature that carries it |
|---|---|---|---|
| Share knowledge widely, run things locally ("what is light is global, what is heavy is local") | P2P Foundation, cosmo-localism | "Ask your group. Ask your whole community. Later: ask your neighbours" | Knowledge shared at three scales (see below); also group templates a community can copy (25.3) and open code |
| A commons, neither a company's nor the state's | Network Nations ("commons over state/market"); Commons Stack; Ostrom | "Your community owns it, not a platform" | A fund no single person controls; rules the group sets; the export |
| Many centres, none in charge | Network Nations ("polycentrism"); Tom's own term, polycentric governance | "Each group runs itself. Groups can work together" | Groups inside a community each have their own library, fund and votes; later, sharing between sites |
| People with a stake decide | Network Nations ("stake-based governance over exit/voice") | "The members decide, and the record shows how" | Member votes; roles; decision records |
| Nobody can capture it | Ethereum Localism ("localism is anticapture", "open by default") | "Take everything and move, any time" | Export, restore, self-host guide; GPL code |
| Open books | P2P Foundation's ten commandments (open-book accounting) | "Every payment shows who approved it" | The fund's record: who proposed, who approved, payment sent |
| Evidence from real places | Ethereum Localism ("empirical improvisation") | Stories from named communities | Pilots, then field reports |
| Well-governed commons follow known rules | Ostrom's eight principles, which Commons Stack built on | Not on the homepage | `OSTROM-CHECK.md` already checks our design against them; it could become a setup check a group runs on itself |

### Three scales of shared knowledge (Tom, 11-11)

Tom's point: the strongest carrier of cosmo-localism is the knowledge sharing itself, not the templates. Each scale keeps the heavy part (the group's own life, money and decisions) local and shares the light part (what it knows).

1. **Group to community: built.** One site holds many groups. A member's search and the assistant cover community-wide pages plus the groups that member belongs to, filtered by each page's visibility (`PermissionFilterService` in `social_ai_indexing`). A group's private pages stay private.
2. **Community to community: a spec, not started (Phase 36).** One community's assistant can cite another community's public pages, with that community's name on every citation.
3. **A region of communities: in the same spec.** A third layer built the way the community layer is built.

**Input for the Phase 36 spec (the orchestrator's view, not ruled):** no single shared index that someone must host. Each community publishes its public pages, and any community may copy its neighbours' public pages into its own index. Every node then holds what it searches, nothing central can be captured or switched off, and a community leaves by ceasing to publish. A single hosted index would be the one heavy, central thing in a design whose point is that the heavy things stay local.

**Tom's objection, 11-11: copies could get out of sync. And: does AT Protocol help?** Both are inputs for the spec; nothing is ruled.

- The objection is right about plain copying. A copy with no change feed goes stale, and a deleted page lingers.
- Three ways to keep them in step: (a) no copy, ask the neighbour live at question time (never stale; slow, and fails when the neighbour is down); (b) copy plus a change feed that carries edits and deletes; (c) copy plus a check at answer time: before citing a neighbour's page, compare its content hash with the source and refetch or drop it if it changed. My view: (b) with (c).
- AT Protocol supplies (b) and (c) ready-made for public pages: each publisher keeps a signed repository of records, every record has a content hash, a subscriber gets a stream of creates, edits and deletes and can resume from a saved position, and a community's identity can be its own domain and can move hosts. A shared record format for long-form pages exists (standard.site). Two neighbours can subscribe to each other directly; a large relay is not needed at our size.
- What it does not give: a search index (each site still builds its own), privacy (its non-public "Spaces" feature is an alpha, access control without encryption, and has no relay), or enforcement of a delete on someone else's copy. It would also be a second protocol stack beside Drupal.
- So for the spec: public pages only, compare AT Protocol with a plain signed change feed over HTTP and with ActivityPub, and keep private group pages out of any federation.
- Sources: https://atproto.com/specs/sync , https://atproto.com/blog/atproto-spaces-alpha , https://atproto.com/blog/2026-spring-roadmap

**Tom, 11-11: he asked whether there is any way to have a router of sorts to query between communities.** Yes, and it fits: a router holds no pages, so it is light.

- Each community publishes a small card: its name, address, what it knows about (topics), and a public search address. The discovery phases (33, 34) already publish most of this.
- A router keeps a list of cards. Given a question it picks the few communities likely to know, asks each one's public search live, and hands the passages back with each source's name. The asking community's own assistant writes the answer, so a neighbour only pays for a search, never for someone else's AI call.
- Anyone can run a router, and every site can carry its own (its list of neighbours). No router is the only one, so none can be captured.
- Costs: answers across communities are slower than local ones; a neighbour that is down is simply missing from the answer; every public search address needs a rate limit; choosing who to ask from a short card will sometimes miss.
- It combines with copying: route live by default, and let a community keep synced copies of the neighbours it asks most.

**Tom, 11-11: could a community be paid per answer through x402?** (x402: a web standard where a server answers "payment required" with a price, the caller pays a few cents or less in a dollar stablecoin, and the request goes through. Under the Linux Foundation since April 2026.) The idea, and the orchestrator's view of it, not ruled:

- It fits the router exactly: the public search address quotes a price, the payment goes straight to the answering community's fund, and the price also does the job of a rate limit.
- Free between neighbours, priced for outsiders. Communities that share with each other should not bill each other for pennies; that runs against the commons ideas above and the sums are tiny. The buyers worth pricing for are outside AI agents and companies that want cited local knowledge. This is the P2P Foundation's "copyfair" idea: commoners share freely, commercial users pay.
- Honest sums: a tenth of a cent per search at 10,000 searches a month is 10 dollars. It only matters at machine volume.
- The community decides, by vote: which pages are public, which are priced, and the price. Members wrote those pages; selling access to them needs their say and a clear licence.
- The paying side needs a cap: a community whose assistant buys answers is making automatic payments from its fund. That falls under the consensus-payments ruling (capped, blockable, never unlimited): a small prepaid allowance the group votes on.
- The LLC stays out of the money path: payer to community fund, directly. Whether LocalNodes takes a small share is the open fee-model question.
- Depends on: federation (Phase 36), real money (25.1), the lawyer. So it is a later line in the spec, not a lane now.
- Not checked: whether a Safe can receive x402 payments directly with today's facilitators.

**Not for the homepage yet.** Scale 1 can be shown today. Scales 2 and 3 are rung 3, after the Phase 35 gate.

**A correction to our own notes.** Network Nations does not frame things as a right to exit. Its principle is "stake-based governance over exit/voice", and it speaks of "communities of choice" and "voluntary participation". So to that audience the export is about ownership and portability, and the stronger link is sharing between communities.

**No new homepage claims.** Nothing above goes on the site ahead of the build. "One button gives you everything" already runs ahead of the button and has a launch-gate line owed.

## What is not planned, and what I would do with it

- **Local currencies and mutual credit:** a backlog line. No lane. It is the largest part of Ethereum Localism's list and the least needed by a co-op paying for back steps in dollars.
- **Funding rounds (quadratic or "split the pot"):** a backlog line. Phase 25 is For / Against only; a round is its own phase.
- **A registry and sharing between communities:** already Phase 36. No reorder proposed.

## Not checked

- What Commons Stack is called now. A search found only that Jeff Emmett, a Commons Stack co-founder, co-organizes Valley of the Commons at Commons Hub in Austria. Tom knows this lineage better than the search does.
- Valley of the Commons ran 24 August to 20 September 2026 by its own planning pages; no report from after the event was found.
- The Network Nations principles were read from one garden page through a fetch summary, not from the authors' paper.
- Whether CosmoGPT cites its sources.
- Most of the book's chapters and field reports were not read in full.

## Sources

- Ethereum Localism: https://www.ethereumlocalism.xyz/ and its repository, github.com/christy-pdx/ethereum-localism
- Network Nations: https://nna-garden-new.pages.dev/concepts/network-nations and https://networknations.substack.com/
- P2P Foundation: https://wiki.p2pfoundation.net/Ten_Commandments_of_Peer_Production_and_Commons_Economics and https://wiki.p2pfoundation.net/index.php/Introduction_to_Cosmo-Localism
- Valley of the Commons: https://wikivotc2026.netlify.app/valley/overview and https://4thgenerationcivilization.substack.com/p/the-valley-of-the-commons
