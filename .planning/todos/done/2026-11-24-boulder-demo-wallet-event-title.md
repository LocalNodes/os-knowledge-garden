# Boulder demo: the wallet evening's title uses the word "wallet" (MEDIUM, Codex read of `a6fc7d56`)

`html/modules/custom/boulder_demo/content/entity/event.yml` (the event "Your first digital wallet, explained over tea"). A signed-out neighbour sees this title in the event list. The owner's wording rule (11-20) keeps wallet, chain and multisig words out of labels and puts technical facts in a "How this works" place.

Proposed fix (Codex): a plain title such as "Looking after our shared money, over tea"; update its enrollment titles and the mention in `content/entity/topic.yml`; move the digital-wallet explanation into a "How this works" part of the event body.

Below HIGH, so a todo under H3, not part of the boulder-content fix round. Also check the other Boulder event and topic titles against the same rule when it is done.

## Closed 2026-11-24

Settled by the neighbour content's move: the event this todo names was in the neighbour rewrite of `boulder_demo`, which now lives in `html/modules/custom/neighbors_demo` (branch `demo-boulder-and-neighbors`, on hub main from `3d36e3d9`). There it is "Looking after our shared money, over tea", its sign-ups and the topic that mentions it carry no wallet words, and `NeighborsContentTest::testNoJargon` refuses wallet and chain words in any of its text. `boulder_demo` is back to its Ethereum localism content, where that vocabulary is the site's own.
