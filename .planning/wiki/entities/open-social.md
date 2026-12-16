---
title: Open Social
created: 2026-09-12
updated: 2026-11-12
type: entity
tags: [drupal, platform, self-described]
sources: [raw/articles/open-social.md, raw/docs/open-social/user-account-2026-11-12.md, raw/docs/open-social/user-roles-2026-11-12.md]
confidence: medium
---

# Open Social

## Member and administrator reference shelf — 2026-11-12

The publisher's [User Account manual](https://communitytalks.getopensocial.com/manual-community-management-system-cms/user-account) describes registration or manager-created accounts, password sign-in/reset, account changes, email visibility and cancellation. **Data:** this describes site-held account information; it does not establish that the software publisher receives every self-hosted site's member records. Hosted-service recipients, region and retention remain **UNVERIFIED**. ^[raw/docs/open-social/user-account-2026-11-12.md]

The publisher's [User Roles manual](https://communitytalks.getopensocial.com/manual-community-management-system-cms/user-roles) distinguishes member, content, site, group and event roles. **Limits:** generic role descriptions are not proof of a customized site's permissions. **Cost — UNVERIFIED:** these pages establish no hosting/support price. A software license in the older repository note below is not a hosted-service price. ^[raw/docs/open-social/user-roles-2026-11-12.md]

Both are living manuals without a stated matching distribution release/revision date. **UNVERIFIED reliance:** that their account and role descriptions match a particular configured release, or how an external identity system such as [[waap]] joins those accounts. No site source was read. Related: [[knowledge-commons]].

Stored notes: [accounts](../raw/docs/open-social/user-account-2026-11-12.md), [roles](../raw/docs/open-social/user-roles-2026-11-12.md). The September material below is preserved as a dated historical reading, not revalidated by this addition.

**Source note:** the brief's URL `https://www.drupal.org/project/social` could not be fetched on
2026-09-12 — Firecrawl received HTTP 406 twice (basic and stealth proxies) and a real browser hit
drupal.org's image CAPTCHA challenge. This page is therefore built from Open Social's **own
repository**, `https://github.com/goalgorilla/open_social`, which the README itself identifies as
"the install profile for the Open Social distribution" at drupal.org/project/social.

## What the source says

The repository describes itself in one line — "**Open Social install profile for Drupal**" — and the
README states it is "The install profile for the Open Social distribution", linking
`drupal.org/project/social`. The repo's own homepage field is `www.getopensocial.com`, and its
GitHub topics are `community`, `distribution`, `drupal`, `social`, `social-network`.

For installation the README says: "We have a template available at
**goalgorilla/social_template**", and for contribution it points to "our repository with development
tools on GitHub" (`goalgorilla/drupal_social`) and to documentation at
`drupal.org/docs/8/distributions/open-social`.

The README describes its own delivery process rather than its features. On automation it states:
"Not only will we have manual PR's created, we use **dependabot** to automatically create dependency
updates of the Drupal modules we use." Two items are marked work-in-progress by the source itself:
a **Webhook/Mirror [WIP]** — "We want to see if we can mirror this repository with Drupal's GitLab"
— and **Tugboat [WIP]**, which the README says is being tested to "Create a live preview of every PR
with the changes reflected" and to run **Behat** and **Cypress** tests against it. It also states
that GitHub Actions run "**PHPStan** for static analysis", "**PHPCS** for coding standards", and
"**PHPUnit** for our unit tests instead of running it in Travis CI".

One architectural fact is stated in the repo's own commit record rather than the README: Open Social
"can not be installed without the private file system enabled as this would cause errors during the
installation", and the private `uri_schema` is applied "in all of our default shipped config so that
new installations will use the private file system by default without enabling the
`social_file_private` module". The same commit says the team "recommend that everyone installs this
and from a security perspective it's an important part of how Open Social works."

## Key facts and dates

- Repository state as fetched: `goalgorilla/open_social`, branch `main`, **GPL-2.0 license**,
  **19,220 commits**, **258 branches**, **650 tags**, 190 stars, 172 forks. Latest commit
  **Sep 7, 2026** ("PROD-36357: Align in-card section titles with the card body"), i.e. the
  distribution is actively developed.
- Packaging: the README's badges point to Packagist as `goalgorilla/open_social`; the profile files
  in the tree are `social.info.yml`, `social.profile`, `social.install` and
  `social.installer_options_list.yml`.
- **Version numbers the source states** (from commit subjects visible on the page): a security
  update merged for **13.0.0-alpha22** (`social.info.yml`, Feb 13, 2025); **socialbase 2.6.2**
  pinned for Behat upgrade tests; a security update of **drupal/entity to 1.8.0** (Sep 4, 2026);
  Solr reverted "back to **8.11**" in CI after a Solr 9 install timeout; and a reference to
  "#3411529 (for **D10.2**)".
- **Module names the source states**: `social_collaboration`, `entity_access_by_field`,
  `social_group_default_route`, `social_path_manager`, `social_group_invite`, `social_file_private`,
  `social_profile`, `social_metatag`, `social_branding`, plus the `socialbase` theme package and a
  `rich_text_json_exchange` library.
- The source shows a working permissions model in flight: a Sep 4, 2026 commit adds an "**access
  unpublished collaboration content**" permission and a
  `hook_entity_access_by_field_node_access_alter()` hook, explaining that two access handlers
  disagreed and "a forbidden result always wins".
- Translation is run on Weblate at `translate.getopensocial.com`; Dutch was "99.9% (4643 of 4645
  strings)" as of Aug 27, 2026.

## Open questions and debates

- The source raises its own unresolved infrastructure questions: whether the GitHub repo can be
  mirrored to Drupal's GitLab (and whether GitLab merge requests can flow back), and whether Tugboat
  previews can host the Behat and Cypress runs. Both are still labelled **[WIP]** by the README,
  which has not been touched since Aug 2024.
- A commit message states that code in the distribution path
  (`html/profiles/contrib/social`) "is not yet updated because removing properties from classes we
  haven't marked as `@internal` can cause downstream code to break", deferred until "we're ready to
  release a major version". The source does not say when that major version is expected — relevant
  to anyone maintaining a fork.
- The repository page says nothing about Open Social's feature set as a community platform (groups,
  events, profiles as end-user features), its hosting/SaaS offering, or the relationship between the
  open distribution and Goalgorilla's commercial product. Those claims would need
  `getopensocial.com` or the drupal.org project page.
- Drupal core compatibility is never stated on the page as a supported range; only the incidental
  "D10.2" mention appears. `.hermes.md` describes the LocalNodes base as "Open Social ~13", which
  matches the `13.0.0-alpha22` commit but is not itself stated as a release line by this source.

## LocalNodes position

LocalNodes decided (Tommy, Slack 2026-09-11, `.hermes.md` Purpose): "LocalNodes = AI-powered
knowledge gardens for communities: a maintained fork of Open Social (this repo) on top of Tommy's
Web3 primitives for Drupal (siwe_login, safe_smart_accounts, group_treasuries)."

The same Purpose statement sets what the fork is for: "Current focus: serve the Network Nations
movement — their knowledge gardens first (garden.networknations.network), then pop-up villages
(Valley of the Commons, Zuzalu)."

Open Social is therefore the only entity in this batch that LocalNodes has decided to depend on
directly — the others are lineage. Two consequences follow from the source above for a maintained
fork: the private file system is mandatory at install time, and the distribution-path cleanup is
deliberately deferred to Open Social's next major release.

## Related

- [[localnodes]] — the maintained fork of Open Social, per `.hermes.md` Purpose
- [[network-nations]] — the movement the fork is currently aimed at serving
- [[zodiac]] — Safe-adjacent tooling; LocalNodes' own Safe primitive is the `safe_smart_accounts`
  Drupal module on this fork

## Source

`raw/articles/open-social.md` · https://github.com/goalgorilla/open_social ·
fetched 2026-09-12 (fallback: `https://www.drupal.org/project/social` returned HTTP 406 and a
CAPTCHA challenge)
