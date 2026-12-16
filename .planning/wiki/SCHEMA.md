# Wiki Schema

Wiki path: `/home/localnodes/.hermes/wiki` (exported as `WIKI_PATH` in the Hermes env file).
Maintained with the bundled Hermes skill `research/llm-wiki` v2.1.0.

## Domain
LocalNodes — self-hosted Network-Nation / COMMONS social-network nodes on Drupal (Open Social).
Covers: Ostrom-style commons governance, public-goods funding, regenerative crypto / greenpill,
DAO-for-commons patterns, quadratic funding, commons-transition and cooperativism theory
(P2P Foundation lineage), the Network Nations movement and pop-up villages, community onboarding,
and Drupal/Drupal-AI as it serves the above.

Out of scope: crypto trading, DeFi yield, price commentary, generic AI-coding tutorials.

## Conventions
- File names: lowercase, hyphens, no spaces (e.g. `knowledge-commons.md`)
- Raw sources are IMMUTABLE — read, never edit. Corrections go on Layer 2 pages.
- Every Layer 2 page starts with the YAML frontmatter below and cites its raw source by relative path
- Concepts go in `concepts/`, people and orgs in `entities/`, side-by-sides in `comparisons/`,
  filed answers in `queries/`
- Use `[[wikilinks]]`; minimum 2 outbound links per page. Bump `updated` on every edit.
- Every new page is added to `index.md` under its section; every action is appended to `log.md`
- Provenance markers: on pages synthesising 3+ sources, append `^[raw/articles/source-file.md]`
  to paragraphs whose claims come from one specific source

## Provenance rule (LocalNodes-specific, non-negotiable)
Wiki pages record **what a source says**, not what is true and not what we do.

- A claim drawn from a fetched source is written as that source's position:
  "The P2P Foundation wiki defines X as …", "Commons Stack describes …". Never as bare fact.
- The **only** content that may be written as a LocalNodes decision is what
  `/home/localnodes/projects/os-knowledge-garden/.hermes.md` (§ Purpose, and its other stated rules)
  says, and it is attributed in-line: "LocalNodes decided (Tommy, Slack 2026-09-11, `.hermes.md`
  Purpose): …". It lives on [[localnodes]] and in `## LocalNodes position` sections.
- A page with no `.hermes.md` backing gets **no** LocalNodes position section. Silence over invention.
- Movement/advocacy sources are `confidence: medium` at best; an org's self-description of itself is
  `confidence: medium` and tagged `self-described`.

## Frontmatter
```yaml
---
title: Page Title
created: YYYY-MM-DD
updated: YYYY-MM-DD
type: entity | concept | comparison | query | summary
tags: [from the taxonomy below]
sources: [raw/articles/source-name.md]
confidence: high | medium | low
contested: true                  # optional: unresolved contradictions on the page
contradictions: [other-page]     # optional
---
```

### raw/ frontmatter
```yaml
---
source_url: https://example.org/page
title: <page title as fetched>
ingested: YYYY-MM-DD
sha256: <hex digest of the body below the frontmatter>
fetch_note: <optional: tool used, truncation, paywall>
---
```
On re-ingest of the same URL recompute the sha256: identical → skip, different → flag drift and update.

## Tag Taxonomy
Every tag on a page must appear here. Add a tag here before using it.

- Commons theory: `commons`, `p2p-theory`, `land`
- Governance: `governance`, `dao`, `policy`
- Funding: `funding`, `public-goods`
- Organising: `cooperativism`, `platform`, `network-nations`, `pop-up-village`
- Community: `onboarding`
- Build: `drupal`, `product-implication`
- Quality: `self-described`

## Page Thresholds
- **Create a page** when an entity/concept appears in 2+ sources OR is central to one source
- **Add to an existing page** when a source mentions something already covered
- **Don't create** pages for passing mentions or out-of-domain material
- **Split** pages over ~200 lines; **archive** superseded pages to `_archive/` and drop from the index

## Entity pages
What it is; key facts and dates; its stated mission in its own words (marked `self-described`);
relationships via `[[wikilinks]]`; relevance to LocalNodes only where `.hermes.md` supports it.

## Concept pages
Definition as the source states it; current state of the debate; open questions;
related concepts via `[[wikilinks]]`.

## Comparison pages
What is compared and why; a dimensions table; synthesis marked as ours or as a source's; sources.

## Update Policy
1. Check dates — newer sources generally supersede older ones
2. Genuinely contradictory → record both positions with dates and sources
3. Mark it: `contradictions: [page-name]`, `contested: true`
4. Surface it in the next lint report

## Non-conforming legacy content
Pages inherited from the v1 seat that do not meet this schema are **never deleted** — they move to
`raw/legacy/` with a `log.md` entry naming the reason, and are re-authored as Layer 2 pages later.
