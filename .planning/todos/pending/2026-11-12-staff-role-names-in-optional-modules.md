# Two optional Open Social modules still let staff role names past private houses

**Gate:** launch, and before either module is ever turned on. Not a pilot blocker: neither is in the install set.

The house-privacy work removes site staff from members-only houses. An audit of every hard-coded `sitemanager` / `contentmanager` check in Open Social found two that stay open if their optional module is enabled:

- **Courses** (`social_course`): `SocialCourseAccessService.php:39` skips the course module unpublished-group restrictions for staff role names.
- **Featured items** (`social_featured_items`): `Hooks/EntityAccess.php:20,50` grants view, update and delete on featured-item paragraphs by staff role name.

**To close:** either keep both modules out of the product (add a check that fails an install with them on), or carry a patch for each and test it with a non-member staff account.

Source: Codex lane, Job 48 FIX 2 READY entry, 2026-11-12 (the full 38-hit table is in that entry).
