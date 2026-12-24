# Testing and acceptance

## Automated tests

Use PHPUnit or Pest with an isolated test database. Cover services, policies, request validation, state transitions and reporting calculations. Use factories for users, teams, customers and transactions.

## Access tests

- Executive can create a customer and view assigned basic fields.
- Executive cannot edit or archive a customer or access another executive's records.
- Manager cannot access another team's records.
- Admin can manage users and permissions.
- Exports, receipts and chat channels enforce the same access rules.

## Payment tests

- Pending requests can be approved or rejected by authorized staff.
- Invalid transitions and duplicate external records are rejected.
- Paid can become Complete only after verification.
- Repeated completion produces one earning.
- Full and partial chargebacks retain original records and update net sales.

## Commission tests

- USD 1,000 at 10% produces USD 100.
- Fixed USD 50 produces one USD 50 earning.
- Rate changes do not alter historical earnings.
- Reassignment does not transfer past earnings.
- Partial payouts reduce available balance and overpayments are blocked.
- Paid earnings with disputes retain payout history and flag adjustments.

## Chat and reporting tests

- Authorized users send and receive messages in real time.
- Nonmembers cannot read or subscribe to a conversation.
- Unread counts update after reading.
- Period boundaries, currencies and chargebacks match known report fixtures.
- CSV and Excel exports respect filters and permissions.

## Client acceptance

On staging, demonstrate customer creation, payment approval, completion, commission calculation, payout recording, chargeback handling and chat. Record issues against agreed scope and retest fixes. Obtain client sign-off before production release.
