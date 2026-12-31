// One file per weight: the package's index would put all 18 fonts in the app.
import { Montserrat_400Regular } from '@expo-google-fonts/montserrat/400Regular';
import { Montserrat_600SemiBold } from '@expo-google-fonts/montserrat/600SemiBold';
import { useFonts } from 'expo-font';
import { Stack } from 'expo-router';
import * as SplashScreen from 'expo-splash-screen';
import { StatusBar } from 'expo-status-bar';
import { useEffect } from 'react';

import { SessionProvider, useSession } from '@/session';
import { MotionProvider } from '@/ui/motion';
import { color, font, stage } from '@/ui/theme';
import { TravelProvider } from '@/ui/travel';

void SplashScreen.preventAutoHideAsync();

export default function RootLayout() {
  return (
    <SessionProvider>
      <StatusBar style="light" />
      <MotionProvider>
        <TravelProvider>
          <Screens />
        </TravelProvider>
      </MotionProvider>
    </SessionProvider>
  );
}

function Screens() {
  const { loading, api } = useSession();
  const [fontsLoaded, fontError] = useFonts({ Montserrat_400Regular, Montserrat_600SemiBold });
  // A font that fails to load falls back to the phone's own.
  const ready = !loading && (fontsLoaded || fontError !== null);

  useEffect(() => {
    if (ready) void SplashScreen.hideAsync();
  }, [ready]);

  if (!ready) return null;
  return (
    <Stack
      screenOptions={{
        headerTintColor: stage.text,
        headerTitleStyle: { fontFamily: font.strong, color: stage.text },
        headerStyle: { backgroundColor: stage.bg },
        headerShadowVisible: false,
        headerBackButtonDisplayMode: 'minimal',
        contentStyle: { backgroundColor: color.surface },
      }}>
      <Stack.Protected guard={api !== null}>
        <Stack.Screen name="index" options={{ title: 'Home' }} />
        {/* These fade in, so that the ring that was pressed is the thing that moves. */}
        <Stack.Screen name="group/[id]" options={{ title: 'Group', animation: 'fade' }} />
        <Stack.Screen name="event/[id]" options={{ title: 'Event', animation: 'fade' }} />
      </Stack.Protected>
      <Stack.Protected guard={api === null}>
        <Stack.Screen name="sign-in" options={{ title: 'Sign in', headerShown: false }} />
      </Stack.Protected>
    </Stack>
  );
}
