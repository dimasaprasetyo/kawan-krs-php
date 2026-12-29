<?php

namespace App\Services;

use App\Models\Auth\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LlmRecommendationService
{
    public function isConfigured(): bool
    {
        return ! empty(config('services.llm.api_key'));
    }

    /**
     * Menghasilkan rekomendasi paket KRS terpersonalisasi menggunakan LLM
     * dengan daftar mata kuliah yang dibatasi hanya pada mata kuliah eligible dari DB.
     */
    public function recommend(
        User $mahasiswa,
        array $eligibleCourses,
        int $targetSemester,
        int $targetSks,
        float $budget,
        float $tarifPerSks,
        ?string $focusPreference = null
    ): ?array {
        $apiKey = config('services.llm.api_key');
        if (empty($apiKey) || count($eligibleCourses) === 0) {
            return null;
        }

        $provider = strtolower((string) config('services.llm.provider', 'gemini'));
        $model = (string) config('services.llm.model', 'gemini-3.5-flash-lite');
        $timeout = (int) config('services.llm.timeout', 20);

        $prompt = $this->buildPrompt(
            $mahasiswa,
            $eligibleCourses,
            $targetSemester,
            $targetSks,
            $budget,
            $tarifPerSks,
            $focusPreference
        );

        try {
            $rawText = $provider === 'openai'
                ? $this->callOpenAi($apiKey, $model, $timeout, $prompt)
                : $this->callGemini($apiKey, $model, $timeout, $prompt);

            if (! $rawText) {
                return null;
            }

            $decoded = $this->decodeJson($rawText);
            if (! is_array($decoded)) {
                return null;
            }

            return $this->validateAndNormalize($decoded, $eligibleCourses);
        } catch (\Throwable $e) {
            Log::warning('LLM recommendation fallback triggered.', [
                'provider' => $provider,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    protected function callGemini(string $apiKey, string $model, int $timeout, string $prompt): ?string
    {
        $baseUrl = rtrim((string) (config('services.llm.base_url') ?: 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $endpoint = "{$baseUrl}/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::timeout($timeout)
            ->acceptJson()
            ->post($endpoint, [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [['text' => $prompt]],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if (! $response->successful()) {
            Log::warning('Gemini API returned non-2xx response.', [
                'model' => $model,
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 300),
            ]);

            return null;
        }

        return $response->json('candidates.0.content.parts.0.text');
    }

    protected function callOpenAi(string $apiKey, string $model, int $timeout, string $prompt): ?string
    {
        $baseUrl = rtrim((string) (config('services.llm.base_url') ?: 'https://api.openai.com/v1'), '/');
        $endpoint = "{$baseUrl}/chat/completions";

        $response = Http::timeout($timeout)
            ->withToken($apiKey)
            ->acceptJson()
            ->post($endpoint, [
                'model' => $model,
                'temperature' => 0.3,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Anda membantu menyusun rekomendasi KRS di KawanKRS. Jawab hanya dengan JSON valid sesuai skema.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
            ]);

        if (! $response->successful()) {
            Log::warning('OpenAI-compatible API returned non-2xx response.', [
                'model' => $model,
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 300),
            ]);

            return null;
        }

        return $response->json('choices.0.message.content');
    }

    protected function buildPrompt(
        User $mahasiswa,
        array $eligibleCourses,
        int $targetSemester,
        int $targetSks,
        float $budget,
        float $tarifPerSks,
        ?string $focusPreference
    ): string {
        $courseCatalog = array_map(fn (array $c): array => [
            'kode_mk' => $c['kode_mk'],
            'nama_mk' => $c['nama_mk'],
            'sks' => $c['sks'],
            'kategori' => $c['kategori'],
        ], $eligibleCourses);

        $context = json_encode([
            'mahasiswa' => [
                'nama' => $mahasiswa->name,
                'ipk' => (float) $mahasiswa->ipk,
                'sks_lulus' => (int) $mahasiswa->sks_lulus,
                'sks_target' => (int) $mahasiswa->sks_target,
                'semester_sekarang' => (int) $mahasiswa->current_semester,
            ],
            'parameter' => [
                'target_semester' => $targetSemester,
                'target_sks' => $targetSks,
                'budget_idr' => $budget,
                'tarif_per_sks_idr' => $tarifPerSks,
                'preferensi_fokus' => $focusPreference ?: 'Seimbang antara kelulusan tepat waktu dan pengembangan karier',
            ],
            'katalog_eligible' => $courseCatalog,
        ], JSON_UNESCAPED_UNICODE);

        return <<<PROMPT
Susun 3 paket rekomendasi KRS (A, B, C) dalam Bahasa Indonesia untuk mahasiswa berdasarkan data berikut:
{$context}

Aturan ketat:
1. HANYA gunakan kode_mk yang ada di "katalog_eligible". JANGAN mengarang kode_mk baru.
2. Total SKS setiap paket WAJIB mengikuti "target_sks" (maksimal tidak melebihi target_sks) dan menyesuaikan "budget_idr" berdasarkan "tarif_per_sks_idr". Jika "preferensi_fokus" menyebut SKS atau anggaran tertentu, prioritaskan permintaan tersebut.
3. Paket A adalah rekomendasi utama paling optimal sesuai target_sks, budget_idr, dan preferensi_fokus.
4. Paket B berfokus pada kesiapan karier, proyek, atau magang industri.
5. Paket C berfokus pada pengayaan akademik, riset, atau beban studi lebih ringan.
6. Tulis judul dan penjelasan singkat dalam bahasa Indonesia yang alami. Gunakan kapital di awal judul, pada nama diri, dan pada singkatan seperti KRS. Gunakan sapaan Anda bila perlu. Sebut hasilnya sebagai rekomendasi atau estimasi, bukan keputusan akademik resmi. Jelaskan alasan berdasarkan data yang tersedia tanpa menambah klaim akademik.
7. Kembalikan JSON valid dengan struktur persis seperti berikut:
{
  "packages": {
    "A": { "title": "...", "description": "...", "course_codes": ["..."] },
    "B": { "title": "...", "description": "...", "course_codes": ["..."] },
    "C": { "title": "...", "description": "...", "course_codes": ["..."] }
  },
  "ai_reasoning": {
    "headline": "Alasan rekomendasi paket A",
    "confidence_score": 96.5,
    "tag": "Rekomendasi AI",
    "points": [
      { "title": "...", "content": "..." },
      { "title": "...", "content": "..." },
      { "title": "...", "content": "..." }
    ]
  }
}
PROMPT;
    }

    protected function decodeJson(string $rawText): ?array
    {
        $cleaned = trim($rawText);
        $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/', '', $cleaned) ?? $cleaned;
        $decoded = json_decode($cleaned, true);

        return json_last_error() === JSON_ERROR_NONE && is_array($decoded) ? $decoded : null;
    }

    protected function validateAndNormalize(array $decoded, array $eligibleCourses): ?array
    {
        $eligibleByCode = collect($eligibleCourses)->keyBy('kode_mk');
        $packages = $decoded['packages'] ?? null;
        if (! is_array($packages)) {
            return null;
        }

        $normalizedPackages = [];
        foreach (['A', 'B', 'C'] as $key) {
            $pkg = $packages[$key] ?? null;
            if (! is_array($pkg) || empty($pkg['course_codes']) || ! is_array($pkg['course_codes'])) {
                return null;
            }

            $validCourses = [];
            foreach ($pkg['course_codes'] as $code) {
                if (is_string($code) && $eligibleByCode->has($code)) {
                    $validCourses[] = $eligibleByCode->get($code);
                }
            }

            if (count($validCourses) === 0) {
                return null;
            }

            $normalizedPackages[$key] = [
                'title' => (string) ($pkg['title'] ?? "Paket {$key}"),
                'description' => (string) ($pkg['description'] ?? ''),
                'courses' => $validCourses,
            ];
        }

        $reasoning = $decoded['ai_reasoning'] ?? [];
        $points = is_array($reasoning['points'] ?? null) ? array_slice($reasoning['points'], 0, 3) : [];

        return [
            'packages' => $normalizedPackages,
            'ai_reasoning' => [
                'headline' => (string) ($reasoning['headline'] ?? 'Alasan rekomendasi paket A'),
                'confidence_score' => (float) ($reasoning['confidence_score'] ?? 95.0),
                'tag' => (string) ($reasoning['tag'] ?? 'Rekomendasi AI'),
                'points' => $points,
            ],
        ];
    }
}
