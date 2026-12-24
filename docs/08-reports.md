# Dashboards and reports

## Visibility

Admin sees all records. Managers see authorized team records. Executives see their own sales and earnings. Apply the same scope to charts and exports.

## Dashboard metrics

- Total, daily, weekly, monthly and yearly completed sales.
- Customer counts and payment request status counts.
- Gross sales, chargebacks and net sales.
- Executive performance and earned, paid and outstanding commissions.
- Current period compared with the previous equivalent period.

## Dashboard implementation status

The current dashboard shows role-scoped customer totals, active customers, unassigned customers, recent customer updates, six-month customer creation activity and team counts. Sales, payment-request and commission metrics should be added with their corresponding payment and commission workflows so values come from recorded transactions and earnings.

## Definitions

Count each completed transaction once. Use the agreed reporting date for sales, proposed as payment completion time. Use business time zone boundaries for days and weeks. Confirm week start and comparison behavior for incomplete periods.

Keep totals separate by currency. Consolidated reporting requires an approved reporting currency and exchange-rate source, date and rounding policy. Persist conversion details if implemented.

## Reports

Provide sales, payment, chargeback, earnings and payout reports. Filter by date range, customer, executive, manager, currency and status where applicable. Export authorized filtered data to CSV or Excel.

## Validation

Test known fixtures across period boundaries and currencies. Ensure failed or rejected requests never count as sales. Match chart totals to report totals and guard CSV exports against spreadsheet formula injection.
