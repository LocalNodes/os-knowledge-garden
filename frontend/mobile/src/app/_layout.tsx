// One file per weight: the package's index would put all 18 fonts in the app.
import { Montserrat_400Regular } from '@expo-google-fonts/montserrat/400Regular';
import { Montserrat_600SemiBold } from '@expo-google-fonts/montserrat/600SemiBold';
import { useFonts } from 'expo-font';
import { Link, Stack, useCanGoBack } from 'expo-router';
import * as SplashScreen from 'expo-splash-screen';
import { StatusBar } from 'expo-status-bar';
import { useEffect } from 'react';
import { Text } from 'react-native';

import { SessionProvider, useSession } from '@/session';
import { MotionProvider } from '@/ui/motion';
import { color, font, space, stage, touchTarget } from '@/ui/theme';
import { TravelProvider } from '@/ui/travel';
import { ShareEmail } from '@/wallet/share-email';
import { WalletProvider } from '@/wallet/wallet';

void SplashScreen.preventAutoHideAsync();

export default function RootLayout() {
  return (
    <SessionProvider>
      <StatusBar style="light" />
      <MotionProvider>
        <TravelProvider>
          <WalletProvider>
            <Screens />
            <ShareEmail />
          </WalletProvider>
        </TravelProvider>
      </MotionProvider>
    </SessionProvider>
  );
}

function ToHome() {
  return (
    <Link href="/" replace style={{ minHeight: touchTarget, paddingHorizontal: space.sm, lineHeight: touchTarget }}>
      <Text style={{ fontFamily: font.strong, fontSize: 16, color: stage.text }}>Home</Text>
    </Link>
  );
}

function Screens() {
  const { loading, api, visiting } = useSession();
  const [fontsLoaded, fontError] = useFonts({ Montserrat_400Regular, Montserrat_600SemiBold });
  // A font that fails to load falls back to the phone's own.
  const ready = !loading && (fontsLoaded || fontError !== null);

  useEffect(() => {
    if (ready) void SplashScreen.hideAsync();
  }, [ready]);

  const canGoBack = useCanGoBack();
  /** These fade in, so that the ring that was pressed is the thing that moves. */
  const page = (title: string) => ({ ...read(title), animation: 'fade' as const });
  const read = (title: string) => ({
    title,
    // Opened straight from a link, a page has nothing to go back to, so it leads to Home instead.
    headerLeft: canGoBack ? undefined : () => <ToHome />,
  });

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
      <Stack.Protected guard={api !== null} redirectTo={{ name: 'communities' }}>
        <Stack.Screen name="(tabs)" options={{ title: 'Home', headerShown: false }} />
        <Stack.Screen name="group/[id]" options={page('Group')} />
        <Stack.Screen name="event/[id]" options={page('Event')} />
        <Stack.Screen name="vote/[id]" options={page('Vote')} />
        <Stack.Screen name="cast/[id]" options={read('Your vote')} />
        <Stack.Screen name="payment/[id]" options={page('Payment')} />
        <Stack.Screen name="approve/[id]" options={read('Your approval')} />
        <Stack.Screen name="back" options={{ headerShown: false, animation: 'none' }} />
        <Stack.Screen name="topic/[id]" options={read('Topic')} />
        <Stack.Screen name="post/[id]" options={read('Post')} />
        <Stack.Screen name="new/post" options={read('New post')} />
        <Stack.Screen name="new/topic" options={read('New topic')} />
        <Stack.Screen name="new/event" options={read('New event')} />
        <Stack.Screen name="new/group" options={read('New group')} />
      </Stack.Protected>
      <Stack.Protected guard={api === null}>
        <Stack.Screen name="communities" options={{ title: 'Communities', headerShown: false }} />
      </Stack.Protected>
      <Stack.Protected guard={api === null || visiting}>
        <Stack.Screen name="sign-in" options={{ ...read('Sign in'), headerTitle: '' }} />
      </Stack.Protected>
    </Stack>
  );
}
