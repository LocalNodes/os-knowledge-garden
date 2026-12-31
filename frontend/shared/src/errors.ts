export type ApiErrorKind =
  | 'signed-out'
  | 'not-allowed'
  | 'not-found'
  /** The state changed under the person, such as an event that filled up. */
  | 'conflict'
  /** The site could not be reached. */
  | 'offline'
  | 'unknown'

/** The only error the client throws. */
export class ApiError extends Error {
  readonly kind: ApiErrorKind

  constructor(kind: ApiErrorKind, message: string = kind) {
    super(message)
    this.name = 'ApiError'
    this.kind = kind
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
    default:
      return 'unknown'
  }
}
