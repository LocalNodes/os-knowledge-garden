---
created: 2026-11-11
title: Host hands over the site before the organizer's welcome mail goes out
area: platform
gate: launch
source: pilot first hour (PILOT-FIRST-HOUR-PLAN.md, launch-gate list; built record PILOT-FIRST-HOUR-BEFORE-AFTER.md), 2026-11-11
---

## Problem

The organizer welcome mail now says "Your community's site is ready for you to add your documents." (`html/modules/custom/localnodes_platform/templates/email/localnodes-organizer-welcome.html.twig:16`). Nothing checks, before it is sent, that the organizer can actually sign in and open their group, and the mail gives no real person to contact (audit F01).

## Solution

A host handover step: check the organizer's access to the house group, then send the mail naming a real contact for this host.
