---
created: 2026-11-24
area: gas_sponsor client, SelfHostedRelayer::request() and SponsorStatus
source: phase 45 Codex confirm read of the PHP rounds (MEDIUM; the laptop lead's rule made it a todo because the fix is not a few lines in the same reader)
---
# A created-funds list sent as a JSON object is read as a list

`SelfHostedRelayer.php:561` decodes every answer with `json_decode(..., TRUE)`. After that decode, `createdFunds: {}` becomes `[]`, and an object with consecutive numeric keys becomes a PHP list. Both pass `array_is_list()`, so wire data in the wrong shape stays readable.

**Fix.** Keep the JSON array-versus-object distinction for this key. One way is to decode the status answer without `TRUE` and check that the key is an array. Add HTTP-level cases for `{}` and for a numeric-keyed object. The decode is shared by every route, so this touches the client's request path, not only the status reader.
