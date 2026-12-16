# Open Social AI Knowledge Gardens

## What This Is

An AI-powered knowledge garden built on Open Social, deployed as the LocalNodes platform, for communities that hold something in common and run it together: co-ops, guilds and DAOs, neighbourhood and town groups, watershed councils, and bioregional networks. Location is optional, and an online-only community is a first-class case (PLACE-01/02). Each community Group has its own intelligent assistant that answers questions, retrieves content, and helps members discover institutional knowledge, while respecting user permissions and Group boundaries. Includes community-wide hybrid search (Solr + vector) across all public content. Deployed on Coolify with automated provisioning via GitHub Actions. An optional web3 layer (SIWE wallet login, Safe smart accounts, group treasuries, governance) turns each Group into a self-custodied commons with shared money and member-controlled decisions, and an existing DAO can connect instead of starting over.

## Core Value

**Group Assistants** — Each Group feels like it has its own intelligent assistant that knows their content, can answer questions, and helps members discover institutional knowledge.

## Requirements

### Validated

- ✓ AI assistant answers questions about Group content using natural language — v1.0
- ✓ AI assistant respects user permissions (pre-filter + post-filter defense-in-depth) — v1.0
- ✓ Community-wide search across all public Group and community content — v1.0
- ✓ File parsing (PDFs, Office docs) included in knowledge base — v1.0
- ✓ Integration with Drupal AI ecosystem (ai, ai_agents, ai_search) — v1.0
- ✓ Hybrid search combining Solr keywords + Qdrant vector similarity — v1.0
- ✓ Citation links in AI responses back to source content — v1.0
- ✓ Three live demo instances (Cascadia, Boulder, Portland) deployed on Coolify — v1.0
- ✓ Production config management (module config/install + 12-factor settings, no cim) — v1.0

### Active

<!-- v4.0 Safe Group OS → Standard DAO — defined 2026-11-03. Full list: REQUIREMENTS.md -->

- [ ] Rung 1: replay-proof SIWE login (red→green replay test + EIP-4361 vectors) and a written threat model
- [ ] Rung 1: a Group links a real Sepolia Safe and shows true owners, threshold and balances; mock mode removed
- [ ] Rung 1: document importer (bulk files + URL list with attribution), with cited answers over the Group's own docs
- [ ] Rung 1: self-serve onboarding finished (v2.0 16-02 + 17), and one non-Tom organizer completes it unassisted
- [ ] Rung 1: production off March code; dead instances diagnosed (every prod action needs Tom's OK)
- [ ] Rung 2: Snapshot + Zodiac Reality governance; one proposal executes on Sepolia through the Safe
- [ ] Rung 2: EAS contribution attestations; an ERC-4824 daoURI read by DAOstar's subgraph on Graph Studio
- [ ] Rung 3: two-node federation spec (spec only)

### Paused

<!-- v2.0 LocalNodes-as-a-Service — remaining work (16-02, 17) absorbed into v4.0 Phase 23 -->

- [ ] Self-service onboarding frontend (Nuxt 4 + Stripe + Resend): remaining work is now v4.0 Phase 23

### Out of Scope

- **Multi-modal media** — Images, video transcripts deferred (complexity)
- **Real-time live chat** — Async Q&A sufficient; streaming adds scaling complexity
- **Reputation/gamification** — Contribution tracking deferred
- **Agent tool use (creating content)** — Requires robust agent framework; defer until Q&A validated
- **Graph database (Neo4j)** — Module abandoned since 2017; not production-ready
- **Group-scoped agent customization** — Per-group system prompts deferred
- **On-chain governance / proposals / Snapshot / Zodiac voting** — The financing vision's next horizon; v3.0 lands treasuries + identity first, governance is a later milestone
- **Conversational agent onboarding** — Future expansion; stubbed in v2.0 architecture
- **Branding/constitution customization** — Future; stub extensibility points

## Current Milestone: v4.0 Safe Group OS → Standard DAO

**Goal:** Done right, not fast (no deadline since 2026-11-03). Make one LocalNodes node safe for one real community (rung 1); then a standard DAO that outside tools can read, that executes votes through its Safes at the Group and community layers, and that passes all eight of Ostrom's design principles as built (rung 2); then specify federation (rung 3). Each rung is done only when its outside judge passes, and the pilot organizer judges the design of every flow.

**Target features:**
- SIWE hardening + threat model (siwe_login, safe_smart_accounts, group_treasury)
- Real Safe reads and balances (read-only; the Safe is created in Safe{Wallet} and linked)
- Document importer + permission-aware cited answers
- Self-serve onboarding finished; production baseline
- Snapshot + Zodiac Reality governance, EAS attestations, ERC-4824 daoURI registered with DAOstar
- Two-node federation spec

**Judges:** the replay test fails before the fix and passes after · one non-Tom organizer onboards unassisted · DAOstar's subgraph (deployed by us to Graph Studio) returns our daoURI · one Snapshot proposal executes on Sepolia through the Safe.

**Supersedes:** v3.0 Phases 19-25 (closed partial 2026-11-03; Phase 18 shipped).

## Context

**Current State:**
- v1.0 (AI Knowledge Gardens) shipped 2026-03-02; live: cascadia/boulder/portland.localnodes.xyz
- v2.0 (LocalNodes-as-a-Service onboarding) **paused at 82%** (2026-03-04) — Nuxt 4 app in sibling repo `localnodes-onboarding/`
- Tech: Drupal 10.6.3, Open Social ~13.0, PHP 8.3; AI: Gemini (chat + embeddings, 3072-dim), Qdrant; Search: Solr + Qdrant hybrid
- Deploy: Docker multi-stage → GHCR → Coolify, automated via GitHub Actions

**Web3 state (entering v3.0):**
- Web3 is the opt-in `localnodes_web3` submodule (enabled only when `WEB3_ENABLED=true`); RPC defaults to Pocket Network's keyless portal, overridable via `ETHEREUM_PROVIDER_URL`.
- `localnodes_web3` aggregates four contrib modules **owned/maintained by us on drupal.org**: `siwe_login`, `safe_smart_accounts`, `group_treasury`, `social_group_treasury`.
- Assessment (2026-05-31): competent Drupal scaffolding + correct SIWE crypto, but zero tests, a mock on-chain layer, an abandoned balance feature, and a live nonce-replay bug. Salvageable — hybrid hardening, not a ground-up rewrite. The original prototype lives in `~/Code/os-sandbox/open-social-coolify` (git subtrees).
- Build standards: `proofoftom/drupal-skills` (Claude Code plugin — DI, access/CSRF, config schema, TDD).

**LocalNodes Vision:**
Agentic × federated knowledge commons AND web2.5 onchain financing for communities that cooperate: shared knowledge, shared money and shared decisions, governed by their members (Ostrom's principles as the bar). The unit is any group that holds something in common, from a co-op or online guild to a neighbourhood. Bioregions are one scale it nests into, the network layer that brings introductions and funding (Benjamin Life's original framing was "bioregional"; widened 2026-11-05). Group treasuries lead to governance proposals and DAO voting (v4.0).

## Constraints

- **Platform:** Open Social / Drupal ecosystem
- **AI Provider:** Gemini for both chat/generation and embeddings (3072-dim) via ai module
- **Vector DB:** Qdrant (migrated from Milvus)
- **Search Backend:** Solr (keyword) + Qdrant (vector) hybrid
- **Auth Model:** Drupal permissions with Group-level access control; web3 adds SIWE wallet identity
- **Web3:** opt-in per instance (`WEB3_ENABLED`); EVM via Pocket Network RPC (Safe on Sepolia testnet by default)
- **PHP Version:** 8.3
- **Deployment:** Single Docker image, DEMO_MODULE env var selects instance content

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| Gemini for chat + embeddings | Single provider, better quality | ✓ Good |
| Qdrant for vector DB | Simpler ops, better Drupal support | ✓ Good |
| Drupal AI ecosystem modules | Leverage existing integrations | ✓ Good |
| Solr + Vector (no Graph) | Neo4j module abandoned | ✓ Good |
| Pre-filter + post-filter auth | Defense-in-depth permission-aware retrieval | ✓ Good |
| Single Docker image for all instances | DEMO_MODULE env var selects content | ✓ Good |
| CI artifact strategy | GitHub Actions builds image, Coolify pulls | ✓ Good |
| Module config/install as source of truth (no cim) | config/sync removed — foreign UUID broke cim; config lives in module install dirs | ✓ Good (reworked 2026-05-23) |
| Web3 as opt-in submodule (`WEB3_ENABLED`) | Self-hosters/subscriptions run without crypto; web3 is per-instance, not core | ✓ Good (reworked 2026-05-23; was "core on all sites") |
| v3.0 web3 = hybrid (keep strong / rebuild weak) | Prototypes have correct crypto + scaffolding; rebuilding from scratch would discard hard-won code | — Pending |
| v4.0 supersedes v3.0 19-25 (2026-11-03) | 30-day GTM brief re-scoped web3 into gated rungs; ENS, drift UI and in-app Safe signing deferred | — Pending |
| Governance = Snapshot testnet + Zodiac Reality (2026-11-03) | Matches the brief; Reality + Reality.eth are live on Sepolia, UMA oSnap is not | — Pending |
| ERC-4824 judge = DAOstar subgraph self-deployed to Graph Studio (2026-11-03) | No live DAOstar indexer covers Sepolia; the code is external, the hosting is ours | — Pending |
| Onboarding judge = self-serve (2026-11-03) | Tom chose finishing v2.0 sign-up over done-for-you | — Pending |
| Rung 2 may start before the outside-organizer judge passes (2026-11-03) | The organizer's schedule shouldn't stall build work; the judge must still pass before the Phase 29 gate | — Pending |
| Members never pay gas (2026-11-03) | A UX hurdle Tom won't accept: Snapshot offchain votes, delegated EAS, sponsor wallet for execution; the fallback and mainnet direction is sponsored gas or account abstraction on a cheap network | — Pending |
| WaaP as the member wallet; login still verified by siwe_login (2026-11-03) | Email/social sign-in with no wallet install; the Gas Tank sponsors allowlisted transactions. The sandbox `waap_login` authenticate() trusts a client-supplied address, so it is not used | — Pending |
| No deadline; full scope, 8/8 Ostrom as built, design bar per phase (2026-11-04) | Tom: the work should be done right and beautifully, not hastily. There's no cut list, and phases were added, not compressed | — Pending |
| Hats Protocol for membership, proposers and moderators (adopted 2026-11-04) | Static Snapshot whitelists can't enforce timed sanctions or terms; Hats is on Sepolia and Snapshot has hats strategies; Tom already runs a tree on Gnosis | — Pending |
| Principle 3 fallback-handler contract approved, outside security review planned in (2026-11-04) | The only way to make "only a passed proposal changes settings" true | — Pending |
| Network-agnostic; no launch network chosen (2026-11-04) | Tom: Sepolia is for testing; the federation will use whatever network(s) make sense at launch. Everything is per-community config; Kleros is tested on Base Sepolia | — Pending |
| Connect existing DAOs; place-free wording (2026-11-04) | Digital communities (guilds) bring their Safe, Hats, Snapshot or Moloch v3 without redeploying; "community" means any shared purpose, and location is optional | — Pending |
| Community governance layer built from Group Safes (Phase 28, 2026-11-03) | Ostrom principle 8: cross-Group matters go to a community Safe owned by Group Safes plus a community Snapshot vote with one vote per Group, not to the site admin | — Pending |
| Pilot sign-up via single-use Stripe promotion codes (2026-11-03) | One instance per pilot organizer | — Pending |
| Stopped instances may be booted as needed (2026-11-03) | Tom stopped them to free the VPS; that work is done. Code changes to live Cascadia still need an OK | — Pending |

## Evolution

This document evolves at phase transitions and milestone boundaries.

**After each phase transition** (via `/gsd-transition`):
1. Requirements invalidated? → Move to Out of Scope with reason
2. Requirements validated? → Move to Validated with phase reference
3. New requirements emerged? → Add to Active
4. Decisions to log? → Add to Key Decisions
5. "What This Is" still accurate? → Update if drifted

**After each milestone** (via `/gsd-complete-milestone`):
1. Full review of all sections
2. Core Value check — still the right priority?
3. Audit Out of Scope — reasons still valid?
4. Update Context with current state

---
*Last updated: 2026-11-03 after v4.0 milestone started (v3.0 closed partial)*
