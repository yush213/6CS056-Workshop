<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $students = [
            [
                'name' => 'Alice Smith',
                'email' => 'alice.smith@example.com',
                'phone' => '012-3456789',
                'address' => '12 Jalan Ampang, 50450 Kuala Lumpur',
                'date_of_birth' => '2001-03-14',
            ],
            [
                'name' => 'Bob Tan',
                'email' => 'bob.tan@example.com',
                'phone' => '013-9876543',
                'address' => '88 Taman Sri Petaling, 57000 Kuala Lumpur',
                'date_of_birth' => '1999-11-02',
            ],
            [
                'name' => 'Chloe Lim',
                'email' => 'chloe.lim@example.com',
                'phone' => '017-2233445',
                'address' => '5 Lorong Gurney, 40200 Shah Alam',
                'date_of_birth' => '2002-07-21',
            ],
            [
                'name' => 'Daniel Wong',
                'email' => 'daniel.wong@example.com',
                'phone' => '019-5566778',
                'address' => '31 Persiaran Kayangan, 41200 Klang',
                'date_of_birth' => '2000-01-09',
            ],
            [
                'name' => 'Priya Nair',
                'email' => 'priya.nair@example.com',
                'phone' => '016-7788990',
                'address' => '7 Jalan SS2/24, 47300 Petaling Jaya',
                'date_of_birth' => '1998-05-30',
            ],
        ];

        foreach ($students as $student) {
            Student::updateOrCreate(
                ['email' => $student['email']],
                $student,
            );
        }

        $courses = [
            [
                'name' => 'PHP Fundamentals',
                'description' => 'Introduction to PHP syntax, variables, control flow and functions.',
                'duration' => 8,
                'fee' => 350.00,
                'difficulty' => 'Easy',
                'is_active' => true,
            ],
            [
                'name' => 'Laravel Web Development',
                'description' => 'Build web applications with Laravel routing, Eloquent, Blade and validation.',
                'duration' => 16,
                'fee' => 780.00,
                'difficulty' => 'Medium',
                'is_active' => true,
            ],
            [
                'name' => 'REST API Design',
                'description' => 'Design and implement RESTful APIs, including resources and authentication.',
                'duration' => 12,
                'fee' => 620.00,
                'difficulty' => 'Medium',
                'is_active' => true,
            ],
            [
                'name' => 'Advanced Laravel and Testing',
                'description' => 'Service containers, queues, events and automated feature testing.',
                'duration' => 20,
                'fee' => 980.00,
                'difficulty' => 'Hard',
                'is_active' => true,
            ],
            [
                'name' => 'Database Design with MySQL',
                'description' => 'Normalisation, indexing and query optimisation for relational databases.',
                'duration' => 10,
                'fee' => 450.00,
                'difficulty' => 'Easy',
                'is_active' => false,
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['name' => $course['name']],
                $course,
            );
        }
    }
}
