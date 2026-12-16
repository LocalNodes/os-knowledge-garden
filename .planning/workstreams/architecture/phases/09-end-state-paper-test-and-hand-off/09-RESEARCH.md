# Phase 9: End-state paper test and hand-off - Research

**Lead note 2026-11-24 (fifth lead): superseded passages; the plans and 09-VALIDATION.md govern.** This research was finished before the owner's fee words (sentence A), ARCH-13 option C and the lead's status overrides. Superseded: the fixed-names paragraph and the 6.2 table rows for ARCH-03 ("answered by F2 and F1": now "answered by F7, F2 and F1"), ARCH-06 ("ruled": now "closed as a working assumption", the lead's reading of F21) and ARCH-13 (option A: now option C); the script's V7 strings and their selftest cases for the same; 3.2's replacement form for ARCH-03; section 8's ARCH-03 row. See 09-CONTEXT D-13a (A)-(D). Phase 4's fee lines also carry correction E3. Not re-researched.

**Researched:** 2026-11-24 (desktop clock; read-only session, no runs, no network)
**Domain:** documents-only milestone (decision records, one bash check script, four hand-off notes). No product code, no packages.
**Confidence:** MEDIUM. File reading is thorough; every check below is "not run"; every code finding is "unverified, code reading".
**Valid until:** phases 1-8 execute (their records replace the plan-reading in section 1) or the register's last commit changes from `ec8be86b`, whichever comes first.

<user_constraints>
## User Constraints (from 09-CONTEXT.md; by D-id, not copied word for word, the size rule overrides)

### Locked Decisions
D-01 inputs at execution (sixteen files, stop with a named finding; keep CONTEXT ids and `ld(n)`; fall back to CONTEXT as amended and say so in the cell). D-02 draft grid is a start, re-checked per cell. D-03 TEST-03 risks to the chief now and in the record, label "from research, not re-checked". D-04 decision or `GAP #n`, one owner per gap. D-05 nine cases x nine areas, web3 on and web3 off tables; gathering in two forms G and S; fellowship web3-off first. D-06 one "where private starts" table, resolves nothing. D-07 anonymous fellowship (W19 an exploration he named; no "fellowships must not" wording). D-08 gathering that ends (lifecycle unowned (chief), proposed platform lane, not designed). D-09 tool library (link out; gap #8, #9). D-10 the 26-gap list. D-11 conflicts X1-X5 placed (X4 decided by the lead). D-12 pre-execution corrections E1, E2, X4, X5. D-13 stale text, insert-only dated notes in this folder only. D-14 BUILD-GUIDANCE fixed at discuss; phase 9 verifies it read-only. D-15 four hand-off files. D-16 build order, web3-off first. D-17 no folded todos. D-18 rulings check by row id, whole row, one uniform pass; re-run all eight `NN-checks.sh all` at phase 9's head; ARCH-01..13 table. D-19 no new owner question file. D-20 record dated by the desktop clock at execution; the script never reads the clock to fail; exempts quoted outside dates (at least 2026-12-09).

### Claude's Discretion
Section order, grid file split (one record or record plus annex), table shapes, check script form, following phases 5 to 8. (Recommendation below: ONE record file.)

### Deferred Ideas (OUT OF SCOPE)
Designing the group lifecycle (#2); unparking W19 beyond the paper test; network research (EAS deployments, Open Social 14's road to Drupal 11, Drupal 10 extended support, sign-in service address per person, `group_permissions` hiding a member list from members, Hats term limits); legal points for him and counsel only.
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| TEST-01 | Whole model walked for six groups plus gathering, tool library, fellowship, each with web3-off row, every gap with an owner | Sections 1 (inputs and fixed row labels), 2 (gap audit, plus gaps the plans hand over that D-10 lacks), 4 (the three walks), grid and gap checks V2-V4 |
| TEST-02 | Hand-off notes for four lanes, numbered decisions and build order, web3-off first | Section 7 (outline, BUILD-GUIDANCE map, two order problems), check V5 |
| TEST-03 | Cross-cutting risks to the chief: Drupal 10 EOL, EAS per network, F16 | Section 5, check V6 |
</phase_requirements>

## Project Constraints (from CLAUDE.md and the user's memory index)

- CLAUDE.md: documents-only phase touches none of `html/`, `docker/`, `scripts/`, `composer.*`, `patches/`, `config/install`, `config/sync/`; no `hook_update_N`, no `drush config:set`, no `drush deploy` or `cim`. [VERIFIED: CLAUDE.md "Config Management", read in the prompt]
- Memory: code-reading leak findings are labelled unverified and never rated HIGH without a run; check `hook_views_data` before `plugin_id` (memory `code-reading-findings-unverified`). Member-facing labels use plain words, technical facts only in a "How this works" disclosure (memory `plain-words-for-visitors`). Members never pay fees from their own wallet; no own-wallet path on group-fund screens (memory `no-user-gas`). A reviewer's HIGH after a fix round goes to the laptop lead, never moved to a todo by the chief (memory `reviewer-high-after-fix-round`).
- Lane rule repeated by every phase plan: never touch `.planning/workstreams/v4/`, the register, `.planning/config.json`, `.planning/todos/`, the questions folder; commit by explicit path; do not commit `state.json` or `.verification-ledger.json`.

## Summary

Phase 9 writes one decision record, one check script, one record-check file and four hand-off files, then inserts dated notes in six lane files. It reads sixteen files that do not exist yet (eight records, eight record checks) plus eight check scripts. Their names, headings and fixed row labels are fixed by the phase 1-8 plans and are listed in section 1, so the phase 9 plans can be written against them now.

This research found nine things CONTEXT does not say (details in the sections named): (1) D-12's E1 list covers about half the lines phase 4 plans carry, and phase 4's check V4b is defined in `04-RESEARCH.md:424` and its planted case in `:455`, so the script copy in plan 04-01 inherits it (section 3). (2) Plan 04-04:105 replaces the V4-NOTES paragraph that D-13 wants phase 9 to annotate, so that line will not exist at phase 9 time: find by content (section 8). (3) Phase 1 plans write ARCH-05, ARCH-07, ARCH-09 and G13/ARCH-01 as "not yet answered"; `MILESTONE-ASSUMPTIONS.md` section 4a already carries a reading rule for them, so list it, do not fix it (section 3, X6). (4) Plans 06 and 07 hand gaps to phase 9 that D-10 lacks; do not hard-code 26 (section 2). (5) D-10 gives two owners or none of the allowed set for #1, #4, #12, #15, #25 (section 2). (6) Conflict labels X1-X5 collide with register rows X1-X6 (section 6). (7) The register on this branch equals main at `ec8be86b`; older plan notes saying the branch is behind main are stale (section 6). (8) D-16's order has two problems: the anchor is paid by the fee wallet but listed before it; the decision link needs the decision engine but the funds lane starts after only steps 1-3 (section 7). (9) The draft grid's fellowship Roles cell omits GAP #10 although FEATURES names the fellowship for term-limited roles (section 4).

**Primary recommendation:** one record file `09-DECISION-RECORD.md` with the fixed outline in section 9, one script `09-checks.sh` built from the block in section 9 (plan time: not run, `bash -n` not run either), four hand-off files with the fixed outline in section 7, and a rulings pass keyed on the dated token `ID (MM-DD)` so id collisions cannot fire it.

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Walk-through grid, gap list, risks, rulings check | Planning documents (lane folder) | none | No runtime tier exists; every output is Markdown or a shell check on Markdown |
| Hand-off notes | Planning documents | the four build lanes (readers) | Lanes read, never edited by phase 9 |
| Insert-only notes | Lane files (`MILESTONE-ASSUMPTIONS`, `STATE`, `V4-NOTES`, `TODO-MAP`, `ROADMAP`, `REQUIREMENTS`) | chief reads | Never `v4/`, register, todos, questions folder |

## Standard Stack

No packages are installed. Tools: bash, grep -E, awk, perl, git, `sed` (document greps only). [CITED: 08-RESEARCH.md "Environment Availability": bash 5.2.21, GNU grep 3.11, mawk 1.3.4, perl 5.38.2, git 2.43.0]. Observed this session, not a run of any phase check: the tool shell's `grep` is ugrep and rejects `.{0,80}` with "exceeds complexity limits" (use `-P` for context windows, never in the script); the tool shell's `awk` is mawk and rejects `exp` as a variable name and `IGNORECASE` is silently ignored. The script below uses plain awk, `tolower()`, `grep -E` without bounded context windows, and `perl -pe` for the strip list, as phase 8's did.

**Package Legitimacy Audit:** not applicable (no external package is installed by this phase). Packages removed: none. Packages flagged: none.

## 1. Inputs at execution (D-01, D-02)

### 1.1 Files each phase produces (from `files_modified` in each PLAN's frontmatter)

| Phase | Record | Record check (ends `Result: PASS`, has `HEAD:` line) | Script | Script spec |
|---|---|---|---|---|
| 1 | `phases/01-kinds-templates-and-the-group-record/01-DECISION-RECORD.md` | `01-RECORD-CHECK.md` (01-03) | `01-checks.sh` (01-01) | V1-V7, no selftest; also `01-WORDING-MOCKUP-BRIEF.md`, `closed/ARCH-09-per-kind-wording.md` |
| 2 | `02-...//02-DECISION-RECORD.md` | `02-RECORD-CHECK.md` (02-03) | `02-checks.sh` (02-01) | V1-V8, no selftest |
| 3 | `03-DECISION-RECORD.md` | `03-RECORD-CHECK.md` (03-04) | `03-checks.sh` | V1-V10, `selftest: caught 24 of 24` (03-04) |
| 4 | `04-DECISION-RECORD.md` | `04-RECORD-CHECK.md` (04-04) | `04-checks.sh` | V1-V13 (V4b), `selftest: caught 20 of 20`, V6 prints `notes ok` |
| 5 | `05-DECISION-RECORD.md` | `05-RECORD-CHECK.md` (05-04) | `05-checks.sh` | V1-V11, `caught 39 of 39` |
| 6 | `06-DECISION-RECORD.md` | `06-RECORD-CHECK.md` (06-04) | `06-checks.sh` | V1-V13, `caught 21 of 21` |
| 7 | `07-DECISION-RECORD.md` | `07-RECORD-CHECK.md` (07-04) | `07-checks.sh` | V1-V13, `caught 37 of 37` |
| 8 | `08-DECISION-RECORD.md` | `08-RECORD-CHECK.md` (08-04) | `08-checks.sh` | V1-V13, `caught 53 of 53` (08-RESEARCH's plan-time run says 46; 08-04's acceptance says 53) |

[VERIFIED: frontmatter `files_modified` of 01-01..08-04 PLAN files, opened this session; selftest counts from `grep 'caught N of N'` over the plans.] Phase 8's 08-04 does not list its record in `files_modified` (only V4-NOTES, TODO-MAP, `08-RECORD-CHECK.md`) but its check run reads `08-DECISION-RECORD.md`. Phase 6's 06-03 writes only `ARCH-12-matching-pool-legal-view.md` and the two lane notes (no record-check there; 06-04 writes `06-RECORD-CHECK.md`). The selftest counts are the plans' targets, not observed. Phase 1 and 2 have no selftest, so D-18's "re-run all eight `NN-checks.sh all`" gives a selftest line for six phases only. Write the stamp as "selftest: six of eight phases have one".

The folder names are `01-kinds-templates-and-the-group-record`, `02-roles-role-tokens-and-source-of-truth`, `03-features-decisions-without-a-fund-one-way-to-spend`, `04-community-safe-handover-ladder-and-fee-wallet`, `05-public-consensus-record`, `06-funding-rounds-with-real-money`, `07-directory-and-organisation-record`, `08-sharing-public-pages-between-sites` (listing printed this session); the script finds them with `ls -d .../NN-*/`.

### 1.2 Where each record keeps what phase 9 harvests

| Phase | Rulings table | Paper test (fixed first cells) | Owner questions | Conflicts / corrections | Hand-off labels |
|---|---|---|---|---|---|
| 1 | `## 1. Owner rulings this record rests on` (18+ rows `ID (MM-DD)`; hdr `Ruling \| His words (from the register) \| Register row \| What it fixes`) | `### 13.1 Six groups, each with a web3-off row`: 12 rows `co-op house`, `market vendor`, `maker space studio`, `meetup chapter`, `online guild`, `giving project` each + `<name>, web3-off`; `### 13.2 Stress cases for phase 9` | `## 14. Owner questions carried` (ARCH-05, 07, 09 all "not yet answered") | `## 16. Corrections from research and where they land` (C1-C8) | `## 15. Hand-offs`; label table `### 7.3` has rows `Community gathering`, `Anonymous fellowship`; spike cards S2, S3, S10 |
| 2 | `## 1.` (17 rows) | `### 9.1` 12 rows (same labels); `### 9.2 Gaps found` | `## 10. Owner questions and lane decisions carried` | `## 11. Build-lane conflicts and hand-offs`, `## 12. Corrections...` | in 11; spikes S6, S9, S11, S12 |
| 3 | `## 1.` (24 rulings + `F21 note (11-24)` + `ARCH-06 (11-24)`) | `### 9.1` 12 rows; `### 9.2 Gaps found`; `### 2.3` matrix has column `Shared pages` | `## 10.` (hdr `Question \| Status \| How this record depends on it \| What changes if he answers otherwise`) | `## 11.`, `## 12.` | in 11; spikes S13-S15 |
| 4 | `## 1.` (19 rows; hdr words = "register column 3" = awk `$4`) | `### 9.1 Six groups and a single group`: 14 rows `<six>` + `, web3-off`, then `single group`, `single group, web3-off`; `### 9.2 Gaps found` (04-03:126) | `## 10. Owner questions and lead decisions carried` (hdr `Item \| Status \| Reason \| Where it lands`) | `## 11.`, `## 12.` rows `C1`-`C14`; ladder tables 4.2, 4.3 | in 11; spikes S4, S16-S20 |
| 5 | `## 1. Rulings this record rests on` (17 rows, 5 cols incl. `Register line`) | `## Paper test` 13 rows (six + six web3-off + `private group`); `### 4.7` privacy cases | `## 7. Owner questions, counsel item and working assumptions` (ARCH-10, 11, 08, (withheld from the public copy: a legal question), launch network; assumptions A1-A7) | `## Reconciliation`; `## 9. Corrections` C1-C14 | `## 8. Hand-offs and build-lane conflicts`: labels `SITE-ID-PER-ROW`, `EXPORT-MOVE-SALT`, `DOWNLOAD-PAGE`, `S1-CARD`, `S5-CARD` |
| 6 | `## Register quotes` (22 rows) | `## Paper test` 7 rows (six + `web3-off`) | `## 8. Owner questions, counsel and working assumptions` (ARCH-02, 12, 13, `Launch network`, `Pool amount`, `Pool ceiling`, `Counsel's questions`) | `## Conflicts` (1-14), `## Corrections to earlier research` | `## 9. Hand-offs`: `GIFT-ROW`, `ROUND-PAYOUT-CLASS`, `COIN-REGISTRY`, `V4-251-FEE`, `S8-CARD`, `QF-VECTORS`, `COUNSEL-LIST` |
| 7 | `## Register quotes` (21 rows) | `## Paper test` 7 rows; `## Places a non-public group's name must not appear` | `## 8. Owner sort and working assumptions (D-17)` | `## Conflicts` (1-12), `## Corrections...` | `## 9. Hand-offs (D-18)`: `DIR-V4-DAO`, `DIR-TODO-MAP`, `DIR-MA-LINE`, `DIR-03-NOTE`, `DIR-G6-PHASE8` |
| 8 | `## Register quotes` (13 rows) | `## Paper test` 8 rows (six + `web3-off` + `members-only or secret group`) | `## 10. Owner sort (D-15)` | `## Conflicts` (1-8), `## Corrections...` | `## 11. Hand-offs (D-16)`: `FED-V4-FED01`, `FED-STALE-C`, `FED-ARCH-296`, `FED-TODO-SPIKE`, `DIR-G6-PHASE8` |

[VERIFIED: fixed outlines and table shapes in 01-01-PLAN:76-91, 02-01-PLAN:77-96, 03-01-PLAN:76-100, 04-01-PLAN:92-113, 05-01-PLAN:75-96, 06-01-PLAN:84-110, 07-01-PLAN:79-103, 08-01-PLAN:79-111; the quoted headings are copied from those lines.] The record outline is written in each plan's context block; the executor may drift, so the phase 9 script locates sections by heading START (phase 8's `sec()` idiom), never by number alone.

Two traps: phase 4's table header says "register column 3" for the words cell (awk `$4`) while phases 5-8 say "third pipe column" for the ruling cell (awk `$3`). Phase 9's uniform pass must not rely on column words; it compares every cell to the whole register row as a fixed string (section 6). Phase 2 plan 02-02:150 writes `H4 (11-13, 11-20)` with two dates; the token regex in V7 matches only `ID (MM-DD)`, so such a form is read as no match and must be listed by hand (the 02 record may have fixed it).

### 1.3 What a later phase edits in an earlier phase's area (checks that can go stale)

| Later plan | Edits | Earlier record or check it touches |
|---|---|---|
| 01-03 | V4-NOTES, TODO-MAP; writes `closed/ARCH-09-per-kind-wording.md` | 07/08 V10 compare the questions folder; `closed/ARCH-09` does not exist now [VERIFIED: `ls closed/` printed ARCH-01..07, 13, EXPORT-01] |
| 02-03 | V4-NOTES, TODO-MAP | 02's own V |
| 03-04 | V4-NOTES §5 sub-section, TODO-MAP section, BUILD-GUIDANCE §2, §6 | 03 V11 reads them |
| 04-04 | V4-NOTES (§1 paragraph replaced, `04-04-PLAN:105`), TODO-MAP, `research/ARCHITECTURE.md` 6.2-6.4 (dated notes), `02-CONTEXT.md` (note under D-02), BUILD-GUIDANCE | 02-CONTEXT is read by no 02 check (02 V list reads register, TODO-MAP, V4-NOTES); 04 V6 `notes ok` |
| 05-03 | ARCH-10, ARCH-11 question files, V4-NOTES, TODO-MAP, `ROADMAP.md` (phase 5 research-flags line), `03-CONTEXT.md` (superseded notes under D-06 and conflict 7) | 03's checks read BUILD-GUIDANCE, MILESTONE-ASSUMPTIONS, not 03-CONTEXT; 05 V reads QDIR |
| 05-04 | BUILD-GUIDANCE, V4-NOTES, TODO-MAP, edits ARCH-10/11 files again | |
| 06-03 | writes `ARCH-12-matching-pool-legal-view.md`, V4-NOTES, TODO-MAP | |
| 06-04 | BUILD-GUIDANCE (`ROUND-PAYOUT-CLASS` is already there) | |
| 07-04 | V4-NOTES, TODO-MAP, `MILESTONE-ASSUMPTIONS.md` (two in-line edits `(line 296)` to `(line 301; DIR-MA-LINE, architecture phase 7)` in the bullet beginning "Still his, per the register" and in row L10), `03-CONTEXT.md` (dated note) | 07 V11 reads V4-NOTES, TODO-MAP, MILESTONE-ASSUMPTIONS, BUILD-GUIDANCE, `03-*/*.md` for its five labels; 07-04 acceptance wants `grep -c 'line 296' MILESTONE-ASSUMPTIONS.md` == 0 |
| 08-04 | V4-NOTES, TODO-MAP | 08 V11 reads the same four files for `FED-V4-FED01`, `FED-TODO-SPIKE` |

[VERIFIED: `files_modified` lists; 07-04-PLAN:108, :115, :123 for the two edits.] All of these are additions except 07-04's two citation edits, so phase 9 notes must not add the string `line 296` anywhere in MILESTONE-ASSUMPTIONS (V11 below). Presence checks (labels in V4-NOTES and others) stay green after phase 9's insert-only notes; absence checks (forbidden words) can go red if a phase 9 note quotes them, which is why D-18's single re-run must come AFTER the D-13 inserts in the plan order.

**Register:** `git log -1 --format=%h -- .planning/RULINGS-REGISTER.md` printed `ec8be86b` on this branch and on `main` [VERIFIED: command output this session]. Plan notes saying "this branch's register is behind main" (01-01-PLAN:331 area, 03-04-PLAN:228) were true when written and are stale now; D-18 should stamp both and stop if they differ (V1).

## 2. Gap list audit (D-10)

Legend. "Cited lines verified" = I opened the line and it says what D-10 says. "Closed by plan" = the plan line writes or records it at execution. "Open for revision" = no plan line found by keyword search AND reading the plan line that writes the owning record's gap list (02-02:185, 03-03:133, 04-03:126, 08-03:125); phase 9's record lists it as open for that record's next revision (D-10 last line). Owner column is D-10's, then the single owner proposed for D-04's allowed set. "Rest of line" cells are labelled "unverified, code reading" where they cite code.

| # | Cited lines verified | Closed by plan or still open | D-10 owner -> single owner for the table |
|---|---|---|---|
| 1 | yes: 01-CONTEXT:96 "Community templates for makerspace, meetup/network, guild and giving project (build lanes, after his look at the meetup defaults)." | recorded as deferred: 01-01-PLAN:315 "listed as deferred in record section 15" | "platform and demos lanes; meetup waits on his look" -> `platform lane`; note demos lane and MEETUP-DEFAULTS (his) in the Where column |
| 2 | yes: FEATURES:122 "a group lifecycle (open, running, closed, archived)", :412 "Group lifecycle (a gathering closes): no design on file." | 01-01-PLAN:315 lists "a group lifecycle" as deferred; nothing designs it | `unowned (chief)`, Proposed owner column `platform lane` |
| 3 | yes (reading): 04-CONTEXT D-11 end threshold "against the number of Group Safes that can actually act", D-14 leaving; ld(3) in 04-01-PLAN:81-84 | open for phase 4 record: 04-03-PLAN:126 (9.2) and 04-02-PLAN:128 (4.7) say nothing on a gathering whose group dispersed | `phase 4 record` |
| 4 | yes: 03-RESEARCH C7 "once a Safe exists for the group, the fund can only be paused, never off" | open: no 03/04 plan line on leftover money at close | `funds lane` (export lane for the site form, X3, in the Where column) |
| 5 | yes, but C4 is a research correction, not a CONTEXT item: 08-RESEARCH:53 "cannot tell (5xx, timeout, DNS, challenge: hide and retry)" and :182 "after N such pulls (a setting) hide the site's copies" | open: 08 plans set N but no end to the retry (08-RESEARCH:299 A2 only sets the interval) | `phase 8 record` |
| 6 | partly: 07-CONTEXT D-05 lists four states; "Inactive" appears as a display line | partly closed: 07-01-PLAN:85 gives `### 2.2 Last checked, Inactive and stale entries`, :185/:190 give "Inactive since ‹date›"; an "Ended" entry for a gathering is not planned | `phase 7 record` (check its 2.2 for "Ended") |
| 7 | yes: PITFALLS:508 "Per-member hat mints one at a time \| Join queue backlog \| Batch mints (exists), daily cap \| A burst of joins (a gathering, a meetup sign-up)" | open: no `attendee` hit in any 02 plan | `phase 2 record` |
| 8 | yes: FEATURES:189 anti-feature "An item-lending catalogue under the name "Library" ... LINK to a lending system" | open: no "provided elsewhere" state in any 03 plan | `phase 3 record` |
| 9 | yes (same line) | open; F24 as amended 11-20 "OFF by default" [VERIFIED: RULINGS-REGISTER.md:166, status cell] | `funds lane` |
| 10 | yes: FEATURES:170 "Term-limited roles (rotating service positions) \| Fellowship, co-op, tenant union"; :42 | open: no 02 plan hit on "term-limited" | `phase 2 record` |
| 11 | yes: ARCHITECTURE:162 "a kind where "member" may not see the member list ... The paper test (phase 9) should look for exactly that case. OWNER decides K1, K2 or K3" | recorded: 01-02-PLAN:190 (13.2 names the fellowship, spike S2 or a K3 type) and 02-02-PLAN:185 (9.2) | `phase 1 record` |
| 12 | yes (reading): 02-CONTEXT:41 D-16 covers tokens; PITFALLS R2 "Safe owner lists are public too" | open: 04-02-PLAN:128 covers a Group Safe owner being public, not a members-only group's approvers; no 02 plan line | `phase 2 record` (funds lane in the Where column) |
| 13 | yes (reading): PITFALLS:69 R2 "one sign-in wallet across groups, the addresses also link one person's groups"; register S9 | recorded as his: ARCH-10 file | `already his: ARCH-10` |
| 14 | yes: `localnodes_platform.info.yml:41` reads `  - social:social_profile_privacy` [VERIFIED: file read this session, line range as cited in the cell] (per-group vs site-wide behaviour: unverified, code reading) | open: no plan hit | `platform lane` |
| 15 | yes (reading): 05-02-PLAN:88 "Open Social blocks rather than deletes a cancelled account by default" | closed by plan: 05-02/05-03 4.5, TODO-MAP erasure item (05-03 files_modified) | `already his: TODO-MAP erasure item (phase 5 record 4.5), with counsel` |
| 16 | yes: 06-CONTEXT D-08 "Cannot receive: ... a secret or members-only group"; 07-CONTEXT D-11 "For a `community` or members-only group the directory shows nothing" | open: nothing in 06 plans on a public round page naming a `community` recipient | `phase 6 record` |
| 17 | yes: 03-CONTEXT:102 co-op house row ends "Later, join page only"; 08-CONTEXT D-14 "co-op house: nothing" | open: no 03 plan line on the join-page text; 03-01-PLAN:209 sets the matrix | `phase 3 record` (note: phase 8 D-14 governs) |
| 18 | yes: 04-01-PLAN:81-84 ld(4) and ld(2) against 04-CONTEXT D-16 | partly recorded: 04-02-PLAN:128 states the member-vote position; it does not name the clash with D-16's "wearers are Group Safes" | `phase 4 record` |
| 19 | yes (reading): 04-CONTEXT D-02 creation is an organiser step | closed by plan: 03-01-PLAN:209 "'Fund D' switches the fund on in the template, which offers set-up at once and makes no fund until the group's organisers confirm" | `phase 3 record` (legend present in plan) |
| 20 | yes: FEATURES §7 item 3 "Who may see a vendor's records" (§7 is a numbered list; "§7.3" means item 3) | open | `phase 2 record` |
| 21 | yes: FEATURES §7 item 4 ""Supporter" role for a giving project ... a roles decision" | open | `phase 2 record` |
| 22 | yes: FEATURES:42 "a tool certification (maker space)" | open | `phase 2 record` |
| 23 | yes: 06-01-PLAN:200 "meetup chapter: same site only" | closed by plan (stated limit in the paper test) | `phase 6 record` |
| 24 | yes: INDEX (c) ARCH-08; pilot-gate todo "Before any pilot site has a members-only or secret group with voting turned on" | recorded as his | `already his: ARCH-08` |
| 25 | yes: 02-CONTEXT:41 amended 2026-11-24 note (conflict X4) | closed by the lead's revision blocks 02-02-PLAN:268-272 and 02-03-PLAN:211-214 ("Write B as "if he picks B""); lines :23, :140, :185, :189 of 02-02 still carry the unconditional guard | `phase 2 record` |
| 26 | n/a (a design item) | open: `helper question` appears only in 01-02-PLAN:94 (7.4, four questions copied verbatim); the label-table rows `Community gathering`, `Anonymous fellowship` are in 7.3 but no helper question about a public meeting list | `phase 1 record` |

**Cannot be audited here:** 02-02 plan text for #7, #10, #12, #20-22 was searched by keyword only; the record's own 9.2 may add them. At execution each record is read, not each plan.

### 2.1 Gaps the plans hand to phase 9 that D-10 lacks (number them #27 onward)

| New | Where | Text | Proposed owner |
|---|---|---|---|
| #27 | 06-01-PLAN:200, 06-02-PLAN:129 | "whether a members-only house may still show a project page is recorded as a gap for architecture phase 9" | `phase 6 record` |
| #28 | 07-02-PLAN:22, 07-03-PLAN:118 (1) | four of six groups have no domain and stay "Written by the directory" (research C11, accepted with a "Their group page" link; "for phase 9") | `phase 7 record` |
| #29 | 07-03-PLAN:118 (2) | a studio on its space's domain and a chapter on its network's domain cannot claim (CL-6) | `phase 7 record` |
| #30 | 07-03-PLAN:118 (3) | the chapter's link to its group page on the network's site waits for phase 8's public list | `phase 8 record` |
| #31+ | each record's own `Gaps found` or `Gaps` column: 02-02:185, 03-03:133 (twelve items, including "the stream checks the profile-stream-guard worker had not finished"), 04-03:126 ("waiting for the fee service", the 1-of-1 lock-out, the unowned `group_treasury` journal slot), 08-03:125 ("any gap phase 9 finds comes back as a correction to this record") | harvest at execution; give each a number and one owner |

[VERIFIED: the plan lines quoted.] Keep D-10's numbers 1-26 unchanged (BUILD-GUIDANCE, V4-NOTES and CONTEXT cite them); append new ones. The script requires at least 26 rows, numbered once each, never "exactly 26".

Also flagged, for the Roles cell of the fellowship row: the draft grid has `2 D-16; #12, #25`; FEATURES:42 and :170 name the fellowship for term-limited roles, so the cell should also carry `GAP #10`. [VERIFIED: FEATURES:42 "(fellowship)" and :170 table row.]

Owner values for D-04's allowed set: `phase N record` (N = 1-8), `v4 phase NN`, `platform lane`, `funds lane`, `sign-up lane`, `demos lane`, `export lane`, `unowned (chief)` (with a separate "Proposed owner" cell), `already his: <named file or INDEX line>`. D-10's items with two owners (#1, #4, #12) take the first; the second goes in the Where cell. #15 is "already his" (TODO-MAP erasure item, him and counsel). #25 is decided (D-11 X4) but numbered; its owner is the phase 2 record, status "decided".

## 3. Conflicts and pre-execution corrections (D-06, D-11, D-12)

### 3.1 Conflicts X1-X5 verified

| X | CONTEXT claim | Verified against | Result |
|---|---|---|---|
| X1 | "private" starts at different places per phase | 02-CONTEXT:41 D-16 ("non-public group (house, studio)... a secret (members-only) group cannot turn token voting on"), 06 D-08, 07 D-11, 08 D-02/D-14, 05 D-10/D-12, 04 D-13 (all read) | confirmed; table in 3.3 |
| X2 | 03-CONTEXT:102 "join page only" vs 08 D-14 "nothing" | both read | confirmed; 08 D-14 governs; gap #17 |
| X3 | 3 D-06 anchors every method vs 5 D-07 does not anchor published votes; resolved by 05-03's superseded note under 3 D-06 | 05-03-PLAN:28 "03-CONTEXT gains one superseded note under its D-06 bullet and one under conflict 7" | confirmed; closed by plan 05-03 |
| X4 | secret-group guard vs "nothing blocked" | 02-CONTEXT:41 amended note present; 02-02-PLAN:268-272 "Lead revision (2026-11-24, ARCH-08, binding on the tasks above)" and 02-03-PLAN:211-214; 03-01-PLAN:352-358 has the same block | already handled at plan level; text lines still stand (see 3.2) |
| X5 | ld(4) vs D-16 and ld(2) | 04-01-PLAN:81-84 | confirmed; gap #18, phase 4 record |

### 3.2 D-12 corrections: every exact plan line, with replacement forms

**E1 (phase 4: "ARCH-03 (not yet answered)" and "ARCH-07 (not yet answered)").** D-12 lists 04-01:92, :121; 04-02:63, :106, :143; 04-03:24, :127-130, :142; 04-04:79, :105, :111. The lines carrying `ARCH-03` or `ARCH-07` found this session [VERIFIED: awk match over 04-01..04-04 PLAN files, lines as listed]:

- 04-01-PLAN: 25, 73, 88, 92, 121, 155, 172, 254, 268, 282, 283, 284, 287, 291, 295, 302, 306, 359
- 04-02-PLAN: 23, 63, 84, 91, 106, 143
- 04-03-PLAN: 24, 61, 120, 127, 128, 130 04-03-PLAN:142 (on D-12's list) carries no ARCH id: it is the `<fails_when>` text "non-zero exit: quick prints a finding (an ARCH question row without "not yet answered", F16 beside the forbidden word, ..." [VERIFIED: 04-03-PLAN.md:142], so E1's form applies to it through that generic test.
- 04-04-PLAN: 79, 105, 111, 144
- 04-VALIDATION.md: 27
- 04-RESEARCH.md: 18, 22, 25, 41, 63, 78, 96, 180, 188, 191, 252, 340, 369, **424** (V4b: `grep -nE '\b(ARCH-03|ARCH-07|ARCH-08)\b' "$REC" | grep -v 'not yet answered' | sed 's/^/V4b UNANSWERED /'`), **455** (planted case `plant "ARCH-03 unqualified" ...`)

D-12's list names 04-03:142, which has no ARCH-03/07 hit in this search (line 142 may carry the same text without the id; check) and misses 04-01:25, :172, :254, :268, :287, :291, :295, :302, :306; 04-02:23, :91; 04-03:61, :127, :128; 04-04:144; 04-VALIDATION:27; and the whole V4b definition in 04-RESEARCH. Plan 04-01 copies research's script ("research's script ... with its fixed strings, function bodies and 17 planted cases unchanged", 04-01-PLAN:159), so 04-checks.sh will enforce the stale form unless plan 04-01 is revised first. 04-CONTEXT:26 already carries the dated correction note (fifth lead, E1) with the replacement forms. [VERIFIED: 04-CONTEXT.md:26.]

Replacement forms (quoted from 04-CONTEXT:26): `ARCH-03 (answered by F2 and F1, 11-24)`; `ARCH-07 (closed as working assumption A, 11-24)`; ARCH-08 keeps "not yet answered". V4b changes to: every line naming ARCH-08 has "not yet answered"; every line naming ARCH-03 has "answered by F2 and F1"; every line naming ARCH-07 has "closed as working assumption A". The planted case at 04-RESEARCH:455 changes to plant "ARCH-08 unqualified". Plan 04-01:92's heading rule ("No heading names ARCH-03, ARCH-07 or ARCH-08") can stay. Also, plan text "working assumption C" for ARCH-03 means option C (address fixed at set-up, created on first use) = lane design D-06 to D-08, which stays; what changes is who pays (the community's fee wallet through the fee service route, lead decision 7, INDEX (a)).

**E2 (visibility rule is "his question, the lead's decision", never "owner ruling").** D-12 lists 01-CONTEXT:36, 01-01-PLAN:331, ROADMAP:102, REQUIREMENTS:33, V4-NOTES:32, MILESTONE-ASSUMPTIONS:37. Findings:

- ROADMAP:102 contains "owner ruling 11-24 late" after "proposal's own visibility" [VERIFIED: MILESTONE-ASSUMPTIONS.md:36-37]. REQUIREMENTS:33 contains "owner ruling 11-24 late" [VERIFIED: REQUIREMENTS.md:33]. V4-NOTES:32 begins "Proposal and decision visibility (owner ruling 11-24, late, relayed by the chief)" [VERIFIED: V4-NOTES.md:32]. 01-CONTEXT:36 contains "**Owner ruling 11-24, late (via the chief; register ...** [VERIFIED: 01-CONTEXT.md:36].
- 01-01-PLAN:331 says "under the visibility ruling" (not the phrase "owner ruling"); 01-01-PLAN:326 already tells the executor to write that D-12's label is superseded by MILESTONE-ASSUMPTIONS §1 "which records the rule as the lead's decision on his words". So phase 1 is already handled at plan level.
- MILESTONE-ASSUMPTIONS:37 as printed contains NO "owner ruling" string; it already says "on main the D19 row now carries his words and records the rule as "Lead's decision on that"". Its only fault is placement: it sits under `## 1. Already ruled: quoted, never to be called open (H30)`. The D-13 dated note says "this entry sits under section 1 but is the lead's decision on his question; the owner's part is the question".
- A sweep for `owner ruling|visibility ruling|his ruling` near visibility words hit about 60 lines in the workstream; most are plan lines forbidding the phrase (05-01-PLAN:103-104, 03-01-PLAN:105-110). Genuine extra mislabels found: 03-CONTEXT:123 "already rewritten to the visibility ruling (11-24 late)", 05-CONTEXT:16 "the visibility ruling (register D19 row, "Lead's decision on that")". 03-CONTEXT:40 says "the chief relayed it as his ruling" in a sentence that records the register's wording, acceptable. The record lists these; phase 9 does not edit them (CONTEXT files are not in its write paths).

**X4:** 02-02-PLAN lines that still state the guard unconditionally: :23 (must_haves "secret groups waiting for the release"), :140 (7.1 "a secret group ... cannot turn token voting on until that release lands"), :185 (9.2 gap), :189 (releases owed). "While B holds" occurs once, at :144 (7.3). Replacement: "if he picks B, a secret group cannot turn token voting on until that release lands; while ARCH-08 is not yet answered nothing is blocked or hidden". The binding "Lead revision" block (02-02-PLAN:268-272, 02-03-PLAN:211-214) already instructs this, so the record must carry the revision; a line edit is optional. Phase 9 records: "X4 applied through the lead revision block; lines :23, :140, :185, :189 read under it".

**X5:** one line to the phase 4 record (gap #18), see 2.

### 3.3 New findings to list as conflicts (extend X1-X5; label them X6, X7 in the record)

- **X6 (phase 1 "not yet answered" for questions sorted (b)).** 01-01-PLAN:22, :127, :173, :181, :268; 01-02-PLAN:21, :23, :96, :144, :156, :165-166, :169, :192 (ARCH-05, ARCH-07, ARCH-09 each "not yet answered" in the 14 table), :240, :254 [VERIFIED: grep -n over 01-01 and 01-02 PLAN files, lines as listed]. INDEX sorts ARCH-05, ARCH-07, ARCH-09 as (b) closed. Mitigation already on file: MILESTONE-ASSUMPTIONS §4a "Records that say "not yet answered" for these read as "closed as a working assumption, 11-24"" (line 160 area) [VERIFIED: MILESTONE-ASSUMPTIONS.md:139-168 printed]. Phase 1's V4 forbids only the word "open" (01-RESEARCH:330, :343), and 01-02-PLAN:156/:165-166/:192 require the phrase, so a revision there is a lead call. Phase 9 lists it and states the reading rule; does not edit.
- **X7 (G13 in phase 1).** 01-01-PLAN:127 "G13 (11-23) (his question for phase 7 under ARCH-01, not yet answered)"; D-13 says G13 is "his choice, working assumption C". Same class as X6.
- The register rows themselves hold the word "Open": W19 status "Open (exploration).", G13 status "Open: own record or a Group is his to choose.", F31 "Open: needs his word." [VERIFIED: RULINGS-REGISTER.md:90, :173, :227]. The check must treat quoted status cells as exempt (marked region, section 9).

### 3.4 Draft of D-06's table: where "private" starts (surface x visibilities admitted)

Column vocabulary differs by surface: group-level values are `public`, `community`, `members` (phase 1 C3, "visibility `members`"; the legacy `closed_group`/`secret_group` types are not ours, unverified, code reading); item-level values are `public`, `community`, `group` (D19 row: "public, community, or group"). Say so in the table header.

| Surface | `public` | `community` | `members` / group-only | Deciding ids |
|---|---|---|---|---|
| Role tokens and voting set-up (opt-in note) | no note needed | opt-in with "How this works" note; consensus by default | opt-in; secret guard only if B on ARCH-08, nothing blocked meanwhile | 2 D-16 as amended 11-24; 3 D-04a; 5 D-12; X4 |
| Receiving a funding round gift | can receive (fund created by us, opt-in) | can receive (this is gap #16 against 7 D-11) | cannot receive | 6 D-08 |
| Directory link or name | linked and named only while group is `public` | nothing shown | nothing shown | 7 D-11, D-13 |
| Public page list for hubs | item `public` in a group the anonymous account can view | co-op row: nothing (the group clause is the only barrier; a kernel check is owed) | nothing, not even the name | 8 D-02 (amended), D-14; 1 D-11; register G1, G11 |
| A decision's public record | follows the decision's own visibility | follows the decision's visibility | follows it; while ARCH-08 is unanswered every group can still publish a vote | 5 D-10, D-12, D-13; 3 D-04a |
| Community Safe owner (a group becoming owner) | allowed | allowed | refused only if B on ARCH-08; nothing refused meanwhile | 4 D-13 (as amended with 5 D-12) |
| Search index and assistant | not decided here | not decided here | not decided here | 1 D-11 (one reader check) |

[Cells built from CONTEXT lines read this session: 02-CONTEXT:41; 06-CONTEXT D-08; 07-CONTEXT D-11; 08-CONTEXT D-02 and D-14; 05-CONTEXT D-10, D-12; 04-CONTEXT D-13; 03-CONTEXT D-04a.] The table resolves nothing and names gap #16 and #17 beside it. The last row is blank on purpose: no CONTEXT line decides the index or assistant beyond phase 1's single reader check.

## 4. Stress cases (D-07, D-08, D-09): cell content the record can copy

Rules for the three: designs nothing new; a cell with only a research seed or a deferred item reads `GAP #n`. Every walk names web3 on and web3 off. Decision ids below are the draft grid's (09-CONTEXT:113-123) and are re-checked against the executed records at execution (D-02); where a meaning is shown it is from the CONTEXT line or register row I read.

**Sources read this session.**
- W19: register row `W19`, ruling "One network he would ambitiously like to serve: anonymous recovery fellowships.", his words paraphrased: one last network he would ambitiously like to serve is anonymous recovery groups (AA, CA, NA and similar), date 11-06, status "Open (exploration)." [VERIFIED: RULINGS-REGISTER.md:227]. The todo (`.planning/todos/pending/2026-11-06-explore-anonymous-fellowships.md`) has `resolves_phase: after Phase 32 (host independence and exit)` and "Hard requirements (before any build or outreach)": anonymity first, membership is sensitive health information (Phase 32 is a prerequisite), no endorsement, the assistant never a sponsor, no outside contributions [VERIFIED: todo lines 1-30 read]. So the record writes W19 as "an exploration he named", never ruled, never open beside the id.
- E2: register row says "A community-run gathering is a community kind (the event itself can be a LocalNodes site)." with his words paraphrased: he was enthusiastic about the idea, and said conferences also seem like a natural fit (11-12; status "Planned, not built.") [VERIFIED: RULINGS-REGISTER.md:97]. Answer to the brief's question: YES, the register's ruling cell says the event itself can be a LocalNodes site; that is form S.
- Tool library: TA:145 "On the further kinds of community I listed (... tool libraries, food co-ops and mutual aid networks) he wrote that these are good. They go into the writing lane's label table (Job 64). No outreach to any of them." [VERIFIED: 25.3-TOM-ANSWERS-1112.md:145, file read only]. Not a register row; label it "his reply recorded in a v4 phase file, not a register row".
- FEATURES rows: §3.7 gathering ("Different from all six: it ends"; "Ticketing and payments are an anti-feature for us (link out)") [FEATURES:118-122]; §3.8 tool library ("Per-kind wording must be able to say "Guides" for documents and leave "Library" for lending") [FEATURES:124-127]; §3.9 fellowship ("Stays on paper; nothing here promises it can be served") [FEATURES:129-135]; §5.3 matrix rows [FEATURES:335-343]; §7 items 2 and 5 [FEATURES:406-417]. FEATURES:189 anti-feature row for the lending catalogue.
- PITFALLS R2 (:67-73): "Phase: P2, tested again in P9 on the anonymous fellowship"; Z1 (:434-438) "Each phase's paper test includes a row "web3 off" for every kind ... P9 checks"; Z2 (:440-444) chain words in member text, "the conflict is left for the owner"; :508 burst of joins. ARCHITECTURE:162 (K3 trigger: "a kind where "member" may not see the member list ... The paper test (phase 9) should look for exactly that case").

### 4.1 Gathering (G = a group on a community site; S = the whole site)

**Web3 off (G and S).** Kinds: E2; 1 D-03 (set-up record on a web3-off site), 1 D-08 (label row `Community gathering`, 01-02-PLAN:92) . Roles: 2 D-14 (web3-off roles), 2 D-05 catalogue; GAP #7 (attendee: group member or event enrolment only). Features: 3 D-01 ("not available on this site" for fund), events on; GAP #2 (no close or archive), GAP #8 (ticketing and payments link out: FEATURES:122; no "provided elsewhere" state). Spending: none on the site (3 D-01 hides the fund); money for the event is outside the site. Community Safe: 4 D-03 none. Record: 5 D-17 (kept by this site, unsigned), 3 D-04 (decisions engine web3 on or off) so the organising team's decisions are recorded; GAP #2 for "closed as record". Rounds: 6 D-19 (project page only). Directory: 7 D-15; GAP #6 (no "Ended" entry state). Sharing: 8 D-14; S only: GAP #5 (hub copies of a torn-down site hidden and retried with no end).
**Web3 on.** Kinds: E2, 1 D-08, GAP #2. Roles: 2 D-05; GAP #7 (a burst of joins mints tokens if voting is on; PITFALLS:508). Features: 3 D-01; GAP #2, GAP #8. Spending: 3 D-02 (a fund that holds money is paused, never off, 03-RESEARCH C7), 3 D-08; GAP #4 (leftover money at close: group form, who decides once the team disperses; site form, no close path for the Community Safe or the fee wallet's coin). Community Safe: G: 4 D-14 and GAP #3 (a gathering's Group Safe that became a Community Safe owner goes dormant after the event); S: 4 D-05, GAP #4. Record: 5 D-06 (one fingerprint per closed decision); S: 5 D-16 (moves and exports). Rounds: 6 D-04 by analogy (a group leaving with a running round), no round of its own. Directory: 7 D-05, GAP #6. Sharing: 8 D-05; S: GAP #5.
**Lifecycle walk (D-08).** G: fund paused; leftover money leaves by a decision with an amount (3 D-07, D-08); Community Safe owner removed afterwards (4 D-14; the end threshold must stay reachable, 4 D-11); open decisions close as withdrawn; hub copies follow the list (8 D-05). S: no close path for the Community Safe or the fee wallet's coin (GAP #4); hub copies retried with no end (GAP #5). Owner of GAP #2: `unowned (chief)`, proposed `platform lane`. The record designs none of it. [Gaps verified in section 2; the lifecycle steps are CONTEXT D-08 text.]

### 4.2 Tool library

**Web3 off.** Kinds: TA:145, 1 D-08, 1 D-09 (the "Library" word: per-kind wording says "Guides"); roles 2 D-05, D-06 (member, shift lead, keyholder: FEATURES:343 lists them; whether the catalogue has entries for them is read from the 02 record at execution, a new gap if not). Features: GAP #8 (phase 3 D-01's states have no "provided elsewhere"; lending and booking are a link out: FEATURES:189), 3 D-01 for the rest. Spending: none; deposits stay off the site. Community Safe: 4 D-03 none. Record: 5 D-17. Rounds: 6 D-19. Directory: 7 D-01, D-15, D-16. Sharing: 8 D-03 (the allow-list; a "catalogue link" is a link, not a page copy).
**Web3 on.** Spending: 3 D-07 (one shared check), D-08, D-09 (allowance OFF by default per register F24 amended 11-20 "the small-payment allowance is OFF by default"); GAP #9: a deposit refund needs a decision with an amount unless the group turned the allowance on; a deposit paid from a member's own wallet falls under F1 (11-03: "members never pay network fees or need test coins", his view that it is a user-experience hurdle members should not have to deal with) and 6 D-16 (gifts are not fee-sponsored; members never pay the fee: 06-CONTEXT.md:42) and the memory rule `no-user-gas` (no own-wallet path on group-fund screens). If anyone proposes the group holds deposits, that becomes his (money, legal): no question file is written (D-19). Community Safe: 4 D-13 / ld(4) (a group without a fund is not an owner). Record: 5 D-06. Rounds: 6 D-12 (takes part by opt-in). Directory: 7 D-16. Sharing: 8 D-03. Lender and borrower are not group roles (a link-out system holds them): no gap beyond #8.

### 4.3 Anonymous fellowship (web3-off walk FIRST, D-05)

**Web3 off (best fit).** Kinds: 1 D-03, 1 D-08, 1 D-12 (private is three settings); GAP #11 (member list hidden even from members: the K3 trigger or spike S2), GAP #26 (a public meeting list for a hidden group can only be a separate public group or site pages). Roles: 2 D-14; GAP #10 (term-limited service roles, FEATURES:170) and GAP #25 recorded as decided (X4). Features: 3 D-03 (fund and rounds off by choice; "Off by choice means the fellowship's own text asks for it; the shape stays open (G8)", FEATURES:345). Spending: none. Community Safe: 4 D-03 none. Record: 5 D-17 (kept by this site, never public or on-chain); sign-in stays password (register S9: "Sites with funds off keep password sign-in" [VERIFIED: RULINGS-REGISTER.md:71]); GAP #15 (erasure blocks a cancelled account rather than deleting it, 05-02-PLAN:88). Rounds: 6 D-19 (none). Directory: 7 D-08 (never Listed unless it asks), 7 D-15; GAP #14 (profile privacy hides fields site-wide, not per group; info.yml:41 enables `social_profile_privacy`). Sharing: 8 D-14 (members-only or secret group: nothing, not even the name).
**Web3 on: four leak routes, each a gap with an owner (D-07).** (1) A published vote: ARCH-08 (not yet answered), GAP #24, `already his: ARCH-08`, the laptop lead's pilot-gate todo covers pilots. (2) Approver addresses are public fund owners: GAP #12, `phase 2 record`, funds lane (PITFALLS:69 "Safe owner lists are public too"). (3) Opted-in member tokens: 2 D-16 (a non-public group's voting with member tokens is opt-in with the "How this works" note; secret guard only if B). (4) One wallet per account links a person's groups: GAP #13, `already his: ARCH-10` (R2 "the addresses also link one person's groups together"). D18's anchor count is public on purpose (register D18 status: "So the count is public on purpose: no batching or delay is planned") and is not a gap. Member list hidden even from members: recorded as the K3 trigger or spike S2 (GAP #11), not decided. Spending: 3 D-07 and 3 D-04a (private pay through approvers), GAP #24. Community Safe: 4 D-13; GAP #12. Record: 5 D-03, D-10, D-11; GAP #13. Rounds: 6 D-08 (a members-only group cannot receive). Directory: 7 D-08, 7 D-11. Sharing: 8 D-14.
**No rule is written.** Not "fellowships must not ...", not "secret groups cannot ...": while ARCH-08 is not yet answered nothing is blocked or hidden (D-07, D-11 X4). Do not unpark W19 beyond the paper test: the todo wants Phase 32 first. (withheld from the public copy: a legal question) (D-Deferred).

## 5. TEST-03 risks (D-03): from research, not re-checked

All three carry the label "from research, not re-checked". Nothing here was checked on the network (no network this session).

| Risk | Statement | Lines read (this session) | Check against `composer.*` here |
|---|---|---|---|
| (a) Drupal 10 end of life | "Drupal 10 reaches end of life on 2026-12-09, 15 days from now [DRUPAL-EOL]. Open Social 14.0.0 still requires core `^10.6.19` ... `search_api_solr` 4.4.0 and Group 4 need Drupal 11" (STACK:27). Open Social `~13.1.0` is the pin; 14.0.0 (tag 2026-11-23, no GitHub release) "keeps `group 2.3.2`, `flexible_permissions 2.0.1`, PHP `^8.3`" (STACK:38); "Both 13.1.0 and the 14.0.0 tag ... require `drupal/group` exactly `2.3.2`" (STACK:26); table row "Open Social 13.1.0 and 14.0.0 ... 14.0.0 does not yet support Drupal 11. Drupal 10 EOL 2026-12-09" (STACK:340); SUMMARY:17; STATE.md:77 | STACK:26-27, :37-38, :340; SUMMARY:17; STATE:77 [VERIFIED lines printed] | `composer.json:9` `"goalgorilla/open_social": "~13.1.0"`; `composer.lock` `drupal/core 10.6.21` (:3341-3342), `goalgorilla/open_social 13.1.0` (:9869-9870), `drupal/group 2.3.2` (:5276-5277), `drupal/flexible_permissions 2.0.1` (:4717-4718), `drupal/search_api_solr 4.3.10` (:7848-7849). The pins match STACK's table; the locked solr module is 4.3.10, STACK says 4.4.0 needs Drupal 11 [VERIFIED: composer.json:9; composer.lock:3341-3342, :4717-4718, :5276-5277, :7848-7849, :9869-9870] |
| (b) EAS per network | "EAS is not in the official deployments for Gnosis Chain ([EAS-README], [EAS-DEPLOY-DIR]) ... The anchor must therefore be an adapter: EAS where it is officially deployed, plain calldata everywhere" (STACK:28); official list: Ethereum, Optimism, Base, Arbitrum One and Nova, Polygon, Scroll, zkSync, Celo, Telos, Soneium, Ink, Unichain, Blast, Linea, "No Gnosis folder in `deployments/`" (STACK:161); recommendation `AnchorAdapter` with `EasAnchor` / `CalldataAnchor` (STACK:166); phase 5 D-08 (plain calldata self-send from the fee wallet, EAS a later adapter), lane decision L13; NETWORK-CHOICE-1112.md names Gnosis the first choice (STACK:28) | STACK:28, :161, :166, :318-322; 05-CONTEXT D-08 [VERIFIED: STACK.md:28, :161, :166; 05-CONTEXT.md:31] | the claim that Gnosis lacks EAS rests on a MISSING folder in a list: "from research, not re-checked", never VERIFIED (absent-evidence rule); whether a third-party EAS exists on Gnosis is "U" in STACK:28 |
| (c) F16 and rounds | register F16: "Network-agnostic; Sepolia for testing only; no mainnet registry entries until he picks the launch network." words cell "(his rule)", 11-04 [VERIFIED: RULINGS-REGISTER.md:158]; rounds: 06 D-18 (network-neutral), research C8 "No Circle row; two bridged USDC tokens, one on Circle's bridged standard (likely EIP-3009), unresolved; WaaP tank excludes Gnosis" (06-RESEARCH:91); every real-money path: 4 D-03, D-04, D-20, 5 D-08; INDEX "Also his, for funding rounds ...: the launch network: already his under F16 (11-04 ...)" | register F16; 06-RESEARCH:91; INDEX | n/a |

**What would need a network check later (list this in the record):** (1) the Drupal.org core release schedule for Drupal 10 end of life, and any announced extended support; (2) Open Social tags after 14.0.0 and their core requirement, and its stated road to Drupal 11; (3) `search_api_solr` and `drupal/group` releases requiring Drupal 11 (and whether Group 2.3.2 stays reachable); (4) the EAS contracts README and `deployments/` directory per candidate network (Ethereum, OP, Base, Arbitrum One, Polygon, Celo, and Gnosis, plus a third-party Gnosis EAS); (5) NETWORK-CHOICE-1112's per-network table (live RPC calls of 11-12) and native USDC or EIP-3009 on Gnosis (06 C8); (6) the sign-in service's supported-chain list (NETWORK-CHOICE [W]); (7) the Hats module on the chosen network (STACK:322). Dates: write 2026-12-09 only as "cited, STACK:27".

The lead puts (a)-(c) into this lane's `worker_done` report now, same label (D-03); the record restates them in `## 7. Cross-cutting risks for the chief (TEST-03)`.

## 6. Rulings check design (D-18)

### 6.1 Extraction, matching, whole-row search

1. **Key on the dated token.** Extract every `[A-Z][0-9]{1,2} \(MM-DD\)` token from the eight records (and phase 9's own record). A record's ruling is cited this way in every phase (`G1 (11-12)`, `F32 (11-24)`; 01-01-PLAN:76, 05-01-PLAN written forms, 06-01-PLAN, 07-01-PLAN, 08-01-PLAN). The dated token never collides with the other uses of the same letters: spikes (`spike S6`), lane decisions (`lane decision L4`), ladder steps (`L6.1`), decisions (`D-18`), conflicts, research items. Phase 9's own text must follow the same discipline: `conflict X1` to `conflict X7` (never bare; the register has rows X1-X6 [VERIFIED: `X:6(max 6)`]), gaps `GAP #n`, lead decisions `ld(n)`.
2. **Match by row id, never by line.** `awk -F'|' -v id=G1 '$2==" " id " "{print}' REG` (a row begins `| ID |`). All 68 distinct ids D-18's list gives, at the lines the discussion log gives (S6 :68 ... N4 :299, "Still his, not ruled" :301), were compared with the live register by an awk id-to-line check this session: 68 ids, no drift, no missing [VERIFIED: awk output "68 ids checked", no DRIFT or MISSING lines]. The register has 169 rows.
3. **Compare as fixed strings.** Date: the token's `MM-DD` must occur in the row's date cell (awk `$5`; H4 has two dates 11-13 and 11-20, F28 two rows' dates, so "occurs in" not "equals"). Quotes: every straight-double-quoted span of 16+ characters in the record's rulings table must be a substring of the register file (`grep -qF -- "$q" REG`). Do not use "column 3" language: phase 4 calls the words cell "column 3" (awk `$4`), phases 5-8 "third pipe column" for the ruling (awk `$3`); the uniform check compares each cell against the whole register file and the whole row, so both conventions pass.
4. **Whole-row search for status words.** The words he said can sit in status cells (awk `$7`): D18 ("His words, paraphrased: he said it seems almost like a pro, like a KPI they will want to report anyway. So the count is public on purpose" [VERIFIED: RULINGS-REGISTER.md:136]), F21 ("11-24, his words on the model, paraphrased: he thought one replaced the other ..." [VERIFIED: RULINGS-REGISTER.md:163]), D19 ("Visibility, 11-24: he asked whether that is something each piece of content in an open social group has ... Lead's decision on that: ..." [VERIFIED: RULINGS-REGISTER.md:137]), W15 ("For the landing page, superseded by the 11-06 pre-launch rule ... "Demo sites are labelled demos" was not superseded" [VERIFIED: RULINGS-REGISTER.md:223]), G13 ("Open: own record or a Group is his to choose." [VERIFIED: RULINGS-REGISTER.md:90]). So the quote check searches the whole register file, not only columns 3-4.
5. **Open beside a ruled id.** Scan only phase 9's own files. Strip, as phase 8's `NEG` does, `Open Social` (case-insensitive, which also strips the open social group wording in his D19 words), `open licen[cs]e`, `open source`, straight-quoted "open", `not open`, `never open`, `feel open to communicate`, `open round|decision|page|pages|list|link`; then fail any line that has `ID (MM-DD)` and whole-word open. Verbatim status cells (G13 "Open: ...", W19 "Open (exploration).", F31 "Open: needs his word.", INDEX's "(c) Open, waiting for him") sit inside a marked region `<!-- STATUS:begin -->` ... `<!-- STATUS:end -->` that the scan drops. G13 is written "his choice, working assumption C"; W19 "an exploration he named".
6. **Label classes** (a Label column in `## Register quotes`; V7 maps id to the required label): lead rows G11 ("lead (decided under the owner's 11-20 rule that leads decide and record)"), F20 ("lead (from the launch-gate todo; a wording rule about truth...)", narrowed by W21 11-24), F21 ("**Lead's proposal, needs his word**", with his 11-24 words in the status cell), F31 ("**RECOMMENDATION to the owner, the leads', not a ruling**"); thumbs-up rows N1-N4 (register N2 words, an approval, printed), D18 ("Thumbs-up on the lead's three lines"), F32 ("Lead proposed it; he agreed"); F16 ("(his rule)", exact words not recorded); D19 visibility "his question, the lead's decision"; ARCH-06 and `F21 note (11-24)` have no row of their own (ARCH-06: INDEX "Closed earlier (owner, 11-24)"; MILESTONE-ASSUMPTIONS §1). [VERIFIED: RULINGS-REGISTER.md:88 G11, :162 F20, :163 F21, :173 F31, :174 F32, :136 D18, :137 D19, :297 N2, :158 F16; each row printed this session]
7. **Id collisions**, all neutralised by rule 1: register S1/S6/S9 vs spikes S1, S6, S9 (phases 2, 5); L1/L4 vs lane decisions L1-L16 and ladder steps L1-L7; H1 (row: "Our own work never touches a real network or real money") vs none; S8 (register row: "Take the person's name and email ...") vs `S8-stablecoin` (phase 6 spike; 06-01-PLAN: "never a bare S8"); D-NN (decisions, hyphen) vs DN (register); X1-X5 (register X rows vs conflicts). Phase 4's own plan notes the D19/D-19 pair.
8. **Re-run and stamp.** After the D-13 inserts: `bash NN-checks.sh all` for 01-08 (Phase 1, 2: no selftest). Stamp `Register commit: ec8be86b` (`git log -1 --format=%h -- .planning/RULINGS-REGISTER.md`) and compare with `main`'s (V1). Phase 4's `04-checks.sh` V6 prints `notes ok`; others print nothing on green.

### 6.2 ARCH-01..ARCH-13 table (sorted per INDEX of 2026-11-24)

[VERIFIED: questions/INDEX.md:1-45 printed; `ls` of questions: open files ARCH-08, 10, 11, 12; closed ARCH-01 to 07, 13, EXPORT-01; `closed/ARCH-09` absent.]

| Id | Sort | Answer or working assumption | Records that change if he answers otherwise |
|---|---|---|---|
| ARCH-01 | (b) closed as a working assumption (11-24), C | a directory entry is its own record, linked to a Group or to the organisation's own site; G13 stays "his choice, working assumption C" | phase 7 record (entries become Groups; directory phase redone, MA §4a) |
| ARCH-02 | (b) closed as a working assumption, A | rounds run on our own pages with our own matching maths; outside tally later | phase 6 record (redesigned around the chosen platform) |
| ARCH-03 | (a) answered by F2 and F1 (F2 11-11, F1 11-03) | the community's own fee wallet pays to create its Community Safe (phase 4 lead decision 7); organiser does not pay | phase 4 record 3.4 (D-09 options), BUILD-GUIDANCE §4; E1 |
| ARCH-04 | (b) closed as a working assumption, A | public feed and hub pull first; shared index (B) comes back to him as a new (c) | phase 8 record (route B) |
| ARCH-05 | (b) closed as a working assumption, K3 | one group type, set-up record, a separate type only with a written reason | phase 1 record (type per kind: added types and patches, private-group guard per type) |
| ARCH-06 | (a) ruled by the owner 11-24 (no register row) | one door | phase 3 record 4.1, phase 4 D-18, phase 6 |
| ARCH-07 | (b) closed as a working assumption, A | leaving group decides under its own rule-change rule; organiser told, cannot block | phase 1 record (move design only), phase 4 D-14 |
| ARCH-08 | (c) his, not yet answered | working position B on paper only; nothing blocked or hidden; pilot-gate todo covers pilots | phase 2 D-16 (7.3), phase 3 D-04a (3.2), phase 4 D-13, phase 5 D-12 (4.3), demo Mendwell Stewards Circle |
| ARCH-09 | (b) closed as a working assumption; file written by phase 1's plans straight into `closed/` (absent now) | the interim per-kind words are what gets built | phase 1 record section 8 (copy, cheap) |
| ARCH-10 | (c) his, not yet answered | counts only (A) | phase 5 record 4.2 |
| ARCH-11 | (c) his, not yet answered | full draft as working wording, marked awaiting him | phase 5 (the proves paragraph), phase 8 deletion wording is attached to garden first |
| ARCH-12 | (c) his, not yet answered | no real-money round before counsel's read | phase 6 D-17 |
| ARCH-13 | (a) decided by the laptop lead (via the chief, 11-24), "not his" | option A: a round gift waits until its fee can be covered | phase 6 D-16 |

Never write ARCH-13 as his, or "the owner ruled". INDEX's "Also his" lines, to list: (1) garden first or a demo network site first (register line 301; attached: the legal read LQ-1..LQ-9 from phase 7; the deletion wording and G4's remark that it seems like their intellectual property, from phase 8; who runs the first public hub); (2) the launch network (F16, 11-04); (3) the size of a round's matching pool (H4 (11-13), spending); plus the no-file (b) item "a ceiling on a matching pool while a fund has one approver" (phase 6 D-05). Note the INDEX sort of ARCH-03 and ARCH-13 sits in the "(a) Answered" table, but ARCH-13's answer is the lead's.

## 7. Hand-off files (D-15, D-16)

### 7.1 Fixed outline for each of `09-HANDOFF-PLATFORM-PRIVACY.md`, `09-HANDOFF-FUNDS-VOTING.md`, `09-HANDOFF-SIGNUP.md`, `09-HANDOFF-DEMOS.md`

```
# Architecture phase 9 hand-off: <lane>
Date: <desktop date at execution>   Status: ...   Sources: ...
## 0. How to read this file          (ids: "architecture phase N D-NN", "ld(n)", "GAP #n"; the file binds the lane, not the owner)
## 1. Numbered decisions that bind this lane
| # | Decision id | One-line rule | v4 phase | BUILD-GUIDANCE section |
## 2. Gaps this lane owns            (table: GAP #n, one line, where it shows)
## 3. Build order                    (numbered; item 1 says web3 off)
## 4. Cross-cutting items            (pilot gate, F16, ARCH-08/10/11/12, Drupal 10 end of life as cited fact)
## 5. Derived list notice            (SIGNUP and DEMOS only: "no CONTEXT section of its own; this list is derived")
## Sources
```
Decisions table header fixed: `| # | Decision id | One-line rule | v4 phase | BUILD-GUIDANCE section |`. The hand-offs contain no private-group facts, no addresses, no real names; Mendwell Stewards Circle is labelled demo (it is demo content: `localnodes_demo/content/entity/group.yml:154-156` reads `label: Mendwell Stewards Circle`, `type: flexible_group`, `field_flexible_group_visibility: members` [VERIFIED: localnodes_demo/content/entity/group.yml:154-156]).

### 7.2 BUILD-GUIDANCE map and what is not in it

"Which section serves which v4 phase": section 1 -> phase 38 (p38-approver-nudge); 2 -> 39 and 44; 3 -> 40 (on 25.3, p253-templates); 4 -> 41; 5 -> 42 and 45 (4 (f)-(g) also concern 45); 6 -> 43; 7 -> 25.3 [VERIFIED: BUILD-GUIDANCE-1124.md map paragraph, line 20]. Not in that map: v4 phase 28 (handover; V4-NOTES §1 is the NEST-01 proposal, 04 D-21) and v4 phase 36 (FED-01 public list; the phase 8 V4-NOTES section `FED-V4-FED01`). Put "none; V4-NOTES §1" / "V4-NOTES phase 8 section" in the BUILD-GUIDANCE column for those. Sign-up and demos have no v4 phase named in BUILD-GUIDANCE; write "none named".

Lane contents: take them from 09-CONTEXT D-16 (cited, not copied here). Order as D-16 gives it: platform and privacy steps (1) to (7); funds and voting after (1) to (3), rounds last. SIGNUP and DEMOS are derived lists (web3-off first; the sign-up `web3` input off by default; no Community Safe at provisioning, 4 D-02; demos labelled, practice money only, H1 and F12, Mendwell Stewards Circle under the pilot gate with nothing blocked; never grant `administrator`, 2 D-15). Each row of a hand-off decisions table copies its ids from D-16 and takes its v4 phase and BUILD-GUIDANCE section from the map above.

### 7.3 D-16 order problems (flag, do not resolve)

1. **Anchor before the fee wallet.** 05-CONTEXT D-08: "plain calldata in a self-send from the fee wallet ... A missing or empty fee wallet leaves the anchor pending; nothing claims it is anchored. The real network waits on F16." [VERIFIED: 05-CONTEXT.md:31]. D-16 lists "signing and anchor (5 D-01 to D-18; v4 40)" BEFORE "Community Safe, fee wallet and routes (... v4 41, 42, 45)". The signing half has no such dependency; the anchor half (5 D-08) needs the fee wallet (v4 42). BUILD-GUIDANCE §3 (p40 on a test network) says the anchoring start is already met, which is the reason p40 can run on its branch; the hand-off should split 5 D-01 to D-07 (signing, fingerprint) from 5 D-08 (anchor after the fee wallet exists) and say p40 on its branch keeps going.
2. **Decision link before the decision engine.** 3 D-08 (decision link and spent total, v4 44) links a payment to a decision, read through 3 D-06's one read seam; platform step (5) holds "3 D-04 to D-06, D-12, D-13". D-16 starts the funds lane "after (1)-(3)" and lists 3 D-08 early. The funds lane's 3 D-08 needs platform step (5). Text read: 3 D-08 says "The **decision link lives on the payment side** as a linkage record in our own code, keyed by the payment (decision id, decision revision, method, asset), read through P39 D-16's plug-in interface (`PaymentDecisionCheckInterface`)" [VERIFIED: 03-CONTEXT.md:32]. A link keyed by a decision id and revision needs a decision to exist, so the funds lane cannot finish 3 D-08 before platform step (5); that the decision engine is exactly step (5) is my reading of D-16's grouping, [ASSUMED] (A5).
3. The pilot set-up check from the pilot-gate todo (sign-up lane) is a gate, not a build item; ok. "Rounds last" is consistent with 06-CONTEXT "What it waits on" (F16, ARCH-12, stablecoin, sponsored gift route).

## 8. Stale text (D-13): what to insert, where, and what a plan already fixes

Insert-only means: add a dated note; never rewrite another phase's executed text. Locate every target by CONTENT, not line number: phases 1-8 append to these files first (plan 04-04 replaces V4-NOTES's "Open points" paragraph; 07-04 edits two MILESTONE-ASSUMPTIONS citations). Note marker for every inserted note: `[Phase 9 note <desktop date>]` (V11 counts it).

| File and target (found by content) | Line today | Stale because | Phase 1-8 plan already fixes? | Phase 9 dated note says |
|---|---|---|---|---|
| MILESTONE-ASSUMPTIONS, bullet "G13 (11-23)" | :19 ends "**his, open**" | G13 is "his choice, working assumption C" (07-CONTEXT; ARCH-01 closed 11-24) | no (07-04 fixes only :59 and L10 citations; 07 records forbid pasting :19) | G13 is his choice, working assumption C; the word in that line is superseded; the register's status cell still says his to choose |
| MILESTONE-ASSUMPTIONS, bullets "D19 (11-24, late)" and "Proposal and decision visibility" | :36-37 | sits under section 1 "Already ruled"; the rule is the lead's decision on his question (register D19 row "Lead's decision on that"); no "owner ruling" string at :37 [VERIFIED: MILESTONE-ASSUMPTIONS.md:37] | 01-01-PLAN:326 handles it inside phase 1's record only | his question, the lead's decision; not an owner ruling |
| MILESTONE-ASSUMPTIONS, §4a table row ARCH-03 | :147 "C, pending a technical check in phase 4" | ARCH-03 is now (a), answered by F2 and F1 | no | answered by F2 (11-11) and F1 (11-03); "C" is the address-timing design (4 D-06 to D-08), not who pays |
| MILESTONE-ASSUMPTIONS, §4a row ARCH-04 | :148 "(C)" | file says A | 08 record carries FED-STALE-C (record only) | ARCH-04 is A (closed 11-24) |
| MILESTONE-ASSUMPTIONS :59 | "(line 296)" | register line is 301 | YES, 07-04 | do not touch; V11 requires 0 hits of `line 296` |
| STATE.md | frontmatter `last_activity_desc` and "Current Position": "34/34 requirements"; `progress.total_plans: 30`; Decisions bullet "Working assumptions for ARCH-01 to ARCH-06 (section 4a) stand"; Blockers "Owner gates ... Each carries a working assumption; none blocks a phase" | REQUIREMENTS:132 "Coverage: 35 requirements (FEAT-06 added 11-24 late)" [VERIFIED: REQUIREMENTS.md:132]; INDEX sorts ARCH-01..07, 09 (b), ARCH-03 (a), ARCH-06 ruled, ARCH-13 decided, ARCH-08/10/11/12 (c) | no | one dated note under Blockers/Concerns: 35 requirements; gate list per INDEX; STATE frontmatter is tool-managed, do not edit it |
| V4-NOTES, "Open points the architecture phase 4 decides or asks" paragraph | :15 today | text names ARCH-03 as an owner question | 04-04-PLAN:105 REPLACES the paragraph with "What architecture phase 4 settled", still saying "ARCH-03, not yet answered" unless E1 lands first | do not edit; one new section `## N. From architecture phase 9`, number = one above the highest at execution time (07-04's rule), carrying: ARCH-03 answered by F2 and F1 |
| V4-NOTES §4 bullet "Proposal and decision visibility (owner ruling 11-24, late ...)" | :32 | mislabel | no | in the same new section: his question, the lead's decision (register D19) |
| TODO-MAP | none | three items need rows | no | one new section `## Architecture phase 9 record: items for the chief`, table `| Item | Owner | Where |`: `2026-11-06-explore-anonymous-fellowships.md` (W19, after Phase 32, stays an exploration), `2026-11-24-private-group-votes-pilot-gate.md` (ARCH-08, pilot gate, laptop lead), the unowned group lifecycle (gap #2, proposed platform lane); the register list for the chief (G13's status cell "Open"; the lead's-proposals table still holding F21 and old F24 text; G6 and DC3 status lines, already in V4-NOTES §2) |

Research-file stale lines the record only LISTS (never edited, D-13): SUMMARY:21 (web3-off record "is a hash-chained site record"; 5 D-17 promises no hash chain), SUMMARY:22 (batching "disagreement ... until he says otherwise"; D18's addendum rules it, register D18 status "no batching or delay is planned"), SUMMARY:23 ("Two privacy forks for him": now ARCH-08 and ARCH-10), STACK:326-329 ("hash-chained local record with no on-chain claim") [VERIFIED: SUMMARY.md:21-23, STACK.md:326-329]; FEATURES:292 and `research/ARCHITECTURE.md:560` per 07-04-PLAN:108 (the 296 citation; ARCHITECTURE:560 "not edited"). Caution: SUMMARY:22 and D18 wording differ from phase 5's "batching is ruled": what is ruled is NO batching. Quote the register, not the phase 5 shorthand.

BUILD-GUIDANCE (D-14, read only): the "fifth lead" revision line is present [VERIFIED: BUILD-GUIDANCE-1124.md lines 14-28 and the map paragraph at :20 printed]; §4 and the head paragraph say ARCH-03 answered by F2 and F1. The check is a read comparison with the executed records (3-8 append lines to it), not an edit.

ROADMAP, REQUIREMENTS: criterion 4 of phase 9 already carries the lead's dated amendment ("checked by register row id, not line number; the list covers ARCH-01 to ARCH-13") [VERIFIED: ROADMAP.md:264]. Ticking TEST-01..03 and the progress rows are bookkeeping edits, not inserts: V9 treats removed lines in ROADMAP, REQUIREMENTS and STATE as a NOTE, in MILESTONE-ASSUMPTIONS, V4-NOTES and TODO-MAP as a FAIL.

## Validation Architecture

Deliverables are documents; validation is `09-checks.sh` in the phase folder (document greps only; bash, grep -E, awk, perl, git). Planned, **not run**: no check, no `bash -n`, no selftest was executed in this session (machine over its load limit); every PASS and FAIL string below is a design, and the first execution task runs the script and fixes it. Modelled on 08-RESEARCH.md `## Validation Architecture` (~line 310; fixed names paragraph, "What ran", fenced block) and 08-VALIDATION.md.

### Test Framework
| Property | Value |
|----------|-------|
| Framework | shell (`grep -E`, `awk`, `perl -pe`, `git`); no package |
| Config file | none; Wave 0 writes `09-checks.sh` from the block below |
| Quick run command | `bash .planning/workstreams/architecture/phases/09-end-state-paper-test-and-hand-off/09-checks.sh quick` (V1-V4) |
| Full suite command | `... 09-checks.sh all` then `... 09-checks.sh selftest` (prints `selftest: caught N of N`) |
| Output strings | `== Vn`, the finding lines, then `Vn PASS` or `Vn FAIL`; lines beginning `NOTE ` never fail; `V1 STOP ...` names a missing input |

### Fixed names the plans must use (the script reads them)
Record `09-DECISION-RECORD.md` (one file; no annex), header lines `Date: YYYY-MM-DD` (the record's own date, set by the executor from the desktop clock) and `Register commit: <hash>`; level-two headings, in order: `## 0. How to read this record`, `## Inputs`, `## Register quotes` (header `| Ruling (date) | Register's words (paraphrased) | Label | Register line | What it fixes |`, rows `ID (MM-DD)`, labels per 6.1 rule 6), `## Decisions carried` (rows `| D-01 |` to `| D-20 |`), `## 1. Walk-through grid` with `### 1.1 Web3 on` and `### 1.2 Web3 off` (header exactly `| Case | Kinds | Roles | Features | Spending | Community Safe | Record | Rounds | Directory | Sharing |`; nine rows `co-op house`, `market vendor`, `maker space studio`, `meetup chapter`, `online guild`, `giving project`, `gathering`, `tool library`, `anonymous fellowship`; in 1.2 each plus `, web3-off`; the gathering is ONE row with `G:` and `S:` inside cells), `## 2. Where "private" starts`, `## 3. Stress cases` with `### 3.1 Gathering`, `### 3.2 Tool library`, `### 3.3 Anonymous fellowship` (each with labelled "web3 off" and "web3 on" parts; fellowship web3 off first), `## 4. Conflicts and pre-execution corrections`, `## 5. Gaps` (header `| # | Gap | Owner | Proposed owner | Where it shows | Source |`; Owner is exactly one of section 2's allowed set), `## 6. Rulings check`, `## 7. Cross-cutting risks for the chief (TEST-03)`, `## 8. Hand-offs`, `## 9. Owner questions ARCH-01 to ARCH-13` (rows `| ARCH-01 |` .. `| ARCH-13 |`, each carrying the exact status phrase V7 requires: ARCH-08, 10, 11, 12 "not yet answered"; ARCH-01, 02, 04, 05, 07, 09 "closed as a working assumption"; ARCH-03 "answered by F2 and F1"; ARCH-06 "ruled" (by the owner, 11-24); ARCH-13 "decided" (by the laptop lead); then INDEX's "also his" lines naming "garden first", "launch network" and "pool"; the same words as the 6.2 table below), `## 10. Stale text and notes written`, `## Files written`. Grid cell grammar: each of the nine area cells holds at least one of `[1-8] D-NN`, `ld(n)`, `GAP #n`, `ARCH-NN`; gap references are always `GAP #n` (a bare `#n` fails); other tokens (`E2`, `W19`, `TA:145`, `G:`, `S:`, "by analogy") may sit beside them. Region markers on whole lines: `<!-- STATUS:begin -->` / `<!-- STATUS:end -->` around verbatim register or INDEX status cells.
Hand-off files `09-HANDOFF-PLATFORM-PRIVACY.md`, `-FUNDS-VOTING.md`, `-SIGNUP.md`, `-DEMOS.md` with the outline of 7.1.

### Phase Requirements -> Test Map
| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| TEST-01 | sixteen inputs present; nine rows x nine areas, both tables, only ids or `GAP #n`; gaps numbered once with one owner; three stress cases, web3 off and on | doc grep | `09-checks.sh V1`, `V2`, `V3`, `V4` | Wave 0 |
| TEST-02 | four hand-off files, fixed headings, decisions table, build order starting with web3 off, derived notice for sign-up and demos | doc grep | `09-checks.sh V5` | Wave 0 |
| TEST-03 | section 7 names 2026-12-09, Open Social, EAS, F16, Gnosis, "from research, not re-checked", and the later network checks | doc grep | `09-checks.sh V6` | Wave 0 |
| D-18 (criterion 4) | dated tokens match register rows; quotes found; labels; no ruled id beside "open"; visibility never "owner ruling"; ARCH-01..13 rows | doc grep | `09-checks.sh V7` | Wave 0 |
| D-19, D-17 | no new question file | list compare | `V8` | Wave 0 |
| write scope, D-13, D-14 | no write outside allowed paths; insert-only; BUILD-GUIDANCE untouched | git diff | `V9` (BASE set), `V11` | Wave 0 |
| D-20 | dates never later than the record's own date, quoted outside dates exempt | doc grep | `V10` | Wave 0 |
| security | no secret, address, email; code-reading labels; no HIGH | doc grep | `V12` | Wave 0 |

### Sampling Rate
- **Per task commit:** `quick` and V9. **Per wave:** `all`. **Phase gate:** `all` silent, `selftest` catching every case, plus the manual list below, plus D-18's re-run of the eight `NN-checks.sh all` AFTER the D-13 notes are inserted, stamped in `09-RECORD-CHECK.md` (`HEAD:`, `Branch:`, `Register commit:`, `Result: PASS`, same shape as phases 2-8).
- **Manual only:** each quoted ruling compared with its register row by eye; each grid cell's ids re-read against the executed record (D-02); "a gap hidden as a decision" (a cell citing a research seed as a decision) cannot be grepped; hand-off order read against 7.3.

### Wave 0 Gaps
- [ ] `09-checks.sh` from the block below, then run it and fix it (first run is the first real test).
- [ ] `09-DECISION-RECORD.md` skeleton with every fixed heading and fill markers (`TO-FILL: 09-0n Tn`, one line under a heading, as phases 1-8 do).
- [ ] `BASE` filled by the lead: the commit that is HEAD just before phase 9's FIRST commit. Not "the commit that adds 09-RESEARCH": phases 1-8 execute between, and the diff against an earlier base would hold every file they wrote (02-CONTEXT, `research/ARCHITECTURE.md`, BUILD-GUIDANCE...), so V9 would fail on legitimate work. The placeholder `XXXXXXXX` makes V9 print `V9 BASE not set`.
- [ ] `CAP`: optional; defaults to the record's header `Date:`; the script never reads the system clock.

### The script (not run; copy into `09-checks.sh`)

```sh
#!/usr/bin/env bash
# 09-checks.sh: document greps only. NOT RUN when written. A line starting NOTE never fails.
set -u
cd "$(git rev-parse --show-toplevel)" || exit 2
LANE=${LANE:-.planning/workstreams/architecture}
P9=${P9:-$LANE/phases/09-end-state-paper-test-and-hand-off}
REC=${REC:-$P9/09-DECISION-RECORD.md}
REG=${REG:-.planning/RULINGS-REGISTER.md}
QDIR=${QDIR:-$HOME/Code/localnodes/lead-handoff/questions}
ND=${ND:-$LANE}
BASE=${BASE:-XXXXXXXX}   # the lead fills: HEAD just before phase 9's first commit
CAP=${CAP:-}             # optional; default is the record's own header Date: line
HFS="PLATFORM-PRIVACY FUNDS-VOTING SIGNUP DEMOS"
CASES="co-op house|market vendor|maker space studio|meetup chapter|online guild|giving project|gathering|tool library|anonymous fellowship"
HDR='| Case | Kinds | Roles | Features | Spending | Community Safe | Record | Rounds | Directory | Sharing |'
GHDR='| # | Gap | Owner | Proposed owner | Where it shows | Source |'
IDRE='\b[A-Z][0-9]{1,2} \([0-9]{2}-[0-9]{2}\)'
NEG='s/["\x27]open["\x27]//gi; s/Open Social//gi; s/open licen[cs]e//gi; s/open source//gi; s/(not|never|never called) open//gi; s/feel open to communicate//g; s/open (round|decision|page|pages|list|link)//gi'
sec()  { awk -v h="$1" 'index($0,"## " h)==1{on=1;next} /^## /{on=0} on' "$REC"; }
sub3() { awk -v h="$1" 'index($0,"### " h)==1{on=1;next} /^##/{on=0} on' "$REC"; }
changed() { if [ -n "${CHANGED+x}" ]; then printf '%s\n' "$CHANGED"; else git diff --name-only "$BASE"; git ls-files --others --exclude-standard; fi; }

v1() { for n in 01 02 03 04 05 06 07 08; do
    d=$(ls -d "$LANE"/phases/$n-*/ 2>/dev/null | head -1)
    [ -n "$d" ] || { echo "V1 STOP MISSING phase folder $n"; continue; }
    for f in $n-DECISION-RECORD.md $n-RECORD-CHECK.md $n-checks.sh; do [ -s "$d$f" ] || echo "V1 STOP MISSING input $d$f"; done
    if [ -s "${d}${n}-RECORD-CHECK.md" ]; then tail -n 3 "${d}${n}-RECORD-CHECK.md" | grep -qx 'Result: PASS' || echo "V1 record check $n does not end Result: PASS"; fi
  done
  h=$(git log -1 --format=%h -- "$REG"); m=$(git log -1 --format=%h main -- "$REG" 2>/dev/null)
  [ -z "$m" ] || [ "$h" = "$m" ] || echo "V1 register: branch $h differs from main $m"
  grep -qE "^Register commit: $h\$" "$REC" 2>/dev/null || echo "V1 record lacks the line 'Register commit: $h'"; }

v2() { [ -s "$REC" ] || { echo "V2 MISSING record $REC"; return; }
  for part in "1.1 Web3 on:" "1.2 Web3 off:, web3-off"; do
    h=${part%%:*}; sfx=${part#*:}; s=$(sub3 "$h")
    printf '%s\n' "$s" | grep -qxF "$HDR" || echo "V2 $h lacks the exact header"
    printf '%s\n' "$CASES" | tr '|' '\n' | while read -r c; do
      r=$(printf '%s\n' "$s" | grep -F "| $c$sfx |" | head -1)
      [ -n "$r" ] || { echo "V2 $h missing row $c$sfx"; continue; }
      printf '%s\n' "$r" | awk -F'|' -v h="$h" -v c="$c" 'NF!=12{print "V2 " h " row " c ": " NF-2 " cells, want 10"; next}
        {for(i=3;i<=11;i++){x=$i; gsub(/^ +| +$/,"",x); y=x; gsub(/GAP #[0-9]+/,"",y)
          if(x==""){print "V2 " h " row " c ": empty cell " i-1}
          else if(x !~ /[1-8] D-[0-9][0-9]|ld\([1-7]\)|GAP #[0-9]+|ARCH-[0-9][0-9]/){print "V2 " h " row " c ": cell " i-1 " has no decision id or GAP #n"}
          if(y ~ /#[0-9]/){print "V2 " h " row " c ": cell " i-1 " has a bare #n, write GAP #n"}}}'
    done; done; }

v3() { g=$(sec '5. Gaps')
  printf '%s\n' "$g" | grep -qxF "$GHDR" || echo 'V3 gap table header differs'
  n=$(printf '%s\n' "$g" | grep -cE '^\| [0-9]+ \|'); [ "$n" -ge 26 ] || echo "V3 only $n gap rows (D-10 has 26, the plans add more)"
  i=1; while [ "$i" -le "$n" ]; do c=$(printf '%s\n' "$g" | grep -cE "^\| $i \|"); [ "$c" -eq 1 ] || echo "V3 gap #$i appears $c times"; i=$((i+1)); done
  printf '%s\n' "$g" | grep -E '^\| [0-9]+ \|' | awk -F'|' '{o=$4; gsub(/^ +| +$/,"",o); k=0
    if(o ~ /^phase [1-8] record$/)k++; else if(o ~ /^v4 phase [0-9.]+$/)k++; else if(o ~ /^(platform|funds|sign-up|demos|export) lane$/)k++; else if(o=="unowned (chief)")k++; else if(o ~ /^already his: /)k++
    if(k!=1)print "V3 gap " $2 " owner is not exactly one allowed value: " o
    if(o=="unowned (chief)"){p=$5; gsub(/ /,"",p); if(p=="")print "V3 gap " $2 " unowned but no proposed owner"}}'
  for r in $(grep -oE 'GAP #[0-9]+' "$REC" | sed 's/GAP #//' | sort -un); do printf '%s\n' "$g" | grep -qE "^\| $r \|" || echo "V3 GAP #$r used but not in the gap table"; done
  other=$(awk '/^## 5\. Gaps/{skip=1;next} /^## /{skip=0} !skip' "$REC")
  i=1; while [ "$i" -le "$n" ]; do printf '%s\n' "$other" | grep -qE "GAP #$i([^0-9]|\$)" || echo "V3 gap #$i is not shown in any grid cell or walk"; i=$((i+1)); done; }

v4() { for p in "3.1 Gathering" "3.2 Tool library" "3.3 Anonymous fellowship"; do s=$(sub3 "$p"); [ -n "$s" ] || { echo "V4 missing subsection $p"; continue; }
    printf '%s\n' "$s" | grep -qiE 'web3 off' || echo "V4 $p has no web3 off walk"
    printf '%s\n' "$s" | grep -qiE 'web3 on' || echo "V4 $p has no web3 on walk"
    printf '%s\n' "$s" | grep -qE 'GAP #[0-9]+' || echo "V4 $p names no gap"; done
  f=$(sub3 "3.3 Anonymous fellowship"); a=$(printf '%s\n' "$f" | grep -niE 'web3 off' | head -1 | cut -d: -f1); b=$(printf '%s\n' "$f" | grep -niE 'web3 on' | head -1 | cut -d: -f1)
  { [ -n "$a" ] && [ -n "$b" ] && [ "$a" -lt "$b" ]; } || echo 'V4 fellowship web3 off walk does not come first'
  printf '%s\n' "$f" | grep -qF "he would ambitiously like to serve is anonymous recovery groups" || echo 'V4 W19 words missing'
  printf '%s\n' "$f" | grep -niE "fellowships? must not|secret groups? (can|must)not" | sed 's/^/V4 invented rule for fellowships: /'
  sub3 "3.2 Tool library" | grep -qF 'these are good' || echo 'V4 TA:145 words missing'
  sub3 "3.1 Gathering" | grep -qF 'the event itself can be a LocalNodes site' || echo 'V4 E2 register ruling text missing'
  sub3 "3.1 Gathering" | grep -qF 'unowned (chief)' || echo 'V4 gathering does not say the lifecycle is unowned (chief)'; }

v5() { for h in $HFS; do f=$P9/09-HANDOFF-$h.md; [ -s "$f" ] || { echo "V5 MISSING $f"; continue; }
    for t in '## 0. How to read this file' '## 1. Numbered decisions that bind this lane' '## 2. Gaps this lane owns' '## 3. Build order' '## 4. Cross-cutting items' '## Sources'; do grep -qxF "$t" "$f" || echo "V5 $f lacks heading: $t"; done
    grep -qxF '| # | Decision id | One-line rule | v4 phase | BUILD-GUIDANCE section |' "$f" || echo "V5 $f decisions table header differs"
    o=$(awk '/^## 3\. Build order/{on=1;next} /^## /{on=0} on' "$f")
    printf '%s\n' "$o" | grep -m1 -E '^1\. ' | grep -qiE 'web3 off' || echo "V5 $f build order does not start with web3 off"
    case $h in SIGNUP|DEMOS) grep -qiF 'derived' "$f" || echo "V5 $f does not say its list is derived";; esac; done; }

v6() { s=$(sec '7. Cross-cutting risks')
  for w in '2026-12-09' 'Open Social' 'EAS' 'F16' 'Gnosis' 'from research, not re-checked'; do printf '%s\n' "$s" | grep -qF "$w" || echo "V6 section 7 lacks: $w"; done
  printf '%s\n' "$s" | grep -qiE 'network check|re-check later|needs? a network' || echo 'V6 section 7 does not list what needs a later network check'; }

v7() { [ -s "$REC" ] || { echo "V7 MISSING record"; return; }
  grep -oE "$IDRE" "$REC" | sort -u | while read -r tok; do id=${tok%% *}; d=${tok#*(}; d=${d%)}
    row=$(awk -F'|' -v id="$id" '$2==" " id " "{print; exit}' "$REG"); [ -n "$row" ] || { echo "V7 NO REGISTER ROW for $id"; continue; }
    printf '%s\n' "$row" | awk -F'|' '{print $5}' | grep -qF "$d" || echo "V7 date $d not in register date cell of $id"; done
  sec 'Register quotes' | grep -oE '"[^"]{16,}"' | sed 's/^"//; s/"$//' | while IFS= read -r q; do grep -qF -- "$q" "$REG" || echo "V7 quote not in register: ${q:0:60}"; done
  q=$(sec 'Register quotes')
  for pair in 'G11:lead' 'F20:lead' 'F21:lead' 'F31:lead' 'N1:thumbs-up' 'N2:thumbs-up' 'N3:thumbs-up' 'N4:thumbs-up' 'D18:thumbs-up' 'F32:thumbs-up' 'D19:his question, the lead.s decision' 'G13:his choice' 'W19:exploration he named' 'F16:his rule'; do
    id=${pair%%:*}; lab=${pair#*:}; r=$(printf '%s\n' "$q" | grep -E "^\| $id \(" | head -1)
    [ -n "$r" ] || { echo "V7 register quotes lack a row for $id"; continue; }
    printf '%s\n' "$r" | awk -F'|' '{print tolower($4)}' | grep -qE "$lab" || echo "V7 label of $id is not '$lab'"; done
  awk '/<!-- STATUS:begin/{on=1;next} /<!-- STATUS:end/{on=0;next} !on' "$REC" | perl -pe "$NEG" | grep -nE "$IDRE" | grep -iE '\bopen\b' | sed 's/^/V7 ruled id beside "open": /'
  grep -nE 'D19|visibility|proposal' "$REC" | grep -iE "owner ruling|owner's ruling|his ruling|he ruled|ruled by him|visibility ruling" | grep -viE 'never|not |mislabel|stale|superseded|wrongly' | sed 's/^/V7 visibility called a ruling of his: /'
  grep -qF "his question, the lead's decision" "$REC" || echo "V7 record lacks the phrase: his question, the lead's decision"
  grep -nE 'G13 \(' "$REC" | grep -vF 'his choice, working assumption C' | grep -v 'STATUS' | sed 's/^/V7 G13 line without "his choice, working assumption C": /'
  a=$(sec '9. Owner questions')
  for n in 01 02 03 04 05 06 07 08 09 10 11 12 13; do r=$(printf '%s\n' "$a" | grep -E "^\| ARCH-$n \|" | head -1); [ -n "$r" ] || { echo "V7 ARCH-$n row missing"; continue; }
    case $n in 08|10|11|12) need='not yet answered';; 01|02|04|05|07|09) need='closed as a working assumption';; 03) need='answered by F2 and F1';; 06) need='ruled';; 13) need='decided';; esac
    printf '%s\n' "$r" | grep -qF "$need" || echo "V7 ARCH-$n row lacks: $need"
    case $n in 08|10|11|12) :;; *) printf '%s\n' "$r" | grep -iE 'not yet answered|awaiting him|until he answers|waiting for him' | sed "s/^/V7 ARCH-$n called unanswered: /";; esac; done
  for w in 'garden first' 'launch network' 'pool'; do printf '%s\n' "$a" | grep -qiF "$w" || echo "V7 section 9 lacks INDEX's also-his line: $w"; done; }

v8() { ls "$QDIR" 2>/dev/null | while read -r f; do case $f in ARCH-08-private-group-votes-public-record.md|ARCH-10-public-decision-shows-who-confirmed.md|ARCH-11-wording-of-the-public-promise.md|ARCH-12-matching-pool-legal-view.md|INDEX.md|closed) ;; *) echo "V8 new question file: $f";; esac; done
  ls "$QDIR/closed" 2>/dev/null | while read -r f; do case $f in ARCH-0[1-9]-*.md|ARCH-13-round-gift-who-pays-the-fee.md|EXPORT-01-passwords-in-reader-copy.md) ;; *) echo "V8 new closed question file: $f";; esac; done
  grep -qiE 'no (new )?(owner )?question file' "$REC" || echo 'V8 record does not say no question file is written'; }

v9() { case $BASE in XXXXXXXX|'') echo 'V9 BASE not set (the lead fills it: HEAD just before phase 9 first commit)'; return;; esac
  changed | sort -u | grep -v '^$' | while read -r p; do case $p in
      $P9/*|$LANE/MILESTONE-ASSUMPTIONS.md|$LANE/STATE.md|$LANE/V4-NOTES.md|$LANE/TODO-MAP.md|$LANE/ROADMAP.md|$LANE/REQUIREMENTS.md|$LANE/state.json|.planning/workstreams/v4/.verification-ledger.json) ;;
      *) echo "V9 outside allowed paths: $p";; esac; done
  for f in MILESTONE-ASSUMPTIONS V4-NOTES TODO-MAP; do d=$(git diff --numstat "$BASE" -- "$LANE/$f.md" 2>/dev/null | awk '{print $2}'); [ -z "$d" ] || [ "$d" = 0 ] || echo "V9 $f.md lost $d lines (insert-only)"; done
  for f in ROADMAP REQUIREMENTS STATE; do d=$(git diff --numstat "$BASE" -- "$LANE/$f.md" 2>/dev/null | awk '{print $2}'); [ -z "$d" ] || [ "$d" = 0 ] || echo "NOTE $f.md lost $d lines (bookkeeping edits are allowed, read them)"; done
  [ -z "$(git diff --name-only "$BASE" -- "$LANE/BUILD-GUIDANCE-1124.md" 2>/dev/null)" ] || echo 'V9 BUILD-GUIDANCE edited (read only)'
  changed | grep -E '^\.planning/(RULINGS-REGISTER\.md|config\.json|todos/)|^\.planning/workstreams/v4/' | grep -v 'verification-ledger' | sed 's/^/V9 register, config, todos or v4 touched: /'; }

v10() { [ -n "$CAP" ] || CAP=$(sed -n 's/^Date: \(20[0-9][0-9]-[0-9][0-9]-[0-9][0-9]\).*/\1/p' "$REC" 2>/dev/null | head -1)
  [ -n "$CAP" ] || { echo 'V10 no header Date: line and no CAP'; return; }
  [[ "$CAP" < 2026-11-24 ]] && echo "V10 cap $CAP is before the planning date 2026-11-24"
  mm=$(printf '%s' "$CAP" | cut -c6-10)
  for f in "$REC" "$P9"/09-HANDOFF-*.md; do [ -s "$f" ] || continue
    grep -noE '20[0-9]{2}-[0-9]{2}-[0-9]{2}' "$f" | awk -F: -v c="$CAP" -v f="$f" '$2>c && $2!="2026-12-09"{print "V10 " f ":" $1 " date after the cap " c ": " $2}'
    grep -noE '\((0[1-9]|1[0-2])-[0-3][0-9]\)' "$f" | awk -F: -v m="$mm" -v f="$f" '{d=substr($2,2,5); if(d>m && d!="12-09")print "V10 " f ":" $1 " parenthesised date after the cap: " $2}'; done; }

v11() { for pair in MILESTONE-ASSUMPTIONS:4 V4-NOTES:1 STATE:1 TODO-MAP:1; do f=${pair%%:*}; k=${pair#*:}; c=$(grep -c '\[Phase 9 note ' "$ND/$f.md" 2>/dev/null); [ "${c:-0}" -ge "$k" ] || echo "V11 $f.md has ${c:-0} phase 9 notes, want at least $k"; done
  for p in explore-anonymous-fellowships private-group-votes-pilot-gate; do grep -qF "$p" "$ND/TODO-MAP.md" 2>/dev/null || echo "V11 TODO-MAP lacks $p"; done
  grep -qi 'group lifecycle' "$ND/TODO-MAP.md" 2>/dev/null || echo 'V11 TODO-MAP lacks the group lifecycle row'
  c=$(grep -c 'line 296' "$ND/MILESTONE-ASSUMPTIONS.md" 2>/dev/null); [ "${c:-0}" -eq 0 ] || echo 'V11 MILESTONE-ASSUMPTIONS holds "line 296" (07-04 wants 0)'; }

v12() { for f in "$REC" "$P9"/09-HANDOFF-*.md; do [ -s "$f" ] || continue
    grep -nE '0x[0-9a-fA-F]{40}|BEGIN [A-Z ]*PRIVATE KEY|PRIVATE_KEY=|API_KEY=|sk-[A-Za-z0-9]{20,}|[A-Za-z0-9._-]+@[A-Za-z0-9-]+\.[a-z]{2,}' "$f" | sed "s|^|V12 secret, address or email in $f: |"
    grep -nE 'ProposalPublisher|SettingsBuilder|SiweAuthController|social_profile_privacy|SetupApprovals|VotingSetupForm|ReportAudience' "$f" | grep -v 'unverified, code reading' | sed "s|^|V12 code named without the label in $f: |"
    grep -nE '\bHIGH\b' "$f" | sed "s|^|V12 HIGH written in $f: |"
    grep -nE 'Mendwell' "$f" | grep -viE 'demo|fictional' | sed "s|^|V12 Mendwell without a demo label in $f: |"; done; }

selftest() { T=$(mktemp -d); REC0=$REC; ok=0; tot=0; trap 'rm -rf "$T"' RETURN
  plant() { tot=$((tot+1)); cp "$REC0" "$T/r.md"; REC="$T/r.md"; eval "$2"; out=$(eval "$3" 2>&1); case $out in *"$4"*) ok=$((ok+1));; *) echo "selftest MISSED: $1";; esac; REC=$REC0; }
  quiet() { tot=$((tot+1)); cp "$REC0" "$T/r.md"; REC="$T/r.md"; eval "$2"; out=$(eval "$3" 2>&1); case $out in *"$4"*) echo "selftest FALSE ALARM: $1";; *) ok=$((ok+1));; esac; REC=$REC0; }
  plant 'v2 missing row' 'sed -i "/^| tool library |/d" $T/r.md' v2 'missing row tool library'
  plant 'v2 blank cell' 'perl -pi -e "s/^(\| market vendor \|)[^|]*\|/\$1 |/" $T/r.md' v2 'empty cell'
  plant 'v2 bare hash' 'perl -pi -e "s/^(\| online guild \| )/\$1#7 /" $T/r.md' v2 'bare #n'
  plant 'v2 prose cell' 'perl -pi -e "s/^(\| giving project \|)[^|]*\|/\$1 see the record |/" $T/r.md' v2 'no decision id or GAP'
  plant 'v3 duplicate gap' 'sed -i "/^| # | Gap | Owner | Proposed owner | Where it shows | Source |\$/a | 3 | dup | phase 3 record |  | x | y |" $T/r.md' v3 'gap #3 appears 2 times'
  plant 'v3 two owners' 'perl -pi -e "s/^(\| 4 \|[^|]*\|)[^|]*\|/\$1 funds lane and platform lane |/" $T/r.md' v3 'not exactly one'
  plant 'v3 unknown ref' 'echo "See GAP #997." >> $T/r.md' v3 'GAP #997 used but not'
  plant 'v3 hidden gap' 'perl -pi -e "s/GAP #12(?![0-9])/see twelve/g unless /^\| 12 \|/" $T/r.md' v3 'gap #12 is not shown'
  plant 'v4 no web3 off' 'sed -i "/^### 3.2 Tool library/,/^### 3.3/s/[Ww]eb3 off/offline/g" $T/r.md' v4 'has no web3 off walk'
  plant 'v4 invented rule' 'sed -i "/^### 3.3 Anonymous fellowship/a Fellowships must not hold funds." $T/r.md' v4 'invented rule'
  plant 'v6 date' 'sed -i "s/2026-12-09/the end-of-life date/g" $T/r.md' v6 'lacks: 2026-12-09'
  plant 'v6 label' 'sed -i "s/from research, not re-checked/checked/g" $T/r.md' v6 'lacks: from research'
  plant 'v7 ruled beside open' 'echo "G1 (11-12) is open on one point." >> $T/r.md' v7 'ruled id beside'
  quiet 'v7 Open Social' 'echo "G1 (11-12) names Open Social." >> $T/r.md' v7 'ruled id beside'
  plant 'v7 owner ruling' 'echo "The D19 visibility rule is an owner ruling." >> $T/r.md' v7 'called a ruling of his'
  plant 'v7 arch row' 'sed -i "/^| ARCH-09 |/d" $T/r.md' v7 'ARCH-09 row missing'
  plant 'v7 arch-03 unanswered' 'perl -pi -e "s/answered by F2 and F1/not yet answered/ if /^\| ARCH-03 \|/" $T/r.md' v7 'ARCH-03 row lacks'
  plant 'v7 wrong date' 'sed -i "s/G1 (11-12)/G1 (11-13)/" $T/r.md' v7 'not in register date cell'
  plant 'v7 altered quote' 'sed -i "s/narrow the roles so the site does not have to say/narrow the roles so the site doesnt have to say/" $T/r.md' v7 'quote not in register'
  plant 'v7 G13 label' 'perl -pi -e "s/his choice/undecided/ if /^\| G13 \(/" $T/r.md' v7 'label of G13'
  plant 'v10 late date' 'echo "Due '"$(printf '20%s' 26-12-31)"'." >> $T/r.md' 'CAP=2026-11-24 v10' 'date after the cap'
  quiet 'v10 EOL exempt' 'echo "EOL 2026-12-09." >> $T/r.md' 'CAP=2026-11-24 v10' 'date after the cap'
  plant 'v12 secret' 'echo "key sk-aaaaaaaaaaaaaaaaaaaaaaaa" >> $T/r.md' v12 'secret, address or email'
  plant 'v12 HIGH' 'echo "Rated HIGH." >> $T/r.md' v12 'HIGH written'
  plant 'v9 outside path' ':' 'BASE=abc1234 CHANGED=html/x.php v9' 'outside allowed paths'
  plant 'v9 base unset' ':' 'BASE=XXXXXXXX v9' 'BASE not set'
  plant 'v1 missing inputs' ':' 'LANE=$T/lane v1' 'MISSING phase folder 01'
  plant 'v5 missing files' ':' 'P9=$T/p9 v5' 'V5 MISSING'
  mkdir -p "$T/q/closed"; touch "$T/q/ARCH-14-x.md"; plant 'v8 new question file' ':' 'QDIR=$T/q v8' 'new question file'
  echo "selftest: caught $ok of $tot"; [ "$ok" -eq "$tot" ]; }

run() { f=$(printf '%s' "$1" | tr 'A-Z' 'a-z'); out=$($f 2>&1); bad=$(printf '%s\n' "$out" | grep -v '^NOTE ' | grep -v '^$')
  echo "== $1"; [ -z "$out" ] || printf '%s\n' "$out"; if [ -n "$bad" ]; then echo "$1 FAIL"; return 1; fi; echo "$1 PASS"; }
case "${1:-all}" in
  quick) sel="V1 V2 V3 V4";; all) sel="V1 V2 V3 V4 V5 V6 V7 V8 V9 V10 V11 V12";;
  selftest) selftest; exit $?;; V[1-9]|V1[0-2]) sel=$1;;
  *) echo "usage: 09-checks.sh [V1..V12|quick|all|selftest]" >&2; exit 2;; esac
rc=0; for c in $sel; do run "$c" || rc=1; done; exit $rc
```

**Notes on the block (design, not run).** (1) `selftest` plants 29 cases (27 must fire, 2 false-alarm cases must stay silent): the count printed is `selftest: caught 29 of 29` if every planted input is caught; the plan-time number may change once the script is run and fixed. (2) The `v1` check uses a leading `V1 STOP` for a missing input so the first task stops with a named finding (D-01). (3) `v7`'s open-scan reuses phase 8's `NEG` strip and its marked-region exemption (`STATUS`), so the record can quote the register's G13 and W19 status cells and INDEX's "(c) Open" heading without tripping itself. (4) `perl -pi -e` inside the selftest quotes: if a mutation does not apply because the record's wording differs, the case prints `MISSED` and the plan corrects the mutation, not the check. (5) `[[ "$CAP" < 2026-11-24 ]]` is a string compare; the script never calls `date`. (6) V9's allowed list includes ROADMAP, REQUIREMENTS and STATE for insert-only notes and bookkeeping; MILESTONE-ASSUMPTIONS, V4-NOTES and TODO-MAP must lose zero lines. (7) Known weak spots: V10 compares `(MM-DD)` as text and misfires if phase 9 executes after the year turns (a later January date reads as earlier); V2's cell test passes a cell that cites an id which does not cover the case; V7 cannot see a "his" label on a lead row written in prose outside the table; V3 cannot see a gap hidden as a decision. These stay manual.

## Security Domain

ASVS level 1; the plans carry a `<threat_model>`; block on high.

Applicable ASVS categories: V5 input validation (grep patterns anchored; no shell interpolation of untrusted file text: `eval` appears only on the script's own literals in selftest), V8 data protection (no secrets, addresses, emails in published notes), V14 configuration (write scope). V2, V3, V4, V6 do not apply (no running system).

| Threat | STRIDE | Standard mitigation | Check |
|---|---|---|---|
| A lead's decision written as the owner's ruling (D19 visibility; ARCH-13; G11, F20, F21, F31) | Repudiation | label column in `## Register quotes`; fixed phrase "his question, the lead's decision"; ARCH-13 "decided" never "his" | V7 |
| An answered question called unanswered, or a (b) question called waiting (ARCH-03, ARCH-05, ARCH-07, ARCH-09, X6) | Tampering | ARCH table statuses from INDEX; the phase 1 reading rule from MA §4a | V7 |
| A gap hidden as a decision (research seed cited as a decision) | Spoofing | `GAP #n` grammar; every gap shown at least once; manual cell re-read (D-02) | V2, V3, manual |
| A write outside the folder, or a rewrite of another phase's text | Tampering | BASE diff against allowed paths; insert-only numstat on three files; register, v4, todos, questions untouched | V8, V9 |
| Private-group facts in a hand-off (demo or real group names, addresses, emails) | Information disclosure | hand-offs use ids and the labelled demo group only; fellowship walk names no real group; no `0x` addresses | V12 |
| A date later than the desktop clock, or an outside date presented as ours | Repudiation | record's own header `Date:` is the cap; 2026-12-09 only as a cited fact | V10 |
| Code-reading finding presented as verified, or rated HIGH | Repudiation | label "unverified, code reading"; no HIGH (memory rule) | V12 |
| A check that cannot fire (this script has never run) | Repudiation | selftest plants; first execution task runs it and fixes it; `09-RECORD-CHECK.md` records the run | selftest |

## Assumptions Log

| # | Claim | Section | Risk if wrong |
|---|-------|---------|---------------|
| A1 | Phase 1-8 executors follow their plans' fixed headings and row labels, so the script's `sec`/`sub3` anchors find them | 1.2 | V1 and V7 mis-read a record; fix at execution by reading the records |
| A2 | Selftest counts quoted per phase (24, 20, 39, 21, 37, 53) are plan targets, not observed | 1.1 | none for phase 9's logic |
| A3 | The mutations in `selftest` apply to a record written as section 9 fixes (for example G1's quote in the record contains `narrow the roles so the site does not have to say who else can read`) | 9 | a case prints MISSED until adjusted |
| A5 | 3 D-08's decision id and revision come from the decision work D-16 groups into platform step (5) (read: 3 D-04 to D-06, D-12, D-13), not from another step | 7.3 | order flag 2 becomes moot |
| A6 | The uniform "does a token match" rules treat `H4 (11-13)` as the only H4 form; plan 02-02:150 writes two dates in one parenthesis | 1.2 | a false V7 date finding on that form, fix by a hand note |

## Open Questions (not researched: no network)

1. Drupal 10 end of life, Open Social after 14.0.0, extended support: all from research, not re-checked (section 5 list).
2. Does the sign-in service give one address per person across sites (#13), and can `group_permissions` 2.0.0-rc4 hide a group's member list from its members (#11, spike S2), and are there Hats term-limit modules (#10)? CONTEXT carries them as deferred.
3. The three web3 PHP files (`ProposalPublisher.php:178`, `SettingsBuilder.php:121,156-157`, `SiweAuthController.php:57`) are not in this checkout (`html/modules` holds only `custom/` and a README; `find` for the first and third printed nothing): no observation. Their findings stay "unverified, code reading".
4. Recommendation for the lead (decisions, not research): revise plans 04-01..04-04 and `04-RESEARCH.md` V4b (E1) before phase 4 runs; decide whether phase 1's X6 gets the same revision or only the reading rule; decide where phase 9 harvests new gaps (#27+) when 08-03:125 says a gap "comes back as a correction to this record" while phase 9 is insert-only.

## Environment Availability

Not probed (no runs allowed). [CITED: 08-RESEARCH.md "Environment Availability": bash 5.2.21, GNU grep 3.11, mawk 1.3.4, perl 5.38.2, python3 3.12.3, git 2.43.0.] Observed in this session's tool shell (not a check run): `grep` is ugrep; `awk` is mawk. No service, database or network is needed. Missing dependencies: none.

## Sources

Primary (read this session, by path): `09-CONTEXT.md` (all), `09-DISCUSSION-LOG.md`; `01`-`08` PLAN frontmatter and the fixed-outline blocks; `04-CONTEXT.md:25-57`; `02-CONTEXT.md:41`; `08-RESEARCH.md` validation section and `08-VALIDATION.md`; `RULINGS-REGISTER.md` rows W19, E2, D18, D19, G13, G11, F20, F21, F31, F16, F32, F24, F1, F12, S9, H1, W15, line 301, plus an id-to-line check of 68 ids; `questions/INDEX.md`, `ls` of the questions folder; `research/STACK.md:26-28, 37-38, 161, 166, 318-340`, `SUMMARY.md:17, 21-23`, `FEATURES.md:42, 118-135, 170, 189, 335-345, 406-417`, `PITFALLS.md:67-73, 434-444, 508`, `ARCHITECTURE.md:162`; `STATE.md`, `ROADMAP.md:256-264`, `REQUIREMENTS.md:132`, `MILESTONE-ASSUMPTIONS.md:19, 36-37, 59, 139-168`, `V4-NOTES.md`, `TODO-MAP.md`, `BUILD-GUIDANCE-1124.md:1-38`; `composer.json:9`, `composer.lock`; two todos; `25.3-TOM-ANSWERS-1112.md:145`; `localnodes_platform.info.yml:41`, `localnodes_demo/content/entity/group.yml:154-156`; `NETWORK-CHOICE-1112.md` (table rows only).
Secondary: none (no web). Tertiary: none.

## Metadata

**Confidence breakdown:** inputs and fixed names HIGH-for-planning (read from plan text; not records); gap audit MEDIUM (keyword plus targeted reads); TEST-03 LOW-to-MEDIUM (research restated, not re-checked); script LOW until run. No finding is rated HIGH on code reading alone.
**Research date:** 2026-11-24. **Valid until:** the condition at the top.
