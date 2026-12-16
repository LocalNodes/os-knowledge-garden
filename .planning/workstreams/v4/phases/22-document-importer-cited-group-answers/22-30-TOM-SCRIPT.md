> **Superseded 2026-11-07:** Tom is out of all verification loops. 22-30 now uses automated evidence and a two-model review (see 22-30-PLAN.md); the unaided check is carried to Phase 24. Kept for reference only.

# 22-30: Tom's walkthrough script (draft, 2026-11-06)

There are two parts. Part A is a short accessibility pass with the keyboard and VoiceOver; it can run tonight. Part B is the unaided import test. By design (D-05) Tom gets only the goal, never steps, so it waits for 22-27's day 4 to finish. Nothing here makes new AI calls, except Part B's last step and the S7/S8 rows, which run after day 4.

## Getting there from the laptop

The test sites run on the desktop. Open a tunnel once, in a Terminal on the laptop, and leave it running:

```
ssh -N -L 33000:127.0.0.1:33000 desktop-dev
```

Then browse to the addresses below in Safari on the laptop. To log in, ask Claude for a one-time login link. The command it runs is `ddev drush uli --name=<user> --uri=<site>` in that site's folder on the desktop.

| Site | Address | Log in as | When |
|---|---|---|---|
| Accessibility site (fresh install, no AI key) | http://fresh3-a11y.ddev.site:33000 | `a11y-steward` (the organizer) | now |
| Eval site (seeded, AI key) | http://fresh3-desk.ddev.site:33000 | `fictional_steward` / `fictional_p_mem` | only after 22-27 day 4 |

Note: if 22-29 has reinstalled the accessibility site for its dblog check, re-seed it first (the a11y suite's global-setup does this). Group numbers may change; Claude confirms them before Tom starts.

## Part A: keyboard and VoiceOver (about 30 to 40 minutes)

Do every step twice: first with the keyboard only (Tab, Shift+Tab, Enter, Space, Esc, no mouse), then with VoiceOver on (Cmd+F5). Each time, check three things:
- you can always see where the focus is;
- the order follows the page from top to bottom;
- every button and link says what it does.

Then check the page at 200% zoom (Cmd +) and in a narrow window (about 320 px wide), with no sideways scrolling.

1. **Import tab (S1).** On the accessibility site, go to `/group/3/import` (A11y Empty Garden). You should see an empty tab that says how to start, with two ways in: files and web pages. Then go to `/group/1/import`, which has imports on it, and check that the lists and pager can be reached by keyboard.
2. **Upload files (S2).** Go to `/group/3/import/files` and press the main button with nothing chosen. Expected:
   - an error summary at the top, announced once, whose link moves focus to the problem field;
   - when you add a file from `html/modules/custom/localnodes_import/tests/fixtures/import/files/` and tick the rights box, upload progress is spoken no more often than every 5 seconds.
3. **Web pages (S3).** Go to `/group/3/import/web`. Submit it empty, then with one address. The error and the filled states behave like step 2's.
4. **Run and report (S4).** After an upload, the run page shows progress and then the report. With VoiceOver, use the rotor (Ctrl+Option+U) to reach the report table, and check that the column headers are read out with each cell.
5. **Refresh from source (S4).** On an imported Topic, open "Refresh from source". It's a page, not a pop-up. Check that focus starts on its heading and that "Keep current version" takes you back to the Topic.
6. **Status lists (S5) and Source box (S6).** Back on `/group/1/import`, check that "N of M searchable" and the pager are read clearly. Then open one imported Topic. Its Source box should name where the content came from (a file or a web page), and its link should be read out with its destination.
7. **Chat and overview (S7, S8). After day 4.** On the eval site, as `fictional_p_mem`:
   - **Chat:** open the AI assistant in the P2P demo group (`/group/4`) and ask "What does bioregionalism organize life around?". Each citation number should be read as "Source 1" and so on, and the Sources list should follow the answer.
   - **Overview:** on `/search/all/bioregionalism`, the overview should be announced once when it loads.

Tell Claude the result of each row (pass or fail, plus what you heard or saw). Claude records them in `22-A11Y-MANUAL.md`.

## Part B: unaided import (after day 4, about 20 minutes)

8. **Claude prepares it.** Claude makes a new empty group on the eval site with Tom as its organizer, then gives Tom only this goal: "Bring your group's documents in: the files in that folder, and these five wiki pages. Then ask the group's assistant one of the DEMO-SCRIPT questions." Tom gets no instructions about the screens. That's the point of the test.
9. **Tom does it alone** and notes every moment he hesitated, guessed, was surprised, or saw jargon. The five P2P wiki addresses are expected to say "This site blocks automatic imports…" (D-23). Note whether that message told you what to do next.
10. **Things to look at along the way:**
    - where the date on the group stream's "N documents added to this group" post leads. As the organizer it should open that run's report; as an ordinary member (`fictional_p_mem`), the group's Topics list.
    - that the refresh confirmation is a page, not a pop-up.

Tell Claude "walkthrough done" and paste the notes. Claude records them in `22-WALKTHROUGH.md` and fixes or answers each one (22-30 Task 3).

## What needs day 3 and day 4 first

- **Steps 1 to 6:** none. They run on the accessibility site, which has no AI key and isn't the eval site.
- **Step 7:** needs day 4 done. It asks real questions on the eval site, and the eval site must stay unchanged until RQ-13 has run.
- **Steps 8 to 10:** need day 4 done. Importing into the eval site adds content and uses the AI key for indexing.
