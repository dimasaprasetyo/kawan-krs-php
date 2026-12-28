<?php

namespace App\Services\Transaction\StudyPlanItem;

use App\Models\Transaction\StudyPlanItem;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveStudyPlanItemService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $query = StudyPlanItem::where('study_plan_id', $dto['study_plan_id']);

        if (! empty($dto['course_id'])) {
            $query->where('course_id', $dto['course_id']);
        }

        $deleted = $query->delete();

        $this->results['data'] = $deleted;
        $this->results['message'] = 'Item rencana studi berhasil dihapus.';
    }

    public function rules(array $dto): array
    {
        return [
            'study_plan_id' => ['required', 'integer', 'exists:trx_study_plans,id'],
            'course_id' => ['nullable', 'integer', 'exists:mst_courses,id'],
        ];
    }
}
