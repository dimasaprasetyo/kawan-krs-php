<?php

namespace App\Services\Auth\StudentProfile;

use App\Models\Auth\StudentProfile;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreStudentProfileService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = new StudentProfile;
        $model->user_id = $dto['user_id'];
        $model->advisor_id = $dto['advisor_id'] ?? null;
        $model->cohort = (string) ($dto['cohort'] ?? date('Y'));
        $model->current_semester = (int) ($dto['current_semester'] ?? 1);
        $model->gpa = (float) ($dto['gpa'] ?? 0.00);
        $model->passed_credits = (int) ($dto['passed_credits'] ?? 0);
        $model->target_credits = (int) ($dto['target_credits'] ?? 144);
        $model->active_credits = (int) ($dto['active_credits'] ?? 0);
        $model->academic_status = $dto['academic_status'] ?? 'Mahasiswa Aktif';
        $model->graduation_prospect = $dto['graduation_prospect'] ?? 'On Track';
        $model->track = $dto['track'] ?? 'Reguler';
        $model->toefl_score = $dto['toefl_score'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Student profile successfully stored';
    }

    public function rules(array $dto): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:auth_users,id', new UniqueData(new StudentProfile)],
            'advisor_id' => ['nullable', 'integer', 'exists:auth_users,id'],
            'cohort' => ['nullable', 'string', 'max:10'],
            'current_semester' => ['nullable', 'integer', 'min:1', 'max:14'],
            'gpa' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'passed_credits' => ['nullable', 'integer', 'min:0'],
            'target_credits' => ['nullable', 'integer', 'min:1'],
            'active_credits' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
