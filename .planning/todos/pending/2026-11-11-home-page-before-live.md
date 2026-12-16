---
created: 2026-11-11
title: New home page: what must be true before it goes live
area: onboarding
priority: launch-gate
---

# New home page: what must be true before it goes live

The new home page (branch `lane/landing-v5` in the sign-up site's repository) was read sentence by sentence against what is built: `.planning/gtm/PROMISES-HOME-V5-1111.md`, 242 units, thirty proposed replacements (R01 to R30). The orchestrator kept the page's voice and applied a lighter fix: a visible status tag in each window, one future tense, three screen-reader descriptions and the privacy sentence. The rest is gated here.

Before the page is deployed to the live address, each line below is either true or the sentence has changed:

1. **"Your community owns it, not a platform."** (hero and search description; R04). Needs the site terms to say who owns a community's content (withheld from the public copy: a legal question) and a working way to take it away (line 3).
2. **Decides window** (R06 to R15). Agree, stand aside and block are designed, not built; they wait on Tom's ten answers to the house-decisions screens. The window carries a "Coming next" tag until the feature ships in a release a pilot house runs.
3. **Yours window** (R23 to R29). The host can make and restore the archive today; the one-click button is planned. The tag says so. Remove the tag only when a site manager can press the button on a hosted site and the handover terms (who may receive the archive, how, how fast) are agreed.
4. **Funds window** (R16 to R22). Built as optional modules, off for the first pilots; four product decisions and a legal check come first. The tag stays until a real community has the fund switched on.
5. **Hero paragraph and page title** (R01 to R03) name the fund and decisions next to "Launching soon". Acceptable for a pre-launch page with the tags; read again at launch.
6. **Privacy block** (R30). Says what is kept for sign-in; the full list of what the sign-up site keeps and for how long waits on the approved notice (withheld from the public copy: a legal question).

Tom has been asked whether the page may show the Decides and Yours windows before they are built; his answer overrides the tags.

## 2026-11-11 evening: the page is live

Tom looked at the built page, said he loved the landing page, and agreed to ship it. Codex’s read before publishing ended MERGE with one small note (fixed). Pull request 13 was squash-merged as `2b2e20a8` and is live on localnodes.xyz with a fourth window (a group’s home page with posts and events), the headline "Where your community shares, decides and funds together." and the status tags in place. Sign-ups stay closed.

The six lines above are no longer a gate on this page. They become the list to read again **before sign-ups open**: each tag comes off only when its feature is in a release a pilot runs, and lines 1 and 6 still wait on a legal check. "Your community owns it, not a platform." was already on the earlier live page.

## 2026-11-11 late evening: Tom took the tags off

What Tom said (paraphrased): the tags are too honest; the site has not launched, no one is looking at this page, and it is hard for him to see what the launched version will look like if the page keeps holding back for what is still in development. He is concerned that positionings saying a feature is still to come might not get re-thought when it does come, and might fall through the cracks.

So the page now describes the launched product. The five status tags come off (the hero's "Launching soon. Get early access." stays), the Funds section gains one sentence presenting practice money as the way to start, and the six lines above move into the sign-up site's code as a claims list: the build fails when sign-ups are switched open while any promise is still pending, and a test fails if a listed sentence drifts. Asked of the Phase 23 lane in the same pull request as the six-places closing line. What a pilot house is told (pilot sheet, acceptance checklist, site terms) is unchanged.

## Claims check: two corners left for before sign-ups open (2026-11-11, pull request 17 of the sign-up site)

The claims list (`shared/launch-claims.mjs`) keeps sign-ups closed while any page promise is pending, at build time and at run time. Its check that each sentence is still on the page has two known gaps, found by the outside read and left for the launch gate:

1. A sentence wrapped in hidden markup still counts as on the page.
2. A sentence with words added around it still passes ("Example only: Open your real fund when the group is ready.").

Neither is how a good-faith edit drifts. Close both before the flag is opened: match visible text only, and match the whole sentence within its own element.
