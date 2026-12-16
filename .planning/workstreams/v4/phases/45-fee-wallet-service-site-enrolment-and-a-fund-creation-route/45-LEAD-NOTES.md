# Phase 45 lead notes (input to discuss and plan), 2026-11-24

Lane `p45-fee-wallet-routes`, from main `ccde4991`. Laptop lead's instruction (11-24): "add the missing pieces as their own phase: a route that creates a fund for an enrolled site, and site enrolment, practice network only, with the live practice run as its last step. If either piece needs a key placed, a paid service, or a real network, stop there and list it for the owner; the rest still gets built." Threat-model ids TM-280 to TM-289. Money feature: Codex and the Gemini reviewer read the plans and the final code.

## Rulings relied on (RULINGS-REGISTER.md, quoted)

- F1: "Members never pay network fees or need test coins; the site sponsors them." Built and tested (gas_sponsor and the relayer).
- F2: "The community, not the host company, funds its sponsor wallet." Planned, not built.
- F7: "Who pays to create a real fund: the organizer (simplest) and the community fund through a decision; provide both." Built and tested for sponsored creation on test networks (CI runs 12 and 14).
- F16: "Network-agnostic; Sepolia for testing only; no mainnet registry entries until he picks the launch network."
- F32: "A Community Safe is created at site set-up, with the organisers as first owners who hand over to the groups later." Planned, not built.
- H1: "Our own work never touches a real network or real money: workers, tests, CI and demo sites use test networks, test keys and practice money only; no mainnet endpoint in any of them."
- H3: "Publish bar: no open HIGH; anything below HIGH becomes a todo; one fix round; the reviewer proposes the fix; tests still gate."
- H4: "Installs and routine publishing do not wait for him. Still his: spending, real money, stable releases, new public projects, opening sign-ups, the wording of public promises, legal, credentials."
- H6: "His loop is look and flow (mockups before a build) plus the short list in H4; leads decide everything else, record it with a reason and report it."
- H26 (amended 11-24): "at every cross-model review stage both reviewers (Codex and the Gemini reviewer) run at the same time, and their findings are merged into one list for one fix round."
- H30: "Before a card, a ruling or a question to him, search what was already ruled and designed, and cite it in the card."
- H34: "GSD is back, and is used in full, not in parts."
- H37: "Keep the work moving without him ... less bike-shedding and spiralling."
- Architecture BUILD-GUIDANCE-1124 §4: "Creation sponsored by the fee wallet on the practice network only." §5 (via 42-LEAD-NOTES): features that need the fee wallet "check for it and are switched off with a plain message when it is absent or empty; they never error"; "Never print, log or place the key".

## Facts found in orientation

- **The route exists, unmerged.** Relayer hub `~/hub/gas-sponsor-relayer.git`, branch `fund-create` = main `834f82d` + 19 commits (`601e78e`): `POST /send/safe-create`, `GET /creations/:groupUuid`, `src/creations.js`, `src/sends/safeCreate.js`, `config/fund-creation.json` (shipped `enabled: false`), `networks.json` `fundCreation: true` on Ethereum Sepolia only, a mutation record (167 mutants) and a Sepolia fork test. It had a lead-side code read but never the two-reviewer read. Baseline on the lane clone: `npm test` 396 pass, 0 fail.
- **Enrolment is a static operator file today.** `config/fund-creation.json` (or `SPONSOR_RELAYER_FUND_CREATION_CONFIG`): `{enabled, siteUuid, groups[], limits{perActorPerDay, perSitePerDay}}`, read once at start; "No route enrolls a Group, changes a limit or resets a slot." Refusals: 403 `creation_disabled`, 403 `group_not_enrolled`, 403 `network_not_supported`, 429 `setup_limit`, 502 `payer_empty`. Nothing writes the file on any site.
- **The UUIDs exist only after install.** The site UUID comes from `site:install`; the everyone-group is recorded in state `localnodes.community_template` (`FirstLanding::communityGroup()`, 41-CONTEXT D-08). The relayer is another container, reads its file once at start, and nothing on a Coolify site can write that file and restart it. So a file written at provisioning cannot carry them: enrolment has to be a call made after install.
- **Drupal client already speaks the route.** `gas_sponsor` 1.0.x (`eae1283`): `GasSponsorInterface::createFund()` / `fundCreation()`, `SelfHostedRelayer` `CREATE_PATH = '/send/safe-create'`, `GET /creations/{uuid}`, `Value/FundCreation` (siteUuid, groupUuid, intentUuid, ...). The shared contract `fund-creation-contract.json` is byte-identical in both (blob `b98a3089`). This plus `GasSponsorInterface` is what phase 41 fakes (`FakeFundSponsor`, `gas_sponsor_fixture`); phase 41 expects `group_not_enrolled` / not configured / unavailable as plain retryable refusals (41-CONTEXT D-07, D-12).
- **The pinned image cannot move in this lane.** `docker-compose.yaml:192-193` pins the relayer by digest (commit 550c0f2); a new digest needs a push to GitHub and the image workflow (a publish). No push, release or deploy here, so a deployed site keeps the old image until the owner/chief publishes. Listed for them, not planned around.
- **Phase 42 (lane `p42-fee-wallet`) owns** `docker-compose.yaml`, `.github/workflows/provision-instance.yml`, `funds-on.yml`, `scripts/ops/tests/compose-env.test.sh`, `CLAUDE.md`, `.env.example`, `docs/SELF-HOST.md` (gas-sponsor-relayer gets `profiles: ["web3"]`; key and token only in the practice branch). This phase must not change those files; if it must, tell the chief first.
- **Local practice rehearsal is possible without a placed key.** `scripts/ddev-relayer.sh` builds the relayer from `repos/gas-sponsor-relayer` and signs only with anvil's public dev account 9 against the anvil fork containers of `tests/e2e/fork/fork.sh`. That is a fork rehearsal, not the live run.
- **The live practice run needs things this lane may not do:** a practice fee wallet holding Sepolia test ETH (a throwaway key has none; a faucet is outside contact and often an account), and the new image published. Expected end: run as far as it goes (a live `payer_empty` from an unfunded throwaway key would prove route and enrolment up to payment only if a relayer with the new code runs against Sepolia, which needs no key placed but does reach a public RPC); otherwise write the owner list.

## Lead's recommended working assumptions (discuss records them; reversible)

1. Adopt `fund-create` as the route: lane branch `p45-fee-wallet-routes` in `repos/gas-sponsor-relayer` cut from it. Do not rebuild it. The code read covers `main..final` on the relayer (all 19 commits plus ours).
2. Enrolment is a bearer-authenticated relayer route made after install by the site, for each group by UUID (every kind of group, not only the everyone-group). Reversing the "no route enrolls" invariant needs a threat row: what authorises it (the bearer the site already holds; the site can already ask for creation), and what still bounds a compromised site (site binding first-claim and permanent, per-actor and per-site daily limits, money caps, one slot per group for ever, `fundCreation` only on Sepolia). `enabled` and the limits stay operator-only.
3. Drupal side lives in `gas_sponsor` (client method, interface, fixture) on a lane branch, and `localnodes_web3` (enrol the site and its groups; fail soft with a plain message; a drush step the entrypoint can call next to `localnodes-web3:check`). Nothing in phase 42's files.
4. Live practice run is the last plan, and stops at the first thing the owner must place; the owner list names exactly what is needed.

## Architecture note from the chief (11-24, architecture commit 325fcb9c, BUILD-GUIDANCE-1124 §4 on hub main)

> (b) Never re-predict the address after money was sent to it; add the second approver after creation. ... (d) The creation journal's one-slot-per-group is a known blocker for going from practice to real money on the same site (architecture proposes a slot per group and network); do not rely on unlinking the community fund.

Chief's instruction: "Design site enrolment and the fund-creation route so a group can later have a fund per network; and never re-predict a fund address after money was sent to it." So: the relayer's creation slot and enrolment are keyed per (site, group, network), not per (site, group); the creation-status read names the network (backward compatible for phase 41's existing calls on the practice network); a slot's predicted address is fixed once claimed and never recomputed.

## Chief handover (11-24, later)

New chief: send every status, question, review request and the final report with `/home/dev/.config/orca/cli/bin/orca orchestration send --to orca_session_id:b71eb09b-9edf-41c3-a284-ab892debb87d --subject "..." --body "..."`, naming lane `p45-fee-wallet-routes`, worktree `/home/dev/orca/workspaces/fresh3-orca/p45-fee-wallet-routes`, task `task_92694f1a1709`, dispatch `ctx_32679c87925d` in the body. Still send the normal worker_done at the end (reaches the old chief, who forwards). Decisions so far from the chiefs: Codex alone for every read while Gemini is out ("Codex only, Gemini pass owed"); 45-09 own-wallet removal for GROUP fund set-up only (personal accounts survive), last and separable, with 45-10 moving the group-fund, send-recovery and payments e2e specs to the sponsored path; if 45-10 cannot run, the phase merges without 45-09; releases: per changed module a release-notes file with version, notes and full-suite evidence, the laptop lead tags; lock bumps after tags.

## Execution set-up (lead, 11-24)

- Plans run one at a time on this worktree (`workflow.use_worktrees` is false; the clones under `repos/` are ignored by fresh3, so a worktree would not hold them). Executors use the configured model (sonnet). Every executor reads `45-EXECUTOR-LANE-RULES.md` first. Prompts list the GSD reference files to read instead of inlining them, and carry a compact root pin bound to this worktree, to keep the lead under the 300K handover over 11 plans. `state.begin-phase` and every other STATE.md write are skipped (lane rule).
- GSD's commit checks see only fresh3's branch. RED/GREEN evidence is the commit pair in the named clone; the lead checks `git -C repos/<name> log` after each plan and before any re-dispatch, because a crashed executor with clone commits and no SUMMARY would otherwise look like nothing was done.
- The final gates (code review, regression, verifier, Codex) get explicit per-repo ranges. Bases: relayer `main` (lane branch cut from `fund-create` 601e78e), gas_sponsor `eae1283` (1.0.x), group_treasury `08ff254` (1.0.x after phase 38), safe_smart_accounts `c8d5a2c`, fresh3 `ccde4991`. Release-notes files cover every module changed, safe_smart_accounts included.
- Separability: when 45-07 finishes, record each repo's ref. Fix-round commits to pre-45-09 code stay separate from 45-09/45-10 fixes, so the phase can be verified and merged without 45-09 and 45-10.
- Full-suite runs for the release files are retaken on each module's final commit (the 45-04 and 45-06 runs are superseded by 45-11 and the fix round).
- Covered answer freshness: PaymentView reads the stored status, which `FeeStatusRefresh` refreshes on every cron run and the Network Fee Account page refreshes when opened. So a created fund reads as covered from the first refresh after its creation confirms. That one-interval lag is accepted and reported to the chief.

## 45-11 placement (lead decision, 11-24)

The chief asked for the covered answer "right after 45-04/45-08 (wave 1 or 2, your choice)". The lead put it in wave 4, after 45-01, 45-05 and 45-02, and shifted 45-03 → 5, 45-06 → 6, 45-07 → 7, 45-09 → 8 and 45-10 → 9.

- **Reason:** 45-11 edits the relayer status route and the mutation records. 45-01 and 45-02 change those same files, and their plans were written against today's code. 45-02 also runs the mutation harness, which rewrites relayer files in place.
- **Cost:** plans run one at a time anyway, so the only delay is the build time of 45-01, 45-05 and 45-02.
- **Phase 39 is not delayed:** it already has the call name, `SponsorStatus::coversSafe(int $chain_id, string $safe): bool`, sent before the build.
- **Already done:** D-24's relayer half (37d6bc3) is green and with the chief.
- **Checks:** 45-03's one-way warning (permanent first claim) is settled by D-05, as before. Decision coverage is 26 of 26, and both probes are ok over 66 commands.

## Module bases (chief, 11-24, standing rule after a near-miss)

Every module clone must contain the module's last released tag. The correct bases are:
- group_treasury: tag 1.0.0-alpha8 (902be56), until the chief sends the repaired 1.0.x ref. Not 08ff254: that instruction is withdrawn.
- safe_smart_accounts: 1.0.0-alpha7 (2e8fe51). Not c8d5a2c.
- safe_governance: published-1.0.x (dbff8f1).
- gas_sponsor: 1.0.x is fine. Its origin has no tags.

At the clean stop after 45-04, the lead resets the three lane branches that hold no lane commits to those bases. The lead then runs the area tests once and re-points 45-09's baselines (phpcs counts, line numbers). The final reads and release files use these bases.

## Reviewers (11-24, about 11:10)
The owed Gemini plan read is done: three parts on fresh3 6cc1d5ed (findings and dispositions in `.chief-reviews/p45-gemini-plan-findings.md`), with one fix round. Gemini is out of quota again until about 15:45. The final code read is Codex only, plus green tests, and the report says "Codex only, Gemini pass owed".

## Gemini fix round result, and two lead decisions (11-24)

The fix round edited 45-02, 45-03, 45-06, 45-07, 45-09, 45-10 and 45-11. Every HIGH and MEDIUM is fixed, apart from the 45-10 sign-in HIGH, where Gemini's proposed fix was rejected for a reason. New mutation ids: M210 for 45-02, and M211 for 45-11's 'sending' slot. New baselines: safe_smart_accounts 2e8fe51 has phpcs 311; group_treasury 0ac8d6c has phpcs 83 and 75 phpstan lines.

1. **The ethers fetch from the CDN is not allowed.** The standing rule is no contact outside, so 45-10 runs offline. The 6 wallet-free tests run here. The 8 that sign or send skip in local-only runs and are reported as unverified here; they run in the e2e CI, which has network. The lead does not fetch or cache the library by any other route.
2. **No one-time login link may be written to disk.** This covers traces, screenshots, videos, logs and evidence. The link is held in memory only. Tracing stays off around the login step, or the traces are not kept. The evidence sweep fails if `/user/reset/` appears in any saved file. A spent link is still a credential-like value, so rule 4 applies.

## Chief decision on 45-10 (11-24): this replaces lead decision 1 above
All 14 tests run here, with one download and nothing skipped. The pinned ethers file may be fetched ONCE with one anonymous GET, checked against the sha384 the page pins before use, and put in the test cache the specs already use for the older version. 45-10 then runs offline from that cache. Rules for the test runs:
- The browser never reaches the CDN during a test run.
- Nothing points at a real chain network; only the fee service test double and the local chain are used.

If the hash does not match, or the specs cannot be pointed at the cache without changing product code: stop and tell the chief. The phase then merges without 45-09 and 45-10, because 6 of 14 tests is not proof (the 8 that sign or send are exactly the paths that change). The 45-10 executor gets this in its dispatch.

## Chief, 11-24: shared files with phase 42, and the merge rule
- 45-05 changes `docker/entrypoint.sh` and `install-resume.test.sh` additively. Its entrypoint lines go in their own block, with no existing line reordered or reformatted. Its install-resume cases go at the END of the file.
- Phase 42 merges first. Then this lane merges main into its branch and settles the two files there, keeping phase 42's safe default: no compose profile, the fee service at scale `${FEE_WALLET_SCALE:-1}`, and funds-off provisioning writing 0. Phase 42 is read-only for this lane, at p42-fee-wallet 9c728c61.
- Merge rule since 12:58: main goes into the branch first, the tests that touch the changed files run on that joined ref, and lint runs as its own step.
- Shell-test guards must avoid three shapes that pass while proving nothing:
  - the exit code ignored;
  - one line read from a command that prints several;
  - a literal counted outside the place that matters.
- Phase 41 waits on 45-11 for one switch: send the chief 45-11's ref when it is green.

## 45-11 brought forward (chief, 11-24)
Phases 39 and 41 both wait on 45-11, so it now runs straight after 45-01, before 45-05 and 45-02. It never really depended on those two. The link to 45-02 was bookkeeping only (M210's id count and table row), and the link to 45-05 was ordering only (45-11 writes its own new Kernel test file). The lead's changes:
- 45-11's depends_on is now 45-01, 45-04 and 45-08.
- 45-11 records and checks only M208, M209 and M211 (its id count expects 3), and writes only their MUTATIONS.md rows.
- 45-02 adds the M210 record and inserts M210's MUTATIONS.md row in id order, between M209 and M211.
The 45-11 and 45-02 executors get these notes in their dispatch. The wave fields in the plan files are left as written (the execution order is set by the lead).

## Chief handover again (11-24)
From now on, every report, question and the worker_done go to `--to orca_session_id:f5927d8f-6dd7-4839-b79d-46ff824cdaf4` ("Chief lead 11-24 (3)"). b71eb09b only forwards. Every earlier ruling stands.

## Relayer subjects reworded (lane rule 11, 11-24)
Only the commit messages changed; the tree is the same (9f5801f and 5aaa136 match). Old hash → new hash, as the SUMMARY files cite them:

| Old | New |
|---|---|
| f9472d8 | 28e38e9 |
| 37d6bc3 | 8c72536 (D-24 code) |
| 43f82e6 | 8673cd7 |
| a88e899 | f1e372f |
| bd5c9c7 | 3f2a18e |
| 00e5ebd | 59d161b |
| b112d7d | 569792a |
| 1c85dda | 14d0de1 |
| 37af66f | 4516df4 |
| 9f5801f | 5aaa136 |

The relayer base is still 601e78e.

## F7 stands: own-wallet removal withdrawn (chief, 11-24)
The laptop lead withdrew the instruction to remove the own-wallet path for group funds. Owner ruling F7 stands:
- The community fee wallet pays by default.
- The organiser may pay from their own wallet as a collapsed advanced choice, where it sits in today's code.
- Members never pay (F1).
- No default screen and no refusal message points a member at their own wallet.

Plans 45-09 and 45-10 are NOT built. They were planned only, with no commits. Their plan files stay as records.

The chief's question was whether an own-wallet group fund is listed with the fee account. Answer (by reading): no. Only a fund registered through POST /groups (voting set-up) or one the relayer created (createdFunds) is listed. A text was sent to the chief for the laptop lead on listing an own-wallet fund at set-up: the owners sign once, no fee, then a relayer route beside POST /groups. It is NOT built until approved.

The phase now ends after 45-07 (rehearsal), with 45-05, 45-02, 45-03 and 45-06 still to build.
- Laptop lead's ruling (11-24): the listing route for own-wallet funds is PARKED. The chief keeps it as a todo, gated on launch, to be planned after 45-11 with both reviewers. It is not built in this phase. Until then an own-wallet fund pays its own way, or gets listed through voting set-up.

## Owner on fees (11-24): Rule A and listing plan C (they replace the parked ruling)
- **Rule A:** a step is covered when the fee wallet can cover it, and the person paying themselves takes over when it cannot, so no one is ever stuck. When the fee wallet cannot cover a step, the person who may do that step is offered, on the same screen and in plain words, the choice to cover the fee themselves. An ordinary member is never told to pay. A step that is the site's own act waits and retries. This phase has no member-facing fee screen: 45-09 and 45-10 are withdrawn, and enrolment, cron and the rehearsal are site acts.
- **C:** after 45-11 comes a plan of its own, numbered 45-12, with one way for a fund to become known to the fee account: a registration that the fund's own approvers sign, checked against the fund. Every path uses it: funds the fee service created, funds set up from an organiser's own wallet, and voting set-up. Both reviewers read the plan before any code is written (chief: Gemini included, its quota returns about 15:44; no "Gemini owed" for this one). It is not a merge condition for phase 39.
- Written for the owner, by reading only: `~/Code/localnodes/lead-handoff/FEE-ACCOUNT-LISTING-WHY-1124.md`.

## Merge-rule preparation for the 45-11 slice (11-24)

**Modules: main is already in.** Nothing to merge, so the joined ref is the slice ref, and its tests are green.
- relayer: hub main 834f82d is an ancestor of a73150e. `npm test` gives `# pass 431`. The relayer has no lint script, so lint is not applicable; this is reported.
- gas_sponsor: hub 1.0.x eae1283 is an ancestor of bd3160b. Full suite `OK (267 tests, 2631 assertions)`. phpcs and phpstan are clean, run as their own step.

**fresh3: main has moved.** Hub main b52ac61b is 181 commits ahead of 1c7ad9d1. A trial merge in a scratch worktree went clean, with no conflicts (the scratch worktree is removed).
- The real `git merge origin/main` goes into the lane branch at the clean stop after 45-05, which is building in this tree now.
- Then run the touched tests on the joined ref: localnodes_web3 CreatedFundStatusOnCronTest, plus 45-05's tests and install-resume.test.sh.
- Then lint (phpcs) as its own step.

**Open against 45-02:** the Codex MEDIUM on the slice (a retry predicts before reading the slot).

## The listing plans 45-12 to 45-15 (planned 11-24, not built). Lead decisions on the planner's questions
1. D-29 is accepted: a fund the fee service created needs no approver signature. The bound site's own request created it, and the abuse reasons are recorded in D-29.
2. Goal (c), voting set-up calling the same listing, is not planned. The change would be in safe_governance, and the lane runner refuses that path. This is put to the chief, with the recommendation of a small follow-up plan after the runner is widened (D-30 awaits a ruling).
3. The rehearsal 45-07 stays before the listing plans, so the phase can still merge without them. 45-12 carries its own local fork test.
4. Only the operator can withdraw a listing; approvers cannot. This is accepted for the practice network and recorded as a todo to revisit before launch.

The plan read is run by both reviewers before any code. Codex runs from this lane. The Gemini read goes through the chief's queue, using the prompt file `.chief-reviews/p45-listing-plan-read-gemini-prompt.md`.
- **Chief, review rule for the listing plans 45-12 to 45-15 (11-24).** The Codex fix round is the ONE fix round. If Gemini then finds a HIGH on the fixed plans, it goes to the chief as text before any further change. Gemini findings below HIGH become todos or plan notes.
- **Codex fix round on 45-12 to 45-15 done (11-24).** All 9 findings were fixed, and none was rejected. Mutations M220 to M222 were added.
  - The lead accepts the planner's choice that a withdrawal is per fund and final. The operator withdraws through a command in the image, not a route, and a replayed old listing is refused with 403 `listing_withdrawn`. Undoing a withdrawal is an operator action on the database. This is accepted on the practice network, and it joins the before-launch todo of decision 4.
  - Tasks 1 and 2 of 45-12 have 6 files each, one over the five-file rule. This is accepted because the extra files are tests.
  - The CONTEXT and ROADMAP changes in this commit may include D-33 and D-34 from the concurrent 45-16 planner. Its own commit completes them.

## Plan 45-16: voting set-up uses the same listing (planned 11-24 on the chief's yes; NOT to be built until the chief says)
- It touches safe_governance in `SetupSignatureController.php` and `setup-approve.js`, and adds `SetupFeeListingTest.php` and `setup-approve.test.mjs`. Phase 39's branch vfr-p39 (d6bc43d) touches `safe_governance_group.services.yml`, `FundVoting.php` and `VotedFundRefusalTest.php`, so there is no overlap, and a trial merge is clean.
- `SetupRunner`, `SetupApprovals` and `POST /groups` stay unchanged. Naming stays a separate, optional step.
- **Lead decision.** The runner does not call `listFund()` itself. Voting set-up hands the approvers' listing confirmation to 45-14's step, so one code path sends every listing. This is narrower than D-30's sketch and accepted.
- **Executors of 45-14, 45-15 and 45-16.** A Kernel test that boots group exits 1 through the lane runner even when it prints OK, because of contrib deprecation notices. Either run with `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`, or judge the result on the literal `OK (` line and the absence of `FAILURES`/`ERRORS`. Report which one you used.
- Threat ids that two plans share at their boundary (T-45-35, 37, 39, 43, 51, 56) are cross-references to the same threat, not collisions.

## The slice fix round ends here (chief, 11-24)
- The fix round for Gemini parts 1 to 3 (relayer, gas_sponsor, site) includes the follow-up fix for the Codex MEDIUM: an inconclusive second estimate must be retryable, not held.
- Codex then gets one small scoped look at the relayer's last change (23abb28..final), so the head sent to the chief has been read whole.
- After that the round is closed. Anything any reader finds later goes to the chief as text first, at any severity, and is not fixed without the chief.
- **Chief, 11-24.** The wrapped socket error (the MEDIUM from Codex's scoped look) is fixed now: one fix commit, test first, plus its mutation. Codex then gets one last small look at that commit only. Any MEDIUM or LOW from that look becomes a todo with no code change; a HIGH goes to the chief.
