# The organizer's site export: a copy to read without private houses, and an encrypted copy to move with them

**Filed:** 2026-11-12 by the orchestrator. **Rewritten** the same day after the founder's answer. **Grade:** launch gate (not pilot).

**What is true today.** "Export this site" lets the recorded organizer download a full copy of the site. That copy holds every group's records, including members-only houses the organizer does not belong to. An independent review of the house-privacy branch (2026-11-12) named this as the one way a non-member still reads a private house.

**Ruling for pilots (orchestrator, 2026-11-12; the founder was told and let it stand).** The organizer's export is treated like the server operator's access: it exists, the site terms say so, and every house organizer gets a notice each time an export is made (Job 57 branch).

**The founder, 2026-11-12:** a community wanting to migrate may want to migrate their private stuff too, but perhaps it would be great if we could do so encrypted or something similar.

**What launch needs (the orchestrator's reading of that; the design is open).**
- **A copy to read.** Leaves members-only houses out. This is what the organizer opens on their own computer.
- **A copy to move.** Includes members-only houses, encrypted so the person carrying the file cannot read them. One way: the receiving site makes a key pair, the organizer pastes its public key into the export screen, and only that site can open the private part. Another: each house's part is locked to that house's organizers, who unlock it on the new site. The first is simpler and covers a whole-site move; the second also covers one house leaving for another site.
- A record of each export: who made it, which kind, and for a move, which receiving key.
- A legal check still decides the details.

**Not solved by this.** Whoever runs the receiving server can read what arrives, as any server operator can. That is the separate, later work on records the host cannot read.


---

## Merged 2026-11-20: the finding and decision of 11-20 (from 2026-11-20-export-includes-secret-groups.md)

### Whole-site export carries secret groups the owner never joined (HIGH, decision)

Found by the outside read of the home-page change (2026-11-20). The finding is older than that change and outside it.

**What happens:** the recorded site owner who is also a site manager can download the whole-site export. It is a full SQL dump with only caches, logs, sessions and direct messages left out, so it holds every secret ("members") group's name and posts, including groups the owner never joined.
- `ExportAccess::allows()` checks the recorded organizer, the active sitemanager role and `export localnodes site`, but not group membership.
- `SiteExportForm` says plainly that the copy includes private records from every group.
- `ExportManager::produce()` dumps the database without scoping it to groups.

**Why it matters:** the standing privacy rule is that site-wide roles must not read private groups. A full backup and restore needs every row, though, so a narrow check would break restore.

**Options:**
1. Keep the recorded-owner exception by design: the person who runs and pays for the site can back it all up. Keep the warning on the form, and say so in the privacy page.
2. Redesign the export to scope by allowed groups: rows, files, derived activity, and a check on restore.

**Small invited pilot:** yes. The organizer is the recorded owner and a site manager.

**Decision (2026-11-20, lead, under the owner's standing privacy rule of 11-12: close the access path instead of disclosing it; site-wide roles must not read private groups):**
- The downloadable export is scoped to what the person downloading may read.
- Secret groups they are not in are left out.
- The export says plainly how many private groups were left out, and that each such group's members can export their own.
- A full restore copy is the host's backup, not a download.

The owner can overrule this. It is built before the next public slice, because the publish bar is no open HIGH. Card: `~/orch/cards/EXPORT-SCOPED.md`.

**Lead note, 2026-11-20:** the 11-20 decision is the **copy to read** from this todo's 11-12 plan, not a new rule. The 11-12 pilot ruling (whole-site export with a notice to each group organizer) is superseded by the export-off switch plus the copy to read. The **copy to move** (encrypted for the receiving site) stays planned, as a launch gate.
