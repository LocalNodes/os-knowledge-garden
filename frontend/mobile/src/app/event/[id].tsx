import { useLocalSearchParams } from 'expo-router';
import { useCallback, useState } from 'react';
import { View } from 'react-native';

import { signupAction, type Event } from '@/api';
import { attendance, loadProblem, signUpProblem } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { Button, Loading, Notice, Problem, Screen, Type } from '@/ui/components';
import { color, space } from '@/ui/theme';
import { toApiError, useLoad } from '@/use-load';
import { formatWhen } from '@/when';

export default function EventScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const { site, signOut } = useSession();
  const { data: event, error, refreshing, refresh, replace } = useLoad(useCallback(() => api.event(id), [api, id]));
  const [busy, setBusy] = useState(false);
  const [problem, setProblem] = useState<string | null>(null);

  if (!event) {
    if (!error) return <Loading label="Loading this event" />;
    const { canRetry, ...text } = loadProblem(error, 'this event');
    return <Problem {...text} onRetry={canRetry ? refresh : undefined} />;
  }

  const change = async (action: () => Promise<Event>) => {
    setBusy(true);
    setProblem(null);
    try {
      replace(await action());
    } catch (thrown) {
      const failure = toApiError(thrown);
      if (failure.kind === 'signed-out') {
        await signOut();
        return;
      }
      setProblem(signUpProblem(failure));
      // The answer may have been lost after the change was made, so look again.
      if (failure.kind !== 'offline') refresh();
    } finally {
      setBusy(false);
    }
  };

  const when = formatWhen(event);
  const going = attendance(event);
  return (
    <Screen
      refreshing={refreshing}
      onRefresh={refresh}
      footer={
        <>
          {problem ? <Notice tone="danger">{problem}</Notice> : null}
          <SignUp
            event={event}
            site={site}
            busy={busy}
            onSignUp={() => change(() => api.signUp(id))}
            onCancel={() => change(() => api.cancelSignUp(id))}
          />
        </>
      }>
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      <View style={{ gap: space.xs }}>
        {event.group ? (
          <Type tone="label" style={{ color: color.link }}>
            {event.group.title}
          </Type>
        ) : null}
        <Type tone="display">{event.title}</Type>
      </View>
      <View>
        <Type style={{ color: color['text-strong'] }}>{when.day}</Type>
        {when.hours ? <Type>{when.hours}</Type> : null}
        {event.location ? <Type>{event.location}</Type> : null}
      </View>
      {going ? <Type tone="muted">{going}</Type> : null}
      <Type>{event.description}</Type>
    </Screen>
  );
}

function SignUp({
  event,
  site,
  busy,
  onSignUp,
  onCancel,
}: {
  event: Event;
  site: string | null;
  busy: boolean;
  onSignUp: () => void;
  onCancel: () => void;
}) {
  const action = signupAction(event);
  if (action === 'sign-up') return <Button label="Sign up" busy={busy} onPress={onSignUp} />;
  switch (event.signup.state) {
    case 'going':
      return (
        <>
          <Notice tone="success">{action === 'cancel' ? "You're going." : 'You signed up for this event.'}</Notice>
          {action === 'cancel' ? (
            <Button label="Cancel my sign-up" kind="quiet" busy={busy} onPress={onCancel} />
          ) : null}
        </>
      );
    case 'full':
      return <Notice>This event is full.</Notice>;
    case 'request-only':
      return <Notice>An organizer confirms each place. Ask for yours on {site}.</Notice>;
    case 'members-only':
      return (
        <Notice>
          Only members of {event.group?.title ?? "this event's group"} can sign up. You can join on {site}.
        </Notice>
      );
    case 'open':
    case 'closed':
      return <Notice>Sign-ups are closed.</Notice>;
  }
}
