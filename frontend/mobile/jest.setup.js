// The phone's web view is native code, which the tests don't have.
jest.mock('react-native-webview', () => ({ WebView: () => null }));
