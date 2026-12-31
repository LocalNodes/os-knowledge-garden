'use client'

import { useActionState, useEffect, useRef, useState, type ReactNode } from 'react'
import type { CreateOptions, Place, Visibility } from '@shared'
import { add, type Draft } from '@/app/actions'
import { audience, firstVisibility, joining, visibility as groupVisibility } from '@/lib/words'
import { useNewId } from './use-new-id'

export type NewKind = 'post' | 'topic' | 'event' | 'group'

interface Props {
  kind: NewKind
  options: CreateOptions
  /** What the form starts with: every field by name. */
  first: Record<string, string>
}

const BUTTONS = { post: 'Share post', topic: 'Add topic', event: 'Add event', group: 'Start group' }

export function NewForm({ kind, options, first }: Props) {
  const [draft, act, busy] = useActionState(add, { values: first, problem: null, tries: 0 } satisfies Draft as Draft)
  const id = useNewId(draft.values.id ?? '', draft.tries === 0)
  const form = useRef<HTMLFormElement>(null)
  useEffect(() => {
    if (draft.tries > 0) form.current?.querySelector<HTMLElement>('[aria-invalid="true"], [data-problem]')?.focus()
  }, [draft.tries])

  return (
    // A new form after each refusal: React empties a sent form, and this one holds what was typed.
    <form ref={form} key={draft.tries} action={act} className="form">
      <input type="hidden" name="kind" value={kind} />
      <input type="hidden" name="id" value={id} />
      {kind === 'group' ? <GroupFields options={options} draft={draft} /> : <PlacedFields kind={kind} options={options} draft={draft} />}
      {draft.problem && !(draft.problem.field in first) && (
        <p data-problem tabIndex={-1} className="notice notice-danger">
          {draft.problem.message}
        </p>
      )}
      <button className="button" aria-disabled={busy} onClick={(click) => busy && click.preventDefault()}>
        {busy ? 'Sending…' : BUTTONS[kind]}
      </button>
    </form>
  )
}

function PlacedFields({ kind, options: { places, topicTypes }, draft }: { kind: 'post' | 'topic' | 'event'; options: CreateOptions; draft: Draft }) {
  const { values } = draft
  const allowed = (place: Place): Visibility[] => place[`${kind}s`] ?? []
  const here = places.filter((place) => allowed(place).length > 0)
  const [chosen, setChosen] = useState(values.place ?? '')
  const place = here.find(({ group }) => (group?.id ?? '') === chosen) ?? here[0]
  return (
    <>
      {kind === 'post' && <Words draft={draft} name="text" label="What do you want to share?" rows={5} />}
      {kind === 'topic' && (
        <>
          <Line draft={draft} name="title" label="Title" />
          <Words draft={draft} name="body" label="What do you want to say?" rows={8} />
          <Choice draft={draft} name="typeId" label="Kind of topic" options={topicTypes.map(({ id, name }) => [id, name])} />
        </>
      )}
      {kind === 'event' && (
        <>
          <Line draft={draft} name="title" label="Name" />
          <Times draft={draft} />
          <Line draft={draft} name="location" label="Location (optional)" optional />
          <Words draft={draft} name="description" label="What will happen?" rows={6} />
        </>
      )}
      <Field draft={draft} name="place" label="Where to add it">
        {(field) => (
          <select {...field} defaultValue={place?.group?.id ?? ''} onChange={(event) => setChosen(event.target.value)}>
            {here.map(({ group }) => (
              <option key={group?.id ?? ''} value={group?.id ?? ''}>
                {group?.title ?? 'The whole community'}
              </option>
            ))}
          </select>
        )}
      </Field>
      {/* What may be picked depends on the place, so a new place brings new choices. */}
      <Choice
        key={place?.group?.id}
        draft={draft}
        name="visibility"
        label="Who can see it"
        options={(place ? allowed(place) : []).map((one) => [one, audience[one]])}
        first={firstVisibility(place ? allowed(place) : [], values.visibility)}
      />
    </>
  )
}

function GroupFields({ options: { group }, draft }: { options: CreateOptions; draft: Draft }) {
  if (!group) return null
  return (
    <>
      <Line draft={draft} name="title" label="Name" />
      <Words draft={draft} name="about" label="What is it for?" rows={5} />
      <Choice
        draft={draft}
        name="visibility"
        label="Who can see it"
        options={group.visibilities.map((one) => [one, groupVisibility[one]])}
        first={firstVisibility(group.visibilities, draft.values.visibility)}
      />
      <Choice draft={draft} name="join" label="How people join" options={group.joins.map((one) => [one, joining[one]])} />
    </>
  )
}

const DAY = 86_400_000

function Times({ draft }: { draft: Draft }) {
  const { values } = draft
  const [start, setStart] = useState(values.startDay ?? '')
  const [end, setEnd] = useState(values.endDay ?? '')
  /** Moving the start moves the end along, so the event keeps its length. */
  const moveStart = (day: string) => {
    const length = Date.parse(end) - Date.parse(start)
    if (day && length >= 0) setEnd(new Date(Date.parse(day) + Math.round(length / DAY) * DAY).toISOString().slice(0, 10))
    setStart(day)
  }
  const row = (name: 'start' | 'end', label: string, day: string, onDay: (day: string) => void) => (
    <Field draft={draft} name={`${name}Day`} label={label}>
      {(field) => (
        <span className="when">
          <input {...field} type="date" required value={day} onChange={(event) => onDay(event.target.value)} />
          <input className="time" type="time" name={`${name}Time`} aria-label={`${label} at`} defaultValue={values[`${name}Time`]} />
        </span>
      )}
    </Field>
  )
  return (
    <fieldset className="times">
      <legend className="unseen">When</legend>
      {row('start', 'Starts', start, moveStart)}
      {row('end', 'Ends', end, setEnd)}
      <label className="option">
        <input type="checkbox" name="allDay" defaultChecked={'allDay' in values} />
        All day
      </label>
    </fieldset>
  )
}

interface FieldProps {
  draft: Draft
  name: string
  label: string
}

interface Given {
  id: string
  name: string
  'aria-invalid': boolean
  'aria-describedby'?: string
}

function Field({ draft: { problem }, name, label, children }: FieldProps & { children: (field: Given) => ReactNode }) {
  const wrong = problem?.field === name
  return (
    <div className="field">
      <label htmlFor={name}>{label}</label>
      {children({ id: name, name, 'aria-invalid': wrong, 'aria-describedby': wrong ? `${name}-problem` : undefined })}
      {wrong && (
        <p id={`${name}-problem`} className="problem">
          {problem.message}
        </p>
      )}
    </div>
  )
}

const Line = ({ optional = false, ...props }: FieldProps & { optional?: boolean }) => (
  <Field {...props}>{(field) => <input {...field} type="text" maxLength={255} required={!optional} defaultValue={props.draft.values[props.name]} />}</Field>
)

const Words = ({ rows, ...props }: FieldProps & { rows: number }) => (
  <Field {...props}>{(field) => <textarea {...field} rows={rows} required defaultValue={props.draft.values[props.name]} />}</Field>
)

/** A few choices, all in sight. */
function Choice({ draft: { values, problem }, name, label, options, first }: FieldProps & { options: [value: string, label: string][]; first?: string }) {
  const chosen = first ?? options.find(([value]) => value === values[name])?.[0] ?? options[0]?.[0]
  return (
    <fieldset className="field">
      <legend>{label}</legend>
      {options.map(([value, words]) => (
        <label key={value} className="option">
          <input type="radio" name={name} value={value} defaultChecked={value === chosen} aria-invalid={problem?.field === name || undefined} />
          {words}
        </label>
      ))}
      {problem?.field === name && <p className="problem">{problem.message}</p>}
    </fieldset>
  )
}
