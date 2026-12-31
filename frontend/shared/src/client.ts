import type { CommunityApi } from './api'
import { ApiError, kindFromStatus } from './errors'

export interface ClientOptions {
  /** The site's address, or '' when the page is served from the same domain. */
  baseUrl: string
  /** Adds what identifies the person: the website's cookie, or the phone app's token. */
  fetch: (url: string, init: { method: string; headers: Record<string, string> }) => Promise<HttpResponse>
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
  const call = async <T>(method: string, path: string): Promise<T> => {
    let response: HttpResponse
    try {
      response = await fetch(baseUrl + ROOT + path, { method, headers: { Accept: 'application/json' } })
    } catch (error) {
      if (error instanceof ApiError) throw error
      throw new ApiError('offline')
    }
    if (!response.ok) throw new ApiError(kindFromStatus(response.status))
    try {
      return (await response.json()) as T
    } catch {
      throw new ApiError('unknown', 'The site did not answer with JSON.')
    }
  }
  /** Ids come from links people open. One such as '..' would ask a different endpoint. */
  const about = async <T>(method: string, kind: string, id: string, rest = ''): Promise<T> => {
    if (!UUID.test(id)) throw new ApiError('not-found')
    return call<T>(method, `/${kind}/${id}${rest}`)
  }

  return {
    me: () => call('GET', '/me'),
    myGroups: () => call('GET', '/groups'),
    myEvents: () => call('GET', '/events'),
    group: (id) => about('GET', 'groups', id),
    groupEvents: (id) => about('GET', 'groups', id, '/events'),
    event: (id) => about('GET', 'events', id),
    signUp: (id) => about('PUT', 'events', id, '/signup'),
    cancelSignUp: (id) => about('DELETE', 'events', id, '/signup'),
  }
}
