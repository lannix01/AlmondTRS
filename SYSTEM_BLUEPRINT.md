# Almond Transport & Logistics System Blueprint

Version: `v0.1`  
Date: `2026-02-25`  
Stack: `Laravel + Blade + API-first + MySQL/MariaDB + Queue + Scheduler`



---

## 1) Vision and Scope

Build one platform with:
1. **Transport Module**
2. **Rent Collection Module**
3. **Unified Auth + Module Switcher**
4. **Public Property Listing Page**

The system starts as single-company (`Almond`) but is designed to become multi-company SaaS later.

---

## 2) Core Product Rules

1. Unified login for internal users.
2. After login, users land on **Module Switcher**.
3. User can enter `Transport` or `Rentals`; cross-module move must go through switcher page.
4. `Admin` and `Super Admin` can create/manage core master data.
5. `Manager` only sees assigned scope (properties/vehicles/tasks under them).
6. `Tenant portal` is optional and can be added later.
7. All money records are immutable ledger-style (no destructive edits; adjustments use reversal/adjustment entries).
8. Timezone for reminders and due logic: `Africa/Nairobi (EAT)`.

---

## 3) Architecture (Laravel)

## 3.1 App Layers

1. **Web (Blade)**: dashboards/forms/reports.
2. **API**: clean JSON endpoints for future mobile/external integrations.
3. **Services**: business rules (targets, balances, occupancy, reminders).
4. **Jobs/Queue**: SMS, callbacks, report generation.
5. **Scheduler**: due checks/reminders/auto-status updates.

## 3.2 Suggested Folder Structure

```text
app/
  Http/
    Controllers/
      Web/
      Api/V1/
  Models/
  Services/
    Transport/
    Rentals/
    Billing/
    Notification/
  Jobs/
  Policies/
  Actions/
database/
  migrations/
  seeders/
resources/views/
  auth/
  switcher/
  transport/
  rentals/
  public/
routes/
  web.php
  api.php
```

---

## 4) Multi-Tenant Readiness (Future SaaS)

Use `company_id` in almost every business table from day one.

Core shared tables:
- `companies`
- `company_modules` (which module is enabled for company)
- `users`
- `roles` + `model_has_roles` (or equivalent RBAC table strategy)
- `audit_logs`

Recommendation: start with single DB + `company_id` scoping + global policy/filter.

---

## 5) Roles and Permissions

Roles:
1. `super_admin` (developer/operator level, global control)
2. `admin` (company owner/admin)
3. `manager` (restricted to assigned resources)
4. `tenant` (optional later)

Permission groups:
- `transport.*`
- `rentals.*`
- `maintenance.*`
- `reports.*`
- `settings.*`
- `tenant billing.*` (admin/landlord can bill occupants for any reason there in)
- `system-billing.*` (super admin only in SaaS phase)

---

## 6) Transport Module Design

## 6.1 Domain Entities

1. `vehicles` (PSV/HCV)
2. `routes` (mainly for PSV)
3. `drivers` (shared PSV + HCV pool)
4. `assistants` (conductors/turn-boys)
5. `vehicle_assignments`
6. `transport_tasks` (HCV trip/cargo jobs)
7. `transport_targets` (PSV target policy)
8. `transport_payments`
9. `transport_payment_daily_summary`
10. `vehicle_maintenance_records`

## 6.2 Transport SQL Structure (Draft)

```sql
CREATE TABLE vehicles (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  plate_number VARCHAR(20) NOT NULL,
  account_no VARCHAR(40) NOT NULL, -- generated unique payment account
  category ENUM('PSV','HCV') NOT NULL,
  brand VARCHAR(100) NULL,
  model VARCHAR(100) NULL,
  seat_count INT NULL,
  year_of_make SMALLINT NULL,
  color VARCHAR(50) NULL,
  engine_no VARCHAR(80) NULL,
  chassis_no VARCHAR(80) NULL,
  status ENUM('ACTIVE','INACTIVE','MAINTENANCE') DEFAULT 'ACTIVE',
  notes TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_vehicle_plate_company (company_id, plate_number),
  UNIQUE KEY uq_vehicle_account_company (company_id, account_no)
);

CREATE TABLE routes (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  code VARCHAR(30) NOT NULL,
  name VARCHAR(150) NOT NULL,
  origin VARCHAR(120) NOT NULL,
  destination VARCHAR(120) NOT NULL,
  via_points TEXT NULL,
  distance_km DECIMAL(10,2) NULL,
  expected_trips_per_day INT NULL,
  status ENUM('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_route_code_company (company_id, code)
);

CREATE TABLE drivers (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(150) NULL,
  id_number VARCHAR(50) NULL,
  driver_license_no VARCHAR(80) NULL,
  license_expiry_date DATE NULL,
  address TEXT NULL,
  next_of_kin_name VARCHAR(150) NULL,
  next_of_kin_phone VARCHAR(20) NULL,
  emergency_contact_name VARCHAR(150) NULL,
  emergency_contact_phone VARCHAR(20) NULL,
  years_experience INT NULL,
  status ENUM('ACTIVE','INACTIVE','SUSPENDED') DEFAULT 'ACTIVE',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE assistants (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  type ENUM('CONDUCTOR','TURN_BOY','OTHER') DEFAULT 'OTHER',
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(150) NULL,
  id_number VARCHAR(50) NULL,
  optional_license_no VARCHAR(80) NULL,
  address TEXT NULL,
  next_of_kin_name VARCHAR(150) NULL,
  next_of_kin_phone VARCHAR(20) NULL,
  status ENUM('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE vehicle_assignments (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  vehicle_id BIGINT UNSIGNED NOT NULL,
  driver_id BIGINT UNSIGNED NOT NULL,
  assistant_id BIGINT UNSIGNED NULL,
  route_id BIGINT UNSIGNED NULL, -- usually PSV
  assignment_type ENUM('PSV_DAILY','HCV_TASK') NOT NULL,
  target_amount DECIMAL(12,2) NULL, -- for PSV
  start_datetime DATETIME NOT NULL,
  end_datetime DATETIME NULL,
  status ENUM('ACTIVE','ENDED','CANCELLED') DEFAULT 'ACTIVE',
  notes TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE transport_tasks (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  assignment_id BIGINT UNSIGNED NOT NULL,
  task_ref VARCHAR(40) NOT NULL,
  cargo_description TEXT NULL,
  pickup_location VARCHAR(255) NOT NULL,
  dropoff_location VARCHAR(255) NOT NULL,
  client_name VARCHAR(150) NULL,
  client_phone VARCHAR(20) NULL,
  expected_revenue DECIMAL(12,2) NULL,
  task_status ENUM('PLANNED','IN_PROGRESS','COMPLETED','CANCELLED') DEFAULT 'PLANNED',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_task_ref_company (company_id, task_ref)
);

CREATE TABLE transport_payments (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  vehicle_id BIGINT UNSIGNED NOT NULL,
  assignment_id BIGINT UNSIGNED NULL,
  driver_id BIGINT UNSIGNED NULL,
  payment_date DATE NOT NULL,
  paid_at DATETIME NOT NULL,
  amount_paid DECIMAL(12,2) NOT NULL,
  target_amount DECIMAL(12,2) NOT NULL,
  balance_amount DECIMAL(12,2) NOT NULL, -- target - paid; negative means overpayment
  payment_status ENUM('UNDERPAID','CLEARED','OVERPAID') NOT NULL,
  source_channel ENUM('PAYBILL','BANK','CASH','OTHER') DEFAULT 'PAYBILL',
  reference_code VARCHAR(80) NOT NULL,
  payer_phone VARCHAR(20) NULL,
  account_no VARCHAR(40) NOT NULL,
  raw_payload JSON NULL, -- callback/original provider payload
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_transport_payment_ref_company (company_id, reference_code)
);
```

## 6.3 Transport Business Logic

1. `account_no` generated from plate:
   - Example: `PSV-KDA123A` or hashed variant `PSV-KDA123A-01`.
2. Daily target source:
   - from active assignment target,
   - fallback to vehicle default target (if set).
3. Payment status:
   - `paid == target -> CLEARED`
   - `paid < target -> UNDERPAID`
   - `paid > target -> OVERPAID`
4. Reminder times:
   - 8:00 PM EAT and optionally 9:00 PM EAT, only for unpaid/underpaid.
5. Admin SMS on received payment includes:
   - plate no, driver name/phone, paid timestamp, target, paid, balance.
6. Monthly report grouped by vehicle, by date, by driver.

---

## 7) Rentals Module Design

## 7.1 Domain Entities

1. `properties` (commercial/residential)
2. `units` (shops/offices/rooms/houses)
3. `occupants` (active + historical)
4. `leases`
5. `rent_payments`
6. `occupancy_history`
7. `property_maintenance_tasks`
8. `property_media` (public listing images)

## 7.2 Rentals SQL Structure (Draft)

```sql
CREATE TABLE properties (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  manager_user_id BIGINT UNSIGNED NULL,
  property_code VARCHAR(40) NOT NULL,
  name VARCHAR(180) NOT NULL,
  category ENUM('COMMERCIAL','RESIDENTIAL') NOT NULL,
  location_text VARCHAR(255) NOT NULL,
  description TEXT NULL,
  status ENUM('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_property_code_company (company_id, property_code)
);

CREATE TABLE units (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  property_id BIGINT UNSIGNED NOT NULL,
  unit_code VARCHAR(40) NOT NULL,
  label VARCHAR(120) NOT NULL, -- e.g. Room A1 / Shop B3
  unit_type VARCHAR(60) NOT NULL, -- single room, bedsitter, 1-bedroom, shop, office etc.
  floor_no VARCHAR(20) NULL,
  monthly_rent DECIMAL(12,2) NOT NULL,
  deposit_required DECIMAL(12,2) DEFAULT 0.00,
  payment_frequency ENUM('MONTHLY','QUARTERLY','YEARLY') DEFAULT 'MONTHLY',
  occupancy_status ENUM('VACANT','OCCUPIED','RESERVED','MAINTENANCE') DEFAULT 'VACANT',
  account_no VARCHAR(50) NOT NULL, -- payment account identifier
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_unit_code_property (property_id, unit_code),
  UNIQUE KEY uq_unit_account_company (company_id, account_no)
);

CREATE TABLE occupants (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  alternate_phone VARCHAR(20) NULL,
  email VARCHAR(150) NULL,
  id_number VARCHAR(50) NULL,
  gender VARCHAR(20) NULL,
  date_of_birth DATE NULL,
  address TEXT NULL,
  emergency_contact_name VARCHAR(150) NULL,
  emergency_contact_phone VARCHAR(20) NULL,
  status ENUM('ACTIVE','FORMER','BLACKLISTED') DEFAULT 'ACTIVE',
  notes TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE leases (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  property_id BIGINT UNSIGNED NOT NULL,
  unit_id BIGINT UNSIGNED NOT NULL,
  occupant_id BIGINT UNSIGNED NOT NULL,
  lease_ref VARCHAR(50) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NULL,
  rent_amount DECIMAL(12,2) NOT NULL,
  deposit_amount DECIMAL(12,2) DEFAULT 0.00,
  deposit_paid_amount DECIMAL(12,2) DEFAULT 0.00,
  deposit_paid_date DATE NULL,
  payment_frequency ENUM('MONTHLY','QUARTERLY','YEARLY') DEFAULT 'MONTHLY',
  due_day TINYINT UNSIGNED DEFAULT 5, -- due day in month
  lease_status ENUM('ACTIVE','ENDED','TERMINATED') DEFAULT 'ACTIVE',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_lease_ref_company (company_id, lease_ref)
);

CREATE TABLE rent_payments (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  property_id BIGINT UNSIGNED NOT NULL,
  unit_id BIGINT UNSIGNED NOT NULL,
  lease_id BIGINT UNSIGNED NULL,
  occupant_id BIGINT UNSIGNED NULL,
  billing_period VARCHAR(20) NOT NULL, -- e.g. 2026-02
  expected_amount DECIMAL(12,2) NOT NULL,
  amount_paid DECIMAL(12,2) NOT NULL,
  balance_amount DECIMAL(12,2) NOT NULL,
  payment_status ENUM('UNDERPAID','CLEARED','OVERPAID') NOT NULL,
  paid_at DATETIME NOT NULL,
  source_channel ENUM('PAYBILL','BANK','CASH','OTHER') DEFAULT 'PAYBILL',
  reference_code VARCHAR(80) NOT NULL,
  payer_phone VARCHAR(20) NULL,
  account_no VARCHAR(50) NOT NULL,
  notes TEXT NULL,
  raw_payload JSON NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_rent_payment_ref_company (company_id, reference_code)
);

CREATE TABLE occupancy_history (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  property_id BIGINT UNSIGNED NOT NULL,
  unit_id BIGINT UNSIGNED NOT NULL,
  occupant_id BIGINT UNSIGNED NOT NULL,
  lease_id BIGINT UNSIGNED NULL,
  moved_in_date DATE NOT NULL,
  moved_out_date DATE NULL,
  move_out_reason VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

## 7.3 Rentals Business Logic

1. Unit account generation example:
   - `PROP-NAME + UNIT-CODE` sanitized, e.g. `ALMONDPLAZA-SHOP-B3`.
2. Residential default payment frequency: `MONTHLY`.
3. Due reminders:
   - `1 day before due date`,
   - `on due date`,
   - `1 day after due date` if not cleared.
4. On payment callback:
   - match by `account_no`,
   - detect open billing period,
   - post payment,
   - recompute balance/status,
   - notify admin/manager + occupant.
5. Occupancy state update:
   - active lease => `OCCUPIED`,
   - no active lease => `VACANT`.

---

## 8) Maintenance (Transport + Rentals)

Use one generic maintenance table with module type.

```sql
CREATE TABLE maintenance_tasks (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  module ENUM('TRANSPORT','RENTALS') NOT NULL,
  vehicle_id BIGINT UNSIGNED NULL,
  property_id BIGINT UNSIGNED NULL,
  unit_id BIGINT UNSIGNED NULL,
  title VARCHAR(180) NOT NULL,
  description TEXT NULL,
  amount_estimated DECIMAL(12,2) DEFAULT 0.00,
  amount_actual DECIMAL(12,2) DEFAULT 0.00,
  status ENUM('INITIAL','IN_PROGRESS','COMPLETED','CANCELLED') DEFAULT 'INITIAL',
  assigned_user_id BIGINT UNSIGNED NULL,
  start_date DATE NULL,
  end_date DATE NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

Rules:
1. `TRANSPORT` requires `vehicle_id`.
2. `RENTALS` requires `property_id` (optional `unit_id`).
3. Financial analysis uses `amount_actual` + status + dates.

---

## 9) Notifications and SMS

## 9.1 Tables

```sql
CREATE TABLE notification_logs (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  company_id BIGINT UNSIGNED NOT NULL,
  channel ENUM('SMS','EMAIL','WHATSAPP') DEFAULT 'SMS',
  context VARCHAR(60) NOT NULL, -- TRANSPORT_REMINDER, RENT_REMINDER, PAYMENT_CONFIRMATION
  recipient_name VARCHAR(150) NULL,
  recipient_phone VARCHAR(20) NULL,
  message TEXT NOT NULL,
  external_ref VARCHAR(80) NULL,
  status ENUM('PENDING','SENT','FAILED') DEFAULT 'PENDING',
  sent_at DATETIME NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

## 9.2 Scheduler Plan

1. `transport:send-daily-reminders` at `20:00` EAT.
2. `transport:send-final-reminders` at `21:00` EAT.
3. `rentals:send-due-reminders` daily at `09:00` EAT.
4. `payments:reconcile-callback-failures` every 15 minutes.
5. `reports:generate-monthly-snapshots` on day 1 at `01:00` EAT.

---

## 10) Eloquent Models and Core Relationships

Transport models:
- `Vehicle` hasMany `VehicleAssignment`, hasMany `TransportPayment`, hasMany `MaintenanceTask`
- `Driver` hasMany `VehicleAssignment`
- `Assistant` hasMany `VehicleAssignment`
- `Route` hasMany `VehicleAssignment`
- `VehicleAssignment` belongsTo `Vehicle`, `Driver`, `Assistant`, `Route`
- `TransportPayment` belongsTo `Vehicle`, `Driver`, `VehicleAssignment`

Rentals models:
- `Property` hasMany `Unit`, hasMany `Lease`, hasMany `MaintenanceTask`
- `Unit` belongsTo `Property`, hasMany `Lease`, hasMany `RentPayment`, hasMany `OccupancyHistory`
- `Occupant` hasMany `Lease`, hasMany `RentPayment`, hasMany `OccupancyHistory`
- `Lease` belongsTo `Property`, `Unit`, `Occupant`
- `RentPayment` belongsTo `Property`, `Unit`, `Lease`, `Occupant`

Shared models:
- `Company` hasMany all scoped entities.
- `NotificationLog` tracks outbound communications.
- `AuditLog` tracks critical changes and actor.

---

## 11) API Structure (v1)

Prefix: `/api/v1`

Auth:
- `POST /auth/login`
- `POST /auth/logout`
- `GET /auth/me`

Transport:
- `GET|POST /transport/vehicles`
- `GET|PUT|DELETE /transport/vehicles/{id}`
- `GET|POST /transport/routes`
- `GET|POST /transport/drivers`
- `GET|POST /transport/assistants`
- `GET|POST /transport/assignments`
- `GET|POST /transport/payments`
- `POST /transport/payments/callback`
- `GET /transport/reports/monthly`

Rentals:
- `GET|POST /rentals/properties`
- `GET|POST /rentals/units`
- `GET|POST /rentals/occupants`
- `GET|POST /rentals/leases`
- `GET|POST /rentals/payments`
- `POST /rentals/payments/callback`
- `GET /rentals/reports/monthly`

Maintenance:
- `GET|POST /maintenance/tasks`
- `GET|PUT /maintenance/tasks/{id}`

Public:
- `GET /public/properties`
- `GET /public/properties/{id}`
- `POST /public/inquiries`

---

## 12) Blade Views (Initial Screens)

Auth and switcher:
- `auth/login.blade.php`
- `switcher/index.blade.php`

Transport:
- `transport/dashboard.blade.php`
- `transport/vehicles/index|create|edit|show.blade.php`
- `transport/routes/index|create|edit.blade.php`
- `transport/drivers/index|create|edit|show.blade.php`
- `transport/assistants/index|create|edit.blade.php`
- `transport/assignments/index|create|show.blade.php`
- `transport/payments/index|show.blade.php`
- `transport/reports/monthly.blade.php`

Rentals:
- `rentals/dashboard.blade.php`
- `rentals/properties/index|create|edit|show.blade.php`
- `rentals/units/index|create|edit|show.blade.php`
- `rentals/occupants/index|create|edit|show.blade.php`
- `rentals/leases/index|create|show.blade.php`
- `rentals/payments/index|show.blade.php`
- `rentals/reports/monthly.blade.php`

Maintenance:
- `maintenance/index|create|edit|show.blade.php`

Public:
- `public/properties/index.blade.php`
- `public/properties/show.blade.php`
- `public/contact.blade.php`

---

## 13) Key Workflows

## 13.1 PSV Daily Payment Workflow

1. Admin creates vehicle, route, driver/assistant.
2. Admin creates active assignment with daily target.
3. Driver pays via paybill using vehicle `account_no`.
4. Callback endpoint receives transaction.
5. System posts payment, computes status and balance.
6. If underpaid/unpaid by reminder time, SMS reminder is queued.
7. On payment receipt, admin SMS confirmation is sent.
8. Monthly report aggregates daily outcomes per vehicle/driver.

## 13.2 Rentals Monthly Collection Workflow

1. Admin/Manager creates property and units.
2. Occupant assigned to unit via active lease.
3. System creates/derives monthly billing period.
4. Occupant pays via paybill using unit `account_no`.
5. Callback matches account, records payment, computes status/balance.
6. SMS sent to occupant and admin/manager.
7. Reminder jobs trigger around due date for uncleared balances.
8. Occupancy/payment history stays queryable for audits.

---

## 14) Validation and Data Integrity Rules

1. `plate_number` unique per company.
2. `account_no` unique per company (vehicle/unit account spaces can share table-specific uniqueness).
3. `reference_code` unique per provider transaction per company.
4. Assignment overlap should be prevented for same vehicle at same time.
5. Unit cannot have more than one active lease at same time.
6. Lease end date must be >= start date.
7. Payments cannot be deleted; use reversal records if needed.
8. All finance columns use `DECIMAL(12,2)`, never float.

---

## 15) Audit, Compliance, and Security

1. Keep `audit_logs` for critical actions:
   - create/edit/delete-like actions,
   - role/permission changes,
   - payment callbacks,
   - status transitions.
2. Store provider callback raw payload for traceability.
3. Use policies/Gates for strict per-role and per-company isolation.
4. Mask sensitive fields in logs where appropriate.
5. Enforce HTTPS and signed webhook validation for payment callbacks.

---

## 16) Implementation Roadmap

Phase 1:
1. Auth, roles, module switcher.
2. Transport master data (vehicles/routes/drivers/assistants).
3. Rentals master data (properties/units/occupants/leases).

Phase 2:
1. Payment ingestion (manual + callback-ready endpoints).
2. Status/balance engine for transport + rentals.
3. Basic SMS adapter and notification logs.

Phase 3:
1. Reminder scheduler jobs.
2. Monthly reports and exports.
3. Maintenance workflows.

Phase 4:
1. Public property listings page with media + inquiries.
2. Manager scoped dashboards.
3. SaaS controls (super admin billing/module toggles per company).

---

## 17) Naming and Conventions

1. API versioning: `/api/v1`.
2. Enum strings uppercase for consistency.
3. Use service classes for all business calculations:
   - `TransportPaymentService`
   - `RentPaymentService`
   - `ReminderService`
   - `AccountNumberGeneratorService`
4. Keep controllers thin; domain logic in services/actions.
5. Add feature tests for callbacks, reminders, and balance math.

---

## 18) Open Items (To Be Added Later)

1. Payment gateway vendor details (Safaricom/others) and exact callback schema.
2. SMS vendor and retry policy.
3. Tax/VAT/withholding requirements.
4. Penalty rules for overdue balances.
5. Tenant self-service portal scope.
6. Multi-company onboarding/billing UI for SaaS version.

---

## 19) Immediate Build Checklist

1. Create migrations for shared + transport + rentals + notifications + maintenance.
2. Create Eloquent models and relationships exactly as defined.
3. Add RBAC seeders for `super_admin`, `admin`, `manager`.
4. Build module switcher route and view.
5. Implement payment callback skeleton endpoints with idempotency checks.
6. Add scheduler commands for reminders.
7. Build monthly report queries and first Blade report screens.

---

This blueprint is attached to deployment configurations. New decisions and changes should be appended here with date/version notes.
