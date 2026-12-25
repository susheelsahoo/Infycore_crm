# Security and data handling

## Authentication

Use Laravel authentication, secure password hashing, password reset tokens and login rate limits. Login and password reset requests are rate limited. Reset requests return the same confirmation for known and unknown email addresses. Password resets require at least 12 characters with mixed case and a number. Disable inactive accounts and invalidate sessions when access is revoked. Use HTTPS and secure session cookies in production.

## Authorization

Enforce policies on every record and private channel. Restrict managers to their teams and executives to assigned basic customer information. Test exports and direct object access independently.

Restrict Reverb origins to the deployed CRM host and use unique application credentials per environment. Chat subscriptions authorize the active account's private user channel; each broadcast targets only active current conversation members.

Only admins can create, view or update user accounts. User creation generates a random unshared credential and requests a password setup link. Role and active-status changes require a reason and are recorded with the actor and safe before/after values. Users are deactivated instead of deleted, and the last active admin cannot be demoted or deactivated.

## Payment data

Store only approved masked card metadata (brand and last four digits) and external provider references. Never collect or store full card numbers, CVV, PINs or banking passwords. Process payments through an authorized external terminal or provider. Confirm applicable compliance obligations with the client's payment provider.

## Application controls

Validate uploads by size and content type, store receipts and chat attachments outside public paths and serve them through authorized downloads. Escape user content, use parameterized queries and protect state-changing web requests with CSRF checks.

## Financial integrity

Use transactions, locks, unique constraints and idempotency keys. Preserve original records and create adjustments for disputes. Audit privileged changes with actor, timestamp and reason. Exclude secrets and sensitive payment data from logs.

## Operations

Keep secrets in environment configuration or a secret manager. Restrict database and service access. Patch dependencies, monitor errors and test backup restoration. Agree retention, access review and privacy requirements with the client.
