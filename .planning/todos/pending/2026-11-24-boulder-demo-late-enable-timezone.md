# Boulder demo: a site that sets DEMO_MODULE=boulder_demo later could lose its chosen timezone

**Source:** boulder-content lane report, 2026-11-24 (merge `ccde4991`); laptop lead: a todo, not a round.

`boulder_demo_install()` applies the Denver timezone and the site name only when `DEMO_MODULE=boulder_demo`. Unverified, narrow: an existing site that later sets that variable and runs the entrypoint would enable the module outside the fresh-install branch and could have a chosen timezone (for example UTC) replaced. Check it; if true, apply the defaults only during a fresh install.
