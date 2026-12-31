import { router, useLocalSearchParams } from 'expo-router';
import { StyleSheet, View } from 'react-native';

import type { CreateOptions } from '@/api';
import { useDraft } from '@/drafts';
import { audience, firstVisibility } from '@/messages';
import { useCommunityApi } from '@/session';
import { Type } from '@/ui/components';
import { DatePicker } from '@/ui/date-picker';
import { Choice, TextField, Toggle } from '@/ui/fields';
import { NewScreen, Send, useSend } from '@/ui/new-screen';
import { color, space, touchTarget } from '@/ui/theme';
import { withOffset } from '@/when';

const HOUR = 3_600_000;

/** Tomorrow evening: a likely time that is never in the past. */
function tomorrow(): Date {
  const date = new Date();
  date.setDate(date.getDate() + 1);
  date.setHours(18, 0, 0, 0);
  return date;
}

export default function NewEvent() {
  return <NewScreen title="Plan an event" form={(options) => <Form options={options} />} />;
}

function Form({ options: { places } }: { options: CreateOptions }) {
  const api = useCommunityApi();
  const { group } = useLocalSearchParams<{ group?: string }>();
  const { draft, change, done } = useDraft(
    'event',
    () => {
      const startsAt = tomorrow();
      return {
        title: '',
        description: '',
        startsAt,
        endsAt: new Date(startsAt.getTime() + 2 * HOUR),
        allDay: false,
        location: '',
        groupId: null,
        visibility: 'community',
      };
    },
    group ? { groupId: group } : {},
  );
  const form = useSend();

  const here = places.filter(({ events }) => events.length > 0);
  const place = here.find((one) => (one.group?.id ?? null) === draft.groupId) ?? here[0];
  const visibility = firstVisibility(place?.events ?? [], draft.visibility);
  const { startsAt, endsAt, allDay } = draft;

  /** Moving the start moves the end along, so the event keeps its length. */
  const moveStart = (next: Date) =>
    change({ startsAt: next, endsAt: new Date(next.getTime() + endsAt.getTime() - startsAt.getTime()) });

  const submit = () => {
    const from = new Date(startsAt);
    const until = new Date(endsAt);
    if (allDay) {
      from.setHours(0, 0, 0, 0);
      until.setHours(23, 59, 0, 0);
    }
    if (!draft.title.trim()) return form.refuse('title', 'Give your event a name.');
    if (until < from) return form.refuse('endsAt', 'The end is before the start.');
    if (!draft.description.trim()) return form.refuse('description', 'Tell people what to expect.');
    void form.send(async () => {
      const event = await api.createEvent({
        id: draft.id,
        title: draft.title.trim(),
        description: draft.description.trim(),
        startsAt: withOffset(from),
        endsAt: withOffset(until),
        allDay,
        location: draft.location?.trim() || null,
        groupId: place?.group?.id ?? null,
        visibility,
      });
      done();
      router.replace({ pathname: '/event/[id]', params: { id: event.id } });
    });
  };

  if (here.length === 0) return <Type tone="muted">You can&apos;t add events here yet. Join a group first.</Type>;
  return (
    <>
      <TextField
        label="Name"
        value={draft.title}
        onChangeText={(title) => change({ title })}
        problem={form.problemAt('title')}
      />
      <View>
        <Toggle label="All day" value={allDay} onChange={(on) => change({ allDay: on })} />
        <When label="Starts" value={startsAt} allDay={allDay} onChange={moveStart} />
        <When label="Ends" value={endsAt} allDay={allDay} onChange={(next) => change({ endsAt: next })} />
        {form.problemAt('startsAt') || form.problemAt('endsAt') ? (
          <Type tone="small" role="alert" style={{ color: color.danger }}>
            {form.problemAt('startsAt') ?? form.problemAt('endsAt')}
          </Type>
        ) : null}
      </View>
      <TextField
        label="Place (optional)"
        value={draft.location ?? ''}
        onChangeText={(location) => change({ location })}
        problem={form.problemAt('location')}
      />
      <TextField
        label="What will happen?"
        multiline
        value={draft.description}
        onChangeText={(description) => change({ description })}
        problem={form.problemAt('description')}
      />
      <Choice
        label="Who is it for"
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
        options={(place?.events ?? []).map((value) => ({ value, label: audience[value] }))}
        value={visibility}
        onChange={(next) => change({ visibility: next })}
        problem={form.problemAt('visibility')}
      />
      <Send
        label="Add event"
        form={form}
        fields={['title', 'startsAt', 'endsAt', 'location', 'description', 'groupId', 'visibility']}
        onPress={submit}
      />
    </>
  );
}

function When({
  label,
  value,
  allDay,
  onChange,
}: {
  label: string;
  value: Date;
  allDay: boolean;
  onChange: (value: Date) => void;
}) {
  return (
    <View style={styles.when}>
      <Type tone="label" style={{ flex: 1 }}>
        {label}
      </Type>
      <DatePicker label={`${label}, day`} mode="date" value={value} onChange={onChange} />
      {allDay ? null : <DatePicker label={`${label}, time`} mode="time" value={value} onChange={onChange} />}
    </View>
  );
}

const styles = StyleSheet.create({
  when: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    alignItems: 'center',
    gap: space.sm,
    minHeight: touchTarget,
    paddingVertical: space.xs,
  },
});
