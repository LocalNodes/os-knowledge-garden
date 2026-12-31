import { router, useLocalSearchParams } from 'expo-router';

import type { CreateOptions } from '@/api';
import { useDraft } from '@/drafts';
import { audience, firstVisibility } from '@/messages';
import { useCommunityApi } from '@/session';
import { Type } from '@/ui/components';
import { Choice, TextField } from '@/ui/fields';
import { NewScreen, Send, useSend } from '@/ui/new-screen';

export default function NewTopic() {
  return <NewScreen title="Start a topic" form={(options) => <Form options={options} />} />;
}

function Form({ options: { places, topicTypes } }: { options: CreateOptions }) {
  const api = useCommunityApi();
  const { group } = useLocalSearchParams<{ group?: string }>();
  const { draft, change, done } = useDraft(
    'topic',
    () => ({ title: '', body: '', typeId: '', groupId: null, visibility: 'community' }),
    group ? { groupId: group } : {},
  );
  const form = useSend();

  const here = places.filter(({ topics }) => topics.length > 0);
  const place = here.find((one) => (one.group?.id ?? null) === draft.groupId) ?? here[0];
  const type = topicTypes.find(({ id }) => id === draft.typeId) ?? topicTypes[0];
  const visibility = firstVisibility(place?.topics ?? [], draft.visibility);

  const submit = () => {
    if (!draft.title.trim()) return form.refuse('title', 'Give your topic a title.');
    if (!draft.body.trim()) return form.refuse('body', 'Write something first.');
    void form.send(async () => {
      const topic = await api.createTopic({
        id: draft.id,
        title: draft.title.trim(),
        body: draft.body.trim(),
        typeId: type?.id ?? '',
        groupId: place?.group?.id ?? null,
        visibility,
      });
      done();
      router.replace({ pathname: '/topic/[id]', params: { id: topic.id } });
    });
  };

  if (here.length === 0) return <Type tone="muted">You can&apos;t add topics here yet. Join a group first.</Type>;
  return (
    <>
      <TextField
        label="Title"
        value={draft.title}
        onChangeText={(title) => change({ title })}
        problem={form.problemAt('title')}
      />
      <TextField
        label="What do you want to say?"
        multiline
        value={draft.body}
        onChangeText={(body) => change({ body })}
        problem={form.problemAt('body')}
      />
      <Choice
        label="Kind of topic"
        options={topicTypes.map(({ id, name }) => ({ value: id, label: name }))}
        value={type?.id ?? ''}
        onChange={(typeId) => change({ typeId })}
        problem={form.problemAt('typeId')}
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
        options={(place?.topics ?? []).map((value) => ({ value, label: audience[value] }))}
        value={visibility}
        onChange={(next) => change({ visibility: next })}
        problem={form.problemAt('visibility')}
      />
      <Send
        label="Add topic"
        form={form}
        fields={['title', 'body', 'typeId', 'groupId', 'visibility']}
        onPress={submit}
      />
    </>
  );
}
