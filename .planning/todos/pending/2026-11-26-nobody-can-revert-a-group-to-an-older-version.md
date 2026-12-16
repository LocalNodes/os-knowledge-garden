# Nobody on a site can revert a group to an older version any more (a product fact to decide)

Shown by a run on 2026-11-26 (the fix of the group visibility form's test): since the administrator role stays out of groups it is not in, no shipped group role holds the right to revert a group's version, and neither the group's organizer nor the site's first account is offered a Revert control. Before that change an administrator outside the group could revert.

The refusal the test proves still holds (reverting a group to a members-only version is refused plainly); the test grants the organizer's group role the right inside the test only.

To decide: should a group's organizer be able to revert the group to an older version (then the right goes into the organizer's role in module config, with the refusal test as it is), or is "nobody" the intended rule (then the revert page and tab can be hidden)? Unlikely to be missed on a pilot site; not a privacy matter.
