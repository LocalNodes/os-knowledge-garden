import Link from 'next/link'
import { eventSeats, type EventSummary } from '@shared'
import { startDay, startsShort } from '@/lib/when'
import { standing } from '@/lib/words'
import { Icon } from './icon'
import { Ring } from './ring'

export function EventRows({ events }: { events: EventSummary[] }) {
  return (
    <ul className="rows">
      {events.map((event) => (
        <li key={event.id}>
          <Link href={`/events/${event.id}`}>
            <Ring seats={eventSeats(event)} label={startDay(event)} />
            <span className="row-words">
              <strong>{event.title}</strong>
              <span>{startsShort(event)}</span>
              <Standing event={event} />
            </span>
          </Link>
        </li>
      ))}
    </ul>
  )
}

export function Standing({ event }: { event: EventSummary }) {
  const going = event.signup.state === 'going'
  return (
    <span className={going ? 'standing standing-going' : 'standing'}>
      {going && <Icon name="check" />}
      {standing(event)}
    </span>
  )
}
