# Impeccable critique of the live Phase 22 screens (plan 22.1-11)

Judged against `.planning/brand/PRODUCT.md` and `.planning/brand/DESIGN.md` (written by hand from `BRAND.md` and the token source, 2026-11-08). Severity is Impeccable's own scale: P0 blocking, P1 major, P2 minor, P3 polish. Criterion 5 covers P0 and P1 only.

Site: this lane's own DDEV site `fresh3-p21b` (http://fresh3-p21b.ddev.site:33000), not the shared `fresh3` site the plan names (orchestrator, 2026-11-08). Personas are the a11y suite's fictional `a11y-steward` and `a11y-member`; group "A11y Garden" (id 1).

## Safety (D-07, T-22.1-31 and T-22.1-32)

Every Impeccable command carries `DO_NOT_TRACK=1 IMPECCABLE_NO_TELEMETRY=1 IMPECCABLE_HOOK_DISABLED=1`. Never run: `hooks on`, `update`, `install`, `link`, `doctor --fix`. `.impeccable/` is in `.gitignore`; its snapshots are copied here.

`impeccable telemetry status` (2026-11-08):

```
telemetry: off (DO_NOT_TRACK is set). Rolls still work; the roll API is told not to record them, and no choice is sent.
```

`impeccable hooks status` (2026-11-08):

```
Impeccable design hook
  state:        enabled
  shared file:  .impeccable/config.json (using defaults; file not present)
  local file:   .impeccable/config.local.json (not present)
  ignoreRules:  (none)
  ignoreFiles:  (none)
  ignoreValues: (none)
  maxFindings:  5
  maxChars:     8000
  env override: IMPECCABLE_HOOK_DISABLED=1
  cache file:   .impeccable/hook.cache.json (not present)
```

"state: enabled" is the config default for a project nobody ran `hooks on` in; it names no installed hook. No hook manifest exists: `grep -i impeccable` over `.claude/settings.json`, `.claude/settings.local.json`, `~/.claude/settings.json` and `~/.claude/settings.local.json` finds nothing (files absent or clean), and `IMPECCABLE_HOOK_DISABLED=1` is set on every command. No hook fired at any point.

## Context-discovery spike (Task 1 step 3, Q7)

Command: `DO_NOT_TRACK=1 IMPECCABLE_NO_TELEMETRY=1 IMPECCABLE_HOOK_DISABLED=1 .claude/skills/impeccable/scripts/impeccable context --target html/modules/custom/localnodes_import/css/import.css`, run after PRODUCT.md and DESIGN.md existed in `.planning/brand/`.

**Result: NOT FOUND.** The resolved context reads `"productPath": null`, `"designPath": null`, `"surfaceBriefPath": null`, and the directives are `NO_PRODUCT_MD` and `PRODUCT_INIT_REQUIRED`. Impeccable does not load the brand files from `.planning/brand/`. Q7 is therefore not void: Task 2 needs an answer (`root-files` or `manual-read`) before Task 3.

## Task 2 decision (Q7)

**manual-read.** Decided by the orchestrator on 2026-11-08 via inbox Q7 (technical question, D-13). The brand files stay in `.planning/brand/`; no copies at the repo root, none in `../localnodes-onboarding`. Before each critique the agent reads `.planning/brand/PRODUCT.md` and `.planning/brand/DESIGN.md` directly (Impeccable's documented "context loading did not run" route), and each snapshot says so in its second paragraph.

## Method and limits

- The executor has no sub-agent tool, so every run is the degraded single-context path, and each snapshot's first line says so. On the S2 run the screenshots and computed styles (Assessment A's evidence) were read first, but the detector (Assessment B) ran before the review was written down; its one finding, a false positive, shaped none of the priority issues. In the Task 3 passes the design review was written down before `detect` ran (`pass-notes-first.md`, `pass-notes-final.md`).
- Authenticated screens: Impeccable's URL scan has no session option. A Chromium started by Playwright with the a11y storage state and `--remote-debugging-port=9222 --remote-debugging-address=127.0.0.1` opens the screen; `impeccable detect --cdp 9222 --target <part of the URL> --json` scans it as shown. **CDP worked.** The overlay route was not needed. The browser is closed after each run (T-22.1-33); the port was confirmed closed afterwards.
- The scratch drivers (`screens.mjs`, `detect_all.sh`) are throwaway and not committed: launch `chromium` with those two flags, `newContext({ storageState: tests/a11y/.auth/<persona>.json })`, `goto` the screen, run any setup (open the chat and ask the canned question, hold the batch steps), wait for `networkidle`, then run `detect --cdp` and stop the browser. The AI endpoints (`/api/deepchat`, `/api/ai/overview`) are answered with the a11y suite's canned bodies, so no live AI call is made.
- Task 3's **first** pass snapshots were written up after the fixes, from that pass's own notes (`pass-notes-first.md`, taken before any `detect` ran) and detect output (`detect/<screen>-detect.json`); their timestamps are therefore later than the final pass's detector runs. The **final** pass is a fresh browser run and scan after the fixes (`detect/<screen>-final-detect.json`).
- S7 was scanned in two states (chat open, and answered with citations); both gave the same counts, recorded in one row.
- Anonymous: `/group/1/stream` redirects a visitor to `/user/login`, so the plan's "group stream page anonymously" is the login page plus a public topic page (`/node/1`) and the home page.
- The members-only import screens (S1 to S5) have no member view: a member cannot open them, so they are steward-only.

## Results

Severity is mine, on Impeccable's P0 to P3 scale. Every screen ends at 0 P0 and 0 P1. Each P1 below names its fix commit.

| Screen | Persona | Run | P0 | P1 | Snapshot |
|--------|---------|-----|----|----|----------|
| S1 import landing, empty (`/group/3/import`) | steward | first | 0 | 0 | `2026-11-08T23-43-30Z__fresh3-p21b-ddev-site-group-3-import.md` |
| S1 import landing, empty (`/group/3/import`) | steward | final | 0 | 0 | `2026-11-08T23-43-46Z__fresh3-p21b-ddev-site-group-3-import.md` |
| S1 import landing, populated (`/group/2/import`) | steward | first | 0 | 0 | `2026-11-08T23-43-32Z__fresh3-p21b-ddev-site-group-2-import.md` |
| S1 import landing, populated (`/group/2/import`) | steward | final | 0 | 0 | `2026-11-08T23-43-47Z__fresh3-p21b-ddev-site-group-2-import.md` |
| S2 upload files (`/group/1/import/files`) | steward | first | 0 | 0 | `2026-11-08T23-17-35Z__fresh3-p21b-ddev-site-group-1-import-files.md` |
| S2 upload files (`/group/1/import/files`) | steward | final | 0 | 0 | `2026-11-08T23-43-48Z__fresh3-p21b-ddev-site-group-1-import-files.md` |
| S3 web pages (`/group/1/import/web`) | steward | first | 0 | 0 | `2026-11-08T23-43-33Z__fresh3-p21b-ddev-site-group-1-import-web.md` |
| S3 web pages (`/group/1/import/web`) | steward | final | 0 | 0 | `2026-11-08T23-43-50Z__fresh3-p21b-ddev-site-group-1-import-web.md` |
| S4 run report (`/group/1/import/runs/56`) | steward | first | 0 | 1 | `2026-11-08T23-43-34Z__fresh3-p21b-ddev-site-group-1-import-runs-56.md` |
| S4 run report (`/group/1/import/runs/56`) | steward | final | 0 | 0 | `2026-11-08T23-43-51Z__fresh3-p21b-ddev-site-group-1-import-runs-56.md` |
| S4 progress (`/batch`, held at 0 of 3) | steward | first | 0 | 0 | `2026-11-08T23-43-35Z__fresh3-p21b-ddev-site-batch.md` |
| S4 progress (`/batch`, held at 0 of 3) | steward | final | 0 | 0 | `2026-11-08T23-43-52Z__fresh3-p21b-ddev-site-batch.md` |
| S5 searchable status, lists open (`/group/2/import`) | steward | first | 0 | 0 | `2026-11-08T23-43-36Z__fresh3-p21b-ddev-site-group-2-import.md` |
| S5 searchable status, lists open (`/group/2/import`) | steward | final | 0 | 0 | `2026-11-08T23-43-53Z__fresh3-p21b-ddev-site-group-2-import.md` |
| S6 Source box, web page (`/node/1`) | member | first | 0 | 1 | `2026-11-08T23-43-38Z__fresh3-p21b-ddev-site-node-1.md` |
| S6 Source box, web page (`/node/1`) | member | final | 0 | 0 | `2026-11-08T23-43-55Z__fresh3-p21b-ddev-site-node-1.md` |
| S6 Source box, uploaded file (`/node/2`) | member | first | 0 | 1 | `2026-11-08T23-43-39Z__fresh3-p21b-ddev-site-node-2.md` |
| S6 Source box, uploaded file (`/node/2`) | member | final | 0 | 0 | `2026-11-08T23-43-56Z__fresh3-p21b-ddev-site-node-2.md` |
| S6 Source box on a public page, signed out (`/node/1`) | anonymous | first | n/a | n/a | not run before the fixes; same page as the S6 web row, whose first pass found the placeholder P1 |
| S6 Source box on a public page, signed out (`/node/1`) | anonymous | final | 0 | 0 | `2026-11-08T23-43-57Z__fresh3-p21b-ddev-site-node-1.md` |
| S7 chat answer with citations (`/group/1/stream`) | member | first | 0 | 1 | `2026-11-08T23-43-41Z__fresh3-p21b-ddev-site-group-1-stream.md` |
| S7 chat answer with citations (`/group/1/stream`) | member | final | 0 | 0 | `2026-11-08T23-43-58Z__fresh3-p21b-ddev-site-group-1-stream.md` |
| S8 AI overview (`/search/all/bioregionalism`) | member | first | 0 | 0 | `2026-11-08T23-43-42Z__fresh3-p21b-ddev-site-search-all-bioregionalism.md` |
| S8 AI overview (`/search/all/bioregionalism`) | member | final | 0 | 0 | `2026-11-08T23-43-59Z__fresh3-p21b-ddev-site-search-all-bioregionalism.md` |
| Login page, signed out (`/user/login`) | anonymous | first | 0 | 0 | `2026-11-08T23-43-44Z__fresh3-p21b-ddev-site-user-login.md` |
| Login page, signed out (`/user/login`) | anonymous | final | 0 | 0 | `2026-11-08T23-44-01Z__fresh3-p21b-ddev-site-user-login.md` |
| Anonymous home page, extra (`/`) | anonymous | first | n/a | n/a | not run before the fixes; added in the final pass as a stand-in for the group stream, which sends a visitor to login |
| Anonymous home page, extra (`/`) | anonymous | final | 0 | 0 | `2026-11-08T23-44-02Z__fresh3-p21b-ddev-site.md` |

## P0 and P1 found, and the fix

| Screen | Sev | Finding | Fix |
|--------|-----|---------|-----|
| S4 run report | P1 | "Import more documents", the only next step on a finished import, took the body text colour with no underline, so it read as plain text | `2a178d6`: `import.css` gives `.localnodes-import-report__more` (and `.localnodes-import-upload__back`) the link token colour and an underline; the same rule also fixes the S2 and S3 "Back to import options" link (P2) |
| S6 Source box (web page, uploaded file; the same page signed out shows the same form) | P1 | The comment box's placeholder, its only prompt, was 2.8:1 on white (stock grey) | `8ffb6a9`: `ln-overrides.css` sets `.form-control::placeholder` to the muted text token (7.46:1); rendered `rgb(85, 85, 85)` |
| S7 chat answer (the group stream) | P1 | Same placeholder on the post box, "Say something to the group" | `8ffb6a9`, as above |

Also fixed as P2, in the same commits: the published-date and author meta line (4.48:1, `8ffb6a9`) and the stream card's post date (4.48:1, `dda12e4`), both to the muted text token. WINDOWS 45 is `8ffb6a9` (below).

No P0 on any screen. Each snapshot's frontmatter records its counts, for example the S2 first run `p0_count: 0`, `p1_count: 0` and the S4 report first run `p0_count: 0`, `p1_count: 1`.

## Left alone (P2 and P3, not in criterion 5) and put to Tom

- **Put to Tom, not changed (D-13):**
  - The "Joined" group button is a solid amber fill; BRAND.md section 5 says the highlight is never a button. Which colour a joined state takes is not in the brand files. Recorded in WINDOWS.
  - The anonymous home hero reads "powered by Open Social, the plug-and-play community solution for NGOs and semi-governmental organizations" (stock copy, and the home page is not a Phase 22 screen). Replacement copy is Tom's. Recorded in WINDOWS.
  - Montserrat is flagged `overused-font` on every screen: Tom's approved typeface, a false positive.
  - The 4px left rule on the Source box and the AI overview is flagged `side-tab`: the approved mark (BRAND.md section 5), a false positive.
- **P2:** S2 h1 20px/500 below the h2 (type scale says 28/600); S2 and S3 file picker and "Import" buttons 35px against the 44px rule (WCAG 2.5.8 passes); S2 filled-state remove button wraps; S4 refresh icon above the baseline; S4 progress page has no site chrome; S1 empty-state card repeats the cards' links; S1 Past imports link text is a date only; S5 disclosure controls are light; chat label still "AI assistant" (22.1-13); chat launcher offered on the login page; the floating chat bar can cover the overview's last source.
- **P3:** left third of the page empty at 1280; straggler line in a quote; h2 followed by h4 or h5 (socialblue); 12px "Forgot password?"; stray space before the full stop after a linked `[1]`; thin empty progress track.
- Not a defect: on S6 file, the topic body shows `<p>We agreed to share the tool shed rota.</p>` as text because `tests/a11y/seed-source-box.php` saves it in the `plain_text` format.

## WINDOWS 45 (sort icon)

Fixed in `8ffb6a9`. Browser check on a `th.sortable` header: `::after` background `rgb(23, 108, 147)` and rendered icon pixels `rgb(23, 108, 147)` (the primary), at full opacity. **Correction to the 22.1-10 finding:** the stock-blue stroke in `brand.css` never painted. socialbase's `.table th.sortable a::after` is more specific and drew the same shape in black at 40% opacity (a grey mark, about 3:1), so the visible icon was grey, not light blue; the `%2329abe2` string stays in `brand.css` unpainted, so a search for it would raise a false alarm. The new rule makes the icon the primary on purpose, with a mask so no colour literal is in the CSS (guard passes).

## Token checks and accessibility suite after the fixes

After the last CSS change (`dda12e4`):

- `node scripts/tokens/check_contrast.mjs`: `RESULT: PASS (209 OK, 6 EXCLUDED)`.
- `node scripts/tokens/check_raw_colors.mjs`: `RESULT: PASS (418 files)`.
- `node --test scripts/tokens/tests/*.test.mjs` (files named, Node 24 rejects a directory): 126 tests, 126 pass, 0 fail. Two tests (`ln-overrides.css has no colour literal` and `Group A ... nine rules`) failed on the first draft of the CSS, because a hex in a comment and the extra rules sat inside the accent block; the comment was reworded and the new rules moved after it.
- `node scripts/tokens/build_tokens.mjs --check`: `RESULT: PASS (4 OK)`.
- A11y: `LN_BASE_URL=http://fresh3-p21b.ddev.site:33000 LN_BROWSER_CHANNEL=chromium npx --no-install playwright test -c tests/a11y/playwright.config.ts <every spec except treasury*>` (not `npm run test:a11y`, which points at the shared fresh3 site). **226 passed, 1 failed, 266 skipped by design.** Drupal projects: anonymous 18 (17 + the documented login `test.fail()`), steward 102, member 48 = **168 passed, 0 failed**, the same as 22.1-10. The `onboarding` project (the Nuxt sign-up site, which these Drupal changes do not touch): 58 passed, 1 failed: `onboarding.spec.ts:534` "pointer hover keeps text contrast, invite", `page.goto: net::ERR_CONNECTION_REFUSED at http://localhost:3000/invite`, because no Nuxt dev server was running. The one failure is the missing server, not a result about any page. Server-side AI calls during the run: 49 attempted, 49 denied, 0 reached a provider.
- The suite's rewrites of the tracked result JSON under the Phase 22 and 23 `a11y` folders were reverted with `git checkout --` and are in no commit.
- Not run: the Phase 21 treasury specs (`safe_governance` is missing on this site; see 22.1-10).

## S2 findings (first run, kept as recorded in Task 1)

Detector (`2026-11-08-S2-steward-detect.json`): 1 finding, `overused-font` (warning), "Primary font: montserrat (100% of text)". False positive for this project: Montserrat is Tom's approved typeface (BRAND.md section 6, 2026-11-06, card 3), so it is not fixed (D-13).

Design review:

| Sev | Finding | Fix commit |
|-----|---------|-----------|
| P2 | h1 "Upload Files" is 20px/500, weaker than the h2 "Choose your files" at 20px/600; BRAND.md section 6 says one 28px/600 h1 | not fixed (P2) |
| P2 | The file picker's "Choose Files" button is the browser default | not fixed (P2) |
| P2 | "Import files" is 35px tall at 14px/400; BRAND.md section 7 says every control is at least 44px (WCAG 2.5.8's 24px passes) | not fixed (P2) |
| P2 | "Back to import options" has no underline or colour beside the button | fixed in `2a178d6` |
| P2 | Filled state: the remove button of an un-importable file wraps onto its own row | not fixed (P2) |
| P3 | At 1280 wide the left third of the page is empty (socialbase layout) | not fixed (P3) |

No P0 or P1 on S2, so no S2 fix is owed under criterion 5. The two page titles are in Title Case by Tom's ruling (2026-11-07, Phase 21 page titles) and were not judged against the sentence-case rule.

# Nuxt sign-up site and landing page (plan 22.1-12)

First pass done 2026-11-09. The fix pass and the final rows follow in the continuation; nothing in the Nuxt repo has been changed yet. Judged against the same `.planning/brand/PRODUCT.md` and `DESIGN.md`, read directly before each critique (manual-read, inbox Q7); the snapshots say so.

## Setup (Q8 ruling, option a)

- Worktree `/home/dev/Code/localnodes/onboarding-p21b`, branch `feat/22.1-critique-fixes`, cut from `lane/phase-23` at `4b8cc45`. `npm ci` ran inside it. The main onboarding checkout (`/home/dev/Code/localnodes/localnodes-onboarding`, Phase 23's) was not touched: no checkout, commit, stash or edit there; the only write to its `.git` is the new worktree and branch.
- Dev server: `NUXT_LAUNCH_OPEN=true npx nuxt dev --port 3121 --host 127.0.0.1` from the worktree, in the background, log at `/home/dev/executor-runs/nuxt-dev-3121.log`. Port 3000 was not used. The launch gate redirects `/onboarding`, `/success` and `/cancel` to `/#early-access` unless `NUXT_LAUNCH_OPEN=true`, so the flag is set for this process only (no `.env` file).
- The plan's precondition (clean tree, `main` equals `origin/main`, port 3000 free) was replaced by the Q8 ruling; recorded as a deviation in the SUMMARY.
- No live call: the dev server has no Stripe, Resend, Upstash, Gemini or Coolify keys. States that need the sign-up API are answered in the browser with `page.route`, the way the a11y suite does (`tests/a11y/helpers/onboarding-mocks.ts`): the form loads `/invite` first, answers the room, price and address reads, sets the invited details and moves to `/onboarding` with the client router. A plain server load of `/onboarding` has no Redis and shows the full state ("Waiting for Room"); it is scanned as its own state.
- Scan route: a Playwright Chromium bound to `127.0.0.1:9222` opened each state at 1280x800 and at 390x844, and `impeccable detect --cdp 9222 --target <path> --json` scanned it; URL-mode scans (`detect <url> --viewport WxH --json`) of the four routes gave the same findings. The browser was closed after each run and the port confirmed closed. Nuxt DevTools' own dev-only panel is hidden in the page first (it never ships).
- Safety: every command carried `DO_NOT_TRACK=1 IMPECCABLE_NO_TELEMETRY=1 IMPECCABLE_HOOK_DISABLED=1`; `telemetry status` reads off, `hooks status` reads the same defaults as above with the env override set, no hook manifest exists in `.claude/settings.json`, `.claude/settings.local.json` or the user settings. `hooks on`, `update`, `install`, `link` and `doctor --fix` were not run.
- Single-context: the executor has no sub-agent tool, so every snapshot says so. The design review (`pass-notes-nuxt-first.md`, with the measurements in `nuxt-measure/`) was written before any `detect` ran on these pages.
- Out of the first pass: the success states with a live build (progress with real steps, failed, stopped, held, declined, welcome). The plan names only the states reachable without a live checkout: no session and an unknown session (plus a failing status read).

## Results, first pass

Severity is mine, on Impeccable's P0 to P3 scale. The detector found no primary issue on any page beyond Montserrat (approved), so both P1s come from the design review.

| Screen | Persona | Run | P0 | P1 | Snapshot |
|--------|---------|-----|----|----|----------|
| /onboarding (form, error summary, full state) | anonymous | first | 0 | 0 | `2026-11-09T06-05-05Z__localhost-3121-onboarding.md` |
| / (landing page) | anonymous | first | 0 | 1 | `2026-11-09T06-05-05Z__localhost-3121.md` |
| /success (no session, unknown session, failing read) | anonymous | first | 0 | 0 | `2026-11-09T06-05-05Z__localhost-3121-success.md` |
| /cancel | anonymous | first | 0 | 1 | `2026-11-09T06-05-05Z__localhost-3121-cancel.md` |

## P0 and P1 found (first pass), fix pending

| Screen | Sev | Finding | Fix |
|--------|-----|---------|-----|
| / | P1 | The dark bands (hero, "Fund what matters", the header on the landing page) render near-black zinc `rgb(9, 9, 11)`, not the approved band `#082f49`, and the band's muted text, button text and answer-card colours are zinc too. 22.1-04 left it interim (TODO(22.1-08)) and 22.1-08 never wired `targets.nuxt.band` into `ln-tokens.css` | pending: render the band roles through the token source and regenerate `ln-tokens.css` |
| /cancel | P1 | h1 is 24px at weight 700 (the brand has one 28/600 h1 per screen and 600 as the only emphasis weight); the page is centred with a 64px decorative arrow while the other task pages are left aligned | pending: size, weight and layout only; the copy is not changed |

## Put to Tom, not changed (D-13)

- The header's filled "Get early access" button sits beside the sign-up form's own primary button (brand: one primary per screen; an invited person is offered the early-access list). Tom approved the header button.
- The landing page's section sizes: h2 30px, h3 and lead text 18px, form heading 36px, "Pause examples" 12px, against the approved four sizes plus the 48/36 hero.
- /cancel's words ("Payment cancelled", "Try Again", the line under it) are pre-brand copy that is in neither LANDING.md nor 23-UI-SPEC; the title says "Payment Cancelled" and the h1 "Payment cancelled".

## Left alone (P2 and P3, not in criterion 5)

- **P2:** controls under 44px on every page (inputs and the primary button 40, small buttons 32, header links 32; all pass WCAG 2.5.8; the same class 22.1-11 accepted as P2); weight 500 on labels, nav and button text; the full-state page title; the dark-band focus ring is sky-blue where the brand says the highlight; the garden illustration's glow and looping pings; an unknown session shows build steps (Phase 23's behaviour).
- **P3:** error summary heading 16/600 and no icon in the error text; a stray "." after the footer wordmark on mobile; stragglers and unbalanced headings (advisory); the `bounce-easing` advisory, reported on `body` with no element.
- The detector flags Montserrat (`overused-font`) on every page: Tom's approved typeface, a false positive.

## Fix pass and final rows (plan 22.1-12, second half)

Fixes are on the onboarding branch `feat/22.1-critique-fixes` (base `4b8cc45`, tip `f989977`, nothing pushed; Phase 23 merges) and in fresh3's token source. Each fix was test-first: a RED commit, then the fix.

| Finding | Fix | Commit |
|---------|-----|--------|
| / P1: dark bands near-black zinc, not the approved band | fresh3: the Nuxt `.dark` roles alias `semantic.band` (page, text, muted text, button text, primary), accented border to the 400 neutral, the muted-on-accented exclusion removed; onboarding: `ln-tokens.css` regenerated, answer card and chip from the ln-brand-900 and -100 shades, TODO comments replaced | fresh3 `dc858993` (test), `9ba8145c`; onboarding `9d61b02` (test), `3093268` |
| /cancel P1: 24px/700 h1, centred with a 64px arrow | 28/600 h1, task-page container, no icon, words unchanged | `441d384` |
| header "Get early access" a second primary (P2, orchestrator approved) | solid on the landing page, neutral outline everywhere else | `bfacfae`, `e7ec7d0` |
| landing sizes 30/36/18/12px (P2, orchestrator approved) | 28px section headings, 20px card headings, 16px lead text, 14px chip and Pause button; lead paragraphs `max-w-xl` | `dd03fd3`, `f989977` |

Pages counted as having their own primary action (header button outlined): /onboarding, /success, /cancel and every other route off the landing page (/invite, /invite/verify, /unsubscribe). The landing page keeps the solid header button (Tom approved it; the hero and the form repeat the same call). /success's no-session state has no primary of its own, so the outlined header button leaves it with none, which is allowed.

The first re-run after the size change raised two `line-length` warnings (16px paragraphs at `max-w-3xl`, about 93 characters, against the brand's 72); capped at `max-w-xl` in `f989977` and re-run clean.

### Final rows

Final pass 2026-11-09 on the same server (restarted once so `npm run build` could run), desktop and mobile, every state of the first pass. Snapshots `2026-11-09T06-18-09Z__localhost-3121*.md`, detector output `detect/NUXT-*-final-detect.json`, measurements `nuxt-measure-final/`. The detector's only primary finding on any page is Montserrat (approved); everything else is advisory.

| Screen | Persona | Run | P0 | P1 | Snapshot |
|--------|---------|-----|----|----|----------|
| /onboarding | anonymous | final | 0 | 0 | `2026-11-09T06-18-09Z__localhost-3121-onboarding.md` |
| / | anonymous | final | 0 | 0 | `2026-11-09T06-18-09Z__localhost-3121.md` |
| /success | anonymous | final | 0 | 0 | `2026-11-09T06-18-09Z__localhost-3121-success.md` |
| /cancel | anonymous | final | 0 | 0 | `2026-11-09T06-18-09Z__localhost-3121-cancel.md` |

Measured on the final run, every state and viewport: no text node under 4.5:1, no horizontal scroll at 390, only the four brand sizes (plus 48 and 36 for the hero), focus rings visible.

### Left alone, and for Phase 23 or Tom

- Controls under 44px stay P2 (orchestrator, 2026-11-08). Weight 500 on labels, nav and button text stays P2.
- /cancel's copy and the title and h1 case are Phase 23's (orchestrator, 2026-11-08). The unknown-session behaviour is Phase 23's.
- Not edited because Phase 23 is in them: `success.vue`, `OnboardingForm.vue`, `main.css`, `tokens.test.ts`. The garden illustration's glow and looping animation sit in a component Phase 23 uses; recorded only.
- Follow-up in fresh3: WINDOWS 42 still open for the two dark pairs on `--ui-bg-accented` (dimmed 4.07, error 3.78).
