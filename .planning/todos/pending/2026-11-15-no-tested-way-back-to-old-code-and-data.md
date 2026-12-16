# No tested way back to old code plus old data

**Gate:** launch gate. The first real site must not take an update until a way back has been drilled.

**Filed:** 2026-11-15, from the UPDATES part 2 Compose check; ruled by the orchestrator (ORCH ANSWER 01:37, item 3).

**What we know:**
- Setting `IMAGE_TAG` back restores code only. On the disposable Compose site, updated across several releases and then returned to the earlier tag, the database kept its new update levels and the earlier image refused to start ("Drupal did not bootstrap", "database is not empty"), because `ai_search` had moved. `docker compose up -d` still reported success.
- `scripts/backup/restore-site.sh` works through the site's running container: it reads site identity with `drush` there and closes the site with `localnodes-pause` from the image. The 11-08 image does not have `localnodes-pause`.
- `restore-site.sh` runs `updatedb` after loading, so a pre-update copy restored under the newer image comes back with the newer updates applied again. That is "new code, old data", not a way back.
- `drush localnodes:export` copies carry a `RESTORE.md` that starts a new site at the copy's image tag. Not drilled.
- `docs/hosting/UPDATES.md` section 5 now says plainly that going back needs the pre-update copy and that an image tag alone is not a way back.

**Fix:** the rollback drill in the part 4 plan (`.planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/22.2-CONFIG-UPDATES-PLAN.md`): on a throwaway Compose site, take the pre-update copy, update, then return to the old image with the old data by each supported path; record the order that works and put it on the page. Decide whether `restore-site.sh` needs a "no updatedb" mode for this case, and whether it can work without a running container of the target image.

**Not ours:** the backup host, rolling real sites, promises about update speed.
