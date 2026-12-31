import { useEffect, useState } from 'react'

/**
 * The id a new item is sent with.
 *
 * It stays the same while the person tries again, so the site adds the item
 * once. Coming back to the form with the Back button shows the old page again,
 * so there the script picks a new id: the old one names what was already sent.
 */
export function useNewId(given: string, untouched: boolean): string {
  const [own, setOwn] = useState<string | null>(null)
  useEffect(() => {
    if (untouched) setOwn(crypto.randomUUID())
    // Once, when the form arrives.
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [])
  return untouched && own ? own : given
}
