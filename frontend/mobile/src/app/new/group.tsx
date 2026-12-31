import { router } from 'expo-router';

import type { CreateOptions } from '@/api';
import { useDraft } from '@/drafts';
import { firstVisibility, joining, visibilityLabel } from '@/messages';
import { useCommunityApi } from '@/session';
import { Type } from '@/ui/components';
import { Choice, TextField } from '@/ui/fields';
import { NewScreen, Send, useSend } from '@/ui/new-screen';

export default function NewGroup() {
  return (
    <NewScreen
      title="Start a group"
      form={({ group }) =>
        group ? <Form allowed={group} /> : <Type tone="muted">Only some members can start a group here.</Type>
      }
    />
  );
}

function Form({ allowed }: { allowed: NonNullable<CreateOptions['group']> }) {
  const api = useCommunityApi();
  const { draft, change, done } = useDraft('group', () => ({
    title: '',
    about: '',
    visibility: 'community' as const,
    join: 'open' as const,
  }));
  const form = useSend();
  const visibility = firstVisibility(allowed.visibilities, draft.visibility);
  const join = allowed.joins.includes(draft.join) ? draft.join : (allowed.joins[0] ?? draft.join);

  const submit = () => {
    if (!draft.title.trim()) return form.refuse('title', 'Give your group a name.');
    if (!draft.about.trim()) return form.refuse('about', 'Say what the group is for.');
    void form.send(async () => {
      const { id, title, about } = draft;
      const group = await api.createGroup({ id, title: title.trim(), about: about.trim(), visibility, join });
      done();
      router.replace({ pathname: '/group/[id]', params: { id: group.id } });
    });
  };

  return (
    <>
      <TextField
        label="Name"
        value={draft.title}
        onChangeText={(title) => change({ title })}
        problem={form.problemAt('title')}
      />
      <TextField
        label="What is it for?"
        multiline
        value={draft.about}
        onChangeText={(about) => change({ about })}
        problem={form.problemAt('about')}
      />
      <Choice
        label="Who can see it"
        options={allowed.visibilities.map((value) => ({ value, label: visibilityLabel[value] }))}
        value={visibility}
        onChange={(next) => change({ visibility: next })}
        problem={form.problemAt('visibility')}
      />
      <Choice
        label="How people join"
        options={allowed.joins.map((value) => ({ value, label: joining[value] }))}
        value={join}
        onChange={(next) => change({ join: next })}
        problem={form.problemAt('join')}
      />
      <Send label="Start group" form={form} fields={['title', 'about', 'visibility', 'join']} onPress={submit} />
    </>
  );
}
