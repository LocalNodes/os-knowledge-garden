import 'server-only'
import { headers } from 'next/headers'
import { redirect } from 'next/navigation'

/**
 * Sends the person to another of these screens after they sent a form.
 *
 * For a form sent before the page's script loads, Next 16.5.3 leaves the
 * basePath out of the address, and the person lands on the community site.
 */
export async function goTo(path: string): Promise<never> {
  const byScript = (await headers()).has('next-action')
  redirect(byScript ? path : `/app${path}`)
}
