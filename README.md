# Cloud-Based Logistics & Fleet Management System

Transport Management System digitizing manual ledger / "Hisab Kitab" for a trucking business managing 35–40 trucks. Final-year project (BS Information Technology, The Islamia University of Bahawalpur).

**Stack:** Laravel 11, Blade + Tailwind CSS, SQLite for local development (migrations are MySQL-compatible). Filament/Livewire admin is planned in a later phase.

## What works now (Phase 1 + 2 core)
- Login with roles: `super_admin`, `fleet_manager`
- Dashboard: vehicles, drivers, clients, active/pending trips, revenue, expenses, profit, collected, outstanding
- CRUD: Vehicles, Drivers, Clients, Bookings/Trips, Trip Expenses, Payments
- Booking lifecycle: Pending → In Transit → Delivered → Paid, with status filter and quick status update
- Per-booking Hisab Kitab: freight − expenses = profit; payments tracked against freight for outstanding balance
- Expense categories: fuel, toll, maintenance, kharcha, commission, other
- Seeded demo data: Pakistani routes (Bahawalpur, Lahore, Karachi, Faisalabad, Multan…), plate numbers, drivers, clients

## Setup & run
Requirements: PHP 8.2+, Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

Open http://127.0.0.1:8000

### Demo logins (change before any real deployment)
- Super Admin: `admin@transport.local` / `password`
- Fleet Manager: `manager@transport.local` / `password`

### Tests
```bash
php artisan test
```

### Using MySQL instead of SQLite
Set in `.env`: `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT=3306`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, then run `php artisan migrate:fresh --seed`.

## Roadmap / next phases
1. ✅ Requirements & database design
2. ✅ Core fleet modules (vehicles, drivers, clients, bookings)
3. 🔜 Financial module hardening: driver payroll, agent commission settlement, accounts/transactions, quotations
4. 🔜 Reporting & analytics: monthly profit/loss, vehicle/driver performance, PDF/Excel export
5. 🔜 Filament admin panel, role/permission hardening (Spatie Permission), deployment (Linux + Nginx + HTTPS), client training
