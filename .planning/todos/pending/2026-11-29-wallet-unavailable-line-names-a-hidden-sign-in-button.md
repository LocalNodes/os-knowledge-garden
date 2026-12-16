priority: P3 | cluster: signin
created: 2026-11-29
title: When the wallet script cannot load, the sign-in card says "Use Sign in instead." while no Sign in control is shown
source: phase 61 plan 61-09, funds-on walk site from cut 48c810014 (screenshots phase-61-signin-on-1280.png and -390.png in lead-handoff/questions/; built note line 50).

On a funds-on site whose browser cannot fetch the wallet script (the local walk site has no outside network), the "Sign in" and wallet buttons stay hidden and the card reads "Signing in with a browser wallet is not available right now. Use Sign in instead." There is no "Sign in" control on the page then; only "Email me a sign-in link" and "Manager sign-in" show. A visitor is pointed at a button that is not there.

Seen only on a site without outside network; a real site may load the script and show the buttons. Not checked on a deployed site. The card lives in `localnodes_web3` (a money module the journey lane does not change), so this is for the money lead.

Fix idea: when the script is missing, point at the control that is shown ("Use Email me a sign-in link instead."), or show the Sign in button without the wallet step; prove it with the wallet script blocked.

Added 2026-11-30 (journey lead, from phase 61's verification): the funds-on sign-in card has never been seen with its wallet script loaded. Phase 61 proved the order in the markup (a Kernel test) and in the walk site's page, but that site had no outside network, so only "Email me a sign-in link" and "Manager sign-in" showed. Owed: read /user/login on a funds-on site with outside network at 1280 and 390, or run tests/a11y/sign-in-entry.spec.ts on a funds-on site, and confirm Sign in, Use a browser wallet, Email me a sign-in link, then Manager sign-in.
