<?php

namespace App\Services\Transaction\AdvisingNote;

use App\Models\Transaction\AdvisingNote;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreAdvisingNoteService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = new AdvisingNote;
        $model->advisor_id = $dto['advisor_id'];
        $model->student_id = $dto['student_id'];
        $model->study_plan_id = $dto['study_plan_id'] ?? null;
        $model->note_date = $dto['note_date'] ?? now()->toDateString();
        $model->topic = $dto['topic'] ?? 'Rencana Studi';
        $model->note = $dto['note'];
        $model->approval_status = $dto['approval_status'] ?? 'Disetujui';

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Catatan bimbingan berhasil disimpan.';
    }

    public function rules(array $dto): array
    {
        return [
            'advisor_id' => ['required', 'integer', 'exists:auth_users,id'],
            'student_id' => ['required', 'integer', 'exists:auth_users,id'],
            'study_plan_id' => ['nullable', 'integer', 'exists:trx_study_plans,id'],
            'note' => ['required', 'string', 'min:5'],
            'topic' => ['nullable', 'string', 'max:255'],
            'approval_status' => ['nullable', 'string', 'max:100'],
        ];
    }
}
