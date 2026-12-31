'use client'

export default function Problem() {
  return (
    <main>
      <h1>We couldn&apos;t load this page</h1>
      <p>The community site didn&apos;t answer the way it should. Nothing you did was lost.</p>
      <p>
        <button className="button" onClick={() => location.reload()}>
          Try again
        </button>
      </p>
    </main>
  )
}
