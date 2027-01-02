import { Stack, useLocalSearchParams } from 'expo-router';
import { useCallback } from 'react';
import { View } from 'react-native';

import { byline, loadProblem } from '@/messages';
import { useCommunityApi } from '@/session';
import { Comments } from '@/ui/comments';
import { Loading, Notice, Problem, StageScreen, Type, Where } from '@/ui/components';
import { space, stage } from '@/ui/theme';
import { useLoad } from '@/use-load';

export { Broken as ErrorBoundary } from '@/ui/broken';

export default function TopicScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const api = useCommunityApi();
  const { data: topic, error, refreshing, refresh } = useLoad(useCallback(() => api.topic(id), [api, id]));
  if (!topic) {
    if (!error) return <Loading label="Loading this topic" />;
    const problem = loadProblem(error, 'this topic');
    return <Problem {...problem} onRetry={problem.canRetry ? refresh : undefined} />;
  }
  return (
    <StageScreen
      refreshing={refreshing}
      onRefresh={refresh}
      stage={
        <View style={{ gap: space.xs }}>
          <Where what={topic.type ?? 'Topic'} group={topic.group} onStage />
          <Type tone="display" style={{ color: stage.text }}>
            {topic.title}
          </Type>
          <Type tone="small" style={{ color: stage['text-muted'] }}>
            {byline(topic.author, topic.postedAt)}
          </Type>
        </View>
      }>
      <Stack.Screen options={{ title: topic.title, headerTitle: '' }} />
      {error ? <Notice tone="danger">{loadProblem(error, 'the latest').detail}</Notice> : null}
      <Type>{topic.body}</Type>
      <Comments on="topics" id={id} canComment={topic.canComment} />
    </StageScreen>
  );
}
