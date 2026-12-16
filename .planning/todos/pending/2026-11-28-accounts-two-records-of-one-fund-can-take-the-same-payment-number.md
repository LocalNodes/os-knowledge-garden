priority: P2 | cluster: money
created: 2026-11-28
title: Two account records of one fund can give two new payments the same number
area: safe_smart_accounts 1.0.0-alpha12, SafeTransactionService::getNextNonce() and localNextNonce(); SameFund::ids(); GroupFundSendAccess::fundRecords()
source: the read-only architecture pass over the money modules (28 November), from reading only, not run; unverified.

How it would happen: a personal record and a group's record name the same fund (or the fund is unlinked and linked again). Two people propose at the same time: the lock is taken per record and the local next number looks only at its own record, so both payments get one number. Only one can run; the other ends replaced, or its send fails and costs a fee. Two proposals at nearly the same moment: unlikely on a pilot.
Fix proposed: one fund identity (SameFund, chain and address) for the lock and for the pending numbers across every record of the fund; the access rule uses the same identity. Test: two records, two proposals, two numbers.
