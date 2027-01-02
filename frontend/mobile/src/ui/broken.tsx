import type { ErrorBoundaryProps } from 'expo-router';
import { View } from 'react-native';

import { useSession } from '@/session';

import { Button, StageScreen, Type } from './components';
import { space, stage } from './theme';

/** Instead of a page that couldn't be drawn, such as when a site answers something else than the app knows. */
export function Broken({ retry }: ErrorBoundaryProps) {
  const { site, visiting, signOut } = useSession();
  return (
    <StageScreen
      stage={
        <Type tone="display" style={{ color: stage.text }}>
          This page didn&apos;t work
        </Type>
      }>
      <Type>{site} sent something the app can&apos;t show.</Type>
      <View style={{ gap: space.sm }}>
        <Button label="Try again" onPress={() => void retry()} />
        {/* A community that never works mustn't keep the app from opening another one. */}
        <Button
          label={visiting ? 'Choose another community' : 'Sign out'}
          kind="quiet"
          onPress={() => void signOut()}
        />
      </View>
    </StageScreen>
  );
}
