# The "What this means" disclosure in the public-record notice renders open

Found 2026-11-24 by the phase 38 lane during the browser look on `group_treasury` `7cf75e9` (screenshot: `lead-handoff/NOTICE-BEFORE-APPROVE-1124.png`).

On a payment page, the box "What becomes public" has a "What this means" part. The module asks for it closed (`PublicNotice.php`, a details element with `#open` FALSE, in two places). On the test site it showed fully open, with no toggle. So the theme, or a missing script or library on that page, renders the details element open.

Not checked: whether it is the same on other pages and on the live demo sites.

To do: open a payment page on a site running the released module and see whether the disclosure is closed and can be opened. If it is open everywhere, find out why (theme template for details, or the collapse library not attached on the lazy-built card) and fix it in our module or theme, with a browser test. Technical facts belong inside a closed "How this works" style disclosure (owner's wording rule), so an always-open one puts them in front of every member.

Not phase 38's code. Not a gate for the 1.0.0-alpha9 tag.
