---
type: quick
slug: group-header-access-cache
created: 2026-11-13
---

# Group header: keep the access checks' cache metadata

Source: `GROUP-HEADER-CODEX-READ.md` in the 22.1 phase folder (0 HIGH, two MEDIUM).

1. `GroupHeader::actions()`: stop stripping `user` and `session` from the page checks' cache contexts. Red test: a mocked page check that is per person and per session; both contexts reach `#cache`.
2. `GroupHeader::summary()`: check group view access first, take results with cache metadata, collect them in an optional `CacheableMetadata`; `localnodes_platform_group_view()` applies it to `ln_group_summary`. Red tests: a reader refused the group gets no line; the collected metadata and the element's `#cache` carry `user` from a per-user field check. A hidden test module refuses chosen people through state.
3. Rerun `GroupHeaderTest`, `GroupHeroTemplateTest`, the header browser spec, phpcs. Push; FIX READY in the inbox.
