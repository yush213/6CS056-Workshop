<x-layouts.app title="Edit Course">
    <h1>Edit Course</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <x-courses.form :course="$course" />

        <div class="actions-bar">
            <button type="submit" class="btn">Update Course</button>
            <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</x-layouts.app>
