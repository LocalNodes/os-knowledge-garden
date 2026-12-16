# Clearing a group fund's stuck payment: facts by a run (2026-11-25)

Task task_afeaa2b207d8, for the laptop lead's point 2 (P44-LEAD-ANSWERS-1125b). Everything marked
**RUN** comes from `run.sh` in this folder (output quoted in full at the end). Everything marked
**READ (unverified)** comes from reading module code only and was not run.

## How it was run

- Chain: a local anvil only, `--chain-id 11155111`, NO fork, listening on 127.0.0.1:18599. Nothing was
  read from any network. Stopped at the end of the script (`pgrep anvil`: none).
- Foundry **v1.8.6** (commit 6bad0a66), downloaded anonymously from the public GitHub release
  `foundry_v1.8.6_linux_amd64.tar.gz`, sha256
  `58850106984038f3a7200f38a4182c8cb423d3a4f4c7848eacbc2453e6bc35fc`, unpacked for this user only into
  `~/.local/opt/foundry-v1.8.6` (same version as the repo's pinned Foundry image).
- Safe contracts: v1.4.1 from the repo's own hash-pinned vendor files, **`tests/e2e/fork/vendor`** on this
  branch (base a9fd9924, hub main 9feb8f19; there is no `tests/e2e-live/local-anvil` folder, only the
  `local-anvil.e2e.ts` suite that runs on these chains). The singleton factory's presigned deployment,
  then safe_l2_singleton (what SSA uses on every chain but id 1, `CanonicalDeployments.php:68`),
  safe_proxy_factory and fallback_handler, each runtime code hash checked against SOURCES.md. Mock USDC
  (6 decimals) from the same folder as the dollar token.
- Keys: six made up in the run (`openssl rand`), in shell variables only, never written. A 2-of-3 fund
  (owners A, B, C), a stranger X with no role, R standing in for the fee service (a plain account),
  a payee. Made-up 5 ETH and 1000 USDC in the fund.
- Signatures are the owners' plain signatures over the Safe's own transaction hash
  (`getTransactionHash`), with safeTxGas, baseGas, gasPrice, gasToken and refundReceiver at zero.
  READ (unverified): the site signs only five fields (`SafeTransaction::signingFields()`,
  SafeTransaction.php:487-496) through protocol-kit (`js/transaction-manager.js:262-264`), whose
  defaults are zero for the rest.
- Module code read: safe_smart_accounts **vfr-p39 f29f8e9**, group_treasury **vfr-p39 f4543eb**,
  gas-sponsor-relayer main 834f82d (from ~/hub). Line numbers are for those refs (1.0.x differs).
- Command: `bash .planning/research/safe-clearing-1125/run.sh` (sha256 of run.sh at this run:
  daffb557f08a84965b32da1e49b0418d8ad99dfb3c87ca8c593f430d7561b25c). Run 2 is quoted; run 1 differed
  only in a consumed-snapshot slip in b3 and a drifting gas price, both fixed before run 2.

## (a) What the existing "cancel and replace" code does

**READ (unverified):** two parts, neither touches the chain.

1. The cancel is a status write in the site's database: `$tx->setStatus('cancelled'); $tx->save();`
   (group_treasury.module:926-927; `setStatus()` only sets the field, SafeTransaction.php:517-519).
   The stored signatures stay on the row. When the row holds the fund's highest stored nonce it is
   deleted instead (group_treasury.module:921-923), so the next new payment takes the same number.
2. The "replace" is `SafeTransactionService::createNonceFiller()` (SafeTransactionService.php:275-335):
   it **saves a new pending row** at the same nonce N: to = the fund itself, value 0, data `0x`,
   operation 0, no signatures (315-327). It is a real replacing payment that the owners must sign to
   the threshold and someone must send; the docblock says so ("The owners approve it like any payment,
   and it is sent like one", 247-250). It makes nothing when no later payment waits (`$later === []`,
   311-313).

Scope of the existing code: `_group_treasury_withdraw_changes()` (group_treasury.module:886) handles
**approver changes only** and **skips any row that has a signature** (`if ($tx->getSignatures() !== [])
{ continue; }`, 910-912). So no existing code cancels a signed or part-signed payment. The only other
caller of createNonceFiller is ReceiptStatusUpdater.php:1307 (a send that reverted).

**RUN, chain state before and after:** the site's cancel sends nothing, so the chain after it is the
chain before it: `STATE before anything: fund nonce 0`. The old signed payment still executes after
it (b1 below). The filler at N, once signed by 2 and sent, moves the nonce 0 → 1 and moves no money:
`STATE after F sent: fund nonce 1; payee 0.000000000000000000 ETH, 0 USDC units; fund 5.000000000000000000 ETH`.

## (b) Threshold collected for payment N, nothing sent

**RUN:**
- A later payment cannot go first: `SIM Q before nonce 0 is used (stranger X): refused by the Safe: GS026`.
- After the site's cancel (nothing on chain), a stranger with no role submits the old payment with the
  stored signatures, and it goes:
  `SIM old P by stranger X: would succeed (returns true)`,
  `SEND old P (ordinary ETH payment) by 0xB242…6270: status true, gas used 116153`,
  `STATE after old P sent: fund nonce 1; payee 1.000000000000000000 ETH`.
- After the do-nothing payment at N is signed by the threshold and sent, the old one fails and moves
  nothing:
  `SIM old P after F (stranger X): refused by the Safe: GS026`,
  `SEND old P after F, forced on chain …: status false, gas used 54119`,
  `STATE after old P attempt: fund nonce 1; payee 0.000000000000000000 ETH`.
  The later payment then goes: `SEND Q after F …: status true`, `fund nonce 2`.
- A failed try still costs its sender the fee (54,119 gas above), not the fund.

**READ (unverified), who holds the old signatures after a cancel:** the site's sign and send endpoints
refuse a cancelled row (SafeTransactionController.php:293 and 416), but its data endpoint
(`getTransactionData()`, 211-262, signatures at 249, no cancelled check) and status endpoint (797)
still return the stored signatures to the fund's owners and the account owner
(`transactionApiAccess()`, 832). The signers' own browsers had them too. So until N is used on chain,
the page must not say the approvals are no longer usable.

## (c) Does clearing need the owners to sign again; who can send it; what does it cost

**RUN:**
- Yes, it needs the threshold again: `SIM F with 1 of 2 signatures: refused by the Safe: GS020`;
  with A+B it goes.
- Anyone holding the signatures can send it: the fee-service stand-in
  (`SEND F (clearing) by fee-service stand-in R …: status true`), a stranger
  (`SEND F by stranger X …: status true, gas used 83722`) and an owner who did not sign it
  (`SEND F by owner C (who did not sign it) …: status true, gas used 83722`). The Safe does not check
  who sends.
- Cost, as gas used at the same nonce (0; the first use of a fund's nonce costs more than later ones,
  so the same dollar payment cost 115,801 at nonce 0 and 98,689 at nonce 1):

  | Send at nonce 0 | gas used |
  |---|---|
  | clearing (do-nothing) payment F | 83,722 |
  | dollar payment R2 (100 USDC) | 115,801 |
  | ETH payment P (1 ETH) | 116,153 |

  So clearing costs about 72% of an ordinary payment's fee. On this local chain at about 1.4 gwei that
  was 0.000119 ETH for F against 0.000165 ETH for R2; a real network's price differs, the ratio holds.
- **READ (unverified):** the fee service would accept it: the relayer's allowlist checks the Safe is
  registered and, for operation 0, does not look at `to` (gas-sponsor-relayer src/allowlist.js:104-113;
  src/sends/safeExec.js:73-81). Not run against the real relayer.

## (d) Fewer than the threshold collected

**RUN:**
- Nothing executable exists: `SIM P2 with A only: refused by the Safe: GS020`.
- Once another payment is sent at N, the old partial signature is dead even if completed:
  `SEND R2 at nonce 0 …: status true` then
  `SIM old P2, A's old signature + a new one from C, after R2: refused by the Safe: GS026`.
- **But until something is sent at N, the old partial signatures stay live and can be combined with
  one new signature to reach the threshold for the OLD payment**, which then beats the new payment:
  `SIM old P2, A's old signature + a new one from C, before R2 is sent: would succeed (returns true)`,
  `SEND old P2 completed …: status true`, `STATE after old P2: fund nonce 1; payee 1.000000000000000000 ETH`,
  `SIM R2 after old P2: refused by the Safe: GS026`.

So a site-side renumber is enough to let the next payment use N, and the old one dies when that next
payment is sent. Until then the old payment needs one more owner to sign it (the site refuses that on a
cancelled row, line 293, but a signature can be made outside the site).

**READ (unverified), what the existing code does:**
- Part-signed rows: never touched. The withdraw skips any row with a signature (group_treasury.module:910).
- Unsigned row at the highest nonce: deleted (921-923); the next payment takes N, because
  `localNextNonce()` is the highest stored nonce plus one (SafeTransactionService.php:486-507).
- **Gap found:** `localNextNonce()` has no status filter (486-499), so a **cancelled** row still counts.
  If a payment is cancelled (not deleted) while it is the fund's highest, createNonceFiller makes
  nothing (no later payment, 311-313), and the next payment is numbered N+1. N is then neither reused
  nor filled, and every later payment waits behind it. The phase 44 proposal ("mark cancelled, call
  createNonceFiller") hits this for an expired payment with nothing behind it. group_treasury avoids it
  by deleting in that case. Not run in a site.

## What I could not run

- No module PHP was run: no Drupal site, so the cancel, the delete, createNonceFiller, the endpoints'
  refusals and the "highest cancelled row" gap are all from reading (unverified). The script's `SITE`
  lines state what the code does; they are not evidence.
- The real fee service (gas-sponsor-relayer) was not run; R is a plain made-up account.
- No public test network and no real money, by rule.

## Run output (run 2)

```
SETUP anvil anvil Version: 1.8.6 pid 807858 chain id 11155111, no fork
SETUP owners A=0x5637A2ac9E0277c0B224a6018713588Ff2bBB287 B=0xEF1E4a189652C38461d0713a037f1fe3851fe8Ad C=0xFa4D18193F9b56A793190AEdfF439a668Ea17AaD (threshold 2), stranger X=0xB242CDe60e944a53dA0FB1801Aa8051872aB6270 (no role), fee-service stand-in R=0xE87B2F7D7Cb5356722a88355BC3fa7a258383A0C, payee=0xd907a64303C5B17dc7dcF8EceE3F16C556a470cF
SETUP singleton factory at 0x914d7Fec6aaC8cd542e72Bca78B30650d45643d7, code hash matches SOURCES.md
SETUP safe_l2_singleton 0x29fcB43b46531BcA003ddC8FCB67FFE91900C762, safe_proxy_factory 0x4e1DCf7AD4e460CfD30791CCC4F9c8a4f820ec67, fallback_handler 0xfd0732Dc9E303f09fCEf3a7388Ad10A83459Ec99, each code hash matches SOURCES.md
SETUP fund (Safe) 0xa673489D41BeFCCc0E8b91485B0F698097324126: owners [0x5637A2ac9E0277c0B224a6018713588Ff2bBB287, 0xEF1E4a189652C38461d0713a037f1fe3851fe8Ad, 0xFa4D18193F9b56A793190AEdfF439a668Ea17AaD], threshold 2, 5 ETH and 1000 USDC (made up)

=== (a)/(b) threshold collected for payment N=0, nothing sent ===
PAY old payment P: 1 ETH to payee at nonce 0, safeTxHash 0xfb128bc1935ab24b00292b3dd6039f5962ee36d48fd7a84a850593edf4a5888d, signed by A and B (2 of 2 needed)
PAY later payment Q: 100 USDC to payee at nonce 1, safeTxHash 0x289db2723e387f2335aee962d53f2e0a4bbcc331b1872b3f03bf136e682138ec, signed by A and B
STATE before anything: fund nonce 0; payee 0.000000000000000000 ETH, 0 USDC units; fund 5.000000000000000000 ETH
SIM Q before nonce 0 is used (stranger X): refused by the Safe: GS026 (Error: execution reverted: GS026  Context: - server returned an error response: error code 3: execution reverted: GS026, data: "0x08c379a000)
SITE the site's cancel is a status write in the site database; nothing is sent to the chain, so the chain below is the chain after it
--- b1: after the site's cancel, a stranger submits the old payment with the stored signatures
SIM old P by stranger X: would succeed (returns true)
SEND old P (ordinary ETH payment) by 0xB242CDe60e944a53dA0FB1801Aa8051872aB6270: status true, gas used 116153, fee 0.000165210005596174 ETH at 1422348158 wei/gas
STATE after old P sent: fund nonce 1; payee 1.000000000000000000 ETH, 0 USDC units; fund 4.000000000000000000 ETH
SEND Q (ordinary dollar payment) by 0xB242CDe60e944a53dA0FB1801Aa8051872aB6270: status true, gas used 98689, fee 0.000135200322620983 ETH at 1369963447 wei/gas
STATE after Q sent: fund nonce 2; payee 1.000000000000000000 ETH, 100000000 USDC units; fund 4.000000000000000000 ETH
--- b2: clearing with the do-nothing payment the site proposes (to the fund itself, 0, no data, call) at nonce 0
PAY filler F at nonce 0, safeTxHash 0xf2ef73ad53ee0eb274105ab866436fc2fa8679de6b9b870ed29c4c04e6c08d45
SIM F with 1 of 2 signatures: refused by the Safe: GS020 (Error: execution reverted: GS020  Context: - server returned an error response: error code 3: execution reverted: GS020, data: "0x08c379a000)
SIM F with A+B by stranger X: would succeed (returns true)
SEND F (clearing) by fee-service stand-in R by 0xE87B2F7D7Cb5356722a88355BC3fa7a258383A0C: status true, gas used 83722, fee 0.000119081832484076 ETH at 1422348158 wei/gas
STATE after F sent: fund nonce 1; payee 0.000000000000000000 ETH, 0 USDC units; fund 5.000000000000000000 ETH
SIM old P after F (stranger X): refused by the Safe: GS026 (Error: execution reverted: GS026  Context: - server returned an error response: error code 3: execution reverted: GS026, data: "0x08c379a000)
SEND old P after F, forced on chain by 0xB242CDe60e944a53dA0FB1801Aa8051872aB6270: status false, gas used 54119, fee 0.000074134874483176 ETH at 1369849304 wei/gas
STATE after old P attempt: fund nonce 1; payee 0.000000000000000000 ETH, 0 USDC units; fund 5.000000000000000000 ETH
SEND Q after F by 0xB242CDe60e944a53dA0FB1801Aa8051872aB6270: status true, gas used 98689, fee 0.000130643011943660 ETH at 1323784940 wei/gas
STATE after Q: fund nonce 2; payee 0.000000000000000000 ETH, 100000000 USDC units; fund 5.000000000000000000 ETH
--- b3: the filler sent by a stranger and by an owner (who may send)
SEND F by stranger X by 0xB242CDe60e944a53dA0FB1801Aa8051872aB6270: status true, gas used 83722, fee 0.000119081832484076 ETH at 1422348158 wei/gas
SEND F by owner C (who did not sign it) by 0xFa4D18193F9b56A793190AEdfF439a668Ea17AaD: status true, gas used 83722, fee 0.000119081832484076 ETH at 1422348158 wei/gas

=== (d) fewer than the threshold for payment N=0 ===
PAY old payment P2: 1 ETH to payee at nonce 0, safeTxHash 0xfb128bc1935ab24b00292b3dd6039f5962ee36d48fd7a84a850593edf4a5888d, signed by A only
SIM P2 with A only: refused by the Safe: GS020 (Error: execution reverted: GS020  Context: - server returned an error response: error code 3: execution reverted: GS020, data: "0x08c379a000)
SITE renumber: the site gives nonce 0 to the next payment R2 (100 USDC to payee)
--- d1: R2 signed by A and B and sent; afterwards the old partial signature can't be completed
SEND R2 at nonce 0 by 0xB242CDe60e944a53dA0FB1801Aa8051872aB6270: status true, gas used 115801, fee 0.000164709339044558 ETH at 1422348158 wei/gas
STATE after R2: fund nonce 1; payee 0.000000000000000000 ETH, 100000000 USDC units; fund 5.000000000000000000 ETH
SIM old P2, A's old signature + a new one from C, after R2: refused by the Safe: GS026 (Error: execution reverted: GS026  Context: - server returned an error response: error code 3: execution reverted: GS026, data: "0x08c379a000)
--- d2: R2 signed but not yet sent; an owner adds a signature to the OLD P2
SIM old P2, A's old signature + a new one from C, before R2 is sent: would succeed (returns true)
SEND old P2 completed by 0xB242CDe60e944a53dA0FB1801Aa8051872aB6270: status true, gas used 116165, fee 0.000165227073774070 ETH at 1422348158 wei/gas
STATE after old P2: fund nonce 1; payee 1.000000000000000000 ETH, 0 USDC units; fund 4.000000000000000000 ETH
SIM R2 after old P2: refused by the Safe: GS026 (Error: execution reverted: GS026  Context: - server returned an error response: error code 3: execution reverted: GS026, data: "0x08c379a000)

DONE anvil stopped on exit; keys existed only in this shell
```
