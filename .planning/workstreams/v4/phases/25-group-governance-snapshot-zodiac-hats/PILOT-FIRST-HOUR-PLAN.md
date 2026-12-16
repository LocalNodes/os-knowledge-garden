# Pilot first hour: plan (audit items 1, 3, 4, 5, 7, 8, 9)

**Status: PLAN ONLY, nothing built. Revised after Codex rounds 1 and 2 (both PLAN FIX; round 2's two findings applied, circuit breaker reached).** Written 2026-11-11 by the Phase 25 lane from the orchestrator's 09:19 entry in `25-ORCH-INBOX.md` and `.planning/research/PLAIN-WORDS-AUDIT-LIBRARY-1111.md` (the audit). Proposed wording, line by line, is in `PILOT-FIRST-HOUR-BEFORE-AFTER.md`. It becomes the final record once built.

## Codex round 1: PLAN FIX, and what changed

| # | Codex finding | Where the plan answers it |
|---|---|---|
| 1 | `aborted` and `index_not_allowed` still read "nothing found" | Item 3: a table of every zero-source cause; the scope-independent ones get the search-trouble copy, and scope causes stay identical to no result |
| 2 | Quota/setup copy via YAML may never fire | Item 3, point 4: round 2 captures the typed cause from `AiExceptionEvent` into the per-request registry; the guard shows the unavailable copy; tests before and after retrieval |
| 3 | Partial sends | Item 7, point 4: successes tracked per category, NULL counts as not sent, zero successes take precedence |
| 4 | Failure loses the form | Item 7: `setRebuild()`, with a test that the text is kept; honeypot and flood as regression controls |
| 5 | Topic pages have no group context | Items 1 and 5: ask from the group page; ordinary-member walkthrough; todo 6 |
| 6 | "Ready" overstates the count | Item 5: "prepared for the assistant's search", the timing claim dropped; round 2: the two totals explained separately, "all done" counts unreadable files as finished |
| 7 | Disclosure vanishes with the panel | Item 8: a lasting line by the search box, the spoken text updated, a test with no panel |
| 8 | Wording | "looks for answers in", the audit's "may also have access", "image-only scan", short-file warning, report link on imported documents only |
| 9 | Stop message overwritten | Item 9: explained beside the button before pressing; the report already lists stopped files, so that todo is dropped |

## What this fixes, in one paragraph

These are the first hour's wording and link problems for a co-op organizer and the first ten minutes for a member, on a library-only site (web3 off):
- the guide stops before any member reads or asks anything;
- three different failures all tell a house "I couldn't find anything about that";
- scans are accepted without warning;
- "finished importing" does not connect to "ready to ask";
- the guide points at a "Get help" link that does not exist;
- a report says "sent" before it knows;
- audience labels blur this group and everyone signed in;
- "Stop uploading" and "Refresh from source" do not say what they do to the house's records.

Two items change behaviour, not just wording: 3 and 7. Each of those gets a test that fails first.

## Source check (done before writing)

Every audited line was re-found on **hub main `1126f8b3`**. Line numbers match the audit (which read the 22.2 lane's `export-library` checkout), except the extractor's `MIN_TEXT_LENGTH`, which is at line 45, and the status summary, at `SearchStatusController.php:160`. One other difference: on hub main the footer's "Hacked or phished?" link sits in `localnodes_platform` (`LocalNodesFooterBlock`), not only in `localnodes_web3`, and it shows on every site. That follows Tom's 2026-11-09 ruling (a short help page on every instance, linked in the footer; 22.1-RULINGS-1108.md). **This plan does not remove or hide it;** see question Q2.

## Rules carried from the 09:19 entry

- Branch `pilot-first-hour` from hub main in `/home/dev/Code/localnodes/fresh3-p25`, DDEV `fresh3-p25`.
- Config changes go in module `config/install` or `config/optional`. No update hooks, nothing in the entrypoint, no `cim`.
- Tests change with the strings. Nothing is deleted or loosened to pass.
- Comments in plain words, with no plan ids and no names.
- Wording follows the audit's vocabulary proposal ("Documents", "Add documents", "Preparing documents for the assistant", "Check progress", "This group's members / All site members / Anyone on the web", "AI assistant"). The exception is where the proposal would blur a safety fact (who can read, what goes to the AI service, that a source is a way to check and not a seal).
- Not touched (other lanes own them):
  - the site terms template and "Draft for review" (22.2 lane and the lawyer);
  - export, `LibraryWriter.php` and the export code (22.2 lane);
  - `DocumentTextExtractor.php` (dirty in the 22.2 checkout during the audit; this plan only changes the words in `SearchStatus.php`, not the extractor).
- Anything sized L in the audit is out. Where an in-scope item names an L finding (F01, F03, F27, F47), the plan takes only the small wording slice and files the rest as a launch-gate todo (list at the end).

## Work, by item

### Item 3: "could not answer" is honest (F40 to F42). Behaviour change, test-first.

**Today:**
- A search that throws (`PermissionAwareRagTool`, `search_failed:*`) hands the model `NO_RESULTS`. The model then answers NO_RELEVANT_CONTENT, and the member reads "I couldn't find anything about that in this group's pages."
- An answer whose every sentence was rejected (`UncitableAnswerException` `no_valid_citations` / `empty_body`, sources retrieved) gets the same copy.
- The guard's own fallback says "I couldn't find a source I can point you to", whatever the real cause: loops, shape, or a failed chat call (`rewrite_not_returned`).
- The assistant's error copy promises "Wait a moment, then ask again" for quota and setup failures too, which waiting does not fix.

**Which failures may be told apart (revised after Codex round 1).** A zero-source outcome may say "search didn't work" only if its cause cannot depend on the scope the asker sent. Checked in source on `1126f8b3`:

**Why the split is safe:** `PermissionAwareRagTool::doExecute()` validates the scope first (line 160), before the index check and before any search. Malformed, nonexistent and secret groups all leave there or in the subscriber's scope abort, with the same reply. So the three "trouble" causes are only reached once the scope has passed. A test pins this order: a forged scope with a missing index still gets the no-result copy.

| Outcome | Where | Scope-dependent? | Member sees |
|---|---|---|---|
| `search_failed:*` (backend threw) | `PermissionAwareRagTool.php:186` | No: aborted queries never reach the backend | **search-trouble** copy |
| `index_not_allowed` (index name not allowed, or the index is missing) | `PermissionAwareRagTool.php:170` | No: decided before the scope is used | **search-trouble** copy |
| `missing_<field>` | `SearchQuerySubscriber.php:118` | No: checked before the hint is read | **search-trouble** copy (the subscriber sets the flag for this reason only) |
| `invalid_scope` / `invalid_scope_hint` / `scope_group_unavailable` | `PermissionAwareRagTool.php:162`, `SearchQuerySubscriber.php:132,151` | Yes | the **no-result** copy, byte-identical to an empty search |
| `filter_error` (permission filter threw) | `SearchQuerySubscriber.php:144` | Possibly (it runs inside group loading) | the **no-result** copy. Splitting it out is a launch todo. |
| `aborted` as seen by the tool | `PermissionAwareRagTool.php:190` | Mixed | No flag of its own. Only the subscriber's `missing_*` flag counts. |

**Change:**
1. `SourceRegistry` gains a "search trouble" flag (a per-request service, which the registry already is). It is set only for the three scope-independent rows above: by `PermissionAwareRagTool::finish()` on `search_failed:*` and `index_not_allowed`, and by `SearchQuerySubscriber::failClosed()` on `missing_*`.
2. In `CitationRewriteSubscriber::onFinished()`:
   - no sources and the flag set: the new **search-trouble** copy ("I couldn't look through the documents just now…");
   - sources retrieved but nothing citable survived (the `NO_ANSWER_REASONS` path, or `rewrite()` returning no-answer with `registry->count() > 0`): the new **no-answer-with-source** copy, in group and site variants;
   - anything else with no sources, the scope rows included: the existing no-result copy, words adjusted (see before/after);
   - log reason codes unchanged, plus `search_trouble` as an outcome reason.
3. The guard fallback `CitedAnswer::FALLBACK` is reworded in neutral terms: "I couldn't finish an answer with sources this time, so I won't guess." It claims nothing about whether sources exist, so it fits every guard reason (verbose, `rewrite_not_returned`, not_a_message, tool_message, max_loops).
4. **Quota and setup failures (revised after Codex round 2).** `AiAgentEntityWrapper.php:688` catches the provider exception, keeps only its message and returns normally, so neither the guard nor the assistant YAML ever sees its class.
   - The typed cause is caught before it is swallowed: a small subscriber on the AI module's `AiExceptionEvent` (dispatched in `ProviderProxy.php:330`) records "quota" or "setup" in the per-request `SourceRegistry` when the exception is `AiQuotaException` or `AiSetupFailureException`. It records the class kind only, never the message.
   - The guard reads that classification and shows the **unavailable** copy instead of FALLBACK. `CitationRewriteSubscriber` does the same on its no-source path.
   - Every other exception keeps today's path: the retry copy or FALLBACK. The assistant YAML and the JS service-error override stay as they are.
   - The end-to-end tests inject both exceptions on the first chat call (before retrieval) and on the rewrite call (after retrieval), and assert what the member sees.

**Door 4 (no hint at pages the asker cannot see):**
- Denied, nonexistent, malformed and forged scopes all keep one identical no-result reply. None of them sets the flag, and none puts a source in the registry.
- The no-answer-with-source copy appears only when the registry holds at least one source, and every registry source passed the permission-aware query for this asker. Codex confirmed in round 1 that the count split exposes nothing hidden.
- A test pins both.

**Tests (written first, seen red):**
- `CitationRewriteSubscriber` kernel test, one case per path:
  - a throwing search backend gives the search-trouble copy;
  - an index whose required field is missing gives the search-trouble copy;
  - a retrieved source with every sentence rejected gives the no-answer-with-source copy;
  - nothing retrieved gives the no-result copy;
  - a forged scope, a nonexistent group and a secret group each give the no-result copy, byte-identical to the empty-search one.
- Guard runtime test: quota and setup exceptions injected before and after retrieval each show the unavailable copy; a rate-limit exception shows the retry copy.
- `CitedAnswerTest`, `CitationRewriterTest`, `GuardRunnerTest`, `RawTextCheck` and `tests/a11y/fixtures/canned-ai.ts` follow the new constants.

### Item 7: help that exists, reports that tell the truth (F04, F23, F53). Behaviour change, test-first.

1. **A real "Get help" page** at `/help`, a `localnodes_platform` route and template, readable without signing in, in the same layout as the hacked-or-phished page. Its content:
   - ask your group's organizers first;
   - something wrong on an imported document: open it and use its "Report a problem" link. That link is on imported documents only; for anything else, ask your group's organizers;
   - can't sign in, or the site isn't working: email LocalNodes at hello@localnodes.xyz (the address the shipped hacked-or-phished page already gives);
   - no hours and no response-time promise.
2. **Footer:** add "Get help" before "Hacked or phished?". The hacked-or-phished link stays on every site, per Tom's ruling.
3. **Guide line:** "Stuck? Use Get help in the footer." becomes true. The plan also makes it a link to `/help`.
4. **Report form (`ReportProblemForm::submitForm`):** the status message is chosen after sending, from what actually happened.
   - Each send is checked by its `mail()` return: `result === TRUE` is a success; FALSE is a failure; NULL is a cancellation by another module (`MailManager.php:293`) and counts as not sent.
   - Successes are tracked by category: **organizers** (site managers and group managers) and **host** (`localnodes_host_report_email`). Deduplication stays as today: an address that is both counts for both.
   - The outcomes, checked in this order:
     1. **Nothing sent** (zero successes, including no recipients at all): an error message and no "sent". The form is **rebuilt, not redirected** (`$form_state->setRebuild()`), so the member's words stay in the fields; a submit without a redirect would otherwise redirect and lose them (`FormSubmitter.php:152`). It ends with the email line. This case wins over "no host configured".
     2. **Host only:** "We've sent your report to the people who host this site."
     3. **Organizers only** (no host address set, or the host send failed): "We've sent your report to this site's organizers. If it's urgent, email LocalNodes at hello@localnodes.xyz."
     4. **Both:** today's text.
   - "Sent" means handed to the mail system, not delivered. The words claim no more than that.
   - **Regression controls, not fail-first tests:**
     - the honeypot keeps the plain thank-you and sends nothing;
     - flood counting still counts every submit, failed sends included, so a failing mail system can't be used to retry without limit.
     - Both are pinned by tests that pass today and must still pass.
5. **F23 (waited over an hour):** points to Get help instead of "whoever looks after your community's site".

**Tests (written first, seen red):**
- footer renders "Get help", linking `/help`, before "Hacked or phished?";
- `/help` exists for an anonymous visitor, gives the address, says the report link is on imported documents only, and promises no hours;
- the guide's help line links `/help`;
- report outcomes:
  - every send fails: the error, no "sent", and the form comes back with the member's text still in it;
  - every send returns NULL (cancelled): same as failed;
  - no recipients at all: same as failed;
  - host-only success, organizer-only success, and both: each gets its own line;
- regression controls: the honeypot thank-you, and flood counting including failed sends;
- `SafetyHelpPageTest::testFooterLinksTheHelpPage` updated for the new order, not loosened.

### Item 4: image-only scans and very short files (F13, F19, F20)

- `UploadFilesForm` description: add, before upload, that search and AI answers need files whose text can be selected and copied. An image-only scan can still be added and opened, but the assistant can't read it. A very short file may also be too short to use.
- `SearchStatus.php:160-161`, the two result lines:
  - "may be an image-only scan" (keep "may");
  - "we couldn't read enough text" (covers the under-50-characters case, `MIN_TEXT_LENGTH` at extractor line 45);
  - "may not find it" instead of "won't find it" (the title is still tracked);
  - a real next step: add a copy whose text you can select.
- `SearchStatusController` "has no readable text and can't be searched" line, in the same words.
- The original stays attached and readable, as today. No code change there; a test asserts it stays.
- No promise of conversion help.
- Tests: the strings in the existing localnodes_import tests, which pin both lines across 5 files.

### Item 5: "finished importing" joins "ready to ask" (F21 to F25, F38, and F07 wording)

**What the count really is (Codex round 1):** "searchable" is the `social_posts` Search API tracker's indexed status (`SearchStatus.php:181`), not a check that the assistant can answer. The words say only what it measures: "prepared for the assistant's search".

- Status panel:
  - "Search status" becomes "Preparing documents for the assistant's search";
  - "Refresh search status" becomes "Check progress", with a line saying it checks and does not restart anything;
  - the counts read "N of M documents are prepared for the assistant's search" and "N still being prepared";
  - **the two totals are explained separately (revised after Codex round 2).** The panel's total includes files with too little readable text (`SearchStatusController.php:160`), and those will never be prepared. The run report's total leaves them out (`RunReportController.php:318`).
    - Panel, when some exist, under the count: "K of these can't be prepared: they have too little readable text (listed above)."
    - Run report: "N of M readable documents are prepared…".
    - The "all done" line triggers on prepared + unreadable = total, so an organizer never waits for an impossible finish.
    - A test with mixed readable and unreadable files checks both screens and the "all done" line;
  - the "all done" line says what is counted and adds "Try a question and open its source before you invite members."
- F24 (`status.js`): when the check fails, show "Couldn't check progress. Last checked …. Try again." The old count stays, labelled as old. A small JS change, so a vitest case comes first.
- F25 (`RunReportController.php:318`): say the documents are added, give N of M prepared, say you can leave, and link the Import tab's progress panel.
- **"Usually within a few minutes" is dropped** from the run report, the panel and the guide. The audit marks it UNVERIFIED, and there is no timing evidence. The "waited more than an hour" warning stays, because it reports a measured state.
- "View imported pages" becomes "View the documents (in Topics)", with the same destination.
- Guide step 4: reworded to the new panel name, with no timing claim.
- Guide step 5 (F38), **revised so the first question starts from the group page.** Codex found that a Topic page has no group context. Chat there searches site-wide and leaves out members-only documents (`PermissionFilterService.php:151`). The group context comes only from the group route (`social_ai_indexing.module:113-137`).
  - The step says: go to your group's page, where the AI assistant is at the bottom right;
  - it gives the assistant's on-screen name from `AssistantName` (default "LocalNodes LiAIson");
  - it says the assistant isn't shown on the Import tab;
  - it says the assistant looks for answers in the pages you can see;
  - it keeps "it can get things wrong; open the source to check".
  - Giving a document page its group's context is a launch todo (todo 6).
- Tests: `SearchStatusController` and run-report tests follow the strings; a guide test asserts the assistant name, "your group's page" and the bottom-right sentence; a vitest case for the failed check.

### Item 1: the guide reaches a member reading and asking (F01, F02, F03 small slice, F07, F38)

- F02: "Open your group" links the group itself (its name as the link text), not the all-groups list.
  - The lowest id stays as the rule for which group: `localnodes:organizer-welcome` creates it first on a fresh install.
  - If there is no group, or this person can't open it, the guide says "Your group isn't ready yet. Use Get help." instead of plain text that looks like an instruction.
- F07: prose says "Add documents" and "Open Topics to read the group's documents". The **tab title "Import" is not renamed** (navigation change; see Q4).
- F03, small slice: a new last guide step, "Bring in your members":
  - the stock Open Social steps to add or invite members to the group;
  - where they read (the group's Topics);
  - where they ask (the assistant at the bottom right).
  - The exact stock words come from walking the stock flow once in DDEV `fresh3-p25` as a site manager before writing. The audit marks the stock flow UNVERIFIED, so the plan does not guess.
  - If the walk shows a step an organizer cannot do on screen, I stop and report rather than invent it.
  - The members step sends members to the **group's page** to ask, for the same group-context reason as step 5. They read in the group's Topics, and the attached original file is there to open.
  - **One ordinary-member walkthrough in DDEV**, recorded in the before/after file. Steps: invitation, joining, the group's Topics, opening an attached original, asking from the group page, opening the answer's source. It checks that the guide's words match what a member sees.
- F01: the welcome mail's "Your community's site is ready." gains "for you to add your documents". The host handover itself is L and goes to a todo.
- Tests: guide kernel test (group link targets the group, the not-ready line, the members step, the help link); welcome-mail string test.

### Item 8: audience and scope in plain words (F09, F10, F46, F47 small slice)

- Audience radios on import:
  - "Group members only" becomes "This group's members";
  - "Community" becomes "All site members";
  - "Public" becomes "Anyone on the web".
- Descriptions:
  - group: the audit's own qualified words, "Members of this group can read these pages. People who manage or host the site may also have access." "May also have access" doesn't claim any more than the code and terms prove. The terms wording stays the 22.2 lane's;
  - community: kept;
  - public: kept.
- F46: the chat input's placeholder names the scope, from the same group context `social_ai_indexing_preprocess_ai_deepchat()` already sends:
  - "Ask about @group's documents" on a group's pages;
  - "Ask about pages on this site" elsewhere.
  - The progress line "Searching pages you can see…" stays.
  - No change to what is searched.
- F47, small slice, **revised: the disclosure must not vanish with the overview.** `ai-overview.js:149` hides or removes the overview panel when no overview comes back, so a line inside the panel is not enough.
  - A short line stays next to the search box on the search page, whether or not an overview shows: "Your search words, and passages from pages you can see, are sent to the AI service to write an overview." It comes from the search page's AI overview block or form alter, not from the panel template.
  - The panel's own disclosure keeps "Written by AI from pages you can see. Check the sources." It isn't moved.
  - The spoken announcement at `ai-overview.js:186` adds the same fact: "AI overview. Written by AI from pages you can see, using your search words. Check the sources."
  - A switch to turn the overview off stays L, as todo 5.
- Chat wording follows the code: "looks for answers in the pages you can see", never "only answers from".
- Tests: import-form option labels; the preprocess scope placeholder in group and site contexts; a functional test that the search page carries the AI-service line **when the overview panel is removed** (the JS outcome simulated by rendering with no overview), not just the template.

### Item 9: changes to house records are explicit (F16, F27 small slice, F34)

- F16, **revised: the explanation comes before pressing Stop.** `stopUploading()` calls `finish()`, which overwrites the status line and submits (`upload.js:633-645`), so a message shown after the press is never readable.
  - "Stop uploading" becomes "Stop remaining uploads".
  - A line sits next to the button, tied to it with `aria-describedby`: "Files already uploaded will still be added."
  - Afterwards, the run report already lists each stopped file as "Not uploaded: you stopped the upload" (`RunReportController.php:475`). So the old todo for a summary of stopped files is dropped.
  - Tests: a vitest case that the button carries the description before it is pressed, and `tests/a11y/upload.spec.ts` follows the label. The a11y baselines are not re-recorded or staged; see "Test runs".
- F27, small slice: on the upload form, one line: a changed version of a file is added as a new document, and the old one stays until you delete it. Before writing "delete", I check in DDEV that an organizer can delete a Topic on screen; if not, the line names what they can do. A real version flow is L and goes to a todo.
- F34:
  - "Refresh from source" becomes "Replace with the website's current text";
  - the confirm buttons become "Replace page text" and "Keep current version";
  - the overwrite warning is unchanged, word for word.
  - Tests: the 4 files that pin the old label.

## Test runs before "built"

- `social_ai_indexing`, `localnodes_import`, `localnodes_platform` and `localnodes_web3` PHPUnit, all green; phpstan where those modules have a baseline.
- Root `vitest` (the new status.js case).
- Playwright a11y and keyboard checks for the changed screens: import/upload, status, guide, the new help page, chat.
  - The modified `axe-*.json` / `keyboard-*.txt` files in the phase folder are never staged, and I don't revert them.
  - The fresh results are reported in the record, not committed as baselines.
- Every test that changed shows the old string out and the new one in; none were removed.
- Codex (`CODEX_HOME=$HOME/.codex-laptop`) on the built diff, then "built" posted to the inbox with the before/after record.

## Launch-gate todos this plan files (not built)

1. F01: the host handover before the welcome mail (access check, real contact).
2. F03: the full member journey (stock invite and approval usability, checked on a deployed site).
3. F02: store the house group's id at setup instead of trusting the lowest id.
4. F27: a real "new version of a document" flow.
5. F47: a switch to turn the AI overview off, or a decision that members need one before search words go to the AI service.
6. Chat on a document page uses that document's group, so members-only documents are searched there too. Today only the group page gives chat its group.
7. `filter_error` told apart from a denied scope, once it is shown that the error cannot depend on which group was asked for.
8. A per-host help address (a setting) instead of the LocalNodes address in two templates.

## Questions for the orchestrator (my recommendation first in each)

- **Q1, the L findings inside the items.** Take only the small wording slice of F01, F03, F27 and F47 as above, and file the rest as todos 1 to 5. *Alternative:* drop them entirely.
- **Q2, the hacked-or-phished link on library-only sites.** Keep it on every site, as Tom ruled on 2026-11-09, and add "Get help" beside it. *Alternative:* hide it when web3 is off, which needs Tom's word because it reverses his ruling.
- **Q3, design preview.** The standing rule is that Tom reviews a canvas before a UI phase builds. This plan adds no new layout: the help page reuses the hacked-or-phished page's template and styles, and everything else is words. I propose the before/after file stands as the preview. *Alternative:* a canvas of the new help page first.
- **Q4, the "Import" tab name.** Keep "Import" this round; prose says "Add documents". Renaming the tab touches navigation, a11y baselines and other lanes' tests. *Alternative:* rename it to "Add documents" now.
- **Q5, hello@localnodes.xyz as the help address on the new page and in the report-failure line.** It is already shipped on the hacked-or-phished page. Use it now, with a todo for a per-host setting.
