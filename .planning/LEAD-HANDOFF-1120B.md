# Lead handoff, 2026-11-20 (overnight), desktop lead in Orca

Written by the desktop lead (Orca session id `5fcc33da-9ba8-4d1f-a160-cf85750e71bf`, coordinator of Run `run_c8dc800ef3b0`) as the guide for this session's context compaction. Read `ORCHESTRATOR-HANDOFF-1113.md` and `ORCHESTRATOR-HANDOFF-1120.md` beside this file for the standing rules; everything below is the overnight delta. A copy is on hub main as `.planning/LEAD-HANDOFF-1120B.md`.

## How work flows now

- **Job cards:** every task starts from `.planning/JOB-CARD-TEMPLATE.md` on hub main. GSD is dropped (the owner's decision).
- **Workers:** each card is an Orca worker started with `orca orchestration worker-start --spec-file <card> ...`; Claude builds and Codex reads, or the other way round.
- **Shape:** one outside read, one fix round. Anything below HIGH becomes a todo.
- **Cards and results:** cards live in `/home/dev/orch/cards/`, and each worker's note or report is in the folder the card names. Copies of the important notes are in this folder (`*-1120.md`).
- **The laptop lead:** Orca session `78a0f9f0-…` on the owner's MacBook. A new message to it cannot be addressed from here, so **reply on its latest thread** with `orca orchestration reply --id <msg id>`. The owner said (in this chat, 11-20) that messages from the laptop lead count as his go-ahead from now on, unless the message concerns spending, real money or a public promise.
- **The owner's rules from tonight** (saved as memory notes):
  - plain words for visitors: no SIWE, multisig or chain words in labels; technical facts only inside a "How this works" disclosure;
  - write for the ordinary person, someone's neighbour, not the insider;
  - a mockup of an existing screen starts from the real screen and marks only what is new (now in the template);
  - practice money is shown in dollars (practice USDC underneath).

## Running workers (Run `run_c8dc800ef3b0`) and what "done" means

| Card | Dispatch | Worktree / branch | Site | Done means |
|---|---|---|---|---|
| Export holds only what the downloader may read (`cards/EXPORT-SCOPED.md`, plus rulings: also leave out group-only posts in unjoined groups; leave direct messages out instead of refusing; form fact lines, no promises; update MessagePrivacyTest) | `ctx_6f627d537e31` | `export-scoped` | ln-export-scoped (if made) | A failing-first test proving a non-member manager's export holds no secret-group or group-only content and no direct messages; export tests rerun. Then a Codex read, then land. **This blocks the public slice (an open HIGH).** |
| First-landing tour on a fresh demo install (`cards/FIRST-LANDING-TOUR.md`) | `ctx_dad319c13a88` | `first-landing-tour` | ln-first-landing-tour | Tour shows to a brand-new member at desktop and 390 px, not twice, failing-first test. Codex read, then land. Rides in the next slice. |
| Phone footer fix (`cards/PHONE-FOOTER.md`) | `ctx_8a5723136aed` | `phone-footer` | ln-phone-footer | cherry-pick `ee7fe1df`, phone check passes, screenshots. Codex read, then land. |
| Citations name the author (`cards/CITATION-AUTHOR.md`; ruling: imported pages leave the author out, and the source credit becomes a todo) | `ctx_0a1cd7ce0ad7` | `citation-author` | ln-citation-author | Failing-first test; access-safe author; citation tests rerun. Codex read, then land. |
| Recipes merge: market, single house, neighbourhood (`cards/RECIPES-MERGE.md`) | `ctx_91483943369f` | `recipes-merge` | ln-recipes-merge | StartingGroupsTest failing first then green; each kind seeded; no secret groups. Codex read, then land. |
| Boulder demo content for a neighbour (`cards/BOULDER-CONTENT.md`) | `ctx_117597977693` | `boulder-content` | ln-boulder-content | Welcoming content, install-day dates, a public group visible signed out, no insider words. **It will `ask` with its site URL**: forward that URL to the mockup worker `ctx_dd3d1985149f` (with a note to put "$" on the amounts). Codex read, then land. |
| Reliable mirror runs: the start-up race and the date test (`cards/SUITE-RACE.md`) | `ctx_6c4aaeed9fb6` | `suite-race` | none | Overlay shard-runner fix (no retry wrapper) plus the PackCapabilitiesTest fix; a mirror run with no bootstrap ParseError. Codex read, then land. |
| Demo mockup redo (`cards/DEMO-MOCKUP.md`, plus follow-ups) | `ctx_dd3d1985149f` | `demo-mockup` | none | Idle on purpose, waiting for the Boulder site URL. Then real screenshots in panel 2 with only the changes marked; tell the laptop lead it is ready to republish at the same path, `/home/dev/orch/cards/demo-mockup/demo-mockup.html`. |
| Outside read of the fresh-site Send fix `9930b9f2` (`cards/SEND-FIX-READ.md`) | `ctx_ba128d6c08cf` | `local-fund-vote` | ln-local-fund-vote | HIGH 0 means merge `local-fund-vote` (commit `9930b9f2` only) to hub main. Then start `cards/APPROVER-USDC.md` as a follow-up to the builder `ctx_7be2041b7298` (same site and chains). |
| Code health note (`cards/CODE-HEALTH.md`) | `ctx_5a306e111a5c` | current | none | `lead-handoff/CODE-HEALTH-1120.md`, one page; send the judgement to the laptop lead. |

## Queued cards, in order

1. `cards/APPROVER-USDC.md`: the practice-dollar choice on the approver path (and the "couldn't reach" wording if small). Starts after the Send fix lands.
2. `cards/VOTED-PATH-FORK.md`: row 7b on a Sepolia fork (reads only, local sends; the settings.php routing fix first; a Snapshot stand-in at a seam only). Starts when a builder slot and memory free up (keep at least about 8 GB available).
3. The demo card (Boulder, option B), after the approver path and USDC land and the owner has looked at the mockup:
   - web3 on for Boulder;
   - a public group with a practice fund and one finished payment;
   - the read-only fund pages (research: `lead-handoff/PUBLIC-FUND-VIEW-1120.md`; off by default);
   - the landing link.
   Tell the laptop lead the env Boulder needs when the build is public; he sets it and redeploys from the hosting console.
4. A code fix: show the "Hacked or phished?" footer only where wallet sign-in is on. The og:image fix for the sign-up app (the image itself is the owner's).
5. The co-op demo queue (`lead-handoff/COOP-DEMO-GAP-1120.md`), behind the meetup rows.
6. The meetup kind build, after the owner looks at `lead-handoff/MEETUP-DEFAULTS-1120.md` (three columns).
7. Read-only, when a slot is free: a public-sources note on how the state's blockchain community is organised (chapters, events, who runs them, where they talk; no contact, no outreach wording, no real names in anything public).

## Publish path and where it stands

1. Land the export fix (it holds an open HIGH) and the tour. Land the others as their reads pass.
2. Rebuild the slice: `~/orch/slice-build.sh origin/main` in `/tmp/rvexp`. Run the word, secret and token scans (`cards/PUBLISH-PREP.md`, report `cards/publish-prep-report-1120.txt`; keep `@group phase22_functional`, it is an existing test group).
3. The mirror run on that slice: `CI_MIRROR_SRC=/tmp/rvexp ~/orch/ci-mirror-push.sh slice`. **The mirror now runs on Blacksmith** (`RUNNER_LABEL=blacksmith-2vcpu-ubuntu-2404` on the mirror only). The owner checked on 11-20 that the app sees the mirror only and "Allow public repositories" is unchecked. The first run (44723481469) proved that jobs start despite GitHub's billing block, that sudo works, and that artifacts round-trip. The Suite was red only from the start-up race (being fixed) and the time-dependent date test.
4. Green on the same ref and no open HIGH: the public pull request (code-only, squashed), then live run 15. Never two live runs while one is queued in `sepolia-test-wallet`.
5. Demo redeploy: the laptop lead sets `IMAGE_TAG` and the env. The demos run `ba909ec` today; staging has web3 on.

## Status table

`.planning/GATE-A-STATUS-1120.md` on hub main (copy here). Line one says 1 of 11 rows met. Since it was written:
- rows 3 (posts) and 4 (events) were walked end to end on hub main (`LONG-ARTICLE-1120.md`);
- row 7a (approver path) works locally with the Send fix;
- row 6 (long articles) partly works: the author is not in citations (being built), and the live answer needs an AI key that only the owner can add.

Update line one when these land.

## Waiting on the owner (the short list and design looks)

- **Looks:**
  - the demo mockup (two questions left: the help line under "Use a browser wallet", and the proposer shown as "a group member");
  - the slogan mockup (`cards/card-b/`);
  - the meetup defaults table;
  - the landing wording list `WORDING-LANDING-1120.md` (the headline, the joiner line, the next step, the "How this works" text with a custody fact still to **verify**).
- **Credentials:** an AI key for test sites (`GEMINI_API_KEY` in a site's `.ddev/.env`, then `ddev restart`).
- **Naming:** ReFi DAO's chapters are already called "Local Nodes" (`DONATION-COMMUNITIES-1120.md`).
- **Not his:** the export scoping (decided by the privacy rule, and he may overrule it).

## Today's incidents and fixes, for the record

- The 11-20 delete orphaned linked worktrees. Nothing was lost (`CHECKOUT-ACCOUNTING-1120.md`). The delete gate now checks `.git/worktrees` and alternates.
- Never re-point a desktop runner to run CI as `dev`: the jobs would reach the Docker socket, SSH keys, the hubs and Orca, and the egress guard needs sudo. Blacksmith is the runner.

## Standing safety rules (unchanged; binding)

- Test networks only; no real money; no mainnet endpoint anywhere. Anvil test keys only on local chains.
- Never read or print `.env` files, resolved Compose config, secrets, keys or one-time links. Write that into every worker spec (Codex workers do not get the `.env` read guard).
- A safety-check refusal stops the action: give the owner the command, never work around it.
- Never approve a worker prompt that is a delete or a safety-check refusal, or that reaches outside the worker's worktree, its DDEV project or `/tmp`. Approvals and denials are logged in `/home/dev/orch/cards/approvals-log-1120.txt` (one so far: a denied `rm -f` on a variable path in boulder-content).
- No pushes to the public repo except the gated public pull request. Hub and mirror pushes are fine. The laptop session handles drupal.org.
- Delete only inside `~/Code/localnodes` and `/tmp`, after the gate; DDEV projects may be deleted freely once a card is done.
- Do not restart the Orca server. Never run `orchestration reset`.
- Keep `fresh3-a11y-recordings-2230` (the Phase 22 evidence the hub points at).
- Repo rules in `CLAUDE.md`: config in `config/install` or `optional`, or in `hook_install`; no `hook_update_N`; no `drush config:set` in the entrypoint; no config import or export into `config/sync`.
- Plain comments: no plan, job or run ids and no personal names in anything that reaches the public repo.
