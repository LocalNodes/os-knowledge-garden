# READY 5 (HELD, not in the first batches): new issue on ai_vdb_provider_qdrant

- **Kind:** new issue (bug report, no patch)
- **Where:** https://git.drupalcode.org/project/ai_vdb_provider_qdrant/-/work_items (template `Default`)
- **Title:** QdrantProvider::indexItems() deletes the whole batch's points before embedding, so a failed embedding loses vectors
- **Project / branch:** drupal/ai_vdb_provider_qdrant, 1.0.x at e12c3df (2026-07-25; also tagged 1.3.3). That is the commit we run.
- **Category / priority:** bug, normal
- **Replaces our draft:** `patches/issues/ai-vdb-provider-qdrant-embed-before-delete.md`
- **Patch:** none. Our fix is a subclass in our own module.
- **Why held (three reasons):**
  1. **On stock code the loss does not happen yet.** #3612764 shows that `deleteItems()` deletes nothing today, because the point ids are hashed twice. Our site saw the loss only because it carries a local fix for that. So this issue is real only after #3612764 (MR !8) is merged. Post it then, and say so in the first line.
  2. What "a failed embedding" looks like here depends on ai_search #3584070, where READY 1 is a comment. Wait for a maintainer's direction there.
  3. This queue has three issues waiting for review since late October with no maintainer reply (#3612763, #3612764, #3612765).
- **Duplicate search (2026-11-11):** none found in this project for delete, embed, rate limit, indexItems.
- **What was tested, and where:** the point counts below are from our site (Gemini embeddings on a free key, Qdrant, the commit above plus our local fix for the double hash, ai_search 1.3.0-alpha6 plus our local change that lets rate-limit errors through; our build carries both local patches, but whether both were applied on the day of the counts is not confirmed, so check with the build lane before posting). The order of calls was read at lines 911 and 918. Our own subclass has a Kernel test; no upstream test was written. Not reproduced on a clean install.
- **Codex review (2026-11-11):** FIX; rewritten for all five blocking points (narrower failure claim, site observations instead of steps, the `skipDeleteItemIds` point removed, resolution tied to #3584070, disclosure true only after Tom's read). Round 2: still FIX on three wording points and one new one ("once deletes reach the right points"); all four are applied and not re-reviewed. It stays held anyway.
- **Before posting:** Tom reads it and puts it in his own words. Re-read #3612764 and #3584070 first and adjust the text to what was merged and decided.

## Text to post

## AI disclosure

Generated with the help of an LLM: it traced the code and drafted this text. I reviewed and edited it, and the numbers are from my own site.

## Problem/motivation

Follow-up to #3612764: once deletes reach the right points, the order inside `QdrantProvider::indexItems()` matters. For a batch it calls `deleteItems()` for every item first, and only then, per item, `getEmbedding()` and `insertIntoCollection()`.

- If `getEmbedding()` throws for one item, the method exits. That item and every later item in the batch have lost their old points and have no new ones.
- With an `EmbeddingBase` strategy as it is today, a provider error that persists after the single-chunk fallback is caught inside the strategy and those chunks are left out (AI Search #3584070). The old points are already gone, fewer or no new ones are inserted, and the item is still returned as indexed.

Either way, content that search could find before the run is missing afterwards.

### Site observations (not reproduced on a clean install)

Seen on a site running 1.0.x at e12c3df, ai_search 1.3.0-alpha6 and Gemini embeddings. The site's build carries a local fix for the double hash (#3612764) and a local change that lets rate-limit errors through:

- A collection of 106 points dropped to 48 when the embeddings provider answered 503 part way through a reindex batch.
- A later per-minute 429 did the same (234 to 166).

To reproduce independently you need: working deletes (#3612764), an index that already has points, and an embeddings provider that fails part way through a batch of several items.

## Proposed resolution

Per item, require that all of the item's chunks were embedded before deleting its old points; then delete, then insert. Keep the old points when embedding fails or comes back incomplete. How a failure is detected should follow whatever AI Search #3584070 settles on.

## Remaining tasks

- [ ] Agree on the order, and whether it belongs in the base class
- [ ] Merge request with a test (I can do this)

## User interface changes

None.

## API changes

None.

## Data model changes

None.

/label ~"category::bug"
