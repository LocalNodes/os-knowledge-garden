# Organizer can name content managers without widening what a content manager can read

**Gate:** launch (not the first pilots). For the pilots the host names content managers when an organizer asks.
**Decided:** 2026-11-14 08:28 by the orchestrator, answering PLAN 22 READY. The permission stays removed until this is done.
**Source:** plan 22.2-22 Codex review; `22.2-22-SUMMARY.md` flags.

## Today

- Site guide pages (the member how-to pages) can be edited only by the sitemanager and contentmanager roles (`SiteGuide` and `localnodes_platform_node_access()` in localnodes_platform).
- The organizer holds sitemanager but cannot hand out contentmanager. `_localnodes_platform_protect_private_groups()` in `localnodes_platform.install` revokes every sitemanager and contentmanager permission outside the allowlist `_localnodes_platform_house_role_allowed_permissions()`, and `assign contentmanager role` is not on it.
- Why it was removed: site-wide roles must not open private groups (houses). The house policy strips admin and group permissions from both site roles so that a site role never reads a closed or secret house, and it allows only reviewed grants.

## To do

1. Decide how an organizer names content managers: the `assign contentmanager role` permission (role_delegation) on the allowlist, or a narrower screen of our own.
2. Before granting, prove that a content manager still reads no closed or secret house, draft or notice (rerun the HousePrivate and HouseRole tests with an organizer-named content manager), and that the organizer cannot assign any other role (sitemanager, administrator).
3. Cross-provider review of the change, as for any access change.
