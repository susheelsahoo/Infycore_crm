# Routes and API status

The application currently exposes authenticated Laravel web routes for Blade pages and targeted AJAX requests. There is no versioned public JSON API. Route authorization is enforced with middleware, policies or authorized Form Requests.

## Implemented routes

| Method and path | Purpose |
|---|---|
| GET/POST `/login` | Sign in |
| GET/POST `/forgot-password` | Request password reset |
| GET `/reset-password/{token}` | Show password reset form |
| POST `/reset-password` | Save a new password |
| GET `/dashboard` | Role-scoped dashboard |
| GET/POST `/customers` | List and create customers |
| GET `/customers/{customer}` | View an authorized customer |
| POST `/customers/{customer}/addresses` | Add an address for an accessible customer |
| GET `/customers/{customer}/edit` | Open customer editing form for an authorized admin or manager |
| PUT `/customers/{customer}` | Update customer details |
| POST `/customers/{customer}/archive` | Archive an authorized customer |
| POST `/customers/{customer}/restore` | Restore an authorized customer |
| GET `/users` | List users (admin only) |
| GET `/users/create`, POST `/users` | Create users (admin only) |
| GET `/users/{user}/edit`, PUT `/users/{user}` | Update users (admin only) |
| POST `/users/{user}/password-setup-link` | Issue a password setup link (admin only) |
| GET `/chat` | List conversations |
| POST `/chat/conversations` | Create a direct or group conversation |
| GET `/chat/conversations/{conversation}` | View an authorized conversation |
| DELETE `/chat/conversations/{conversation}` | Delete a direct conversation or a group as its creator |
| DELETE `/chat/conversations/{conversation}/leave` | Leave a group conversation |
| POST `/chat/conversations/{conversation}/messages` | Send a message and optional attachments |
| GET `/chat/conversations/{conversation}/messages/{message}/attachments/{attachment}` | Download an authorized attachment |
| POST `/chat/conversations/{conversation}/read` | Update read position |
| POST `/chat/conversations/{conversation}/members` | Add a group member when authorized |
| DELETE `/chat/conversations/{conversation}/members/{member}` | Remove a group member when authorized |
| GET `/profile` | View the current user's profile |
| POST `/logout` | Sign out |

## Planned API surface

Payment requests, financial reporting, commissions, payouts and exports do not have routes yet. Add those routes when their workflows and authorization rules are approved and implemented. Add versioned external API routes only if external clients are approved.

## Conventions

Use CSRF protection for web forms and AJAX. Validate input with Form Requests, authorize every record, paginate lists, and return consistent validation errors. Use 422 for validation errors, 403 for forbidden actions and 409 for conflicting workflow states. Financial writes need an idempotency mechanism when that module is implemented.
