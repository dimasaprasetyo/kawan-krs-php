<?php

namespace App\Providers\RegisterService;

use App\Services\Master\Course\DeleteCourseService;
use App\Services\Master\Course\GetCourseService;
use App\Services\Master\Course\StoreCourseService;
use App\Services\Master\Course\UpdateCourseService;
use App\Services\Master\CoursePrerequisite\AddCoursePrerequisiteService;
use App\Services\Master\CoursePrerequisite\RemoveCoursePrerequisiteService;
use App\Services\Master\CreateCourseService;
use App\Services\Master\CreateTuitionRateService;
use App\Services\Master\EditCourseService;
use App\Services\Master\EditTuitionRateService;
use App\Services\Master\Faculty\GetFacultyService;
use App\Services\Master\Faculty\StoreFacultyService;
use App\Services\Master\Major\GetMajorService;
use App\Services\Master\Major\StoreMajorService;
use App\Services\Master\RemoveCourseService;
use App\Services\Master\RemoveTuitionRateService;
use App\Services\Master\TuitionRate\DeleteTuitionRateService;
use App\Services\Master\TuitionRate\GetTuitionRateService;
use App\Services\Master\TuitionRate\StoreTuitionRateService;
use App\Services\Master\TuitionRate\UpdateTuitionRateService;
use Illuminate\Support\ServiceProvider;

class RegisterMasterService extends ServiceProvider
{
    public function register(): void
    {
        $services = [
            StoreFacultyService::class,
            GetFacultyService::class,
            StoreMajorService::class,
            GetMajorService::class,
            StoreCourseService::class,
            UpdateCourseService::class,
            GetCourseService::class,
            DeleteCourseService::class,
            AddCoursePrerequisiteService::class,
            RemoveCoursePrerequisiteService::class,
            StoreTuitionRateService::class,
            UpdateTuitionRateService::class,
            GetTuitionRateService::class,
            DeleteTuitionRateService::class,
            CreateCourseService::class,
            EditCourseService::class,
            RemoveCourseService::class,
            CreateTuitionRateService::class,
            EditTuitionRateService::class,
            RemoveTuitionRateService::class,
        ];

        foreach ($services as $service) {
            $this->app->singleton($service, fn () => new $service);
        }
    }
}
