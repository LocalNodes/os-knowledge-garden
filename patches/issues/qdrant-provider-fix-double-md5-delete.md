Status: draft, not posted. Nothing is posted upstream without approval.

**Already reported upstream.** [#3612764 "Points are not deleted because their IDs are hashed twice"](https://git.drupalcode.org/project/ai_vdb_provider_qdrant/-/work_items/3612764) (opened 2026-10-30, still open) describes this exact bug, and [MR !8](https://git.drupalcode.org/project/ai_vdb_provider_qdrant/-/merge_requests/8) (open) fixes it on the other side. Do not open a new issue. Post the comment below on #3612764 and attach `patches/qdrant-provider-fix-double-md5-delete.patch` from our repository by that file name.

Our patch applies to 1.0.x at e12c3df, which is both the head of 1.0.x and tag 1.3.3 on 2026-11-28. It touches only `src/QdrantClient.php`.

# drupal.org comment draft: Points are not deleted because their IDs are hashed twice (#3612764)

## Comment text

We hit the same bug: a node's old points stayed in the collection after a reindex, and `deleteItems()` reported nothing.

The path we traced matches the issue summary:

1. `QdrantClient::insertIntoCollection()` stores each point under `md5($drupal_long_id['value'])`.
2. `QdrantProvider::getVdbIds()` asks Qdrant for the points of the given Drupal ids, with `output_fields: ['id']`, so it returns those stored point ids, which are already hashed.
3. `QdrantClient::deleteFromCollection()` hashes every id it is given with `md5()` again before it sends `POST /collections/{name}/points/delete`.

The delete request names ids that do not exist. Qdrant acknowledges a delete of unknown ids without an error, so `deleteFromCollection()` sees `"status": "acknowledged"` and nothing is logged. In practice the old vectors are never removed, and a reindex adds new points beside them.

MR !8 fixes this in `getVdbIds()`: it returns `drupal_long_id` instead of `id`, so the one `md5()` in the delete call lands on the stored point id. We fixed it at the other end, and attach our patch as an alternative for the maintainers to weigh:

- `deleteFromCollection()` sends the ids it is given as they are (`'points' => array_values($ids)`) and no longer hashes them.
- `getVdbIds()` keeps returning Qdrant point ids, which is what its name and the base class (`AiVdbProviderClientBase::deleteItems()` passes the result straight to `deleteFromCollection()`) suggest.
- Only `deleteFromCollection()` changes. With MR !8, any other caller that passes real point ids to `deleteFromCollection()` would still have them hashed again.

Either fix ends the double hash. They should not both land, because together they would send unhashed Drupal ids to Qdrant.

We have carried our patch since February 2026. We have no automated test for it yet.

### Remaining tasks

- The maintainers choose one of the two fixes.
- Add a test that inserts a point, deletes it through `deleteItems()`, and checks the collection count.
