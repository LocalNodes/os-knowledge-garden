---
created: 2026-11-24
title: A page shared by two houses shows no "left this house" line to members of the other house
area: houses
files:
  - html/modules/custom/localnodes_platform/src/Render/DepartedAuthorNotice.php
  - html/modules/custom/localnodes_platform/src/Access/DepartedAuthorAccess.php
---

## Problem

LOW (below HIGH, so a todo under H3). When a house page is shared with two houses and its author leaves one of them, members of the other house see no "left this house" line about the author. Nothing leaks and nobody gains or loses access: the reader is just not told that the author has left one of the houses the page belongs to. The line is built in `DepartedAuthorNotice::memberNotice()`.

## Solution

Decide with the owner whether members of the other house should see the line. If yes, show it per house (naming the house it applies to) with the cache metadata the notice already carries. If no, record the ruling next to G4/G5 and close this todo. Add a kernel case with a page in two houses, the author leaving one, and a member of the other.

Found in the departed-author fix round (quick task 261124-6xv, RESEARCH LOW 5).
