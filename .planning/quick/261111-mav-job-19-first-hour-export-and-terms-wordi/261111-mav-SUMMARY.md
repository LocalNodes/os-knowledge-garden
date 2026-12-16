---
status: incomplete
---

# Job 19 wording build; runtime pending

2026-11-11. Separate branch fix/first-hour-export-words, from hub 8be8a4e8. Prepared without changing the active Job 18 code while its platform-kernel request runs.

| Assigned id | Change |
| --- | --- |
| B01 | Pending invitations open after password Save; Accept and Join if asked; existing-account profile-menu fallback. |
| B02 | Welcome sign-in link, Log in, password, Save. |
| B03 | Help names Report a problem with this page. |
| B04 | No separate author-name field; names in page/credit and account records remain. |
| B05 | README says address is the old-site path, with Index links for copied pages; structured address field unchanged. |
| A01 | Current copied attachments are conditional; README/restore point to actual per-page missing lists. |
| A02 | Import results/preparation must be checked; readable supported metadata supplies titles; short/unreadable files may provide no answer text. Existing event/body/attachment limits stay. |
| A03 | Note only, no change. |
| A04 | Approved 16:34 wording: If these terms change, the date on this page changes and the organizers will tell you. Layout/date pins unchanged. |
| A05 | Sources claim is conditional, with document/help fallback in both step-5 variants and assistant detail. |
| A06 | Export folders record saved labels; check pages, attachments and sharing rights; keep the archive private. |

Source adjustments: A01's missing-file lists exist in page frontmatter rather than an aggregate report, so instructions name those actual lists. A04's date is at the bottom, so the orchestrator approved on this page. TERMS_CHANGED and its date pin already equal today, 2026-11-11; no artificial day advance. The RESTORE library row now says readable without LocalNodes or Drupal rather than without any software, consistent with the Markdown/text-editor format. TermsConsent and its record test lose adjacent comments claiming a later agreement prompt; no consent behavior changes.

The normalized terms SHA moves from 546054cd81deb65698cdbb5de413cefc4e91dda93cb9a84962efe852f4203e2e to 9ef45b007254bed5d2f050196fa54a945cd51d0be3eb11ae5a2ad4735f3230c7 using SiteTermsTest's exact PHP normalization. Existing GuidePageTest/GetHelpPageTest/SiteTermsTest/LibraryWriterTest pins are updated. The raw-colour allowances from 8be8a4e8 are preserved.

Local checks: changed PHP files pass syntax; generated README executes directly without database dependencies; actual changed PHP sentence constants agree with template text; normalized terms hash agrees with its new pin. Twig statement sequences, HTML tag sequences and template variables match the base exactly for all three UI templates. Impeccable context/clarify/craft guidance applied; one final detector run returned []. No new CSS, layout, routing, export/import or permissions logic. No browser-render or kernel pass is claimed. Complete platform-unit/platform-kernel results will be requested only when the active branch can switch safely after Job 18's runner work.
