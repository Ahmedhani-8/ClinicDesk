# ClinicDesk

ClinicDesk is a private clinic management dashboard with role-based access for admin, doctor, and patient users.

## Included

- `index.php` front controller
- `config/database.php` local database configuration
- `sql/schema.sql` database schema
- `scripts/seed.php` demo seed data
- `core/` shared helpers for database, auth, CSRF, pagination
- `models/` for users, doctors, appointments, prescriptions, and specializations
- `controllers/` for auth, dashboard, admin CRUD, reports, and secure file serving
- `views/` role-aware pages and partials

## Default demo accounts

- Admin: `admin@clinic.local` / `Admin@1234` (also `Admin@gmail.com` / `Admin1234` if seeded earlier)


## Setup

1. Create the database and tables:

```bash
mysql -u root -p < sql/schema.sql
```

2. Seed demo data:

```bash
php scripts/seed.php
```

3. Run the app from the project root:

```bash
php -S localhost:8000
```

4. Open the app in the browser:

```text
http://localhost:8000
```

## Notes

- Update `config/database.php` with your local MySQL credentials if needed.
- Uploads are stored under `public/uploads/` and are blocked from direct browsing.
- All sensitive form posts include CSRF tokens.
- Admin dashboard, doctor schedule, and patient views all use the same authenticated entry point.
