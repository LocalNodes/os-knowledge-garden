'use server'

import { refresh } from 'next/cache'
import { redirect } from 'next/navigation'
import { ApiError } from '@shared'
import { community } from '@/lib/community'
import { signupProblem } from '@/lib/words'

/** The event's id is a form field: with bind(), Next 16.5.3 never answers a form sent before the page's script loads. */
export async function changeSignup(_last: string | null, form: FormData): Promise<string | null> {
  const eventId = String(form.get('event'))
  try {
    const api = await community()
    if (form.get('change') === 'cancel') await api.cancelSignUp(eventId)
    else await api.signUp(eventId)
  } catch (error) {
    if (!(error instanceof ApiError)) throw error
    // The event's page asks them to sign in and brings them back.
    if (error.kind === 'signed-out') redirect(`/events/${encodeURIComponent(eventId)}`)
    refresh()
    return signupProblem(error.kind)
  }
  refresh()
  return null
}
