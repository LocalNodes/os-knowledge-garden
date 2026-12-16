## Verdict
You are running a bank-grade release factory on throwaway pre-launch sites, burning 75% of your quota on relay chatter and review theatre while shipping almost nothing.
The owner is right to stop digging rabbit holes, but speedrunning *every* roadmap surface before mid-February will yield broken demos and miss the Boulder pilot.
Ship the Boulder pilot end-to-end first (events, sign-in, docs/AI, testnet practice fund); park federation, sanctions, local AI, and real money until locals use it.
Kill the laptop-lead relay, cut 8 lanes to 3 leads, and purge the 58-worktree swamp before starting new work.
Fix GSD's setup bugs for site-repo features only; stop forcing releases, tests, and module repos through it.

## Answers

1. **Breadth-first pass, boundaries, and review gate.**
Disagree across the *whole* roadmap; agree across the *Boulder pilot*. With 11 weeks left, touching real money, federation, DAO links, sanctions, and MCP kills focus. Build the pilot thin on testnets first; stub future surfaces afterward.
Never thin: sign-in and private/former-member permissions, secrets/sandbox hygiene (an Orca token leaked into a chat transcript; `pw.txt` sits untracked), and real-money paths—keep real money out.
Prototype gate: green PHP+JS tests plus **one** Codex security/auth/data-loss pass. Max one fix round; file everything else as an issue and merge to staging.

2. **Structure, overseer, owner loop, and the two tools.**
Kill the laptop-lead relay and 8-lane chief. Run **3 product leads** owning areas end-to-end across site and module repos (Core/Events/UI, Wallet/Fund/Voting/Fee-service, Release/Infra/AI), one branch each. Skip the model council; save second models for rare architecture or security reviews.
Use a thin scheduled overseer to enforce WIP limits and send **one daily 10-minute brief**: staging URLs, 30-second clips, and ≤3 binary decisions with 24-hour defaults. Voice replies go straight to GitHub issues.
From official docs (via web search):
- **Claude Code Projects** provides a cloud coordinator spawning parallel cloud threads and PRs with shared memory, but burns Claude quota faster (with daily caps) and won't run local Linux Orca worktrees, Drupal/PHP stacks, or module clones.
- **ChatGPT Dots** provides an always-on cloud computer, cross-channel memory, and *one* macOS/Windows desktop link; it won't drive Linux Orca lanes or multiple machines (splitting cloud/local auth), though it can act as a non-Claude GitHub overseer.

3. **GSD mode and check-ins.**
Interactive at the edges, autonomous inside execution waves. Full `gsd-autonomous` is unsafe while GSD skips PHP tests, ignores load, and diffs 217 unrelated files. Cap phases at 3–5 plans.
Check in **after plan** with a UI/flow sketch (fixing "show me first") and **after verify** on live staging URLs. Keep GSD on site-repo features after fixing `v4/config.json` and `gsd-tools.cjs`; use checklists for releases, tests, and module repos.

4. **Gap tracker and automatic follow-through.**
**GitHub Issues only**—never dual trackers (GSD's requirements file froze Nov 3). Label by area/priority (`p0-pilot`, `p1-tighten`, `p2-vision`, `upstream-os`) under three milestones (`Boulder Pilot`, `Tighten Bolts`, `Post-Pilot Vision`).
Automate follow-through: CI blocks shortcuts/deferred findings lacking an issue link (`TODO(#123)`), and weekly planning pulls phases strictly from the active milestone's top issues.

5. **Ontology and cheap checking.**
Four tiny repo files (<2,500 tokens total) every lane loads: `GLOSSARY.md` (nouns, roles, labels), `VISION.md` (principles, pilot vs. stub scope, Open Social upstream-first policy), `UI-PATTERNS.md` (component sheet + 10 UX/mobile rules), and `DECISIONS.md` (settled owner choices).
Check cheaply with one fast-model PR diff check against those four files, flagging invented terms, Open Social duplication, or broken decisions.

6. **Three biggest wastes and fixes.**
- **Lead-to-chief relay:** Two Claudes messaging back and forth burned most of the quota. *Fix:* Delete the relay; leads post PRs and one daily brief.
- **Review loops and parked branches:** 3–4+ Codex rounds, 3,675 review files, and 100–290-commit unshipped branches. *Fix:* One-pass gate, merge to staging, review live URLs.
- **Sprawl and GSD workarounds:** 58 worktrees (33 GB), 33 dead chats, 40 job cards/day around missing `config.json`. *Fix:* 3-worktree cap, auto-delete on merge, fix config once.

7. **One thing each side is wrong about.**
- **Owner:** Believing you can speedrun the whole roadmap, keep top UX, add orchestrators/councils, and launch in Boulder in 11 weeks. Scope cuts—not meta-agents—deliver a prototype.
- **Current lead (and chief):** Treating throwaway sites like bank prod—hoarding 3,675 logs, parking 200-commit branches, asking permission to delete 32 merged worktrees—while leaving `config.json` broken and a ready phone-button fix unmerged as walks fail.

## First week
- **Day 1:** Freeze new phases, rotate the leaked Orca token, delete 32 merged worktrees, 11 pushed folders, and 33 dead chats (keep only `/tmp` review notes and unpushed module branches).
- **Day 2:** Add `v4/config.json`, fix `gsd-tools.cjs`, wrap PHP+JS tests in one runner, and merge the phone-button fix.
- **Day 3:** Write the 4 ontology files, move gaps/held work to GitHub Issues (`Boulder Pilot` vs. `Tighten Bolts`), and park non-pilot branches.
- **Day 4:** Retire the laptop-lead relay, assign 3 leads, and ship built pilot work (events, sign-in order, site manager jobs) to staging.
- **Day 5:** Send the first 10-minute brief with staging URLs and ≤3 binary decisions; log voice replies to GitHub issues.
- **Day 6:** Run 3 small pilot phases (3–5 plans) under the 1-pass gate with auto-deleted worktrees on merge.
- **Day 7:** Cut a Boulder-pilot demo to throwaway sites, verify Claude burn stays under 40%, and queue Week 2 from `Boulder Pilot` issues.
