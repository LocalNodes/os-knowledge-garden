import type { CommunityApi, Search } from './api'
import { ApiError } from './errors'
import { spotsLeft } from './rules'
import type {
  Author,
  Comment,
  Commentable,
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
  Payment,
  PaymentSummary,
  Vote,
  VoteSummary,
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
  event: Omit<Event, 'attendeeCount' | 'spotsLeft' | 'signup' | 'commentCount' | 'canComment'>
  others: number
  capacity: number | null
  mode: 'open' | 'request-only' | 'off'
  going: boolean
  addedAt: string
}

type StoredTopic = Omit<Topic, 'commentCount' | 'canComment'>
type StoredPost = Omit<Post, 'commentCount' | 'canComment'>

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
  const topic = (n: number, group: Group, title: string, body: string, author: Author, days: number): StoredTopic => ({
    id: `9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7c0${n}`,
    title,
    summary: body.split('\n')[0] as string,
    body,
    type: TOPIC_TYPES[n === 2 ? 1 : 0]!.name,
    author,
    postedAt: at(-days, 8),
    group: { id: group.id, title: group.title },
    page: `/node/2${n}`,
  })
  const topics: StoredTopic[] = [
    topic(1, garden, 'What should go in the north bed?', 'The north bed is empty until spring. It gets three hours of sun.\n\nBeans did poorly there last year.', BO, 1),
    topic(2, garden, 'The new water barrel is in', 'It stands behind the shed. Please close the tap all the way.', MINA, 4),
    topic(3, tools, 'Who has the long ladder?', 'It was not on its hook on Sunday.', BO, 2),
    topic(4, repair, 'Spare parts we are looking for', 'Lamp sockets, bike tubes and buttons of any colour.', IDRIS, 3),
  ]
  const posts: StoredPost[] = [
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

  const comments = new Map<string, Comment[]>()
  const say = (on: string, n: number, text: string, author: Author, days: number, replyTo: string | null = null): string => {
    const id = `9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7e0${n}`
    comments.set(on, [...(comments.get(on) ?? []), { id, text, author, postedAt: at(-days, 11), replyTo }])
    return id
  }
  const [bed, barrel, , parts] = topics as [StoredTopic, StoredTopic, StoredTopic, StoredTopic]
  const garlic = say(bed.id, 1, 'Garlic. It can go in now and it does not mind the shade.', MINA, 0.9)
  say(bed.id, 2, 'Three hours is little even for garlic. Spinach?', IDRIS, 0.8)
  say(bed.id, 3, 'I have a bag of cloves left over from last year.', BO, 0.7, garlic)
  say(bed.id, 4, 'Then garlic at the front and spinach at the back.', ME, 0.6, garlic)
  say(barrel.id, 5, 'Finally! Thank you for carrying it.', BO, 3)
  say(parts.id, 6, 'I have two lamp sockets.', BO, 2)
  say(parts.id, 7, 'And I have far too many buttons.', MINA, 1)
  say((posts[0] as StoredPost).id, 8, 'That was me, sorry. It sticks in the cold.', BO, 0.9)
  say((rows[0] as Row).event.id, 9, 'I can bring two wheelbarrows.', MINA, 1)

  const vote = (n: number, group: Group, title: string, description: string, start: number, end: number, rest: Partial<Vote>): Vote => ({
    id: `9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7a0${n}`,
    title,
    description,
    kind: 'decision',
    group: { id: group.id, title: group.title },
    author: BO,
    state: 'open',
    startsAt: at(start, 9),
    endsAt: at(end, 18),
    results: null,
    yourVote: null,
    needsVote: false,
    payment: null,
    standing: 'closed',
    note: null,
    // This community has no site to vote on.
    page: '',
    ...rest,
  })
  const asOf = now.toISOString()
  const account = (last: string) => `0x${'5e1f'.repeat(9)}${last}`
  const votes: Vote[] = [
    vote(1, garden, 'Buy a second water barrel', 'The first one runs dry by July. A used barrel costs this much, tap included.', -2, 3, {
      kind: 'payment',
      results: { for: 4, against: 1, abstain: 0, needed: 8, asOf },
      needsVote: true,
      payment: { amount: '0.05 ETH', to: MINA.name, account: account('a001'), practice: true, progress: null },
      standing: 'can',
    }),
    vote(2, garden, 'Open the garden on Wednesdays too', 'Two of us can be there every Wednesday from four to seven.', -1, 5, {
      author: MINA,
      results: { for: 5, against: 2, abstain: 1, needed: 8, asOf },
      yourVote: 'for',
      standing: 'can',
    }),
    vote(3, garden, 'Pay for the new gate lock', 'The old one sticks in the cold.', -20, -13, {
      kind: 'payment',
      state: 'passed',
      results: { for: 9, against: 0, abstain: 1, needed: 8, asOf },
      yourVote: 'for',
      payment: { amount: '0.02 ETH', to: null, account: account('b002'), practice: true, progress: 'paid' },
    }),
    vote(4, garden, 'Keep bees on the shed roof', 'One hive to begin with. Idris has kept bees before.', -40, -33, {
      state: 'not-passed',
      author: IDRIS,
      results: { for: 4, against: 6, abstain: 0, needed: 8, asOf },
    }),
  ]
  const noWallets = (): never => {
    throw new ApiError('not-found')
  }
  const briefVote = (v: Vote): VoteSummary => {
    const { author: _author, description: _description, standing: _standing, note: _note, page: _page, ...summary } = v
    return summary
  }

  const payment = (n: number, title: string, days: number, gave: string[], rest: Partial<Payment>): Payment => {
    const approvers = [ME, BO, MINA, IDRIS].map(({ id, name }, i) => {
      const approved = gave.includes(id)
      return { name, you: id === ME.id, approved, approvedAt: approved ? at(days, 12 + i) : null }
    })
    return {
      id: `9d1f3c44-2b1e-4c55-8a77-0d3e5f6a7b0${n}`,
      kind: 'payment',
      group: { id: garden.id, title: garden.title },
      title,
      description: '',
      author: BO,
      amount: null,
      to: null,
      account: null,
      state: 'needs-approvals',
      approvals: gave.length,
      needed: 3,
      youApproved: gave.includes(ME.id),
      yourStep: null,
      practice: true,
      createdAt: at(days, 10),
      approvers,
      note: null,
      // This community has no site to approve on.
      page: '',
      ...rest,
    }
  }
  const payments: Payment[] = [
    payment(1, 'Two loads of compost', -3, [BO.id, MINA.id], {
      description: 'For the long bed and the two by the gate.',
      amount: '0.03 ETH',
      to: IDRIS.name,
      account: account('c001'),
      yourStep: 'approve',
    }),
    payment(2, 'Seeds for spring', -2, [ME.id, BO.id, IDRIS.id], {
      author: MINA,
      amount: '0.01 ETH',
      to: MINA.name,
      account: account('a001'),
      state: 'waiting',
      note: 'An earlier payment has to go out first.',
    }),
    payment(3, 'Let Noor approve payments', -1, [ME.id], { kind: 'change', author: ME }),
    payment(4, 'New hinges for the shed', -12, [ME.id, BO.id, MINA.id], {
      amount: '0.02 ETH',
      account: account('b002'),
      state: 'unconfirmed',
      note: "The site couldn't confirm what came of this payment. Check the group's fund before paying again.",
    }),
    payment(5, 'A second wheelbarrow', -25, [BO.id, MINA.id, IDRIS.id], {
      author: MINA,
      amount: '0.04 ETH',
      to: BO.name,
      account: account('d003'),
      state: 'sent',
    }),
  ]
  const briefPayment = (p: Payment): PaymentSummary => {
    const { author: _author, description: _description, approvers: _approvers, note: _note, page: _page, ...summary } = p
    return summary
  }
  /** What someone outside the group sees of a payment. */
  const outside = (p: Payment): Payment =>
    isMine(p.group)
      ? { ...p }
      : { ...p, title: null, description: '', author: null, amount: null, to: null, account: null, youApproved: false, yourStep: null, approvers: null, note: null }

  const talk = ({ id, group }: { id: string; group: InGroup }) => ({
    commentCount: comments.get(id)?.length ?? 0,
    canComment: group === null || isMine(group),
  })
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
    return { ...r.event, ...talk(r.event), attendeeCount, spotsLeft: left, signup: { state, canCancel: r.going && !over(r) } }
  }
  const brief = (r: Row): EventSummary => {
    const { description: _description, page: _page, commentCount: _count, canComment: _can, ...summary } = view(r)
    return summary
  }
  const wholeTopic = (t: StoredTopic): Topic => ({ ...t, ...talk(t) })
  const wholePost = (p: StoredPost): Post => ({ ...p, ...talk(p) })
  const briefTopic = (t: StoredTopic): TopicSummary => {
    const { body: _body, page: _page, canComment: _can, ...summary } = wholeTopic(t)
    return summary
  }
  const briefGroup = ({ id, title, summary, memberCount, visibility }: Group): GroupSummary => ({ id, title, summary, memberCount, visibility })
  const upcoming = (): EventSummary[] =>
    rows
      .filter((r) => !over(r))
      .sort((a, b) => Date.parse(a.event.startsAt) - Date.parse(b.event.startsAt))
      .map(brief)
  const newest = (list: StoredTopic[]) => [...list].sort((a, b) => Date.parse(b.postedAt) - Date.parse(a.postedAt)).map(briefTopic)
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
      { group: null, events: ['public', 'community'], topics: ['public', 'community'], posts: ['public', 'community'] },
      ...groups
        .filter(({ membership }) => membership === 'member')
        .map(({ id, title, visibility }) => {
          const here = visibility === 'members' ? (['members'] as const) : visibilities
          return { group: { id, title }, events: [...here], topics: [...here], posts: [...here] }
        }),
    ],
  })
  /** The checks a real site makes, for what the screens can get wrong. */
  const place = (id: string | null, what: 'events' | 'topics' | 'posts', visibility: Visibility): InGroup => {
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

  const findSubject = (on: Commentable, id: string): { id: string; group: InGroup } => {
    const all = on === 'topics' ? topics : on === 'posts' ? posts : rows.map(({ event }) => event)
    const subject = all.find((x) => x.id === id)
    if (!subject) throw new ApiError('not-found')
    return subject
  }

  return {
    me: () => answer((): Me => ({ ...ME })),
    myGroups: () =>
      answer((): GroupSummary[] =>
        groups.filter(({ membership }) => membership === 'member').map(briefGroup),
      ),
    group: (id) => answer(() => findGroup(id)),
    groupPosts: (id, after) =>
      answer(() => {
        findGroup(id)
        const here = posts.filter(({ group }) => group?.id === id)
        return part(here.sort((a, b) => Date.parse(b.postedAt) - Date.parse(a.postedAt)).map(wholePost), after)
      }),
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
          ...posts.map((post) => ({ kind: 'post' as const, at: post.postedAt, post: wholePost(post) })),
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
        return wholeTopic(t)
      }),
    post: (id) =>
      answer(() => {
        const p = posts.find((x) => x.id === id)
        if (!p) throw new ApiError('not-found')
        return wholePost(p)
      }),
    comments: (on, id, after) =>
      answer(() => {
        findSubject(on, id)
        return part(comments.get(id) ?? [], after)
      }),
    addComment: (on, id, { id: commentId, text, replyTo }) =>
      answer(() => {
        if (!talk(findSubject(on, id)).canComment) throw new ApiError('not-allowed')
        const all = comments.get(id) ?? []
        const made = all.find((c) => c.id === commentId)
        if (made) return { ...made }
        if (!text.trim()) throw new ApiError('invalid', 'invalid', 'text')
        // Open Social takes no answers to a comment on a post.
        if (replyTo !== null && (on === 'posts' || !all.some((c) => c.id === replyTo && c.replyTo === null))) throw new ApiError('invalid', 'invalid', 'replyTo')
        const comment: Comment = { id: commentId, text: text.trim(), author: ME, postedAt: now.toISOString(), replyTo }
        comments.set(id, [...all, comment])
        return { ...comment }
      }),
    openVotes: () => answer(() => votes.filter((v) => v.state === 'open' && isMine(v.group)).map(briefVote)),
    groupVotes: (id, after) =>
      answer(() => {
        findGroup(id)
        const here = votes.filter((v) => v.group.id === id)
        if (here.length === 0) throw new ApiError('not-found')
        return part(here.map(briefVote), after)
      }),
    vote: (id) =>
      answer(() => {
        const v = votes.find((x) => x.id === id)
        if (!v) throw new ApiError('not-found')
        if (isMine(v.group)) return { ...v }
        const payment = v.payment && { ...v.payment, to: null, account: null }
        return { ...v, author: null, payment, needsVote: false, standing: v.state === 'open' ? 'members-only' : 'closed' }
      }),
    // Nobody's wallet is linked to a made-up community.
    publicNotice: () => answer(noWallets),
    agreeToNotice: () => answer(noWallets),
    ballot: () => answer(noWallets),
    castVote: () => answer(noWallets),
    approval: () => answer(noWallets),
    approve: () => answer(noWallets),
    waitingPayments: () => answer(() => payments.filter((p) => p.yourStep && isMine(p.group)).map(briefPayment)),
    groupPayments: (id, after) =>
      answer(() => {
        findGroup(id)
        const here = payments.filter((p) => p.group.id === id)
        if (here.length === 0) throw new ApiError('not-found')
        return part(here.map((p) => briefPayment(outside(p))), after)
      }),
    payment: (id) =>
      answer(() => {
        const p = payments.find((x) => x.id === id)
        if (!p) throw new ApiError('not-found')
        return outside(p)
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
        if (made) return wholeTopic(made)
        const type = TOPIC_TYPES.find((one) => one.id === typeId)
        if (!type) throw new ApiError('invalid', 'invalid', 'typeId')
        const created: StoredTopic = {
          id,
          title: named(title),
          summary: body.trim().split('\n')[0] as string,
          body: body.trim(),
          type: type.name,
          author: ME,
          postedAt: now.toISOString(),
          group: place(groupId, 'topics', visibility),
          page: `/node/2${topics.length + 1}`,
        }
        topics.push(created)
        return wholeTopic(created)
      }),
    createPost: ({ id, text, groupId, visibility }) =>
      answer(() => {
        const made = posts.find((p) => p.id === id)
        if (made) return wholePost(made)
        if (!text.trim()) throw new ApiError('invalid', 'invalid', 'text')
        const group = place(groupId, 'posts', visibility)
        const post = { id, text: text.trim(), author: ME, postedAt: now.toISOString(), group, page: `/post/${posts.length + 1}` }
        posts.push(post)
        return wholePost(post)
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
