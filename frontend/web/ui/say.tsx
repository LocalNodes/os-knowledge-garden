'use client'

import { useActionState } from 'react'
import type { Commentable } from '@shared'
import { say } from '@/app/actions'
import { Prose } from './prose'
import { useNewId } from './use-new-id'

interface Props {
  on: Commentable
  /** The topic, event or post. */
  about: string
  first: string
  replyTo?: string
  label: string
  button: string
  /** Show what was added right here, because the list above won't. */
  show: boolean
}

/** Writes one comment. An answer opens from its own small button, with or without the page's script. */
export function Say({ on, about, first, replyTo, label, button, show }: Props) {
  const [state, act, busy] = useActionState(say, { id: first, text: '', problem: null, added: [] })
  const id = useNewId(state.id, state.id === first)
  const field = `say-${replyTo ?? 'new'}`
  const form = (
    // A new form after each answer from the site, so that it holds what the site said to keep.
    <form key={state.added.length} action={act} className="form">
      <input type="hidden" name="on" value={on} />
      <input type="hidden" name="about" value={about} />
      <input type="hidden" name="id" value={id} />
      {replyTo && <input type="hidden" name="replyTo" value={replyTo} />}
      <div className="field">
        <label htmlFor={field}>{label}</label>
        <textarea key={state.text} id={field} name="text" rows={3} required defaultValue={state.text} aria-invalid={!!state.problem} aria-describedby={state.problem ? `${field}-problem` : undefined} />
        {state.problem && (
          <p id={`${field}-problem`} role="alert" className="problem">
            {state.problem}
          </p>
        )}
      </div>
      <button className="button" aria-disabled={busy} onClick={(click) => busy && click.preventDefault()}>
        {busy ? 'Sending…' : button}
      </button>
    </form>
  )
  return (
    <>
      <div role="status">
        {state.added.length > 0 &&
          (show ? (
            state.added.map((text, index) => (
              <div key={index} className="added">
                <p className="muted">You, just now</p>
                <Prose text={text} />
              </div>
            ))
          ) : (
            <p className="unseen">{replyTo ? 'Your reply was added.' : 'Your comment was added.'}</p>
          ))}
      </div>
      {replyTo ? (
        <details key={state.added.length}>
          <summary aria-label={label}>Reply</summary>
          {form}
        </details>
      ) : (
        form
      )}
    </>
  )
}
