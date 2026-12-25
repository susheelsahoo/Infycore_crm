# UI and responsive design specification

## Design direction

Create a polished, calm enterprise workspace for daily support operations. Use a light canvas, white surfaces, restrained navy text, a single blue accent and clear visual hierarchy. Prioritize fast scanning, consistent controls and accessible interaction across desktop, tablet and mobile.

This is the proposed visual direction. Apply client branding when supplied and obtain approval on the dashboard and customer screens before extending the design.

## Design tokens

| Token | Proposed value | Usage |
|---|---|---|
| Canvas | #F4F6FA | App background |
| Surface | #FFFFFF | Cards, navigation, dialogs |
| Text | #172033 | Primary text |
| Muted text | #526176 | Supporting text |
| Primary | #2457D6 | Primary buttons, active navigation |
| Border | #DCE3ED | Dividers and input borders |
| Success | #16734B | Completed and positive states |
| Warning | #946200 | Pending and review states |
| Danger | #B42318 | Rejected, failed and chargeback states |

Use semantic color tokens with text labels and icons for status. Verify contrast in actual foreground/background combinations. Define spacing in 4, 8, 12, 16, 24 and 32 px increments. Use 8–12 px corner radii, subtle shadows and visible focus rings.

Use a readable system sans-serif font. Set body text around 16 px, secondary text at least 14 px, page titles around 24–30 px and section titles around 18–20 px. Use tabular numerals for financial values.

## Application shell

- Desktop at 1024 px and above uses a 240 px sidebar, a top header and a flexible content area.
- Tablet from 768 to 1023 px uses a compact sidebar or a dismissible navigation drawer.
- Mobile below 768 px uses a header with a menu button and a full-width content area.
- Header includes page title or breadcrumb, notifications and account menu.
- Show navigation items according to permissions. Preserve a visible active state.
- Use a consistent content width and 24–32 px desktop gutters, reducing to 16 px on mobile.

## Dashboard

Place the date and currency filters above the metrics. Use four primary cards where space allows for total sales, today’s sales, weekly sales and pending requests. Show role-specific earnings or team metrics below.

Each card includes a label, formatted value, comparison period when available and a readable trend indicator. Show the reporting time zone and currency. Never sum different currencies without an approved conversion policy.

Place the sales comparison chart below the cards, with a clear legend and period selector. Provide a text summary or accessible data table. Show recent payment requests and executive performance where authorized.

Use four metric columns on wide screens, two on tablets and one or two on narrow phones as space permits. Charts must resize without clipping labels.

## Customer screens

The list includes search, filters, pagination and an add-customer action. Desktop rows show name, country, assigned executive and status. Restrict actions by role.

The detail page groups basic information, addresses, masked payment references, payment history and commission settings into labeled sections. Show address details only to admins and managers. Any user who can access a customer may add an address; only admins and managers may edit or remove addresses. Use an explicit edit action for managers and admins.

Use a single-column form on phones and a two-column form where space permits. Mark required fields, show errors beside inputs and retain entered values after validation failures. Do not collect full card numbers or CVV.

On mobile, render essential list fields as cards or use a labeled, horizontally scrollable table when comparisons require it. Keep actions reachable without hover.

## Payment and commission screens

Show the payment status, amount, currency, customer, executive and status history prominently. Present approve, reject, record payment and complete actions only when permitted for the current state.

Use confirmation dialogs for financial actions. Show the amount and currency before submission. Disable repeated submission while a request is in progress and display a clear success or error message.

The earnings screen separates estimated, earned, paid and outstanding amounts. Show the applied commission rate or fixed amount, linked transaction and adjustment history. Payout forms display available balances and prevent over-allocation.

## Chat

On desktop, use a conversation list alongside the active conversation. On mobile, show the list and conversation as separate views with a back action. Keep the composer visible above the on-screen keyboard where supported. Show message timestamps, unread indicators, connection errors and retry options.

## Interaction states

Every screen needs loading, empty, error and success states. Provide useful empty-state actions when the user has permission. Use skeletons for data loading without shifting the layout unnecessarily. Provide clear retry actions for failed requests.

Support keyboard navigation, visible focus, semantic headings, associated form labels and accessible dialog focus management. Aim for WCAG 2.2 AA. Use touch targets around 44 px where practical and respect reduced-motion preferences.

## Laravel implementation

- Store design tokens in resources/css or the configured frontend stylesheet entry point.
- Create shared Blade components for the app shell, buttons, forms, cards, status badges, tables, alerts and dialogs.
- Place role-specific pages under resources/views and keep layout behavior shared.
- Use the existing asset build pipeline for CSS and JavaScript. Avoid repeating inline styles across pages.
- Verify server-side authorization independently of visible controls.

## Review checklist

- Review at 360, 390, 768, 1024 and 1440 px widths.
- Check navigation, forms, charts, tables and dialogs without horizontal page overflow.
- Test keyboard access, zoom, contrast and screen-reader labels.
- Verify long names, large amounts, multiple currencies and empty datasets.
- Capture approved dashboard and customer screen references before final visual QA.
