<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_students(): void
    {
        Student::create([
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'phone' => '1234567890',
            'address' => '123 Main St',
            'date_of_birth' => '2000-01-15',
        ]);

        $response = $this->getJson('/api/students');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.email', 'alice@example.com')
            ->assertJsonPath('data.0.date_of_birth', '2000-01-15');
    }

    public function test_can_create_student_and_validates_input(): void
    {
        $invalid = $this->postJson('/api/students', [
            'name' => '',
            'email' => 'not-an-email',
        ]);

        $invalid->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        $response = $this->postJson('/api/students', [
            'name' => 'Bob Jones',
            'email' => 'bob@example.com',
            'phone' => '9876543210',
            'address' => '456 Oak Ave',
            'date_of_birth' => '2001-05-10',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Bob Jones')
            ->assertJsonPath('data.email', 'bob@example.com')
            ->assertJsonPath('data.date_of_birth', '2001-05-10');

        $this->assertDatabaseHas('students', ['email' => 'bob@example.com']);
    }

    public function test_can_show_update_and_delete_student(): void
    {
        $student = Student::create([
            'name' => 'Charlie',
            'email' => 'charlie@example.com',
            'phone' => '5550001111',
        ]);

        $other = Student::create([
            'name' => 'Dana',
            'email' => 'dana@example.com',
            'phone' => '5550002222',
        ]);

        $this->getJson("/api/students/{$student->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $student->id)
            ->assertJsonPath('data.age', null);

        $this->putJson("/api/students/{$student->id}", [
            'name' => 'Charlie Updated',
            'email' => 'charlie@example.com',
            'phone' => '5550009999',
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Charlie Updated')
            ->assertJsonPath('data.phone', '5550009999');

        $this->putJson("/api/students/{$student->id}", [
            'name' => 'Charlie Conflict',
            'email' => $other->email,
            'phone' => '5550009999',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        $this->deleteJson("/api/students/{$student->id}")
            ->assertStatus(204);

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->getJson("/api/students/{$student->id}")->assertStatus(404);
    }
}
