# Database design

## Conventions

Use primary keys, foreign keys and UTC timestamps. Store currency as a three-letter code and amounts as integer minor units using the currency's exponent. Use decimal commission rates. Archive financial entities and retain history. Enforce uniqueness at the database level where possible.

## Core tables

| Table | Key fields and purpose |
|---|---|
| users | name, email unique, password hash, role, active, manager_id (at most one direct manager) |
| roles, permissions | Role and permission definitions with mapping tables if using a permission package |
| customers | name, email, phone, country, status, created_by |
| customer_addresses | customer_id, type, address fields, is_default |
| customer_assignments | customer_id, executive_id, assigned_by, started_at, ended_at, reason; multiple active executives may be assigned to one customer |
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
| chat_conversations | type, title, direct_key, created_by |
| chat_conversation_members | conversation_id, user_id, last_read_message_id, last_read_at, joined_at |
| chat_messages | conversation_id, sender_id, body, created_at |
| notifications | recipient, type, data, read_at |
| audit_logs | actor_id, action, entity_type, entity_id, safe before and after data |

## Constraints

- Unique conversation membership per user and conversation.
- Unique direct conversation key for the pair of participating users; group membership is managed by its creator.
- Remove chat messages older than one year through a daily scheduled retention command.
- Prevent duplicate active assignments for the same customer/executive pair through a locked transactional service; a customer may have multiple active executives.
- Automatically assign an executive-created customer to its creator. Admins or managers can change assignments later; managers may assign only their direct-report executives.
- Unique earning per completed transaction. Deduplicate transaction recording with an idempotency key and appropriate external reference uniqueness.
- Enforce positive payment amounts and valid currencies. Reject over-disputes and over-allocation.
- Maintain one default address per customer through a transaction.
- Index customer assignment, request status and dates, transaction payment date, earning executive and message conversation with ID.

## Relationships

Customers have many addresses, payment references, assignments and payment requests. A completed transaction has one earning. An earning may have adjustments and payout allocations. Conversations have members and messages.

## Open schema decisions

Confirm whether partial payments or multiple transactions per request are required. The initial workflow assumes one successful transaction per request. Choose retention and anonymization rules with the client.
