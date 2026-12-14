<?php

namespace Tests\Feature;

use App\Models\Auth\Role;
use App\Models\Auth\User;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_unauthenticated_api_requests_return_401(): void
    {
        $this->getJson('/api/admin/dashboard')->assertStatus(401);
        $this->getJson('/api/superadmin/dashboard')->assertStatus(401);
        $this->getJson('/api/mahasiswa/study-plans')->assertStatus(401);
    }

    public function test_mahasiswa_api_endpoints_and_form_request_validation(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();

        $this->actingAs($student)->getJson('/api/mahasiswa/study-plans')
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        $this->actingAs($student)->getJson('/api/mahasiswa/grade-histories')
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        // SimulateGpaRequest validation failure
        $this->actingAs($student)->postJson('/api/mahasiswa/simulasi-ipk', [
            'courses' => [],
        ])->assertStatus(422)->assertJsonValidationErrors(['courses']);

        // SimulateGpaRequest valid payload
        $this->actingAs($student)->postJson('/api/mahasiswa/simulasi-ipk', [
            'courses' => [
                ['sks' => 3, 'target_nilai' => 'A'],
                ['sks' => 3, 'target_nilai' => 'AB'],
            ],
        ])->assertStatus(200)->assertJsonPath('success', true);
    }

    public function test_dosen_api_advising_notes_enforces_ownership(): void
    {
        $dosen = User::where('email', 'wisnu.jatmiko@kawankrs.ac.id')->firstOrFail();
        $otherDosen = User::where('email', 'ahmad.pratama@univ.ac.id')->firstOrFail();
        $nadya = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();

        $this->actingAs($dosen)->getJson("/api/dosen/mahasiswa/{$nadya->id}/catatan")
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        $this->actingAs($otherDosen)->getJson("/api/dosen/mahasiswa/{$nadya->id}/catatan")
            ->assertStatus(403);
    }

    public function test_dashboard_filter_request_rejects_invalid_year(): void
    {
        $superAdmin = User::withRole(Role::CODE_SUPERADMIN)->firstOrFail();

        $this->actingAs($superAdmin)->getJson('/api/superadmin/dashboard?year=1800')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['year']);
    }
}
