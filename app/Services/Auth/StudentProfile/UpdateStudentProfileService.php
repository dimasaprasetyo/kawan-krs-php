<?php

namespace App\Services\Auth\StudentProfile;

use App\Models\Auth\StudentProfile;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateStudentProfileService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = isset($dto['id'])
            ? StudentProfile::findOrFail($dto['id'])
            : StudentProfile::where('user_id', $dto['user_id'])->firstOrFail();

        $fields = [
            'advisor_id',
            'cohort',
            'current_semester',
            'gpa',
            'passed_credits',
            'target_credits',
            'active_credits',
            'academic_status',
            'graduation_prospect',
            'track',
            'toefl_score',
        ];

        foreach ($fields as $field) {
            if (array_key_exists($field, $dto)) {
                $model->{$field} = $dto[$field];
            }
        }

        $this->prepareAuditUpdate($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Student profile successfully updated';
    }
}
