# International Support CRM

Laravel-based CRM for customer records, manually recorded payments, executive commissions, internal chat and sales reporting.

## Project status

Laravel 13 application scaffold is installed. CRM features are not implemented yet. The SOW is the scope baseline. Decisions marked as pending require client agreement.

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
| [API](docs/09-api.md) | Proposed routes and contracts |
| [Security](docs/10-security.md) | Protection of records and financial data |
| [Testing](docs/11-testing.md) | Test cases and acceptance checks |
| [Deployment](docs/12-deployment.md) | Staging, production and operations |
| [Roadmap](docs/13-roadmap.md) | Delivery milestones and open decisions |

## Getting started

1. Review the scope and pending decisions with the client.
2. Read AGENTS.md and the architecture, access control and financial workflow documents.
3. Install project dependencies with `composer install` and configure the local environment.
4. Implement vertical slices with tests before enabling production access.

### Development users

Run `php artisan db:seed` to create admin, manager and executive accounts at `admin@example.test`, `manager@example.test` and `executive@example.test`. For local development, each account's password is the same as its email address. The seeder is blocked in production and resets these accounts to those credentials each time it runs. Do not use these demo credentials in a deployed environment.

## Conventions

Use UTC for stored timestamps and the configured business time zone for reporting. Store monetary amounts in integer minor units with a currency code. Never store full card numbers or CVV. All routes and table names in this pack are proposed implementation contracts.
