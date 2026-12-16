# Phase 22.2 resume history (moved out of .continue-here.md on 2026-11-12)

Older resume points, newest first. The live file is `.continue-here.md`.

# Phase 22.2 resume point: DEMO FEATURES READY posted; next the backup/export fix round (2026-11-12 04:25 MST)

This section is current. Everything below it is history.

- Hub branch `demo-features` @ `cca634d8` posted READY with Jobs 2 and 3 (see `22.2-ORCH-LIVE.md`). It waits for the merge, plus a ruling on whether Job 1 waits for messages to go public.
- Order from the orchestrator: (1) the backup and export fix round, branch `fix/backup-export-publish` from hub main, local only, nine items in the 03:50 entry; read `~/orch/okg-s2-gate-codex.md` on the desktop first; post SLICE FIX READY. (2) Job 5, the `willow_demo` module (04:15 entry): post the WILLOW DEMO PLAN, build the skeleton and the entrypoint case (prefix `willow`), with no story until `.planning/gtm/package/demo/WILLOW-HOUSE-DEMO-CONTENT.md` lands; the source of truth is `app/data/home-demo.json` in `~/Code/localnodes/localnodes-onboarding` (read only). (3) Job 4, the organizer pin, on its own branch.
- Todos: the non-English inbox title; the newsletter answers.
- The terms sentence (below) still waits for the next terms touch and is not published.
- The dev site has `localnodes_demo` enabled with content loaded.
- `.planning/config.json` stays uncommitted. `ARCHIVE-22.2-ORCH-LIVE.md` is untracked.

# Phase 22.2 resume point: Job 1 DEMO FEATURES in progress (2026-11-12 03:20 MST)

This section is current. Everything below it is history.

- MESSAGES merged into hub main (`e77bb080`). Local `private-messages` deleted. Working on branch `demo-features` from `e77bb080`.
- Work order: the orchestrator's 03:45 entry in `22.2-ORCH-LIVE.md`. Job 1 is demo features (month-anchored events, a quick poll with answers, a message thread, a welcome post in each demo group). Job 2 is three todos. Job 3 is a one-page newsletter plan. Post at each job.
- Pin question posted at 03:20. Default: the welcome post is the newest item at install, and the "what to try" lines also go in the group About text.
- **Terms sentence, to add on the next terms touch and NOT publish until the role-narrowing fix lands:** "Only the people in a conversation can open it on the site; site managers and administrators cannot. The company that hosts the site has access to the database where messages are stored." (Founder ruling 2026-11-12: narrow roles instead of saying more; no "and does not".) Messages stay off the public repo until then.

# Phase 22.2 resume point: MESSAGES posted READY; waiting for the merge (2026-11-12 03:00 MST)

This section is current. Everything below it is history.

- Hub branch `private-messages` @ `331ce39b` (on `4fad9c66`), posted MESSAGES READY in `22.2-ORCH-LIVE.md`. Codex read 1: FIX (HIGH bulk-delete pages, MEDIUM blocker could still write, LOW inbox title on non-English sites); fix round 1 `331ce39b`; Codex re-read: MERGE. One fix round used. The LOW is a todo.
- Commits: `2e844988` contrib patch (new message kept its recipient) plus draft issue; `034b15bd` the feature; `331ce39b` the fixes.
- Todos reported, not done: hollow mail assertion in `QuickPollAccessTest` (core getMails() never sees symfony_mailer mail); profile "Leave a message" stream box beside private messaging; LOW inbox-title override applies on non-English sites; terms sentence not written (sitemanager holds `administer users`; proposed wording in the post).
- Clean-up done: fictional `cal_manager` (uid 5) deleted; scratchpad emptied; simpletest browser_output emptied. Fictional uid 2-4 and thread re-seeding stay (shared dev data).
- After the merge: switch the main checkout back to `main`, delete local branch `private-messages`.
- `.planning/config.json` stays uncommitted. Messages go to the untracked, append-only `22.2-ORCH-LIVE.md`.

# Phase 22.2 resume point: MESSAGES (private messages, level 2) starting (2026-11-12 00:15 MST)

This section is current. Everything below it is history.

- Merged to hub main: poll address (`2e685304`), egress guard (`be7bee9f`), backup fix (`63e488b2`).
- Job, in the orchestrator's 00:06 entry in `22.2-ORCH-LIVE.md`: build level 2 of `.planning/todos/pending/2026-11-11-private-messages-kept-private.md` and nothing of level 3. Seven asks:
  1. no role holds `administer private messages`; a test that each role is refused another pair's thread;
  2. messages stay out of search and the AI index; a test;
  3. messages stay out of SiteExporter and the library export; a test;
  4. notice mail names the sender only, and the base module's own mail is off;
  5. blocking in active mode; a self opt-out only if the module has one without a patch;
  6. the terms sentence, if 1 to 4 are proven;
  7. plain labels, readable at phone width.
  Also say whether the nightly backup holds messages (it should, encrypted). One Codex read, at most two fix rounds. Look at it in a browser as two members, a site manager and signed out. Post "MESSAGES READY".
- Branch: `private-messages` from origin/main (not created yet). Fresh installs only: no update hook, no entrypoint change.
- `.planning/config.json` stays uncommitted. Messages go to the untracked, append-only `22.2-ORCH-LIVE.md`.

# Phase 22.2 resume point: POLL ADDRESS posted READY; waiting for the merge (2026-11-12 00:05 MST)

This section is current. Everything below it is history.

- Merged to hub main on 11-11: backup fix (`63e488b2`), egress guard (`be7bee9f`).
- `poll-address` @ `01869572` is posted READY:
  - Codex read FIX (stale terms hash pin), fixed; one fix round used;
  - QuickPollAccessTest OK (7, 154), SiteTermsTest OK (14, 111).
  It waits for the orchestrator's merge.
- The main checkout is back on `main`. The `poll-address` worktree is `scratchpad/pa`; remove it, and the local branch, after the merge.
- Clean-up done on 11-12: scratchpad leftovers, the container's temp files and simpletest browser_output. What remains: `scratchpad/pa` and `scratchpad/codex-pa.txt`, both until the merge.
- `.planning/config.json` stays uncommitted. Messages go to the untracked, append-only `22.2-ORCH-LIVE.md`.

# Phase 22.2 resume point: backup fix posted READY (63e488b2, Codex MERGE); now the CI egress guard on branch egress-guard (2026-11-11)

This section is current. Everything below it is history.

- Merged to hub main since the last note: calendar and quick polls (`fc5d5b49`, lock regenerated in `64e2317c`).
- **In flight:** hub branch `backup-drain-fix` (rebased on `c8070bf7`, head `a030ec56`; the main checkout sits detached at `1d7b9f31`, the same code before the squash), worktree `/tmp/claude-1001/-home-dev-Code-localnodes-fresh3-p222/cf9a7551-8f22-4de2-990c-6a0e2cd443f4/scratchpad/bk`. It answers Codex's four backup findings: web requests hold a shared lock on `<private>/.localnodes/request.lock` and backup/restore wait for it; logs carry only our own fixed messages; restore-site.sh keeps stderr off the terminal; failure advice is step-aware. Tests: shell 86 pass; BackupPauseTest 9, BackupCommandTest 12, BackupCaptureTest 1, all OK (web mode). Codex review round 1 running (output `scratchpad/codex-backup.txt`). At most two fix rounds, then post "BACKUP FIX READY" in the live file.
- Not changed: `SiteExportCommands.php:45` still prints the exporter's message to the organizer at the terminal (it names the page to fix).
- **Next terms touch:** add under "What this site keeps" that a quick-poll answer is stored with the member's account and the internet address they answered from. Correction to the asked wording: no page shows members who answered what (poll 1.6 has no votes list; members see totals), but the record is in the database, so exports and backups carry it. The poll module has no setting to stop storing the address (`PollViewForm::save()` always writes `getClientIp()`); the smallest way would be our own submit handler blanking `hostname` for signed-in answers (the address is only used to stop repeat answers from signed-out visitors).
- **After that:** the CI AI egress guard (`scripts/ci/ai-egress-guard.sh`, "341 attempted AI request(s)", loopback 443): explain what it matches, narrow it or add a diagnostic line, one Codex read, post "EGRESS GUARD READY". Branch from hub main.
- Clean-up owed: the main checkout is detached at the fix (put it back on a branch); remove worktree `bk` and branch `backup-drain-fix` after merge; scratchpad leftovers; container `/tmp/s`, `/tmp/poll-lock.php`, `/tmp/poll-idle.txt`.
- Standing: messages go to the untracked, append-only `22.2-ORCH-LIVE.md` (never `git add`, `git clean` or `git stash -u` it). `.planning/config.json` stays uncommitted. Every wait watches its own process or file and has a time limit.

# Phase 22.2 resume point: clean stop, nothing queued (2026-11-11 18:10 MST)

This section is current. Everything below it is history.

- Merged to hub main today: gate A (`005dfa1a`), terms wording (`4726989b`), smart_trim 2.2.2 (`d52ef78a`), export-library (`75e66a2f`), nightly backup (`451fb0a8`), wallet sentence in the terms (`terms-wallet-address` @ `755fbb4a`).
- Nightly backup: host steps `22.2-BACKUP-HOST-STEPS.md`, local drill `22.2-BACKUP-DRILL-LOCAL.md`, launch-gate todo `.planning/todos/pending/2026-11-11-backup-launch-gate.md`. The hosted drill is the orchestrator's, after Tom chooses the storage company (Hetzner or Cloudflare R2). Its three notes are in the drill doc: the provider must return `AbortIncompleteMultipartUpload`; start the first run through the systemd service; confirm the provider's deletion timing.
- The local drill is cleaned up: no drill containers, volumes, images or scratch files are left.
- The hub branch `nightly-backup` is merged but not deleted. The permission check refused the delete, so it's on Tom's list.
- Messages go to the untracked, append-only `22.2-ORCH-LIVE.md` (excluded in `.git/info/exclude`; never `git add` it, never `git clean` or `git stash -u` without copying it out). Take entry times from `date`; the live file's clock is the desktop's.
- `.planning/config.json` is modified in this clone and stays uncommitted.
- Next: nothing queued. Wait for the orchestrator's next item.

# Phase 22.2 resume point: nightly backup plan waiting for the orchestrator's yes (2026-11-11)

Everything below the first section is history.

- Merged to hub main: gate A (`005dfa1a`), terms wording (`4726989b`), smart_trim 2.2.2 (`d52ef78a`), export-library with main merged in (`75e66a2f`).
- Messages go to the untracked, append-only `22.2-ORCH-LIVE.md` (excluded in `.git/info/exclude`; never `git add` it, never `git clean` or `git stash -u` without copying it out).
- Branch `nightly-backup` from `export-library` `5acd7180`. Plan: `22.2-BACKUP-PLAN.md`. Codex r1 REVISE (8, all taken), r2 REVISE (4, all taken); rounds used up. Posted "BACKUP PLAN READY"; **build only after the orchestrator's yes.**
- Storage company not chosen (Hetzner or Cloudflare R2): keep it a setting, prove the round trip on a `dir:` target, create no account or bucket.
- After the backup: the wallet clause in the terms' "What this site keeps" bullet when `localnodes_web3` is on (ruling 1, 14:58), tested on and off.

# Phase 22.2 resume point: export Part 2 reported for merge; next the two pilot gates, then the export-button plan (2026-11-11)

Everything below the first section is history.

- Part 2 (library/) is on hub branch `export-library` at `dc8f506f`, reported in the inbox ("export Part 2 (library/) ready for your merge"). Codex diff review: r1 REVISE (fixed), r2 FIX (fixed in `dc8f506f`, fix rounds used up). Do not merge it yourself.
- **Next, gate A:** can a provider failure write a member's words to a log? Force a failure for the assistant answer, the overview and indexing on save, with canary strings in a question and in a members-only page; search watchdog, the PHP error log and the container logs. Write the evidence in the phase folder; a leak means a plan with a Codex review.
- **Gate B:** the terms line `localnodes-site-terms.html.twig:50`, test `SiteTermsTest.php:69`. Source read: saving a topic, event, post or comment (index_directly; long pages finish on cron, cron_limit 8) sends its rendered text and attached files' text to the embedding model (`gemini-embedding-2`); the vectors stay in the site's own Qdrant; indexing calls no chat model (ai_search EmbeddingBase only calls embeddings()). Still to do: read the paid Gemini API terms page, note its address and date in the todo, word the line, keep "Draft for review", put the old and new sentences in the inbox.
- Then the export-button plan (plan only, with Codex).

# Phase 22.2 resume point: export branch ready for the orchestrator's merge; Part 2 waits for that merge (2026-11-11)

Everything below the first section is history.

## Export and restore job

- Branch `export-restore` on the hub, rebased onto main `7e05badc` (check 5 commit `6bfb73c9`). Both rulings done, check 5 passes, localhost fix in. The inbox entry "export rulings done; check 5 passes" asks the orchestrator to merge. Do not merge it yourself.
- Launch-gate todos from this job: `2026-11-11-export-error-messages-launch-gate.md` (Codex's two findings on the stderr fix) and `2026-11-11-export-keyed-rpc-url-launch-gate.md`.
- **Next, only after the merge is on hub main: Part 2**, the library as Markdown in the archive. Write it as its own small plan first, with the usual Codex gate; then wire a library writer into `SiteExporter::export()`'s `$library` callable. Note: the old RESTORE.md template listed `library/` while the archive had none; the current template does not list it, so Part 2 adds it back with the folder.
- The billing work below keeps its place. It waits until Tom says the Gemini key is back.

# Phase 22.2 resume point: no-live-call work DONE; next is the free-quota Q1 plus U1-U3 run after 08:00 UTC 2026-11-12, or the billed runs (2026-11-11 12:20 UTC)


## State at 2026-11-11 12:20 UTC

- **22.2-17:** done, Codex MERGE.
- **Quick task 3 (Juniper fixes):** done, Codex MERGE, on hub branch `quick/juniper-fixes`. It is NOT on main. It reaches main only together with `pkg/juniper-house`, after the 18-question bar is met. Summary: `.planning/quick/3-juniper-house-fixes/3-SUMMARY.md` on that branch.
- **22.2-18:** partial, on hub main.
  - Code commits `a7e73b5a`..`1455a201`. Codex fix rounds: `ee0b2f1f`, `7dc400e3`, `0ae6694e`, `c76fa6e5`.
  - Summary `06979ec1`, plus Codex rounds and the known gap in `f79de944`.
  - Codex round 3 left one MEDIUM. It is accepted as LOW (Q-1111-L (b)), with todo `2026-11-11-rawtextcheck-inline-tags-split-words.md`. No further Codex run on 22.2-18.
  - **OWED (needs billing):** the eval build, the live smoke RQ-01/05/18 and the planted E2 run.
- **Pilot-sheet checks:** `22.2-PILOT-SHEET-CHECKS.md` (`f011bf15`) is on the hub, and reported in the inbox.
- **Free Gemini quota:** today's is spent. The free key resets about 08:00 UTC on 2026-11-12.

## Next steps, in order

1. **Check billing first.** Read the inbox for word that Tom reopened `localnodes-ai-test` billing.
2. **If billing is still closed, after 08:00 UTC 2026-11-12:** one day's free quota on Q1 plus U1-U3 (Q-1111-K).
   - Check out `quick/juniper-fixes` in this lane. It carries the Q1 fix, the passwords and the Juniper content.
   - Fresh-install the site the way the entrypoint does, with Boulder plus Juniper loaded and indexed. No `config:set`, no cim. The Q1 fix is in code (`PermissionAwareRagTool::NO_RESULTS`), so no config change is needed.
   - Confirm 13 Juniper members (12 plus `boulder_visitor`).
   - Run Q1 with `QA_DEBUG=1`: `FROM=0 TO=0 .planning/quick/2-load-check-juniper-house-demo/run_chat_questions.sh`.
   - Run U1-U3: `FROM=15 TO=17` with the same script.
   - Record the results in the quick-3 SUMMARY on that branch, push the branch, report in the inbox, post READY FOR FRESH SESSION and stop.
3. **When billing is back:**
   - Run the full 18 (`FROM=0 TO=17`) against the bar: 13 of 15 correct with the right document cited, 3 of 3 "library does not say", and no raw tool or internal text.
   - If the bar is met, merge `pkg/juniper-house` and quick-3 to main and report.
   - Then finish 22.2-18's owed half (Task 3a steps 2 to 4 of `22.2-18-PLAN.md`), keeping the paid tier on.
4. **Leave alone:**
   - Group 12 "Import Test" and `import_tester` from quick-2 are still on the current site. A fresh install removes them.
   - The current site is the quick-2 load, which still has the old name-equals-password accounts.

## Earlier: Phase 22.2 resume point: 22.2-17 DONE (Codex MERGE); Juniper quick task next (2026-11-11)

Everything below the first section is history. It adds the orchestrator's answer to Q-1111-J (inbox, 2026-11-11).

## Update after Q-1111-K (orchestrator, 2026-11-11)

- **22.2-17 done:** commits `58f6ebb8`..`599566e4`, summary `bd5fe6e6`, Codex round 1 MERGE with no findings (`/home/dev/executor-runs/22.2/22.2-17-codex.txt`, session `01a1ca15-e7f0-7a30-9cdd-f78ad0faa903`, reuse it for 22.2-18's incremental review). Closing commit reported in the inbox.
- **There is no paid key.** The lane key and fresh3-desk's are the same `localnodes-ai-test` key, and its billing account is closed; Tom is asked to reopen it. When he does, the same key becomes paid in place: no swap. Step 3 below is replaced by:
  - Do everything that needs no live call: the Juniper quick task (Q1 replay test, password fix, member count), then 22.2-18 up to its live smoke.
  - Do not spend the free 20 calls on partial runs. If billing is still closed when that is done, use one day's free quota on Q1 (after its fix) plus the three "library does not say" questions, record them, post READY FOR FRESH SESSION and stop. The full 18 and 22.2-18's smoke wait for billing; when it is back the paid tier stays through 22.2-18's smoke.
- `run_chat_questions.sh` switches user inside drush (`account_switcher`, `boulder_visitor`), no password sign-in, so the password fix does not break it.
- Open Social's `DemoUser::createContent()` sets the password to the account name (`html/profiles/contrib/social/modules/custom/social_demo/src/DemoUser.php:130`); our `BoulderUser` / `PortlandUser` / localnodes user plugins extend it.
- `roadmap update-plan-progress 22.2` returns `missing_phase_details`; left as is.

## State

- **Lane main settled.** Local main now equals hub main (`3f484515` plus this note). The old local main, with the Juniper merge, is kept as the local branch `lane-main-juniper-backup`. Its Juniper commits are all on hub branch `quick/juniper-house-check` (head `1b9b005a`). `pkg/juniper-house` stays off main until the 18-question bar is met.
- The site still holds the Juniper House content loaded from that branch. The working tree on main does not have the Juniper files.

## Order (orchestrator, 2026-11-11)

1. Execute 22.2-17 (`/gsd-execute-phase 22.2 --gaps-only`, sonnet executors), then one Codex pass (stdin closed, at most 2 fix rounds, verdict in `/home/dev/executor-runs/22.2/22.2-17-codex.txt`). Push and report.
2. Three Juniper fixes as **one GSD quick task**, on a branch from `quick/juniper-house-check` (not on main):
   1. **Q1 NO_RELEVANT_CONTENT with the right sources in hand** (PILOT, the demo's headline question). Test the hypothesis first (the empty comments search plus prompt rule 8) with a failing test or a recorded run. Fix it at the source (prompt config in `config/install`, or the tool result wording), never by special-casing the question.
   2. **Demo passwords** (PILOT). Every seeded account except `boulder_visitor` gets a random password at load time, in the demo module's load path. Not in the entrypoint, not in any file. `boulder_visitor` keeps a published password and stays a plain member of Juniper House only. Check whether the other demo modules (portland_demo, localnodes_demo) have the same password-equals-username pattern, apply the same fix, and say so.
   3. **`boulder_visitor`** is approved as built. Either change DEMO-QA's "exactly twelve members" to twelve plus the visitor, or keep the visitor out of the member count the assistant sees. Pick whichever keeps the Q&A answers true, and note the choice for the package lane.
3. **The 18-question run on the paid key.** Use the `localnodes-ai-test` project key (Tom opened billing 11-05), found where the Phase 22 answer test used it (this lane's DDEV env or the Phase 22 lane's). Put it in the lane's web container for this run only. Never print it, never commit it, put the free key back afterwards, raise no cap. If finding it means reading a guarded file, post where you looked in the inbox and the orchestrator places it. Run `FROM=0 TO=17 .planning/quick/2-load-check-juniper-house-demo/run_chat_questions.sh` and score it against the bar (13 of 15 correct with the right document cited, 3 of 3 "the library does not say", no raw tool or internal text). Meeting the bar means merging `pkg/juniper-house` (with the quick-task summary) to hub main and saying so in the inbox.
4. Execute 22.2-18.

## Lane notes for steps 2 and 3

- The quick-task branch needs the Juniper content, the 22.2-17 fix and the Q1 fix in one tree: branch from `quick/juniper-house-check`, then merge main into it once 22.2-17 has landed.
- A Q1 fix in `config/install` only reaches the site on a fresh install. Before the 18 questions, reinstall fresh (empty Solr first), load the Boulder content with Juniper, and index. Never `config:set`.
- Check how `run_chat_questions.sh` signs in. If it relies on password equals username for a seeded member, the password fix breaks it; switch it to `boulder_visitor` or a one-time login link.
- Chat quota: the free key resets about 08:00 UTC on 2026-11-12, and the paid key is approved for the 18-question run only. Test the Q1 hypothesis from the recorded `chat_inputs[1]` (`dbg.jsonl`) with no live call where possible. Before any key swap, note where the free key is set (the location, never the value).

## Also from the answer

- **Launch-gate todos, dated, no work now:** the Boulder loader orders comments before posts (5 errors per load); gemini-3.8-flash timeouts and 503s (record the timings seen: 6 to 62 seconds per run; model choice is parked).
- **Q15** (retrieval misses the Bylaws): the orchestrator passes it to the package lane. It comes back as ranking only if their content change does not move it.

# Phase 22.2 resume point: READY FOR FRESH SESSION, plans 22.2-17/18 ready to execute (2026-11-11) (superseded the same day)

Everything below the first section is history.

## State

- Plans 22.2-17 and 22.2-18 are on hub main at `f78fc63a`, checked (0 blockers) and revised once. Neither has been executed. The fix design is in the section below, which is still accurate.
- **Lane main is not pushable as it stands.** Local main carries four quick-task commits (`4f8a4133` merging `pkg/juniper-house`, then `50989318`, `1702dee2` and `1b9b005a`). The orchestrator's spec holds that merge out of hub main until the Juniper bar is met, and the same commits are on hub branch `quick/juniper-house-check`. Before pushing main again, either get the orchestrator's go to merge, or move main back to hub main. The hard reset was refused in this session, so do it with the user's consent, or rebase the 22.2-17 work onto `origin/main` in a fresh branch.
- The inbox entry of 2026-11-11 ("Juniper House demo check") carries Q-1111-J, about a key for the 18 questions. Nothing in 22.2-17 waits on it.
- The lane's Gemini key is on the free tier (20 chat calls a day), not the paid key. The 22.2-18 live smoke needs chat calls, so budget them or wait for the answer to Q-1111-J.
- The site holds the Juniper House content, a throwaway group (gid 12) with `import_tester` and nodes 55-57, and `boulder_visitor` as a Juniper member.

## Next steps

1. Settle lane main as described above.
2. Run `/gsd-execute-phase 22.2 --gaps-only` with sonnet executors. Do 22.2-17 first, then one Codex pass (stdin closed, at most 2 fix rounds, verdict in `/home/dev/executor-runs/22.2/22.2-17-codex.txt`), then 22.2-18.
3. Report the closing commit in the inbox. The orchestrator ticks the launch gate.

# Phase 22.2 resume point: PLANNING GAP-CLOSURE PLAN 22.2-17 (2026-11-11, superseded the same day)

Everything below the first section is history.

## State

- **Lane:** `~/Code/localnodes/fresh3-p222`, branch `main`, HEAD `bd0ea86e` plus the commit carrying this note. Pushed to hub main and to `p222-later-waves`.
- **Verifier ran:** gaps_found, 6 of 7 (`22.2-VERIFICATION.md`, commit `6b35b80e`). The one gap is the empty_output fallback leak, a launch-gate item. WINDOWS 59 (S8) closed in `8ef0563f`. After the hub merge (`c214e960`) the localnodes_platform suite passed again (OK, 238).
- **Plan-phase `22.2 --gaps` is in progress.** The gates ran: no UI; context drift is a warning only; assumption delta is no-change; API coverage reuses `COVERAGE.md`; no schema gate; the spec-less probe is a visible skip; new threat IDs start at T-22.2-47. A gsd-planner (opus) is writing `22.2-17-PLAN.md`.
- **Fix design (decided with the advisor):** an identity-based guard. `SourceRegistry` holds the rewritten `ChatMessage` object. `CitationGuardAgentRunner` passes an output through only when the returned message is that same object (`===`). A new reason code for the chat-error exits is checked before the role checks, and the provider's error text is never logged. Option (a), overwriting end($history) inside the subscriber, is rejected.
- **Leak chain:** when the chat call throws, ai_agents dispatches the finished event on a throwaway empty message. The subscriber rewrites that dummy and marks the registry. AgentRunner returns end($history): a tool result, or the asker's own message when the first call fails. The guard trusted the boolean flag. The Gemini patch also changes roles in place (tool becomes user), which hid the leak from eval check E2.

## Exact next steps, in order

1. When the planner returns, run `check verify-command-paths 22.2 --raw` and `check verify-failure-directions 22.2 --raw`. Then run gsd-plan-checker on haiku, with at most 3 revision rounds. Then run the decision-coverage gate and `roadmap.annotate-dependencies 22.2`. Commit the PLAN and ROADMAP with explicit paths, then run `roadmap.update-plan-progress 22.2` only.
2. Execute with `/gsd-execute-phase 22.2 --gaps-only`, executors on sonnet. Orchestrator usage rule (2026-11-11): build-and-test loops go to sonnet executors with self-contained briefs, and this session keeps decisions, reviews and the inbox.
3. Run one Codex pass on the 22.2-17 diff with stdin closed, at most 2 fix rounds. Then push and report the closing commit in the inbox. The orchestrator ticks the launch gate and decides phase close.

## Model rule until the next session (orchestrator, 2026-11-11)

Give every GSD subagent an explicit model: sonnet for executors, researchers and verifiers; haiku for checkers and mappers; opus only for the planner, the debugger, or a money-path fix that really needs it (say so in the report).

# Phase 22.2 resume point: READY FOR FRESH SESSION (2026-11-11, superseded the same day)

The lane moves to a fresh session (orchestrator request: this session's context had grown too large). This section is complete. The older sections below are history.

## State

- **Lane:** `~/Code/localnodes/fresh3-p222` on desktop-dev, branch `main`. HEAD `777c71b7` plus the commit carrying this note. Pushed to hub main and backed up to the hub branch `p222-later-waves`.
- **Lane-only:** `.planning/config.json` has local settings (parallelization false, use_worktrees false, allow_default_branch_commits true). It is always modified and never committed. Stash it before a merge and pop it after.
- **Site:** DDEV `fresh3-p222` is running (started 2026-11-11 after the reboot). It is a fresh localnodes_demo with web3 off, Qdrant 31, and all indexes at 100%, as the end-of-phase eval left it. The Gemini key (paid localnodes-ai-test) is in the web container: check presence only, never print it.
- **Plans:** all 16 (01-16) have a SUMMARY and are ticked in ROADMAP. Nothing is in flight. No background jobs.
- **Phase gates:**
  - **Regression gate: PASSED** (2026-11-11, HEAD 67e6b2c4):
    - vitest: 29 passed, 146 skipped, 0 failed. The old Phase 25 governance-setup-form ENOENT failures are gone.
    - localnodes_platform/tests: OK, 229.
    - localnodes_import: OK, 297.
    - social_ai_indexing: OK, 357.
    - localnodes_openrouter: OK, 36.
    - The PHPUnit exit codes of 1 come from deprecation notices alone (a known baseline). Logs are in `/home/dev/executor-runs/22.2/regression/`, the runner is `/home/dev/executor-runs/22.2/regression-gate.sh`, and a summary is in `/home/dev/executor-runs/22.2/regression-gate.out`.
  - **Verifier: NOT RUN YET.** This is the next step.
- **WINDOWS (22.2):**
  - waived: 52 (deferred to Phase 37) and 53 (D-12 PASS per ruling).
  - open: 37, 38, 54, 55, 57, 59.
  - **59 (S8)** is probably fixable now. Phase 22.1's quick task fixed the socialbase teaser in `0cbd0930` and logged WINDOWS 60. Re-run `tests/a11y/keyboard.spec.ts` S8 on a fresh demo (empty Solr first), restore the Phase 23/25 a11y folders after the run, and close 59 if S8 passes.
  - **38** (treasury specs left out of the 22.2-05 run): they were re-run in 22.2-14 (54 passed, 28 failed). The failures come from the lane lacking `safe_governance`/`gas_sponsor`, which localnodes_web3 needs. Update or close 38 with the verifier's findings.

## Exact next steps, in order

1. **Phase verification.** Run `/gsd-execute-phase 22.2`. Every plan is summarized, so it routes to the phase gates. The regression gate already passed today: if nothing on main changed AI or test code since `777c71b7`, say so and don't re-run the 1-hour suites. Run **only gsd-verifier**, which writes `22.2-VERIFICATION.md`. Do NOT run gsd-code-reviewer: the Codex review happens at merge (Tom's "Codex alone" ruling, cross-provider gate). Circuit breaker: at most 2 fix rounds, then escalate. Never touch STATE.md. Do not run `phase.complete` before step 2 is done; the orchestrator decides phase close.
   - **Tell the verifier:**
     - S8 doesn't block (ruling (a); now probably fixed by 22.1).
     - The treasury spec failures come from missing localnodes_web3 deps in the lane.
     - The known baselines: deprecation-only exits; the 3 web3-dependent a11y tests.
     - The D-12 guard passed by ruling, with R3-S22 a known guard gap.
     - Any instance taking the later waves needs a fresh reinstall (D-22, WINDOWS 54), which is the orchestrator's call.
   - Post the verdict in the inbox.
2. **Gap-closure plan 22.2-17 (orchestrator answer (a), 2026-11-11; on the launch gate).** Plan it as `gap_closure: true` (via `/gsd-plan-phase 22.2 --gaps`, or a plan from the todo), then execute it test-first. The full diagnosis with file and line references is in `.planning/todos/pending/2026-11-09-empty-output-fallback-leaks-raw-tool-text.md`.
   - **RED:** a Kernel test where the agent's second chat call throws (503/429). The reply must contain no tool text, no `<<<SOURCE_TEXT`, no `[Rn]` and no echoed user text.
   - **GREEN:** in `social_ai_indexing` `CitationRewriteSubscriber::onFinished()`, when the run failed (`getLastError() !== NULL`, or the event message is not `end($event->getChatHistory())`), also set the fixed fallback copy on `end($event->getChatHistory())`. That is the object ai_assistant_api's `AgentRunner` returns.
   - **Gemini patch:** in `patches/gemini-provider-chat-with-tools-and-roles.patch`, map roles (tool to user, assistant to model) on copies, not on the shared history ChatMessage objects. Check that the patch applies on a clean `ddev composer install`, with 0 "could not apply" lines. Never do a full lock refresh: it re-adds six orphan packages (todo `2026-11-09-trace-orphan-lock-packages.md`).
   - **Eval runner:** `verify_cited_answers.php` E2 compares the answer text with the tool outputs, not only `role === 'tool'`.
   - **Upstream draft:** `patches/issues/<name>.md` for AgentRunner ignoring `JOB_NOT_SOLVABLE`/`getLastError()`, plus the ai_agents error-path throwaway message. Status "draft, not posted" (D-09); the orchestrator posts it.
   - **One Codex pass** on the diff before merge (a user-visible text path; one pass unless it finds a HIGH). Report the closing commit in the inbox; the orchestrator ticks the launch gate.
3. Push main to the hub after each step, and report in the inbox.

## Things only this session knew

- **Executor briefs** that worked are in `/home/dev/executor-runs/22.2/brief-addenda.md`, with lane rules, harness values and the merge pattern. Run `bash /home/dev/executor-runs/22.2/rootpin.sh` before every commit.
- **Harness values:** `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 DDEV_NETWORK=ddev-fresh3-p222_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p222-built`, and for web mode `PHPUNIT_MODE=web DDEV_WEB_CONTAINER=ddev-fresh3-p222-web`. Use `docker exec -w /var/www/html ddev-fresh3-p222-web ...` for real exit codes. Whole social_ai_indexing takes about 30 minutes and localnodes_platform/tests about 10.
- **Smoke script:** `scripts/ops/smoke-instance.sh` needs `CURL_HOME` with an `insecure` curlrc (self-signed lane cert).
- **Merge pattern:** WINDOWS.md conflicts often. Take hub's file (`git checkout --theirs`) and re-append or re-waive the lane-only entries with `gsd-tools windows append|waive`. Never hand-merge the table. The ids get renumbered, so check them afterwards.
- **A11y runs** write into Phase 23's (and maybe 25's) tracked `a11y/` folders. Restore them with `git checkout --` after every run (todo `2026-11-09-a11y-results-dir-env-for-every-phase.md`).
- **Solr:** the lane's Solr core keeps documents from earlier installs. Empty it before loading content for any gate or eval.
- **Evals:** run `drush cr` before every `verify_cited_answers.php` rerun (overview cache). The swap-model helpers are in `/home/dev/executor-runs/22.2/backup-gate/`.
- **Amend is blocked** by the auto-mode classifier. Use follow-up commits.

---

# Phase 22.2 resume point: PAUSED for the weekly usage limit (2026-11-09); resume about Wednesday

**Where it stands:** all 16 plans are done, summarized, ticked and on hub main. The end-of-phase eval is done. **D-12 guard: PASS** for gemini-3.8-flash on the final code, on the official two-model labels (`4b75b5d2`), by orchestrator ruling (b). R3-S22 is a known guard gap, and R1-S14/S27 are ruled supported. The two tickets are todos `2026-11-09-support-check-hardening.md` (Phase 22.3) and `2026-11-09-eval-fixture-marker-fictional-prefix.md`. The verdict is in 22.2-NOTES.md `## D-12 guard verdict`.
- WINDOWS: 52 waived (deferred to Phase 37), 53 waived (D-12 PASS per ruling), S8 logged as #59 (open, owner Phase 22.1 quick task).
- No background jobs are running. Nothing is in flight. The lane site is a fresh localnodes_demo (web3 off). Lane-only `.planning/config.json` is modified and never committed.

**Next step on resume (the only one left before phase close):** run `/gsd-execute-phase 22.2`. Every plan is summarized, so it resumes at the phase gates. Per orchestrator answer (a), run ONLY the regression gate and gsd-verifier, which writes 22.2-VERIFICATION.md. Do NOT run gsd-code-reviewer: the Codex review happens at merge (Tom's "Codex alone" ruling). The circuit breaker applies: at most 2 fix rounds, then escalate in the inbox. Never touch STATE.md. Report the result in the inbox. Phase completion and the ROADMAP phase tick follow only if verification passes.

**Open questions:** none.

**Context the verifier should know:**
- S8 doesn't block (WINDOWS 59).
- The 6 treasury specs' 28 failures come from the lane lacking localnodes_web3's deps (`safe_governance`, `gas_sponsor`), not from 22.2.
- The known baselines are listed in the wave 10 report.
- Any instance taking the later waves needs a fresh reinstall (D-22, WINDOWS 54). That is the orchestrator's call.

**Lane tooling:** `/home/dev/executor-runs/22.2/brief-addenda.md` and `/home/dev/executor-runs/22.2/rootpin.sh`. Merge pattern: stash config.json, `git merge --no-ff origin/main`; on a WINDOWS.md conflict, take hub's file and re-append the lane-only entries with `gsd-tools windows append`.

---

# Phase 22.2 resume point: ALL 16 PLANS DONE; phase verification waits on orchestrator answers (2026-11-09)

All plans 01 to 16 have a SUMMARY and are ticked in ROADMAP. Everything is on hub main (6d2f2c8f, plus this note). Lane fresh3-p222 on desktop-dev is left on a fresh localnodes_demo (web3 off, Solr emptied, Qdrant 31, indexes at 100%).

Done in the later waves (details are in each SUMMARY and the wave reports in 22.2-ORCH-INBOX.md):
- 06-10 (one ship unit, D-16): drupal/ai 1.5.2 with standalone ai_search alpha6, the chat 1.5 format, the guardrail set on both AI surfaces (D-12/D-13), token readout, and the rate-limit-safe indexing (embed first, rethrow, ai_search_tracker).
- 11 batch embeddings, 12 throttle (counts texts), 13 Drupal 11 blocker list, 14 later-wave gate, 16 big_pipe decision (off).
- Out of plan: fa316ffa (runner model id and per-model spend; agy-built before the pilot was withdrawn; recorded in NOTES), 3d6a1fd0 (dropped six orphan lock packages).
- End-of-phase eval (orchestrator answer (c)): 6d2f2c8f. On provisional labels, 3.8-flash on the final code fails Tom's bar on one misattribution (R3-S22); 3.7-flash is the recommended backup; 3.5-flash-lite is not recommended.

Waiting on the orchestrator (22.2-ORCH-INBOX.md):
1. Official two-model labels on the three 22.2-EOP-*-SENTENCES.json files, and a ruling on 3.7-flash's 29-of-30 volume floor. These close WINDOWS 52 and 53.
2. Whether the S8 keyboard a11y failures (22.2-14) block closing 22.2. Recommended: no, it is an exposed upstream template bug. A WINDOWS entry is not logged yet, because hub WINDOWS.md row 47 (22.1) has a table/JSON mismatch and gsd-tools refuses to append.
3. Whether to run phase verification now (gsd-verifier, plus the code-review gate under the "Codex alone" ruling), or after 1 and 2.

Next step: when the answers arrive, run `/gsd-execute-phase 22.2`. With every plan summarized, it resumes at the phase gates (aggregate, code review, regression, verifier). Never touch STATE.md. Lane-only config.json settings are as before.

Orchestrator-side notes for this lane are in /home/dev/executor-runs/22.2/brief-addenda.md (rootpin.sh guard, merge pattern for WINDOWS conflicts, harness values).

Findings the eval raised (product bugs, not fixed; listed in the inbox entry): the overview cache survives between drush processes (evals need drush cr between reruns); the support check drops a correct RQ-01 answer because of a stray "<" in the page text; when the second chat call fails, the empty_output fallback shows raw tool text to the reader.

---

# Phase 22.2 resume point: FIRST SLICE DONE AND ACCEPTED (2026-11-08)

The orchestrator accepted the first slice. This pane moved to Phase 23, which is on the critical path. The later waves wait for a new session.

Plans 01, 02, 03, 04, 15 and 05 are complete and pushed to hub main (2a35241). The first slice is green, and the D-14 handoff text is in 22.2-NOTES.md under `## Handoff: demo reinstall (D-14)`. Phase 23 may start.

Next: the later waves, starting with 22.2-06 (wave 5). Order by wave: 06; 07, 09; 08, 10, 16; 11; 12, 13; 14. Plans 06 to 10 ship as one unit (D-16). Run `/gsd-execute-phase 22.2` in lane fresh3-p222 on desktop-dev. It skips plans that already have a SUMMARY.

Things the later waves must know (details in 22.2-NOTES.md and the SUMMARYs):
- The lane's `.planning/config.json` carries local settings and is never committed: parallelization false, use_worktrees false, allow_default_branch_commits true. Re-apply them after any pull that changes the file.
- `ddev exec` flattens exit codes, so use `docker exec -w /var/www/html ddev-fresh3-p222-web ...` for real ones. Web-mode PHPUnit exits 1 on core deprecation notices alone.
- Known failure: GuardrailAttachTest::testShippedInputLengthGuardrail is owned by 22.2-09 (orchestrator ruling). 22.2-09 also owns our getGuardrailSet/setGuardrailSet deprecations. Moving the overview's sources (D-12) changes cited answers, so it reruns the citation gate under the D-24 guard.
- Six treasury a11y specs (tests/a11y/treasury-*.spec.ts) failed on `ChainSnapshotStore` not found, because the lane's lock predated Phase 21's safe_smart_accounts 1.0.0-alpha1 (hub main d2f72e4). The orchestrator accepted the exclusion for the slice. In a later wave, pull hub main, run `ddev composer install`, and re-run those six specs with LN_A11Y_RESULTS_DIR set and after `npm ci`; plan 22.2-14 is the natural place.
- The Gemini key in fresh3-p222/.ddev/.env is the paid localnodes-ai-test key (gemini-3.8-flash cap 1000/day). Check it is present only. Never print it.
- E5 required-fact regexes for RQ-02, RQ-03, RQ-04 and RQ-19 no longer fit the plain-language answers. This is input for a later plan.

---

# Phase 22.2 resume point: PLANNED AND ACCEPTED (2026-11-07)

The orchestrator accepted the plans and answered all 8 open questions. The answers are recorded as D-15 to D-22 in 22.2-CONTEXT.md and in the plans:
- 06-10 carry `ship_unit` (D-16).
- 05-08, 11, 12 and 14 treat the Gemini key as an orchestrator-supplied precondition, a free-tier key slot (D-18).
- 09 names its two outside files and their owners (22-GUARDRAILS.md belongs to Phase 22, the todo to Phase 20) and has a Step 0 check that both owners have merged (D-20).
- 13 uses Upgrade Status only (D-17).
- 14 hands the demo reinstall after the later waves to the orchestrator (D-22).
- D-15 (later waves take about 8 days) and D-21 (image tag) are informational.

Added after acceptance (2026-11-07): D-23, the carried input from Phase 21. A fresh install wrote $databases and a hash_salt into the tracked settings.php. The fix is plan 01's new Task 4 (stop the write at the source, plus tests/phase222/settings-clean-after-install.sh), and plan 05 checks it after both demo installs. It adds about 0.5 day, so the first slice is now about 4.25 days. Commit ed9d590 was not on the hub, so the plan is built from the orchestrator's description.

Status: stopped. Execution (`/gsd-execute-phase 22.2`, lane fresh3-p222 on desktop-dev) waits for Phase 22 to merge. Nothing runs on the Helsinki VPS.

---

# Earlier resume notes

## PLANNED (Helsinki VPS planner, 2026-11-07)

- 14 plans in 10 waves, committed. First slice = plans 01-05 (waves 1-4, about 3.75 days, gates Phase 23). Later waves = plans 06-14 (waves 5-10, about 8 days; Phase 23 does not wait).
- Checker: a quick pass, then a deep opus pass found 0 blockers and 7 warnings (tests that could pass while the goal failed). The planner fixed all 12 items, and the deep re-check passed with one info item, which was applied (plan 07's files list).
- Gates: decision coverage 14/14, post-planning gap analysis 14/14, API coverage (COVERAGE.md) passes.
- RESEARCH.md Open Questions are now marked RESOLVED (D-10 to D-14).
- Summary sent to the orchestrator. If that send failed, the open questions are listed below.
- Next step: `/gsd-execute-phase 22.2`, in lane fresh3-p222 on desktop-dev, after Phase 22 merges. Not on this VPS.

---

## STOPPED FOR THE DESKTOP SHUTDOWN (2026-11-06): where it stands

**Orchestrator address:** SendMessage to `BRIEF-1103 LocalNodes go-to-market` (Remote Control row in ListAgents), until it sends a new name. `fresh3-64` does not resolve from the desktop.

**Done and committed:**
- Research: `22.2-RESEARCH.md` (ba3a7cf).
- Orchestrator rulings D-10..D-14, written into `22.2-CONTEXT.md`. SC6 is marked as narrowed in the ROADMAP 22.2 entry. Validation strategy: `22.2-VALIDATION.md` (f2dc612).
- Pattern map: `22.2-PATTERNS.md` (874c481).

**Stopped:** the planner was running when the shutdown order came. It had written no PLAN files, so it was stopped cleanly and nothing was lost. No plans exist yet, and the checker has not run.

**Next step:** on the desktop, run `/gsd-plan-phase 22.2`. It finds RESEARCH, VALIDATION and PATTERNS and reuses them, then goes straight to the planner and the checker. The planner prompt pulled the plan:pre contribution fragments into a scratchpad file, which the reboot may wipe. Regenerate them with `node .claude/gsd-core/bin/gsd-tools.cjs loop render-hooks plan:pre --raw`, taking the `contribution` entries with `into: planner`. Pass the planner the binding constraints listed below. When the plans pass the checker, SendMessage the orchestrator a summary: plan count, waves, days and open questions.

**Constraints the planner prompt carried (repeat them on the rerun):**
- Base: run on origin/main after Phase 22 merges, which includes reconciling GitHub c76934f. The first task checks the base and reruns RESEARCH §1's dry-run.
- Lane: `fresh3-p222`, provisioned by the orchestrator. Executors ask before creating any DDEV project.
- First slice vs later waves follows D-01, and the boundary must be explicit.
- D-10: one task writes down why reranking is deferred.
- D-11: TokenTally and ai_health_report are dependencies on Phase 22's merged versions.
- D-12: the AiOverviewService change is a later-wave task that depends on Phase 22's merged version (its prompt-rule fix B).
- D-14: the reinstall of the demo instances is an orchestrator deploy step, not an executor task.
- D-09: everything for upstream is a draft only.
- Never run a broad `composer update`. Lock-only runs use `--no-plugins`.
- Never stage other sessions' uncommitted files.
- No STATE.md edits.
- Use plain language.
- Requirement labels look like `22.2-SC1` and `22.2-D05`.
- The planner fills only the ROADMAP's 22.2 `Plans:` list. The orchestrating session commits it.

**Rulings since the last note (orchestrator, 2026-11-06), all in CONTEXT.md:**
- Reranking: deferred with a reason (D-10).
- Token logging: ai_usage_limits plus TokenTally and ai_health_report (D-11).
- Overview guardrail: move the sources out of the user message, as a later-wave task (D-12).
- The guardrail stays in the later waves (D-13).
- The demo instances get a fresh reinstall after the first slice, run by the orchestrator (D-14).
- The hub missing c76934f is part of Phase 22's merge job.
- The uncommitted social_ai_indexing work belongs to Phase 22. Don't touch it.

## Latest (desktop-dev planner, 2026-11-06)

- Plan step restarted on desktop-dev. Research done and committed (ba3a7cf). It works against GitHub main c76934f (Phase 20 bump) plus Phase 22's composer additions, in a scratch clone, with host composer. No DDEV used; lane fresh3-p222 doesn't exist yet and isn't needed for planning.
- Hub main (163861d) lacks c76934f: the hub is behind GitHub for main. Orchestrator to sync.
- If this session dies: if `22.2-RESEARCH.md` exists, rerun `/gsd-plan-phase 22.2` (it reuses research and goes to VALIDATION, pattern map, planner, checker). If not, rerun it and pick research first.

Updated: 2026-11-06, handoff for the cutover to desktop-dev (planner session)

## Where it stands

- **Discuss step: done.** `22.2-CONTEXT.md` and `22.2-DISCUSSION-LOG.md` are committed (33e55ff). The ROADMAP 22.2 entry is marked with what the first slice covers.
- **Plan step: started, then stopped for the cutover.** I picked "research first" and launched the phase researcher. It was stopped before it wrote anything. There is no `22.2-RESEARCH.md` yet.
- **Next step:** on desktop-dev, run `/gsd-plan-phase 22.2`. The plan step runs research, then planning, then the plan checker. When the plans pass the checker, SendMessage the orchestrator (fresh3-64) a summary: plan count, waves, days, open questions.
- Planning only. No code changes, no executors. Never touch STATE.md, and don't run state.advance-plan, record-session, update-progress or state.planned-phase. Skip plan-phase step 13b, and leave STATE.md out of the step 13d commit. Commit with explicit paths, never -A.

## Base (confirmed by the orchestrator, 2026-11-06)

- 22.2 plans against `origin/main` after Phase 22 merges into it. The orchestrator runs that merge, including reconciling composer.json/lock, the Dockerfile, the entrypoint, settings.php and localnodes_platform. Nothing in 22.2 runs before Phase 22 merges.
- `origin/main` (c76934f) already has Phase 20's bump: Open Social 13.0.2, core 10.6.20, drupal/ai 1.4.11, ai-ai_search 1.2.10, simple_oauth 6.1.4, redirect 1.13.0, plus the audit ignores and the redirect patches-ignore. The Phase 22 line (the old local main, 4ffa19c) adds brick/math, symfony/http-client, fivefilters/readability.php, core-dev, the ext-gmp platform shim, a robots.txt scaffold append, the gemini reset-content-parts patch, localnodes_import and most of social_ai_indexing.

## The orchestrator's five rulings (all in 22.2-CONTEXT.md)

1. **(b) First slice gates Phase 23** (about 3–4 days): criteria 1–4, redirect #2991423, search_api #2949022, removing audit ignores, the Group deprecation list, and keyword search without cron. The later waves stay in this phase dir and Phase 23 doesn't wait for them (about 5–6 days): criteria 5 and 6, the ai_search move, the guardrail re-run, and the AI indexing throttle. (D-01)
2. **drupal/ai 1.5.x in a later wave**, with standalone ai_search. The todo "re-run 22-33 guardrails after the ai bump" is folded in. (D-03)
3. **index_directly: true** on social_content and social_all, set from `localnodes_platform_install()` or a module config override, never the entrypoint. Add a test that a member's save is searchable without cron. The AI indexes stay on cron, with the throttle. (D-05)
4. **Test-only fixture** for the online-only community (a group with no location, plus a custom-link event with no address). Phase 23 may adopt it. (D-06)
5. **Lane `fresh3-p222`** (`~/Code/localnodes/fresh3-p222`) on desktop-dev, reserved for 22.2. Never touch fresh3-desk, fresh3-a11y, fresh3-p21 or siwe-beta9. (D-08)

Also: affiliation labels stay as they are, flagged for 22.1's copy pass. Every upstream post (the D11 list, MR !102 results, rerolled patches, the indexing issue) waits for Tom. (D-09)

## Notes for the plan step

- Plan-phase hooks seen: research, pattern-mapper, security (ASVS L1, block on high), ai-integration (non-blocking; point at Phase 22's `22-AI-SPEC.md` rather than writing a 22.2 AI-SPEC), assumption-delta, schema-gate. The UI gate doesn't apply (no frontend). Nyquist is on, so RESEARCH.md needs a `## Validation Architecture` section.
- The phase has no requirement IDs ("TBD at planning"). Plans cover SC1–SC6, D-01…D-09 and the folded todo.
- The researcher brief I used asked about: the composer solve (php-jwt ^7, graphql 5); a patch triage table; which audit ignores can go; Group 2.3.2 deprecations; color 2.0 functions; exact config keys for each feature default; things that stay off; index_directly install order and the group_id/import risks; drupal/ai 1.5 and the ai_search rename and patch retargets; reranking; token logging under D-04; the InputLengthLimit guardrail; throttle design (patch vs decorator, a 429/503 test); D11 (#3570907 MR !102, Upgrade Status, rector); files Phase 22 touches; test commands in the lane; and a per-item day estimate.

## Files Phase 22 still owns (plan against their merged versions)

composer.json, composer.lock, docker/Dockerfile, docker/entrypoint.sh, docker-compose.yaml, .ddev/config.yaml, html/sites/default/settings.php, localnodes_platform (.info.yml, .install, .module, .services.yml, config/install/ai_assistant_api.ai_assistant.group_assistant.yml), social_ai_indexing, localnodes_import, scripts/run-phpunit.sh, tests/phpunit/contrib-deprecations.txt, the patches/ai-* and gemini-provider-* patches.
