# Phase 22: Document Importer & Cited Group Answers - Research

**Researched:** 2026-11-04
**Domain:** Drupal 10.6 / Open Social 13 bulk import (Batch API, file uploads, safe web fetching, MediaWiki API), background indexing worker, import log, accessibility test tooling
**Confidence:** MEDIUM (architecture HIGH; the stack is MEDIUM because the two new composer packages are `[ASSUMED]` choices behind checkpoints). The installed code was read and three behaviours were probed on the local DDEV stack. External services were probed where reachable. The P2P Foundation wiki could not be reached.

**Scope note:** `22-AI-SPEC.md` already covers the retrieval, permission, citation and Gemini side (F-1 to F-3, D-17 to D-20, eval E1 to E12, guardrails). `22-UI-SPEC.md` covers screens S1 to S8 and the copy. This file covers what those two leave open: the importer, the worker, the import log, fetch safety, the Topic source fields, test feasibility and the browser-test tooling. Where this file touches the AI side, it points to the AI-SPEC section rather than repeating it.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions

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
- **D-14:** Provenance: three fields on the Topic hold the source address, license and attribution. They show in a "Source" box on the page and reach the assistant (indexed and exposed through `CitationMetadata`) so it can cite them. The steward picks the license for each import from a short list, and P2P Foundation pages pre-fill CC BY-SA 4.0. The attribution follows DEMO-SCRIPT: "Source: P2P Foundation Wiki, ‹page address›, CC BY-SA 4.0", plus a note that the formatting was converted, because CC BY-SA 4.0 requires indicating changes. Quoted third-party passages stay as quotes with their own citations and are never presented as LocalNodes content.
- **D-15:** Duplicates: importing the same file (matched by content hash) or the same address (matched by source URL) into the same Group skips the copy. Instead it offers "refresh from source", which updates the existing Topic and keeps its address.
- **D-16:** Titles: a file's Topic title comes from the document's own title metadata, falling back to a cleaned-up file name. A web page keeps its page title.

### Post-UI-SPEC decisions (Tom, 2026-11-04)
- **D-21:** Keep an import log. Each run's per-file report is stored, and the Import tab lists past imports, each reopening its report read-only (UI-SPEC S1/S4). This replaces the "no stored history" planner assumption.
- **D-22:** Long lists page through every item: the S5 "waiting" and "can't be searched" lists and the Past imports list, 50 per page, with Drupal's standard pager.
- Brand and shape (UI-SPEC): teal `#0f766e` primary (stock socialblue blue fails AA), the Nuxt marketing page stays dark with task pages forced light, and radius is 6px on controls and 8px on cards.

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
- The Topic type (`field_topic_type`) for imported Topics: reuse an existing term such as "Content", or add one in config/install.
- Browser-test tooling for the axe-core checks (for example, Playwright with `@axe-core/playwright`), as long as any session can rerun it.
- The background indexing worker (see Integration Points: no recurring cron runs on deployed instances today).
- Plan and wave breakdown, provided the UI-SPEC is produced before any screen work.

### Deferred Ideas (OUT OF SCOPE)
- OCR for scanned or image-only PDFs (PROJECT.md lists multi-modal media as out of scope).
- Extracting spreadsheets and slides (xlsx, pptx); no extractor reads them today.
- A LocalNodes sub-theme of socialblue, if shared tokens on stock socialblue prove too limiting (D-03).
- Publishing `localnodes_import` on drupal.org through Phase 19's path-repo flow.
- Automatic license detection for non-wiki sites (`rel="license"` links, CC badges) as a pre-fill hint.
- A live permission check on Cascadia. It needs Tom's OK, and belongs with Phase 20 or 24.
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| KNOW-01 | A steward can bulk-upload PDFs and Word files into a Group. They're indexed and searchable without per-file manual steps. | Pattern 1 (per-file upload route), Pattern 2 (Batch with deferred tracking and a durable import item), Pattern 3 (worker loop, the step that makes "without per-file manual steps" true on deployed instances), Pattern 4 (extraction once at import), Pitfalls 1 to 9 |
| KNOW-02 | A steward can import a list of public web or wiki page URLs into a Group as Topics. Each keeps its source URL, license and attribution line. The P2P Foundation wiki slice from `DEMO-SCRIPT.md` is the first test corpus. | Pattern 5 (safe fetch client), Pattern 6 (MediaWiki and generic extraction), Pattern 7 (source fields, Source box, restricted format), Pattern 8 (dedupe and refresh). **Blocker:** the P2P wiki is behind a Cloudflare challenge (Finding 1) |
| KNOW-03 | A member gets answers citing only content they may see; a non-member gets no private Group content. | AI-SPEC §3–5 (not repeated). Added here: anonymous `rendered_item` does index a members-only body (verified, Finding 4), so the leak tests have a real positive control. Kernel feasibility and the test-harness options are under Validation Architecture |
| KNOW-04 | Citation numbers are continuous and each points to a real source. | AI-SPEC §4 (CitationRewriter, SourceRegistry). Added here: imported pages carry root-relative links built at answer time, and `field_source_url` is the external attribution, never the citation target |
| DES-01 | A design contract fixes visual language, components, copy and accessibility for every v4.0 flow before the first screen is built. | Done (`22-UI-SPEC.md`, approved). Added here: S4 as specified can't be met without two code changes, because the batch page renders in the Gin admin theme and the JS progress bar ignores Twig (Finding 2). Plus the axe-core harness (Pattern 10) |
</phase_requirements>

## Project Constraints (from CLAUDE.md)

- Config source of truth is module `config/install` / `config/optional`. Fresh installs must work out of the box. [VERIFIED: CLAUDE.md]
- **No `hook_update_N()`** for config changes. **No `drush config:set` in `docker/entrypoint.sh`.** Install-time config goes in a module `hook_install()` (for example `localnodes_platform_install()`). [VERIFIED: CLAUDE.md]
- **Never run `drush deploy` / `config:import`.** Fresh install is `site:install social` → `drush en localnodes_platform` → `drush cr`. Redeploy is `drush updatedb -y && drush cr`. [VERIFIED: CLAUDE.md; docker/entrypoint.sh:56-80, 204-214]
- The entrypoint holds only infrastructure: service readiness, Qdrant collection setup, install-state detection and `site:install`, module enablement and demo content, file permissions, and Solr/vector indexing. A recurring indexing worker falls under "Solr/vector indexing". [VERIFIED: CLAUDE.md]
- App configuration (permissions, prompts, block placement) belongs in module config YAML, not the entrypoint. [VERIFIED: CLAUDE.md]
- One Docker image for all instances. Applying config changes means a fresh deploy. [VERIFIED: CLAUDE.md]
- Global (user) rules: 8 GB RAM Mac running two DDEV projects. Judge slowness by load average, not free RAM. Don't add standing services. Use `ctx7` for library docs. [VERIFIED: ~/.claude/CLAUDE.md]
- MEMORY: `ddev composer install` runs flag-free. Don't reintroduce `--ignore-platform-req`. A full `composer update` breaks on the `ai_agents` dev-1.3.x drift. Phase 18 re-synced the lock with a scoped update plus a graft. [VERIFIED: .planning/workstreams/v4/STATE.md:112-116]

## Summary

The importer is ordinary Drupal plumbing, but five facts found while reading the installed code and probing the stack change the plan. (1) **The P2P Foundation wiki serves a Cloudflare managed challenge to server-side clients.** `api.php` and the article URL both answered `HTTP/2 403` with `cf-mitigated: challenge` to an honest User-Agent, and WebFetch got 403 too. Success criterion 2 can't be demonstrated live against the real wiki from a server unless the P2P Foundation lets the importer through. The importer itself is unaffected: the MediaWiki API shape was verified live on Wikipedia. (2) **The Batch progress page renders in Gin, not socialblue.** `/batch` is an admin route, and Open Social grants `view the administration theme` to every authenticated user. The JS progress bar is also built by `Drupal.theme.progressBar` in bootstrap's `progress.js`, so a Twig override never reaches it. UI-SPEC S4 needs a theme negotiator plus a JS override. (3) **Nothing runs cron on deployed instances.** Every `ultimate_cron` job on the DDEV site shows "Behind schedule" with its last start on 2026-05-23. `search_api_cron` is on a 15-minute schedule, so even a recurring `drush cron` wouldn't index promptly. (4) **Anonymous `rendered_item` does index members-only body text.** A rolled-back probe showed `anon_access_view=false` and `body_in_render=YES`. The biggest open question in AI-SPEC pitfall 11 is closed, and a Wave 0 test through the real processor still confirms it. (5) **Local uploads can't work yet.** `private://` resolves to `/var/www/private`, which doesn't exist in the DDEV web container (`realpath("private://")` returned `false`), and `field_files` uses the private scheme. The DDEV web server isn't serving HTTP at the moment either (mkcert is missing on the host).

The recommended shape: a `localnodes_import` module with (a) a JSON upload route, one file per request, protected by `_group_permission` plus `_csrf_request_header_token` and handled by core's `file.upload_handler`; (b) Batch API operations, one source per operation. Each operation wraps Topic creation and `$group->addRelationship($node, 'group_node:topic')` in `startBatchTracking()` on the AI indexes and writes a durable `localnodes_import_item` row before and after the risky step. (c) Two small content entities (run and item) for the D-21 log and the D-22 pagers. (d) A fetch client built on Symfony's `NoPrivateNetworkHttpClient`, which resolves DNS once, pins the address and re-checks every redirect, with a custom blocklist, ports 80 and 443 only, and size and time caps. (e) A MediaWiki path (`action=parse` plus `siteinfo rightsinfo`) and a generic path through `fivefilters/readability.php` ^3.3, the last line that supports PHP 8.3. (f) A dedicated `imported_html` text format. (g) A background loop forked by `docker/entrypoint.sh` that runs `drush cron:run search_api_cron --force` and `drush cron` as `www-data` every 60 seconds.

**Primary recommendation:** Build the importer as Batch operations that only *track* items (`startBatchTracking()`), and ship a recurring worker in the image (the entrypoint-forked loop) in the same phase. Without the worker, KNOW-01's "searchable without per-file manual steps" is false on every deployed instance.

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| File picking, drop zone, per-file progress, retry, stop | Browser / Client | — | Progressive enhancement over `<input type=file multiple>` (D-11). XHR `upload.onprogress` gives determinate progress |
| Per-file upload, validation, temp storage | API / Backend (Drupal route) | Database / Storage (file_managed, private://) | Core `file.upload_handler` runs the validators, renames and locks; the file stays temporary until a Topic uses it |
| Import run (Topic creation, Group relationship, extraction, dedupe) | API / Backend (Batch API) | Database / Storage | One request per source; the server owns every decision |
| Web fetching (SSRF-safe), MediaWiki API, main-content extraction | API / Backend | — | User-supplied URLs must be fetched under server control, with IP pinning |
| HTML sanitising | API / Backend (on save) | Frontend Server (text format on render) | Sanitise once on import (E8 checks the stored body), and again by the `imported_html` format on render |
| Background indexing and cron | Container worker loop (infrastructure) | Database (search_api_item tracker) | Must run without a person waiting; ultimate_cron schedules the jobs |
| "N of M searchable" | API / Backend | Database (tracker table join) | Read from `search_api_item` (status 0 or 1) and the import item's "no text" flag |
| Import log and paging | Database / Storage (content entities) | API / Backend (pager) | D-21 and D-22; the item rows also back the S5 lists |
| Source box | Frontend Server (render: extra field and template) | — | Composite of three fields, the file link and import metadata |
| Batch page theme and progress ARIA | Frontend Server (theme negotiator) | Browser (JS progress override) | `/batch` is an admin route; the JS bar is themed in JS |
| Permission (who can import) | API / Backend (group permission) | — | `_group_permission` route requirement; group_manager gets the grant in `hook_install()` |

## Standard Stack

### Core (already installed; versions from composer.lock)
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| drupal/core | 10.6.3 | Batch API, `file.upload_handler`, CSRF header check, `Html`/`Xss` utilities, pager | The platform [VERIFIED: composer.lock] |
| drupal/group | 2.3.1 | `GroupInterface::addRelationship()`, `MODULE.group.permissions.yml`, `_group_permission` | Open Social's group layer [VERIFIED: composer.lock; html/modules/contrib/group/src/Entity/GroupInterface.php:51, src/Access/GroupPermissionHandler.php:19] |
| drupal/search_api | dev-1.x @ 8f74569afe | `startBatchTracking()`, tracker table, `drush search-api:index` | Already drives every index [VERIFIED: composer.lock; Index.php:1253-1319] |
| drupal/ultimate_cron | 8.x-2.0-alpha8 | Job scheduling behind `drush cron`; `cron:run --force`; `cron:unlock --all` | Shipped and enabled by Open Social [VERIFIED: ultimate_cron.info.yml:8; `drush cron:list` on DDEV] |
| drupal/ai_file_to_text | dev-1.0.x @ bbb9620708 | Text extraction (smalot 2.12.3, PhpWord 1.4.0) | Already a `localnodes_platform` dependency [VERIFIED: localnodes_platform.info.yml:13; composer.lock] |
| smalot/pdfparser | v2.12.3 | PDF text and the `Title` detail in one parse | Pure PHP; Poppler isn't installed in either image [VERIFIED: composer.lock; `which pdftotext` empty in DDEV; docker/Dockerfile:47-58 installs no poppler-utils] |
| phpoffice/phpword | 1.4.0 | DOCX, ODT and DOC (MsDoc reader) | Already used by `WordExtractor` [VERIFIED: composer.lock] |
| guzzlehttp/guzzle | 7.10.0 | Drupal's `http_client` (not used for user URLs; see below) | Core dependency [VERIFIED: composer.lock] |
| masterminds/html5, league/uri | 2.10.0, 7.8.0 | Already locked; they satisfy readability.php 3.x's requirements | [VERIFIED: composer.lock] |

### New packages (composer)
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| `symfony/http-client` (+ `symfony/http-client-contracts`) | ^6.4 (latest 6.4.49, 2026-10-26) | `NoPrivateNetworkHttpClient` for every user-supplied URL | All web-page and MediaWiki fetches (D-13) [ASSUMED: package choice; behaviour read from the 6.4 source, see Pattern 5] |
| `fivefilters/readability.php` | ^3.3 (3.3.3, 2025-04-26) | Main-content extraction for non-MediaWiki pages | Generic path of D-13. **Pin ^3.3:** v4.x requires `php >=8.4` and the images run PHP 8.3 [ASSUMED: package choice; requirements read from packagist metadata] |

### New packages (npm, dev-only, root `package.json`)
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| `@playwright/test` | 1.63.0 or 1.64.x | Browser runner for the axe and keyboard smoke tests | S1–S8 automated gate (D-05). Use `channel: 'chrome'` so no browser download is needed [CITED: github.com/microsoft/playwright docs/src/browsers.md] |
| `@axe-core/playwright` | 4.13.0 or 4.14.0 (depends on `axe-core ~4.14.0`) | `new AxeBuilder({ page }).withTags([...]).analyze()` | Same [CITED: github.com/dequelabs/axe-core-npm packages/playwright/README.md] |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| `NoPrivateNetworkHttpClient` | Guzzle (already present) + own DNS check + `CURLOPT_RESOLVE` pin + manual redirects | No new package, but it hand-rolls exactly the subtle part (resolve once, pin, re-check per hop, strip auth headers across hosts). Use only if the composer lock change proves impossible |
| `fivefilters/readability.php` | A hand-written `<main>`/`<article>` DOM heuristic | Fewer dependencies but worse extraction. Acceptable fallback only if the lock graft fails, because MediaWiki (the KNOW-02 corpus) doesn't need it |
| Entrypoint-forked worker loop | Compose sidecar `worker` service (same image, `depends_on: opensocial: {condition: service_healthy}`) | Cleaner supervision, but it needs a compose change. Whether Coolify re-reads compose for existing git-sourced Applications is unverified, and a missing sidecar fails silently (Open Question 2) |
| Entrypoint-forked worker loop | Coolify Scheduled Task (`drush cron` every minute) | UI-only per Coolify docs (no API found), so it's state outside git and breaks automated provisioning [CITED: coolify.io/docs/applications/operations/scheduled-tasks] |
| Entrypoint-forked worker loop | `automated_cron` | Runs at the end of page requests only, under Apache's 300 s limit, and isn't a worker. Rejected |
| Content entities for the import log | `hook_schema()` tables | Also fine. Entities give typed fields, access handlers, cache tags and entity-query `->pager(50)` for free |

**Installation:**
```bash
# Composer: DON'T run a bare `composer update` (Phase 18: ai_agents dev-1.3.x drift).
ddev composer require 'symfony/http-client:^6.4' 'fivefilters/readability.php:^3.3' --no-update
ddev composer update symfony/http-client symfony/http-client-contracts fivefilters/readability.php --no-install
# Inspect the lock diff: only these three packages may be added and nothing removed.
# If prod packages drop out, use Phase 18's graft procedure (STATE.md:116).
ddev composer install

# npm (root package.json, devDependencies only). Specs go in tests/a11y/*.spec.ts (vitest only picks up *.test.ts).
npm install --save-dev --save-exact @playwright/test@1.63.0 @axe-core/playwright@4.13.0
# No `npx playwright install`: use channel 'chrome' (Google Chrome is installed).
```

**Version verification:** `npm view` (2026-11-04): `@playwright/test` latest 1.64.1 (2026-10-14), 1.64.0 (2026-10-07), 1.63.0 (2026-09-04). `@axe-core/playwright` latest 4.14.0 (2026-10-15), 4.13.0 (2026-08-11). Neither has a `postinstall` script. Packagist: `fivefilters/readability.php` v3.3.3 (2025-04-26), v4.1.0 (2026-07-30, php ≥8.4). `symfony/http-client` v6.4.49 (2026-10-26, php ≥8.1). [CITED: npm registry via `npm view`; packagist p2 metadata. Not VERIFIED: the legitimacy seam returned SUS for both npm packages and doesn't cover composer]

## Package Legitimacy Audit

| Package | Registry | Age | Downloads | Source Repo | Verdict | Disposition |
|---------|----------|-----|-----------|-------------|---------|-------------|
| `@playwright/test` | npm | latest release 3 weeks old (package ~6 yrs) | ~106.9M/wk | github.com/microsoft/playwright | [SUS] reason "too-new" (release cadence) | Flagged: planner adds `checkpoint:human-verify` before install. Pinning 1.63.0 (2 months old) reduces the flag's cause |
| `@axe-core/playwright` | npm | latest release 3 weeks old | ~22.0M/wk | github.com/dequelabs/axe-core-npm | [SUS] reason "too-new" | Flagged: checkpoint before install. Pin 4.13.0 |
| `symfony/http-client` | Packagist | ~8 yrs (6.4.49 released 2026-10-26) | not measured by the seam | github.com/symfony/http-client | not run: the seam supports npm/pypi/crates only | `[ASSUMED]` package choice. Checkpoint before `composer require` |
| `symfony/http-client-contracts` | Packagist | transitive of the above | — | github.com/symfony/http-client-contracts | not run | `[ASSUMED]`; arrives with the above |
| `fivefilters/readability.php` | Packagist | ~5 yrs (3.3.3 released 2025-04-26) | 1.37M total, ~110k/month | github.com/fivefilters/readability.php | not run | `[ASSUMED]` package choice. Not abandoned; `andreskrey/readability.php` is abandoned in its favour. Checkpoint before `composer require` |

The `gsd-tools query package-legitimacy check --ecosystem npm` seam returned `SUS` for both npm packages with reasons `["too-new"]`, `postinstall: null` and `deprecated: false`. The flag is about the latest release date, not the project. [VERIFIED: gsd-tools seam output 2026-11-04]

**Packages removed due to [SLOP] verdict:** none
**Packages flagged as suspicious [SUS]:** `@playwright/test` [WARNING: flagged as suspicious — verify before using.], `@axe-core/playwright` [WARNING: flagged as suspicious — verify before using.]. The planner inserts a `checkpoint:human-verify` before installing each.

## Architecture Patterns

### System Architecture Diagram

```
 Steward (browser)                                   Drupal (PHP-FPM / Apache request)                 Storage / services
 ─────────────────                                   ─────────────────────────────────                 ──────────────────
 S2 pick/drop files ──XHR POST, 1 file/request──────▶ /group/{g}/import/files/upload
   (X-CSRF-Token from /session/token)                 _group_permission + _csrf_request_header_token
                                                      file.upload_handler (validators, rename, lock) ─▶ file_managed (status 0)
   ◀── JSON {fid} or {error} ─────────────────────── record fid in PrivateTempStore[g] ─────────────▶ private://localnodes_import/{g}/
 all rows done ──POST form (fids, visibility, license, credit)──▶ UploadFilesForm::submit
                                                      re-check each fid (owner, temp, in tempstore)
                                                      create import_run + one import_item per source ─▶ localnodes_import_run/_item
                                                      batch_set(BatchBuilder) ──▶ /batch  [ThemeNegotiator → socialblue]
 S3 paste URLs ──POST──────────────────────────────▶ ImportWebPagesForm (validate lines, scheme, private IP literal)
                                                                 │
                                       ┌─────────────────────────┴──────────── per operation (one source) ─────────────┐
                                       │ startBatchTracking(social_posts, social_comments)  ── try/finally             │
                                       │ item.outcome = processing (saved BEFORE the risky step)                        │
                                       │ file:  sha256 → dedupe (gid,hash) → extract text+title (smalot/PhpWord)       │
                                       │ web:   SafeFetcher (NoPrivateNetworkHttpClient, pin, 80/443, caps)            │──▶ remote site
                                       │        MediaWiki? → api.php action=parse + siteinfo rightsinfo                │
                                       │        else      → Readability                                                │
                                       │        sanitize (Html::load → absolutize/strip → Xss::filter) → imported_html │
                                       │        dedupe (gid, canonical URL) → duplicate | refresh                      │
                                       │ Node::create(topic, visibility, source fields, field_files/body) → save       │──▶ node + search_api_item (status 1)
                                       │ $group->addRelationship($node, 'group_node:topic')   (same request)           │──▶ group_content
                                       │ FileTextStore::put(file, text)   (extract once, reuse at index time)          │──▶ key_value
                                       │ item.outcome = imported | not_searchable | duplicate | failed                │
                                       └────────────────────────────────────────────────────────────────────────────────┘
                                                      finish → redirect S4 report (/group/{g}/import/runs/{run})
 S1/S4/S5 status ◀──────────────────────────────────── join import_item ⨝ search_api_item(index social_posts) ─────────▶ N of M, waiting, no-text

 Container worker loop (forked by entrypoint after install, as www-data, every 60 s):
   drush cron:run search_api_cron --force  ──▶ SearchApiAiSearchBackend → FileContentExtractor (FileTextStore hit) → Gemini embeddings → Qdrant
   drush cron                               ──▶ ultimate_cron due jobs (activity queues, emails, file_cron, system_cron …)
```

### Recommended Project Structure
```
html/modules/custom/localnodes_import/
├── localnodes_import.info.yml            # deps: group, gnode, social_group, social_topic, file, link, options, filter, search_api, social_ai_indexing
├── localnodes_import.install             # hook_install(): grant group permission; extend field_files extensions; field display wiring
├── localnodes_import.module              # extra field (Source box), hook_node_view, hook_node_delete (log), hook_theme, library alter
├── localnodes_import.group.permissions.yml  # 'import content into group'
├── localnodes_import.routing.yml         # S1 tab, S2/S3 forms, upload JSON route, run report, status JSON, refresh confirm
├── localnodes_import.links.task.yml      # Group "Import" tab (base_route entity.group.canonical)
├── localnodes_import.libraries.yml       # upload.js, progress-a11y.js, import.css (tokens from UI-SPEC)
├── localnodes_import.services.yml
├── config/install/
│   ├── field.storage.node.field_source_url.yml        field.field.node.topic.field_source_url.yml
│   ├── field.storage.node.field_source_license.yml    field.field.node.topic.field_source_license.yml
│   ├── field.storage.node.field_source_attribution.yml field.field.node.topic.field_source_attribution.yml
│   └── filter.format.imported_html.yml
├── src/
│   ├── Entity/{ImportRun,ImportItem}.php              # content entities, base fields only (D-21)
│   ├── Access/ImportLogAccessControlHandler.php       # view = group permission on the run's group
│   ├── Controller/{ImportLandingController,UploadController,RunReportController,SearchStatusController}.php
│   ├── Form/{UploadFilesForm,ImportWebPagesForm,RefreshFromSourceConfirmForm}.php
│   ├── Batch/ImportBatch.php                          # static ops + finished callback
│   ├── Service/{DocumentTextExtractor,SafeFetcher,MediaWikiClient,WebPageExtractor,HtmlSanitizer,DuplicateFinder,SearchStatus,TopicFactory}.php
│   └── Theme/BatchThemeNegotiator.php                 # socialblue on /batch when the batch is ours
├── js/{upload.js,progress-a11y.js}
├── templates/{localnodes-import-source-box,localnodes-import-report,localnodes-import-status}.html.twig
└── tests/
    ├── fixtures/{import/manifest.yml, mediawiki/*.json + README.md}
    └── src/{Unit,Kernel,Functional}/...
html/modules/custom/social_ai_indexing/src/Service/FileTextStore.php   # key_value cache (fid+sha256 → text), used by import and FileContentExtractor
docker/entrypoint.sh                                                   # + worker loop just before `exec apache2-foreground`
tests/a11y/{playwright.config.ts, global-setup.ts, import.spec.ts}      # axe + keyboard smoke (D-05)
```

### Pattern 1: Per-file upload route (D-11)
**What:** a JSON POST route that accepts exactly one file, validates it with core's upload handler and returns a temporary file id. The S2 form then submits the list of ids.
**When to use:** always with JS. The no-JS path posts `files[]` through the same form (Pattern 1b).
**Why this transport:** `managed_file` with `#multiple` sends all files in one request, so it hits `max_file_uploads` (20) and the 64 MB `post_max_size` and has no per-file progress. [VERIFIED: docker/Dockerfile:73-79 sets `upload_max_filesize = 64M`, `post_max_size = 64M` and leaves `max_file_uploads` unset; DDEV runtime `max_file_uploads=20`, `upload_max_filesize=100M`, `post_max_size=100M` via `php -r ini_get`]

```yaml
# localnodes_import.routing.yml (sketch)
localnodes_import.upload_file:
  path: '/group/{group}/import/files/upload'
  defaults:
    _controller: '\Drupal\localnodes_import\Controller\UploadController::upload'
  methods: [POST]
  requirements:
    _group_permission: 'import content into group'
    _csrf_request_header_token: 'TRUE'
  options:
    parameters:
      group:
        type: entity:group
```
- `_csrf_request_header_token` is honoured for write methods. For an authenticated user with a session, it requires an `X-CSRF-Token` header validated against `'X-CSRF-Token request header'`. JS gets the token from `/session/token` (`system.csrftoken`, `_access: 'TRUE'`). [VERIFIED: core/lib/Drupal/Core/Access/CsrfRequestHeaderAccessCheck.php:18 `const TOKEN_KEY = 'X-CSRF-Token request header';`, :50-66, :80-105; core/modules/system/system.routing.yml:532-536]
- Handler: `\Drupal::service('file.upload_handler')->handleFileUpload(new FormUploadedFile($request->files->get('file')), $validators, "private://localnodes_import/{$gid}", FileExists::Rename, FALSE)`, then `$result->hasViolations()`. Pass `$throw = FALSE`: the `TRUE` form is deprecated in 10.3. [VERIFIED: core/modules/file/src/Upload/FileUploadHandler.php:177 signature, :184-185 deprecation; file.services.yml:12 `file.upload_handler`; src/Upload/FormUploadedFile.php:28]
- Validators (constraint plugin IDs): `['FileExtension' => ['extensions' => 'pdf docx doc odt txt md'], 'FileSizeLimit' => ['fileLimit' => $bytes], 'FileNameLength' => []]`. [VERIFIED: core/modules/file/src/Plugin/Validation/Constraint/FileExtensionConstraint.php:15 `id: 'FileExtension'`, :33 `public string $extensions;`; FileSizeLimitConstraint.php:13 `id: 'FileSizeLimit'`, :38 `public int $fileLimit = 0;`; FileNameLengthConstraint.php:13 `id: 'FileNameLength'`]
- Bind uploads to the steward and the Group: push each new fid into `PrivateTempStore('localnodes_import')->set("uploads:{$gid}", [...])`. On form submit, accept a fid only if it's in that list, `$file->getOwnerId() == current uid`, and `$file->isTemporary()`. Never trust the client's fid list.
- **Per-file limit (discretion): 20 MB**, shown as `min(20 MB, Environment::getUploadMaxSize())`. It's well under 64 MB, and it keeps smalot's memory below the 512M `memory_limit` (Pitfall 3). One file per request.

**Pattern 1b (no JS):** the same `UploadFilesForm` with `'#type' => 'file', '#multiple' => TRUE, '#name' => 'files[]'`. In submit, call `file_save_upload('files', $validators, $destination, NULL, FileExists::Rename)`. The UI-SPEC note prints `ini_get('max_file_uploads')` and `post_max_size` from the runtime (S2). See Pitfall 2 for the over-size POST.

### Pattern 2: Batch operation with deferred indexing and a durable item row (D-12, D-21)
**What:** one Batch operation per source. Each one:
1. loads its `localnodes_import_item` and saves `outcome = processing`;
2. calls `startBatchTracking()` on `social_posts` and `social_comments`;
3. does the work;
4. saves the final outcome;
5. calls `stopBatchTracking()` in `finally`.

`startBatchTracking()` increments a static counter keyed by index id, and `trackItemsInsertedOrUpdated()` still writes the tracker row but skips `post_request_indexing` while batch tracking is on. So the Topic is **tracked** (`search_api_item.status = 1`) but **not embedded** in the batch request. [VERIFIED: html/modules/contrib/search_api/src/Entity/Index.php:1253-1276, :1306-1319]

```php
// Source: pattern from Index.php:1260-1319 + GroupInterface.php:51 (read 2026-11-04)
public static function importFile(int $item_id, array &$context): void {
  $items = \Drupal::entityTypeManager()->getStorage('localnodes_import_item');
  $item = $items->load($item_id);
  $item->set('outcome', 'processing')->save();       // durable BEFORE the risky step (Pitfall 3)

  $indexes = array_filter(\Drupal::entityTypeManager()->getStorage('search_api_index')
    ->loadMultiple(['social_posts', 'social_comments']));
  foreach ($indexes as $index) {
    $index->startBatchTracking();
  }
  try {
    $outcome = \Drupal::service('localnodes_import.topic_factory')->fromFile($item);   // never throws: returns an ImportOutcome
    $item->set('outcome', $outcome->code)->set('reason', $outcome->reason)->set('nid', $outcome->nid)->save();
  }
  catch (\Throwable $e) {
    \Drupal::logger('localnodes_import')->error('Import item @id failed: @m', ['@id' => $item_id, '@m' => $e->getMessage()]);
    $item->set('outcome', 'failed')->set('reason', 'unknown')->save();
  }
  finally {
    foreach ($indexes as $index) {
      $index->stopBatchTracking();
    }
  }
  $context['message'] = $item->label();   // "7 of 21: ‹name›" is assembled in the progress text
}
```
Inside `TopicFactory`: `Node::create([...])->save()`, then `$group->addRelationship($node, 'group_node:topic')` **in the same operation**. `Group::addRelationship()` creates and saves the relationship right away. [VERIFIED: html/modules/contrib/group/src/Entity/Group.php:144-149] The plugin id `group_node:topic` matches the relationship type `flexible_group-group_node-topic`. [VERIFIED: social_group_flexible_group/config/install/group.content_type.flexible_group-group_node-topic.yml exists]

- The Solr indexes (`social_all`, `social_content`) can keep indexing directly: one Solr document is cheap, and it makes the page keyword-searchable right away.
- `field_topic_type` is `required: true`, so set it. Reuse the "Content" term, looked up by name in `topic_types`. `social_topic_install()` creates `'Blog'`, `'Content'`, `'Dialog'`, `'News'` as content (not config), so look it up and fall back to the first term. [VERIFIED: social_topic.install:104-131; field.field.node.topic.field_topic_type.yml:14 `required: true`]
- Visibility values are `public`, `community` and `group` (labels `'Public'`, `'Community'`, `'Group members'`). [VERIFIED: social_node/config/install/field.storage.node.field_content_visibility.yml:12-21] Offer only the options returned by `social_group_get_allowed_visibility_options_per_group_type('flexible_group', $account, NULL, $group)`, which reads `field_group_allowed_visibility`, and re-check the posted value server-side. [VERIFIED: social_group.module:2080-2099]

### Pattern 3: Background worker loop in the image (D-12)
**What:** after the install/redeploy branches and just before `exec apache2-foreground`, the entrypoint forks a loop that never exits. It runs as `www-data`, inherits the container env that `settings.php` reads with `getenv()`, and calls:
```bash
# docker/entrypoint.sh — recurring cron + search indexing (infrastructure; CLAUDE.md "Solr/vector indexing")
WORKER_INTERVAL="${WORKER_INTERVAL:-60}"
run_as_www() { su -s /bin/bash www-data -c "HOME=/tmp $*"; }
if [ "${WORKER_ENABLED:-true}" = "true" ]; then
  (
    set +e                                   # set -e is inherited by subshells: a failing drush must not kill the loop
    run_as_www "$DRUSH cron:unlock --all" >/dev/null 2>&1   # clear locks left by a killed container (lock_timeout 3600)
    while true; do
      run_as_www "$DRUSH cron:run search_api_cron --force"   # every interval, not ultimate_cron's */15
      run_as_www "$DRUSH cron"                               # all other due jobs (queues, emails, file/system cleanup)
      sleep "$WORKER_INTERVAL"
    done
  ) &
fi
exec apache2-foreground
```
- Why `cron:run search_api_cron --force`: `search_api_cron` uses the `simple` scheduler whose default rule is `'*/15+@ * * * *'`, so a bare `drush cron` indexes only every 15 minutes. `--force` "Skip[s] the schedule check for each job. Locks are still respected." [VERIFIED: ultimate_cron/src/Plugin/ultimate_cron/Scheduler/Simple.php:19-30, :35-38 `'rules' => array('*/15+@ * * * *')`; `drush cget ultimate_cron.job.search_api_cron` → `scheduler: id: simple`; `drush help cron:run`]
- Today nothing runs cron after install: the entrypoint runs `drush cron` three times at fresh install only (`docker/entrypoint.sh:141-147`), and on the DDEV site every job in `drush cron:list` is "B" (behind schedule) with a last start of 2026-05-23. [VERIFIED: docker/entrypoint.sh:141-147; `drush cron:list` 2026-11-04] Because of the 15-minute schedule, the second and third install-time passes probably don't index anything new.
- `su` without `-` keeps the caller's environment [ASSUMED: verify in Wave 0 with `su -s /bin/bash www-data -c 'printenv DB_HOST GEMINI_API_KEY'` inside the image]. `www-data` has shell `/usr/sbin/nologin`, so `-s /bin/bash` is required. [VERIFIED: `getent passwd www-data` in the DDEV web image]
- DDEV parity: run the same loop locally with `web_extra_daemons` in `.ddev/config.yaml`, or by hand (`ddev drush cron:run search_api_cron --force`) in tests. [CITED: DDEV docs, customization-extendibility.md "web_extra_daemons"]
- The S5 stale-worker alert at 1 hour sits well above a 60 s loop, so a stalled worker is the only way to reach it.

### Pattern 4: Extract once at import, reuse at index time (F-4, D-12, D-16)
- **PDF:** one smalot parse with a memory-safe config gives both the text and the `Title` detail. `ai_file_to_text`'s `extract(..., 'text')` uses a default `new Parser()` with no config. [VERIFIED: ai_file_to_text/src/Pdf/PdfToHtml.php:95-103] smalot's `Config` offers `setRetainImageContent(bool)` and `setDecodeMemoryLimit(int)`. [VERIFIED: vendor/smalot/pdfparser/src/Smalot/PdfParser/Config.php:137, :147]
- **DOCX/ODT title:** read `docProps/core.xml` (`dc:title`) or `meta.xml` through `ZipArchive`. That's cheap, with no second full parse. Text comes from `ai_file_to_text.extractor_manager->extract($realpath, $ext, 'text')` (AI-SPEC §4 step 7).
- **DOC:** PhpWord's `MsDoc` reader builds paragraphs from the PAPX/FKP structures. The piece-table "complex" flag is commented out (`// $fComplex = ($mem >> 13) & 1;`), so fast-saved or complex legacy files may come out partial or empty. Treat `.doc` as best-effort and test it on the 3 hand-made legacy files (AI-SPEC reference dataset). [VERIFIED: vendor/phpoffice/phpword/src/PhpWord/Reader/MsDoc.php:205, :1292] [ASSUMED: extraction quality on real files]
- **Store the text** in a `social_ai_indexing` `FileTextStore` (key_value collection, key `fid`, value `{sha256, text, extracted_at}`). Fix `FileContentExtractor` (F-4) to read the store first and to extract and store on a miss. Then a reindex never re-parses a 20 MB PDF, and `localnodes_import` doesn't need to couple to the processor.
- **"Not searchable":** `mb_strlen(trim($text)) < 50` (AI-SPEC §4 step 7) is stored on the import item as `outcome = imported_not_searchable` with `reason = scanned_pdf | no_text`. The tracker can't tell these apart, because a text-less Topic still indexes (title only) and reaches status 0.

### Pattern 5: SSRF-safe fetch client (D-13)
Symfony 6.4's `NoPrivateNetworkHttpClient`, read from the 6.4 branch source:
- `dnsResolve()` resolves the host itself (`gethostbynamel`, then `dns_get_record(DNS_AAAA)`) and **pins** the result into the request's `resolve` option, so curl can't re-resolve to a rebound address;
- `on_progress` re-checks `primary_ip`;
- redirects are followed manually (inner `max_redirects` forced to 0), re-resolving and re-checking every hop, and `Authorization`/`Cookie`/`Host` are stripped across hosts.

[VERIFIED: github.com/symfony/symfony/blob/6.4/src/Symfony/Component/HttpClient/NoPrivateNetworkHttpClient.php lines 71-160, 186-241, fetched 2026-11-04]

Its default blocklist is `IpUtils::PRIVATE_SUBNETS`, verbatim from the installed http-foundation:
`'127.0.0.0/8'`, `'10.0.0.0/8'`, `'192.168.0.0/16'`, `'172.16.0.0/12'`, `'169.254.0.0/16'`, `'0.0.0.0/8'`, `'240.0.0.0/4'`, `'::1/128'`, `'fc00::/7'`, `'fe80::/10'`, `'::ffff:0:0/96'`, `'::/128'`. [VERIFIED: vendor/symfony/http-foundation/IpUtils.php:21-34]

That covers the compose network fronting `mariadb`, `solr` and `qdrant` (Qdrant has no auth). It doesn't cover CGNAT `100.64.0.0/10` (Tailscale range), `192.0.0.0/24`, `198.18.0.0/15` or NAT64 `64:ff9b::/96`. Pass an explicit subnet list = `PRIVATE_SUBNETS` + those. With an explicit list, the PHP `FILTER_FLAG_NO_PRIV_RANGE|NO_RES_RANGE` quick check is skipped, so the list must be complete.

Wrapper rules (`SafeFetcher`):
- scheme `http`/`https` only;
- **port 80/443 only**: the server's own public IP is not private, and Coolify's dashboard listens on another port;
- no userinfo in the URL;
- `max_redirects: 3`;
- `timeout: 10`, `max_duration: 20`;
- body cap 5 MB, enforced in `on_progress` (throw when `$dlNow > cap`) and by rejecting `content-length > cap`;
- content types: `text/html` for pages and `application/json` for `api.php`;
- `User-Agent: LocalNodes-Importer/1.0 (+https://‹site host›; ‹contact›)`, `Accept-Encoding: gzip`;
- no cookies;
- one request at a time per host, with ≥1 s between requests to the same host (stored in the batch `$context['results']['last_fetch'][$host]`). MediaWiki asks for serial requests, a descriptive User-Agent with contact details, `maxlag` for non-interactive jobs, and gzip. [CITED: www.mediawiki.org/wiki/API:Etiquette]

Map the exceptions to the UI-SPEC copy:
- `TransportException` "is blocked" → "This address can't be imported for safety reasons."
- timeouts → "The site didn't respond in time…"
- over the cap → "too big"
- wrong content type → "not a web page"
- 404/410 → "doesn't exist any more"
- a 403 with `cf-mitigated: challenge` → **new copy needed** (Open Question 1).

### Pattern 6: MediaWiki path and generic path (D-13, D-16)
**Detection (discretion):** fetch the page HTML once (needed anyway for the generic path). It's MediaWiki if it has `<meta name="generator" content="MediaWiki …">` or `<link rel="EditURI" href="//host/w/api.php?action=rsd">`; derive the `api.php` URL from the EditURI href. Then call `api.php?action=query&meta=siteinfo&siprop=general|rightsinfo&format=json&formatversion=2`, once per host per run, and `api.php?action=parse&page=‹title›&prop=text|revid|displaytitle&disableeditsection=1&disabletoc=1&redirects=1&format=json&formatversion=2&maxlag=5`. Derive the title from the URL with `articlepath` (from siteinfo `general`), or from a `title=` query parameter.

Live shapes (Wikipedia, honest UA, 2026-11-04) [VERIFIED: live probe of en.wikipedia.org/w/api.php]:
- `rightsinfo` → `{'url': 'https://creativecommons.org/licenses/by-sa/4.0/deed.en', 'text': 'Creative Commons Attribution-Share Alike 4.0'}`;
- `general` includes `sitename`, `generator: 'MediaWiki 1.48.0-wmf.1'`, `server: '//en.wikipedia.org'`, `articlepath: '/wiki/$1'`, `scriptpath: '/w'`;
- `parse` → keys `title, pageid, revid, redirects, text, displaytitle`, with no `warnings`;
- `text` contained 5 `<blockquote>`, 183 root-relative `href="/wiki/…"` links and 4 `<img>`, and no edit-section links;
- a missing page returns `{"error":{"code":"missingtitle",…}}`.

**License pre-fill:** map `rightsinfo.url` by prefix: `creativecommons.org/licenses/by-sa/4.0` → `cc_by_sa_4_0`, `…/by/4.0` → `cc_by_4_0`, `…/publicdomain/zero/1.0` → `cc0_1_0`, otherwise no pre-fill. Remember that `url` may end in `/deed.en`. Pre-fill only when every line is on hosts that report the same license (UI-SPEC S3). The S3 pre-fill therefore needs the siteinfo call **during form validation**, which happens before the batch. The license is decided per run in S3.

**Generic path:** `new Readability(new Configuration(['FixRelativeURLs' => TRUE, 'OriginalURL' => $url]))`, then `->parse($html)`, `getTitle()`, `getContent()` [ASSUMED: option keys from training; check the 3.3.3 README]. A `ParseException` → "This address isn't a web page we can import".

**Sanitising (both paths):** `Html::load($html)` → in the DOM:
- absolutise `href` against the source origin (MediaWiki links are root-relative);
- drop `<img>`, `<script>`, `<style>`, `<iframe>`, `<form>`, nav boxes (`.navbox`, `.mw-editsection`, `#toc`, `.printfooter`);
- drop `class`/`style`/`on*` attributes;
- keep `<blockquote>` and its credit lines;
- serialise with `Html::serialize()`, then `Xss::filter($html, $imported_html_tags)`;
- store with format `imported_html`.

E8 asserts that the **stored** body has none of the banned tags, so sanitising on render alone is not enough.

### Pattern 7: Source fields, Source box and the restricted format (D-14)
- **Field storages in `localnodes_import/config/install`:** they're new, so there's no collision:
  - `field_source_url`: `link`, cardinality 1. Field setting `link_type: 16` (`LinkItemInterface::LINK_EXTERNAL = 0x10`) and link text off [VERIFIED: core/modules/link/src/LinkItemInterface.php:15-25; ASSUMED: the `title` setting value `0` = disabled];
  - `field_source_license`: `list_string` with `not_stated|Not stated`, `cc_by_4_0|CC BY 4.0`, `cc_by_sa_4_0|CC BY-SA 4.0`, `cc0_1_0|CC0 (no rights reserved)`, `all_rights_reserved|All rights reserved` (labels from the UI-SPEC copy table);
  - `field_source_attribution`: `string`, 255. It holds the site name ("P2P Foundation Wiki") or the file credit.
  - The `link` and `options` modules are enabled on the site. [VERIFIED: `drush pm:list` on DDEV]
- **Displays:** `core.entity_view_display.node.topic.*` and the form display already exist (shipped by `social_topic`). Shipping them in our `config/install` fails module install with a pre-existing-config error. Put the wiring in `localnodes_import_install()` through `entity_display.repository`, or leave the raw fields hidden (the default for new configurable fields [ASSUMED]). Render the **Source box as an extra field** (`hook_entity_extra_field_info()` + `hook_ENTITY_TYPE_view()` + `localnodes-import-source-box.html.twig`), so no existing display config needs editing.
- **Imported and refreshed dates and the MediaWiki revid:** keep these on the import item rows (the latest item per nid), not as extra Topic fields. That keeps D-14's "three fields".
- **To the assistant:** extend `CitationMetadata` (or add a processor) to emit `citation_source_url`, `citation_license` and `citation_attribution` as processor properties. Add them to `field_settings` and `ai_search.index.social_posts.yml` (`indexing_option: attributes`) in `localnodes_platform/config/install`. Store the external `source_url`, but never use it as the citation link (D-19: citation links are root-relative and built at answer time).
- **`field_files` allowed extensions:** today `'txt pdf doc docx xls xlsx ppt pptx csv jpg jpeg png gif'`, with no `odt` or `md`; storage `uri_scheme: private`. [VERIFIED: social_topic/config/install/field.field.node.topic.field_files.yml:21; social_node/config/install/field.storage.node.field_files.yml:14] Programmatic attach skips widget validation, but a later edit-form save of an `.odt`/`.md` Topic would fail validation. Append `odt md` in `localnodes_import_install()`, which CLAUDE.md allows as install-time config.
- **`imported_html` text format (new, `config/install`):** `filter_html` with `<p> <br> <h2 id> <h3 id> <h4 id> <h5 id> <h6 id> <a href hreflang> <em> <strong> <cite> <q> <blockquote cite> <code> <pre> <ul type> <ol start type> <li> <dl> <dt> <dd> <sup> <sub> <table> <caption> <thead> <tbody> <tr> <th scope> <td>`, `filter_html_nofollow: true`, plus `filter_htmlcorrector`, and no editor. `restricted_html` can't be reused: its list is `'<a href hreflang> <em> <strong> <cite> <blockquote cite> <code> <ul type> <ol start type> <li> <dl> <dt> <dd> <h2 id> <h3 id> <h4 id> <h5 id> <h6 id>'`, with no `<p>`, `<pre>` or tables, and it depends on `filter_autop`. [VERIFIED: social_editor/config/install/filter.format.restricted_html.yml:14-22] Grant `use text format imported_html` to roles that may edit imported Topics. Otherwise their body field shows as disabled on edit. Planner decides which roles (Open Question 5).

### Pattern 8: Duplicates and "refresh from source" (D-15)
- **File:** `hash_file('sha256', $realpath)`. Look up `localnodes_import_item` where `gid = G`, `content_hash = H`, outcome is imported or not-searchable, and the nid still exists. A hit → outcome `duplicate` linking the existing Topic, and the new temp file is deleted.
- **Web:** canonicalise the URL (lowercase scheme and host, drop the fragment and default port; for MediaWiki, rebuild from `articlepath` + the parse response's final `title`, so `/Bioregionalism`, `/index.php?title=Bioregionalism` and redirects collapse). Look up Topics in Group G by `field_source_url` with an entity query, `accessCheck(FALSE)` (the steward is a group admin), filtered through the `group_content` relationships for G.
- **Refresh:** `RefreshFromSourceConfirmForm` (UI-SPEC copy) re-fetches, re-sanitises and saves a new revision of `body` only (nid, alias, comments and the three source fields stay), and writes an item row `outcome = refreshed` with the new revid. A normal save re-tracks the item, so the worker re-embeds it.

### Pattern 9: Import log entities and pagers (D-21, D-22)
- `localnodes_import_run`: `id, uuid, gid (entity_reference group), uid (owner), kind (files|web), status (in_progress|finished|stopped), visibility, license, credit, created, finished`. Counts are computed from the items.
- `localnodes_import_item`: `id, run (entity_reference), gid (integer, denormalised for group-wide S5 queries), weight (submitted order), source_name (original file name or address), outcome (queued|processing|imported|imported_not_searchable|duplicate|refreshed|failed|not_uploaded|refused), reason, nid (entity_reference node, nullable), fid, content_hash, canonical_url, revid, search_item_id ('entity:node/{nid}:{langcode}'), created, changed`. Add database indexes on `(gid, outcome)` and `(run)` through the storage schema.
- **Base fields only**, so there's no config/install YAML. The schema installs with the module, which suits a distribution. Access handler: `view` requires `$group->hasPermission('import content into group', $account)` on the row's group. No entity forms or routes beyond our controllers.
- **S5 queries:** `$db->select('localnodes_import_item', 'i')` joined to `search_api_item` with `s.index_id = 'social_posts' AND s.item_id = i.search_item_id`. "Waiting" = `s.status = 1`, "searchable" = `s.status = 0` and the outcome isn't `imported_not_searchable`. Use `->extend(PagerSelectExtender::class)->limit(50)` and a `['#type' => 'pager']` (D-22). Tracker constants: `public const STATUS_INDEXED = 0;` and `public const STATUS_NOT_INDEXED = 1;`. [VERIFIED: search_api/src/Tracker/TrackerPluginBase.php:45-50] Storing `search_item_id` avoids a string-built join on the language suffix.
- Stale-worker alert: any "waiting" item with `changed < now - 3600`.
- `hook_node_delete()`: set the item's `nid` to NULL and the outcome to `deleted`, so S5 stops counting it.
- **Past imports list:** an entity query on runs by gid, `->sort('created', 'DESC')->pager(50)`.

### Pattern 10: Batch page theme and progress accessibility (UI-SPEC S4)
- **Theme:** `system.batch_page.html` is `path: '/batch'` with `_admin_route: TRUE`, and `social_core_install()` grants `'view the administration theme'` to authenticated users, so with admin theme `gin` every steward sees Gin on the progress page. [VERIFIED: core/modules/system/system.routing.yml:483-492; social_core/social_core.install:56-65; `drush cget system.theme` → `admin: gin`, `default: socialblue`; roles with that permission on DDEV: `authenticated`, `administrator`] Add a `theme_negotiator` service (priority above the admin negotiator) that applies on `system.batch_page.html` when the stored batch's first set carries `'localnodes_import' => TRUE`, and returns the default theme. Load the batch with `\Drupal::service('batch.storage')->load($id)` [ASSUMED: service id; verify].
- **Progress ARIA:** bootstrap's `progress-bar.html.twig` says "the core Batch API uses this only for non-JavaScript batch jobs", and its wrapper is `aria-live="polite"`. [VERIFIED: themes/contrib/bootstrap/templates/system/progress-bar.html.twig:6, :19] The JS bar is `Drupal.theme.progressBar` plus `Drupal.ProgressBar.prototype.setProgress` in bootstrap's `js/misc/progress.js`. Its wrapper is also `aria-live="polite"`, so every update is announced, against UI-SPEC's "at most every 5 seconds". [VERIFIED: themes/contrib/bootstrap/js/misc/progress.js:18-55] Ship `progress-a11y.js`, loaded after bootstrap's override and attached only on our batch. It sets `aria-valuetext="7 of 21"` and a separate throttled `aria-live` region, and removes `aria-live` from the bar. Keep the Twig override for no-JS.

### Anti-Patterns to Avoid
- **Saving the Topic in one request and adding the Group relationship in another:** the item indexes without `group_id` (AI-SPEC §4b pitfall). Same operation, always.
- **Leaving `index_directly` on during the batch:** Gemini embeddings run serially inside the batch request (AI-SPEC pitfall 10).
- **Using `$context['results']` as the only report:** a closed tab or a PHP fatal loses it. The item row is the report (D-21).
- **Following redirects with Guzzle's `allow_redirects`:** each hop must be re-checked. Use the pinned client.
- **Sanitising imported HTML only on render:** E8 checks the stored body.
- **Shipping existing display config in `config/install`:** pre-existing-config failure on `drush en`.

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| SSRF-safe fetching (DNS rebinding, redirects) | Own resolve, `CURLOPT_RESOLVE` and redirect loop | `Symfony\Component\HttpClient\NoPrivateNetworkHttpClient` (6.4) with an explicit subnet list | Pin-then-recheck on every hop, plus stripping auth headers across hosts, is easy to get subtly wrong |
| Upload validation, renaming, locking, `.htaccess`/`.php` munging | Moving `$_FILES` by hand | `file.upload_handler` + `FileExtension`/`FileSizeLimit`/`FileNameLength` constraints | Core already does extension-secure checks and filename munging |
| CSRF on a JS endpoint | Custom token field | `_csrf_request_header_token: 'TRUE'` + `/session/token` | Core access check, already battle-tested by REST |
| Progress-bar runs over many requests | Own polling job runner | Batch API (`BatchBuilder`) | D-12 locks it; also gives the no-JS meta-refresh fallback |
| Readable-content extraction | Regexes over HTML | `fivefilters/readability.php` ^3.3 (generic), MediaWiki `action=parse` (wikis) | Boilerplate removal is a research problem |
| HTML sanitising | `strip_tags` with an allow-list | `Html::load` / `Html::serialize` + `Xss::filter` + `filter_html` format | `strip_tags` keeps `on*` attributes and `javascript:` URLs |
| Pagers | Manual LIMIT/OFFSET links | `PagerSelectExtender` / entity query `->pager(50)` + `#type pager` | D-22 asks for Drupal's standard pager with its ARIA |
| Cron scheduling | Own scheduler in PHP | ultimate_cron (already installed) driven by `drush cron` / `cron:run --force` | Locks, schedules and logs already exist |
| a11y checks | Own contrast and ARIA script | axe-core via `@axe-core/playwright` | WCAG 2.2 rule set with impact levels |

**Key insight:** almost everything in this phase is an existing Drupal or Symfony primitive wired correctly. The project-specific code is the outcome model (one durable row per source), the provenance and sanitising rules, and the worker.

## Common Pitfalls

### Pitfall 1: P2P Foundation wiki blocks server-side clients
**What goes wrong:** every fetch returns 403 behind a Cloudflare challenge, so the KNOW-02 demo corpus can't be imported live.
**Evidence:** `curl -A 'LocalNodesResearch/0.1 (research probe…)' https://wiki.p2pfoundation.net/api.php?action=query&meta=siteinfo…` returned `HTTP/2 403`, `cf-mitigated: challenge`, `server: cloudflare`, a CSP allowing `https://challenges.cloudflare.com`. `https://wiki.p2pfoundation.net/Bioregionalism` returned `403 cf=challenge`. WebFetch got `403 Forbidden`. [VERIFIED: live probes 2026-11-04 from Tom's network; not tested from the Coolify VPS] A browser User-Agent retry was correctly refused (it would mean getting round a bot check), and the importer must never do that (D-13 honest UA).
**How to avoid:** (a) Tom saves the five `action=parse` JSON responses in his browser and commits them as fixtures (AI-SPEC already plans saved fixtures with a README of addresses, revids and credits). (b) Add a documented developer path that imports from saved parse responses (a drush command or a test-only service). (c) Demonstrate SC2's live fetch against a MediaWiki that doesn't challenge. (d) Tom asks the P2P Foundation to allowlist the importer's User-Agent (outreach is Tom's job per REQUIREMENTS "Out of Scope").
**Warning signs:** 403 with a `cf-mitigated` header; HTML body containing `challenges.cloudflare.com`.

### Pitfall 2: Over-size no-JS POST shows an empty form with no error
**What goes wrong:** when the multipart body exceeds `post_max_size`, PHP drops `$_POST` and `$_FILES`. Drupal throws `BrokenPostRequestException` only for AJAX form requests (`if ($ajax_form_request && !$request->get('form_id'))`), so a plain POST just re-renders the empty form. Files beyond `max_file_uploads` are dropped silently. [VERIFIED: core/lib/Drupal/Core/Form/FormBuilder.php:328-333]
**How to avoid:** in `UploadFilesForm::buildForm()`, detect `POST` with an empty request bag and `CONTENT_LENGTH > Environment::getUploadMaxSize()` and show "Fix these to continue" with the size copy. The no-JS note states both limits up front (UI-SPEC S2).

### Pitfall 3: A PHP fatal inside an operation kills the batch with no report row
**What goes wrong:** smalot on a large or hostile PDF can exhaust the 512M `memory_limit`. A memory fatal isn't catchable by `\Throwable`, so Batch shows a generic AJAX error and stops.
**How to avoid:** save `outcome = processing` before extraction (Pattern 2). The finish callback, and the report controller on load, turn any `processing` row of a dead run into `failed / unreadable`. Cap files at 20 MB and use `setRetainImageContent(FALSE)` / `setDecodeMemoryLimit()`. Process one file per operation.
**Warning signs:** runs stuck "In progress" in Past imports.

### Pitfall 4: Batch page in Gin, and progress announced on every tick
See Pattern 10. axe on S4 would audit Gin chrome, and VoiceOver reads every percentage update.

### Pitfall 5: Local uploads to `private://` fail
**What goes wrong:** `settings.php` sets `$settings['file_private_path'] = '/var/www/private';`, `settings.ddev.php` doesn't override it, the directory doesn't exist in the DDEV web container, and `realpath('private://')` returns `false`. [VERIFIED: html/sites/default/settings.php:35; `drush ev` on DDEV 2026-11-04; `ls -ld /var/www/private` → "No such file or directory"] `field_files` is private-scheme, so attach, upload and F-4 extraction all fail locally.
**How to avoid:** Wave 0 environment task. Either create the directory in the web container through `.ddev/web-build` or a post-start hook (`mkdir -p /var/www/private && chown`), or override `file_private_path` for DDEV to the gitignored `/var/www/html/private`. The production image creates `/var/www/private` (`docker/Dockerfile:120-125`) and mounts a volume there.

### Pitfall 6: Starting the worker drains months of backlog
**What goes wrong:** the first recurring cron on an existing instance runs every overdue job, including `activity_send_email_cron` (every minute) through the Resend SMTP transport. Demo users' notification backlog could turn into real mail.
**How to avoid:** the DDEV queues are empty today (`drush queue:list` → 0 items), but run `drush queue:list` on Cascadia and the staging instance before the worker reaches them. Note this risk under OPS-03 (Tom's OK).

### Pitfall 7: 21 imports become 21 stream items and notifications
**What goes wrong:** creating a group Topic fires Open Social's `activity_logger` → `create_topic_group` messages → `activity_creator_*` and `activity_send_email_worker` queues, all processed by cron. No skip flag was found in `activity_creator`/`activity_logger`. [VERIFIED: queue names from `drush queue:list`; `create_topic_group` message fields in social_activity/config/install] [ASSUMED: that member emails actually go out for group Topic creation under default notification settings]
**How to avoid:** Wave 0 check on DDEV (import 3 files with the worker on, then inspect `message` entities and the mail log in mailpit). If it floods, decide with Tom (Open Question 4) between one summary activity per run and suppression.

### Pitfall 8: `stopBatchTracking()` without a matching start throws
`stopBatchTracking()` throws `SearchApiException` if the index isn't in batch-tracking mode. [VERIFIED: Index.php:1269-1273] Start and stop on the same set of loaded indexes in `try/finally`, and skip indexes that failed to load.

### Pitfall 9: Uploaded temporaries are purged
Uploaded files stay `status = 0` until a Topic references them. With the worker running, `file_cron` deletes temporaries older than the system setting (6 hours by default [ASSUMED]). Start the batch automatically when uploads finish (UI-SPEC already does), and make attached files permanent through file usage on Topic save. Report expired fids as "Not uploaded".

### Pitfall 10: Relative links and images from MediaWiki
`action=parse` HTML uses root-relative `/wiki/...` links and `<img>` tags (verified on Wikipedia). Stored as-is, the links point at our own site and 404. Absolutise or strip them (Pattern 6).

### Pitfall 11: Worker lock left behind by a stopped container
`ultimate_cron.settings` has `launcher.lock_timeout: 3600`. A container killed mid-index leaves the `search_api_cron` lock for up to an hour, and `--force` still respects locks. The loop starts with `drush cron:unlock --all` (the option exists: `--all[=ALL] Enabled all jobs`). [VERIFIED: `drush cget ultimate_cron.settings`; `drush help cron:unlock`]

### Pitfall 12: Composer lock surgery
Adding two composer packages touches `composer.lock`. Phase 18 showed that a full update fails and that even a scoped update dropped 5 prod packages, which had to be grafted back. [VERIFIED: .planning/workstreams/v4/STATE.md:112, :116] Budget a task for it and diff the lock (only additions).

### Pitfall 13: Playwright specs picked up by vitest
`vitest.config.ts` includes `tests/**/*.test.ts`. [VERIFIED: vitest.config.ts] Name the a11y specs `*.spec.ts` under `tests/a11y/` and run them with their own `playwright.config.ts`.

## Code Examples

### Group permission and tab
```yaml
# localnodes_import.group.permissions.yml  (discovered by GroupPermissionHandler, GroupPermissionHandler.php:19)
import content into group:
  title: 'Import files and web pages into the group'
  description: 'Bulk-create pages in this group from uploaded files or public web pages.'

# localnodes_import.links.task.yml  (same shape as social_group.links.task.yml:25-35)
localnodes_import.group_import:
  route_name: localnodes_import.landing
  base_route: entity.group.canonical
  title: Import
  weight: 70
```
```php
// localnodes_import.install — install-time config (allowed by CLAUDE.md)
function localnodes_import_install(): void {
  // Site managers already pass: flexible_group-sm-insider / -ba5854c29 are admin: true.
  if ($role = \Drupal\group\Entity\GroupRole::load('flexible_group-group_manager')) {
    $role->grantPermission('import content into group')->save();   // GroupRole::grantPermission(), GroupRole.php:240
  }
  // field_files: allow the extensions the importer accepts (odt, md were missing).
  $field = \Drupal\field\Entity\FieldConfig::loadByName('node', 'topic', 'field_files');
  $ext = array_unique(array_merge(explode(' ', $field->getSetting('file_extensions')), ['odt', 'md']));
  $field->setSetting('file_extensions', implode(' ', $ext))->save();
}
```
`flexible_group-group_manager` is `scope: individual`, `admin: false`, and already holds `'create group_node:topic entity'`. [VERIFIED: social_group_flexible_group/config/install/group.role.flexible_group-group_manager.yml:6-21] The site-manager roles `flexible_group-sm-insider` and `flexible_group-ba5854c29` are `admin: true`, so they get every group permission automatically. [VERIFIED: same directory, group.role.flexible_group-sm-insider.yml and group.role.flexible_group-ba5854c29.yml `admin: true`, `global_role: sitemanager`]

### Safe fetcher
```php
// Source: NoPrivateNetworkHttpClient 6.4 (github.com/symfony/symfony/blob/6.4/...); subnet base IpUtils.php:21-34
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\NoPrivateNetworkHttpClient;
use Symfony\Component\HttpFoundation\IpUtils;

final class SafeFetcher {
  private const EXTRA_BLOCKED = ['100.64.0.0/10', '192.0.0.0/24', '198.18.0.0/15', '64:ff9b::/96'];
  private const MAX_BYTES = 5 * 1024 * 1024;

  public function get(string $url, string $accept): FetchResult {
    $parts = parse_url($url);
    if (!in_array($parts['scheme'] ?? '', ['http', 'https'], TRUE) || isset($parts['user']) || isset($parts['pass'])
        || !in_array($parts['port'] ?? NULL, [NULL, 80, 443], TRUE)) {
      return FetchResult::blocked();
    }
    $client = new NoPrivateNetworkHttpClient(
      HttpClient::create(['max_redirects' => 3, 'timeout' => 10, 'max_duration' => 20]),
      array_merge(IpUtils::PRIVATE_SUBNETS, self::EXTRA_BLOCKED),
    );
    $response = $client->request('GET', $url, [
      'headers' => ['User-Agent' => $this->userAgent(), 'Accept' => $accept, 'Accept-Encoding' => 'gzip'],
      'on_progress' => static function (int $dlNow): void {
        if ($dlNow > self::MAX_BYTES) { throw new TooBigException(); }
      },
    ]);
    // getStatusCode()/getContent(false) inside try: TransportException "is blocked" => blocked; timeout => no_response; …
    // Redirect hops also go through the port check (wrap: re-check the final $response->getInfo('url')).
  }
}
```

### Axe check (Playwright)
```ts
// tests/a11y/import.spec.ts. Source: @axe-core/playwright README (withTags), Playwright browsers.md (channel)
import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';

const TAGS = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'];   // UI-SPEC Part 5
for (const state of ['empty', 'filled', 'error', 'in-progress', 'finished']) {
  test(`S2 upload files: ${state}`, async ({ page }, info) => {
    await page.goto(`/group/${process.env.LN_GROUP}/import/files`);
    // …drive the page into `state`…
    const results = await new AxeBuilder({ page }).withTags(TAGS).analyze();
    await info.attach(`axe-S2-${state}`, { body: JSON.stringify(results.violations, null, 2), contentType: 'application/json' });
    const blocking = results.violations.filter(v => v.impact === 'serious' || v.impact === 'critical');
    expect(blocking).toEqual([]);
  });
}
// playwright.config.ts: use: { baseURL: process.env.LN_BASE_URL, channel: 'chrome', storageState: 'tests/a11y/.auth/steward.json' }
// global-setup.ts: one-time login link via `drush uli --name=<fixture steward> --uri=$LN_BASE_URL`, then save storageState.
```

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| `file_save_upload()` for every upload | `FileUploadHandler::handleFileUpload(..., $throw = FALSE)` + `FileUploadResult::getViolations()` | Drupal 10.3 (the `$throw = TRUE` form is deprecated) | Use the result object in the JSON route; `file_save_upload()` is still fine for the no-JS form element |
| `file_validate_*` callback validators | Validation constraints (`FileExtension`, `FileSizeLimit`, `FileNameLength`) | Drupal 10.2 | Validators are passed as constraint IDs |
| `andreskrey/readability.php` | `fivefilters/readability.php` | the andreskrey package is marked abandoned | v4 needs PHP 8.4; stay on 3.x until the images move to 8.4 |
| Symfony `NoPrivateNetworkHttpClient` checking only after connect | Resolves and pins before connecting, re-checks per redirect | 6.4.x security releases (2024) [ASSUMED: exact version] | Make sure the resolved version is the current 6.4.x, not an old pin |

**Deprecated/outdated:**
- The entrypoint's "Run cron 3x for vector embedding" block (`docker/entrypoint.sh:141-147`) is mostly ineffective under ultimate_cron's 15-minute schedule. The worker supersedes it. Keep or remove it in the same change and record why.

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | `su -s /bin/bash www-data -c` keeps the container env (DB, Gemini, Qdrant vars) in the php:8.3-apache image | Pattern 3 | Worker drush can't bootstrap; nothing indexes. Wave 0 probe |
| A2 | Coolify keeps git-sourced compose from creation (risk for a sidecar); not established either way | Alternatives, OQ2 | Only matters if the sidecar is chosen |
| A3 | `symfony/http-client` and `fivefilters/readability.php` are the right packages (legitimacy seam doesn't cover composer) | Standard Stack | Supply-chain risk; checkpoint before install |
| A4 | Readability 3.3.3 option keys `FixRelativeURLs`/`OriginalURL` | Pattern 6 | Minor API mismatch; read the README at install |
| A5 | `batch.storage` service id and that the batch set can carry a custom marker key | Pattern 10 | Theme negotiator needs a different signal (for example a query param on the batch URL) |
| A6 | New configurable fields are hidden on existing displays until placed | Pattern 7 | Raw fields show on Topic pages; place them hidden in `hook_install()` |
| A7 | Link field `title` setting `0` = link text disabled | Pattern 7 | Cosmetic; set it in the YAML and check the field UI |
| A8 | PhpWord MsDoc extracts usable text from typical legacy .doc files | Pattern 4 | .doc may come out empty. That becomes "not searchable", but KNOW-01 names Word files: test on real files in Wave 0 |
| A9 | Group Topic creation sends member emails under default notification settings | Pitfall 7 | Import floods inboxes. Wave 0 check |
| A10 | `file_cron` purges temporaries after 6 hours by default | Pitfall 9 | Uploaded-but-not-imported files vanish sooner or later than expected |
| A11 | The Cloudflare challenge also applies from the Coolify VPS IP | Pitfall 1 | If the VPS is let through, the live P2P demo works and only the fixtures workflow changes |
| A12 | The `NoPrivateNetworkHttpClient` hardening landed in a specific 6.4.x | State of the Art | None if the current 6.4.49 is installed (its source was read) |

## Open Questions (RESOLVED)

1. **How do we demonstrate SC2 (P2P wiki URLs → Topics) when the wiki challenges server clients?**
   - What we know: 403 `cf-mitigated: challenge` from Tom's network for `api.php` and the article page; WebFetch 403 too.
   - What's unclear: whether the VPS IP or an allowlisted UA gets through; whether the P2P Foundation will allowlist.
   - Recommendation: Tom captures the parse JSON in a browser (fixtures). Add an import-from-saved-response developer path. Prove the live importer on another MediaWiki. Tom contacts the P2P Foundation. Add UI-SPEC copy for "This site asked us to prove we're a person, so its pages can't be imported automatically." (a UI-SPEC delta row, D-04 wording).
   - **RESOLVED (D-23):** Tom saves the five pages' `action=parse` JSON in a browser (22-02); they import through the real code path (22-18, 22-26); the live run goes against Wikipedia (22-26); the live P2P run moves to Phase 24; the new copy row "This site blocks automatic imports…" is added in 22-18.
2. **Should the worker eventually move to a compose sidecar?**
   - What we know: a sidecar can avoid the install race with `depends_on: opensocial: {condition: service_healthy}`, because the healthcheck curls `/user/login` and Apache starts only after install (`exec apache2-foreground` is the entrypoint's last line). [VERIFIED: docker-compose.yaml healthcheck; docker/entrypoint.sh:240-242]
   - What's unclear: whether Coolify re-reads compose from git on redeploy for existing Applications. If not, the sidecar silently never appears.
   - Recommendation: ship the forked loop now; revisit after Phase 20 confirms Coolify behaviour.
   - **RESOLVED:** the forked worker loop ships in 22-06; the compose sidecar is revisited after Phase 20.
3. **"N of M searchable": the AI index only, or Solr too?** Recommendation: the AI index `social_posts` (the assistant's source). Solr already indexes directly.
   - **RESOLVED:** 22-25 counts the AI index `social_posts`.
4. **Activity stream and notifications for bulk imports:** one summary item per run, one per Topic, or none? Needs Tom (Pitfall 7).
   - **RESOLVED (D-24):** one summary activity item per run; per-Topic activity and notifications are suppressed (22-23).
5. **Who may edit imported Topics' bodies** (gets `use text format imported_html`)? Recommendation: `sitemanager`, `contentmanager` and the `authenticated` role (the format is no more permissive than `basic_html`, which authenticated users already have).
   - **RESOLVED:** 22-18 grants `use text format imported_html` to sitemanager, contentmanager and authenticated.
6. **Encrypted or truncated PDFs: `failed` or `imported_not_searchable`?** AI-SPEC leaves this to the planner; fix it in the manifest before writing tests.
   - **RESOLVED:** 22-04's manifest marks the encrypted and truncated PDFs as `failed` (unreadable).

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| DDEV web container (PHP) | Kernel/Functional tests, drush | ✓ (container up, **unhealthy**) | PHP 8.3 (DDEV image `ddev/ddev-webserver:v1.24.6-fresh3-built`) | Kernel/Unit via the gitignored `repos/run-phpunit.sh` (docker run on `ddev-fresh3_default`, as Phase 19 did) |
| DDEV HTTP serving (nginx/php-fpm) | Functional tests, Playwright axe, live check, manual walkthrough | ✗: `curl localhost/user/login` → 000 inside and outside; health "mailpit:FAILED phpstatus:FAILED"; router exited | — | **Blocking for browser work.** Tom installs mkcert (`brew install mkcert nss && mkcert -install`), then `ddev restart`. Alternative: the direct port `127.0.0.1:32769` once nginx runs |
| mkcert (host) | `ddev start` | ✗ (`mkcert not found`) | — | As above |
| DDEV DB, Solr, Qdrant | Kernel tests, indexing | ✓ healthy | MariaDB 10.11, Qdrant 1.13.2 | — |
| Drupal site installed on DDEV | Probes, live check | ✓ bootstrap Successful, **no content** (0 nodes, 0 groups) | Drupal 10.6.3 | Fixtures seeded by tests and scripts |
| `private://` on DDEV | Uploads, F-4 extraction | ✗ (`realpath` false) | — | Wave 0 env fix (Pitfall 5) |
| Poppler (`pdftotext`) | Optional PDF extractor | ✗ in DDEV and prod image | — | smalot (pure PHP); pin it in tests |
| Node / npx | Playwright | ✓ in DDEV web (v22.15.0); ✓ on host (npx works) | 22.15 | — |
| Playwright browsers | axe tests | ✗ (no `ms-playwright` cache) | — | `channel: 'chrome'`: Google Chrome.app is installed |
| Host PHP | Fast Unit runs on host | ✗ (`dyld: Library not loaded … libaspell.15.dylib`) | — | Run Unit tests in DDEV / `repos/run-phpunit.sh` |
| Gemini API key | D-20 live check | not checked | — | Live check only; Kernel tests use the scripted LLM double (AI-SPEC §5) |
| P2P Foundation wiki | KNOW-02 live import | ✗ (Cloudflare challenge) | — | Saved fixtures + another MediaWiki (Open Question 1) |
| Coolify / VPS | Worker rollout | not touched (production rule) | Coolify 4.1.0 (MEMORY) | Ships in the image; Tom's OK for any deploy |
| Load average (8 GB Mac) | Running DDEV + Chrome | 4.44 / 3.86 / 3.83 at research time | OrbStack cpu 5, memory 4096 MiB | Run headless Chrome with one worker (`workers: 1`) |

**Missing dependencies with no fallback:** none that block planning. Browser-based verification (Functional tests, axe, walkthrough, live check) is blocked until DDEV serves HTTP, which needs mkcert (Tom).
**Missing dependencies with fallback:** private files path (Wave 0 env task), Playwright browsers (system Chrome), Poppler (smalot), host PHP (DDEV runner), P2P wiki (fixtures).

## Validation Architecture

### Test Framework
| Property | Value |
|----------|-------|
| Framework | PHPUnit 9.6.34 (Drupal core test bases: UnitTestCase, KernelTestBase, BrowserTestBase); Playwright Test + `@axe-core/playwright` for browser a11y |
| Config file | `html/core/phpunit.xml` (gitignored, DDEV values: `SIMPLETEST_DB=mysql://db:db@db:3306/db`, `SIMPLETEST_BASE_URL=http://web`); new `tests/a11y/playwright.config.ts` (Wave 0) |
| Quick run command | `repos/run-phpunit.sh --group phase22_unit /var/www/html/html/modules/custom` (or `ddev exec vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml --group phase22_unit html/modules/custom` once DDEV is healthy). Kernel runs need the absolute `-c` path (Phase 19 finding) |
| Full suite command | `repos/run-phpunit.sh --group phase22 /var/www/html/html/modules/custom` + `npx playwright test -c tests/a11y/playwright.config.ts` |

`repos/` is gitignored (`.gitignore:8`), so the runner exists only on this machine. If CI is wanted, make a committed equivalent (for example `scripts/run-phpunit.sh`) a Wave 0 task.

### Kernel feasibility for the Open Social access stack
- Open Social's own `social_node` Kernel tests stand up `entity_access_by_field` + `social_node` visibility on `EntityKernelTestBase`. [VERIFIED: social_node/tests/src/Kernel/NodeQueryAccessTestBase.php:27-35] Group-visibility access needs `group`, `gnode`, `social_group` and `social_group_flexible_group` and their dependency tree (~85 modules). Open Social's `SocialGroupMembershipsCount` Kernel test lists that whole tree and `installConfig(['social_group', 'social_group_flexible_group', …])`. That test also references a trait from a module that isn't shipped (`Drupal\Tests\iata_graphql_user\Kernel\OAuthTestTrait`), so it's evidence of the shape, not proof that it runs. [VERIFIED: social_group_flexible_group/tests/src/Kernel/SocialGroupMembershipsCount.php:6-9, :30-118, :124-170]
- **Recommendation:** a time-boxed Wave 0 spike (one Kernel test that creates a flexible group, a member, a non-member and a `group`-visibility Topic, and asserts `access('view')`), starting from that module list. Fall back in this order: (1) Drupal Test Traits `ExistingSiteBase` against the installed DDEV site (`weitzman/drupal-test-traits` 2.7.2, php ≥8.1, maintained; fast and exact shipped config, but needs an installed site and isn't bare-CI) [CITED: packagist.org/packages/weitzman/drupal-test-traits]; (2) `BrowserTestBase` with `$profile = 'social'` (a full Open Social install per test class, minutes each, so put several assertions in one method).
- **Bare-runner `composer install`:** feasible in principle. `composer.json` has only the drupal.org and asset-packagist repositories (no path repos) and the Dockerfile builder stage already runs `composer install --no-dev` in GitHub Actions (`docker/Dockerfile:29-33`, `.github/workflows/build-image.yml`). With dev dependencies, it also needs `drupal/core-dev`, which Phase 18 added. Not run in this session.

### Phase Requirements → Test Map
| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| KNOW-01 | Upload route: one file per request; rejects missing CSRF header (403), non-steward (403), bad extension, over-size; returns fid; binds fid to tempstore | Functional (needs HTTP) or Kernel controller call | `… --filter UploadRouteTest` | ❌ Wave 0 |
| KNOW-01 | Form submit rejects fids not in tempstore, not owned or not temporary | Kernel | `… --filter UploadFidBindingTest` | ❌ |
| KNOW-01 / SC1 | Import manifest (25 files): one row per file with the expected outcome; titles from metadata (D-16); dupes; refused xlsx; no fatal | Kernel (calls batch ops directly) | `… --filter ImportManifestTest` (AI-SPEC E7) | ❌ |
| KNOW-01 | Topic + `group_node:topic` relationship exist after the op; `search_api_item` row exists with `status = 1` for social_posts; no post-request indexing registered | Kernel | `… --filter DeferredIndexingTest` | ❌ |
| KNOW-01 | Rendered item of a `group`-visibility Topic contains body text, through the real `rendered_item` processor | Kernel | `… --filter RenderedItemMembersOnlyTest` (positive control for E1) | ❌ (probe done; test pending) |
| KNOW-01 | F-4: `FileContentExtractor` returns the text of an attached DOCX/PDF (red first) | Kernel | `… --filter FileContentExtractorTest` → `22-F4-RED.txt` | ❌ |
| KNOW-01 / SC1 | Worker: after `drush cron:run search_api_cron --force`, imported items reach `status = 0`; S5 counts match | Live (DDEV) script | `ddev drush php-script …/verify_import_searchable.php` | ❌ |
| KNOW-01 | Entrypoint worker loop survives a failing drush command and runs as www-data | Smoke (container) | `docker run … image` + `ps`/log assertion (or a bats-style shell test) | ❌ |
| KNOW-02 | MediaWiki parse fixture → Topic body sanitised (no script/iframe/style/on*), blockquotes kept, links absolutised, revid stored, license pre-filled from rightsinfo | Kernel (saved JSON, MockHandler-equivalent stub transport) | `… --filter MediaWikiImportTest` | ❌ |
| KNOW-02 | SSRF: loopback, RFC1918, link-local, CGNAT, IPv6 ULA, mapped v4, redirect to private, DNS answer private, port 8000, userinfo, oversize body, wrong content type → blocked/failed with the right reason code | Unit (Symfony `MockHttpClient` + a resolver seam) | `… --filter SafeFetcherTest` (AI-SPEC `WebPageFetcherSsrfTest`) | ❌ |
| KNOW-02 | Provenance on Topic and through refresh: source URL, license, attribution, change note; CitationMetadata exposes them | Kernel | `… --filter ProvenanceTest`, `RefreshFromSourceTest` (E6) | ❌ |
| KNOW-02 | Dedupe by hash and by canonical URL in the same Group; a different Group is not a dupe | Kernel | `… --filter DuplicateTest` | ❌ |
| KNOW-02 / SC2 | Live: paste MediaWiki URLs → Topics with Source box | Manual + live script on DDEV (non-challenging wiki) + P2P fixtures | recorded in `22-LIVE-CHECK.md` | ❌ |
| KNOW-03 / SC3 | Leak matrix, fail-closed, forged scope | Kernel/Functional per AI-SPEC §5 | `--group phase22` (LeakMatrix*, FailClosedTest) | ❌ |
| KNOW-04 / SC4 | Citation invariants, links 200 per persona | Unit + Functional per AI-SPEC §5 | `--filter CitationRewriterTest`, `CitedLinksResolveTest` | ❌ |
| DES-01 / SC5 | Contract exists and covers all flows | Doc check | done (22-UI-SPEC.md approved) | ✅ |
| SC6 | S1–S8 states: zero serious/critical axe issues (wcag2a/aa, 21a/aa, 22aa); results saved | Browser (Playwright + axe) | `npx playwright test -c tests/a11y/playwright.config.ts` | ❌ Wave 0 |
| SC6 | Batch page renders in socialblue for our batch; progress has `aria-valuetext`; announcements throttled | Browser | same suite (`batch.spec.ts`) | ❌ |
| SC6 | Keyboard-only and VoiceOver pass; unaided walkthrough (Tom) | Manual-only (human judgement by definition) | log files in the phase folder | ❌ |
| D-22 | Pagers: 51 items → 2 pages, `aria-current`, labelled nav | Kernel (render array) + browser | `… --filter ImportLogPagerTest` | ❌ |

### Sampling Rate
- **Per task commit:** the `phase22_unit` group (seconds, no DB).
- **Per wave merge:** the full `phase22` PHPUnit group (Kernel + Functional once HTTP is up) + the Playwright a11y suite for any wave that touched screens.
- **Phase gate:** full suite green, the D-20 live check recorded, axe JSON and manual a11y logs saved, before `/gsd-verify-work`.

### Wave 0 Gaps
- [ ] DDEV serving HTTP (mkcert, Tom) and `private://` writable locally (Pitfall 5).
- [ ] Kernel spike for the flexible-group access stack (time-boxed), deciding Kernel vs DTT vs BrowserTestBase for the leak matrix.
- [ ] `localnodes_import/tests/fixtures/import/` (25-file manifest; 3 hand-made .doc; 1 scanned PDF) and `tests/fixtures/mediawiki/*.json` (Tom's browser captures for the P2P pages + README with revid and credit).
- [ ] `tests/a11y/{playwright.config.ts,global-setup.ts}` + fixture seeding script (group, steward, member); `npm i -D` after the checkpoint.
- [ ] A committed PHPUnit runner if CI is wanted (`repos/run-phpunit.sh` is gitignored).
- [ ] Probe A1 (worker env under `su`) and A9 (activity/email flood) on DDEV.

## Security Domain

### Applicable ASVS Categories
| ASVS Category | Applies | Standard Control |
|---------------|---------|-----------------|
| V2 Authentication | no (reuses Drupal sessions) | — |
| V3 Session Management | yes (JS upload endpoint) | `_csrf_request_header_token` + session; `/session/token` |
| V4 Access Control | yes | `_group_permission: 'import content into group'` on every route; import-log access handler; server-side re-check of visibility options; fid ownership + tempstore binding |
| V5 Input Validation | yes | File constraints (extension, size, name length); URL scheme/port/userinfo checks; line-level validation (S3); HTML sanitising (`Xss::filter` + `imported_html`) |
| V6 Cryptography | minimal | `hash_file('sha256')` for dedupe only (not security) |
| V12 Files and Resources | yes | Private scheme, core upload handler (extension-secure, munging), size caps, no execution path |
| V10/SSRF (ASVS 5.2.6 / OWASP SSRF) | yes | `NoPrivateNetworkHttpClient` with pinned resolve + extended subnet list, ports 80/443, redirect re-check, size and time caps |

### Known Threat Patterns for this stack
| Pattern | STRIDE | Standard Mitigation |
|---------|--------|---------------------|
| SSRF to compose services (Qdrant has no auth, Solr admin) or cloud metadata via a pasted URL or DNS rebinding | Information disclosure / Tampering | Pinned resolution + blocklist + port allow-list + per-hop checks (Pattern 5) |
| SSRF to the host's own public IP on other ports (Coolify dashboard) | Elevation | Ports 80/443 only |
| Stored XSS through imported HTML (prompt-injected page) | Tampering | Sanitise on import + `imported_html` on render; AI overview `Xss::filter` (AI-SPEC pitfall 20) |
| CSRF on the upload endpoint | Spoofing | Header token check |
| IDOR on fids (attach another user's upload) | Elevation | Ownership + temporary + tempstore binding |
| Malicious documents (zip bombs in DOCX, huge PDFs) exhausting memory | Denial of service | 20 MB cap, one file per operation, smalot memory config, durable "processing" row |
| Bulk import flooding notifications or the LLM context | Denial of service | Pitfall 7 decision; excerpt caps (AI-SPEC) |
| Members-only text in logs during import | Information disclosure | Log reason codes and ids, never extracted text (AI-SPEC E10) |

## Sources

### Primary (HIGH confidence: installed source read this session, or live probes)
- Installed code (read 2026-11-04): `search_api` Index.php:1253-1319 and TrackerPluginBase.php:45-50; `group` Group.php:144-149, GroupInterface.php:51, GroupPermissionHandler.php:15-48; core FileUploadHandler.php:150-189, CsrfRequestHeaderAccessCheck.php:18-105, FormBuilder.php:328-333, system.routing.yml:483-492, :532-536, LinkItemInterface.php:12-25; Open Social social_core.install:56-65, social_topic.install:104-131, social_group.module:2080-2099, field configs listed above, group.role.flexible_group-group_manager.yml; bootstrap progress-bar.html.twig and js/misc/progress.js; ultimate_cron Simple.php:17-38; ai_file_to_text PdfToHtml.php:94-103; phpword MsDoc.php; smalot Config.php; http-foundation IpUtils.php:21-34; docker/Dockerfile, docker/entrypoint.sh, docker-compose.yaml; localnodes_platform config/install indexes.
- DDEV probes: rolled-back render probe (`anon_access_view=false`, `body_in_render=YES`); `drush cron:list`, `cget ultimate_cron.settings`, `cget system.theme`, `queue:list`, `pm:list`; PHP ini values; `realpath('private://')`.
- Live MediaWiki API probe on en.wikipedia.org (siteinfo rightsinfo, action=parse, missingtitle).
- Symfony 6.4 `NoPrivateNetworkHttpClient.php` source (raw.githubusercontent.com, 6.4 branch).

### Secondary (MEDIUM confidence)
- Context7 `/symfony/symfony-docs/__branch__6.4` (NoPrivateNetworkHttpClient usage, max_redirects, on_progress cancel).
- Context7 `/dequelabs/axe-core-npm` (AxeBuilder.withTags) and `/microsoft/playwright` (channel 'chrome').
- MediaWiki API:Etiquette (www.mediawiki.org/wiki/API:Etiquette).
- Packagist metadata: fivefilters/readability.php, symfony/http-client, weitzman/drupal-test-traits; npm registry for Playwright and axe.

### Tertiary (LOW confidence)
- Coolify docs search results on scheduled tasks (no API found): https://coolify.io/docs/applications/operations/scheduled-tasks, https://coolify.io/docs/core/automation/scheduled-tasks/overview
- DDEV `web_extra_daemons` (search results pointing at DDEV docs customization-extendibility.md): https://github.com/ddev/ddev/blob/master/docs/content/users/configuration/config.md

## Metadata

**Confidence breakdown:**
- Standard stack: MEDIUM overall. HIGH for installed pieces (lock + source read); MEDIUM for the two new composer packages (requirements read; choice tagged ASSUMED; checkpoint).
- Architecture: HIGH for Batch/tracking/relationship/permissions/theme facts (source read + DDEV probes); MEDIUM for the worker (design sound, env-under-su to probe).
- Pitfalls: HIGH for 1, 2, 4, 5, 8, 10, 11, 12, 13 (observed or read); MEDIUM for 3, 6, 7, 9 (mechanism read, magnitude unprobed).

**Research date:** 2026-11-04
**Valid until:** 2026-12-04 (stable stack). Recheck the P2P wiki reachability and the npm/composer versions at plan time.
