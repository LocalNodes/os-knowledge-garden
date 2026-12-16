# Public code comments still cite decision ids and process words

**Gate:** launch gate (public repository wording).

**Filed:** 2026-11-15; ruled by the orchestrator (ORCH ANSWER 01:37, item 5): no sweep now, one todo for launch.

Public files say what the code does, never how we work. New files follow that from the start, but older comments still carry about 700 references (704 on 2026-11-15) of the forms `D-nn`, `UI-SPEC` and `KNOW-nn` under `html/modules/custom/`, `tests/`, `scripts/` and `docs/`, and the comments in `tests/e2e/site/*.sh` still use process words.

**Fix:** one sweep that rewrites each reference as the behaviour it stands for (or drops it when the code already says it), plus a CI word check over public paths so the forms do not return. Rerun the touched modules' tests after the sweep; comments only, no behaviour change.

Count to start from: `grep -rnoE '\b(D-[0-9]+|UI-SPEC|KNOW-[0-9]+)\b' html/modules/custom tests scripts docs | wc -l`.
