'use server'

import { randomUUID } from 'node:crypto'
import { refresh } from 'next/cache'
import type { ReactNode } from 'react'
import { ApiError, type Commentable, type JoinMethod, type Visibility } from '@shared'
import { community } from '@/lib/community'
import { goTo } from '@/lib/go'
import { asMember } from '@/lib/site-fetch'
import { addProblem, membershipProblem } from '@/lib/words'
import { askFor, rowsOf, type Listing } from '@/ui/lists'

const text = (form: FormData, name: string) => String(form.get(name) ?? '').trim()

export async function more(listing: Listing, after: string): Promise<{ rows: ReactNode; next: string | null }> {
  const { items, next } = await asMember(await community(), (api) => askFor(api, listing, after))
  return { rows: items.length > 0 && rowsOf(listing, items, true), next }
}

/** The group's id is a form field: with bind(), Next 16.5.3 never answers a form sent before the page's script loads. */
export async function changeMembership(_last: string | null, form: FormData): Promise<string | null> {
  const id = text(form, 'group')
  try {
    const api = await community()
    if (form.get('change') === 'leave') await api.leaveGroup(id)
    else await api.joinGroup(id)
  } catch (error) {
    if (!(error instanceof ApiError)) throw error
    if (error.kind === 'signed-out') await goTo(`/groups/${encodeURIComponent(id)}`)
    // Someone who leaves a members-only group can't see it any more.
    if (error.kind === 'not-found') await goTo('/you')
    refresh()
    return membershipProblem(error.kind)
  }
  refresh()
  return null
}

export interface Said {
  /** For the next comment, or for another try with this one. */
  id: string
  text: string
  problem: string | null
  added: string[]
}

export async function say(last: Said, form: FormData): Promise<Said> {
  const id = text(form, 'id')
  const words = text(form, 'text')
  const again = (problem: string): Said => ({ ...last, id, text: words, problem })
  if (!words) return again('Write something first.')
  try {
    const api = await community()
    await api.addComment(text(form, 'on') as Commentable, text(form, 'about'), { id, text: words, replyTo: text(form, 'replyTo') || null })
  } catch (error) {
    if (!(error instanceof ApiError)) throw error
    return again(error.kind === 'conflict' || error.kind === 'not-found' ? "You can't comment here any more." : addProblem(error))
  }
  refresh()
  return { id: randomUUID(), text: '', problem: null, added: [...last.added, words] }
}

/** What someone typed in a form for something new, and what was wrong with it. */
export interface Draft {
  values: Record<string, string>
  problem: { field: string; message: string } | null
  tries: number
}

/** The site's names for what a form calls something else. */
const FIELDS: Record<string, string> = { startsAt: 'startDay', endsAt: 'endDay', groupId: 'place' }

export async function add(last: Draft, form: FormData): Promise<Draft> {
  const values = Object.fromEntries([...form].filter((entry): entry is [string, string] => typeof entry[1] === 'string'))
  const refuse = (field: string, message: string): Draft => ({ values, problem: { field, message }, tries: last.tries + 1 })
  const get = (name: string) => text(form, name)
  const needs: Record<string, string> =
    { post: { text: 'Write something first.' }, topic: { title: 'Give your topic a title.', body: 'Write something first.' }, event: { title: 'Give your event a name.', description: 'Tell people what to expect.' }, group: { title: 'Give your group a name.', about: 'Say what the group is for.' } }[get('kind')] ?? {}
  for (const [name, message] of Object.entries(needs)) if (!get(name)) return refuse(name, message)

  let made: string
  try {
    const api = await community()
    const item = { id: get('id'), visibility: get('visibility') as Visibility }
    const placed = { ...item, groupId: get('place') || null }
    switch (get('kind')) {
      case 'post':
        made = `/posts/${(await api.createPost({ ...placed, text: get('text') })).id}`
        break
      case 'topic':
        made = `/topics/${(await api.createTopic({ ...placed, title: get('title'), body: get('body'), typeId: get('typeId') })).id}`
        break
      case 'event': {
        const allDay = form.has('allDay')
        // Without an offset: the site takes it in the person's own time zone.
        const startsAt = `${get('startDay')}T${allDay ? '00:00' : get('startTime')}`
        const endsAt = `${get('endDay')}T${allDay ? '00:00' : get('endTime')}`
        if (endsAt < startsAt) return refuse('endDay', 'The end is before the start.')
        made = `/events/${(await api.createEvent({ ...placed, title: get('title'), description: get('description'), startsAt, endsAt, allDay, location: get('location') || null })).id}`
        break
      }
      case 'group':
        made = `/groups/${(await api.createGroup({ ...item, title: get('title'), about: get('about'), join: get('join') as JoinMethod })).id}`
        break
      default:
        return refuse('', "We don't know what to add.")
    }
  } catch (error) {
    if (!(error instanceof ApiError)) throw error
    const field = error.field ?? ''
    return refuse(FIELDS[field] ?? field, addProblem(error))
  }
  return goTo(made)
}
