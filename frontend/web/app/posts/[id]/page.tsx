import type { Metadata } from 'next'
import { load } from '@/lib/community'
import { ago } from '@/lib/when'
import { Comments } from '@/ui/comments'
import { startOf } from '@/ui/lists'
import { InGroupLine, SignIn } from '@/ui/parts'
import { Prose } from '@/ui/prose'
import { Screen } from '@/ui/screen'

export const metadata: Metadata = { title: 'Post' }

export default async function PostPage({ params, searchParams }: PageProps<'/posts/[id]'>) {
  const [{ id }, query] = await Promise.all([params, searchParams])
  const after = startOf(query, 'comments')
  const found = await load((api) => Promise.all([api.post(id), api.comments('posts', id, after)]))
  if (!found) return <SignIn returnTo={`/posts/${id}`} />

  const [post, comments] = found
  return (
    <Screen
      stage={
        <>
          <h1>{post.author ? `${post.author.name}'s post` : 'Post'}</h1>
          <InGroupLine what="Shared" group={post.group} />
          <p>{ago(post.postedAt)}</p>
        </>
      }
    >
      <Prose text={post.text} />
      <Comments about={{ on: 'posts', id, canComment: post.canComment }} page={comments} after={after} />
    </Screen>
  )
}
