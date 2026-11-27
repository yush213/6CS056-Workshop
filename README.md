# Workshop 1 - Training Institute Management System

## Overview
This project establishes the foundation for the Training Institute Management System as specified in **Workshop 1-1.pdf**.

It implements two independent resources:
1. **Student** (`students` table)
2. **Course** (`courses` table)

Each resource provides full **CRUD** operations:
- **C**reate: Form view (`create.blade.php`), POST route, request validation, database insertion, and session flash message redirect.
- **R**ead: List view (`list.blade.php`) with table, Detail view (`detail.blade.php`) with single-record display.
- **U**pdate: Edit form (`edit.blade.php`), PUT route (method spoofing with `@method('PUT')`), unique validation ignore rules, record update.
- **D**elete: Inline form with `@method('DELETE')`, DELETE route, database deletion, and redirect with success message.

---

## Database Configuration

In `laravel/.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=WorkshopDB
DB_USERNAME=root
DB_PASSWORD=
```

To create the database in MySQL:
```sql
CREATE DATABASE WorkshopDB;
```

---

## How to Run Migrations

From your Laravel project root (`~/6CS056/6CS056-Workshop/laravel`):
```bash
php artisan migrate
```

Migrations included:
- `database/migrations/2026_09_21_000001_create_students_table.php`
- `database/migrations/2026_09_21_000002_create_courses_table.php`

---

## How to Start the Development Server

```bash
cd ~/6CS056/6CS056-Workshop/laravel
php artisan serve
```
Then visit:
- Application Home: [http://127.0.0.1:8000](http://127.0.0.1:8000)
- Students List: [http://127.0.0.1:8000/students](http://127.0.0.1:8000/students)
- Create Student: [http://127.0.0.1:8000/students/create](http://127.0.0.1:8000/students/create)
- Courses List: [http://127.0.0.1:8000/courses](http://127.0.0.1:8000/courses)
- Create Course: [http://127.0.0.1:8000/courses/create](http://127.0.0.1:8000/courses/create)

---

## Git Commit & Push (Step 16)

```bash
cd ~/6CS056/6CS056-Workshop
git status
git add .
git commit -m "Complete Workshop 1 CRUD"
git push origin Workshop1
```
