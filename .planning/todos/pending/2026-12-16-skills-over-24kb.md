---
created: 2026-12-16
title: Skills over the 24 KB limit AGENTS.md sets (Antigravity cuts rule files at 24,000 bytes)
area: agent files
source: Codex (gpt-6.2-sol, OpenAI) read of bb3c0b6d8, 2026-12-16, a P3 (below HIGH, so a todo)
status: open
---

AGENTS.md says each `SKILL.md` stays under 24 KB, with long tables moved to a `references/` folder beside it. `.claude/skills/ui-ux-pro-max/SKILL.md` is about 55 KB, so Antigravity would read it cut off. Move its long tables into `.claude/skills/ui-ux-pro-max/references/` and link them from the SKILL.md, keeping its frontmatter. Check every other skill the same way (`wc -c .claude/skills/*/SKILL.md`).
