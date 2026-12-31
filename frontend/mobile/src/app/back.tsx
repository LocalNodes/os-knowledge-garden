import { router } from 'expo-router';
import { useEffect } from 'react';

/**
 * Where `localnodes://back` lands when the phone hands the link to the app instead of to the sheet that waited for it.
 * The link says nothing, so this only returns to the page the person came from.
 */
export default function Back() {
  useEffect(() => {
    // The router learns of this screen only after the screen's own effects have run.
    const timer = setTimeout(() => (router.canGoBack() ? router.back() : router.replace('/')));
    return () => clearTimeout(timer);
  }, []);
  return null;
}
