# Manual payments

## Workflow

1. Executive selects an assigned customer and submits amount, currency and service reason.
2. Request enters Pending.
3. Authorized manager or admin approves or rejects the request.
4. Staff process payment using an authorized external method.
5. Manager or admin records the payment reference, method, date and optional receipt. Status becomes Paid.
6. An authorized user verifies the payment and marks it Complete.
7. Completion creates the executive earning once and updates reporting.

## Status transitions

| From | To | Condition |
|---|---|---|
| Pending | Approved | Authorized reviewer approves |
| Pending | Rejected | Reason recorded |
| Approved | Paid | External payment received and recorded |
| Approved | Failed | Failed attempt recorded |
| Failed | Approved | Authorized retry |
| Paid | Complete | Verification succeeds |
| Paid or Complete | Chargeback | Dispute recorded with amount and reason |

## Validation

Require a positive amount, supported currency, assigned customer and service description. Restrict changes to approved amounts. Require a payment date and external reference or documented exception when recording a payment. Store receipts privately.

## Chargebacks

Record the disputed amount separately from the original payment. Total disputes cannot exceed the recorded amount. Preserve the original transaction and show gross sales, chargebacks and net sales separately. Partial disputes retain the undisputed balance. Confirm how resolved disputes and refunds should be handled before implementation.

## Concurrency and audit

Use idempotency keys, row locks and database transactions for recording and completion. Store actor, timestamp, previous status and reason. Prevent duplicate references within the agreed payment-method scope. Do not charge cards from the CRM.
