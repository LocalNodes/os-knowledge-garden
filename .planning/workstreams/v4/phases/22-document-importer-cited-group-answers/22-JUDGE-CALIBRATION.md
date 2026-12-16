# 22 judge calibration (E4)

Run 2026-11-07 03:51 UTC. Judge model `models/gemini-3.6-flash`; labels `22-29-LABELS-CONSENSUS-v2.json` (two-model consensus, no human labels: Tom's call). 23 calls, 0 failed.

**12/23, 0 false passes** (4 passes on partly-labelled pairs).

Cohen's kappa: not computed (0 not-supported labels; needs at least 10).

Verdict: **advisory**. Trusted needs 0 false passes, 0 passes on partly-labelled pairs and at least 90% agreement.

## Disagreements

| Pair | Label | Judge | Model said | Quote found |
|---|---|---|---|---|
| P02 | supported | not_supported | supported | no |
| P04 | partial | supported | supported | yes |
| P05 | partial | supported | supported | yes |
| P06 | partial | not_supported | partial | no |
| P09 | supported | partial | partial | yes |
| P10 | partial | supported | supported | yes |
| P11 | supported | partial | partial | yes |
| P12 | partial | not_supported | not_supported | no |
| P15 | partial | supported | supported | yes |
| P19 | supported | partial | partial | yes |
| P20 | supported | partial | partial | yes |

## Notes (2026-11-07)

- This is the second calibration run. The first (03:47 UTC, `22-JUDGE-CALIBRATION-run1-labelbug.md`) agreed on 3 of 23 because of a judge bug: the model often returned source label "1" instead of "[1]", so the quote check never found the excerpt. Fixed in 1cc99c0 before this run.
- After this run, a second quote-check gap was found and fixed (6a7bd2b): the model quotes link text without markdown markup, which hit P06. Calibration was not rerun; 12/23 predates that fix. Most of the 11 disagreements are genuine supported-versus-partial boundary calls, so the verdict stays advisory either way.
- Judge results from this judge are advisory, not trusted.
