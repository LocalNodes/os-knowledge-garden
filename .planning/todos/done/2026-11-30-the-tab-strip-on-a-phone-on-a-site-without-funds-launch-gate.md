priority: P2 | cluster: look
created: 2026-11-30
title: On a phone, the group's tab strip on the rules page shows two clipped rows in the pictures of a site without funds
source: cut 639228d7ffb639f2876c6dbb44207798c8d82a84 (drawing compare, second round, test 16); pictures phase-61-first-390.png, phase-61-unchecked-390.png, phase-61-accepted-390.png, and for comparison phase-61-tabstrip-stream-resized-390.png, phase-61-tabstrip-events-phone-390.png, phase-61-tabstrip-rules-phone-390.png in lead-handoff/questions/.

In the three phone pictures of the site without funds the strip shows two clipped rows (Stream and About over Topics and Decisions), no tab is marked and Rules is out of view. The drawing shows one row with Rules marked.

Not shown elsewhere: the six tab strip pictures (Stream, Events and the rules page, each in a page narrowed after it loaded and in a phone-sized page) and every other phone picture of this cut show one row with the active tab in view. The earlier look into it did not reproduce the clip, so it is not traced to our markup or to a stock file, and it is not called a picture artifact either.

One fact for whoever picks it up: the three clipped pictures come from the site-without-funds driver, which loads the page at 1280 wide and narrows the window just before the picture. In those three the group's hero title is also larger on three lines and the page heading sits flush with the card, unlike every other phone picture, so the page may not have finished reflowing. Take the same pictures after waiting for the strip, on a phone-sized page, and see whether the clip stays.

A person is not stopped by it: the member is already on the rules page with its accept button; only the strip's Rules tab is out of view.

Partial work: none.

Gate read, 2026-11-30: the first Codex pass of ref 17b1de8d4278db27413e21c0886bb36bb4a5729c rates this MEDIUM (hides navigation); the second pass rates it LOW. Both ratings are kept as given; the cause is still not found.

## Resolved for the tested path (2026-12-05)

Resolved by a narrow live check, as the owner asked (drop the concern if the phone check passed). Evidence is on the Phase 61 landing and acceptance item in Orca, including the recording phase-61-rules-tab-swipe.mp4.

- Site and code: the Creekside test site without funds, on an untouched image labelled 639228d7ffb639f2876c6dbb44207798c8d82a84, with runtime paths matching the Phase 61 landing.
- Path tested: a fresh, verified newcomer joined the group in a 390 x 844 touch viewport. On the load after Join the tab strip was one row. A swipe moved Rules out of view, a swipe back brought it into view, and a tap opened Rules.
- What this resolves: the phone tab strip on a phone-sized touch page, on that path. The clipped pictures above came from a desktop browser window narrowed to 390 px after the page loaded; both observations stand as recorded, and the resolution covers only the tested path.
- Left as it is: the order of the stock acceptance card on a phone is low priority, and any layout change there is optional.

The original observation, the pictures in lead-handoff/questions/ and the gate's ratings above are kept unchanged.
