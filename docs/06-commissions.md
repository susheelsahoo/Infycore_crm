# Commissions and payouts

## Configuration

An admin or authorized manager configures each customer's commission as a percentage or fixed amount. Fixed amounts have a currency. Validate rates and amounts on the server. Proposed percentage range is 0 to 100, subject to client approval.

## Calculation

Percentage earning equals completed amount multiplied by rate divided by 100. A USD 1,000 payment at 10% earns USD 100. A fixed USD 50 setting earns USD 50 per eligible completed payment under the proposed rule.

Use decimal arithmetic and round once to the currency's minor unit using an agreed rounding rule. Do not use binary floating-point money arithmetic. Reject mismatched fixed currencies unless an approved conversion rule exists.

## Completion

Within the payment completion transaction, lock the request, verify its state and create one earning. Snapshot the executive, rate, type, currency and calculation amount. A repeated completion returns the existing result without generating another earning.

## Changes and disputes

Settings changed after completion affect future completions. Assignment changes do not transfer existing earnings. Record chargeback adjustments linked to the original earning. For percentage commissions, calculate the adjustment from the disputed amount. For fixed commissions, agree the partial-dispute rule with the client.

If an earning was paid out, preserve the payout and flag the adjustment for review. Avoid silently deducting it from future payouts.

## Payouts

Authorized staff record external payouts with executive, currency, date, amount, reference and allocations. Lock available earnings during allocation. Support partial payouts without exceeding the available balance. Retain allocation history and restrict executives to their own records.

## Views

Show estimated pending commissions separately from earned, paid, outstanding and adjusted amounts. Group totals by currency. Display daily, weekly, monthly and lifetime earnings using the reporting time zone.
