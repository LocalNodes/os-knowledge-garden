---
title: A null setting value is refused, unverified against a real host (first practice provisioning of the staging site is the check)
created: 2026-11-25
updated: 2026-11-25 (keys written only at first provisioning)
area: ci
gate: none (not a blocker; the laptop lead, 2026-11-25)
---

# A null setting value is refused; nobody has seen what the real host sends

The rule (laptop lead, 2026-11-25): A secret name is written only by the run that creates its row; an existing row is never replaced or deleted by a workflow, whatever it reads as. The rows of a new site are created with the site, so this means the run that creates the site.

`check_secret` in `.github/workflows/provision-instance.yml` and `funds-on.yml` (one copy, byte-identical) passes on the run that created the app only when every row of a secret name holds `""` or the compose default, and on a later run only when every row holds one same non-empty, non-default string. A row whose value is `null` is refused on every run, and so is a duplicate group holding a `null` row in the shared cleanup (`dedup_envs`). The laptop lead ruled on 2026-11-25 that null stays a refusal.

**Unverified:** nothing in this repository or on the desktop shows from Coolify's own behaviour whether an empty compose setting (`${VAR:-}`) comes back as `""` or as `null`, or whether a value the token cannot read is ever sent as `null` rather than left out. The project's research marks hidden values as ASSUMED (`23-RESEARCH.md`, Pitfall 13). The stand-in API (`scripts/ops/tests/fake-curl.py`) sends `""` for empty rows and leaves `value` out for hidden ones.

**Every provisioning, not only retries:** a new app lists the six names before the first write (the database passwords at their compose defaults, the admin password, key and token empty, the token twice). If the host sends `null` for an empty one, the first provisioning stops at its key check ("did not clearly show <name>. Nothing was stored or sent.") or in the cleanup ("has duplicate rows whose values cannot be read"), before any key or password is written. Visible at once, and nothing held is lost.

**The check:** the first practice provisioning of the staging site.

**If it refuses on null:** a known-shape change with its own test. On the run that created the app only, read a `null` row as empty in `check_secret` and `dedup_envs` (both copies), add the `null` rows to `scripts/ops/tests/pick-secret-table.test.sh` as new for that run, and keep the guard that at least one production row holds a non-empty value. A later run keeps refusing `null`.
