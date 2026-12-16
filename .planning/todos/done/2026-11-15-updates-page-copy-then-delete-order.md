# Updates page: verify the copied backup before deleting its source

Launch todo, from the confirm read of the updates page fixes (`/home/dev/orch/up2-codex.md`, 0 HIGH).

- MEDIUM, `docs/hosting/UPDATES.md` backup step: the copy, delete and checksum commands run independently, so a failed copy (host disk full) is followed by deleting the complete archive in the container. Reusing `./localnodes-preupdate` on a later update nests the directory while the checksum glob looks at the old place. Patch: a fresh private host directory per run, stop on copy failure, compare the checksum of the exact copied archive, delete the container folder only after a match.
- LOW, same step: say what to do after an interrupted backup (check `localnodes-pause status`, the pause expires by itself after 90 minutes, clear partial output only once the backup has ended).
