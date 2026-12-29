<?php

namespace App\Services\Auth;

use App\Services\Auth\StudentProfile\DeleteStudentProfileService;
use App\Services\Auth\User\DeleteUserService;
use App\Services\Auth\UserDetail\DeleteUserDetailService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveUserService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        app(DeleteStudentProfileService::class)->execute(['user_id' => $dto['id']], true);
        app(DeleteUserDetailService::class)->execute(['user_id' => $dto['id']], true);
        $userResult = app(DeleteUserService::class)->execute(['id' => $dto['id']], true);

        $this->results['data'] = $userResult['data'];
        $this->results['message'] = 'Pengguna berhasil dihapus.';
    }

    public function rules(array $dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:auth_users,id'],
        ];
    }
}
