# IT9aL Grading Rubrics

| Criteria | Score | Evidence in this submission |
|---|---:|---|
| Code Functionality (30 pts) |  | Login (email/username), admin guard, equipment CRUD, combined report filters, reset, and both exports are implemented and covered by 23 passing feature tests. |
| Code Organization and Structure (25 pts) |  | MVC separation: specialized controllers, form requests, models, services, migrations, seeders, reusable layouts, and resource/named routes. |
| UI / UX Design (10 pts) |  | Responsive custom CSS, navigation, status badges, summary cards, inline validation messages, empty states, and delete confirmation. |
| Problem Solving and Algorithmic Thinking (15 pts) |  | Centralized additive filter logic in `EquipmentReportService`; one filtered collection drives both the screen and exports; hand-built XLSX writer avoids extra platform dependencies. |
| Database Handling (15 pts) |  | Equipment migration with FK, decimal price, constraints-friendly string fields, index, timestamps; user ownership assigned server-side; seeded demo data. |
| Code Documentation and Comments (5 pts) |  | Comments explain business logic, validation, ownership, filtering, and export decisions; setup guide and screenshot index included. |
| **Total (100 pts)** |  |  |

## Scope statement

The application manages pickleball equipment inventory records only. Equipment rentals, sales, court reservations, and player transactions are excluded.

## Required-page coverage

| Module | Page / function | Status |
|---|---|---|
| Login | Login page and logout function | Implemented |
| Equipment CRUD | List, add, edit, view, delete | Implemented |
| Equipment Reports | Report page with category and availability filters | Implemented |
| Exports | PDF export and Excel export | Implemented |
