# From one organizer to a community that can replace its organizers
Created: 2026-11-12

**Job 54 · Proposed steps and words; no product changes.** A community can share work first, adopt its own rules next, and then make the people carrying out decisions answer to those rules. Adding a second organizer is useful, but it does not by itself transfer the export, control of a fund or the host's server powers.

This is a proposal for review, not a claim that the five steps exist today. **Today** below means source in the supplied hub-main clone, read **2026-11-12**, or an explicitly dated record. Upstream Drupal/Open Social and fund-module implementations are absent from that clone; their effective permissions and current runtime behavior are **UNVERIFIED** where stated. **P** means `html/modules/custom/localnodes_platform`; other paths are repository-relative. All numerical defaults and the handover procedure below are this draft's inferences, except where an existing founder answer is identified. No legal status, housing right or outside security review is established here. Real money stays held until a legal check.

## 1. Today's powers and ways to hand them on

There is no single “root community account” in the inspected provisioning code. It creates a site organizer and a first group, and records one export owner; it does not demonstrate creation of a community-controlled fund. A group for the whole community could be the shared home for its rules and fund, without creating another privileged shared login. The host's fee-paying account is a different account from that fund.

| Power | Who holds it on a new site, from source | How it can pass today; what is not established |
|---|---|---|
| **T1. Organizing the site and first group** | Provisioning creates the named organizer with `sitemanager`, explicitly not `administrator`; a pre-existing email account is returned unchanged. It makes the organizer the first group's manager and records their UID. `P/src/Drush/Commands/OrganizerCommands.php:200–218,246–307,746–779`. Activation is separate: `P/src/OrganizerActivation.php:179–201`. | First-group management and the site role are separate. Granting one is not proof of the other. No general organizer-successor workflow is shown in these setup functions; rerunning them is not a transfer. Effective upstream role-edit permissions are **UNVERIFIED**. The current first group is community-visible, but initially has only its organizer as a member; visibility does not enroll everyone or approve a decision roster. |
| **T2. Taking the full site export** | One active account in `localnodes.organizer_uid`, with the site-manager role and an explicit `export localnodes site` grant, may request/download; another manager or first account has no automatic bypass. `P/src/Export/ExportAccess.php:26–39`. Each action also needs fresh identity confirmation: `P/src/Export/ExportIdentity.php:15–22`. | A server operator can change the recorded owner after checking the intended account. There is no web transfer control; initial setup commands are not transfer commands. `docs/SITE-EXPORT.md:3–7`. A new signing attachment has a 24-hour confirmation wait (`:25–30`). A passed decision is not currently an ownership transfer or fresh confirmation. Authority to appoint a successor during a dispute remains **UNVERIFIED / not settled**. |
| **T3. Naming or removing organizers/site managers** | The publisher manual assigns account/configuration administration to site managers, but explicitly does not establish this customized site's effective grants: `.planning/wiki/raw/docs/open-social/user-roles-2026-11-12.md:9`. Provisioning can create a site manager; a host with database/code access can change roles. | Exactly which installed roles can assign/remove which site roles through the UI is **UNVERIFIED**: the upstream role definitions and controllers are absent. Do not infer it from the role's name. No passed-community-decision requirement is established. Changing a site role does not change the recorded export owner, group-manager appointment or fund owners automatically. |
| **T4. Removing a member** | The guide exposes first-group member management to accounts with site-wide or group `administer members`, subject to the group/join checks. `P/src/Controller/GuideController.php:141–174`. The organizer starts as that group's manager (T1). The proposed decision-roster manager has a separate, group-scoped role: `.planning/workstreams/v4/phases/25.3-group-templates/25.3-CONTEXT.md:50–53` is design, not merged proof. | The exact upstream remove-member action and default role grants are **UNVERIFIED**; opening the Manage members tab is not proof of every action it permits. Group removal, roster removal, disabling a site account and removing a fund approver are different operations. Upstream site-account blocking/cancellation powers are **UNVERIFIED** here. No evidence makes a group manager's power universal across other houses. |
| **T5. Approving fund actions and choosing the required count** | The founder's intended start is the organizer alone, with people added later; the actual fund's signers/count decide, not a universal two-of-three. Every payment links to a decision. `.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md:18`. These are intended rules, not a deployed owner inventory. | The earlier source record says role changes/departure can propose approver changes, but current approvers still approve/send them; a departed person remains an approver until confirmation. `.planning/gtm/PILOT-ACCEPTANCE-CHECKLIST.md:101–102`. Today's upstream behavior, actual owners/count and a successful handover are **UNVERIFIED**. The passed-vote route in the recorded source carries a payment out without asking owners again; `.planning/gtm/package/PRACTICE-FUND-TOUR-WORDS-1112.md`, section 1 and S8. Merely increasing an owner threshold does not prove every route needs a new owner signature or a prior house decision. |
| **T6. The first administrator account** | The installer makes the initial administrator, normally named `admin`, with a configured or random password, separate from the organizer created later. `docker/entrypoint.sh:482–501`. Current export code explicitly recognizes core's special first-account/admin policy (`P/src/Export/ExportAccess.php:32–37`), then applies its own stricter check. | The initial account is not a community fund and not a second organizer. Exact live UID, its current custodian and every upstream bypass are **UNVERIFIED**. The host can issue its sign-in link and controls the environment. No community-decision transfer of this operational account is shown. Giving everyone its password would not make named administrators accountable. |
| **T7. The host, including the fee-paying service** | People/tools with server or hosting-control access can reach the database/files and change or stop the service; today's terms say so. `P/templates/localnodes-site-terms.html.twig:56`. The recorded operator is the founder and agents under his accounts: `.planning/gtm/package/outreach/PILOT-SHEET-ANSWERS.md:57–60`. The fee service holds a separate sponsor key in the earlier fund record, not a fund-owner key: `.planning/gtm/LAWYER-BRIEF-1111.md:24`. | Moving site roles cannot remove these powers. Contracts, infrastructure accounts and a tested move to the community's own operator are separate handovers. Actual key custody is **UNVERIFIED**. A site manager's `view network fee account` permission is only a view grant (`P/modules/localnodes_web3/localnodes_web3.install:145–156`), not possession of that key or authority to spend a house's fund. A host promise to follow decisions remains an operational promise while it controls the server. |

**Privacy today:** site managers/administrators can still read private-group records; the narrowing is being built, not assumed merged. Founder TA-02 expressly asks to remove that broad interface access, while leaving server access as later work (`25.3-TOM-ANSWERS-1112.md:8–9,24` at the phase path above). Direct conversations already refuse nonparticipants, including administrators (`P/modules/localnodes_messages/src/MessageAccess.php:25–49`); that does not prove group-record narrowing has landed. Promoting another site manager before the narrowing can widen their access to other houses' records. The proposed second-organizer path below waits for a verified narrow role rather than hiding that grant.

## 2. The five steps

A community moves when its members agree and the named powers have actually changed, not after a timer or because a progress card was opened. It can stop at a step. A practice pilot may keep one organizer and one approver; this ladder is an optional route to shared authority, not a new enrollment condition.

**Rules used in this proposal.** Use the community's existing adopted rule where one exists. Before it has one, publish the initial participant list and obtain those people's explicit agreement to an interim appointment/adoption procedure; a lone creator's vote is not evidence that the other participants accepted it. Record an actual meeting and its deciding body/method/confirmer where appropriate, rather than inventing online responses. This bootstrap is a drafting proposal, not existing software enforcement.

For the subsequent template offer, reuse [the collected house-rule wording](HOUSE-RULES-WORDS-1112.md): everyone on the saved roster responds within seven days for everyday/money decisions, fourteen for changes to rules. A block needs a written reason and prevents agreement; responses can change while open; only the whole roster choosing Agree closes early. At the deadline, the proposed test needs the required responses, at least one Agree and no block. These numbers are offered defaults, not the books' rule or a universal requirement. The advanced path can split everyday and money rules. Use the currently adopted rule to replace itself; new rules apply to new decisions, with old rounds/history preserved. Founder authority: TA-03/04/06, `25.3-TOM-ANSWERS-1112.md:10–13`.

For this ladder, appointments to top powers, removals from them, changes of the decision body, export ownership and leaving the host are **protected authority decisions under the rule-change rule**. Ordinary spending uses the money rule. Treating those authority changes as protected is this plan's recommendation, not another founder ruling.

### Step 1 — One organizer starts the community

- **What changes:** establish the named organizer, first group and recorded export owner as in T1/T2. Show the initial operational administrator and host separately. Start any fund with verified practice units only; the organizer is its intended first approver. No shared “root password” is introduced.
- **Who agrees, and how:** the organizer accepts temporary setup responsibility; current participants can read the proposed interim arrangement before relying on it. No wider body's consent is claimed. Publish how another organizer can be appointed and how the initial rules will be adopted.
- **What members see:** “{Name} is looking after setup. Your community has not adopted its own site rules yet.” A small authority page names the organizer, export owner, fund approvers/count and host, with the actual status of each. It does not show private keys or other houses' records.
- **How it can be undone:** before others join, stop setup. After people rely on it, replace the responsible person through the agreed interim procedure and complete each affected handover separately. Closing an organizer's account is not fund-owner removal or erasure of records.

### Step 2 — A second organizer and a second fund approver

- **What changes:** appoint another named, active member to a bounded community-organizer role after the privacy narrowing is verified. The proposed duties are managing the whole-community group’s shared pages and membership, not private houses or unrestricted site-role grants. The nominee accepts the role. Separately, propose adding a second fund approver and explicitly choose the required approval count. Do not grant a private house's management role merely because someone helps the umbrella community. The existing export owner stays the sole owner unless a distinct transfer is agreed.
- **Who agrees, and how:** a protected appointment decision under the existing rule-change rule; before adoption, use the explicitly accepted interim procedure. Identify both the nominee's consent and the decision approving the appointment. Existing fund approvers authorize the fund change under the fund's current rules; the newcomer is not treated as an approver before confirmation. If the installed role hook already generated that request, continue it instead of making another.
- **Shared control, stated honestly:** the example offer is two approvers with both needed for direct owner-approved actions. This **two-of-two is a proposed example**, not a fixed product rule. One-of-two lets either act alone and must be described that way if chosen. Neither setting proves the automatic passed-vote route acquired another approval stage; show the actual route, and keep its separate decision requirement visible. The nominee needs a working signing method before a count change can leave the fund dependent on them.
- **What members see:** before/after names and counts, separate organizer/fund statuses, and the linked appointment decision. “Organizer appointed” and “Fund approver confirmed” appear only after their respective records confirm it. Until both are complete, the step remains partly done. No grant of export rights is implied.
- **How it can be undone:** a new protected decision can replace/remove an organizer; fund removal still needs the approvals valid at that time and confirmed execution. Never remove the old access before the successor can perform the agreed work. A failed or uncertain request stays pending for checking; it does not create a second appointment/payment or justify bypassing the fund's authority. If the handover cannot be completed, stay at step one and show which part is pending.

### Step 3 — The whole community adopts its rules

- **What changes:** use a group for the whole community as its rule-making home. Publish the participant/decision roster, everyday/money/rule-change rules, organizer duties and replacement route, appeal route, and the list T1–T7. The group starts with community matters; private house records remain with their own houses. Each decision/document starts house-only and may use the permitted wider audience; reading does not itself give a response right (founder TA-02).
- **Who agrees, and how:** the first adoption follows the accepted bootstrap procedure, not a count silently selected by the creator or the very proposed rule being ratified. Proposed gentle default: all named initial participants expressly accept the first roster and procedure; an unresolved objection means the charter remains proposed. Thereafter rule changes use the community's existing rule-change rule. Do not remove an objector from an open round to make it pass; retain the old round and use the recorded roster-change/replacement process.
- **Umbrella co-op / market example:** start with named people on a clearly stated community roster. An umbrella may propose named house delegates; a market may propose its participating vendors. State who the body represents and how replacements are appointed before adoption. No automatic one-house-one-vote, legal voting entitlement or nested fund ownership is invented. Local house decisions stay local; the community body decides only the powers actually delegated to it.
- **What members see:** “These are the rules your community adopted on {date}.” Show the deciding body, rule version, what it can decide and which technical controls still sit with organizers or the host. A link to change the rules uses the current rule, without altering open rounds.
- **How it can be undone:** amend or replace the rules under the old rule-change rule and preserve the previous version. Replacing the charter does not erase past payments, other houses' authority, a member's objection or an open round's saved inputs. The charter cannot make a new host or fund arrangement happen merely by saying so.

### Step 4 — Top powers require a passed community decision

- **What changes:** connect each supported site action below to a specific agreed authority decision, its exact target and an application record. An appointment or removal is effective only after the responsible system confirms it. A generic “members voted” note is insufficient. Until a control exists, name the human executor and mark it **policy only**, not software-enforced.

| Power from section 1 | Protected decision and responsible executor |
|---|---|
| T1 / T3 — appoint/remove an organizer or site manager; change role powers | The community's rule-change decision names the person and exact powers. A permitted executor applies that change once; it must not permit silent re-granting through another ordinary role-edit path. Group-manager and site-role changes remain distinct. |
| T2 — export owner; release a full copy | One decision appoints/replaces the recorded owner; a separate release/exit decision authorizes the particular full-site copy and intended recipient. The recorded owner still supplies fresh confirmation for request/download. Passing a decision does not give every participant access to the archive. |
| T4 — membership/roster/account action | The appropriate body's protected decision names the scope: a house manages its own membership; the community decides its own roster or site-wide account action. Retain reason, notice and an accessible review route. The affected person does not have to leave to contest the action. No removal is used to rewrite a completed result or silently pass an open one. |
| T5 — fund approvers/count or spending | Approver/count changes use the protected rule; individual payments use the money rule and link their amount, recipient and purpose to that decision. Current fund authority still carries out the authorized change until step five's enforcement is established. |
| T6 — operational administrator | A protected decision names the accountable operator/custodian and permitted work. An administrator agrees to follow it and records actions; while broad server/admin access remains, this is **policy only**, not proof that the account cannot bypass the site. |
| T7 — host, fee-service operation, restore or closure | A protected decision authorizes the provider/operator change, fee-funding arrangement, restore or exit. People controlling the hosting accounts must agree and perform it. Fee funding is a money decision where money is spent. The host cannot be technically bound by a gate in code it can replace. |

- **Who agrees, and how:** the saved community rule-change rule decides authority changes; an affected house uses its own rule for powers it has not delegated. Routine bills use the money rule. Changing the rules, reducing the number required or suspending a decision gate is itself a protected change under the old rule. The assistant may explain or draft; it never authorizes or applies a change on its own.
- **What members see:** “Agreed {date} · Applied {date} by {name}” only for confirmed changes; otherwise “Agreed · Waiting to be applied,” with a reason. The authority page distinguishes enforced site checks from organizer/host commitments. A manager cannot mark a blocked or failed decision as agreed.
- **How it can be undone:** a new protected decision reverses a reversible appointment/setting through the same gate. It does not turn the first organizer back into a permanent override. Emergency help must follow a defined, visible procedure; this proposal adds no hidden host key or last-organizer bypass. If a needed authority is unavailable, pause the handover and record the limitation rather than claiming enforcement.

### Step 5 — The fund enforces its rules; the community can leave its host

- **What changes:** require the fund's public execution rules to enforce the authorized decision for every money-moving route, including direct owners, enabled execution modules and changes to those rules. A page that refuses a button is not enough. This is future work, not a claim that the current Safe setup already does it. The host keeps no fund-owner key; its separate fee-paying service does not choose the community's payments. Real use remains held for the lawyer and the existing security/release gates; no new contract is approved by this writing.
- **Who agrees, and how:** adopting the fund controls and naming the receiving operator are protected decisions under the current rule-change rule. Spending still uses the money rule. A house's agreement is required before powers it retains are delegated upward. Public-record notices and key/sign-in continuity must be understood before confirming a new arrangement.
- **Leaving:** the appointed export owner obtains the authorized copy and a trusted helper restores it on a separate server. The copy includes accounts and every group's private records/files, plus a readable published library; direct messages are omitted, recovery backups are a different product, and service keys/search indexes do not travel (`P/src/Export/SiteExporter.php:22–47,63–89`; `docs/SITE-EXPORT.md:3–17`). The community checks sign-in, private-group access, files, search, the assistant and its fund connection with its own provider/operator arrangements. Reapply access removals made after capture. Take an agreed final copy after edits stop, then arrange old hosting closure; an export request does not cancel hosting. The receiving operator's first account and server powers remain real powers and are named, not wished away.
- **What members see:** “Your fund follows the rules recorded here” only after an actual enforcement check. “Your new site is ready” only after the restored site's checks; “Old hosting closed” only after closure is confirmed. Separate the retained public fund record from the website history and the organizer export's omission of messages. Practice records do not turn into real money during the move.
- **How it can be undone:** replacing the operator or changing a reversible fund control requires another protected decision and a confirmed handover. A completed payment or disclosed/downloaded record cannot simply be undone; a correction/refund is a new authorized action. Going back to a previous host requires a fresh, current copy and access checks, not blindly loading an old snapshot. A future host remains accountable through the same process. Export supports exit; it is not by itself proof that members had effective voice.

## 3. Gaps, smallest first within the sequence

These are gaps against this proposal, not a new general audit or implementation authorization. No new runtime evidence was produced.

| Step | Smallest missing piece first | What follows before calling the step complete |
|---|---|---|
| 1 | A readable inventory of the actual organizer, first-group manager, export owner, fund owners/count and operational custodian; verify upstream role grants that this clone cannot settle. | Clearly mark temporary authority and practice-only funds. Do not call the community-named first group a ratified governing body. |
| 2 | A safe, bounded second-organizer appointment after the private-group role narrowing is verified; show export ownership separately. | Linked appointment decision, nominee acceptance, existing/generated fund-change request, usable signer and confirmed approver/count change, with separate progress and reversal records. Exact upstream hooks/signing compatibility remain UNVERIFIED. |
| 3 | A first-adoption procedure and a complete, reviewable community roster; then the whole-community group/rule adoption flow. | Use collected house-rule wording with explicit adoption/history and advanced options. Current founder answers are design authority, not proof that decision/roster software has merged. Define the community's scope without taking houses' powers. |
| 4 | First link one organizer appointment to a passed protected decision and confirmed application; then cover the other T1–T7 actions. | Close alternate ordinary permission-edit paths before calling a control enforced; preserve disputes/history. Expose host/operational actions as policy-only while those operators retain a bypass. Export consent/transfer policy is still unsettled. The design record itself leaves proposal-only enforcement to Phase 26 (`.planning/workstreams/v4/phases/25.3-group-templates/25.3-CONTEXT.md:53`). |
| 5 | First prove the authorized whole-site export and restore with a successor operator; this can use practice funds. | Independently review and prove fund enforcement across all routes/settings before making that promise; transfer provider/signing/fee-service arrangements and confirm closure separately. Whole-site exports omit messages, so a promise to move every conversation is not available. Nested group-owned community funds are not supplied by this plan. |

## 4. Why these steps follow the readings

These are **our inferences from the wiki**, not numerical rules or an approved constitution supplied by its authors.

- Schneider's [Implicit Feudalism note](../../wiki/concepts/governable-spaces-01-implicit-feudalism.md), lines 17–27, distinguishes expressing a view from replacing the person who decides. That is why a second helper or a poll is not called a completed transfer of power.
- [Governable Stacks](../../wiki/concepts/governable-spaces-04-governable-stacks.md), lines 17–27, connects decisions, ownership, resources and portability. The ladder keeps site roles, actual fund authority, the export and the host as separate handovers. [Metagovernance](../../wiki/concepts/governable-spaces-06-metagovernance.md), lines 17–27, supports locating decisions at the appropriate level; it does not prescribe group-owned accounts or automatic delegate voting.
- The wiki's [Ostrom note](../../wiki/raw/articles/ostrom-principles-2009-1111.md), lines 6–8, names boundaries, participation in changing rules, accountable monitoring, accessible dispute resolution and nested institutions. It is a selective publisher-excerpt record, not a full PDF capture. Here those ideas become an explicit roster, member-owned amendment procedure, visible application history, review of removals and bounded community/house responsibilities. It gives no two-of-two threshold, seven-day default or required implementation.
- [Commons self-governance](../../wiki/concepts/commons-self-governance.md), lines 15–31, and [the house-rules query](../../wiki/queries/what-these-mean-for-house-rules.md), lines 23–43 and 53–59, warn against treating local control, a supermajority or exit as sufficient protection. Members need a way to contest authority without first leaving their community. None of this claims a resident can withdraw a share of a house's money or determines legal voting rights.

## 5. One page of proposed member words — starting step two

**Placement note, not screen text:** this is a draft for the future bounded appointment flow. Do not place it over an unqualified site-manager grant while role narrowing is unverified. The review must explain the actual fund route and proposed approval count; it must not add another payment or duplicate an approver-change request. Substitute only verified names, the linked decision and actual settings. If those prerequisites are missing, use the unavailable words below, not a success state.

---

### Share the work

Invite another member to help organize this community. You can also ask them to become a practice-fund approver; the two changes are confirmed separately.

**Who will help?**

Choose a current community member: **{Name}**

They will be asked to accept duties for the community’s shared pages and membership. This appointment does not make them an organizer of another house or give them the right to download the whole site.

**The decision behind this change**

**{Appointment decision} · {Agreed date}**

No agreed appointment decision yet? **Open an appointment decision**.

**Also ask this person to approve practice-fund actions**

[ ] Add {Name} as a practice-fund approver.

Approvers after the proposed change: **{You} and {Name}**. Required approvals for actions controlled by this list: **{current count} → {proposed count}**.

A money decision and a fund approval are separate. The review shows how an agreed payment is carried out and which approvals it needs. Practice money has no real value.

**What happens next**

Review the exact powers and approval count. The organizer appointment waits for acceptance and confirmation; the fund change waits for the current approvers and the fund's confirmation. Your export owner stays **{Owner}**.

**Review these changes**

Secondary link: **Keep organizing on my own for now**

After review while waiting: **Organizer appointment: waiting · Fund approver: waiting**. Show each actual result separately; skip the fund status if it was not requested.

After both confirmed: **{Name} is a community organizer and a practice-fund approver.**

If no safe appointment path is available: **Sharing organizer duties is not available yet. You can keep practising with your current organizer and approver.**

---

The single page starts requests; it does not grant authority by displaying a name, checking a box or finishing a tour. Its approval terms and interim/adopted decision summary must match the community's real saved rules.
