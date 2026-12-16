Status: draft, not posted. Nothing is posted upstream without approval.

**Already reported upstream.** [#3589199 "Throw Drupal AI's quota, rate-limit and setup exceptions for the matching Gemini API errors"](https://git.drupalcode.org/project/gemini_provider/-/work_items/3589199) (opened 2026-10-27, open, no merge request on 2026-11-28) asks for this same mapping. Do not open a new issue. Post the comment below on #3589199 and attach `patches/gemini-provider-map-api-errors.patch` from our repository by that file name.

Before attaching, reroll it. Our patch applies to 1.x at d77b529, after our `gemini-provider-chat-with-tools-and-roles.patch`. Upstream 1.x has moved to 1.1.1 (e5fe65c). Since 1.1.0, `embeddings()` and the image and speech operations wrap every error as `catch (\Exception $e) { throw new AiResponseErrorException($e->getMessage()); }`, which conflicts with our embeddings hunk and drops the HTTP code. The reroll should map in those catch blocks too. In 1.1.1, `chat()` still calls `generateContent()` with no catch (line 411).

# drupal.org comment draft: Throw Drupal AI's quota, rate-limit and setup exceptions for the matching Gemini API errors (#3589199)

## Comment text

We need this too, and attach a patch that does it. Our chatbot shows a different message for "the daily quota is used up" and "try again in a minute", and the indexer backs off on a rate limit. Neither can work while every Gemini error arrives as the same exception class.

What the patch does, in `GeminiProvider`:

- A new `public static function mapClientException(\Gemini\Exceptions\ErrorException $e): \Exception`. It reads the error's code and status and returns the AI module's typed exception, with the original as the previous exception and the original message kept:
  - **429 or `RESOURCE_EXHAUSTED`**: `AiQuotaException` when the error clearly names a per-day limit, otherwise `AiRateLimitException`.
  - **401, 403, `UNAUTHENTICATED` or `PERMISSION_DENIED`**: `AiSetupFailureException`.
  - **400, `INVALID_ARGUMENT` or `FAILED_PRECONDITION`**: `AiBadRequestException`.
  - **500 and up, `UNAVAILABLE`, `INTERNAL` or `DEADLINE_EXCEEDED`**: `AiRequestErrorException`.
  - **Any other code**: the original exception.
- `chat()` (streamed and not streamed) and `embeddings()` catch `\Gemini\Exceptions\ErrorException` and throw the mapped exception.

**Per-day against per-minute.** Gemini answers 429 `RESOURCE_EXHAUSTED` with the same "You exceeded your current quota" text for a per-minute limit and for a per-day limit. Only a per-day limit means waiting until the quota resets (midnight Pacific time). The patch reads the `google.rpc.QuotaFailure` entries in the error details: a `quotaId` containing `PerDay` (for example `GenerateRequestsPerDayPerProjectPerModel-FreeTier`) is a quota, and `PerMinute` is a rate limit. With no details, it looks for "per day" in the message. Anything not clearly per-day is a rate limit. A `RetryInfo` delay alone decides nothing, because per-day errors carry one too. pydantic-ai made the same split for Gemini in [pydantic/pydantic-ai#12422](https://github.com/pydantic/pydantic-ai/pull/12422).

**How long to wait.** When the details include `google.rpc.RetryInfo` with a `retryDelay` such as `"37s"`, the seconds are rounded up and added to the message as ` retry_after=37`. A caller that only sees the exception can then honour the delay.

**One point to review.** The client library keeps the full error, details included, in a protected `contents` property, but only exposes code, message and status. The patch reads `contents` by reflection, inside a `try` that falls back to the message if the property is renamed or not set. A public getter in google-gemini-php/client would be cleaner. We can open that issue there if you agree.

This covers the issue's proposed resolution with three differences:

- We map 503 `UNAVAILABLE` to `AiRequestErrorException`, as an outage. The issue suggests `AiRateLimitException`. We are happy to follow the issue if that reads better for callers.
- We also map 400 to `AiBadRequestException`.
- **A gap in our patch.** google-gemini-php/client only turns a 4xx answer into `ErrorException`. For a 5xx, Guzzle throws first and the client wraps that in a `TransporterException`, which this patch does not catch, so the 5xx branch of `mapClientException()` is only reached when a 5xx does come as `ErrorException`. A 5xx today reaches callers through the AI module's provider proxy as `AiRequestErrorException`. A full fix would also catch `TransporterException` and read the status from the wrapped response.

Our Kernel tests run against a fake HTTP client and live outside this module. They cover:

- a batch embedding call that hits a per-minute 429 throws `AiRateLimitException`, and one that hits a per-day 429 throws `AiQuotaException`, using `QuotaFailure` details;
- a real 429 from a single embedding call, and a 503, each reach the indexer's back-off as a typed error rather than being skipped.

We have no test yet for 401, for 400, or for the `RetryInfo` delay.

### Remaining tasks

- Reroll on 1.1.1, and decide whether the image and speech operations get the same mapping.
- Choose the 503 mapping.
- Review and commit.

### API changes

`chat()` and `embeddings()` throw the AI module's typed exceptions for Gemini API errors. All of them implement `AiExceptionInterface`.
