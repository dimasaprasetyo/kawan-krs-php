<?php

namespace App\Services\Auth\UserDetail;

use App\Models\Auth\UserDetail;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreUserDetailService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = new UserDetail;
        $model->user_id = $dto['user_id'];
        $model->role_id = $dto['role_id'];
        $model->faculty_id = $dto['faculty_id'] ?? null;
        $model->major_id = $dto['major_id'] ?? null;
        $model->identifier = $dto['identifier'];
        $model->full_name = $dto['full_name'];
        $model->phone_number = $dto['phone_number'] ?? null;
        $model->avatar = $dto['avatar'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'User detail successfully stored';
    }

    public function rules(array $dto): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:auth_users,id', new UniqueData(new UserDetail)],
            'role_id' => ['required', 'integer', 'exists:auth_roles,id'],
            'faculty_id' => ['nullable', 'integer', 'exists:mst_faculties,id'],
            'major_id' => ['nullable', 'integer', 'exists:mst_majors,id'],
            'identifier' => ['required', 'string', 'max:50', new UniqueData(new UserDetail)],
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'string', 'max:255'],
        ];
    }
}
