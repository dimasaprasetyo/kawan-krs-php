<?php

namespace App\Services\Auth;

use App\Models\Auth\User;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DoLoginService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $user = User::where('email', $dto['email'])->first();

        if (! $user || ! Hash::check($dto['password'], $user->password)) {
            AuditLogService::log(
                'Failed Login Attempt',
                "Percobaan masuk gagal untuk email: {$dto['email']}",
                'Failed',
                'security',
                $user?->id,
                $user?->name ?? $dto['email'],
                $user?->role ?? 'Tamu'
            );

            $this->results['response_code'] = 401;
            $this->results['message'] = 'Email atau kata sandi tidak cocok. Periksa kembali, lalu coba masuk lagi.';

            return;
        }

        if ($user->is_active !== 1) {
            AuditLogService::log(
                'Failed Login Attempt',
                "Percobaan masuk ditolak untuk akun tidak aktif: {$dto['email']}",
                'Failed',
                'security',
                $user->id,
                $user->name,
                $user->role
            );

            $this->results['response_code'] = 403;
            $this->results['message'] = 'Akun Anda tidak aktif. Hubungi admin akademik untuk meminta bantuan.';

            return;
        }

        Auth::login($user, (bool) ($dto['remember'] ?? false));

        AuditLogService::log(
            'User Login Success',
            "Pengguna {$user->name} ({$user->role}) berhasil masuk ke sistem.",
            'Success',
            'security'
        );

        $this->results['data'] = $user;
        $this->results['message'] = 'Anda sudah masuk.';
    }

    public function rules(array $dto): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }
}
