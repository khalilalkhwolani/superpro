# Super Pro ERP

Super Pro is an ERP project in development. The Laravel backend defines business entities such as branches, warehouses, currencies, taxes and units. Two React workspaces are present, so check which client you intend to change before editing a screen.

![Simulated Arabic ERP dashboard comparing weekly purchases and sales alongside five product categories](docs/previews/manager-dashboard.webp)

*UI simulation based on the [manager dashboard](Frontend/src/features/dashboard/components/ManagerDashboard.tsx). The weekly chart and category bars use the component’s sample values. All figures are illustrative.*

## Repository guide

| Directory | Role |
| --- | --- |
| [backend](backend) | Laravel 12 application. Start with the [models](backend/app/Models) and [API routes](backend/routes/api.php). |
| [Frontend](Frontend) | React and TypeScript client with domain, feature and shared UI directories. |
| [Frountend2](Frountend2) | Additional React workspace with its own dependency manifest. The spelling matches the directory on disk. |
| [ERP documentation](ERP_Documentation/README.md) | Design and implementation notes to compare with the current code. |

## Inspect a feature

Start with the [warehouse model](backend/app/Models/Warehouse.php) and [branch model](backend/app/Models/Branch.php). Compare their relationships with the relevant screens in [the frontend domains](Frontend/src/domains). A model or screen on its own does not establish an end-to-end workflow.

## Local development

Use PHP 8.2+, Composer, Node.js and npm. Work in an isolated development copy. Configure local-only environment values, a new disposable database and a local API endpoint before launching either component. Never reuse production environment values, backups or credentials.

From the project root, prepare the backend dependencies and inspect registered routes after configuring the local Laravel environment.

```bash
cd backend
composer install
php artisan route:list
```

In a second terminal at the root, check the primary frontend.

```bash
cd Frontend
npm ci
npm run lint
npm run build
```

For interactive development, run `npm run dev` in the selected client directory after confirming that its API points to the local environment. Production deployment and database restoration are outside this walkthrough.
