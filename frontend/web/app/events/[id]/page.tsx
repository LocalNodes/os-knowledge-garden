import type { Metadata } from 'next'
import Link from 'next/link'
import { load } from '@/lib/community'
import { when } from '@/lib/when'
import { attendance } from '@/lib/words'
import { FullPage, Prose, SignIn } from '@/ui/parts'
import { Signup } from './signup'

export const metadata: Metadata = { title: 'Event' }

export default async function EventPage({ params }: PageProps<'/events/[id]'>) {
  const { id } = await params
  const event = await load((api) => api.event(id))
  if (!event) return <SignIn returnTo={`/events/${id}`} />

  const { day, hours } = when(event)
  const going = attendance(event)
  return (
    <main>
      <title>{event.title}</title>
      <h1>{event.title}</h1>
      <dl className="facts">
        <div>
          <dt>When</dt>
          <dd>
            <time dateTime={event.allDay ? event.startsAt.slice(0, 10) : event.startsAt}>{day}</time>
            {hours && <span>{hours}</span>}
          </dd>
        </div>
        {event.location && (
          <div>
            <dt>Where</dt>
            <dd>{event.location}</dd>
          </div>
        )}
        {event.group && (
          <div>
            <dt>Group</dt>
            <dd>
              <Link href={`/groups/${event.group.id}`}>{event.group.title}</Link>
            </dd>
          </div>
        )}
      </dl>
      {going && <p className="muted">{going}</p>}
      <Signup event={{ id: event.id, signup: event.signup, group: event.group, page: event.page }} />
      <Prose text={event.description} />
      <FullPage href={event.page}>Comments and organizer tools are on the event&apos;s full page</FullPage>
    </main>
  )
}
