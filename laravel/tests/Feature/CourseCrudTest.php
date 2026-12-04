<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_index_displays_courses_and_shared_layout(): void
    {
        $course = Course::create([
            'name' => 'Laravel Fundamentals',
            'description' => 'Learn MVC and Blade components.',
            'duration' => 8,
            'fee' => 299.99,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $response = $this->get(route('courses.index'));

        $response->assertStatus(200)
            ->assertSee('Courses')
            ->assertSee($course->name)
            ->assertSee('$299.99')
            ->assertSee('Medium')
            ->assertSee('Yes')
            ->assertSee('Training Institute')
            ->assertSee('Training Institute Management System')
            ->assertSee(route('students.index'));
    }

    public function test_courses_create_page_renders_form_and_shared_layout(): void
    {
        $response = $this->get(route('courses.create'));

        $response->assertStatus(200)
            ->assertSee('Create Course')
            ->assertSee(route('courses.store'))
            ->assertSee('Training Institute')
            ->assertSee('Training Institute Management System');
    }

    public function test_course_can_be_stored_with_active_toggle(): void
    {
        $response = $this->post(route('courses.store'), [
            'name' => 'Web Security',
            'description' => 'OWASP Top 10 overview.',
            'duration' => 6,
            'fee' => 150.50,
            'difficulty' => 'Hard',
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course Web Security created successfully!');

        $this->assertDatabaseHas('courses', [
            'name' => 'Web Security',
            'duration' => 6,
            'difficulty' => 'Hard',
            'is_active' => false,
        ]);

        $activeResponse = $this->post(route('courses.store'), [
            'name' => 'PHP Testing',
            'description' => 'Feature and unit testing.',
            'duration' => 4,
            'fee' => 99.00,
            'difficulty' => 'Easy',
            'is_active' => '1',
        ]);

        $activeResponse->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course PHP Testing created successfully!');

        $this->assertDatabaseHas('courses', [
            'name' => 'PHP Testing',
            'is_active' => true,
        ]);
    }

    public function test_course_validation_fails_for_invalid_duration_fee_and_difficulty(): void
    {
        $response = $this->from(route('courses.create'))
            ->post(route('courses.store'), [
                'name' => 'Invalid Course',
                'duration' => 0,
                'fee' => -10,
                'difficulty' => 'Impossible',
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('courses.create'))
            ->assertSessionHasErrors(['duration', 'fee', 'difficulty'])
            ->assertSessionHasInput('name', 'Invalid Course');

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_show_displays_formatted_fee_and_status(): void
    {
        $course = Course::create([
            'name' => 'Database Design',
            'description' => 'Schema design and indexing.',
            'duration' => 10,
            'fee' => 450,
            'difficulty' => 'Medium',
            'is_active' => false,
        ]);

        $response = $this->get(route('courses.show', $course));

        $response->assertStatus(200)
            ->assertSee('Course Details')
            ->assertSee('Database Design')
            ->assertSee('$450.00')
            ->assertSeeInOrder(['Active:', 'No']);
    }

    public function test_course_edit_page_displays_existing_values(): void
    {
        $course = Course::create([
            'name' => 'API Development',
            'description' => 'RESTful services.',
            'duration' => 5,
            'fee' => 199.95,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $response = $this->get(route('courses.edit', $course));

        $response->assertStatus(200)
            ->assertSee('Edit Course')
            ->assertSee('API Development')
            ->assertSee('199.95');
    }

    public function test_course_can_be_updated_including_is_active_toggle(): void
    {
        $course = Course::create([
            'name' => 'Old Course',
            'description' => 'Old description',
            'duration' => 3,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $response = $this->put(route('courses.update', $course), [
            'name' => 'Updated Course',
            'description' => 'Updated description',
            'duration' => 12,
            'fee' => 399.50,
            'difficulty' => 'Hard',
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('courses.show', $course))
            ->assertSessionHas('success', 'Course updated successfully!');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course',
            'duration' => 12,
            'difficulty' => 'Hard',
            'is_active' => false,
        ]);

        $reactivateResponse = $this->put(route('courses.update', $course), [
            'name' => 'Updated Course',
            'description' => 'Updated description',
            'duration' => 12,
            'fee' => 399.50,
            'difficulty' => 'Hard',
            'is_active' => '1',
        ]);

        $reactivateResponse->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'is_active' => true,
        ]);
    }

    public function test_course_can_be_deleted(): void
    {
        $course = Course::create([
            'name' => 'Temporary Course',
            'duration' => 2,
            'fee' => 50,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $response = $this->delete(route('courses.destroy', $course));

        $response->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course deleted successfully!');

        $this->assertDatabaseMissing('courses', [
            'id' => $course->id,
        ]);
    }

    public function test_missing_course_returns_404(): void
    {
        $this->get('/courses/99999')->assertStatus(404);
        $this->get('/courses/99999/edit')->assertStatus(404);
        $this->put('/courses/99999', [
            'name' => 'Missing',
            'duration' => 1,
            'fee' => 0,
            'difficulty' => 'Easy',
        ])->assertStatus(404);
        $this->delete('/courses/99999')->assertStatus(404);
    }
}
