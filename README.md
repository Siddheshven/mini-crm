# Mini CRM System – Laravel 11

A portfolio-level CRM project built with Laravel 11, Blade, Bootstrap, and MySQL.

---

## 🚀 Quick Start

```bash
# 1. Clone or navigate to the project
cd c:\wamp64\www\mini-crm

# 2. Install PHP dependencies
composer install

# 3. Copy and configure environment
copy .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Create the MySQL database (in MySQL or phpMyAdmin)
#    CREATE DATABASE mini_crm;

# 6. Update .env with your DB credentials:
#    DB_DATABASE=mini_crm
#    DB_USERNAME=root
#    DB_PASSWORD=

# 7. Run migrations and seed the admin user
php artisan migrate --seed

# 8. Create the storage symlink (for project image uploads)
php artisan storage:link

# 9. Start the dev server
php artisan serve
```

Open: **http://localhost:8000**

---

## 🔐 Default Credentials

| Role     | Email                    | Password   |
|----------|--------------------------|------------|
| Admin    | admin@minicrm.com        | password   |
| Employee | employee@minicrm.com     | password   |

---

## ✨ Features

### Admin Panel
- **Dashboard** – 3 quick-action cards
- **Projects** – Create, edit, delete, view, search; image upload; auto-calculated timeline
- **Employees** – Full CRUD with Employee ID, mobile, and password management
- **Assignments** – Assign multiple employees to a project; email notification on assign; edit/remove
- **Chat** – Per-project chat, accessible by admin and assigned employees

### Employee Panel
- View only personally assigned projects
- See teammates on the same project
- Chat with project team

---

## 🗂 Project Structure (Key Files)

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ProjectController.php
│   │   ├── EmployeeController.php
│   │   ├── AssignmentController.php
│   │   ├── ChatController.php
│   │   └── EmployeePanelController.php
│   └── Middleware/
│       └── AdminMiddleware.php
├── Mail/
│   └── AssignmentMail.php
└── Models/
    ├── User.php
    ├── Project.php
    └── Message.php

database/
├── migrations/
│   ├── ..._create_users_table.php      (+ role, mobile, employee_id)
│   ├── ..._create_projects_table.php
│   ├── ..._create_project_user_table.php  (pivot: remark)
│   └── ..._create_messages_table.php
└── seeders/
    └── DatabaseSeeder.php

resources/views/
├── layouts/app.blade.php
├── auth/login.blade.php
├── dashboard/index.blade.php
├── projects/{index,create,edit,show}.blade.php
├── employees/{index,create,edit,show}.blade.php
├── assignments/{index,create,edit}.blade.php
├── employee/panel.blade.php
├── chat/index.blade.php
└── emails/assignment.blade.php
```

---

## 📧 Email Notifications

Set up SMTP in `.env` to send real emails when assigning employees:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="crm@minicrm.com"
MAIL_FROM_NAME="Mini CRM"
```

If no SMTP is configured, the default `MAIL_MAILER=log` will write emails to `storage/logs/laravel.log`.

---

## 💡 Key Design Decisions

| Feature | Approach |
|---|---|
| Timeline | Auto-calculated in `Project::booted()` using Carbon `diffInDays` |
| Role Guard | `AdminMiddleware` checks `user->role === 'admin'` |
| Many-to-Many | `project_user` pivot with `remark` via `withPivot()` |
| Image Upload | Stored to `storage/app/public/projects/` via `storage:link` |
| Chat Access | Controllers verify user is assigned (or admin) before allowing access |
| Email | Fails silently so assignment still proceeds if SMTP is not configured |
