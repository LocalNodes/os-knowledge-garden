import { useCallback, useState } from 'react';
import { Pressable, StyleSheet, View } from 'react-native';

import type { Comment, Commentable } from '@/api';
import { byline } from '@/messages';
import { newId } from '@/phone';
import { useCommunityApi, useSession } from '@/session';
import { usePages } from '@/use-pages';

import { Button, SignInButton, Type } from './components';
import { TextField } from './fields';
import { PagedRows } from './lists';
import { useSend } from './new-screen';
import { color, font, space, touchTarget } from './theme';

/** Everything people said about a topic, an event or a post, and a place to add to it. */
export function Comments({
  on,
  id,
  canComment: allowed,
  onAdded,
}: {
  on: Commentable;
  id: string;
  canComment: boolean;
  onAdded?: () => void;
}) {
  const api = useCommunityApi();
  const { visiting } = useSession();
  const canComment = allowed && !visiting;
  const pages = usePages(useCallback((after?: string) => api.comments(on, id, after), [api, on, id]));
  const [answering, setAnswering] = useState<string | null>(null);

  const add = async (comment: { id: string; text: string }, replyTo: string | null) => {
    const added = await api.addComment(on, id, { ...comment, replyTo });
    pages.add(added);
    setAnswering(null);
    onAdded?.();
  };

  // One the person just wrote can arrive again with a later part of the list.
  const all = pages.items && [...new Map(pages.items.map((comment) => [comment.id, comment])).values()];
  const known = new Set(all?.map((comment) => comment.id));
  const starts = all && all.filter(({ replyTo }) => replyTo === null || !known.has(replyTo));
  // The site doesn't take answers to a comment on a post.
  const replies = canComment && on !== 'posts';
  return (
    <View style={{ marginTop: space.md, gap: space.md }}>
      <View>
        <Type tone="heading">Comments</Type>
        <PagedRows
          pages={{ ...pages, items: starts }}
          thing="comments"
          empty={canComment ? 'Nobody has said anything yet.' : 'No comments yet.'}
          row={(comment) => (
            <View key={comment.id} style={styles.thread}>
              <Said comment={comment} />
              {all
                ?.filter(({ replyTo }) => replyTo === comment.id)
                .map((reply) => (
                  <View key={reply.id} style={styles.reply}>
                    <Said comment={reply} />
                  </View>
                ))}
              {!replies ? null : answering === comment.id ? (
                <View style={styles.reply}>
                  <Writer
                    label={comment.author ? `Reply to ${comment.author.name}` : 'Your reply'}
                    button="Reply"
                    autoFocus
                    onSend={(written) => add(written, comment.id)}
                    onCancel={() => setAnswering(null)}
                  />
                </View>
              ) : (
                <Pressable
                  role="button"
                  aria-label={comment.author ? `Reply to ${comment.author.name}` : 'Reply'}
                  onPress={() => setAnswering(comment.id)}
                  style={styles.answer}>
                  <Type tone="small" style={styles.answerText}>
                    Reply
                  </Type>
                </Pressable>
              )}
            </View>
          )}
        />
      </View>
      {canComment && pages.items && answering === null ? (
        <Writer label="Add a comment" button="Send comment" onSend={(written) => add(written, null)} />
      ) : null}
      {canComment || !pages.items ? null : visiting ? (
        <SignInButton label="Sign in to comment" />
      ) : (
        <Type tone="small">You can&apos;t comment here.</Type>
      )}
    </View>
  );
}

function Said({ comment }: { comment: Comment }) {
  return (
    <View>
      <Type tone="small">{byline(comment.author, comment.postedAt)}</Type>
      <Type>{comment.text}</Type>
    </View>
  );
}

function Writer({
  label,
  button,
  autoFocus = false,
  onSend,
  onCancel,
}: {
  label: string;
  button: string;
  autoFocus?: boolean;
  onSend: (written: { id: string; text: string }) => Promise<void>;
  onCancel?: () => void;
}) {
  const [text, setText] = useState('');
  // Kept until it is sent, so that a second try can't say it twice.
  const [id, setId] = useState(newId);
  const form = useSend();
  const submit = () => {
    if (!text.trim()) return form.refuse('text', 'Write something first.');
    void form.send(async () => {
      await onSend({ id, text: text.trim() });
      setText('');
      setId(newId());
    });
  };
  return (
    <View style={{ gap: space.sm }}>
      <TextField
        label={label}
        multiline
        short
        autoFocus={autoFocus}
        value={text}
        onChangeText={setText}
        problem={form.problem?.text}
      />
      <Button label={button} busy={form.busy} onPress={submit} />
      {onCancel ? <Button label="Cancel" kind="quiet" onPress={onCancel} /> : null}
    </View>
  );
}

const styles = StyleSheet.create({
  thread: { paddingTop: 12, paddingBottom: space.xs, gap: 12 },
  reply: { marginLeft: space.sm, paddingLeft: space.md, borderLeftWidth: 2, borderLeftColor: color['tint-line'] },
  answer: {
    minHeight: touchTarget,
    justifyContent: 'center',
    alignSelf: 'flex-start',
    marginTop: -12,
    paddingRight: space.lg,
  },
  answerText: { fontFamily: font.strong, color: color.link },
});
