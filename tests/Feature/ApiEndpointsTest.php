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
        $this->getJson('/api/student/study-plans')->assertStatus(401);
    }

    public function test_student_api_endpoints_and_form_request_validation(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();

        $this->actingAs($student)->getJson('/api/student/study-plans')
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        $this->actingAs($student)->getJson('/api/student/grade-histories')
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        $this->postJson('/api/student/generate-packages', [
            'target_semester' => 8,
            'target_sks' => 99,
            'budget' => -10,
        ])->assertUnprocessable()->assertJsonValidationErrors(['target_sks', 'budget']);

        $this->postJson('/api/student/generate-packages', [
            'target_semester' => 8,
            'target_sks' => 20,
            'budget' => 7500000,
        ])->assertOk()->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['packages' => ['A', 'B', 'C']]]);

        // SimulateGpaRequest validation failure
        $this->actingAs($student)->postJson('/api/student/simulate-gpa', [
            'courses' => [],
        ])->assertStatus(422)->assertJsonValidationErrors(['courses']);

        // SimulateGpaRequest valid payload
        $this->actingAs($student)->postJson('/api/student/simulate-gpa', [
            'courses' => [
                ['sks' => 3, 'target_nilai' => 'A'],
                ['sks' => 3, 'target_nilai' => 'AB'],
            ],
        ])->assertStatus(200)->assertJsonPath('success', true);
    }

    public function test_advisor_api_advising_notes_enforces_ownership(): void
    {
        $dosen = User::where('email', 'wisnu.jatmiko@kawankrs.ac.id')->firstOrFail();
        $otherDosen = User::where('email', 'ahmad.pratama@univ.ac.id')->firstOrFail();
        $nadya = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();

        $this->actingAs($dosen)->getJson("/api/advisor/students/{$nadya->id}/notes")
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        $this->actingAs($otherDosen)->getJson("/api/advisor/students/{$nadya->id}/notes")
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
