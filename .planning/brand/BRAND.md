# LocalNodes brand guide

**Status:** approved by Tom on the Design canvas, 2026-11-06; radius, spacing and motion (section 7) confirmed by the orchestrator the same day. Drafted by the planner on 2026-11-05 from the ui-ux-pro-max `brand` skill's guideline structure (D-07). Tom's answers are recorded in `.planning/workstreams/v4/phases/22.1-localnodes-brand-design-system/22.1-BOARD10-ANSWERS.md`, which is the record; this guide quotes it.

**How to read this:** each section says what Tom decided and when. Where a section still carries a planner or orchestrator value that Tom approved as part of a larger answer, it says so. Section 12 lists every value 22.1-03 turns into tokens.

Companion files:
- `.planning/brand/CANVAS-BRIEF.md`: the canvas build sheet, with every colour pairing's measured contrast, including option B's dark band (added 2026-11-06).
- `.planning/brand/LANDING.md`: the approved landing page copy, its claims inventory and the banned-claims list.
- `.planning/brand/logo/`: the approved logo files and their README.

## 0. Status and decision log

Canvas: https://claude.ai/artifact/Dp55PsyEoWuYtJtaicASFb (built 2026-11-05 by the top-level session; updated 2026-11-06 with Tom's answers)

| Item | Status | Who, date | Source |
|------|--------|-----------|--------|
| One-liner | Decided | Tom, 2026-11-05 | POSITIONING.md |
| Badge line | Decided | Tom, 2026-11-05 | POSITIONING.md |
| Three-layer word rules | Decided | Tom, 2026-11-05 | POSITIONING.md |
| Palette | Decided: B, the darker Open Social blue (`#176c93`). Tom first chose C (he said C, maybe D, but C for now for the sake of expediency), then switched after seeing B on board 8, saying to go with B. D (pan.archi mood) stays a possible later change | Tom, 2026-11-06 | canvas card P; section 5 |
| Provisional teal (option C, live on the dev site) | Decided: replaced by B. The teal was provisional | Tom, 2026-11-06 | canvas card P; section 5 |
| Palette, 2026-11-12 | Decided: the landing page's teal (`#0f766e`) replaces B in the app, the emails and the logo. Tom: he much prefers the scheme now on the landing page. Teal is an accent, used as sparingly as the blue is today, not everywhere. The 11-06 rows above stay as the record of what came before | Tom, 2026-11-12 | 22.1-ORCH-INBOX (orchestrator 07:41, TEAL PALETTE); section 5 |
| Logo | Decided: direction B's node mark, with "Nodes" in the brand colour. He liked the concept ("three members joined around something they hold in common") | Tom, 2026-11-06 | canvas card 1; section 4; `logo/README.md` |
| Name treatment | Decided: "LocalNodes", one word. Tom floated "LocalDrops" and dropped it, keeping LocalNodes | Tom, 2026-11-06 | canvas card 1; section 2 |
| Tagline "Governance should adapt to people, not people to governance." | Decided: opens the landing page's "Fund what matters" section; doesn't replace the one-liner. Tom agreed with the orchestrator's pick | Tom, 2026-11-06 | canvas card T; sections 3 and 10 |
| Site header on a community's site | Decided: the community's own name. Tom: go with the orchestrator's pick on card 2 | Tom, 2026-11-06 | canvas card 2; section 4 |
| Community site footer wording | Decided: "‹community› · a community on LocalNodes · Open source", small node mark before "LocalNodes", "Open source" links to the code. Tom agreed (he asked for a mixture of the two) | Tom, 2026-11-06 | canvas cards 2 and 11; section 4 |
| Typeface | Decided: Montserrat. Tom agreed | Tom, 2026-11-06 | canvas card 3; section 6 |
| Type scale (four sizes, two weights) | Decided: 16 / 14 / 20 / 28 at 400 / 600, plus a larger hero headline on the landing page only. Tom agreed | Tom, 2026-11-06 | canvas card 3; section 6 |
| Radius, spacing and motion | Decided: 6 / 8 / 999 radius, the 4–64 spacing scale, 150ms motion, as proposed | orchestrator, 2026-11-06 (technical, unchanged from 22-UI-SPEC); no card on board 10 | section 7; 22-UI-SPEC Part 1 |
| Imagery | Decided: brand-style illustrations, no realistic people; Tom generates them with ChatGPT from prompts 22.1 writes; demo sites keep Open Social's photos. Tom agreed | Tom, 2026-11-06 | canvas card 4; section 8 |
| Icons | Decided: socialbase sprite plus Lucide; status always an icon plus a word. Tom agreed | Tom, 2026-11-06 | canvas card 4; section 8 |
| Voice details beyond Phase 22 D-04 | Decided: section 3 approved with those three changes (no place words; crypto tool names as a secondary label; the pan.archi line as a governance-writing principle) | Tom, 2026-11-06 | canvas card 10; section 3 |
| Email look | Decided: white card, community name at the top, no images. Tom: the proposal, with the matching footer | Tom, 2026-11-06 | canvas card 5; section 9 |
| Email footer wording | Decided: "Sent by ‹community› · a community on LocalNodes", matching the site footer | Tom, 2026-11-06 | canvas card 5; section 9 |
| Reset subject wording | Decided: "Reset your password for ‹community›" | Tom, 2026-11-06 | canvas card 5; section 9 |
| Welcome subject wording | Decided: "Welcome to ‹community›" | Tom, 2026-11-06 | canvas card 5; section 9 |
| Which mail is "welcome" | Decided: the admin-created mail gets the most care; on web3 sites it carries one optional line, "You can connect a wallet later from your account page." Tom: go with the orchestrator's pick on card 6 | Tom, 2026-11-06 | canvas card 6; section 9 |
| Dark mode | Decided, and changed from the 2026-11-04 proposal: the landing page is light, with a dark hero band in a deep B blue (at most two dark bands); the sign-up site's task pages are all light. Tom agreed | Tom, 2026-11-06 | canvas card 7; section 5 |
| Landing copy | Decided: approved with Tom's edits (LANDING.md). Tom agreed | Tom, 2026-11-06 | canvas card 8; section 10; LANDING.md |
| Landing section order | Decided: the proposed order | Tom, 2026-11-06 | canvas card 8; LANDING.md |
| Landing example groups | Decided: a housing co-op, an online guild, a land trust, a Drupal user group (new), a bioregional network | Tom, 2026-11-06 | canvas card 8; LANDING.md |
| Whether "Network Nations" appears on the landing page | Decided: not yet; it stays in talks and grants until Tom has contacted the Network Nations Alliance | Tom, 2026-11-06 | canvas card 9; sections 1 and 10 |
| The assistant's name on a community's site | Decided: "LocalNodes LiAIson" on every site (heard as "LocalNodes Liaison, AI"), with a small AI label that can't be turned off; communities can rename it on Site information. Tom (2026-11-06): keep the name Assistant, since that cannot go wrong; changed 2026-11-08 to "LocalNodes LiAIson" | Tom, 2026-11-08 (22.1-ORCH-INBOX, "TOM change to the 22.1-13 rows"; earlier 2026-11-06, changed from "clerk" the same day) | canvas card 12; section 3 |
| Palette A as an Open Social contribution | Out of 22.1's scope: Tom agreed to offering palette A upstream as socialblue's defaults; Tom files the drupal.org issue, the orchestrator prepares the facts and the PR | Tom, 2026-11-06 | BOARD10-ANSWERS (raised during P) |

## 1. Positioning

Tom adopted the positioning on 2026-11-05 (`.planning/gtm/POSITIONING.md`, "Decisions (Tom, 2026-11-05)": "Frame, first buyers and one-liner: adopted as written."). This section copies it word for word (D-05).

**The one-liner:**

> **LocalNodes: your community's library, treasury and decisions, run by its members.**

**The badge line** (for a badge or bio): *"Home base for communities that run things together."*

**Three layers, three jobs** (verbatim from POSITIONING.md):

| Layer | Words | Job | Where it's used |
|---|---|---|---|
| Frame | Network Nations, commons | Says what we believe and who our peers are | Talks, grant applications, the Network Nations Alliance, Greenpill and Blockchain Socialist podcasts, DWeb Camp |
| Buyer | Co-ops, guilds, DAOs, land trusts | Names who pays first | Pilot offer, outreach, the landing page's "who it's for" |
| Product | "Your community" | Stays out of the way | Sign-up, onboarding and the in-app copy (PLACE-01) |

POSITIONING.md's own rule: "The frame and the buyer word never appear in the sign-up flow. A tenants' union shouldn't be asked whether it is a nation."

**The rule this guide applies everywhere:**

1. The frame words (Network Nations, commons) and the buyer words (co-ops, guilds, DAOs, land trusts) never appear in the sign-up flow or in the in-app copy. There, it's always "your community" (D-05, PLACE-01).
2. On the landing page, buyer words are allowed, and only in "who it's for" (D-14).
3. The frame words stay off the landing page (D-14). Tom, 2026-11-06 (card 9): not yet; "Network Nations" stays in talks and grants until he has contacted the Network Nations Alliance, which has launched a knowledge garden at garden.networknations.network.
4. Talks, grant applications and outreach may use all three layers, as POSITIONING.md's table says.


## 2. Name treatment

*Decided by Tom, 2026-11-06 (card 1): keep the name LocalNodes.*

**LocalNodes**, one word, capital L and capital N, no space. That's how the sign-up site, the earlier landing page, the GitHub organisation and POSITIONING.md already write it.

Rules that go with it:
- Never "Localnodes", "Local Nodes", "localNodes" or "LN" in running text. The landing page draft's header said "Local Nodes"; it becomes "LocalNodes" (card 8).
- Never possessive in product copy ("LocalNodes's"). Say "your community's site" instead; the community is the subject, not us.
- The name is a proper noun. It doesn't license "node" as a common noun in product copy. Phase 22 D-04 lists "node" as jargon to explain or avoid, so screens say "your community's site", never "your node" (section 3).
- In a sentence, the name is plain text in the body font. The wordmark (section 4) is for headers, footers and the landing page.

**Considered and dropped (Tom, 2026-11-06):** "LocalDrops", which is friendlier and nods to Drupal. Dropped because "drop" reads as an airdrop or NFT drop to web3 buyers, renaming is costly, and it sits close to Drupal's trademark. The "dorp" (Dutch for village) story behind Drupal's name can go in About copy or talks instead. "Local Nodes" (two words) and a lower-case "localnodes" wordmark were the canvas alternatives; neither was chosen.

## 3. Voice and tone

### The base: Phase 22 D-04

Phase 22 D-04, quoted exactly as written in `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-CONTEXT.md`, where it sits under "## Implementation Decisions", "### Design contract (DES-01)" (context gathered 2026-11-04):

> "**D-04:** Voice and copy: plain and warm, second person ("your group's documents"), sentence case. No crypto or Drupal jargon: words like "node", "entity" and "Topic" are explained or avoided. "Community" means any shared purpose, never a place (PLACE-01). Every error says what happened and what to do next."

Attribution as written: 22-CONTEXT.md names no decider on the D-04 line or its heading; 22-UI-SPEC's sources table lists "22-CONTEXT.md D-02 to D-05 (locked)". This guide doesn't upgrade or reword that attribution. 22-UI-SPEC Part 6 (Copy rules) is the detailed form of D-04 and binds every v4.0 screen; everything below builds on it and doesn't change it.

**Approved by Tom, 2026-11-06 (card 10), with those three changes:**
1. No place words, anywhere. The landing page's funding question reads "Which projects in our network need funding right now?" (not "near me").
2. Crypto terms: the plain word comes first; the real tool name may follow as a secondary label where it helps crypto-native groups (prohibited-terms table below).
3. The pan.archi line, "Governance should adapt to people, not people to governance.", is a guiding principle for how governance features are written (next subsection). It isn't a personality trait. On the landing page it stays where card T put it.

### Writing governance features

*Tom, 2026-11-06 (card 10, change 3).* "Governance should adapt to people, not people to governance." In practice, for proposal, vote, role and fund screens:
- Start from what the members are trying to decide, in their words, before any rule or setting.
- Defaults should fit how the group already works; changing them is a choice the members make, never a hurdle we set.
- Explain what a rule means for people ("two organizers need to approve this"), not how the system enforces it.
- The AI assistant stays advisory: it drafts, summarizes and suggests; members decide (pan.archi lineage).

### Personality

*Planner's proposal (2026-11-05), approved by Tom, 2026-11-06 (card 10).*

| Trait | We are | We are not |
|-------|--------|-----------|
| Plain | Short sentences, everyday words, the thing first | Clever, punny, or full of system words |
| Warm | Second person, contractions, patient with mistakes | Gushing, cute, or full of exclamation marks |
| Honest | We describe the whole product plainly, in the present tense, and mark what isn't live yet with one small "Coming" badge (D-16 as revised, Tom 2026-11-06) | Invented numbers or stats, testimonials, customers we don't have, prices, or rung wording in the prose |
| Members first | The community is the subject: "your community decides" | "We empower you", "our platform" |
| Steady | Calm about money and decisions; we explain what changes | Urgent, salesy, or alarmed |

### Voice chart

| Trait | Do | Don't |
|-------|----|-------|
| Plain | "Add your group's documents. Each one becomes a page members can search." | "Leverage AI-powered ingestion to index your knowledge base." |
| Warm | "That file didn't upload. Try it again from Upload files." | "Error 413: payload too large." |
| Honest | "See your group fund: its balances and who approves payments." with a **Coming** badge | "Trusted by 127 communities." (invented number) |
| Members first | "Your members decide how the group fund is spent." | "LocalNodes lets admins control spending." |
| Steady | "This sends 200 USDC from the group fund. Two organizers need to approve it." | "Act now! Funds at risk!" |

### Tone by context

| Context | Tone | Example |
|---------|------|---------|
| Landing page | Confident and concrete; names who it's for; every claim provable (LANDING.md) | "A library your members can search and ask, with answers that point to the page they came from." |
| Sign-up (Nuxt) | Brief and reassuring; one step at a time; product words only | "Name your community. You can change it later." |
| In-app (Drupal) | Plain task language; verb plus noun buttons (22-UI-SPEC Part 6) | "Import 21 files" |
| Email | Short, personal, from the community, not from us | "Here's the link to reset your password for ‹community name›." |
| Errors | What happened, then what to do; no blame, no codes (22-UI-SPEC Part 6 error formula) | "This isn't a web address. Check it starts with https://." |
| Success | Say what happened and where it is | "18 of 21 files imported. View imported pages." |
| Crypto-native groups (secondary label) | Plain word first, tool name second and smaller | **Group fund** · *a Safe on Base*; **Vote** · *on Snapshot* |

### The assistant's name

*Tom, 2026-11-08 (22.1-ORCH-INBOX, "TOM change to the 22.1-13 rows"; replaces Tom's 2026-11-06 "‹community› assistant", card 12).* The default name is **"LocalNodes LiAIson"**, the same on every site; it no longer comes from the site name. On the hosted plan LocalNodes supplies the AI, so the assistant is presented as LocalNodes' own. A screen reader hears **"LocalNodes Liaison, AI"**, because "LiAIson" may be spelled out letter by letter. A small "AI" label always shows beside the name, and no setting can remove it. A community can rename the assistant on Site information (Assistant name, up to 40 characters); the typed name is used as typed, so suggest Title Case, e.g. "Repair Collective Assistant". Leaving the field empty brings back "LocalNodes LiAIson", including on a site with no name. Tom (2026-11-06) had said to keep the name Assistant, since that cannot go wrong, after considering "LocalNodes LiAIson", "librarian", "AI Steward", "clerk" and "secretary"; on 2026-11-08 he chose "LocalNodes LiAIson" for the in-app name.

### Prohibited terms

These come on top of 22-UI-SPEC Part 6's "Words to avoid" table, which stays in force.

| Term | Where it's banned | Say instead | Why |
|------|-------------------|-------------|-----|
| node, instance, site install, entity, Topic (as a type name), index, embeddings, vector, RAG, Solr, Qdrant, batch, queue, cron | All product copy (sign-up, in-app, email) | "your community's site", "page", "search", "import" | System words (Phase 22 D-04; UI-SPEC Part 6) |
| Safe, multisig, transaction, gas, fee, on-chain, blockchain, wallet address, DAO, Snapshot, Zodiac, hat | As the main word in member-facing product copy | "group fund", "payment", "approve", "public record", "account", "vote", "role" | **Plain word first; tool name allowed as a secondary label** (Tom, 2026-11-06, card 10), e.g. **Group fund** · *a Safe on Base*. Members never pay gas, so "gas" and "fee" never appear even as labels |
| your town, your area, local residents, near you, near me, neighbours (for members), "find groups near you" | All copy | "your community", "your members", "our network" | Community never means a place (PLACE-01; Tom, 2026-11-06, card 10) |
| Network Nations, commons, network state | Sign-up, in-app, email, and the landing page (Tom, 2026-11-06, card 9: not yet) | "your community" | Frame words (section 1) |
| co-op, guild, DAO, land trust | Sign-up, in-app, email | "your community", "your group" | Buyer words stay out of product copy (section 1); allowed only in the landing page's "who it's for" and its example groups |
| AI-powered, revolutionary, seamless, empower, unstoppable, censorship-resistant | Everywhere | Say what it does | Hype, and the voice is plain |
| Any invented number or stat, testimonial, community or customer name presented as a customer, or price | Everywhere | Nothing. A feature that isn't live yet gets one "Coming" badge, never rung wording | D-16 as revised (Tom, 2026-11-06; LANDING.md banned-claims list) |

## 4. Logo and usage

*Decided by Tom, 2026-11-06 (card 1).* Files: `.planning/brand/logo/` (see its README).

### Before: there was no LocalNodes logo

- The Nuxt sign-up site's header shows the plain text "LocalNodes" (`app/components/AppHeader.vue`), and its footer repeats it as text.
- Every Drupal community site shows the **Open Social** mark (`socialblue/logo.svg`, fill `#5ec1d3`) in its header.
- Every email shows the Open Social mark too, as an SVG: `social_swiftmail_get_logo()` falls back to the theme logo (22.1-RESEARCH Pitfall 5).

### The approved lock-up

Direction B's **node mark**: three small circles joined in a ring around a filled centre, "three members joined around something they hold in common" (Tom liked the concept). Beside it the wordmark **"LocalNodes"** in Montserrat 600, with **"Nodes" in the brand colour**. That two-tone treatment was drawn as direction A on the canvas; Tom asked for it with B's mark.

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 48" role="img" aria-label="LocalNodes">
  <circle cx="24" cy="24" r="15" fill="none" stroke="#0f766e" stroke-width="3"/>
  <circle cx="24" cy="9" r="5" fill="#0f766e"/>
  <circle cx="11" cy="31.5" r="5" fill="#0f766e"/>
  <circle cx="37" cy="31.5" r="5" fill="#0f766e"/>
  <circle cx="24" cy="24" r="4.5" fill="#ffc142"/>
  <text x="54" y="34" font-family="Montserrat, system-ui, sans-serif" font-weight="600" font-size="30" fill="#343434">Local<tspan fill="#0f766e">Nodes</tspan></text>
</svg>
```

Versions (all in `logo/`): full colour for light backgrounds; reversed for the landing page's dark band (white mark and "Local", "Nodes" in `#5eead4`); the mark alone for favicons and the community-site footer.

The centre dot is the highlight `#ffc142`. It is decorative: it never carries meaning alone, and the mark stays legible in one colour.

Contrast (teal, measured 2026-11-12): "Nodes" and the mark `#0f766e` on white 5.47:1, on `#f3f3f3` 4.93:1, on the tint `#f0fdfa` 5.25:1; reversed "Nodes" `#5eead4` on the band `#09090b` 13.45:1; white on the band 19.90:1; wordmark `#343434` on white 12.45:1. (Palette B's figures, 2026-11-06, are in CANVAS-BRIEF.md.)

Not chosen: direction A alone (wordmark only), direction C (monogram tile) and direction D (the dashed-dome sketch from the pan.archi reference, board 11). D stays a possible later change along with the D palette.

### Usage rules

- **Clear space:** the height of the node mark's ring on every side.
- **Minimum size:** full lock-up 120px wide on screens; the mark alone 24px (favicon 32px, Apple touch icon 180px).
- **Backgrounds:** full colour on white, `#f4f5f4` and the light tint; reversed on the dark band `#09090b`. Never on a photo or a busy gradient.
- **Don'ts:** don't stretch, rotate, outline, add shadows or gradients, recolour outside the palette, put the amber centre on white without the ring (amber on white is 1.62:1), or rebuild the wordmark in another font.
- **Shipped files (made in 22.1-07):** SVG for the web, with the text outlined or embedded. Emails carry no images (card 5), so no email PNG unless that changes.

### On a community's site

*Tom, 2026-11-06 (cards 2 and 11).*
- **Header:** the community's own name, as text. It's their site. Per-community logos stay deferred (22.1-CONTEXT "Deferred Ideas").
- **Footer, every page:** **"‹community› · a community on LocalNodes · Open source"**, with the small node mark before "LocalNodes"; "Open source" links to the code. Community-first, so communities are less likely to remove it on reflex (Tom suggested maybe a mixture of the two, then agreed). It replaces Open Social's "#MadeToShare by Open Social" powered-by block.

## 5. Palette

*Decided by Tom, 2026-11-12: the landing page's teal.* He much prefers the scheme now on the landing page. Teal is an accent, used as sparingly as the blue was: the app takes the landing page's colours, not a teal wash. This replaces option B, the darker Open Social blue (`#176c93`), which Tom chose on 2026-11-06 (card P) after first choosing C for speed. B's tables and its 42 measured pairings stay in `.planning/brand/CANVAS-BRIEF.md` as the record.

One token source holds every value: `html/modules/custom/localnodes_platform/tokens/localnodes.tokens.json`. `node scripts/tokens/build_tokens.mjs` writes the socialblue colour scheme, the Drupal custom properties, the mail colours and the sign-up site's `ln-tokens.css` and `mail-colors.generated.ts` from it; `node scripts/tokens/check_contrast.mjs` measures every pairing (405 OK, 3 excluded decorative fills, 2026-11-12, after the app look). Change a colour there and regenerate; never by hand in a generated file.

Not chosen, kept for the record:
- **A** (Open Social's own hues with the failing fields fixed): offered upstream to Open Social as socialblue's defaults, outside 22.1 (Tom, 2026-11-06).
- **B** (the darker Open Social blue): the app's palette from 2026-11-06 to 2026-11-12.
- **C** (the dev site's provisional teal, 2026-11-06): a different, lighter teal from the one the landing page settled on.
- **D** (pan.archi mood, board 11): a possible later change.

### Why stock socialblue can't ship

Stock socialblue fails AA: its primary `#29abe2` is 2.62:1 against white in both directions, its link `#33b5e5` is 2.36:1 on white, and white on its secondary `#1f80aa` is 4.44:1 (22-UI-SPEC Part 1, re-measured in CANVAS-BRIEF.md).

### socialblue's 15 fields

| Field | Stock (fails AA) | Teal (2026-11-12) | Contrast |
|-------|------------------|-------------------|----------|
| brand-primary | `#29abe2` | `#0f766e` (brand 700) | white on it 5.47:1 |
| brand-secondary | `#1f80aa` | `#134e4a` (brand 900) | white on it 9.48:1 |
| brand-accent | `#ffc142` | `#ffc142` | with `#27272a` text 9.19:1 |
| brand-accent-text | `#343434` | `#27272a` | |
| brand-link | `#33b5e5` | `#115e59` (brand 800) | on white 7.58:1, on `#f4f5f4` 6.94:1 |
| navbar-bg | `#333333` | `#09090b` (the landing page's near-black) | white on it 19.90:1 |
| navbar-text | `#ffffff` | `#ffffff` | |
| navbar-active-bg | `#1f1f1f` | `#1a1e1c` | |
| navbar-active-text | `#f3f3f3` | `#f4f5f4` | |
| navbar-sec-bg | `#1f7ea7` | `#0e6f68` | `#f9f9f9` on it 5.71:1 |
| navbar-sec-text | `#f9f9f9` | `#f9f9f9` | |
| second-line-navbar-bg | `#004494` | `#042f2e` (brand 950) | `#fffff1` on it 14.35:1 |
| second-line-navbar-text | `#fffff1` | `#fffff1` | |
| second-line-navbar-active-bg | `#f2f5f9` | `#f0fdfa` (the tint) | |
| second-line-navbar-active-text | `#002f67` | `#0a3f3b` | on the tint 11.27:1 |

All 15 values are distinct, as drupal/color needs (it replaces colours by value, so two fields with one hex can't be told apart). That is why the section bar is `#0e6f68`, between brand 700 and 800, and not the primary itself.

### The brand scale

Brand 50..950, the teal of the landing page's `home-v5.css`: `#f0fdfa` `#ccfbf1` `#99f6e4` `#5eead4` `#2dd4bf` `#14b8a6` `#0d9488` `#0f766e` `#115e59` `#134e4a` `#042f2e`. The accent scale (amber, `#ffc142` at 400) is unchanged.

### Shared tokens

*The app look, 2026-11-12: the landing page's cool neutrals (zinc text, a faint green-grey canvas), hairline cards and a paper Source box. Changing `text` also changes the text on the highlight, the sign-up site's text and the mail text, which all take it.*

| Token | Hex | Role |
|-------|-----|------|
| text | `#27272a` | Body text; 14.89:1 on white, 13.63:1 on the canvas |
| text-strong | `#18181b` | Headings, the group name, the active tab; 17.72:1 on white |
| text-muted | `#555b57` | Help text, meta, inactive tabs, the header line under a group name; 6.95:1 on white, 6.36:1 on the canvas |
| border-control | `#828784` | Input, outline-button and control borders (3:1 non-text: 3.65:1 on white, 3.32:1 on raised) |
| divider | `#e2e5e3` | Decorative separators and card hairlines only, never a control's only boundary |
| surface | `#ffffff` | Cards, forms, chat, the tabs bar, a group header with no picture |
| raised | `#f4f4f5` | Input fills, the chat's own message bubble; text 13.55:1 on it |
| canvas | `#f4f5f4` | Page background |
| tint / tint-line | `#f0fdfa` / `#c5ece5` | The AI overview box and its hairline edge (the line is decorative); text 14.28:1, muted 6.67:1 on the tint |
| paper / on-paper | `#f4eedf` / `#26221c` | The Source box (an imported document's origin) as a paper slip: text 13.66:1; its label `#5a5348` 6.56:1; links 6.55:1; its rule `#d9d0bb` is decorative |
| cite / on-cite | `#fbbf24` / `#1c1403` | The chat's source chips; 10.93:1 |
| mark | `#fde68a` | Highlighted search words, with `text` on it (11.96:1) |
| danger / danger-bg | `#b42318` / `#fef3f2` | Errors, destructive buttons |
| success / success-bg | `#1e6b2e` / `#ecfdf3` | Success badges and alerts |
| warning-text / warning-bg | `#8a5a00` / `#fffbeb` | Warning text and alerts |

The focus ring is the primary `#0f766e` on light surfaces (5.47:1 on white, 5.01:1 on `#f4f5f4`) and the highlight `#ffc142` on dark navbars and the dark band.

Every colour the app look uses is a `--ln-*` role, so a later Night (dark) look is a second set of role values, not a restyle.

### 60/30/10 roles

| Role | Value | Usage |
|------|-------|-------|
| Dominant (60%) | `#f4f5f4` canvas | Page background on every Drupal page and the Nuxt pages |
| Secondary (30%) | `#ffffff` surface with `#e2e5e3` hairlines, plus the light tint and the paper | Cards, forms, tables, chat, dialogs; tint only for the AI overview, paper only for the Source box |
| Accent (10%) | `#0f766e` (hover and pressed `#134e4a`; link text `#115e59`) | Only: the one primary button per screen, text links, the focus ring, selected tabs and choice cards, checked radios and checkboxes, the filled part of a progress bar, the 2px underline on the active tab, "Nodes" in the wordmark |
| Highlight | `#ffc142`, always with `#27272a` text | Only the "needs attention" badges and the mark's centre dot. Never text, never an icon on white, never a button |
| Destructive | `#b42318` | Destructive confirmation buttons and error text only |

Never accent-coloured: section headings, icons that aren't links, table headers, large background areas, body text. The dark band (below) is the one large dark area, and it is near-black, not the accent.

### Dark bands on a light landing page

*Tom, 2026-11-06 (card 7): the landing page is light with dark bands, not a dark page. Colours updated 2026-11-12 to the landing page's own.*
- **The landing page is light**, with dark bands in near-black `#09090b`, as the landing page draws them. **At most two dark bands**, plus the header and footer that sit on them.
- **The sign-up site's task pages** (`/onboarding`, `/success`, `/cancel`) are all light. Drupal community sites are light only.
- Roles on the band (the token source's `semantic.band` and the Nuxt `.dark` roles; all pass): text `#fafaf9` (19.05:1); muted text `#a9aeaa` (8.83:1); links `#5eead4` (brand 300, 13.45:1); the primary button `#ccfbf1` (brand 100, 17.66:1) with button text `#042f2e` (12.84:1); focus ring and highlight `#fbbf24` (11.92:1); answer cards `#121514` with `#fafaf9` text (17.59:1); raised fills `#1a1e1c`, lines `#2a2f2c`, strong lines `#7d847f`.

## 6. Type

*Decided by Tom, 2026-11-06 (card 3): Montserrat, the four-size scale, plus a larger landing hero headline.* Montserrat is socialblue's `font_primary` and the sign-up site's `--font-sans` already, so the two sites stay matched.

Font stacks:
```css
--font-sans: 'Montserrat', system-ui, sans-serif;
--font-mono: Menlo, Monaco, Consolas, "Courier New", monospace; /* socialblue's stack; hashes and addresses */
```

**Type scale** (22-UI-SPEC Typography: four sizes and two weights; line height 1.5 for body, 1.2 for headings):

| Role | Size | Weight | Line height | Used for |
|------|------|--------|-------------|----------|
| Body | 16px | 400 | 1.5 | Paragraphs, inputs, table cells, chat answers |
| Label | 14px | 400 (help, meta), 600 (field labels, badges, table headers) | 1.5 | Labels and help text, meta, status badges |
| Heading | 20px | 600 | 1.2 | Section headings (h2) and card titles |
| Display | 28px | 600 | 1.2 | One page title (h1) per screen |
| Landing hero (landing page only) | 48px desktop, 36px under 640px | 600 | 1.15 | The landing page's h1, once |

The hero sizes are the planner's values for Tom's request for a larger hero headline (2026-11-06), shown on board 8; Tom approved the larger size, not a pixel value, so 22.1-04 may adjust them within the hero only.

Rules from the same spec: no other sizes on v4.0 screens; no all-caps, no letter-spacing tricks, no italic UI text; 600 is the only emphasis weight; compared numbers use tabular figures; reading text is at most 72 characters wide.

Not chosen: Lexend headings with Source Sans 3 body.

## 7. Shape, space and motion

*Proposed by the orchestrator, 2026-11-04 (Tom to confirm), in 22-UI-SPEC Part 1 and "Spacing Scale". Board 10 had no card for it; confirmed as proposed by the orchestrator, 2026-11-06 (technical, unchanged from 22-UI-SPEC). Restated here so the brand guide is complete.*

**Radius:** 6px for controls (buttons, inputs), 8px for cards, 999px for pills (badges). In the app look (2026-11-12) the community site's cards are 12px, its inputs and outline buttons 8px, and the chat's source chips 999px.

**Spacing scale** (multiples of 4): xs 4px, sm 8px, md 16px, lg 24px, xl 32px, 2xl 48px, 3xl 64px (Nuxt page padding only). Every control is at least 44px tall and wide.

**Elevation:** cards get a 1px `#e2e5e3` hairline and no shadow (the app look, 2026-11-12, replacing socialblue's card shadow); dialogs use socialblue's modal shadow; no other shadows.

**Motion:** 150ms ease-out for colour and opacity only; progress bars animate width at 200ms. Under `prefers-reduced-motion: reduce`, every transition is 0.01ms. No looping animation except a spinner, and a spinner is always next to text. The landing page's existing entrance animations stay subject to the same reduced-motion rule.

## 8. Imagery and icons

*Decided by Tom, 2026-11-06 (card 4): he agreed.*

### Imagery

- **Brand surfaces** (the landing page, emails, empty states, the sign-up site) use **illustrations in the brand style, with no realistic people**. Tom generates them with ChatGPT image generation, from prompts that Phase 22.1 writes: subject, the teal palette (`#0f766e`, `#134e4a`, `#042f2e`, `#5eead4`, `#ccfbf1`, the highlight `#ffc142` used sparingly, `#f4f5f4` grounds; B's blues until 2026-11-12) and style (flat, the node mark's shape language: circles joined by thin lines, rounded joins). Simple CSS shapes where they're enough.
- Emails carry no images (card 5), so this applies to the web surfaces only.
- **Demo sites keep Open Social's own demo photos.** All 37 in `localnodes_demo` and `boulder_demo` are byte-identical copies of `social_demo`'s.
- Community sites show the community's own pictures (group covers, posts). We add none.
- Screenshots of the real product are allowed on the landing page when they show a demo site, labelled "Demo" (D-16).
- **Later:** real photos from a pilot community, with their written permission.

### Icons

- **Pairing (22-UI-SPEC Part 4):** Drupal sites use the socialbase SVG sprite; the Nuxt site uses Lucide (`i-lucide-*`) through Iconify. The same meaning always uses the matching pair: success `icon-finished` / `i-lucide-circle-check`; failure `icon-warning` / `i-lucide-circle-x`; waiting `icon-in_progress` / `i-lucide-clock`; file `icon-file` / `i-lucide-file-text`; web page `icon-link` / `i-lucide-globe`; external link `icon-open_in_new` / `i-lucide-external-link`; remove `icon-close` / `i-lucide-x`.
- Style: outlined, 24px grid, the icon colour inherits the text colour. Icons next to text are hidden from screen readers; an icon-only button names its action.
- Status always carries an icon and a word, never colour alone.

## 9. Email

*Decided by Tom, 2026-11-06 (cards 5 and 6).* Today's mails are captured in `.planning/brand/canvas-inputs/email-before/`.

**What's fixed by D-11 (orchestrator brief; criterion 6 from Tom, 2026-11-04):**
- One LocalNodes template for every mail the site sends: password reset, welcome, account activated, notifications and digests, group and event invites, broadcasts, and the SIWE verification mails when Web3 is on. All of them already go through one wrapper (symfony_mailer's `email` template), so one template covers them (22.1-RESEARCH Pattern 4).
- The community's own site name, not "Open Social".
- No Open Social link, no slogan ("Create digital spaces that empower your members to share") and no "#MadeToShare" sub-slogan.
- A plain reset subject. Tom said on 2026-11-04 the reset mail looked underwhelming next to the welcome mail.
- Footer text passes 4.5:1. Today's footer `#adadad` on `#f6f6f6` is 2.08:1.

**The look (Tom: the proposal, with the matching footer):**
- White card (8px radius) on the `#f4f5f4` canvas, max 600px wide, table layout for old clients.
- Header: the community's name in Montserrat 600 at 20px, `#27272a`.
- Body: 16px `#27272a`, links in `#115e59` (7.58:1), one button in `#0f766e` with white text (5.47:1), 6px radius. The mail template reads these from the token source's `email` roles.
- Footer, 14px `#555555` on `#f3f3f3` (6.72:1).
- No images, so the mail reads the same with images off.

**Wording (`[site:name]` is the community's name):**

| Item | Before | Approved (Tom, 2026-11-06) |
|------|--------|----------------------------|
| Footer | "OPEN SOCIAL", Open Social link, slogan, "#MadeToShare", "Copyright © 2026." | "Sent by [site:name] · a community on LocalNodes" (matches the site footer, card 11) |
| Reset subject | "Replacement login information for [user:display-name] at [site:name]" (live `user.mail` config) | "Reset your password for [site:name]" |
| Welcome subject | core default per mail (captured in CANVAS-BRIEF.md) | "Welcome to [site:name]" |

**The welcome mail that gets the most care** (card 6, Tom: go with the orchestrator's pick on card 6): the **admin-created** mail (`register_admin_created`), the one an organizer-invited member or a provisioned organizer gets, because co-op and guild members mostly arrive that way. On sites with Web3 on, it carries one optional line: **"You can connect a wallet later from your account page."** Every other mail gets the same template.

## 10. Landing page

The landing page copy is `.planning/brand/LANDING.md`, approved by Tom on 2026-11-06 (card 8, he said OK) with his edits: the proposed section order; examples a housing co-op, an online guild, a land trust, a Drupal user group and a bioregional network; the header wordmark "LocalNodes"; the pan.archi tagline opening "Fund what matters" (card T); a typing search box in the dark hero band showing questions the library answers today, each with a cited answer, plus three bigger questions with "Coming" chips. Network Nations stays off the page (card 9).

The claims rule, **D-16 as revised (Tom, 2026-11-06)**: he said the rule as it stood was acting like something of a footgun, since no launch announcements had been made and the product was not public at all. So:
- **Still banned:** invented numbers or stats, testimonials, customer or community names presented as customers, and prices. Also the earlier page's false technology and licence claims: "security audited", IPFS, local LLMs, MIT, and never GPL-only.
- **Allowed:** the full product (library, shared funds, decisions) described confidently in the present tense.
- **Coming:** one small "Coming" badge marks each feature that isn't live yet. No rung wording in the prose, and no "rung" on the page.
- **Unchanged:** demo sites are labelled as demos. Licences: the Drupal distribution is GPL-2.0-or-later and the sign-up app is AGPL-3.0-or-later, so the page names both or says "open source (GPL and AGPL)" and never says everything is GPL.
- **The build check** (`scripts/check-landing-claims.mjs`) enforces the bans, each feature's badge, the licence, the demo labels and the frame word. It doesn't police sentence wording.

Was (D-16, Tom, 2026-11-05): every claim true on ship day, with treasury and decisions marked "coming" with their rung.

## 11. Accessibility bar

- **Standard:** WCAG 2.2 level AA on every screen and every email (D-09; 22-UI-SPEC Part 5).
- **Contrast:** 4.5:1 for text; 3:1 for non-text (control borders, icons that carry meaning, the checked state) and focus indicators against the surface they sit on. Large text (24px, or 18.66px at 600) may use 3:1, but the brand doesn't rely on that exception.
- **Checked by script, not by eye:** a script computes every declared pairing with the WCAG 2.2 relative-luminance formula (threshold 0.04045), compares the unrounded ratio against the threshold, and fails the build on any pairing below it (D-09; built in 22.1-05). axe-core in the Phase 22 Playwright harness checks the real pages on top.
- **Colour is never the only signal** (WCAG 1.4.1): status always has an icon and a word; links in text are underlined or otherwise marked; the amber highlight never carries meaning alone.
- **Focus** is always visible: 2px ring in the primary on light surfaces, the highlight on dark navbars and the landing page's dark band, 2px offset.
- The rest of 22-UI-SPEC Part 5 (labels, target size, keyboard, reduced motion, zoom, language) applies unchanged.

## 12. Extractable fields

Filled in 22.1-02 Task 3 (2026-11-06) from Tom's answers, from CANVAS-BRIEF.md's option B tables. Updated 2026-11-12 for the teal palette: the colour rows now hold the token source's values (section 5). The token source is the record; this table follows it.

| Field | Value | Source |
|-------|-------|--------|
| palette id | teal (the landing page's; replaced B) | Tom, 2026-11-12 |
| brand-primary | `#0f766e` | section 5 (teal, 2026-11-12) |
| brand-secondary | `#134e4a` | section 5 (teal, 2026-11-12) |
| brand-accent | `#ffc142` | CANVAS-BRIEF §3, option B |
| brand-accent-text | `#343434` | CANVAS-BRIEF §3, option B |
| brand-link | `#115e59` | section 5 (teal, 2026-11-12) |
| navbar-bg | `#333333` | CANVAS-BRIEF §3, option B |
| navbar-text | `#ffffff` | CANVAS-BRIEF §3, option B |
| navbar-active-bg | `#1f1f1f` | CANVAS-BRIEF §3, option B |
| navbar-active-text | `#f3f3f3` | CANVAS-BRIEF §3, option B |
| navbar-sec-bg | `#0e6f68` | section 5 (teal, 2026-11-12) |
| navbar-sec-text | `#f9f9f9` | CANVAS-BRIEF §3, option B |
| second-line-navbar-bg | `#042f2e` | section 5 (teal, 2026-11-12) |
| second-line-navbar-text | `#fffff1` | CANVAS-BRIEF §3, option B |
| second-line-navbar-active-bg | `#f0fdfa` | section 5 (teal, 2026-11-12) |
| second-line-navbar-active-text | `#0a3f3b` | section 5 (teal, 2026-11-12) |
| primary / primary-strong / link / tint | `#0f766e` / `#134e4a` / `#115e59` / `#f0fdfa` | section 5 (teal, 2026-11-12) |
| focus on light / focus on dark | `#0f766e` / `#ffc142` | section 5 (teal, 2026-11-12) |
| Nuxt brand scale (50..950) | `#f0fdfa` `#ccfbf1` `#99f6e4` `#5eead4` `#2dd4bf` `#14b8a6` `#0d9488` `#0f766e` `#115e59` `#134e4a` `#042f2e` | section 5 (the landing page's teal, 2026-11-12) |
| Nuxt accent scale (50..950) | `#fffbeb` `#fef3c7` `#fde68a` `#fcd34d` `#ffc142` `#f59e0b` `#d97706` `#b45309` `#92400e` `#78350f` `#451a03` | CANVAS-BRIEF §3 Nuxt scales, option B |
| Nuxt neutral scale | Tailwind zinc for now; 22.1-08 replaces it with a token-defined neutral scale | CANVAS-BRIEF §3 shared tokens |
| Nuxt light roles | `--ui-primary` brand 700 `#0f766e`; `--ui-secondary` accent 400 `#ffc142`; text `#343434`, muted `#555555`; bg `#ffffff` / muted `#f3f3f3`; border `#e6e6e6` / accented `#8a8a8a`; bg-accented `#f4f4f5` (neutral 100: the primary is 4.31:1 on Nuxt UI's default neutral 200); error `#b42318`, success `#1e6b2e`, warning `#8a5a00` | CANVAS-BRIEF §3 Nuxt roles; 2026-11-12 |
| Dark band (landing page only; replaces the full dark mode) | band `#09090b`; text `#fafaf9`; muted `#a9aeaa`; link `#5eead4`; primary button `#ccfbf1`, button text `#042f2e`; focus `#fbbf24`; answer card `#121514`, its text `#fafaf9`; raised `#1a1e1c`; lines `#2a2f2c` / `#7d847f` | section 5 (the landing page's band, 2026-11-12); Tom, 2026-11-06, card 7 |
| Shared tokens | text `#343434`, text-muted `#555555`, border-control `#8a8a8a`, divider `#e6e6e6`, surface `#ffffff`, canvas `#f3f3f3`, danger `#b42318` / `#fef3f2`, success `#1e6b2e` / `#ecfdf3`, warning `#8a5a00` / `#fffbeb` | CANVAS-BRIEF §3 shared tokens |
| radius (control / card / pill) | 6 / 8 / 999 px (orchestrator, 2026-11-06) | section 7 |
| font stack (sans / mono) | `'Montserrat', system-ui, sans-serif` / `Menlo, Monaco, Consolas, "Courier New", monospace` | section 6 |
| type scale | 16 / 14 / 20 / 28 px at 400 / 600; landing hero 48 px (36 px under 640 px) at 600 | section 6 |
| logo files | `.planning/brand/logo/localnodes-lockup.svg`, `localnodes-lockup-reversed.svg`, `localnodes-mark.svg` (source; 22.1-07 makes the shipped assets) | section 4; `logo/README.md` |
| community site header / footer | the community's name / "‹community› · a community on LocalNodes · Open source" (node mark before "LocalNodes"; "Open source" links to the code) | section 4 |
| email footer | "Sent by [site:name] · a community on LocalNodes" | section 9 |
| email subjects | reset "Reset your password for [site:name]"; welcome "Welcome to [site:name]" | section 9 |
| admin-created welcome, Web3 sites | optional line "You can connect a wallet later from your account page." | section 9 |
| assistant name | "LocalNodes LiAIson" (heard as "LocalNodes Liaison, AI"), AI label, renameable per community on Site information | section 3 |
