<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_empty_state_when_no_courses_exist(): void
    {
        $response = $this->get(route('courses.index'));

        $response->assertOk()
            ->assertViewIs('course.list')
            ->assertSee('No courses found.');
    }

    public function test_index_lists_courses_with_formatted_fee_and_status(): void
    {
        $active = Course::factory()->create([
            'name' => 'Web Architecture',
            'fee' => 299.50,
            'is_active' => true,
        ]);
        $inactive = Course::factory()->create([
            'name' => 'Legacy Systems',
            'fee' => 150.00,
            'is_active' => false,
        ]);

        $response = $this->get(route('courses.index'));

        $response->assertOk()
            ->assertViewIs('course.list')
            ->assertSee($active->name)
            ->assertSee('$299.50')
            ->assertSee('Yes')
            ->assertSee($inactive->name)
            ->assertSee('$150.00')
            ->assertSee('No');
    }

    public function test_create_displays_course_form_with_active_checked_by_default(): void
    {
        $response = $this->get(route('courses.create'));

        $response->assertOk()
            ->assertViewIs('course.create')
            ->assertSee('Create Course')
            ->assertSee('name="name"', false)
            ->assertSee('name="difficulty"', false)
            ->assertSee('checked', false);
    }

    public function test_store_creates_active_and_inactive_courses(): void
    {
        $this->post(route('courses.store'), [
            'name' => 'Laravel Basics',
            'description' => 'Introduction to MVC and Blade.',
            'duration' => 8,
            'fee' => 450.00,
            'difficulty' => 'Easy',
            'is_active' => '1',
        ])
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course Laravel Basics created successfully!');

        $activeCourse = Course::where('name', 'Laravel Basics')->firstOrFail();
        $this->assertTrue($activeCourse->is_active);

        $this->post(route('courses.store'), [
            'name' => 'Archived Course',
            'duration' => 4,
            'fee' => 0,
            'difficulty' => 'Hard',
            'is_active' => '0',
        ])
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course Archived Course created successfully!');

        $inactiveCourse = Course::where('name', 'Archived Course')->firstOrFail();
        $this->assertFalse($inactiveCourse->is_active);
    }

    public function test_store_validates_required_and_domain_rules(): void
    {
        $this->post(route('courses.store'), [])
            ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

        $this->post(route('courses.store'), [
            'name' => 'Bad Course',
            'duration' => 0,
            'fee' => -5,
            'difficulty' => 'Expert',
        ])->assertSessionHasErrors(['duration', 'fee', 'difficulty']);
    }

    public function test_show_displays_course_details_and_nullable_description_fallback(): void
    {
        $course = Course::factory()->create([
            'name' => 'Database Design',
            'description' => null,
            'fee' => 599.99,
            'difficulty' => 'Medium',
        ]);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertViewIs('course.detail')
            ->assertSee('Database Design')
            ->assertSee('$599.99')
            ->assertSee('Medium')
            ->assertSee('Not available');
    }

    public function test_edit_displays_populated_form(): void
    {
        $course = Course::factory()->create([
            'name' => 'API Design',
            'difficulty' => 'Hard',
        ]);

        $response = $this->get(route('courses.edit', $course));

        $response->assertOk()
            ->assertViewIs('course.edit')
            ->assertSee('Edit Course')
            ->assertSee($course->name);
    }

    public function test_update_modifies_course_and_toggles_is_active(): void
    {
        $course = Course::factory()->create([
            'name' => 'Old Title',
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $response = $this->put(route('courses.update', $course), [
            'name' => 'New Title',
            'description' => 'Updated syllabus',
            'duration' => 10,
            'fee' => 750.25,
            'difficulty' => 'Hard',
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('courses.show', $course))
            ->assertSessionHas('success', 'Course updated successfully!');

        $course->refresh();
        $this->assertSame('New Title', $course->name);
        $this->assertSame('Hard', $course->difficulty);
        $this->assertFalse($course->is_active);
    }

    public function test_destroy_deletes_course_and_redirects(): void
    {
        $course = Course::factory()->create();

        $response = $this->delete(route('courses.destroy', $course));

        $response->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course deleted successfully!');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_show_returns_404_for_missing_course(): void
    {
        $this->get('/courses/9999')->assertNotFound();
    }

    public function test_course_pages_render_navbar_active_state_and_footer(): void
    {
        $response = $this->get(route('courses.index'));

        $response->assertOk()
            ->assertSee('class="navbar"', false)
            ->assertSee('class="active"', false)
            ->assertSee('class="footer"', false);
    }

    public function test_invalid_submission_redirects_with_errors_and_old_input(): void
    {
        $response = $this->followingRedirects()
            ->from(route('courses.create'))
            ->post(route('courses.store'), [
                'name' => 'Partial Course',
                'duration' => 0,
                'fee' => -5,
                'difficulty' => 'Expert',
            ]);

        $response->assertOk()
            ->assertSee('Please fix the following errors:')
            ->assertSee('value="Partial Course"', false);
    }
}
