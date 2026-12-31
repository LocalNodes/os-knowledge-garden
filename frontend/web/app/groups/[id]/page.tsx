import type { Metadata } from 'next'
import { memberSeats } from '@shared'
import { load } from '@/lib/community'
import { members, visibility } from '@/lib/words'
import { EventRows } from '@/ui/events'
import { FullPage, Prose, SignIn } from '@/ui/parts'
import { Ring } from '@/ui/ring'
import { Screen } from '@/ui/screen'

export const metadata: Metadata = { title: 'Group' }

export default async function GroupPage({ params }: PageProps<'/groups/[id]'>) {
  const { id } = await params
  const found = await load((api) => Promise.all([api.group(id), api.groupEvents(id)]))
  if (!found) return <SignIn returnTo={`/groups/${id}`} />

  const [group, events] = found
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
      <section>
        <h2>Upcoming events</h2>
        {events.length === 0 ? <p>Nothing is planned yet.</p> : <EventRows events={events} />}
      </section>
      <FullPage href={group.page}>Posts, topics, votes and shared funds are on the group&apos;s full page</FullPage>
    </Screen>
  )
}
