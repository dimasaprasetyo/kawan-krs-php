<?php

namespace App\Services\Master\Faculty;

use App\Models\Master\Faculty;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreFacultyService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = new Faculty;
        $model->code = $dto['code'];
        $model->name = $dto['name'];
        $model->description = $dto['description'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Faculty successfully stored';
    }

    public function rules(array $dto): array
    {
        return [
            'code' => ['required', 'string', 'max:50', new UniqueData(new Faculty)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }
}
