priority: P2 | cluster: privacy
created: 2026-11-28
title: Stock shows each member's email on their profile; our install turns that off, and the recipes must keep it off
source: the stock check, row 18. Seen on a running stock site, Open Social 13.1.0.

`social_profile.settings` has `social_profile_show_email: true` after a stock install. Member bob opened alice's profile and read her email address; on his own settings page the choice is greyed with "This setting is currently being controlled by a platform wide setting and cannot be changed."

Our `localnodes_platform` install already sets it to false (`localnodes_platform.install`, with `ProfileEmailPrivacyTest`). When the install defaults move into recipes beside the profile, this one has to move with them, with its test; a site built from stock plus a recipe that forgets it shows emails between ordinary members.
