# Architecture

## Approach

Use a Laravel modular monolith with a single MySQL database. Keep module boundaries explicit while deploying one application. Pin supported dependency versions during setup and commit lockfiles.

## Modules

| Module | Responsibility |
|---|---|
| Identity | Authentication, users, roles, team membership |
| Customers | Customer profiles, addresses, assignments, masked references |
| Payments | Requests, approval, manual transactions, status history, disputes |
| Commissions | Settings, earnings, adjustments, payout allocation |
| Messaging | Conversations, membership, messages, read state |
| Reporting | Scoped aggregates, dashboard queries and exports |
| Audit | Append-only activity records and notification events |

## Request flow

Routes call controllers, which validate input and invoke application services. Services enforce workflow rules and use policies for access checks. Models persist records through Eloquent. Queue notifications and broadcasts after the database transaction commits.

## Financial consistency

Complete a payment and create its earning in one transaction. Lock the payment row during transition and use a unique payment-to-earning constraint. Record the rate and executive used at completion. Allocate payouts within a transaction with locks on eligible earning balances.

## Frontend

Use Blade for pages, Bootstrap for responsive components and AJAX for targeted interactions. Use Chart.js for graphs. Laravel Echo connects to Reverb for authorized chat events. Use Redis for queues or shared cache when required by hosting and load.

## Structure

A possible layout is app/Modules/Customers, Payments, Commissions, Messaging and Reporting, with each module containing its services, models and policies. Use standard Laravel locations where they simplify maintenance. Keep shared money and authorization helpers small.

## Operational concerns

Run queue workers and Reverb under a process supervisor. Keep scheduled tasks in Laravel's scheduler. Start with indexed queries and measure before adding aggregate tables or infrastructure.
