---
phase: 22-document-importer-cited-group-answers
plan: 18
subsystem: api
tags: [mediawiki, readability, html-sanitizer, text-format, creative-commons, licence-detection, dedupe, phpunit]

requires:
  - phase: 22-02
    provides: "P2P Foundation Wiki fixtures (five action=parse JSON files, siteinfo, the article page HTML)"
  - phase: 22-13
    provides: "TopicFactory (fromFile, the group-and-hash lock, record-before-release) and DuplicateFinder"
  - phase: 22-14
    provides: "ImportRun topic_type / license / credit fields, the Reference term helper, field_source_license_text"
  - phase: 22-15
    provides: "SafeFetcher (reason codes, isAllowedUrl, the resolve test seam) and FetchResult"
  - phase: 22-17
    provides: "RunReportController reason copy and the batch path (ImportBatch::importItem)"
provides:
  - "Service localnodes_import.html_sanitizer: HtmlSanitizer::sanitize(html, base_url), plus loadDocument(), hasRelToken(), absolute()"
  - "Config filter.format.imported_html (filter_html with the RESEARCH tag list, nofollow, htmlcorrector, no editor) and the 'use text format imported_html' grant for sitemanager, contentmanager, authenticated"
  - "Service localnodes_import.safe_fetcher (SafeFetcherFactory::create, honest UA 'LocalNodes-Importer/1.0 (+https://host; site mail)')"
  - "Service localnodes_import.mediawiki_client: detect(), siteInfo(), titleFromUrl(), parse(), canonicalUrl()"
  - "Service localnodes_import.web_page_extractor: fetchPage(), extract(), licenseIn(), licenseFor() (22-24's S3 form)"
  - "Value objects WebPage and DetectedLicense (fromUrl, fromLabel; label format 'CC BY 4.0' / 'CC BY-SA 3.0' / 'CC0 1.0' is 22-20's contract)"
  - "TopicFactory::fromWebPage(); fromFile() now writes the run's licence text and credit; topicTypeId() reads the run's topic_type (Reference default)"
  - "DuplicateFinder::findByCanonicalUrl(gid, url)"
  - "ImportBatch routes kind 'web' items to fromWebPage()"
  - "Report row and UI-SPEC copy row 'Failed: site blocks automatic imports' (bot_challenge)"
affects: [22-20, 22-24, 22-26, "Source box", "S3 web import form", "live Wikipedia run"]

actuals:
  tokens: 29400
  tasks: 3
  commits: 23

plan_head_before: 63aae8ec38ddf07fc9476d50e1770c543f318f76
plan_head_after: 17768d10a65094394e579a8527dd2378211d95f1

tech-stack:
  added: []
  patterns:
    - "Sanitise on save, render through a matching restricted format: DOM pass (remove code/media/chrome elements with their content, keep only the format's attributes, absolutise href/cite) then Xss::filter with the format's own tag list"
    - "Licence recognised from an address only, through a fixed map; page wording never becomes a label"
    - "Fixture web for Kernel tests: the real SafeFetcher over MockHttpClient with stub DNS that throws on unknown hosts and a fake clock"

key-files:
  created:
    - html/modules/custom/localnodes_import/src/Service/HtmlSanitizer.php
    - html/modules/custom/localnodes_import/config/install/filter.format.imported_html.yml
    - html/modules/custom/localnodes_import/src/Fetch/DetectedLicense.php
    - html/modules/custom/localnodes_import/src/Fetch/WebPage.php
    - html/modules/custom/localnodes_import/src/Fetch/MediaWikiClient.php
    - html/modules/custom/localnodes_import/src/Fetch/WebPageExtractor.php
    - html/modules/custom/localnodes_import/src/Fetch/SafeFetcherFactory.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/RestrictedFormatTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/MediaWikiImportTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/WebImportTest.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/Support/FixtureWeb.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/Support/AllProfilesModuleExtensionList.php
  modified:
    - html/modules/custom/localnodes_import/src/Service/TopicFactory.php
    - html/modules/custom/localnodes_import/src/Service/DuplicateFinder.php
    - html/modules/custom/localnodes_import/src/Batch/ImportBatch.php
    - html/modules/custom/localnodes_import/src/Controller/RunReportController.php
    - html/modules/custom/localnodes_import/localnodes_import.services.yml
    - html/modules/custom/localnodes_import/localnodes_import.install
    - html/modules/custom/localnodes_import/tests/src/Kernel/ImportKernelTestBase.php
    - html/modules/custom/localnodes_import/tests/src/Kernel/RunReportTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-UI-SPEC.md

key-decisions:
  - "22-18: The stored body keeps only the imported_html format's tags and attributes (stricter than 'strip class/style/on*'), and i/b become em/strong so quoted words keep their emphasis inside the format's tag list"
  - "22-18: A MediaWiki is trusted only on its own host: the EditURI/script link must be on the page's host, and siteinfo's server is used only when it matches the api.php host, so a page can't send credit or a canonical address to another site"
  - "22-18: licenseIn: the first rel=license link (link, then a) decides even when it isn't an open CC licence; badges count only without any rel=license, only when exactly one open licence appears, and any non-open CC badge voids them"
  - "22-18: An ordinary page's canonical address is the fetched final URL normalised (scheme/host lower-case, default port and fragment dropped); rel=canonical is not trusted"
  - "22-18: A web page whose sanitised text is under MIN_TEXT_LENGTH is imported 'not searchable' with reason no_text, like a file"
  - "22-18: imported_html applied to the running DDEV site non-destructively: FilterFormat created from the module's own YAML via drush php:eval, _localnodes_import_grant_text_format(), drush cr (no reinstall, no config import)"

patterns-established:
  - "Kernel tests that save a user role after installing a module need AllProfilesModuleExtensionList (ImportKernelTestBase registers it): after the installer's container rebuild install_profile is FALSE and ExtensionDiscovery drops every profile module"

requirements-completed: [KNOW-02]

coverage:
  - id: D1
    description: "Imported HTML is sanitised before it is stored and stored in the imported_html format: no script, style, iframe, form, img, button, class, style or on* in the stored or rendered body; blockquotes and their credit lines kept; wiki links absolute"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "html/modules/custom/localnodes_import/tests/src/Kernel/RestrictedFormatTest.php#testInjectionPageIsCleaned, testBlockquotesAndLinksOnTheP2pFixture, testFormatAndStoredBody"
        status: pass
    human_judgment: false
  - id: D2
    description: "sitemanager, contentmanager and authenticated can use imported_html after install; anonymous can't"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "RestrictedFormatTest#testFormatPermission"
        status: pass
    human_judgment: false
  - id: D3
    description: "Licence detected, never chosen: only http(s) creativecommons.org BY, BY-SA and CC0 deeds count; NC, ND, GFDL, other hosts and javascript: URLs are refused; labels round-trip; rel=license and single-badge rules"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "MediaWikiImportTest#testDetectedLicenseFromUrl, testFromLabelRoundTrips, testLicenseIn, testLicenseFor"
        status: pass
    human_judgment: false
  - id: D4
    description: "MediaWiki pages through the wiki's API: detection, siteinfo (P2P Foundation Wiki, CC BY-SA 4.0), all five P2P pages parse with their revids, canonical address across /X, ?title=X and redirects, missingtitle -> not_found, bot_challenge passes through"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "MediaWikiImportTest#testDetect, testSiteInfo, testTheFiveP2pPagesParse, testCanonicalUrl, testFailures"
        status: pass
    human_judgment: false
  - id: D5
    description: "Other sites through readability.php and the same sanitiser, with title, site name, licence and absolute links"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "MediaWikiImportTest#testOrdinaryPage"
        status: pass
    human_judgment: false
  - id: D6
    description: "A web run turns the five P2P addresses into five credited public Reference Topics in the group; again into the same group gives five duplicates; another group imports normally; two addresses of one page give one Topic"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "WebImportTest#testTheP2pSliceBecomesFiveTopics, testOnePageTwoAddresses"
        status: pass
    human_judgment: false
  - id: D7
    description: "Each web page records its own site's licence (key, or label as text for versions without a key, or nothing); the run's page type with Reference as default and foreign terms refused; file Topics get the run's licence text and credit"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "WebImportTest#testEachPageRecordsItsOwnLicence, testPageTypeComesFromTheRun, testFileRunLicenceAndCredit"
        status: pass
    human_judgment: false
  - id: D8
    description: "Fetch failures keep their own reason (bot_challenge, blocked_address, not_found), the run continues, an empty wiki page is not_searchable/no_text, and the report shows 'This site blocks automatic imports…' with an Upload files link"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "WebImportTest#testBotChallengeAndEmptyPage; RunReportTest#testBotChallengeRow"
        status: pass
    human_judgment: false
  - id: D9
    description: "Prohibition: a quoted third-party writer's words are never presented as the community's or the wiki's own (blockquotes and credit lines survive sanitising)"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "RestrictedFormatTest#testBlockquotesAndLinksOnTheP2pFixture; WebImportTest#testTheP2pSliceBecomesFiveTopics (stored body)"
        status: pass
    human_judgment: true
    rationale: "The test proves the quote structure and credit line survive storage. Whether the Source box and the assistant then present them as quotations, not as the group's voice, is a judgment for 22-20 and the live run (22-26)."

duration: 59min
completed: 2026-11-05
status: complete
---

# Phase 22 Plan 18: Web Page to Topic Summary

**A public web or wiki address now becomes a credited group Topic. MediaWiki pages come through the wiki's own `action=parse` API, other pages through readability.php. Both go through one DOM sanitiser and are stored in a new restricted `imported_html` format. The licence is detected from the site (MediaWiki rightsinfo, or a Creative Commons rel=license link or badge), never chosen and never taken from page wording. Duplicates are found by canonical address per group, and the run's page type (Reference by default) is applied. The five P2P Foundation fixtures import through the same SafeFetcher path a live fetch uses, with no network.**

## Performance

- **Duration:** about 59 min
- **Started:** 2026-11-05T08:41:30Z
- **Completed:** 2026-11-05T09:40:30Z
- **Tasks:** 3 of 3 (each RED, then GREEN)
- **Files:** 12 created, 9 modified

## Accomplishments

- **`HtmlSanitizer::sanitize()`** runs `Html::load()` and then a DOM pass:
  - It removes, with their content: script, style, iframe, frame, form, noscript, object, embed, img, picture, svg, math, template, button, the form controls, link, meta, base, media, canvas, map and nav.
  - It also removes wiki chrome (`.navbox`, `.mw-editsection`, `#toc`, `.printfooter`, `.catlinks`, `.mw-jump-link`) and comments. `.mw-references-wrap` stays.
  - It renames i and b to em and strong.
  - It keeps only the format's attributes: href and hreflang on a, cite on blockquote, id on h2 to h6, list types, th scope.
  - It makes href and cite absolute against the source, and drops any that aren't http, https, mailto or an in-page `#` anchor.
  - Then `Html::serialize()` and `Xss::filter()` with `HtmlSanitizer::ALLOWED_TAGS`, which a test checks against the shipped format's list.
- **`filter.format.imported_html`** is in `config/install`: filter_html with the RESEARCH tag list, `filter_html_nofollow: true`, filter_htmlcorrector, and no editor. `localnodes_import_install()` grants `use text format imported_html` to sitemanager, contentmanager and authenticated. The grant is idempotent and skips missing roles.
- **`DetectedLicense`** (final readonly): `fromUrl()` accepts only http(s) on creativecommons.org or www.creativecommons.org, with no user and no port. The path must be `/licenses/by/‹v›/`, `/licenses/by-sa/‹v›/` (v = 1.0, 2.0, 2.5, 3.0, 4.0) or `/publicdomain/zero/1.0/`, optionally followed by a deed or legalcode segment. Keys exist for 4.0 BY, 4.0 BY-SA and CC0 1.0. For any other version, `key` is NULL and the label is "CC BY-SA 3.0" and so on. `fromLabel()` round-trips every label.
- **`MediaWikiClient`:**
  - `detect()` reads the EditURI link, or a "MediaWiki" generator meta plus a link to one of the wiki's scripts. The api.php must be on the page's own host.
  - `siteInfo()` makes one call per wiki per object and returns sitename, licence, articlepath, server, script and mainpage. A protocol-relative server takes the api.php scheme, and a server on another host is ignored.
  - `titleFromUrl()` reads a `title=` parameter, the script path or the articlepath.
  - `parse()` sends the plan's exact parameters including `maxlag=5`. missingtitle and invalidtitle give not_found, maxlag and readonly give no_response, and anything else gives unknown.
  - `canonicalUrl()` builds the address from server, articlepath and the title after redirects, encoded the way MediaWiki encodes its own links.
- **`WebPageExtractor`:**
  - `fetchPage()` makes one HTML fetch, then goes through the wiki API or readability.
  - `extract()` runs readability with `setFixRelativeURLs(TRUE)->setOriginalURL($url)`, and a ParseException gives not_a_page. The title comes from og:title, then the page's only h1, then readability, then the host. The site name comes from og:site_name, then the host.
  - `licenseIn()` follows the rules in the key decisions.
  - `licenseFor()` returns NULL on any failure, and caches its answer per host.
- **`SafeFetcherFactory::create()`** builds the service with `LocalNodes-Importer/1.0 (+https://‹request host or base_url›; ‹system.site mail›)`. Only host-name characters and a valid e-mail address get into the header.
- **`TopicFactory::fromWebPage()`:**
  - It fetches and reads the page. A failure keeps its reason, one of the six web reason codes or unknown.
  - It stores the canonical_url and revid on the item.
  - It takes the lock `localnodes_import:‹gid›:url:‹sha256›`, then calls `findByCanonicalUrl()`. A match is a duplicate. Otherwise it creates the Topic with:
    - the body in imported_html;
    - `field_source_url`;
    - `field_source_license` set to the key or `not_stated`;
    - `field_source_license_text` set to the label only when the licence has no key;
    - `field_source_attribution` set to the site name.
  - The group relationship is added in the same call.
  - Text shorter than MIN_TEXT_LENGTH gives not_searchable / no_text.
- **`fromFile()`** now writes the run's licence text and credit, with `not_stated` as the list value. `topicTypeId($run)` takes the run's `topic_type` when it is a topic_types term, then Reference, then the first term by weight. The fixed "Content" lookup is gone.
- **`DuplicateFinder::findByCanonicalUrl()`** finds Topics by `field_source_url.uri`, filtered through group G's `group_node:topic` relationships, plus item rows by canonical_url with the matching outcomes. It returns the earliest live Topic.
- **Report and UI-SPEC:** a bot_challenge row now reads "This site blocks automatic imports, so this page couldn't be brought in. Save it as a PDF from your browser, then add it in Upload files." "Upload files" links the upload screen. The matching row was added to the 22-UI-SPEC Copywriting Contract after "Failed: blocked address".

## Task Commits

1. **Task 1: HtmlSanitizer and the imported_html format.** RED `6300cec` (test), GREEN `e6f33c7` (feat).
2. **Task 2: MediaWiki client, extractor and licence detection.** RED `ce1a564` (test), GREEN `ce1cb67` (feat).
3. **Task 3: web pages become credited, deduplicated Topics.** RED `6cefcfc` (test), GREEN `f3934b1` (feat).

`commits: 23` is measured as `git rev-list --count 63aae8e..17768d1`. Six of those commits are this plan's, listed above. The other 17 are concurrent `docs(19)`, `docs(20)`, `docs(21)` and `docs(22.1)` commits by another session working on main at the same time.

## TDD Gate Compliance

`gsd_run check tdd-red-evidence` has no PHPUnit adapter. As in 22-15, the RED evidence below is the PHPUnit summary line from each real run, plus its cause:

- **Task 1 RED** (`6300cec`): `Tests: 4, Assertions: 117, Errors: 2, Failures: 2`. The two errors are `Class "Drupal\localnodes_import\Service\HtmlSanitizer" not found`. The two failures are "The imported_html format is installed with the module" (null) and "sitemanager can use imported_html after install" (false). Each fails on the planned assertion. GREEN gave `OK (4 tests, 185 assertions)`.
- **Task 2 RED** (`ce1a564`): `Tests: 10, Assertions: 0, Errors: 10`. Each error is a missing MediaWikiClient, DetectedLicense or WebPageExtractor class, so all ten targets ran and failed for the planned reason. GREEN gave `OK (10 tests, 192 assertions)`.
- **Task 3 RED** (`6cefcfc`): `Tests: 7, Assertions: 214, Failures: 7`. Web items still went to fromFile and failed `unreadable`, licence text was null, and the bot_challenge row showed the generic copy. GREEN gave `OK (7 tests, 370 assertions)`.
- Two GREEN commits also touch test files:
  - `e6f33c7` touches ImportKernelTestBase, adding the extension-list fix the install grant needs (Deviation 2).
  - `f3934b1` touches the three new tests with phpcs line-length reformatting only (no assertion changes); its changes to the Task 2 source files are phpcs-only too.
- No REFACTOR commit was needed.
- The runner exits 1 on deprecation notices that come from core (`Using a translatable string as a category for field type`), even when tests pass. Results are judged by the `OK (` line.

## Plan-level Verification

`bash scripts/run-phpunit.sh --group localnodes_import html/modules/custom/localnodes_import` gave `Tests: 82, Assertions: 2746, Errors: 11`.

- All 11 errors are `Unavailable module: 'search_api'` (and one missing search_api proxy class). They hit InterruptedRunTest::testBatchFinishedDelegates, all four RestrictedFormatTest cases and six RunReportTest cases.
- They fell in the window when a concurrent Phase 19 composer run had removed `html/modules/contrib/search_api` and `redirect` from disk. The orchestrator confirmed this and both were restored.
- With search_api back, `--filter 'InterruptedRunTest|RestrictedFormatTest|RunReportTest'` gave `OK (16 tests, 616 assertions)`.
- The other 71 tests in the group, including MediaWikiImportTest, WebImportTest and every earlier plan's tests, passed in the full run.
- So the whole group is green: 82 tests, run as 71 plus 16 (five tests ran in both, because the re-run filter covered whole classes).

Other checks:
- The Task 2 grep gate passes (`function fromUrl`, `function licenseFor`).
- The Task 3 grep gates pass: the UI-SPEC row is present and `bot_challenge` appears in TopicFactory. No `condition('name', 'Content')` is left, and TopicFactory contains `field_source_license_text` and `get('topic_type')`.
- No editor config ships for the format.
- phpcs (Drupal, DrupalPractice) is clean on every file this plan created or changed. It was run in a bind-mounted container, because the DDEV web container's Mutagen copy lagged behind.

## Files Created/Modified

See `key-files` in the frontmatter.

## Decisions Made

See `key-decisions` in the frontmatter. For 22-20:
- `field_source_attribution` holds only the site name (or the file credit). The Source box composes the sentence.
- `field_source_license_text` holds a DetectedLicense label for web pages, or the organizer's own text for files. Render it escaped.

For 22-24:
- `localnodes_import.web_page_extractor` → `licenseFor($url)` gives the S3 licence line.
- `SafeFetcher::isAllowedUrl()` still does the address check.

## Deviations from Plan

### Auto-fixed Issues

**1. [Orchestrator-directed] bot_challenge report row and test, outside files_modified**
- **Found during:** Task 3
- **Change:** `RunReportController::failure()` gained the group argument and the bot_challenge copy, with an "Upload files" link that matches the existing "stopped" row. `RunReportTest::testBotChallengeRow` checks the copy, the link and the badge.
- **Commits:** 6cefcfc, f3934b1

**2. [Rule 3 - Blocking] Kernel tests couldn't save a role during hook_install**
- **Found during:** Task 1 GREEN
- **Issue:** `_localnodes_import_grant_text_format()` saves user roles, and Role::calculateDependencies lists every module's permissions. After the module installer rebuilds the container in a Kernel test, `install_profile` is FALSE. ExtensionDiscovery then filters out every module that lives in a profile, so every test failed with `The module entity_access_by_field does not exist`. A real site has the profile installed, so this only happens in tests.
- **Fix:**
  - New `tests/src/Kernel/Support/AllProfilesModuleExtensionList`, which sets explicit empty profile directories (meaning all profiles). ImportKernelTestBase registers it in `register()`.
  - ImportKernelTestBase also creates Open Social's `sitemanager` and `contentmanager` roles before enabling the module, as a real site has them, so the install grant can be asserted.
- **Commit:** e6f33c7 (production code unchanged by this)

**3. [Rule 3 - Blocking] New files beyond files_modified**
- `src/Fetch/SafeFetcherFactory.php`: services.yml can't compose the UA from the request and config.
- `tests/src/Kernel/Support/FixtureWeb.php`: one fixture web shared by MediaWikiImportTest and WebImportTest.
- `tests/src/Kernel/Support/AllProfilesModuleExtensionList.php`: see Deviation 2.
- **Commits:** ce1a564, f3934b1, e6f33c7

**4. [Contract widening] Additions to the interfaces block, none removed**
- `siteInfo()` returns `array|FetchResult`, not a bare array, so a bot challenge or error on api.php keeps its reason.
- `WebPageExtractor::fetchPage()` (the one-call path TopicFactory uses) and `MediaWikiClient::titleFromUrl()` are public.
- `HtmlSanitizer::loadDocument()`, `hasRelToken()` and `absolute()` are public statics.
- **Commits:** ce1cb67

**5. [Rule 2 - Security] Spoof and injection guards beyond the plan**
- The EditURI or script link must be on the page's own host, and siteinfo's `server` is used only when it matches the api.php host. A page can't point credit or canonical addresses at another site.
- The User-Agent lets in only host-name characters and a validated e-mail address, which prevents header injection from config or the request Host.
- A non-open CC badge (NC or ND) voids badge detection, so mixed terms record no licence.
- `rel=license` decides even when its target isn't an open CC licence (the plan's "rel=license to a non-CC host gives NULL").
- **Commits:** ce1cb67, f3934b1

**6. [Rule 1 - Correctness] i and b become em and strong**
- **Issue:** The P2P blockquotes wrap the quoted words in `<i>`, which isn't in the format's tag list, so Xss::filter would flatten the emphasis.
- **Fix:** The DOM pass renames them, so a quote keeps its emphasis inside the allowed tags.
- **Commit:** e6f33c7

**7. [Test design] MediaWikiImportTest extends a bare KernelTestBase**
- The client, extractor and licence classes are plain PHP over core's Html/Xss utilities. No modules means the ten cases run in seconds, which matters on this 8 GB machine. They are still in `tests/src/Kernel` as the plan says.

**8. [DDEV] imported_html applied to the running dev site**
- `drush php:eval` created the FilterFormat from the module's own `config/install` YAML (only if absent) and ran `_localnodes_import_grant_text_format()`. Then `drush cr` registered the new services.
- There was no reinstall, no `pmu` and no config import.
- Afterwards the live container resolves `localnodes_import.web_page_extractor`, and the fetcher's UA is `LocalNodes-Importer/1.0 (+https://fresh3.ddev.site; admin@example.com)`.

---

**Total deviations:** 8 (1 orchestrator-directed, 2 blocking, 1 contract widening, 1 security hardening, 1 correctness, 1 test design, 1 DDEV application). None changes what 22-20, 22-24 or 22-26 consume.

## Issues Encountered

- The DDEV web container's Mutagen copy lagged behind edits, so phpcs there reported stale results. It was re-run in a bind-mounted container.
- Load average was 8 to 12 throughout because of concurrent sessions. Each heavy Kernel test took about 20 s.

## Known Limitations

- Ported CC deeds (`/licenses/by-sa/3.0/us/`) aren't recognised, so they record `not_stated`. Logged in deferred-items.md.
- Per-host politeness spacing holds within one batch request, because the container builds one fetcher per request. Across batch requests the 1 s interval starts again. Each web item still makes two or three spaced requests to its host within its own operation.
- The "not searchable, no text" report copy says "file" for a web page. That is 22-17's copy, logged in deferred-items.md.

## Known Stubs

None.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: outbound-fetch | src/Fetch/WebPageExtractor.php, src/Fetch/MediaWikiClient.php | New outbound fetches (page, siteinfo, parse) at import time. All go through SafeFetcher (T-22-53), and api.php must be on the page's own host |

## User Setup Required

None.

## Next Phase Readiness

- 22-20 can render the Source box from `field_source_url`, `field_source_license` / `field_source_license_text` and `field_source_attribution`.
- 22-24 can call `licenseFor()` for the S3 licence line, and queue `kind = web` runs that ImportBatch now imports.
- 22-26 can run a live import against a wiki that doesn't challenge, such as Wikipedia, through the same services.

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-05*

## Self-Check: PASSED

- FOUND: all 12 created files (6 source files under src/, the format YAML, 3 Kernel tests, 2 test support classes)
- FOUND: commits 6300cec, e6f33c7, ce1a564, ce1cb67, 6cefcfc and f3934b1 are ancestors of HEAD
- The acceptance grep gates for Tasks 2 and 3 pass. The localnodes_import group is green (see Plan-level Verification).
