<?php

namespace App\Services\Auth\User;

use App\Models\Auth\User;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\Hash;

class UpdateUserService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = User::findOrFail($dto['id']);

        if (isset($dto['email'])) {
            $model->email = $dto['email'];
        }
        if (! empty($dto['password'])) {
            $model->password = Hash::make($dto['password']);
        }
        if (array_key_exists('email_verified_at', $dto)) {
            $model->email_verified_at = $dto['email_verified_at'];
        }
        if (array_key_exists('is_active', $dto)) {
            $model->is_active = (int) $dto['is_active'];
        }

        $this->prepareAuditUpdate($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'User successfully updated';
    }

    public function rules(array $dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:auth_users,id'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', new UniqueData(new User, 'email', $dto['id'] ?? null)],
            'password' => ['nullable', 'string', 'min:8'],
            'email_verified_at' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'integer', 'in:0,1'],
        ];
    }
}
