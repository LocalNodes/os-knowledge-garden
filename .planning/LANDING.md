# Landing reconcile/v3: what each working checkout runs after pulling

This is for every working checkout of fresh3 that pulls hub main after reconcile/v3 lands: fresh3-work, the `fresh3-*` DDEV lanes and the site worktrees.

A fresh clone or an image build needs none of this. `composer install` there writes everything from the lock.

## Why a plain pull isn't enough

1. **Four contrib files become untracked (GitHub #47, patches-only).** Before, hub main tracked these copies:
   - `html/modules/contrib/ai/modules/ai_assistant_api/src/Service/AgentRunner.php`
   - `html/modules/contrib/ai/modules/ai_chatbot/src/Controller/DeepChatApi.php`
   - `html/modules/contrib/gemini_provider/definitions/api_defaults.yml`
   - `html/modules/contrib/gemini_provider/src/Plugin/AiProvider/GeminiProvider.php`

   The pull deletes them from your working tree. Composer still lists `drupal/ai` and `drupal/gemini_provider` as installed, so `composer install` alone doesn't put them back. The site then fails with `Class "\Drupal\ai_chatbot\Controller\DeepChatApi" does not exist`. Their content now comes from `patches/`.
2. **The lock moves.** Core goes from 10.6.3 to 10.6.20, Open Social from 13.0.0 to 13.0.2, drupal/ai from dev-1.3.x to 1.4.11, and siwe_login from 1.0.0-beta5 to beta8. Some patch files changed too, so composer-patches reinstalls and re-patches the patched packages.
3. **The siwe_login version changes,** so composer reinstalls `html/modules/contrib/siwe_login`. In a lane where that path is a symlink to `../../../repos/siwe_login`, the reinstall can replace the link with the drupal.org beta8 copy. safe_smart_accounts and group_treasury keep the same lock refs, but check all three links anyway.
4. **Update hooks.** Existing sites need the update hooks from core, Open Social and ai 1.4.11.

## Steps, run from the checkout's root after `git pull`

```bash
# 0. If Mutagen syncs this project, pause it, because composer extraction
#    races with the sync:
#    ~/.ddev/bin/mutagen sync pause --all

# 1. Remove the two packages whose tracked files were deleted, so that
#    composer installs them again.
rm -rf html/modules/contrib/ai html/modules/contrib/gemini_provider

# 2. Install from the lock. Run this as is: no update, no
#    --ignore-platform-req (the lock carries the ext-gmp shim).
ddev composer install

# 3. Lanes that run the module clones from repos/: put back any link
#    composer replaced. Skip this step if the checkout has no repos/
#    directory.
for m in siwe_login safe_smart_accounts group_treasury; do
  p=html/modules/contrib/$m
  if [ -d repos/$m ] && [ ! -L $p ]; then rm -rf $p && ln -s ../../../repos/$m $p; fi
  ls -ld $p
done

# 4. An existing site: run the database updates and rebuild the caches.
#    Never run config:import or drush deploy.
ddev drush updatedb -y && ddev drush cr
#    Or reinstall instead: lane sites are throwaway.

# 0b. If you paused Mutagen in step 0, resume it:
#     ~/.ddev/bin/mutagen sync resume --all
```

## Check that it worked

```bash
ls html/modules/contrib/ai/modules/ai_chatbot/src/Controller/DeepChatApi.php   # exists again
git status --porcelain html/modules/contrib                                     # empty
ddev drush status --field=drupal-version                                        # 10.6.20
```

## What else changes for lanes (no action needed)

- **Indexing:** `docker/entrypoint.sh` no longer runs 3 cron passes during install. `docker/worker-loop.sh` does the indexing (set `WORKER_ENABLED`, default true). This matters only to lanes that run the entrypoint. In plain DDEV, run `ddev drush cron` or `search-api:index` by hand, as before.
- **New install guards (#51/#52):** the entrypoint writes the state value `localnodes.install_complete` and resumes an unfinished install. A lane database left half-installed by the old entrypoint has no marker, so the new entrypoint treats it as unfinished and resumes it (updatedb, then the remaining steps). The entrypoint doesn't reinstall over it.
- **New compose variables:** `SAFE_RPC_URL_*`, `WAAP_ENVIRONMENT`, `WALLETCONNECT_PROJECT_ID`, `WORKER_ENABLED` and `WORKER_INTERVAL` now reach the container. All are optional.
- **Kernel tests:** the agent-loop helper now reports a started session (needed with ai 1.4.11). A branch that has its own copy of `AgentLoopTrait.php` should rebase onto this one.
- **`settings.local.php`:** both lines already included it at the end of settings.php, and the merge keeps that one include. A lane's existing `html/sites/default/settings.local.php` is still loaded last, as before; examples are GitHub #8's installer output and the e2e/a11y site.sh files. It's gitignored and dockerignored, so it never reaches git or an image.
- **`.planning/`:** unchanged. GitHub's move to `docs/planning-archive/` was dropped.
