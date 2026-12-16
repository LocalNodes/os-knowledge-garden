# The closed chat bar covers part of the first Sources link on first load

**Gate:** launch (before sign-ups open to the public). Not a pilot blocker.

On a search page with an AI overview, in a window 1280 wide and about 870 to 960 tall, the closed chat bar (fixed at the window's bottom right, x 985 to 1260) covers about 21px of the first Sources link ("Bioregionalism", y 868 to 886 against the bar's top at 856) as the page first loads. The rest of the link shows and can be clicked; once the member scrolls, it is clear. Keyboard users are safe: `scroll-padding-bottom: var(--ln-chat-clearance)` in `ln-overrides.css` scrolls a focused link above the bar, and `tests/a11y/chat-panel-size.spec.ts` checks that with Tab (SC 2.4.11 holds).

**To close:** a design change to where the closed bar sits on the search page (for example docked so it never floats over content, or the page given bottom room equal to the bar), shown on a canvas first. No CSS tweak to the bar itself fixes this: any floating bar covers whatever is under it at some scroll position. Then add a first-load check back to the spec.

Source: brand lane, CHAT FAILURES READY and the orchestrator's 23:57 answer, 2026-11-13.
