<?php

namespace App\Services\Transaction\StudyPlan;

use App\Models\Transaction\StudyPlan;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreStudyPlanService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $existing = StudyPlan::where('user_id', $dto['user_id'])
            ->where('target_semester', $dto['target_semester'])
            ->first();

        if ($existing) {
            $existing->academic_year = $dto['academic_year'] ?? $existing->academic_year;
            $existing->target_credits = (int) ($dto['target_credits'] ?? $existing->target_credits);
            $existing->budget_amount = (float) ($dto['budget_amount'] ?? $existing->budget_amount);
            $existing->package_name = $dto['package_name'] ?? $existing->package_name;
            $existing->total_credits = (int) ($dto['total_credits'] ?? $existing->total_credits);
            $existing->total_cost = (float) ($dto['total_cost'] ?? $existing->total_cost);
            $existing->status = $dto['status'] ?? 'DRAFT';
            $existing->is_final = (bool) ($dto['is_final'] ?? false);
            $this->prepareAuditUpdate($existing);
            $existing->save();

            $this->results['data'] = $existing;
            $this->results['message'] = 'Draf rencana studi berhasil diperbarui.';

            return;
        }

        $model = new StudyPlan;
        $model->user_id = $dto['user_id'];
        $model->target_semester = (int) $dto['target_semester'];
        $model->academic_year = $dto['academic_year'] ?? '2024/2025 Genap';
        $model->target_credits = (int) ($dto['target_credits'] ?? 20);
        $model->budget_amount = (float) ($dto['budget_amount'] ?? 7500000.00);
        $model->package_name = $dto['package_name'] ?? null;
        $model->total_credits = (int) ($dto['total_credits'] ?? 0);
        $model->total_cost = (float) ($dto['total_cost'] ?? 0.00);
        $model->status = $dto['status'] ?? 'DRAFT';
        $model->is_final = (bool) ($dto['is_final'] ?? false);

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Draf rencana studi berhasil disimpan.';
    }

    public function rules(array $dto): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:auth_users,id'],
            'target_semester' => ['required', 'integer', 'min:1', 'max:14'],
            'target_credits' => ['required', 'integer', 'min:1', 'max:24'],
            'budget_amount' => ['required', 'numeric', 'min:0'],
        ];
    }
}
