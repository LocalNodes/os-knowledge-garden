# Phase 21: root-pin allowance for the nested module clones

**What:** a per-dispatch change to GSD's sequential-mode root-pin guard (#4254). It allows commits inside exactly two gitignored nested git clones:
- `repos/safe_smart_accounts`
- `repos/group_treasury`

**Why:**
- With `workflow.use_worktrees=false`, GSD has the orchestrator compose a bound copy of the guard (`gsd-core/references/worktree-path-safety.md` step 0p) into every executor prompt.
- The stock guard accepts only the pinned fresh3 toplevel or a registered submodule. Phase 21's code homes are nested drupal.org clones, not submodules (Phase 19 D-01). Without the allowance, every module commit would halt with `root-mismatch`.

**Where it lives:**
- Only in the guard text the Phase 21 orchestrator pane embeds in each executor `Agent()` prompt.
- A byte-identical copy is kept in that session's scratchpad (`pin21.sh`) for executors to run.

**What it didn't touch:**
- No Claude Code hook, no `settings.json` / `settings.local.json`, and no GSD config key.
- The canonical template `.claude/gsd-core/references/worktree-path-safety.md` is unchanged (last modified 2026-10-28).
- Nothing here changes how any other phase's executors are guarded.

**Scope:**
- Phase 21 dispatches only.
- Both sides of each comparison are git-resolved (`git -C <clone> rev-parse --show-toplevel` == the executor's own toplevel).
- Every other checkout still fails closed. Tested on 2026-11-05:
  - fresh3, `repos/safe_smart_accounts` and `repos/group_treasury/src` exit 0
  - `repos/siwe_login` (owned by Phase 19) exits 1
  - `../os-knowledge-garden-secbump` exits 1

**Exact change** (bound stock guard → Phase 21 guard):

```diff
   SUPER_TL=$(git rev-parse --show-superproject-working-tree 2>/dev/null)
-  if [ "$SUPER_TL" != "$PINNED_TL" ]; then
+  # Phase 21 orchestrator allowance (build time): the two gitignored nested drupal.org clones
+  # are the plans' code homes. Allow exactly these two toplevels, compared git-vs-git; any other
+  # checkout (repos/siwe_login included: Phase 19 owns it) still fails closed.
+  NESTED_OK=''
+  for NESTED in "$PINNED_TL/repos/safe_smart_accounts" "$PINNED_TL/repos/group_treasury"; do
+    NESTED_TL=$(git -C "$NESTED" rev-parse --show-toplevel 2>/dev/null)
+    if [ -n "$NESTED_TL" ] && [ "$ACTUAL_ROOT" = "$NESTED_TL" ]; then NESTED_OK=1; fi
+  done
+  if [ "$SUPER_TL" != "$PINNED_TL" ] && [ -z "$NESTED_OK" ]; then
     PIN_STAGE=root-mismatch
```

`PINNED_ROOT` is bound to `/Users/proofoftom/Code/os-decoupled/fresh3`, as the stock contract requires.

Recorded 2026-11-05 at the orchestrator's request: a guard exception has to be visible and scoped.

## Rebind after the cutover to desktop-dev (2026-11-06)

**What changed:** `PINNED_ROOT` is now bound to `/home/dev/Code/localnodes/fresh3-work`. The old Mac path no longer exists.

**Why:** Tom moved all agent sessions to desktop-dev. The working repo there is `~/Code/localnodes/fresh3-work`.

**How it was rebuilt:**
- The laptop copy of `pin21.sh` lived in a laptop scratchpad and did not come over.
- The new copy was made from the stock guard in `.claude/gsd-core/references/worktree-path-safety.md` (step 0p). It applies the same allowance diff shown above, and changes only the `PINNED_ROOT` value.
- It lives in the desktop Phase 21 session's scratchpad as `pin21.sh` (sha256 `fd7daa46c3b0eaccfb6c2bcc5517f07d965ba49930dbc235725184e6ef14bee7`).

**Tested 2026-11-06 on desktop-dev:**
- fresh3-work, `repos/safe_smart_accounts` and `repos/group_treasury/src` exit 0.
- `repos/siwe_login` (owned by Phase 19) exits 1.
- `../fresh3-p21` (the test-runner lane) exits 1.

The scope is unchanged: Phase 21 dispatches only, the same two clones, and everything else still fails closed.
