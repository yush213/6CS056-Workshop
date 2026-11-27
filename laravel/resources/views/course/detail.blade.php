<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->name }} - TIMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
    <nav class="bg-indigo-700 shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/" class="text-white text-2xl font-bold tracking-wide">TIMS</a>
            <div class="flex gap-6">
                <a href="/students" class="text-indigo-100 hover:text-white font-medium transition">Students</a>
                <a href="/courses" class="text-white font-semibold border-b-2 border-white pb-0.5">Courses</a>
            </div>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold text-slate-800 mb-8">{{ $course->name }}</h1>

        <div class="bg-white rounded-2xl shadow border border-slate-100 overflow-hidden mb-6">
            <div class="divide-y divide-slate-100">
                <div class="flex px-6 py-4">
                    <span class="w-40 text-sm font-medium text-slate-500">ID</span>
                    <span class="text-slate-800 font-mono">{{ $course->id }}</span>
                </div>
                <div class="flex px-6 py-4">
                    <span class="w-40 text-sm font-medium text-slate-500">Name</span>
                    <span class="text-slate-800 font-semibold">{{ $course->name }}</span>
                </div>
                <div class="flex px-6 py-4">
                    <span class="w-40 text-sm font-medium text-slate-500">Description</span>
                    <span class="text-slate-800">{{ $course->description }}</span>
                </div>
                <div class="flex px-6 py-4">
                    <span class="w-40 text-sm font-medium text-slate-500">Duration</span>
                    <span class="text-slate-800">{{ $course->duration }} weeks</span>
                </div>
                <div class="flex px-6 py-4">
                    <span class="w-40 text-sm font-medium text-slate-500">Fee</span>
                    <span class="text-slate-800">${{ number_format($course->fee, 2) }}</span>
                </div>
                <div class="flex px-6 py-4 items-center">
                    <span class="w-40 text-sm font-medium text-slate-500">Difficulty</span>
                    @if($course->difficulty === 'Easy')
                        <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Easy</span>
                    @elseif($course->difficulty === 'Medium')
                        <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">Medium</span>
                    @else
                        <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Hard</span>
                    @endif
                </div>
                <div class="flex px-6 py-4 items-center">
                    <span class="w-40 text-sm font-medium text-slate-500">Status</span>
                    @if($course->is_active)
                        <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Active</span>
                    @else
                        <span class="bg-slate-100 text-slate-500 text-xs font-semibold px-2.5 py-1 rounded-full">Inactive</span>
                    @endif
                </div>
                <div class="flex px-6 py-4">
                    <span class="w-40 text-sm font-medium text-slate-500">Created At</span>
                    <span class="text-slate-800">{{ $course->created_at }}</span>
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="/courses/{{ $course->id }}/edit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">Edit</a>
            <a href="/courses" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2.5 rounded-lg transition">Back to Courses</a>
            <form action="/courses/{{ $course->id }}" method="POST" class="inline ml-auto" onsubmit="return confirm('Are you sure you want to delete this course?')">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-2.5 rounded-lg transition">Delete</button>
            </form>
        </div>
    </main>
</body>
</html>
