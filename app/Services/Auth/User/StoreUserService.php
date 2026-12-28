<?php

namespace App\Services\Auth\User;

use App\Models\Auth\User;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\Hash;

class StoreUserService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $dto = $this->prepare($dto);

        $model = new User;
        $model->email = $dto['email'];
        $model->password = $dto['password'];
        $model->email_verified_at = $dto['email_verified_at'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'User successfully stored';
    }

    public function prepare(array $dto): array
    {
        if (isset($dto['password'])) {
            $dto['password'] = Hash::make($dto['password']);
        }

        return $dto;
    }

    public function rules(array $dto): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255', new UniqueData(new User)],
            'email_verified_at' => ['nullable', 'integer'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }
}
