# 23-44 summary: landing page v5, built from prototype 5

**Branch:** `lane/landing-v5` in `localnodes-onboarding`, head `b14f041` (`86ae91e` at review, then comment cleanup `5655880` and the font fix `b14f041`). Not merged, not pushed, not deployed.

## What was built

The home page now matches prototype 5. It has five sections:
- the hero, with the typed-question demo;
- the "six places" strip;
- Decide;
- Fund;
- Yours.

The close is a dark band holding the real early-access form and the privacy block. All of the home page's motion runs through one controller, `useHomeDemos`. That controller handles pause, resume, live reduced motion, only starting an act once it is fully on screen, and cleanup. Every demo string and figure lives in `app/data/home-demo.json`. The colours and layout live in `app/assets/css/home-v5.css`.

The header and footer are dark on the home page. Their nav now reads How it works → `/#decide`, Open source → `/#yours`, Demo sites → `/#demo`. These nav links show on every page.

## Guards changed

- **Claims check (`scripts/check-landing-claims.mjs`):** the price rule exempts only the three demo amounts in the fund window. Each must be boxed alone, sit inside `#fund`, and match the demo data. A price or rate word next to a box fails. The check reads the page twice, once as seen and once as read aloud (sr-only), so text hidden from either reading cannot mask such a word. Attribute names are parsed, so the word "hidden" inside a value hides nothing.
- **Colour guard (`tests/unit/tokens.test.ts`):** literal colours are allowed only in `home-v5.css`, and only as approved custom properties under four selectors, with `@keyframes` and width or reduced-motion `@media` only. Strings, comments and named colours can't get around it.

## Plain words (audit H01–H05)

The prototype copy was clean on all five:
- **H01:** there is no "No fees for members" line.
- **H02:** the page says "group fund".
- **H03:** the problem line ("…lives in six places and one person's memory") is about knowledge, not money, so it stays.
- **H04:** the form option now reads "Online community or working group". The stored value is still "Online guild or DAO" (`app/utils/group-kinds.ts`). A browser check confirmed the POST sends the old value.
- **H05:** there is no "Own the infrastructure" heading.

`tests/unit/plain-words-home.test.ts` bans the phrases and pins the stored values.

## Reviews

Codex code review under the eviltickets sign-in (`CODEX_HOME=~/.codex-laptop`). The MERGE covers the code. The reviews did not see the 1440 layout-shift failure: round 2 quoted an older saved CLS file, which has since been overwritten, and round 3 read only `86ae91e`.
- **Round 1:** REVISE, with 5 findings.
- **Round 2:** 4 resolved, 1 not resolved, and 1 new P2. Both were in the claims guard.
- **Round 3 (commit 86ae91e):** **MERGE**.

The plan itself went through two Codex rounds before the build.

## Results

- vitest: 59 files passed (1 skipped); 2748 tests passed, 152 skipped.
- typecheck: 12 `error TS` lines. These are the 6 unique server-file errors that were already there before this work; none are new.
- `check:claims` on the built page: PASS.
- Browser specs (`tests/a11y/landing-v5.spec.ts` plus the rewritten landing block in `onboarding.spec.ts`): 23 of 24 pass. The full onboarding project earlier: 52 passed, 17 skipped, 0 failed.
- CLS: see "Layout shift" below.

## Layout shift

**One browser test fails: 1440, unthrottled, budget 0.01.** On a fresh visit at 1440, CLS is **0.0427**. That passes the 0.1 web standard but misses the plan's 0.01 budget. The test is not flaky: it failed in 5 of 5 runs today. Two earlier runs measured 0.00005; those were before the fix commits and depended on load timing.

| Width | Unthrottled (budget 0.01) | Throttled: CPU 6x, 1.6 Mbit/s (budget 0.1) |
|---|---|---|
| 1440 | 0.0427 (fails) | 0.0427 (passes) |
| 400 | 0.0030 (passes) | 0.0030 (passes) |

**Cause:** a single shift at about 130 ms, when Montserrat replaces the fallback font (font `loadingdone` fires at about 140 ms):
- the hero answer's words re-wrap, and its later lines move down 25 px;
- the header's nav group and the question bubble narrow by 5 to 11 px;
- the headline moves 3 px.

Throttling changes nothing, so this is the font swap itself, not slow loading. The executor's commit 550a75c removed the larger 0.1445 shift: a button dropping a row and the hero growing 68 px.

**Why it is not fixed here:** fonts load site-wide through @nuxt/ui: `font-display: swap`, size-adjusted fallbacks, no preload. Changing that touches every page, which is outside this plan, and the Codex circuit breaker is used up.

**Recommendation:** a separate, reviewed job that preloads Montserrat and matches the fallback font's metrics to it. Preload alone only moves the lab number. More height reserved in `home-v5.css` won't reach 0.01, because the remaining shift is words re-wrapping inside the answer.

The 0.01 assertion is left as written and has not been loosened. Tom decides between the font job and a looser budget.

**Font fix (`b14f041`, ruled by the orchestrator: one attempt, fixed exit).** `nuxt.config.ts` now keeps only Montserrat's latin, normal file (one variable file, every weight, 35 KB) and preloads it from the page head. Ten font files became one. The text is set in Montserrat on the first paint, so nothing swaps. Trade-offs: italic is slanted from the normal file, and letters outside latin (Polish, Czech and so on) use the size-matched fallback font.

| Width | Unthrottled (budget 0.01) | Throttled (budget 0.1) |
|---|---|---|
| 1440 | 0.00005 (passes, 3 of 3 runs) | 0.00001 (passes) |
| 400 | 0 (passes) | 0 (passes) |

The 0.01 budget stays. No launch todo is needed.

## Not built faithfully, or different from the prototype

- The header is sticky.
- Hero (from 550a75c, to stop the font swap moving the hero): "Show me a" sits on its own line above the four buttons, and the note sits on its own line with Pause below it. In the prototype the label is inline and Pause sits at the end of the note's line. The question bubble keeps room for two lines.
- The hero's call-to-action buttons and the header button are a little smaller than the prototype's, and "Nodes" in the logo is white, where the prototype has it in teal.
- The selector-open axe state has two serious findings from Reka UI under `USelect` (`aria-hidden-focus`, `scrollable-region-focusable`). They are carved out of that one state only.
- The group-kind popup takes the dark band's colours through a new `popupClass` prop on `EarlyAccessForm`. That edit was not in the plan.

## Not changed

- The other pages still use the old blue brand with a light header: /onboarding, /success, /cancel, /invite, /invite/verify, /pilot/continue, /unsubscribe and the error page.
- The old home sections and their tests are still in the repo, including `homepage-copy.test.ts`, which pins the old WhoItsFor cards.
- `ln-tokens.css`, the export-promise lines and the fee-reassurance removals are untouched.
