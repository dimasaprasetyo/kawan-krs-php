<?php

namespace App\Services\Master\TuitionRate;

use App\Models\Master\TuitionRate;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteTuitionRateService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = TuitionRate::findOrFail($dto['id']);

        $this->prepareAuditNonActive($model);
        $this->prepareAuditRemove($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = "Tarif {$model->code} berhasil dihapus.";
    }

    public function rules(array $dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:mst_tuition_rates,id'],
        ];
    }
}
