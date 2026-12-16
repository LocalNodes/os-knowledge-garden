---
phase: 20-production-baseline
verified: 2026-11-06T08:36:00Z
status: passed
score: 7/7 must-haves verified
covered_files:
  - .planning/workstreams/v4/phases/20-production-baseline/20-01-PLAN.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-01-SUMMARY.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-02-PLAN.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-02-SUMMARY.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-03-PLAN.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-03-SUMMARY.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-04-PLAN.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-04-SUMMARY.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-05-PLAN.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-05-SUMMARY.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-06-PLAN.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-06-SUMMARY.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-07-PLAN.md
  - .planning/workstreams/v4/phases/20-production-baseline/20-07-SUMMARY.md
  - scripts/ops/image-identity.sh
  - scripts/ops/smoke-instance.sh
covered_digest: "v4:sha256:af83db92c94dd931ba5c45591de3a574b4f28b1571115fa1b6f28f6e65d31cbd"
behavior_unverified: 0
overrides_applied: 1
overrides:
  - must_have: "A staging instance proves the current code works before Cascadia changes"
    reason: >
      Demo-only instances are treated as ephemeral (Tom, 2026-11-04, section 7 row 19:50:45Z). The Cascadia
      moves to c777546 and 0282227 went ahead without a prior staging pass, on the orchestrator's ruling
      (section 7 rows 2026-11-05T12:10Z and 12:28Z); the 0282227 redeploy at 2026-11-05T11:52Z had no Tom
      touch. Tom ratified that image-path call by saying all was good (section 7 row 2026-11-06T04:35Z, which
      corrects the PENDING row of 2026-11-05T12:28Z). The gate has been honored since: fb0b4e2 passed 4/4 on
      staging (13:15:45Z) before Boulder (13:19Z) and Cascadia (13:22Z) moved, with Tom's go-ahead.
      Scope: Tom said the earlier c777546 move needed no separate sign-off and falls under the same
      ratification (Tom, 2026-11-06, relayed by the orchestrator; section 7 row 2026-11-06T08:50Z).
    accepted_by: "Tom (relayed by orchestrator)"
    accepted_at: "2026-11-06"
re_verification:
  previous_status: gaps_found
  previous_score: 5/7
  gaps_closed:
    - "Demo and staging instances send from demo.localnodes.xyz, verified in Resend with its own SPF and DKIM (ROADMAP SC6)"
    - "A staging instance proves the current code works before Cascadia changes (closed by override: Tom's ratification, relayed by the orchestrator)"
  gaps_remaining: []
  regressions: []
---

# Phase 20: Production Baseline Verification Report

**Phase Goal:** Tom knows exactly what's running and what the VPS can hold, the instances the milestone needs are booted, and a staging instance proves the current code works before Cascadia changes.
**Verified:** 2026-11-06T08:36:00Z
**Status:** passed
**Re-verification:** Yes, after gap closure. Previous: gaps_found, 5/7 (2026-11-05). The initial report is kept below under "History".

## Re-verification (2026-11-06)

### Result

All seven truths hold. Gap 1 (SC6, demo sender) is closed on evidence. Gap 2 (staging gate order) is closed by an override: Tom's ratification, relayed by the orchestrator. The three human items from the first report are answered. Status is `passed` with one override applied.

**On the relayed ratification.** Tom did not type his approval into this verification; the orchestrator relayed it, and section 7 row 2026-11-06T04:35Z records it. I treat it as the override the first report asked for, for three reasons. The caller authorized that form. Every Tom approval in this phase's record reaches it the same way, including the option B choice and the go-ahead that moved Cascadia off the March build. And the row explicitly corrects the PENDING ratification row of 2026-11-05T12:28Z, which named both the c777546 and the 0282227 moves. So I added it as a formal `overrides:` entry with `accepted_by: "Tom (relayed by orchestrator)"` and `accepted_at: 2026-11-06`. One caveat on scope: the relayed question names only the 0282227 redeploy at 11:52Z, and his reply was short. If Tom meant only that one redeploy, the c777546 move still rests on his acceptance of the Cascadia delete prompt, as the first report noted. **Update 2026-11-06T08:50Z (Phase 20 session):** this caveat is closed. Tom said the c777546 move needed no separate sign-off and is covered by the same ratification (Tom, 2026-11-06, relayed by the orchestrator; OPS-DIAGNOSIS section 7 row 2026-11-06T08:50Z).

### What I checked and how (2026-11-06, 08:27Z to 08:35Z)

| Check | Command or source | Result |
|---|---|---|
| GET smoke, all three running hosts | `bash scripts/ops/smoke-instance.sh <host> --no-chat` for boulder, cascadia, staging (08:27:31Z) | home, search hit 'solstice', search miss: PASS on all three |
| Chat smoke, staging only (the one chat call allowed) | `bash scripts/ops/smoke-instance.sh staging.localnodes.xyz` (08:29:02Z to 08:29:09Z) | PASS home, PASS search hit, PASS search miss, PASS chatbot answer with sources. Not retried |
| PHP and stopped hosts | `curl -D -` on each host | boulder, cascadia, staging: HTTP 200, `x-powered-by: PHP/8.3.36`. portland, dev, app: HTTP 503 (still stopped, still the proxy fallback) |
| origin/main | `git fetch`, `git log fb0b4e2..origin/main` in os-knowledge-garden-configsync | origin/main = c76934f. Five commits ahead of fb0b4e2: #48 (siwe_login 1.0.0-beta8), #49 and #50 (security docs), #51 (install resume), #52 (empty-DB guard, Resend 409s, welcome retry) |
| Image identity | `bash scripts/ops/image-identity.sh c76934f` and `fb0b4e2` | c76934f: config sha256:bad2bcbe…, revision c76934f072024b2a7f93ad6d46aaeae8f0a8df17. fb0b4e2: config sha256:dac149cd…, revision fb0b4e2543e42c70dad86ebc215e57c53d8b7c60. Both config digests equal the container `.Image` values recorded in section 8 for staging (08:14:47Z row) and for Boulder and Cascadia (13:19Z and 13:22Z rows) |
| PRs and CI | `gh pr view 47/51/52`, `gh run list` | #47 merged as fb0b4e2, #51 as 7c7d502, #52 as c76934f. Build runs for fb0b4e2, 7c7d502 and c76934f succeeded. Provision run 42163473399 succeeded at 04:36:06Z (the staging fresh install) |
| Demo sender DNS | `dig` | `resend._domainkey.demo.localnodes.xyz` TXT (DKIM key) present; `send.demo.localnodes.xyz` has the SPF TXT and the MX to Resend (`feedback.forge.rmta.net`). No `_dmarc.demo` record; the parent `_dmarc.localnodes.xyz` is `p=none`, which covers it |
| Sender code at c76934f | `git archive c76934f` into the scratchpad; grep | `localnodes_platform_install()` sets `system.site:mail` from `getenv('MAIL_FROM')`; `provision-instance.yml` sets `MAIL_FROM=noreply@demo.localnodes.xyz` for demo modules |
| Mail guard regression (SC5) | `PHP=php@8.4 bash scripts/ops/tests/reserved-mail.test.sh` on c76934f sources | `passed 44, failed 0`; `localnodes_platform_mailer_post_render()` still calls `ReservedRecipientFilter::apply` |
| Record | OPS-DIAGNOSIS sections 6, 7, 8 (read, not edited) | rows cited below |

What I did not do: no ssh, no Coolify, no drush, no deploys. I read no env vars or secrets. I did not observe the running revisions directly. They come from section 8's `docker inspect` values, which match the registry digests I re-read. Chat calls today, as I count them from the record and this run: 3 (section 8, 08:08Z to 08:14Z) + 1 (staging resume smoke, 08:18Z) + 1 (mine) = 5 of the 20 daily calls.

### Gap dispositions

| Gap | Disposition | Evidence |
|---|---|---|
| 1. SC6: demo and staging send from demo.localnodes.xyz, verified in Resend | CLOSED, verified | Staging was deleted (04:35Z, on Tom's go-ahead to delete staging) and installed fresh by provision-instance.yml (run 42163473399) as app 7jh8oxspnkmw2kp9lmmb0sux. That was after #33, so `MAIL_FROM` applied, and section 8 row 04:36:06Z reads `system.site mail = noreply@demo.localnodes.xyz`. The test mail at 04:50:07Z went out through the smtp (Resend) transport. Tom's inbox copy shows "from: LocalNodes Staging <noreply@demo.localnodes.xyz>" (section 8 row "recorded 05:0xZ", relayed). Resend status: Tom said it is verified (section 7 row 2026-11-05T12:28Z, relayed). DNS re-checked today. The 08:14Z redeploy on c76934f did not reinstall, so the sender setting stayed. Boulder and Cascadia were installed after #33 (first report). The received mail's SPF and DKIM results were not recorded; Resend shows the domain as Verified only after it has checked both records |
| 2. Staging proves current code works before Cascadia changes | CLOSED by override (PASSED, override) | Tom's ratification, relayed (section 7 row 2026-11-06T04:35Z). See the `overrides:` entry and the note above. Since then the order has been honored: staging passed 4/4 on fb0b4e2 at 13:15:45Z (section 8 row 13:14:33Z), then Boulder moved at 13:19Z and Cascadia at 13:22Z, under Tom's go-ahead to redeploy Boulder and Cascadia. Staging now runs c76934f, ahead of production, and Boulder and Cascadia wait for Tom |

### Former human items

| # | Item | Disposition |
|---|---|---|
| 1 | Resend shows demo.localnodes.xyz Verified | Answered: Tom said it is verified (section 7, 12:28Z row, relayed) |
| 2 | A real mail from the demo sender | Answered: the test mail arrived from `noreply@demo.localnodes.xyz` (section 8, 04:50:07Z and 05:0xZ rows). The earlier staging welcome and reset mails also arrived (Tom: the welcome email looked great and the password-reset email was so-so) |
| 3 | Chatbot 500s on Boulder and Cascadia | Answered: the cause was the Gemini quota (caller notes: Boulder dblog at 12:17:46Z). #44 and #47 now return the handled message with HTTP 200 (section 8, 13:19Z row: quota message live on Boulder). Smoke after the quota reset: Boulder 4/4 (08:08:53Z). Cascadia failed once on a Gemini "high demand" overload, handled with a 200, then passed 4/4 at 08:13:34Z (section 6). My own chat smoke on staging passed 4/4 |
| 4 | Accept or reject the staging-gate deviation | Answered: ratified (gap 2) |

### Observable Truths (re-verification)

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | SC1: diagnosis confirms stopped-on-purpose instances, explains the app.localnodes.xyz 503, records VPS capacity, recommends boots | VERIFIED (regression check) | Unchanged in sections 1, 3, 4 and 5. Today portland, dev and app still return 503 |
| 2 | SC2: the image tag Cascadia actually runs is recorded and compared with `main` | VERIFIED | Cascadia runs fb0b4e2 (section 8, 13:22:13Z row; container `.Image` sha256:dac149cd… equals fb0b4e2's config digest, re-read today). fb0b4e2 was origin/main when Cascadia moved. Main is now c76934f, five commits ahead, all merged after the move. See the drift note and new issue 1 (stale summary) |
| 3 | SC3: staging on the current `main` image passes smoke | VERIFIED | Staging runs c76934f, which is exactly origin/main (section 8, 08:14:47Z row; config digest matches). The resumed install finished (`=== FRESH INSTALL COMPLETE ===` 08:17:40Z, all six indexes 100%). Recorded smoke 4/4 at 08:18:26Z. My run at 08:29Z: 4/4 including the chatbot answer with sources |
| 4 | SC4: after Tom's OK, Cascadia runs the verified image; every boot and deploy is logged with time and approval | VERIFIED | fb0b4e2 was verified on staging (13:15Z, 4/4) before Cascadia moved (13:22Z) under Tom's go-ahead (section 7, 13:25Z row). Every 2026-11-06 action (staging delete, create, test mail, smoke, c76934f redeploy) has a section 8 row with time, mechanism and approval |
| 5 | SC5: reserved test domains never get mail; a regression test fails without the guard | VERIFIED (regression check) | 44/44 on c76934f sources today; the hook is still wired. The mutant check was done in the first report |
| 6 | SC6: demo and staging send from demo.localnodes.xyz, verified in Resend; `MAIL_FROM` per instance; provisioning picks it | VERIFIED | Gap 1 closed (see dispositions) |
| 7 | Goal clause: staging proves the current code works before Cascadia changes | PASSED (override) | Override: Tom ratified the orchestrator's image-path call (he said all was good), accepted by Tom (relayed by orchestrator) on 2026-11-06. The order has held since fb0b4e2 |

**Score:** 7/7 truths verified (1 by override; 0 present, behavior-unverified).

### Drift between staging and production

Boulder and Cascadia run fb0b4e2; staging and origin/main are at c76934f. This is the intended order: staging runs ahead and production waits for Tom. It breaks no must-have. SC3 asks only staging to run current `main`, and SC4 asks Cascadia to run a staging-verified image, which fb0b4e2 is. The five newer commits are: siwe_login beta8 (#48), two security-doc PRs (#49, #50), and the install-resume and guard changes (#51, #52). #51 and #52 matter only to installs that have not finished, and Boulder's and Cascadia's installs are complete. The record says they will take the resume path's "adopt" step once on their next redeploy. Moving them to c76934f is Tom's call and is not a Phase 20 gap.

### Plan prohibitions (judgment tier, updated)

| Prohibition | Result |
|-------------|--------|
| 20-06: MUST NOT deploy to Cascadia any revision other than the one staging passed with | Violated for c777546 and 0282227 (first report); ratified by Tom (override). Respected for fb0b4e2 (staging 13:15Z before Cascadia 13:22Z) |
| 20-05: MUST NOT set ORGANIZER_EMAIL on staging | Violated on Tom's instruction in the first staging installs (recorded). The 2026-11-06 fresh install ran with no organizer email |
| 20-07: MUST NOT delete or retire an instance without Tom's disposition | Respected: the 2026-11-06 staging delete carries Tom's go-ahead to delete staging |
| Others | No contrary evidence |

### Advisory (New Scope, Unevidenced)

None.

### New issues (Warning or Info, not blocking)

1. **Warning: the summary at the top of OPS-DIAGNOSIS is out of date.** The phase goal begins "Tom knows exactly what's running", and the first thing Tom reads is wrong today. The append-only log (sections 6 to 8) is right, and that is what I verified against. These parts are stale:
   - The short answer (line 5) says Boulder and Cascadia run `0282227` and staging runs `61e222e`. Today they run fb0b4e2 and c76934f.
   - The short answer's "Still open" list names the staging fresh reinstall, Tom's ratification, and the chatbot's HTTP 500 on quota. All three are now closed.
   - The header says "updated 2026-11-05".
   - The section 1 "Update 2026-11-05T11:58Z" live table shows staging as `pxohyvk52ckzqoxlbiloi2qr` on 4cf880a. Staging is now `7jh8oxspnkmw2kp9lmmb0sux` on c76934f.

   Fix: add a dated current-state update to the short answer and to section 1. I was told not to edit the file.
2. **Info:** the test mail was a hand-run `drush php:script` with a subject set by hand, because the fb0b4e2 install did not ship symfony_mailer's test-email policy (Resend rejected the first try with `550 Missing subject field`). #51 now ships that policy. The test proves the sender and the transport, which is what SC6 asks; it was not mail from a normal site flow.
3. **Info:** `demo.localnodes.xyz` has no DMARC record of its own. The parent's `p=none` policy applies, so this is consistent with the domain setup, not a fault.

### Anti-Patterns Found

None new. No covered script changed since the first report (`git log` on `scripts/ops/` shows only the new `check-entity-column-drift.php` from Phase 21, which is outside this phase).

### Human Verification Required

None. All four items from the first report are answered (see "Former human items").

### Still needs Tom (outside the verdict)

- Go or wait on moving Boulder and Cascadia from fb0b4e2 to c76934f. This includes siwe_login beta8 and the install-resume changes; staging has passed on it.
- Refresh the OPS-DIAGNOSIS short answer and section 1 (new issue 1). This is the orchestrator's or the phase session's job; Tom only needs to know the headline is stale until then.

---

_Re-verified: 2026-11-06T08:36:00Z_
_Verifier: Claude (gsd-verifier)_

## History: initial verification report (2026-11-05)

Kept as written, with one change: Tom's email address, which appeared twice in the first report, is replaced with "[Tom's address, redacted on re-verification]". The first report's frontmatter (gaps, ratification notes and human items) is summarized in the dispositions above and kept at the end of this history, indented four spaces so tooling reads only the current frontmatter (its old covered_files list is left out).

#### Initial report body (2026-11-05)

**Phase Goal:** Tom knows exactly what's running and what the VPS can hold, the instances the milestone needs are booted, and a staging instance proves the current code works before Cascadia changes.
**Verified:** 2026-11-05T13:10:00Z
**Status:** gaps_found
**Re-verification:** No, initial verification

### Verdict on the question that matters most

**"A staging instance proves the current code works before Cascadia changes" is partially met.**

- **Met in the end state.** Staging, Boulder and Cascadia all run the same revision, `0282227e36710d632061b2629e76d6ab05532b47` (PHP 8.3.36). I ran `scripts/ops/smoke-instance.sh staging.localnodes.xyz` today: home, search hit, search miss and a chatbot answer with sources all PASS. The recorded 12:08Z run says the same.
- **Not met in order.** Staging was not the gate. Cascadia was deleted and fresh-installed on 4cf880a while staging on that image had no full 4/4, then fresh-installed on c777546, then redeployed on 0282227, in both cases with staging still on 4cf880a. Staging passed on 0282227 only after Cascadia was already on it. This violates plan 20-06's own prohibition. The orchestrator ruled it, not Tom, and the record says so plainly.
- **What reduces the harm.** Cascadia holds only demo content (Tom, 2026-11-04: demo instances are ephemeral, like docker containers). Each image went to Boulder first and was checked on the instance. Nothing broke. The summaries disclose the deviation rather than hiding it.
- **Net.** The goal's outcome (current code works, proven on staging) is true now. The goal's ordering ("before Cascadia changes") is false. I record this as a failed truth that needs Tom's explicit acceptance, not a silent pass.

### Goal Achievement

#### Observable Truths (ROADMAP Success Criteria, plus the goal's ordering clause)

| # | Truth | Status | Evidence |
|---|-------|--------|----------|
| 1 | SC1: OPS-DIAGNOSIS confirms Boulder, Portland, localnodes-dev stopped on purpose (Tom, 2026-11-03), finds why app.localnodes.xyz returns 503, records VPS free CPU/RAM/disk, recommends what to boot | VERIFIED | Section 1 inventory (stopped-on-purpose column cites Tom 2026-11-03). Section 3: no Coolify app claims it, same 503 body as a made-up host; I re-probed: `app`, `portland`, `dev` all return HTTP 503 now. Section 4: nproc 8, load, 15613/7231 MB, `/` 31G, `/var/lib/docker` 11G, with `**Boot:**` lines. Recommendation followed: Boulder plus staging booted, rest left stopped |
| 2 | SC2: the image tag Cascadia is actually running is recorded and compared with `main` | VERIFIED | Section 2: Cascadia `0282227`, container `.Image` sha256:1838b956… equals the GHCR config digest, revision 40-hex, "is origin/main". Live `x-powered-by: PHP/8.3.36` confirms the PHP fix. `image-identity.sh 0282227` re-run today returns the same index, config and revision. Caveat (warning): the original March-era Cascadia image was never read (20-03 D3 marked fail, then the app was deleted); section 2 keeps that row UNVERIFIED. Moot now, but it is an unfilled part of the literal criterion |
| 3 | SC3: staging on the current `main` image passes smoke (home, `/search/all/<word>`, chatbot answer with sources) | VERIFIED | Staging runs 0282227 (section 1 update, section 8 12:06Z row). Today: PASS home, PASS search hit 'solstice', PASS search miss, PASS chatbot answer with sources. `main` has since moved to e4ea062 (#42, a PHP-only fix, merged 12:05Z); the section 8 row notes it is not in the image. Normal drift |
| 4 | SC4: after Tom's OK Cascadia runs the verified image; every boot and deploy is logged with time and approval | VERIFIED | Cascadia runs 0282227 (section 8 11:52Z row, `docker inspect` .Image). Tom's OK: option B recorded (section 7, 19:50:45Z), his go-ahead at 21:15:29Z, and Tom accepted each delete confirmation. Section 8 logs every create, delete, redeploy with time, image, mechanism. Nine rows lacked an approval cell and a correction row (11:58Z) supplies it, as the append-only rule requires. Caveat: the c777546 and 0282227 moves rest on orchestrator relays, not a fresh Tom statement (see truth 7) |
| 5 | SC5: mail never reaches reserved test domains; drop is logged; a regression test fails without the guard; a fresh demo install sends zero mail to demo members | VERIFIED | PR #32 merged (eb447c0, ancestor of 0282227). `ReservedRecipientFilter` and `localnodes_platform_mailer_post_render()` read at 0282227 and wired. I ran `scripts/ops/tests/reserved-mail.test.sh` from 0282227 sources on PHP 8.4.5: `passed 44, failed 0`. With the hook body removed it prints `passed 31, failed 13`. Live installs: 174 (Boulder) and 138 (Cascadia) drop notices, 0 Resend 550s, per section 8 (recorded, not re-observed) |
| 6 | SC6: demo and staging instances send from `demo.localnodes.xyz`, verified in Resend with SPF and DKIM; sender set per instance via `MAIL_FROM`; provisioning picks the demo sender | FAILED | Verified: PR #33 merged (eb9603b); workflow sets `MAIL_FROM` for demo modules; Boulder and Cascadia read `noreply@demo.localnodes.xyz` (section 8). DNS today has `resend._domainkey.demo.localnodes.xyz` TXT and `send.demo.localnodes.xyz` CNAME to Resend's `send.forge.rmta.net` (SPF/MX). Not verified: staging's sender (installed before #33; MAIL_FROM is read at install only); Resend's "Verified" status; any real message sent from the demo sender. See gaps |
| 7 | Goal clause: staging proves the current code works before Cascadia changes | FAILED | See verdict above. Sections 6, 7, 8 and 20-06-SUMMARY deviation 2. End state proven; order not; and the 0282227 Cascadia redeploy had no Tom touch (orchestrator relay only). Override candidate |

**Score:** 5/7 truths verified (0 present, behavior-unverified).

#### Deferred Items

None. No later phase (21 onward) covers the staging sender or the Resend verification.

#### Required Artifacts

| Artifact | Expected | Status | Details |
|----------|----------|--------|---------|
| `.planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md` | 8 sections, inventory, image identity, capacity, decisions, append-only action log | VERIFIED | 262 lines, all sections present, short answer at top; no secret-shaped values (grep for Resend/Google/GitHub/API key patterns and `user/reset` links: none) |
| `scripts/ops/smoke-instance.sh` | anonymous smoke check, 4 checks | VERIFIED | `bash -n` clean; run against 3 live hosts today; correctly reports FAIL with HTTP code and body when the chatbot errors |
| `scripts/ops/image-identity.sh` | GHCR tag to digests + revision label | VERIFIED | returned the recorded index/config/revision for 0282227 |
| `scripts/ops/tests/reserved-mail.test.sh` (os-knowledge-garden) | regression test for the mail guard | VERIFIED | passes 44/44, mutant 13 failures (see truth 5) |
| os-knowledge-garden PRs #26-#36, #40-#42 | merged fixes the phase relied on | VERIFIED | all 14 `MERGED` via `gh pr view`; merge SHAs match the record |

#### Key Link Verification

| From | To | Via | Status | Details |
|------|----|-----|--------|---------|
| `IMAGE_TAG` env | running container | compose `${IMAGE_TAG:-latest}` | WIRED | recorded `.Image` equals pinned tag's config digest on each deploy |
| `hook_mailer_post_render` | `ReservedRecipientFilter::apply` | `localnodes_platform.module` | WIRED | read at 0282227 |
| `MAIL_FROM` | `system.site:mail` | `localnodes_platform_install()` | PARTIAL | install-time only; running instances installed before #33 never pick it up (staging) |
| provision workflow | demo sender | `demo_module` switch | WIRED | PR #33 files and 55/55 workflow test per PR body |

#### Data-Flow Trace (Level 4)

Not applicable: ops phase, no rendered dynamic data in this checkout.

#### Behavioral Spot-Checks

| Behavior | Command | Result | Status |
|----------|---------|--------|--------|
| Staging smoke | `bash scripts/ops/smoke-instance.sh staging.localnodes.xyz` | home, hit, miss, chatbot with sources all PASS | PASS |
| Boulder smoke | `bash scripts/ops/smoke-instance.sh boulder.localnodes.xyz` | home, hit, miss PASS; chatbot `code=500 {"error":"I encountered an error processing your request. Please try again."}` | FAIL (chatbot only) |
| Cascadia smoke | `bash scripts/ops/smoke-instance.sh cascadia.localnodes.xyz` | same as Boulder | FAIL (chatbot only) |
| Image identity | `bash scripts/ops/image-identity.sh 0282227` | revision 0282227e36710d632061b2629e76d6ab05532b47 | PASS |
| PHP on all three | `curl -D - https://<host>/` | `x-powered-by: PHP/8.3.36` on boulder, cascadia, staging | PASS |
| Stopped instances | `curl` portland, dev, app | HTTP 503 | PASS |
| Mail guard test | `PHP=php8.4 bash reserved-mail.test.sh` (0282227 sources) | 44/44; mutant 13 fail | PASS |

Interpretation of the two chatbot failures: the page, search and PHP are healthy. The error text is the real message added by #31, so this is a model-invocation failure, not a code path regression, and it matches the Gemini quota pattern in section 6 (Boulder and Cascadia share the rotated free-tier key; staging uses the older key and answered at the same moment). I could not confirm the cause without ssh or dblog, so it is a human item rather than a gap. Per the smoke script's one-call-per-host rule I did not retry.

#### Probe Execution

SKIPPED: the phase declares no `probe-*.sh` scripts.

#### Requirements Coverage

| Requirement | Source Plans | Description | Status | Evidence |
|-------------|--------------|-------------|--------|----------|
| OPS-01 | 20-01, 20-03, 20-04, 20-07 | Written diagnosis: stopped-on-purpose, app.localnodes.xyz 503, VPS capacity, boot recommendation; boots logged | SATISFIED | Truth 1; section 8 logs every boot with time and approval |
| OPS-02 | 20-02, 20-04, 20-05 | Staging runs current `main` image, tag recorded, passes smoke; created only with Tom's OK | SATISFIED | Truth 3; Tom's 'Create staging' and 'Staging go-ahead' rows precede the first create. Tag recorded per redeploy |
| OPS-03 | 20-02, 20-03, 20-06, 20-07 | With Tom's OK, Cascadia moved off March build onto verified image; dead instances restarted or retired as Tom decided | SATISFIED | Cascadia moved off March build with Tom's explicit OK (option B, a go-ahead, delete confirmations). Caveat: later image bumps were orchestrator-ruled (truth 7). Portland/localnodes-dev kept stopped (Tom stopped them on purpose); live and demo2 retired (Tom told us to go ahead) |

All three IDs appear in PLAN frontmatter and in REQUIREMENTS.md. No orphaned requirements: REQUIREMENTS.md maps only OPS-01..03 to Phase 20. REQUIREMENTS.md still shows them unchecked and "Pending"; updating that is the orchestrator's after this verdict.

#### Plan prohibitions (judgment tier, non-authoritative)

| Prohibition | Result |
|-------------|--------|
| 20-06: MUST NOT deploy to Cascadia any revision other than the one staging passed with | VIOLATED, disclosed (truth 7) |
| 20-06: MUST NOT change Cascadia before the backup line is recorded | Superseded by Tom's no-backup policy (section 5); recorded |
| 20-05: MUST NOT set ORGANIZER_EMAIL on staging | Violated on Tom's instruction (section 7, 20:03:57Z), recorded |
| 20-07: MUST NOT delete or retire an instance without Tom's disposition | Respected: Tom approved live/demo2 deletion; Portland/dev kept stopped |
| 20-01, 20-02, 20-03, 20-04 prohibitions | No contrary evidence found |

#### Anti-Patterns Found

| File | Line | Pattern | Severity | Impact |
|------|------|---------|----------|--------|
| `scripts/ops/smoke-instance.sh` | 59 | `XXXXXX` in an `mktemp` template | Info | false positive, not a debt marker |

No TBD/FIXME/TODO in the phase's scripts. Debt-marker gate: pass.

#### Human Verification Required

1. **Resend domain status.** In Resend, check demo.localnodes.xyz shows Verified (SPF, DKIM). Why human: needs Tom's Resend login.
2. **Real mail from the demo sender.** Trigger a password reset to an address Tom owns from a demo instance and read the headers; confirm earlier staging welcome and reset mail landed in [Tom's address, redacted on re-verification]. Why human: inbox delivery. No message has gone out from `noreply@demo.localnodes.xyz` in the record, because Boulder and Cascadia drop all demo-member mail and have no organizer email.
3. **Chatbot 500 on Boulder and Cascadia at 13:0xZ today.** Check dblog for Gemini quota; re-run smoke after the window. Why human: needs ssh or admin.
4. **Accept or reject the staging-gate deviation.** Tom is accepting an ordering deviation and also one production deploy (Cascadia on 0282227 at 11:52Z) that only the orchestrator approved. Suggested override, which only Tom can add:

```yaml
overrides:
  - must_have: "A staging instance proves the current code works before Cascadia changes"
    reason: "Demo-only instances treated as ephemeral (Tom, 2026-11-04). Each image was checked on Boulder first, then on Cascadia; staging later passed 4/4 on the same revision 0282227. The orchestrator ruled the path, not Tom, and that includes the 0282227 redeploy of Cascadia at 2026-11-05T11:52Z, a production deploy Tom did not personally approve."
    accepted_by: "Tom"
    accepted_at: "<fill in when accepted>"
```

#### Open items noticed (not phase gaps)

- `/var/lib/docker` has about 11 GB free (77% used), just above the 10 GB floor. An image-prune dry-run list is waiting for Tom's OK; nothing removed.
- Follow-up PR needed so `settings.php` sets `config_sync_directory` only when the directory exists (an `[error]` line on every `updb`).
- Install-log errors that predate the phase (sendmail before the SMTP transport; `social_demo` "Entity post with uuid" x5) are not ticketed.
- Step 8 harvest: no `<human-check>` blocks exist in any of the 7 PLANs. Deferred-item check: ROADMAP phases 21-30 do not mention the staging sender, `MAIL_FROM` or Resend verification (the Resend DNS items are Phase 12), so nothing moves to `deferred`.
- `20-VALIDATION.md` is still `status: draft`, `nyquist_compliant: false`; its Per-Task map was never ticked. Administrative, and the checks it lists were run in other forms.

#### Gaps Summary

The phase delivered what an ops phase should: a written, sourced diagnosis, a measured VPS, Boulder, Cascadia and staging all running one verified, PHP-patched revision, a deploy path that pins images, and mail fixed at source with a regression test that I confirmed fails without the guard. The record is candid about its own deviations.

Two things stop a clean pass.

1. **Staging's sender (SC6).** The sender mechanism works for new installs, but the one instance SC6 names alongside demos, staging, was installed before it and probably still sends from `noreply@localnodes.xyz`. Nobody read it back. Small fix: read it, then reinstall or correct it, and log the row. Resend's Verified state also needs Tom's word.
2. **Staging gate order.** This cannot be fixed by work; it needs Tom to accept the orchestrator's ruling (override above) or say otherwise.

Worth mentioning to Tom with the verdict: Boulder and Cascadia currently fail the chatbot step of the smoke check, probably from the shared free-tier Gemini quota. That is not a code regression, but the "all three pass smoke" line in the short answer is true of the recorded runs, not of this moment.

---

_Verified: 2026-11-05T13:10:00Z_
_Verifier: Claude (gsd-verifier)_

### Caller notes (added by the Phase 20 session after reading this report, 2026-11-05T12:25Z)

These record facts checked after the verifier finished. The verdict above is unchanged.

- **Staging sender: confirmed.** Read-only `drush php:script` on staging prints `system.site mail = noreply@localnodes.xyz`. Gap 1 stands. `MAIL_FROM` is applied only at install time, so a redeploy does not fix it.
- **Chatbot 500s: time corrected and cause proved.**
  - **Time:** the verifier's smoke runs hit Boulder and Cascadia at 12:17:44Z and 12:17:49Z, not "about 13:0xZ".
  - **Cause:** Boulder's dblog at 12:17:46Z has `ai: Error invoking model response: You exceeded your current quota`. That is the Gemini free tier on the rotated localnodes-ai-1104 key, which Boulder and Cascadia share. Staging, on the old key, answered.
  - **Gap in the check:** Cascadia's dblog was not read, but its 500 came at the same moment.
  - **Status:** this is a quota limit, not a code fault (section 6 has the same cause on staging, 2026-11-04). The short answer's "all three pass" describes the recorded runs.
- **Open items the report lists that have since moved:**
  - The config_sync_directory follow-up is PR #43 (an empty `/var/www/html/config/sync` baked into the image). It is merged.
  - The install-log errors are filed in `.planning/todos/pending/2026-11-05-fresh-install-log-errors.md`.
  - The disk prune was dropped, because only 1.6 GB is reclaimable.
- **Update 12:28Z (orchestrator relays):**
  - **Human item 1** is answered by Tom: it is verified (Resend, demo.localnodes.xyz).
  - **Human item 3** is answered by Tom: they did arrive; the welcome email looked great and the password-reset email was so-so.
  - **Human item 2** waits for the staging fresh reinstall on the #43 image, queued for Tom's morning (gap 1, option a). Tonight staging was only redeployed on 61e222e: updb shows no `[error]`, and the sender is still the old one.
  - **Gap 2:** the orchestrator ruled the Boulder and Cascadia redeploys, not Tom. That is recorded as pending Tom's ratification in OPS-DIAGNOSIS section 7.
- **Update 2026-11-06: gap 1 and human item 2 closed.** Staging was deleted and fresh-installed on fb0b4e2 (its sender is noreply@demo.localnodes.xyz), and one test mail went to Tom's address. Tom's copy shows "from: LocalNodes Staging <noreply@demo.localnodes.xyz>" (OPS-DIAGNOSIS section 8). The install itself stopped before indexing (embedding quota); that fix is a separate PR.
- **Update 2026-11-06 (orchestrator relay): gap 2 ratified by Tom.** On the Cascadia redeploy at 2026-11-05T11:52Z, Tom said all was good. Recorded in OPS-DIAGNOSIS section 7.
- **Timestamp note:** this report's `verified:` field (13:10Z) runs ahead of real time. It was written at about 12:22Z.

#### Initial report frontmatter (2026-11-05, gaps and human items)

```yaml
    phase: 20-production-baseline
    verified: 2026-11-05T13:10:00Z
    status: gaps_found
    score: 5/7 must-haves verified
    behavior_unverified: 0
    overrides_applied: 0
    gaps:
      - truth: "Demo and staging instances send from demo.localnodes.xyz, verified in Resend with its own SPF and DKIM (ROADMAP SC6)"
        status: partial
        reason: >
          Mechanism is merged and correct (PR #33, MAIL_FROM, provision workflow picks the demo sender for demo modules).
          Boulder and Cascadia were installed after #33 and the record shows system.site mail = noreply@demo.localnodes.xyz.
          Staging was installed 2026-11-04T20:58Z, before #33 merged (2026-11-05T03:07Z), and was only redeployed since.
          localnodes_platform_install() reads MAIL_FROM at install time only (checked at 0282227), so staging almost
          certainly still sends from noreply@localnodes.xyz, the domain SC6 exists to protect. OPS-DIAGNOSIS never reads
          staging's sender. Separately, the record never states that Resend shows demo.localnodes.xyz as Verified (PR #33's
          own merge gate); DNS does show Resend-style records (resend._domainkey.demo.localnodes.xyz TXT, send.demo CNAME
          for SPF/MX), but Resend's status is not observable here. PR #33's review comment says "Ready to merge once Resend shows demo.localnodes.xyz as Verified" and only reports that the DNS resolves publicly; it never states Verified, so the merge gate is not evidenced either.
        artifacts:
          - path: ".planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md"
            issue: "No row reads staging's system.site mail or MAIL_FROM; no row records Resend's Verified status for demo.localnodes.xyz"
        closed: >
          2026-11-06: staging fresh-installed on fb0b4e2 sends from noreply@demo.localnodes.xyz; Tom received the test
          mail as "LocalNodes Staging <noreply@demo.localnodes.xyz>"; Tom confirmed Resend shows demo.localnodes.xyz verified
          (human item 1). OPS-DIAGNOSIS section 8.
        missing:
          - "Read staging's sender; if it is noreply@localnodes.xyz, fix it (staging is ephemeral: reinstall via provision-instance.yml picks MAIL_FROM, or a one-off set by Tom's decision) and log it in section 8"
          - "Record Tom's confirmation that demo.localnodes.xyz is Verified in Resend (SPF + DKIM), and one real message from a demo instance arriving from noreply@demo.localnodes.xyz"
      - truth: "A staging instance proves the current code works before Cascadia changes"
        status: failed
        reason: >
          Not honored for the final two image changes, and only weakly for the first. Cascadia moved to 4cf880a (fresh
          install, 01:29Z) when staging on 4cf880a had one chatbot PASS then five Gemini-quota 500s and no full 4/4;
          Cascadia moved to c777546 (fresh install, 08:49Z) and then 0282227 (redeploy, 11:53Z) with staging still on
          4cf880a. Staging first passed 4/4 on 0282227 at 12:08Z, 15 minutes after Cascadia was already on it. The
          orchestrator, not Tom, ruled that path (section 7, 2026-11-05T12:10Z). Two distinct things are bundled here: (a) staging gated none of the images; (b) the 0282227 redeploy of Cascadia (2026-11-05T11:52Z) is the one production action with no Tom touch at all (no delete prompt, no new statement, orchestrator relay only), which brushes REQUIREMENTS "Restarting or deploying production without Tom's OK". The c777546 move at least had Tom accepting the Cascadia delete confirmation. End state is sound: the exact revision
          Cascadia runs (0282227) now passes the full smoke on staging, and I reproduced that today. The past ordering cannot be
          closed by new work; it needs Tom to accept it explicitly.
        artifacts:
          - path: ".planning/workstreams/v4/phases/20-production-baseline/OPS-DIAGNOSIS.md"
            issue: "Sections 6 and 7 document the deviation honestly, but no Tom-level acceptance exists. Also violates plan 20-06 prohibition 'MUST NOT deploy to Cascadia any revision other than the one staging passed with'"
        missing:
          - "Tom accepts this as a deliberate deviation (override below), or records that the staging gate is not required for demo-only instances"
        ratified_by_tom: >
          2026-11-06 (relayed by the orchestrator): asked about the Cascadia redeploy on 0282227 at 2026-11-05T11:52Z,
          Tom said all was good. The orchestrator records this as gap 2 ratified by Tom. OPS-DIAGNOSIS section 7,
          row 2026-11-06T04:3xZ.
    human_verification:
      - test: "In Resend, open Domains and look at demo.localnodes.xyz"
        expected: "Status Verified, SPF and DKIM both green"
        why_human: "Resend's status is behind an API key this verifier does not have; DNS shows the records exist but not that Resend accepted them"
      - test: "On Boulder or Cascadia (or staging after the sender is fixed), request a password reset for an address Tom owns, and check the inbox headers"
        expected: "Mail arrives from noreply@demo.localnodes.xyz and passes SPF/DKIM; the earlier staging welcome and reset mails also arrived in [Tom's address, redacted on re-verification]"
        why_human: "Delivery to a real inbox is only observable by Tom. Boulder and Cascadia were installed with no organizer email and drop all demo-member mail, so no real message has been sent from the demo sender in the record"
      - test: "Check dblog on Boulder and Cascadia for the chatbot 500 seen at verification time"
        expected: "Cause is the Gemini free-tier quota on the shared rotated key (staging, on the old key, answered with sources at the same moment); smoke returns 4/4 again after the quota window"
        why_human: "Needs ssh or admin login; this verifier was barred from both. Cause is inferred from the pattern in section 6, not observed"
      - test: "Decide whether to accept the staging-gate deviation as an override, knowing it includes a production deploy of Cascadia (0282227, 11:52Z) that Tom did not personally approve"
        expected: "Tom adds the override in the body, or says it must be re-done"
        why_human: "Only Tom can accept a deviation from a plan prohibition that the orchestrator, not Tom, waived; REQUIREMENTS line 186 makes production deploys carry Tom's OK"
```
