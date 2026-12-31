---
created: 2026-12-31
title: Two remote patches can change under the same composer.lock
area: ci
source: Codex review of PR 123 (P2, both reads)
---

`composer.lock` (from Open Social) names two `drupal/views_ef_fieldset` patches by merge-request address: `git.drupalcode.org/project/views_ef_fieldset/-/merge_requests/13/diffs.patch` and `.../25/diffs.patch`. Those addresses serve whatever the merge request holds now, so the bytes can change with no change to the lock.

The test jobs cache the installed and patched code, keyed on `composer.json`, `composer.lock` and `patches/`. If a merge request changes, the tests can keep using the old patch while a cold image build ships the new one. The image build's own layer cache could already differ from the tests in this way.

Fix: keep both patches as files in `patches/`, ignore the remote ones through `patches-ignore` in `composer.json`, and check that the patched module is unchanged.
