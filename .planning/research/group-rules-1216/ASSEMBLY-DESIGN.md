# Rules from parts, adopted by a group vote

Deliverable (b), 2026-12-16. A design with no code, for review. Nothing here is decided.

## The idea in one paragraph

A group builds its rules the way CommunityRule does: start from a template for its kind of group, keep or drop **parts**, write each part in its own words and set its numbers. When the draft is ready, a member proposes it, and the group adopts it with the decision process it already has. When the decision passes, `group_agreements` publishes the result as a new named revision, exactly as an organiser publishes one today, and every member is asked to accept it. Changing one part later is the same path with a smaller draft.

## What exists today

`group_agreements` (Phase 61) already does the second half well:

- `GroupRules` is one named revision of a group's rules: name, body (plain text), "how the group agreed" (free text), "what changed" (required after the first revision), publisher and time. A saved revision is never changed; a change is a new revision.
- `RulesAcceptance` records which member accepted which revision and when. Earlier acceptances stay.
- Members who have not accepted the current revision are prompted, and accepting leads to the welcome card.
- One group permission, `publish group rules`, granted to the organiser role. Publishing asks for a free-text line saying how the group agreed.

What it does not do: the body is one block of text with no structure, and "how the group agreed" is a claim the organiser types, not a link to a decision. `localnodes_consensus` separately keeps the group's decision rules (method, quorum, days for everyday, money and rule-change decisions), and its `rule_change` decisions can only carry changed decision rules.

## What we take from whom

- **CommunityRule**: parts with the group's own wording and typed settings; templates as pre-filled part sets; fork and edit; every published version fixed; keep the rules apart from their data (who holds a role, the duty list).
- **Hylo, Aragon, Hats**: accept the current version to take part; re-accept on change. Hats adds a grace period before rights lapse.
- **Decidim**: amend one part, see the old and new text side by side.
- **Karrot**: a review date on each part.
- **Gardens and Chore Wheel**: rules and voting settings change together; a change to the list of duties or spending rules goes to the group as a proposal.

## The pieces

### 1. Parts

A **part** is a reusable section of rules. It has:

- an id (`membership.join`, `decisions`, `conflict`, …) and a heading;
- a **section** it belongs to, which fixes the order on the rules page (purpose, values, membership, roles, decisions, money, duties, space, events, conduct, conflict, records, changes, review, ending, where things are);
- **starter text** with blanks for the group to fill;
- **settings**: named, typed values the text refers to. The types are few: days or months, a share, a percentage of members, a count of people, an amount, a decision method, a time of day;
- an optional **link to live configuration** (only `decisions` has one today: its settings are the group's decision rules);
- a source note and licence (ours: original text; see "Licences").

Parts are configuration shipped in YAML (`config/install`), like `house_v1`. A group can also add a **custom part**: a heading and free text, with no settings.

### 2. Templates

A **rules template** is an ordered list of parts with preset settings. One per kind of group: house, co-op, cohousing, membership organisation ([TEMPLATES.md](TEMPLATES.md)). The group set-up template (`house_v1` and its future siblings) names its rules template, so a new house starts with the house rules draft already in place, marked "Example · not adopted", as its starter pages are today.

### 3. The draft

A group has at most **one draft** at a time. It is the only changeable thing in this design. It holds, in order, each part the group kept, with the group's wording and setting values, plus any custom parts, and it records which revision it started from.

The screen:

- **Start**: "Start from a template" (the kind's template is preselected) or, once rules exist, "Change the current rules" (the draft starts as a copy of the current revision).
- **Edit**: one card per part, in section order. Each card shows the text with its settings as small fields inside it ("Quiet hours are [10 PM] to [7 AM]"). A card can be removed or moved within its section. "Add a part" offers the parts the template left out and "Write your own".
- **Preview**: the rules exactly as members will read them, plus, when changing existing rules, the old and new text of every changed part side by side.
- **Propose**: opens the adoption decision (below). Proposing freezes a copy; the draft can keep changing, but the proposal does not.

Who may edit the draft: anyone with a new group permission, `draft group rules`, granted to members by default in co-op, cohousing and house groups, and to organisers only in membership-organisation groups. The template sets this.

CommunityRule's nesting (a module inside a module) is left out. Sections give enough structure, and nesting makes the screen and the diff harder to read.

### 4. Freezing a proposal into text

When a draft is proposed it is **rendered**: each part becomes a heading and its text with the settings filled in, in section order, and the whole becomes the plain-text body a `GroupRules` revision already holds. Alongside the body the revision keeps a **structured copy** of the parts (part ids, wording, settings, source revision) so a later draft can start from it and a diff can be made part by part.

The body stays the thing members read and accept. Acceptance, prompts, the welcome card and every existing test keep their meaning: a member accepts the text they saw.

### 5. Adoption by a group vote

**Proposing** opens a decision in the group's decision module with:

- the rendered rules as the decision text, and the per-part changes as its summary;
- the group's rule-change settings (method, quorum, days), frozen when it opens, as every decision already is;
- when the `decisions` part changed, the new decision rules as the decision's proposed rules, so that **one decision changes both** the written rules and the live decision rules. This is the case `localnodes_consensus` already supports: its `rule_change` decisions must carry proposed decision rules and apply them on agreement (`RoundLifecycle::applyRuleChange()`). When `decisions` did not change, the proposed decision rules are the current ones unchanged.

**When the decision passes**, `group_agreements` publishes the frozen proposal as the next revision. Nobody types anything:

- name: from the draft (required, unique in the group, as today);
- "how the group agreed": written from the decision record, for example "Adopted by decision 42 on 3 March 2027: 9 of 12 members agreed, quorum 8";
- "what changed": the list of changed parts;
- a link to the decision record.

**When it fails or is withdrawn**, nothing is published, and the draft is still there to rework.

**If the rules changed while the vote was open** (another proposal passed first), the later proposal cannot be published over it. It closes as "These rules changed after this proposal was made", the same thing `AcceptRulesForm` already tells a member whose page went stale. The draft can be rebased on the new revision and proposed again.

**Groups without a vote.** A group whose rules say the organisers decide (a meetup posting its code of conduct, for example) keeps today's path: an organiser publishes, and the "how the group agreed" line is typed. The draft and parts still work; only the last step differs. The rules page says plainly which way the current revision was adopted, so members can see whether a vote stood behind it.

### 6. The first rules

A new group has no rules to change and few members. The set-up template already hands the group its starting decision rules, and those cover the first adoption: the founding members adopt the first rules by the template's rule-change settings. If the group has fewer than **three** members, the organiser can publish the first revision directly, and the first part of the rules page says "Adopted by the organiser before the group voted on its rules". This follows CommunityRule's advice to describe how the group really works.

### 7. After adoption

- Every member is asked to accept, as today.
- **Grace period (from Hats)**: the template can set a number of days after which a member who has not accepted the current rules keeps their membership but loses the rights the rules name (in the co-op template, voting). The default is no grace period and no loss of rights, which is today's behaviour.
- **Review dates (from Karrot)**: each part keeps the date it was last adopted. A part with a review period (the `review` part sets it) shows "Review due" after that date, and organisers get a notice.
- **Reports cite a part (from Hylo)**: each part has a stable anchor on the rules page, so the report form in `localnodes_moderation` can offer "Which rule does this break?" with the group's parts as the list. That is a later change to moderation; parts make it possible.

### 8. Changing one part

"Suggest a change" sits on each part's card on the rules page, for members with `draft group rules`. It starts the group's draft from the current rules with that part opened for editing. The proposal shows only the changed parts, old beside new, as Decidim's amendments do. A suggestion from a member without the permission goes into the group as a post that cites the part, so an organiser or member can take it up.

## Where the code would live

Following the four layers in the 12-16 module map:

- **General `group_agreements` (layer a2)**: parts and templates as config entity types, the draft, rendering, the structured copy on a revision, the publish path, a new **plug-in point** for "this proposal was adopted, publish it" and "this proposal can no longer be published". No dependency on any decision module and no LocalNodes words, so the module stays publishable. The current dependency on `localnodes_platform` (for `MembersOnlyScope`) goes when that rule moves to its own module, as the map already recommends.
- **The decision module (`group_decisions`, Phase 64, on `localnodes_consensus`)**: fills that plug-in point. It opens the `rule_change` decision with the rendered text and the proposed decision rules, and on agreement tells `group_agreements` to publish. It needs one addition: an event when a decision closes as agreed, which `RoundLifecycle` does not dispatch to other modules yet (only the proposal feed's `CLOSED`).
- **LocalNodes (layer c)**: the part library's wording, the five templates, which template each set-up template names, and which roles get `draft group rules`. All in `config/install`, no update hooks.
- **Open Social add-on (layer b)**: the draft screen, the side-by-side view and the "Suggest a change" buttons, styled like the existing rules pages.

## What is left out on purpose

- Nesting parts inside parts.
- A public library of other groups' rules (CommunityRule's Library). Rules stay inside the group, under the group's privacy, as today. Sharing a template across sites is a later question.
- Several drafts at once, and competing amendments to the same part. One draft per group keeps the vote clear; a second idea waits for the first to be decided.
- Onchain signing. On a web3 site, the hash of each adopted revision could later be published so a Hats agreement module can require it. Not before the pilot.
- Decision methods the consensus module does not have. Templates that name consent, majority or ranked choice fall back to consensus until those methods exist, and the draft says so.

## Licences

The part texts in [TEMPLATES.md](TEMPLATES.md) are written fresh. CommunityRule's own module and template texts are CC BY-SA 4.0, so copying them would oblige us to license the parts, and arguably each group's adopted rules, under CC BY-SA with credit. Its code is GPL-3.0 and in Ruby and JavaScript, so nothing would be reused anyway. The ideas (parts, settings, templates, forking, fixed published versions) are free to use. A group's own adopted rules belong to the group; whether starter text should carry a licence at all (for example CC0, so a group can do anything with it) is a question for the owner.

## Questions for the owner

1. Should members draft by default in houses, co-ops and cohousing groups, or only organisers until the group changes it?
2. Is one shared decision for "rules text plus decision rules" right, or should written rules be adopted as an everyday decision when the `decisions` part is unchanged?
3. Should a missed re-acceptance ever cost a member a right (the co-op template's "cannot vote until they accept"), or should the prompt stay a prompt everywhere?
4. What licence, if any, should the starter part texts carry?
