<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TIMS - Training Institute Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
    <nav class="bg-indigo-700 shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/" class="text-white text-2xl font-bold tracking-wide">TIMS</a>
            <div class="flex gap-6">
                <a href="/students" class="text-indigo-100 hover:text-white font-medium transition">Students</a>
                <a href="/courses" class="text-indigo-100 hover:text-white font-medium transition">Courses</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-16">
        <div class="text-center mb-16">
            <h1 class="text-5xl font-extrabold text-indigo-700 mb-4">Training Institute Management System</h1>
            <p class="text-xl text-slate-500 max-w-2xl mx-auto">A modern platform to manage your students and courses with ease and efficiency.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!-- Students Card -->
            <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center text-center border border-slate-100 hover:shadow-xl transition">
                <div class="bg-indigo-100 rounded-full p-5 mb-5">
                    <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-800 mb-2">Students</h2>
                <p class="text-slate-500 mb-6">Manage student profiles, enrolments, and contact information all in one place.</p>
                <a href="/students" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">View Students</a>
            </div>

            <!-- Courses Card -->
            <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center text-center border border-slate-100 hover:shadow-xl transition">
                <div class="bg-indigo-100 rounded-full p-5 mb-5">
                    <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-800 mb-2">Courses</h2>
                <p class="text-slate-500 mb-6">Create and manage courses, set difficulty levels, fees, and track active offerings.</p>
                <a href="/courses" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">View Courses</a>
            </div>
        </div>
    </main>
</body>
</html>
