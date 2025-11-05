# Student Violation Monitoring System (SVMS)

A simple PHP/MySQL web application to manage students, violations, violation records, and reports with role-based access control.

## Requirements
- XAMPP (Apache, PHP 7.4+ or 8.x, MySQL/MariaDB)
- Windows compatible (developed for your XAMPP setup)

## Quick Start
1. Copy this folder to your XAMPP `htdocs` as `newmatt` (already done in your workspace).
2. Create the database and tables:
   - Open phpMyAdmin → Import → select `db/schema.sql`.
3. Configure database credentials:
   - Edit `config.php` if your MySQL credentials differ.
4. Start Apache and MySQL in XAMPP.
5. Visit `http://localhost/newmatt/public/`.

## Default Accounts
- Admin: `admin@example.com` / `admin123`
- Staff: `staff@example.com` / `staff123`


You can change or remove these after login.

## Features
- Authentication and session-based access
- Roles: Admin, Staff
- Students CRUD (list/search/create/edit/delete)
- Violations CRUD (with severity and category)
- Record violations assigned to students with notes and disposition
- Reports filtered by date range, student, violation; CSV export
- Bootstrap UI and responsive layout

## Project Structure
```
public/              # Web-accessible pages (index, dashboard, CRUD, reports)
includes/            # Shared PHP includes (header, footer, nav, auth helpers)
assets/              # CSS and JS assets
config.php           # App configuration and DB connection
db/schema.sql        # Database schema and seed data
```

## Backups and Security
- Change default passwords immediately in production.
- Use a non-root MySQL user with limited privileges.
- For internet exposure, harden Apache/PHP and add HTTPS.

## License
MIT

