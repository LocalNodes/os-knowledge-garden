---
title: Key rule (p42), Codex's two MEDIUM and two LOW from the confirm of 95ede2a7
created: 2026-11-25
area: ci
gate: M2 before the first real provision with funds (M1 done 2026-11-25); L1 and L2 none
---

# Key rule: Codex's confirm findings at 95ede2a7

The rule (laptop lead, 2026-11-25): a secret name is written only by the run that creates its row; an existing row is never replaced or deleted by a workflow, whatever it reads as. The rows of a new site are created with the site, so this means the run that creates the site.

Source: Codex, fresh session, brief `.chief-reviews/p42-key-picking-gemini-prompt.md`, ref `95ede2a7`, `VERDICT: 0 HIGH, 2 MEDIUM, 2 LOW`, all from runs against an in-memory stand-in (no real host). Merged to hub main on Codex alone; a Gemini read is owed at `95ede2a7` (GEMINI-OWED row 1). Below HIGH, so no fix round (the chief, 2026-11-25).

## M1 (MEDIUM): the Create step publishes `app_uuid` without checking the status

**Done 2026-11-25 on branch `provision-keys-check-real-shape`:** the Create step now counts the run as the creating one only on curl exit 0, HTTP 201 and one JSON object with one id; a 409 or 200 with an id, two objects and a list of two each stop the step with no output (tests `flag (create_409_id|create_200_id|create_two|create_list)` in `provision-workflow.test.sh`). Taken into that cut because the creating run's key check now reads a row with no saved value as "not held", which makes this flag the only guard. M2, L1 and L2 below are unchanged.

**Gate:** before the first real provision with funds.

`.github/workflows/provision-instance.yml`, "Create Coolify application" (about line 458). The step writes `app_uuid=$APP_UUID` to `GITHUB_OUTPUT` whenever the reply holds a uuid of the right shape, whatever the HTTP status. The Configure step reads that output as `CREATED_APP_UUID`, and `created_here` counts the run as the one that created the app.

**The run that showed it:** with an in-memory stand-in, an HTTP 409 reply with the body `{"message":"Application already exists","uuid":"existing123"}` made the step exit successfully and publish `app_uuid=existing123`, although no app was created. Configure then treated the run as the creating one; with the secret names read as blank, it sent writes for all six names. The 409 reply is synthetic; real Coolify behaviour is unverified.

**Codex's fix:** publish the output only after a curl exit of 0 and an accepted creation status (201), and require exactly one response object.

## M2 (MEDIUM): the creating run's check holds only at its pre-write read

**Gate:** before the first real provision with funds.

`.github/workflows/provision-instance.yml`, the creating run's checks and the first cleanup (about line 857). `check_secret` decides from its own read before the first write. A later read in the same step that shows real-looking values does not undo that decision.

**The run that showed it:** with stand-in replies that change between reads, all six checks saw blank values. The first cleanup read then showed six single rows holding unexpected values that were not the compose defaults. The cleanup accepted them (no duplicates), and Configure sent new values for all six names. A later read-back refusal came too late.

**Codex's fix:** on a creating run, the cleanup before the first write refuses unexpected secret values, single rows included. Writes that only apply if the row is unchanged would also be needed to guard against changes after that read.

## L1 (LOW): funds-on, an unreadable key row on a funds-off site gives the wrong refusal line

`.github/workflows/funds-on.yml`, the pre-write check (about line 478). The check for row completeness runs before the "created without funds" test.

**The run that showed it:** a readable list holding `WEB3_ENABLED=false` and a key row without `value` gave the generic read:sensitive line ("Could not read this app's settings; the API token needs read:sensitive. Nothing was changed.") instead of "Funds cannot be turned on for a site that was created without them. Create the site again with funds on." Nothing was written.

**Codex's fix:** after the list is shown to be readable, judge the absence of a production `WEB3_ENABLED=true` before the completeness of the secret rows.

## L2 (LOW): the key table does not enforce one read and no write

`scripts/ops/tests/pick-secret-table.test.sh` (about line 106). The stand-in curl prints the row's body for any request and does not count requests.

**The run that showed it:** a mutation run inserting `curl -X DELETE "$ENVS_URL/fixture-row" >/dev/null 2>&1 || :` into both copies of `check_secret` still passed all 1,354 checks.

**Codex's fix:** the stand-in rejects every request that is not a GET, and the table asserts exactly one GET per call.
