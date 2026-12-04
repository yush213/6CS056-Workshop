<?php

namespace Tests\Unit;

use App\Models\Course;
use Tests\TestCase;

class CourseTest extends TestCase
{
    public function test_course_casts_attributes_correctly(): void
    {
        $course = new Course([
            'duration' => '12',
            'fee' => '199.5',
            'is_active' => 1,
        ]);

        $this->assertIsInt($course->duration);
        $this->assertSame(12, $course->duration);

        $this->assertSame('199.50', $course->fee);

        $this->assertIsBool($course->is_active);
        $this->assertTrue($course->is_active);
    }
}
