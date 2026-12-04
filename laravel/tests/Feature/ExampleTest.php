<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Training Institute Management System')
            ->assertSee('class="navbar"', false)
            ->assertSee('class="footer"', false)
            ->assertSee(route('students.index'), false)
            ->assertSee(route('students.create'), false)
            ->assertSee(route('courses.index'), false)
            ->assertSee(route('courses.create'), false);
    }
}
