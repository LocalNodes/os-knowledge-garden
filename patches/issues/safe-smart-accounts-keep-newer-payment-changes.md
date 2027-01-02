Status: draft, not posted. Nothing is posted upstream without approval. The module is ours, so the fix can go into its next release; drop the patch then.

Our patch applies to 1.0.0-alpha14, after the three other `safe-smart-accounts-*` patches.

# drupal.org issue draft: Two things that happen to a payment at once can undo each other

## Problem

Approving, reporting a send and checking a receipt each load the payment, ask the chain, which takes a second or more, and then save the whole payment. Nothing locks it or looks at what was stored meanwhile. When two of them overlap, the later save puts back what the earlier one changed:

- Two approvers approve in the same moment: both are told it worked, and one approval is gone.
- An approval overlaps a send report: the transaction hash or the "executed" status is gone, and a payment that was sent looks ready to send again. (A second send can't pay twice, because the Safe uses a nonce once. It costs a network fee.)
- A send report overlaps an approval: the approval is gone.

Found by reading the code, not seen on a site.

## Every place that saves an existing payment

| Place | Changes |
|---|---|
| `SafeTransactionService::addSignature()` | approvals, `draft` to `pending` |
| `ReceiptStatusUpdater::applyExecution()` | hash, status, sent time |
| `_group_treasury_*()` in `group_treasury.module` and `MembershipRunner::discard()` in `safe_governance` | status `cancelled` |
| the payment's edit form | whatever the administrator edits |

All of them call `SafeTransaction::save()`. All others create new payments.

## Proposed resolution

Approvals are written in one place, `addSignature()`, and every other save leaves them as they are stored.

- `addSignature()` locks the stored row (`SELECT … FOR UPDATE`), takes over the approvals, status, hash and sent time from it, and adds the signature to that, in one database transaction. It reads the locked row, not the entity cache. It stores nothing when what was signed (the fund or the payment) is no longer the same, or when the payment was sent or cancelled meanwhile.
- `SafeTransaction::save()` locks the row too. When approvals were stored since this object was loaded, it keeps them. It refuses to save when this object also changed the approvals, or what they are for.

Everything else is saved as today: of two send reports or receipt checks, the later one holds, and so does a cancel. So no caller has to learn that a change of status was not kept.

No storage class, field or schema changes.

## Tests

In our distribution: `PaymentSavesTest` (kernel) for what is kept, and `PaymentSavesLockTest` (functional, on MariaDB) for two database connections that wait for each other.
