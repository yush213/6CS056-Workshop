<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_courses(): void
    {
        Course::create([
            'name' => 'Laravel APIs',
            'description' => 'Build REST APIs',
            'duration' => 12,
            'fee' => 299.50,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $this->getJson('/api/courses')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Laravel APIs')
            ->assertJsonPath('data.0.is_active', true);
    }

    public function test_can_create_course_and_validates_input(): void
    {
        $this->postJson('/api/courses', [
            'name' => '',
            'duration' => 0,
            'fee' => -5,
            'difficulty' => 'Impossible',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);

        $this->postJson('/api/courses', [
            'name' => 'Intro to PHP',
            'description' => 'Beginner course',
            'duration' => 8,
            'fee' => 150,
            'difficulty' => 'Easy',
        ])
            ->assertStatus(201)
            ->assertJsonPath('data.name', 'Intro to PHP')
            ->assertJsonPath('data.duration', 8)
            ->assertJsonPath('data.fee', '150.00')
            ->assertJsonPath('data.difficulty', 'Easy')
            ->assertJsonPath('data.is_active', true);
    }

    public function test_can_show_update_and_delete_course(): void
    {
        $course = Course::create([
            'name' => 'Advanced Laravel',
            'description' => 'Deep dive',
            'duration' => 20,
            'fee' => 500,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $this->getJson("/api/courses/{$course->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $course->id);

        $this->putJson("/api/courses/{$course->id}", [
            'name' => 'Advanced Laravel 13',
            'description' => 'Updated deep dive',
            'duration' => 24,
            'fee' => 550.25,
            'difficulty' => 'Medium',
            'is_active' => false,
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Advanced Laravel 13')
            ->assertJsonPath('data.duration', 24)
            ->assertJsonPath('data.fee', '550.25')
            ->assertJsonPath('data.is_active', false);

        $this->deleteJson("/api/courses/{$course->id}")
            ->assertStatus(204);

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        $this->getJson("/api/courses/{$course->id}")->assertStatus(404);
    }
}
