import Link from 'next/link'
import { eventSeats, type EventSummary, type FeedItem } from '@shared'
import { communityName, load } from '@/lib/community'
import { startDay, startsShort } from '@/lib/when'
import { EventRows, Standing } from '@/ui/events'
import { Listed, startOf } from '@/ui/lists'
import { Heading, SignIn } from '@/ui/parts'
import { PaymentRows } from '@/ui/payments'
import { Ring } from '@/ui/ring'
import { Screen } from '@/ui/screen'
import { VoteRows } from '@/ui/votes'

/** Enough to see what is on without burying what's new. */
const SHOWN = 2

export default async function Home({ searchParams }: PageProps<'/'>) {
  const after = startOf(await searchParams, 'feed')
  // A site without votes or payments, or one that can't answer, only leaves that part out.
  const found = await load((api) => Promise.all([api.myEvents(), api.feed(after), api.openVotes().catch(() => []), api.waitingPayments().catch(() => [])]))
  if (!found) return <SignIn returnTo="/" />

  const [events, feed, votes, payments] = found
  const waiting = votes.filter((vote) => vote.needsVote)
  // Your own next event leads; without one, the community's.
  const next = events.find((event) => event.signup.state === 'going') ?? events[0]
  const rest = events.filter((event) => event !== next).slice(0, SHOWN)
  /** An event that already stands above isn't news. */
  const unseen = (item: FeedItem) => item.kind !== 'event' || (item.event.id !== next?.id && !rest.some(({ id }) => id === item.event.id))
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
      {waiting.length > 0 && (
        <section>
          <h2>Waiting for your vote</h2>
          <VoteRows votes={waiting} />
        </section>
      )}
      {payments.length > 0 && (
        <section>
          <h2>Payments waiting for you</h2>
          <PaymentRows payments={payments} />
        </section>
      )}
      {rest.length > 0 && (
        <section>
          <h2>Coming up</h2>
          <EventRows events={rest} />
        </section>
      )}
      <section>
        <Heading add={{ href: '/new/post', words: 'Write a post' }}>Latest</Heading>
        <Listed
          listing={{ of: 'feed' }}
          page={{ ...feed, items: feed.items.filter(unseen) }}
          after={after}
          empty="Nothing yet. New topics, posts and events show up here."
        />
      </section>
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
