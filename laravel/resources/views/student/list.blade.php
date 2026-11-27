<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - TIMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
    <nav class="bg-indigo-700 shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/" class="text-white text-2xl font-bold tracking-wide">TIMS</a>
            <div class="flex gap-6">
                <a href="/students" class="text-white font-semibold border-b-2 border-white pb-0.5">Students</a>
                <a href="/courses" class="text-indigo-100 hover:text-white font-medium transition">Courses</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-10">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-slate-800">Students</h1>
            <a href="/students/create" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Student
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-50 border border-green-300 text-green-800 rounded-lg px-5 py-3 mb-6 flex items-center gap-3">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white rounded-2xl shadow border border-slate-100 overflow-hidden">
            @if($students->isEmpty())
            <div class="text-center py-16 text-slate-400">
                <svg class="w-12 h-12 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <p class="text-lg font-medium">No students found</p>
                <p class="text-sm mt-1">Get started by adding a new student.</p>
            </div>
            @else
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4">Date of Birth</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($students as $student)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-slate-500 font-mono">{{ $student->id }}</td>
                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $student->name }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $student->email }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $student->phone }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $student->date_of_birth }}</td>
                        <td class="px-6 py-4 text-right flex gap-2 justify-end">
                            <a href="/students/{{ $student->id }}" class="text-indigo-600 hover:text-indigo-800 font-medium">View</a>
                            <a href="/students/{{ $student->id }}/edit" class="text-slate-600 hover:text-slate-800 font-medium">Edit</a>
                            <form action="/students/{{ $student->id }}" method="POST" class="inline" onsubmit="return confirm('Delete this student?')">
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
