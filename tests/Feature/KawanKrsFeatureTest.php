<?php

namespace Tests\Feature;

use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Master\Course;
use App\Models\Master\Faculty;
use App\Models\Master\Major;
use App\Models\Master\TuitionRate;
use App\Models\Transaction\StudyPlan;
use App\Services\AcademicService;
use App\Services\RecommendationService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class KawanKrsFeatureTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_login_page_loads_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke KawanKRS');
        $response->assertSee('Belum punya akun?');
        $response->assertDontSee('DEMO MODE');
    }

    public function test_login_validation_uses_indonesian_field_labels(): void
    {
        app()->setLocale('id');

        $this->from('/login')->post('/login', ['email' => 'bukan-email'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'Masukkan alamat email yang valid, misalnya nama@kampus.ac.id.',
                'password' => 'Isi kata sandi.',
            ]);
    }

    public function test_register_page_loads_successfully_for_students_only(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Buat akun KawanKRS');
        $response->assertSee('S1 PJJ Informatika');
        $response->assertSee('name="faculty_id"', false);
        $response->assertSee('name="major_id"', false);
        $response->assertSee('Sudah punya akun?');
        $response->assertDontSee('DEMO MODE');
    }

    public function test_student_registration_creates_normalized_auth_records(): void
    {
        $faculty = Faculty::where('code', 'FTI')->firstOrFail();
        $major = Major::where('code', 'IF-PJJ')->firstOrFail();

        $response = $this->post('/register', [
            'full_name' => 'Raka Pratama',
            'identifier' => '2406999001',
            'phone_number' => '081234567890',
            'faculty_id' => $faculty->id,
            'major_id' => $major->id,
            'email' => 'raka.pratama@kawankrs.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/student/dashboard');

        $user = User::where('email', 'raka.pratama@kawankrs.ac.id')->first();
        $this->assertNotNull($user);
        $this->assertEquals(Role::CODE_MAHASISWA, $user->role);
        $this->assertEquals('081234567890', $user->phone);
        $this->assertEquals($faculty->id, $user->userDetail->faculty_id);
        $this->assertEquals($major->id, $user->userDetail->major_id);
        $this->assertEquals('Fakultas Teknik Informatika', $user->faculty);
        $this->assertEquals('S1 PJJ Informatika', $user->major);
        $this->assertNotNull($user->studentProfile);
        $this->assertIsInt($user->created_at);
    }

    public function test_student_login_and_dashboard_with_rbac_enforcement(): void
    {
        $response = $this->post('/login', [
            'email' => 'nadya.salsabila@kawankrs.ac.id',
            'password' => 'password123',
            'remember' => 'on',
        ]);
        $response->assertRedirect('/student/dashboard');

        $user = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->first();
        $this->assertNotNull($user);

        $dashboardResponse = $this->actingAs($user)->get('/student/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Riwayat nilai');
        $dashboardResponse->assertSee('Progres SKS kelulusan');
        $dashboardResponse->assertDontSee('DEMO MODE');

        // RBAC enforcement: Mahasiswa cannot access Admin or Dosen portals
        $this->actingAs($user)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($user)->get('/advisor/dashboard')->assertStatus(403);
    }

    public function test_generator_requires_an_explicit_generate_request(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $this->actingAs($student);

        foreach ([[], ['mode' => 'form'], ['mode' => 'ai', 'generate' => 0]] as $parameters) {
            $this->get(route('student.generator', $parameters))
                ->assertOk()
                ->assertDontSee(route('student.select-package'))
                ->assertDontSee('ai-insight-showcase')
                ->assertViewHas('recommendationData', fn ($data): bool => $data === null);
        }
    }

    public function test_student_can_generate_rule_based_recommendations(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();

        $response = $this->actingAs($student)->get(route('student.generator', ['generate' => 1, 'mode' => 'form']))
            ->assertOk()
            ->assertSee(route('student.select-package'))
            ->assertSee('ai-insight-showcase');

        $result = $response->viewData('recommendationData');
        $this->assertSame('rule_engine', $result['engine']);
        $this->assertSame(['A', 'B', 'C'], array_keys($result['packages']));
        $this->assertTrue($result['packages']['A']['is_primary']);
        $this->assertTrue($result['packages']['A']['is_within_budget']);
        $this->assertNotEmpty($result['ai_reasoning']['points']);
    }

    public function test_llm_recommendation_filters_hallucinations_and_falls_back_cleanly(): void
    {
        $user = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $recommendationService = app(RecommendationService::class);
        $eligibleCodes = array_column($recommendationService->getEligibleCourses($user, 8)['eligible'], 'kode_mk');
        $this->assertNotEmpty($eligibleCodes);
        $validCode1 = $eligibleCodes[0];
        $validCode2 = $eligibleCodes[1] ?? $eligibleCodes[0];

        config()->set('services.llm.provider', 'gemini');
        config()->set('services.llm.api_key', 'test-fake-key');
        config()->set('services.llm.model', 'gemini-2.5-flash');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'packages' => [
                                    'A' => [
                                        'title' => 'Paket AI Optimal',
                                        'description' => 'Fokus AI dan penyelesaian tugas akhir.',
                                        'course_codes' => [$validCode1, 'FAKE999'],
                                    ],
                                    'B' => [
                                        'title' => 'Paket AI Industri',
                                        'description' => 'Kesiapan karir Cloud dan DevOps.',
                                        'course_codes' => [$validCode2],
                                    ],
                                    'C' => [
                                        'title' => 'Paket AI Riset',
                                        'description' => 'Pengayaan metodologi riset lanjut.',
                                        'course_codes' => [$validCode1],
                                    ],
                                ],
                                'ai_reasoning' => [
                                    'headline' => 'Rekomendasi LLM untuk Nadya',
                                    'confidence_score' => 97.2,
                                    'tag' => 'Rekomendasi Cerdas LLM',
                                    'points' => [
                                        ['title' => 'Fokus Minat AI', 'content' => 'Sesuai dengan preferensi AI & Deep Learning.'],
                                    ],
                                ],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $generatorUrl = route('student.generator', ['generate' => 1, 'mode' => 'ai', 'focus_preference' => 'Fokus AI']);
        $response = $this->actingAs($user)->get($generatorUrl)
            ->assertOk()
            ->assertSeeText('Paket AI Optimal')
            ->assertSeeText('Rekomendasi LLM untuk Nadya');

        $llmResult = $response->viewData('recommendationData');
        $this->assertSame('llm', $llmResult['engine']);
        $this->assertSame([$validCode1], array_column($llmResult['packages']['A']['courses'], 'kode_mk'));

        config()->set('services.llm.api_key', null);

        $this->get($generatorUrl)
            ->assertOk()
            ->assertSee(route('student.select-package'))
            ->assertViewHas('recommendationData', fn (array $data): bool => $data['engine'] === 'rule_engine');
    }

    public function test_gpa_simulation(): void
    {
        $user = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->first();
        $this->assertNotNull($user);

        $academicService = app(AcademicService::class);
        $simulation = $academicService->simulateGpa($user, [
            ['sks' => 6, 'target_nilai' => 'A'],
            ['sks' => 3, 'target_nilai' => 'A'],
            ['sks' => 3, 'target_nilai' => 'A'],
            ['sks' => 2, 'target_nilai' => 'A'],
            ['sks' => 4, 'target_nilai' => 'A'],
        ]);

        $this->assertGreaterThan(3.5, $simulation['projected_semester_gpa']);
        $this->assertGreaterThan(3.5, $simulation['projected_cumulative_gpa']);
    }

    public function test_advisor_dashboard_and_detail(): void
    {
        $dosen = User::where('email', 'wisnu.jatmiko@kawankrs.ac.id')->first();
        $this->assertNotNull($dosen);

        $response = $this->actingAs($dosen)->get('/advisor/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Daftar mahasiswa bimbingan');

        $mahasiswa = User::withRole(Role::CODE_MAHASISWA)->first();
        $detailResponse = $this->actingAs($dosen)->get("/advisor/students/{$mahasiswa->id}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Catatan bimbingan');
    }

    public function test_admin_and_superadmin_portals(): void
    {
        $admin = User::withRole(Role::CODE_ADMIN)->first();
        $this->assertNotNull($admin);

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200)
            ->assertSee('Beranda')
            ->assertSee('Pengaturan tampilan');

        $this->actingAs($admin)->getJson('/api/admin/dashboard')
            ->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'data' => [
                    'year',
                    'available_years',
                    'summary' => ['user_count', 'active_course_count', 'study_plan_count'],
                    'chart' => ['labels', 'datasets' => ['mahasiswa', 'dosen', 'akademik']],
                    'recent_logs',
                ],
            ]);

        $this->actingAs($admin)->getJson('/api/admin/courses')->assertStatus(200)->assertJsonStructure(['data']);
        $this->actingAs($admin)->getJson('/api/admin/tuition-rates')->assertStatus(200)->assertJsonStructure(['data']);
        $this->actingAs($admin)->getJson('/api/admin/users')->assertStatus(200)->assertJsonStructure(['data']);

        $this->actingAs($admin)->get('/admin/courses')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/tuition-rates')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/user-management')->assertStatus(200)
            ->assertSee('Semua peran');
        $this->actingAs($admin)->get('/superadmin/dashboard')->assertStatus(403);

        $superadmin = User::withRole(Role::CODE_SUPERADMIN)->firstOrFail();

        $dashboardResponse = $this->actingAs($superadmin)->get('/superadmin/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Beranda');
        $dashboardResponse->assertSee('Pengaturan tampilan');
        $dashboardResponse->assertDontSee('CONSOLE');
        $dashboardResponse->assertDontSee('Sistem Normal');

        $this->actingAs($superadmin)->get('/superadmin/user-management?role=mahasiswa')->assertStatus(200)
            ->assertSee('Semua peran');

        $apiResponse = $this->actingAs($superadmin)->getJson('/api/superadmin/dashboard');
        $apiResponse->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'data' => [
                    'year',
                    'available_years',
                    'summary' => ['dosen_count', 'mahasiswa_count', 'admin_count', 'total_study_plans'],
                    'chart' => ['labels', 'datasets' => ['mahasiswa', 'dosen', 'admin']],
                    'recent_logs',
                ],
            ]);

        $this->actingAs($superadmin)->get('/superadmin/audit-logs')->assertStatus(200);
        $this->actingAs($superadmin)->getJson('/api/superadmin/audit-logs')->assertStatus(200)->assertJsonStructure(['data']);
    }

    public function test_admin_master_course_and_tuition_rate_crud(): void
    {
        $admin = User::withRole(Role::CODE_ADMIN)->first();
        $this->assertNotNull($admin);

        // Create Course
        $this->actingAs($admin)->post('/admin/courses', [
            'code' => 'IF999',
            'name' => 'Topik Khusus Sistem Cerdas',
            'credits' => 3,
            'recommended_semester' => 7,
            'type' => 'Pilihan',
            'status' => 'Aktif',
            'category' => 'Teori & Praktikum',
            'description' => 'Mata kuliah uji CRUD Fase 2.',
        ])->assertRedirect();

        $course = Course::where('code', 'IF999')->first();
        $this->assertNotNull($course);
        $this->assertIsInt($course->created_at);

        // Update Course
        $this->actingAs($admin)->put("/admin/courses/{$course->id}", [
            'code' => 'IF999',
            'name' => 'Topik Khusus Sistem Cerdas (Revisi)',
            'credits' => 4,
            'recommended_semester' => 7,
            'type' => 'Pilihan',
            'status' => 'Aktif',
            'category' => 'Teori & Praktikum',
        ])->assertRedirect();

        $course->refresh();
        $this->assertEquals(4, $course->credits);
        $this->assertEquals(1, $course->version);

        // Soft Delete Course
        $this->actingAs($admin)->delete("/admin/courses/{$course->id}")->assertRedirect();
        $this->assertNull(Course::where('code', 'IF999')->first());

        // Create & Update Tuition Rate
        $this->actingAs($admin)->post('/admin/tuition-rates', [
            'code' => 'TRF-TEST-99',
            'scheme_name' => 'Skema Uji Fase 2',
            'cohort' => '2025',
            'semester' => 1,
            'academic_year' => '2025/2026',
            'credit_fee' => 310000,
        ])->assertRedirect();

        $rate = TuitionRate::where('code', 'TRF-TEST-99')->first();
        $this->assertNotNull($rate);

        $this->actingAs($admin)->put("/admin/tuition-rates/{$rate->id}", [
            'code' => 'TRF-TEST-99',
            'scheme_name' => 'Skema Uji Fase 2 Updated',
            'cohort' => '2025',
            'semester' => 1,
            'academic_year' => '2025/2026',
            'credit_fee' => 325000,
        ])->assertRedirect();

        $rate->refresh();
        $this->assertEquals(325000.00, (float) $rate->credit_fee);
        $this->assertEquals(1, $rate->version);

        $this->actingAs($admin)->delete("/admin/tuition-rates/{$rate->id}")->assertRedirect();
        $this->assertNull(TuitionRate::where('code', 'TRF-TEST-99')->first());
    }

    public function test_transaction_study_plan_select_finalize_and_advisor_approval(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->first();
        $dosen = User::where('email', 'wisnu.jatmiko@kawankrs.ac.id')->first();
        $this->assertNotNull($student);
        $this->assertNotNull($dosen);

        // 1. Mahasiswa selects Package A for Semester 8
        $generation = $this->actingAs($student)->get(route('student.generator', ['generate' => 1]))->assertOk();
        $this->post(route('student.select-package'), [
            'recommendation_id' => $generation->viewData('recommendationId'),
            'paket_code' => 'A',
        ])->assertRedirect('/student/dashboard');

        $studyPlan = StudyPlan::where('user_id', $student->id)
            ->where('target_semester', 8)
            ->first();
        $this->assertNotNull($studyPlan);
        $this->assertEquals('DRAFT', $studyPlan->status);
        $this->assertGreaterThan(0, $studyPlan->items()->count());

        // 2. Mahasiswa finalizes draft
        $this->actingAs($student)->post('/student/finalize', [
            'target_semester' => 8,
        ])->assertRedirect();

        $studyPlan->refresh();
        $this->assertEquals('FINAL', $studyPlan->status);
        $this->assertTrue($studyPlan->is_final);
        $this->assertIsInt($studyPlan->finalized_at);

        // 3. Dosen PA approves the study plan with a note
        $this->actingAs($dosen)->post("/advisor/study-plans/{$studyPlan->id}/approve", [
            'decision' => 'APPROVED',
            'note' => 'Paket KRS Semester 8 sudah sangat tepat, silakan lanjut ke sidang.',
        ])->assertRedirect();

        $studyPlan->refresh();
        $this->assertEquals('APPROVED', $studyPlan->status);
        $this->assertIsInt($studyPlan->approved_at);
    }

    public function test_security_audit_idor_and_privilege_escalation_blocked(): void
    {
        // 1. Cross-advisor IDOR: Prof. Ahmad (not Nadya's advisor) cannot view/note/approve Nadya
        $otherDosen = User::where('email', 'ahmad.pratama@univ.ac.id')->firstOrFail();
        $nadya = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();

        $this->actingAs($otherDosen)->get("/advisor/students/{$nadya->id}")->assertStatus(403);
        $this->actingAs($otherDosen)->post("/advisor/students/{$nadya->id}/notes", [
            'topik' => 'Unauthorized',
            'catatan' => 'Should be blocked by advisor ownership check.',
        ])->assertStatus(403);

        // 2. Admin cannot escalate privilege by creating SuperAdmin or deleting SuperAdmin/self
        $admin = User::withRole(Role::CODE_ADMIN)->firstOrFail();
        $superAdmin = User::withRole(Role::CODE_SUPERADMIN)->firstOrFail();

        $this->actingAs($admin)->post('/admin/user-management', [
            'name' => 'Rogue SuperAdmin',
            'email' => 'rogue@kawankrs.ac.id',
            'identifier' => 'ROGUE-001',
            'role' => 'superadmin',
            'password' => 'password123',
        ])->assertStatus(403);

        $this->actingAs($admin)->delete("/admin/user-management/{$superAdmin->id}")->assertStatus(403);
        $this->actingAs($admin)->delete("/admin/user-management/{$admin->id}")->assertStatus(403);

        // 3. New student (0 credits) & budget = 0 does not crash RecommendationService
        $freshman = User::where('email', 'alya.wahyudi@mhs.univ.ac.id')->firstOrFail();
        $result = app(RecommendationService::class)->generatePackages($freshman, 8, 20, 0.00);
        $this->assertArrayHasKey('packages', $result);
        $this->assertNotEmpty($result['packages']['A']['courses']);
    }

    public function test_generator_displays_budget_exceeded_warning_when_budget_is_insufficient(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();

        // Budget Rp 500.000 tidak cukup untuk 1 MK pun (min 2 SKS = Rp 750.000) -> banner merah
        $response = $this->actingAs($student)->get('/student/generator?generate=1&mode=form&target_semester=8&target_sks=20&budget=500000');

        $response->assertStatus(200);
        $response->assertSee('Estimasi biaya seluruh paket melebihi batas anggaran Anda');
        $response->assertSee('Melebihi batas anggaran');

        // Budget Rp 1.000.000 cukup untuk 2 SKS (< target 20 SKS) -> banner penyesuaian anggaran
        $constrainedResponse = $this->actingAs($student)->get('/student/generator?generate=1&mode=form&target_semester=8&target_sks=20&budget=1000000');
        $constrainedResponse->assertStatus(200);
        $constrainedResponse->assertSee('hanya mencukupi hingga 2 SKS');
    }

    public function test_failed_login_and_blocked_access_are_recorded_in_audit_logs(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'nadya.salsabila@kawankrs.ac.id',
            'password' => 'salah-password',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('sys_audit_logs', [
            'action' => 'Failed Login Attempt',
            'status' => 'Failed',
            'category' => 'security',
            'actor_name' => 'Nadya Salsabila',
        ]);

        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $this->actingAs($student)->get('/admin/dashboard')->assertStatus(403);

        $this->assertDatabaseHas('sys_audit_logs', [
            'action' => 'Unauthorized Access Attempt',
            'status' => 'Failed',
            'category' => 'security',
            'user_id' => $student->id,
        ]);

        $superAdmin = User::withRole(Role::CODE_SUPERADMIN)->firstOrFail();
        $auditResponse = $this->actingAs($superAdmin)->get('/superadmin/audit-logs?status=Failed');
        $auditResponse->assertStatus(200);
        $auditResponse->assertSee('Percobaan masuk gagal');
        $auditResponse->assertSee('Percobaan akses tanpa hak izin');
    }

    public function test_audit_log_times_are_displayed_in_wib(): void
    {
        $superAdmin = User::withRole(Role::CODE_SUPERADMIN)->firstOrFail();

        AuditLog::query()->create([
            'uuid' => (string) Str::uuid(),
            'actor_name' => 'Uji waktu',
            'actor_role' => Role::CODE_SUPERADMIN,
            'category' => 'system',
            'action' => 'WIB Test',
            'details' => 'Konversi waktu',
            'status' => 'Success',
            'ip_address' => '127.0.0.1',
            'created_at' => Carbon::create(2026, 12, 29, 1, 30, 0, 'UTC')->timestamp,
            'updated_at' => Carbon::create(2026, 12, 29, 1, 30, 0, 'UTC')->timestamp,
        ]);

        $this->actingAs($superAdmin)
            ->get('/superadmin/audit-logs?search=WIB%20Test')
            ->assertOk()
            ->assertSee('Selasa, 29 Desember 2026 pukul 08.30 WIB');
    }
}
