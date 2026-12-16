# Canvas brief: the Phase 22.1 approval canvas

**For:** the top-level session that builds the Design canvas in 22.1-02 Task 1 (D-02: the canvas needs the Artifact tool, so an executor subagent doesn't build it).
**Written by:** the planner (22.1-01 Task 2), 2026-11-05.
**Inputs:** `.planning/brand/BRAND.md` (the brand guide draft), `.planning/brand/LANDING.md` (the landing page draft and its claims), the captures under `.planning/brand/canvas-inputs/`.

Everything on the canvas is a proposal for Tom except the three positioning items he decided on 2026-11-05 (BRAND.md section 0). The canvas shows choices; it doesn't make them (D-13).

Every value below is copied from BRAND.md, 22.1-RESEARCH Q7 or 22-UI-SPEC Part 1, or measured in this task. The canvas session shouldn't need to re-derive anything.

## 1. Canvas layout

Build it as one canvas with these sections, top to bottom:

1. **Brand board.**
   - Name treatment: "LocalNodes" (proposed) next to the two alternatives in BRAND.md section 2.
   - Logo directions A, B and C (BRAND.md section 4 has each as inline SVG; render them as they are, each in palette A, B and C by setting `color` on the wrapper), on white, on `#f3f3f3`, on the brand primary (reversed) and on the Nuxt dark background `#09090b` (reversed). Show the clear space and the 24px minimum.
   - Type specimen: Montserrat at 16/400 (body), 14/400 and 14/600 (label), 20/600 (heading), 28/600 (display), plus the monospace stack at 14/400 on a short ID (`0x12ab…9f3c`). Beside it the alternative pairing Lexend 600 / Source Sans 3 400 at the same four sizes (BRAND.md section 6).
   - Radius 6 / 8 / 999 on a button, a card and a badge.
   - Spacing scale 4, 8, 16, 24, 32, 48, 64 as bars.
   - Icon pairing: the socialbase sprite icon and its Lucide twin for success, failure, waiting, file, web page, external link, remove (BRAND.md section 8).
2. **Palette A, B and C side by side on each real screen** (section 2 below). One row per screen, three columns (A, B, C), plus a small "stock today" thumbnail on the first row only, so Tom sees what he's moving away from. Under each column, that option's swatches and its pass/fail count from section 4.
3. **Emails, before and after** (section 5): the three captured mails plus one notification, before as captured, then after in each palette.
4. **Landing page** (from LANDING.md): the proposed section order rendered as a long page in the chosen palette's dark mode, with the alternative order listed beside it.
5. **Claims check** (from LANDING.md sections 5 and 6): the claims inventory table (claim, proof or "coming, rung N") and the banned-claims list, so Tom sees every claim the page makes and what will never ship.
6. **Decision panel** (section 7): every item in BRAND.md's decision log as a question with its proposal and alternatives, and room for Tom's answer.

## 2. Real screens

### Screenshots of the running fresh3 site (palette C, live today)

Taken 2026-11-05 with Playwright on the shared fresh3 DDEV site, signed in as the fictional seed steward of the "A11y Garden" group (group 2) for the steward screens and signed out for the login page. File list, URLs and times: `canvas-inputs/screens/README.md`.

| Screen | File | What it shows |
|--------|------|---------------|
| S1 Import landing | `screens/s1-import-landing.png` | h1, intro, the "Upload files" choice card (the "Import web pages" card isn't there yet, 22-24 is unbuilt), the group tab bar (navbar-sec-bg), the main navbar, the site footer |
| S2 Upload files | `screens/s2-upload-files.png` | The full upload form: drop zone, visibility radios, page type, licence and credit inputs, rights checkbox, the primary button |
| S4 Run report | `screens/s4-run-report.png` | "Import finished", the count summary, the results table with an "Already here" neutral badge, the primary "View imported pages" button and the "Import more" link |
| Login page | `screens/login.png` | Signed-out header and the login form (primary button, input borders, links) |
| Group stream | `screens/group-stream.png` | The main navbar, the group hero, the group tab bar with its active tab (second-line active colours), the amber "Joined" button (brand-accent with brand-accent-text), links, the post form, the floating AI assistant |

Two findings from these screenshots for Tom and for 22.1-07:
- **The site footer also carries Open Social's branding**: the Open Social mark and "#MadeToShare by Open Social" on every page. D-11 removes it from email; the site footer needs the same treatment (Tom decides the wording; proposal: "Powered by LocalNodes" with the node mark, BRAND.md section 4).
- **The AI assistant is titled "LocalNodes Liaison" and greets "Welcome to LocalNodes!"** That's the LocalNodes name inside a community's own site, where the product voice says "your community" (BRAND.md section 1). Proposal: "AI assistant" as 22-UI-SPEC S7 already specifies; Phase 22's plan 22-21 sets that label.

### Mirrored from the Phase 22 canvas artboards (not built yet)

ROADMAP Phase 22's plan list, checked 2026-11-05: 22-07 (S1), 22-14 (S2) and 22-17 (S4) are done; 22-24 (S3), 22-25 (S5), 22-20 (S6), 22-21 (S7) and 22-22 (S8) aren't. So these screens are drawn from the Phase 22 canvas (https://claude.ai/artifact/DBgjBQMjpvAybhn1QX5xeF) and 22-UI-SPEC Part 8:

| Screen | Plan that builds it | Mirror from |
|--------|---------------------|-------------|
| S3 Import web pages | 22-24 | Phase 22 canvas artboard; 22-UI-SPEC Part 8 S3 |
| S5 "N of M searchable" | 22-25 | Phase 22 canvas artboard; Part 8 S5 |
| S6 Source box | 22-20 | Phase 22 canvas artboard; Part 8 S6 (tinted card, 4px primary left rule) |
| S7 Chat answer with numbered citations | 22-21 | Phase 22 canvas artboard; Part 8 S7 (DeepChat style file values) |
| S8 AI overview | 22-22 | Phase 22 canvas artboard; Part 8 S8 (tinted card, 4px primary left rule) |

### Mirrored from the Nuxt source (the sign-up site)

Read from `../localnodes-onboarding` at `origin/main` (`c7f35e1`, which includes PR #5's demo labels and hidden price, PR #6's token mirror and PR #7's AGPL licence). The Nuxt dev server was not started (D-12). Mirror these as HTML artboards:

| Page | Source | Mode (orchestrator stance, Tom to confirm) | Contents |
|------|--------|---------------------------------------------|----------|
| `/` landing | `app/pages/index.vue` with HeroSection, HowItWorks, FeaturesSection, SocialProof, LandingCTA, AppHeader, AppFooter | dark | Today's page. The canvas shows LANDING.md's rewrite instead (section 4 of the canvas), with today's hero as a "before" thumbnail |
| `/onboarding` | `app/pages/onboarding.vue`, `OnboardingForm.vue`, `SubdomainPreview.vue` | light | h1 "Name your community", one intro sentence, the name and email form with the live subdomain preview, one primary button |
| `/success` | `app/pages/success.vue`, `ProvisioningProgress.vue`, `ProvisioningComplete.vue` | light | The known-steps progress list (done, in progress, waiting), then the "ready" state with "Open your site" |
| `/cancel` | `app/pages/cancel.vue` | light | h1 "Payment cancelled", one sentence, one primary button |

### Why options A and B are HTML artboards, not screenshots

socialblue's `brand.css` hard-codes its colours, and drupal/color rewrites that file from the palette in its form submit handler (22.1-RESEARCH Pattern 3). Showing A or B on the live site would mean regenerating the shared DDEV site's stylesheets, which Phase 22 is using right now (D-04, D-12), and D-01 forbids any config write before Tom approves. So: palette C is shown from the screenshots, and A and B are HTML artboards that copy the same layouts with A's and B's values from section 3. The canvas should say this in one line under the screens.

## 3. Palette tables

### socialblue's 15 fields

Source: 22.1-RESEARCH Q7 (stock quoted from `socialblue/color/color.inc`; C quoted from `localnodes_platform/config/optional/color.theme.socialblue.yml`; A and B's derived fields computed by darkening in HSL, hue and saturation kept). All 15 values are distinct within each option (checked again in this task; drupal/color needs distinct values).

| Field | Stock (fails AA) | Option A: Open Social hues, failing fields fixed | Option B: darker Open Social blue | Option C: teal (Phase 22 provisional) |
|-------|------------------|--------------------------------------------------|-----------------------------------|---------------------------------------|
| brand-primary | `#29abe2` | `#15759e` | `#176c93` | `#0f766e` |
| brand-secondary | `#1f80aa` | `#175d7c` | `#0f4f6d` | `#134e4a` |
| brand-accent | `#ffc142` | `#ffc142` | `#ffc142` | `#fbbf24` |
| brand-accent-text | `#343434` | `#343434` | `#343434` | `#343434` |
| brand-link | `#33b5e5` | `#14769b` | `#145f82` | `#115e59` |
| navbar-bg | `#333333` | `#333333` | `#333333` | `#27272a` |
| navbar-text | `#ffffff` | `#ffffff` | `#ffffff` | `#ffffff` |
| navbar-active-bg | `#1f1f1f` | `#1f1f1f` | `#1f1f1f` | `#18181b` |
| navbar-active-text | `#f3f3f3` | `#f3f3f3` | `#f3f3f3` | `#f4f4f5` |
| navbar-sec-bg | `#1f7ea7` | `#1d749a` | `#1d749a` | `#0b4d48` |
| navbar-sec-text | `#f9f9f9` | `#f9f9f9` | `#f9f9f9` | `#f9f9f9` |
| second-line-navbar-bg | `#004494` | `#004494` | `#004494` | `#042f2e` |
| second-line-navbar-text | `#fffff1` | `#fffff1` | `#fffff1` | `#fffff1` |
| second-line-navbar-active-bg | `#f2f5f9` | `#f2f5f9` | `#f2f5f9` | `#f0fdfa` |
| second-line-navbar-active-text | `#002f67` | `#002f67` | `#002f67` | `#0a3f3b` |

Semantic roles per option (what the generator in 22.1-03 maps):

| Role | Stock | A | B | C |
|------|-------|---|---|---|
| primary | `#29abe2` | `#15759e` | `#176c93` | `#0f766e` |
| primary-strong (hover, pressed) | `#1f80aa` | `#175d7c` | `#0f4f6d` | `#134e4a` |
| link | `#33b5e5` | `#14769b` | `#145f82` | `#115e59` |
| highlight | `#ffc142` | `#ffc142` | `#ffc142` | `#fbbf24` |
| tint | `#f2f5f9` | `#f2f5f9` | `#f2f5f9` | `#f0fdfa` |
| focus on light | primary | primary | primary | primary |
| focus on dark | highlight | highlight | highlight | highlight |

### Shared tokens (every option)

Quoted from `ln-tokens.css` via 22.1-RESEARCH Q7: text `#343434`, text-muted `#555555`, border-control `#8a8a8a`, divider `#e6e6e6` (decorative only), surface `#ffffff`, canvas `#f3f3f3`, danger `#b42318` on `#fef3f2`, success `#1e6b2e` on `#ecfdf3`, warning-text `#8a5a00` on `#fffbeb`. Nuxt neutral: Tailwind zinc. Font: Montserrat; mono `Menlo, Monaco, Consolas, "Courier New", monospace`. Radius 6 / 8 / 999. Spacing 4..64.

### Nuxt UI 11-shade scales

Nuxt UI needs all 11 shades (50 to 950) for `primary` and `secondary`. Source check for RESEARCH assumption A5: the Tailwind v3 hexes below were checked against **tailwindcss v3.4.17 `src/public/colors.js`** (fetched 2026-11-05 from `https://raw.githubusercontent.com/tailwindlabs/tailwindcss/v3.4.17/src/public/colors.js`, sha256 `28907aa147f4ca19fb3c07bd21e88aac459df8a533e629530eb8b384bcae760d`). The `ctx7` CLI isn't installed on this machine, so the primary source was read directly. **A5 holds:** every sky hex RESEARCH listed matches v3.4.17 (sky 50 `#f0f9ff` … 600 `#0284c7`, 950 `#082f49`), and so do the zinc values used below. The teal and amber scales in today's Nuxt `main.css` also match v3.4.17 exactly.

**Option C** (teal + amber; Tailwind v3.4.17 exactly; today's `main.css`):

| Shade | 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|-------|----|-----|-----|-----|-----|-----|-----|-----|-----|-----|-----|
| brand (teal) | `#f0fdfa` | `#ccfbf1` | `#99f6e4` | `#5eead4` | `#2dd4bf` | `#14b8a6` | `#0d9488` | `#0f766e` | `#115e59` | `#134e4a` | `#042f2e` |
| accent (amber) | `#fffbeb` | `#fef3c7` | `#fde68a` | `#fcd34d` | `#fbbf24` | `#f59e0b` | `#d97706` | `#b45309` | `#92400e` | `#78350f` | `#451a03` |

**Option B** (constructed by the planner on RESEARCH's recipe: Tailwind v3.4.17 sky for 50 to 600 and 950, B's own blues at 700/800/900):

| Shade | 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|-------|----|-----|-----|-----|-----|-----|-----|-----|-----|-----|-----|
| brand | `#f0f9ff` | `#e0f2fe` | `#bae6fd` | `#7dd3fc` | `#38bdf8` | `#0ea5e9` | `#0284c7` | `#176c93` | `#145f82` | `#0f4f6d` | `#082f49` |
| accent | `#fffbeb` | `#fef3c7` | `#fde68a` | `#fcd34d` | `#ffc142` | `#f59e0b` | `#d97706` | `#b45309` | `#92400e` | `#78350f` | `#451a03` |

**Option A** (constructed by the planner, same method: sky 50 to 600 and 950, A's primary `#15759e` at 700 and secondary `#175d7c` at 800; 900 = `#0e4b66`, the first darkening of A's hue (H 198°, S 0.765) in HSL steps of 0.005 that reaches 9.4:1 against white, measured 9.47:1):

| Shade | 50 | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 | 950 |
|-------|----|-----|-----|-----|-----|-----|-----|-----|-----|-----|-----|
| brand | `#f0f9ff` | `#e0f2fe` | `#bae6fd` | `#7dd3fc` | `#38bdf8` | `#0ea5e9` | `#0284c7` | `#15759e` | `#175d7c` | `#0e4b66` | `#082f49` |
| accent | `#fffbeb` | `#fef3c7` | `#fde68a` | `#fcd34d` | `#ffc142` | `#f59e0b` | `#d97706` | `#b45309` | `#92400e` | `#78350f` | `#451a03` |

The A and B accent scales are Tailwind v3.4.17 amber with shade 400 replaced by socialblue's `#ffc142` (planner's construction), so the Nuxt badge colour equals the Drupal accent exactly.

A wrinkle in option A for 22.1-03: A's socialblue link `#14769b` is one step from its primary `#15759e`, so it doesn't fit the scale as a separate shade. On the Nuxt side, A's text links use shade 700 (`#15759e`, 5.16:1 on white). If Tom picks A, 22.1-03 decides whether the token source carries `#14769b` as a Drupal-only link value or moves A's link to a darker value. B and C have no such wrinkle (link = shade 800).

### Nuxt roles, light and dark

| Role | Light (all options) | Dark (landing page only) |
|------|---------------------|--------------------------|
| `--ui-primary` | brand 700 (A `#15759e`, B `#176c93`, C `#0f766e`) | brand 400 (A and B `#38bdf8`, C `#2dd4bf`) |
| `--ui-secondary` | accent 400 | accent 400 |
| `--ui-text` | `#343434` | `#fafafa` |
| `--ui-text-muted` | `#555555` | `#a1a1aa` |
| `--ui-bg` / `--ui-bg-muted` | `#ffffff` / `#f3f3f3` | `#09090b` / `#18181b` |
| `--ui-border` / `--ui-border-accented` | `#e6e6e6` / `#8a8a8a` | zinc-800 `#27272a` / zinc-700 `#3f3f46` today (fails, proposed zinc-500 `#71717a`) |
| `--ui-error` / `--ui-success` / `--ui-warning` | `#b42318` / `#1e6b2e` / `#8a5a00` | `#f87171` / `#4ade80` / `#fbbf24` |
| `--ui-text-inverted` | white (Nuxt UI default) | zinc-900 `#18181b` (Nuxt UI default) |

Nuxt UI defaults the token files don't override yet (`node_modules/@nuxt/ui/dist/runtime/index.css`, read 2026-11-05): light `--ui-text-toned` zinc-600, `--ui-text-dimmed` zinc-400, `--ui-text-highlighted` zinc-900, `--ui-bg-elevated` zinc-100, `--ui-bg-accented` zinc-200; dark `--ui-text-toned` zinc-300, `--ui-text-dimmed` zinc-500, `--ui-bg-elevated` zinc-800, `--ui-bg-accented` zinc-700. They're measured below with the Tailwind v3.4.17 zinc hexes. Nuxt UI 4 uses Tailwind 4's zinc, which is defined in OKLCH, so its rendered values may differ slightly from these hexes (RESEARCH A5's second half: still an approximation; 22.1-08 replaces `zinc` with a token-defined neutral scale).

## 4. Measured contrast

**Method.** Every ratio below was computed in this task with the WCAG 2.2 relative-luminance formula: each channel `c/255`, then `c <= 0.04045 ? c/12.92 : ((c+0.055)/1.055)^2.4`, `L = 0.2126 R + 0.7152 G + 0.0722 B`, ratio `(L1 + 0.05) / (L2 + 0.05)`. The unrounded ratio is compared against the bar (4.5 for text, 3 for non-text and focus); the table prints it to two decimals. The script was a throwaway Node file in the session scratchpad, not a file under `scripts/` (D-01). It reproduces 22-UI-SPEC's and RESEARCH's published numbers (2.62, 2.36, 4.44, 4.34, 2.82, 5.47, 7.58, 2.08).

**Families** (22.1-RESEARCH Pattern 5): P1 socialblue rules that set both a text and a background colour; P2 palette text on the surfaces it lands on (white, canvas, tint); P3 white text on palette fills; P4 the status overrides in `ln-tokens.css`; P5 focus rings (primary on light surfaces, highlight on each dark navbar); P6 controls (checked state, tab underline, progress fill, input borders); P7 status colours; P8 Nuxt light; P9 Nuxt dark; P11 email. P10 (DeepChat) uses the same values as P2/P3 and lands with 22-21. Rows are per option where the value depends on the option, and once in the shared tables where it doesn't.

### The plain statement for option A (D-03)

**Open Social's own look can't ship unchanged, because stock socialblue fails AA.** Its primary `#29abe2` is **2.62:1** against white both ways: white button text on it, and it as text, a focus ring or a checked box on white. Its other failing pairs, measured below: primary text on the canvas 2.36:1 and on the tint 2.40:1; link `#33b5e5` on white 2.36:1, on the canvas 2.13:1, on the tint 2.16:1; white on the secondary `#1f80aa` 4.44:1; the secondary as hover text 4.44:1; the secondary navbar's text on `#1f7ea7` 4.34:1; the amber focus ring against the secondary navbar 2.82:1; the progress fill against its track 2.10:1; and the stock status colours (danger `#d9534f` 3.96:1, success `#5cb85c` 2.48:1, warning `#ff8800` 2.39:1, info `#33b5e5` 2.36:1). So option A can only mean **"Open Social's hues with the failing fields fixed"**: the same hues and amber, with four fields darkened (primary, secondary, link, navbar-sec-bg) and the status colours from `ln-tokens.css`. Nothing else in stock fails.

### Summary per option

| Option | Pairings measured (option table) | FAIL | What fails |
|--------|----------------------------------|------|-----------|
| Stock | 30 | 22 | See the statement above |
| A | 42 | 1 | Primary text on Nuxt's default `--ui-bg-accented` zinc-200 (4.07) |
| B | 42 | 0 | — |
| C | 42 | 1 | Primary text on Nuxt's default `--ui-bg-accented` zinc-200 (4.31) |

The A and C failure is a Nuxt default, not a palette flaw: nothing on the sign-up site puts primary text on `--ui-bg-accented` today. 22.1-05/22.1-08 either override `--ui-bg-accented` or add the pairing to the "never" list. The shared tables carry the other Nuxt defaults that fail in every option (light and dark `--ui-text-dimmed`, dark muted and error text on zinc-700, dark `--ui-border-accented` zinc-700 at 1.91:1). Those are the token set's job in 22.1-05 and 22.1-08 whatever Tom picks.

#### Stock socialblue

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| P1 | brand-accent-text `#343434` | brand-accent `#ffc142` | text 4.5:1 | 7.68 | PASS |
| P1 | navbar-text `#ffffff` | navbar-bg `#333333` | text 4.5:1 | 12.63 | PASS |
| P1 | navbar-active-text `#f3f3f3` | navbar-active-bg `#1f1f1f` | text 4.5:1 | 14.85 | PASS |
| P1 | navbar-sec-text `#f9f9f9` | navbar-sec-bg `#1f7ea7` | text 4.5:1 | 4.34 | FAIL |
| P1 | second-line-navbar-text `#fffff1` | second-line-navbar-bg `#004494` | text 4.5:1 | 9.24 | PASS |
| P1 | second-line-navbar-active-text `#002f67` | second-line-navbar-active-bg `#f2f5f9` | text 4.5:1 | 11.98 | PASS |
| P2 | brand-primary (text) `#29abe2` | surface `#ffffff` | text 4.5:1 | 2.62 | FAIL |
| P2 | brand-primary (text) `#29abe2` | canvas `#f3f3f3` | text 4.5:1 | 2.36 | FAIL |
| P2 | brand-primary (text) `#29abe2` | tint `#f2f5f9` | text 4.5:1 | 2.40 | FAIL |
| P2 | brand-link `#33b5e5` | surface `#ffffff` | text 4.5:1 | 2.36 | FAIL |
| P2 | brand-link `#33b5e5` | canvas `#f3f3f3` | text 4.5:1 | 2.13 | FAIL |
| P2 | brand-link `#33b5e5` | tint `#f2f5f9` | text 4.5:1 | 2.16 | FAIL |
| P2 | brand-secondary (hover text) `#1f80aa` | surface `#ffffff` | text 4.5:1 | 4.44 | FAIL |
| P3 | white (button text) `#ffffff` | brand-primary `#29abe2` | text 4.5:1 | 2.62 | FAIL |
| P3 | white (hover/pressed) `#ffffff` | brand-secondary `#1f80aa` | text 4.5:1 | 4.44 | FAIL |
| P5 | focus ring = brand-primary `#29abe2` | surface `#ffffff` | non-text 3:1 | 2.62 | FAIL |
| P5 | focus ring = brand-primary `#29abe2` | canvas `#f3f3f3` | non-text 3:1 | 2.36 | FAIL |
| P5 | focus ring = brand-primary `#29abe2` | tint `#f2f5f9` | non-text 3:1 | 2.40 | FAIL |
| P5 | focus on dark = brand-accent `#ffc142` | navbar-bg `#333333` | non-text 3:1 | 7.80 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | navbar-active-bg `#1f1f1f` | non-text 3:1 | 10.17 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | navbar-sec-bg `#1f7ea7` | non-text 3:1 | 2.82 | FAIL |
| P5 | focus on dark = brand-accent `#ffc142` | second-line-navbar-bg `#004494` | non-text 3:1 | 5.75 | PASS |
| P6 | checked radio/checkbox, tab underline = brand-primary `#29abe2` | surface `#ffffff` | non-text 3:1 | 2.62 | FAIL |
| P6 | checked radio/checkbox, tab underline = brand-primary `#29abe2` | canvas `#f3f3f3` | non-text 3:1 | 2.36 | FAIL |
| P6 | progress fill = brand-primary `#29abe2` | progress track (divider) `#e6e6e6` | non-text 3:1 | 2.10 | FAIL |
| P7 | brand-link `#33b5e5` | danger-bg `#fef3f2` | text 4.5:1 | 2.17 | FAIL |
| P7 | brand-link `#33b5e5` | success-bg `#ecfdf3` | text 4.5:1 | 2.24 | FAIL |
| P7 | brand-link `#33b5e5` | warning-bg `#fffbeb` | text 4.5:1 | 2.28 | FAIL |
| P11 email | link `#33b5e5` | card `#ffffff` | text 4.5:1 | 2.36 | FAIL |
| P11 email | button text (white) `#ffffff` | button = brand-primary `#29abe2` | text 4.5:1 | 2.62 | FAIL |

#### Option A

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| P1 | brand-accent-text `#343434` | brand-accent `#ffc142` | text 4.5:1 | 7.68 | PASS |
| P1 | navbar-text `#ffffff` | navbar-bg `#333333` | text 4.5:1 | 12.63 | PASS |
| P1 | navbar-active-text `#f3f3f3` | navbar-active-bg `#1f1f1f` | text 4.5:1 | 14.85 | PASS |
| P1 | navbar-sec-text `#f9f9f9` | navbar-sec-bg `#1d749a` | text 4.5:1 | 4.97 | PASS |
| P1 | second-line-navbar-text `#fffff1` | second-line-navbar-bg `#004494` | text 4.5:1 | 9.24 | PASS |
| P1 | second-line-navbar-active-text `#002f67` | second-line-navbar-active-bg `#f2f5f9` | text 4.5:1 | 11.98 | PASS |
| P2 | brand-primary (text) `#15759e` | surface `#ffffff` | text 4.5:1 | 5.16 | PASS |
| P2 | brand-primary (text) `#15759e` | canvas `#f3f3f3` | text 4.5:1 | 4.65 | PASS |
| P2 | brand-primary (text) `#15759e` | tint `#f2f5f9` | text 4.5:1 | 4.72 | PASS |
| P2 | brand-link `#14769b` | surface `#ffffff` | text 4.5:1 | 5.13 | PASS |
| P2 | brand-link `#14769b` | canvas `#f3f3f3` | text 4.5:1 | 4.62 | PASS |
| P2 | brand-link `#14769b` | tint `#f2f5f9` | text 4.5:1 | 4.69 | PASS |
| P2 | brand-secondary (hover text) `#175d7c` | surface `#ffffff` | text 4.5:1 | 7.26 | PASS |
| P3 | white (button text) `#ffffff` | brand-primary `#15759e` | text 4.5:1 | 5.16 | PASS |
| P3 | white (hover/pressed) `#ffffff` | brand-secondary `#175d7c` | text 4.5:1 | 7.26 | PASS |
| P5 | focus ring = brand-primary `#15759e` | surface `#ffffff` | non-text 3:1 | 5.16 | PASS |
| P5 | focus ring = brand-primary `#15759e` | canvas `#f3f3f3` | non-text 3:1 | 4.65 | PASS |
| P5 | focus ring = brand-primary `#15759e` | tint `#f2f5f9` | non-text 3:1 | 4.72 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | navbar-bg `#333333` | non-text 3:1 | 7.80 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | navbar-active-bg `#1f1f1f` | non-text 3:1 | 10.17 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | navbar-sec-bg `#1d749a` | non-text 3:1 | 3.23 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | second-line-navbar-bg `#004494` | non-text 3:1 | 5.75 | PASS |
| P6 | checked radio/checkbox, tab underline = brand-primary `#15759e` | surface `#ffffff` | non-text 3:1 | 5.16 | PASS |
| P6 | checked radio/checkbox, tab underline = brand-primary `#15759e` | canvas `#f3f3f3` | non-text 3:1 | 4.65 | PASS |
| P6 | progress fill = brand-primary `#15759e` | progress track (divider) `#e6e6e6` | non-text 3:1 | 4.13 | PASS |
| P7 | brand-link `#14769b` | danger-bg `#fef3f2` | text 4.5:1 | 4.72 | PASS |
| P7 | brand-link `#14769b` | success-bg `#ecfdf3` | text 4.5:1 | 4.86 | PASS |
| P7 | brand-link `#14769b` | warning-bg `#fffbeb` | text 4.5:1 | 4.95 | PASS |
| P8 Nuxt light | --ui-primary (700) `#15759e` | --ui-bg `#ffffff` | text 4.5:1 | 5.16 | PASS |
| P8 Nuxt light | --ui-primary (700) `#15759e` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 4.65 | PASS |
| P8 Nuxt light | --ui-primary (700) `#15759e` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 4.69 | PASS |
| P8 Nuxt light | --ui-primary (700) `#15759e` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 4.07 | FAIL |
| P8 Nuxt light | text link `#15759e` | --ui-bg `#ffffff` | text 4.5:1 | 5.16 | PASS |
| P8 Nuxt light | --ui-text-inverted (white) `#ffffff` | solid primary `#15759e` | text 4.5:1 | 5.16 | PASS |
| P8 Nuxt light | #343434 (attention badge text) `#343434` | --ui-secondary (400) `#ffc142` | text 4.5:1 | 7.68 | PASS |
| P9 Nuxt dark | --ui-primary (400) `#38bdf8` | --ui-bg `#09090b` | text 4.5:1 | 9.29 | PASS |
| P9 Nuxt dark | --ui-primary (400) `#38bdf8` | --ui-bg-muted `#18181b` | text 4.5:1 | 8.27 | PASS |
| P9 Nuxt dark | --ui-primary (400) `#38bdf8` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 6.95 | PASS |
| P9 Nuxt dark | --ui-text-inverted (zinc-900) `#18181b` | solid primary (400) `#38bdf8` | text 4.5:1 | 8.27 | PASS |
| P9 Nuxt dark | focus ring = primary (400) `#38bdf8` | --ui-bg `#09090b` | non-text 3:1 | 9.29 | PASS |
| P11 email | link `#14769b` | card `#ffffff` | text 4.5:1 | 5.13 | PASS |
| P11 email | button text (white) `#ffffff` | button = brand-primary `#15759e` | text 4.5:1 | 5.16 | PASS |

#### Option B

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| P1 | brand-accent-text `#343434` | brand-accent `#ffc142` | text 4.5:1 | 7.68 | PASS |
| P1 | navbar-text `#ffffff` | navbar-bg `#333333` | text 4.5:1 | 12.63 | PASS |
| P1 | navbar-active-text `#f3f3f3` | navbar-active-bg `#1f1f1f` | text 4.5:1 | 14.85 | PASS |
| P1 | navbar-sec-text `#f9f9f9` | navbar-sec-bg `#1d749a` | text 4.5:1 | 4.97 | PASS |
| P1 | second-line-navbar-text `#fffff1` | second-line-navbar-bg `#004494` | text 4.5:1 | 9.24 | PASS |
| P1 | second-line-navbar-active-text `#002f67` | second-line-navbar-active-bg `#f2f5f9` | text 4.5:1 | 11.98 | PASS |
| P2 | brand-primary (text) `#176c93` | surface `#ffffff` | text 4.5:1 | 5.83 | PASS |
| P2 | brand-primary (text) `#176c93` | canvas `#f3f3f3` | text 4.5:1 | 5.25 | PASS |
| P2 | brand-primary (text) `#176c93` | tint `#f2f5f9` | text 4.5:1 | 5.33 | PASS |
| P2 | brand-link `#145f82` | surface `#ffffff` | text 4.5:1 | 7.03 | PASS |
| P2 | brand-link `#145f82` | canvas `#f3f3f3` | text 4.5:1 | 6.33 | PASS |
| P2 | brand-link `#145f82` | tint `#f2f5f9` | text 4.5:1 | 6.43 | PASS |
| P2 | brand-secondary (hover text) `#0f4f6d` | surface `#ffffff` | text 4.5:1 | 8.90 | PASS |
| P3 | white (button text) `#ffffff` | brand-primary `#176c93` | text 4.5:1 | 5.83 | PASS |
| P3 | white (hover/pressed) `#ffffff` | brand-secondary `#0f4f6d` | text 4.5:1 | 8.90 | PASS |
| P5 | focus ring = brand-primary `#176c93` | surface `#ffffff` | non-text 3:1 | 5.83 | PASS |
| P5 | focus ring = brand-primary `#176c93` | canvas `#f3f3f3` | non-text 3:1 | 5.25 | PASS |
| P5 | focus ring = brand-primary `#176c93` | tint `#f2f5f9` | non-text 3:1 | 5.33 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | navbar-bg `#333333` | non-text 3:1 | 7.80 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | navbar-active-bg `#1f1f1f` | non-text 3:1 | 10.17 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | navbar-sec-bg `#1d749a` | non-text 3:1 | 3.23 | PASS |
| P5 | focus on dark = brand-accent `#ffc142` | second-line-navbar-bg `#004494` | non-text 3:1 | 5.75 | PASS |
| P6 | checked radio/checkbox, tab underline = brand-primary `#176c93` | surface `#ffffff` | non-text 3:1 | 5.83 | PASS |
| P6 | checked radio/checkbox, tab underline = brand-primary `#176c93` | canvas `#f3f3f3` | non-text 3:1 | 5.25 | PASS |
| P6 | progress fill = brand-primary `#176c93` | progress track (divider) `#e6e6e6` | non-text 3:1 | 4.67 | PASS |
| P7 | brand-link `#145f82` | danger-bg `#fef3f2` | text 4.5:1 | 6.46 | PASS |
| P7 | brand-link `#145f82` | success-bg `#ecfdf3` | text 4.5:1 | 6.66 | PASS |
| P7 | brand-link `#145f82` | warning-bg `#fffbeb` | text 4.5:1 | 6.78 | PASS |
| P8 Nuxt light | --ui-primary (700) `#176c93` | --ui-bg `#ffffff` | text 4.5:1 | 5.83 | PASS |
| P8 Nuxt light | --ui-primary (700) `#176c93` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 5.25 | PASS |
| P8 Nuxt light | --ui-primary (700) `#176c93` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 5.30 | PASS |
| P8 Nuxt light | --ui-primary (700) `#176c93` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 4.59 | PASS |
| P8 Nuxt light | text link `#145f82` | --ui-bg `#ffffff` | text 4.5:1 | 7.03 | PASS |
| P8 Nuxt light | --ui-text-inverted (white) `#ffffff` | solid primary `#176c93` | text 4.5:1 | 5.83 | PASS |
| P8 Nuxt light | #343434 (attention badge text) `#343434` | --ui-secondary (400) `#ffc142` | text 4.5:1 | 7.68 | PASS |
| P9 Nuxt dark | --ui-primary (400) `#38bdf8` | --ui-bg `#09090b` | text 4.5:1 | 9.29 | PASS |
| P9 Nuxt dark | --ui-primary (400) `#38bdf8` | --ui-bg-muted `#18181b` | text 4.5:1 | 8.27 | PASS |
| P9 Nuxt dark | --ui-primary (400) `#38bdf8` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 6.95 | PASS |
| P9 Nuxt dark | --ui-text-inverted (zinc-900) `#18181b` | solid primary (400) `#38bdf8` | text 4.5:1 | 8.27 | PASS |
| P9 Nuxt dark | focus ring = primary (400) `#38bdf8` | --ui-bg `#09090b` | non-text 3:1 | 9.29 | PASS |
| P11 email | link `#145f82` | card `#ffffff` | text 4.5:1 | 7.03 | PASS |
| P11 email | button text (white) `#ffffff` | button = brand-primary `#176c93` | text 4.5:1 | 5.83 | PASS |

#### Option B dark band (added 2026-11-06, after Tom chose B and the light landing page with a dark hero band, cards P and 7)

The band is B's own brand 950 `#082f49` (from the option B Nuxt scale, so no new hue). Every colour below is already in option B's scales or the shared tokens. Measured with the same WCAG 2.2 script as above (throwaway, session scratchpad). Candidates rejected: brand 900 `#0f4f6d` as the band (links `#38bdf8` 4.15:1 and zinc-400 muted text 3.47:1 fail) and an in-between `#0c3d5a` (not in the scale; zinc-400 4.48:1 fails).

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| B band | band text: white `#ffffff` | band (brand 950) `#082f49` | text 4.5:1 | 13.88 | PASS |
| B band | band muted text: brand 200 `#bae6fd` | band (brand 950) `#082f49` | text 4.5:1 | 10.46 | PASS |
| B band | band link and "Nodes" in the reversed wordmark: brand 400 `#38bdf8` | band (brand 950) `#082f49` | text 4.5:1 | 6.48 | PASS |
| B band | band primary button fill against the band: brand 400 `#38bdf8` | band (brand 950) `#082f49` | non-text 3:1 | 6.48 | PASS |
| B band | band primary button text: brand 950 `#082f49` | band button `#38bdf8` | text 4.5:1 | 6.48 | PASS |
| B band | band focus ring: highlight `#ffc142` | band (brand 950) `#082f49` | non-text 3:1 | 8.56 | PASS |
| B band | band node mark (reversed): white `#ffffff` | band (brand 950) `#082f49` | non-text 3:1 | 13.88 | PASS |
| B band | search box field against the band: white `#ffffff` | band (brand 950) `#082f49` | non-text 3:1 | 13.88 | PASS |
| B band | search box typed text: text `#343434` | search field `#ffffff` | text 4.5:1 | 12.45 | PASS |
| B band | search box placeholder: text-muted `#555555` | search field `#ffffff` | text 4.5:1 | 7.46 | PASS |
| B band | answer card text on the band: brand 50 `#f0f9ff` | answer card (brand 900) `#0f4f6d` | text 4.5:1 | 8.35 | PASS |
| B band | source chip text: brand 950 `#082f49` | source chip (brand 100) `#e0f2fe` | text 4.5:1 | 12.10 | PASS |
| B band | source chip against the answer card: brand 100 `#e0f2fe` | answer card (brand 900) `#0f4f6d` | non-text 3:1 | 7.76 | PASS |
| B band | "Coming" chip text: accent-text `#343434` | "Coming" chip `#ffc142` | text 4.5:1 | 7.68 | PASS |
| B band | "Coming" chip against the answer card: highlight `#ffc142` | answer card (brand 900) `#0f4f6d` | non-text 3:1 | 5.49 | PASS |
| B band | light-body wordmark "Nodes": brand-primary `#176c93` | surface `#ffffff` | text 4.5:1 | 5.83 | PASS |
| B band | light-body wordmark "Nodes" on canvas: brand-primary `#176c93` | canvas `#f3f3f3` | text 4.5:1 | 5.25 | PASS |
| B band | site and email footer text: text-muted `#555555` | canvas `#f3f3f3` | text 4.5:1 | 6.72 | PASS |
| B band | assistant AI label (pill): text-muted `#555555` | tint `#f2f5f9` | text 4.5:1 | 6.82 | PASS |

20 of 20 counted pairings pass. Not counted, and why: the answer card `#0f4f6d` against the band is 1.56:1. The card is a decorative container, not a control, so WCAG 1.4.11 doesn't require its edge to contrast; its text (8.35:1) and the chips on it (7.76:1, 5.49:1) carry the meaning. The light-landing body uses option B's light rows above unchanged.

#### Option C

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| P1 | brand-accent-text `#343434` | brand-accent `#fbbf24` | text 4.5:1 | 7.46 | PASS |
| P1 | navbar-text `#ffffff` | navbar-bg `#27272a` | text 4.5:1 | 14.89 | PASS |
| P1 | navbar-active-text `#f4f4f5` | navbar-active-bg `#18181b` | text 4.5:1 | 16.12 | PASS |
| P1 | navbar-sec-text `#f9f9f9` | navbar-sec-bg `#0b4d48` | text 4.5:1 | 9.19 | PASS |
| P1 | second-line-navbar-text `#fffff1` | second-line-navbar-bg `#042f2e` | text 4.5:1 | 14.35 | PASS |
| P1 | second-line-navbar-active-text `#0a3f3b` | second-line-navbar-active-bg `#f0fdfa` | text 4.5:1 | 11.27 | PASS |
| P2 | brand-primary (text) `#0f766e` | surface `#ffffff` | text 4.5:1 | 5.47 | PASS |
| P2 | brand-primary (text) `#0f766e` | canvas `#f3f3f3` | text 4.5:1 | 4.93 | PASS |
| P2 | brand-primary (text) `#0f766e` | tint `#f0fdfa` | text 4.5:1 | 5.25 | PASS |
| P2 | brand-link `#115e59` | surface `#ffffff` | text 4.5:1 | 7.58 | PASS |
| P2 | brand-link `#115e59` | canvas `#f3f3f3` | text 4.5:1 | 6.83 | PASS |
| P2 | brand-link `#115e59` | tint `#f0fdfa` | text 4.5:1 | 7.27 | PASS |
| P2 | brand-secondary (hover text) `#134e4a` | surface `#ffffff` | text 4.5:1 | 9.48 | PASS |
| P3 | white (button text) `#ffffff` | brand-primary `#0f766e` | text 4.5:1 | 5.47 | PASS |
| P3 | white (hover/pressed) `#ffffff` | brand-secondary `#134e4a` | text 4.5:1 | 9.48 | PASS |
| P5 | focus ring = brand-primary `#0f766e` | surface `#ffffff` | non-text 3:1 | 5.47 | PASS |
| P5 | focus ring = brand-primary `#0f766e` | canvas `#f3f3f3` | non-text 3:1 | 4.93 | PASS |
| P5 | focus ring = brand-primary `#0f766e` | tint `#f0fdfa` | non-text 3:1 | 5.25 | PASS |
| P5 | focus on dark = brand-accent `#fbbf24` | navbar-bg `#27272a` | non-text 3:1 | 8.92 | PASS |
| P5 | focus on dark = brand-accent `#fbbf24` | navbar-active-bg `#18181b` | non-text 3:1 | 10.61 | PASS |
| P5 | focus on dark = brand-accent `#fbbf24` | navbar-sec-bg `#0b4d48` | non-text 3:1 | 5.80 | PASS |
| P5 | focus on dark = brand-accent `#fbbf24` | second-line-navbar-bg `#042f2e` | non-text 3:1 | 8.67 | PASS |
| P6 | checked radio/checkbox, tab underline = brand-primary `#0f766e` | surface `#ffffff` | non-text 3:1 | 5.47 | PASS |
| P6 | checked radio/checkbox, tab underline = brand-primary `#0f766e` | canvas `#f3f3f3` | non-text 3:1 | 4.93 | PASS |
| P6 | progress fill = brand-primary `#0f766e` | progress track (divider) `#e6e6e6` | non-text 3:1 | 4.39 | PASS |
| P7 | brand-link `#115e59` | danger-bg `#fef3f2` | text 4.5:1 | 6.98 | PASS |
| P7 | brand-link `#115e59` | success-bg `#ecfdf3` | text 4.5:1 | 7.19 | PASS |
| P7 | brand-link `#115e59` | warning-bg `#fffbeb` | text 4.5:1 | 7.31 | PASS |
| P8 Nuxt light | --ui-primary (700) `#0f766e` | --ui-bg `#ffffff` | text 4.5:1 | 5.47 | PASS |
| P8 Nuxt light | --ui-primary (700) `#0f766e` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 4.93 | PASS |
| P8 Nuxt light | --ui-primary (700) `#0f766e` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 4.98 | PASS |
| P8 Nuxt light | --ui-primary (700) `#0f766e` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 4.31 | FAIL |
| P8 Nuxt light | text link `#115e59` | --ui-bg `#ffffff` | text 4.5:1 | 7.58 | PASS |
| P8 Nuxt light | --ui-text-inverted (white) `#ffffff` | solid primary `#0f766e` | text 4.5:1 | 5.47 | PASS |
| P8 Nuxt light | #343434 (attention badge text) `#343434` | --ui-secondary (400) `#fbbf24` | text 4.5:1 | 7.46 | PASS |
| P9 Nuxt dark | --ui-primary (400) `#2dd4bf` | --ui-bg `#09090b` | text 4.5:1 | 10.69 | PASS |
| P9 Nuxt dark | --ui-primary (400) `#2dd4bf` | --ui-bg-muted `#18181b` | text 4.5:1 | 9.52 | PASS |
| P9 Nuxt dark | --ui-primary (400) `#2dd4bf` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 8.00 | PASS |
| P9 Nuxt dark | --ui-text-inverted (zinc-900) `#18181b` | solid primary (400) `#2dd4bf` | text 4.5:1 | 9.52 | PASS |
| P9 Nuxt dark | focus ring = primary (400) `#2dd4bf` | --ui-bg `#09090b` | non-text 3:1 | 10.69 | PASS |
| P11 email | link `#115e59` | card `#ffffff` | text 4.5:1 | 7.58 | PASS |
| P11 email | button text (white) `#ffffff` | button = brand-primary `#0f766e` | text 4.5:1 | 5.47 | PASS |

#### Forbidden uses, measured so the rule is visible (not counted against any option)

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| rule | brand-accent as text (option A) `#ffc142` | surface `#ffffff` | text 4.5:1 | 1.62 | FAIL |
| rule | brand-accent as text (option B) `#ffc142` | surface `#ffffff` | text 4.5:1 | 1.62 | FAIL |
| rule | brand-accent as text (option C) `#fbbf24` | surface `#ffffff` | text 4.5:1 | 1.67 | FAIL |
| rule | white on --ui-secondary (Nuxt UI solid default; not used) `#ffffff` | option C accent `#fbbf24` | text 4.5:1 | 1.67 | FAIL |

#### Stock socialblue status colours (what ln-tokens.css overrides)

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| P4/P7 stock | $brand-danger `#d9534f` | surface `#ffffff` | text 4.5:1 | 3.96 | FAIL |
| P4/P7 stock | white `#ffffff` | $brand-danger `#d9534f` | text 4.5:1 | 3.96 | FAIL |
| P4/P7 stock | $brand-success `#5cb85c` | surface `#ffffff` | text 4.5:1 | 2.48 | FAIL |
| P4/P7 stock | white `#ffffff` | $brand-success `#5cb85c` | text 4.5:1 | 2.48 | FAIL |
| P4/P7 stock | $brand-warning `#ff8800` | surface `#ffffff` | text 4.5:1 | 2.39 | FAIL |
| P4/P7 stock | white `#ffffff` | $brand-warning `#ff8800` | text 4.5:1 | 2.39 | FAIL |
| P4/P7 stock | $brand-info `#33b5e5` | surface `#ffffff` | text 4.5:1 | 2.36 | FAIL |
| P4/P7 stock | white `#ffffff` | $brand-info `#33b5e5` | text 4.5:1 | 2.36 | FAIL |

#### Shared tokens (same in every option)

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| shared | text `#343434` | surface `#ffffff` | text 4.5:1 | 12.45 | PASS |
| shared | text-muted `#555555` | surface `#ffffff` | text 4.5:1 | 7.46 | PASS |
| shared | text `#343434` | canvas `#f3f3f3` | text 4.5:1 | 11.22 | PASS |
| shared | text-muted `#555555` | canvas `#f3f3f3` | text 4.5:1 | 6.72 | PASS |
| shared | text `#343434` | tint A/B `#f2f5f9` | text 4.5:1 | 11.39 | PASS |
| shared | text-muted `#555555` | tint A/B `#f2f5f9` | text 4.5:1 | 6.82 | PASS |
| shared | text `#343434` | tint C `#f0fdfa` | text 4.5:1 | 11.94 | PASS |
| shared | text-muted `#555555` | tint C `#f0fdfa` | text 4.5:1 | 7.15 | PASS |
| P6 shared | border-control `#8a8a8a` | surface `#ffffff` | non-text 3:1 | 3.45 | PASS |
| P6 shared | border-control `#8a8a8a` | canvas `#f3f3f3` | non-text 3:1 | 3.11 | PASS |
| P6 shared | error border (.has-error) = danger `#b42318` | surface `#ffffff` | non-text 3:1 | 6.57 | PASS |
| P4/P7 | danger `#b42318` | surface `#ffffff` | text 4.5:1 | 6.57 | PASS |
| P4/P7 | danger `#b42318` | danger-bg `#fef3f2` | text 4.5:1 | 6.05 | PASS |
| P4/P7 | text `#343434` | danger-bg `#fef3f2` | text 4.5:1 | 11.45 | PASS |
| P4/P7 | white `#ffffff` | danger `#b42318` | text 4.5:1 | 6.57 | PASS |
| P4/P7 | success `#1e6b2e` | surface `#ffffff` | text 4.5:1 | 6.57 | PASS |
| P4/P7 | success `#1e6b2e` | success-bg `#ecfdf3` | text 4.5:1 | 6.23 | PASS |
| P4/P7 | text `#343434` | success-bg `#ecfdf3` | text 4.5:1 | 11.80 | PASS |
| P4/P7 | white `#ffffff` | success `#1e6b2e` | text 4.5:1 | 6.57 | PASS |
| P4/P7 | warning-text `#8a5a00` | surface `#ffffff` | text 4.5:1 | 5.93 | PASS |
| P4/P7 | warning-text `#8a5a00` | warning-bg `#fffbeb` | text 4.5:1 | 5.72 | PASS |
| P4/P7 | text `#343434` | warning-bg `#fffbeb` | text 4.5:1 | 12.01 | PASS |

#### Nuxt light roles shared by A, B and C

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| P8 Nuxt light | --ui-text `#343434` | --ui-bg `#ffffff` | text 4.5:1 | 12.45 | PASS |
| P8 Nuxt light | --ui-text `#343434` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 11.22 | PASS |
| P8 Nuxt light | --ui-text `#343434` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 11.33 | PASS |
| P8 Nuxt light | --ui-text `#343434` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 9.81 | PASS |
| P8 Nuxt light | --ui-text-muted `#555555` | --ui-bg `#ffffff` | text 4.5:1 | 7.46 | PASS |
| P8 Nuxt light | --ui-text-muted `#555555` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 6.72 | PASS |
| P8 Nuxt light | --ui-text-muted `#555555` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 6.78 | PASS |
| P8 Nuxt light | --ui-text-muted `#555555` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 5.88 | PASS |
| P8 Nuxt light | --ui-text-toned (zinc-600, default) `#52525b` | --ui-bg `#ffffff` | text 4.5:1 | 7.73 | PASS |
| P8 Nuxt light | --ui-text-toned (zinc-600, default) `#52525b` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 6.97 | PASS |
| P8 Nuxt light | --ui-text-toned (zinc-600, default) `#52525b` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 7.03 | PASS |
| P8 Nuxt light | --ui-text-toned (zinc-600, default) `#52525b` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 6.09 | PASS |
| P8 Nuxt light | --ui-text-dimmed (zinc-400, default) `#a1a1aa` | --ui-bg `#ffffff` | text 4.5:1 | 2.56 | FAIL |
| P8 Nuxt light | --ui-text-dimmed (zinc-400, default) `#a1a1aa` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 2.31 | FAIL |
| P8 Nuxt light | --ui-text-dimmed (zinc-400, default) `#a1a1aa` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 2.33 | FAIL |
| P8 Nuxt light | --ui-text-dimmed (zinc-400, default) `#a1a1aa` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 2.02 | FAIL |
| P8 Nuxt light | --ui-text-highlighted (zinc-900, default) `#18181b` | --ui-bg `#ffffff` | text 4.5:1 | 17.72 | PASS |
| P8 Nuxt light | --ui-text-highlighted (zinc-900, default) `#18181b` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 15.97 | PASS |
| P8 Nuxt light | --ui-text-highlighted (zinc-900, default) `#18181b` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 16.12 | PASS |
| P8 Nuxt light | --ui-text-highlighted (zinc-900, default) `#18181b` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 13.96 | PASS |
| P8 Nuxt light | --ui-error `#b42318` | --ui-bg `#ffffff` | text 4.5:1 | 6.57 | PASS |
| P8 Nuxt light | --ui-error `#b42318` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 5.92 | PASS |
| P8 Nuxt light | --ui-error `#b42318` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 5.98 | PASS |
| P8 Nuxt light | --ui-error `#b42318` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 5.18 | PASS |
| P8 Nuxt light | --ui-success `#1e6b2e` | --ui-bg `#ffffff` | text 4.5:1 | 6.57 | PASS |
| P8 Nuxt light | --ui-success `#1e6b2e` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 5.92 | PASS |
| P8 Nuxt light | --ui-success `#1e6b2e` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 5.97 | PASS |
| P8 Nuxt light | --ui-success `#1e6b2e` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 5.18 | PASS |
| P8 Nuxt light | --ui-warning `#8a5a00` | --ui-bg `#ffffff` | text 4.5:1 | 5.93 | PASS |
| P8 Nuxt light | --ui-warning `#8a5a00` | --ui-bg-muted `#f3f3f3` | text 4.5:1 | 5.34 | PASS |
| P8 Nuxt light | --ui-warning `#8a5a00` | --ui-bg-elevated (zinc-100, default) `#f4f4f5` | text 4.5:1 | 5.39 | PASS |
| P8 Nuxt light | --ui-warning `#8a5a00` | --ui-bg-accented (zinc-200, default) `#e4e4e7` | text 4.5:1 | 4.67 | PASS |
| P8 Nuxt light | --ui-text-inverted (white) `#ffffff` | solid error `#b42318` | text 4.5:1 | 6.57 | PASS |
| P8 Nuxt light | --ui-text-inverted (white) `#ffffff` | solid success `#1e6b2e` | text 4.5:1 | 6.57 | PASS |
| P8 Nuxt light | --ui-text-inverted (white) `#ffffff` | solid warning `#8a5a00` | text 4.5:1 | 5.93 | PASS |
| P8 Nuxt light | --ui-text-inverted (white) `#ffffff` | solid neutral (zinc-900) `#18181b` | text 4.5:1 | 17.72 | PASS |
| P8 Nuxt light | --ui-border-accented `#8a8a8a` | --ui-bg `#ffffff` | non-text 3:1 | 3.45 | PASS |
| P8 Nuxt light | --ui-border-accented `#8a8a8a` | --ui-bg-muted `#f3f3f3` | non-text 3:1 | 3.11 | PASS |

#### Nuxt dark roles shared by A, B and C (landing page only)

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| P9 Nuxt dark | --ui-text `#fafafa` | --ui-bg `#09090b` | text 4.5:1 | 19.06 | PASS |
| P9 Nuxt dark | --ui-text `#fafafa` | --ui-bg-muted `#18181b` | text 4.5:1 | 16.97 | PASS |
| P9 Nuxt dark | --ui-text `#fafafa` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 14.27 | PASS |
| P9 Nuxt dark | --ui-text `#fafafa` | --ui-bg-accented (zinc-700, default) `#3f3f46` | text 4.5:1 | 10.01 | PASS |
| P9 Nuxt dark | --ui-text-muted `#a1a1aa` | --ui-bg `#09090b` | text 4.5:1 | 7.76 | PASS |
| P9 Nuxt dark | --ui-text-muted `#a1a1aa` | --ui-bg-muted `#18181b` | text 4.5:1 | 6.91 | PASS |
| P9 Nuxt dark | --ui-text-muted `#a1a1aa` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 5.81 | PASS |
| P9 Nuxt dark | --ui-text-muted `#a1a1aa` | --ui-bg-accented (zinc-700, default) `#3f3f46` | text 4.5:1 | 4.07 | FAIL |
| P9 Nuxt dark | --ui-text-toned (zinc-300, default) `#d4d4d8` | --ui-bg `#09090b` | text 4.5:1 | 13.46 | PASS |
| P9 Nuxt dark | --ui-text-toned (zinc-300, default) `#d4d4d8` | --ui-bg-muted `#18181b` | text 4.5:1 | 11.99 | PASS |
| P9 Nuxt dark | --ui-text-toned (zinc-300, default) `#d4d4d8` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 10.08 | PASS |
| P9 Nuxt dark | --ui-text-toned (zinc-300, default) `#d4d4d8` | --ui-bg-accented (zinc-700, default) `#3f3f46` | text 4.5:1 | 7.07 | PASS |
| P9 Nuxt dark | --ui-text-dimmed (zinc-500, default) `#71717a` | --ui-bg `#09090b` | text 4.5:1 | 4.12 | FAIL |
| P9 Nuxt dark | --ui-text-dimmed (zinc-500, default) `#71717a` | --ui-bg-muted `#18181b` | text 4.5:1 | 3.67 | FAIL |
| P9 Nuxt dark | --ui-text-dimmed (zinc-500, default) `#71717a` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 3.08 | FAIL |
| P9 Nuxt dark | --ui-text-dimmed (zinc-500, default) `#71717a` | --ui-bg-accented (zinc-700, default) `#3f3f46` | text 4.5:1 | 2.16 | FAIL |
| P9 Nuxt dark | --ui-text-highlighted (white, default) `#ffffff` | --ui-bg `#09090b` | text 4.5:1 | 19.90 | PASS |
| P9 Nuxt dark | --ui-text-highlighted (white, default) `#ffffff` | --ui-bg-muted `#18181b` | text 4.5:1 | 17.72 | PASS |
| P9 Nuxt dark | --ui-text-highlighted (white, default) `#ffffff` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 14.89 | PASS |
| P9 Nuxt dark | --ui-text-highlighted (white, default) `#ffffff` | --ui-bg-accented (zinc-700, default) `#3f3f46` | text 4.5:1 | 10.44 | PASS |
| P9 Nuxt dark | --ui-error `#f87171` | --ui-bg `#09090b` | text 4.5:1 | 7.19 | PASS |
| P9 Nuxt dark | --ui-error `#f87171` | --ui-bg-muted `#18181b` | text 4.5:1 | 6.40 | PASS |
| P9 Nuxt dark | --ui-error `#f87171` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 5.38 | PASS |
| P9 Nuxt dark | --ui-error `#f87171` | --ui-bg-accented (zinc-700, default) `#3f3f46` | text 4.5:1 | 3.78 | FAIL |
| P9 Nuxt dark | --ui-success `#4ade80` | --ui-bg `#09090b` | text 4.5:1 | 11.42 | PASS |
| P9 Nuxt dark | --ui-success `#4ade80` | --ui-bg-muted `#18181b` | text 4.5:1 | 10.17 | PASS |
| P9 Nuxt dark | --ui-success `#4ade80` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 8.55 | PASS |
| P9 Nuxt dark | --ui-success `#4ade80` | --ui-bg-accented (zinc-700, default) `#3f3f46` | text 4.5:1 | 5.99 | PASS |
| P9 Nuxt dark | --ui-warning `#fbbf24` | --ui-bg `#09090b` | text 4.5:1 | 11.92 | PASS |
| P9 Nuxt dark | --ui-warning `#fbbf24` | --ui-bg-muted `#18181b` | text 4.5:1 | 10.61 | PASS |
| P9 Nuxt dark | --ui-warning `#fbbf24` | --ui-bg-elevated (zinc-800, default) `#27272a` | text 4.5:1 | 8.92 | PASS |
| P9 Nuxt dark | --ui-warning `#fbbf24` | --ui-bg-accented (zinc-700, default) `#3f3f46` | text 4.5:1 | 6.26 | PASS |
| P9 Nuxt dark | --ui-text-inverted (zinc-900) `#18181b` | solid error `#f87171` | text 4.5:1 | 6.40 | PASS |
| P9 Nuxt dark | --ui-text-inverted (zinc-900) `#18181b` | solid success `#4ade80` | text 4.5:1 | 10.17 | PASS |
| P9 Nuxt dark | --ui-text-inverted (zinc-900) `#18181b` | solid warning `#fbbf24` | text 4.5:1 | 10.61 | PASS |
| P9 Nuxt dark | --ui-border-accented (zinc-700, set in main.css today) `#3f3f46` | --ui-bg `#09090b` | non-text 3:1 | 1.91 | FAIL |
| P9 Nuxt dark | --ui-border-accented (zinc-700, set in main.css today) `#3f3f46` | --ui-bg-muted `#18181b` | non-text 3:1 | 1.70 | FAIL |
| P9 Nuxt dark | proposed fix: border-accented zinc-500 `#71717a` | --ui-bg `#09090b` | non-text 3:1 | 4.12 | PASS |
| P9 Nuxt dark | proposed fix: border-accented zinc-500 `#71717a` | --ui-bg-muted `#18181b` | non-text 3:1 | 3.67 | PASS |

#### Email, before (as captured) and after (proposed, every option)

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| P11 before | footer text `#adadad` | footer bg `#f6f6f6` | text 4.5:1 | 2.08 | FAIL |
| P11 before | footer text `#adadad` | card `#ffffff` | text 4.5:1 | 2.24 | FAIL |
| P11 before | body text `#4a4a4a` | card `#ffffff` | text 4.5:1 | 8.86 | PASS |
| P11 before | button text (white) `#ffffff` | button (hard-coded) `#784288` | text 4.5:1 | 7.16 | PASS |
| P11 before | link (live palette, option C) `#0f766e` | card `#ffffff` | text 4.5:1 | 5.47 | PASS |
| P11 after | body text `#343434` | card `#ffffff` | text 4.5:1 | 12.45 | PASS |
| P11 after | heading (community name) `#343434` | card `#ffffff` | text 4.5:1 | 12.45 | PASS |
| P11 after | footer text (text-muted) `#555555` | footer (canvas) `#f3f3f3` | text 4.5:1 | 6.72 | PASS |
| P11 after | footer link (text) `#343434` | footer (canvas) `#f3f3f3` | text 4.5:1 | 11.22 | PASS |

#### Logo marks (section 4 of BRAND.md)

| Family | Foreground | Background | Bar | Ratio | Result |
|--------|-----------|------------|-----|-------|--------|
| logo | white mark on primary (option A) `#ffffff` | brand-primary `#15759e` | non-text 3:1 | 5.16 | PASS |
| logo | node mark = primary on white (option A) `#15759e` | surface `#ffffff` | non-text 3:1 | 5.16 | PASS |
| logo | white mark on primary (option B) `#ffffff` | brand-primary `#176c93` | non-text 3:1 | 5.83 | PASS |
| logo | node mark = primary on white (option B) `#176c93` | surface `#ffffff` | non-text 3:1 | 5.83 | PASS |
| logo | white mark on primary (option C) `#ffffff` | brand-primary `#0f766e` | non-text 3:1 | 5.47 | PASS |
| logo | node mark = primary on white (option C) `#0f766e` | surface `#ffffff` | non-text 3:1 | 5.47 | PASS |
| logo | wordmark text `#343434` | surface `#ffffff` | text 4.5:1 | 12.45 | PASS |

## 5. Emails

### Before: captured from the running site

How: on the fresh3 DDEV site, which sends all mail to Mailpit (`settings.ddev.php` points the `sendmail` transport at SMTP `localhost:1025`; `RESEND_API_KEY` is unset; nothing leaves the machine), `ddev drush php:eval` called `_user_mail_notify()` for the fictional seed account `a11y-member` (uid 11, `a11y-member@example.com`) with `password_reset`, `register_admin_created` and `register_no_approval_required` (all three are enabled in `user.settings` `notify`). Each message's HTML was read inside the web container with `GET http://localhost:8025/api/v1/message/<ID>` (key `HTML`). **That confirms RESEARCH assumption A4:** the single-message endpoint is `/api/v1/message/<ID>`. Before saving, every one-time login and verification address (in links and in visible text) was replaced with the literal text `ONE-TIME-LOGIN-URL-REDACTED`.

| File | Mail | Current subject (live `user.mail` / siwe_login) | Mailpit ID |
|------|------|-----------------------------------------------|------------|
| `canvas-inputs/email-before/password-reset.html` | Password reset | "Replacement login information for Rowan Member at Drush Site-Install" (config: "Replacement login information for [user:display-name] at [site:name]") | `kyciP76JDLTq8beP5SJs6S` |
| `canvas-inputs/email-before/register-admin-created.html` | Welcome, admin-created (a provisioned organizer) | "An administrator created an account for you at Drush Site-Install" (config: "An administrator created an account for you at [site:name]") | `hiPLkSpDQwaMvL63uAXUGA` |
| `canvas-inputs/email-before/register-no-approval-required.html` | Welcome, self-registration | "Account details for Rowan Member at Drush Site-Install" (config: "Account details for [user:display-name] at [site:name]") | `8bxYMucvLx6THzxHMDgih7` |
| `canvas-inputs/email-before/siwe-verify-email.html` | Notification-style sample: the Phase 19 SIWE verification mail | "Verify your email address for Drush Site-Install" | `iUVGEkkJMQpc4jLwm8A7Hf` |

The fourth file is the HTML of the same mail the Phase 19 text capture shows (`.planning/workstreams/v4/phases/19-…/browser-verify/s6-mail-after-fix.txt`, untracked), pulled from Mailpit so the canvas has real HTML for the notification sample. "Drush Site-Install" is the DDEV install's default site name, not a brand choice; on a provisioned site it is the community's name (`DRUPAL_SITE_NAME`).

What every "before" mail has today (same wrapper for all four; colours read from the captured HTML):
- The Open Social logo as an SVG (`socialblue/logo.svg`) at the top.
- A greeting with the display name ("Rowan Member,"), core's default body, and the sign-off "-- Drush Site-Install team".
- Footer: "OPEN SOCIAL" linking to getopensocial.com, "Create digital spaces that empower your members to share", "#MadeToShare" linking to a Twitter search, "Copyright © 2026."
- Colours: body text `#4a4a4a` on a white card on `#f6f6f6`; links in the live palette's primary (`#0f766e`); a hard-coded purple `#784288` for buttons (hover `#34495e`); footer text `#adadad` on `#f6f6f6`, **2.08:1 (fails)**.
- The welcome mails print the username and "password: Your password", and the reset and welcome bodies show the login address twice (as a link and as text).

### After: the artboards to draw

The same three mails plus the notification sample, once per palette (A, B, C), following BRAND.md section 9:
- One LocalNodes template for every mail: white card (8px radius, max 600px) on the `#f3f3f3` canvas.
- Header: the community's own site name (draw it as "The Repair Collective" or another fictional name, labelled "example community"), Montserrat 600 20px `#343434`. An optional small monogram only if Tom picks the "both" header (BRAND.md section 4).
- Body 16px `#343434`; links in the option's link colour; one button in the option's primary with white text, 6px radius.
- No Open Social link, no slogan, no "#MadeToShare", no SVG logo.
- Footer 14px `#555555` on `#f3f3f3` (6.72:1, passes): proposed wording "Sent by ‹community name› · Powered by LocalNodes" (alternative in BRAND.md section 9).
- Subjects shown above each mail: reset "Reset your password for ‹community name›", welcome "Welcome to ‹community name›" (proposals; alternatives in BRAND.md section 9).
- One open question printed on the artboard: which of the three candidates Tom meant by "welcome" (BRAND.md section 9).

## 6. Screenshots

Taken with `npx playwright screenshot --channel chrome --ignore-https-errors --full-page --load-storage tests/a11y/.auth/steward.json <url> <file>` for the steward screens and without `--load-storage` for the login page. The saved steward session from the Phase 22 a11y harness was still valid (the first shot showed the steward's import page, not the login page), so the a11y spec wasn't re-run. The group id (2, "A11y Garden") was read with a read-only `entityQuery` on the group label, the same group `global-setup.ts` seeds. One Chrome at a time; the machine's load average was about 8 to 12. The file list is `canvas-inputs/screens/README.md`.

## 7. Decision panel

One card per item in BRAND.md section 0, in this order. Each card shows the proposal, the alternatives and an empty answer line ("Tom, ‹date›: …"). The three decided items are shown as already decided, not as questions.

| Item | Proposal on the card | Alternatives on the card |
|------|----------------------|--------------------------|
| One-liner | Decided (Tom, 2026-11-05) | — |
| Badge line | Decided (Tom, 2026-11-05) | — |
| Three-layer word rules | Decided (Tom, 2026-11-05) | — |
| Palette | none preferred by the planner; C is live today | A, B, C (or "another option C") |
| Provisional teal (C's values) | keep as option C's values | ask for a different option C |
| Logo | direction B (node mark plus wordmark) | A (wordmark), C (monogram) |
| Name treatment | LocalNodes | Local Nodes; lower-case wordmark |
| Site header mark | community name in the header, "Powered by LocalNodes" in the footer | LocalNodes lock-up plus community name; LocalNodes only |
| Typeface | Montserrat | Lexend + Source Sans 3 |
| Type scale | 16 / 14 / 20 / 28, weights 400 / 600 | a larger landing-hero size only |
| Radius, spacing, motion | 6 / 8 / 999, 4..64, 150ms | — |
| Imagery | CSS-only geometric art, no stock photos | real pilot photos later, with permission |
| Icons | socialbase sprite + Lucide pairs | — |
| Voice details beyond D-04 | BRAND.md section 3 (personality, chart, tone, prohibited terms) | edits |
| Email look | white card, community name header, no images | add the monogram |
| Email footer | "Sent by ‹community› · Powered by LocalNodes" | "‹community›, on LocalNodes" |
| Reset subject | "Reset your password for ‹community›" | "Your password reset link for ‹community›" |
| Welcome subject | "Welcome to ‹community›" | "Your account on ‹community› is ready" |
| Which mail is "welcome" | ask: admin-created, self-registration or SIWE verification | — |
| Dark-mode stance | landing dark, task pages light | all light; all dark |
| Landing copy | LANDING.md section 3 | edits |
| Landing section order | LANDING.md section 2, proposed order | the alternative order |
| Landing example groups | LANDING.md section 4 | swap or drop any |
| "Network Nations" on the landing page | stays out | the one optional line in LANDING.md |

## Canvas build record

Canvas: https://claude.ai/artifact/Dp55PsyEoWuYtJtaicASFb (built 2026-11-05 by the top-level session; 10 artboards). Ratios on boards 2 to 8 are computed in the artboards with the WCAG 2.2 formula from the hexes in section 3, and match section 4.

- [x] 1. Brand board: board 1 `Main.dc.html` (positioning, name treatment, logo directions A/B/C in each palette on white, canvas, primary and dark, type specimen with the alternative pairing, radius, spacing, icon pairs, voice and imagery)
- [x] 2. Palettes A, B and C on real screens: boards 3 `Import.dc.html` (S1, S2, S4 with the live screenshots), 4 `Group.dc.html` (group page with all three navbars, stock shown first, the login and group-stream screenshots), 5 `Answers.dc.html` (S3, S5, S6, S7, S8) and 6 `SignUp.dc.html` (onboarding, success, cancel). The landing page is board 8. Stock appears on boards 2 and 4 rather than as a thumbnail on board 3
- [x] 3. Each option's pairing table with every ratio and PASS/FAIL, and the D-03 statement for option A: board 2 `Palette.dc.html` (42 pairings each for A, B and C, the 15 fields, shared tokens, stock's 22 failures)
- [x] 4. Emails before and after: board 7 `Emails.dc.html` (password reset, both welcome mails and the email-verification sample, before as captured, after in A, B and C, with subjects, alternatives and the footer)
- [x] 5. Landing page: board 8 `Landing.dc.html` (the proposed order and copy in dark mode with an A/B/C switch, the example groups, the frame-word line marked "only if you say yes", and the alternative order)
- [x] 6. Claims check: board 9 `Claims.dc.html` (every claim with its proof or "coming, rung N", and the banned list)
- [x] 7. Decision panel: board 10 `Decisions.dc.html` (the three decided items, then cards P and 1 to 10, plus 11 for the community site footer and 12 for the assistant's name, both added by the orchestrator on 2026-11-05)
- [x] 8. Added at Tom's request (orchestrator, 2026-11-05): board 11 `Reference.dc.html`, reference only. It shows Tom's 2025 pan.archi logo (`.planning/brand/references/panarchi-feelgood.jpeg`), colours sampled from it (5×5 px averages) with their WCAG ratios, and how A, B and C compare. Its blue (#0386b0, 195°) matches A and B, and darkened to pass it becomes #03779c, about A's primary. Its teal is bluer than C's. No option has its navy (#033b52) or leaf green. The board also sketches an "option D" mood palette and a dashed-dome mark sketch. The tagline candidate "Governance should adapt to people, not people to governance." is on board 8 (hero) and board 10 (new card T, plus a mention on the voice card)
- [x] 9. Tom's answers (2026-11-06) put on the canvas, version 15: board 1 approved lock-up; board 4 header, footer and assistant name; board 7 email footer; board 8 rebuilt light with the dark band `#082f49`, the typing search box and the "Coming" chips; board 10 answers; notes n1 and n2 updated.
