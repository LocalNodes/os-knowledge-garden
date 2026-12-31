import { describe, expect, it } from 'vitest'
import { sessionCookie, siteFetch } from '@/lib/site-fetch'
import { ago, startDay, startsShort, when } from '@/lib/when'
import { attendance, firstVisibility, standing } from '@/lib/words'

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
