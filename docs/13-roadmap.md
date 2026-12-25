# Delivery roadmap

## Estimate

The initial estimate is 30–40 working days for one experienced Laravel developer. It assumes basic real-time chat, manual payments and a responsive web application. Final dates depend on scope approval, hosting access and client feedback.

| Workstream | Working days |
|---|---:|
| Setup and authentication | 3–4 |
| Roles and permissions | 2–3 |
| Customer management | 4–5 |
| Dashboard and graphs | 3–4 |
| Payment workflow | 5–6 |
| Commission and payouts | 3–4 |
| Real-time chat | 4–6 |
| Reports and exports | 2–3 |
| Testing and deployment | 4–5 |
| Total | 30–40 |

## Milestones

| Milestone | Status | Current scope |
|---|---|---|
| Foundation | Implemented | Laravel app, authentication, password reset, active-user checks, role and team access, and admin user management. |
| Customer workflow | Implemented | Customer directory, create/update/archive, team assignments, addresses, masked payment references and role-scoped detail pages. |
| Financial workflow | Planned | Payment requests, recording, completion, disputes, commissions and payouts are not implemented. |
| Visibility | Partial | Role-scoped customer dashboard metrics and customer activity are implemented. Financial reports, exports and payout history are not implemented. |
| Communication | Implemented | Direct and group chat, attachments, unread/read state, group leave and conversation deletion. |
| Release | Not started | Automated acceptance coverage, deployment setup and client handover remain. |

## Client inputs

Before starting the financial workflow, confirm currency and time-zone rules, commission policy and manager payout authority. Production release also needs hosting access, representative test data and client acceptance.

## Change control

Record requested changes with their impact on effort, cost and schedule. Obtain approval before expanding the release scope. Gateway integration, automated payouts, mobile apps and customer portals require separate estimates.
