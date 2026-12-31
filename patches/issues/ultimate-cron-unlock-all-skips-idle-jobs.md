Status: draft, not posted. Nothing is posted upstream without approval; this one is posted after review.

Before posting, search the Ultimate Cron issue queue ("unlock --all", "is not running", "cron-unlock all") and add to an existing issue if there is one. None was open on 2026-12-15.

# drupal.org Issue: drush cron:unlock --all stops at the first job that is not running

## Issue Metadata

- **Title:** `drush cron:unlock --all` stops at the first job that is not running
- **Project:** Ultimate Cron (drupal/ultimate_cron)
- **Component:** Drush integration
- **Category:** Bug report
- **Priority:** Normal
- **Status:** Active
- **Version:** 8.x-2.0-beta2

## Problem/Motivation

In 8.x-2.0-alpha8, `drush cron:unlock --all` went through every job and unlocked the ones that were locked. Jobs that weren't running were skipped.

In 8.x-2.0-beta2, `unlock()` collects the jobs through `getJobs()` and then, for each one, throws "@name is not running" when the job holds no lock. With `--all` the first idle job ends the command. Every locked job after it in the list stays locked, and the command exits 1.

`--all` is mostly run after a crash, to clear the locks a killed process left behind. On a normal site most jobs are idle, so with beta2 the command almost never reaches the stale lock. The lock then holds until `lock_timeout` runs out (an hour by default).

## Steps to reproduce

1. Have two or more cron jobs, the first of them (in load order) not running.
2. Lock a later one, for example by killing `drush cron:run <job>` mid-run.
3. Run `drush cron:unlock --all`.
4. It reports "<first job> is not running" and exits 1. The later job is still locked.

## Proposed resolution

With `--all`, skip a job that isn't locked and go on to the next. Unlocking one named job that isn't running still throws, as before.

## Patch

`patches/ultimate-cron-unlock-all-skips-idle-jobs.patch` (against 8.x-2.0-beta2).

## Where we use it

Our worker loop clears stale locks once at start-up with `drush cron:unlock '' --all`, before it runs `search_api_cron`. Open Social 16 moves Ultimate Cron from alpha8 to beta2.
