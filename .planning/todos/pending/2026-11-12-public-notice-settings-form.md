---
created: 2026-11-12
title: A settings form for the public-record notice
area: group_treasury / F06
source: Lane 25 F06 build (orchestrator rulings 15:26 and 15:40)
---

## Problem

The public-record notice (`group_treasury.public_notice`: text, "What this means" text, tick-box label) has no admin form. A site changes it only with `drush config:set` or a config import. LocalNodes puts in the Job 88 draft at install (`_localnodes_web3_set_public_notice()`), and a legal check may change that wording.

## Solution

Add a small form in group_treasury under the site's fund settings, with permission `administer site configuration`. It has three fields, and its help says:
- leaving the text empty shows no notice and asks for no tick;
- changing the text asks every member to tick again (the tick stores a hash of the text).

A kernel test should cover saving through the form and the re-ask after a change. This is launch grade, not pilot grade: the pilots run on the installed draft until the lawyer's read lands, and changing it then is one edit in `localnodes_web3.install` plus a fresh install.
