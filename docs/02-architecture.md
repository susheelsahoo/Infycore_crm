# Architecture

## Approach

Use a Laravel modular monolith with a single MySQL database. Keep module boundaries explicit while deploying one application. Pin supported dependency versions during setup and commit lockfiles.

## Module status

| Module | Responsibility |
|---|---|
| Identity | Implemented: authentication, password reset, users, roles and team membership |
| Customers | Implemented: profiles, addresses, assignments and masked references |
| Payments | Planned: payment requests, recording, status history and disputes |
| Commissions | Planned: settings, earnings, adjustments and payout allocation |
| Messaging | Implemented: conversations, membership, messages, attachments and read state |
| Reporting | Partial: customer dashboard aggregates; financial reports and exports are planned |
| Audit | Partial: customer and user activity audit records; expand coverage with financial workflows |

## Request flow

Routes call controllers, which validate input and invoke application services. Services enforce workflow rules and use policies for access checks. Models persist records through Eloquent. Queue notifications and broadcasts after the database transaction commits.

## Financial consistency

When the planned financial workflows are implemented, complete a payment and create its earning in one transaction. Lock the payment row during transition and use a unique payment-to-earning constraint. Record the rate and executive used at completion. Allocate payouts within a transaction with locks on eligible earning balances.

## Frontend

Use Blade for pages, Bootstrap and project CSS for responsive components, and JavaScript for targeted interactions. Customer activity charts currently use CSS. Laravel Echo connects to Reverb for authorized chat events. Use Redis for queues or shared cache when required by hosting and load.

## Structure

The application currently uses standard Laravel locations for controllers, requests, services, models and policies. Keep this structure while it remains clear; add module directories only when the financial workflows make the boundaries useful. Keep shared money and authorization helpers small.

## Operational concerns

Run queue workers and Reverb under a process supervisor. Keep scheduled tasks in Laravel's scheduler. Start with indexed queries and measure before adding aggregate tables or infrastructure.
