# Export switch: small gaps found in its final review

From the threat inventory and review of the export off switch (quick task `261124-6st`, files in `.planning/workstreams/v4/quick/261124-6st-export-off-switch-final-review-threat-ch/`). None is an access path. All are below HIGH, so they are todos (register H3).

- **Old archives stay on disk after a flip to off.** `ExportManager::work()` returns before `cleanup()`, so an archive made while the switch was on stays in `private://site-exports` until the switch is on again. It has no route, and `localnodes_platform_file_download()` denies every `site-exports` and `.localnodes` path. A fresh install has none. Decide whether turning the switch off should delete them (needs its own test).
- **Host commands are not gated.** `drush localnodes:export` (known, per the card) and `drush localnodes:backup` both need a shell on the server, which already has the database.
- **No environment variable.** The card says "config or an environment setting". There is none. The switch is turned on with `drush cset localnodes_platform.settings export_enabled 1` or a `settings.php` override with boolean `TRUE` (`1` stays off, because the check is `=== TRUE`), then a cache rebuild. Left out on purpose, because a one-word env flag makes re-enabling the unscoped export easy to do by mistake.
- **PackWalkTest (L-01):** the pack walk never turns the switch on, so its on-branch is not run, and its off-branch uses literal paths. `ExportOffByDefaultTest` checks the path itself.
- **ExportOffByDefaultTest (L-02):** it catches any `RuntimeException` without checking the message. The `PAGES` method column is unused, and there is no POST case.
- **ExportRouteSubscriber (L-04):** the path-prefix sweep is case-sensitive (the three routes are removed by name regardless). `onConfigSave()` handles a save but not a delete of the settings object.
- **ExportManager:** `delete()` and `cleanup()` have no switch check of their own. Their only callers are gone (the form's route) or already checked (`work()`).

## Added 07:10: a download already being sent is not cut off

From the confirming read of `c54bbce4` (`lead-handoff/chief/export-off-c54bbce4-CONFIRM-READ.md`): `ExportStream.php:13-21` opens the archive once the fresh switch check has passed and copies it out without checking again, so a switch-off after that moment does not stop the bytes. Not the reported path and not a HIGH; the laptop lead agreed it is a todo (11-24). Either check the switch between chunks, or say in the host's help text that turning exports off does not stop a download already under way.
