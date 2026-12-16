#!/usr/bin/env bash
# What it takes to clear a group fund's stuck payment (safe-clearing-1125).
#
# Local chain only: a plain anvil with NO fork, on 127.0.0.1 only, so nothing is
# read from any network. Keys are made up in this run (openssl rand), held in shell
# variables only, never written to disk. Funds are made up (anvil_setBalance, mint).
#
# Safe v1.4.1 is deployed from the repo's own hash-pinned vendor files
# (tests/e2e/fork/vendor, see SOURCES.md): the singleton factory's presigned
# deployment for chain id 11155111, then the L2 singleton, proxy factory and
# fallback handler through the factory, each runtime code hash checked against the
# vendored one. Mock USDC from the same folder stands in for the dollar token.
#
# Usage: bash run.sh [path/to/foundry/bin]   (default ~/.local/opt/foundry-v1.8.6)
set -euo pipefail

FOUNDRY=${1:-$HOME/.local/opt/foundry-v1.8.6}
CAST=$FOUNDRY/cast
ANVIL=$FOUNDRY/anvil
HERE=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$HERE/../../.." && pwd)
VENDOR=$ROOT/tests/e2e/fork/vendor
PORT=18599
RPC=http://127.0.0.1:$PORT
CHAIN=11155111

say() { printf '%s\n' "$*"; }
rpc() { $CAST rpc --rpc-url "$RPC" "$@" >/dev/null; }
js() { python3 -I -c "import json,sys;print(json.load(open(sys.argv[1]))[sys.argv[2]])" "$@"; }

ANVIL_LOG=$(mktemp)
$ANVIL --host 127.0.0.1 --port $PORT --chain-id $CHAIN --base-fee 1000000000 --silent >"$ANVIL_LOG" 2>&1 &
ANVIL_PID=$!
trap 'kill $ANVIL_PID 2>/dev/null || true; rm -f "$ANVIL_LOG"' EXIT
for _ in $(seq 50); do $CAST chain-id --rpc-url "$RPC" >/dev/null 2>&1 && break; sleep 0.2; done
say "SETUP anvil $($ANVIL --version | head -1) pid $ANVIL_PID chain id $($CAST chain-id --rpc-url "$RPC"), no fork"

# --- made-up keys -------------------------------------------------------------
newkey() { printf '0x%s' "$(openssl rand -hex 32)"; }
addr() { $CAST wallet address --private-key "$1"; }
K1=$(newkey); K2=$(newkey); K3=$(newkey); KX=$(newkey); KR=$(newkey); KD=$(newkey)
PAYEE=$(addr "$(newkey)")
# Owners sorted by address (the Safe wants signatures in ascending owner order).
mapfile -t SORTED < <(for k in "$K1" "$K2" "$K3"; do printf '%s %s\n' "$(addr "$k" | tr A-F a-f)" "$k"; done | sort)
KA=${SORTED[0]#* }; KB=${SORTED[1]#* }; KC=${SORTED[2]#* }
A=$(addr "$KA"); B=$(addr "$KB"); C=$(addr "$KC"); X=$(addr "$KX"); R=$(addr "$KR"); D=$(addr "$KD")
for a in "$A" "$B" "$C" "$X" "$R" "$D"; do rpc anvil_setBalance "$a" 0x56BC75E2D63100000; done # 100 ETH each
say "SETUP owners A=$A B=$B C=$C (threshold 2), stranger X=$X (no role), fee-service stand-in R=$R, payee=$PAYEE"

# --- Safe v1.4.1 from the vendored, hash-pinned bytes --------------------------
FJ=$VENDOR/safe-singleton-factory/$CHAIN.json
FSIGNER=$(js "$FJ" signerAddress); FADDR=$(js "$FJ" address)
rpc anvil_setBalance "$FSIGNER" 0x56BC75E2D63100000
$CAST publish --rpc-url "$RPC" "$(js "$FJ" transaction)" >/dev/null
[ "$($CAST keccak "$($CAST code --rpc-url "$RPC" "$FADDR")")" = 0x2fa86add0aed31f33a762c9d88e807c475bd51d0f52bd0955754b2608f7e4989 ] || { say "factory code hash mismatch"; exit 1; }
say "SETUP singleton factory at $FADDR, code hash matches SOURCES.md"

expected_hash() { # vendored runtime code hash from SOURCES.md for a file name
  grep -F "| safe-1.4.1/$1.json |" "$VENDOR/SOURCES.md" | awk -F'|' '{gsub(/ /,"",$5); print $5}'
}
deploy() { # name -> address
  local j=$VENDOR/safe-1.4.1/$1.json salt init a
  salt=$(js "$j" salt); init=$(js "$j" initcode); a=$(js "$j" address)
  $CAST send --rpc-url "$RPC" --private-key "$KD" "$FADDR" "${salt}${init#0x}" --gas-limit 8000000 >/dev/null
  [ "$($CAST keccak "$($CAST code --rpc-url "$RPC" "$a")")" = "$(expected_hash "$1")" ] || { say "$1 code hash mismatch" >&2; exit 1; }
  printf '%s' "$a"
}
SINGLETON=$(deploy safe_l2_singleton); PFACTORY=$(deploy safe_proxy_factory); FALLBACK=$(deploy fallback_handler)
say "SETUP safe_l2_singleton $SINGLETON, safe_proxy_factory $PFACTORY, fallback_handler $FALLBACK, each code hash matches SOURCES.md"

USDC=0x00000000000000000000000000000000000Ca5E0
rpc anvil_setCode "$USDC" "$(js "$VENDOR/MockUSDC.json" runtime)"

SETUP_DATA=$($CAST calldata "setup(address[],uint256,address,bytes,address,address,uint256,address)" "[$A,$B,$C]" 2 0x0000000000000000000000000000000000000000 0x "$FALLBACK" 0x0000000000000000000000000000000000000000 0 0x0000000000000000000000000000000000000000)
SAFE=$($CAST call --rpc-url "$RPC" --from "$D" "$PFACTORY" "createProxyWithNonce(address,bytes,uint256)(address)" "$SINGLETON" "$SETUP_DATA" 1125)
$CAST send --rpc-url "$RPC" --private-key "$KD" "$PFACTORY" "createProxyWithNonce(address,bytes,uint256)" "$SINGLETON" "$SETUP_DATA" 1125 >/dev/null
$CAST send --rpc-url "$RPC" --private-key "$KD" "$SAFE" --value 5ether >/dev/null
$CAST send --rpc-url "$RPC" --private-key "$KD" "$USDC" "mint(address,uint256)" "$SAFE" 1000000000 >/dev/null
say "SETUP fund (Safe) $SAFE: owners $($CAST call --rpc-url "$RPC" "$SAFE" 'getOwners()(address[])'), threshold $($CAST call --rpc-url "$RPC" "$SAFE" 'getThreshold()(uint256)'), 5 ETH and 1000 USDC (made up)"

# --- helpers --------------------------------------------------------------------
Z=0x0000000000000000000000000000000000000000
nonce() { $CAST call --rpc-url "$RPC" "$SAFE" 'nonce()(uint256)'; }
eth_of() { $CAST balance --rpc-url "$RPC" --ether "$1"; }
usdc_of() { $CAST call --rpc-url "$RPC" "$USDC" 'balanceOf(address)(uint256)' "$1" | awk '{print $1}'; }
state() { say "STATE $1: fund nonce $(nonce); payee $(eth_of "$PAYEE") ETH, $(usdc_of "$PAYEE") USDC units; fund $(eth_of "$SAFE") ETH"; }
# Safe tx = to value data operation nonce (the other five fields are zero, as the site sends them).
txhash() { $CAST call --rpc-url "$RPC" "$SAFE" 'getTransactionHash(address,uint256,bytes,uint8,uint256,uint256,uint256,address,address,uint256)(bytes32)' "$1" "$2" "$3" "$4" 0 0 0 $Z $Z "$5"; }
sign() { $CAST wallet sign --no-hash --private-key "$1" "$2"; }
join() { local out=0x s; for s in "$@"; do out=$out${s#0x}; done; printf '%s' "$out"; }
EXEC='execTransaction(address,uint256,bytes,uint8,uint256,uint256,uint256,address,address,bytes)'
simulate() { # label from to value data op sigs: dry run, prints success or the revert reason
  local label=$1 from=$2; shift 2
  if out=$($CAST call --rpc-url "$RPC" --from "$from" "$SAFE" "$EXEC(bool)" "$1" "$2" "$3" "$4" 0 0 0 $Z $Z "$5" 2>&1); then
    say "SIM $label: would succeed (returns $out)"
  else
    say "SIM $label: refused by the Safe: $(printf '%s' "$out" | grep -o 'GS0[0-9][0-9]' | head -1) ($(printf '%s' "$out" | tr '\n' ' ' | cut -c1-140))"
  fi
}
send() { # label key to value data op sigs: a real send; prints status, gas used, fee
  local label=$1 key=$2; shift 2
  local j h st gu gp
  j=$($CAST send --json --rpc-url "$RPC" --private-key "$key" --gas-limit 400000 --gas-price 2gwei --priority-gas-price 1gwei "$SAFE" "$EXEC" "$1" "$2" "$3" "$4" 0 0 0 $Z $Z "$5" 2>&1) || true
  h=$(printf '%s' "$j" | python3 -I -c 'import json,sys
try: print(json.load(sys.stdin)["transactionHash"])
except Exception: print("")')
  if [ -z "$h" ]; then say "SEND $label: not mined ($(printf '%s' "$j" | tr '\n' ' ' | cut -c1-160))"; return; fi
  st=$($CAST receipt --rpc-url "$RPC" "$h" status); gu=$($CAST receipt --rpc-url "$RPC" "$h" gasUsed); gp=$($CAST receipt --rpc-url "$RPC" "$h" effectiveGasPrice)
  say "SEND $label by $(addr "$key"): status $st, gas used $gu, fee $($CAST from-wei "$((gu * gp))") ETH at $gp wei/gas"
}
snapshot() { $CAST rpc --rpc-url "$RPC" evm_snapshot | tr -d '"'; }
# anvil consumes a snapshot on revert, so each revert takes a fresh one under the same name.
revert() { local ok; ok=$($CAST rpc --rpc-url "$RPC" evm_revert "$1"); [ "$ok" = true ] || { say "revert $1 failed" >&2; exit 1; }; }
back_to() { revert "${!1}"; printf -v "$1" %s "$(snapshot)"; }

ONE_ETH=1000000000000000000
USDC_DATA=$($CAST calldata 'transfer(address,uint256)' "$PAYEE" 100000000) # 100 dollars

S0=$(snapshot)
say ""
say "=== (a)/(b) threshold collected for payment N=0, nothing sent ==="
HP=$(txhash "$PAYEE" $ONE_ETH 0x 0 0)
SIG_P=$(join "$(sign "$KA" "$HP")" "$(sign "$KB" "$HP")")
HQ=$(txhash "$USDC" 0 "$USDC_DATA" 0 1)
SIG_Q=$(join "$(sign "$KA" "$HQ")" "$(sign "$KB" "$HQ")")
say "PAY old payment P: 1 ETH to payee at nonce 0, safeTxHash $HP, signed by A and B (2 of 2 needed)"
say "PAY later payment Q: 100 USDC to payee at nonce 1, safeTxHash $HQ, signed by A and B"
state "before anything"
simulate "Q before nonce 0 is used (stranger X)" "$X" "$USDC" 0 "$USDC_DATA" 0 "$SIG_Q"
say "SITE the site's cancel is a status write in the site database; nothing is sent to the chain, so the chain below is the chain after it"
S1=$(snapshot)

say "--- b1: after the site's cancel, a stranger submits the old payment with the stored signatures"
simulate "old P by stranger X" "$X" "$PAYEE" $ONE_ETH 0x 0 "$SIG_P"
send "old P (ordinary ETH payment)" "$KX" "$PAYEE" $ONE_ETH 0x 0 "$SIG_P"
state "after old P sent"
send "Q (ordinary dollar payment)" "$KX" "$USDC" 0 "$USDC_DATA" 0 "$SIG_Q"
state "after Q sent"
back_to S1

say "--- b2: clearing with the do-nothing payment the site proposes (to the fund itself, 0, no data, call) at nonce 0"
HF=$(txhash "$SAFE" 0 0x 0 0)
SIG_F1=$(sign "$KA" "$HF")
SIG_F=$(join "$SIG_F1" "$(sign "$KB" "$HF")")
say "PAY filler F at nonce 0, safeTxHash $HF"
simulate "F with 1 of 2 signatures" "$X" "$SAFE" 0 0x 0 "$SIG_F1"
simulate "F with A+B by stranger X" "$X" "$SAFE" 0 0x 0 "$SIG_F"
send "F (clearing) by fee-service stand-in R" "$KR" "$SAFE" 0 0x 0 "$SIG_F"
state "after F sent"
simulate "old P after F (stranger X)" "$X" "$PAYEE" $ONE_ETH 0x 0 "$SIG_P"
send "old P after F, forced on chain" "$KX" "$PAYEE" $ONE_ETH 0x 0 "$SIG_P"
state "after old P attempt"
send "Q after F" "$KX" "$USDC" 0 "$USDC_DATA" 0 "$SIG_Q"
state "after Q"
back_to S1

say "--- b3: the filler sent by a stranger and by an owner (who may send)"
S2=$(snapshot)
send "F by stranger X" "$KX" "$SAFE" 0 0x 0 "$SIG_F"
back_to S2
send "F by owner C (who did not sign it)" "$KC" "$SAFE" 0 0x 0 "$SIG_F"
back_to S0

say ""
say "=== (d) fewer than the threshold for payment N=0 ==="
HP2=$(txhash "$PAYEE" $ONE_ETH 0x 0 0)
SIG_P2_A=$(sign "$KA" "$HP2")
say "PAY old payment P2: 1 ETH to payee at nonce 0, safeTxHash $HP2, signed by A only"
simulate "P2 with A only" "$X" "$PAYEE" $ONE_ETH 0x 0 "$SIG_P2_A"
say "SITE renumber: the site gives nonce 0 to the next payment R2 (100 USDC to payee)"
HR2=$(txhash "$USDC" 0 "$USDC_DATA" 0 0)
SIG_R2=$(join "$(sign "$KA" "$HR2")" "$(sign "$KB" "$HR2")")
S3=$(snapshot)

say "--- d1: R2 signed by A and B and sent; afterwards the old partial signature can't be completed"
send "R2 at nonce 0" "$KX" "$USDC" 0 "$USDC_DATA" 0 "$SIG_R2"
state "after R2"
SIG_P2_AC=$(join "$SIG_P2_A" "$(sign "$KC" "$HP2")")
simulate "old P2, A's old signature + a new one from C, after R2" "$X" "$PAYEE" $ONE_ETH 0x 0 "$SIG_P2_AC"
back_to S3

say "--- d2: R2 signed but not yet sent; an owner adds a signature to the OLD P2"
SIG_P2_AC=$(join "$SIG_P2_A" "$(sign "$KC" "$HP2")")
simulate "old P2, A's old signature + a new one from C, before R2 is sent" "$X" "$PAYEE" $ONE_ETH 0x 0 "$SIG_P2_AC"
send "old P2 completed" "$KX" "$PAYEE" $ONE_ETH 0x 0 "$SIG_P2_AC"
state "after old P2"
simulate "R2 after old P2" "$X" "$USDC" 0 "$USDC_DATA" 0 "$SIG_R2"
back_to S0

say ""
say "DONE anvil stopped on exit; keys existed only in this shell"
