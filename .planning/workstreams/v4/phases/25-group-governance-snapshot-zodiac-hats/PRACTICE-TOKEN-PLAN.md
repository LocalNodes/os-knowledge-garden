# Practice token plan

Written 2026-11-12 for the founder's call of 11-12: practice money is **one token we make ourselves on the test network, 1,000 into each new group fund**, so no pilot depends on finding test coins. Relayer fees stay separate (test ETH in each site's relayer, `23-PILOT-WEB3-PROVISIONING-PLAN.md` Q1). This is a plan only; nothing here is built.

**Short answer.**
- A small token contract with no owner. Its one money-making function gives **exactly 1,000, once, to any deployed contract** (a fund). Anyone may call it, so no key needs guarding, and a retry can never pay twice.
- The site's relayer calls it once the relayer knows the fund, so the member pays nothing:
  - for a sponsored fund, from the relayer's own confirmed creation record;
  - for a wallet-made fund, at voting setup, when the group is registered.
- The site keeps a durable funding record for each fund, so an outage delays the 1,000 but never loses them.
- Voting and carrying out a token payment already work end to end in safe_governance. What is missing:
  - the contract;
  - the relayer route;
  - the trigger;
  - the token row in the network settings;
  - hiding test ETH and test USDC from members;
  - the judge's switch from ETH to the practice token.
- About 6–8 engineer-days in all, smallest first (section 6). This was revised after the outside read (section 7).

## 1. The contract

**What it is.** A plain ERC-20 (OpenZeppelin `ERC20`, no other parents). It has 18 decimals and no owner, no admin, no pause and no upgrade. Its one extra function:

```solidity
mapping(address => bool) public funded;
uint256 public constant PRACTICE_AMOUNT = 1_000 ether; // 1,000 with 18 decimals

function fund(address account) external {
    require(account.code.length > 0, "not a deployed fund");
    require(!funded[account], "already funded");
    funded[account] = true;
    _mint(account, PRACTICE_AMOUNT);
}
```

**Who may mint, and how much.** Anyone may call `fund`, but each address gets 1,000 once and only if it is a deployed contract. That beats the two other choices:

| Choice | Why not |
|---|---|
| Open capped mint (anyone, up to N per call) | Anyone could top a fund up again and again. Then "1,000 to start" means nothing, and the judge's balance checks see noise. A retry by the site would also pay twice unless the site kept its own ledger. |
| Minter role held by each site's relayer | Every new site needs a role grant, so someone holds an admin key forever. One leaked relayer key could mint without limit. |
| **`fund(account)`, once per deployed contract** (chosen) | No key to guard. The contract itself makes retries safe: a second call reverts with "already funded", and anyone can check `funded(account)` first. A stranger who calls it for a fund only gives that fund its 1,000 early, which does no harm. |

The cost we accept: anyone can deploy a throwaway contract, give it 1,000, and pass them on, including into a group's fund. The contract stops a second grant to the same address. It cannot stop ordinary transfers, so **a fund may hold more than 1,000**. For a worthless test token that is harmless. The judge therefore checks `funded(safe)` and the change in balance, not an exact total.

**Why not reuse what exists.**
- The relayer already mints `MockUSDC` (`0x240b…14aa`, open mint, `config/networks.json:41`) for the ENS step.
- The Sepolia network config lists Circle's test USDC (`0x1c7D…7238`).
- Both are named USDC, which reads as dollars, and neither is ours.

**Deployed once, from a workflow.**
- A `workflow_dispatch` job in the public repo deploys it.
- It goes through the standard CREATE2 deployer (`0x4e59b44847b379578588920ca78fbf26c0b4956c`) with a fixed salt, so the address is known before the deploy and a rerun is a no-op.
- The gas comes from the practice wallet already used as `SPONSOR_RELAYER_PRIVATE_KEY_CI` (a secret: the name only, never read or printed).
- Since the token has no owner, that wallet holds no power over it afterwards.
- The job verifies the source on Blockscout and prints the address. The address then goes into config by a normal commit.

## 2. Where the 1,000 arrive

**When.** After the fund is active on chain and the relayer knows it. Funding is a separate step from the deploy, because `fund()` needs the contract to exist. Creation can finish three ways:
- sponsored (`SponsoredFundCreation::apply`);
- adoption at the predicted address (`ReceiptStatusUpdater::adoptAtPrediction`);
- a wallet deploy (`markDeployed`).

**Which funds the relayer accepts.** The relayer pays only for a Safe it can vouch for. Two cases (outside read, finding 1):
- **A sponsored fund.** This is the pilot path, where the required mode is on. The relayer itself created the fund and holds a confirmed creation record (`GET /creations/:groupUuid`). It accepts funding as soon as that record is confirmed. So pilots get their 1,000 straight after creation, before voting setup.
- **A wallet-made fund.** This is the judge's path today. The relayer first learns of it at voting setup: `SetupRunner` calls `registerGroup` (`SetupRunner.php:270`). Its 1,000 arrive after that.

Any other address is refused, so a stranger cannot spend the relayer's gas on it.

**The trigger, and a durable record.**
- No event fires when a fund becomes active (survey: only `signer_candidates` and the held hook use `invokeAll`).
- `localnodes_web3` (the product module, not the generic ones) keeps one funding record per fund in Drupal's key-value store. A new key-value collection needs no new table. The record holds: state (`waiting`, `sent`, `funded`, `refused`), attempts, the hash, the next try, and the last error.
- Two ways create it:
  - a `hook_ENTITY_TYPE_update()` on `safe_account`, when the status becomes `active` on a network with a practice token;
  - **a cron sweep** that finds active funds on such a network that have no record. That catches a missed hook, and funds made before the feature existed.
- A cron worker (a plain cron service with the lock service, **not** a Drupal queue; outside read, finding 2) moves each record forward:
  1. Read `funded(safe)` at a confirmed block. If true, the record becomes `funded`. Done.
  2. If `sent`, follow the hash through gas_sponsor's `sendStatus()`, including replacement hashes and the mined hash (`SelfHostedRelayer.php:390`). It is not resent while the outcome is unknown.
  3. Otherwise ask the relayer to send, and store the answer's hash on the record before doing anything else.
  4. On a refusal or failure, try again later with back-off (1, 5, 30 minutes, then hourly). After 24 hours the record becomes `refused` and an alert goes to the site's fee-account page, which the cron sweep keeps showing.

**Who sends it.**
- gas_sponsor gets `practiceFund(network, address)`, which calls a new relayer route, `POST /send/practice-fund {chainId, safe}`.
- The relayer:
  - accepts it only on a network flagged as a test network that has a `practiceToken` entry, and only for a Safe from the two cases above;
  - sends `fund(safe)` through its **existing capped send pipeline**, with the dedupe key `practice-fund:<chainId>:<token>:<safe>` (`queue.js:164`). A repeat request while the first is pending gets the same job and hash, so no gas is spent twice (outside read, finding 3);
  - adds one allowlist row: `(chainId, practiceToken, fund selector)`.
- The member never sees a wallet and never pays.

**Safe on retry.**
- The contract cannot pay twice. The relayer's dedupe key stops a second send. The site's record stops a resend while an outcome is unknown.
- Gas is about 70k per fund (an estimate, to be read from the first receipt). Against the roughly 11M per group setup already measured, it is small.

**When the fund is not ready.** If the relayer is empty or refuses, the fund still works. It shows 0 practice units until a later try succeeds. Nothing in creation waits for it.

## 3. What the member sees

**Words.** These come from the tour words already written (`PRACTICE-FUND-TOUR-WORDS-1112.md`):
- the fund card's tag: "Practice only — no real money";
- "Practice balance: {balance} practice units";
- "Practice payment: {amount} practice units to {recipient}";
- "Practice payment completed. No real money moved.";
- the help line: "Practice money has no real value and is only for learning this flow."

**What the code shows today.**
- `BalanceReader` shows the token's **on-chain symbol** (the registry label is only a fallback, survey 2).
- `TokenAmount::format()` gives "1,000 SYMBOL".
- The payment form's currency choice is labelled by that same symbol.

So the symbol is what members read wherever the tour words are absent, including Blockscout and the Safe app.

**Names for the founder to pick** (symbol in capitals; the name is the token's full name):

| Option | Name | Symbol | Reads as |
|---|---|---|---|
| **A (recommended)** | Practice Unit | `PRACTICE` | "1,000 PRACTICE": says practice wherever it appears, even outside our pages |
| B | Practice Unit | `UNIT` | "1,000 UNIT": short, matches "practice units" in the tour words, but alone it does not say practice |
| C | Garden Seed | `SEED` | "1,000 SEED": friendly and on theme; a reader could take it for a real community token |

None of them uses a dollar sign, "USD", "credit" or "coin".

**What members must not see beside it.**
- **Test ETH.** The payment form always lists the network's native currency first (`TreasuryPaymentBuilder::assets`). A member would see "ETH" as a choice, and the shipped name is "Ether".
- **Test USDC.** The shipped Sepolia config also lists Circle's test USDC.
- **Wording that suggests money.** For example, "Pays…" (`GovernanceUi.php:364`) and "Waiting for enough money" (`CarryOutPanel.php:285`).

On a network with a practice token, the rules are:
- **The native currency is never shown to members.** It is left out of the currency choice and the balance list (`TreasuryViewBuilder.php:572`), even when the fund holds some (outside read, finding 9). Admin pages still show it.
- **The test USDC row is replaced** by the practice token row in `localnodes_web3`'s Sepolia config.
- **Every amount line** (balance, proposal, carry-out panel, paid record) uses the practice wording from the tour words, plus the "Practice only — no real money" tag and the help line.
- **The signer-path "Propose a payment" link** (`GroupTreasuryController.php:458`) is not shown once the group's voting is set up. Its route sends the member to the voting proposal form instead (outside read, finding 8). That form is native-only and would otherwise offer test ETH.

The practice token must be identifiable for this. A third-party setting on the network config, owned by `localnodes_web3`, does it: `third_party_settings.localnodes_web3.practice_token` (outside read, finding 5).
- It has a schema.
- On save it is checked to be a token already in the network's registry, on a network flagged as a test network.
- The generic modules learn nothing new; `localnodes_web3` reads the setting and alters their output.

## 4. What already handles a token payment, and what does not

| Step | Today | Gap |
|---|---|---|
| Balance | `BalanceReader` reads every registry token (balanceOf, decimals, symbol); `SafeSnapshotService` stores it; `TokenAmount::format` prints it. | The token row in config (section 3). |
| Propose (with voting on) | safe_governance's `PaymentProposalForm` offers native and every registry token whose decimals the snapshot has read. With one asset left it shows **no currency choice**, only "Amount (‹symbol›)" (`PaymentProposalForm.php:110,135`). `TreasuryPaymentBuilder` builds `transfer(recipient, amount)` (`callWith(TRANSFER, …)`). | Leave native out on a practice network (section 3). |
| Propose (signer path, no voting) | group_treasury's `TreasuryTransactionProposeForm` is **native only** (21 D-26), and its link stays on the fund page after voting is set up. | Hide the link and redirect the route once voting is set up (section 3). Token support in this form stays out. |
| Vote | Snapshot votes on the proposal text; voting power comes from hats, not from any token. | None. The practice token gives no votes. |
| Carry out | `ExecutionPipeline::payment()` decodes an ERC-20 `transfer`, checks the fund's balance of that token, and sends through the Reality module. The relayer's module execute route does not restrict inner calls. | None. |
| Paid record | `ExecutionPipeline::transferred()` finds the token's `Transfer` log from the fund to the recipient for the exact amount in the receipt, then marks the proposal paid. `GovernanceUi` shows a 138-character transfer as a token payment. | The "Practice payment completed. No real money moved." line on a practice network (a wording todo for the tour lane). |
| The `safe_transaction` record (signer path) | No token or amount fields; a token payment shows only as `to` = token plus the encoded call (`PaymentView` decodes it). | None for pilots (signer path not used). |

**In short:** propose, vote, carry out and the paid record already work for a registry token in the voting path. They were built for test USDC (V2 vector: token transfer on Safe 1.4.1, Ethereum Sepolia). The practice token is just another registry token to that code.

## 5. The judge

The live judge is `tests/e2e-live/governance-judge.e2e.ts`. Today it funds the fund with 0.0002 test ETH from account 1 (`:486`) and pays 0.0001 ETH by picking the ETH radio (`:594`). `labels.spec.ts` is a stub-wallet check, not the judge. With the token:
1. The judge's fund is wallet-made, so the 1,000 arrive after voting setup registers the group (section 2). After setup, the harness runs cron and waits up to 5 minutes for `funded(safe)` to be true and the balance to read at least 1,000. It records `HASH practice_fund` from the site's funding record.
2. The payment step:
   - has no currency radio to pick (there is only one asset);
   - checks that the amount label reads "Amount (PRACTICE)";
   - pays 10.
3. After execution, the judge runs cron and checks:
   - the receipt's `Transfer` of 10 from the fund to account 1;
   - the site's paid record;
   - that the fund's balance **fell by exactly 10** (a change, not a total, because of the transfer note in section 1).
4. The 0.0002 test ETH step is removed: the setup and the carry-out are paid by the relayer. The judge then also proves that a fund with no test ETH works.

The judge change is test files only. It goes in after the token address is in config. Until then the judge keeps paying in ETH, and run 4 is not affected.

## 6. Build list, smallest first

| # | Piece | Where | Size |
|---|---|---|---|
| 1 | Token contract plus a Foundry test: once per address, contracts only, the second call reverts, no owner functions | new `contracts/practice-token/` in the public repo | ½ day |
| 2 | Deploy workflow (CREATE2, fixed salt, Blockscout verify, prints the address) and one deploy on Sepolia | `.github/workflows/` | ½ day |
| 3 | Config: the practice token row replaces test USDC in `localnodes_web3`'s Sepolia network, with the `practice_token` third-party setting plus its schema and validation; `practiceToken` in the relayer's `networks.json` | localnodes_web3, relayer config | ½ day |
| 4 | Relayer `POST /send/practice-fund`: testnet only, the two accepted cases, dedupe key, the capped send pipeline, allowlist row, unit and fork tests | gas-sponsor-relayer | 1–1½ days |
| 5 | gas_sponsor `practiceFund()`; `localnodes_web3` funding record (key-value), activation hook, cron sweep and worker with lock, replacement-hash following, back-off and alert; kernel tests, including a missed hook and an unknown outcome | gas_sponsor, localnodes_web3 | 1½–2 days |
| 6 | Practice display: native left out for members, every amount line in practice words, the signer-path link hidden and its route redirected once voting is set up | localnodes_web3 alters (`TreasuryViewBuilder`, `TreasuryPaymentBuilder::assets`, `GovernanceUi`, `CarryOutPanel`, `GroupTreasuryController`) | 1–1½ days |
| 7 | Words: the practice lines in place, from the tour lane | tour lane's words | ½ day |
| 8 | Judge: wait for funding after setup, pay 10 with no currency radio, check the receipt, the paid record and a change of 10 | `tests/e2e-live/governance-judge.e2e.ts` | ½–1 day |

That is about 6–8 days. Items 1–3 unblock everything else, and 4 and 5 can run in parallel.

**Stays out until real money:**
- any real stablecoin, or any token with value;
- any mint on a main network: the relayer route refuses networks not flagged as test networks, and the contract is never deployed on a main network;
- per-payment and total caps, and blocking (that is BLOCKABLE-PAYMENTS-PLAN.md);
- the signer-path form for tokens;
- an exchange or "cash out" of any kind.

The practice token never becomes the real-money asset. Real money uses a real stable asset chosen after a legal check.

## Open for the founder

- **The name and symbol:** A, B or C in section 3. A is recommended.

## 7. Outside read (Codex, one round, 2026-11-12)

The verdict was REVISE: two blockers and seven SHOULDs. Each is answered in this version:

| # | Finding | Where answered |
|---|---|---|
| 1 | BLOCKER: the relayer registry is filled only at voting setup, after funding was planned | §2: sponsored funds are funded from the relayer's creation record; wallet-made funds after registration; the judge waits after setup |
| 2 | BLOCKER: a Drupal queue item cannot hold retry state | §2: a key-value funding record, a cron worker with a lock, back-off, a sweep for missed hooks |
| 3 | Duplicate gas while a send is pending; replacement hashes | §2: relayer dedupe key and the capped pipeline; the site follows `sendStatus()` |
| 4 | Throwaway grants can be moved into a fund | §1 says so; the judge checks a change in balance |
| 5 | No field identifies the practice token | §3: a `localnodes_web3` third-party setting with schema and validation |
| 6 | Existing installs keep USDC | **Not taken**, by the repo rule: config lives in `config/install`, no `hook_update_N` for config, and every instance is redeployed fresh until launch (CLAUDE.md). Pilot sites are provisioned fresh. |
| 7 | The judge lives in `governance-judge.e2e.ts`; no radio with one asset | §5 |
| 8 | The native-only signer form stays reachable | §3, build item 6 |
| 9 | Hiding native only when empty is not enough; other money wording | §3, build item 6 |
