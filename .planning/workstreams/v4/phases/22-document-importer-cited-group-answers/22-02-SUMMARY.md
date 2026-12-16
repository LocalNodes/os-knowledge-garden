---
phase: 22-document-importer-cited-group-answers
plan: 02
subsystem: infra
tags: [ddev, mkcert, private-files, mediawiki, fixtures, cc-by-sa, p2p-foundation]

# Dependency graph
requires: []
provides:
  - "DDEV site served over https (mkcert installed on host; /user/login returns 200)"
  - "DDEV post-start hook that creates a writable /var/www/private, so private:// uploads work locally"
  - "Five P2P Foundation Wiki action=parse fixtures, siteinfo.json and the Bioregionalism article HTML, with a provenance + CC BY-SA 4.0 README"
affects: [22-18, KNOW-01, KNOW-02, functional-tests, playwright-axe, D-20-live-check, D-05-walkthrough, phase-24-demo]

# Actuals (#2632)
actuals:
  tokens: 61600   # chars/4 over the realized diff: 6 config lines + 8 fixture/README files (~246.6k chars, mostly third-party page HTML)
  tasks: 3        # Task 1 human action (no commit), Task 2, Task 3
  commits: 11     # measured: git rev-list --count plan_head_before..plan_head_after
  plan_commits: 2 # 9e592ab, f84f06f; the other 9 in the range are concurrent Phase 19 / 22-01 commits by other sessions
  foreign_commits_in_range: [55cbdff, 0c93ba9, f3a0721, 740bea9, 2bc87a8, fafc0ed, 3b3532d, d5e79a5, a4398af]
plan_head_before: 66a945c27274625c2f9d36543b13dcbb90743715
plan_head_after: f84f06fb0844493abf5dc5bbf031734633b636b5

# Tech tracking
tech-stack:
  added: [mkcert (host, Homebrew; installed by Tom)]
  patterns:
    - "Dev-container paths that prod creates in docker/Dockerfile are created locally by a DDEV hooks.post-start exec, never by editing settings.php"
    - "Check Drupal stream-wrapper paths with \\Drupal::service('file_system')->realpath(), never PHP's native realpath()"
    - "Third-party wiki content enters the repo only as static, credited fixtures with a provenance README; the importer never fetches a challenged site or works around the challenge (D-13)"

key-files:
  created:
    - html/modules/custom/localnodes_import/tests/fixtures/mediawiki/README.md
    - html/modules/custom/localnodes_import/tests/fixtures/mediawiki/siteinfo.json
    - html/modules/custom/localnodes_import/tests/fixtures/mediawiki/bioregionalism.parse.json
    - html/modules/custom/localnodes_import/tests/fixtures/mediawiki/cosmo-localization.parse.json
    - html/modules/custom/localnodes_import/tests/fixtures/mediawiki/cosmo-localism.parse.json
    - html/modules/custom/localnodes_import/tests/fixtures/mediawiki/commons-based-peer-production.parse.json
    - html/modules/custom/localnodes_import/tests/fixtures/mediawiki/commons-transition.parse.json
    - html/modules/custom/localnodes_import/tests/fixtures/mediawiki/bioregionalism.page.html
  modified:
    - .ddev/config.yaml

key-decisions:
  - "P2P fixtures were captured in a real browser by the orchestrator Claude session (browser automation on Tom's machine), not by hand by Tom as the plan said; recorded truthfully in the README, pending Tom's confirmation; a by-hand re-capture can replace the files"
  - "The P2P Foundation Wiki API path is /api.php (siteinfo scriptpath is empty), not /w/api.php"
  - "Private-path checks use \\Drupal::service('file_system')->realpath('private://'); PHP's realpath() never resolves stream wrappers and returns false even when the directory exists"

patterns-established:
  - "DDEV hooks.post-start for dev-only directories that mirror prod Dockerfile paths"
  - "Fixture provenance README: address, revid, capture date, capture method, license line, per-page attribution, license-retention note"

requirements-completed: [KNOW-01, KNOW-02]

coverage:
  - id: D1
    description: "DDEV site serves https: /user/login returns 200 and mkcert is on the host PATH"
    verification:
      - kind: other
        ref: "curl -sk -o /dev/null -w '%{http_code}' https://fresh3.ddev.site/user/login -> 200; command -v mkcert -> /opt/homebrew/bin/mkcert"
        status: pass
    human_judgment: false
  - id: D2
    description: "private:// resolves to a writable /var/www/private in the DDEV web container via a post-start hook"
    verification:
      - kind: other
        ref: "ddev drush php:eval with \\Drupal::service('file_system')->realpath('private://') + is_writable -> PRIVATE_OK /var/www/private"
        status: pass
    human_judgment: false
  - id: D3
    description: "Five P2P action=parse fixtures, siteinfo and the article HTML committed with a CC BY-SA 4.0 provenance README"
    requirement: KNOW-02
    verification:
      - kind: other
        ref: "jq -e .parse.revid on all five *.parse.json; jq -e .query.rightsinfo.url siteinfo.json -> creativecommons.org/licenses/by-sa/4.0/; grep -c 'CC BY-SA 4.0' README.md -> 8; bioregionalism.page.html has name=\"generator\""
        status: pass
    human_judgment: true
    rationale: "Capture method differs from the plan (browser automation by the orchestrator session, not Tom by hand). Tom must confirm that method is acceptable for D-23, or re-capture by hand."

# Metrics
duration: 35min
completed: 2026-11-04
status: complete
---

# Phase 22 Plan 02: Environment blockers and P2P fixtures Summary

**DDEV now serves https (mkcert) and has a writable private:// directory (post-start hook). Five P2P Foundation Wiki parse responses, siteinfo and the Bioregionalism article HTML are committed as CC BY-SA 4.0 fixtures with a provenance README (revids 151033, 143653, 148307, 150616, 118570).**

## Performance

- **Duration:** about 35 min, timed from the commit ledger at 2026-11-04T17:49Z. This leaves out the Task 1 and Task 3 human-checkpoint waits.
- **Started:** 2026-11-04T17:49:18Z
- **Completed:** 2026-11-04T18:24Z
- **Tasks:** 3 of 3
- **Files modified:** 9 (1 modified, 8 created)

## Accomplishments

- **HTTPS works.** Tom installed mkcert and restarted DDEV. https://fresh3.ddev.site/user/login returns 200, so the Functional tests, the axe suite, the D-20 live check and the D-05 walkthrough can now run.
- **private:// works.** A `hooks.post-start` exec in `.ddev/config.yaml` creates `/var/www/private` and gives it to the web user, so private-scheme field_files uploads work locally (RESEARCH Pitfall 5). `settings.php` is unchanged.
- **The first corpus for KNOW-02 is committed.** It has five `action=parse` responses, `siteinfo.json` (MediaWiki 1.43.11, license CC BY-SA 4.0) and the Bioregionalism article HTML. The HTML has the `generator` meta tag and the `EditURI` link that MediaWiki detection needs. The README records each page's address, revid, capture date, capture method, the license and attribution for each page.

## Task Commits

1. **Task 1: Tom installs mkcert so DDEV can serve the site over HTTPS.** Human action, no commit. Checked with curl (200) and `command -v mkcert`.
2. **Task 2: Make private:// writable in the DDEV web container.** `9e592ab` (chore)
3. **Task 3: P2P Foundation wiki responses saved in a browser (D-23).** `f84f06f` (test)

**Plan metadata:** see the `docs(22-02)` commit that follows this SUMMARY.

## Files Created/Modified

- `.ddev/config.yaml`: a `hooks.post-start` step that creates and chowns `/var/www/private`, with a comment explaining why
- `html/modules/custom/localnodes_import/tests/fixtures/mediawiki/README.md`: provenance, license, page table with revids, attribution lines and a note that the files stay under CC BY-SA
- `.../mediawiki/siteinfo.json`: site name, generator and `rightsinfo` (license)
- `.../mediawiki/{bioregionalism,cosmo-localization,cosmo-localism,commons-based-peer-production,commons-transition}.parse.json`: `action=parse` responses (`text|revid|displaytitle`, formatversion 2; none was a redirect)
- `.../mediawiki/bioregionalism.page.html`: article page HTML, for testing MediaWiki detection

## Decisions Made

- The API path is `/api.php`, not `/w/api.php`. The siteinfo `scriptpath` is empty, and the article's EditURI points to `https://wiki.p2pfoundation.net/api.php?action=rsd`.
- The README says how the files were really captured (see Deviation 2). It does not repeat the plan's "Captured by Tom Cox in a browser" line.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The plan's private-path check used PHP `realpath("private://")`, which never resolves stream wrappers**
- **Found during:** Task 2
- **Issue:** The `<verify>` command in the plan calls PHP's native `realpath("private://")`. It returns `false` for any Drupal stream-wrapper URI, even when `/var/www/private` exists and is writable. This was re-checked on 2026-11-04: `var_dump(realpath("private://"))` gives `bool(false)`. So the planned check could never print PRIVATE_OK. The "realpath returned false" baseline noted at plan time came partly from this bug, not only from the missing directory.
- **Fix:** Run the check with `\Drupal::service('file_system')->realpath('private://')`, which resolves the wrapper. It gives `/var/www/private`, and `is_writable` is true, so the check prints PRIVATE_OK. The hook itself did not need changing.
- **Note for later plans:** Plans that reuse the snippet `realpath("private://")` must switch to the `file_system` service, or the check will always fail.
- **Files modified:** none beyond `.ddev/config.yaml` (the fix is in the check command, not the code)
- **Verification:** `ddev drush php:eval` prints `PRIVATE_OK /var/www/private`
- **Committed in:** 9e592ab (the Task 2 commit)

**2. [Provenance] Who captured the P2P fixtures, and how, differs from the plan**
- **Found during:** Task 3
- **Issue:** The plan has Tom save each page by hand in his browser, and its README line reads "Captured by Tom Cox in a browser". In fact the orchestrator Claude session captured the pages on 2026-11-04, using browser automation in a real browser on Tom's machine.
- **Fix:** The README instead says: "Captured on 2026-11-04 in a real browser session (the project's orchestrator Claude session, browser automation on Tom's machine), because the wiki challenges server-side clients (22-CONTEXT D-23). Tom to confirm this capture method; a by-hand re-capture can replace these files." The importer still never fetches the wiki or works around the challenge (D-13). These are static test fixtures.
- **Files modified:** `html/modules/custom/localnodes_import/tests/fixtures/mediawiki/README.md`
- **Verification:** each file was checked with jq. The revids, license URL, generator (MediaWiki 1.43.11) and API path all match the capture note. `grep -c 'Captured by Tom Cox' README.md` gives 0.
- **Committed in:** f84f06f

---

**Total deviations:** 2 (1 Rule 1 bug in the verify command, 1 provenance correction)
**Impact on plan:** Neither deviation widens the scope. The first makes the private-path check correct. The second keeps the provenance record accurate and leaves one open item for Tom to confirm.

## Issues Encountered

- The ledger range `66a945c..f84f06f` has 11 commits, but only 2 belong to this plan. The other 9 came from concurrent Phase 19 and 22-01 sessions on main. Both counts are in the frontmatter.
- The estimate was 35k tokens; the actual is about 61.6k. Almost all of the difference is third-party page HTML in the fixtures, not authored code.

## User Setup Required

None. mkcert was installed during Task 1.

**Open for Tom:** confirm that capture by browser automation is acceptable for the D-23 fixtures, or re-save the seven files by hand (same names, same folder). Separately, the optional allowlist request to the P2P Foundation for the importer's User-Agent is still Tom's to send (D-23).

## Next Phase Readiness

- HTTPS and private:// are ready, so later 22-xx plans can run Functional tests, the Playwright axe suite, the live check and the walkthrough.
- Plan 22-18 can build the MediaWiki importer path against these fixtures. It must treat their HTML as untrusted and sanitise it (T-22-03).
- The live P2P run is still deferred to Phase 24's demo (D-23).

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-04*

## Self-Check: PASSED

All 9 key files exist; commits 9e592ab and f84f06f are ancestors of HEAD; plan verification re-run (https 200, PRIVATE_OK via file_system service, six JSON fixtures parse, README CC BY-SA 4.0 count 8, generator tag present).
