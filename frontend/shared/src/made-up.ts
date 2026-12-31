import type { CommunityApi } from './api'
import { ApiError } from './errors'
import { spotsLeft } from './rules'
import type { Event, EventSummary, Group, GroupSummary, Me } from './types'

/** Every place this code runs has it, but the language's own library does not declare it. */
declare function setTimeout(done: () => void, ms: number): unknown

/** Options for the made-up community, for tests and for working on screens without a site. */
export interface MadeUpOptions {
  now?: Date
  /** Milliseconds each call takes. */
  delay?: number
  signedIn?: boolean
}

interface Row {
  event: Omit<Event, 'attendeeCount' | 'spotsLeft' | 'signup'>
  others: number
  capacity: number | null
  mode: 'open' | 'request-only' | 'off'
  going: boolean
}

const DAY = 86_400_000

const GARDEN = '5b0c7a52-7a0c-4d0e-9f0b-0c5a4d2f1a01'
const TOOLS = '5b0c7a52-7a0c-4d0e-9f0b-0c5a4d2f1a02'

const groups: Group[] = [
  {
    id: GARDEN,
    title: 'Maple Street Garden',
    summary: 'We grow food on the old bus lot. New hands are welcome every Saturday.',
    memberCount: 24,
    visibility: 'community',
    about:
      'We grow food on the old bus lot. New hands are welcome every Saturday.\n\nTools and gloves are in the shed. The code is on the sign inside the gate.',
    membership: 'member',
    page: '/group/1',
  },
  {
    id: TOOLS,
    title: 'Tool Library Crew',
    summary: 'The people who mend, sort and lend the tools.',
    memberCount: 7,
    visibility: 'members',
    about: 'The people who mend, sort and lend the tools.',
    membership: 'member',
    page: '/group/2',
  },
]

export function madeUpApi({ now = new Date(), delay = 0, signedIn = true }: MadeUpOptions = {}): CommunityApi {
  const at = (days: number, hour: number) => {
    const d = new Date(now.getTime() + days * DAY)
    d.setUTCHours(hour, 0, 0, 0)
    return d.toISOString().replace('.000Z', '+00:00')
  }
  const row = (n: number, group: Group, title: string, day: number, rest: Partial<Row> = {}): Row => ({
    event: {
      id: `9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7b0${n}`,
      title,
      startsAt: at(day, 10),
      endsAt: at(day, 13),
      allDay: false,
      location: group.id === GARDEN ? 'Maple Street 14' : 'The shed',
      description: 'Bring gloves and a water bottle.\n\nWe start with a short round of names.',
      group: { id: group.id, title: group.title },
      page: `/node/${n}`,
    },
    others: 4,
    capacity: null,
    mode: 'open',
    going: false,
    ...rest,
  })
  const garden = groups[0] as Group
  const tools = groups[1] as Group
  const rows: Row[] = [
    row(1, garden, 'Garden work day', 3, { capacity: 12 }),
    row(2, garden, 'Seed swap', 10, { others: 8, capacity: 8 }),
    row(3, garden, 'Compost workshop', 17, { mode: 'request-only' }),
    row(4, garden, 'Autumn harvest', -30, { going: true }),
    row(5, tools, 'Sharpening evening', 5, { going: true, others: 3 }),
    row(6, tools, 'Stock count', 8, { mode: 'off' }),
  ]

  const over = (r: Row) => new Date(r.event.endsAt ?? r.event.startsAt).getTime() < now.getTime()
  const view = (r: Row): Event => {
    const attendeeCount = r.others + (r.going ? 1 : 0)
    const left = spotsLeft(r.capacity, attendeeCount)
    const state = r.going
      ? 'going'
      : over(r) || r.mode === 'off'
        ? 'closed'
        : left === 0
          ? 'full'
          : r.mode
    return { ...r.event, attendeeCount, spotsLeft: left, signup: { state, canCancel: r.going && !over(r) } }
  }
  const upcoming = (): EventSummary[] =>
    rows
      .filter((r) => !over(r))
      .sort((a, b) => a.event.startsAt.localeCompare(b.event.startsAt))
      .map((r) => {
        const { description: _description, page: _page, ...summary } = view(r)
        return summary
      })
  const answer = async <T>(make: () => T): Promise<T> => {
    if (delay) await new Promise<void>((done) => setTimeout(done, delay))
    if (!signedIn) throw new ApiError('signed-out')
    return make()
  }
  const findGroup = (id: string): Group => {
    const g = groups.find((x) => x.id === id)
    if (!g) throw new ApiError('not-found')
    return { ...g }
  }
  const findRow = (id: string): Row => {
    const r = rows.find((x) => x.event.id === id)
    if (!r) throw new ApiError('not-found')
    return r
  }

  return {
    me: () => answer((): Me => ({ id: '1c9a6d10-3f0b-4b7e-8a51-6a2f0e9d7c11', name: 'Ana Reyes' })),
    myGroups: () =>
      answer((): GroupSummary[] =>
        groups.map(({ id, title, summary, memberCount, visibility }) => ({ id, title, summary, memberCount, visibility })),
      ),
    group: (id) => answer(() => findGroup(id)),
    myEvents: () => answer(() => upcoming().slice(0, 20)),
    groupEvents: (id) =>
      answer(() => {
        findGroup(id)
        return upcoming().filter((event) => event.group?.id === id)
      }),
    event: (id) => answer(() => view(findRow(id))),
    signUp: (id) =>
      answer(() => {
        const r = findRow(id)
        const { state } = view(r).signup
        if (state === 'open') r.going = true
        else if (state !== 'going') throw new ApiError('conflict')
        return view(r)
      }),
    cancelSignUp: (id) =>
      answer(() => {
        const r = findRow(id)
        const { state, canCancel } = view(r).signup
        if (state === 'going' && !canCancel) throw new ApiError('conflict')
        r.going = false
        return view(r)
      }),
  }
}
