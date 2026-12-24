# Development instructions

## Context

Build the CRM described in README.md and docs/. Read the relevant module specification before changing code. Resolve pending business decisions with the project owner before implementing behavior that depends on them.

## Implementation

- Use Laravel conventions, Blade, MySQL, Bootstrap and jQuery where needed.
- Keep controllers thin. Put workflow logic in application services and authorization in policies.
- Validate requests with Form Request classes. Apply record-level authorization to every read, write, export and broadcast channel.
- Use database transactions and unique constraints for financial operations. Make completion and payout operations idempotent.
- Use integer minor units for money and decimal rates with explicit rounding. Preserve currency and historical commission settings.
- Store no full card numbers, CVV, passwords in logs or secrets in source control.
- Add migrations for schema changes and tests for authorization, state transitions and edge cases.
- Keep changes scoped. Avoid changing existing financial records without an auditable adjustment.

## Verification

Run the available PHP tests and formatting checks. After frontend changes, run the configured asset build. Report commands, failures and anything not verified. Do not run destructive migrations or deploy to production without authorization.

## Documentation

Update affected specifications when approved behavior changes. Keep pending decisions explicit. Do not treat examples as approved business rules.
