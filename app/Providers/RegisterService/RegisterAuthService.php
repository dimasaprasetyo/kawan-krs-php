<?php

namespace App\Providers\RegisterService;

use App\Services\Auth\CreateUserService;
use App\Services\Auth\DoLoginService;
use App\Services\Auth\DoLogoutService;
use App\Services\Auth\EditUserService;
use App\Services\Auth\RegisterUserService;
use App\Services\Auth\RemoveUserService;
use App\Services\Auth\Role\GetRoleService;
use App\Services\Auth\Role\StoreRoleService;
use App\Services\Auth\StudentProfile\DeleteStudentProfileService;
use App\Services\Auth\StudentProfile\StoreStudentProfileService;
use App\Services\Auth\StudentProfile\UpdateStudentProfileService;
use App\Services\Auth\User\DeleteUserService;
use App\Services\Auth\User\GetUserService;
use App\Services\Auth\User\StoreUserService;
use App\Services\Auth\User\UpdateUserService;
use App\Services\Auth\UserDetail\DeleteUserDetailService;
use App\Services\Auth\UserDetail\StoreUserDetailService;
use App\Services\Auth\UserDetail\UpdateUserDetailService;
use Illuminate\Support\ServiceProvider;

class RegisterAuthService extends ServiceProvider
{
    public function register(): void
    {
        $services = [
            DoLoginService::class,
            DoLogoutService::class,
            RegisterUserService::class,
            CreateUserService::class,
            EditUserService::class,
            RemoveUserService::class,
            StoreUserService::class,
            UpdateUserService::class,
            GetUserService::class,
            DeleteUserService::class,
            StoreRoleService::class,
            GetRoleService::class,
            StoreUserDetailService::class,
            UpdateUserDetailService::class,
            DeleteUserDetailService::class,
            StoreStudentProfileService::class,
            UpdateStudentProfileService::class,
            DeleteStudentProfileService::class,
        ];

        foreach ($services as $service) {
            $this->app->singleton($service, fn () => new $service);
        }
    }
}
