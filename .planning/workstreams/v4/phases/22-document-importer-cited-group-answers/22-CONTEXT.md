# Phase 22: Document Importer & Cited Group Answers - Context

**Gathered:** 2026-11-04
**Status:** Ready for planning

<domain>
## Phase Boundary

A steward (Group manager) can bring a Group's documents in without posting each one by hand. They can bulk-upload PDF and Word files, or paste a list of public web or wiki page addresses, and each becomes its own Group Topic that is searchable and citable. Members then get assistant answers drawn only from content they're allowed to see, with continuous citation numbers ([1], [2], [3]) that each open a real page.

The phase also produces the v4.0 design contract (DES-01). This is one UI-SPEC that fixes the visual language, components, copy rules and accessibility bar for every member and organizer screen in the milestone. It's written first, before any import screen is built.

Requirements: KNOW-01, KNOW-02, KNOW-03, KNOW-04, DES-01. Builds on v1.0 indexing (`social_ai_indexing`, `localnodes_platform`). Depends on nothing else in v4.0. Phases 21 and 23 use the design contract.

Not in this phase: OCR for scanned PDFs, spreadsheet or slide extraction, the governance and treasury screens themselves (only their shared patterns go in the contract), federation.

</domain>

<decisions>
## Implementation Decisions

### Defects found while scouting
- **D-01:** Fix the four defects listed under Known Defects in `<code_context>` (F-1 to F-4) **test-first**, following the Phase 19 D-06 pattern: commit the failing test on its own, save its failure output into this phase folder, then commit the fix. The git order is the proof. Three of them (F-1 to F-3) let the assistant show members-only content to people who shouldn't see it. No real community goes on a node until those three are fixed.

### Design contract (DES-01)
- **D-02:** One spec, `22-UI-SPEC.md` in this phase folder, is the v4.0 design contract for every member and organizer screen: onboarding, import, treasury, proposals and voting, sanctions, disputes and exit. It sets the shared patterns for all flows: layout, components, states (empty, loading, error, success), design tokens, copy rules and the accessibility bar. Only this phase's import screens get full screen-level detail. Later phases (21, 23, 25 onward) add their own screen-level detail against it as deltas, not as new contracts.
- **D-03:** Visual foundation: keep Open Social's socialblue theme. The contract defines shared design tokens (named colours, type scale, spacing) once. Socialblue's brand colours are set from them, and the Nuxt onboarding app's Nuxt UI theme (`../localnodes-onboarding`) mirrors the same values, so the two read as one product. No new Drupal sub-theme in this phase. **Reversibility:** cheap; a sub-theme can come later (see Deferred).
- **D-04:** Voice and copy: plain and warm, second person ("your group's documents"), sentence case. No crypto or Drupal jargon: words like "node", "entity" and "Topic" are explained or avoided. "Community" means any shared purpose, never a place (PLACE-01). Every error says what happened and what to do next.
- **D-05:** Accessibility bar and walkthrough: automated axe-core checks in browser tests that any session can rerun (WCAG 2.2 AA, zero serious or critical issues), plus a recorded manual keyboard-only and VoiceOver pass. Tom performs the unaided import walkthrough for this phase, since he didn't build it. The pilot organizer repeats it at the Rung 1 gate (Phase 24, DES-03).

### What an import creates
- **D-06:** Each imported file or web page becomes its own Topic in the Group, with the file attached in `field_files` or the page text as the body. One source means one page and one citation target. This reuses the existing `social_posts` index, content visibility, `GroupMetadata` and `CitationMetadata`.
- **D-07:** Who imports: Group managers (Open Social `flexible_group-group_manager`, "stewards" in v4.0 wording) and site managers. Access comes through a new Group permission (for example "import content into group"), granted to the group manager role in config/install so a community can extend it to other roles. Members can't bulk-import by default.
- **D-08:** Where: an "Import" tab on the Group with two choices, "Upload files" and "Import web pages".
- **D-09:** Visibility is chosen on every import and pre-filled with the safest fit. Uploaded files default to "Group members only". Web pages default to "Public", since they're public already. Only the visibilities the Group allows are offered.
- **D-10:** Code home: a new custom module, `localnodes_import` (`html/modules/custom/localnodes_import`), enabled by `localnodes_platform` through an info.yml dependency, with its config in `config/install` and `config/optional`. No `hook_update_N()` and no entrypoint `config:set` (CLAUDE.md). Publishing it on drupal.org is deferred.

### Files and web pages
- **D-11:** Upload transport: the steward picks or drops all the files in one action. The browser then sends them one per request, with a progress line for each file, as a progressive enhancement over a native `<input type="file" multiple>`. Without JavaScript, a plain multi-file form works up to the server limits and says what those are. The reason: production PHP allows 64 MB per request, and PHP's default `max_file_uploads` is 20, so one big upload would silently drop files (see Integration Points).
- **D-12:** Processing: a progress-bar run (Batch API) creates the Topics and ends with a report for each file: imported (with a link), skipped as a duplicate, or failed with a plain reason. Indexing runs in the background, and the Import page shows "N of M searchable" plus a way to see what's still pending. A file with no extractable text, such as a scanned PDF, is still imported but marked "not searchable". There's no OCR in this phase.
- **D-13:** Web pages: MediaWiki pages come through the wiki's own API (`api.php?action=parse`). It returns clean HTML without navigation, keeps blockquotes and quoted authors' credits, and gives the revision id. Other sites go through a main-content extractor. Fetch safety is mandatory:
  - http and https only
  - no private, loopback or link-local addresses (SSRF), checked in a way DNS rebinding can't get around
  - size and time limits
  - a polite request rate and an honest User-Agent

  Imported HTML is sanitised through a restricted text format.
- **D-14:** Provenance: three fields on the Topic hold the source address, license and attribution. They show in a "Source" box on the page and reach the assistant (indexed and exposed through `CitationMetadata`) so it can cite them. The steward picks the license for each import from a short list, and P2P Foundation pages pre-fill CC BY-SA 4.0. *(The license-picking part is superseded by D-25; the three fields, the Source box and the attribution wording stand.)* The attribution follows DEMO-SCRIPT: "Source: P2P Foundation Wiki, ‹page address›, CC BY-SA 4.0", plus a note that the formatting was converted, because CC BY-SA 4.0 requires indicating changes. Quoted third-party passages stay as quotes with their own citations and are never presented as LocalNodes content.
- **D-15:** Duplicates: importing the same file (matched by content hash) or the same address (matched by source URL) into the same Group skips the copy. Instead it offers "refresh from source", which updates the existing Topic and keeps its address.
- **D-16:** Titles: a file's Topic title comes from the document's own title metadata, falling back to a cleaned-up file name. A web page keeps its page title.

### Post-UI-SPEC decisions (orchestrator, 2026-11-04 (Tom to confirm))
- **D-21:** Keep an import log. Each run's per-file report is stored, and the Import tab lists past imports, each reopening its report read-only (UI-SPEC S1/S4). This replaces the "no stored history" planner assumption.
- **D-22:** Long lists page through every item: the S5 "waiting" and "can't be searched" lists and the Past imports list, 50 per page, with Drupal's standard pager.
- Brand and shape (UI-SPEC): teal `#0f766e` primary (stock socialblue blue fails AA), the Nuxt marketing page stays dark with task pages forced light, and radius is 6px on controls and 8px on cards.

### After research (Tom, 2026-11-04)
- **D-23 (after research, Tom 2026-11-04):** The P2P Foundation wiki answers server-side requests with a Cloudflare challenge (HTTP 403, `cf-mitigated: challenge`). Success criterion 2 is proven against fixtures: Tom saves the five pages' `action=parse` JSON in a browser, and a live run goes against another MediaWiki (e.g. Wikipedia). In parallel, Tom asks the P2P Foundation to allow the importer, and the live P2P run moves to Phase 24's demo. The importer shows a clear "this site blocks automated imports" message (a new UI-SPEC copy row).
- **D-24 (after research, Tom 2026-11-04):** A bulk import posts one summary activity item per run ("N documents added to this group"). Per-Topic activity items and notifications are suppressed during the import.

### Licence, rights and page type (Tom, 2026-11-04)
- **D-25 (Tom, 2026-11-04): licence and rights replace the steward-picked licence list.**
  - (a) Detect the licence where possible (MediaWiki `rightsinfo`; Creative Commons `rel="license"` links or CC badges on other sites) and show it read-only, for example: "These pages are CC BY-SA 4.0. We'll credit the P2P Foundation Wiki on each one."
  - (b) Web and file imports both get one required checkbox: "I have the right to share these here, because they're openly licensed or I have permission." The import won't run while it's unchecked. Each import run records who ticked it and when.
  - (c) When no open licence is detected, show a warning and no picker: "This site doesn't say its pages can be reused. Only import them if you have permission."
  - (d) Every imported page keeps its source link and attribution, as now. Uploads may carry an optional free-text "Licence (if you know it)".
  - The "Report a problem with this page" link, the terms and the takedown process move to Phase 23 (see Deferred Ideas).
  - **Orchestrator defaults for D-25 (orchestrator, 2026-11-04 (Tom to confirm)):**
    - Spelling: UI strings use British "licence" for the noun everywhere, following Tom's own D-25 copy. That includes the S1 card, field labels and the Source box. Creative Commons' official licence names, and code and field identifiers (`license`, `field_source_license`, `field_source_license_text`), stay as they are.
    - Licence text length: up to 255 characters, checked on the server ("Shorten the licence to 255 characters or fewer."). ImportRun's `license` base field is widened from 64 to 255 (22-14, as a follow-up to the executed 22-07). Fresh installs get the width from the entity definition; the DDEV dev site gets it from 22-14's in-place step, never an update hook.
    - Live fetches in tests: 22-24's S3 accessibility spec makes live server-side fetches to en.wikipedia.org and example.com. That's accepted; the plan no longer says it doesn't.
    - Refresh from source: every refresh is a new ImportRun with its own rights confirmation. The steward ticks the same rights checkbox in the refresh confirmation. The run holds one "Refreshed" row linking the Topic (22-24), so every run records who confirmed the right to share and when.
- **D-26 (Tom, 2026-11-04): page type.** Add a "Reference" topic type term, created in `localnodes_import`'s `hook_install()` (terms are content, so they can't ship in config/install; CLAUDE.md sanctions the install hook for install-time setup). Imports default to Reference, and the steward can change the type on the import form. Imported Topics stay Topics; no new content type. AI-suggested topic types at sign-up go to Phase 23 (see Deferred Ideas).

### AI cost safety (orchestrator, 2026-11-04, raised by Tom's question)
- **D-27 (orchestrator, 2026-11-04, raised by Tom's question): AI cost safety.** Tom asked whether the AI features are cached properly. They aren't: today any query string makes Gemini calls with almost no caching and no rate limit. The fixes:
  - (a) **The AI overview is members-only and rate-limited.** `/api/ai/overview` requires a new permission, `use ai overview`. Authenticated users get it in `social_ai_indexing_install()`:
    - `user.role.authenticated` is core config, so shipping it in config/install would fail module install with pre-existing config. A hook_install is the CLAUDE.md-sanctioned place for install-time config.
    - Anonymous visitors get 403, and the overview block isn't shown to them.
    - Drupal flood control applies per user (binding) and per IP (advisory, because production settings.php trusts every proxy address for X-Forwarded-For). Limits are in `social_ai_indexing.settings`, shipped in config/install.
    - Answers are cached for about 24 hours, keyed on the normalised query plus a hash of the requester's permission-filtered source set (not the uid). They're invalidated by each source's entity tags. Only people who may see exactly those sources share an entry (consistent with 22-22's no-cross-user rule).
    - Decision (orchestrator, 2026-11-04, after the plan check): no `search_api_list:social_posts` tag on overview answers. Retrieval runs before every cache lookup and the key is the permitted source set, so a new, removed or newly hidden matching item changes the key at once, and an edited source invalidates through its own tag. The index-wide tag would add no correctness and would clear every answer on each indexing pass. The worst staleness left is an answer to an unchanged source set, built from text that hasn't changed, kept for up to 24 hours.
    - Every answer-cache miss past retrieval counts against the flood limits, whether it ends in an answer, an empty result or 'no overview', because each one can make a paid embedding call (22-31).
  - (b) **Query embeddings are cached** in a dedicated cache bin, keyed on provider + model + normalised input text, for inputs up to 1,000 characters.
    - Only while a search query is executing: the query context opens on search_api's query pre-execute event for AI-search indexes and closes on its results event.
    - Never during indexing: index-time chunk embeddings, including those of members-only text, are never cached. That avoids a timing oracle on members-only text and stops index chunks crowding the bin.
  - (c) **RelatedContentBlock** gets its embedding from that cache too, so a render-cache miss after any node save costs a Qdrant and Solr query, not a Gemini call, until the node's own text changes.
  - (d) **Search pages and AI endpoints are kept out of search engines:** `/search/*` and `/api/ai/*` send `X-Robots-Tag: noindex, nofollow` (a response subscriber in the module), and robots.txt gets `Disallow: /api/ai/` through a drupal-scaffold append file (core's robots.txt already disallows `/search/`). No entrypoint changes.
  - (e) **Tests:** anonymous gets 403 on `/api/ai/overview`; flood control trips; a repeated query makes no second provider call (mock provider).
  - Where it lands:
    - 22-22: cache key (Wave 6).
    - 22-31: members-only overview, overview flood and length limit, and robots.txt (Wave 7).
    - 22-32: embedding cache, noindex, and the chatbot's length limit and caps (Wave 7).
    - 22-33: ai_usage_limits ceiling and Drupal AI guardrails (Wave 7).
    - Live checks are in 22-26.
  - **Direction (Tom, 2026-11-05; he called it D-26): use Drupal AI's own guards where they fit.** Drupal AI 1.4/1.5 ships chatbot guardrails (RestrictToTopic with semantic matching, Moderation, SensitiveContentStream, InputLengthLimit), and `drupal/ai_usage_limits` is already in the lock. The minimum is an input length limit and a per-user and per-IP usage cap, on both the chatbot and `/api/ai/overview`.
    - What the installed code provides (checked 2026-11-05):
      - `drupal/ai` is dev-1.3.x. It has the guardrail framework (`ai_guardrail` and `ai_guardrail_set` entities, `GuardrailsEventSubscriber`, `InputInterface::setGuardrailSet()`) but only two plugins, RegexpGuardrail and RestrictToTopic, without semantic mode. InputLengthLimit, Moderation and SensitiveContentStream aren't there, and nothing in ai, ai_assistant_api or ai_agents attaches a guardrail set to the assistant today.
      - `drupal/ai_usage_limits` is dev-1.0.x and not enabled. It's a site-wide token ceiling per provider (input, output, total, cached and reasoning tokens over a `retention_days` window). It has no per-user or per-IP limits, and it counts chat output only, not embeddings.
    - Which control covers what:
      - **ai_usage_limits:** a site-wide token ceiling for Gemini, the last-resort spend stop across every AI feature (22-33). It can't express per-user or per-IP limits.
      - **Drupal flood control (custom, active now on any version):** per user, a shared bucket for anonymous chatbot users, and per IP, on the chatbot (22-32) and the overview (22-31). It also enforces W-1's rule that every paid miss counts.
      - **Input length (custom, active now):** checked before any retrieval or provider call, on the overview (22-31) and the chatbot (22-32).
      - **Drupal AI InputLengthLimit guardrail:** a second layer at generate time, applied once Phase 20's security PR bumps drupal/ai to 1.4.11 or 1.5.2 (22-33 Task 2, gated on the plugin being present). The overview's guardrail-set hook-up ships now and works on 1.3.
    - The custom checks stay active after the bump, so the cost guards hold on either version. Phase 22 doesn't wait for Phase 20.
    - RestrictToTopic, Moderation and SensitiveContentStream aren't adopted in Phase 22: they aren't in the minimum, and an answer-quality check for them belongs with the Phase 20 bump.
  - **Deploy note (needs Tom's OK; outside this phase):** hook_install doesn't run again on redeploy (`updatedb` + `cr` only). On an existing instance such as Cascadia, every member would lose the overview until `use ai overview` is granted to authenticated users. Granting it is a one-off step for Tom to approve; no update hook (CLAUDE.md).

- **D-28 (orchestrator, 2026-11-05, from 22-22): the site-wide overview's two retrieval legs differ on purpose.** The keyword leg (Open Social's social_content index, `applyMemberAwareFilters`) gives a member their own groups' members-only Topics, the same rule Open Social's search results on that page apply. The vector leg (social_posts and social_comments, `applyPermissionFilters`) stays strict: site-wide, nobody gets members-only content (22-09). This is a decision, not a bug. Guards: every result is checked with `access('view')`; the cache key holds a hash of the asker's permitted sources; OverviewLeakTest proves a member of G never sees group H's members-only Topics, and that a member who leaves G stops seeing G's Topics at once.
### Permission-aware cited answers (KNOW-03, KNOW-04)
- **D-17:** A Group's assistant cites only that Group's content that the person asking may see:
  - Members get the Group's content, including members-only content.
  - Non-members of an open Group get only what's visible to them: public content, plus community content if they're logged in.
  - Other Groups' content never appears.
- **D-18:** Enforcement uses two independent safeguards:
  1. The server works out the person's real memberships and treats the browser's `group_id` only as a scope hint, never as proof. Every search filters on Group **and** visibility, for posts and for comments. Comments get a visibility value taken from the post they're on, added to `social_comments`.
  2. Every retrieved result passes Drupal's `access('view')` check for the person asking before the LLM sees it.

  It follows from this that the search fails closed: if the access filter can't be applied, the search returns nothing, never unfiltered results.
- **D-19:** Citations are rewritten on the server before the answer is sent:
  - Duplicate sources merge (one page often comes back as several chunks).
  - Numbers run [1], [2], [3] in order of first use.
  - The Sources list is rebuilt from what retrieval actually returned, never from URLs the LLM wrote.
  - Any marker that maps to no retrieved source is dropped.
  - Links are built from the current site address when the answer is made, not stored at index time.

  The search page's AI overview gets the same rewrite.
- **D-20:** Proof: each leak gets a failing test first, then the fix (D-01). Automated tests cover a member, a non-member, an anonymous visitor and a forged `group_id`, on both indexes, plus unit tests for the citation rewrite. One live check with real Gemini runs on the local DDEV stack, or on Phase 20's staging instance if it's up, and is recorded in this phase folder. Cascadia isn't used, because that would need Tom's OK.

### Carried forward (already decided, not re-asked)
- Distribution config rules (CLAUDE.md): module `config/install` is the source of truth. No `hook_update_N()`, no `drush deploy` or cim, no entrypoint `config:set`. Install-time config goes in a module's `hook_install()`.
- Gemini for chat and 3072-dimension embeddings; Qdrant and Solr hybrid search; permission checks both before and after retrieval (PROJECT.md Key Decisions).
- TDD: failing-then-passing tests throughout, using the PHPUnit 9.6.34 and vitest harness from Phase 18.
- No crypto jargon for members (Phase 19 D-10) and place-free "community" wording (PLACE-01).
- Production rule: no code change to live Cascadia without Tom's OK. Booting stopped instances is pre-approved and logged.

### Claude's Discretion
- Accepted file types: PDF, DOCX and DOC (KNOW-01), plus ODT, TXT and MD, which `ai_file_to_text` already reads. Spreadsheets and slides are refused with a plain message, since nothing reads them yet. `FileContentExtractor::SUPPORTED_MIME_TYPES` lists xls, xlsx, ppt and pptx, which no extractor handles, so the list should be corrected to match. Research checks how well PhpWord's MsDoc reader handles .doc files.
- The per-file size limit and how many files go in each request, within the 64 MB per-request cap.
- Where the citation rewrite hooks in (for example, a response event subscriber, or a `social_ai_indexing` replacement for `ai_search:rag_search`), and where the access check after retrieval goes (for example, a Search API results event subscriber). Prefer our own module code over growing `patches/ai-search-citation-fields.patch`.
- Which main-content extractor library to use for non-wiki pages, and how MediaWiki sites are detected.
- ~~The Topic type (`field_topic_type`) for imported Topics: reuse an existing term such as "Content", or add one in config/install.~~ Decided by D-26 (a "Reference" term created in hook_install; steward can change it).
- Browser-test tooling for the axe-core checks (for example, Playwright with `@axe-core/playwright`), as long as any session can rerun it.
- The background indexing worker (see Integration Points: no recurring cron runs on deployed instances today).
- Plan and wave breakdown, provided the UI-SPEC is produced before any screen work.

</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Phase scope
- `.planning/workstreams/v4/ROADMAP.md` § Phase 22: goal and the six success criteria (design contract first; design bar on the import screens)
- `.planning/workstreams/v4/REQUIREMENTS.md`: KNOW-01..04 and DES-01 (this phase); DES-02/03 (later gates, context only); PLACE-01 (wording)
- `.planning/PROJECT.md`: Key Decisions (permission checks before and after retrieval, distribution config rules, the no-deadline design bar)

### Demo and evidence
- `.planning/gtm/DEMO-SCRIPT.md`: the P2P wiki slice, license and attribution wording, rehearsal questions
- `.planning/gtm/DEMO-AUDIT.md`: live evidence of skipped citation numbers ([1], [2], [4]); groups hidden from logged-out visitors; no importer exists; use `/search/all/<word>`

### Prior phase decisions
- `.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-CONTEXT.md`: D-06 red-then-green evidence pattern (reused here as D-01); D-10 one sign-in path with no jargon

### Code (current)
- `html/modules/custom/social_ai_indexing/`: services, search processors, query subscriber, `.module` preprocess hook, `js/deepchat-links.js`, the `group_assistant` agent in `config/optional`
- `html/modules/custom/localnodes_platform/config/install/`: search_api indexes and server, the `group_assistant` assistant, the chatbot block; `localnodes_platform.install`
- `html/modules/contrib/ai/modules/ai_search/src/Plugin/AiFunctionCall/RagTool.php` and `html/modules/contrib/ai/modules/ai_chatbot/src/Controller/DeepChatApi.php`
- `html/modules/contrib/ai_vdb_provider_qdrant/src/Plugin/VdbProvider/QdrantProvider.php`: filter translation and its fail-open paths
- `html/modules/contrib/ai_file_to_text/`: extractor manager and extractors
- `docker/Dockerfile` (PHP limits) and `docker/entrypoint.sh` (indexing and cron at install)

### Standards & guidance
- WCAG 2.2 AA; axe-core impact levels (serious or critical means fail)
- CC BY-SA 4.0 legal code, §3(a): attribution and indicating changes
- MediaWiki Action API: `action=parse`, `meta=siteinfo&siprop=rightsinfo`
- OWASP SSRF prevention guidance (fetching URLs that users supply)
- `~/Code/drupal-skills` (`proofoftom/drupal-skills`): DI, access and CSRF, config schema, TDD

</canonical_refs>

<code_context>
## Existing Code Insights

### Known Defects (read from code 2026-11-04, not yet reproduced; fix each test-first per D-01)
These files last changed in February 2026 and Cascadia was recreated on 2026-03-02, so Cascadia's build includes them. It holds only fictional content.
- **F-1 (KNOW-03): logged-in non-members get a Group's members-only content.** `social_ai_indexing_preprocess_ai_deepchat()` puts `group_id` in the DeepChat request body (`social_ai_indexing.module:83`). `DeepChatApi` copies the body's `contexts` straight into the assistant runner (`DeepChatApi.php:154-155`), and `SearchQuerySubscriber::onQueryPreExecute()` reads it (`SearchQuerySubscriber.php:105`). `PermissionFilterService::applyPermissionFilters()` (`PermissionFilterService.php:131`) then adds only `group_id = X` for a logged-in user, with no membership check and no visibility condition. Anyone logged in can also send any Group's ID by hand.
- **F-2 (KNOW-03): comments on members-only posts reach everyone, including logged-out visitors.** `search_api.index.social_comments` has no `field_content_visibility` field. `QdrantProvider::convertConditionToQdrant()` (`QdrantProvider.php:508`) skips any condition on a field the index doesn't have, logging a warning at `:524`, so the visibility filter on comment searches is silently dropped. Two more paths fail open: `QdrantProvider::prepareFilters()` (`:438`) returns an empty filter on any error ("to allow the query to continue", `:455`), and `SearchQuerySubscriber` catches filter exceptions, logs them and lets the query run.
- **F-3 (KNOW-03): no access check after retrieval on the assistant's path.** `RagTool::execute()` (`RagTool.php:109`) passes chunks to the LLM without `access('view')`. `PermissionFilterService::filterResultsByAccess()` (`:166`) exists, but only `HybridSearchService` (`HybridSearchService.php:86`) calls it.
- **Correction to F-3 (AI researcher, 2026-11-04; see 22-AI-SPEC.md §3–4):** the AI search backend already checks entity access on every match unless `search_api_bypass_access` is set (`ai_search/src/Plugin/search_api/backend/SearchApiAiSearchBackend.php:603-606`, `:691-711`). The red tests must first establish what actually leaks. It may be scope (other Groups' content) rather than visibility. D-18's second safeguard stays, written in our own code. Also: `filterResultsByAccess()` defaults the entity type to `node` (`PermissionFilterService.php:171`), so it loads the wrong entity for comment results. A query with processing level NONE skips `QUERY_PRE_EXECUTE` (`search_api/src/Query/Query.php:587-589`).
- **Correction to the KNOW-04 root cause:** `average_pool` stores one vector per item, with the full text in its payload (`AveragePoolEmbeddingStrategy.php:41-53`). Today's duplicate sources come from searching two indexes and from comment anchors, not from chunks.
- **Additional findings:** the assistant's `temperature 0` and `maxOutputTokens 1024` never reach Gemini on the agent path, so output length is unbounded. The AI overview inserts LLM HTML with `innerHTML` and no server-side sanitising (`AiOverviewController.php:89-95`), which becomes exploitable once KNOW-02 imports outside pages. In `GeminiProvider.php:291-304`, `$content_parts` is never reset between messages, so each turn resends all earlier text. Fixes are specified in 22-AI-SPEC.md.
- **F-4 (KNOW-01): uploaded file text never reaches the index.** `FileContentExtractor::extractFileContent()` (`FileContentExtractor.php:157`) checks `\Drupal::hasService('ai_file_to_text.extractor')`, and no service has that name. The real one is `ai_file_to_text.extractor_manager`, called as `extract($path, $extension, 'text')`. So the method returns NULL, and PROJECT.md's "✓ File parsing — v1.0" is unverified.

### Reusable Assets
- `social_ai_indexing` search processors:
  - `GroupMetadata` writes `group_id` for nodes, and for comments through their parent post.
  - `CitationMetadata` writes citation_title, citation_type and citation_url.
  - `CommentParentContext` adds the parent post's context to comments.
  - `FileContentExtractor` extracts attached file text (fix F-4).

  They run on the `social_posts` and `social_comments` indexes (`localnodes_platform/config/install/search_api.index.*.yml`).
- `PermissionFilterService` has `getAccessibleGroupIds()` (`:83`), `applyPermissionFilters()` and `filterResultsByAccess()`. It's the natural home for the corrected rules.
- `ai_file_to_text` (dev-1.0.x) provides `ai_file_to_text.extractor_manager` with `extract($path, $ext, 'text'|'html'|'markdown')`. It has extractors for PDF (smalot/pdfparser, plus Poppler when installed), DOCX and DOC (PhpWord), ODT, ODS, CSV, TXT and MD. `league/html-to-markdown` is also available.
- Open Social Topic fields:
  - `body`
  - `field_files`: file, private scheme, unlimited values; allowed extensions `txt pdf doc docx xls xlsx ppt pptx csv jpg jpeg png gif`
  - `field_content_visibility`
  - `field_topic_type`: terms include Blog, Content and News
  - `field_topic_image`
- `scripts/verify_permission_filters.php` (the v1.0 PERM-01..05 runner, run with `ddev drush php-script`) and `scripts/verify_qa_search.php` are starting points for the live check (D-20).
- `js/deepchat-links.js` links citations on the client, inside DeepChat's shadow DOM, by turning the Sources list into a map from number to link. It must keep working with rewritten answers (D-19).
- `AiOverviewService::buildContext()` and `summarize()` (`AiOverviewService.php:95`, `:146`) number the overview's sources. The overview gets the D-19 rewrite too.

### Established Patterns
- Config lives in module `config/install` and `config/optional`. Install-time wiring is in `localnodes_platform_install()` (`localnodes_platform.install`).
- Group context reaches chat through `hook_preprocess_ai_deepchat`, not `hook_deepchat_settings`, which fires before `connect` is set. The module's comments explain this.
- Index settings are `index_directly: true`, `cron_limit: 50` and `track_changes_in_references: true`. Qdrant chunks are 384 tokens with 50 overlap, pooled with `average_pool`. The RAG tool is limited to `social_posts` and `social_comments`, 10 results, minimum score 0.3 (`ai_agents.ai_agent.group_assistant.yml`).
- `rendered_item` renders content as the anonymous role on both indexes. Research should confirm that members-only Topics still index their body text under anonymous field access.
- Fixes to contrib modules are composer patches (`patches/`, `extra.patches`). There are four drupal/ai patches, including `ai-search-citation-fields.patch`, which adds the citation fields to RAG output.
- Search URLs use `/search/all/<word>`. The `?keys=` form ignores the word (DEMO-AUDIT).

### Integration Points
- **New `localnodes_import` module.** It needs:
  - a Group route tab ("Import") and a new group permission
  - the Topic and its `group_node:topic` relationship created in the same request; with `index_directly: true`, a relationship added in a later request leaves `group_id` out of the indexed item
  - the Source fields on Topic (field storage, field config, and form and view displays in config/install)
  - a restricted text format for imported HTML

  With `index_directly: true`, each Topic would be embedded inside the batch request itself, so the import has to hand indexing to the background worker instead (D-12).
- **Background worker.** Cron runs only three times at install (`docker/entrypoint.sh:141-147`). No recurring cron or queue runner was found in `docker/`, and `automated_cron` isn't in the social profile's dependencies. D-12 needs a real recurring worker on every instance. Research confirms what runs today and picks one, for example a scheduled `drush cron` (a Coolify scheduled task, or a cron process in the image) or queue processing triggered by the import. Adding infrastructure to a live instance follows the production rule.
- **Chat request path.** DeepChat block (`block.block.socialblue_aideepchatchatbot.yml`) → `ai_chatbot` `DeepChatApi` → `AiAssistantApiRunner` (assistant `group_assistant`, then agent `group_assistant`) → `ai_search:rag_search` (`RagTool`) → Search API `QUERY_PRE_EXECUTE` (`SearchQuerySubscriber`) → `search_api_ai_search` backend → `QdrantProvider::prepareFilters()`.
- **Why citation numbers skip (KNOW-04).**
  - `RagTool` labels results "Search result: #$i" (`RagTool.php:145`), and the count restarts at 1 for each of the two indexes the agent searches.
  - Several chunks of one page each get their own number.
  - The prompt asks the LLM to list only the sources it used, so numbers skip ([1], [2], [4] was seen live).
  - `CitationMetadata` stores absolute URLs at index time (`CitationMetadata.php:117`, `:180`), so their host is whatever the indexer ran under.
- **Server limits.** `docker/Dockerfile:74-77` sets `memory_limit 512M`, `upload_max_filesize 64M`, `post_max_size 64M` and `max_execution_time 300`. `max_file_uploads` is left at PHP's default of 20. The DDEV stack has no custom PHP ini (`.ddev/php/` holds only the example), so it uses DDEV's defaults; check them before testing uploads locally.
- **Nuxt onboarding app.** `../localnodes-onboarding` is a separate repo built on Nuxt 4 and Nuxt UI 4, with styles in `app/assets/css/main.css`. It receives the shared tokens (D-03).

</code_context>

<specifics>
## Specific Ideas

- **Load-bearing for step 3a.5 and `/gsd-ui-phase`:** `22-UI-SPEC.md` in this phase folder IS the v4.0 design contract (DES-01). It must cover every member and organizer flow in v4.0 (onboarding, import, treasury, proposals and voting, sanctions, disputes, exit) at pattern level, with screen-level detail for the import screens. A spec covering only Phase 22's screens fails DES-01 and success criterion 5. Phases 21 and 23 reference it.
- The first test corpus for KNOW-02 comes from DEMO-SCRIPT.md. It's the P2P Foundation wiki pages Bioregionalism, Cosmo-Localization (and Cosmo-Localism), Commons-Based Peer Production and Commons Transition. The license evidence is the wiki footer's CC BY-SA badge, which links to creativecommons.org/licenses/by-sa/4.0/ (checked 2026-11-03). The wiki's "P2P Foundation:Copyrights" page is empty, so don't cite it.
- The imported slice must answer the DEMO-SCRIPT rehearsal questions with sources:
  - "What does bioregionalism organize life around?"
  - "What is cosmo-localization, and who is it associated with?"
  - "How is commons-based peer production different from market or firm production?"
- The bulk-upload judge needs 20+ PDF and Word files in one action (success criterion 1). Build a test set of at least 21 mixed PDF, DOCX and DOC files, including one scanned PDF to exercise the "not searchable" path.
- The audience is community organizers and members, not developers or crypto natives (Phase 19 specifics). Because a tester who didn't build the import screens must use them unaided, the screens have to explain themselves.
- The demo-site footer wording from DEMO-SCRIPT ("Demo site. Not affiliated with the P2P Foundation. Content from the P2P Foundation Wiki, CC BY-SA 4.0.") belongs to Phase 24's demo instance, not this phase. The Source box should make that site easy to build.

</specifics>

<deferred>
## Deferred Ideas

- OCR for scanned or image-only PDFs (PROJECT.md lists multi-modal media as out of scope).
- Extracting spreadsheets and slides (xlsx, pptx); no extractor reads them today.
- A LocalNodes sub-theme of socialblue, if shared tokens on stock socialblue prove too limiting (D-03).
- Publishing `localnodes_import` on drupal.org through Phase 19's path-repo flow.
- ~~Automatic license detection for non-wiki sites (`rel="license"` links, CC badges) as a pre-fill hint.~~ Brought into scope by D-25(a) (detected and shown read-only, not as a pre-fill).
- Phase 23 (D-25): a "Report a problem with this page" link on imported pages, the site terms, and the takedown process.
- Phase 23 (D-26): AI-suggested topic types at sign-up.
- A live permission check on Cascadia. It needs Tom's OK, and belongs with Phase 20 or 24.

</deferred>
