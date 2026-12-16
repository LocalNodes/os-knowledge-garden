# Blockable payments plan ("passes unless a member blocks")

Written 2026-11-12; revised the same day after one outside read (section 10). Practice money only; a plan, nothing built.

Sources:
- the founder's 11-12 calls, relayed at 01:07, 02:35 and 03:25 (`ARCHIVE-25-ORCH-INBOX.md`);
- 25.3 D-20 ("small payments under a cap, blockable by any member within about seven days"; "never use the same rule for payments of any size");
- the research in hub `.planning/wiki/queries/consensus-authorised-payments.md`.

## Short answer

- **Today the code does both:** a passed money vote pays with no signer, and the fund's signers can pay with no decision at all (section 1).
- **The build that makes "any one member can block, free, and the block holds against a direct contract call" true** uses three audited Zodiac parts and two small contracts of ours:
  - **Delay** gives the notice period.
  - **Roles** (two copies) holds the caps, the period total and the asset. It checks them when a payment is carried out, not when it is queued, so a blocked payment uses up nothing.
  - **SignerGuard** (ours) is the Safe's guard. Signers may only manage signers, and may not take a gas refund. A stock ScopeGuard is not enough (section 10, finding 1).
  - **MemberGate** (ours) lets a member queue one payment or block the waiting one. It only works within the notice period.
  - Blocks are free. Anyone may hand in a member's signed block, so the site, our relayer or another member can deliver it. A member can also call MemberGate directly and pay their own gas.
- **The money vote stays a separate authority.** It trusts the Reality.eth answer and its dispute window, not the site (section 3).
- **Changing a setting is a decision.** It needs a new "settings change" proposal kind, because today's pipeline carries out payments only (section 6).
- **Estimate: 36–48 engineer-days for a practice-network build**, plus a separate contingency of about 20%. This replaces the earlier 22–30, which the outside read showed missed real work. The outside audit of our two contracts is needed before any real money and is not counted.

## 1. What the code does today

**Both.**
1. **A passed money vote pays with no signer.**
   - A payment proposal passes only on final, closed scores with quorum and more For than Against (`PassRule.php:85`). Ordinary decisions never pay.
   - The relayer answers the Reality.eth question (relayer `answer.js:90-139`).
   - After the Reality module's cooldown, the site's `ExecutionPipeline` (`ExecutionPipeline.php:396-448`) has the relayer carry out the payment through the module, and then checks the token's `Transfer` in the receipt.
2. **Signers can pay with no decision.**
   - group_treasury's "Propose a Payment" route (`group_treasury.routing.yml:59-65`) checks the treasury permission and the group's visibility (`TreasuryAccessControlHandler::accessPropose`). Nothing closes it once voting is set up.
   - On chain, the Safe's owners can always call `execTransaction` themselves.
   - The founder's 25.3 answer makes the organizer the first and only signer, so in a new group **one person can move the whole fund**.

The founder asked whether treasury signers should be unable to move money without a prior decision, or perhaps be able to up to an amount. Today they can. This plan closes that.

## 2. Two routes for money, and nothing else

The group's protocol is chosen at setup, and changing it is a decision (founder, 02:35).

| Route | Who starts it | What decides | Limit |
|---|---|---|---|
| **Money vote** (built today) | A proposer | The Snapshot vote, then the Reality.eth answer, then the module | Any amount the fund holds (D-20: a separate, labelled authority) |
| **Passes unless a member blocks** (this plan) | Any member | Nobody blocks within the notice period | Per payment up to the cap; the period total up to the group's budget; the group's asset only |
| *Option: signer allowance* | A signer | A money vote set the allowance | The allowance, refilled per period |

A signer acting alone gets nothing beyond the optional allowance. A pending block is not a promise either: once the notice period ends, a block can no longer be made (section 4).

## 3. The contracts

```
Safe (the fund)
 ├─ module: Reality module ──────────────── money-vote route (as today)
 ├─ module: Roles "spend" ◄── role member: Delay
 │            (asset, cap, period total;    ◄── module: MemberGate (queue)
 │             checked at execution)             (notice period, expiry)
 ├─ module: Roles "admin" ── role members: MemberGate (block only);
 │                            signers (member hat changes only)
 ├─ guard:  SignerGuard ── what signers may still do directly
 └─ (option) Safe AllowanceModule ── a signer allowance set by a money vote
```

Delay's avatar is the Safe and its target is Roles "spend". So a queued payment reaches the Safe only through Roles, and only when Delay runs it.

| Part | Audited, ours, or settings | What it does here |
|---|---|---|
| **Delay** (Zodiac) | Audited; settings only | Holds each payment for the notice period (`txCooldown`, suggested 7 days per D-20). It can then be carried out until `txCreatedAt + txCooldown + txExpiration` (suggested 7 more days). Anyone may call `executeNextTx` in that window. After it, an entry must be removed with `skipExpired`; nothing removes it by itself. Its owner is the Safe. MemberGate is its only module. |
| **Roles "spend"** (Zodiac Roles v2) | Audited; settings only | Enabled on the Safe. One role, whose only member is Delay. Exact scope in section 5. Because it runs at execution, a blocked or expired payment never uses up the period total (finding 7). |
| **Roles "admin"** (Zodiac Roles v2) | Audited; settings only | Enabled on the Safe. Two roles. "block": member MemberGate, may call only `Delay.setTxNonce`. "membership": members are the signers, may call only Hats `mintHat` and `transferHat` for the group's member hat, through Roles' own MultiSend unwrapper (finding 3). Neither role may move money or delegatecall. |
| **SignerGuard** | **Ours, new, about 100 lines** | The Safe's guard. An owner-signed transaction must be a plain call (no delegatecall), carry no value, and have `gasPrice`, `gasToken` and `refundReceiver` all zero. That stops the gas-refund drain (finding 1). Its target and function must also be on a short fixed list (below). It has no owner functions. Changing the guard is a settings change (section 6). |
| **MemberGate** | **Ours, new, about 250 lines (unmeasured)** | Queues and blocks, described below. |
| *AllowanceModule* (Safe) | Audited; settings only | Optional: an amount per signer per period, set only by a money vote. |

**SignerGuard's list: what signers may still do directly.**
- On the Safe: `addOwnerWithThreshold`, `removeOwner`, `swapOwner`, `changeThreshold`.
- The arbitrator backstop the watcher relies on (`watcher.js:11-15`; D-07, D-16): the Safe-owned Arbitrator's ruling call and the Reality module's `markProposalAsInvalid`, each on its one pinned address (finding 2).
- Nothing else: no transfer, no module or guard change, no Roles or Delay setter, no Hats call outside the "membership" role.

**MemberGate, exactly.**
- **Who counts as a member.** Someone who wears the group's member hat and is in good standing (`Hats.isWearerOfHat`, `isInGoodStanding`), checked live at the moment of the call. Removing someone's hat removes their power to block from then on. The site says so, and the founder is asked about it (open question 5).
- **`queue(recipient, amount, decisionRef)`**
  - Refuses a zero amount, an amount over the cap, and any asset but the group's.
  - Refuses unless the Delay queue is empty: **one payment waits at a time per fund**.
  - Refuses a member who queued within the last 24 hours (finding 7).
  - Calls `Delay.execTransactionFromModule` with the transfer, and requires it to succeed.
  - Emits `Queued(nonce, txHash, member, decisionRef)`. `decisionRef` is a label that ties the chain to the site's record. It is not proof that a site decision exists.
- **`block(nonce, txHash)`**
  - Refuses unless `nonce == Delay.txNonce()` (the head) and `Delay.txHash(nonce) == txHash`.
  - Refuses at or after `Delay.txCreatedAt(nonce) + txCooldown`, the moment execution becomes possible. Block and execute have back-to-back windows on chain, and there is no late block (finding 5).
  - Calls Roles "admin" (role "block") to run `Delay.setTxNonce(nonce + 1)`, with `shouldRevert = true`.
  - Emits `Blocked(nonce, txHash, member)`.
- **`requireEmptyQueue()`** reverts unless `queueNonce == txNonce`. It is used by settings changes (section 6).
- **Signed calls.** Each function also has a signed form, which anyone may hand in. The EIP-712 domain carries the chain id and MemberGate's address. Each action has its own type, and every argument is signed, including `decisionRef`. There is a deadline and a per-member nonce that is used up on chain. Smart-contract wallets sign through ERC-1271 (finding 10).

**Why one payment waits at a time.**
- Delay is a strict queue, and skipping payment *k* skips every payment before it.
- With one waiting, a block hits exactly the payment it names.
- One member can keep the slot busy with junk requests that others block. The 24-hour limit per member slows that. Blocking good payments again and again is part of "any one member may block", and the plan does not try to stop it.
- If pilots need more than one at a time, that is new contract code and a new audit, so it stays out.

**What "holds against a direct contract call" means.**
- Once blocked, a payment can never run, because Delay only runs `txNonce`, which is now past it.
- A member can block by calling MemberGate directly, with no site and no relayer.
- Signers cannot pay around it, not even through a gas refund (SignerGuard).
- **The money vote is the one other path.** Its module transactions do not pass through any guard in Safe 1.4.1 (`ModuleManager`). It trusts a final Reality.eth answer, which is protected by bonds, the watcher's challenges and the Safe-owned Arbitrator, not by the site. A false "yes" that survives that process can move money or change these rules. This is the oracle trust boundary of D-20's separate authority. The words must never promise that one member can block a voted payment.

## 4. Free for the member, and on time

A block is only worth something if it lands before the notice period ends (finding 6).

- **Anyone can deliver it.** A signed block is valid whoever sends it. The site's page lets a member sign once; the site, our relayer, another member, or any other relayer can then hand it in.
- **Our relayer's routes:** `POST /send/member-gate/queue` and `POST /send/member-gate/block`, with allowlist rows for MemberGate's two signed functions. It simulates first, and refuses an expired or already-used signature.
- **Blocks have their own lane.**
  - They use a second relayer key, so a stuck nonce on the main key cannot hold them up.
  - They draw on a reserved budget that no other send may spend. It is not counted against the daily or monthly caps.
  - The relayer retries, and replaces a send whose fee is too low, until the notice period ends.
- **A member can reach it without the site's service token.** A member-facing route (signed in on the site) forwards the signed block. A plain "hand in a signed block" page works without signing in, because the signature is the authority.
- **What happens in an outage.** If the relayer is down, empty or stuck, the site and the watcher alert at once. The member's direct call still works, but costs gas. On chain, a notice period cannot be extended. **The words say that a free block is delivered by our service, and that a block is final only once the chain shows it.** The site never shows "Blocked" for a block that is only signed or sent (finding 5). Whether to accept this is open question 4.

## 5. Roles "spend": the exact permission

Written as the Roles v2 calls that set it up (finding 8):
- `assignRoles(Delay, [SPEND], [true])`, and `setDefaultRole(Delay, SPEND)`.
- **No `allowTarget`** on the asset. Instead: `scopeTarget(SPEND, asset)`, then `scopeFunction(SPEND, asset, transfer.selector, condition, ExecutionOptions.None)`.
- The condition: `Matches(calldata)` over (`Pass` recipient, `And(LessThanOrEqual(cap), WithinAllowance(PERIOD_KEY))` on amount). `value` must be 0.
- The allowance `PERIOD_KEY`:
  - balance = the period total;
  - `maxRefill` = the period total;
  - refill = the period total, period = 30 days, starting at the setup block's timestamp.
- Units are the token's smallest unit; the cap is inclusive.

What the allowance does not do:
- It refills on fixed period boundaries, so it is not a rolling 30-day limit. Up to twice the period total can be paid across a boundary.
- It cannot see that several small payments add up to one big one. The period total is the limit on that.

Both are said plainly in the settings help.

## 6. Group settings, and changing them

| Setting | Where it lives on chain | Suggested start (practice network) |
|---|---|---|
| Asset | Roles "spend" target, and MemberGate | The practice token (PRACTICE-TOKEN-PLAN.md) |
| Cap per payment | Roles "spend" condition, and MemberGate | 50 practice units |
| Period total | Roles "spend" allowance | 200 practice units per 30 days |
| Notice period | Delay `txCooldown` | 7 days (D-20) |
| Expiry after notice | Delay `txExpiration` | 7 days |

- **At setup.** The organizer picks these in the existing voting-setup form. They go into the same setup transaction that already deploys the Arbitrator, the Reality module and the Hats tree. It adds:
  - Delay, two Roles proxies and MemberGate, through the Zodiac module proxy factory;
  - SignerGuard;
  - the `enableModule`, `setGuard`, role and scope calls.

  The added gas is not yet measured; it will be measured on the fork, as for GAS PER GROUP SETUP. The relayer's per-group reservation (about 11M today) is set from that measurement.
- **Changing a setting is a decision** (founder, 02:35). Every setter is owned by the Safe, and SignerGuard keeps it out of signers' reach. So the only way is a money vote whose payload is the setter call. Today's pipeline cannot do that: `ExecutionPipeline::payment()` (`ExecutionPipeline.php:577`) accepts only a native or ERC-20 `transfer` and throws on anything else (finding 4). The plan adds:
  - **a "settings change" proposal kind.** Its payload is built only from a fixed list of setter calls, and shown to voters in words;
  - **execution through the module**, with a check afterwards that reads each setting back from the chain;
  - **an empty queue for any timing change.** The batch starts with `MemberGate.requireEmptyQueue()`, so a waiting payment's notice period can never be shortened or its expiry moved. If the queue is busy, execution waits and is tried again (finding 9).
- A stricter rule, such as a change needing a house consensus round first, can be added later as a site check before the vote opens.

## 7. How it joins the house-decision record

25.3 records house decisions as consensus rounds (D-05 to D-16): a roster, agree / stand aside / block, terminal states, history kept.

**A payment request is a round with one extra property.**
- The proposer fills in the recipient, amount and reason.
- The site queues it on chain through the relayer, and stores the nonce, `txHash`, `decisionRef` and the confirmed block's timestamp on the round.
- The round's deadline is read from the chain (`txCreatedAt + txCooldown`), not from the site's clock.

**The states.** Waiting, Blocked, Paid, Expired and Failed.
- **Blocked:** set only when a confirmed `Blocked` event is seen. A block made directly on chain also closes the round.
- **Paid:** set when the execution's receipt shows the Safe's `ExecutionFromModuleSuccess` from Roles "spend" for this entry, with Delay's `txNonce` moved past it and the token `Transfer` from the fund. A `Transfer` alone is not enough (finding 12).
- **Failed:** set when execution reverts, for example when the period total is used up. The entry stays waiting until its expiry.
- **Expired:** the watcher calls `skipExpired` after the boundary.

**The watcher's new work** (finding 12; today it only finds Reality questions and challenges wrong answers).
- Find every `TransactionAdded`, `Queued` and `Blocked`, including ones made directly on chain.
- Carry out a payment when its notice ends, through a new allowlist row for `Delay.executeNextTx`; and call `skipExpired` when an entry expires.
- Keep its place durably and catch up after downtime.
- Wait for confirmations, and handle reorgs.

**D-20's wall.**
- No ordinary consensus round can reach the payment pipeline. Only this new kind of round can, and only through MemberGate's caps.
- A test proves that an ordinary round never queues anything.

**Members on chain and on the site** (finding 3).
- Setup today mints member hats only to the Safe's owners (`SetupPlanner.php:237`). `SignerSync` moves the proposer role; it does not keep the roster and the member hats equal.
- The plan adds a roster-to-hat reconciler:
  - When someone joins the roster with a linked wallet, the site proposes a member-hat mint through the "membership" role.
  - When they leave, it proposes the hat's removal.
  - When they change wallet, it proposes a hat transfer.
  - A cron pass compares the roster with the hats and shows any gap to the organizer.
- The signers carry these out, because the "membership" role lets them do exactly this and nothing more. That means signers can add or remove members on chain (open question 6).

## 8. The judge on the test network

A new live step after the existing judge's payment, all in practice tokens:
1. A member requests a payment of 10. The site queues it, and the chain shows `Queued` with the site's `decisionRef`.
2. A second member blocks it through the site. The chain shows `Blocked`, `executeNextTx` reverts, and the round says Blocked.
3. A request of 10 with nobody blocking. The judge cannot wait 7 days, so the judge's group is set up with a 10-minute notice period. Short periods are allowed on the practice network only; the setup form refuses them elsewhere. After 10 minutes the watcher carries it out; the balance falls by 10 and the round says Paid.
4. Refusals, on a fork first (finding 11):
   - an amount over the cap, a zero amount, a second request while one waits;
   - a block after the notice period;
   - a block from an address without the member hat, and a replayed signed block;
   - a signer's direct `transfer`;
   - a signer's allowed `changeThreshold` with a gas refund in the practice token;
   - signer delegatecalls, guard and module removal, Roles and Delay setters;
   - a module call outside the scopes.

Live, the judge runs steps 1–3 and the signer `transfer` refusal.

**Deployment check.** Before a fund uses this route, a check reads back and pins:
- the owners, the threshold and the guard;
- **every** enabled module, and each module's avatar and target;
- the roles, scopes and allowances;
- Delay's settings.

Roles "spend" must not be reachable except through Delay. **Funds linked from outside** (made before this feature, or elsewhere) are refused for this route in the pilot. Their old modules and token approvals could move money around it, and approvals cannot be listed cheaply.

## 9. Estimate

| Piece | Days |
|---|---|
| MemberGate: queue, block with its time limit, signed forms (EIP-712, ERC-1271, on-chain nonces), the 24-hour limit; Foundry unit, fuzz and fork tests | 5–7 |
| SignerGuard: the refund and delegatecall refusals, the fixed list; tests including the refund drain | 3–4 |
| Setup transaction: deploy and wire Delay, two Roles, SignerGuard and MemberGate with the exact scopes; fork gas measure; deployment check | 4–5 |
| Relayer: two routes, signed-block hand-in from anyone, the block lane (second key, reserved budget, replacement), allowlist rows | 3–4 |
| Watcher: Delay events, execute and `skipExpired`, durable place, reorgs, outcome per entry | 3–4 |
| Site: payment-request round kind, chain deadline, Block button, the five states, paid record | 5–6 |
| Settings change proposal kind: fixed setter list, words, execution, read-back check, empty-queue rule | 4–5 |
| Roster-to-hat reconciler and the "membership" role | 3–4 |
| Settings in the voting-setup form | 1–2 |
| Judge steps and fork refusal suite | 3–4 |
| Words (tour lane) | 1 |
| Present-code corrections (the "Propose a Payment" route closed once voting is set up) | 1–2 |
| **Total** | **36–48** |

- Add a separate contingency of about 20% (7–10 days). Nothing like this composition has been built here before, and no upstream audit covers it as a whole.
- The line counts and gas figures are unmeasured until the first prototype. The estimate is redone after it.
- The outside audit of MemberGate and SignerGuard is a launch-gate item before any real money. It is not counted here.

## What stays out

- Real money of any kind. Every deploy, token and short judge period stays on the practice network.
- More than one waiting payment per fund.
- Any rule that lets a payment on this route exceed the cap (D-20).
- Blocking a voted payment.
- Non-token payments (native currency) and contract calls through this route.
- Funds linked from outside, for this route.
- Signer allowances beyond the optional AllowanceModule row.

## Open for the founder

1. Starting values: cap 50, period total 200 per 30 days, notice 7 days. Right for a practice group?
2. Should signers get a small allowance set by a vote (the "up to an amount" in the 03:25 question), or nothing at all?
3. Who may block: every member-hat wearer, kept in step with the 25.3 house roster (recommended), or the roster only through the site, accepting that then the block is not on chain?
4. If our service is down near the end of a notice period, a free block may not land; the member's own paid call still works. Accept that, with alerts, or keep this route off until there is a second independent sender?
5. If a member is removed during a notice period, their power to block ends with it. Accept that, or should removal wait until no payment is waiting?
6. The signers can add and remove members on chain (through the "membership" role). Is that right, or should membership changes also be a decision?

## 10. Outside read (Codex, one round, 2026-11-12)

The verdict was REVISE: six blockers, six SHOULDs and one NIT. Each is answered above.

| # | Finding | Where answered |
|---|---|---|
| 1 | BLOCKER: signers can drain tokens through the Safe's gas refund; stock ScopeGuard ignores the refund fields | §3 SignerGuard (ours) refuses non-zero refund fields; fork test in §8 |
| 2 | BLOCKER: the money vote is an oracle trust boundary; the guard would cut the arbitrator backstop | §3 says so; SignerGuard's list keeps the backstop calls |
| 3 | BLOCKER: the guard breaks membership updates; roster and hats are not in step | §3 "membership" role through the Roles MultiSend unwrapper; §7 reconciler; open questions 5–6 |
| 4 | BLOCKER: settings changes cannot go through today's payment-only pipeline | §6 settings change proposal kind |
| 5 | BLOCKER: `block()` has no time limit | §3 block refuses at the execution boundary; §4 no "Blocked" before the chain shows it |
| 6 | BLOCKER: a free block has no independent, timely delivery | §4 anyone may hand it in, separate key and budget, outage policy; open question 4 |
| 7 | One slot can be clogged; allowance used up at queue time | §3 Roles "spend" runs at execution; 24-hour limit per member |
| 8 | Roles permission needs an exact specification | §5 |
| 9 | Delay expiry and timing changes need rules | §3 Delay row; §6 empty-queue rule; §7 Expired and Failed |
| 10 | Signatures and success under-specified; `decisionRef` is not proof | §3 signed calls, `shouldRevert`, label only |
| 11 | Deployment must account for every remaining authority | §8 deployment check; linked funds refused |
| 12 | The watcher does not carry out payments today; the estimate was low | §7 watcher work; §9 re-estimate |
| 13 | NIT: present-code wording and the sum | §1 corrected; §9 rows add up |
