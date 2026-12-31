import { describe, expect, it } from 'vitest'
import { ApiError, createClient, madeUpApi, signupAction, spotsLeft, type HttpResponse } from '../src/index'

const answer = (status: number, body: unknown = {}): HttpResponse => ({
  ok: status < 300,
  status,
  json: async () => body,
})

describe('the client', () => {
  it('asks the right address and passes the method on', async () => {
    const calls: string[] = []
    const api = createClient({
      baseUrl: 'https://example.test',
      fetch: async (url, init) => {
        calls.push(`${init.method} ${url}`)
        return answer(200)
      },
    })
    await api.groupEvents('a/b')
    await api.signUp('e1')
    await api.cancelSignUp('e1')
    expect(calls).toEqual([
      'GET https://example.test/api/app/v1/groups/a%2Fb/events',
      'PUT https://example.test/api/app/v1/events/e1/signup',
      'DELETE https://example.test/api/app/v1/events/e1/signup',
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
    const states = await Promise.all(events.map(async (e) => (await api.event(e.id)).signup.state))
    expect(states).toEqual(['open', 'full', 'request-only'])
    await expect(api.signUp(events[1]!.id)).rejects.toMatchObject({ kind: 'conflict' })
  })

  it('refuses everything when signed out', async () => {
    await expect(madeUpApi({ signedIn: false }).me()).rejects.toBeInstanceOf(ApiError)
  })
})
