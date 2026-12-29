<?php

namespace App\Services\Transaction\StudyPlanItem;

use App\Models\Transaction\StudyPlanItem;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddStudyPlanItemService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $item = StudyPlanItem::updateOrCreate(
            [
                'study_plan_id' => $dto['study_plan_id'],
                'course_id' => $dto['course_id'],
            ],
            [
                'target_grade' => $dto['target_grade'] ?? 'A',
                'target_point' => $dto['target_point'] ?? 4.00,
                'prerequisite_status' => $dto['prerequisite_status'] ?? 'TERPENUHI',
            ]
        );

        $this->results['data'] = $item;
        $this->results['message'] = 'Item mata kuliah berhasil ditambahkan ke rencana studi.';
    }

    public function rules(array $dto): array
    {
        return [
            'study_plan_id' => ['required', 'integer', 'exists:trx_study_plans,id'],
            'course_id' => ['required', 'integer', 'exists:mst_courses,id'],
        ];
    }
}
