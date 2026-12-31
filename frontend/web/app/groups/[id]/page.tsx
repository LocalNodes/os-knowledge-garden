import type { Metadata } from 'next'
import Link from 'next/link'
import { load } from '@/lib/community'
import { when } from '@/lib/when'
import { members, visibility } from '@/lib/words'
import { FullPage, Prose, SignIn } from '@/ui/parts'

export const metadata: Metadata = { title: 'Group' }

export default async function GroupPage({ params }: PageProps<'/groups/[id]'>) {
  const { id } = await params
  const found = await load((api) => Promise.all([api.group(id), api.groupEvents(id)]))
  if (!found) return <SignIn returnTo={`/groups/${id}`} />

  const [group, events] = found
  return (
    <main>
      <title>{group.title}</title>
      <h1>{group.title}</h1>
      <p className="muted">
        {members(group)}. {visibility[group.visibility]}.
      </p>
      <Prose text={group.about} />
      <h2>Upcoming events</h2>
      {events.length === 0 ? (
        <p>Nothing is planned yet.</p>
      ) : (
        <ul className="rows">
          {events.map((event) => {
            const { day, hours } = when(event)
            return (
              <li key={event.id}>
                <Link href={`/events/${event.id}`}>
                  <strong>{event.title}</strong>
                  <span>{[day, hours].filter(Boolean).join(', ')}</span>
                  {event.location && <span className="muted">{event.location}</span>}
                </Link>
              </li>
            )
          })}
        </ul>
      )}
      <FullPage href={group.page}>Posts, topics, votes and shared funds are on the group&apos;s full page</FullPage>
    </main>
  )
}
