<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_index_displays_students_and_shared_layout(): void
    {
        $student = Student::create([
            'name' => 'Alice Johnson',
            'email' => 'alice@example.com',
            'phone' => '07123456789',
            'address' => '10 Downing Street',
            'date_of_birth' => '2000-05-15',
        ]);

        $response = $this->get(route('students.index'));

        $response->assertStatus(200)
            ->assertSee('Students')
            ->assertSee($student->name)
            ->assertSee($student->email)
            ->assertSee($student->phone)
            ->assertSee('Training Institute')
            ->assertSee('Training Institute Management System')
            ->assertSee(route('courses.index'));
    }

    public function test_students_create_page_renders_form_and_shared_layout(): void
    {
        $response = $this->get(route('students.create'));

        $response->assertStatus(200)
            ->assertSee('Create Student')
            ->assertSee(route('students.store'))
            ->assertSee('Training Institute')
            ->assertSee('Training Institute Management System');
    }

    public function test_student_can_be_stored(): void
    {
        $payload = [
            'name' => 'Bob Smith',
            'email' => 'bob@example.com',
            'phone' => '07987654321',
            'address' => '221B Baker Street',
            'date_of_birth' => '1999-03-10',
        ];

        $response = $this->post(route('students.store'), $payload);

        $response->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student Bob Smith created successfully!');

        $this->assertDatabaseHas('students', [
            'name' => 'Bob Smith',
            'email' => 'bob@example.com',
            'phone' => '07987654321',
        ]);
    }

    public function test_student_store_validation_fails_and_flashes_old_input(): void
    {
        $response = $this->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'phone' => '',
                'address' => 'Keep This Address',
            ]);

        $response->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['name', 'email', 'phone'])
            ->assertSessionHasInput('email', 'not-an-email')
            ->assertSessionHasInput('address', 'Keep This Address');

        $this->assertDatabaseCount('students', 0);
    }

    public function test_duplicate_email_is_rejected_on_create(): void
    {
        Student::create([
            'name' => 'Existing Student',
            'email' => 'duplicate@example.com',
            'phone' => '07000000001',
        ]);

        $response = $this->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => 'Another Student',
                'email' => 'duplicate@example.com',
                'phone' => '07000000002',
            ]);

        $response->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['email']);

        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_show_displays_details_and_formatted_date(): void
    {
        $student = Student::create([
            'name' => 'Charlie Brown',
            'email' => 'charlie@example.com',
            'phone' => '07111222333',
            'address' => '123 Maple Road',
            'date_of_birth' => '2001-08-20',
        ]);

        $response = $this->get(route('students.show', $student));

        $response->assertStatus(200)
            ->assertSee('Student Details')
            ->assertSee('Charlie Brown')
            ->assertSee('charlie@example.com')
            ->assertSee('20 Aug 2001')
            ->assertSee((string) $student->age);
    }

    public function test_student_edit_page_displays_existing_values(): void
    {
        $student = Student::create([
            'name' => 'Diana Prince',
            'email' => 'diana@example.com',
            'phone' => '07444555666',
            'date_of_birth' => '1998-01-15',
        ]);

        $response = $this->get(route('students.edit', $student));

        $response->assertStatus(200)
            ->assertSee('Edit Student')
            ->assertSee('Diana Prince')
            ->assertSee('diana@example.com')
            ->assertSee('1998-01-15');
    }

    public function test_student_can_be_updated_keeping_own_email(): void
    {
        $student = Student::create([
            'name' => 'Evan Wright',
            'email' => 'evan@example.com',
            'phone' => '07555666777',
        ]);

        $response = $this->put(route('students.update', $student), [
            'name' => 'Evan Wright Updated',
            'email' => 'evan@example.com',
            'phone' => '07555666888',
            'address' => '45 Oak Avenue',
            'date_of_birth' => '2002-11-05',
        ]);

        $response->assertRedirect(route('students.show', $student))
            ->assertSessionHas('success', 'Student updated successfully!');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Evan Wright Updated',
            'email' => 'evan@example.com',
            'phone' => '07555666888',
        ]);
    }

    public function test_student_update_rejects_other_students_email(): void
    {
        $first = Student::create([
            'name' => 'First Student',
            'email' => 'first@example.com',
            'phone' => '07111111111',
        ]);

        $second = Student::create([
            'name' => 'Second Student',
            'email' => 'second@example.com',
            'phone' => '07222222222',
        ]);

        $response = $this->from(route('students.edit', $second))
            ->put(route('students.update', $second), [
                'name' => 'Second Student',
                'email' => $first->email,
                'phone' => '07222222222',
            ]);

        $response->assertRedirect(route('students.edit', $second))
            ->assertSessionHasErrors(['email']);

        $this->assertDatabaseHas('students', [
            'id' => $second->id,
            'email' => 'second@example.com',
        ]);
    }

    public function test_student_can_be_deleted(): void
    {
        $student = Student::create([
            'name' => 'Frank Castle',
            'email' => 'frank@example.com',
            'phone' => '07666777888',
        ]);

        $response = $this->delete(route('students.destroy', $student));

        $response->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student deleted successfully!');

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }

    public function test_missing_student_returns_404(): void
    {
        $this->get('/students/99999')->assertStatus(404);
        $this->get('/students/99999/edit')->assertStatus(404);
        $this->put('/students/99999', [
            'name' => 'Nobody',
            'email' => 'nobody@example.com',
            'phone' => '07000000000',
        ])->assertStatus(404);
        $this->delete('/students/99999')->assertStatus(404);
    }
}
