---
created: 2026-11-11
title: "Export: an RPC URL with an API key in its path is not scrubbed"
area: launch
source: "22.2 export job, orchestrator's export rulings (flags)"
---

Launch-gate todo, from the orchestrator's export rulings. The export's secret scan looks for the values of known keys. An Ethereum RPC URL can carry its API key in the path (for example `https://<provider>/v3/<key>`). If such a URL is ever stored in config instead of coming from `ETHEREUM_PROVIDER_URL`, the archive keeps it.

Fix: on export, replace the stored provider address with the keyless default (Pocket Network's public portal, the same default `localnodes_web3` uses) in the dumped config, whatever was stored. Test in `SiteExportTest`, written RED first: a stored keyed URL is absent from the archive and the keyless default is in its place.
