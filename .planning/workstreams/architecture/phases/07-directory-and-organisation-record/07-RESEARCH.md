# Phase 7: Directory and organisation record - Research

**Researched:** 2026-11-24
**Domain:** the directory entry on paper: its form, four states, claims and credits, its link to a Group or another site, and what it shows when the group is not public. Documents only: nothing built, installed, run against a site, committed or sent.
**Confidence:** MEDIUM. File facts are firm. Every statement about what code *does* is "unverified, code reading" and none is rated HIGH. External facts are `[CITED]` from the page named. No legal conclusion is given anywhere.

Tags: `[VERIFIED: path:lines]` = opened with `Read` this session, values quoted beside it. `[printed]` = shown with `sed`, `grep`, `curl` or `python3`, not `Read`. `[CITED: url]` = a page read through a summarising fetch (only the fragments the fetch returned are quoted). `[ASSUMED]` = not checked. Short names: `CONTEXT` = this folder's `07-CONTEXT.md`; `DS` = `.planning/research/regen-1124/directory-skeleton.md`; `MOCK` = `.planning/research/regen-1124/mockup-source/regen-garden-structure.html`; `CUSTOM` = `html/modules/custom`; `OS` = `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/profiles/contrib/social`; `CORE` = `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/core`; `LHQ` = `~/Code/localnodes/lead-handoff/questions`; `REG` = `.planning/RULINGS-REGISTER.md` (last commit `ec8be86b`). The `research-plan` / `research-store` seam was not run: its cache writes land outside the one permitted output path.

<user_constraints>
## User Constraints (from CONTEXT.md)

Deviation from the template, on the lead's instruction: CONTEXT is **not copied**. It is locked and unchanged this session (read in full). The planner reads it beside this file.

### Locked decisions
D-01 form (own record, new optional module, never a Group or a topic) · D-02 the link is its own field · D-03 one owner per field · D-04 placement, no nesting, a move changes only the link · D-05 four states · D-06 claims are exactly N3's two methods, "its own" read literally · D-07 a same-site Group link is consent, not a claim · D-08 sensitive groups never Listed from public sources · D-09 credits follow N4 and N2 · D-10 upstream lists as lead list and hidden mapping only · D-11 only a public group can be linked or named · D-12 the entry's own text must not leak a group · D-13 a group that stops being public drops at once · D-14 a group on another site · D-15 no web3 dependency; "How this works" only · D-16 paper test of six groups plus web3-off · D-17 owner sort · D-18 hand-offs (a)-(e). Conflicts 1-12 in CONTEXT `<specifics>` are carried (reconciled below).

### Claude's discretion
The record's layout (entry anatomy, state diagram, claim flow, the not-public rules, the paper-test table) and the wording of member-facing labels inside the plain-words rule (W1, F13).

### Deferred (research flags, `<deferred>`; settled below)
Own domain and own site test; data protection on listing groups (names the questions, no conclusions); licences for the lead list and term mapping; other paths that could show a non-public group's name. Reviewed todos not folded: `2026-11-16-provision-pack-choice-without-directory.md`.
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research support |
|----|-------------|------------------|
| DIR-01 | Form (ARCH-01, G13) and N1-N4 as ruled | C-register rows below; ARCH-01 and ARCH-04 are closed working assumptions (`LHQ/INDEX.md`); G13 "his choice, working assumption C"; C1 (visibility rule) |
| DIR-02 | States, claims, "their team", credits, MIT credit | Claim test CL-1..CL-9; recheck semantics; credit-line gap (C5); licence section LQ-8; states are his, working assumption |
| DIR-03 | Link to a Group or another site; not-public case | C1, places list (flag 4), hosted-subdomain case (C9), same-site gap (C11) |
</phase_requirements>

## Project Constraints (from CLAUDE.md)

Read `./CLAUDE.md` this session. Directives that bite a directory design (the record states each as a rule for later build lanes; this phase builds nothing):
- **Config is module YAML.** `config/install/` and `config/optional/` are the source of truth; install-time config YAML cannot express goes in `hook_install()`. The states, kinds, reuse terms and the CL-3 denylist belong there.
- **No `hook_update_N()` for config, no `drush config:set` in `docker/entrypoint.sh`, no `drush deploy` or `config:import`, nothing in `config/sync/`.** A change to a default is made in the module and deployed fresh (no real installs exist).
- **Entrypoint is infrastructure only:** module enablement is its job, so the directory is an optional module enabled by an env switch like `WEB3_ENABLED`; the switch's name is the record's to choose, not invented here. App configuration is not an entrypoint concern.
- **Other people's code changes only by a patch in `patches/` wired in `composer.json`, with a draft issue in `patches/issues/<name>.md`.** Candidates the record may name (not plan): the "Join group" popup title (folded todo), the group reference widget's list, Views access for relationships. The new module itself is ours (`html/modules/custom`).
- **Keep a diff to what its plan says** (relevant to the lane's note edits; V9 and V10 check the paths).

## Summary

CONTEXT D-01..D-18 stand. Research adds six things the record must carry. **(1)** D-12's label formatter checks access *for the viewer*, so a verified member would see a `community` group's name on a public entry: the record needs a rule keyed to the visibility value `public`, tested as the anonymous account (C1). **(2)** "Its own domain" has a mechanical test that cuts one way: a host under a PSL PRIVATE rule (github.io) is a *shared* host and is refused; hosts the list lacks (wordpress.com, substack.com, linktr.ee, ghost.io) need an editor-kept denylist; all hosted LocalNodes sites share one registrable domain (`localnodes.xyz`, not on the list), so they prove by the organiser's setting only (CL-1..CL-9, C9). **(3)** The import's "Report a problem" form is a pattern only: it 404s unless the page is an imported page and keeps the reporter's address only in the mail (C2). **(4)** JSON:API, REST and GraphQL are off by design (two guard tests); the live paths to guard are Views relationships, the editor's group widget, revisions, search indexes, URL aliases and the "Join group" popup. **(5)** (withheld from the public copy: legal work) D-08's careful default leaves questions that are legal and so his (H4). (withheld from the public copy: legal work), and nothing in front of him asks for a legal read before the first listing: **one (c) is found, latent, not yet in front of him** (drafted below; not filed). **(6)** Licences: nothing is copied, so the notice question (LQ-8) is only live if that changes; one licence line carries a person's handle, which collides with "no people" (C5).

**Primary recommendation:** write `07-DECISION-RECORD.md` from CONTEXT with corrections C1-C21, carry CL-1..CL-9 as the claim test and LQ-1..LQ-9 as named questions, use the fixed section names in Validation Architecture so `07-checks.sh` can read it, and write no question file.

## Corrections and refinements (read before planning)

Ids `L1` and `L4` exist twice, as register rows (licence on import, 11-04; citation bar, 11-08) and as lane decisions. Write "register row L4" or "lane decision L4".

| # | CONTEXT or earlier text says | Found | Effect on the record |
|---|---|---|---|
| C1 | D-12: core's label formatter "passes the group's view check" | `EntityReferenceLabelFormatter.php:119-120` is `return $entity->access('view label', NULL, TRUE);` and `EntityAccessControlHandler.php:65-67` maps `view label` to `view` [VERIFIED, Read]. The group hook allows `public` and `community` by `"view $visibility {bundle} group"`, `members` by membership, `.module:323-338`; `manage all groups` returns neutral `:311-313` [VERIFIED]. `verified` holds `view community flexible_group group` and `view members flexible_group group`, `.install:32-40`; anonymous holds only `view public flexible_group group`, `:20-25` [VERIFIED]. No `viewLabelOperation` in the group module or Open Social [printed]. (unverified, code reading) | The check is per viewer: a verified member would see a `community` group's name on a public entry, and pages would differ by viewer. D-11 says nothing shows for `community` or `members`. **Rule:** show a link or name only if the group's `field_flexible_group_visibility` is `public`, the anonymous account may view it, and it is published (Group has a `status` field, `Group.php:61` [printed]); the link field targets the `flexible_group` bundle only (a type without the field returns neutral, so unknown types would pass). The formatter is a second defence. |
| C2 | D-06: dispute through the import's "Report a problem" pattern, `ReportProblemForm.php:27-40` | `:27-40` is the docblock ("Open to anyone who can see the page, signed in or not" `:29-30`). The form throws a 404 unless the node is an imported page `:129-132`; recipients are site managers, group managers and a host address `:401-431`; flood 5 an hour `:59-63`; honeypot `:193-202`; the reporter's address and details "exist only inside the report mail" `:47-50`; reasons `:117-124` [VERIFIED, Read]. `TakedownAccessCheck.php:16-25` is the docblock; the rule is `:46-66` [VERIFIED]. (unverified, code reading) | A pattern to copy (flood, honeypot, plain reasons), not code to reuse. A dispute needs its own record; add reasons "this is not their claim" and "take this entry down"; recipients are the directory's editors. |
| C3 | D-05 cites W15 (11-05) "hard rule" | W15's status cell: superseded for the landing page by the 11-06 rule and by W4 (11-11, "Supersedes W15"); only "demo sites are labelled demos" stands [printed]. | Quote W15 with its date; "Last checked" is lane design backed by register row L4, not W15 as an owner rule for entry text. |
| C4 | D-15 rests on W1, F13 | W1 is marked **CONFLICT in part with F14** (network names on organizer set-up screens, 11-05); the register picks neither [printed]. | No directory screen is an organizer set-up screen; say so in one line and follow W1. |
| C5 | D-10: credit page quotes each licence line "as in its LICENSE" | `DS:25` is "knowledge-commons: "MIT License … Copyright (c) 2026 jwalkingjew"" [printed]: a personal handle in a credit. N4 covers authors and hosts of works; "no people" has no recorded authority (SOURCES-SWEEP row 13). | Gap. Proposed: name the repositories and licences; show a copyright line only if something is copied (then possibly a legal duty, LQ-8, his under H4). That line never sits inside a CREDIT or CLAIM region (V7). |
| C6 | D-17: `LHQ/INDEX.md` "gets one line" | The line exists: "Also his, a (c) already in front of him elsewhere … garden first" [printed]. | Plans write nothing to `LHQ`; V10 checks it. |
| C7 | D-18 (c): `MILESTONE-ASSUMPTIONS.md:59` cites "line 296" | Also `:125` (L10) and `research/ARCHITECTURE.md:560` [printed]. The still-his sentence is REG line 301; 296 is N1's row. | Fix the lane file; note the research file. |
| C8 | Code citations | All hold; small shifts: `.install:20-25` (not `:20-24`), grants to `:61`; `.module` function `:302-342`. See table below. (unverified, code reading) | Cite the shifted ranges. |
| C9 | D-06: email only from the registrable domain of the public site | Hosted sites are `<subdomain>.localnodes.xyz`: "Subdomain (e.g., "portland" → portland.localnodes.xyz)" `.github/workflows/provision-instance.yml:20` [VERIFIED]; `xyz` is an ICANN suffix and `localnodes.xyz` is no rule in the list copy [printed]. | All hosted sites share one registrable domain owned by the host. Hosted sites prove by the organiser's setting on the public list (phase 8) only; email at `localnodes.xyz` never counts. |
| C10 | D-16 chapter; D-06 "its own" | A chapter on its network's site shares the network's registrable domain. | CL-6: one registrable domain proves one entry; a chapter without its own domain stays Listed. |
| C11 | D-07: same-site Group link is consent, not a claim | Four of six test groups (house, vendor, studio, chapter) usually have no domain, so they stay "Written by the directory" for good. | Gap, recorded. Option (D-03 forbids copying): a link "Their group page" only. Open question 1. |
| C12 | D-06: a failed recheck drops to Listed | A failed fetch can say nothing about the claim. | CL-7: Absent versus Unknown. |
| C13 | D-12 lists "the sitemap" | No sitemap module in `modules/contrib` or `composer.json` [printed]. | Binds only if added; the alias rule binds now. |
| C14 | N1 "no parent" against D-04 "never nest" | Not a conflict: a parent is the target of a "Part of" link. | One line in the record. |
| C15 | D-18 (d): matrix "Later D" | `03-CONTEXT.md:98` legend (table header `:100`): "D = on in the template … "Later" = not built" [printed]; Directory column: "Later D" for chapter, guild, giving project (`:105-107`), "Later, not listed" house, "Later, optional" vendor, "Later, opt in" studio. | Note: "on in the template" = box ticked on the gentle screen for a public group (U8), never listing without the organiser's submit. |
| C16 | D-09 reuse terms | Import fields: `field_source_license` (list_string: `not_stated`, `cc_by_4_0`, `cc_by_sa_4_0`, `cc0_1_0`, `all_rights_reserved`), `field_source_license_text` (label "Licence") [printed]; `field_source_attribution` (label "Credit") [VERIFIED `…field_source_attribution.yml:14-15`]. (unverified, code reading) | Different vocabulary. Lane reading: Open licence ~ the three CC values; Not stated = `not_stated`; Ask first ~ `all_rights_reserved`; Mixed has no import value. |
| C17 | N1-N4 register column 3 | It reads as his approval of the lead's choices 1, 3, 4 and 5. | Quote table has "his words" and "ruling" columns; never call the ruling cell his words (V1d). |
| C18 | G13 status cell; `MILESTONE-ASSUMPTIONS.md:19`; `FEATURES.md:292`; `ARCHITECTURE.md` §9.2; `DS:422` | Each lists the choice as unanswered. `closed/ARCH-01-organisation-record.md`: "Closed 2026-11-24 as a working assumption ((b) in `../INDEX.md`): option C" [printed]. | Write "his choice, working assumption C"; do not paste those cells (V4). |
| C19 | D-05 states "(b)" | `MOCK:199` Draft "Proposed after the paper test"; `MOCK:204` "The states are still your choice" [printed]. | Consistent; "his, working assumption", never "ruled". |
| C20 | D-06: "a page on the organisation's own site"; CONTEXT's link-back formats include a token in a meta tag and a `/.well-known` file | CL-5 narrows the page to the home page; CL-8 drops the token and the well-known file (N3 says "link back"). | These two are the research's **recommendation, not a ruling**: the plans may overturn or loosen them (a path page; a token) with the cost stated: each widening adds a way to claim from a shared origin (RFC 8615 §4.1). |
| C21 | CONTEXT is silent on the claim mail | Email proof needs a one-time mail to an address the claimant types. | Not "contacting a listed organisation" (D-06): claimant-initiated; send nothing else. |

### Code citations in CONTEXT (re-read this session)

| Citation | Result |
|---|---|
| `ReportProblemForm.php:27-40`; `TakedownAccessCheck.php:16-25` | hold (docblocks), logic elsewhere, see C2 (unverified, code reading) |
| `field.field.node.topic.field_source_attribution.yml:14` | holds: `label: Credit` [VERIFIED] (unverified, code reading) |
| `social_group_flexible_group.install:20-24`, `:20-58`; `.module:302-338` | shifted `:20-25`, `:20-61`; function `:302-342` [VERIFIED] (unverified, code reading) |
| `pathauto.pattern.default_group_types.yml` | holds: `pattern: 'group/[group:title]'`, `type: 'canonical_entities:group'` [printed]; `social_path_manager` is in no profile dependency and no custom file names it [printed] (unverified, code reading) |
| `EntityReferenceLabelFormatter.php:119-120`; `EntityAccessControlHandler.php:65-67` | hold [VERIFIED]; see C1 (unverified, code reading) |
| `SearchApiGroupAccess.php` | read in full; see the places list (unverified, code reading) |
| `localnodes_demo.install:85-86`; `localnodes_import.install:139`; `SiteGuide.php:25`; `OrganizerCommands.php:446`; `localnodes_platform.install:420,436-443` | hold [printed] (unverified, code reading) |
| `DS:23-25, 27, 191, 232, 355, 373-376, 395, 407, 411, 422`; `MOCK:97, 105, 175, 204, 222, 253, 258`; `03-CONTEXT.md:105-107`; v4 `REQUIREMENTS.md:143, :102`; v4 `ROADMAP.md:920-926`; `25.3-TOM-ANSWERS-1112.md:86, :108` | hold [printed]; the 25.3 file is under `/home/dev/Code/localnodes/fresh3-orca/.planning/workstreams/v4/phases/25.3-group-templates/`, not in this worktree |
| conflict 8 (no organisation-profile type) | holds: no node type or bundle of that name in `html/modules/custom`; "organization" is a profile field `localnodes_platform.install:420,436-443` [printed] (unverified, code reading) |

## Flag 1: a mechanical test for "its own domain" and "its own site"

Sources: PSL [CITED: publicsuffix.org/learn/, github.com/publicsuffix/list/wiki/Format]; rel-me [CITED: indieweb.org/rel-me, docs.joinmastodon.org/user/profile/]; RFC 8615 and RFC 9309 [CITED: rfc-editor.org]; Search Console [CITED: support.google.com/webmasters/answer/9008080].

**What the sources say.** The PSL has an `ICANN` and a `PRIVATE` section; private entries are "amendments submitted by the domain holder"; "The registered or registrable domain is the public suffix plus one additional label." Its page calls using it for validity checks "dangerous" and says DNS "should be the proper source"; the repository licence is MPL 2.0 [CITED: raw.githubusercontent.com/publicsuffix/list/main/LICENSE]. In the copy fetched 2026-11-24 (16,778 lines; markers at lines 10, 11239, 11241, 16778 [printed]) the private rules include `github.io`, `gitlab.io`, `pages.dev`, `blogspot.com`, `herokuapp.com`, `netlify.app`, `vercel.app`, `wixsite.com`, `carrd.co`, `webflow.io`, `myshopify.com`, `notion.site`, `lovable.app`, `readthedocs.io`. **Absent as rules:** `wordpress.com`, `substack.com`, `linktr.ee`, `ghost.io`, `squarespace.com`, `weebly.com`, `medium.com`, `tumblr.com`, `sites.google.com`, `facebook.com`, `x.com`, `instagram.com`, `linkedin.com`, `bsky.social`, `localnodes.xyz` [printed, exact-rule grep]. The list detects some shared hosts, not all.

**The test the record carries** (lane design, a reading of N3's "its own"; reversible: a list and a rule):

| Id | Rule |
|---|---|
| CL-1 | Main site = the one link the entry marks as its site. Normalise: lower-case, IDNA, https only, drop `www.`. A claim concerns that host only. |
| CL-2 | Registrable domain R = public suffix plus one label, from the ICANN section. A host matching any PRIVATE rule (github.io, netlify.app) is a **shared host: refused**. A naive "same registrable domain" test would accept `name.github.io` because the PRIVATE section makes it registrable; this test cuts the other way. |
| CL-3 | An editor-kept denylist (module `config/install`) refuses platforms the PSL lacks (social, link-list, blog and newsletter hosts; seeded from the absent names above). |
| CL-4 | **Email:** the address's domain equals R of the entry's main site (or is a subdomain of it). This equality makes free-mail lists a second guard only: gmail.com cannot equal a listed organisation's own site (CL-2, CL-3). Lists as inputs: `disposable-email-domains` (README "Licensed under CC0"; "We cannot guarantee all of these can still be considered disposable") [CITED: github.com/disposable-email-domains/disposable-email-domains]; `willwhite/freemail` (ISC) [CITED: github.com/willwhite/freemail]. Found by web search: legitimacy `[ASSUMED]`, nothing installed. CC0 adds no condition; ISC has a notice condition if the file is copied in. The mail goes to an address the claimant types and holds a single-use link; nothing else is sent. |
| CL-5 | **Link back:** one `<a>` or `<link>` whose `rel` includes `me` and whose resolved `href` equals the entry's canonical URL, in the initial HTML of the main site's home page (`/`, up to three redirects inside R), https, at most 1 MB, no script run, not in an iframe. Precedent: Mastodon ("at least one `a` or `link` tag with a `rel="me"` attribute", HTTPS only, "must not exceed 1 MB", "without executing JavaScript", not in an `iframe`) and IndieWeb's two-way rule (only "a group of mutually verifying pages" count). A path page (`example.com/~user/`) never proves. The entry URL is a stable id, never a group title. |
| CL-6 | One registrable domain proves at most one entry. |
| CL-7 | **Recheck** monthly (`[ASSUMED]` setting). *Present*; *Absent* (HTTP 200, parsed, no matching link); *Unknown* (robots disallow, 403, 429, challenge page, timeout, 5xx, DNS error, script-only page). Two consecutive *Absent* at least seven days apart drop the entry to Listed; *Unknown* never drops, "Last checked" stays, repeated Unknown goes to an editor. Identify the crawler and obey robots.txt: a 5xx or unreachable file means "the crawler MUST assume complete disallow"; a 4xx means it "MAY access any resources"; the rules "are not a form of access authorization" [CITED: RFC 9309 §2.3.1.4, §2.3.1.3, §1]. Honour 429 and Retry-After. An email claim has nothing to recheck: re-prove yearly or on a domain-change signal (`[ASSUMED]`: RDAP registration events). |
| CL-8 | **Not adopted:** a meta-tag token (Search Console's HTML tag), a `/.well-known/` file (RFC 8615: path "begins with the characters "/.well-known/""; §4.1 warns when "more than one entity is co-located on the same origin" [CITED]), a DNS TXT record (the only route for a Search Console Domain property [CITED]). N3 says "link back". |
| CL-9 | **Hosted LocalNodes sites (C9):** the proof is the organiser's setting on the site's public list (phase 8); the entry moves to "Has its own site". The claim stores proof type and date on the entry; the claimant's account only in the internal audit record (LQ-7). |

The recheck fetch needs SSRF guards (security table).

## Flag 2: (withheld from the public copy: legal work)

**Questions only; no legal conclusion; nothing here reads the law.** (withheld from the public copy: legal work)

| Id | Question (counsel's to answer; legal is his, H4) | Bites on |
|---|---|---|
| LQ-1 | (withheld from the public copy: a legal question) | all |
| LQ-2 | (withheld from the public copy: a legal question) | DR2; D-16 vendor |
| LQ-3 | (withheld from the public copy: a legal question) | D-08 |
| LQ-4 | (withheld from the public copy: a legal question) | D-08 |
| LQ-5 | (withheld from the public copy: a legal question) | D-06, D-09 |
| LQ-6 | (withheld from the public copy: a legal question) | D-06 removal |
| LQ-7 | (withheld from the public copy: a legal question) | DR1; CL-9 |
| LQ-8 | Licences (next section). | D-10 |
| LQ-9 | (withheld from the public copy: a legal question) | D-05, W4 |

**Verdict on D-08.** (withheld from the public copy: legal work)

**Is any of it a (c) now?** One question is a (c) in kind (withheld from the public copy: legal work) and is not yet in front of him: *whether anyone with legal training reads LQ-1..LQ-7 before a real organisation is listed publicly.* It is latent: it binds only at the first public listing, which waits on the garden-first choice anyway, and nothing public is built if he says nothing. Everything else here is the lane's design. The lane lead decides whether to file it; the plans write no file. **Draft (not filed):**

> **Directory: should a lawyer read this before we list real groups?** From the architecture lane, one decision. *The plain fact:* the directory would list real organisations from their own public pages (never members' names) and would publish plain removal wording. (withheld from the public copy: a legal question) *What you already said:* (withheld from the public copy: legal work) H4 (11-13): legal is still his. *Options:* (withheld from the public copy: legal work) *If he says nothing:* no real organisation is listed publicly and drafts stay hidden.

The record carries LQ-1..LQ-9 either way; `TODO-MAP.md` gets one line (DIR-TODO-MAP) for the chief, as phase 6 did for counsel.

## Flag 3: licences for the lead list and the hidden term mapping

Questions only (no legal conclusion). Matters only if anything is copied (D-10).

- **MIT:** "Permission is hereby granted … to any person obtaining a copy of this software and associated documentation files … to use, copy, modify, merge, publish, distribute"; condition: "The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software." [CITED: opensource.org/license/mit]. The condition speaks of copying "substantial portions"; the plan copies none (D-10). (withheld from the public copy: a legal question)
- **Toolkit folder:** MIT LICENSE ("Copyright (c) 2024 Regen Toolkit") and a README saying CC BY-SA 4.0 (`DS:27` [printed]). CC BY-SA 4.0: attribution list §3(a)(1) (creator, copyright notice, licence notice, disclaimer notice, link), met "in any reasonable manner" §3(a)(2); ShareAlike §3(b) opens "if You Share Adapted Material You produce"; Adapted Material is material "derived from or based upon" the licensed material; §4 brings sui generis database rights inside the licence [CITED: creativecommons.org/licenses/by-sa/4.0/legalcode.en]. The hidden mapping is never shared (D-10), (withheld from the public copy: a legal question). D-10's "carry the stricter notice" stands as the cautious reading.
- (withheld from the public copy: legal work)
- **Credit line collision:** C5.

## Flag 4: other paths that could show a non-public group's name (D-12)

Heading used by the record: `## Places a non-public group's name must not appear`. All rows: unverified, code reading; nothing was observed on a running site.

| Path | Finding | Rule for the record |
|---|---|---|
| JSON:API, REST, GraphQL | Not enabled by the profile: `social.info.yml` lists neither in `dependencies` or `install` [printed]. `RestApisStayOffTest.php:10-19` ("Neither localnodes_platform nor localnodes_web3 turns on REST or JSON:API") and `:28` (`private const OFF = ['rest', 'jsonapi'];`) scan two modules' `info.yml` dependencies and install or optional config; `StaysOffTest.php:35-45` lists `social_graphql`, `graphql`, `graphql_oauth` among modules that "stay off" [VERIFIED, both Read]. A directory entity type adds routes only if one of these is switched on. (unverified, code reading) | Say they are off by design and that enabling any of them needs the directory re-checked (the first test's own reason: generated write routes). `social_user_export` depends on `serialization`, which generates no routes [printed]. A live `drush pm:list` is a fix worker's check, not this phase's. |
| Views relationships | An entity-reference field gets a `standard` relationship to the target's base table automatically: `core_field_views_data()` `views.views.inc:776-809` for configurable fields and `EntityViewsData::processViewsDataForEntityReference` `:634-641` for base fields [printed]. `group_views_query_alter` (`group.module:353-378`) adds group query access only for the view's **base** table (`relationship_id` must be `none`) [printed]. So a View based on directory entries that pulls the group's title through the relationship may not be filtered by group access. (unverified, code reading) | Directory Views use the entry's own fields only; no View relationship to groups; the link renders through the CL-visibility rule (C1). |
| Search index | `SearchApiGroupAccess` returns early unless the query carries a condition group tagged `social_entity_type_group_access` (`:95-98`), looks up only `entity:group` fields (`:103-113`), bypasses everything for `manage all groups` (`:115-119`) and filters by visibility value per bundle (`:128-151`) [VERIFIED]. Our two indexes carry `entity:node` (event, post, topic) and `entity:comment` only, `search_api.index.social_posts.yml:104-114` and `...social_comments.yml:62-69` [printed]. (unverified, code reading) | Entries get their own index with a mandatory condition on state; the group-access processor is not a defence for entries; entries are in no assistant index; a name never enters an entry's index text (D-12). |
| URL alias | Open Social's pattern `group/[group:title]` ships in `social_path_manager`, which nothing here enables [printed]; Pathauto is present. | The directory's alias uses the entry id, never a group title. |
| Sitemap, feeds | No sitemap module (C13). Open Social feeds not read. | Binds if added. |
| Assistant | Group assistant draws on its own indexes (D-04). | Entries are in none. |
| "Join group" popup | The folded todo: a signed-in non-member sees a hidden group's title and stream link [printed]. Unverified by anyone but the reporting lane. | Folded here (D-12); a live check belongs to a fix worker. |
| Revision history | An entry that returns to Draft keeps its older revisions. | Revisions are never public; revision log text is staff-only. |
| Editor's group widget | An autocomplete over all groups shows non-public names to editors (and `manage all groups` bypasses). | The link field's widget offers only `public`, published `flexible_group` groups, for editors too. |
| Anonymous test | See C1. | Evaluate with the anonymous account, not the viewer. |

## Reconciliation of CONTEXT conflicts 1-12

| N | Verdict | Note |
|---|---|---|
| 1 | confirmed | `TODO-MAP.md:27` maps the provisioning todo to phase 7; the todo is about a demo-pack folder ("pack:maplestreet … only lanternrow ships") [printed]. |
| 2 | confirmed | Add: ROADMAP criterion 4 says ARCH-01 is carried "not as a lane ruling"; it is a closed working assumption (C18). `MOCK:199, :204` is his channel (H6). |
| 3 | confirmed | `research/ARCHITECTURE.md` §9 end: "A claim by a group that publishes a daoURI is one optional proof later" [printed]; dropped (N3). |
| 4 | confirmed | `DS:191, :395` both say "Onchain accounts" only as a link label; neither is adopted. |
| 5 | confirmed | SOURCES-SWEEP row 13 says the authority of constraints 1 and 5 "is not recorded" [printed]; carried as lane decisions. |
| 6 | confirmed, more places | C18. |
| 7 | confirmed | Plus `MILESTONE-ASSUMPTIONS.md:125` and `ARCHITECTURE.md:560` (C7). |
| 8 | confirmed | C8 table, last row; G8 (11-12) keeps the label unbanned. |
| 9 | confirmed, reworded | C15. |
| 10 | confirmed | `25.3-TOM-ANSWERS-1112.md:86` and his reply `:108` (he liked that groups can nest inside groups at every level) [printed]; goes to phase 8. |
| 11 | confirmed, strengthened | C1: "public" is the visibility value, tested as anonymous. |
| 12 | confirmed | v4 `REQUIREMENTS.md:143` (DAO-01), `:102` (NEST-04), `ROADMAP.md:920-926` criterion 5 [printed]; planning-text reading, so "unverified, planning-text reading". |

## Research lines this phase corrects (named in the record; the files are not edited)

- **PITFALLS:** DR1 (add CL-1..CL-9: PSL private test, hosted-site exception, one domain one entry, Unknown versus Absent, a link and not a token); DR2 (hidden draft "choice 2 is open" is now a working assumption; "a sole trader's page is personal data" is a question, LQ-2; "question for the owner" becomes the publication gate); DR3 ("credit question filed", "as files" at `:570`, `:579`: no files, D-10 sorted (b); the handle collision C5); DR4 ("design both" is done under C; what changes if he picks a Group is in D-01).
- **ARCHITECTURE §9:** "Own record versus a Group is his" worded as unanswered; the daoURI proof; `localnodes_directory` as a name (not fixed); §10's "line 296".
- **FEATURES:** `:292` unanswered wording; `:288` (consistent; cite U8); `:331` (chapter "own entry because it is a group of people": N1 allows it, listing still needs the organiser's opt-in, D-16); `:328-333` set against the phase 3 matrix (C15).
- **directory skeleton (DS):** `:191`, `:395` "Onchain accounts"; `:25` handle (C5); `:345` three public states (now four, D-05); `:422` unanswered list (the states, the draft state and the credit are sorted).
- **MILESTONE-ASSUMPTIONS** `:19`, `:59`, `:125`.

## Architectural Responsibility Map

| Capability | Primary tier | Secondary | Rationale |
|---|---|---|---|
| Entry record, states, revisions | API / Backend (Drupal entity, optional module) | Database | one revisioned entity; config in `config/install` (CLAUDE.md) |
| Public entry pages and filters | Frontend server (Drupal render) | CDN | public, cached; no per-viewer differences (C1) |
| Link-back and email proof | API / Backend (queue and mail) | — | outbound fetch needs SSRF guards |
| Recheck schedule | API / Backend (cron or queue) | — | `Unknown` handling lives here |
| PSL data, denylist, free-mail lists | Database / config | — | list data, refreshed by editors; no custom parsing |
| Entry search | Search backend (Solr via Search API) | — | own index (flag 4) |
| Remote group links | API / Backend | — | only from the other site's public list (D-14, phase 8) |

## Standard Stack

Documents only: no library is installed by this phase.

| Item | Use | Note |
|---|---|---|
| Public Suffix List | registrable domain and shared-host test | MPL 2.0 repository [CITED]; a build lane picks a parser that can tell ICANN from PRIVATE rules (`[ASSUMED]`: not every parser exposes the section; check when chosen) |
| HTML parser (build lane's) | read `rel="me"` links | never a regex over HTML |
| Drupal core mail and token pattern | single-use claim mail | no hand-built SMTP check |

**Package Legitimacy Audit:** no packages are installed; the `package-legitimacy` seam was not run. Two data repositories are named as list sources (CL-4), found by web search, so `[ASSUMED]`; a build lane runs the gate before using them. Packages removed (SLOP): none. Flagged (SUS): none.

## Don't Hand-Roll

| Problem | Don't build | Use instead | Why |
|---|---|---|---|
| Registrable domain | a regex or "last two labels" | the PSL, ICANN section for "own", PRIVATE as "shared" | `co.uk`, `github.io` |
| Link-back detection | regex over HTML | an HTML parser and URL normaliser | attributes, entities, base tags |
| Crawl etiquette | ad-hoc rules | RFC 9309 behaviour (CL-7) | 4xx versus 5xx differ |
| Free-mail and throwaway sets | a typed list | the maintained lists as inputs plus the equality rule | the equality rule makes them a second guard |
| Reports and removal | a new inbox | copy the import's pattern (C2) | flood and honeypot already designed |

**Key insight:** the cheap rules are equality rules (email domain equals the site's registrable domain; one domain proves one entry; the link equals the entry's own URL). Lists only cover what equality cannot.

## Architecture Patterns

```
public sources --> editor intake (names and handles stripped) --> DRAFT (hidden: no index, no feed, no alias)
                                   | own link + one confirming source
                                   v
                                LISTED  "Written by the directory", "Last checked"  <-- removal / dispute (any visitor)
              claim: CL-1..CL-5 (link back) or CL-4 (email)                               ^ drops here on repeated Absent (CL-7)
                                   v
                               CLAIMED "Looked after by <organisation>, their team", proof type and date
              own LocalNodes site (organiser setting on its public list, CL-9) or a site publishing the list (phase 8)
                                   v
                          HAS ITS OWN SITE (signpost)
link field (separate from state, D-02): nothing | Group here (public only, C1) | another site | group page on another site (public list only, D-14)
```

Pattern for the record: fixed section names (see Validation Architecture), one table per decision with the decision id in column 1, quotes in a separate table, one list of places, one list of named questions. Entry anatomy fields come from DS section D with the changes in C-rows.

### Anti-patterns
- Quoting a register status cell for G13 (it carries the stale word); paraphrase "his choice, working assumption C".
- A link-back test of the form "same registrable domain" without the PRIVATE refusal (CL-2).
- Rendering a linked Group's fields in the entry (D-03).
- A claim by a daoURI, a meta token, DNS or a well-known file (N3, CL-8).

## Common Pitfalls

ROADMAP names DR1-DR4 and M1 for this phase [printed]. Each maps to rows above; the record's checks are in brackets.

| Pitfall | What goes wrong | Where this research answers it |
|---|---|---|
| DR1 claim proof on shared hosts | github.io, social and link-list pages, free-mail, a lapsed domain, a link removed after the claim | CL-1..CL-9, C9, C10, C12; paper-test rows (V2, V7) |
| DR2 listing people who did not ask | sensitive groups and named people exposed; no removal route | D-08, C2 (own dispute record), LQ-2..LQ-7, the (c) draft (V12, V13) |
| DR3 licence conflict and wrong credit | one folder with two licences; a credit that names the wrong one or a person | Flag 3, C5, LQ-8; D-10 (V7, V12) |
| DR4 two sources of truth (G13) | a name stored in a Group and in an entry, drifting | D-03; C1 (the link is the only shared fact); G13 "his choice, working assumption C" (V4) |
| M1 stale entries look alive | a dormant group reads as current | "Last checked" shows the last *successful* date; CL-7 *Unknown* leaves it unchanged; "Active?" says Not known when unsure; C3 (V4 wording regions) |

## Paper-test seed (the record writes the full table under `## Paper test`; the row labels are fixed for V2)

| Group | Listed? (N1, D-08, D-11) | Claim (CL) | Link | Not-public case and gaps |
|---|---|---|---|---|
| co-op house | Listed: the co-op as an organisation, on opt-in or with its own site; the house itself never automatically | claim by link back on its own domain, or by the organiser's setting on a hosted site (CL-9) | link to a Group here (public only) or to its own site | a `community` house: nothing shown; a house with only a hosted subdomain: the setting is the proof |
| market vendor | Listed: the market yes; a vendor only if a public group of people and it opts in; a one-person stall is an unnamed "What they offer" line | claim: the market by domain; a vendor with no domain stays Listed (C11) | link to a Group here, or none | sole trader question LQ-2 |
| maker space studio | Listed: the space yes; a studio if public and opted in; classes are lines | claim: the studio shares the space's domain and cannot claim (CL-6) | link to a Group here | the studio stays "Written by the directory" |
| meetup chapter | Listed: the network yes; a chapter on its organiser's opt-in; "Inactive" with a date | claim: a chapter cannot prove through its network's domain (CL-6) and stays Listed | link to a group page on another site (third link case, D-14: only from that site's public list; phase 8 builds it) | until the list exists an editor adds the link after opening the page signed out |
| online guild | Listed: yes, linked to its site or group page | claim by domain; a guild with only a chat server or social page stays Listed (D-06, accepted) | link to its site or a group page | members-only: nothing; its fund or role tree never named in labels (W1) |
| giving project | Listed: yes; "Funded by" only from a public source | claim by domain | link to its group page | taking part in a round is a page, not an entry fact |
| web3-off | Listed: every row the same | claim: no proof uses a wallet; a daoURI is not a proof | link: none needs a wallet or a fund | "How this works" holds any chain fact; with web3 off there is nothing to disclose |

The anonymous fellowship is phase 9 (never listed unless it asks, D-08).

## Register quotes (REG, commit `ec8be86b`; pasted, with his words paraphrased)

Column 3 of the register table holds the owner's words, paraphrased here (columns counted with the id as column 1; the date is column 4, first date shown). For N1-N4 and G11, W1, F13, L1, L4 column 3 is not his words or is only an approval, so the **ruling cell (column 2)** is quoted too. Do not write "open" beside any of these ids.

| ID (date) | Column 3 (his words paraphrased, or what the cell holds) | Ruling cell (column 2) |
|---|---|---|
| N1 (11-24) | he approved the lead's choice 1 | "Something gets its own directory entry if it is a group of people, is used by several organisations, has openly licensed writing, or has no parent in the directory; otherwise it is a "what they offer" line on another entry." |
| N2 (11-24) | he approved the lead's choice 3 | "Funder is a filter ("grants they give"), with a "fund" kind only for a named pot someone else runs." |
| N3 (11-24) | he approved the lead's choice 4 | "A group proves a claim on its entry by a link back from its own site or an email from its own domain; the entry shows "their team", never a person." |
| N4 (11-24) | he approved the lead's choice 5 | "Book authors and podcast hosts are credited exactly as printed on the work, with nothing more about the person." |
| G13 (11-23) | he asked why an organization profile is a topic type, and said it seems it should be its own entity type, if not simply a Group | "An organisation is not a kind of topic: it is its own record, or a Group." Own record or a Group: his choice, working assumption C. |
| G1 (11-12) | narrow the roles so the site does not have to say who else can read; members should feel free to talk without feeling that someone can snoop | "Narrow the site-wide roles so they cannot read private groups, instead of telling members who else can read." |
| G2 (11-12) | he wants privacy treated as first-class as far as possible, and eventually everything encrypted | (see REG column 2) |
| G3 (11-12) | he asked whether visibility can be set when the decision, the document or any topic is created | (see REG column 2) |
| G6 (11-12) | he agreed with the rest of the reasoning, and liked that groups can nest inside groups at every level | "One site is one organisation or one network of like groups; a single house is a valid site; the town-wide layer is a later directory of sites." |
| G7 (11-12) | he said that was not entirely true and that the point needs a wider view | "Don't say "groups can't nest" (the Subgroup module nests them); nested groups stay parked." |
| G8 (11-12) | he asked not to rule things out | (see REG column 2) |
| G11 (11-20) | "lead (decided under the owner's 11-20 rule that leads decide and record)": a lead's rule, not his words | "A signed-out visitor never sees a members-only group's name." |
| X5 (11-12) | a group's Safe is onchain so it can take that; he asked whether migrating to other networks or communities could be supported, and was enthusiastic about panarchy | (see REG column 2) |
| W1 (11-20) | "(refused the wallet label; memory note)": no words of his | "Plain words everywhere a visitor or member reads, crypto-literate readers included: no SIWE, multisig, Sepolia, Safe or chain names in labels, buttons or headings; technical facts only in one closed "How this works" disclosure. **CONFLICT in part with F14.**" |
| W15 (11-05) | he called it a hard rule (superseded for the landing page by W4, C3) | "Every claim is true on the day a page ships; demo sites are labelled demos (D-16)." |
| F13 (11-07) | "(adopted the "birthday party" north star)": no words of his | "No member screen shows a wallet, seed phrase, gas, network or token name; amounts in dollars; the host never holds money; crypto-native members are first-class, details one click away." |
| H4 (11-13) | he asked not to be made the bottleneck | "Installs and routine publishing do not wait for him. Still his: spending, real money, stable releases, new public projects, opening sign-ups, the wording of public promises, legal, credentials." (dates 11-13, 11-20) |
| H6 (11-20) | he wants to be around for design decisions, the look and flow of things, mostly by reviewing design mockups, which seems easiest for him | (see REG column 2) |
| L1 (11-04) | "(his ruling)" | "Licence and rights on import replace the steward-picked licence list (D-25)." |
| L4 (11-08) | "(his ruling; the record gives a summary, not his words)" | "Citation bar: zero tolerance for unsupported claims, members-only leaks and misattribution; loose wording allowed up to 20%; a hedged answer passes." |
| U8 (11-12) | he said that applies to everything in general, not only to this one question | (see REG column 2) |

Register line 301, quoted whole: "Still his, not ruled: the entry states (listed, claimed, has a site, and the lead's hidden draft state); the garden before a demo network site or after; the garden's name; how a hub reads other sites (`R1124/federation-and-hubs.md`)." Register source column for the N rows: "relayed by the laptop lead (chat, 2026-11-24)".

## Owner sort for this phase (answering "is anything a (c) and not yet in front of him?")

- Entry states: (b), his, working assumption (D-05, C19). Upstream credit: (b) while nothing is copied. Sensitive kinds: (b). Garden's name: (b). Garden first: a (c) already in front of him (`MOCK:253`, register line 301, `LHQ/INDEX.md`): no file.
- **One (c) is found and is not in front of him:** a legal read of LQ-1..LQ-7 before the first public listing (Flag 2 verdict; draft there, not filed). Reason: legal is his (H4), (withheld from the public copy: legal work). Latent, tied to a gate he already holds.
- Latent too: listing sensitive groups without asking; the credit if anything is copied (legal).

## Member wording drafts (for the record's WORDING and LABELS regions; plain words; no chain words outside HOW)

Entry labels (LABELS): Name · Also known as · Kind · Listing · About · Where · Links · What they offer · Can I reuse their writing? · Active? · Last checked · Where we got this · Not yet confirmed · Looked after by · How we checked · Part of · Has groups.
Banners (member): "Written by the directory from public sources. Last checked ‹date›. Not yet looked after by this organisation." · "Looked after by ‹organisation›, their team. How we checked: a link back from their site, ‹date›." · "Something wrong, or want this taken down? Tell us." · "Inactive since ‹date›." Credit (CREDIT): "By ‹credit exactly as printed on the work›", source link (as printed), no bio, photo or handle. Web3-off (web3off): "This page works the same on every site." No wording promises a time limit (LQ-9).

## Hand-offs (labels the notes must carry; V11)

| Label | Lane file | Content |
|---|---|---|
| DIR-V4-DAO | `V4-NOTES.md` | DAO-01 (`REQUIREMENTS.md:143`), NEST-04 (`:102`), phase 33 criterion 5 (`ROADMAP.md:920-926`) would publish a members-only group's existence, against G11 and phase 1 D-12; "unverified, planning-text reading" |
| DIR-TODO-MAP | `TODO-MAP.md` | row 27 not phase 7; row 28 folded (D-12); one line for the chief: LQ-1..LQ-9 as the list for any legal read (withheld from the public copy: legal work) |
| DIR-MA-LINE | `MILESTONE-ASSUMPTIONS.md` | `:59` and `:125`: still-his is line 301 |
| DIR-03-NOTE | `phases/03-*/` | dated note beside `03-CONTEXT.md:105-107` or a sibling note in that folder (V11 accepts either: the glob is `phases/03-*/*.md`) |
| DIR-G6-PHASE8 | `MILESTONE-ASSUMPTIONS.md` | conflict 10 to phase 8 with his hub riffs; not reopened |

## Assumptions Log

| # | Claim | Section | Risk if wrong |
|---|---|---|---|
| A1 | Monthly recheck, seven-day gap, yearly email re-proof | CL-7 | tune a setting |
| A2 | RDAP gives a domain-change signal | CL-7 | drop that signal |
| A3 | (withheld from the public copy: legal work) | LQ-1 | counsel answers it |
| A4 | None: legal readings are not assumed; they are LQ-1..LQ-9 | Flags 2, 3 | — |
| A6 | The two list repositories are what they claim | CL-4 | choose others; legitimacy gate |
| A7 | Not every PSL parser exposes the PRIVATE section | Stack | pick another parser |
| A8 | The EDPB web-scraping guidelines (a law-firm summary says "Guidelines 03/2026", consultation to 30 October 2026) read as stated | LQ-4 | read the primary |
| A9 | `github.io`-only organisations staying Listed is acceptable | CL-2 | widen by a counted setting |

## Open Questions (RESOLVED)

1. **Own words for opted-in groups.** RESOLVED: 07-02 (accepted). What we know: a same-site or chapter group with no domain stays "Written by the directory" (C11). Unclear: whether that is acceptable for four of six groups. Recommendation: accept; show only "Their group page" link; record it as a gap for phase 9.
2. **Project pages on a shared host (`github.io`).** RESOLVED: 07-02 (CL-2, a setting). CL-2 refuses them (DR1's own prescription); an organisation that has only that stays Listed. Recommendation: keep; it is a setting, not a ruling.
3. **Email re-proof interval** (A1): RESOLVED: 07-02 (a setting). plans choose a default and write it as a setting.
4. **Verification mail is not "contacting a listed organisation"** (C20): RESOLVED: 07-03 (recorded). the record states it.
5. None for the owner.

## Environment Availability

Documents plus one bash script. Present [printed]: bash 5.2.21, perl 5.38.2, python3 3.12.3, git 2.43.0, curl 8.5.0, and, for a script run as `bash -c`, `grep` is `/usr/bin/grep` = GNU grep 3.11 (`type -a grep` in a child shell; the tool shell's own `grep` is ugrep 7.8.4, which is not what the script used). No service, database or network access is needed by `07-checks.sh`.

## Validation Architecture

Deliverables are documents; validation is a bash script in the phase folder, `07-checks.sh`, checking the record `07-DECISION-RECORD.md` (`REC`). **Fixed names the plans must use:** sections `## Register quotes`, `## Decisions carried` (rows `| D-01 |` ... `| D-18 |`), `## Conflicts` (rows `| 1 |` ... `| 12 |`), `## Paper test` (rows `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |`, `| web3-off |`; each row must contain "listed" or "draft" or "nothing", "claim" and "link"), `## Corrections to earlier research` (must name PITFALLS, FEATURES, ARCHITECTURE and "directory skeleton"), `## Places a non-public group's name must not appear` (must name JSON:API, REST, GraphQL, Views, search index, alias, sitemap, feeds, assistant, Join group, revision, autocomplete, anonymous), a legal section with `LQ-1` ... `LQ-9` and the sentence "no legal conclusion", and last `## Files written` (bullets of lane paths only). Markers: `<!-- WORDING:begin member -->` (at least four) and `<!-- WORDING:begin web3off -->` (each ended by `<!-- WORDING:end -->`); `<!-- HOW:begin -->` ... `<!-- HOW:end -->` for chain facts; `<!-- LABELS:begin -->` ... `:end -->`; `<!-- CREDIT:begin -->` ... `:end -->` (every line starting "By " says "as printed"); `<!-- CLAIM:begin -->` ... `:end -->` (must say "their team"). Hand-off labels (V11): `DIR-V4-DAO`, `DIR-TODO-MAP`, `DIR-MA-LINE`, `DIR-03-NOTE`, `DIR-G6-PHASE8`, each in the record and in a lane note. Write `G13` only as "his choice, working assumption C" and quote straight (not curly) quotes; V4 ignores a quoted "open" and "Open Social", "open licence" and "feel open to communicate". Every code citation names its file and says "unverified, code reading" on the same line. The record says "no question file is written". `BASE` defaults to `999ba76f`, the branch head when this research began; it moved to `8f9aedc1` during the session (a run-log commit), so plans may set `BASE` to their own start commit.

**What ran** (scratch inputs in `/tmp/claude-1001/-home-dev-orca-workspaces-fresh3-orca-architecture/2aec9bbc-08b4-4440-95f9-3955a6b7bda7/scratchpad/p7/`; nothing in the repo changed except this file):
1. The script was written in scratch, then the fenced block below was **extracted from this file** (`awk` between the `sh` fences) as the last step after every edit, checked identical to the scratch copy (`diff` empty) and run.
2. **Trial A** (`trial-good.md`) was generated from the register cells and the script's own phrases, so it cannot fail V1 by construction; it only proves the wiring: `all` silent, `selftest: caught 32 of 32` (date after today; web3-off row removed; paper-test row without "claim"; ruling date changed; ruling not quoted; still-his line dropped; N3 ruling labelled as his words; D-07 row removed; conflict 9 removed; corrections lacking FEATURES; ruled id called open; G13 called open; G13 phrase missing; ARCH-04 awaiting him; entry states called ruled; chain word in member wording; label Onchain; money word in web3-off wording; person in a credit; credit without "as printed"; a bio in a credit; code cite without its label; a rating beside code reading; path outside the lane; a legal conclusion; LQ-4 missing; JSON:API missing from the places list; V9 outside the lane; V9 register touched; V10 new question file; V11 notes lacking labels; and one *false-alarm* case: a quoted "open" must stay silent).
3. **Trial B** was built from this file's own sections (Phase Requirements, Register quotes, Corrections, Pitfalls, Paper-test seed, Flags 2-4, Hand-offs) and rebuilt after the last edit of this file plus CONTEXT's D-01..D-18 and conflict rows. First run: V2 fired on seed rows with no listed/claim/link words and V8 on seed code rows without the label (seeds fixed: the cells now say "Listed", "claim", "link"; the rows carry the label); V3 fired on DIR ids (the builder had left out Phase Requirements); V4 and V8 fire on the verbatim CONTEXT rows D-06, D-09, D-11, D-12 and conflict 11 (correct: the record amends them and adds the label, it does not paste them). With those five rows amended to one-liners (`trial-research-amended.md`): `all` silent and `selftest: caught 32 of 32` (the first run missed "N3 labelled as his words" on table-form rows; the mutation was fixed).
4. **Not scratch-only:** `V9` and `V10` read the real git tree (`git diff --name-only 999ba76f`, untracked files), the real `LHQ` folder and the real register, read-only; nothing was written. V9 was silent: the untracked files (`state.json`, this file, `06-01-PLAN.md` that appeared mid-session) are inside the lane and the v4 ledger is exempt. V10 was silent (the garden-first line is in `INDEX.md`; no new question file). `V11` ran against scratch notes in `nd/`; without them it fires on all five labels, as it should before the plans write the notes. Against the real record nothing ran: it does not exist.
5. Other: the PSL data file was downloaded with `curl` into a scratch folder and read with grep; (withheld from the public copy: legal work); the research seam was not run; nothing was committed; HEAD moved from `999ba76f` to `8f9aedc1` mid-session; no test suite of the product was run.

```sh
REC=${REC:-.planning/workstreams/architecture/phases/07-directory-and-organisation-record/07-DECISION-RECORD.md}
REG=${REG:-.planning/RULINGS-REGISTER.md}
QDIR=${QDIR:-$HOME/Code/localnodes/lead-handoff/questions}
LANE=.planning/workstreams/architecture
BASE=${BASE:-999ba76f}
TODAY=2026-11-24
IDS="N1 N2 N3 N4 G13 G1 G2 G3 G6 G7 G8 G11 X5 W1 W15 F13 H4 H6 L1 L4 U8"
cell() { grep -E "^\| *$1 *\|" "$REG" | head -1 | awk -F'|' -v c="$2" '{print $c}'; }   # c=3 ruling, 4 his words, 5 date
QUOTES=$(cat <<'EOF'
N1|he approved the lead's choice 1
N2|he approved the lead's choice 3
N3|he approved the lead's choice 4
N4|he approved the lead's choice 5
N1|Something gets its own directory entry if it is a group of people, is used by several organisations, has openly licensed writing, or has no parent in the directory
N2|Funder is a filter ("grants they give"), with a "fund" kind only for a named pot someone else runs.
N3|A group proves a claim on its entry by a link back from its own site or an email from its own domain; the entry shows "their team", never a person.
N4|Book authors and podcast hosts are credited exactly as printed on the work, with nothing more about the person.
G13|An organisation is not a kind of topic: it is its own record, or a Group.
G13|should be its own entity type, if not simply a Group
G1|narrow the roles so the site does not have to say who else can read
G2|privacy treated as first-class as far as possible, and eventually everything encrypted
G3|whether visibility can be set when the decision, the document or any topic is created
G6|liked that groups can nest inside groups at every level
G6|One site is one organisation or one network of like groups
G7|needs a wider view
G8|not to rule things out
G11|A signed-out visitor never sees a members-only group's name.
X5|enthusiastic about panarchy
W1|technical facts only in one closed "How this works" disclosure
W15|hard rule
F13|No member screen shows a wallet, seed phrase, gas, network or token name
H4|not to be made the bottleneck
H4|Still his: spending, real money, stable releases, new public projects, opening sign-ups, the wording of public promises, legal, credentials.
H6|to be around for design decisions
L1|Licence and rights on import replace the steward-picked licence list (D-25).
L4|zero tolerance for unsupported claims, members-only leaks and misattribution
U8|applies to everything in general, not only to this one question
EOF
)
STILLHIS="Still his, not ruled: the entry states (listed, claimed, has a site, and the lead's hidden draft state)"
region() { awk -v n="$1" '/<!-- WORDING:begin /{r=$3; on=(r==n); next} /<!-- WORDING:end/{on=0; next} /<!-- HOW:begin/{h=1; next} /<!-- HOW:end/{h=0; next} on&&!h{print}' "$REC"; }
rgn() { awk -v n="$1" '$0 ~ "<!-- "n":begin"{on=1; next} $0 ~ "<!-- "n":end"{on=0; next} on' "$REC"; }
sec() { sed -n "/^## $1/,/^## /p" "$REC"; }
v1() { for id in $IDS; do d=$(cell $id 5 | grep -oE '[0-9]{2}-[0-9]{2}' | head -1); [ -n "$d" ] || { echo "NO REGISTER ROW $id"; continue; }
    grep -qE "\b$id \($d\)" "$REC" || echo "V1 MISSING $id ($d)"; done
  printf '%s\n' "$QUOTES" | while IFS='|' read -r id ph; do
    { cell $id 3; cell $id 4; } | grep -qF -- "$ph" || echo "V1 SCRIPT PHRASE NOT IN REGISTER $id"
    grep -qF -- "$ph" "$REC" || echo "V1b NOT QUOTED $id: $ph"; done
  grep -qF -- "$STILLHIS" "$REG" || echo "V1 SCRIPT: still-his line not in register"
  grep -qF -- "$STILLHIS" "$REC" || echo "V1c still-his line (register line 301) not quoted"
  grep -F -- 'the entry shows "their team", never a person.' "$REC" | grep -iE 'his words' | sed 's/^/V1d N3 ruling cell labelled as his words: /'; }
v2() { s=$(sec 'Paper test')
  for g in "co-op house" "market vendor" "maker space studio" "meetup chapter" "online guild" "giving project" "web3-off"; do
    r=$(echo "$s" | grep "^| $g |"); [ -n "$r" ] || { echo "V2 MISSING row $g"; continue; }
    echo "$r" | grep -qiE 'listed|draft|nothing' || echo "V2 row $g says nothing on listed/not listed"
    echo "$r" | grep -qiE 'claim' || echo "V2 row $g says nothing on claim"
    echo "$r" | grep -qiE 'link' || echo "V2 row $g says nothing on the link"; done; }
v3() { s=$(sec 'Decisions carried'); for n in $(seq -w 1 18); do echo "$s" | grep -qE "^\| *D-$n *\|" || echo "V3 MISSING row D-$n"; done
  c=$(sec 'Conflicts'); for n in $(seq 1 12); do echo "$c" | grep -qE "^\| *$n *\|" || echo "V3 MISSING conflict $n"; done
  for r in DIR-01 DIR-02 DIR-03 DR1 DR2 DR3 DR4 ARCH-01 ARCH-04; do grep -qE "\b$r\b" "$REC" || echo "V3 MISSING $r"; done
  k=$(sec 'Corrections to earlier research'); for w in 'PITFALLS' 'FEATURES' 'ARCHITECTURE' 'directory skeleton'; do echo "$k" | grep -q "$w" || echo "V3 corrections section lacks $w"; done; }
NEG='s/["\x27]open["\x27]//gi; s/Open Social//gi; s/feel open to communicate//g; s/open licen[cs]e//gi; s/open source//gi; s/(not|never called|never) open//gi; s/open (page|pages|list|link)//gi'
v4() { perl -pe "$NEG" "$REC" | grep -nE "\b($(echo $IDS | tr ' ' '|'))\b" | grep -niE '\bopen\b' | sed 's/^/V4 ruled id beside "open": /'
  grep -qF 'his choice, working assumption C' "$REC" || echo 'V4 G13 not written "his choice, working assumption C"'
  grep -nE '\bARCH-0[14]\b' "$REC" | grep -vE 'working assumption|closed' | sed 's/^/V4 ARCH-01\/04 without "working assumption": /'
  grep -nE '\bARCH-0[14]\b' "$REC" | grep -iE 'not yet answered|waiting for him|awaiting him|still open|is open|until he answers' | sed 's/^/V4 ARCH-01\/04 called unanswered: /'
  grep -niE 'entry states|four states|hidden draft' "$REC" | grep -E '\bruled\b' | grep -viE 'not ruled|never ruled|not yet ruled|working assumption|not "ruled"|never "ruled"' | sed 's/^/V4 entry states called ruled: /'; }
v5() { { grep -noE '20[0-9]{2}-[0-9]{2}-[0-9]{2}' "$REC" | awk -F: -v t=$TODAY '$2>t{print "V5 date after today: " $0}'
  grep -noE '\((11-(2[5-9]|3[01])|12-[0-3][0-9])\)' "$REC" | sed 's/^/V5 date after today: /'; }; }
CHAIN='\b(wallet|blockchain|on-?chain|ethereum|sepolia|gnosis|gas|signature|signed with|hash|transaction|calldata|nonce|siwe|eip|multisig|token|usdc|stablecoin|dao|daouri|seed phrase)\b'
v6() { m=$(grep -c '<!-- WORDING:begin member' "$REC"); w=$(grep -c '<!-- WORDING:begin web3off' "$REC"); l=$(grep -c '<!-- LABELS:begin' "$REC")
  [ "$m" -ge 4 ] && [ "$w" -ge 1 ] && [ "$l" -ge 1 ] || echo "V6 regions missing (member $m, web3off $w, labels $l)"
  { region member; region web3off; rgn LABELS; } | grep -niE "$CHAIN" | sed 's/^/V6 chain word in member wording or label: /'
  { region member; region web3off; rgn LABELS; } | grep -nE '\b(Safe|Octant|Sepolia)\b' | sed 's/^/V6 chain name in member wording or label: /'
  { region member; region web3off; rgn LABELS; } | grep -niE 'onchain|on-chain' | sed 's/^/V6 label Onchain: /'
  region web3off | grep -niE '\b(wallet|fund|round)\b' | grep -viE 'not available' | sed 's/^/V6 web3-off wording mentions money: /'; }
v7() { { rgn CREDIT; rgn CLAIM; } | grep -nE '@[A-Za-z0-9_.]{2,}|jwalkingjew|\b(Tom|Mary|Swift)\b' | sed 's/^/V7 a person named in a claim or credit: /'
  { rgn CREDIT; rgn CLAIM; } | grep -niE '\b(bio|biography|photo|picture|handle|twitter|linkedin)\b' | grep -viE '\b(no|never|not|without|nothing|none)\b' | sed 's/^/V7 more about a person than N4 allows: /'
  rgn CREDIT | grep -E '^ *(-|\|)? *By ' | grep -v 'as printed' | sed 's/^/V7 credit example without "as printed": /'
  rgn CLAIM | grep -q 'their team' || echo 'V7 claim wording lacks "their team"'; }
v8() { for c in 'ReportProblemForm' 'TakedownAccessCheck' 'SearchApiGroupAccess' 'social_group_flexible_group' 'EntityReferenceLabelFormatter' 'EntityAccessControlHandler' 'pathauto.pattern' 'RestApisStayOffTest' 'StaysOffTest' 'core_field_views_data' 'group_views_query_alter' 'localnodes_platform.install' 'field_source_attribution'; do
    grep -n "$c" "$REC" | grep -v 'unverified, code reading' | sed "s/^/V8 $c cited without 'unverified, code reading': /"; done
  grep -nE 'code reading' "$REC" | grep -E '\bHIGH\b' | sed 's/^/V8 HIGH beside code reading: /'; }
changed() { if [ -n "${CHANGED+x}" ]; then printf '%s\n' "$CHANGED"; else git diff --name-only "$BASE"; git ls-files --others --exclude-standard; fi; }
v9() { changed | grep -v "^$LANE/" | grep -v '^\.planning/workstreams/v4/\.verification-ledger\.json$' | grep -v '^$' | sed 's/^/V9 outside the lane: /'
  changed | grep -E '^\.planning/workstreams/v4/' | grep -v 'verification-ledger' | sed 's/^/V9 v4 file touched: /'
  changed | grep -E '^\.planning/(RULINGS-REGISTER\.md|PROJECT\.md|todos/)' | sed 's/^/V9 register, project or shared todo touched: /'; }
v10() { sec 'Files written' | grep -E '^- ' | grep -vE '^- `?\.planning/workstreams/architecture/' | sed 's/^/V10 path outside the lane: /'
  ls "$QDIR"/ARCH-1[4-9]-*.md "$QDIR"/DIR-*.md "$QDIR"/*garden*.md "$QDIR"/*directory*.md 2>/dev/null | sed 's/^/V10 new owner question file: /'
  grep -q 'garden first' "$QDIR/INDEX.md" 2>/dev/null || echo "V10 INDEX.md lacks the garden-first line"
  grep -qiE 'no (new )?(owner )?question file' "$REC" || echo 'V10 record does not say no question file is written'; }
v11() { for p in DIR-V4-DAO DIR-TODO-MAP DIR-MA-LINE DIR-03-NOTE DIR-G6-PHASE8; do
    grep -q "$p" "$REC" || echo "V11 record lacks $p"
    cat "${ND:-$LANE}"/V4-NOTES.md "${ND:-$LANE}"/TODO-MAP.md "${ND:-$LANE}"/MILESTONE-ASSUMPTIONS.md "${ND:-$LANE}"/BUILD-GUIDANCE-1124.md "${ND:-$LANE}"/phases/03-*/*.md 2>/dev/null | grep -q "$p" || echo "V11 notes lack $p"; done; }
v12() { for n in 1 2 3 4 5 6 7 8 9; do grep -qE "\bLQ-$n\b" "$REC" || echo "V12 MISSING legal question LQ-$n"; done
  grep -qi 'no legal conclusion' "$REC" || echo 'V12 record does not say it gives no legal conclusion'
  grep -niE 'is (fully )?(lawful|unlawful|legal|illegal)\b|complies with|compliant with|does not apply to us|no consent is (needed|required)|we are (allowed|permitted)|safe to copy|free to copy' "$REC" | grep -viE '\bLQ-|question|whether|not a legal conclusion|no legal conclusion' | sed 's/^/V12 reads as a legal conclusion: /'; }
v13() { s=$(sec "Places a non-public group's name must not appear"); [ -n "$s" ] || { echo "V13 section missing"; return; }
  for w in 'JSON:API' 'REST' 'GraphQL' 'Views' 'search index' 'alias' 'sitemap' 'feeds' 'assistant' 'Join group' 'revision' 'autocomplete' 'anonymous'; do echo "$s" | grep -qi "$w" || echo "V13 places list lacks $w"; done; }
all() { v1; v2; v3; v4; v5; v6; v7; v8; v9; v10; v11; v12; v13; }
selftest() { base=${REC}; t=$(mktemp -d); n=0; c=0
  try() { n=$((n+1)); sed -E "$3" "$base" > "$t/r.md"; out=$(REC="$t/r.md" $2 2>&1); if [ -n "$out" ]; then c=$((c+1)); else echo "selftest MISSED: $1"; fi; }
  out=$(all 2>&1 | grep -vE '^V(9|11)'); [ -z "$out" ] || { echo "selftest: base record is not clean"; echo "$out" | head -5; }
  try "date after today" v5 '$a (2026-12-0'1')'
  try "web3-off row removed" v2 '/^\| web3-off \|/d'
  try "paper-test row without claim" v2 '/^\| online guild \|/s/[Cc]laim/x/g'
  try "ruling date changed" v1 's/N3 \(11-24\)/N3 (11-2'5')/g'
  try "ruling not quoted" v1 's/enthusiastic about panarchy/panarchy/g'
  try "still-his line dropped" v1 's/Still his, not ruled/Still his/g'
  try "D-07 row removed" v3 '/^\| *D-07 *\|/d'
  try "conflict 9 removed" v3 '/^\| *9 *\|/d'
  try "corrections lacks FEATURES" v3 '/^## Corrections/,/^## /s/FEATURES/F/g'
  try "N3 ruling labelled as his words" v1 's/^(.*N3 \(11-24\).*)$/\1 his words/'
  try "ruled id called open" v4 '$a G11 (11-20) is open'
  try "G13 called open" v4 '$a G13 stays open'
  try "G13 phrase missing" v4 's/his choice, working assumption C/his choice/g'
  try "ARCH-04 awaiting him" v4 '$a ARCH-04 is awaiting him.'
  try "entry states called ruled" v4 '$a The entry states are ruled.'
  try "chain word in member wording" v6 's/<!-- WORDING:begin member -->/&\nYour wallet pays gas./'
  try "label Onchain" v6 's/<!-- LABELS:begin -->/&\nOnchain accounts/'
  try "web3-off wording mentions a fund" v6 's/<!-- WORDING:begin web3off -->/&\nA fund can be set up./'
  try "person in a credit" v7 's/<!-- CREDIT:begin -->/&\nBy @someone/'
  try "credit without as printed" v7 's/<!-- CREDIT:begin -->/&\nBy Some Author/'
  try "bio in a credit" v7 's/<!-- CREDIT:begin -->/&\nA short bio of the host./'
  try "code cite without label" v8 's/unverified, code reading/read/g'
  try "HIGH beside code reading" v8 '$a Confidence HIGH (unverified, code reading)'
  try "path outside the lane" v10 '$a - `html/modules/custom/foo.php`'
  try "legal conclusion" v12 '$a The listing is lawful.'
  try "legal question missing" v12 '/\bLQ-4\b/d'
  try "places list lacks JSON:API" v13 '/^## Places/,/^## [^P]/s/JSON:API/J/g'
  n=$((n+1)); sed -E '$a G13 is not "open" and never "open".' "$base" > "$t/r.md"; [ -z "$(REC="$t/r.md" v4 2>&1)" ] && c=$((c+1)) || echo "selftest FALSE ALARM: quoted open"
  CHANGED='html/modules/custom/foo.php' REC="$base" v9 | grep -q . && c=$((c+1)) || echo "selftest MISSED: v9"; n=$((n+1))
  CHANGED='.planning/RULINGS-REGISTER.md' REC="$base" v9 | grep -q . && c=$((c+1)) || echo "selftest MISSED: v9 register"; n=$((n+1))
  mkdir -p "$t/q"; : > "$t/q/DIR-01-x.md"; QDIR="$t/q" REC="$base" v10 | grep -q 'new owner question file' && c=$((c+1)) || echo "selftest MISSED: v10 extra question file"; n=$((n+1))
  ND="$t" REC="$base" v11 | grep -q . && c=$((c+1)) || echo "selftest MISSED: v11"; n=$((n+1))
  echo "selftest: caught $c of $n"; rm -rf "$t"; }
if [ "${BASH_SOURCE[0]}" = "$0" ]; then case "${1:-all}" in
  selftest) selftest;; quick) v1; v2; v3; v4; v5; v6; v7;; all) all;;
  V[0-9]*|v[0-9]*) "$(echo "$1" | tr A-Z a-z)";; *) echo "usage: 07-checks.sh V1..V13|quick|all|selftest";; esac; fi
```

The plan wraps this as `bash 07-checks.sh V1..V13 | quick | all | selftest`.

### Test Framework
| Property | Value |
|----------|-------|
| Framework | bash (`grep`, `sed`, `awk`, `perl`, `git`; python only in the builders, not the script) |
| Config file | none; Wave 0 writes `07-checks.sh` |
| Quick run command | `bash 07-checks.sh quick` (V1-V7) |
| Full suite command | `bash 07-checks.sh all`, then `bash 07-checks.sh selftest` |

### Phase Requirements → Test Map
| Req ID | Behavior | Test type | Automated command | File exists? |
|--------|----------|-----------|-------------------|--------------|
| DIR-01 | D-01..D-18 carried; N1-N4 verbatim; G13 wording; ARCH statuses | doc | V1, V3, V4 | Wave 0 |
| DIR-02 | states not called ruled; claim and credit wording; no person named; legal questions named | doc | V4, V7, V12 | Wave 0 |
| DIR-03 | places list; paper test six rows plus web3-off | doc | V2, V13 | Wave 0 |
| all | member wording and labels; dates; code labels; files; notes | doc, repo | V5, V6, V8-V11 | Wave 0 |

### Sampling Rate
- **Per task commit:** `bash 07-checks.sh quick` and `V9`; **per wave merge:** `all`; **phase gate:** all silent and `selftest` catches every case, then a read-through that no tag is stronger than here.

### Wave 0 Gaps
- [ ] `07-DECISION-RECORD.md` skeleton with the fixed names and markers; `07-checks.sh` with `selftest`
- [ ] Lane notes: the five labels (V11)
- [ ] No question file, no edit to `LHQ` (V10)

## Security Domain

| ASVS category | Applies | Control |
|---|---|---|
| V4 Access Control | yes | Draft never public; editors only; group link only for `public` groups (C1) |
| V5 Input Validation | yes | URL normalisation, HTML parsed not regexed, report text escaped (the import does this, `ReportProblemForm.php:47-50`, unverified, code reading) |
| V8 Data Protection | yes | claimant audit record kept off public pages, (withheld from the public copy: a legal question) |
| V13 API | yes | JSON:API, REST, GraphQL stay off (flag 4) |
| V2, V3, V6 | no | no sign-in, session or cryptography added by this phase |

| Threat | STRIDE | Mitigation |
|---|---|---|
| Claim by a shared-host or look-alike domain | Spoofing | CL-2, CL-3, CL-4, CL-6 |
| Recheck fetch pointed at internal addresses (SSRF) | Elevation, Information disclosure | refuse private and loopback ranges, cap redirects, size and time `[ASSUMED]` standard practice |
| Non-public group's name on a public entry | Information disclosure | C1 and the places list |
| Listing people or sensitive groups who did not ask | Information disclosure | D-08; LQ-3 |
| Stale claim after a domain lapses | Spoofing | CL-7 yearly re-proof |

## Sources

### Primary
- In-repo files named in each row (opened with `Read` where tagged [VERIFIED]).
- publicsuffix.org/learn/; github.com/publicsuffix/list/wiki/Format; PSL LICENSE (MPL 2.0); PSL data file downloaded 2026-11-24.
- indieweb.org/rel-me; docs.joinmastodon.org/user/profile/; rfc-editor.org/rfc/rfc8615 (header: "Obsoletes: 5785"; no "obsoleted by" seen); rfc-editor.org/rfc/rfc9309; support.google.com/webmasters/answer/9008080.
- (withheld from the public copy: legal work); creativecommons.org/licenses/by-sa/4.0/legalcode.en; opensource.org/license/mit.

### Secondary / tertiary
- github.com/disposable-email-domains/disposable-email-domains (CC0 README), github.com/willwhite/freemail (ISC): found by web search, `[ASSUMED]` legitimacy.
- stibbe.com summary of EDPB web-scraping guidelines: `[ASSUMED]`, secondary.

## Metadata

**Confidence:** claim test MEDIUM (design plus cited precedents); data protection LOW as to answers, HIGH as to the questions named; licences MEDIUM (texts cited, application not read); places list MEDIUM, all code reading.
**Research date:** 2026-11-24 · **Valid until:** 30 days (the register and CONTEXT move daily; re-read them first).

## Files written

- `.planning/workstreams/architecture/phases/07-directory-and-organisation-record/07-RESEARCH.md`
