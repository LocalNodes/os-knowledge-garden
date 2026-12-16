# Demo video script (about 2.5 minutes)

**Short answer:** The video shows one thing working: a community library you can ask questions, where every answer links back to its source. It uses real P2P Foundation wiki pages that commons organizers already know. Everything on screen is in the "works now" list in DEMO-AUDIT.md. Federation and treasuries don't appear.

## Before recording

**1. Confirm the license.** The P2P Foundation wiki footer shows a Creative Commons Attribution-ShareAlike (CC BY-SA) badge and links to creativecommons.org/licenses/by-sa/4.0/. Checked 2026-11-03. That footer is the only evidence: the wiki's "P2P Foundation:Copyrights" page is empty, so don't cite it. In practice the license means three things:
- Credit the source. Each imported page should end with: "Source: P2P Foundation Wiki, [page URL], CC BY-SA 4.0."
- The imported pages stay CC BY-SA, so say that on the demo site.
- Many wiki pages quote other writers (Noema, Gaia Education, Yochai Benkler). Those quotes belong to their authors. Keep them as quotes with their citations, and don't present them as LocalNodes content.

**2. Build the demo site.** Make a new instance named something neutral like "Commons Library (demo)". Don't use the P2P Foundation's name or logo as the site name. Put this in the footer: "Demo site. Not affiliated with the P2P Foundation. Content from the P2P Foundation Wiki, CC BY-SA 4.0."

**3. Import these pages as Topics.** All five loaded fine on 2026-11-03.
- Bioregionalism
- Cosmo-Localization (and Cosmo-Localism)
- Commons-Based Peer Production
- Commons Transition

You can get the raw text with `index.php?title=<Page>&action=raw`. Importing is manual or needs a small script (see DEMO-AUDIT.md). Wait until search finds each page before recording.

**4. Rehearse three questions and check the answers.** These pages answer them:
- Q1: "What does bioregionalism organize life around?" Expected: watersheds and living landscapes, not administrative borders.
- Q2: "What is cosmo-localization, and who is it associated with?" Expected: global knowledge commons combined with local production. Jose Ramos.
- Q3: "How is commons-based peer production different from market or firm production?" Expected: Benkler's comparison. Contributors coordinate without hierarchy and create shared resources.

If an answer comes back wrong or without sources, change the question. Don't edit the answer.

**5. Record logged out,** at browser width 1280+. Use a clean browser profile with no bookmarks bar. Cut the roughly 10-second wait for each answer and show a "(sped up)" caption while the answer loads.

## Shot list and voiceover

**1. Hook (0:00–0:15).** On screen: the P2P wiki page for Bioregionalism, then a slow scroll showing how long it is.
VO: "Commons networks have written a lot down. Wikis, readers, meeting notes. The hard part is finding the right piece when someone asks."

**2. The library (0:15–0:35).** On screen: the demo site home, then the Topics list showing the imported pages with their source credit visible.
VO: "This is a LocalNodes site loaded with a few pages from the P2P Foundation wiki. Each page keeps its source and license."

**3. Search (0:35–0:50).** On screen: type "watershed" into the search box. It goes to `/search/all/watershed`. Show the results and the AI overview panel above them, if it filled in.
VO: "Plain search works as you'd expect."

**4. Ask, first question (0:50–1:20).** On screen: open the chat box, type Q1, jump-cut to the answer, then zoom in on the numbered sources.
VO: "Or just ask. The assistant answers only from this community's own pages, and it shows where each point came from."

**5. Check the source (1:20–1:40).** On screen: click a source link. The original topic opens, then scroll to the line that backs the answer.
VO: "Every claim can be checked. If the source doesn't say it, you'll see that."

**6. Ask a harder question (1:40–2:05).** On screen: Q3, then the answer with two or more sources.
VO: "It can draw on several pages at once. That helps when a new member asks how something works and the answer is spread around."

**7. Who it's for (2:05–2:25).** On screen: the site home again, with the group's name in the header.
VO: "I set this up for your group. I bring in your documents, host it, and train your people. You keep your content and can export it any time."

**8. Ask (2:25–2:40).** On screen: a plain end card with Tom's contact.
VO: "I'm running a few paid pilots with commons and bioregional groups. If your group's knowledge is hard to find, I'd like to hear about it."

## Leave out

- Wallet login, treasuries, Safe and governance. None of it is ready, and web3 stays off until the Phase 19 security fix ships.
- "Connected communities" or federation. It isn't built. If you mention it at all, say "I'm also working on connecting groups to each other" in the voiceover only, with nothing on screen.
- Cascadia's fictional content.
- The chat widget's page source. It contains a session token.
