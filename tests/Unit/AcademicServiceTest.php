<?php

namespace Tests\Unit;

use App\Models\Auth\Role;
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

    public function test_hitung_simulasi_ipk_computes_accurate_projection_and_handles_empty_input(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $service = app(AcademicService::class);

        // Edge case: empty target courses (zero division guard)
        $emptySim = $service->hitungSimulasiIPK($student, []);
        $this->assertEquals(0.00, $emptySim['simulasi_sks_semester']);
        $this->assertEquals(0.00, $emptySim['ip_semester_proyeksi']);

        // Normal case: mixed grades A (4.0), B (3.0), C (2.0)
        $sim = $service->hitungSimulasiIPK($student, [
            ['sks' => 3, 'target_nilai' => 'A'],
            ['sks' => 3, 'target_nilai' => 'B'],
        ]);

        $this->assertEquals(6, $sim['simulasi_sks_semester']);
        $this->assertEquals(3.50, $sim['ip_semester_proyeksi']);
        $this->assertArrayHasKey('delta_ipk', $sim);
    }

    public function test_get_transkrip_grouped_groups_by_semester_with_ips(): void
    {
        $student = User::withRole(Role::CODE_MAHASISWA)->firstOrFail();
        $service = app(AcademicService::class);

        $grouped = $service->getTranskripGrouped($student);

        $this->assertIsArray($grouped);
        $this->assertNotEmpty($grouped);

        $firstSemester = reset($grouped);
        $this->assertArrayHasKey('ips', $firstSemester);
        $this->assertArrayHasKey('total_sks', $firstSemester);
        $this->assertArrayHasKey('items', $firstSemester);
    }
}
