<?php

namespace App\Services\Auth\UserDetail;

use App\Models\Auth\UserDetail;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateUserDetailService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = isset($dto['id'])
            ? UserDetail::findOrFail($dto['id'])
            : UserDetail::where('user_id', $dto['user_id'])->firstOrFail();

        foreach (['role_id', 'faculty_id', 'major_id', 'identifier', 'full_name', 'phone_number', 'avatar'] as $field) {
            if (array_key_exists($field, $dto)) {
                $model->{$field} = $dto[$field];
            }
        }

        $this->prepareAuditUpdate($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'User detail successfully updated';
    }

    public function rules(array $dto): array
    {
        $detailId = $dto['id'] ?? UserDetail::where('user_id', $dto['user_id'] ?? 0)->value('id');

        return [
            'id' => ['required_without:user_id', 'integer', 'exists:auth_user_details,id'],
            'user_id' => ['required_without:id', 'integer', 'exists:auth_users,id'],
            'role_id' => ['sometimes', 'integer', 'exists:auth_roles,id'],
            'faculty_id' => ['nullable', 'integer', 'exists:mst_faculties,id'],
            'major_id' => ['nullable', 'integer', 'exists:mst_majors,id'],
            'identifier' => ['sometimes', 'string', 'max:50', new UniqueData(new UserDetail, 'identifier', $detailId)],
            'full_name' => ['sometimes', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:30'],
        ];
    }
}
