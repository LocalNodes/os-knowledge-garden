#!/bin/bash
# Shell test for scripts/ci/composer-install.sh, with a stand-in composer: no
# network and no real install. Output is TAP; non-zero when any check fails.
#
# Usage: bash scripts/ci/tests/composer-install.test.sh
set -u

SCRIPT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)/composer-install.sh"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
N=0
FAIL=0
check() { # name, command...
  local name="$1"
  shift
  N=$((N + 1))
  if "$@"; then echo "ok $N - $name"; else FAIL=$((FAIL + 1)); echo "not ok $N - $name"; fi
}

# Fails FAILS times with exit 7, each time leaving a half-patched package. It
# notes its options and whether an earlier attempt's package is still there.
mkdir "$TMP/bin"
cat > "$TMP/bin/composer" <<'STANDIN'
#!/bin/bash
echo "$*" >> calls
[ -e html/core/half ] && echo leftover >> leftovers
mkdir -p html/core vendor
[ "$(wc -l < calls)" -le "$FAILS" ] && { touch html/core/half; exit 7; }
touch html/core/whole
STANDIN
chmod +x "$TMP/bin/composer"

run() { # case, failures; sets RC and leaves the case's folder in DIR
  DIR="$TMP/$1"
  mkdir -p "$DIR/html/modules/custom/ours"
  echo '{}' > "$DIR/composer.json"
  (cd "$DIR" && PATH="$TMP/bin:$PATH" FAILS="$2" COMPOSER_INSTALL_WAITS="0 0" \
    bash "$SCRIPT" --no-dev --no-progress) > /dev/null 2>&1
  RC=$?
}
calls() { wc -l < "$DIR/calls" | tr -d ' '; }

run clean 0
check "a good install runs once" test "$RC:$(calls)" = 0:1
check "the options reach composer" grep -qx "install --no-dev --no-progress" "$DIR/calls"

run retry 2
check "a failed install is tried again" test "$RC:$(calls)" = 0:3
check "each new attempt starts without the last one's packages" test ! -e "$DIR/leftovers"
check "our own modules are kept" test -d "$DIR/html/modules/custom/ours"

run giveup 9
check "it gives up after the last attempt with composer's exit status" test "$RC:$(calls)" = 7:3

mkdir "$TMP/empty"
check "it refuses a folder with no composer.json" bash -c 'cd "$1" && bash "$2" 2>/dev/null; [ $? -eq 2 ]' _ "$TMP/empty" "$SCRIPT"

echo "1..$N"
[ "$FAIL" -eq 0 ]
