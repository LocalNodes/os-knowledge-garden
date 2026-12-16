---
created: 2026-11-11
title: A real "new version of a document" flow
area: import
gate: launch
source: pilot first hour (PILOT-FIRST-HOUR-PLAN.md, launch-gate list; built record PILOT-FIRST-HOUR-BEFORE-AFTER.md), 2026-11-11
---

## Problem

The upload form now says "A changed version of a file is added as a new document. The old one stays until you delete it." (`html/modules/custom/localnodes_import/src/Form/UploadFilesForm.php:171`). Two versions side by side can both feed the assistant's answers (audit F27).

## Solution

Let an organizer upload a file as the new version of an existing document, replacing its text and file, keeping its page, and re-preparing it for search.
