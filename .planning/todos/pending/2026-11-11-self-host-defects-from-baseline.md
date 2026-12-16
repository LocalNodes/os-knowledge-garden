---
created: 2026-11-11
title: "Defects found by the first real run of the self-host guide (public image fb83ca1)"
area: self-host
grade: mixed (one fixed the same day; the rest LAUNCH unless marked)
source: ".planning/research/SELF-HOST-BASELINE-RUN-A-1111.md (orchestrator's reader, desktop, 2026-11-11)"
---

A reader followed `docs/SELF-HOST.md` steps 1 to 5 from a public clone with no AI key and no mail key. Every pasted command worked and the site answered in 4.7 minutes. What it found, in order of harm:

1. **FIXED 2026-11-11: no "add" page worked for a signed-in person.** `/group/add/flexible_group`, `/node/add` and the topic, event and page forms answered 500: `Call to undefined function transliterator_transliterate()`. The runtime image had no PHP `intl`. Fixed by public pull request 64 (image `8d7664b`; hub `ee1cee25`): the image installs `intl`, and the build now fails when an extension the site calls is missing. Proof on a trial site: all six add pages 500 before, 200 after, with the site's data kept. Staging, boulder and cascadia were redeployed onto `8d7664b` the same hour; the post-deploy check prints "intl transliterator: yes" on each. Still owed (LAUNCH): the lanes' test sites have 28 PHP extensions the image lacks, so a suite cannot see this class of fault; one browser check must run against the built image.
2. **A skipped salt locks the owner out.** (Guide half done 2026-11-11: the public guide's settings block now fills the salt and a check names it if blank, hub `dc30e052`. The entrypoint half below is still open.) With `DRUPAL_HASH_SALT` left at its default, the entrypoint makes a new salt for the web process on every start, and a `docker compose exec … drush user:login` link is made with a different one. The link is refused ("has either been used or is no longer valid") and sign-in sessions end at every restart. Reproduced. Fix at the source: the entrypoint must not make a per-start salt; refuse to start without a saved one, or save one once to private storage and read it everywhere.
3. **The in-site guide assumes a hosted sign-up.** On a manual install `/guide` says "sign-in link in your welcome email" and "Your community already has one group"; there is no group and no Import link. The page needs a branch for a site with no group: a "Create your first group" step.
4. **No ARM image.** (Guide half done 2026-11-11: the requirements now say x86-64 only.) The public image is `linux/amd64` only; a cheap ARM server fails at the pull. Either build `linux/arm64` too or say "x86-64 only" in the guide's requirements (the guide edit is cheap and comes first).
5. **A clean install shows two errors on its status report.** "Gemini data tier: No paid key declared" when no key is set at all (it should read as "assistant not set up", not as an error), and "Module and theme update status: Not secure!" (see the Smart Trim advisory, 22.2 lane).
6. **Known default database passwords when the settings step is skipped.** Already in `2026-11-11-pr63-codex-hardening-notes.md`.
7. Small: `=== FRESH INSTALL ===` is printed on the end of a Qdrant JSON line, so a volunteer watching for it can miss it. `drush cron:unlock --all` in the worker exits 1 at every start (`Not enough arguments (missing: "name")`); with the 22.2 lane.

Also learned: the post-deploy check (`.planning/research/ops/verify-instance.sh`) only fetched the front and sign-in pages, so it passed three sites whose add pages were all broken. It now needs a check that a signed-in add page renders.
8. **A site made by hand or by the setup script stays down after a server restart.** Seen for real 2026-11-11 by restarting a nested Docker under a running site: the web proxy came back by itself; the database, search, vector store and the site stayed exited (restart policy "no" on all four). `docker compose up -d mariadb solr qdrant opensocial` brought it back healthy in about 30 seconds on the existing-install path. With the setup-script lane as part of its fix round: the policy goes in the script's own override file (the hosted sites deploy from the base file and must not change), and the manual guide gets a one-line "after a server restart" row.

## Setup script: what a real run showed (2026-11-11)

`scripts/self-host/setup.sh` at `aaf5897c` (branch `feat/self-host-setup` in the lane's clone; not on the hub or public yet), run in a throwaway nested Docker on the desktop over a fresh public clone, with a made-up name that cannot get a certificate. Deleted afterwards.

- Seen: preflight; four answers saved with private file modes; download 161 s, start 18 s, install 202 s; the site answers with `https://` links when the proxy forwards the HTTPS header, with no extra setting; three refused certificate requests; a clean "secure address is not working yet" exit at the bound with the containers left up; a retry that asks nothing and changes no file or container; `--check` refusing a set-up folder; no generated secret or sign-in link in the log. The lane's 67 stubbed tests pass on the desktop.
- Not seen: a real certificate, then the 200 and the sign-in link hand-over; redaction of a typed key; a retry from stopped containers. The first needs a rented server and a domain (asked of Tom). The public guide keeps saying the automatic command is not available until that run has passed once.
- Fix round with the lane (its Job 16): restart policy (item 8), a plain hint after two minutes of waiting on the certificate, download-progress lines kept out of the log (1,552 of 2,408 lines), and the tests' hard-coded `/usr/bin/ln` (34 of 67 failed on Alpine).

## 2026-11-11, about 14:55 MST: what hub main `50c4b2de` and `005dfa1a` close

- **2 (salt): fixed in the code.** A site saves one salt in its private files folder on first start and reuses it; a skipped setting no longer locks the owner out. Proven on a real site (sign-in link accepted three times, the session survives a restart and a replaced container; the file is refused on every web path). The salt file is left out of site exports.
- **5 (status report): the no-key half is fixed.** With no key the row reads "The assistant is not set up" as information. The other half of 5, if any remains, is listed in `2026-11-11-status-row-key-from-keys-screen.md`.
- **7: both fixed.** The fresh-install marker prints on its own line; the worker's `cron:unlock` call now exits 0.
- **8 (stays down after a restart): fixed in the setup script** (restart policy in its override), proven by a simulated reboot. A site started by hand from the guide still depends on the guide's own compose line.
- Still open: 3 (in-site guide for a site with no group), 4 (ARM image), 6 (default database passwords). None of this is public until the next code-only pull request.

