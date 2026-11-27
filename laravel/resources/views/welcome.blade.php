<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Training Institute Management System - Workshop 1</title>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .container {
            max-width: 800px;
            width: 100%;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            padding: 32px;
        }
        h1 {
            color: #0f172a;
            margin-top: 0;
            font-size: 28px;
        }
        p.subtitle {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 28px;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 24px;
            background-color: #f8fafc;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        }
        .card h2 {
            margin-top: 0;
            font-size: 20px;
            color: #1e293b;
        }
        .card p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            margin-right: 8px;
        }
        .btn:hover {
            background-color: #1d4ed8;
        }
        .btn-secondary {
            background-color: #e2e8f0;
            color: #334155;
        }
        .btn-secondary:hover {
            background-color: #cbd5e1;
        }
        .info-box {
            margin-top: 32px;
            padding: 16px;
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            border-radius: 4px;
            font-size: 14px;
            color: #1e40af;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Training Institute Management System</h1>
        <p class="subtitle">Workshop 1 - Foundation &amp; CRUD Operations</p>

        <div class="card-grid">
            <div class="card">
                <h2>Manage Students</h2>
                <p>Create, view, update, and delete training institute student records with validation and session notifications.</p>
                <a href="/students" class="btn">View Students</a>
                <a href="/students/create" class="btn btn-secondary">+ New Student</a>
            </div>

            <div class="card">
                <h2>Manage Courses</h2>
                <p>Create, view, update, and delete institute courses with duration, fee, difficulty, and status tracking.</p>
                <a href="/courses" class="btn">View Courses</a>
                <a href="/courses/create" class="btn btn-secondary">+ New Course</a>
            </div>
        </div>

        <div class="info-box">
            <strong>Workshop 1 Checklist:</strong>
            <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                <li>Student Model, Migrations, and full CRUD operations (List, Create, Show, Edit, Delete).</li>
                <li>Course Model, Migrations, and full CRUD operations (List, Create, Show, Edit, Delete).</li>
                <li>Validation rules for both models (including unique email with update ignore).</li>
                <li>Method spoofing (@method('PUT') and @method('DELETE')) and CSRF protection (@csrf).</li>
            </ul>
        </div>
    </div>
</body>
</html>
