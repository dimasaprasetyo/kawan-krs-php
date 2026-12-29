<?php

namespace App\Services\Auth\User;

use App\Models\Auth\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteUserService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = User::findOrFail($dto['id']);

        $this->prepareAuditNonActive($model);
        $this->prepareAuditRemove($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'User successfully deleted';
    }

    public function rules(array $dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:auth_users,id'],
        ];
    }
}
