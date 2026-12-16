---
created: 2026-11-25
title: A route and a sentence for someone who was a member when a vote opened and has since left
area: safe_governance (voting module)
priority: low
source: laptop lead's rulings, 2026-11-25 (alpha5 round); a run on published 1.0.0-alpha4
---

## Rule (laptop lead, 11-25)

Who may vote on a vote is fixed when it opens, by the voting service. A person who was a member then keeps that one vote after leaving the group.

## Where the site stands

From 1.0.0-alpha5 the site's two vote routes are for current members only, and a site role gives nothing. Someone who has left can still cast the vote they held, at the voting service directly; the site does not offer it to them. (On alpha4 a plain member who had left was refused too; that part is unchanged.)

## What to build

- The site learns who was a member when a vote opened (it does not read this today).
- For that person, on that one vote only, the vote page offers the vote and reads: "You were a member when this vote opened, so you can still vote on it."
- Nothing else changes for them: no people's details, no other action, no other vote. Red test first for each.

## Check before building

The sentence is the laptop lead's as quoted; a screen change goes against the owner's canvas first.
