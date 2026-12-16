---
created: 2026-11-11
title: "Nightly backup: what the pilot setup leaves for launch"
area: launch
source: "22.2 nightly backup, cuts in the plan review (15:20 and 09:33 rulings)"
---

Launch-gate todo. The pilot backup (branch `nightly-backup`, host steps in `.planning/workstreams/v4/phases/22.2-open-social-13-1-upgrade/22.2-BACKUP-HOST-STEPS.md`) covers one site on one host. Ruled out of pilot scope, to settle before more than a few real communities rely on it:

1. **Many sites.** Enrolment is a config file and a timer per site by hand; provisioning and teardown workflows do not enrol or remove a site. Wire both, and make teardown record the 14-day deletion.
2. **Point-in-time replay.** A restore loses everything since the last nightly copy. Binary-log shipping or a second daily copy, if pilots show that loss matters.
3. **Object lock.** A stolen write key can overwrite or delete copies (the bucket's versioning keeps old versions only one day). Object lock in compliance mode for the copy window, if the chosen provider supports it.
4. **Signed sets.** Sets are not signed; someone holding the bucket's write key could plant a set. The restore checks the site UUID, the stored checksum and the archive checksum, which a planted set can satisfy. Design: the host signs `identity.json` and the archive hash with a per-host key; the operator pins each host's fingerprint in the registry; the restore refuses an unsigned set or an unknown signer. Do with object lock.
5. **A second storage company,** so one provider's loss or account suspension does not lose every copy.
6. **Shared database servers.** The restore drops and loads the database through the site's own container; a site whose database server is shared with others needs a restore that cannot touch the others.
