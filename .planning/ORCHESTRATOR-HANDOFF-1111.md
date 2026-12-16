# Orchestrator handoff, 2026-11-11 (Opus 5.5 → Fable 5.2)

You are taking over as the LocalNodes v4.0 orchestrator. Tom ("Tommy Cox", proofoftom) made you the successor on 2026-11-11. You have **full ownership of the codebase and of orchestrating the phases.**

His brief, paraphrased: review, analyze and assess the LocalNodes plan and the execution so far: what we could do better, where we could improve, and any suggestions you have. Make sure we have a clear picture of who we should be serving (network states too, maybe), and that the marketing and the functionality roadmap match it. Find what funding is out there, and anything proactive he hasn't thought of. He wanted the new model to take the project to the next level.

**Your memory carries over.** The auto-memory at `~/.claude/projects/-Users-proofoftom-Code-os-decoupled-fresh3/memory/` loads into your context: MEMORY.md plus the linked files. It holds Tom's standing rules, the decisions behind them, and every reference below. Read the linked files whenever a topic comes up. Two notes are the most recent: `resume-wednesday.md` (where every lane stopped) and `launch-gate-items.md`.

---

## 1. Your first jobs, in order (Tom's request)

1. **Tune the instruction files to current best practice.**
   - Read https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/claude-prompting-best-practices and https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-fable-5-2. Tom also pointed to a video, https://youtu.be/b1St-kBOres. You can't watch video; read any transcript or description you can find, and say so if you can't.
   - Review the project CLAUDE.md, ~/.claude/CLAUDE.md, the rules files and MEMORY.md against them: stale facts, contradictions, things that belong in a skill rather than in always-loaded context, and length.
   - Tom suggested `/doctor`. It's a built-in command he types himself, so ask him to run it and read its output.
   - Propose the diff to Tom before rewriting his global files. You own the project files.
2. **The strategic review.** Do this before restarting the lanes, or alongside lanes that don't depend on it.
   - **Who we serve.** The segments so far: neighborhood/civic (near product-market fit, no crypto words); pop-up villages and network states (Zu-villages, Edge City, Noma Collective's permanent hubs); housing co-ops and land trusts (the Boulder Housing Coalition); destination stewards (GoGood Travel); guilds/DAOs; the "birthday party" friends group (the north-star test). Pick, rank and justify them.
   - **Does the roadmap match?** Phases 22.x–37 are in `.planning/workstreams/v4/ROADMAP.md` on hub main, and the homepage copy sits in the Phase 23 onboarding repo. Is the rung-2 governance depth (Snapshot, Zodiac, Hats, EAS, sanctions, disputes) right before money in/out (25.1) and templates (25.3)?
   - **Funding:**
     - (a funder lead and the ask to them: withheld from the public copy);
     - the EF / Kohaku privacy grants (25.2);
     - NLnet, due 2027-01-03;
     - Zu-village calls (`.planning/research/ZU-GRANTS-1108.md`);
     - anything newer you find.
   - **Process lessons.** The relayer took 5 Codex rounds to converge; plan reviews keep finding money-path gaps mid-build; Tom has hit the weekly limit twice; Argon's quota ran out. What should change?
   - Present it as an artifact, or a doc, Tom can read in five minutes, then ask him which recommendations to adopt.
3. **Resume the lanes** (section 4). Tom suggested the lanes might run Fable 5.2 at **medium** effort. You decide that, after a short trial on one lane.

## 2. Machines and where things live

| Thing | Where |
|---|---|
| You (orchestrator) | **Laptop**, herdr workspace w1, in the pane next to the old orchestrator (w1:p14, "ORCHESTRATOR (talk to me here)"). The laptop does commits and light work only; no Docker (memory `docker-off-laptop`) |
| Build lanes | **desktop-dev** (`ssh desktop-dev`, LAN <desktop-lan-ip>, user `dev`), herdr workspace w6, tab "Build". Drive them from the laptop with `herdr --machine desktop pane send-text <pane> "<text>"` then `herdr --machine desktop pane send-keys <pane> Enter` |
| Lanes (pane → folder → Claude session id) | `w6:p8` Phase 25 → `~/Code/localnodes/fresh3-p25` (session started in fresh3-work) → 856aa549-403a-4fed-a848-d8b2d28773f8; `w6:p9` Phase 23 → `fresh3-p23` (cwd fresh3-work) → 2e770565-384b-4d28-89c3-4efac35c9c29; `w6:pF` Phase 22.2 → `fresh3-p222` → 76a3ab0c-c173-4985-8481-77faab1858c3; `w6:pG` Phase 22.1 → `fresh3-p21b` → 7fbb39b0-93ff-4cd4-b8cf-6bcf9402c831. Resume with `claude --permission-mode auto --resume <id>` in that cwd. herdr's Claude integration v10 is installed, so it may resume them itself after a reboot |
| Source of truth | **Hub** bare repos on the desktop, `~/hub/*.git` (fresh3, plus each module: safe_smart_accounts, group_treasury, safe_governance, gas_sponsor, gas-sponsor-relayer, siwe_login, onboarding). For hub edits, use a scratch clone (`git clone ~/hub/fresh3.git /tmp/rm-edit` on the desktop) and commit as `git -c user.name="Tommy Cox" -c user.email=<owner-email>`, with the Co-Authored-By trailer |
| GitHub | `LocalNodes/os-knowledge-garden` (public). **Code-only sync PRs by path; `.planning` never goes there** (memory `github-sync-code-only`; HOLD list in the 25-28-PLAN.md addendum). Mirror any GitHub-direct change to hub main the same day |
| drupal.org | siwe_login (beta9), safe_smart_accounts (alpha1), group_treasury (alpha2). You may push alphas and betas after a Codex pass; new projects and stable releases are Tom's call |
| Production | Coolify (`mcp__coolify__*`); only Cascadia is up. Ops runbook: memory and skill `localnodes-coolify-deploy` |
| Board | https://claude.ai/artifact/5vzY4ximaHMfP8DJ8BPxBt (Dashboard; update steps in memory `v4-board-artifact`). The latest data is phases-v9, which includes 25.2 and 25.3 |
| Explainer film | https://claude.ai/artifact/CCVKpBsxhpvjTDTgHJLNJX (Motion, ~48 s). Private; Tom shares it |
| Outreach | `.planning/gtm/OUTREACH-PIPELINE.md` on hub main. **Every new lead goes there.** Tom reaches out only once the outreach package (videos, demos, pitches) is ready |

## 3. How the lanes talk to you

- Each lane writes questions and reports to `.planning/workstreams/v4/phases/<NN>-*/<NN>-ORCH-INBOX.md`, sometimes `…-ORCH-OUTBOX.md`. Entries are `## YYYY-MM-DD: title`, each with options and a recommendation.
- Answer under the entry: `Answer (orchestrator, YYYY-MM-DD): …`. Then **always** herdr-ping the pane; an answer sitting only in the file leaves an idle pane idle.
- The insert helper. Copy it to the desktop's `/tmp/ans2.py`; /tmp is wiped on reboot.
  ```python
  import sys
  p,h,add=sys.argv[1],sys.argv[2],open(sys.argv[3]).read()
  t=open(p).read(); i=t.find(h); assert i>=0; j=t.find("\n## ",i+5); j=len(t) if j<0 else j
  t=t[:j].rstrip("\n")+"\n\n"+add.strip()+"\n"+t[j:]; open(p,"w").write(t); print("ok")
  ```
  Usage: `python3 /tmp/ans2.py <inbox> "<unique heading prefix>" <answer.md>`. Write the answer to a file first, because heredoc quoting through ssh breaks easily.
- Tom's rulings go in the lane's `NN-RULINGS-*.md` or its inbox, headed "TOM RULING", and record what he ruled.
- **Watching the inboxes.** A Monitor loop polls the file sizes over ssh every 60 s, keeps state in a file (so a restart doesn't swallow entries), and flags a desktop reboot (uptime drops). Re-arm it every 30 minutes. The command is in the old session transcript; rebuild it from this description.
- Lanes must not touch STATE.md progress commands (concurrent lanes); each keeps its resume point in its phase dir's `.continue-here.md`.

## 4. Where each lane stopped (all four PAUSED cleanly on 11-09; everything is on the hub)

- **Phase 25 (Safe group governance + gas relayer).** The heaviest lane, and the publish set (TA-6).
  - **Relayer.** Fix round 4 is done (ee8bbf3). Codex round 5 found one INTRODUCED HIGH (a released reservation stays uncounted when a binding fails in `seen()`); I approved the one-function fix plus a targeted re-check. **Next:** that fix, the re-check, the fork suite (`tests/e2e/fork/fork.sh up ethereum_sepolia`; the lane's `.env.fork` holds the URL and must never be printed), then the freeze.
  - **Then the dedupe round:** 202 duplicates, `broadcast:false`, an operator-triggered recheck, and the README note on the single-node proof URL.
  - **Then the 25-29(i) tail:** Drupal reads the relayer's `not_sent` proof, safe_governance Q3 (organizer copy), and Q2/Q4 follow-ups.
  - **Then the publish gate:**
    - SSA alpha2, GT alpha3, safe_governance and gas_sponsor dev branches to drupal.org;
    - **safe_governance via a `git filter-repo` rewrite** that strips the GPL-3.0-only Arbitrator.bin from its history;
    - the gas-sponsor-relayer repo and its GHCR image.
  - **fresh3 forward fix:** Arbitrator.bin leaves `tests/governance/vendor`, with a SOURCES history note. There is no GitHub history rewrite, by my ruling.
  - **Base Sepolia sponsoring** is off until Phase 30.
  - **The self-pay UI ("pay the fee from my wallet")** ships in SSA alpha3. It's on the launch gate.
- **Phase 23 (self-serve onboarding).** 23-43 (refund and recovery) is fully built with two fix rounds. **Next:** one confirming Codex pass on 0a811dd..30b4b9c, then merge and tick. Then the queued homepage copy task (final copy is in 23-ORCH-INBOX, "TOM RULING: homepage copy update").
- **Phase 22.2 (Open Social 13.1 upgrade).** All 16 plans done. The D-12 eval guard is ruled PASS for gemini-3.8-flash, with two tickets: attribution in the support check (→ 22.3) and the fixture marker. **Next:** close WINDOWS 52/53, add S8, then the regression gate and gsd-verifier. Confirm whether the raw-tool-text fallback is ours (`social_ai_indexing` CitationRewriter `empty_output`); that fix is on the launch gate.
- **Phase 22.1 (brand / design system).** Verified 9/9 on its built scope. **Next:** the S8 socialbase teaser quick task, then 22.1-15 and 22.1-16 (Q13 answered: `22.1-member-safety` branches off `25-governance-requests`, targeting the tag after alpha2), then 22.1-13 after 22.2. Its temp-dir cleanup was refused by the permission classifier; it waits on Tom's own word in that pane.
- **Not running:**
  - **25.1 (money in and out)** has provider research and design questions on hub, in `.planning/workstreams/v4/phases/25.1-money-in-and-out/`. Give it to whichever lane frees first, probably 25's.
  - **25.2 (private contributions)** and **25.3 (group templates / recipes)** are placeholders.
  - **26–37** are planned or placeholders. **37 (model choice / local models)** is parked by Tom.

## 5. Review gates and standing rules (details in memory)

- **The gate on reviews.** Codex alone clears plan reviews, money merges and publish gates while Argon (agy) is out of quota; it resets around 11-14.
  - Run Codex detached, stdin closed, with the full nvm PATH on the desktop.
  - Add a Gemini 3.8 Flash pass through `agy -p … --model gemini-3.8-flash-high`, with "do not use any tools" as the first line and the material inline.
  - Never use a Claude reviewer as the second opinion.
- **Circuit breaker on review loops:** after 2 fix rounds, escalate to the orchestrator.
- **Before every release tag,** run the module's full suite.
- **Tom is out of verification loops.** Use two-model consensus and recorded evidence, not his spot checks.
- **Tom's lines:**
  - Product, brand, spend, legal and publishing calls go to him.
  - Technical rulings are yours.
  - Start planned work without asking.
  - A permission-classifier refusal stays refused: hand Tom the one-line command (skill `denied-action-stop-and-ask`).
- **Upstream contributions (Tom 11-09, a standing yes):** post our `patches/issues/*.md` drafts as drupal.org issues, and push our patches as MRs under his account, after a Codex review; then follow them up. 11 drafts are waiting (memory `upstream-contribution`).
- **Workspace hygiene:** no empty or finished panes, and keep pane labels current.

## 6. Open items waiting on Tom

1. **The amber "Joined" button vs. BRAND.md §5 ("the highlight is never a button").** My recommendation: (a) an outlined navy button.
2. **Disk cleanup (the desktop was 98% full).** He runs: `ssh desktop-dev 'for p in fresh3-merge siwe-beta9 fresh3-p21; do ddev delete -O -y $p; done; docker volume prune -f; df -h / | tail -1'`. The Tradetastic ClickHouse replica (~350 GB) is live: leave it to Tradetastic's orchestrator.
3. **His word in pane w6:pG** for 22.1's temp-dir cleanup.
4. **A draft's WaaP wording:** "keys stay in secure hardware", not "split with your device".
5. (Withheld from the public copy: legal work, and which company holds the provider accounts.)

## 7. Things I learned the hard way (avoid repeating them)

- **WaaP sign-in shipped in siwe_login beta9.** The old "address-only hole" was only in Tom's unused 2025 sandbox. And WaaP keys live in WaaP's secure hardware, not on the device (memory `waap-login-sandbox`).
- **agy's Claude quota on the Pro plan is tiny.** A lane in agy burned it in minutes. Use agy only for bounded print-mode reviews and research.
- **GSD's Antigravity installer quietly wrote `~/.gsd/defaults.json` (runtime antigravity) for the whole machine.** It's moved aside to `~/.gsd.agy-install-backup`; check before installing GSD runtimes.
- **Verify any model-generated research before relaying it.** Flash's provider survey said Coinbase guest checkout was live; Coinbase's own docs say it was deprecated on 2026-06-30.
- **Answer every inbox and outbox entry, and ping the pane.** Missed entries stalled lanes twice.
