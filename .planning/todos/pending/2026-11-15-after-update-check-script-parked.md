# The after-update check script is parked: two HIGH and one MEDIUM open

**Gate:** launch gate. The public updates page tells operators to check a site by hand; the script does not go public until no HIGH is open.

**Filed:** 2026-11-15; ruled by the orchestrator (ORCH ANSWER 01:43): the fix rounds are spent, no further round now.

**Where it is:** `scripts/ops/after-update-check.sh` and its helpers on branch `updates-routine` (head `814a7a75`; the script's last commits are `c79788b7`, `8c1e84df`, `27b0fb3a`). The page went out separately on `updates-page` without it. Confirm read: `/home/dev/orch/p3b-codex.md` (copy at `/home/dev/executor-runs/22.2/updates/codex-p3-r3-confirm.txt`); earlier reads `codex-p3-r3.txt` and before in the same folder.

**Open:**
1. **HIGH: tracker counts can stand in for the wrong entities.** `search-indexes.php:61-65` counts rows for the index and datasource without matching them to the selected entities. An index moved from bundle `page` to `post` with Search API's tracking tasks still pending keeps one `page` row while the one `post` has none: both counts are 1, PASS. No translations needed. (This replaces the earlier note that only translation rows could hide a missing row.) Proposed: compare the eligible entity ids with the tracker item ids (the part of `item_id` before `:langcode`), ignore rows of other entities, and FAIL while tracking tasks for the index are pending. Add this single-language case as a regression.
2. **HIGH: the page probes can run cron.** `after-update-check.sh:151-155`. With Automated Cron on and overdue, a GET runs cron after the response, which writes queues and state, against the script's stated contract. Proposed: preflight Automated Cron's configuration and print a fixed-code SKIP for the HTTP checks when it is on (or use a request mode that suppresses it). Never change the configuration to run the check.
3. **MEDIUM: tracking exclusions give a false `tracker-short`.** `search-indexes.php:48-65` treats every entity in a selected bundle as needing a row. Entities saved with `search_api_skip_tracking`, and datasource language exclusions, are left out by Search API on purpose. Proposed: count the datasource's eligible population including its language policy and supported exclusions; where eligibility cannot be established without running tracking discovery, print a fixed `unsupported-policy` SKIP. Add exclusion regressions.

Also unverified by the reader: behaviour against the pinned Search API version on a running site.

**Done when:** the three are fixed with RED-first tests, a confirm read has no HIGH, and the page gains the script section back (its text is in `updates-routine`'s `docs/hosting/UPDATES.md`, section 4).
