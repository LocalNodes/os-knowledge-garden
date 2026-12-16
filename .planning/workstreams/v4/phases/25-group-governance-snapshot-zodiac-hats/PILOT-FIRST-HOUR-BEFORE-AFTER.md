# Pilot first hour: before and after, by screen

**Built record.** Branch `pilot-first-hour`, from hub main `7ea80d0c`. "Before" is main; "After" is the words as built, with file:line on the branch. Where the build differs from the plan, the row says so and the reason is under "Changes from the plan" at the end.

`P/` = `html/modules/custom/localnodes_platform/`, `I/` = `…/localnodes_import/`, `A/` = `…/social_ai_indexing/`.

## Welcome mail (organizer)

| Where | Before | After |
|---|---|---|
| `P/templates/email/localnodes-organizer-welcome.html.twig:16` | Your community's site is ready. | Your community's site is ready for you to add your documents. |

## Guide (`P/templates/localnodes-guide.html.twig`, `P/src/Controller/GuideController.php`)

| Where | Before | After |
|---|---|---|
| intro `:36` | This guide takes you from your sign-in link to your first answer with sources. | This guide takes you from your sign-in link to your first answer with sources, then to your members reading and asking. |
| step 2 `:46` | Your community already has {{ one group }}, named after it. Open it from the menu. You can rename it, or make more groups, whenever you like. | Your community already has a group named after it: {{ group name, linked to the group }}. Open it. You can rename it, or make more groups, whenever you like. |
| step 2, no group or no access `:48` (new) | *(plain "one group" link to the group list)* | Your group isn't ready yet. {{ Get help }}. |
| step 3 `:53` | In your group, open the {{ Import tab }} and choose Upload files. Choose your files, tick the box that says you have the right to share them, and press the Import button. | To add documents, open your group's {{ Import tab }} and choose Upload files. Choose your files, tick the box that says you have the right to share them, and press the Import button. Use files whose text you can select and copy: the assistant can't read image-only scans, and a very short file may be too short to use. |
| step 4 heading `:56` | Wait for search to catch up | Wait while your documents are prepared |
| step 4 `:57` | The Search status panel on the Import tab shows how many of your pages are searchable, for example "18 of 21". Search catches up in the background, usually within a few minutes. You can leave the page. | The "Preparing documents for the assistant's search" panel on the Import tab shows how many are prepared, for example "18 of 21". This happens in the background. You can leave the page and come back. |
| step 5 `:62` (assistant has a name) / `:64` (no name) | Open the AI assistant and ask something your files answer. The answer shows numbered sources. Open one to check it. When you see Sources under an answer, you got your first cited answer. | Go to your group's page. The AI assistant, called "{{ assistant name }}", is at the bottom right. It isn't shown on the Import tab. It looks for answers in the pages you can see. Ask something your documents answer. The answer shows numbered sources: open one to check it, because the assistant can get things wrong. *(without a name: "The AI assistant is at the bottom right." and the rest the same)* |
| step 6 heading `:68` (new) | (none) | Bring in your members |
| step 6 `:69` (new) | (none) | To invite people, open your group's Manage members tab, choose Add members, then Invite users. Enter their email addresses, or their names if they are already on the site, and press "Send your invite(s) by email". |
| step 6 `:70` (new) | (none) | Each person gets an email. Someone new to the site creates an account from it, signs in with the link in the welcome email that follows, then accepts under Invites, in the menu behind their profile picture. |
| step 6 `:71` (new) | (none) | Your members read the documents in the group's Topics, where each original file can be opened. To ask, they go to the group's page and use the AI assistant at the bottom right. It looks for answers in the pages each member can see. |
| help line `:94` | Stuck? Use Get help in the footer. | Stuck? {{ Get help }} is in the footer of every page. |

Links as rendered in DDEV for a site manager: group name → `/group/1/stream`, Import tab → `/group/1/import`, Get help → `/help` (Fund → `/group/1/treasury` on a web3 site only).

## Footer (`P/templates/footer/localnodes-footer.html.twig`, `P/src/Plugin/Block/LocalNodesFooterBlock.php:108`)

| Before | After |
|---|---|
| … · Site terms · Hacked or phished? | … · Site terms · Get help · Hacked or phished? |

## Get help page (new, `/help`, `P/templates/localnodes-get-help.html.twig`)

| Line | Words |
|---|---|
| title | Get help |
| `:20` | Ask your group's organizers first. They can see your group's settings and documents. |
| `:21` | Something wrong in an imported document, such as private information or a mistake? Open it and use its "Report a problem" link. That link is only on imported documents; for anything else, ask your group's organizers. |
| `:22` | Can't sign in, or the site isn't working? Email LocalNodes at hello@localnodes.xyz. *(address in `P/src/Controller/GetHelpController.php:28`)* |
| `:23` | If someone else got into your account: {{ Hacked or phished? }} *(orchestrator change 5: no "wallet" on a library-only site)* |

## Upload form and audience (`I/src/Form/UploadFilesForm.php`, `I/src/Form/ImportFormTrait.php`, `I/js/upload.js`)

| Where | Before | After |
|---|---|---|
| `UploadFilesForm.php:158` description | PDF, Word (.docx, .doc), OpenDocument (.odt), text (.txt) or Markdown (.md). Up to @limit MB each. | (same), then: For search and AI answers, use files whose text you can select and copy. An image-only scan can still be added and opened, but the assistant can't read it. A very short file may be too short to use. |
| `UploadFilesForm.php:171` (new) | (none) | A changed version of a file is added as a new document. The old one stays until you delete it. |
| `ImportFormTrait.php:138` label | Group members only | This group's members |
| `ImportFormTrait.php:139` label | Community | All site members |
| `ImportFormTrait.php:140` label | Public | Anyone on the web |
| `ImportFormTrait.php:100` description | Only members of this group. | Members of this group can read these documents. People who manage or host the site may also have access. *(plan said "these pages"; the form is about documents)* |
| `upload.js:157` button | Stop uploading | Stop remaining uploads |
| `upload.js:165` (new, the button's `aria-describedby`) | (none) | Files already uploaded will still be added. |
| run report after a stop | Not uploaded: you stopped the upload. Upload it again from Upload files. | unchanged |

## Results and progress (`I/src/Service/SearchStatus.php`, `I/src/Controller/SearchStatusController.php`, `I/templates/localnodes-import-status.html.twig`, `I/js/status.js`, `I/src/Controller/RunReportController.php`, `I/templates/localnodes-import-report.html.twig`, `I/src/Form/RefreshFromSourceConfirmForm.php`)

| Where | Before | After |
|---|---|---|
| `SearchStatus.php:161` | This looks like a scanned PDF, so its text can't be read. Members can open it, but search and the AI assistant won't find it. | This may be an image-only scan. Members can open it, but we couldn't read enough text for search and the AI assistant. Add a copy whose text you can select and copy. |
| `SearchStatus.php:162` | We couldn't find any text in this file. Members can open it, but search and the AI assistant won't find it. | We couldn't read enough text in this file. Members can open it, but search and the AI assistant may not find it. Add a copy whose text you can select and copy. |
| status panel heading | Search status | Preparing documents for the assistant's search |
| button | Refresh search status | Check progress |
| `status.html.twig:102` (new) | (none) | This checks progress. It doesn't restart anything. |
| `SearchStatusController.php:154` | @count waiting to be added to search | @count still being prepared |
| `SearchStatusController.php:159` (one line, replaces the old "no readable text" line and the plan's separate line) | 1 has no readable text and can't be searched / @count have no readable text and can't be searched | 1 of these can't be prepared: it has too little readable text (listed below). / @count of these can't be prepared: they have too little readable text (listed below). |
| `SearchStatusController.php:162` summary | @searchable of @total imported pages are searchable. | @searchable of @total documents are prepared for the assistant's search. |
| `SearchStatusController.php:169–171` all-clear | All imported pages are searchable. | All documents are prepared for the assistant's search. Try a question and open its source before you invite members. *(when some files have too little text: "All documents with enough readable text are prepared for the assistant's search. Try a question and open its source before you invite members.")* |
| all-clear trigger `:174` | every imported page indexed | nothing still waiting (files with too little text never block it) |
| `SearchStatusController.php:197` | Some pages have been waiting for more than an hour. Search updates may have stopped. Tell whoever looks after your community's site. | Some documents have waited more than an hour. Preparing them may have stopped. Use {{ Get help }} to tell the people who host this site. |
| `status.js:144`, failed check (new) | (old counts kept, no message) | Couldn't check progress. Last checked @time. Try again. |
| `RunReportController.php:317` | Search is catching up. @searchable of @total new pages are searchable so far. The rest are usually ready within a few minutes. | Your documents are added. @searchable of @total readable documents are prepared for the assistant's search so far. You can leave this page and {{ check progress on the Import tab }}. |
| `import-report.html.twig:113` | View imported pages | View the documents (in Topics) |
| `import-report.html.twig:103` | Refresh from source | Replace with the website's current text |
| `import-report.html.twig:103` link's spoken name (`aria-label`) | Refresh from source: @title | Replace with the website's current text: @title |
| `RefreshFromSourceConfirmForm.php:124` button | Refresh page | Replace page text |
| `RefreshFromSourceConfirmForm.php` cancel | Keep current version | unchanged |
| `RefreshFromSourceConfirmForm.php:100` page title | Refresh @title from Its Source? | unchanged (see changes from the plan) |
| refresh warning | This replaces the page's text … Any edits made to the text on this site will be lost. | unchanged |

## Report a problem (`I/src/Form/ReportProblemForm.php:330–348`)

| Outcome | Before | After |
|---|---|---|
| organizers and host both sent `:338` (and the honeypot `:287`) | Thanks. We've sent your report to this site's organizers and to the host. | unchanged |
| organizers only (no host address, or the host send failed) `:341` | (same "sent to … and to the host") | Thanks. We've sent your report to this site's organizers. If it's urgent, email LocalNodes at hello@localnodes.xyz. |
| host only `:344` | (same) | Thanks. We've sent your report to the people who host this site. |
| nothing sent `:333` | (same "sent") | We couldn't send your report. Your text is still below. Try again in a few minutes, or email LocalNodes at hello@localnodes.xyz. *(error; the form comes back with the text in it)* |

## AI assistant (`A/src/Citation/CitedAnswer.php`, `A/src/EventSubscriber/CitationRewriteSubscriber.php:175`, `A/src/EventSubscriber/AiServiceFailureSubscriber.php`, `A/src/Service/CitationGuardAgentRunner.php:97`)

| Case | Before | After |
|---|---|---|
| nothing found, in a group `CitedAnswer.php:20` | I couldn't find anything about that in this group's pages. Try asking with different words, or look through the group's pages yourself. | I couldn't find anything about that in this group's documents. Try asking with different words, or open the group's documents yourself. |
| nothing found, site `:25` | I couldn't find anything about that on this site. Try asking with different words, or use search. | unchanged |
| pages found, but no answer with a source survived (uncited reply, or the model echoed its tool call), group `:30` (new) | (the "nothing found" copy) | I couldn't give you an answer with a source this time. Try asking with different words, or open the group's documents yourself. |
| same, site `:35` (new) | (the "nothing found" copy) | I couldn't give you an answer with a source this time. Try asking with different words, or use search. |
| search trouble `:42` (new: search backend error, index missing, required field missing; marked at `PermissionAwareRagTool.php:525` and `SearchQuerySubscriber.php:125`; never a scope cause) | (the "nothing found" copy) | I couldn't look through the documents just now. Wait a moment, then ask again. If it keeps happening, use Get help at the bottom of the page. |
| denied, nonexistent, malformed or forged group | (the "nothing found" copy) | the "nothing found" copy, byte-identical |
| guard fallback `:47` (any guard reason) | I couldn't find a source I can point you to for that, so I won't guess. Try asking with different words, or look through the group's pages yourself. | I couldn't finish an answer with sources this time, so I won't guess. Ask again, or look through the documents yourself. |
| quota or setup failure `:52` (kind recorded by `AiServiceFailureSubscriber.php` from the AI exception event, after the other listeners, and not when one of them answered in the call's place; shown by the rewrite or by the guard) | Something went wrong and I couldn't answer. Wait a moment, then ask again. | The assistant isn't available right now. You can still open and read the documents. If this keeps happening, use Get help at the bottom of the page. |
| rate limit, bad request, request error, default, network | Something went wrong and I couldn't answer. Wait a moment, then ask again. | unchanged |
| chat input placeholder, group `A/social_ai_indexing.module:149` | Ask a question | Ask about documents in @group *(orchestrator change 6)* |
| chat input placeholder, elsewhere `:150` | Ask a question | Ask about pages on this site |
| under the chat input `A/templates/ai-deepchat.html.twig:60` (new, always shown) | (none) | Your question, and passages from pages you can see, are sent to the AI service to write the answer. *(orchestrator change 4)* |

**Item 3 (orchestrator change 3), the forged-scope check.** The unavailable reply is chosen only from the failure kind the AI exception event recorded for this run (`SourceRegistry::serviceFailure()`); nothing about the group, its id or the person's access goes into that choice. So a forged or denied group and a real one get the same unavailable reply when the provider's quota runs out on the first call, and the same "nothing found" reply otherwise. The kernel test `HonestNoAnswerTest::testUnavailableOnTheFirstCallIgnoresTheScope` checks it: a forged scope plus quota on the first call gets exactly the reply a real group plus quota gets. After retrieval the same holds: the failure kind is checked before anything about what retrieval returned (`CitationRewriteSubscriber.php:176`), so a quota failure on a later call gives the same words whether the search found the asker's own permitted pages, nothing, or was denied. When it does follow a search that found pages, those are pages the asker may read, which a normal answer would show anyway. The subscriber records the kind only and logs nothing, since the provider's error text can repeat the member's words. `SourceRegistry::reset()` clears both the search-trouble flag and the failure kind at the start of each run.

## Search page AI overview (`A/src/Plugin/Block/AiOverviewBlock.php:86`, `A/js/ai-overview.js:186`)

| Where | Before | After |
|---|---|---|
| on the search page, outside the overview panel (new) | (none) | Your search words, and passages from pages you can see, are sent to the AI service to write an overview. |
| panel disclosure | Written by AI from pages you can see. Check the sources. | unchanged |
| spoken when the panel is ready | AI overview. Written by AI from pages you can see. Check the sources. | AI overview. Written by AI from pages you can see, using your search words. Check the sources. |

## Changes from the plan

1. **Item 3 scope.** The unavailable reply depends on the failure kind alone (see above), so a forged scope cannot be told apart from a real one by the reply.
2. **A model's own "nothing relevant" with sources found** keeps the "nothing found" copy, not "couldn't give you an answer with a source": the model looked and said so, which is the honest reply.
3. **Echoed tool calls and uncited replies** use the new "couldn't give you an answer with a source" copy (pages were found, nothing citable survived).
4. **Search status, too-little-text line.** One line that says these files can't be prepared and why, "(listed below)" because the list sits under the counts, instead of the old line plus a second new line.
5. **All-clear trigger.** Shows once nothing is still waiting, so files that can never be prepared don't hold it back. When there are such files, the all-clear says "All documents with enough readable text", so it doesn't claim the scans (Codex review).
6. **The too-little-text list's label** (`no_text_label`, `SearchStatusController.php:172`) now reads "See documents that can't be prepared (@count)", matching the panel's other words; the plan didn't list it.
7. **Refresh page title kept** ("Refresh @title from Its Source?"): the plan changed only the link and the button. The title still says plainly what the page does, and the warning under it says the text is replaced.
8. **Group placeholder** is decoded from HTML entities before it goes into the chat's settings, so a group called "Bread & Roses" doesn't read "Bread &amp; Roses". The settings JSON carries no quote, tag or ampersand (`ChatInputTest` checks a hostile group name).
9. **Overview notice placement.** The line is rendered by the overview block outside the panel, because the script removes the panel when no overview comes back (`OverviewNoticeTest`).
10. **Manage members is named, not linked**, in guide step 6. Open Social's Manage members page checks access against the current page's group, so from `/guide` the link is forbidden even for the site manager. The template comment says so.
11. **Step 6 is three paragraphs**: invite, accept, read and ask, from the walkthrough below.

## DDEV walkthrough (11-11)

A site manager uploaded a PDF, invited a new address through Manage members > Add members > Invite users, and the invitee joined, read and asked.

- Upload page shows the new advice and the new-version note. The run report showed the "Your documents are added" line on the first run; a second upload of the same file showed no catching-up line (nothing new to prepare).
- Invite: status "Invite sent to …". Mail subject "‹organizer› has invited you to join a group on ‹site name›", with a link to `/user/register?invitee_mail=…&destination=…/accept`. Drupal drops the absolute `destination`, so after registering the new member is not taken to the accept page. The email field is filled in and read-only; the form asks for email, username and the terms.
- After registering: "A welcome message with further instructions has been sent to your email address." The member isn't signed in yet. The welcome mail's one-time link signs them in and asks for a password.
- The account menu shows "Invites 1". The accept page says "Accept invitation and join group …" with a Join button, then "You have accepted the invitation."
- Group tabs for an organizer: Stream, About, Events, Fund, Topics, Votes, Import, Members, Manage members. Topics lists the imported document; its page shows "Source: uploaded file …pdf", "Report a problem with this page", and the original file opens (200, application/pdf).
- On the group page the chat input reads "Ask about documents in ‹group›", and the AI service line shows under it once the chat is opened.
- DDEV's AI provider is a canned stub from the accessibility lane, and no Gemini key is set, so the question got the guard fallback (reason `max_loops`). That is the stub, not product behaviour; nothing reached live Gemini. Opening an answer's source is covered by the canned Playwright run (`tests/a11y/import-run.spec.ts`).

Follow-ups filed as launch-gate todos in `.planning/todos/pending/` (2026-11-11-pilot-*).
