#!/usr/bin/env bash
# TA-5 check (plan 23-21 Task 3). Read-only. Prints: livemode, account id, and for
# each webhook endpoint its URL (no query), status and enabled_events. Never a key, part
# of a key, or a response body. It also prints where the key came from. Usage: ta5-check.sh <path to the linked onboarding repo>
set -euo pipefail
umask 077
[ $# -eq 1 ] || { echo "usage: ta5-check.sh <onboarding repo>"; exit 2; }
D=$(mktemp -d)
chmod 700 "$D"
trap 'rm -rf "$D"' EXIT
cd "$1"
# TA5_STRIPE_KEY, when set, is used and Vercel is not asked. It is for the case
# where Vercel holds the key as Sensitive and will not hand it back:
#   read -rs TA5_STRIPE_KEY && export TA5_STRIPE_KEY && bash ta5-check.sh <repo>; unset TA5_STRIPE_KEY
if [ -z "${TA5_STRIPE_KEY:-}" ]; then
  vercel env pull --environment=production --yes "$D/env" >/dev/null 2>&1 || { echo "ta5: vercel env pull failed (signed in and linked?)"; exit 3; }
else
  : > "$D/env"
fi
TA5_ENV_FILE="$D/env" node --input-type=module - <<'JS'
import { readFileSync } from 'node:fs'
let key = (process.env.TA5_STRIPE_KEY ?? '').trim()
const typed = Boolean(key)
if (!key) {
  const line = readFileSync(process.env.TA5_ENV_FILE, 'utf8').split('\n').find((l) => l.startsWith('NUXT_STRIPE_SECRET_KEY='))
  if (!line) { console.log('ta5: NUXT_STRIPE_SECRET_KEY is not in the production env'); process.exit(4) }
  key = line.slice(line.indexOf('=') + 1).trim().replace(/^["']|["']$/g, '')
}
if (!/^(sk|rk)_(test|live)_[A-Za-z0-9]+$/.test(key)) {
  console.log('ta5: Vercel did not hand back a usable key (it is empty or marked Sensitive). Run again with TA5_STRIPE_KEY set; see the comment at the top of this script.')
  process.exit(6)
}
const get = async (path) => {
  const r = await fetch(`https://api.stripe.com${path}`, { headers: { Authorization: `Bearer ${key}` } })
  let j = null
  try { j = await r.json() } catch {}
  if (!r.ok) { console.log(`ta5: GET ${path.split('?')[0]} HTTP ${r.status} ${String(j?.error?.type ?? '').replace(/[^a-z_]/g, '')}`); process.exit(5) }
  return j
}
const wanted = ['checkout.session.completed', 'invoice.paid', 'invoice.payment_failed', 'invoice.payment_action_required', 'checkout.session.expired']
const hooks = await get('/v1/webhook_endpoints?limit=100')
const acct = await get('/v1/account')
console.log(typed ? 'key source: typed by hand (this run does not show which key production uses)' : 'key source: vercel production env')
console.log(`account: ${acct.id}`)
const modes = new Set((hooks.data ?? []).map((e) => e.livemode))
console.log(`livemode: ${modes.size === 1 ? [...modes][0] : modes.size === 0 ? 'unknown (no endpoints)' : 'mixed'}`)
if ((hooks.data ?? []).length === 0) { console.log('ta5: this Stripe account and mode has no webhook endpoint'); process.exit(7) }
for (const e of hooks.data ?? []) {
  let url = '?'
  try { const u = new URL(e.url); url = u.origin + u.pathname } catch {}
  const ev = e.enabled_events ?? []
  const have = ev.includes('*') ? wanted.length : wanted.filter((w) => ev.includes(w)).length
  console.log(`endpoint: url=${url} status=${e.status} livemode=${e.livemode} wanted=${have} of ${wanted.length} events=${ev.join(',')}`)
}
JS
