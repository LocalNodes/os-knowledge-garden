Status: draft, not posted. Nothing is posted upstream without approval; this one goes upstream with our other drafts. Repro on plain Open Social: shown by a run on a plain install (see the end).

# social_event_managers: adding an organizer to an event hides the person who created it from the Organizers block

- Project: Open Social (goalgorilla/open_social), module social_event_managers
- Version seen: Open Social 13.1.0
- Component: `modules/social_features/social_event/modules/social_event_managers/config/install/views.view.managers.yml` (display `event_managers`, the "Organizers" block on the event page), and `social_event_managers_form_node_event_form_alter()` (`social_event_managers.module`)
- Category: bug, user interface
- Our workaround: none upstream yet; our own module turns on `author_as_manager` at install and lists the creator beside the added organizers.

## Problem

The Organizers block on an event page lists only the users in the event's "Organizers" field (`field_event_managers`). The person who created the event is not in that field unless the site has turned on the setting "Author as event organiser" (`social_event_managers.settings:author_as_manager`, `false` in the module's `config/install`).

So, with the default setting:

- An event with no added organizers shows no Organizers block. The creator is shown only as the author in the event header.
- When the creator adds a co-organizer, the block appears and lists **only the co-organizer**. Anyone reading the page sees that person as the event's organizer, and the creator disappears from the block.

Turning the setting on later does not help events already made: it only pre-fills the field on the add form, so their creator stays missing.

## Steps to reproduce

1. Install Open Social 13.1 with its defaults (do not change the event organiser settings).
2. As user A, create an event (any visibility, any group or none) and save it. Open it: no Organizers block; A is shown as the author.
3. Edit the event, add user B under "Organizers" (the "Add another organizer" field) and save.
4. Open the event as any user who may see it: the Organizers block lists B only. A is not listed.
5. Turn on "Author as event organiser" ("Set author of event as event organiser automatically.") at `/admin/config/opensocial/event-managers`, then open the same event again: still B only.

## Proposed resolution

The block should list the event's creator together with the added organizers, whatever the setting, for new and existing events:

- In `views.view.managers`, display `event_managers`: also list the node's owner (for example a second relationship on the node's `uid`, with the rows de-duplicated), with the owner first; or
- in a `hook_views_pre_render()` of the module, add the owner's profile to the result when the owner is not among the listed organizers.

Optionally label the rows ("Created this event", "Organizer") so readers can tell them apart.

The setting `author_as_manager` then only decides whether the creator may manage the event as an organizer; it no longer decides whether they are shown.

## Prior art

Drupal Commons' events added an organizers field, filled it with the creator on the form, and backfilled existing events with their creator in an update function (drupal.org node 1936644). That keeps the data complete, but needs the backfill; listing the owner at render time needs none.

## Run on a plain install

A Functional test on Open Social 13.1 (profile `social`, none of our modules installed, `author_as_manager` off as installed), steps 2 to 5 above, read as a third signed-in user. Result: `OK (1 test, 25 assertions)`.

- Step 2, no organizer added: no Organisers block.
- Step 4, B added: the block reads "Organisers" and B's name only; A is not listed.
- Step 5, the setting turned on afterwards (caches cleared): the block still reads "Organisers" and B's name only.

The block's label on the page is "Organisers" (British spelling, from the view); the field on the form is "Organizers".
