# RoadReady Car Rental Web Application

Student-friendly Symfony + PHP backend and Alpine.js frontend starter project.

## Features
- Home page with quick car search
- Car listing search and type filters
- Vehicle detail pages
- Rental price estimate (daily rate x days)
- Session-based demo reservations, booking references and cancel option
- Customer support form (demo session storage)
- Responsive layouts for phone, tablet and desktop

> Prototype note: Reservations/support messages are kept in Symfony sessions for this starter. The SQL schema is included for a later MySQL/Doctrine persistence upgrade. This is not production-ready (authentication, CSRF protection, payment, server-side availability validation and durable storage still need implementation).


## Requirements
- PHP 8.2+
- Composer
- Symfony CLI (optional, recommended)
- MySQL (for the provided schema / future persistent version)

## Install and run
1. Extract the ZIP and open its folder in VS Code.
2. Install PHP and Composer if missing.
3. Open terminal in this folder and run:
   ```bash
   composer install
   ```
4. Copy `.env.example` to `.env` and adjust your database credentials if you use MySQL.
5. Run the development server:
   ```bash
   symfony server:start
   ```
   If Symfony CLI is not installed, try:
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
6. Visit `http://127.0.0.1:8000`.

## Database schema
Run `database/schema.sql` in MySQL Workbench. The starter app currently uses session storage for demo bookings and support form submissions; the SQL is provided as a foundation for implementing database persistence.


## Routes
- `/` Home
- `/cars` Car listing/search
- `/cars/{id}` Car details
- `/book/{id}` Reservation form
- `/my-bookings` Booking management
- `/booking/cancel/{ref}` Cancel demo reservation
- `/support` Customer support form


## Project report
The `docs/` folder is intended for your screenshots and report files after you complete and run the application.
