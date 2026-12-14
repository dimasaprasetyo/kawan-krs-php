<?php

namespace App\Providers\RegisterService;

use App\Services\System\AuditLog\GetAuditLogService;
use App\Services\System\AuditLog\StoreAuditLogService;
use App\Services\System\Dashboard\GetAdminDashboardService;
use App\Services\System\Dashboard\GetSuperAdminDashboardService;
use Illuminate\Support\ServiceProvider;

class RegisterSystemService extends ServiceProvider
{
    public function register(): void
    {
        $services = [
            StoreAuditLogService::class,
            GetAuditLogService::class,
            GetSuperAdminDashboardService::class,
            GetAdminDashboardService::class,
        ];

        foreach ($services as $service) {
            $this->app->singleton($service, fn () => new $service);
        }
    }
}
