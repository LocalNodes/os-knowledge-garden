import type { Metadata } from 'next'
import Link from 'next/link'
import { load } from '@/lib/community'
import { SignIn } from '@/ui/parts'
import { Screen } from '@/ui/screen'

export const metadata: Metadata = { title: 'New' }

export default async function New() {
  const options = await load((api) => api.createOptions())
  if (!options) return <SignIn returnTo="/new" />

  const { group, places, topicTypes } = options
  const may = [
    places.some(({ posts }) => posts.length > 0) && { kind: 'post', name: 'Post', detail: 'Say something short. It shows on the first page.' },
    topicTypes.length > 0 && places.some(({ topics }) => topics.length > 0) && { kind: 'topic', name: 'Topic', detail: 'Share news or start a discussion.' },
    places.some(({ events }) => events.length > 0) && { kind: 'event', name: 'Event', detail: 'Pick a day and let people sign up.' },
    group && { kind: 'group', name: 'Group', detail: 'Bring people together around one thing.' },
  ].filter((one) => !!one)
  return (
    <Screen stage={<h1>Add something to your community</h1>}>
      {may.length === 0 ? (
        <p>
          You can&apos;t add anything here yet. <Link href="/find">Find a group to join</Link> first.
        </p>
      ) : (
        <ul className="items">
          {may.map(({ kind, name, detail }) => (
            <li key={kind}>
              <Link href={`/new/${kind}`}>
                <strong>{name}</strong>
              </Link>
              <p className="muted">{detail}</p>
            </li>
          ))}
        </ul>
      )}
    </Screen>
  )
}
