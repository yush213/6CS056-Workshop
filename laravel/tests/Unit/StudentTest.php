<?php

namespace Tests\Unit;

use App\Models\Student;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Tests\TestCase;

class StudentTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_date_of_birth_is_cast_to_carbon_date(): void
    {
        $student = new Student([
            'date_of_birth' => '2000-05-10',
        ]);

        $this->assertInstanceOf(CarbonInterface::class, $student->date_of_birth);
        $this->assertSame('2000-05-10', $student->date_of_birth->format('Y-m-d'));
    }

    public function test_age_accessor_computes_age_from_date_of_birth(): void
    {
        Carbon::setTestNow('2026-12-04');

        $student = new Student([
            'date_of_birth' => '2000-05-10',
        ]);

        $this->assertSame(26, $student->age);
    }

    public function test_age_accessor_returns_null_when_date_of_birth_is_null(): void
    {
        $student = new Student([
            'date_of_birth' => null,
        ]);

        $this->assertNull($student->age);
    }
}
