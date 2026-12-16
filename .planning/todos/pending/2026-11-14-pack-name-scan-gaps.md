# Pack name scan: close the gaps left at the review limit

**Gate:** launch (not the first pilots). The demo packs and their invented-name inventories ship as they are for pilots.
**Decided:** 2026-11-14 by the lane session. Plan 22.2-24 reached the two-fix-round circuit breaker; Codex round 3 (`22.2-24-codex-r3.txt`) still said FIX with one MEDIUM (F6) and one LOW, no HIGH.
**Source:** plan 22.2-24, Codex rounds 1 to 3; fix reports in `/home/dev/executor-runs/22.2/p24/fix1-report.md` and `fix2-report.md`.

## Today

`PackFiction` (`html/modules/custom/localnodes_demo_packs/tests/src/PackFiction.php`) extracts proper-noun runs, structured name fields, mail local parts, URL hosts, usernames and markdown prefaces from each pack, its expectation files and the shared how-to content, and fails any run that is neither in the pack's `tests/fixtures/expect/<pack>/invented.yml` nor an ordinary word. Every inventory entry was reviewed by the lane session as made up. The real-word list (`PackFictionalTest::REAL_WORDS`) is a second, case-insensitive guard.

## Open gaps (Codex round 3, F6)

1. **ORDINARY is context-free.** About 50 heading and function words (We, People, Library, Posts, Group…) are exempt anywhere, so a real name that is also one of those words passes ("We read People."). Fix: exempt a heading word only at a heading or sentence start, or only where the scan sees it as a single word with no capitalised neighbour.
2. **BUILDER_WORDS applies to every markdown section after the preface**, member prose included ("Ask Block about it." passes). Fix: limit them to code spans, table cells of the builder tables and path-like tokens.
3. **`country_code` is skipped wherever it appears.** Fix: accept only a two-letter code that is in a short allowed list (the smoke pack uses `US`) and scan anything else.
4. **Lower-case names are not found.** A capitalisation scan cannot see "ada lovelace"; the real-word list does not contain it, and the unit test passes its own list. Fix: none planned beyond review; say so in the pack README and add the negative test against the real list.
5. **URL paths and same-file sentence-start evidence.** Only a URL's host is checked (`https://smoke.example/Ada-Lovelace` passes), and a sentence-start `Google` passes when `google` is in the same file. Fix: scan URL path segments split on `-`, `_` and `/` like mail local parts; take sentence-start evidence only from a non-initial use in the same block.

6. **Per-pack `ordinary:` lists (plan 22.2-25).** A pack's `invented.yml` may list ordinary words for that pack only. Lantern Row lists 35: the calendar words January, March, April, Monday, Tuesday, Friday, Saturday, Sunday, Fridays and Saturdays, and 25 sentence or heading words (Smoke, Two, That, Fair, My, You're, Quarterly, All, Tomatoes, Both, Book, Cost, Getting, Landing, Block, Bikes, Gas, Internet, Expected, Tradespeople, Joining, Read, Sharing, Where, You). `Block` is the word gap 2 uses as its example of a real-looking name. These words are exempt anywhere in that pack, which widens the calendar-word rule from plan 24's fix round 2. The list is guarded: no duplicates, no multi-word entries, and no word of an inventoried name. Fix: once gap 1 adds context-aware exemptions, remove the per-pack lists.

## LOW

- Failure messages of the name scan print the extracted names (for example in `22.2-24-fix2-f6-green3.log`). Print the file, field or line and the run's position instead. Synthetic fixture text also appears in mutation logs.

## Why this waits

None of these lets a real name into today's content: every name in the smoke pack and the how-to pages is in a reviewed inventory, and the scan found no real one. Plans 25 and 26 add their packs' inventories. They weaken the guard for content written later.
