import Link from 'next/link'
import { load } from '@/lib/community'
import { members } from '@/lib/words'
import { SignIn } from '@/ui/parts'

export default async function MyGroups() {
  const found = await load((api) => Promise.all([api.me(), api.myGroups()]))
  if (!found) return <SignIn returnTo="/" />

  const [me, groups] = found
  return (
    <main>
      <title>My groups</title>
      <h1>My groups</h1>
      {groups.length === 0 ? (
        <p>
          You haven&apos;t joined a group yet. <a href="/all-groups">Find one on the full site</a>.
        </p>
      ) : (
        <ul className="rows">
          {groups.map((group) => (
            <li key={group.id}>
              <Link href={`/groups/${group.id}`}>
                <strong>{group.title}</strong>
                {group.summary && <span>{group.summary}</span>}
                <span className="muted">{members(group)}</span>
              </Link>
            </li>
          ))}
        </ul>
      )}
      <p className="muted account">
        Signed in as {me.name}. <a href="/user/logout">Sign out</a>
      </p>
    </main>
  )
}
