---
created: 2026-11-25
title: The web3 check does not run when an activated or manual web3 site is redeployed
area: docker/entrypoint.sh (the redeploy path); localnodes_web3 Web3ReadinessCheck
severity: MEDIUM (chief's rating; from reading, not run)
---

`drush localnodes-web3:check` runs on a sign-up site's fresh or resumed install and on a redeploy before the organizer is activated. An activated site and a manually run site never run it on redeploy, so a web3 module that is off there is not caught by the check.

Seen while phase 44's plan 44-04 added a module the web3 module depends on; that case is closed by the redeploy line turning both modules on. This todo is the general gap.

To decide (the laptop lead's, since it changes what a redeploy can refuse): run the check on every redeploy of a web3 site, and what a failure does to a site that is already serving.
