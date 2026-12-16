---
created: 2026-11-11
title: "Logs: search words can still reach a log through a hand-made address or a malformed escape"
area: launch
source: "22.2 search-path logs (merged effdf6ca) and @uri fix (fix/log-uri-placeholder); public code sync publish check; orchestrator ruled both out of pilot scope 2026-11-11 15:47"
---

Launch-gate todo. The access log, Apache's error log and watchdog cut a search page's words when the address is in its plain form: `[/index.php][/language]/search/<kind>/<words>` becomes `/search/<kind>/-`. Two cases still keep the words. No form builds either of them. Only the person typing their own words by hand into an address can make one.

1. **An address that is not in its plain form.** Examples are `/x/../search/all/<words>` (dot segments) and `/search/all%2F<words>/extra` (an encoded slash that joins the kind and the words into one segment). The rule matches the address as sent, not as Drupal resolves it. The rule could normalise dot segments and decode before it matches, in `docker/apache-access-log.sh` (Apache `SetEnvIfExpr`) and in `DbLogWithoutQuery::withoutSearchWords()`. Prove each case with a red test in `apache-access-log.test.sh` and `DbLogWithoutQueryTest`. The earlier known case `/search%2fall/<words>` belongs here too (Apache 404s it before Drupal runs).
2. **A malformed escape** such as `/search/all/<words>/%ZZ`. Apache refuses it with a 400 and prints the address in its own error message (`%M` in `ErrorLogFormat`). Dropping `%M` would leave the error log with no message at all, so that is not the fix. Possible directions are a `LogLevel` change for core's request-parsing messages, or a piped error log that cuts the search part. Decide when the logs leave the server, or at launch, whichever comes first.

Until then, the honest wording is the one in use: the logs leave out the query string, the words of a search address, and the Referer.

3. **Free exception text** (Codex, INFO, on the `@uri` fix). Exception messages are not cleaned. Core's `ControllerResolver` puts the request path into the message of an invalid-controller exception, and that message is stored as `@message`. It takes a broken controller definition to happen. Decide whether `@message` gets the search-path cut too.
