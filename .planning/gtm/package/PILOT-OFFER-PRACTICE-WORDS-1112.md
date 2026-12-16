**Proposal for the founder. Not approved for use.**

Read 2026-11-12. Scope follows the founder's two 2026-11-11 rulings, reproduced in the 15:22 inbox entry and the last section of the supplied hub's `25.3-TOM-ANSWERS-1112.md`: funds and decisions are included for first pilots, using practice money. This proposes wording, not invitation approval or a completed pilot run.

## Four exact replacements

**A — `.planning/gtm/PILOT-OFFER.md:21`, whole paragraph**

> The pilot includes the library, answers with source links, a house fund and group votes using practice money. The assistant advises and members decide; real money stays outside the pilot.

**B — `.planning/gtm/package/outreach/PILOT-SHEET-COOP.md:21`, whole paragraph including its heading**

> **In this pilot:** each house group can use its own fund and group votes with practice money. The assistant advises and members decide; real money stays outside the pilot.

**C — `.planning/gtm/package/outreach/PILOT-SHEET-COOP.md:38`, whole review-table row**

| Sheet statement | Approved source and limit |
|---|---|
| The assistant advises; members make the house's decisions. | `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:37` disables assistant actions; current pilot use remains UNVERIFIED. |

**D — `.planning/gtm/package/outreach/PILOT-SHEET-COOP.md:40`, whole review-table row**

| Sheet statement | Approved source and limit |
|---|---|
| The pilot includes house funds and group votes using practice money. | Fund/vote modules are wired in `html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.info.yml:8–13`; completed pilot setup and the required notice remain UNVERIFIED. |

Each replacement has two sentences. For C and D, copy only the data row; keep the existing table header. In this checkout, line 38 is the advisory-assistant row; the separate library-scope row is line 37, listed below rather than rewritten.

## What supports each sentence

The references below are files in this checkout, read today. Build summaries report implementation; their fixtures and component checks do not prove a ready hosted pilot.

- **W:** `html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.info.yml:8–13` wires the fund and voting modules.
- **N:** the same module's `config/install/safe_smart_accounts.network.ethereum_sepolia.yml:7–20` defines a test network and its native currency.
- **F:** `.planning/workstreams/v4/phases/21-real-safe-reads-balances/21-25-SUMMARY.md:12–15` reports group-fund cards and approval information; `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-15-SUMMARY.md:13–20` reports payment building and approved sending.
- **V:** `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-26-SUMMARY.md:46,61–64` reports vote-form states and fixture-based screen evidence.
- **A:** `html/modules/custom/localnodes_platform/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:37` has no assistant actions; `html/modules/custom/social_ai_indexing/config/optional/ai_agents.ai_agent.group_assistant.yml:9–10` enables document search.
- **L:** `html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php:99–107` renders source links.

| What the sentence promises | What backs it today | What does not exist yet / remains unverified |
|---|---|---|
| **A1:** The pilot includes library answers, a house fund and group votes for practice. | **L, W, F, V**; the founder's scope ruling supplies inclusion, while code/build reports supply the components. | Completed setup, practice funding and the joined pilot path: **UNVERIFIED**; no automatic starting balance or full consensus interface is promised. |
| **A2:** People decide; the assistant advises; real money is excluded. | **A** establishes read/search-only assistant tools; **N** supplies test-network configuration; the founder's ruling limits the offer. | Effective settings and the actual pilot's fund/network: **UNVERIFIED**; the scope ruling is not a runtime acceptance record. |
| **B1:** A house group can use its fund and votes with practice money. | **W, F, V, N** report/wire group funds, voting and a test network. | This house's setup, funded practice balance and successful member path: **UNVERIFIED**; no deposit, automatic grant or spending result is promised. |
| **B2:** Members retain decisions and the assistant has no authority to act; real money is excluded. | **A**, **N** and the founder's scope ruling. | Chosen-site configuration and joined operation: **UNVERIFIED**; no real-money service is offered. |
| **C1:** The assistant advises and people make decisions. | **A**; **V** reports voting screens operated by members. | Full house-consensus screens and actual member use: **UNVERIFIED** in this pass; neither is asserted by this advisory sentence. |
| **C2:** The cited configuration disables assistant actions, with pilot use explicitly unverified. | **A**, especially `actions_enabled` at line 37. | Effective configuration and a recorded pilot run: **UNVERIFIED**. |
| **D1:** Funds and group votes are included for practice. | **W, F, V** and the founder's scope ruling. | Complete pilot setup/use and full consensus tools: **UNVERIFIED**; component implementation is not invitation acceptance. |
| **D2:** Fund/vote dependencies are wired, while setup and notice completion remain unverified. | **W** directly lists the dependencies; the existing [public-record notice](FUND-ROWS-WORDING-1112.md#before-you-vote-or-approve-a-practice-payment--f06) supplies the required wording. | Notice placement, acknowledgement and delivery before first use: **UNVERIFIED**; the notice draft is not its implementation. |

## Required notice: reuse the existing copy

Use **Part 1, F06** of [FUND-ROWS-WORDING-1112.md](FUND-ROWS-WORDING-1112.md#before-you-vote-or-approve-a-practice-payment--f06), lines 5–19, unchanged: its short notice, explanation, acknowledgement label and placement instruction. That is the required notice about public vote/payment records and practice money having no value. No replacement notice is supplied here. Placement before the first vote and practice-payment approval remains **UNVERIFIED**; its approval and implementation must precede use. Part 2's pilot-ending options remain proposals, not agreed terms.

## Remaining scope conflict outside the four targets

- `.planning/gtm/package/outreach/PILOT-SHEET-COOP.md:37` — still backs “library starting scope” with a reference saying the money/governance offer is planned; it needs to reflect the included practice fund/votes if these replacements are approved.

This list is confined to scope conflicts in the two named files; it does not reopen their other terms, claims or verification work.
