# Phase 3: Features, decisions without a fund, one way to spend - Research

**Researched:** 2026-11-24
**Domain:** the pinned `safe_smart_accounts` / `group_treasury` / `safe_governance` payment paths, the Safe guard and module hooks, the Zodiac Reality module, `localnodes_consensus` (p253), Open Social 13.1.0 activity streams. Decision-record and hand-off work only: no product code, nothing installed, no wallet or money touched.
**Confidence:** HIGH for what the code on file does (read as files this session); MEDIUM for the contracts (read from `master`, not matched to deployed bytecode); no observation for anything that needs a running site or a fork.

Short names as in 03-CONTEXT: `SG` = `safe_governance` 1.0.0-alpha3, `GT` = `group_treasury` 1.0.0-alpha8, `SSA` = `safe_smart_accounts` 1.0.0-alpha7, all read in `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib/`; `OS` = Open Social 13.1.0 in `.../p253-templates/html/profiles/contrib/social/`; `P39` = branch `voted-fund-refusal`. **The P39 module clones are not in git and are moving**: `.../voted-fund-refusal/repos/work/safe_smart_accounts` gained commit `6e583eb` (2026-11-24 07:31 MST) while this research ran, so everything said about "the rule" is as of that commit (`WIP 2cd821d` before it); `group_treasury` is still `b00d3bc` and `safe_governance` `8b8f462`. `git show voted-fund-refusal:<path>` reaches only the planning files, not the code. Tags: values quoted beside a `[VERIFIED: path:lines]` were opened with `Read` this session; "printed" means shown with `sed`/`grep` and is cited as such; web pages were read through a summarising fetch.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions
### Feature matrix and switches (FEAT-01)
- **D-01:** Every per-group feature is switched by **one feature-access service** that reads the group's set-up record (phase 1 D-02: feature switches are live values it owns). States: on, offered (off at start, addable), absent but addable (G8: nothing is ruled out), paused (fund only, D-02), and "not available on this site" when web3 is off (phase 1 D-03). The service guards routes, forms, local tasks (tabs), blocks, queue workers, search and the assistant filter; hiding a tab is never the guard. Switching off hides and keeps the data. Evidence: the only per-group switch today is `field_group_posts_enabled`, checked in a block only, and group editors get past it (`OS/social_features/social_post/src/Plugin/Block/PostGroupBlock.php:80-87`); Fund and Votes are local tasks gated by group-type permissions (`GT/group_treasury.links.task.yml`, `SG/modules/safe_governance_group/safe_governance_group.links.task.yml`, `safe_governance_group.install:22-24`); the fund relation is on for all of `flexible_group` (`GT/modules/social_group_treasury/social_group_treasury.install:48`). Reason: PITFALLS FS1 (a switched-off fund still reachable by URL at `/group/{id}/treasury/propose` or `/votes/new/payment`).
- **D-02:** **A fund is never off while it holds money or a payment is waiting; it can only be paused**: no new proposals, waiting payments can be cancelled, the balance is shown read-only, money leaves only by a decision with an amount; the fund can still receive money and the paused note says so. Decisions cannot be switched off while a fund is on or paused, and a fund cannot be switched on without decisions. Reason: phase 1 D-14; PITFALLS FS2 (money in a Safe with no screen) and SP3 (a fund with no decisions is a cookie jar with no record); with F24's $0 default a fund without decisions can pay nobody.
- **D-03:** The feature matrix (paper test below) is the record's FEAT-01 table: library, events and decisions on for every kind; fund, payment votes and the allowance offered (allowance always off at $0 until a group decision, F24); shop and bounty board later (not planned); funding rounds phase 6; directory entry phase 7; shared public pages phase 8. Meetup fund: offered, off at start; "Evening costs" as its name waits for his look (`LH/MEETUP-DEFAULTS-1120.md:13`); research FEATURES §5.1's "ON small" is not taken.

### Decisions with no fund or web3 off (FEAT-02, O8)
- **D-04:** **`localnodes_consensus` (p253) is every group's decision engine, web3 on or off.** A vote on the public voting service (Snapshot) is one method, available only to a group whose voting is ready on a fund. The method for each decision type (everyday, money, rule change) comes from p253's per-group decision-rules record (25.3 R-04; phase 1 D-02a). "Propose a decision" is one door; the rule's method picks the engine; safe_governance's built "Propose a decision" becomes that method behind the same door, never a second form. Evidence: voting needs a fund (`safe_governance_group.info.yml` depends on `group_treasury`; `VotingSetupForm.php:241-247` "Set up the group fund first."); 25.3 R-01 stores `method` and works without a fund; `governance_proposal` kinds are payment and decision only (`SG/src/Entity/GovernanceProposal.php:65-71`). Reason: one door per purpose (PITFALLS SP4); one engine for the feed, register and spend link.
- **D-04a (ARCH-08, not yet answered):** a vote in any group is published to the public voting service whatever the group's privacy (`ProposalPublisher.php:178`; no privacy check in the web3 modules). Working assumption B: members-only and secret groups are not offered the public vote door; they use the site decision record and approver payments. Assumption only: nobody builds a block or a private voting path until he answers.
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

### Deferred Ideas (OUT OF SCOPE)
- The on-chain guard (Allowance module, Roles modifier or our own reviewed guard): research flag and launch gate; F31 is his.
- Merging the two payment forms into one "Propose a payment" form and the allowance on-switch by decision: proposed as a v4 phase after 44 (V4-NOTES).
- Shop and bounty board: not planned.
- Exactly-once execution of a passed vote by the Reality module (no site guard found): research flag.
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| FEAT-01 | Feature matrix for six groups; what off does | Dependency and state rules, matrix check, gaps (sections "Feature switches" and "Paper test") |
| FEAT-02 | Decisions with no fund and web3 off; fallback for majority | What 25.3 stores and does not specify; lane proposal for the evaluator (C8) |
| FEAT-03 | One door, linked decision with amount, allowance off at $0, no paying twice | Route list, rule shape on file, linkage and spent total, Reality exactly-once (C3, C6) |
| FEAT-04 | Two paused money cards dispositioned | Current state of both branches and what each still needs |
| FEAT-05 | What the site enforces vs the fund; wording rule | Enforcement table, Safe guard facts, spike S13 |
| FEAT-06 | D19: one item per proposal under its own visibility, guards, web3-off | Stream classes read, profile stream and notification findings (C5), spike S15 |
</phase_requirements>

## Summary

All seven open facts were put to code on file and official sources. **Settled on paper:** (2) the route list is complete (the one addition is a set of exempt creation paths and an arbitrary-calldata form, below); (4) a passed payment can be carried out once on chain, because the Reality module marks the payment executed before it calls the fund; (5) the three Open Social stream classes do not change the leak findings but add two: the profile stream has no visibility filter, and the notification stream shows comments with no group to everyone who can read comments; (6) the public vote door has one access class and one outbound sink; (7) the allowance shape is now suggested-values-only in site config and nothing else on the branch.

**Handed to build lanes as spikes:** S13 on-chain guard (fund and voting lane), S14 site side of exactly-once (same lane), S15 live stream test as an outside member (lane p43). The fundless majority evaluator (fact 3) is a hand-off to p253, not a spike: 25.3 stores two numbers per decision type and specifies no evaluator.

**Contradicts or corrects 03-CONTEXT (read first):** C1 (conflict 4 is stale), C2 (the nonce lock is SSA's), C7 (a fund with a Safe can only be paused, never off), C8 ("designed in 25.3" overstates it), C5 (D-13's "streams only" must name the profile stream). None changes a ruling.

**Primary recommendation:** write the record on D-01..D-13 as locked with C1, C2, C5, C7 folded in; carry S13, S14, S15 as cards with pass and fail; say in the record that the on-chain guard stays site-only wording until S13 and the owner's reviewer (F31 is his, not yet answered).

## Corrections and refinements (read before planning)

| # | Where | Finding | Evidence | Effect |
|---|-------|---------|----------|--------|
| C1 | 03-CONTEXT conflict 4; D-09; BUILD-GUIDANCE §2 | **Stale.** P39 D-04 as printed is already "Site config ... holds ONLY the suggested values: `small_payment_suggested: {per_payment: 50, per_period: 200, period_days: 30}`", and SSA `6e583eb` does it: the old `direct_payment_allowance` key and the per-fund `SafeConfiguration` limits are gone. The site key is named `small_payment_suggested`; the names `small_payment_allowance` (guidance) and `direct_payment_allowance` (earlier WIP) are not on the branch. P39 D-22 (`SafeSettingsForm` carries the key through) is not yet written: grep of `src` finds no use. | `[VERIFIED: .../repos/work/safe_smart_accounts/config/install/safe_smart_accounts.settings.yml:40-43]` `small_payment_suggested:` / `per_payment: 50` / `per_period: 200` / `period_days: 30`; `[VERIFIED: src/Payment/SmallPaymentAllowanceInterface.php:26]` `public const OFF = ['enabled' => FALSE, 'per_payment' => 0, 'per_period' => 0, 'period_days' => 30];`; `[VERIFIED: src/Payment/DirectPaymentRule.php:359]` `if (($answer['enabled'] ?? NULL) === TRUE` (only an exact `TRUE` counts as on); commit message of `6e583eb` (printed) | Drop conflict 4 from the record's conflict list. D-09 stands as written. Use the name `small_payment_suggested` everywhere. Still unwritten on the branch: GT `group_spending_rule` and any `PaymentDecisionCheckInterface` (grep of the three clones finds neither). |
| C2 | D-08 "computed under GT's nonce lock" | The lock is SSA's, per fund: `SafeTransactionService::NONCE_LOCK_PREFIX` is `'safe_smart_accounts.nonce:'` (printed, `:35`), taken by `getNextNonce()`; GT's form takes it and holds it to the end of the request (`TreasuryTransactionProposeForm.php:364`: `// Chain-aware, under the nonce lock until the request ends (TM-43).`). | printed (not Read): `SafeTransactionService.php:35,282` and `TreasuryTransactionProposeForm.php:360-366` | Say "SSA's per-fund nonce lock, which every create path takes through `getNextNonce()`". Whether the personal form (`SafeTransactionForm.php:267`) also holds it to the end of the request is not read: S14-adjacent check for the plan, listed as an open question. |
| C3 | D-07 route list | The list is complete for the pinned code (below). Three additions: creation paths the rule must treat as exempt classes, not routes (approver changes, nonce filler, server-built batches); the rule returns `NULL` before looking at anything on a fund that does not pay by vote, so the "approvers pay with a linked decision" check needs a new call ahead of that gate in both entry points; and the personal form accepts any target, value and call data, so a decision link needs a recogniser of what a payment is. | `[VERIFIED: DirectPaymentRule.php:145-148]` `public function checkProposal(...)` / `if (!$this->fundVoting->paysByVote($safe)) {` / `return NULL;` and `:155-162` same in `checkTransaction`; classifier recognises only an `USDC`-labelled transfer: `[VERIFIED: :60]` `public const DOLLAR_LABEL = 'USDC';` | Record the route table (section "One door"). The decision spent total (D-08) needs an amount for native and every registry token, not only the dollar token: a generalised extractor, and refusal of an unrecognised call where a link is required. |
| C4 | D-10 on-chain guard | Strengthens D-10. In Safe 1.3.0 and 1.4.1 only `execTransaction` calls the guard; the module path (`execTransactionFromModule`, which the Reality module uses) never does. `setGuard` is `authorized` (the Safe itself, i.e. owners at threshold). So a guard cannot stop the vote path, and owners alone can remove a guard unless the guard refuses that call itself. | `[VERIFIED: safe-smart-account v1.4.1 Safe.sol:174-177]` `address guard = getGuard();` / `Guard(guard).checkTransaction(`; `[VERIFIED: v1.3.0 GnosisSafe.sol:150]` `Guard(guard).checkTransaction(`; `[VERIFIED: v1.4.1 ModuleManager.sol:81-93]` `execTransactionFromModule` has no guard call (`grep -c uard` of both ModuleManager files: 0); `[VERIFIED: v1.4.1 GuardManager.sol:53]` `function setGuard(address guard) external authorized {`; default Safe version, printed not Read: SSA `SafeConfiguration.php:114` `protected $version = '1.4.1';` | Design hypothesis for S13: a guard that allows only the four approver changes plus the no-op self-call and refuses everything else owner-signed, including `setGuard`, `enableModule`, `disableModule`; removal then only by a passed vote on the module path. Same classes as `APPROVER_CHANGES` in the site rule. |
| C5 | D-13 "streams only"; D-12 leak paths | **Superseded by a live test (11-24): no leak on the profile view; views data maps its filter to `ActivityPostVisibilityAccess`, so the empty class does not run there; see FINDINGS, NOT CONFIRMED section.** Original reading: The profile stream has **no** visibility filter: its filter plugin `activity_visibility_access` has an empty `query()`; it is limited by destination `stream_profile` and by an argument that admits any activity the profile's user authored with no recipient user. So a proposal activity given the `stream_profile` destination shows on the proposer's profile with no group check. The notification stream is an allow-list that admits an unknown entity type only through the recipient-user clause, but admits any comment with no recipient group to everyone with `access comments` (leak path 2 again, on a third surface). The explore filter is neutral for any non-node (`!= 'node'`), so only the allow-list in `ActivityPostVisibilityAccess` hides a proposal there. | `[VERIFIED: OS activity_viewer ActivityVisibilityAccess.php:30-45]` `public function query() {` followed by comments only; `[VERIFIED: OS social_activity/config/optional/views.view.activity_stream_profile.yml:166,176]` `plugin_id: activity_visibility_access` / `stream_profile: stream_profile`; `[VERIFIED: ActivityProfileArgument.php:35-40]` `// Or posted by the user, but not on another person's profile..` / `// @todo Add condition for posts in a group as well (do not show them).`; `[VERIFIED: ActivityNotificationVisibilityAccess.php:196-199]` `->isNull('activity__field_activity_recipient_group.field_activity_recipient_group_target_id');`; `[VERIFIED: ActivityExploreVisibilityAccess.php:107-111]` `// Either it's not a node so we don't care, the other filters will` ... `'node', '!=');`; `[VERIFIED: ActivityRow.php:75-98]` `preRender()` only picks a view mode per destination: no access check | Record in D-13: destinations for a proposal item are the group stream, and, for `community` or `public` visibility, home and explore through our own filter; **never `stream_profile`, and never a comment activity without its recipient group**. `community_activities` (landing page) uses `activity_post_visibility_access` with `stream_home`: same fix point (printed). Findings in `FINDINGS-FEED-GUARDS-1124.md` stand; its "not read" list is closed. |
| C6 | D-04, Deferred "exactly once" | On chain: settled (below). On the site: two gaps in `ExecutionPipeline`. (a) `execute` on the Reality module is public, and nothing in `src` reads the module's executed mark: if someone else carries the payment out first, the site's own send reverts and the pipeline reads its own receipt only, so it ends `failed` with `reverted` while the money has moved. (b) A held execute settles on the first `ExecutionFromModuleSuccess` log naming the module, which carries no proposal id; for a native payment `sending()` then skips the transfer check, so a second payment on the same fund could be marked `carried_out` on the first one's receipt. | `[VERIFIED: ExecutionPipeline.php:496-519]` `settleHeldExecute` filters `'topics' => [Selectors::EXECUTION_FROM_MODULE_SUCCESS_TOPIC, self::word($module)]`; `[VERIFIED: :551-555]` `if ($asset !== NULL && !$this->transferred(`; `[VERIFIED: :577-590]` `payment()` returns `[NULL, ...]` for empty data; `grep executedProposalTransactions src` of SG: no match | S14. No double payment is possible either way (chain mark); the risk is a wrong status. |
| C7 | D-02 refinement | "Never off while it holds money" cannot be proved at switch time: a Safe's address receives money from anyone, any time. Refinement: **once a Safe exists for the group, the fund can only be paused, never off**; "off" means no Safe was ever made. Also: a paused fund cannot stop a passed vote being carried out, because the module's execute is public (C6a), so paused means "the site proposes nothing", never "nothing can leave". | `[VERIFIED: RealityModule.sol:354]` `) public {` closes the signature of `executeProposalWithIndex` | Put the transition table below in the record; wording must not say a paused fund cannot pay (F20, W21). |
| C8 | D-05 "designed in 25.3" | 25.3 stores the numbers and defers the engine: `DecisionRules::RULE_KEYS` has `'method', 'quorum_numerator', 'quorum_denominator', 'threshold_numerator', 'threshold_denominator', 'response_days'` and `METHOD_CONSENSUS` only; 25.3 CONTEXT lists "fundless online majority" as "no addition to this phase"; the UI text says the voting design "is explicitly unavailable in the first consensus build" and that "No voting response labels, block behavior or voting early-close outcomes have been invented." | `[VERIFIED: p253 localnodes_consensus/src/Entity/DecisionRules.php:74,79-86]`; `[VERIFIED: 25.3-CONTEXT.md:225]` (printed); `25.3-TOM-ASKS.md:41` (printed) | D-05 stands (a site-side majority method in `localnodes_consensus`); the record must say its semantics are a lane proposal handed to p253 (section "Fundless majority"), not 25.3's design. `DecisionRecordInterface` (R-02) and `RoundLifecycle` (R-11) are not on file: `grep` of the p253 `html/modules/custom` tree finds neither. |

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Feature switch state and guards | API/Backend (one service reading the set-up record) | Browser (hides tabs only) | D-01: hiding is never the guard; routes, forms, queue, search, assistant all ask |
| "May this direct payment go?" | API/Backend (SSA rule, server-side on every route) | Chain (owners and threshold; guard only after S13) | D-07, D-10 |
| Payment-to-decision link and spent total | Database (linkage record on the payment side) | API/Backend (checked inside the per-fund nonce lock) | D-08, C2 |
| Carrying out a passed payment once | Chain (Reality module's executed mark) | API/Backend (relayer sends, pipeline reads receipt) | C6 |
| Decision engine (any method) | API/Backend (`localnodes_consensus`) | Public voting service (one method, needs a fund) | D-04 |
| Proposal feed item, page, comments visibility | API/Backend (one reader check, our own stream filter) | Database (recipient group on every activity) | D-12, C5 |
| Public vote door withheld for private groups | API/Backend (route requirement + backstop at `publish()`) | — | ARCH-08 B, not yet answered |

## Standard Stack

Nothing is installed or added; the record builds on pinned modules (SSA alpha7, GT alpha8, SG alpha3, Open Social 13.1.0, p253 `localnodes_consensus`) and public contracts that the code already calls.

| Contract or source | Ref read | Use | Tag |
|--------------------|----------|-----|-----|
| Safe 1.3.0 and 1.4.1 (`GnosisSafe.sol`, `Safe.sol`, `ModuleManager.sol`, `GuardManager.sol`) | tags `v1.3.0`, `v1.4.1` | guard facts (C4) | `[VERIFIED: raw.githubusercontent.com/safe-global/safe-smart-account]`; that the deployed contracts equal the tags is `[ASSUMED]` |
| Zodiac Reality module `RealityModule.sol` | `master`, HEAD `eee88bf9` (ls-remote, 2026-11-24); tags `v1.0.0`, `v2.0.0` | exactly-once (below) | `[VERIFIED]` as source; which tag our deployed mastercopy is: `[ASSUMED]` (not compared) |
| Zodiac Roles `Roles.sol` | `main` | guard alternative (below) | `[VERIFIED: Roles.sol:172]` `success = IAvatar(target).execTransactionFromModule(` |
| Safe Allowance module | help.safe.global, docs.safe.global quickstart (search summaries) | guard alternative | `[CITED]`; contract source not fetched (the path I tried returned nothing): behaviour beyond "per-delegate, per-token, reset in minutes" is `[ASSUMED]` |

**Package Legitimacy Audit:** not applicable, no package is installed.

## Open facts: settled or handed on

| Fact | Status | Where |
|------|--------|-------|
| 1 Guard choice and what is on chain | **Paper-settled for FEAT-05** (what is on chain today: owners, threshold, Reality execution; site-only: the rest). Choice of guard = **spike S13**; owner's reviewer (F31 not yet answered) | C4, enforcement table |
| 2 Is `DirectPaymentRule` enough as the single pre-send hook | **Yes in shape, not yet in content**: it needs the decision input, the recogniser (C3) and the approver-fund gate; every route is listed | route table |
| 3 Fundless majority semantics | **Hand-off to p253**: numbers stored, evaluator unspecified (C8); lane proposal below | section "Fundless majority" |
| 4 Exactly-once | **Chain settled; site side = spike S14** | C6 |
| 5 Three stream classes | **Settled**: findings stand plus C5; live test = **S15** | C5 |
| 6 Withholding the public door | **Settled on paper**: one access class, one sink | section "ARCH-08" |
| 7 Allowance shape | **Settled**: C1 | C1 |

## One door: every direct-payment path in the pinned code

Rows from `/home/dev/orch/cards/voted-fund-refusal/RESEARCH.md:20-53` (Read) checked against a grep of `safe_transaction` creation, signature and sponsor sinks in SSA, GT, SG and `gas_sponsor`, including `.module` files.

| Path | Where (pinned) | Must call the rule | Note |
|------|----------------|--------------------|------|
| `group_treasury.propose_transaction` `/group/{group}/treasury/propose` | GT `group_treasury.routing.yml:59-61` (Read) `path: '/group/{group}/treasury/propose'`; create at `TreasuryTransactionProposeForm.php:385` | yes | the approver door |
| `safe_smart_accounts.transaction_create` `/user/{user}/safe-accounts/{safe_account}/transactions/create` | SSA routing `:71-75` (Read); create at `SafeTransactionForm.php:267` (printed) | yes | a signer reaches a group fund here; free target, value, data |
| `safe_smart_accounts.api_transaction_data` GET `.../data` | SSA routing `:144` (Read); `SafeTransactionController.php:209` hands out `'signatures'` (printed) | yes | enough to send outside the site |
| `safe_smart_accounts.api_transaction_sign` POST `.../sign` | routing `:160-162`; controller `:286` stores | yes | |
| `safe_smart_accounts.api_transaction_execute` POST `.../execute` (check, sponsored, hash branches) | routing `:178-180`; sponsor call `:541` (printed) | yes | the only direct-payment sponsored send |
| `safe_smart_accounts.api_transaction_status` GET `.../status` | routing `:196`; `[VERIFIED: SafeTransactionController.php:698]` `'signatures' => $safe_transaction->getSignatures(),` | yes: answer status, never signatures (P39 D-08, D-20) | still open on the branch |
| `SafeTransaction::preSave()` | `[VERIFIED: P39 SafeTransaction.php:378]` `if ($this->isNew() && $this->serverBuiltKind === NULL) {` | yes (backstop, new rows only) | wrapped by storage: P39 D-09; `DirectPaymentRefusedException::from()` added in `6e583eb` |
| `SafeTransactionService::createTransaction()` | SSA `:109` | via `preSave` | no caller in pinned code (printed grep) |
| Exempt creators (classes, not routes): approver changes `GT group_treasury.module:621,702` (Read `:616-629`) and `SafeAccountManageForm.php:869-886`; nonce filler `createNonceFiller()` (callers GT `:923`, SG `MembershipRunner.php:583`, `ReceiptStatusUpdater.php:1307`); server-built batches `createServerBuilt()` (SG `SetupApprovals.php:234`, `MembershipRunner.php:176`) | grep, printed | no (move no money) | the rule exempts exactly four selectors with exact lengths: `[VERIFIED: DirectPaymentRule.php:77-85]` `'0x0d582f13' => 138,` ... `'0x694e80c3' => 74,` |
| Sponsored sends | SSA `:541`, SG `SetupRunner.php:374`, `MembershipRunner.php:457` | only the first | `gas_sponsor` has no payment route |
| Voted path | SG `ExecutionPipeline` through the relayer | no | no `safe_transaction` row |
| Outside the site | owners sign and send with any wallet | cannot | site-only limit (D-10, F31) |

**Is the rule enough?** Shape yes. Content, as of SSA `6e583eb`: inputs are fund voting and the allowance service (`forFund()`); both entry points return `NULL` for any fund that does not pay by vote; the recogniser knows one dollar token and a transfer of exactly the right length. To be the single hook for FEAT-03 the plan must add, ahead of the voting gate in both `checkProposal` and `checkTransaction`: a decision-check call on every fund (P39 D-16/D-17 `PaymentDecisionCheckInterface`, null implementation until v4 phase 44), a recogniser that yields (asset, recipient, amount) for native and any registry token and says "not a payment" for housekeeping and "unrecognised" for the rest, and refusal of the unrecognised class where a link is required. The allowance period total (`spent()`) today counts only dollar payments; with the allowance on **approver** funds it must count there too (P39 D-19 kept approver forms unchanged: a gap to hand to the lane).

## Feature switches (FEAT-01)

States per D-01 and D-02. Transition rules the record fixes (each also enforced server-side by the one service):

| Switch | Allowed when | Refused while | What off does |
|--------|--------------|---------------|---------------|
| decisions off | no fund, or fund absent | a fund is on or paused | hides; keeps records |
| fund on | decisions on; web3 on | no decisions | offers set-up; no Safe made until organisers confirm |
| fund paused | always, once a Safe exists | n/a | no new proposals; waiting payments cancellable; balance read-only; deposits still accepted; **a passed vote can still be carried out by anyone** (C6a, C7) |
| fund off | no Safe was ever made | a Safe exists | hides; keeps data |
| payment votes on | fund on; voting set up; web3 on; group not members-only or secret while ARCH-08 B holds (not yet answered); non-public groups only by opt-in (phase 2 D-16) | any of those | hides the tab; published votes stay public on the voting service |
| allowance on | fund on; a referenced agreed group decision; written only with that reference (D-09) | no decision | back to off at $0; history kept |
| every off | n/a | n/a | hide, keep data, never delete; the guards in D-01 still deny by URL, search, queue and assistant |

Group visibility values `[VERIFIED: OS social_group_flexible_group/config/install/field.storage.group.field_flexible_group_visibility.yml:12-21]` `value: public` / `value: community` / `value: members` (label `'Group members only (secret)'`); content visibility choices a group allows `[VERIFIED: ...field.storage.group.field_group_allowed_visibility.yml:12-21]` `value: public` / `value: community` / `value: group`, cardinality `-1`. D-12's "capped by what its group allows" reads this field; "members-only and secret" is one stored value, `members`.

## Paper test (FEAT-01, refined by the facts above)

Columns: library, events, decisions, fund, payment votes, allowance. Later items (shop, bounty board, rounds, directory, shared pages) are as in 03-CONTEXT `<specifics>`.

| Group | Lib | Events | Decisions | Fund | Pay votes | Allowance |
|---|---|---|---|---|---|---|
| co-op house | D | D | D consensus | S | S, opt-in; not offered if `members` (ARCH-08 B, not yet answered) | S, off at $0 |
| market vendor | D | D | S | S (needs decisions) | S | S |
| maker space studio | D | D | D | S | S, opt-in; same ARCH-08 B note | S |
| meetup chapter | D | D | D light | S ("Evening costs" name waits for his look) | S | S |
| online guild | D | D | D + votes | D | D (public group) | S |
| giving project | D | D | D | D | S | S |
| co-op house, web3-off | D | D | D consensus, unsigned | not available | not available | not available |
| market vendor, web3-off | D | D | S, consensus unsigned | not available | not available | not available |
| maker space studio, web3-off | D | D | D, unsigned | not available | not available | not available |
| meetup chapter, web3-off | D | D | D light, unsigned | not available | not available | not available |
| online guild, web3-off | D | D | D, unsigned; majority only when built | not available | not available | not available |
| giving project, web3-off | D | D | D, unsigned | not available | not available | not available |

Gaps found, left listed: the market vendor has Decisions "S" and Fund "S": the fund cannot come on until decisions do, so the offer is one step ("start deciding together, then a fund"); a group that has voting ready and the allowance on cannot also have an on-chain owner guard (S13, [ASSUMED] reasoning: the guard refuses owner-signed payments, the allowance payments are owner-signed); the allowance period total on approver funds (above).

## Decisions without a fund: what 25.3 gives and what it leaves (FEAT-02, D-04, D-05)

On file: `DecisionRules` per group with per-type `method`, `quorum_*`, `threshold_*`, `response_days` (C8); a roster and its audit; no round, response or `DecisionRecordInterface` yet. The public-vote door needs a fund: `[VERIFIED: SG VotingSetupForm.php:242-245]` `if (!$safe || !$safe->isActive() || !$network) {` ... `$this->t('Set up the group fund first. Proposals that pass pay from it, ...')`, and `[VERIFIED: safe_governance_group.info.yml:7-10]` `dependencies:` ... `- group_treasury:group_treasury`. So D-04 and D-05 stand: consensus for every group; a vote on the public service only for a group whose voting is ready; no vote on the public service without a fund (`UniqueSafeNetwork` keys the vote record to a Safe and network, `[VERIFIED: SafeGovernance.php:52]`).

### Fundless majority (lane proposal handed to p253; all `[ASSUMED]` except the cited anchors)

The only owner-ruled parts are D6 (11-12) and D7 (11-12): quorum as a share of the frozen roster (two-thirds rounded up by default) and, for a voting method, a threshold of those who respond. Everything else below is a proposal and must be confirmed by p253 (and the response labels are look and flow, his): (1) frozen at opening: roster, rule, deadline (25.3 D-08 printed); (2) responses agree, against, abstain (the shape of the existing `PassRule`, `[VERIFIED: PassRule.php:106-109]` `if ($compare === 0) {` / `return self::TIED;` / `return $compare > 0 ? self::PASSED : self::MORE_AGAINST;`); (3) quorum counts every response including abstain, as `PassRule` counts abstain in `scores_total`; (4) threshold compares agree with agree plus against, store the comparator as data (`more_than` for a majority, `at_least` for two-thirds); (5) a tie is not agreed; (6) no block under a voting method (D4's block belongs to consensus); (7) early close only when the whole roster agrees (D5), otherwise the deadline; (8) unknown or incomplete data never becomes agreement; (9) on a web3-off site responses are unsigned and the record says so; on a web3-on fundless group they are signed (D18) and the closing fingerprint is anchored like every method (BUILD-GUIDANCE §3). One difference to carry: `PassRule` quorum is an absolute vote count; the p253 rule is a share of the opening roster.

## Exactly-once execution of a passed payment (fact 4)

**Chain, settled** `[VERIFIED: gnosisguild/zodiac-module-reality master RealityModule.sol:407-413]`: `// Check that this question was not executed yet` / `!executedProposalTransactions[questionHash][txHash],` / `"Cannot execute transaction again"` / `// Mark transaction as executed` / `executedProposalTransactions[questionHash][txHash] = true;` and only afterwards `require(exec(to, value, data, operation), "Module transaction failed");`. The mark is set before the call and a failed call reverts it, so a failed execute can be retried and a successful one cannot repeat. Also required first: the answer is `bytes32(uint256(1))`, the bond is at least the minimum, the cooldown has passed, the answer has not expired (`"Answer has expired"`), and the previous transaction in the batch is done. `executeProposalWithIndex` is `public`: anyone can call it. Setup enables the module on the Safe and installs no guard: `[VERIFIED: SG SetupPlanner.php:236]` `self::call(MultiSendCodec::OPERATION_CALL, $safe, AbiEncoder::callWith(self::ENABLE_MODULE, ['address'], [$module])),` and `:237-243` mint hats only.

**Site:** the pipeline sends once per step, holds a send whose outcome is unknown, and counts `carried_out` only from its own receipt (`ExecutionPipeline.php:534-558`, Read); two proposals with the same payment are two questions, so they are two payments, each needing its own passed vote (D-08: a passed payment vote is its own decision). The two gaps are C6.

## ARCH-08 B: what withholding the public vote door takes (fact 6; assumption only, nobody builds it before he answers)

Everything that leads to the public voting service passes `GovernanceAccess` in `safe_governance_group`: `accessView`, `accessVote`, `accessPropose`, `accessProposeScreen`, `accessManage`, `accessApprove` (`[VERIFIED: GovernanceAccess.php:74,85,102,118]` the first four signatures). Routes: `/group/{group}/votes/new`, `/votes/new/payment`, `/votes/new/decision`, `/votes/publish/message`, `/votes/publish` use `accessProposeScreen` or `accessPropose`; `/votes/setup*`, `/votes/members*` use `accessManage` or `accessApprove` (`[VERIFIED: safe_governance_group.routing.yml:249-327]`, printed rest). The only outbound sink is `[VERIFIED: ProposalPublisher.php:178]` `$receipt = $this->hub->post($record->getNetworkId(), $envelope);` inside `publish()` (`:122`); no group-privacy check exists in it (the ARCH-08 question file says the same and names the member notice at `localnodes_web3.install:77-80` as the only gate; not re-read here). `_custom_access: '\Drupal\...\GovernanceAccess::accessPropose'` names a class and method, not a service, so it cannot be decorated. **What it takes:** (1) a route requirement added by our own route subscriber on the `safe_governance_group.*` routes (a requirement key, not a replacement), asking the feature-access service, which says "no public vote door" when the group's visibility is `members` and voting is not on already; (2) a backstop in `publish()` (our module, a `safe_governance` release) so nothing reaches `hub->post` by another route; (3) the tab `safe_governance_group.votes_tab` hidden for that state. It does not unpublish votes already made, and a voting space flagged private on the service is only left off its ranked list (phase 2 C6). The feature-access service reads the group's visibility from the field above through phase 1 D-11's privacy service; unknown means refuse.

## Enforcement: what the fund does and what only the site does (FEAT-05)

| Rule | Enforced by | Why / evidence |
|------|-------------|----------------|
| approver threshold | fund itself | owners and threshold are the Safe's; the site only proposes changes |
| passed vote carried out | fund itself (Reality module mark, bonded oracle answer) | RealityModule.sol:407-413; the answer comes from Reality.eth, not from the voting service directly |
| no direct payment on a voted fund | site only | setup installs no guard (SetupPlanner.php:236-243); owners can sign and send outside the site |
| payment linked to a decision | site only | no on-chain registry; a guard cannot read it |
| spent total per decision | site only | counted by the site under the nonce lock |
| allowance limits | site only | unless built on a module (Safe Allowance module `[ASSUMED]`) |

Wording rule (F20 narrowed by W21, W1): product screens say "the people your group chose approve each payment" and, for a voted fund, "members vote on each payment"; never "can only", "cannot", "enforced" about a site-only row, never "a paused fund cannot pay", never chain words outside the closed "How this works".

## The two paused cards (FEAT-04)

| Card | State now | Needs before it resumes |
|------|-----------|-------------------------|
| voted-fund-refusal (P39, branch `voted-fund-refusal`) | the plans exist (six) and the lane is building: SSA `6e583eb` done (allowance input, default off, suggested-only site config, exception unwrap); GT `b00d3bc` and SG `8b8f462` still WIP | GT `group_spending_rule` and the allowance decorator; `/status` without signatures; GT form fixes (P39 D-10); tests that assumed 50/200/30 rewritten against a test double; decision plug-in and its kernel test; outside read; releases and a pin (D-11) |
| approver-asset-choice (GT `0b6951f`) | under the one door as coin choice; failing-first tests `c0156bb` | H1, M1, M2 fixes; label helper; stays valid because approvers pay before voting is on (F12) |

## Don't Hand-Roll

| Problem | Don't build | Use instead | Why |
|---------|-------------|-------------|-----|
| Paying twice | a site-side "used" flag | the Reality module's executed mark (voted) and a spent total under the nonce lock (approver) | chain enforces; instalments stay possible (D17) |
| Blocking owner payments on chain | a site check dressed as a guard | a reviewed guard (S13) built on Safe's `Guard` interface | a faulty guard denies service (docs) |
| Stream visibility for a new entity type | a patch to Open Social | our own filter subclass (as `HouseActivityHomepageFilter`), or a patch in `patches/` with its issue file | OS filters have no alter hook (BUILD-GUIDANCE §6) |

## Common Pitfalls

1. **The rule says `NULL` first.** Adding the decision call after the voting gate leaves approver funds unchecked (C3). Check by a test that an approver fund refuses an unlinked payment once a real implementation is plugged in.
2. **`USDC` label is not "the amount".** A spent total keyed to the dollar label ignores native and other tokens; pick an extractor per registry token.
3. **`stream_profile` destination, or a comment activity with no recipient group** (C5, FINDINGS path 2): shown with no group check on profile, explore, notification and landing streams.
4. **A guard that can remove itself or lock the fund.** Docs: "a broken Guard can cause a denial of service for a Safe" `[CITED: docs.safe.global/advanced/smart-account-guards]`. Recovery is the module path (guards never see it in 1.3.0 and 1.4.1).
5. **A paused fund still pays a passed vote** (C6a, C7).
6. **The P39 clones move.** Quote the commit, never "the WIP".
7. **Validation trips on the register's own words**: G1 ("feel open to communicate"), D5 ("can change while open") and "Open Social" contain "open"; V4 strips them. F31 and ARCH-08 are genuinely unanswered and are checked separately (V4b).

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | The deployed Reality mastercopy and Safe contracts equal the source tags/`master` read | Standard Stack | behaviour differs; S13, S14 run on the live addresses |
| A2 | A guard plus an owner-signed allowance cannot coexist | Paper test | allowance could stay site-checked under a guard that exempts it |
| A3 | Majority semantics (1)-(9) | Fundless majority | p253 designs differently; only the evaluator changes |
| A4 | Safe Allowance module behaviour beyond help-centre summaries | Standard Stack | an on-chain allowance route is not as cheap |
| A5 | A third-party execute makes the relayer's send revert or be refused, ending `failed` or stuck | C6a | the relayer simulates and the site stays `safety_check`; S14 shows which |
| A6 | Proposal activities get their destinations from the message template, so omitting `stream_profile` is a template choice | C5 | destinations come from a plugin and need a guard in code |
| A7 | Existing group Safes are 1.4.1 or 1.3.0 | C4 | a 1.5.0 Safe has an optional module guard: S13 must read each Safe's version |

## Open Questions

1. **Does the personal form hold the nonce lock to the end of the request?** Known: GT's does (`:360-366`). Unclear: `SafeTransactionForm`. Recommendation: the plan reads it before relying on a spent total there.
2. **Does an approver fund with the allowance on count its period total?** Known: the rule counts dollar payments only when voting is ready. Recommendation: the lane decides under P39 D-19; the record says it must count.

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| GitHub raw, `git ls-remote`, docs sites, question folder | sources | yes (read only) | n/a | none needed |
| `forge`, `anvil`, a running site, DDEV, Drupal, drush, Docker | spikes S13-S15 | not used, not probed | n/a | the build lanes (P39 has `phpunit.sh` and a fork script) |

## Spike cards (build lanes; each names what it must show)

### S13 on-chain guard (fund and voting lane; fork or test network only, no money)
**Must show:** (1) an owner-signed payment from a voted fund is refused by the guard; (2) the Reality execute still pays; (3) the four approver changes and the no-op self-call pass; (4) owners at threshold cannot remove or replace the guard or enable another module, but a passed vote on the module path can remove it; (5) a guard that reverts everything leaves the vote path working (no lock-out); (6) install happens in the voting setup batch, which the site rule exempts as the voting module's own work; (7) the same on a Safe of each version in use (A7); (8) the same through Zodiac Roles and the Allowance module only if the allowance is to be on chain. **Pass:** 1-6 recorded. **Fail:** any owner path that moves money, or any lock-out. **Record assumes meanwhile:** site-only wording (FEAT-05). The reviewer is his.

### S14 site side of exactly-once (fund and voting lane; fork or test double)
**Must show:** (1) when a third party calls `executeProposalWithIndex` first, the site ends `carried_out` after reading the module's executed mark and the transfer, not `failed`; (2) two payments held at once on one fund cannot mark each other; (3) the retry never sends when the mark is set. **Pass:** 1-3. **Fail:** a status that disagrees with the chain. **Record assumes:** the status can be wrong, the money cannot repeat.

### S15 stream test as an outside member (lane p43; a test site)
**Must show:** a member outside a private or secret group sees no proposal item and no proposal-comment activity on home, explore, group, profile, notification and landing-page streams, for items made through the form and through an importer after cron (the FINDINGS timing edge); a proposal item has no `stream_profile` destination; `public` and `community` items show where the proposal's visibility allows; the assistant's comment index holds no proposal comment. **Pass:** zero rows in every case. **Fail:** any row. **Record assumes:** C5's reading of the code.

## Validation Architecture

Deliverables are documents; validation is repo-root shell. `REC` is `.planning/workstreams/architecture/phases/03-features-decisions-without-a-fund-one-way-to-spend/03-DECISION-RECORD.md`. Fixed strings: ruling citations as `ID (MM-DD)` with the date read from the register's date column (V1 reads it, so a wrong date in this list also prints); `ARCH-06` has no register row, so it is checked as `ARCH-06 (11-24)` apart (it is in `MILESTONE-ASSUMPTIONS.md` §1); `F21 note (11-24)`; paper-test rows `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |` each with `| <name>, web3-off |`; FEAT-01 to FEAT-06; enforcement rows `| approver threshold |`, `| passed vote carried out |`, `| no direct payment on a voted fund |`, `| payment linked to a decision |`, `| spent total per decision |`, `| allowance limits |`, each naming `site only` or `fund itself`; every route id of the route table; the four stream surfaces; spikes S13-S15. **F31 and ARCH-08 are not in the ruled list**: any line naming them must say "not yet answered" (V4b). I ran the checks against a planted good file (it printed only the NOTE line, plus `NOTES MISSING` from V6) and eight planted bad files (wrong date, missing web3-off row, ruled id with "open", F31 without the phrase, no enforcer, path outside the lane, missing stream class, missing spike): each printed its line. The final text below was re-run on the good file and on a combined bad file (wrong date, "open" beside F8, F31 unqualified): all three printed. V5a/b print nothing on the current tree. V6 prints `NOTES MISSING` today (Wave 0 gap).

### Test Framework
| Property | Value |
|----------|-------|
| Framework | shell (`grep`, `perl`, `awk`, `git`) |
| Config file | none; Wave 0 may write `03-checks.sh` holding V1-V10 |
| Quick run command | V1-V4b |
| Full suite command | V1-V10 |

### Phase Requirements → Test Map
| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| FEAT-01..06 | each id referenced | doc | V3 | Wave 0 (record) |
| FEAT-01 | six groups plus web3-off rows | doc | V2 | Wave 0 |
| FEAT-03 | every route named | doc | V9 | Wave 0 |
| FEAT-05 | enforcement rows name the enforcer | doc | V8 | Wave 0 |
| FEAT-06 | the four stream surfaces named | doc | V10 | Wave 0 |
| FEAT-03, 05, 06 | spikes carried | doc | V7 | Wave 0 |
| all | rulings dated from the register, none called open | doc | V1, V4, V4b | Wave 0 |
| all | nothing outside the lane changed | repo | V5 | yes |
| hand-off | notes carry S13 and the launch-gate todo | doc | V6 | no: Wave 0 gap |

```sh
REC=.planning/workstreams/architecture/phases/03-features-decisions-without-a-fund-one-way-to-spend/03-DECISION-RECORD.md
REG=.planning/RULINGS-REGISTER.md
# V1 rulings quoted as "ID (MM-DD)"; the date is read from the register (prints problems only)
for id in D1 D3 D4 D5 D6 D7 D11 D12 D17 D19 F8 F9 F12 F13 F20 F21 F24 W1 W21 G1 G3; do
  d=$(grep -E "^\| *$id *\|" "$REG" | head -1 | awk -F'|' '{gsub(/ /,"",$5); print $5}')
  [ -n "$d" ] || { echo "NO REGISTER ROW $id"; continue; }
  grep -qE "\b$id \($d\)" "$REC" || echo "MISSING $id ($d)"; done
grep -qE 'F21 note \(11-24\)' "$REC" || echo "MISSING F21 note (11-24)"
grep -qE 'ARCH-06 \(11-24\)' "$REC" || echo "MISSING ARCH-06 (11-24)"
# V2 six groups, each with a web3-off row
for g in "co-op house" "market vendor" "maker space studio" "meetup chapter" "online guild" "giving project"; do
  a=$(grep -c "^| $g |" "$REC"); b=$(grep -c "^| $g, web3-off |" "$REC"); { [ "$a" -ge 1 ] && [ "$b" -ge 1 ]; } || echo "MISSING $g ($a/$b)"; done
# V3 requirements referenced
for r in FEAT-01 FEAT-02 FEAT-03 FEAT-04 FEAT-05 FEAT-06; do grep -q "$r" "$REC" || echo "MISSING $r"; done
# V4 no ruled id on a line that also says "open" (must print nothing); strips: Open Social and the register's own words
perl -pe 's/Open Social//gi; s/feel open to communicate//g; s/while open//gi' "$REC" | grep -nE '\b(D1|D3|D4|D5|D6|D7|D11|D12|D17|D19|F8|F9|F12|F13|F20|F21|F24|W1|W21|G1|G3|ARCH-06)\b' | grep -niE '\bopen\b'
# V4b the two unanswered ones say so on every line that names them (must print nothing)
grep -nE '\b(F31|ARCH-08)\b' "$REC" | grep -v 'not yet answered'
# V5a/b scope: base f6630a11; ignores the two untracked files (must print nothing)
git diff --name-only f6630a11 HEAD | grep -v '^\.planning/workstreams/architecture/'
git status --porcelain | grep -v '^.. \.planning/workstreams/architecture/' | grep -v '^?? \.planning/workstreams/v4/\.verification-ledger\.json$'
# V5c "## Files written": one path per bullet, inside the lane or the question folder (must print nothing)
sed -n '/^## Files written/,$p' "$REC" | grep -E '^- ' | grep -vE '^- (`?\.planning/workstreams/architecture/|`?~/Code/localnodes/lead-handoff/questions/)'
# V5d question folder: NOTE only, never a failure
sed -n '/^## Files written/,$p' "$REC" | grep -E 'lead-handoff/questions/' | sed 's/^/NOTE question file listed: /'
# V6 hand-off notes carry the phase 3 items (prints "notes ok" when green)
{ grep -q 'S13' .planning/workstreams/architecture/V4-NOTES.md && grep -q 'LAUNCH-GATE-signers-cannot-pay-around-vote' .planning/workstreams/architecture/TODO-MAP.md && grep -q 'S13' .planning/workstreams/architecture/BUILD-GUIDANCE-1124.md && echo "notes ok"; } || echo "NOTES MISSING"
# V7 spike cards in the record
for s in S13 S14 S15; do grep -q "\b$s\b" "$REC" || echo "MISSING spike $s"; done
# V8 enforcement rows name who enforces
for l in "approver threshold" "passed vote carried out" "no direct payment on a voted fund" "payment linked to a decision" "spent total per decision" "allowance limits"; do r=$(grep -E "^\| $l \|" "$REC" | head -1); [ -n "$r" ] || { echo "MISSING row $l"; continue; }; echo "$r" | grep -qE 'site only|fund itself' || echo "NO ENFORCER in row $l"; done
# V9 every direct route is named
for r in group_treasury.propose_transaction safe_smart_accounts.transaction_create safe_smart_accounts.api_transaction_data safe_smart_accounts.api_transaction_sign safe_smart_accounts.api_transaction_execute safe_smart_accounts.api_transaction_status 'SafeTransaction::preSave'; do grep -qF "$r" "$REC" || echo "MISSING route $r"; done
# V10 the four stream surfaces are named
for s in ActivityExploreVisibilityAccess ActivityNotificationVisibilityAccess ActivityRow stream_profile; do grep -q "$s" "$REC" || echo "MISSING stream $s"; done
```

### Sampling Rate
- **Per task commit:** V1-V4b once the record exists, V5 always; **per wave merge:** V1-V10.
- **Phase gate:** all green, then a read-through that each ruling quote matches `.planning/RULINGS-REGISTER.md` (F21's 11-24 words are a note on an 11-20 row; F31 is a recommendation) and that no tag in the record is stronger than here.

### Wave 0 Gaps
- [ ] `03-DECISION-RECORD.md` with the fixed row labels and a final `## Files written`
- [ ] `V4-NOTES.md` and `BUILD-GUIDANCE-1124.md`: add S13-S15, C1, C2, C5, C7 (V6)
- [ ] `TODO-MAP.md`: add a row for `2026-11-20-LAUNCH-GATE-signers-cannot-pay-around-vote.md` (absent today: `grep -c` printed 0)

## Security Domain

`security_enforcement` is not set in `.planning/config.json` (read: keys `mode`, `workflow`, `git`, `graphify`, none for security); treated as enabled. `nyquist_validation` is `true`.

| ASVS Category | Applies | Standard Control |
|---------------|---------|-----------------|
| V4 Access Control | yes | one feature-access service on every route; one reader check; no admin bypass (D-01, D-12); route requirement on the vote door (ARCH-08 B) |
| V5 Input Validation | yes | recogniser of what a payment is; refusal of an unrecognised call where a link is required (C3) |
| V8 Data Protection | yes | a voted proposal's title and body are public on the voting service; the profile stream (C5) |
| V6 Cryptography | no | no design here; any guard is a reviewed contract (S13) |
| V2, V3 | no | none designed |

| Threat | STRIDE | Mitigation |
|--------|--------|------------|
| Owner signs and sends outside the site | Elevation of privilege | site-only wording now (F20, W21); S13 guard later; F31 not yet answered |
| One decision pays twice or beyond its amount | Tampering | spent total under the nonce lock; link frozen once approved; chain mark for voted payments |
| Proposal item leaks to the profile or explore stream | Information disclosure | no `stream_profile`; own filter; S15 |
| Proposal comment shown to every verified member | Information disclosure | own comment type, group set on every activity, assistant exclusion |
| Private group's vote published | Information disclosure | ARCH-08 B (not yet answered): requirement plus backstop at `publish()` |
| Wrong "carried out" status | Repudiation | S14 |

## Sources

### Primary (HIGH, read as files this session)
- In-repo, `Read`: SSA `DirectPaymentRule.php`, `SmallPaymentAllowanceInterface.php`, `SafeTransaction.php:372-383`, `SafeTransactionController.php:490-499,688-702`, `safe_smart_accounts.settings.yml:35-44`, routing `:70-84,143-203` (P39 clone at `6e583eb` for the rule files; p253 pinned for routing and controller); GT `group_treasury.routing.yml:59-72`, `group_treasury.module:616-629`; SG `ExecutionPipeline.php:177-290,396-566,574-590`, `SetupPlanner.php:215-259`, `GovernanceAccess.php:70-139`, `safe_governance_group.routing.yml:248-327`, `GovernanceProposal.php:63-72`, `VotingSetupForm.php:236-250`; p253 `DecisionRules.php:60-87`; OS `ActivityVisibilityAccess.php`, `ActivityExploreVisibilityAccess.php:96-113`, `ActivityNotificationVisibilityAccess.php:196-240`, `ActivityRow.php:74-98`, `ActivityPostVisibilityAccess.php:216-238`, `ActivityProfileArgument.php:30-45`, the profile view `:164-180`, two group field storages; `/home/dev/orch/cards/voted-fund-refusal/RESEARCH.md:1-96`
- Printed with `sed`/`grep`, not `Read`: the rest of SSA/GT/SG grep results, `PassRule.php`, the 25.3 CONTEXT rows, `25.3-TOM-ANSWERS-1112.md`, the register rows (dates read with `awk`), `ARCH-08-private-group-votes-public-record.md`
- External source files fetched with `curl`: Safe `v1.3.0`/`v1.4.1`, `RealityModule.sol`, `Roles.sol`; `git ls-remote` for the Reality HEAD and tags
### Secondary (MEDIUM, docs through a summary; the Safe Allowance contract was not fetched, LOW)
- `docs.safe.global/advanced/smart-account-guards` (guards since 1.3.0; "a broken Guard can cause a denial of service"); `docs.roles.gnosisguild.org` (silent on owners and on Safe guards, so no claim rests on it); help.safe.global and docs.safe.global quickstart via search (allowance resets in minutes)

## Metadata

**Confidence breakdown:**
- Standard stack MEDIUM (source read, deployed bytecode not matched); architecture HIGH where tied to lines read, MEDIUM for S13's design; pitfalls HIGH for C1-C5, MEDIUM for C6 (no run)

**Research date:** 2026-11-24
**Valid until:** 2026-11-26 for the P39 clones (being built now); 2026-12-08 for the rest

## Files written
- `.planning/workstreams/architecture/phases/03-features-decisions-without-a-fund-one-way-to-spend/03-RESEARCH.md`
