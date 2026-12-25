# Testing and acceptance

## Automated tests

Use PHPUnit or Pest with an isolated test database. The current suite contains one root-route feature check; it does not yet cover CRM policies, requests, chat, customer workflows or financial behavior. Add focused coverage as each workflow is implemented. Use factories for users, teams and customers.

## Access tests

- Executive can create a customer and view assigned basic fields.
- Executive cannot edit or archive a customer or access another executive's records.
- Manager cannot access another team's records.
- Admin can manage users and permissions.
- Exports, receipts and chat channels enforce the same access rules.

## Planned payment tests

- Pending requests can be approved or rejected by authorized staff.
- Invalid transitions and duplicate external records are rejected.
- Paid can become Complete only after verification.
- Repeated completion produces one earning.
- Full and partial chargebacks retain original records and update net sales.

## Planned commission tests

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

On staging, demonstrate the implemented authentication, user, customer, dashboard and chat workflows. Payment, commission, payout and financial report acceptance remains pending until those modules are built. Record issues against agreed scope and retest fixes. Obtain client sign-off before production release.
