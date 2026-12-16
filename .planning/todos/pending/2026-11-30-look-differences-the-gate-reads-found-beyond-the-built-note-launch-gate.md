priority: P3 | cluster: look
created: 2026-11-30
title: Look differences from the drawing that the gate's two Codex reads list and the built note does not (LAUNCH GATE)
source: the phase gate's Codex reads of ref 17b1de8d4278db27413e21c0886bb36bb4a5729c (.chief-reviews/61-codex-first-pass.md and 61-codex-second-pass.md); each difference rated LOW by the reviewer; found from the 22 pictures of cut 639228d7ffb639f2876c6dbb44207798c8d82a84 and the source, not by a new run.

The built note (`phase-61-group-rules-built.md`) holds 23 differences; the two reads confirm those and list the following that it does not name. By the two-round limit a difference first seen after the second round goes to the launch gate and is not fixed in a third round. None is a leak, a payment or a missing control.

Our own markup or our own template (the reviewers' file and line, from reading):
- The words "group rules" in the checkbox label are plain text where the drawing links them to the rules heading (`src/Form/AcceptRulesForm.php` line 70, `src/Controller/RulesPageController.php` line 124). Both passes.
- The acceptance record's entries in the side card are tightly packed with no drawn label and value sizes or gaps (`src/Plugin/Block/AcceptancePanelBlock.php` line 134). First pass.
- The footer adds a decorative LocalNodes mark, centres its phone text and prints desktop text at 14 px where 15 px is drawn (`localnodes_platform` footer template line 28 and `css/ln-overrides.css` line 281). Both passes.
- A floating assistant control ("LocalNodes LiAIson" on desktop, "AI" on a phone) shows on every picture and is in no drawn frame (`localnodes_platform` block `socialblue_aideepchatchatbot`). Both passes.
- On a phone the header adds "Menu" and does not show the drawn people and bell controls (`localnodes_platform` main-menu template line 37). Both passes.

Stock Open Social type sizes (the reviewers' file and line, `socialbase`):
- Small hints print at 12 px where 13 px is drawn, the inline error at the hint size where 14 px is drawn, the checkbox at 20 px where 18 px is drawn, and on a phone body text prints at 14 px where 16 px is drawn and checkbox labels at 14 px where 15 px is drawn (`form-elements.css` lines 7 and 113, `form-controls.css` line 344, `base.css` line 140). First and second pass.
- Page titles print at about 20 px where 22 px is drawn (`page-title.html.twig` line 22). Second pass.
- Error pages keep more empty height than the drawn compact layout (`layout.css` line 19). Second pass.

The pictures' content (the pictures were taken with invented names that are not the drawing's, and its rules text, change text, dates and list rows differ; the list picture has one earlier acceptance where the drawing shows three). Both passes call these fixture differences. The fixed copy uses straight apostrophes where the drawing has curly ones (`src/Form/AcceptRulesForm.php` line 83, `src/Form/JoinRedirect.php` line 68; first pass).

To close, before real communities: decide per line whether the owner wants it (a drawn point or a fixture matched), try the stock class on our own markup first (the lane-built rule), and put a picture pair beside the drawing for each that is closed.

Reviewer's rating: LOW for each, kept. The first pass rates the funds-off phone tab strip MEDIUM; see `2026-11-30-the-tab-strip-on-a-phone-on-a-site-without-funds-launch-gate.md`, where that rating is recorded; the second pass rates it LOW.
