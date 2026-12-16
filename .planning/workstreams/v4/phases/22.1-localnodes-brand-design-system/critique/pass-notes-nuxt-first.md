# Nuxt critique, first pass: design review notes (22.1-12)

Written down BEFORE any `impeccable detect` ran on these pages. Source: the Nuxt dev server on http://localhost:3121 (worktree `/home/dev/Code/localnodes/onboarding-p21b`, branch `feat/22.1-critique-fixes`, base `4b8cc45`, started with `NUXT_LAUNCH_OPEN=true`), a Playwright Chromium at 1280x800 (desktop) and 390x844 (mobile), full-page screenshots, and computed-style measurements (headings, control sizes, text contrast over every text node, placeholder colour, focus rings by keyboard).

Context: `.planning/brand/PRODUCT.md` and `.planning/brand/DESIGN.md` were read directly before this pass (manual-read, inbox Q7). BRAND.md sections 5, 6, 7, 10 and 11 were read for the dark band, the type scale, the landing hero and the accessibility bar. The Nuxt dev panel (`#nuxt-devtools-container`) is hidden in the page before measuring and scanning: it is a dev-only panel that never ships.

How the states were reached (no live call anywhere; the dev server has no Stripe, Resend, Upstash, Gemini or Coolify keys): `/onboarding` form and error summary as the a11y suite's `openForm` does it (load `/invite`, answer room, price and address reads in the browser, set the invited details, move to `/onboarding` with the client router); `/onboarding` full state by a plain server load (no Redis, so the room read fails and the page shows "Waiting for Room"); `/success` with no session, with an unknown session (status read answered `unknown`) and with a failing status read (503); `/` and `/cancel` plain.

## /onboarding (form, error summary, full state; desktop and mobile)

Good: one 28/600 h1, 20/600 h2, 16/400 body, 14 labels, Montserrat only, one column, one primary button, errors in a summary that names what to fix, no placeholder text to fail contrast, no text under 4.5:1 on any node, no horizontal scroll at 390, focus rings visible (2px primary, offset 2px).

- P2: controls under 44px: inputs 40, the primary "Continue to card details" 40, "Suggest page types", "Add a type", "Apply code" 32, header links and the header "Get early access" 32, the mobile menu button 32. All pass WCAG 2.5.8 (24px). Same class as 22.1-11's 35px import buttons, which the orchestrator accepted as P2.
- P2: weight 500 is used for field labels, nav links and button labels (16 nodes); the brand has 400 and 600 only, and labels are 14/600.
- P2: the header carries a second filled primary, "Get early access", beside the form's own primary button; the brand says one primary per screen, and a buyer who is already invited is offered the early-access list. The header button is chrome Tom approved on the landing page (LANDING.md "Look"), so this is put to Tom, not changed.
- P2: full state: page title reads "Name Your Community - LocalNodes" over an h1 "Waiting for Room".
- P3: error summary heading is 16/600 (not a scale size); the error text has no icon, only a red border and words (the words carry the meaning, so colour is not the only signal); on mobile a dangling "." sits after the footer wordmark.

P0: 0. P1: 0.

## / (landing page; desktop and mobile)

- P1: the dark bands are not the approved band. BRAND.md section 5 (Tom, card 7): the hero band is B's deepest blue `#082f49`, muted text `#bae6fd`, band button text `#082f49`, answer cards `#0f4f6d`, focus ring the highlight `#ffc142`. Rendered: the hero, the "Fund what matters" band and the header on the landing page are `rgb(9, 9, 11)` (near-black zinc 950) with `#a1a1aa` muted text, zinc-900 button text, zinc-800 answer card and a sky-blue focus ring. 22.1-04 left this "interim" on purpose (TODO(22.1-08) in HeroSection, RoadmapSection and AppHeader) and 22.1-08 did not wire it: `targets.nuxt.band` exists in the token source but `ln-tokens.css` renders only the `.dark` roles (zinc). The most prominent area of the page does not carry the colour Tom approved. One root cause, counted once.
- P2 (put to Tom): the landing page uses 30px h2, 18px h3 and lead text (33 nodes), 36px for the form heading and 12px for the "Pause examples" button. BRAND.md section 6 approves four sizes plus the 48/36 hero. Tom approved a larger hero without fixing a pixel value; the other sizes were not approved as a set. Left alone (D-13): changing what shipped is Tom's call.
- P2: the "Pause examples" button is 28px tall at 12px; header and footer links are 20 to 32px (pass 2.5.8).
- P2: the hero focus ring is sky-blue; the brand says the highlight `#ffc142` on the dark band (it is visible, 4.5:1 or better).
- P3: stray "." after the footer wordmark on mobile; hero lead text is large and light on the dark band.

P0: 0. P1: 1.

## /success (no session, unknown session, failing status read; desktop and mobile)

Good: 28/600 h1, one link underlined in the primary on the empty state, progress steps carry an icon and a word, a spinner next to text, left aligned like /onboarding, no text under 4.5:1.

- P2: the garden illustration has a soft radial glow; DESIGN.md Elevation says no glow. It is the Phase 23 illustration; recorded, not touched.
- P2: an unknown session id shows the "Setting up your site" steps as if a build were running. Behaviour owned by Phase 23, recorded only.
- P2: the failing-read state (503) showed no read-error alert in the first seconds (the poll interval is 3s); not a design defect.
- P2: weight 500 and 32px header controls, as above.

P0: 0. P1: 0.

## /cancel (desktop and mobile)

- P1: the page is the one task page nobody brought onto the brand. The h1 "Payment cancelled" is 24px at weight 700: BRAND.md section 6 gives one 28/600 h1 per screen, 600 is the only emphasis weight, and 24px/700 are not on the scale. It is the only one of the four pages with a centred layout and a 64px decorative arrow icon (no decoration for its own sake; the icon is a muted back arrow that does not say "cancelled"), while /onboarding and /success are left aligned with a 28/600 h1. Its button "Try Again" is 32px tall. The copy ("Payment cancelled", "Try Again", the sentence under it) is not in LANDING.md or 23-UI-SPEC; it is pre-brand copy, so only size, weight and layout are fixable here, the words go to Tom.
- P2: page title "Payment Cancelled - LocalNodes" over an h1 "Payment cancelled" (case differs).
- P2: "Try Again" button 32px (below 44), a Title Case label where the brand writes sentence case; wording is Tom's.

P0: 0. P1: 1.

## Not P0 or P1 on any page

No colour literal, no text under 4.5:1 on any node, no horizontal scroll at 390, no focus ring missing (keyboard probe on /cancel, / and /success: skip link, header, buttons and links all show a ring).
