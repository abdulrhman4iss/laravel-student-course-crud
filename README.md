# Laravel Project — Students & Courses CRUD

Dr. Maryam's assignment: CRUD operations for **Student**, **Course** and **Enrollment**, search,
validation for all fields with error handling, Factory & Seeder, CSS for the views
(one CSS file: `public/css/app.css`, included in all views), plus **Authentication**
(Login / Logout) and **Authorization** with three roles.
Database: **SQLite**.

## Authentication & Authorization (3 users, 3 roles)

No ready-made users are seeded — **you create the users yourself**:

1. Run `php artisan migrate` then `php artisan serve`, open http://127.0.0.1:8000
2. You are sent to **Login**. If no user exists yet, click
   **«إنشاء أول حساب Admin»** (`/setup`) and choose your own name, email and
   password. This page works **once only** and then closes.
3. As Admin, open **👥 Users → Add User** and create the other users with the
   names/emails/passwords you choose, picking each one's role.

| Role | Permissions |
|---|---|
| **Admin** | Full CRUD on Students, Courses and Enrollments + manage Users |
| **Teacher** | View everything; add/edit Students and Enrollments; Courses view-only; **no Delete** |
| **Viewer** | View lists and search only — no add/edit/delete |

Permissions are enforced on the server (role middleware + Gates) and in the
interface: each role sees different links and buttons (e.g. only Admin sees
**Users** and Delete buttons, Viewer sees no Add/Edit buttons).
Guests are redirected to Login; a forbidden page returns **403**.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Then open http://127.0.0.1:8000

Notes:
- `.env` uses `DB_CONNECTION=sqlite`; the database file is `database/database.sqlite`
  (created automatically by the migrate command if missing — or create it with
  `touch database/database.sqlite` on Linux/macOS).
- Seeder creates 20 courses, 20 students and 40 enrollments (two courses per student) using factories.
- For course images to display after upload: `php artisan storage:link`

## Pages

- `/` Home
- `/student` Students list + search, `/student/add` add, edit/delete from the list
- `/course` Courses list + search and enrolled/capacity status, `/course/add` add, edit/delete from the list
- `/enrollment` Enrollments list + search, `/enrollment/add` enroll one student in multiple courses, edit/delete from the list; full courses and duplicate enrollments are rejected
- `/login` Login (Remember me supported), Logout button in the navbar
- `/setup` create the first Admin (only while no user exists)
- `/users` Admin only: create/edit/delete users and choose their roles
