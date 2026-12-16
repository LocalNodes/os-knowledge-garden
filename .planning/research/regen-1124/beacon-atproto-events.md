> **Note, 2026-11-24 (lead):** the checks in this file were run by a research agent. The lead confirmed only that the `techne-sdk` npm package exists (MIT, v0.11.0, updated 2026-11-22). The "0 of 636 outside accounts" result has not been re-run.

# Techne's Beacon and AT Protocol events

Read-only web research, 2026-11-24. Every claim carries a label: **confirmed** (seen in a primary source or in live public data), **inferred** (my reading of the evidence), or **not found**.

## The answer in five lines

1. Beacon's app code is not public. What is public: the MIT-licensed `techne-sdk` package on npm, about 200 published lexicon schemas under `pub.techne.draft.*`, developer docs at techne.computer, a type browser at techne.pub, and Techne's own personal data server (PDS), `pds.techne.town`, whose records anyone can read.
2. Beacon writes and reads the community-owned records: `community.lexicon.calendar.event` and `community.lexicon.calendar.rsvp`, byte-identical to the lexicon.community schema. Around them it adds its own `pub.techne.draft.*` records: listings, places, sources, curation and private spaces. It has about 44,000 indexed events, mostly mirrored from public city calendars in the Boulder area, New Orleans and Martha's Vineyard.
3. An event an outside site writes from its own account is **not shown today**. I looked up events from all 636 outside repos that hold this record type, and Beacon's public query service returned none. A lookup by URI of one outside event also came back empty, while Techne's own events came back.
4. Techne's design does allow outside events. Its rules call events "source types anyone may write", and its docs give a call to get a record indexed at once (`pub.techne.draft.sync.indexRecord`). In practice, then: write the record on your own PDS, send that signed hint, and either ask a Techne steward collective to list it or ask to become a credentialed publisher. The route that is confirmed working is the in-app "Suggest a source", which turns a calendar website into a mirror account.
5. Publishing once does reach several readers. Smoke Signal (now an indexer of 152,590 events network-wide), atmo.rsvp and OpenMeet all use the same record, and Smoke Signal already shows Techne-hosted accounts.

## a. Is Beacon's code public?

| Point | Label | Evidence |
|---|---|---|
| No public repo for the Beacon app | **confirmed (not found)** | gitcoinco on GitHub: the newest repos are `gitbook-KB`, `gitcoin_co_30` and `buzz-mirror-bot`, none of them Beacon. GitHub org `technefoundation`: one public repo, `ePDS-upstream`, a fork of `hypercerts-org/ePDS` ("extended PDS with smoother sign-up / login experience"), last pushed 2026-09-29, no licence file. GitHub search for "techne atproto" and "beacon atproto events": nothing. crates.io has no `regenos-lexicons`, the Rust crate the schemas cite. Tangled: not found. |
| Their code lives on a private Git host | **confirmed** | Techne's publisher records give `"codeRepo": "https://buzz.gitcoin.co/git/afd48fef…/commons.git"`. That address asks for a login. |
| The SDK is published | **confirmed** | npm `techne-sdk` 0.11.0, **MIT**, 17 versions from 2026-10-30 to 2026-11-22, about 12 MB unpacked, built on `@atproto/*` packages. Description: "sign in ('Sign in with Techne', browser OAuth), put, query, useEvent and the read-time check for apps on the Techne platform." Its listed repo, `github.com/technefoundation/sdk`, returns 404, so it is private. https://www.npmjs.com/package/techne-sdk |
| The SDK's status conflicts between sources | **confirmed** | The Gitcoin forum said on 2026-10-01 that "the sdk moves to 2027" and on 2026-10-19 that there is "an sdk in private alpha too". Yet the npm package and the docs at https://techne.computer (quickstart, reference, `llms.txt`, an MCP server at `https://techne.computer/mcp`) are public now. |
| Lexicons are published | **confirmed** | `_lexicon.draft.techne.pub` TXT → `did:plc:cbtfheqpi4g6vlrha4tpoh53` (handle `lexicons.techne.town`), which holds 200 `com.atproto.lexicon.schema` records. They are browsable at https://techne.pub (78 record types, 13 space types, 55 methods). |
| Stack | **confirmed in part** | The app is built on Expo (the privacy policy names Expo for push notifications and app updates). The servers are in Helsinki and Nuremberg, behind Amazon CloudFront. The read service is in Rust: the schemas cite `crates/regenos-read/src/trust.rs`. The SDK is TypeScript. |
| Store status | **confirmed** | iOS: "Beacon by Techne", https://apps.apple.com/us/app/beacon-by-techne/id6805626662 , version 0.1.4 (24 Oct), "made by Techne for Gitcoin", sign-in by phone number. The App Store developer of record is an individual's account. Android: only "submitted to Google Play on 12 Nov" (https://techne.town/releases.html). |
| Websites | **confirmed** | https://beacon.gitcoin.co (the web app plus privacy and terms) · https://techne.town (apps and handles) · https://techne.computer (developers) · https://techne.pub (types). |

## b. Which record types Beacon writes and reads

**Confirmed: Beacon uses the community records for events and RSVPs, unchanged.**

- Techne's type registry lists both as platform types. `GET https://beacon.gitcoin.co/xrpc/pub.techne.draft.registry.getType?nsid=community.lexicon.calendar.event` answers `"origin":"platform","state":"indexed","recordCount":44071`. For `community.lexicon.calendar.rsvp` it answers `recordCount":168`.
- The schema in Techne's registry matches https://github.com/lexicon-community/lexicon/blob/main/community/lexicon/calendar/event.json exactly: same required fields, properties and defs (diffed 2026-11-24).
- Techne's own schema text says so: the event listing record "Curates a borrowed community.lexicon.calendar.event onto the curator's own calendar", and the event config record is a "Sidecar to a community.lexicon.calendar.event … Composition over extension — never modifies the borrowed event."
- Beacon's privacy policy: "Beacon's shared commons account publishes an event with only its name, time and place … Anyone can see it, on Beacon and on the open network." Profiles are "published to an open network (the AT Protocol)".

**Confirmed: what is on `pds.techne.town` (read 2026-11-24 with `com.atproto.sync.listRepos`, `describeRepo` and `listRecords`).**

- 446 accounts. 37 hold `community.lexicon.calendar.event` (56,536 event records in all), 45 hold `community.lexicon.calendar.rsvp` (168 RSVPs, every one pointing at an event on Techne's own PDS), and 128 hold `pub.techne.draft.actor.profile` (app users).
- Service accounts:
  - `commons.techne.town` is the anonymous public-events account.
  - `almanac.techne.town` and `almanac-featured.techne.town` hold curated "scenes", using `coop.lexicon.scene` and `coop.lexicon.event.listing`.
  - `rule-curator.techne.town` and `commons-correction.techne.town` handle curation, corrections and `org.hypercerts.funding.receipt`.
  - 27 `mirror-*.techne.town` accounts each mirror one public calendar. Their handle prefixes and event addresses point to Boulder County, Longmont, Golden, CU Boulder, New Orleans and Martha's Vineyard.
  - Collective accounts include `regenhub.techne.town` and `cohere.techne.town`.
- Collections in use, apart from the two community ones: `pub.techne.draft.*` (event.listing, event.config, place, source, publisher, provenance, derivation, sameAs, collective, membership, credential, verdict, feed.recipe and more), plus `coop.lexicon.*` and a few `app.bsky.*`.
- Example mirror record: `at://did:plc:ie6uzd3uvalwmiw3cgbped4m/community.lexicon.calendar.event/bzi2gvshwxy22`. It carries `name`, `startsAt`, `endsAt`, `status: …#scheduled`, `uris` linking the county page, and `locations` holding a `#uri` link to a `pub.techne.draft.place`, a `community.lexicon.location.geo` point and a `community.lexicon.location.address`. Its `pub.techne.draft.source` sidecar records the original web page and when it was last seen.
- The forum post that explains the mirrors (2026-10-01): "we built an adapter that pulls a city's public event calendars into at protocol, so beacon (and anyone else) can read them." https://gov.gitcoin.co/t/october-2026-techne-update-techne-gets-a-name-a-pilot-and-a-launch-date/25394

**Confirmed: private material stays off the public network.** Beacons (personal plans), circles, invites and attendee details live in permissioned "spaces" on Techne's servers (`pub.techne.draft.space.*`). These are not public repo records.

## c. Would Beacon show an outside site's events?

| Point | Label | Evidence |
|---|---|---|
| Today, no outside events are in Beacon's index | **confirmed** | The relay's `com.atproto.sync.listReposByCollection?collection=community.lexicon.calendar.event` (relay1.us-east.bsky.network) lists 673 repos, 37 of them Techne's. I asked Beacon's query service (`pub.techne.draft.query.countRecords`, type = event, author in each batch of 50) about the other 636 and got **0** records. The same query for one Techne mirror account returned 149. `query.getRecords` for one outside event URI returned `{"records":[]}`, while two Techne event URIs came back. `query.listRejections` for that outside author was empty, so the record was never indexed, not refused. |
| This is the query service, not the app screen | **inferred** | The service at beacon.gitcoin.co and techne.computer is the read layer the app uses. I did not look at the app's Town list itself. |
| The design allows outside events | **confirmed (Techne's own text)** | The trust rule for `community.lexicon.calendar.event` and `pub.techne.draft.place`: "these are source types anyone may write and every such record counts as a source". It adds that a record "counts as curated only when its author holds a live credential from an admin writer (the commons root, or an operator the root names) over a publisher/self declaration". The docs say: "The SDK's `put` writes, then hints `pub.techne.draft.sync.indexRecord` {uri} so the record is indexed at once rather than when the relay brings it." |
| Why outside events are missing | **inferred** | The docs say an unhinted record is "still indexed when the relay brings it", yet none from outside is there. The likeliest reading is that the indexer follows only the repos it knows (its own PDS and accounts that have signed in or sent a hint), not the whole network. |
| What decides display once indexed | **confirmed (mechanisms) / inferred (weights)** | The Beacon feed is a published recipe (`pub.techne.draft.feed.recipe`, "Lit near you"). It ranks `community.lexicon.calendar.event` by graph distance, proximity, ending-soon and soon-ness. Its seed is a "scene" collective, `almanac-featured`. Proximity uses the `community.lexicon.location.geo` point, and the Town list is filtered by town or map cell, so **an event without a geo location will probably not surface in the map or Town** (inferred). Moderation uses `pub.techne.draft.verdict` labels (spam, obscene, takedown) from trusted writers, plus operator-only `registry.blockIndex` and `purgeType`. The "Featured" strip shows events that steward collectives list with `pub.techne.draft.event.listing` (release notes, 12 Nov). |
| The working route for an outside source today | **confirmed** | The app has "Suggest a source": "Don't see an event in Town? Suggest a website or newsletter at the end of the list." That turns a site into a Techne mirror account. Releases: https://techne.town/releases.html ; App Store notes. |

## d. What an outside publisher needs

All **confirmed** from the lexicon and AT Protocol docs unless marked otherwise.

1. **An account on a PDS.** Any PDS will do: bsky.social, another host, a self-hosted one, or a free handle on `pds.techne.town` (`describeServer`: `availableUserDomains [".techne.town"]`, `inviteCodeRequired: false`).
2. **Credentials.** An app password for a server-side script, or AT Protocol OAuth for an app. Techne's SDK uses OAuth: "The person signs in at their own PDS … a handle from any other PDS works".
3. **The write call.** `com.atproto.repo.createRecord` (or `putRecord` with your own stable record key, which suits a site re-publishing the same event) with `collection: "community.lexicon.calendar.event"` and `repo: <your DID>`.
4. **The record.** Source: https://github.com/lexicon-community/lexicon/blob/main/community/lexicon/calendar/event.json (repo MIT; schema last changed 2026-05-18). Also at https://techne.pub/community.lexicon.calendar.event/
   - Key `tid`. **Required: `name`, `createdAt`.** Everything else is optional.
   - Optional fields: `description`, `startsAt`, `endsAt` (datetime), `mode` (`#virtual`, `#inperson`, `#hybrid`), `status` (`#planned`, `#scheduled`, `#rescheduled`, `#cancelled`, `#postponed`), `locations` (array, union of `#uri`, `community.lexicon.location.address`, `.fsq`, `.geo`, `.hthree`), `uris` (array of `{uri, name}`), `rsvpExpected` (boolean).
   - In practice, give `startsAt` with a UTC offset, `endsAt`, a `geo` location (latitude and longitude as strings) and an `address`. Techne's query document maps its `start`, `end`, `location` and `text` roles to these fields, and assumes two hours when `endsAt` is missing.
5. **RSVP record**, if you take RSVPs: `community.lexicon.calendar.rsvp`, required `subject` (a strongRef, uri plus cid) and `status` (`#interested`, `#going`, `#notgoing`). https://github.com/lexicon-community/lexicon/blob/main/community/lexicon/calendar/rsvp.json
6. **To reach Beacon specifically** (inferred from Techne's docs; untested):
   - After each write, call `pub.techne.draft.sync.indexRecord {uri}` on `did:web:techne.computer#atproto_appview`. It is authorised "as the record's author only … an atproto service-auth JWT (aud = the platform's DID, lxm = this method) or the author's own session", and it is rate-limited per DID.
   - Hint again after a delete.
   - To be featured, a Techne collective must list the event. To count as a curated publisher, you need a `pub.techne.draft.publisher/self` declaration and a credential from Techne's commons root.

## e. Other apps that read the same event record

| App | Label | Evidence |
|---|---|---|
| Smoke Signal | **confirmed** | https://smokesignal.events (loaded 2026-11-24): "an event discovery and browsing application, indexing 152,590 events and 8,279 RSVPs published across the ATmosphere … Hosting or attending? Head to atmo.rsvp or OpenMeet." Its recent-activity list already shows Techne-hosted accounts. Its code README (https://tangled.org/smokesignal.events/smokesignal, MIT) says the original live app "was sunset in July 2026" and the site is now a read-only archive and indexer. So it **reads** but no longer creates events. |
| atmo.rsvp | **confirmed** | https://atmo.rsvp, "Events for the open social web": create and browse. A third-party issue (https://github.com/singi-labs/sifa-workspace/issues/214) says it writes `community.lexicon.calendar.event` to the user's own PDS. |
| OpenMeet | **confirmed (uses AT Protocol) / inferred (reads this record)** | https://openmeet.net, an open-source Meetup alternative with an "AT Protocol & Federation" page. Smoke Signal sends hosts to it. I did not open its lexicon list. |
| Techne / Beacon | **confirmed** | Reads and writes it (above). Outside authors are not yet indexed. |
| Others | **inferred** | The relay lists 673 repos holding the record, on many PDSes: `eurosky.social`, `opnmt.me` (likely OpenMeet), `selfhosted.social`, `blacksky.app`, `unconference.events`, a local `boulderevents.directory` PDS, and others. Open Evnt (https://evnt.directory) is a separate event format with atproto support, not this lexicon. |

Publishing once as `community.lexicon.calendar.event` reaches Smoke Signal's index and atmo.rsvp-style apps now, and could reach Beacon (with the hint or a listing). **Inferred.**

## f. Roadmap, pilots, partners, where they talk

| Point | Label | Evidence |
|---|---|---|
| Techne is the Gitcoin reboot, aimed at a 501(c)(3) | **confirmed (planned, not formed)** | "the planned structure is a 501(c)(3)" (2026-10-01); "the new 501c3 were building in 2026-2027" (2026-10-12); "techne is expected to spin out of gitcoin as its own entity" (2026-11-20). |
| Pilots and product list | **confirmed** | Beacon is pilot 1 (events). Buoy is pilot 2 (local money, where QF now lives). Patch would "help neighbors agree on achievable problems"; Kiln "would coordinate philanthropic giving locally" (2026-10-14). love.fund "powers the funding section of the techne app" and stays with Gitcoin (2026-11-20). The national launch, once aimed at mid-December, is postponed "until the app is ready"; launches go city by city (2026-11-05). |
| Pilot towns | **forum: confirmed pseudonyms only / towns: inferred** | The forum says only "NODE ZERO", "NODE ONE", and "Beacon pilots continue in three locations" (2026-11-11). Mirror accounts and event addresses on `pds.techne.town` point to the Boulder area (Colorado), New Orleans and Martha's Vineyard. |
| Roadmap | **confirmed** | love.fund: "the roadmap runs in 5 half-year epochs, h1 2027 through h1 2029" (2026-11-20). An outside decision-map for 2027: https://gov.gitcoin.co/t/techne-2027-a-decision-map-for-evidence-portability-funding-and-spinout/25465 |
| Integrations named | **confirmed** | AT Protocol personal data stores as the shared data layer. "An AT Protocol ecosystem of fundable causes and ventures" (love.fund). Hypercerts funding receipts appear in curator records. The ePDS fork comes from Hypercerts. |
| Where they talk | **confirmed** | Gitcoin governance forum: https://gov.gitcoin.co (monthly Techne updates, the steward meeting notes thread https://gov.gitcoin.co/t/transition-stewards-meetings-notes/25349). Gitcoin Telegram, linked from gitcoin.co: https://t.me/+TIzf8MYT7DY0YWVh . X: https://x.com/gitcoin . Contact and feedback are inside the Beacon app. No Techne Discord, forum or Bluesky profile found (`techne.town` has no Bluesky profile). |

## Sources

- Gitcoin forum threads: https://gov.gitcoin.co/t/october-2026-techne-update-techne-gets-a-name-a-pilot-and-a-launch-date/25394 · https://gov.gitcoin.co/t/transition-stewards-meetings-notes/25349 · https://gov.gitcoin.co/t/theres-been-a-sudden-wave-of-interest-in-where-gitcoin-is-headed-but-have-we-earned-it/25427 · https://gov.gitcoin.co/t/techne-2027-a-decision-map-for-evidence-portability-funding-and-spinout/25465
- Beacon: https://apps.apple.com/us/app/beacon-by-techne/id6805626662 · https://beacon.gitcoin.co/privacy · https://beacon.gitcoin.co/terms · https://techne.town/releases.html
- Techne developer pages: https://techne.computer · https://techne.computer/llms.txt · https://techne.computer/docs/building-an-app.md · https://techne.pub · https://www.npmjs.com/package/techne-sdk
- Live data: `https://pds.techne.town/xrpc/com.atproto.sync.listRepos` · `https://beacon.gitcoin.co/xrpc/pub.techne.draft.registry.getType?nsid=community.lexicon.calendar.event` · relay `https://relay1.us-east.bsky.network/xrpc/com.atproto.sync.listReposByCollection?collection=community.lexicon.calendar.event` · https://plc.directory
- Lexicons: https://github.com/lexicon-community/lexicon (MIT) · https://lexicon.community
- Other readers: https://smokesignal.events · https://tangled.org/smokesignal.events/smokesignal · https://atmo.rsvp · https://openmeet.net
