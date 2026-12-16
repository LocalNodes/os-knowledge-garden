---
created: 2026-11-11
title: Relayer licence guard misses base64, raw bytes, \u escapes and split hex
area: gas-sponsor-relayer
grade: LAUNCH
---

Codex tail review (2026-11-11), [LAUNCH] MEDIUM, INTRODUCED in 6a78cf0. `arbitrator-guard.js:28` looks only at contiguous hex runs of 40 characters or more. Codex checked synthetic inputs: base64, raw bytes, JSON \u escapes, and hex split into chunks under 40 characters all go undetected. Case changes, a `0x` prefix and odd offsets are caught. The README already names the encoding limit.

Fix: also decode base64 runs and scan raw file bytes for the window hashes (the hex text and the binary form), and strip separators between short hex chunks before the hex scan.

Rationale for LAUNCH (the lane's own judgement): nothing in the repo produces these encodings, and the pre-push scan is the gate.
