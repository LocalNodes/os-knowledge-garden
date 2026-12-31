import type { CommunityApi, Search } from './api'
import { ApiError } from './errors'
import { spotsLeft } from './rules'
import type {
  Author,
  CreateOptions,
  Event,
  EventSummary,
  FeedItem,
  Group,
  GroupSummary,
  InGroup,
  Me,
  Page,
  Post,
  Topic,
  TopicSummary,
  Visibility,
} from './types'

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
  addedAt: string
}

const DAY = 86_400_000

const GARDEN = '5b0c7a52-7a0c-4d0e-9f0b-0c5a4d2f1a01'
const TOOLS = '5b0c7a52-7a0c-4d0e-9f0b-0c5a4d2f1a02'

const REPAIR = '5b0c7a52-7a0c-4d0e-9f0b-0c5a4d2f1a03'
const KITCHEN = '5b0c7a52-7a0c-4d0e-9f0b-0c5a4d2f1a04'
/** Short, so that the made-up lists have a second part too. */
const PART = 6
const TOPIC_TYPES = [
  { id: '7e3d2b10-54c1-4f0a-9d6e-2a1b3c4d5e01', name: 'Discussion' },
  { id: '7e3d2b10-54c1-4f0a-9d6e-2a1b3c4d5e02', name: 'News' },
]
const ME = { id: '1c9a6d10-3f0b-4b7e-8a51-6a2f0e9d7c11', name: 'Ana Reyes' }
const BO = { id: '1c9a6d10-3f0b-4b7e-8a51-6a2f0e9d7c12', name: 'Bo Lindqvist' }
const MINA = { id: '1c9a6d10-3f0b-4b7e-8a51-6a2f0e9d7c13', name: 'Mina Osei' }
const IDRIS = { id: '1c9a6d10-3f0b-4b7e-8a51-6a2f0e9d7c14', name: 'Idris Kaya' }

const startingGroups: Group[] = [
  {
    id: GARDEN,
    title: 'Maple Street Garden',
    summary: 'We grow food on the old bus lot. New hands are welcome every Saturday.',
    memberCount: 24,
    visibility: 'community',
    about:
      'We grow food on the old bus lot. New hands are welcome every Saturday.\n\nTools and gloves are in the shed. The code is on the sign inside the gate.',
    membership: 'member',
    join: 'open',
    canLeave: true,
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
    join: 'closed',
    canLeave: true,
    page: '/group/2',
  },
  {
    id: REPAIR,
    title: 'Repair Evenings',
    summary: 'Bring something broken and mend it together.',
    memberCount: 15,
    visibility: 'public',
    about: 'Bring something broken and mend it together. Lamps, bikes and trousers are our best work.',
    membership: 'none',
    join: 'open',
    canLeave: false,
    page: '/group/3',
  },
  {
    id: KITCHEN,
    title: 'Street Kitchen',
    summary: 'A shared meal on the last Friday of the month.',
    memberCount: 11,
    visibility: 'community',
    about: 'A shared meal on the last Friday of the month. We cook from four and eat at seven.',
    membership: 'none',
    join: 'request-only',
    canLeave: false,
    page: '/group/4',
  },
]

export function madeUpApi({ now = new Date(), delay = 0, signedIn = true }: MadeUpOptions = {}): CommunityApi {
  const groups = startingGroups.map((group) => ({ ...group }))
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
      location: { [GARDEN]: 'Maple Street 14', [REPAIR]: 'The library' }[group.id] ?? 'The shed',
      description: 'Bring gloves and a water bottle.\n\nWe start with a short round of names.',
      group: { id: group.id, title: group.title },
      page: `/node/${n}`,
    },
    others: 4,
    capacity: null,
    mode: 'open',
    going: false,
    addedAt: at(-n, 9),
    ...rest,
  })
  const garden = groups[0] as Group
  const tools = groups[1] as Group
  const repair = groups[2] as Group
  const rows: Row[] = [
    row(1, garden, 'Garden work day', 3, { capacity: 12 }),
    row(2, garden, 'Seed swap', 10, { others: 8, capacity: 8 }),
    row(3, garden, 'Compost workshop', 17, { mode: 'request-only' }),
    row(4, garden, 'Autumn harvest', -30, { going: true }),
    row(5, tools, 'Sharpening evening', 5, { going: true, others: 3 }),
    row(6, tools, 'Stock count', 8, { mode: 'off' }),
    row(7, repair, 'Lamp and radio night', 6, { others: 9 }),
  ]
  const topic = (n: number, group: Group, title: string, body: string, author: Author, days: number, comments = 0): Topic => ({
    id: `9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7c0${n}`,
    title,
    summary: body.split('\n')[0] as string,
    body,
    type: TOPIC_TYPES[n === 2 ? 1 : 0]!.name,
    author,
    postedAt: at(-days, 8),
    group: { id: group.id, title: group.title },
    commentCount: comments,
    page: `/node/2${n}`,
  })
  const topics: Topic[] = [
    topic(1, garden, 'What should go in the north bed?', 'The north bed is empty until spring. It gets three hours of sun.\n\nBeans did poorly there last year.', BO, 1, 4),
    topic(2, garden, 'The new water barrel is in', 'It stands behind the shed. Please close the tap all the way.', MINA, 4, 1),
    topic(3, tools, 'Who has the long ladder?', 'It was not on its hook on Sunday.', BO, 2),
    topic(4, repair, 'Spare parts we are looking for', 'Lamp sockets, bike tubes and buttons of any colour.', IDRIS, 3, 2),
  ]
  const posts: Post[] = [
    {
      id: '9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7d01',
      text: 'The gate was left open last night. Nothing is missing, but please check it when you go.',
      author: MINA,
      postedAt: at(-1, 6),
      group: { id: GARDEN, title: garden.title },
      page: '/post/1',
    },
    {
      id: '9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7d02',
      text: 'Thanks to everyone who carried chairs on Friday.',
      author: IDRIS,
      postedAt: at(-5, 6),
      group: null,
      page: '/post/2',
    },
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
  const brief = (r: Row): EventSummary => {
    const { description: _description, page: _page, ...summary } = view(r)
    return summary
  }
  const briefTopic = ({ body: _body, page: _page, ...summary }: Topic): TopicSummary => summary
  const briefGroup = ({ id, title, summary, memberCount, visibility }: Group): GroupSummary => ({ id, title, summary, memberCount, visibility })
  const upcoming = (): EventSummary[] =>
    rows
      .filter((r) => !over(r))
      .sort((a, b) => Date.parse(a.event.startsAt) - Date.parse(b.event.startsAt))
      .map(brief)
  const newest = (list: Topic[]) => [...list].sort((a, b) => Date.parse(b.postedAt) - Date.parse(a.postedAt)).map(briefTopic)
  const part = <T>(all: T[], after?: string): Page<T> => {
    const start = Number(after ?? 0)
    const end = start + PART
    return { items: all.slice(start, end), next: end < all.length ? String(end) : null }
  }
  const found = <T extends { title: string }>(all: T[], { words = '', after }: Search): Page<T> => {
    const wanted = words.trim().toLowerCase()
    return part(all.filter(({ title }) => title.toLowerCase().includes(wanted)), after)
  }
  const isMine = (group: InGroup) => groups.some(({ id, membership }) => id === group?.id && membership === 'member')
  const visibilities: Visibility[] = ['public', 'community', 'members']
  const options = (): CreateOptions => ({
    group: { visibilities, joins: ['open', 'request-only', 'closed'] },
    topicTypes: TOPIC_TYPES,
    places: [
      { group: null, events: ['public', 'community'], topics: ['public', 'community'] },
      ...groups
        .filter(({ membership }) => membership === 'member')
        .map(({ id, title, visibility }) => {
          const here = visibility === 'members' ? (['members'] as const) : visibilities
          return { group: { id, title }, events: [...here], topics: [...here] }
        }),
    ],
  })
  /** The checks a real site makes, for what the screens can get wrong. */
  const place = (id: string | null, what: 'events' | 'topics', visibility: Visibility): InGroup => {
    const chosen = options().places.find(({ group }) => (group?.id ?? null) === id)
    if (!chosen) throw new ApiError('not-allowed')
    if (!chosen[what].includes(visibility)) throw new ApiError('invalid', 'invalid', 'visibility')
    return chosen.group
  }
  const named = (title: string): string => {
    if (!title.trim()) throw new ApiError('invalid', 'invalid', 'title')
    return title.trim()
  }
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
    me: () => answer((): Me => ({ ...ME })),
    myGroups: () =>
      answer((): GroupSummary[] =>
        groups.filter(({ membership }) => membership === 'member').map(briefGroup),
      ),
    group: (id) => answer(() => findGroup(id)),
    joinGroup: (id) =>
      answer(() => {
        const g = groups.find((x) => x.id === id)
        if (!g) throw new ApiError('not-found')
        if (g.membership === 'member') return { ...g }
        if (g.join !== 'open') throw new ApiError('conflict')
        Object.assign(g, { membership: 'member', canLeave: true, memberCount: g.memberCount + 1 })
        return { ...g }
      }),
    leaveGroup: (id) =>
      answer(() => {
        const g = groups.find((x) => x.id === id)
        if (!g) throw new ApiError('not-found')
        if (g.membership === 'none') return { ...g }
        if (!g.canLeave) throw new ApiError('conflict')
        Object.assign(g, { membership: 'none', canLeave: false, memberCount: g.memberCount - 1 })
        return { ...g }
      }),
    myEvents: () => answer(() => upcoming().filter((e) => e.signup.state === 'going' || isMine(e.group)).slice(0, 20)),
    feed: (after) =>
      answer(() => {
        const items: FeedItem[] = [
          ...topics.map((t) => ({ kind: 'topic' as const, at: t.postedAt, topic: briefTopic(t) })),
          ...posts.map((post) => ({ kind: 'post' as const, at: post.postedAt, post })),
          ...rows.filter((r) => !over(r)).map((r) => ({ kind: 'event' as const, at: r.addedAt, event: brief(r) })),
        ]
        return part(items.sort((a, b) => Date.parse(b.at) - Date.parse(a.at)), after)
      }),
    findGroups: (search) =>
      answer(() => found([...groups].sort((a, b) => a.title.localeCompare(b.title)).map(briefGroup), search)),
    findEvents: (search) => answer(() => found(upcoming(), search)),
    findTopics: (search) => answer(() => found(newest(topics), search)),
    groupTopics: (id, after) =>
      answer(() => {
        findGroup(id)
        return part(newest(topics.filter(({ group }) => group?.id === id)), after)
      }),
    topic: (id) =>
      answer(() => {
        const t = topics.find((x) => x.id === id)
        if (!t) throw new ApiError('not-found')
        return { ...t }
      }),
    createOptions: () => answer(options),
    createGroup: ({ id, title, about, visibility, join }) =>
      answer(() => {
        if (!groups.some((g) => g.id === id)) {
          groups.push({
            id,
            title: named(title),
            summary: about.trim().split('\n')[0] as string,
            memberCount: 1,
            visibility,
            about: about.trim(),
            membership: 'member',
            join,
            canLeave: false,
            page: `/group/${groups.length + 1}`,
          })
        }
        return findGroup(id)
      }),
    createEvent: ({ id, title, description, startsAt, endsAt, allDay, location, groupId, visibility }) =>
      answer(() => {
        if (!rows.some((r) => r.event.id === id)) {
          if (!(Date.parse(endsAt) >= Date.parse(startsAt))) throw new ApiError('invalid', 'invalid', 'endsAt')
          const group = place(groupId, 'events', visibility)
          const page = `/node/${rows.length + 1}`
          rows.push({
            event: { id, title: named(title), description: description.trim(), startsAt, endsAt, allDay, location, group, page },
            others: 0,
            capacity: null,
            mode: 'open',
            going: false,
            addedAt: now.toISOString(),
          })
        }
        return view(findRow(id))
      }),
    createTopic: ({ id, title, body, typeId, groupId, visibility }) =>
      answer(() => {
        const made = topics.find((t) => t.id === id)
        if (made) return { ...made }
        const type = TOPIC_TYPES.find((one) => one.id === typeId)
        if (!type) throw new ApiError('invalid', 'invalid', 'typeId')
        const created: Topic = {
          id,
          title: named(title),
          summary: body.trim().split('\n')[0] as string,
          body: body.trim(),
          type: type.name,
          author: ME,
          postedAt: now.toISOString(),
          group: place(groupId, 'topics', visibility),
          commentCount: 0,
          page: `/node/2${topics.length + 1}`,
        }
        topics.push(created)
        return { ...created }
      }),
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
