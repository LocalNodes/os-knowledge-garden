import type { ComponentType, Ref } from 'react';
import type { StyleProp, ViewStyle } from 'react-native';
import { WebView } from 'react-native-webview';

export interface Page {
  injectJavaScript: (script: string) => void;
}

/** What the wallet uses of the web view. The package's own type comes out as `never`, so it is spelled out here. */
export interface PageProps {
  ref?: Ref<Page>;
  source: { uri: string };
  originWhitelist: string[];
  injectedJavaScript: string;
  onShouldStartLoadWithRequest: (to: { url: string; isTopFrame?: boolean }) => boolean;
  onLoadStart: () => void;
  onLoadEnd: () => void;
  onError: () => void;
  onHttpError: (event: { nativeEvent: { url: string } }) => void;
  onContentProcessDidTerminate: () => void;
  onRenderProcessGone: () => void;
  onMessage: (event: { nativeEvent: { data: string } }) => void;
  setSupportMultipleWindows: boolean;
  style: StyleProp<ViewStyle>;
}

export const WalletPage = WebView as unknown as ComponentType<PageProps> | null;
