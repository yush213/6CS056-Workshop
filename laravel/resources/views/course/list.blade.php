<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - TIMS</title>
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

    <main class="max-w-7xl mx-auto px-4 py-10">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-slate-800">Courses</h1>
            <a href="/courses/create" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Course
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-50 border border-green-300 text-green-800 rounded-lg px-5 py-3 mb-6 flex items-center gap-3">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white rounded-2xl shadow border border-slate-100 overflow-hidden">
            @if($courses->isEmpty())
            <div class="text-center py-16 text-slate-400">
                <svg class="w-12 h-12 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <p class="text-lg font-medium">No courses found</p>
                <p class="text-sm mt-1">Get started by adding a new course.</p>
            </div>
            @else
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Duration</th>
                        <th class="px-6 py-4">Fee</th>
                        <th class="px-6 py-4">Difficulty</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($courses as $course)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-slate-500 font-mono">{{ $course->id }}</td>
                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $course->name }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $course->duration }} weeks</td>
                        <td class="px-6 py-4 text-slate-600">${{ number_format($course->fee, 2) }}</td>
                        <td class="px-6 py-4">
                            @if($course->difficulty === 'Easy')
                                <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Easy</span>
                            @elseif($course->difficulty === 'Medium')
                                <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">Medium</span>
                            @else
                                <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Hard</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($course->is_active)
                                <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Active</span>
                            @else
                                <span class="bg-slate-100 text-slate-500 text-xs font-semibold px-2.5 py-1 rounded-full">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right flex gap-2 justify-end">
                            <a href="/courses/{{ $course->id }}" class="text-indigo-600 hover:text-indigo-800 font-medium">View</a>
                            <a href="/courses/{{ $course->id }}/edit" class="text-slate-600 hover:text-slate-800 font-medium">Edit</a>
                            <form action="/courses/{{ $course->id }}" method="POST" class="inline" onsubmit="return confirm('Delete this course?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </main>
</body>
</html>
