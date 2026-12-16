# How-to label and answer checks: close the four gaps left at the review limit

**Gate:** launch (not the first pilots). The how-to pages and their checks ship as they are for pilots.
**Decided:** 2026-11-14 by the lane session. Plan 22.2-23 reached the two-fix-round circuit breaker; Codex round 3 (`22.2-23-codex-r3.txt`) still said FIX with four MEDIUM findings and no HIGH.
**Source:** plan 22.2-23, Codex rounds 1 to 3; fix reports in `/home/dev/executor-runs/22.2/p23/fix1-report.md` and `fix2-report.md`.

## Today

- Screen label rows match only an available control of the named kind inside its region (`within`). Hidden, disabled and wrong-kind nodes are rejected. That part is closed.
- Source label rows count a label only in an emitting position (`PackChecks::labelInFile`). Two rows stay on source with checked barriers: P03-import-count (needs browser file selection) and P04-sources (needs an assistant answer). P06-take-back was removed when the page was reworded (see below).
- Assistant rows are judged by plain substring `must_say` and `must_not_say` lists.

## Open gaps

1. **P03-upload-files is matched as a heading, not a link** (`tests/fixtures/expect/howto/labels.yml:127`). The card is a link holding an h2 and a paragraph, so whole-link text never equals "Upload files". Fix: a control kind that matches an available `a[@href]` whose exact descendant heading is the label, scoped to the upload card, with the availability rules applied to the anchor. Fix round 2 introduced this weakening; it is the cheapest of the four.
2. **Source rows still accept some strings that are never shown** (`tests/src/PackChecks.php:512`, `:573`, `:596`). A same-file class constant counts on any read (for example an unused `$x = self::SOURCES_HEADING`), and constant array keys count too; a Twig `{% set x = '...'|t %}` that is never printed counts; YAML `title`/`label` count at any depth. Fix: count a constant only where it is read in an emitting position, drop array keys, require a printed Twig expression, and limit YAML to the keys a renderer reads. Or move the three source rows to screens if their barriers fall.
3. **Some must_say phrases name a topic, not a rule** (`tests/fixtures/expect/howto/assistant.yml:24`). "Choose Request to join, then Send request. No organizer approval is needed" passes P01. P03 `rights box` and P04 `numbered` have the same gap.
4. **must_not_say rejects correct answers that deny the promise** (`assistant.yml:26`). "Approval is not automatic; an organizer must approve" fails P01 on `automatic`; "Leaving never closes your account" fails P08.

Gaps 3 and 4 have one cause: a substring judge cannot tell an assertion from its negation. Fix: judge each row with claims, not words. For example, a model-graded rubric per row ("states that an organizer approves", "does not claim approval is automatic") with a fixed verdict code and no answer text in any log, checked against a small labelled set of correct and wrong answers (including the four counterexamples above) before it replaces the substring lists.

## Lantern Row lr-01: facts missing, not wording (read by eye 2026-11-14)

Asked as Ines in Willow House, "Has anyone looked at the back steps?" should cite House minutes and say the house agreed to get three quotes before the spring meeting. One answer read by eye cited Budget and Repair log instead and said:

> The repair was later agreed by a house decision [1], though the back steps were also listed as something to keep an eye on [2].

It names neither fact, and the "agreed by a house decision" claim is not what the minutes say. The rehearsal runs failed the same row on both phrases or on "spring meeting" alone. The row stays failing; it is not widened. Likely cause to check first: retrieval ranks the Budget and Repair log chunks above the minutes' 12 March passage for this wording.

lr-05 and lr-06 were the other case (same facts, other words). A `must_say` entry may now list wordings of one fact: the source's wording first (the one the provenance checks read), then the assistant's own wordings read by eye; any one counts. lr-05 lists "talk to them" or "talk to the person who blocked", and "bring it back" or "submit it again"; lr-06 lists "8 of 12", "8 out of 12" or "8 of the 12" beside "two-thirds". A first fix that cut the phrases down to "talk to", "new decision" and "house is full" let wrong answers pass (Codex round 2) and was replaced. A wording list only covers wordings already seen; the claims judge above is still the real fix.

Codex round 3 (`22.2-25-codex-r3.txt`, MERGE) gave two wrong answers that still pass, both citing Bylaws: lr-05 "If someone blocks, talk to them first. Bring it back unchanged and it passes even if the block remains." and lr-06 "Two-thirds must agree: 8 of 12 when the house is full. Stand-aside responses do not count." Wording checks cannot catch a wrong claim built from the right words; the claims judge should.

## Noted, no change

- The assistant's fixed no-answer reply (`CitedAnswer::NO_ANSWER_SITE` in social_ai_indexing) differs from the sentence the packs and Part 3 of the site-use guide use ("The library does not say."). The orchestrator ruled on 2026-11-14 to keep the product reply; the refusal rows accept it.

## Also open (copy or product decision, not a check)

- P06's page tells members to use "Take back my answer", but `localnodes_quick_poll_poll_presave()` turns cancelling an answer off for every group quick poll, so no member sees that control. Ruled 2026-11-14 (orchestrator): reword the page, not the product. Done in 63e62948 and 19f23a50: the page says an answer stays once given, and a screen test (proved by a mutant that turns cancelling and its permission on) checks that no take-back control appears.

## lr-11 passes 2 of 3 (wording)

After the keep-by-score retrieval fix, lr-11 cited its source in all three runs and passed two of three; the third missed the phrase "Jo or Ari". That is wording, not retrieval. The orchestrator accepted it as it is (2026-11-14 23:46) and asked for it here: the claims judge should decide this row, not a wording list.
