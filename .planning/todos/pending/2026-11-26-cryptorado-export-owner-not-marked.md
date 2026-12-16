# The practice show site's export owner is not marked as one

Found by Codex, second pass, on demo-pack-cryptorado at d0a216f99 (`.chief-reviews/cryptorado-pack-codex-second-pass.md`). Rated LOW, "unlikely".

The README and `walk.yml` name Tamsin Reyes as the export owner. Her entry in `packs/cryptorado/content/entity/user.yml` has no `export_owner: true`. The loader needs that key to record the owner and give her the site-manager role.

How it would happen: an operator turns export on for a demonstration and signs in as Tamsin, as the README says. The export page then answers 403. Export is off by default, which is also why the walk's export step does not catch the omission.

Fix: add `export_owner: true` to Tamsin's entry. Add a check that the loaded owner is the one `walk.yml` names.
