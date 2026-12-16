# Taking a group to another community site

Created: 2026-11-12 · **Plan only; a group mover needs building.** Hub `83267be4` and locked module read copies, confirmed in the 05:38 inbox answer. No export, import or payment was run.

## What exists

`localnodes:export` captures **whole-site** SQL/files (`E:603–629`); its readable library is a subset. `export-library` was a branch name, not a command. `L:99–114` takes no group argument. **Group-scoped export needs building.**

| Group record | Stored today; existing site export includes it? |
|---|---|
| Library pages/files | Drupal nodes, group relationships, managed files and file storage. **SQL/files: yes**; Markdown: current published topic/page/event and current attachments (`L:45,107–114,169–209`). |
| Decisions | `governance_proposal`, `safe_governance`/revisions; local votes/receipts. **SQL: yes** when installed, not the external voting service or fund history (`G:14–30,178–184`; `safe_governance/src/Entity/SafeGovernance.php:38–39`). Markdown: no. |
| Polls | `poll` with `quick_poll_group`; choices and `poll_vote`. **SQL: yes**; Markdown: no (`Q:28–36,266–278`). |
| Events | Event nodes/date fields and `event_enrollment` records. **SQL: yes**; Markdown includes dates, not enrolments (`L:242–245`; `C:181–188`). |
| Stream | Drupal `post` entities and comments (`localnodes_demo/src/Plugin/DemoContent/LocalnodesPost.php:10–14`). **SQL: yes**; Markdown excludes posts/comments (`L:475–479`). |
| Member list | Membership relationships and site users. **SQL: yes**, including account data (`social_ai_indexing/src/Service/PermissionFilterService.php:97–103`; `localnodes_platform/templates/localnodes-site-export.html.twig:4`). |
| Fund address | `safe_account.safe_address`/network, linked by `group_safe_account:safe_account`. **SQL metadata: yes; funds/signing authority: no** (`A:69–97`; `T:54–62,89–94`). |
| Assistant index rows | Solr/Qdrant services (`docker-compose.yaml:142,166`). **No**; rebuild from permitted target content (`E:46–47`; `export/RESTORE.md:116–130`). Database tracking is not the external index. |
| Group-scoped package | **Needs building**: the existing command and writer are whole-site (`L:99–114`). |

## Proposed archive and arrival

Include group-owned records: pages/revisions/files, audiences, comments, decision history, poll choices/totals, events, stream, role roster and fund network/address. Add source IDs/checksums; review shared records/files. **Exclude** other groups' readable pages, direct messages, site accounts/passwords, keys, indexes and queued actions. Hand off invitation addresses separately with authorization; keep private poll answers private.

Create matching destination audiences; invite people to make new accounts. Restore named bylines/credits only after authors join and are matched; review embedded names (`L:479`). Keep decisions historical; never replay payments or reopen rounds. Check target access before switching activity; retain the source until acceptance. Signers re-link the same fund address/network, verify authority and retire old execution routes. This moves neither assets nor signing authority between payment networks.

## Who may request it — choice remains open

- **The group's organizers, following a house decision:** house independence; risk of disputed consent or unauthorized disclosure. Needs group-specific export permission and a decision record.
- **The site's organizer:** existing recorded-owner gate (`localnodes_platform/src/Export/ExportAccess.php:37–48`), not every manager; risk of blocking departure or mistaking site authority for house consent. Export still stays group-scoped.

## Former authors

Preserve authored-page/reply reading through fresh accounts with narrow rights, **without rejoining the house**; preserve safety closure. Comment-only pages stay closed; actions/notices stay off (`LEAVER-WORDS-1112.md:5–9,15–17`). Source-only reading misses new destination replies: retain the source until continuity is settled. Current Markdown lacks comments/author fields and cannot carry this entitlement alone.

Source key: `E/L` = `localnodes_platform/src/Export/SiteExporter.php` / `LibraryWriter.php`; `C` = `localnodes_platform/src/Mail/GroupNoticeCleanup.php`; `Q` = `localnodes_platform/modules/localnodes_quick_poll/localnodes_quick_poll.module`; `G` = `safe_governance/src/Entity/GovernanceProposal.php`; `A` = `safe_smart_accounts/src/Entity/SafeAccount.php`; `T` = `group_treasury/src/Service/GroupTreasuryService.php`. Custom paths start at `html/modules/custom/`; module paths use the locked read copies. Export-screen and restore references are under `localnodes_platform`; leaver words under `.planning/gtm/package/`.

1. **After pilots:** finish access, billing and practice-fund evidence first; no pilot needs an unproved transfer.
2. **Smallest step:** adapt current published Markdown/attachments to an authorized group selection by relationships, not folder names; no SQL dump (`L:267–282`).
3. **Later proof:** two fictional groups; check exclusions, audiences, files and reindexing. Comments, identities and fund relinking remain outside that first step.

**Closing questions**

1. Should the group's organizers following a house decision, or the site's organizer, authorize the group package?
2. Must former-author reading follow the moved thread and new replies on the destination, and who must keep the source readable until that handoff works?
