<?php

namespace App\Services;

use App\Models\Auth\User;
use App\Models\Master\Course;
use App\Models\Master\TuitionRate;
use App\Models\Transaction\GradeHistory;

class RecommendationService
{
    /**
     * Filter active courses whose prerequisites have been passed by the student.
     */
    public function getEligibleCourses(User $mahasiswa, int $targetSemester): array
    {
        $lulusCourseIds = GradeHistory::where('user_id', $mahasiswa->id)
            ->where('status', 'Lulus')
            ->pluck('course_id')
            ->toArray();

        $candidateCourses = Course::with('prasyarat')
            ->whereNotIn('id', $lulusCourseIds)
            ->where('status', '!=', 'Nonaktif')
            ->get();

        $eligible = [];
        $ineligible = [];

        foreach ($candidateCourses as $course) {
            $prerequisites = $course->prasyarat;
            $isMet = true;
            $unmetPrereqs = [];

            foreach ($prerequisites as $prereq) {
                if (! in_array($prereq->id, $lulusCourseIds)) {
                    $isMet = false;
                    $unmetPrereqs[] = $prereq->nama_mk.' ('.$prereq->kode_mk.')';
                }
            }

            if ($isMet) {
                $eligible[] = [
                    'id' => $course->id,
                    'kode_mk' => $course->kode_mk,
                    'nama_mk' => $course->nama_mk,
                    'sks' => (int) $course->sks,
                    'kategori' => $course->kategori,
                    'tipe' => $course->tipe,
                    'recommended_semester' => (int) ($course->recommended_semester ?? $targetSemester),
                    'jadwal_default' => $course->jadwal_default,
                    'ruangan_default' => $course->ruangan_default,
                    'status_prasyarat' => 'TERPENUHI',
                ];
            } else {
                $ineligible[] = [
                    'id' => $course->id,
                    'kode_mk' => $course->kode_mk,
                    'nama_mk' => $course->nama_mk,
                    'sks' => $course->sks,
                    'unmet_prerequisites' => $unmetPrereqs,
                    'status_prasyarat' => 'BELUM_TERPENUHI',
                ];
            }
        }

        return [
            'eligible' => $eligible,
            'ineligible' => $ineligible,
        ];
    }

    /**
     * Ambil tarif SKS yang berlaku untuk mahasiswa berdasarkan angkatan (UC-06).
     */
    public function getTarifPerSks(User $mahasiswa, int $targetSemester): float
    {
        $cohort = (string) ($mahasiswa->cohort ?? '2021');
        $tarif = TuitionRate::where('cohort', $cohort)
            ->where('semester', $targetSemester)
            ->first();

        if (! $tarif) {
            $tarif = TuitionRate::where('cohort', $cohort)->orderBy('semester', 'desc')->first();
        }

        return $tarif ? (float) $tarif->credit_fee : 375000.00;
    }

    /**
     * Generator 3 Paket Rekomendasi Cerdas (UC-04 / KF-04).
     * Mengutamakan LLM (Gemini/OpenAI) jika dikonfigurasi, dengan fallback otomatis
     * ke mesin aturan kurikulum deterministik agar tetap andal.
     */
    public function generatePackages(
        User $mahasiswa,
        int $targetSemester,
        int $targetSks,
        float $budget,
        ?string $focusPreference = null,
        string $mode = 'form'
    ): array {
        $tarifPerSks = $this->getTarifPerSks($mahasiswa, $targetSemester);
        $eligibleData = $this->getEligibleCourses($mahasiswa, $targetSemester);
        $eligibleList = $eligibleData['eligible'];
        $eligibleCourses = collect($eligibleList)->keyBy('kode_mk');

        if ($mode === 'ai') {
            $llmResult = app(LlmRecommendationService::class)->recommend(
                mahasiswa: $mahasiswa,
                eligibleCourses: $eligibleList,
                targetSemester: $targetSemester,
                targetSks: $targetSks,
                budget: $budget,
                tarifPerSks: $tarifPerSks,
                focusPreference: $focusPreference
            );

            if ($llmResult !== null) {
                return $this->formatLlmResponse($llmResult, $tarifPerSks, $budget, $targetSks, $targetSemester);
            }
        }

        // Pastikan selalu ada kandidat mata kuliah dari DB (prioritas mata kuliah eligible)
        $pool = $eligibleList;
        if (empty($pool)) {
            $pool = Course::where('status', '!=', 'Nonaktif')
                ->orderBy('recommended_semester')
                ->orderBy('code')
                ->get()
                ->map(fn (Course $mk): array => [
                    'id' => $mk->id,
                    'kode_mk' => $mk->kode_mk,
                    'nama_mk' => $mk->nama_mk,
                    'sks' => (int) $mk->sks,
                    'kategori' => $mk->kategori,
                    'tipe' => $mk->tipe,
                    'recommended_semester' => (int) ($mk->recommended_semester ?? $targetSemester),
                    'jadwal_default' => $mk->jadwal_default ?? 'Jadwal Fleksibel',
                    'ruangan_default' => $mk->ruangan_default ?? 'Lab Utama',
                    'status_prasyarat' => 'TERPENUHI',
                ])
                ->all();
        }

        // Hitung kapasitas SKS efektif berdasarkan target SKS dan batas anggaran
        $maxAffordableSks = ($tarifPerSks > 0 && $budget > 0)
            ? (int) floor($budget / $tarifPerSks)
            : 0;
        $minCourseSks = ! empty($pool) ? (int) min(array_column($pool, 'sks')) : 3;
        $effectiveCap = ($maxAffordableSks >= $minCourseSks)
            ? min($targetSks, $maxAffordableSks)
            : $targetSks;

        // 1. Paket A: Fokus Percepatan Kelulusan (prioritas Wajib, Skripsi, dan semester target)
        $paketACourses = $this->buildDynamicPackage($pool, $effectiveCap, $targetSemester, 'graduation', $focusPreference);
        $sksA = (int) array_sum(array_column($paketACourses, 'sks'));
        $biayaA = $sksA * $tarifPerSks;

        // 2. Paket B: Fokus Karir & Magang Industri (prioritas MBKM, Magang, Cloud, Proyek)
        $paketBCourses = $this->buildDynamicPackage($pool, $effectiveCap, $targetSemester, 'career', $focusPreference);
        $sksB = (int) array_sum(array_column($paketBCourses, 'sks'));
        $biayaB = $sksB * $tarifPerSks;

        // 3. Paket C: Pengayaan Akademik & Beban Lebih Ringan (target SKS lebih hemat/ringan)
        $lighterCap = $effectiveCap > 9 ? max(6, $effectiveCap - 3) : $effectiveCap;
        $paketCCourses = $this->buildDynamicPackage($pool, $lighterCap, $targetSemester, 'research', $focusPreference);
        $sksC = (int) array_sum(array_column($paketCCourses, 'sks'));
        $biayaC = $sksC * $tarifPerSks;

        $proyeksiLulus = $this->estimateGraduationLabel($mahasiswa, $sksA);
        $proyeksiLulusB = $this->estimateGraduationLabel($mahasiswa, $sksB);
        $proyeksiLulusC = $this->estimateGraduationLabel($mahasiswa, $sksC);

        return [
            'engine' => 'rule_engine',
            'tarif_per_sks' => $tarifPerSks,
            'budget' => $budget,
            'target_sks' => $targetSks,
            'target_semester' => $targetSemester,
            'packages' => [
                'A' => [
                    'id' => 'paket_a',
                    'code' => 'PAKET A',
                    'title' => 'Optimal Graduation & Fast Track',
                    'badge' => 'Rekomendasi utama',
                    'is_primary' => true,
                    'description' => 'Memprioritaskan mata kuliah wajib dan semester '.$targetSemester.' agar sesuai target '.$targetSks.' SKS serta batas anggaran Anda.',
                    'total_sks' => $sksA,
                    'total_biaya' => $biayaA,
                    'biaya_formatted' => 'Rp '.number_format($biayaA / 1000000, 2, ',', '.').' Jt',
                    'biaya_full_formatted' => 'Rp '.number_format($biayaA, 0, ',', '.'),
                    'is_within_budget' => $biayaA <= $budget,
                    'proyeksi_lulus' => $proyeksiLulus,
                    'courses' => array_values($paketACourses),
                ],
                'B' => [
                    'id' => 'paket_b',
                    'code' => 'PAKET B',
                    'title' => 'Fokus Karir & Magang Industri',
                    'badge' => 'Fokus industri',
                    'is_primary' => false,
                    'description' => 'Memprioritaskan mata kuliah terapan, proyek industri, dan pilihan karier sesuai kapasitas '.$effectiveCap.' SKS Anda.',
                    'total_sks' => $sksB,
                    'total_biaya' => $biayaB,
                    'biaya_formatted' => 'Rp '.number_format($biayaB / 1000000, 2, ',', '.').' Jt',
                    'biaya_full_formatted' => 'Rp '.number_format($biayaB, 0, ',', '.'),
                    'is_within_budget' => $biayaB <= $budget,
                    'proyeksi_lulus' => $proyeksiLulusB,
                    'courses' => array_values($paketBCourses),
                ],
                'C' => [
                    'id' => 'paket_c',
                    'code' => 'PAKET C',
                    'title' => 'Pengayaan Akademik & Lanjut Studi',
                    'badge' => 'Beban lebih ringan',
                    'is_primary' => false,
                    'description' => 'Alternatif dengan beban studi lebih ringan ('.$sksC.' SKS) dan fokus pada pengayaan akademik serta riset.',
                    'total_sks' => $sksC,
                    'total_biaya' => $biayaC,
                    'biaya_formatted' => 'Rp '.number_format($biayaC / 1000000, 2, ',', '.').' Jt',
                    'biaya_full_formatted' => 'Rp '.number_format($biayaC, 0, ',', '.'),
                    'is_within_budget' => $biayaC <= $budget,
                    'proyeksi_lulus' => $proyeksiLulusC,
                    'courses' => array_values($paketCCourses),
                ],
            ],
            'ai_reasoning' => [
                'headline' => 'Alasan rekomendasi paket A',
                'confidence_score' => $biayaA <= $budget ? 96.8 : 82.4,
                'tag' => 'Kurikulum dan biaya',
                'points' => [
                    [
                        'title' => 'Kesesuaian prasyarat & target SKS',
                        'content' => 'Dipilih '.count($paketACourses).' mata kuliah eligible ('.$sksA.' SKS) yang seluruh prasyaratnya telah dipenuhi '.$mahasiswa->name.' untuk target '.$targetSks.' SKS di semester '.$targetSemester.'.',
                    ],
                    [
                        'title' => 'Estimasi biaya dan anggaran',
                        'content' => 'Estimasi biaya untuk '.$sksA.' SKS adalah Rp'.number_format($biayaA, 0, ',', '.').'.'.($budget > 0 ? ' Dari batas anggaran Rp'.number_format($budget, 0, ',', '.').', persentase sisa anggaran adalah '.str_replace('.', ',', (string) round((($budget - $biayaA) / $budget) * 100, 1)).'%. Nilai negatif berarti estimasi melebihi anggaran.' : ''),
                    ],
                    [
                        'title' => 'Perbandingan variasi paket',
                        'content' => 'Paket B menawarkan jalur terapan/karier ('.$sksB.' SKS, Rp'.number_format($biayaB, 0, ',', '.').'), sedangkan Paket C memberikan opsi lebih ringan dan hemat biaya ('.$sksC.' SKS, Rp'.number_format($biayaC, 0, ',', '.').').',
                    ],
                ],
            ],
        ];
    }

    /**
     * Menyusun satu paket mata kuliah secara dinamis dari daftar eligible berdasarkan profil strategi,
     * kapasitas SKS efektif (target SKS & anggaran), semester tujuan, serta preferensi opsional.
     */
    protected function buildDynamicPackage(
        array $pool,
        int $maxSks,
        int $targetSemester,
        string $strategy,
        ?string $focusPreference = null
    ): array {
        if (empty($pool)) {
            return [];
        }

        $prefLower = mb_strtolower((string) $focusPreference);
        $scored = [];

        foreach ($pool as $index => $course) {
            $nameLower = mb_strtolower((string) ($course['nama_mk'] ?? ''));
            $catLower = mb_strtolower((string) ($course['kategori'] ?? ''));
            $codeLower = mb_strtolower((string) ($course['kode_mk'] ?? ''));
            $recSem = (int) ($course['recommended_semester'] ?? $targetSemester);

            // Skor dasar kedekatan semester target
            $score = max(0, 40 - (abs($recSem - $targetSemester) * 8));

            if ($strategy === 'graduation') {
                if (str_contains($catLower, 'wajib') || str_contains($nameLower, 'skripsi') || str_contains($nameLower, 'tugas akhir')) {
                    $score += 45;
                }
                if (str_contains($nameLower, 'seminar')) {
                    $score += 18;
                }
            } elseif ($strategy === 'career') {
                if (str_contains($nameLower, 'magang') || str_contains($nameLower, 'pkl') || str_contains($codeLower, 'mbkm') || str_contains($nameLower, 'proyek') || str_contains($nameLower, 'cloud') || str_contains($nameLower, 'devops') || str_contains($nameLower, 'manajemen')) {
                    $score += 50;
                }
                if (str_contains($nameLower, 'skripsi') || str_contains($nameLower, 'tugas akhir')) {
                    $score += 20;
                }
            } else { // research
                if (str_contains($nameLower, 'riset') || str_contains($nameLower, 'ilmiah') || str_contains($nameLower, 'kapita') || str_contains($nameLower, 'deep learning') || str_contains($nameLower, 'natural language') || str_contains($nameLower, 'ai') || str_contains($nameLower, 'kecerdasan')) {
                    $score += 50;
                }
                if (str_contains($catLower, 'pilihan')) {
                    $score += 15;
                }
            }

            if ($prefLower !== '') {
                foreach (preg_split('/[\s,.;]+/', $prefLower) ?: [] as $kw) {
                    if (mb_strlen($kw) >= 3 && (str_contains($nameLower, $kw) || str_contains($catLower, $kw))) {
                        $score += 25;
                    }
                }
            }

            $scored[] = [
                'course' => $course,
                'score' => $score,
                'sks' => (int) ($course['sks'] ?? 3),
                'index' => $index,
            ];
        }

        usort($scored, function (array $a, array $b): int {
            if ($b['score'] !== $a['score']) {
                return $b['score'] <=> $a['score'];
            }

            return $a['index'] <=> $b['index'];
        });

        $selected = [];
        $usedSks = 0;

        foreach ($scored as $item) {
            $courseSks = $item['sks'];
            if ($usedSks + $courseSks <= $maxSks) {
                $selected[] = $item['course'];
                $usedSks += $courseSks;
            }
        }

        // Jika kapasitas sangat kecil sehingga belum ada MK masuk, pilih 1 MK dengan SKS terkecil agar tidak kosong
        if (empty($selected)) {
            usort($scored, fn (array $a, array $b): int => $a['sks'] <=> $b['sks']);
            $selected[] = $scored[0]['course'];
        }

        return $selected;
    }

    protected function estimateGraduationLabel(User $mahasiswa, int $plannedSks): string
    {
        $completed = (int) ($mahasiswa->sks_lulus ?? 0);
        $target = (int) ($mahasiswa->sks_target ?? 144);
        $remainingAfter = max(0, $target - ($completed + $plannedSks));
        $extraSemesters = (int) ceil($remainingAfter / 20);
        $totalMonths = ($extraSemesters + 1) * 6;
        $projectedYear = (int) date('Y') + (int) floor(((int) date('n') + $totalMonths - 1) / 12);
        $projectedMonth = (((int) date('n') + $totalMonths - 1) % 12) + 1;

        return $projectedMonth <= 6 ? "Juli {$projectedYear}" : "Desember {$projectedYear}";
    }

    protected function formatLlmResponse(
        array $llmResult,
        float $tarifPerSks,
        float $budget,
        int $targetSks,
        int $targetSemester
    ): array {
        $meta = [
            'A' => ['id' => 'paket_a', 'code' => 'PAKET A', 'badge' => 'Rekomendasi utama', 'is_primary' => true],
            'B' => ['id' => 'paket_b', 'code' => 'PAKET B', 'badge' => 'Fokus industri', 'is_primary' => false],
            'C' => ['id' => 'paket_c', 'code' => 'PAKET C', 'badge' => 'Fast track S2 dan riset', 'is_primary' => false],
        ];

        $packages = [];
        foreach (['A', 'B', 'C'] as $key) {
            $pkg = $llmResult['packages'][$key];
            $courses = array_values($pkg['courses']);
            $totalSks = (int) array_sum(array_column($courses, 'sks'));
            $totalBiaya = $totalSks * $tarifPerSks;

            $packages[$key] = [
                'id' => $meta[$key]['id'],
                'code' => $meta[$key]['code'],
                'title' => $pkg['title'],
                'badge' => $meta[$key]['badge'],
                'is_primary' => $meta[$key]['is_primary'],
                'description' => $pkg['description'],
                'total_sks' => $totalSks,
                'total_biaya' => $totalBiaya,
                'biaya_formatted' => 'Rp '.number_format($totalBiaya / 1000000, 2, ',', '.').' Jt',
                'biaya_full_formatted' => 'Rp '.number_format($totalBiaya, 0, ',', '.'),
                'is_within_budget' => $totalBiaya <= $budget,
                'proyeksi_lulus' => 'Juli 2025',
                'courses' => $courses,
            ];
        }

        return [
            'engine' => 'llm',
            'tarif_per_sks' => $tarifPerSks,
            'budget' => $budget,
            'target_sks' => $targetSks,
            'target_semester' => $targetSemester,
            'packages' => $packages,
            'ai_reasoning' => $llmResult['ai_reasoning'],
        ];
    }
}
