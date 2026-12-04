<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <div class="actions-bar">
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration (weeks)</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>${{ number_format((float) $course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="table-actions">
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary btn-sm">
                            View
                        </a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm">
                            Edit
                        </a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>
