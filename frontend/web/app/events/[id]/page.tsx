import type { Metadata } from 'next'
import Link from 'next/link'
import { eventSeats } from '@shared'
import { load } from '@/lib/community'
import { startDay, when } from '@/lib/when'
import { attendance } from '@/lib/words'
import { Icon } from '@/ui/icon'
import { FullPage, Prose, SignIn } from '@/ui/parts'
import { Ring } from '@/ui/ring'
import { Screen } from '@/ui/screen'
import { Signup } from './signup'

export const metadata: Metadata = { title: 'Event' }

export default async function EventPage({ params }: PageProps<'/events/[id]'>) {
  const { id } = await params
  const event = await load((api) => api.event(id))
  if (!event) return <SignIn returnTo={`/events/${id}`} />

  const { day, hours } = when(event)
  const going = attendance(event)
  return (
    <Screen
      stage={
        <>
          <title>{event.title}</title>
          <Ring big seats={eventSeats(event)} label={startDay(event)} />
          <h1>{event.title}</h1>
          {event.group && (
            <p>
              <Link href={`/groups/${event.group.id}`}>{event.group.title}</Link>
            </p>
          )}
        </>
      }
    >
      <ul className="facts">
        <li>
          <Icon name="clock" />
          <span>
            <time dateTime={event.allDay ? event.startsAt.slice(0, 10) : event.startsAt}>{day}</time>
            {hours && <span>{hours}</span>}
          </span>
        </li>
        {event.location && (
          <li>
            <Icon name="place" />
            <span>{event.location}</span>
          </li>
        )}
        {going && (
          <li>
            <Icon name="people" />
            <span>{going}</span>
          </li>
        )}
      </ul>
      <Signup event={{ id: event.id, signup: event.signup, group: event.group, page: event.page }} />
      <Prose text={event.description} />
      <FullPage href={event.page}>Comments and organizer tools are on the event&apos;s full page</FullPage>
    </Screen>
  )
}
