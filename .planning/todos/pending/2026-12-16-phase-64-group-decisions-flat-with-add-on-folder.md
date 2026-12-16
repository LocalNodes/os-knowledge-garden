---
created: 2026-12-16
title: Phase 64 builds group_decisions flat, with no platform dependency and an add-on folder for its Open Social screens
area: decisions (Phase 64), module layout
source: orchestrator decision H44 (rulings register), from `.planning/research/module-map-1216/MODULE-MAP.md` Problem 5; names ruled by the owner in H42
---

Phase 64 (branch `v5-64-decide`, discuss checkpoint only, no plans yet) builds the new `group_decisions` module. Plan it in this shape from the first commit, while it costs nothing:

- **Where:** flat under `html/modules/custom/group_decisions/`, not nested under `localnodes_platform/modules/`.
- **No dependency on `localnodes_platform`:** nothing in its `.info.yml` or `composer.json`, and no platform service id, route, class, function, config id or state key in its code. Building on `localnodes_consensus`, as discuss area A1 decided, stays allowed for now. Consensus folds into the `group_decisions` project after the pilot (H47).
- **Open Social screens in an add-on folder:** `modules/social_group_decisions/` inside the module, named as ruled (H42). It holds the group tab, blocks and Open Social-specific forms. The general module keeps the records, access handlers and the decision logic.
- **Access through group permissions:** a `group_decisions.group.permissions.yml`, never a role id or group type name written in code. The distribution grants the permissions to Open Social's group roles in its config.
- **No LocalNodes words** in the module or its add-on (ids, state keys, labels). The one exception is the dependency on `localnodes_consensus`, which lasts until consensus folds in after the pilot (H47). LocalNodes choices arrive as configuration from the platform or a recipe.
- **On every site:** the platform's `.info.yml` lists both `group_decisions` and `social_group_decisions` if every site should have them, so a site moved to a new image gets them through `turn_on_required_modules()`. Check that on the existing-site leg of the walk.

**Members-only rule.** Hiding a members-only group's decisions needs `MembersOnlyScope`, which still lives in the platform. Do not reach into the platform for it. Either do the move in `2026-12-16-members-only-scope-own-module.md` first and depend on the new module from `social_group_decisions`, or have the add-on offer a plug-in point that the platform fills. The Phase 64 planner picks one and says which in the plan.

Add a "stands alone" test: install `group_decisions` with only its declared dependencies and open its main page. That is the module map's per-module proof of its layer.
