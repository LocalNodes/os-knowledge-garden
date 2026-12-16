---
created: 2026-11-11
title: Run the seven checks on what site emails carry, and decide the preview setting for a house
area: privacy
grade: before a house loads private records (checks 1 to 3); LAUNCH for the rest
source: ".planning/gtm/SITE-EMAILS-1111.md (package lane, source audit, 2026-11-11)"
---

A source audit found that a community site's notice emails and digests carry a preview of a member's post or comment (about 280 characters; a short one whole), private groups included, and that the like, mention and event-enrollment notices check access to the like or mention record, not to the page underneath. Nothing was run. The mail company stores sent mail in the United States (`DATA-HANDLERS-1111.md`).

1. **Run the audit's seven checks on a test site** with mail captured locally, exactly as its last section gives them. The three that matter before a house loads records: a private-group post's notice goes only to that group's members; a person removed from the group gets no later notice or digest quoting it; a like or mention on a private page sends nothing readable to someone who cannot open the page.
2. **Decide whether a first house's notices should carry previews at all.** A notice that says "new post in <group>" with a link, and no preview, keeps members' words off the mail company. If Open Social has no setting for it, a template override in our own module is the smallest change. This is a product choice with a privacy edge; recommend, then ask Tom only if it changes what members see by default.
3. **Terms and pilot sheet:** the sentence about email must say that notices can quote part of a post. With the terms wording lane (withheld from the public copy: a legal question).
4. The report-a-problem mail goes to managers and the host without a per-recipient page check. For a single-house site that is the intended audience; recheck when a site has several private groups.

## 2026-11-11, about 14:45 MST: checks 1 to 3 run once; ruling on item 2

Record: `.planning/gtm/SITE-EMAILS-RUN-1111.md`. The non-member received nothing (pass in all six scenes). The removed member still received a mention notice quoting the post, a new-document notice with the title, and a like notice quoting their own post (fail in all three removal scenes). Posts and comments were correctly withheld.

**Item 2, ruled (orchestrator; Tom may reverse it):** notice mail carries no members' words or titles by default. Build choice 1 of `NOTICE-PREVIEW-OPTIONS-1111.md` (install-time replacement of the email paragraph and subject of the 23 notice templates; the bell keeps its previews), and with it a second, smaller change: drop a person's waiting notices for a group when they leave or are removed. Grade: before a house loads private records. With the Codex build lane.

Still open here: checks 4 to 7; item 3 (the terms and pilot-sheet sentence, which must also mention the removed-member case until the fix is built); item 4.

