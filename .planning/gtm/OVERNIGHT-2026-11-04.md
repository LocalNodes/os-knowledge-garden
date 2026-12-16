# Overnight log, 2026-11-04

Tom approved four items before bed (02:20 local):

1. **Phase 19 to its human gates.** After the round-2 reviews land: `/gsd-plan-phase 19 --reviews`, then `/gsd-execute-phase 19`. Local only (DDEV, code, tests, local commits). It stops at human gates (WaaP SDK legitimacy, Reown project ID, the drupal.org release). No push, no release.
2. **Merge #26 if Codex gives a clean MERGE.** Then Phase 20 continues through staging on the PHP 8.3.36 image. If Codex asks for fixes, leave #26 for Tom.
3. **Phase 22 autonomously** (`/gsd-autonomous --only 22`) in a new pane.
4. **Bring Cascadia back** after staging verifies PHP 8.3.36 or newer, then smoke-check it.

Not approved (still Tom's): the Coolify 4.1.3 patch (no server access from here), any drupal.org release, any Stripe, Vercel, Graph Studio or WaaP account action, and full `/gsd-autonomous`.

## State at 02:20

- Cascadia: stopped (PHP 8.3.31, PHP2Shell). PR #27 merged as `0f69209`; image `0f69209` and `latest` have `PHP_VERSION=8.3.36` (registry config, built 09:06 UTC).
- PR #26: Codex review running.
- Phase 19: round-2 cross-AI review running (Codex found 4 new HIGH issues; Antigravity being re-run).
- Phase 20: waiting on the #26 merge.

## Events

<!-- appended overnight -->
- 02:18 Phase 22 started: `/gsd-autonomous --only 22` in pane w1:p18 (agent auto22).
- 02:3x First Codex review of #26 produced nothing: it hung reading stdin until the 15-minute timeout (exit 124), because my command left stdin open. Re-run with `< /dev/null`.
- 02:5x Codex re-run on #26 finished. Verdict: **MERGE WITH FIXES**, so #26 was NOT merged (Tom's rule), and Phase 20 and Cascadia stay paused. Full review: `.planning/workstreams/v4/phases/20-production-baseline/PR26-CODEX-REVIEW.md`. Findings:
  - **P1:** existing script injection (`site_name` and others pasted into shell at lines 182, 197 and 310) could print the new random password, encoded so masking misses it. The bug predates #26, but it undoes #26's secrecy claim. Fix: pass inputs via `env`, build JSON with `jq --arg`, write the summary with `printf`.
  - **P1:** `update_env` returns success even when both PATCH and POST fail (reproduced with mocked 503s). A requested pin can silently deploy `latest`, and a failed password write leaves the compose default `admin`. Fix: fail on unsuccessful writes, retry conflicts, verify the saved values before deploy.
  - **P2:** `image_tag` is validated only after the Coolify app is created, so a bad tag leaves an orphan app that blocks retrying the same subdomain. Fix: validate up front.
  - Fine: new-input handling, mask ordering, operator retrieval of the password from the Coolify env, compose `${IMAGE_TAG:-latest}`, and POST `/deploy` on Coolify 4.1.
- 02:30 Phase 22 discuss, area 1/4 (design contract DES-01): accepted the recommended answers on Tom's autonomous-22 approval. (1) One milestone-wide 22-UI-SPEC.md covering every v4.0 screen, with full detail for import only. (2) Keep the socialblue theme, with shared design tokens for Drupal and the Nuxt app; no new theme. (3) Plain, warm wording that says "you" and "community", with no crypto or Drupal jargon. (4) axe-core with zero serious or critical issues, plus recorded keyboard and VoiceOver passes; **Tom is the unaided import tester**, and the pilot organizer repeats it at the rung 1 gate. Review in 22-CONTEXT.md.
- 02:36 Phase 22 discuss, area 2/4 (what an import creates): accepted the recommendations. One Group Topic per file or web page, so each citation points to one real page. Stewards and site managers import through a new Group permission and an "Import" tab (upload files, or paste addresses). Visibility is chosen per import, with files defaulting to Group members only and web pages to public. Code lives in a new `localnodes_import` module.
- 02:37 Phase 19 asked how future Antigravity reviews should read temp folders (its read rules only match whole directories). Answered "Leave as is": no broad TMPDIR grant, and a one-off rule per run. Tom's choice if he prefers a dedicated review temp dir.
- 02:37 Phase 22 discuss, area 3/4 (files and web pages): accepted the recommendations. Files are picked once and sent one per request with per-file progress (server caps: 20 files, 64 MB per request). A progress bar, then a per-file report, then background indexing with an "N of M searchable" count; scanned PDFs are imported but marked "not searchable". Wiki pages come through the wiki API, other sites through a main-content extractor, http(s) only. Source, license and attribution fields, with the license chosen per import.
- 02:38 Phase 22 discuss, area 4/4 (permission-aware cited answers): accepted. Answers cite only the asker's Group's content that they may see; the server works out real memberships and never trusts the browser's Group ID; posts and comments are filtered by Group and visibility, then Drupal's "can view?" check runs on every result; the server rewrites citations into continuous [1], [2], [3] with real links; tests are written first, plus one live check on DDEV or staging.
- 02:38 Phase 19 round-2 review committed (110a5d3; Codex + Antigravity). Sent /clear, then `/gsd-plan-phase 19 --reviews` to fold round 2 into the plans. The review settings it added to .planning/config.json are left uncommitted (that file also holds Tom's two earlier keys).
- 03:28 Phase 19 replanned with the round-2 reviews: 13 plans, commit 75e71c9, new threat IDs T-19-42 to T-19-53. PHP on Tom's Mac won't start (a missing library), so the plans run their PHP checks inside DDEV.
- 03:29 Phase 19 execution started (`/gsd-execute-phase 19`) after a note restating Tom's limits: local only; no push, no drupal.org tag or release, no production or Coolify changes; stop at human gates and record them.
- 03:48 Phase 19 plan 19-02 recorded its human gates (WaaP SDK legitimacy, Reown project ID) for Tom (855afe4) and continued. Phase 22 generated AI-SPEC.md (c46f11a).
- 03:59 Phase 22 UI-SPEC, three visual choices: took all three recommendations. (1) **Brand colour teal #0f766e** (5.47:1 contrast). Open Social's stock blue #29abe2 fails WCAG AA against white (2.62:1, links 2.36:1), and teal matches the onboarding app; it replaces all 15 socialblue scheme values. The alternative was a darker blue, #176c93 (5.83:1). (2) The onboarding marketing page stays dark, and the task pages are forced light. (3) Corner radius is 6px for controls and 8px for cards, shared across both products. All reversible through the design tokens; Tom may prefer the blue.
- 04:06 Phase 22 UI-SPEC approved (7/7 checks). Two open planner assumptions: I chose AGAINST the "less to build" recommendations, citing Tom's done-right rule. (1) **Keep an import log**: each run's per-file report is stored, with a "Past imports" list, so a steward who closes the tab can still see what failed. (2) **Add paging** to the search-status "waiting / can't be searched" lists, instead of first-50 plus "and N more".
- 04:19 Phase 19 plan 19-01 complete. The **red replay run is recorded** (cc55e56): the replay test fails on current siwe_login 1.0.x, which is the "fails before the fix" half of the rung 1 judge. The 1.0.x delta over beta4 was reviewed (fded365), and the gate notes for Tom were updated (17f7318). Phase 22's UI-SPEC was committed (938d5dd) and its research is running.
- 04:43 Phase 22 research found that the **P2P Foundation wiki returns a Cloudflare 403 to an honest importer User-Agent**, so success criterion 2 can't run live against it today. (My earlier fetches got through only because they used a browser-like User-Agent; the importer must not disguise itself.) Chose "fixtures now, outreach in parallel": the importer is proven against browser-saved copies of the five pages plus a live run on another MediaWiki, the live P2P run moves to Phase 24's demo, and the UI shows a clear "this site blocks automated imports" message. Bulk imports post one summary activity item per run, with per-Topic activity and notifications suppressed (recommended).
- 04:49 Phase 19 plan 19-03 complete (strict EIP-4361 core: parser, serializer, signature verifier, pinned spruceid vectors). One open broken-window item (.planning/WINDOWS.md #1): the literal `ddev exec vendor/bin/phpunit` check didn't run because **DDEV only half-started (mkcert missing)**; the unit tests ran through `repos/run-phpunit.sh` instead. Phase 22 research and its validation strategy are committed (70493e0, 374945c, 2ccb028), and planning has started.
- 05:19 Phase 19 plan 19-04 complete: nonce bound to session and address, signed fields validated once. **The green replay run is recorded** (3e6f6c7), so both halves of the rung 1 replay judge now exist (red at cc55e56, green at 3e6f6c7). Three more open window items: WINDOWS.md #2 (19-04's `ddev exec` checks ran through run-phpunit.sh instead), #3 (the `ddev drush` parity check was replaced by a script that printed PARITY_OK), and #4 (**human check:** MetaMask login through the SIWE button on the DDEV site, which needs the DDEV router and a browser wallet).
- 05:49 Phase 19 plan 19-05 complete: contract wallets now fail closed with a clear message, plus error hygiene (347628c), and per-instance SIWE expected_uri, chain_id and chain_rpc_url overrides (f87dcc4), in line with CHAIN-04's network-agnostic rule. Phase 22 is still planning.
- ~05:55 Phase 19 plan 19-06 complete: bare-address logins refused, onboarding only accepts verified addresses, and the D-12 linking race fixed (f95d0ed).
- 06:07 Phase 22 planned: 30 plans in 11 waves (3d4aacc); the checker passed on its 2nd iteration, with KNOW-01 to 04 and DES-01 and all 24 decisions covered. Execution is **blocked on mkcert** (DDEV won't start). The Phase 22 session left `mkcert -install` to Tom because it changes the Mac trust store. It will run plans one at a time (wave 2 has 7 plans sharing one DB, too much for 8 GB). Upcoming human stops: saving the 5 P2P pages from a browser, approving new packages (22-03, 22-11), and possibly a .doc question (22-04).

## FOR TOM (morning), in priority order

1. **Coolify 4.1.3 patch:** blocks nothing in the code, but the server is exposed (Coolify's PHP has PHP2Shell plus the Sentinel CVE). Answer: run the sha-checked one-liner from the chat.
2. **mkcert (first for building):** blocks Phase 22 execution entirely, plus Phase 19's `ddev exec` and drush checks (WINDOWS.md #1-#3). Answer: in the Phase 22 pane, run `! brew install mkcert nss` then `! mkcert -install && ddev start` (macOS will ask for your password).
3. **#26 fixes:** blocks Phase 20 (20-02 onward) and bringing Cascadia back. Answer: have the Phase 20 session fix Codex's three findings in #26, or merge as is?
4. **Phase 19 WaaP gates:** recorded in 855afe4 (19-02). They block WaaP login work. Answer: confirm the WaaP SDK source is legitimate and provide a Reown project ID.
5. **P2P Foundation wiki access:** blocks the live P2P import (Phase 22 criterion 2, the Phase 24 demo). Answers needed: (a) save the five pages' `action=parse` JSON in a browser as test fixtures (Phase 22 will say exactly which), and (b) ask P2P Foundation to allow the LocalNodes importer's User-Agent. That's Tom's outreach; nobody has contacted them.
6. **MetaMask login check (WINDOWS.md #4):** a human check for 19-04. Answer: once DDEV is fully up, log in with MetaMask through the SIWE button on the local site and confirm it works.
7. **Brand colour:** Phase 22 chose teal #0f766e because the stock blue fails WCAG AA. Blocks nothing. Answer: keep teal or switch to darker blue #176c93.
8. **Cascadia:** stopped and stays stopped until staging verifies the PHP 8.3.36 image, which waits on #26. Answer: none, once #26 lands.
9. **Phase 19 overnight result:** 6 of 13 plans done locally (19-01, 03, 04, 05, 06, 13). The siwe_login replay bug is fixed and the suite passes (230 tests). Nothing was pushed. The rest waits on the two WaaP gates; the full write-up and the facts are in `.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-WAITING-FOR-TOM.md`. Answers: `approved 2.4.2` (the only non-staging version; publisher checks out, but there's no licence and no provenance attestation), plus a Reown project ID or `skip-wallet`. Then re-run `/gsd-execute-phase 19`.

**Smaller calls (none blocks anything), from the Phase 19 summary:**
- One onboarding edge case is still open: a brand-new account could end up with an email another account claimed moments earlier.
- The email that links a wallet to an existing account still says "complete your registration".
- Two CDN-loaded wallet scripts can't carry integrity hashes; 19-07 will ask whether to accept that.
- All 32 siwe_login clone commits carry Claude attribution lines. Strip them before any drupal.org push if you don't want them there.
- OrbStack and the DDEV containers are still running. `orb stop` frees memory, but you'll need them for mkcert and Phase 22 anyway.
