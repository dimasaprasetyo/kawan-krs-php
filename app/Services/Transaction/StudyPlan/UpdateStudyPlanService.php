<?php

namespace App\Services\Transaction\StudyPlan;

use App\Models\Transaction\StudyPlan;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateStudyPlanService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = StudyPlan::findOrFail($dto['id']);

        $fields = [
            'package_name',
            'total_credits',
            'total_cost',
            'status',
            'advisor_note',
            'projected_semester_gpa',
            'projected_total_gpa',
            'is_final',
            'finalized_at',
            'approved_at',
        ];

        foreach ($fields as $field) {
            if (array_key_exists($field, $dto)) {
                $model->{$field} = $dto[$field];
            }
        }

        $this->prepareAuditUpdate($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Rencana studi berhasil diperbarui.';
    }

    public function rules(array $dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:trx_study_plans,id'],
            'status' => ['sometimes', 'string', 'in:DRAFT,FINAL,APPROVED,REVISION'],
        ];
    }
}
