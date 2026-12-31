import Link from 'next/link'
import { eventSeats, memberSeats, type EventSummary } from '@shared'
import { communityName, load } from '@/lib/community'
import { startDay, startsShort } from '@/lib/when'
import { members } from '@/lib/words'
import { EventRows, Standing } from '@/ui/events'
import { SignIn } from '@/ui/parts'
import { Ring } from '@/ui/ring'
import { Screen } from '@/ui/screen'

const SHOWN = 6

export default async function Home() {
  const found = await load((api) => Promise.all([api.me(), api.myGroups(), api.myEvents()]))
  if (!found) return <SignIn returnTo="/" />

  const [me, groups, events] = found
  // Your own next event leads; without one, the community's.
  const next = events.find((event) => event.signup.state === 'going') ?? events[0]
  const rest = events.filter((event) => event !== next).slice(0, SHOWN)
  return (
    <Screen
      stage={
        <>
          <title>{communityName()}</title>
          <h1 className="unseen">Your community</h1>
          {next ? <NextUp event={next} /> : <p>Nothing is planned yet. New events in your groups show up here.</p>}
        </>
      }
    >
      {rest.length > 0 && (
        <section>
          <h2>Coming up</h2>
          <EventRows events={rest} />
        </section>
      )}
      <section>
        <h2>Your groups</h2>
        {groups.length === 0 ? (
          <p>
            You haven&apos;t joined a group yet. <a href="/all-groups">Find one on the full site</a>.
          </p>
        ) : (
          <ul className="rows">
            {groups.map((group) => (
              <li key={group.id}>
                <Link href={`/groups/${group.id}`}>
                  <Ring seats={memberSeats(group.memberCount)} />
                  <span className="row-words">
                    <strong>{group.title}</strong>
                    {group.summary && <span>{group.summary}</span>}
                    <span>{members(group)}</span>
                  </span>
                </Link>
              </li>
            ))}
          </ul>
        )}
      </section>
      <p className="muted account">
        Signed in as {me.name}. <a href="/user/logout">Sign out</a>
      </p>
    </Screen>
  )
}

function NextUp({ event }: { event: EventSummary }) {
  return (
    <Link className="next" href={`/events/${event.id}`}>
      <Ring big seats={eventSeats(event)} label={startDay(event)} />
      <span className="next-words">
        <span className="stage-muted">{event.signup.state === 'going' ? 'Your next event' : 'Next event'}</span>
        <strong>{event.title}</strong>
        <span>{startsShort(event)}</span>
        <Standing event={event} />
      </span>
    </Link>
  )
}
