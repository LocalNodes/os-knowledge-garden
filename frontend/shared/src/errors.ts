export type ApiErrorKind =
  | 'signed-out'
  | 'not-allowed'
  | 'not-found'
  /** The state changed under the person, such as an event that filled up. */
  | 'conflict'
  /** The site refused a value. `field` names it, and `message` may be a sentence to show. */
  | 'invalid'
  /** The site could not be reached. */
  | 'offline'
  | 'unknown'

/** The only error the client throws. */
export class ApiError extends Error {
  readonly kind: ApiErrorKind
  readonly field: string | null
  /** The site's own short word for why, such as 'closed'. Only some endpoints give one. */
  readonly reason: string | null

  constructor(kind: ApiErrorKind, message: string = kind, field: string | null = null, reason: string | null = null) {
    super(message)
    this.name = 'ApiError'
    this.kind = kind
    this.field = field
    this.reason = reason
  }
}

export function kindFromStatus(status: number): ApiErrorKind {
  switch (status) {
    case 401:
      return 'signed-out'
    case 403:
      return 'not-allowed'
    case 404:
      return 'not-found'
    case 409:
      return 'conflict'
    case 422:
      return 'invalid'
    default:
      return 'unknown'
  }
}
