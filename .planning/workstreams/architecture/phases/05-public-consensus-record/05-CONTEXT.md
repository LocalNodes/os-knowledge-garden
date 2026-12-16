# Phase 5: Public consensus record - Context

**Gathered:** 2026-11-24 (late, second lead)
**Status:** Ready for planning
**Mode:** assumptions (one `gsd-assumptions-analyzer`, opus; the lane lead decided each point, H6, H37)

<domain>
## Phase Boundary

Designs on paper D18's public record (REC-01..04): what a member signs and sees, one fingerprint per closed decision paid by the fee wallet, privacy and erasure, and the honest web3-off record, reconciled with 25.3. Builds nothing. v4 phase 40 (p40, branch `p40-consensus-record`) builds signing and anchoring tonight on a test network; p253 (`p253-templates`) builds the decision record itself.
</domain>

<decisions>
## Implementation Decisions

Path roots: `CT` = pinned contrib in `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib`; `C40` = branch `p40-consensus-record`, v4 phase 40 folder; `C253` = branch `p253-templates`, `25.3-CONTEXT.md`. Rulings: D18 (11-24, with the main-branch addendum below), D4, D6, D12, G1, G2, G3, F1, F13, W1, X3, X5, and the visibility ruling (register D19 row, "Lead's decision on that"); quote each from `main:.planning/RULINGS-REGISTER.md` when the record is written (this branch's copy lacks the D18 addendum).

### Batching is ruled, not open
- **D-00:** main's register D18 row adds his words (he said this almost seems like a pro, and feels like a KPI they will want to report anyway): the count of fingerprints is public on purpose, no batching or delay is planned, and it is a figure to report. ROADMAP phase 5 criterion 5 and its owner gate (O4 "a periodic batch") are stale and are corrected by this phase; no batching question is filed (H30).

### Signing (REC-01)
- **D-01 Scheme:** typed data (EIP-712) first; if the wallet refuses, the existing purpose-bound message; both behind one interface; every stored signature names its scheme (L12; C40 D-05, D-29). The sign-in service's own behaviour is spike S1 (his credential, H4).
- **D-02 What is signed:** domain name "LocalNodes decision record", version = record schema version, chainId, site = hash of the site UUID; message: group uuid, record uuid, text hash, answer number, choice (agree, stand aside, block), keccak of the exact reason bytes. Checks: low-s only and never normalised (our verifier checks only range, `CT/siwe_login/src/Siwe/SignatureVerifier.php:64-68`); the recovered address equals the sign-in address at signing time; a one-use challenge; sign before save (C40 D-07..D-09; PITFALLS PR7).
- **D-03 Never blocks:** a refusal or no wallet saves the answer unsigned. The step reads "Confirm your answer"; member screens carry no chain words; after anchoring, "How this works" shows "N of M answers were confirmed by the member" (PR4; C40 D-09, D-19; W1, F13).
- **D-04 Ordinary wallets only:** siwe_login refuses contract wallets (`CT/siwe_login/src/Service/SiweMessageValidator.php:170-178`); verify once at signing and store the scheme tag; old answers stay valid after a lost wallet (phase 2 D-11). A contract-signature scheme can be added later behind the same interface.
- **D-05 Field names are member-facing:** the typed-data field names are plain words, because the sign-in prompt may show them (e.g. "Your answer", "Reason", "Decision"); if S1 shows an unreadable prompt, prefer the plain-text message.

### Fingerprint (REC-02)
- **D-06 One per closed decision (ruled):** "closed" is every terminal state: agreed, not agreed, withdrawn, replaced; each gets its own fingerprint, chained to the previous one (C40 D-12, D-30). The figure a site reports counts decisions that reached an outcome; withdrawn and replaced are counted separately.
- **D-07 What is anchored, one rule:** every closed record in `localnodes_consensus` (consensus, the site majority method later, and meeting reports kept as records there). Not anchored: quick polls; a vote on the public voting service (its public record is the voting service plus the on-chain vote module; D18's correction says "with a public record" is already true for those). The phase 3 D-06 seam reports both kinds; the anchor runner reads only consensus records.
- **D-08 Anchor:** plain calldata in a self-send from the fee wallet (tag `LNDR`, version byte, fingerprint: 37 bytes) behind an anchor interface; EAS is a later adapter where officially deployed; no new contract (L13; C40 D-15..D-17). A missing or empty fee wallet leaves the anchor pending; nothing claims it is anchored. The real network waits on F16.
- **D-09 What it proves:** this exact record, with its salt, existed by the block time, and a later change would show. It does not prove the roster was right, every answer was in before close, a wallet is one person, the site was honest at close, or that the decision was carried out. Limit: tamper evidence starts at anchoring, and a self-send has no on-chain "first write wins", so checking rests on the transaction reference and the fee wallet's published address. Members get a download of their decision's record plus its reference from the decision page (p40 has none; handed on). The wording of this paragraph is a public promise, his (H4): **question file ARCH-11**, with this text as the position until he answers. Never "cannot be changed" or "first one wins" (F20).

### Privacy (REC-03)
- **D-10 "Private" follows the decision's own visibility:** (the visibility ruling; C253 R-03), not the group's privacy. Every record is salted anyway, and only the tag and fingerprint go on chain (C40 D-13, D-27, D-28).
- **D-11 Signer addresses:** none on chain (settled). Each answer's signer and the keccak of its signature are inside the fingerprinted struct (C40 D-11), so an outsider can recompute a public decision's fingerprint only if the signers are shown. His question narrows to "does a public decision's page show who confirmed?": **question file ARCH-10**. Position until he answers: counts only on the page (C40 D-19); the full set to readers of the decision; if he says yes, the public page or download lists the confirmers' account IDs; if he wants outside checks without addresses, p40 needs a new encoding with salted per-answer signer commitments.
- **D-12 ARCH-08 while not yet answered:** nothing is blocked and nothing is hidden: every group can still start a published vote, and the vote form states in plain words what goes on the public record (the laptop lead's instruction). Assumption B (members-only and secret groups decide through the site record and pay through approvers) is recorded on paper only, for the design if he picks B; no block, hidden link or private voting path is built meanwhile. If he picks B, the line is "members-only and secret groups" for every phase (phase 2 D-16's token opt-in and p43 D-27.10 aligned to it).
- **D-13 Default visibility of a decision:** the group's usual default under the visibility ruling (supersedes phase 1 D-04's "always group-only"); a missing choice falls back to the most restrictive allowed value (p43 D-27.2).

### Corrections, erasure, moves (REC-03)
- **D-14 Correction:** a new linked record with its own fingerprint; a terminal record never changes (C40 D-14; C253 D-08, D-10).
- **D-15 Erasure:** the fingerprinted bytes hold only hashes and opaque member references (C40 D-11), so text can be erased while the fingerprint still checks; erasing a whole record deletes the record and its salt, leaving an unlinkable value on chain. Open Social blocks rather than deletes a cancelled account by default (`social/config/install/user.settings.yml:13`). (withheld from the public copy: a legal question) (TODO-MAP item, not a question file). Per-answer redaction (salted leaves) stays deferred.
- **D-16 Moves and exports:** the salt, signature rows, transaction references and earlier fee-wallet addresses travel in the encrypted copy to move (X3); public decisions travel with their salt in a copy to read; the check accepts earlier fee-wallet addresses. Today `localnodes_platform/src/Export/SiteExporter.php` has no decision handling and p40 keeps the salt in the database only: handed to v4.

### Web3 off and 25.3 (REC-04)
- **D-17 Web3-off record:** no signatures, no anchor; every answer "unsigned"; the record is "kept by this site", never called public or on-chain. **No hash chain** is promised: a plain site record (honest; nothing to build). A core hash chain stays a later v4 idea, unowned and not promised.
- **D-18 Web3 turned on later:** forward only. The anchor runner's closed-at cursor is set at the moment web3 is enabled, so past unsigned decisions are not anchored in a burst (p40 `40-05-PLAN.md:176-178` sets no such start; handed to p40 via BUILD-GUIDANCE §3).
- **D-19 Reconciliation table:** C253 D-05 → D6 via R-04 (two-thirds of the opening roster); D-07 → D4 via R-05; D-13 → G3, D18 and the visibility ruling via R-03. Kept from D-13: no admin or bypass path (G1); the honesty line "server operators can technically reach stored data; promise no stronger privacy or secret ballot" (G2); consensus content stays out of search and the assistant, even for public decisions, until a later decision (todo `2026-11-11-assistant-cite-consensus-outcomes.md`).

### Claude's Discretion
- Layout of the reconciliation and paper-test tables.
</decisions>

<canonical_refs>
## Canonical References
- `ROADMAP.md` phase 5; `REQUIREMENTS.md` REC-01..04
- `main:.planning/RULINGS-REGISTER.md` rows D18 (with addendum), D19, D4, D6, D12, G1-G3, F1, F13, F20, W1, X3, X5
- `MILESTONE-ASSUMPTIONS.md` L12, L13, §4a ARCH-08
- `research/PITFALLS.md` PR1-PR7, M2; `research/STACK.md` (anchor, S1, S5); `research/ARCHITECTURE.md` §7
- Branch `p40-consensus-record` v4 phase 40 CONTEXT D-01..D-32 and plans; branch `p253-templates` 25.3-CONTEXT R-01..R-12; branch `p43-proposals-feed` 43-CONTEXT D-27
- `BUILD-GUIDANCE-1124.md` §3, §6; phases 1-4 CONTEXT (locked)
</canonical_refs>

<specifics>
## Conflicts recorded
1. ROADMAP phase 5 criterion 5 and owner gate are stale on batching (D-00) and on "no ARCH question file applies" (ARCH-08 maps here; ARCH-10, ARCH-11 are new).
2. The ARCH-08 line differed across files → D-12.
3. Signer addresses and outside checking → D-11 (p40 has no download).
4. Web3-off hash chain unowned → D-17 (not promised).
5. Salt not in exports; fee-wallet change breaks old checks → D-16.
6. Default visibility (phase 1 D-04 vs the ruling) → D-13.
7. p40 code_context still lists "anchored methods `[consensus]`" against its own D-30 → noted to p40.
8. `localnodes_consensus` has no decision-record entity yet; fields p40 D-03 and phase 3 D-06 need are requests to p253.
</specifics>

<deferred>
## Deferred / research
- S1 in a real sign-in session (his credential); S5 (EAS per network, cost; OP-stack L1 data fee); how long test-network anchors stay readable; (withheld from the public copy: a legal question); outside timestamping for web3-off sites (not chosen).
</deferred>

---
*Phase: 05-public-consensus-record*
