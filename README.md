# Acacia Grand Hotel Management System

A portfolio-ready hotel reservation and management web application built with **HTML5, CSS3, JavaScript, PHP 8.3 and MySQL/MariaDB**.

> This is a reconstructed portfolio project based on the requested school-project concept. It is not a recovery of the original files lost from the physical drive. All seeded customer names, emails, phone values and reservations are fictional demonstration data.

## Features

### Customer portal
- Customer registration and secure sign-in/sign-out.
- Browse rooms and filter availability by check-in, check-out and guest count.
- View room details, capacity, nightly rate and description.
- Submit reservations with special requests.
- View reservation references, dates, amounts, payment state and booking status.
- Cancel eligible future reservations.

### Hotel administration
- Admin-only dashboard with room, reservation, customer and recorded-payment summaries.
- Add and edit rooms, set room capacity and nightly rates, and mark rooms available or under maintenance.
- Review reservations and update reservation and payment statuses.
- View registered customers and reservation activity.

### Data and security
- MySQL relational schema with foreign keys, unique constraints and indexes.
- PDO database access and prepared SQL statements.
- Passwords stored using PHP `password_hash()` and checked with `password_verify()`.
- Session ID regeneration after login, HTTP-only session cookies, role checks, output escaping and CSRF tokens on forms.
- Booking date validation and overlap checks. Reservation creation uses a database transaction and row lock to reduce the risk of double-booking.
- Server-side validation for registration, room management and booking submissions.

## Technology stack

| Layer | Technology |
|---|---|
| Front end | HTML5, CSS3, vanilla JavaScript |
| Server | PHP 8.3 |
| Database | MySQL 8+ / MariaDB |
| Database access | PDO with prepared statements |
| Local development | XAMPP |

## Run locally with the E: drive setup

The development setup used for this project is:

- XAMPP installation: `E:\app\hp\xampp`
- Project folder: `E:\PROJECTS 2027\hotel-management-system`
- Local application URL: `http://localhost/hotel-management-system/`

The project folder is kept outside XAMPP's `htdocs` directory. Apache serves it using an alias.

1. Open the XAMPP Control Panel from `E:\app\hp\xampp` and start **Apache** and **MySQL**.
2. Open Apache's configuration file: `E:\app\hp\xampp\apache\conf\httpd.conf`.
3. Add the following block at the bottom of `httpd.conf` (update the path if your project folder is different):

   ```apache
   Alias "/hotel-management-system" "E:/PROJECTS 2027/hotel-management-system/"

   <Directory "E:/PROJECTS 2027/hotel-management-system">
       Options FollowSymLinks
       AllowOverride All
       Require all granted
   </Directory>
   ```

4. Save `httpd.conf` and restart Apache.
5. Open phpMyAdmin at `http://localhost/phpmyadmin`. Use **Import** and select `database/hotel_management.sql`. The SQL script creates the `hotel_management` database, its tables and fictional demo data. If the database already exists and contains the tables, do not import the script again unless you intend to reset the sample data.
6. Copy `.env.example` to `.env` in the project root. For the local alias above, keep:

   ```ini
   APP_NAME="Acacia Grand Hotel"
   APP_BASE_PATH="/hotel-management-system"
   DB_HOST="127.0.0.1"
   DB_PORT="3306"
   DB_NAME="hotel_management"
   DB_USER="root"
   DB_PASS=""
   ```

   The blank root password is only the typical fresh local XAMPP configuration. Change the database username and password if your local MySQL server is configured differently. Keep `.env` private and do not commit it to GitHub.
7. Visit `http://localhost/hotel-management-system/`.

If you change the Apache alias or the URL path, update `APP_BASE_PATH` in `.env` to match the URL path. Do not move the XAMPP installation folder manually after installation.

## Demo accounts

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@acaciagrand.example` | `Admin@12345` |
| Customer | `amina.wanjiku@example.test` | `Customer@123` |
| Customer | `brian.otieno@example.test` | `Customer@123` |
| Customer | `njeri.kamau@example.test` | `Customer@123` |
| Customer | `david.mwangi@example.test` | `Customer@123` |
| Customer | `faith.achieng@example.test` | `Customer@123` |

These are demonstration accounts for a local portfolio project only. The emails use reserved example domains and the phone values are placeholders. Never use these credentials on a live deployment. Replace or remove seeded demo accounts and configure proper secrets before public hosting.

## Main project structure

```text
hotel-management-system/
├── admin/
│   ├── bookings.php
│   ├── customers.php
│   ├── index.php
│   └── rooms.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/config.php
├── database/hotel_management.sql
├── includes/
│   ├── bootstrap.php
│   ├── db.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── .env.example
├── .gitignore
├── book.php
├── cancel-booking.php
├── index.php
├── login.php
├── logout.php
├── my-bookings.php
├── README.md
├── register.php
├── room.php
└── rooms.php
```

## Database overview

- `users` — customer and administrator accounts, password hashes and role.
- `room_types` — room categories and descriptions.
- `rooms` — room number, type, floor, capacity, rate, description and availability state.
- `bookings` — reservation reference, guest, room, stay dates, guest count, price snapshot, total, booking status, payment status and special requests.

A booking is created as `pending` until staff confirm it. Payment status is an admin-maintained demonstration field; this application does not collect real payments or verify money received.

## GitHub publishing checklist

- Commit `.env.example`, but never commit `.env`. The supplied `.gitignore` excludes `.env`.
- Include the SQL file so reviewers can create the demo database.
- Add screenshots of the home page, room listing, booking flow and admin dashboard.
- Explain that demo accounts are for local testing only.
- Create an empty GitHub repository named `hotel-management-system` and push the project folder.

Example Git commands (run from the project root after installing Git):

```bash
git init
git add .
git status
git commit -m "Build hotel management system"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/hotel-management-system.git
git push -u origin main
```

Before committing, inspect `git status` and make sure `.env` is not listed. Replace `YOUR_USERNAME` with your GitHub username.

## Scope and limitations

This version demonstrates an online reservation workflow and staff-side management. It does not connect to a real payment gateway, send email/SMS notifications, issue invoices or integrate with a live hotel/property-management service. Add a payment provider, notification service, production HTTPS configuration, rate limiting, automated tests and deployment-specific secrets management before using it for a real hotel.

## Portfolio description

**Hotel Management System | PHP, MySQL, HTML, CSS & JavaScript**

Designed and developed a role-based hotel reservation web application with secure customer authentication, room availability search, online reservation requests, booking history and an administrative dashboard. Implemented a relational MySQL database, prepared statements, password hashing, CSRF protection, reservation status management and date-overlap checks to help prevent double-booking.


## Room images

Generated demonstration room photographs are included in `assets/images/` and displayed on the homepage, room listing, and room detail pages:

- `classic-single.jpg` — Classic Single room
- `deluxe-double.jpg` — Deluxe Double room
- `family-suite.jpg` — Family Suite

These images are illustrative portfolio assets, not photographs of a real hotel property.
