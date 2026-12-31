Status: draft, not posted. Nothing is posted upstream without approval. The module is ours, so the fix can go into its next release; drop the patch then.

Our patch applies to 1.0.0-alpha14, after `safe-smart-accounts-ask-wallet-for-network.patch`.

# drupal.org issue draft: A sent payment looks stuck: the page promises a minute, but the final confirmation takes about 13

## Problem

After "Send payment" the panel says "This usually takes less than a minute." The payment is mined within seconds, but the site records it only once its block is at or below the network's safe block (`SafeHeadCheck`). On Ethereum Sepolia that is about 12 to 13 minutes. The page checks for one minute, then says "Waiting for the public record to confirm this." A person can think the payment failed and look for a way to send it again.

## Proposed resolution

- The confirmation step says "This can take about 15 minutes."
- Once a send has a transaction id and isn't final, the panel and the payment's page say: "Sent, waiting for final confirmation. This can take about 15 minutes. We'll check again when you open this page."
- A payment sent by the community says so at once. The page still checks for a minute after that, and shows "Payment sent." if the record confirms it.
- Without a transaction id nothing says "Sent". The panel says "This can take a few minutes." and the payment's page keeps "Waiting for the public record to confirm this."
- If a later check reports a failure, the "Sent" line goes when the error shows.

When a payment counts as sent, who may send it and when the button is hidden don't change. The `transaction_manager` and `flow` libraries get a new version, so a returning browser doesn't keep the old script.

The same panel is used to create an account and to change approval settings, so they show the new words too.

## Tests

`tests/js/transaction-manager.test.mjs`, `tests/js/flow-panel.test.mjs`, `PaymentViewTest`, `SafeUiRenderTest`.

## Remaining tasks

- `safe_governance_group` has its own copy of the old words, on the voting setup and on a payment carried out by a vote.
