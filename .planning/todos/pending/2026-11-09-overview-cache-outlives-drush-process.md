---
created: 2026-11-09
title: Overview cache outlives the drush process (eval reruns get cached answers)
area: ai / eval tooling
source: 22.2 end-of-phase eval (22.2-ORCH-INBOX.md)
---

## Problem

`verify_cited_answers.php` reruns in separate drush processes still get cached overviews with 0 model calls. The 22.2-EOP 3.8-flash runs 2 and 3 (jsonl lines 26-75) were invalid and had to be redone. The eval runbook now says to run `drush cr` before every rerun (22.2-NOTES.md, `### Eval site`).

## Fix

Have the runner bypass or clear the overview cache itself: clear the overview cache tag at the start of each rerun, or pass a no-cache flag. Then evals don't depend on a manual `drush cr`. Record in the jsonl whether an overview came from the cache, and count cached overviews as INCOMPLETE.
