'use client'

import { Screen } from '@/ui/screen'

export default function Problem() {
  return (
    <Screen
      stage={
        <>
          <title>We couldn&apos;t load this page</title>
          <h1>We couldn&apos;t load this page</h1>
        </>
      }
    >
      <p>The community site didn&apos;t answer the way it should. Nothing you did was lost.</p>
      <p>
        <button className="button" onClick={() => location.reload()}>
          Try again
        </button>
      </p>
    </Screen>
  )
}
