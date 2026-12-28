<?php

namespace App\Services\Master\TuitionRate;

use App\Models\Master\Major;
use App\Models\Master\TuitionRate;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreTuitionRateService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $defaultMajor = Major::where('code', 'IF-PJJ')->first() ?? Major::first();

        $model = new TuitionRate;
        $model->major_id = $dto['major_id'] ?? $defaultMajor?->id;
        $model->code = strtoupper($dto['code']);
        $model->scheme_name = $dto['scheme_name'];
        $model->description = $dto['description'] ?? null;
        $model->cohort = (string) $dto['cohort'];
        $model->semester = (int) $dto['semester'];
        $model->academic_year = $dto['academic_year'];
        $model->credit_fee = (float) $dto['credit_fee'];
        $model->fixed_fee = (float) ($dto['fixed_fee'] ?? 0.00);

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = "Tarif {$model->code} berhasil ditambahkan.";
    }

    public function rules(array $dto): array
    {
        return [
            'major_id' => ['nullable', 'integer', 'exists:mst_majors,id'],
            'code' => ['required', 'string', 'max:50', new UniqueData(new TuitionRate)],
            'scheme_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cohort' => ['required', 'string', 'max:10'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'academic_year' => ['required', 'string', 'max:20'],
            'credit_fee' => ['required', 'numeric', 'min:0'],
            'fixed_fee' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
