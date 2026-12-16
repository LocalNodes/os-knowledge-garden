# Phase 49: every string a visitor reads

**Seen 11-26:** the member's Report step and the site manager's list were photographed on a local build of the published cut 156c760 (`site-manager-jobs-canvas-1126/source/`); rows below say "Seen 11-26" where the page differs from the code read. The canvas `site-manager-jobs-canvas-1126/NOTES.md` lists every word on its screens as Open Social's own or new/changed, draft.

Source: Open Social 13.1's reporting module config and code (49-RESEARCH §2), read, not yet seen on our build. 49-01 Task 1 screenshots each screen and adds any string seen there that is missing here; the build changes only the rows marked "change". Rule W1: no jargon; nothing a visitor reads names a module, a flag or a role machine name.

## A member reporting (all members)

| Where | Open Social's words | Ours |
|---|---|---|
| Link on a topic or event page, on a post's or reply's menu | Report | keep |
| After reporting, the same link, greyed | Reported | keep |
| Modal title | Report as inappropriate | keep |
| Field label | Reason | keep |
| Reasons (terms) | Abuse / Spam / Other | keep |
| Help under the Other box | Please describe in detail what you find inappropriate about this content. Your report will only be visible to the content moderation team. | change, three audiences (review finding 8): outside any group "Please say what is wrong with it. Only the site's managers will see your report."; in a group that is not members-only "Please say what is wrong with it. Only the site's managers and this group's organizers will see your report." (if Q2 is (b): as outside any group); inside a members-only scope "Please say what is wrong with it. Only this group's organizers will see your report." |
| Error when Other has no text | A description of your report is mandatory. | change: "Please say what is wrong with it." |
| Button | Report | keep |
| Message after | Your report has been submitted. | keep the words. **Seen 11-26 on the published cut: not shown at all** (the dialog closes; no message on the page or after a reload). The canvas (`site-manager-jobs-canvas-1126/` 2c) draws it shown, as a draft: show it, or leave it as the cut has it (owner's look). |
| Flag's unused words (no unflag permission is granted, so never shown): Update or remove report, Remove report, Edit report details, Update report, Your report is removed. | — | not shown; no change |

## The site manager (and administrator)

| Where | Open Social's words | Ours |
|---|---|---|
| Menu entry | Reported content overview | keep |
| Page title | Report overview (seen 11-26; the code read said "Reports") | keep |
| Columns | Reporter / Reported / Content Type / Author / Updated / Reason / Description / Operations | change "Content Type" to "Kind" and "Operations" to "Actions"; keep the rest |
| Filters (exposed) | Seen 11-26: Report Status (choices Open / Closed / - Any -) / Content Type (boxes Comment / Nodes / Post) / one Filter button; no Reset | change "Nodes" to "Pages"; "Comment" to "Reply"; "Report Status" to "Status"; "Content Type" to "Kind"; keep the rest (canvas 3a, draft). Each filter state is photographed by 49-01 |
| Row actions | Seen 11-26: one button "View Post" with a small menu; for the site manager on a group post the menu holds only "Close Report" (she may not remove it before 49-02). From the code: View Content / View Post / View Comment, Edit Content / Edit Post / Edit Comment (shown only where the viewer may edit), Close Report, Delete Content / Delete Post / Delete Comment | change "Content" to "page" and "Comment" to "reply" in these labels ("View page", "Delete reply", "Close report"); keep the rest |
| Empty list (one text for every filter) | No reports available. | change: "No reports match these filters." (a test: empty Active, empty Closed) |
| Notice (in the site) | [name] reported content as inappropriate | keep |
| Email subject | Someone reported content as inappropriate (our template, `NoticeMailTemplates.php:54`) | keep |
| Email body | [name] reported something for review. Open your notifications. (ours already; no preview of the item) | keep |
| Generic email (main, to a report-permission holder who cannot read the item) | Report on this site / A report was made on this site. | keep; never sent for a members-only item (49-03) |
| Delete confirmation | Open Social's own per kind ("Are you sure you want to delete …? This action cannot be undone.") | keep |

How the view labels change: our module's install edits the installed view `views.view.report_overview` (install-time config YAML cannot express on someone else's config), the same way `_localnodes_platform_close_group_overview()` edits `views.view.groups_overview`. A redeployed site gets it through the new module's install.

## The administrator: reporting settings (`/admin/config/opensocial/content-reporting`)

| Where | Open Social's words | Ours |
|---|---|---|
| Page title | Content Reporting settings | change: "Report settings" |
| Checkbox | Unpublished immediately (and its description) | change: "Hide a reported item at once"; description "A reported item is unpublished as soon as it is reported. It stays unpublished until a manager publishes it again; closing the report does not." (stays off) |
| Choice | Terms with additional reason text (and its description) | change: "Reasons that ask for more detail" |
| Checkbox | Mandatory reason text (and its description) | change: "A reason that asks for detail must have it" |

49-01 photographs this screen and lists its descriptions word for word; the changes are a form alter in our module.

## The organizer (new page, 49-04)

| Where | Ours |
|---|---|
| Group tab | Reports |
| Page heading | Reports in this group |
| Line under the heading | Reports from members about items in this group. Only the group's organizers see this page. |
| Columns | Reported item / Reported by / Reason / Their words / When (on a phone: one card per report with these as labels; canvas 1b) |
| Row actions | View / Remove / Close report |
| Empty list | No open reports. |
| Message after Remove | The post is removed, and its report with it. (canvas 1c; for a page, reply, topic or event the kind's word in place of "post") |
| Message after closing | The report is closed. |
| Notice to organizers (in the site) | Open Social's: [name] reported content as inappropriate |
| Email to organizers (Q6 answered yes, 11-26) | Our existing template: "Someone reported content as inappropriate" / "[name] reported something for review. Open your notifications." (one template for everyone; no group name in the email) |
| Email settings line (Q6 answered yes, 11-26) | Open Social's label for the content_reported template in the notice settings, as site managers see it; 49-01 lists it |

## The site manager inside a members-only group

Nothing: no row, no count, no notice. A direct address of an item there answers Open Social's normal "Access denied" page, as today.
