---
created: 2026-11-24
title: Reading a new node's computed "groups" field makes its next save delete its house relationships (Open Social behaviour)
area: houses
files:
  - html/profiles/contrib/social/modules/social_features/social_group/src/Plugin/Field/SocialGroupReferenceItemList.php
  - html/modules/custom/localnodes_platform/src/Mention/NewHouseMentionContext.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/NewNodeHouseRelationshipsTest.php
---

## Problem

LOW as a todo, because our own trigger is fixed (see below). In Open Social, `SocialGroupReferenceItemList::postSave()` treats a computed `groups` list as the whole truth. If anything reads the field while the node is new, it is marked computed with an empty list. The next save of that same node object then deletes every group relationship that was added in between (`$should_be_deleted`, line 192-194). Any other code that reads `$node->groups` early, and any import or script that makes a node, attaches it with `addRelationship()` and saves the object again, can hit the same data loss.

Our trigger was `NewHouseMentionContext::groups()` in the presave mention check. It now reads a clone. The regression test is `NewNodeHouseRelationshipsTest`.

## Solution

Per CLAUDE.md, a change to contrib goes through a patch in `patches/` with a draft issue in `patches/issues/`. The upstream fix would be for `postSave()` to act only on a list that was set with values (not merely read), or to compare against the original value. Not urgent: write the draft issue when the next contrib patch round happens.
