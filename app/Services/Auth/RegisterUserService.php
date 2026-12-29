<?php

namespace App\Services\Auth;

use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Auth\UserDetail;
use App\Models\Master\Faculty;
use App\Models\Master\Major;
use App\Rules\UniqueData;
use App\Services\AuditLogService;
use App\Services\Auth\StudentProfile\StoreStudentProfileService;
use App\Services\Auth\User\StoreUserService;
use App\Services\Auth\UserDetail\StoreUserDetailService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\Auth;

class RegisterUserService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $studentRole = Role::where('code', Role::CODE_MAHASISWA)->firstOrFail();
        $defaultFaculty = Faculty::where('code', 'FTI')->first() ?? Faculty::first();
        $defaultMajor = Major::where('code', 'IF-PJJ')->first() ?? Major::first();
        $selectedMajor = ! empty($dto['major_id']) ? Major::find($dto['major_id']) : $defaultMajor;
        $defaultAdvisor = User::withRole(Role::CODE_DOSEN)->first();
        $selectedAdvisor = ! empty($dto['advisor_id'])
            ? User::withRole(Role::CODE_DOSEN)->where('id', (int) $dto['advisor_id'])->first()
            : null;

        $userResult = app(StoreUserService::class)->execute([
            'email' => $dto['email'],
            'password' => $dto['password'],
        ], true);

        /** @var User $user */
        $user = $userResult['data'];

        app(StoreUserDetailService::class)->execute([
            'user_id' => $user->id,
            'role_id' => $studentRole->id,
            'faculty_id' => $dto['faculty_id'] ?? $defaultFaculty?->id,
            'major_id' => $selectedMajor?->id ?? $defaultMajor?->id,
            'identifier' => $dto['identifier'],
            'full_name' => $dto['full_name'],
            'phone_number' => $dto['phone_number'] ?? null,
        ], true);

        app(StoreStudentProfileService::class)->execute([
            'user_id' => $user->id,
            'advisor_id' => $selectedAdvisor?->id ?? $defaultAdvisor?->id,
            'cohort' => (string) ($dto['cohort'] ?? date('Y')),
            'current_semester' => 1,
            'gpa' => 0.00,
            'passed_credits' => 0,
            'target_credits' => $selectedMajor?->target_credits ?? 144,
            'active_credits' => 0,
            'academic_status' => 'Mahasiswa Aktif',
            'graduation_prospect' => 'Mahasiswa Baru',
            'track' => 'Reguler',
        ], true);

        $user->refresh();

        AuditLogService::log(
            'Student Registered',
            "Pendaftaran mahasiswa baru {$user->name} ({$user->identifier}).",
            'Success',
            'academic'
        );

        Auth::login($user);

        $this->results['data'] = $user;
        $this->results['message'] = 'Akun mahasiswa Anda sudah dibuat.';
    }

    public function rules(array $dto): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'identifier' => ['required', 'string', 'max:50', new UniqueData(new UserDetail)],
            'faculty_id' => ['nullable', 'integer', 'exists:mst_faculties,id'],
            'major_id' => ['nullable', 'integer', 'exists:mst_majors,id'],
            'advisor_id' => ['nullable', 'integer', 'exists:auth_users,id'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'string', 'email', 'max:255', new UniqueData(new User)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
