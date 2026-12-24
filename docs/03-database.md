# Database design

## Conventions

Use primary keys, foreign keys and UTC timestamps. Store currency as a three-letter code and amounts as integer minor units using the currency's exponent. Use decimal commission rates. Archive financial entities and retain history. Enforce uniqueness at the database level where possible.

## Core tables

| Table | Key fields and purpose |
|---|---|
| users | name, email unique, password hash, role, active, manager_id |
| roles, permissions | Role and permission definitions with mapping tables if using a permission package |
| customers | name, email, phone, country, status, created_by |
| customer_addresses | customer_id, type, address fields, is_default |
| customer_assignments | customer_id, executive_id, assigned_by, started_at, ended_at |
| customer_payment_methods | customer_id, type, brand, last_four, provider_reference |
| customer_commission_settings | customer_id, type, rate, fixed_minor, currency, effective_at, updated_by |
| payment_requests | customer_id, executive_id, amount_minor, currency, reason, status |
| payment_transactions | request_id, amount_minor, currency, method, external_reference, paid_at, recorded_by |
| payment_status_histories | request_id, from_status, to_status, actor_id, reason |
| payment_disputes | transaction_id, amount_minor, reason, recorded_by, recorded_at |
| executive_earnings | transaction_id unique, executive_id, rate_snapshot, type_snapshot, amount_minor, currency |
| commission_adjustments | earning_id, amount_minor signed, reason, dispute_id, actor_id |
| commission_payouts | executive_id, amount_minor, currency, paid_at, reference, recorded_by |
| commission_payout_items | payout_id, earning_id, amount_minor allocated |
| chat_conversations | type, title, created_by |
| conversation_members | conversation_id, user_id, last_read_message_id |
| chat_messages | conversation_id, sender_id, body, created_at |
| notifications | recipient, type, data, read_at |
| audit_logs | actor_id, action, entity_type, entity_id, safe before and after data |

## Constraints

- Unique conversation membership per user and conversation.
- One active customer assignment per customer under the proposed single-executive model.
- Unique earning per completed transaction. Deduplicate transaction recording with an idempotency key and appropriate external reference uniqueness.
- Enforce positive payment amounts and valid currencies. Reject over-disputes and over-allocation.
- Maintain one default address per customer through a transaction.
- Index customer assignment, request status and dates, transaction payment date, earning executive and message conversation with ID.

## Relationships

Customers have many addresses, payment references, assignments and payment requests. A completed transaction has one earning. An earning may have adjustments and payout allocations. Conversations have members and messages.

## Open schema decisions

Confirm whether partial payments or multiple transactions per request are required. The initial workflow assumes one successful transaction per request. Choose retention and anonymization rules with the client.
