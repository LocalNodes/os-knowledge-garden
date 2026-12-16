---
created: 2026-11-26
title: Make gas_sponsor an optional integration of safe_governance
area: safe_governance (info file, every use of the fee-covering service, tests)
source: owner, 11-26 night, relayed by the laptop lead: he said safe_governance depends on gas sponsor, but it seems to him that perhaps a more sensible default is not requiring a gas_sponsor while allowing the ability to enable one.
severity: design change, not a defect
gate: none; NOT on the pilot path and in no cut tonight. Our distribution keeps both on wherever funds are on.
---

No hard requirement in the module's info file. With gas_sponsor absent, the person who sends pays the network fee from their own wallet; with it present, behaviour as today. A reader's sizing (call sites that assume the service exists, what the tests need) goes to the laptop lead so he can tell the owner what it costs.

Also ruled by the owner in the same message: he called a fund needing Decisions a sensible default and said he is ok with it, he guesses, at least for now; the fund-needs-decisions lock stays as built.
