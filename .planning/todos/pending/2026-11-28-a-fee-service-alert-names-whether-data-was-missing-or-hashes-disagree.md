# A fee service alert says which it is: data that could not be read, or a proposal whose own hashes disagree with its transactions

Rating: MEDIUM at most, the fee service lane's own rating, from reading. For after the current fee service branch.

1. When the hub's proposal carries its own stored hash for each transaction and for the whole set, compare those with the hashes the service computes. A disagreement is an alert reason of its own, because the proposal page then shows a hash that is not the hash of the transactions it lists. The answer still comes only from the hashes the service computes.
2. Keep "data incomplete" (the hub does not answer, a proposal or plugin cannot be read) apart from "does not match" (the hashes or the whole question differ) in the reason codes of the events, so the organizers' alert can say which one it is.

Source of the idea: an open-source monitor read during the prior-art search. Its name stays out of commit text.
