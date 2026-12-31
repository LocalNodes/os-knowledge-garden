import { router, useLocalSearchParams } from 'expo-router';

import type { CreateOptions } from '@/api';
import { useDraft } from '@/drafts';
import { audience, firstVisibility } from '@/messages';
import { useCommunityApi } from '@/session';
import { Type } from '@/ui/components';
import { Choice, TextField } from '@/ui/fields';
import { NewScreen, Send, useSend } from '@/ui/new-screen';

export default function NewPost() {
  return <NewScreen title="Write a post" form={(options) => <Form options={options} />} />;
}

function Form({ options: { places } }: { options: CreateOptions }) {
  const api = useCommunityApi();
  const { group } = useLocalSearchParams<{ group?: string }>();
  const { draft, change, done } = useDraft(
    'post',
    () => ({ text: '', groupId: null, visibility: 'community' }),
    group ? { groupId: group } : {},
  );
  const form = useSend();

  // A site that can't take posts yet leaves them out.
  const here = places.filter(({ posts }) => posts?.length > 0);
  const place = here.find((one) => (one.group?.id ?? null) === draft.groupId) ?? here[0];
  const visibility = firstVisibility(place?.posts ?? [], draft.visibility);

  const submit = () => {
    if (!draft.text.trim()) return form.refuse('text', 'Write something first.');
    void form.send(async () => {
      const post = await api.createPost({
        id: draft.id,
        text: draft.text.trim(),
        groupId: place?.group?.id ?? null,
        visibility,
      });
      done();
      router.replace({ pathname: '/post/[id]', params: { id: post.id } });
    });
  };

  if (here.length === 0) return <Type tone="muted">You can&apos;t add posts here yet. Join a group first.</Type>;
  return (
    <>
      <TextField
        label="What do you want to share?"
        multiline
        value={draft.text}
        onChangeText={(text) => change({ text })}
        problem={form.problemAt('text')}
      />
      <Choice
        label="Where"
        options={here.map((one) => ({
          value: one.group?.id ?? null,
          label: one.group?.title ?? 'The whole community',
        }))}
        value={place?.group?.id ?? null}
        onChange={(groupId) => change({ groupId })}
        problem={form.problemAt('groupId')}
      />
      <Choice
        label="Who can see it"
        options={(place?.posts ?? []).map((value) => ({ value, label: audience[value] }))}
        value={visibility}
        onChange={(next) => change({ visibility: next })}
        problem={form.problemAt('visibility')}
      />
      <Send label="Share post" form={form} fields={['text', 'groupId', 'visibility']} onPress={submit} />
    </>
  );
}
