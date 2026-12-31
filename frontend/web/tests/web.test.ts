import { describe, expect, it } from 'vitest'
import { sessionCookie, siteFetch } from '@/lib/site-fetch'
import { when } from '@/lib/when'
import { attendance } from '@/lib/words'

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

describe('attendance', () => {
  it('says only what the organizer shows', () => {
    expect(attendance({ attendeeCount: 1, spotsLeft: 0 })).toBe('1 person is going, no places left.')
    expect(attendance({ attendeeCount: null, spotsLeft: 3 })).toBe('3 places left.')
    expect(attendance({ attendeeCount: null, spotsLeft: null })).toBe('')
  })
})
