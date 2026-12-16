# Job card template

One page per task. The lead writes it, the builder works from it, the outside reader checks against it. This replaces the GSD plan steps from 2026-11-20; the roadmap and phase files stay as plain files.

Copy the block below, fill every line, delete nothing. "None" with a reason is a valid answer; a blank is not.

```
# Job card: <short name>

Roadmap item:      <phase or todo this closes>
Size:              small fix | feature | money, privacy or sign-in
Builder:           <agent>, worktree <name>, site <DDEV project name unique to the worktree, or "no site needed">
Outside reader:    <agent from a different provider than the builder>

## What was already decided and designed here
Required. A card without this section is not dispatched.
List the rulings and design files that apply: rows of `.planning/RULINGS-REGISTER.md`, the owner's answers (`*TOM-ANSWERS*`), CONTEXT and UI-SPEC files, and approved canvases and mockups, each by file and line. If there are none, write "searched, none found", with the search terms.
The builder builds to these. The outside reader gets them and answers: does this match what was ruled and designed, and where does it fall short of the design's care (empty states, wording, the gentle path)? A shortfall against an approved design is a finding, not polish for later.
Until the register exists, the card writer searches hub `.planning` by hand and cites what they found.

## What the person sees
For any change a visitor or member can see: what they should experience afterwards, in two or three plain sentences. Name the option that was rejected and why.
New screen or changed flow: mockup link, and the owner's OK on it.
A mockup of an existing screen starts from the real screen as it renders today (a fresh install of hub main, signed out, at desktop and phone width) and marks only what would change, with a "New" badge. Nothing else moves. A new page says plainly at its top that it is new. The mockup opens with a three-line "what is new here" list.
Not visible to anyone: say so.

## Assumptions pass (feature cards only)
Required for anything a member or visitor will see, or that touches money, privacy or setup. Not needed for fixes, reads or cleanups.

Before the build, a reader who is not the builder lists every assumption and gray area the card rests on:
- who can do it;
- what a first-time person sees;
- empty and error states;
- what happens on the second use;
- how it meets the other features;
- what it leaves out.

Each item gets the answer the register or an approved design already gives, or "not decided". The pass is one round, about 15 minutes of a reader.

The lead answers each "not decided" and records why. Look, flow and the owner's non-delegable list go to the owner as one batched mockup or question, never one at a time.

The answers go in a CONTEXT file beside the card, D-numbered like the old phase CONTEXT.md, committed to hub `.planning/cards/<card>-CONTEXT.md` so the next card finds them. The builder builds to it, and the outside reader checks against it.
Context file: <path>

## Research
Required for: money, privacy or sign-in work; a module or outside service we have not worked in; any visible change.
Note at: <path>. It says how the thing works today, the options, the one chosen and why, and what could go wrong.
Skipped because: <one line, only for a small fix in code the lane already knows>.

## The change
What to build, where (files or modules), and what must not change.
Config goes in module install config, never in update hooks, the entrypoint, or a config import.

## Done means
The checks that prove it, each one a command or a page to look at, with the expected result.
For a visible change: the same check signed out and signed in.

## Threat check
Required for money, privacy or sign-in work: who could misuse this, what stops them, and the test that proves it.
Otherwise: "not required".

## Build rules
1. One commit per task. Stop and ask the lead before any change to the design on this card.
2. Rerun the earlier tests for the area before calling it done, and report the result as printed.
3. Reuse first: read the affected code and its callers before changing anything. Reuse what exists and stock Open Social or Drupal features. Add no speculative layers. Write a small test for real logic.
4. No new install-time code that changes another module's config when a config file can carry it.

## After the build
- One outside read. One fix round. Anything below HIGH that is left becomes a todo. The reader also answers: did this change add a layer, or duplicate something that already exists?
- The lead updates the roadmap's progress line when the change is on the hub.
- Count for the daily report: did a feature become visible on a demo site.
```

## The six rules, and who decides what

1. **One commit per task; stop on a design change.**
2. **Rerun earlier tests before done.**
3. **Threat check** on money, privacy and sign-in work.
4. **The lead keeps the roadmap's progress current.**
5. **Say what the person sees**, and name the rejected option, for every visible change.
6. **Research is a sized step**: required for the cases listed, skipped only with a reason, and the lead reads the note before starting the builder.
7. **Reuse first** (on trial for a week of cards from 2026-11-20, then we check whether diffs got smaller): read the code and its callers first, reuse what exists and stock features, add no speculative layers, and write a small test for real logic. No new install-time code that changes another module's config when a config file can carry it.

Who decides:

- **The owner:** the look and flow of screens, by reviewing a mockup before the build. Also the short list that cannot be delegated: spending, real money, stable releases, new public projects, wording of public promises, legal, credentials.
- **The lead:** everything else, using the standing rules (privacy first, gentle defaults, the home page shows the launched product, pilot grade before launch grade). A choice no rule covers is decided by the lead, written on the card with the reason, and listed in the daily report so the owner can overrule it afterwards.
