# Contrast table, home page (23-44)

Measured from computed styles in Chromium on the built page at 1440 px, finished state (landing-v5.spec.ts, "contrast table").
Text needs 4.5:1 (3:1 when 24 px or larger, or 18.66 px and bold); non-text parts and focus rings need 3:1. The background is the
colour of the nearest opaque ancestor, composited; text with opacity under 1 is composited over it. One row per colour pair per section.

## Text

| Where | Text colour | On | Size | Ratio | Needs | Result | Sample | Note |
|---|---|---|---|---|---|---|---|---|
| header | #fafaf9 | #09090b | 20px | 19.05 | 4.5 | pass | Local |  |
| header | #ccfbf1 | #09090b | 20px | 17.66 | 4.5 | pass | Nodes |  |
| header | #a9aeaa | #09090b | 14px | 8.83 | 4.5 | pass | How it works |  |
| header | #042f2e | #ccfbf1 | 14px | 12.84 | 4.5 | pass | Get early access |  |
| #think | #fafaf9 | #09090b | 14px | 19.05 | 4.5 | pass | Launching soon. |  |
| #think | #ccfbf1 | #09090b | 14px | 17.66 | 4.5 | pass | Get early access |  |
| #think | #a9aeaa | #09090b | 14px | 8.83 | 4.5 | pass | . |  |
| #think | #fafaf9 | #09090b | 54.4px | 19.05 | 3 | pass | Where your community thinks, decides and f |  |
| #think | #000000 @0% | image | 54.4px |  | 3 | see note | together. | gradient text, measured per stop below |
| #think | #a9aeaa | #09090b | 16px | 8.83 | 4.5 | pass | A shared memory with an assistant that kno |  |
| #think | #042f2e | #ccfbf1 | 16px | 12.84 | 4.5 | pass | Get early access |  |
| #think | #fafaf9 | #09090b | 16px | 19.05 | 4.5 | pass | See how it works |  |
| #think | #a9aeaa | #09090b | 13px | 8.83 | 4.5 | pass | In the first pilots |  |
| #think | #5eead4 | #030303 | 13px | 13.95 | 4.5 | pass | neighborhood group |  |
| #think | #fafaf9 | #09090b | 11px | 19.05 | 4.5 | pass | Meeting notes |  |
| #think | #27272a | #ffffff | 14px | 14.89 | 4.5 | pass | Maple Street Neighbors |  |
| #think | #27272a | #ffffff | 12.5px | 14.89 | 4.5 | pass | Library |  |
| #think | #555555 | #ffffff | 12.5px | 7.46 | 4.5 | pass | Decisions |  |
| #think | #27272a | #f4f4f5 | 13px | 13.55 | 4.5 | pass | Meeting notes |  |
| #think | #27272a | #ffffff | 13px | 14.89 | 4.5 | pass | Garden plan |  |
| #think | #555555 | #ffffff | 13px | 7.46 | 4.5 | pass | Member handbook |  |
| #think | #27272a | #f4f4f5 | 15px | 13.55 | 4.5 | pass | What did we decide about the garden? |  |
| #think | #0f766e | #ffffff | 11px | 5.47 | 4.5 | pass | Read 6 documents |  |
| #think | #27272a | #ffffff | 15.5px | 14.89 | 4.5 | pass | Four |  |
| #think | #1c1403 | #fbbf24 | 13px | 10.93 | 4.5 | pass | [1] Meeting notes, 12 March |  |
| #think | #555555 | #f4f4f5 | 14.5px | 6.78 | 4.5 | pass | Ask your library |  |
| #think | #555555 | #f4f4f5 | 11px | 6.78 | 4.5 | pass | Enter |  |
| aside | #5a5348 | #f4eedf | 11px | 6.56 | 4.5 | pass | Meeting notes · 12 March |  |
| aside | #1c1403 | #fbbf24 | 11px bold | 10.93 | 4.5 | pass | [1] |  |
| aside | #26221c | #f4eedf | 14px | 13.66 | 4.5 | pass | Garden. |  |
| aside | #26221c | image | 14px |  | 4.5 | see note | Agreed: four new raised beds along the sou | sits on a gradient or image |
| home-scatter | #fafaf9 | #0c0f0e | 24px | 18.44 | 3 | pass | Right now, what your group knows lives in  |  |
| home-scatter | #fafaf9 | #0c0f0e | 13px | 18.44 | 4.5 | pass | group chat |  |
| #decide | #555555 | #f3f3f3 | 12px | 6.72 | 4.5 | pass | Decides |  |
| #decide | #27272a | #f3f3f3 | 36.8px | 13.42 | 3 | pass | Decide in the open, with everyone who has  |  |
| #decide | #555555 | #f3f3f3 | 13px | 6.72 | 4.5 | pass | Coming next |  |
| #decide | #555555 | #f3f3f3 | 16px | 6.72 | 4.5 | pass | Anyone can put a proposal to the group. Ea |  |
| #decide | #27272a | #f3f3f3 | 15px | 13.42 | 4.5 | pass | One person, one response |  |
| #decide | #27272a | #ffffff | 14px | 14.89 | 4.5 | pass | Willow House |  |
| #decide | #555555 | #ffffff | 12.5px | 7.46 | 4.5 | pass | Library |  |
| #decide | #27272a | #ffffff | 12.5px | 14.89 | 4.5 | pass | Decisions |  |
| #decide | #0f766e | #ccfbf1 | 13px | 4.86 | 4.5 | pass | Agreed · 11 of 12 responded, no blocks |  |
| #decide | #27272a | #ffffff | 20px | 14.89 | 4.5 | pass | Repair the back steps |  |
| #decide | #555555 | #ffffff | 14.5px | 7.46 | 4.5 | pass | Pay for the lowest of three quotes from th |  |
| #decide | #27272a | #ffffff | 24px | 14.89 | 3 | pass | 9 |  |
| #decide | #555555 | #ffffff | 13px | 7.46 | 4.5 | pass | This records the decision. Paying for it i |  |
| #fund | #555555 | #ffffff | 12px | 7.46 | 4.5 | pass | Funds |  |
| #fund | #27272a | #ffffff | 36.8px | 14.89 | 3 | pass | A fund the group controls, and can see. |  |
| #fund | #555555 | #ffffff | 13px | 7.46 | 4.5 | pass | Coming later. Off for the first pilots. |  |
| #fund | #555555 | #ffffff | 16px | 7.46 | 4.5 | pass | The money moves only when the approvers yo |  |
| #fund | #27272a | #ffffff | 15px | 14.89 | 4.5 | pass | No single person holds the purse |  |
| #fund | #27272a | #ffffff | 14px | 14.89 | 4.5 | pass | Willow House |  |
| #fund | #555555 | #ffffff | 12.5px | 7.46 | 4.5 | pass | Library |  |
| #fund | #27272a | #ffffff | 12.5px | 14.89 | 4.5 | pass | Fund |  |
| #fund | #555555 | #ffffff | 14.5px | 7.46 | 4.5 | pass | Repair fund balance |  |
| #fund | #27272a | #ffffff | 32px | 14.89 | 3 | pass | $10,600 |  |
| #fund | #27272a | #f4f4f5 | 16px | 13.55 | 4.5 | pass | Back steps repair |  |
| #fund | #555555 | #f4f4f5 | 13px | 6.78 | 4.5 | pass | To Marlow Carpentry, the lowest quote |  |
| #fund | #0f766e | #ccfbf1 | 12px | 4.86 | 4.5 | pass | AK |  |
| #fund | #555555 | #ffffff | 13.5px | 7.46 | 4.5 | pass | 2 of 3 approved |  |
| #fund | #0f766e | #ccfbf1 | 13px | 4.86 | 4.5 | pass | Paid |  |
| #fund | #fafafa | #18181b | 13px | 16.97 | 4.5 | pass | Approved by AK and JS, payment sent |  |
| #yours | #555555 | #f3f3f3 | 12px | 6.72 | 4.5 | pass | Yours |  |
| #yours | #27272a | #f3f3f3 | 36.8px | 13.42 | 3 | pass | It's your site. Take it with you. |  |
| #yours | #555555 | #f3f3f3 | 13px | 6.72 | 4.5 | pass | Export button coming. The archive works to |  |
| #yours | #555555 | #f3f3f3 | 16px | 6.72 | 4.5 | pass | LocalNodes is open source (GPL and AGPL).  |  |
| #yours | #27272a | #f3f3f3 | 15px | 13.42 | 4.5 | pass | Your pages, files, members and settings in |  |
| #yours | #27272a | #ffffff | 14px | 14.89 | 4.5 | pass | Willow House |  |
| #yours | #27272a | #ffffff | 12.5px | 14.89 | 4.5 | pass | Site settings |  |
| #yours | #0f766e | #ccfbf1 | 13px | 4.86 | 4.5 | pass | Ready |  |
| #yours | #27272a | #ffffff | 20px | 14.89 | 4.5 | pass | Export this site |  |
| #yours | #555555 | #ffffff | 14.5px | 7.46 | 4.5 | pass | One download with everything here, and a g |  |
| #yours | #27272a | #ffffff | 14.5px | 14.89 | 4.5 | pass | Pages, posts and decisions |  |
| #yours | #555555 | #ffffff | 13px | 7.46 | 4.5 | pass | 412 |  |
| #yours | #27272a | #ffffff | 13px | 14.89 | 4.5 | pass | willow-house-export.tar.gz |  |
| #yours | #ffffff | #0f766e | 14px | 5.47 | 4.5 | pass | Download |  |
| #early-access | #fafaf9 | #09090b | 36.8px | 19.05 | 3 | pass | Be one of the first communities in. |  |
| #early-access | #a9aeaa | #09090b | 16px | 8.83 | 4.5 | pass | Leave an email address and we'll write whe |  |
| #early-access | #fafaf9 | #09090b | 14px | 19.05 | 4.5 | pass | Email |  |
| #early-access | #a9aeaa | #09090b | 14px | 8.83 | 4.5 | pass | Optional |  |
| #early-access | #fafaf9 | #09090b | 16px | 19.05 | 4.5 | pass | Leave this empty |  |
| #early-access | #042f2e | #ccfbf1 | 16px | 12.84 | 4.5 | pass | Get early access |  |
| #early-access | #ccfbf1 | #09090b | 14px | 17.66 | 4.5 | pass | How we handle your details |  |
| #early-access | #ccfbf1 | #09090b | 16px | 17.66 | 4.5 | pass | Look around the Boulder demo site (a demo) |  |
| #early-access | #fafaf9 | #09090b | 20px | 19.05 | 4.5 | pass | Privacy |  |
| footer | #fafaf9 | #09090b | 16px | 19.05 | 4.5 | pass | Local |  |
| footer | #ccfbf1 | #09090b | 16px | 17.66 | 4.5 | pass | Nodes |  |
| footer | #a9aeaa | #09090b | 14px | 8.83 | 4.5 | pass | · |  |

## Gradient text ("together.")

On #09090b, 54.4px (large, needs 3:1):

| Stop | Ratio | Result |
|---|---|---|
| #2dd4bf | 10.69 | pass |
| #fbbf24 | 11.92 | pass |

## Non-text

| Part | Colour | On | Ratio | Needs | Result |
|---|---|---|---|---|---|
| email input border on the dark close [inset ring] | #7d847f | #09090b | 5.19 | 3 | pass |
| community input border on the dark close [inset ring] | #7d847f | #09090b | 5.19 | 3 | pass |
| group-kind select border on the dark close [inset ring] | #7d847f | #09090b | 5.19 | 3 | pass |
| "See how it works" outline button border (dark hero) [inset ring] | #7d847f | #09090b | 5.19 | 3 | pass |
| switcher chip border, unselected (dark hero) | #7d847f | #09090b | 5.19 | 3 | pass |
| "Launching soon" pill border (dark hero) | #7d847f | #09090b | 5.19 | 3 | pass |
| Get early access button fill (dark hero) | #ccfbf1 | #09090b | 17.66 | 3 | pass |
| Download button fill (light band) | #0f766e | #ffffff | 5.47 | 3 | pass |
| Source paper highlighted words, ink on highlight (text, needs 4.5) | #26221c | #fde68a | 12.7 | 3 | pass |

## Button and link states (R6): label colour on the fill, at rest, hover and pressed

| Control | State | Label | On | Ratio | Needs | Result |
|---|---|---|---|---|---|---|
| header "Get early access" (mint button) | rest | #042f2e | #ccfbf1 | 12.84 | 4.5 | pass |
| header "Get early access" (mint button) | hover | #042f2e | #99f6e4 | 11.48 | 4.5 | pass |
| header "Get early access" (mint button) | pressed | #042f2e | #99f6e4 | 11.48 | 4.5 | pass |
| hero "Get early access" (mint button) | rest | #042f2e | #ccfbf1 | 12.84 | 4.5 | pass |
| hero "Get early access" (mint button) | hover | #042f2e | #99f6e4 | 11.48 | 4.5 | pass |
| hero "Get early access" (mint button) | pressed | #042f2e | #99f6e4 | 11.48 | 4.5 | pass |
| hero "See how it works" (outline button) | rest | #fafaf9 | #09090b | 19.05 | 4.5 | pass |
| hero "See how it works" (outline button) | hover | #fafaf9 | #121514 | 17.59 | 4.5 | pass |
| hero "See how it works" (outline button) | pressed | #fafaf9 | #121514 | 17.59 | 4.5 | pass |
| header nav link "How it works" | rest | #a9aeaa | #09090b | 8.83 | 4.5 | pass |
| header nav link "How it works" | hover | #fafaf9 | #09090b | 19.05 | 4.5 | pass |
| header nav link "How it works" | pressed | #fafaf9 | #09090b | 19.05 | 4.5 | pass |
| switcher chip, not selected | rest | #a9aeaa | #09090b | 8.83 | 4.5 | pass |
| switcher chip, not selected | hover | #fafaf9 | #09090b | 19.05 | 4.5 | pass |
| switcher chip, not selected | pressed | #fafaf9 | #09090b | 19.05 | 4.5 | pass |
| switcher chip, selected | rest | #5eead4 | #030303 | 13.95 | 4.5 | pass |
| switcher chip, selected | hover | #5eead4 | #030303 | 13.95 | 4.5 | pass |
| switcher chip, selected | pressed | #5eead4 | #030303 | 13.95 | 4.5 | pass |
| Pause | rest | #fafaf9 | #09090b | 19.05 | 4.5 | pass |
| Pause | hover | #fafaf9 | #1a1e1c | 16.13 | 4.5 | pass |
| Pause | pressed | #fafaf9 | #1a1e1c | 16.13 | 4.5 | pass |
| "Play again" (light band) | rest | #27272a | #f3f3f3 | 13.42 | 4.5 | pass |
| "Play again" (light band) | hover | #27272a | #f4f4f5 | 13.55 | 4.5 | pass |
| "Play again" (light band) | pressed | #27272a | #f4f4f5 | 13.55 | 4.5 | pass |
| close form "Get early access" (mint button) | rest | #042f2e | #ccfbf1 | 12.84 | 4.5 | pass |
| close form "Get early access" (mint button) | hover | #042f2e | #99f6e4 | 11.48 | 4.5 | pass |
| close form "Get early access" (mint button) | pressed | #042f2e | #99f6e4 | 11.48 | 4.5 | pass |
| demo link on the dark close | rest | #ccfbf1 | #09090b | 17.66 | 4.5 | pass |
| demo link on the dark close | hover | #ccfbf1 | #09090b | 17.66 | 4.5 | pass |
| demo link on the dark close | pressed | #ccfbf1 | #09090b | 17.66 | 4.5 | pass |
| "Get early access" link in the pill | rest | #ccfbf1 | #09090b | 17.66 | 4.5 | pass |
| "Get early access" link in the pill | hover | #ccfbf1 | #09090b | 17.66 | 4.5 | pass |
| "Get early access" link in the pill | pressed | #ccfbf1 | #09090b | 17.66 | 4.5 | pass |

## Focus rings (every Tab stop, found by pressing Tab through the page)

| Surface | Ring | Ratio | Stops | Example | Result |
|---|---|---|---|---|---|
| #ffffff | outline 2px solid #b45309 | 5.02 | 1 | Skip to main content | pass |
| #09090b | outline 2px solid #fbbf24 | 11.92 | 24 | LocalNodes home | pass |
