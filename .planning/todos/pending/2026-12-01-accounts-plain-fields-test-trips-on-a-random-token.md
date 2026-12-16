priority: P3 | cluster: tests

# Accounts tests: testPlainFieldsAndCopy fails now and then because the form's random token contains a banned word

Seen 2026-12-01 on the accounts release branch: SafeTransactionFormTest::testPlainFieldsAndCopy failed once because the form's random token contained "Gas"; the rerun passed. Fix: strip form tokens and build ids from the page text before the word check.
