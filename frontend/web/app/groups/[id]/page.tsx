import type { Metadata } from 'next'
import { ApiError, memberSeats, type CommunityApi } from '@shared'
import { load } from '@/lib/community'
import { members, visibility } from '@/lib/words'
import { EventRows } from '@/ui/events'
import { Listed, startOf } from '@/ui/lists'
import { FullPage, Heading, SignIn } from '@/ui/parts'
import { Prose } from '@/ui/prose'
import { Ring } from '@/ui/ring'
import { Screen } from '@/ui/screen'
import { Membership } from './membership'

export const metadata: Metadata = { title: 'Group' }

export default async function GroupPage({ params, searchParams }: PageProps<'/groups/[id]'>) {
  const [{ id }, query] = await Promise.all([params, searchParams])
  const [topicsFrom, postsFrom, votesFrom] = [startOf(query, 'group-topics'), startOf(query, 'group-posts'), startOf(query, 'group-votes')]
  const found = await load((api) =>
    Promise.all([
      api.group(id),
      api.groupEvents(id),
      api.groupTopics(id, topicsFrom),
      api.groupPosts(id, postsFrom),
      api.createOptions(),
      votesOf(api, id, votesFrom),
    ]),
  )
  if (!found) return <SignIn returnTo={`/groups/${id}`} />

  const [group, events, topics, posts, { places }, votes] = found
  const place = places.find((one) => one.group?.id === id)
  const membership = <Membership group={{ id: group.id, membership: group.membership, join: group.join, canLeave: group.canLeave, page: group.page }} />
  return (
    <Screen
      stage={
        <>
          <title>{group.title}</title>
          <Ring big seats={memberSeats(group.memberCount)} />
          <h1>{group.title}</h1>
          <p>
            {members(group)}
            {group.membership === 'member' && ", and you're one of them"}
          </p>
        </>
      }
    >
      <Prose text={group.about} />
      <p className="muted">{visibility[group.visibility]}.</p>
      {group.membership === 'none' && membership}
      <section>
        <Heading add={place?.events.length ? { href: `/new/event?group=${id}`, words: 'Plan an event' } : null}>Upcoming events</Heading>
        {events.length === 0 ? <p className="muted">Nothing is planned yet.</p> : <EventRows events={events} />}
      </section>
      {votes && (
        <section>
          <h2>Votes</h2>
          <Listed listing={{ of: 'group-votes', id }} page={votes} after={votesFrom} empty="Nothing to vote on yet." />
        </section>
      )}
      <section>
        <Heading add={place?.topics.length ? { href: `/new/topic?group=${id}`, words: 'Start a topic' } : null}>Topics</Heading>
        <Listed listing={{ of: 'group-topics', id }} page={topics} after={topicsFrom} empty="Nothing written yet." />
      </section>
      <section>
        <Heading add={place?.posts?.length ? { href: `/new/post?group=${id}`, words: 'Write a post' } : null}>Posts</Heading>
        <Listed listing={{ of: 'group-posts', id }} page={posts} after={postsFrom} empty="Nothing written yet." />
      </section>
      <FullPage href={group.page}>{votes ? 'Shared funds are' : 'Votes and shared funds are'} on the group&apos;s full page</FullPage>
      {group.membership === 'member' && membership}
    </Screen>
  )
}

/** A group that doesn't vote says so as not found, and then has no such part. */
async function votesOf(api: CommunityApi, id: string, after?: string) {
  try {
    return await api.groupVotes(id, after)
  } catch (error) {
    if (error instanceof ApiError && error.kind === 'not-found') return null
    throw error
  }
}
