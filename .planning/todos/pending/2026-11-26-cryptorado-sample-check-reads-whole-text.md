# The pack's "Sample" check reads the whole text of members and posts

Found by Codex, second pass, on demo-pack-cryptorado at d0a216f99 (`.chief-reviews/cryptorado-pack-codex-second-pass.md`). Rated LOW, "unlikely".

`PackFictionalTest::sampleProblems()` (around line 388) checks two places: the title, and the first sentence of the body. Members and posts have no title, so their body stands in as the title. The whole text is then searched, and a "Sample" placed in a later paragraph passes, even when the text opens without it.

How it would happen: someone editing the pack moves "Sample" out of the opening. The check still passes, and a visitor reads an opening line that is not marked as a sample.

Fix: for records with no title, check only the opening sentence. Add a negative case with "Sample" only in a later paragraph.
