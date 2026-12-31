#!/bin/bash
# Runs composer install and tries again when it fails.
#
# About a hundred patches come from www.drupal.org, git.drupalcode.org and
# Open Social's patch server at install time, and composer-patches neither
# caches nor retries them: one dropped connection fails the whole install, and
# with it a test shard or the image build.
#
# A failed attempt can leave a package unpacked but only partly patched, and
# the next install would take it as done. So everything Composer installs is
# removed before each new attempt. The downloaded packages stay in Composer's
# own cache, so a new attempt repeats little more than the patches.
#
# Usage: bash scripts/ci/composer-install.sh [composer install options]
# Run it from the folder that holds composer.json. The exit status is that of
# the last attempt.
#
# COMPOSER_INSTALL_WAITS  Seconds to wait before each new attempt, one number
#                         per attempt (default "15 45 90": four attempts).
set -u

[ -f composer.json ] || { echo "composer-install.sh: no composer.json in $PWD" >&2; exit 2; }

# The install paths in composer.json, and vendor. Git ignores all of them.
INSTALLED=(vendor html/core html/modules/contrib html/profiles/contrib html/themes/contrib html/libraries drush/contrib)

read -r -a waits <<<"${COMPOSER_INSTALL_WAITS:-15 45 90}"
attempt=1
while true; do
  composer install "$@"
  rc=$?
  [ "$rc" -eq 0 ] && exit 0
  if [ "$attempt" -gt "${#waits[@]}" ]; then
    echo "composer-install.sh: attempt $attempt failed (exit $rc), giving up" >&2
    exit "$rc"
  fi
  wait_s="${waits[$((attempt - 1))]}"
  echo "composer-install.sh: attempt $attempt failed (exit $rc), trying again in $wait_s seconds" >&2
  rm -rf "${INSTALLED[@]}"
  sleep "$wait_s"
  attempt=$((attempt + 1))
done
