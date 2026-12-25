# Access control

## Permission matrix

| Action | Executive | Manager | Admin |
|---|---|---|---|
| View customers | Assigned basic fields | Team | All |
| Create customer | Yes | Yes | Yes |
| Edit customer | No | Team | All |
| Add customer address | Assigned customers | Team customers | All |
| Edit or remove customer address | No | Team customers | All |
| Archive customer | No | No | Yes |
| Assign executive | No | Team | All |
| Request payment | Assigned | Team | All |
| Approve and record payment | No | Team | All |
| Configure commission | No | Team | All |
| View earnings | Own | Team | All |
| Record payout | No | If authorized | Yes |
| Manage users and roles | No | No | Yes |
| View reports | Own | Team | All |
| Chat | Authorized conversations | Authorized conversations | Authorized conversations |

## Enforcement

Use Laravel policies and query scopes. Check permissions on every route, including AJAX, exports, receipt downloads and private broadcast channels. Hiding buttons is a usability measure and does not authorize a request.

## Assignment

Each user has at most one direct manager. Managers can access customers assigned to executives who report to them and unassigned customers created by those executives; admins have application-wide access. A customer may have multiple active executive assignments. An executive-created customer is automatically assigned to its creator. Managers may assign only their direct reports; admins may assign any executive. Record assignment history and preserve historical earnings when assignments change.

## Data minimization

Executives receive only approved basic customer fields and their own payment and earning information. Do not include addresses, masked payment references or commission configuration in executive customer responses unless explicitly approved.

## Tests

Test cross-team access, direct URL access, guessed record IDs, inactive accounts, permission changes and unauthorized channel subscriptions. Return 403 or 404 according to the application's consistent disclosure policy.
