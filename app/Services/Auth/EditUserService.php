<?php

namespace App\Services\Auth;

use App\Models\Auth\User;
use App\Services\Auth\StudentProfile\UpdateStudentProfileService;
use App\Services\Auth\User\UpdateUserService;
use App\Services\Auth\UserDetail\UpdateUserDetailService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class EditUserService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $userResult = app(UpdateUserService::class)->execute($dto, true);

        /** @var User $user */
        $user = $userResult['data'];

        app(UpdateUserDetailService::class)->execute(array_merge($dto, [
            'user_id' => $user->id,
        ]), true);

        if ($user->studentProfile) {
            app(UpdateStudentProfileService::class)->execute(array_merge($dto, [
                'user_id' => $user->id,
            ]), true);
        }

        $user->refresh();

        $this->results['data'] = $user;
        $this->results['message'] = 'Pengguna berhasil diperbarui.';
    }

    public function rules(array $dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:auth_users,id'],
            'full_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255'],
        ];
    }
}
