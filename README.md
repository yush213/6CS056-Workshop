# Workshop 2 - Training Institute Management System (MVC & Blade Components)

## Overview
This project builds on **Workshop 1** for the Training Institute Management System and implements **Workshop 2: MVC Refactor & Blade Components**.

It manages two independent resources:
1. **Student** (`students` table)
2. **Course** (`courses` table)

Each resource provides full **CRUD** operations organized using MVC and DRY principles:
- **Controllers & Resource Routes:** `App\Http\Controllers\StudentController` and `App\Http\Controllers\CourseController` registered via `Route::resource()` in `laravel/routes/web.php`, using route model binding and centralized `rules()` validation.
- **Models:** `App\Models\Student` (`date_of_birth` date cast and `age` accessor) and `App\Models\Course` (`is_active`, `duration`, and `fee` casts).
- **Blade Components & Shared Forms:**
  - Layout: `resources/views/components/layouts/app.blade.php` (`<x-layouts.app>`)
  - Navigation & Footer: `navbar.blade.php` (`<x-navbar />`), `footer.blade.php` (`<x-footer />`)
  - UI & Form Components: `alert.blade.php`, `delete-form.blade.php`, `form-input.blade.php`, `form-textarea.blade.php`
  - Shared Resource Forms: `components/students/form.blade.php` (`<x-students.form>`) and `components/courses/form.blade.php` (`<x-courses.form>`)
  - Styling: `public/css/app.css`

---

## Database Configuration

In `laravel/.env` (configured for SQLite by default for local development, or MySQL `WorkshopDB`):
```env
DB_CONNECTION=sqlite
DB_DATABASE=/home/yush/6CS056/6CS056-Workshop/laravel/database/database.sqlite
```

If using MySQL instead:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=WorkshopDB
DB_USERNAME=root
DB_PASSWORD=
```

---

## How to Run Migrations & Tests

From your Laravel project root (`~/6CS056/6CS056-Workshop/laravel`):
```bash
php artisan migrate
php artisan route:list --except-vendor
php artisan test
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

## Git Commit & Push (Workshop 2 - Step 17)

```bash
cd ~/6CS056/6CS056-Workshop
git status
git add .
git commit -m "Complete Workshop 2 MVC refactor with Blade components"
git push origin Workshop2
```
