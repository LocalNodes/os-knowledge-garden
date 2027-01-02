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

`SafeTransaction::save()` locks the stored row (`SELECT … FOR UPDATE`) in the same database transaction as the save, and compares it with what this object was loaded with:

- Approvals this object added are added to the stored list.
- Status, hash and sent time are one thing. If nobody else changed them, this object's are saved. Otherwise the stored ones stay, except that a confirmed payment beats everything, and that a report of another send is saved as before unless the payment is confirmed.

`addSignature()` locks the row first, loads the payment again and adds the signature to that. It stores nothing when the payment's signed fields changed, or when it was sent or cancelled meanwhile.

No storage class, field or schema changes.

## Tests

In our distribution: `Drupal\Tests\localnodes_web3\Kernel\PaymentSavesTest`.
