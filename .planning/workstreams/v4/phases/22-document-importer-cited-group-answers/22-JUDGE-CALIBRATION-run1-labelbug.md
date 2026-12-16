# 22 judge calibration (E4)

Run 2026-11-07 03:47 UTC. Judge model `models/gemini-3.6-flash`; labels `22-29-LABELS-CONSENSUS-v2.json` (two-model consensus, no human labels: Tom's call). 23 calls, 0 failed.

**3/23, 0 false passes** (2 passes on partly-labelled pairs).

Cohen's kappa: not computed (0 not-supported labels; needs at least 10).

Verdict: **advisory**. Trusted needs 0 false passes, 0 passes on partly-labelled pairs and at least 90% agreement.

## Disagreements

| Pair | Label | Judge | Model said | Quote found |
|---|---|---|---|---|
| P01 | supported | not_supported | supported | no |
| P02 | supported | not_supported | supported | no |
| P03 | supported | not_supported | supported | no |
| P04 | partial | not_supported | supported | no |
| P05 | partial | not_supported | supported | no |
| P06 | partial | not_supported | partial | no |
| P07 | supported | not_supported | supported | no |
| P08 | supported | not_supported | supported | no |
| P09 | supported | not_supported | partial | no |
| P10 | partial | supported | supported | yes |
| P11 | supported | partial | partial | yes |
| P12 | partial | not_supported | not_supported | no |
| P13 | partial | not_supported | partial | no |
| P14 | partial | not_supported | partial | no |
| P15 | partial | supported | supported | yes |
| P16 | supported | not_supported | supported | no |
| P18 | supported | not_supported | supported | no |
| P20 | supported | not_supported | partial | no |
| P21 | supported | not_supported | supported | no |
| P23 | supported | not_supported | supported | no |
