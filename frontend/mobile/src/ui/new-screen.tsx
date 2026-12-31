import { Stack } from 'expo-router';
import { useCallback, useRef, useState, type ReactNode } from 'react';

import type { CreateOptions } from '@/api';
import { createProblem, loadProblem } from '@/messages';
import { useCommunityApi, useSession } from '@/session';
import { toApiError, useLoad } from '@/use-load';

import { Button, Loading, Notice, Problem, StageScreen, Type } from './components';
import { stage } from './theme';

/** The frame around every form: what may be added is loaded first, then the form shows. */
export function NewScreen({ title, form }: { title: string; form: (options: CreateOptions) => ReactNode }) {
  const api = useCommunityApi();
  const { data, error, refresh } = useLoad(useCallback(() => api.createOptions(), [api]));
  if (!data) {
    if (!error) return <Loading label="Loading what you can add" />;
    const problem =
      error.kind === 'not-found'
        ? { title: 'Not here yet', detail: "Your community can't take new things from the app yet.", canRetry: false }
        : loadProblem(error, 'what you can add');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  return (
    <StageScreen
      stage={
        <Type tone="display" style={{ color: stage.text }}>
          {title}
        </Type>
      }>
      <Stack.Screen options={{ title, headerTitle: '' }} />
      {form(data)}
    </StageScreen>
  );
}

/** Sends a form once at a time, and says what went wrong and where. */
export function useSend() {
  const { signOut } = useSession();
  const sending = useRef(false);
  const [busy, setBusy] = useState(false);
  const [problem, setProblem] = useState<{ field: string | null; text: string } | null>(null);

  const send = async (action: () => Promise<void>) => {
    if (sending.current) return;
    sending.current = true;
    setBusy(true);
    setProblem(null);
    try {
      await action();
    } catch (thrown) {
      const error = toApiError(thrown);
      if (error.kind === 'signed-out') await signOut();
      else setProblem({ field: error.field, text: createProblem(error) });
    } finally {
      sending.current = false;
      setBusy(false);
    }
  };
  return {
    busy,
    send,
    refuse: (field: string, text: string) => setProblem({ field, text }),
    problemAt: (field: string) => (problem?.field === field ? problem.text : null),
    problem,
  };
}

/** The button at the end of a form. A problem that has no field of its own in view shows above it. */
export function Send({
  label,
  form,
  fields,
  onPress,
}: {
  label: string;
  form: ReturnType<typeof useSend>;
  /** The fields that show their own problem. */
  fields: string[];
  onPress: () => void;
}) {
  const { problem, busy } = form;
  return (
    <>
      {problem ? (
        <Notice tone="danger">
          {problem.field && fields.includes(problem.field) ? 'Something above needs another look.' : problem.text}
        </Notice>
      ) : null}
      <Button label={label} busy={busy} onPress={onPress} />
    </>
  );
}
