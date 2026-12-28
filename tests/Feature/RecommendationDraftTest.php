<?php

namespace Tests\Feature;

use App\Models\Auth\User;
use App\Models\Master\TuitionRate;
use App\Models\Transaction\StudyPlan;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class RecommendationDraftTest extends TestCase
{
    private const TARGET_SKS = 23;

    private const BUDGET = 8123456.75;

    private const UNAVAILABLE = 'Rekomendasi ini tidak tersedia. Buat rekomendasi baru, lalu pilih paket lagi.';

    private const GEMINI_ENDPOINT = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-test:generateContent?key=test-key';

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_rule_based_draft_uses_displayed_packages_and_ignores_client_totals(): void
    {
        $student = $this->student();
        $response = $this->generate($student);
        $data = $response->viewData('recommendationData');
        $this->assertSame('rule_engine', $data['engine']);
        $id = $response->viewData('recommendationId');
        $response->assertSee('name="recommendation_id" value="'.$id.'"', false);

        TuitionRate::where('cohort', $student->cohort)->update(['credit_fee' => 1]);

        foreach ($data['packages'] as $code => $package) {
            $this->save($id, $code, [
                'target_semester' => 1,
                'target_sks' => 1,
                'budget' => 1,
                'total_credits' => 1,
                'total_cost' => 1,
                'course_ids' => [0],
                'courses' => [['id' => 0]],
            ])->assertRedirect(route('student.dashboard'));

            $this->assertDraftMatches($student, $package);
        }
    }

    public function test_ai_draft_uses_displayed_courses_without_another_provider_request(): void
    {
        $student = $this->student();
        $eligible = app(RecommendationService::class)->getEligibleCourses($student, 8)['eligible'];
        $this->configureGemini();
        $providerData = [
            'packages' => [
                'A' => ['title' => 'AI graduation', 'description' => 'AI package A', 'course_codes' => [$eligible[0]['kode_mk']]],
                'B' => ['title' => 'AI internship', 'description' => 'AI package B', 'course_codes' => [$eligible[1]['kode_mk']]],
                'C' => ['title' => 'AI research', 'description' => 'AI package C', 'course_codes' => [$eligible[2]['kode_mk']]],
            ],
        ];
        Http::fake([
            self::GEMINI_ENDPOINT => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [
                        ['text' => json_encode($providerData, JSON_THROW_ON_ERROR)],
                    ]]],
                ],
            ]),
        ]);

        $response = $this->generate($student, ['mode' => 'ai', 'focus_preference' => 'AI research']);
        $response->assertSeeText('AI research');
        $data = $response->viewData('recommendationData');
        $this->assertSame('llm', $data['engine']);
        $this->assertSame([$eligible[2]['id']], array_column($data['packages']['C']['courses'], 'id'));
        Http::assertSentCount(1);

        $this->save($response->viewData('recommendationId'), 'C')->assertRedirect(route('student.dashboard'));

        $this->assertDraftMatches($student, $data['packages']['C']);
        Http::assertSentCount(1);
    }

    public function test_ai_fallback_draft_uses_displayed_package_without_retrying_provider(): void
    {
        $student = $this->student();
        $this->configureGemini();
        Http::fake([self::GEMINI_ENDPOINT => Http::response([], 503)]);

        $response = $this->generate($student, ['mode' => 'ai']);
        $data = $response->viewData('recommendationData');
        $this->assertSame('rule_engine', $data['engine']);
        Http::assertSentCount(1);
        TuitionRate::where('cohort', $student->cohort)->update(['credit_fee' => 1]);

        $this->save($response->viewData('recommendationId'), 'B')->assertRedirect(route('student.dashboard'));

        $this->assertDraftMatches($student, $data['packages']['B']);
        Http::assertSentCount(1);
    }

    public function test_older_generation_keeps_its_own_package_when_same_code_is_generated_again(): void
    {
        $student = $this->student();
        $first = $this->generate($student);
        TuitionRate::where('cohort', $student->cohort)->update(['credit_fee' => 1]);
        $second = $this->generate($student, ['target_sks' => 21, 'budget' => 1000]);
        $firstPackage = $first->viewData('recommendationData')['packages']['A'];
        $secondPackage = $second->viewData('recommendationData')['packages']['A'];
        $this->assertNotSame($first->viewData('recommendationId'), $second->viewData('recommendationId'));
        $this->assertNotSame($firstPackage['total_biaya'], $secondPackage['total_biaya']);

        $this->save($first->viewData('recommendationId'), 'A')->assertRedirect(route('student.dashboard'));
        $this->assertDraftMatches($student, $firstPackage);

        $this->save($second->viewData('recommendationId'), 'A')->assertRedirect(route('student.dashboard'));
        $this->assertDraftMatches($student, $secondPackage, 21, 1000);
    }

    public function test_api_generation_can_save_its_package_from_the_same_session(): void
    {
        $student = $this->student();
        $data = $this->actingAs($student)->postJson(route('api.student.generate-packages'), [
            'target_semester' => 8,
            'target_sks' => self::TARGET_SKS,
            'budget' => self::BUDGET,
        ])->assertOk()->json('data');

        $this->save($data['recommendation_id'], 'A')->assertRedirect(route('student.dashboard'));

        $this->assertDraftMatches($student, $data['packages']['A']);
    }

    public function test_unknown_snapshot_is_rejected_without_regenerating(): void
    {
        $this->actingAs($this->student());

        $this->assertUnavailable($this->save((string) Str::uuid(), 'A'));
    }

    public function test_missing_or_malformed_recommendation_id_is_rejected(): void
    {
        $this->actingAs($this->student());

        $this->assertUnavailable($this->post(route('student.select-package'), ['paket_code' => 'A']));
        $this->assertUnavailable($this->save('not-a-recommendation-id', 'A'));
    }

    public function test_expired_snapshot_is_rejected_even_with_an_active_session(): void
    {
        $this->freezeTime();
        $response = $this->generate($this->student());
        $this->travel(30)->minutes();

        $this->assertUnavailable($this->save($response->viewData('recommendationId'), 'A'));
        $this->travelBack();
    }

    public function test_invalid_package_code_cannot_select_a_package_by_suffix(): void
    {
        $response = $this->generate($this->student());

        $this->save($response->viewData('recommendationId'), 'FAKE-A')
            ->assertRedirect(route('student.generator'))
            ->assertSessionHasErrors('paket_code');
        $this->assertDatabaseCount('trx_study_plans', 0);
    }

    public function test_snapshot_with_invalid_package_data_is_rejected(): void
    {
        $response = $this->generate($this->student());
        $id = $response->viewData('recommendationId');
        $this->withSession(["recommendation_snapshots.$id.packages.A.courses" => [['id' => 'invalid']]]);

        $this->assertUnavailable($this->save($id, 'A'));
    }

    public function test_student_cannot_save_another_students_snapshot_in_the_same_session(): void
    {
        $response = $this->generate($this->student());
        $otherStudent = User::where('email', 'alya.wahyudi@mhs.univ.ac.id')->firstOrFail();
        $this->actingAs($otherStudent);

        $this->assertUnavailable($this->save($response->viewData('recommendationId'), 'A'));
    }

    private function student(): User
    {
        return User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();
    }

    private function generate(User $student, array $overrides = []): TestResponse
    {
        return $this->actingAs($student)->get(route('student.generator', $overrides + [
            'generate' => 1,
            'target_semester' => 8,
            'target_sks' => self::TARGET_SKS,
            'budget' => self::BUDGET,
        ]))->assertOk();
    }

    private function save(string $id, string $code, array $extra = []): TestResponse
    {
        return $this->post(route('student.select-package'), [
            'recommendation_id' => $id,
            'paket_code' => $code,
            ...$extra,
        ]);
    }

    private function assertDraftMatches(User $student, array $package, int $targetSks = self::TARGET_SKS, float $budget = self::BUDGET): void
    {
        $plan = StudyPlan::where('user_id', $student->id)->sole();
        $this->assertSame(8, $plan->target_semester);
        $this->assertSame('DRAFT', $plan->status);
        $this->assertSame($targetSks, $plan->target_credits);
        $this->assertSame($budget, (float) $plan->budget_amount);
        $this->assertSame($package['title'], $plan->package_name);
        $this->assertSame($package['total_sks'], $plan->total_credits);
        $this->assertSame((float) $package['total_biaya'], (float) $plan->total_cost);
        $this->assertEqualsCanonicalizing(array_column($package['courses'], 'id'), $plan->items()->pluck('course_id')->all());
    }

    private function assertUnavailable(TestResponse $response): void
    {
        $response->assertRedirect(route('student.generator'))
            ->assertSessionHasErrors(['recommendation_id' => self::UNAVAILABLE]);
        $this->assertDatabaseCount('trx_study_plans', 0);
    }

    private function configureGemini(): void
    {
        config([
            'services.llm.provider' => 'gemini',
            'services.llm.api_key' => 'test-key',
            'services.llm.model' => 'gemini-test',
            'services.llm.base_url' => null,
        ]);
        Http::preventStrayRequests();
    }
}
