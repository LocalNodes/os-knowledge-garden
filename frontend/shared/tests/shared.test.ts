import { describe, expect, it } from 'vitest'
import { ApiError, approvalLabel, approvalSeats, createClient, eventSeats, madeUpApi, memberSeats, seatAt, voteLabel, voteSeats, signupAction, spotsLeft, type Choice, type HttpResponse, type SignupState } from '../src/index'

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
    for (const ask of [api.group, api.groupEvents, api.groupTopics, api.joinGroup, api.leaveGroup, api.event, api.signUp, api.cancelSignUp, api.topic, api.post, api.groupPosts]) {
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
    [422, 'invalid'],
    [500, 'unknown'],
  ])('turns %i into %s', async (status, kind) => {
    const api = createClient({ baseUrl: '', fetch: async () => answer(status) })
    await expect(api.me()).rejects.toMatchObject({ name: 'ApiError', kind })
  })

  it('passes on why the site said no', async () => {
    const no = (status: number, body: unknown) =>
      createClient({ baseUrl: '', fetch: async () => ({ ok: false, status, json: async () => body }) })
    await expect(no(409, { error: 'refused', reason: 'closed' }).ballot(ID, 'for')).rejects.toMatchObject({ kind: 'conflict', reason: 'closed' })
    await expect(no(502, { error: 'refused', reason: 'unavailable' }).ballot(ID, 'for')).rejects.toMatchObject({ kind: 'unknown', reason: 'unavailable' })
    await expect(no(409, null).ballot(ID, 'for')).rejects.toMatchObject({ kind: 'conflict', reason: null })
  })

  it('waits for no reason where none is used', async () => {
    const api = createClient({ baseUrl: '', fetch: async () => ({ ok: false, status: 403, json: () => new Promise(() => {}) }) })
    await expect(api.joinGroup(ID)).rejects.toMatchObject({ kind: 'not-allowed' })
  })

  it('sends search words and new things safely', async () => {
    const calls: unknown[] = []
    const api = createClient({
      baseUrl: '',
      fetch: async (url, init) => {
        calls.push([init.method, url, init.body && JSON.parse(init.body)])
        return answer(200)
      },
    })
    await api.findTopics({ words: ' bed & beans ', after: 'a/b' })
    await api.feed()
    const topic = { id: ID, title: 'Hello', body: '', typeId: ID, groupId: null, visibility: 'community' } as const
    await api.createTopic(topic)
    const comment = { id: ID, text: 'Hi', replyTo: null }
    await api.addComment('posts', ID, comment)
    await expect(api.addComment('posts', '..', comment)).rejects.toMatchObject({ kind: 'not-found' })
    expect(calls).toEqual([
      ['GET', '/api/app/v1/find/topics?q=bed%20%26%20beans&after=a%2Fb', undefined],
      ['GET', '/api/app/v1/feed', undefined],
      ['POST', '/api/app/v1/topics', topic],
      ['POST', `/api/app/v1/posts/${ID}/comments`, comment],
    ])
  })

  it('names the field a site refused', async () => {
    const api = createClient({ baseUrl: '', fetch: async () => answer(422, { field: 'title', message: 'Too long.' }) })
    await expect(api.createOptions()).rejects.toMatchObject({ kind: 'invalid', field: 'title', message: 'Too long.' })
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

  it('gives the feed in parts, newest first, without gaps or repeats', async () => {
    const api = madeUpApi()
    const first = await api.feed()
    const second = await api.feed(first.next!)
    const times = [...first.items, ...second.items].map(({ at }) => Date.parse(at))
    expect(times).toEqual([...times].sort((a, b) => b - a))
    expect(second.next).toBeNull()
    expect(times).toHaveLength(12)
  })

  it('finds groups the person is not in, and joins one', async () => {
    const api = madeUpApi()
    const { items } = await api.findGroups({ words: 'repair' })
    expect(items.map(({ title }) => title)).toEqual(['Repair Evenings'])
    expect(await api.joinGroup(items[0]!.id)).toMatchObject({ membership: 'member', memberCount: 16 })
    expect(await api.myGroups()).toHaveLength(3)
    expect(await madeUpApi().myGroups()).toHaveLength(2)
  })

  it('takes a comment once, counts it, and refuses one from outside the group', async () => {
    const api = madeUpApi()
    const [bed] = (await api.findTopics({ words: 'north bed' })).items
    const comment = { id: ID, text: 'Leeks?', replyTo: null }
    await api.addComment('topics', bed!.id, comment)
    await api.addComment('topics', bed!.id, comment)
    expect(await api.topic(bed!.id)).toMatchObject({ commentCount: 5, canComment: true })
    const [parts] = (await api.findTopics({ words: 'spare' })).items
    await expect(api.addComment('topics', parts!.id, comment)).rejects.toMatchObject({ kind: 'not-allowed' })
  })

  it('makes one topic from two tries with the same id', async () => {
    const api = madeUpApi()
    const { topicTypes } = await api.createOptions()
    const topic = { id: ID, title: 'Hello', body: 'Hi all', typeId: topicTypes[0]!.id, groupId: null, visibility: 'community' } as const
    await api.createTopic(topic)
    await api.createTopic(topic)
    expect((await api.findTopics({ words: 'hello' })).items).toHaveLength(1)
    await expect(api.createTopic({ ...topic, id: ID.replace('9d', '9e'), title: ' ' })).rejects.toMatchObject({ field: 'title' })
  })

  it('lists what waits for you to approve, and keeps the details from outsiders', async () => {
    const api = madeUpApi()
    const [first] = await api.waitingPayments()
    expect(first).toMatchObject({ yourStep: 'approve', approvals: 2, needed: 3 })
    const { items } = await api.groupPayments(first!.group.id)
    expect(items.map(({ state }) => state)).toEqual(['needs-approvals', 'waiting', 'needs-approvals', 'unconfirmed', 'sent'])
    expect((await api.payment(first!.id)).approvers!.filter(({ approved }) => approved)).toHaveLength(2)
    await api.leaveGroup(first!.group.id)
    expect(await api.waitingPayments()).toEqual([])
    expect(await api.payment(first!.id)).toMatchObject({ title: null, amount: null, account: null, approvers: null, yourStep: null })
  })

  it('lists the open votes and keeps from outsiders who gets paid', async () => {
    const api = madeUpApi()
    const open = await api.openVotes()
    expect(open.map(({ needsVote }) => needsVote)).toEqual([true, false])
    const { items } = await api.groupVotes(open[0]!.group.id)
    expect(items.map(({ state }) => state)).toEqual(['open', 'open', 'passed', 'not-passed'])
    await api.leaveGroup(open[0]!.group.id)
    expect(await api.openVotes()).toEqual([])
    expect(await api.vote(open[0]!.id)).toMatchObject({ standing: 'members-only', payment: { to: null, account: null } })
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

  const drawnVotes = (yes: number, no: number, abstain: number, needed: number, yourVote: Choice | null = null) =>
    voteSeats({ results: { for: yes, against: no, abstain, needed, asOf: '' }, yourVote })
      .map((seat) => ({ for: '+', against: '-', abstain: '0', open: '.', 'your-for': 'F', 'your-against': 'A', 'your-abstain': 'N' })[seat])
      .join('')

  it('a payment shows its approvals and the ones still needed', () => {
    expect(approvalSeats({ approvals: 2, needed: 3, youApproved: true })).toEqual(['taken', 'you', 'open'])
    expect(approvalSeats({ approvals: 4, needed: 3, youApproved: false })).toEqual(['taken', 'taken', 'taken', 'taken'])
    expect(approvalSeats({ approvals: 0, needed: null, youApproved: false })).toEqual([])
  })

  it('a vote shows each choice and the places still needed', () => {
    expect(drawnVotes(4, 1, 0, 8)).toBe('++++-...')
    expect(drawnVotes(2, 2, 1, 8, 'against')).toBe('++-A0...')
    expect(drawnVotes(5, 0, 2, 5)).toBe('+++++00')
    expect(drawnVotes(0, 0, 0, 3, 'for')).toBe('F..')
    expect(voteSeats({ results: null, yourVote: null })).toEqual([])
    expect(voteSeats({ results: null, yourVote: 'against' })).toEqual(['your-against'])
  })

  it('a big vote never looks tied, turned around or without a choice that is there', () => {
    expect(drawnVotes(51, 49, 0, 50)).toBe('+++++++++-------')
    expect(drawnVotes(199, 1, 0, 50)).toBe('+++++++++++++++-')
    const sizes = [0, 1, 2, 3, 8, 9, 20, 21, 100, 101]
    for (const a of sizes)
      for (const b of sizes)
        for (const c of sizes)
          for (const needed of [1, 17, 150, 5000]) {
            const seats = drawnVotes(a, b, c, needed)
            const [yes, no, none, open] = [...'+-0.'].map((mark) => seats.split(mark).length - 1) as [number, number, number, number]
            const places = Math.max(a + b + c, needed)
            expect(seats).toHaveLength(Math.min(places, 16))
            expect(Math.sign(yes - no)).toBe(Math.sign(a - b))
            expect([yes > 0, no > 0, none > 0, open > 0]).toEqual([a > 0, b > 0, c > 0, places > a + b + c])
          }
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

describe('the middle of a ring', () => {
  const now = Date.parse('2027-01-01T12:00:00Z')
  it.each([
    ['2027-01-03T12:30:00Z', '2', 'days left'],
    ['2027-01-02T13:00:00Z', '25', 'hours left'],
    ['2027-01-01T13:00:00Z', '1', 'hour left'],
    ['2027-01-01T12:00:20Z', '1', 'minute left'],
  ])('says how long a vote has until %s', (endsAt, day, month) => {
    expect(voteLabel({ state: 'open', endsAt }, now)).toEqual({ day, month })
  })

  it('stays empty when nothing runs or is missing', () => {
    expect(voteLabel({ state: 'open', endsAt: '2027-01-01T11:59:00Z' }, now)).toBeUndefined()
    expect(voteLabel({ state: 'passed', endsAt: '2027-01-05T12:00:00Z' }, now)).toBeUndefined()
    expect(approvalLabel({ state: 'needs-approvals', approvals: 1, needed: 2 })).toEqual({ day: '1/2', month: 'approved' })
    expect(approvalLabel({ state: 'needs-approvals', approvals: 1, needed: null })).toBeUndefined()
    expect(approvalLabel({ state: 'sent', approvals: 2, needed: 2 })).toBeUndefined()
  })
})
