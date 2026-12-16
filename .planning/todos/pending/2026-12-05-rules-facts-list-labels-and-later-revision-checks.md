priority: P4 | cluster: rules

# The rules page's facts list: translated labels as plain text, and the later-rules test as strict as the first

Created 2026-12-05. Left after the gate on 6120d10bc (second review pass, two LOW, no HIGH; the one fix round was used on the first pass's three LOW).

1. LOW, unlikely: the labels "Published" and "How the group agreed" go through t() into html_tag's #value, which allows admin-safe tags. A site that imports an interface translation wrapping a label in markup (a heading, say) would get that markup inside the list's term on every rules page in that language. Fix: render both labels as plain text (escape the translated string), as the date and note already are. File: html/modules/custom/group_agreements/src/Controller/RulesPageController.php, the meta list.

2. LOW, unlikely: RulesPageCardsTest's later-rules test checks that the list opens the card block and holds dt, dd, dt, dd, but not the order of the two labels or that the date is filled. A later change that swapped them or left the date empty on revised rules would pass. Fix: reuse the first-rules list assertions there and check the date against the later revision's own publish time.

Confirmed on the landed code (2026-12-06): an independent Codex pass on 94655b15c raised item 1 again, at RulesPageController.php lines 149 and 159 (both labels), with the same fix: escape the label text before it goes into #value.

3. LOW, from the same pass: RulesPageCardsTest.php line 128 checks only the start of the published date. A wrong time or time zone would pass. Fix: publish the rules at a known timestamp and assert the full date in an explicit viewer time zone. Item 2's later-rules date check can use the same helper.

Partial work: none.
