<?php

namespace App\Services\Auth\Role;

use App\Models\Auth\Role;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreRoleService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = new Role;
        $model->name = $dto['name'];
        $model->code = $dto['code'];
        $model->description = $dto['description'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Role successfully stored';
    }

    public function rules(array $dto): array
    {
        return [
            'name' => ['required', 'string', 'max:255', new UniqueData(new Role)],
            'code' => ['required', 'string', 'max:50', new UniqueData(new Role)],
            'description' => ['nullable', 'string'],
        ];
    }
}
