---
created: 2026-11-11
title: A per-host help address instead of the LocalNodes address
area: platform
gate: launch
source: pilot first hour (PILOT-FIRST-HOUR-PLAN.md, launch-gate list; built record PILOT-FIRST-HOUR-BEFORE-AFTER.md), 2026-11-11
---

## Problem

hello@localnodes.xyz is written into the Get help page (`html/modules/custom/localnodes_platform/src/Controller/GetHelpController.php:28`) and the report form's failure and organizers-only replies (`html/modules/custom/localnodes_import/src/Form/ReportProblemForm.php:333`, `:341`). A site run by another host should name that host's address.

## Solution

A host setting for the help address, used by both, with hello@localnodes.xyz as the default.
