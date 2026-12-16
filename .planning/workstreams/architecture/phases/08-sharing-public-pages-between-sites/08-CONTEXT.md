# Phase 8: Sharing public pages between sites - Context

**Gathered:** 2026-11-24 (fourth lead)
**Status:** Ready for planning
**Mode:** assumptions (one `gsd-assumptions-analyzer`, opus; the lane lead decided each point, H6, H37; external research carried to phase research). Every code finding here is unverified, code reading.

<domain>
## Phase Boundary

Designs on paper (FED-A1..A3) how a site publishes the list of its public pages, how a hub reads, holds and cites them, how a deletion or a change to private leaves the hub, how this lines up with v4 FED-01 and FED-03, and lists his hub riffs without ruling them. Builds nothing. The directory entry is phase 7's (its D-14 reads remote groups only from this phase's list). Hub-to-hub federation of live questions, AT Protocol publishing and a shared index for hosted sites (route B) are not designed.
</domain>

<decisions>
## Implementation Decisions

### Route and ARCH-04 (FED-A1)
- **D-01 Route A only, as the 11-24 working assumption:** each site publishes a list of the pages a signed-out visitor can read; a hub fetches, prepares and cites them. ARCH-04 is closed as a (b) working assumption **A** (`questions/closed/ARCH-04-hub-reads-other-sites.md`, header; `questions/INDEX.md`), never "ruled" (register line 301 still lists how a hub reads other sites as his) and never awaiting him. Route B (a shared index for hosted sites) is described only as what it would add (one collection per site with a scoped key, the `ai_search` foreign-result patch, spike S7, a Qdrant upgrade) and comes back to him as a new (c) before anything is built. The ROADMAP's "working assumption C" and "both routes into one hub" are stale (conflict 1; ROADMAP amended 11-24 by the lead). **Amended 2026-11-24 (research C2):** Qdrant per-collection keys exist since v1.9.0, so the pinned 1.13.2 has them; B needs no Qdrant upgrade, only the `ai_search` patch (unverified, docs reading).

### What is public, and what never leaves a site (FED-A1)
- **D-02 One signed-out check:** an item is on the list only if, for the anonymous account, it can be viewed, every group it is in can be viewed, its visibility value is exactly `public`, and it is published. This is phase 7 D-12 as amended (visibility `public`, tested as the anonymous account) and phase 1 D-11's single privacy service. The list is never built from the search index or the vector collection, which hold every visibility together (unverified, code reading: `search_api.index.social_posts.yml:104-111`; `SearchApiGroupAccess.php:121-122` lets a group with no visibility value through). **Amended 2026-11-24 (research item 2):** on code reading the anonymous account can view a `public` item inside a `community` group (neither the visibility permission nor Group's node access reads the group's own visibility), so the group clause is the only barrier and the co-op house row rests on it; a kernel check is owed (unverified, code reading).
- **D-03 An allow-list of kinds, not "anything readable":** on the list are topics, events, book and basic pages, and public group pages, plus three site facts (the site's name, the hubs it names, the organiser's directory link-back setting for phase 7 CL-9). Never on the list: decisions and proposals and their comments (phase 5 D-19), fund and vote pages, comments, short posts, profiles, author names (the credit is the site's name; STACK's author column is dropped, conflict 8), attendee lists (M3), vectors (FD2). Events carry name, time and place only.
- **D-04 Format:** a custom read-only route (core REST and JSON:API stay off, unverified, code reading: `RestApisStayOffTest.php`). Each row: URL, title, changed, kind, licence, content hash. `kind` keeps a later events adapter possible.

### Deletions and staleness (FED-A1, FD1)
- **D-05 Pull, with a stated longest delay:** the list is computed live and cache-tagged by item and group; a page deleted, made non-public, or whose group stops being public leaves the list at once (phase 7 D-13's rule). On every pull the hub re-fetches each listed page signed out and deletes its copy and that copy's vectors when the page is missing from the list or the signed-out fetch fails. Sites never push (under A they hold no key to the hub). The record names the longest a removed page can stay on a hub: the pull interval (a setting). Deletion is new work: today's importer removes nothing (unverified, code reading: `RefreshFromSource.php:105-180`; no cron or queue in `localnodes_import`).
- **D-06 Honest deletion wording:** never "removed everywhere" or "gone at the next read"; the line names the interval. W15 (11-05, every claim true on the day a page ships) is the row that applies, not F20 (conflict 4). The wording a site's members read about this is a public promise and so his (H4); it binds only when a hub goes public, so it is attached to the garden-first line in `questions/INDEX.md` (lead's edit, 11-24), no separate file; the record's wording is the working draft.

### How a hub holds and cites a page (FED-A2)
- **D-07 Imported Topics on the hub (working assumption, spike first):** the hub stores each fetched page as a local Topic through the importer (source URL, licence, attribution already recorded: unverified, code reading `TopicFactory.php:259-280`), set to `public` in a `public` hub group (the importer's default is `group`, `:398`). So `ai_search`'s local-entity check and our root-relative citation rule work unchanged (unverified, not spiked: STACK marks it U). New work: a source-site field on the citation and "from ‹site›" on every citation (v4 phase 36 criterion 1); the citation links to the hub's copy, which names and links the original. Fallback if the spike fails: a remote-page entity with its own access handler (ARCHITECTURE's version, conflict 6), which changes the loader, the citation class and the leak tests.
- **D-08 No loops:** a hub's copies never appear on the hub's own list as its own pages; a copy carries the source site id; deletion always follows the source site's list (FD5). Hub-to-hub is not designed (D-12).
- **D-09 Consent and discovery:** a site names its hubs and a hub names its sites; a hub reads a site only when each lists the other. No central registry. The list is on by default with an empty hub list. daoURI is an optional extra, never the way to discover (conflict 7). His 11-23 sketch ("come connected", and maybe with an opt-out) was for B and is recorded, not applied.
- **D-10 Embeddings:** the hub re-embeds with its own model, stores the model id and dimensions with each vector, and re-embeds only when the content hash changes. The record carries the cost formula (pages × changes × hubs, FD3) with today's model as an example, labelled unverified.

### Alignment with v4 and his riffs (FED-A2, FED-A3)
- **D-11 V4-NOTES proposals:** FED-01: discovery from the site's list and the hubs it names, daoURI optional (it exists only with web3 on, and phase 7 D-18(a) found it would publish that a members-only group exists); D-03's never-shared list becomes a test; the source site is named on every citation. FED-03: not designed here; nesting stays parked under G7 (11-12, he said the point needs a wider view).
- **D-12 His riffs listed, none made a rule:** under his 11-24 remark that he was just spitballing and using the lead as a sounding board (`owner-rulings-1124.md:23`): hub ownership (his view: mostly the project team to bootstrap, with instances that can be handed over; lane view: owned by its member sites, one vote per site), hub-to-hub reading (lane view: copy pages, never forward live questions), hubs offering hosting (same work as v4 phase 37's packaging, plus pricing, which is his), hub owners. Each gets the lane's view and what it would need. **AT Protocol is listed separately**, as "still open, his" (`owner-rulings-1124.md:31`), not under that remark (conflict 2): lane view only (events only, optional, poster-level facts, no attendee lists, an honest deletion line, FD4, M3); no question file and nothing waits on it.
- **D-13 G6 and the hub owner (phase 7 D-18(e)):** quote G6 (11-12) with his reply (he agreed, and liked that groups can nest inside groups at every level). "Nobody owns it, pays for it or sets its rules" is the lead's agreed text (TA:86), not G6's row. Lane reading: each hub is an ordinary site, owned the way G6 describes any site; the web of lists, with no registry, still has no owner. The record lists both sides and this reading; it does not resolve it as a rule.

### Paper test, web3-off and owner sort
- **D-14 Paper test:** co-op house: nothing (a `community` group, phase 1 D-12); members-only or secret groups: nothing, not even the name (G1, G11 as a lead row); market vendor, maker studio, meetup chapter, online guild, giving project: only `public` items in a `public` group (events: name, time, place); decisions in all six: none; web3-off: the same, only daoURI discovery is missing. Quote G1, G3 (11-12) with register row and date; none called open.
- **D-15 Owner sort (11-24 rule):** no new question file. B is a (c) only if someone wants it (the closed ARCH-04 says so). The first public hub (who runs it, who pays its AI bill) is spending and a new public project (H4), tied to garden first, already in front of him. Two latent items are attached to the garden-first line in `questions/INDEX.md` (lead's edit, 11-24): the deletion wording (D-06) and (withheld from the public copy: a legal question), as a question for the same legal read as phase 7's LQ list. AT Protocol is already on his list. A different reading of G6 would be his only if he rejects the lane's.
- **D-16 Hand-offs (the plans write them):** (a) V4-NOTES: D-11's FED-01 proposals; (b) the stale "C"/"both routes" text at `MILESTONE-ASSUMPTIONS.md:148`, `FEATURES.md:301` (record only, research files not edited); (c) `ARCHITECTURE.md:560` "register line 296" → 301, recorded with phase 7 D-18(c); (d) a TODO-MAP item for the spike "do imported copies pass `ai_search` and the leak tests unchanged", and the run check "can the anonymous account read a `public` item inside a `community` group".

### Claude's Discretion
Section order, table shapes and the check script's form, following phases 5 to 7.

### Folded Todos
None.
</decisions>

<canonical_refs>
## Canonical References
- `.planning/workstreams/architecture/ROADMAP.md` (phase 8, amended 11-24), `REQUIREMENTS.md` (FED-A1..A3)
- `.planning/RULINGS-REGISTER.md` (G1, G3, G4, G6, G7, G11, H4, H6, W1, W15, F13, line 301)
- `~/Code/localnodes/lead-handoff/questions/INDEX.md`; `questions/closed/ARCH-04-hub-reads-other-sites.md`
- `.planning/research/regen-1124/federation-and-hubs.md`, `owner-rulings-1124.md`
- `.planning/workstreams/architecture/research/` PITFALLS FD1-FD6, M3; ARCHITECTURE §9; STACK; FEATURES
- Phase 1 D-11, D-12; phase 5 D-19; phase 7 D-12 (amended), D-13, D-14, D-18
- v4 `REQUIREMENTS.md` FED-01, FED-03; v4 ROADMAP phase 36 (read only)
</canonical_refs>

<code_context>
## Existing Code Insights
All unverified, code reading: `social_ai_indexing` `PermissionAwareRagTool.php:297-349,421-425`, `RetrievedSource.php:16-18,60-62,108-120,150-154`, `SourceRegistry.php:59-65`; `localnodes_import` `TopicFactory.php:263-278,398`, `RefreshFromSource.php:105-180`; `localnodes_platform.module:182-202`; Open Social `SearchApiGroupAccess.php:121-122`; `ai_search` `SearchApiAiSearchBackend.php:863,1063-1082`.
</code_context>

<specifics>
## Conflicts recorded
1. ARCH-04's letter: A (closed file header, INDEX) against stale C / "both routes" in ROADMAP (amended), MILESTONE-ASSUMPTIONS:148, FEATURES:301.
2. AT Protocol placed under the spitballing quote (ROADMAP, FED-A3) against `owner-rulings-1124.md:31` (separately his); PITFALLS:420 cites a register row that does not exist.
3. G6's agreed text "Nobody owns it" (TA:86) against a hub having an owner and a bill.
4. Deletion wording: ARCHITECTURE:545,556 "Gone at the next pull" against PITFALLS:243; PITFALLS cites F20, W15 applies.
5. ARCHITECTURE:560 "register line 296" (is 301).
6. Hub holds pages as a remote-page entity (ARCHITECTURE:541,554) against imported Topics (STACK:210).
7. FED-01 discovers through daoURI, which a web3-off site lacks.
8. Author in the list (STACK:209) against none (ARCHITECTURE:553).
</specifics>

<deferred>
## Deferred / to research (phase 8 research)
- Spike, on paper: do imported Topic copies pass `ai_search`'s local-entity check and our leak tests unchanged?
- Can the anonymous account read a `public` item inside a `community` group in Open Social 13.1.0 (decides whether the group check is the only barrier)?
- Spike S7 and Qdrant per-collection keys on 1.13.2 vs 1.20.x (route B only); text recovery from embeddings (FD2).
- AT Protocol deletion behaviour (record only).
- (withheld from the public copy: a legal question) (questions only, no legal conclusion).
</deferred>
