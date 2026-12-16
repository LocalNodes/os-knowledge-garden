---
created: 2026-11-09
title: Trace why a full lock refresh re-adds six orphan packages
area: build
source: orchestrator answer to the 22.2 wave 8 report (22.2-ORCH-INBOX.md)
---

## Problem

A full lock-only refresh (`composer update --lock`) adds six packages to composer.lock that no root or locked package requires: drupal/document_loader, ahmaadkhader/pdf-to-html, phpoffice/phpspreadsheet, markbaker/complex, markbaker/matrix and psr/simple-cache. 22.2-10's refresh added them in `1679273b`. The pane removed them with a targeted lock-only update in `3d6a1fd0`. 22.2-11 saw a full refresh re-add them, so it kept the committed lock and set only the recomputed `content-hash`. Until the source is found, every full lock refresh will bring them back.

## Steps

Do this before the next full lock refresh, not now.
1. In a scratch copy, run a full lock-only refresh, then `composer why` / `composer depends` on each of the six packages.
2. If nothing is reported, check the patches plugin (cweagans/composer-patches dependency handling) and every package's `extra` section, and any merge-style plugin config.
3. Fix it at the source (a root `conflict`/`replace`, a plugin setting, or an upstream issue draft per D-09), and check that a full refresh leaves the six out.
