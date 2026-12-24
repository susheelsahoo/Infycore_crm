# Project scope

## Objective

Deliver a responsive staff CRM for an international support business. Staff manage customers, record externally processed payments, track executive earnings and communicate internally.

## Release features

- Authentication, password reset, active accounts and three roles.
- Customer directory with multiple addresses and masked payment references.
- Executive assignment and assignment history.
- Manual payment requests, review, recording, completion and chargeback tracking.
- Per-customer fixed or percentage commissions, earning history and manual payout records.
- Role-scoped dashboards, period comparisons and CSV/Excel exports.
- Real-time internal direct and group chat, unread indicators and in-app notifications.
- Audit history, deployment guidance and role-based user documentation.

## Roles

Admin has application-wide access. Managers manage authorized team records and approve or record payments. Executives create customers, view basic information for assigned customers, request payments and view their own earnings.

## Boundaries

Payment processing happens outside the CRM. No gateway charging, card vault, automated payroll, native mobile app or customer portal is included. English is the proposed initial interface language. Additional integrations and translations require scope review.

## Decisions to confirm

- Define team membership and whether a customer can have more than one active executive.
- Confirm whether fixed commission applies per payment or per customer engagement. The proposed default is per completed payment.
- Confirm manager authority for commission settings and payouts.
- Confirm reporting time zone, supported currencies and any consolidated exchange-rate policy.
- Confirm group chat membership, retention and hosting capacity for WebSockets.
- Agree project price, milestones, support period and acceptance window.

## Acceptance

The client can complete the customer-to-payment-to-commission workflow using the correct roles, view accurate reports and exchange authorized real-time messages. Acceptance uses the scenarios in 11-testing.md.
