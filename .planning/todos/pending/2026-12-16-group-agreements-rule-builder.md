---
created: 2026-12-16
title: Let a group assemble its own rules from building blocks (CommunityRule-style), and the open question of site-wide rules
area: group_agreements, group_decisions
source: owner's question in the chat of 12-16; the Claude Projects thread on starter Rules templates (12-16)
---

`group_agreements` (Phase 61) already lets a group publish named rules, keeps who accepted which version, and prompts members when the rules change. The owner asks whether we could build something like CommunityRule (communityrule.info, CU Boulder's Media Economies Design Lab), where a group assembles its rules from ready-made parts:

- how decisions are made;
- who can join and how;
- what happens in a conflict;
- how the rules themselves change.

The group then adopts them.

Direction, not yet planned:

- A rule builder inside `group_agreements`: a group starts from a template (co-op, house, cohousing or ecovillage, membership organisation; no meetup template, since a meetup that has rules at all usually has just a code of conduct, which `group_agreements` already covers without a vote, per the owner's point of 12-16), swaps parts in and out in plain language, and adopts the result by a `group_decisions` vote. The first Rules vote needs a simple majority taking part (the owner's answer of 12-16). Later changes go through the same vote, and members accept the new version as they do today.
- Learn from CommunityRule and the slice leaders, and write our own text. Check each source's licence before reusing any wording.
- Input: the Claude Projects thread's research, landed on hub main from draft PR #118 in `.planning/research/group-rules-1216/` (templates, the parts-and-vote design, site rules, sources with licences). Its meetup template was dropped on landing. Where the design differs from a ruling, the ruling wins: the first Rules vote is a simple majority of the members taking part, not the template's rule-change settings in the design's section 6.
- The design's four questions, decided 12-16 by the orchestrator on the owner's standing delegation (he can overrule):
  1. Members may draft rules by default in house, co-op and cohousing groups; organisers only in membership organisations. A draft changes nothing until a vote adopts it.
  2. Every change to the rules goes through one `rule_change` decision, which carries the decision rules too, whether or not they changed. One kind of vote for rules keeps it simple.
  3. Not accepting new rules never costs a member a right during the pilot. The prompt stays a prompt; a grace period that removes a right is left for later and off by default.
  4. Our starter texts carry CC0, so a group can reuse or change them freely. A group's adopted rules are its own.

Open question, kept small on the owner's request: does a whole community (the site) need its own rules too? Who sets them (the site owner at setup), and how members amend them (a community-wide vote)? Two candidates:

- reuse `group_agreements` with the community's first group (W23, "<Community name> Commons") as the place the site-wide rules live;
- Open Social's data policy feature (`drupal/data_policy`, already in our build), which keeps versioned terms that members accept but has no member vote.

Decide this when the builder is planned, not before.
