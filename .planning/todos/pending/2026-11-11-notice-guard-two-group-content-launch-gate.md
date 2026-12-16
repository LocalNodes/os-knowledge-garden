---
created: 2026-11-11
title: Leave-a-group mail guard when one page sits in two groups (launch gate)
area: notice mail
---

**What:** Codex's fourth read of the public update (desktop `~/orch/okg-sync3-fresh-codex.md`, 2026-11-11) found that `GroupNoticeCleanup` (`src/Mail/GroupNoticeCleanup.php`, about lines 68 and 129) lets a queued comment-mention notice reach a person who left group A when the same private content is also in group B, which they never joined: group B has no departure marker for them, and the digest row is kept.

**Why it is not fixed now:** on shipped settings a page cannot sit in two groups. Open Social's cross-posting is off (`social_group.settings` `cross_posting.status: false`, read on a fresh install of hub `a9ac3538` on 2026-11-11), so the case needs a site manager to turn cross-posting on. The guard had already been through three fix rounds.

**Before any real community is live, or before cross-posting is offered:** after any departure tied to the content, require current membership in one of the content's other groups; keep the report exception; mirror the rule in digest cleanup; add a two-group row to the table test.

**Also from the same read, LOW:** `SiteTermsController` decides the wallet sentence from `localnodes_web3`; if that wrapper were uninstalled while `siwe_login` stayed on, the terms would omit the wallet sentence. Check the wallet module itself.
