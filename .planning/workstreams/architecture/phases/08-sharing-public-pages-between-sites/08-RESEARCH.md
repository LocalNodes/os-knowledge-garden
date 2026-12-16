# Phase 8: Sharing public pages between sites - Research

**Researched:** 2026-11-24
**Domain:** the list a site publishes of its public pages; how a hub reads, holds, cites and deletes them; his hub riffs. Documents only: nothing built, installed, run against a site, committed or sent.
**Confidence:** MEDIUM. File facts are firm. Every statement about what code *does* is "unverified, code reading" (u) and none is rated HIGH. External facts are `[CITED]` from the page named. No legal conclusion anywhere.

Tags: `[VERIFIED: path:lines]` = opened with `Read` this session, values quoted. `[printed]` = shown with `sed`, `grep`, `cat` or `curl`. `[CITED: url]` = a page fetched this session. `[ASSUMED]` = not checked. Short names: `CONTEXT` = this folder's `08-CONTEXT.md` (cited by id, not copied); `CUSTOM` = `html/modules/custom`; `OS` = `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/profiles/contrib/social`; `CONTRIB` = `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib`; `FH` = `.planning/research/regen-1124/federation-and-hubs.md`; `REG` = `.planning/RULINGS-REGISTER.md` (last commit `ec8be86b`); `LHQ` = `~/Code/localnodes/lead-handoff/questions`. The `research-plan` / `research-store` seam was not run (its cache writes land outside the one permitted output path); nothing was committed; the firecrawl, gsd-browser and gsd-workflow servers failed to connect, so public pages were read with `curl` and a summarising fetch. This file is about 68 KB against the ~50 KB target: the check script is 16 KB of it and the Validation Architecture text is the rest (07-RESEARCH.md is 76 KB).

<user_constraints>
## User Constraints (from CONTEXT.md)

CONTEXT is locked and unchanged this session (read in full); it is not copied.

### Locked decisions
D-01 route A only (working assumption, ARCH-04 closed (b) A) · D-02 one signed-out check · D-03 allow-list of kinds, never-shared list · D-04 custom read-only route, row format · D-05 pull with a stated longest delay · D-06 honest deletion wording · D-07 imported Topics on the hub, spike first · D-08 no loops · D-09 mutual listing, no registry · D-10 hub re-embeds, hash-gated · D-11 V4-NOTES proposals, FED-03 parked · D-12 riffs listed, none a rule, AT Protocol separate · D-13 G6 and the hub owner, both sides · D-14 paper test · D-15 owner sort, no new question file · D-16 hand-offs (a)-(d). Conflicts 1-8 carried.

### Claude's discretion
Section order, table shapes, the check script's form.

### Deferred (settled below)
Imported-copy spike on paper; anonymous view of a `public` item in a `community` group; Qdrant keys by version and text recovery (route B); AT Protocol deletion; licence questions (named only).
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research support |
|----|-------------|------------------|
| FED-A1 | Site publishes public pages, hub reads them, nothing private leaves, deletions propagate | items 1, 2, 7; C3-C6, C10, C12; paper test; sequence |
| FED-A2 | Citing another site's page; alignment with v4 FED-01, FED-03 | item 1 touch list; C7, C8; hand-offs |
| FED-A3 | His riffs listed with the lane's view and needs, none ruled | riffs table; item 4 |
</phase_requirements>

## Project Constraints (from CLAUDE.md)

Read this session. Config is module YAML (`config/install/`, `hook_install()`): the allow-list of kinds, pull interval, hub list. No `hook_update_N()` for config, no `drush config:set` in `docker/entrypoint.sh`, no `config:import`, nothing in `config/sync/`. A hub reader is an optional module switched on by an env var like `WEB3_ENABLED` (the name is the record's). Other people's code only by a patch in `patches/` with `patches/issues/<name>.md`: route A needs none, route B needs an `ai_search` patch. Ours: `localnodes_import`, `social_ai_indexing`, `localnodes_platform`. Keep a diff to what its plan says (V9). No question file.

## Summary

CONTEXT D-01..D-16 stand. Research settles the seven deferred items and adds fourteen corrections (C1-C14). **(1)** Imported Topic copies on a hub pass `ai_search`'s local-entity check and our citation guard unchanged, provided the import run's visibility is `public` and the hub group is `public` (u; the spike must still run). A source-site field on the citation touches nine places, none of them the access path. **(2)** The anonymous account **can** view a `public` item inside a `community` group (u): neither the visibility permission nor Group's node access reads the group's own visibility, and Group allows an item if *any* of its groups allows it. D-02's "every group it is in can be viewed" is therefore the only barrier, and the co-op house row rests on it. **(3)** Qdrant per-collection keys exist since v1.9.0, so the pinned v1.13.2 has them: D-01's "a Qdrant upgrade" is not needed for the wall. **(4)** AT Protocol deletes are real operations with no tombstone; copies in consumers that ignore the spec can persist. **(5)** Eight licence and copyright questions are named (LQ-10..LQ-17), beside phase 7's LQ-1..LQ-9. **(6)** CONTEXT's code citations hold; conflicts 1-8 are confirmed and sharpened. **(7)** The deletion sequence has three cases D-05 is silent on (list unreachable, "fetch fails" meaning gone versus cannot tell, consent withdrawn), and the longest delay is more than the interval because the importer's fetcher waits one second between requests to a host.

**Owner sort:** nothing here is a (c) not already in front of him. The deletion wording, the licence read and who runs and pays for the first hub are attached to the garden-first line in `LHQ/INDEX.md` (read). Route B is a new (c) only if someone wants it. AT Protocol is already his. No question file; none drafted.

**Primary recommendation:** write `08-DECISION-RECORD.md` from CONTEXT with C1-C14, the row example, the nine-step sequence with its three explicit cases, the citation touch list, the cost formula (numbers labelled unverified), LQ-10..LQ-17, and the fixed section names in Validation Architecture.

## Corrections and refinements (read before planning)

| # | CONTEXT or earlier text says | Found | Effect on the record |
|---|---|---|---|
| C1 | ROADMAP criterion 1: "both routes into one hub" | Only the owner-gate line was amended 11-24; criterion text still says "(both routes into one hub, the public feed and hub pull first)" [printed]. The closed ARCH-04 file's header says (A); its body still says "Lane's recommendation: **C**, built as A first" [printed]. | Conflict 1 gains two places. Write "closed as a working assumption, A"; the body's C reads as "A first, B when the cost is real". Record only. |
| C2 | D-01: route B adds "a Qdrant upgrade" | Granular keys "Available as of v1.9.0" [CITED: qdrant.tech/documentation/security/]; `image: qdrant/qdrant:v1.13.2` [VERIFIED: `docker-compose.yaml:172`] with no api key at `:171-181`. | No upgrade for keys. B still needs `jwt_rbac`, an admin `api_key`, a collection per site and the `ai_search` patch. |
| C3 | D-03 events "name, time and place only"; D-04 row has no time or place | The importer copies a whole page body (`TopicFactory.php:234-236` `'body' => ['value' => $page->html ...`) (u); an event page carries its description. | Rows of kind `event` carry a small `event` object; the hub builds the event copy from the row, never from the fetched page. For the lead to accept. |
| C4 | D-05: "deletes ... when the signed-out fetch fails" | `SafeFetcher` reports `bot_challenge` and "the host is not asked again" [VERIFIED: `SafeFetcher.php:28-35`] (u); failures include timeouts and 5xx. Phase 7's CL-7 splits Absent from Unknown. | Split into gone (401, 403, 404, 410, redirect to a login or another host: delete) and cannot tell (5xx, timeout, DNS, challenge: hide and retry). A refinement of D-05's intent. |
| C5 | D-05 names the interval as the longest delay | `public const MIN_HOST_INTERVAL = 1.0;` [VERIFIED: `SafeFetcher.php:62`] (u): re-fetching N pages takes at least N seconds; the list route may be cached. | Longest = list max-age + pull interval + the pull's run time. The wording names the interval; the record adds the rest. |
| C6 | D-08: copies never on the hub's own list | `isImportedPage()` is true when an import item with an imported outcome points at the node [VERIFIED: `localnodes_import/src/Service/ReportAudience.php:44-54`] (u). | Exclude every such page from the list: hub copies and a site's own imports of third-party pages (register row L1, 11-04). Also `authorName()` returns '' for imported pages only through that test (`RetrievedSource.php:117-119`) (u): a hub reader that skips the importer's item rows would print the importing account's name, against D-03. |
| C7 | D-07: "from ‹site›" | The importer's site name is `siteName: mb_substr(self::metaContent($document, 'og:site_name') ?? $host, 0, 255)` [VERIFIED: `WebPageExtractor.php:109`], stored in `field_source_attribution` (`TopicFactory.php:278`) (u): site-controlled and editable on the hub; `RetrievedSource.php:108-111` already says the credit "may be left blank". | The citation's site name and id come from the hub's own record of the site (mutual list, D-09), stored with the copy. |
| C8 | D-10: "re-embeds only when the content hash changes" | "Caches query-side embeddings, never index-time ones" [VERIFIED: `EmbeddingCacheSubscriber.php:23`] (u). | The hash gate is new work. FD3's "pages x sites x changes" and D-10's "pages x changes x hubs" are one formula (Embedding cost). |
| C9 | Embedding price | The pricing page lists `gemini-embedding-001`: "$0.15" standard, "$0.075" batch per 1M input tokens [CITED: aistudio.google.com/docs/pricing, 2026-11-24]. The server uses `gemini__models/gemini-embedding-2` [VERIFIED: `search_api.server.ai_knowledge_garden.yml:18`]. | No observation of `-2`'s price; `-001` is a labelled stand-in. |
| C10 | FD1 (`PITFALLS.md:243`): "re-checks the source URL as signed-out before showing a snippet" | D-05 re-checks per pull, not per answer. | The record says so; the longest delay is the honest figure. |
| C11 | `LibraryWriter` as a model | `public const VISIBILITY_FOLDERS = ['public' => 'public', 'community' => 'members', 'group' => 'group-only'];` [VERIFIED: `LibraryWriter.php:50-54`] (u): tests the visibility value only. | Do not reuse for the list; a precedent for licence keys in row front matter only. |
| C12 | D-02 "every group it is in can be viewed" | Group's handler stops at the first allowing group: `if ($result->isAllowed()) { break; }` (`CONTRIB/group/src/Plugin/Group/RelationHandlerDefault/AccessControl.php:189-195`) (u). | "Every group" is our check; write it once (phase 1 D-11's service) for the list, the guard and the tests. |
| C13 | v4 phase 36 | It also carries FED-02 (cross-node funding) and FED-03's arbitration [printed: `v4/ROADMAP.md:963-965`, `REQUIREMENTS.md:160`]. | Untouched here; D-11 parks nesting. |
| C14 | TODO-MAP row 28 maps the hidden-group-name todo to phases 7 and 8 | Phase 7 folded it. | Phase 8's share: the list never names a hidden group (D-02, D-14). |

**CONTEXT code citations, re-read (all (u)):** `RetrievedSource.php:16-18,60-62,108-120,150-154`, `SourceRegistry.php:59-65`, `PermissionAwareRagTool.php:297-349,421-425`, `RefreshFromSource.php:105-180` (a failed fetch marks the item failed and keeps the Topic, `:133-135`), `localnodes_platform.module:182-202`, `SearchApiAiSearchBackend.php:863,1063-1082`, `RestApisStayOffTest.php:28` (`private const OFF = ['rest', 'jsonapi'];` [VERIFIED, Read]) hold (line ranges re-read this session, no value quoted for these six). `TopicFactory.php:263-278` shifted to `:259-280`; `:398` holds: `'field_content_visibility' => $run->get('visibility')->value ?: 'group',` [VERIFIED]. `SearchApiGroupAccess.php:121-122` holds: `// We should allow access to all group types without visibility.` / `$or->addCondition($visibility_field->getFieldIdentifier(), NULL, 'IS NULL');` [VERIFIED]. `search_api.index.social_posts.yml:104-111` holds: `bundles: default: false selected: - event - post - topic` [VERIFIED]. No cron or queue in `localnodes_import` (grep for `hook_cron`, `QueueWorker`: none) [printed].

## Item 1: do imported Topic copies pass `ai_search` and our citation guard unchanged?

**Yes on code reading, with three conditions; the spike must still run (not run here).** All (u).
1. `ai_search` loads the local entity named by `drupal_entity_id` and returns `$entity->access('view', $this->currentUser)`; "If the entity fails to load, assume false." [VERIFIED: `SearchApiAiSearchBackend.php:1063-1082`]. A copy is a local node the hub's own indexing embeds, so the check runs on a real node.
2. Our guard `isAllowed` (`PermissionAwareRagTool.php:297-329`) needs node view access, every group viewable, and `field_content_visibility` in `['public']` (anonymous) or `['public','community']`; the query filter adds the same (`PermissionFilterService.php:175-179`).
3. **Conditions:** (a) the import run's `visibility` is `public` (the fallback is `group`, `TopicFactory.php:398`: a run setting, not code); (b) the hub group is a `public` flexible group; (c) the Topic is published (`:397`). Imported Topics are indexed like any Topic (`social_posts` selects `topic`; the factory notes tracking "doesn't read the flag", `:408-409`).
4. **Author:** blank for imported pages (`RetrievedSource.php:117-120`), so no source member's name appears (conflict 8 holds); see C6.
5. **Deletion:** `Index::trackItemsDeleted` calls `getServerInstanceIfAvailable()?->deleteItems($this, $item_ids)` in the same request (`CONTRIB/search_api/src/Entity/Index.php:1324-1344`); the backend's `deleteItems` calls the vector provider (`SearchApiAiSearchBackend.php:538-542`). A vector-service failure is not handled in what was read: retry it.
6. **Cached answers:** the AI overview cache entry is tagged with each source entity's own tags (`AiOverviewController.php:189-193`, `ANSWER_TTL = 86400`, `:56`), so deleting a copy invalidates entries that cited it. The chat answer is not cached.

### What a source-site field on the citation touches

Heading used by the record; in the record each row says "unverified, code reading" on its own line (V8). A new optional constructor argument (site name and hub site id, default '').

| # | Place (all (u)) | Touch |
|---|---|---|
| 1 | `RetrievedSource.php:42-50`, `fromEntity` `:75-93` | new parameter after `$author`; read from the hub's record (C7) |
| 2 | `RetrievedSource::toArray` `:176-178` (`get_object_vars`) | flows into `PermissionAwareRagTool::finish` `:648`, structured output and registry |
| 3 | `CitedAnswer::linkTexts` `:167-187`, Sources line `:144-145` | the "from ‹site›" text, answer path only (as `$with_author`) |
| 4 | `AiOverviewService.php:484-485` | overview titles come from `linkTexts` without authors; a site name is allowed (a site, not a person); plans decide |
| 5 | `CitationInvariants.php:80-110` | pattern `^- \[(\d+)\] \[(.+)\]\((\S+)\)$` accepts any text; link texts stay distinct; URL stays root-relative (`:94`): the citation URL is the copy's, never the origin's |
| 6 | `LeakDoors::build` `:41-46` | registry door maps only `key`, `title`, `author`, `url`: a new field is not scanned unless added |
| 7 | `scripts/verify_cited_answers.php:936` | explicit `'author' => $source->author` record |
| 8 | `PermissionAwareRagTool::renderBlock` `:671-681` | model-facing text: no origin URL; a note may copy `sharedFrom` (`:357-370`) |
| 9 | tests | `RetrievedSourceTest.php:106` (`'author' => ''`), `CitedAnswerTest`, `CitationMarkdownRenderTest`, `LeakDoorsTest`, `CitationAuthor*Test` |

Not read: `CitationRewriter.php`, `SupportCheck.php`, `CitationRewriteSubscriber.php` (grep found no use of `author` there; plans re-grep).

## Item 2: can the anonymous account view a `public` item inside a `community` group?

**On code reading, yes; only the group's own view check refuses.** All (u).

| Step | What decides | Evidence |
|---|---|---|
| Group `community` | anonymous lacks `view community flexible_group group` | install grants anonymous only `'view public flexible_group group'` [VERIFIED: `social_group_flexible_group.install:20-25`]; `forbiddenIf(!$account->hasPermission("view $visibility {$entity->bundle()} group"))` for `public` and `community` [VERIFIED: `social_group_flexible_group.module:323-328`]. Group view refused. |
| Item `public` | anonymous holds the visibility permission | `'view node.topic.field_content_visibility:public content'` [VERIFIED: `social_topic.install:19-24`]; `EntityAccessHelper::entityAccessCheck` allows on `hasPermission` (permission built `view %s.%s.%s:%s content`) [printed] |
| Group's node access | the anonymous *group role* holds the node permission in every flexible group | `permissions: - 'view group' ... - 'view group_node:topic entity'` [VERIFIED: `group.role.flexible_group-anonymous.yml:14-19`]; the handler checks that permission only (`AccessControl.php:176-195`) [printed], never the group's visibility field |
| Our hook | forbids only when private | `$private` is true for visibility `group`, bundles `closed_group`/`secret_group`, or group visibility `members` [VERIFIED: `localnodes_platform.module:183,193-194`]: a `public` item in a `community` group is neutral |
| Decorators | `social_event_managers` acts only on `update` (`EventsGroupContentAccessControl.php:62-67`) [printed] | no effect on view |
| Existing tests | `LeakMatrixRagTest.php:264-` precondition "a signed-in non-member can read S-COM by its address"; no fixture of a public item in a `community` group for P-ANON [printed] | the anonymous case is not asserted anywhere |

**Consequence.** D-02's group clause is the only barrier. The co-op row says nothing of the house is listed. A group with no visibility value is also viewable (the group hook returns neutral when the field is empty, `:315-318`, and the anonymous role holds `view group`), hence "exactly `public`", and a bundle without the field (closed and secret types) is never listed. Whether a form can *produce* the combination depends on `field_group_allowed_visibility` (default values `public`, `community`, `group` [printed: `field.field.group.flexible_group.field_group_allowed_visibility.yml:17-23`]); the importer bypasses forms. The run check for TODO-MAP: a kernel test that as anonymous expects TRUE for the Topic and FALSE for its `community` group.

## Item 3: route B only (Qdrant keys by version; text recovery)

Route B stays "what it would add" (V13: the section says it returns to him as a new (c)).
- **Keys.** "Granular Access API Keys Available as of v1.9.0 ... assign read or write permissions on individual collections"; open source needs `api_key` plus `jwt_rbac: true`; HS256 signed with the `api_key`, "If your api_key changes, all existing tokens will be invalid"; `{"collection": "my_collection", "access": "rw"}` or `r` [CITED: qdrant.tech/documentation/security/]. v1.13.2 and v1.20.x are both after v1.9.0: **no version difference.** The releases page lists v1.20.2 as latest, newest date seen 2026-11-16 [CITED: github.com/qdrant/qdrant/releases].
- **Row-level limits are gone.** Maintainer: "Payload filters were deprecated in ...v1.16.0 as they had problems with write operations we could not easily solve"; inside one collection separation is application-level "as of now" [CITED: github.com/orgs/qdrant/discussions/7987, 2026-01-26]. 1.13.2 still had them; neither is a wall. The wall is one collection per site plus its key.
- **What B touches (effort unmeasured; spike S7 measures it).** The backend drops a result whose entity does not load (`:1069-1072`); `loadFromDrupalId` accepts only `entity:(node|comment)/id` (`:422`); `RetrievedSource` needs `entityId >= 1` and a root-relative URL (`:54-62`); `CitationInvariants:94` refuses other URLs. A patch in `patches/` plus draft issue. Today one collection `knowledge_garden` per site (`search_api.server.ai_knowledge_garden.yml:16`), no key set (u).
- **Text recovery (FD2).** "a multi-step method that iteratively corrects and re-embeds text is able to recover 92% of 32-token text inputs exactly ... recover important personal information (full names) from a dataset of clinical notes" [CITED: arxiv.org/abs/2310.06816, 2023-10-10]. Shown for two older models and short inputs; nothing measured for `gemini-embedding-2` at 3072 dimensions with 384-token chunks (no observation). Rule: treat a vector as the text it came from. `include_raw_embedding_vector: true` (`search_api.server.ai_knowledge_garden.yml:29`) means a route that exposes stored vectors exposes text-equivalent data. Route A never publishes vectors (D-03).

## Item 4: AT Protocol deletion (record only; separately his)

- "Record deletion is supported without leaving a trace or 'tombstone' of previous contents." [CITED: atproto.com/specs/repository]
- Commit operations have `action` `create`, `update` or `delete` (`cid` null for delete); mirrors must "respect repository updates (eg, record deletion) ... in a timely manner (within seconds or minutes)" [CITED: atproto.com/specs/sync].
- "Records that have been requested to be deleted ... may still exist elsewhere if they were processed by a Relay and ingested into another application or data model that does not follow the atproto spec"; "Full records are deliberately not included with delete events" [CITED: atproto.com/guides/account-lifecycle].
- **For the riff row:** deletes are first-class and conforming services drop the record; copies in non-conforming consumers can persist; "removed everywhere" can never be promised (FD4, W15). Lane view: events only, optional, name, time, place, no attendee lists (M3), credentials a H4 matter. "Still open, his" (`owner-rulings-1124.md:31` [printed]); no question file; nothing waits.

## Item 5: licence and copyright questions (named only; no legal conclusion)

Phase 7 uses LQ-1..LQ-9; phase 8 continues at LQ-10 so one list goes to one read (INDEX: "for the same legal read"). Legal is his (H4 (11-13): "legal"). G4 (11-12) is about a person who left keeping their own pages; it is quoted as written, not as a ruling on hub copies.

| Id | Question for counsel | Beside |
|---|---|---|
| LQ-10 | (withheld from the public copy: a legal question) | LQ-6, LQ-8 |
| LQ-11 | (withheld from the public copy: a legal question) | LQ-8 |
| LQ-12 | (withheld from the public copy: a legal question) | LQ-8 |
| LQ-13 | (withheld from the public copy: a legal question) | LQ-8 |
| LQ-14 | (withheld from the public copy: a legal question) | LQ-8 |
| LQ-15 | (withheld from the public copy: a legal question) | LQ-5, LQ-6, LQ-9 |
| LQ-16 | (withheld from the public copy: a legal question) | LQ-1, LQ-2, LQ-5 |
| LQ-17 | (withheld from the public copy: a legal question) | LQ-8 |

The record states "no legal conclusion", points to phase 7's LQ-8 and LQ-9, and names no lawyer engagement (withheld from the public copy: legal work).

## Item 6: conflicts 1-8 and research lines this phase corrects

| N | Verdict | Note |
|---|---|---|
| 1 | confirmed, two more places | C1. Also `owner-rulings-1124.md:30` ("pull, the shared public pair, or both") is a historical list, not the register. |
| 2 | confirmed | ROADMAP criterion 3 and `REQUIREMENTS.md:65` (FED-A3) put AT Protocol under the spitballing quote; `owner-rulings-1124.md:23` lists hubs, hub owners, hub-to-hub search and hosting under it, `:31` lists AT Protocol under "Still open, his". `PITFALLS.md:420` cites "(register)": a grep of `REG` for "at protocol" and "atproto" found nothing [printed]. |
| 3 | confirmed | TA:86: "Nobody owns it, pays for it or sets its rules" is about "the mixed, place-wide umbrella" that "is not a site"; TA:108 his reply [printed]. G6's row: "the town-wide layer is a later directory of sites". Both sides listed (D-13). |
| 4 | confirmed | `ARCHITECTURE.md:545` "Gone at the next pull", `:556` "a page missing from the next list is deleted"; `PITFALLS.md:243` cites F20, the vote-wording row [printed]. W15 (11-05) applies with its status cell; H4's "the wording of public promises" is the independent hook. |
| 5 | confirmed | `ARCHITECTURE.md:560` "register line 296" is 301; also `MILESTONE-ASSUMPTIONS.md:59,125` (phase 7's DIR-MA-LINE). |
| 6 | confirmed | `ARCHITECTURE.md:541,554` remote page entity against `STACK.md:210` imported Topics, "U until spiked": item 1 is that spike on paper. |
| 7 | confirmed | v4 FED-01 (`REQUIREMENTS.md:158`) "how it discovers B (through daoURI)"; phase 7's DIR-V4-DAO covers DAO-01. |
| 8 | confirmed | `STACK.md:209` has "author and host credit exactly as printed"; `ARCHITECTURE.md:553` has none. D-03 and C6 settle it: no author. N4's "as printed" is books and podcasts on the directory, not page authors. |

**Research lines this phase corrects (named in the record; files not edited):** PITFALLS FD1 ("tombstone entry, or push": D-05 chose absence plus a signed-out re-fetch), FD2 (inversion "UNVERIFIED" now a cited abstract; payload limits now a quoted maintainer answer), FD3 (formula), FD4 (deletes exist; copies elsewhere may persist), `:420` (missing register row); ARCHITECTURE §9 "Withdrawal" row and `:541,554,556,560`; STACK `:209` (author), `:216` (key line confirmed); FEATURES `:301`; MILESTONE-ASSUMPTIONS `:148`; ROADMAP criterion 1; the closed ARCH-04 body.

## Item 7: design notes the record needs

### The list's row format (D-04)

Heading used by the record: `## The list row`. Rows are on the list's own host only; a hub refuses another host. `kind` values are proposed: `topic`, `event`, `page`, `book`, `group`. Licence values are the import field's keys [VERIFIED: `field.storage.node.field_source_license.yml:15-29`: `not_stated`, `cc_by_4_0`, `cc_by_sa_4_0`, `cc0_1_0`, `all_rights_reserved`]; member-written pages have no licence field, so the value is a site setting, default `not_stated` (LQ-11). No author, no profile, no attendee count.

```json
{ "site": { "name": "Maple Street Co-op", "hubs": ["https://garden.example"], "directory_link_back": true,
            "generated": "2026-11-24T18:00:00Z" },
  "pages": [
    { "url": "https://maple.example/topic/12", "title": "How we run meetings", "changed": "2026-11-20T09:14:00Z",
      "kind": "topic", "licence": "not_stated", "hash": "sha256:9f2c0a" },
    { "url": "https://maple.example/event/7", "title": "Seed swap", "changed": "2026-11-18T12:00:00Z",
      "kind": "event", "licence": "not_stated", "hash": "sha256:41b7e3",
      "event": { "starts": "2026-11-24T19:00:00-07:00", "ends": "2026-11-24T21:00:00-07:00", "place": "Maple Street Hall" } } ],
  "next": null }
```
`hash` is the site's change signal over what a signed-out visitor sees; the hub keeps its own hash of the text it extracted (that one gates embedding, C8). The route is custom and read-only; REST and JSON:API stay off.

### Pull and deletion sequence (D-05)

Heading used by the record. **(refinement)** marks cases D-05 is silent on.
1. **Site, at the change.** A page is deleted, unpublished or made non-public, or a group it is in stops being `public` or is deleted. The cache tags the list carries (`node:ID`, `group:ID`, the group-content list tag) are invalidated (u).
2. **Site, next list request.** The list is recomputed live: signed-out test (D-02), allow-list (D-03), not an imported page (C6). The row is gone. "At once" means from the first request after the change plus any max-age on the route (none or short; a setting).
3. **Hub, each pull (interval is a setting).** Fetch each named site's list as a signed-out client with `SafeFetcher`'s limits (ports 80/443, 5 MB, 3 redirects, 10 s, honest User-Agent) (unverified, code reading). If the site's list no longer names this hub, treat every row as gone (step 6) **(refinement: consent withdrawn)**.
4. **If the list is unreachable or malformed** (not 200, or wrong shape): delete nothing by absence, go on to step 5 per stored copy; after N such pulls (a setting) hide the site's copies **(refinement: list unreachable)**. A valid empty list means every page left: delete all.
5. **Per row and per stored copy, fetch the page signed out.** Same canonical URL, no login redirect: keep. Gone (401, 403, 404, 410, redirect to a login or another host): step 6. Cannot tell (5xx, timeout, DNS, bot challenge): unpublish now and retry next pull; after M tries treat as gone **(refinement)**.
6. **Delete the copy.** Node delete removes its group relationship (`group_entity_delete`, `group.module:448-455`), calls the server's `deleteItems` for its chunks in the same request, and invalidates cached overviews (item 1, points 5-6). Retry the vector delete if the service is down.
7. **Absence rule.** A stored copy with no row on a valid list is deleted even if not fetched this pull.
8. **New or changed rows.** Create or refresh the Topic through the importer path (run visibility `public`, hub group `public`); store site id, row URL, list hash, copy hash, model id, dimensions, chunk size. Re-embed only when the copy hash changed (C8). Events come from the row (C3).
9. **Name the longest.** A removed page can stay on a hub at most: list max-age + pull interval + the pull's run time. For one host that is at least pages x `MIN_HOST_INTERVAL` (1.0 s) if fetching is one at a time (C5): 6,000 pages need at least 100 minutes (unverified). Answers already given are not taken back; the wording says so.

### Embedding cost (D-10, FD3)

Heading used by the record. **All numbers unverified; sizes are assumptions.**

`cost(hub) = price_per_token x tokens_per_page x k x SUM over the sites that hub reads of (pages x changes in the period)`; `total = SUM over hubs`: a site read by n hubs is embedded n times (what route B would save). `k` covers overlap and contextual text: `chunk_size: '384'`, `chunk_min_overlap: '50'`, `contextual_content_max_percentage: '30'` [VERIFIED: `search_api.server.ai_knowledge_garden.yml:24-26`], so overlap is about 384/(384-50) = 1.15 and contextual text up to 1.3 more: k about 1.5 (how contextual chunks add text was not read).

Example: 20 sites x 300 pages = 6,000 pages; 1,000 words = about 1,300 tokens (`[ASSUMED]` 1.3 a word); k = 1.5: 11.7 million tokens for a first pass, **about $1.76 standard or $0.88 batch** at the stand-in `-001` price (C9). With 10% of pages changing a month, about $0.18 a month per hub. Embedding is not the cost that bites; the request count and the hub's answer bill are (who pays the hub's AI bill is in front of him with garden first).

## Architecture

| Capability | Primary tier | Secondary | Rationale |
|---|---|---|---|
| The list | API / Backend (optional Drupal module) | CDN (no cache beyond the named interval) | one code path with the page's own access (phase 1 D-11) |
| Hub fetch, diff, delete | API / Backend (cron or queue) | Database | long-lived process: use `RetrievalAccessCache`'s fresh-access discipline (u) |
| Copy storage and index | Database; search backend | — | imported Topics (D-07) |
| Citation with source site | API / Backend (`social_ai_indexing`) | — | item 1 |
| Settings and wording | Frontend server (Drupal render) | — | plain words (W1); chain facts only in "How this works" |

```
SITE                                         HUB (an ordinary site, reader on)
change --cache tags--> list route <--GET, signed out-- pull (interval)
 (D-02, D-03, not imported)  rows: url,title,changed,   |  site names hub? list ok? page still public?
                             kind,licence,hash [+event] |   gone -> delete copy + chunks   cannot tell -> hide, retry
                                                        v
                                    importer path: Topic (public, hub group public) + bookkeeping
                                                        | copy hash changed? -> embed with hub's own model
asker -> assistant -> PermissionAwareRagTool -> isAllowed -> RetrievedSource(+site) -> "from <site>"
```

**Stack and hand-rolling.** No package is installed (Package Legitimacy Audit: none; seam not run; SLOP none, SUS none). Reuse `SafeFetcher`, `WebPageExtractor`, `TopicFactory`, `ReportAudience::isImportedPage`, core cache tags, Group relationship deletion, Search API deletion. Do not build: a second privacy test or `LibraryWriter`'s folders (C11), a new HTTP client, a vector cleanup job, a key scheme (route B: Qdrant JWT; `firebase/php-jwt` per `STACK.md:216` is `[ASSUMED]`, run the gate first). **Anti-patterns:** building the list from the index (D-02); site name from page metadata (C7); a failed fetch read as public or as gone without a third state (C4); the origin URL in a citation's `url`.

**Pitfalls (FD1-FD6, M3):** FD1 steps 1-7 and C10; FD2 D-03 and item 3; FD3 store model id and dimensions, hash gate; FD4 item 4; FD5 C6, D-13; FD6 hand-offs; M3 never-shared list, C3. Also: a hostile page instructing the hub's model (existing fences, "data, not instructions", `PermissionAwareRagTool.php:654`) (u); an empty or broken list (steps 4, 7); a changed canonical URL making a second copy (reject a mismatch).

## Paper-test seed (the record writes the full table under `## Paper test`; row labels fixed for V2)

| Group | On the list | What a hub reads | Decisions |
|---|---|---|---|
| co-op house | on the list: nothing of the house; it is a `community` group (phase 1 D-12), so the anonymous account cannot view it (item 2) | a hub reads only the list, which holds none of its pages or its name | decisions: none |
| market vendor | on the list: only `public` items in a `public` group; events name, time, place | a hub reads those rows and the pages behind them, as copies | decisions: none |
| maker space studio | on the list: only `public` items in a `public` group; events name, time, place | a hub reads those rows and the pages behind them, as copies | decisions: none |
| meetup chapter | on the list: only `public` items in a `public` group; chapter events name, time, place | a hub reads those rows and the pages behind them, as copies | decisions: none |
| online guild | on the list: only `public` items in a `public` group; a members-only sub-group adds nothing | a hub reads those rows and the pages behind them, as copies | decisions: none |
| giving project | on the list: only `public` items in a `public` group; fund and vote pages never (D-03) | a hub reads those rows and the pages behind them, as copies | decisions: none |
| web3-off | on the list: the same rows; the list needs no wallet | a hub reads the same; discovery is by mutual listing, only daoURI discovery is missing (D-09) | decisions: none |
| members-only or secret group | on the list: nothing, and the name stays off (G1, G11) | a hub reads nothing of it | decisions: none |

Decisions are never on the list (phase 5 D-19, D-03); a `public` decision is still not listed.

## Register quotes (REG, commit `ec8be86b`; pasted, with his words paraphrased)

Column 3 holds the owner's words, paraphrased here (id counted as column 1); the ruling cell (column 2) is added where column 3 is a lead row, a note or only an approval. Never write "open" beside these ids.

| ID (date) | Column 3 | Ruling cell (column 2) |
|---|---|---|
| G1 (11-12) | narrow the roles so the site does not have to say who else can read; members should feel free to talk without feeling that someone can snoop | Narrow the site-wide roles so they cannot read private groups, instead of telling members who else can read. |
| G3 (11-12) | he asked whether visibility can be set when the decision, the document or any topic is created | Every house member reads; only the roster responds. Each decision, document and topic has its own audience ("This house only" or "Whole community"), starting house-only. |
| G4 (11-12) | he asked whether they could just remove the former member's edit and delete ability and keep their read, and said it seems like their intellectual property | A person who left keeps **reading** the pages they wrote (with replies), and loses edit, delete, comment, reactions and notices. |
| G6 (11-12) | he agreed with the rest of the reasoning, and liked that groups can nest inside groups at every level | One site is one organisation or one network of like groups; a single house is a valid site; the town-wide layer is a later directory of sites. |
| G7 (11-12) | he said that was not entirely true and that the point needs a wider view | Don't say "groups can't nest" (the Subgroup module nests them); nested groups stay parked. |
| G11 (11-20) | lead (decided under the owner's 11-20 rule that leads decide and record): a lead's rule, not his words | A signed-out visitor never sees a members-only group's name. |
| H4 (11-13) | he asked not to be made the bottleneck | Installs and routine publishing do not wait for him. Still his: spending, real money, stable releases, new public projects, opening sign-ups, the wording of public promises, legal, credentials. |
| H6 (11-20) | he wants to be around for design decisions, the look and flow of things, mostly by reviewing design mockups, which seems easiest for him | His loop is look and flow (mockups before a build) plus the short list in H4; leads decide everything else, record it with a reason and report it. |
| W1 (11-20) | (refused the wallet label; memory note): no words of his | Plain words everywhere a visitor or member reads, crypto-literate readers included: no SIWE, multisig, Sepolia, Safe or chain names in labels, buttons or headings; technical facts only in one closed "How this works" disclosure. **CONFLICT in part with F14.** |
| W15 (11-05) | he called it a hard rule (for the landing page superseded by the 11-06 rule and W4; "demo sites are labelled demos" stands) | Every claim is true on the day a page ships; demo sites are labelled demos (D-16). |
| F13 (11-07) | (adopted the "birthday party" north star): no words of his | No member screen shows a wallet, seed phrase, gas, network or token name; amounts in dollars; the host never holds money; crypto-native members are first-class, details one click away. |

G4 is about a person who left; it is not a ruling on hub copies. Register line 301, whole: "Still his, not ruled: the entry states (listed, claimed, has a site, and the lead's hidden draft state); the garden before a demo network site or after; the garden's name; how a hub reads other sites (`R1124/federation-and-hubs.md`)." ARCH-04 is **closed as a working assumption, A** (`LHQ/closed/ARCH-04-hub-reads-other-sites.md` header; `LHQ/INDEX.md` section (b)); the register line is not edited. "Nobody owns it, pays for it or sets its rules" is the lead's agreed text at TA:86, not a register row; his reply is that he agreed with the rest of the reasoning, and liked that groups can nest inside groups at every level (TA:108).

## His riffs (FED-A3; none made a rule) and AT Protocol

His 11-24 remark (`owner-rulings-1124.md:23`): he was just spitballing and using the lead as a sounding board.

| Riff | His words (FH) | Lane view | What it would need |
|---|---|---|---|
| hub ownership | mostly the project team to bootstrap, with instances that can be handed over | Lane view: each hub is an ordinary site, owned the way G6 describes any site; an end state of a hub owned by its member sites, one vote per site | an owner of record and a bill per hub (spending is his, H4); a handover step |
| hub-to-hub reading | "whether hubs connect to each other in searches" | Lane view: copy pages, never forward live questions | a second list kind ("pages this hub holds") with source site id and hop count; deletion follows the source's list only (FD5); not designed |
| hosting offered by hubs | other hubs could offer managed hosting as well | Lane view: same packaging work as v4 phase 37 plus pricing, which is his | the sign-up pipeline is tied to our own server today (FH) |
| hub owners | "who hub owners are" (FH:40) | Lane view: the web of lists, with no registry, has no owner; each hub has one like any site (D-13) | the owner of record above; D-13's reading of G6 |

None is a rule; each stays a riff until he says otherwise.

AT Protocol is listed on its own: "still open, his" (`owner-rulings-1124.md:31`), not under that quote (conflict 2). **G6 and the hub owner (D-13).** Quote G6 (11-12) with his reply: he agreed, and liked that groups can nest inside groups at every level. The agreed text (TA:86) is about the mixed place-wide umbrella, which "is not a site"; a hub is a site. Lane reading: each hub is owned like any site; the web of lists has no owner. A different reading of G6 would be his only if he rejects the lane's. Phase 7's `DIR-G6-PHASE8` (a hosted directory with editors) arrives here and is not resolved.

## Owner sort (is anything a (c) and not yet in front of him?)

Route B: a new (c) only if wanted; nothing built. Garden first, the first public hub, who runs it and pays its AI bill: already in front of him (`LHQ/INDEX.md` "Also his"); the deletion wording and the licence read (LQ-10..LQ-17) are attached there (11-24, read). AT Protocol: already his. Nothing else is a (c): the pull interval, the unreachable-list rule, the event row and the site-name rule are the lane's design, each reversible.

## Member wording drafts (WORDING, LABELS, HOW regions; plain words)

- Deletion (member): "When a page stops being public here, a hub that copied it removes its copy the next time it checks, about every ‹interval›. Until then the copy can still be there, and answers a hub already gave are not taken back." (names the interval, W15; a public promise, so his under H4: working draft.)
- Citation: "From ‹site name›." On the hub's copy: "Copied from ‹site name›. Read the original."
- Setting: "Share our public pages with the hubs we name." "Never shared: decisions, profiles, authors' names, who is coming to an event."
- Web3-off: "This works the same on every site." Labels: Hubs we share with · Sites this hub reads · Share our public pages.
- HOW (disclosure): a site that publishes a daoURI can be found that way as well; the list works without it.

## Hand-offs (labels the notes must carry; V11)

| Label | Lane file | Content |
|---|---|---|
| FED-V4-FED01 | `V4-NOTES.md` | FED-01 (`REQUIREMENTS.md:158`) and phase 36 criterion 1 (`ROADMAP.md:963`): discovery from the site's list and the hubs it names, daoURI optional (web3 on only; would publish that a members-only group exists, DIR-V4-DAO); the never-shared list becomes a test; the source site named on every citation. FED-03 nesting parked (G7, he said the point needs a wider view); FED-02 and arbitration untouched (C13). |
| FED-STALE-C | `MILESTONE-ASSUMPTIONS.md` | `:148` and `FEATURES.md:301` still say "both routes ... (C)"; record only |
| FED-ARCH-296 | `MILESTONE-ASSUMPTIONS.md` | `ARCHITECTURE.md:560` "register line 296" is 301; with phase 7's DIR-MA-LINE |
| FED-TODO-SPIKE | `TODO-MAP.md` | spike: do imported copies pass `ai_search` and the leak tests unchanged (item 1); run check: can the anonymous account read a `public` item in a `community` group (item 2); LQ-10..LQ-17 for the chief |
| DIR-G6-PHASE8 | received | phase 7's hand-off, carried in D-13 |

## Assumptions Log and Open Questions

| # | Claim | Risk if wrong |
|---|---|---|
| A1 | 1.3 tokens a word; 300 pages a site; 10% monthly change; k about 1.5 | the dollar figures move; the formula stands |
| A2 | Default pull interval a day, one hour as the short option | a setting |
| A3 | Cache tags on the list route invalidate on a group visibility change; Search API's same-request delete reaches Qdrant for this provider | list stale until max-age; vectors linger; the spike checks |
| A4 | `firebase/php-jwt` for route B | route B only |

1. **robots.txt on page fetches?** The importer's fetcher has no robots handling (0 hits in `SafeFetcher.php`, `WebPageExtractor.php`, `SafeFetcherFactory.php`) (u). Recommendation: no; the site named the hub, which is the consent; a site excludes a page by not listing it. Lane design, reversible.
2. **Defaults for the interval, N and M:** the plans choose (A2). None for the owner.

## Environment Availability

Present [printed]: bash 5.2.21, GNU grep 3.11 (a child `bash`'s, not the tool shell's), mawk 1.3.4, perl 5.38.2, python3 3.12.3, git 2.43.0, curl 8.5.0. `08-checks.sh` needs no service, database or network.

## Validation Architecture

Deliverables are documents; validation is `08-checks.sh` in the phase folder, checking `08-DECISION-RECORD.md` (`REC`). **Fixed names the plans must use.** Sections: `## Register quotes`; `## Decisions carried` (rows `| D-01 |` ... `| D-16 |`); `## Conflicts` (rows `| 1 |` ... `| 8 |`); `## Corrections to earlier research` (naming PITFALLS, FEATURES, ARCHITECTURE, STACK, MILESTONE-ASSUMPTIONS); `## Paper test` (rows `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |`, `| web3-off |`, `| members-only or secret group |`; each says what is on the list ("list" or "nothing"), what a hub reads ("hub") and "decision"; the co-op row names its `community` group; the members-only row says the name stays off); `## What a source-site field on the citation touches` (names RetrievedSource, CitedAnswer, LeakDoors, CitationInvariants); `## The list row` (region `<!-- ROW:begin -->` ... `<!-- ROW:end -->` holding the row example with url, title, changed, kind, licence, hash; the word "author" must not appear between the markers, so say "no author" outside them); `## Pull and deletion sequence` (at least eight numbered steps; says "pull interval", "longest", "list is unreachable", "cannot tell"); `## Embedding cost` (pages, changes, hubs, "unverified"); `## Route B` (says it returns to him as a "new (c)"); a legal section with `LQ-10` ... `LQ-17`, a pointer to `LQ-8` and `LQ-9` and the sentence "no legal conclusion"; last `## Files written` (bullets of lane paths only). Regions: `NEVER` (decisions, comments, profiles, author names, attendee lists, vectors); `RIFFS` (his 11-24 words verbatim; hub ownership, hub-to-hub, hosting, hub owners; at least four "lane view"; says none is a rule; no AT Protocol); `AT` ("still open, his", `owner-rulings-1124.md:31`, never the spitballing words); `<!-- WORDING:begin member -->` (at least three, one naming the interval) and `<!-- WORDING:begin web3off -->`, each ended by `<!-- WORDING:end -->`; `LABELS`; `<!-- HOW:begin -->` ... `<!-- HOW:end -->` for chain facts. Regions are written `<!-- NAME:begin -->` ... `<!-- NAME:end -->`. ARCH-04 is written "closed as a working assumption, A", never "ruled"; every line naming it outside Conflicts and Corrections says "closed" or "working assumption". Hand-off labels (V11): `FED-V4-FED01`, `FED-STALE-C`, `FED-ARCH-296`, `FED-TODO-SPIKE` in the record and a lane note, plus `DIR-G6-PHASE8` named in the record. Every code citation says "unverified, code reading" on its line (V8 lists the names). The record says "no question file is written". `BASE` defaults to `7f74993b` (the head when this research began); plans may set their own. `REC`, `REG`, `QDIR`, `ND` are overridable so the script can run on scratch copies.

**What ran** (scratch inputs in `/tmp/claude-1001/-home-dev-orca-workspaces-fresh3-orca-architecture/2aec9bbc-08b4-4440-95f9-3955a6b7bda7/scratchpad/p8/`; the repo changed only by this file):
1. The script was written in scratch; the fenced block below was **extracted from this file** (`awk` between the `sh` fences) after the last edit and checked identical to the scratch copy (`diff` empty).
2. **Trial** (`trial-good.md`, built by `build-trial.py` from a scratch copy of the register and the script's own phrases, so it cannot fail V1 by construction; it proves wiring only). With `REG`, `QDIR`, `ND` on scratch copies and `CHANGED` set to this file's path: `all` silent; `selftest: caught 46 of 46`, including three **false-alarm cases that must stay silent** (conflict 2's row naming AT Protocol beside the spitballing words; conflict 1's row naming ARCH-04 beside a stale "working assumption C"; a quoted "open").
2b. A second scratch record (`trial-seed.md`) was built by `seed.py` from **this file's own seed text** (paper-test rows, riffs rows, the row example, the nine steps, the cost section) pasted into the first trial: `all` silent and `selftest: caught 46 of 46`. That run found three seed faults (paper rows lacking "hub" or "decision", riffs rows lacking "lane view", a "(u)" where V8 wants "unverified, code reading"), all fixed in the seeds, and one case-sensitive mutation in the script (fixed, and the fence re-extracted and diffed again).
3. `V9` also ran against the real tree with read-only `git diff --name-only 7f74993b` and `git ls-files --others --exclude-standard`: silent. No other check touched the real tree; `08-DECISION-RECORD.md` does not exist yet.
4. Not run: any product test, the spike, a build, a commit.

```sh
REC=${REC:-.planning/workstreams/architecture/phases/08-sharing-public-pages-between-sites/08-DECISION-RECORD.md}
REG=${REG:-.planning/RULINGS-REGISTER.md}
QDIR=${QDIR:-$HOME/Code/localnodes/lead-handoff/questions}
LANE=.planning/workstreams/architecture
ND=${ND:-$LANE}
BASE=${BASE:-7f74993b}
TODAY=2026-11-24
IDS="G1 G3 G4 G6 G7 G11 H4 H6 W1 W15 F13"
cell() { grep -E "^\| *$1 *\|" "$REG" | head -1 | awk -F'|' -v c="$2" '{print $c}'; }   # c=3 ruling, 4 his words, 5 date
QUOTES=$(cat <<'EOF'
G1|narrow the roles so the site does not have to say who else can read
G3|whether visibility can be set when the decision, the document or any topic is created
G4|seems like their intellectual property
G6|he agreed
G6|liked that groups can nest inside groups at every level
G6|One site is one organisation or one network of like groups
G7|needs a wider view
G11|A signed-out visitor never sees a members-only group's name.
H4|not to be made the bottleneck
H4|the wording of public promises
H6|to be around for design decisions
W1|technical facts only in one closed "How this works" disclosure
W15|hard rule
W15|Every claim is true on the day a page ships
F13|No member screen shows a wallet, seed phrase, gas, network or token name
EOF
)
STILLHIS="the garden's name; how a hub reads other sites"
rgn() { awk -v n="$1" '$0 ~ "<!-- "n":begin"{on=1; next} $0 ~ "<!-- "n":end"{on=0; next} on' "$REC"; }
wrd() { awk -v n="$1" '/<!-- WORDING:begin /{r=$3; on=(r==n); next} /<!-- WORDING:end/{on=0; next} /<!-- HOW:begin/{h=1; next} /<!-- HOW:end/{h=0; next} on&&!h{print}' "$REC"; }
sec() { awk -v h="$1" 'index($0, "## " h)==1{on=1; next} /^## /{on=0} on' "$REC"; }
v1() { for id in $IDS; do d=$(cell $id 5 | grep -oE '[0-9]{2}-[0-9]{2}' | head -1); [ -n "$d" ] || { echo "NO REGISTER ROW $id"; continue; }
    grep -qE "\b$id \($d\)" "$REC" || echo "V1 MISSING $id ($d)"; done
  printf '%s\n' "$QUOTES" | while IFS='|' read -r id ph; do
    { cell $id 3; cell $id 4; } | grep -qF -- "$ph" || echo "V1 SCRIPT PHRASE NOT IN REGISTER $id: $ph"
    grep -qF -- "$ph" "$REC" || echo "V1b NOT QUOTED $id: $ph"; done
  grep -qF -- "$STILLHIS" "$REG" || echo "V1 SCRIPT: still-his text not in register"
  grep -qF -- "$STILLHIS" "$REC" || echo "V1c register line 301 text not quoted"
  grep -F 'seems like their intellectual property' "$REC" | grep -qiE 'left|leaver|leaves' || echo 'V1e G4 quoted without its context (a person who left)'
  grep -F 'Nobody owns it' "$REC" | grep -qE 'TA:86' || echo 'V1f "Nobody owns it" not tied to TA:86 (the lead agreed text)'; }
v2() { s=$(sec 'Paper test')
  for g in "co-op house" "market vendor" "maker space studio" "meetup chapter" "online guild" "giving project" "web3-off" "members-only or secret group"; do
    r=$(printf '%s\n' "$s" | grep "^| $g |"); [ -n "$r" ] || { echo "V2 MISSING row $g"; continue; }
    echo "$r" | grep -qiE 'list|nothing' || echo "V2 row $g says nothing on the list"
    echo "$r" | grep -qiE 'hub' || echo "V2 row $g says nothing on what a hub reads"
    echo "$r" | grep -qiE 'decision' || echo "V2 row $g says nothing on decisions"; done
  printf '%s\n' "$s" | grep '^| co-op house |' | grep -qi 'community' || echo 'V2 co-op row does not name the community group'
  printf '%s\n' "$s" | grep '^| members-only or secret group |' | grep -qi 'name' || echo 'V2 members-only row does not say the name stays off'; }
v3() { s=$(sec 'Decisions carried'); for n in $(seq -w 1 16); do printf '%s\n' "$s" | grep -qE "^\| *D-$n *\|" || echo "V3 MISSING row D-$n"; done
  c=$(sec 'Conflicts'); for n in $(seq 1 8); do printf '%s\n' "$c" | grep -qE "^\| *$n *\|" || echo "V3 MISSING conflict $n"; done
  for r in FED-A1 FED-A2 FED-A3 ARCH-04 FD1 FD2 FD3 FD4 FD5 FD6 M3; do grep -qE "\b$r\b" "$REC" || echo "V3 MISSING $r"; done
  k=$(sec 'Corrections to earlier research'); for w in PITFALLS FEATURES ARCHITECTURE STACK MILESTONE-ASSUMPTIONS; do printf '%s\n' "$k" | grep -q "$w" || echo "V3 corrections section lacks $w"; done; }
NEG='s/["\x27]open["\x27]//gi; s/Open Social//gi; s/feel open to communicate//g; s/open licen[cs]e//gi; s/open source//gi; s/(not|never called|never) open//gi; s/open (page|pages|list|link)//gi'
v4() { out=$(awk '/<!-- AT:begin/{on=1;next} /<!-- AT:end/{on=0;next} !on' "$REC")
  printf '%s\n' "$out" | perl -pe "$NEG" | grep -nE "\b($(echo $IDS | tr ' ' '|'))\b" | grep -niE '\bopen\b' | sed 's/^/V4 ruled id beside "open": /'
  grep -qF 'closed as a working assumption, A' "$REC" || echo 'V4 ARCH-04 not written "closed as a working assumption, A"'
  awk '/^## (Conflicts|Corrections to earlier research)/{skip=1;next} /^## /{skip=0} !skip' "$REC" | grep -nE 'ARCH-04' | grep -vE '^[0-9]+:#|closed|working assumption' | sed 's/^/V4 ARCH-04 without "closed" or "working assumption": /'
  grep -nE 'ARCH-04' "$REC" | grep -iE 'still open|is open|awaiting him|waiting for him|unanswered|until he answers|not closed' | sed 's/^/V4 ARCH-04 called unanswered: /'
  grep -nE 'ARCH-04' "$REC" | grep -E '\bruled\b' | grep -vE 'not ruled|never ruled|never "ruled"|not "ruled"|not a ruling|never a ruling' | sed 's/^/V4 ARCH-04 called ruled: /'
  grep -nE 'ARCH-04.*assumption \**C\b' "$REC" | grep -v 'stale' | sed 's/^/V4 ARCH-04 given letter C outside a stale note: /'; }
v5() { { grep -noE '20[0-9]{2}-[0-9]{2}-[0-9]{2}' "$REC" | awk -F: -v t=$TODAY '$2>t{print "V5 date after today: " $0}'
  grep -noE '\((11-(2[5-9]|3[01])|12-[0-3][0-9])\)' "$REC" | sed 's/^/V5 date after today: /'; }; }
CHAIN='\b(wallet|blockchain|on-?chain|ethereum|sepolia|gnosis|gas|signature|signed with|hash|transaction|calldata|nonce|siwe|eip|multisig|token|usdc|stablecoin|dao|daouri|seed phrase|safe|qdrant|vector|embedding)\b'
v6() { m=$(grep -c '<!-- WORDING:begin member' "$REC"); w=$(grep -c '<!-- WORDING:begin web3off' "$REC"); l=$(grep -c '<!-- LABELS:begin' "$REC")
  [ "$m" -ge 3 ] && [ "$w" -ge 1 ] && [ "$l" -ge 1 ] || echo "V6 regions missing (member $m, web3off $w, labels $l)"
  { wrd member; wrd web3off; rgn LABELS; } | grep -niE "$CHAIN" | sed 's/^/V6 chain or machine word in member wording or label: /'
  { wrd member; wrd web3off; } | grep -niE 'removed everywhere|gone at the next|deleted everywhere|right away|immediately|never leaves' | sed 's/^/V6 deletion promise too strong: /'
  wrd member | grep -qiE 'about every|interval' || echo 'V6 member wording never names the interval'
  wrd web3off | grep -niE '\b(wallet|fund|round)\b' | sed 's/^/V6 web3-off wording mentions money: /'; }
v7() { n=$(rgn NEVER); for w in 'decisions' 'profiles' 'author names' 'attendee lists' 'vectors' 'comments'; do printf '%s\n' "$n" | grep -qi "$w" || echo "V7 never-shared list lacks $w"; done
  r=$(rgn RIFFS); [ -n "$r" ] || echo 'V7 riffs region missing'
  printf '%s\n' "$r" | grep -qF 'he was just spitballing and using the lead as a sounding board' || echo 'V7 riffs region lacks his 11-24 words'
  for w in 'hub ownership' 'hub-to-hub' 'hosting' 'hub owners'; do printf '%s\n' "$r" | grep -qi "$w" || echo "V7 riffs region lacks $w"; done
  [ "$(printf '%s\n' "$r" | grep -ci 'lane view')" -ge 4 ] || echo 'V7 fewer than four "lane view" lines in riffs'
  printf '%s\n' "$r" | grep -qiE 'none is a rule|not rules' || echo 'V7 riffs region does not say none is a rule'
  printf '%s\n' "$r" | grep -niE 'at protocol|atproto' | sed 's/^/V7 AT Protocol under the spitballing quote: /'
  a=$(rgn AT); printf '%s\n' "$a" | grep -qF 'still open, his' || echo 'V7 AT region lacks "still open, his"'
  printf '%s\n' "$a" | grep -qF 'owner-rulings-1124.md:31' || echo 'V7 AT region lacks owner-rulings-1124.md:31'
  printf '%s\n' "$a" | grep -niE 'sounding board|spitballing' | sed 's/^/V7 AT Protocol region uses the spitballing quote: /'; }
v8() { for c in RetrievedSource PermissionAwareRagTool SourceRegistry SearchApiAiSearchBackend checkEntityAccess TopicFactory RefreshFromSource SearchApiGroupAccess RestApisStayOffTest EntityAccessHelper social_group_flexible_group LibraryWriter SafeFetcher CitedAnswer LeakDoors CitationInvariants group_entity_access trackItemsDeleted AiOverviewController; do
    grep -n "$c" "$REC" | grep -v 'unverified, code reading' | sed "s/^/V8 $c cited without 'unverified, code reading': /"; done
  grep -nE 'code reading' "$REC" | grep -E '\bHIGH\b' | sed 's/^/V8 HIGH beside code reading: /'; }
changed() { if [ -n "${CHANGED+x}" ]; then printf '%s\n' "$CHANGED"; else git diff --name-only "$BASE"; git ls-files --others --exclude-standard; fi; }
v9() { changed | grep -v "^$LANE/" | grep -v '^\.planning/workstreams/v4/\.verification-ledger\.json$' | grep -v '^$' | sed 's/^/V9 outside the lane: /'
  changed | grep -E '^\.planning/workstreams/v4/' | grep -v 'verification-ledger' | sed 's/^/V9 v4 file touched: /'
  changed | grep -E '^\.planning/(RULINGS-REGISTER\.md|PROJECT\.md|todos/)' | sed 's/^/V9 register, project or shared todo touched: /'; }
v10() { sec 'Files written' | grep -E '^- ' | grep -vE '^- `?\.planning/workstreams/architecture/' | sed 's/^/V10 path outside the lane: /'
  ls "$QDIR"/ARCH-1[4-9]-*.md "$QDIR"/*hub*.md "$QDIR"/*federation*.md "$QDIR"/FED-*.md 2>/dev/null | sed 's/^/V10 new owner question file: /'
  grep -q 'architecture phase 8' "$QDIR/INDEX.md" 2>/dev/null || echo "V10 INDEX.md lacks the architecture phase 8 attachment"
  grep -qiE 'no (new )?(owner )?question file' "$REC" || echo 'V10 record does not say no question file is written'; }
v11() { for p in FED-V4-FED01 FED-STALE-C FED-ARCH-296 FED-TODO-SPIKE; do
    grep -q "$p" "$REC" || echo "V11 record lacks $p"
    cat "$ND"/V4-NOTES.md "$ND"/TODO-MAP.md "$ND"/MILESTONE-ASSUMPTIONS.md "$ND"/BUILD-GUIDANCE-1124.md 2>/dev/null | grep -q "$p" || echo "V11 notes lack $p"; done
  grep -q 'DIR-G6-PHASE8' "$REC" || echo 'V11 record does not name DIR-G6-PHASE8 (received from phase 7)'; }
v12() { for n in 10 11 12 13 14 15 16 17; do grep -qE "\bLQ-$n\b" "$REC" || echo "V12 MISSING question LQ-$n"; done
  for n in 8 9; do grep -qE "\bLQ-$n\b" "$REC" || echo "V12 record does not point to phase 7 LQ-$n"; done
  grep -qi 'no legal conclusion' "$REC" || echo 'V12 record does not say it gives no legal conclusion'
  grep -niE 'is (fully )?(lawful|unlawful|legal|illegal)\b|complies with|compliant with|no consent is (needed|required)|we are (allowed|permitted)|safe to copy|free to copy|a hub may copy' "$REC" | grep -viE '\bLQ-|question|whether|not a legal conclusion|no legal conclusion' | sed 's/^/V12 reads as a legal conclusion: /'; }
v13() { r=$(rgn ROW); for k in url title changed kind licence hash; do printf '%s\n' "$r" | grep -qi "$k" || echo "V13 row example lacks $k"; done
  printf '%s\n' "$r" | grep -niE '"?author' | sed 's/^/V13 author in the row (conflict 8): /'
  s=$(sec 'Pull and deletion sequence'); [ "$(printf '%s\n' "$s" | grep -cE '^[0-9]+\. ')" -ge 8 ] || echo 'V13 fewer than eight numbered steps in the sequence'
  for w in 'pull interval' 'longest' 'list is unreachable' 'cannot tell'; do printf '%s\n' "$s" | grep -qi "$w" || echo "V13 sequence lacks: $w"; done
  c=$(sec 'Embedding cost'); for w in pages changes hubs unverified; do printf '%s\n' "$c" | grep -qi "$w" || echo "V13 cost section lacks $w"; done
  t=$(sec 'What a source-site field on the citation touches'); for w in RetrievedSource CitedAnswer LeakDoors CitationInvariants; do printf '%s\n' "$t" | grep -q "$w" || echo "V13 citation list lacks $w"; done
  b=$(sec 'Route B'); printf '%s\n' "$b" | grep -qi 'new (c)' || echo 'V13 Route B section does not say it returns to him as a new (c)'; }
all() { v1; v2; v3; v4; v5; v6; v7; v8; v9; v10; v11; v12; v13; }
selftest() { base=${REC}; t=$(mktemp -d); n=0; c=0
  try() { n=$((n+1)); sed -E "$3" "$base" > "$t/r.md"; out=$(REC="$t/r.md" $2 2>&1); if [ -n "$out" ]; then c=$((c+1)); else echo "selftest MISSED: $1"; fi; }
  quiet() { n=$((n+1)); sed -E "$3" "$base" > "$t/r.md"; out=$(REC="$t/r.md" $2 2>&1); if [ -z "$out" ]; then c=$((c+1)); else echo "selftest FALSE ALARM: $1"; fi; }
  out=$(all 2>&1 | grep -vE '^V(9|11)'); [ -z "$out" ] || { echo "selftest: base record is not clean"; echo "$out" | head -5; }
  try "date after today" v5 "\$a ($((${TODAY%%-*}+1))-01-01)"
  try "paren date after today" v5 "\$a see ($((10#${TODAY:5:2}+1))-30)"
  try "ruling date changed" v1 's/G6 \(11-12\)/G6 (11-13)/g'
  try "ruling not quoted" v1 's/liked that groups can nest inside groups at every level/liked that/g'
  try "G4 without its context" v1 's/seems like their intellectual property/seems like their intellectual property./;/seems like their intellectual property/s/left|leaver|leaves/x/gI'
  try "still-his text dropped" v1 "s/how a hub reads other sites/how it reads/g"
  try "Nobody owns it without TA:86" v1 '/Nobody owns it/s/TA:86/TA/g'
  try "co-op row removed" v2 '/^\| co-op house \|/d'
  try "web3-off row removed" v2 '/^\| web3-off \|/d'
  try "paper row without decisions" v2 '/^\| online guild \|/s/[Dd]ecision/x/g'
  try "members-only row removed" v2 '/^\| members-only or secret group \|/d'
  try "D-09 removed" v3 '/^\| *D-09 *\|/d'
  try "conflict 8 removed" v3 '/^\| *8 *\|/d'
  try "corrections lacks STACK" v3 '/^## Corrections/,/^## /s/STACK/S/g'
  try "ruled id called open" v4 '$a G11 (11-20) is open'
  try "ARCH-04 phrase missing" v4 's/closed as a working assumption, A/closed/g'
  try "ARCH-04 awaiting him" v4 '$a ARCH-04 is awaiting him.'
  try "ARCH-04 called ruled" v4 '$a ARCH-04 is ruled.'
  try "ARCH-04 given letter C" v4 '$a ARCH-04 is a working assumption C.'
  try "chain word in member wording" v6 's/<!-- WORDING:begin member -->/&\nYour wallet pays gas./'
  try "machine word in a label" v6 's/<!-- LABELS:begin -->/&\nVector index/'
  try "removed everywhere" v6 's/<!-- WORDING:begin member -->/&\nIt is removed everywhere./'
  try "money word in web3-off wording" v6 's/<!-- WORDING:begin web3off -->/&\nA fund can be set up./'
  try "never list lacks vectors" v7 '/<!-- NEVER:begin -->/,/<!-- NEVER:end -->/s/vectors/v/g'
  try "never list lacks attendee lists" v7 '/<!-- NEVER:begin -->/,/<!-- NEVER:end -->/s/attendee lists/a/g'
  try "AT Protocol under the quote" v7 's/<!-- RIFFS:begin -->/&\nAT Protocol events too./'
  try "AT region lacks still open" v7 's/still open, his/open/g'
  try "AT region uses the quote" v7 's/<!-- AT:begin -->/&\nsounding board/'
  try "riff made a rule" v7 '/<!-- RIFFS:begin -->/,/<!-- RIFFS:end -->/s/none is a rule/it is a rule/gI;/<!-- RIFFS:begin -->/,/<!-- RIFFS:end -->/s/not rules/rules/gI'
  try "code cite without label" v8 's/unverified, code reading/read/g'
  try "HIGH beside code reading" v8 '$a Confidence HIGH (unverified, code reading)'
  try "path outside the lane" v10 '$a - `html/modules/custom/foo.php`'
  try "no question-file sentence" v10 's/no question file/some file/gI'
  try "legal conclusion" v12 '$a A hub may copy member pages.'
  try "question LQ-12 missing" v12 '/\bLQ-12\b/d'
  try "row example has author" v13 's/<!-- ROW:begin -->/&\n"author": "x"/'
  try "sequence lacks unreachable" v13 '/^## Pull and deletion sequence/,/^## /s/list is unreachable/list is x/g'
  try "cost section not labelled" v13 '/^## Embedding cost/,/^## /s/unverified/checked/g'
  try "citation list lacks LeakDoors" v13 '/^## What a source-site field/,/^## /s/LeakDoors/L/g'
  quiet "conflict 2 names AT Protocol beside the quote" v7 '/^\| 2 \|/s/$/ AT Protocol sat under the spitballing remark/'
  quiet "conflict 1 names ARCH-04 beside C" v4 '/^\| 1 \|/s/$/ ARCH-04 stale working assumption C/'
  quiet "a quoted open" v4 '$a G13 is not "open" and never "open".'
  CHANGED='html/modules/custom/foo.php' REC="$base" v9 | grep -q . && c=$((c+1)) || echo "selftest MISSED: v9"; n=$((n+1))
  CHANGED='.planning/RULINGS-REGISTER.md' REC="$base" v9 | grep -q . && c=$((c+1)) || echo "selftest MISSED: v9 register"; n=$((n+1))
  mkdir -p "$t/q"; : > "$t/q/ARCH-14-x.md"; QDIR="$t/q" REC="$base" v10 | grep -q 'new owner question file' && c=$((c+1)) || echo "selftest MISSED: v10 extra question file"; n=$((n+1))
  mkdir -p "$t/nd"; ND="$t/nd" REC="$base" v11 | grep -q . && c=$((c+1)) || echo "selftest MISSED: v11"; n=$((n+1))
  echo "selftest: caught $c of $n"; rm -rf "$t"; }
if [ "${BASH_SOURCE[0]}" = "$0" ]; then case "${1:-all}" in
  selftest) selftest;; quick) v1; v2; v3; v4; v5; v6; v7;; all) all;;
  V[0-9]*|v[0-9]*) "$(echo "$1" | tr A-Z a-z)";; *) echo "usage: 08-checks.sh V1..V13|quick|all|selftest";; esac; fi
```

The plan wraps this as `bash 08-checks.sh V1..V13 | quick | all | selftest`.

### Test Framework
| Property | Value |
|----------|-------|
| Framework | bash (`grep`, `sed`, `awk`, `perl`, `git`; python only in the trial builder) |
| Config file | none; Wave 0 writes `08-checks.sh` from the fenced block |
| Quick run command | `bash 08-checks.sh quick` (V1-V7) |
| Full suite command | `bash 08-checks.sh all`, then `bash 08-checks.sh selftest` |

### Phase Requirements → Test Map
| Req ID | Behavior | Test type | Automated command | File exists? |
|--------|----------|-----------|-------------------|--------------|
| FED-A1 | D-01..D-16 carried; ruled ids quoted; ARCH-04 wording; never-shared list; paper test; sequence and row | doc | V1-V4, V7, V13 | Wave 0 |
| FED-A2 | citation touch list; hand-off labels; no author | doc | V8, V11, V13 | Wave 0 |
| FED-A3 | riffs region; AT Protocol region; legal questions | doc | V7, V12 | Wave 0 |
| all | dates; member wording; files; no question file | doc, repo | V5, V6, V9, V10 | Wave 0 |

**Sampling:** per task commit `bash 08-checks.sh quick` and `V9`; per wave merge `all`; phase gate: all silent and `selftest` catches every case, then a read-through that no tag is stronger than here. **Wave 0 gaps:** the record skeleton with the fixed names and regions; `08-checks.sh` with `selftest`; the four lane-note labels; no question file, no edit to `LHQ`.

## Security Domain

| ASVS | Applies | Control |
|---|---|---|
| V4 Access Control | yes | one signed-out test for the list (D-02, C12); copies public by construction; no member data on rows |
| V5 Input Validation | yes | the list is untrusted: same-host rows, size caps, importer sanitising (u), reject a canonical-URL mismatch |
| V8 Data Protection | yes | never-shared list; LQ-10..LQ-17; vectors treated as text |
| V9 Communications | yes | https for list and pages; route A sends no keys |
| V13 API | yes | read-only GET; REST and JSON:API stay off |
| V2, V3, V6 | no | nothing added (route B's JWT only if built) |

Threats: a site lists a non-public page (Information disclosure: D-02 test, item 2); a site lists another host or an internal address (Spoofing, SSRF: same-host rows, `SafeFetcher`'s private-network refusal (u)); a hub keeps a page after it left (steps 5-7, named delay); a hostile page instructs the model (Tampering: fences); mutual-consent forgery (the hub's own list of sites decides, and the site's list must name the hub).

## Sources

**Primary:** in-repo files named in each row (`Read` where tagged); `REG` rows; `LHQ/INDEX.md` and `closed/ARCH-04-hub-reads-other-sites.md`; `FH`; `owner-rulings-1124.md`; PITFALLS FD1-FD6, M3; ARCHITECTURE §9; STACK area 8; v4 `REQUIREMENTS.md`, `ROADMAP.md` (read only); qdrant.tech/documentation/security/; github.com/orgs/qdrant/discussions/7987; github.com/qdrant/qdrant/releases; atproto.com/specs/repository, /specs/sync, /guides/account-lifecycle; arxiv.org/abs/2310.06816; aistudio.google.com/docs/pricing (embedding row: `gemini-embedding-001` only). **Secondary / tertiary:** none relied on.

## Metadata

**Confidence:** list design and sequence MEDIUM (design plus code reading, nothing run); items 1 and 2 MEDIUM, all code reading, spike and run check still to do; Qdrant and AT Protocol facts as to what the pages say HIGH (cited, not a code claim); costs LOW (assumed sizes, stand-in price); legal LOW as to answers, HIGH as to the questions named.
**Research date:** 2026-11-24 · **Valid until:** about 14 days (the register, CONTEXT and `LHQ/INDEX.md` move daily; re-read them first).

## Files written

- `.planning/workstreams/architecture/phases/08-sharing-public-pages-between-sites/08-RESEARCH.md`
