<x-layouts.app title="Course Details">
    <h1>Course Details</h1>

    <div class="detail-list">
        <p>
            <strong>ID:</strong>
            {{ $course->id }}
        </p>
        <p>
            <strong>Name:</strong>
            {{ $course->name }}
        </p>
        <p>
            <strong>Description:</strong>
            {{ $course->description ?? 'Not available' }}
        </p>
        <p>
            <strong>Duration (weeks):</strong>
            {{ $course->duration }}
        </p>
        <p>
            <strong>Fee:</strong>
            ${{ number_format((float) $course->fee, 2) }}
        </p>
        <p>
            <strong>Difficulty:</strong>
            {{ $course->difficulty }}
        </p>
        <p>
            <strong>Active:</strong>
            {{ $course->is_active ? 'Yes' : 'No' }}
        </p>
    </div>

    <div class="actions-bar">
        <a href="{{ route('courses.edit', $course) }}" class="btn">Edit Course</a>
        <x-delete-form :action="route('courses.destroy', $course)" />
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
    </div>
</x-layouts.app>
