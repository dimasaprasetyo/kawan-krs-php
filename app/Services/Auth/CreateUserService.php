<?php

namespace App\Services\Auth;

use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Auth\UserDetail;
use App\Models\Master\Faculty;
use App\Models\Master\Major;
use App\Rules\UniqueData;
use App\Services\Auth\StudentProfile\StoreStudentProfileService;
use App\Services\Auth\User\StoreUserService;
use App\Services\Auth\UserDetail\StoreUserDetailService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class CreateUserService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $role = isset($dto['role_id'])
            ? Role::findOrFail($dto['role_id'])
            : Role::where('code', $dto['role_code'])->firstOrFail();

        $defaultFaculty = Faculty::where('code', 'FTI')->first() ?? Faculty::first();
        $defaultMajor = Major::where('code', 'IF-PJJ')->first() ?? Major::first();

        $userResult = app(StoreUserService::class)->execute([
            'email' => $dto['email'],
            'password' => $dto['password'],
            'email_verified_at' => $dto['email_verified_at'] ?? null,
        ], true);

        /** @var User $user */
        $user = $userResult['data'];

        app(StoreUserDetailService::class)->execute([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'faculty_id' => $dto['faculty_id'] ?? $defaultFaculty?->id,
            'major_id' => $dto['major_id'] ?? $defaultMajor?->id,
            'identifier' => $dto['identifier'],
            'full_name' => $dto['full_name'],
            'phone_number' => $dto['phone_number'] ?? null,
            'avatar' => $dto['avatar'] ?? null,
        ], true);

        if ($role->code === Role::CODE_MAHASISWA) {
            $defaultAdvisor = User::withRole(Role::CODE_DOSEN)->first();

            app(StoreStudentProfileService::class)->execute([
                'user_id' => $user->id,
                'advisor_id' => $dto['advisor_id'] ?? $defaultAdvisor?->id,
                'cohort' => (string) ($dto['cohort'] ?? date('Y')),
                'current_semester' => (int) ($dto['current_semester'] ?? 1),
                'gpa' => (float) ($dto['gpa'] ?? 0.00),
                'passed_credits' => (int) ($dto['passed_credits'] ?? 0),
                'target_credits' => (int) ($dto['target_credits'] ?? $defaultMajor?->target_credits ?? 144),
                'active_credits' => (int) ($dto['active_credits'] ?? 0),
                'academic_status' => $dto['academic_status'] ?? 'Mahasiswa Aktif',
                'graduation_prospect' => $dto['graduation_prospect'] ?? 'On Track',
                'track' => $dto['track'] ?? 'Reguler',
                'toefl_score' => $dto['toefl_score'] ?? null,
            ], true);
        }

        $user->refresh();

        $this->results['data'] = $user;
        $this->results['message'] = 'Pengguna berhasil dibuat.';
    }

    public function rules(array $dto): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'identifier' => ['required', 'string', 'max:50', new UniqueData(new UserDetail)],
            'email' => ['required', 'string', 'email', 'max:255', new UniqueData(new User)],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['required_without:role_code', 'integer', 'exists:auth_roles,id'],
            'role_code' => ['required_without:role_id', 'string', 'exists:auth_roles,code'],
        ];
    }
}
