<?php

namespace App\Services\Auth\UserDetail;

use App\Models\Auth\UserDetail;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteUserDetailService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = isset($dto['id'])
            ? UserDetail::findOrFail($dto['id'])
            : UserDetail::where('user_id', $dto['user_id'])->first();

        if ($model) {
            $this->prepareAuditNonActive($model);
            $this->prepareAuditRemove($model);
            $model->save();
        }

        $this->results['data'] = $model;
        $this->results['message'] = 'User detail successfully deleted';
    }
}
