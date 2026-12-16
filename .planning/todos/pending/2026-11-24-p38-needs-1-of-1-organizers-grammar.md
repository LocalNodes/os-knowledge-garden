# 'Needs 1 of 1 organizers to approve a payment' reads badly (LOW)

From phase 38 (D-18). The fund card's k-of-n line in `TreasuryViewBuilder` is true but plural for one approver, and many tests pin it, so phase 38 left it. Next step: a singular form through formatPlural, with the pins updated, worded for approvers once the separate approver role exists (D-20).
