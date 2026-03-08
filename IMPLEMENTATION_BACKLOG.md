# Almond Transport & Logistics Implementation Backlog

Version: `v0.1`
Date: `2026-03-03`
Source: `SYSTEM_BLUEPRINT.md`

## 1) Current Environment Status

- MySQL client is installed (`8.0.45`).
- MySQL server is running and accepting connections.
- Application database created: `almond_trs`.
- Provided credentials authenticate successfully for local use:
  - `DB_DATABASE=almond_trs`
  - `DB_USERNAME=root`
  - `DB_PASSWORD=[provided separately]`

Note:
- Using `root` as the application database user is acceptable for local bootstrap only.
- Before production or internet-exposed deployment, create a least-privilege app user.

## 2) Build Rules

- Build as a modular monolith in one Laravel application.
- Keep controllers thin and place business logic in services/actions.
- Enforce `company_id` scoping in all business domains from day one.
- Treat all money records as immutable. Corrections must use reversal or adjustment flows.
- Build API and Blade in parallel, but do not start frontend styling decisions until theme inputs are provided.

## 3) Frontend Input Gate

Before any visual design or frontend styling work starts, collect:
- theme color palette
- preferred text font(s)
- preferred overall theme/style

Backend scaffolding, data modeling, APIs, validation, jobs, and tests can proceed before that input.

## 4) Milestone Plan

## M0: Project Bootstrap

Objective:
- Create the base Laravel application and wire the runtime environment.

Dependencies:
- MySQL available

Tasks:
- `M0.1` Initialize Laravel project in this workspace.
- `M0.2` Add `.env.example` defaults for:
  - `APP_TIMEZONE=Africa/Nairobi`
  - `DB_CONNECTION=mysql`
  - `DB_HOST=127.0.0.1`
  - `DB_PORT=3306`
  - `DB_DATABASE=almond_trs`
  - `DB_USERNAME=root`
  - `DB_PASSWORD`
- `M0.3` Configure queue and cache drivers.
- `M0.4` Create base folders for domain services/actions/policies/jobs.
- `M0.5` Add shared app service provider bootstrapping for timezone, strict mode, and model defaults.
- `M0.6` Add base CI-quality checks:
  - code style
  - test runner
  - env sanity checks

Acceptance criteria:
- Laravel app boots locally.
- `.env` can connect to `almond_trs`.
- `php artisan migrate:status` runs successfully.
- Queue and scheduler configuration are defined.

## M1: Identity, RBAC, and Module Switching

Objective:
- Deliver secure unified login and role-based access control.

Dependencies:
- M0 complete

Tasks:
- `M1.1` Install and configure auth scaffolding.
- `M1.2` Install and configure RBAC package (recommended: `spatie/laravel-permission`).
- `M1.3` Create shared tables:
  - `companies`
  - `company_modules`
  - role/permission tables
  - `audit_logs`
- `M1.4` Seed roles:
  - `super_admin`
  - `admin`
  - `manager`
- `M1.5` Seed initial permission groups:
  - `transport.*`
  - `rentals.*`
  - `maintenance.*`
  - `reports.*`
  - `settings.*`
- `M1.6` Build login route and controller.
- `M1.7` Build module switcher route and Blade view.
- `M1.8` Enforce switcher-only module transitions in routing.
- `M1.9` Add policy middleware for role and company scoping.

Acceptance criteria:
- A user can log in and land on the module switcher.
- Access is blocked for unauthorized modules/actions.
- Users are restricted to their company scope.

## M2: Shared Platform Services

Objective:
- Build cross-cutting infrastructure before module-specific business flows.

Dependencies:
- M1 complete

Tasks:
- `M2.1` Implement `CompanyScope` or equivalent global scoping strategy.
- `M2.2` Add audit logging service for critical writes and status changes.
- `M2.3` Add notification logging model and migration.
- `M2.4` Add shared base model traits:
  - company scoping
  - audit hooks
  - soft deactivation helpers where appropriate
- `M2.5` Add standardized enum/constants structure.
- `M2.6` Add request validation base classes and API error response format.

Acceptance criteria:
- Shared entities automatically respect company boundaries.
- Critical actions produce audit log entries.
- Notification events can be persisted even before provider integration.

## M3: Transport Master Data

Objective:
- Deliver the full transport administrative data layer.

Dependencies:
- M2 complete

Tasks:
- `M3.1` Create migrations and models for:
  - `vehicles`
  - `routes`
  - `drivers`
  - `assistants`
  - `vehicle_assignments`
  - `transport_tasks`
- `M3.2` Add model relationships and policies.
- `M3.3` Implement `AccountNumberGeneratorService` for vehicle accounts.
- `M3.4` Add validation rules:
  - unique plate number per company
  - unique account number per company
  - no overlapping active assignments for the same vehicle
- `M3.5` Build web CRUD controllers and Blade screens.
- `M3.6` Build API v1 endpoints for transport master data.
- `M3.7` Seed sample transport data for development/testing.

Acceptance criteria:
- Admin can create and manage transport records.
- Assignment conflicts are blocked by validation.
- Vehicle account numbers are generated consistently.

## M4: Rentals Master Data

Objective:
- Deliver the full property and tenancy administrative layer.

Dependencies:
- M2 complete

Tasks:
- `M4.1` Create migrations and models for:
  - `properties`
  - `units`
  - `occupants`
  - `leases`
  - `occupancy_history`
  - `property_media` (if public listings are in the first release)
- `M4.2` Add model relationships and policies.
- `M4.3` Implement unit account number generation.
- `M4.4` Add validation rules:
  - unique property code per company
  - unique unit code per property
  - one active lease per unit
  - valid lease date ranges
- `M4.5` Build web CRUD controllers and Blade screens.
- `M4.6` Build API v1 endpoints for rentals master data.
- `M4.7` Add occupancy status synchronization based on active lease state.

Acceptance criteria:
- Admin/manager can manage properties, units, occupants, and leases.
- A unit cannot hold multiple active leases.
- Unit occupancy status reflects lease state.

## M5: Payment Ingestion and Ledger Engine

Objective:
- Build payment capture, allocation, status computation, and audit-safe finance handling.

Dependencies:
- M3 and M4 complete

Tasks:
- `M5.1` Create migrations and models for:
  - `transport_payments`
  - `rent_payments`
- `M5.2` Create ledger support tables for immutable finance operations:
  - payment receipts
  - adjustments/reversals
  - optional allocations if split posting is needed
- `M5.3` Implement callback receipt storage with raw payload capture.
- `M5.4` Add idempotency checks on provider `reference_code`.
- `M5.5` Build `TransportPaymentService`.
- `M5.6` Build `RentPaymentService`.
- `M5.7` Implement balance and status calculation:
  - `UNDERPAID`
  - `CLEARED`
  - `OVERPAID`
- `M5.8` Add manual payment entry path for admins.
- `M5.9` Build API callback skeleton endpoints.
- `M5.10` Queue payment processing instead of handling the full flow inline.

Acceptance criteria:
- Duplicate callbacks do not create duplicate financial effects.
- Payments can be posted and traced to a raw inbound event.
- Financial corrections use reversals/adjustments, not delete/edit.

## M6: Notifications and Scheduler

Objective:
- Add reminders, confirmations, retries, and background processing.

Dependencies:
- M5 complete

Tasks:
- `M6.1` Build notification domain service and provider abstraction.
- `M6.2` Create queue jobs for:
  - payment confirmations
  - transport reminders
  - rental due reminders
  - callback retry/reconciliation
- `M6.3` Implement scheduled commands:
  - `transport:send-daily-reminders`
  - `transport:send-final-reminders`
  - `rentals:send-due-reminders`
  - `payments:reconcile-callback-failures`
  - `reports:generate-monthly-snapshots`
- `M6.4` Write all send attempts to `notification_logs`.
- `M6.5` Add retry and failure status handling.

Acceptance criteria:
- Reminder jobs enqueue correctly.
- Notification attempts are traceable in logs.
- Failed sends can be retried safely.

## M7: Reporting and Snapshots

Objective:
- Deliver monthly reporting and export-ready aggregates.

Dependencies:
- M5 complete

Tasks:
- `M7.1` Define reporting query services for transport.
- `M7.2` Define reporting query services for rentals.
- `M7.3` Decide projection strategy:
  - direct query for small datasets
  - monthly snapshot tables for larger datasets
- `M7.4` Build transport monthly report screens and API endpoints.
- `M7.5` Build rentals monthly report screens and API endpoints.
- `M7.6` Add CSV export.

Acceptance criteria:
- Monthly reports match underlying payment and assignment/lease records.
- Report generation does not mutate core transactional data.

## M8: Maintenance

Objective:
- Add maintenance workflows across transport and rentals.

Dependencies:
- M3 and M4 complete

Tasks:
- `M8.1` Create `maintenance_tasks` migration and model.
- `M8.2` Enforce validation rules:
  - `TRANSPORT` requires `vehicle_id`
  - `RENTALS` requires `property_id`
- `M8.3` Build CRUD flows and status transitions.
- `M8.4` Add cost rollup/report support using `amount_actual`.

Acceptance criteria:
- Maintenance records are valid for the selected module.
- Status changes and cost updates are auditable.

## M9: Public Listings

Objective:
- Expose public property listings and inquiry intake.

Dependencies:
- M4 complete
- Frontend theme inputs collected

Tasks:
- `M9.1` Add public listing read models and policies.
- `M9.2` Build `public/properties` listing and detail pages.
- `M9.3` Build inquiry form and submission storage.
- `M9.4` Add property media management if not already delivered in M4.

Acceptance criteria:
- Public pages expose only intended listing data.
- Inquiries are stored and reviewable internally.

## M10: SaaS Readiness Hardening

Objective:
- Prepare the platform for multi-company monetization without splitting the codebase.

Dependencies:
- M1 through M9 complete

Tasks:
- `M10.1` Add company-level module toggles.
- `M10.2` Add super admin controls for cross-company oversight.
- `M10.3` Add system-billing permission placeholders.
- `M10.4` Review indexes and performance for `company_id`-scoped queries.
- `M10.5` Add onboarding and company bootstrap automation.

Acceptance criteria:
- A super admin can manage company access to modules.
- Core domain logic remains isolated by company.

## 5) Testing Backlog

- `T1` Feature tests for auth and module switcher.
- `T2` Feature tests for RBAC and company isolation.
- `T3` Validation tests for transport assignment overlap.
- `T4` Validation tests for lease exclusivity.
- `T5` Callback idempotency tests for transport payments.
- `T6` Callback idempotency tests for rental payments.
- `T7` Balance/status calculation tests.
- `T8` Reminder eligibility and scheduling tests.
- `T9` Audit log creation tests for critical actions.
- `T10` Public listing visibility tests.

## 6) Blocked or Underspecified Decisions

These items should be resolved before or during M5/M6:
- exact payment gateway provider
- exact callback payload schema and signature method
- SMS provider and retry policy
- late fee or penalty rules
- tax or withholding requirements
- tenant portal scope

## 7) Recommended Execution Order

1. Complete M0 and M1 before building any business module.
2. Build M2 immediately after M1 so shared concerns are stable.
3. Build M3 and M4 in parallel if team size allows.
4. Do not start M6 or M7 until M5 payment flows are verified.
5. Delay M9 styling work until theme inputs are provided.

## 8) Next Immediate Tasks

These are the first tasks to execute now:
- `NOW.1` Scaffold the Laravel application in `/root/Almond`.
- `NOW.2` Configure `.env` to use `almond_trs`.
- `NOW.3` Add auth and RBAC packages.
- `NOW.4` Create the first migrations for shared platform tables.
- `NOW.5` Run initial migrations against `almond_trs`.

