#!/usr/bin/env bash
# DRAFT: review only. Host runs a reviewed copy OUTSIDE the lane; never source it.
# Host-only arguments: absolute lane root, DDEV project name, private state root.
# The host must provision .lane-requests and dependencies; this never starts DDEV.
set -euo pipefail
export LC_ALL=C
umask 077
die() { printf 'lane-test-runner: %s\n' "$1" >&2; exit 2; }
[[ $# == 3 && $EUID != 0 ]] || die 'need three host arguments and a non-root user'
lane_root=$(realpath -e -- "$1")
project=$2
state_root=$(realpath -e -- "$3")
script_path=$(realpath -e -- "${BASH_SOURCE[0]}")
[[ -d $lane_root && -f $lane_root/.ddev/config.yaml ]] || die 'not a DDEV lane'
[[ $project =~ ^[a-z0-9][a-z0-9-]{0,62}$ ]] || die 'invalid host project name'
[[ $script_path != "$lane_root/"* ]] || die 'copy reviewed script outside lane first'
[[ $state_root != "$lane_root" && $state_root != "$lane_root/"* ]] || die 'state must be outside lane'
[[ -d $state_root && -O $state_root && $(stat -c %a -- "$state_root") == 700 ]] || die 'state must be host-owned mode 700'
for tool in docker timeout flock cmp stat head cat; do command -v "$tool" >/dev/null || die 'missing host tool'; done
state="$state_root/$project"
mkdir -p -- "$state"
exec 9>"$state/runner.lock"
flock -n 9 || die 'this lane already has a runner'
compgen -G "$state/*.active" >/dev/null && die 'unfinished run: host must reconcile before restart'
[[ -d $lane_root/.lane-requests && ! -L $lane_root/.lane-requests ]] || die 'host must provision a real request directory'
cd -- "$lane_root/.lane-requests"
[[ $(pwd -P) == "$lane_root/.lane-requests" ]] || die 'request directory redirects outside lane'
set -o noclobber
shopt -s nullglob
container="ddev-$project-web"
# Absolute path: kernel tests start child processes from another directory.
phpunit=(php vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml.dist)
# Expand only inside the container's fixed wrapper, never in the host shell.
# shellcheck disable=SC2016
inner_timeout='timeout -k 10s "$@"; rc=$?; case $rc in 124|137) exit 97;; esac; exit "$rc"'
check_container() {
  local actual
  actual=$(timeout -k 5s 15s docker inspect --format '{{.Id}} {{.State.Running}} {{index .Config.Labels "com.ddev.site-name"}} {{index .Config.Labels "com.ddev.approot"}}' "$container") || return 1
  read -r container_id running site app_root <<< "$actual"
  [[ $running == true && $site == "$project" && $app_root == "$lane_root" ]]
}
while :; do
  for request in *.req; do
    [[ $request =~ ^[0-9]{8}T[0-9]{6}Z\.req$ ]] || continue
    stem=${request%.req}
    [[ ! -e $state/$stem.done && ! -e $state/$stem.active ]] || continue
    if [[ -e $stem.log || -L $stem.log || -e $stem.exit || -L $stem.exit ]]; then
      printf 'skipped: result path already exists\n' > "$state/$stem.done"
      continue
    fi
    printf 'claimed\n' > "$state/$stem.active"
    exec {log_fd}>"$stem.log"
    rc=64
    suite=''
    cmd=()
    if [[ -f $request && ! -L $request && $(stat -c %h -- "$request") == 1 && $(stat -c %s -- "$request") -le 32 ]]; then
      IFS= read -r suite < "$request" || true
      case $suite in
        ai-unit) cmd=("${phpunit[@]}" html/modules/custom/social_ai_indexing/tests/src/Unit); seconds=300 ;;
        import-unit) cmd=("${phpunit[@]}" html/modules/custom/localnodes_import/tests/src/Unit); seconds=300 ;;
        platform-unit) cmd=("${phpunit[@]}" html/modules/custom/localnodes_platform/tests/src/Unit); seconds=300 ;;
        ai-kernel) cmd=("${phpunit[@]}" html/modules/custom/social_ai_indexing/tests/src/Kernel); seconds=3000 ;;
        import-kernel) cmd=("${phpunit[@]}" html/modules/custom/localnodes_import/tests/src/Kernel); seconds=3000 ;;
        platform-kernel) cmd=("${phpunit[@]}" html/modules/custom/localnodes_platform/tests/src/Kernel); seconds=3000 ;;
        js-unit) cmd=(node node_modules/vitest/vitest.mjs run); seconds=300 ;;
        *) cmd=() ;;
      esac
    fi
    if ((${#cmd[@]})) && cmp -s -- "$request" <(printf '%s\n' "$suite"); then
      if check_container; then
        rc=0
        # Drain after 5 MiB so a full log causes neither SIGPIPE nor a lost exit code.
        if {
          printf 'suite=%s; limit=%ss; container=%s\n' "$suite" "$seconds" "$container_id"
          timeout -k 10s "$((seconds + 60))s" docker exec --user "$(id -u):$(id -g)" --workdir /var/www/html \
            --env SIMPLETEST_DB=mysql://db:db@db:3306/db \
            --env SIMPLETEST_BASE_URL=http://localhost --env SYMFONY_DEPRECATIONS_HELPER=weak \
            "$container_id" sh -c "$inner_timeout" \
            lane-suite "${seconds}s" "${cmd[@]}"
        } 2>&1 | (head -c 5242880; head_rc=$?; cat >/dev/null; exit "$head_rc") >&"$log_fd"; then
          pipe_codes=("${PIPESTATUS[@]}")
        else
          pipe_codes=("${PIPESTATUS[@]}")
        fi
        rc=${pipe_codes[0]}
        [[ ${pipe_codes[1]} == 0 ]] || die 'cannot write capped log; host must reconcile active run'
      else
        printf 'REFUSED: running container does not match approved lane/project\n' >&"$log_fd"
        rc=125
      fi
    else
      printf 'REFUSED: require one exact allowlisted suite plus newline in a regular, unlinked file\n' >&"$log_fd"
    fi
    exec {log_fd}>&-
    printf '%s\n' "$rc" > "$stem.exit"
    case $rc in
      124|125|126|127|137) die 'timeout or infrastructure failure: host must reconcile active run' ;;
    esac
    reason=completed
    [[ $rc != 97 ]] || reason=inner-timeout-or-kill
    [[ $rc != 64 ]] || reason=refused-request
    printf 'exit=%s; reason=%s\n' "$rc" "$reason" >| "$state/$stem.active"
    mv -- "$state/$stem.active" "$state/$stem.done"
  done
  sleep 2
done
