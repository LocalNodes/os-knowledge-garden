# `localnodes-pause clear` refuses a pause it does not own

**Gate:** launch (before sign-ups open to the public). Not a pilot blocker.

## The problem

`localnodes-pause clear` (`docker/localnodes-pause`) calls `BackupPause::clear()`, which deletes the pause file whatever it holds: its reason, its token and whether a process still owns it go unchecked. Three operations set the pause:
- a backup (`localnodes:backup`, reason `backup`, with an end time);
- a member export (`ExportManager` through `BackupCapture`, reason `export`, with an end time);
- a restore (`localnodes-pause create-restore`, reason `restore`, no end time).

An operator who runs `status` (or `docker compose top`) and then `clear` acts on a snapshot. A backup can end and a restore start in between, and the clear then opens a site whose database or files are being replaced. The same goes for an export's pause, whose process does not show `localnodes:backup`.

The outside read of the updates page found this (`/home/dev/orch/co-codex.md`, 1 HIGH). The page no longer tells operators to run `clear`: it says to let a backup pause run out and to leave any other reason to the operation that set it. `scripts/backup/restore-site.sh` still prints its own `--clear-pause` (which runs `localnodes-pause clear`) as the recovery step after a failed restore, where the restore's own pause is the one meant.

## To close

Make `clear` refuse unless the caller proves it is the owner, or the pause is plainly stale:
- `clear --reason=<r>` removes the pause only if its reason is `r`, checked and removed under the pause lock (`BackupPause::PAUSE_LOCK`), so nothing can change in between;
- it refuses while `backup.lock` is held (a backup or restore is running), the way `create-restore` already does;
- it refuses a `restore` pause unless `--reason=restore` is given, and keeps `release TOKEN` as the normal way to lift one;
- tests for each refusal, and for a race where a restore takes the pause between the check and the remove.

Then have `restore-site.sh --clear-pause` use the new form, and `docs/hosting/UPDATES.md` if it should mention `clear` again.

Source: brand lane, UPDATES COPY ORDER read, 2026-11-15.
