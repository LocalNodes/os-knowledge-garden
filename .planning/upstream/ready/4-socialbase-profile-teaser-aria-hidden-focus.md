# READY 4: new issue on Open Social

- **Kind:** new issue with a two-line patch
- **Where:** https://www.drupal.org/project/issues/social (the GitHub repository has issues turned off; code changes go in as GitHub pull requests titled "Issue #NNN by user: ...")
- **Title:** socialbase profile teaser: two links inside aria-hidden stay in the Tab order
- **Project / branch:** Open Social (goalgorilla/open_social), theme socialbase. Template is identical in 13.1.0 and on `main` (dc52b9a, 2026-09-07). We run 13.1.0.
- **Version field:** 13.1.0. **Component:** Front-End. **Category:** Bug report. **Priority:** Normal. Add the issue tag `Accessibility`.
- **Replaces our draft:** `patches/issues/socialbase-profile-teaser-aria-hidden-focusable.md`
- **Patch:** `socialbase-profile-teaser-aria-hidden-focus.patch` (next to this file). `git apply --check` passes on `main` at dc52b9a. Made on 2026-11-11; it is the same two attributes our site's template override has carried.
- **Duplicate search (2026-11-11):** titles of the 400 most recently changed Open Social issues (back to mid-2024) through drupal.org's API: nothing on aria-hidden or this teaser. #3503294 "Accessibility improvements" (RTBC) is about zoom only. A full-text search of the queue could not be run (the search page sits behind a browser check); do one in the browser before posting.
- **What was tested, and where:** axe reported `aria-hidden-focus` on both links on our 13.1.0 site (socialblue), and no longer reports it with the two attributes added in our override. The patch itself was not run on a clean Open Social install. The hero templates were read: their `aria-hidden` is on icons only, so they are not affected.
- **Not covered by Tom's instruction to post and open MRs:** a GitHub pull request. This plan posts the issue with the patch attached and offers a pull request; opening one is a separate yes.
- **Codex review (2026-11-11):** FIX; both blocking points are applied below. Round 2 on the edited text: POST.
- **Before posting:** Tom reads it and puts it in his own words.

## Text to post

### Problem/Motivation

In `themes/socialbase/templates/profile/profile--profile--teaser.html.twig` the profile teaser has three links to the same profile. Two of them are hidden from assistive technology but can still take keyboard focus:

1. The avatar link: `<div class="teaser__image" aria-hidden="true"><a href="{{ profile_home }}">`. The wrapper is hidden, the link inside it is focusable.
2. The "Profile: name" icon link: `<a href="{{ profile_home }}" aria-hidden="true" title="…">`.

The member-name link in the teaser title is outside the hidden elements. The two hidden links add redundant Tab stops. On my Open Social 13.1.0 site with socialblue, axe reported `aria-hidden-focus` (WCAG 4.1.2) for both. Adding the two attributes below in a template override removed those reports. The attached patch has not been tested on a clean install.

### Steps to reproduce

1. Open Social 13.1.0 with a few member profiles, socialblue theme.
2. Open a page that lists members as teasers, for example a search that returns people.
3. Tab through the results, or run axe on the page.

### Proposed resolution

Add `tabindex="-1"` to the two hidden links. They stay as mouse targets and the markup the theme's CSS selects on does not change. Of the three links to `profile_home`, only the member-name link stays in the Tab order. Patch attached (two lines); it applies to `main`. I can open a pull request on GitHub if you prefer that.

### Remaining tasks

Review.

### User interface changes

None visible. Two redundant Tab stops per profile teaser are gone.

### API changes

None.

### Data model changes

None.

AI-Generated: Yes (an LLM found this with an axe scan and drafted the text and the patch; I reviewed and edited both).
