<?php

namespace App\Services\Auth;

use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\Auth;

class DoLogoutService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $user = Auth::user();

        if ($user) {
            AuditLogService::log(
                'User Logout',
                "Pengguna {$user->name} keluar dari sistem.",
                'Success',
                'security'
            );
        }

        Auth::logout();

        $this->results['message'] = 'Logout berhasil.';
    }
}
