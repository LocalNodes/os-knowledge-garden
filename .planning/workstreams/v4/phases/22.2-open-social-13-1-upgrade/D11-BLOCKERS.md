# Drupal 11 blockers for Open Social 13.1 (phase 22.2, criterion 5)

Written 2026-11-09 in lane `fresh3-p222`, on hub main `492f3fb1` plus the `upgrade_status` dev-only commit `22db4393`.

## Why this matters

Drupal 10.6 security support ends in December 2026. We run Open Social 13.1.0 on Drupal 10.6.21. This document lists what stands between that stack and Drupal 11, who owns each item, and what would unblock it. Nothing here changes the site. No `info.yml` was edited, and nothing was posted upstream (decision D-09).

**Short answer.** We cannot move to Drupal 11 today, and most of the reason is not ours:

- **Open Social itself** requires `drupal/core ^10.5.6`. Its issue for Drupal 11 compatibility (drupal.org #3570907) has no work done. See `## MR !102` below.
- **Eight contrib packages** that Open Social pins have no release that allows Drupal 11 under the pin Open Social uses. For some of them a newer release exists that Open Social has not adopted.
- **Our own modules** and the web3 `group_treasury` module declare `^10`. That is a one-line change per module. It is quick, but it only says "compatible"; it needs a test run on Drupal 11 to be true.
- **Symfony** has to move from 6.4 to 7.4 together with core. One of our own root pins (`symfony/http-client ^6.4.50`) would hold it back.

The code scan found almost nothing in our own code: no deprecated Drupal API calls that Drupal 11 removes. The deprecated-API work is in Open Social and a handful of contrib modules.

**Target used.** The latest Drupal 11 release on the day is **11.4.12**. `drupal/ai` 1.5.2 and `ai_provider_openrouter` 1.1.9 need `^11.2`, so the realistic first Drupal 11 target is 11.2 or newer, not 11.0.

## Blocker table

Severity: **blocks the upgrade** means Drupal 11 cannot be installed with this package set at all. **Must fix before** means it installs but is known to break or warn on Drupal 11, so it needs fixing before we ship on 11.

Owner: Open Social (the distribution maintainers), contrib maintainer (a Drupal.org project we do not control), or us.

The evidence column quotes the `composer why-not --locked drupal/core 11.4.12` line (called "why-not" below) or the Upgrade Status scan line.

| Blocker | Category | Owner | Severity | Evidence | What unblocks it |
|---|---|---|---|---|---|
| `goalgorilla/open_social` 13.1.0 | Core requirement in info.yml / composer | Open Social | Blocks the upgrade | why-not: `goalgorilla/open_social 13.1.0 requires drupal/core (^10.5.6)`. Scan, project "Social, 13.1.0": 128 findings of "not compatible with the next major version of Drupal core": 124 `info.yml` files with `^9 \|\| ^10`, 2 theme files (`socialbase`, `socialblue`) with `^8.8 \|\| ^9 \|\| ^10`, 1 (`social_analytics`) with `^10`, and `profiles/contrib/social/composer.json`. | An Open Social release that declares `^10 \|\| ^11` in its composer.json and in all 127 info.yml files. Upstream issue #3570907 is open and has no list of blockers; MR !102 is empty. |
| `drupal/ckeditor` 1.0.2 (the CKEditor 4 module) | CKEditor 4 module | Open Social (pins `1.0.2` exactly) | Blocks the upgrade | why-not: `drupal/ckeditor 1.0.2 requires drupal/core (^9.4 \|\| ^10)`. Newest dev line `1.0.x-dev` also says `^9.4 \|\| ^10`. Scan: `This extension is deprecated. Don't use it.` and 43 `Twig Filter "spaceless" is deprecated` hits. | No Drupal 11 release exists for this module (CKEditor 4 is gone from Drupal 11 core). Open Social has to stop requiring it and move its editor setup to CKEditor 5 only. |
| `drupal/gin` 3.1.0 | Contrib with no Drupal 11 release under Open Social's pin | Open Social (pins `^3.0`) | Blocks the upgrade (for 11.2 and newer) | why-not: `drupal/gin 3.1.0 requires drupal/core (^9 \|\| ^10 \|\| ^11 <11.2)`. 3.1.0 is the newest 3.x. `gin` 5.0.16 allows `^11.2`. | Open Social moves its pin from `^3.0` to a Gin line that allows Drupal 11.2 or newer (5.x exists). That is a theme change, not a version bump. |
| `drupal/gin_toolbar` 1.1.0 | Contrib with no Drupal 11 release under Open Social's pin | Open Social (pulled in by `gin ^3`: `drupal/gin 3.1.0 requires drupal/gin_toolbar (^1.0)`) | Blocks the upgrade (for 11.2 and newer) | why-not: `drupal/gin_toolbar 1.1.0 requires drupal/core (^9 \|\| ^10 \|\| ^11 <11.2)`. 1.1.0 is the newest 1.x; 1.x-dev has the same limit. | Moves with the Gin decision above. |
| `drupal/inline_entity_form` 1.0.0 | Contrib with no Drupal 11 release under Open Social's pin | Open Social (pins `^1.0@RC`) | Blocks the upgrade | why-not: `drupal/inline_entity_form 1.0.0 requires drupal/core (^8.8 \|\| ^9 \|\| ^10)`. `3.0.0` allows `^11`. Scan: `composer.json` and `core_version_requirement` findings. | Open Social moves its pin to the 3.x line. That is a major version jump (1.x to 3.x) and needs testing in Open Social's forms. |
| `drupal/login_tracker` 2.0.0 | Contrib with no Drupal 11 release | Contrib maintainer (Open Social pins `^2.0`) | Blocks the upgrade | why-not: `drupal/login_tracker 2.0.0 requires drupal/core (^8.9 \|\| ^9 \|\| ^10)`. No newer release exists; 2.0.0 is the newest. | The maintainer tags a release that allows `^11`, or Open Social drops the module. |
| `drupal/variationcache` 1.5.0 | Contrib with no Drupal 11 release | Contrib maintainer (Open Social pins `^1.4`) | Blocks the upgrade | why-not: `drupal/variationcache 1.5.0 requires drupal/core (^9.5 \|\| ^10)`. `1.x-dev` allows `^11`, but no tagged release does. | The maintainer tags a release from 1.x-dev. |
| `drupal/video_embed_field` 2.5.0 | Contrib with no Drupal 11 release under Open Social's pin | Open Social (pins `2.5.0` exactly) | Blocks the upgrade | why-not: `drupal/video_embed_field 2.5.0 requires drupal/core (^9.2 \|\| ^10)`. 2.7.0 is still `^9.2 \|\| ^10`; `3.1.1` allows `^10.3 \|\| ^11`. | Open Social moves its pin to the 3.x line (major jump). |
| `drupal/votingapi` 3.0.0-beta5 | Contrib with no Drupal 11 release under Open Social's pin | Open Social (pins `3.0.0-beta5` exactly) | Blocks the upgrade | why-not: `drupal/votingapi 3.0.0-beta5 requires drupal/core (^9.2 \|\| ^10)`. `3.0.0-beta6` and `3.x-dev` allow `^11`. Also required by `like_and_dislike` (`drupal/votingapi (^3.0)`). | Open Social bumps its exact pin to `3.0.0-beta6` or newer. Smallest of the contrib fixes. |
| `drupal/group_treasury` 1.0.0-alpha2 (and its `social_group_treasury` submodule) | Our own modules and web3 group_treasury | Us (web3 module) | Blocks the upgrade | why-not: `drupal/group_treasury 1.0.0-alpha2 requires drupal/core (^10)`. Scan: `modules/contrib/group_treasury/group_treasury.info.yml` and `.../social_group_treasury/social_group_treasury.info.yml` both `^10`, plus `composer.json`. | We change the three declarations to `^10 \|\| ^11` in the web3 repo and test on Drupal 11. Phase 22.2 does not touch web3 module versions, so this waits. |
| Symfony 6.4 packages (15 rows in why-not: `symfony/console`, `dependency-injection`, `event-dispatcher`, `filesystem`, `finder`, `http-foundation`, `http-kernel`, `mailer`, `mime`, `routing`, `serializer`, `validator`, `process`, `yaml`, `psr-http-message-bridge`) and `drupal/core-composer-scaffold` | Core requirement (composer) | Core and us | Blocks the upgrade, but solved by the core bump itself, except our root pin | why-not: `drupal/core 11.4.12 requires symfony/console (^7.4)`, then `goalgorilla/social_template dev-main does not require symfony/console (but v6.4.50 is installed)` (same pattern for the other 14), and `drupal/core 11.4.12 requires drupal/core-composer-scaffold (self.version)`. Our root `composer.json` requires `symfony/http-client ^6.4.50` (`composer why --locked symfony/http-client`: `goalgorilla/social_template dev-main requires symfony/http-client (^6.4.50)`). | At the real upgrade, the Symfony packages move with core. We change our root pin to `^7.4` at the same time. `drush/drush` 13.7.1 needs `chi-teck/drupal-code-generator ^3.6 \|\| ^4@alpha`, and 4.x allows Symfony 7, so drush is not a hard blocker. |
| Our own modules' `core_version_requirement` | Our own modules and web3 group_treasury | Us | Must fix before | Scan: `localnodes_platform.info.yml:4`, `localnodes_openrouter.info.yml:4`, `localnodes_web3.info.yml:4`, `localnodes_import.info.yml:4`, and the test theme `localnodes_stock_email_test.info.yml:6` all `Value of core_version_requirement: ^10 is not compatible with the next major version of Drupal core`. `localnodes_demo`, `boulder_demo`, `portland_demo`: same message for `^9 \|\| ^10`. | Change to `^10 \|\| ^11`. See "What we can do ourselves now". |
| Deprecated API calls in Open Social code | Deprecated API use | Open Social | Must fix before | Scan, 2 "Fix now" rows: `profiles/contrib/social/modules/features/social_course/social_course.module` lines 398 and 420: `Call to deprecated method toRenderArray() of class Drupal\Core\Url. Deprecated in drupal:10.1.0 and is removed from drupal:11.0.0. There is no replacement.` Also 37 views config files: `Support from all Views contextual filter settings for the default_argument_skip_url setting is removed from drupal:11.0.0.` (example: `social_private_message/config/install/views.view.inbox.yml:184`). | Open Social fixes these in the same release that opens Drupal 11. |
| Deprecated API calls in contrib | Deprecated API use | Contrib maintainers | Must fix before | Scan, calls removed in Drupal 11.0.0 (`loadRevision()` and `deleteRevision()` on `EntityStorageInterface`, "Deprecated in drupal:10.1.0 and is removed from drupal:11.0.0"): `data_policy` 8, `entity_reference_revisions` 7, `paragraphs` 9, `group` 1 (`Entity/Access/GroupLatestRevisionCheck.php:88`). Also `bootstrap` theme `format_size()` (`FileUploadHelp.php:56`) and `votingapi` `views.view.votingapi_votes.yml:1419`. | Each maintainer ships a release without those calls. Some may already have one newer than Open Social's pin; check at the real upgrade. |

### Every package named by `composer why-not`

All 10 packages and the root-owned lines above are rows: ckeditor, gin, gin_toolbar, group_treasury, inline_entity_form, login_tracker, variationcache, video_embed_field, votingapi, `goalgorilla/open_social`, and the Symfony and `core-composer-scaffold` lines.

The full why-not output is saved verbatim in the "Raw outputs" section below.

## What we can do ourselves now

This plan changes none of these. They are the list for a later plan.

1. **Our info.yml requirements.** Change `core_version_requirement` to `^10 || ^11` in `localnodes_platform`, `localnodes_openrouter`, `localnodes_web3`, `localnodes_import`, the test theme `localnodes_stock_email_test`, and the three demos (now `^9 || ^10`; drop the 9). `social_ai_indexing` and the other test modules already say `^10 || ^11`. This only declares intent; it must be proven by running our test suites on Drupal 11.
2. **Our deprecated calls.** The scan found none in our non-test code that Drupal 11 removes. It reported four `#pre_render` lines (`localnodes_import/src/Form/ReportProblemForm.php` lines 153, 160, 169; `localnodes_platform.module:296`) with `The "#pre_render" render array value expects an array of callbacks.` The code at those lines builds the callbacks in a helper the analyser cannot see through, so this looks like a limit of the analyser, not a Drupal 11 problem (not proven). I did not change them.
3. **Test code.** The scan also reported our test files: `Missing call to parent::setUp() method` (4 in localnodes_platform, 2 in social_ai_indexing), `assertSame(…count…)` style hints, and `Function localnodes_trusted_proxies not found` (unit tests that load a function by include, which the analyser cannot follow). None is a Drupal 11 removal. They are noise for this list.
4. **Root composer.json.** At the real upgrade: `drupal/core-dev` `^10.6` to `^11.x`, `symfony/http-client` `^6.4.50` to `^7.4`. Both must move in the same change as core.
5. **web3.** `group_treasury` and its submodule: change the three `^10` declarations (after 22.2 ships; D-09 and the web3 rule say 22.2 does not touch web3 versions).

## What the scan does not tell us

- It ran on the live lane site, not a fresh install. Many findings are `Check manually` rows saying a library "is not defined because the defining extension is not installed". The analyser could not decide those; they are not deprecation proof.
- 3,636 findings in 113 projects: 3,521 `Check manually`, 113 `Ignore`, 2 `Fix now`. 2,065 of the `Check manually` and 20 of the `Ignore` rows sit inside `tests/` directories, mostly PHPUnit attribute classes the analyser cannot load.
- Upgrade Status reports `Check manually` for almost everything, including real deprecations. The sections above count only the lines whose message says the API is removed in Drupal 11, and quote them.
- Not in this scan: whether the sites actually run on Drupal 11. Only a trial install on 11.x tells us that, and the blockers above stop one from starting.
- Other things seen that are not Drupal 11 blockers: `drupal/ai_agents` 1.3.5 calls an `AiAgentBase` class "removed from ai:2.0.0"; `search_api_solr`'s test module `search_api_solr_legacy_test.info.yml` says `^9.2 || ^10.0` (test fixture only); several contrib modules call APIs "removed from drupal:12.0.0" (a later problem).

## MR !102

Merge request !102 on drupal.org issue #3570907 ("Drupal 11 compatible Open Social") was inspected read-only on **2026-11-09** through the GitLab API (`https://git.drupalcode.org/api/v4/projects/project%2Fsocial/merge_requests/102`, `/changes` and `/commits`). Nothing was posted, commented or pushed (D-09), and the MR was not applied to our lock.

**Result: inspected: empty, nothing to test.**

| Field | Value on 2026-11-09 |
|---|---|
| Title / state | `Draft: Resolve #3570907 "Drupal 11 compatibility"`, opened, draft |
| Head SHA | `2ed29db0696d46862a137621b3667c2dc6639d41` (base, start and head are all this same SHA) |
| Commits | 0 commits (`/commits` returns an empty list) |
| Changed files | 0 files (`/changes` returns an empty list) |
| `has_conflicts` | true (`merge_status: cannot_be_merged`, `detailed_merge_status: draft_status`) |
| Created / last updated | 2026-06-04 / 2026-06-04 (no activity since) |
| Target branch `main` | head `dc52b9ad9779d33933828245002fcf494ea712e4` (2026-09-07), still `"drupal/core": "^10.5.6"` in its `composer.json` |
| Issue page | dates shown run from 1 Feb 2026 to 29 Sep 2026 (the last one); same as the research found on 2026-11-05 |

The head SHA is an old `main` commit, so the MR is a branch with no work on it. There is no diff, so there is no `patch --dry-run` to run and no blocker it touches. It is not in `composer.json`, and no patch entry names it.

What this means: nobody has started the Open Social side. Everything in "Blocker table" that says "Open Social" waits for upstream work that does not exist yet. The draft comment in `patches/issues/open-social-d11-blockers.md` gives them the list. It is not posted and waits for Tom.

## Commands (to run again)

Run in the lane. `ddev exec` flattens exit codes, so the web container is used directly.

```bash
# 1. dev-only tool (already committed in 22db4393; do not repeat unless it was removed)
docker exec -w /var/www/html ddev-fresh3-p222-web composer require --dev drupal/upgrade_status:^4.3

# 2. code scan on the running lane site; exits 3 when it finds anything (it found 3,636 items)
docker exec -w /var/www/html ddev-fresh3-p222-web vendor/bin/drush en upgrade_status -y
docker exec -w /var/www/html ddev-fresh3-p222-web vendor/bin/drush upgrade_status:analyze --all --format=plain --phpstan-memory-limit=2G > /tmp/p222-d11-scan.txt
docker exec -w /var/www/html ddev-fresh3-p222-web vendor/bin/drush pm:uninstall upgrade_status -y   # leave the site as found

# 3. composer-level blockers against the newest Drupal 11 (11.4.12 on 2026-11-09)
docker exec -w /var/www/html ddev-fresh3-p222-web composer why-not --locked drupal/core 11.4.12 > /tmp/p222-d11-whynot.txt
# 4. re-check MR !102 (read only)
curl -s 'https://git.drupalcode.org/api/v4/projects/project%2Fsocial/merge_requests/102' | jq '{sha,has_conflicts,updated_at}'
curl -s 'https://git.drupalcode.org/api/v4/projects/project%2Fsocial/merge_requests/102/commits' | jq length
curl -s 'https://git.drupalcode.org/api/v4/projects/project%2Fsocial/merge_requests/102/changes' | jq '.changes|length'
```

The scan took 16 min 53 s on this machine. `upgrade_status` is `require-dev` only; `docker/Dockerfile` line 36 installs with `composer install --no-dev`, so it never ships.

The lane scan was on the existing site, which is the 22.2-06 `localnodes_demo` install. The plan said "a fresh install". Lane rule 7 forbids a reinstall, and the scan reads code on disk, so a fresh site would not change the result. `upgrade_status` was uninstalled afterwards; the enabled-module list is identical to before.

## Raw outputs

`composer why-not --locked drupal/core 11.4.12` (exit 1 is normal: it means "cannot install"):

```
drupal/ckeditor             1.0.2        requires         drupal/core (^9.4 || ^10)
drupal/gin                  3.1.0        requires         drupal/core (^9 || ^10 || ^11 <11.2)
drupal/gin_toolbar          1.1.0        requires         drupal/core (^9 || ^10 || ^11 <11.2)
drupal/group_treasury       1.0.0-alpha2 requires         drupal/core (^10)
drupal/inline_entity_form   1.0.0        requires         drupal/core (^8.8 || ^9 || ^10)
drupal/login_tracker        2.0.0        requires         drupal/core (^8.9 || ^9 || ^10)
drupal/variationcache       1.5.0        requires         drupal/core (^9.5 || ^10)
drupal/video_embed_field    2.5.0        requires         drupal/core (^9.2 || ^10)
drupal/votingapi            3.0.0-beta5  requires         drupal/core (^9.2 || ^10)
goalgorilla/open_social     13.1.0       requires         drupal/core (^10.5.6)
drupal/core                 11.4.12      requires         symfony/console (^7.4)
goalgorilla/social_template dev-main     does not require symfony/console (but v6.4.50 is installed)
  ... the same two-line pattern for dependency-injection, event-dispatcher, filesystem, finder,
      http-foundation (^7.4.13), http-kernel (^7.4.12), mailer (^7.4.12), mime (^7.4.12),
      routing (^7.4.13), serializer, validator, process (^7.4.5), yaml (^7.4.12),
      psr-http-message-bridge ...
drupal/core                 11.4.12      requires         drupal/core-composer-scaffold (self.version)
goalgorilla/social_template dev-main     does not require drupal/core-composer-scaffold (but 10.6.21 is installed)
```

The scan file (`/tmp/p222-d11-scan.txt`, 22,022 lines, sha256 `87117c0b7a600b4b9ba531e3626eda2079845c3f22a7b7161b96a85d7b86389b`) is not committed; it is reproducible with the command above.
