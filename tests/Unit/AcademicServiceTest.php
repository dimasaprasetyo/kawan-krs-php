<?php

namespace Tests\Unit;

use App\Models\Auth\User;
use App\Services\AcademicService;
use Tests\TestCase;

class AcademicServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_simulate_gpa_computes_accurate_projection_and_handles_empty_input(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $service = app(AcademicService::class);

        // Edge case: empty target courses (zero division guard)
        $emptySim = $service->simulateGpa($student, []);
        $this->assertEquals(0.00, $emptySim['simulated_credits']);
        $this->assertEquals(0.00, $emptySim['projected_semester_gpa']);

        // Normal case: mixed grades A (4.0), B (3.0), C (2.0)
        $sim = $service->simulateGpa($student, [
            ['sks' => 3, 'target_nilai' => 'A'],
            ['sks' => 3, 'target_nilai' => 'B'],
        ]);

        $this->assertEquals(6, $sim['simulated_credits']);
        $this->assertEquals(3.50, $sim['projected_semester_gpa']);
        $this->assertArrayHasKey('delta_gpa', $sim);
    }

    public function test_get_transkrip_grouped_groups_by_semester_with_ips(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $service = app(AcademicService::class);

        $grouped = $service->getGroupedTranscript($student);

        $this->assertIsArray($grouped);
        $this->assertNotEmpty($grouped);

        $firstSemester = reset($grouped);
        $this->assertArrayHasKey('ips', $firstSemester);
        $this->assertArrayHasKey('total_sks', $firstSemester);
        $this->assertArrayHasKey('items', $firstSemester);
    }
}
