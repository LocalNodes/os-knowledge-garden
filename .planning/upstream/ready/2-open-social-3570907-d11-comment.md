# READY 2: comment on Open Social #3570907

- **Kind:** comment on an existing issue, with one small attached text file
- **Where:** https://www.drupal.org/project/social/issues/3570907 ("Drupal 11 compatible Open Social", Active, 9 comments, last one 2026-09-29 quoting a maintainer on Slack: there is no list of blockers yet)
- **Project / branch:** Open Social (goalgorilla/open_social), `main` at dc52b9a (2026-09-07); we run 13.1.0
- **Replaces our draft:** `patches/issues/open-social-d11-blockers.md`
- **Attachment:** `open-social-d11-blockers.txt` (next to this file)
- **Codex review (2026-11-11):** FIX; the four blocking points are applied below. Round 2 on the edited text: POST.
- **What was tested, and where:** Upgrade Status 4.3.10 and `composer why-not drupal/core 11.4.12` were run on our Open Social 13.1.0 site (Drupal 10.6.21, PHP 8.3). I re-checked on 2026-11-11 against `main`: the core requirement, the eight pins, the two `toRenderArray()` calls, the info-file counts, and the newest gin_toolbar, login_tracker and variationcache releases. Not re-checked by me: the 13.1.0 count of 37 views files (main has 40 files with the key), and the newer-release column for gin, inline_entity_form, video_embed_field and votingapi. No install on Drupal 11 was tried.
- **Before posting:** Tom reads it and puts it in his own words. Re-open the issue first: if someone has posted a list since 2026-09-29, drop this.

## Text to post

The Slack reply quoted above says there is no list of blockers yet, so here is what I found checking Open Social for Drupal 11. Method: Upgrade Status 4.3.10 and `composer why-not drupal/core 11.4.12` on a 13.1.0 site (Drupal 10.6.21, PHP 8.3), then a look at `main`. I have not attempted a Drupal 11 install: the core requirement excludes it.

1. **Core requirement.** `composer.json` on `main` requires `drupal/core ^10.5.6`. 130 `*.info.yml` files say `^9 || ^10`; nine already allow `^11`.
2. **Eight packages, at the versions a 13.1.0 site locks, do not allow Drupal 11.4:** ckeditor, gin, gin_toolbar, inline_entity_form, login_tracker, variationcache, video_embed_field, votingapi. (gin and gin_toolbar allow 11.0 and 11.1, not 11.2 or later.) The attached file lists candidate upgrades. I found none for ckeditor (CKEditor 4) or login_tracker, and only `1.x-dev` for variationcache.
3. **Upgrade Status findings, not yet verified by running anything on Drupal 11:** `Url::toRenderArray()` is called twice in `social_course.module`, and `default_argument_skip_url` is set in about 40 views config files.

The attached file has the versions for each line. I can test a branch or patches on a 13.1 site if that helps.

AI-Generated: Yes (an LLM ran the scans and drafted this comment; I reviewed and edited it).
