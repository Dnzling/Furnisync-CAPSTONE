# FurniSync

**Live site:** [furnisync.shop](https://furnisync.shop)

FurniSync is a furniture retail and operations management platform. It brings store operations, inventory, purchasing, sales, fulfillment, finance, and customer-facing ecommerce into one system, with access tailored to each user's role and responsibilities.

## Accounts
**Customer:** customer




## What the system supports

- **Store and account administration:** manage stores, branches, staff access, permissions, settings, and verification workflows.
- **Inventory and warehouse operations:** manage products and stock, monitor inventory, handle stock requests and transfers, and review reorder suggestions and forecasts.
- **Procurement and suppliers:** coordinate purchase requisitions, supplier quotations, purchase orders, supplier product listings, and related purchasing workflows.
- **Sales and point of sale:** process in-store sales, wholesale quotations, orders, refunds, and sales reporting.
- **Ecommerce:** provide a customer storefront for browsing products, cart and checkout, order review, notifications, and order tracking.
- **Logistics and fulfillment:** coordinate deliveries, trips, returns, and operational handoffs.
- **Finance:** review payables, receivables, cash flow, payroll, refunds, and other financial workflows.
- **People operations:** manage employee records, attendance, shifts, leave, benefits, and payroll workflows.
- **Customer and merchandising tools:** support customer relationships, vouchers, reviews, product presentation, pricing, and discount requests.

Available pages and actions depend on the user's permissions and the modules enabled for their store. Records and operations are organized around the relevant store and, where applicable, branch.

## Typical workflows

1. Set up a store, its branches, staff, roles, and access.
2. Create or maintain product and supplier information.
3. Request and purchase stock, receive it, and monitor inventory levels.
4. Sell through the point of sale or online storefront.
5. Coordinate fulfillment, delivery, returns, and customer follow-up.
6. Review operational and financial activity in the relevant dashboards and reports.

The exact workflow depends on the store's configuration and enabled modules.

## Project layout

- `app/`, `routes/`, and `database/` contain the application's server logic, endpoints, migrations, and seeders.
- `resources/js/Pages/System/` contains the authenticated system workspaces, grouped by module.
- `resources/js/Pages/System/Ecommerce/` contains customer ecommerce pages.
- `resources/js/Components/` and `resources/js/services/` contain reusable interface components and frontend API clients.
- `resources/views/` contains server-rendered templates, including document and PDF views.

## Local development

The application code is in this directory. Use the repository's PHP and frontend dependencies and follow the project's environment setup. Do not commit `.env` or production credentials.

```bash
composer install
pnpm install
```

Configure a local `.env` and database before running the application. For the frontend development server and production asset bundle:

```bash
pnpm dev
pnpm run build
```

Run database migrations only against an explicitly selected development or test database. Never use destructive database commands against production or the main application database.

## Deployment notes

- Build frontend assets before deployment when the server cannot run the frontend toolchain.
- Configure production environment variables on the server; do not upload a developer's `.env` file.
- Ensure `storage/` and `bootstrap/cache/` are writable by the application.
- Uploaded files are stored separately from Git-managed source and need an appropriate persistent storage setup.
- Review the deployment procedure and migration impact before updating a live environment. Back up production data first.

## Product screenshots

Screenshots are optional for the system overview above. If adding a visual product tour, useful representative screens are the Admin dashboard, Inventory or Warehouse, Procurement, Sales/POS, Ecommerce storefront and order tracking, Logistics delivery detail, and Finance or HR. Use demo data and hide customer, employee, supplier, and financial information before sharing screenshots.
