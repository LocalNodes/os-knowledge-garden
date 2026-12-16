# Process review, 28 November: how should this software factory be run?

You are an outside adviser. Read only; change nothing. Answer in plain words, at most 900 words, in the output format at the end. Be blunt, and disagree with the owner or with the current lead where you think they are wrong.

## The product
LocalNodes: a Drupal / Open Social distribution for local communities, with an optional web3 stack (sign-in with a wallet, Safe group funds, group decisions and votes, a fee service so members never pay gas), a document library with cited AI answers, events, and self-serve sign-up for new community sites. Pre-launch; every site is throwaway. End goal, as the owner puts it: a cosmo-local, federated knowledge and decision network and economy. First pilot: a local blockchain meetup group. Target: Boulder locals have it by mid-February 2027.

## How the work runs today
- One owner (solo founder, technical). He wants to be in the loop for look and flow, money, legal, outreach, and little else.
- A "laptop lead" (Claude) relays between the owner and a "chief" (Claude) on a desktop machine. The chief runs 5 to 8 lanes in Orca (git worktrees, one agent chat each): accounts, fund, voting, events, decisions, site manager, design, video.
- Roadmap and phases are kept in GSD (get-shit-done 1.23): discuss, plan, execute, verify per phase, in `.planning/workstreams/v4/`. In practice lanes drifted to hand-written "job cards" outside GSD (40 written in one day). GSD blockers found: the workstream has no settings file, lane worktrees lack a GSD install, module-repository work has no GSD steps, a secret-read guard hook refuses GSD's verify step, releases and one-off runs have no GSD shape. See `../WORKTREES-AND-GSD-1128.md`.
- Review gate before anything public: an outside model (Codex) reads twice plus green tests; no open HIGH finding. Money code gets stricter rules. Review rounds have run to 4 or more on single fixes.
- The owner gets a "brief" of short videos and design canvases every day or two, and answers by voice.

## Three days of output (25 to 28 November)
- 16 plans built across 4 phases; 8 new phases written; 2 public releases (a fee service image, one small site update on six demo sites).
- 58 worktrees and 33 chats left open; about 3,700 review and log files.
- About three quarters of the weekly Claude allowance used in under half the week. The lead spent much of it answering the chief message by message.
- Built but in no release because the owner has not looked at the screens: proposals feed, newsletter, commons fund, sign-in order, site manager's jobs. One account-module message fix went three review rounds and was stopped with 3 HIGH findings open.
- Roadmap surfaces not started at all: real money in and out, federation between sites, attestations, sanctions and conflict resolution, connecting an existing DAO, treasury-aware assistant, self-hosting with local AI, JSON:API and agent access (MCP).

## What the owner said today (paraphrased)
- He said it seems the work is being really thorough, but that many surfaces of the roadmap have not even been touched, and the team keeps falling into rabbit holes wherever it starts digging.
- He wants a fast first round that makes all the features complete, then a second pass to tighten the details, filing gaps as issues with priorities and clusters along the way, because the lead forgets to circle back. He wants a prototype as soon as possible.
- The prototype should still aim at the best UI/UX, stay consistent with Open Social (he inherits and contributes back to its interfaces), and be a base for slicker interfaces later (an AI project-manager for groups).
- He asks whether a Claude "Project" (https://code.claude.com/docs/en/claude-projects) or ChatGPT "dots" (https://learn.chatgpt.com/docs/dots) should oversee a few parallel leads that each drive GSD lanes, replacing one overloaded chief and the lead as long-running relayer; whether to use gsd-autonomous or keep phases interactively driven by a parent agent; and whether a council of the best model from each provider should advise.
- He likes the order of research, then plan, then showing him first, and says it translated badly into the app.
- He asks how to give the factory an ontology of the project's vision so builds stay cohesive, lean on and contribute back to open source, and stop going down a tunnel instead of exploring the wider vision.

## Questions
1. Is a breadth-first prototype pass (every roadmap surface thin, on test networks, gaps filed as issues) right here? What must NOT be thinned (money paths, privacy, sign-in)? What review gate fits a prototype pass?
2. Structure: one chief with 8 lanes, or 3 to 4 leads each owning a product area end to end, under a quiet overseer? What should the overseer be, and what reaches the owner, how often, in what form? If you can read the two URLs above, say what each tool would and would not give; if you cannot, say so and do not guess.
3. GSD: autonomous per phase, or interactive? Where should a person or lead check in (my guess: after plan, and after verify with screens)?
4. Where does the tracker for gaps live (GitHub issues with labels and milestones, GSD todos, both)? How to make circling back automatic.
5. The "ontology": what is the smallest set of documents (domain model, glossary, design principles, component sheet, decisions register) that every lane must load, and how to check builds against it cheaply.
6. Usage: the three biggest wastes you see above, and the fix for each.
7. One thing the owner is wrong about, and one thing the current lead is wrong about.

## Output format
`## Verdict` (5 lines), then `## Answers` numbered 1 to 7, then `## First week` (a day-by-day list, 7 lines at most).
