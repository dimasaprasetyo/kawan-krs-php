<?php

namespace App\Services\Transaction\GradeHistory;

use App\Models\Transaction\GradeHistory;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteGradeHistoryService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $query = GradeHistory::where('id', $dto['id']);
        if (! empty($dto['user_id'])) {
            $query->where('user_id', $dto['user_id']);
        }

        $model = $query->firstOrFail();

        $this->prepareAuditNonActive($model);
        $this->prepareAuditRemove($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Riwayat nilai berhasil dihapus.';
    }

    public function rules(array $dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:trx_grade_histories,id'],
            'user_id' => ['nullable', 'integer', 'exists:auth_users,id'],
        ];
    }
}
