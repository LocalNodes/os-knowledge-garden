# Shown demo sites: how a visitor gets past the public pages (launch grade)

The founder could not get into `lanternrow.localnodes.xyz`. Piece 1 of the demo-alive work makes the signed-out pages show public records (groups, four public events, guide pages), but going further means a member account.

Today the only way in is the site operator running `drush user:login` on the server and handing over the one-time link. No lane or orchestrator runs that on a hosted site, and one-time links are never printed in our files.

Before launch, decide and build one of:
- a "Look around as a member" button on demo sites only (`DEMO_PACK` set), which signs the visitor into a read-only demo member and is refused on any site without a demo pack; or
- a sign-up that lands new accounts in the demo's public groups.

Check with it: signed-out page caching. The public pages are served from the page cache to visitors; whichever way in is chosen must vary or bypass that cache, so a signed-in page is never served to a visitor or the reverse. Add a functional test that signs in through the new way and back out and checks both pages.
