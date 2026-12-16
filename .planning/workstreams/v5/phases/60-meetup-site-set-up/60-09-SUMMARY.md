---
phase: 60-meetup-site-set-up
plan: 09
subsystem: infra
tags: [provisioning, github-actions, practice-funds, review-gate, codex]

requires:
  - phase: 60-meetup-site-set-up
    provides: "plan 08's gate passed on 0946b651d with no open HIGH"
provides:
  - "the provisioning workflow's web3 input is auto, off or practice (default auto), resolved once in Validate inputs by run kind and read by Configure environment variables as steps.validate.outputs.web3"
  - "a manual demo run that leaves web3 out or sends auto gets practice funds; a sign-up run that leaves it out or sends auto gets off; off and practice are used as given"
  - "the gate: tests green and Codex twice with no HIGH on ref e6cffba3f; the Gemini prompt owed"
affects: [ship, CLAUDE.md funds line, demo pack README]

plan_head_before: 03b06e7f29880fbba3dbd22043fd71e20074b1b9
plan_head_after: e6cffba3f83cd487f91a4c39ac27a9803ad1ad1c

actuals:
  tokens: 9000
  tasks: 2
  commits: 1

key-files:
  created:
    - .planning/todos/pending/2026-11-29-claude-md-still-says-the-provision-input-for-funds-is-off-by-default.md
  modified:
    - .github/workflows/provision-instance.yml
    - scripts/ops/tests/provision-workflow.test.sh

key-decisions:
  - "The raw input is read in one place only (Validate inputs); every later step reads steps.validate.outputs.web3"
  - "Gate passed on e6cffba3f with no fix round: both Codex passes ended no HIGH; the one LOW (stale CLAUDE.md line) is a todo, and CLAUDE.md is left for the laptop lead"

requirements-completed: []

duration: about 55 min
completed: 2026-11-29
status: complete
---

# Phase 60 Plan 09: Practice funds for new demo sites Summary

**The provisioning workflow's `web3` input is now `auto`, `off` or `practice` (default `auto`), resolved once in Validate inputs by run kind (manual demo run: practice, sign-up run: off) and read by every later step as `steps.validate.outputs.web3`; the gate passed on ref `e6cffba3f` (503 workflow checks green, both Codex passes no HIGH), with the Gemini read owed.**

## Gate result

**PASSED on `e6cffba3f83cd487f91a4c39ac27a9803ad1ad1c`.** Both Codex passes end `VERDICT: no HIGH`, the five workflow tests are green on that ref (clean tree, run again after the commit), no fix round was needed and nothing was reverted. HEAD after this summary is later by `.planning`-only commits; the code at HEAD is the code at the ref.

## Read note (Task 1, step 1)

Read before the change, in the checkout, by reading only (no run on the host).

- **What the key and token steps do today.** The Configure step is the only writer. On a manual practice run: the Create step made the app (step output `app_uuid`, from HTTP 201 and one id), the step waits for the host to list the six key and password names, runs `check_secret` for the four database and admin names and, with practice, for `SPONSOR_RELAYER_PRIVATE_KEY` and `SPONSOR_RELAYER_TOKEN` (before the first write, and again after the first duplicate cleanup for the creating run), then writes the admin password, database passwords and salt, and `turn_on_practice_funds` writes `WEB3_ENABLED=true`, the Sepolia chain id and RPC, `WAAP_ENVIRONMENT=production`, the key, the token and `FEE_WALLET_SCALE=1`, and `verify_practice_funds` reads them back. On a sign-up run: the same creating-run rules for the four generic secrets; funds off writes `WEB3_ENABLED=false` and `FEE_WALLET_SCALE=0` only and verifies both; a retry that reuses its app keeps every held secret and refuses an off retry of an app that holds true, a key, a token or a scale other than empty or 0. A manual run never reuses an app (REUSE is set only for attempt 2 with a provision id).
- **Steps that read `WEB3_INPUT`.** Two: Validate inputs (the allowed-value check) and Configure environment variables (the REUSE held-funds check, the two `check_secret` blocks for the key and token, the write branch, and the read-back branch). Nothing else, and no step `if:` names the input.
- **What the sign-up app's dispatcher sends for web3.** Nothing. Read in `../localnodes-onboarding/server/utils/github.ts`, `dispatchWorkflow`, at commit `74b90bd97a257a51528a037d255ea082f4080624` (branch `main`, clean checkout); a search of its `server`, `app`, `shared`, `tests` and `scripts` found no web3 input anywhere in the dispatch code. The inputs block, quoted:

  ```
  const inputs: Record<string, string> = {
    subdomain: params.subdomain,
    provision_id: params.provisionId,
    attempt: String(params.attempt),
    demo_module: 'none',
    gemini_key_tier: 'paid',
    callback_url: 'https://localnodes.xyz'
  }
  if (config.provisionImageTag) inputs.image_tag = config.provisionImageTag
  ```

  So the plan's sign-up rule holds: a sign-up run arrives with web3 left out, GitHub fills in the default `auto`, and it resolves to off (as it did before with default `off`). The review brief for the gate states this as a fact; it is a read of the checkout above, not a run.

## What changed (commit `e6cffba3f`)

- `.github/workflows/provision-instance.yml` (23 insertions, 8 deletions): the `web3` input options are `auto`, `'off'`, `practice`, default `auto`, with a plain-words description; Validate inputs has `id: validate` and resolves the input (empty or `auto` becomes practice when `PROVISION_ID_INPUT` is empty and off when it is set; `off` and `practice` as given; anything else refused with `FAIL_REASON=invalid_request` and the line "Invalid web3. Use auto, off or practice."), writes `web3=<value>` to `$GITHUB_OUTPUT` and prints one line naming the value; Configure environment variables takes `WEB3_INPUT: ${{ steps.validate.outputs.web3 }}`.
- `scripts/ops/tests/provision-workflow.test.sh` (+58, -3 lines): the two env pins now say Validate takes `${{ inputs.web3 }}` and Configure takes the resolved value, no other step has `WEB3_INPUT`, the raw input appears once outside comments, `id: validate` exists, and the input is a choice of auto, off or practice with default auto; the Validate cases include `auto`; a new section runs Validate then Configure for eight cases (manual and sign-up, each with web3 left out, `auto`, `off`, `practice`) and checks the resolved value, the one output line, the plain line, that no host request was made, and then what the Configure step writes: the full practice names (key, token and `FEE_WALLET_SCALE=1` included) or `WEB3_ENABLED=false` and `FEE_WALLET_SCALE=0` only with no key or token request; eight refusal cases (`on`, `Auto`, `auto` plus a second line, an injected value, each for both run kinds) check the refusal before any request. 473 checks became 503.
- Not touched, checked: `funds-on.yml`, `CLAUDE.md`, the `localnodes_web3` module and `docker-compose.yaml` (`git diff --name-only 7ed4eafb3..HEAD` over those paths prints nothing), and no shared bash function (`check_secret`, `turn_on_practice_funds`, `verify_practice_funds` and the rest) or key, token or password rule.

## Tests (all on `e6cffba3f`, clean tree)

| Run | Result line |
|---|---|
| `bash scripts/ops/tests/provision-workflow.test.sh` | `passed: 503  failed: 0` |
| `bash scripts/ops/tests/funds-on-workflow.test.sh` (byte-copy check of the shared bash) | `# 127 passed, 0 failed` |
| `bash scripts/ops/tests/compose-env.test.sh` | `passed: 158  failed: 0` |
| `bash scripts/ops/tests/pick-secret-table.test.sh` | `passed: 1489  failed: 0` |
| `bash scripts/ops/tests/teardown-workflow.test.sh` | `# 132 passed, 0 failed` |

Before the change the same files gave 473, 127, 158, 1489 and 132. Acceptance greps: `steps.validate.outputs.web3` count 2 (a comment names it too; one env line), `^        id: validate$` count 1, `default: auto` count 1. The Task 2 verify line's three file tests and the provision test line hold.

**The new cases fire.** A copy of the workflow with the resolving test flipped (`-z` to `-n`, so demo runs get off and sign-up runs get practice) failed 9 checks: the 8 new cases that should fail (demo with the input left out and with `auto`, sign-up with the input left out and with `auto`, each in its Validate check and its Configure check) and one more, `site mail (system.site) reads MAIL_FROM`, which is not a case of mine: it finds `localnodes_platform.install` relative to the workflow file's own path (`dirname "$WF"/../../html/...`), so with the mutated copy in the scratchpad it could not find the file. An artefact of the copy, not of the change; it passes on the real file. Nothing committed from the mutation.

## Codex, twice, on `e6cffba3f`

Brief `.chief-reviews/60-u14-review-brief.md`: the ref, the diff of this plan's commit only (`git diff e6cffba3f^..e6cffba3f -- . ':!.planning'`), what the change does in plain words (including that the dispatcher sends no web3, which is the read above stated as fact), what to look at hardest (does a sign-up run get practice funds; does a run write, replace or delete a secret row it could not before; is the resolved value read by every funds step and the raw input nowhere else; does anything else depend on the old default), the "Keys and passwords" rule of CLAUDE.md quoted word for word, and the rating paragraph copied word for word from `review-note.md` (checked with `grep -F`: 1 match). None of my conclusions. Command as the lane rules give it: `CODEX_HOME=$HOME/.codex-laptop .../codex exec --sandbox read-only "<brief>" < /dev/null`. The second pass is a new `codex exec` call in a fresh session with the same brief, byte-identical to the first (checked with `cmp` against a copy taken before the first call, and again after each call); it ran under `timeout 570` and exited 0. Outputs `.chief-reviews/60-u14-codex-first-pass.md` and `.chief-reviews/60-u14-codex-second-pass.md` (git-ignored). Both passes are from reading, no run of provisioning; both ran file-free executions of the real Validate step (48 and 60 cases) and a byte comparison of all 12 shared functions against `funds-on.yml`.

| # | Pass | Rating (as given) | Finding | What was done |
|---|---|---|---|---|
| 1 | first | **LOW** | `CLAUDE.md:52` still says the funds input is "`off` by default, or `practice`"; a maintainer who follows it could start a manual demo run without the input, expect funds off, and get practice funds plus a new relayer key and token (test network only). Reviewer's fix: update the documentation to describe `auto` and require an explicit `off` for a funds-off demo. From reading, no run. | Todo `2026-11-29-claude-md-still-says-the-provision-input-for-funds-is-off-by-default.md`, `priority: P3 | cluster: docs`. CLAUDE.md is the laptop lead's line; proposal below. |
| 2 | second | none | No HIGH, MEDIUM or LOW code finding. It noted that `CLAUDE.md:52` still describes the previous choices and that this is outside the reviewed diff, and gave no rating to it. | Nothing to file beyond the todo above. |

Verdicts: first pass `VERDICT: no HIGH`; second pass `VERDICT: no HIGH`. No rating was changed. Both passes confirmed: sign-up runs with the input left out, empty or `auto` resolve to off including attempt 2; explicit `practice` on a sign-up run is as before; the raw input is read only by Validate; no new path to write, replace or delete a held secret; manual demos with the input left out intentionally get the key and token.

## Gemini

Prompt `.chief-reviews/60-u14-gemini-prompt.md`, same brief, review ref `e6cffba3f83cd487f91a4c39ac27a9803ad1ad1c`. **Owed, not run** (Gemini is not a gate for a test-network site; the read is owed before any real-money network).

## Word scan

Command: `git diff e6cffba3f^..e6cffba3f -- .github scripts | grep '^+'` (77 added lines, header lines left out), searched for names (Tom, Cox), ruling, register, phase, plan, decision, `60-PROBE`, "reading N", "research A9", "the plan", "the probe", fix letters, two-digit-dash-two-digit ids, `D|F|W|G|H|U|S|A` plus digits, lane and chief. Raw hits, all kept, none a label:

- 4 lines hit "decisions" in the phrase "Group funds and decisions": the input's description (added line 1), a comment (line 5), the one line the step prints (line 20) and a test pattern that checks that line (line 59). It is the input's existing product wording ("Group funds and decisions"), not a ruling label.
- 9 lines hit `W3`: the existing shell variable name for the web3 value in the tests (lines 24, 25, 56, 57, 58, 59, 70, 72, 73). A false positive of the letter-and-digit pattern.
- No person's name, ruling, register, phase, plan or decision id, fix letter or lane name in the added lines.

## Task Commits

1. **Task 1: resolve the web3 input once, by run kind, and pin it in the tests** - `e6cffba3f` (feat)
2. **Task 2: the gate** - no code commit: Codex twice, Gemini prompt written, tests re-run on the ref (the todo and this summary are in the docs commit).

## For the laptop lead: CLAUDE.md and other lines this makes stale (none edited)

**Exact current sentence** (`CLAUDE.md` line 52, its first sentence):

> **Sign-up sites with practice funds:** the provision workflow's `web3` input (`off` by default, or `practice`) sets `WEB3_ENABLED=true`, Ethereum Sepolia (`SIWE_CHAIN_ID=11155111`, a public keyless RPC) and `WAAP_ENVIRONMENT=production` for a practice pilot.

**Proposed replacement:**

> **Sites with practice funds:** the provision workflow's `web3` input (`auto` by default, or `off` or `practice`) is resolved once, in its first step: `auto` becomes `practice` for a manual demo run (no `provision_id`) and `off` for a sign-up run, so a sign-up site gets funds only when the input says `practice`, and a funds-off demo site needs `off` given explicitly. `practice` sets `WEB3_ENABLED=true`, Ethereum Sepolia (`SIWE_CHAIN_ID=11155111`, a public keyless RPC) and `WAAP_ENVIRONMENT=production` for a practice pilot or demo.

The rest of the line (what practice and off write, the retry refusals, test-network money only) stays true as written. Two more lines to look at, named only:

- `CLAUDE.md` line 57 ("Manual runs and demos are not checked" by the entrypoint's web3 check) is still true, but demos now get funds by default, so a demo site with funds on is still not checked after the install.
- `html/modules/custom/localnodes_demo_packs/README.md` line 43 says `WEB3_ENABLED` is `false` on the first four pack sites; a manual pack run that leaves the input out now gets practice funds, so those four need `off` given explicitly.

Other readers of the workflow checked (none stale): `README.md` line 9 (names the file and the keys rule only), the other `scripts/ops/tests/*.test.sh` that name the workflow (the five above, and `fund-relayer-workflow.test.sh`, which only names workflow files in general; the other ten test files carry no read of this workflow's input), `docker/entrypoint.sh`, `docker-compose.yaml`, `teardown-instance.yml` and `funds-on.yml` (comments name the file or its steps only; `funds-on.yml` line 5 says "web3 = practice", which still holds).

## Deviations from Plan

- **Comment in Configure environment variables.** One comment above the funds write branch said "off, or the input left out, writes false and FEE_WALLET_SCALE=0"; with the input resolved earlier that was no longer exact, so it now says "off writes false and FEE_WALLET_SCALE=0". It is outside the shared functions and no logic line changed; `funds-on-workflow.test.sh` is green on the ref. Reported because the plan said to change no line of the shared bash and to keep the diff to its text (this is a comment in the step's own body, not a shared function).
- **Required reading order.** I read the plan, the lane notes, the phase 60-08 summary, CONTEXT D-19 and the workflow before the change, and read the summary template and the execute-plan finishing steps after Task 1, before writing this file.
- **`requirements-completed` is empty.** The plan's requirement SETUP-04 is covered only in part by this plan (success criterion 3, middle clause); the lead decides whether to mark it, as for plan 08.
- Rule 4, 3 and others: none. No fix round, no revert.

## Known Stubs

None.

## Threat Flags

None new. The threat register's T-60-30 (sign-up run getting funds) is covered by the eight Validate-and-Configure cases and both Codex passes; T-60-31 (secret row rules) by the unchanged shared bash (byte-identity test green) and Codex twice; T-60-32 (a later step reading the raw input) by the static pins; T-60-33 (the sign-up app changing what it sends) by the read note above and the refusal of any value other than the three.

## Self-Check: PASSED

- `e6cffba3f` is on HEAD; both workflow files changed in it exist; the todo file exists under `.planning/todos/pending/`.
- `.chief-reviews/60-u14-review-brief.md`, `60-u14-codex-first-pass.md`, `60-u14-codex-second-pass.md` and `60-u14-gemini-prompt.md` exist (non-empty) and are git-ignored.
- Task 2's verify line holds: the three files are non-empty and `provision-workflow.test.sh` ends `passed: 503  failed: 0`.
- No push, no workflow dispatched, no call to Coolify or any outside host, no `.env` read, no key or token printed, no change in CLAUDE.md, `funds-on.yml` or a money module; `.planning/workstreams/v5/state.json` is untouched and unstaged.
