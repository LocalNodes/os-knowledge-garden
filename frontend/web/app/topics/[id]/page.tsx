import type { Metadata } from 'next'
import { load } from '@/lib/community'
import { byline } from '@/lib/words'
import { Comments } from '@/ui/comments'
import { startOf } from '@/ui/lists'
import { InGroupLine, SignIn } from '@/ui/parts'
import { Prose } from '@/ui/prose'
import { Screen } from '@/ui/screen'

export const metadata: Metadata = { title: 'Topic' }

export default async function TopicPage({ params, searchParams }: PageProps<'/topics/[id]'>) {
  const [{ id }, query] = await Promise.all([params, searchParams])
  const after = startOf(query, 'comments')
  const found = await load((api) => Promise.all([api.topic(id), api.comments('topics', id, after)]))
  if (!found) return <SignIn returnTo={`/topics/${id}`} />

  const [topic, comments] = found
  return (
    <Screen
      stage={
        <>
          <title>{topic.title}</title>
          <h1>{topic.title}</h1>
          <InGroupLine what={topic.type ?? 'Topic'} group={topic.group} />
          <p>{byline(topic.author, topic.postedAt)}</p>
        </>
      }
    >
      <Prose text={topic.body} />
      <Comments about={{ on: 'topics', id, canComment: topic.canComment }} page={comments} after={after} />
    </Screen>
  )
}
