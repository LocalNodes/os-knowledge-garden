import { randomUUID } from 'node:crypto'
import type { Comment, Commentable, Page } from '@shared'
import { byline } from '@/lib/words'
import { Listed } from './lists'
import { Prose } from './prose'
import { Say } from './say'

interface About {
  on: Commentable
  id: string
  canComment: boolean
}

/** What people said about a topic, an event or a post, and a place to add to it. */
export function Comments({ about, page, after }: { about: About; page: Page<Comment>; after?: string }) {
  return (
    <section id="comments">
      <h2>Comments</h2>
      <Listed
        listing={{ of: 'comments', ...about }}
        page={page}
        after={after}
        empty={about.canComment ? 'Nobody has said anything yet.' : 'No comments yet.'}
      />
      {about.canComment ? (
        <Say on={about.on} about={about.id} first={randomUUID()} label="Add a comment" button="Send comment" show={page.next !== null} />
      ) : (
        <p className="muted">You can&apos;t comment here.</p>
      )}
    </section>
  )
}

/** Answers stand under the comment they answer, one step in. */
export function CommentRows({ comments, about, later }: { comments: Comment[]; about: About; /** Not the part the page itself shows, so it won't show an answer by itself. */ later: boolean }) {
  return (
    <ul className="comments">
      {comments.map((comment) => (
        <li key={comment.id} className={comment.replyTo ? 'reply' : undefined}>
          <p className="muted">{byline(comment.author, comment.postedAt)}</p>
          <Prose text={comment.text} />
          {/* Open Social takes no answers to a comment on a post, or to an answer. */}
          {about.canComment && about.on !== 'posts' && !comment.replyTo && (
            <Say
              on={about.on}
              about={about.id}
              first={randomUUID()}
              replyTo={comment.id}
              label={comment.author ? `Reply to ${comment.author.name}` : 'Your reply'}
              button="Send reply"
              show={later}
            />
          )}
        </li>
      ))}
    </ul>
  )
}
