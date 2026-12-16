# Requirements: Open Social AI Knowledge Gardens: v4.0 Safe Group OS → Standard DAO

**Defined:** 2026-11-03
**Core Value:** Group Assistants: each Group feels like it has its own intelligent assistant (from PROJECT.md, unchanged).
**Source brief:** `.planning/gtm/MILESTONE-BRIEF-1103.md`
**Standards research:** `.planning/research/SUMMARY.md`

The milestone is a ladder of three rungs. A rung isn't done until its outside judge passes, and the next rung doesn't start until the one below it is done.

## v1 Requirements

### Rung 1: Safe group OS for one real community

#### Identity / SIWE login (SIWE)

- [x] **SIWE-01**: A SIWE nonce is single-use and bound to the requesting session and address (stored in `PrivateTempStore`). Reusing or replaying it is rejected before signature recovery.
- [x] **SIWE-02**: A login is accepted only when the signed message's domain, URI, chainId and expiry all match what the server expects.
- [x] **SIWE-03**: A user with an EOA wallet can log in. A smart-contract wallet is rejected with a clear "not yet supported" message (fails closed).
- [x] **WAAP-01**: A member with no wallet installed logs in with email or a social account through the WaaP SDK, which acts as a wallet connector. The login is proven by a SIWE signature from the WaaP EOA and verified by hardened siwe_login, so there is one verification path. The sandbox `waap_login` module's address-only `authenticate()` is not used.
- [x] **SIWE-04**: siwe_login's parser and validator pass the pinned `spruceid/siwe` EIP-4361 vectors (`parsing_positive/negative`, `verification_positive/negative`). A replay test, committed before the fix, fails on today's code and passes after it.

#### Security (SEC)

- [x] **SEC-01**: A written threat model covers siwe_login, safe_smart_accounts, group_treasury and the WaaP integration (including the sandbox `waap_login` finding: it logs in on a client-supplied address with no signature proof): assets, trust boundaries, entry points, threats (STRIDE) and the mitigation or accepted risk for each. It's stored in `docs/security/THREAT-MODEL.md` (moved from `.planning/` on 2026-11-05, Tom's option B) and linked from each module's README (siwe_login from 1.0.0-beta7; safe_smart_accounts and group_treasury in their first Phase 21 tags).

#### Operations (OPS)

- [x] **OPS-01**: A written diagnosis confirms which instances Tom stopped on purpose (Boulder, Portland, localnodes-dev), finds why app.localnodes.xyz returns 503, records VPS capacity, and recommends which to boot. Booting a stopped instance is pre-approved by Tom (2026-11-03) and logged.
- [x] **OPS-02**: A staging instance runs the current `main` image, with the deployed image tag recorded, and passes a smoke check (home, search, chatbot answer with sources). It's created only with Tom's OK.
- [x] **OPS-03**: With Tom's OK, Cascadia is moved off its March build onto the verified image, and each dead instance is restarted or retired as Tom decided.

#### On-chain reads and real treasury (CHAIN)

- [ ] **CHAIN-01**: One server-side `EthRpcClient` reads `eth_getBalance`, `eth_call` and `eth_getTransactionReceipt` over JSON-RPC, parsing every value with `brick/math`. An RPC failure shows an explicit error state, never a made-up or silent-zero value.
- [ ] **CHAIN-02**: A Group steward can link an existing Sepolia Safe by address. The Group page shows that Safe's real owners and threshold read on-chain, and mock mode is gone from runtime code.
- [ ] **CHAIN-03**: A Group treasury shows its real ETH and configured ERC-20 balances, with each token's on-chain `decimals()`, a "last updated" time and a manual refresh.

#### Knowledge: import and cited answers (KNOW)

- [x] **KNOW-01**: A steward can bulk-upload PDFs and Word files into a Group. They're indexed and searchable without per-file manual steps.
- [x] **KNOW-02**: A steward can import a list of public web or wiki page URLs into a Group as Topics. Each keeps its source URL, license and attribution line. The P2P Foundation wiki slice from `DEMO-SCRIPT.md` is the first test corpus.
- [x] **KNOW-03**: A logged-in Group member asks that Group's assistant a question and gets an answer that cites only content they're allowed to see. A non-member asking the same question gets no private Group content.
- [x] **KNOW-04**: Citation numbers in an answer are continuous and each points to a real source.

#### Self-serve onboarding (ONB)

- [ ] **ONB-01**: After paying, an organizer sees live provisioning progress and receives a welcome email with a one-time login link (resumes paused v2.0 plan 16-02).
- [ ] **ONB-02**: If provisioning fails, the organizer sees what failed and can retry without being charged again, and an unrecoverable failure is refunded automatically (resumes v2.0 Phase 17).
- [ ] **ONB-03**: A one-page organizer guide takes a new organizer from "logged in" to "uploaded a document and got a cited answer" with no help.
- [ ] **ONB-04**: A pilot organizer redeems a single-use Stripe promotion code that allows exactly one instance. A reused or exhausted code is rejected before checkout and before any provisioning.
- [ ] **ONB-05**: Every community site has terms that make members responsible for having the right to post or import content, a "Report a problem with this page" link on every imported page, and a working takedown process that a steward and the host can act on (Tom, 2026-11-04; pairs with Phase 22 D-24's rights checkbox).
- [ ] **ONB-06**: During sign-up the organizer describes their community in a sentence or two, and the site is set up with topic types suggested for it (an LLM proposes, the organizer edits and confirms). The defaults, plus Phase 22's "Reference" type, apply if they skip it (Tom, 2026-11-04).
- [ ] **ONB-07**: At sign-up the organizer picks how the site's AI is paid for: the LocalNodes default (Gemini, paid tier, capped), their own Gemini key, or their own OpenRouter key (Drupal `ai_provider_openrouter`, account set to Zero Data Retention and `data_collection: deny`, so open models such as DeepSeek run on hosts that keep nothing). A generic OpenAI-compatible endpoint covers self-run gateways. If the chosen provider fails or runs out of quota, the request falls over to a configured backup (Drupal AI 1.4+ `AiExceptionEvent`) instead of erroring. The chat and embedding models are fixed at install, because changing the embedding model means re-indexing (Tom, 2026-11-04).

#### Rung 1 gate (DEMO, GATE)

- [ ] **DEMO-01**: The demo in `.planning/gtm/DEMO-SCRIPT.md` runs end to end on the staging instance with the imported P2P wiki slice, and a recording exists.
- [ ] **GATE-01**: The rung 1 judges pass: (a) the replay test's red run (before the fix) and green run (after) are both recorded, and (b) one organizer who isn't Tom completes self-serve onboarding to a first cited answer without help, observed only through logs and their written feedback.

#### Design bar (DES), added 2026-11-03 (the owner wants it done right and beautifully)

- [x] **DES-01**: Before the first member or organizer screen is built, a design contract (UI-SPEC via `/gsd-ui-phase`) fixes the visual language, components, copy rules and accessibility bar for every v4.0 flow: onboarding, import, treasury, proposals and voting, sanctions, disputes, and exit.
- [ ] **DES-02**: Every member- and organizer-facing screen passes axe-core against WCAG 2.2 AA with zero serious or critical issues, plus a manual keyboard-only and screen-reader pass, in the phase that builds it. The rung 2 gate re-audits all of them together.
- [ ] **DES-03**: The pilot organizer (not Tom) completes each flow unaided: onboarding, import and a cited answer at the rung 1 gate; proposal, vote, treasury, sanction, dispute and exit at the rung 2 gate. Their written feedback is fixed or answered before the gate passes.

#### Network registry and place-free wording (rung 1 additions, 2026-11-04)

- [ ] **CHAIN-04**: Every chain id, RPC URL, contract address and arbitrator comes from a per-community network registry, with no network assumed in code or data. A CI gate blocks literal chain ids and addresses outside the registry and tests, and features are tested on whichever testnet has their parts (Ethereum Sepolia by default, Base Sepolia for the Kleros appeal).
- [ ] **PLACE-01**: Sign-up, onboarding and the organizer guide say "community" for any shared purpose (a neighbourhood, town, watershed, bioregion or online guild) and never assume a place.
- [ ] **PLACE-02**: Location is optional everywhere in the data model, and an online-only community can be created and run end to end.

### Rung 2: Each node is a standard DAO that passes all eight Ostrom principles as built

#### Treasury-aware assistant (TREAS-AI), added 2026-11-05 (Tom)

- [ ] **TREAS-AI-01**: The Group assistant has a read-only treasury tool (balances, owners, threshold, pending and recent transactions) built on CHAIN-01..04. It never writes and never holds a key.
- [ ] **TREAS-AI-02**: Treasury answers are permission-safe (members of the Group only, same rule as KNOW answers), carry an "as of" time and cite the Group fund page, and say plainly when the chain can't be read instead of giving a number.
- [ ] **TREAS-AI-03**: The assistant can draft a proposal into the Group's propose form for a member to review, edit and submit; it never submits or signs. Each later proposal type (beyond a single transfer) adds a drafting template under the same rule.
- [ ] **TREAS-AI-04**: The Phase 22 AI cost, guardrail and prompt-injection rules and the eval gate cover the treasury tool and drafting, with a funding-questions eval set.

#### Group governance (GOV)

- [ ] **GOV-01**: The Group has a Snapshot space on the testnet hub (Sepolia, its own Sepolia ENS name). Its voters are the wearers of the Group's Hats Protocol member hat (one SIWE-linked address per member, one vote each, via Snapshot's `hats-protocol` strategies). The organizer sets quorum, voting period and who may propose at setup.
- [ ] **GOV-02**: The Group Safe has a Zodiac Reality module wired to Reality.eth on Sepolia, with short testnet timeout and cooldown, its arbitrator set to the community panel arbitrator (DISP-04), and the space's SafeSnap execution configured to use it.
- [ ] **GOV-03**: Members see the Group's proposals, their status and how to vote on a Group page built to the design bar (DES-01, DES-02).
- [ ] **GOV-04**: One real proposal passes a Snapshot vote and its transaction executes on Sepolia from the Group Safe through the Reality module, with the receipt confirmed server-side before it shows as executed.
- [ ] **GOV-05**: `OSTROM-CHECK.md` is re-scored as built at the rung 2 gate, with evidence for each principle. The target is 8 of 8, and any principle that falls short is fixed before the gate passes.
- [ ] **GOV-06**: Settings are under proposal control (Ostrom 3, enforced). The Group Safe owns the space's ENS name, the space's `snapshot` record is unset or points to the Group Safe, and the space has no admins, so no individual (the host included) can change settings. The Group Safe signs a settings change only after a passed proposal: the Reality module executes `SignMessageLib.signMessage`, and the Group Safe's fallback handler accepts only messages approved on-chain that way. That handler is the one new contract in v4.0, approved by Tom on 2026-11-04, and it passes an outside security review before any community uses it.
- [ ] **UX-01**: No member pays gas or needs test ETH in any judged flow. Login and Snapshot votes are signatures, and every on-chain send is relayed under GAS-01.
- [ ] **GAS-01**: Each community gets its own sponsor relayer wallet, created automatically at provisioning (a key per instance, stored as an env secret, never in config export). It relays only to that community's allowlisted Sepolia targets, under a per-community spend cap, with balance and cap visible to stewards. It sits behind one interface so a WaaP Gas Tank backend can replace it later (WAAP-F3).

#### Attestations (ATT)

- [ ] **ATT-01**: One "contribution" schema is registered in EAS's SchemaRegistry on Sepolia, with its UID recorded in module config.
- [ ] **ATT-02**: A steward signs a member's contribution attestation in their own wallet, and the community's sponsor relayer submits it with `attestByDelegation`, so the steward pays nothing and stays the attester. The attestation shows on the member's profile with a link to EAS's Sepolia explorer.

#### Community layer (NEST), Ostrom 8

- [ ] **NEST-01**: A community Safe on Sepolia has the Group Safes as its owners, with a threshold the organizers choose at setup, and a Reality module of its own. It's enabled at creation or through nested owner signatures (protocol-kit v8 `SigningMethod.SAFE_SIGNATURE` and `buildContractSignature`). No temporary owner remains, and the host is never an owner.
- [ ] **NEST-02**: A community Snapshot space counts each Group as one voter: each Group Safe wears a hat in the community's Hats tree, and the space uses `hats-protocol-single-vote-per-org` or the plain whitelist. Each Group's community vote is decided by a Group proposal, so its members decide, not its signers, and is then signed by the Group Safe on-chain through its Reality module.
- [ ] **NEST-03**: One community proposal passes and executes on Sepolia from the community Safe through its Reality module, with the receipt confirmed server-side.
- [ ] **NEST-04**: The community publishes an ERC-4824 daoURI whose `membersURI` lists each Group by its Safe's CAIP-10 id and links each Group's own daoURI. This is documented as a LocalNodes convention, since ERC-4824 has no sub-DAO field.
- [ ] **NEST-05**: The community daoURI is registered through DAOstar's Sepolia Summoner with the community Safe as primary address, executed by a community proposal, and the Graph Studio deployment returns it.

#### Graduated sanctions (SANC), Ostrom 5

- [ ] **SANC-01**: At setup, each Group chooses its own sanction ladder: which steps it uses, their durations, and who decides each step. The default steps are a warning, a temporary mute, loss of proposal rights for a set time, and removal by member vote. The ladder is published in the Group's `governanceURI` and changes only by proposal.
- [ ] **SANC-02**: Moderators issue a warning or a timed mute through Open Social moderation and Drupal roles with expiry (`role_expire` 4.1.x, Drupal 10). The mute lifts on its own at expiry.
- [ ] **SANC-03**: Loss of proposal rights removes the member's proposer hat for the set period. Snapshot's proposal validation enforces it, and the right is restored at expiry without a human acting (the mechanism is chosen at plan time from Hats eligibility modules).
- [ ] **SANC-04**: Removal happens only by a passed member vote. Its execution through the Group's Reality module takes away the member hat, so the person leaves the voter list.
- [ ] **SANC-05**: Every sanction step is an EAS attestation under a registered revocable "sanction" schema. Its `expirationTime` matches the sanction's length, it references the case or decision, and it's revoked if an appeal succeeds.
- [ ] **SANC-06**: Moderators are elected by member vote for fixed terms (a moderator hat with a term), so they rotate. An outgoing moderator loses the role automatically at term end.

#### Conflict resolution (DISP), Ostrom 6

- [ ] **DISP-01**: A member files a dispute through a form (parties, what happened, remedy sought). The case record is visible to the parties and panel, and it's built to the design bar.
- [ ] **DISP-02**: A panel of N Group members is drawn at random, excluding the parties and declared conflicts. The draw uses the RANDAO value (`prevrandao`, EIP-4399) of a block number committed before the draw, so anyone can re-check it.
- [ ] **DISP-03**: The panel's decision is recorded as an EAS attestation referencing the case, and any sanction it orders follows the Group's ladder (SANC-05).
- [ ] **DISP-04**: Either party can appeal to the community layer, where a panel is drawn from all Groups. The community Safe owns an instance of Reality.eth's reference `Arbitrator` contract, named as arbitrator in both Group and community Reality modules, so a disputed vote result is settled by the community panel. On networks with Kleros, the panel's decision is posted as a bonded Reality answer by the community Safe and Kleros is the arbitrator (DISP-05).

- [ ] **DISP-05**: Kleros is the last appeal wherever the community's network has it, chosen per community through the network registry, and the full escalation is tested now on Base Sepolia: a Reality answer is disputed past the community panel, Kleros (court on Ethereum Sepolia) rules, the ruling relays to Base Sepolia, and the Reality module acts on it.

#### Connect an existing DAO (CONN), added 2026-11-04

- [ ] **CONN-01**: At setup, an organizer chooses "create new governance" (the default) or "connect what we already have". Connecting deploys no contracts.
- [ ] **CONN-02**: An existing Safe on any registry network connects, with owners, threshold and balances read.
- [ ] **CONN-03**: An existing Hats tree on any registry network connects, with hats mapped to member, proposer and moderator roles and wearers read.
- [ ] **CONN-04**: An existing Snapshot space connects, with proposals and status read and SafeSnap execution detected if configured.
- [ ] **CONN-05**: A Moloch v3 (Baal / DAOhaus) DAO connects: voting members from shares, loot shown as non-voting, proposals and states, avatar Safe, and ragequit shown as the exit right.
- [ ] **CONN-06**: Any framework that publishes an ERC-4824 `daoURI` (for example Aragon OSx) is read through that daoURI, with no framework-specific code.
- [ ] **CONN-07**: Each connected community gets an Ostrom report computed from on-chain facts and labelled "as reported", and LocalNodes' sanction and dispute features are offered where they can work with its existing roles.
- [ ] **CONN-08**: Judge: a real, existing on-chain guild is connected read-only without redeploying anything, and its members, proposals and treasury read correctly.

#### Host independence and exit (HOST), Ostrom 7, checked in code

- [ ] **HOST-01**: Provisioning refuses to finish, and a daily check alerts, if any configured host address is a Safe owner, Snapshot admin or controller, ENS owner or manager, Hats admin or Moloch shareholder at the Group or community layer, for created and connected governance alike. Host addresses are operator keys, separate from Tom's personal member wallet. A test with the host address planted at each position fails before the check exists and passes after.
- [ ] **HOST-02**: Each daoURI publishes the owners and threshold of every Safe and the controller of every Snapshot space, so anyone can verify HOST-01 independently.
- [ ] **HOST-03**: An organizer exports the community's full content and files in open formats in one action, and the export restores on a separate instance.
- [ ] **HOST-04**: In an exit drill, after export and with the host's access removed, the community still runs its Safe, Snapshot spaces, Hats tree and ENS names without the host, tested end to end.

#### ERC-4824 publication (DAO)

- [ ] **DAO-01**: Each Group publishes a public `daoURI` JSON-LD document that conforms to ERC-4824 (pinned spec commit), with empty fields omitted.
- [ ] **DAO-02**: `membersURI` lists, as CAIP-10 ids, only members who linked a wallet through SIWE **and** opted in to being listed.
- [ ] **DAO-03**: `proposalsURI` lists the Group's Snapshot proposals with their status, and `activityLogURI` lists contribution activity, including the EAS attestations.
- [ ] **DAO-04**: `governanceURI` serves the Group's rules as Markdown, including its sanction ladder and dispute process, and `contractsURI` lists the Group Safe, Reality module, Hats tree and arbitrator.
- [ ] **DAO-05**: The Group's daoURI is registered through DAOstar's EIP4824RegistrationSummoner on Sepolia, with the Group Safe as primary address, from a transaction executed by the Safe.
- [ ] **DAO-06**: DAOstar's open-source subgraph, with a `sepolia` network entry added, is deployed to The Graph Studio, and querying it returns the registrations and daoURIs.

#### Rung 2 gate (GATE)

- [ ] **GATE-02**: The rung 2 judges pass, re-run fresh: (a) the DAOstar subgraph returns the Group and community daoURIs, (b) a Group proposal and a community proposal each execute on Sepolia through their Safes, (c) the pilot organizer completes every rung 2 flow unaided (DES-03), (d) a real existing guild connects without redeploying (CONN-08), and (e) the Ostrom check scores as built (GOV-05).

### Rung 3: Two-node federation (spec only)

#### Federation (FED)

- [ ] **FED-01**: A written spec describes cross-node cited answers: how node A's assistant finds and cites node B's public content, how it discovers B (through daoURI), and what is never shared.
- [ ] **FED-02**: A written spec describes cross-node proposal funding: a proposal on node A funded from node B's Safe through B's own Snapshot and Reality flow, using only rung 2 standards.
- [ ] **FED-03**: The spec covers nesting across instances (a region of communities as a third layer, built the way the community layer is built from Groups) and arbitration across networks, including where Kleros fits once LocalNodes leaves Ethereum Sepolia.

## v2 Requirements (deferred)

- **SAFE-F1**: In-app Safe creation (protocol-kit v8) instead of linking a Safe made in Safe{Wallet}.
- **SAFE-F2**: General in-app n-of-m Safe signing and execution for Group treasuries (old v3.0 SAFE-04/05). Only the slice the community layer needs (nested owner signatures, NEST-01) is in v4.0.
- **ENS-01**: Verified ENS reverse resolution for display names (old v3.0 Phase 21).
- **TREAS-02/03, UI-01/02**: Owner-drift indicator and treasury UI polish (old v3.0 Phase 25).
- **DEPS-02**: Remove `web3p/web3.php` from siwe_login. It waits on the upstream release, and nothing in v4.0 needs it.
- **SIWE-F1**: EIP-1271 smart-contract-wallet login.
- **WAAP-F1**: ERC-4337 smart accounts with WaaP as owner (Permissionless.js + Pimlico, per WaaP's recipe). Not needed while the Gas Tank sponsors plain EOA transactions, and it would force EIP-1271 login.
- **WAAP-F3**: A per-community WaaP Gas Tank, set up during onboarding, once LocalNodes moves to a cheap mainnet L2 (the Gas Tank supports Base, Optimism and Arbitrum, among others). The steward's WaaP wallet clicks one button: our page calls `window.waap.portal("project","init",{admin_wallet})`, then `portal("gastank","update",{projectId, settings:{transactions_allowed_to, domains_allowed}})` with the community's own contracts and subdomain, then prompts `portal("gastank","topup")`. Caveats: `portal()` is undocumented (it's what WaaP's own console uses), it needs the steward's interactive WaaP session (no server-side API), a project is one per admin wallet, and there's a 10% fee on ETH funding.
- **WAAP-F2**: Fix or retire the sandbox `waap_login` module (address-only login, MD5 in email verification, optional CSRF).
- **NET-F1**: Choosing the launch network(s). Tom, 2026-11-04: Sepolia is for testing; the live federation will use whatever network(s) make sense at launch. Kleros is built and tested now (DISP-05), and everything is per-community config (CHAIN-04).
- **DISP-F0 (superseded)**: Kleros as the last appeal for Reality.eth questions. Not possible on Ethereum Sepolia: Kleros's direct Reality arbitrator is deployed on mainnet only (plus retired testnets), and its cross-chain proxies serve L2 testnets (Arbitrum, Base and Optimism Sepolia, Chiado, Unichain) with the court on Sepolia. Wire it when the network decision is made.
- **FED-impl**: A federation implementation (rung 3 is spec only).

## Out of Scope

| Feature | Reason |
|---------|--------|
| Mainnet or any real-money chain | Sepolia only until the threat model's open risks are closed. When real money comes, Tom's direction is a cheap network with sponsored gas or account abstraction, so members never pay gas |
| New protocols or custom governance contracts | The brief requires conforming to existing standards |
| UMA oSnap | Not deployed on Sepolia (checked 2026-11-03) |
| A custom voting or arbitration protocol | Hats, Snapshot, Reality.eth's reference Arbitrator and EAS cover every Ostrom mechanism; the one new contract (GOV-06 fallback handler) needs Tom's approval and an outside review |
| Token-weighted voting or a governance token | Membership whitelist only; tokens add economics the brief didn't ask for |
| Restarting or deploying production without Tom's OK | Brief rule; OPS-02/03 carry an explicit approval step |
| Contacting DAOstar, Snapshot or communities from Claude sessions | Tom does all outreach |

## Traceability

| Requirement | Phase | Status |
|-------------|-------|--------|
| SIWE-01 | Phase 19 | Complete |
| SIWE-02 | Phase 19 | Complete |
| SIWE-03 | Phase 19 | Complete |
| SIWE-04 | Phase 19 | Complete |
| WAAP-01 | Phase 19 | Complete |
| SEC-01 | Phase 19 | Complete |
| OPS-01 | Phase 20 | Complete |
| OPS-02 | Phase 20 | Complete |
| OPS-03 | Phase 20 | Complete |
| CHAIN-01 | Phase 21 | Pending |
| CHAIN-02 | Phase 21 | Pending |
| CHAIN-03 | Phase 21 | Pending |
| KNOW-01 | Phase 22 | Complete |
| KNOW-02 | Phase 22 | Complete |
| KNOW-03 | Phase 22 | Complete |
| KNOW-04 | Phase 22 | Complete |
| ONB-01 | Phase 23 | Pending |
| ONB-02 | Phase 23 | Pending |
| ONB-03 | Phase 23 | Pending |
| ONB-04 | Phase 23 | Pending |
| ONB-05 | Phase 23 | Pending |
| ONB-06 | Phase 23 | Pending |
| ONB-07 | Phase 23 | Pending |
| TREAS-AI-01 | Phase 21.1 | Pending |
| TREAS-AI-02 | Phase 21.1 | Pending |
| TREAS-AI-03 | Phase 21.1 | Pending |
| TREAS-AI-04 | Phase 21.1 | Pending |
| DEMO-01 | Phase 24 | Pending |
| GATE-01 | Phase 24 | Pending |
| CHAIN-04 | Phase 21 | Pending |
| PLACE-01 | Phase 23 | Pending |
| PLACE-02 | Phase 23 | Pending |
| DES-01 | Phase 22 | Complete |
| GOV-01 | Phase 25 | Pending |
| GOV-02 | Phase 25 (partial: interim Safe-owned reference arbitrator; panel arbitrator moves in Phase 30, D-07) | Pending |
| GOV-03 | Phase 25 | Pending |
| GOV-04 | Phase 25 | Pending |
| UX-01 | Phase 25 | Pending |
| GAS-01 | Phase 25 | Pending |
| GOV-06 | Phase 26 | Pending |
| ATT-01 | Phase 27 | Pending |
| ATT-02 | Phase 27 | Pending |
| NEST-01 | Phase 28 | Pending |
| NEST-02 | Phase 28 | Pending |
| NEST-03 | Phase 28 | Pending |
| SANC-01 | Phase 29 | Pending |
| SANC-02 | Phase 29 | Pending |
| SANC-03 | Phase 29 | Pending |
| SANC-04 | Phase 29 | Pending |
| SANC-05 | Phase 29 | Pending |
| SANC-06 | Phase 29 | Pending |
| DISP-01 | Phase 30 | Pending |
| DISP-02 | Phase 30 | Pending |
| DISP-03 | Phase 30 | Pending |
| DISP-04 | Phase 30 | Pending |
| DISP-05 | Phase 30 | Pending |
| CONN-01 | Phase 31 | Pending |
| CONN-02 | Phase 31 | Pending |
| CONN-03 | Phase 31 | Pending |
| CONN-04 | Phase 31 | Pending |
| CONN-05 | Phase 31 | Pending |
| CONN-06 | Phase 31 | Pending |
| CONN-07 | Phase 31 | Pending |
| HOST-01 | Phase 32 | Pending |
| HOST-03 | Phase 32 | Pending |
| HOST-04 | Phase 32 | Pending |
| DAO-01 | Phase 33 | Pending |
| DAO-02 | Phase 33 | Pending |
| DAO-03 | Phase 33 | Pending |
| DAO-04 | Phase 33 | Pending |
| NEST-04 | Phase 33 | Pending |
| HOST-02 | Phase 33 | Pending |
| DAO-05 | Phase 34 | Pending |
| DAO-06 | Phase 34 | Pending |
| NEST-05 | Phase 34 | Pending |
| GOV-05 | Phase 35 | Pending |
| GATE-02 | Phase 35 | Pending |
| DES-02 | Phase 35 | Pending |
| DES-03 | Phase 35 | Pending |
| CONN-08 | Phase 35 | Pending |
| FED-01 | Phase 36 | Pending |
| FED-02 | Phase 36 | Pending |
| FED-03 | Phase 36 | Pending |

**Coverage:**
- v1 requirements: 76 total
- Mapped to phases: 76 ✓
- Unmapped: 0 ✓

---
*Requirements defined: 2026-11-03*
*Last updated: 2026-11-03 after v4.0 milestone definition*
