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
  const at = (kind: string, id: string) => `/${kind}/${encodeURIComponent(id)}`

  return {
    me: () => call('GET', '/me'),
    myGroups: () => call('GET', '/groups'),
    myEvents: () => call('GET', '/events'),
    group: (id) => call('GET', at('groups', id)),
    groupEvents: (id) => call('GET', `${at('groups', id)}/events`),
    event: (id) => call('GET', at('events', id)),
    signUp: (id) => call('PUT', `${at('events', id)}/signup`),
    cancelSignUp: (id) => call('DELETE', `${at('events', id)}/signup`),
  }
}
