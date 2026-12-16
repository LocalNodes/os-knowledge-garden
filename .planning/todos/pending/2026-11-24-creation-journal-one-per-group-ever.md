---
created: 2026-11-24
title: The site's fund-creation journal allows one creation per group ever, blocking practice-to-real on the same site
area: funds / group_treasury
source: chief's note 11-24 (architecture BUILD-GUIDANCE-1124 §4 (g)); phase 45 lane
---

Phase 45 made the relayer's creation slot per (site, group, network) (45-CONTEXT D-02), matching the architecture's practice-to-real decision. The site side does not match yet: group_treasury's sponsored creation journal has a unique `group_id` (one creation per group, for ever, on any network), so a group that created a practice fund cannot later create its real fund through the same path.

Not redesigned in phase 45 (contrib module, its own review). Needed before real-money creation: key the journal by group and network, keep "never re-predict an address after money was sent" (BUILD-GUIDANCE §4 (b)), and do not rely on unlinking the community fund (§4 (d)).
