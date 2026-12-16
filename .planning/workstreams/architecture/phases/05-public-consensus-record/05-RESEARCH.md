# Phase 5: Public consensus record - Research

**Researched:** 2026-11-24
**Domain:** D18's public record on paper: signed answers (EIP-712 or signed message), one salted fingerprint per closed decision, calldata anchor from the fee wallet, privacy and erasure, the web3-off record, 25.3 reconciliation. Documents only: nothing run, installed, signed or sent.
**Confidence:** MEDIUM. Facts read from files are firm; every statement about what code or a wallet *does* is "unverified, code reading" and none is rated HIGH.

Tags: `[VERIFIED: path:lines]` = opened with `Read` this session, values quoted beside it. `[printed: ...]`, and a bare `[path:lines]`, = shown with `sed`/`grep`/`python`, not `Read`. `[CITED: url]` = a page read through a summarising fetch. `[ASSUMED]` = not checked. Short names: `CT` = `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib`; `P40` = `/home/dev/orca/workspaces/fresh3-orca/p40-consensus-record` (HEAD `9e72b9d7`, 08:29), its phase folder `.planning/workstreams/v4/phases/40-signed-consensus-responses-with-an-on-chain-fingerprint-on-a/`; `P253` = `p253-templates` (HEAD `2d2e3f1e`); `P43` = `p43-proposals-feed` (`7c240e16`). All three lanes moved since CONTEXT was written; read-only here.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions

Path roots: `CT` = pinned contrib in `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib`; `C40` = branch `p40-consensus-record`, v4 phase 40 folder; `C253` = branch `p253-templates`, `25.3-CONTEXT.md`. Rulings: D18 (11-24, with the main-branch addendum below), D4, D6, D12, G1, G2, G3, F1, F13, W1, X3, X5, and the visibility ruling (register D19 row, "Lead's decision on that"); quote each from `main:.planning/RULINGS-REGISTER.md` when the record is written (this branch's copy lacks the D18 addendum).

#### Batching is ruled, not open
- **D-00:** main's register D18 row adds his words (he said this almost seems like a pro, and feels like a KPI they will want to report anyway): the count of fingerprints is public on purpose, no batching or delay is planned, and it is a figure to report. ROADMAP phase 5 criterion 5 and its owner gate (O4 "a periodic batch") are stale and are corrected by this phase; no batching question is filed (H30).

#### Signing (REC-01)
- **D-01 Scheme:** typed data (EIP-712) first; if the wallet refuses, the existing purpose-bound message; both behind one interface; every stored signature names its scheme (L12; C40 D-05, D-29). The sign-in service's own behaviour is spike S1 (his credential, H4).
- **D-02 What is signed:** domain name "LocalNodes decision record", version = record schema version, chainId, site = hash of the site UUID; message: group uuid, record uuid, text hash, answer number, choice (agree, stand aside, block), keccak of the exact reason bytes. Checks: low-s only and never normalised (our verifier checks only range, `CT/siwe_login/src/Siwe/SignatureVerifier.php:64-68`); the recovered address equals the sign-in address at signing time; a one-use challenge; sign before save (C40 D-07..D-09; PITFALLS PR7).
- **D-03 Never blocks:** a refusal or no wallet saves the answer unsigned. The step reads "Confirm your answer"; member screens carry no chain words; after anchoring, "How this works" shows "N of M answers were confirmed by the member" (PR4; C40 D-09, D-19; W1, F13).
- **D-04 Ordinary wallets only:** siwe_login refuses contract wallets (`CT/siwe_login/src/Service/SiweMessageValidator.php:170-178`); verify once at signing and store the scheme tag; old answers stay valid after a lost wallet (phase 2 D-11). A contract-signature scheme can be added later behind the same interface.
- **D-05 Field names are member-facing:** the typed-data field names are plain words, because the sign-in prompt may show them (e.g. "Your answer", "Reason", "Decision"); if S1 shows an unreadable prompt, prefer the plain-text message.

#### Fingerprint (REC-02)
- **D-06 One per closed decision (ruled):** "closed" is every terminal state: agreed, not agreed, withdrawn, replaced; each gets its own fingerprint, chained to the previous one (C40 D-12, D-30). The figure a site reports counts decisions that reached an outcome; withdrawn and replaced are counted separately.
- **D-07 What is anchored, one rule:** every closed record in `localnodes_consensus` (consensus, the site majority method later, and meeting reports kept as records there). Not anchored: quick polls; a vote on the public voting service (its public record is the voting service plus the on-chain vote module; D18's correction says "with a public record" is already true for those). The phase 3 D-06 seam reports both kinds; the anchor runner reads only consensus records.
- **D-08 Anchor:** plain calldata in a self-send from the fee wallet (tag `LNDR`, version byte, fingerprint: 37 bytes) behind an anchor interface; EAS is a later adapter where officially deployed; no new contract (L13; C40 D-15..D-17). A missing or empty fee wallet leaves the anchor pending; nothing claims it is anchored. The real network waits on F16.
- **D-09 What it proves:** this exact record, with its salt, existed by the block time, and a later change would show. It does not prove the roster was right, every answer was in before close, a wallet is one person, the site was honest at close, or that the decision was carried out. Limit: tamper evidence starts at anchoring, and a self-send has no on-chain "first write wins", so checking rests on the transaction reference and the fee wallet's published address. Members get a download of their decision's record plus its reference from the decision page (p40 has none; handed on). The wording of this paragraph is a public promise, his (H4): **question file ARCH-11**, with this text as the position until he answers. Never "cannot be changed" or "first one wins" (F20).

#### Privacy (REC-03)
- **D-10 "Private" follows the decision's own visibility** (the visibility ruling; C253 R-03), not the group's privacy. Every record is salted anyway, and only the tag and fingerprint go on chain (C40 D-13, D-27, D-28).
- **D-11 Signer addresses:** none on chain (settled). Each answer's signer and the keccak of its signature are inside the fingerprinted struct (C40 D-11), so an outsider can recompute a public decision's fingerprint only if the signers are shown. His question narrows to "does a public decision's page show who confirmed?": **question file ARCH-10**. Position until he answers: counts only on the page (C40 D-19); the full set to readers of the decision; if he says yes, the public page or download lists the confirmers' account IDs; if he wants outside checks without addresses, p40 needs a new encoding with salted per-answer signer commitments.
- **D-12 ARCH-08 while not yet answered:** nothing is blocked and nothing is hidden: every group can still start a published vote, and the vote form states in plain words what goes on the public record (the laptop lead's instruction). Assumption B (members-only and secret groups decide through the site record and pay through approvers) is recorded on paper only, for the design if he picks B; no block, hidden link or private voting path is built meanwhile. If he picks B, the line is "members-only and secret groups" for every phase (phase 2 D-16's token opt-in and p43 D-27.10 aligned to it).
- **D-13 Default visibility of a decision:** the group's usual default under the visibility ruling (supersedes phase 1 D-04's "always group-only"); a missing choice falls back to the most restrictive allowed value (p43 D-27.2).

#### Corrections, erasure, moves (REC-03)
- **D-14 Correction:** a new linked record with its own fingerprint; a terminal record never changes (C40 D-14; C253 D-08, D-10).
- **D-15 Erasure:** the fingerprinted bytes hold only hashes and opaque member references (C40 D-11), so text can be erased while the fingerprint still checks; erasing a whole record deletes the record and its salt, leaving an unlinkable value on chain. Open Social blocks rather than deletes a cancelled account by default (`social/config/install/user.settings.yml:13`). (withheld from the public copy: a legal question) (TODO-MAP item, not a question file). Per-answer redaction (salted leaves) stays deferred.
- **D-16 Moves and exports:** the salt, signature rows, transaction references and earlier fee-wallet addresses travel in the encrypted copy to move (X3); public decisions travel with their salt in a copy to read; the check accepts earlier fee-wallet addresses. Today `localnodes_platform/src/Export/SiteExporter.php` has no decision handling and p40 keeps the salt in the database only: handed to v4.

#### Web3 off and 25.3 (REC-04)
- **D-17 Web3-off record:** no signatures, no anchor; every answer "unsigned"; the record is "kept by this site", never called public or on-chain. **No hash chain** is promised: a plain site record (honest; nothing to build). A core hash chain stays a later v4 idea, unowned and not promised.
- **D-18 Web3 turned on later:** forward only. The anchor runner's closed-at cursor is set at the moment web3 is enabled, so past unsigned decisions are not anchored in a burst (p40 `40-05-PLAN.md:176-178` sets no such start; handed to p40 via BUILD-GUIDANCE §3).
- **D-19 Reconciliation table:** C253 D-05 → D6 via R-04 (two-thirds of the opening roster); D-07 → D4 via R-05; D-13 → G3, D18 and the visibility ruling via R-03. Kept from D-13: no admin or bypass path (G1); the honesty line "server operators can technically reach stored data; promise no stronger privacy or secret ballot" (G2); consensus content stays out of search and the assistant, even for public decisions, until a later decision (todo `2026-11-11-assistant-cite-consensus-outcomes.md`).

### Claude's Discretion

- Layout of the reconciliation and paper-test tables.

### Deferred Ideas (OUT OF SCOPE)

- S1 in a real sign-in session (his credential); S5 (EAS per network, cost; OP-stack L1 data fee); how long test-network anchors stay readable; (withheld from the public copy: a legal question); outside timestamping for web3-off sites (not chosen).
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| REC-01 | Member-signed responses with the sign-in wallet; what is signed, how checked, what members see | Signing facts (typed-data shape, low-s, replay), wording table, S1 |
| REC-02 | One fingerprint per closed decision paid by the fee wallet; proves / does not prove; wording | Anchor facts (gas), proves paragraph, ARCH-11 draft, S5 |
| REC-03 | Private stays private, later change shows, lawful edits and erasure | Privacy and erasure table, export finding (C7), site-id finding (C8), ARCH-10 draft |
| REC-04 | Web3-off record; reconcile C253 D-05, D-07, D-13 with D4, D6, G3, D18 | Reconciliation table, web3-off wording, paper test |
</phase_requirements>

## Summary

CONTEXT D-00..D-19 stand. Two citations need correcting and four facts moved under it since it was written: p40 has absorbed the forward-only cursor (D-34(a)) and a download *data* function (D-34(c)); p40's fingerprint depends on the live site UUID and no row stores it (new, C8); the whole-database archive would carry the salt of group-only decisions (D-16 refined, C7); and a wallet prompt shows UUIDs and hex whatever the field names are, so W1 is met only by what the site shows (D-05 refined, C9).

The anchor is cheap and certain: 37 bytes of calldata is 21,592 gas by the old rule and 22,480 where the EIP-7623 floor applies (computed, not measured). What cannot be settled without a run is the wallet: whether the sign-in service returns a recoverable low-s typed-data signature (S1), and EAS per network and L2 data fees (S5).

**Primary recommendation:** write the record from CONTEXT with the corrections in the next section; hand five items to the live lanes (list at the end); write ARCH-10 and ARCH-11 from the drafts below; check with the V-script in Validation Architecture.

## Corrections and refinements (read before planning)

| # | CONTEXT says | Found | Effect |
|---|---|---|---|
| C1 | D-04: siwe_login refuses contract wallets, `SiweMessageValidator.php:170-178` | `:168-178` is the docblock of `validateMessage`. The refusal is `rejectUnverifiedSignature` `:225-234`, reached only when `signatureVerifier->verify` fails `:199-207`; the detector asks an RPC [VERIFIED: `CT/siwe_login/src/Service/SiweMessageValidator.php:225-234`: `if ($type === ContractWalletDetector::CONTRACT) { throw new ContractWalletNotSupportedException(TRUE);`]. | Cite `:225-234`. D-04 stands: a signature that is not a valid 65-byte EOA signature is refused. Confirm-time refusal is p40's own `DigestSignature` (untracked, printed), not this class. |
| C2 | D-02: our verifier checks only range, `SignatureVerifier.php:64-68` | Correct [VERIFIED: `CT/siwe_login/src/Siwe/SignatureVerifier.php:67`: `if ($r === $zero \|\| $s === $zero \|\| strcmp($r, self::CURVE_ORDER) >= 0 \|\| strcmp($s, self::CURVE_ORDER) >= 0) {`]. No low-s test; so sign-in accepts a high-s signature that confirm refuses. | A wallet could sign in and still leave every answer unsigned: S1 must test several signatures. |
| C3 | D-15: `social/config/install/user.settings.yml:13` | Correct, path `html/profiles/contrib/social/config/install/` [VERIFIED: `user.settings.yml:13`: `cancel_method: user_cancel_block`]. | none |
| C4 | D-18, D-09, conflict 3: p40 sets no start, has no download (`40-05-PLAN.md:176-178`) | p40 D-34(a): floor and cursor set at module enable [`P40 40-CONTEXT.md:89`]; test `testForwardOnlyFromEnable` [`40-05-PLAN.md:181`]; D-34(c): `FingerprintStore::downloadData()` returns record, typed data, fingerprint, salt, network, tx hash, status, only for a reader the port allows, "no route or page calls it" [`40-04-PLAN.md:40,206`]. `:176-178` is now other text. **New:** the floor is reset on every enable, so decisions closed while web3 was off are never anchored [`40-04-PLAN.md:119`]. | D-18 is met by p40; keep it as a statement, not a hand-off. D-09: data exists, **page and route unowned** (hand-off `DOWNLOAD-PAGE`). Wording: a decision closed while web3 was off stays "kept by this site" for good. |
| C5 | Conflict 7: p40 code_context lists anchored methods `[consensus]` | Gone: p40 code_context now says "no methods list (D-30)" [`P40 40-CONTEXT.md:134`]. | Drop conflict 7. |
| C6 | CONTEXT header: this branch's register lacks the D18 addendum | This tree's register has it [VERIFIED: `.planning/RULINGS-REGISTER.md:136`, see quote table]. | Quote from this worktree. |
| C7 | D-16: SiteExporter has no decision handling; salt not exported | True but incomplete. The archive is "the whole database" minus left-out tables [VERIFIED: `localnodes_platform/src/Export/SiteExporter.php:63-75`: `'cache%'`, `'sessions'`, `'flood'`, `'watchdog'`, `'semaphore'`, `'batch'`, `'key_value_expire'`, `'localnodes_site_export'`, `'ultimate_cron_log'`, `'ultimate_cron_lock'`, `'ultimate_cron_signal'`]. p40's two tables (`localnodes_web3_response_signature`, `localnodes_web3_decision_fingerprint`; `40-CONTEXT.md:47,52`) match none, so their salts travel in any whole-database archive, group-only decisions included. Export is now off by default (`ExportSwitch.php`, "the export carries member and private-group data that the scoped export is being built to leave out") [printed]. The scoped copy to read is on branch `export-scoped`, not read [ASSUMED shape]. | D-16 becomes: the copy to move carries both tables inside its encrypted private part (X3); the copy to read must leave both out (the salt is the secret that keeps a group-only fingerprint unguessable), except the salt of a public decision. Hand-off `EXPORT-MOVE-SALT`. Unverified, code reading. |
| C8 | (not in CONTEXT) | The fingerprint's typed-data domain takes `SiteSalt::forSite()`, which reads `system.site:uuid` live [`40-03-PLAN.md:194`; `40-04-PLAN.md:203`]. No stored column or `downloadData` key holds it [`40-04-PLAN.md:206`]. CLAUDE.md: a fresh `site:install` makes a new UUID; X5 (a group moving) lands on a site with another UUID. A whole-site restore may keep it (the dump holds the config table); the restore path was not read. | After a reinstall or a move to a site with a different UUID, the check recomputes under another domain and reports `changed` for every old record. Hand to p40 tonight: **store the site id (the domain salt) on each fingerprint row and use the stored one** (`SITE-ID-PER-ROW`); add to the travel list in D-16. Unverified, plan reading. |
| C9 | D-05: field names are plain words ("Your answer", "Reason", "Decision") | p40 fixed `group`, `decision`, `textHash`, `answerNumber`, `answer`, `reasonHash` [`40-CONTEXT.md:91` D-35; VERIFIED fixture `tests/fixtures/decision-record.json:35-60`]. Two are 0x hashes, two are UUIDs. | The prompt cannot be plain by naming. W1/F13 are met by the site's own step ("Confirm your answer" plus the decision's text on the page) and by "How this works". S1 records what the prompt shows; the fallback text `personal-sign-v1` may carry plain words. |
| C10 | D19 visibility "ruling" | Register D19: his question (quoted) then "Lead's decision on that" [VERIFIED `RULINGS-REGISTER.md:137`]; p40 D-27 and P253 R-03 call it an owner ruling. | Quote his words as his question and the decision as the lead's; the record must not say "he ruled". |
| C11 | Stale lines in this lane | `BUILD-GUIDANCE-1124.md:50` and `03-CONTEXT.md:28,129` say p40 anchors only `consensus`; `ROADMAP.md:146` says "STACK and PITFALLS disagree on batching" (also PITFALLS PR1 offers a Merkle batch as an owner option). | Hand-off fixes (D-00 covers batching). |
| C13 | D-09 is "a public promise" yet its text holds chain words ("block time", "self-send", "on-chain", "transaction reference", "fee wallet") | W1 (11-20) and F13 (11-07) bar these outside "How this works" | The proves paragraph is two layers: plain outer text (ARCH-11 draft, a refinement of D-09, not its locked words) and D-09's technical text inside "How this works". |
| C14 | D-11 and D-34(e) | Unchanged: `Answer(member, answer, reasonHash, answerNumber, changedAt, effective, scheme, signer, signatureHash)` [`40-03-PLAN.md:192`, printed]; salt stays unhashed in the fingerprint table [`40-CONTEXT.md:89`] | none |
| C12 | STACK anchor row: 6-byte tag, "about 21.6k gas" | p40: `LNDR` + version byte + 32 = 37 bytes; the 21.6k ignores EIP-7623. | Use the numbers below. |

P253 still has no decision-record entity: `localnodes_consensus/src` holds `Access`, `Entity/{DecisionRules,RosterAudit,RosterEntry}`, `Service` [printed]; conflict 8 stands. Its answers to p40 (`40-P253-ANSWERS.md`): `getTextHash()` = sha256 of the frozen text, `signing_state` per response revision default "unsigned" and the only field that may change after save, revision id stable.

## Architectural Responsibility Map

| Capability | Primary tier | Secondary | Rationale |
|---|---|---|---|
| Typed data, challenge, signature check | API / Backend (`localnodes_web3`) | Browser (wallet prompt) | Server decides; wallet only signs |
| Salt, fingerprint, check | API / Backend | Database | One salt per record, kept by the site |
| Anchor send | API / Backend (cron runner) then the fee service | Chain | Never in the request that closes a decision |
| Member panel, download | Frontend server (render array) | — | Reader check decides who sees salt and details |
| Web3-off record | Database / `localnodes_consensus` | — | "Kept by this site"; nothing from p40 runs |

## Standard Stack

No package is installed or added by this phase. P40 uses what the root already holds: `kornrunner/keccak` 1.1.0, `simplito/elliptic-php` 1.0.12; the relayer has `viem` 2.57.10 [CITED: `research/STACK.md:24`; versions from `composer.lock` as read by that lane, not re-checked]. **Package Legitimacy Audit:** none required; no package named here is new; `package-legitimacy` and registry checks were not run (no network calls). Do not add `sleepfinance/eip712` or a JSON-canonicalisation library (STACK:`Do not add`).

## Architecture Patterns

```
member answers on the decision page --> site step "Confirm your answer"
   |-- server hands out typed data (one-use challenge, tempstore)
   |-- wallet signs (eip712-v1) --or--> refuses/absent --> fallback message --> or unsigned
   v
server checks: low-s, recovered address == sign-in address, challenge used once
   |-- ok: signature row (scheme, typed data, signature, signer) saved with the answer
   `-- not ok: answer saved UNSIGNED (never blocked)
decision closes (any method, D-30) --> closed record via the read port
   v  cron runner (cursor >= floor set at enable)
salt (32 random bytes, per record) + record + signer/sig hashes + previous --> EIP-712 hash = fingerprint
   v  fee service builds 37-byte calldata, self-send from the fee wallet   (pending if wallet missing/empty)
chain holds: tag LNDR, version, fingerprint. Nothing else.
   v
check: recompute from stored record + salt, then read the transaction  --> match | changed | chain_mismatch | not_anchored
web3 off: none of this exists; answers "unsigned"; record "kept by this site"
```

**Pattern: unsigned is a state, never an error.** Every refusal path ends "unsigned" and the answer is saved (D-03). Counts: "N of M answers were confirmed by the member" inside "How this works".

**Anti-patterns:** normalising a high-s signature (bytes enter the fingerprint); chain, wallet or network words outside "How this works"; calling a web3-off record public or on-chain.

## Don't Hand-Roll

| Problem | Don't build | Use instead | Why |
|---|---|---|---|
| Record encoding | JSON canonicaliser | EIP-712 typed struct, fixed field order, viem vectors (P40 D-11, D-21) | One encoding for signatures and fingerprint |
| Anchor | Own contract | Calldata self-send behind `AnchorInterface`; EAS later where official (L13) | No contract to review |
| Web3-off tamper evidence | Hash chain | Plain site record, honestly named (D-17) | Nothing to build, nothing to over-claim |
| Redaction of one answer | Ad hoc editing | New linked record (D-14); salted leaves stay deferred | Editing breaks the check |
| Erasure policy | A lane answer | Him (D-15) | (withheld from the public copy: a legal question), H4 |
| Batching | Delay or Merkle root | Nothing: ruled (D18 addendum) | Count is public on purpose |

## Signing facts (REC-01)

**Typed data in use** [VERIFIED: `P40/.../tests/fixtures/decision-record.json:15-76`]: `"primaryType": "ResponseConfirmation"`; domain `{"name": "LocalNodes decision record", "version": "1", "chainId": 11155111, "salt": "0x969a8705…7d82"}`; fields `string group, string decision, bytes32 textHash, uint256 answerNumber, string answer, bytes32 reasonHash`; `answer` is `agree`, `stand_aside` or `block` [`40-CONTEXT.md:44`]. The domain salt is `keccak256` of the UTF-8 site UUID [`40-01-PLAN.md:153`, printed].

| Item | Fact | Source |
|---|---|---|
| Domain fields | `string name`, `string version`, `uint256 chainId`, `address verifyingContract`, `bytes32 salt`; "Protocol designers only need to include the fields that make sense" | [CITED: eips.ethereum.org/EIPS/eip-712] |
| Type string | `ResponseConfirmation(string group,string decision,bytes32 textHash,uint256 answerNumber,string answer,bytes32 reasonHash)` and `EIP712Domain(string name,string version,uint256 chainId,bytes32 salt)` (derived by the spec's `encodeType` rule from the fixture lists) | spec + fixture |
| Digest | `keccak256("\x19\x01" ‖ domainSeparator ‖ hashStruct(message))`; `bytes` and `string` are encoded as the keccak of their contents | [CITED: EIP-712] |
| Replay | "It does not include replay protection." The domain only "prevents collision of otherwise identical structures"; the app must behave when it "sees the same signed message twice" | [CITED: EIP-712] |
| Our replay cover | chain id, site salt, group, decision, text hash, answer number, answer, reason hash; one-use challenge per record and account; first write wins per revision [`40-06-PLAN.md:212`, T-40-20] | printed |
| Low-s | EIP-2 invalidates high-s only for *transaction* signatures; "The ECDSA recover precompiled contract remains unchanged and will keep accepting high s-values" | [CITED: eips.ethereum.org/EIPS/eip-2] |
| Why we still refuse high-s | the keccak of the 65 signature bytes is inside the fingerprint (`40-CONTEXT.md:50`), so a twin `(r, n-s, v')` that recovers to the same signer would give a different fingerprint | design; p40 `DigestSignature` uses `HALF_N = '7fffffffffffffffffffffffffffffff5d576e7357a4501ddfe92f46681b20a0'` (`[printed]`, order halved) |
| Existing verifier | `SignatureVerifier::recoverAddress` hashes `"\x19Ethereum Signed Message:\n" . strlen` + message inside the class, so a typed-data digest cannot go through it; hence a digest-taking copy in `localnodes_web3` (P40 D-06) | `[printed: SignatureVerifier.php:55-100]` |
| Nonce store | `SiweNonceStore::consume` is bound to session, address, purpose login/connect and deletes the record before checking [printed: `SiweNonceStore.php:143-180`]; p40 uses its own `SigningChallenge` (collection `localnodes_decision_confirm`) | printed |
| Wallet chain | whether a wallet refuses typed data whose domain `chainId` differs from its active chain | [ASSUMED]; MetaMask docs searched, no confirming text found; S1 records it |

**What the member reads:** a UUID, a 0x hash and one word; D-03's "Confirm your answer" lives on our page. Nothing in the sign-in wallet's modal can be made plain (C9).

## Anchor facts (REC-02)

Calldata is `LNDR` (`0x4c4e4452`) + version byte + 32-byte fingerprint = 37 bytes, self-send, value 0 [`40-CONTEXT.md:56`; tag value `40-05-PLAN.md:125`, printed].

| Rule | Numbers | Source |
|---|---|---|
| EIP-2028 | 16 gas per non-zero byte (was 68); zero bytes unchanged | [CITED: eips.ethereum.org/EIPS/eip-2028] |
| Zero byte | 4 gas | [CITED: docs.optimism.io/stack/transactions/fees]: "Each zero byte costs 4 gas and each non-zero byte costs 16 gas." |
| EIP-7623 | `tokens = zero + 4*nonzero`; gas used `21000 + max(4*tokens + execution, 10*tokens)` | [CITED: eips.ethereum.org/EIPS/eip-7623] |
| Computed, worst case (all 37 bytes non-zero, no execution gas) | old rule `21000 + 16*37 = 21,592`; with the floor `tokens = 148`, `21000 + 10*148 = 22,480` | arithmetic on the cited formulas; **not measured** |
| Which networks have the floor | Ethereum Sepolia from 2025-03-05, mainnet from 2025-05-07 (Pectra, which lists EIP-7623; dates via search summary) | [CITED: blog.ethereum.org/2025/02/14/pectra-testnet-announcement, /2025/04/23/pectra-mainnet]; the EIP-7623 page itself names no fork; candidate L2s: S5 |
| Target | the fee wallet's own address, assumed an EOA so execution gas is 0 | [ASSUMED] |
| OP-stack L1 data fee | Ecotone: `tx_compressed_size = (zero*4 + nonzero*16)/16`, `l1_data_fee = tx_compressed_size * weighted_gas_price`; Fjord: FastLZ estimate with a minimum size. The relayer's cap counts only `gasUsed × effectiveGasPrice + value`, so anchoring on Base, Optimism or Celo waits for the cap fix | [CITED: docs.optimism.io/stack/transactions/fees]; `STACK.md:166` printed |
| EAS | see S5; not resolved per network here | — |

**What the fingerprint proves** (the technical "How this works" version; the plain outer text is in ARCH-11, wording is his): this exact record, with its salt, existed by the block time and any later change would show. It does not show: the roster was right; every answer was in before close; a wallet is one person; the site was honest at close; the decision was carried out; or that nobody replaced the record **and** its stored reference together (a member holding an earlier download can tell, one who kept nothing cannot). The `closed-at` inside the record is the site's word; only the block time is the chain's. Never "cannot be changed" or "first one wins" (F20). A self-send has no on-chain first-write rule; a second self-send with another value is possible, so a check must start from the stored transaction reference and the published fee-wallet address (and the earlier addresses, D-16).

## Privacy, erasure, moves (REC-03)

| Case | What happens | Fingerprint still checks? |
|---|---|---|
| Group-only decision | Salted (32 random bytes, kept by the site); chain holds tag, version, fingerprint only; no signer address, group id or text (P40 D-13) | Yes, for readers who hold record and salt |
| Guessing a low-entropy record | A plain hash of "yes/no + eleven names" is guessable (PR1); the secret salt prevents it | n/a |
| Public decision | Same format, salted too; download gives record plus salt to any reader | Yes; outsiders only if signers are shown (ARCH-10) |
| Later narrowing of visibility | Nothing leaks: chain value is the same for every visibility (D-10, P40 D-27) | Yes |
| Lawful edit | New linked record with its own fingerprint; the old one stays, state "replaced" (D-14) | Both |
| Text erased | Struct holds `textHash`, `reasonHash`, member refs, signer, signature hash; erase the text, keep the hashes | Yes, the recompute uses the hashes |
| Whole record erased | Delete record and salt; the chain value becomes unlinkable | No record left to check |
| Cancelled account | Open Social blocks, does not delete (`user_cancel_block`); answers stay | Yes |
| One answer redacted | Breaks the recompute; needs salted per-answer leaves (PR3, deferred) | No |
| Signer address erased | Same break: the address is inside the struct (P40 D-11) | No; (withheld from the public copy: a legal question), TODO-MAP |
| Moves | Salt and signature rows travel in the copy to move (X3), site id per row (C8), earlier fee-wallet addresses (D-16) | Yes if C7 and C8 are handed on |

Residual leaks accepted by ruling: the count and time of anchors are public (D18 addendum, P40 D-32). Erasure law is not answered by this phase (D-15; H4). An unsalted `textHash` is acceptable only because the typed data of a group-only decision never leaves the site [`40-CONTEXT.md:52`]; unverified that no download route for a group-only record exposes it to a non-reader (the route does not exist yet).

## Web3 off and 25.3 (REC-04)

**Wording, web3 off:** "kept by this site", every answer "unsigned", never "public", "on-chain", "verified" or "tamper-proof". No hash chain promised (D-17). Sites turned on later: forward only (C4); a decision that closed while web3 was off keeps the same wording after web3 comes on.

**Reconciliation (one table, for the record):**

| C253 row | What it said | Replaced by | Register / row | Effect |
|---|---|---|---|---|
| D-05 | setup choice, "everyone" or a minimum N; stand-aside counts as participation only | D6 via R-04 | D6 (11-12): "House default: at least two-thirds of the roster responds by the deadline, someone agrees, nobody blocks." | Quorum default two-thirds of the opening roster, rounded up; "everyone" is quorum = all; silence is no response (kept) |
| D-07 | "A block stops agreement even without an explanation" | D4 via R-05 | D4 (11-11): "A block needs a written reason." | A block needs a reason; a block still always stops agreement (R-05) |
| D-13 | readers = member **and** on the roster; members-only "regardless of Group visibility"; "no outside-publication path, including opt-in" | G3, D18, visibility decision via R-03 | G3, D18, D19 (lead's decision) | Each decision carries `public`, `community` or `group` within its group's limits; `group` = current active members; only the opening roster responds; D18 makes a public record |
| D-13 (kept) | no admin or bypass permission | G1 | G1 (11-12) | Consensus types declare no admin permission; a site role without membership is refused on `group` items |
| D-13 (kept) | honesty line | G2 | G2 (11-12) | "server operators can technically reach stored data"; no stronger privacy or secret ballot promised |
| D-13 (kept) | consensus content out of search and the assistant | todo `2026-11-11-assistant-cite-consensus-outcomes.md` | — | Even public decisions stay out until a later decision |
| D-15 (kept) | notices short, link only | D12 | D12 (11-12) | Unchanged |

## Paper test

Default visibility is the group's usual default (D-13); the table assumes `group` for private-home kinds and the group's public setting elsewhere [ASSUMED, from phase 1 starting audiences, `01-RESEARCH.md:211-218`].

| Group | Decision visibility | Signed and fingerprinted | A member sees | An outsider sees |
|---|---|---|---|---|
| co-op house | `group` | yes, salted | "Confirm your answer"; line once anchored | the fee wallet's anchor count only |
| market vendor | `public` page, decisions `group` | yes, salted; Decisions switch is "S" (phase 3) | same | count only |
| maker space studio | `group` | yes, salted | same | count only |
| meetup chapter | chapter may choose `public` | yes; public ones downloadable | same plus download | public decision page; confirmers per ARCH-10 (not yet answered) |
| online guild | `community` or `public`; votes also exist | consensus ones yes; a public vote has its own public record (D-07) | same | per visibility |
| giving project | `public` updates, decisions per choice | yes | same plus download | public pages; ARCH-10 (not yet answered) |
| private group | `group` only (P43 D-27 #9); ARCH-08 not yet answered: it can still start a published vote, whose form says what goes public | yes, salted; no signer address leaves | same | count only |
| co-op house, web3-off | `group` | no; "unsigned", kept by this site | "kept by this site" | nothing |
| market vendor, web3-off | decisions offered; when on, unsigned | none; "kept by this site" | same | nothing |
| maker space studio, web3-off | `group` | unsigned | same | nothing |
| meetup chapter, web3-off | `public` possible | unsigned; "kept by this site", not public record | same | the page, no claim |
| online guild, web3-off | `community`/`public` | unsigned; majority only when built | same | page, no claim |
| giving project, web3-off | per choice | unsigned | same | page, no claim |

Gaps left listed: the market vendor has no decisions until its switch is on; a decision closed while web3 was off is never anchored (C4); the member-facing download page is unowned (`DOWNLOAD-PAGE`).

## Register quotes (paste; dates read from `.planning/RULINGS-REGISTER.md`, first date of the date cell; ruling cell verbatim)

| ID (date) | Ruling cell | What he said (paraphrased) / basis |
|---|---|---|
| D18 (11-24) | A consensus decision becomes a public record: each member signs their response with their sign-in wallet; when a decision closes, one fingerprint of the whole record goes on chain, paid by the community's fee wallet; a private group's decisions stay private, but a later change would show. | He had understood the public record to mean an on-chain, transparent, reviewable record. **Addendum (status cell):** he said this almost seems like a pro, and feels like a KPI they will want to report anyway; the register adds "So the count is public on purpose: no batching or delay is planned, and it is a figure to report. No group name, text, member address or vote leaves the site" (the last sentence is the register's status line, not his words) |
| D19 (11-24) | Every proposal shows up in the activity feed, for transparency. | His question (paraphrased): is that not something each piece of content in an open social group already has, a visibility field with the options public, community or group, and is there a reason to lock the visibility config so users cannot choose? Then "Lead's decision on that: a proposal carries the same visibility choice as other group content, within what its group allows, with the group's usual default." (the lead's) |
| D4 (11-11) | A block needs a written reason. | (recorded with TA-04) |
| D6 (11-12) | House default: at least two-thirds of the roster responds by the deadline, someone agrees, nobody blocks. | he agreed (thumbs up) and said they were on the same page |
| D12 (11-12) | Decision notices are short, link only. | chose short notices that carry only a link |
| G1 (11-12) | Narrow the site-wide roles so they cannot read private groups, instead of telling members who else can read. | narrow the roles so the site does not have to say who else can read; members should feel free to talk without feeling that someone can snoop |
| G2 (11-12) | Privacy first: fix the access path in the product; disclose only what cannot be fixed yet (the server host). | he wants privacy treated as first-class as far as possible, and eventually everything encrypted |
| G3 (11-12) | Every house member reads; only the roster responds. Each decision, document and topic has its own audience ("This house only" or "Whole community"), starting house-only. | he asked whether visibility can be set when the decision, the document or any topic is created |
| F1 (11-03) | Members never pay network fees or need test coins; the site sponsors them. | a user-experience hurdle that members should not have to deal with |
| F13 (11-07) | No member screen shows a wallet, seed phrase, gas, network or token name; amounts in dollars; the host never holds money; crypto-native members are first-class, details one click away. | (adopted the "birthday party" north star) |
| F20 (11-20) | Wording rule: nothing a visitor reads may say or imply that money can only move by a vote (or only when approvers sign) until the on-chain guard exists (SignerGuard, audited). | a lead's rule, narrowed 11-24 by W21 to literal guarantees; not his words |
| W1 (11-20) | Plain words everywhere a visitor or member reads, crypto-literate readers included: no SIWE, multisig, Sepolia, Safe or chain names in labels, buttons or headings; technical facts only in one closed "How this works" disclosure. **CONFLICT in part with F14.** | (refused the wallet label; memory note) |
| X3 (11-12) | **Two kinds of export.** A **copy to read** leaves out private groups the reader is not in. A **copy to move** includes them, encrypted so the person carrying it cannot read them. | a community wanting to migrate may want to migrate its private material too, and it might be good to do so encrypted |
| X5 (11-12) | A house that leaves keeps its fund (its own Safe) and should be able to move its group to another site. | a group's Safe is on chain so it can take that; he asked whether migrating to other networks or communities could be supported, and was enthusiastic about panarchy |
| H4 (11-13) | Installs and routine publishing do not wait for him. Still his: spending, real money, stable releases, new public projects, opening sign-ups, the wording of public promises, legal, credentials. | he asked not to be made the bottleneck |

Sources: D18 and D19 [VERIFIED: `RULINGS-REGISTER.md:136-137`]; the rest `[printed]` from the same file (rows 78-80, 122-124, 130, 143, 155, 162, 200-202, 209, 252). The X3 cell is excerpted to its first two sentences; V1b checks 50 characters, so paste from the first character.

## Question files (research input; the plans write them)

Format: ARCH-08's reusable set of headings (`## The plain fact`, `## What you already said`, `## Options`, `## Recommendation`) after a one-paragraph "From the architecture lane..." line; ARCH-01..05 and 07 use `## The decision`, `## Options and what each leads to`, `## Lane's recommendation` instead. Use ARCH-08's because the orchestrator named it. File names: `ARCH-10-public-decision-shows-who-confirmed.md`, `ARCH-11-wording-of-the-public-promise.md`. Plain words in the body; any technical term goes in one closing "How this works" note. Keep the word "batching" out of both files (V5).

**ARCH-10: Does the page of a public decision show who confirmed their answer?**
- *Plain fact:* when a decision closes, the site publishes one fingerprint of the whole record. The record contains, for each confirmed answer, a sign-in address and a code of the confirmation. A stranger can recompute the fingerprint only if those are shown; without them, a stranger sees that a fingerprint exists and the count. The register says no member address leaves the site (status line, not his words); a public page is on the site but is read by everyone. Private and group-only decisions are not affected: only readers of the decision see anything.
- *What you already said:* 2026-11-24 (register D18): you had understood the public record to mean an on-chain, transparent, reviewable record. 2026-11-24 (register D18): the lead's three lines, which he thumbed up, say "a private group's decisions stay private, but a later change would show." 2026-11-12 (register G1): his words, paraphrased: members should feel free to talk without feeling that someone can snoop.
- *Options:* A. counts only on the page ("N of M answers were confirmed by the member"); the full record to readers of the decision (record's position, P40 D-19, D-11). B. the public page or download also lists who confirmed (account IDs) with the signing details the check needs, so anyone can check. C. outside checks without addresses: each answer carries a secret per-answer code instead of an address; needs a new encoding in the phase 40 build.
- *Recommendation:* A until he answers (it keeps "no member address leaves the site" true), with the honest note that his calling the record reviewable leans toward B or C; C is the way to have both, at the price of rework.

**ARCH-11: What does the public promise about a decision's record say?**
- *Plain fact:* the paragraph members and visitors read about the fingerprint is a public promise (H4). Draft outer text (member wording, no chain words): "When a decision closes, this site publishes a short fingerprint of the whole record. If the record is ever changed, it will no longer match its fingerprint, and the change shows. This shows that this exact record existed by that date. It does not show that the list of people who could answer was right, that every answer arrived before the close, that each answer came from one real person, that the site was honest when it closed the decision, or that what was decided was done. To check, you need a saved copy of the record and its reference." "How this works" holds the technical version (network, transaction, fee-wallet address, encoding, salt for readers).
- *What you already said:* 2026-11-24 (register D18) his words calling the record reviewable; 2026-11-20 (register W1), the ruling cell: "technical facts only in one closed \"How this works\" disclosure"; 2026-11-13 (register H4) the wording of public promises is his.
- *Options:* A. the draft above (record's position, D-09). B. only the first two sentences: shorter, no "does not show" list; recommended against (PR2: over-claim). C. publish no promise text until a real-session signing test (S1) and the real network (F16).
- *Recommendation:* A, shipped as the lane's working wording; the file says it is awaiting him.

## Spike cards (build lanes; each names what it must show)

### S1 sign-in service typed-data signature (lane p40 and his credential, H4)
**Must show:** (1) the wallet's `eth_signTypedData_v4` result recovers, in PHP and in viem `verifyTypedData`, to the sign-in address; (2) `s` is low on **every** one of at least ten signatures (sign-in accepts high-s, confirm refuses it); (3) `v` and length as the digest check expects; (4) what the prompt shows for the UUID and hash fields and whether it refuses a domain `chainId` other than its active chain [ASSUMED risk]; (5) the fallback signed message recovers too; (6) a lost wallet that keeps the same address keeps old answers valid. **Pass:** 1-3 and 5. **Fail:** any high-s or non-recoverable result: every answer ends unsigned and the count line reads "0 of M". **Record assumes meanwhile:** both schemes work, answers may be unsigned, nothing blocks. Anvil-key vectors prove only the server half.

### S5 anchor choice and cost (chief, per candidate network; no money)
**Must show:** (1) gas used of the 37-byte self-send on each candidate network, compared with computed 21,592 and 22,480; (2) whether EIP-7623 applies there; (3) the L1 data fee on each OP-stack candidate and the relayer cap miss; (4) whether EAS is officially deployed there and the gas of one attestation against the self-send; (5) the fee-wallet balance read and the cost per 100 decisions. **Pass:** numbers for every candidate. **Fail:** a network with no number. **Record assumes:** calldata everywhere; EAS later only where official; nothing waits on S5.

## Hand-offs (labels the notes must carry; V11)

| Label | To | Content |
|---|---|---|
| `SITE-ID-PER-ROW` | p40 tonight | store the site id (domain salt) on each fingerprint row; recompute and download use the stored one (C8) |
| `EXPORT-MOVE-SALT` | export lane | both p40 tables travel in the copy to move; left out of the copy to read except a public decision's salt (C7) |
| `DOWNLOAD-PAGE` | chief | p40 builds `downloadData()` only; the member download page and route are unowned (C4) |
| `S1-CARD`, `S5-CARD` | build lanes, chief | the two spike cards below |
| (no label) | this lane | fix stale lines: `BUILD-GUIDANCE-1124.md:50`, `03-CONTEXT.md:28,129`, `ROADMAP.md:146` (C11) |

## Common Pitfalls

| Pitfall | Why | Check |
|---|---|---|
| PR1 guessable fingerprint | unsalted hash of a small record | salt on every record; C7 keeps it out of the copy to read |
| PR2 over-claim | "tamper-proof", "on the blockchain" | V6 forbidden words; proves paragraph |
| PR3 lawful edit looks like forgery | edit breaks bytes | new linked record |
| PR4 members cannot sign | wallet prompt unreadable (C9), high-s | unsigned is a state; S1 |
| PR5 fee wallet cost, hot key | one send per decision | cron, cap; count is public by ruling |
| PR7 replay / canonical form | no nonce in the typed data | domain plus answer number; vectors |
| M2 quick polls | polls shown as public record | only `localnodes_consensus` records are anchored |
| Two secrets named "salt" | EIP-712 domain salt (public site id), record salt (secret), Drupal `hash_salt` | name them "site id", "record salt" in the record |
| Cursor reset on every enable | off then on skips the gap (C4) | wording; no burst |
| Site UUID changes | check reports `changed` (C8) | store the site id per row |

## Assumptions Log

| # | Claim | Section | Risk if wrong |
|---|---|---|---|
| A1 | The sign-in wallet returns a recoverable low-s typed-data signature | Signing | every answer unsigned; fallback text carries it (S1) |
| A2 | A wallet may refuse a domain chainId unlike its active chain | Signing | typed data unusable on the test network; S1 |
| A3 | The fee wallet is an EOA (execution gas 0) | Anchor | gas figure low |
| A4 | EIP-7623 is live on every candidate network | Anchor | cost 21,592 instead of 22,480 (S5) |
| A5 | The scoped "copy to read" on `export-scoped` lists tables by pattern | C7 | hand-off needs another form |
| A6 | Default visibility per kind in the paper test | Paper test | rows change, design does not |
| A7 | C8 reading of the plan (site salt not stored) matches the code once written | C8 | hand-off unnecessary; cheap to check |

## Open Questions

1. Who builds the member download page and route (p40 builds data only)? Recommendation: the decision page lane after p253's record exists; named in hand-off `DOWNLOAD-PAGE`.
2. Does a public decision's page show who confirmed? His: ARCH-10, not yet answered.
3. The wording of the public promise: his, ARCH-11, not yet answered.
4. Private-group votes on the public record: ARCH-08, not yet answered; D-12 stands.
5. (withheld from the public copy: a legal question) (TODO-MAP item, no question file).

## Environment Availability

Skipped: the phase is documents only. Read-only access to the p40, p253 and p43 worktrees and the questions folder was used. No network call to a chain, relayer or wallet; the only web access was spec and docs pages.

## Validation Architecture

Deliverables are documents; validation is a bash script in the phase folder, `05-checks.sh`, with `selftest`. `REC` is `05-DECISION-RECORD.md` in the phase folder. The record marks member-facing wording in blocks `<!-- WORDING:begin member -->` ... `<!-- WORDING:end -->` (at least three: the signing step, the anchored line, the proves paragraph) and `<!-- WORDING:begin web3off -->` (at least one); technical text inside a block goes between `<!-- HOW:begin -->` and `<!-- HOW:end -->`. Paper-test rows, reconciliation rows and a final `## Files written` use the fixed labels in the script.

**What ran** (scratchpad only, no product code): the fenced block below was extracted from this file, sourced, and run (1) against a generated good record: silent; (2) against a trial record assembled from this file's own paper-test, reconciliation, quote and wording-draft text (the ARCH-11 outer text and the web3-off line inside WORDING regions): silent for V1-V6, V8, V10; (3) against planted bad inputs, each printing its line: wrong date; missing web3-off or private-group row; ruled id beside "open"; ARCH-10 without "not yet answered"; a batching question; promise and chain words in member wording; an overclaim in web3-off wording; no wording regions; D18's phrase called open; a reconciliation row without D18; a paraphrased ruling; paths outside the lane; a missing question file or heading; a touched v4 file and a file outside the lane; a question file naming batching; missing hand-off labels; no addendum cite; a missing REC id; a missing reconciliation row (the first versions of this file's own tables failed V4b and V8; fixed). True negations ("never called open", "Batching is ruled, not open") stay silent; "D6 is open" still fires. V9 on the real tree prints nothing now. V7 and V11 are red until the plans write the files.

### Test Framework
| Property | Value |
|----------|-------|
| Framework | bash (`grep`, `awk`, `perl`, `git`) |
| Config file | none; Wave 0 writes `05-checks.sh` |
| Quick run command | `v1 v2 v3 v4 v5 v6` |
| Full suite command | `all` (V1-V11), then `selftest` |

### Phase Requirements → Test Map
| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| REC-01..04 | ids referenced, S1, S5, PR1, PR7, M2 named | doc | V3 | Wave 0 |
| REC-01 | no chain or wallet words in member wording | doc | V6 | Wave 0 |
| REC-02 | no promise words; D18 never called open; batching never asked | doc | V4c, V5, V6 | Wave 0 |
| REC-03 | private-group row; hand-offs carry C7, C8, download | doc | V2, V11 | Wave 0 |
| REC-04 | six web3-off rows; reconciliation rows | doc | V2, V8 | Wave 0 |
| all | rulings quoted `ID (MM-DD)` verbatim from the register | doc | V1 | Wave 0 |
| ARCH-10, 11 | files exist with the four headings and a register row | doc | V7 | no (plans write) |
| all | v4 and everything outside the lane untouched | repo | V9, V10 | yes |

```sh
REC=${REC:-.planning/workstreams/architecture/phases/05-public-consensus-record/05-DECISION-RECORD.md}
REG=${REG:-.planning/RULINGS-REGISTER.md}
QDIR=${QDIR:-$HOME/Code/localnodes/lead-handoff/questions}
LANE=.planning/workstreams/architecture
BASE=${BASE:-da95853d}
IDS="D18 D19 D4 D6 D12 G1 G2 G3 F1 F13 F20 W1 X3 X5 H4"
cell() { grep -E "^\| *$1 *\|" "$REG" | head -1 | awk -F'|' -v c="$2" '{print $c}'; }
region() { awk -v n="$1" '/<!-- WORDING:begin /{r=$3; on=(r==n); next} /<!-- WORDING:end/{on=0; next} /<!-- HOW:begin/{h=1; next} /<!-- HOW:end/{h=0; next} on&&!h{print}' "$REC"; }
v1() { for id in $IDS; do   # V1 "ID (MM-DD)", first date of the date cell; V1b first 50 chars of the ruling cell verbatim
  d=$(cell $id 5 | grep -oE '[0-9]{2}-[0-9]{2}' | head -1); [ -n "$d" ] || { echo "NO REGISTER ROW $id"; continue; }
  grep -qE "\b$id \($d\)" "$REC" || echo "V1 MISSING $id ($d)"
  t=$(cell $id 3 | sed 's/^ *//' | cut -c1-50); grep -qF -- "$t" "$REC" || echo "V1b NOT VERBATIM $id"; done; }
v2() { s=$(sed -n '/^## Paper test/,/^## /p' "$REC")
  for g in "co-op house" "market vendor" "maker space studio" "meetup chapter" "online guild" "giving project"; do
    echo "$s" | grep -q "^| $g |" || echo "V2 MISSING $g"; echo "$s" | grep -q "^| $g, web3-off |" || echo "V2 MISSING $g, web3-off"; done
  echo "$s" | grep -q '^| private group |' || echo "V2 MISSING private group row"; }
v3() { for r in REC-01 REC-02 REC-03 REC-04 S1 S5 PR1 PR7 M2; do grep -qE "\b$r\b" "$REC" || echo "V3 MISSING $r"; done; }
NEG='s/Open Social//gi; s/feel open to communicate//g; s/while open//gi; s/open (decision|round)//gi; s/(not|never called|never) open//gi'
v4() { perl -pe "$NEG" "$REC" \
  | grep -nE '\b(D18|D19|D4|D6|D12|G1|G2|G3|F1|F13|F20|W1|X3|X5|H4)\b' | grep -niE '\bopen\b' | sed 's/^/V4 ruled id beside "open": /'
  grep -n 'one fingerprint per closed decision' "$REC" | perl -pe "$NEG" | grep -iE '\bopen\b|undecided|unresolved|not yet ruled' | sed 's/^/V4c D18 called open: /'
  grep -nE '\b(ARCH-08|ARCH-10|ARCH-11)\b' "$REC" | grep -v 'not yet answered' | grep -v 'lead-handoff/questions/' | sed 's/^/V4b missing "not yet answered": /'; }
v5() { grep -niE 'batch' "$REC" | grep -vE 'ruled|no batching or delay|D18 addendum' | grep -E '\?|ARCH-|\bopen\b' | sed 's/^/V5 batching raised: /'   # the word is allowed (ruled); a question about it is not
  grep -q 'D18 addendum' "$REC" || echo "V5 record never cites the D18 addendum"
  ls "$QDIR"/ARCH-1[01]-*.md >/dev/null 2>&1 && grep -liE 'batch' "$QDIR"/ARCH-1[01]-*.md | sed 's/^/V5 question file mentions batching: /'; }
v6() { m=$(grep -c '<!-- WORDING:begin member' "$REC"); w=$(grep -c '<!-- WORDING:begin web3off' "$REC")
  [ "$m" -ge 3 ] && [ "$w" -ge 1 ] || echo "V6 WORDING regions missing (member $m, web3off $w)"
  [ "$(region member | grep -c '[A-Za-z]')" -ge 3 ] && [ "$(region web3off | grep -c '[A-Za-z]')" -ge 1 ] || echo "V6 WORDING regions empty"
  { region member; region web3off; } | grep -niE "cannot be changed|can't be changed|first one wins|immutable|tamper.?proof|unchangeable|can never change|permanent" | sed 's/^/V6 forbidden promise word: /'
  region member | grep -niE '\b(wallet|blockchain|on-?chain|ethereum|sepolia|gas|signature|signed|hash|transaction|calldata|salt|nonce|siwe|eip|multisig|safe|token|network|block time)\b' | sed 's/^/V6 chain word in member wording: /'
  region web3off | grep -niE '\b(public|on-?chain|blockchain|fingerprint|verified|tamper\w*)\b' | sed 's/^/V6 web3-off wording overclaims: /'; }
v7() { for n in 10 11; do f=$(ls "$QDIR"/ARCH-$n-*.md 2>/dev/null | head -1); [ -n "$f" ] || { echo "V7 NO FILE ARCH-$n"; continue; }
  for h in "## The plain fact" "## What you already said" "## Options" "## Recommendation"; do grep -qxF "$h" "$f" || echo "V7 ARCH-$n lacks '$h'"; done
  grep -qE '\(register [A-Z][0-9]+\)' "$f" || echo "V7 ARCH-$n quotes no register row"; done; }
v8() { s=$(sed -n '/^## Reconciliation/,/^## /p' "$REC")
  for k in D-05 D-07 D-13; do echo "$s" | grep -qE "^\| *$k *\|" || echo "V8 MISSING row $k"; done
  echo "$s" | grep -E '^\| *D-05 ' | grep -q 'D6' || echo "V8 D-05 row lacks D6"
  echo "$s" | grep -E '^\| *D-07 ' | grep -q 'D4' || echo "V8 D-07 row lacks D4"
  echo "$s" | grep -E '^\| *D-13 ' | grep 'G3' | grep -q 'D18' || echo "V8 D-13 row lacks G3 and D18"; }
changed() { if [ -n "${CHANGED+x}" ]; then printf '%s\n' "$CHANGED"; else git diff --name-only "$BASE"; git ls-files --others --exclude-standard; fi; }
v9() { changed | grep -v "^$LANE/" | grep -v '^\.planning/workstreams/v4/\.verification-ledger\.json$' | grep -v '^$' | sed 's/^/V9 outside the lane: /'
  changed | grep -E '^\.planning/workstreams/v4/' | grep -v 'verification-ledger' | sed 's/^/V9 v4 file touched: /'; }
v10() { sed -n '/^## Files written/,$p' "$REC" | grep -E '^- ' | grep -vE '^- (`?\.planning/workstreams/architecture/|`?~/Code/localnodes/lead-handoff/questions/)' | sed 's/^/V10 path outside the lane: /'; }
v11() { for p in SITE-ID-PER-ROW EXPORT-MOVE-SALT DOWNLOAD-PAGE S1-CARD S5-CARD; do grep -q "$p" "${ND:-$LANE}/V4-NOTES.md" || echo "V11 V4-NOTES lacks $p"; grep -q "$p" "${ND:-$LANE}/BUILD-GUIDANCE-1124.md" || echo "V11 BUILD-GUIDANCE lacks $p"; done; }
all() { v1; v2; v3; v4; v5; v6; v7; v8; v9; v10; v11; }
```

The plan wraps this as `bash 05-checks.sh V1..V11 | quick | all | selftest` (prints `selftest: caught N of N`, as phase 3). Section names must be exactly `## Paper test`, `## Reconciliation`, `## Files written`. `git diff --name-only $BASE` compares the working tree, so committed and uncommitted edits both show; the lane folder and the untracked `.verification-ledger.json` are exempt.

### Sampling Rate
- **Per task commit:** `v1 v2 v3 v4 v5 v6 v9`; **per wave merge:** `all`.
- **Phase gate:** all silent; then a read-through that every quote matches the register and no tag is stronger than here.

### Wave 0 Gaps
- [ ] `05-DECISION-RECORD.md` skeleton with the fixed headings and markers; `05-checks.sh` with `selftest`
- [ ] `V4-NOTES.md` and `BUILD-GUIDANCE-1124.md`: add the hand-off labels `SITE-ID-PER-ROW`, `EXPORT-MOVE-SALT`, `DOWNLOAD-PAGE`, `S1-CARD`, `S5-CARD` (V11)
- [ ] `ARCH-10-*.md` and `ARCH-11-*.md` in the questions folder (V7)

## Security Domain

`security_enforcement` is absent from `.planning/config.json` (keys: mode, parallelization, commit_docs, model_profile, workflow, granularity, review, git, graphify): treated as enabled; `nyquist_validation` is `true` [printed].

| ASVS | Applies | Control |
|---|---|---|
| V2 Authentication | yes | recovered address must equal the sign-in address at signing time (D-02) |
| V3 Session | yes | one-use challenge per record and account |
| V4 Access Control | yes | one reader check decides who sees salt, details, download; no admin bypass (G1) |
| V5 Input Validation | yes | typed data rebuilt server-side from the record, never taken from the client |
| V6 Cryptography | yes | hasher with vectors; low-s; no custom scheme; spec cited |
| V8 Data Protection | yes | salt, erasure, copies (C7) |

| Threat | STRIDE | Mitigation |
|---|---|---|
| Signature replay across record, site, network | Spoofing | domain plus answer number; first write wins |
| Signature malleability changes fingerprint | Tampering | low-s refused, never normalised |
| Guessing a private fingerprint | Information disclosure | secret salt; keep it out of the copy to read (C7) |
| Over-claiming the record | Repudiation | proves / does not prove paragraph; ARCH-11 |
| Fee wallet hot key posts false fingerprints | Tampering | single-purpose key, caps; the check reads from = to = published address |
| Count and time of anchors | Information disclosure | accepted by ruling (D18 addendum) |

## Sources

### Primary (`Read` this session)
- `CT/siwe_login/src/Siwe/SignatureVerifier.php:1-69`, `.../Service/SiweMessageValidator.php:178-247`; `user.settings.yml:10-14`; p40 `tests/fixtures/decision-record.json:1-80`; `SiteExporter.php:55-76`; `RULINGS-REGISTER.md:136-137`; `05-CONTEXT.md`.
### Printed (`sed`/`grep`/`python`, not `Read`)
- p40 `40-CONTEXT.md`, `40-P253-ANSWERS.md`, `40-03..06-PLAN.md` (lines cited); `25.3-CONTEXT.md`; `43-CONTEXT.md` D-27; `SiweNonceStore.php`; `ExportSwitch.php`; register rows; `research/PITFALLS.md`, `STACK.md`; `BUILD-GUIDANCE-1124.md`; phase 1 and 3 files; question files ARCH-07, ARCH-08.
### Secondary (summarising fetch)
- eips.ethereum.org EIP-712, EIP-2, EIP-2028, EIP-7623; docs.optimism.io/stack/transactions/fees; blog.ethereum.org Pectra posts (via search); MetaMask docs (no confirming text for A2).

## Metadata

**Confidence breakdown:** standard stack MEDIUM (versions as read by STACK, not re-checked); architecture MEDIUM (plans read, code mostly unwritten); pitfalls MEDIUM; nothing HIGH without a run.
**Not done by design:** no `research-store put`, no commit (they write outside the one allowed file); no run of the product, chain, wallet or relayer.
**Research date:** 2026-11-24. **Valid until:** 2026-11-26 for the p40, p253 and p43 lane facts (moving hourly); 2026-12-08 for the rest.

## Files written
- `.planning/workstreams/architecture/phases/05-public-consensus-record/05-RESEARCH.md`
