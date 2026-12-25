# Infycore Solutions CRM

Laravel-based CRM for customer records, manually recorded payments, executive commissions, internal chat and sales reporting.

## Project status

Infycore Solutions CRM is an active Laravel 13 application. Implemented areas include authentication and password reset, role-based user management, customer records and assignments, masked payment references, customer addresses, customer dashboards and internal chat with attachments and read states. Payment processing, commissions, payouts, financial reports and exports are not implemented yet. See [the delivery roadmap](docs/13-roadmap.md) for the current status and [the scope](docs/01-scope.md) for product boundaries.

## Documentation

| File | Purpose |
|---|---|
| [AGENTS.md](AGENTS.md) | Instructions for coding agents |
| [Scope](docs/01-scope.md) | Features, assumptions and exclusions |
| [Architecture](docs/02-architecture.md) | Module boundaries and implementation approach |
| [Database](docs/03-database.md) | Tables, relationships and constraints |
| [Access control](docs/04-access-control.md) | Roles, permissions and record visibility |
| [Payments](docs/05-payments.md) | Manual payment workflow and chargebacks |
| [Commissions](docs/06-commissions.md) | Earning calculation and payouts |
| [Chat](docs/07-chat.md) | Real-time messaging and notifications |
| [Reports](docs/08-reports.md) | Dashboard metrics and exports |
| [Routes and API](docs/09-api.md) | Implemented web routes and planned API surface |
| [Security](docs/10-security.md) | Protection of records and financial data |
| [Testing](docs/11-testing.md) | Test cases and acceptance checks |
| [Deployment](docs/12-deployment.md) | Staging, production and operations |
| [Server setup](docs/15-server-setup.md) | Production setup for `crminfycore.in` |
| [Roadmap](docs/13-roadmap.md) | Delivery milestones and open decisions |

## Getting started

1. Read AGENTS.md and the access-control and security documents before changing behavior.
2. Install PHP and frontend dependencies with `composer install` and `npm install`.
3. Configure `.env`, prepare the database, and run `php artisan migrate`.
4. Build frontend assets with `npm run build`; run `php artisan test` before release.

### Development users

Run `php artisan db:seed` to create admin, manager and executive accounts using the `@crminfycore.in` domain. For local development, each account's password is the same as its email address. The seeder is blocked in production and resets these accounts to those credentials each time it runs. Do not use these demo credentials in a deployed environment.

## Conventions

Use UTC for stored timestamps and the configured business time zone for reporting. Store monetary amounts in integer minor units with a currency code. Never store full card numbers or CVV. Documents mark unfinished workflows as planned; current web routes and implementation status are described in the API and roadmap documents.
