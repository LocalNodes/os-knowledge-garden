import type { Metadata } from 'next'
import Link from 'next/link'
import { load } from '@/lib/community'
import { GroupRows } from '@/ui/groups'
import { Heading, SignIn } from '@/ui/parts'
import { Screen } from '@/ui/screen'

export const metadata: Metadata = { title: 'You' }

export default async function You() {
  const found = await load((api) => Promise.all([api.me(), api.myGroups()]))
  if (!found) return <SignIn returnTo="/you" />

  const [me, groups] = found
  return (
    <Screen stage={<h1>{me.name}</h1>}>
      <section>
        <Heading add={{ href: '/new/group', words: 'Start a group' }}>Your groups</Heading>
        {groups.length === 0 ? (
          <p>
            You haven&apos;t joined a group yet. <Link href="/find">Find one</Link>.
          </p>
        ) : (
          <GroupRows groups={groups} />
        )}
      </section>
      <p className="account">
        <a href="/">Go to the full site</a>
        <a href="/user/logout">Sign out</a>
      </p>
    </Screen>
  )
}
