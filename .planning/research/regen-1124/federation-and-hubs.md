# Federation and hubs: what was checked on 2026-11-23/24

Status: discussion and checks only. Nothing is designed, built or decided beyond the items marked "approved". Written by the laptop lead so the checks survive the chat.

## What the roadmap already says

- **FED-01** (`.planning/workstreams/v4/REQUIREMENTS.md`, rung 3, spec only, step 36): "A written spec describes cross-node cited answers: how node A's assistant finds and cites node B's public content, how it discovers B (through daoURI), and what is never shared."
- **FED-03**: nesting across instances, "a region of communities as a third layer, built the way the community layer is built from Groups".
- **Ruling G6** (owner, 11-12): one site is one organisation or one network of like groups; the town-wide layer is "a later directory of sites". The agreed text that day said of the mixed layer: "Nobody owns it, pays for it or sets its rules."
- No earlier ruling mentions multisite, a shared index, AT Protocol or ActivityPub (searched the register, roadmap, requirements and project file on hub main, 11-24).

## Two routes for getting public pages into a hub

**A. Hub pull (the lead's proposal).** Each site publishes a list of the pages a signed-out visitor can read. A hub (a normal LocalNodes site with a reader switched on) fetches them, prepares them with its own model and answers with the source site named. Sites hold no key to the hub. Works for hosted and self-hosted sites and for sites on a different AI model. Cost: the hub prepares every page again.

**B. Shared public pair (the owner's sketch, 11-23).** Each hosted site keeps its own private Solr and Qdrant and also writes its public pages to one shared, public-only pair. Self-hosted sites could connect to ours or run their own; hosted sites come connected, perhaps with an opt-out. Because hosted sites share one model, nothing is prepared twice.

The lead's recommendation (not ruled): both, feeding one hub. Hosted sites use B; self-hosted sites and any site on another model use A.

## Code and service facts (checked on desktop-dev, worktree `citation-author`, and hub main)

- Every site runs its own Solr and Qdrant containers (`docker-compose.yaml`). Qdrant image `qdrant/qdrant:v1.13.2`, **no API key configured** and no published port.
- Vector index config `search_api.server.ai_knowledge_garden.yml`: collection `knowledge_garden`, embeddings `gemini-embedding-2` at 3072 dimensions, chunk size 384. Hosted sites are therefore the same model today. Which site role can change it was **not verified**.
- `search_api_solr` has multisite support: `SolrMultisiteDocument` datasource and a `site_hash` server option. In `SearchApiSolrBackend.php` every document gets `hash` = the site hash (about line 1324) and the query adds `+hash:<site>` only when the option is on (about line 1563). The filter is applied by the site itself, so it prevents accidents, not a misbehaving site.
- `ai_search` (in `ai/modules/ai_search/src/Plugin/search_api/backend/`): results carry `drupal_entity_id`, and the backend loads the local entity and checks access to it (`checkEntityAccess`, about lines 863 and 1067). **A hub cannot cite another site's vectors without new work**, on either route.
- Qdrant keys ([security guide](https://qdrant.tech/documentation/guides/security/)): admin key, read-only key, and granular keys with read or read-write per collection. Row-level limits inside one collection (payload filters) were deprecated in v1.16 according to a maintainer in [discussion 7987](https://github.com/orgs/qdrant/discussions/7987). So the wall is one collection per site plus a scoped key.

## AT Protocol

- Everything on it is public, which matches "public pages only".
- Publishing means each site holds an account and a credential on a data server.
- Deletes: the repository spec leaves no tombstone and hosts "should" stop serving a removed record, but copies other services made can persist ([repository spec](https://atproto.com/specs/repository), [accounts and deletions](https://atproto.com/guides/account-lifecycle)). Weaker than "drops out at the next read".
- Drupal tooling is thin: the `bsky` module on drupal.org and `affinitybridge/drupal-atmosphere` on GitHub.
- Beacon findings are in `beacon-atproto-events.md`. The "0 of 636 outside accounts appear in Beacon" check was run by a research agent and has not been re-run by the lead.
- OpenHaven's navigator (openhaven.net, data CC BY-SA 4.0) scores AT Protocol as moderate capture risk and ActivityPub as minimal.
- Lead's view (not ruled): events first, as an optional "also publish our events there"; not yet the format of the public list.

## Hubs: the owner's points on 11-24 (riffs, not rules) and the lead's views

The owner asked: who hub owners are (mostly us to bootstrap, but able to hand over instances), what setting up a hub entails, that it be easy and scale, whether hubs connect to each other in searches, whether hubs are themselves a decentralised network, and floated that other hubs could offer managed hosting as well for their own network of sites, which would add an incentive.

Lead's views, given to him, none decided:
- A hub is a site, so it has an owner and a bill. That changes the 11-12 line that nobody owns the mixed layer. End state worth aiming for: a hub owned by its member sites, one vote per site, the same pattern as step 28 (community from groups) and FED-03.
- Setting one up: a normal site with the reader on, a list of sites it reads, its own AI key (the hub owner pays for answers), and someone who decides who is listed. One template choice at sign-up.
- Hub to hub: a hub publishes its own public list and the list of sites it reads; another hub reads it the same way. Copy pages between hubs; do not forward live questions.
- No central registry: sites name their hubs, hubs name their sites, a site can sit in several (a place hub and a theme hub).
- Scale is unmeasured. Costs: preparing each page once per change, and the hub's AI bill per question.
- Hubs offering hosting is the same packaging work as self-hosting (step 37, a placeholder); the sign-up pipeline is tied to our own server today.

## Money and records (checked on hub main, 11-24)

- The fee wallet is an ordinary key-held wallet in its own container (D-01), not a Safe. `provision-instance.yml` creates its key and token for every new site and the main compose file runs the service; stewards have a "Network fee account" page. Open todo: create it only where funds are on.
- What is recorded where: consensus decisions (25.3) are site database records ("25.3 executes nothing"; "Once terminal, a round is immutable" is enforced by site code only). Payment votes are signatures published through Snapshot. Payments are on chain.
- What costs: creating a fund, each member's role token, carrying out a passed payment vote, later attestations and the DAOstar listing. On a real network a Snapshot space needs an ENS name on Ethereum mainnet ([Snapshot docs](https://docs.snapshot.box/user-guides/spaces/create/ens-domain)); not priced.
- **Correction, 11-24:** a network comparison is on file, `.planning/research/NETWORK-CHOICE-1112.md` (seven real networks checked for Safe, Hats, Reality, Zodiac, Snapshot and the sign-in wallet; the fee cap works as built on Ethereum, Arbitrum One, Polygon and Gnosis, not on Optimism, Base or Celo). An earlier version of this line said none existed; that was wrong. It does not cover a funding-round tool. The network must suit Safe, the sign-in wallet's fee sponsorship, roles, vote execution, DAOstar and any funding-round tool together.
- Owner's rulings from this discussion are in `owner-rulings-1124.md`.
