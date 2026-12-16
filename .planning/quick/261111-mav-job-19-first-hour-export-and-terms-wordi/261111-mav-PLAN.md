---
phase: quick
plan: 1
type: execute
wave: 1
autonomous: true
files_modified:
  - html/modules/custom/localnodes_platform/templates/localnodes-guide.html.twig
  - html/modules/custom/localnodes_platform/templates/localnodes-get-help.html.twig
  - html/modules/custom/localnodes_platform/templates/localnodes-site-terms.html.twig
  - html/modules/custom/localnodes_platform/src/Export/LibraryWriter.php
  - html/modules/custom/localnodes_platform/export/RESTORE.md
  - html/modules/custom/localnodes_platform/src/Controller/SiteTermsController.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/GuidePageTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/GetHelpPageTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/LibraryWriterTest.php
  - html/modules/custom/localnodes_platform/tests/src/Kernel/SiteTermsTest.php
must_haves:
  truths:
    - The guide describes Log in then password Save, and pending invitations followed by Accept and Join if asked.
    - Help names the actual Report a problem with this page action.
    - Export prose explains missing attachments, saved audience labels, import limits, author-field omission and old-site address metadata accurately.
    - Terms say that organizers tell members about changes; no new re-agreement mechanism is promised.
  artifacts:
    - Updated guide/help/terms copy and readable library/restore text.
    - Existing sentence pins and terms text hash match the approved copy.
  key_links:
    - Readable export instructions point to the missing entries already recorded in each page header.
    - Terms hash and TERMS_CHANGED pins follow SiteTermsTest's real same-day contract.
---

# Job 19: first hour, export and terms wording

2026-11-11. User-authorized branch `fix/first-hour-export-words` created from fetched hub main `37de292b` without changing the active Job 18 checkout. Source: `.planning/gtm/FIRST-HOUR-EXPORT-READ-1111.md` at a3d8823c, as assigned in the orchestrator's about-15:57 inbox entry. This is the first audit/plan while Job 18 is queued/running. Keep active product files on the Job 18 requested head until those suites finish; then switch to the new branch and fast-forward/merge any accepted hub changes before editing. No source edit from Job 19 belongs in Job 18's commit or runner request.

Continue GSD quick --validate inline, no STATE.md edit. Impeccable context ran successfully for the guide with downloads disabled; PRODUCT.md and clarify guidance loaded. This is a scoped Read-surface copy correction using approved sentences, not a redesign or new factual/legal decision. Read craft-floor immediately before actual UI edits. Run the detector once on finished changed UI targets; note any unavailable rendering instead of claiming it.

No external API integration, schema or access-policy change. A03 is a note only. Do not edit the wording lane's report or pilot handouts.

<task type="auto">
<name>1. First-hour guide/help copy and existing pins</name>
<files>html/modules/custom/localnodes_platform/templates/localnodes-guide.html.twig, html/modules/custom/localnodes_platform/templates/localnodes-get-help.html.twig, html/modules/custom/localnodes_platform/tests/src/Kernel/GuidePageTest.php, html/modules/custom/localnodes_platform/tests/src/Kernel/GetHelpPageTest.php</files>
<action>Apply B01, B02, B03 and A05's exact approved wording in context. Preserve the guide's existing dynamic group/assistant/link behavior and layout. Name Log in, Save, Accept, Join if asked, Invites and Report a problem with this page accurately. Qualify the universal sources claim; retain the document/help fallback. Update every existing exact-sentence assertion affected by the edits. Do not change invitation/password/assistant behavior.</action>
<verify><automated>php -l html/modules/custom/localnodes_platform/tests/src/Kernel/GuidePageTest.php</automated>Full platform-kernel through the runner after the new branch is active.</verify>
<done>All assigned guide/help findings are addressed with tests pinned to the final text and no changed navigation behavior.</done>
</task>

<task type="auto">
<name>2. Export promises and terms truth</name>
<files>html/modules/custom/localnodes_platform/src/Export/LibraryWriter.php, html/modules/custom/localnodes_platform/export/RESTORE.md, html/modules/custom/localnodes_platform/templates/localnodes-site-terms.html.twig, html/modules/custom/localnodes_platform/src/Controller/SiteTermsController.php, html/modules/custom/localnodes_platform/tests/src/Kernel/LibraryWriterTest.php, html/modules/custom/localnodes_platform/tests/src/Kernel/SiteTermsTest.php</files>
<action>Apply B04/B05 and A01/A02/A06 replacement prose to the generated README and restore document; keep export/import data, fields and permissions unchanged. Clarify attachment copying, title/preparation limits, audience labels versus permission to publish, absent separate author-name fields versus names left in body/credit, and address as an old-site path. A01 source adjustment: code already records missing filenames in each page's frontmatter `missing` list (LibraryWriter around line 249); point readers to those actual lists instead of implying an aggregate report that does not exist. Show that check in the recipient's README/restore instructions. A03 receives no implementation. For A04 use exactly: If these terms change, the date at the top changes and the organizers will tell you. Update the text hash with the exact normalization in SiteTermsTest. TERMS_CHANGED and its pin already say 2026-11-11, today's date; keep the correct same-day date rather than inventing a future day, and explain this in the report. Update all affected sentence/hash/date pins.</action>
<verify><automated>php -l html/modules/custom/localnodes_platform/src/Export/LibraryWriter.php</automated>Run the existing exporter and terms kernel cases through the complete platform-kernel suite.</verify>
<done>Copy describes the current software; terms pin matches final source; all changes stay within the authorized wording scope.</done>
</task>

<task type="auto">
<name>3. Validate and hand off</name>
<files>.planning/quick/261111-mav-job-19-first-hour-export-and-terms-wordi/261111-mav-SUMMARY.md, .planning/quick/261111-mav-job-19-first-hour-export-and-terms-wordi/261111-mav-VERIFICATION.md, .planning/workstreams/v4/phases/25.3-group-templates/25.3-ORCH-INBOX.md</files>
<action>Review every assigned id B01-B05/A01/A02/A04/A05/A06 against the final diff and list adjustments where live source differs from the report. Verify links/structured fields unchanged, terms hash normalized correctly, syntax and scoped whitespace. Run local relevant units; publish platform-unit and platform-kernel runner requests from this branch after Job 18 releases the checkout. Commit exact owned paths with required identity/footer. Report actual suite exits and remaining rendering limits; independent review stays with the orchestrator.</action>
<verify><automated>git diff --check -- html/modules/custom/localnodes_platform</automated></verify>
<done>Concrete reviewable wording commit on the separate hub-based branch, with runtime evidence or an explicit RUNNER PLEASE request.</done>
</task>

## Approved A04 and completed draft, 2026-11-11

Orchestrator's 16:34 MST answer approves “the date on this page”, with no layout change. The draft uses exactly that sentence; date/location pins remain unchanged, and the required normalized text SHA is updated. TERMS_CHANGED is already today's 2026-11-11. Two adjacent comments in TermsConsent/TermsAgreementRecordTest are corrected so they no longer claim the terms promise a later agreement prompt; behavior is unchanged.

The draft is based on hub 8be8a4e8, including accepted contrast mappings and the two raw-colour fixture markers. It is prepared as a separate tree while the active checkout serves the Job 18 request. Only Git plumbing receives a temporary alternate-index variable; no such variables are inherited by test/tool processes. Actual Job 19 runner requests wait until its branch can be checked out after Job 18 releases the source tree.
