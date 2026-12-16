# Shared by tests/walk/local.sh and tests/walk/existing.sh (sourced, not run).
#
# walk_export_build <sha> <work dir>: exports the commit to <work>/src with
#   `git archive` (checked against <work>/src/.walk-commit) and builds
#   docker/Dockerfile from it as localnodes-walk:<sha7>, unless that image exists.
# walk_tiktoken <image>: the tokenizer vocabulary the install's search indexing
#   needs. The stack has no outside network, so the file is fetched once, checked
#   against the sha256 the library pins, and kept in ~/.cache/localnodes-walk/tiktoken.
#   Sets TIKTOKEN_DIR and VOCAB_NAME.
# Both expect REPO, say and fail from the caller.
#
# walk_networks_missing <project>: true when a container of the project (running
#   or stopped) is joined to a network that no longer exists (networks of stopped
#   sites may be removed to free Docker's address pool). Compared by the stored
#   network id, so networks remade under the same names still count as missing. Such containers cannot
#   start; `docker compose up -d --force-recreate` remakes them on new networks,
#   volumes kept.
# walk_up_flags <project>: prints --force-recreate when walk_networks_missing.
# walk_remove_networks <project>: after a stop, removes the project's own two
#   networks (<project>_walk, <project>_walk-edge) by name, each only when it
#   exists, carries that project's compose label and no running container is
#   attached. Never a volume, container,
#   image, pattern or prune.
# SITE_ROLE_GROUP_ROLES_PHP: for drush php:eval. Reads back what the platform's
#   install step (_localnodes_platform_protect_private_groups() in
#   localnodes_platform.install) leaves: the site roles sitemanager and
#   contentmanager are not admin roles, and every group role tied to one of them
#   (each group type, outsider and insider scope) is not an admin role and
#   holds no permissions. Prints one "SITE ROLE IN GROUPS: ..." line per role
#   that differs, then "site-role group roles: <n> read, <k> differ". No such
#   group role at all is a difference too (nothing was read back).
# walk_admin_role_change <before file> <after file> <moved|fresh> [<gains>]:
#   what the start on the cut did to the administrator role, from two
#   read-backs (an "is_admin <0|1>" line and one "perm <name>" line for each
#   stored permission). Prints the lines for admin-role.txt; a line that
#   starts with "ADMIN ROLE CHANGED" fails the leg. A moved site keeps its
#   role as the cut before stored it, so without <gains> any difference
#   fails. <gains> is the cut's own list of permission names, separated by
#   "|": the moved site's role must then have gained exactly those. A
#   permission taken away, another one gained, a listed one not gained (or
#   already held before) and a changed is_admin each fail, and each is named
#   in full. A fresh site is not compared against a list.

walk_export_build() {
  local sha="$1" work="$2" image="localnodes-walk:${1:0:7}"
  if [ "$(cat "$work/src/.walk-commit" 2>/dev/null)" != "$sha" ]; then
    [ ! -e "$work/src" ] || fail "$work/src holds another export; give this commit its own work directory"
    say "Exporting ${sha:0:7} to $work/src"
    mkdir -p "$work/src"
    git -C "$REPO" archive "$sha" | tar -x -C "$work/src"
    echo "$sha" > "$work/src/.walk-commit"
  fi
  if ! docker image inspect "$image" >/dev/null 2>&1; then
    say "Building $image from docker/Dockerfile (log: $work/build.log)"
    (cd "$work/src" && docker build -f docker/Dockerfile -t "$image" \
      --label "org.opencontainers.image.revision=$sha" . >"$work/build.log" 2>&1) \
      || fail "the image build failed; see $work/build.log"
  fi
}

walk_tiktoken() {
  local image="$1" url sha256
  TIKTOKEN_DIR="$HOME/.cache/localnodes-walk/tiktoken"
  read -r url sha256 VOCAB_NAME < <(docker run --rm --network none --entrypoint php "$image" -r \
    'require "/var/www/html/vendor/autoload.php"; $e = \Yethee\Tiktoken\EncoderProvider::ENCODINGS["cl100k_base"]; echo $e["vocab"], " ", $e["hash"], " ", sha1($e["vocab"]), "\n";')
  mkdir -p "$TIKTOKEN_DIR"
  if ! echo "$sha256  $TIKTOKEN_DIR/$VOCAB_NAME" | sha256sum -c --status 2>/dev/null; then
    say "Fetching the tokenizer vocabulary the library pins (sha256 $sha256)"
    curl -sfL --max-time 120 -o "$TIKTOKEN_DIR/$VOCAB_NAME.part" "$url" || fail "could not fetch $url"
    echo "$sha256  $TIKTOKEN_DIR/$VOCAB_NAME.part" | sha256sum -c --status || fail "the vocabulary's sha256 does not match the library's pin"
    mv "$TIKTOKEN_DIR/$VOCAB_NAME.part" "$TIKTOKEN_DIR/$VOCAB_NAME"
  fi
  chmod a+rx "$TIKTOKEN_DIR"; chmod a+r "$TIKTOKEN_DIR/$VOCAB_NAME"
}

walk_networks_missing() {
  local project="$1" c n
  for c in $(docker ps -aq --filter "label=com.docker.compose.project=$project"); do
    # The stored network id, not the name: a plain `up` may already have made
    # new networks of the same names, which these containers still cannot use.
    for n in $(docker inspect --format '{{range $k, $v := .NetworkSettings.Networks}}{{$v.NetworkID}} {{end}}' "$c"); do
      docker network inspect "$n" >/dev/null 2>&1 || return 0
    done
  done
  return 1
}

walk_up_flags() {
  if walk_networks_missing "$1"; then echo "--force-recreate"; fi
}

walk_remove_networks() {
  local project="$1" n
  for n in "${project}_walk" "${project}_walk-edge"; do
    docker network inspect "$n" >/dev/null 2>&1 || continue
    if [ "$(docker network inspect --format '{{index .Labels "com.docker.compose.project"}}' "$n")" != "$project" ]; then
      echo "kept network $n: it does not belong to the project $project"; continue
    fi
    if [ "$(docker network inspect --format '{{len .Containers}}' "$n")" = "0" ]; then
      docker network rm "$n" >/dev/null && echo "removed network $n"
    else
      echo "kept network $n: a container is still attached"
    fi
  done
}

walk_admin_role_change() {
  local before="$1" after="$2" kind="$3" gains="${4:-}" b a admin_b admin_a lost new expected extra missing n
  b="$(grep -E '^(is_admin|perm) ' "$before" || true)"; a="$(grep -E '^(is_admin|perm) ' "$after" || true)"
  if [ "$kind" != moved ] || [ -z "$gains" ]; then
    if [ "$b" = "$a" ]; then echo "administrator role: unchanged by the start on the cut (is_admin and every stored permission)"; return 0; fi
    echo "administrator role: changed by the start on the cut: $(diff <(echo "$b") <(echo "$a") | grep -E '^[<>]' | sed 's/^</before:/; s/^>/after:/' | tr '\n' ';' | cut -c1-600)"
    if [ "$kind" = moved ]; then echo "ADMIN ROLE CHANGED: the start on the cut changed the moved site's administrator role (admin-role-before.txt, admin-role-after.txt)"; fi
    return 0
  fi
  admin_b="$(sed -n 's/^is_admin //p' "$before" | head -1)"; admin_a="$(sed -n 's/^is_admin //p' "$after" | head -1)"
  lost="$(LC_ALL=C comm -23 <(sed -n 's/^perm //p' "$before" | LC_ALL=C sort -u) <(sed -n 's/^perm //p' "$after" | LC_ALL=C sort -u))"
  new="$(LC_ALL=C comm -13 <(sed -n 's/^perm //p' "$before" | LC_ALL=C sort -u) <(sed -n 's/^perm //p' "$after" | LC_ALL=C sort -u))"
  expected="$(tr '|' '\n' <<< "$gains" | sed 's/^ *//; s/ *$//' | grep -v '^$' | LC_ALL=C sort -u)"
  extra="$(LC_ALL=C comm -23 <(echo "$new" | grep -v '^$') <(echo "$expected"))"
  missing="$(LC_ALL=C comm -13 <(echo "$new" | grep -v '^$') <(echo "$expected"))"
  if [ "$admin_b" != "$admin_a" ]; then echo "ADMIN ROLE CHANGED: is_admin went from ${admin_b:-unread} to ${admin_a:-unread} on the moved site"; fi
  while IFS= read -r n; do [ -z "$n" ] || echo "ADMIN ROLE CHANGED: the start on the cut took a permission from the moved site's administrator role: $n"; done <<< "$lost"
  while IFS= read -r n; do [ -z "$n" ] || echo "ADMIN ROLE CHANGED: the moved site's administrator role gained a permission that is not on the cut's list: $n"; done <<< "$extra"
  while IFS= read -r n; do [ -z "$n" ] || echo "ADMIN ROLE CHANGED: the moved site's administrator role did not gain a permission on the cut's list: $n"; done <<< "$missing"
  echo "administrator role: gained $(echo "$new" | grep -c -v '^$') permissions by the start on the cut; the cut's list has $(echo "$expected" | grep -c -v '^$')"
  while IFS= read -r n; do [ -z "$n" ] || echo "administrator role gained: $n"; done <<< "$new"
}

SITE_ROLE_GROUP_ROLES_PHP='$sites = ["sitemanager", "contentmanager"]; $bad = 0; $n = 0; foreach ($sites as $id) { $r = \Drupal\user\Entity\Role::load($id); if ($r !== NULL && $r->isAdmin()) { $bad++; echo "SITE ROLE IN GROUPS: site role $id is an admin role\n"; } } $et = \Drupal::entityTypeManager(); if ($et->hasDefinition("group_role")) { foreach ($et->getStorage("group_role")->loadMultiple() as $gr) { if (!in_array($gr->getGlobalRoleId(), $sites, TRUE)) { continue; } $n++; $what = []; if ($gr->isAdmin()) { $what[] = "is an admin role"; } $p = $gr->getPermissions(); sort($p); if ($p !== []) { $what[] = "holds " . implode(", ", $p); } if ($what !== []) { $bad++; echo "SITE ROLE IN GROUPS: group role " . $gr->id() . " (site role " . $gr->getGlobalRoleId() . ", " . $gr->getScope() . " scope, group type " . $gr->getGroupTypeId() . ") " . implode("; ", $what) . "\n"; } } } if ($n === 0) { $bad++; echo "SITE ROLE IN GROUPS: no group role tied to sitemanager or contentmanager was found, so nothing was read back\n"; } echo "site-role group roles: $n read, $bad differ\n";'
