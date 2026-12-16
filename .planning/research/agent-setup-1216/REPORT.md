# Agent setup for LocalNodes: one instruction file, one skills folder, and a Codex review of money changes

Research for the orchestrator, 2026-12-16. A subagent ran it; the orchestrator saved it here. Nothing in the repo was changed. The tests ran in scratch folders on the laptop with Codex CLI 0.174.0, agy 1.5.28 and Claude Code 2.1.340.

## Recommendation

1. **One instruction file.** Make a plain root `AGENTS.md` the one instruction file: today's `CLAUDE.md` text plus the money-review rule, with no imports, under 24 KB. Cut `CLAUDE.md` to the single line `@AGENTS.md`. Codex, Antigravity and Infinitary read `AGENTS.md` and not `CLAUDE.md`. Claude Code's cloud threads are only documented to read `CLAUDE.md`, and they expand that import.
2. **One skills folder.** Keep the skills in `.claude/skills/` and commit one symlink, `.agents/skills -> ../.claude/skills`. In today's tests, Codex 0.174 found all nine real skills through it. agy 1.5.28 found eight; the ninth, `impeccable`, also sits in `~/.agents/skills`. Claude Code and its cloud threads read `.claude/skills/` directly. Infinitary reads both folders and keeps the first copy.
3. **The Codex review:**
   - For Claude Code, use a small repo skill that runs Codex's built-in `codex exec review`, read-only, from a Remote Control local thread on desktop-dev. Tested today: it took 15 seconds, printed `provider: openai` and caught a planted bug.
   - Inside Infinitary, use its own Careful review, with a standing direction to wait for a Codex model.
   - Skip openai/codex-plugin-cc: no commit since 2026-07-08, 306 open issues, and open bugs with newer Codex.
   - Keep Council optional, because it falls back to a fresh Claude when no other tool answers.
4. **Money tasks run in local threads.** Cloud threads cannot run this review as set up today: no Codex program, no ChatGPT sign-in, and repo hooks don't run there. Every path must also record and check which provider reviewed. Infinitary keeps the review on the builder's own provider when the other provider's allowance is at or below 10%.

## Question 1: Which instruction files each tool reads

| Tool (version, date checked) | What it reads | Reads `CLAUDE.md`? | Notes |
|---|---|---|---|
| Claude Code CLI (2.1.340) | `CLAUDE.md`, `.claude/CLAUDE.md` and `CLAUDE.local.md` from the cwd up, plus `.claude/rules/`. From v2.1.277 it reads `AGENTS.md` too, but in the default mode only when no `CLAUDE.md` exists. | Yes | `@path` imports, at most 4 hops. Edit and Write refuse to write through a symlinked `CLAUDE.md`. The docs prefer the `@AGENTS.md` import over a symlink when anyone uses Windows. |
| Projects cloud threads | `CLAUDE.md`, `.claude/CLAUDE.md` and `.claude/rules/` at each repo root, plus project instructions and memory. `.mcp.json` is not loaded; the hooks, permissions and `env` in `.claude/settings.json` are not applied. | Yes (`AGENTS.md` is not mentioned) | |
| Projects local threads (Remote Control) | The machine's Claude Code, v2.1.302 or later, with its tools, MCP servers, hooks and permissions | Yes | |
| Codex CLI (0.174; 0.178 out 12-15) | `AGENTS.override.md` or `AGENTS.md`, from the git root to the cwd, plus the global ones | **No** (tested) | Combined limit 32 KiB; no includes |
| agy (1.5.28; changelog to 1.5.32) | `GEMINI.md` and `AGENTS.md` from the cwd to the repo root, plus `.agents/rules/*.md` | **No** (tested) | Truncates rule files at 24,000 bytes. Always-on rules share a 20,000-token budget. |
| Gemini CLI (not installed) | `GEMINI.md`; `AGENTS.md` only if `context.fileName` names it | No | |
| Infinitary (v0.8.20-alpha.207) | The root `AGENTS.md`, else `CLAUDE.md` | Only without `AGENTS.md` | Root only; keep the file import-free |

Two rules follow. Never put imports in `AGENTS.md`, because each tool's include syntax differs or doesn't exist. Keep it under 24 KB; today's `CLAUDE.md` is 10,027 bytes. Keep the desktop checkout inside the WSL filesystem so symlinks survive.

## Question 2: Skills

| Tool | Where it finds project skills | Tested today |
|---|---|---|
| Claude Code CLI | `.claude/skills/<name>/SKILL.md`, from the cwd up | Not run. The real files stay in this folder. |
| Cloud threads | `.claude/` skills, agents and commands of each repo, plus account skills and plugins; not `~/.claude/skills` | — |
| Codex 0.174 | `.agents/skills`, from the cwd up to the root; follows symlinks | All nine real skills found through a root link. `.claude/skills` alone: not found. |
| agy 1.5.28 | `.agents/skills/*/SKILL.md` (or `skills.json` entries); `~/.agents/skills` | A root link works. With the real skills, 8 of 9 were listed (`impeccable` is probably a name clash). `.claude/skills` alone: not found. |
| Gemini CLI | `.gemini/skills/` or `.agents/skills/` | Not installed |
| Infinitary | `.claude/skills`, then `.agents/skills`; the first copy of a name wins | Read from the source |

All of them use the Agent Skills format (agentskills.io): `name`, which must match the folder, and `description`. Claude-only fields are ignored by Codex and loaded by agy. They are rejected only by claude.ai skill uploads.

**Audit of the nine tracked skills:**
- Every name matches its folder.
- `ui-ux-pro-max/SKILL.md` is 55 KB.
- `impeccable/scripts/bin/` is gitignored, so it is missing from fresh clones and cloud threads.
- `localnodes-coolify-deploy` builds on `coolify-docker-compose`, which exists only in `~/.claude/skills`.
- Codex will list `impeccable` twice.
- The laptop's `~/.agents/skills` holds a September copy of the old claudex-loop skills, which Codex and agy load.

**Layout:** keep the real files in `.claude/skills/` and add the `.agents/skills` symlink. If agy ever stops following it, use `.agents/skills.json` with `{"entries":[{"path":".claude/skills"}]}` (tested).

## Question 3: A Codex review of money changes

| Option | Maturity (12-16) | Verdict |
|---|---|---|
| openai/codex-plugin-cc v1.0.6 | Last commit 07-08; 306 open issues, 255 open PRs | Skip. Open bugs: a stale broker after a Codex upgrade (#863), a 900 s hang when signed out (#867), the gate skipping real changes (#856), symlinked files from outside the repo inlined (#828), and Windows env-file growth. It has been idle through Codex 0.159 to 0.178. |
| chaseai-yt/claudex-loop "Council" v3.0.0 | Released 12-15, active; 5 open issues | Optional. Read-only rounds and a SHA-256 of the plan. But it falls back to a fresh copy of the same tool when no other answers, its default order is Gemini, Codex, Claude (pin `reviewer=codex`), and it refuses repos with `.codex/config.toml`. |
| Bare `codex exec review` in a repo skill | Built into Codex 0.174 | **Recommended for Claude Code.** Tested: `codex exec review --base main --ephemeral --ignore-user-config -c sandbox_mode='"read-only"' -m gpt-6.2-sol -o <absolute path> </dev/null` exited 0 after 15 s, with `provider: openai`, and reported the planted removal of an amount check as P1. `-o` needs a normalised path. |
| Infinitary Careful review | Several releases a day; 931 open issues | **Use it inside Infinitary.** The provider is a preference, not a pin. A standing direction should say to wait for gpt-6.2-sol on money changes. The verdict is a typed record. |
| pal-mcp-server | MCP only | Not evaluated; cloud threads don't load `.mcp.json` |

**Cloud threads would need all of the following (untested):**
- a setup script that installs `@openai/codex`;
- `api.openai.com` allowed;
- a key, held as a network secret.

Don't copy ChatGPT's `auth.json` into a shared environment.

## Changes proposed (none made). Make them in one commit with a Codex review, because it carries the money rule.

1. **`AGENTS.md`** (new, about 11 KB, no `@` lines) contains all of today's `CLAUDE.md` text, plus two new sections:
   - **"Changes that move money"** lists the money paths: `localnodes_web3`, `localnodes_consensus`, `contracts/`, the fund, provisioning and funds-on workflows, the web3 check in the entrypoint, and the versions and patches of siwe_login, safe_smart_accounts, group_treasury, safe_governance and gas_sponsor. Confirm the list on hub main. It also states the rule: a Codex or Gemini review, never Claude alone, recorded with the reviewer's model, provider and commits; if no other provider can review, the change waits. Match the wording to the current rulings.
   - **"Agent files"** says to edit `AGENTS.md`; that skills live in `.claude/skills`, with `.agents/skills` linking to them; to use spec frontmatter and keep each `SKILL.md` under 24 KB; and never to put imports in `AGENTS.md`.
2. **`CLAUDE.md`** becomes the line `@AGENTS.md`. It is a real file, not a symlink.
3. **`.agents/skills`** is a symlink to `../.claude/skills`.
4. **`.claude/skills/cross-provider-review/SKILL.md`**, steps in order:
   1. Preflight with `codex --version` and `codex login status`. If either fails, report "Cross-provider review NOT done" and never substitute Claude.
   2. Run the tested command on the full range.
   3. Run a second pass in a fresh session.
   4. In later rounds, review only the fix commits.
   5. Record the version, provider, model, SHAs and verdict in the PR body.
   6. Publish with no open HIGH; anything below HIGH becomes a todo.
   7. Use the agy High model when Codex is out.
   8. Cloud threads can't run this skill: ask for a local thread.
5. **Optional:** `.infinitary/settings.json` with `"rigor": "reviewed"`, only if every task in this repo should be Careful.
6. **Left out on purpose:**
   - `GEMINI.md`: agy reads `AGENTS.md`.
   - `.gemini/settings.json`: Gemini CLI is not used.
   - `.codex/config.toml`: Council refuses repos that have one.
7. **Hygiene:**
   - Move the tables in `ui-ux-pro-max` to `references/`.
   - Bring `coolify-docker-compose` into the repo, or drop the dependency on it.

**Outside the repo:**
- **Projects instructions:** "Money-touching tasks run as a local thread on desktop-dev; see AGENTS.md."
- **Infinitary standing direction:** "review my changes with gpt-6.2-sol; for changes that move money, wait for it rather than another model."
- **The five module repos under `repos/`:** each needs its own short `AGENTS.md`.
- **The laptop's `~/.agents/skills`:** update or remove the September claudex-loop skills.

## Not verified

- Whether cloud threads read `AGENTS.md` natively (the import covers it either way).
- Symlinks in cloud threads or Gemini CLI.
- Whether Claude Code reads `.agents/skills`.
- agy's 8 of 9 (the `impeccable` clash is the likely cause).
- agy with a skill over 24 KB.
- Windows-native clones.
- The versions on desktop-dev.
- `codex` in a cloud thread.
- codex-plugin-cc in cloud threads.
- Council and Infinitary in a live run.
- The money path list against hub main.

## Sources (read 2026-12-16)

- **Claude Code docs** (code.claude.com/docs/en/): memory, skills, claude-projects, claude-code-on-the-web, cloud-environments.
- **Codex docs:** learn.chatgpt.com, the agents-md, build-skills and auth pages.
- **Codex source:** openai/codex, `codex-rs/skills/src/parser.rs` and `codex-rs/ext/skills/src/loader/discovery.rs`.
- **agy:** its bundled `agy-customizations` docs and its changelog.
- **Gemini CLI:** `docs/cli/gemini-md.md` and `docs/cli/skills.md`.
- **Agent Skills spec:** agentskills.io.
- **GitHub via `gh api`:** openai/codex-plugin-cc, chaseai-yt/claudex-loop, and infinitary-labs/infinitary-apps (`docs/delivery-rigor.md`, `docs/routing.md`, `src/core/session/projectResources.ts`).
- **Scratch tests:** the session scratchpad's `skilltest/`, `realskills/` and `reviewtest/`.
