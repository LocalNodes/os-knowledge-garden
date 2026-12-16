# LocalNodes Moderation

Who may remove an item, and who reads a report about one.

## Removing

- The site manager removes topics, events, posts and replies **outside members-only groups**, and edits any site page.
- Inside a members-only group (or an item marked for its group's members only) only the item's owner and the group's organizers change or remove it. A site role changes nothing there, also for a site manager who is a plain member of the group.
- The permission is "Remove items outside members-only groups". The platform's install keeps it on the site manager's list.

## Reports

Reporting is Open Social's (`social_content_report`): the Report link, its form, the reasons and the site's list at `/admin/content/reports`. This module changes four things.

1. **Where a report goes.** A report on an item outside members-only groups goes to the site's managers. A report on an item inside one goes to that group's organizers only: it is not on the site's list, the site manager cannot close it, and no notice or email about it leaves the group.
2. **The organizers' page.** Each group has a Reports tab (`/group/{group}/reports`) for its organizers: the open reports on items in the group, with View, Remove and Close report.
3. **The words.** The help line under the reason says who will see the report. The site's list and the settings page use plain words. After a report the page says "Your report has been submitted."
4. **Imported pages.** An imported library page keeps its own "Report a problem with this page" link; Open Social's Report link is not shown there, so there is one way to report it.

## Install

Everything arrives by a fresh install or by turning the module on: `localnodes_moderation_install()` gives the site manager and the organizer role their permissions and rewords the site's list. There is no update function.

## Tests

- `tests/src/Kernel/SiteManagerRemovalTest.php`: who may remove whose item, kind by kind and place by place.
- `tests/src/Functional/`: the member's report step, the site's list, the organizers' page and the site manager's daily jobs, as page requests on a real install.
