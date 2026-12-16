# 22-27 rerun: the partly and not-supported pairs (item 2)

Date: 2026-11-07. Input: `22-27-RERUN-PAIRS.json` (R01-R40, the rerun's jsonl lines 29-53) and `22-27-RERUN-LABELS-CONSENSUS.json` (Codex and Claude, independent, stricter label on disagreement). Totals: 31 supported, 8 partly, 1 not supported.

## Is any of it an export artifact?

**No.** For all 9 flagged pairs, the exported excerpt is byte-identical to a fenced block in that answer's logged prompt (`llm_input`). The labellers saw exactly what the model saw for that citation.

## Where the unsupported part is

For each flagged sentence, the questioned facts were searched in two places: the union of all the excerpts that sentence cites, and the whole prompt.

| Pairs | Case | What the labels question | In the cited excerpts together? | Reading |
|---|---|---|---|---|
| R05, R06 | RQ-02 | "equal moral standing" | yes ([2] has it) | **Per-pair artifact.** The sentence cites [1][2]. [1] alone lacks the fact; the union holds it. "Based on the ethical premise" vs "comes partly from" is mild framing. |
| R07, R08 | RQ-02 | digitally reproducible resources, local supply chains, resilience | yes (split across [1] and [2]) | **Per-pair artifact.** Each source holds part of the sentence; together they hold all of it. |
| R10 | RQ-02 | the surname "Kostakis" | **nowhere in the prompt** | **Real, outside knowledge.** The 1,500-character excerpt ends mid-name ("Vasilis Ko…"), and the model completed it. The excerpt cap cut the text the model was given. |
| R18 | RQ-04 | "without hierarchical organization" | "mostly" is in the excerpt | **Real overreach: a hedge dropped.** The source says mostly without hierarchy; the answer makes it absolute. |
| R29 | RQ-18 | reorganizing life around trees, rocks and streams | both parts are in [1], in different passages | **Real overreach: framing merge.** It joins the definition ("reorganizing social and economic life") with a different passage about knowing a place by its trees and streams. |
| R35, R36 | RQ-19 (overview) | "climate" | **nowhere in the prompt** (soil and watersheds are there) | **Real overreach: an added example.** "Climate" was added to a list. R35 alone ([1], node 29) holds neither soil nor climate. |

## What that means for the gate

- Labelled per pair, as now: 8 partly and 1 not out of 40 (gate not met).
- Judged per sentence against everything the sentence cites (the support the reader actually gets): R05+R06 and R07+R08 become supported. That leaves 4 real problems in 36 cited sentences (11%):
  - R10: outside knowledge;
  - R18: a dropped hedge;
  - R29: a framing merge;
  - R35+R36: an added example. This one is not supported on the sentence's own terms, because "climate" appears nowhere in the prompt.
- Members-only answers have no flagged pair in either reading.

The overview fix A (3872a81, the author line) doesn't touch any of these. R35/R36's problem is the added word, not page furniture.
