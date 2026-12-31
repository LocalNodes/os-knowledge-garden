import type { ReactNode } from 'react'

/** A page: the deep teal stage first, or at the left on a wide screen, then its content on white. */
export function Screen({ stage, children }: { stage: ReactNode; children?: ReactNode }) {
  return (
    <main className="screen">
      <div className="stage">
        <div className="stage-inner">{stage}</div>
      </div>
      <div className="content">{children}</div>
    </main>
  )
}
