import 'server-only'
import { headers } from 'next/headers'
import { notFound } from 'next/navigation'
import { ApiError, createClient, madeUpApi, type CommunityApi } from '@shared'
import { asMember, sessionCookie, siteFetch } from './site-fetch'

const madeUp = process.env.MADE_UP === '1' ? madeUpApi() : null

/** The community site's address, as the visitor's browser knows it. */
function siteUrl(): string {
  const url = process.env.SITE_URL
  if (!url) throw new Error('Set SITE_URL to the community site, such as https://garden.example.org')
  return url.replace(/\/+$/, '')
}

export function communityName(): string {
  return process.env.SITE_NAME || (madeUp ? 'Maple Street' : new URL(siteUrl()).hostname)
}

/** The community as the person making this request sees it. */
export async function community(): Promise<CommunityApi> {
  if (madeUp) return madeUp
  const cookie = sessionCookie((await headers()).get('cookie'))
  if (!cookie) throw new ApiError('signed-out')
  const baseUrl = siteUrl()
  return createClient({ baseUrl, fetch: siteFetch(baseUrl, cookie) })
}

/** What a page needs, or null when the person has to sign in first. */
export async function load<T>(ask: (api: CommunityApi) => Promise<T>): Promise<T | null> {
  try {
    return await asMember(await community(), ask)
  } catch (error) {
    if (error instanceof ApiError && error.kind === 'signed-out') return null
    if (error instanceof ApiError && error.kind === 'not-found') notFound()
    throw error
  }
}
