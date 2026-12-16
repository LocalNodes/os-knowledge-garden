# Should each group have chat?

**Decision draft — 2026-11-11.** Keep the group's existing chat. Pilot one connector, chosen with the first co-op, while keeping Open Social messaging as the fallback. LocalNodes should hold the durable documents and decision records. Do not add a chat server to every community site yet.

The brief names Discord, Slack, Loomio and spreadsheets as current tools. That is an input, not verified evidence of what our first pilot uses. Ask the organizer before choosing a connector.

## Costs and effort: how to read these estimates

All build ranges below are **our estimates**, in engineer-days, including permissions, retries and basic tests; they are not supplier quotes. They assume existing hosting and assistant services. Monthly figures are incremental **per community site**, not per Drupal Group, with text chat and light attachments, excluding voice/video, tax and staff time.

Price anchor: DigitalOcean lists 2 GB / 1 CPU at $12/month, 4 GB / 2 CPUs at $24, and 8 GB / 4 CPUs at $48 ([pricing](https://www.digitalocean.com/pricing/droplets), checked 2026-11-11). Budget storage/backups separately. Below, allowances include a small backup reserve; sizing remains **UNVERIFIED by load tests**. Self-hosting also needs patching, restores, account removal and incident response. At an assumed $50/hour, even two hours/month adds $100: labour can exceed the server bill.

## (a) Rocket.Chat and Open Social

These are **two different Drupal projects**:

- `rocket_chat`: stable 3.0.1, August 4, 2022; last listed development update April 22, 2023; marked “Minimally maintained” (“Maintainers monitor issues, but fast responses are not guaranteed”) and “Considered feature-complete by its maintainers.” Declares `^9.4 || ^10`, so **Drupal 10.6 is within its declared range; Drupal 11 is not**. Supports Group-managed channels. Actual compatibility with our Drupal 10.6.21 / Open Social 13.1.0 stack is **UNVERIFIED**, especially the Group dependency and current server API ([project](https://www.drupal.org/project/rocket_chat), checked 2026-11-11; local versions: `composer.lock`).
- `rc`: explicitly supplies Open Social's user-menu chat icon and Group chat launch button, user sync and channel mapping. Project page last updated July 27, 2023, no release listed, no security advisory coverage. Drupal 10.6, 11 and Open Social 13 compatibility are **UNVERIFIED**; this is not evidence of a maintained OS13 integration ([project](https://www.drupal.org/project/rc), checked 2026-11-11).

Rocket.Chat's published 9.0 migration guide removes Drupal login and restricts Custom OAuth to premium plans. An old integration is therefore not a ready-made sign-in solution ([authentication changes](https://docs.rocket.chat/v1/docs/prepare-for-authentication-changes-in-9-0-0), checked 2026-11-11).

Starter is free for up to 50 users, one workspace per organization; do not assume a hosting operator can claim unlimited Starter workspaces ([plan conditions](https://docs.rocket.chat/docs/nonprofit-program), checked 2026-11-11). Server code is MIT outside specified exceptions; enterprise directories have separate subscription terms. “Open source” does not make every bundled feature MIT ([licence](https://github.com/RocketChat/Rocket.Chat/blob/develop/LICENSE), [EE licence](https://github.com/RocketChat/Rocket.Chat/blob/develop/apps/meteor/ee/LICENSE), checked 2026-11-11).

**Estimate:** 10–20 days for server, identity/membership sync, embed/mobile handoff and notifications; assistant/capture adds 5–10. Budget **$55–100/month** for a small non-HA deployment, beyond Drupal. Current guidance allocates 4 GiB to the app and 4 GiB to MongoDB, listing three database replicas; resilient separate replicas cost more ([requirements](https://docs.rocket.chat/docs/system-requirements), checked 2026-11-11). Self-hosting gives storage control, but operators can access ordinary server-readable messages. Group departures must revoke chat access. Members still need moderation, reporting and retention rules. Good capacity for 10–30 people; poor cost and maintenance fit for an unproven pilot.

## (b) Other self-hosted chat

| Option and verified integration | Build estimate; monthly allowance | Privacy, moderation and 10–30-person fit |
| --- | --- | --- |
| **Matrix / Element.** Drupal `matrix_api` 2.0.6 supports Drupal 10/11 but publishes outward only. 3.0.0-beta2 adds inbound events; its release declares `^11.1`, while prose says 11.2+. E2EE is not supported by this integration ([module](https://www.drupal.org/project/matrix_api), checked 2026-11-11). | 10–20 days; **$30–60** for a small homeserver, database and backups, estimated. OS13 identity sync remains UNVERIFIED. | Best sovereignty/federation option. Encryption, bot key handling, federation abuse and membership sync add operational work. Element's AGPLv3 Community suite targets 1–100 users but disclaims commercial-production suitability; distinguish that support position from licence rights ([suite](https://element.io/en/server-suite/community), checked 2026-11-11). Good if the house already wants Matrix; otherwise another app. |
| **Mattermost.** Drupal Webform Mattermost 2.0.0 sends form submissions, declares Drupal 8/9/10; it is not Group chat, SSO or an assistant integration ([module](https://www.drupal.org/project/webform_mattermost), checked 2026-11-11). | 10–20 days; **$20–40**. Vendor guidance starts at 1 CPU / 2 GB ([requirements](https://docs.mattermost.com/deployment-guide/software-hardware-requirements), checked 2026-11-11). | Familiar channel model; server-readable records and operator moderation burden. Free Entry is the commercial binary's free mode, intended below 50 users, with a 10,000-channel-message history limit. Do not confuse it with an unrestricted community licence ([editions](https://docs.mattermost.com/product-overview/editions-and-offerings), checked 2026-11-11). Little advantage for a small house already using chat. |
| **Zulip.** Official APIs support messages, events and bots; no maintained Drupal-specific adapter was found in the official integration catalogue or Drupal search: **UNVERIFIED**, not proof none exists ([API](https://zulip.com/api/), [catalogue](https://zulip.com/integrations/), checked 2026-11-11). | 10–20 days; **$20–40**. Minimum 2 GB plus swap on a dedicated VM ([requirements](https://zulip.readthedocs.io/en/stable/production/requirements.html), checked 2026-11-11). | Topics suit asynchronous house discussions. Server-readable messages; own moderation and account lifecycle. Self-host software is free, but unlimited mobile push requires eligibility or payment; grassroots communities can register for free access ([terms/prices](https://zulip.com/self-hosting/), checked 2026-11-11). Strong small-group option if members accept moving. |

## (c) Connect existing chat

**Feasible first adapters:** Slack has incoming webhooks and slash commands; Discord has webhooks and application commands ([Slack posts](https://docs.slack.dev/messaging/sending-messages-using-incoming-webhooks/), [Slack commands](https://docs.slack.dev/interactivity/implementing-slash-commands/), [Discord posts](https://docs.discord.com/developers/resources/webhook), [Discord commands](https://docs.discord.com/developers/interactions/application-commands), checked 2026-11-11). Telegram has a Bot API and privacy mode that limits message intake ([API](https://core.telegram.org/bots/api), [privacy](https://core.telegram.org/bots/features#privacy-mode), checked 2026-11-11).

**Not equivalent adapters:** Signal's `signal-cli` is explicitly unofficial; do not promise a supported bot ([maintainer](https://github.com/AsamK/signal-cli), checked 2026-11-11). WhatsApp access to existing household groups, eligibility and pricing are **UNVERIFIED**: the [official Groups page](https://developers.facebook.com/documentation/business-messaging/whatsapp/groups/) returned HTTP 429 on 2026-11-11. Use manual sharing/capture for both until verified.

**Estimate:** 3–5 days for one outbound adapter; another 7–15 for linked-account assistant queries and reviewed capture. Budget **$0–10/month** marginal queue/hosting, plus metered assistant usage and any provider charges; existing chat subscriptions remain the group's expense. Five complete connectors are not a single small feature.

Post decisions/new-document links only after opt-in. Use authenticated private replies for cited answers; a chat role is not a Drupal permission. Save selected chat text as a **draft** with author, source, date and audience; a member confirms it. Never interpret reactions as a binding vote or let the assistant approve spending. Keep private document titles/excerpts out of shared channels. Existing moderators keep chat moderation; LocalNodes owns connector abuse controls, revocation and capture/takedown handling. Best fit for 10–30 people because habits stay intact, but privacy boundaries need explicit tests.

## (d) Open Social messaging only

Built-in private messages support one or multiple recipients and email notification; these are conversations, not documented automatic Group-membership channels ([manual](https://communitytalks.getopensocial.com/manual-features-and-site-settings/private-messages), checked 2026-11-11). Estimate **1–3 days** to validate/configure the installed feature, **$0** separate-server cost, with Drupal storage/email usage. No cited assistant or durable decision capture comes free with it. Membership changes, reporting and operator access still need checking; no E2EE claim. Adequate for occasional house coordination, weaker if members already live in mobile chat.

## Ranked recommendation

1. **Existing chat + one opt-in connector**, staged outbound first, then private questions and human-confirmed capture.
2. **Built-in messaging only**, the immediate fallback and first choice if the pilot wants no connector.
3. **Matrix/Element**, when a group explicitly wants self-hosted chat and owns its operation.
4. **Zulip**, for a house prioritizing searchable topic discussions.
5. **Mattermost**, usable but little pilot-specific advantage.
6. **Rocket.Chat Drupal integration**, pending a funded compatibility/authentication spike.

**Strongest argument against #1:** it preserves dependence on outside services and splits the group's attention and records. Identity linking and preventing private-answer leaks may cost more than a clean self-hosted chat. Reverse the recommendation if the pilot requires a single sovereign system and will fund its upkeep.

---

**Review (Claude orchestrator, 2026-11-11):** read in full; five supplier claims re-fetched from their first-party pages (both Rocket.Chat Drupal projects, the Rocket.Chat 9.0 authentication changes, matrix_api, Mattermost Entry). All five hold; one wording fix made to the rocket_chat maintenance status. The other sources, prices and all build estimates were not re-checked.
