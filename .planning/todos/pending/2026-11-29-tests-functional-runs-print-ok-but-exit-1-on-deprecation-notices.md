priority: P3 | cluster: tests
created: 2026-11-29
title: Functional test runs print OK but exit 1 on deprecation notices, so a green run is read from the OK line
source: Phase 60 plans 04 and 05. Every Functional run (MeetupRecipeSiteTest, PressureOffTest, FundsOffSiteTest, the existing MessagesOffByDefaultTest) prints `OK (...)` and exits 1, because the deprecation bridge counts notices at `max[total]=0`: about 721 core self notices (ModuleHandler::getName(), getBaseThemes(), FileSystem::saveData(), ConfigFormBase, entity_target_id view updates), Group's 144 indirect ones, and one from Open Social: `explode(PHP_EOL, $disabled_greeting_keys)` with a NULL setting in `social_swiftmail/src/Service/SocialSwiftmailHelper.php` line 51, called from `social_swiftmail_install()` (`social_swiftmail.install` line 69). `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1` covers only the contrib list.

Until fixed, a gate reads a Functional run as green when its result line is `OK (...)` with no failures or errors, and names that in the review request.

To do: (1) a patch in `patches/` with its draft issue for the Open Social NULL explode (upstream-able: cast the setting to a string); (2) either an ignore file for the core self notices on Functional runs, or `max[self]` set for them in the runner, so a green run exits 0.
