---
title: Zodiac
created: 2026-09-12
updated: 2026-09-12
type: entity
tags: [dao, governance, self-described]
sources: [raw/articles/zodiac-eco.md, raw/articles/zodiac.md, raw/articles/gnosis-guild.md, raw/articles/gg-zodiac-expansion-pack.md, raw/archived/zw-index.md, raw/archived/zw-documentation.md, raw/archived/zw-patterns.md, raw/archived/zw-stories-index.md]
confidence: medium
contested: true
contradictions: [gnosis-guild]
---

# Zodiac

**Source note (2026-09-12, second pass).** The canonical site is `https://www.zodiac.eco/`, now
fetched directly and filed as `raw/articles/zodiac-eco.md`. The first pass reached the same page via
`https://zodiac.wiki/`, which redirects to it, filed as `raw/articles/zodiac.md` and kept here as the
secondary source. The two raw captures differ only by a repeated logo carousel in the render — **no
textual difference**. The earlier brief's URL `https://docs.gnosisguild.org/zodiac` did not resolve.

## What the source says

Zodiac's own site (zodiac.eco, fetched 2026-09-12) describes itself in one line: "Zodiac delivers
best-in-class operational security and efficiency for Safe-based treasuries and workflows." Its
headline rotates the object — "Operate your Safe / Treasury / Protocol / Agents with confidence" —
and the closing section states "Built on Safe. Designed for real-world onchain
operations." ^[raw/articles/zodiac-eco.md]

Zodiac states the problem it is solving as three failures of plain Safe operation:

- **"Every action uses root-level access"** — "Simple actions require broad permissions with no
  guarantees about the final result or system state. Routine transactions can lead to catastrophic
  losses."
- **"Too many signers"** — "Every workflow turns into signer coordination. Even routine actions
  require multiple approvals, slowing teams down and increasing operational friction."
- **"Execution breaks across steps"** — "Multi-step workflows span multiple apps and actions with no
  reliable way to coordinate them — a sequence can fail halfway through, leaving the account in an
  unintended state."

Zodiac names its own solution "**a policy engine for Safe execution**", in three parts:

- **First-class permissions & policies** — "Replace blanket signers with clearly defined authority":
  "Define roles instead of adding more signers", "Scope what each role is allowed to do", "Delegate
  specific actions safely without expanding key exposure". The page's illustration shows roles
  Treasurer / Operator / Reviewer scoped to Transfer, Swap, Stake, Bridge and View.
- **One execution path** — "Batch actions across dapps and contracts", "Enforce ordering and
  dependencies between steps", "Treat execution as a system, not isolated approvals".
- **Enforced outcome guarantees** — "Simulate workflows before execution", "Enforce limits, caps,
  and constraints automatically", "Prevent partial, unintended, or unsafe execution". The page shows
  a `permissions.ts` snippet declaring `allowSwap({ sell: [USDC, USDT, PYUSD], buy: [...],
  sellAllowance: '100k-monthly' })`.

Three named people are quoted on the page as endorsements: **Lukas Schor** (Co-founder, Safe), who
says Zodiac "extends the power of Safe with streamlined transaction building and seamless dapp
compatibility … It makes connecting Safes to web3 apps as easy as using an EOA"; **Marcelo Ruiz de
Olano** (CEO, kpk), who says Zodiac "has been instrumental in helping kpk manage funds securely,
without taking custody of partner assets"; and **Spencer Graham** (Co-founder, Hats Protocol), who
frames it as "With smart contracts, developers can permissionlessly compose modular building blocks
together. Zodiac enables ops teams to do the same with their treasury — assembling policy,
execution, and oversight as primitives."

### Who says Zodiac is whose

This is the point the second fetch was made to settle, and it does not settle the way expected:

- **zodiac.eco does not mention [[gnosis-guild]] anywhere** — not in the main content, and not in the
  header, footer or legal lines (checked 2026-09-12 with a whole-page fetch, not just main content).
  It lists Gnosis and Gnosis Pay only as logos among fifteen users. It does not name the Zodiac
  module family either: **no Roles, Reality, Delay, Exit, Bridge, Scope or Pilot appears**, and "open
  standard" does not appear. "Roles" occurs only as a product UI label for scoped
  permissions. ^[raw/articles/zodiac-eco.md]
- **gnosisguild.org does claim Zodiac**, in the other direction and on the same date: Gnosis Guild
  lists Zodiac as one of its two projects and describes it as software that "helps onchain
  organizations operate Safes with programmable permissions, coordinated execution paths, and
  safeguards for treasury workflows". ^[raw/articles/gnosis-guild.md]
- **Gnosis Guild's own 2021-09-14 launch post** states the framing entirely absent from today's
  product site: "A composable design philosophy for DAOs, Zodiac is a collection of tools built
  according to an open standard", "Zodiac is the expansion pack for DAOs", with the standard
  "consisting of Avatars, Modules, Modifiers, and Guards" and the modules **Reality** (formerly
  SafeSnap), **Bridge**, **Exit**, **Safe Minion** and **Usul**, the **Delay** modifier and the
  **Scope** guard. It also states "Gnosis Guild is a core contributor to Zodiac and a keeper of the
  open standard." ^[raw/articles/gg-zodiac-expansion-pack.md]

So the correction runs one way only: the claim that Zodiac belongs to Gnosis Guild is supported by
Gnosis Guild's own current site and its own 2021 writing, **not** by Zodiac's canonical site, which
still never names it. The first pass's observation stands after the canonical fetch.

## Key facts and dates

- Self-reported figures on the page: **$583M total value secured**, **$13B total transacted value**,
  **6.8M transactions processed**. No as-of date is given for any of them.
- Audiences Zodiac names for itself: "Custody platforms & institutions", "Ops & treasury leads", and
  "Developers & agent systems".
- Organisations listed under "Trusted by" / "Proven in production": Safe, ENS, Railgun, Gnosis Pay,
  kpk, 1inch, Gnosis, Hats, Balancer, Lagoon, Almanak, Credit Coop, Arbitrum, Rethink, Snapshot.
- Commercial model in Zodiac's words: "Free to start", "No transaction fees, no take rate", "One
  flat subscription as you grow"; "Every plan ships the full platform".
- Developer surfaces the page names: the app at `app.zodiac.eco`, docs at `docs.zodiac.eco`, an SDK
  installed as `npm install @zodiac/sdk`, and an API at `api.zodiac.eco/v1/`. No version numbers.
- **2021-09-14** — Zodiac announced by Gnosis Guild with four tools through the Zodiac App on Gnosis
  Safe. **2022-08-11** — zodiac.wiki launched as its documentation, library and pattern language
  (see [[governance-pattern-language]]). **2026-09-12** — zodiac.wiki redirects to the product site;
  the wiki, the standard and the modules are gone from it. ^[raw/articles/gg-zodiac-expansion-pack.md]

## Zodiac standard (as documented on zodiac.wiki, archived snapshot 2026-02-17)

The documentation that settles most of the open questions above has been **recovered from the wiki's
source repo**, `gnosisguild/zodiac-wiki` @ `224ff2067317d4a849fd14ce7aa4921d3fae3f2e` (the snapshot
runs to 2026-02-17, later than this heading suggests), and filed as immutable `raw/archived/zw-*`
files. Full treatment: **[[zodiac-standard]]**.

- zodiac.wiki described Zodiac as "a collection of tools for onchain entities, built according to an
  open standard" — **EIP-5005** — whose architecture is four terms: **Avatars** (programmable accounts
  like Safe, exposing `IAvatar.sol`), **Modules** (decision logic enabled by an avatar), **Modifiers**
  (sit between module and avatar, e.g. to impose a delay), and **Guards** (pre/post-checks on each
  module transaction). ^[raw/archived/zw-documentation.md]
- It documented a named module family with operator tutorials — **Reality**, **Bridge**, **Exit**,
  **Governor**, plus a Custom-module build tutorial; the **Delay** and **Roles** modifiers; the
  **Scope** guard; and the **Pilot** browser extension — alongside third-party entries from Connext,
  UMA/Snapshot, Kleros, DAOhaus, Tellor, Seker, Kolektivo and Cardstack.
- Its FAQ stated the governance position now absent from the product site: "[[gnosis-guild]] is a core
  contributor to the Zodiac open standard. As an initial contributor, Gnosis Guild approves which
  submissions comply with the standard", intending to "over time meaningfully distribute contribution,
  governance, and ownership".
- The same wiki carried three non-technical layers: a pattern library ([[dao-governance-patterns]],
  30 patterns), a curated reading library, and a stories archive of dead projects
  ([[dao-failure-stories]], 7 stories). ^[raw/archived/zw-index.md]

## Open questions and debates

- **The archived docs answer the "are the modules gone?" question only for the past.** Every module,
  modifier and guard named above is documented in the 2026-02 snapshot and **none of them appears on
  the 2026 product site** — not Roles, Reality, Delay, Exit, Bridge, Scope or Pilot, and not the
  phrase "open standard". The archived wiki and the live site describe two different objects under one
  name; no source fetched states a transition between them.
- **Contradiction, recorded not resolved** (`contradictions: [gnosis-guild]`). The 2021–22 sources
  describe Zodiac as an open standard and public good with many stewards; the 2026 product site
  describes a proprietary subscription platform with a pricing page and no standard, no modules and
  no mention of its originator. Both are first-party. No source fetched here states a spin-out,
  rebrand, relicensing or hand-over, and none supersedes the other explicitly — the 2026 site is
  simply newer and silent.
- Zodiac's 2026 site asserts "enforced outcome guarantees" and pre-execution simulation, but gives no
  audit references and no statement of what happens when a simulated workflow diverges on-chain.
- "Agents" appear in the rotating headline and in an audience label, with no explanation of what
  agent-driven Safe execution means in Zodiac's model.
- Whether the open-source module contracts named in 2021 still exist under the current product is not
  addressed by any source fetched here; that would need `docs.zodiac.eco` or the repository.

## LocalNodes position

LocalNodes decided (Tommy, Slack 2026-09-11, `.hermes.md` Purpose): "The lineage is commons
coordination, governance and funding (Commons Stack, TEC, Giveth, Gitcoin, Greenpill, Aragon,
Colony, Moloch, Zodiac), not Web3 for its own sake."

Zodiac is recorded here as lineage. `.hermes.md` Purpose names no Zodiac dependency; the LocalNodes
smart-account primitive it does name is the Drupal module `safe_smart_accounts` on the
[[open-social]] fork — which is Safe-adjacent, but the Purpose statement does not claim any Zodiac
integration.

## Related

- [[zodiac-standard]] — the architecture, modules and operator detail as zodiac.wiki documented them
- [[dao-governance-patterns]] — the 30-pattern library that lived on the same wiki
- [[dao-failure-stories]] — the 7 project post-mortems from the same wiki
- [[gnosis-guild]] — claims Zodiac as its project; Zodiac's own site does not name it back
- [[governance-pattern-language]] — the method behind zodiac.wiki, Zodiac's former documentation home
- [[localnodes]] — the project whose stated lineage names Zodiac
- [[emergency-multisig-governance]] — the signer / emergency-powers trade-off Zodiac's "too many
  signers" and role-scoping claims speak to
- [[aragon]] — the other modular governance framework in the same lineage sentence
- [[moloch-dao]] — named by Gnosis Guild as the model for Zodiac's Exit module `rageQuit()`

## Source

`raw/articles/zodiac-eco.md` · https://www.zodiac.eco/ · fetched 2026-09-12 (primary)
`raw/articles/zodiac.md` · https://zodiac.wiki/ → https://www.zodiac.eco/ · fetched 2026-09-12 (secondary; same page)
`raw/articles/gnosis-guild.md` · https://www.gnosisguild.org/ · fetched 2026-09-12
`raw/articles/gg-zodiac-expansion-pack.md` · https://paragraph.com/@gnosis-guild-2/zodiac-the-expansion-pack-for-daos · fetched 2026-09-12

**Archived wiki (site gone; recovered from its source repo, not the web):**
`raw/archived/zw-index.md` · `raw/archived/zw-documentation.md` · `raw/archived/zw-patterns.md` ·
`raw/archived/zw-stories-index.md` — all from
https://github.com/gnosisguild/zodiac-wiki @ `224ff2067317d4a849fd14ce7aa4921d3fae3f2e` (2026-02-17) ·
ingested 2026-09-12. The full 19-file archived set is cited on [[zodiac-standard]],
[[dao-governance-patterns]] and [[dao-failure-stories]].
