import type { ClientOptions, CommunityApi } from '@shared'

const TIMEOUT = 10_000

/** Drupal's own session cookie, and nothing else the browser sent. */
export function sessionCookie(header: string | null): string | null {
  const cookies = (header ?? '').split(/;\s*/).filter((cookie) => /^S?SESS[0-9a-f]+=/.test(cookie))
  return cookies.length ? cookies.join('; ') : null
}

/**
 * Asks the community site as the person whose session cookie this is.
 *
 * Drupal wants proof that a change was meant: a token only their session can get.
 */
export function siteFetch(site: string, cookie: string, send: typeof fetch = fetch): ClientOptions['fetch'] {
  const ask = (url: string, method: string, headers: Record<string, string>, body?: string) =>
    // A redirect means the site wants the person on one of its own pages, never an answer.
    send(url, { method, body, headers: { ...headers, Cookie: cookie }, cache: 'no-store', redirect: 'manual', signal: AbortSignal.timeout(TIMEOUT) })

  return async (url, { method, headers, body }) => {
    if (method === 'GET') return ask(url, method, headers)
    const token = await ask(`${site}/session/token`, 'GET', {})
    if (!token.ok) return token
    return ask(url, method, { ...headers, 'X-CSRF-Token': await token.text() }, body)
  }
}

/**
 * Asks as someone who is signed in, or throws 'signed-out'.
 *
 * The site answers visitors too. Without the second question, someone whose
 * session ran out would see their own group as if they had left it.
 */
export async function asMember<T>(api: CommunityApi, ask: (api: CommunityApi) => Promise<T>): Promise<T> {
  const [who, answer] = await Promise.allSettled([api.me(), ask(api)])
  if (who.status === 'rejected') throw who.reason
  if (answer.status === 'rejected') throw answer.reason
  return answer.value
}
