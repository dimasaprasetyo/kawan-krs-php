<?php

namespace App\Services\Transaction;

use App\Models\Auth\User;
use App\Models\Transaction\StudyPlan;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\RecommendationService;
use App\Services\ServiceInterface;
use App\Services\Transaction\StudyPlan\StoreStudyPlanService;
use App\Services\Transaction\StudyPlanItem\AddStudyPlanItemService;
use App\Services\Transaction\StudyPlanItem\RemoveStudyPlanItemService;

class SelectStudyPlanService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        /** @var User $student */
        $student = User::findOrFail($dto['user_id']);

        $recommendationData = app(RecommendationService::class)->generatePackages(
            mahasiswa: $student,
            targetSemester: (int) $dto['target_semester'],
            targetSks: (int) $dto['target_credits'],
            budget: (float) $dto['budget_amount']
        );

        $packageKey = strtoupper(substr((string) $dto['package_code'], -1));
        $selectedPackage = $recommendationData['packages'][$packageKey] ?? null;

        if (! $selectedPackage) {
            $this->results['response_code'] = 404;
            $this->results['message'] = 'Paket tidak ditemukan. Buat ulang rekomendasi, lalu pilih paket.';

            return;
        }

        $planResult = app(StoreStudyPlanService::class)->execute([
            'user_id' => $student->id,
            'target_semester' => (int) $dto['target_semester'],
            'academic_year' => $dto['academic_year'] ?? '2024/2025 Genap',
            'target_credits' => (int) $dto['target_credits'],
            'budget_amount' => (float) $dto['budget_amount'],
            'package_name' => $selectedPackage['title'],
            'total_credits' => $selectedPackage['total_sks'],
            'total_cost' => $selectedPackage['total_biaya'],
            'status' => 'DRAFT',
            'is_final' => false,
        ], true);

        /** @var StudyPlan $studyPlan */
        $studyPlan = $planResult['data'];

        app(RemoveStudyPlanItemService::class)->execute([
            'study_plan_id' => $studyPlan->id,
        ], true);

        foreach ($selectedPackage['courses'] as $course) {
            app(AddStudyPlanItemService::class)->execute([
                'study_plan_id' => $studyPlan->id,
                'course_id' => $course['id'],
                'target_grade' => 'A',
                'target_point' => 4.00,
                'prerequisite_status' => 'TERPENUHI',
            ], true);
        }

        AuditLogService::log(
            'Simpan Draf KRS',
            "Mahasiswa {$student->name} menyimpan draf rencana studi ({$selectedPackage['title']}) untuk Semester {$dto['target_semester']}.",
            'Success',
            'academic'
        );

        $this->results['data'] = $studyPlan->load('items.course');
        $this->results['message'] = 'Paket '.(trans('ui.package_title', [], 'id')[$selectedPackage['title']] ?? $selectedPackage['title']).' tersimpan sebagai draf KRS.';
    }
}
