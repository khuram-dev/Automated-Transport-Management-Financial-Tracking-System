# Cloud-Based Logistics & Fleet Management System

### Transport Management System

Digitizing manual ledger and **"Hisab Kitab"** for trucking operations.

A cloud-based web application designed to replace paper registers for a transport business managing **35–40 trucks**. The system centralizes fleet operations, bookings, trip expenses, client payments, driver payroll, and profit/loss reporting.

## Problem

Transport businesses that rely on physical registers face:

- Risk of damaged, lost, or altered records
- Calculation errors in driver salaries, fuel, and trip expenses
- Difficulty calculating monthly profit/loss or individual vehicle performance
- Delays when checking bookings and vehicle availability

## Key Modules

### Fleet & Driver Management
- Vehicle profiles with plate number, engine number, model, year, fitness and insurance expiry
- Driver profiles with contact details, license information, assigned vehicle, and status
- Expiry alerts for vehicle and driver documents
- Out-source contractor management

### Booking & Trip Management
- Consignment/booking entry with client, origin, destination, commodity, and agreed freight rate
- Assign bookings to an in-house driver or an out-source contractor
- Trip lifecycle tracking: **Pending → In Transit → Delivered → Paid**

### Financial Ledger — "Hisab Engine"
- Trip expenses: fuel, toll/gate pass, maintenance, kharcha, agent commission, outsource expense, and VAT
- Client revenue and outstanding balance tracking
- Accounts, transactions, quotations, and company expenses
- Driver salary and commission payroll

Net profit per trip:

```text
Net Profit = Total Revenue - (Fuel + Driver Expenses + Toll + Maintenance + Kharcha + Agent Commission + VAT)
```

### Reporting & Analytics
- Revenue and expense dashboards
- Daily, weekly, and monthly profit/loss reports
- Driver payroll summaries
- Vehicle performance reports

### Authentication & Roles
- **Super Admin (Business Owner):** full access, financial reports, user and system management
- **Fleet Manager (Staff):** bookings, fuel/expense entry, trip status, and driver management
- Role-based access control with granular permissions

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 11 (PHP 8.2+) |
| Admin Panel | Filament PHP v4 |
| Reactive Frontend | Livewire 3 |
| JavaScript | Alpine.js 3 |
| Styling | Tailwind CSS 3 |
| Database | MySQL 8.x |
| Authentication | Laravel Fortify / Sanctum |
| Authorization | Filament Shield + Spatie Permission |
| Deployment | Cloud Linux server, Nginx, PHP-FPM, HTTPS |

This is the **TALL Stack**: Tailwind CSS, Alpine.js, Laravel, and Livewire.

## Project Documentation

- [Project Proposal](PROJECT%20PROPOSAL.pdf)
- [Software Requirements Specification (SRS)](SOFTWARE%20REQUIREMENTS%20SPECIFICATION.pdf)
- [Software Design Document (SDD)](SDD_Fleet_Management_System%20(3).pdf)
- [Documentation index](docs/README.md)
- [Development roadmap](docs/ROADMAP.md)

## Development Phases

1. Requirement analysis and database schema design
2. Core modules: vehicles, drivers, clients, and locations
3. Financial module: bookings, expenses, revenues, and payroll
4. Reporting engine, dashboard charts, testing, and bug fixes
5. Cloud deployment, client training, and documentation finalization

## Academic Context

Final-year project for the Bachelor of Science in Information Technology at **The Islamia University of Bahawalpur**.

- **Developer:** Khuram Shehzad
- **Supervisor:** Dr. Kareem Nawaz
- **Session:** 2023–2027

## Author

**Khuram Shehzad**  
Final-year IT student and developer from Bahawalpur, Pakistan.

- GitHub: https://github.com/khuram-dev
- LinkedIn: https://linkedin.com/in/khuramshehzad04
