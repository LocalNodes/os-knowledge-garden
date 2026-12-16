# 22 judge calibration (E4)

Run 2026-11-07 04:38 UTC. Judge model `models/gemini-3.6-flash`; labels `22-27-RERUN-LABELS-CONSENSUS.json` (two-model consensus, no human labels: Tom's call). 40 calls, 0 failed.

**36/40, 0 false passes** (3 passes on partly-labelled pairs).

Cohen's kappa: not computed (1 not-supported labels; needs at least 10).

Verdict: **advisory**. Trusted needs 0 false passes, 0 passes on partly-labelled pairs and at least 90% agreement.

## Disagreements

| Pair | Label | Judge | Model said | Quote found |
|---|---|---|---|---|
| R06 | partial | supported | supported | yes |
| R10 | partial | supported | supported | yes |
| R18 | partial | supported | supported | yes |
| R30 | supported | not_supported | supported | no |
