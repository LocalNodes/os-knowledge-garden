# Cut walk: the fund and vote pages, signed in, after each cut

**How to fill a pages file** (`tests/walk/cuts/<cut name>.pages`, one per cut; `cut-1126a.pages` is a filled example):
1. One line per page the cut adds or changes: `<member|organizer|both> /path [/neighbour]`. `{group}` is the walked group's id, and the neighbour is a page of the same kind (a group tab against `/group/{group}/treasury`).
2. A page that looks different to the member and the organizer gets two lines, one per walker, each with its own screen.
3. Under it, indented: `canvas <desktop screen> [<phone screen>]`, from `lead-handoff/chief/APPROVED-CANVASES-1126.md`. A path is relative to `~/Code/localnodes/lead-handoff` or to the repo. Use a PNG, or an HTML canvas with its route (`…/25.3-CANVAS.html#roster`, `p44-canvas/index.html#s2`).
4. `state <words>`: the state the screen shows. Seed or pick a walked group in that state, or the comparison means nothing.
5. `word <text>`: every sentence or label a visitor reads on the screen, one per line, copied exactly. Leave out names, counts and the group's name, which change with the site.
6. `control <label> [-> /path]`: every link, button, checkbox or radio. Give `-> /path` when the screen says where a link goes.
7. `named <word or control> -- <reason>`: a difference kept on purpose. The reason is required, and the line is shown as a NAMED CHANGE.
   Walkers beyond `member` and `organizer` (existing-site leg, from cut 1126d): `approval-member` and `approval-organizer` (a member and the organizer of `{approval_group}`, the lowest-id group whose every way in needs approval; who decides there is read back before and after one cron run, `approval.txt`); `admin-none`, `admin-runs` (given the organizer's own roles in `{group}`) and `sitemanager`, made on the throwaway site (`people.txt`). `{round}` is an open decision in `{approval_group}` that both its walkers decide on (opened by its member when there is none).
   `{site_page}`, `{open_topic}`, `{closed_topic}` and `{post}` are read from the `REPORTS_JSON` line the cut's own seed prints (`WALK_SEED_AFTER`).
   `{members_only_group}` is the lowest-id members-only group, read back from the site after the cut's own seed (never by its name); the summary prints `members_only_group: gid=<n> visibility=members`, and the leg fails when a pages file names it and the site has none.
   `first-account` is the site's first account (uid 1): it only opens pages, and an `action` line under it is refused. `{member_uid}` is the walked member's account id (another person's account form is `/user/{member_uid}/edit`).
   Under any page: `expect open` (it answers and stays on its path), `expect refused` (403), `expect sent away` (it answers 200 at another address than the one asked for), `expect field <css>` and `expect no field <css>` (a form field that must or must not be on it). Any `expect` line may start with `fresh` or `moved`, and then applies only on that kind of site: `existing.sh <cut> <cut>` installs from the cut itself (fresh); `existing.sh <cut before> <cut>` moves a site (moved). Each is a `page:` line in `steps.txt`; a miss is a `NOT AS EXPECTED` line and fails the leg.
   `expect not found` passes only when the page answers 404 (a members-only group's pages for someone outside it); the 404 then does not fail the leg, and any other answer is a `NOT AS EXPECTED` line.
   A people-list step, under `/admin/people` only: `action <bulk action>` ticks the first person, chooses the action and presses Apply; `expect not offered`, `expect no action <label>` (another action that must not be offered), `expect choices none`, `expect choices {group}` and `expect message <text>` say what must happen; `submit <button>` presses that button with no group chosen. A form naming a group is never sent, so nobody is added. Each step is a `step:` line in `steps.txt`; a miss is a `NOT AS EXPECTED` line and fails the leg.
8. No approved screen: leave out `canvas`, and the page is compared with its neighbour only ("no approved screen").
9. For an HTML canvas, a first run saves the screen's own text beside its drawing (`…-canvas.txt` in the walk's folder). Copy the words from there.
10. Run `tests/walk/existing.sh <cut before> <cut> <cut name>`. Any NOT AS CANVAS or BROKEN LOOK line stops the hand-over. Each "look required" line is a person's comparison of the beside picture.

**What it opens:** one group's home, fund, a payment, a payment ready to send (is a send button shown?), the site's payments list (`/admin/content/safe-transactions`; there is no per-group one), the votes list, a vote, the voting members and set-up pages, and, where the commit has them, the decisions list, a decision and the group set-up page. The signed-out front page comes first.

**Who walks:** five people.
- **member:** a plain member of the group.
- **outsider:** signed in, in no group.
- **sitemanager:** has the site manager role, in no group.
- **administrator:** has the administrator role, in no group.
- **organizer:** the group's manager.

**The members-only group:** the three people in no group also open a members-only group's address, about, members, stream, rules and rules acceptance pages. There is no expectation for these: each line says what the page gave. If a member's name, the group's topic or its rules name reaches any of them, it goes at the top of `summary.txt`, with a PASS or SEEN line per walker. It fails the run for the outsider and the site manager; the administrator is recorded only, until the laptop lead rules.

**What it writes:** `<out>/<person>/<nn>-<page>.png` and `seen.txt` for each person, ending with that person's SUMMARY line. `seen.txt` gives the status, the h1 and the page's messages. For non-members it also gives any group name, payee, proposer or purpose found in the page source. `<out>/summary.txt` gathers every line. The walk is read-only: it stops every request a page makes that isn't a GET, and every WebSocket.

**Local (after a cut):** `tests/walk/local.sh <commit> <cut name>` builds the image from that commit. It brings it up on `127.0.0.1:38080` with no outside network, seeds it (`tests/a11y/seed.php`, `seed-governance.php`, `tests/walk/seed-walk.php`), walks it and stops it. Screenshots go to `test-results/walk/<cut>-<sha7>/`.

**Existing site (every cut):** `tests/walk/existing.sh <cut before> <cut> <cut name>` installs a local site from the cut before, then starts it on the new cut, as a redeploy does.
- **Older starting point:** `WALK_INSTALL_FROM=<commit>` installs from an older commit first, for a site as old as staging's.
- **Module check:** the module list is read back. The leg fails if an enabled module requires a module that is off or missing.
- **Site roles inside groups:** after the start on the cut, the leg reads back what the platform's install step (`_localnodes_platform_protect_private_groups()`) leaves. The site manager and content manager roles must not be admin roles. Every group role tied to them, in each group type and in the outsider and insider scopes, must not be an admin role and must hold no permissions. Otherwise the leg fails with one `SITE ROLE IN GROUPS:` line naming the role and what it holds (`site-role-group-roles.txt`). Finding no such group role fails too. Why: in open groups, this step is what keeps a site manager who is outside a group away from its fund pages. The fresh walk (`local.sh`) has no read-back step, so it does not run this check.
- **The administrator role:** read back before and after the start on the cut (`admin-role-before.txt`, `admin-role-after.txt`, one line each in the summary): whether it is an admin role (one that holds every permission whatever is stored), how many permissions it stores, and, where the code has the administrator's fixed list, how many of the stored ones that list withholds or does not classify (its `withheldReason()` and `unclassified()` over every stored permission). On a moved site any change fails the leg (`ADMIN ROLE CHANGED`): the role stays as the cut before stored it. A cut that turns on a module whose permissions the role's fixed list allows names what the role gains by the move (`WALK_ADMIN_GAINS`, permission names separated by `|`). The role must then gain exactly those: one more, one fewer, one taken away or a changed `is_admin` fails the leg, and each is named in full (`walk_admin_role_change` in `lib.sh`; its self-test is `bash tests/walk/admin-role-change.test.sh`, no site needed). On a fresh site of a cut with the fixed list, an admin role or a stored withheld or unclassified permission fails it (`ADMIN ROLE:`).
- **A module turned on after the pages** (`WALK_ENABLE_AFTER=<module>`, a module that is off): its state is read back before and after, the administrator role is read back again (`admin-role-after-module.txt`), and with `WALK_PAGES_AFTER_ENABLE=<pages file>` those pages are opened again into `after-module/`. Recorded only (`enable-after.txt`, in the summary); PASS or FAIL does not change.
- **A seed after the start** (`WALK_SEED_AFTER=<PHP script in the repository>`): run once on the throwaway site after the start on the cut, as `drush php:script`, with `WALK_GROUP`, `WALK_MEMBER` and `WALK_ORGANIZER` set; what it prints is kept in `seed-after.txt` and its `SEED AFTER`, `REPORTS_JSON` and `READBACK` lines go into the summary. The leg fails when the script fails.
- **The cut's pages:** listed in `tests/walk/cuts/<cut name>.pages`, one line each as `<member|organizer|both> <path> [<neighbour>]`, with the page's approved canvas on indented lines under it (below). They are opened as a group's member and its organizer, at desktop and phone width (390 px). The leg fails if one answers 404 or a server error.
- **Result:** `summary.txt` starts with `EXISTING-SITE LEG: PASS` or `FAIL`, then the start's literal module lines and the page answers.

**Acting leg (local only):** `WALK_ACTING=1 tests/walk/local.sh <commit> <cut name>` runs `tests/walk/jobs.spec.ts`, which acts as the people `tests/walk/seed-jobs.php` makes: a member reports a post through the dialog, the site manager removes a reported post, closes a report, blocks a person and edits a site page written by another account, the organizer removes and closes reports on the group's Reports tab, and the refusals inside a members-only group are tried. Every result is read back by drush, never taken from a page's own message.
- **Local only:** `playwright.config.ts` selects `jobs.spec.ts` only when `WALK_ACTING=1`, `WALK_MODE=local` and the base address is exactly `http://127.0.0.1:<WALK_PORT>`; the spec checks the same again and refuses anything else. The read-only walk and the existing-site leg never select it.
- **Its own site:** made from a content pack (`localnodes_demo_packs` with `WALK_PACK`, default `lanternrow`), under the project `walk-jobs-<sha7>`. The demo content module drops every status message while it is on, so a confirmation line cannot be counted on a site that has it; the start script turns it off once a pack is in. `pack-readback.txt` reads back that both are off and what the pack put in. `compose.walk.yaml` takes the demo module and the pack from `WALK_DEMO_MODULE` and `WALK_DEMO_PACK`, defaulting to the read-only walk's own `neighbors_demo`.
- **Bring it up only through `local.sh`:** `site.sh up` does not pass the two pack settings, so it would recreate the container on `neighbors_demo`, and the start script would turn the demo content module back on. `site.sh stop` is safe.
- **Re-running:** on a site kept up (`WALK_KEEP_UP=1`) the seed puts the state back first (removed items made again, closed reports open, the blocked person active, the site page's first title).
- **Writes** (in `WALK_OUT`): `jobs.txt` (each page opened: who, address, answer, h1, messages), `readback.txt`, `results.txt` (PASS or FAIL for each job and refusal), `pictures/` (each screen at 1280 and 390 wide) and `beside/` (the approved screen on the left, the built page on the right).
- **A close address's token:** it is made as the page tests make it, from the seed in the visitor's own session, so a refusal asked with it proves the rule and not a missing token. The leg first shows that the method gives the very token the site puts on its own link. It is never printed or kept.
- **One report on a site kept up:** `tests/walk/report-once.mjs` makes one report through the dialog as one member and counts the sentence after it (the existing-site leg's own site, made with a demo module, shows none).

**Networks of stopped sites (11-26):** the networks of a stopped walk site may be removed, to free Docker's address pool.
- **Bringing a site up:** when a container of the project is joined to a network that no longer exists, `local.sh`, `existing.sh` and `site.sh up` recreate its containers on new networks. Volumes are kept. The check compares the network ids the containers stored, so networks remade under the same names by a plain `docker compose up` still count as missing. After a recreate, `site.sh up` puts the walk's `settings.local.php` back on a site that `local.sh` set up.
- **Stopping a site:** after stopping a site, all three remove the project's own two networks (`<project>_walk`, `<project>_walk-edge`) by name, once no running container is attached and only if the network carries the project's own label. With `WALK_KEEP_UP=1`, `local.sh` and `existing.sh` leave the site running, networks included; `site.sh stop` always stops.
- **`tests/walk/site.sh up|stop <commit> <project>`:** brings one existing walk site up for a look or a read-back between runs, or stops it.

**The look:** every page the cut adds or changes is also looked at.
- **Why:** the 1126a Decisions page answered 200 with no group header, its tab out of view and its title under a card. The answer-only walk passed that screenshot.
- **Automated checks:** each page is compared with a neighbouring page of the same kind (a new group tab against the Fund tab):
  - the group header is there;
  - the page's own tab is active and in view;
  - the title is visible and nothing painted covers it.
- **Nothing fixed over the page on a phone** (the laptop lead, 11-26): at 390 px, on every page the pages file lists and for each walker, no fixed control (or sticky one while it is stuck) may cover a heading, a tab, a link or a button. The assistant button is the main case.
  - **The administration theme's sticky page title** (`header.region.region-sticky`, on `/admin` pages only): the rows scroll under it by design (the laptop lead, 11-26), so it is not counted once the page is scrolled to its end. At the first screen it is still checked like any other bar.
  - **Its sticky table header** (`table.gin--sticky-table-header`, the column heads of a long table such as `/admin/people/permissions`, on `/admin` pages only): the same ruling and the same rule.
  - **Left out:** the site's top bar, a full-width bar on the top edge, because content scrolls under it by design. A control is measured by its painted parts, so a see-through wrapper does not count. A hit counts only where the browser paints the control on top.
  - **The rule in one sentence:** nothing is covered where the page rests, and nothing is hidden at its end; a floating control passing over content while scrolling is not a broken look.
  - **When:** at the first screen and at the end of the page, once the controls have stopped moving (up to 3 seconds). At the end, no text line may be under a control, and the last text line must end above it.
  - **Result:** each overlap names the control and what it covers, in a `BROKEN LOOK: ... OVERLAP ...` line, and **fails the leg**. Unlike the other look checks, this one is not compared with the neighbour.
  - **Not covered:** controls inside a shadow root or an iframe, and desktop width. A person's look covers these.
- **BROKEN LOOK:** a check the new page fails and its neighbour passes is a BROKEN LOOK line at the top of `summary.txt`.
- **Looked at by a person:** a script can't judge everything, such as overlap at desktop width or partway down a phone page, whether the title reads well, or whether there is a clear next action or a sentence saying who can act. So `look.txt` has a "look required" line for every page, walker and width, naming the screenshots. A person looks at each one.
- **Hand-over:** a cut with a BROKEN LOOK line is not handed over.

**The approved canvas is the acceptance test** (the owner, 11-26). A built page is compared with the screen the owner approved, not only with its neighbour. The approved canvases and their paths are listed in `lead-handoff/chief/APPROVED-CANVASES-1126.md`.
- **The pages file names the screen.** Indented lines under a page give:
  - `canvas <desktop screen> [<phone screen>]`: the approved screen, found under `WALK_CANVAS_DIR` (default `~/Code/localnodes/lead-handoff`) or the repository. It is a PNG, or an HTML canvas with its route (`#roster`, `?shot=member&frame=phone`), drawn at 1280 and 390 px. Requests beyond the file and page WebSockets are stopped. A worker inside a canvas is not covered, so only an approved canvas from this project is drawn;
  - `state <words>`: the state the screen shows. The walk's page must be in that state, or the comparison means nothing;
  - `word <text>`: every word a visitor reads on that screen, one per line;
  - `control <label> [-> /path]`: every link and button, and where a link leads;
  - `named <word or control> -- <reason>`: a NAMED CHANGE, a difference kept on purpose, with its reason.
  `tests/walk/cuts/cut-1126a.pages` shows the format.
- **Beside the screen:** for each page, walker and width, the walk draws one picture with the approved screen on the left and the built page on the right (`<walker>-<page>[-phone]-beside-canvas.png`). An HTML canvas's own text is saved beside its drawing (`…-canvas.txt`), to help list its words.
- **Automated:** each listed word must be on the built page, with spaces and quote marks folded. Each listed control must be a link, button, checkbox or radio whose text or label holds the label, with the same folding. A control must be visible; a checkbox or radio counts through its visible label. A control listed with `-> /path` must be a link on this site that leads to that path, with the same query and `#` part when the list gives them. The checks read the page itself, before the walk opens its neighbour. The walk is read-only, so nothing is clicked.
- **NOT AS CANVAS:** a missing word or control, a link that leads elsewhere, a page that did not open, or an approved screen that was not found. Each is a NOT AS CANVAS line at the top of `summary.txt` (from `canvas.txt`), unless a `named` line gives it as a NAMED CHANGE.
- **A person looks at the rest.** A script cannot judge the layout, a word the list leaves out, or what a button does when used. `canvas.txt` has a "look required" line for each page, walker and width, naming the beside picture. A person compares the two and sorts every difference in layout, words and controls. Each one is fixed before hand-over or added to the pages file as a `named` line with its reason.
- **No approved screen:** a page with no `canvas` line falls back to its neighbour. Its line says "no approved screen".
- **Hand-over:** a cut with a NOT AS CANVAS line, or a difference a person found that is neither fixed nor named, is not handed over.

**Todo before the existing-site leg is trusted beyond a local build** (Codex, LOW, unlikely):
- A same-origin request that redirects to an outside host is followed without the request guard seeing it.
- The site's own Apache log keeps the one-time sign-in paths. These are throwaway local accounts, and the links are used up.

**Live (against a deployed site):** from a checkout with `npm ci` done:

```
export WALK_MEMBER_USER=... WALK_OUTSIDER_USER=... WALK_SITEMANAGER_USER=... WALK_ADMINISTRATOR_USER=... WALK_ORGANIZER_USER=...
read -rs WALK_MEMBER_PASS && read -rs WALK_OUTSIDER_PASS   # likewise _SITEMANAGER_, _ADMINISTRATOR_, _ORGANIZER_PASS; not echoed, not in history
export WALK_MEMBER_PASS WALK_OUTSIDER_PASS
WALK_MODE=live WALK_BASE_URL=https://<site> WALK_GROUP_PATH=/group/<id> WALK_NAMES="First Last,First Last" \
  WALK_OUT=~/walks/<site>-$(date +%m%d) npx playwright test -c tests/walk/playwright.config.ts
```

- **Accounts:** they must exist and sign in through the name-and-password form at `/user/login`. Without the form, the walk stops and says so. Member and outsider are required; a walker whose `_USER` is unset is listed as not walked.
- **Names:** `WALK_NAMES` (required) holds the display names in that group's payments and votes. Don't list the walkers themselves. `WALK_PUBLIC_NAMES` lists the group's managers, whom its about page shows: they are reported, not failed. Any other name in a non-member's page fails the walk. That covers the page's source as served and as rendered, its visible text, and the page a refusal sends the walker to.
- **Optional:**
  - `WALK_READY_PAYMENT_ID`, `WALK_PAYMENT_ID`, `WALK_VOTE_ID` and `WALK_DECISION_ID` pick those pages. Without them, the walk takes the first link of each kind on the member's pages.
  - `WALK_CLOSED_GROUP_PATH`, `WALK_CLOSED_NAMES` and `WALK_CLOSED_TOPIC` add a members-only group.
- **Secrets:** passwords are read only from the environment. They're never printed, there's no trace or video, and the sign-in page is never screenshotted.
