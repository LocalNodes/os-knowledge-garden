# Pitfalls Research

**Domain:** adding many kinds of group, role tokens, per-group features, Community Safe, public consensus record, real-money funding rounds, a directory and federation to an existing Drupal / Open Social + Safe / Hats / Snapshot product (LocalNodes, milestone A1.0 "Architecture for every kind of group")
**Researched:** 2026-11-24
**Confidence:** MEDIUM overall. HIGH on what our own code and the pinned contracts do (read in source). MEDIUM on Drupal Group behaviour (docs served were 4.0.x, our pin is 2.3.2). LOW on money-transmission law and on how WaaP signs (not found).

How to read this file:

- **Phase** means an architecture phase, using the brief's nine areas as a provisional numbering because no ROADMAP exists in this workstream yet: P1 group kinds and templates, P2 roles, P3 per-group features and one way to spend, P4 Community Safe and handover ladder, P5 public consensus record, P6 funding rounds, P7 directory, P8 federation and hubs, P9 end-state paper test and hand-off. Rename if the roadmap numbers differ.
- This milestone writes no code. "Prevention" therefore means the decision the phase's `CONTEXT.md` must record, the paper test that proves it, and a note to hand to the build lane. Where a fix is spending, real money, a public promise, legal or credentials, prevention is a question file to the owner (H4), not a build.
- **Severity** follows H11 (Critical = losing or double-charging money, one group's content leaking to another, internal text shown to a member) plus a false public claim (F20, W5). Major = rewrite or rework of a designed part. Minor = costs a day, not a phase.
- **VERIFIED** = read in our source, the pinned contract source, or a primary document in this session, or cited from the sweep (`SS`), which read it on hub main `52ea0d90`. **UNVERIFIED** = inference, a secondary source, or not found. Nothing section 1 of `MILESTONE-ASSUMPTIONS.md` rules is treated as open here.
- Pitfall ids are this file's own and use prefixes that the register does not use: K (group kinds), R (roles), SP (spend), CS (Community Safe), PR (public record), Q (funding rounds), DR (directory), FD (federation and hubs), FS (feature switches), M (minor), Z (cross-cutting). A bare id such as F9, D17, D18, G1, X5, S9 or W1 means the RULINGS-REGISTER row. Context shorthands such as C253 and C25 mean the 25.3 and 25 CONTEXT files (SS header).
- Short names: `MA` = MILESTONE-ASSUMPTIONS.md; `SS` = SOURCES-SWEEP-1124.md; `VB` = `lead-handoff/VOTE-BYPASS-1120.md`; `QF` = `research/regen-1124/qf-round-options.md`; `FH` = `federation-and-hubs.md`; `NC` = `NETWORK-CHOICE-1112.md`; `DS` = `directory-skeleton.md`; `LAD` = `gtm/package/COMMUNITY-LADDER-1112.md`; `P/` = `html/modules/custom/localnodes_platform/`.

---

## Critical and Major Pitfalls

Each heading carries its severity. CRITICAL follows H11 (losing or double-charging money, one group's content leaking to another, internal text shown to a member) or a false public claim (F20, W5). MAJOR means a rewrite or rework of a designed part, or a failure that blocks members without losing money. The Moderate section below holds cross-checks and wording items; Minor holds day-sized items.

### K1. A second group type is not covered by the private-house guard (hard-coded type ids) [CRITICAL: cross-group leak]

**What goes wrong:** The site's extra protection for private houses decides "private" from an allowlist of type ids plus one field: `P/localnodes_platform.module:191-194` (inside `_localnodes_platform_private_house_access`) treats a group as private only if its bundle is `closed_group` or `secret_group`, or it has `field_flexible_group_visibility` with value `members`. When the group is not private by that test, the function returns `AccessResult::neutral()`, so ordinary Open Social and Group access decides. `P/src/QueryAccess/PrivateHouseQuerySubscriber.php:62-78` repeats the same allowlist in SQL. For a new type with its own visibility mechanism the guard therefore does nothing: G1's narrowing ("site-wide roles cannot read private groups", built and tested for `flexible_group`) and the former-author rule do not apply, so a site manager or other site-wide role the ordinary access path allows can read the new kind's private content, in pages, listings and any retrieval path that relies on the same guard. This is a cross-group leak (H11 Critical) caused by a guard that silently steps aside. It is not shown to signed-out visitors; that depends on Open Social's own access for the new type, which this lane did not check.
**Why it happens:** MA assumption A1 says only one literal comparison to `flexible_group` exists (`GuideController.php:171`). True, but the sweep (SS section B) and a grep (273 hits of the string in `html/modules/custom`) show the type id is also embedded in names: the field `field_flexible_group_visibility`, the role id `flexible_group-group_manager` (`OrganizerCommands.php:434`, `localnodes_import.install:58`), permission strings (`P/localnodes_platform.install:172,220,227,240`), the fund relation switched on for `flexible_group` only (`social_group_treasury.install:48`), and `safe_governance` building the manager role id from the group type (`MembershipQueue.php:182`). Searching for the comparison finds one site; a second type breaks the rest without any error.
**Warning signs:** a new type's groups show no Fund or Votes tab; the manager of a new-type group has no proposer hat; a site manager can open a "members only" group of the new type that they cannot open in a `flexible_group`; the eight `HousePrivate*Test.php` files have no case for the new type; any code that says "if not in the list, not private".
**Prevention (P1):** (a) The decision record names one "is this group private, and who may read it" service that every consumer calls (access hook, query alter, report audience, retrieval), with a deny-by-default answer for a type it does not know. (b) Decide whether a kind is a template on `flexible_group` (recommended starting position, MA A1/L8) or a Drupal type; if a type, the embedded ids in SS section B are the work list. (c) Paper test: for each of the six groups plus the anonymous fellowship, write down what the service answers and which site roles can read.
**Phase:** P1 (decide), P9 (paper test). Build lane: platform.
**Evidence:** VERIFIED (module and SQL lines read this session, including the whole access function; SS B for the other ids).

### K2. Group type cannot be changed after the group exists, so "kind" frozen into the type is permanent [MAJOR: rewrite]

**What goes wrong:** A meetup grows into a guild, a gathering becomes a recurring club, or a house becomes a co-op, and the group cannot change kind. The only route is a new group and a manual move of content, members, fund and roles. With a fund on chain, the Safe and hats belong to the old group.
**Why it happens:** In Drupal Group, content plugins, roles and permissions hang off the group type, and the issue queue still carries an open feature request "Ability to change group type after group creation: update all GroupContent types automatically" (Needs review). The mutable part of a kind is therefore only what lives in per-group data.
**Warning signs:** a template says "this is a Meetup" in the type column; support asks "can we turn this into a guild?"; a design needs a type per kind and also says kinds are editable (U8, G8).
**Prevention (P1):** Keep the kind as editable per-group data (template reference plus per-group switches) and keep the Drupal type coarse. If the milestone still picks one type per kind, the decision record must state in plain words that a kind cannot change and say which kinds are most likely to need to (G8: no exclusions, so any).
**Phase:** P1.
**Evidence:** UNVERIFIED for pin 2.3.2 (issue-queue listing found by web search; ctx7 served 4.0.x docs, which show plugins installed per group type). The same gap applies to FS1; re-check both against the 2.3.2 source before the discuss.

### K3. A template that only ever applies once drifts from the groups made from it (config divergence) [MAJOR: rework]

**What goes wrong:** A template changes (a better default for "meetup") and nothing happens to the fifty meetups already made, or worse, something does and silently overwrites a group's own rules (D3: the group's rules change only by decision). Two groups of the same kind end up with different shapes, and nobody can say which is "the template".
**Why it happens:** C253 D-03 allows one template application per Group. `CLAUDE.md` forbids `hook_update_N()` for config and `drush config:set` in the entrypoint because there are no existing installs. That is right today and stops being right at the first real site ("After launch", `CLAUDE.md`).
**Warning signs:** a template YAML edit with no matching story for existing groups; per-kind wording stored as copied strings in each group; a "reset to template" button that overwrites rules.
**Prevention (P1):** Record, per template setting, whether it is copied at creation (never changes after), referenced (follows the template until the group edits it), or a suggestion. Settings that are a group's rules (D3, F24 small-payment allowance) are copied and only changed by a group decision. Record the post-launch migration route in one line (update hook in the right module, patch, or config split, per `CLAUDE.md`) so the pre-launch "fresh deploy" rule is not mistaken for the end state. Paper test: change a template once and say what happens to the six groups.
**Phase:** P1, with P3 for feature defaults.
**Evidence:** VERIFIED (`CLAUDE.md`; MA C253 D-03 in SS A27).

### K4. Type sprawl and the Open Social upgrade tax [MAJOR: rework]

**What goes wrong:** One Drupal group type per kind (and per label, if the label-to-shape table in TA:131 turns into a type per label) multiplies roles, permissions, fund relations, visibility fields, tests and Open Social patches by the number of types. Open Social's own code for join methods, visibility and group types is written for `flexible_group`; extra types registered through `hook_social_group_types_alter` get only what each module implements for them. Every Open Social release then needs each type checked.
**Why it happens:** `hook_social_group_types_alter` and `hook_social_group_settings_alter` exist in 13.1.0 (`social_group.api.php:26,378`; none implemented by us, SS B) but about 15 non-test Open Social files still compare against `flexible_group` (lane memory note `architecture-for-all-group-kinds.md`, "re-check before relying"). The 4.0.x Group docs use "relationship" names where our code uses `group_content` (e.g. `P/localnodes_platform.module:184`), so the contrib line also moves under us.
**Warning signs:** a patch in `patches/` for every new type; a permission matrix that needs a new row of 20+ cells per type; "just add a type" estimates under a day.
**Prevention (P1):** Cap the number of Drupal types by the number of distinct permission shapes, not by kinds or labels (TA:131: labels map to a few shapes). Any type beyond `flexible_group` needs a patch plan under the "someone else's code" rule (`patches/` plus `patches/issues/<name>.md`). Count the cost in the phase 1 comparison, as A1/A2 already warn.
**Phase:** P1.
**Evidence:** VERIFIED (code, SS B); UNVERIFIED (the "about 15 files" count comes from a lane memory note).

### R1. Roles drift between site and chain, and the member sees one thing while the vote counts another [MAJOR]

**What goes wrong:** The site says "you are a member" or "you are a proposer" and the vote refuses them, or the reverse: a person removed on the site still holds a hat on chain and still votes or proposes.
**Why it happens:** The member hat is queued on joining and minted only after the group's voting is ready and the Safe owners sign a batch (`safe_governance_group.module:87-124,139`; `MembershipQueue.php:89-127,289-298`; MA A5). Snapshot reads the chain, not the site: the `hats-protocol-hat-id` strategy calls `isWearerOfHat` at the proposal's block (NC section 3). Leaving, manager changes and removals (`left()`, `:195`; manager role to proposer rows `:218-250`) need another signed batch. Until owners sign, site and chain disagree, and an eligibility module can also revoke on chain with no site event (Hats: "When a Hat is revoked, its token is burned").
**Warning signs:** "I joined but can't vote" tickets; a joined-members count different from a hat-wearer count; a manager demoted on the site who can still propose.
**Prevention (P2):** One direction: the site's Group roles are the source of truth, the chain is a mirror (MA A8), and eligibility must be read from one place per purpose: who may respond, who may vote, who may spend. Record for each the allowed lag and what the member sees during it ("pending", never silent). Add a reconcile read (site list vs chain hat list) to the design, with a named owner for mismatches. Do not read group roles back from chain (MA A8 "if wrong").
**Phase:** P2. Build lane: funds/voting.
**Evidence:** VERIFIED (SS B; NC section 3; Hats README for revoke and burn).

### R2. Role tokens leak who belongs to a private group (membership privacy on chain) [CRITICAL: cross-group leak]

**What goes wrong:** Minting a hat to a member's wallet publishes "this address wears the member hat of group X" on a public chain. For a private house, a tenant union, a mutual-aid group or an anonymous fellowship (W19 stress case) that is exactly the roster G1 and G2 promise not to expose. Because S9 gives each member one sign-in wallet across groups, the addresses also link one person's groups together. A later link from address to person (sign-in message, an ENS name, a public vote) is permanent.
**Why it happens:** `isWearerOfHat` and the mint events are public by design; the Hats README does not address privacy, so treat wearer lists as readable by anyone. Safe owner lists are public too.
**Warning signs:** a design sentence "every member gets a member hat" with no kind condition; a private group with funds on; support questions "who can see I'm in this group?".
**Prevention (P2):** This is a fork for the phase 2 discuss, not a default. The owner-approved model is one member hat per person (SS row 35: "A vote is one member hat per person, not weighted"), and Q1 below makes hat holders the eligible donors, so dropping the member hat for private groups has costs. Options to put to the discuss: (a) mint the member hat for everyone and disclose in the closed "How this works" section that holders are readable on chain (W1: no chain words in labels); (b) for private groups mint only signer and proposer hats and take voting eligibility from the site; (c) per-group addresses if the sign-in service can supply one (not found). Each option is tested on the anonymous fellowship and the tenant union. The lead records the choice with a reason (G1, G2, H11 are privacy matters, not look and flow); the owner is told in the report.
**Phase:** P2, tested again in P9 on the anonymous fellowship.
**Evidence:** UNVERIFIED for wearer visibility (README silent; inference from public ERC-1155-style balance reads and `isWearerOfHat` used by Snapshot's score API, VERIFIED in NC section 3).

### R3. Who pays to mint and burn, on a chain where our relayer cannot pay [MAJOR]

**What goes wrong:** Every join and leave costs gas. F1/F2 say members never pay and the community pays. If the fee wallet is empty, or the chain is one where sponsored sends are off, joins queue forever, nobody gets a hat, nobody can vote, and the site shows "pending" with no cause.
**Why it happens:** The relayer's spend cap counts `gasUsed x effectiveGasPrice + value`, which misses the L1 data and operator fee on Base, Optimism and Celo, so sponsoring is off there until Phase 30 (NC). The fee wallet is a key-held wallet, not a Safe (A14); refilling it by a decision needs a Community Safe (F32), which a web3-off or not-yet-funded site lacks. A 98-hat tree (the owner's own example) means 98 mint transactions per structure and many more per member.
**Warning signs:** a queue of member-hat rows older than a day; fee wallet balance trend down with no alert; a template that ships with more than the member and proposer hats.
**Prevention (P2/P4):** Decision record: (a) the queue's visible states and a "fee wallet low" notice to organisers in plain words; (b) a rule that a template's hat count is part of its cost line; (c) batch mints (the batch already exists, `:30-33`) and a cap per day so a burst cannot drain the wallet; (d) the minting chain is the network chosen in P6/F16 and NC says Gnosis first, Arbitrum second, so cost per member is cents or less on both (NC cost table, an estimate "not measured"). Who funds the first pilots' fee wallets is the owner's call (spending): question file, never assumed.
**Phase:** P2 with P4.
**Evidence:** VERIFIED (NC; SS B); the cost figures are an estimate (UNVERIFIED as measured).

### R4. Lost wallets lock out members, signers and the whole fund [CRITICAL: money stuck]

**What goes wrong:** A member loses access to their sign-in wallet. They cannot respond, vote or sign. If they are a Safe owner, a threshold may become unreachable and the fund freezes. If the sign-in service re-issues a different address, the old hat and old owner seat stay on a dead address.
**Why it happens:** A hat can be moved only by its admin, never by the wearer ("the wearer of a Hat cannot transfer the Hat to another wallet"); only mutable hats can be moved, and top hats can move themselves (Hats README, VERIFIED). So recovery is an admin transaction signed by Safe owners, itself subject to the same lock. A Safe cannot be emptied of owners (`removeOwner` needs `ownerCount - 1 >= threshold` and `changeThreshold` needs 1 to ownerCount, Safe 1.4.1 `OwnerManager.sol`, VERIFIED), so a dead owner stays until a live threshold removes them. The host never holds money (F13), so there is no host recovery.
**Warning signs:** a fund with exactly the threshold number of owners (2-of-2, 1-of-1); an organiser with the only key (the ladder's step 1); a member whose sign-in email changed.
**Prevention (P2/P4):** Record a recovery path per role: member hat (admin re-mint after a decision or organiser action; old hat burned), signer (swap owner by remaining owners), organiser at step 1 (cannot be recovered: so the fund must be small until a second signer exists, which F31 already recommends). A fund's set-up form must show "how many people can lose a key before the fund is stuck" in plain words. Decide in P2 whether hats are mutable (they must be, for this).
**Phase:** P2, P4.
**Evidence:** VERIFIED (Hats README; OwnerManager.sol v1.4.1); UNVERIFIED whether WaaP recovery keeps the same address.

### SP1. A signer pays around the vote: site refusal is not chain enforcement [CRITICAL: money moves around the vote; false claim F20]

**What goes wrong:** The site refuses a direct payment on a voted fund, the page and the landing text say "members vote on each payment", and a threshold of Safe owners signs a fresh `execTransaction` in another client. Members were told something false (F20) or money moved with no decision (F9).
**Why it happens:** Setup keeps existing owners and threshold, installs no guard (`SetupPlanner.php:214-255`, VB section 2), and nothing in the Safe stops owners. Two parallel authorities exist (VB). Neither payment form requires a linked decision (VB section 6). `SignerGuard` is planned only (`BLOCKABLE-PAYMENTS-PLAN.md`, outside audit before real money). A fund's owners can also disable a guard or enable a new module unless the guard protects its own setting (VB section 5).
**Warning signs:** any sentence containing "only", "can't" or "must" about spending that is not backed by a read-back of owners, threshold, guard and enabled modules; a design where "one way to spend" is implemented only by hiding a route.
**Prevention (P3):** The "one way to spend" decision record has two layers, written separately: (1) the site rule (every payment links to an accepted decision with an amount, D17; no direct route) and (2) the chain rule (guard or equivalent), each marked "built / not built". Public wording follows F20 until layer 2 is audited. Removing all owners is not an option (Safe needs at least one). F31 stays a recommendation that needs the owner's word (register); this lane does not restate it as decided and does not assume a question file exists for it. The two paused cards are placed here per L6: voted-fund-refusal defaults the allowance to off ($0), approver-asset-choice follows F12.
**Phase:** P3 (design and wording), later build lane for the guard.
**Evidence:** VERIFIED (VB; F20/F21/F24/F31; Safe source).

### SP2. One decision pays twice, or pays more than it says (double-charging) [CRITICAL: double-charging]

**What goes wrong:** An accepted decision is linked to two payments, or to a payment larger than the decision's amount; or a payment goes through both the approver path and the voted path; or a retried send after a timeout executes twice.
**Why it happens:** Today neither path links to a decision (VB section 6); linking is being designed. The Safe nonce prevents replay of one signed transaction but not two distinct payments citing one decision.
**Warning signs:** no "spent against this decision" total; a decision page with no remaining amount; a payment with no decision id; two payment rows with the same decision and recipient.
**Prevention (P3):** D17 gives every money decision an amount; the record must also give a spent total, make the link immutable once owners approve (VB), reject a link to a decision of another group, a hidden, stale or unaccepted one (VB), and state the idempotency key for a send. A decision "to agree a plan" with no amount does not authorise money. Paper test: a house pays rent twice in a month from one recurring decision (what is the amount, what is the period).
**Phase:** P3.
**Evidence:** VERIFIED (D17, VB section 6); the double-link case is UNVERIFIED reasoning.

### SP3. A fund without decisions, or decisions switched off under a live fund [MAJOR]

**What goes wrong:** A group switches decisions off but keeps its fund. With the small-payment allowance off by default ($0, F24) every payment needs an agreed decision, so nobody can pay. Or the reverse: decisions off, allowance turned on, and the fund is a cookie jar with no record.
**Why it happens:** Voting needs a fund today (MA A3), but a fund needing decisions is the new direction (F9, F24). Switches that are independent per feature let a group reach the dead state.
**Warning signs:** a feature matrix with "fund" and "decisions" as independent columns; a payment form that links to nothing when decisions are off.
**Prevention (P3):** Record the dependency as a hard rule: fund requires decisions (and amounts, D17); decisions can stand alone (C253:13). The switch for decisions cannot be turned off while a fund exists, and a fund cannot be turned on without decisions. Both messages are in plain words (W1). Test on the "giving project" and the "market vendor".
**Phase:** P3.
**Evidence:** VERIFIED (F9, F24, MA A3).

### CS1. A handover removes the wrong owner first, or leaves the Safe unable to act [CRITICAL: money locked]

**What goes wrong:** The handover from organiser owners to Group Safes fails midway or in the wrong order: a stale `prevOwner` reverts the transaction, a threshold above the remaining owner count reverts it, or a half-finished run leaves the Safe with a threshold only a vanished organiser can meet.
**Why it happens:** In Safe 1.4.1 owners are a linked list; `addOwnerWithThreshold` inserts at the head (`owners[owner] = owners[SENTINEL]; owners[SENTINEL] = owner`), so every add changes the `prevOwner` of the others. `removeOwner(prevOwner, owner, threshold)` reverts GS205 if `prevOwner` is stale and GS201 if `ownerCount - 1 < threshold`; `changeThreshold` reverts if above `ownerCount` or below 1; the Safe's own address cannot be an owner (GS203). All VERIFIED from `OwnerManager.sol` at tag v1.4.1.
**Warning signs:** a handover script that computes `prevOwner` before the batch runs; a batch with remove before add; no read-back after.
**Prevention (P4):** The ladder's last step is one atomic MultiSend: add every Group Safe, set the target threshold, then remove each organiser, with `prevOwner` read from chain at signing time and re-derived inside the batch order; then a read-back (owners equal exactly the Group Safes, threshold as decided, enabled modules, guard, fallback handler) before the site says "handed over". If it cannot be atomic the intermediate states must each be safe (never remove before the new owners can meet the threshold). Record these as the acceptance test for NEST-01 in `V4-NOTES.md`.
**Phase:** P4.
**Evidence:** VERIFIED (contract source).

### CS2. Nested Group Safes cannot sign through our site, and the effective threshold multiplies [CRITICAL: money locked]

**What goes wrong:** NEST-01 makes Group Safes the owners of the Community Safe. A payment then needs signatures from Group Safes (contract signatures), each of which needs its own humans' threshold. Our site cannot collect or verify those, and a Group Safe with lost signers stops the community. Every nested owner multiplies the chance of lock-out.
**Why it happens:** The pinned `SignatureVerifier` (`safe_smart_accounts` 1.0.0-alpha7, `assertRecovers`) accepts only ECDSA signatures with v 27/28 or 31/32 and throws "bad signature" for v 0 (contract signature) and v 1 (approved hash). Safe itself supports both (Protocol Kit docs: v0 contract, v1 approved hash; "SigningMethod.SAFE_SIGNATURE"). An approved hash "stays approved forever" with no revocation (Safe `approveHash` reference). Safe 1.4.1 contract-signature checks need the inner Safe to answer `isValidSignature`, i.e. carry the compatibility fallback handler; that handler is listed canonical on all nine chains in NC [S]. Whether our own Safe-creation flow sets it on every Group Safe was not checked.
**Warning signs:** the paper design says "owners sign on the site" for a nested owner; a threshold of "2 of 3 Group Safes" with Group Safes at 2-of-2; no test with a nested owner on the real network.
**Prevention (P4):** Decision record: (a) the site shows and tracks nested approvals but signing happens in Safe's own tools until the verifier is extended (a build-lane item, with a security review); (b) threshold guidance keyed to the number of live signers per Group Safe, not just owners; (c) the fallback handler is part of a Group Safe's read-back; (d) per-network hosted nested-signing UI support is listed as UNVERIFIED, so the ladder's last step is never promised on a network where it was not exercised. Group Safes of a single-group site (G6: a single house is a valid site) make a nested layer meaningless: define the end state for one-group sites explicitly (see CS5).
**Phase:** P4.
**Evidence:** VERIFIED (verifier source; NC [S]); MEDIUM (Safe signature types and the permanence of an approved hash, read from Safe docs through search summaries); UNVERIFIED (Safe{Wallet} nested UI per network; handler on our Group Safes).

### PR1. A fingerprint of a private decision lets outsiders confirm its content [CRITICAL: private content leak]

**What goes wrong:** The decision is private ("This house only", G3) but its fingerprint is public. If the fingerprint is a plain hash of a record with a small set of possible contents (a yes/no, a named roster of eleven people, an amount), anyone can guess the record and check the hash. Timing and count also leak: "this group closed three decisions on Tuesday night".
**Why it happens:** A plain hash is binding but not hiding; low-entropy inputs fall to exhaustive guessing (blockchain data-privacy guidance, SOBA paper, commit-reveal sources, found by search). One fee wallet posting for the whole site shows per-site activity; per-group fingerprints show per-group activity.
**Warning signs:** a design line "hash(record)" with no salt; fingerprints posted the moment a decision closes; per-group event topics.
**Prevention (P5):** Record: a random secret salt per record, kept with the record and in every export, so that the fingerprint reveals nothing alone; a canonical serialisation spec (field order, normalisation, version number); and a decision on timing metadata (D18's text is one fingerprint per closed decision paid by the fee wallet; posting a periodic Merkle root instead would hide timing and count but changes the ruling's wording, so it goes to the owner as an option, not a lead decision). A Merkle layout with one leaf per response also supports redaction (rules are the group's own, register D3). Private-group wording follows D18 exactly: "private, but a later change would show".
**Phase:** P5.
**Evidence:** VERIFIED (D18); UNVERIFIED as to the best construction (general guidance, no source specific to this system).

### PR2. Claiming more than a fingerprint proves [CRITICAL: false public claim]

**What goes wrong:** The site says "public, reviewable record" and members read "this decision was fairly reached". A fingerprint proves only that a record existed in exactly this form at the block time and has not changed since. It does not prove the roster was right, that every response was included before close, that the signers are who the account says (a wallet is not a person), that the site was uncompromised at close, that the decision was carried out, or that anyone kept a copy to compare.
**Why it happens:** Today a consensus record is a database row someone with database access could change unnoticed (`owner-rulings-1124.md` new-3). Anchoring fixes that single weakness. The "once terminal, a round is immutable" rule is site code only (FH). The landing line "with a public record" is true for payment votes only until this is built (same file).
**Warning signs:** public copy using "tamper-proof", "verified" or "on the blockchain" (W1 and W5 also forbid chain words); no export of the full record to members; no published verification procedure.
**Prevention (P5):** The decision record includes a "what this proves / does not prove" paragraph in plain words, used verbatim wherever a visitor reads it (F20 pattern), and a "how anyone can check" procedure that works without our server (the signed responses, the serialisation spec, the fingerprint). Members keep or can download their own signed responses. Wording is a public promise: held for the owner (H4).
**Phase:** P5.
**Evidence:** VERIFIED (register D18; owner-rulings new-3).

### PR3. The record cannot be edited for lawful reasons, and a legitimate edit looks like tampering [MAJOR]

**What goes wrong:** A member leaves and asks to be forgotten, a name changes, a response is redacted for safety (G5), a typo is fixed. Any such change alters the record's bytes and the fingerprint no longer matches, so a lawful correction reads as a forgery; or the group refuses corrections because the record is "on chain".
**Why it happens:** The fingerprint covers "the whole record" (D18). The chain holds the hash, so nothing there can be edited, and members' signatures stay valid forever. Leavers keep reading what they wrote (G4, planned) and the register notes main currently tests the opposite.
**Warning signs:** names or free text stored inside the hashed record; no version field; no policy for erasure requests.
**Prevention (P5):** Hash pseudonymous ids and responses, not display text; keep names outside the fingerprinted bytes; allow a signed "correction" record that points at the old one (new fingerprint, old one stays); decide redaction by per-leaf Merkle proofs. Record the legal question (withheld from the public copy: a legal question) as a question to the owner, who holds legal (H4); do not answer it in the design.
**Phase:** P5.
**Evidence:** UNVERIFIED (design inference; no legal source read).

### PR4. Members cannot sign: wallet UX, key loss, and sites with no wallets [MAJOR]

**What goes wrong:** (a) Non-crypto members face a wallet prompt with hex they cannot read (F13, W1: no wallet, gas, network or token name on any member screen). (b) A member loses their wallet; old signatures must stay verifiable but the address-to-person mapping lives on a site that may delete accounts. (c) Smart-contract wallets verify through EIP-1271, which depends on contract state at check time, so a rotated key can make an old signature fail later. (d) A web3-off site has no wallet at all (A9), so there is nothing to sign with.
**Why it happens:** D18 says members sign "with their sign-in wallet". S9 makes the sign-in service the only sign-in on sites with funds and decisions on, so wallets exist there only. WaaP is "email sign-in, keys held in the service's secure hardware" (QF). Our verifier uses `ecrecover` only (see CS2); how WaaP signs typed data was not found.
**Warning signs:** a sign step that shows a raw message; an acceptance test that uses a test account; a decision close that blocks on a signature a member cannot give.
**Prevention (P5):** (a) The member's step reads as "Confirm your answer" with the plain text of the decision, the typed data hidden behind it. (b) Closing a decision never waits for a signature; an unsigned response is recorded as unsigned and the record says so. (c) Keep the signer address and a signature-scheme tag with each response, and verify at close time, not later. (d) Web3-off sites record decisions without anchoring and the landing and in-product claim is conditioned on that (no false promise). (e) Test signing with the real sign-in service before any promise; it is a credentials/real-service matter for the owner if an account is needed (H4).
**Phase:** P5.
**Evidence:** VERIFIED (S9, F13, W1, verifier source); UNVERIFIED (WaaP signature type; whether a recovered wallet keeps its address).

### PR5. Anchoring cost and the hot-key fee wallet [MAJOR]

**What goes wrong:** One fingerprint per closed decision costs gas every time. A group that closes many small decisions drains the fee wallet that also pays hat mints. A compromised fee-wallet key lets an attacker post false fingerprints or none. A transient failure blocks closing or double-anchors.
**Why it happens:** The fee wallet is a hot, key-held wallet in its own container, created on every site (A14). Network cost ranges from a tenth of a cent (Gnosis) to $1 to $50 (Ethereum) (NC; estimate).
**Warning signs:** fee wallet balance trending down faster than joins explain; a "quick poll" feature feeding the same anchor path (a quick-poll module exists, `localnodes_quick_poll`); anchor retries without an idempotency key.
**Prevention (P5/P4):** Only consensus decisions as defined by register rows D1 and D3 are anchored, not polls; anchoring is a queue that never blocks closing; the contract (or event) is first-write-wins per decision id so a later write cannot replace an earlier one; a daily per-site cap and an alert at a low balance in plain words; fee-wallet refill by a decision is part of F32. Whether the fee wallet is created only where funds are on (open todo, FH) is a P4 decision.
**Phase:** P5, P4.
**Evidence:** VERIFIED (A14, FH, NC).

### Q1. Sybil accounts take the matching pool [MAJOR]

**What goes wrong:** A person creates several member accounts (an email each), gets several sign-in wallets, donates small amounts from each to a project they control, and the quadratic formula multiplies the match.
**Why it happens:** QF's "sybil control comes free, because voters are already known members (one WaaP wallet per verified account)" (QF section 9) holds only if "verified" means more than an email loop. Open-join groups and "Whole community" audiences (G3) make joining cheap. Early Gitcoin rounds ran with almost no sybil resistance and the community later moved to cluster matching (COCM) to discount tightly linked donors (Gitcoin blog, via search: self-reported). Human Passport scoring does not fit fresh WaaP wallets (QF).
**Warning signs:** a round's donors with all accounts created in one week; many donors giving exactly the minimum; one project with a large share of donor count but small money.
**Prevention (P6):** Decision record: eligible donors are current member-hat holders of an invited-only group (or admitted by a decision), with a minimum tenure; a per-donor cap per round; a per-project cap on the match (limited pools reduce collusion, "though not as fast as one could expect" per the arXiv result found); a published round table before payout. Do not rely on outside identity scores for fresh wallets. The mechanism choice is the lead's recommendation (our own pages), not ruled; the pool amount and who may fund it are spending: owner.
**Phase:** P6.
**Evidence:** VERIFIED (QF); UNVERIFIED (effect sizes; third-party figures are not used).

### Q2. Collusion between members and projects [MAJOR]

**What goes wrong:** Friends trade donations ("I give to yours, you give to mine"), a project's own team donates through other members, or an organiser steers the round. In a small community this is more likely than technical sybils (QF).
**Why it happens:** QF rewards the count of donors; small groups know each other; real money makes each trade worth something. A project can also join every round, creating repeated-game incentives (arXiv paper found by search).
**Warning signs:** reciprocal donation pairs; donors whose only donations are to two projects; a project whose donors all joined the same week.
**Prevention (P6):** Record: public donor-to-project totals after close (not before, so it cannot be gamed in flight), a conflict rule (a member cannot donate to a project they sit on), a per-group match cap, and a later option for cluster discounting (COCM), noted as not designed here. Who may void a donation, and on what written reason, is a design question for P6 (register D4's written-reason rule covers a block in a consensus decision, not a donation, so it is borrowed as a pattern only); payout is a normal passed decision (td quadratic-funding-rounds, SS A19).
**Phase:** P6.
**Evidence:** VERIFIED (QF); UNVERIFIED (empirical rates).

### Q3. Matching pool custody and the first owners' power [CRITICAL: money custody]

**What goes wrong:** The pool sits in the Community Safe while its owners are still the organisers (the ladder's first rungs). One person's key then holds the pool. Or a pool is paid out by a Safe whose owners can pay around the decision to release it (S1).
**Why it happens:** F32 creates the Community Safe at set-up with organisers as first owners; the pool is expected to live there (`community-safe-at-setup.md`: "hold a matching pool"). F9 says no move without a prior decision, but chain enforcement is not built (VB). F31 recommends starting small.
**Warning signs:** a round planned while the Community Safe still has the organiser as sole owner; a pool larger than the community would lose without panic.
**Prevention (P6/P4):** Record a gate: no real-money round until the Community Safe's read-back meets a stated ownership condition for the pool amount (for example at least two independent signers, and the guard layer marked built if the amount is above a stated limit). Every pool amount and release is a money decision with a stated amount (D17). Choosing the amount and ownership condition is spending: question file, not a lead decision.
**Phase:** P6 with P4.
**Evidence:** VERIFIED (F31, VB); gate thresholds are open (owner).

### Q4. (withheld from the public copy: legal work) [MAJOR: owner and legal]

**What goes wrong:** (withheld from the public copy: legal work)
**Why it happens:** (withheld from the public copy: legal work) (A related ruling is withheld from the public copy.)
**Warning signs:** (withheld from the public copy: legal work)
**Prevention (P6):** Prefer designs where members' own wallets pay the project's own Safe directly and the community's own Safe pays the match, so the host never holds money (F13). (withheld from the public copy: a legal question) Write the question file; do not build the real-money round on the lead's say-so. Lead does not decide the legal question.
**Phase:** P6 (question file), with P9 hand-off.
**Evidence:** UNVERIFIED (general sources only; needs counsel).

### Q5. Payout errors that cannot be undone [CRITICAL: money lost or double-paid]

**What goes wrong:** The batch pays the wrong total (rounding in the alpha-scaled formula, six-decimal USDC), a recipient address is wrong or is a contract that rejects the token, the batch fails halfway, or a retry pays twice.
**Why it happens:** QF here is "about 20 lines of maths" run on our own pages with one batch payout from the Safe (QF section 9). Our own compute has no outside audit; Octant's ProperQF has (Spearbit/Cantina, QF section 6), which suggests using its published formula as the specification, not as a dependency.
**Warning signs:** the sum of payouts not equal to the pool in a dry run; recipients entered by hand; no published input table.
**Prevention (P6):** Specify: integer maths in the token's smallest unit with floor rounding and the remainder kept in the pool; recipient addresses are the projects' Safes verified by read-back, not typed; a published input snapshot and result table before the release decision (D17: the amount the decision approves is the total); an idempotency key on the batch; a dry run on practice money in development only (no practice money as a product feature, F28 amended). Independent re-computation by a second person or script before signing.
**Phase:** P6.
**Evidence:** VERIFIED (QF); design is UNVERIFIED.

### Q6. The network is unchosen, and the round's money rails depend on it [MAJOR]

**What goes wrong:** The round is designed on assumptions that fail on the chosen network: no dollar stablecoin that a card on-ramp delivers there, no fee sponsorship for donations, ENS for a Snapshot space only on Ethereum mainnet, or the sign-in service not allowlisting our contracts.
**Why it happens:** F16 keeps real-network registry entries blocked until the owner picks. NC recommends Gnosis (first) and Arbitrum (second), with these open and listed UNVERIFIED there: stablecoin and on-ramp, Reality arbitrator, ENS mainnet name. WaaP's gas tank sponsors only allowlisted contracts per chain and never test networks (QF). F28 assumes members have already worked out how to add real money.
**Warning signs:** round design text naming "USDC" without a network; no line saying who pays a donation's gas (F1: not the member).
**Prevention (P6):** The phase states the dependency on F6/F16 in its first paragraph and gives design options per candidate network, never assuming one. List the four rail questions above as the exit criteria for the owner's network choice.
**Phase:** P6 (also feeds P4).
**Evidence:** VERIFIED (NC, QF); WaaP behaviour via bridge pages UNVERIFIED (inference in QF).

### FD1. A page that becomes private after a hub has copied it [CRITICAL: private content leak]

**What goes wrong:** A page is public, a hub pulls and embeds it, then its audience changes to group-only (G3) or the author deletes it. The hub keeps answering with it and citing it.
**Why it happens:** `ai_search` checks the local entity's access when it answers (`checkEntityAccess`, FH), but a hub holding another site's vectors has no local entity, so there is no check (A18: "a hub cannot cite another site's vectors without new work"). Route B (shared public pair) has the same gap: a point written while public stays until removed.
**Warning signs:** a hub answer citing a URL that 403s for a signed-out visitor; no delete event in the contract between site and hub.
**Prevention (P8):** Record, before choosing route A or B: how a site tells hubs "no longer public" (a short-lived list with a tombstone entry, or push), the maximum staleness stated honestly, and a rule that a hub re-checks the source URL as signed-out before showing a snippet. An audience change in G3 is a delete from the public list at the same moment, in the same transaction as the change. Public wording about deletion follows F20: no "drops out at the next read" claim (FH on AT Protocol).
**Phase:** P8.
**Evidence:** VERIFIED (FH); the contract design is open.

### FD2. Private content enters a shared index [CRITICAL: private content leak]

**What goes wrong:** A bug or misconfiguration in "what is public" writes a private page's vectors to the shared pair, or one site's key can read or delete another's points. Vectors are not safe to expose: embeddings can often be inverted to approximate text (general research, UNVERIFIED here).
**Why it happens:** Qdrant runs with no API key and no published port today (FH, VERIFIED). Row-level payload limits inside one collection were deprecated in v1.16 per a maintainer (FH, M). The site-hash filter in `search_api_solr` is applied by the site itself, so it stops accidents, not a misbehaving site (FH). "Is public" is computed at write time.
**Warning signs:** a shared collection with one write key; points with no site id; a "public" flag computed in more than one place.
**Prevention (P8):** The wall is one collection per site plus a scoped key (FH). Record that the public list is generated from the same signed-out access check as the page (one code path, same as the K1 privacy service), that nothing in a private group is ever written, and that a periodic audit samples hub results against signed-out fetches. Treat "nothing private leaves a site" (A18) as a test, not a promise: public-only is checked by crawling as an anonymous visitor.
**Phase:** P8.
**Evidence:** VERIFIED (FH sources); inversion risk UNVERIFIED.

### FS1. Per-group feature switch leaks permissions (switch off hides, does not close) [CRITICAL: permission leak]

**What goes wrong:** A group turns a feature off (fund, votes, shop, bounty board) and its tab disappears, but the routes, blocks, search results, AI answers, reactions and permissions still work for anyone who knows the URL or already holds the role; or a group of another kind with the feature on can reach it through shared content.
**Why it happens:** Drupal Group installs content plugins per group type, not per group (VERIFIED against the Group docs, group type page "Configure available content"), so a per-group switch is something we build on top. Today "Fund and Votes tabs show by permission whether or not a fund exists" (lane memory note). VB section 5: "hiding a button is insufficient". Open Social and Group permissions are keyed to group type and role, not per group switch.
**Warning signs:** a switch implemented as a CSS or menu hide; a route with no access check on the switch; the switch evaluated in the block but not in the controller or form submit.
**Prevention (P3):** One access service answering "is feature X on for group G" is consulted by routes, forms, blocks, queue workers, search and the AI retrieval pre-filter, with tests that hit each route directly as a member (the VB "direct-HTTP refusal tests" pattern). The decision record lists every surface per feature.
**Phase:** P3.
**Evidence:** UNVERIFIED for pin 2.3.2 (Group 4.0.x docs show plugins installed per group type; same gap as K2); VERIFIED for VB. The surface list is for P3 to complete.

### FS2. Orphaned data and orphaned money when a feature is switched off [MAJOR; CRITICAL if a fund holds money]

**What goes wrong:** A group turns the fund off while it holds a balance, turns decisions off with a decision open, or turns the library off while its documents are still indexed, cited by the assistant, and linked from decisions. The data lingers invisibly, or is deleted with no way back, or the fund's money has no screen.
**Why it happens:** One fund per group (`GroupTreasuryService.php:91`); a Safe and its hats cannot be deleted. Indexed content lives in Solr and Qdrant; the vector store has no type column, so filters are applied in PHP after retrieval (`RelatedContentService.php:55-69`, VERIFIED comment), so stale vectors keep surfacing unless removed.
**Warning signs:** a "disable" action with no check of balance, open decisions or pending payments; the assistant citing a page from a switched-off library.
**Prevention (P3):** Three states, not two: on, "paused" (read-only, hidden from new use, data kept, still indexed only if the group says so), and removed (only for features with nothing at stake). A fund is never "off" while it holds money; it is paused with a visible plain-words note. Switching a feature off triggers de-indexing of its content, and the paper test asks: after the switch, what does a member's assistant still say?
**Phase:** P3.
**Evidence:** VERIFIED (code lines, `GroupTreasuryService`, comment); de-indexing path UNVERIFIED.

---

## Moderate Pitfalls

### K5. Label-to-shape table grows into a type per label

**What goes wrong:** The form "should list what people call themselves, and each label maps to one of a few shapes underneath" (TA:131, offered back, not ruled). Over time every new label gets its own shape, and G8 (no exclusions) means nothing is ever dropped.
**Warning signs:** a new label added with a new row of defaults; more than a handful of shapes; labels that have no shape because "other" was refused.
**Prevention (P1):** Fix a small set of shapes in the decision record, with a rule that a new label must map to an existing shape or justify a new one in a decision. Include an "other" path that is a real shape, not a dead end. Test with the nine extra kinds the owner liked (TA:145) and the gathering (E2).
**Phase:** P1. **Evidence:** VERIFIED (SS A6, A7 rows: TA:131 and TA:145).

### K6. Community templates and group templates overlap

**What goes wrong:** A7 is medium confidence: a community template is a "thin recipe" (default groups, their group template, a few site defaults), and the owner's agreement may not cover it (SS C5). If community templates also carry rules or funds, the same setting lives in two places and they disagree.
**Warning signs:** the same setting (for example a decision rule) present in a community template and a group template with different values; a community template that names funds or rules.
**Prevention (P1):** Each setting has one owner level (site, community template, group template, group). Record it as a table in the decision record. Do not call the thin-recipe shape ruled.
**Phase:** P1. **Evidence:** VERIFIED (MA A7).

### K7. Default templates ship opinions the owner rejected

**What goes wrong:** Old lead text (C25 D-06/D-31 "nothing is preselected"; C253 D-05, D-07, D-13) is copied into templates and contradicts U8, D4, D6 and G3/D18.
**Warning signs:** a template default or help text that quotes C25 D-06, C253 D-05, D-07 or D-13; a block with no written reason in a draft default.
**Prevention (P1/P9):** A checklist step in each phase: before quoting a v4 phase file, check MA section 2's override list. Paper test: a template's defaults read aloud against the register rows.
**Phase:** P1, P9. **Evidence:** VERIFIED (MA section 2).

### K8. Per-kind wording that smuggles exclusions or chain words

**What goes wrong:** Per-kind wording ("This house only" versus "This group only", L9) drifts into exclusions (G8) or exposes technical terms (W1), and a fraternity-type example reintroduces a rejected segment (W12).
**Warning signs:** a label such as "house" shown to a group that is not a house; a wording table with a negative ("not for ..."); chain words in a role name.
**Prevention (P1):** The wording table is a look-and-flow item asked with a mockup (L9), not decided on paper; terms follow the plain-words rule. **Phase:** P1. **Evidence:** VERIFIED (L9, W1).

### R5. A fixed hat tree fits one kind and mis-fits others

**What goes wrong:** The member-plus-proposer tree built for the first pilot is "somewhat opinionated" (owner, LHM note); a woodshop, a tool library or a guild needs different roles, and every added hat is a mint batch plus a Snapshot strategy change.
**Warning signs:** a template that creates hats the group never uses; a hat tree copied from another group's structure; a mint batch growing with each kind added.
**Prevention (P2):** Roles are data per template, mapped from Group roles with a one-to-one rule written down (which Group role produces which hat), minimal tree by default (C25 D-13), advanced path for more (U8). The tree is created lazily when a role is first used. **Phase:** P2. **Evidence:** VERIFIED (SS A32-34).

### R6. Hats tooling dependence on a closing company

**What goes wrong:** Operations rely on the Hats app or docs that are only guaranteed through the end of 2026; subgraph hosting afterwards is unstated.
**Warning signs:** any screen, link or check that calls app.hatsprotocol.xyz, the Hats subgraph or hats-api; a plan item that says "manage hats in the Hats app".
**Prevention (P2):** Nothing on our critical path calls the hosted pieces (NC section 6); the design must not add any: no hat-management screen, no subgraph read. Keep a pinned copy of the Snapshot strategy source as a hedge (NC). **Phase:** P2. **Evidence:** VERIFIED (NC).

### R7. Site roles broader than group roles read private groups (G1)

**What goes wrong:** A new kind's template grants site roles (sitemanager, a "hub reader") that can read private groups, undoing G1's "narrow the roles".
**Warning signs:** a new site role whose description says "can see all groups"; a hub-reader or editor role with group view access; an old `HousePrivate*Test` not extended to a new kind.
**Prevention (P2):** The role decision lists, for each site role, which kinds' private content it can read, with the answer "none by default". Tests like the eight `HousePrivate*Test.php` files extend to each new kind. **Phase:** P2. **Evidence:** VERIFIED (register G1 status).

### SP4. The approver path and voted path coexist in confusion

**What goes wrong:** Members see two payment forms with different rules; some payments have decisions, some approvals; the "one way to spend" question (owner) is unanswered and code is built for both.
**Warning signs:** a Fund page with two payment buttons; support text that explains "which form to use"; a branch that builds the approver path further while the one-way question is open.
**Prevention (P3):** The question file for "one way to spend" is already planned (L8); design both outcomes up to the point they diverge, and keep the approver-asset-choice card on practice dollars only (F12). **Phase:** P3. **Evidence:** VERIFIED (MA A10, L6, L8).

### SP5. Small-payment allowance reappears through a template

**What goes wrong:** A template ships with the allowance on, or a switch sets it silently; the voted-fund-refusal branch still refuses all direct payments with the allowance on (conflict F21 vs F24, register line 313).
**Warning signs:** a template YAML with the small-payment limit above 0; a payment form showing small-payment parts on a group that never turned them on.
**Prevention (P3):** Allowance off by default, $0, as a group rule (F24 amended); a template that ships it on states so in its description and shows 50/200/30 as suggested only after a group turns it on. **Phase:** P3. **Evidence:** VERIFIED (F24).

### CS3. The temporary owner stays, or the host becomes one by convenience [CRITICAL: money held by someone the community did not choose]

**What goes wrong:** An organiser's key stays an owner after the handover; a "recovery" owner for the host is added; an enabled module or guard keeps working after owners change.
**Why it happens:** Owner list is not the only authority: modules and guards persist (VB). The host's fee and relayer key is a separate hot key (A14); SG's `HostPowerCheck` aims to keep the known host out of owners (VB, `HostPowerCheck.php:33-49`).
**Warning signs:** a read-back that lists only owners; an organiser still shown as signer after the handover; a recovery plan that names the host.
**Prevention (P4):** "No temporary owner remains" becomes a read-back list (owners, threshold, modules, guard, fallback handler), run and shown after the handover. The host as owner is excluded by a stated rule; recovery uses a second organiser. **Phase:** P4. **Evidence:** VERIFIED (NEST-01, VB).

### CS4. Community Safe before the network is chosen, and on web3-off sites

**What goes wrong:** F32 says a Community Safe is created at set-up, but F16 blocks real-network entries until the owner chooses; and web3-off sites (the default) have no wallets (A9, S9). Set-up either fails or creates a practice Safe that cannot become the real one.
**Warning signs:** a set-up step that errors on a web3-off site; a Community Safe created on a test network on a site that is meant to be real; a fee-wallet refill rule with no Safe to refill from.
**Prevention (P4):** The decision record states set-up behaviour per condition: web3 off (no Safe, no error, a plain note), web3 on with practice network (a practice Safe, labelled practice, never migrated), web3 on with a real network (created only after the owner's network choice). Who pays creation of a first real Safe is the owner's open yes/no (A13): question file, nothing built on assumption. **Phase:** P4. **Evidence:** VERIFIED (A9, A13, F16).

### CS5. Single-house sites have nothing to hand over to

**What goes wrong:** G6 makes a single house a valid site, so the ladder's "handed over to the groups" has one group whose Safe equals the community's people. Nested layers add cost for no benefit.
**Warning signs:** a single-group site showing a Community Safe and a Group Safe with the same signers; a handover step that has no target.
**Prevention (P4):** Define the end state for one-group sites (the group's Safe is the community Safe, or the Community Safe is skipped), and test it in P9 against the co-op house. **Phase:** P4. **Evidence:** VERIFIED (G6, MA A12).

### CS6. The ladder's non-fund steps are claimed as enforced

**What goes wrong:** Ladder steps 3 and 4 ("protected decisions") are policy with an administrator, not code enforcement; LAD itself says "policy only" for broad server access. Wording turns it into "the community controls".
**Warning signs:** copy such as "your community controls" next to a step whose enforcement is marked policy only; no "enforced by code / chain / promise" column.
**Prevention (P4):** Each step lists "enforced by code / by chain / by promise" in the decision record; public copy only claims the first two after a check (F20). **Phase:** P4. **Evidence:** VERIFIED (LAD T6, step 5).

### PR6. Reconcile 25.3's lead text with D18

**What goes wrong:** C253 D-13 ("no outside-publication path, including opt-in") is built into schemas or tests next to D18.
**Warning signs:** a schema field or test that says consensus records are members-only with no outside path; a private/public flag missing on a decision.
**Prevention (P5):** The decision record restates D18 over D-13 (MA section 2); the paper test reads private and public decisions of a group together. **Phase:** P5. **Evidence:** VERIFIED (MA section 2).

### PR7. Canonical form and replay

**What goes wrong:** Verification fails because two implementations serialise the record differently (key order, whitespace, unicode, amount formatting) or a signature is replayed onto another decision.
**Warning signs:** two verifiers disagreeing on the same record; a signature that verifies against a different decision id; no version field.
**Prevention (P5):** A written canonical form with test vectors (as EIP-4361 vectors were used elsewhere in the repo's plan), a domain-separated typed-data message including decision id, group id, site id and chain id, and a version. **Phase:** P5. **Evidence:** UNVERIFIED (design practice, no source specific to our stack).

### Q7. Practice-round confusion

**What goes wrong:** A member joins a round expecting practice money (F4/F12 for funds) and spends real money, or a developer test round is marketed.
**Warning signs:** a round screen that says "practice" or shows test-network money; a developer test round linked from a page.
**Prevention (P6):** F28 amended: no practice money in rounds; real-money wording follows W1/W5 and F13 (no chain words, amounts in dollars); the first screen states plainly that it is real money. **Phase:** P6. **Evidence:** VERIFIED (F28, QF correction).

### Q8. Outside tools do not fit

**What goes wrong:** A design assumes a deep link to Octant, Giveth or similar works for members with sign-in wallets. QF found it does not (no WaaP on those sites, mainnet fees, role-gated round creation). Gitcoin Grants Stack is shut down and Allo is in maintenance mode.
**Warning signs:** a plan line that says "link to Octant/Giveth"; a design that needs mainnet ETH in a member's wallet.
**Prevention (P6):** Record the findings and the recommended own-pages approach as "lead's recommendation, not ruled"; revisit only against the QF conditions. **Phase:** P6. **Evidence:** VERIFIED (QF, H/M labels).

### DR1. Claim proof by link-back or email domain is weak on shared hosts [MAJOR: impersonation]

**What goes wrong:** A group whose only presence is `user.github.io`, an X account, a Linktree, a Facebook page or a free-mail address is "claimed" by anyone who controls that page or inbox. A domain that lapses passes to a stranger who then passes the email test. A link-back removed after the claim leaves a claimed entry nobody can vouch for.
**Why it happens:** N3 (owner-ruled) fixes the methods: a link back from the group's own site, or an email from its own domain; entry shows "their team", never a person. DS records that some entries have only an X account or github.io links (DS lines on strain; "last checked proves little").
**Warning signs:** claims granted for pages on shared hosts or free-mail addresses; claimed entries whose link-back no longer exists; two claims on one entry.
**Prevention (P7):** Keep the owner-ruled claim method (register N3). Add rules inside it: free-mail and shared-host domains do not count as "their own domain"; the claim shows its proof type and date; re-check the link-back on a schedule and drop to Listed when it fails; a dispute path that a third person can start. Names of individual claimants are kept off the public entry (constraint 5), though an internal audit record must exist, and it is personal data. **Phase:** P7. **Evidence:** VERIFIED (N3, DS); the specific edge cases are inference.

### DR2. Listing people who did not ask to be listed [MAJOR: personal data]

**What goes wrong:** An entry for a tenant union, mutual-aid group, congregation or private fellowship exposes a group of people who have not agreed, and upstream rows carry personal names, handles and private repos (DS lines on personal names; constraint 5). Descriptions are never copied but facts can still identify a person (a sole trader's page is personal data).
**Warning signs:** entries created from upstream rows containing names or handles; a request to remove an entry with no route; sensitive kinds (tenant union, mutual aid, congregation) listed by default.
**Prevention (P7):** Entry states (Listed, Claimed, Has its own site) are still the owner's to answer (register); the design supplies a fast removal route, a "hidden draft" until a source is confirmed (choice 2 is open), and a rule that nothing from a private group's own site ever appears. Strip names and handles at ingest. Whether to list sensitive kinds without asking is a question for the owner (public promises). **Phase:** P7. **Evidence:** VERIFIED (DS); legal view UNVERIFIED.

### DR3. Source licences conflict and the credit is wrong

**What goes wrong:** The upstream repos are MIT, but one folder says MIT while its README says CC BY-SA 4.0; six skill folders are Apache-2.0 (DS). Copying text or the ontology without the correct notice, or treating "unratified" draft terms as stable, makes credit wrong and breaks later when the draft changes.
**Warning signs:** a site credit that names one licence for files with two; copied descriptions; a hidden mapping that follows a draft ontology without a version.
**Prevention (P7):** Use the upstream files only as a lead list and a hidden term mapping, check each entry against the group's own page, never copy descriptions (DS recommendation), and carry the stricter notice when two apply. How the MIT files are credited is the owner's (choice 6): question file. N4's "authors and hosts credited exactly as printed" is a transcription rule; keep a source link for each credit. **Phase:** P7. **Evidence:** VERIFIED (DS licence lines); legal reading UNVERIFIED.

### DR4. Organisation as a Group versus its own record (G13) creates two sources of truth

**What goes wrong:** If an organisation is a Group, directory entries pull in group privacy and role machinery; if it is its own record, a LocalNodes site's own group and its directory entry duplicate name, about and links and drift.
**Warning signs:** the same name stored in a Group and in a directory record; edits to one not showing in the other; a directory screen reading group privacy fields.
**Prevention (P7):** The decision is the owner's (G13). Design both to the point of difference, and for any entity that exists in both worlds (a LocalNodes group that is also listed) name one field-level owner. **Phase:** P7. **Evidence:** VERIFIED (G13).

### FD3. Re-embedding cost and model mismatch

**What goes wrong:** A hub prepares every page again (route A); a model change forces a re-embed of every site's pages; vectors from different models or dimensions cannot sit in one collection. The shared pair (route B) ties every hosted site to one model version.
**Why it happens:** Current index: `gemini-embedding-2`, 3072 dimensions, chunk 384, one collection `knowledge_garden`; "which site role can change [the model] was not verified" (FH). The hub owner pays the AI bill.
**Warning signs:** a hub bill that jumps after a model change; vectors with a different dimension in one collection; no model id stored with points.
**Prevention (P8):** Store model id, dimension and chunk size with every vector; name collections with the model version; re-embed only on content-hash change; a published rule for model changes (new collection, switch over, drop old); estimate cost as pages x sites x changes and put the formula in the decision record (scale unmeasured, FH). **Phase:** P8. **Evidence:** VERIFIED (FH).

### FD4. AT Protocol permanence

**What goes wrong:** Public events published to AT Protocol cannot be reliably retracted; the spec leaves no tombstone and copies by other services can persist (FH). A cancelled event, a mistaken address, or a private venue stays visible. A hub or Beacon is assumed to show them but "0 of 636 outside accounts" appeared in Beacon (unreplicated by the lead).
**Warning signs:** a sync that publishes event descriptions with private venue details; a promise of "removed everywhere"; a site credential stored without a rotation plan.
**Prevention (P8):** AT Protocol is the owner's open question (register) and the lead's view is events first, optional. The record states: publish only what could be printed on a poster; no private venue details; a one-line honest deletion promise (never "removed everywhere"); credentials for each site's account are a credentials matter (H4). **Phase:** P8. **Evidence:** VERIFIED (FH, beacon file with the lead's caveat).

### FD5. Hub ownership, loops and the "nobody owns it" line

**What goes wrong:** A hub has an owner and a bill, which changes the 11-12 line that nobody owns the mixed layer. Hub-to-hub copies create loops and make deletion cascade through every copy.
**Warning signs:** a hub described as owned by nobody; a page copied from hub to hub with no source site id; deletion that works only on the first hub.
**Prevention (P8):** The hub notes are riffs (owner-rulings), not rules; the decision record keeps them as options. Copy between hubs only with source site id and a hop count, and deletion goes to the source's list, never hub-to-hub. **Phase:** P8. **Evidence:** VERIFIED (owner-rulings, FH).

### FD6. FED-01 and FED-03 drift from the new design

**What goes wrong:** FED-01 (cross-node cited answers, discovery through daoURI) and FED-03 (nesting across instances) are written against the old model.
**Warning signs:** FED-01 text that mentions a route the design no longer uses; no "never shared" list; FED-03 nesting that ignores group kinds.
**Prevention (P8/P9):** Restate both against the chosen route and list "what is never shared" as a test. **Phase:** P8. **Evidence:** VERIFIED (FH).

### Z1. Web3-off sites are an afterthought

**What goes wrong:** Every web3 part (hats, Community Safe, anchoring, rounds) is designed for a wallet user and the default site (web3 off) has gaps: a "Votes" tab with no way to count, a sign-in contradiction (S9), a landing claim that is false for it.
**Warning signs:** a feature matrix with no web3-off column; a Votes tab on a site with no way to count; a landing line true only on web3-on sites.
**Prevention (P2-P9):** Each phase's paper test includes a row "web3 off" for every kind (A9, C253:13). **Phase:** every phase; P9 checks. **Evidence:** VERIFIED (A9).

### Z2. Chain words in member text (W1 vs F14)

**What goes wrong:** Role, record and Community Safe screens use "Safe", "hat", "on-chain", "wallet" (W1 forbids it; F14 conflicts in part and stays unpicked).
**Warning signs:** words such as Safe, hat, wallet, on-chain, network or token in a label, button or heading; a "How this works" disclosure missing.
**Prevention (P2-P5):** Chain facts live in one closed "How this works" disclosure; the conflict is left for the owner. **Phase:** all UI phases. **Evidence:** VERIFIED (W1, MA section 1).

---

## Minor Pitfalls

### M1. Stale entries look alive
**What goes wrong:** A directory entry for a defunct group looks current. The owner said EvilTickets and Tradetastic are defunct (owner-rulings-1124); nothing read says they are entries, so treat them only as the kind of case.
**Warning signs:** an entry whose only link is a dormant social account; no "last checked" date.
**Prevention (P7):** Show "last checked" with the date and do not imply activity (DS). **Phase:** P7.

### M2. Quick polls mistaken for anchored decisions
**What goes wrong:** `localnodes_quick_poll` results are shown as "public record".
**Warning signs:** a quick-poll result shown with a "public record" label; the anchor queue receiving poll ids.
**Prevention (P5):** Anchoring applies only to decisions as defined by register rows D1 and D3. **Phase:** P5.

### M3. Event attendee privacy across sites
**What goes wrong:** "Members of the event's group see who is coming; signed-out visitors see the count" (MD:31, no ruler named, SS A25) becomes a public list when the event is published to AT Protocol.
**Warning signs:** an attendee list in a published record; an event record carrying a private address; a count shown in a list a hub can read.
**Prevention (P8):** Publish name, time, place only (Beacon's own stated public set); never attendee lists. **Phase:** P8.

### M4. Test data and demo content in templates
**What goes wrong:** `boulder_demo` or `portland_demo` content leaks into kinds as defaults (instance-specific demo content by `DEMO_MODULE`).
**Warning signs:** demo group names or content in a template; a template that fails on a site without the demo module.
**Prevention (P1):** Templates carry no demo content; demos are applied separately. **Phase:** P1.

### M5. Group-type id in URLs and permission strings
**What goes wrong:** Permission strings such as `create flexible_group group` are changed in one place and not the config in `config/install`, so a fresh install differs from a test.
**Warning signs:** a permission string present in code but not in `config/install`; a fresh install that differs from a migrated one.
**Prevention (P1):** Generate permission strings from the type id in one place; test a fresh install. **Phase:** P1 (note to build lane).

---

## Technical Debt Patterns

| Shortcut | Immediate Benefit | Long-term Cost | When Acceptable |
|----------|-------------------|----------------|-----------------|
| Copy `flexible_group` code for each kind's type | New kind in a day | K1 fail-open privacy, K4 upgrade tax | Never without the one privacy service |
| Template setting copied at creation, no migration note | No update hooks (matches `CLAUDE.md` today) | K3 drift at first real site | Pre-launch only, with the migration line recorded |
| Hide a tab to switch a feature off | Quick | FS1 leak, FS2 orphaned money | Never |
| Plain hash of the record as fingerprint | One line of code | PR1 guessable private decisions | Never for private groups |
| Compute QF off-chain with no published input table | Fast | Q5 unauditable payout | Practice only, not real money |
| Fee wallet pays everything with no cap | Members never pay (F1) | R3/PR5 drain, hot-key risk | Pilot with a small balance and an alert |
| Role tokens for every member of every kind | Uniform design | R2 privacy leak, R3 cost | Only for kinds where role tokens are needed on chain |
| `drush config:set` in the entrypoint | Hides a wrong default | Forbidden (`CLAUDE.md`) | Never |

## Integration Gotchas

| Integration | Common Mistake | Correct Approach |
|-------------|----------------|------------------|
| Safe 1.4.1 owners | Stale `prevOwner`, remove before add, threshold above owner count | Atomic MultiSend with read-back (CS1) |
| Safe nested owners | Expect ECDSA-style signing on our site | Contract signatures (v0) or approved hash (v1); our verifier rejects both today (CS2) |
| Hats | Assume wearer can move their own hat or that wearing is private | Admin-only transfer, public wearing, revoke burns (R1, R2, R4) |
| Snapshot strategy `hats-protocol-hat-id` | Read site roles instead of chain at the proposal block | Chain is read by Snapshot; site shows pending (R1) |
| Sign-in wallet (WaaP) | Assume it works on other sites or sponsors testnets | Only on sites that integrate it; gas tank allowlists origin and contract; testnets not sponsored (QF) |
| Fee wallet / relayer | Assume cap counts full fee on every chain | Not on OP-stack chains (NC); choose accordingly |
| Qdrant | Shared collection with a single key | One collection per site, scoped keys (FD2) |
| `search_api_solr` multisite | Treat `site_hash` as security | It is an accident filter (FH) |
| AT Protocol | Expect delete to propagate | It may not (FD4) |

## Performance Traps

| Trap | Symptoms | Prevention | When It Breaks |
|------|----------|------------|----------------|
| Per-member hat mints one at a time | Join queue backlog | Batch mints (exists), daily cap | A burst of joins (a gathering, a meetup sign-up) |
| Reconcile read of every hat per page load | Slow pages | Cache with a tag, scheduled reconcile | Hundreds of members per group |
| Re-embedding everything on model change | AI bill spike, long job | Content-hash gate, versioned collections (FD3) | Many sites on a shared pair |
| Anchoring every small decision | Fee wallet drain | Cap, queue, only consensus decisions (PR5) | A very active group |

## Security Mistakes

| Mistake | Risk | Prevention |
|---------|------|------------|
| Switch checked in the block, not the controller | Direct URL bypass | One access service, direct-HTTP tests (FS1) |
| Unknown group type treated as public | Private content shown (K1) | Fail closed |
| Hot fee-wallet key reused for other purposes | Drain, false anchors | Single purpose, caps, first-write-wins anchor (PR5) |
| Typed-data signature with no domain separation | Replay across decisions | Domain-separated message (PR7) |
| Claim by shared-host link-back | Impersonation (DR1) | Reject shared hosts and free-mail domains |
| Shared vector index writable by any site | Poisoning, deletion | Scoped keys per site (FD2) |

## UX Pitfalls

| Pitfall | User Impact | Better Approach |
|---------|-------------|-----------------|
| A "pending" state with no reason | "I joined but can't vote" | Plain-words reason and who can fix it (R1, R3) |
| Wallet prompt at decision close | Non-crypto members give up | "Confirm your answer"; never block closing (PR4) |
| Two payment forms | Confusion about rules | One way to spend, or clear labels (SP4) |
| A tab shown, feature off | Dead end | Hide with the switch, show a paused note if money or data exists (FS2) |
| A reassurance about fees nobody imagined | Raises questions (W5) | No such lines; disclosure only |

## "Looks Done But Isn't" Checklist

- [ ] **A second kind of group:** often missing the privacy answer, the fund relation, the role id and the permission strings. Verify with the six groups and the anonymous fellowship in the paper test.
- [ ] **Per-group switch:** often missing route, form, queue, search and AI surfaces. Verify a direct request as a member.
- [ ] **Role mirror:** often missing the pending state and the reconcile. Verify a join, a leave and a manager change end to end on paper.
- [ ] **"No temporary owner remains":** often missing modules, guard and fallback handler in the read-back. Verify the read-back list exists.
- [ ] **"One way to spend":** often missing the chain layer and the spent-against-decision total. Verify both layers are marked built or not built.
- [ ] **Public record:** often missing salt, canonical form, copy for members and a "does not prove" paragraph. Verify each is in the decision record.
- [ ] **Funding round:** often missing the network, the legal question, the pool-ownership gate and payout idempotency. Verify each is a named item.
- [ ] **Directory claim:** often missing shared-host rules, re-check and dispute path.
- [ ] **Federation:** often missing delete on audience change and model/version tags.
- [ ] **Web3-off row:** present for every kind and every feature.

## Recovery Strategies

| Pitfall | Recovery Cost | Recovery Steps |
|---------|---------------|----------------|
| K1 private group shown as public | HIGH | Take the group offline, fix the privacy service, audit access logs, tell members in plain words |
| R4 lost owner wallet | MEDIUM | Remaining owners swap the owner by a threshold-signed transaction; if threshold is unreachable the fund is stuck (no host recovery) |
| CS1 failed handover | MEDIUM | Re-run from the read-back state; if `prevOwner` stale, recompute and retry |
| PR1 guessable private fingerprint | HIGH | Cannot retract an on-chain hash; stop anchoring, switch to salted form, state the exposure |
| Q5 wrong payout | HIGH | On-chain payments are final; correction is a new decision-authorised payment or a clawback by agreement |
| FD1/FD2 private page indexed in a hub | MEDIUM | Delete points and cached snippets at once, rotate keys, audit; AT Protocol copies may remain |
| DR1 wrong claim | LOW | Drop to Listed, re-verify, record the dispute |
| FS2 orphaned fund | MEDIUM | Re-enable in paused state, run a decision to move or return funds (register §FD5§: a leaving group keeps its fund) |

## Pitfall-to-Phase Mapping

| Pitfall | Prevention Phase | Verification |
|---------|------------------|--------------|
| K1 fail-open privacy; K2 immutable type; K3 template drift; K4 type sprawl; K5-K8; M4, M5 | P1 | Paper test: six groups plus anonymous fellowship answer the privacy question; per-setting owner table exists |
| R1 drift; R2 membership privacy; R3 who pays; R4 lost wallets; R5-R7 | P2 | Per-kind row: roles, hats minted or not, recovery path, web3-off behaviour |
| SP1 pay-around; SP2 double charge; SP3 fund without decisions; SP4, SP5; FS1, FS2 | P3 | Two-layer spend record marked built/not built; dependency rule fund requires decisions; surface list per feature |
| CS1 order; CS2 nested signing; CS3 temporary owner; CS4 network and web3-off; CS5 one-group sites; CS6 enforcement wording | P4 | Atomic handover and read-back list in NEST-01 proposed text; set-up behaviour table by condition |
| PR1 guessable; PR2 over-claim; PR3 edits; PR4 signing UX; PR5 cost; PR6; PR7; M2 | P5 | Record form spec; proves/does-not-prove paragraph; behaviour with no wallet |
| Q1 sybil; Q2 collusion; Q3 custody; Q4 legal; Q5 payout; Q6 network; Q7; Q8 | P6 | Question files to owner (legal, pool amount, network); donor eligibility rule; payout spec |
| DR1 claims; DR2 personal data; DR3 licences; DR4 G13 | P7 | Claim rules added inside the owner-ruled claim method (N3 in the register); removal route; credit question filed |
| FD1 audience change; FD2 leakage; FD3 re-embedding; FD4 AT Protocol; FD5 hubs; FD6 FED alignment; M3 | P8 | Delete-on-change contract; anonymous crawl test; model-version tags |
| Z1 web3 off; Z2 chain words; K7 stale text | P9 (checks all) | Every kind row has a web3-off column; register checked line by line |

## Questions that must go to the owner as files (H4), not be decided here

1. Who pays to create a community's first real Safe (host or organiser or community fund) (MA A13; SS §CS1§).
2. The real-money round: who may contribute and receive, any fee, the legal view, the pool amount and the ownership condition for the pool (Q3, Q4).
3. The launch network (F6/F16), with the four rail checks from Q6 as the exit list.
4. Directory: entry states, credit for the MIT files (choice 6), whether to list sensitive kinds without asking (DR2, DR3).
5. AT Protocol events and credentials (FD4).
6. Group kinds and "one way to spend" (already planned, L8).
7. Public wording for the public record and for deletion (PR2, FD1, FD4): wording of public promises.

## Not verified in this session

- Group 2.3.2 source (docs seen were 4.0.x); whether kind can be changed on a group.
- How WaaP signs typed data and whether recovery keeps the same address.
- Safe{Wallet} nested-signing UI per network, and whether our Group Safes carry the fallback handler.
- Whether hats of private groups would be visible to non-chain users (public by chain design, inferred).
- (withheld from the public copy: a legal question)
- Embedding inversion risk and Qdrant behaviour on the real deployment.
- Whether the lead's "about 15 Open Social files compare against `flexible_group`" still holds on 13.1.0.
- The AT Protocol / Beacon results were produced by a research agent and not re-run by the lead (FH, beacon file note).

## Sources

- `.planning/workstreams/architecture/MILESTONE-BRIEF.md`, `MILESTONE-ASSUMPTIONS.md`, `SOURCES-SWEEP-1124.md` (VERIFIED, our files).
- `.planning/RULINGS-REGISTER.md` rows G1, G3-G8, F9, F20, F21, F24, F31, W1, W5, H11 (read; quoted by id).
- `~/Code/localnodes/lead-handoff/VOTE-BYPASS-1120.md`; `laptop-memory-1124/community-safe-at-setup.md`, `architecture-for-all-group-kinds.md` (VERIFIED).
- `.planning/research/regen-1124/qf-round-options.md`, `federation-and-hubs.md`, `beacon-atproto-events.md`, `directory-skeleton.md`, `owner-rulings-1124.md`; `.planning/research/NETWORK-CHOICE-1112.md`; `.planning/gtm/package/COMMUNITY-LADDER-1112.md` (VERIFIED, with each file's own caveats).
- Our code, read this session: `html/modules/custom/localnodes_platform/localnodes_platform.module:184-194`, `src/QueryAccess/PrivateHouseQuerySubscriber.php:62-78`, `localnodes_platform.install`, `html/modules/custom/social_ai_indexing/src/Service/RelatedContentService.php:55-69`; `safe_smart_accounts` 1.0.0-alpha7 `src/Service/SignatureVerifier.php` (via `/home/dev/hub/safe_smart_accounts.git`) (VERIFIED).
- Safe 1.4.1 `OwnerManager.sol`: https://github.com/safe-global/safe-smart-account/blob/v1.4.1/contracts/base/OwnerManager.sol (VERIFIED, primary).
- Safe docs: https://docs.safe.global/reference-smart-account/owners/removeOwner, https://docs.safe.global/reference-smart-account/owners/swapOwner, https://docs.safe.global/reference-smart-account/signatures/approveHash, https://docs.safe.global/sdk/protocol-kit/guides/signatures/transactions (MEDIUM; read through search summaries, signature types v0 and v1).
- Hats Protocol README: https://github.com/Hats-Protocol/hats-protocol (VERIFIED for revoke, transfer and renounce; silent on privacy).
- Drupal Group docs via Context7 `/git_git_drupalcode_org/project_group` (4.0.x; MEDIUM) and the Group issue queue listing found by web search (LOW for 2.3.2).
- Quadratic funding attacks and COCM: https://www.gitcoin.co/blog/leveling-the-field-how-connection-oriented-cluster-matching-strengthens-quadratic-funding, https://gitcoin.co/blog/how-to-attack-and-defend-quadratic-funding/, https://ethresear.ch/t/mechanisms-to-prevent-sybil-attacks-in-on-chain-quadratic-funding-grants/9020, https://arxiv.org/pdf/2010.01193 (LOW to MEDIUM; read via search summaries; Gitcoin's figures are self-reported).
- (withheld from the public copy: legal work)
- Hash commitments of low-entropy data: https://arxiv.org/pdf/2105.01316, https://arxiv.org/pdf/1105.5803 (LOW to MEDIUM; general guidance).

Research seam: `research-plan` was run; four digests were stored with `research-store put` in the user-level cache `~/.gsd/research-cache/` (outside the repo, 24-hour TTL), with confidences set to the seam's tier (LOW for unverified websearch, MEDIUM for context7 and for primary sources read directly). `git status` shows no tracked or repo-side change from the store. Where this file says VERIFIED the claim was read in primary source (our code, contract source, the Hats README) or cited from the sweep, not taken from a search summary.

---
*Pitfalls research for: A1.0 Architecture for every kind of group (LocalNodes)*
*Researched: 2026-11-24*
