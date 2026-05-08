# Shiksha Career Portal v2.0

A professional career counseling web portal for Pakistani students — built with PHP 8.2, MySQL, and Bootstrap 5.

---

## Features

- **Students**: Register, browse resources (PDFs), take assessments, submit feedback & contact requests
- **Admin**: Dashboard with charts, manage resources (upload/delete/toggle), manage quizzes, view & update feedback/contact status, manage students
- **Security**: CSRF protection, password hashing (bcrypt), session rotation, PDO prepared statements, .htaccess hardening

---

## Tech Stack

| Layer | Tech |
|-------|------|
| Backend | PHP 8.2 |
| Database | MySQL 5.7+ / MariaDB |
| Frontend | Bootstrap Icons, Chart.js |
| CSS | Custom design system (CSS variables, no framework dependency) |
| Server | Apache (Namecheap shared hosting compatible) |

---

## Project Structure

```
/
├── index.php              Landing page
├── login.php              Login (Student & Admin)
├── register.php           Student registration
├── logout.php             Logout handler
├── setup.php              One-time admin setup (DELETE after use)
├── .htaccess              Apache security & rewrite rules
│
├── config/
│   └── config.php         App & DB configuration
│
├── includes/
│   ├── db.php             PDO database singleton
│   ├── auth.php           Session management & auth guards
│   ├── functions.php      Utility helpers
│   ├── sidebar_student.php
│   └── sidebar_admin.php
│
├── student/               Student pages (auth required)
│   ├── dashboard.php
│   ├── resources.php
│   ├── assessments.php
│   ├── feedback.php
│   └── contact.php
│
├── admin/                 Admin pages (admin auth required)
│   ├── dashboard.php
│   ├── resources.php
│   ├── quizzes.php
│   ├── feedback.php
│   ├── contacts.php
│   └── users.php
│
├── api/                   AJAX endpoints
│   ├── upload_resource.php
│   ├── delete_resource.php
│   ├── toggle_resource.php
│   └── update_status.php
│
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/
│
├── uploads/
│   └── resources/         Uploaded PDFs (writable by server)
│
└── database/
    └── schema.sql         MySQL schema
```

---

## Deployment on Namecheap (Shared Hosting)

### Step 1 — Create MySQL Database in cPanel

1. Log in to cPanel → **MySQL Databases**
2. Create a new database, e.g. `youruser_career`
3. Create a database user with a strong password
4. Add the user to the database with **All Privileges**

### Step 2 — Import the Schema

1. Go to cPanel → **phpMyAdmin**
2. Select your new database
3. Click **Import** → choose `database/schema.sql` → click **Go**

### Step 3 — Upload Files

**Option A — FTP (recommended)**
1. Use FileZilla or any FTP client
2. Connect with your Namecheap FTP credentials (cPanel → FTP Accounts)
3. Upload all project files to `public_html/` (or a subdomain folder)

**Option B — cPanel File Manager**
1. cPanel → File Manager → `public_html`
2. Upload a ZIP of the project → Extract

### Step 4 — Configure the App

Edit `config/config.php` and update:

```php
define('DB_HOST',    'localhost');
define('DB_NAME',    'youruser_career');   // your cPanel DB name
define('DB_USER',    'youruser_dbuser');   // your DB user
define('DB_PASS',    'YourStrongPass');    // your DB password
```

Or set environment variables in cPanel → **PHP Environment Variables**.

### Step 5 — Set Permissions

In File Manager or via FTP:
```
uploads/resources/   → chmod 755  (writable by Apache)
```

### Step 6 — Set Up Admin Account

1. Visit `yourdomain.com/setup.php`
2. Enter your admin name, email, and password
3. Click **Set Up Admin Account**
4. **Immediately delete `setup.php`** from the server

### Step 7 — Test

| URL | What to verify |
|-----|----------------|
| `yourdomain.com/` | Landing page loads |
| `yourdomain.com/register.php` | Student can register |
| `yourdomain.com/login.php` | Student & admin login works |
| `yourdomain.com/admin/dashboard.php` | Admin dashboard with charts |

---

## Default Admin Credentials

Set via `setup.php` on first run. The default admin (from schema.sql seed) uses:

```
Username: admin
Password: Admin@12345
```

**Change this immediately after first login via setup.php.**

---

## Local Development

Requirements: PHP 8.2+, MySQL 5.7+, Apache (XAMPP / Laragon recommended)

```bash
# 1. Place project in htdocs/
# 2. Create database
mysql -u root -p < database/schema.sql

# 3. Update config/config.php with local DB credentials
# 4. Visit http://localhost/Career-Counseling-Guide-Portal-master/
```

---

## Security Notes

- All DB queries use PDO prepared statements (no SQL injection)
- Passwords hashed with bcrypt cost 12
- CSRF tokens on all state-changing forms
- Sessions rotate every 5 minutes
- `uploads/` directory has no PHP execution via `.htaccess`
- Config and includes directories are protected from direct browser access

---

## License

MIT — Bahria University Karachi Campus
