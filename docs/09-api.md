# Proposed routes

## Conventions

Use authenticated web routes with CSRF protection for Blade and AJAX. Add versioned API routes only if external clients are approved. Validate input with Form Requests, authorize every record and return consistent validation errors. Paginate lists.

## Customers

| Method and path | Purpose |
|---|---|
| GET /customers | Search scoped customers |
| POST /customers | Create customer |
| GET /customers/{customer} | View authorized details |
| PATCH /customers/{customer} | Update customer |
| POST /customers/{customer}/archive | Archive customer |
| POST /customers/{customer}/addresses | Add address |
| POST /customers/{customer}/assignments | Assign executive |
| PUT /customers/{customer}/commission | Update commission settings |

## Payments and earnings

| Method and path | Purpose |
|---|---|
| POST /payment-requests | Submit request |
| GET /payment-requests | List scoped requests |
| POST /payment-requests/{id}/approve | Approve request |
| POST /payment-requests/{id}/reject | Reject with reason |
| POST /payment-requests/{id}/record-payment | Record external payment |
| POST /payment-requests/{id}/complete | Verify and complete |
| POST /payment-requests/{id}/chargebacks | Record dispute |
| GET /earnings | View scoped earnings |
| POST /commission-payouts | Record authorized payout |

## Messaging and reports

| Method and path | Purpose |
|---|---|
| GET /conversations | List authorized conversations |
| POST /conversations | Create conversation |
| GET /conversations/{id}/messages | Paginated message history |
| POST /conversations/{id}/messages | Send message |
| POST /conversations/{id}/read | Update read position |
| GET /dashboard/metrics | Scoped chart data |
| GET /reports/{type}/export | Export permitted report |

## Example request

```json
{
  "customer_id": 42,
  "amount_minor": 100000,
  "currency": "USD",
  "reason": "International support service"
}
```

The example represents USD 1,000.00. Derive executive identity from the authenticated user. Use 422 for validation errors, 403 for forbidden actions and 409 for conflicting workflow states. Financial writes require an idempotency mechanism.
