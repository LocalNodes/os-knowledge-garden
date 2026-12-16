# Shown demo sites: event dates go stale after about a month (launch grade)

A pack's dates are counted from the day it loads. Lantern Row's events (the four public ones included) sit a few days to about six weeks ahead, so after a month the public event list on a shown demo starts to empty and the site looks abandoned again.

Accepted for pilots (orchestrator, 11-16): reinstall a shown demo about once a month. The README says so.

Before launch, pick one:
- a scheduled fresh install of each shown demo (Coolify scheduled task or the provision workflow on a timer), or
- a small cron job in the pack module that moves the pack's own events forward by whole weeks when the next one is less than two weeks away (pack events only, found by their uuids; never touches a member's own content).

Either way, a test that loads the pack with the clock set 45 days ahead and finds at least two public upcoming events.
