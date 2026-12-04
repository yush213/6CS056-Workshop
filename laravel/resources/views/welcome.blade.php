<x-layouts.app title="Home">
    <h1>Training Institute Management System</h1>
    <p class="subtitle">Workshop 2 - MVC Refactor &amp; Blade Components</p>

    <div class="card-grid">
        <div class="card">
            <h2>Manage Students</h2>
            <p>Create, view, update, and delete training institute student records with validation and session notifications.</p>
            <a href="{{ route('students.index') }}" class="btn">View Students</a>
            <a href="{{ route('students.create') }}" class="btn btn-secondary">+ New Student</a>
        </div>

        <div class="card">
            <h2>Manage Courses</h2>
            <p>Create, view, update, and delete institute courses with duration, fee, difficulty, and status tracking.</p>
            <a href="{{ route('courses.index') }}" class="btn">View Courses</a>
            <a href="{{ route('courses.create') }}" class="btn btn-secondary">+ New Course</a>
        </div>
    </div>
</x-layouts.app>
