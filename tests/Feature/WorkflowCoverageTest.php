<?php

namespace Tests\Feature;

use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Master\Course;
use App\Models\Transaction\AdvisingNote;
use App\Models\Transaction\GradeHistory;
use App\Models\Transaction\StudyPlan;
use Tests\TestCase;

class WorkflowCoverageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_invalid_login_fails_and_logout_clears_session(): void
    {
        $this->post('/login', [
            'email' => 'nadya.salsabila@kawankrs.ac.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $this->actingAs($student)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_student_can_store_and_destroy_own_grade_history(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $course = Course::whereNotIn('id', $student->riwayatNilai()->pluck('course_id'))->firstOrFail();

        $this->actingAs($student)->post('/student/grades', [
            'mata_kuliah_id' => $course->id,
            'semester_ambil' => 7,
            'nilai_huruf' => 'A',
            'tahun_ajaran' => '2024/2025 Ganjil',
        ])->assertRedirect();

        $grade = GradeHistory::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->latest('id')
            ->first();
        $this->assertNotNull($grade);

        $this->actingAs($student)
            ->delete("/student/grades/{$grade->id}")
            ->assertRedirect();

        $this->assertNull(GradeHistory::find($grade->id));
    }

    public function test_advisor_can_request_revision_and_create_advising_note(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $dosen = User::where('email', 'wisnu.jatmiko@kawankrs.ac.id')->firstOrFail();

        $generation = $this->actingAs($student)->get(route('student.generator', ['generate' => 1]))->assertOk();
        $this->post(route('student.select-package'), [
            'recommendation_id' => $generation->viewData('recommendationId'),
            'paket_code' => 'A',
        ])->assertRedirect('/student/dashboard');

        $studyPlan = StudyPlan::where('user_id', $student->id)
            ->where('target_semester', 8)
            ->firstOrFail();

        $this->actingAs($dosen)->post("/advisor/study-plans/{$studyPlan->id}/approve", [
            'decision' => 'REVISION',
            'note' => 'Sesuaikan ulang beban SKS.',
        ])->assertRedirect();

        $studyPlan->refresh();
        $this->assertEquals('REVISION', $studyPlan->status);

        $this->actingAs($dosen)->post("/advisor/students/{$student->id}/notes", [
            'topik' => 'Evaluasi SKS',
            'status_persetujuan' => 'Revisi',
            'catatan' => 'Pertimbangkan mengurangi 1 mata kuliah pilihan.',
        ])->assertRedirect();

        $this->assertDatabaseHas('trx_advising_notes', [
            'student_id' => $student->id,
            'advisor_id' => $dosen->id,
            'topic' => 'Evaluasi SKS',
        ]);

        $this->assertGreaterThan(0, AdvisingNote::where('student_id', $student->id)->count());
    }

    public function test_user_management_role_filter_and_audit_log_time_filter(): void
    {
        $superAdmin = User::withRole(Role::CODE_SUPERADMIN)->firstOrFail();

        $this->actingAs($superAdmin)
            ->get('/superadmin/user-management?role=mahasiswa&angkatan=2021')
            ->assertStatus(200)
            ->assertSee('Nadya Salsabila');

        $this->actingAs($superAdmin)
            ->get('/superadmin/audit-logs?waktu=today&status=Success')
            ->assertStatus(200);
    }
}
