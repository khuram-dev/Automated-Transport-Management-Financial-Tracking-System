# Project Documentation

Documentation for the **Cloud-Based Logistics & Fleet Management System (Transport Management System)**.

## Documents

| Document | Purpose |
|---|---|
| [Project Proposal](../PROJECT%20PROPOSAL.pdf) | Project overview, problem statement, proposed solution, key features, tech stack, timeline, and expected benefits |
| [Software Requirements Specification](../SOFTWARE%20REQUIREMENTS%20SPECIFICATION.pdf) | Functional requirements FR-1 to FR-8, user roles, interface requirements, accuracy, security, reliability, and UI screenshots |
| [Software Design Document](../SDD_Fleet_Management_System%20(3).pdf) | System architecture, module design, database schema, UI design, security design, non-functional considerations, development phases, and traceability matrix |

## Core Design Summary

- **Architecture:** Layered MVC monolith using the TALL Stack
- **Backend:** Laravel 11 with Filament PHP v4
- **Frontend:** Livewire 3, Alpine.js 3, and Tailwind CSS 3
- **Database:** MySQL 8.x with Eloquent ORM
- **Roles:** Super Admin and Fleet Manager
- **Main modules:** Fleet & Drivers, Bookings & Trips, Financial Ledger, Reporting & Analytics, Authentication & Roles
