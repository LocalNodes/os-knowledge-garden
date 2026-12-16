---
phase: 22-document-importer-cited-group-answers
plan: 26
subsystem: testing
tags: [drupal, open-social, search-api, qdrant, gemini, live-check, d-20, d-23, d-25, d-26, d-27, reference-dataset]
status: complete

requires:
  - phase: 22-06
    provides: "The worker's indexing command (drush cron:run search_api_cron --force)"
  - phase: 22-12
    provides: "Permission-aware RAG tool the verify script searches through"
  - phase: 22-25
    provides: "SearchStatus (S5 counts) the verify script asserts"
  - phase: 22-31
    provides: "D-27 cost guards checked on the fresh install"
  - phase: 22-33
    provides: "ai_usage_limits Gemini token ceiling checked on the fresh install"
provides:
  - "localnodes_import/scripts/seed_live_check.php: AI-SPEC §5 fixtures (groups G, H, S; personas P-MEM, P-MEMH, P-NON), the 25-file library run, the P2P fixture run with the E8 injection page, and a live Wikipedia/P2P web run; ids saved in state localnodes_import.live_check_seed"
  - "localnodes_import/scripts/verify_import_searchable.php: 37 checks for SC1 and SC2 (S5 counts, phrases through the RAG tool as the organizer, P2P credit and licence, live licence detection, bot_challenge, Reference type, rights record, Qdrant points > items); exit 1 on failure"
  - "cases.yml with RQ-01 to RQ-20, all labelled by Tom (2026-11-06)"
  - "22-LIVE-CHECK.md: Stack, Import, Reference case labels, the 429/503 finding, Cost guards (D-27)"
  - "cron_limit 8 on social_posts and social_comments, held by AiIndexCronLimitTest"
  - "22-UPSTREAM-ISSUE-DRAFT.md: drupal/ai issue text (delete-then-embed loss on 429 and 503), unposted"
affects: [22-27, 22-28, 22-30, 22.2]

actuals:
  tokens: 24700    # chars/4 over the added lines of the 12 commits listed below (98,646 chars); code and test files alone are about 13,300 (53,088 chars)
  tasks: 3
  commits: 12      # MEASURED: commits whose subject carries 22-26, plus 2b058e4 (this plan's finding). git rev-list --count b1670e7..HEAD before this docs commit is 39, because other sessions committed to main in between
plan_head_before: b1670e74608e7ebb707d3b2c8aa9296742b11ea7
plan_head_after: e0e6dc2

tech-stack:
  added: []
  patterns:
    - "Live checks run on desktop-dev (DDEV fresh3-desk), with code shipped from main by git bundle and the desktop HEAD recorded in the evidence"
    - "Request counting from Qdrant's point count after every batch: each rise is a set of successful embedding calls; refused calls inside a failed batch are added as an estimate"
    - "The seed stands in for the import forms: rights_confirmed_by and rights_confirmed_at are set, topic_type left unset so the Reference default applies"

key-files:
  created:
    - html/modules/custom/localnodes_import/scripts/seed_live_check.php
    - html/modules/custom/localnodes_import/scripts/verify_import_searchable.php
    - html/modules/custom/localnodes_platform/tests/src/Unit/AiIndexCronLimitTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-LIVE-CHECK.md
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-26-CASE-SHEET.md
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-UPSTREAM-ISSUE-DRAFT.md
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-26-CRONLIMIT-RED.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-26-CRONLIMIT-GREEN.txt
  modified:
    - html/modules/custom/social_ai_indexing/tests/fixtures/eval/cases.yml
    - html/modules/custom/localnodes_platform/config/install/search_api.index.social_posts.yml
    - html/modules/custom/localnodes_platform/config/install/search_api.index.social_comments.yml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md
    - .planning/workstreams/v4/ROADMAP.md

key-decisions:
  - "The live check runs on desktop-dev, not the shared Mac site or any production host (orchestrator ruling); every https://fresh3.ddev.site in the plan stands for http://fresh3-desk.ddev.site:33000"
  - "cron_limit 8 on every shipped AI search index (orchestrator approved fix A). It is a mitigation, not a fix: on the free tier one long file can need 68 embeddings, so only batches of 1 are safe there"
  - "The real fix for the delete-then-embed loss belongs in drupal/ai and is 22.2's scope; the upstream issue stays a draft until Tom posts it"
  - "Tom confirmed all 20 reference labels on 2026-11-06 for strict grounding; RQ-06 and RQ-12 stay no-answer cases. Labelled general-knowledge and cross-group blocks are roadmap work after Phase 22 (22.3)"

patterns-established:
  - "Free-tier Gemini indexing: batches of 1 at least 70 s apart; count every request and record the figure in the evidence"

requirements-completed: [KNOW-01, KNOW-02, KNOW-03]

coverage:
  - id: D1
    description: "On a fresh install, the 25-file library imports in one run and 20 of 21 searchable files come back from search (SC1)"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "ddev drush php-script html/modules/custom/localnodes_import/scripts/verify_import_searchable.php (desktop-dev, p22-new at a433c26): Checks 37, passed 37"
        status: pass
    human_judgment: false
  - id: D2
    description: "Five P2P pages become credited public Topics (CC BY-SA 4.0, P2P Foundation Wiki); two live Wikipedia pages get a detected licence; the live P2P fetch fails as bot_challenge (SC2)"
    requirement: KNOW-02
    verification:
      - kind: integration
        ref: "verify_import_searchable.php: P2P Topics credited 5 of 5; live licences cc_by_sa_4_0; live P2P row failed / bot_challenge"
        status: pass
    human_judgment: false
  - id: D3
    description: "D-27 cost guards live on the fresh install (anonymous 403 on /api/ai/overview, noindex header, robots.txt line, shipped limits and ceiling)"
    verification:
      - kind: integration
        ref: "22-LIVE-CHECK.md ## Cost guards (D-27): 403, READY, X-Robots-Tag noindex, Disallow: /api/ai/"
        status: pass
    human_judgment: false
  - id: D4
    description: "Every shipped AI search index caps cron_limit at 8"
    verification:
      - kind: unit
        ref: "bash scripts/run-phpunit.sh --filter AiIndexCronLimitTest html/modules/custom/localnodes_platform: OK (1 test, 4 assertions)"
        status: pass
    human_judgment: false
  - id: D5
    description: "20 reference cases with Tom's labels"
    requirement: KNOW-03
    verification:
      - kind: manual_procedural
        ref: "cases.yml label: {by: tom, date: '2026-11-06'} on RQ-01..RQ-20 (e0e6dc2)"
        status: pass
    human_judgment: true
    rationale: "AI-SPEC §5 labelling: Tom confirms expected facts and sources from the pages themselves"

duration: about 17h wall clock across two days (mostly waiting on Gemini quota and Tom's labels)
completed: 2026-11-06
---

# Phase 22 Plan 26: Live check, import half Summary

**On a fresh desktop DDEV install, the importer's live check passed 37 of 37: 20 of 21 library files searchable, P2P pages credited, live licences detected. Indexing on the free tier needed batches of 1, and exposed a drupal/ai bug that deletes vectors on a 429 or 503.**

## Performance

- **Duration:** about 17 hours wall clock, mostly waiting for Gemini's quota and Tom's labels
- **Started:** 2026-11-05T19:00:17Z (cb9ec35)
- **Completed:** 2026-11-06T04:50:27Z (e0e6dc2)
- **Tasks:** 3 of 3
- **Files modified:** 13

## Accomplishments

- **The import half passed, 37 of 37 checks** (`verify_import_searchable.php`, desktop-dev, branch `p22-new` at `a433c26`, 2026-11-06 about 04:2x UTC):
  - 20 of 21 library files are searchable. The scanned PDF has no text, as designed.
  - All 20 test phrases come back through the assistant's search tool as the organizer.
  - The 5 P2P Topics carry their source, CC BY-SA 4.0 and the P2P Foundation Wiki credit.
  - Both live Wikipedia pages got `cc_by_sa_4_0` from the site itself.
  - The live P2P fetch failed with `bot_challenge` and wasn't retried.
  - All 29 imported Topics carry the Reference type, and every run has its rights record.
  - Qdrant has 282 points for 38 indexed items, so contextual chunking is on.
- **The D-27 cost guards held on the fresh install.** Anonymous `/api/ai/overview` got 403 and a signed-in member 200. The search page sends `X-Robots-Tag: noindex, nofollow`, and robots.txt lists `Disallow: /api/ai/`. The shipped limits and the ai_usage_limits Gemini ceiling were in place (READY).
- **About 380 embedding requests on localnodes-ai-test** finished the indexing. That's the sum of every rise in Qdrant's point count (374 successful calls) plus about one refused call for each of 8 failed batches. It's a floor, since refused calls inside a 429 batch can't be seen. The verify run's 20 phrase searches add about 20 query embeddings, for roughly 400 of the key's 1,000 a day.
- **Tom confirmed all 20 reference labels** on 2026-11-06, relayed by the orchestrator. Every case reads `label: {by: tom, date: '2026-11-06'}`. RQ-06 and RQ-12 stay no-answer cases under strict grounding.

## Batch-size findings (free tier)

The free tier allows 100 embedding requests a minute and 1,000 a day.

- **The worker's own command never finished.** `drush cron:run search_api_cron --force` sends one batch of up to `cron_limit` 50. With 28 pending items (about 130 embeddings) every pass stalled at 7 of 35, with or without 65 s spacing.
- **Batches of 8, 65 s apart,** got from 7 to 23 of 36, then ran out of the daily quota on the demo key.
- **On the test key, 8 was still too big.** One library file alone needed 68 embeddings. A batch of 8 hit the per-minute 429 and marked nothing indexed. Batches of 2 succeeded 4 times out of 8 (two 503s, two 429s). Batches of 1, 70 s apart, finished the job (5 of 7 succeeded; one 429 from starting too soon, one 503).
- **Conclusion:** on the free tier only batches of 1 are safe for long files. On a paid key, 8 is fine.

## The 503 delete-then-embed finding

drupal/ai's `AiVdbProviderClientBase::indexItems()` deletes a batch's old vectors before it embeds, and catches only `AiUnsafePromptException`. Any provider error partway through ends the batch, and no item in it is marked indexed. It happened live: Qdrant's point count fell from 106 to 48 on a 503 and from 234 to 166 on a 429, then recovered when the same items were indexed again. So it isn't only rate limits; a 503 does it too. On a site with existing vectors, a reindex during an outage removes content search could find before. The 22-33 ceiling stop (7da2721) doesn't cover this, because it only sees our own token counters, never Gemini's answer.

## cron_limit 8

`9d2143f` added `AiIndexCronLimitTest` (red first; `22-26-CRONLIMIT-RED.txt`). It checks every shipped search index on an AI server, in modules and the profile, in config/install and config/optional, and fails on a missing limit or one above 8. `d13a19e` set `options.cron_limit: 8` on `social_posts` and `social_comments` (green; `22-26-CRONLIMIT-GREEN.txt`, OK (1 test, 4 assertions)). Planted-violation probes showed the test names the offending file. This keeps the worker out of its old livelock. It's a mitigation, not the fix.

## Upstream draft

`22-UPSTREAM-ISSUE-DRAFT.md` (acec1b3, updated in 2b058e4) holds the drupal/ai issue text. It now covers 503s as well as 429s, and says the fix must throttle by requests and back off, or embed before deleting and report only what succeeded. **It is not posted;** it waits for Tom. 2b058e4 also updated the 22.2 roadmap line to match.

## Task Commits

1. **Task 1: Fresh install, seed, import, index, verify SC1 and SC2**
   - `cb9ec35` feat: seed and verify scripts
   - `6e0e2a5` fix: serve the injection fixture as a whole HTML document in the seed
   - `1ddbedd` fix: verify script finds group relationships on Group 2.x
   - `6c30480` docs: live check record, import half (incomplete: quota)
   - `9d2143f` test (red), `d13a19e` fix (green): cron_limit 8 on the AI indexes
   - `acec1b3` docs: 429 mid-reindex finding, unposted upstream draft
   - `a7ebea5` docs: import half passes, 37/37 on the test key
   - `2b058e4` docs: 503 finding in the upstream draft and the 22.2 roadmap line
2. **Task 2: All 20 reference cases with drafted labels** - `1a74133` (test), case sheet `4cc2e50` (docs)
3. **Task 3: Tom confirms the labels** - `e0e6dc2` (docs: labels in cases.yml, "Reference case labels" in 22-LIVE-CHECK.md, key-tier line corrected)

## Decisions Made

See key-decisions above. The live check ran on desktop-dev. cron_limit 8 is the shipped mitigation, and the real fix goes to drupal/ai in 22.2. Strict grounding stays for Phase 22.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The E8 injection page failed `not_a_page` in the seed**
- **Found during:** Task 1
- **Issue:** The fixture is an HTML fragment with no html or body element; readability.php rejects that.
- **Fix:** The seed serves the unchanged fragment inside a document shell, as a web server would.
- **Files modified:** seed_live_check.php
- **Committed in:** 6e0e2a5

**2. [Rule 1 - Bug] The verify script couldn't find group relationships on Group 2.x**
- **Found during:** Task 1
- **Fix:** Looked them up the Group 2.x way.
- **Files modified:** verify_import_searchable.php, deferred-items.md
- **Committed in:** 1ddbedd

**3. [Rule 2 - Missing critical] cron_limit 8 on the AI indexes, with a test**
- **Found during:** Task 1 (indexing livelocked on the free tier)
- **Fix:** Orchestrator-approved fix A; see "cron_limit 8".
- **Committed in:** 9d2143f, d13a19e

### Other deviations

- **Host:** the plan said the Mac's DDEV at https://fresh3.ddev.site; the run used desktop-dev at http://fresh3-desk.ddev.site:33000 (orchestrator ruling).
- **Indexing command:** the worker's command can't finish on the free tier, so indexing finished with manual `drush search-api:index social_posts` batches of 1 or 2. The plan's "repeat cron until nothing remains" was tried first and is recorded.
- **Key:** install, seed and first indexing ran on the demo key (localnodes-ai-1104); the rest ran on localnodes-ai-test (free), made by Tom on 2026-11-06.

**Total deviations:** 3 auto-fixed (2 Rule 1, 1 Rule 2), 3 approved run changes.
**Impact on plan:** None on scope. The cron_limit change is shipped config with a test.

## Issues Encountered

- The free tier's daily quota ran out on the demo key midway; indexing waited a night and then moved to the separate test key.
- 429s and 503s both triggered the delete-then-embed loss (see above).

## User Setup Required

None. The upstream issue draft waits for Tom to post it.

## Next Phase Readiness

- 22-27 can run: the desktop site is seeded and fully indexed, labels are confirmed, and the test key had about 600 embedding requests left for the day.
- Indexing anything new on the free tier means batches of 1, at least 70 s apart.

## Self-Check: PASSED

- Files exist: seed_live_check.php, verify_import_searchable.php, AiIndexCronLimitTest.php, 22-LIVE-CHECK.md, 22-UPSTREAM-ISSUE-DRAFT.md, cases.yml.
- Commits on main: cb9ec35, 1a74133, 4cc2e50, 6e0e2a5, 1ddbedd, 6c30480, 9d2143f, d13a19e, acec1b3, a7ebea5, 2b058e4, e0e6dc2.
