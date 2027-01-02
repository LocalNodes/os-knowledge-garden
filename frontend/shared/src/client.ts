import type { CommunityApi, Search } from './api'
import { ApiError, kindFromStatus } from './errors'

export interface ClientOptions {
  /** The site's address, or '' when the page is served from the same domain. */
  baseUrl: string
  /** Adds what identifies the person: the website's cookie, or the phone app's token. */
  fetch: (url: string, init: RequestOptions) => Promise<HttpResponse>
}

export interface RequestOptions {
  method: string
  headers: Record<string, string>
  body?: string
  /**
   * Asked right before each time this is really sent, which may be after signing in was renewed. No means it is never sent.
   * Only for what someone signed for the screen they are on.
   */
  wanted?: () => boolean
}

/** The part of a fetch Response this client reads. */
export interface HttpResponse {
  ok: boolean
  status: number
  json(): Promise<unknown>
}

const ROOT = '/api/app/v1'
const UUID = /^[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}$/i

/** The client for LocalNodes' own endpoints (the localnodes_app module). */
export function createClient({ baseUrl, fetch }: ClientOptions): CommunityApi {
  const call = async <T>(method: string, path: string, sent?: object, why = false, wanted?: () => boolean): Promise<T> => {
    let response: HttpResponse
    try {
      response = await fetch(baseUrl + ROOT + path, {
        method,
        headers: { Accept: 'application/json', ...(sent && { 'Content-Type': 'application/json' }) },
        ...(sent && { body: JSON.stringify(sent) }),
        ...(wanted && { wanted }),
      })
    } catch (error) {
      if (error instanceof ApiError) throw error
      throw new ApiError('offline')
    }
    if (!response.ok) throw await refusal(response, why)
    try {
      return (await response.json()) as T
    } catch {
      throw new ApiError('unknown', 'The site did not answer with JSON.')
    }
  }
  /** Ids come from links people open. One such as '..' would ask a different endpoint. */
  const about = async <T>(method: string, kind: string, id: string, rest = '', sent?: object, why = false, wanted?: () => boolean): Promise<T> => {
    if (!UUID.test(id)) throw new ApiError('not-found')
    return call<T>(method, `/${kind}/${id}${rest}`, sent, why, wanted)
  }

  const list = <T>(path: string, { words = '', after }: Search): Promise<T> => {
    const query = Object.entries({ q: words.trim(), after }).flatMap(([name, value]) =>
      value ? [`${name}=${encodeURIComponent(value)}`] : [],
    )
    return call<T>('GET', path + (query.length > 0 ? `?${query.join('&')}` : ''))
  }

  const from = (after?: string) => (after ? `?after=${encodeURIComponent(after)}` : '')

  return {
    me: () => call('GET', '/me'),
    myGroups: () => call('GET', '/groups'),
    myEvents: () => call('GET', '/events'),
    feed: (after) => list('/feed', { after }),
    findGroups: (search) => list('/find/groups', search),
    findEvents: (search) => list('/find/events', search),
    findTopics: (search) => list('/find/topics', search),
    group: (id) => about('GET', 'groups', id),
    groupEvents: (id) => about('GET', 'groups', id, '/events'),
    groupTopics: (id, after) => about('GET', 'groups', id, '/topics' + from(after)),
    groupPosts: (id, after) => about('GET', 'groups', id, '/posts' + from(after)),
    joinGroup: (id) => about('PUT', 'groups', id, '/membership'),
    leaveGroup: (id) => about('DELETE', 'groups', id, '/membership'),
    event: (id) => about('GET', 'events', id),
    signUp: (id) => about('PUT', 'events', id, '/signup'),
    cancelSignUp: (id) => about('DELETE', 'events', id, '/signup'),
    topic: (id) => about('GET', 'topics', id),
    post: (id) => about('GET', 'posts', id),
    comments: (on, id, after) => about('GET', on, id, '/comments' + from(after)),
    addComment: (on, id, comment) => about('POST', on, id, '/comments', comment),
    openVotes: () => call('GET', '/votes'),
    groupVotes: (id, after) => about('GET', 'groups', id, '/votes' + from(after)),
    vote: (id) => about('GET', 'votes', id),
    publicNotice: (groupId) => about('GET', 'groups', groupId, '/public-notice', undefined, true),
    agreeToNotice: (groupId, version) => about('POST', 'groups', groupId, '/public-notice', { version }, true),
    ballot: (voteId, choice) => about('GET', 'votes', voteId, `/ballot?choice=${choice}`, undefined, true),
    castVote: (voteId, signed) => about('POST', 'votes', voteId, '/ballot', signed, true),
    waitingPayments: () => call('GET', '/payments'),
    groupPayments: (id, after) => about('GET', 'groups', id, '/payments' + from(after)),
    payment: (id) => about('GET', 'payments', id),
    approval: (paymentId) => about('GET', 'payments', paymentId, '/approval', undefined, true),
    approve: (paymentId, signature, wanted) =>
      about('POST', 'payments', paymentId, '/approval', { signature }, true, wanted),
    createOptions: () => call('GET', '/create'),
    createGroup: (group) => call('POST', '/groups', group),
    createEvent: (event) => call('POST', '/events', event),
    createTopic: (topic) => call('POST', '/topics', topic),
    createPost: (post) => call('POST', '/posts', post),
  }
}

/** A 422 says which value was refused, and may carry a sentence for the person. Voting also says why in one word. */
async function refusal(response: HttpResponse, why: boolean): Promise<ApiError> {
  const kind = kindFromStatus(response.status)
  if (kind !== 'invalid' && !why) return new ApiError(kind)
  const body = (await response.json().catch(() => null)) as { field?: unknown; message?: unknown; reason?: unknown } | null
  const text = (value: unknown) => (typeof value === 'string' && value !== '' ? value : null)
  if (kind !== 'invalid') return new ApiError(kind, undefined, null, text(body?.reason))
  return new ApiError(kind, text(body?.message) ?? undefined, text(body?.field), text(body?.reason))
}
