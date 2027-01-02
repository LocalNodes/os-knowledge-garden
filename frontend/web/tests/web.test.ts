import { describe, expect, it } from 'vitest'
import { ApiError, madeUpApi } from '@shared'
import { asMember, sessionCookie, siteFetch } from '@/lib/site-fetch'
import { ago, ahead, startDay, startsShort, when } from '@/lib/when'
import { approvals, attendance, firstVisibility, payee, paymentStanding, paymentTitle, standing, turnout, voteStanding } from '@/lib/words'

describe('asking the site', () => {
  it('passes on the session cookie and no other', () => {
    expect(sessionCookie('a=1; SSESS0af9=abc; theme=x; SESS12=de')).toBe('SSESS0af9=abc; SESS12=de')
    expect(sessionCookie('SESSION=1; a=2')).toBeNull()
    expect(sessionCookie(null)).toBeNull()
  })

  it('proves a change was meant, and asks for no proof to read', async () => {
    const sent: { url: string; headers: Record<string, string>; redirect?: string }[] = []
    const send = (async (url: string, init: RequestInit) => {
      sent.push({ url, headers: init.headers as Record<string, string>, redirect: init.redirect })
      return new Response(url.endsWith('/session/token') ? 'proof' : '{}')
    }) as typeof fetch
    const ask = siteFetch('https://site.test', 'SESS1=x', send)
    await ask('https://site.test/a', { method: 'GET', headers: {} })
    await ask('https://site.test/b', { method: 'PUT', headers: {} })
    expect(sent.map(({ url }) => url)).toEqual(['https://site.test/a', 'https://site.test/session/token', 'https://site.test/b'])
    expect(sent[0]?.headers).toEqual({ Cookie: 'SESS1=x' })
    expect(sent[2]?.headers).toEqual({ Cookie: 'SESS1=x', 'X-CSRF-Token': 'proof' })
    expect(sent.every(({ redirect }) => redirect === 'manual')).toBe(true)
  })
})

describe('a session that ran out', () => {
  it('asks to sign in again, though the site answers visitors too', async () => {
    const api = madeUpApi()
    const out = { ...api, me: () => Promise.reject(new ApiError('signed-out')) }
    expect(await asMember(api, (site) => site.feed())).toEqual(await api.feed())
    await expect(asMember(out, (site) => site.feed())).rejects.toMatchObject({ kind: 'signed-out' })
    // Also for what a visitor may not see.
    await expect(asMember(out, () => Promise.reject(new ApiError('not-found')))).rejects.toMatchObject({ kind: 'signed-out' })
    await expect(asMember(api, () => Promise.reject(new ApiError('not-found')))).rejects.toMatchObject({ kind: 'not-found' })
  })
})

describe('sending something new', () => {
  it('passes on what is sent, but not to the page that gives the proof', async () => {
    const bodies: unknown[] = []
    const send = (async (_url: string, init: RequestInit) => {
      bodies.push(init.body)
      return new Response('proof')
    }) as typeof fetch
    await siteFetch('https://site.test', 'SESS1=x', send)('https://site.test/a', { method: 'POST', headers: {}, body: '{"a":1}' })
    expect(bodies).toEqual([undefined, '{"a":1}'])
  })
  it('never starts with a wider audience than the community, unless nothing else is allowed', () => {
    expect(firstVisibility(['public', 'community', 'members'])).toBe('community')
    expect(firstVisibility(['public', 'members'])).toBe('members')
    expect(firstVisibility(['public'])).toBe('public')
    expect(firstVisibility(['public', 'members'], 'public')).toBe('public')
    expect(firstVisibility([])).toBeUndefined()
  })
})

describe('how long ago', () => {
  it('counts for a week, then names the day', () => {
    const now = Date.parse('2027-01-08T12:00:00Z')
    expect(['2027-01-08T11:59:40Z', '2027-01-08T11:59:00Z', '2027-01-08T10:00:00Z', '2027-01-05T10:00:00Z', '2027-01-01T10:00:00Z', '2026-12-01T10:00:00Z'].map((at) => ago(at, now))).toEqual([
      'just now', '1 minute ago', '2 hours ago', '3 days ago', 'Jan 1', 'Dec 1, 2026',
    ])
  })
})

describe('times', () => {
  const event = { startsAt: '2027-01-03T18:30:00-07:00', endsAt: '2027-01-03T20:00:00-07:00', allDay: false }
  it('shows the clock time the site sent', () => {
    expect(when(event)).toEqual({ day: 'Sunday, January 3, 2027', hours: '6:30 PM to 8:00 PM' })
    expect(when({ ...event, endsAt: null }).hours).toBe('6:30 PM')
  })
  it('names both days when they differ, and no hour for an all-day event', () => {
    expect(when({ ...event, endsAt: '2027-01-04T01:00:00-07:00' }).hours).toBe('6:30 PM to 1:00 AM on Monday, January 4, 2027')
    expect(when({ ...event, allDay: true })).toEqual({ day: 'Sunday, January 3, 2027', hours: '' })
  })
})

describe('short times', () => {
  it('uses the day the site sent, and names a far-off year', () => {
    const now = Date.parse('2026-12-31T00:00:00Z')
    const late = { startsAt: '2027-01-03T23:30:00-07:00', allDay: false }
    expect(startDay(late)).toEqual({ day: '3', month: 'Jan' })
    expect(startsShort(late, now)).toBe('Sun, Jan 3, 11:30 PM')
    expect(startsShort({ startsAt: '2028-01-03T00:00:00-07:00', allDay: true }, now)).toBe('Mon, Jan 3, 2028')
  })
})

describe('standing', () => {
  it('leads with what matters to this person', () => {
    const at = (state: 'open' | 'going', attendeeCount: number | null, spotsLeft: number | null) =>
      standing({ signup: { state, canCancel: false }, attendeeCount, spotsLeft })
    expect(at('going', 4, 2)).toBe("You're going")
    expect(at('open', 4, 2)).toBe('2 places left')
    expect(at('open', 4, null)).toBe('4 people are going')
    expect(at('open', null, null)).toBe('Open for sign-up')
  })
})

describe('attendance', () => {
  it('says only what the organizer shows', () => {
    expect(attendance({ attendeeCount: 1, spotsLeft: 0 })).toBe('1 person is going, no places left.')
    expect(attendance({ attendeeCount: null, spotsLeft: 3 })).toBe('3 places left.')
    expect(attendance({ attendeeCount: null, spotsLeft: null })).toBe('')
  })
})

describe('votes', () => {
  const payment = { amount: '0.05 ETH', to: null, account: null, practice: true, progress: null }
  it('counts the time left', () => {
    const now = Date.parse('2027-01-01T00:00:00Z')
    expect(ahead('2027-01-01T00:20:00Z', now)).toBe('in 20 minutes')
    expect(ahead('2027-01-02T12:00:00Z', now)).toBe('in 36 hours')
    expect(ahead('2027-01-04T00:00:00Z', now)).toBe('in 3 days')
  })
  it("never says a payment went out when it didn't", () => {
    const passed = (progress: 'waiting' | 'stopped' | 'paid') =>
      voteStanding({ state: 'passed', startsAt: '', endsAt: '', yourVote: null, needsVote: false, payment: { ...payment, progress } })
    expect(passed('waiting')).toBe("Passed. The payment hasn't gone out yet")
    expect(passed('stopped')).toBe("Passed, but the payment didn't go out")
    expect(passed('paid')).toBe('Passed and paid')
  })
  it('says who gets paid only as far as this person may know', () => {
    expect(payee(payment)).toBe("someone only the group's members can see")
    expect(payee({ to: null, account: '0x1' })).toBe('an account outside the group')
    expect(payee({ to: 'Mina', account: '0x1' })).toBe('Mina')
  })
  it("doesn't guess whether a payment arrived", () => {
    expect(paymentStanding({ state: 'unconfirmed', yourStep: null })).toBe("Couldn't confirm whether this went out")
    expect(paymentStanding({ state: 'sending', yourStep: null })).toBe('Waiting for confirmation')
    expect(paymentStanding({ state: 'ready', yourStep: null })).toBe('Approved. An organizer can send it')
  })
  it('names a payment without telling outsiders what it is for', () => {
    expect(paymentTitle({ title: null, kind: 'change' })).toBe('Change to who approves')
    expect(approvals({ approvals: 1, needed: null })).toBe('1 person approved it')
    expect(approvals({ approvals: 0, needed: 2 })).toBe('Nobody has approved it yet. It needs 2')
  })
  it('counts abstaining toward the votes needed', () => {
    expect(turnout({ state: 'open', results: { for: 3, against: 1, abstain: 1, needed: 8, asOf: '' } })).toBe('5 votes so far. It needs at least 8')
  })
})
