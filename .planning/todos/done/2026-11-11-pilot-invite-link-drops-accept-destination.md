---
created: 2026-11-11
title: The invite mail's link loses its way to the accept page
area: platform
gate: launch
source: pilot first hour (PILOT-FIRST-HOUR-PLAN.md, launch-gate list; built record PILOT-FIRST-HOUR-BEFORE-AFTER.md), 2026-11-11
---

## Problem

Seen in DDEV on 2026-11-11. The stock group invite mail links to `/user/register?invitee_mail=…&destination=‹absolute URL›/social-group-invite/‹id›/accept`. Drupal ignores an absolute `destination`, and the new member also has to sign in from a separate welcome mail first, so they never land on the accept page. They have to find "Invites" in the menu behind their profile picture. The guide's step 6 says so, but it is the step a new member is most likely to miss. The mail's subject also names the site as "Drush Site-Install" on a site whose name was never set.

## Solution

Make the destination relative (or carry the invite through registration and the first sign-in) so the new member lands on the accept page. Check that the site name is set at install, so invite mails don't say "Drush Site-Install".

## Done (2026-11-11, branch pilot-first-hour-followups)

The cause above was wrong. The destination is not dropped for being absolute: `user.settings verify_mail` is on, so registering does not sign the member in, and the welcome mail's one-time sign-in link (core `UserController::resetPassLogin`) always opens the account page to set a password, with no destination. Open Social's own first-sign-in handler (`social_user`, ordered last) then sends them to their profile.

Fixed at our layer, no patch: `localnodes_platform` adds a submit handler to that first-password form (only on one's own account, only with `pass-reset-token`), added in the form's `#after_build` so it runs after `social_user`'s. If the member has a pending invitation, they land on their invites list (`/user/‹uid›/group-invites`), where they choose Accept or Decline.

Not the accept link itself: `/social-group-invite/‹id›/accept` joins the group at once on a GET, so a member who signed up some other way would be joined without choosing. Not ginvite's `autoaccept_invitees` either: it also joins existing users on any sign-in.

Checked live in DDEV: sign in from a one-time link, set a password, land on "1 invite", no membership created. Without an invitation the old behaviour stays.

The "Drush Site-Install" subject is DDEV-only: `docker/entrypoint.sh` installs with `--site-name="${DRUPAL_SITE_NAME:-LocalNodes}"`.
