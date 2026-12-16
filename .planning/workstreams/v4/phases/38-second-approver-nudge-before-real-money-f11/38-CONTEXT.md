# Phase 38: Second-approver nudge before real money (F11) - Context

**Gathered:** 2026-11-24 (assumptions mode, `--auto`; lane lead answered from the register under H37)
**Status:** Ready for planning

<domain>
## Phase Boundary

Ruling F11 (register row, quoted): "| F11 | A nudge to name a second approver before real money, not a block. | "Totally" | 11-12 | `TA1112:33` | Planned, not built |".

This phase delivers, in the `group_treasury` module only:
1. A dismissible nudge on the group fund card when the fund has exactly one approver on the public record.
2. A "before real money" notice on the fund set-up and link forms when the chosen network is not a test one.
3. The F20 fix of the false first-mention sentence ("…needs several organizers to approve payments").

It does NOT add a new add-approver flow, change thresholds, block anything, or build a practice-to-real switch (none exists).
</domain>

<decisions>
## Implementation Decisions

### Register rows this phase relies on (quoted)
- F8: "A Fund screen. Approvers are whoever the house makes signers, starting with the organizer alone; not a fixed 2 of 3."
- F11: "A nudge to name a second approver before real money, not a block." ("Totally")
- F13: "No member screen shows a wallet, seed phrase, gas, network or token name; amounts in dollars; …"
- F16: "Network-agnostic; Sepolia for testing only; no mainnet registry entries until he picks the launch network."
- F20: "nothing a visitor reads may say or imply that money can only move by a vote (or only when approvers sign) … True wording: "the people your group chose approve each payment""
- H4/H6: look and flow is the owner's; leads decide the rest, record it with a reason and report it. Every placement and wording choice below is a **working assumption** (H37), cheap to change.
- Architecture lane BUILD-GUIDANCE-1124 §1 and "Rules for all five" (working assumptions of that lane): condition read from the fund's own owners on chain; applies to every fund incl. a future Community Safe; nudge never a block; dismissible; neutral wording; group-scoped and kind-neutral; defaults in config/install; web3 off untouched.

### The one-approver check
- **D-01:** The condition is "the fund's owners as last read from the public record number exactly one". Read from the `SnapshotResult` the card already loads in `TreasuryViewBuilder::lazyCard()` (`record['owners']`), shown whenever `hasValues()` (fresh or last-known). Threshold is not part of the condition. Never read stored SafeConfiguration/SafeAccount owners, and never call `_group_treasury_chain_owners()` (it adds a messenger warning on non-fresh reads).
- **D-02:** Put the check in one small, side-effect-free service in `group_treasury` (e.g. `group_treasury.approver_nudge`), so the card and any later real-money step (and F32's Community Safe card) call the same thing. No group kind, role name, group name or id in the condition.
- **D-03:** Pending addition: reuse `_group_treasury_live_owner_changes()` + `_group_treasury_after_live_changes()` (no RPC). If chain shows 1 owner and the projected owners are ≥ 2, the nudge switches to a "waiting" wording with a link to that change's page (`group_treasury.transaction_view`) and says the current approver still has to approve it. Known gap (a sent, not yet confirmed change is not "live") is accepted and logged as a todo.

### Where it shows and to whom
- **D-04:** Fund card: active fund card only (lazy builder), not the set-up section and not the unknown-network state. Shown only to viewers holding the group permission `manage group_treasury` (not a role or kind name). Shown for every one-approver fund, test or real. Its own template variable (`approver_nudge`), placed directly after the "Who approves payments" list; never uses the `alert` variable (that is the one read-state alert).
- **D-05:** "Before real money": a non-blocking notice on `TreasuryCreateForm` and `TreasuryLinkForm` when an offered or chosen network has `isTestnet() === FALSE`. On shipped config (two test networks) it never appears; kernel tests use a non-test network fixture. No non-test network in any `config/install` (F16). On the link form it depends on the network only (owners are not known before submit); no confirm step (that would be a block).

### The action
- **D-06:** The canonical add path is the existing organizer-role sync (making a member an organizer proposes `addOwnerWithThreshold`; the member must have signed in with a linked account). No new add-approver flow. The nudge links to the group's member-management page, chosen from an ordered list of candidate route names in config/install (first route that exists and the viewer may open wins; Open Social `view.group_manage_members.page_group_manage_members` first, plain Group `view.group_members.page_1` after); if none, text only.
- **D-07:** Wording must stay true (F20): after a role-sync addition the fund is "1 of 2", so the nudge never says or implies two people will then have to agree. It says the benefit as continuity (the fund is not left with one person). No "signer", "owner", "Safe", "wallet", "chain", "network", "transaction" in member-facing text.

### Dismissal and caching
- **D-08:** Dismissal is per person per fund (safe_account id), stored in `user.data` (module `group_treasury`), set by a Form API POST button inside the card (form token is the CSRF check; built before the snapshot read like `TreasuryRefreshForm`). Saving it invalidates a per-person-per-fund cache tag. A new linked fund nudges again. The form-level real-money notice is not dismissible (it is a notice, not a block).
- **D-09:** Card cache metadata grows, never shrinks: keep existing tags/contexts/max-age; add the dismissal tag, `safe_transaction_list` (pending additions), and `user.group_permissions`.

### Defaults
- **D-10:** One module config object in `config/install` (own file, e.g. `group_treasury.approver_nudge.yml`, with schema), `enabled: true` plus the member-page route candidates. Not a group-type or kind setting. Templates may later override per group. Separate file from the voted-fund-refusal lane's `group_treasury.public_notice.yml` to keep merges clean.

### Nearby truth fix
- **D-11:** Replace "The group fund is held in a shared account that needs several organizers to approve payments." at every place it appears (`TreasuryViewBuilder.php` ×2, `GroupTreasuryController.php`, `TreasuryCreateForm.php` ×2) with F20's true wording, e.g. "The group fund is held in a shared account. The people your group chose approve each payment." Update the test that pins it.

### Wording (working assumptions, H6; for the owner's eye later)
- **D-12:** Card nudge: heading "Add a second person who can approve payments"; body "Right now one person approves every payment from this fund. A second approver means the fund isn't left with one person if they're away or step back."; action "Make another organizer" (link) with help text "They need to have signed in to this site at least once."; button "Not now".
- **D-13:** Waiting: "A second approver is on the way. It takes effect once the current approver approves the change." + link "See the change".
- **D-14:** Form notice (non-test network): "This fund will hold real money. Before money goes in, we suggest adding a second person who can approve payments."

### Settled after research (lane lead, 2026-11-24)
- **D-15:** D-13 wording uses the module's own phrase: "A second approver is on the way. It takes effect once the current approver approves and sends the change." + link "See the change". (Replaces D-13's wording.)
- **D-16:** The form notice (D-14) shows when any offered network is not a test one, with wording true for a mixed list: "If this fund will hold real money, we suggest adding a second person who can approve payments before money goes in." (Replaces D-14's wording.) No `#states` refinement.
- **D-17:** The one-approver service lowercases and de-duplicates snapshot owners itself before comparing with projected owners (the snapshot may hold checksummed addresses).
- **D-18:** "Needs 1 of 1 organizers…" grammar stays (pinned in many tests, true); todo. Role sync's silence for a new organizer with no linked account, and no re-sync when they link later: todo (the nudge's help text says they must have signed in).
- **D-19:** Owner ruling of 11-24 evening (chief, msg_943933325be3) narrowed F20 to literal guarantees; D-11 still applies because "needs several organizers to approve payments" is a literal statement about how payments are approved on the fund card, false for a one-approver fund. D19 (proposals to the feed) does not apply: this phase creates no proposals or decision records.

- **D-20 (BUILD-GUIDANCE §1 changed 11-24, main):** "The organiser-to-owner sync … is fine for tonight's practice network. Architecture phase 2 (D-02) moves the end state to a separate **approver** role, so do not add new logic that depends on "organiser means approver"." So: the nudge names a second **approver**, read from the fund's owners only; no new code checks or grants an organizer role; the action label is neutral, "Choose a second approver" (replaces D-12's "Make another organizer"); today's path appears only in help text, "Today a second approver is added by making them an organizer of this group. They need to have signed in to this site at least once.", and in the config link candidates (member management), so the end-state approver role changes copy and config, not logic.
- **D-21 (owner ruling F1, 11-03, `RULINGS-REGISTER.md:143`; relayed by the chief 11-24, msg_b1b906cc5e10):** "Members never pay network fees or need test coins; the site sponsors them." (his reason: it is a UX hurdle that users should not have to deal with). So nothing phase 38 shows offers or mentions paying or confirming from one's own wallet, and nothing says the fee is covered where it may not be (BUILD-GUIDANCE §1 11-25: a fund without voting is not registered with the fee service, so the nudge says nothing about fees). Applied: the non-sponsored set-up intro loses "then confirm it in your wallet" (it now ends "Choose who approves."), with a test that the intro never says "your wallet".

### Claude's Discretion
- Service/class names, exact markup and CSS (reuse stock socialbase classes and `SafeUi::inlineAlert` styles), test class split.
</decisions>

<canonical_refs>
## Canonical References

- `.planning/RULINGS-REGISTER.md` rows F8, F11, F13, F16, F20, H4, H6, H37
- `.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md:33` (F11 source)
- `/home/dev/orca/workspaces/fresh3-orca/architecture/.planning/workstreams/architecture/BUILD-GUIDANCE-1124.md` (§1 and "Rules for all five")
- `.planning/workstreams/v4/phases/21-real-safe-reads-balances/21-UI-SPEC.md` (T1 fund card layout, T7, one read-state alert)
- `repos/group_treasury/CLAUDE.md`
- `repos/group_treasury/src/Service/TreasuryViewBuilder.php`, `templates/group-treasury-fund.html.twig`, `group_treasury.module` (theme hook :30-47; helpers :494, :530, :748, :780), `src/Form/TreasuryCreateForm.php`, `src/Form/TreasuryLinkForm.php`, `src/Form/TreasuryRefreshForm.php`
- `repos/safe_smart_accounts/src/Ui/SafeUi.php` (`testNetworkBannerForChoices`, `inlineAlert`), `tests/src/Unit/Guard/CopyRulesTest.php`
</canonical_refs>

<code_context>
## Existing Code Insights

### Where code lives
- Module code is in `repos/group_treasury` (own git repo, branch `p38-approver-nudge` from hub `1.0.x` 3590ed3), symlinked at `html/modules/contrib/group_treasury`. `repos/` is gitignored in the main repo: code commits go in the module clone; only planning docs commit in the main worktree.

### Reusable Assets
- `SafeSnapshotService::current()` / `SnapshotResult::hasValues()`; `TreasuryViewBuilder::approvers()`.
- `TreasuryRefreshForm` pattern (POST form in a lazy-built card).
- `_group_treasury_live_owner_changes()`, `_group_treasury_after_live_changes()`.
- `SafeUi::inlineAlert()`, `SafeUi::testNetworkBannerForChoices()`, `SafeNetworkInterface::isTestnet()`.

### Established Patterns
- Kernel tests: `tests/src/Kernel/GroupTreasuryKernelTestBase.php` (`createFundGroup(['is_testnet' => FALSE, 'members' => …])`, `setSnapshot(['owners'=>…,'threshold'=>n])`, `renderCard()`, organizer role `fund_group-admin`, MockHandler RPC). `TreasuryTabRenderTest` pins cache metadata and the intro sentence. `MembershipChangeNonceTest` shows a live addition.
- Guard tests in `tests/src/Unit/Guard/` (CopyRules, RouteMethods, PageTitles, NoMockNoLiteral) must stay green.

### Integration Points
- Theme hook variables in `group_treasury.module` + the twig template.
- `group_treasury.services.yml`, new `config/install` + `config/schema`.
- Other lane (voted-fund-refusal / F24) edits `GroupTreasuryController::create()`, routing/services tail, schema tail, module top; this phase stays additive there and does not touch `buildManageSection()` or the controller constructor.
</code_context>

<specifics>
## Specific Ideas

- Test command: `DDEV_NETWORK=ddev-ln-p38-approver-nudge_default DDEV_WEBSERVER_IMAGE=<this project's built image> PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1 bash scripts/run-phpunit.sh --filter <Class> html/modules/contrib/group_treasury`.
- Do not write `.planning/workstreams/v4/STATE.md` or run state.* commands (other lanes share v4; the chief reconciles).
</specifics>

<deferred>
## Deferred Ideas

- Suggesting "both must agree" (2 of 2) when a second approver is added: an owner question (money rules), not this phase.
- Counting a sent-but-unconfirmed addition as "on its way" (D-03 gap): todo.
- The create form's U7 alert in safe_smart_accounts uses "wallet" and points at "approval settings" (W1 breach, not this phase's string): todo.
- A copy guard that bans signer/owner/Safe/wallet/chain words for member text: todo.

### Reviewed Todos (not folded)
- `todo.match-phase 38` matches (score 0.6) were keyword noise ("phase", "before"): codifying rules, Reality.eth window, model choice, phase-26 settings. None concern approvers; not folded.
</deferred>
