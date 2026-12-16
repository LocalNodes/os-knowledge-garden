---
title: Can a consensus decision authorise a payment?
created: 2026-11-11
updated: 2026-11-11
type: query
tags: [governance, funding, cooperativism, product-implication, self-described]
sources:
  - raw/articles/ostrom-principles-2009-1111.md
  - raw/articles/maj-consensus-rules-1111.md
  - raw/articles/ash-payment-controls-1111.md
  - raw/articles/sofa-consent-governance-1111.md
  - raw/articles/sofa-absent-members-1111.md
  - raw/articles/loomio-consent-1111.md
  - raw/articles/socialcoop-expense-approval-1111.md
  - raw/articles/snapshot-space-settings-1111.md
  - raw/articles/zodiac-delay-contract-1111.md
  - raw/articles/aragon-optimistic-voting-1111.md
  - raw/articles/colony-motion-lifecycle-1111.md
  - raw/articles/colony-governance-parameters-1111.md
  - raw/articles/lido-easy-track-1111.md
  - raw/articles/consensus-stack-audit-1111.md
  - raw/archived/zw-decision-making-patterns.md
  - raw/archived/zw-treasury-patterns.md
  - raw/archived/zw-doc-delay-modifier.md
  - raw/archived/zw-doc-reality-module.md
  - raw/archived/zw-doc-roles-modifier.md
  - raw/archived/zw-doc-exit-pattern.md
confidence: medium
---

# Can a consensus decision authorise a payment?

**Yes, if the group gives that decision spending authority.** Authorising expenditure and carrying out the transfer can be separate acts without a second political vote. Our inspected implementation requires a majority vote; consensus payments are a proposed change. Recommendation: **(a) now, a bounded (b) next; reject (c)**. This is analysis for Tom, not a product ruling. Sources below were read 2026-11-11; archived Zodiac pages were reread that day.

## What Ostrom answers

In her [Nobel lecture, p. 422](https://www.nobelprize.org/uploads/2018/06/ostrom_lecture.pdf), Ostrom writes: “Most individuals affected by a resource regime are authorized to participate in making and modifying its rules.” The eight principles suggest checking **1** who belongs/what is shared; **2** locally fitting spending rules and fair contributions/benefits; **3** members' participation in setting those rules; **4** accountable monitoring; **5** proportionate sanctions; **6** accessible dispute resolution; **7** recognition of self-rule; **8** nested authority where needed. Applying these to spending is our inference. They prescribe neither unanimity nor majority, a treasurer, a cap, or a deadline. They support choosing and revising legitimate rules, not one universal payment configuration. Direct PDF fetch failed; the publisher's indexed passage was readable. ^[raw/articles/ostrom-principles-2009-1111.md]

## What groups actually document

- **Housing:** [Mary Ann Johnson co-op](https://maryannjohnsonhousingcoop.com/maj-secondary-rules/) prefers consensus, requires notice for expenditure over £500, and puts officers under members' direction. Bank-release mechanics are **UNVERIFIED** there. [ASH's financial policy §5](https://governance.ash.coop/policy_pdfs/Financial_Regulations_%26_Procedures_Policy.pdf) separately assigns invoice checks and payment to authorised signatories/treasurer. ASH is a financial-controls comparator, not evidence that every co-op uses consensus. ^[raw/articles/maj-consensus-rules-1111.md] ^[raw/articles/ash-payment-controls-1111.md]
- **Sociocracy:** [SoFA's own agreement](https://www.sociocracyforall.org/sociocracy-for-all-governance-agreement/) gives circles consent-based policy/budget authority within defined domains. Its [FAQ](https://learn.sociocracyforall.org/faq-elc/) requires hearing circle members, with an explicit absentee policy. Silence is not automatically consent; a reasoned objection concerns the circle's aim, not preference. ^[raw/articles/sofa-consent-governance-1111.md] ^[raw/articles/sofa-absent-members-1111.md]
- **Loomio practice:** [Loomio](https://www.loomio.com/docs/en/user_manual/polls/proposals/consent) describes resolving objections and recording an outcome with a responsible person. [Social.coop](https://wiki.social.coop/wiki/Submitting_an_expense) describes member budgets/Loomio discussion followed by finance approval and fiscal-host payment. Decision and disbursement are distinct; this is their custody arrangement, not our proposed one. ^[raw/articles/loomio-consent-1111.md] ^[raw/articles/socialcoop-expense-approval-1111.md]

## The closest execution patterns

The archived [[dao-governance-patterns]] library offers scoped delegation, different decision rules for different work, and small collaborative budgets. [[zodiac-standard]] is a composable library, not a certified consensus recipe. “No objection in time” is optimistic delegated authority, not proof everyone agreed.

| Tool, according to its own documentation/source | Who can stop it; window | If nobody objects |
|---|---|---|
| [Delay](https://github.com/zodiaceco/zodiac-modifier-delay/blob/main/contracts/Delay.sol) | Owner can skip queued transactions; configured cooldown. Ordinary members have no built-in veto. | Anyone can execute after cooldown, before optional expiry. No automatic transfer. |
| [Roles](https://github.com/gnosisguild/zodiac-wiki/blob/224ff2067317d4a849fd14ce7aa4921d3fae3f2e/pages/documentation/roles-modifier.mdx) | Restricts caller, destination/function/parameters and allowances. No objection clock; role revocation is administrative. | Permitted actions can execute immediately unless combined with a delay. |
| [Reality](https://github.com/gnosisguild/zodiac-wiki/blob/224ff2067317d4a849fd14ce7aa4921d3fae3f2e/pages/documentation/reality-module.mdx) | Anyone can dispute an answer with escalating bonds during resettable timeout; arbitrator resolves disputes. Not a free member veto. | Final yes plus cooldown enables the bound transaction, subject to expiry. |
| [Snapshot settings](https://github.com/snapshot-labs/snapshot-docs/blob/master/user-guides/spaces/settings.md) | Eligible voters respond during configured voting period; strategies/quorum are configurable. No universal personal veto. | Settings alone neither approve a silent proposal nor move money; execution integration must define the rule. |
| [Aragon optimistic plugin](https://github.com/aragon/optimistic-token-voting-plugin) | Holders with voting power at the snapshot block can reach configured veto ratio before proposal end; minimum duration configured. | Anyone can execute after end if veto threshold was not reached. Not automatically one-person-one-block. |
| [Colony](https://docs.colony.io/learn/governance/motions/) | Team-reputation holders stake opposition; sufficient opposition triggers voting rather than permanent veto. [Default staking window](https://docs.colony.io/learn/governance/parameters/) is 72 hours after support is fully staked. | Sufficiently backed support can be finalized/executed without opposition; unbacked proposals fail. |
| [Lido Easy Track](https://docs.lido.fi/guides/easy-track-guide/) | LDO holders reaching 0.5% of total supply reject; 72-hour wait, objections remain possible until enactment. | Anyone can enact eligible scoped motions. Money waits for that transaction. |

^[raw/articles/zodiac-delay-contract-1111.md] ^[raw/archived/zw-doc-roles-modifier.md] ^[raw/archived/zw-doc-reality-module.md] ^[raw/articles/snapshot-space-settings-1111.md] ^[raw/articles/aragon-optimistic-voting-1111.md] ^[raw/articles/colony-motion-lifecycle-1111.md] ^[raw/articles/colony-governance-parameters-1111.md] ^[raw/articles/lido-easy-track-1111.md]

The archived Exit pattern lets members redeem a share of designated assets; leaving is not vetoing a payment, and co-op housing assets cannot simply be assumed redeemable. ^[raw/archived/zw-doc-exit-pattern.md]

## What must change on our stack

[Source audit](../raw/articles/consensus-stack-audit-1111.md): `PassRule.php:87–112` and relayer `passRule.js:10–18` require closed/final scores, quorum and For > Against. `SettingsBuilder.php:89–108,153–159` requires positive quorum; `ProposalBuilder.php:54,214–222` fixes three basic choices. `ExecutionPipeline.php:305,396–448`, relayer `answer.js:90–139`, `watcher.js:120–128` and `WrongAnswerCheck.php:327–333` independently enforce/check this outcome. A Drupal-only block changes none of the underlying authority. ^[raw/articles/consensus-stack-audit-1111.md]

For (b), add an explicit rule mode rather than change all majority votes. Freeze eligible members, recipient, approved asset, amount, transaction hash, deadline and rule version at publication. Specify whether any block permanently cancels this proposal; recommend cancellation, with amendments requiring a new notice period. Notifications need an agreed minimum notice period and an outage policy. A valid zero-response result must be distinguishable from unavailable/incomplete data.

Change site forms/state/closure, Snapshot proposal/settings and signed membership validation, both evaluators, pipeline, answerer, watcher and wrong-answer check together. Define a new Reality question/template for that exact no-block rule and bind its identifier at module setup; do not silently reinterpret existing questions. Actual deployed template text is **UNVERIFIED**.

**For a block that cannot be bypassed through a direct contract call, enforce it on-chain:** a member-authenticated cancellation record/queue must gate the exact spending hash, deadline and caps at execution. Delay alone needs an adapter granting only that cancellation, not arbitrary queue control. Restrict allowed assets/recipients/calls and enforce both per-payment and aggregate budgets to prevent splitting. Remove alternate module paths around this check. Safe-owner execution/configuration also needs the agreed guard or an explicit owner-override exception; otherwise never promise an absolute veto. Oracle-template/evaluator changes alone retain oracle/dispute trust and cannot supply this hard guarantee.

Sponsor the member's block action, expose a direct signed route independent of the site, and verify cancellation receipt before claiming success. Test a single block against direct execution, deadline boundaries, immutable amounts, duplicate sends and budget splitting. This protects real pilot money, not a rare launch case. Compatible runtime sources remain a prerequisite; Job 3 found missing SSA dependencies. No deployment or transaction was tested.

## Options for a house of 10–30

Estimates are **ours**, incremental from a compatible existing voting stack plus recorded consensus; include implementation/tests/review, exclude legal advice, independent contract audit and the separate money-in/out build.

| Option | Gain | Main failure | Engineer-days |
|---|---|---|---:|
| (a) Record consensus; separate money vote always | Clear immediate path; existing checks | Duplicate participation, majority may diverge from consensus | 2–4 |
| (b) Consensus-derived delegated payments under a cap; any member may block | Less routine voting; bounded exposure | Missed notice, obstruction, bypass unless contract-enforced | 20–35 |
| (c) Same authority for any payment | One decision path | Silence can release the whole fund; scope/errors become costly | 30–50 |

Recommend (a) for the current phase and a separately reviewed (b) experiment: group-approved single dollar asset, payment/period caps and, provisionally, seven days' notice. Cap and timing require the group's agreement, not Ostrom's endorsement. A block returns spending to deliberation; no facilitator or assistant overrides it. Defer (c). Production readiness/audit cost and actual network/module compatibility remain **UNVERIFIED**; paid/concurrent-signup and coincident-failure designs remain launch-gate items dated 2026-11-11.
