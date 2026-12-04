<?php

namespace Tests\Feature;

use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_index_displays_empty_state_when_no_students_exist(): void
    {
        $response = $this->get(route('students.index'));

        $response->assertOk()
            ->assertViewIs('student.list')
            ->assertSee('No students found.');
    }

    public function test_index_lists_students(): void
    {
        $student = Student::factory()->create([
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'phone' => '07123456789',
        ]);

        $response = $this->get(route('students.index'));

        $response->assertOk()
            ->assertViewIs('student.list')
            ->assertSee($student->name)
            ->assertSee($student->email)
            ->assertSee($student->phone);
    }

    public function test_create_displays_student_form(): void
    {
        $response = $this->get(route('students.create'));

        $response->assertOk()
            ->assertViewIs('student.create')
            ->assertSee('Create Student')
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="phone"', false);
    }

    public function test_store_creates_student_and_redirects(): void
    {
        $payload = [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '07987654321',
            'address' => '123 Main Street',
            'date_of_birth' => '2001-03-15',
        ];

        $response = $this->post(route('students.store'), $payload);

        $response->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student Jane Doe created successfully!');

        $this->assertDatabaseHas('students', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '07987654321',
        ]);
    }

    public function test_store_validates_required_fields_and_email_rules(): void
    {
        $existing = Student::factory()->create(['email' => 'taken@example.com']);

        $this->post(route('students.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->post(route('students.store'), [
            'name' => 'Invalid Email User',
            'email' => 'not-an-email',
            'phone' => '07111222333',
        ])->assertSessionHasErrors(['email']);

        $this->post(route('students.store'), [
            'name' => 'Duplicate Email User',
            'email' => $existing->email,
            'phone' => '07111222333',
        ])->assertSessionHasErrors(['email']);
    }

    public function test_show_displays_student_details_and_nullable_fallbacks(): void
    {
        Carbon::setTestNow('2026-12-04');

        $studentWithDob = Student::factory()->create([
            'name' => 'Bob Builder',
            'date_of_birth' => '2000-01-10',
        ]);

        $this->get(route('students.show', $studentWithDob))
            ->assertOk()
            ->assertViewIs('student.detail')
            ->assertSee('Bob Builder')
            ->assertSee('26');

        $studentMinimal = Student::factory()->create([
            'address' => null,
            'date_of_birth' => null,
        ]);

        $this->get(route('students.show', $studentMinimal))
            ->assertOk()
            ->assertSee('Not available');
    }

    public function test_edit_displays_populated_form(): void
    {
        $student = Student::factory()->create([
            'name' => 'Charlie Brown',
            'email' => 'charlie@example.com',
        ]);

        $response = $this->get(route('students.edit', $student));

        $response->assertOk()
            ->assertViewIs('student.edit')
            ->assertSee('Edit Student')
            ->assertSee($student->name)
            ->assertSee($student->email);
    }

    public function test_update_modifies_student_and_ignores_own_email_uniqueness(): void
    {
        $student = Student::factory()->create([
            'name' => 'Original Name',
            'email' => 'same@example.com',
            'phone' => '07000000001',
        ]);
        $other = Student::factory()->create(['email' => 'other@example.com']);

        $this->put(route('students.update', $student), [
            'name' => 'Updated Name',
            'email' => 'same@example.com',
            'phone' => '07000000002',
            'address' => '456 Updated Ave',
            'date_of_birth' => '1999-07-20',
        ])
            ->assertRedirect(route('students.show', $student))
            ->assertSessionHas('success', 'Student updated successfully!');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Name',
            'phone' => '07000000002',
        ]);

        $this->put(route('students.update', $student), [
            'name' => 'Updated Name',
            'email' => $other->email,
            'phone' => '07000000002',
        ])->assertSessionHasErrors(['email']);
    }

    public function test_destroy_deletes_student_and_redirects(): void
    {
        $student = Student::factory()->create();

        $response = $this->delete(route('students.destroy', $student));

        $response->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student deleted successfully!');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_show_returns_404_for_missing_student(): void
    {
        $this->get('/students/9999')->assertNotFound();
    }

    public function test_student_pages_render_navbar_active_state_and_footer(): void
    {
        $response = $this->get(route('students.index'));

        $response->assertOk()
            ->assertSee('class="navbar"', false)
            ->assertSee('class="active"', false)
            ->assertSee('class="footer"', false);
    }

    public function test_invalid_submission_redirects_with_errors_and_old_input(): void
    {
        $response = $this->followingRedirects()
            ->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => 'Partial Student',
                'email' => 'bad-email',
                'phone' => '',
            ]);

        $response->assertOk()
            ->assertSee('Please fix the following errors:')
            ->assertSee('value="Partial Student"', false);
    }
}
