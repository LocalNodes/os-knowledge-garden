# Boulder demo: LOW findings from the Gemini read of `a6fc7d56`

Below HIGH, so todos under H3, not part of the boulder-content fix round.

1. **US words for a Boulder neighbour.** The copy spells US style but uses some UK nouns: "pushchairs", "zips", "biscuits", "toilets", "mum" (`content/entity/group.yml`, `event.yml`, `topic.yml`, `post.yml`, `comment.yml`, `user.yml` in `boulder_demo`). Swap for "strollers", "zippers", "cookies", "restrooms", "mom" when the copy is next revised (with the wallet title todo, `2026-11-24-boulder-demo-wallet-event-title.md`).
2. **The empty timezone case.** `BoulderDemoSiteNameTest` now calls `boulder_demo_install()` itself (fix round), but no case sets `timezone.default` to `''`. Add one.

Done in the fix round, not open: the third LOW (`DemoEventLocalTimeTest` left PHP's default timezone changed) is fixed; the test now restores it in `tearDown()`.
