<?php

namespace App\Services\Master\Major;

use App\Models\Master\Major;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreMajorService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = new Major;
        $model->faculty_id = $dto['faculty_id'];
        $model->code = $dto['code'];
        $model->name = $dto['name'];
        $model->degree = $dto['degree'] ?? 'S1';
        $model->target_credits = (int) ($dto['target_credits'] ?? 144);
        $model->description = $dto['description'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Major successfully stored';
    }

    public function rules(array $dto): array
    {
        return [
            'faculty_id' => ['required', 'integer', 'exists:mst_faculties,id'],
            'code' => ['required', 'string', 'max:50', new UniqueData(new Major)],
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['nullable', 'string', 'max:20'],
            'target_credits' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ];
    }
}
