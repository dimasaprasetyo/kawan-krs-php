<?php

namespace App\Services\Auth\Role;

use App\Models\Auth\Role;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetRoleService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $query = Role::query();

        if (! empty($dto['id'])) {
            $this->results['data'] = $query->find($dto['id']);
            $this->results['message'] = 'Role fetched successfully';

            return;
        }

        if (! empty($dto['code'])) {
            $this->results['data'] = $query->where('code', $dto['code'])->first();
            $this->results['message'] = 'Role fetched successfully';

            return;
        }

        $this->results['data'] = $query->orderBy('id')->get();
        $this->results['message'] = 'Roles fetched successfully';
    }
}
