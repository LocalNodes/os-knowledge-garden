import { Tabs } from 'expo-router/js-tabs';
import type { ComponentProps } from 'react';

import { Icon } from '@/ui/icon';
import { color, font, stage } from '@/ui/theme';

export { Broken as ErrorBoundary } from '@/ui/broken';

export default function TabLayout() {
  return (
    <Tabs
      screenOptions={{
        headerStyle: { backgroundColor: stage.bg },
        headerTitleStyle: { fontFamily: font.strong, color: stage.text },
        headerTitleAlign: 'center',
        headerShadowVisible: false,
        sceneStyle: { backgroundColor: color.surface },
        tabBarActiveTintColor: color.link,
        tabBarInactiveTintColor: color['text-muted'],
        tabBarLabelStyle: { fontFamily: font.strong },
        tabBarStyle: { backgroundColor: color.surface, borderTopColor: color.divider },
      }}>
      <Tabs.Screen name="index" options={tab('Home', 'home')} />
      <Tabs.Screen name="find" options={tab('Find', 'search')} />
      <Tabs.Screen name="new" options={tab('New', 'plus')} />
      <Tabs.Screen name="you" options={tab('You', 'person')} />
    </Tabs>
  );
}

function tab(title: string, icon: ComponentProps<typeof Icon>['name']) {
  return {
    title,
    tabBarLabel: title,
    tabBarIcon: ({ color: tint, size }: { color: ComponentProps<typeof Icon>['color']; size: number }) => (
      <Icon name={icon} color={tint} size={size} />
    ),
  };
}
