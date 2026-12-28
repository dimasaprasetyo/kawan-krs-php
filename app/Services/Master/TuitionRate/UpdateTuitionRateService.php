<?php

namespace App\Services\Master\TuitionRate;

use App\Models\Master\TuitionRate;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateTuitionRateService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = TuitionRate::findOrFail($dto['id']);

        if (isset($dto['code'])) {
            $model->code = strtoupper($dto['code']);
        }

        $fields = [
            'major_id',
            'scheme_name',
            'description',
            'cohort',
            'semester',
            'academic_year',
            'credit_fee',
            'fixed_fee',
        ];

        foreach ($fields as $field) {
            if (array_key_exists($field, $dto)) {
                $model->{$field} = $dto[$field];
            }
        }

        $this->prepareAuditUpdate($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = "Tarif {$model->code} berhasil diperbarui.";
    }

    public function rules(array $dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:mst_tuition_rates,id'],
            'code' => ['sometimes', 'required', 'string', 'max:50', new UniqueData(new TuitionRate, 'code', $dto['id'] ?? null)],
            'scheme_name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cohort' => ['sometimes', 'required', 'string', 'max:10'],
            'semester' => ['sometimes', 'required', 'integer', 'min:1', 'max:8'],
            'academic_year' => ['sometimes', 'required', 'string', 'max:20'],
            'credit_fee' => ['sometimes', 'required', 'numeric', 'min:0'],
            'fixed_fee' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
