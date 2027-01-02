import Link from 'next/link'
import { eventSeats } from '@shared'
import { load } from '@/lib/community'
import { startDay, when } from '@/lib/when'
import { attendance } from '@/lib/words'
import { Icon } from '@/ui/icon'
import { Comments } from '@/ui/comments'
import { startOf } from '@/ui/lists'
import { FullPage, SignIn } from '@/ui/parts'
import { Prose } from '@/ui/prose'
import { Ring } from '@/ui/ring'
import { Screen } from '@/ui/screen'
import { Signup } from './signup'

export default async function EventPage({ params, searchParams }: PageProps<'/events/[id]'>) {
  const [{ id }, query] = await Promise.all([params, searchParams])
  const after = startOf(query, 'comments')
  const found = await load((api) => Promise.all([api.event(id), api.comments('events', id, after)]))
  // A site that lets visitors in answers them too, so a session that ran out shows only here.
  if (!found || found[0].signup.state === 'sign-in') return <SignIn returnTo={`/events/${id}`} />

  const [event, comments] = found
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
      <Comments about={{ on: 'events', id, canComment: event.canComment }} page={comments} after={after} />
      <FullPage href={event.page}>Organizer tools are on the event&apos;s full page</FullPage>
    </Screen>
  )
}
