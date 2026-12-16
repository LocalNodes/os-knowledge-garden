---
name: LocalNodes
description: Plain, warm task screens for self-governing communities, in a darker Open Social blue.
colors:
  primary: "#176c93"
  primary-strong: "#0f4f6d"
  link: "#145f82"
  highlight: "#ffc142"
  on-highlight: "#343434"
  text: "#343434"
  text-muted: "#555555"
  border-control: "#8a8a8a"
  divider: "#e6e6e6"
  surface: "#ffffff"
  canvas: "#f3f3f3"
  tint: "#f2f5f9"
  danger: "#b42318"
  danger-bg: "#fef3f2"
  success: "#1e6b2e"
  success-bg: "#ecfdf3"
  warning-text: "#8a5a00"
  warning-bg: "#fffbeb"
  navbar-bg: "#333333"
  band: "#082f49"
typography:
  body:
    fontFamily: "'Montserrat', system-ui, sans-serif"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "'Montserrat', system-ui, sans-serif"
    fontSize: "14px"
    fontWeight: 600
    lineHeight: 1.5
  heading:
    fontFamily: "'Montserrat', system-ui, sans-serif"
    fontSize: "20px"
    fontWeight: 600
    lineHeight: 1.2
  display:
    fontFamily: "'Montserrat', system-ui, sans-serif"
    fontSize: "28px"
    fontWeight: 600
    lineHeight: 1.2
rounded:
  control: "6px"
  card: "8px"
  pill: "999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  2xl: "48px"
components:
  button-primary:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.surface}"
    rounded: "{rounded.control}"
    height: "44px"
  button-primary-hover:
    backgroundColor: "{colors.primary-strong}"
  card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.text}"
    rounded: "{rounded.card}"
    padding: "16px"
  badge:
    backgroundColor: "{colors.highlight}"
    textColor: "{colors.on-highlight}"
    rounded: "{rounded.pill}"
---

# Design system

Written by hand from `.planning/brand/BRAND.md` (approved by Tom, 2026-11-06) and the token source `html/modules/custom/localnodes_platform/tokens/localnodes.tokens.json`. The token file is normative for values; BRAND.md is normative for intent. The live site serves the tokens as `--ln-*` custom properties (`ln-tokens.css`), and `ln-overrides.css` repaints socialblue's stock blue from them.

## Overview

A calm, light, working-tool look. White cards on a `#f3f3f3` canvas, one blue used sparingly, one amber highlight used even more sparingly. The community's own name is the header; LocalNodes appears small, in the footer. No decoration for its own sake: hierarchy comes from the type scale, spacing and the single primary button per screen.

## Colors

60/30/10: canvas `#f3f3f3` (dominant), white surface with `#e6e6e6` dividers and the `#f2f5f9` tint for the AI overview and the Source box (secondary), the blue `#176c93` as the accent (hover and pressed `#0f4f6d`, link text `#145f82`).

The accent is used only for: the one primary button per screen, text links, the focus ring, selected tabs and choice cards, checked radios and checkboxes, the filled part of a progress bar, the 4px left rule on the AI overview and the Source box. It is never used for section headings, icons that are not links, table headers, large background areas or body text.

The amber highlight `#ffc142` always carries `#343434` text. It marks "needs attention" badges and "Coming" chips only. Never text, never an icon on white, never a button.

Status: danger `#b42318` on `#fef3f2`, success `#1e6b2e` on `#ecfdf3`, warning `#8a5a00` on `#fffbeb`. Status always carries an icon and a word, never colour alone.

Control borders are `#8a8a8a` (3:1). `#e6e6e6` is decorative only and never a control's only boundary. Navbar chrome is `#333333` with white text.

## Typography

Montserrat, four sizes and two weights: body 16/400, label 14 (600 for field labels, badges and table headers, 400 for help and meta), heading 20/600 (h2, card titles), display 28/600 (one h1 per screen). Line height 1.5 for body and 1.2 for headings. No other sizes on v4 screens, no all-caps, no letter-spacing tricks, no italic UI text, 600 is the only emphasis weight. Compared numbers use tabular figures. Reading text is at most 72 characters wide.

## Layout

Spacing is a multiple-of-4 scale: 4, 8, 16, 24, 32, 48 (64 on the sign-up site only). Every control is at least 44px tall and wide. Forms are one column; the primary action sits with the form it submits. The chat window keeps a 96px clearance at the foot of the page so it never covers content. Pages reflow at 320px without horizontal scroll.

## Elevation & Depth

Cards: 1px `#e6e6e6` border plus socialblue's existing card shadow. Dialogs: socialblue's modal shadow. No other shadows. No gradients, no glow.

## Shapes

Radius 6px for controls (buttons, inputs), 8px for cards, 999px for pills (badges). Focus is a 2px ring with a 2px offset: the primary on light surfaces, the highlight on dark navbars.

## Components

- **Button:** one primary per screen (blue, white text, 44px tall); secondary buttons are outlined; destructive is `#b42318` and only on a confirmation. Labels are verb plus noun ("Import 21 files").
- **Status badge:** pill, icon plus word, 14px 600.
- **Card:** white, 8px radius, 1px divider border.
- **AI overview and Source box:** the `#f2f5f9` tint with a 4px primary left rule.
- **Progress bar:** the filled part in the primary; width animates at 200ms.
- **Table:** headers 14px 600 in the text colour, never the accent.
- **Chat window:** surfaces, text and links from the tokens; the answer's citations are links to the page they came from.

## Motion

150ms ease-out for colour and opacity only. Under `prefers-reduced-motion: reduce` every transition is 0.01ms. No looping animation except a spinner, and a spinner always sits next to text.

## Do's and Don'ts

- Do take every colour from a `--ln-*` token; no colour literal in a stylesheet (the raw-colour guard enforces it).
- Do keep contrast at 4.5:1 for text and 3:1 for non-text, checked by `scripts/tokens/check_contrast.mjs`.
- Do mark status with an icon and a word.
- Don't recolour the logo, add images to email, or use the amber for text.
- Don't use jargon: node, entity, index, embeddings, batch, queue, cron. Say "page", "search", "import".
- Don't change a value Tom approved (palette, copy, logo) to satisfy a finding; record it and ask.
