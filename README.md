# Employee Information Management System
### PHP MVC · MySQL · MAMP · Tailwind CSS · DataTables

---

## Features

- **Employee Management** — Add, Edit, View, Delete with full filtering
- **Site Management** — Add, Edit, Delete with employee count guard
- **Role Management** — Add, Edit, Delete with employee count guard
- **Shift Management** — Add, Edit, Delete with employee count guard
- **Dashboard** — Stats cards, Bar Chart (by site), Doughnut Chart (by role), Recent employees
- **DataTables** — Pagination, search, column sorting on all tables
- **Flash Messages** — Auto-dismissing success/error alerts
- **Safe Deletes** — Sites/Roles/Shifts with assigned employees cannot be deleted

---

## Setup Instructions (MAMP)

### 1. Start MAMP
Open MAMP and start the Apache + MySQL servers.

### 2. Copy project to htdocs
```
cp -r employee-ims /Applications/MAMP/htdocs/
```
Or on Windows:
```
copy employee-ims C:\MAMP\htdocs\
```

### 3. Create the database
Open phpMyAdmin at:
- `http://localhost:8888/phpMyAdmin` (MAMP default port)

Then:
1. Click **Import** in phpMyAdmin
2. Choose the file: `config/setup.sql`
3. Click **Go**

**OR** run via terminal:
```bash
/Applications/MAMP/Library/bin/mysql -u root -proot < config/setup.sql
```

### 4. Configure database credentials
Edit `config/database.php` if your MAMP settings differ:

```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');       // MAMP default: 8889
define('DB_NAME', 'employee_ims');
define('DB_USER', 'root');
define('DB_PASS', 'root');
```

> **Note for MAMP Pro users:** Port may be `8889`. Update `DB_PORT` accordingly.

### 5. Enable mod_rewrite
MAMP's Apache has `mod_rewrite` enabled by default. If you encounter 404 errors:
1. Open MAMP → Preferences → PHP → Apache
2. Ensure `AllowOverride All` is set in the virtual host

### 6. Access the application
```
http://localhost:8888/employee-ims/
```
(Replace `8888` with your MAMP Apache port)

---

## Project Structure

```
employee-ims/
├── index.php                  # Front controller
├── .htaccess                  # URL rewriting
│
├── config/
│   ├── database.php           # PDO connection singleton
│   └── setup.sql              # Database schema + seed data
│
├── routes/
│   └── router.php             # URL dispatcher
│
├── controllers/
│   ├── BaseController.php     # Shared: render, redirect, flash, sanitize
│   ├── DashboardController.php
│   ├── EmployeeController.php
│   ├── SiteController.php
│   ├── RoleController.php
│   └── ShiftController.php
│
├── models/
│   ├── BaseModel.php          # PDO injection
│   ├── EmployeeModel.php
│   ├── SiteModel.php
│   ├── RoleModel.php
│   └── ShiftModel.php
│
└── views/
    ├── layouts/
    │   ├── header.php         # Sidebar + top bar
    │   └── footer.php         # Scripts + closing tags
    ├── dashboard/
    │   └── index.php
    ├── employees/
    │   ├── index.php          # DataTable with filters
    │   ├── create.php
    │   ├── edit.php
    │   └── view.php
    ├── sites/
    │   └── index.php          # Modal-based CRUD
    ├── roles/
    │   └── index.php          # Modal-based CRUD
    └── shifts/
        └── index.php          # Modal-based CRUD
```

---

## URL Routes

| URL | Action |
|-----|--------|
| `/employee-ims/` | Dashboard |
| `/employee-ims/dashboard` | Dashboard |
| `/employee-ims/employees/index` | Employee list |
| `/employee-ims/employees/create` | Add employee form |
| `/employee-ims/employees/store` | POST: save new |
| `/employee-ims/employees/view/{id}` | View detail |
| `/employee-ims/employees/edit/{id}` | Edit form |
| `/employee-ims/employees/update/{id}` | POST: update |
| `/employee-ims/employees/delete/{id}` | Delete |
| `/employee-ims/sites/index` | Sites list |
| `/employee-ims/sites/store` | POST: add site |
| `/employee-ims/sites/update/{id}` | POST: update site |
| `/employee-ims/sites/delete/{id}` | Delete site |
| `/employee-ims/roles/index` | Roles list |
| `/employee-ims/shifts/index` | Shifts list |

---

## Employee Status Values
- `Active` — Currently employed and working
- `Inactive` — Temporarily not working
- `Resigned` — No longer with the company
- `Leave` — On approved leave

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Native PHP 8.x (no framework) |
| Architecture | MVC |
| Database | MySQL via PDO |
| Frontend | Tailwind CSS (CDN) |
| Tables | DataTables 1.13 |
| Charts | Chart.js |
| Server | MAMP (Apache + MySQL) |

---

## Troubleshooting

**404 on all pages:**
- Ensure `.htaccess` `RewriteBase` matches your folder name
- Check that Apache `mod_rewrite` is enabled
- Confirm `AllowOverride All` in Apache config

**Database connection error:**
- Verify MAMP MySQL is running
- Check port in `config/database.php` (try `3306` or `8889`)
- Confirm `employee_ims` database was created from `setup.sql`

**Blank page:**
- Enable PHP error display: add `ini_set('display_errors', 1);` at top of `index.php`
- Check MAMP PHP error log
