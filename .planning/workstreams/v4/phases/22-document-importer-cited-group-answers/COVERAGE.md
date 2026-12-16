# API Coverage — Phase 22

> Full coverage by default. Opt-outs are explicit, reasoned decisions.
> Two external APIs are in scope. The MediaWiki Action API is new in this phase (KNOW-02, D-13). The Gemini API is the existing v1.0 integration, which this phase reconfigures (caps, thinking level, system prompt, content-parts patch) but doesn't extend.
> Surface sources: MediaWiki API:Main_page and API:Etiquette (www.mediawiki.org, cited in 22-RESEARCH.md § Pattern 5 and 6); Gemini API capabilities as reached through drupal/gemini_provider dev-1.x @ d77b52955a (22-AI-SPEC.md §3, §4).

## MediaWiki Action API (`api.php`), read-only, via `localnodes_import` (22-18, 22-24)

| capability | decision | reason |
|---|---|---|
| action=parse (text, revid, displaytitle; redirects; no edit links or TOC) | INTEGRATE | |
| meta=siteinfo siprop=general (sitename, server, articlepath, generator) | INTEGRATE | |
| action=query meta=siteinfo siprop=rightsinfo (license url and text) | INTEGRATE | |
| maxlag parameter (polite non-interactive use) | INTEGRATE | |
| format=json formatversion=2 | INTEGRATE | |
| RSD discovery (EditURI link) and generator meta for wiki detection | INTEGRATE | |
| action=parse prop=sections / links / categories / templates / images / langlinks | OPT-OUT | not needed: a Topic stores the rendered page text; links are absolutised from the text itself and images are dropped by the sanitiser |
| action=query prop=revisions (content in wikitext) | OPT-OUT | not needed: action=parse gives sanitisable HTML with quotes and credits intact (D-13); raw wikitext would need a renderer |
| action=query list=search / prefixsearch / opensearch | OPT-OUT | explicitly out of scope: organizers paste addresses (D-13); no wiki browsing or search screen in this phase |
| action=query list=allpages / categorymembers (bulk enumerate a wiki) | OPT-OUT | explicitly out of scope: imports are per address, capped at 50 lines (max_urls); crawling a wiki isn't a Phase 22 feature |
| action=query prop=info / pageprops | OPT-OUT | not needed: parse returns title and revid, which is all the Source box and refresh need |
| action=login / clientlogin / tokens | OPT-OUT | explicitly out of scope: only public pages are imported (KNOW-02); no authenticated wiki access |
| action=edit / upload / move / delete / any write action | OPT-OUT | explicitly out of scope: the importer never writes to a source wiki |
| action=compare (diff between revisions) | OPT-OUT | not needed yet: refresh replaces the page text with the current revision and records the new revid; showing a diff could come with a later refresh UI |
| Wikibase / REST API (`/w/rest.php`) | OPT-OUT | not needed: the Action API covers every MediaWiki the corpus uses, including the P2P Foundation wiki |

## Gemini API (through drupal/gemini_provider and the drupal/ai provider layer)

| capability | decision | reason |
|---|---|---|
| generateContent (chat) for the group assistant agent loop | INTEGRATE | |
| generateContent (chat) for the search AI overview | INTEGRATE | |
| systemInstruction (via ChatInput::setSystemPrompt) | INTEGRATE | |
| generationConfig.maxOutputTokens | INTEGRATE | |
| generationConfig.thinkingConfig.thinkingLevel | INTEGRATE | |
| responseMimeType + responseSchema (structured output) for the citation judge | INTEGRATE | |
| embedContent (gemini-embedding-001, 3072 dimensions) for indexing and query | INTEGRATE | |
| generationConfig.temperature / topP / topK | OPT-OUT | explicitly out of scope: Gemini 3 guidance says keep the default; the provider drops 0 values anyway, and 3.6 deprecates them (AI-SPEC pitfall 14) |
| streamGenerateContent (streaming) | OPT-OUT | explicitly out of scope: streaming would bypass the server-side citation rewrite (AI-SPEC pitfall 18; D-19) |
| native functionCall/functionResponse parts (thought signatures) | OPT-OUT | not needed yet: gemini_provider replays tool turns as text today; switching needs a provider upgrade that round-trips thoughtSignature (AI-SPEC §4b note) |
| structured output on the agent loop (structured_output_enabled) | OPT-OUT | explicitly out of scope: preview feature with function calling; it would apply to tool turns and reach DeepChat as raw JSON (AI-SPEC §4b) |
| cachedContents (context caching) | OPT-OUT | not needed yet: per-question context is small (≤ ~8k tokens typical) and permission-partitioned |
| countTokens | OPT-OUT | not needed: token usage comes back on each response and is logged in answer_summary |
| files API / multimodal inputs (images, audio, PDF upload) | OPT-OUT | explicitly out of scope: text only; OCR and multi-modal media are deferred (CONTEXT Deferred Ideas) |
| batch prediction API | OPT-OUT | not needed: import embeddings run through the background worker per item; volumes are small |
| Google Search grounding / code execution tools | OPT-OUT | explicitly out of scope: answers must come only from the group's own pages (D-17, AI-SPEC dimension 4) |
