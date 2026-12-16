# Public records and ending a practice pilot

Draft wording, 2026-11-12, Job 88. Part 1 is for placement before the first vote and first practice-payment approval. Part 2 contains proposed choices for the founder, not agreed policy or member promises.

## Before you vote or approve a practice payment — F06

**Short notice — 40 words**

> The voting service makes your account ID, vote and proposal text public. Payments publish recipients and amounts on a public test network. These records cannot be erased, even if your account or site is deleted. Practice money has no value.

**What this means**

> Your account ID is the long address used to identify you to the voting and payment services. When you vote, this site sends that address, your choice and the proposal text to the public voting service, where anyone can read them. If a practice payment is sent, its recipient and amount become public on the test network, a system used for practice payments. These records are kept outside this site. We cannot erase them later, even if your account or the site is deleted. Practice money has no value and cannot be exchanged for real money. Keep private house details out of proposals.

**Tick-box label**

> I have read what becomes public and what cannot be erased.

Placement note: leave the box unchecked; acknowledging the notice does not cast a vote or approve a payment. Keep the screen's separate action button.

## When a pilot does not continue — F07 and F08

For these questions, “end date” means the end of the free period. The existing hosting rule keeps the site unchanged for 30 days afterwards, with at least seven days' written notice before removal. Usual reading permissions and export authorization still apply. An export window means time to request a copy, not a permanent download link. Stopping responses through this site does not cancel a vote on the public service.

### A. What should happen to the practice fund and unused balance?

- **1 (recommended).** Leave the practice fund and unused practice money in place, without moving or converting them when hosting ends.
- **2.** During the ending period, let the house choose a final practice payment under its usual rules, then leave any unused balance in place.

**Reason:** Practice money has no value, and ending hosting gives the host no authority to move the house's fund.

### B. What should happen to a vote still open on the end date?

- **1 (recommended).** Let votes keep their stated deadlines, and record any still open when the site is removed as unfinished in the final copy.
- **2.** Change the current arrangement to stop responses through the site at the end date, recording votes still open then as unfinished.

**Reason:** Members keep the deadline they were given, and an unfinished vote is never treated as agreement.

### C. How long should sign-in, reading and export requests remain available?

- **1 (recommended).** Keep normal member sign-in and reading, and authorized export requests, available for 30 days after the free period ends.
- **2.** Extend normal sign-in, reading and authorized export requests to 60 days, changing the current 30-day removal rule.

**Reason:** Thirty days preserves the existing promise and gives the house one clear deadline.

### D. What should the house be told about the public records that stay?

- **1 (recommended).** Tell every member that account or site deletion cannot erase public vote and payment records, and explain how to find those records after removal.
- **2.** Give every member the same permanence warning at the end of the pilot, with record-finding help only on request.

**Reason:** The house should leave knowing both what stays public and where to read it.

## Sources read

Job 88 supplies the public-record facts and unanswered F06–F08 choices. The existing ending rule is in the hub's `.planning/gtm/LAWYER-BRIEF-SEND-1112.md:60`; the open ending decision is in `.planning/gtm/package/FOUNDER-QUESTIONS-1112.md`, Q13.

The hub export and this checkout lack `repos/` and the requested installed modules. Screen wording was read on 2026-11-12 in `/home/dev/Code/localnodes/fresh3-p222/html/modules/contrib/`: its installed package references match the hub lockfile, `safe_governance` at `703dade1a1f25a09d91ab52ea7ca03a2225121c7` and `group_treasury` at `1.0.0-alpha6`.

- `safe_governance/templates/safe-governance-vote-form.html.twig`
- `safe_governance/templates/safe-governance-payment-rows.html.twig`
- `safe_governance/templates/safe-governance-signing-panel.html.twig`
- `safe_governance/modules/safe_governance_group/src/Controller/VoteController.php`
- `group_treasury/templates/group-treasury-fund.html.twig`
- `group_treasury/src/Form/TreasuryTransactionProposeForm.php`

The copy follows “How do you vote?”, “Cast your vote”, “Amount”, “Pay to” and “Who approves payments”. No source file, screen or rule was changed; no tests or runtime checks were run.
