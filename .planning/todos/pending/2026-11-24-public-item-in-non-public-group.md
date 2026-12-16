# A public item inside a group that is not public: kept as Open Social means it; mark it clearly

gate: pilot

**Ruled 2026-11-25 (register G14): we keep Open Social's behaviour.** A group whose visibility is community or members may publish a public item when its managers allow "public"; anyone can read that item, and the group itself stays hidden. The laptop lead's ruling, on the owner's lean of 11-25: he asked whether invite-only group dashboards are still visible, which makes sense so that one can see, for example, a fraternity's open house.

The fix planned here on 11-24 ("the server refuses public for a non-public group") is **withdrawn**: it would have removed a working upstream feature.

## Why: upstream's own tests say so (Open Social 13.1.0, read 11-25, not run)

Paths under `html/profiles/contrib/social/`.

- A signed-out visitor sees a public topic in a community group and does not see the group's name: `tests/behat/features/capabilities/groups/flexible/content/view/outsider-anonymous/groups-flexible-content-view-outsider-anonymous.feature:88-100`. The same for a secret group, topic and event: `:168-194`.
- A community group that allows only "public" holds a public event a signed-out visitor sees on explore: `tests/behat/features/capabilities/activity-stream/activity-stream-group.feature:14,17,59-64`.
- On the group add form "public" is unticked for a non-public group as a default the manager can tick again, not a lock; the code comment: "On edit we want users to be able to consciously decide" (`modules/social_features/social_group/modules/social_group_flexible_group/social_group_flexible_group.module:250-269`).
- Join method (open, request, invite) plays no part in who can view an item.
- The site-wide switch `disable_public_visibility` (`modules/custom/entity_access_by_field/config/install/entity_access_by_field.settings.yml:1`) ships 0. We leave it.

## The one item left (gate: pilot)

An item that is public inside a non-public group shows a clear "Anyone can see this" mark on the item and on its edit form, so nobody publishes to the world by accident. First step: say what upstream already shows in those two places (the visibility badge on the item, the option's label and description on the form), from a run with a screenshot; then add only what is missing.

## The branch and its test

Branch `public-item-community-group` (`8a3783ff`, on the hub): one kernel test, `CommunityGroupPublicItemTest`, red with "a signed-out visitor may view the item" and "a signed-out visitor's listing holds the item". It asserts the opposite of the ruling. **Do not merge it.** It stays as a record of upstream's behaviour, shown by a run.

Architecture phase 8 (`.planning/workstreams/architecture/phases/08-sharing-public-pages-between-sites/`, `08-RESEARCH.md:95-106`, `08-CONTEXT.md` D-02 and D-16(d)) drops it as a failing-first test. Instead phase 8 treats the public items of a hidden group as publishable to a hub **without the group's name**.

## Demo content

Checked 2026-11-24: no non-public demo group allows "public" items. The event "Community Land Trust Open House" in Hollyhock Commons Land Trust (`localnodes_demo`) was changed that day to match its group. It may go back to public if its group allows "public"; low priority.
