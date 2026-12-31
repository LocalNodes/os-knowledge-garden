import { describe, expect, it } from 'vitest'
import { ApiError, createClient, eventSeats, madeUpApi, memberSeats, seatAt, signupAction, spotsLeft, type HttpResponse, type SignupState } from '../src/index'

const answer = (status: number, body: unknown = {}): HttpResponse => ({
  ok: status < 300,
  status,
  json: async () => body,
})

const ID = '9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7b01'

describe('the client', () => {
  it.each(['..', '.', '', 'a/b', '%2e%2e', `${ID}/../..`])('finds nothing for %j, and asks nobody', async (id) => {
    let asked = 0
    const api = createClient({
      baseUrl: 'https://example.test',
      fetch: async () => {
        asked++
        return answer(200)
      },
    })
    for (const ask of [api.group, api.groupEvents, api.event, api.signUp, api.cancelSignUp]) {
      await expect(ask(id)).rejects.toMatchObject({ kind: 'not-found' })
    }
    expect(asked).toBe(0)
  })

  it('asks the right address and passes the method on', async () => {
    const calls: string[] = []
    const api = createClient({
      baseUrl: 'https://example.test',
      fetch: async (url, init) => {
        calls.push(`${init.method} ${url}`)
        return answer(200)
      },
    })
    await api.groupEvents(ID)
    await api.myEvents()
    await api.signUp(ID)
    await api.cancelSignUp(ID)
    expect(calls).toEqual([
      `GET https://example.test/api/app/v1/groups/${ID}/events`,
      'GET https://example.test/api/app/v1/events',
      `PUT https://example.test/api/app/v1/events/${ID}/signup`,
      `DELETE https://example.test/api/app/v1/events/${ID}/signup`,
    ])
  })

  it.each([
    [401, 'signed-out'],
    [403, 'not-allowed'],
    [404, 'not-found'],
    [409, 'conflict'],
    [500, 'unknown'],
  ])('turns %i into %s', async (status, kind) => {
    const api = createClient({ baseUrl: '', fetch: async () => answer(status) })
    await expect(api.me()).rejects.toMatchObject({ name: 'ApiError', kind })
  })

  it('says offline when the site cannot be reached, and unknown when it does not answer in JSON', async () => {
    const down = createClient({ baseUrl: '', fetch: async () => Promise.reject(new TypeError('failed')) })
    await expect(down.me()).rejects.toMatchObject({ kind: 'offline' })
    const html = createClient({
      baseUrl: '',
      fetch: async () => ({ ok: true, status: 200, json: async () => JSON.parse('<html>') }),
    })
    await expect(html.me()).rejects.toMatchObject({ kind: 'unknown' })
  })
})

describe('the rules', () => {
  it('counts places left, never below zero', () => {
    expect(spotsLeft(null, 5)).toBeNull()
    expect(spotsLeft(3, 1)).toBe(2)
    expect(spotsLeft(3, 9)).toBe(0)
  })

  it('offers one action, or none', () => {
    expect(signupAction({ signup: { state: 'open', canCancel: false } })).toBe('sign-up')
    expect(signupAction({ signup: { state: 'going', canCancel: true } })).toBe('cancel')
    expect(signupAction({ signup: { state: 'going', canCancel: false } })).toBeNull()
    expect(signupAction({ signup: { state: 'full', canCancel: false } })).toBeNull()
  })
})

describe('the made-up community', () => {
  it('signs up, counts the place and cancels', async () => {
    const api = madeUpApi()
    const [garden] = await api.myGroups()
    const [first] = await api.groupEvents(garden!.id)
    const before = await api.event(first!.id)
    const going = await api.signUp(first!.id)
    expect(going.signup.state).toBe('going')
    expect(going.spotsLeft).toBe(before.spotsLeft! - 1)
    expect(await api.cancelSignUp(first!.id)).toEqual(before)
  })

  it('has a full event and a request-only event, and lists no past ones', async () => {
    const api = madeUpApi()
    const [garden] = await api.myGroups()
    const events = await api.groupEvents(garden!.id)
    expect(events.map((e) => e.signup.state)).toEqual(['open', 'full', 'request-only'])
    await expect(api.signUp(events[1]!.id)).rejects.toMatchObject({ kind: 'conflict' })
  })

  it('lists the next events of every group in one answer', async () => {
    const events = await madeUpApi().myEvents()
    expect(events.map((e) => e.title)).toEqual(['Garden work day', 'Sharpening evening', 'Stock count', 'Seed swap', 'Compost workshop'])
    expect(events[1]).toMatchObject({ group: { title: 'Tool Library Crew' }, attendeeCount: 4, signup: { state: 'going' } })
  })

  it('refuses everything when signed out', async () => {
    await expect(madeUpApi({ signedIn: false }).me()).rejects.toBeInstanceOf(ApiError)
  })
})

function drawn(attendeeCount: number | null, spotsLeft: number | null, state: SignupState = 'open') {
  const seats = eventSeats({ attendeeCount, spotsLeft, signup: { state, canCancel: false } })
  return seats.map((seat) => ({ taken: '#', you: '@', open: '.' })[seat]).join('')
}

describe('the ring of people', () => {
  it('draws one circle for each person and each open place', () => {
    expect(drawn(4, 8)).toBe('####........')
    expect(drawn(5, 7, 'going')).toBe('####@.......')
    expect(drawn(3, null)).toBe('###')
    expect(drawn(0, null)).toBe('')
    expect(drawn(8, 0, 'full')).toBe('########')
  })

  it('a hidden attendee count shows only yourself', () => {
    expect(drawn(null, 8)).toBe('')
    expect(drawn(null, 8, 'going')).toBe('@')
  })

  it('a big event is filled in proportion', () => {
    expect(drawn(30, 30)).toBe('########........')
    expect(drawn(60, null, 'going')).toBe('###############@')
  })

  it('a big event never looks empty with someone in it, or full with a place left', () => {
    expect(drawn(1, 199)).toBe('#...............')
    expect(drawn(199, 1)).toBe('###############.')
    expect(drawn(0, 200)).toBe('................')
  })

  it('a big group shows as many circles as fit', () => {
    expect(memberSeats(7)).toHaveLength(7)
    expect(memberSeats(400)).toHaveLength(30)
  })

  it('the first seat is at the top and the ring stays inside its box', () => {
    expect(seatAt(0, 4, 100).x).toBeCloseTo(50)
    expect(seatAt(0, 4, 100).y).toBeCloseTo(11)
    expect(seatAt(2, 4, 100).y).toBeCloseTo(89)
  })
})
