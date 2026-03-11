# 🗂️ Project Approval System
### Laravel 11 + Bootstrap 5 — Full-Stack Test Project

---

## 📋 Features Implemented

### Frontend (Bootstrap 5)
| Feature | Details |
|---|---|
| Login / Register | Auth with password strength meter, loading states, show/hide password |
| Project Submission | File uploads, real-time character validation, drag-and-drop files |
| Dashboard | Stats cards with %, Chart.js donut + line charts, full filter/sort |
| Admin Controls | Approve / Reject buttons, reason modal, bulk actions |
| Status History | Per-project audit timeline |
| Responsive Sidebar | Collapsible on mobile |

### Backend (Laravel 11)
| Feature | Details |
|---|---|
| Migrations | `users`, `projects`, `approvals`, `audit_logs` with FK constraints |
| Models | Full relationships + scopes + helpers |
| ProjectPolicy | `approve()` — admin only; `view()` — own projects for users |
| Gates | `bulk-action`, `admin-access` |
| Stored Procedure | `sp_approve_project(project_id, admin_id, OUT status)` |
| API Resources | `ProjectResource` with nested submitter, timestamps |
| API Endpoints | `GET /api/projects`, `POST /api/projects`, `PATCH /api/projects/{id}/approve` |
| Email Queue | `SendProjectNotificationJob` — submitted / approved / rejected emails |
| HTML Email Template | Dynamic variables: project name, status, timestamp, reason |
| Audit Logging | `AuditLog::record()` on every status change |
| IsAdmin Middleware | Guards all admin routes |

---

## 🚀 Quick Start

### 1. Clone & Install Dependencies
```bash
git clone <repo-url> project-approval
cd project-approval

composer install
npm install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_approval
DB_USERNAME=root
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io   # Use Mailtrap for testing
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="noreply@yourapp.com"
```

### 3. Create Database & Run Migrations + Seeder
```bash
# Create the database in MySQL first:
mysql -u root -p -e "CREATE DATABASE project_approval;"

php artisan migrate --seed
```

### 4. Install MySQL Stored Procedure
```bash
mysql -u root -p project_approval < database/migrations/sp_approve_project.sql
```

### 5. Build Frontend Assets
```bash
npm run build
# OR for development with hot reload:
npm run dev
```

### 6. Set Up Queue Worker (for email jobs)
```bash
# In a separate terminal:
php artisan queue:work

# OR run table-based queue migrations first if needed:
php artisan queue:table
php artisan migrate
```

### 7. Start the Server
```bash
php artisan serve
```

Visit `http://localhost:8000` 🎉

---

## 👤 Demo Accounts (from seeder)

| Role | Email | Password |
|---|---|---|
| **Admin** | admin@example.com | password |
| **User** | alice@example.com | password |
| **User** | bob@example.com | password |

---

## 🔗 API Endpoints

All API routes require `Authorization: Bearer {token}` (Laravel Sanctum).

```
GET    /api/projects                    List projects (filtered by role)
POST   /api/projects                    Submit new project
PATCH  /api/projects/{id}/approve       Approve project (admin only)
GET    /api/user                        Current authenticated user
```

### Submit a project (API example)
```bash
curl -X POST http://localhost:8000/api/projects \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json" \
  -F "title=My Project" \
  -F "description=A detailed project description with at least 20 characters." \
  -F "files[]=@/path/to/file.pdf"
```

### Approve via stored procedure (API)
```bash
curl -X PATCH http://localhost:8000/api/projects/1/approve \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Accept: application/json"
```

---

## 🗃️ Database Schema

```
users
  id, name, email, password, role (user|admin), created_at, updated_at

projects
  id, user_id (FK), title, description, files (JSON), status (pending|approved|rejected),
  rejection_reason, created_at, updated_at

approvals
  id, project_id (FK), admin_id (FK → users), action (approved|rejected),
  reason, created_at, updated_at

audit_logs
  id, user_id (FK nullable), project_id (FK nullable), action,
  description, ip_address, created_at, updated_at
```

---

## 🔧 Stored Procedure

```sql
CALL sp_approve_project(project_id, admin_id, @status);
SELECT @status; -- 'success' | 'failure' | 'not_found_or_already_processed'
```

In Laravel:
```php
DB::statement('CALL sp_approve_project(?, ?, @status)', [$projectId, auth()->id()]);
$result = DB::select('SELECT @status AS status');
// $result[0]->status === 'success'
```

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/LoginController.php
│   │   ├── Auth/RegisterController.php
│   │   ├── Api/ProjectController.php       ← API endpoints
│   │   ├── DashboardController.php
│   │   └── ProjectController.php           ← Web CRUD + approve/reject
│   ├── Middleware/IsAdmin.php
│   └── Resources/ProjectResource.php       ← API resource transformer
├── Jobs/SendProjectNotificationJob.php     ← Queued email job
├── Mail/ProjectStatusMail.php
├── Models/ User, Project, Approval, AuditLog
├── Policies/ProjectPolicy.php
└── Providers/AppServiceProvider.php        ← Gate & Policy registration

database/
├── migrations/  (users, projects, approvals, audit_logs)
├── migrations/sp_approve_project.sql
└── seeders/DatabaseSeeder.php

resources/views/
├── layouts/ (app.blade.php, auth.blade.php)
├── auth/ (login, register)
├── dashboard/index.blade.php
├── projects/ (create, show)
├── emails/project-status.blade.php
└── welcome.blade.php
```

---

## ✅ Evaluation Checklist

- [x] Full-Stack: Laravel backend + Bootstrap 5 frontend
- [x] MVC architecture with SOLID principles
- [x] Queued jobs for email performance
- [x] Gate/Policy for role-based authorization
- [x] MySQL stored procedure with OUT parameter
- [x] API Resources with proper JSON transformation
- [x] Secure file uploads (type/size validation)
- [x] Input validation (Form Requests + API validation)
- [x] Audit logging on all status changes
- [x] Bulk admin actions
- [x] Filter + sort + pagination on dashboard
- [x] Real-time form validation (JS)
- [x] Password strength meter
- [x] Loading states & toast notifications
- [x] Responsive design (mobile sidebar)
