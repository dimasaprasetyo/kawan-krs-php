<?php

namespace Tests\Unit;

use App\Models\Auth\User;
use App\Services\LlmRecommendationService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LlmRecommendationServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_is_configured_reflects_api_key_presence(): void
    {
        $service = app(LlmRecommendationService::class);

        config()->set('services.llm.api_key', null);
        $this->assertFalse($service->isConfigured());

        config()->set('services.llm.api_key', 'test-key');
        $this->assertTrue($service->isConfigured());
    }

    public function test_openai_provider_parses_json_and_strips_invalid_codes(): void
    {
        $student = User::where('email', 'nadya.salsabila@kawankrs.ac.id')->firstOrFail();

        config()->set('services.llm.provider', 'openai');
        config()->set('services.llm.api_key', 'test-openai-key');
        config()->set('services.llm.model', 'gpt-4o-mini');
        config()->set('services.llm.base_url', 'https://api.openai.com/v1');

        $eligible = [
            ['id' => 1, 'kode_mk' => 'CS432', 'nama_mk' => 'Deep Learning', 'sks' => 3, 'kategori' => 'Pilihan'],
            ['id' => 2, 'kode_mk' => 'CS435', 'nama_mk' => 'Cloud & DevOps', 'sks' => 4, 'kategori' => 'Pilihan'],
        ];

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [[
                    'message' => [
                        'content' => json_encode([
                            'packages' => [
                                'A' => ['title' => 'AI Track', 'description' => 'Fokus AI', 'course_codes' => ['CS432', 'HALU999']],
                                'B' => ['title' => 'Cloud Track', 'description' => 'Fokus Cloud', 'course_codes' => ['CS435']],
                                'C' => ['title' => 'Research Track', 'description' => 'Fokus Riset', 'course_codes' => ['CS432']],
                            ],
                            'ai_reasoning' => [
                                'headline' => 'Rekomendasi OpenAI',
                                'confidence_score' => 96.0,
                                'tag' => 'Rekomendasi Cerdas LLM',
                                'points' => [
                                    ['title' => 'Relevansi', 'content' => 'Sesuai minat karir.'],
                                ],
                            ],
                        ]),
                    ],
                ]],
            ], 200),
        ]);

        $service = app(LlmRecommendationService::class);
        $result = $service->recommend($student, $eligible, 8, 20, 7500000.00, 375000.00, 'AI & Cloud');

        $this->assertNotNull($result);
        $this->assertEquals('AI Track', $result['packages']['A']['title']);
        $this->assertCount(1, $result['packages']['A']['courses']);
        $this->assertEquals('CS432', $result['packages']['A']['courses'][0]['kode_mk']);
    }
}
