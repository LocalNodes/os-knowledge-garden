# Phase 3: Features, decisions without a fund, one way to spend - Context

**Gathered:** 2026-11-24 late (assumptions mode; no person present: the lane lead decided each gate and recorded the reason, H6/H37)
**Status:** Ready for planning (decision-record and hand-off work only; no product code)

<domain>
## Phase Boundary

Fix which features each kind of group gets and what switching them off does; how decisions work with no fund and with web3 off; one way to spend, with every payment tied to an agreed decision and an amount; which money rules the site enforces and which the fund itself enforces; where the two paused money cards resume; and D19, every proposal in the activity feed, under its own visibility. Requirements FEAT-01..06 (`../../REQUIREMENTS.md`). Kinds and the set-up record are phase 1; roles are phase 2; the Community Safe is phase 4; the public record (signatures, fingerprint) is phase 5.

Owner rulings in force (quoted below and in `../../MILESTONE-ASSUMPTIONS.md` §1; never open): ARCH-06 as closed 11-24, F21 note (11-24), D1, D3, D4, D5, D6, D7, D11, D12, D17, D19 with its visibility words (11-24), F8, F9, F12, F13, F24 (amended 11-20), W21 (11-24, narrowing F20), W1, G1, G3. F20 is the lead's rule (11-20), narrowed by W21; **F31 is a recommendation to him, not a ruling** ("RECOMMENDATION to the owner, the leads', not a ruling … Open: needs his word"). Lane decisions L6 and L14 apply.

Path roots: `SG` = safe_governance 1.0.0-alpha3, `GT` = group_treasury 1.0.0-alpha8, `SSA` = safe_smart_accounts (pinned releases, read in the `p253-templates` worktree); `OS` = Open Social 13.1.0 modules; `P` = `html/modules/custom/localnodes_platform`; `P39` = `39-CONTEXT.md` on branch `voted-fund-refusal`.
</domain>

<decisions>
## Implementation Decisions

### Feature matrix and switches (FEAT-01)
- **D-01:** Every per-group feature is switched by **one feature-access service** that reads the group's set-up record (phase 1 D-02: feature switches are live values it owns). States: on, offered (off at start, addable), absent but addable (G8: nothing is ruled out), paused (fund only, D-02), and "not available on this site" when web3 is off (phase 1 D-03). The service guards routes, forms, local tasks (tabs), blocks, queue workers, search and the assistant filter; hiding a tab is never the guard. Switching off hides and keeps the data. Evidence: the only per-group switch today is `field_group_posts_enabled`, checked in a block only, and group editors get past it (`OS/social_features/social_post/src/Plugin/Block/PostGroupBlock.php:80-87`); Fund and Votes are local tasks gated by group-type permissions (`GT/group_treasury.links.task.yml`, `SG/modules/safe_governance_group/safe_governance_group.links.task.yml`, `safe_governance_group.install:22-24`); the fund relation is on for all of `flexible_group` (`GT/modules/social_group_treasury/social_group_treasury.install:48`). Reason: PITFALLS FS1 (a switched-off fund still reachable by URL at `/group/{id}/treasury/propose` or `/votes/new/payment`).
- **D-02:** **A fund is never off while it holds money or a payment is waiting; it can only be paused**: no new proposals, waiting payments can be cancelled, the balance is shown read-only, money leaves only by a decision with an amount; the fund can still receive money and the paused note says so. Decisions cannot be switched off while a fund is on or paused, and a fund cannot be switched on without decisions. Reason: phase 1 D-14; PITFALLS FS2 (money in a Safe with no screen) and SP3 (a fund with no decisions is a cookie jar with no record); with F24's $0 default a fund without decisions can pay nobody.
- **D-03:** The feature matrix (paper test below) is the record's FEAT-01 table: library, events and decisions on for every kind; fund, payment votes and the allowance offered (allowance always off at $0 until a group decision, F24); shop and bounty board later (not planned); funding rounds phase 6; directory entry phase 7; shared public pages phase 8. Meetup fund: offered, off at start; "Evening costs" as its name waits for his look (`LH/MEETUP-DEFAULTS-1120.md:13`); research FEATURES §5.1's "ON small" is not taken.

### Decisions with no fund or web3 off (FEAT-02, O8)
- **D-04:** **`localnodes_consensus` (p253) is every group's decision engine, web3 on or off.** A vote on the public voting service (Snapshot) is one method, available only to a group whose voting is ready on a fund. The method for each decision type (everyday, money, rule change) comes from p253's per-group decision-rules record (25.3 R-04; phase 1 D-02a). "Propose a decision" is one door; the rule's method picks the engine; safe_governance's built "Propose a decision" becomes that method behind the same door, never a second form. Evidence: voting needs a fund (`safe_governance_group.info.yml` depends on `group_treasury`; `VotingSetupForm.php:241-247` "Set up the group fund first."); 25.3 R-01 stores `method` and works without a fund; `governance_proposal` kinds are payment and decision only (`SG/src/Entity/GovernanceProposal.php:65-71`). Reason: one door per purpose (PITFALLS SP4); one engine for the feed, register and spend link.
- **D-04a (ARCH-08, not yet answered):** a vote in any group is published to the public voting service whatever the group's privacy (`ProposalPublisher.php:178`; no privacy check in the web3 modules). Working assumption B (on paper only): if he picks B, members-only and secret groups use the site decision record and approver payments. Until he answers nothing is blocked or hidden; the vote form states in plain words what goes on the public record; nobody builds a block or a private voting path.
- **D-05 (O8):** A fundless group that wants majority votes gets a **site-side majority method in `localnodes_consensus`** ("a share of those who respond", designed in 25.3 and built later, TA1112:35). Until it is built, such a group decides by consensus or meeting reports. A vote on the public voting service without a fund is rejected. Reason: the web3-off row (members have no wallet to sign a vote; `VoteController`), the vote record is keyed to a Safe and network (`SafeGovernance` `UniqueSafeNetwork`), and a "no-money Safe" only for votes would cost a Safe creation and fee-account spend.
- **D-06:** **One read seam** for decisions, extending 25.3 R-02's `DecisionRecordInterface`, returns for any method: id, group, method, type, visibility, state, closed-at, and for a money decision the "up to" amount and asset. The spend link (v4 phase 44), the feed (phase 43), the register and the fingerprint (phase 40) read only this seam; a decision never triggers a payment (D1; 25.3 D-20: reference, never trigger). Every method that closes a decision is anchored (D18; BUILD-GUIDANCE §3: p40 anchors only `consensus` today).

### One door, decision link, allowance, enforcement (FEAT-03, FEAT-05)
- **D-07:** The shared "may this direct payment go ahead?" check is p39's `DirectPaymentRule` in `SSA`, with three inputs: fund voting (decorated by `SG` `FundVoting`), the group's allowance record, and the decision link. **Every direct route calls it server-side:** `GT` `group_treasury.propose_transaction` (`/group/{group}/treasury/propose`); `SSA` `transaction_create` (the personal form, through which a signer reaches a group fund); `SSA` `api_transaction_data`, `api_transaction_sign`, `api_transaction_execute` (check, sponsored and hash branches); `SSA` `api_transaction_status`, which must not hand out signatures for a refused payment (P39 D-08); the `SafeTransaction::preSave()` backstop. Exempt: `gas_sponsor` and `localnodes_web3` (no payment route) and the voted path, which pays through `SG`'s `ExecutionPipeline`, not `safe_transaction`. Evidence: `/home/dev/orch/cards/voted-fund-refusal/RESEARCH.md:22-53`; `SSA/safe_smart_accounts.routing.yml:71,144,160,178,196`; `GT/group_treasury.routing.yml:59`; P39 D-01, D-07, D-08; the pinned `SSA` has no pre-send veto hook (`hook_safe_smart_accounts_send_held` only notifies, `safe_smart_accounts.api.php:113`). This is ARCH-06 as ruled: one "propose a payment" door; before voting is on, approvers pay and each payment links to a decision; once voting is on, direct payments are refused unless the allowance is on.
- **D-08 (L14 detailed):** The **decision link lives on the payment side** as a linkage record in our own code, keyed by the payment (decision id, decision revision, method, asset), read through P39 D-16's plug-in interface (`PaymentDecisionCheckInterface`); no new base field on `safe_transaction` (P39 D-16) and no payment payload on the decision record (25.3 R-06). **Spent total per decision**, in the decision's asset: waiting, approved and sent payments count; refused, cancelled and failed ones free their amount; computed under `GT`'s nonce lock; the link is frozen once anyone approves. Refused links: another group's decision, a stale revision, a decision not agreed, a non-money decision, a used-up decision. A fund that was ever a group's fund stays under group rules after an unlink (fail closed, as P39 D-18 does for more than one group; the unlink route `GT/group_treasury.routing.yml:45` is an organiser action). A passed payment vote is its own decision. Reason: D17 (his remark that an open-ended spending permission is risky), D1, PITFALLS SP2; instalments stay possible.
- **D-09:** **The allowance is a per-group record in the fund-state module** (P39 D-02, `group_spending_rule`). No record, or an unreadable one, means off at $0. **No site setting can turn it on for groups**: site config may hold only the suggested values (50/200/30) shown when a group turns it on; P39 D-04 and D-22 (default in `safe_smart_accounts.settings`, carried through `SafeSettingsForm`) must read only those suggested values (BUILD-GUIDANCE §2, sent to the chief 11-24 late). A template ships it on only by seeding the group's record. Turning it on or changing a limit is written only with a reference to an agreed group decision (F24 amended: "turning it on or changing the limit is itself a group decision"). Reason: F24 ("a group rule, not a site setting"); one administrator flip must not give every group small payments with no decision (PITFALLS SP5).
- **D-10 (FEAT-05, enforcement and wording):** **Enforced by the fund itself:** the approver threshold (the Safe's owners and threshold) and, on a voted fund, a passed vote carried out by the Reality module on chain. **Enforced by the site only:** no direct payment on a voted fund; every payment linked to a decision; the spent total; the allowance limits. Voting setup enables Reality and mints role tokens but installs no guard; owners and threshold stay as they were (`SG/src/Service/SetupPlanner.php:226-243`), so owners can still sign outside the site (the launch-gate todo; PITFALLS SP1; A11). **Wording rule** (F20 narrowed by W21 to literal guarantees; he found it too pedantic): on product screens never write "can only", "cannot" or "enforced" about a site-only rule; true wording: "the people your group chose approve each payment" and, for a voted fund, "members vote on each payment"; no chain words, technical facts only in a closed "How this works" (W1). The on-chain guard is a research flag (Allowance module, Roles modifier, or our own reviewed guard), not a decision here; F31 stays his.

### The paused money cards (FEAT-04)
- **D-11:** **Both paused cards resume in v4 phase 39, on branch `voted-fund-refusal`.** **voted-fund-refusal** needs, before it resumes: the default flipped to off at $0 (P39 D-03, D-04; its RESEARCH line 95 "OWED"); the in-progress tests that assume 50/200/30 rewritten against a test double of the allowance service; the `preSave` exception rewrap fix (P39 D-09); `/status` without signatures (P39 D-08); the allowance and decision interfaces; D-09's site-setting fix; an outside read, then `SSA`, `GT` and `SG` releases and a pin. **approver-asset-choice** (`GT` `0b6951f`) goes under the one door as "coin choice": it needs the H1, M1 and M2 fixes (`c0156bb` red tests) and the label helper (D-15 of that card); the approver path survives because ARCH-06 keeps approvers paying before voting is on (F12: practice dollars). **v4 phase 44** takes the decision check and the spent total (D-08). **Unowned:** merging the two forms (`GT` propose and `SG` `/votes/new/payment`) into one "Propose a payment" form, and the allowance on-switch gated by a group decision (P39 Deferred). Lane proposal: a v4 phase after 44 for both, written to `V4-NOTES.md`; the chief decides.

### D19: proposals in the feed and their guards (FEAT-06)
- **D-12:** A proposal's feed item, page and comments follow **the proposal's own visibility** (public, community or group), capped by what its group allows, defaulting to the group's usual default. D19 (11-24): he said all proposals should show up in the activity feed, for transparency; on visibility, his question (11-24, paraphrased): is that not something each piece of content in an open social group already has, a visibility field with the options public, community or group, and is there a reason to lock the visibility config so users cannot choose? (the register's D19 row records the rule as "Lead's decision on that"; the chief relayed it as his ruling; 25.3 R-03 and p40 D-27 follow it). One reader check (phase 1 D-11's privacy service) decides all three and fails closed for an entity type it does not know. **Not covered today (read from code):** `P/localnodes_platform.module:158-202` covers nodes, posts and their comments and is neutral for any other entity type; `P/src/QueryAccess/PrivateHouseQuerySubscriber.php` is node-only; a proposal is viewable at entity level only with the admin permission (`SG/src/GovernanceAccessControlHandler.php:39-41`) and members reach it by the route permission `view group votes` (`GovernanceAccess.php:219-224`), so core comment access (`CommentAccessControlHandler.php:40-41`) and the stream's related-object check deny members; an activity with a group recipient is checked only against `view all published activity entities` (`OS/custom/activity_creator/src/ActivityAccessControlHandler.php`); the group and explore stream filter knows only node, post, comment and group_content and has no alter hook (`OS/custom/activity_viewer/src/Plugin/views/filter/ActivityPostVisibilityAccess.php:178-257`). **Two leak paths:** the homepage filter's empty OR group for a user with no node, post or comment access (`P/src/Plugin/views/filter/HouseActivityHomepageFilter.php:22-133`; alter point `activity_viewer_personalized_homepage_query`), and comment activities with no recipient group, shown to every verified user (`ActivityPostVisibilityAccess.php:233-237`). The assistant's comment index takes every comment bundle (`P/config/install/search_api.index.social_comments.yml`), so proposal comments are excluded only by accident (`social_ai_indexing` `GroupMetadata.php:105-109`, `ContentVisibilityMetadata.php:24-27`). Search indexes take group, node and profile only, so proposals are out of search. A voted proposal's title and body go to the public voting service when published (`SG/src/Service/ProposalPublisher.php:222-248`), which is why phase 2 D-16 made token voting opt-in for non-public groups. All of this is in BUILD-GUIDANCE §6 for lane p43.
- **D-13:** **One activity per proposal**, its recipient group always set, streams only; created from the one creation event (25.3 R-11: `RoundLifecycle` for decisions; the payment door for payments). p253's R-07 "link-only stream entries" and p43's item must end as one item per decision, never two (BUILD-GUIDANCE §6). The item shows the kind (payment, decision or rule change), title, who proposed, status and, for money, the amount in dollars (F12); never body text, counts, addresses or chain words (W1). Notices stay link-only (D12, 11-12: "Decision notices are short, link only."). The discussion is a new comment type on the proposal, visible to the same people, excluded explicitly from the assistant's comment index; comments never count toward the outcome. With web3 off, only decision proposals appear (no payment proposals exist), and nothing errors.

### Claude's Discretion
- Field names of the linkage record and the feature-access service; the matrix layout; the exact enforcement table layout.

### Folded Todos
- `2026-11-11-payment-page-describes-governance-batches.md` (wording of the one door; D-07, D-10).
- `2026-11-08-payment-recipient-name.md` (payment rows, F26; the linkage record and payment row carry an optional recipient name).
- `2026-11-15-public-comments-drop-decision-ids.md` (decision references in public text: links, not ids; phase 5 too).
- `2026-11-20-LAUNCH-GATE-signers-cannot-pay-around-vote.md` (D-10: site-only rules named as such; the on-chain guard is the launch gate).

### From phase research (03-RESEARCH.md, 11-24 late)
- **C1:** conflict 4 (p39 D-04/D-22 vs F24) is stale: P39 and SSA `6e583eb` now keep only suggested values in the site key `small_payment_suggested`.
- **C2 (D-08):** the nonce lock is SSA's, not GT's.
- **C7 (D-02):** once a Safe exists the fund can only be paused, never off; a paused fund cannot stop a passed vote being carried out on chain.
- **C8 (D-05):** 25.3 stores quorum and threshold numbers but defers the fundless majority engine; this lane's semantics are a proposal handed to p253.
- **C5 (D-12, D-13):** research read the profile stream as having no visibility filter; a live test found that reading wrong for the profile view (views data maps its filter to `ActivityPostVisibilityAccess`; other streams still being checked; FINDINGS, NOT CONFIRMED). Rule kept: a proposal item never gets the `stream_profile` destination, and no comment activity is written without its recipient group. A live test found no leak on the profile view today: the views data maps its filter to `ActivityPostVisibilityAccess` (FINDINGS, NOT CONFIRMED section); the rule for proposals stands.
- **C6:** `ExecutionPipeline` gaps: a third-party execute of a passed payment ends `failed` although the money moved; a native payment can be marked `carried_out` on another payment's receipt (spike S14).
- **S13:** an on-chain guard never sees payments made through the Reality module (Safe 1.3.0 and 1.4.1) and owners alone can remove it, so the allowance is enforced on the site; the chain holds only the threshold and the module (FEAT-05).
</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

- `.planning/workstreams/architecture/MILESTONE-ASSUMPTIONS.md` §1 (Money, Decisions), L6, L14, §4a
- `.planning/workstreams/architecture/BUILD-GUIDANCE-1124.md` §2, §3, §6 (build-time rules for v4 phases 39, 40, 43, 44)
- `.planning/workstreams/architecture/phases/01-kinds-templates-and-the-group-record/01-CONTEXT.md` D-02, D-02a, D-03, D-11, D-14; `phases/02-roles-role-tokens-and-source-of-truth/02-CONTEXT.md` D-02, D-03, D-07, D-16
- `.planning/workstreams/architecture/research/PITFALLS.md` SP1-SP5, FS1, FS2; `research/ARCHITECTURE.md` §5
- `.planning/RULINGS-REGISTER.md` rows D1, D3-D7, D11, D12, D17, D19, F8, F9, F12, F13, F20, F21, F24, F31, W1, W21, G1, G3
- Branch `voted-fund-refusal`: `.planning/workstreams/v4/phases/39-one-door-for-spending-voted-fund-refusal-default-off-and-app/39-CONTEXT.md` (D-01..D-22); `/home/dev/orch/cards/voted-fund-refusal/RESEARCH.md`; `/home/dev/orch/cards/VOTED-FUND-REFUSAL.md`
- Branch `p253-templates`: 25.3-CONTEXT rows R-01, R-02, R-03, R-04, R-06, R-07, R-11; branch `p40-consensus-record` 40-CONTEXT D-02, D-27
- `/home/dev/orch/cards/fund-feed/` (feed look, the owner's); `LH/MEETUP-DEFAULTS-1120.md`
</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- p39's `DirectPaymentRule` with its allowance and decision interfaces; `SG` `FundVoting`, `ExecutionPipeline`; `GT` nonce lock; `HouseActivityHomepageFilter` (our own stream filter with an alter point).
- p253's `RoundLifecycle` creation event (R-11) and `DecisionRecordInterface` (R-02).

### Established Patterns
- Decisions reference payments, never trigger them (D1, 25.3 D-20).
- Private-group guards today: node access hook and node query alter only.

### Integration Points
- Feature-access service on routes, local tasks, blocks, queue workers, search and the assistant filter.
- The one reader check (phase 1 D-11) on `governance_proposal`, activity entities and the new proposal comment type.
- The decision seam (D-06) read by phases 40, 43, 44.
</code_context>

<specifics>
## Specific Ideas

- His words that frame this phase (paraphrased): he asked whether treasury signers should be unable to move money without a prior decision (F9, 11-12); he sees an open-ended spending permission as risky (D17, 11-20); he wondered whether cookie jar features should be enabled via configuration and off by default to keep things simple, and agreed to the answer (F24, 11-20); he thought one replaced the other, with Snapshot, reality.eth, Zodiac or something similar becoming the executor of votes rather than the n-of-m multisig signers, and asked whether that was so (F21 note, 11-24); all proposals should show up in the activity feed for transparency (D19, 11-24); a fund tab everywhere is fine (he saw it as close to core), a Shop tab on every group is not (11-23).
- Feature matrix (paper test; D = on in the template, S = offered, off at start; — = absent but addable (G8); "Later" = not built; "Fund S" means the tab offers set-up and no Safe is created when the template is applied):

| Group | Library | Events | Decisions | Fund | Pay votes | Allowance | Shop | Bounty | Rounds | Directory | Shared pages |
|---|---|---|---|---|---|---|---|---|---|---|---|
| Co-op house | D | D | D consensus | S | S (opt-in, phase 2 D-16) | S, off at $0 | — | Later S | Later S | Later, not listed | Later, join page only |
| Market vendor | D | D | S | S | S | S | Later D | Later S | Later S | Later, optional | Later D |
| Maker space studio | D | D | D | S | S (opt-in) | S | Later S | Later D | Later S | Later, opt in | Later D |
| Meetup chapter | D | D | D (light) | S ("Evening costs", his look pending) | S | S | — | Later S | Later S | Later D | Later D |
| Online guild | D | D | D + votes | D | D (public) | S | Later S | Later D | Later S | Later D | Later D |
| Giving project | D | D | D | D | S | S | — | Later S | Later D | Later D | Later D |
| Web3-off site (every kind) | D | D | D consensus, unsigned | not available on this site | not available | not available | as above | as above | project page only | as above | as above |
</specifics>

<deferred>
## Deferred Ideas

- The on-chain guard (Allowance module, Roles modifier or our own reviewed guard): research flag and launch gate; F31 is his.
- Merging the two payment forms into one "Propose a payment" form and the allowance on-switch by decision: proposed as a v4 phase after 44 (V4-NOTES).
- Shop and bounty board: not planned.
- Exactly-once execution of a passed vote by the Reality module (no site guard found): research flag.

### Reviewed Todos (not folded)
- `todo.match-phase` keyword matches: not in this phase's scope.

### Build-lane conflicts found (recorded, handed on)
1. FEAT-06, ROADMAP phase 3 criterion 3 and BUILD-GUIDANCE §6 said "seen only by people who can see the group": already rewritten to the visibility ruling (11-24 late).
2. p253 R-07 link-only stream entries vs one item per proposal owned by p43 (R-11): BUILD-GUIDANCE §6 asks the two lanes for one item.
3. BUILD-GUIDANCE §2 said "phase 39 leaves the columns"; P39 D-16 uses a plug-in instead: the guidance now follows P39.
4. P39 D-04 and D-22 put the allowance default in site config and a settings form, against F24: BUILD-GUIDANCE §2 now says only suggested values may come from site config.
5. Research FEATURES §5.1 has the meetup fund "ON small": not taken (D-03).
6. The `decision-link` draft's D-20 (a `decision` node) is superseded by p253's `localnodes_consensus` entities; its owner questions Q6, Q8 and Q9 remain on his list; L14 follows Q8's bold option.
7. p40 anchors only `consensus`: BUILD-GUIDANCE §3 now says every closing method is anchored.
8. p43 (no commits) and v4 phase 44 (empty folder): nothing to conflict with yet.

### Unverified (carried to research)
- On-chain guard choice and self-protection (SP1); whether p39's rule plus interfaces is enough as the pre-send hook in an `SSA` release.
- Fundless majority method: quorum and threshold semantics, ties, counting rule (D15 strategy as data).
- Open Social stream internals not read: `ActivityExploreVisibilityAccess`, `ActivityNotificationVisibilityAccess`, `ActivityRow`, the activity message templates for a new comment bundle.
- Whether a private group's proposal on the public voting service can be unlisted.
</deferred>

---

*Phase: 03-features-decisions-without-a-fund-one-way-to-spend*
*Context gathered: 2026-11-24*
