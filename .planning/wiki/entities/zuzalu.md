---
title: Zuzalu City
created: 2026-09-12
updated: 2026-09-12
type: entity
tags: [pop-up-village, network-nations, platform, self-described]
sources: [raw/articles/zuzalu.md, raw/articles/network-nations.md]
confidence: medium
---

# Zuzalu City

## What the source says

`https://zuzalu.city` redirects; the final URL recorded at fetch time (2026-09-12) was
**`https://www.zuzalu.city/`**, titled "Zuzalu City" with the meta description "Zuzalu City Powered
By Ethereum Community Fund."

What came back is a **software product surface, not an about page**. The page presents itself as a
self-hosted application in beta: its own navigation offers Home, Communities (labelled "V0.5"),
Events (with a "Legacy" marker), dApps (labelled "New!" and "V0.1"), plus Shop and Watch both
marked "SOON." The page carries the line "ZUZalu city is open source" next to a GitHub link, and a
"Legacy Registry App" entry. The site's own copy reads "Welcome to the new Zuzalu City! Stay up to
date below," with calls to "Join the Discussion," "View All Spaces," "View All On-Going" and "View
All Events."

The only substantive announcement on the fetched page is the site's own **Beta Version Upgrade**
notice: "We've just rolled out a major Beta upgrade—our default chain has officially moved from
Scroll to Mainnet!" followed by "Any data previously created on Scroll is now marked as 'Legacy'
and need to be recreated on Mainnet now."

The page's own outbound links point its documentation and mission statement elsewhere: a Docs link
(`bit.ly/ZuSoftware-doc`) and an **About** link to `zuzalu.gitbook.io/zuzalu-beta-docs/welcome/`
titled "zuzalu.city vision and mission," plus X/Twitter, Farcaster, a Matrix "Builder Chat", Medium,
Paragraph and a YouTube podcast. Neither the vision/mission GitBook nor the docs were fetched in
this pass.

## Key facts and dates

- Final URL after redirect: `https://www.zuzalu.city/` (HTTP 200), fetched 2026-09-12.
- The site self-identifies as **beta** in its own header badge and as **open source**.
- The site states it is "Powered By Ethereum Community Fund" (meta description).
- Per the site's own upgrade notice, the default chain moved **from Scroll to Ethereum Mainnet**,
  and pre-migration data is flagged "Legacy" and must be recreated. The notice does not carry a
  date on the fetched page.
- Feature maturity, as the site labels it: Communities V0.5, dApps V0.1, Shop and Watch "SOON."
- The page renders an event calendar for **September 2026** with no populated events, and the
  "On-Going Events" / "Upcoming Events" carousels show only empty "By:" placeholders — consistent
  with a client-rendered app whose data did not load for a scraper.
- The Network Nations Alliance's own site references Zuzalu in a different register: its podcast
  Ep 11, "Let a Thousand Societies Bloom," is described as Vitalik Buterin "reflecting on Zuzalu,
  examining tensions between kinship vs. purpose-driven communities, permanence vs. mobility"
  ^[raw/articles/network-nations.md].

## Open questions and debates

- **The fetched page does not define what Zuzalu is.** It does not state what the original Zuzalu
  gathering was, when or where it happened, who organised it, or what relationship the current
  `zuzalu.city` software has to that gathering. The site puts that material behind its "About"
  GitBook, which was not fetched — so this page deliberately does not assert it.
- The source does not say who operates or governs Zuzalu City today, nor what "Powered By Ethereum
  Community Fund" means in terms of funding, control, or endorsement.
- The source does not explain what the Scroll→Mainnet migration cost users beyond "recreate your
  data," nor whether any migration path exists for Legacy records.
- Whether the empty event/community listings reflect genuinely low activity or only a scraper-
  visible rendering gap is **unresolved from this fetch alone**.
- The source does not connect itself to the pop-up-village framing used by
  [[valley-of-the-commons]] or to the [[network-nations]] Alliance; that association is made by
  those sources, not by zuzalu.city.

## LocalNodes position

LocalNodes decided (Tommy, Slack 2026-09-11, `.hermes.md` Purpose): "Current focus: serve the
Network Nations movement — their knowledge gardens first (garden.networknations.network), then
pop-up villages (Valley of the Commons, Zuzalu). Judge every piece of work by whether it moves
LocalNodes toward that, not by feature count."

Zuzalu therefore sits in the **second** tier of that ordering, after the knowledge gardens. The
same Purpose statement records the near-term forcing function as "ETHOnline 2026 (The Graph and ENS
prizes), one-week prototype cadence."

## Related

- [[network-nations]]
- [[valley-of-the-commons]]
- [[localnodes]]
- [[commons]]

## Source

`raw/articles/zuzalu.md` · requested `https://zuzalu.city`, final URL
`https://www.zuzalu.city/` · fetched 2026-09-12
