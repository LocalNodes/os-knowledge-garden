import { randomUUID } from 'node:crypto'
import type { Metadata } from 'next'
import Link from 'next/link'
import { notFound } from 'next/navigation'
import type { CreateOptions } from '@shared'
import { load } from '@/lib/community'
import { NewForm, type NewKind } from '@/ui/new-forms'
import { SignIn } from '@/ui/parts'
import { Screen } from '@/ui/screen'

export const metadata: Metadata = { title: 'New' }

const TITLES: Record<NewKind, string> = { post: 'Write a post', topic: 'Start a topic', event: 'Plan an event', group: 'Start a group' }

export default async function NewItem({ params, searchParams }: PageProps<'/new/[kind]'>) {
  const [{ kind }, { group }] = await Promise.all([params, searchParams])
  if (!isKind(kind)) notFound()
  const place = typeof group === 'string' ? group : ''
  const options = await load((api) => api.createOptions())
  if (!options) return <SignIn returnTo={`/new/${kind}${place && `?group=${encodeURIComponent(place)}`}`} />

  return (
    <Screen
      stage={
        <>
          <title>{TITLES[kind]}</title>
          <h1>{TITLES[kind]}</h1>
        </>
      }
    >
      {may(kind, options) ? (
        <NewForm kind={kind} options={options} first={{ id: randomUUID(), ...blank(kind), ...(kind !== 'group' && { place }) }} />
      ) : kind === 'group' ? (
        <p>Only some members can start a group here.</p>
      ) : (
        <p>
          You can&apos;t add {kind}s here yet. <Link href="/find">Find a group to join</Link> first.
        </p>
      )}
    </Screen>
  )
}

const isKind = (kind: string): kind is NewKind => Object.hasOwn(TITLES, kind)

const may = (kind: NewKind, { group, places, topicTypes }: CreateOptions) =>
  kind === 'group' ? group !== null : (kind !== 'topic' || topicTypes.length > 0) && places.some((place) => place[`${kind}s`].length > 0)

function blank(kind: NewKind): Record<string, string> {
  switch (kind) {
    case 'post':
      return { text: '', visibility: '' }
    case 'topic':
      return { title: '', body: '', typeId: '', visibility: '' }
    case 'group':
      return { title: '', about: '', visibility: '', join: '' }
    case 'event': {
      // Tomorrow evening: a likely time that is never in the past.
      const day = new Date(Date.now() + 86_400_000).toISOString().slice(0, 10)
      return { title: '', description: '', location: '', visibility: '', startDay: day, startTime: '18:00', endDay: day, endTime: '20:00' }
    }
  }
}
