<?php

namespace Tests\Unit;

use App\Models\Auth\User;
use App\Models\Master\Course;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecommendationServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_get_eligible_courses_white_box_paths(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $service = app(RecommendationService::class);

        $result = $service->getEligibleCourses($student, 8);

        $this->assertArrayHasKey('eligible', $result);
        $this->assertArrayHasKey('ineligible', $result);
        $this->assertNotEmpty($result['eligible']);

        foreach ($result['eligible'] as $course) {
            $this->assertEquals('TERPENUHI', $course['status_prasyarat']);
        }

        foreach ($result['ineligible'] as $course) {
            $this->assertEquals('BELUM_TERPENUHI', $course['status_prasyarat']);
            $this->assertNotEmpty($course['unmet_prerequisites']);
        }

        // Edge case: if all active courses are marked inactive, eligible & ineligible are empty (Path 1)
        Course::query()->update(['status' => 'Nonaktif']);
        $emptyResult = $service->getEligibleCourses($student, 8);
        $this->assertSame([], $emptyResult['eligible']);
        $this->assertSame([], $emptyResult['ineligible']);
    }

    public function test_get_tarif_per_sks_returns_cohort_rate_or_default_fallback(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $service = app(RecommendationService::class);

        $rate = $service->getTarifPerSks($student, 8);
        $this->assertGreaterThan(0, $rate);

        // Unknown cohort falls back to 375000.00
        $student->userDetail->studentProfile?->update(['cohort' => '1999']);
        $student->refresh();
        $fallbackRate = $service->getTarifPerSks($student, 8);
        $this->assertEquals(375000.00, $fallbackRate);
    }

    public function test_generate_packages_falls_back_to_rule_engine_when_llm_fails(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();

        config()->set('services.llm.provider', 'gemini');
        config()->set('services.llm.api_key', 'fake-key');
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => 'Service unavailable'], 500),
        ]);

        $service = app(RecommendationService::class);
        $result = $service->generatePackages($student, 8, 20, 7500000.00, 'Fokus AI', 'ai');

        $this->assertEquals('rule_engine', $result['engine']);
        $this->assertArrayHasKey('A', $result['packages']);
        $this->assertArrayHasKey('B', $result['packages']);
        $this->assertArrayHasKey('C', $result['packages']);
    }

    public function test_rule_engine_dynamically_respects_target_sks_and_budget(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
        $service = app(RecommendationService::class);

        $lowSks = $service->generatePackages($student, 8, 12, 9000000.00, null, 'form');
        $highSks = $service->generatePackages($student, 8, 22, 9000000.00, null, 'form');
        $tightBudget = $service->generatePackages($student, 8, 20, 4500000.00, null, 'form');

        $this->assertLessThanOrEqual(12, $lowSks['packages']['A']['total_sks']);
        $this->assertGreaterThan($lowSks['packages']['A']['total_sks'], $highSks['packages']['A']['total_sks']);
        $this->assertLessThanOrEqual(4500000.00, $tightBudget['packages']['A']['total_biaya']);
        $this->assertTrue($tightBudget['packages']['A']['is_within_budget']);
    }
}
