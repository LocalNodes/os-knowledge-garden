---
created: 2026-11-11
title: Bonfires: connect, do not compete (a read-only door into a group's library)
area: product
priority: after-first-pilots
---

# Bonfires: connect, do not compete

Tom (11-11): Bonfires (bonfires.ai) may be our biggest competitor; can we make them a feature or a connection?

## What Bonfires is (their home page and docs front page, read 11-11; nothing deeper verified)

- A hosted "shared AI" for a team. An agent sits in the group's Telegram, Discord, Slack or WhatsApp chat and its meetings, reads everything, and every 20 minutes turns recent talk into a knowledge graph. Members ask the agent in chat.
- Connects to Notion, Google Drive, Linear, HubSpot and others. Offers an MCP connection so Claude Desktop, Cursor and similar tools can query a group's Bonfire.
- Deployed by their team today ("permissionless deployment" is described as coming). No self-hosting or open-source statement. Access is by a Genesis NFT (0.1 ETH on their docs page); paid articles over x402; a $KNOW token described as coming.
- Their named users are crypto projects, hackathons and events (ETH Boulder is one).
- No public API reference found. The MCP connection is the only documented door.

## Where we overlap and where we do not

- Same promise in one line: a group's shared memory with an assistant that answers from it.
- Different source: they capture what people say in chat, without anyone filing it. We answer from what the group chose to write down in its own library.
- Different owner: theirs is a hosted service their team deploys. Ours is the community's own site, open source, exportable, runnable on its own server.
- Different first users: crypto-native teams and events for them; housing co-ops and land trusts for us, who would not put house records into a chat bot run by a company they have not heard of.

## Orchestrator's view

Do not depend on them and do not chase their feature (ambient chat capture breaks the privacy line our pilots rest on). Build one small generic thing that makes us connectable to them and to anything like them:

1. **A read-only door into a group's library** (an MCP endpoint, and the same data as a plain feed): only the groups an organizer switches it on for, only what that key's holder may read, off by default, named in the site terms as a data handler when on. A community that already runs a Bonfire in its chat can then plug its LocalNodes library in as a source; the same door serves Claude Desktop and any other assistant. The readable library export already produces the content.
2. **Later, the other direction:** "bring in from chat": a summary or decision the chat agent produced lands in the library as a draft a member approves. Needs their side to offer it; their MCP may be enough.
3. **A conversation with their team** is Tom's to open (ETH Boulder is common ground). Logged as a partner lead, not outreach to send now.

## Before building

- Read their MCP documentation properly and try it against a public Bonfire.
- Decide the access model (per-group key, revocable, logged).
- (withheld from the public copy: legal advice)
