# What LocalNodes can demo today

Checked 2026-11-03.

**Short answer:** One live site works: Cascadia (cascadia.localnodes.xyz). Logged-out visitors can browse it, search it, and ask its AI assistant questions. The assistant answers in about 10 seconds and links each claim to the page it came from. That is the whole demo today. Of the three things meant to set LocalNodes apart, only "AI over the group's own knowledge, with sources" works. Federation between groups isn't built. Treasuries and governance aren't built to a usable level.

## How this was checked

- **Live site, from outside.** I made plain web requests to Cascadia as a logged-out visitor: the home page and listing pages, a search, one question to the chatbot, and two "AI overview" queries. I didn't log in or change anything.
- **Coolify (the hosting dashboard), read-only.** I looked at which apps are running and which settings they have. I didn't restart or deploy anything.
- **Code, read-only.** I read the repo to see what is built and what is only planned.
- **Local DDEV stack: not started.** Docker wasn't running on the Mac, and the live site answered every "works now" question, so starting it wasn't needed.

## Live instances

| Site | State |
|---|---|
| cascadia.localnodes.xyz | Up, healthy |
| boulder.localnodes.xyz | Down (503 error) |
| portland.localnodes.xyz | Down (503 error) |
| localnodes-dev, "live", open-social-coolify | Stopped |
| localnodes.xyz (landing page) | Up |
| app.localnodes.xyz | Down (503 error) |

Cascadia's content is made up. It is a fictional bioregional community, so organizers won't recognize it. That's why the demo script uses a new site seeded with P2P Foundation wiki pages.

Coolify lists no recent deployments for Cascadia, and it was last recreated on 2026-03-02. It is probably running v1.0-era code, not the current repo. None of the May web3 work is live. Check the image tag before saying otherwise.

Web3 is off on every live instance (no `WEB3_ENABLED` setting on Cascadia).

## Works now

Each of these was seen working on Cascadia today.

- **A public community site.** The home stream, topics, events and member profiles are readable without logging in.
- **Keyword search.** Use the URL `/search/all/<word>`, or the search box, which goes there. A search for "solstice" returned only the Solstice event. "watershed" returned the watershed event and the welcome post, and a nonsense word returned "no results". The old `?keys=` form of the URL ignores the search word and lists all content, so don't link to it.
- **The AI assistant ("LocalNodes Liaison").** It's a chat box in the corner of every page, and it works when logged out. I asked: "What groups exist here and what are people working on around food?" It gave a structured answer with numbered sources, each linking to the real page. The answer took about 10 seconds, so cut that wait in the video.
- **The AI overview on the search page.** This is a short AI summary of what the site says on a topic, with sources. Its panel is on the search results page and fills in after the page loads. Through its API, "watershed monitoring" returned a cited summary. "Seed saving" returned nothing, which is correct because no content covers it. I didn't watch the panel fill in a real browser, so check that once before recording.

## Works with small fixes (or not checked live)

- **Citation numbers skip.** One answer cited [1], [2] and [4] but had no [3]. It's cosmetic, but a viewer will notice.
- **Groups are hidden from logged-out visitors.** The "All groups" page is empty when logged out. That means each group's own assistant (the product's stated core value) can't be checked from outside. It was built and tested in v1.0 but wasn't re-checked live today. Log in to verify it before promising it.
- **Uploading PDFs and Office files into the knowledge base.** Built in v1.0, not re-checked live.
- **Importing an organizer's documents.** There's no importer. Today, content gets onto a site either through a demo-content module (YAML files loaded at install, the way `boulder_demo` works) or by posting it by hand. For a pilot, "import your docs" means a small script per source, or manual posting. My rough guess: about 1 day for the first script, such as a wiki-page slice, then a few hours per new source type. This drives pilot cost.
- **A P2P-wiki demo site.** It doesn't exist yet. It needs a new instance (the `provision-instance.yml` GitHub workflow made one in about 4 minutes in March) plus the import above.
- **Boulder and Portland.** Down. Restart them or retire them.
- **Self-service sign-up (the v2.0 Nuxt app).** Paused at about 82% done. A done-for-you pilot doesn't need it.

## Not built

- **Federation between groups or communities.** It exists only as plans in `docs/community-exchange/`. No code for it is in the custom modules.
- **Group treasuries that hold and move real money.** The Safe (multi-signature wallet) layer is a mock on the PHP side, and the balance feature was abandoned. These are v3.0 Phases 20–25, not started.
- **Governance and voting.** Out of scope until after treasuries.
- **The marketplace and greenhouse story** (`docs/community-exchange/`). Design documents only.

## ⚠ Fix login security (Phase 19) before turning on web3 for any hosted community

The wallet login (`siwe_login`) has a known hole. Each login uses a one-time code (a "nonce"), but the code is never marked as used and isn't tied to the wallet address or browser session. So anyone who captures a login message can replay it and log in as that person.

**Rule:** don't host any community with `WEB3_ENABLED=true` until Phase 19 (single-use, address-bound nonce) has shipped and been tested. Pilots run with web3 off, which is the default.
