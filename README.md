# Laravel Project — Students & Courses CRUD

Dr. Maryam's assignment: CRUD operations for **Student**, **Course** and **Enrollment**, search,
validation for all fields with error handling, Factory & Seeder, and CSS for the views
(one CSS file: `public/css/app.css`, included in all views).
Database: **SQLite**.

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
